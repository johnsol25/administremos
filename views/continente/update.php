<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Continente */

$this->title = 'Update Continente: ' . $model->id_continente;
$this->params['breadcrumbs'][] = ['label' => 'Continentes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_continente, 'url' => ['view', 'id' => $model->id_continente]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="continente-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
