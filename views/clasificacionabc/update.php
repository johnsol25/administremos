<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ClasificacionAbc */

$this->title = 'Update clasificacion Abc: ' . $model->id_clasificacion_abc;
$this->params['breadcrumbs'][] = ['label' => 'Clasificacion Abcs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_clasificacion_abc, 'url' => ['view', 'id' => $model->id_clasificacion_abc]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="clasificacion-abc-update">

     <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
