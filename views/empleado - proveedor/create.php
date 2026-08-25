<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Empleado */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="empleado-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'array_tipo_documento' => $array_tipo_documento,
        'array_genero' => $array_genero,
        'array_categoria_licencia' => $array_categoria_licencia,
        'array_grupo_trabajo' => $array_grupo_trabajo,
        'array_tipo_contrato' => $array_tipo_contrato,
        'array_cargo' => $array_cargo,
        'array_oficio' => $array_oficio,
        'perfiles' => $perfiles,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
