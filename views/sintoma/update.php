<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Sintoma */

$this->title = 'Update Sintoma: ' . $model->id_sintoma;
$this->params['breadcrumbs'][] = ['label' => 'Sintoma', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_sintoma, 'url' => ['view', 'id' => $model->id_sintoma]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sintoma-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
        'permisos' => $permisos,
    ]) ?>

</div>
