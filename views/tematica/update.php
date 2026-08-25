<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Tematica */

$this->title = 'Update Tematica: ' . $model->id_tematica;
$this->params['breadcrumbs'][] = ['label' => 'Tematicas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tematica, 'url' => ['view', 'id' => $model->id_tematica]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tematica-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>


</div>
