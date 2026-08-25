<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */

$this->title = 'Update Tarea Teorica: ' . $model->id_tarea_teorica;
$this->params['breadcrumbs'][] = ['label' => 'Tarea Teoricas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tarea_teorica, 'url' => ['view', 'id' => $model->id_tarea_teorica]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tarea-teorica-update">
    <?= $this->render('caracterizacion', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
        'lista_tareas' => $lista_tareas,
        'array_asignaciones' => $array_asignaciones,
		'array_tipo_politica' => $array_tipo_politica,
        'array_frecuencia' => $array_frecuencia,
        'array_ejecucion' => $array_ejecucion,
        'array_tipo_tarea' => $array_tipo_tarea,
		'array_agrupacion_tarea' => $array_agrupacion_tarea,
		'array_tipo_seguridad_componente' => $array_tipo_seguridad_componente,
        'array_clasificacion' => $array_clasificacion,
        'array_nivel_administrativo' => $array_nivel_administrativo,
        'array_responsabilidad_autoridad' => $array_responsabilidad_autoridad,
        'array_cargo' => $array_cargo,
        'array_sintoma' => $array_sintoma,
        'array_causa_inmediata' => $array_causa_inmediata,
        'array_causa_basica' => $array_causa_basica,
        'array_zona_maquina' => $array_zona_maquina,
        'array_permiso_trabajo' => $array_permiso_trabajo,
        'array_politica' => $array_politica,
        'array_herramienta' => $array_herramienta,
		'array_parte' => $array_parte,
		'array_partes_hijas_defecto' => $array_partes_hijas_defecto,
		'array_partes_hijas' => $array_partes_hijas,
        'array_monitoreocondicion' => $array_monitoreocondicion,
        'array_data_teorica' => $array_data_teorica,
        'array_data_politica' => $array_data_politica,
		'array_variable_control' => $array_variable_control,
		'array_plan_trabajo_tarea' => $array_plan_trabajo_tarea,
    ]) ?>
</div>
