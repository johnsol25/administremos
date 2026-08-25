<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\RegistroMuestrasLubricante */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_equipos);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    select option {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">

                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                            </div>
							<div class = "col-md-4 col-xs-6">
								<?= $form->field($model, 'sample_status')->textInput() ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>
							<div class = "col-md-4 col-xs-6">
								<?= $form->field($model, 'report_status')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
								<?= $form->field($model, 'date_reported')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'asset_id')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'unit_id')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'unit_description')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'asset_class')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'position')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tested_lubricant')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'service_level')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sample_bottle_id')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'manufacturer')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'alt_manufacturer')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'model')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'alt_model')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'model_year')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'serial_number')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'account_name')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'account_id')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_rating')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'contamination_rating')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'equipment_rating')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'parent_account_name')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'parent_account_id')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'erp_account_number')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'days_since_sampled')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'date_sampled')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'date_registered')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'date_received')->textInput() ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'country')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'laboratory')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'business_lines')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'fully_qualified')->textInput(['maxlength' => true]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'lims_sample_id')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'schedule')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tested_lubricant_id')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'registered_lubricant')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'registered_lubricant_id')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'zone')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'work_id')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sampler')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'imo_no')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'service_type')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'component_type')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'fuel_type')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'rpm')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cycles')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'pressure')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'kw_rating')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cylinder_number')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'target_pc_4')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'target_pc_6')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'target_pc_14')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'equipment_age')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'equipment_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_age')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_age_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'makeup_volume')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'makeup_volume_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_changed')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'filter_changed')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_temp_in')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_temp_out')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_temp_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'coolant_temp_in')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'coolant_temp_out')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'coolant_temp_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'reservoir_temp')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'reservoir_temp_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'total_engine_hours')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'hrs_since_last_overhaul')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_service_hours')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'used_oil_volume')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'used_oil_volume_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_used_in_last_24hrs')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oil_used_in_last_24hrs_uom')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sulphur_porc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'engine_power_at_sampling')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'date_landed')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'port_landed')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ag_silver')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ag')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'air_release_a50_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_air_release_a50_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'al_aluminum')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_al')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'appearance')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_appearance')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'b_boron')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result__b')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ba_barium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ba')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ca_calcium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ca')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cd_cadmium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_cd')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cl_chlorine_ppm__xray')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_cl_chlorine_ppm__xray')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'compatibility')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_compatibility')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'coolant_indicator')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_coolant_indicator')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cr_chromium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_cr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cu_copper')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_cu')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'dac_porcasphalt')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_dac_porcasphalt')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demula54c__min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demula54c__min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demula54c_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demula54c_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demula54c_oilwater_emul_time')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demula54c_oil_water_emul_time')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demulsibility_a54c_timemin')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demulsibility_a54c_timemin')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demulsibility_a54c_oil')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demulsibility_a54c_oil')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demulsibility_a54c_water')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demulsibility_a54c_water')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'demulsibility_a54c_emulsion')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_demulsibility_a54c_emulsion')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'fe_iron')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_fe_iron')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'foam_seq_1__stability_ml')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_foam_seq_1__stability_ml')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'foam_seq_1__tendency_ml')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_foam_seq_1__tendency_ml')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'fuel_dilut_volporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_fuel_dilut_volporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'initial_ph')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_initial_ph')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'insolubles_5u')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_insolubles_5u')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'k_potassium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_k')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'mcr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_mcr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'mg_magnesium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_mg')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'mn_manganese')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_mn_manganese')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'mo_molybdenum')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_mo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'mpc_delta_e')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_mpc_delta_e')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'na_sodium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_na')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ni_nickel')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ni')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'nitration_ab_cm')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_nitration_ab_cm')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oxidation_ab_cm')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_oxidation_ab_cm')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'p__phosphorus')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_p__phosphorus')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'p_phosphorus')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_p_phosphorus')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'iso_code_4_6_14')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_iso_code_4_6_14')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count__4um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count__4um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count__6um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count__6um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count_14um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count_14um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'diluted_iso_code_4_6_14')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_diluted_iso_code_4_6_14')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count_diluted_4um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count_diluted_4um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count_diluted_6um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count_diluted_6um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'particle_count_diluted__14um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_particle_count_diluted_14um')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'pb_lead')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_pb')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'pm_flash_pt_c')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_pm_flash_pt_c')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'pq_index')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_pq_index')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_product')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'rpvot_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_rpvot_min')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ruleramine_porc_vs_new')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ruleramine_porc_vs_new')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'rulerphenol_porc_vs_new')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_rulerphenol_porc_vs_new')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sae_viscosity_grade')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_sae_viscosity_grade')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'si_silicon')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_si')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sn_tin')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_sn')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'soot_wtporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_soot_wtporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tan_mg_koh_g')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_tan_mg_koh_g')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tbn_mg_koh_g')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_tbn_mg_koh_g')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tbn_mg_koh_g_2')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_tbn_mg_koh_g_2')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ti_titanium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ti')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'uc_rating')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_uc_rating')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'v_vanadium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_v')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'visca100c_cst')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_visca100c_cst')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'visca40c_cst')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_visca40c_cst')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_hot_plate')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_hot_plate')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_1_vol_porc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_volporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_2volporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_volporc_2')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_3volporc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_volporc_3')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_free_est')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_free_est')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'zn_zinc')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_zn')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'zn_zinc_2')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_zn_2')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'soot_wtporc_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_soot_wtporc_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oxidation_abs_cm_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_oxidation_abs_cm_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'nitration_abs_cm_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_nitration_abs_cm_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water_abs_cm_no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water_abs_cm__no_ref')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'aluminum__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_aluminum__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'antimony__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_antimony__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'appearance__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_appearance__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'barium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_barium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'boron__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_boron__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'cadmium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_cadmium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'calcium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_calcium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'chromium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_chromium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'copper__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_copper__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ir_correlation__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ir_correlation__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'ferrous_debris__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_ferrous_debris__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'stress_index__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_stress_index__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'grease_thief_video')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_grease_thief_video')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'iron__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_iron__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'lead__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_lead__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'magnesium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_magnesium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'manganese__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_manganese__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'molybdenum_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_molybdenum_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'nickel_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_nickel_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'phosphorus__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_phosphorus__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'potassium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_potassium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'silicon__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_silicon__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'silver__grease')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_silver__grease')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sodium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_sodium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tin__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_tin__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'titanium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_titanium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'vanadium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_vanadium__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'zinc__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_zinc__gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'fuel_dilution__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_fuel_dilution__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'tbn__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_tbn__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'soot__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_soot__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'water__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_water__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'oxidation__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_oxidation__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'nitration__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_nitration__indo')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'boron')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_boron')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'barium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_barium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'calcium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_calcium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'magnesium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_magnesium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'lithium_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_lithium_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'color_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_color_gr')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'chlorine')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_chlorine')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'lithium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_lithium')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'antimony')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_antimony')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'sulfur')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_sulfur')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'insolubles')->textarea(['rows' => 6]) ?>
							</div>
							<div class = "col-md-4 col-xs-6">
							<?= $form->field($model, 'result_insolubles')->textarea(['rows' => 6]) ?>
							</div>

							<div class = "col-md-12 col-xs-12"><hr/></div>
							<div class = "col-md-12 col-xs-12">
							<div class="form-group text-right">
								<?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
							</div>

						<?php ActiveForm::end(); ?>
                    </div>    
                </div>
            </div>
        </div>
    </div>
</div>
</div>
