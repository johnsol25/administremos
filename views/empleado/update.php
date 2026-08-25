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
		'array_ciudad' => $array_ciudad,
        'array_genero' => $array_genero,
        'array_grupo_sanguineo' => $array_grupo_sanguineo,
        'array_tipo_nomina' => $array_tipo_nomina,
		'array_estado_civil' => $array_estado_civil,
		'array_nivel_educativo' => $array_nivel_educativo,
        'array_categoria_licencia' => $array_categoria_licencia,
        'array_grupo_trabajo' => $array_grupo_trabajo,
        'array_tipo_contrato' => $array_tipo_contrato,
		'array_area' => $array_area,
		'array_cargo_area' => $array_cargo_area,
		'array_nivel_cargo' => $array_nivel_cargo,
        'array_oficio' => $array_oficio,
        'array_documento' => $array_documento,
        'array_ahijados' => $array_ahijados,
		'array_clase_documento' => $array_clase_documento,
        'cargo' => $cargo,
        'oficio' => $oficio,
		'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
        'perfiles' => $perfiles,
        'array_alerta' => $array_alerta,
        'array_alerta_empleado' => $array_alerta_empleado,
        'array_restriccion' => $array_restriccion,
        'array_restriccion_empleado' => $array_restriccion_empleado,
        'array_padrinos' => $array_padrinos,
        'array_actor_vial' => $array_actor_vial,
        'model' => $model,
        'permisos' => $permisos,
        'array_atributos_clasificacion' => $array_atributos_clasificacion,
		'array_tareas_asociadas_evaluadas' => $array_tareas_asociadas_evaluadas,
    ]) ?>

</div>
