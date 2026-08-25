<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoEmbalaje */

$this->title = 'Update Tipo Embalaje: ' . $model->id_tipo_embalaje;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Embalajes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_embalaje, 'url' => ['view', 'id' => $model->id_tipo_embalaje]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipo-embalaje-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
