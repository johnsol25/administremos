<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\GrupoInventario */

$this->title = 'Update Grupo Inventario: ' . $model->id_grupo_inventario;
$this->params['breadcrumbs'][] = ['label' => 'Grupo Inventarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_grupo_inventario, 'url' => ['view', 'id' => $model->id_grupo_inventario]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="grupo-inventario-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
