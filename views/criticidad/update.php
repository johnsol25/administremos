<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Criticidad */

$this->title = 'Update Criticidad: ' . $model->id_criticidad;
$this->params['breadcrumbs'][] = ['label' => 'Criticidads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_criticidad, 'url' => ['view', 'id' => $model->id_criticidad]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="criticidad-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
