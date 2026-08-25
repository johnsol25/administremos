<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
// use yii\grid\GridView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use yii\helpers\Url;
use kartik\sortable\Sortable;
use yii\bootstrap\Modal;
use kartik\widgets\FileInput;
use kartik\date\DatePicker;
	use yii\data\ArrayDataProvider;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ParteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
$botones_accion = '{view} ';
if(isset($permisos[2]))
    $botones_accion.='{inventario} ';

// echo "<pre>";print_r($id_bodega);
// echo "<pre>";print_r($array_bodega);die;
// echo "<pre>";print_r($array_ubicacion);die;
$array_data_bodega = [];
foreach($array_bodega AS $idbodega => $databodega){
	$array_data_bodega[$idbodega] = $databodega['nombre'];
}

Yii::$app->params['id_bodega'] = $id_bodega;
Yii::$app->params['array_bodega'] = $array_data_bodega;

// echo "<pre>";print_r(Yii::$app->params['id_bodega']);
// echo "<pre>";print_r(Yii::$app->params['array_bodega']);// die;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#form_individual #bodyExistencias input {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	#TblMarcas td {
		vertical-align: middle;
	}

	#TblMarcas td label {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	#TblMarcas td input{
		width: 90%;
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	#TblMarcas .select2.select2-container{
		width: 96% !important;
	}

	#TblMarcas .select2-selection__rendered{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.4em) !important;
	}

	.asterisco_oblig {
		position: relative;
		float: right;
		top: -20px;
		right: -3px;
	}
	
	#formato .modal-dialog, 
	#form_individual .modal-dialog {
		width: auto;
		max-width: 90%;
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	#form_individual .modal-dialog input, 
	#form_individual .modal-dialog select {

	}

	button#destino, button#origen{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
		width: 90%;
	}

	#form_individual .modal-body{
		max-height: 70vh;
		overflow-y: none;
	}

	#Lista_partes .modal-dialog{
		max-height: 70vh;
		width: auto;
		max-width: 90%;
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
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['inventario'], ['class' => 'btn btn-default btn-sm']) ?>
					</p>

                    <div class="text-right col-md-12">
                        <table align="right" class="text-right">
							<tr>
								<td>
									<?php 
										if(isset($permisos[2])){
											echo Html::button('<i class="glyphicon glyphicon-pencil"></i>&nbsp;actualización masiva', [
												'id' => 'masiva', 
												'type' => 'button', 
												'class' => 'text-primary btn btn-info',
												"data-toggle" => "tooltip", 
												"data-placement" => "top", 
												"data-html" => "true", 
												"data-original-title" => "<label>Actualizar desde archivo excel</label>",
												'onclick' => "actualizacionMasiva()"
											]);
										}
									?>
								</td>
								<td>&nbsp;</td>
								<td>
									<!--
									<button type="button" onclick="MostrarArbol()" class="btn btn-default btn-sm dropdown-toggle" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Busqueda Por Árbol Taxonomico</label>" style="float: right"><i class="glyphicon glyphicon-search"></i>&nbsp;Busqueda Por Taxonomía</button>
									<button type="button" onclick="$('#Lista_partes').modal('show')" class="btn btn-default btn-sm dropdown-toggle" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>agregar una parte de la lista</label>" style="float: right"><i class="glyphicon glyphicon-search"></i>&nbsp;Agregar parte</button>
									-->
									<div class="btn-group" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Buscar parte para agregar a la lista</label>">
										<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="glyphicon glyphicon-plus"></i>&nbsp;Agregar parte&nbsp;&nbsp;<span class="caret"></span>
										</button>
										<ul class="dropdown-menu">
											<li>
												<button type="button" onclick="MostrarArbol()" class="btn" style="width:100%;background: none;">&nbsp;Agregar por Taxonomía</button>
											</li>
											<li>
												<button type="button" onclick="$('#Lista_partes').modal('show')" class="btn" style="width:100%;background: none;">&nbsp;Agregar por lista</button>
											</li>
										</ul>
									</div>
								</td>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick="ExportaData()" class="btn btn-default btn-sm dropdown-toggle" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Exportar datos</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>&nbsp;Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>

                    <div class="col-md-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                                // [
                                    // 'attribute' => 'id_politica_mantenimiento',
                                    // 'label' => 'Bodega',
                                    // // 'vAlign'=>'middle', 
                                    // 'hAlign' => 'center',
                                    // 'headerOptions' => ['style' => 'white-space: normal; width: 50px; !important;'],
									// 'contentOptions'=>[ 'style'=>'width: 50px; !important;'], 
                                    // 'filterType'=>GridView::FILTER_SELECT2,
                                    // 'filterWidgetOptions'=>[
                                        // 'options' => ['placeholder' => 'Buscar Bodega...'],
                                        // 'pluginOptions' => [
                                            // 'allowClear' => true
                                        // ],
                                    // ],
                                    // 'filter'=> Yii::$app->params['array_bodega'],
                                    // 'value' => function ($model) {
                                        // return Yii::$app->params['id_bodega']?Yii::$app->params['array_bodega'][Yii::$app->params['id_bodega']]:'N/A';
                                    // }
                                // ],


								// [
									// 'label' => 'Bodega',
									// 'contentOptions'=> ['class' => '', 'style'=>"white-space: normal;width: 110px;"],
									// 'headerOptions' => ['class' => '', 'style' => "text-transform: ".Yii::$app->params['tipo_letra']." !important; font-size: calc(".Yii::$app->params['tamanio_letra_tabla'].") !important; white-space: normal;width: 110px;"],
									// 'vAlign'=>'middle',
									// 'hAlign' => 'center',
									// 'format' => 'raw',
									// 'value' => function ($model) {
                                        // return Yii::$app->params['id_bodega']?Yii::$app->params['array_bodega'][Yii::$app->params['id_bodega']]:'N/A';
									// },
								// ],
							
							

							
                                [
                                    'attribute' => 'id_parte',
									'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['id_parte'])?$model['id_parte']:'';
                                    }
                                ],
                                // 'codigo',
                                [
                                    'attribute' => 'nombre',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 210px; !important;'],
									'filterInputOptions' => [
										'class'       => 'form-control',
										'placeholder' => 'param1%param2%...'
									 ],
                                    'value' => function ($model) {
                                        return ($model['nombre'])?$model['nombre']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'nombre_fabricante',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 210px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['nombre_fabricante'])?$model['nombre_fabricante']:'';
                                    }
                                ],
                                // 'nombre_empresa',
                                [
                                    'attribute' => 'referencia_inteligente',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 120px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['referencia_inteligente'])?$model['referencia_inteligente']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'referencia_principal',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 180px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['referencia_principal'])?$model['referencia_principal']:'';
                                    }
                                ],
                                //'unidad_medida_compra_id',
                                //'cantidad_medida_compra',
                                //'unidad_medida_adicional_id',
                                //'cantidad_medida_adicional',
                                // 'grupo_inventario_id',
                                //'codigo_barra_id',
                                //'documento_id',
                                [
                                    'attribute'=>'activate',
                                    // 'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 50px; !important;'],
									'contentOptions'=>[ 'style'=>'width: 50px; !important;'], 
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_parte'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_parte'][$model['activate']];
                                    }
                                ],
                                // [
                                    // 'attribute' => 'titulo',
									// 'label' => 'nombre archivo explosión',
									// 'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'],
                                    // 'value' => function ($model) {
                                        // return ($model['titulo'])?$model['titulo']:'';
                                    // }
                                // ],
                                // [
                                    // 'attribute' => 'nroparte',
									// 'label' => 'número parte',
									// 'hAlign' => 'center',
									// 'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
                                    // 'value' => function ($model) {
                                        // return ($model['nroparte'])?$model['nroparte']:'';
                                    // }
                                // ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 2%; !important;'], 
                                    'contentOptions'=>[ 'style'=>'width: 2%;font-size:14px !important;'],
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            return Html::a('<span class="glyphicon glyphicon-book"></span>', 'javascript:verInventario("'.$model['id_parte'].'")', ["data-toggle" => "tooltip", "data-placement" => "top", "data-html" => "true", "data-original-title" => "<label> Ver Inventario</label>"]);
                                        },
                                        'inventario' => function ($url, $model) {
                                            // echo "<pre>";print_r($model);
											$data = base64_encode(json_encode($model));
                                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', NULL, ['onclick' => "$('#loading').removeClass('hide');setTimeout(function(){actualizacionIndividual('".$data."') }, 1)", "data-toggle" => "tooltip", "data-placement" => "top", "data-html" => "true", "data-original-title" => "<label>Actualizar Inventario</label>"]);
										},
                                    ],
                                ],
                            ],
                        ]); ?>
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

    Modal::begin([
        'header'=>'<h4>CREAR ARCHIVO EXCEL</h4>',
        'footer'=>'<button id="descargaExcel" name="descargaExcel" onclick ="descargaExcel()" class="btn btn-primary">Exportar información</button>',
        'id'=>'filtroPersonalizado',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
        $items = [];
		$array_campos_filtro = ['ID PARTE ADMINISTREMOS','NOMBRE SEGÚN FABRICANTE','NOMBRE SEGÚN EMPRESA','REFERENCIA SEGÚN FABRICANTE(OEM)','REFERENCIA INTELIGENTE'];
        foreach (Yii::$app->params['array_campos_parte'] as $key => $value) {
			if(in_array($key, $array_campos_filtro))
				$items[] = ['content' => $key];
        }
    ?>
    <table width="100%" style="font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
        <tr>
			<th><h5><label>Digite ID Parte</label></h5> <input type="text" id="id_parte_buscada" class="form-control" ><br></th>
		</tr>
        <tr>
			<td style="vertical-align: top; width: 48%">
				<h5><label>Campos a consultar</label></h5>
				<div class="panelesExportacion">
					<?php
					   echo Sortable::widget([
							'id' => 'panelorigen',
							'connected'=>true,
							'itemOptions'=>['class'=>'panel'],
							'items'=> $items,
						]);
					?>
				</div>
			</td>
			<td width="4%" class="text-center">
				&nbsp;&nbsp;<button id = "destino" class="btn btn-info btn-sm" data-toggle = "tooltip" data-placement = "top" data-html = "true" data-original-title = '<label>Mover todos los campos a <em>"campos consultados"</em></label>'><?=">>"?></button>&nbsp;&nbsp;
				&nbsp;
				&nbsp;&nbsp;<button id = "origen" class="btn btn-info btn-sm" data-toggle = "tooltip" data-placement = "top" data-html = "true" data-original-title = '<label>Mover todos los campos a <em>"campos a consultar"</em></label>'><?="<<"?></button>&nbsp;&nbsp;
			</td>
			<td style="vertical-align: top; width: 48%">
				<h5><label>Campos consultados</label></h5>
				<div class="panelesExportacion">
					<?php
						echo Sortable::widget([
							'id' => 'paneldestino',
							'connected'=>true,
							'itemOptions'=>['class'=>'alert alert-warning panel'],
							'items'=>[
								// ['content'=>'To Item 1'],
							],
							'pluginEvents' => [
							'sortupdate' => 'function(e, ui) {}',
							]
						]);
					?>
				</div>
			</td>
		</tr>
        <tr>
			<td colspan="3"><br>
				<div id = "errortareas" class="alert alert-danger hide" role="alert"><b>Error!</b> Seleccione campo(s) a exportar</div>
				<div id = "erroridparte" class="alert alert-danger hide" role="alert"><b>Error!</b> El id de parte debe ser un número</div>
			</td>
		</tr>
    </table>
    <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4>ÁRBOL TAXONOMICO</h4>',
        'footer'=>'<button id="Busqueda" name="Busqueda" onclick ="Busqueda()" class="btn btn-primary">REALIZAR BUSQUEDA</button>',
        'id'=>'ArbolTaxonomico',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div align="left">
            <table>
                <th>DIGITE NOMBRE A BUSCAR</th>
                <td>&nbsp;&nbsp;&nbsp;</td>
                <td>
                    <input type="text" id="arbol_busqueda_q" value="" class="input form-control" style="width: 250px">
                </td>
            </table>
        </div><br>
        <?php
        echo \yiidreamteam\jstree\JsTree::widget([
            'containerOptions' => [
                'class' => 'data-tree',
				'id' => 'arbol_busqueda',
            ],
            'jsOptions' => [
                'core' => [
                    'multiple' => false,
                    'data' => [
                        'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farboltaxomonia',
                        "dataType" => "json" // needed only if you do not supply JSON headers
                    ],
                    'themes' => [
                        // "theme" => "default",
                        'dots' => true,
                        'icons' => true,
                    ],
                    "check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
                    // "check_callback" => function ($operation, $node, $parent, $position, $more) {
                    //     
                    // },
                ],
                 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
                "plugins" => ["state", "search"],
            ]
        ]);
    Modal::end();


    //Modal para lista ots
    Modal::begin([
        'header'=>'<h4><label>Lista partes</label></h4>',
        'footer'=>'<div class="col-md-11"></div><div class="col-md-1 text-right"><label><button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default" data-dismiss="modal">Cancelar</button></label></div>',
        'id'=>'Lista_partes',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		$campos_no_mostrar = array('identificador','indice','marca','extension', 'modelo','claseActivo');
		$searchAttributes = [];
		$searchModel = [];
		$searchColumns = [];

		ActiveForm::begin(['action' => 'index.php?r=parte/index', 'id' => 'partes', 'method' => 'get',]);
			if(isset($lista_partes[0])){
				foreach ($lista_partes[0] as $key => $value) {
					$searchAttributes[]=$key;
				}

				foreach ($searchAttributes as $searchAttribute) {
					$filterName = $searchAttribute;
					$filterValue = Yii::$app->request->getQueryParam($filterName, '');
					$searchModel[$searchAttribute] = $filterValue;

					$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
					if($searchAttribute == 'fecha_inicio' || $searchAttribute == 'fecha_fin'){
						$filer = DatePicker::widget([
								'name' => $searchAttribute,
								'type' => DatePicker::TYPE_INPUT,
								'options' => ['placeholder' => 'Seleccione fecha ...'],
								'value' => $filterValue,
								'language' => 'es',
								'pluginOptions' => [
									'format' => 'yyyy-mm-dd',
									'autoclose' => true,
									'todayHighlight' => true,
									'autoWidget' => true,
								],
								'pluginEvents' => [
								   "changeDate" => "function(e) {
										// location.reload();
									}",
								   "clearDate" => "function(e) {
										// location.reload();
									}",
								]
							]);
					} 

					if(!in_array($searchAttribute, $campos_no_mostrar)){
						$searchColumns[] = [
							'attribute' => $searchAttribute,
							'filter' => $filer,
							'value' => $searchAttribute,
							'headerOptions' => ['style' => 'white-space: normal;'],
						];
					}
					
					$lista_partes = array_filter($lista_partes, function($item) use (&$filterValue, &$searchAttribute) {
						return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
					});
				}
			}
		ActiveForm::end();

		$nombre_archivo = date('Y-m-d').'-LISTA PARTES';
		\yii\widgets\Pjax::begin(['id' => 'table_parte', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
		echo GridView::widget([
			'dataProvider' => new ArrayDataProvider([
				'allModels' => $lista_partes,
				'sort' => [
					'attributes' => $searchAttributes,
				],
				'pagination' => [
					'pageSize' => 5,
				],
			]),
			'filterModel' => $searchModel,
			'options' => ['style' => 'width: 100%; font-size:'.Yii::$app->params['tamanio_letra_tabla']],
			'columns' => array_merge(
				$searchColumns, [
				[
					'class' => 'yii\grid\RadioButtonColumn',
					'radioOptions' => function ($model) {
						return [
							'id'=>"chk_".$model['id_parte'], 
							'data-toggle'=> 'tooltip',
							'data-html' => 'true',
							'data-placement'=> 'bottom',
							'title' => '<label>Elegir Parte</label>',
							'onclick' => 'AgregarParte(this)',
						];
					}
				  ],
			]),
			'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
			// 'pjax' => true,
			'panel' => [
				'beforeOptions' => ['class'=>'kv-panel-before'],
				'footer' => true,
				'heading' => false,
			],
			'toolbar' =>  [
				// '{toggleData}',
				// '{export}',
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
			'persistResize' => false,
			'responsiveWrap' => false,
		]);
		\yii\widgets\Pjax::end();
    Modal::end();












	
    Modal::begin([
        'header'=>'<h4>CANTIDADES INVENTARIO</h4>',
        'footer'=>'',
        'id'=>'ModalInventario',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		echo "<div id='updateModalContent'></div>";
	Modal::end();

	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		//Modal para creacion actualización individual
		Modal::begin([
			'header'=>'<h4>INVENTARIO POR PARTE</h4>',
			'footer'=>'<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>',
			'id'=>'form_individual',
			'size'=>'modal-lg',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<div id='bodyExistencias' name='bodyExistencias' style="max-height: 65vh;;overflow-x:auto;overflow-y:auto;" class="table-responsive">
					<!--
					<h4><label>DETALLE PARTE</label></h4>
					<table id="divTareas" id="divTareas" class="table table-condensed">
						<tr>
							<th width="15%"><label>Fecha Transacción</label></th>
							<td>
								<div class="row">
									<div class="col-md-6 col-xs-6">
										<?=DatePicker::widget([
											'id' => 'fecha_transaccion', 
											'name' => 'fecha_transaccion', 
											'value' => date('Y-m-d'),
											'removeButton' => false,
											'options' => [
												'placeholder' => 'Seleccione...', 
												'class' => "form-control requerido", 
												'title' => 'Fecha actualización inventario',
												'style' => "width: auto"
											],
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'todayHighlight' => true,
												'endDate' => 'now',
												'autoclose' => true,
											]
										]);
										?>
									</div>
									<div class="col-md-6 col-xs-1">
										<span class="glyphicon glyphicon-asterisk text-danger" style = "position: initial; left: -23px; top: 7px;"></span>
									</div>
								</div>
							</td>
							<th width="15%">
								<label>Consecutivo Alterno</label>
								<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Código del documento dado por otro sistema"></span>
							</th>
							<td id = "consecutivo_alterno">
								<input type="text" id="consecutivo_alterno" class="form-control" name="consecutivo_alterno" style="width:auto">
							</td>
						</tr>
						<tr>
							<th width="20%"><label>Referencia según fabricante</label></th>
							<td id = "referencia_principal"></td>					
						
							<th width="15%"><label>Referencia inteligente</label></th>
							<td id = "referencia_inteligente"></td>
						</tr>
						<tr>
							<th width="15%"><label>Nombre según fabricante(OEM)</label></th>
							<td id = "nombre_fabricante"></td>					
							<th width="15%"><label>Nombre según empresa</label></th>
							<td id = "nombre"></td>
						</tr>
					</table>
					<hr/>
					<p><label>Extensiones</label></p>
					-->
					<div style="overflow-x:auto;width: 190%">
						<table id="TblMarcas" name="TblMarcas" class="table table-condensed table-bordered" style="width: 100%">
							<thead>
								<tr>
									<th class = "text-center" style = "width: 150px">
										<label>Ref. Inteligente</label>
									</th>
									<th class = "text-center" style = "width: 300px">
										<label>Nombre según empresa</label>
									</th>								
									<th class = "text-center" style = "width: 100px">
										<label>Extensión</label>
									</th>
									<th class = "text-center" style = "width: 300px">
										<label>Descripción Extensión</label>
									</th>
									<th class = "text-center" style = "width: 170px">
										<label>Unidad medida</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Unidad medida para la compra"></span>
									</th>
									<th class = "text-center" style = "width: 160px">
										<label>Calidad Parte</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Calidad de la parte"></span>
									</th>
									<th class = "text-center" style = "width: 150px">
										<label>Var. Garantía</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Variable de garantía"></span>
									</th>
									<th class = "text-center" style = "width: 150px">
										<label>Vlr. Garantía</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor de garantía"></span>
									</th>
									<th class = "text-center" style = "width: 160px">
										<label>Fecha Caducidad</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Fecha Caducidad de la parte"></span>
									</th>
									<th class = "text-center" style = "width: 500px">
										<label>Bodega</label>
									</th>
									<!--								
									<th class = "text-center" style = "width: 500px">
										<label>Ubicación</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente de la bodega"></span>
									</th>
									-->
									<th class = "text-center" style = "width: 100px">
										<label>Cód. Activo</label>
									</th>
									<th class = "text-center" style = "width: 150px">
										<label>Precio Con Iva</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Precio último costo entrada con IVA"></span>
									</th>
									<th class = "text-center" style = "width: 120px">
										<label>Cantidad</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad en Inventario"></span>
									</th>
									<th class = "text-center" style = "width: 150px">
										<label>Valor total</label>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor total con IVA"></span>
									</th>
									<th class = "text-center" style = "width: 10px"></th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
				<br/>
				<div id = "errorindividual" class="alert alert-danger hide" role="alert"></div>			
			<?php
		Modal::end();

		Modal::begin([
			'header'=>'<h4>ACTUALIZACIÓN MASIVA INVENTARIO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo()" class="btn btn-primary">Actualizar inventario</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_actualización_inventario.xlsx">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</a>
				</p>
				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file',
							'id' => 'file',
							'options'=>[
								'enctype' => 'multipart/form-data',
								'multiple'=>false,
								'accept' => 'doc/*', 'file/*',
								'enableLabel' => TRUE,
							],
							'language' => 'es',
							'pluginOptions' => [
								'maxFileSize'=> Yii::$app->params['maxFileSize'],
								'previewClass' => "bg-warning",
								'showPreview' => false,
								'showCaption' => true,
								'showRemove' => false,
								'showUpload' => false,
								'browseClass' => 'btn btn-primary btn-block',
								'browseLabel' =>  'Examinar',
								'initialPreviewAsData'=> true,		
								'allowedFileExtensions' => ['xlsx','xls'],
							]
						]);
					?>
					</center>
					<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
				</p>
				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js" charset="UTF-8"></script>

<script type="text/javascript">
    var items = <?php echo json_encode($items, JSON_FORCE_OBJECT)?>;
    var array_bodega = <?php echo json_encode($array_bodega, JSON_FORCE_OBJECT)?>;
    var array_ubicacion = <?php echo json_encode($array_ubicacion, JSON_FORCE_OBJECT)?>;
    // var parametros = <?php echo json_encode($parametros, JSON_FORCE_OBJECT)?>;
    var parametros = '<?php echo base64_encode(json_encode($parametros))?>';
	var titulo_msj = '<label>Actualización inventario</label>';
    var id_parte = '';
    $(function() {
		$('body').tooltip({selector: '[data-toggle="tooltip"]'});

		$('#myModal:first').css('zIndex',1051);
        // Busqueda en el arbol.
        var to = false;
        $('#arbol_busqueda_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#arbol_busqueda_q').val();
                $('#arbol_busqueda').jstree(true).search(v);
            }, 250);
        });

        $('#arbol_busqueda').bind('select_node.jstree', function (e, data) {
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusqueda_parte'?>',
                type: 'post',
                dataType: "json",
                async: false,
                data: {
                    'id_estructura_arbol' : data.node.id,
                },
                success: function (data) {
                    id_parte = data;
                }
            });
        });

        $("#destino").click(function() {
            $('#panelorigen li').each(function(){
                var $this = $(this);
                $this.appendTo('#paneldestino');
            });
        });

        $("#origen").click(function() {
            $('#paneldestino li').each(function(){
                var $this = $(this);
                $this.appendTo('#panelorigen');
            });
        });
    });

    function ExportaData(){
        $('#filtroPersonalizado').modal('show');
        $('#filtroPersonalizado .modal-body').css('overflow-y', 'auto'); 
        $('#filtroPersonalizado .modal-body').css('max-height', $(window).height() * 0.7);
        $('#filtroPersonalizado .modal-body').css('min-height', $(window).height() * 0.7);

        $('#panelorigen').css('min-height', '200px');
        $('#paneldestino').css('min-height', '200px');        
    }

    function descargaExcel(){
        lista_campos = '';
        $("#paneldestino li").each(function() {
            lista_campos+=$(this).text()+'||';  
        });

        $('#errortareas').addClass('hide');
        $('#erroridparte').addClass('hide');
        if(lista_campos == ''){
            $('#errortareas').removeClass('hide');
            return false;
        }

        if (!/^([0-9])*$/.test($('#id_parte_buscada').val())){
            $('#erroridparte').removeClass('hide');
            return false;
        }

        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="partes" />' +
          '<input type="text" name="id_parte_busc" value = "'+$('#id_parte_buscada').val()+'" />' +
          '<input type="text" name="campos" value="'+lista_campos+'" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    function MostrarArbol(){
        $('#ArbolTaxonomico').modal('show');
        $('#ArbolTaxonomico .modal-body').css('overflow-y', 'auto'); 
        $('#ArbolTaxonomico .modal-body').css('max-height', $(window).height() * 0.7);
        $('#ArbolTaxonomico .modal-body').css('min-height', $(window).height() * 0.7);
    }

    function Busqueda(){
		$('#loading').removeClass('hide');
		$('#ArbolTaxonomico').modal('hide');
		var url = 'index.php?r=suministros/listapartesinventario'
		var form = $('<form action="' + url + '" method="post">' +
		  '<input type="text" name="id_bodega" value="' + '<?=$id_bodega?>' + '" />' +
		  '<input type="text" name="id_parte" value="' + id_parte + '" />' +
		  '<input type="text" name="parametros" value="' + parametros + '" />' +
		  '</form>');
		$('body').append(form);
		form.submit();
    }

	function AgregarParte(obj){
		$('#loading').removeClass('hide');
		$('#ArbolTaxonomico').modal('hide');
		var url = 'index.php?r=suministros/listapartesinventario'
		var form = $('<form action="' + url + '" method="post">' +
		  '<input type="text" name="id_bodega" value="' + '<?=$id_bodega?>' + '" />' +
		  '<input type="text" name="id_parte" value="' + obj.id.replace('chk_','') + '" />' +
		  '<input type="text" name="parametros" value="' + parametros + '" />' +
		  '</form>');
		$('body').append(form);
		form.submit();
		$("#Lista_partes").modal('hide');
	}

    function verInventario(id_parte){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarInventario(id_parte) }, 30);
	}
	
	function CargarInventario(id_parte){
		$('#ModalInventario').modal('show');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Finventario'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id_parte' : id_parte
			},
			success: function (data) {
				if(data.success == 0){
					cadena = data.msg;
				}else{
					cadena = '<table width = "100%" class="table table-bordered">';
					cadena+='<thead><tr><th width = "80%"><label>Parte</label></th><th width = "20%"><label>Unidad Medida</label></th><th width = "20%"><label>Ubicación</label></th><th width = "20%" class = "text-center"><label>Existencia</label></th><th width = "20%" class = "text-center"><label>Disponibilidad</label></th></tr></thead>';
					cadena+='<tbody>';
					$.each(data, function( index, value ) {
						cadena+='<tr><td>'+value.nombre+'</td><td>'+value.unidad_medida+'</td><td class = "text-center">'+value.ubicacion+'</td><td class = "text-center">'+value.cantidad_existente+'</td><td class = "text-center">'+value.cantidad_inventario+'</td></tr>';
					});
					cadena+='</tbody>';
					cadena+= '</table>';
				}

				$('#ModalInventario #updateModalContent').html(cadena);
				$('#loading').addClass('hide');
			}
		});
	}

	function actualizacionIndividual(data){
		// console.log(JSON.parse(Base64.decode(data)));
		var data_parte = JSON.parse(Base64.decode(data));

		$('#form_individual #bodyExistencias #TblMarcas tbody').remove();
		$.each(data_parte, function( index, value ) {
			// console.log(index, value);
			$('#'+index).html(value);

			if(index == 'id_parte'){
				var cadena = '';array_fecha_caducidad = [];array_select = [];
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultainventarioactivo'?>',
					type: 'post',
					dataType: "json",
					async: false,
					data: {
						'id_parte' : value,
						'id_bodega' : '<?=$id_bodega?>',
						'nueva_parte' : data_parte['nueva_parte'],
					},
					success: function (data) {
						// console.log(data);
						if(data.success == 0){
							cadena+= data.msg;
						}else{
							cadena+='<tbody>';
							$.each(data, function( index, value ) {
								if(value.id_activo)
									var id_campo_tabla = value.id_parte_marca+'_'+value.id_activo;
								else
									var id_campo_tabla = value.id_parte_marca;

								cadena+='<tr id = "'+id_campo_tabla+'">';
								cadena+='<td style="display:none"><input type="hidden" id="id" class ="requerido" value="'+id_campo_tabla+'"></td>';
								cadena+='<td>'+value.referencia_inteligente+'</td>';
								cadena+='<td>'+value.nombre_segun_empresa+'</td>';
								cadena+='<td>'+value.extension+'</td><td>'+value.descripcion_extension+'</td><td class = "text-center">'+(value.unidad_medida_compra?value.unidad_medida_compra:'')+'</td>';
								cadena+='<td class = "text-center">'+value.calidad_parte+'</td><td class = "text-center">'+(value.variable_garantia?value.variable_garantia:'')+'</td>';
								cadena+='<td class = "text-center">'+(value.valor_garantia?value.valor_garantia:'')+'</td>';

								var requerido = '';var icono = '';
								if(value.caducidad == 1){
									requerido = 'requerido';
									icono = '<span class="glyphicon glyphicon-asterisk text-danger asterisco_oblig"></span>';
								}

								cadena+='<td><input type="text" id="fecha_caducidad-'+id_campo_tabla+'" class="form-control text-center '+requerido+'" value = "">'+icono+'</td>';
								array_fecha_caducidad[array_fecha_caducidad.length] = 'fecha_caducidad-'+id_campo_tabla;

								var disabled_bodega = 'disabled';
								
								// if('<?=$id_bodega?$id_bodega:0?>'==0){ // Sino se ha filtrado una bodega
								// if(data_parte['nueva_parte'] == 1 && '<?=$id_bodega?$id_bodega:0?>'!=0){// Si se agrega una parte despues de haber filtrado una bodega
									// disabled_bodega = '';
								// }

								if(data_parte['nueva_parte'] == 1){
									if(array_bodega['<?=$id_bodega?>'])
										cadena_select+='<option value="<?=$id_bodega?>" selected>'+array_bodega['<?=$id_bodega?>']['nombre']+'</option>';
									else
										cadena_select+='<option value="" selected>!Error Verificar configuración bodega</option>';
								}else{
									var cadena_select = '';
									$.each(array_bodega, function( index_bod, value_bod ) {
										var selected = '';
										if(value.id_bodega == index_bod){
											selected = 'selected';
										}

										cadena_select+='<option value='+index_bod+' '+selected+'>'+value_bod['nombre']+'</option>';
									});
								}
								cadena+='<td class = "text-center"><select id="bodega-'+id_campo_tabla+'" class="form-control requerido" data-id = "'+id_campo_tabla+'" '+disabled_bodega+'>'+cadena_select+'</select><span class="glyphicon glyphicon-asterisk text-danger asterisco_oblig"></span></td>';
								array_select[array_select.length] = 'bodega-'+id_campo_tabla;

								// cadena+='<td class = "text-center"><select id="ubicacion-'+id_campo_tabla+'" class="form-control requerido" data-id = "'+id_campo_tabla+'"></select><span class="glyphicon glyphicon-asterisk text-danger asterisco_oblig"></span></td>';
								// array_select[array_select.length] = 'ubicacion-'+id_campo_tabla;
								cadena+='<td class = "text-center">'+(value.cod_activo?value.cod_activo:'')+'</td>';

								var readonly = '';var vt = '';
								// Si se agrega una parte se editar los campos
								// if(data_parte['nueva_parte'] == 0 && '<?=$id_bodega?$id_bodega:0?>'!=0){
								if(data_parte['nueva_parte'] == 0){
									readonly = 'readonly="true"';
									vt = value.costo_con_iva*value.cantidad;
								}

								if(value.costo_con_iva && value.cantidad){
									var vt = parseFloat(value.costo_con_iva)*parseFloat(value.cantidad);
									vt = formato_cadena_numero(vt);
								}

								cadena+='<td class = "text-center"><input type="text" id="costo_con_iva-'+id_campo_tabla+'" class="form-control text-center requerido" onkeyup="formato_numero(this);" onchange="calcular_total('+"'"+id_campo_tabla+"'"+');formato_numero(this);" value = "'+value.costo_con_iva+'" '+readonly+'><span class="glyphicon glyphicon-asterisk text-danger asterisco_oblig"></span></td>';
								cadena+='<td class = "text-center"><input type="text" id="valor_inventario-'+id_campo_tabla+'" class="form-control text-center requerido" onkeyup="formato_numero(this);" onchange="calcular_total('+"'"+id_campo_tabla+"'"+');formato_numero(this);" value = "'+value.cantidad+'" '+readonly+'><span class="glyphicon glyphicon-asterisk text-danger asterisco_oblig"></span></td>';
								cadena+='<td class = "text-center"><label class="form-control" id = "costo_total_con_iva-'+id_campo_tabla+'">'+vt+'</label></td>';

								if(data_parte['nueva_parte'] == 1)
									cadena+='<td class="text-center"><label><button type="button" id="btn-'+id_campo_tabla+'" onclick="AgregarIndividual(this)" class="btn btn-primary btn-xs">actualizar existencia</button></label></td>';
								else
									cadena+='<td class="text-center"></td>';

								cadena+='</tr>';
							});
							cadena+='</tbody>';
						}
					}
				});
				$('#form_individual #bodyExistencias #TblMarcas').append(cadena);
			}
		});	

		$.each(array_fecha_caducidad, function( index, nombre ) {
			// // // Documentacion https://bootstrap-datepicker.readthedocs.io/en/latest/
			$('#'+nombre).datepicker({
				dateFormat: "yyyy-m-d",
				altFormat: "yyyy-m-d",
				format: "yyyy-mm-dd",
				autoclose: true,
				language: "es",
			});
		});
		// console.log('array_select', array_select);

		$.each(array_select, function( index, nombre ) {
			$("#"+nombre).select2({
				placeholder: "Seleccione ...",
				allowClear: true,
				theme: "krajee",
				width: '100%',
			}).on("select2:opening", function(e) {
				$('#form_individual').removeAttr('tabindex', '-1');
			}).on("select2:close", function(e) {
				$('#form_individual').removeAttr('tabindex', '-1');
			}).on("select2:select", function(e) {
				var select_seleccionado = e.target;
				var option_seleccionada = e.params.data.id;
				// console.log('e', e.target);
				if(select_seleccionado.id.indexOf("bodega-") !== -1){
					var select_dependiente =  $('#ubicacion-'+select_seleccionado.attributes['data-id'].value);
					var option_seleccionada = array_bodega[e.params.data.id]['id_estructura_arbol'];
					select_dependiente.find('option').remove().end();
					$.each(array_ubicacion, function( index, data ) {
						if(index == option_seleccionada){
							$.each(array_ubicacion[index], function( index1, data1 ) {
								select_dependiente.append(new Option(data1, index1, true, true));
							});
						}
					});

					select_dependiente.val('').trigger('change');
				}	
			}).on("select2:unselect", function(e) {
				if(e.target.id.indexOf("bodega-") !== -1){
					var select_dependiente =  $('#ubicacion-'+e.target.attributes['data-id'].value);
					select_dependiente.find('option').remove().end();
				}
			});
			
			// $("#"+nombre).val('').trigger('change');
		});

		$('#form_individual').modal('show');
		$('#loading').addClass('hide');
	}

    function AgregarIndividual(btn){
		var $btn = $(btn).button('loading');
		$('#errorindividual').addClass('hide');
        var data = [];
        var validar = 'S';
		var array_data = {};
		id = $(btn).attr('id').replace('btn-', ''),
		
		// validar informacion de datos detalle parte
		$("table#divTareas input").each(function (index) {
			if(!this.value && $(this).hasClass("requerido"))
				validar = 'N';
			if(this.value)
				array_data[this.id] = this.value;
		});
        if(validar == 'N'){
            $('#errorindividual').html('<label><b>Error!</b> Se debe completar la información detalle parte.</label>');
            $('#errorindividual').removeClass('hide');
			$btn.button('reset');
            return false;
        }

		var array_aux = {};
		$("table#TblMarcas tbody tr#"+id+" .requerido").each(function (index) {
			// Si la lista ubicación no tiene opciones entonces se omite su diligenciamiento
			if(this.id.indexOf("ubicacion-") !== -1){
				if(this.options.length > 0 && !this.value){
					validar = 'N';
					// console.log(this);
				}
				if(this.options.length > 0 && this.value){
					array_aux[this.id] = this.value;
				}
			}else{
				if(!this.value){
					validar = 'N';
					// console.log(this);
				}else{
					array_aux[this.id] = this.value;
				}
			}

			array_data[id] = array_aux;
		});			
		if(validar == 'N'){
			$('#errorindividual').html('<label><b>Error!</b> Se debe completar la información.</label>');
			$('#errorindividual').removeClass('hide');
			$btn.button('reset');
			return false;
		}

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Factualizarexistencia'?>',
            type: 'post',
            dataType: "json",
			async: false,
			cache: false,
			data: {'informacion' : array_data},
            success: function (data) {
				lanzaRespuesta(titulo_msj, data, false);
				$btn.button('reset');
				// $('#form_individual').modal('hide');
				// if(data.success == 1){
					// // Limpiar cajas
					// $("table#divTareas .requerido").each(function (index) {
						// $(this).val('').trigger('change');
					// });
				// }
            }
        });
    }

	function actualizacionMasiva(){
		$("#form_masivo").modal('show');
	}

    function AgregarMasivo(){
		$('#errormasivo').addClass('hide');
		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información del inventario.</label>');
            $('#errormasivo').removeClass('hide');
			event.preventDefault();
		}
	}

	function calcular_total(identificador){
		var costo_con_iva = $('#costo_con_iva-'+identificador).val()?parseFloat($('#costo_con_iva-'+identificador).val().replace(/,/g, '')):0;
		var valor_inventario = $('#valor_inventario-'+identificador).val()?parseFloat($('#valor_inventario-'+identificador).val().replace(/,/g, '')):0;
        num = (valor_inventario*costo_con_iva).toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
        num = num.split('').reverse().join('').replace(/^[\,]/,'');		
		$('#costo_total_con_iva-'+identificador).html(num);	
	}
</script>