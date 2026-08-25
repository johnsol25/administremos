<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\web\JsExpression;
use yii\helpers\Url;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_ordenes_trabajo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($datos);die;
// die;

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
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Ftareasweibull', 'id' => '', 'method' => 'post',]); ?>
                                <br/>

                                <div class="col-md-3"><label><b>Fecha inicio</b></label></div>  
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_inicio',
                                            'id' => 'fecha_inicio',
                                            // 'type' => DatePicker::TYPE_INPUT,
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
                                                    $('#fecha_final').val('');
                                                    $('#fecha_final').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_final',
                                            'id' => 'fecha_final',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha final'],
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
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Activo/vehículo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 <> 'nombre')
                                                  $array[$value['nombre']] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_activo',
                                            'name' => 'id_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione vehículo/activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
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
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Parte</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_parte',
                                            'name' => 'id_parte',
                                            'data' => $array_general_parte,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione parte ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Parte',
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
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Referencia Inteligente</b></label></div>
                                <div class="col-md-9">
									<input type="text" id="referencia_inteligente" name="referencia_inteligente" class="form-control">
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Tarea</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'name' => 'id_tarea_politica',
                                            'id' => 'id_tarea_politica',
                                            // 'data' => $array_tareas,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tarea ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Complemento',
                                            ],
                                            'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 3,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fbusquedatareasajax',
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#id_tarea_politica").focus();
														return {
															results: $.map(data, function (item) {
																return {
																	text: item.nombre,
																	id: item.id_tarea_politica
																}
															})
														};
													}'),
													'cache' => true
												],
											],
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
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								
                                <div class="col-md-3"><label><b>Zona Máquina</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_zona_maquina',
                                            'name' => 'id_zona_maquina',
                                            'data' => $array_zonamaquina,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione zona de máquina ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Zona de máquina',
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
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Política</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_politica',
                                            'name' => 'id_politica',
                                            'data' => $array_politica,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione política ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Politica',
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
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	var titulo_msj = '<label>Busqueda Tareas</label>';
	$(document).ready(function(){
		$('#Enviar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			data = [];
			var dato_digitado = 'N';
			$(".panel-body input, select, textarea").each(function() {
				valor = this.value;
				if(this.id == 'origen' || this.id == 'metodo'){
					valor = null;
				}else{
					if(this.value != '')
						dato_digitado = 'S';
				}
			});

            if(dato_digitado == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir por lo menos un parámetro para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
		}); 
	});
</script>