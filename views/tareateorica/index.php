<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\TareaTeoricaSearch */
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


Yii::$app->params['politica_manto'] = $array_politica_manto;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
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
                <div class="panel-body" style="overflow-x:auto;min-height: 500px !important;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
                        <?=Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Ver/Crear/Editar Tarea', ['create'], ['class' => 'btn btn-default']);?>
                    </p>

                    <div class="text-right col-md-12">
                        <table align="right" class="text-right"><tr><td>
                            <button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                        </td></tr></table>
                    </div>

                    <div class="col-md-12">
						<?= GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'options' => ['id'=> 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
							'columns' => [
								[
									'label'=>'id tarea',
                                    'hAlign' => 'center',
									'attribute' => 'id_tarea_teorica',
									'contentOptions'=>[ 'style'=>'width: 7%;'],
								],
								// 'codigo',
								[
									'label'=>'Taxonomía',
									'attribute' => 'nodo_padre',
                                    'hAlign' => 'center',									
									'contentOptions'=>[ 'style'=>'width: 25%;'],
								],
                                [
									'label'=>'tarea',
                                    'attribute'=>'complemento',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'left',
                                    'headerOptions' => ['style' => 'white-space: normal;'],
								],
								[
									'label'=>'politica mantenimiento parte',
                                    'attribute'=>'id_politica_mantenimiento',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'color:#337ab7; width:15%'],
                                    'contentOptions'=>[ 'style'=>'width: 15%;'], 
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['politica_manto'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['politica_manto'][$model['id_politica_mantenimiento']];
                                    }
                                ],
								// 'id_parte',
								// 'ejecuciones',
								// 'usuario_id',
								//'fecha_creacion',
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal;'],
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
								//'id_accion',
								//'id_ejecucion',
								//'id_tipo_tarea',
								//'actividad',
								//'id_clasificacion',
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'header' => '<span style="color:#fff">_______</span>',
                                    'headerOptions' => ['style' => 'color:#337ab7; width:7%'],
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'update' => function ($url, $model) {
											// if($model->id_clasificacion > 0 && count($model->tareaTeoricaCargos)>0)
											if($model['id_clasificacion'] > 0 && $model['nro_cargos']>0)
												$color = 'text-primary';
											else
												$color = 'text-danger';
											
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model['id_tarea_teorica'];
                                            return Html::a('<span class="'.$color.' glyphicon glyphicon-tasks"></span>', $url, ['data-toggle'=>'tooltip', 'data-placement'=>'left', 'data-html' => 'true', 'title' => '<label>CARACTERIZAR TAREA. <small><br/>Rojo: Sin caracterizar. <br/>Azul: Caracterizada.</label></label>',
                                            ]);
                                        },
                                        'view' => function ($url, $model, $key) {
                                            return 
                                            Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
                                                [
                                                'value'=> Url::to(['tareateorica/vercaracterizacion', 'id_tarea' => $model['id_tarea_teorica']]),
                                                'id' => $key,
                                                'class'=>'text-black',
                                                'onclick' => "f($key)",
                                                'data-toggle'=>'tooltip',
                                                'data-placement'=>'left',
                                                'data-html'=>'true',
                                                'title' => '<label>Ver caracterización</label>', 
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
<script type="text/javascript">
    function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="tareas" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }
</script>
