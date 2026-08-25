<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\RequisitoAlmacenamiento */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Requisito Almacenamientos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisito-almacenamiento-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
