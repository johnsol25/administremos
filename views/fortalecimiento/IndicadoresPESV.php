<?php

/* @var $this yii\web\View */

// use yii\bootstrap\Button;
// use yii\web\JqueryAsset;
// use yii\web\JsExpression;
// use miloschuman\highcharts\Highcharts;

use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\data\ArrayDataProvider;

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
// print_r($array_respuesta['key']);die;


use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

// print_r($permisos);die;
$readonly_estado = true;
if($permisos[3]){
    $readonly_estado = false;
}



    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
								return [
									'id'=> "chk_".base64_encode(json_encode($model)), 
									'data-toggle'=>'tooltip',
									'data-placement'=>'left',
									'data-html' => 'true',
									'title' => '<label>Marcar tarea</label>', 
								];
                            },
                        ];









?>
<!-- <script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css"> -->
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
/*
    table th, td{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
*/
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo).' - '.$tipo?></label></h4></div>
                <div class="panel-body">
                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="panel-group col-md-12" id="accordion" role="tablist" aria-multiselectable="true">
                        <?php
						$id_elemento_seleccionado = 0;
                        $i = 0;$expanded = '';//se debe colocar la palabra in en la variable para expandir el panel
// echo "<pre>";print_r($indicadores);
                        if(isset($indicadores)){
                            foreach ($indicadores as $key => $value) {
								if($i==$id_elemento_seleccionado){
									$expanded = 'in';
								}
                                ?>

								<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
									<div class="panel panel-default">
										<div class="panel-heading" role="tab" id="heading<?=$i?>">
											<h5 class="panel-title">
												<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?=$i?>" aria-expanded="true" aria-controls="collapse<?=$i?>">
													<label><?=$value['informacion']['nombre']?></label>
												</a>
											</h5>
										</div>
										<div id="collapse<?=$i?>" class="panel-collapse collapse <?=$expanded?>" role="tabpanel" aria-labelledby="heading<?=$i?>">
											<div class="panel-body">
												<?php
													$array_datos = [];
													foreach($value['datos'] AS $datos){
														$datos['id_indicador_pesv'] = $value['informacion']['id_indicador_pesv'];
														$array_datos[] = $datos;
													}
													$items = $array_datos;

													ActiveForm::begin(['action' => '', 'id' => 'formulario-'.$i, 'method' => 'post',]);

													$array_no_planeacion = [];
													$array_no_ejecucion = [22];
													$searchAttributes = [];
													$searchModel = [];
													$searchColumns = [];

													if(isset($items[0])){
														// COLUMNA PERIODO
														$searchAttribute = 'periodo';
														$filterName = $searchAttribute;
														$filterValue = Yii::$app->request->getQueryParam($filterName, '');
														$searchModel[$searchAttribute] = $filterValue;

														$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

														$searchColumns[] = [
															'attribute' => $searchAttribute,
															'filter' => $filer,
															'value' => $searchAttribute,
															// 'contentOptions'=> ['style'=>'width: 10%;'],
															'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
															'hAlign' => 'center',
															'vAlign' => 'middle',
														];

														switch ($value['informacion']['id_indicador_pesv']) {
															case 8:
																$array_label = [
																	0 => 'Cantidad de riesgos identificados al inicio de año',
																	1 => 'Cantidad de riesgos identificados al fin de año'
																];
																break;
															case 9:
																$array_label = [
																	0 => 'Cantidad de riesgos con valoración alta al inicio de año',
																	1 => 'Cantidad de riesgos con valoración alta al al final de año'
																];
																break;
															case 10:
																$array_label = [
																	0 => 'Número total de metas definidas PESV',
																	1 => 'Número de metas alcanzadas o logradas en el PESV'
																];
																break;
															case 11:
																$array_label = [
																	0 => 'Total de dias trabajados por los conductores en el mes',
																	1 => 'Numero de dias excedidos en la jornada de trabajo de los conductores al mes'
																];
																break;
															case 12:
																$array_label = [
																	0 => '# de vehiculos utilizados para desplazamientos laborales x mes',
																	1 => '# de vehiculos incluidos en el programa de gestión de la velocidad (propios y terceros)',
																];
																break;
															case 13:
																$array_label = [
																	0 => '# total de desplazamientos laborales por mes',
																	1 => '# diario de desplazamientos laborales con exceso de velocidad por mes'
																];
																break;
															case 14:
																$array_label = [
																	0 => '# de capacitaciones en seguridad vial ejecutadas en el trimestre',
																	1 => '# total de capacitaciones en seguridad vial por trimestre'
																];
																break;
															case 15:
																$array_label = [
																	0 => '# NC gestionadas y cerradas',
																	1 => '# NC identificadas y analizadas'
																];
																break;
															case 21:
																$array_label = [
																	0 => '# de actividades ejecutadas del plan anual de trabajo PESV por trimestre',
																	1 => '# total de actividades programadas del plan anual de trabajo PESV',
																];
																break;
															case 22:
																$array_label = [
																	0 => '# total de vehiculos que trabajan diariamente',
																	1 => '# de vehiculos inspeccionados diariamente',
																];
																break;
															case 23:
																$array_label = [
																	0 => '# de colaboradores capacitados en seguridad vial',
																	1 => '# total de colaboradores de la empresa',
																];
																break;
															default:
																$array_label = [];
																break;
														}

														if(!in_array($value['informacion']['id_indicador_pesv'], $array_no_planeacion)){
															// COLUMNA PLANEADAS
															$searchAttribute = 'planeadas';
															$filterName = $searchAttribute;
															$filterValue = Yii::$app->request->getQueryParam($filterName, '');
															$searchModel[$searchAttribute] = $filterValue;

															$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

															$searchColumns[] = [
																'label' => $array_label[0],
																'attribute' => $searchAttribute,
																'filter' => $filer,
																'value' => $searchAttribute,
																// 'contentOptions'=> ['style'=>'width: 10%;'],
																'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
																'hAlign' => 'center',
																'vAlign' => 'middle',
																'readonly' => $readonly_estado,
																'class'=>'kartik\grid\EditableColumn',
																'editableOptions' =>  function ($model, $key, $index){
																	// echo "<pre>";print_r($model);

																	return [
																		'header' => 'valor planeadas', 
																		'name' => 'planeadas',
																		'format' => 'raw',
																		'value' => $model['planeadas'],
																		'size' => 'xs',
																		'placement' => 'left',
																		'inputType' => \kartik\editable\Editable::INPUT_TEXT,
																		'afterInput' => function ($form, $widget) use ($model, $index) {},
																		'formOptions' => [
																			'method' => 'post',
																			'action' => [
																				'/fortalecimiento/guardataindicadorpesv', 
																					'id_indicador_pesv' => $model["id_indicador_pesv"],
																					'periodo' => $model['periodo'],
																					'id_resultado_indicador_pesv' => $model['id_resultado_indicador_pesv'],
																			],
																		],
																		'pluginEvents' => [
																			"editableSuccess" => 'function(event, val, form, data) {
																				lanzaRespuesta("<label>Información Indicadores</label>", data, false);
																				if(data.success == 0){
																					$("#BtnCerrar").attr("onclick", "location.reload()");
																				}
																			}',
																			"editableBeforeSubmit" => "function(event, jqXHR) {}",
																			"editableSubmit"=>"function(event, val, form, jqXHR) {}",
																		],
																	];
																},
															];
														}

														if(!in_array($value['informacion']['id_indicador_pesv'], $array_no_ejecucion)){
															// COLUMNA EJECUTADAS
															$searchAttribute = 'ejecutadas';
															$filterName = $searchAttribute;
															$filterValue = Yii::$app->request->getQueryParam($filterName, '');
															$searchModel[$searchAttribute] = $filterValue;

															$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

															$searchColumns[] = [
																'label' => $array_label[1],
																'attribute' => $searchAttribute,
																'filter' => $filer,
																'value' => $searchAttribute,
																// 'contentOptions'=> ['style'=>'width: 10%;'],
																'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
																'hAlign' => 'center',
																'vAlign' => 'middle',
																'readonly' => $readonly_estado,
																'class'=>'kartik\grid\EditableColumn',
																'editableOptions' =>  function ($model, $key, $index){
																	// echo "<pre>";print_r($model);
																	return [
																		'header' => 'valor ejecutadas', 
																		'name' => 'ejecutadas',
																		'format' => 'raw',
																		'value' => $model['ejecutadas'],
																		'size' => 'xs',
																		'placement' => 'left',
																		'inputType' => \kartik\editable\Editable::INPUT_TEXT,
																		'afterInput' => function ($form, $widget) use ($model, $index) {},
																		'formOptions' => [
																			'method' => 'post',
																			'action' => [
																				'/fortalecimiento/guardataindicadorpesv', 
																					'id_indicador_pesv' => $model["id_indicador_pesv"],
																					'periodo' => $model['periodo'],
																					'id_resultado_indicador_pesv' => $model['id_resultado_indicador_pesv'],
																			],
																		],
																		'pluginEvents' => [
																			"editableSuccess" => 'function(event, val, form, data) {
																				lanzaRespuesta("<label>Información Indicadores</label>", data, false);
																				if(data.success == 0){
																					$("#BtnCerrar").attr("onclick", "location.reload()");
																				}
																			}',
																			"editableBeforeSubmit" => "function(event, jqXHR) {}",
																			"editableSubmit"=>"function(event, val, form, jqXHR) {}",
																		],
																	];
																},
															];
														}

														$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
															return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
														});

														ActiveForm::end();

														$nombre_archivo = 'DATA INDICADOR';
														\yii\widgets\Pjax::begin();
														echo GridView::widget([
															'dataProvider' => new ArrayDataProvider([
																'allModels' => $items,
																'sort' => [
																	'attributes' => $searchAttributes,
																],
																'pagination' => [
																	'pageSize' => 10,
																],
															]),
															'pjax' => true,
															'filterUrl' => ['dataindicadorespesv', 'params' => [
																	// 'lista_vehiculos' => $vehiculo_consultado, 
																	// 'fecha_inicio' => $fecha_inicio, 
																	// 'fecha_final' => $fecha_final
																]
															],	
															// 'filterModel' => $searchModel,
															'options' => [
																'id' => 'lista_datos'.$i,
																'style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla'].";text-transform: ".Yii::$app->params['tipo_letra']
															],
															'columns' => array_merge(
																$searchColumns, [
																// $CheckboxColumn 
															]),
															'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
															// 'pjax' => true,
															'panel' => [
																'beforeOptions' => ['class'=>'kv-panel-before'],
																'footer' => true,
																'heading' => false,
															],
															'toolbar' =>  [
																Html::button('<i class="glyphicon glyphicon-ok"></i> Generar plan', ['id' => 'generacion', 'type' => 'button', 'title' => 'Generar plan', 'class' => 'hide text-primary btn btn-danger',]),
																// '{toggleData}',
																'{export}',
															],
															'panelBeforeTemplate' => '
																<div class="pull-left" style="padding-top: 10px">
																	{summary}    
																 </div>
																 <div class="pull-right">
																	 <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
																		 {toolbar}
																	 </div>    
																 </div>
																 {before}
																 <div class="clearfix"></div>',
															'panelTemplate' => '{panelBefore}{items}{pager}',
															'exportContainer' => ['class' => 'btn-group-sm'],
															'exportConfig' => [
																GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
																GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
																GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
																],
																// GridView::PDF => ['label' => 'PDF'],
															],
															'export' => [
																'showConfirmAlert' => false,
																'label' => 'Exportar',
																'fontAwesome' => false
															],
															'condensed' => true,
															'bordered' => true,
															'striped' => true,
															'responsive'=>true,
															// 'floatHeader'=>true,
															'persistResize'=>false,
															'responsiveWrap' => false,
														]);
														\yii\widgets\Pjax::end();
													}else{
														echo '<table class="kv-grid-table table table-hover table-bordered table-striped table-condensed"><thead><tr><th><label>Sin resultados</label></th></tr></thead></table>';
														ActiveForm::end();
													}
												?>
											</div>
										</div>
									</div>
								</div>

                                <?php
                                $i++;
                                $expanded = '';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
	Modal::begin([
		'id' => 'myModal',
		'header' => '',
		'footer' => '',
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
function enviarformulario(id){
	
}

</script>