<?php
// echo"<pre>-->";print_r($nro_revision);
// echo"<pre>-->";print_r($datos_revision);die;
// echo"<pre>-->";print_r($array_images);die;
// echo"<pre>-->";print_r($definicion_formulario);
// echo"<pre>-->";print_r($soportes);die;
// echo"<pre>-->";print_r($documentos);
// echo"<pre>-->";print_r($array_auditorias);
// die;
$id_preguntas_novedades = [];
foreach ($datos_revision as $key => $value) {
	$id_preguntas_novedades[] = $value['id_pregunta'];
}
?>
<style type="text/css">
	body{
		font-size: '<?=Yii::$app->params['tamanio_letra_tabla']?>',
		text-transform: '<?=Yii::$app->params['tipo_letra']?>'
	}
	table#revision{
		/*
		border-top: 2px solid #CCC; 
		border-left: 2px solid #CCC;
		border-right: 2px solid #CCC;
		border-bottom: 2px solid #CCC;
		padding: 5px;
		*/
	}

	#secciones{
		color: #3c763d;
		background: #dff0d8;
		border-color: #d6e9c6;
		padding: 10px;
	}

	div#legales{
		background: red;
		padding: 10px;
	}
</style>

<?php
	$font_size = "font-size: ".Yii::$app->params['tamanio_letra_tabla']." !important;";
	$text_transform = "text-transform: ".Yii::$app->params['tipo_letra'].";";
?>
<body>
<?php
	if($array_images['encabezado']){
		echo $array_images['encabezado'];
		?><div style="text-align: center;"><h6><b>DOCUMENTO #<?=$nro_revision?></b></h6></div><?
	}else{
		?><div style="text-align: center;"><h2>FORMATO REVISIÓN PREOPERACIONAL #<?=$nro_revision?></h2></div><?
	}
?>
<center>
	<table id="revision" width="100%">
		<tr>
			<th align="left">FECHA REVISIÓN</th><td><?=$datos_revision[0]['fecha_reporte'].' '.$datos_revision[0]['hora_reporte']?></td>
			<th align="left">REVISIÓN POR</th><td><?=$datos_revision[0]['empleado_reporta']?></td>
		</tr>
		<tr>
			<th align="left">CÓDIGO ACTIVO</th><td><?=$datos_revision[0]['codigo_activo']?></td>
			<th align="left">PLACA</th><td><?=$datos_revision[0]['placa']?></td>
		</tr>
		<tr>
			<th align="left"><?=$datos_revision[0]['variable_control']?></th><td><?=$datos_revision[0]['valor_variable']?></td>		
			<th align="left">COMBUSTIBLE(GLS)</th><td><?=$datos_revision[0]['combustible']?></td>		
		</tr>
		<tr>
			<?php if($datos_revision[0]['empleado_operador']){?>
				<th align="left">OPERADOR</th><td colspan="3"><?=$datos_revision[0]['empleado_operador']?></td>
			<?php }?>
		</tr>
		<tr><td colspan="4"><hr></td></tr>
		<tr>
			<td colspan="4">
				<?php
					if($definicion_formulario){
						echo $definicion_formulario;
					}
				?>
			</td>
		</tr>

		<?php foreach ($array_seccion as $key => $value) {?>
			<tr><th colspan="4"><br></th></tr>
			<tr>
				<th colspan="4"><center><?=$value['nombre']?></center></th>
			</tr>
			<?php
			foreach ($value['campos'] as $key1 => $value1) {
				?>
					<tr><td colspan="4" id="secciones"><b><?= trim($value1['texto_campo'])?></b></td></tr>
					<tr><td colspan="4" style="text-transform: <?=Yii::$app->params['tipo_letra']?>;">
						<?php
						foreach ($value1['opciones'] as $key2 => $value2) {
							$checked = 'checked="checked"';
							if(in_array($key2, $id_preguntas_novedades))
								$checked = '';

							if (strlen(stristr($value2['texto_opcion'],'Nota:'))>0) {
								echo '<p>'.$value2['texto_opcion'].'</p>';
							}else{
								echo '<p><input id="'.$key2.'" type="checkbox" '.$checked.'>'."&nbsp;&nbsp;".$value2['texto_opcion'].'</p>';
							}
						}?>
					</td></tr>
				<?php
			}
		}
		?>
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
	<div id="legales" style="text-transform: <?=Yii::$app->params['tipo_letra']?>; font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>"><b><?=$datos_revision[0]['empleado_reporta']?></b>. Acepta que realizó la inspección técnicamente de acuerdo a los parametros impartidos en capacitación y acepta todas las obligaciones legales.</div>
	<hr/>

	<table width="100%" style="border: 1px solid; background: #ffe; text-transform: <?=Yii::$app->params['tipo_letra']?>; font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
		<tr><th colspan="2"><h4><center>NOVEDADES REPORTADAS</center></h4></th></tr>
		<?php foreach ($datos_revision as $key => $value) {
			?><tr><th width="50%" align='left'><h5>NOVEDAD</h5></th><th align='left'><h5>OBSERVACIONES</h5></th></tr><?php
			echo "<tr>";
			echo "<td align='left'>$value[novedad]</td>";
			echo "<td align='left'>".(($value['observaciones'] === 'null')?'-':$value['observaciones'])."</td>";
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

	<hr/>

	<?php
		$firma_empleado_reporta = !empty($value['firma_empleado_reporta'])?$value['firma_empleado_reporta']:null;
		$empleado_reporta = $value['empleado_reporta'];
	?>
	<table id = "Tfirmas" width="100%" border="0" style="font-size: 0.9em;text-align: center;">
		<tr>
			<td style="<?=$style_td?>; text-align: center;" colspan="5">
				<br/>
				<?php if($firma_empleado_reporta){ ?>
					<img id = "Imgfirma" src="data:image/png;base64,<?=$firma_empleado_reporta?>" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA">
				<?php } ?>
				<center>
				<p style = "width: 60%; color: #000;height: 1px;">________________________________________________________________________________________________</p>
				</center>
				<br/><b style="text-transform: <?=Yii::$app->params['tipo_letra']?>;"><em><?=$empleado_reporta?></em></b>
				<br/><span style="text-transform: <?=Yii::$app->params['tipo_letra']?>">Creador Revisión Preoperacional</span>
			</td>
		</tr>
	</table>

	<?php
		if($array_auditorias){
			?>
				<p><hr/></p>

				<table width="100%" style="border: 1px solid; background: #fff">
					<tr><th colspan="4"><h3><center>AUDITORIAS REALIZADAS</center></h3></th></tr>
					<tr>
						<th align='left'>FECHA AUDITORIA</th>
						<th align='left'>AUDITORIA</th>
						<th align='left'>USUARIO AUDITOR</th>
						<th>FIRMA</th>
					</tr>
						<?php
							foreach($array_auditorias AS $data_auditoria){
								echo '<tr>';
									echo '<td style="border-bottom: 1px #ccc solid !important;">'.$data_auditoria['fecha_auditoria'].'</td>';
									echo '<td style="border-bottom: 1px #ccc solid !important;">'.$data_auditoria['auditoria'].'</td>';
									echo '<td style="border-bottom: 1px #ccc solid !important;">'.$data_auditoria['empleado'].'</td>';
									echo '<td style="border-bottom: 1px #ccc solid !important;" align="center">';
									if($data_auditoria['firma']){
										$img = str_replace('data:image/png;base64,', '', $data_auditoria['firma']);
										$img = str_replace(' ', '+', $img);

										$fileData = base64_decode($img);
										//saving
										$firma = 'firma_formato_revision_preoperacional.png';
										file_put_contents($firma, $fileData);

										?><img id = "Imgfirma" src="<?=Yii::$app->request->BaseUrl.'/'.$firma?>" style = "max-width:200px; max-height:50px; border: #ccc dotted 2px !important;" alt="FIRMA"><?php
									}
									'</td>';
								echo '</tr>';
							}
						?>
				</table>
			<?php
		}
	?>
</center>
<br/>
<div style="text-align: right; text-transform: <?=Yii::$app->params['tipo_letra']?>; font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php
 // exit();
?>
