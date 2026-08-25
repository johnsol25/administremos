<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
// echo "<pre>";print_r($lista_tareas)."</pre>";
// echo "<pre>";print_r($datos);die;
if(isset($datos['permisos'])){
	foreach ($datos['permisos'] as $key => $value) {
		$permisos_dados[$key] = $value;
	}
}
?>
<style type="text/css">
	#lineaFirma {
	    display: block;
	    height: 1px;
	    border: 0;
	    border-top: 1px solid #000;
	    margin: 0px 13px;
	}
	
	#formatoSolicitud #Ttareas .logoSigman{
		width: 200px;
		height: 70px;
		background: #FFFFFF;
		border-radius: 2px;
		position: relative;
		top: 4px;
		padding: 1px 1px;
	}
	
	#formatoSolicitud table #tareas td{
		font-size: 9px !important;
	}
</style>
<body>
<div class="text-right">
	<?php 
	if(isset($datos['id_solicitud_trabajo']) && isset($permisos_dados[3])){?>
		<a href="javascript:aprobar()" id="aprobacion" class="btn btn-primary" role = "button" title="Cambiar estado" aria-label="Cambiar estado tarea" data-pjax="0" data-confirm="¿Realmente desea aprobar esta Solicitud?" data-method="post"><span class='glyphicon glyphicon-ok'></span> Aprobar</a>
	<?php }?>

	<button type="button" onclick="imprimir()" class="btn btn-info"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<button type="button" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cerrar</button>
</div>
<br>
<div style="overflow-x:hidden;">
	<div id="formatoSolicitud" class = "container">
		<div class="col-lg-9" style="overflow-x:auto;">
			<table id="Ttareas" class="table table-bordered">
				<tr>
				  <td width="20%">
					<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
				  </td>
				  <td colspan="2"><h4><b>EMPRESA</b>&nbsp;&nbsp;&nbsp;<?=Yii::$app->user->identity->empresa?></h4></td>
				  <td class="text-center" width="10%">
				  	<h6><label>Solicitud #</b> <?=(isset($datos['id_solicitud_trabajo']))?$datos['id_solicitud_trabajo']:$datos['id_orden_trabajo']?></label></h6>
				  </td>
				</tr>

				<tr>
					<td colspan="4">
						<div id = "errortareas" class="alert alert-danger hide" role="alert"></div>
						<table id="tareas" class="table table-bordered table-striped">
							<thead><tr class='text-center'>
								<th width='550px'>TAREA</th>
								<th width='100px'>EJECUCIONES</th>
								<th width='100px'>ACTIVO</th>
								<?php if(!isset(Yii::$app->params['consumo_ws_infomante'])){?>
									<th class='text-center'><input type="checkbox" id='checkTodos' checked></th>
								<?php }?>
							</tr></thead>
							<tbody style=''>
							<?php
							foreach ($lista_tareas as $key => $value) {
								echo "<tr>";
								echo "<td>".$value['tarea']."</td>";
								echo "<td id='ejecucion' class='text-center'>".$value['nro_ejecuciones']."</td>";
								echo "<td>".$value['activo']."</td>";
								if(!isset(Yii::$app->params['consumo_ws_infomante'])){
									echo "<td class='text-center'><input type='checkbox' class='tareas' value='".$value['id_tarea']."' checked></td>";
								}
								echo "</tr>";
							}
							?>
							</tbody>
						</table>
					</td>
				</tr>

				<tr>
					<td><b>TIPO</b><br>Correctiva</td>
					<td colspan="2"><b>FECHA CREACIÓN</b><br><?=$datos['fecha_creacion']?></td>
					<td><b>ESTADO</b><br><?=$datos['estado']?></td>
				</tr>

				<?php if(isset($datos['empleados'])){?>
                <tr>
                    <td colspan="4">
                        <table id="empleados" class="table table-bordered table-striped">
                            <thead><tr class='text-center'>
				                <th width='35%'>EMPLEADO</th>
				                <th width='10%' class = "text-center">TIEMPO</th>
				                <th width='55%'>TAREA</th>
                            </tr></thead>
                            <tbody>
                                <?php
									foreach ($datos['empleados'] as $key => $value) {
										// gmdate('H:i:s', floor($value['tiempo'] * 3600));
										echo '<tr>';
										echo '<td>'.$value['nombre'].'</td>';
										echo '<td width="10%" align="center">'.gmdate('H:i:s', floor($value['tiempo'] * 3600)).'</td>';
										echo '<td>'.$value['tarea'].'</td>';
										echo '</tr>';
									}
                                ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <?php } ?>

				<?php if(isset($datos['repuestos'])){?>
				<tr>
					<td colspan="4">
						<table id="tareas" class="table table-bordered table-striped">
							<thead><tr class='text-center'>
								<th width='90%'>NOMBRE REPUESTO</th>
								<th width='10%' align="center">CANTIDAD</th>
							</tr></thead>
							<tbody>
							<?php
								foreach ($datos['repuestos'] as $key => $value) {
									echo '<tr>';
									echo '<td>'.$value['nombre'].'</td>';
									echo '<td width="10%" align="center">'.$value['cantidad'].'</td>';
									echo '</tr>';
								}
							?>
							</tbody>
						</table>
					</td>
				</tr>
				<?php } ?>

				<tr>
					<td colspan="2"><b>FECHA INICIO PROGRAMADA DE EJECUCIÓN</b><br><?=(isset($datos['fecha_entrega']))?$datos['fecha_entrega']:$datos['fecha_inicio']?></td>
					<td colspan="2"><b>FECHA FIN PROGRAMADA DE EJECUCIÓN</b><br><?=(isset($datos['fecha_entrega']))?$datos['fecha_entrega']:$datos['fecha_fin']?></td>
				</tr>

				<tr>
					<td colspan="4"><b>OBSERVACIONES Y/O PENDIENTES:</b><br/><br/><br/>
						<?=$datos['observacion']?>
					</td>
				</tr>

				<tr style="font-size:0.7em">
					<td colspan="4">
						<table width="100%">
							<tr>
								<td width="33%" style="text-align: center;">
									<br/><br/><br/><br/>
									<hr id="lineaFirma">
									<b>TÉCNICO DE MANTENIMIENTO</b>
								</td>
								<td width="33%" style="text-align: center;">
									<br/><br/><br/><br/>
									<hr id="lineaFirma">
									<b>RESPONSABLE</b>
								</td>
								<td width="33%" style="text-align: center;">
									<br/><br/><br/><br/>
									<hr id="lineaFirma">
									<b>RECIBE A SATISFACCIÓN</b>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>

			<div class="text-center">
				<?php
				if(isset($datos['documentos']) && count($datos['documentos']) > 0){
					echo'<h4>DOCUMENTOS AGREGADOS A LA ORDEN</h4>';
					foreach ($datos['documentos'] as $key => $value) {
						if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/soportesot/'.$value['nombre'])){
							echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/soportesot/'.$value['nombre'].'"><hr>';
						}

						if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/mantosexternos/'.$value['nombre'])){
							echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/mantosexternos/'.$value['nombre'].'"><hr>';
						}
					}
				}
				?>
			</div>
		</div>
	</div>
</div>
</body>
<script type="text/javascript">
var titulo_msj = '<label>APROBACIÓN SOLICITUDES</label>';
$(function() {
   $(" #checkTodos").change(function () {
		$("#errortareas").html('');
		$('#errortareas').addClass('hide');
		$("#tareas input:checkbox").prop('checked', $(this).prop("checked"));
  });

   $(".tareas").change(function () {
		$("#errortareas").html('');
        $('#errortareas').addClass('hide');
   		$("#checkTodos").prop('checked', true);
        $(".tareas").each(function() {
             if(!$(this).is(':checked'))
             	$("#checkTodos").prop('checked', false);
        });
  });
});

function aprobar(){
	$('#aprobacion').attr('disabled',true);
	var tareas_descartadas = '';var validacion = 'N';	
    $(".tareas").each(function() {
         if(!$(this).is(':checked'))
         	tareas_descartadas+= $(this).val()+',';
        else
        	validacion = 'S';
    });

    if(validacion == 'N'){
		$("#errortareas").html('<b>Error!</b> Debe elegir por lo menos una tarea</div>');
        $('#errortareas').removeClass('hide');
        $('#aprobacion').attr("disabled", false);
        return false;
    }

    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Faprobacionsolicitudesrrhh'?>',
        type: 'post',
        dataType: "json",
        data: {'id_solicitud_trabajo' : <?=(isset($datos['id_solicitud_trabajo']))?$datos['id_solicitud_trabajo']:'0'?>, 'tareas_descartadas': tareas_descartadas},
        success: function (data) {
        	if(data.success == 1){
        		$('#formato').modal('hide');
        		lanzaRespuesta(titulo_msj, data);
				$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');		
        	}
        }
    });
}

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