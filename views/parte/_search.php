<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ParteSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="parte-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_parte') ?>

    <?= $form->field($model, 'codigo') ?>

    <?= $form->field($model, 'referencia_principal') ?>

    <?= $form->field($model, 'nombre') ?>

    <?= $form->field($model, 'parte_id') ?>

    <?php // echo $form->field($model, 'nombre_fabricante') ?>

    <?php // echo $form->field($model, 'unidad_medida_compra_id') ?>

    <?php // echo $form->field($model, 'cantidad_medida_compra') ?>

    <?php // echo $form->field($model, 'unidad_medida_adicional_id') ?>

    <?php // echo $form->field($model, 'cantidad_medida_adicional') ?>

    <?php // echo $form->field($model, 'grupo_inventario_id') ?>

    <?php // echo $form->field($model, 'codigo_barra_id') ?>

    <?php // echo $form->field($model, 'documento_id') ?>

    <?php // echo $form->field($model, 'id_empresa') ?>

    <?php // echo $form->field($model, 'usuario_id') ?>

    <?php // echo $form->field($model, 'fecha_creacion') ?>

    <?php // echo $form->field($model, 'activate') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
