<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model app\models\IndicadorDesempeno */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista verkmdesempeno");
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
Yii::$app->params['array_empleados'] = $array_empleados;
Yii::$app->params['array_var_control'] = $array_var_control;

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    table#detalle th, table#detalle td {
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
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['kmdesempeno'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            // if(isset($permisos[2])){
                            //     echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Kilometraje', ['crearkmdesempeno'], ['class' => 'btn btn-default']);
                            // }
                        ?>  
                        <?php
                            // if(isset($permisos[3])){
                            //     echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['editarkmdesempeno', 'id' => $model->id_indicador_desempeno], ['class' => 'btn btn-default']);
                            // }
                        ?>
                    </p>
                    <p>
                    <?= DetailView::widget([
                        'id' => 'detalle',
                        'model' => $model,
                        'attributes' => [
                            [
                                'attribute'  => 'empleado',
                                'value' => Yii::$app->params['array_empleados'][$model['id_empleado']],
                            ],                        
                            [
                                'attribute'  => 'variable de control',
                                'value' => Yii::$app->params['array_var_control'][$model['id_variable_control']],
                            ],
                            [
                                'attribute'  => 'fecha inicio programación',
                                'value' => $model['fecha_programacion'],
                            ],
                            [
                                'attribute'  => 'fecha fin programación',
                                'value' => $model['fecha_fin_programacion'],
                            ],
                            [
                                'attribute' => 'valor_var_programacion',
                                'value' => function ($model) {
                                    return round($model['valor_var_programacion']);
                                }
                            ],
                            [
                                'attribute'  => 'fecha inicio ejecución',
                                'value' => $model['fecha_ejecucion'],
                            ],
                            [
                                'attribute'  => 'fecha fin ejecución',
                                'value' => $model['fecha_fin_ejecucion'],
                            ],
                            [
                                'attribute' => 'valor_var_ejecucion',
                                'value' => function ($model) {
                                    // echo "<pre>";print_r($model);
                                    return round($model['valor_var_ejecucion']);
                                }
                            ],
                           
                            [
                                'attribute'  => 'estado',
                                'value' => Yii::$app->params['estado_registro'][$model['activate']],
                            ],
                            [
                                'attribute' => 'usuario_creador',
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

                <div class = "col-md-12"><br/></div>
            </div>
        </div>
    </div>
</div>
<?php
    //Modal para ver instrumentos
    Modal::begin([
        'header'=>'<h4><label>VER INSTRUMENTO</label></h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
        </div>
        <?php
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
</script>
