<?php
// echo"<pre>-->";print_r($nro_revision);
// echo"<pre>-->";print_r($datos_revision);
// echo"<pre>-->";print_r($array_seccion);
//  die;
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

	textarea{
		resize: none;
		border: none;
		width: 100%;
		background: none;
	}
</style>
<body>
	<center>
		<table id="revision" width="100%">
			<tr>
				<th colspan="4"><h2><center>REVISION PREOPERACIONAL #<?=$nro_revision?></center></h2></th>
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

			<tr>
				<?php if($datos_revision[0]['empleado_operador']){?>
					<th align="left">OPERADOR</th><td colspan="3"><?=$datos_revision[0]['empleado_operador']?></td>
				<?php }?>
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
									echo '<p><input id="'.$key2.'" type="checkbox" '.$checked.' disabled = "disabled">'."&nbsp;&nbsp;".$value2['texto_opcion'].'</p>';
								}
							}?>
						</td></tr>
					<?php
				}
			}
			?>
			<?php
			$ilustrativa = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/revision1.jpg';
			if (file_exists($ilustrativa)){
				?>
				<tr>
					<td colspan="2"><img src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/revision1.jpg"  style = "width: 400px"></td>
					<td colspan="2"><img src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente//<?=Yii::$app->user->identity->empresa?>/revision2.jpg" style = "width: 400px"></td>
				</tr>
				<?php
			}
			?>
		</table>
	</center>
	<div id="legales"><b><?=$datos_revision[0]['empleado']?></b>. Acepta que realizó la inspección técnicamente de acuerdo a los parametros impartidos en capacitación y acepta todas las obligaciones legales.</div>
	<hr>
	<table width="100%" style="border: 1px solid; background: #ffe" border=1>
		<tr><th colspan="2"><h3><center>Novedades reportadas</center></h3></th></tr>
		<tr><th width="50%" align='left'>Novedad</th><th align='left'>Observaciones</th></tr>
		<?php foreach ($datos_revision as $key => $value) {
			echo "<tr><td align='left'>$value[novedad]</td>";
			echo "<td align='left'>".(($value['observaciones'] === 'null')?'-':$value['observaciones'])."</td></tr>";
		}?>
	</table>
	<hr>

	<h4 class ="text-center">AUDITORIA REVISIÓN</h4>
	<table width="100%" class="table table-bordered table-condensed">
		<tr>
			<th width='10px' class="text-center">#</th>
			<th width='300px' class="text-center">NOVEDAD</th>
			<th width='40px' class="text-center">USUARIO</th>
			<th width='40px' class="text-center">FECHA</th>
		</tr>
		<?php foreach ($array_auditorias as $key => $value) { ?>
			<tr>
				<th class="text-center"><?=($key+1)?></th>
				<td><textarea disabled="disabled" rows='1'><?=$value['novedad']?></textarea></td>
				<td class="text-center"><?=$value['usuario']?></td>
				<td class="text-center"><?=$value['fecha']?></td>
			</tr>
		<?php }?>
	</table>
	
	<br>
	<textarea id = "auditoria" class="form-control" rows ="4" style="border: 1px solid; background: #f9f9f9" placeholder ="Digite nueva auditoria"></textarea>
	<br>
	<div class="text-right">
		<a href="javascript:guardarAuditoria()" id="aprobacion" class="btn btn-primary" role = "button"><span class='glyphicon glyphicon-floppy-saved'></span> Guardar / Cerrar</a>
	</div>

</body>
<script type="text/javascript">
	$(document).ready(function(){
		setTextareaHeight($('textarea'));  
	});


	function setTextareaHeight(textareas) {
		textareas.each(function () {
			var textarea = $(this);
			if ( !textarea.hasClass('autoHeightDone') ) {
				textarea.addClass('autoHeightDone');
				var extraHeight = parseInt(textarea.css('padding-top')) + parseInt(textarea.css('padding-bottom')), // to set total height - padding size
				h = textarea[0].scrollHeight - extraHeight;
				// init height
				textarea.height('auto').height(h);
				textarea.bind('keyup', function() {
					textarea.removeAttr('style'); // no funciona el height auto
					h = textarea.get(0).scrollHeight - extraHeight;
					textarea.height(h+'px'); // set new height
				});
			}
		})
	}






	function guardarAuditoria(){
		if(!$('#auditoria').val()){
			$('#formato').modal('hide');return false;
		}
		
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardarauditoria'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {'nro_revision': <?=$nro_revision?>, auditoria: $('#auditoria').val()},
            success: function (data) {
            	lanzaRespuesta('<label>AUDITORIA REVISIÓN PRE OPERACIONAL</label>', data);
            	if(data.success == 1){
	        		$('#formato').modal('hide');
				}
            }
        });
	}
</script>
<?php // exit();?>
