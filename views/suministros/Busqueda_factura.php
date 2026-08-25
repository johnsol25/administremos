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
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA FACTURAS</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=suministros%2Flistafacturas', 'id' => '', 'method' => 'post',]); ?>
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
	var titulo_msj = '<label>Busqueda Facturas</label>';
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
</script>