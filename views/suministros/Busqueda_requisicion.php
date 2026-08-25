<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_ordenes_trabajo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($array_motivos);die;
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

    label{
         height: auto !important;
    }

    #formato .modal-footer{
        min-height: calc(100vh - 50px);
        max-height: calc(100vh - 0px);
        overflow-y: auto;
    }

	#formato .modal-dialog{
		width: auto;
		max-width: 90%;
	}

	#Lista_ots .modal-dialog{
		width: auto;
		max-width: 85%;
		min-height: 400px;
	}
</style>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

	// Modal para documento transaccion
    Modal::begin([
        'header'=>'DOCUMENTO TRANSACCIÓN',
        'footer'=> '',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false, 'class' => 'modal'],
    ]);
    Modal::end();

    //Modal para lista ots
    Modal::begin([
        'header'=>'<h5><b>LISTA ÓRDENES TRABAJO</b></h5>',
        'footer'=>'<div class="col-md-11"></div><div class="col-md-1 text-right"><label><button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default">Cancelar</button></label></div>',
        'id'=>'Lista_ots',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		echo '<div id="modalContent">											</div>';
    Modal::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">

					<?php 
						if(isset($permisos[2])){
							echo '<p><h6>';
							echo Html::button('<i class="glyphicon glyphicon-file"></i> Crear requisición materiales', [
								'id' => 'masiva', 
								'type' => 'button', 
								'class' => 'text-primary btn btn-primary',
								"data-toggle" => "tooltip", 
								"data-placement" => "top", 
								"data-html" => "true", 
								"data-original-title" => "<label>Crear nueva requisión materiales (ROT)</label>",
								'onclick' => "$('#loading').removeClass('hide');setTimeout(function(){crearDocumento()}, 3);"
							]);
							echo '</h6></p>';
						}
					?>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA REQUISIONES</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=suministros%2Flistarequisiciones', 'id' => '', 'method' => 'post',]); ?>
                                <br/>

								<div class="col-md-12 col-xs-12">
									<!--
									<div class = "row">
										<div class="col-md-3"><label>Id documento</label></div> 
										<div class="col-md-2">
											<input type="text" id="id_detalle_transaccion" name="id_detalle_transaccion" class="form-control">
										</div>
									</div>
									-->

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Código documento</label></div> 
										<div class="col-md-2">
											<input type="text" id="codigo_documento" name="codigo_documento" class="form-control">
										</div>
									</div>
	
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Fecha Solicitud</label></div>
										<div class="col-md-3">
											<?php
												echo DatePicker::widget([
													'name' => 'fecha_inicio',
													'id' => 'fecha_inicio',
													// 'type' => DatePicker::TYPE_INPUT,
													'options' => ['placeholder' => 'Fecha inicio'],
													'language' => 'es',
													'readonly' => true,
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
															$('#fecha_final').val('');
															$('#fecha_final').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
														}"
													]
												]);
											?>
										</div>
										<div class="col-md-1 text-center">
											<span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
										</div>
										<div class="col-md-3">
											<?php
												echo DatePicker::widget([
													'name' => 'fecha_final',
													'id' => 'fecha_final',
													// 'type' => DatePicker::TYPE_INPUT,
													'options' => ['placeholder' => 'Fecha final'],
													'language' => 'es',
													'readonly' => true,
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
														}"
													]
												]);
											?>
										</div>	
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Número Orden Trabajo</label></div>
										<div class="col-md-2">
											<input type="text" id="orden_trabajo" name="orden_trabajo" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Activo/vehículo</label></div>
										<div class="col-md-9">
											<?php
												$array = [];
												foreach ($vehiculos_empresa as $key => $value) {
													foreach ($value as $key1 => $value1) {
														if($key1 <> 'nombre')
														  $array[$value['nombre']] = $value1;
													}
												}

												echo Select2::widget([
													'id' => 'id_activo',
													'name' => 'id_activo',
													'data' => $array,
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione vehículo/id_activo ...',
														'data-id' => 'id_activo',
													],
													'pluginOptions' => ['allowClear' => true],
													'pluginEvents' => [
													   "select2:select" => "function() {
															
														}",
													   "select2:unselect" => "function() {
														   
														}" 
													]
												]);
											?>
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Parte</label></div>
										<div class="col-md-9">
											<?php
												echo Select2::widget([
													'id' => 'parte_id',
													'name' => 'parte_id',
													'data' => $array_general_parte,
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione Parte ...',
														'data-id' => 'parte_id',
													],
													'pluginOptions' => ['allowClear' => true],
													'pluginEvents' => [
													   "select2:select" => "function() {
															
														}",
													   "select2:unselect" => "function() {
														   
														}" 
													]
												]);
											?>
										</div>
									</div>
									<!--
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Descripción Extensión</label></div>
										<div class="col-md-9">
											<input type="text" id="referencia_alterna" name="referencia_alterna" class="form-control">
										</div>
									</div>
									-->
								</div>
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php // echo "<pre>";print_r($documento_transaccion);?>
<script type="text/javascript">
	var titulo_msj = '<label>Busqueda Requisiones</label>';
	var documento = <?php echo json_encode($documento_transaccion, JSON_FORCE_OBJECT)?>;
	$(document).ready(function(){
		$('#Enviar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			data = [];
			var dato_digitado = 'N';
			$(".panel-body input, .panel-body select, .panel-body textarea").each(function() {
				valor = this.value;
				if(this.id == 'origen' || this.id == 'metodo'){
					valor = null;
				}else{
					if(this.value != '')
						dato_digitado = 'S';
				}
			});

            if(dato_digitado == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir por lo menos un parámetro para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
		});
	});

	function crearDocumento(){
        $('#myModal').modal('hide');
        $("#formato").modal('show');

		var documentos_transaccion = [];
		documentos_transaccion[0] = documento;
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fformatos'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
				'permisos' : <?=json_encode($permisos)?>,
				'origen' : 'requisiciones',
				// 'permisos' : <?=($array_menu[$id_modulo]['opciones'][$id_elemento_menu]['permisos'])?json_encode($array_menu[$id_modulo]['opciones'][$id_elemento_menu]['permisos']):$permisos?>,
                // 'v' : $("#lista_vehiculos option:selected").text(),
                // 'a' : array_data_mov['nom_activo'],
                // 'bo' : {'id' : array_data_mov['id_origen'], 'nombre': array_data_mov['nom_origen']},
                // 'bd' : {'id' : array_data_mov['id_destino'], 'nombre': array_data_mov['nom_destino']},
				// 'id_v': $("#lista_vehiculos option:selected").val()
            },
            success: function (data) {
				$('#loading').addClass('hide');
                $('#formato > div > div > div.modal-footer').append("<div id='ModalContent'></div>");
                $('#formato').modal('show').find('#ModalContent').html(data);
                $('#formato > div > div > div.modal-body').remove();
                $('#formato > div > div > div.modal-header').remove();
            }
        });

		ConsultaListaOts(0);
	}

	function ConsultaListaOts(id_detalle_transaccion_parte){// alert(id_detalle_transaccion_parte)
		$('#modalContent').html('<center><img id="loading_ot" src="<?=Yii::$app->request->baseUrl?>/img/application/cargando-xs.gif" alt="Loading..." /></center>');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Flistaots'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_detalle_transaccion_parte' : id_detalle_transaccion_parte},
			success: function (data) {
				$('#modalContent').html(data);
			}
		});
	}
</script>