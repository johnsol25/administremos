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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_reporte_novedades-vehiculo");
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
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA NOVEDADES</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Flistarepnovedades', 'id' => '', 'method' => 'post',]); ?>
                                <div class="col-md-3"><label><b>Número Novedad</b></label></div> 
                                <div class="col-md-3">
                                    <input type="text" id="id_alistamiento" name="id_alistamiento" class="form-control">
                                </div>

								<div class="col-md-1"></div>

                                <div class="col-md-2"><label><b>Id Sistema Gestor</b></label></div> 
                                <div class="col-md-3">
                                    <input type="text" id="id_sistema_operaciones" name="id_sistema_operaciones" class="form-control">
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Fecha Reporte</b></label></div>  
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

								<div class="col-md-3"><label><b>Estado Novedad</b></label></div>  
								<div class="col-md-9">
									<?php
										echo Select2::widget([
											'id' => 'id_estado',
											'name' => 'id_estado',
											'data' => $array_estado_novedad,
											'value' => $array_estado_novedad['Sin gestionar'],
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione estado novedad ...',
												'class' => 'requerido',
												'data-id' => 'Estado Novedad',
											],
											'pluginOptions' => [
												'allowClear' => true, 
												'multiple' => true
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
                                                'placeholder' => 'Seleccione activo ...',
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

                                <div class="col-md-3"><label><b>Subproceso</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_subproceso',
                                            'name' => 'id_subproceso',
                                            'data' => $array_subproceso,
                                            'value' => (isset($data['id_subproceso']))?$data['id_subproceso']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione subproceso ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Subproceso',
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

                                <div class="col-md-3"><label><b>Modo Detección</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_modo_deteccion',
                                            'name' => 'id_modo_deteccion',
                                            'data' => $array_modo_deteccion,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione modo detección ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Modo Detección',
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

                                <div class="col-md-3"><label><b>Solución Novedad</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_solucion_novedad',
                                            'name' => 'id_solucion_novedad',
                                            'data' => $array_solucion_novedad,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione solución novedad ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Modo Detección',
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

                                <div class="col-md-3"><label><b>Lugar Operación</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_lugar_operacion',
                                            'name' => 'id_lugar_operacion',
                                            'data' => $array_lugar_operacion,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Lugar Operación ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Modo Detección',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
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
	var titulo_msj = '<label>Busqueda Novedades</label>';
	$(document).ready(function(){
		$('#Enviar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			data = [];
			if(!$('#id_alistamiento').val()){
				if(!$('#fecha_inicio').val() || !$('#fecha_final').val()){
					data['success'] = 0;
					data['msg'] = '<label>Se debe elegir un rango de fechas para realizar la busqueda</label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}

				if(diasEntreFechas($('#fecha_inicio').val(), $('#fecha_final').val()) > 365){
					data['success'] = 0;
					data['msg'] = '<label>El rango de fechas de reporte no puede ser mayor a un año. <br/><small class="text-danger"><b>Entre la fecha de inicio y fin, no puede haber más de un año</b></small></label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}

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
			}
		}); 
	});
</script>