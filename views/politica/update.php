<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Politica */

$this->title = 'Update Politica: ' . $model->id_politica;
$this->params['breadcrumbs'][] = ['label' => 'Politica', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_politica, 'url' => ['view', 'id' => $model->id_politica]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="politica-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
