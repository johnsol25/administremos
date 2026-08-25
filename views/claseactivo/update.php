<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ClaseActivo */

$this->title = 'Update Clase Activo: ' . $model->id_clase_activo;
$this->params['breadcrumbs'][] = ['label' => 'Clase Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_clase_activo, 'url' => ['view', 'id' => $model->id_clase_activo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="clase-activo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
