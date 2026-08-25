<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Activo */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="activo-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'array_parte' => $array_parte,
        'array_marcas_parte' => $array_marcas_parte,
        'array_refalt_marcas' => $array_refalt_marcas,
        'array_calidad_repuesto' => $array_calidad_repuesto,
        'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
		'array_area' => $array_area,
        'array_criticidad' => $array_criticidad,
        'array_tipo_activo' => $array_tipo_activo,
        'array_tipo_servicio' => $array_tipo_servicio,
        'array_modo_operacional' => $array_modo_operacional,
        'lista_estructura_arbol' => $lista_estructura_arbol,
        'SistemasMedida' => $SistemasMedida,
        'array_atributos_creacion' => $array_atributos_creacion,
		'array_motivodesincorporacion' => $array_motivodesincorporacion,
        'array_variable_control' => $array_variable_control,
        'array_atributos_caracterizacion' => $array_atributos_caracterizacion,
        'array_atributos_clasificacion' => $array_atributos_clasificacion,
        'array_empleados' => $array_empleados,
		'array_clase_documento' => $array_clase_documento,
		'array_revision' => $array_revision,
		'array_clase_alistamiento' => $array_clase_alistamiento,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>
</div>
