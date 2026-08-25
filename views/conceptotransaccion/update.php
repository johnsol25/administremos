<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ConceptoTransaccion */

$this->title = 'Update Concepto Transacción: ' . $model->id_concepto_transaccion;
$this->params['breadcrumbs'][] = ['label' => 'Concepto Transacción', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_concepto_transaccion, 'url' => ['view', 'id' => $model->id_concepto_transaccion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="conceptotransaccion-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_tipo_transaccion' => $array_tipo_transaccion,
		'array_asociaciones' => $array_asociaciones,
    ]) ?>

</div>
