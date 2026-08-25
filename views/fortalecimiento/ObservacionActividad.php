<?php
/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\bootstrap\Button;

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($array_historial);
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
            <div class="panel-heading"><label>Detalle Actividad</label></div>
            <div class="panel-body">
				<div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Id actividad</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->attributes['id_cronograma_bitacora']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>actividad</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->attributes['actividad']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Tematicas</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$array_niveles?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Subproceso</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->subproceso->nombre?></label></div>
				<div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Modo deteccion</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$modo_deteccion?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Estado</label></div>
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['estado']?></label></div>
				<div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Fecha inicio</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['fecha_inicio']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Fecha terminación inicial</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['fecha_terminacion_inicial']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Fecha terminación</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['fecha_terminacion']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Número criticidad</label></div>
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['numero_criticidad']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Porcentaje avance</label></div>
                <div class="col-md-3"><label class="form-control text-left"><?=$datos->attributes['porcentaje_avance']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Entregable</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->attributes['entregable']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Responsable principal</label></div>  
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->attributes['responsable_principal']?></label></div>
                <div class="col-md-12 clearfix"></div>

                <div class="col-md-3"><label>Observación</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos->attributes['observacion']?></label></div>
                <div class="col-md-12 clearfix"></div>

				<div class="col-md-3 col-xs-12 text-left">
					<label>
						Seguimiento Programados <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Solo se puede crear segumientos mientras la fecha programada sea menor o igual a hoy"></span>
					</label>
				</div>
				<div id="seguimientos_programados" class="col-md-9 col-xs-12">
				<?php
					for($i=1; $i<=Yii::$app->params['nro_seguimientos_cronograma']; $i++){
						if($array_cronogramabitacorafechaseguimiento[$i-1]){
							// La fecha debe ser menor al dia actual
							$interval = date_diff(date_create($array_cronogramabitacorafechaseguimiento[$i-1]['fecha_seguimiento']), date_create(date('Y-m-d')));
							$dif_dias = $interval->format('%R%a');
							?>
								<div class="nro_seguimiento col-md-1 col-xs-2"><?=$i?>.</div>
								<div class="col-md-11 col-xs-10">
									<?=$array_cronogramabitacorafechaseguimiento[$i-1]['fecha_seguimiento'];?>
									<?php if($dif_dias <= 0){?>
										<textarea id = "id_cronograma_bitacora_fecha_seguimiento-<?=$array_cronogramabitacorafechaseguimiento[$i-1]['id_cronograma_bitacora_fecha_seguimiento']?>" name = "id_cronograma_bitacora_fecha_seguimiento-<?=$array_cronogramabitacorafechaseguimiento[$i-1]['id_cronograma_bitacora_fecha_seguimiento']?>" class="form-control"><?= $array_seguimientosxfecha[$array_cronogramabitacorafechaseguimiento[$i-1]['id_cronograma_bitacora_fecha_seguimiento']]; ?></textarea>
									<? }else{?>
										<label class="form-control"><?= $array_seguimientosxfecha[$array_cronogramabitacorafechaseguimiento[$i-1]['id_cronograma_bitacora_fecha_seguimiento']]; ?></label>
									<? }?>
								</div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
							<?php
						}
					}
				?>
				</div>
				<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
				<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
				<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

				<div class="col-md-3"><label>Seguimientos</label></div>
				<div class="col-md-9">
					<label class="form-control text-left">
						<?php
							if($array_historial){
								foreach($array_historial AS $data){
									?>
										<p>
											fecha seguimiento: <em><?=$data['fecha_creacion']?></em><br/>
											usuario : <em><?=$data['usuario']?></em><br/>
											Seguimiento: <em><?=$data['observacion']?></em><br/>
											Porcentaje Avance: <em><?=$data['porcentaje_avance']?$data['porcentaje_avance']:0?>%</em><br/>
										</p>
										<hr style="border: 0.5px solid #000 !important;"/>
									<?php
								}
							}
						?>
					</label>
				</div>

				<div class="col-md-12 clearfix"></div>
                <div class="col-md-3"><label>Nuevo Seguimiento</label></div>
                <div class="col-md-9">
					<textarea id = "seguimiento" name = "seguimiento" class="form-control"></textarea>
					<div id = "errortareas" class="alert alert-danger hide" role="alert"><label><b>Error!</b> Debe digitar el seguimiento</label></div>
				</div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(function() {
		$('[data-toggle="popover"]').popover();
	});

	function guardar(){
		var valido = 'N';var seguimientos_programados = {};
		$("#seguimientos_programados textarea").each(function() {
			if(this.value){
				seguimientos_programados[this.id] = this.value;
				valido = 'S';
			}
		});

		$('#errortareas').addClass('hide');
	    if(!$.trim($('#seguimiento').val()) && valido == 'N'){
	        $('#errortareas').removeClass('hide');
	        return false;
	    }

	    $.ajax({
	        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fguardarseguimientoactividad'?>',
	        type: 'post',
	        dataType: "json",
	        data: {
				'id_cronograma_bitacora': <?=$datos->attributes['id_cronograma_bitacora']?>,
				'seguimientos_programados' : JSON.stringify(seguimientos_programados),
				'observacion' : $('#seguimiento').val()
			},
	        success: function (data) {
				$('#Seguimiento').modal('hide');
				lanzaRespuesta('<label>Seguimiento Actividad</label>', data, false);
	        }
	    });
	}
</script>