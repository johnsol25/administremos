<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
use kartik\widgets\DateRangePicker;
use kartik\date\DatePicker;
use yii\widgets\ActiveForm;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteComparendos-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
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
        'size'=>'modal-md',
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
                    <!-- LISTA TAREAS PREVENTIVAS POR APROBAR DE TRABAJO -->
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>LISTA GENERAL DOCUMENTOS</label></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
                                    <?php
                                        $campos_no_mostrar = array('nombre_archivo');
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
                                                    if($searchAttribute == 'fecha_reporte_sistema'){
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

                                        $nombre_archivo = 'LISTADO COMPARENDOS REALIZADOS '.date('Y-m-d');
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
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    'header' => '<span style="color:#fff">_______</span>',
                                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                                    'template' => '{comparendo}',
                                                    'buttons' => [
                                                        'comparendo' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['humano/verdocumento', 'model' => $model['nombre_archivo'], 'tipo_documento' => 'COMPARENDO']),
                                                                'id' => $key,
                                                                'class'=>'text-black',
                                                                'onclick' => "f($key)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'title' => 'Ver orden', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        }, 
                                                    ],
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
                                                Html::button('<i class="glyphicon glyphicon-eye-open"></i> Consultar SIMIT', ['type' => 'button', 'title' => 'Aprobar tareas seleccionadas', 'class' => 'text-primary btn btn-info', 'onclick' => 'AbrirSimit()']),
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
    function AbrirSimit(){
        window.open('<?=Yii::$app->params['url_simit']?>', '_blank');
    }
</script>