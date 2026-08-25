<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\SubGrupoInventario */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Sub Grupo Inventarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sub-grupo-inventario-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'array_grupoinventario' => $array_grupoinventario,
        'permisos' => $permisos,
    ]) ?>



</div>
