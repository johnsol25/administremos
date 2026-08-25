<?php
ini_set('memory_limit', '-1');
 // echo"<pre>-->";echo $id_manto_externo;
 // echo "<pre>";print_r($datos_reporte[$id_manto_externo]);die;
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
<center>
	<table id="reporte" width="100%">
        <tr>
            <th colspan="6"><h2><center>REGISTRO MANTENIMIENTO #<?=$id_manto_externo?></center></h2></th>
        </tr>
        <tr>
            <th align="left" width="15%">FECHA REGISTRO</th>
            <td align="left"><?=$datos_reporte[$id_manto_externo]['fecha_registro']?></td>
            <th align="left" width="15%">CÓDIGO ACTIVO</th>
            <td align="left"><?=$datos_reporte[$id_manto_externo]['codigo']?></td>
            <th align="left" width="10%">PLACA</th>
            <td align="left"><?=$datos_reporte[$id_manto_externo]['placa']?></td>
        </tr>
        <tr>
            <th align="left">KILOMETRAJE</th>
            <td align="left"><?=$datos_reporte[$id_manto_externo]['kilometraje']?></td>
            <th align="left">ORDEN TRABAJO</th>
            <td align="left"><?=$datos_reporte[$id_manto_externo]['id_solicitud_trabajo']?></td>
            <th align="left">COSTO</th>
            <td align="left">$ <?=$datos_reporte[$id_manto_externo]['costo']?></td>
        </tr>
        <tr>
            <th align="left" width="20%">OBSERVACIONES</th><td colspan="5"><?=$datos_reporte[$id_manto_externo]['observaciones']?></td>
        </tr>
        <tr><th colspan="6"><hr/></th></tr>
        <tr><th colspan="6" align="left">EVIDENCIAS</th></tr>
		<?php
    		if(isset($datos_reporte[$id_manto_externo][0])){
	    		foreach ($datos_reporte[$id_manto_externo][0] as $key => $value) {
	    			if(isset($value['documento'])){
						if(strtolower(pathinfo($value['documento'], PATHINFO_EXTENSION)) == 'pdf'){ 
							?>
								<tr>
									<td colspan="6" align="center">
										<label style="text-transform: uppercase; color:blue">VER ARCHIVO <em><b><?=strtoupper($value['documento'])?></b></em> EN ESTA MISMA CARPETA</label>
									</td>
								</tr>
							<?php
						}else{ 
							?>
								<tr>
									<td colspan="6" align="center">
										<img class="documento" alt="<?=strtoupper($value['documento'])?>" src="<?=Yii::$app->request->BaseUrl?>/uploads/soportesot/<?=$value['documento']?>">
									</td>
								</tr>
							<?php
						}
		    		}
					?>
						<tr>
							<td colspan="6" align="center" style="color: #ccc"><hr/></td>
						</tr>
					<?php
	    		}
	    	}
    	?>
	</table>
</center>
<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</body>
<?php
	// exit();
?>
