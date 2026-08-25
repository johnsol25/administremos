<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Cargos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pais-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'array_area' => $array_area,
		'array_cargos' => $array_cargos,
		'lista_general_cargos' => $lista_general_cargos,
        'permisos' => $permisos,
    ]) ?>
</div>
