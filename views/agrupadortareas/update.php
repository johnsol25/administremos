<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\AgrupadorTareas */

$this->title = 'Update Agrupador Tareas: ' . $model->id_agrupador_tareas;
$this->params['breadcrumbs'][] = ['label' => 'Agrupador Tareas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_agrupador_tareas, 'url' => ['view', 'id' => $model->id_agrupador_tareas]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="agrupadortareas-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
