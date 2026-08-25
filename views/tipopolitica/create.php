<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Prioridad */

$this->title = 'Create Zona maquina';
$this->params['breadcrumbs'][] = ['label' => 'Prioridads', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prioridad-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_politica' => $array_politica,
		'array_tipo_politica' => $array_tipo_politica,
    ]) ?>

</div>
