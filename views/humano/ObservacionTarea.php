<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\bootstrap\Button;

// echo "<pre>";print_r($datos);

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }
	
    #updateModalContent label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>

<div class = "container" id="container_panel">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading"><label>Obsevaciones tarea</label></div>
            <div class="panel-body">
                <div class="col-md-3"><label>Fecha creación</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos['fecha_creacion']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Fecha inicio</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos['fecha_inicio']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Empleado</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['codigo'].' - '.$datos['activo']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Tarea</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['tarea']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Prioridad</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['prioridad']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Síntoma</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['sintoma']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Causa básica</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['causa_basica']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Zona máquina</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['zona_maquina']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Responsable</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$datos['responsable']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Observaciones Tarea</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['observacion']?></label></div>
                <br/><br/>

				<div class="col-md-3"><label>Observaciones usuarios</label></div>
				<div class="col-md-9"><label class="form-control text-left">
					<?php
					if($array_historial){
						foreach($array_historial AS $data){
							?>
								<li><?=$data['fecha_creacion'].'  -  '.$data['usuario'].'  -  <em>'.$data['observacion'].'</em>'?></li>
							<?php
						}
					}
				?>
				</label></div>

				<br/><br/>
                <div class="col-md-3"><label>Nueva Observación</label></div>
                <div class="col-md-9">
					<textarea id = "observacion" name = "observacion" class="form-control"></textarea>
					<div id = "errortareas" class="alert alert-danger hide" role="alert"><label><b>Error!</b> Debe digitar la observación</label></div>
				</div>
            </div>
        </div>
		<div class="text-right row">
			<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			<a href="javascript:guardar()" id="aprobacion" class="btn btn-primary" role = "button"  data-pjax="0" data-method="post"><span class='glyphicon glyphicon-ok'></span> Guardar</a>
		</div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	$(document).ready(function(){
	});

	function guardar(){
		$('#aprobacion').attr('disabled', true);
		$('#errortareas').addClass('hide');
	    if(!$.trim($('#observacion').val())){
	        $('#errortareas').removeClass('hide');
	        $('#aprobacion').attr("disabled", false);
	        return false;
	    }

	    $.ajax({
	        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fguardarobservaciontarearrhh'?>',
	        type: 'post',
	        dataType: "json",
	        data: {'id_tarea': <?=$datos['id_tarea']?>, 'observacion' : $('#observacion').val()},
	        success: function (data) {
				console.log('data ',data);
				$('#formato').modal('hide');
				lanzaRespuesta('<label>OBERVACIONES TAREAS</label>', data, true);
	        }
	    });
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);