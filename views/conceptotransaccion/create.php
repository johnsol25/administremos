<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\ConceptoTransaccion */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Concepto Transacción', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="conceptotransaccion-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_tipo_transaccion' => $array_tipo_transaccion,
    ]) ?>
</div>
