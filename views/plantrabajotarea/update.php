<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\PlanTrabajoTarea */

$this->title = 'Update PlanTrabajoTarea: ' . $model->id_plan_trabajo_tarea;
$this->params['breadcrumbs'][] = ['label' => 'PlanTrabajoTarea', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_plan_trabajo_tarea, 'url' => ['view', 'id' => $model->id_plan_trabajo_tarea]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="plantrabajotarea-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
