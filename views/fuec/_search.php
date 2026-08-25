<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\FuecSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="fuec-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_fuec') ?>

    <?= $form->field($model, 'codigo') ?>

    <?= $form->field($model, 'id_empresa') ?>

    <?= $form->field($model, 'id_contrato') ?>

    <?= $form->field($model, 'id_activo') ?>

    <?php // echo $form->field($model, 'id_responsable') ?>

    <?php // echo $form->field($model, 'usuario_id') ?>

    <?php // echo $form->field($model, 'fecha_creacion') ?>

    <?php // echo $form->field($model, 'activate') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
