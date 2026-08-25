<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Prioridad */

$this->title = 'Update Zona Maquina: ' . $model->id_zona_maquina;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_zona_maquina, 'url' => ['view', 'id' => $model->id_zona_maquina]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="prioridad-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
