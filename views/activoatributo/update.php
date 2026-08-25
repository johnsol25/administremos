<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ActivoAtributo */

$this->title = 'Update Activo Atributo: ' . $model->id_activo_atributo;
$this->params['breadcrumbs'][] = ['label' => 'Activo Atributos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_activo_atributo, 'url' => ['view', 'id' => $model->id_activo_atributo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="activo-atributo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'opciones' => $opciones,
        'permisos' => $permisos,
    ]) ?>

</div>
