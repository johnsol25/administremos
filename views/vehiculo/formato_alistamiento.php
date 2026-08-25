<?php
 // echo"<pre>-->";print_r($nro_revision);
 // echo"<pre>-->";print_r($datos_revision);
 // echo"<pre>-->";print_r($documentos);
 // die;
$id_preguntas_novedades = [];
foreach ($datos_revision as $key => $value) {
	$id_preguntas_novedades[] = $value['id_pregunta'];
}
?>
<style type="text/css">
	body{
		/*font-size: 1em;*/
	}
	table#revision{
		border-top: 2px solid #CCC; 
		border-left: 2px solid #CCC;
		border-right: 2px solid #CCC;
		border-bottom: 2px solid #CCC;
		padding: 5px;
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
<body>
<center>
	<table id="revision" width="100%">
		<tr>
			<th colspan="4"><h2><center>ALISTAMIENTO SUPERFICIAL #<?=$nro_revision?></center></h2></th>
		</tr>
		<tr>
			<th align="left">FECHA REVISIÓN</th><td><?=$datos_revision[0]['fecha_creacion']?></td>
			<th align="left">REVISIÓN POR</th><td><?=$datos_revision[0]['empleado']?></td>
		</tr>
		<tr>
			<th align="left">CÓDIGO ACTIVO</th><td><?=$datos_revision[0]['codigo_activo']?></td>
			<th align="left">PLACA</th><td><?=$datos_revision[0]['placa']?></td>
		</tr>
		<tr>
			<th align="left"><?=$datos_revision[0]['variable_control']?></th><td><?=$datos_revision[0]['valor_variable']?></td>		
			<th align="left">COMBUSTIBLE(GLS)</th><td><?=$datos_revision[0]['combustible']?></td>		
		</tr>
		<tr><th colspan="4"><br></th></tr>

		<!--Se muestra tabla descripción del alistamiento -->
		<tr>
			<th colspan="4">
                <table cellspacing="0" style="border:1px solid; font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
                    <?php
                    if(isset($definicion_formulario)){
	                    foreach ($definicion_formulario as $key => $value) {
	                        $data = explode("==>>", $value);
	                        ?>
	                        <tr>
	                            <th style="background: #08F465"><label><?= $data[0]?></label></th>
	                            <td><?= $data[1]?></td>
	                        </tr>
	                        <?php
	                    }
	                }
                    ?>
                </table>
            </th>
        </tr>

		<?php foreach ($array_seccion as $key => $value) {?>
			<tr><th colspan="4"><hr></th></tr>
			<tr>
				<th colspan="4"><center><?=$value['nombre']?></center></th>
			</tr>
			<?php
			foreach ($value['campos'] as $key1 => $value1) {
				?>
					<tr><td colspan="4" id="secciones"><b><?= trim($value1['texto_campo'])?></b></td></tr>
					<tr><td colspan="4">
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
        <?php
        $ilustrativa = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/alistamiento_superficial/revision1.jpg';
        if (file_exists($ilustrativa)){
        	?>
			<tr>
				<td colspan="2"><img src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/alistamiento_superficial/revision1.jpg"></td>
				<td colspan="2"><img src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente//<?=Yii::$app->user->identity->empresa?>/alistamiento_superficial/revision2.jpg"></td>
			</tr>
            <?php
        }
        ?>
	</table>
	<div id="legales"><b><?=$datos_revision[0]['empleado']?></b>. Acepta que realizó la inspección técnicamente de acuerdo a los parametros impartidos en capacitación y acepta todas las obligaciones legales.</div>
	<hr>

	<table width="100%" style="border: 1px solid; background: #ffe">
		<tr><th colspan="2"><h3><center>NOVEDADES REPORTADAS</center></h3></th></tr>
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
		}?>
	</table>
</center>
<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php // exit();?>
