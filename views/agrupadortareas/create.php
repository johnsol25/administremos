<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\AgrupadorTareas */

$this->title = 'Create Agrupador Tareas';
$this->params['breadcrumbs'][] = ['label' => 'Agrupador Tareas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="agrupadortareas-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
