<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use kartik\widgets\DatePicker;
use yii\helpers\Url;
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista revisionPreoperacional-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
Yii::$app->params['id_formulario'] = $id_formulario;
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
</style>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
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

				<?php
				$class_alert = 'alert-success';
				if(json_decode($resp_importacion_api_firebase)->success == 0){
					$class_alert = 'alert-danger';
				}

				if(json_decode($resp_importacion_api_firebase)->success == 2){
					$class_alert = 'alert-warning';
				}
				?>
				<div class="alert <?=$class_alert?>" role="alert"><label>
					<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
					<?=json_decode($resp_importacion_api_firebase)->msg?></label>
				</div>

                <p>
                    <?php
                        if(isset($permisos[2])){
                            echo Html::a('<span class="glyphicon glyphicon-check" aria-hidden="true"></span> Crear Alistamiento Superficial', ['formularioalistsuper'], ['class' => 'btn btn-default']);
                        }
                    ?>
                </p>

                <?php //echo "<pre>";print_r($searchModel);die;
                    $gridColumns = [
                        // ['class' => 'kartik\grid\SerialColumn',],
                        [
                            'attribute'=>'nro_revision',
                            'label'=>'Nro revisión',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'white-space: normal; width: 100px'], 
                        ],

                        [
                            'attribute'=>'codigo',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'white-space: normal; width: 100px'], 
                        ],
                        [
                            'attribute'=>'placa',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'white-space: normal; width: 100px'], 
                        ],
                        [
                            'attribute'=>'novedad',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'white-space: normal;'], 
                        ],
                        [
                            'attribute'=>'instruccion_recibida',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'white-space: normal;'], 
                        ],
                        [
                            'attribute' => 'fecha_reporte',
							'label' => 'fecha inicio',
                            'headerOptions' => ['style' => 'white-space: normal; width: 150px'], 
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'filterType'=>GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    // 'autoWidget' => true,
                                    'autoclose' => true,
                                    'todayBtn' => true,
                                ],
                            ],
                        ],
                        [
                            'attribute' => 'fecha_creacion',
							'label' => 'fecha fin',
                            'headerOptions' => ['style' => 'white-space: normal; width: 150px'], 
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'filterType'=>GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    // 'autoWidget' => true,
                                    'autoclose' => true,
                                    'todayBtn' => true,
                                ],
                            ],
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => 'Acción',
                            'headerOptions' => ['style' => 'color:#337ab7'],
                            'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                            'template' => '{revision}',
                            'buttons' => [
                                'revision' => function ($url, $model, $key) {
                                    return 
                                    Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
                                        ['pdfrevision'], 
                                        [
                                            'title' => 'Descargar alistamiento',
                                            'data-method' => 'POST',
                                            'data-params' => ['id_revision' => $model->nro_revision, 'tipo' => 'IS', 'id_activo' => $model->id_activo, 'id_formulario' => Yii::$app->params['id_formulario']],
                                            'data-pjax' => '0',
                                        ],
                                        // ['target'=>'_blank'],
                                        ['class' => 'btn btn-default']);
                                },
                            ],
                        ]
                    ];

                    $nombre_archivo = 'LISTA REVISIONES PREOPERACIONALES';
                    echo GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'options' => ['id'=> 'tabla_reportes', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                        // 'tableOptions'=>['style' => 'font-size:0.8em'/*, 'class'=>'table-striped table-bordered table-condensed'*/],
                        'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                        'columns' => $gridColumns,
                        'pjax' => true,
                        'panel' => [
                            'beforeOptions' => ['class'=>'kv-panel-before'],
                            'footer' => true,
                            'heading' => false,
                        ],
                        'toolbar' =>  [
                            // '{toggleData}',
                            '{export}',
                            ['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar todo', ['type' => 'button', 'title' => 'Exportar todos los datos', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcel
                                ()'])
                            ]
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
                ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="revision" />' +
          '<input type="text" name="cond" value="null" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }
</script>