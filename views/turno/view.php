<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\widgets\SwitchInput;
/* @var $this yii\web\View */
/* @var $model app\models\Turno */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el turno ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-Turno ");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear turno', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar',  ['update', 'id' => $model->id_turno], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                // id_turno,
                                'codigo',  
                                'nombre',
                                [
                                    'attribute' => 'franja_horaria',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										return SwitchInput::widget([
											'name' => 'franja_horaria',
											'value' => $model->franja_horaria,
											'disabled' => true,
											'pluginOptions' => [
												'onText'=>'SI',
												'offText'=>'NO',
												'size' => 'mini',
												'onColor' => 'success',
												'offColor' => 'danger',
												'handleWidth'=>60,
											],
										]);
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
								'hora_inicio',
								'hora_fin',
                                [
                                    'label' => 'Tiempo descanso',
                                    'format' => 'raw',
                                    'value' => function ($model) {
										$tbody = '<tbody>';
										foreach($model->descansoTurnos AS $data){
											if($data->activate == 1){
												$hora = ((int)$data->hora_inicio<10)?'0'.(int)$data->hora_inicio:(int)$data->hora_inicio;
												$minutos = (($data->hora_inicio - $hora)*60) < 10?'0'.round(($data->hora_inicio - $hora)*60):round(($data->hora_inicio - $hora)*60);
												$hora_inicio = $hora.':'.$minutos;

												$hora = ((int)$data->hora_fin<10)?'0'.(int)$data->hora_fin:(int)$data->hora_fin;
												$minutos = (($data->hora_fin - $hora)*60) < 10?'0'.round(($data->hora_fin - $hora)*60):round(($data->hora_fin - $hora)*60);
												$hora_fin = $hora.':'.$minutos;

												$tbody.= '
													<tr>
														<td class = "text-left">'.$data->nombre.'</td>
														<td class = "text-center">'.$hora_inicio.'</td>
														<td class = "text-center">'.$hora_fin.'</td>
													</tr>
												';
											}
										}
										$tbody.= '</tbody>';

										return '<table width="100%" id="" class= "table-condensed table-hover" style="font-size: calc('.(Yii::$app->params["tamanio_letra_tabla"]+0.4).'em) !important;">
											<thead>
												<tr>
													<th width="70%">Nombre</th>
													<th width="15%" class = "text-center">Hora Inicio</th>
													<th width="15%" class = "text-center">Hora fin</th>
												</tr>
											</thead>
											'.$tbody.'
										</table>';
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