<?php
 // echo"<pre>-->";echo $id_accidentes_incidentes;
 // echo "<pre>";print_r($datos_reporte[$id_accidentes_incidentes]);die;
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
			<th rowspan="4" style="width: 10%">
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
			<th rowspan="3">REPORTE INCIDENTES/ACCIDENTES #<?=$id_accidentes_incidentes?></th>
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
       echo "<h2><center>REPORTE INCIDENTES/ACCIDENTES #".$id_accidentes_incidentes."</center></h2></th>";
	}
?>
<center>
	<table id="reporte" width="100%" border = 1>
        <tr>
            <th align="left" width="15%">FECHA SUCESO</th>
            <td><?=$datos_reporte[$id_accidentes_incidentes]['fecha_reporte']?></td>
            <th align="left">TIPO REPORTE</th>
            <td><?=Yii::$app->params['tipo_reporte_acc_inc'][$datos_reporte[$id_accidentes_incidentes]['tipo_reporte']]?></td>
        </tr>		
        <tr>
            <th align="left">LUGAR</th>
            <td colspan="3"><?=$datos_reporte[$id_accidentes_incidentes]['lugar']?></td>
        </tr>
        <tr>
            <th align="left">ACTIVO</th>
            <td><?=$datos_reporte[$id_accidentes_incidentes]['vehiculo']?></td>        	
            <th align="left">EMPLEADO</th>
            <td><?=$datos_reporte[$id_accidentes_incidentes]['empleado']?></td>
        </tr>		
        <tr>
            <th align="left">CAUSA</th>
            <td><?=$datos_reporte[$id_accidentes_incidentes]['causa']?></td>
            <th align="left">CLASE</th>
            <td><?=Yii::$app->params['clase_accidente'][Yii::$app->user->identity->id_empresa][$datos_reporte[$id_accidentes_incidentes]['clase_accidente']]?></td>
        </tr>
        <tr>
            <th align="left">GRAVEDAD</th>
            <td><?=Yii::$app->params['gravedad_accidente'][Yii::$app->user->identity->id_empresa][$datos_reporte[$id_accidentes_incidentes]['gravedad_accidente']]?></td>
            <th align="left">COSTO</th>
            <td><?=$datos_reporte[$id_accidentes_incidentes]['costo']?></td>
        </tr>
		<tr>
            <th align="left">FAVORABILIDAD</th><td colspan="3"><?=$datos_reporte[$id_accidentes_incidentes]['favorabilidad']?></td>
        </tr>	
		<tr>
            <th align="left">DESCRIPCIÓN</th><td colspan="3"><?=$datos_reporte[$id_accidentes_incidentes]['descripcion']?></td>
        </tr>
        <tr><th colspan="4"><hr/></th></tr>
        <tr><th colspan="4" align="left">ATENCION POLICIAL</th></tr>
        <tr>
        	<td colspan="4">
	        	<table width="100%">
	        		<tr>
			            <td width="20%"><b>Identificación agente</b></td>
			            <td align="left"><?=$datos_reporte[$id_accidentes_incidentes]['ident_agente']?></td>
			            <td width="15%"><b>Nombre Agente</b></td>
			            <td align="left"><?=$datos_reporte[$id_accidentes_incidentes]['nom_agente']?></td>
			            <td width="10%"><b>Informe</b> 
			            	<?php
			            		if($datos_reporte[$id_accidentes_incidentes]['informe_agente'])
			            			echo "<input type='checkbox' checked='checked'>";
			            		else
			            			echo "<input type='checkbox'>";
			            	?>
			            </td>
			            <td width="14%"><b>Ambulancia</b> 
			            	<?php
			            		if($datos_reporte[$id_accidentes_incidentes]['ambulancia'])
			            			echo "<input type='checkbox' checked='checked'>";
			            		else
			            			echo "<input type='checkbox'>";
			            	?>
			            </td>
		        	</tr>
				</table>
			</td>
        </tr>
        <tr><th colspan="4"><hr/></th></tr>
        <tr><th colspan="4" align="left">VEHÍCULO TERCERO</th></tr>   
        <tr>
        	<td colspan="4">
        		<table width="100%">
			    	<?php
			    		if(isset($datos_reporte[$id_accidentes_incidentes][0])){
				    		foreach ($datos_reporte[$id_accidentes_incidentes][0] as $key => $value) {
				    			if(isset($value['marca'])){
					    			?>
					    			<tr>
					    				<td width="7%"><b>Marca</b></td><td width="22%" align="left"><?=$value['marca']?></td>
					    				<td width="7%"><b>Placa</b></td><td width="7%" align="left"><?=$value['placa']?></td>
					    				<td width="20%"><b>Nombre aseguradora</b></td><td align="left"><?=$value['nombre_aseguradora']?></td>
					    			</tr>	
					    			<?php
					    		}
				    		}
				    	}
			    	?>
    			</table>
    		</td>
        </tr>
        <tr><th colspan="4"><hr/></th></tr>
        <tr><th colspan="4" align="left">TESTIGOS</th></tr>
        <tr>
        	<td colspan="4">
        		<table width="100%">
			    	<?php
			    		if(isset($datos_reporte[$id_accidentes_incidentes][1])){
				    		foreach ($datos_reporte[$id_accidentes_incidentes][1] as $key => $value) {
				    			if(isset($value['testigo'])){
					    			?>
					    			<tr>
					    				<td width="8%"><b>Nombre</b></td><td><?=$value['testigo']?></td>
					    				<td width="9%"><b>Télefono</b></td><td width="11%" align="left"><?=$value['telefono']?></td>
					    				<td width="9%"><b>Dirección</b></td><td><?=$value['direccion']?></td>
					    			</tr>	
					    			<?php
					    		}
				    		}
				    	}
			    	?>
    			</table>
    		</td>
        </tr>
        <tr><th colspan="4"><hr/></th></tr>
        <tr><th colspan="4" align="left">EVIDENCIAS</th></tr>
    	<?php
    		if(isset($datos_reporte[$id_accidentes_incidentes][2])){
	    		foreach ($datos_reporte[$id_accidentes_incidentes][2] as $key => $value) {
	    			if(isset($value['documento'])){
		    			?>
		    			<tr>
		    				<td colspan="4"><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/reportes/<?=$value['documento']?>"></td>
		    			</tr>	
		    			<?php
		    		}
	    		}
	    	}
		
    		if(isset($datos_reporte[$id_accidentes_incidentes][3])){
	    		foreach ($datos_reporte[$id_accidentes_incidentes][3] as $key => $value) {
	    			// echo "<pre>";print_r($value['soporte']);
	    			if(isset($value['soporte'])){
	    				?>
		    			<tr>
		    				<td colspan="4"><img class="documento" src="<?=$value['soporte']?>"></td>
		    			</tr>	
		    			<?php
		    		}
	    		}
	    	}
    	?>

	</table>
</center>
</body>
<?php // exit();?>