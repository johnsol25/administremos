<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\widgets\DatePicker;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ContratoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-contrato");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{view} ';
if(isset($permisos[3]))
    $botones_accion.='{update} ';

if(isset($permisos[4]))
    $botones_accion.='{delete}';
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Contrato', ['create'], ['class' => 'btn btn-default']);
                            }
							echo '&nbsp;';
							echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Ver Contratantes', ['contratante/index'], ['class' => 'btn btn-default']);
                        ?>
                    </p>

                    <div class="text-right col-md-12"><button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [

                                // //'id_contrato',
                                // 'codigo',
                                // 'nro_contrato',
                                // // 'id_contratante',
                                // 'fecha_inicio_vigencia',
                                // 'fecha_fin_vigencia',
                                // //'usuario_id',
                                // //'fecha_creacion',
                                // 'activate',
                                // 'objeto:ntext',
                                [
                                    'attribute'  => 'codigo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->codigo) ?  ' - ': ucwords(strtolower(trim($model->codigo)));
                                    }
                                ],
                                [
                                    'attribute'  => 'nro_contrato',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->nro_contrato) ?  ' - ': ucwords(strtolower(trim($model->nro_contrato)));
                                    }
                                ],
                                [
                                    'attribute' => 'fecha_inicio_vigencia',
                                    'label' => "Fecha Inicio vigencia",
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'filterType'=>GridView::FILTER_DATE,
                                    'filterWidgetOptions' => [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'language' => 'es',
                                        'pluginOptions'=>[
                                            'format' => 'yyyy-mm-dd',
                                            'autoWidget' => true,
                                            'autoclose' => true,
                                        ],
                                    ],
                                ],

                                [
                                    'attribute' => 'fecha_fin_vigencia',
                                    'label' => "Fecha Fin de vigencia",
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'filterType'=>GridView::FILTER_DATE,
                                    'filterWidgetOptions' => [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'language' => 'es',
                                        'pluginOptions'=>[
                                            'format' => 'yyyy-mm-dd',
                                            'autoWidget' => true,
                                            'autoclose' => true,
                                        ],
                                    ],
                                ],
                                [
                                    'attribute' => 'objeto',
                                    'hAlign' => 'center',
                                    'vAlign'=>'middle',
                                    'headerOptions' => ['style' => 'width:500%; white-space: normal; color: #337ab7; '],
                                    'value' => function ($model) {
                                        return $model['objeto'];
                                    },
                                ],
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_registro'],
                                    'value' => function ($model) {
                                        return trim(Yii::$app->params['estado_registro'][$model->activate]);
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    // 'headerOptions' => ['style' => 'width:5%;'],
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
?>
<script type="text/javascript">   
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="contrato" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>
