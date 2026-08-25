<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\TipoTiempo */

$this->title = 'Create TipoTiempo';
$this->params['breadcrumbs'][] = ['label' => 'Tiempo', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipotiempo-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
