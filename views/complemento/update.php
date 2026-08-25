<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Complemento */

$this->title = 'Update Complemento: ' . $model->id_complemento;
$this->params['breadcrumbs'][] = ['label' => 'Complemento', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_complemento, 'url' => ['view', 'id' => $model->id_complemento]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="complemento-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
