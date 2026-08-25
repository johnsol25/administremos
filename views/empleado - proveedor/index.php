<?php

use yii\helpers\Html;
// use yii\grid\GridView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\EmpleadoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-empleado-comportamiento");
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

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
</style>
<!-- <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script> -->
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                    <p>
                        <?php 
                        	if(isset($permisos[2])){
                        		echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empleado', ['create'], ['class' => 'btn btn-default']);
                        	}
                        ?>
                    </p>

                    <div class="text-right col-md-12"><button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                    </div>
                    <div class="col-md-12">
    					<?= GridView::widget([
    						'dataProvider' => $dataProvider,
    						'filterModel' => $searchModel,
    						'columns' => [
    							// ['class' => 'yii\grid\SerialColumn'],
    							// 'id_empleado',
    							'codigo',
    							'nro_identificacion',
    							// 'tipo_identificacion',
    							// 'foto',
    							'nombre',
    							'apellido',
    							//'telefono',
    							//'direccion',
    							//'fecha_nacimiento',
    							//'correo_electronico',
    							//'acciones_seguridad_vial:ntext',
    							//'fecha_ingreso',
    							//'fecha_retiro',
    							//'usuario_id',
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
                                    'filter'=> Yii::$app->params['estado_registro'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_registro'][$model->activate];
                                    }
                                ],
    							//'id_genero',
    							//'id_categoria_licencia',
    							//'id_grupo_trabajo',
    							//'id_tipo_contrato',
    							[
    								'class' => 'yii\grid\ActionColumn',
    								'template' => $botones_accion,
    							],
    						],
    					]); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>

<script type="text/javascript">
    
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="empleados" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}

</script>

