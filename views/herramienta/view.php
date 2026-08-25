<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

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

Yii::$app->params['cantinventario'] = $cantinventario;
Yii::$app->params['usuario_creador'] = $usuario_creador['usuario'];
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear herramienta', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_herramienta], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // 'id_herramienta',
                                [
                                    'attribute' => 'Subgrupo inventario',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return $model->parte->grupoInventario->attributes['nombre'];
                                    }
                                ],
                                'codigo',
                                'nombre',
                                [
                                    'attribute' => 'grupo inventario',
									'label' => 'Subgrupo Inventario',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return $model->parte->grupoInventario->attributes['nombre'];
                                    }
                                ],
                                [
                                    'attribute' => 'Cantidad Inventario',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return Yii::$app->params['cantinventario'];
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