<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoInventario */

$this->title = 'Update TipoInventario: ' . $model->id_tipo_inventario;
$this->params['breadcrumbs'][] = ['label' => 'TipoInventario', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_inventario, 'url' => ['view', 'id' => $model->id_tipo_inventario]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipoinventario-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
