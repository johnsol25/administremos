<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

$this->title = 'Update Permiso Trabajo: ' . $model->id_permiso_trabajo;
$this->params['breadcrumbs'][] = ['label' => 'Permiso Trabajo', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_permiso_trabajo, 'url' => ['view', 'id' => $model->id_permiso_trabajo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cargo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
