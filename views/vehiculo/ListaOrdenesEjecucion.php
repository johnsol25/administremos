<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\web\JqueryAsset;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput; // http://demos.krajee.com/masked-input
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use kartik\file\FileInput;
use yii\web\JsExpression;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaOrdenesCierre-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{ordenTrabajo}';
$CheckboxColumn = [];$content = '';

if($permisos[1]){
	$botones_accion.='{ver}';
}

if(isset($permisos[14])){
    $botones_accion.='{ejecucionOrden}';

    $CheckboxColumn = [
                          'class' => '\kartik\grid\CheckboxColumn',
							'checkboxOptions'=>function ($model, $key, $index){
								return [
									'id'=>"chk_".$model['id_orden_trabajo'], 
									'title' => '<label>Ejecución orden</label>', 
									'data-toggle'=> 'tooltip',
									'data-placement'=> 'left',
									'data-html' => 'true',
									'onclick'=>"" 
								];
                          },
                      ];

    // $content =  ['content' => 
                    // Html::button('<i class="glyphicon glyphicon-edit"></i> Cerrar Ordenes Seleccionadas', ['type' => 'button', 'title' => 'Cerrar todas la orden', 'class' => 'text-primary btn btn-success', 'onclick' => 'CerrarAll()'])
                // ];
}

// echo "<pre>";print_r($items);die;
// echo "<pre>";print_r($proceso);die;
Yii::$app->params['proceso'] = $proceso;

$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #cierre .modal-dialog, #edicion .modal-dialog {
        width: auto;
        max-width: 90%;
    }

    .divTareas{
        vertical-align: top;
        padding: 5px;
        -webkit-box-shadow:inset 0 0 1px 0 #CE0C22;
        box-shadow:inset 0 0 1px 0 #CE0C22;
		min-height: 350px;
    }

	#info, #info_edicion{
		position: absolute;
		right: 15px;
		top: 35px;
	}

    .nrotarea{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		position: absolute;
		right: 14px;
		top: 59px;
		cursor: pointer;
    }
	
	.tareafinalizada{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #5cb85c;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareafinalizada label{
		position: relative;
		top: 6px;
	}
	
	.tareasininiciar{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #D9534F;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasininiciar label{
		position: relative;
		top: 6px;
	}
	
	.tareasejecucion{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #F0AD4E;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasejecucion label{
		position: relative;
		top: 6px;
	}
	
	.tareasparadas{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #337AB7;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasparadas label{
		position: relative;
		top: 6px;
	}

    span.form-control, label.form-control{
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?>) !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        min-height: 28px;
        height: auto !important;
    }
	
	#lista_tareas input[name="radioTareaEdicion"], #lista_tareas_cierre input[name="radioTareaCierre"]{
		top: -6px;
		left: 0px;
		position: absolute;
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

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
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
                    <!-- LISTA ORDENES DE TRABAJO EN EJECUCIÓN-->
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>LISTA ORDENES TRABAJO</label></h4></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
									<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['ejecucion'], ['class' => 'btn btn-default']) ?>

									<?php if($acceso_valido_cierre == 'S'){
										echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Cierre OT', ['cierre'], ['class' => 'btn btn-default']);
									}?>

									<?php
                                        $campos_no_mostrar = array('id_politica','fecha_creacion','id_estado','id_empleados', 'documentos','repuestos','orden_compra');
                                        $searchAttributes = [];
                                        $searchModel = [];
                                        $searchColumns = [];

                                        ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
                                            if(isset($items[0])){
                                                foreach ($items[0] as $key => $value) {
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
                                                    
                                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                        return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();

                                        $nombre_archivo = date('Y-m-d').'-LISTA ORDENES DE TRABAJO EJECUCIÓN';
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
                                            'filterModel' => $searchModel,
                                            'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    'header' => '',
                                                    'headerOptions' => ['style' => 'color:#337ab7; width:7%'],
													'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                                    'template' => $botones_accion,
                                                    'buttons' => [
                                                        'ordenTrabajo' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($model)), 'modulo' => 'cierre']),
                                                                'id' => $key,
                                                                'class'=>'text-black',
                                                                'onclick' => "f($key)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'left',
                                                                'data-html'=> 'true',
                                                                'title' => '<label>Ver Orden</label>', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
														'ver' => function ($url, $model, $key) {
															// $url = 'vehiculo/ejecucionorden';
															$url = 'vehiculo/editarordenejecucion';
															$icono = 'glyphicon glyphicon-eye-open';
															$title = '<label>Registrar Ejecución Orden <br/>'.$model['estado'].'</label>';
															$url = Url::toRoute([$url]);
															$params = [
																'model' => base64_encode(json_encode($model)),
																'url' => base64_encode($_SERVER['REQUEST_URI']),
																'modo' => 'consulta'
															];

															// Si el direccionamiento viene desde un boton del formulario de edicion de una ot
															if($_GET['modulo_origen'] != 'modulos'){
																if(Yii::$app->params['estado_planeacion'] == $model['id_estado'] || Yii::$app->params['estado_abierto'] == $model['id_estado']){
																	$url = ['listadordenestrabajo', 'modulo_origen' => 'programacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo'], 'modo' => 'consulta'];
																	$icono = 'glyphicon glyphicon-eye-open';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('planeacion', 1);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}

																if(Yii::$app->params['estado_programacion'] == $model['id_estado']){
																	$url = ['listadordenestrabajoprogramacion', 'modulo_origen' => 'planeacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo'], 'modo' => 'consulta'];
																	$icono = 'glyphicon glyphicon-eye-open';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('programacion', 1);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}
															}

															if($url){
																return
																Html::a('&nbsp<button style= "border:0; background:transparent"><span class="'.$icono.'" aria-hidden="true"></span></button>', 
																$url,
																[
																	'id'=>'VIEW_OT'.$model['id_orden_trabajo'],
																	'data-toggle'=> 'tooltip',
																	'data-placement'=> 'left',
																	'data-html'=> 'true',
																	'title' => $title,
																	'class'=>'text-success',
																	'style' => 'border:0; background:transparent',
																	'data' => [
																		'method' => 'post',
																		'params' => $params,
																	],
																]);
															}
                                                        },
														'ejecucionOrden' => function ($url, $model, $key) {
															// $url = 'vehiculo/ejecucionorden';
															$url = 'vehiculo/editarordenejecucion';
															$icono = 'glyphicon glyphicon-dashboard';
															$title = '<label>>Registrar Ejecución Orden <br/>'.$model['estado'].'</label>';
															$url = Url::toRoute([$url]);
															$params = [
																'model' => base64_encode(json_encode($model)),
																'url' => base64_encode($_SERVER['REQUEST_URI']),
															];

															// Si el direccionamiento viene desde un boton del formulario de edicion de una ot
															if($_GET['modulo_origen'] != 'modulos'){
																if(Yii::$app->params['estado_planeacion'] == $model['id_estado'] || Yii::$app->params['estado_abierto'] == $model['id_estado']){
																	$url = ['listadordenestrabajo', 'modulo_origen' => 'programacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo']];
																	$icono = 'glyphicon glyphicon-pencil';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('planeacion', 3);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}

																if(Yii::$app->params['estado_programacion'] == $model['id_estado']){
																	$url = ['listadordenestrabajoprogramacion', 'modulo_origen' => 'planeacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo']];
																	$icono = 'glyphicon glyphicon-pencil';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('programacion', 3);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}
															}
															if($url){
																return
																Html::a('&nbsp<button style= "border:0; background:transparent"><span class="'.$icono.'" aria-hidden="true"></span></button>', 
																$url,
																[
																	'id'=>'btnEjecutar'.$model['id_orden_trabajo'],
																	'data-toggle'=> 'tooltip',
																	'data-placement'=> 'left',
																	'data-html'=> 'true',
																	'title' => $title,
																	'class'=>'text-success',
																	'style' => 'border:0; background:transparent',
																	'data' => [
																		'method' => 'post',
																		'params' => $params,
																	],
																]);
															}
                                                        },
                                                    ],
                                                ],
                                                $CheckboxColumn,
                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                            // 'pjax' => true,
                                            'panel' => [
                                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                                'footer' => true,
                                                'heading' => false,
                                            ],
                                            'toolbar' =>  [
                                                $content,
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
                                            'persistResize' => false,
                                            'responsiveWrap' => false,
                                        ]);
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	const modulo_origen = '<?=$_GET['modulo_origen']?>';
	const modo = '<?=$_GET['modo']?>';
    // var array_partes = <?php echo json_encode($array_partes)?>;
    // var lista_personas = <?php echo json_encode($lista_personas, JSON_FORCE_OBJECT)?>;
	// var lista_empleados = <?php echo json_encode($array_empleados, JSON_FORCE_OBJECT)?>;
	var titulo = '<label>EJECUCIÓN ORDENES TRABAJO</label>';
    $(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();

		if(modulo_origen == 'planeacion' || modulo_origen == 'modulos'){
			if(modo == 'consulta'){
				var link = $('#VIEW_OT<?= $_GET['id_solicitud_trabajo']?>');
			}else{
				var link = $('#btnEjecutar<?= $_GET['id_solicitud_trabajo']?>');
			}

			if (link.length) {
				var form = $('<form>', {
					'method': 'POST',
					'action': link.attr('href')
				});

				var params = link.data('params');

				$.each(params, function (key, value) {
					form.append($('<input>', {
						type: 'hidden',
						name: key,
						value: value
					}));
				});

				// CSRF TOKEN (OBLIGATORIO EN YII2)
				form.append($('<input>', {
					type: 'hidden',
					name: yii.getCsrfParam(),
					value: yii.getCsrfToken()
				}));

				$('body').append(form);
				form.submit();
			}			
		}
	});
</script>