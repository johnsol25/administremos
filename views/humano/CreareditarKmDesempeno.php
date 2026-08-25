<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker


/* @var $this yii\web\View */
/* @var $model app\models\IndicadorDesempeno */
/* @var $form yii\widgets\ActiveForm */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _crearEditarKmdesempeño");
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
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['kmdesempeno'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class = "col-md-12">     
                                <div>
                                    <div class="col-md-6">
                                        <?= $form->field($model, 'fecha_programacion')->widget(DatePicker::classname(), [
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
                                                    $('#indicadordesempeno-fecha_ejecucion').val('');
                                                    $('#indicadordesempeno-fecha_ejecucion').parent().kvDatepicker('setStartDate',$('#indicadordesempeno-fecha_programacion').val());
                                                }"
                                            ]
                                        ]);
                                        ?>
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>

                                    <div class="col-md-6">
                                         <?= $form->field($model, 'fecha_ejecucion')->widget(DatePicker::classname(), [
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
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                    
                                    // echo "<pre>";print_r($array_empleados);
                                        echo $form->field($model, 'id_empleado')->widget(Select2::classname(), [
                                            'data' => $array_empleados,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione empleado..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                    
                                    // echo "<pre>";print_r($array_empleados);
                                        echo $form->field($model, 'id_variable_control')->widget(Select2::classname(), [
                                            'data' => $array_var_control,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione variable de Control..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>                               
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'valor_var_programacion')->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'valor_var_ejecucion')->textInput(['maxlength' => true]) ?>
                                </div>                               

                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-3">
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
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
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
?>
<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN KILOMETRAJES DE DESEMPEÑO</label>';
    $(function() {
        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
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
            $btn.button('reset');
        });
    });
</script>

