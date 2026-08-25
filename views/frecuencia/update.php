<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Frecuencia */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = 'Update Frecuencia: ' . $model->id_frecuencia;
$this->params['breadcrumbs'][] = ['label' => 'Frecuencias', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_frecuencia, 'url' => ['view', 'id' => $model->id_frecuencia]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="frecuencia-update">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'array_variable_control' => $array_variable_control,
        'array_variable_control_unidad_medida' => $array_variable_control_unidad_medida,
        'array_sistema_medida' => $array_sistema_medida,
    ]) ?>

</div>
