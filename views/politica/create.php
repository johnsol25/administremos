<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Politica */

$this->title = 'Create Politica';
$this->params['breadcrumbs'][] = ['label' => 'Politica', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="politica-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
