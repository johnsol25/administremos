<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\Campo */
/* @var $dataProvider yii\data\ActiveDataProvider */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-Campo");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Grupo Tareas Inspección', ['create'], ['class' => 'btn btn-default']);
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
                                // 'id_campo',
                                [
                                    'attribute'  => 'codigo_campo',
									'label' => 'Código',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model['codigo_campo']) ?  ' - ': ucwords(strtolower(trim($model['codigo_campo'])));
                                    }
                                ],
                                [
                                    'attribute'  => 'tematica_nombre',
									'label' => 'nombre',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model['tematica_nombre']) ?  ' - ': ucwords(strtolower(trim($model['tematica_nombre'])));
                                    }
								],
                                [
                                    'attribute'  => 'pregunta',
									'label' => 'Etiqueta'
								],
                                [
                                    'attribute' => 'activate',
                                    'vAlign' => 'middle', 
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
                                        return trim(Yii::$app->params['estado_registro'][$model['activate']]);
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 6%;font-size:14px !important;'], 
                                    // 'headerOptions' => ['style' => 'width:5%;'],
                                    'template' => $botones_accion,
									'buttons' => [
										'view' => function ($url, $model, $key) {
											return
											Html::a('&nbsp<button style= "border:0; background:transparent"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>', 
											Url::toRoute([
												'view', 'id' => $model['id_campo'],
											]),
											[
												'data-toggle'=> 'tooltip',
												'data-placement'=> 'bottom',
												'data-html'=> 'true',
												'title' => '<label>Ver</label>',
												'style' => 'border:0; background:transparent',
											]);
										},
										'update' => function ($url, $model, $key) {
											return
											Html::a('&nbsp<button style= "border:0; background:transparent"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></button>', 
											Url::toRoute([
												'update', 'id' => $model['id_campo'],
											]),
											[
												'data-toggle'=> 'tooltip',
												'data-placement'=> 'bottom',
												'data-html'=> 'true',
												'title' => '<label>Editar</label>',
												'style' => 'border:0; background:transparent',
											]);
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
      '<input type="text" name="modulo" value="campo" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>
