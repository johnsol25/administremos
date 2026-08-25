<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Contratante */
/* @var $form yii\widgets\ActiveForm */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el contratante ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-contratante");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$array_clase_empleado=Yii::$app->params['clase_empleado_contratante'];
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

    select, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    #lista_documentos{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;  
    }

</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 col-xs-12 clearfix"><br/></div>

                    <?php $form = ActiveForm::begin([
                        'options'=>['enctype'=>'multipart/form-data'] // important
                    ]); ?>
                        <div class= "col-md-12 col-xs-12 hide">
                            <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                        </div>
                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-4 col-xs-12">
                                <?php
                                    if(empty($model->id_tributaria)){
                                        echo $form->field($model, 'id_tributaria')->textInput(['maxlength' => true]);
                                    }else{
                                        echo '<label>Identificación(NIT)</label><br><label class="form-control">'.strtoupper($model->id_tributaria).'</label>';
                                    }
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <?php
                                    if(empty($model->codigo) || isset($permisos[11])){
                                        echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
                                    }else{
                                        echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
                                    }
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <?=$form->field($model, 'id_ciudad')->widget(Select2::classname(), [
                                        'data' => $lista_ciudades,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ciudad...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                        </div>
                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-8 col-xs-12">
                                <?= $form->field($model, 'descripcion')->textInput(['maxlength' => true]) ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'direccion')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'celular')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'telefono')->textInput() ?>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'fax')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <?= $form->field($model, 'apartado_postal')->textInput(['maxlength' => true]) ?>
                            </div>
                            
                            <div class="col-md-4 col-xs-12">
                                <?=$form->field($model, 'nombre_comercial')->textInput(['maxlength' => true])?>
                            </div>
                        </div>    
                            <!--
                            <div class="col-md-4 col-xs-12">
                                <?=$form->field($model, 'calificacion')->textInput()?>
                            </div>
                            -->
                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-4 col-xs-12">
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

                        <div class = "col-md-12 col-xs-12">
                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-11 col-xs-9" style="left:-14px"><b><label>Empleados</label></b></div>
                                <div id="Nempleado" class="col-md-1 col-xs-3 btn-default btn btn-sm text-right">
                                    <span class="glyphicon glyphicon-plus" title="Agregar empleado"></span> <label>Agregar</label>
                                </div>
                            </div>
                            <div class = "col-md-12 col-xs-12">
                                <div id="Divempleados" class="panel panel-default col-md-12 col-xs-12">
                                    <?php
                                    $indice = 1;
                                    if(!isset($empleados) || count($empleados) < 1) $empleados = ['area' => null];
                                    foreach ($empleados as $key => $value) {
                                        ?>
                                        <div class="col-md-12 col-xs-12 clearfix"><br/></div>
                                        <div id="<?=$indice?>">
                                            <?php if($indice>1){ ?>
                                                <div class="col-md-12 col-xs-12 clearfix"><span onclick="QEmpleado(this)" data-id = "'<?=$indice?>'" class=" btn btn-danger btn-sm glyphicon glyphicon-remove text-danger btn" title="Eliminar empleado" aria-hidden="true" style="position: absolute; right: -11px; top: -15px;"></span></div>
                                            <?php } ?>

                                            <div class = "col-md-7 col-xs-12">
                                                <h3 style="position: absolute;left: -10px;top: 7px;"><?=$indice?>.</h3> 
                                                <?= Html::label('Nombre área', 'area') ?>
                                                <?= Html::textInput('area', $value['area'], ['id'=> 'area', 'class' => 'form-control claseArea', 'placeholder' => 'Digite area ...']) ?>
                                            </div>
                                            <div class = "col-md-5 col-xs-12">
                                                <?= Html::label('Nro Documento', 'nro_documento') ?>
                                                <?= Html::textInput('nro_documento', $value['nro_documento'], ['id'=> 'nro_documento', 'class' => 'form-control claseNrodocumento', 'placeholder' => 'Digite Nro Documento...']) ?>
                                            </div>
                                            <!-- <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div> -->
                                            <div class = "col-md-7 col-xs-12">
                                                <?= Html::label('Nombre empleado', 'empleado') ?>
                                                <?= Html::textInput('empleado', $value['nombre'], ['id'=> 'empleado', 'class' => 'form-control claseEmpleado', 'placeholder' => 'Digite empleado...']) ?>
                                            </div>
                                            <div class = "col-md-5 col-xs-12">
                                                <?= Html::label('Cargo', 'cargo') ?>
                                                <?= Html::textInput('cargo', $value['cargo'], ['id'=> 'cargo', 'class' => 'form-control claseCargo', 'placeholder' => 'Digite cargo ...']) ?>
                                            </div>
                                            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                                            <div class = "col-md-7 col-xs-12">
                                                <?= Html::label('Correo electrónico', 'correo') ?>
                                                <?= Html::textInput('correo', $value['correo_electronico'], ['id'=> 'correo', 'class' => 'form-control claseCorreo', 'placeholder' => 'Digite correo electrónico ...']) ?>
                                            </div>                                        
                                            <div class = "col-md-5 col-xs-12">
                                                <?= Html::label('Télefonos', 'telefono') ?>
                                                <small class="text-danger"><b>(número1-número2-numero3....)</b></small>
                                                <?= Html::textInput('telefono', $value['telefono'], ['id'=> 'telefono', 'class' => 'form-control claseTelefono', 'placeholder' => 'Digite télefonos ...']) ?>
                                            </div>
                                            <div class = "col-md-12 col-xs-12">
                                                <?= Html::label('Dirección', 'direccion') ?>
                                                <?= Html::textInput('direccion', $value['direccion'], ['id'=> 'correo', 'class' => 'form-control claseDireccion', 'placeholder' => 'Digite dirección...']) ?>
                                            </div>  

                                            <div class="col-md-7 col-xs-12">
                                                <?php
                                                    echo '<label class="control-label">Clase empleado</label>';
                                                    echo Select2::widget([
                                                        'name' => 'clase_empleado',
                                                        'data' => Yii::$app->params['clase_empleado_contratante'],
                                                        'value' => $value['responsable'],
                                                        'options' => [
                                                            'placeholder' => 'Selecciones la clase del empleado ...',
                                                            'multiple' => false
                                                        ],
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-12 col-xs-12 clearfix"><hr/></div>
                                        </div>
                                        <?php
                                        $indice++;
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class = "col-md-12 col-xs-12">
                            <div class="col-md-12 col-xs-12">
                                <?= $form->field($model, 'observaciones')->textarea(['rows' => 6]) ?>
                            </div>
                        </div>
                        <div class = "col-md-12 col-xs-12">
                            <div class="form-group col-md-12 col-xs-12 text-right">
                                <?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
                            </div>
                        </div>
                    <?php ActiveForm::end(); ?>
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
    var titulo_msg = '<label>CREACIÓN CONTRATANTE</label>';
    var elementos = <?=$indice?>;
    var array_clase_empleado = <?php echo json_encode($array_clase_empleado, JSON_FORCE_OBJECT)?>;

    $(function() {
        $( "#Nempleado" ).click(function() {
            data = [];
            var valido = 'S';
            var respuesta = validarCampos();
            if(respuesta){
                valido = 'N';
            } 

            if(valido == 'S'){
                var cadena = '<div id='+elementos+'>';
                cadena+= '<div class="col-md-12 clearfix"><span onclick="QEmpleado(this)" data-id = "'+elementos+'" class=" btn btn-danger btn-sm glyphicon glyphicon-remove text-danger btn" title="Eliminar empleado" aria-hidden="true" style="position: absolute; right: -11px; top: -15px;"></span></div>';
                cadena+= '<div class = "col-md-7"><h3 style="position: absolute;left: -10px;top: 7px;">'+elementos+'.</h3>';
                cadena+= '<label>Nombre área</label><input type="text" id="area'+elementos+'" class="form-control claseArea" name="area'+elementos+'" placeholder="Digite área ..." style="form-control claseArea"></div>';
                cadena+= '<div class = "col-md-5 col-xs-12"><label>Nro documento</label><input type="text" id="nro_documento'+elementos+'" name="nro_documento'+elementos+'" class="form-control claseNrodocumento" placeholder="Digite nro documento ..."></div>';
                cadena+='<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';
                cadena+= '<div class = "col-md-7 col-xs-12"><label>Nombre empleado</label><input type="text" id="empleado'+elementos+'" name="empleado'+elementos+'" class="form-control claseEmpleado" placeholder="Digite empleado ..."></div>';
                cadena+= '<div class = "col-md-5 col-xs-12"><label>Cargo</label><input type="text" id="cargo'+elementos+'" name="cargo'+elementos+'" class="form-control claseCargo" placeholder="Digite cargo ..."></div>';
                cadena+= '<div class = "col-md-7 col-xs-12"><label>Correo electrónico</label><input type="text" id="correo'+elementos+'" name="correo'+elementos+'" class="form-control claseCorreo" placeholder="Digite correo ..."></div>';
                cadena+= '<div class = "col-md-5 col-xs-12"><label for="telefono">Télefonos</label><small class="text-danger"><b>(número1-número2.numero3....)</b></small><input type="text" id="telefono'+elementos+'" name="telefono'+elementos+'" class="form-control claseTelefono" placeholder="Digite teléfonos ..."></div>';
                cadena+= '<div class = "col-md-12 col-xs-12"><label>Dirección</label><input type="text" id="direccion'+elementos+'" name="direccion'+elementos+'" class="form-control claseDireccion" placeholder="Digite dirección ..."></div><div class="col-md-12"><hr/></div>';
                cadena+='<div class="col-md-7 col-xs-4"><label>Clase de empleado</label><select class="form-control claseClaseEmpleado" name="clase_empleado'+elementos+'" data-id="'+elementos+'" id="clase_empleado'+elementos+'"></div>';
				$.each(array_clase_empleado, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
                cadena+= '</div>';
                $("#Divempleados").append(cadena);

                //Array de temáticas
                $("#clase_empleado"+elementos).select2({
                    placeholder: "Seleccione clase de empleado...",
                    multiple: false,
                    theme: "krajee",
                }).on("select2:select", function(e) { 
                });

                $("#clase_empleado"+elementos).val('').trigger('change');

                elementos++;
            }else{
                data['success'] = 0;
                data['msg'] = respuesta;
                lanzaRespuesta('<label>CREACIÓN CONTRATANTE - EMPLEADOS</label>', data);
            }
        });

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->id_tributaria?>'){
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
                $("#"+this.id).select();
                $("#"+this.id).blur();
                $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            var caract = new RegExp(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/);
            if ($('#contratante-correo_electronico').val() && caract.test($('#contratante-correo_electronico').val()) == false){
                event.preventDefault();
                data['success'] = 0;
                data['msg'] = '<label>Digite un correo valido.</label>';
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
                data['msg'] = '<label>La información digitada es incorrecta.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            // Validar información empleados
            var total_campos = 0;var digitados = 0;
            $("#Divempleados div div input").each(function(index){
                if(this.value)
                    digitados++;

                total_campos++;
            });
            if(digitados >0 && digitados <total_campos){
                data['success'] = 0;
                data['msg'] = '<label>Complete la información de los empleados.</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }
            if(digitados == total_campos){
                // validar datos empleado
                var respuesta = validarCampos();
                if(respuesta){
                    event.preventDefault();
                    $btn.button('reset');
                    $('#loading').addClass('hide');
                    data['success'] = 0;
                    data['msg'] = respuesta;
                    lanzaRespuesta('<label>CREACIÓN CONTRATANTE - EMPLEADOS </label>', data);return false;
                }
            }

            //validar que no haya un tipo de documento con el mismo código
            if($("#contratante-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=contratante%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#contratante-codigo").val(), 'edicion': '<?=$model->id_contratante?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>El contratante que desea crear ya existe</label>';  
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

    function validarCampos(){
        $(".claseArea").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseEmpleado").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseCargo").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseCorreo").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseTelefono").each(function(){
            $(this).css('border-color', '');
        });

        var msg = '';
        $(".claseNrodocumento").each(function(){
            var numeros = this.value.split("-");
            var obj = this;
            $.each(numeros, function( index, value ) {
              if(value){
                var patron =  /^[0-9]+$/;
                if(!patron.test(value)){
                    msg = '<label>El nro documento son solo números.<br/></label>';
                    $(obj).css('border-color', '#a94442');
                }
              }
            });

            if(this.value == ''){
                msg = '<label>Dígite el número de nro documento del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });

        $(".claseArea").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El área del empleado tiene caracteres no válidos.</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el área del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseEmpleado").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El nombre del empleado tiene caracteres no válidos.</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el nombre del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseCargo").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El nombre del cargo tiene caracteres no válidos.</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el cargo del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseCorreo").each(function(){
            //validacion para caracteres especiales
            var patron = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            if(!patron.test(this.value)){
                msg = '<label>El correo electrónico es incorrecto.</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el correo electrónico del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseTelefono").each(function(){
            var numeros = this.value.split("-");
            var obj = this;
            $.each(numeros, function( index, value ) {
              if(value){
                var patron =  /^[0-9]{7,10}$/;
                if(!patron.test(value)){
                    msg = '<label>El teléfono son solo números y debe tener entre 7 y 10 dígitos.<br/>En caso de tener más de un número, deben ser separados por <b>- sin espacios</b>.<br/><b><em>Ej. número1-número2</em></b></label>';
                    $(obj).css('border-color', '#a94442');
                }
              }
            });

            if(this.value == ''){
                msg = '<label>Dígite el número de teléfono del empleado.</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }
    }

    function QEmpleado(obj){
        console.log(obj);
        id_borrar = $(obj).attr('data-id');
        lanzaConfirmacion('<label>Eliminacion empleado contratante</label>','<label>¿Realmente desea eliminar este empleado?</label>', 'eliminar('+id_borrar+')');
    }

    function eliminar(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
        elementos=elementos-1;
    }
</script>