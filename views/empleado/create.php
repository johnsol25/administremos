<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Empleado */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$this->title = $modulo;
$this->params['breadcrumbs'][] = ['label' => 'Empleados', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="empleado-create">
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
        'array_restriccion' => $array_restriccion,
		'array_clase_documento' => $array_clase_documento,
		'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
        'array_alerta' => $array_alerta,
        'array_padrinos' => $array_padrinos,
        'array_actor_vial' => $array_actor_vial,
        'perfiles' => $perfiles,
        'model' => $model,
        'permisos' => $permisos,
        'array_atributos_clasificacion' => $array_atributos_clasificacion,
    ]) ?>

</div>
