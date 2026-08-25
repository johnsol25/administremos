<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\LugarAlmacenamiento */

$this->title = 'Update Lugar Almacenamiento: ' . $model->id_lugar_almacenamiento;
$this->params['breadcrumbs'][] = ['label' => 'Lugar Almacenamientos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_lugar_almacenamiento, 'url' => ['view', 'id' => $model->id_lugar_almacenamiento]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lugar-almacenamiento-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
