<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\RequisitoAlmacenamiento */

$this->title = 'Update Requisito Almacenamiento: ' . $model->id_requisito_almacenamiento;
$this->params['breadcrumbs'][] = ['label' => 'Requisito Almacenamientos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_requisito_almacenamiento, 'url' => ['view', 'id' => $model->id_requisito_almacenamiento]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="requisito-almacenamiento-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
