<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoInventarioExtension */

$this->title = 'Update TipoInventarioExtension: ' . $model->id_tipo_inventario_extension;
$this->params['breadcrumbs'][] = ['label' => 'TipoInventarioExtension', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_inventario_extension, 'url' => ['view', 'id' => $model->id_tipo_inventario_extension]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipoinventarioextension-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
