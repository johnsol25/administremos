<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ParteAtributo */

$this->title = 'Update Parte Atributo: ' . $model->id_parte_atributo;
$this->params['breadcrumbs'][] = ['label' => 'Parte Atributos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_parte_atributo, 'url' => ['view', 'id' => $model->id_parte_atributo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="parte-atributo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'opciones' => $opciones,
        'permisos' => $permisos,
    ]) ?>

</div>
