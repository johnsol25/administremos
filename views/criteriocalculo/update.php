<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CriterioCalculo */

$this->title = 'Update Criterio Cálculo: ' . $model->id_criterio_calculo;
$this->params['breadcrumbs'][] = ['label' => 'Criterio Cálculo', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_criterio_calculo, 'url' => ['view', 'id' => $model->id_criterio_calculo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="criteriocalculo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_acciones' => $array_acciones,
        'permisos' => $permisos,
    ]) ?>

</div>
