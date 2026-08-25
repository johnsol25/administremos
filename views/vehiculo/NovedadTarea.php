<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\bootstrap\Button;

use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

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
            <div class="panel-heading"><label>Novedades tarea</label></div>
            <div class="panel-body">
                <div class="col-md-3"><label>Activo/vehículo</label></div>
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
                <div class="col-md-3"><label>Novedad Asociada</label></div>
                <div class="col-md-9">
					<?php
						$array = [];
						foreach($array_novedades AS $data){
							$array[$data['id_alistamiento']] = '('.$data['id_alistamiento'].') '.$data['novedad'];
						}

						echo Select2::widget([
							'name' => 'id_alistamiento',
							'id' => 'id_alistamiento',
							'language' => 'es',
							'size' => Select2::SMALL,
							'data' => $array,
							'value' => $id_alistamiento,
							'options' => [
								'placeholder' => 'Seleccione novedad ...',
								'class' => '',
								'data-id' => 'id_alistamiento',
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							    "select2:select" => "function() {
								}",
							    "select2:unselect" => "function() {
								}",
							    "select2:change" => "function() {
								}"
							]
						]);
					?>
					<div id = "errortareas" class="alert alert-danger hide" role="alert"><label><b>Error!</b> Debe seleccionar la novedad</label></div>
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
		// $('#errortareas').addClass('hide');
	    // if(!$.trim($('#id_alistamiento').val())){
	        // $('#errortareas').removeClass('hide');
	        // $('#aprobacion').attr("disabled", false);
	        // return false;
	    // }

	    $.ajax({
	        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardarnovedadtarea'?>',
	        type: 'post',
	        dataType: "json",
	        data: {'id_tarea': <?=$datos['id_tarea']?>, 'id_alistamiento' : $('#id_alistamiento').val()},
	        success: function (data) {
				$('#formato').modal('hide');
				lanzaRespuesta('<label>ASOCIACIÓN NOVEDAD TAREA</label>', data);
				$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>');
	        }
	    });
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);