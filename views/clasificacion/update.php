<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Clasificacion */

$this->title = 'Update clasificacion : ' . $model->id_clasificacion;
$this->params['breadcrumbs'][] = ['label' => 'Clasificacion', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_clasificacion, 'url' => ['view', 'id' => $model->id_clasificacion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="clasificacion-update">

     <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
