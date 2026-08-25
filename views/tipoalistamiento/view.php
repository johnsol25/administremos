<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\TipoAlistamiento */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el TipoAlistamiento ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-TipoAlistamiento");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Tipo Inspección', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_tipo_alistamiento], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                'id_tipo_alistamiento',
                                'codigo',
								'nombre',
                                [
                                    'attribute' => 'encabezado_formato',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return $model->encabezado_formato;
                                    }
                                ],
                                [
                                    'attribute' => 'estandar',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return $model->estandar;
                                    }
                                ],
                                [
                                    'label'  => 'imagenes',
									'format' => 'raw',
                                    'value' => function ($model) {
										$cols = 12;
										if($model->imagen1 && $model->imagen2){
											$cols = 6;
										}

										$cad = '';
										$cad.= "<div class='row'>";
										if($model->imagen1){
											$cad.= "<div class='text-center col-md-$cols'>";
											$cad.= '<img src="'.Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen1.'" width="300" height="100" alt="'.$model->imagen1.'" style = "height: 300px !important">';
											$cad.= '<h6><b>'.$model->getAttributeLabel('imagen1').'</b></h6>';
											$cad.= "</div>";
										}
										if($model->imagen2){
											$cad.= "<div class='text-center col-md-$cols'>";
											$cad.= '<img src="'.Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen2.'" width="300" height="100" alt="'.$model->imagen2.'" style = "height: 300px !important">';
											$cad.= '<h6><b>'.$model->getAttributeLabel('imagen2').'</b></h6>';
											$cad.= "</div>";
										}
										$cad.= "</div>";
										return $cad;
                                    }
                                ],
								'clase',
                                [
                                    'attribute' => 'items_marcados',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										$array = ['0' => 'NO', '1' => 'SI'];
                                        return $array [$model->items_marcados];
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
                                [
                                    'label' => 'Campos y opciones',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										$string = null;;
										foreach($model->tipoAlistamientoCampos AS $campo){
											if($campo->activate == 1){		
												$string.='<b>'.$campo->campo->codigo.' - '.$campo->campo->label.'</b><br/>';
												foreach($campo->campo->campoOpcions AS $opcion){
													// echo"<pre>";print_r($opcion->opcion->nombre);die;
													$string.='<li style="margin-left: 20px;">'.$opcion->opcion->codigo.' - '.$opcion->opcion->nombre.'</li>';
												}
												$string.='<hr>';

											}
										}
                                        return $string;
                                    }
                                ],
                            ],
                        ]) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
