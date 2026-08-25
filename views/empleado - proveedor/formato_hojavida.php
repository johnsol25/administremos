<?php

// echo "<pre>";print_r($model);
// echo "<pre>-->";print_r($array_incidente_accidente);die;
?>
<style type="text/css">
	body{
		font-size: 1em;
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
	b{
		text-transform: uppercase;
	}
	#foto{
		width:180px;
		height: 180px;
	}
</style>
<body>
		<table id="activo" width="100%">
		<tr>
			<td colspan="4"><h2><center>HOJA DE VIDA <?=$model['nombre']?>  <?=$model['apellido']?></center></h2></td>
		</tr>
		<tr><td colspan="4"><hr/></td></tr>	
		<tr>
			<?php
				$foto = Yii::$app->request->BaseUrl.'/img/application/descarga.png';
				if(!empty($model['foto'])){
					$foto = Yii::$app->request->BaseUrl.'/uploads/empleados/'.$model['foto'];
				}//exit($foto);
			?>
			<td rowspan="5"><img id="foto" src="<?=$foto?>"></td>
			<td><b>Código</b><br><?=$model['codigo']?></td>
			<td><b>Tipo Identificación</b><br><?=$model['tipo_identificacion']?></td>
			<td><b>Nro Identificación</b><br><?=$model['nro_identificacion']?></td>
		</tr>
		<tr>
			<td><b>Nombres</b><br><?=$model['nombre']?></td>
			<td colspan="2"><b>Apellidos</b><br><?=$model['apellido']?></td>
		</tr>
		<tr>
			<td><b>Cargo</b><br><?=$cargo?></td>
			<td colspan="2"><b>Oficio</b><br><?=$oficio?></td>
		</tr>
		<tr>
			<td><b>Género</b><br><?=$array_genero[$model['id_genero']]?></td>
			<td colspan="2"><b>Fecha Nacimiento</b><br><?=$model['fecha_nacimiento']?></td>
		</tr>
		<tr>
			<td><b>Télefono</b><br><?=$model['telefono']?></td>
			<td colspan="2"><b>Dirección</b><br><?=$model['direccion']?></td>
		</tr>
		<tr>
			<td><b>Correo Eléctronico</b><br><?=$model['correo_electronico']?></td>
			<td><b>Tipo Contrato</b><br><?=$array_tipo_contrato[$model['id_tipo_contrato']]?></td>
			<td><b>Grupo Trabajo</b><br><?=$array_grupo_trabajo[$model['id_grupo_trabajo']]?></td>
			<td><b>Años Experiencia Conducción</b><br><?=!empty($model['anios_experiencia_conduccion'])?$model['anios_experiencia_conduccion']:0?></td>
		</tr>
		<tr>
			<td><b>Fecha Ingreso</b><br><?=$model['fecha_ingreso']?></td>
			<td><b>Fecha Retiro</b><br><?=$model['fecha_retiro']?></td>
			<td><b>Estado</b><br><?=($model['activate']==1)?'Activo':'Inactivo'?></td>
			<td><b>Categoria Licencia</b><br><?=isset($array_categoria_licencia[$model['id_categoria_licencia']])?$array_categoria_licencia[$model['id_categoria_licencia']]:''?></td>			
		</tr>

		<?php if(isset($array_documento[1][0]['nombre'])){?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><b>Licencia conducción</b></td>
		</tr>
		<tr>
			<td colspan="4">
				<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$array_documento[1][0]['nombre']?>"><br>
				<center style="color:red"><b>Fecha vencimiento <?=$array_documento[1][0]['fecha_vencimiento']?></b></center>
			</td>
		</tr>
		<?php }?>

		<?php if(isset($array_documento[2][0]['nombre'])){?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><b>Exámenes ingreso téorico</b></td>
		</tr>
		<tr>
			<td colspan="4">
				<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$array_documento[2][0]['nombre']?>"><br>
				<center style="color:red"><b>Fecha vencimiento <?=$array_documento[2][0]['fecha_vencimiento']?></b></center>
			</td>
		</tr>
		<?php }?>

		<?php if(isset($array_documento[3][0]['nombre'])){?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><b>Exámenes ingreso práctico</b></td>
		</tr>
		<tr>
			<td colspan="4">
				<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$array_documento[3][0]['nombre']?>"><br>
				<center style="color:red"><b>Fecha vencimiento <?=$array_documento[3][0]['fecha_vencimiento']?></b></center>
			</td>
		</tr>
		<?php }?>

		<?php if(isset($array_documento[4][0]['nombre'])){?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><b>Exámenes ingreso médicos</b></td>
		</tr>
		<tr>
			<td colspan="4">
				<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$array_documento[4][0]['nombre']?>"><br>
				<center style="color:red"><b>Fecha vencimiento <?=$array_documento[4][0]['fecha_vencimiento']?></b></center>
			</td>
		</tr>
		<?php }?>

		<tr>
			<td colspan="4" align="left"><b>Acciones Seguridad Vial</b><br><?=$model['acciones_seguridad_vial']?></td>
		</tr>

		<tr><td colspan="4"><hr/></td></tr>
		<tr>
			<td colspan="4"><b>Capacitaciones</b></td>
		</tr>
		<tr><td colspan="4" align="left"><?=$model['capacitaciones']?></td></tr>
		<?php 
		if(isset($array_documento[5])){
			foreach ($array_documento[5] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>"><br>
					<center style="color:black"><b><?=$value['descripcion']?></b></center><br>
				</td>
			</tr>
			<?php
			}
		}
		?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><b>Sanciones</b></td></tr>
		<tr><td colspan="4" align="left"><?=$model['sanciones']?></td></tr>	
		<?php
		if(isset($array_documento[6])){
			foreach ($array_documento[6] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>"><br>
					<center style="color:black"><b><?=$value['descripcion']?></b></center><br>
				</td>
			</tr>
			<?php
			}
		}
		?>
		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><b>Otros Documentos</b></td></tr>
		<?php
		if(isset($array_documento[9])){
			foreach ($array_documento[9] as $key => $value) {
			?>
			<tr>
				<td colspan="4">
					<img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/empleados/<?=$value['nombre']?>"><br>
					<center style="color:black"><b><?=$value['descripcion']?></b></center><br>
				</td>
			</tr>
			<?php
			}
		}
		?>

		<tr><td colspan="4"><hr/></td></tr>
		<tr><td colspan="4"><b>Reportes incidentes/accidentes</b></td></tr>
		<?php
		if(isset($array_incidente_accidente)){
			foreach ($array_incidente_accidente as $key => $value) {
			?>
				<tr>
					<td colspan="4">
						<tr align="center"><th colspan="4">REPORTE #<?=$value['nro_reporte']?></th></tr>
						<tr>
							<th align="left">Fecha reporte</th><td><?=$value['fecha_reporte']?></td>
							<th align="left">Tipo reporte</th><td><?=$value['tipo_reporte']?></td>
						</tr>
						<tr>
							<th align="left">Lugar</th><td><?=$value['lugar']?></td>
							<th align="left">Costo</th><td>$<?=number_format($value['costo'],1)?></td>
						</tr>
						<tr>
							<th align="left">Causa</th><td colspan="3"><?=$value['causa']?></td>
						</tr>
						<tr>
							<th align="left">Descripción</th><td colspan="3"><?=$value['descripcion']?></td>
						</tr>
						<tr>
							<tr><td colspan="4" align="center" style="border-top:1px solid #ccc"><h4>Atención Policial</h4></td></tr>
							<tr>
								<th align="left">Id. Agente</th><td><?=$value['identificacion_agente']?></td>
								<th align="left">Nombre Agente</th><td><?=$value['nombre_agente']?></td>
							</tr>
							<tr>
								<th align="left">Informe</th><td><?=$value['informe_agente']?></td>
								<th align="left">Ambulancia</th><td><?=$value['ambulancia']?></td>
							</tr>
						</tr>

						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><h4>Vehículo Tercero</h4></td></tr>
						<?php 
							$f=0;
							foreach ($value['vehiculoTerceros'] as $key1 => $value1) {
								$bgcolor = '';
								if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
								?>
									<tr <?=$bgcolor?>>
										<th align="left">Placa</th><td><?=$value1['placa_tercero']?></td>
										<th align="left">Marca</th><td><?=$value1['marca_tercero']?></td>
									</tr>
									<tr <?=$bgcolor?>>
										<th align="left">Nomb. Aseguradora</th><td colspan="3"><?=$value1['nombre_aseguradora']?></td>
									</tr>
								<?php
								$f++;
							}
						?>
						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><h4>Testigo</h4></td></tr>
						<?php
							$f=0;
							foreach ($value['testigo'] as $key1 => $value1) {
								$bgcolor = '';
								if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
								?>
									<tr <?=$bgcolor?>>
										<th align="left">Nombre</th><td colspan="3"><?=$value1['testigo']?></td>
									</tr>
									<tr <?=$bgcolor?>>
										<th align="left">Télefono</th><td><?=$value1['testigo_telefono']?></td>
										<th align="left">Dirección</th><td><?=$value1['testigo_direccion']?></td>
									</tr>
								<?php
								$f++;
							}
						?>

						<tr align="center"><td colspan="4" align="center" style="border-top:1px solid #ccc"><h4>Soportes</h4></td></tr>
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
</body>
<?php 
// exit();
?>