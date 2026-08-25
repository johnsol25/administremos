<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoRestriccion;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view fuec");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

$style_tabla="border: 1px solid #ddd; 
		width: 100%; 
		max-width: 100%; 
		margin-bottom: 0px; 
		border-spacing: 0;
		border-collapse: collapse;";

$style_th="text-align: CENTER;
        padding: 5px;
        font-size:".Yii::$app->params['tamanio_letra_tabla']." !important;
        text-transform:".Yii::$app->params['tipo_letra']." !important; 
		border: 1px solid #ddd;";

$style_td="padding: 5px;
        font-size:".Yii::$app->params['tamanio_letra_tabla']." !important;
        text-transform:".Yii::$app->params['tipo_letra']." !important; 
		border: 1px solid #ddd;";
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }


    #titulo .logoSigman{
        width: 200px;
        height: 70px;
        background: #FFFFFF;
        border-radius: 2px;
        position: relative;
        top: 4px;
        padding: 1px 1px;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo)?></label></h4></div>
                <div class="panel-body">
					<div class="col-md-12 col-xs-12">
						<p>
							<?php 
								echo Html::button('<span class="glyphicon glyphicon-print" aria-hidden="true"></span> Imprimir',
									[
									'id' => 'btnImprimir',
									// 'class'=>'text-black',
									'class' => 'btn btn-md btn-info',
									'onclick' => "imprimir()",
									'data-toggle'=>'tooltip',
									'data-html'=> 'true',
									'data-placement'=>'bottom',
									'title' => '<label>Imprimir Reporte</label>',
								]);
								echo "&nbsp;";							
								echo Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span> Descargar', 
								['pdfreporteautogestionpesv', 'anio' => $anio], 
								[
									'id' => 'btnDescargar',
									'data-method' => 'POST',
									// 'data-params' => ['id_empleado' => $model->id_empleado],
									'data-pjax' => '0',
									'class' => 'btn btn-md btn-default',
									'title' => '<label>Descargar Reporte</label>',
									'onclick' => "descargar()",
									'data-toggle'=>'tooltip',
									'data-html'=> 'true',
									'data-placement'=>'bottom',
								]);
							?>
						</p>
					</div>
                    <div class="col-md-12 clearfix"><br/></div>
					<?php
						$form = ActiveForm::begin([
							'options'=>['id'=>'formulario_prueba','enctype'=>'multipart/form-data'],
							 // important
						]); ?>
						<div class="col-md-12 col-xs-12">
							<div class="col-md-1">
								<label>Reporte Año</label>
							</div>
							<div class="col-md-11">
								<?php
									echo Select2::widget([
										'name' => 'anio',
										'id' => 'anio',
										'data' => $array_anios,
										'size' => Select2::SMALL,
										'value' => $anio,
										'options' => [
											'multiple' => false, 
											'placeholder' => 'Seleccione restriccion ...'
										],
										'pluginOptions' => [
											'allowClear' => false,
										],
										'pluginEvents' => [
											"change" => "function() {
												$('#formulario_prueba').submit();
											}",
										],
									]);
								?>
							</div>
						</div>
						<div class="col-md-12 col-xs-12"><hr/></div>
						<div id="formatoFuec" class="col-md-12 col-xs-12">
							<div class = "col-md-12">
								<div class="col-lg-12" style="overflow-x:auto;">
									<table id="titulo" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_td?>" colspan="3">
												<table width="100%">
													<tr>
														<td style="text-align: left">
															<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="LOGO EMPRESA" style = "height: 50px">
														</td>
														<td style="text-align: center">
															<h3><em>Reporte de autogestión implementacion PESV año <?=$anio?></em></h3>
														</td>
													</tr>
												</table>
											</th>
										</tr>

										<tr>
											<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>DATOS EMPRESA</b></h5></th>
										</tr>

										<tr>
											<td style="<?=$style_td?>" width = "33%"><b> Razón Social: </b><?=$data['empresa']['nombre']?></td>
											<td style="<?=$style_td?>" width = "33%"><b> Nit:</b><?=$data['empresa']['identificacion']?></td>
											<td style="<?=$style_td?>" width = "33%"><b> Dirección: </b><?=$data['empresa']['direccion']?></td>
										</tr>
										
										<tr>
											<td style="<?=$style_td?>" width = "33%"><b> Teléfono:</b><?=$data['empresa']['telefono'].' - '.$data['empresa']['celular']?></td>
											<td style="<?=$style_td?>" width = "33%"><b> Misionalidad:</b><?=$data['empresa']['misionalidad']?></td>
											<td style="<?=$style_td?>" width = "33%"><b> Tamaño organizacion: </b><?=$data['empresa']['tamano_organizacion']?></td>
										</tr>
			  
										<tr>
											<td style="<?=$style_td?>" width = "50%" colspan="3"><b> Representante Legal: </b><?=$data['empresa']['representante_legal']?></td>	
											
										</tr>
									</table>
									<br/>
									<table id="contenido_1" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>Número de vehículos automotores o no automotores (flota de vehículos)</b></h5></th>
										</tr>
										<!--
										<tr>
											<th style="<?=$style_td?>" width="25%"><b>Vehículo propios</b></th>
											<th style="<?=$style_td?>" width="25%"><b>Vehículo contratistas</b></th>
											<th style="<?=$style_td?>" width="25%"><b>Vehículo tercerizados</b></th>
										</tr>
										-->
										<tr>
											<td style="<?=$style_td?>" width="25%">
												<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
													<tr>
														<th style="<?=$style_th?>" width="80%">Tipo Vehiculos Desplazamiento Laboral</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_propios']['tipo_vehiculos_desplazamiento_laboral_propios']?></td>
													</tr>
													<tr>
														<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_propios']['cant_vehiculos_desplazamiento_laboral_propios']?></td>
													</tr>
												</table>
											</td>
											<td style="<?=$style_td?>" width="25%">
												<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
													<tr>
														<th style="<?=$style_th?>" width="80%">Tipo Vehiculos Desplazamiento Laboral</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_contratistas']['tipo_vehiculos_contratistas']?></td>
													</tr>
													<tr>
														<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_contratistas']['cant_vehiculos_contratistas']?></td>
													</tr>
												</table>
											</td>
											<td style="<?=$style_td?>" width="25%">
												<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
													<tr>
														<th style="<?=$style_th?>" width="80%">Tipo Vehiculos Desplazamiento Laboral</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_tercerizados']['tipo_vehiculos_tercerizados']?></td>
													</tr>
													<tr>
														<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
														<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_tercerizados']['cant_vehiculos_tercerizados']?></td>
													</tr>
												</table>
											</td>
										</tr>
									</table>
									<br/>
									<table id="contenido_2" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>Terceros</b></h5></th>
										</tr>
										<?php if($data['tercero']){
											$i=0;
											foreach ($data['tercero'] as $key => $value) {
												if($i==0){
													?><tr><?php
													foreach($value AS $key1 => $value1){
														?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
													}
													?></tr><?php
												}

												?><tr><?php
												if($key){
													foreach($value AS $key1 => $value1){
														?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
													}
													?></tr><?php
												}else{
													?>
														<tr>
															<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
															<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
														</tr>
													<?php
												}
												$i++;
											}
										}
										?>
									</table>
									<br/>
									<table id="contenido_3" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>Actores viales</b></h5></th>
										</tr>
										<?php if($data['actor_vial']){
											$i=0;
											foreach ($data['actor_vial'] as $key => $value) {
												if($i==0){
													?><tr><?php
													foreach($value AS $key1 => $value1){
														?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
													}
													?></tr><?php
												}

												?><tr><?php
												if($key){
													foreach($value AS $key1 => $value1){
														?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
													}
													?></tr><?php
												}else{
													?>
														<tr>
															<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
															<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
														</tr>
													<?php
												}
												$i++;
											}
										}
										?>
									</table>
									<br/>
									<table id="contenido_4" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>Infracciones</b></h5></th>
										</tr>
										<?php if($data['infracciones']){
											$i=0;
											foreach ($data['infracciones'] as $key => $value) {
												if($i==0){
													?><tr><?php
													foreach($value AS $key1 => $value1){
														?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
													}
													?></tr><?php
												}

												?><tr><?php
												if($key){
													foreach($value AS $key1 => $value1){
														?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
													}
													?></tr><?php
												}else{
													?>
														<tr>
															<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
															<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
															<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
														</tr>
													<?php
												}
												$i++;
											}
										}	
										?>
									</table>
									<br/>
									<table id="contenido_5" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
										<tr>
											<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>Documentos</b></h5></th>
										</tr>
										<?php if($data['documentacion']){
											?>
												<tr>
													<th style="<?=$style_th?>" width="20%">Nombre documento</th>
													<th style="<?=$style_th?>">Documento</th>
												</tr>
											<?php

											foreach ($data['documentacion'] as $key => $value) {
												?>
													<tr>
														<td style="<?=$style_td?>"><?=$key?></td>
														<td style="<?=$style_td?>;">
															<?php
																if($value){
																	echo '<div style = " text-align: center">';
																	if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/documentossig/'.$value)){
																		if(pathinfo($value, PATHINFO_EXTENSION) <> 'pdf'){
																			echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/documentossig/'.$value.'">';
																		}else{
																			echo "<h4 class = 'nota_visor_pdf'>
																				<span class='label label-warning'>
																					SI VA A IMPRIMIR EL REPORTE. ÉSTE DOCUMENTOS SE DEBE IMPRIMIR DESDE ACA EN EL ICONO
																					<span class='glyphicon glyphicon-print' style='font-size: calc(".Yii::$app->params['tamanio_letra_tabla']." + 0.3em) !important;'></span>
																				</span>
																			</h4>";
																			echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/documentossig/'.$value.'" style="height: 450px; width: 100%"/>';
																			
																		}
																	}
																	echo '<p><b>'.$value.'</b></p>';
																	echo '</div><hr/>';
																} else {
																	echo '';
																}
															?>
														</td>
													</tr>
												<?php
											}
										}?>
										<tr>
											<th style="<?=$style_th?>" colspan="2">
												<span style="color:red">
													<em id="nota_documento_documento_pesv"></em>
												</span>
											</th>
										</tr>
									</table>
									<br/>
									<table id="firmas" class="table">
										<tr>
											<td style="text-align: center;">
												<br/>
												<?php if($firma){ ?>
													<img id = "Imgfirma" src="data:image/png;base64,<?=$firma?>" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA">
												<?php } ?>
												<center>
												<p style = "width: 60%; color: #000;height: 1px;">________________________________________________________________________________________________</p>
												</center>
												<br/><b><?=strtoupper(Yii::$app->user->identity->nro_identificacion.' - '.Yii::$app->user->identity->nombre)?> 
												<br/><?=' DIRECCIÓN: '.$data['empresa']['direccion'].' - TELÉFONOS: '.$data['empresa']['telefono'].' - '.$data['empresa']['celular']?></b>
											</td>
										</tr>
									</table>
								</div>
								
								<div style="text-align: right;"><label><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></label></div>
							</div>
						</div> 
					<?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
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

<script type="text/javascript">
var titulo_msg = '<label><?= $Definicion_prueba ?></label>';
var fuente = "'<?= $fuente ?>'";
var ventimp;
var nota_impresion = 'Archivos PDF se deben imprimir desde el reporte.<br/><small>Cada documento tiene la opción de impresión</small>';
$(function() {

});

$(document).ready(function(){
    // // console.log($('form').html());
    // //validar que no haya un tipo de documento con el mismo código
    // $.ajax({
        // url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fview'?>',
        // type: 'post',
        // async: false, 
        // dataType: "json",
        // data: {'form': $('form').html(), 'id': '<?=$model->id_fuec?>'},
        // success: function (resp) {

        // }
    // });
});

function imprimir(){
	$(".nota_visor_pdf").hide();
	$("#visor_pdf").hide();
	$("#nota_documento_documento_pesv").html(nota_impresion);

	$('body').append('<div id="divImpresion"><br/><br/>'+$("#formatoFuec").html()+'</div>');

	ventimp = window.open(' ','popimpr');
	var contenido = document.getElementById('divImpresion').innerHTML;

	ventimp.document.open();
	ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
	ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
	ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
	ventimp.document.write('<head>');
	ventimp.document.write('<style type="text/css">body{ margin: 0px; position: absolute; width: 100%;}');
	ventimp.document.write('.table-bordered,.table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {border: 1px solid #000 !important; border-collapse: collapse;}');
	ventimp.document.write('.nota_impresion{display: block;}');
	ventimp.document.write('</style>');
	ventimp.document.write('</head><body><center>');
	ventimp.document.write(contenido);
	ventimp.document.write('</center></body></html>');
	ventimp.document.close();
	ventimp.print();
	ventimp.close();
	$('#divImpresion').remove();

	ventimp.onunload = function() {
		$(".nota_visor_pdf").show();
		$("#visor_pdf").show();
		$("#nota_documento_documento_pesv").html('');
	}	
}
</script>