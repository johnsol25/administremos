<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoActivo */

$this->title = 'Update Tipo Activo: ' . $model->id_tipo_activo;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_activo, 'url' => ['view', 'id' => $model->id_tipo_activo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipo-activo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
