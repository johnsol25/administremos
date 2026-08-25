<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
// print_r($datos);die;

// echo "<pre>";print_r($datos);die;
?>
<body>
<div class="text-right">
	<!-- <a href="javascript:anular()" class="btn btn-danger" role = "button" title="Cambiar estado" aria-label="aprobar tarea" data-pjax="0" data-confirm="¿Realmente desea anular esta tarea?" data-method="post"><span class='glyphicon glyphicon-trash'></span> Anular</a> -->
	<a href="javascript:aprobar()" class="btn btn-primary" role = "button" title="Cambiar estado" aria-label="aprobar tarea" data-pjax="0" data-confirm="¿Realmente desea aprobar esta tarea?" data-method="post"><span class='glyphicon glyphicon-ok'></span> Aprobar</a>
	<button type="button" onclick="imprimir()" class="btn btn-info"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<button type="button" class="btn btn-default" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cerrar</button>
</div>
<div id="formatoSolicitud" class = "container">
	<div class="col-lg-9" style="overflow-x:auto;">
		<table id="Ttareas" class="table table-bordered">
		<tr>
		  <td class="">
			<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
		  </td>
		  <td class="" colspan="2"><h4><b>EMPRESA</b>&nbsp;&nbsp;&nbsp;<?=Yii::$app->user->identity->empresa?></h4></td>
		  <td class="text-center" colspan="2"><h5><b>Solicitud #</b> <?=$datos['#_Solicitud']?></h5></td>
		</tr><br>
		<tr>
			<td class="" width="15%"><b>VEHÍCULO/ACTIVO</b><br><?=$datos['codigo_activo']?></td>
			<td class="" width="35%"><b>PLACA</b><br><?=$datos['placa']?></td>
			<td class="" width="35%"><b>CRITICIDAD</b><br><?=$datos['criticidad_activo']?></td>
			<td class="" width="15%"><b>KILOMETRAJE</b><br><?=$datos['kilometraje']?></td>
		</tr>
		<tr><th colspan="4" class="text-center"><?=$datos['plan_trabajo']?></th></tr>
		<tr>
			<td colspan="4">
				<table id="tareas" class="table table-bordered table-striped">
					<thead><tr class='text-center'><th width='600px'>TAREA</th><th width='150px'>Nro ejecuciones</th></tr></thead>
					<tbody style='width:125%; height:170px;display:block;overflow-y:scroll'>
					<?php
					foreach ($lista_tareas as $key => $value) {
						echo "<tr><td width='686px'>".$value['tarea']."</td><td id='ejecucion' class='text-center' width='150px'>".$value['nro_ejecuciones']."</td></tr>";
					}
					?>
					</tbody>
				</table>
				<?='<div class="text-right text-primary" style="font-size:0.8em">
					<b><em>Tiempo ejecución(hh:mm) '.$datos['tiempo_ejecucion'].'</em></b>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<b><em>Total tareas '.count($lista_tareas).'</em></b>
				</div>'?>
			</td>
		</tr>
		<tr>
			<td class=""><b>TIPO</b><br>Preventiva</td>
			<td><b>FECHA CREACIÓN</b><br><?=$datos['fecha_creacion_sol']?></td>
			<td><b>PRIORIDAD</b><br><?=$datos['prioridad_activo']?></td>
			<td><b>ESTADO</b><br><?=$datos['estado']?></td>
		</tr>
		<tr>
			<td colspan="2"><b>FECHA INICIO PROGRAMADA DE EJECUCIÓN</b><br><?=$datos['fecha_inicio_programacion']?></td>
			<td colspan="2"><b>FECHA FIN PROGRAMADA DE EJECUCIÓN</b><br><?=$datos['fecha_fin_programacion']?></td>
		</tr>
		<tr>
			<td colspan="4"><b>OBSERVACIONES Y/O PENDIENTES:</b><br/><br/><br/><br/></td>
		</tr>
		<tr style="font-size:0.7em">
			<td colspan="4">
			<table width="100%" class="text-center">
			<td width="33%"><br/><br/><br/><br/><b>___________________________________________<br>TÉCNICO DE MANTENIMIENTO</b></td>
			<td width="33%"><br/><br/><br/><br/><b>___________________________________________<br>RESPONSABLE</b></td>
			<td width="33%"><br/><br/><br/><br/><b>___________________________________________<br>RECIBE A SATISFACCIÓN</b></td>
			</table>
			</td>
		</tr>
		</table>
	</div>
</div>
</body>
<script type="text/javascript">

function aprobar(){
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Faprobaciontareas'?>',
        type: 'post',
        dataType: "json",
        data: {'id_tarea': <?=$datos['id_tarea']?>},
        success: function (data) {
        	if(data.success == 1){
        		$('#formato').modal('hide');
        		lanzaRespuesta('APROBACIÓN TAREAS', data);	
				$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');		
        	}
        }
    });
}

/*function anular(){
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fanulaciontareas'?>',
        type: 'post',
        dataType: "json",
        data: {'id_tarea': <?=$datos['id_tarea']?>},
        success: function (data) {
        	if(data.success == 1){
        		$('#formato').modal('hide');
        		lanzaRespuesta('ANULACIÓN TAREAS', data);	
				$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');		
        	}
        }
    });
}*/

function imprimir(){
	$('body').append('<div id="divImpresion" class = "container">'+$("#formatoSolicitud").html()+'</div>');
	$("#divImpresion #Ttareas").css('font-size','0.7em');
	$("#divImpresion #tareas").css('font-size','1.1em');
	$("#divImpresion #tareas tbody").css('height','100%').css('overflow-y','hidden');
	$("#divImpresion #tareas").css('width','100%');
	$('#divImpresion #tareas thead th').removeAttr("width");
	$('#divImpresion #tareas tbody td').removeAttr("width");
	$('#divImpresion #tareas tbody').css('display','');

	$('#divImpresion #tareas thead th').attr('width','50%');
	$('#divImpresion #tareas tbody td').attr('width','50%');
	$("#divImpresion #tareas #ejecucion").css('text-align','center');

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