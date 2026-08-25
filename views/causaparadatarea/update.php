<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CausaParadaTarea */

$this->title = 'Update Causa Parada Tarea: ' . $model->id_causa_parada_tarea;
$this->params['breadcrumbs'][] = ['label' => 'Causa Parada Tarea', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_causa_parada_tarea, 'url' => ['view', 'id' => $model->id_causa_parada_tarea]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="causaparadatarea-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
