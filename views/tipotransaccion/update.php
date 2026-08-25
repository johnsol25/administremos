<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoTransaccion */

$this->title = 'Update Tipo Transacción: ' . $model->id_tipo_transaccion;
$this->params['breadcrumbs'][] = ['label' => 'Acción', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_transaccion, 'url' => ['view', 'id' => $model->id_tipo_transaccion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipo-transaccion-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'lista_tipo_transaccion' => $lista_tipo_transaccion,
    ]) ?>

</div>
