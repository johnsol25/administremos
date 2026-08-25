<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\IntervaloPeso */

$this->title = 'Update Intervalo Peso: ' . $model->id_intervalo_peso;
$this->params['breadcrumbs'][] = ['label' => 'Intervalo Pesos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_intervalo_peso, 'url' => ['view', 'id' => $model->id_intervalo_peso]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="intervalo-peso-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
