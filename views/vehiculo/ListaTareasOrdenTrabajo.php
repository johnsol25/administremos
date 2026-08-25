<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
// use yii\widgets\DetailView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use yii\bootstrap\Modal;

// echo "<pre>";print_r($array_tarea); die;
// echo "<pre>";print_r($permisos);die;
// echo "<pre>";print_r($proceso);die;
?>
<style type="text/css">
#listatareascierremasivo thead,
#listatareascierremasivo thead table
{
	color: #039;
	background: #FAFAFA;
}
</style>
<?php
    // Modal::begin([
        // 'header'=>'',
        // 'footer'=>'',
        // 'id'=>'myModal',
        // 'size'=>'modal-xs',
        // 'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    // ]);
    // Modal::end();
	
	$ancho_tablas_internas = '350px';
?>

<body>
	<div class="col-md-12 text-center"><h3><label>Lista tareas orden de trabajo # <?=$id_orden_trabajo?></label></h3></div>
	<div class="row"><hr/></div>
	<div class="col-md-12 table-responsive">
		<table id = "listatareascierremasivo" class="table table-bordered">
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

						?>
							<tr>
								<td class = "text-center">
									<?php if(!$msg_variable_control && !$msg_fecha_variable){?>
										<input type = 'checkbox' id = 'CheckboxTarea-<?=$id_tarea?>' class = 'CheckboxTarea' style = ''>
									<?php }?>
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
								<td class = "text-center"><label><?=$data['tiempo_caracterizacion']?></label></td>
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
										// echo "<pre>";print_r($data['empleados']);
										if($data['partes']){
											echo '<table class="table table-bordered" style ="width: <?=$ancho_tablas_internas?> !important">';
											foreach($data['partes'] AS $data_parte){
												echo '<tr>';
												echo '<td style ="width: 50% !important">'.$data_parte['nombre_parte'].'</td>';
												echo '<td class = "text-center">'.$data_parte['cantidad_planeacion'].'</td>';
												echo '<td class = "text-center">'.$data_parte['cantidad_programacion'].'</td>';
												echo '<td class = "text-center">'.$data_parte['cantidad_ejecucion'].'</td>';
												echo '<td class = "text-center">'.$data_parte['cantidad_cierre'].'</td>';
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
	<div class="col-md-12 clearfix"></div>
	<div id = "errorcierre" class="alert alert-danger hide col-md-12" role="alert"></div>
	<div class="col-md-12"><hr/></div>
	<div class="text-right">
		<label>
			<button type="button" class="btn btn-default" data-dismiss="modal" aria-hidden="true">Cancelar</button>
			<?php if($permisos[3]){?>
				<button type="button" class="btn btn-primary" onclick="cerrarAllTareas()" aria-hidden="true">Cerrar Tareas Marcadas</button>
			<?php }?>
		</label>
	</div>
</body>
<script type="text/javascript">
$(function() {
	$('#CheckboxAllTarea').change(function (e) {
		$(".CheckboxTarea").prop('checked', $(this).prop("checked"));
		$('#errorcierre').addClass('hide');
	});

	$('.CheckboxTarea').change(function(){
		$('#errorcierre').addClass('hide');
		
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

function cerrarAllTareas(){
	if($("#formato .CheckboxTarea:checked").length == 0){
		$('#errorcierre').html('<label><em>Error!</em> Seleccione por lo menos una tarea para cerrar.</label>');
		$('#errorcierre').removeClass('hide');
		return false;
	}
	
	var array_tareas = [];
	$(".CheckboxTarea").each(function() {
        if($(this).is(':checked')) {
			array_tareas[array_tareas.length] = this.id;
        }
	});

	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcierremultipletareasot'?>',
		type: 'post',
		dataType: "json",
		data: {
			'id_orden_trabajo': <?=$id_orden_trabajo?>,
			'id_tarea' : JSON.stringify(array_tareas),
			'proceso' : '<?=$proceso?>',
		},
		success: function (data) {
			if(data.success == 0){
				$('#errorcierre').html('<label><em>Error!</em> '+data.msg+'</label>');
				$('#errorcierre').removeClass('hide');
			}else{
				$('#formato').modal('hide');
				lanzaRespuesta('APROBACIÓN SOLICITUDES', data);	
				$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');	
			}
		}
	});
}
</script>