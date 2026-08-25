<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TematicaBitacora */

$this->title = 'Update Tematica Bitacora: ' . $model->id_tematica_bitacora;
$this->params['breadcrumbs'][] = ['label' => 'Tematicas Bitacora', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tematica_bitacora, 'url' => ['view', 'id' => $model->id_tematica_bitacora]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tematica_bitacora-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_tematicas_bitacora' => $array_tematicas_bitacora,
		'array_subproceso' => $array_subproceso,
        'permisos' => $permisos,
    ]) ?>
</div>
