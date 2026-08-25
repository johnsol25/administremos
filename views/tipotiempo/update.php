<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoTiempo */

$this->title = 'Update Tipo Tiempo: ' . $model->id_tipo_tiempo;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Tiempo', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_tiempo, 'url' => ['view', 'id' => $model->id_tipo_tiempo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipotiempo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
