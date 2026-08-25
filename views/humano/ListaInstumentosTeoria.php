<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\InstrumentoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaInstrumentosTeoria-humano");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Instrumento', ['crearinstrumentosteoria'], ['class' => 'btn btn-default']);
                            }
                        ?>
                        <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['instrumentoteoria'], ['class' => 'btn btn-default']) ?>
                    </p>

                    <div class="text-right col-md-12">
                             <?= Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()', 'data' => 'clasificacion']) ?>
        
                    </div>

                    <div class="col-md-12">

                         
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,

                            'columns' => [
                                'id_campo',
                                'tematica_nombre',
                                'pregunta',
                                 
                                [
                                    'attribute'=>'tipo_instrumento',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar tipo instrumento...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['tipo_instrumento'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['tipo_instrumento'][$model['tipo_instrumento']];

                                    }
                                ],

                                [
                                    'attribute'=>'tipo_campo',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar tipo campo...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['tipo_campo'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['tipo_campo'][$model['tipo_campo']];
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
                                        return Yii::$app->params['estado_registro'][$model['activate']];
                                    }
                                ],
                                [
                                'class' => 'yii\grid\ActionColumn',
                                // 'header' => 'Acción',
                                'headerOptions' => ['style' => 'color:#337ab7'],
                                'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                                'template' => $botones_accion,
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return 
                                        Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
                                            ['verinstrumentosteoria'], 
                                            [
                                                'title' => 'Vista instrumentos teóricos',
                                                'data-method' => 'POST',
                                                'data-params' => ['id' => $model['id_campo']],
                                                'data-pjax' => '0',
                                            ],
                                            // ['target'=>'_blank'],
                                            ['class' => 'btn btn-default']);
                                    },
                                    'update' => function ($url, $model, $key) {
                                        return 
                                        Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', 
                                            ['editarinstrumentosteoria'], 
                                            [
                                                'title' => 'Edición instrumentos teóricos',
                                                'data-method' => 'POST',
                                                'data-params' => ['id' => $model['id_campo']],
                                                'data-pjax' => '0',
                                            ],
                                            // ['target'=>'_blank'],
                                            ['class' => 'btn btn-default']);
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
<script type="text/javascript">
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="instrumentosteoria" />' +
      '<input type="text" name="datos" value="'+ '<?=base64_encode(json_encode($datos, JSON_FORCE_OBJECT))?>' +'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>

