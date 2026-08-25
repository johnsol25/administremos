<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Ciudad */

$this->title = 'Update Ciudad: ' . $model->id_ciudad;
$this->params['breadcrumbs'][] = ['label' => 'Ciudads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_ciudad, 'url' => ['view', 'id' => $model->id_ciudad]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ciudad-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'array_departamento' => $array_departamento,
		'array_departamento_codigo' => $array_departamento_codigo,
        'localidad' => $localidad,
        'permisos' => $permisos,
    ]) ?>

</div>
