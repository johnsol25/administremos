<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\MaterialFabricacion */

$this->title = 'Update Material Fabricacion: ' . $model->id_material_fabricacion;
$this->params['breadcrumbs'][] = ['label' => 'Material Fabricacions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_material_fabricacion, 'url' => ['view', 'id' => $model->id_material_fabricacion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="material-fabricacion-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>


</div>
