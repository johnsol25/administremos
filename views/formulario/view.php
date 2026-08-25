<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Contrato */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el contrato ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-Contrato ");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear formulario', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar',  ['update', 'id' => $model->id_formulario], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // id_formulario,
                                'codigo',  
                                'nombre',
                                [
                                    'attribute'  => 'elemento_padre_id',
                                    'value' => $model->elementoPadre->nombre,
                                ],
                                [
                                    'label' => 'Tabla columnas',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										// echo "<pre>";print_r($model->campoFormularios);
										$array_campos = [];
										foreach($model->campoFormularios AS $data){
											if($data->activate == 1){
												$tipo_campo = Yii::$app->params['tipo_campo_formulario'][$data->tipo_campo];
												$campo = '';
												if($data->id_formulario_atributo){
													$tipo_campo = $data->formularioAtributo->tipo;
													$campo = $data->formularioAtributo->nombre;
												}

												$array_campos[$data->orden] = [
													'nombre' => $data->nombre,
													'tipo_campo' => $tipo_campo,
													'campo' => $campo,
												];
											}
										}

										ksort($array_campos);
										$tbody = '<tbody>';
										foreach($array_campos AS $data){
											$tbody.= '
												<tr>
													<td class = "text-left">'.$data['nombre'].'</td>
													<td class = "text-center">'.$data['tipo_campo'].'</td>
													<td class = "text-center">'.$data['campo'].'</td>
												</tr>
											';
										}
										
										$tbody.= '</tbody>';

										return '<table width="100%" id="" class= "table-condensed table-hover" style="font-size: calc('.(Yii::$app->params["tamanio_letra_tabla"]+0.4).'em) !important;">
											<thead>
												<tr>
													<th width="50%">Nombre</th>
													<th width="20%" class = "text-center">Tipo Campo</th>
													<th width="30%" class = "text-center">Atributo</th>
												</tr>
											</thead>
											'.$tbody.'
										</table>';
                                    }
                                ],
                                [
                                    'attribute'  => 'activate',
                                    'value' => Yii::$app->params['estado_registro'][$model->activate],
                                ],
								'fecha_creacion',
                                [
                                    'attribute' => 'usuario_id',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return Yii::$app->params['usuario_creador'];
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