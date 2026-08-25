<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\MaskedInput;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista CreacionTarea-vehiculo");
    die('---');Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$permiso_crear_solicitud = $objetos->ValidarAccesoDirecto('formato', '2');
$acceso_valido_solicitudes = $objetos->ValidarAccesoDirecto('formato');

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($permisos);die;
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

	#solicitud .asterisco_oblig{
		position: absolute;
		right: 1px;
		top: 10px;
	}

    label{
        height: auto !important;
    }
	
	.label_sin_tareas{
		float: right;
		font-size:0.78em;
	}
	
	.label_sin_tareas span{
		top:3px;
	}
	
	#activo_elegido{
		width: auto;
		float: right;
		top: 5px;
		position: absolute;
		right: 63px;
	}

    textarea {
        resize: none;
    }
	
	#updateModalContent{
		/*max-width: 100%;
		overflow: scroll;
		overflow-x: auto;
		overflow-y: hidden;*/
	}
	
	#HistorialTareas .modal-dialog {
		width: auto;
		max-width: 90%;
	}
	
    #HistorialTareas .modal-body #updateModalContent {
        /*chrome*/
        max-height: calc(100vh - 200px);
        /*firefox*/
        height:calc(100vh - 200px);
        height:-moz-calc(100vh - 200px);
        height:-webkit-calc(100vh - 200px);
        overflow-y: auto;
    }
</style>

<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
	
	Modal::begin([
		'header'=>'<h5><label>Lista tareas</label></h5>',
		'footer'=>'',
		'id'=>'HistorialTareas',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
			<div id='updateModalContent'>
				<table id ="TablaHistorial" class="table table-bordered table-striped table-hover">
					<thead>
						<th class = "text-center"><label style ="width: 100px !important">Activo</label></th>
						<th class = "text-center"><label style ="width: 300px !important">tarea</label></th>
						<th class = "text-center"><label style ="width: 80px !important">estado</label></th>
						<th class = "text-center"><label style ="width: 80px !important">aprobada</label></th>
						<th class = "text-center"><label style ="width: 155px !important">ubicación Tarea</label></th>
						<th class = "text-center"><label style ="width: 150px !important">fecha inicio</label></th>
						<th class = "text-center"><label style ="width: 150px !important">fecha fin</label></th>
						<th class = "text-center"><label style ="width: 150px !important">Zona máquina</label></th>
						<th class = "text-center"><label style ="width: 150px !important">valor control</label></th>
						<th class = "text-center"><label style ="width: 150px !important">valor variable control</label></th>
						<th class = "text-center"><label style ="width: 80px !important">duración</label></th>
						<th class = "text-center"><label style ="width: 140px !important">id solicitud trabajo</label></th>
						<th class = "text-center"><label style ="width: 140px !important">id orden trabajo</label></th>
						<th class = "text-center"><label style ="width: 300px !important">empleados</label></th>
					</thead>
				</table>
			</div>
		<?php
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
					<p>
						<?=Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Volver a transacciones', ['formulariollantas'], 
						[
							'class' => 'btn btn-sm btn-default',
							'data'=> [
								'method' => 'post',
								'params' => [
									'lista_bodegas'=> base64_decode(Yii::$app->request->get('lista_bodegas')), 
									'lista_vehiculos' => base64_decode(Yii::$app->request->get('lista_vehiculos')),
								],
							],
						]) ?>
					</p>

					<div class="col-md-6 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
						<h5><label>Lista tareas</label></h5>
						<table class="table table-bordered">
							<thead>
								<tr>
									<th width="15%"><label>Id tarea</label></th>
									<th width="50%"><label>Tarea</label></th>
									<th width="40%"><label>Activos</label></th>
									<th width="1%"></th>
								</tr>
							</thead>
							<tbody>
								<?php
									// echo "<pre>";print_r($array_tareas_seleccionadas);
									$activos_seleccionados = [];
									foreach($array_tareas_seleccionadas AS $key_tarea_politica => $data_tarea){
										$cadena_cod_activos = '';
										foreach($data_tarea['id_activos'] AS $cod_activo => $id_activo){
											$cadena_cod_activos.= '<li>'.$cod_activo.' - '.$array_zonamaquina[$data_tarea['id_zona_maquina'][$id_activo]].'</li>';

											$activos_seleccionados[$key_tarea_politica][$cod_activo] = $id_activo;
											$zonas_activos_seleccionados[$key_tarea_politica][$id_activo] = $data_tarea['id_zona_maquina'][$id_activo];
										}

										$checked = '';
										if($data['id_tarea_politica'] == $key_tarea_politica){
											$checked = "checked";
										}
										?>
											<tr>
												<td><label><?=$data_tarea['id_tarea_teorica']?></label></td>
												<td><label><?=$data_tarea['nombre_tarea']?></label></td>
												<td><label><?=$cadena_cod_activos?></label></td>
												<td><input type="radio" name = "radiotareas" id="<?=$key_tarea_politica?>" data-estructura = "<?=$data_tarea['id_estructura_arbol']?>" class = "radiotareas" <?=$checked?>></td>
											</tr>
										<?php
									}
									// echo "<pre>";print_r($activos_seleccionados);
									// echo "<pre>";print_r($zonas_activos_seleccionados);
									$activos_seleccionados = base64_encode(json_encode($activos_seleccionados));
									$zonas_activos_seleccionados = base64_encode(json_encode($zonas_activos_seleccionados));
								?>
							</tbody>
						</table>
					</div>

					<?php ActiveForm::begin(['id' => 'solicitud', 'method' => 'post',]);?>
						<input type="hidden" id="activos_seleccionados" name="activos_seleccionados" value="<?=$activos_seleccionados?>">
						<input type="hidden" id="zonas_activos_seleccionados" name="zonas_activos_seleccionados" value="<?=$zonas_activos_seleccionados?>">
						<input type="hidden" id="id_activo" name="id_activo" value="">

						<div class="col-md-6 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
							<h5><label>información tarea</label></h5>

							<div class="col-md-3 col-xs-12"><label><b>fecha creación</b></label></div>
							<div class="col-md-5 col-xs-12">
								<?php
									echo DatePicker::widget([
										'name' => 'fecha_creacion',
										'id' => 'fecha_creacion',
										// 'type' => DatePicker::TYPE_INPUT,
										'value' => date('Y-m-d'),
										'options' => ['placeholder' => 'Seleccione', 'style' => 'width:100px', 'class' => 'form-control requerido',],
										'language' => 'es',
										'readonly' => true,
										'pluginOptions' => [
											'format' => 'yyyy-mm-dd',
											'autoclose' => true,
											'todayHighlight' => true,
											'autoWidget' => true,
											// 'startDate' => "0d",
											'endDate' => "now",
										],
										'pluginEvents' => [
										   "changeDate" => "function(e) {
											}"
										]
									]);
								?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>Variables proyectadas</b></label></div>
							<div id = "variables_proyectadas" class="col-md-9 col-xs-12"><label class = "form-control"></label></div>

							<div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>tarea</b></label></div>
							<div id = "divtarea" class="col-md-9 col-xs-12">
								<small><label id = 'nombre_tarea' class='form-control'></label></small>
								<input type = "hidden" id = "id_tarea" name = "id_tarea" class = "">
							</div>

							<div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"></div>
							<div class="col-md-9 col-xs-12">
								<div class="col-md-6 col-xs-12">
									<button type = "button" class = "btn btn-warning btn-xs" onclick = "tareas_pendientes()"><label>Tareas pendientes</label></button>
								</div>
								<div class="col-md-6 col-xs-12 ">
									<button type = "button" class = "btn btn-success btn-xs" onclick = "tareas_cerradas()"><label>Tareas Ejecutadas</label></button>
								</div>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							
							<div class="col-md-3 col-xs-12"><label><b>Politica mantenimiento</b></label></div>  
							<div id= "politica_mantenimiento" class="col-md-9 col-xs-12"><small><label class="form-control"></label></small></div>

							<div class="col-md-12 col-xs-12 clearfix"></div>
							
							<div class="col-md-3 col-xs-12"><label><b>modo detección</b></label></div>  
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'name' => 'modo_deteccion',
										'id' => 'modo_deteccion',
										'language' => 'es',
										'size' => Select2::SMALL,
										'data' =>  $array_mododeteccion,
										'value' => null,
										'options' => [
											'placeholder' => 'Seleccione modo detección...',
											'class' => 'requerido',
											'data-id' => 'modo_deteccion',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>Subproceso</b></label></div>  
							<div class="col-md-9 col-xs-12">
								<?php				
									echo Select2::widget([
										'name' => 'id_subproceso',
										'id' => 'id_subproceso',
										'language' => 'es',
										'size' => Select2::SMALL,
										'data' =>  $array_subproceso,
										'value' => null,
										'options' => [
											'placeholder' => 'Seleccione subproceso...',
											'class' => 'requerido',
											'data-id' => 'id_subproceso',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>prioridad</b></label></div>
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'id' => 'id_prioridad',
										'name' => 'id_prioridad',
										'data' => $array_prioridad,
										'value' =>null,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione la prioridad ...',
											'class' => 'requerido',
											'data-id' => 'Prioridad',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>síntoma</b></label></div>
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'id' => 'id_sintoma',
										'name' => 'id_sintoma',
										'data' => $array_sintoma,
										'value' => null,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione síntoma ...',
											'class' => 'requerido',
											'data-id' => 'Síntoma',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>causa básica</b></label></div>
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'id' => 'id_causa_basica',
										'name' => 'id_causa_basica',
										'data' => $array_causabasica,
										'value' => null,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione causa básica ...',
											'class' => 'requerido',
											'data-id' => 'Causa básica',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>zona máquina</b></label></div>
							<div class="col-md-9 col-xs-12">
								<small><label class = "form-control">Varias</label></small>
								<div class = "hide">
								<?php
									echo Select2::widget([
										'id' => 'id_zona_maquina',
										'name' => 'id_zona_maquina',
										'data' => $array_zonamaquina,
										// 'value' => 1,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione zona de máquina ...',
											// 'class' => 'requerido',
											'data-id' => 'Zona de máquina',
											'style' => 'display: none !important;'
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
							</div>

							<?php if($datos['id_orden_trabajo']){	
								for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
								?>
									<div class="col-md-3 col-xs-12"><label><b>empleado <?=($e+1)?></b></label></div>
									<div class="col-md-9 col-xs-12">
										<?php
											echo Select2::widget([
												'id' => 'id_empleado-'.$e,
												'name' => 'id_empleado-'.$e,
												'data' => $array_empleados,
												'value' => null,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Seleccione empleado ...',
													'data-id' => 'Empleado '.($e+1),
												],
												'pluginOptions' => ['allowClear' => true],
												'pluginEvents' => [
												   "select2:select" => "function() {
														if(validarOtrosEmpleados(this.id, this.value) == 'N'){
															$(this).val('').trigger('change');
															data.msg = '<label>La persona que desea asignar como empleado ".($e+1)." ya esta asignado</label>';
															lanzaRespuesta('CREACIÓN DE TAREAS', data);
														}
													}",
												   "select2:unselect" => "function() {

													}" 
												]
											]);
										 ?>
									</div>
									<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<?php 
								}
							}?>

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>responsable</b></label></div>
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'id' => 'id_responsable',
										'name' => 'id_responsable',
										'data' => $array_responsables,
										'value' => null,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione Responsable ...',
											'class' => 'requerido ',
											'data-id' => 'Responsable',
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

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>tiempo</b></label></div>
							<div class="col-md-3 col-xs-12">
								<?php
									echo MaskedInput::widget([
										'id' => 'tiempo',
										'name' => 'tiempo',
										'mask' => '99:99',
										'value' => $data['tiempo'],
										'options' => ['data-id' => 'Tiempo ejecución', 'class' => 'form-control requerido'],
										'clientOptions' => [
											'placeholder' => 'hh:mm',
											'clearMaskOnLostFocus' => false
										],
									]);
								?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>


							<div class="col-md-3 col-xs-12">
								<label>
									<b>Reportes nov</b>
									<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista novedades reportadas<small><li>Aparecen una vez se haya elegido el activo</li><li>Se listan de la siguiente forma <br><em>Nro revisión ) novedad</em></li></small>"></span>
								</label>
							</div>
							<div class="col-md-9 col-xs-12">
								<?php
									echo Select2::widget([
										'name' => 'id_novedad',
										'id' => 'id_novedad',
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione novedad ...',
											'class' => '',
											'data-id' => 'id_novedad',
										],
										'pluginOptions' => ['allowClear' => true],
										'pluginEvents' => [
										   "select2:select" => "function() {
											}",
										   "select2:unselect" => "function() {
											}" ,
										   "select2:change" => "function() {
											}"
										]
									]);
								?>
							</div>


							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

							<div class="col-md-3 col-xs-12"><label><b>Observaciones</b></label></div>
							<div class="col-md-9 col-xs-12">
								<textarea id = "observacion" name = "observacion" class="form-control"><?=(isset($data['observacion']))?$data['observacion']:''?></textarea>  
							</div>

							<div class="col-md-12 col-xs-12 clearfix"><br></div>
						</div>
					<?php ActiveForm::end();?>

					<div class="text-right">
						<button type="button" id="BtCrear" class="btn btn-xs btn-primary">Guardar</button>
					</div>

				</div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	var titulo_msj = '<label>Creación de tareas</label>';
	var lista_sintoma = <?php echo json_encode($array_sintoma); ?>;
	var lista_causa = <?php echo json_encode($array_causabasica); ?>;
	var lista_zona = <?php echo json_encode($array_zonamaquina); ?>;
	var lista_empleados = <?php echo json_encode($array_empleados); ?>;
	var lista_bodegas = '<?php echo Yii::$app->request->get('lista_bodegas'); ?>';
	var lista_vehiculos = '<?php echo Yii::$app->request->get('lista_vehiculos'); ?>';
	var data_tareas = [];
    $(document).ready(function(){
		/*
		if('<?=$id_activo?>' != ''){
			Variablesproyectadas('<?=$id_activo?>')
		}
		*/		
// alert($('#activos_seleccionados').val());
// CargarNovedadesReportadas();

        $('.radiotareas').click(function () {
			// console.log($(this));
			// Se agrega en un array para que se acomode a la estructura del dato en el controlador
			var data_estructura = [];
			data_estructura[0] = $(this)[0].attributes["data-estructura"].value;
			var id_tarea_politica = $(this)[0].id;

			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftareasxtaxonomia'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'id_estructura_arbol': data_estructura/*, 'id_activo' : $('#id_activo').val()*/},
				success: function (resp) {
					// console.log('resp : ', resp.msg[id_tarea_politica]);

					$('#id_sintoma').find('option').remove().end();
					$('#id_causa_basica').find('option').remove().end();
					// $('#id_zona_maquina').find('option').remove().end();
					$('#tiempo').val('');

					for (var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
						$('#id_empleado-'+e).find('option').remove().end();
					}

					data_tareas[id_tarea_politica] = resp.msg[id_tarea_politica];
					completarTarea(id_tarea_politica);
				}
			});
		});

		// Se selecciona la primera tarea de la tabla
		var seleccionado = 'N';
		$('.radiotareas').each(function() {
			if(seleccionado == 'N'){
				$('input[name="radiotareas"][id="'+this.id+'"]').click();
				seleccionado = 'S';
			}
		});

        $('#BtCrear').click(function () {
            var $btn = $(this).button('loading');
			$('#loading').removeClass('hide');

            var validacion = 'S';data = [];
            $("form input:text, textarea, select").each(function(e){
                if($(this).hasClass("requerido") && !$(this).val()){
					data.success = 0;
                    data.msg = '<label>Por favor elija '+$(this).attr('data-id')+'</label>';
                    lanzaRespuesta(titulo_msj, data);
                    validacion = 'N';
                }
            });
            if(validacion == 'N'){
                $btn.button('reset');
				$('#loading').addClass('hide');
                return false;
            }

			// Recorrer las activos a los cuales se les solicita la tarea solicitada
			var string_errores = '';
			$.each(JSON.parse(Base64.decode($('#activos_seleccionados').val())), function (tar,vehi) {
				// console.log(tar,vehi);
				// // Se toma en cuenta solo 
				if($('#id_tarea').val() == tar){
					$.each(vehi, function (i,v) {
						// console.log(i,v);
						$('#id_activo').val(v);
						idzona = JSON.parse(Base64.decode($('#zonas_activos_seleccionados').val()))[tar][v];
						$('#id_zona_maquina').val(idzona).trigger('change');

						$.ajax({
							url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreaciontarea'?>',
							type: 'post',
							async: false,
							dataType: "json",
							data: $( "#solicitud" ).serialize(),
							success: function (resp) {
								// console.log('resp ',resp)
								if(resp.success == 0){
									string_errores+= i + ', ';
									// console.log('string_errores ', string_errores);

									if(string_errores){
										string_errores = string_errores.replace(/,\s*$/, "");
									}

									data['success'] = 0;
									data['msg'] = '<label>Las tareas solicitadas a los activos <em>'+string_errores+'</em> no se pudieron crear</label>';
									data['msg']+= '<small><em class="text-danger">'+resp.msg+'</em></small>';
									lanzaRespuesta(titulo_msj, data);
								}else{
									data['success'] = 1;
									data['msg'] = '<label>Las tareas fueron creadas correctamente</label>';
									lanzaRespuesta(titulo_msj, data);

									if('<?=$permiso_crear_solicitud?>' == 'S'){
										$('#myModal .modal-footer').html('<button type="button" class="btn btn-xs btn-primary" onclick="crearOT('+resp.id_tarea+')">Crear Orden trabajo</button><button id="BtnCerrar" type="button" class="btn btn-default" data-dismiss="modal" onclick="location.reload()">Cerrar</button>');
									}
								}
								$('#loading').addClass('hide');
								$btn.button('reset');
							}
						});
					});
				}
			});
		});
	});

	function completarTarea(valor){
		borrarCampos();

		var cadena_taxonomia = '';
		if(data_tareas[valor]['taxonomia']){
			var taxonomia = data_tareas[valor]['taxonomia'].split('|');
			var longitud = taxonomia.length
			$.each(taxonomia, function (i,v) {
				cadena_taxonomia= v.trim()+' / '+cadena_taxonomia;
			});
		}

		$('#nombre_tarea').html(data_tareas[valor]['nombre']+' - <span style="color:#00000F"><b>'+cadena_taxonomia+'</b></span>')
		$('#id_tarea').val(valor)

		if(data_tareas[valor]['sintoma']){
			$.each(data_tareas[valor]['sintoma'], function (i,v) {
				$("#id_sintoma").append(new Option(lista_sintoma[v], v));
			});
		}else{
			$.each(lista_sintoma, function (i,v) {
				$("#id_sintoma").append(new Option(v, i));
			});
		}
		$("#id_sintoma").val('').trigger('change');

		if(data_tareas[valor]['causa_basica']){
			$.each(data_tareas[valor]['causa_basica'], function (i,v) {
				$("#id_causa_basica").append(new Option(lista_causa[v], v));
			});
		}else{
			$.each(lista_causa, function (i,v) {
				$("#id_causa_basica").append(new Option(v, i));
			});	
		}
		$("#id_causa_basica").val('').trigger('change');

		// if(data_tareas[valor]['zona_maquina']){
			// $.each(data_tareas[valor]['zona_maquina'], function (i,v) {
				// $("#id_zona_maquina").append(new Option(lista_zona[v], v));
			// });
		// }else{
			// $.each(lista_zona, function (i,v) {
				// $("#id_zona_maquina").append(new Option(v, i));
			// });	
		// }
		// $("#id_zona_maquina").val('').trigger('change');

		$('#tiempo').val(data_tareas[valor]['tiempo_ejecucion']).trigger('change');
		
		// console.log('politica_manto', data_tareas[valor]['politica_manto']);
		if(data_tareas[valor]['politica_manto'])
			$('#politica_mantenimiento').html('<label class = "form-control">'+data_tareas[valor]['politica_manto']+'</label>');
		
	}

	function borrarCampos(){
		$("#modo_deteccion").val('').trigger('change');
		$("#id_prioridad").val('').trigger('change');
		$('#id_sintoma').find('option').remove().end();
		$('#id_causa_basica').find('option').remove().end();
		// $('#id_zona_maquina').find('option').remove().end();
		
		for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			$('#id_empleado-'+e).find('option').remove().end();
			$('#id_empleado-'+e).find('optgroup').remove().end();
		}
		
		$("#id_responsable").val('').trigger('change');
		$('#tiempo').val('');
	}

	function tareas_pendientes(){
		data = [];
		if(!$('#id_tarea').val()){
			data['success'] = 0;
			data['msg'] = '<label>No hay tarea seleccionada para consultar las ejecuciones pendientes.</label>';
			lanzaRespuesta(titulo_msj, data, false);
			return false;
		}

		$('#HistorialTareas  tbody').html('');
		id_estado =  '<?=Yii::$app->params["estado_abierto"]?>, <?=Yii::$app->params["estado_ejecucion"]?>, <?=Yii::$app->params["estado_planeacion"]?>, <?=Yii::$app->params["estado_programacion"]?>';

		// Recorrer las activos a los cuales se les solicita la tarea solicitada
		$.each(JSON.parse(Base64.decode($('#activos_seleccionados').val())), function (tar,vehi) {
			// console.log(tar,vehi);
			// // Se toma en cuenta solo 
			if($('#id_tarea').val() == tar){
				$('#HistorialTareas .modal-header h5').html('<label>LISTA TAREAS PENDIENTES</label>');
				$('#HistorialTareas').modal('show');
				var filas = '<tbody>';
				$.each(vehi, function (i,v) {
					console.log(i,v);
					$('#id_activo').val(v);
					var codigo_activo = i;
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fhistorialtarea'?>',
						type: 'post',
						dataType: "json",
						async: false,
						data: {'id_tarea_politica': $('#id_tarea').val(), 'id_activo': $('#id_activo').val(), 'estado' :id_estado},
						success: function (data) {
							// console.log('data',data);

							$.each(data, function (i,v) {
								$.each(v, function (i1,v1) {
									// console.log(v1.empleados);
									filas+='<tr>';
									filas+='<td class = "text-center">'+codigo_activo+'</td>';
									filas+='<td class = "text-center">'+$( "#nombre_tarea" ).html();+'</td>';
									filas+='<td class = "text-center">'+v1.estado+'</td>';
									filas+='<td class = "text-center">'+v1.aprobada+'</td>';
									filas+='<td class = "text-center">'+v1.ubicacion_tarea+'</td>';
									filas+='<td class = "text-center">'+v1.fecha_inicio+'</td>';
									filas+='<td class = "text-center">'+v1.fecha_fin+'</td>';
									filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
									filas+='<td class = "text-center">'+v1.valor_control+'</td>';
									filas+='<td class = "text-center">'+v1.valor_variable_control+'</td>';
									filas+='<td class = "text-center">'+v1.duracion+'</td>';
									filas+='<td class = "text-center">'+v1.id_solicitud_trabajo+'</td>';
									filas+='<td class = "text-center">'+v1.id_orden_trabajo+'</td>';
									var data_empleado = '';
									$.each(v1.empleados, function (emp, tie) {
										data_empleado+='<li>'+emp+'   <b>'+tie+'</b></li>';
									});
									filas+='<td class = "text-center">'+data_empleado+'</td>';
									filas+='</tr>';
								});
							});
						}
					});
					filas+='<tr><td colspan = "14"></td></tr>';
				});
				filas+= '</tbody>';
				$('#TablaHistorial').append(filas);	
			}
		});
	}

	function tareas_cerradas(){
		data = [];
		if(!$('#id_tarea').val()){
			data['success'] = 0;
			data['msg'] = '<label>No hay tarea seleccionada para consultar las ejecuciones realizadas.</label>';
			lanzaRespuesta(titulo_msj, data, false);
			return false;
		}
		
		$('#HistorialTareas tbody').html('')
		// Recorrer las activos a los cuales se les solicita la tarea solicitada
		$.each(JSON.parse(Base64.decode($('#activos_seleccionados').val())), function (tar,vehi) {
			// console.log(tar,vehi);
			// // Se toma en cuenta solo 
			if($('#id_tarea').val() == tar){
				$('#HistorialTareas .modal-header h5').html('<label>LISTA TAREAS PENDIENTES</label>');
				$('#HistorialTareas').modal('show');
				var filas = '<tbody>';
				$.each(vehi, function (i,v) {
					console.log(i,v);
					$('#id_activo').val(v);
					var codigo_activo = i;

					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fhistorialtarea'?>',
						type: 'post',
						dataType: "json",
						async: false,
						data: {'id_tarea_politica': $('#id_tarea').val(), 'id_activo': $('#id_activo').val(), 'estado' : '<?=Yii::$app->params["estado_cierre"]?>'},
						success: function (data) {
							// console.log('data',data);
							$('#HistorialTareas .modal-header h5').html('LISTA TAREAS CERRADAS');	
							$('#HistorialTareas').modal('show');
							var filas = '<tbody>';
							$.each(data, function (i,v) {
								$.each(v, function (i1,v1) {
									// console.log(v1.empleados);
									filas+='<tr>';
									filas+='<td class = "text-center">'+codigo_activo+'</td>';
									filas+='<td class = "text-center">'+$( "#nombre_tarea" ).html();+'</td>';
									filas+='<td class = "text-center">'+v1.estado+'</td>';
									filas+='<td class = "text-center">'+v1.aprobada+'</td>';
									filas+='<td class = "text-center">'+v1.ubicacion_tarea+'</td>';
									filas+='<td class = "text-center">'+v1.fecha_inicio+'</td>';
									filas+='<td class = "text-center">'+v1.fecha_fin+'</td>';
									filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
									filas+='<td class = "text-center">'+v1.valor_control+'</td>';
									filas+='<td class = "text-center">'+v1.valor_variable_control+'</td>';
									filas+='<td class = "text-center">'+v1.duracion+'</td>';
									filas+='<td class = "text-center">'+v1.id_solicitud_trabajo+'</td>';
									filas+='<td class = "text-center">'+v1.id_orden_trabajo+'</td>';
									var data_empleado = '';
									$.each(v1.empleados, function (emp, tie) {
										data_empleado+='<li>'+emp+'   <b>'+tie+'</b></li>';
									});
									filas+='<td class = "text-center">'+data_empleado+'</td>';
									filas+='</tr>';
								});
							});
							filas+= '</tbody>';
							$('#TablaHistorial').append(filas);
						}
					});
					filas+='<tr><td colspan = "14"></td></tr>';
				});
				filas+= '</tbody>';
				$('#TablaHistorial').append(filas);	
			}
		});
	}

	function CargarNovedadesReportadas(id_activo){
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Flistadoreportesnovedades'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log(data);
				if('<?=(isset($id_alistamiento))?$id_alistamiento:"-1"?>' != '-1'){
					$.each(data, function (i,v) {
						if('<?=$id_alistamiento?>' == v.id_alistamiento){
							$("#id_novedad").append(new Option(v.id_alistamiento+') '+v.novedad, v.id_alistamiento));
						}
						$("#id_novedad").val('<?=$id_alistamiento?>').trigger('change');
					});
				}else{
					$.each(data, function (i,v) {
						$("#id_novedad").append(new Option(v.id_alistamiento+') '+v.novedad, v.id_alistamiento));
					});
				}
			}
		});
	}

/*
	function Variablesproyectadas(id_activo){// alert(id_activo)
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log(data);
				var cad_variable = '<label class = "form-control">';
				$.each(data, function( index, data ) {
					$.each(data, function( index, value ) {
						// console.log(value.nombre_variable);
						// console.log(value.ValorMax);
						if(value.nombre_variable != undefined)
							cad_variable+='<li>'+value.nombre_variable+':    '+value.ValorMax+'</li>';
					});
				});
				cad_variable+= '</label>';
				$('#variables_proyectadas').html(cad_variable);
				$('#loading').addClass('hide');
			}
		});
	}
*/

	function crearOT(idtarea){
		var validacion = 'S';
		
		// Validar que no haya tareas preventivas anteriores que esten pendientes
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvalidarincluirtareapreventiva'?>',
			type: 'post',
			async: false,
			dataType: "json",
			data: {'id_tarea' : idtarea},
			success: function (data) {
				console.log(data.nro_tareas);
				if(data.success == 0 || data.nro_tareas > 0){
					lanzaRespuesta(titulo_msj, data, false);
					validacion = 'N';
				}
			}
		});	
		if(validacion == 'N'){
			return false;
		}

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreacionsolicitudtrabajo'?>',
			type: 'post',
			dataType: "json",
			data: {'tareas' : idtarea, 'observacion': '', array_empleado: []},
			success: function (data) {
				lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
				if(data.success == 1){
					$('#myModal .modal-footer').html('');
					if('<?=$acceso_valido_solicitudes?>' == 'S'){
						$('#myModal .modal-footer').append('<a class="btn btn-xs btn-primary" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo/listadosolicitudtrabajo&id_solicitud_trabajo='+data.id_solicitud_trabajo+'&lista_bodegas='+lista_bodegas+'&lista_vehiculos='+lista_vehiculos+'"> Aprobación OT</a>');
					}

					$('#myModal .modal-footer').append('<button type="button" class="btn btn-xs btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');
				}else{
					alert('Error la crear la orden de trabajo')
				}
			}
		});
	}
</script>