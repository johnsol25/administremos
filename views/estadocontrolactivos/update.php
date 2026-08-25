<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\EstadoControlActivos */

$this->title = 'Update Estado control activos: ' . $model->id_estado_control_activos;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_estado_control_activos, 'url' => ['view', 'id' => $model->id_estado_control_activos]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="Estado control activos-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
