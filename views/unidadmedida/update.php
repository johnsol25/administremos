<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\UnidadMedida */

$this->title = 'Update Unidad Medida: ' . $model->id_sistema_medida;
$this->params['breadcrumbs'][] = ['label' => 'Unidad Medidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_sistema_medida, 'url' => ['view', 'id' => $model->id_sistema_medida]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="unidad-medida-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'array_grupomedida' => $array_grupomedida,
        'permisos' => $permisos,
    ]) ?>

</div>
