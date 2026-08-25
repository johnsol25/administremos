<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CausaIncidenteAccidente */

$this->title = 'Update CausaIncidenteAccidente: ' . $model->id_opcion;
$this->params['breadcrumbs'][] = ['label' => 'CausaIncidenteAccidente', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_opcion, 'url' => ['view', 'id' => $model->id_opcion]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="causaincidenteaccidente-update">

    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
