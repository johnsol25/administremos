<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\SistemaMedida */

$this->title = 'Update Sistema Medida: ' . $model->id_sistema_medida;
$this->params['breadcrumbs'][] = ['label' => 'Sistema Medidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_sistema_medida, 'url' => ['view', 'id' => $model->id_sistema_medida]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sistema-medida-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
