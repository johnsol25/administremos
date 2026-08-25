<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ActivoSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="activo-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_activo') ?>

    <?= $form->field($model, 'codigo') ?>

    <?= $form->field($model, 'codigo_alterno') ?>

    <?= $form->field($model, 'placa') ?>

    <?= $form->field($model, 'foto') ?>

    <?php // echo $form->field($model, 'nombre') ?>

    <?php // echo $form->field($model, 'Serie_VIN') ?>

    <?php // echo $form->field($model, 'marca') ?>

    <?php // echo $form->field($model, 'valor_variable_horas') ?>

    <?php // echo $form->field($model, 'valor_variable_kms') ?>

    <?php // echo $form->field($model, 'fecha_inicio_operacion') ?>

    <?php // echo $form->field($model, 'potencia') ?>

    <?php // echo $form->field($model, 'capacidad') ?>

    <?php // echo $form->field($model, 'color') ?>

    <?php // echo $form->field($model, 'cilindrada') ?>

    <?php // echo $form->field($model, 'identificacion_propietario') ?>

    <?php // echo $form->field($model, 'nombre_propietario') ?>

    <?php // echo $form->field($model, 'identificacion_empresa_afilliacion') ?>

    <?php // echo $form->field($model, 'nombre_empresa_afilliacion') ?>

    <?php // echo $form->field($model, 'usuario_id') ?>

    <?php // echo $form->field($model, 'fecha_creacion') ?>

    <?php // echo $form->field($model, 'activate') ?>

    <?php // echo $form->field($model, 'modelo') ?>

    <?php // echo $form->field($model, 'id_variable_control') ?>

    <?php // echo $form->field($model, 'id_criticidad') ?>

    <?php // echo $form->field($model, 'id_tipo_servicio') ?>

    <?php // echo $form->field($model, 'id_version_pesv') ?>

    <?php // echo $form->field($model, 'id_prioridad') ?>

    <?php // echo $form->field($model, 'id_tipo_activo') ?>

    <?php // echo $form->field($model, 'linea1') ?>

    <?php // echo $form->field($model, 'linea2') ?>

    <?php // echo $form->field($model, 'linea3') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
