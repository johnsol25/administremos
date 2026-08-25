<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use kartik\file\FileInput;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\bootstrap\Modal;
?>
<div id="divDocumentacion" class="col-md-12">
    <div class="col-md-12 clearfix"><label>Documentos</label></div>
    <div class = "col-md-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="col-md-12">
                    <?php
                        $lista =  Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa];
                        foreach ($documentos as $key => $value) {
                            if(strtotime($value['fecha_vencimiento']) > strtotime(date('Y-m-d')))
                                unset($lista[$value['id_documento_proveedor']]);
                        }
                        echo Select2::widget([
                            'id' => 'documento',
                            'name' => 'documento',
                            'data' => $lista,
                            'language' => 'es',
                            'options' => [
                                'placeholder' => 'Seleccione documento ...',
                                'class' => 'requerido',
                                'data-id' => 'Cargo',
                            ],
                            'pluginOptions' => ['allowClear' => true],
                            'pluginEvents' => [
                               "select2:select" => "function() {

                                }",
                               "select2:unselect" => "function() {

                                }" 
                            ]
                        ]);
                    ?>
                </div>
                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                <div class="col-md-6">
                    <?php
                        // Control display of widget elements
                        echo FileInput::widget([
                            'name' => 'file',
                            'id' => 'file',
                            'options'=>[
                                'enctype' => 'multipart/form-data',
                                'multiple'=>false,
                            ],
                            'language' => 'es',
                            'pluginOptions' => [
                                'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                'previewClass' => "bg-warning",
                                'showPreview' => false,
                                'showCaption' => true,
                                'showRemove' => true,
                                'showUpload' => false,
                                'browseClass' => 'btn btn-primary btn-block',
                                'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                'browseLabel' =>  'Examinar',
                                'initialPreviewAsData'=> true,
                                // // 'allowedFileTypes' => ["imagen"],
                                'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
                            ]
                        ]);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                        echo DatePicker::widget([
                            'name' => 'fecha_seguimiento',
                            'id' => 'fecha_seguimiento',
                            'options' => ['placeholder' => 'Seguimiento'],
                            'language' => 'es',
                            'readonly' => true,
                            'pluginOptions' => [
                                'format' => 'yyyy-mm-dd',
                                'autoclose' => true,
                                'todayHighlight' => true,
                                'autoWidget' => true,
                                // 'startDate' => "-1m",
                            ],
                            'pluginEvents' => [
                               "changeDate" => "function(e) {
                                }"
                            ]
                        ]);
                    ?>
                </div>
                <div class="col-md-3">
                    <?php
                        echo DatePicker::widget([
                            'name' => 'fecha_vencimiento',
                            'id' => 'fecha_vencimiento',
                            'options' => ['placeholder' => 'Vencimiento'],
                            'language' => 'es',
                            'readonly' => true,
                            'pluginOptions' => [
                                'format' => 'yyyy-mm-dd',
                                'autoclose' => true,
                                'todayHighlight' => true,
                                'autoWidget' => true,
                                // 'startDate' => "-1m",
                            ],
                            'pluginEvents' => [
                               "changeDate" => "function(e) {
                                }"
                            ]
                        ]);
                    ?>
                </div>
                <div class="col-md-12 clearfix"></div>
                <div class="col-md-12 text-right">
                    <label id="guardar" class="btn btn-default btn-sm">
                        <span class="glyphicon glyphicon-upload"></span> Subir
                    </label>
                </div>
                <div class="col-md-12 clearfix"><hr/></div>
                <div class="col-md-12 table-responsive" style="overflow-x:auto;">
                    <table id="lista_documentos" class="table table-bordered table-condensed table-striped table-hover">
                      <thead>
                        <tr>
                          <th scope="col">Nombre</th>
                          <th scope="col" class="text-center">Fecha seguimiento</th>
                          <th scope="col" class="text-center">Fecha vencimiento</th>
                          <th scope="col" class="text-center" width="5%"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                            if(isset($documentos)){
                                foreach ($documentos as $key => $value) {
                                    ?>
                                    <tr id = "<?=$value['id_documento']?>">
                                        <td><?=$value['descripcion']?></td>
                                        <td class="text-center"><?=$value['fecha_seguimiento']?></td>
                                        <td class="text-center"><?=$value['fecha_vencimiento']?></td>
                                        <th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_documento(<?=$value['id_documento']?>)"></span> <span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
                                        </th>
                                    </tr>
                                    <?php
                                }
                            }
                        ?>
                      </tbody>
                    </table>
                </div>
            </div>
            <label class="nota">Solo se permite archivos tipo IMAGEN ó PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
        </div>
    </div>
</div>
<?php
    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>
<script type="text/javascript">
	var titulo_msg = '<label>CREACIÓN PROVEEDOR</label>';
    var array_documento = <?php echo json_encode(Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa], JSON_FORCE_OBJECT)?>;

    $(function() {
        $("#guardar").click(function() {
            $('#loading').removeClass('hide');

            var data_file = new FormData();
            jQuery.each($('input[type=file]')[0].files, function(i, file) {
                data_file.append('file', file);
            });
            var other_data = $('form').serializeArray();

            data_file.append('id_proveedor','<?=$id_proveedor?>');
            data_file.append('documento',$("#documento").val());
            data_file.append('fecha_seguimiento',$("#fecha_seguimiento").val());
            data_file.append('fecha_vencimiento',$("#fecha_vencimiento").val());

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=proveedor%2Fdocumentacion'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                cache: false,
                contentType: false,
                processData: false,
                data : data_file,
                success: function (resp) {
                    $('#loading').addClass('hide');
                    lanzaRespuesta(titulo_msg, resp, false);
                    if(resp['success'] == 1){
                        var cadena = '';
                        var array = [];
                        $.each(resp['data'], function( index, value ) {
                            cadena+= '<tr id = "'+value['id_documento']+'">';
                            cadena+= '<td>'+value['descripcion']+'</td>';
                            cadena+= '<td class="text-center">'+value['fecha_seguimiento']+'</td>';
                            cadena+= '<td class="text-center">'+value['fecha_vencimiento']+'</td>';
                            cadena+= '<td class="text-center"><span id = "'+value['id_documento']+'" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_documento('+value['id_documento']+')"></span> <span id = "'+value['id_documento']+'" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('+"'"+value['nombre']+"'"+')"></span></td>';
                            cadena+= '</tr>';
                            array.push(value['id_documento_proveedor']);
                        });

                        $("#lista_documentos tbody").html(cadena);
                        $("#documento").val(null).trigger('change');
                        $("#file").val('').trigger('change');
                        $("#fecha_seguimiento").val('');
                        $("#fecha_vencimiento").val('');
                    }
                }
            });
        });
    });

   $(document).ready(function () {
	   var data = [];
	   data['success'] = 0;
        $('#fecha_seguimiento').on('change', function () {
            var fechaSeguimiento = $(this).val();
            var fechaVencimiento = $('#fecha_vencimiento').val();

            if (fechaVencimiento && fechaSeguimiento > fechaVencimiento) {
				data['msg'] = '<label>La fecha de seguimiento no puede ser mayor a la fecha de vencimiento.</label>';
				 lanzaRespuesta(titulo_msg, data, false);
                $(this).val('');
            }
        });

        $('#fecha_vencimiento').on('change', function () {
            var fechaVencimiento = $(this).val();
            var fechaSeguimiento = $('#fecha_seguimiento').val();

            if (fechaSeguimiento && fechaSeguimiento > fechaVencimiento) {				
				data['msg'] = '<label>La fecha de seguimiento no puede ser mayor a la fecha de vencimiento.</label>';
				lanzaRespuesta(titulo_msg, data, false);
                $('#fecha_seguimiento').val('');
            }
        });
    });

    function verdocumento(nombre){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/proveedores/'+nombre;
        $("#visor").error(function() {
           $("#visor").hide();
           $("#visor_pdf").show();
           $("#visor_pdf").attr("src",src);
        }).attr("src", src);
        $("#visor").show();
        $("#visor_pdf").hide();
        $("#visor_archivo").modal('show');
    }

    var id_borrar = '';
    function quitar_documento(id_fila){
        id_borrar = id_fila;
        lanzaConfirmacion('<label>Eliminacion documentos</label>','<label>Realmente desea eliminar este documento</label>', 'eliminar_documento()');
    }

    function eliminar_documento(){
        $('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=proveedor%2Feliminardocumento'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id_documento': id_borrar},
            success: function (resp) {
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, resp, false);
                $("#lista_documentos tbody #"+id_borrar).remove();
                id_borrar = '';
                opciones = '';
                $.each(resp['data'], function(index, value) {
                    opciones+= '<option value='+index+'>'+value+'</option>';
                });
                $("#documento").append(opciones);
            }
        });
    }
</script>