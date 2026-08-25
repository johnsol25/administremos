<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Empresa */



if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear la empresa ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-Empresa ");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empresa', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar',  ['update', 'id' => $model->id_empresa], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>

                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // 'id_empresa',
                                'identificacion',
                                [
                                    'attribute'  => 'codigo',
                                    'value' => isset($model->codigo)?$model->codigo:'-',

                                ],
                                'nombre',
                                // 'descripcion:ntext',
                                // 'logo',
                                [
                                    'attribute'  => 'direccion',
                                    'value' => isset($model->direccion)?$model->direccion:'-',

                                ],
                                [
                                    'attribute'  => 'celular',
                                    'value' => isset($model->celular)?$model->celular:'-',
                                ],
                                [
                                    'attribute'  => 'telefono',
                                    'value' => isset($model->telefono)?$model->telefono:'-',

                                ], 
                                [
                                    'attribute'  => 'id_tipo_empresa',
                                    'value' => $array_tipo_empresas[$model->id_tipo_empresa],
                                ],
                                [
                                    'attribute'  => 'id_localidad',
                                    'value' => $lista_localidades[$model->id_localidad],
                                ],

                                [
                                    'attribute'  => 'nro_resolucion_habilitacion',
                                    'value' => isset($model->nro_resolucion_habilitacion)?$model->nro_resolucion_habilitacion:'-',
                                ], 
                                'fecha_habilitacion',
                                [
                                    'attribute'  => 'id_empleado_representante_legal',
                                    'value' => TRIM($model->empleadoRepresentanteLegal->nombre).' '.TRIM($model->empleadoRepresentanteLegal->apellido),
                                ],
                                [
                                    'attribute'  => 'id_misionalidad',
                                    'value' =>  Yii::$app->params['misionalidad'][$model->id_misionalidad],
                                ],
                                [
                                    'attribute'  => 'id_tamano_organizacion',
                                    'value' =>  Yii::$app->params['tamano_organizacion'][$model->id_tamano_organizacion],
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

