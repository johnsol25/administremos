<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\NormaIso */

$this->title = 'Update Norma ISO: ' . $model->id_norma_iso;
$this->params['breadcrumbs'][] = ['label' => 'Norma ISO', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_norma_iso, 'url' => ['view', 'id' => $model->id_norma_iso]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="normaiso-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
