<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Anio */

$this->title = 'Update Año: ' . $model->id_anio;
$this->params['breadcrumbs'][] = ['label' => 'Año', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_anio, 'url' => ['view', 'id' => $model->id_anio]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="anio-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
