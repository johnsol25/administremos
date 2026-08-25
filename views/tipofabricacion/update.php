<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoFabricacion */

$this->title = 'Update Tipo Fabricacion: ' . $model->id_tipo_fabricacion;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Fabricacions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_fabricacion, 'url' => ['view', 'id' => $model->id_tipo_fabricacion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipo-fabricacion-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
