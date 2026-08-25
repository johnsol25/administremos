<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\VariableControl */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Variable Controls', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="variable-control-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
		'array_sistema_medida' => $array_sistema_medida,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
