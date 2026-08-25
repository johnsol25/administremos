<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Empleado */

$this->title = 'Update Empleado: ' . $model->id_empleado;
$this->params['breadcrumbs'][] = ['label' => 'Empleados', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_empleado, 'url' => ['view', 'id_empleado' => $model->id_empleado, 'id_genero' => $model->id_genero]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="empleado-update">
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
        'array_documento' => $array_documento,
        'cargo' => $cargo,
        'oficio' => $oficio,
        'perfiles' => $perfiles,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
