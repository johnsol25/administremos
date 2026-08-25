<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\TipoSeguridadComponente */

$this->title = 'Create Tipo Seguridad Componente';
$this->params['breadcrumbs'][] = ['label' => 'Tipo Seguridad Componente', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tiposeguridadcomponente-create">
    <?= $this->render('_form', [
        'id_modulo' => $id_modulo,
        'modulo' => $modulo,
        'model' => $model,
        'permisos' => $permisos,
    ]) ?>

</div>
