<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\DocumentoExterno */

$this->title = 'Update Documento Externo: ' . $model->id_documento_externo;
$this->params['breadcrumbs'][] = ['label' => 'Documento Externos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_documento_externo, 'url' => ['view', 'id' => $model->id_documento_externo]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="documento-externo-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_norma_iso' => $array_norma_iso,
		'array_tipo_documento_sig' => $array_tipo_documento_sig,
		'array_documento' => $array_documento,
		'array_perfil' => $array_perfil,
        'array_area' => $array_area,
        'array_asociacionarea' => $array_asociacionarea,
        'array_asociacionperfil' => $array_asociacionperfil,
    ]) ?>

</div>
