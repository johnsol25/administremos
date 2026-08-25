<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
// echo "<pre>";print_r($permisos);die;
// echo "<pre>";print_r($datos);die;
?>
<style type="text/css">
	#lineaFirma {
	    display: block;
	    height: 1px;
	    border: 0;
	    border-top: 1px solid #000;
	    margin: 0px 13px;
	}
	
	#formatoSolicitud #Ttareas .logoSigman{
		width: 200px;
		height: 70px;
		background: #FFFFFF;
		border-radius: 2px;
		position: relative;
		top: 4px;
		padding: 1px 1px;
	}
	
	#formatoSolicitud .table-bordered,
	#formatoSolicitud .table-bordered > tbody > tr > td, 
	#formatoSolicitud .table-bordered > tbody > tr > th, 
	#formatoSolicitud .table-bordered > tfoot > tr > td, 
	#formatoSolicitud .table-bordered > tfoot > tr > th, 
	#formatoSolicitud .table-bordered > thead > tr > td, 
	#formatoSolicitud .table-bordered > thead > tr > th {
	    border: 1px solid #6e6e6e !important;
	}

	.contenedor-imagen {
		width: 200px;  /* Ancho del contenedor */
		height: 100px; /* Altura del contenedor */
		overflow: hidden; /* Ocultar partes de la imagen que se salen del contenedor */
	}

	.imagen-redimensionada {
		width: 100%;
		height: 100%;
		object-fit: cover; /* Puede ser cover, contain, etc. */
	}
</style>
<body>
<div class="text-right">
	<button type="button" onclick="imprimir()" class="btn btn-info"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<button type="button" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cerrar</button>
</div>
<br>
<div style="overflow-x:hidden;">
	<div id="formatoSolicitud">
		<div class="col-lg-12 col-md-12" style="overflow-x:auto;">
			<table id="Ttareas" class="table table-bordered">
				<tr>
					<td width="20%">
						<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
					</td>
					<td colspan="2"><h4><b>EMPRESA:</b>&nbsp;&nbsp;&nbsp;<?=Yii::$app->user->identity->empresa?></h4></td>
					<td class="text-center" width ="100px">
						<h4><label class = "text-center"><center><label><b>Orden trabajo #</b></label><br/> <span style="font-weight: bolder"><?=(isset($datos['id_solicitud_trabajo']))?$datos['id_solicitud_trabajo']:$datos['id_orden_trabajo']?></span></center></label></h4>
					</td>
				</tr>

				<tr>
					<td colspan=""><label>Fecha Inicio Ot</label></td><td><label><?=(isset($datos['fecha_inicio']))?$datos['fecha_inicio']:$datos['fecha_inicio']?></label></td>
					<td colspan=""><label>Estado Ot</label></td><td><label><?=$datos['estado']?></label></td>
				</tr>

				<tr>
					<td colspan=""><label>Fecha Fin Ot</label></td><td><label><?=(isset($datos['fecha_fin']))?$datos['fecha_fin']:$datos['fecha_fin']?></label></td>
					<td colspan=""><label>Tiempo plan/Ejec M.O. Ot</label></td><td><label><?=$datos['tiempo']?$datos['tiempo']:$datos['tiempo_ot']?></label></td>
				</tr>

				<tr>
					<td colspan="4">
						<table id="tareas" class="table table-bordered table-striped">
							<thead>
								<tr><th class='text-center' colspan="10">TAREAS</th></tr>
								<tr>
									<th style = "width: 1% !important" class='text-center'><label>Id Tarea</label></th>
									<th style = "width: 30% !important" class='text-center'><label>Tarea</label></th>
									<th style = "width: 1% !important" class='text-center'><label>Nro Ejec.</label></th>
									<th style = "width: 5% !important" class='text-center'><label>Zona Maq.</label></th>
									<th style = "width: 5% !important" class='text-center'><label>Activo</label></th>
									<!--th style = "width: 1% !important" class='text-center'><label>Tiempo Caract.</label></th-->
									<th style = "width: 1% !important" class='text-center'><label>Variable</label></th>
									<th style = "width: 15% !important" class='text-center'><label>Vlr. Variable Plan</label></th>
									<th style = "width: 15% !important" class='text-center'><label>Vlr. Variable Ejec.</label></th>
									<th style = "width: 10% !important" class='text-center'><label>Tipo Seg. Compon.</label></th>
									<th style = "width: 20% !important" class='text-center'><label>Observación</label></th>
								</tr>
							</thead>
							<tbody style=''>
							<?php
								$array_estados_tarea = [];
								foreach ($datos['tareas'] AS $value) {
									$array_estados_tarea[$value['id_tarea']] = $value['id_estado_tarea'];
									echo "<tr>";
									echo "<td class='text-center'>".$value['id_tarea']."</td>";
									echo "<td class='text-left'>";
										echo $value['nombre'];
										echo "<br/><br/><div id = 'divTareasHijas'>";
											if($value['array_tareas_hijas']){
												// echo "<pre> array_tareas_hijas : ";print_r($value['array_tareas_hijas']);		
												foreach($value['array_tareas_hijas'] AS $tarea){
													echo "<small>";
														$icono = "<span style = 'font-size: 9px !important;'>► </span>";
														$nbsp = '';
														foreach(explode('<||>',$tarea) AS $data1){
															echo "<div>$nbsp".$icono.$data1."</div>";
															$icono = "<span style = 'font-size: 9px !important;'>▸</span>";
															$nbsp = $nbsp.'&nbsp;';
														}
													echo "</small>";
													echo "<div style = 'border-bottom: 1px solid #e0e0e0;width: 100%;height: 0px'></div>";
													echo "<div style = 'width: 100%;height: 3px'></div>";
												}
											}
										echo "</div>";
									echo "</td>";
									echo "<td class='text-center'>".$value['nro_ejecuciones']."</td>";
									echo "<td width=''>".$value['zona_maquina']."</td>";
									echo "<td width='' class='text-center'><u><b>".$value['activo']."</b></u></td>";
									// echo "<td class='text-center'>".$value['tiempo_caracterizacion']."</td>";
									echo "<td width='' class='text-center'>".$value['variable']."</td>";
									
									if(!isset($permisos[68]) && $value['id_estado_tarea'] != Yii::$app->params["estado_cierre"])
										echo "<td class='text-center' class='text-center'>0</td>";
									else
										echo "<td class='text-center' class='text-center'>".$value['valor_variable']."</td>";

									if($array_estados_tarea[$value['id_tarea']?$value['id_tarea']:'OT'] == Yii::$app->params['estado_cierre'])
										echo "<td class='text-center' class='text-center'>".$value['valor_variable']."</td>";
									else
										echo "<td width=''></td>";

									echo "<td width='' class='text-center'>".$value['tipo_seguridad']."</td>";
									echo "<td width=''>".$value['observacion']."</td>";
									echo "</tr>";
								}
								?>
							</tbody>
						</table>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<table id="tareas" class="table table-bordered table-striped">
							<thead>
								<tr><th class='text-center' colspan="10">EMPLEADOS</th></tr>
								<tr class='text-center'>
									<th style = "width: 1% !important" class='text-center'><label>Id Tarea</label></th>
									<th style = "width: 20% !important" class='text-center'><label>Empleado</label></th>
									<th style = "width: 10% !important" class='text-center'><label>Fecha y Hora Ini.</label></th>
									<th style = "width: 10% !important" class='text-center'><label>Fecha y Hora Fin</label></th>
									<!--th style = "width: 5% !important" class='text-center'><label>Tiempo Plan.</label></th-->
									<th style = "width: 13% !important" class='text-center'><label>Fecha y Hora Ini. Ejec.</label></th>
									<th style = "width: 13% !important" class='text-center'><label>Fecha y Hora Fin Ejec.</label></th>
									<th style = "width: 10% !important" class='text-center'><label>Tiempo Ejec.</label></th>
									<th style = "width: 5% !important" class='text-center'><label>Tarea Ejecut.</label><br/></th>
									<th style = "width: 15% !important" class='text-center'><label>Firma</label><br/></th>
								</tr>
							</thead>
							<tbody style=''>
							<?php
								if($datos['empleados']){
									foreach ($datos['empleados'] AS $value) {
										// echo "<pre>";print_r($value);
										echo "<tr>";
										echo "<td width='' class='text-center'>".$value['id_tarea']."</td>";
										echo "<td width=''>".$value['nombre']."</td>";
										echo "<td width='' class='text-center'>".$value['fecha_inicio']."</td>";
										echo "<td width='' class='text-center'>".$value['fecha_fin']."</td>";
										// echo "<td width='' class='text-center'>".$value['tiempo_planeacion']."</td>";
										echo "<td width='' cellspacing='0' cellpadding='0' class='text-center'>";
											if($value['fecha_inicio_cierre']){
												echo $value['fecha_inicio_cierre'];
											}else{
												?>
													<table width = "100%" border = '0' class ="text-left">
														<tr style = "font-size: 10px;color: #e0e0e0;"><td style = "border-bottom: 1px solid #e0e0e0;">F:</td></tr>
														<tr style = "font-size: 10px;color: #e0e0e0;"><td>H:</d></tr>
													</table>
												<?php
											}
										echo "</td>";
										echo "<td width='' cellspacing='0' cellpadding='0' class='text-center'>";
											if($value['fecha_fin_cierre']){
												echo $value['fecha_fin_cierre'];
											}else{
												?>
													<table width = "100%" border = '0' class ="text-left">
														<tr style = "font-size: 10px;color: #e0e0e0;"><td style = "border-bottom: 1px solid #e0e0e0;">F:</td></tr>
														<tr style = "font-size: 10px;color: #e0e0e0;"><td style = "">H:</d></tr>
													</table>
												<?php
											}
										echo "</td>";
										echo "<td width='border-bottom: 1px solid #CCC' class='text-left'>".$value['tiempo_cierre']."</td>";
										?>
										<td width = '' cellspacing='0' cellpadding='0'>
											<table width = "100%" border = '0' class ="text-center">
												<?php
												if($array_estados_tarea[$value['id_tarea']] == Yii::$app->params['estado_cierre'] ||
												  ($value['id_tarea'] == null && $value['id_estado_tarea'] == Yii::$app->params['estado_cierre'])
												){?>
													<tr style = "font-size: 12px"><td width="100%">SI</td></tr>
												<?php }else{?>
													<tr style = "color: #CCC; font-size: 12px"><td width="50%">SI</td><td width="50%">NO</td></tr>
												<?php }?>
											</table>
										</td>
										<td width=''></td>
										<?php
										echo "</tr>";
									}
								}else{
									echo "<tr>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "</tr>";
								}
								?>
							</tbody>
						</table>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<table id="tareas" class="table table-bordered table-striped">
							<thead>
								<tr><th class='text-center' colspan="5">PARTES</th></tr>
								<tr class='text-center'>
									<th width='10%' class='text-center'><label>Id Tarea</label></th>
									<th width='40%' class='text-center'><label>Parte</label></th>
									<th width='10%' class='text-center'><label>Unidad Medida</label></th>
									<th width='10%' class='text-center'><label>Cantidad Planeada</label></th>
									<th width='10%' class='text-center'><label>Cantidad Ejecutada</label></th>
								</tr>
							</thead>
							<tbody style=''>
							<?php
							if($datos['partes']){
								foreach ($datos['partes'] AS $value) {
									echo "<tr>";
									echo "<td width=''>".$value['id_tarea']."</td>";
									echo "<td width=''>".$value['nombre']."</td>";
									echo "<td width='' class='text-center'>".$value['unidad_medida']."</td>";									
									echo "<td width='' class='text-center'>".$value['cantidad_planeacion']."</td>";
									if($array_estados_tarea[$value['id_tarea']] == Yii::$app->params['estado_cierre'] ||
									  ($value['id_tarea'] == null && $value['id_estado_tarea'] == Yii::$app->params['estado_cierre'])
									)
										echo "<td width='' class='text-center'>".$value['cantidad_cierre']."</td>";
									else
										echo "<td width='' class='text-center'></td>";
									
									echo "</tr>";
								}
							}else{
								echo "<tr>";
								echo "<td width=''>&nbsp</td>";
								echo "<td width=''>&nbsp</td>";
								echo "<td width=''>&nbsp</td>";
								echo "<td width=''>&nbsp</td>";
								echo "<td width=''>&nbsp</td>";
								echo "</tr>";
							}
							?>
							</tbody>
						</table>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<table id="tareas" class="table table-bordered table-striped">
							<thead>
								<tr><th class='text-center' colspan="5">HERRAMIENTAS</th></tr>
								<tr class='text-center'>
									<th width='10%' class='text-center'><label>Id Tarea</label></th>
									<th width='40%' class='text-center'><label>Herramienta</label></th>
									<th width='10%' class='text-center'><label>Unidad Medida</label></th>
									<th width='10%' class='text-center'><label>Cantidad Planeada</label></th>
									<th width='10%' class='text-center'><label>Cantidad Ejecutada</label></th>
								</tr>
							</thead>
							<tbody style=''>
							<?php
								if($datos['herramientas']){
									foreach ($datos['herramientas'] AS $value) {
										echo "<tr>";
										echo "<td width=''>".$value['id_tarea']."</td>";
										echo "<td width=''>".$value['nombre']."</td>";
										echo "<td width='' class='text-center'>".$value['unidad_medida']."</td>";
										echo "<td width='' class='text-center'>".$value['cantidad_planeacion']."</td>";

										if($array_estados_tarea[$value['id_tarea']] == Yii::$app->params['estado_cierre'] ||
										  ($value['id_tarea'] == null && $value['id_estado_tarea'] == Yii::$app->params['estado_cierre'])
										)
											echo "<td width='' class='text-center'>".$value['cantidad_cierre']."</td>";
										else
											echo "<td width='' class='text-center'></td>";

										echo "</tr>";
									}
								}else{
									echo "<tr>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "<td width=''>&nbsp</td>";
									echo "</tr>";
								}
								?>
							</tbody>
						</table>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<div class = "col-md-6">	
							<table id="tareas" class="table table-bordered table-striped">
								<thead>
									<tr>
										<th class='text-center' colspan="2">PLAN TRABAJO</th>
									</tr>
									<tr class='text-center'>
										<th width='10%' class='text-center'><label>Id Tarea</label></th>
										<th width='40%' class='text-center'><label>Nombre</label></th>
									</tr>
								</thead>
								<tbody style=''>
									<?php
										if($datos['plan_trabajo']){
											foreach ($datos['plan_trabajo'] AS $value) {
												echo "<tr>";
												echo "<td width=''>".$value['id_tarea']."</td>";
												echo "<td width=''>".$value['nombre']."</td>";
												echo "</tr>";
											}
										}else{
											echo "<tr>";
											echo "<td width=''>&nbsp</td>";
											echo "<td width=''>&nbsp</td>";
											echo "</tr>";
										}
									?>
								</tbody>
							</table>
						</div>

						<div class = "col-md-6">	
							<table id="tareas" class="table table-bordered table-striped">
								<thead>
									<tr><th class='text-center' colspan="2">PERMISO TRABAJOS</th></tr>
									<tr class='text-center'>
										<th width='10%' class='text-center'><label>Id Tarea</label></th>
										<th width='40%' class='text-center'><label>Nombre</label></th>
									</tr>
								</thead>
								<tbody style=''>
									<?php
										if($datos['permiso_trabajo']){
											foreach ($datos['permiso_trabajo'] AS $value) {
												echo "<tr>";
												echo "<td width=''>".$value['id_tarea']."</td>";
												echo "<td width=''>".$value['nombre']."</td>";
												echo "</tr>";
											}
										}else{
											echo "<tr>";
												echo "<td width=''>&nbsp</td>";
												echo "<td width=''>&nbsp</td>";
											echo "</tr>";
										}
									?>
								</tbody>
							</table>
						</div>

					</td>
				</tr>

				<tr>
					<td colspan="4"><label><b>OBSERVACIONES Y/O PENDIENTES:</b></label><br/>
						<div class = "col-md-12">
							<?php if($datos['id_solicitud_infomante']){?>
								<label>Número orden trabajo infomante #<?=$datos['id_solicitud_infomante']?></label><br/><br/><br/>
							<?php }?>
							<?=$datos['observacion']?>
						</div>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<table id="responsables" width="100%" border="0" style="font-size: 0.9em;text-align: center;">
							<tr>
								<td style="text-align: center;">
								<center>
									<br/>
									<div class="contenedor-imagen">
										<?php if($datos['responsables']['data_empleado_lider']['firma']){ ?>
											<img id = "Imgfirma" src="data:image/png;base64,<?=$datos['responsables']['data_empleado_lider']['firma']?>" style = "" class="imagen-redimensionada" alt="FIRMA">
										<?php } ?>
									</div>
									<p style = "color: #000;height: 1px;">__________________________________________________________________</p>
									<b><em><?=$datos['responsables']['data_empleado_lider']['nombre']?></em></b>
									<label><b>Nombre y firma técnico de mantenimiento lider</b></label>
								</center>
								</td>

								<td style="text-align: center;">
									<center>
										<br/>
										<div class="contenedor-imagen">
											<?php if($datos['responsables']['data_empleado_responsable']['firma']){ ?>
												<img id = "Imgfirma" src="data:image/png;base64,<?=$datos['responsables']['data_empleado_responsable']['firma']?>" style = "" class="imagen-redimensionada" alt="FIRMA">
											<?php } ?>
										</div>
										<p style = "color: #000;height: 1px;">__________________________________________________________________</p>
										<b><em><?=$datos['responsables']['data_empleado_responsable']['nombre']?></em></b>
									<label><b>Nombre y firma responsable </b></label>
									</center>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>

			<div class="text-center">
				<?php
					// echo "<pre>";print_r($datos['soporte_tareas']);
					if(isset($datos['soporte_tareas']) && count($datos['soporte_tareas']) > 0){
						echo'<hr/><h4><b>EVIDENCIAS CARGADAS A LAS TAREAS</b></h4>';
						foreach ($datos['soporte_tareas'] AS $key => $value) {
							// echo "<pre>";print_r($value);
							echo "<p style='font-size: calc(".Yii::$app->params['tamanio_letra_tabla'].") !important;text-transform: ".Yii::$app->params['tipo_letra']."'><u><em>Evidencias Tarea $key</em></u></p>";
							foreach ($value AS $key2 => $value2) {
								if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/soportesot/'.$value2)){
									if(strtolower(pathinfo($value2, PATHINFO_EXTENSION)) == 'pdf'){
										echo "<h4 class = 'nota_visor_pdf'>
											<span class='label label-warning'>
												ÉSTE DOCUMENTO SE DEBE IMPRIMIR DESDE ACA EN EL ICONO
												<span class='glyphicon glyphicon-print' style='font-size: calc(".Yii::$app->params['tamanio_letra_tabla']." + 0.3em) !important;'></span>
											</span>
										</h4>";
										echo '<embed id="visor_pdf" type="application/pdf" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$value2.'" style="height: 450px; width: 100%"/>';
									}else{
										echo '<img style="width: 50%; size: 300px" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$value2.'"><hr>';
									}
								}
							}
						}
					}
				?>
			</div>

			<div class="text-center">
				<?php
					if(isset($datos['documentos']) && count($datos['documentos']) > 0){
						echo'<h4><b>DOCUMENTOS AGREGADOS A LA ORDEN</b></h4>';
						foreach ($datos['documentos'] as $key => $value) {
							if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/soportesot/'.$value['nombre'])){
								if(strtolower(pathinfo($value['nombre'], PATHINFO_EXTENSION)) == 'pdf'){
									echo "<h4 class = 'nota_visor_pdf'>
										<span class='label label-warning'>
											ÉSTE DOCUMENTO SE DEBE IMPRIMIR DESDE ACA EN EL ICONO
											<span class='glyphicon glyphicon-print' style='font-size: calc(".Yii::$app->params['tamanio_letra_tabla']." + 0.3em) !important;'></span>
										</span>
									</h4>";
									echo '<embed id="visor_pdf" type="application/pdf" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$value['nombre'].'" style="height: 450px; width: 100%"/>';
								}else{
									echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$value['nombre'].'"><hr>';
								}
							}else{
								if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/mantosexternos/'.$value['nombre'])){
									if(strtolower(pathinfo($value['nombre'], PATHINFO_EXTENSION)) == 'pdf'){
										echo "<h4 class = 'nota_visor_pdf'>
											<span class='label label-warning'>
												ÉSTE DOCUMENTO SE DEBE IMPRIMIR DESDE ACA EN EL ICONO
												<span class='glyphicon glyphicon-print' style='font-size: calc(".Yii::$app->params['tamanio_letra_tabla']." + 0.3em) !important;'></span>
											</span>
										</h4>";
										echo '<embed id="visor_pdf" type="application/pdf" src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternos/'.$value['nombre'].'" style="height: 450px; width: 100%"/>';
									}else{
										echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternos/'.$value['nombre'].'"><hr>';
									}
								}
							}
						}
					}
				?>
			</div>
		</div>
	</div>

	<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</div>
</body>
<script type="text/javascript">
	$(function() {

	});

	function imprimir(){
		$('body').append('<div id="divImpresion">'+$("#formatoSolicitud").html()+'</div>');

		$("#divImpresion #Ttareas").css('font-size','0.65em');
		$("#divImpresion #tareas tbody").css('height','100%').css('overflow-y','hidden');
		$("#divImpresion #Ttareas").css('text-transform','<?=Yii::$app->params["tipo_letra"]?>');
		$("#divImpresion #tareas").css('width','100%');

		$('#divImpresion #tareas thead th').removeAttr("width");
		$('#divImpresion #tareas tbody td').removeAttr("width");
		$('#divImpresion #tareas tbody').css('display','');
		// $("#divImpresion #Ttareas").css('font-size','<?=Yii::$app->params["tamanio_letra_tabla"]?>');
		// $('#divImpresion #tareas thead th').attr('width','50%');
		// $('#divImpresion #tareas tbody td').attr('width','50%');
		$("#divImpresion #tareas #ejecucion").css('text-align','center');

		var contenido = document.getElementById('divImpresion').innerHTML;
		var ventimp = window.open(' ','popimpr');

		ventimp.document.open();
		ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
		ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
		ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
		ventimp.document.write('<head>');
		ventimp.document.write('<style type="text/css">body{ margin: 0px; position: absolute; width: 100%;}');
		ventimp.document.write('.table-bordered,.table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {border: 1px solid #000 !important; border-collapse: collapse;}');

		ventimp.document.write('.contenedor-imagen {width: 200px; height: 100px; overflow: hidden;}');
		ventimp.document.write('.imagen-redimensionada {width: 100%;height: 100%;object-fit: cover;}');
		ventimp.document.write('.nota_visor_pdf{display: none;}');

		ventimp.document.write('</style>');
		ventimp.document.write('</head><body><center>');
		ventimp.document.write(contenido);
		ventimp.document.write('</center></body></html>');
		ventimp.document.close();
		ventimp.print();
		ventimp.close();
	}
</script>