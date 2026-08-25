<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\GrupoImpositivo */

$this->title = 'Update GrupoImpositivo: ' . $model->id_grupo_impositivo;
$this->params['breadcrumbs'][] = ['label' => 'GrupoImpositivo', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_grupo_impositivo, 'url' => ['view', 'id' => $model->id_grupo_impositivo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="grupoimpositivo-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
