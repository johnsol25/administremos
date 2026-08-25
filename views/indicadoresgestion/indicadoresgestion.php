<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;
use miloschuman\highcharts\Highcharts;
use kartik\slider\Slider;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista indicadores-fortalecimiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

$array_respuesta = [];
$array_respuesta['validacion'] = 1;
$array_respuesta['key'] = $id_modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r(Yii::$app->request->post());
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table th, td{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
    a.thumbnail {
        text-align: left;
        color: black;
        text-decoration: none;
        font-size: x-small;
    }
    .thumbnail {
        padding: inherit;
        height: 300px !important;
    }
    .tarjeta {
        text-align: -webkit-center;
        padding: 15px;
        border-radius: 14px;
        margin-bottom: 5px;
        border: 1px solid;
        border-color: silver;
        background-color: white;
        border-bottom: outset;
    }
    .tarjeta p{
        margin: 0 0 0px;
        font-size: x-large;
        text-transform: uppercase !important;
        font-weight: bold;
    }

    .tarjeta label{
        text-transform: uppercase !important;
        height: auto !important;
    }

    .container-flex {
        display: flex;
        flex-wrap: nowrap; /* Impide que las divisiones se apilen */
        height: 100%; /* Asegura que ocupe el alto completo si es necesario */
    }

    #menu {
		width: 500px;
        overflow-y: auto; /* Agrega scroll si hay desbordamiento */
    }

    #visorIndicador {
        flex-grow: 1; /* Hace que esta división ocupe el espacio restante */
    }

	.data-tree .jstree-anchor {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> - 1px) !important; /* Ajusta el tamaño de letra según lo desees */
	}
</style>
<div class = "container" id="container_panel">
    <div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">                
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <div class="col-md-12 col-xs-12 clearfix"><br/></div>

					<div class="row col-xs-12">
						<?php $form = ActiveForm::begin([
							'id' => 'form',
							'options'=>['enctype'=>'multipart/form-data'] // important
						]); ?>
							<div class="row col-xs-12">
								<button id="toggleButton" type="button" class="btn btn-default">
									<span class="glyphicon glyphicon-menu-hamburger" aria-hidden="true"></span>
									<span id="labelBtnMenu">Ocultar </span> Menú Indicadores
								</button>
							</div>
							<br/><br/>

							<div class="container-flex">
								<div id="menu" class="panel_taxonomia" style="display: block;">
									<h5 class="text-center"><label>Menu indicadores</label></h5>
									<?php
										// http://yiidreamteam.com/yii2/jstree
										// https://github.com/vakata/jstree#dnd
										// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
										// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
										// https://gist.github.com/russianlagman/f0a891782010d4a4649d
										echo \yiidreamteam\jstree\JsTree::widget([
											'containerOptions' => [
												'class' => 'data-tree',
												'id' => 'arbol_ubicacion_indicadores'
											],
											'jsOptions' => [
												'core' => [
													'multiple' => false,
													'data' => [
														'url' => Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Fconsultaarbolubicacionindicadores&idpadre='.Yii::$app->request->get('id'),
														"dataType" => "json" // needed only if you do not supply JSON headers
													],
													'themes' => [
														"theme" => "default",
														'dots' => true,
														'icons' => true,
													],
													"check_callback" => false, // Las opciones del menu emergente son deshabilitadas con false
												],
												"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
												"plugins" => [ "state", "search", "json_data"],
											]
										]);

										echo Html::hiddenInput('idUbicacion', null, ['id'=> 'idUbicacion']);
										echo Html::hiddenInput('labelUbicacion', null, ['id'=> 'labelUbicacion']);
									?>
								</div>
								<div id="visorIndicador" class="panel_taxonomia" style="flex-grow: 1;">
									<?php
										if($cantidad_asociaciones > 1){
											?>
												<h5 class="text-center"><label>Módulo Indicadores</label></h5>
												<div class="alert alert-danger text-center" role="alert">
													<h1><span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span></h1>
													<h5><label>En esta ubicación hay de más de un indicador asociado. Por favor revise la configuración</label></h5>
												</div>
											<?php
										}else{
											if(Yii::$app->request->post('idUbicacion')){
												echo Yii::$app->controller->renderPartial('viewIndicador', array(
													'id_modulo'=> $id_modulo,
													'modulo' => Yii::$app->request->post('labelUbicacion'),
													'id' => Yii::$app->request->post('idUbicacion'),
													'id_indicador_pesv' => $id_indicador_pesv,
													'visualizacion' => $visualizacion,
												));
											}else{
												?>
													<h5 class="text-center"><label>Módulo Indicadores</label></h5>
													<div class="alert alert-info text-center" role="alert">
														<h1><span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span></h1>
														<h5><label>Seleccione el indicador que desea visualizar en el menú de indicadores</label></h5>
													</div>
												<?php
											}
										}
									?>
								</div>
							</div>

						<?php ActiveForm::end(); ?>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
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
var id_select;
var text_select;
$(function(){
	$('#arbol_ubicacion_indicadores').bind('select_node.jstree', function (e, data) {		
		// console.log('select_node1', e);
		// console.log('select_node2', data);
		id_select = data.selected;
		text_select = data.node.text;
		padre_select = data.node.parent;
		// console.log('id_select', id_select);
		// console.log('text_select', text_select);
	});

	$('#arbol_ubicacion_indicadores').bind('click.jstree', function (e, data) {		
		// console.log('id_select', id_select);
		// console.log('text_select', text_select);

		$('#idUbicacion').val(id_select);
		$('#labelUbicacion').val(text_select);
		$('#form').submit();
	});
});

// Seleccionar elementos
const toggleButton = document.getElementById("toggleButton");
const menu = document.getElementById("menu");
const visorIndicador = document.getElementById('visorIndicador');
toggleButton.addEventListener("click", () => {
	// Alternar visibilidad
	if (menu.style.display === "none" || menu.style.display === "") {
		menu.style.display = "block"; // Mostrar
		$('#labelBtnMenu').html('Ocultar');
		
		

	
	
		
	} else {
		menu.style.display = "none"; // Ocultar
		$('#labelBtnMenu').html('Mostrar');


		
	}
});
</script>