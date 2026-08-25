<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\LugarOperacion */

$this->title = 'Update LugarOperacion: ' . $model->id_lugar_operacion;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_lugar_operacion, 'url' => ['view', 'id' => $model->id_lugar_operacion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="subproceso-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
