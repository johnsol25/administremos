<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CausaInmediata */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = 'Update Causa Inmediata: ' . $model->id_causa_inmediata;
$this->params['breadcrumbs'][] = ['label' => 'Causa Inmediatas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_causa_inmediata, 'url' => ['view', 'id' => $model->id_causa_inmediata]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="causa-inmediata-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
		'array_area' => $array_area,
		'array_area_asociadas'=> $array_area_asociadas,
        'permisos' => $permisos,
    ]) ?>
</div>
