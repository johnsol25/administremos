<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\AgrupacionKit */

$this->title = 'Update Agrupacion Kit: ' . $model->id_agrupacion_kit;
$this->params['breadcrumbs'][] = ['label' => 'Agrupacion Kits', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_agrupacion_kit, 'url' => ['view', 'id' => $model->id_agrupacion_kit]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="agrupacion-kit-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
