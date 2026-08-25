<?php

// echo "<pre>";print_r($model);
// echo "<pre>";print_r($array_documento);die;
?>
<style type="text/css">
	body{
		font-size: 1em;
	}
	table#encabezado{
		border-top: 1px solid #000;
		border-left: 1px solid #000;
		border-right: 1px solid #000;
		border-bottom: 1px #000;
		padding: 0px;
	}
	table#activo{
		border-top: 2px solid #CCC; 
		border-left: 2px solid #CCC;
		border-right: 2px solid #CCC;
		border-bottom: 2px solid #CCC;
		padding: 5px;
	}
	.documento{
		/*width: 620px;*/
		width: 95%;
		height: auto;
	}
	td{
		vertical-align: text-top;
		height: auto;
	}
	label{
		text-transform: uppercase;
	}
	#foto{
		width:180px;
		height: 180px;
	}
</style>
<body>
		<?php
			if(isset(Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_empleado'])){
		?>
			<table id="encabezado" name="encabezado" width="100%" border="1" cellspacing="0" cellpadding="0">
				<tr>
					<th rowspan="4" style="width: 10%">
						<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
					</th>
					<th style="width: 70%" bgcolor="#ccc">FORMATO</th>
					<th colspan="2"  bgcolor="#ccc" style="width: 20%">
						<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_empleado']['codigo']?>
					</th>
				</tr>
				<tr>
					<th rowspan="3"><h4><center>HOJA DE VIDA <?=strtoupper($model['nombre'])?>  <?=strtoupper($model['apellido'])?></center></h4></th>
					<th align="left" bgcolor="#ccc"><label>VERSIÓN</label></th>
					<th style="width: 50px">
						<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_empleado']['version']?>
					</th>
				</tr>
				<tr>
					<th align="left" bgcolor="#ccc"><label>FECHA</label></th>
					<th>
						<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_empleado']['fecha']?>
					</th>
				</tr>
				<tr>
					<th align="left" bgcolor="#ccc"><label>PÁGINA</label>
					</th>
					<th>
						<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_empleado']['pagina']?>
					</th>
				</tr>
			</table>
		<?php
			}
		?>

		<table id="activo" width="100%">
		<tr>
			<?php
				$foto = Yii::$app->request->BaseUrl.'/img/application/sinfoto.png';
				if(!empty($model['foto'])){
					$foto = Yii::$app->request->BaseUrl.'/uploads/empleados/'.$model['foto'];
				}//exit($foto);
			?>
			<td rowspan="5"><img id="foto" src="<?=$foto?>"></td>
			<td><label><b>Código</b><br><?=$model['codigo']?></label></td>
			<td><label><b>Tipo Identificación</b><br><?=$model['tipo_identificacion']?></label></td>
			<td><label><b>Nro Identificación</b><br><?=$model['nro_identificacion']?></label></td>
		</tr>
		<tr>
			<td><label><b>Nombres</b><br><?=$model['nombre']?></label></td>
			<td colspan="2"><label><b>Apellidos</b><br><?=$model['apellido']?></label></td>
		</tr>
		<tr>
			<td><label><b>Cargo</b><br><?=$cargo?></label></td>
			<td colspan="2"><label><b>Oficio</b><br><?=$oficio?></label></td>
		</tr>
		<tr>
			<td><label><b>Género</b><br><?=$array_genero[$model['id_genero']]?></label></td>
			<td colspan="2"><label><b>Fecha Nacimiento</b><br><?=$model['fecha_nacimiento']?></label></td>
		</tr>
		<tr>
			<td><label><b>Télefono</b><br><?=$model['telefono']?></label></td>
			<td><label><b>Dirección</b><br><?=$model['direccion']?></label></td>
			<td><label><b>Celular</b><br><?=$model['celular']?></label></td>
		</tr>
		<tr>
			<td><label><b>Correo Eléctronico</b><br><?=$model['correo_electronico']?></label></td>
			<td><label><b>Tipo Contrato</b><br><?=$array_tipo_contrato[$model['id_tipo_contrato']]?></label></td>
			<td><label><b>Grupo Trabajo</b><br><?=$array_grupo_trabajo[$model['id_grupo_trabajo']]?></td>
			<td><label><b>Años Experiencia</b><br><?=!empty($model['anios_experiencia_conduccion'])?$model['anios_experiencia_conduccion']:0?></label></td>
		</tr>
		<tr>
			<td><label><b>Fecha Ingreso</b><br><?=$model['fecha_ingreso']?></label></td>
			<td><label><b>Fecha Retiro</b><br><?=$model['fecha_retiro']?></label></td>
			<td><label><b>Estado</b><br><?=($model['activate']==1)?'Activo':'Inactivo'?></label></td>
			<td><label><b>Categoria Licencia</b><br><?=isset($array_categoria_licencia[$model['id_categoria_licencia']])?$array_categoria_licencia[$model['id_categoria_licencia']]:''?></label></td>			
		</tr>

		<?php
		$ultimo_registro = count($array_documento[1] ?? [])-1;
		if(isset($array_documento[1][$ultimo_registro]['nombre'])){?>
			<tr><td colspan="4"><hr/></td></tr>
			<tr>
				<td colspan="4"><label><b>Licencia conducción</b></label></td>
			</tr>
			<tr>
				<td colspan="4"><label><center style="color:red"><b>Fecha vencimiento <?=$array_documento[1][$ultimo_registro]['fecha_vencimiento']?></b></center></label></td>
			</tr>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($array_documento[1][$ultimo_registro]['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($array_documento[1][$ultimo_registro]['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$array_documento[1][$ultimo_registro]['nombre']?>">
					<?php } ?>
				</td>
			</tr>
		<?php }?>

		<?php if(isset($array_documento[2][0]['nombre'])){
			foreach ($array_documento[2] as $key => $value) {// echo "<pre>";print_r($value);
			?>
				<tr><td colspan="4"><hr/></td></tr>
				<tr>
					<td colspan="4"><label><b>Exámenes ingreso téorico</b></label></td>
				</tr>
				<tr>
					<td colspan="4"><label><center style="color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center></label></td>
				</tr>
				<tr>
					<td colspan="4">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
								<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
						<?php }else{ ?>
								<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($array_documento[3][0]['nombre'])){
			foreach ($array_documento[3] as $key => $value) {
			?>
				<tr><td colspan="4"><hr/></td></tr>
				<tr>
					<td colspan="4"><label><b>Exámenes ingreso práctico</b></label></td>
				</tr>
				<tr>
					<td colspan="4"><label><center style="color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center></label></td>
				</tr>
				<tr>
					<td colspan="4">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
								<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
						<?php }else{ ?>
								<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
						<?php } ?>
					</td>
				</tr>
			<?php 
			}
		}?>

		<?php if(isset($array_documento[4][0]['nombre'])){
			foreach ($array_documento[4] as $key => $value) {
			?>
				<tr><td colspan="4"><hr/></td></tr>
				<tr>
					<td colspan="4"><label><b>Exámenes ingreso médicos</b></label></td>
				</tr>
				<tr>
					<td colspan="4"><label><center style="color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center></label></td>
				</tr>
				<tr>
					<td colspan="4">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
								<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
						<?php }else{ ?>
								<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<tr><td colspan="4"><hr/></td></tr>
		
		<tr>
			<td colspan="4" align="left"><label><b>Acciones Seguridad Vial</b><br><?=$model['acciones_seguridad_vial']?></label></td>
		</tr>

		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><label><b>Capacitaciones</b></label></td>
		</tr>
		<tr><td colspan="4" align="left"><label><?=$model['capacitaciones']?></label></td></tr>
		<?php 
		if(isset($array_documento[5])){
			foreach ($array_documento[5] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
					<?php } ?>
					<br><label><center style="color:black"><b><?=$value['descripcion']?></b></center><label><br>
				</td>
			</tr>
			<tr><td colspan="4" align="center" style="color: #ccc">-----------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
			<?php
			}
		}
		?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><label><b>Sanciones</b></label></td></tr>
		<tr><td colspan="4" align="left"><label><?=$model['sanciones']?></label></td></tr>	
		<?php
		if(isset($array_documento[6])){
			foreach ($array_documento[6] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
					<?php } ?>
					<br><center style="color:black"><label><b><?=$value['descripcion']?></b><label></center><br>
				</td>
			</tr>
			<tr><td colspan="4" align="center" style="color: #ccc">-----------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
			<?php
			}
		}
		?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><label><b>Otros Documentos</b><label></td></tr>
		<?php
		if(isset($array_documento[9])){
			foreach ($array_documento[9] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
					<?php } ?>
					<br><center style="color:black"><b><?=$value['descripcion']?></b></center><br>
				</td>
			</tr>
			<tr><td colspan="4" align="center" style="color: #ccc">-----------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
			<?php
			}
		}
		?>

		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><label><b>Hoja vida</b></label></td></tr>
		<?php
		if(isset($array_documento[7])){
			foreach ($array_documento[7] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>">
					<?php } ?>
					<br><center style="color:black"><b><?=$value['descripcion']?></b></center><br>
				</td>
			</tr>
			<tr><td colspan="4" align="center" style="color: #ccc">-----------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>
			<?php
			}
		}
		?>

		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><label><b>Reportes incidentes/accidentes</b></label></td></tr>
		<?php
		if(isset($array_incidente_accidente)){
			foreach ($array_incidente_accidente as $key => $value) {
			?>
				<tr>
					<td colspan="4">
						<tr align="center"><th colspan="4"><label>REPORTE #<?=$value['nro_reporte']?></label></th></tr>
						<tr>
							<th align="left"><label>Fecha reporte</label></th><td><label><?=$value['fecha_reporte']?></label></td>
							<th align="left"><label>Tipo reporte</label></th><td><label><?=$value['tipo_reporte']?></label></td>
						</tr>
						<tr>
							<th align="left"><label>Lugar</label></th><td><label><?=$value['lugar']?></label></td>
							<th align="left"><label>Costo</label></th><td><label>$<?=number_format($value['costo'],1)?></label></td>
						</tr>
						<tr>
							<th align="left"><label>Causa</label></th><td colspan="3"><label><?=$value['causa']?></label></td>
						</tr>
						<tr>
							<th align="left"><label>Descripción</label></th><td colspan="3"><label><?=$value['descripcion']?></label></td>
						</tr>
						<tr>
							<tr><td colspan="4" align="center" style="border-top:1px solid #ccc"><label><h4>Atención Policial</h4></label></td></tr>
							<tr>
								<th align="left"><label>Id. Agente</label></th><td><label><?=$value['identificacion_agente']?></label></td>
								<th align="left"><label>Nombre Agente</label></th><td><label><?=$value['nombre_agente']?></label></td>
							</tr>
							<tr>
								<th align="left"><label>Informe</label></th><td><label><?=$value['informe_agente']?></label></td>
								<th align="left"><label>Ambulancia</label></th><label><td><?=$value['ambulancia']?></label></td>
							</tr>
						</tr>

						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><label><h4>Vehículo Tercero</h4></label></td></tr>
						<?php 
							$f=0;
							foreach ($value['vehiculoTerceros'] as $key1 => $value1) {
								$bgcolor = '';
								if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
								?>
									<tr <?=$bgcolor?>>
										<th align="left"><label>Placa</label></th><td><label><?=$value1['placa_tercero']?></label></td>
										<th align="left"><label>Marca</label></th><td><label><?=$value1['marca_tercero']?></label></td>
									</tr>
									<tr <?=$bgcolor?>>
										<th align="left"><label>Nomb. Aseguradora</label></th><td colspan="3"><label><?=$value1['nombre_aseguradora']?></label></td>
									</tr>
								<?php
								$f++;
							}
						?>
						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><label><h4>Testigo</h4></label></td></tr>
						<?php
							$f=0;
							foreach ($value['testigo'] as $key1 => $value1) {
								$bgcolor = '';
								if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
								?>
									<tr <?=$bgcolor?>>
										<th align="left"><label>Nombre<label></th><td colspan="3"><label><?=$value1['testigo']?></label></td>
									</tr>
									<tr <?=$bgcolor?>>
										<th align="left"><label>Télefono</label></th><td><label><?=$value1['testigo_telefono']?></label></td>
										<th align="left"><label>Dirección<label></th><td><label><?=$value1['testigo_direccion']?></label></td>
									</tr>
								<?php
								$f++;
							}
						?>
						
						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><label><h4>Soportes</h4></label></td></tr>
						<?php
							foreach ($value['documento'] as $key1 => $value1) {
								if(isset($value1['documento']) && !empty($value1['documento'])){
									?>
										<tr>
											<td colspan="4">
												<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/reportes/<?=$value1['documento']?>"><br>
											</td>
										</tr>
									<?php
								}
							}
						?>						
						
						<tr><td colspan="4" style="border-top:1px solid"><br/></td></tr>
					</td>
				</tr>
			<?php
			}
		}
		?>
	</table>

	<h4>HISTORIAL TAREAS EJECUTADAS</h4>
	<?php if($tareas){?>
		<table width="100%" border="1" style="border: 1px solid; background: #ffe">
			<tr><th><label>Tarea</label></th><th><label>Fecha realizada</label></th><th><label>Observación</label></th><th><label>Politica</label></th><th><label>Orden trabajo</label></th></tr>
			<?php 
				$array_soporte = [];
				foreach ($tareas as $key => $value) {
					echo '<tr>';
					echo '<td><label>'.$value['tarea'].'</label></td><td><label>'.$value['fecha_realizada'].'</label></td>';
					echo '<td><label>'.$value['observacion'].'</label></td><td>'.$value['politica'].'</td><td>'.$value['orden_trabajo'].'</label></td>';
					echo '</tr>';
					if(isset($array_documento_soporte[$value['orden_trabajo']])){
						$array_soporte[$value['orden_trabajo']] = $array_documento_soporte[$value['orden_trabajo']];
					}
				}
			?>
		</table>
		<hr/>
		<table width="100%" border="1" style="border: 1px solid; background: #ffe">
			<?php foreach ($array_soporte as $id_orden => $data) {
				echo '<tr><th><label>SOPORTES ORDEN NÚMERO '.$id_orden.'</label></th></tr>';
				echo '<tr><td align="center" style="vertical-align: middle;">';
				$c=0;
				foreach ($data as $id_soporte => $soporte) {
					if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/soportesot/'.$soporte)){
						if(pathinfo($soporte, PATHINFO_EXTENSION) <> 'pdf'){
							echo '<img width="200" height="200" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$soporte.'"> ';
						}else{
							// echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$soporte.'" style="height: 450px; width: 100%"/>';
							?><div style="width:200px; height:200px; padding: 5px; border: 1px #ccc solid;text-transform: uppercase;font-size: 0.7em;background-color: #ccc;">VER ARCHIVO<br/><em><b><?=strtoupper($soporte)?></b></em><br/>EN ESTA MISMA CARPETA</div><?php
						}
					}
					if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/mantosexternosrrhh/'.$soporte)){
						if(pathinfo($soporte, PATHINFO_EXTENSION) <> 'pdf'){
							echo '<img width="200" height="200" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternosrrhh/'.$soporte.'"> ';
						}else{
							// echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternosrrhh/'.$soporte.'" style="height: 450px; width: 100%"/>';
							?><div style="width:200px; height:200px; padding: 5px; border: 1px #ccc solid;text-transform: uppercase;font-size: 0.7em;background-color: #ccc;">VER ARCHIVO<br/><em><b><?=strtoupper($soporte)?></b></em><br/>EN ESTA MISMA CARPETA</div><?php
						}
					}
					if($c == 5){$c=0;echo "<br>";}
					$c++;
				}
				echo '</td></tr>';
			}?>
		</table>
	<?php }?>
	<br/>
	<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php 
 // exit();
?>