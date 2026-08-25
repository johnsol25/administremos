<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */

$this->title = 'Update Cargo: ' . $model->id_cargo;
$this->params['breadcrumbs'][] = ['label' => 'Cargos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_cargo, 'url' => ['view', 'id' => $model->id_cargo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cargo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'array_area' => $array_area,
		'array_cargos' => $array_cargos,
		'fecha_vigencia' => $fecha_vigencia,
		'fecha_ultima_novedad' => $fecha_ultima_novedad,
		'lista_general_cargos' => $lista_general_cargos,
		'cantidad_cargos_reportan' => $cantidad_cargos_reportan,
		'cantidad_personas_cargos_reportan' => $cantidad_personas_cargos_reportan,
        'permisos' => $permisos,
    ]) ?>

</div>
