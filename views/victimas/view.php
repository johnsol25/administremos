<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-victimas");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
// echo"<pre>";print_r($array_documento);die;
?>
<style type="text/css">
    .close{
        position: relative;
        top: -35px;

    }
</style>
<div class="panel panel-default">
    <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    </div>
    <div class="panel-body">
		<?= DetailView::widget([
			'model' => $model,
			'attributes' => [
				// 'id_activo',
                [
                   'attribute'=>'Foto',
                   'value'=> Yii::$app->request->baseUrl.'/uploads/vehiculos/'.$model->foto,
                   'format' => ['image',['width'=>'100','height'=>'100']],
                ],
				'codigo',
				'codigo_alterno',
				'placa',
				'nombre',
				'Serie_VIN',
                'fecha_inicio_operacion',
                [
                    'attribute'  => 'id_tipo_activo',
                    'value' => $array_tipo_activo[$model->id_tipo_activo],
                ],
                [
                    'attribute'  => 'id_tipo_servicio',
                    'value' => $array_tipo_servicio[$model->id_tipo_servicio],
                ],
                [
                    'attribute'  => 'id_variable_control',
                    'value' => $array_variable_control[$model->id_variable_control],
                ],
                'valor_variable_kms',
                [
                    'attribute'  => 'id_criticidad',
                    'value' => $array_criticidad[$model->id_criticidad],
                ],
                [
                    'attribute'  => 'id_prioridad',
                    'value' => $array_prioridad[$model->id_prioridad],
                ],
                'modelo',
				'marca',
                [
                    'attribute'  => 'linea1',
                    'value' => empty($model->linea1)  ?  '-': $model->linea1,
                ],
                [
                    'attribute'  => 'linea2',
                    'value' => empty($model->linea2)  ?  '-': $model->linea2,
                ],
                [
                    'attribute'  => 'linea3',
                    'value' => empty($model->linea3)  ?  '-': $model->linea3,
                ],
                'potencia',
                'cilindrada',
				'capacidad',
				'color',
                [
                    'attribute'  => 'activate',
                    'value' => $model->activate === 1  ?  'Activo': 'Inactivo',
                ],
				'identificacion_propietario',
				'nombre_propietario',
                [
                    'attribute'  => 'identificacion_empresa_afilliacion',
                    'value' => empty($model->identificacion_empresa_afilliacion)  ?  '-': $model->identificacion_empresa_afilliacion,
                ],
                [
                    'attribute'  => 'nombre_empresa_afilliacion',
                    'value' => empty($model->nombre_empresa_afilliacion)  ?  '-': $model->nombre_empresa_afilliacion,
                ],
                [
                    'label'  => 'Fecha vencimiento tarjeta operación',
                    'value' => isset($array_documento[2][0]['fecha_vencimiento'])?$array_documento[2][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Fecha vencimiento revisión Técnomecanica',
                    'value' => isset($array_documento[3][0]['fecha_vencimiento'])?$array_documento[3][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Fecha vencimiento SOAT',
                    'value' => isset($array_documento[4][0]['fecha_vencimiento'])?$array_documento[4][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Fecha vencimiento Seguro Todo Riesgo',
                    'value' => isset($array_documento[5][0]['fecha_vencimiento'])?$array_documento[5][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Fecha vencimiento Seguro Contractual',
                    'value' => isset($array_documento[6][0]['fecha_vencimiento'])?$array_documento[6][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Fecha vencimiento Seguro Extracontractual',
                    'value' => isset($array_documento[7][0]['fecha_vencimiento'])?$array_documento[7][0]['fecha_vencimiento']:'-',
                ],
                [
                    'label'  => 'Empleado responsable',
                    'value' => isset($array_conductor[$model->id_empleado])?$array_conductor[$model->id_empleado]:'-'
                ],
			],
		]) ?>
    </div>
</div>
