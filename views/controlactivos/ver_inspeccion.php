<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\TipoDocumentoSig */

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
?>

<meta Http-Equiv="Cache-Control" Content="no-cache">
<meta Http-Equiv="Pragma" Content="no-cache">
<meta Http-Equiv="Expires" Content="0">
<meta Http-Equiv="Pragma-directive: no-cache">
<meta Http-Equiv="Cache-directive: no-cache">
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
	
    table th {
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
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['inspecciones'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Inspección', ['createinspeccion'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['updateinspeccion', 'id' => $model->id_inspeccion_activo], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                        <?= DetailView::widget([
                            'model' => $model,
                            'attributes' => [
                                'id_inspeccion_activo',
                                // 'codigo',
                                // 'nombre',
                                [
                                    'attribute'  => 'fecha_inspeccion',
                                ],								
	                            [
                                    'attribute'  => 'nro_inspeccion',
									'value' => $model->nro_inspeccion?number_format($model->nro_inspeccion):'',
                                ],
                                [
                                    'attribute'  => 'id_activo_padre',
									'value' => $model->activoPadre->codigo.' - '.$model->activoPadre->placa.' - '.$model->activoPadre->nombre,
                                ],
	                            [
                                    'attribute'  => 'id_variable_control',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->variableControl->nombre;
                                    }
                                ],
	                            [
                                    'attribute'  => 'valor_variable_control_actual',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_variable_control_actual,2,'.',',');
                                    }
                                ],
                                [
                                    'attribute'  => 'id_activo',
									'value' => $model->activo->codigo.' - '.$model->activo->nombre,
                                ],
	                            [
                                    'attribute'  => 'valor_externo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_externo,2,'.',',');
                                    }
                                ],
	                            [
                                    'attribute'  => 'valor_central',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_central,2,'.',',');
                                    }
                                ],
	                            [
                                    'attribute'  => 'valor_interno',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_interno,2,'.',',');
                                    }
                                ],
	                            [
                                    'attribute'  => 'valor_encontrado',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_encontrado,2,'.',',');
                                    }
                                ],
								
								
								
								
								
								
								
								
	                            [
                                    'label'  => 'Lista empleados asociados',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										$tabla = '
											<table class="table table-striped table-condensed table-bordered">
												<thead>
													<tr>
														<th>#</th>
														<th>Empleado</th>
													</tr>
												</thead></tbody>
										
										';
										$e=1;
										foreach($model->inspeccionActivoEmpleados AS $data_empleado){
											$tabla.='<tr>';
											$tabla.='<td>'.$e++.'</td>';
											$tabla.='<td>'.TRIM($data_empleado->empleado->nombre).' '.TRIM($data_empleado->empleado->apellido).'</td>';
											$tabla.='</tr>';
										}
										$tabla.= '</tbody></table>';
										return $tabla;
                                    }
                                ],
	                            [
                                    'label'  => 'Lista novedades asociadas',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										$tabla = '
											<table class="table table-striped table-condensed table-bordered">
												<thead>
													<tr>
														<th>Fecha reporte</th>
														<th>Activo</th>
														<th>Valor variable</th>
														<th>Modo detección</th>
														<th>Lugar operación</th>
														<th>Novedad</th>
														<th>Observaciones</th>
													</tr>
												</thead></tbody>
										
										';
										foreach($model->alistamientos AS $data_novedad){
											$tabla.='<tr>';
											$tabla.='<td>'.$data_novedad->attributes['fecha_reporte'].'</td>';
											$tabla.='<td>'.$data_novedad->activo->codigo.' - '.$data_novedad->activo->placa.''.$data_novedad->activo->nombre.'</td>';
											$tabla.='<td>'.$data_novedad->attributes['valor_variable'].'</td>';
											$tabla.='<td>'.$data_novedad->modoDeteccion->nombre.'</td>';
											$tabla.='<td>'.$data_novedad->lugarOperacion->nombre.'</td>';
											$tabla.='<td>'.$data_novedad->attributes['novedad'].'</td>';
											$tabla.='<td>'.$data_novedad->attributes['instruccion_recibida'].'</td>';
											$tabla.='</tr>';
										}
										$tabla.= '</tbody></table>';
										return $tabla;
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
<script type="text/javascript">

</script>