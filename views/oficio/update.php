<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Oficio */

$this->title = 'Update Oficio: ' . $model->id_oficio;
$this->params['breadcrumbs'][] = ['label' => 'Oficio', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_oficio, 'url' => ['view', 'id' => $model->id_oficio]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="oficio-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
