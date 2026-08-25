<?php
 // echo"<pre>-->";echo $id_registro_consulta;
 // echo "<pre>";print_r($datos_reporte[$id_registro_consulta]);die;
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
            <th colspan="4">
            	<h2><center>CONSULTA COMPARENDOS #<?=$datos_reporte[$id_registro_consulta]['nro_registro_consulta']?></center></h2>
            </th>
        </tr>
        <tr>
            <th align="left" width="15%">FECHA REGISTRO</th>
            <td width="20%"><?=$datos_reporte[$id_registro_consulta]['fecha_registro']?></td>
            <th align="left" width="10%">EMPLEADO</th>
            <td><?=$datos_reporte[$id_registro_consulta]['empleado']?></td>
        </tr>
        <tr><th colspan="4"><hr/></th></tr>
        <tr><th colspan="4" align="left">EVIDENCIAS</th></tr>
    	<?php
    		if(isset($datos_reporte[$id_registro_consulta][0])){
	    		foreach ($datos_reporte[$id_registro_consulta][0] as $key => $value) {
	    			if(isset($value['documento'])){
		    			?>
		    			<tr>
		    				<td colspan="4"><img class="documento" src="<?=Yii::$app->request->BaseUrl?>/uploads/registros/<?=$value['documento']?>"></td>
		    			</tr>	
		    			<?php
		    		}
	    		}
	    	}
    	?>
	</table>
</center>
</body>
<?php // exit();
?>
