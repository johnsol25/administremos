<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Parte */

$this->title = 'Create Parte';
$this->params['breadcrumbs'][] = ['label' => 'Partes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="parte-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'array_modelo' => $array_modelo,
        'array_clase_activo' => $array_clase_activo,
        'array_tipo_embalaje' => $array_tipo_embalaje,
        'array_disposicion_final' => $array_disposicion_final,
        'array_requisito_almac' => $array_requisito_almac,
        'array_material_fabric' => $array_material_fabric,
        'array_calidad_repuesto' => $array_calidad_repuesto,
        'array_tipo_fabricacion' => $array_tipo_fabricacion,
        'array_intervalo_volumen' => $array_intervalo_volumen,
        'array_intervalo_peso' => $array_intervalo_peso,
        'array_variable_control' => $array_variable_control,
        'array_grupoinventario' => $array_grupoinventario,
        'array_subgrupoinventario' => $array_subgrupoinventario,
        'array_cuenta_contable' => $array_cuenta_contable,
		'array_tipo_inventario' => $array_tipo_inventario,
		'array_tipo_repuesto_inventario' => $array_tipo_repuesto_inventario,
		'array_grupo_impositivo' => $array_grupo_impositivo,
        'array_politica_manto' => $array_politica_manto,
        'array_atributos_creacion' => $array_atributos_creacion,
        'array_atributos_caracterizacion' => $array_atributos_caracterizacion,
        'array_atributos_clasificacion' => $array_atributos_clasificacion,
        'SistemasMedida' => $SistemasMedida,
        'array_marcas' => $array_marcas,
		'array_tipo_eje' => $array_tipo_eje,
        'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
        'array_clasificacion_abc'=>$array_clasificacion_abc,
        'lista_localidades' => $lista_localidades,
        'lista_proveedores' => $lista_proveedores,
        'lista_estructura_arbol' => $lista_estructura_arbol,
        'usuario_creador' => $usuario_creador,
        'array_documento_externos' => $array_documento_externos,
        'permisos' => $permisos,
		'array_seriales' => $array_seriales,
    ]) ?>
</div>
