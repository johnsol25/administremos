<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\widgets\MaskedInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
// use yii\helpers\Url;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista CreacionTarea-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;

$proceso = 'planeacion';

if(!isset($permisos[3])){
    exit("Acción no permitida");
}

// echo $ancho_tablas_internas;

// echo "<pre>";print_r($datos);
// echo "<pre>";print_r($array_tarea);
// echo "<pre>";print_r(Yii::$app->params['etapas_sistema']);die;
// $datos = base64_decode($datos);
// die('--');
$ancho_tablas_internas = '500px';
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    label{
        height: auto !important;
    }
	
	hr.separador {
	  border: 1px solid #CE0C22;
	  border-radius: 5px;
	}

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #000 !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}

	#listatareasplaneacionmasivo thead, #listatareasplaneacionmasivo thead table {
		color: #039;
		background: #FAFAFA;
	}
	
	#listatareasplaneacionmasivo span.asterisco_oblig {
		position: relative !important;
		float: right !important;
		right: -4px !important;
		top: 7px !important;
	}

	.InformacionOrden span.asterisco_oblig {
		float: right !important;
		right: 0px !important;
		top: 33px !important;
	}

	#listatareasplaneacionmasivo span.select2.select2-container.select2-container--krajee.input-sm,
	#listatareasplaneacionmasivo span.select2.select2-container.select2-container--krajee.input-sm.select2-container--focus {
		width: 90% !important;
	}

	#listatareasplaneacionmasivo thead input {
		width: 87% !important;
	}

	#listatareasplaneacionmasivo thead textarea {
		width: 95% !important;
	}


	#listatareasplaneacionmasivo span.icono-search {
		color: #555;
		position: relative !important;
		float: right !important;
		right: -4px !important;
		top: 7px !important;
	}

	.InformacionOrden span.icono-search {
		color: #555;
		float: right !important;
		right: 0px !important;
		top: 33px !important;
	}
</style>
<div class = "container" id="container_panel">
    <div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Edición masiva tareas</label></h4></div>
                <div class="panel-body">
					<?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Volver a Orden de trabajo', base64_decode($url), ['id' => 'ver_ot', 'class' => 'btn btn-default'
						,'data' => [
							'method' => 'post',
							'params' => [
								'model' => $model,
							],
						],
					]) ?>

					<div class="rows text-right">
						<button id="Agregar" name="Agregar" value="agregar información" class="btn btn-xs btn-success" onclick = 'asociarDatos()'>
							<span class="glyphicon glyphicon-download-alt"></span>  Agregar Información
						</button>
					</div>

					<div class="rows clearfix"><br/></div>

					<div class="col-md-12 text-center"><h4><label>Lista tareas orden de trabajo # <?=$id_orden_trabajo?></label></h4></div>

					<div class="row">
						<small>
							<div class = "col-md-2 text-left">
								<label><span class="glyphicon glyphicon-search icono-search"></span> Buscar información</label>
							</div>
							<div class = "col-md-2 text-left">
								<label><span class="glyphicon glyphicon-download-alt icono-search"></span> Agregar información</label>
							</div>
							<div class = "col-md-6 text-left">
								<label><span class="glyphicon glyphicon-asterisk text-danger"></span> Campo obligatorio</label>
							</div>
							<div class = "col-md-2 text-right">
								<label class="label label-default">
									Total tareas filtradas <em id = "tareas_filtradas"><?=count($tiempos_tarea ?? [])?></em>
								</label>
							</div>
						</small>
					</div>

					<div class="col-md-12 table-responsive">
						<table id = "listatareasplaneacionmasivo" class="table table-bordered table-striped">
							<thead>
								<tr>
									<td rowspan= "3" width = "10px" class = "text-center"><input type = 'checkbox' id = "CheckboxAllTarea" style = ''></td>
									<td rowspan= "3" class = "text-center"><label>Errores y advertencias</label></td>
									<td class = "text-center"><label style ="width: 120px !important">activo</label></td>	
									<td class = "text-center"><label style ="width: 120px !important">variable control activo</label></td>
									<td class = "text-center"><label style ="width: 100px !important">valor variable activo</label></td>
									<td class = "text-center"><label style ="width: 320px !important">Tarea</label></td>
									<td class = "text-center"><label style ="width: 120px !important">Estado</label></td>
									<td class = "text-center"><label style ="width: 180px !important">Fecha inicio</label></td>
									<!--
									<td class = "text-center"><label style ="width: 180px !important">Fecha fin</label></td>
									-->
									<td class = "text-center"><label style ="width: 120px !important">variable control tarea</label></td>
									<td class = "text-center"><label style ="width: 100px !important">Valor actual variable tarea</label></td>
									<td class = "text-center"><label>Tiempo caracterización</label></td>
									<td class = "text-center"><label>Tiempo desplazamiento</label></td>
									<td class = "text-center"><label style ="width: 220px !important">Síntoma</label></td>
									<td class = "text-center"><label style ="width: 270px !important">Zona Máquina</label></td>
									<td class = "text-center"><label style ="width: 270px !important">Prioridad</label></td>
									<td class = "text-center"><label style ="width: 270px !important">Causa básica</label></td>
									<td class = "text-center"><label style ="width: 270px !important">Causa inmediata</label></td>
									<td class = "text-center"><label style ="width: 320px !important">Observación</label></td>
									<td style = "min-width: <?=$ancho_tablas_internas?>" class = "text-center"><label>Empleados</label></td>
									<td style = "min-width: <?=$ancho_tablas_internas?>" class = "text-center"><label>Partes</label></td>
									<td style = "min-width: <?=$ancho_tablas_internas?>" class = "text-center"><label>Herramientas</label></td>
								</tr>
								<tr>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_activo', '', [
											"id" => "filter_activo",
											"data-id" => "filter_activo",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_varcrtlactivo', '', [
											"id" => "filter_varcrtlactivo",
											"data-id" => "filter_varcrtlactivo",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_valvarcrtl', '', [
											"id" => "filter_valvarcrtl",
											"data-id" => "filter_valvarcrtl",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"onkeyup" => "formato_numero(this);",
											"onchange" => "formato_numero(this);",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_tarea', '', [
											"id" => "filter_tarea",
											"data-id" => "filter_tarea",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_estado', '', [
											"id" => "filter_estado",
											"data-id" => "filter_estado",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_fecha_inicio_ot', '', [
											"id" => "filter_fecha_inicio_ot",
											"data-id" => "filter_fecha_inicio_ot",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<!--
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?php
											// echo Html::textInput('filter_fecha_final_ot', '', [
												// "id" => "filter_fecha_final_ot",
												// "data-id" => "filter_fecha_final_ot",
												// 'data-tipo' => '',
												// "style" => "font-size: 0.7em !important",
												// "class" => "buscar form-control text-center",
												// "placeholder" => "Buscar"
											// ]);
										?>
									</td>
									-->
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_varcrtltarea', '', [
											"id" => "filter_varcrtltarea",
											"data-id" => "filter_varcrtltarea",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_valor_var_actual', '', [
											"id" => "filter_valor_var_actual",
											"data-id" => "filter_valor_var_actual",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=MaskedInput::widget([
											'id' => 'filter_tiempo_caract',
											'name' => 'filter_tiempo_caract',
											'mask' => '99:99',
											'options' => [
												'data-id' => 'filter_tiempo_caract',
												'data-tipo' => '',
												'class' => 'buscar form-control text-center',
												"style" => "font-size: 0.7em !important",
											],
											'clientOptions' => [
												'placeholder' => 'hh:mm',
												'clearMaskOnLostFocus' => false
											],
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=MaskedInput::widget([
											'id' => 'filter_tiempo_despl',
											'name' => 'filter_tiempo_despl',
											'mask' => '99:99',
											'options' => [
												'data-id' => 'filter_tiempo_despl',
												'data-tipo' => '',
												'class' => 'buscar form-control text-center',
												"style" => "font-size: 0.7em !important",
											],
											'clientOptions' => [
												'placeholder' => 'hh:mm',
												'clearMaskOnLostFocus' => false
											],
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_sintoma', '', [
											"id" => "filter_sintoma",
											"data-id" => "filter_sintoma",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?php
											$array_zonas_maquina = [];
											foreach($array_tarea AS $id_tarea => $data){
												foreach($data['array_zona_maquina'] AS $idzona => $zonas){
													$array_zonas_maquina[$idzona] = $zonas;
												}
											}

											echo Select2::widget([
												'id' => 'filter_zona_maquina',
												'name' => 'filter_zona_maquina',
												'data' => $array_zonas_maquina,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'filter_zona_maquina',
													'data-tipo' => '',
													'data-title' => 'Zona máquina',
													'class' => 'buscarinselect',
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
									</td>									
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_prioridad', '', [
											"id" => "filter_prioridad",
											"data-id" => "filter_prioridad",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?=Html::textInput('filter_caus_basi', '', [
											"id" => "filter_caus_basi",
											"data-id" => "filter_caus_basi",
											'data-tipo' => '',
											"style" => "font-size: 0.7em !important",
											"class" => "buscar form-control text-center",
											"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?php
											$array_causas_inmediatas = [];
											foreach($array_tarea AS $id_tarea => $data){
												foreach($data['array_causa_inmediata'] AS $idcausa => $causas){
													$array_causas_inmediatas[$idcausa] = $causas;
												}
											}

											echo Select2::widget([
												'id' => 'filter_id_causa_inmediata',
												'name' => 'filter_id_causa_inmediata',
												'data' => $array_causas_inmediatas,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'filter_id_causa_inmediata',
													'data-tipo' => '',
													'data-title' => 'Causa inmediata',
													'class' => 'buscarinselect'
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
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?= Html::textArea('filter_observacion', '',[
												'id'=>'filter_observacion', 
												'data-id' => 'filter_observacion', 
												'rows' => 1,
												"style" => "font-size: 0.7em !important",
												'class' => 'buscar form-control',
												"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?= Html::textArea('filter_empleado', '',[
												'id'=>'filter_empleado', 
												'data-id' => 'filter_empleado', 
												'rows' => 1,
												"style" => "font-size: 0.7em !important",
												'class' => 'buscarintable form-control',
												"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?= Html::textArea('filter_parte', '',[
												'id'=>'filter_parte', 
												'data-id' => 'filter_parte', 
												'rows' => 1,
												"style" => "font-size: 0.7em !important",
												'class' => 'buscarintable form-control',
												"placeholder" => "Buscar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-search icono-search"></span>
										<?= Html::textArea('filter_herramienta', '',[
												'id'=>'filter_herramienta', 
												'data-id' => 'filter_herramienta', 
												'rows' => 1,
												"style" => "font-size: 0.7em !important",
												'class' => 'buscarintable form-control',
												"placeholder" => "Buscar"
										]);
										?>
									</td>
								</tr>
								<tr>
									<td></td>
									<td></td>
									<td></td>
									<td></td>
									<td></td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?=DateTimePicker::widget([
											'id' => 'fecha_inicio_ot',
											'name' => 'fecha_inicio_ot',
											'value' => $datos['fecha_inicio'],
											// 'removeButton' => false,
											'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'options' => ['data-id' => 'datamasivo', "style" => "font-size: 0.7em !important", 'placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
											'pluginOptions' => [
												'autoclose' => true,
												'format' => 'yyyy-mm-dd hh:ii',
												'autoWidget' => true,
												'todayHighlight' => true,
											],
											'pluginEvents' => [
											   "show" => "function(e) {
												}"
											]
										]);
										?>
									</td>
									<!--
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											// echo DateTimePicker::widget([
												// 'id' => 'fecha_final_ot',
												// 'name' => 'fecha_final_ot',
												// 'value' => $datos['fecha_fin'],
												// // 'removeButton' => false,
												// 'pickerButton' => false,
												// // 'pickerButton' => ['icon' => 'time'],
												// 'options' => ['data-id' => 'datamasivo', "style" => "font-size: 0.7em !important", 'placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
												// 'pluginOptions' => [
													// 'autoclose' => true,
													// 'format' => 'yyyy-mm-dd hh:ii',
													// 'autoWidget' => true,
													// 'todayHighlight' => true,
												// ],
												// 'pluginEvents' => [
												   // "show" => "function(e) {
													// }"
												// ]
											// ]);
										?>
									</td>
									-->
									<td></td>
									<td class = "text-center">
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											echo MaskedInput::widget([
												'name' => 'valor_var_actual',
												'id' => 'valor_var_actual',
												'options' => ['data-id' => 'datamasivo', "style" => "font-size: 0.7em !important", 'class' => 'form-control', 'placeholder' => 'Asignar'],
												'clientOptions' => [
													'placeholder' => '',
													'alias' =>  'decimal',
													'groupSeparator' => ',',
													'autoGroup' => true,
												],
											]);
										?>
									</td>
									<td></td>
									<td></td>
									<td></td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											echo Select2::widget([
												'id' => 'id_zona_maquina',
												'name' => 'id_zona_maquina',
												'data' => $array_zonas_maquina,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'id_zona_maquina',
													'data-tipo' => '',
													'data-title' => 'Zona máquina',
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
									</td>
									<td></td>
									<td></td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											echo Select2::widget([
												'id' => 'id_causa_inmediata',
												'name' => 'id_causa_inmediata',
												'data' => $array_causas_inmediatas,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'id_causa_inmediata',
													'data-tipo' => '',
													'data-title' => 'Causa inmediata',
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
									</td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?= Html::textArea('observacion', $data['observacion'],[
											'id'=>'observacion', 
											'data-id' => 'datamasivo', 
											'rows' => 1,
											"style" => "font-size: 0.7em !important",
											'class' => 'form-control',
											"placeholder" => "asignar"
										]);
										?>
									</td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											$array_empleados = [];
											foreach($array_tarea AS $id_tarea => $data){
												foreach($data['lista_empleados'] AS $idempleado => $empleados){
													$array_empleados[$idempleado] = $empleados;
												}
											}

											echo Select2::widget([
												'id' => 'lista_empleados',
												'name' => 'lista_empleados',
												'data' => $array_empleados,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'datamasivo',
													'data-tipo' => '',
													'data-title' => 'Lista empleados',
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
									</td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											$array_partes = [];
											foreach($array_tarea AS $id_tarea => $data){
												foreach($data['lista_partes'] AS $idempleado => $empleados){
													$array_partes[$idempleado] = $empleados;
												}
											}

											echo Select2::widget([
												'id' => 'lista_partes',
												'name' => 'lista_partes',
												'data' => $array_partes,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'datamasivo',
													'data-tipo' => '',
													'data-title' => 'Lista partes',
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
									</td>
									<td>
										<span class="glyphicon glyphicon-download-alt icono-search"></span>
										<?php
											$array_partes = [];
											foreach($array_tarea AS $id_tarea => $data){
												foreach($data['lista_herramientas'] AS $idempleado => $empleados){
													$array_partes[$idempleado] = $empleados;
												}
											}

											echo Select2::widget([
												'id' => 'lista_herramientas',
												'name' => 'lista_herramientas',
												'data' => $array_partes,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'data-id' => 'datamasivo',
													'data-tipo' => '',
													'data-title' => 'Lista partes',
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
									</td>
								</tr>
							</thead>
							<tbody>
								<?php
									$array_var_ctrl = [];
									$tiempos_tarea = [];
									if($array_tarea){
										foreach($array_tarea AS $id_tarea => $data){
											// valor variable ejecución vs valor variable última ejecución.
											$msg_variable_control = ''; 
											if($data['ultima_ejecucion']['valor_variable'] && $data['ultima_ejecucion']['valor_variable'] > $data['valor_var_actual']){
												$msg_variable_control = '<h6><span class="label label-danger">variable control última ejecución es mayor a ejecución actual</span></h6>';
											}

											// fecha ejecución vs fecha última ejecución.
											$msg_fecha_variable = ''; 
											$datetime1 = date_create($data['fecha_final']);
											$datetime2 = date_create($data['ultima_ejecucion']['fecha_fin']);
											$interval = date_diff($datetime2, $datetime1);
											$dif_dias = $interval->format('%R%a');
											if($data['ultima_ejecucion']['fecha_fin'] && $dif_dias < 0){
												$msg_fecha_variable = '<h6><span class="label label-danger">fecha última ejecución es mayor a ejecución actual</span></h6>';
											}

											// ejecucion duración.
											$msg_ejecucion = ''; 
											$duracion = $data['valor_var_actual'] - $data['ultima_ejecucion']['valor_variable'];
											if($data['ultima_ejecucion']['valor_variable'] && $duracion < $data['frecuencia']){
												$msg_ejecucion = '<h6><span class="label label-warning" style = "color: black;">Esta cerrando la tarea con <em>'.$duracion.' '.$data['variable_control'].'</em>. La frecuencia es de <em>'.$data['frecuencia'].'</em>.</span></h6>';
											}

											// No mostrar valor variable de control, si no existe le permiso
											if(!isset($permisos[68])) {
												$data['valor_var_actual'] = 0;
											}

											$array_var_ctrl[$data['id_variable_control']] = [
												'variable_control' => $data['variable_control'],
												'valor_var_actual' => $data['valor_var_actual'],
											];
											?>
												<tr id = "trbody<?=$id_tarea?>">
													<td class = "text-center">
														<input type = 'checkbox' id = 'CheckboxTarea-<?=$id_tarea?>' class = 'CheckboxTarea' style = ''>
														<span id="icoTarea_<?=$id_tarea?>" class="descartar glyphicon glyphicon-remove text-warning" data-html="true" data-title="DESCARTAR TAREA. <label>SE ENVIA A LISTA DE TAREAS</label></div>" data-toggle="tooltip" data-placement="right"></span>
													</td>
													<td class = "text-left"><?=$msg_variable_control.$msg_fecha_variable.$msg_ejecucion?></td>
													<td id = "filter_activo" class = "text-center"><label><?=$data['activo']?></label></td>
													<td id = "filter_varcrtlactivo" class = "text-center"><label><?=$data['variable_activo']?></label></td>
													<td id = "filter_valvarcrtl" class = "text-center"><label><?=number_format($data['valor_variable_control'])?></label></td>
													<td id = "filter_tarea" class = "text-left"><label><?=$data['nombre_tarea']?></label></td>
													<td id = "filter_estado" class = "text-center"><label><?=$data['estado_tarea']?></label></td>
													<td id = "filter_fecha_inicio_ot" class = "text-center">
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<?=DateTimePicker::widget([
																'id' => 'fecha_inicio_'.$id_tarea,
																'name' => 'fecha_inicio_'.$id_tarea,
																'value' => $data['fecha_inicio'],
																// 'removeButton' => false,
																'pickerButton' => false,
																// 'pickerButton' => ['icon' => 'time'],
																'options' => ['class' => 'requerido', 'data-tipo' => 'data', 'data-title' => 'fecha inicio', 'placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
																'pluginOptions' => [
																	'autoclose' => true,
																	'format' => 'yyyy-mm-dd hh:ii',
																	'autoWidget' => true,
																	'todayHighlight' => true,
																],
																'pluginEvents' => [
																   "show" => "function(e) {
																	}"
																]
															]);
														?>
														<label class = "hide"><?=$data['fecha_inicio']?></label>
													</td>
													<!--
													<td id = "filter_fecha_final_ot" class = "text-center">
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<?php
															// echo DateTimePicker::widget([
																// 'id' => 'fecha_final_'.$id_tarea,
																// 'name' => 'fecha_final_'.$id_tarea,
																// 'value' => $data['fecha_final'],
																// // 'removeButton' => false,
																// 'pickerButton' => false,
																// // 'pickerButton' => ['icon' => 'time'],
																// 'options' => ['class' => 'requerido', 'data-tipo' => 'data', 'data-title' => 'fecha fin', 'placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
																// 'pluginOptions' => [
																	// 'autoclose' => true,
																	// 'format' => 'yyyy-mm-dd hh:ii',
																	// 'autoWidget' => true,
																	// 'todayHighlight' => true,
																// ],
																// 'pluginEvents' => [
																   // "show" => "function(e) {
																	// }"
																// ]
															// ]);
														?>
														<label class = "hide"><?=$data['fecha_final']?></label>
													</td>
													-->
													<td id = "filter_varcrtltarea" class = "text-center"><label><?=$data['variable_control']?></label></td>
													<td id = "filter_valor_var_actual" class = "text-center">
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<?php
															echo MaskedInput::widget([
																'name' => 'valor_var_actual_'.$id_tarea,
																'id' => 'valor_var_actual_'.$id_tarea,
																'options' => [
																	'data-id' => 'valor_var_actual_'.$id_tarea,
																	'data-tipo' => 'data',
																	'data-title' => 'valor variable control',
																	'class' => 'text-center form-control requerido',
																	'style' => 'position: relative; top: -11px; right: 3px; width: 90%;'
																],
																'clientOptions' => [
																	'placeholder' => '',
																	'alias' =>  'decimal',
																	'groupSeparator' => ',',
																	'autoGroup' => true,
																],
															]);
															$array_ultimaejecucion_variables_control_tareas[$id_tarea] = $data['ultima_ejecucion'];
															$array_valor_variables_control_tareas[$id_tarea] = $data['valor_var_actual'];
														?>
														<label class = "hide"><?=$data['valor_var_actual']?></label>
													</td>
													<td id = "filter_tiempo_caract" class = "text-center"><label><?=$data['tiempo_caracterizacion'];?></label>
														<?php $tiempos_tarea[] = $data['tiempo_caracterizacion'];?>
													</td>
													<td id = "filter_tiempo_despl" class = "text-center"><label><?=$data['tiempo_desplazamiento']?></label></td>
													<td id = "filter_sintoma" class = "text-left"><label><?=$data['sintoma']?></label></td>
													<td id = "filter_zona_maquina" class = "text-left">
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<?php
															echo Select2::widget([
																'id' => 'zona_maquina_'.$id_tarea,
																'name' => 'zona_maquina_'.$id_tarea,
																'data' => $data['array_zona_maquina'],
																'value' => $data['zona_maquina'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => 'zona_maquina_'.$id_tarea,
																	'data-tipo' => 'data',
																	'data-title' => 'Zona máquina',
																	'style' => 'top: -11px; right: 3px; width: 90% !important;',
																	'class' => 'requerido',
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
														<label data-id = "<?=$id_tarea?>" class = "hide"><?=$data['zona_maquina']?></label>
													</td>
													<td id = "filter_prioridad" class = "text-left"><label><?=$data['prioridad']?></label></td>
													<td id = "filter_caus_basi" class = "text-left"><label><?=$data['causa_basica']?></label></td>
													<td id = "filter_id_causa_inmediata" class = "text-left">
														<?php
															echo Select2::widget([
																'id' => 'id_causa_inmediata_'.$id_tarea,
																'name' => 'id_causa_inmediata_'.$id_tarea,
																'data' => $data['array_causa_inmediata'],
																'value' => $data['causa_inmediata'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => 'id_causa_inmediata_'.$id_tarea,
																	'data-tipo' => 'data',
																	'data-title' => 'valor variable control',
																	'style' => 'width: 100% !important',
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
														<label data-id = "<?=$id_tarea?>" class = "hide"><?=$data['causa_inmediata']?></label>
													</td>
													<td id = "filter_observacion" class = "text-left">
														<?= Html::textArea('observacion_'.$id_tarea, $data['observacion'],[
															'id'=>'observacion_'.$id_tarea, 
															'data-tipo' => 'data',
															'data-title' => 'Observación',
															'class' => 'form-control'
															
														]); ?>
														<label class = "hide"><?=$data['observacion']?></label>
													</td>
													<td id = "filter_empleado" data-id = "<?=$id_tarea?>">
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style= "position: relative !important;top: 2px !important;"></span>

														<?php $class_ocultar = "class-empleado-$id_tarea";?>
														<p class = "text-center">
															<label><a href="javascript:mostrarTbl('<?=$class_ocultar?>')" class="" role = "button" style="cursor: pointer">Dar click Mostrar/ocultar empleados</a></label>
														</p>
														<?php
															echo '<div class = "row '.$class_ocultar.'" style = "display:none">';
															echo '<div class = "col-md-11 text-left">';
															echo Select2::widget([
																'id' => 'lista_empleados-'.$id_tarea,
																'name' => 'lista_empleados-'.$id_tarea,
																'data' => $data['lista_empleados'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => 'lista_empleados',
																	'style' => 'top: -11px; right: 3px; width: 90% !important;',
																	'class' => '',
																],
																'pluginOptions' => ['allowClear' => true],
																'pluginEvents' => [
																	"select2:select" => "function() {
																	}",
																    "select2:unselect" => "function() {
																	}"
																]
															]);
															echo '</div>';
															echo '<div class="col-md-1 text-center">
																<button type="button" id="'.$id_tarea.'" class="claseEmpleadoAdd btn btn-success btn-xs" style = "position: relative; right: 45px;">Agregar</button>
															</div>';
															echo '</div>';
														?>

														<table id = "tabla_empleados-<?=$id_tarea?>" class="tabla_empleados table table-bordered <?=$class_ocultar?>" style ="display:none; width: <?=$ancho_tablas_internas?> !important">
															<thead>
															<tr>
																<th><label>nombre</label></th>
																<th style ="width: 15% !important" class = "text-center" title = "TIEMPO PLANEACIÓN"><label>pla</label></th>
																<th style ="width: 9% !important" class = "text-center" title = "TIEMPO PROGRAMACIÓN"><label>pro</label></th>
																<th style ="width: 9% !important" class = "text-center" title = "TIEMPO EJECUCIÓN"><label>eje</label></th>
																<th style ="width: 9% !important" class = "text-center" title = "TIEMPO CIERRE"><label>cie</label></th>
																<th style ="width: 5% !important" class = "text-center"></th>
															</tr>
															</thead>
															<tbody>
															<?php
																// echo "<pre>";print_r($data['lista_empleados']);
																// echo "<pre>";print_r($data['empleados']);
																$array_nom_empleados = [];
																if($data['empleados']){
																	foreach($data['empleados'] AS $idempleado => $data_empleado){
																		?>
																		<tr id = "<?=$id_tarea.'-'.$idempleado?>">
																			<td><?=$data_empleado['nombre_empleado']?></td>
																			<td class = "text-center">
																				<?=MaskedInput::widget([
																					'id' => 'tiempo-'.$id_tarea.'-'.$idempleado,
																					'name' => 'tiempo-'.$id_tarea.'-'.$idempleado,
																					'mask' => '99:99',
																					'options' => [
																						'data-id' => 'tiempo-'.$id_tarea.'-'.$idempleado,
																						'data-tipo' => 'data',
																						'class' => 'form-control requerido text-center',
																						"style" => "font-size: 1em !important",
																					],
																					'clientOptions' => [
																						'placeholder' => 'hh:mm',
																						'clearMaskOnLostFocus' => false
																					],
																				]);
																				?>
																			</td>
																			<td class = "text-center"><?=$data_empleado['tiempo_programacion']?></td>
																			<td class = "text-center"><?=$data_empleado['tiempo_ejecucion']?></td>
																			<td class = "text-center"><?=$data_empleado['tiempo_cierre']?></td>
																			<td class = "text-center">
																				<span id="<?=$id_tarea.'-'.$idempleado?>" class="glyphicon glyphicon-remove text-danger" onclick="funcEmpleadoRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR EMPLEADO"></span>
																			</td>
																		</tr>
																		<?php
																		$array_tiempo_empleados[$id_tarea][$idempleado] = $data_empleado['tiempo_planeacion'];
																		$array_nom_empleados[] = $data_empleado['nombre_empleado'];
																	}
																}
															?>
															</tbody>
														</table>
													</td>
													<td id = "filter_parte" data-id = "<?=$id_tarea?>">
														<?php $class_ocultar = "class-parte-$id_tarea";?>
														<p class = "text-center">
															<label><a href="javascript:mostrarTbl('<?=$class_ocultar?>')" class="" role = "button" style="cursor: pointer">Dar click Mostrar/ocultar partes</a></label>
														</p>

														<?php
															echo '<div class = "row '.$class_ocultar.'" style = "display:none">';
															echo '<div class = "col-md-11 text-left">';
															echo Select2::widget([
																'id' => 'lista_partes-'.$id_tarea,
																'name' => 'lista_partes-'.$id_tarea,
																'data' => $data['lista_partes'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => 'lista_partes-'.$id_tarea,
																	'style' => 'top: -11px; right: 3px; width: 90% !important;',
																],
																'pluginOptions' => ['allowClear' => true],
																'pluginEvents' => [
																	"select2:select" => "function() {
																	}",
																    "select2:unselect" => "function() {
																	}"
																]
															]);
															echo '</div>';
															echo '<div class="col-md-1 text-center">
																<button type="button" id="'.$id_tarea.'" class="claseParteAdd btn btn-success btn-xs" style = "position: relative; right: 45px;">Agregar</button>
															</div>';
															echo '</div>';
														?>
														<table id = "tabla_partes-<?=$id_tarea?>" class="tabla_partes table table-bordered <?=$class_ocultar?>" style ="display:none; width: <?=$ancho_tablas_internas?> !important">
															<thead>
															<tr>
																<th><label>nombre</label></th>
																<th style ="width: 14% !important" class = "text-center" title = "CANTIDAD PLANEACIÓN"><label>pla</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD PROGRAMACIÓN"><label>pro</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD EJECUCIÓN"><label>eje</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD CIERRE"><label>cie</label></th>
																<th style ="width: 1% !important" class = "text-center"></th>
															</tr>
															</thead>
															<tbody>
															<?php
																// echo "<pre>";print_r($data['partes']);die;
																if($data['partes']){
																	foreach($data['partes'] AS $idparte => $data_parte){
																		$color = "text-black";
																		if($data_parte['aprobado'] == '0'){
																			$color = "text-primary";
																		}
																		?>
																		<tr id = "<?=$id_tarea.'-'.$idparte?>">
																			<td class = "<?=$color?>"><?=$data_parte['nombre']?></td>
																			<td style ="width: 8% !important" class = "<?=$color?> text-center">
																				<?=Html::textInput('cantidadP-'.$id_tarea.'-'.$idparte, $data_parte['cantidad_planeacion'], [
																					"id" => "cantidadP-".$id_tarea.'-'.$idparte,
																					"data-id" => "cantidadP-".$id_tarea.'-'.$idparte,
																					'data-tipo' => 'data',
																					"class" => "form-control text-center",
																					"style" => "font-size: 1em !important",
																					"onkeyup" => "formato_numero(this);",
																					"onchange" => "formato_numero(this);",
																					"placeholder" => ""
																				]);
																				?>
																			</td>
																			<td class = "<?=$color?> text-center"><?=$data_parte['cantidad_programacion']?></td>
																			<td class = "<?=$color?> text-center"><?=$data_parte['cantidad_ejecucion']?></td>
																			<td class = "<?=$color?> text-center"><?=$data_parte['cantidad_cierre']?></td>
																			<td class = "text-center">
																				<span id="<?=$id_tarea.'-'.$idparte?>" class="glyphicon glyphicon-remove text-danger" onclick="funcParteRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR PARTE"></span>
																			</td>
																		</tr>
																		<?php
																	}
																}
															?>
															</tbody>
														</table>
													</td>
													<td id = "filter_herramienta" data-id = "<?=$id_tarea?>">
														<?php $class_ocultar = "class-herramienta-$id_tarea";?>
														<p class = "text-center">
															<label><a href="javascript:mostrarTbl('<?=$class_ocultar?>')" class="" role = "button" style="cursor: pointer">Dar click Mostrar/ocultar herramientas</a></label>
														</p>

														<?php
															echo '<div class = "row '.$class_ocultar.'" style="display:none">';
															echo '<div class = "col-md-11 text-left">';
															echo Select2::widget([
																'id' => 'lista_herramientas-'.$id_tarea,
																'name' => 'lista_herramientas-'.$id_tarea,
																'data' => $data['lista_herramientas'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => 'lista_herramientas',
																	'style' => 'top: -11px; right: 3px; width: 90% !important;',
																],
																'pluginOptions' => ['allowClear' => true],
																'pluginEvents' => [
																	"select2:select" => "function() {
																	}",
																    "select2:unselect" => "function() {
																	}"
																]
															]);
															echo '</div>';
															echo '<div class="col-md-1 text-center">
																<button type="button" id="'.$id_tarea.'" class="claseHerramientaAdd btn btn-success btn-xs" style = "position: relative; right: 45px;">Agregar</button>
															</div>';
															echo '</div>';
														?>
														<table id = "tabla_herramientas-<?=$id_tarea?>" class="tabla_herramientas table table-bordered <?=$class_ocultar?>" style ="display:none; width: <?=$ancho_tablas_internas?> !important">
															<thead>
															<tr>
																<th><label>nombre</label></th>
																<th style ="width: 14% !important" class = "text-center" title = "CANTIDAD PLANEACIÓN"><label>pla</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD PROGRAMACIÓN"><label>pro</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD EJECUCIÓN"><label>eje</label></th>
																<th style ="width: 10% !important" class = "text-center" title = "CANTIDAD CIERRE"><label>cie</label></th>
																<th style ="width: 1% !important" class = "text-center"></th>
															</tr>
															</thead>
															<tbody>
															<?php
																// echo "<pre>";print_r($data['herramientas']);
																if($data['herramientas']){
																	foreach($data['herramientas'] AS $idherramienta => $data_herramienta){
																		$color = "text-black";
																		if($data_herramienta['aprobado'] == '0'){
																			$color = "text-primary";
																		}
																		?>
																		<tr id = "<?=$id_tarea.'-'.$idherramienta?>">
																			<td class = "<?=$color?>"><?=$data_herramienta['nombre_herramienta']?></td>
																			<td class = "<?=$color?> text-center">
																				<?=Html::textInput('cantidadH-'.$id_tarea.'-'.$idherramienta, $data_herramienta['tiempo_planeacion'], [
																					"id" => "cantidadH-".$id_tarea.'-'.$idherramienta,
																					"data-id" => "cantidadH-".$id_tarea.'-'.$idherramienta,
																					'data-tipo' => 'data',
																					"class" => "form-control text-center",
																					"style" => "font-size: 1em !important",
																					"onkeyup" => "formato_numero(this);",
																					"onchange" => "formato_numero(this);",
																					"placeholder" => ""
																				]);
																				?>
																			</td>
																			<td class = "<?=$color?> text-center"><?=$data_herramienta['tiempo_programacion']?></td>
																			<td class = "<?=$color?> text-center"><?=$data_herramienta['tiempo_ejecucion']?></td>
																			<td class = "<?=$color?> text-center"><?=$data_herramienta['tiempo_cierre']?></td>
																			<td class = "<?=$color?> text-center">
																				<span id="<?=$id_tarea.'-'.$idherramienta?>" class="glyphicon glyphicon-remove text-danger" onclick="funcHerramientaRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR HERRAMIENTA"></span>
																			</td>
																		</tr>
																		<?php
																	}
																}
															?>
															</tbody>
														</table>
													</td>
												</tr>
											<?php
										}
									}
								?>
							</tbody>
						</table>
					</div>
					
					<div class="col-md-12">
						<?php
							$total = 0;
							foreach($tiempos_tarea as $h) {
								$parts = explode(":", $h);
								$total += $parts[2] + $parts[1]*60 + $parts[0]*3600;
							}   
							// echo gmdate("H:i:s", $total);
						?>
						<div class = "col-md-2">
							<h5><span class="label label-default">Total tareas <em><?=count($tiempos_tarea)?></em></span></h5>
						</div>
						<div class = "col-md-3">
							<h5><span class="label label-default">Total tiempo tareas <em><?=gmdate("H:i:s", $total)?></em></span></h5>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type = "button" id = "btnGuardarOT" name = "btnGuardarOT" class="btn btn-primary" onclick = "guardarOT()">Guardar Tareas</button>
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
	var titulo_msj = '<label>Planeación masiva tareas</abel>';
	var proceso = '<?=$proceso?>';
	var array_tarea = <?php echo json_encode($array_tarea); ?>;
	var array_valor_variables_control_tareas = <?php echo json_encode($array_valor_variables_control_tareas); ?>;
	var array_ultimaejecucion_variables_control_tareas = <?php echo json_encode($array_ultimaejecucion_variables_control_tareas); ?>;
	var array_tiempo_empleados = <?php echo json_encode($array_tiempo_empleados); ?>;
	var array_motivo_descarte = <?php echo json_encode($array_motivo_descarte); ?>;
	$(function() {
		$('[data-toggle="tooltip"]').tooltip();
		$('#tareas_filtradas').html(<?=count($tiempos_tarea)?>);	
		
		$('#CheckboxAllTarea').change(function (e) {
			$(".CheckboxTarea").prop('checked', $(this).prop("checked"));
		});

		// Cargar cajas valor actual variable
		$.each(array_valor_variables_control_tareas, function( index, value) {
			$("#valor_var_actual_"+index).val(value);
		});

		// Cargar cajas tiempo empleados asociados
		if(array_tiempo_empleados){
			$.each(array_tiempo_empleados, function( index, value ) {
				// console.log(index, '-', value);
				$.each(value, function( index1, value1 ) {
					$("#tiempo-"+index+'-'+index1).val(value1);
				});
			});
		}

		$('.CheckboxTarea').change(function(){
			//uncheck "select all", if one of the listed checkbox item is unchecked
			if(false == $(this).prop("checked")){ //if this item is unchecked
				$("#CheckboxAllTarea").prop('checked', false); //change "select all" checked status to false
			}
			//check "select all" if all checkbox items are checked
			if ($('.CheckboxTarea:checked').length == $('.CheckboxTarea').length ){
				$("#CheckboxAllTarea").prop('checked', true);
			}
		});

		$('.claseEmpleadoAdd').click(function (e) {
			var data = [];
			if(!$('#lista_empleados-'+e.target.id).val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione por lo menos un empleado para agregar.</label>';          
				lanzaRespuesta(titulo_msj, data);return false;
			}

			val = $('#lista_empleados-'+e.target.id).val();
			text = $('#lista_empleados-'+e.target.id+' option:selected').html();

			// Validar data que se va agregar
			var validacion = validarData('#tabla_empleados-'+e.target.id, e.target.id+"-"+val);
			if(validacion == '1'){
				data['success'] = 0;
				data['msg'] = '<label>El empleado <b class = "text-danger"><em>'+text+'</em></b> ya esta asignado a la tarea.</label>';
				$('#lista_empleados-'+e.target.id).val('').trigger('change');
				lanzaRespuesta(titulo_msj, data);return false;
			}
			
			if(validacion == '2'){
				data['success'] = 0;
				data['msg'] = '<label>Los empleados asociados a la tarea deben tener tiempo.</label>';
				lanzaRespuesta(titulo_msj, data);return false;
			}

			var cadena = '<tr id = "'+e.target.id+'-'+val+'"><td>'+text+'</td>';
			cadena+= '<td><input type="text" id="tiempo-'+e.target.id+'-'+val+'" class="form-control datemask text-center" name="tiempo-'+e.target.id+'-'+val+'" data-id="tiempo-'+e.target.id+'-'+val+'" data-tipo="data" value="'+array_tarea[e.target.id]['tiempo_caracterizacion']+'" style="font-size: 1em !important"></td>';
			cadena+= '<td>00:00</td><td>00:00</td><td>00:00</td>';
			cadena+= '<td><span id="'+e.target.id+'-'+val+'" class="glyphicon glyphicon-remove text-danger" onclick="funcEmpleadoRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR EMPLEADO"></span></td></tr>';

			$('#tabla_empleados-'+e.target.id+' tbody').append(cadena);
			$('#lista_empleados-'+e.target.id).val('').trigger('change');
			
			$(".datemask").inputmask("99:99", {"placeholder": "hh:mm", 'clearMaskOnLostFocus': false});
		});

		$('.claseParteAdd').click(function (e) {
			var data = [];
			if(!$('#lista_partes-'+e.target.id).val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione por lo menos una parte para agregar.</label>';
				lanzaRespuesta(titulo_msj, data);return false;
			}

			val = $('#lista_partes-'+e.target.id).val();
			text = $('#lista_partes-'+e.target.id+' option:selected').html();

			// Validar data que se va agregar
			var validacion = validarData('#tabla_partes-'+e.target.id, e.target.id+"-"+val);
			if(validacion == '1'){
				data['success'] = 0;
				data['msg'] = '<label>La parte <b class = "text-danger"><em>'+text+'</em></b> ya esta asignada a la tarea.</label>';
				$('#lista_partes-'+e.target.id).val('').trigger('change');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			if(validacion == '2'){
				data['success'] = 0;
				data['msg'] = '<label>Las partes asociadas a la tarea deben tener cantidad.</label>';
				lanzaRespuesta(titulo_msj, data);return false;
			}

			var cadena = '<tr id = "'+e.target.id+'-'+val+'"><td>'+text+'</td>';
			cadena+= '<td><input type="text" id="cantidadP-'+e.target.id+'-'+val+'" class="form-control text-center" name="cantidadP-'+e.target.id+'-'+val+'" data-id="cantidadP-'+e.target.id+'-'+val+'" data-tipo="data" style="font-size: 1em !important" onkeyup="formato_numero(this);" onchange="formato_numero(this);"></td>';
			cadena+= '<td>0</td><td>0</td><td>0</td>';
			cadena+= '<td><span id="'+e.target.id+'-'+val+'" class="glyphicon glyphicon-remove text-danger" onclick="funcEmpleadoRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR PARTE"></span></td></tr>';

			$('#tabla_partes-'+e.target.id+' tbody').append(cadena);
			$('#lista_partes-'+e.target.id).val('').trigger('change');
		});			

		$('.claseHerramientaAdd').click(function (e) {
			var data = [];
			if(!$('#lista_herramientas-'+e.target.id).val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione por lo menos una herramienta para agregar.</label>';          
				lanzaRespuesta(titulo_msj, data);return false;
			}

			val = $('#lista_herramientas-'+e.target.id).val();
			text = $('#lista_herramientas-'+e.target.id+' option:selected').html();

			// Validar data que se va agregar
			var validacion = validarData('#tabla_herramientas-'+e.target.id, e.target.id+"-"+val);
			if(validacion == '1'){
				data['success'] = 0;
				data['msg'] = '<label>La herramienta <b class = "text-danger"><em>'+text+'</em></b> ya esta asignada a la tarea.</label>';
				$('#lista_herramientas-'+e.target.id).val('').trigger('change');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			if(validacion == '2'){
				data['success'] = 0;
				data['msg'] = '<label>Las herramientas asociadas a la tarea deben tener cantidad.</label>';
				lanzaRespuesta(titulo_msj, data);return false;
			}

			var cadena = '<tr id = "'+e.target.id+'-'+val+'"><td>'+text+'</td>';
			cadena+= '<td><input type="text" id="cantidadH-'+e.target.id+'-'+val+'" class="form-control text-center" name="cantidadH-'+e.target.id+'-'+val+'" data-id="cantidadP-'+e.target.id+'-'+val+'" data-tipo="data" style="font-size: 1em !important" onkeyup="formato_numero(this);" onchange="formato_numero(this);"></td>';
			cadena+= '<td>0</td><td>0</td><td>0</td>';
			cadena+= '<td><span id="'+e.target.id+'-'+val+'" class="glyphicon glyphicon-remove text-danger" onclick="funcHerramientaRem(this)" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR HERRAMIENTA"></span></td></tr>';

			$('#tabla_herramientas-'+e.target.id+' tbody').append(cadena);
			$('#lista_herramientas-'+e.target.id).val('').trigger('change');
		});	

		// FILTRO PARA TABLA INPUTS
		$('.buscar').keyup(function(){
			var buscar_= this.value.toLowerCase();
			var col = $(this).attr('data-id');

			console.log(col, buscar_);

			total_tareas = 0;
			document.querySelectorAll('#listatareasplaneacionmasivo.table tbody tr ').forEach(function(e){
				var encontro_ =false;
				e.querySelectorAll('td#'+col).forEach(function(e){
					if (e.innerHTML.toLowerCase().indexOf(buscar_)>=0){
						encontro_=true;
					}
				}); 
	
				if (encontro_){
					e.style.display = '';
					$('table.tabla_empleados tr').css('display', '');
					$('table.tabla_partes tr').css('display', '');
					$('table.tabla_herramientas tr').css('display', '');
					total_tareas++;
				}else{
					e.style.display = 'none';
				}
			});

			$('#tareas_filtradas').html(total_tareas);	
		});

		// FILTRO PARA TABLA SELECTS
		$('.buscarinselect').change(function(){
			var buscar_= this.value.toLowerCase();
			var col = $(this).attr('data-id');

			console.log(col, buscar_);

			total_tareas = 0;
			document.querySelectorAll('#listatareasplaneacionmasivo.table tbody tr ').forEach(function(e){
				var encontro_ =false;
				e.querySelectorAll('td#'+col+' label').forEach(function(e){
					encontro_ =false;id = '';id_tr_tabla = '';			
					$.each(e, function( index, value ) {
						console.log(index,'==',value);
						if(index == 'attributes'){
							id_tr_tabla = value["data-id"].value;
						}
						
						if(index == 'innerText'){
							id = value;
						}

						if (id == buscar_){
							encontro_=true;
						}
					});

					if (encontro_){
						$('#trbody'+id_tr_tabla).css('display', '');
						$('table.tabla_empleados tr').css('display', '');
						$('table.tabla_partes tr').css('display', '');
						$('table.tabla_herramientas tr').css('display', '');
						total_tareas++;
					}else{
						$('#trbody'+id_tr_tabla).css('display', 'none');
					}
				});
			});

			$('#tareas_filtradas').html(total_tareas);	
		});

		// FILTRO PARA TABLA TABLES
		$('.buscarintable').keyup(function(){
			var buscar_= this.value.toLowerCase();
			var col = $(this).attr('data-id');

			console.log(col, buscar_);

			total_tareas = 0;
			document.querySelectorAll('#listatareasplaneacionmasivo.table tbody tr ').forEach(function(e){
				// console.log('==================================================>>>>');
				// console.log(e);
				var encontro_ =false;
				e.querySelectorAll('td#'+col).forEach(function(e){
					var encontro_ =false; id_tabla = '';id_tr_tabla = '';
					$.each(e, function( index, value ) {
						if(index == 'attributes'){
							id_tr_tabla = value["data-id"].value;
						}
						
						if(index == 'children'){
							id_tabla = value[2].id;
							$.each(value[2].rows, function( index1, value1 ) {
								if(index1 > 0){
									if (value1.innerText.toLowerCase().indexOf(buscar_)>=0){
										// console.log( "------>"+index1, value1.innerText);
										encontro_=true;
									}
								}
							});
						}						
					});

					// Si no digita dato a buscar y la tabla no tiene información agregada
					if($('#'+id_tabla).length ==1 && !buscar_){
						encontro_=true;
					}
					
					if (encontro_){
						// e.style.display = '';
						$('#'+id_tabla).css('display', '');
						$('#trbody'+id_tr_tabla).css('display', '');
						total_tareas++;
					}else{
						// e.style.display = 'none';
						$('#'+id_tabla).css('display', 'none');
						$('#trbody'+id_tr_tabla).css('display', 'none');
					}
				}); 
			});

			$('#tareas_filtradas').html(total_tareas);	
		});	

		$('span.descartar').click(function() {			
			var msg = '<label>¿Realmente desea enviar la tarea <em class="text-danger">"'+array_tarea[this.id.replace('icoTarea_','')].nombre_tarea+'"</em> a la lista de tareas pendientes?</label>';
			msg+= "<p><p/>";
			msg+= "<table width = '100%'><tr><th width = '20%'><label>Motivo: </label></th>";
			msg+= "<td width = '80%'><select id='id_motivo_descarte' name='id_motivo_descarte'></select></td></tr>";
			msg+= "</table>";
			msg+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir un motivo por el cual descarta la tarea.</em></label></div>";

			lanzaConfirmacion(titulo_msj, msg, 'FDescartar('+this.id.replace('icoTarea_','')+')');

			$.each(array_motivo_descarte, function (i,v) {
				$("#id_motivo_descarte").append(new Option(v, i));
			});
			
			$("#id_motivo_descarte").select2({
				'placeholder': 'Seleccione ...',
				'allowClear': true,
				'theme': "krajee",
			}).on("select2:select", function(e) {
				$('#error').addClass('hide');
			}).on("select2:unselect", function(e) {
				$('#error').removeClass('hide');
			}).on("select2:opening", function(){
				$("#myModal").removeAttr("tabindex", "-1");
			}).on("select2:close", function(){ 
				$("#myModal").attr("tabindex", "-1");
			});
			
			$("#id_motivo_descarte").val('').trigger('change');
		});
	});

	function FDescartar(id_tarea){
		if(!$("#id_motivo_descarte").val()){
			$('#error').removeClass('hide');
			return false;
		}

		// Guardar información
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fdescartartarea'?>',
			type: 'post',
			async: false,
			dataType: "json",
			// cache: false,
            // contentType: false,
            // processData: false,
			data : {'id_orden_trabajo' : <?=$id_orden_trabajo?>, 'id_tarea' : id_tarea, 'id_motivo_descarte' : $('#id_motivo_descarte').val()},
			beforeSend: function() {
				// sleep(90);
				$('#loading').removeClass('hide');
			},
			success: function (data) {// console.log('respuesta', data)
				$("#loading").addClass("hide");
				lanzaRespuesta(titulo_msj, data, true);

				if(data.success == 1){
					$("div#tarea_"+id_tarea).remove();
				}

				if(data.total_tareas == 0){
					$("#BtnCerrar").attr('onclick', 'redireccionar()');
				}
			}
		});
	}

	function funcEmpleadoRem(obj){
		lanzaConfirmacion(titulo_msj, "<label>¿Realmente desea eliminar este empleado de la tarea?</label>", "EliminarEmpleado('"+obj.id+"')");
	}

	function EliminarEmpleado(id){
		$('tr #'+id).remove();
		$('#myModal').modal('hide');
	}

	function funcParteRem(obj){
		lanzaConfirmacion(titulo_msj, "<label>¿Realmente desea eliminar esta parte de la tarea?</label>", "EliminarParte('"+obj.id+"')");
	}

	function EliminarParte(id){
		$('tr #'+id).remove();
		$('#myModal').modal('hide');
	}

	function funcHerramientaRem(obj){
		lanzaConfirmacion(titulo_msj, "<label>¿Realmente desea eliminar esta herramienta de la tarea?</label>", "EliminarHerramienta('"+obj.id+"')");
	}

	function EliminarHerramienta(id){
		$('tr #'+id).remove();
		$('#myModal').modal('hide');
	}

	function validarData(tabla, iddato){
		var novalido = '0';
		$(tabla+' tbody tr').each(function() {
			if(this.id == iddato){
				novalido = '1';
			}
		});

		$(tabla+' tbody tr td input').each(function() {
			// console.log(this.value)
			if(!this.value && this.value <= 0){
				novalido = '2';
			}
		});

		return novalido;
	}

	function mostrarTbl(clase){
		$('.'+clase).toggle();
	}

	function asociarDatos(){
		var data = [];
		if($("#listatareasplaneacionmasivo .CheckboxTarea:checked").length == 0){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione por lo menos una tarea para agregar información.</label>';
			lanzaRespuesta(titulo_msj, data);return false;
		}

		var validacion = 'N';var msg = '<label>Digite información para agregar a la selección.</label>';
		$("#listatareasplaneacionmasivo thead input, textarea").each(function() {
			// console.log($(this).attr('type'), $(this).attr('id'), $(this).val())
			if($(this).val() && $(this).attr('type') != 'checkbox'){
				validacion = 'S';
			}
		});

		$("#listatareasplaneacionmasivo thead select").each(function() {
			if($(this).val() && $(this).attr('type') != 'button'){
				validacion = 'S';
			}
		});

		if(validacion == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo_msj, data);return false;
		}

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_ot').val(), $('#fecha_final_ot').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_ot').val()+'</em> debe ser mayor a la fecha inicio <em>('+$('#fecha_inicio_ot').val()+')</em>.</label>';
			lanzaRespuesta(titulo_msj, data);return false;
		}
		
		// Valor variable que se desea asociar no puede ser menor al actual de la tarea
		var validacion = 'S';
		$("#listatareasplaneacionmasivo .CheckboxTarea:checked").each(function() {
			id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
			if($('#valor_var_actual').val()){
				// console.log($('#valor_var_actual').val());
				// console.log(array_ultimaejecucion_variables_control_tareas);
				// console.log(array_tarea);
				// $('#valor_var_actual_'+id_tarea).val($('#valor_var_actual').val());
				if(parseFloat($('#valor_var_actual').val().replace(",","")) < parseFloat(array_ultimaejecucion_variables_control_tareas[id_tarea]['valor_variable'])){
					msg = '<label>El valor variable de control que desea agregar a la tarea <em>"'+array_tarea[id_tarea]['nombre_tarea']+'"</em> es menor a la última ejecución<em>('+array_ultimaejecucion_variables_control_tareas[id_tarea]['valor_variable']+')</em>.</label>';
					validacion = 'N';
				}
			}
		});
		if(validacion == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo_msj, data);return false;
		}
		
		// Agregar información
		$("#listatareasplaneacionmasivo .CheckboxTarea:checked").each(function() {
			id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
			if($('#fecha_inicio_ot').val()){
				$('#fecha_inicio_'+id_tarea).val($('#fecha_inicio_ot').val()).trigger('change');
			}

			if($('#fecha_final_ot').val()){
				$('#fecha_final_'+id_tarea).val($('#fecha_final_ot').val()).trigger('change');
			}

			if($('#valor_var_actual').val()){
				$('#valor_var_actual_'+id_tarea).val($('#valor_var_actual').val());
			}

			if($('#id_causa_inmediata').val()){
				$('#id_causa_inmediata_'+id_tarea).val($('#id_causa_inmediata').val()).trigger('change');
			}

			if($('#id_zona_maquina').val()){
				$('#zona_maquina_'+id_tarea).val($('#id_zona_maquina').val()).trigger('change');
			}

			if($('#observacion').val()){
				$('#observacion_'+id_tarea).val($('#observacion').val());
			}
			
			if($('#lista_empleados').val()){
				// console.log($('#lista_empleados').val());
				$('#lista_empleados-'+id_tarea).val($('#lista_empleados').val()).trigger('change');
				$('button#'+id_tarea+'.claseEmpleadoAdd').click();
			}
			
			if($('#lista_partes').val()){
				// console.log($('#lista_partes').val());
				$('#lista_partes-'+id_tarea).val($('#lista_partes').val()).trigger('change');
				$('button#'+id_tarea+'.claseParteAdd').click();
			}
			
			if($('#lista_herramientas').val()){
				// console.log($('#lista_herramientas').val());
				$('#lista_herramientas-'+id_tarea).val($('#lista_herramientas').val()).trigger('change');
				$('button#'+id_tarea+'.claseHerramientaAdd').click();
			}
		});

		$('#fecha_inicio_ot').val('').trigger('change');
		$('#fecha_final_ot').val('').trigger('change');
		$('#valor_var_actual').val('');
		$('#id_causa_inmediata').val('').trigger('change');
		$('#id_zona_maquina').val('').trigger('change');
		$('#observacion').val('');
		$('#lista_empleados').val('').trigger('change');
		$('#lista_partes').val('').trigger('change');
		$('#lista_herramientas').val('').trigger('change');
	}

	function guardarOT(){
		$btn = $('#btnGuardarOT').button('loading');
		$('#loading').removeClass('hide');	
		data = [];

		setTimeout(function(){
			// Validar empleados de las tareas
			var validacion = 'S';var msg = '';
			$("#listatareasplaneacionmasivo tbody input").each(function(){
				if($(this).attr('type') == 'checkbox'){
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
					if($("#tabla_empleados-"+id_tarea+" tbody tr").length==0){
						msg = '<label>La tarea <em><u>'+array_tarea[id_tarea]['nombre_tarea']+'</u></em> debe tener por lo menos un empleado asociado.</label>';
						validacion = 'N';
					}

					$("#tabla_empleados-"+id_tarea+" tbody input").each(function(){
						if(!this.value){
							msg = '<label>Todos los empleados asociados en la tarea <em><u>'+array_tarea[id_tarea]['nombre_tarea']+'</u></em> deben tener tiempo de planeación.</label>';
							validacion = 'N';
						}
					});	
				}
			});

			// Validar partes de las tareas
			$("#listatareasplaneacionmasivo tbody input").each(function(){
				if($(this).attr('type') == 'checkbox'){
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
					$("#tabla_partes-"+id_tarea+" tbody input").each(function(){
						if(!this.value){
							msg = '<label>Todas las partes asociadas en la tarea <em><u>'+array_tarea[id_tarea]['nombre_tarea']+'</u></em> deben tener cantidad de planeación.</label>';
							validacion = 'N';
						}
					});	
				}
			});

			// Validar herramientas de las tareas
			$("#listatareasplaneacionmasivo tbody input").each(function(){
				if($(this).attr('type') == 'checkbox'){
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
					$("#tabla_herramientas-"+id_tarea+" tbody input").each(function(){
						if(!this.value){
							msg = '<label>Todas las herramientas asociadas en la tarea <em><u>'+array_tarea[id_tarea]['nombre_tarea']+'</u></em> deben tener cantidad de planeación.</label>';
							validacion = 'N';
						}
					});	
				}
			});

			// Validar campos de las tareas
			$("#listatareasplaneacionmasivo tbody input, select, textarea").each(function(){
				if($(this).attr('type') == 'checkbox'){
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
				}else{
					if($(this).attr('data-tipo') == 'data' && !$(this).val() && $(this).hasClass("requerido")){
						console.log('data-title:', $(this).attr('data-title'));
						msg = '<label>Se debe diligenciar el campo <em><u>'+$(this).attr('data-title')+'</u></em> para la tarea <em><u>'+array_tarea[id_tarea]['nombre_tarea']+'</u></em>.</label>';
						validacion = 'N';
					}
				}
			});

			// Valor variable nueva no puede ser menor al actual (guardada en la bd) de la tarea
			$("#listatareasplaneacionmasivo tbody input").each(function() {
				if($(this).attr('type') == 'checkbox'){
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
					if(parseFloat($('#valor_var_actual_'+id_tarea).val().replace(",","")) < parseFloat(array_ultimaejecucion_variables_control_tareas[id_tarea].valor_variable)){
						msg = '<label>El valor variable de control que desea agregar a la tarea <em>"'+array_tarea[id_tarea]['nombre_tarea']+'"</em> es menor a la última ejecución<em>('+array_ultimaejecucion_variables_control_tareas[id_tarea].valor_variable+')</em>.</label>';
						validacion = 'N';
					}
				}
			});

			if(validacion == 'N'){
				data['success'] = 0;
				data['msg'] = msg;
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			// Capturar datos a guardar
			var id_tarea = '';var array_data = {};var array_data_aux = {};
			$("#listatareasplaneacionmasivo tbody input, select, textarea").each(function(){
				if($(this).attr('type') == 'checkbox'){
					array_data_aux = {};
					id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');
				}else{
					if($(this).attr('data-tipo')){
						array_data_aux[$(this).attr('name')] = $(this).val();
						array_data[id_tarea] = array_data_aux;
					}
				}
			});

			// console.log('array_data', array_data);return false;

			// Guardar información
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardarmasivainformaciontarea'?>',
				type: 'post',
				async: false,
				dataType: "json",
				cache: false,
				data : {'proceso' : proceso, 'id_orden_trabajo' : <?=$id_orden_trabajo?>, 'array_data' : array_data},
				beforeSend: function() {
					// sleep(90);
					// $('#loading').removeClass('hide');
				},
				success: function (data) {
					if(data.success == 1){
						lanzaRespuesta(titulo_msj, data, true);
					}else{
						lanzaRespuesta(titulo_msj, data, false);
					}
					$btn.button('reset');
					$("#loading").addClass("hide");
				}
			});
		}, 30);
	}

	function redireccionar(){
		$('#loading').removeClass('hide');
		window.location.href = "<?=base64_decode($url_listado)?>";
	}

</script>