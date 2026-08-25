<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\SistemaMedida */

$this->title = 'Create Sistema Medida';
$this->params['breadcrumbs'][] = ['label' => 'Sistema Medidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sistema-medida-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
