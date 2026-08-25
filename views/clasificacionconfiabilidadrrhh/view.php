<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;


/* @var $this yii\web\View */
/* @var $model app\models\ClasificacionConfiabilidadRrhh */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-clasificacion Confiabilidad ");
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
Yii::$app->params['resultado'] = $array_clas_resultado;
Yii::$app->params['etapa'] = $array_clas_etapa;
Yii::$app->params['medidas'] = $array_unidad_medida;
Yii::$app->params['array_asociacioncargo'] = $array_asociacioncargo;
Yii::$app->params['array_asociacioncargolider'] = $array_asociacioncargolider;
Yii::$app->params['areas'] = $array_area;

$array_tematica=Yii::$app->params['tematica_desempeno'];
foreach ($array_tematica as $key => $value) {
    $tematica[$value['id_tematica_desempeno']] = $value['nombre'];
}

// echo "<pre>";print_r($tematica);die;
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear CALIFICACIÓN', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar',  ['update', 'id' => $model->id_clas_conf_rrhh], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>

                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // 'id_clas_etap_comp',
                                'codigo',
                                'descripcion',
                                [
                                    'attribute' => 'clas_resu_espe_id',
                                    'format' => 'raw',
                                    'filter'=> Yii::$app->params['resultado'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['resultado'];
                                        return $array[$model->clas_resu_espe_id];
                                    }
                                ],
                                [
                                    'attribute' => 'clas_etap_comp_id',
                                    'format' => 'raw',
                                    'filter'=> Yii::$app->params['etapa'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['etapa'];
                                        return $array[$model->clas_etap_comp_id];
                                    }
                                ],

                                [
                                    'label' => 'Lider de Servicio',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        $cadena = '';
                                        foreach(Yii::$app->params['array_asociacioncargolider'] AS $data){
                                            $cadena.= '<li>'.$data->cargo->nombre.'</li>';
                                        }
                                        return $cadena;
                                    }
                                ],

                                [
                                    'label' => 'Cargos que aplica',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        $cadena = '';
                                        foreach(Yii::$app->params['array_asociacioncargo'] AS $data){
                                            $cadena.= '<li>'.$data->cargo->nombre.'</li>';
                                        }
                                        return $cadena;
                                    }
                                ],
                                [
                                    'attribute' => 'id_area',
                                    'format' => 'raw',
                                    'filter'=> Yii::$app->params['areas'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['areas'];
                                        return $array[$model->id_area];
                                    }
                                ],
                                
                               
                                [
                                    'attribute'  => 'tematica',
                                    'value' => $tematica[$model->tematica],
                                ],
                                [
                                    'attribute' => 'sistema_medida_id',
                                    'format' => 'raw',
                                    'filter'=> Yii::$app->params['medidas'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['medidas'];
                                        return $array[$model->sistema_medida_id];
                                    }
                                ],
                                [
                                    'attribute' => 'sistema_medida_id',
                                    'format' => 'raw',
                                    'filter'=> Yii::$app->params['medidas'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['medidas'];
                                        return $array[$model->sistema_medida_id];
                                    }
                                ],
                                [
                                    'attribute'  => 'id_categoria',
                                    'value' =>  isset(Yii::$app->params['categoria_novedad'][$model->id_categoria])?Yii::$app->params['categoria_novedad'][$model->id_categoria]:'',
                                ],
                                'calificacion',
                                'puntos_perdidos',
                                'explicacion_calificacion',
                                'fuente_informacion',
                                'responsable_id',
                                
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