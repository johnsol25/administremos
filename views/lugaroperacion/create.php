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
		'respuesta_error' => $respuesta_error,
        'permisos' => $permisos,
    ]) ?>

</div>
