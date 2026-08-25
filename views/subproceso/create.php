<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Subproceso */

$this->title = 'Create Subproceso';
$this->params['breadcrumbs'][] = ['label' => 'Subproceso', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subrproceso-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
		'array_proceso' => $array_proceso,
		'array_proceso_asociados'=> $array_proceso_asociados,
		'array_clasificaciones_asociadas'=> $array_clasificaciones_asociadas,
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
