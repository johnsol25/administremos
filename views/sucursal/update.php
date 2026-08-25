<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Sucursal */

$this->title = 'Update Sucursal: ' . $model->id_sucursal;
$this->params['breadcrumbs'][] = ['label' => 'Sucursals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_sucursal, 'url' => ['view', 'id_sucursal' => $model->id_sucursal, 'id_localidad' => $model->id_localidad]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sucursal-update">
 <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'array_localidad' => $array_localidad,

    ]) ?>
</div>
