<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

$this->title = 'Update Modo Detección: ' . $model->id_modo_deteccion;
$this->params['breadcrumbs'][] = ['label' => 'Acción', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_modo_deteccion, 'url' => ['view', 'id' => $model->id_modo_deteccion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cargo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
        'permisos' => $permisos,
    ]) ?>

</div>
