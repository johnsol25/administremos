<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoRestriccion;
use kartik\file\FileInput;


/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _formulario_prueba");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r([$id_form][0]);die;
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

    select option, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo)?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['humano/listapruebas','id_form'=>[$id_form][0]], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'],

                             // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'codigo')->textInput(['value' => 0]) ?>
                                <?= $form->field($model, 'identificacion_evaluado')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
								<?= $form->field($model, 'lugar_expedicion')->textInput(['value' => '-']) ?>
								<?= $form->field($model, 'id_categoria_licencia')->textInput(['style' =>'width:100px !important; height:0px !important;' ]) ?>
								<?= $form->field($model, 'fecha_validez_licencia')->textInput(['style' =>'width:100px !important; height:0px !important;' ]) ?>
                                <?= $form->field($model, 'nombre_evaluado')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'apellido_evaluado')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'genero')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'fecha_nacimiento')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'correo_electronico')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'identificacion_evaluador')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'nombre_evaluador')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'apellido_evaluador')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'firma_evaluado')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'firma_evaluador')->textInput(['style' =>'width:100px !important; height:0px !important;' ]); ?>
                                <?= $form->field($model, 'id_empresa')->textInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <?= $form->field($model, 'id_configuracion_prueba')->textInput(['value' => 1]) ?>
                                <?= $form->field($model, 'usuario_id')->textInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'activate')->textInput(['value' => 1]) ?>
                                <?= $form->field($model, 'fecha_creacion')->textInput(['value' => date('Y-m-d H:i:s')]) ?>
                                <?= $form->field($model, 'estado_prueba')->textInput(['value' => 'aprobado']) ?>
                                <?= $form->field($model, 'firma_evaluado')->textInput(['style' =>'width:100px !important; height:0px !important;']) ?>
                                <?= $form->field($model, 'firma_evaluador')->textInput(['style' =>'width:100px !important; height:0px !important;']) ?>
                                <?= $form->field($model, 'tipo_prueba')->textInput(['style' =>'width:100px !important; height:0px !important;']) ?>
								<?= $form->field($model, 'id_definicion_prueba')->textInput(['value' => 0]) ?>
                                <input type="hidden" id="id" name="id" value = "<?=$model->id_prueba?>">
                                <input type="hidden" id="id_tipo_prueba" name="id_tipo_prueba" value = "<?=$id_tipo_prueba?>">
                                <input type = "hidden" id = "id_form" name = "id_form" value = "<?=[$id_form][0]?>">
                            </div>


                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <?php
                                        echo $form->field($model, 'grupo_trabajo')->widget(Select2::classname(), [
                                            'data' => $array_grupo_trabajo,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione empresa...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    Cargarevaluados(this.value);
                                                }",
                                               "select2:unselect" => "function() {

                                                }"
                                            ] 
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div> 
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-4">
                                    <?= $form->field($model, 'fecha_realizacion')->widget(DatePicker::classname(), [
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
                                            }"
                                        ]
                                    ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-8">
                                    <?php
                                       echo $form->field($model, 'id_tipo_prueba')->widget(Select2::classname(), [
                                            'data' => $array_clase_documento,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione tipo de prueba..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    Tipoprueba(this.value);
                                                }",
                                               "select2:unselect" => "function() {

                                                }"
                                            ] 
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                    // echo "<pre>";print_r($model);
                                       echo $form->field($model, 'id_evaluado')->widget(Select2::classname(), [
                                            // 'data' => $array_evaluados,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione evaluado..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    $('#identificacion').val('');
                                                    $('#id_categoria_licencia').html('');
                                                    $('#fecha_vencimiento_lic').html('');
                                                    $('#nolicencia').html('');
                                                    $('#id_categoria_licencia').html('');
                                                    Cargardatosevaluado(this.value);
                                                }",
                                               "select2:unselect" => "function() {
                                                    $('#identificacion').val('');
                                                    $('#id_categoria_licencia').html('');
                                                    $('#fecha_vencimiento_lic').html('');
                                                    $('#nolicencia').html('');
                                                    $('#id_categoria_licencia').html('');
                                                }"
                                            ] 
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div> 
                                <div class="col-md-6">
                                    <?php
                                        echo Html::label('CC').'<br/>';
                                        echo Html::label($array_identificacion[$model->id_evaluado], 'identificacion', ['id' => 'identificacion', 'name' => 'identificacion', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                        echo Html::label('No. licencia').'<br/>';
                                        echo Html::label($array_identificacion[$model->id_evaluado], 'nolicencia', ['id' => 'nolicencia', 'name' => 'nolicencia', 'class' => 'form-control']);
                                    ?>
                                </div> 
                                <div class="col-md-6">
                                    <?php
                                        echo Html::label('Fecha vencimiento').'<br/>';
                                        echo Html::label($array_documentos[$model->id_evaluado], 'fecha_vencimiento_lic', ['id' => 'fecha_vencimiento_lic', 'name' => 'fecha_vencimiento_lic', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                        echo Html::label('Categoría licencia').'<br/>';
                                        echo Html::label($array_categoria[$model->id_evaluado], 'categoria', ['id' => 'id_categoria_licencia', 'name' => 'id_categoria_licencia', 'class' => 'form-control']);
                                    ?>
                                </div> 
                                <div class="col-md-6">
                                    <?php
                                    
                                    // echo "<pre>";print_r($model);
                                       echo $form->field($model, 'id_evaluador')->widget(Select2::classname(), [
                                            'data' => $array_evaluador,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione evaluador..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    Cargardatosevaluador(this.value);
                                                }",
                                               "select2:unselect" => "function() {
                                                    $('#identificacion').val('');
                                                }"
                                            ] 
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12"> 
                                <div class="col-md-10">
                                    <label>Prueba a cargar</label>
                                    <?php
                                        echo FileInput::widget([
                                            'name' => 'prueba_cargue',
                                            'id' => 'prueba_cargue',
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
                                                'showUpload' => false,
                                                // 'showRemove' => false,
                                                'showDelete' => false,
                                                'browseClass' => 'btn btn-primary btn-block',
                                                'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                'browseLabel' =>  'Examinar',
                                                'initialPreviewAsData'=> true,
                                                'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
                                            ]
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-2">
                                    <?php
                                        echo $form->field($model, 'calificacion')->textInput(['maxlength' => true]);
                                    ?>
                                </div>  
                            </div>


                            <div class = "col-md-12">
                                <div class="col-md-12">
                                    <?php
                                        echo $form->field($model, 'observacion')->textInput(['maxlength' => true]);
                                    ?>
                                </div>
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
    var titulo_msg = '<label>CREACIÓN PRUEBA</label>';
    var array_asociacionrestriccion = <?php echo json_encode($array_asociacionrestriccion); ?>;
    var array_categoria = <?php echo json_encode($array_categoria); ?>;
    var array_empleados = <?php echo json_encode($array_empleados); ?>;
    var array_documentos = <?php echo json_encode($array_documentos); ?>;
    var array_genero = <?php echo json_encode($array_genero); ?>;
    var Definicion_prueba = <?php echo json_encode($Definicion_prueba); ?>;
    var array_evaluados = <?php echo json_encode($array_evaluados); ?>;
    var array_clase_documento = <?php echo json_encode($array_clase_documento); ?>;

    $(function() {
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

            if($('#prueba-identificacion_evaluado').val() == $('#prueba-identificacion_evaluador').val()){
                data['success'] = 0;
                data['msg'] = '<label>El evaluador no puede ser la misma persona a evaluar</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            $btn.button('reset');
        });
    })
// calificacion    int(3)      NO              select,insert,update,references 
// estado_prueba   varchar(25) latin1_swedish_ci   NO              select,insert,update,references 

    function Cargardatosevaluado(obj){
        console.log(array_documentos[obj]);
        $('#prueba-identificacion_evaluado').val(array_empleados[obj]['identificacion']);
        $('#prueba-nombre_evaluado').val(array_empleados[obj]['nombre']);
        $('#prueba-apellido_evaluado').val(array_empleados[obj]['apellido']);
        $('#prueba-fecha_nacimiento').val(array_empleados[obj]['fecha_nacimiento']);
        $('#prueba-correo_electronico').val(array_empleados[obj]['correo_electronico']);
        $('#prueba-firma_evaluado').val(array_empleados[obj]['firma']);
        $('#prueba-genero').val(array_genero[obj]);
       
        $('#identificacion').html(array_empleados[obj]['identificacion']);
        $('#fecha_vencimiento_lic').html(array_documentos[obj]);
        if($('#fecha_vencimiento_lic').html()){
            $('#nolicencia').html(array_empleados[obj]['identificacion']);
             $('#prueba-fecha_validez_licencia').val(array_documentos[obj]);
        }else{
            $('#nolicencia').html('');
            $('#prueba-fecha_validez_licencia').val('');
        }  
        $('#id_categoria_licencia').html(array_categoria[obj]);

    }
    function Cargardatosevaluador(obj){
        console.log(obj);
        $('#prueba-identificacion_evaluador').val(array_empleados[obj]['identificacion']);
        $('#prueba-nombre_evaluador').val(array_empleados[obj]['nombre']);
        $('#prueba-apellido_evaluador').val(array_empleados[obj]['apellido']);
        $('#prueba-firma_evaluador').val(array_empleados[obj]['firma']);

    }

    function Cargarevaluados(obj){
        $('#prueba-id_evaluado').find('option').remove().end();
           var opciones = '';     
        $.each(array_evaluados[obj], function( index, value ) {
                opciones+= '<option value='+index+'>'+value+'</option>';
        });
        $('#prueba-id_evaluado').append(opciones);
        $('#prueba-id_evaluado').val('').trigger('change');
    }

    function Tipoprueba(obj){
        $('#prueba-tipo_prueba').val(array_clase_documento[obj]);
    }

</script>







