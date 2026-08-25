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
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=suministros%2Flistapartesinventario', 'id' => '', 'method' => 'post',]); ?>
                                <br/>
								
								<div class="col-md-12 col-xs-12">
									<div class = "row">
										<div class="col-md-3"><label>Id Parte Administremos</label></div> 
										<div class="col-md-2">
											<input type="text" id="id_parte" name="id_parte" class="form-control">
										</div>
									</div>
	
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Bodega</label></div> 
										<div class="col-md-9">
											<?php
												echo Select2::widget([
													'name' => 'id_bodega',
													'id' => 'id_bodega',
													'data' => $array_bodegas,
													'language' => 'es',
													'size' => Select2::SMALL,
													'options' => [
														'placeholder' => 'Seleccione Bodega ...',
														'class' => '',
														'data-id' => 'id_bodega',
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

									<div class = "row">
										<div class="col-md-3"><label>Nombre Según La Empresa</label></div>
										<div class="col-md-9">
											<input type="text" id="nombre" name="nombre" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Nombre Según Fabricante (OEM)</label></div>
										<div class="col-md-9">
											<input type="text" id="nombre_fabricante" name="nombre_fabricante" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Referencia Inteligente</label></div>
										<div class="col-md-9">
											<input type="text" id="referencia_inteligente" name="referencia_inteligente" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Referencia Según Fabricante (OEM)</label></div>
										<div class="col-md-9">
											<input type="text" id="referencia_principal" name="referencia_principal" class="form-control">
										</div>
									</div>
									<!--
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Marca</label></div>
										<div class="col-md-9">
											<?php
												// echo Select2::widget([
													// 'name' => 'id_marca',
													// 'id' => 'id_marca',
													// 'data' => $array_marca,
													// 'language' => 'es',
													// 'size' => Select2::SMALL,
													// 'options' => [
														// 'placeholder' => 'Seleccione Marca ...',
														// 'class' => 'requerido',
														// 'data-id' => 'Complemento',
													// ],
													// 'pluginOptions' => ['allowClear' => true],
													// 'pluginEvents' => [
													   // "select2:select" => "function() {

														// }",
													   // "select2:unselect" => "function() {

														// }" 
													// ]
												// ]);
											?>
										</div>
									</div>

									<div class = "row">
										<div class="col-md-3"><label>Extensión</label></div>
										<div class="col-md-9">
											<input type="text" id="referencia_alterna" name="referencia_alterna" class="form-control">
										</div>
									</div>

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
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	$(document).ready(function(){

	});
</script>