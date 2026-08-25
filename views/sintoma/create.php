<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Sintoma */

$this->title = 'Create Sintoma';
$this->params['breadcrumbs'][] = ['label' => 'Sintoma', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sintoma-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
