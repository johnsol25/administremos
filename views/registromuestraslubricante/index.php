<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $searchModel app\models\RegistroMuestrasLubricanteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
$botones_accion = '{view} ';
if(isset($permisos[3]))
    $botones_accion.='{update} ';

if(isset($permisos[4]))
    $botones_accion.='{delete}';

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table tbody tr table tbody th, table tbody td, table thead a{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
	
	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar registros</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_registros_muestras.xlsx">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</a>
				</p>
				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file',
							'id' => 'file',
							'options'=>[
								'enctype' => 'multipart/form-data',
								'multiple'=>false,
								'accept' => 'doc/*', 'file/*',
								'enableLabel' => TRUE,
							],
							'language' => 'es',
							'pluginOptions' => [
								'maxFileSize'=> Yii::$app->params['maxFileSize'],
								'previewClass' => "bg-warning",
								'showPreview' => false,
								'showCaption' => true,
								'showRemove' => false,
								'showUpload' => false,
								'browseClass' => 'btn btn-primary btn-block',
								'browseLabel' =>  'Examinar',
								'initialPreviewAsData'=> true,		
								'allowedFileExtensions' => ['xlsx','xls'],
							]
						]);
					?>
					</center>
					<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
				</p>
				<p>
					<label class="nota alert-warning" style="padding: 5px;">
						<small>En la plantilla descargada, la hoja "Registros" debe tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>
				</p>
				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Registro', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
					
                    <div class="text-right col-md-12">
                        <table align="right" class="text-right">
							<tr>
								<td>
									<?=Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
										'id' => 'masiva', 
										'type' => 'button', 
										'title' => '<label>Cargar registros desde archivo excel</label>', 
										'class' => 'text-primary btn btn-info',
										'onclick' => "$('#form_masivo').modal('show')",
										'data-placement' => 'bottom',
										'data-toggle' => 'tooltip',
										'data-html' => 'true',
									]);
									?>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>	

                    <div class="col-md-12">
						<?= GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'columns' => [
								'id_registro_muestras_lubricante',
								'sample_status',
								'report_status',
								'date_reported',
								'asset_id',
								//'unit_id',
								//'unit_description',
								//'asset_class',
								//'position',
								//'tested_lubricant',
								//'service_level',
								//'sample_bottle_id',
								//'manufacturer',
								//'alt_manufacturer',
								//'model',
								//'alt_model',
								//'model_year',
								//'serial_number',
								//'account_name',
								//'account_id',
								//'oil_rating',
								//'contamination_rating',
								//'equipment_rating',
								//'parent_account_name',
								//'parent_account_id',
								//'erp_account_number',
								//'days_since_sampled',
								//'date_sampled',
								//'date_registered',
								//'date_received',
								//'country',
								//'laboratory',
								//'business_lines',
								//'fully_qualified',
								//'lims_sample_id:ntext',
								//'schedule:ntext',
								//'tested_lubricant_id:ntext',
								//'registered_lubricant:ntext',
								//'registered_lubricant_id:ntext',
								//'zone:ntext',
								//'work_id:ntext',
								//'sampler:ntext',
								//'imo_no:ntext',
								//'service_type:ntext',
								//'component_type:ntext',
								//'fuel_type:ntext',
								//'rpm:ntext',
								//'cycles:ntext',
								//'pressure:ntext',
								//'kw_rating:ntext',
								//'cylinder_number:ntext',
								//'target_pc_4:ntext',
								//'target_pc_6:ntext',
								//'target_pc_14:ntext',
								//'equipment_age:ntext',
								//'equipment_uom:ntext',
								//'oil_age:ntext',
								//'oil_age_uom:ntext',
								//'makeup_volume:ntext',
								//'makeup_volume_uom:ntext',
								//'oil_changed:ntext',
								//'filter_changed:ntext',
								//'oil_temp_in:ntext',
								//'oil_temp_out:ntext',
								//'oil_temp_uom:ntext',
								//'coolant_temp_in:ntext',
								//'coolant_temp_out:ntext',
								//'coolant_temp_uom:ntext',
								//'reservoir_temp:ntext',
								//'reservoir_temp_uom:ntext',
								//'total_engine_hours:ntext',
								//'hrs_since_last_overhaul:ntext',
								//'oil_service_hours:ntext',
								//'used_oil_volume:ntext',
								//'used_oil_volume_uom:ntext',
								//'oil_used_in_last_24hrs:ntext',
								//'oil_used_in_last_24hrs_uom:ntext',
								//'sulphur_porc:ntext',
								//'engine_power_at_sampling:ntext',
								//'date_landed:ntext',
								//'port_landed:ntext',
								//'ag_silver:ntext',
								//'result_ag:ntext',
								//'air_release_a50_min:ntext',
								//'result_air_release_a50_min:ntext',
								//'al_aluminum:ntext',
								//'result_al:ntext',
								//'appearance:ntext',
								//'result_appearance:ntext',
								//'b_boron:ntext',
								//'result__b:ntext',
								//'ba_barium:ntext',
								//'result_ba:ntext',
								//'ca_calcium:ntext',
								//'result_ca:ntext',
								//'cd_cadmium:ntext',
								//'result_cd:ntext',
								//'cl_chlorine_ppm__xray:ntext',
								//'result_cl_chlorine_ppm__xray:ntext',
								//'compatibility:ntext',
								//'result_compatibility:ntext',
								//'coolant_indicator:ntext',
								//'result_coolant_indicator:ntext',
								//'cr_chromium:ntext',
								//'result_cr:ntext',
								//'cu_copper:ntext',
								//'result_cu:ntext',
								//'dac_porcasphalt:ntext',
								//'result_dac_porcasphalt:ntext',
								//'demula54c__min:ntext',
								//'result_demula54c__min:ntext',
								//'demula54c_min:ntext',
								//'result_demula54c_min:ntext',
								//'demula54c_oilwater_emul_time:ntext',
								//'result_demula54c_oil_water_emul_time:ntext',
								//'demulsibility_a54c_timemin:ntext',
								//'result_demulsibility_a54c_timemin:ntext',
								//'demulsibility_a54c_oil:ntext',
								//'result_demulsibility_a54c_oil:ntext',
								//'demulsibility_a54c_water:ntext',
								//'result_demulsibility_a54c_water:ntext',
								//'demulsibility_a54c_emulsion:ntext',
								//'result_demulsibility_a54c_emulsion:ntext',
								//'fe_iron:ntext',
								//'result_fe_iron:ntext',
								//'foam_seq_1__stability_ml:ntext',
								//'result_foam_seq_1__stability_ml:ntext',
								//'foam_seq_1__tendency_ml:ntext',
								//'result_foam_seq_1__tendency_ml:ntext',
								//'fuel_dilut_volporc:ntext',
								//'result_fuel_dilut_volporc:ntext',
								//'initial_ph:ntext',
								//'result_initial_ph:ntext',
								//'insolubles_5u:ntext',
								//'result_insolubles_5u:ntext',
								//'k_potassium:ntext',
								//'result_k:ntext',
								//'mcr:ntext',
								//'result_mcr:ntext',
								//'mg_magnesium:ntext',
								//'result_mg:ntext',
								//'mn_manganese:ntext',
								//'result_mn_manganese:ntext',
								//'mo_molybdenum:ntext',
								//'result_mo:ntext',
								//'mpc_delta_e:ntext',
								//'result_mpc_delta_e:ntext',
								//'na_sodium:ntext',
								//'result_na:ntext',
								//'ni_nickel:ntext',
								//'result_ni:ntext',
								//'nitration_ab_cm:ntext',
								//'result_nitration_ab_cm:ntext',
								//'oxidation_ab_cm:ntext',
								//'result_oxidation_ab_cm:ntext',
								//'p__phosphorus:ntext',
								//'result_p__phosphorus:ntext',
								//'p_phosphorus:ntext',
								//'result_p_phosphorus:ntext',
								//'iso_code_4_6_14:ntext',
								//'result_iso_code_4_6_14:ntext',
								//'particle_count__4um:ntext',
								//'result_particle_count__4um:ntext',
								//'particle_count__6um:ntext',
								//'result_particle_count__6um:ntext',
								//'particle_count_14um:ntext',
								//'result_particle_count_14um:ntext',
								//'diluted_iso_code_4_6_14:ntext',
								//'result_diluted_iso_code_4_6_14:ntext',
								//'particle_count_diluted_4um:ntext',
								//'result_particle_count_diluted_4um:ntext',
								//'particle_count_diluted_6um:ntext',
								//'result_particle_count_diluted_6um:ntext',
								//'particle_count_diluted__14um:ntext',
								//'result_particle_count_diluted_14um:ntext',
								//'pb_lead:ntext',
								//'result_pb:ntext',
								//'pm_flash_pt_c:ntext',
								//'result_pm_flash_pt_c:ntext',
								//'pq_index:ntext',
								//'result_pq_index:ntext',
								//'result_product:ntext',
								//'rpvot_min:ntext',
								//'result_rpvot_min:ntext',
								//'ruleramine_porc_vs_new:ntext',
								//'result_ruleramine_porc_vs_new:ntext',
								//'rulerphenol_porc_vs_new:ntext',
								//'result_rulerphenol_porc_vs_new:ntext',
								//'sae_viscosity_grade:ntext',
								//'result_sae_viscosity_grade:ntext',
								//'si_silicon:ntext',
								//'result_si:ntext',
								//'sn_tin:ntext',
								//'result_sn:ntext',
								//'soot_wtporc:ntext',
								//'result_soot_wtporc:ntext',
								//'tan_mg_koh_g:ntext',
								//'result_tan_mg_koh_g:ntext',
								//'tbn_mg_koh_g:ntext',
								//'result_tbn_mg_koh_g:ntext',
								//'tbn_mg_koh_g_2:ntext',
								//'result_tbn_mg_koh_g_2:ntext',
								//'ti_titanium:ntext',
								//'result_ti:ntext',
								//'uc_rating:ntext',
								//'result_uc_rating:ntext',
								//'v_vanadium:ntext',
								//'result_v:ntext',
								//'visca100c_cst:ntext',
								//'result_visca100c_cst:ntext',
								//'visca40c_cst:ntext',
								//'result_visca40c_cst:ntext',
								//'water_hot_plate:ntext',
								//'result_water_hot_plate:ntext',
								//'water_1_vol_porc:ntext',
								//'result_water_volporc:ntext',
								//'water_2volporc:ntext',
								//'result_water_volporc_2:ntext',
								//'water_3volporc:ntext',
								//'result_water_volporc_3:ntext',
								//'water_free_est:ntext',
								//'result_water_free_est:ntext',
								//'zn_zinc:ntext',
								//'result_zn:ntext',
								//'zn_zinc_2:ntext',
								//'result_zn_2:ntext',
								//'soot_wtporc_no_ref:ntext',
								//'result_soot_wtporc_no_ref:ntext',
								//'oxidation_abs_cm_no_ref:ntext',
								//'result_oxidation_abs_cm_no_ref:ntext',
								//'nitration_abs_cm_no_ref:ntext',
								//'result_nitration_abs_cm_no_ref:ntext',
								//'water_abs_cm_no_ref:ntext',
								//'result_water_abs_cm__no_ref:ntext',
								//'aluminum__gr:ntext',
								//'result_aluminum__gr:ntext',
								//'antimony__gr:ntext',
								//'result_antimony__gr:ntext',
								//'appearance__gr:ntext',
								//'result_appearance__gr:ntext',
								//'barium__gr:ntext',
								//'result_barium__gr:ntext',
								//'boron__gr:ntext',
								//'result_boron__gr:ntext',
								//'cadmium__gr:ntext',
								//'result_cadmium__gr:ntext',
								//'calcium__gr:ntext',
								//'result_calcium__gr:ntext',
								//'chromium__gr:ntext',
								//'result_chromium__gr:ntext',
								//'copper__gr:ntext',
								//'result_copper__gr:ntext',
								//'ir_correlation__gr:ntext',
								//'result_ir_correlation__gr:ntext',
								//'ferrous_debris__gr:ntext',
								//'result_ferrous_debris__gr:ntext',
								//'stress_index__gr:ntext',
								//'result_stress_index__gr:ntext',
								//'grease_thief_video:ntext',
								//'result_grease_thief_video:ntext',
								//'iron__gr:ntext',
								//'result_iron__gr:ntext',
								//'lead__gr:ntext',
								//'result_lead__gr:ntext',
								//'magnesium__gr:ntext',
								//'result_magnesium__gr:ntext',
								//'manganese__gr:ntext',
								//'result_manganese__gr:ntext',
								//'molybdenum_gr:ntext',
								//'result_molybdenum_gr:ntext',
								//'nickel_gr:ntext',
								//'result_nickel_gr:ntext',
								//'phosphorus__gr:ntext',
								//'result_phosphorus__gr:ntext',
								//'potassium__gr:ntext',
								//'result_potassium__gr:ntext',
								//'silicon__gr:ntext',
								//'result_silicon__gr:ntext',
								//'silver__grease:ntext',
								//'result_silver__grease:ntext',
								//'sodium__gr:ntext',
								//'result_sodium__gr:ntext',
								//'tin__gr:ntext',
								//'result_tin__gr:ntext',
								//'titanium__gr:ntext',
								//'result_titanium__gr:ntext',
								//'vanadium__gr:ntext',
								//'result_vanadium__gr:ntext',
								//'water__gr:ntext',
								//'result_water__gr:ntext',
								//'zinc__gr:ntext',
								//'result_zinc__gr:ntext',
								//'fuel_dilution__indo:ntext',
								//'result_fuel_dilution__indo:ntext',
								//'tbn__indo:ntext',
								//'result_tbn__indo:ntext',
								//'soot__indo:ntext',
								//'result_soot__indo:ntext',
								//'water__indo:ntext',
								//'result_water__indo:ntext',
								//'oxidation__indo:ntext',
								//'result_oxidation__indo:ntext',
								//'nitration__indo:ntext',
								//'result_nitration__indo:ntext',
								//'boron:ntext',
								//'result_boron:ntext',
								//'barium:ntext',
								//'result_barium:ntext',
								//'calcium:ntext',
								//'result_calcium:ntext',
								//'magnesium:ntext',
								//'result_magnesium:ntext',
								//'lithium_gr:ntext',
								//'result_lithium_gr:ntext',
								//'color_gr:ntext',
								//'result_color_gr:ntext',
								//'chlorine:ntext',
								//'result_chlorine:ntext',
								//'lithium:ntext',
								//'result_lithium:ntext',
								//'antimony:ntext',
								//'result_antimony:ntext',
								//'sulfur:ntext',
								//'result_sulfur:ntext',
								//'insolubles:ntext',
								//'result_insolubles:ntext',
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                ],
							],
						]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript"> 


	function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
			$('#errormasivo').html('<label><b>Error!</b> Se debe seleccionar el archivo con información.</label>');
			$('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}

 
	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="registromuestralubricante" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>
