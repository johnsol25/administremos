<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Anio */

$this->title = 'Create Año';
$this->params['breadcrumbs'][] = ['label' => 'Año', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="anio-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
