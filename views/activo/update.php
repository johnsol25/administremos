<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */

$this->title = 'Update Activo: ' . $model->id_activo;
$this->params['breadcrumbs'][] = ['label' => 'Activos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_activo, 'url' => ['view', 'id_activo' => $model->id_activo, 'codigo' => $model->codigo, 'placa' => $model->placa]];
$this->params['breadcrumbs'][] = 'Update';

?>
<div class="activo-update">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
		'array_nota_ayuda' => $array_nota_ayuda,
        'array_parte' => $array_parte,
        'array_marcas_parte' => $array_marcas_parte,
		'array_primera_marca' => $array_primera_marca,
        'array_refalt_marcas' => $array_refalt_marcas,
        'array_calidad_repuesto' => $array_calidad_repuesto,
        'ultimacalidad' => $ultimacalidad,
        'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
		'array_area' => $array_area,
        'array_criticidad' => $array_criticidad,
        'array_tipo_activo' => $array_tipo_activo,
        'array_tipo_servicio' => $array_tipo_servicio,
        'array_modo_operacional' => $array_modo_operacional,
        'lista_estructura_arbol' => $lista_estructura_arbol,
        'id_nodo_padre' => $id_nodo_padre,
        'SistemasMedida' => $SistemasMedida,
        'array_atributos_creacion' => $array_atributos_creacion,
		'array_motivodesincorporacion' => $array_motivodesincorporacion,
        'array_variable_control' => $array_variable_control,
        'array_atributos_caracterizacion' => $array_atributos_caracterizacion,
        'array_atributos_clasificacion' => $array_atributos_clasificacion,
        'array_empleados' => $array_empleados,
        'model' => $model,
        'permisos' => $permisos,
        'array_documento' => $array_documento,
		'array_clase_documento' => $array_clase_documento,
        'array_revision' => $array_revision,
		'id_revision_asociada' => $id_revision_asociada,
        'array_funcionactivo' => $array_funcionactivo,
        'array_valor_variable' => $array_valor_variable,
        'array_hijos' => $array_hijos,
        'Movimientos' => $Movimientos,
        'CantHijos' => $CantHijos,
		'array_clase_alistamiento' => $array_clase_alistamiento,
    ]) ?>
</div>