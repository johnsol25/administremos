<?php
// echo "<pre>";print_r($model);die;
// echo "<pre>";print_r($tareas);
// echo "<pre>";print_r($model['id_parte_marca']);die;
// echo "<pre>";print_r($array_conductor);die;
// echo "<pre>";print_r($array_manto_externo);die;
// echo "<pre>";print_r($array_documento);die;
// echo "<pre>";print_r($array_documento_soporte);die;
// echo "<pre>";print_r($array_refalt_marcas);die;
// echo "<pre>";print_r($SistemasMedida);die;
// echo "<pre>";print_r($firmas_responsable);die;

foreach ($array_documento as $key => $value) {
	switch ($key) {
		case '1':
			foreach ($value as $key => $data) {
				$tarjeta_propiedad = $data['nombre'];
			}
			break;
		case '2':
			foreach ($value as $key => $data) {
				$tarjeta_operacion[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '3':
			foreach ($value as $key => $data) {
				$tecnomecanica[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '4':
			foreach ($value as $key => $data) {
				$soat[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '5':
			foreach ($value as $key => $data) {
				$todoriesgo[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '6':
			foreach ($value as $key => $data) {
				$contractual[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '7':
			foreach ($value as $key => $data) {
				$extracontractual[] = [
					'nombre' => $data['nombre'],
					'fecha_vencimiento' => $data['fecha_vencimiento'],
					'descripcion' => $data['descripcion'],
				];
			}
			break;
		case '9':
			foreach ($value as $key => $data) {
				$documentos[] = $data;
			}
			break;
		// default:
		// 	# code...
		// 	break;
	}
}
?>
<style type="text/css">
	#foto {
		width:280px;
		height:280px;
	}

	.imagen  {
		max-width: 150px;
		max-height: 100px;
	}

	.firma  {
		min-width: 150px;
		max-width: 150px;
		min-height: 30px;
		max-height: 100px;
		color: #D5D6D7;
	}

	.lineaFirma {
	    display: block;
	    height: 1px;
	    border: 0;
	    border-top: 1px solid #000;
	    margin: 0px 13px;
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
<?php
	$font_size = "font-size: ".Yii::$app->params['tamanio_letra_tabla'].";";
	$text_transform = "text-transform: ".Yii::$app->params['tipo_letra'].";";
?>
<body>
	<?php
		if(isset(Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_activo'])){
	?>
		<table id="encabezado" name="encabezado" width="100%" border="1" cellspacing="0" cellpadding="2">
			<tr>
				<th rowspan="4" style="width: 10%">
					<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
				</th>
				<th style="width: 70%" bgcolor="#ccc">FORMATO</th>
				<th colspan="2"  bgcolor="#ccc" style="width: 20%">
					<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_activo']['codigo']?>
				</th>
			</tr>
			<tr>
				<th rowspan="3"><h4><center>HOJA DE VIDA ACTIVO CODIGO #<?=$model['codigo']?></center></h4></th>
				<th align="left" bgcolor="#ccc"><label>VERSIÓN</label></th>
				<th style="width: 50px">
					<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_activo']['version']?>
				</th>
			</tr>
			<tr>
				<th align="left" bgcolor="#ccc"><label>FECHA</label></th>
				<th>
					<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_activo']['fecha']?>
				</th>
			</tr>
			<tr>
				<th align="left" bgcolor="#ccc"><label>PÁGINA</label>
				</th>
				<th>
					<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['hoja_vida_activo']['pagina']?>
				</th>
			</tr>
		</table>
	<?php
		}
	?>
	<br/>
	<table id="activo" width="100%" cellspacing="3" cellpadding="0">
		<tr>
			<?php
				$foto = Yii::$app->request->BaseUrl.'/img/application/sinfoto.png';
				if(!empty($model['foto'])){
					$foto = Yii::$app->request->BaseUrl.'/uploads/vehiculos/'.$model['foto'];
				}
			?>
			<td rowspan="5" style="width:250px"><img id="foto" src="<?=$foto?>"></td>
			<td style="<?=$font_size.$text_transform?>"><b>Código</b><br/><?=$model['codigo']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Código Alterno</b><br/><?=$model['codigo_alterno']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Placa</b><br/><?=strtoupper($model['placa'])?></td>
		</tr>
		<tr>
			<td colspan="3" style="<?=$font_size.$text_transform?>"><b>Nombre</b><br><?=$model['nombre']?></td>
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Serie Vin</b><br/><?=$model['Serie_VIN']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Fecha Inicio Operación</b><br/><?=$model['fecha_inicio_operacion']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Tipo Activo</b><br/><?=$array_tipo_activo[$model['id_tipo_activo']]?></td>
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Tipo Servicio</b><br/><?=$array_tipo_servicio[$model['id_tipo_servicio']]?></td>			
			<td style="<?=$font_size.$text_transform?>"><b>Criticidad</b><br/><?=$array_criticidad[$model['id_criticidad']]?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Clase parte</b><br/>
				<?php
					if(!empty($model['id_parte_marca'])){
						if(isset($array_refalt_marcas[$model['id_parte']][$model['marca']][$model['id_parte_marca']]['clase_parte']))
							echo $array_refalt_marcas[$model['id_parte']][$model['marca']][$model['id_parte_marca']]['clase_parte'];
						else 
							echo '-';
					}else{
						echo '-';
					}
				?>
			</td>
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Modelo</b><br/>
				<?php
					if(!empty($model['id_parte_marca'])){
						if(isset($array_refalt_marcas[$model['id_parte']][$model['marca']][$model['id_parte_marca']]['modelo']))
							echo $array_refalt_marcas[$model['id_parte']][$model['marca']][$model['id_parte_marca']]['modelo'];
						else 
							echo '-';
					}else{
						echo '-';
					}
				?>
			</td>
			<td style="<?=$font_size.$text_transform?>"><b>Marca</b><br/>
				<?php
					$array_marca = [];
					if(!empty($model->marca)){
						foreach ($array_marcas_parte[$model['id_parte']] as $key => $value) {
							$array_marca[$key] = $value;
						}
					}
					echo $array_marca[$model['marca']];
				?>
			</td>
			<td style="<?=$font_size.$text_transform?>"><b>Linea 1</b><br><?=$model['linea1']?></td>
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Linea 2</b><br/><?=$model['linea2']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Linea 3</b><br/><?=$model['linea3']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Potencia</b><br/><?=$model['potencia']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Cilindrada</b><br/><?=$model['cilindrada']?></td>			
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Capacidad</b><br/>
				<?php
					foreach($SistemasMedida AS $data){
						if($data[$model['unidad_medida_capacidad_id']]){
							echo '<label>'.$model['valor_capacidad'].' '.trim($data[$model['unidad_medida_capacidad_id']]).'</label>';
						}
					}
				?>
			</td>
			<td style="<?=$font_size.$text_transform?>"><b>Color</b><br/><?=$model['color']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Centro costo</b><br/><?=($model['id_ubicacion'])?$array_ccosto[$model['id_ubicacion']]:'-'?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Estado</b><br/><?=($model['activate']==1)?'Activo':'Inactivo'?></td>
		</tr>
		<tr>
			<td style="<?=$font_size.$text_transform?>"><b>Identificación Propietario</b><br/><?=$model['identificacion_propietario']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Nombre Propietario</b><br/><?=$model['nombre_propietario']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Identificacion Empresa Afiliación</b><br/><?=$model['identificacion_empresa_afilliacion']?></td>
			<td style="<?=$font_size.$text_transform?>"><b>Nombre Empresa Afiliación</b><br/><?=$model['nombre_empresa_afilliacion']?></td>
		</tr>

		<tr>
			<td colspan="4" style="<?=$text_transform?>"><hr/><h2><center>Documentación</center></h2></td>
		</tr>

		<?php if(isset($tarjeta_propiedad)){?>
			<tr>
				<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Tarjeta Propiedad</b></td>
			</tr>
			<tr>
				<td colspan="4" style="<?=$font_size.$text_transform?>">
					<?php if(pathinfo($tarjeta_propiedad, PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($tarjeta_propiedad)?></b></em> EN ESTA MISMA CARPETA</label>
					<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$tarjeta_propiedad?>"></center>
					<?php } ?>
				</td>
			</tr>
		<?php }?>

		<?php if(isset($tarjeta_operacion)){
			foreach ($tarjeta_operacion as $key => $value) {
			?>
				<tr>
					<td colspan="4"><hr/></td>
				</tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Tarjeta Operación</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($tecnomecanica)){
			foreach ($tecnomecanica as $key => $value) {
			?>
				<tr>
					<td colspan="4"><hr/></td>
				</tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Revisión Técnomecanica</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($soat)){
			foreach ($soat as $key => $value) {
			?>
				<tr>
					<td colspan="4"><hr/></td>
				</tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Seguro Obligatorio Accidentes de Tránsito(SOAT)</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($todoriesgo)){
			foreach ($todoriesgo as $key => $value) {
			?>
				<tr><td colspan="4"><hr/></td></tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Seguro Todo Riesgo</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?>color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
					
				</tr>
			<?php
			}
		}?>

		<?php if(isset($contractual)){
			foreach ($contractual as $key => $value) {
			?>
				<tr>
					<td colspan="4"><hr/></td>
				</tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Seguro Contractual</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?>color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($extracontractual)){
			foreach ($extracontractual as $key => $value) {
			?>
				<tr>
					<td colspan="4"><hr/></td>
				</tr>
				<tr>
					<td colspan="4" align="left" style="<?=$font_size.$text_transform?>"><b>Seguro Extracontractual</b></td>
				</tr>
				<tr>
					<td colspan="4" align="">
						<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
							<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php }else{ ?>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
							<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
						<?php } ?>
					</td>
				</tr>
			<?php
			}
		}?>

		<?php if(isset($documentos)){?>
			<tr>
				<td colspan="4"><hr/></td>
			</tr>
			<tr>
				<td colspan="4" style="<?=$font_size.$text_transform?>"><b>Otros Documentos</b></td>
			</tr>
			<?php 
			foreach ($documentos as $value) {
			?>
			<tr>
				<td colspan="4">
					<?php if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){ ?>
						<label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label><br/>
						<center style="<?=$font_size.$text_transform?> color:black"><b><?=$value['descripcion']?></b></center><br/>
					<?php }else{ ?>
						<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/vehiculos/<?=$value['nombre']?>"><br/></center>
						<center style="<?=$font_size.$text_transform?> color:black"><b><?=$value['descripcion']?></b></center><br/>
					<?php } ?>
					<?php if($value['fecha_vencimiento']){?>
						<center style="<?=$font_size.$text_transform?> color:red"><b>Fecha vencimiento <?=$value['fecha_vencimiento']?></b></center>
					<?php }?>	
				</td>
			</tr>
			<tr>
				<td colspan="4" align="center" style="color: #ccc">-----------------------------------------------------------------------------------------------------------------------------------------------------------------------</td>
			</tr>
			<?php
			}
		}
		?>

		<tr>
			<td colspan="4" style="<?=$text_transform?>"><hr/><h2><center>Reportes incidentes/accidentes</center></h2></td>
		</tr>
		<?php
			if(isset($array_incidente_accidente)){?>
				<?php	
				foreach ($array_incidente_accidente as $key => $value) {
				?>
					<tr>
						<td colspan="4">
							<tr align="center">
								<th colspan="4" style="<?=$font_size.$text_transform?>">REPORTE #<?=$value['nro_reporte']?></th>
							</tr>
							<tr>
								<th align="left" style="<?=$font_size.$text_transform?>">Fecha reporte</th>
								<td style="<?=$font_size.$text_transform?>"><?=$value['fecha_reporte']?></td>
								<th align="left" style="<?=$font_size.$text_transform?>">Tipo reporte</th>
								<td style="<?=$font_size.$text_transform?>"><?=$value['tipo_reporte']?></td>
							</tr>
							<tr>
								<th align="left" style="<?=$font_size.$text_transform?>">Lugar</th>
								<td style="<?=$font_size.$text_transform?>"><?=$value['lugar']?></td>
								<th align="left" style="<?=$font_size.$text_transform?>">Costo</th>
								<td style="<?=$font_size.$text_transform?>">$<?=number_format($value['costo'],1)?></td>
							</tr>
							<tr>
								<th align="left" style="<?=$font_size.$text_transform?>">Descripción</th>
								<td colspan="3" style="<?=$font_size.$text_transform?>"><?=$value['descripcion']?></td>
							</tr>
							<tr align="center">
								<td colspan="4" align="center" style="<?=$font_size.$text_transform?> border-top:1px solid #ccc"><h4>Terceros Involucrados</h4></td>
							</tr>
							<?php 
								$f=0;
								foreach ($value['vehiculoTerceros'] as $key1 => $value1) {
									if(isset($value1['nombre_tercero']) && !empty($value1['nombre_tercero'])){
										$bgcolor = '';
										if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
										?>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Nombre</th>
												<td colspan="3" style="<?=$font_size.$text_transform?>"><?=$value1['nombre_tercero']?></td>
											</tr>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Identificación</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['identificacion_tercero']?></td>											
												<th align="left" style="<?=$font_size.$text_transform?>">Teléfono</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['telefono_tercero']?></td>
											</tr>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Tipo Activo</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['id_tipo_activo']?></td>											
												<th align="left" style="<?=$font_size.$text_transform?>">Placa</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['placa_tercero']?></td>
											</tr>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Nomb. Aseguradora</th>
												<td colspan="3" style="<?=$font_size.$text_transform?>"><?=$value1['nombre_aseguradora']?></td>
											</tr>
										<?php
										$f++;
									}
								}
							?>
							<tr align="center">
								<td colspan="4" align="center" style="<?=$font_size.$text_transform?> border-top:1px solid #ccc"><h4>Testigo</h4></td>
							</tr>
							<?php
								$f=0;
								foreach ($value['testigo'] as $key1 => $value1) {
									if(isset($value1['testigo']) && !empty($value1['testigo'])){
										$bgcolor = '';
										if($f % 2 == 0) $bgcolor = 'bgcolor = "#eee"';
										?>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Nombre</th>
												<td colspan="3" style="<?=$font_size.$text_transform?>"><?=$value1['testigo']?></td>
											</tr>
											<tr>
												<th align="left" style="<?=$font_size.$text_transform?>">Télefono</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['testigo_telefono']?></td>
												<th align="left" style="<?=$font_size.$text_transform?>">Dirección</th>
												<td style="<?=$font_size.$text_transform?>"><?=$value1['testigo_direccion']?></td>
											</tr>
										<?php
										$f++;
									}
								}
							?>
							<tr align="center">
								<td colspan="4" align="center" style="<?=$font_size.$text_transform?> border-top:1px solid #ccc"><h4>Soportes</h4></td>
							</tr>
							<?php
								$cant_soportes = 2;$cant=0;
								foreach ($value['documento'] as $key1 => $value1) {
									if(isset($value1['documento']) && !empty($value1['documento'])){
										if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/reportes/'.$value1['documento'])) {echo 'existe';
											$image = Yii::$app->request->BaseUrl.'/uploads/reportes/'.$value1['documento'];
										}else{
											$image = Yii::$app->request->BaseUrl.'/img/application/Imagen_no_disponible.png';
										}

										if($cant_soportes > $cant){
											?>
												<tr>
													<td colspan="4" style="<?=$font_size.$text_transform?> text-align: center;">
														<img class="documento" src="<?=$image?>" style="width:300px;"><br/>
													</td>
												</tr>
											<?php
										}
										$cant++;
									}
								}
							?>
							<tr>
								<td colspan="4" style="<?=$font_size.$text_transform?> border-top:1px solid">
									<center><b style="color:red">Es posible que el reporte tenga mas soportes, si desea verlos consulte en <em>Gestión Operaciones - Control Activos - Registro incidentes/accidentes.</em></b></center>
									<br/><br/>
								</td>
							</tr>
						</td>
					</tr>
				<?php
				}
			}
		?>
	</table>

	<div style="text-align: center;<?=$text_transform?>">
		<hr/><h2>Historial Tareas ejecutadas Administremos</h2>
	</div>

	<table width="100%" width="100%" border="1" cellspacing="1" cellpadding="3" style="border: 1px solid; background: #ffe;">
	<thead>
		<tr>
			<th style="<?=$text_transform?> width: 200px !important;">Tarea</th>
			<th style="<?=$text_transform?> width: 100px !important;">Politica</th>
			<th style="<?=$text_transform?> width: 100px !important;">Fecha realizada</th>
			<th style="<?=$text_transform?> width: 250px !important;">Observación</th>
			<th style="<?=$text_transform?> width: 200px !important;">Técnico o Centro de Servicio</th>
			<th style="<?=$text_transform?> width: 200px !important;">Persona Responsable</th>
			<th style="<?=$text_transform?> width: 50px !important;">Orden trabajo</th>
		</tr>
	</thead>
		<?php 
			$array_soporte = [];
			foreach ($tareas as $key => $value) {
				echo '<tr>';
				echo '<td style = "'.$font_size.$text_transform.'">'.$value['tarea'].'</td>';
				echo '<td style = "'.$font_size.$text_transform.'">'.$value['politica'].'</td>';
				echo '<td style = "'.$font_size.$text_transform.'"><center>'.$value['fecha_realizada'].'</center></td>';
				echo '<td style = "'.$font_size.$text_transform.'">'.$value['observacion'].'</td>';
				echo '<td style = "'.$font_size.$text_transform.'">'.$value['ejecutor'].'</td>';
				echo '<td style = "'.$font_size.$text_transform.'">'.$value['responsable'].'</td>';
				echo '<td style = "'.$font_size.$text_transform.'"><center>'.$value['orden_trabajo'].'</center></td>';
				echo '</tr>';
				if(isset($array_documento_soporte[$value['orden_trabajo']])){
					$array_soporte[$value['orden_trabajo']] = $array_documento_soporte[$value['orden_trabajo']];
				}
			}
		?>
	</table>

	<hr/>
	<table width="100%" width="100%" border="1" cellspacing="1" cellpadding="5" style="border: 1px solid; background: #ffe;">
		<?php
			// echo "<pre>";print_r($array_soporte);
			foreach ($array_soporte as $id_orden => $data) {
				echo '<tr><th style = "'.$font_size.$text_transform.'">SOPORTES ORDEN NÚMERO '.$id_orden.'</th></tr>';
				echo '<tr><td align="center" style="vertical-align: middle;">';
				$c=0;
				foreach ($data as $id_soporte => $soporte) {
					if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/soportesot/'.$soporte)){
						if(pathinfo($soporte, PATHINFO_EXTENSION) <> 'pdf'){
							echo '<img width="200" height="200" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$soporte.'"> ';
						}else{
							// echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$soporte.'" style="height: 450px; width: 100%"/>';
							?><div style="width:200px; height:200px; padding: 5px; border: 1px #ccc solid;<?=$font_size.$text_transform?>;background-color: #ccc;">VER ARCHIVO<br/><em><b><?=strtoupper($soporte)?></b></em><br/>EN ESTA MISMA CARPETA</div><?php
						}
					}

					if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/mantosexternos/'.$soporte)){
						if(pathinfo($soporte, PATHINFO_EXTENSION) <> 'pdf'){
							echo '<img width="200" height="200" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternos/'.$soporte.'"> ';
						}else{
							// echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternos/'.$soporte.'" style="height: 450px; width: 100%"/>';
							?><div style="width:200px; height:200px; padding: 5px; border: 1px #ccc solid;<?=$font_size.$text_transform?>;background-color: #ccc;">VER ARCHIVO<br/><em><b><?=strtoupper($soporte)?></b></em><br/>EN ESTA MISMA CARPETA</div><?php
						}
					}

					if($c == 5){$c=0;echo "<br>";}
					$c++;
				}
				echo '</td></tr>';
			}
		?>
	</table>

	<?php
		if($array_manto_externo){
			?><h4>HISTORIAL MANTENIMIENTO EXTERNO</h4><?php
			foreach ($array_manto_externo as $key => $value) {
			// echo"<pre>";print_r($value);
				if(pathinfo($value['nombre'], PATHINFO_EXTENSION) == 'pdf'){
					?><label style="<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b><?=strtoupper($value['nombre'])?></b></em> EN ESTA MISMA CARPETA</label><?php
				}else{
					$dir_doc = realpath(dirname(__FILE__)).'/../../web/uploads/mantosexternos/'.$value['nombre'];
					if (file_exists($dir_doc)){
						?>
							<h5 style="<?=$text_transform?>">Mantenimiento registrado en la fecha <?=$value['fecha_creacion']?></h5>
							<center><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/mantosexternos/<?=$value['nombre']?>"><hr/></center>
						<?php
					}
				}
			}
		}
	?>
	<br/>

	<?php
		if($firmas_responsable){
			?>
				<h4 style="<?=$text_transform?>">Firmas personas responsables tareas ejecutadas</h4>
				<br/>
				<table id = "Tfirmas" width="100%" border="0" cellspacing="10" cellpadding="10">
					<tr>
						<?php
							$file = Yii::$app->request->BaseUrl.'/firma_1_formato_activo.png';
							if(file_exists($file)) {
							   unlink($file);
							}
							$file = Yii::$app->request->BaseUrl.'/firma_2_formato_activo.png';
							if(file_exists($file)) {
							   unlink($file);
							}

							$i=1;$firmasxfila = 2;$f=1;
							foreach ($firmas_responsable as $nombre => $firma) {
								?>
									<td style = "width:<?=(100/$firmasxfila )?>%; height: 100px; text-align: center; vertical-align: bottom;">
										<div style="text-align: center; <?=$text_transform?>">
											<center>
												<div class="contenedor-imagen">
													<?php 
														if($firma){
															$img = str_replace('data:image/png;base64,', '', $firma);
															$img = str_replace(' ', '+', $img);

															$fileData = base64_decode($img);
															//saving
															$firma = 'firma_'.$f.'_formato_activo.png';
															file_put_contents($firma, $fileData);
															?><img id = "Imgfirma" style="max-width:300px; max-height:100px" src="<?=Yii::$app->request->BaseUrl.'/'.$firma?>" class="imagen-redimensionada" alt="FIRMA"><?php
															$f++;
														}else{
															?><div class="firma" style="min-width: 100% !important;"><em>Sin firma</em></div><?php
														}
													?>
												</div>
												<hr class="lineaFirma"/>
												<span style="font-size:5px !important;<?=$text_transform?>"><em><?=$nombre?></em></span>
											</center>
										</div>
									</td>
								<?php
								if($i == $firmasxfila){
									$i=0;
									?></tr><tr><?php
								}
								$i++;
							}
						?>
					</tr>
				</table>
			<?php
		}
	?>
	
	<div style="text-align: right;"><br/><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php 
// exit();
?>