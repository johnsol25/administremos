<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\DisposicionFinal */

$this->title = 'Update Disposicion Final: ' . $model->id_disposicion_final;
$this->params['breadcrumbs'][] = ['label' => 'Disposicion Finals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_disposicion_final, 'url' => ['view', 'id' => $model->id_disposicion_final]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="disposicion-final-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
