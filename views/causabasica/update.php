<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Prioridad */

$this->title = 'Update Causa Basica: ' . $model->id_causa_basica;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_causa_basica, 'url' => ['view', 'id' => $model->id_causa_basica]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="prioridad-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
        'permisos' => $permisos,
    ]) ?>

</div>
