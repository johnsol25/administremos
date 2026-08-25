<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\widgets\FileInput;

//exit("FIN");
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_Instrumento_Teoría-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];


$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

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

    label{
         height: auto !important;
    }
</style>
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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA DE DATOS DE CONFIABILIDAD</label></div>
                        <div class="panel-body">
							<div class="row col-xs-12">
								<p>
									<?php 
										if(isset($permisos[2])){
											echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Novedad', ['creardatosconfiabilidad'], ['class' => 'btn btn-default']);
										}
									?>
								</p>
								<br/>
								<br/>
							</div>

                            <?php ActiveForm::begin(['action' =>'index.php?r=humano%2Flistadatosconfiabilidad', 'id' => '', 'method' => 'post',]); ?>
                                <br/>

                                <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div> 
                                 <div class="col-md-3"><label><b> Fechas </b></label></div>
                                 <div class="col-md-4">
                                        <?php
                                            echo DatePicker::widget([
                                                'name' => 'fecha_inicio',
                                                'id' => 'fecha_inicio',
                                                'value' => $fecha_inicio,
                                                // 'type' => DatePicker::TYPE_INPUT,
                                                'pickerButton' => false,
                                                'options' => ['placeholder' => 'Fecha inicio'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    'todayHighlight' => true,
                                                    'autoWidget' => true,
                                                ],
                                                'pluginEvents' => [
                                                    "changeDate" => "function(e) {
                                                        $('#fecha_fin').val('');
                                                        $('#fecha_fin').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div>

                                    <div class="col-md-4">
                                        <?php
                                            echo DatePicker::widget([
                                                'name' => 'fecha_fin',
                                                'id' => 'fecha_fin',
                                                'value' => $fecha_fin,
                                                'pickerButton' => false,
                                                'options' => ['placeholder' => 'Fecha fin'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    'todayHighlight' => true,
                                                    'autoWidget' => true,
                                                    'startDate' => $fecha_inicio,
                                                ],
                                                'pluginEvents' => [
                                                   "changeDate" => "function(e) {
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div>
 
                                
                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Factor calificación confiabilidad humana</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_clas_conf_rrhh',
                                            'name' => 'id_clas_conf_rrhh',
                                            'data' => $array_clasificacion_confiabilidad,
                                            'value' => (isset($data['id_clas_conf_rrhh']))?$data['id_clas_conf_rrhh']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Calificación confiabilidad...',
                                                'class' => 'requerido ',
                                                'data-id' => 'clasificacion_confiabilidad',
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
                                <div class="col-md-3"><label><b>Nombre y apellido funcionario</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'empleado_id',
                                            'name' => 'empleado_id',
                                            'data' => $array_empleados,
                                            'value' => (isset($data['empleado_id']))?$data['empleado_id']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Nombre del empleado...',
                                                'class' => 'requerido ',
                                                'data-id' => 'empleado_id',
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
                                
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                     <?= Html::submitButton('Realizar búsqueda', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>

                                    <!-- <button id="Enviar" type="submit" onclick='validarcampos()' class="btn btn-primary">Realizar busqueda</button> -->
                                </div><br/>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var titulo_msg = '<label>BÚSQUEDA DATOS CONFIABILIDAD</label>';
    $("#enviar").hover(function() {
            $(".panel-body .camposPregunta input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];
            // if($('#nombre').val() && $('#codigo').val()){
            //     data['success'] = 0;
            //     data['msg'] = '<label>No es posible realizar la busqueda con un nombre y código, llene solo uno.</label>';          
            //     event.preventDefault();
            //     $btn.button('reset');
            //     $('#loading').addClass('hide');
            //     lanzaRespuesta(titulo_msg, data);return false;
            // }
            // if($('#nombre').val() && !$('#codigo').val()){
            //     $('#codigo').val('');
            // }
            // if(!$('#nombre').val() && $('#codigo').val()){
            //     $('#nombre').val('');
            // }

            $btn.button('reset');
        });

</script>