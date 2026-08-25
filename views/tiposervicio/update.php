<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoServicio */

$this->title = 'Update Tipo Servicio: ' . $model->id_tipo_servicio;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Servicios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_servicio, 'url' => ['view', 'id' => $model->id_tipo_servicio]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipo-servicio-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
