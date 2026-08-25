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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista vencimiento-vehiculo");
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
                        <div class="panel-heading"><label>LISTA DOCUMENTOS VENCIDOS</label></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
                                    <?php
                                        $campos_no_mostrar = array();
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
													$filterValue = mb_strtolower($filterValue, 'UTF-8');
                                                    $searchModel[$searchAttribute] = $filterValue;

                                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                    if($searchAttribute == 'fecha_vencimiento'){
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
                                                        if($searchAttribute == 'alerta'){
                                                            $searchColumns[] = [
                                                                'attribute' => $searchAttribute,
                                                                // 'filter' => $filer,
                                                                'format' => 'raw',
                                                                'value' =>  function ($model) {
                                                                    $texto = $model['alerta'] == 'red'?'Critica':'Alta';
                                                                    return '<div style="background:'.$model['alerta'].'; color:'.$model['alerta'].'">'.$texto.'</div>';
                                                                },
                                                                'headerOptions' => ['style' => 'white-space: normal'],
                                                            ];
                                                        }else{
                                                            $searchColumns[] = [
                                                                'attribute' => $searchAttribute,
                                                                'filter' => $filer,
                                                                'value' => $searchAttribute,
                                                                'headerOptions' => ['style' => 'white-space: normal;'],
                                                            ];
                                                        }
                                                    }
                                                    
                                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                        return strlen($filterValue) > 0 ? stripos('/^' . mb_strtolower($item[$searchAttribute], 'UTF-8') . '/', $filterValue) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();

                                        $nombre_archivo = 'LISTADO DOCUMENTOS POR VENCERSE FECHA '.date('Y-m-d');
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

                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                            // 'pjax' => true,
                                            'panel' => [
                                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                                'footer' => true,
                                                'heading' => false,
                                            ],
                                            'toolbar' =>  [
                                                '{toggleData}',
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