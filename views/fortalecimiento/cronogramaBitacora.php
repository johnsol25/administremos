<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
use kartik\widgets\DatePicker;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\widgets\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista cronograma_implementacion-fortalecimiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


// print_r($datos_graficar);die;
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;

$readonly_estado = true;
$content = '';
$template_botones = '{AbrirSoporte}';
if(isset($permisos[3])){
    $readonly_estado = false;
	$key = '-1';
    $content =  ['content' => 
				Html::button('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Actividad',
					[
					'value'=> Url::to([
						'fortalecimiento/formularioactividadbitacora', 
						'model' => null, 
						'permisos' => json_encode($permisos),
					]),
					'id' => $key,
					'class' => 'btn btn-sm text-primary btn btn-primary', 
					'onclick' => "AbrirFormulario($key);",
					'data-toggle'=>'tooltip',
					'data-html'=> 'true',
					'data-placement'=>'bottom',
					'title' => '<label>Crear actividad</label>',
				]),
            ];
	$template_botones.= '{editar}{AbrirSeguimiento}';
}

$lista_prioridades = [];
foreach($array_prioridades AS $key => $value){
	$lista_prioridades[$key] = $value['nombre'];
}
Yii::$app->params['prioridad'] = $lista_prioridades;

$lista_empleados = [];
foreach($array_empleados AS $data){
	foreach($data AS $key => $value){
		$lista_empleados[$key] = $value;
	}
}

Yii::$app->params['permisos'] = $permisos;
Yii::$app->params['readonly_estado'] = $readonly_estado;
Yii::$app->params['lista_empleados'] = $lista_empleados;
Yii::$app->params['array_empleados_asignados'] = $array_empleados_asignados;
Yii::$app->params['array_cronograma_bitacora_nivel'] = $array_cronograma_bitacora_nivel;
Yii::$app->params['array_modo_deteccion'] = $array_modo_deteccion;
Yii::$app->params['array_areas'] = $array_areas;
Yii::$app->params['array_subprocesos'] = $array_subprocesos;
Yii::$app->params['array_causa_basica'] = $array_causa_basica;
Yii::$app->params['array_tematicas_bitacora_general'] = $array_tematicas_bitacora_general;
Yii::$app->params['array_tematicas_bitacora_subproceso'] = $array_tematicas_bitacora_subproceso;
Yii::$app->params['array_tematicas_bitacora'] = $array_tematicas_bitacora;
// Yii::$app->params['array_cronograma_bitacora_nivel'] = $array_cronograma_bitacora_nivel;
Yii::$app->params['array_tematicas_bitacora_padres'] = $array_tematicas_bitacora_padres;
Yii::$app->params['array_actividad_padre'] = $array_actividades_cronograma;
// echo "<pre>";print_r(Yii::$app->params['array_tematicas_bitacora_general'][1]);die;
?>
<style type="text/css">
	body{
	   overflow-x: auto;
	}

    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    /* from */
    .grid-view th {
        white-space: nowrap;
    }

    /* to */
    .action-column {
        white-space: nowrap;
    }

    textarea{
        resize: none;
    }

	div.nro_seguimiento{
		font-size:15px;
		font-weight: 900;
	}

	/* Alinear a la izquierda el texto de las opciones del filtro de Select2*/
	.select2-results{
		text-align: left;
	}

	/* Estilo para imitar Select2::SMALL */
	.select2-container--small .select2-selection {
		height: 30px !important; /* Ajusta el tamaño según sea necesario */
		font-size: 12px; /* Reduce el tamaño del texto */
		padding: 2px 6px;
	}

	/* Ajuste del dropdown */
	.select2-container--small .select2-dropdown {
		font-size: 12px; /* Tamaño de fuente reducido */
	}
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                <?php //echo "<pre>";print_r($searchModel);die;
                    $gridColumns = [
                        [
                            'attribute' => 'id_cronograma_bitacora',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
                            'headerOptions' => ['style' => 'white-space: normal;max-width:100px !important;'],
                        ],
                        [
                            'attribute' => 'id_modo_deteccion',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'white-space: normal;max-width:100px !important;'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar modo detección...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_modo_deteccion'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'id_modo_deteccion_edit',
									'header' => 'id_modo_deteccion', 
									'size' => 'md',
									'placement' => 'right',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['array_modo_deteccion'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['array_modo_deteccion'][$model['id_modo_deteccion']];
                            },
                        ],
                        [
                            'attribute' => 'id_area',
                            'label' => 'proceso',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							// 'readonly'=>function($model, $key, $index, $widget) {
								// if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									// return true;
								// }else{
									// if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										// return true;
									// }else{
										// return Yii::$app->params['readonly_estado'];
									// }
								// }
							// },
                            'headerOptions' => ['style' => 'white-space: normal;max-width:100px !important;'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar proceso...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_areas'],
                            // 'class' => 'kartik\grid\EditableColumn',
                            // 'editableOptions' =>  function ($model, $key, $index){
								// return [
									// 'name' => 'id_area_edit',
									// 'header' => 'id_area', 
									// 'size' => 'md',
									// 'placement' => 'right',
									// 'inputType' => Editable::INPUT_DROPDOWN_LIST,
									// 'data'=> Yii::$app->params['array_areas'],
									// 'formOptions' => [
										// 'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									// ],
									// 'pluginEvents' => [
										// "editableSuccess" => 'function(event, val, form, data) {
											// lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											// if(data.success == 0){
												// $("#BtnCerrar").attr("onclick", "location.reload()");
											// }
										// }',
										// "editableBeforeSubmit" => "function(event, jqXHR) {}",
										// "editableSubmit"=>"function(event, val, form, jqXHR) {}",
									// ],
								// ];
                            // },
                            'value' => function ($model) {
								// echo "<pre>model : ";print_r($model);
								// echo "<pre>id_area : ";print_r($model['area']);
								// die;
								return Yii::$app->params['array_areas'][$model['id_area']];
                            },
                        ],
                        [
                            'attribute' => 'id_subproceso',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width:50px !important;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar modo detección...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_subprocesos'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'id_subproceso_edit',
									'header' => 'id_subproceso', 
									'size' => 'md',
									'placement' => 'right',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['array_subprocesos'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['array_subprocesos'][$model['id_subproceso']];
                            },
                        ],
						[
							'attribute' => 'actividad',
							'hAlign' => 'center',
							'vAlign'=>'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'min-width: 300px; white-space: normal;'],
							'class'=>'kartik\grid\EditableColumn',
							'editableOptions' =>  function ($model, $key, $index){
								return [
									'header' => 'actividad', 
									'name' => 'actividad',
									'format' => 'raw',
									'value' => $model['actividad'],
									'size' => 'lg',
									'placement' => 'right',
									'inputType' => \kartik\editable\Editable::INPUT_TEXT,
									'afterInput' => function ($form, $widget) use ($model, $index) {},
									'formOptions' => [
										'method' => 'post',
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
							},
						],
                        [
                            'attribute' => 'id_tematica_bitacora_1',
							'label' => "TEMATICA 1",
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar tematica 1...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> (Yii::$app->params['array_tematicas_bitacora_general'][1])?Yii::$app->params['array_tematicas_bitacora_general'][1]:[],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'id_tematica_bitacora_1',
									'header' => 'id_tematica_bitacora_1', 
									'size' => 'md',
									'placement' => 'left',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> 
										Yii::$app->params['array_tematicas_bitacora_subproceso'][1][$model['id_subproceso']]?
										Yii::$app->params['array_tematicas_bitacora_subproceso'][1][$model['id_subproceso']]:
										[],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit" => "function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['array_tematicas_bitacora_general'][1][$model['id_tematica_bitacora_1']];
                            },
                        ],
                        [
                            'attribute' => 'id_tematica_bitacora_2',
							'label' => "TEMATICA 2",
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar tematica 2...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> (Yii::$app->params['array_tematicas_bitacora_general'][2])?Yii::$app->params['array_tematicas_bitacora_general'][2]:[],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								$array_tematicas_bitacora = Yii::$app->params['array_tematicas_bitacora_general'][2];
								foreach(Yii::$app->params['array_tematicas_bitacora_padres'] AS $key => $data){
									if($model['id_tematica_bitacora_1'] != $data){
										unset($array_tematicas_bitacora[$key]);
									}
								}

								return [
									'name' => 'id_tematica_bitacora_2',
									'header' => 'id_tematica_bitacora_2', 
									'size' => 'md',
									'placement' => 'left',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> ($array_tematicas_bitacora)?$array_tematicas_bitacora:[],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								// echo "<pre>";print_r($model);
								if($model['id_tematica_bitacora_2']){
									return Yii::$app->params['array_tematicas_bitacora_general'][2][$model['id_tematica_bitacora_2']];
								}else{
									return '-';
								}
                            },
                        ],
                        [
                            'attribute' => 'id_tematica_bitacora_3',
							'label' => "TEMATICA 3",
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar tematica 3...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> (Yii::$app->params['array_tematicas_bitacora_general'][3])?Yii::$app->params['array_tematicas_bitacora_general'][3]:[],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								$array_tematicas_bitacora = Yii::$app->params['array_tematicas_bitacora_general'][3];
								foreach(Yii::$app->params['array_tematicas_bitacora_padres'] AS $key => $data){
									if($model['id_tematica_bitacora_2'] != $data){
										unset($array_tematicas_bitacora[$key]);
									}
								}
								
								return [
									'name' => 'id_tematica_bitacora_3',
									'header' => 'id_tematica_bitacora_3', 
									'size' => 'md',
									'placement' => 'left',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> ($array_tematicas_bitacora)?$array_tematicas_bitacora:[],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								if($model['id_tematica_bitacora_3']){
									return Yii::$app->params['array_tematicas_bitacora_general'][3][$model['id_tematica_bitacora_3']];
								}else{
									return '-';
								}
                            },
                        ],
						[
							'attribute'=>'numero_criticidad',
							'hAlign' => 'center',
							'vAlign'=>'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
							'class'=>'kartik\grid\EditableColumn',
							'editableOptions' =>  function ($model, $key, $index){
								return [
									'header' => 'valor inicial', 
									'name' => 'numero_criticidad',
									'format' => 'raw',
									'value' => $model['numero_criticidad'],
									'size' => 'xs',
									'placement' => 'left',
									'inputType' => \kartik\editable\Editable::INPUT_TEXT,
									'afterInput' => function ($form, $widget) use ($model, $index) {},
									'formOptions' => [
										'method' => 'post',
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
							},
						],
						[
							'attribute'=>'porcentaje_avance',
							'hAlign' => 'center',
							'vAlign'=>'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
							'class'=>'kartik\grid\EditableColumn',
							'editableOptions' =>  function ($model, $key, $index){
								// echo "<pre>";print_r($model['id_cronograma_bitacora']);
								return [
									'header' => 'valor inicial', 
									'name' => 'porcentaje_avance',
									'format' => 'raw',
									'value' => $model['porcentaje_avance'],
									'size' => 'xs',
									'placement' => 'left',
									'inputType' => \kartik\editable\Editable::INPUT_TEXT,
									'afterInput' => function ($form, $widget) use ($model, $index) {},
									'formOptions' => [
										'method' => 'post',
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
							},
						],
                        [
                            'attribute' => 'estado',
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'white-space: normal;'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar estado...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['estados_cronograma_implementacion'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'estado',
									'header' => 'Estado', 
									'size' => 'md',
									'placement' => 'left',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['estados_cronograma_implementacion'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            }
                        ],
                        [
                            'attribute' => 'fecha_inicio',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
							'class' => 'kartik\grid\EditableColumn',
                            'filterType' => GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'language' => 'es',
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    'autoWidget' => true,
                                    'autoclose' => true,
                                    'class'=>'form-control',
                                ],
                                'pluginEvents' => [
                                    "apply.datepicker" => "function() { apply_filter('fecha_inicio') }",
                                ],
                            ],
                            'editableOptions' => function ($model, $key, $index) {
                                return [
									'name' => 'fecha_inicio',
                                    'header' => 'Fecha Inicio',
                                    'size' => 'sm',
                                    'placement' => 'left',
                                    'inputType' => Editable::INPUT_DATE,
                                    'options' => [
                                        'pluginOptions' => [
                                            'language' => 'es',
                                            'format' => 'yyyy-mm-dd',
                                            'todayBtn' => true,
                                            'class'=>'form-control',
                                            'todayHighlight' => true,
                                            // 'startDate' => date('Y-m-d'),
                                        ],
                                        'pluginEvents' => [
                                           "show" => "function(e) {}"
                                        ],
                                    ],
                                    'pluginEvents' => [
                                        'editableSuccess'=>'function(event, val, form, data) { 
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
                                        }',
                                        'editableBeforeSubmit'=>'function(event, jqXHR) {}',
                                    ],
                                    'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
                                    ]
                                ];
                            },
                            'format' => 'raw',
                            'value' => function ($model) {
                                return ($model['fecha_inicio'] != null)?$model['fecha_inicio']:'-';    
                            },
                        ],
                        [
                            'attribute' => 'fecha_terminacion_inicial',
                            'label' => "Fecha Terminación Inicial",
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'filterType'=>GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'language' => 'es',
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    // 'autoWidget' => true,
                                    'autoclose' => true,
                                ],
                            ],
                        ],
                        [
                            'attribute' => 'fecha_terminacion',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
							'class' => 'kartik\grid\EditableColumn',
                            'filterType' => GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'language' => 'es',
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    'autoWidget' => true,
                                    'autoclose' => true,
                                    'class'=>'form-control',
                                ],
                                'pluginEvents' => [
                                    "apply.datepicker" => "function() { apply_filter('fecha_terminacion') }",
                                ],
                            ],
                            'editableOptions' => function ($model, $key, $index) {
                                return [
									'name' => 'fecha_terminacion',
                                    'header' => 'Fecha terminación',
                                    'size' => 'sm',
                                    'placement' => 'left',
                                    'inputType' => Editable::INPUT_DATE,
                                    'options' => [
                                        'pluginOptions' => [
                                            'language' => 'es',
                                            'format' => 'yyyy-mm-dd',
                                            'todayBtn' => true,
                                            'class'=>'form-control',
                                            'todayHighlight' => true,
                                            'startDate' => $model->fecha_inicio,
                                        ],
                                        'pluginEvents' => [
                                           "show" => "function(e) {}"
                                        ],
                                    ],
                                    'pluginEvents' => [
                                        'editableSuccess'=>'function(event, val, form, data) { 
                                            // console.log("Successful submission of value " + val); 
                                            if(data["success"] == 1){
                                                data["success"] = 1;
                                                data["msg"] = "<label>Se cerró la tarea correctamente.</label>";
                                                lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
                                            }
                                            else{
                                                data["success"] = 0;
                                                data["msg"] = "<label>Error al editar. Los cambios no fueron guardados.</label>";
                                                lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
                                            }
                                        }',
                                        'editableBeforeSubmit'=>'function(event, jqXHR) {}',
                                    ],
                                    'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
                                    ]
                                ];
                            },
                            'format' => 'raw',
                            'value' => function ($model) {
                                return ($model['fecha_terminacion'] != null)?$model['fecha_terminacion']:'-';    
                            },
                        ],
                        [
                            'attribute' => 'id_causa_basica',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width:50px !important;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar causa básica...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_causa_basica'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'id_causa_basica_edit',
									'header' => 'id_causa_basica', 
									'size' => 'md',
									'placement' => 'right',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['array_causa_basica'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['array_causa_basica'][$model['id_causa_basica']];
                            },
                        ],
                        [
                            'attribute' => 'cronograma_bitacora_padre_id',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'min-width:50px !important;'], 
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar actividad padre...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_actividad_padre'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									'name' => 'cronograma_bitacora_padre_id_edit',
									'header' => 'cronograma_bitacora_padre_id', 
									'size' => 'md',
									'placement' => 'right',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['array_actividad_padre'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['array_actividad_padre'][$model['cronograma_bitacora_padre_id']];
                            },
                        ],
                        [
                            'attribute' => 'responsable_principal',
                            'vAlign' => 'middle',
                            'hAlign' => 'center',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
                            'headerOptions' => ['style' => 'white-space: normal;max-width:100px !important;'],
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar modo detección...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['array_empleados_asignados'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' =>  function ($model, $key, $index){
								return [
									// 'id' => 'responsable_principal',/
									'name' => 'responsable_principal',
									'header' => 'responsable_principal', 
									'size' => 'md',
									'placement' => 'left',
									'inputType' => Editable::INPUT_DROPDOWN_LIST,
									'data'=> Yii::$app->params['array_empleados_asignados'],
									'formOptions' => [
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
                            },
                            'value' => function ($model) {
								return Yii::$app->params['lista_empleados'][$model['responsable_principal']];
                            },
                        ],
						[
							'attribute' => 'entregable',
							'hAlign' => 'center',
							'vAlign'=>'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'max-width: 100px !important; white-space: normal;'],
							'class'=>'kartik\grid\EditableColumn',
							'editableOptions' =>  function ($model, $key, $index){
								return [
									'header' => 'Entregable', 
									'name' => 'entregable',
									'format' => 'raw',
									'value' => $model['entregable'],
									'size' => 'lg',
									'placement' => 'left',
									'inputType' => \kartik\editable\Editable::INPUT_TEXT,
									'afterInput' => function ($form, $widget) use ($model, $index) {},
									'formOptions' => [
										'method' => 'post',
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
							},
						],
						[
							'attribute'=>'observacion',
							'hAlign' => 'center',
							'vAlign'=>'middle',
							'readonly'=>function($model, $key, $index, $widget) {
								if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
									return true;
								}else{
									if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
										return true;
									}else{
										return Yii::$app->params['readonly_estado'];
									}
								}
							},
							'headerOptions' => ['style' => 'width: 100px !important; white-space: normal;'], 
							'class'=>'kartik\grid\EditableColumn',
							'editableOptions' =>  function ($model, $key, $index){
								// echo "<pre>";print_r($model['id_cronograma_bitacora']);
								return [
									'header' => 'valor inicial', 
									'name' => 'observacion',
									'format' => 'raw',
									'value' => $model['observacion'],
									'size' => 'lg',
									'placement' => 'left',
									'inputType' => \kartik\editable\Editable::INPUT_TEXT,
									'afterInput' => function ($form, $widget) use ($model, $index) {},
									'formOptions' => [
										'method' => 'post',
										'action' => ['/fortalecimiento/cronogramabitacora', 'editableKey' => $model['id_cronograma_bitacora']],
									],
									'pluginEvents' => [
										"editableSuccess" => 'function(event, val, form, data) {
											lanzaRespuesta("<label>Cronograma Bitácora</label>", data, true);
											if(data.success == 0){
												$("#BtnCerrar").attr("onclick", "location.reload()");
											}
										}',
										"editableBeforeSubmit" => "function(event, jqXHR) {}",
										"editableSubmit"=>"function(event, val, form, jqXHR) {}",
									],
								];
								
				

								
								
							},
						],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => '<span style="color:#fff">Soporte</span>',
							'headerOptions' => ['style' => 'color:#337ab7'],
							'contentOptions'=>[ 'style'=>'width: 1%;font-size:13px !important;'],
                            'template' => $template_botones,
                            'buttons' => [
                                'AbrirSoporte' => function ($url, $model, $key) {
									$disabled = '0';
									if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
										$disabled = '1';
									}else{
										if(!isset(Yii::$app->params['permisos'][3]) && isset(Yii::$app->params['permisos'][66])){
											$disabled = '1';
										}
									}

									$key = $model['id_cronograma_bitacora'];
									return
									Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
										[
										'class'=>'text-black',
										'onclick' => "subir_soporte($key, '".TRIM($model['actividad'])."', $disabled)",
										'data-toggle'=>'tooltip',
										'data-html'=>'true',
										'data-placement'=>'left',
										'title' => '<label>Ver soporte</label>', 
										'style' => 'border:0; background:transparent',
									]);
                                },
                                'editar' => function ($url, $model, $key) {									
									if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
										return null;
									}else{	
										return 
										Html::button('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>',
											[
											'value'=> Url::to(['fortalecimiento/formularioactividadbitacora', 'model' => base64_encode(json_encode($model)), 'permisos' => base64_encode(json_encode($permisos))]),
											'id' => $key,
											'class'=>'text-primary',
											'onclick' => "f($key)",
											'data-toggle'=>'tooltip',
											'data-html'=> 'true',
											'data-placement'=>'left',
											'title' => '<label>Editar actividad</label>',
											'style' => 'border:0; background:transparent',
										]);
									}
                                },
                                'AbrirSeguimiento' => function ($url, $model, $key) {
									$key = '100'.$key;
									if($model['fecha_terminacion'] && !isset(Yii::$app->params['permisos'][66])){
										return null;
									}else{
										return 
										Html::button("<span class='text-danger glyphicon glyphicon-comment'></span>",
											[
											'class'=>'text-black',
											'onclick' => "agregar_seguimiento('$model[id_cronograma_bitacora]')",
											'data-toggle'=>'tooltip',
											'data-html'=>'true',
											'data-placement'=>'left',
											'title' => '<label>Agregar seguimiento</label>',
											'style' => 'border:0; background:transparent',
										]);
									}
                                },
                            ],
                        ],
                    ];

					?>
					<div class="wrapper2" style="overflow-x: hidden; width: 100%;">
					<?php
                    $nombre_archivo = 'CRONOGRAMA DE ACTIVIDADES BITÁCORA';
                    echo GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        // 'options'=>['style' => 'white-space:nowrap;'],
                        'tableOptions'=>['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']."; width: 3000px !important"/*, 'class'=>'table-striped table-bordered table-condensed'*/],
                        // 'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                        // 'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
						'columns' => $gridColumns,
						'pjax' => true,
                        'panel' => [
                            'beforeOptions' => ['class'=>'kv-panel-before'],
                            'footer' => true,
                            'heading' => false,
                        ],
                        'toolbar' =>  [
                            $content,
                            '{toggleData}',
                            '{export}',
							['content' =>
								Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'data-toggle' => 'tooltip', 'data-html' => 'true', 'data-placement' => 'bottom', 'data-original-title' => '<label>Exportar Todo</label>', 'onclick' => "descargaExcel()"]),
							],
							['content' =>
								Html::button('<i class="glyphicon glyphicon-export"></i> Exportar seguimientos', ['type' => 'button', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'data-toggle' => 'tooltip', 'data-html' => 'true', 'data-placement' => 'bottom', 'data-original-title' => '<label>Exportar seguimientos dados a las actividades</label>', 'onclick' => "descargaSeguimientoExcel()"]),
							],
                        ],
                        'panelBeforeTemplate' => '
                            <div class="pull-left" style="padding-top: 10px">
                                <label>{summary}</label>
                             </div>
                             <div class="pull-right">
                                 <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
                                     {toolbar}
                                 </div>    
                             </div>
                             {before}
                             <div class="clearfix"></div>
						',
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
                        'responsive' => true,
                        // 'floatHeader' => true,
                        'persistResize'=>false,
                        'responsiveWrap' => false,
                    ]);
					?>
					</div>
					<?php
                ?>

                <hr/>

                <div class="alert alert-info" role="alert">
                  <h4 class="alert-heading"><label>Cumplimiento tareas ejecutadas</label></h4>
                  <p><label>El porcentaje de cumplimiento es
                    <?php
                    // Se verifica todos los estados de las actividades. Sino existe uno lo agregamos
                    $array_new = [];$ind=0;
                    foreach (Yii::$app->params['estados_cronograma_implementacion'] as $key => $value) {
                        $existe = 0;        
                        foreach ($datos_graficar as $value) {
                            if($value['estado'] == $key){
                                $array_new[$ind] = $value;
                                $existe = 1;
                            }
                        }
                        if($existe == 0){
                            $array_new[$ind]=['estado'=>$key, 'cant'=>0];
                        }
                        $ind++;
                    }
                    $datos_graficar = $array_new;
					$sumatoria = (isset($datos_graficar[0]['cant'])?(int)$datos_graficar[0]['cant']:0)+(isset($datos_graficar[1]['cant'])?(int)$datos_graficar[1]['cant']:0)+(isset($datos_graficar[2]['cant'])?(int)$datos_graficar[2]['cant']:0);
					
					echo 
                    number_format(
                    ((isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0)
                    /
                    (($sumatoria > 0)?$sumatoria:1)
                    ,3) * 100 . "%";
                    ?>
					</label>
                  </p>

                </div>                
                <?php
                    use miloschuman\highcharts\Highcharts;
                    use yii\web\JsExpression;
                    echo Highcharts::widget([
                        'scripts' => [
                            'modules/exporting',
                            'themes/grid-light',
                        ],
                        'options' => [
                            'title' => [
                                'text' => 'INDICADOR EJECUCIÓN ACTIVIDADES',
                            ],
                            'xAxis' => [
                                'categories' => ['Estado actividades'],
                            ],
                            'labels' => [
                                'items' => [
                                    [
                                        'html' => 'Ejecución actividades cronograma',
                                        'style' => [
                                            'left' => '50px',
                                            'top' => '18px',
                                            'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
                                        ],
                                    ],
                                ],
                            ],
                            'series' => [
                                [
                                    'type' => 'column',
                                    'name' => (isset($datos_graficar[0]['estado']))?(string)$datos_graficar[0]['estado']:'',
                                    'data' => [(isset($datos_graficar[0]['cant']))?(int)$datos_graficar[0]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'yellow',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => (isset($datos_graficar[1]['estado']))?(string)$datos_graficar[1]['estado']:'',
                                    'data' => [(isset($datos_graficar[1]['cant']))?(int)$datos_graficar[1]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'red',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => (isset($datos_graficar[2]['estado']))?(string)$datos_graficar[2]['estado']:'',
                                    'data' => [(isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'green',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => 'Total Actividades',
                                    'data' => [
                                        ((isset($datos_graficar[0]['cant']))?(int)$datos_graficar[0]['cant']:0)
                                        +                                    
                                        ((isset($datos_graficar[1]['cant']))?(int)$datos_graficar[1]['cant']:0)
                                        +
                                        ((isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0)
                                    ],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'purple',
                                ],
                            ],
                        ]
                    ]);
                ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    //Modal para soportes
    Modal::begin([
        'header'=>'<h4><label>Soportes actividad</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        ',
        'id'=>'soporte',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
			<div id='body' name='body'>
				<div><label id="tema" name="tema"></label></div><br>
					<div class="col-md-12 hide">
						<?php
							echo FileInput::widget([
								'id' => 'file0',
								'name' => 'file0',
								'options'=>[
									'enctype' => 'multipart/form-data',
									'multiple'=>true,
								],
								'language' => 'es',
								'pluginOptions' => [
									'overwriteInitial'=>true,
									'initialPreviewAsData'=> true,
								],
							]);
						?>
					</div>

					<div class="divFile"></div>
			</div>
        <?php
    Modal::end();
	
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

    Modal::begin([
        'header'=>'',
		'footer' => '',        
		'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent' class='text-center'></div>";
    Modal::end();

	Modal::begin([
		'header'=>'<h4><label>Seguimiento Actividad Cronograma Bitácora</label></h4>',
		'id' => 'Seguimiento',
		'footer' => '
			<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			<a href="javascript:guardar()" id="aprobacion" class="btn btn-primary" role = "button"  data-pjax="0" data-method="post"><span class="glyphicon glyphicon-ok"></span> Guardar</a>
		',
		'size'=>'modal-lg',
	]);
		// echo "<div id='updateModalContent' class='text-center'></div>";
	Modal::end();
?>
<script type="text/javascript">
	var array_prioridades = <?php echo json_encode($array_prioridades, JSON_FORCE_OBJECT)?>;
	var array_tematicas_bitacora = <?php echo json_encode($array_tematicas_bitacora, JSON_FORCE_OBJECT)?>;
    //Si ya se ingreso la fecha de terminacion no se puede editar. se remplaza editable por texto
    $(function() {	
		$('[data-toggle="tooltip"]').tooltip();

        validaciones();
        $(document).on('pjax:success', function() {
            validaciones();
        });
	});

    $(document).on('pjax:complete', function() {
		$('[data-toggle="tooltip"]').tooltip();
    })

	$(window).on('load', function() {
		// console.log("La página ha cargado completamente.");
	 });

	// Se agrega para corregir el error en la falla de los filtros de los select2
	$("#formato").on("shown.bs.modal", function () {
		const targetNode = document.getElementById('updateModalContent');

		const observer = new MutationObserver(function (mutationsList, observer) {
			for (let mutation of mutationsList) {
				if (mutation.type === 'childList') {
					console.log('---->>>');

					$('#id_modo_deteccion, #area, #id_subproceso, .niveles, #estado, #id_prioridad, #responsable, #cronograma_bitacora_padre_id, #id_causa_basica').select2({
						// dropdownParent: $('#formato'), // Esto asegura que el dropdown se renderice dentro del modal
						// dropdownParent: $('#container_panel').closest('div'),   // Ajusta al contenedor correcto
						dropdownParent: $('#updateModalContent').closest('div'),   // Ajusta al contenedor correcto
						placeholder: "Seleccione ...",
						theme: "krajee",
						width: '100%',
						language: 'es',
						allowClear: true,
					}).on("select2:select", function(e) {
					}).on("select2:unselect", function(e) {
					}).on("select2:opening", function(e) {
						console.log('opening')
						$('#formato').removeAttr('tabindex', '-1');
					}).on('select2:open', function() {console.log('open')
						$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
					})
					.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada

					observer.disconnect(); // Detener la observación después de la primera carga
				}
			}
		});

		observer.observe(targetNode, { childList: true, subtree: true });
	});

	function AbrirFormulario($key){
		$('button[data-dismiss="popover-x"]').click();
		f($key);
	}

    function validaciones(){
        $("td div").each(function( index ) {
            if(this.id.indexOf('fecha_terminacion-cont') >=0 ){
                if($("#"+this.id+ " button").html() != '-'){
                    value = $("#"+this.id+ " button").html();
                    $("#"+this.id+ " button").remove();
                    $("#"+this.id).html(value);
                }
            }

            if(this.id.indexOf('estado-cont') >=0 ){
                if($("#"+this.id+ " button").html() == 'SI (EJECUTADAS)'){
                    value = $("#"+this.id+ " button").html();
                    $("#"+this.id+ " button").remove();
                    $("#"+this.id).html(value);
                }
            }
        });
    } 

    function subir_soporte(id, tema, activo){
        $(".divFile").html('<input id="file" name="file" type="file" multiple >');
        $("#loading").removeClass("hide");

        //Consultar archivos soporte
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fconsultasoportecronograma'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {'id_elemento' : '<?=$id_formulario?>', 
                'id_actividad_cronograma': id, 
            },
            success: function (data) {
                $initialPreview = [];$initialPreviewConfig = [];
                if(data.success == 1){
                    // console.log(data);
					if(activo == '1'){
						var hide = 'hide';
						var showRemove = false;
					}else{
						var hide = '';
						var showRemove = true;
					}

                    $("#loading").addClass("hide");
                    var ext_array = ['jpg', 'png', 'jpeg'];
                    if(data.success){
                        $.each(data.msg, function( index, value ) {
                            datos = value.split('|-|');
                            $caption = datos[1].replace(remove_accent('<?=$modulo?>')+' - ', "");
                            if(jQuery.inArray(datos[1].substr(-3), ext_array) >= 0){
                                $initialPreviewConfig.push({
									type: "image", 
									caption: $caption, 
									url: "index.php?r=site%2Feliminacionarchivos", 
									'showRemove': showRemove, 
									'showDelete': false, 
									key: datos[0]
								});
                            }

                            if(datos[1].substr(-3) == 'pdf'){
                                $initialPreviewConfig.push({
									type: "pdf", 
									caption: $caption, 
									url: "index.php?r=site%2Feliminacionarchivos", 
									'showRemove': showRemove, 
									'showDelete': false, 
									key: datos[0]
								});
                            } 
                            $initialPreview.push('<?=Yii::$app->request->baseUrl?>/uploads/'+datos[1]);
                        });
                    }

                    $("#file").fileinput({
                        language: 'es',
                        maxFileSize: '<?=Yii::$app->params["maxFileSize"]?>',
                        uploadUrl: "index.php?r=site%2Fguardadoarchivos",
                        purifyHtml: true,
                        options: {
                            enctype:  'multipart/form-data',
                            multiple: true,
                        },
                        uploadExtraData: {
                            nombre_modulo: '<?=$modulo?>',
                            id_elemento: '<?=$id_formulario?>',
                            id_campo: 'UploadDocument',
                            id_actividad_cronograma: id
                        },
                        previewClass: "bg-warning",
                        overwriteInitial: false,
                        initialPreviewAsData: true,
                        minFileCount: 0,
                        maxFileCount: 3,
                        showCaption: false,
                        showUpload: false,
                        showRemove: false,
                        showDelete: false,
                        browseClass: 'btn btn-primary btn-block '+hide,
                        allowedFileExtensions: ["jpg", "png","jpeg","pdf"],
                        initialPreview: $initialPreview,
                        initialPreviewDownloadUrl: 'uploads/'+remove_accent('<?=$modulo?>')+' - {filename}',
                        initialPreviewConfig: $initialPreviewConfig,
                        // // maxImageWidth: 100,
                        // // maxImageHeight: 100,
                        resizePreference: 'width',
                    }).on('filesorted', function(e, params) {
                        console.log('File sorted params', params);
                    }).on('fileuploaded', function(e, params) {
                        // console.log('File uploaded params', params);
                    });

                }
            }
        });

        $("#tema").html('ACTIVIDAD: '+tema);
        $("#soporte").modal('show');
    }

	function agregar_seguimiento(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento/seguimientoactividad'?>',
            type: 'post',
            // dataType: "json",
            data: {'cronograma':'bitacora', 'id':id},
            success: function (data) {
				$('#Seguimiento > div > div > div.modal-body').append("<div id='ModalContent'></div>");
				$('#Seguimiento').modal('show').find('#ModalContent').html(data);
            }
        });
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="bitacora" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}

	function descargaSeguimientoExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="seguimientoactividadbitacora" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>