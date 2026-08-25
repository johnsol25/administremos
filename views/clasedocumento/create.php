<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\ClaseDocumento */

$this->title = 'Create Clase documento';
$this->params['breadcrumbs'][] = ['label' => 'Clase Documento', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="Estado control activos-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
