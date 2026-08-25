<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Modelo */

$this->title = 'Update Modelo: ' . $model->id_modelo;
$this->params['breadcrumbs'][] = ['label' => 'Modelos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_modelo, 'url' => ['view', 'id' => $model->id_modelo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="modelo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
