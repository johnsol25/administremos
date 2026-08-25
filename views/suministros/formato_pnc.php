<?php
	// echo"<pre>-->";echo $id_pnc_tarea;
	// echo "<pre>";print_r($datos_pnc);
	// die;
	$font_size = "font-size: ".Yii::$app->params['tamanio_letra_tabla']." !important;";
	$text_transform = "text-transform: ".Yii::$app->params['tipo_letra'].";";
?>
<style type="text/css">
	body{
		/*font-size: 1em;*/
	}
	table#reporte{
		/*
		border-top: 2px solid #CCC; 
		border-left: 2px solid #CCC;
		border-right: 2px solid #CCC;
		border-bottom: 2px solid #CCC;
		padding: 5px;
		*/
	}

	.documento{
		/*width: 620px;*/
		width: 95%;
		height: auto;
	}
</style>
<body style="font-family: serif; font-size: 8pt;">
<?php
	if(isset(Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['pnc'])){
?>
	<table id="encabezado" name="encabezado" width="100%" border="1" cellspacing="0" cellpadding="0">
		<tr>
			<th rowspan="2" style="width: 10%">
				<img src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
			</th>
			<th style="width: 70%" bgcolor="#ccc">FORMATO</th>
		</tr>
		<tr>
			<th>FORMATO PNC #<?=$id_pnc_tarea?></th>
		</tr>
	</table>
<?php
	}else{
       echo "<h2><center>FORMATO PNC #".$id_pnc_tarea."</center></h2></th>";
	}
?>
<center>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr><th colspan = "3" style="border:1px solid !important;<?=$text_transform?>"><h3><?=Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][1]?></h3></th></tr>

        <tr>
            <td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_pnc_tarea')?></b><br/><?=$datos_pnc[0]->id_pnc_tarea?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('fecha_pnc')?></b><br/><?=$datos_pnc[0]->fecha_pnc?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_parte')?></b><br/><?=$datos_pnc[0]->parte->referencia_inteligente?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Nombre Parte')?></b><br/><?=$datos_pnc[0]->parte->nombre?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Grupo Inventario')?></b><br/><?=$datos_pnc[0]->parte->grupoInventario->grupoInventarioPadre->nombre?>
			</td>
           <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Subgrupo Inventario')?></b><br/><?=$datos_pnc[0]->parte->grupoInventario->nombre?>
			</td>
           <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Tipo Inventario')?></b><br/><?=$datos_pnc[0]->parte->tipoInventario->nombre?>
			</td>
        </tr>

        <tr>
			<?php
				if(!$datos_pnc[0]->id_parte_marca){
					foreach($datos_pnc[0]->tarea->tareaParteMarca AS $tareapartemarca){
						if($tareapartemarca->activate == 1){
							foreach($tareapartemarca->parte->parteMarcas AS $partemarca){
								// $array_extensiones[$partemarca->id_parte_marca] = TRIM($partemarca->referencia_alterna);
								// $array_extensiones_desc[$partemarca->id_parte_marca] = TRIM($partemarca->descripcion_extension);

								if($partemarca->id_parte_marca == $tareapartemarca->id_parte_marca){
									$extension = TRIM($partemarca->referencia_alterna);
									$descripcion_extension = TRIM($partemarca->descripcion_extension);
									$garantia = $partemarca->valor_garantia?$partemarca->valor_garantia.' '.$partemarca->sistemaMedidaGarantia->nombre:'-';
								}
							}
						}
					}
				}else{
					foreach($datos_pnc[0]->parte->parteMarcas AS $partemarca){
						if($partemarca->id_parte_marca == $datos_pnc[0]->id_parte_marca){
							$extension = TRIM($partemarca->referencia_alterna);
							$descripcion_extension = TRIM($partemarca->descripcion_extension);
							$garantia = $partemarca->valor_garantia?$partemarca->valor_garantia.' '.$partemarca->sistemaMedidaGarantia->nombre:'-';
						}
					}
				}
			?>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_parte_marca')?></b><br/><?=$extension;?>
			</td>
            <td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('descripcion extensión')?></b><br/><?=$descripcion_extension;?>
			</td>
        </tr>

        <tr>
        	<td colspan="3" style="border:1px solid !important;">
	        	<table style="width:100% !important;">
	        		<tr>
			            <td align="center" colspan="3" style="border:0px solid !important;<?=$text_transform?>"><h4>ACTIVO PADRE</h4></td>
					</tr>
	        		<tr>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Activo padre')?></b><br/><?=$datos_pnc[0]->tarea->activo->codigo?$datos_pnc[0]->tarea->activo->codigo:'-'?>
						</td>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Número motor activo padre')?></b><br/><?=$datos_pnc[0]->tarea->activo->numero_serial_motor?$datos_pnc[0]->tarea->activo->numero_serial_motor:'-'?>
						</td>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Número vin activo padre')?></b><br/><?=$datos_pnc[0]->tarea->activo->Serie_VIN?$datos_pnc[0]->tarea->activo->Serie_VIN:'-'?>
						</td>
		        	</tr>
					
	        		<tr>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Marca activo padre')?></b><br/>
							<?php
								if(!$datos_pnc[0]->id_parte_marca){
									foreach($datos_pnc[0]->tarea->activo->marcaActivos AS $datamarcas){
										if($datamarcas->activate == 1){
											echo $marca_padre = $datamarcas->marca->nombre;
										}
									}
								}else{
									echo '-';
								}
							?>
						</td>
			            <td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Modelo activo padre')?></b><br/><?=$datos_pnc[0]->tarea->activo->parteMarca->modelo->nombre?$datos_pnc[0]->tarea->activo->parteMarca->modelo->nombre:'-'?>
						</td>
		        	</tr>
				</table>
				<br/>
			</td>
        </tr>
 
        <tr>
            <td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_empleado')?></b><br/><?=TRIM($datos_pnc[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->empleado->apellido)?>
			</td>
			<td style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Cargo')?></b><br/><?=$datos_pnc[0]->empleado->empleadoCargos[0]->cargo->nombre?$datos_pnc[0]->empleado->empleadoCargos[0]->cargo->nombre:'-'?>
			</td>
        </tr>

        <tr>
        	<td colspan="3" style="border:1px solid !important;">
	        	<table style="width:100% !important;">
	        		<tr>
			            <td align="center" colspan="2" style="border:0px solid !important;<?=$text_transform?>"><h4>PROVEEDOR</h4></td>
					</tr>

	        		<tr>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('id_proveedor')?></b><br/><?=$datos_pnc[0]->proveedor->descripcion?$datos_pnc[0]->proveedor->descripcion:'-'?>
						</td>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('nit proveedor')?></b><br/><?=$datos_pnc[0]->proveedor->id_tributaria?$datos_pnc[0]->proveedor->id_tributaria:'-'?>
						</td>
		        	</tr>

	        		<tr>
						<?php
							if($datos_pnc[0]->proveedor->contactoProveedors){
								foreach($datos_pnc[0]->proveedor->contactoProveedors AS $contactosproveedor){
									if($contactosproveedor->activate == 1){
										$nombre_contacto = $contactosproveedor->nombre;
										$numero_contacto = $contactosproveedor->telefono;
									}
								}
							}
						?>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Nombre contacto proveedor')?></b><br/><?=$nombre_contacto?$nombre_contacto:'-'?>
						</td>
			            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
							<b><?=$datos_pnc[0]->getAttributeLabel('Número contacto proveedor')?></b><br/><?=$numero_contacto?$numero_contacto:'-'?>
						</td>
		        	</tr>
				</table>
				<br/>
 			</td>
        </tr>
 
        <tr>
           <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_tarea_montaje')?></b><br/><?=$datos_pnc[0]->tarea->tareaPolitica->tareaTeorica?TRIM($datos_pnc[0]->tarea->tareaPolitica->tareaTeorica->accion->nombre).' '.TRIM($datos_pnc[0]->tarea->tareaPolitica->tareaTeorica->parte->nombre):'-'?>
			</td>
           <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_momento_deteccion')?></b><br/><?=TRIM($datos_pnc[0]->momentoDeteccion->nombre)?>
			</td>
           <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_sintoma')?></b><br/><?=TRIM($datos_pnc[0]->sintoma->nombre)?>
			</td>
        </tr>
 
        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_causa_inmediata')?></b><br/><?=TRIM($datos_pnc[0]->causaInmediata->nombre)?>
			</td>		 
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_causa_basica')?></b><br/><?=TRIM($datos_pnc[0]->causaBasica->nombre)?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_zona_maquina')?></b><br/><?=$datos_pnc[0]->zonaMaquina->nombre?TRIM($datos_pnc[0]->zonaMaquina->nombre):'-'?>
			</td>
        </tr>
 
        <tr>
            <td align="left" colspan="3" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('observacion_no_conformidad')?></b><br/><?=TRIM($datos_pnc[0]->observacion_no_conformidad)?>
			</td>
        </tr>
 
        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_orden_trabajo_montaje')?></b><br/><?=$datos_pnc[0]->id_orden_trabajo_montaje?TRIM($datos_pnc[0]->id_orden_trabajo_montaje):'-'?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('id_tarea_montaje')?></b><br/><?=$datos_pnc[0]->id_tarea_montaje?TRIM($datos_pnc[0]->id_tarea_montaje):'-'?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Garantía pactada')?></b><br/><?=TRIM($garantia)?>
			</td>
        </tr>
 
		<?php
			if(!$datos_pnc[0]->id_parte_marca){
				foreach($datos_pnc[0]->tarea->tareaParteMarca AS $tareapartemarca){
					$variable_control_activo_mayor_momento_pnc = $tareapartemarca->tarea->valor_var_actual;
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

					$fecha1= new DateTime(date_format(date_create($datos_pnc[0]->tarea->fecha_fin), "Y-m-d"));
					$fecha2= new DateTime(date_format(date_create($tarea_montaje->fecha_fin), "Y-m-d"));
					$diff = $fecha1->diff($fecha2);
					$dias_duracion = $diff->days;
				}
			}
		?>
        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Nombre variable control parte PNC')?></b><br/><?=$nombre_variable_control_parte_pnc?TRIM($nombre_variable_control_parte_pnc):'-'?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Variable control activo mayor momento PNC')?></b><br/><?=$variable_control_activo_mayor_momento_pnc?TRIM($variable_control_activo_mayor_momento_pnc):'-'?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('variable control montaje')?></b><br/><?=$tarea_montaje->valor_var_actual?$tarea_montaje->valor_var_actual:'-'?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Duración parte según variable control')?></b><br/><?=$duracion_parte_segun_variable_control?$duracion_parte_segun_variable_control:'-'?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Duración parte según weibull')?></b><br/><?=$duracion_parte_segun_weibull?$duracion_parte_segun_weibull:'-'?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Duración esperada')?></b><br/><?=$duracion_esperada?$duracion_esperada:'-'?>
			</td>
        </tr>
 
        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Porcentaje duración')?></b><br/><?=$porcentaje_duracion?$porcentaje_duracion:'-'?>
			</td>
            <td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('Días duración')?></b><br/><?=$dias_duracion?$dias_duracion:'-'?>
			</td>
        </tr>

        <tr>
			<td colspan="3" align="left" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
				<center><b style="<?=$text_transform?>">Soportes</b></center>
				<?php if($datos_pnc[0]->soportePncTareas){?>
					<table width="100%" border = 0 style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
						<?php
							foreach ($datos_pnc[0]->soportePncTareas as $key => $value) {
								// echo $value->nombre;
								// echo pathinfo($value->nombre, PATHINFO_EXTENSION);
								$ext = pathinfo($value->nombre, PATHINFO_EXTENSION);
								$nombre_arch = str_replace($id_pnc_tarea.'_pnc_','',str_replace('.'.$ext,'',$value->nombre));
								if(strtolower($ext) == 'jpg' ||
									strtolower($ext) == 'jpeg' ||
									strtolower($ext) == 'png' ||
									strtolower($ext) == 'tiff'
								){
									?>
										<tr>
											<td align="center"style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
												<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/pnc/<?=$value->nombre?>">
												<br/><label><em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em></label>
											</td>
										</tr>
									<?php
								}else{
									?>
										<tr>
											<td style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
												<label style="border:1px solid !important;<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> EN ESTA MISMA CARPETA</label>
											</td>
										</tr>
									<?php
								}
							}
						?>
					</table>
				<?php }?>
			</td>
		</tr>

        <tr>
			<td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('usuario_id')?></b><br/><?=TRIM($datos_pnc[0]->usuario->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->usuario->usuarioEmpleados[0]->empleado->apellido)?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('fecha_creacion')?></b><br/><?=$datos_pnc[0]->fecha_creacion?>
			</td>
        </tr>

        <tr>
			<td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('usuarioIdActualizacion')?></b><br/><?=$datos_pnc[0]->usuario_id_actualizacion?TRIM($datos_pnc[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->apellido):'-'?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_pnc[0]->getAttributeLabel('fecha_actualizacion')?></b><br/><?=$datos_pnc[0]->fecha_actualizacion?$datos_pnc[0]->fecha_actualizacion:'-'?>
			</td>
        </tr>
	</table>

	<hr/>

	<table id="reporte" width="100%" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr><th colspan="3"><br/></th></tr>	
		<tr><th colspan = "3" style="border:1px solid !important;<?=$text_transform?>"><h3><?=Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][2]?></h3></th></tr>
		<?php if($datos_pnc[0]->envioGarantiaPncs[0]){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('fecha_informe_garantia_proveedor')?></b><br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->fecha_informe_garantia_proveedor?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('fecha_orden_compra')?></b><br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->fecha_orden_compra?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('numero_orden_compra')?></b><br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->numero_orden_compra?>
				</td>
			</tr>

			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('cantidad_enviada_garantia')?></b>
					<br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->cantidad_enviada_garantia?>
				</td>
				<td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('fecha_envio_pnc_proveedor')?></b>
					<br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->fecha_envio_pnc_proveedor?>
				</td>
			</tr>
			
			<tr>
				<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b style="<?=$text_transform?>"><center>Soportes</center></b>
					<?php if ($datos_pnc[0]->envioGarantiaPncs[0]->soporteEnvioGarantiaPncs){?>
						<table width="100%" border = 0 style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
							<?php
								foreach ($datos_pnc[0]->envioGarantiaPncs[0]->soporteEnvioGarantiaPncs as $key => $value) {
									// echo $value->nombre;
									// echo pathinfo($value->nombre, PATHINFO_EXTENSION);
									$ext = pathinfo($value->nombre, PATHINFO_EXTENSION);
									$nombre_arch = str_replace($id_pnc_tarea.'_'.$value->id_envio_garantia_pnc.'_soporte_envio_garantia_','',str_replace('.'.$ext,'',$value->nombre));
									if(strtolower($ext) == 'jpg' ||
										strtolower($ext) == 'jpeg' ||
										strtolower($ext) == 'png' ||
										strtolower($ext) == 'tiff'
									){
										?>
											<tr>
												<td align="center" style="border:1px solid !important;<?=$text_transform?>">
													<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/pnc/<?=$value->nombre?>">
													<br/><label><em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em></label>
												</td>
											</tr>
										<?php
									}else{
										?>
											<tr>
												<td><label style="border:1px solid !important;<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> EN ESTA MISMA CARPETA</label></td>
											</tr>
										<?php
									}
								}
							?>
						</table>
					<?php }?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="3" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('id_empleado_envia_garantia')?></b>
					<br/><?=TRIM($datos_pnc[0]->envioGarantiaPncs[0]->empleadoEnviaGarantia->nombre).' '.TRIM($datos_pnc[0]->envioGarantiaPncs[0]->empleadoEnviaGarantia->apellido)?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('usuario_id')?></b>
					<br/><?=TRIM($datos_pnc[0]->envioGarantiaPncs[0]->usuario->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->envioGarantiaPncs[0]->usuario->usuarioEmpleados[0]->empleado->apellido)?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('fecha_creacion')?></b>
					<br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->fecha_creacion?>
				</td>
			</tr>

			<tr>
				<td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('usuarioIdActualizacion')?></b> 
					<br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->usuario_id_actualizacion?TRIM($datos_pnc[0]->envioGarantiaPncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->envioGarantiaPncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->apellido):'-'?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->envioGarantiaPncs[0]->getAttributeLabel('fecha_actualizacion')?></b> 
					<br/><?=$datos_pnc[0]->envioGarantiaPncs[0]->fecha_actualizacion?$datos_pnc[0]->envioGarantiaPncs[0]->fecha_actualizacion:'-'?>
				</td>
			</tr>
		<?php }?>
	</table>

	<hr/>

	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr><th colspan="3"><br/></th></tr>	
		<tr><th colspan = "3" style="border:1px solid !important;<?=$text_transform?>"><h3><?=Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][3]?></h3></th></tr>
		<?php if($datos_pnc[0]->proveedorPncs[0]){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('fecha_respuesta_proveedor')?></b> 
					<br/><?=$datos_pnc[0]->proveedorPncs[0]->fecha_respuesta_proveedor?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('respuesta_garantia_proveedor')?></b>
					<br/><?=$datos_pnc[0]->proveedorPncs[0]->respuesta_garantia_proveedor?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('id_tipo_garantia')?></b> 
					<br/><?=TRIM($datos_pnc[0]->proveedorPncs[0]->tipoGarantia->nombre)?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="3" style="<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('motivo_aceptacion_rechazo_garantia')?></b> 
					<br/><?=TRIM($datos_pnc[0]->proveedorPncs[0]->motivo_aceptacion_rechazo_garantia)?>
				</td>
			</tr>

			<tr>
				<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b style="<?=$text_transform?>"><center>Soportes</center></b>
					<?php if ($datos_pnc[0]->proveedorPncs[0]->soporteProveedorPncs){?>
						<table width="100%" border = 0 style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
							<?php
								foreach ($datos_pnc[0]->proveedorPncs[0]->soporteProveedorPncs as $key => $value) {
									// echo $value->nombre;
									// echo pathinfo($value->nombre, PATHINFO_EXTENSION);
									$ext = pathinfo($value->nombre, PATHINFO_EXTENSION);
									$nombre_arch = str_replace($id_pnc_tarea.'_'.$value->id_proveedor_pnc.'_soporte_proveedor_','',str_replace('.'.$ext,'',$value->nombre));
									if(strtolower($ext) == 'jpg' ||
										strtolower($ext) == 'jpeg' ||
										strtolower($ext) == 'png' ||
										strtolower($ext) == 'tiff'
									){
										?>
											<tr>
												<td align="center" style="border:1px solid !important;<?=$text_transform?>">
													<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/pnc/<?=$value->nombre?>">
													<br/><label><em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em></label>
												</td>
											</tr>
										<?php
									}else{
										?>
											<tr>
												<td><label style="border:1px solid !important;<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> EN ESTA MISMA CARPETA</label></td>
											</tr>
										<?php
									}
								}
							?>
						</table>
					<?php }?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="3" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('id_empleado_tramita_pnc_proveedor')?></b>
					<br/><?=TRIM($datos_pnc[0]->proveedorPncs[0]->empleadoTramitaPncProveedor->nombre).' '.TRIM($datos_pnc[0]->proveedorPncs[0]->empleadoTramitaPncProveedor->apellido)?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('usuario_id')?></b>
					<br/><?=TRIM($datos_pnc[0]->proveedorPncs[0]->usuario->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->proveedorPncs[0]->usuario->usuarioEmpleados[0]->empleado->apellido)?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('fecha_creacion')?></b>
					<br/><?=$datos_pnc[0]->proveedorPncs[0]->fecha_creacion?>
				</td>
			</tr>

			<tr>
				<td colspan="2" align="left" style="border:1px solid; <?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('usuarioIdActualizacion')?></b>
					<br/><?=$datos_pnc[0]->proveedorPncs[0]->usuario_id_actualizacion?TRIM($datos_pnc[0]->proveedorPncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->proveedorPncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->apellido):'-'?>
				</td>
				<td align="left" style="border:1px solid; <?=$text_transform?>">
					<b><?=$datos_pnc[0]->proveedorPncs[0]->getAttributeLabel('fecha_actualizacion')?></b>
					<br/><?=$datos_pnc[0]->proveedorPncs[0]->fecha_actualizacion?$datos_pnc[0]->proveedorPncs[0]->fecha_actualizacion:'-'?>
				</td>
			</tr>
		<?php }?>
	</table>

	<hr/>

	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr><th colspan="3"><br/></th></tr>	
		<tr><th colspan = "3" style="border:1px solid !important;<?=$text_transform?>"><h3><?=Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][4]?></h3></th></tr>
		<?php if($datos_pnc[0]->cierrePncs[0]){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('fecha_cierre_garantia')?></b>
					<br/><?=$datos_pnc[0]->cierrePncs[0]->fecha_cierre_garantia?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('id_disposicion_final_no_garantia')?></b> 
					<br/><?=Yii::$app->params['disposicion_final_no_garantia'][$datos_pnc[0]->cierrePncs[0]->id_disposicion_final_no_garantia]?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('id_estado_evento')?></b> 
					<br/><?=Yii::$app->params['estado_evento'][$datos_pnc[0]->cierrePncs[0]->id_estado_evento]?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="3" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('motivo_cierre_garantia')?></b> 
					<br/><?=TRIM($datos_pnc[0]->cierrePncs[0]->motivo_cierre_garantia)?>
				</td>
			</tr>

			<tr>
				<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b style="<?=$text_transform?>"><center>Soportes</center></b>
					<?php if ($datos_pnc[0]->cierrePncs[0]->soporteCierrePncs){?>
						<table width="100%" border = 0 style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
							<?php
								foreach ($datos_pnc[0]->cierrePncs[0]->soporteCierrePncs as $key => $value) {
									// echo $value->nombre;
									// echo pathinfo($value->nombre, PATHINFO_EXTENSION);
									$ext = pathinfo($value->nombre, PATHINFO_EXTENSION);
									$nombre_arch = str_replace($id_pnc_tarea.'_'.$value->id_cierre_pnc.'_soporte_cierre_','',str_replace('.'.$ext,'',$value->nombre));
									if(strtolower($ext) == 'jpg' ||
										strtolower($ext) == 'jpeg' ||
										strtolower($ext) == 'png' ||
										strtolower($ext) == 'tiff'
									){
										?>
											<tr>
												<td align="center" style="border:1px solid !important;<?=$text_transform?>">
													<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/pnc/<?=$value->nombre?>">
													<br/><label><em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em></label>
												</td>
											</tr>
										<?php
									}else{
										?>
											<tr>
												<td><label style="border:1px solid !important;<?=$font_size.$text_transform?> color:blue">VER ARCHIVO <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> EN ESTA MISMA CARPETA</label></td>
											</tr>
										<?php
									}
								}
							?>
						</table>
					<?php }?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="3" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('id_empleado_cierra_garantia')?></b> 
					<br><?=TRIM($datos_pnc[0]->cierrePncs[0]->empleadoCierraGarantia->nombre).' '.TRIM($datos_pnc[0]->cierrePncs[0]->empleadoCierraGarantia->apellido)?>
				</td>
			</tr>

			<tr>
				<td align="left" colspan="2" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('usuario_id')?></b> 
					<br/><?=TRIM($datos_pnc[0]->cierrePncs[0]->usuario->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->cierrePncs[0]->usuario->usuarioEmpleados[0]->empleado->apellido)?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('fecha_creacion')?></b>
					<br/><?=$datos_pnc[0]->cierrePncs[0]->fecha_creacion?>
				</td>
			</tr>

			<tr>
				<td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('usuarioIdActualizacion')?></b> 
					<br><?=$datos_pnc[0]->cierrePncs[0]->usuario_id_actualizacion?TRIM($datos_pnc[0]->cierrePncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($datos_pnc[0]->cierrePncs[0]->usuarioIdActualizacion->usuarioEmpleados[0]->empleado->apellido):'-'?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$datos_pnc[0]->cierrePncs[0]->getAttributeLabel('fecha_actualizacion')?></b>
					<br/><?=$datos_pnc[0]->cierrePncs[0]->fecha_actualizacion?$datos_pnc[0]->cierrePncs[0]->fecha_actualizacion:'-'?>
				</td>
			</tr>
		<?php }?>
	</table>
</center>
<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php // exit();?>