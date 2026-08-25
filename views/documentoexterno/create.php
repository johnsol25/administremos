<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\DocumentoExterno */

$this->title = 'Create Documento Externo';
$this->params['breadcrumbs'][] = ['label' => 'Documento Externos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="documento-externo-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
		'array_norma_iso' => $array_norma_iso,
		'array_tipo_documento_sig' => $array_tipo_documento_sig,
		'array_perfil' => $array_perfil,
        'array_area' => $array_area,
        'array_asociacionperfil' => $array_asociacionperfil,
        'array_asociacionarea' => $array_asociacionarea,
    ]) ?>

</div>
