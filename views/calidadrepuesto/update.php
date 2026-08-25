<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CalidadRepuesto */

$this->title = 'Update Calidad Repuesto: ' . $model->id_calidad_repuesto;
$this->params['breadcrumbs'][] = ['label' => 'Calidad Repuestos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_calidad_repuesto, 'url' => ['view', 'id' => $model->id_calidad_repuesto]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="calidad-repuesto-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'lista_calidad_repuesto' => $lista_calidad_repuesto,
    ]) ?>

</div>
