<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\DisposicionFinal */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Disposicion Finals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="disposicion-final-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
