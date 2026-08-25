<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */

$this->title = 'Create Tarea Teorica';
$this->params['breadcrumbs'][] = ['label' => 'Tarea Teoricas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tarea-teorica-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'array_accion' => $array_accion,
        'array_parte' => $array_parte,
		'array_areas' => $array_areas,
        'array_asociaciones_accion' => $array_asociaciones_accion,
        'array_asociaciones_parte' => $array_asociaciones_parte,
        'searchModelParte' => $searchModelParte,
        'dataProviderParte' => $dataProviderParte,
        'searchModelAccion' => $searchModelAccion,
        'dataProviderAccion' => $dataProviderAccion,
    ]) ?>
</div>
