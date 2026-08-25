<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Prioridad */

$this->title = 'Create Causa Basica';
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prioridad-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
        'permisos' => $permisos,
    ]) ?>

</div>
