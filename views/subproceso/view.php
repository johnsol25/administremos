<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Subproceso */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

Yii::$app->params['usuario_creador'] = $usuario_creador['usuario'];

$array = [];
foreach(Yii::$app->params['clasificacion_subproceso'] AS $key => $value){
	$array[$value] = $key;
}
Yii::$app->params['clasificacion_subproceso'] = $array;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table {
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
                <div class="panel-body">
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear subproceso', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_subproceso], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>

					<div class="clearfix"><br/></div>
					<?php
						$class_alert = 'alert-success';
						if(json_decode($resp_actualizacion_api_firebase)->success == 0){
							$class_alert = 'alert-danger';
						}

						if(json_decode($resp_actualizacion_api_firebase)->success == 2){
							$class_alert = 'alert-warning';
						}
					?>
					<?php if($resp_actualizacion_api_firebase){?>
					<div class="alert <?=$class_alert?>" role="alert"><label>
						<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
						<?=json_decode($resp_actualizacion_api_firebase)->msg?></label>
					</div>
					<?php }?>

                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // 'id_subproceso',
                                'codigo',
                                'nombre',
                                [
                                    'attribute'  => 'ponderacion',
                                    'value' => $model->ponderacion?$model->ponderacion.'%':'',
                                ],
                                [
                                    'attribute'  => 'id_area',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										$string = '';
										foreach($model->subprocesoAreas AS $data){
											if($data->activate == 1){
												$string.= '<li>'.$data->area->nombre.'</li>';
											}
										}
										return $string;
                                    }
                                ],
                                [
                                    'attribute'  => 'clasificacion',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										$string = '';
										foreach($model->subprocesoClasificacions AS $data){
											if($data->activate == 1){
												$string.= '<li>'.Yii::$app->params['clasificacion_subproceso'][$data->clasificacion].'</li>';
											}
										}
										return $string;
                                    }
                                ],
                                [
                                    'attribute'  => 'activate',
                                    'value' => Yii::$app->params['estado_registro'][$model->activate],
                                ],
                                [
                                    'attribute' => 'usuario_id',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return Yii::$app->params['usuario_creador'];
                                    }
                                ],
                                'fecha_creacion',
                            ],
                        ]) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>