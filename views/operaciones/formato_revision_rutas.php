<?php
 // echo"<pre>-->";print_r($id_tipo_alistamiento);
 // echo"<pre>-->";print_r($array_seccion);
 // echo"<pre>-->";print_r($datos_revision);
 // echo"<pre>-->";print_r($activo);
 // echo"<pre>-->";print_r($soportes);die;
 // echo"<pre>-->";print_r($documentos);
 // die;
$id_preguntas_novedades = [];
$data_novedades = [];
foreach ($datos_revision as $key => $value) {
	$id_preguntas_novedades[] = $value['id_pregunta'];
	$data_novedades[$value['id_pregunta']] = [
		'observaciones' => $value['observaciones'],
		'empleado_reporta' => $value['empleado_reporta'],
	];
	$firma_empleado_reporta = !empty($value['firma_empleado_reporta'])?$value['firma_empleado_reporta']:null;
	$empleado_reporta = $value['empleado_reporta'];
}

$array_plan_accion = [
	'A' => 'CORREGIR INMEDIATAMENTE',
	'B' => 'REALIZAR SEGUIMIENTO A LA CONDICIÓN',
]
?>
<style type="text/css">

</style>
<?php
	$font_size = "font-size: ".Yii::$app->params['tamanio_letra_tabla'].";";
	$text_transform = "text-transform: ".Yii::$app->params['tipo_letra'].";";
?>
<body>
	<table id="revision" width="100%">
		<tr>
			<th colspan="8">
				<?php
					if($array_images['encabezado']){
						echo $array_images['encabezado'];
						?><div style="text-align: center;"><h6><b>DOCUMENTO #<?=$nro_revision?></b></h6></div><?
					}else{
						?><div style="text-align: center;"><h2><?=$array_seccion[$id_tipo_alistamiento]['nombre'].' #'.$nro_revision?></h2></div><?php
					}
				?>
			</th>
		</tr>
		<tr><td><br/></td></tr>
		<tr>
			<th align="left" style="<?=$font_size.$text_transform?>">PLACA</th>
			<td style="<?=$font_size.$text_transform?>"><?=$activo->placa?></td>
			<th align="left" style="<?=$font_size.$text_transform?>">MARCA</th>
			<td style="<?=$font_size.$text_transform?>"><?php
				foreach($activo->marcaActivos AS $data){
					if($data->activate == 1){
						echo $data->marca->nombre;
					}
				}
			?></td>
			<th align="left" style="<?=$font_size.$text_transform?>">CLASE ACTIVO</th>
			<td style="<?=$font_size.$text_transform?>"><?=$activo->tipoActivo->nombre?></td>			
			
		</tr>
		<tr>
			<th align="left" style="<?=$font_size.$text_transform?>">PROPIETARIO</th>
			<td style="<?=$font_size.$text_transform?>"><?=$activo->nombre_propietario?></td>
			<th align="left" style="<?=$font_size.$text_transform?>">FECHA</th>
			<td style="<?=$font_size.$text_transform?>"><?=$datos_revision[0]['fecha_reporte'].' '.$datos_revision[0]['hora_reporte']?></td>			
			<th align="left" style="<?=$font_size.$text_transform?>"><?=$datos_revision[0]['variable_control']?></th>
			<td style="<?=$font_size.$text_transform?>"><?=$datos_revision[0]['valor_variable']?></td>			
		</tr>
		<tr>
			<th align="left" style="<?=$font_size.$text_transform?>">EMPRESA</th>
			<td style="<?=$font_size.$text_transform?>"><?= Yii::$app->user->identity->empresa?></td>
		</tr>
	</table>

	<hr/>

	<?php
		if($definicion_formulario){
			echo '<div>'.$definicion_formulario.'</div><br/>';
		}
	?>

	<?php if($array_seccion[$id_tipo_alistamiento]){?>
		<table border="1" cellspacing="0" cellpadding="3" style="border-collapse: collapse;border: 1px solid #ccc !important;width:100%;">
			<tr>
				<th rowspan="2" style="<?=$font_size.$text_transform?>;width: 1% !important">Item</th>
				<th rowspan="2" style="<?=$font_size.$text_transform?>;width: 40px !important">Descripción del defecto</th>
				<th colspan="5" style="<?=$font_size.$text_transform?>">Bimestre</th>
			</tr>
			<tr>
				<th style="width: 1% !important;<?=$font_size.$text_transform?>;">A</th>
				<th style="width: 1% !important;<?=$font_size.$text_transform?>;">B</th>
				<th style="width: 10% !important;<?=$font_size.$text_transform?>;">Observaciones</th>
				<th style="width: 10% !important;<?=$font_size.$text_transform?>;">Plan de acción</th>
				<th style="width: 10% !important;<?=$font_size.$text_transform?>;">Responsable</th>
			</tr>

			<?php
				$array_conteo_fallas = [];
				foreach ($array_seccion[$id_tipo_alistamiento]['campos'] AS $keycampos => $campos) {
					$i = 0;
					if($campos['tipo_campo_campo'] == 'title'){
						?>
							<tr><th colspan="7" style="background: #dff0d8;border-color: #d6e9c6;border-radius: 4px;<?=$font_size.$text_transform?>;">
								<?=$campos['texto_campo']?>
							</th></tr>
						<?php
					}else{
						foreach($campos['opciones'] AS $keyopciones => $opciones){
							$checked_a = '';
							$checked_b = '';
							$plan_accion = '';
							if(in_array($keyopciones, $id_preguntas_novedades)){
								// $array_conteo_fallas[] = TRIM($opciones['valor_opcion']);

								$plan_accion = $array_plan_accion[$opciones['valor_opcion']];
								// $array_conteo_fallas[TRIM($opciones['valor_opcion'])] = count($array_conteo_fallas[TRIM($opciones['valor_opcion'])])+1;

								$key = TRIM($opciones['valor_opcion']);
								$count = is_array($array_conteo_fallas[$key] ?? null) 
									? count($array_conteo_fallas[$key]) 
									: 0;
								$array_conteo_fallas[TRIM($opciones['valor_opcion'])] = $count+1;								
								switch (TRIM($opciones['valor_opcion'])) {
									case 'A':
										$checked_a = 'X';
										
										break;
									case 'B':
										$checked_b = 'X';
										break;
								}
							}
							?>
								<tr>
								
									<?php if($i == 0){?>
										<th align="left" rowspan = "<?=count($campos['opciones'])?>" style="writing-mode: vertical-lr;transform: rotate(180deg);padding:10px 5px;<?=$font_size.$text_transform?>;">
											<?=$campos['texto_campo']?>
										</th>
									<?php }?>
									<td align="left" style="<?=$font_size.$text_transform?>"><small><?=$opciones['texto_opcion']?></small></td>
									<td style="<?=$font_size.$text_transform?>"><small><b><?=$checked_a?></b></small></td>
									<td style="<?=$font_size.$text_transform?>"><small><?=$checked_b?></small></td>
									<td style="<?=$font_size.$text_transform?>"><small><?=$data_novedades[$keyopciones]['observaciones']?></small></td>
									<td style="<?=$font_size.$text_transform?>"><small><?=$plan_accion;?></small></td>
									<td style="<?=$font_size.$text_transform?>"><small><?=$data_novedades[$keyopciones]['empleado_reporta']?></small></td>
								</tr>
							<?php
							$i++;
						}
					}
				}
			?>
		</table>
	<?php }?>
	<br/>

	<?php
		// echo "<pre>";print_r($array_conteo_fallas);
		$nbsp = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
		$aprobo_revision = 'Si';
		$requiere_accion_correctiva = 'No';
		$accion_correctiva = 'No, no requiere acciones correctivas';
		if($array_conteo_fallas['A']>0 || $array_conteo_fallas['B']>4){
			$aprobo_revision = 'No';
			$requiere_accion_correctiva = 'Si';
			$accion_correctiva = 'Realice las reparaciones necesarias para subsanar la condición';
		}
	?>
	
	<table width="100%" style="background-color: #f5f5f5;padding: 10px;border-radius: 10;border-style: double;border-color: #ddd;">
		<tr>
			<th align="left" style="width:30%;<?=$font_size.$text_transform?>; ">¿El vehículo requiere acciones correctivas?</th>
			<td style="<?=$font_size.$text_transform?>"><em><u><?=$requiere_accion_correctiva?></u></em></td>
		</tr>
		<tr>
			<th align="left" style="<?=$font_size.$text_transform?>">¿Cuales?</th>
			<td style="<?=$font_size.$text_transform?>"><em><u><?=$accion_correctiva?></u></em></td>
		</tr>
		<tr><td colspan="2">&nbsp;</td></tr>
		<tr>
			<th align="left" style="<?=$font_size.$text_transform?>">Vehículo aprobó revisión preventiva</th>
			<td style="<?=$font_size.$text_transform?>"><em><?=$aprobo_revision?></u></em></td>
		</tr>
	</table>
	<br/><br/>
	
	<table id = "Tfirmas" width="100%" border="0" style="text-align: center;">
		<tr>
			<td style="text-align: center;<?=$font_size.$text_transform?>; ">
				<br/>
				<?php if($firma_empleado_reporta){ ?>
					<img id = "Imgfirma" src="data:image/png;base64,<?=$firma_empleado_reporta?>" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA">
				<?php } ?>
				<center>
				<p style = "width: 60%; color: #000;height: 1px;">________________________________________________________________________________________________</p>
				</center>
				<br/><b><?=$empleado_reporta?></b>
			</td>
		</tr>
	</table>
	
	<table>		
		<!-- IMAGENES ILUSTRATIVAS -->
		<?php
			$img1= null;
			$ilustrativa1 = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img1'];
			if (file_exists($ilustrativa1) && $array_images['img1']){
				$img1 = Yii::$app->request->BaseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img1'];
			}

			$img2 = null;
			$ilustrativa2 = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img2'];
			if (file_exists($ilustrativa2) && $array_images['img2']){
				$img2 = Yii::$app->request->BaseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img2'];
			}

			$cols = 4;
			if ($img1 && $img2){
				$cols = 2;
			}

			if ($img1 || $img2){
				?><tr><td colspan="4"><hr/></td></tr><?php
				?><tr><?php
				if ($img1){
					?>
						<td colspan="<?=$cols?>" style="text-align: center;">
							<img class="imagen-redimensionada" src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/<?=$array_images['img1']?>">
						</td>
					<?php
				}

				if ($img2){
					?>
						<td colspan="<?=$cols?>" style="text-align: center;">
							<img class="imagen-redimensionada" src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/<?=$array_images['img2']?>">
						</td>
					<?php
				}
				?></tr><?php
			}
		?>
	</table>
	<hr/>

	<div id="legales" style="background: red;padding: 10px;color: #fff;<?=$font_size.$text_transform?>"><b><?=$datos_revision[0]['empleado_reporta']?></b>. Acepta que realizó la inspección técnicamente de acuerdo a los parametros impartidos en capacitación y acepta todas las obligaciones legales.</div>
	<hr/>	

	<table width="100%" style="border: 1px solid; background: #ffe;<?=$font_size.$text_transform?>;">
		<tr><th colspan="2"><center>NOVEDADES REPORTADAS</center></th></tr>
		<tr><th colspan="2"><br/></th></tr>
		<?php foreach ($datos_revision as $key => $value) {
			?><tr><th width="50%" align='left'>NOVEDAD</th><th align='left'>OBSERVACIONES</th></tr><?php
			echo "<tr>";
			echo "<td align='left'><small>$value[novedad]</small></td>";
			echo "<td align='left'><small>".(($value['observaciones'] === 'null')?'-':$value['observaciones'])."</small></td>";
			echo "</tr>";
			echo "<tr><td colspan='2' align='center'>";
				$c=0;
				if(isset($documentos[$value['id_alistamiento']])){
					foreach ($documentos[$value['id_alistamiento']] as $soporte) {
					    if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/alistamiento/'.$soporte)){
					        echo '<img width="300" height="300" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/alistamiento/'.$soporte.'"> ';
					    }
					    if($c == 3){$c=0;echo "<br>";}
					    $c++;
					}
				}
				
			echo "<hr></td></tr>";
		}
		if(isset($soportes) && !empty($soportes)){
			?><tr>
				<th colspan="2"><h3><center>IMAGENES SOPORTE</center></h3></th><hr>
			</tr>
			<tr>
				<th class="col-md-12"><?php
					$c=0;
					foreach ($soportes as $data_soporte2) {
						foreach ($data_soporte2 as  $soporte2) {
							// echo $soporte2;
							?>
								<img src="<?=$soporte2?>" class="image">
							<?php
							if($c == 3){$c=0;echo "<br>";}
							$c++;
						}
					}?>
				</th>
			</tr><?php
		}?>
	</table>

	<div style="text-align: right;<?=$font_size.$text_transform?>"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php 
 // exit();
?>