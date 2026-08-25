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

Yii::$app->params['permisos'] = $permisos;
if(isset($permisos[29])){
    $botones_accion.='{edicionOrden}';
}
// echo "<pre>";print_r($permisos);die;

if(Yii::$app->params['oc_in_ot'] == '1'){
	$content = ['content' => 
				   Html::button('<i class="glyphicon glyphicon-usd"></i> Ordenes de servicio', ['type' => 'button', 'title' => 'Ordenes de trabajo con ordenes de servicio', 'class' => 'text-primary btn btn-sm btn-info', 'onclick' => 'ExportarOC()'])
			   ];
}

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
                        <div class="panel-heading"><label>Lista ordenes trabajo cerradas</label></h4></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
                                <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['edicionotcerrada'], ['class' => 'btn btn-default']) ?>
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

                                        $nombre_archivo = date('Y-m-d').'-LISTA ORDENES DE TRABAJO CERRADAS';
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
                                                                'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($model)), 'permisos' => base64_encode(json_encode(Yii::$app->params['permisos'])), 'modulo' => 'cierre']),
                                                                'id' => $key,
                                                                'class'=>'text-black',
                                                                'onclick' => "f($key)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
																'data-html'=> 'true',
                                                                'title' => '<label>VER ORDEN</label>', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
														'ver' => function ($url, $model, $key) {
															return
															Html::a('&nbsp<button style= "border:0; background:transparent"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>', 
															Url::toRoute([
																'vehiculo/editarordencierre', 'proceso' => 'cerrada',
															]),
															[
																'id'=>'VIEW_OT-'.$model['id_orden_trabajo'],
																'data-toggle'=> 'tooltip',
																'data-placement'=> 'bottom',
																'data-html'=> 'true',
																'title' => '<label>VER ORDEN CERRADA</label>',
																'data-model' => base64_encode(json_encode($model)),
																'data-url' => base64_encode($_SERVER['REQUEST_URI']),
																'class'=>'text-success',
																'style' => 'border:0; background:transparent',
																'data' => [
																	'method' => 'post',
																	'params' => [
																		'model' => base64_encode(json_encode($model)),
																		'url' => base64_encode($_SERVER['REQUEST_URI']),
																		'modo' => 'consulta'
																	],
																],
																'onclick' => "$('#loading').removeClass('hide')",
															]);	
                                                        },
														'edicionOrden' => function ($url, $model, $key) {
															return
															Html::a('&nbsp<button style= "border:0; background:transparent"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></button>', 
															Url::toRoute([
																'vehiculo/editarordencierre', 'proceso' => 'cerrada',
															]),
															[
																'id'=>'btnCerrar'.$model['id_orden_trabajo'],
																'data-toggle'=> 'tooltip',
																'data-placement'=> 'bottom',
																'data-html'=> 'true',
																'title' => '<label>EDITAR ORDEN CERRADA</label>',
																'data-model' => base64_encode(json_encode($model)),
																'data-url' => base64_encode($_SERVER['REQUEST_URI']),
																'class'=>'text-success',
																'style' => 'border:0; background:transparent',
																'data' => [
																	'method' => 'post',
																	'params' => [
																		'model' => base64_encode(json_encode($model)),
																		'url' => base64_encode($_SERVER['REQUEST_URI']),
																		'permisos' => base64_encode(json_encode(Yii::$app->params['permisos'])),
																	],
																],
																'onclick' => "$('#loading').removeClass('hide')",
															]);
                                                        },
                                                    ],
                                                ],
                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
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
	var titulo = '<label>CIERRE ORDENES TRABAJO</label>';
    $(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();

		if(modulo_origen == 'modulos'){
			if(modo == 'consulta'){
				var link = $('#VIEW_OT-<?= $_GET['id_solicitud_trabajo']?>');
			}else{
				var link = $('#btnCerrar<?= $_GET['id_solicitud_trabajo']?>');
			}

			if (link.length) {
				console.log('link ', link.attr('href'));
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

    function ExportarOC(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="exportar_lista_oc" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }
</script>