<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker; 

/* @var $this yii\web\View */
/* @var $model app\models\Contrato */
/* @var $form yii\widgets\ActiveForm */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_equipos);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    select option {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    .btnQ{
        position: absolute;
        right: -8px;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="row clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <input type="text" name="cant_rutas" id="cant_rutas" value=''>
                                
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-4">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);

                                        }else{
                                            echo Html::label('Código'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para editar el código debe tener el permiso y no ser parte del sistema"></span>', 'codigo');
                                            echo Html::label(strtoupper($model->codigo), 'codigo', ['class' => "form-control"]);
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'nro_contrato')->textInput(['maxlength' => true]);                                        
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'activate')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['estado_registro'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div>
                                    <div class="col-md-3">
                                        <?= $form->field($model, 'fecha_inicio_vigencia')->widget(DatePicker::classname(), [
                                            'options' => ['placeholder' => 'Seleccione fecha'],
                                            'readonly' => true,
                                            'language' => 'es',
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'todayHighlight' => true,
                                                'autoclose' => true,
                                                'endDate' => 'now',
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
                                                    $('#contrato-fecha_fin_vigencia').val('');
                                                    $('#contrato-fecha_fin_vigencia').parent().kvDatepicker('setStartDate',$('#contrato-fecha_inicio_vigencia').val());
                                                }"
                                            ]
                                        ]);
                                        ?>
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>

                                    <div class="col-md-3">
                                         <?= $form->field($model, 'fecha_fin_vigencia')->widget(DatePicker::classname(), [
                                            'options' => ['placeholder' => 'Seleccione fecha'],
                                            'readonly' => true,
                                            'language' => 'es',
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'todayHighlight' => true,
                                                'autoclose' => true,
                                            ],
                                        ]);
                                        ?>
                                       
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>  
                                    <div class="col-md-6">
                                        <?php
                                            echo $form->field($model, 'id_contratante')->widget(Select2::classname(), [
                                                'data' => $array_contratantes,
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione Contratante ...'],
                                                'pluginOptions' => [
                                                    'allowClear' => true
                                                ],
                                            ]);
                                        ?>
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>                                  
                                </div>
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-12">
                                    <?= $form->field($model, 'objeto')->textInput(['maxlength' => true]) ?>
                                </div>
                            </div>            


                            <div class="col-md-12 clearfix"><hr/></div>
                            <div class="col-md-11"><label><b>Rutas</b></label></div>
                            <div id="Nruta" onclick="CrearRuta()" class="col-md-1 btn-default btn btn-sm text-right">
                                <span class="glyphicon glyphicon-plus" title="Agregar Ruta"></span> Agregar
                            </div>
                            <div id="DivRutas" class="panel panel-default col-md-12"><br>
                            </div>

                            <div class = "col-md-12">
                                <div class="form-group col-md-12 text-right">
                                    <?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>    
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();
    
    Modal::begin([
        'id' => 'menuModulos',
        'header' => '',
        'footer' => '',
        'size'=>'modal-sm',
    ]);
        echo $objetos->MenuModulosNew($array_modulos);
    Modal::end();
?>

<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN CONTRATO</label>';
    var array_asociacion_rutas = <?php echo json_encode($array_asociacion_rutas)?>;
    var array_ciudad = <?php echo json_encode($array_ciudad)?>;
    var ruta=0;
    var data = [];

    $(function() {
        // Validar su hay asociaciones
        if(array_asociacion_rutas){
            $.each(array_asociacion_rutas, function(key, value) {
                var parametros = [];
                parametros['origen']=value['origen'];
                parametros['destino']=value['destino'];
                CrearRuta(parametros);
            });
        }else{ CrearRuta(); }

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $(".datepicker").datepicker("hide");
                $("#"+this.id).select();
                $("#"+this.id).blur();
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

            respuesta=ValidarRutas('revision_final');
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;     
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });

            if(!$("#contrato-fecha_inicio_vigencia").val() || !$("#contrato-fecha_fin_vigencia").val()){
                datos_completos = 'N';
            }

            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que se no haya errores en datos digitados segun modelo
            var datos_completos = 'S';
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que no haya un tipo de documento con el mismo código

            if($("#contrato-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=contrato%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#contrato-codigo").val(), 'edicion': '<?=$model->id_contrato?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>Ya existe un contrato con el mismo código o número.</label>';  
                            event.preventDefault();
                            $btn.button('reset');
                            $('#loading').addClass('hide');
                            lanzaRespuesta(titulo_msg, data);return false;
                        }else{
                            $btn.button('reset');
                            $('#loading').removeClass('hide');
                        }
                    }
                });
            }
            $btn.button('reset');
        });
    });

    function CrearRuta(parametros=null) {
        respuesta=ValidarRutas();
        if(respuesta){ 
            data['success']=0;
            data['msg']=respuesta;     
            event.preventDefault();
            $('#loading').addClass('hide');
            lanzaRespuesta(titulo_msg, data);return false;
        }

        ruta++;
        var cadena= '<div class="col-md-12 col-xs-12 div_rutas" id=ruta_'+ruta+'>'
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Origen</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_origen" name="select_origen_'+ruta+'" data-id="'+ruta+'" id="select_origen_'+ruta+'">';
        
        $.each(array_ciudad, function(key, value) {
            cadena+= '<option value = "'+key+'">'+value+'</option>';
        });

        cadena+= '</select></div>';
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Destino</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_destino" name="select_destino_'+ruta+'" data-id="'+ruta+'" id="select_destino_'+ruta+'">';
        
        $.each(array_ciudad, function(key, value) {
            cadena+= '<option value = "'+key+'">'+value+'</option>';
        });

        cadena+= '</select></div>';
        cadena+= '<span onclick="QRuta(this)" id = "'+ruta+'" class="glyphicon glyphicon-remove text-danger btn btnQ" title="Eliminar Ruta" aria-hidden="true" onclick="QRuta()"></br></br></div>';

        cadena+= '</div>';

        $("#DivRutas").append(cadena);
        $("#select_origen_"+ruta).select2({
            placeholder: "Seleccione origen...",
            allowClear: true,
            theme: "krajee",
        });

        $("#select_destino_"+ruta).select2({
            placeholder: "Seleccione destino...",
            allowClear: true,
            theme: "krajee",
        }).on("select2:select", function(e) {
        }).on("select2:unselect", function(e) {
        });

        if(parametros){
            $("#select_origen_"+ruta).val(parametros['origen']).trigger('change');
            $("#select_destino_"+ruta).val(parametros['destino']).trigger('change');

        }else{
            $("#select_origen_"+ruta).val('').trigger('change');
            $("#select_destino_"+ruta).val('').trigger('change');
        }

        if(ruta){
            $("#cant_rutas").val(ruta).trigger('change');
        }
    }

    function ValidarRutas(accion=null){
        var msg = '';
        var cont_rutas=0;
        
        $(".select_origen").each(function(){
            cont_rutas++;
            if(!$(this).val()){
                msg = '<label>Debe seleccionar todos los origenes de las rutas.</label>';
            }
        });

        $(".select_destino").each(function(){
            if(!$(this).val()){
                msg = '<label>Debe seleccionar todos los destinos de las rutas.</label>';
            }
        });

        if(accion=='revision_final'){
            if(cont_rutas==0) {
                msg = '<label>Debe Añadir por lo menos una ruta.</label>';
            }else{
                rutas=[];
                cant_rutas=$("#cant_rutas").val();
                for (var i = 1; i <=cant_rutas;  i+=1) {
                    if($("#select_origen_"+i).val() && $("#select_destino_"+i).val()){
                        ruta_revisar=$("#select_origen_"+i).val()+'-'+$("#select_destino_"+i).val();
                        if(rutas.includes(ruta_revisar)){
                            msg = '<label>Existen rutas duplicadas.</label>';
                        }else{
                            rutas.push(ruta_revisar);
                        }
                    }
                }
            }
        }

        if(msg != ''){
            return msg;
        }      
    }

    function QRuta(obj){
        id_borrar = $(obj).attr('id');
        lanzaConfirmacion('<label>Eliminacion Ruta</label>','<label>¿Realmente desea eliminar ésta ruta?</label>',"EliminarElementos('ruta_"+id_borrar+"')");
    }

    function EliminarElementos(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
    }

</script>