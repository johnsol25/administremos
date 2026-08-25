<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CategoriaLicencia */

$this->title = 'Update Categoría licencia: ' . $model->id_categoria_licencia;
$this->params['breadcrumbs'][] = ['label' => 'Categoria Licencia', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_categoria_licencia, 'url' => ['view', 'id' => $model->id_categoria_licencia]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="categorialicencia-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
