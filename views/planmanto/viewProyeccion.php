<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;



/* @var $this yii\web\View */
/* @var $model app\models\Activo */

// echo "<pre>";print_r($id_area);die;
// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($cronograma);die;

?>
<style type="text/css">

</style>
<body>
	<div class="text-right">
		<?php 
		if(!isset($datos['id_orden_trabajo']) && isset($permisos[3])){?>
			<a href="javascript:aprobar()" id="aprobacion" class="btn btn-primary" role = "button" title="Cambiar estado" aria-label="Cambiar estado tarea" data-pjax="0" data-confirm="¿Realmente desea aprobar esta Solicitud?" data-method="post"><span class='glyphicon glyphicon-ok'></span> Aprobar</a>
		<?php }?>

		<button type="button" onclick="imprimir()" class="btn btn-info"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
		<button type="button" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cerrar</button>
	</div>
	<br>
	<div style="overflow-x:auto;">
		<div id="formatoSolicitud" class = "col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h3 class="panel-title text-center"><label><?=$datos['id_tarea_teorica'].' - '.$datos['tarea']?></label></h3>
				</div>
				<div class="panel-body">
					<?php
						if($id_area == Yii::$app->params['id_area_gestion_activos']){
							$label_activo = 'activo'; 
						}
						if($id_area ==  Yii::$app->params['id_area_gestion_rrhh']){
							$label_activo = 'empleado'; 
						}
					?>

					<table id ="tareas"  width = "100%" border = 0>
						<tr>
							<th width = "20%"><label><?=$label_activo?></label></th><td><label><?=$datos['activo'].' - '.$datos['nom_activo']?></label></td>
							<th width = "30%"><label>frecuencia</label></th><td><label><?=$datos['frecuencia']?></label></td>
						</tr>
						<tr>
							<th><label>valor variable actual</label></th><td><label><?=$datos['vlr_actual_var']?></label></td>
							<th><label>incremento estimado diario</label></th><td><label><?=$datos['incr_est_diario']?></label></td>
						</tr>
						<tr><th colspan = "4" class = "text-center"><hr></th></tr>
						<tr><th colspan = "4" class = "text-center"><label>programa de mantenimiento proyectado</label></th></tr>
						<tr>
							<td colspan = "4">
								<table width ="100%" class = "table table-striped table-bordered table-condensed text-center" style="font-size: 1.4em">
									<tr>
										<th width ="1%">#</th>
										<td><label>fecha ejecución</label></td>
										<td><label>valor variable</label></td>
									</tr>
									<?php
										// echo "<pre>";print_r($array_datos);
										$i=1;
										foreach ($array_datos as $key => $data) {
											?><tr>
												<td style="font-size: 0.7em !important"><?=$i?></td>
												<td style="font-size: 0.7em !important"><?=$key?></td>
												<td style="font-size: 0.7em !important"><?=number_format($data['vlr_actual_var'])?></td>
											</tr><?php
											$i++;
										} 
									?>
								</table>
							</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</body>
<script type="text/javascript">
	$(function() {
	
	});

	function imprimir(){
		$('body').append('<div id="divImpresion" class = "container">'+$("#formatoSolicitud").html()+'</div>');
		// $("#divImpresion #Ttareas").css('font-size','0.7em');
		$("#divImpresion #tareas").css('font-size','1.1em');
		$("#divImpresion #tareas tbody").css('height','100%').css('overflow-y','hidden');
		$("#divImpresion #tareas").css('width','100%');
		$('#divImpresion #tareas thead th').removeAttr("width");
		$('#divImpresion #tareas tbody td').removeAttr("width");
		$('#divImpresion #tareas tbody').css('display','');

		$('#divImpresion #tareas thead th').attr('width','50%');
		$('#divImpresion #tareas tbody td').attr('width','50%');

		var contenido = document.getElementById('divImpresion').innerHTML;
		var ventimp = window.open(' ','popimpr');

		ventimp.document.open();
		ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
		ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
		ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
		ventimp.document.write('<head>');
		ventimp.document.write('<style type="text/css">body{ margin:0px;}');
		ventimp.document.write('table, th, td{border:1px solid #ddd;border-collapse: collapse;} </style>');
		ventimp.document.write('</head><body><center>');
		ventimp.document.write(contenido);
		ventimp.document.write('</center></body></html>');
		ventimp.document.close();
		ventimp.print();
		ventimp.close();
	}
</script>