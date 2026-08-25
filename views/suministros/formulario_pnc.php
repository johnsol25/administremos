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

// echo "<pre>permiso";print_r($permisos);die;
// echo "<pre>";print_r($array_soportes);
// echo "<pre>";print_r($array_proveedor);
// echo "<pre>";print_r($tarea_montaje);die;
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

	.iconoCargando{
		float: right; 
		position: relative;
		right: 0px;
		left: 6px;
		top: -1px;
		z-index: 1;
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
                    <div class="col-md-12 col-xs-12">
					    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listadocumentospnc'], ['class' => 'btn btn-default']) ?>
						<?php
							if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
								if(isset($permisos[2])){
									echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Pnc', ['create_pnc'], ['class' => 'btn btn-default']);
								}
								echo "&nbsp;";
								if(isset($permisos[3])){
									echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update_pnc', 'id' => $model->id_pnc_tarea], ['class' => 'btn btn-default']);
								}
							}
						?>
						<div class="col-md-12 col-xs-12 clearfix"><br/></div>

						<?php $form = ActiveForm::begin([/*'action' => '',*/'id' => 'documentopnc', 'method' => 'post']);?>
							<?php
								$titulo_tab1 = Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][1];
								$titulo_tab2 = Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][2];
								$titulo_tab3 = Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][3];
								$titulo_tab4 = Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][4];
							?>
							<div class="col-md-12 col-xs-12">
								<h6>
									<ul class="nav nav-tabs" id="myTabs1" role="tablist">
										<li role="presentation" class="active"><a href="#creacion" id="creacion-tab" role="tab" data-toggle="tab" aria-controls="creacion" aria-expanded="true"><?=$titulo_tab1?></a></li>
										<?php if(isset($permisos[80])){?>
											<li role="presentation" class=""><a href="#envio_garantia" role="tab" id="investigacion-tab" data-toggle="tab" aria-controls="envio_garantia" aria-expanded="false"><?=$titulo_tab2?></a></li>
										<?php }?>
										<?php if(isset($permisos[81])){?>
											<li role="presentation" class=""><a href="#proveedor" role="tab" id="juridica-tab" data-toggle="tab" aria-controls="proveedor" aria-expanded="false"><?=$titulo_tab3?></a></li>
										<?php }?>
										<?php if(isset($permisos[82])){?>
											<li role="presentation" class=""><a href="#cierre" role="tab" id="aseguradora-tab" data-toggle="tab" aria-controls="cierre" aria-expanded="false"><?=$titulo_tab4?></a></li>
										<?php }?>
									</ul>
								</h6>
								<?php
									// cuando se crea un pnc desde modulo gestion de tareas se elige una tarea
									$array_extensiones = [];
									// Obtener extension parte la cual esta involucrada en la tarea del montaje
									if($tarea_montaje->tareaParteMarca){
										foreach($tarea_montaje->tareaParteMarca AS $dataparmont){
											if($dataparmont->activate == 1){
												$id_parte_marca_montaje = $dataparmont->id_parte_marca;
	// echo " <br/> extension´para desmontada ";print_r($dataparmont->parteMarca->referencia_alterna);
											}
										}
									}

									// Si se genera consumo desde una tarea
									if(isset($model->tarea->tareaParteMarca)){
										foreach($model->tarea->tareaParteMarca AS $tareapartemarca){
											if($tareapartemarca->activate == 1){
												// echo "<pre>";print_r($tareapartemarca);

												$id_parte = $tareapartemarca->id_parte;
												$id_parte_marca = $tareapartemarca->id_parte_marca;
												$nombre_parte = TRIM($tareapartemarca->parte->nombre);
												$referencia_inteligente = TRIM($tareapartemarca->parte->referencia_inteligente);
												$grupo_inventario = TRIM($tareapartemarca->parte->grupoInventario->grupoInventarioPadre->nombre);
												$subgrupo_inventario = TRIM($tareapartemarca->parte->grupoInventario->nombre);

												foreach($tareapartemarca->parte->parteMarcas AS $partemarca){
													$array_extensiones[$partemarca->id_parte_marca] = TRIM($partemarca->referencia_alterna);
													$array_extensiones_desc[$partemarca->id_parte_marca] = TRIM($partemarca->descripcion_extension);
// echo " <br/> extensiones asociadas a la parte ".$partemarca->referencia_alterna;
													if($partemarca->id_parte_marca == $id_parte_marca_montaje){
														$extension = TRIM($partemarca->referencia_alterna);
														$descripcion_extension = TRIM($partemarca->descripcion_extension);
														$garantia = $partemarca->valor_garantia?$partemarca->valor_garantia.' '.$partemarca->sistemaMedidaGarantia->nombre:'-';
													}
												}

												$tipo_inventario = TRIM($tareapartemarca->parte->tipoInventario->nombre);
												$tarea_manto = TRIM($tareapartemarca->tarea->tareaPolitica->tareaTeorica->accion->nombre).' '.($tareapartemarca->tarea->tareaPolitica->tareaTeorica->id_parte?TRIM($tareapartemarca->tarea->tareaPolitica->tareaTeorica->parte->nombre):TRIM($tareapartemarca->tarea->tareaPolitica->tareaTeorica->complemento->nombre));

												$activo_padre = TRIM($tareapartemarca->tarea->activo->codigo).' - '.TRIM($tareapartemarca->tarea->activo->nombre);
												$nro_motor_padre = TRIM($tareapartemarca->tarea->activo->numero_serial_motor);
												$vin_padre = TRIM($tareapartemarca->tarea->activo->Serie_VIN);

												foreach($tareapartemarca->tarea->activo->marcaActivos AS $datamarcas){
													if($datamarcas->activate == 1){
														$marca_padre = $datamarcas->marca->nombre;
														$modelo_padre = $datamarcas->parteMarca->modelo->nombre;
													}
												}

												$variable_control_activo_mayor_momento_pnc = $tareapartemarca->tarea->valor_var_actual;
												$variable_control_montaje = $tarea_montaje->valor_var_actual;
												$duracion_parte_segun_variable_control = $tareapartemarca->tarea->duracion_parte;

												foreach($tareapartemarca->tarea->tareaPolitica->tareaPoliticaFrecuencias AS $datafrecuencia){
													if($datafrecuencia->activate == 1){
														$duracion_parte_segun_weibull = $datafrecuencia->frecuencia->valor;
														$nombre_variable_control_parte_pnc = $datafrecuencia->frecuencia->sistemaMedida->nombre;
														$duracion_esperada = $datafrecuencia->frecuenciaEsperada->valor?$datafrecuencia->frecuenciaEsperada->valor:0;

														if($duracion_esperada>0){
															$porcentaje_duracion = number_format(($duracion_parte_segun_variable_control / $duracion_esperada)*100,2);
														}else{
															$porcentaje_duracion = 0;
														}
													}
												}

												$fecha1= new DateTime(date_format(date_create($model->tarea->fecha_fin), "Y-m-d"));
												if($tarea_montaje->fecha_fin){
													$fecha2= new DateTime(date_format(date_create($tarea_montaje->fecha_fin), "Y-m-d"));
												}else{
													$fecha2= new DateTime(date_format(date_create($model->tarea->activo->fecha_inicio_operacion), "Y-m-d"));
												}

												$diff = $fecha1->diff($fecha2);
												$dias_duracion = $diff->days;
												// echo "<pre>";
												// echo "<br/>id_parte_marca activo : ".$tareapartemarca->parte;
												// echo "<br/>marca activo : ".$tareapartemarca->tarea->activo->marca;
												// echo "<br/>";print_r($tareapartemarca->tarea->activo->parteMarca->modelo);
											}
										}
									}

									// cuando se crea un pnc desde suministros se elige un parte y su extension
									if($model->id_parte_marca){
										$referencia_inteligente = TRIM($model->parte->referencia_inteligente);
										$nombre_parte = TRIM($model->parte->nombre);
										$grupo_inventario = TRIM($model->parte->grupoInventario->grupoInventarioPadre->nombre);
										$subgrupo_inventario = TRIM($model->parte->grupoInventario->nombre);
										$tipo_inventario = TRIM($model->parte->tipoInventario->nombre);

										foreach($model->parte->parteMarcas AS $partemarca){
											if($partemarca->id_parte_marca == $model->id_parte_marca){
												$extension = TRIM($partemarca->referencia_alterna);
												$descripcion_extension = TRIM($partemarca->descripcion_extension);
												$garantia = $partemarca->valor_garantia?$partemarca->valor_garantia.' '.$partemarca->sistemaMedidaGarantia->nombre:'-';
											}
										}
									}
								?>
								<div class="col-m-12 tab-content" id="myTabContent1">
									<div class="tab-pane fade active in" role="tabpanel" id="creacion" aria-labelledby="creacion-tab">
										<div class="col-md-12 col-xs-12"><br/></div>
										<div class="col-md-12 col-xs-12">
											<div class="col-md-12 clearfix"></div>
											<div class="col-md-2 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_pnc_tarea'),'', ['class' => 'help-block']);
													echo Html::Label($model->id_pnc_tarea, '', ['class' => 'help-block form-control']);
												?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?php
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo $form->field($model, 'fecha_pnc')->widget(DatePicker::classname(), [
															'readonly' => false,
															'options' => [
																'placeholder' => 'Seleccione ...',
																'titulo' => $model->getAttributeLabel('fecha_pnc'),
																'tab' => $titulo_tab1,
																'class' => 'requeridoPnc form-control',
																'value' => date('Y-m-d'),
															],
															'pluginOptions' => [
																'autoclose' => true,
																'format' => 'yyyy-mm-dd',
															]
														]);
													}else{
														echo Html::Label($model->getAttributeLabel('fecha_pnc'),'', ['class' => 'help-block']);
														echo Html::Label($model->fecha_pnc, '', ['class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_parte'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		// console.log('formatRepo ',repo);

		if (repo.loading) {
			return repo.text;
		}

		if(repo.disabled == false){
			if(repo.referencia_inteligente){
				$("#nombre_parte").html(repo.text);
			}

			$("#grupo_inventario").html(repo.grupo_inventario);
			$("#subgrupo_inventario").html(repo.subgrupo_inventario);
			$("#tipo_inventario").html(repo.tipo_inventario);
		}
		if(repo.disabled == undefined){
			$("#nombre_parte").html('');
			$("#grupo_inventario").html('');
			$("#subgrupo_inventario").html('');
			$("#tipo_inventario").html('');
		}

		if(repo.referencia_inteligente){
			var markup = repo.referencia_inteligente+' - '+repo.text;
		}else{
			var markup = repo.text;
		}

		return '<div style="overflow:hidden;">' + markup + '</div>'
	};
JS;
														$array_partes[$id_parte] = $referencia_inteligente;

														// Register the formatting script
														$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

														echo Select2::widget([
															'name' => 'PncTarea[id_parte]',
															'id' => 'pnctarea-id_parte',
															'data' => $array_partes,
															'value' => $id_parte,
															'language' => 'es',
															'options' => [
																'placeholder' => 'Seleccione ...',
																'class' => 'requeridoPnc',
																'data-id' => 'id_parte',
																'titulo' => $model->getAttributeLabel('id_parte'),
																'tab' => $titulo_tab1,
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
																		$("#id_parte").focus();
																		return {
																			results: $.map(data, function (item) {
																				return {
																					id: item.id_parte,
																					text: item.nombre,
																					referencia_inteligente: item.referencia_inteligente,
																					unidad_medida: item.unidad_medida,
																					grupo_inventario: item.grupo_inventario,
																					subgrupo_inventario: item.subgrupo_inventario,
																					tipo_inventario: item.tipo_inventario
																				}
																			})
																		};
																	}'),
																	'cache' => true
																],
																'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
																'templateResult' => new JsExpression('formatRepo'),
																'templateSelection' => new JsExpression('formatRepo'),
															],
															'pluginEvents' => [
															    "select2:select" => "function() {
																	cargarExtensiones(this.value);
																}",
															    "select2:unselect" => "function() {
																	cargarExtensiones(null);
																}"
															]
														]);
													}else{
														echo Html::Label($referencia_inteligente, '', ['class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Nombre Parte','', ['class' => 'help-block']);?>
												<?= Html::Label($nombre_parte, 'nombre_parte', ['id' => 'nombre_parte', 'class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Grupo Inventario','', ['class' => 'help-block']);?>
												<?= Html::Label($grupo_inventario, '', ['id' => 'grupo_inventario', 'class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Subgrupo Inventario','', ['class' => 'help-block']);?>
												<?= Html::Label($subgrupo_inventario, '', ['id' => 'subgrupo_inventario', 'class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Tipo Inventario','', ['class' => 'help-block']);?>
												<?= Html::Label($tipo_inventario, '', ['id' => 'tipo_inventario', 'class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_parte_marca'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														// $array_extensiones[$id_parte_marca] = $extension;
														echo Select2::widget([
															'id' => 'pnctarea-id_parte_marca',
															'name' => 'PncTarea[id_parte_marca]',
															'data' => $array_extensiones,
															'value' => $id_parte_marca,
															'language' => 'es',
															'options' => [
																'placeholder' => 'Seleccione ...',
																'class' => 'requeridoPnc',
																'data-id' => 'id_parte_marca',
																'titulo' => $model->getAttributeLabel('id_parte_marca'),
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => ['allowClear' => true],
															'pluginEvents' => [
															    "select2:select" => "function() {
																	$('#descripcion_extension').html(array_extensiones_desc[this.value]);
																}",
															    "select2:unselect" => "function() {
																	$('#descripcion_extension').html('');
																}" 
															]
														]);
													}else{
														echo Html::Label($extension, '', ['id' => 'extension', 'class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-8 col-xs-12">
												<?= Html::Label('Descripción Extensión','', ['class' => 'help-block']);?>
												<?= Html::Label($descripcion_extension, '', ['id' => 'descripcion_extension', 'class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<h5>
														<b>Activo Padre</b>
														<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Información activo padre mayor"></span>
													</h5>
												</div>
												<div id="DivActivoPadre" class="panel panel-default col-md-12 col-xs-12">
													<div class="col-md-12 col-xs-12 clearfix"><br></div>
													<div class="col-md-12 col-xs-12">
														<div class="col-md-4 col-xs-12">
															<?php
																echo Html::Label('Activo padre','', ['class' => 'help-block']);
																if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
																	echo Html::Label('', '', ['class' => 'help-block form-control']);
																}else{
																	echo Html::Label($activo_padre, '', ['class' => 'help-block form-control']);
																}
															?>
														</div>
														<div class="col-md-4 col-xs-12">
															<?= Html::Label('Número Motor Activo padre','', ['class' => 'help-block']);?>
															<?= Html::Label($nro_motor_padre, '', ['class' => 'help-block form-control']);?>
														</div>
														<div class="col-md-4 col-xs-12">
															<?= Html::Label('Número Vin Activo padre','', ['class' => 'help-block']);?>
															<?= Html::Label($vin_padre, '', ['class' => 'help-block form-control']);?>
														</div>
														<div class="col-md-4 col-xs-12">
															<?= Html::Label('Marca Activo padre','', ['class' => 'help-block']);?>
															<?= Html::Label($marca_padre, '', ['class' => 'help-block form-control']);?>
														</div>
														<div class="col-md-4 col-xs-12">
															<?= Html::Label('Modelo Activo padre','', ['class' => 'help-block']);?>
															<?= Html::Label($modelo_padre, '', ['class' => 'help-block form-control']);?>
														</div>
													</div>
													<div class="col-md-12 col-xs-12 clearfix"><br/></div>
												</div>
											</div>
											<div class="col-md-6 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_empleado'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepoEmpleado = function (repo) {
		// console.log('formatRepoEmpleado ',repo);

		if (repo.loading) {
			return repo.text;
		}
		if(repo.disabled == false){
			$("#cargo").html(repo.cargo);
		}
		if(repo.disabled == undefined){
			$("#cargo").html('');
		}
		
		if(repo.nro_identificacion)
			var markup = '<span style="color:#00000F"><b>('+repo.nro_identificacion+')</b></span> - ' + repo.text;
		else
			var markup = repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;
														$array_empleados[$model->id_empleado] = TRIM($model->empleado->nombre).' '.TRIM($model->empleado->apellido);

														// Register the formatting script
														$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

														echo Select2::widget([
															'name' => 'PncTarea[id_empleado]',
															'id' => 'id_empleado',
															'data' => $array_empleados,
															'value' => $model->id_empleado,
															'language' => 'es',
															'options' => [
																'placeholder' => 'Seleccione usuario ...',
																'class' => 'requeridoPnc',
																'data-id' => 'id_empleado',
																'titulo' => 'Empleado que reporta PNC',
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => [
																'allowClear' => false,
																'minimumInputLength' => 3,
																'ajax' => [
																	'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
																	'dataType' => 'json',
																	'delay' => 350,
																	'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																	'processResults' => new JsExpression('function(data, params) {
																		$("#id_empleado").focus();
																		return {
																			results: $.map(data, function (item) {
																				return {
																					id: item.id_empleado,
																					text: item.nombre,
																					nro_identificacion: item.nro_identificacion,
																					cargo: item.cargo
																				}
																			})
																		};
																	}'),
																	'cache' => true
																],
																'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
																'templateResult' => new JsExpression('formatRepoEmpleado'),
																'templateSelection' => new JsExpression('formatRepoEmpleado'),
															],
															'pluginEvents' => [
																"select2:select" => "function() {

																}",
																"select2:unselect" => "function() {

																}"
															]
														]);
													}else{
														echo Html::Label(TRIM($model->empleado->nombre).' '.TRIM($model->empleado->apellido), '', ['class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-6 col-xs-12">
												<?= Html::Label('Cargo','', ['class' => 'help-block']);?>
												<?php
													$cargo = null;
													if(isset($model->empleado)){
														foreach($model->empleado->empleadoCargos AS $empleadoCargos){
															$cargo = $empleadoCargos->cargo->nombre;
														}
													}
													echo Html::Label($cargo, '', ['id' => 'cargo', 'class' => 'help-block form-control']);
												?>
											</div>
											<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<h5>
														<b>Proveedor</b>
														<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Información proveedor"></span>
													</h5>
												</div>
												<?php
													if($model->proveedor->contactoProveedors){
														foreach($model->proveedor->contactoProveedors AS $contactosproveedor){
															if($contactosproveedor->activate == 1){
																$nombre_contacto = $contactosproveedor->nombre;
																$numero_contacto = $contactosproveedor->telefono;
															}
														}
													}
												?>
												<div id="DivProveedor" class="panel panel-default col-md-12 col-xs-12">
													<div class="col-md-12 col-xs-12 clearfix"><br></div>
													<div class="col-md-8 col-xs-12">
														<?php
															if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
																echo Html::Label($model->getAttributeLabel('id_proveedor'),'', ['class' => 'help-block']);
																echo Html::Label(trim($model->proveedor->descripcion), '', ['class' => 'help-block form-control']);

															}else{
																if(isset($permisos[2]) || isset($permisos[2])){
																	$array = [];
																	foreach($array_proveedor As $key => $data){
																		$array[$key ] = $data['nombre'];
																	}
																	echo $form->field($model, 'id_proveedor')->widget(Select2::classname(), [
																		'data' => $array,
																		'language' => 'es',
																		'size' => Select2::SMALL,
																		'options' => [
																			'class' => 'requerido requeridoPnc', 
																			'placeholder' => 'Seleccione ...',
																			'titulo' => $model->getAttributeLabel('id_proveedor'),
																			'tab' => $titulo_tab1,
																		],
																		'pluginOptions' => [
																			'allowClear' => true,
																		],
																		'pluginEvents' => [
																			"select2:select" => "function() {
																				$('#nit_proveedor').html(array_proveedor[this.value]['identificacion']);
																				$('#nombre_contacto_proveedor').html(array_proveedor[this.value]['nombre_contacto']);
																				$('#numero_contacto_proveedor').html(array_proveedor[this.value]['numero_contacto']);
																			}",
																			"select2:unselect" => "function() {
																				$('#nit_proveedor').html('');
																				$('#nombre_contacto_proveedor').html('');
																				$('#numero_contacto_proveedor').html('');
																			}" 
																		]
																	]);
																}
															}
														?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
													</div>

													<div class="col-md-4 col-xs-12">
														<?= Html::Label('Nit Proveedor','', ['class' => 'help-block']);?>
														<?= Html::Label($model->proveedor->id_tributaria, '', ['id' => 'nit_proveedor', 'class' => 'help-block form-control']);?>
													</div>

													<div class="col-md-8 col-xs-12">
														<?= Html::Label('Nombre Contacto Proveedor','', ['class' => 'help-block']);?>
														<?= Html::Label($nombre_contacto, '', ['id' => 'nombre_contacto_proveedor', 'class' => 'help-block form-control']);?>
													</div>

													<div class="col-md-4 col-xs-12">
														<?= Html::Label('Número Contacto Proveedor','', ['class' => 'help-block']);?>
														<?= Html::Label($numero_contacto, '', ['id' => 'numero_contacto_proveedor', 'class' => 'help-block form-control']);?>
													</div>

													<div class="col-md-12 col-xs-12 clearfix"><br/></div>
												</div>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_tarea_montaje'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label(TRIM($tarea_manto), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>											
											<div class="col-md-4 col-xs-12">
												<?php
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo $form->field($model, 'id_momento_deteccion')->widget(Select2::classname(), [
															'data' => $array_momento_deteccion,
															'language' => 'es',
															'size' => Select2::SMALL,
															'options' => [
																'class' => 'requerido requeridoPnc', 
																'placeholder' => 'Seleccione ...',
																'titulo' => $model->getAttributeLabel('id_momento_deteccion'),
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => [
																'allowClear' => true,
															],
															'pluginEvents' => [
																"select2:select" => "function() {
																}",
																"select2:unselect" => "function() {
																}" 
															]
														]);
													}else{
														echo Html::Label($model->getAttributeLabel('id_momento_deteccion'),'', ['class' => 'help-block']);
														echo Html::Label(TRIM($model->momentoDeteccion->nombre), '', ['class' => 'help-block form-control']);
													}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo $form->field($model, 'id_sintoma')->widget(Select2::classname(), [
															'data' => $array_sintoma,
															'language' => 'es',
															'size' => Select2::SMALL,
															'options' => [
																'class' => 'requerido requeridoPnc', 
																'placeholder' => 'Seleccione ...',
																'titulo' => $model->getAttributeLabel('id_sintoma'),
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => [
																'allowClear' => true,
															],
															'pluginEvents' => [
																"select2:select" => "function() {
																}",
																"select2:unselect" => "function() {
																}" 
															]
														]);
													}else{
														echo Html::Label($model->getAttributeLabel('id_sintoma'),'', ['class' => 'help-block']);
														echo Html::Label(TRIM($model->sintoma->nombre), '', ['class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?php
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo $form->field($model, 'id_causa_inmediata')->widget(Select2::classname(), [
															'data' => $array_causainmediata,
															'language' => 'es',
															'size' => Select2::SMALL,
															'options' => [
																'class' => 'requerido requeridoPnc', 
																'placeholder' => 'Seleccione ...',
																'titulo' => $model->getAttributeLabel('id_causa_inmediata'),
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => [
																'allowClear' => true,
															],
															'pluginEvents' => [
																"select2:select" => "function() {
																}",
																"select2:unselect" => "function() {
																}" 
															]
														]);
													}else{
														echo Html::Label($model->getAttributeLabel('id_causa_inmediata'),'', ['class' => 'help-block']);
														echo Html::Label(TRIM($model->causaInmediata->nombre), '', ['class' => 'help-block form-control']);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo $form->field($model, 'id_causa_basica')->widget(Select2::classname(), [
															'data' => $array_causabasica,
															'language' => 'es',
															'size' => Select2::SMALL,
															'options' => [
																'class' => 'requerido claseCreacion', 
																'placeholder' => 'Seleccione ...',
																'titulo' => $model->getAttributeLabel('id_causa_basica'),
																'tab' => $titulo_tab1,
															],
															'pluginOptions' => [
																'allowClear' => true,
															],
															'pluginEvents' => [
																"select2:select" => "function() {
																}",
																"select2:unselect" => "function() {
																}" 
															]
														]);
													}else{
														echo Html::Label($model->getAttributeLabel('id_causa_basica'),'', ['class' => 'help-block']);
														echo Html::Label(TRIM($model->causaBasica->nombre), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label('Zona Máquina','', ['class' => '']);												
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label(TRIM($model->zonaMaquina->nombre), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12">
												<?php
													if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
														echo Html::Label($model->getAttributeLabel('observacion_no_conformidad'),'', ['class' => 'help-block']);
														echo Html::Label($model->observacion_no_conformidad, '', ['class' => 'help-block form-control','style' => 'height:60px !important;']);
													}else{
														echo $form->field($model, 'observacion_no_conformidad')->textarea([
															'rows' => '3', 
															'class' => 'form-control requeridoPnc',
															'titulo' => $model->getAttributeLabel('observacion_no_conformidad'),
															'tab' => $titulo_tab1,															
														]);
													}
												?>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_orden_trabajo_montaje'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label($model->id_orden_trabajo_montaje, '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label($model->getAttributeLabel('id_tarea_montaje'),'', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label($model->id_tarea_montaje, '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Garantía pactada','', ['class' => 'help-block']);?>
												<?= Html::Label(TRIM($garantia), '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Nombre variable control parte PNC','', ['class' => 'help-block']);?>
												<?= Html::Label(TRIM($nombre_variable_control_parte_pnc), '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label('Variable control activo mayor momento PNC','', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label(TRIM($variable_control_activo_mayor_momento_pnc), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label('Variable control montaje','', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label(TRIM($variable_control_montaje), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Duración parte según variable control','', ['class' => 'help-block']);?>
												<?= Html::Label($duracion_parte_segun_variable_control, '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Duración parte según weibull','', ['class' => 'help-block']);?>
												<?= Html::Label(TRIM($duracion_parte_segun_weibull), '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Duración esperada','', ['class' => 'help-block']);?>
												<?= Html::Label(TRIM($duracion_esperada), '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-12 col-xs-12"></div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Porcentaje duración','', ['class' => 'help-block']);?>
												<?= Html::Label(TRIM($porcentaje_duracion), '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?php
													echo Html::Label('Días duración','', ['class' => 'help-block']);
													if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
														echo Html::Label(null, '', ['class' => 'help-block form-control']);
													}else{
														echo Html::Label(TRIM($dias_duracion), '', ['class' => 'help-block form-control']);
													}
												?>
											</div>
											<div class="col-md-4 col-xs-12">
												<?= Html::Label('Costo tarea montaje','', ['class' => 'help-block']);?>
												<?= Html::Label(
												'<img src="'.Yii::$app->request->baseUrl.'/img/application/icono_cargo_ajax.gif" class="iconoCargando" alt="Loading..." />', 
												'', 
												['id' => 'costo_tarea_montaje', 'class' => 'help-block form-control']);
												?>
											</div>
											<div class="col-md-12 clearfix"><hr/></div>
											<div id = "divSoportePNC" tab="<?=$titulo_tab1?>" class="col-md-12 col-xs-12">
												<?= Html::Label('Soportes','', ['class' => 'help-block']);?>
												<?php
													if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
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

													$array_archivos = [];$array_imagenes = [];
													if($model->soportePncTareas){
														foreach($model->soportePncTareas AS $key => $data){
															$array_archivos[] = array(
																'caption' => str_replace($model->id_pnc_tarea.'_pnc_','',trim($data->nombre)),
																'width' => '120px',
																'showDelete' => $showRemove,
																'showRemove' => $showRemove,
																'showUpload' => $showUpload,
																'key' => $data->id_soporte_pnc_tarea,
																'url' => Url::to(['/suministros/eliminacionarchivospnc', 'tab' => $titulo_tab1]),
															);

															if(strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpg' && 
																strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpeg' &&
																strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'png' &&
																strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'tiff'
															){
																$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION));		
															}

															$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/pnc/'.trim($data->nombre);	
														}
													}

													echo FileInput::widget([
														'name' => 'soporte_pnc',
														'id' => 'soporte_pnc',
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
																'initialPreviewDownloadUrl' => 'uploads/pnc/'.$model->id_pnc_tarea.'_pnc_'.'{filename}',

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
															'uploadUrl' => Url::to(['/suministros/guardadoarchivospnc']),
															'browseClass' => 'btn btn-primary btn-block',
															'purifyHtml' => true,
															'uploadExtraData' => [
																'nombre_modulo' => 'pnc',
																'tab' => $titulo_tab1,
															],
														],
														'pluginEvents'=>[
														   "fileloaded" => "function(event, file, previewId, index, reader) {
																$('#Guardar').removeAttr('disabled');
															}",
														   "fileerror"=>"function(event, data, msg) {
																$('#Guardar').attr('disabled','disabled');
															}",
															'fileclear'=>'function(event) {
															}',
															'filebatchselected'=>'function(event) {
																// console.log("filebatchselected");
																validarExistenciaArchivo(this, "divSoportePNC");
															}',
															"fileuploaded" => "function(event, file, previewId, index, reader) {
															}",
														],
													]);	
												?>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
												<input type="hidden" id="archivos" name="archivos">
											</div>
											<div class="col-md-12 col-xs-12"><br/></div>
											<?php
												if(isset($permisos[2]) && !isset($model->id_pnc_tarea)){
													$fecha_creacion = ""; // date('Y-m-d');
													$usuario_creador = ""; // Yii::$app->user->identity->nombre;

													$fecha_actualizacion = "";
													$usuario_actualizacion = "";
												}else{
													$fecha_creacion = $model->fecha_creacion;
													$usuario_creador = TRIM($model->usuario->empleados[0]->nombre).' '.TRIM($model->usuario->empleados[0]->apellido);

													$fecha_actualizacion = $model->fecha_actualizacion;
													$usuario_actualizacion = TRIM($model->usuarioIdActualizacion->empleados[0]->nombre).' '.TRIM($model->usuarioIdActualizacion->empleados[0]->apellido);
												}
											?>
											<div class="col-md-6 col-xs-12">
												<?= Html::Label($model->getAttributeLabel('usuario_id'),'', ['class' => 'help-block']);?>
												<?= Html::Label($usuario_creador, '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-6 col-xs-12">
												<?= Html::Label($model->getAttributeLabel('fecha_creacion'),'', ['class' => 'help-block']);?>
												<?= Html::Label($fecha_creacion, '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-6 col-xs-12">
												<?= Html::Label($model->getAttributeLabel('usuario_id_actualizacion'),'', ['class' => 'help-block']);?>
												<?= Html::Label($usuario_actualizacion, '', ['class' => 'help-block form-control']);?>
											</div>
											<div class="col-md-6 col-xs-12">
												<?= Html::Label($model->getAttributeLabel('fecha_actualizacion'),'', ['class' => 'help-block']);?>
												<?= Html::Label($fecha_actualizacion, '', ['class' => 'help-block form-control']);?>
											</div>
										</div>
									</div>

									<?php if(isset($permisos[80])){?>
										<div class="tab-pane fade" role="tabpanel" id="envio_garantia" aria-labelledby="envio_garantia-tab">
											<div class="alert alert-warning" role="alert">
												<label>Si se desea ingresar datos de <?=$titulo_tab2?>, los campos que tienen asterisco son obligatorios</label>
											</div>
											<div class="col-md-12 col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="col-md-12 clearfix"></div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_garantia->getAttributeLabel('fecha_informe_garantia_proveedor'),'', ['class' => 'help-block']);
															echo Html::Label($model_garantia->fecha_informe_garantia_proveedor, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_garantia, 'fecha_informe_garantia_proveedor')->widget(DatePicker::classname(), [
																	'readonly' => false,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																		'titulo' => '',
																		'tab' => '',
																		'class' => 'requeridoPnc form-control',
																		'titulo' => $model->getAttributeLabel('fecha_informe_garantia_proveedor'),
																		'tab' => $titulo_tab2,
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd',
																	]
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_garantia->getAttributeLabel('fecha_orden_compra'),'', ['class' => 'help-block']);
															echo Html::Label($model_garantia->fecha_orden_compra, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_garantia, 'fecha_orden_compra')->widget(DatePicker::classname(), [
																	'readonly' => false,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_garantia->getAttributeLabel('fecha_orden_compra'),
																		'tab' => $titulo_tab2,
																		'class' => 'form-control'
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd',
																	]
																]);
															}
														}
													?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_garantia->getAttributeLabel('numero_orden_compra'),'', ['class' => 'help-block']);
															echo Html::Label(TRIM($model_garantia->numero_orden_compra), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_garantia, 'numero_orden_compra')->textInput([
																	'class' => 'form-control',
																	'titulo' => $model->getAttributeLabel('numero_orden_compra'),
																	'tab' => $titulo_tab2,
																]);
															}
														}
													?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Cantidad Comprada','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($cantidad_comprada), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-12 col-xs-12"></div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Fecha Entrada Almacen','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($fecha_entrada_almacen), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Número Entrada Almacen','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($numero_entrada_almacen), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Cantidad Entrada Almacen','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($cantidad_entrada_almacen), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_garantia->getAttributeLabel('cantidad_enviada_garantia'),'', ['class' => 'help-block']);
															echo Html::Label($model_garantia->cantidad_enviada_garantia, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_garantia, 'cantidad_enviada_garantia')->textInput([
																	'class' => 'requeridoPnc form-control',
																	'titulo' => $model_garantia->getAttributeLabel('cantidad_enviada_garantia'),
																	'tab' => $titulo_tab2,
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-12 col-xs-12"></div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Número Factura','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($numero_factura), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_garantia->getAttributeLabel('fecha_envio_pnc_proveedor'),'', ['class' => 'help-block']);
															echo Html::Label($model_garantia->fecha_envio_pnc_proveedor, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_garantia, 'fecha_envio_pnc_proveedor')->widget(DatePicker::classname(), [
																	'readonly' => false,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_garantia->getAttributeLabel('fecha_envio_pnc_proveedor'),
																		'tab' => $titulo_tab2,
																		'class' => 'requeridoPnc form-control'
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd',
																	]
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Costo Unitario','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($costo_unitario), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= Html::Label('Costo Total','', ['class' => 'help-block']);?>
													<?= Html::Label(TRIM($costo_total), '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-12 clearfix"><hr/></div>
												<div id = "divSoporteGarantia" tab="<?=$titulo_tab2?>" class="col-md-12 col-xs-12">
													<?= Html::Label('Soportes','', ['class' => 'help-block']);?>
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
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

														$array_archivos = [];$array_imagenes = [];
														if($model_garantia->soporteEnvioGarantiaPncs){
															foreach($model_garantia->soporteEnvioGarantiaPncs AS $key => $data){
																$array_archivos[] = array(
																	'caption' => str_replace($model->id_pnc_tarea.'_'.$model_garantia->id_envio_garantia_pnc.'_soporte_envio_garantia_','',trim($data->nombre)),
																	'width' => '120px',
																	'showDelete' => $showRemove,
																	'showRemove' => $showRemove,
																	'showUpload' => $showUpload,
																	'key' => $data->id_soporte_envio_garantia_pnc,
																	'url' => Url::to(['/suministros/eliminacionarchivospnc', 'tab' => $titulo_tab2]),
																);

																if(strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpg' && 
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpeg' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'png' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'tiff'
																){
																	$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION));		
																}

																$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/pnc/'.trim($data->nombre);	
															}
														}

														echo FileInput::widget([
															'name' => 'soporte_garantia',
															'id' => 'soporte_garantia',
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
																'initialPreviewDownloadUrl' => 'uploads/pnc/'.$model->id_pnc_tarea.'_'.$model_garantia->id_envio_garantia_pnc.'_soporte_envio_garantia_'.'{filename}',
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
																'uploadUrl' => Url::to(['/suministros/guardadoarchivospnc']),
																'browseClass' => 'btn btn-primary btn-block',
																'purifyHtml' => true,
																'uploadExtraData' => [
																	'nombre_modulo' => 'soporte_envio_garantia',
																	'tab' => $titulo_tab2,
																],
															],
															'pluginEvents'=>[
															   "fileloaded" => "function(event, file, previewId, index, reader) {
																	$('#Guardar').removeAttr('disabled');
																}",
															   "fileerror"=>"function(event, data, msg) {
																	$('#Guardar').attr('disabled','disabled');
																}",
																'fileclear'=>'function(event) {
																}',
																'filebatchselected'=>'function(event) {
																	// console.log("filebatchselected");
																	validarExistenciaArchivo(this, "divSoporteGarantia");
																}',
																"fileuploaded" => "function(event, file, previewId, index, reader) {
																}",
															],
														]);	
													?>
													<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
													<input type="hidden" id="archivos_garantia" name="archivos_garantia">
												</div>
												<div class="col-md-12 col-xs-12"><br/></div>
												<div class="col-md-12 col-xs-12">
													<?php
														echo Html::Label($model_garantia->getAttributeLabel('id_empleado_envia_garantia'),'', ['class' => 'help-block']);
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label(TRIM($model_garantia->empleadoEnviaGarantia->nombre).' '.TRIM($model_garantia->empleadoEnviaGarantia->apellido), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																$array_empleados_garantia[$model_garantia->id_empleado_envia_garantia] = TRIM($model_garantia->empleadoEnviaGarantia->nombre).' '.TRIM($model_garantia->empleadoEnviaGarantia->apellido);

																// Register the formatting script
																$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

																echo Select2::widget([
																	'name' => 'EnvioGarantiaPnc[id_empleado_envia_garantia]',
																	'id' => 'enviogarantiapnc-id_empleado_envia_garantia',
																	'data' => $array_empleados_garantia,
																	'value' => $model_garantia->id_empleado_envia_garantia,
																	'language' => 'es',
																	'options' => [
																		'placeholder' => 'Seleccione usuario ...',
																		'class' => 'requeridoPnc',
																		'data-id' => 'id_empleado_envia_garantia',
																		'titulo' => $model_garantia->getAttributeLabel('id_empleado_envia_garantia'),
																		'tab' => $titulo_tab2,
																	],
																	'pluginOptions' => [
																		'allowClear' => false,
																		'minimumInputLength' => 3,
																		'ajax' => [
																			'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
																			'dataType' => 'json',
																			'delay' => 350,
																			'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																			'processResults' => new JsExpression('function(data, params) {
																				$("#pnctarea-id_empleado_envia_garantia").focus();
																				return {
																					results: $.map(data, function (item) {
																						return {
																							id: item.id_empleado,
																							text: item.nombre,
																							nro_identificacion: item.nro_identificacion,
																							cargo: item.cargo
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
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<?php
													if(isset($permisos[2]) && !isset($model_garantia->id_pnc_tarea)){
														$fecha_creacion_garantia = ""; // date('Y-m-d');
														$usuario_creador_garantia = ""; // Yii::$app->user->identity->nombre;

														$fecha_actualizacion_garantia = "";
														$usuario_actualizacion_garantia = "";
													}else{
														$fecha_creacion_garantia = $model_garantia->fecha_creacion;
														$usuario_creador_garantia = TRIM($model_garantia->usuario->empleados[0]->nombre).' '.TRIM($model_garantia->usuario->empleados[0]->apellido);

														$fecha_actualizacion_garantia = $model_garantia->fecha_actualizacion;
														$usuario_actualizacion_garantia = TRIM($model_garantia->usuarioIdActualizacion->empleados[0]->nombre).' '.TRIM($model_garantia->usuarioIdActualizacion->empleados[0]->apellido);
													}
												?>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_garantia->getAttributeLabel('usuario_id'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_creador_garantia, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_garantia->getAttributeLabel('fecha_creacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_creacion_garantia, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_garantia->getAttributeLabel('usuario_id_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_actualizacion_garantia, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_garantia->getAttributeLabel('fecha_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_actualizacion_garantia, '', ['class' => 'help-block form-control']);?>
												</div>
											</div>
										</div>
									<?php }?>

									<?php if(isset($permisos[81])){?>
										<div class="tab-pane fade" role="tabpanel" id="proveedor" aria-labelledby="proveedor-tab">
											<div class="alert alert-warning" role="alert">
												<label>Si se desea ingresar datos de <?=$titulo_tab3?>, los campos que tienen asterisco son obligatorios</label>
											</div>
											<div class="col-md-12 col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="col-md-12 clearfix"></div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_proveedor->getAttributeLabel('fecha_respuesta_proveedor'),'', ['class' => 'help-block']);
															echo Html::Label($model_proveedor->fecha_respuesta_proveedor, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_proveedor, 'fecha_respuesta_proveedor')->widget(DatePicker::classname(), [
																	'readonly' => false,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_proveedor->getAttributeLabel('fecha_respuesta_proveedor'),
																		'tab' => $titulo_tab3,
																		'class' => 'requeridoPnc form-control',
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd',
																	]
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-4 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_proveedor->getAttributeLabel('respuesta_garantia_proveedor'),'', ['class' => 'help-block']);
															echo Html::Label(TRIM($model_proveedor->respuesta_garantia_proveedor), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_proveedor, 'respuesta_garantia_proveedor')->widget(Select2::classname(), [
																	'data' => Yii::$app->params['respuesta_garantia_proveedor'],
																	'language' => 'es',
																	'size' => Select2::SMALL,
																	'options' => [
																		'class' => 'requeridoPnc', 
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_proveedor->getAttributeLabel('respuesta_garantia_proveedor'),
																		'tab' => $titulo_tab3,
																	],
																	'pluginOptions' => [
																		'allowClear' => true,
																	],
																	'pluginEvents' => [
																		"select2:select" => "function() {
																		}",
																		"select2:unselect" => "function() {
																		}" 
																	]
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-5 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_proveedor->getAttributeLabel('id_tipo_garantia'),'', ['class' => 'help-block']);
															echo Html::Label(TRIM($model_proveedor->tipoGarantia->nombre), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_proveedor, 'id_tipo_garantia')->widget(Select2::classname(), [
																	'data' => $array_tipo_garantia,
																	'language' => 'es',
																	'size' => Select2::SMALL,
																	'options' => [
																		'class' => '', 
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_proveedor->getAttributeLabel('id_tipo_garantia'),
																		'tab' => $titulo_tab3,
																	],
																	'pluginOptions' => [
																		'allowClear' => true,
																	],
																	'pluginEvents' => [
																		"select2:select" => "function() {
																		}",
																		"select2:unselect" => "function() {
																		}" 
																	]
																]);
															}
														}
													?>
												</div>
												<div class="col-md-12 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_proveedor->getAttributeLabel('motivo_aceptacion_rechazo_garantia'),'', ['class' => 'help-block']);
															echo Html::Label($model_proveedor->motivo_aceptacion_rechazo_garantia, '', ['class' => 'help-block form-control','style' => 'height:60px !important;']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_proveedor, 'motivo_aceptacion_rechazo_garantia')->textarea([
																	'rows' => '3', 
																	'class' => 'form-control',
																	'titulo' => $model_proveedor->getAttributeLabel('motivo_aceptacion_rechazo_garantia'),
																	'tab' => $titulo_tab3,
																]);
															}
														}
													?>
												</div>
												<div class="col-md-12 clearfix"><hr/></div>
												<div id = "divSoporteProveedor" tab="<?=$titulo_tab3?>" class="col-md-12 col-xs-12">
													<?= Html::Label('Soportes','', ['class' => 'help-block']);?>
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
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

														$array_archivos = [];$array_imagenes = [];
														if($model_proveedor->soporteProveedorPncs){
															foreach($model_proveedor->soporteProveedorPncs AS $key => $data){
																$array_archivos[] = array(
																	'caption' => str_replace($model->id_pnc_tarea.'_'.$model_proveedor->id_proveedor_pnc.'_soporte_proveedor_','',trim($data->nombre)),
																	'width' => '120px',
																	'showDelete' => $showRemove,
																	'showRemove' => $showRemove,
																	'showUpload' => $showUpload,
																	'key' => $data->id_soporte_proveedor_pnc,
																	'url' => Url::to(['/suministros/eliminacionarchivospnc', 'tab' => $titulo_tab3]),
																);

																if(strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpg' && 
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpeg' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'png' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'tiff'
																){
																	$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION));		
																}

																$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/pnc/'.trim($data->nombre);	
															}
														}

														echo FileInput::widget([
															'name' => 'soporte_proveedor',
															'id' => 'soporte_proveedor',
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
																'initialPreviewDownloadUrl' => 'uploads/pnc/'.$model->id_pnc_tarea.'_'.$model_proveedor->id_proveedor_pnc.'_soporte_proveedor_'.'{filename}',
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
																'uploadUrl' => Url::to(['/suministros/guardadoarchivospnc']),
																'browseClass' => 'btn btn-primary btn-block',
																'purifyHtml' => true,
																'uploadExtraData' => [
																	'nombre_modulo' => 'soporte_proveedor',
																	'tab' => $titulo_tab3,
																],
															],
															'pluginEvents'=>[
															   "fileloaded" => "function(event, file, previewId, index, reader) {
																	$('#Guardar').removeAttr('disabled');
																}",
															   "fileerror"=>"function(event, data, msg) {
																	$('#Guardar').attr('disabled','disabled');
																}",
																'fileclear'=>'function(event) {
																}',
																'filebatchselected'=>'function(event) {
																	// console.log("filebatchselected");
																	validarExistenciaArchivo(this, "divSoporteProveedor");
																}',
																"fileuploaded" => "function(event, file, previewId, index, reader) {
																}",
															],
														]);	
													?>
													<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
													<input type="hidden" id="archivos_proveedor" name="archivos_proveedor">
												</div>
												<div class="col-md-12 col-xs-12"><br/></div>
												<div class="col-md-12 col-xs-12">
													<?php
														echo Html::Label($model_proveedor->getAttributeLabel('id_empleado_tramita_pnc_proveedor'),'', ['class' => 'help-block']);
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label(TRIM($model_proveedor->empleadoTramitaPncProveedor->nombre).' '.TRIM($model_proveedor->empleadoTramitaPncProveedor->apellido), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																$array_empleados_tramita_pnc[$model_proveedor->id_empleado_tramita_pnc_proveedor] = TRIM($model_proveedor->empleadoTramitaPncProveedor->nombre).' '.TRIM($model_proveedor->empleadoTramitaPncProveedor->apellido);

																// Register the formatting script
																$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

																echo Select2::widget([
																	'name' => 'ProveedorPnc[id_empleado_tramita_pnc_proveedor]',
																	'id' => 'proveedorpnc-id_empleado_tramita_pnc_proveedor',
																	'data' => $array_empleados_tramita_pnc,
																	'value' => $model_proveedor->id_empleado_tramita_pnc_proveedor,
																	'language' => 'es',
																	'options' => [
																		'placeholder' => 'Seleccione usuario ...',
																		'class' => 'requeridoPnc',
																		'data-id' => 'id_empleado_tramita_pnc_proveedor',
																		'titulo' => $model_proveedor->getAttributeLabel('id_empleado_tramita_pnc_proveedor'),
																		'tab' => $titulo_tab3,
																	],
																	'pluginOptions' => [
																		'allowClear' => false,
																		'minimumInputLength' => 3,
																		'ajax' => [
																			'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
																			'dataType' => 'json',
																			'delay' => 350,
																			'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																			'processResults' => new JsExpression('function(data, params) {
																				$("#pnctarea-id_empleado_tramita_pnc_proveedor").focus();
																				return {
																					results: $.map(data, function (item) {
																						return {
																							id: item.id_empleado,
																							text: item.nombre,
																							nro_identificacion: item.nro_identificacion,
																							cargo: item.cargo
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
															}
														}	
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<?php
													if(isset($permisos[2]) && !isset($model_proveedor->id_pnc_tarea)){
														$fecha_creacion_proveedor = ""; // date('Y-m-d');
														$usuario_creador_proveedor = ""; // Yii::$app->user->identity->nombre;

														$fecha_actualizacion_proveedor = "";
														$usuario_actualizacion_proveedor = "";
													}else{
														$fecha_creacion_proveedor = $model_proveedor->fecha_creacion;
														$usuario_creador_proveedor = TRIM($model_proveedor->usuario->empleados[0]->nombre).' '.TRIM($model_proveedor->usuario->empleados[0]->apellido);

														$fecha_actualizacion_proveedor = $model_proveedor->fecha_actualizacion;
														$usuario_actualizacion_proveedor = TRIM($model_proveedor->usuarioIdActualizacion->empleados[0]->nombre).' '.TRIM($model_proveedor->usuarioIdActualizacion->empleados[0]->apellido);
													}
												?>
												<div class="col-md-6 col-12">
													<?= Html::Label($model_proveedor->getAttributeLabel('usuario_id'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_creador_proveedor, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_proveedor->getAttributeLabel('fecha_creacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_creacion_proveedor, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_proveedor->getAttributeLabel('usuario_id_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_actualizacion_proveedor, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_proveedor->getAttributeLabel('fecha_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_actualizacion_proveedor, '', ['class' => 'help-block form-control']);?>
												</div>
											</div>
										</div>
									<?php }?>

									<?php if(isset($permisos[82])){?>
										<div class="tab-pane fade" role="tabpanel" id="cierre" aria-labelledby="cierre-tab">
											<div class="alert alert-warning" role="alert">
												<label>Si se desea ingresar datos de <?=$titulo_tab4?>, los campos que tienen asterisco son obligatorios</label>
											</div>
											<div class="col-md-12 col-xs-12"><br/></div>
											<div class="col-md-12 col-xs-12">
												<div class="col-md-12 clearfix"></div>
												<div class="col-md-3 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_cierre->getAttributeLabel('fecha_cierre_garantia'),'', ['class' => 'help-block']);
															echo Html::Label($model_cierre->fecha_cierre_garantia, '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_cierre, 'fecha_cierre_garantia')->widget(DatePicker::classname(), [
																	'readonly' => false,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_cierre->getAttributeLabel('fecha_cierre_garantia'),
																		'tab' => $titulo_tab4,
																		'class' => 'requeridoPnc form-control',
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd',
																	]
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-5 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_cierre->getAttributeLabel('id_disposicion_final_no_garantia'),'', ['class' => 'help-block']);
															echo Html::Label(Yii::$app->params['disposicion_final_no_garantia'][$model_cierre->id_disposicion_final_no_garantia], '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_cierre, 'id_disposicion_final_no_garantia')->widget(Select2::classname(), [
																	'data' => Yii::$app->params['disposicion_final_no_garantia'],
																	'language' => 'es',
																	'size' => Select2::SMALL,
																	'options' => [
																		'class' => 'requerido claseCreacion', 
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_cierre->getAttributeLabel('id_disposicion_final_no_garantia'),
																		'tab' => $titulo_tab4,
																	],
																	'pluginOptions' => [
																		'allowClear' => true,
																	],
																	'pluginEvents' => [
																		"select2:select" => "function() {
																		}",
																		"select2:unselect" => "function() {
																		}" 
																	]
																]);
															}
														}
													?>
												</div>
												<div class="col-md-4 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_cierre->getAttributeLabel('id_estado_evento'),'', ['class' => 'help-block']);
															echo Html::Label(Yii::$app->params['estado_evento'][$model_cierre->id_estado_evento], '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_cierre, 'id_estado_evento')->widget(Select2::classname(), [
																	'data' => Yii::$app->params['estado_evento'],
																	'language' => 'es',
																	'size' => Select2::SMALL,
																	'options' => [
																		'class' => '', 
																		'placeholder' => 'Seleccione ...',
																		'titulo' => $model_cierre->getAttributeLabel('id_estado_evento'),
																		'tab' => $titulo_tab4,
																	],
																	'pluginOptions' => [
																		'allowClear' => true,
																	],
																	'pluginEvents' => [
																		"select2:select" => "function() {
																		}",
																		"select2:unselect" => "function() {
																		}" 
																	]
																]);
															}
														}
													?>
												</div>
												<div class="col-md-12 col-xs-12">
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label($model_cierre->getAttributeLabel('motivo_cierre_garantia'),'', ['class' => 'help-block']);
															echo Html::Label($model_cierre->motivo_cierre_garantia, '', ['class' => 'help-block form-control','style' => 'height:60px !important;']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																echo $form->field($model_cierre, 'motivo_cierre_garantia')->textarea([
																	'rows' => '3', 
																	'class' => 'form-control requeridoPnc',
																	'titulo' => $model_cierre->getAttributeLabel('motivo_cierre_garantia'),
																	'tab' => $titulo_tab4,
																]);
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<div class="col-md-12 clearfix"><hr/></div>
												<div id = "divSoporteCierre" tab="<?=$titulo_tab4?>" class="col-md-12 col-xs-12">
													<?= Html::Label('Soportes','', ['class' => 'help-block']);?>
													<?php
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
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

														$array_archivos = [];$array_imagenes = [];
														if($model_cierre->soporteCierrePncs){
															foreach($model_cierre->soporteCierrePncs AS $key => $data){
																$array_archivos[] = array(
																	'caption' => str_replace($model->id_pnc_tarea.'_'.$model_cierre->id_cierre_pnc.'_soporte_cierre_','',trim($data->nombre)),
																	'width' => '120px',
																	'showDelete' => $showRemove,
																	'showRemove' => $showRemove,
																	'showUpload' => $showUpload,
																	'key' => $data->id_soporte_cierre_pnc,
																	'url' => Url::to(['/suministros/eliminacionarchivospnc', 'tab' => $titulo_tab4]),
																);

																if(strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpg' && 
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'jpeg' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'png' &&
																	strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION)) <> 'tiff'
																){
																	$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data->nombre, PATHINFO_EXTENSION));		
																}

																$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/pnc/'.trim($data->nombre);	
															}
														}

														echo FileInput::widget([
															'name' => 'soporte_cierre',
															'id' => 'soporte_cierre',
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
																'initialPreviewDownloadUrl' => 'uploads/pnc/'.$model->id_pnc_tarea.'_'.$model_cierre->id_cierre_pnc.'_soporte_cierre_'.'{filename}',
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
																'uploadUrl' => Url::to(['/suministros/guardadoarchivospnc']),
																'browseClass' => 'btn btn-primary btn-block',
																'purifyHtml' => true,
																'uploadExtraData' => [
																	'nombre_modulo' => 'soporte_cierre',
																	'tab' => $titulo_tab4,
																],
															],
															'pluginEvents'=>[
															   "fileloaded" => "function(event, file, previewId, index, reader) {
																	$('#Guardar').removeAttr('disabled');
																}",
															   "fileerror"=>"function(event, data, msg) {
																	$('#Guardar').attr('disabled','disabled');
																}",
																'fileclear'=>'function(event) {
																}',
																'filebatchselected'=>'function(event) {
																	// console.log("filebatchselected");
																	validarExistenciaArchivo(this, "divSoporteCierre");
																}',
																"fileuploaded" => "function(event, file, previewId, index, reader) {
																}",
															],
														]);	
													?>
													<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
													<input type="hidden" id="archivos_cierre" name="archivos_cierre">
												</div>
												<div class="col-md-12 col-xs-12"><br/></div>
												<div class="col-md-12 col-xs-12">
													<?php
														echo Html::Label($model_cierre->getAttributeLabel('id_empleado_cierra_garantia'),'', ['class' => 'help-block']);
														if(Yii::$app->controller->module->controller->action->id == 'view_pnc'){
															echo Html::Label(TRIM($model_cierre->empleadoCierraGarantia->nombre).' '.TRIM($model_cierre->empleadoCierraGarantia->apellido), '', ['class' => 'help-block form-control']);
														}else{
															if(isset($permisos[2]) || isset($permisos[3])){
																$array_empleados_cierra_garantia[$model_cierre->id_empleado_cierra_garantia] = TRIM($model_cierre->empleadoCierraGarantia->nombre).' '.TRIM($model_cierre->empleadoCierraGarantia->apellido);

																// Register the formatting script
																$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

																echo Select2::widget([
																	'name' => 'CierrePnc[id_empleado_cierra_garantia]',
																	'id' => 'cierrepnc-id_empleado_cierra_garantia',
																	'data' => $array_empleados_cierra_garantia,
																	'value' => $model_cierre->id_empleado_cierra_garantia,
																	'language' => 'es',
																	'options' => [
																		'placeholder' => 'Seleccione usuario ...',
																		'class' => 'requeridoPnc',
																		'data-id' => 'id_empleado_cierra_garantia',
																		'titulo' => $model_cierre->getAttributeLabel('id_empleado_cierra_garantia'),
																		'tab' => $titulo_tab4,
																	],
																	'pluginOptions' => [
																		'allowClear' => false,
																		'minimumInputLength' => 3,
																		'ajax' => [
																			'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
																			'dataType' => 'json',
																			'delay' => 350,
																			'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																			'processResults' => new JsExpression('function(data, params) {
																				$("#pnctarea-id_empleado_cierra_garantia").focus();
																				return {
																					results: $.map(data, function (item) {
																						return {
																							id: item.id_empleado,
																							text: item.nombre,
																							nro_identificacion: item.nro_identificacion,
																							cargo: item.cargo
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
															}
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
												<?php
													if(isset($permisos[2]) && !isset($model_cierre->id_pnc_tarea)){
														$fecha_creacion_cierre = ""; // date('Y-m-d');
														$usuario_creador_cierre = ""; // Yii::$app->user->identity->nombre;

														$fecha_actualizacion_cierre = "";
														$usuario_actualizacion_cierre = "";
													}else{
														$fecha_creacion_cierre = $model_cierre->fecha_creacion;
														$usuario_creador_cierre = TRIM($model_cierre->usuario->empleados[0]->nombre).' '.TRIM($model_cierre->usuario->empleados[0]->apellido);

														$fecha_actualizacion_cierre = $model_cierre->fecha_actualizacion;
														$usuario_actualizacion_cierre = TRIM($model_cierre->usuarioIdActualizacion->empleados[0]->nombre).' '.TRIM($model_cierre->usuarioIdActualizacion->empleados[0]->apellido);
													}
												?>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_cierre->getAttributeLabel('usuario_id'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_creador_cierre, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_cierre->getAttributeLabel('fecha_creacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_creacion_cierre, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_cierre->getAttributeLabel('usuario_id_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($usuario_actualizacion_cierre, '', ['class' => 'help-block form-control']);?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?= Html::Label($model_cierre->getAttributeLabel('fecha_actualizacion'),'', ['class' => 'help-block']);?>
													<?= Html::Label($fecha_actualizacion_cierre, '', ['class' => 'help-block form-control']);?>
												</div>
											</div>
										</div>
									<?php }?>
								</div>
							</div>
							<div class="row col-xs-12 clearfix"><hr/></div>
							<?php 
								if(Yii::$app->controller->module->controller->action->id !== 'view_pnc'){
									?>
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
	var titulo = '<label>Documento Pnc</label>';
	var array_extensiones = <?php echo json_encode($array_extensiones, JSON_FORCE_OBJECT)?>;
	var array_extensiones_desc = <?php echo json_encode($array_extensiones_desc, JSON_FORCE_OBJECT)?>;
	var array_proveedor = <?php echo json_encode($array_proveedor, JSON_FORCE_OBJECT)?>;
    $(document).ready(function(){
		CargaInformacionCostosOt();

		$("#Guardar").click(function() {
			var $btn = $(this).button('loading');
			$("#loading").removeClass("hide");

			setTimeout(function(){
				var data = [];
				validacion = validarCamposObligatoriosPNC();
				if(validacion){
					data['success'] = 0;
					data['msg'] = validacion;
					$('#loading').addClass('hide');
					$btn.button('reset');
					lanzaRespuesta(titulo, data);
					return false;
				}

				//Se valida que se suban los documentos que se han agregado a los campos archivos
				var msg = validarFileInput();
				if(msg !=''){
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = msg+'';
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
				}

				// Capturar evidencias PNC
				var array_archivos = '';
				$("div#divSoportePNC div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
					var id = $(this).context.attributes.id.value;
					var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
					// console.log('id ',id, 'nombre ',nombre);
					// Capturar los archivos que se agregaron en la edición que se esta realizando
					$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
						// console.log('this 2', this);
						array_archivos+= nombre+'=>>)';
					});
				});
				// console.log('array_archivos ',array_archivos);
				$("#archivos").val(array_archivos);

				// Capturar evidencias ENVIO GARANTIA PNC
				var array_archivos = '';
				$("div#divSoporteGarantia div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
					var id = $(this).context.attributes.id.value;
					var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
					// console.log('id ',id, 'nombre ',nombre);
					// Capturar los archivos que se agregaron en la edición que se esta realizando
					$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
						// console.log('this 2', this);
						array_archivos+= nombre+'=>>)';
					});
				});
				// console.log('array_archivos ',array_archivos);
				$("#archivos_garantia").val(array_archivos);

				// Capturar evidencias PROVEEDOR PNC
				var array_archivos = '';
				$("div#divSoporteProveedor div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
					var id = $(this).context.attributes.id.value;
					var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
					// console.log('id ',id, 'nombre ',nombre);
					// Capturar los archivos que se agregaron en la edición que se esta realizando
					$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
						// console.log('this 2', this);
						array_archivos+= nombre+'=>>)';
					});
				});
				// console.log('array_archivos ',array_archivos);
				$("#archivos_proveedor").val(array_archivos);

				// Capturar evidencias CIERRE PNC
				var array_archivos = '';
				$("div#divSoporteCierre div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
					var id = $(this).context.attributes.id.value;
					var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
					// console.log('id ',id, 'nombre ',nombre);
					// Capturar los archivos que se agregaron en la edición que se esta realizando
					$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
						// console.log('this 2', this);
						array_archivos+= nombre+'=>>)';
					});
				});
				// console.log('array_archivos ',array_archivos);
				$("#archivos_cierre").val(array_archivos);

				$('#documentopnc').submit();
			}, 1);
		});
    });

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
			lanzaRespuesta(titulo, data);
			setTimeout(function(){
				$('#'+obj.id).fileinput('clear');
			}, 1);
		}

		if(msg){
			return msg;
		}
	}

	function cargarExtensiones(id_parte){
		$('#pnctarea-id_parte_marca').find('option').remove().end()
		$('#descripcion_extension').html('');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusqueda_extensiones_parte'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_parte':id_parte},
			success: function (resp) {
				// console.log(resp)
				array_extensiones = [];array_extensiones_desc = [];
				$.each(resp, function( index, value ) {
					var newOption = new Option(value.referencia_alterna+' - '+value.descripcion_extension, value.id_parte_marca, false, false);
					$('#pnctarea-id_parte_marca').append(newOption).trigger('change');

					array_extensiones[value.id_parte_marca] = value.referencia_alterna;
					array_extensiones_desc[value.id_parte_marca] = value.descripcion_extension;
				});
				$('#pnctarea-id_parte_marca').val(null).trigger('change');
			}
		});
	}

	function CargaInformacionCostosOt(){
		// Informacion costos ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Finformacioncostosotpnc'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {
				'id_orden_trabajo':'<?=$model->id_orden_trabajo_montaje?>',
				'id_tarea':'<?=$model->id_tarea_montaje?>',
			},
			success: function (data) {
				var data = JSON.parse(data);
				// console.log('costos ',data);
				var valor_total = 0;
				$.each(data, function(index, value) {
					// console.log(value)
					valor_total+=parseFloat(value.valor_total);
				});

				$('#costo_tarea_montaje').html(formato_cadena_numero(Math.round(valor_total)));
			}
		});
	}

	function validarCamposObligatoriosPNC(){
		var msg = '';
		var validacion = 'S';
		var datos_completos = 'S';
		$("div#creacion .requeridoPnc").each(function(){
			// console.log('pnc tarea ', this, $(this).val());
			if(!$(this).val()){
				// console.log('pnc tarea ', this, $(this).val());
				// console.log('pnc tarea ', this, $(this));
				msg+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña <u><em>'+$(this).context.attributes.tab.value+'</em></u></label></li>';
				datos_completos = 'N';
				validacion = 'N';
			}
		});

		var datos_completos = 'S';var campos_por_diligenciar = '';var campos_digitados = 'N';
		$("div#envio_garantia .requeridoPnc").each(function(){
			// console.log('pnc tarea ', this, $(this).val());
			if(!$(this).val()){
				// console.log('pnc tarea ', this, $(this).val());
				// console.log('pnc tarea ', this, $(this));
				campos_por_diligenciar+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña <u><em>'+$(this).context.attributes.tab.value+'</em></u></label></li>';
				datos_completos = 'N';
			}

			if($(this).val()){
				campos_digitados = 'S';
			}
		});
		if(datos_completos == 'N' && campos_digitados == 'S'){
			msg+= campos_por_diligenciar;
			validacion = 'N';
		}

		var datos_completos = 'S';var campos_por_diligenciar = '';var campos_digitados = 'N';
		$("div#proveedor .requeridoPnc").each(function(){
			// console.log('pnc tarea ', this, $(this).val());
			if(!$(this).val()){
				// console.log('pnc tarea ', this, $(this).val());
				// console.log('pnc tarea ', this, $(this));
				campos_por_diligenciar+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña <u><em>'+$(this).context.attributes.tab.value+'</em></u></label></li>';
				datos_completos = 'N';
			}

			if($(this).val()){
				campos_digitados = 'S';
			}
		});
		if(datos_completos == 'N' && campos_digitados == 'S'){
			msg+= campos_por_diligenciar;
			validacion = 'N';
		}

		var datos_completos = 'S';var campos_por_diligenciar = '';var campos_digitados = 'N';
		$("div#cierre .requeridoPnc").each(function(){
			// console.log('pnc tarea ', this, $(this).val());
			if(!$(this).val()){
				// console.log('pnc tarea ', this, $(this).val());
				// console.log('pnc tarea ', this, $(this));
				campos_por_diligenciar+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña <u><em>'+$(this).context.attributes.tab.value+'</em></u></label></li>';
				datos_completos = 'N';
			}

			if($(this).val()){
				campos_digitados = 'S';
			}
		});
		if(datos_completos == 'N' && campos_digitados == 'S'){
			msg+= campos_por_diligenciar;
			validacion = 'N';
		}

		if(validacion == 'N'){
			msg = '<label>Falta campos por llenar que son obligatorios</label><br/><div class="alert alert-danger" role="alert"><label><small>'+msg+'</small></label></div>';
		}

		if(msg){
			return msg;
		}
	}
</script>