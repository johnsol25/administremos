<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Sucursal */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}
$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Sucursals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sucursal-create">

    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'id_sucursal' =>$id_sucursal,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'array_localidad' => $array_localidad,
    ]) ?>

</div>
