<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SubprocesoSearch */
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
if(isset($permisos[3]))
    $botones_accion.='{update} ';

if(isset($permisos[4]))
    $botones_accion.='{delete}';

$array = [];
foreach(Yii::$app->params['clasificacion_subproceso'] AS $key => $value){
	$array[$value] = $key;
}
Yii::$app->params['clasificacion_subproceso'] = $array;
Yii::$app->params['proceso'] = $array_proceso;
Yii::$app->params['array_proceso_asociados'] = $array_proceso_asociados;
Yii::$app->params['array_clasificaciones_asociadas'] = $array_clasificaciones_asociadas;

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table tbody tr table tbody th, table tbody td, table thead a{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Subproceso', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <div class="text-right col-md-12"><button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [
                                // 'id_subproceso',
                                [
                                    'attribute'  => 'codigo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->codigo) ?  ' - ': ucwords(strtolower(trim($model->codigo)));
                                    }
                                ],
                                'nombre',
                                // 'usuario_id',
                                // 'fecha_creacion',
                                [
                                    'attribute'=>'id_area',
                                    // 'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => [
										'style' => '
											width:10%; 
											white-space: normal; 
											text-transform: '.Yii::$app->params['tipo_letra'].' !important;
											font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important;
										',
									],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar proceso...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['proceso'],
									'format' => 'raw',
                                    'value' => function ($model) {
										$string = '';
										if(Yii::$app->params['array_proceso_asociados'][$model->id_subproceso]){
											foreach(Yii::$app->params['array_proceso_asociados'][$model->id_subproceso] AS $data){
												$string.= '<li>'.Yii::$app->params['proceso'][$data].'</li>';
											}
										}
										return $string;
                                    }
                                ],
                                [
                                    'attribute'=>'clasificacion',
                                    // 'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => [
										'style' => '
											width:10%; 
											white-space: normal; 
											text-transform: '.Yii::$app->params['tipo_letra'].' !important;
											font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important;
										',
									],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar clasificacion...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['clasificacion_subproceso'],
									'format' => 'raw',
                                    'value' => function ($model) {
										$string = '';
										if(Yii::$app->params['array_clasificaciones_asociadas'][$model->id_subproceso]){
											foreach(Yii::$app->params['array_clasificaciones_asociadas'][$model->id_subproceso] AS $data){
												$string.= '<li>'.Yii::$app->params['clasificacion_subproceso'][$data].'</li>';
											}
										}
										return $string;	
                                    }
                                ],
                                [
                                    'attribute'  => 'ponderacion',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->ponderacion;
                                    }
                                ],
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_registro'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_registro'][$model->activate];
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:12px !important;'], 
                                    'template' => $botones_accion,
                                ],
                            ],
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">   
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="Subproceso" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>
