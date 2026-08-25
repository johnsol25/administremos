<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

$this->title = 'Update Cargo: ' . $model->id_herramienta;
$this->params['breadcrumbs'][] = ['label' => 'Cargos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_herramienta, 'url' => ['view', 'id' => $model->id_herramienta]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cargo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_grupoinventario' => $array_grupoinventario,
        'permisos' => $permisos,
    ]) ?>

</div>
