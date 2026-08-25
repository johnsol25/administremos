<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ClaseDocumento */

$this->title = 'Update Estado control activos: ' . $model->id_clase_documento;
$this->params['breadcrumbs'][] = ['label' => 'Clase Documento', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_clase_documento, 'url' => ['view', 'id' => $model->id_clase_documento]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="Estado control activos-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
