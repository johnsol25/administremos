<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\widgets\MaskedInput;
// use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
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
$ancho_tablas_internas = '400px';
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
	
	.InformacionOrden span.asterisco_oblig {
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

					<div class="col-md-12 text-center"><h4><label>Lista tareas orden de trabajo # <?=$id_orden_trabajo?></label></h4></div>
					<div class="col-md-12 table-responsive">
						<table id = "listatareasplaneacionmasivo" class="table table-bordered">
							<thead>
								<tr>
									<td rowspan="2" width = "10px" class = "text-center"><input type = 'checkbox' id = "CheckboxAllTarea" style = ''></td>
									<td rowspan="2" class = "text-center"><label>Errores y advertencias</label></td>
									<td rowspan="2" class = "text-center"><label>activo</label></td>	
									<td rowspan="2" class = "text-center"><label>variable control</label></td>
									<td rowspan="2" class = "text-center"><label>valor variable</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 300px !important">Tarea</label></td>
									<td rowspan="2" class = "text-center"><label>Estado</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 100px !important">Fecha inicio</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 100px !important">Fecha fin</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 70px !important">variable control</label></td>
									<td rowspan="2" class = "text-center"><label>Valor actual variable</label></td>
									<td rowspan="2" class = "text-center"><label>T. caracterización</label></td>
									<td rowspan="2" class = "text-center"><label>T. desplazamiento</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 200px !important">Sintoma</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 200px !important">Zona Máquina</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 200px !important">Prioridad</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 200px !important">Causa básica</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 200px !important">Causa inmediata</label></td>
									<td rowspan="2" class = "text-center"><label style ="width: 300px !important">Observación</label></td>
									<td class = "text-center"><label>Empleados</label></td>
									<td class = "text-center"><label>Partes</label></td>
									<td class = "text-center"><label>Herramientas</label></td>
								</tr>
								<tr>
									<th class = "text-center">
										<label>
											<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">
												<tr>
													<th style ="width: 50% !important"><label>nombre</label></th>
													<th class = "text-center" title = "TIEMPO PLANEACIÓN" width = "70px"><label>pla</label></th>
													<th class = "text-center" title = "TIEMPO PROGRAMACIÓN" width = "70px"><label>pro</label></th>
													<th class = "text-center" title = "TIEMPO EJECUCIÓN" width = "70px"><label>eje</label></th>
													<th class = "text-center" title = "TIEMPO CIERRE" width = "70px"><label>cie</label></th>
												</tr>
											</table>
										</label>
									</th>
									<th class = "text-center">
										<label>
										<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">
											<tr>
												<th style ="width: 50% !important"><label>nombre</label></th>
												<th class = "text-center" title = "CANTIDAD PLANEACIÓN" width = "70px"><label>pla</label></th>
												<th class = "text-center" title = "CANTIDAD PROGRAMACIÓN" width = "70px"><label>pro</label></th>
												<th class = "text-center" title = "CANTIDAD EJECUCIÓN" width = "70px"><label>eje</label></th>
												<th class = "text-center" title = "CANTIDAD CIERRE" width = "70px"><label>cie</label></th>
											</tr>
										</table>
										</label>
									</th>
									<th class = "text-center">
										<label>
										<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">
											<tr>
												<th style ="width: 50% !important"><label>nombre</label></th>
												<th class = "text-center" title = "CANTIDAD PLANEACIÓN" width = "70px"><label>pla</label></th>
												<th class = "text-center" title = "CANTIDAD PROGRAMACIÓN" width = "70px"><label>pro</label></th>
												<th class = "text-center" title = "CANTIDAD EJECUCIÓN" width = "70px"><label>eje</label></th>
												<th class = "text-center" title = "CANTIDAD CIERRE" width = "70px"><label>cie</label></th>
											</tr>
										</table>
										</label>
									</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$array_var_ctrl = [];
								$tiempos_tarea = [];
								if($array_tarea){
									foreach($array_tarea AS $id_tarea => $data){
										// echo "<br>valor_variable = ".$data['ultima_ejecucion']['valor_variable'];
										// echo "<br>valor_var_actual = ".$data['valor_var_actual'];

										// valor variable ejecución vs valor variable última ejecución.
										$msg_variable_control = ''; 
										if($data['ultima_ejecucion']['valor_variable'] && $data['ultima_ejecucion']['valor_variable'] > $data['valor_var_actual']){
											$msg_variable_control = '<h6><span class="label label-danger">variable control última ejecución es mayor a ejecución actual</span></h6>';
										}

										// echo "<br>ultima_ejecucion = ".$data['ultima_ejecucion']['fecha_fin'];
										// echo "<br>fecha_final = ".$data['fecha_final'];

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
											// $rendimiento = round(($duracion*100)/$data['frecuencia'])+"%";
											$msg_ejecucion = '<h6><span class="label label-warning" style = "color: black;">Esta cerrando la tarea con <em>'.$duracion.' '.$data['variable_control'].'</em>. La frecuencia es de <em>'.$data['frecuencia'].'</em>.</span></h6>';
										}
										$array_var_ctrl[$data['id_variable_control']] = [
											'variable_control' => $data['variable_control'],
											'valor_var_actual' => $data['valor_var_actual'],
										];
										?>
											<tr>
												<td class = "text-center">
													<?php // if(!$msg_variable_control && !$msg_fecha_variable){?>
														<input type = 'checkbox' id = 'CheckboxTarea-<?=$id_tarea?>' class = 'CheckboxTarea' style = ''>
													<?php // }?>
												</td>							
												<td class = "text-center">
													<?=$msg_variable_control.$msg_fecha_variable.$msg_ejecucion?>
												</td>
												<td class = "text-center"><label><?=$data['activo']?></label></td>								
												<td class = "text-center"><label><?=$data['variable_activo']?></label></td>
												<td class = "text-center"><label><?=number_format($data['valor_variable_control'])?></label></td>
												<td class = "text-center"><label><?=$data['nombre_tarea']?></label></td>
												<td class = "text-center"><label><?=$data['estado_tarea']?></label></td>
												<td class = "text-center"><label><?=$data['fecha_inicio']?></label></td>
												<td class = "text-center"><label><?=$data['fecha_final']?></label></td>
												<td class = "text-center"><label><?=$data['variable_control']?></label></td>
												<td class = "text-center"><label><?=number_format($data['valor_var_actual'])?></label></td>
												<td class = "text-center"><label><?php
													echo $data['tiempo_caracterizacion'];
													$tiempos_tarea[] = $data['tiempo_caracterizacion'];
												?></label></td>
												<td class = "text-center"><label><?=$data['tiempo_desplazamiento']?></label></td>
												<td class = "text-center"><label><?=$data['sintoma']?></label></td>
												<td class = "text-center"><label><?=$data['zona_maquina']?></label></td>
												<td class = "text-center"><label><?=$data['prioridad']?></label></td>
												<td class = "text-center"><label><?=$data['causa_basica']?></label></td>
												<td class = "text-center"><label><?=$data['causa_inmediata']?></label></td>
												<td class = "text-center"><label><?=$data['observacion']?></label></td>
												<td>
													<?php
														// echo "<pre>";print_r($data['empleados']);
														if($data['empleados']){
															echo '<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">';
															foreach($data['empleados'] AS $data_empleado){
																echo '<tr>';
																echo '<td style ="width: 50% !important">'.$data_empleado['nombre_empleado'].'</td>';
																echo '<td class = "text-center">'.$data_empleado['tiempo_planeacion'].'</td>';
																echo '<td class = "text-center">'.$data_empleado['tiempo_programacion'].'</td>';
																echo '<td class = "text-center">'.$data_empleado['tiempo_ejecucion'].'</td>';
																echo '<td class = "text-center">'.$data_empleado['tiempo_cierre'].'</td>';
																echo '</tr>';
															}
															echo '</table>';
														}
													?>
												</td>
												<td>
													<?php
														// echo "<pre>";print_r($data['partes']);
														if($data['partes']){
															echo '<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">';
															foreach($data['partes'] AS $data_parte){
																$color = "text-black";
																if($data_parte['aprobado'] == '0'){
																	$color = "text-primary";
																}

																echo '<tr>';
																echo '<td class = "'.$color.'" style ="width: 50% !important">'.$data_parte['nombre'].'</td>';
																echo '<td class = "'.$color.' text-center">'.$data_parte['cantidad_planeacion'].'</td>';
																echo '<td class = "'.$color.' text-center">'.$data_parte['cantidad_programacion'].'</td>';
																echo '<td class = "'.$color.' text-center">'.$data_parte['cantidad_ejecucion'].'</td>';
																echo '<td class = "'.$color.' text-center">'.$data_parte['cantidad_cierre'].'</td>';
																echo '</tr>';
															}
															echo '</table>';
														}
													?>
												</td>
												<td>
													<?php
														// echo "<pre>";print_r($data['empleados']);
														if($data['herramientas']){
															echo '<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">';
															foreach($data['herramientas'] AS $data_herramienta){
																$color = "text-black";
																if($data_herramienta['aprobado'] == '0'){
																	$color = "text-primary";
																}

																echo '<tr>';
																echo '<td style ="width: 50% !important">'.$data_herramienta['nombre_herramienta'].'</td>';
																echo '<td class = "text-center">'.$data_herramienta['cantidad_planeacion'].'</td>';
																echo '<td class = "text-center">'.$data_herramienta['cantidad_programacion'].'</td>';
																echo '<td class = "text-center">'.$data_herramienta['cantidad_ejecucion'].'</td>';
																echo '<td class = "text-center">'.$data_herramienta['cantidad_cierre'].'</td>';
																echo '</tr>';
															}
															echo '</table>';
														}
													?>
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
					<div class="col-md-12 clearfix"><hr/></div>

					<div class = "col-md-3 InformacionOrden">
						<label>Fecha Inicio</label><br/>
						<?=DateTimePicker::widget([
								'id' => 'fecha_inicio_ot',
								'name' => 'fecha_inicio_ot',
								'value' => $datos['fecha_inicio'],
								// 'removeButton' => false,
								'pickerButton' => false,
								// 'pickerButton' => ['icon' => 'time'],
								'options' => ['placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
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
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</div>

					<div class = "col-md-3 InformacionOrden">
						<label>Fecha Fin</label><br/>
						<?=DateTimePicker::widget([
								'id' => 'fecha_final_ot',
								'name' => 'fecha_final_ot',
								'value' => $datos['fecha_fin'],
								// 'removeButton' => false,
								'pickerButton' => false,
								// 'pickerButton' => ['icon' => 'time'],
								'options' => ['placeholder' => 'Seleccione ...', 'autocomplete' => 'off'],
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
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</div>

					<?php 
						foreach($array_var_ctrl AS $id => $val){
							?>
								<div class = "col-md-2">
									<label id = "var_ctrl" name = "var_ctrl-<?=$id?>"><?=$val['variable_control']?></label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?php
										echo MaskedInput::widget([
											'name' => 'valor_var_actual-'.$id,
											'id' => 'valor_var_actual-'.$id,
											'options' => ['data-id' => 'valor_var_actual-'.$id, 'class' => 'form-control varctrl'],
											'clientOptions' => [
												'placeholder' => '',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
										]);
									?>
								</div>
							<?php
						}
					?>

					<div class="col-md-12 clearfix"><br/></div>

					<div class="col-md-12 clearfix">
						<!-- Nav tabs -->
						<ul class="nav nav-tabs">
							<li class="active"><a href="#empleadosot" data-toggle="tab"><label>Empleados</label></a></li>
							<li><a href="#partesot" data-toggle="tab"><label>Partes</label></a></li>
							<li><a href="#herramientasot" data-toggle="tab"><label>Herramientas</label></a></li>
							<!--li><a href="#infocomplementariaot" data-toggle="tab"><label>Información Complementaria</label></a></li-->
						</ul>
						<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane active" id="empleadosot">
								<div id = "InformacionEmpleadosOt" name = "InformacionEmpleadosOt" class="row"></div>
								<div id = "AgregarEmpleadosOt" name = "AgregarEmpleadosOt" class="row">
									<?php
										echo Yii::$app->controller->renderPartial('AgregarEmpleadosOt', array(
											'lista_empleados' => $lista_general_empleados,
											'tiempo' => 'NO',
										));
									?>
								</div>
							</div>
							<div class="tab-pane" id="partesot">
								<div id = "InformacionPartesOt" name = "InformacionPartesOt" class="row"></div>
								<div id = "AgregarPartesOt" name = "AgregarPartesOt" class="row">
									<?php
										echo Yii::$app->controller->renderPartial('AgregarPartesOt', array(
											'lista_partes' => $lista_general_partes,
										));
									?>
								</div>
							</div>
							<div class="tab-pane" id="herramientasot">
								<div id = "InformacionHerramientasOt" name = "InformacionHerramientasOt" class="row"></div>
								<div id = "AgregarHerramientasOt" name = "AgregarHerramientasOt" class="row">
									<?php
										echo Yii::$app->controller->renderPartial('AgregarHerramientasOt', array(
											'lista_herramientas' => $lista_general_herramientas,
										));
									?>
								</div>
							</div>
							<!--
							<div class="tab-pane" id="infocomplementariaot">
								<div id = "InformacionComplementariaOt" name = "InformacionComplementariaOt" class="row"></div>
							</div>
							-->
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
	$(function() {
		$('#CheckboxAllTarea').change(function (e) {
			$(".CheckboxTarea").prop('checked', $(this).prop("checked"));
		});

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
	});

	function guardarOT(){
		$btn = $('btnGuardarOT').button('loading');
			$('#loading').removeClass('hide');	
		data = [];
		if($("#listatareasplaneacionmasivo .CheckboxTarea:checked").length == 0){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione por lo menos una tarea para planear.</label>';          
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo_msj, data);return false;
		}

		var data = [];
		var array_empleados_ot = [];
		$("#TbEmpleadosOT > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['tiempo_planeacion'] = $('#tiempo_planeacion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_planeacion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_planeacion']:0;
			}
			
			if(proceso == 'programacion'){
				array_aux['tiempo_programacion'] = $('#tiempo_programacion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_programacion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_programacion']:0;
			}

			if(proceso == 'ejecucion'){
				array_aux['tiempo_ejecucion'] = $('#tiempo_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_ejecucion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['tiempo_cierre'] = $('#tiempo_cierre_ot_'+this.id).val();
			}else{
				array_aux['tiempo_cierre'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_cierre']:0;
			}
			
			array_aux['aprobado'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_empleados_agregados_ot[this.id]['proceso']?lista_empleados_agregados_ot[this.id]['proceso']:proceso;
			array_empleados_ot[this.id] = array_aux;
		});
		// Capturar nuevos empleados para asociar a la tarea
		for(var e = 0; e < <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_empleado_ot-'+e).val()){
				// Verificar que no este incluido en la tabla del bloque tarea
				if(array_empleados_ot[$('#id_empleado_ot-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>El empleado <em class = "text-danger">'+$("#id_empleado_ot-"+e+" option:selected" ).text()+'</em> ya está asignado a la orden de trabajo.</label>';
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo_msj, data);return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['tiempo_planeacion'] = (proceso == 'planeacion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_programacion'] = (proceso == 'programacion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_ejecucion'] = (proceso == 'ejecucion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_cierre'] = (proceso == 'cierre')?$('#tiempo_ot-'+e).val():'0.00';

					if(typeof lista_empleados_agregados_ot !== "undefined" && lista_empleados_agregados_ot[$('#id_empleado_ot-'+e).val()]){
						array_aux['aprobado'] = lista_empleados_agregados_ot[$('#id_empleado_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_empleados_ot[$('#id_empleado_ot-'+e).val()] = array_aux;
				}
			}
		}

		var array_partes_ot = [];
		$("#TbPartesOT > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_ot_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_partes_agregadas_ot[this.id]['proceso']?lista_partes_agregadas_ot[this.id]['proceso']:proceso;
			array_partes_ot[this.id] = array_aux;
		});
		for(var e = 0; e < <?=Yii::$app->params['partesxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_parte_ot-'+e).val()){
				if(array_partes_ot[$('#id_parte_ot-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_parte_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la orden de trabajo.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo_msj, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad_ot-'+e).val():'0';	

					if(typeof lista_partes_agregadas_ot !== "undefined" && lista_partes_agregadas_ot[$('#id_empleado_ot-'+e).val()]){
						array_aux['aprobado'] = lista_partes_agregadas_ot[$('#id_empleado_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_partes_ot[$('#id_parte_ot-'+e).val()] = array_aux;
				}
			}
		}

		var array_herramientas_ot = [];
		$("#TbHerramientasOT > tbody > tr").each(function(){
			var array_aux = [];

			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_ot_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_herramientas_agregadas_ot[this.id]['proceso']?lista_herramientas_agregadas_ot[this.id]['proceso']:proceso;
			array_herramientas_ot[this.id] = array_aux;
		});
		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta_ot-'+e).val()){
				if(array_herramientas_ot[$('#id_herramienta_ot-'+e).val()]) {
					// console.log("is in array "+$('#id_parte-'+e).val());
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La herramienta <em class = "text-danger">'+$("#id_herramienta_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo_msj, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidadH_ot-'+e).val():'0';	

					if(typeof lista_herramientas_agregadas_ot !== "undefined" && lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}	

					array_herramientas_ot[$('#id_herramienta_ot-'+e).val()] = array_aux;
				}
			}
		}


		var array_complementaria_ot = [];
		$("div#InformacionComplementariaOt").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_complementaria_ot[array_complementaria_ot.length] = $(this).attr('id').replace('_ot','')+' => '+$(this).val();
		});

		var array_data = array_empleados_ot;
		var array_empleados_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_empleados_ot[array_empleados_ot.length] = index+';'+value.tiempo_planeacion+';'+value.tiempo_programacion+';'+value.tiempo_ejecucion+';'+value.tiempo_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = Object.assign({}, array_partes_ot);
		var array_partes_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_partes_ot[array_partes_ot.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = array_herramientas_ot;
		var array_herramientas_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_herramientas_ot[array_herramientas_ot.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});
		

		// console.log('lista_empleados_agregados_ot', lista_empleados_agregados_ot);
		// console.log('lista_partes_agregadas_ot', lista_partes_agregadas_ot);
		// console.log('lista_herramientas_agregadas_ot', lista_herramientas_agregadas_ot);

		// Validar fechas y variable de control tarea
		var valido = 'S';
		$(".InformacionOrden input").each(function(){
			if(!$(this).val()){
				$("#loading").addClass("hide");
				data['success'] = 0;
				data['msg'] = '<label>Las fechas para la orden de trabajo son datos obligatorios.</label>';
				$btn.button('reset');
				valido = 'N';
			}
		});

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_ot').val(), $('#fecha_final_ot').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_ot').val()+'</em> para la orden de trabajo, es menor a la fecha inicio <em>('+$('#fecha_inicio_ot').val()+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo_msj, data);return false;
		}

		$(".varctrl").each(function(){
			if(!$(this).val()){
				data['msg'] = '<label>el valor variable de control para las tareas el obligatorio.</label>';
				valido = 'N';
			}
		});

		// Validar información didigtada que se desea asignar
		// console.log('array_tarea', array_tarea);
		// console.log('fecha_inicio_ot digitado: ', $('#fecha_inicio_ot').val());
		$(".varctrl").each(function(e){
			var id_variable_digitada = $(this).attr('id').replace('valor_var_actual-','');
			var valor_variable_digitada = $(this).val().replace(/,/g, '');
			// console.log('id variable digitado: ', id_variable_digitada);
			// console.log('valor variable digitado: ', valor_variable_digitada);
			$.each(array_tarea, function( index_tar, value_tar ) {
				// console.log('valor ultima_ejecucion: ', value_tar.ultima_ejecucion.valor_variable);
				// console.log('id_variable_control: ', value_tar.id_variable_control);
				// console.log('fecha ultima_ejecucion: ', value_tar.ultima_ejecucion.fecha_fin);

				// Si valor variable digitado es menor al valor de la última ejecución
				if(id_variable_digitada == value_tar.id_variable_control && 
					parseFloat(valor_variable_digitada) < parseFloat(value_tar.ultima_ejecucion.valor_variable)
				){
					data['msg'] = '<label>El valor variable de control para la tarea <em>"'+value_tar.nombre_tarea+'"</em> es menor a la última ejecución<em>('+value_tar.ultima_ejecucion.valor_variable+')</em>.</label>';
					valido = 'N';
				}

				if(id_variable_digitada == value_tar.id_variable_control && 
					diasEntreFechas(value_tar.ultima_ejecucion.fecha_fin, $('#fecha_inicio_ot').val())<0
				){
					data['msg'] = '<label>La fecha inicio <em>'+$('#fecha_inicio_ot').val()+'</em> para la tarea <em>"'+value_tar.nombre_tarea+'"</em> es menor a la última ejecución <em>('+value_tar.ultima_ejecucion.fecha_fin+')</em>.</label>';
					valido = 'N';
				}
			});
		});

		if(array_empleados_ot.length == 0){
			valido = 'N';
			data['msg'] = '<label>Se debe asignar minímo un empleado a la orden de trabajo.</label>';
		}

		if(valido == 'N'){
			$("#loading").addClass("hide");
			data['success'] = 0;
			$btn.button('reset');
			lanzaRespuesta(titulo_msj, data);return false;
		}

		setTimeout(function(){ guardar($btn, $('#fecha_inicio_ot').val(), $('#fecha_final_ot').val(), '', '', 'TAREA', array_empleados_ot, array_partes_ot, array_herramientas_ot, array_complementaria_ot) }, 3);
	}

	function guardar($btn, fecha_inicio, fecha_final, id_variable, valor_variable, bloque, array_empleados = null, array_partes = null, array_herramientas = null, array_complementaria = null){
		// console.log('array_empleados', array_empleados);
		// console.log('array_partes', array_partes);
		// console.log('array_herramientas', array_herramientas);
		// console.log('array_complementaria', array_complementaria);
		// return false;

		var array_tareas = [];
		$(".CheckboxTarea").each(function() {
			if($(this).is(':checked')) {
				array_tareas[array_tareas.length] = this.id;
			}
		});

		var array_variable = [];
		$(".varctrl").each(function(e){
			// console.log($(this).attr('id').replace('valor_var_actual-',''));
			if($(this).attr('id').replace('valor_var_actual-','')){
				array_variable[e] = $(this).attr('id').replace('valor_var_actual-','')+';'+$(this).val().replace(/,/g, '');
			}
		});

		var data_file = new FormData();
		data_file.append('proceso', proceso);
		data_file.append('bloque', bloque);
		data_file.append('id_orden_trabajo', <?=$id_orden_trabajo?>);
		data_file.append('fecha_inicio', fecha_inicio);
		data_file.append('fecha_final', fecha_final);
		data_file.append('array_variable', array_variable);

		data_file.append('array_tareas', array_tareas);
		data_file.append('array_empleados', array_empleados);
		data_file.append('array_partes', array_partes.join('<||>'));
		data_file.append('array_herramientas', array_herramientas);
		data_file.append('array_complementaria', array_complementaria.join('<||>'));

		// Guardar información
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardarmasivainformaciontarea'?>',
			type: 'post',
			async: false,
			dataType: "json",
			cache: false,
            contentType: false,
            processData: false,
			data : data_file,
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
	}
</script>