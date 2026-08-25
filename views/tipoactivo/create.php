<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\TipoActivo */

$this->title = 'Create Tipo Activo';
$this->params['breadcrumbs'][] = ['label' => 'Tipo Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipo-activo-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
