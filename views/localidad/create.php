<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Localidad */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}


$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Localidad', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="Localidad-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'array_ciudad' => $array_ciudad,
    ]) ?>
</div>
