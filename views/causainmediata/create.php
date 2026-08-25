<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\CausaInmediata */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Causa Inmediata', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="causa-inmediata-create">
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
