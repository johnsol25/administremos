<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\VariableControl */

$this->title = 'Update Variable Control: ' . $model->id_variable_control;
$this->params['breadcrumbs'][] = ['label' => 'Variable Controls', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_variable_control, 'url' => ['view', 'id' => $model->id_variable_control]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="variable-control-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_sistema_medida' => $array_sistema_medida,
        'permisos' => $permisos,
    ]) ?>

</div>
