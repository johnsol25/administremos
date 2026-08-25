<?php
	// echo"<pre>-->";echo $id_accidentes_incidentes;
	// echo "<pre>";print_r($datos_reporte);die;
	$array_opciones = ['0'=> 'NO','1'=> 'SI'];
	$font_size = "font-size: ".Yii::$app->params['tamanio_letra_tabla']." !important;";
	$text_transform = "text-transform: ".Yii::$app->params['tipo_letra'].";";
?>
<style type="text/css">
	body{
		/*font-size: 1em;*/
	}
	table#reporte{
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
</style>
<body style="font-family: serif; font-size: 8pt;">
<?php
	if(isset(Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['reporte_inci-acci'])){
?>
	<table id="encabezado" name="encabezado" width="100%" border="1" cellspacing="0" cellpadding="0">
		<tr>
			<th rowspan="4" style="width: 20%">
				<?php
					$logo_formato = str_replace('.'.pathinfo(Yii::$app->user->identity->logo_empresa, PATHINFO_EXTENSION), '', Yii::$app->user->identity->logo_empresa).' Formato.'.pathinfo(Yii::$app->user->identity->logo_empresa, PATHINFO_EXTENSION);
					$ilustrativa = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$logo_formato;
					if (file_exists($ilustrativa)){
						?>
							<img src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$logo_formato?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
						<?php
					}else{
						?>
							<img src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
						<?php
					}
				?>
			</th>
			<th style="width: 70%" bgcolor="#ccc">FORMATO</th>
			<th colspan="2"  bgcolor="#ccc" style="width: 20%">
				<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['revision_preoperacional']['codigo']?>
			</th>
		</tr>
		<tr>
			<th rowspan="3">REGISTRO INCIDENTES/ACCIDENTES #<?=$id_accidentes_incidentes?></th>
			<th align="left" bgcolor="#ccc"><label>VERSIÓN</label></th>
			<th style="width: 50px">
				<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['revision_preoperacional']['version']?>
			</th>
		</tr>
		<tr>
			<th align="left" bgcolor="#ccc"><label>FECHA</label></th>
			<th>
				<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['revision_preoperacional']['fecha']?>
			</th>
		</tr>
		<tr>
			<th align="left" bgcolor="#ccc"><label>PÁGINA</label>
			</th>
			<th>
				<?=Yii::$app->params['formatos_documentos_cliente'][Yii::$app->user->identity->id_empresa]['revision_preoperacional']['pagina']?>
			</th>
		</tr>
	</table>
<?php
	}else{
       echo "<h2><center>REGISTRO INCIDENTES/ACCIDENTES #".$id_accidentes_incidentes."</center></h2></th>";
	}
?>

<center>
	<?php if($datos_reporte->cierreAccidenteIncidentes[0]->cierre_definitivo == 1){?>
		<h2><div align="center" style="<?=$text_transform?> color: #3c763d;background-color: #dff0d8;border-color: #d6e9c6;padding: 15px;margin-bottom: 20px;border: 1px solid transparent;border-radius: 4px;">Registro Cerrado Definitivamente</div></h2>
	<?php }?>

	<h2 align="center">ACCIDENTE</h2>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Generales Del Evento</h3>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_accidentes_incidentes')?></b>
				<br/><?=$datos_reporte->id_accidentes_incidentes?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('fecha_reporte')?></b>
				<br/><?=$datos_reporte->fecha_reporte?>
			</td>
			<td style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('tipo_reporte')?></b>
				<br/><?=Yii::$app->params['tipo_reporte_acc_inc'][$datos_reporte->tipo_reporte]?>
			</td>
		</tr>
        
		<tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_activo')?></b>
				<br/><?=$datos_activo->codigo.' - '.$datos_activo->placa.' - '.$datos_activo->nombre?>
			</td>
            <td style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('danos_activo')?></b>
				<br/><?=$array_opciones[$datos_reporte->danos_activo]?>
			</td>
            <td style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('cotizacion_reparacion')?></b>
				<br/><?=$array_opciones[$datos_reporte->cotizacion_reparacion]?>
			</td>
        </tr>
        
		<tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('valor_cotizacion')?></b>
				<br/>$<?=$datos_reporte->valor_cotizacion?>
			</td>
            <td style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('activo_reparado')?></b>
				<br/><?=$array_opciones[$datos_reporte->activo_reparado]?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Intervención del accidente')?></b><br/>
				<?php
					foreach ($datos_reporte->intervencionAccidenteIncidenteAccidenteIncidentes as $key => $value) {
						if($value->activate == 1){
							echo "<li>".$value->intervencionAccidenteIncidente->nombre."</li>";	
						}
					}
				?>
			</td>
        </tr>
        
		<tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('franja_horario')?></b>
				<br/><?=$array_franja_horaria['label']?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_lugar_operacion')?></b>
				<br/><?=$array_lugar_operacion[$datos_reporte->id_lugar_operacion]?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_sintoma')?></b>
				<br/><?=$array_sintoma[$datos_reporte->id_sintoma]?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('lugar')?></b>
				<br/><?=$datos_reporte->lugar?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('nro_informe_policial')?></b>
				<br/><?=$datos_reporte->nro_informe_policial?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_bitacora_operacional')?></b>
				<br/><?=$datos_reporte->id_bitacora_operacional?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_area')?></b>
				<br/><?=$array_areas[$datos_reporte->id_area]?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_subproceso')?></b>
				<br/><?=$array_subprocesos[$datos_reporte->id_subproceso]?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_cargo')?></b>
				<br/><?=$array_cargos[$datos_reporte->id_cargo]?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_procedimiento_aplicado_accidente')?></b>
				<br/><?=$datos_reporte->procedimientoAplicadoAccidente->nombre?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('actor_vial')?></b>
				<br/>
				<?php
					foreach ($datos_reporte->actorVialAccidenteIncidentes AS $key => $value) {
						if($value->activate == 1){
							?><li><?=$value->actorVial->nombre?></li><?php
							
						}
					}
				?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Infraestructura_física_involucrada')?></b>
				<br/>
				<?php
					foreach ($datos_reporte->claseActivoAccidentesIncidentes AS $key => $value) {
						if($value->activate == 1){
							?><li><?=$value->claseActivo->nombre?></li><?php
							
						}
					}
				?>
			</td>
        </tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('atencion_juridica')?></b>
				<br/><?=$array_opciones[$datos_reporte->atencion_juridica]?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('area_trabajo')?></b>
				<br/><?=$array_areatrabajo[$datos_reporte->area_trabajo]?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('afecta_servicio_y_la_operación')?></b>
				<br/>
				<?php
					foreach ($datos_reporte->afecSerOpeAccIncAccIncs AS $key => $value) {
						if($value->activate == 1){
							?><li><?=$value->afectacionServicioOperacionAccidenteIncidente->nombre?></li><?php
							
						}
					}
				?>
			</td>
		</tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('maniobra_del_momento_del_suceso')?></b>
				<br/>
				<?php
					foreach ($datos_reporte->accionAccidentesIncidentes AS $key => $value) {
						if($value->activate == 1){
							?><li><?=$value->accion->nombre?></li><?php
							
						}
					}
				?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_empleado_reporta')?></b>
				<br/><?=$array_empleados[$datos_reporte->id_empleado_reporta]['identificacion'].' - '.$array_empleados[$datos_reporte->id_empleado_reporta]['nombre']?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_empleado_promotor_vial')?></b>
				<br/><?=$array_empleados[$datos_reporte->id_empleado_promotor_vial]['identificacion'].' - '.$array_empleados[$datos_reporte->id_empleado_promotor_vial]['nombre']?>
			</td>
		</tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_empleado_auxiliar_integracion')?></b>
				<br/><?=$array_empleados[$datos_reporte->id_empleado_auxiliar_integracion]['identificacion'].' - '.$array_empleados[$datos_reporte->id_empleado_auxiliar_integracion]['nombre']?>
			</td>
            <td colspan=2 align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('gravedad_accidente')?></b>
				<br/><?=Yii::$app->params['gravedad_accidente'][Yii::$app->user->identity->id_empresa][$datos_reporte->gravedad_accidente]?>
			</td>
		</tr>

        <tr>
            <td colspan=3 align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('descripcion')?></b>
				<br/><?=$datos_reporte->descripcion?>
			</td>
		</tr>

        <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Operador</h3>
			</td>
		</tr>

        <tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('id_empleado')?></b>
				<br/><?=TRIM($datos_reporte->empleado->nro_identificacion).' - '.TRIM($datos_reporte->empleado->nombre).' '.TRIM($datos_reporte->empleado->apellido)?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('fecha_ingreso')?></b>
				<br/><?=TRIM($datos_reporte->empleado->fecha_ingreso)?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('padrino')?></b>
				<br/><?=TRIM($datos_reporte->empleado->padrino->nro_identificacion).' - '.TRIM($datos_reporte->empleado->padrino->nombre).' '.TRIM($datos_reporte->empleado->padrino->apellido)?>
			</td>
		</tr>

		<tr>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('antiguedad (años)')?></b>
				<br/><?php
					$datetime1 = date_create(date('Y-m-d'));
					$datetime2 = date_create($datos_reporte->empleado->fecha_ingreso);
					$contador = date_diff($datetime1, $datetime2);
					$anios = (int)$contador->format('%y');
					$meses = round($contador->format('%m')/12,2);
					echo $anios+$meses;
				?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('nivel_experticia_operador')?></b>
				<br/><?=((($anios*12) + $meses)>6)?'Antiguo':'Nuevo';?>
			</td>
            <td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('operador_habitual_ruta')?></b>
				<br/><?=$array_opciones[$datos_reporte->operador_habitual_ruta];?>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('activate')?></b>
				<br/><?=Yii::$app->params['estado_registro'][$datos_reporte->empleado->activate];?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('partes_afectadas')?></b>
				<br/><?php
				
					foreach ($datos_reporte->lesionOperadorAccidenteIncidentes AS $key => $value) {
						if($value->activate == 1){
							echo "<li>".$value->lesionAccidenteIncidente->nombre."</li>";
						}
					}
				
				?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('tiempo_incapacidad')?></b>
				<br/><?=$datos_reporte->tiempo_incapacidad;?>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Número Teléfono')?></b>
				<br/><?=$datos_reporte->empleado->celular;?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('otro número contacto')?></b>
				<br/><?=$datos_reporte->empleado->telefono;?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('edad (años)')?></b>
				<br/><?php
					$datetime1 = date_create(date('Y-m-d'));
					$datetime2 = date_create($datos_reporte->empleado->fecha_nacimiento);
					$contador = date_diff($datetime1, $datetime2);
					$anios = (int)$contador->format('%y');
					$meses = round($contador->format('%m')/12,2);
					echo $anios+$meses;
				?>
			</td>
		</tr>

		<tr>
			<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('notas_empleado')?></b>
				<br/><?=$datos_reporte->notas_empleado;?>
			</td>
		</tr>

	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Lesionados</h3>
			</td>
		</tr>
		<?php foreach($datos_reporte->lesionadoAccidenteIncidentes AS $key => $data){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('tipo_lesionado')?></b>
					<br/><?=$data->id_rol_lesionado;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('nombre')?></b>
					<br/><?=$data->nombre;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Nro Identificación')?></b>
					<br/><?=$data->cedula;?>
				</td>
			</tr>

			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Télefono')?></b>
					<br/><?=$data->telefono;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('parte del cuerpo afectada')?></b>
					<br/><?php
						if($data->lesionAccIncLesionadoAcIncs){
							foreach ($data->lesionAccIncLesionadoAcIncs as $key1 => $value1) {
								if($value1->activate == 1){
									echo "<li>".$value1->lesionAccidenteIncidente->nombre."</li>";
								}
							}
						}
					?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('dias_incapacidad')?></b>
					<br/><?=$data->dias_incapacidad;?>
				</td>
			</tr>

			<tr>
				<td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
					<br/>
				</td>
			</tr>
		<?php }?>

	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Terceros Involucrados</h3>
			</td>
		</tr>
		<?php foreach($datos_reporte->terceroAccidentesIncidentes AS $key => $data){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('nombre')?></b>
					<br/><?=$data->nombre;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('identificación')?></b>
					<br/><?=$data->identificacion;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('télefono')?></b>
					<br/><?=$data->telefono;?>
				</td>
			</tr>

			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('marca')?></b>
					<br/><?=$data->marca->nombre;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Tipo Activo')?></b>
					<br/><?=$data->tipoActivo->nombre;?>
				</td>

				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Clase Activo')?></b>
					<br/><?=$data->claseActivo->nombre;?>
				</td>
			</tr>

			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('placa')?></b>
					<br/><?=$data->placa;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Aseguradora')?></b>
					<br/><?=$data->proveedor->descripcion;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('Inventario daños')?></b>
					<br/><?php
						foreach ($data->danosTerceroAccidentesIncidentes as $id => $value) {
							if($value->activate == 1){
								echo "<li>".$array_inventario[$value->id_zona_maquina]."</li>";
							}
						}
					?>
				</td>
			</tr>

			<tr>
				<td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
					<br/>
				</td>
			</tr>
		<?php }?>

	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Testigos</h3>
			</td>
		</tr>
		<?php foreach($datos_reporte->testigoAccidentesIncidentes AS $key => $data){?>
			<tr>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('nombre')?></b>
					<br/><?=$data->nombre;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('telefono')?></b>
					<br/><?=$data->telefono;?>
				</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
					<b><?=$data->getAttributeLabel('direccion')?></b>
					<br/><?=$data->direccion;?>
				</td>
			</tr>

			<tr>
				<td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
					<br/>
				</td>
			</tr>
		<?php }?>

	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Análisis del evento en el lugar de los hechos</h3>
			</td>
		</tr>
		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Causa Inmediata')?></b>
				<br/><?php
				foreach ($datos_reporte->cauInmAccIncs as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->causaInmediata->nombre."</li>";
					}
				}
				?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Causa Básica')?></b>
				<br/><?php
				foreach ($datos_reporte->cauBasAccIncs as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->causaBasica->nombre."</li>";
					}
				}
				?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Efecto accidente')?></b>
				<br/><?php
				foreach ($datos_reporte->efeAccIncAccIncs as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->efectoAccidenteIncidente->nombre."</li>";
					}
				}
				?>
			</td>
		</tr>
	</table>

	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr>
			<td align="center" style="border:1px solid;">
				<b><?=$datos_reporte->getAttributeLabel('Evidencias')?></b>
				<br/>
			</td>
		</tr>
		<?php
			foreach ($datos_reporte->soporteAccidentesIncidentes AS $key => $value) {
				if($value->activate == 1){
					$ext = pathinfo($value->nombre, PATHINFO_EXTENSION);
					$nombre_arch = str_replace($datos_reporte->id_accidentes_incidentes.'-registro_inc_acc-','',str_replace('.'.$ext,'',$value->nombre));

					if(strtolower($ext) == 'jpg' ||
						strtolower($ext) == 'jpeg' ||
						strtolower($ext) == 'png' ||
						strtolower($ext) == 'tiff'
					){
						?>
							<tr>
								<td align="center" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
									<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/reportes/<?=$value->nombre?>">
									<br/><label style="border:1px solid !important; text-transform: <?=Yii::$app->params['tipo_letra']?>; color:blue"><em><b><?=$nombre_arch?></b></em></label>
								</td>
							</tr>
						<?php
					}else{
						?>
							<tr>
								<td align="center" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
									<label style="border:1px solid !important; text-transform: <?=Yii::$app->params['tipo_letra']?>; color:blue">ver archivo <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> en esta misma carpeta</label>
								</td>
							</tr>
						<?php
					}
				}
			}
		?>
	</table>

	<h2 align="center">INVESTIGACIÓN</h2>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Investigación</h3>
			</td>
		</tr>

	    <tr>
			<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Versión Operador Después Del Evento')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->observacion?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Causa Inmediata')?></b>
				<br/><?php
				foreach ($datos_reporte->investigacionAccidenteIncidentes[0]->cauInmInvAccIncs as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->causaInmediata->nombre."</li>";
					}
				}
				?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Causa Básica')?></b>
				<br/><?php
				foreach ($datos_reporte->investigacionAccidenteIncidentes[0]->cauBasInvAccIncs as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->causaBasica->nombre."</li>";
					}
				}
				?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Responsabilidad del evento')?></b>
				<br/><?php
				foreach ($datos_reporte->investigacionAccidenteIncidentes[0]->rolLesionadoInvestigacionAccidenteIncidentes as $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->rolLesionado->nombre."</li>";
					}
				}
				?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Acción Correctiva')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]->accionCorrectiva->nombre;?>
			</td>
			<td colspan="2" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Acción mejora')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->investigacionAccidenteIncidenteAccionesCorrecMejors[0]->accionMejora->nombre;?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Fecha inicio reparación activo')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->fecha_inicio_reparacion_activo;?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Acción Disciplinaria')?></b>
				<br/><?=$array_especificacion_disciplinaria[$datos_reporte->investigacionAccidenteIncidentes[0]->id_especificacion_disciplinaria]?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Daño presentado en el activo')?></b>
				<br/><?php
				foreach ($datos_reporte->investigacionAccidenteIncidentes[0]->parteInvestigacionAccidenteIncidentes AS $key => $value) {
					if($value->activate == 1){
						echo "<li>".$value->parte->nombre."</li>";
					}
				}
				?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor de reparación del activo dentro de la empresa')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->valor_reparacion_activo_empresa;?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Fecha fin reparación activo')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->fecha_fin_reparacion_activo;?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Días del activo sin operar')?></b>
				<br/><?=$datos_reporte->investigacionAccidenteIncidentes[0]->tiempo_activo_sin_operar;?>
			</td>
		</tr>
	</table>

	<h2 align="center">JURÍDICA</h2>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Jurídica</h3>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Fecha audiencia')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->fecha_audiencia?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Mesa audiencia')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->mesa_audiencia?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Entrego poder representación audiencia')?></b>
				<br/><?=$array_opciones[$datos_reporte->juridicaAccidenteIncidentes[0]->cede_poder]?>
			</td>	
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Proveedor atención jurídica')?></b>
				<br/><?=$array_proveedor[$datos_reporte->juridicaAccidenteIncidentes[0]->id_proveedor]?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor atención jurídica')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_atencion_juridica?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor recuperado aseguradora')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_recuperado_aseguradora?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Resultado audiencia tránsito')?></b>
				<br/><?=$array_resultado_fallo_juridico[$datos_reporte->juridicaAccidenteIncidentes[0]->id_resultado_audiencia]?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor reserva evento')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_reserva_evento?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor pagado por operador a terceros')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_operador_terceros?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Tipo acuerdo')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->tipoAcuerdo->nombre?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Tipo afectación')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->tipoAfectacion->nombre?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor pagado por la empresa a terceros')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_empresa_terceros?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor recuperado a tercero')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_recuperado_tercero?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor pagado tercero aseguradora empresa')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_tercero_aseguradoraempresa?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor de los servicios jurídicos-polizas')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_servicios_juridicos?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Días en patio de tránsito')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->nro_dias_patios?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor parqueo en patio de tránsito')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_patio_transito?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor rodamiento')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_rodamiento?>
			</td>
		</tr>

	    <tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor grúa')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_grua?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor dejado de producir (pucro cesante)')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->valor_no_produccion?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Costo neto')?></b>
				<br/><?php
				$costo = $datos_reporte->juridicaAccidenteIncidentes[0]->valor_atencion_juridica
						- $datos_reporte->juridicaAccidenteIncidentes[0]->valor_recuperado_aseguradora
						// + $datos_reporte->juridicaAccidenteIncidentes[0]->valor_reserva_evento
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_operador_terceros
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_empresa_terceros
						- $datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_recuperado_tercero																
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_pagado_tercero_aseguradoraempresa
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_servicios_juridicos
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_patio_transito
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_rodamiento															
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_grua
						+ $datos_reporte->juridicaAccidenteIncidentes[0]->valor_no_produccion
				;
				echo number_format($costo);
				?>
			</td>
		</tr>

	    <tr>
			<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Observación costo')?></b>
				<br/><?=$datos_reporte->juridicaAccidenteIncidentes[0]->observacion_costo?>
			</td>
		</tr>
	</table>

	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
		<tr>
			<td align="center" style="border:1px solid;">
				<b><?=$datos_reporte->getAttributeLabel('Evidencias')?></b>
				<br/>
			</td>
		</tr>
		<?php
		if(isset($datos_reporte->juridicaAccidenteIncidentes)){
			foreach ($datos_reporte->juridicaAccidenteIncidentes as $key => $value) {
				if($value->activate == 1){
					if($value->soporteJuridicaAccidenteIncidentes){
						foreach ($value->soporteJuridicaAccidenteIncidentes as $key2 => $value2) {
							// echo str_replace($datos_reporte->id_accidentes_incidentes.'-registro_inc_acc_juridica-','',trim($value2['nombre']));
							// echo Yii::$app->request->baseUrl.'/uploads/reportes/'.$value2['nombre'];

							$ext = pathinfo($value2->nombre, PATHINFO_EXTENSION);
							$nombre_arch = str_replace($datos_reporte->id_accidentes_incidentes.'-registro_inc_acc_juridica-','',str_replace('.'.$ext,'',$value2->nombre));

							if(strtolower($ext) == 'jpg' ||
								strtolower($ext) == 'jpeg' ||
								strtolower($ext) == 'png' ||
								strtolower($ext) == 'tiff'
							){
								?>
									<tr>
										<td align="center" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
											<img style="max-width:500px !important;" src="<?=Yii::$app->request->BaseUrl?>/uploads/reportes/<?=$value2->nombre?>">
											<br/><label style="border:1px solid !important; text-transform: <?=Yii::$app->params['tipo_letra']?>; color:blue"><em><b><?=$nombre_arch?></b></em></label>
										</td>
									</tr>
								<?php
							}else{
								?>
									<tr>
										<td align="center" style="border:1px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
											<label style="border:1px solid !important; text-transform: <?=Yii::$app->params['tipo_letra']?>; color:blue">ver archivo <em><b style="<?=$text_transform?>"><?=$nombre_arch?></b></em> en esta misma carpeta</label>
										</td>
									</tr>
								<?php
							}
						}
					}
				}
			}
		}
		?>
	</table>

	<h2 align="center">ASEGURADORA</h2>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Generales Del Evento</h3>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Fecha reporte')?></b>
				<br/><?=$datos_reporte->aseguradoraAccidenteIncidentes[0]->fecha_reporte?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Nombre')?></b>
				<br/><?=$array_proveedor[$datos_reporte->aseguradoraAccidenteIncidentes[0]->id_proveedor]?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor reclamación')?></b>
				<br/><?=$datos_reporte->aseguradoraAccidenteIncidentes[0]->valor_reclamacion?>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Contacto aseguradora')?></b>
				<br/><?=$array_data_contacto_proveedor[$datos_reporte->aseguradoraAccidenteIncidentes[0]->id_proveedor]['nombre']?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Teléfono contacto aseguradora')?></b>
				<br/><?=$array_data_contacto_proveedor[$datos_reporte->aseguradoraAccidenteIncidentes[0]->id_proveedor]['telefono']?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Recobro aseguradora')?></b>
				<br/><?=$datos_reporte->aseguradoraAccidenteIncidentes[0]->valor_recobro?>
			</td>
		</tr>

		<tr>
			<td colspan="3" align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Valor deducible')?></b>
				<br/><?=$datos_reporte->aseguradoraAccidenteIncidentes[0]->valor_deducible?>
			</td>
		</tr>
	</table>

	<h2 align="center">CIERRE</h2>
	<table id="reporte" width="100%" style="border:0px solid; text-transform: <?=Yii::$app->params['tipo_letra']?>">
	    <tr>
            <td colspan="3" align="center" style="border:1px solid !important;<?=$text_transform?>">
				<h3>Datos Cierre</h3>
			</td>
		</tr>

		<tr>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Fallo disciplinario (grado de la falta)')?></b>
				<br/><?=$datos_reporte->cierreAccidenteIncidentes[0]->falloDisciplinario->nombre?>
			</td>
			<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Estado evento')?></b>
				<br/><?=$datos_reporte->cierreAccidenteIncidentes[0]->estadoEvento->nombre?>
			</td>
				<td align="left" style="border:1px solid !important;<?=$text_transform?>">
				<b><?=$datos_reporte->getAttributeLabel('Severidad')?></b>
				<br/><?=$datos_reporte->cierreAccidenteIncidentes[0]->severidad?>
			</td>
		</tr>
	</table>
</center>
</body>
<?php // exit();?>