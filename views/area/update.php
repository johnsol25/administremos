<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Area */

$this->title = 'Update Area: ' . $model->id_area;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Área', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_area, 'url' => ['view', 'id' => $model->id_area]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="area-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_sucursal' => $array_sucursal,
    ]) ?>
</div>
