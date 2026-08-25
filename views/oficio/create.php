<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Oficio */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Oficio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="oficio-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>
</div>
