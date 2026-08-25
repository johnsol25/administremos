<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\file\FileInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\DatePicker;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;
use yii\widgets\MaskedInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista registroIncAcc-victimas");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$array_vehiculos = [];
foreach ($vehiculos_empresa as $key => $value) {
    foreach ($value as $key1 => $value1) {
        if($key1 <> 'nombre')
          $array_vehiculos[$value['nombre']] = $value1;  
    }
}
// echo "<pre>permiso";print_r($permisos);die;
// Se traen todos los conductores porque se deben mostrar todos los registros inc/acc reportados asi el conductor este inactivo.
// Clasificar los conductores activos para realizar nuevos registros.
$lista_empleados = [];$empleados_activos = [];
foreach ($empleados as $key => $value) {
	$lista_conductores[$key] = $value['nombre'];
    if($value['estado'] == 1)
        $empleados_activos[$key] = $value['identificacion'].' - ('.$value['codigo'].') '.$value['nombre'];
}

$modo_vista = $opcion?$opcion:'';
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

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #fff !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}

	#DivTestigos .asterisco_oblig{
		position: relative !important;
		float: right;
		top: -18px !important;
		left: 16px !important;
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
                    <div class="row col-xs-12">
						<?php
						$class_alert = 'alert-success';
						if(json_decode($resp_importacion_api_firebase)->success == 0){
							$class_alert = 'alert-danger';
						}

						if(json_decode($resp_importacion_api_firebase)->success == 2){
							$class_alert = 'alert-warning';
						}
						?>
						<div class="alert <?=$class_alert?>" role="alert"><label>
							<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
							<?=json_decode($resp_importacion_api_firebase)->msg?></label>
						</div>

					    <?php
							// Si se accedio desde la busqueda avanzada
							if($busqueda_avanzada)
								echo Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['registroincacc'], ['class' => 'btn btn-default']);
							else
								echo Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listaregistroincacc'], ['class' => 'btn btn-default']);
						?>

                        <?php 
							if($modo_vista == 'view'){
								if(isset($permisos[2])){
									echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear accidentes incidentes', ['createregistroincacc'], ['class' => 'btn btn-default']);
								}
								echo '&nbsp;';
								if(isset($permisos[3])){
									echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['updateregistroincacc', 'id' => $model->id_accidentes_incidentes], ['class' => 'btn btn-default']);
								}
							}
                        ?>

						<div class="row col-xs-12 clearfix"><br/></div>

						<?php $form = ActiveForm::begin([/*'action' => 'RegistroAccInc',*/'id' => 'RegistroAccInc', 'method' => 'post']);?>
							<div class="row col-xs-12 col-xs-12">
								<h6>
									<ul class="nav nav-tabs" id="myTabs1" role="tablist">
										<li role="presentation" class="active"><a href="#accidente" id="accidente-tab" role="tab" data-toggle="tab" aria-controls="accidente" aria-expanded="true">Accidente</a></li>
										<?php if(isset($permisos[72])){?>
											<li role="presentation" class=""><a href="#investigacion" role="tab" id="investigacion-tab" data-toggle="tab" aria-controls="investigacion" aria-expanded="false">investigacion</a></li>
										<?php }?>
										<?php if(isset($permisos[73])){?>
											<li role="presentation" class=""><a href="#juridica" role="tab" id="juridica-tab" data-toggle="tab" aria-controls="juridica" aria-expanded="false">Jurídica</a></li>
										<?php }?>
										<?php if(isset($permisos[74])){?>
											<li role="presentation" class=""><a href="#aseguradora" role="tab" id="aseguradora-tab" data-toggle="tab" aria-controls="aseguradora" aria-expanded="false">Aseguradora</a></li>
										<?php }?>
										<?php if(isset($permisos[75])){?>
											<li role="presentation" class=""><a href="#cierre" role="tab" id="cierre-tab" data-toggle="tab" aria-controls="cierre" aria-expanded="false">Cierre</a></li>
										<?php }?>
									</ul>
								</h6>

								<div class="row tab-content" id="myTabContent1">
									<div class="tab-pane fade active in" role="tabpanel" id="accidente" aria-labelledby="accidente-tab">
										<div class="row col-xs-12"><br/></div>
										<div class="col-md-12 col-xs-12">
											<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingOne">
														<h6 class="panel-title">
															<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><label>Datos generales del evento</label></a>
														</h6>
													</div>
													<div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
														<div class="panel-body">
															<div class="col-md-4 col-xs-12">
																<label><?=$model->getAttributeLabel('id_accidentes_incidentes')?></label>
																<br><label class="form-control"><?=strtoupper($model->id_accidentes_incidentes)?></label>
															</div>

															<div class="col-md-4 col-xs-12">
																 <?=$form-> field($model, 'fecha_reporte')->widget(DateTimePicker::classname(), [
																		'name' => 'fecha_reporte',
																		'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('fecha_reporte'),
																			'tab' => 'accidente',
																		],
																		'value' => date('Y-m-d H:m:i'),
																		'readonly' => true,
																		'language' => 'es',
																		'size' => 'xs',
																		'pluginOptions' => [
																			'autoclose' => true,
																			'format' => 'yyyy-mm-dd hh:ii',
																		],
																		'pluginEvents' => [
																			"show" => "function(e) {  console.log('show'); }",
																			"hide" => "function(e) {  console.log('hide'); }",
																			"clearDate" => "function(e) {  console.log('clearDate'); 
																				$('#accidentesincidentes-franja_horario').val(null).trigger('change');
																			}",
																			"changeDate" => "function(e) { console.log('changeDate');
																				var hora = $('#accidentesincidentes-fecha_reporte').val().split(' ')[1]+':00';
																				$.each(array_franja_horaria, function(key, value) {
																					if(diasEntreTiempos(hora, value.hora_inicio) >= 0 && diasEntreTiempos(value.hora_fin, hora) >=0){
																						$('#accidentesincidentes-franja_horario').val(key).trigger('change');
																					}
																				});
																			}",
																			"changeYear" => "function(e) {  console.log('changeYear'); }",
																			"changeMonth" => "function(e) {  console.log('changeMonth'); }",
																		],
																	]);
																?>
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'tipo_reporte')->widget(Select2::classname(), [
																		'name' => 'tipo_reporte',
																		'data' => Yii::$app->params['tipo_reporte_acc_inc'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('tipo_reporte'),
																			'tab' => 'accidente',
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
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'id_activo')->widget(Select2::classname(), [
																		'name' => 'id_activo',
																		'data' => $array_vehiculos,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_activo'),
																			'tab' => 'accidente',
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
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'danos_activo')->widget(Select2::classname(), [
																		'data' => ['0'=> 'NO','1'=> 'SI'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('danos_activo'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'cotizacion_reparacion')->widget(Select2::classname(), [
																		'data' => ['0'=> 'NO','1'=> 'SI'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('cotización_reparacion'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'valor_cotizacion')->widget(\yii\widgets\MaskedInput::className(), [
																	'clientOptions' => [
																		'placeholder' => '$',
																		'alias' =>  'decimal',
																		'groupSeparator' => ',',
																		'autoGroup' => true,
																	],
																	'options' => ['class' => 'costos form-control'],
																]);?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'activo_reparado')->widget(Select2::classname(), [
																		'data' => ['0'=> 'NO','1'=> 'SI'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('activo_reparado'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Intervención del accidente</label>
																<?php
																	$initial = [];
																	foreach ($model->intervencionAccidenteIncidenteAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_intervencion_accidente_incidente;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_intervacion_accidente',
																		'name' => 'id_intervacion_accidente',
																		'size' => Select2::SMALL,
																		'data' => $array_intervencionaccidenteincidente,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Intervención del accidente',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?php
																	$array = [];
																	foreach($array_franja_horaria AS $key => $data){
																		$array[$key] = $data['label'];
																	}

																	echo $form->field($model, 'franja_horario')->widget(Select2::classname(), [
																		'data' => $array,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '',
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('franja_horario'),
																			'tab' => 'accidente',
																			
																		],
																		'pluginOptions' => [
																			'allowClear' => true,
																			// 'disabled' => true,
																			// 'readonly' => true,
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_lugar_operacion')->widget(Select2::classname(), [
																		'data' => $array_lugar_operacion,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_lugar_operacion'),
																			'tab' => 'accidente',	
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_sintoma')->widget(Select2::classname(), [
																		'name' => 'id_sintoma',
																		// 'data' => Yii::$app->params['clase_accidente'][Yii::$app->user->identity->id_empresa],
																		'data' => $array_sintoma,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_sintoma'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => ['allowClear' => true],
																		'pluginEvents' => [
																		   "select2:select" => "function() {
																			}",
																		   "select2:unselect" => "function() {
																			}" 
																		]
																	])->label($model->getAttributeLabel('id_sintoma').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Este campo se parametriza en <u>tablas básicas - síntoma</u>. Y debe ser del proceso <u>gestión operaciones</ul>"></span>');
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'lugar')->textInput([
																	'placeholder' => 'Digite ...',
																	'titulo' => $model->getAttributeLabel('lugar'),
																	'tab' => 'accidente',
																]) ?>
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>

															<div class="col-md-8 col-xs-12">

															<?php
																$coordenadas = explode(',',$model->coordenadas);
															?>
															<div class="col-md-12 col-xs-12">
																<?=Html::label($model->getAttributeLabel('coordenadas').' (Latitud y Longitud)') ?>
															</div>
															<div class="col-md-2 col-xs-12">
																<?=Html::label('Latitud') ?>
															</div>
															<div class="col-md-4 col-xs-12">
																<?=MaskedInput::widget([
																		'id' => 'latitud',
																		'name' => 'latitud',
																		'value' => $coordenadas[0],
																		'mask' => [
																			'9{1,3}.999999'
																			, '-9{1,3}.999999'
																		],
																		'options' => ['data-id' => 'latitud', 'class' => 'form-control'],
																		'clientOptions' => [
																			'clearMaskOnLostFocus' => false,
																			// 'placeholder' => '4.602189868791397',
																		],
																	]);
																?>
															</div>
															<div class="col-md-2 col-xs-12">
																<?=Html::label('Longitud') ?>
															</div>
															<div class="col-md-4 col-xs-12">
																<?=MaskedInput::widget([
																		'id' => 'longitud',
																		'name' => 'longitud',
																		'value' => $coordenadas[1],
																		'mask' => [
																			'9{1,3}.999999'
																			, '-9{1,3}.999999'
																		],
																		'options' => ['data-id' => 'longitud', 'class' => 'form-control'],
																		'clientOptions' => [
																			'clearMaskOnLostFocus' => false,
																			// 'placeholder' => '-74.0719868031245',
																		],
																	]);
																?>
															</div>
															<div class="hide"><?= $form->field($model, 'coordenadas')->textInput();?></div>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'nro_informe_policial')->widget(\yii\widgets\MaskedInput::className(), [
																	'clientOptions' => [
																		'placeholder' => '',
																		'alias' =>  'decimal',
																		'groupSeparator' => ',',
																		'autoGroup' => true,
																	],
																	'options' => ['class' => 'costos form-control'],
																]);?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'id_bitacora_operacional')->textInput([
																	'placeholder' => 'Digite ...',
																	'titulo' => $model->getAttributeLabel('id_bitacora_operacional'),
																	'tab' => 'accidente',
																]) ?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_area')->widget(Select2::classname(), [
																		'data' => $array_areas,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_area'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																		'pluginEvents' => [
																			"select2:select" => "function() {
																			   cargarsubproceso(this.value);
																			   cargararea(this.value);
																			}",
																			"select2:unselect" => "function() {
																			   cargarsubproceso(null);
																			   cargararea(null);
																			}" 
																		]
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_subproceso')->widget(Select2::classname(), [
																		'data' => $array_subprocesos[$model->id_area],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_subproceso'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_cargo')->widget(Select2::classname(), [
																		'data' => $array_cargos[$model->id_area],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_cargo'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_procedimiento_aplicado_accidente')->widget(Select2::classname(), [
																		'data' => $array_procedimientoaplicadoaccidentesincidentes,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_procedimiento_aplicado_accidente'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label>Actor Vial</label>
																<?php
																	$initial = [];
																	foreach ($model->actorVialAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_actor_vial;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_actor_vial',
																		'name' => 'id_actor_vial',
																		'size' => Select2::SMALL,
																		'data' => $array_actorvial,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Actor Vial',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>	
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Infraestructura física involucrada</label>
																<?php
																	$initial = [];
																	foreach ($model->claseActivoAccidentesIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_clase_activo;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_infraestructura',
																		'name' => 'Infraestructura física involucrada',
																		'size' => Select2::SMALL,
																		'data' => $array_infraestructura,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Infraestructura física involucrada',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'nro_ipat')->textInput()
																	->label($model->getAttributeLabel('nro_ipat').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="En algunos sectores se conoce como <em><b>IPAT</b></em>"></span>'); 
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'atencion_juridica')->widget(Select2::classname(), [
																		'data' => ['0'=> 'NO','1'=> 'SI'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('atencion_juridica'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?php
																	echo $form->field($model, 'area_trabajo')->widget(Select2::classname(), [
																		'data' => $array_areatrabajo,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('area_trabajo'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);

																	// echo $form->field($model, 'area_trabajo')->textInput();
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Afecta servicio y la operación</label>
																<?php
																	$initial = [];
																	foreach ($model->afecSerOpeAccIncAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_afectacion_servicio_operacion_accidente_incidente;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_afectacion_servicio_operacion',
																		'name' => 'id_afectacion_servicio_operacion',
																		'size' => Select2::SMALL,
																		'data' => $array_afectacionserviciooperacionaccidenteincidente,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Afecta servicio y la operación',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label>Maniobra del momento del suceso</label>
																<?php
																	$initial = [];
																	foreach ($model->accionAccidentesIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_accion;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_accion',
																		'name' => 'id_accion',
																		'size' => Select2::SMALL,
																		'data' => $array_maniobra,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Maniobra del momento del suceso',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_empleado_reporta')->widget(Select2::classname(), [
																		'data' => $empleados_activos,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_empleado_reporta'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_empleado_promotor_vial')->widget(Select2::classname(), [
																		'data' => $empleados_activos,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_empleado_promotor_vial'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'id_empleado_auxiliar_integracion')->widget(Select2::classname(), [
																		'data' => $empleados_activos,
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_empleado_auxiliar_integracion'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'gravedad_accidente')->widget(Select2::classname(), [
																		'name' => 'gravedad_accidente',
																		'data' => Yii::$app->params['gravedad_accidente'][Yii::$app->user->identity->id_empresa],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('gravedad_accidente'),
																			'tab' => 'accidente',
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

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-12 col-xs-12">
																<?= $form->field($model, 'descripcion')->textarea([
																	'rows' => 3, 
																	'titulo' => $model->descripcion,
																	'placeholder' => 'Digite ...',
																	'tab' => 'accidente',
																]) ?>
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>
														</div>
													</div>
												</div>

												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingTwo">
														<h6 class="panel-title">
															<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"><label>Datos operador</label></a>
														</h6>
													</div>
													<div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
														<div class="panel-body">
															<div class="alert alert-warning" role="alert">
																<label>Si se desea ingresar un operador los campos que tienen asterisco son obligatorios</label>
															</div>

															<div class="col-md-4">
																<?= $form->field($model, 'id_empleado')->widget(Select2::classname(), [
																		'name' => 'id_empleado',
																		'data' => $empleados_activos,
																		'language' => 'es',
																		'size' => Select2::SMALL,
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_empleado'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => ['allowClear' => true],
																		'pluginEvents' => [
																			"select2:select" => "function() {
																				completarinfooperador(this.value);
																			}",
																			"select2:unselect" => "function() {
																				completarinfooperador(null);
																			}" 
																		]
																	]);
																?>
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Fecha ingreso</label>
																<br><label id="fecha_ingreso_operador" class="form-control"></label>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Padrino</label>
																<br><label id="padrino_operador" class="form-control"></label>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label>Antiguedad (Años)</label>
																<br><label id="antiguedad_operador" class="form-control"></label>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Nivel experticia operador</label>
																<br><label id="nivel_experticia_operador" class="form-control"></label>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'operador_habitual_ruta')->widget(Select2::classname(), [
																		'data' => ['0'=> 'NO','1'=> 'SI'],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => 'requerido', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('operador_habitual_ruta'),
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label>Estado</label>
																<br><label id="estado_operador" class="form-control"></label>
															</div>

															<div class="col-md-4 col-xs-12">
																<?=$form->field($model, 'gravedad_accidente_empleado')->widget(Select2::classname(), [
																		'name' => 'gravedad_accidente',
																		'data' => Yii::$app->params['gravedad_accidente'][Yii::$app->user->identity->id_empresa],
																		'size' => Select2::SMALL,
																		'language' => 'es',
																		'options' => [
																			'class' => '', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('gravedad_accidente'),
																			'tab' => 'accidente',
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

															<div class="col-md-4 col-xs-12">
																<label>Partes afectadas</label>
																<?php
																	$initial = [];
																	foreach ($model->lesionOperadorAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_lesion_accidente_incidente;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_parte_afectada',
																		'name' => 'id_parte_afectada',
																		'size' => Select2::SMALL,
																		'data' => $array_lesionaccidenteincidente,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Partes afectadas',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<?= $form->field($model, 'tiempo_incapacidad')->widget(\yii\widgets\MaskedInput::className(), [
																	'clientOptions' => [
																		'placeholder' => '',
																		'alias' =>  'integer',
																	],
																	'options' => ['class' => 'costos form-control'],
																]);?>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Número teléfonico</label>
																<br><label id="numero_telefonico_operador" class="form-control"></label>
															</div>

															<div class="col-md-4 col-xs-12">
																<label>Otro numero contacto</label>
																<br><label id="otro_numero_operador" class="form-control"></label>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label>Edad (años)</label>
																<br><label id="edad_operador" class="form-control"></label>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"><br/></div>

															<div class="col-md-12 col-xs-12">
																<?= $form->field($model, 'notas_empleado')->textarea(['rows' => 3]) ?>
															</div>
														</div>
													</div>
												</div>

												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingThree">
														<h6 class="panel-title">
															<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree"><label>Datos lesionados</label></a>
														</h6>
													</div>
													<div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
														<div class="panel-body">
															<div class="alert alert-warning" role="alert">
																<label>Si se desea ingresar un tercero los campos que tienen asterisco son obligatorios</label>
															</div>
															<div class="col-md-11"></div>
															<div id="NLesionado" class="col-md-1 btn-default btn btn-sm text-right">
																<span class="glyphicon glyphicon-plus" title="Agregar"></span> Agregar
															</div>
															<div id="DivLesionados" class="panel panel-default col-md-12 col-xs-12"><br>
															<?php
																$count = count($model->lesionadoAccidenteIncidentes ?? []);
																if($count == 0){?>
																	<div id="div_lesionado-1">
																		<div class="col-md-6 col-xs-12">
																			<label>Tipo lesionado</label>
																			<?php
																				echo Select2::widget([
																					'id' => 'id_rol_lesionado',
																					'name' => 'id_rol_lesionado[]',
																					'size' => Select2::SMALL,
																					'data' => $array_rol_lesionado,
																					'value' => null,
																					'options' => [
																						'multiple' => false, 
																						'aria-required' => 'true',
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control rolLesionado',
																						'titulo' => 'Tipo lesionado',
																						'tab' => 'accidente',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-6 col-xs-12">
																			<label><b>Nombre</b></label><br/>
																			<input type="text" id="nombre_lesionado" name="nombre_lesionado[]" value="" class="form-control nombreLesionado" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-3 col-xs-12">
																			<label><b>Nro identificación</b></label><br/>
																			<input type="text" id="identificacion_lesionado" name="identificacion_lesionado[]" value="" class="form-control identificacionLesionado" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-3 col-xs-12">
																			<label><b>Teléfono</b></label><br/>
																			<input type="text" id="telefono_lesionado" name="telefono_lesionado[]" value="" class="form-control telefonoLesionado" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-6 col-xs-12">
																			<label>Parte del cuerpo afectada</label>
																			<?php
																				echo Select2::widget([
																					'id' => 'id_lesion_accidente_incidente',
																					'name' => 'id_lesion_accidente_incidente[0][]',
																					'size' => Select2::SMALL,
																					'data' => $array_lesionaccidenteincidente,
																					'value' => null,
																					'options' => [
																						'multiple' => true, 
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control parteLesionado',
																						'titulo' => 'Parte del cuerpo afectada',
																						'tab' => 'accidente',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-3 col-xs-12">
																			<label><b>Días incapacidad</b></label><br/>
																			<input type="text" id="diasincapacidad_lesionado" name="diasincapacidad_lesionado[]" class="form-control incapacidadLesionado" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
																	</div>
																<?php }else{
																	foreach($model->lesionadoAccidenteIncidentes AS $key => $data){?>
																		<div id="div_lesionado-<?=($key+1)?>">
																			<?php if($key > 0){?>
																				<div id = "icono_borrado_lesionado" class="col-md-12 text-right">
																					<button type = "button" class = "btn btn-xs btn-danger" onclick="Qlesionado(this)" data-id = "<?=($key+1)?>">
																					<span class="glyphicon glyphicon-remove" title="Eliminar Lesionado" aria-hidden="true"></span> Borrar</button>
																				</div>
																			<?php } ?>

																			<div class="col-md-6 col-xs-12">
																				<label>Tipo lesionado</label>
																				<?php
																					echo Select2::widget([
																						'id' => 'id_rol_lesionado'.($key+1),
																						'name' => 'id_rol_lesionado[]',
																						'size' => Select2::SMALL,
																						'data' => $array_rol_lesionado,
																						'value' => $data->id_rol_lesionado,
																						'options' => [
																							'multiple' => false, 
																							'aria-required' => 'true',
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control rolLesionado',
																							'titulo' => 'Tipo lesionado',
																							'tab' => 'accidente',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-6 col-xs-12">
																				<label><b>Nombre</b></label><br/>
																				<input type="text" id="nombre_lesionado" name="nombre_lesionado[]" value="<?=$data->nombre?>" class="form-control nombreLesionado" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-3 col-xs-12">
																				<label><b>Nro identificación</b></label><br/>
																				<input type="text" id="identificacion_lesionado" name="identificacion_lesionado[]" value="<?=$data->cedula?>" class="form-control identificacionLesionado" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-3 col-xs-12">
																				<label><b>Teléfono</b></label><br/>
																				<input type="text" id="telefono_lesionado" name="telefono_lesionado[]" value="<?=$data->telefono?>" class="form-control telefonoLesionado" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-6 col-xs-12">
																				<label>Parte del cuerpo afectada</label>
																				<?php
																					$initial = [];
																					if($data->lesionAccIncLesionadoAcIncs){
																						foreach ($data->lesionAccIncLesionadoAcIncs as $key1 => $value1) {
																							if($value1->activate == 1){
																								$initial[] = $value1->id_lesion_accidente_incidente;
																							}
																						}
																					}

																					echo Select2::widget([
																						'id' => 'id_lesion_accidente_incidente'.($key+1),
																						'name' => "id_lesion_accidente_incidente[$key][]",
																						'size' => Select2::SMALL,
																						'data' => $array_lesionaccidenteincidente,
																						'value' => isset($initial)?$initial:null,
																						'options' => [
																							'multiple' => true, 
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control parteLesionado',
																							'titulo' => 'Parte del cuerpo afectada',
																							'tab' => 'accidente',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-3 col-xs-12">
																				<label><b>Días incapacidad</b></label><br/>
																				<input type="text" id="diasincapacidad_lesionado" name="diasincapacidad_lesionado[]" value = "<?=$data->dias_incapacidad?>" class="form-control incapacidadLesionado" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
																		</div>
																		<?php
																	}
																}?>
															</div>
															<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
														</div>
													</div>
												</div>

												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingFour">
														<h6 class="panel-title">
															<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour"><label>Datos terceros involucrados</label></a>
														</h6>
													</div>
													<div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
														<div class="panel-body">
															<div class="alert alert-warning" role="alert">
																<label>Si se desea ingresar un tercero los campos que tienen asterisco son obligatorios</label>
															</div>
															<div class="col-md-11"></div>
															<div id="Ntercero" class="col-md-1 btn-default btn btn-sm text-right">
																<span class="glyphicon glyphicon-plus" title="Agregar Tercero"></span> Agregar
															</div>
															<div id="DivTerceros" class="panel panel-default col-md-12 col-xs-12"><br>
																<?php
																$count = count($model->testigoAccidentesIncidentes ?? []);
																if($count == 0){?>
																	<div id="div_tercero-1">
																		<div class="col-md-6 col-xs-12">
																			<label><b>Nombre</b></label><br/>
																			<input type="text" id="nombre_tercero" name="nombre_tercero[]" value="<?=$model->terceroAccidentesIncidentes[0]->nombre?>" class="form-control nombreTercero" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-4 col-xs-12">
																			<label><b>Nro identificación</b></label><br/>
																			<input type="text" id="identificacion_tercero" name="identificacion_tercero[]" value="<?=$model->terceroAccidentesIncidentes[0]->identificacion?>" class="form-control identificacionTercero" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-2 col-xs-12">
																			<label><b>Teléfono</b></label><br/>
																			<input type="text" id="telefono_tercero" name="telefono_tercero[]" value="<?=$model->terceroAccidentesIncidentes[0]->telefono?>" class="form-control telefonoTercero" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-4 col-xs-12">
																			<label><b>Marca</b></label><br/>
																			<?php
																				echo Select2::widget([
																					'name' => 'marca_tercero[]',
																					'id' => 'marca_tercero',
																					'data' => $array_marca,
																					'value' => $model->terceroAccidentesIncidentes[0]->id_marca,
																					'size' => Select2::SMALL,
																					'options' => [
																						'multiple' => false,
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control marcaTercero',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-4 col-xs-12">
																			<label><b>Tipo Activo</b></label><br/>
																			<?php
																				echo Select2::widget([
																					'name' => 'tipo_tercero[]',
																					'id' => 'tipo_tercero',
																					'data' => $array_tipo_activo,
																					'value' => $model->terceroAccidentesIncidentes[0]->id_tipo_activo,
																					'size' => Select2::SMALL,
																					'options' => [
																						'multiple' => false, 
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control tipoTercero',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-4 col-xs-12">
																			<label><b>Clase Activo</b></label><br/>
																			<?php
																				echo Select2::widget([
																					'name' => 'clase_tercero[]',
																					'id' => 'clase_tercero',
																					'data' => $array_infraestructura,
																					'value' => $model->terceroAccidentesIncidentes[0]->id_clase_activo,
																					'size' => Select2::SMALL,
																					'options' => [
																						'multiple' => false, 
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control claseTercero',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-2 col-xs-12">
																			<label><b>Placa</b></label><br/>
																			<input type="text" id="placa_tercero"name="placa_tercero[]" value="<?=$model->terceroAccidentesIncidentes[0]->placa?>" class="form-control placaTercero" maxlength="6">
																		</div>

																		<div class="col-md-5 col-xs-12">
																			<label><b>Aseguradora</b></label><br/>
																			<?php
																				$initial = [];
																				echo Select2::widget([
																					'name' => 'aseguradora_tercero[]',
																					'id' => 'aseguradora_tercero',
																					'data' => $array_proveedor,
																					'value' => $model->terceroAccidentesIncidentes[0]->id_proveedor,
																					'size' => Select2::SMALL,
																					'options' => [
																						'multiple' => false, 
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control aseguradoraTercero',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-5 col-xs-12">
																			<label>
																			<b>Inventario daños</b>
																			<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="La informacíon para campo corresponde a la zona de máqina <u>tablas básicas - tablas_maestras tarea - zona máquina</u>"></span>
																			</label>
																			<br/>	

																			<?php
																				$initial = [];
																				if($model->terceroAccidentesIncidentes[0]->danosTerceroAccidentesIncidentes){
																					foreach ($model->terceroAccidentesIncidentes[0]->danosTerceroAccidentesIncidentes as $id => $value) {
																						if($value->activate == 1){
																							$initial[] = $value->id_zona_maquina;
																						}
																					}
																				}

																				echo Select2::widget([
																					'name' => 'inventario_danos[0][]',
																					'id' => 'inventario_danos',
																					'data' => $array_inventario,
																					'value' => isset($initial)?$initial:null,
																					'size' => Select2::SMALL,
																					'options' => [
																						'multiple' => true, 
																						'placeholder' => 'Seleccione ...',
																						'class' => 'form-control inventarioTercero',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																				]);
																			?>
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-6 col-xs-12">
																			<label><b>Empresa afiliadora</b></label><br/>
																			<input type="text" id="empresa_afiliadora" name="empresa_afiliadora[]" value="<?=$model->terceroAccidentesIncidentes[0]->empresa_afiliadora?>" class="form-control empresaTercero">
																		</div>

																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																		<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
																	</div>
																<?php }else{
																	foreach($model->terceroAccidentesIncidentes AS $key => $data){?>
																		<div id="div_tercero-<?=($key+1)?>">
																			<?php if($key > 0){?>
																				<div id = "icono_borrado_tercero" class="col-md-12 text-right">
																					<button type = "button" class = "btn btn-xs btn-danger" onclick="Qtercero(this)" data-id = "<?=($key+1)?>">
																					<span class="glyphicon glyphicon-remove" title="Eliminar Tercero" aria-hidden="true"></span> Borrar</button>
																				</div>
																			<?php }?>

																			<div class="col-md-6 col-xs-12">
																				<label><b>Nombre</b></label><br/>
																				<input type="text" id="nombre_tercero" name="nombre_tercero[]" value="<?=$data->nombre?>" class="form-control nombreTercero" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-4 col-xs-12">
																				<label><b>Nro identificación</b></label><br/>
																				<input type="text" id="identificacion_tercero" name="identificacion_tercero[]" value="<?=$data->identificacion?>"class="form-control identificacionTercero" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-2 col-xs-12">
																				<label><b>Teléfono</b></label><br/>
																				<input type="text" id="telefono_tercero" name="telefono_tercero[]" value="<?=$data->telefono?>" class="form-control telefonoTercero" aria-required="true">
																				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-4 col-xs-12">
																				<label><b>Marca</b></label><br/>
																				<?php
																					echo Select2::widget([
																						'name' => 'marca_tercero[]',
																						'id' => 'marca_tercero'.($key+1),
																						'data' => $array_marca,
																						'value' => $data->id_marca,
																						'size' => Select2::SMALL,
																						'options' => [
																							'multiple' => false,
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control marcaTercero',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-4 col-xs-12">
																				<label><b>Tipo Activo</b></label><br/>
																				<?php
																					echo Select2::widget([
																						'name' => 'tipo_tercero[]',
																						'id' => 'tipo_tercero'.($key+1),
																						'data' => $array_tipo_activo,
																						'value' => $data->id_tipo_activo,
																						'size' => Select2::SMALL,
																						'options' => [
																							'multiple' => false, 
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control tipoTercero',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-4 col-xs-12">
																				<label><b>Clase Activo</b></label><br/>
																				<?php
																					echo Select2::widget([
																						'name' => 'clase_tercero[]',
																						'id' => 'clase_tercero'.($key+1),
																						'data' => $array_infraestructura,
																						'value' => $data->id_clase_activo,
																						'size' => Select2::SMALL,
																						'options' => [
																							'multiple' => false, 
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control claseTercero',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-2 col-xs-12">
																				<label><b>Placa</b></label><br/>
																				<input type="text" id="placa_tercero"name="placa_tercero[]" value="<?=$data->placa?>" class="form-control placaTercero" maxlength="6">
																			</div>

																			<div class="col-md-5 col-xs-12">
																				<label><b>Aseguradora</b></label><br/>
																				<?php
																					$initial = [];
																					echo Select2::widget([
																						'name' => 'aseguradora_tercero[]',
																						'id' => 'aseguradora_tercero'.($key+1),
																						'data' => $array_proveedor,
																						'value' => $data->id_proveedor,
																						'size' => Select2::SMALL,
																						'options' => [
																							'multiple' => false, 
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control aseguradoraTercero',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-5 col-xs-12">
																				<label><b>Inventario daños</b></label><br/>
																				<?php
																					$initial = [];
																					if($data->danosTerceroAccidentesIncidentes){
																						foreach ($data->danosTerceroAccidentesIncidentes as $id => $value) {
																							if($value->activate == 1){
																								$initial[] = $value->id_zona_maquina;
																							}
																						}
																					}

																					echo Select2::widget([
																						'name' => "inventario_danos[$key][]",
																						'id' => 'inventario_danos'.($key+1),
																						'data' => $array_inventario,
																						'value' => isset($initial)?$initial:null,
																						'size' => Select2::SMALL,
																						'options' => [
																							'multiple' => true, 
																							'placeholder' => 'Seleccione ...',
																							'class' => 'form-control inventarioTercero',
																						],
																						'pluginOptions' => [
																							'allowClear' => true
																						],
																					]);
																				?>
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-6 col-xs-12">
																				<label><b>Empresa afiliadora</b></label><br/>
																				<input type="text" id="empresa_afiliadora" name="empresa_afiliadora[]" value="<?=$data->empresa_afiliadora?>" class="form-control empresaTercero">
																			</div>

																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

																			<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
																		</div>
																		<?php
																	}
																}?>
															</div>
														</div>
													</div>
												</div>

												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingFive">
														<h6 class="panel-title">
															<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive"><label>Datos testigos</label></a>
														</h6>
													</div>
													<div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
														<div class="panel-body">
															<div class="alert alert-warning" role="alert">
																<label>Si se desea ingresar un testigo los campos que tienen asterisco son obligatorios</label>
															</div>
															<div class="col-md-11"></div>
															<div id="Ntestigo" class="col-md-1 btn-default btn btn-sm text-right">
																<span class="glyphicon glyphicon-plus" title="Agregar Testigo"></span> Agregar
															</div>
															<div id="DivTestigos" class="panel panel-default col-md-12"><br>
																<?php
																$count = count($model->testigoAccidentesIncidentes ?? []);
																if($count == 0){?>
																	<div id="div_testigo-1">
																		<div class="col-md-1"><label>Nombre</label></div>
																		<div class="col-md-4">
																			<input type="text" id="nombre" name="nombre[]" value="" class="form-control nombreTestigo" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>
																		<div class="col-md-1"><label>Télefono</label></div>
																		<div class="col-md-2">
																			<input type="text" id="telefono" name="telefono[]" value="" class="form-control telefonoTestigo" maxlength="10" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>
																		<div class="col-md-1"><label>Dirección</label></div>
																		<div class="col-md-2">
																			<input type="text" id="direccion" name="direccion[]" value="" class="form-control direccionTestigo" aria-required="true">
																			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																		</div>
																		<div class="col-md-12 clearfix"><br/></div>
																	</div>
																<?php }else{
																	foreach($model->testigoAccidentesIncidentes AS $key => $data){?>
																			<div id="div_testigo-<?=($key+1)?>">
																				<div class="col-md-1"><label>Nombre</label></div>
																				<div class="col-md-4">
																					<input type="text" id="nombre" name="nombre[]" value="<?=$data->nombre?>" class="form-control nombreTestigo" aria-required="true">
																					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																				</div>
																				<div class="col-md-1"><label>Télefono</label></div>
																				<div class="col-md-2">
																					<input type="text" id="telefono" name="telefono[]" value="<?=$data->telefono?>" class="form-control telefonoTestigo" maxlength="10" aria-required="true">
																					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																				</div>
																				<div class="col-md-1"><label>Dirección</label></div>
																				<div class="col-md-2">
																					<input type="text" id="direccion" name="direccion[]" value="<?=$data->direccion?>" class="form-control direccionTestigo" aria-required="true">
																					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																				</div>
																				<?php if($key > 0){?>
																					<div class="col-md-1">
																						<button type = "button" data-id = "<?=($key+1)?>" class = "btn btn-xs btn-danger" onclick="Qtestigo(this)">
																						<span class="glyphicon glyphicon-remove" title="Eliminar Testigo" aria-hidden="true"></span> Borrar</button>
																					</div>
																				<?php }?>
																				<div class="col-md-12 clearfix"><br/></div>
																			</div>
																		<?php
																	}
																}?>
															</div>
														</div>
													</div>
												</div>

												<div class="panel panel-default">
													<div class="panel-heading" role="tab" id="headingSix">
														<h6 class="panel-title">
															<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix"><label>Análisis del evento en el lugar de los hechos</label></a>
														</h6>
													</div>
													<div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
														<div class="panel-body">
															<div class="col-md-4">
																<label>
																	Causa Inmediata
																	<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="¿Por que pasó?" data-original-title="" title=""></span>
																</label>
																<?php
																	$initial = [];
																	foreach ($model->cauInmAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_causa_inmediata;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_causa_inmediata',
																		'name' => 'id_causa_inmediata',
																		'size' => Select2::SMALL,
																		'data' => $array_causa_inmediata,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Causa Inmediata',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>	
															</div>

															<div class="col-md-4">
																<label>
																	Causa Básica
																	<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Acción causa raiz" data-original-title="" title=""></span>
																</label>
																<?php
																	$initial = [];
																	foreach ($model->cauBasAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_causa_basica;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_causa_basica',
																		'name' => 'id_causa_basica',
																		'size' => Select2::SMALL,
																		'data' => $array_causa_basica,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Causa Básica',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-4">
																<label>
																	Efecto accidente
																	<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="¿Qué pasó?" data-original-title="" title=""></span>
																</label>
																<?php
																	$initial = [];
																	foreach ($model->efeAccIncAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_efecto_accidente_incidente;
																		}
																	}

																	echo Select2::widget([
																		'id' => 'id_efecto_accidente_incidente',
																		'name' => 'id_efecto_accidente_incidente',
																		'size' => Select2::SMALL,
																		'data' => $array_efecto_accidente_incidente,
																		'value' => isset($initial)?$initial:null,
																		'options' => [
																			'multiple' => true, 
																			'placeholder' => 'Seleccione ...',
																			'class' => 'form-control',
																			'titulo' => 'Efecto Accidente',
																			'tab' => 'accidente',
																		],
																		'pluginOptions' => [
																			'allowClear' => true
																		],
																	]);
																?>
															</div>

															<div class="col-md-12 col-xs-12 clearfix"><br/></div>

															<div id = "divSoporteAccidente" tab="accidente" class="col-md-12">
																<label><b>Evidencias</b></label><br>
																<?php
																	if($modo_vista == 'view'){
																		$showRemove = false;
																		$showUpload = false;
																		$showCaption = false;
																		$showClose = false;
																		$showBrowse = false;
																		$browseOnZoneClick = false;
																	}else{
																		if(isset($permisos[3]) || isset($permisos[2])){
																			$showRemove = true;
																			$showUpload = true;
																			$showCaption = true;
																			$showClose = true;
																			$showBrowse = true;
																			$browseOnZoneClick = true;
																		}
																	}

																	// echo "<pre>";print_r($model->soporteAccidentesIncidentes);
																	$array_archivos = [];$array_imagenes=[];
																	if(isset($model->soporteAccidentesIncidentes)){
																		foreach ($model->soporteAccidentesIncidentes as $key => $value) {
																		   if($value->activate == 1){
																				// echo "<pre>";print_r($value);

																				$type = 'image';
																				if(pathinfo($value['nombre'], PATHINFO_EXTENSION)=='pdf')
																					$type = 'pdf';

																				$array_archivos[] = array(
																					// 'caption' => trim($value['nombre']),
																					'caption' => str_replace($model->id_accidentes_incidentes.'-registro_inc_acc-','',trim($value['nombre'])),
																					'width' => '120px',
																					'showDelete' => $showRemove,
																					'showRemove' => $showRemove,
																					'showUpload' => $showUpload,
																					'type' => $type,
																					'url' => Url::to(['/operaciones/eliminacionarchivos'
																						,'data'=>[
																							'nombre_modulo' => 'registro_inc_acc',
																							'tab'=>'accidente',
																						]
																					]),
																					'key' => $value->id_soporte_accidentes_incidentes,
																				);

																				$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/reportes/'.$value['nombre'];
																			}
																		}
																	}

																	echo FileInput::widget([
																		'name' => 'Evidencias',
																		'id' => 'Evidencias',
																		'options'=>[
																			'enctype' => 'multipart/form-data',
																			'multiple'=>true,
																		],
																		'language' => 'es',
																		'pluginOptions' => [
																			'maxFileSize'=> Yii::$app->params['maxFileSize'],
																			'previewClass' => "bg-warning",
																			'initialPreview' => $array_imagenes,
																			'initialPreviewConfig' => $array_archivos,
																			'overwriteInitial'=>false,
																			'minFileCount' => 0,
																			'maxFileCount' => 6,
																			'showCaption' => $showCaption,
																			'showUpload' => $showUpload,
																			'showRemove' => $showRemove,
																			'showDelete' => $showRemove,
																			'showClose' => $showClose,	// Quitar X
																			'showBrowse' => $showBrowse,	// boton seleccione archivo
																			'browseOnZoneClick' => $browseOnZoneClick, // Quitar opcion dar click para cargar archivo
																			'cache' => false,
																			'browseClass' => 'btn btn-primary btn-block',
																			'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
																			'browseLabel' =>  'Seleccione archivo',
																			'initialPreviewAsData'=> true,
																			'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
																			'uploadUrl' => Url::to(['/operaciones/guardadoarchivosreporte']),
																			'browseClass' => 'btn btn-primary btn-block',
																			'purifyHtml' => true,
																			'uploadExtraData' => [
																				'nombre_modulo' => 'registro_inc_acc',
																				'tab' => 'accidente',
																			],
																		],
																		'pluginEvents'=>[
																		   "fileloaded" => "function(event, file, previewId, index, reader) {
																				$('#Guardar').removeAttr('disabled');
																			}",
																		   "fileerror"=>"function(event, data, msg) {
																				$('#Guardar').attr('disabled','disabled');
																			}",
																			'filebatchselected'=>'function(event) {
																				// console.log("filebatchselected");
																				validarExistenciaArchivo(this, "collapseSix");
																			}',
																		],
																	]);
																?>
																<input type="hidden" name="archivos" id="archivos">
															</div>
														</div>
													</div>
												</div>		
											</div>
										</div>
									</div>
									<?php if(isset($permisos[72])){?>
										<div class="tab-pane fade" role="tabpanel" id="investigacion" aria-labelledby="investigacion-tab">
											<div class="row col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h6 class="panel-title">
															<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><label>Datos investigación</label></a>
														</h6>
													</div>
													<div class="panel-body">
														<div class="alert alert-warning" role="alert">
															<label>Si se desea ingresar datos de investigación, los campos que tienen asterisco son obligatorios</label>
														</div>

														<div class="col-md-12 col-xs-12">
															<?=Html::label('Versión operador después del evento') ?>
															<?=Html::textArea('observacion', $model->investigacionAccidenteIncidentes[0]->observacion, [
																	'id'=> 'observacion_investigacion_investigacion', 
																	'class' => 'form-control', 
																	'placeholder' => '',
																	'rows' => 3,
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														</div>

														<div class="row col-xs-12"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Causa Inmediata <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="¿Por que paso?" data-original-title="" title=""></span>'); ?>
															<?php
																$initial = [];
																if($model->investigacionAccidenteIncidentes[0]->cauInmInvAccIncs){
																	foreach ($model->investigacionAccidenteIncidentes[0]->cauInmInvAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_causa_inmediata;
																		}
																	}
																}

																echo Select2::widget([
																	'id' => 'id_causa_inmediata_investigacion',
																	'name' => 'id_causa_inmediata_investigacion',
																	'size' => Select2::SMALL,
																	'data' => $array_causa_inmediata,
																	'value' => isset($initial)?$initial:null,
																	'options' => [
																		'multiple' => true, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Causa Inmediata',
																		'tab' => 'investigacion',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>	
														</div>

														<div class="col-md-4 col-xs-12">
															<label>
																Causa Básica
																<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="¿Por que pasó?" data-original-title="" title=""></span>
															</label>
															<?php
																$initial = [];
																if($model->investigacionAccidenteIncidentes[0]->cauBasInvAccIncs){
																	foreach ($model->investigacionAccidenteIncidentes[0]->cauBasInvAccIncs as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_causa_basica;
																		}
																	}
																}

																echo Select2::widget([
																	'id' => 'id_causa_basica_investigacion',
																	'name' => 'id_causa_basica_investigacion',
																	'size' => Select2::SMALL,
																	'data' => $array_causa_basica,
																	'value' => isset($initial)?$initial:null,
																	'options' => [
																		'multiple' => true, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Causa Básica',
																		'tab' => 'investigacion',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Responsabilidad del evento') ?>
															<?php
																$initial = [];
																if($model->investigacionAccidenteIncidentes[0]->rolLesionadoInvestigacionAccidenteIncidentes){
																	foreach ($model->investigacionAccidenteIncidentes[0]->rolLesionadoInvestigacionAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$initial[] = $value->id_rol_lesionado;
																		}
																	}
																}

																echo Select2::widget([
																	'id' => 'id_rol_lesionado_investigacion',
																	'name' => 'id_rol_lesionado_investigacion',
																	'size' => Select2::SMALL,
																	'data' => $array_rol_lesionado,
																	'value' => isset($initial)?$initial:null,
																	'options' => [
																		'multiple' => true, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Causa',
																		'tab' => 'investigacion',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>	
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br></div>

														<div class="col-md-12 col-xs-12">
															<div class="col-md-11"><?=Html::label('Acciones correctivas y de mejora'); ?></div>
															<div id="NAccion" class="col-md-1 btn-default btn btn-sm text-right">
																<span class="glyphicon glyphicon-plus" title="Agregar Testigo"></span> Agregar
															</div>
															<div id="DivAcciones" class="panel panel-default col-md-12"><br>
																<div id="div_accion-0">
																	<div class="col-md-1"><?=Html::label('Acción correctiva'); ?></div>
																	<div class="col-md-4">
																		<?php
																			echo Select2::widget([
																				'id' => 'id_accion_correctiva',
																				'name' => 'id_accion_correctiva[]',
																				'size' => Select2::SMALL,
																				'data' => $array_accion_correctiva,
																				'value' => $model->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]->id_accion_correctiva,
																				'options' => [
																					'multiple' => false, 
																					'placeholder' => 'Seleccione ...',
																					'class' => 'form-control accionCorrectiva',
																					'titulo' => 'Acción correctiva',
																					'tab' => 'investigacion',
																				],
																				'pluginOptions' => [
																					'allowClear' => true
																				],
																				'pluginEvents' => [
																					"select2:select" => "function() {
																						$('#id_accion_mejora').find('option').remove().end();
																						if(array_accion_mejora[this.value]){
																							$.each(array_accion_mejora[this.value], function(key, data) {
																								$('#id_accion_mejora').append(new Option(data, key, true, true));
																							});
																							$('#id_accion_mejora').val('').trigger('change');
																						}
																					}",
																					"select2:unselect" => "function() {
																						$('#id_accion_mejora').find('option').remove().end();
																					}"
																				]
																			]);
																		?>
																		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style="top: 7px;"></span>
																	</div>
																	<div class="col-md-1"><?=Html::label('Acción mejora <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Seleccione primero la opción correctiva" data-original-title="" title=""></span>'); ?></div>
																	<div class="col-md-5">
																		<?php
																			$array_data = [];
																			if($model->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]){
																				$array_data = $array_accion_mejora[$model->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]->id_accion_correctiva];
																			}

																			echo Select2::widget([
																				'id' => 'id_accion_mejora',
																				'name' => 'id_accion_mejora[]',
																				'size' => Select2::SMALL,
																				'data' => $array_data,
																				'value' => $model->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]->id_accion_mejora,
																				'options' => [
																					'multiple' => false, 
																					'aria-required' => 'true',
																					'placeholder' => 'Seleccione ...',
																					'class' => 'form-control accionMejora',
																					'titulo' => 'Acción mejora',
																					'tab' => 'investigacion',
																				],
																				'pluginOptions' => [
																					'allowClear' => true
																				],
																			]);
																		?>
																	</div>
																	<div class="col-md-12 clearfix"><br/></div>
																</div>
															</div>
															<input type = "hidden" id = "acciones_correc" name = "acciones_correc">
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Fecha inicio reparación activo') ?>
															<?=DatePicker::widget([
																'id' => 'fecha_inicio_reparacion_activo',
																'name' => 'fecha_inicio_reparacion_activo',
																'type' => DatePicker::TYPE_COMPONENT_PREPEND,
																'value' => $model->investigacionAccidenteIncidentes[0]->fecha_inicio_reparacion_activo,
																'readonly' => true,
																'options' => [
																	'class' => '', 
																	'placeholder' => 'Seleccione ...',
																	'titulo' => 'Fecha inicio reparación activo',
																	'tab' => 'investigacion',
																],
																'pluginOptions' => [
																	'autoclose' => true,
																	'format' => 'yyyy-mm-dd',
																]
															]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Accion Disciplinaria') ?>
															<?=Select2::widget([
																	'id' => 'id_especificacion_disciplinaria',
																	'name' => 'id_especificacion_disciplinaria',
																	'size' => Select2::SMALL,
																	'data' => $array_especificacion_disciplinaria,
																	'value' => $model->investigacionAccidenteIncidentes[0]->id_especificacion_disciplinaria,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Causa',
																		'tab' => 'investigacion',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>	
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Daño presentado en el activo'); ?>
															<?php
																$initial = [];$data = [];
																if($model->investigacionAccidenteIncidentes[0]->parteInvestigacionAccidenteIncidentes){
																	foreach ($model->investigacionAccidenteIncidentes[0]->parteInvestigacionAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			$data[$value->id_parte] = $value->parte->nombre;
																			$initial[] = $value->id_parte;
																		}
																	}
																}

// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text+' - <span style="color:#00000F"><b>'+repo.referencia_inteligente+'</b></span>';

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

																// Register the formatting script
																$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

																echo Select2::widget([
																	'name' => 'id_dano_presentado_investigacion',
																	'id' => 'id_dano_presentado_investigacion',
																	'data' => $data,
																	'value' => $initial,
																	'language' => 'es',
																	'options' => [
																		'multiple' => true,
																		'placeholder' => 'Seleccione ...',
																		'class' => 'requerido',
																		'data-id' => 'id_dano_presentado_investigacion',
																		'titulo' => 'Daño presentado en el activo',
																		'tab' => 'investigacion',	
																	],
																	'pluginOptions' => [
																		'allowClear' => true,
																		'minimumInputLength' => 3,
																		'ajax' => [
																			'url' => Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusquedapartesajax',
																			'dataType' => 'json',
																			'delay' => 350,
																			'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																			'processResults' => new JsExpression('function(data, params) {
																				$("#id_dano_presentado_investigacion").focus();
																				return {
																					results: $.map(data, function (item) {
																						return {
																							id: item.id_parte,
																							text: item.nombre,
																							referencia_inteligente: item.referencia_inteligente,
																						}
																					})
																				};
																			}'),
																			'cache' => true
																		],
																		'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
																		'templateResult' => new JsExpression('formatRepo'),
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

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor de reparación del activo dentro de la empresa') ?>
															<?=Html::textInput('valor_reparacion_activo_empresa', $model->investigacionAccidenteIncidentes[0]->valor_reparacion_activo_empresa,
																[
																	'id'=> 'valor_reparacion_activo_empresa', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'tab' => 'investigacion',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Fecha fin reparación activo') ?>
															<?=DatePicker::widget([
																'id' => 'fecha_fin_reparacion_activo',
																'name' => 'fecha_fin_reparacion_activo',
																'type' => DatePicker::TYPE_COMPONENT_PREPEND,
																'value' => $model->investigacionAccidenteIncidentes[0]->fecha_fin_reparacion_activo,
																'readonly' => true,
																'options' => [
																	'class' => '', 
																	'placeholder' => 'Seleccione ...',
																	'titulo' => 'Fecha fin reparación activo',
																	'tab' => 'investigacion',
																],
																'pluginOptions' => [
																	'autoclose' => true,
																	'format' => 'yyyy-mm-dd',
																]
															]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Días del activo sin operar') ?>
															<?=Html::textInput('tiempo_activo_sin_operar', $model->investigacionAccidenteIncidentes[0]->tiempo_activo_sin_operar,
																[
																	'id'=> 'tiempo_activo_sin_operar', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'tab' => 'investigacion',
																]
															);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>
													</div>
												</div>
											</div>
										</div>
									<?php }?>
									<?php if(isset($permisos[73])){?>
										<div class="tab-pane fade" role="tabpanel" id="juridica" aria-labelledby="juridica-tab">
											<div class="row col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h6 class="panel-title">
															<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><label>Datos jurídica</label></a>
														</h6>
													</div>
													<div class="panel-body">
														<div class="alert alert-warning" role="alert">
															<label>Si se desea ingresar datos de jurídica, los campos que tienen asterisco son obligatorios</label>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Fecha audiencia') ?>
															<?=DatePicker::widget([
																'id' => 'fecha_audiencia',
																'name' => 'fecha_audiencia',
																'type' => DatePicker::TYPE_COMPONENT_PREPEND,
																'value' => $model->juridicaAccidenteIncidentes[0]->fecha_audiencia,
																'readonly' => true,
																'options' => [
																	'class' => '', 
																	'placeholder' => 'Seleccione ...',
																	'titulo' => 'Fecha audiencia',
																	'tab' => 'juridica',
																],
																'pluginOptions' => [
																	'autoclose' => true,
																	'format' => 'yyyy-mm-dd',
																]
															]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Mesa audiencia') ?>
															<?=Html::textInput('mesa_audiencia', $model->juridicaAccidenteIncidentes[0]->mesa_audiencia,
																[
																	'id'=> 'mesa_audiencia', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Mesa audiencia',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Entrego poder representación audiencia') ?>
															<?=Select2::widget([
																	'id' => 'cede_poder',
																	'name' => 'cede_poder',
																	'size' => Select2::SMALL,
																	'data' => ['0'=> 'NO','1'=> 'SI'],
																	'value' => $model->juridicaAccidenteIncidentes[0]->cede_poder,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Entrego poder representación audiencia',
																		'tab' => 'juridica',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Proveedor atención jurídica') ?>
															<?=Select2::widget([
																	'id' => 'id_proveedor_atencion_juridica',
																	'name' => 'id_proveedor_atencion_juridica',
																	'size' => Select2::SMALL,
																	'data' => $array_proveedor,
																	'value' => $model->juridicaAccidenteIncidentes[0]->id_proveedor,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Proveedor atención jurídica',
																		'tab' => 'juridica',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor atención jurídica') ?>
															<?=Html::textInput('valor_atencion_juridica', $model->juridicaAccidenteIncidentes[0]->valor_atencion_juridica,
																[
																	'id'=> 'valor_atencion_juridica', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor atención jurídica',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor recuperado aseguradora') ?>
															<?=Html::textInput('valor_recuperado_aseguradora', $model->juridicaAccidenteIncidentes[0]->valor_recuperado_aseguradora,
																[
																	'id'=> 'valor_recuperado_aseguradora', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor recuperado aseguradora',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Resultado audiencia tránsito') ?>
															<?=Select2::widget([
																	'id' => 'id_resultado_audiencia',
																	'name' => 'id_resultado_audiencia',
																	'size' => Select2::SMALL,
																	'data' => $array_resultado_fallo_juridico,
																	'value' => $model->juridicaAccidenteIncidentes[0]->id_resultado_audiencia,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Resultado audiencia tránsito',
																		'tab' => 'juridica',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor reserva evento') ?>
															<?=Html::textInput('valor_reserva_evento', $model->juridicaAccidenteIncidentes[0]->valor_reserva_evento,
																[
																	'id'=> 'valor_reserva_evento', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor reserva evento',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor pagado por operador a terceros') ?>
															<?=Html::textInput('valor_pagado_operador_terceros', $model->juridicaAccidenteIncidentes[0]->valor_pagado_operador_terceros,
																[
																	'id'=> 'valor_pagado_operador_terceros', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor pagado por operador a terceros',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Tipo acuerdo') ?>
															<?=Select2::widget([
																	'id' => 'id_tipo_acuerdo',
																	'name' => 'id_tipo_acuerdo',
																	'size' => Select2::SMALL,
																	'data' => $array_tipo_acuerdo,
																	'value' => $model->juridicaAccidenteIncidentes[0]->id_tipo_acuerdo,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Tipo acuerdo',
																		'tab' => 'juridica',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Tipo afectación') ?>
															<?=Select2::widget([
																	'id' => 'id_tipo_afectacion',
																	'name' => 'id_tipo_afectacion',
																	'size' => Select2::SMALL,
																	'data' => $array_tipo_afectacion,
																	'value' => $model->juridicaAccidenteIncidentes[0]->id_tipo_afectacion,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Tipo afectación',
																		'tab' => 'juridica',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor pagado por la empresa a terceros') ?>
															<?=Html::textInput('valor_pagado_empresa_terceros', $model->juridicaAccidenteIncidentes[0]->valor_pagado_empresa_terceros,
																[
																	'id'=> 'valor_pagado_empresa_terceros', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor pagado por la empresa a terceros',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>													

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor recuperado a tercero') ?>
															<?=Html::textInput('valor_pagado_recuperado_tercero', $model->juridicaAccidenteIncidentes[0]->valor_pagado_recuperado_tercero,
																[
																	'id'=> 'valor_pagado_recuperado_tercero', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor recuperado a tercero',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>	

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor pagado tercero aseguradora empresa') ?>
															<?=Html::textInput('valor_pagado_recuperado_tercero_aseguradora_empresa', $model->juridicaAccidenteIncidentes[0]->valor_pagado_tercero_aseguradoraempresa,
																[
																	'id'=> 'valor_pagado_recuperado_tercero_aseguradora_empresa', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor pagado tercero aseguradora empresa',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor de los servicios jurídicos-polizas') ?>
															<?=Html::textInput('valor_servicios_juridicos', $model->juridicaAccidenteIncidentes[0]->valor_servicios_juridicos,
																[
																	'id'=> 'valor_servicios_juridicos', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor de los servicios jurídicos-polizas',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Días en patio de tránsito') ?>
															<?=Html::textInput('nro_dias_patios', $model->juridicaAccidenteIncidentes[0]->nro_dias_patios,
																[
																	'id'=> 'nro_dias_patios', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Días en patios',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor parqueo en patio de tránsito') ?>
															<?=Html::textInput('valor_patio_transito', $model->juridicaAccidenteIncidentes[0]->valor_patio_transito,
																[
																	'id'=> 'valor_patio_transito', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor parqueo en patio de tránsito',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor rodamiento') ?>
															<?=Html::textInput('valor_rodamiento', $model->juridicaAccidenteIncidentes[0]->valor_rodamiento,
																[
																	'id'=> 'valor_rodamiento', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor rodamiento',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor grúa') ?>
															<?=Html::textInput('valor_grua', $model->juridicaAccidenteIncidentes[0]->valor_grua,
																[
																	'id'=> 'valor_grua', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor grúa',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Valor dejado de producir (pucro cesante)') ?>
															<?=Html::textInput('valor_no_produccion', $model->juridicaAccidenteIncidentes[0]->valor_no_produccion,
																[
																	'id'=> 'valor_no_produccion', 
																	'class' => 'form-control', 
																	'placeholder' => 'Digite ...',
																	'onkeyup' => "formato_numero(this);" ,
																	'onchange' => "formato_numero(this);",
																	'titulo' => 'Valor dejado de producir (pucro cesante)',
																	'tab' => 'juridica',
																]
															);
															?>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Costo neto') ?>
															<?php
																$costo = $model->juridicaAccidenteIncidentes[0]->valor_atencion_juridica
																		- $model->juridicaAccidenteIncidentes[0]->valor_recuperado_aseguradora
																		// + $model->juridicaAccidenteIncidentes[0]->valor_reserva_evento
																		+ $model->juridicaAccidenteIncidentes[0]->valor_pagado_operador_terceros
																		+ $model->juridicaAccidenteIncidentes[0]->valor_pagado_empresa_terceros
																		- $model->juridicaAccidenteIncidentes[0]->valor_pagado_recuperado_tercero																
																		+ $model->juridicaAccidenteIncidentes[0]->valor_pagado_tercero_aseguradoraempresa
																		+ $model->juridicaAccidenteIncidentes[0]->valor_servicios_juridicos
																		+ $model->juridicaAccidenteIncidentes[0]->valor_patio_transito
																		+ $model->juridicaAccidenteIncidentes[0]->valor_rodamiento															
																		+ $model->juridicaAccidenteIncidentes[0]->valor_grua
																		+ $model->juridicaAccidenteIncidentes[0]->valor_no_produccion
																;
																echo Html::label(number_format($costo), 'costo_neto', ['id'=> 'costo_neto', 'class' => 'form-control',]);
															?>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div class="col-md-12 col-xs-12">
															<?=Html::label('Observación costo') ?>
															<?=Html::textArea('observacion_costo_juridica', $model->juridicaAccidenteIncidentes[0]->observacion_costo, [
																	'id'=> 'observacion_costo_juridica', 
																	'class' => 'form-control', 
																	'placeholder' => '',
																	'rows' => 3,
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>

														<div id = "divSoporteJuridica" tab="jurídica" class="col-md-12">
															<label><b>Evidencias</b></label><br>
															<?php
																if($modo_vista == 'view'){
																	$showRemove = false;
																	$showUpload = false;
																	$showCaption = false;
																	$showClose = false;
																	$showBrowse = false;
																	$browseOnZoneClick = false;
																}else{
																	if(isset($permisos[3]) || isset($permisos[2])){
																		$showRemove = true;
																		$showUpload = true;
																		$showCaption = true;
																		$showClose = true;
																		$showBrowse = true;
																		$browseOnZoneClick = true;
																	}
																}

																// echo "<pre>";print_r($model->juridicaAccidenteIncidentes);die;
																$array_archivos = [];$array_imagenes=[];
																if(isset($model->juridicaAccidenteIncidentes)){
																	foreach ($model->juridicaAccidenteIncidentes as $key => $value) {
																		if($value->activate == 1){
																			if($value->soporteJuridicaAccidenteIncidentes){
																				foreach ($value->soporteJuridicaAccidenteIncidentes as $key2 => $value2) {
																					// echo "<pre>";print_r($value2);

																					$type = 'image';
																					if(pathinfo($value2->nombre, PATHINFO_EXTENSION)=='pdf')
																						$type = 'pdf';

																					$array_archivos[] = array(
																						// 'caption' => trim($value2->nombre),
																						'caption' => str_replace($model->id_accidentes_incidentes.'-registro_inc_acc_juridica-','',trim($value2->nombre)),
																						'width' => '120px',
																						'showDelete' => $showRemove,
																						'showRemove' => $showRemove,
																						'showUpload' => $showUpload,
																						'type' => $type,
																						'url' => Url::to(['/operaciones/eliminacionarchivos'
																							,'data'=>[
																								'nombre_modulo' => 'registro_inc_acc_juridica',
																								'tab'=>'juridica',
																							]
																						]),
																						'key' => $value2->id_soporte_juridica_accidente_incidente,
																					);

																					$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/reportes/'.$value2->nombre;
																				}
																			}
																		}
																	}
																}

																echo FileInput::widget([
																	'name' => 'Evidencias_juridica',
																	'id' => 'Evidencias_juridica',
																	'options'=>[
																		'enctype' => 'multipart/form-data',
																		'multiple'=>true,
																	],
																	'language' => 'es',
																	'pluginOptions' => [
																		'maxFileSize'=> Yii::$app->params['maxFileSize'],
																		'previewClass' => "bg-warning",
																		'initialPreview' => $array_imagenes,
																		'initialPreviewConfig' => $array_archivos,
																		'overwriteInitial'=>false,
																		'minFileCount' => 0,
																		'maxFileCount' => 6,
																		'showCaption' => $showCaption,
																		'showUpload' => $showUpload,
																		'showRemove' => $showRemove,
																		'showDelete' => $showRemove,
																		'showClose' => $showClose,	// Quitar X
																		'showBrowse' => $showBrowse,	// boton seleccione archivo
																		'browseOnZoneClick' => $browseOnZoneClick, // Quitar opcion dar click para cargar archivo
																		'cache' => false,
																		'browseClass' => 'btn btn-primary btn-block',
																		'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
																		'browseLabel' =>  'Seleccione archivo',
																		'initialPreviewAsData'=> true,
																		'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
																		'uploadUrl' => Url::to(['/operaciones/guardadoarchivosreporte']),
																		'browseClass' => 'btn btn-primary btn-block',
																		'purifyHtml' => true,
																		'uploadExtraData' => [
																			'nombre_modulo' => 'registro_inc_acc_juridica',
																			'tab' => 'juridica',
																		],
																	],
																	'pluginEvents'=>[
																	   "fileloaded" => "function(event, file, previewId, index, reader) {
																			$('#Guardar').removeAttr('disabled');
																		}",
																	   "fileerror"=>"function(event, data, msg) {
																			$('#Guardar').attr('disabled','disabled');
																		}",
																		'filebatchselected'=>'function(event) {
																			// console.log("filebatchselected");
																			validarExistenciaArchivo(this, "divSoporteJuridica");
																		}',
																	],
																]);
															?>
															<input type="hidden" name="archivos_juridica" id="archivos_juridica">
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>
													</div>
												</div>
											</div>
										</div>
									<?php }?>
									<?php if(isset($permisos[74])){?>
										<div class="tab-pane fade" role="tabpanel" id="aseguradora" aria-labelledby="aseguradora-tab">
											<div class="row col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h6 class="panel-title">
															<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><label>Datos aseguradora</label></a>
														</h6>
													</div>
													<div class="panel-body">
														<div class="alert alert-warning" role="alert">
															<label>Si se desea ingresar datos de aseguradora, los campos que tienen asterisco son obligatorios</label>
														</div>

														<div class="col-md-11"></div>
														<div id="NAseguradora" class="col-md-1 btn-default btn btn-sm text-right">
															<span class="glyphicon glyphicon-plus" title="Agregar Testigo"></span> Agregar
														</div>
														<div id="DivAseguradoras" class="panel panel-default col-md-12"><br>
															<div id="div_aseguradora-0">
																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Fecha reporte') ?>
																	<?=DatePicker::widget([
																		'id' => 'fecha_reporte_aseguradora',
																		'name' => 'fecha_reporte_aseguradora[]',
																		'type' => DatePicker::TYPE_COMPONENT_PREPEND,
																		'value' => $model->aseguradoraAccidenteIncidentes[0]->fecha_reporte,
																		'readonly' => true,
																		'options' => [
																			'aria-required' => 'true',
																			'class' => 'form-control fechareporteAseguradora', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => 'Fecha reporte',
																			'tab' => 'aseguradora',
																		],
																		'pluginOptions' => [
																			'autoclose' => true,
																			'format' => 'yyyy-mm-dd',
																		]
																	]);
																	?>
																	<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																</div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Nombre') ?>
																	<?php
																		$initial = [];
																		echo Select2::widget([
																			'name' => 'nombre_aseguradora[]',
																			'id' => 'nombre_aseguradora',
																			'data' => $array_proveedor,
																			'value' => $model->aseguradoraAccidenteIncidentes[0]->id_proveedor,
																			'size' => Select2::SMALL,
																			'options' => [
																				'multiple' => false,
																				'aria-required' => 'true',
																				'placeholder' => 'Seleccione ...',
																				'class' => 'form-control nombreAseguradora',
																				'titulo' => 'Nombre',
																				'tab' => 'aseguradora',
																			],
																			'pluginOptions' => [
																				'allowClear' => true
																			],
																			'pluginEvents' => [
																				"select2:select" => "function() {
																					completarinfoaseguradora(this.value);
																				}",
																				"select2:unselect" => "function() {
																					completarinfoaseguradora(null);
																				}" 
																			]
																		]);
																	?>
																	<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
																</div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Valor reclamación') ?>
																	<?=Html::textInput('valor_reclamacion[]', $model->aseguradoraAccidenteIncidentes[0]->valor_reclamacion,
																		[
																			'id'=> 'valor_reclamacion', 
																			'class' => 'form-control valorReclamacion', 
																			'placeholder' => 'Digite ...',
																			'onkeyup' => "formato_numero(this);" ,
																			'onchange' => "formato_numero(this);",
																			'titulo' => 'Valor reclamación',
																			'tab' => 'aseguradora',
																		]
																	);
																	?>
																</div>

																<div class="col-md-12 col-xs-12 clearfix"><br/></div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Contacto aseguradora') ?>
																	<?=Html::label($array_data_contacto_proveedor[$model->aseguradoraAccidenteIncidentes[0]->id_proveedor]['nombre'], 'contacto_aseguradora', ['id'=> 'contacto_aseguradora', 'class' => 'form-control',]) ?>
																</div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Teléfono contacto aseguradora') ?>
																	<?=Html::label($array_data_contacto_proveedor[$model->aseguradoraAccidenteIncidentes[0]->id_proveedor]['telefono'], 'telefono_contacto_aseguradora', ['id'=> 'telefono_contacto_aseguradora', 'class' => 'form-control',]) ?>
																</div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Recobro aseguradora') ?>
																	<?=Html::textInput('valor_recobro[]', $model->aseguradoraAccidenteIncidentes[0]->valor_recobro,
																		[
																			'id'=> 'valor_recobro', 
																			'class' => 'form-control recobroAseguradora', 
																			'placeholder' => 'Digite ...',
																			'onkeyup' => "formato_numero(this);" ,
																			'onchange' => "formato_numero(this);",
																			'titulo' => 'Recobro aseguradora',
																			'tab' => 'aseguradora',
																		]
																	);
																	?>
																</div>

																<div class="col-md-12 col-xs-12 clearfix"><br/></div>

																<div class="col-md-4 col-xs-12">
																	<?=Html::label('Valor deducible') ?>
																	<?=Html::textInput('valor_deducible[]', $model->aseguradoraAccidenteIncidentes[0]->valor_deducible,
																		[
																			'id'=> 'valor_deducible', 
																			'class' => 'form-control valorDeducible', 
																			'placeholder' => 'Digite ...',
																			'onkeyup' => "formato_numero(this);" ,
																			'onchange' => "formato_numero(this);",
																			'titulo' => 'Valor deducible',
																			'tab' => 'aseguradora',
																		]
																	);
																	?>
																</div>

																<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?php }?>
									<?php if(isset($permisos[75])){?>
										<div class="tab-pane fade" role="tabpanel" id="cierre" aria-labelledby="cierre-tab">
											<div class="row col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="panel panel-default">
													<div class="panel-heading">
														<h6 class="panel-title">
															<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><label>Datos cierre</label></a>
														</h6>
													</div>

													<div class="panel-body">
														<div class="alert alert-warning" role="alert">
															<label>Si se desea ingresar datos de cierre, los campos que tienen asterisco son obligatorios</label>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Fallo disciplinario (grado de la falta)') ?>
															<?php
																$initial = [];
																echo Select2::widget([
																	'name' => 'id_fallo_disciplinario',
																	'id' => 'id_fallo_disciplinario',
																	'data' => $array_fallo_disciplinario,
																	'value' => $model->cierreAccidenteIncidentes[0]->id_fallo_disciplinario,
																	'size' => Select2::SMALL,
																	'options' => [
																		'multiple' => false,
																		'aria-required' => 'true',
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control falloDisciplinario',
																		'titulo' => 'Fallo disciplinario (grado de la falta)',
																		'tab' => 'cierre',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Estado evento') ?>
															<?php
																echo Select2::widget([
																	'name' => 'id_estado_evento',
																	'id' => 'id_estado_evento',
																	'data' => $array_estado_evento,
																	'value' => $model->cierreAccidenteIncidentes[0]->id_estado_evento,
																	'size' => Select2::SMALL,
																	'options' => [
																		'multiple' => false, 
																		'aria-required' => 'true',
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control EstadoEvento',
																		'titulo' => 'Estado evento',
																		'tab' => 'cierre',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														</div>

														<div class="col-md-4 col-xs-12">
															<?=Html::label('Severidad') ?>
															<?php
																echo Select2::widget([
																	'name' => 'severidad_accinc',
																	'id' => 'severidad_accinc',
																	'data' => Yii::$app->params['severidad_accinc'],
																	'value' => $model->cierreAccidenteIncidentes[0]->severidad,
																	'size' => Select2::SMALL,
																	'options' => [
																		'multiple' => false, 
																		'aria-required' => 'true',
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control',
																		'titulo' => 'Severidad',
																		'tab' => 'cierre',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>	
														</div>

														<div class="col-md-12 col-xs-12 clearfix"><br/></div>
														<input type = "hidden" id = "cierre_definitivo" name = "cierre_definitivo" value="<?=$model->cierreAccidenteIncidentes[0]->cierre_definitivo?>">
													</div>
												</div>
											</div>
										</div>
									<?php }?>
								</div>
							</div>
							<?php
								if($modo_vista !== 'view' && ($model->cierreAccidenteIncidentes[0]->cierre_definitivo != 1 || !isset($permisos[30]))){
									?>
										<div class="row col-xs-12 clearfix"><hr/></div>
										<div class="row col-xs-12 text-right">
											<?= Html::Button('Guardar registro', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
										</div>
									<?php
								}
							?>
						<?php ActiveForm::end();?>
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
	var elementos = 1;
	var elementos_lesionado = <?=count($model->lesionadoAccidenteIncidentes)==0?(count($model->lesionadoAccidenteIncidentes)+2):(count($model->lesionadoAccidenteIncidentes)+1)?>;
	var elementos_tercero = <?=count($model->terceroAccidentesIncidentes)==0?(count($model->terceroAccidentesIncidentes)+2):(count($model->terceroAccidentesIncidentes)+1)?>;
	var elementos_testigo = <?=count($model->testigoAccidentesIncidentes)==0?(count($model->testigoAccidentesIncidentes)+2):(count($model->testigoAccidentesIncidentes)+1)?>;
	var titulo_msg = '<label>Registro incidentes/accidentes</label>';
	var array_franja_horaria = <?php echo json_encode($array_franja_horaria, JSON_FORCE_OBJECT)?>;
	var array_rol_lesionado = <?php echo json_encode($array_rol_lesionado, JSON_FORCE_OBJECT)?>;
	var array_tipo_activo = <?php echo json_encode($array_tipo_activo, JSON_FORCE_OBJECT)?>;
	var array_clase_activo = <?php echo json_encode($array_infraestructura, JSON_FORCE_OBJECT)?>;
	var array_subprocesos = <?php echo json_encode($array_subprocesos, JSON_FORCE_OBJECT)?>;
	var array_cargos = <?php echo json_encode($array_cargos, JSON_FORCE_OBJECT)?>;
	var array_marcas = <?php echo json_encode($array_marca, JSON_FORCE_OBJECT)?>;
	var array_proveedores = <?php echo json_encode($array_proveedor, JSON_FORCE_OBJECT)?>;
	var array_inventario = <?php echo json_encode($array_inventario, JSON_FORCE_OBJECT)?>;
	var array_lesionaccidenteincidente = <?php echo json_encode($array_lesionaccidenteincidente, JSON_FORCE_OBJECT)?>;
	var array_accion_correctiva = <?php echo json_encode($array_accion_correctiva, JSON_FORCE_OBJECT)?>;
	var array_accion_mejora = <?php echo json_encode($array_accion_mejora, JSON_FORCE_OBJECT)?>;
	$(function() {
		var data = [];
		if('<?=$modo_vista?>' == 'view'){
			$('input').attr('disabled', true);
			$('select').attr('disabled', true);
			$('textarea').attr('disabled', true);
		}

		if('<?=$model->id_empleado?1:0?>' == 1){
			completarinfooperador('<?=$model->id_empleado?>');
		}

		$("#NLesionado").click(function() {
			var valido = 'S';
			var respuesta = validarCamposLesionado();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_lesionado-'+elementos_lesionado+'>';

				cadena+= '<div id = "icono_borrado_lesionado" class="col-md-12 text-right"><button type = "button" class = "btn btn-xs btn-danger" onclick="Qlesionado(this)" data-id = "'+elementos_lesionado+'"><span class="glyphicon glyphicon-remove" title="Eliminar Lesionado" aria-hidden="true"></span> Borrar</button></div>';
				cadena+= '<div class="col-md-6"><label><b>Tipo lesionado</b></label><br/><select id="id_rol_lesionado" class="form-control rolLesionado" name="id_rol_lesionado[]" data-id = "rolLesionado'+elementos_lesionado+'" aria-required="true">';
				$.each(array_rol_lesionado, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-6"><label>Nombre</label><b/><input type="text" id="nombre_lesionado" name="nombre_lesionado[]" class="form-control nombreLesionado" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';

				cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';

				cadena+= '<div class="col-md-3"><label><b>Nro identificación</b></label><br/><input type="text" id="identificacion_lesionado" name="identificacion_lesionado[]" class="form-control identificacionLesionado" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-3"><label>Télefono</label><input type="text" id="telefono_lesionado" name="telefono_lesionado[]" class="form-control telefonoLesionado" maxlength="10" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-6"><label><b>Parte del cuerpo afectada</b></label><br/><select id="id_lesion_accidente_incidente" class="form-control parteLesionado" name="id_lesion_accidente_incidente['+elementos_lesionado+'][]" data-id = "parteLesionado'+elementos_lesionado+'">';
				$.each(array_lesionaccidenteincidente, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';

				cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';

				cadena+= '<div class="col-md-3"><label>Días incapacidad</label><br/><input type="text" id="diasincapacidad_lesionado" name="diasincapacidad_lesionado[]" class="form-control incapacidadLesionado" onkeyup="formato_numero(this);" onchange="formato_numero(this);"></div>';

				cadena+= '<div class="col-md-12 clearfix"><br/></div>';
				cadena+= '</div>';
				$("#DivLesionados").append(cadena);

				$("select[data-id='rolLesionado"+elementos_lesionado+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='rolLesionado"+elementos_lesionado+"']").val('').trigger('change');

				$("select[data-id='parteLesionado"+elementos_lesionado+"']").select2({
					placeholder: "Seleccione ...",
					multiple: true, 
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='parteLesionado"+elementos_lesionado+"']").val('').trigger('change');

				elementos_lesionado++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
		});

		$("#Ntercero").click(function() {
			var valido = 'S';
			var respuesta = validarCamposTercero();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_tercero-'+elementos_tercero+'>';
				cadena+= '<div id = "icono_borrado_tercero" class="col-md-12 text-right"><button type = "button" class = "btn btn-xs btn-danger" onclick="Qtercero(this)" data-id = "'+elementos_tercero+'"><span class="glyphicon glyphicon-remove" title="Eliminar Tercero" aria-hidden="true"></span> Borrar</button></div>';
				cadena+= '<div class="col-md-6"><label><b>Nombre</b></label><br/><input type="text" id="nombre_tercero" name="nombre_tercero[]" class="form-control nombreTercero" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-4"><label><b>Nro identificación</b></label><br/><input type="text" id="identificacion_tercero" name="identificacion_tercero[]" class="form-control identificacionTercero" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-2"><label><b>Teléfono</b></label><br/><input type="text" id="telefono_tercero" name="telefono_tercero[]" class="form-control telefonoTercero" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				
				cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';

				cadena+= '<div class="col-md-4"><label><b>Marca</b></label><br/><select id="marca_tercero" class="form-control marcaTercero" name="marca_tercero[]" data-id = "marcaTercero'+elementos_tercero+'">';
				$.each(array_marcas, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';
				cadena+= '<div class="col-md-4"><label><b>Tipo activo</b></label><br/><select id="tipo_tercero" class="form-control tipoTercero" name="tipo_tercero[]" data-id = "tipoTercero'+elementos_tercero+'">';
				$.each(array_tipo_activo, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';
				cadena+= '<div class="col-md-4"><label><b>Clase activo</b></label><br/><select id="clase_tercero" class="form-control claseTercero" name="clase_tercero[]"data-id = "claseTercero'+elementos_tercero+'">';
				$.each(array_clase_activo, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';	
	
				cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';

				cadena+= '<div class="col-md-2"><label><b>Placa</b></label><br/><input type="text" id="placa_tercero" name="placa_tercero[]" class="form-control placaTercero" maxlength="6"></div>';
				cadena+= '<div class="col-md-5"><label><b>Aseguradora</b></label><br/><select id="aseguradora_tercero" class="form-control aseguradoraTercero" name="aseguradora_tercero[]" data-id = "aseguradoraTercero'+elementos_tercero+'">';
				$.each(array_proveedores, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';

				cadena+= '<div class="col-md-5"><label><b>Inventario daños</b></label><br/><select id="inventario_danos" class="form-control InventarioTercero" name="inventario_danos['+elementos_tercero+'][]" data-id = "InventarioTercero'+elementos_tercero+'">';
				$.each(array_inventario, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';

				cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';

				cadena+= '<div class="col-md-6"><label><b>Empresa afiliadora</b></label><br/><input type="text" id="empresa_afiliadora" name="empresa_afiliadora[]" class="form-control empresaTercero"></div>';

				cadena+= '<div class="col-md-12 clearfix"><hr/></div>';
				cadena+= '</div>';
				$("#DivTerceros").append(cadena);
 
				$("select[data-id='marcaTercero"+elementos_tercero+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_marcas,
					size: "Select2::SMALL",
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='marcaTercero"+elementos_tercero+"']").val('').trigger('change');

				$("select[data-id='tipoTercero"+elementos_tercero+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='tipoTercero"+elementos_tercero+"']").val('').trigger('change');


				$("select[data-id='claseTercero"+elementos_tercero+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='claseTercero"+elementos_tercero+"']").val('').trigger('change');

				$("select[data-id='aseguradoraTercero"+elementos_tercero+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='aseguradoraTercero"+elementos_tercero+"']").val('').trigger('change');

				$("select[data-id='InventarioTercero"+elementos_tercero+"']").select2({
					placeholder: "Seleccione ...",
					multiple: true, 
					allowClear: true,
					theme: "krajee",
					data: array_tipo_activo,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='InventarioTercero"+elementos_tercero+"']").val('').trigger('change');

				elementos_tercero++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
		});

		$("#Ntestigo").click(function() {
			var valido = 'S';
			var respuesta = validarCamposTestigo();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_testigo-'+elementos_testigo+'>';
				cadena+= '<div class="col-md-1"><label>Nombre</label></div><div class="col-md-4"><input type="text" id="nombre" name="nombre[]" class="form-control nombreTestigo" data-id = "marcaTercero'+elementos_testigo+'" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-1"><label>Télefono</label></div><div class="col-md-2"><input type="text" id="telefono" name="telefono[]" class="form-control telefonoTestigo" maxlength="10" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-1"><label>Dirección</label> </div><div class="col-md-2"><input type="text" id="direccion" name="direccion[]" class="form-control direccionTestigo" aria-required="true"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-1"><button type = "button" data-id = "'+elementos_testigo+'" class = "btn btn-xs btn-danger" onclick="Qtestigo(this)"><span class="glyphicon glyphicon-remove" title="Eliminar Testigo" aria-hidden="true"></span> Borrar</button></div>';
				cadena+= '<div class="col-md-12 clearfix"><br/></div>';
				cadena+= '</div>';
				$("#DivTestigos").append(cadena);
				elementos_testigo++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
		});

		$("#NAccion").click(function() {
			var valido = 'S';
			var respuesta = validarCamposAccion();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_accion-'+elementos+'>';
				cadena+= '<div class="col-md-1"><label><b>Acción correctiva</b></label></div>';
				cadena+= '<div class="col-md-4"><select id="id_accion_correctiva" class="form-control accionCorrectiva" name="id_accion_correctiva[]" data-id = "id_accion_correctiva'+elementos+'" aria-required="true">';
				$.each(array_accion_correctiva, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style="top: 7px;"></span></div>';
				
				cadena+= '<div class="col-md-1"><label><b>Acción mejora</b></label></div>';
				cadena+= '<div class="col-md-5"><select id="id_accion_mejora" class="form-control accionMejora" name="id_accion_mejora[]" data-id = "id_accion_mejora'+elementos+'">';
				$.each(array_accion_mejora, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select></div>';

				cadena+= '<div class="col-md-1"><button type = "button" data-id = "'+elementos+'" class = "btn btn-xs btn-danger" onclick="Qaccion(this)"><span class="glyphicon glyphicon-remove" title="Eliminar Acción" aria-hidden="true"></span> Borrar</button></div>';

				cadena+= '<div class="col-md-12 clearfix"><br/></div>';
				cadena+= '</div>';
				$("#DivAcciones").append(cadena);

				$("select[data-id='id_accion_correctiva"+elementos+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_marcas,
					size: "Select2::SMALL",
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='id_accion_correctiva"+elementos+"']").val('').trigger('change');

				$("select[data-id='id_accion_mejora"+elementos+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_marcas,
					size: "Select2::SMALL",
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='id_accion_mejora"+elementos+"']").val('').trigger('change');

				elementos++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
		});

		$("#NAseguradora").click(function() {
			var valido = 'S';
			var respuesta = validarCamposAseguradora();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_aseguradora-'+elementos+'>';
				cadena+= '<div id = "icono_borrado_aseguradora" class="col-md-12 text-right"><button type = "button" class = "btn btn-xs btn-danger" onclick="Qaseguradora(this)" data-id = "'+elementos+'"><span class="glyphicon glyphicon-remove" title="Eliminar Aseguradora" aria-hidden="true"></span> Borrar</button></div>';
				cadena+= '<div class="col-md-4"><label>Fecha reporte</label><br/><input type="text" id="fecha_reporte_aseguradora" name="fecha_reporte_aseguradora[]" class="form-control fechareporteAseguradora" tab="aseguradora" data-id = "fechareporteAseguradora'+elementos+'" readOnly><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-4"><label>Nombre</label></br><select id="nombre_aseguradora" class="form-control nombreAseguradora" name="nombre_aseguradora[]" tab="aseguradora" data-id = "nombre_aseguradora'+elementos+'">';
				$.each(array_proveedores, function(key, value) {
					cadena+= '<option value = "'+key+'">'+value+'</option>';
				});
				cadena+= '</select><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></div>';
				cadena+= '<div class="col-md-4"><label>Valor reclamación</label><br/><input type="text" id="valor_reclamacion" name="valor_reclamacion[]" class="form-control valorReclamacion" tab="aseguradora" placeholder="Digite ..." onkeyup="formato_numero(this);" onchange="formato_numero(this);" data-id = "valorReclamacion'+elementos+'"></div>';

				cadena+= '<div class="col-md-12 clearfix"><br/></div>';

				cadena+= '<div class="col-md-4"><label>Contacto aseguradora</label><br/><label id="contacto_aseguradora" name="contacto_aseguradora[]" class="form-control"></div>';
				cadena+= '<div class="col-md-4"><label>Teléfono contacto aseguradora</label><br/><label id="telefono_contacto_aseguradora" name="telefono_contacto_aseguradora[]" class="form-control"></div>';
				cadena+= '<div class="col-md-4"><label>Recobro aseguradora</label><br/><input type="text" id="valor_recobro" name="valor_recobro[]" class="form-control recobroAseguradora" tab="aseguradora" placeholder="Digite ..." onkeyup="formato_numero(this);" onchange="formato_numero(this);" data-id = "recobroAseguradora'+elementos+'"></div>';

				cadena+= '<div class="col-md-12 clearfix"><br/></div>';

				cadena+= '<div class="col-md-4"><label>Valor deducible</label><br/><input type="text" id="valor_deducible" name="valor_deducible[]" class="form-control valorDeducible" tab="aseguradora" placeholder="Digite ..." onkeyup="formato_numero(this);" onchange="formato_numero(this);" data-id = "valorDeducible'+elementos+'"></div>';

				cadena+= '<div class="col-md-12 clearfix"><br/></div>';
				cadena+= '</div>';
				$("#DivAseguradoras").append(cadena);

				$("input[data-id='fechareporteAseguradora"+elementos+"']").kvDatepicker({
					// clearBtn: true,
					todayHighlight: true,
					autoWidget: true,
					// isRTL: false,
					autoclose:true,
					language: 'es',
					locale:'es',
					format: 'yyyy-mm-dd',
					startDate: "-365d",
					endDate: "0d",
				});

				$("select[data-id='nombre_aseguradora"+elementos+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					data: array_proveedores,
					size: "Select2::SMALL",
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='nombre_aseguradora"+elementos+"']").val('').trigger('change');

				elementos++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
		});

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->id_accidentes_incidentes?>'){
            $(window).load(function() {
                $(".panel-body input, select, textarea").each(function() {
                    if(!$(this).attr('data-datepicker-source') && !$(this).attr('data-krajee-datetimepicker') && $(this).attr('type') == 'text'){
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

       //Recorre campos buscando validaciones modelo
        $("#Guardar").hover(function() {
            $(".panel-body input, select, textarea").each(function() {
				if(($(this).attr('data-datepicker-source') || $(this).attr('data-krajee-datetimepicker')) && $(this).attr('type') == 'text'){
					$("#"+this.id).blur();
				}else{
					$("#"+this.id).select();
					$("#"+this.id).blur();
				}
            });
            $(this).focus();
        });

		$("#Guardar").click(function() {
			var $btn = $(this).button('loading');
			$("#loading").removeClass("hide");
			
			setTimeout(function(){
				var valido = 'S';
				var data = [];

				// VALIDACIÓN TAB ACCIDENTE.
				// Se recorre validación de datos obligatorios del formulario
				var datos_completos = 'S';
				var alertas = '';
				$(".help-block").each(function() {
					if($(this).html()){
						datos_completos = 'N';
						// console.log($(this).html())
						alertas+= '<li>'+$(this).html()+'</li>';
					}
				});
				if(datos_completos == 'N'){
					data['success'] = 0;
					data['msg'] = '<label>La información digitada es incorrecta.<br/><br/><small class="text-danger"><b>'+alertas+'</b></small></label>';
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msg, data);return false;
				}

				// Se valida que los datos de lesionados esten completos y sean válidos
				var msg = '';
				var id = null;
				var dato_digitado = 0;
				var string = 'div_lesionado-';
				$("#DivLesionados div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						dato_digitado = 0;var cant_campos = 0;
						$("#"+string+id+" input").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						if(dato_digitado > 0 && cant_campos != dato_digitado){
							msg = '<label>Falta datos de los lesionados que desea guardar</label>';
						}

						if(dato_digitado > 0 && cant_campos == dato_digitado){
							var respuesta = validarCamposLesionado();
							if(respuesta){
								data['success'] = 0;
								data['msg'] = respuesta;
								msg = respuesta;
								lanzaRespuesta(titulo_msg, data);
								$btn.button('reset');
								return false;
							} 
						}
					}
				});
				if(msg != ''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// Se valida que los datos de terceros involucrados esten completos y sean válidos
				var msg = '';
				var id = null;
				var dato_digitado = 0;
				var string = 'div_tercero-';
				$("#DivTerceros div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						dato_digitado = 0;var cant_campos = 0;
						$("#"+string+id+" input").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						if(dato_digitado > 0 && cant_campos != dato_digitado){
							msg = '<label>Falta datos de los terceros involucrados que desea guardar</label>';
						}

						if(dato_digitado > 0 && cant_campos == dato_digitado){
							var respuesta = validarCamposTercero();
							if(respuesta){
								data['success'] = 0;
								data['msg'] = respuesta;
								msg = respuesta;
								lanzaRespuesta(titulo_msg, data);
								$btn.button('reset');
								return false;
							} 
						}
					}
				});
				if(msg != ''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// Se valida que los datos de testigos esten completos y sean válidos
				var msg = '';
				var id = null;
				var dato_digitado = 0;
				var string = 'div_testigo-';
				$("#DivTestigos div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						dato_digitado = 0;var cant_campos = 0;
						$("#"+string+id+" input").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						if(dato_digitado > 0 && cant_campos != dato_digitado){
							msg = '<label>Falta datos de los testigos que desea guardar</label>';
						}

						if(dato_digitado > 0 && cant_campos == dato_digitado){
							var respuesta = validarCamposTestigo();
							if(respuesta){
								data['success'] = 0;
								data['msg'] = respuesta;
								msg = respuesta;
								lanzaRespuesta(titulo_msg, data);
								$btn.button('reset');
								return false;
							} 
						}
					}
				});
				if(msg != ''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// Se valida que los datos evidencias
				msg = validarFileInput();
				if(msg !=''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// VALIDACIÓN TAB INVESTIGACIÓN.
				// Se valida que los datos de acciones correctivas / mejora esten completos y sean válidos
				var msg = '';
				var id = null;
				var dato_digitado = 0;
				var string = 'div_accion-';
				$("#DivAcciones div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						dato_digitado = 0;var cant_campos = 0;
						$("#"+string+id+" input").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						if(dato_digitado > 0 && cant_campos != dato_digitado){
							msg = '<label>Falta datos de las acciones correctivas / mejora que desea guardar</label>';
						}

						if(dato_digitado > 0 && cant_campos == dato_digitado){
							var respuesta = validarCamposAccion();
							if(respuesta){
								data['success'] = 0;
								data['msg'] = respuesta;
								msg = respuesta;
								lanzaRespuesta(titulo_msg, data);
								$btn.button('reset');
								return false;
							} 
						}
					}
				});
				if(msg != ''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// Capturar datos acciones dadas por el usuario
				var array_acciones_investigacion = {};
				var i=0;
				$("#DivAcciones div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						var array = {};
						var valido = 0;
						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes.id.value == 'id_accion_correctiva' && $(this).val()){
								array[$(this).context.attributes.id.value] = $(this).val();
								valido = 1;
							}
							if(valido == 1){
								array[$(this).context.attributes.id.value] = $(this).val();
							}
						});

						if(array['id_accion_correctiva']){
							array_acciones_investigacion[i++] = array;
						}
					}
				});
				$('#acciones_correc').val(JSON.stringify(array_acciones_investigacion));

				// VALIDACIÓN TAB ASEGURADORA.
				// Se valida que los datos de aseguradoras esten completos y sean válidos
				var msg = '';
				var id = null;
				var dato_digitado = 0;
				var string = 'div_aseguradora-';
				$("#DivAseguradoras div").each(function(){
					if(this.id.includes(string)){
						id = this.id.replace(string,'');
						dato_digitado = 0;var cant_campos = 0;
						$("#"+string+id+" input").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						$("#"+string+id+" select").each(function(){
							if($(this).context.attributes["aria-required"]){
								if($(this).context.attributes["aria-required"].value == 'true'){
									if($(this).context.attributes.id.value){
										cant_campos++;

										if($(this).val()){
											dato_digitado++;
										}
									}
								}
							}
						});

						if(dato_digitado > 0 && cant_campos != dato_digitado){
							msg = '<label>Falta datos de las aseguradoras que desea guardar</label>';
						}

						if(dato_digitado > 0 && cant_campos == dato_digitado){
							var respuesta = validarCamposAseguradora();
							if(respuesta){
								data['success'] = 0;
								data['msg'] = respuesta;
								msg = respuesta;
								lanzaRespuesta(titulo_msg, data);
								$btn.button('reset');
								return false;
							} 
						}
					}
				});
				if(msg != ''){
					data['success'] = 0;
					data['msg'] = msg;
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				// VALIDACIÓN TAB CIERRE.
				var msg = '';
				var dato_digitado = 0;
				var cant_campos = 0;
				$("div#cierre select").each(function(){
					if($(this).context.attributes["aria-required"]){
						if($(this).context.attributes["aria-required"].value == 'true'){
							if($(this).context.attributes.id.value){
								cant_campos++;

								if($(this).val()){
									dato_digitado++;
								}
							}
						}
					}
				});
				if(dato_digitado > 0 && cant_campos != dato_digitado){
					data['success'] = 0;
					data['msg'] = '<label>Falta datos para realizar el cierre del reporte</label>';
					lanzaRespuesta(titulo_msg, data);
					$btn.button('reset');
					$("#loading").addClass("hide");
					return false;
				}

				if(dato_digitado > 0 && cant_campos == dato_digitado){
					lanzaConfirmacion(titulo_msg, '<label>Seleccione el tipo de cierre que desea realizar.<br/><small class="text-danger"><b>Si no desea realizar el cierre, borre los datos en la pestaña cierre</b></small></label>', "enviarFormulario(0)");
					$("#BtnCerrar").html('Cerrar definitivamente').addClass('btn-danger');
					$(".okay-button ").html('Solo cerrar');

					$("#BtnCerrar").attr('onclick', "enviarFormulario(1)");

					$("#loading").addClass("hide");
				}else{
					enviarFormulario(0);
				}
			}, 1);
		});

		$("#latitud").change(function() {
			$('#accidentesincidentes-coordenadas').val($("#latitud").val()+','+$("#longitud").val())
		});

		$("#longitud").change(function() {
			$('#accidentesincidentes-coordenadas').val($("#latitud").val()+','+$("#longitud").val())
		});
	});

	function completarinfooperador(id){
		$('#fecha_ingreso_operador').html('');
		$('#padrino_operador').html('');
		$('#antiguedad_operador').html('');
		$('#nivel_experticia_operador').html('');
		$('#estado_operador').html('');
		$('#numero_telefonico_operador').html('');
		$('#otro_numero_operador').html('');
		$('#edad_operador').html('');

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=operaciones%2Fbuscaroperador'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id' : id
			},
			success: function (data) {
				// console.log('data ',data);

				$('#fecha_ingreso_operador').html(data.fecha_ingreso);
				$('#padrino_operador').html(data.padrino);
				$('#antiguedad_operador').html(data.antiguedad_anios);
				$('#nivel_experticia_operador').html(data.nivel_experticia);
				$('#estado_operador').html(data.estado);
				$('#numero_telefonico_operador').html(data.celular);
				$('#otro_numero_operador').html(data.telefono);
				$('#edad_operador').html(data.edad);

				$('#loading').addClass('hide');
			}
		});
	}

	function completarinfoaseguradora(id){
		$('#contacto_aseguradora').html('');
		$('#telefono_contacto_aseguradora').html('');

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=operaciones%2Fbuscaraseguradora'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id' : id
			},
			success: function (data) {
				console.log('data ',data);

				$('#contacto_aseguradora').html(data.nombre);
				$('#telefono_contacto_aseguradora').html(data.telefono);

				$('#loading').addClass('hide');
			}
		});
	}

	function enviarFormulario(cierre){
		// Capturar evidencias ANÁLISIS DEL EVENTO EN EL LUGAR DE LOS HECHOS
		var array_archivos = '';
		$("div#divSoporteAccidente div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
			var id = $(this).context.attributes.id.value;
			var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
			// console.log('id ',id, 'nombre ',nombre);
			// Capturar los archivos que se agregaron en la edición que se esta realizando
			$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
				// console.log('this 2', this);
				array_archivos+= nombre+'<||>';
			});
		});
		console.log('array_archivos ',array_archivos);
		$("#archivos").val(array_archivos);

		
		



		// Capturar evidencias ANÁLISIS DEL EVENTO EN EL LUGAR DE LOS HECHOS
		var array_archivos = '';
		$("div#divSoporteJuridica div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
			var id = $(this).context.attributes.id.value;
			var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
			// console.log('id ',id, 'nombre ',nombre);
			// Capturar los archivos que se agregaron en la edición que se esta realizando
			$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
				// console.log('this 2', this);
				array_archivos+= nombre+'<||>';
			});
		});
		console.log('array_archivos ',array_archivos);
		$("#archivos_juridica").val(array_archivos);

		$('#cierre_definitivo').val(cierre);
		$("#loading").removeClass("hide");
		$("#RegistroAccInc").submit();
	}

	function cargarsubproceso(val){
		$('#accidentesincidentes-id_subproceso').find('option').remove().end();

		if(array_subprocesos[val]){
			$.each(array_subprocesos[val], function( index, value ) {
				// console.log( index , ": " , value );
				$("#accidentesincidentes-id_subproceso").append('<option value='+index+'>'+value+'</option>');
			});
			$("#accidentesincidentes-id_subproceso").val('').trigger('change');
		}
	}

	function cargararea(val){
		$('#accidentesincidentes-id_cargo').find('option').remove().end();

		if(array_subprocesos[val]){
			$.each(array_cargos[val], function( index, value ) {
				// console.log( index , ": " , value );
				$("#accidentesincidentes-id_cargo").append('<option value='+index+'>'+value+'</option>');
			});
			$("#accidentesincidentes-id_cargo").val('').trigger('change');
		}
	}

	function validarCamposLesionado(){
		var msg = '';
		$(".rolLesionado").each(function(){
			if(!$(this).val()){
				msg = '<label>Debe seleccionar el tipo lesionado</label>';
			}
		});
		if(msg != ''){
			return msg;
		}

		$(".nombreLesionado").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>El nombre del lesionado tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite nombre del lesionado</label>';
		});
		if(msg != ''){
			return msg;
		}
		
		$(".identificacionLesionado").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La identificación del lesionado tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite la identificación del lesionado</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".telefonoLesionado").each(function(){
			msg = validarTelefono($(this).val());
		});
		if(msg != ''){
			return msg;
		}

		// $(".parteLesionado").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar la parte del cuerpo afectada del lesionado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".incapacidadLesionado").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe digitar días incapacidad del lesionado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }
	}

	function validarCamposTercero(){
		var msg = '';
		$(".nombreTercero").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La nombre del tercero involucrado tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite el nombre del tercero involucrado</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".identificacionTercero").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La identificación del tercero involucrado tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite la identificación del tercero</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".telefonoTercero").each(function(){
			msg = validarTelefono($(this).val());
		});
		if(msg != ''){
			return msg;
		}

		// $(".marcaTercero").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar la marca del tercero involucrado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".tipoTercero").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar el tipo de activo del tercero involucrado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".claseTercero").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar la clase activo del tercero involucrado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".placaTercero").each(function(){
			// msg = validarPlaca($(this).val());
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".aseguradoraTercero").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar la aseguradora del tercero involucrado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }
		
		// $(".inventarioTercero").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar el inventario daños del tercero involucrado</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }
	}

	function validarCamposTestigo(){
		var msg = '';
		$(".nombreTestigo").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>El nombre del testigo tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite nombre del testigo</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".telefonoTestigo").each(function(){
			msg = validarTelefono($(this).val());
		});
		if(msg != ''){
			return msg;
		}

		$(".direccionTestigo").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La dirección del testigo tiene caracteres no válidos y no puede estar en blanco</label>';
			}
		});
		if(msg != ''){
			return msg;
		}
	}

	function validarCamposAccion(){
		var msg = '';
		$(".accionCorrectiva").each(function(){
			if(!$(this).val()){
				msg = '<label>Debe seleccionar la acción correctiva en investigación</label>';
			}
		});
		if(msg != ''){
			return msg;
		}

		// $(".accionMejora").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe seleccionar la acción mejora en investigación</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }
	}

	function validarCamposAseguradora(){
		var msg = '';
		$(".fechareporteAseguradora").each(function(){
			if(!$(this).val()){
				msg = '<label>Debe seleccionar la acción correctiva en aseguradora</label>';
			}
		});
		if(msg != ''){
			return msg;
		}

		$(".nombreAseguradora").each(function(){
			if(!$(this).val()){
				msg = '<label>Debe seleccionar el nombre de la aseguradora en aseguradora</label>';
			}
		});
		if(msg != ''){
			return msg;
		}

		// $(".valorReclamacion").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe digitar el valor reclamación en aseguradora</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".recobroAseguradora").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe digitar el recobro aseguradora en aseguradora</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }

		// $(".valorDeducible").each(function(){
			// if(!$(this).val()){
				// msg = '<label>Debe digitar el valor deducible en aseguradora</label>';
			// }
		// });
		// if(msg != ''){
			// return msg;
		// }
	}

	function validarExistenciaArchivo(obj, div){
		var data = [];var msg = '';var array_archivos = [];
		$("div#"+div+" div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
			var id = $(this).context.attributes.id.value;
			var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
			// console.log('id ',id, 'nombre ',nombre);
			array_archivos[array_archivos.length] = nombre;
		});
		// console.log(array_archivos);
		// console.log("Elementos duplicados:", validarDuplicadosArray(array_archivos));

		if(validarDuplicadosArray(array_archivos).length > 0){
			data['success'] = 0;
			msg = '<label>El archivo ya fue agregado en la pestaña <u><em>'+$('#'+div).attr('tab')+'</em></u></label>';
			data['msg'] = msg;
			lanzaRespuesta(titulo_msg, data);
			setTimeout(function(){
				$('#'+obj.id).fileinput('clear');
			}, 1);
		}

		if(msg){
			return msg;
		}
	}

	function Qlesionado(obj){
		id_borrar = 'div_lesionado-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar éste lesionado</label>', "eliminar('"+id_borrar+"')");
	}

	function Qtercero(obj){
		id_borrar = 'div_tercero-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar éste tercero involucrado</label>', "eliminar('"+id_borrar+"')");
	}

	function Qtestigo(obj){
		id_borrar = 'div_testigo-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar éste testigo</label>', "eliminar('"+id_borrar+"')");
	}

	function Qaccion(obj){
		id_borrar = 'div_accion-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar ésta acción correctiva</label>', "eliminar('"+id_borrar+"')");
	}

	function Qaseguradora(obj){
		id_borrar = 'div_aseguradora-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar ésta aseguradora</label>', "eliminar('"+id_borrar+"')");
	}

	function eliminar(id_eliminar){
		$("#"+id_eliminar).remove();
		$('#myModal').modal('hide');
	}
</script>