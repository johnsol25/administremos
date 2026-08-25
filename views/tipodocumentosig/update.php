<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\TipoDocumentoSig */

$this->title = 'Update Tipo Documento SIG: ' . $model->id_tipo_documento_sig;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Documento SIG', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tipo_documento_sig, 'url' => ['view', 'id' => $model->id_tipo_documento_sig]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipodocumentosig-update">
    <?= $this->render('_form', [
    	'id_modulo' => $id_modulo,
    	'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
