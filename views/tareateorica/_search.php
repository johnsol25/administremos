<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeoricaSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tarea-teorica-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_tarea_teorica') ?>

    <?= $form->field($model, 'codigo') ?>

    <?= $form->field($model, 'complemento') ?>

    <?= $form->field($model, 'ejecuciones') ?>

    <?= $form->field($model, 'usuario_id') ?>

    <?php // echo $form->field($model, 'fecha_creacion') ?>

    <?php // echo $form->field($model, 'activate') ?>

    <?php // echo $form->field($model, 'id_accion') ?>

    <?php // echo $form->field($model, 'id_ejecucion') ?>

    <?php // echo $form->field($model, 'id_tipo_tarea') ?>

    <?php // echo $form->field($model, 'actividad') ?>

    <?php // echo $form->field($model, 'id_parte') ?>

    <?php // echo $form->field($model, 'id_clasificacion') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
