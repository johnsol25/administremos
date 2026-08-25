<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\SubGrupoInventario */

$this->title = 'Update Sub Grupo Inventario: ' . $model->id_grupo_inventario;
$this->params['breadcrumbs'][] = ['label' => 'Sub Grupo Inventarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_grupo_inventario, 'url' => ['view', 'id' => $model->id_grupo_inventario]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sub-grupo-inventario-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'array_grupoinventario' => $array_grupoinventario,
        'permisos' => $permisos,
    ]) ?>

</div>
