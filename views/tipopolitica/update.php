<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Prioridad */

$this->title = 'Update Tipo Politica: ' . $model->id_tipo_politica;
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_politica, 'url' => ['view', 'id' => $model->id_tipo_politica]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="prioridad-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_politica' => $array_politica,
		'array_tipo_politica' => $array_tipo_politica,
    ]) ?>

</div>
