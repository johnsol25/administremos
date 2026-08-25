<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\GrupoMedida */

$this->title = 'Update Grupo Medida: ' . $model->id_sistema_medida;
$this->params['breadcrumbs'][] = ['label' => 'Grupo Medidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_sistema_medida, 'url' => ['view', 'id' => $model->id_sistema_medida]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="grupo-medida-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'array_grupomedida' => $array_grupomedida,
        'permisos' => $permisos,
    ]) ?>

</div>
