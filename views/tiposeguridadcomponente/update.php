<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoSeguridadComponente */

$this->title = 'Update Tipo Seguridad Componente: ' . $model->id_tipo_seguridad_componente;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Seguridad Componente', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_seguridad_componente, 'url' => ['view', 'id' => $model->id_tipo_seguridad_componente]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tiposeguridadcomponente-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
