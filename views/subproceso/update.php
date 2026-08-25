<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Subproceso */

$this->title = 'Update Subproceso: ' . $model->id_subproceso;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_subproceso, 'url' => ['view', 'id' => $model->id_subproceso]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="subproceso-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_proceso' => $array_proceso,
		'array_proceso_asociados'=> $array_proceso_asociados,
		'array_clasificaciones_asociadas'=> $array_clasificaciones_asociadas,
    ]) ?>

</div>
