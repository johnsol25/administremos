<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\web\JsExpression;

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
					<p>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Pnc', ['create_pnc'], ['class' => 'btn btn-default']);
                            }
                        ?>
					</p>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>Busqueda avanzada pnc</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=suministros%2Flistadocumentospnc', 'id' => 'filtros', 'method' => 'post',]); ?>
                                <br/>
								<div class="col-md-12 col-xs-12">
									<div class = "row">
										<div class="col-md-3"><label>Id Pnc</label></div> 
										<div class="col-md-2">
											<input type="text" id="id_pnc_tarea" name="id_pnc_tarea" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Fecha Pnc</label></div>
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
										<div class="col-md-3"><label>Número Orden Trabajo PNC</label></div>
										<div class="col-md-2">
											<input type="text" id="id_orden_trabajo" name="id_orden_trabajo" class="form-control">
										</div>
									</div>

									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Parte</label></div>
										<div class="col-md-9">
											<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		// console.log('formatRepo ',repo);

		if (repo.loading) {
			return repo.text;
		}

		if(repo.disabled == false){
			if(repo.referencia_inteligente){
				$("#nombre_parte").html(repo.text);
			}

			$("#grupo_inventario").html(repo.grupo_inventario);
			$("#subgrupo_inventario").html(repo.subgrupo_inventario);
			$("#tipo_inventario").html(repo.tipo_inventario);
		}
		if(repo.disabled == undefined){
			$("#nombre_parte").html('');
			$("#grupo_inventario").html('');
			$("#subgrupo_inventario").html('');
			$("#tipo_inventario").html('');
		}

		if(repo.referencia_inteligente){
			var markup = repo.text;
		}else{
			var markup = repo.text;
		}

		return '<div style="overflow:hidden;">' + markup + '</div>'
	};
JS;
												// Register the formatting script
												$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

												echo Select2::widget([
													'id' => 'id_parte',
													'name' => 'id_parte',
													'language' => 'es',
													'size' => Select2::SMALL,
													'options' => [
														'placeholder' => 'Seleccione Parte...',
														'data-id' => 'id_parte',
													],
													'pluginOptions' => [
														'allowClear' => true,
														'minimumInputLength' => 3,
														'ajax' => [
															'url' => Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusquedapartesajax',
															'dataType' => 'json',
															'delay' => 350,
															'data' => new JsExpression('function(params) { return {q:params.term, page: params.page, llamado_desde:"pnc"}; }'),
															'processResults' => new JsExpression('function(data, params) {
																$("#id_parte").focus();
																return {
																	results: $.map(data, function (item) {
																		return {
																			id: item.id_parte,
																			text: item.nombre,
																			referencia_inteligente: item.referencia_inteligente,
																			unidad_medida: item.unidad_medida,
																			grupo_inventario: item.grupo_inventario,
																			subgrupo_inventario: item.subgrupo_inventario,
																			tipo_inventario: item.tipo_inventario,
																		}
																	})
																};
															}'),
															'cache' => true
														],
														'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
														'templateResult' => new JsExpression('formatRepo'),
														'templateSelection' => new JsExpression('formatRepo'),
													],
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

									<div class="col-md-12 clearfix"></div>

									<div class = "row">
										<div class="col-md-3"><label>Descripción de la no conformidad del producto</label></div>
										<div class="col-md-9">
											<textarea id = "observacion_no_conformidad" name = "observacion_no_conformidad" class="form-control"></textarea>
										</div>
									</div>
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
var titulo = '<label>BUSQUEDA PNC</label>';
$(document).ready(function(){
    $('#Enviar').click(function () {
        var $btn = $(this).button('loading');
		$('#loading').removeClass('hide');
		data = [];
		var valido = 'N';
		$("#filtros input, select, textarea").each(function(){
			if(this.id != 'origen' && this.id != 'id_estado' && this.value){
				valido = 'S';
			}
		});
		if(valido == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione por los menos un parametro a filtrar para realizar la busqueda</label>';
			$btn.button('reset');
			event.preventDefault();
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}
    });
});
</script>