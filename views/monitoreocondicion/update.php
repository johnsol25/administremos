<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\MonitoreoCondicion */

$this->title = 'Update MonitoreoCondicion: ' . $model->id_monitoreo_condicion;
$this->params['breadcrumbs'][] = ['label' => 'MonitoreoCondicion', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_monitoreo_condicion, 'url' => ['view', 'id' => $model->id_monitoreo_condicion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="MonitoreoCondicion-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'SistemasMedida' => $SistemasMedida,
    ]) ?>

</div>
