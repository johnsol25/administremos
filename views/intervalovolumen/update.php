<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\IntervaloVolumen */

$this->title = 'Update Intervalo Volumen: ' . $model->id_intervalo_volumen;
$this->params['breadcrumbs'][] = ['label' => 'Intervalo Volumens', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_intervalo_volumen, 'url' => ['view', 'id' => $model->id_intervalo_volumen]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="intervalo-volumen-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
