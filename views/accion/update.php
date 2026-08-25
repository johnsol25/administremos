<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Accion */

$this->title = 'Update Acción: ' . $model->id_accion;
$this->params['breadcrumbs'][] = ['label' => 'Acción', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_accion, 'url' => ['view', 'id' => $model->id_accion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cargo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
        'permisos' => $permisos,
    ]) ?>

</div>
