<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "registro_muestras_lubricante".
 *
 * @property int $id_registro_muestras_lubricante
 * @property string $sample_status
 * @property string $report_status
 * @property string $date_reported
 * @property string $asset_id
 * @property string $unit_id
 * @property string $unit_description
 * @property string $asset_class
 * @property string $position
 * @property string $tested_lubricant
 * @property string $service_level
 * @property string $sample_bottle_id
 * @property string $manufacturer
 * @property string $alt_manufacturer
 * @property string $model
 * @property string $alt_model
 * @property int $model_year
 * @property string $serial_number
 * @property string $account_name
 * @property string $account_id
 * @property string $oil_rating
 * @property string $contamination_rating
 * @property string $equipment_rating
 * @property string $parent_account_name
 * @property string $parent_account_id
 * @property string $erp_account_number
 * @property string $days_since_sampled
 * @property string $date_sampled
 * @property string $date_registered
 * @property string $date_received
 * @property string $country
 * @property string $laboratory
 * @property string $business_lines
 * @property string $fully_qualified
 * @property string $lims_sample_id
 * @property string $schedule
 * @property string $tested_lubricant_id
 * @property string $registered_lubricant
 * @property string $registered_lubricant_id
 * @property string $zone
 * @property string $work_id
 * @property string $sampler
 * @property string $imo_no
 * @property string $service_type
 * @property string $component_type
 * @property string $fuel_type
 * @property string $rpm
 * @property string $cycles
 * @property string $pressure
 * @property string $kw_rating
 * @property string $cylinder_number
 * @property string $target_pc_4
 * @property string $target_pc_6
 * @property string $target_pc_14
 * @property string $equipment_age
 * @property string $equipment_uom
 * @property string $oil_age
 * @property string $oil_age_uom
 * @property string $makeup_volume
 * @property string $makeup_volume_uom
 * @property string $oil_changed
 * @property string $filter_changed
 * @property string $oil_temp_in
 * @property string $oil_temp_out
 * @property string $oil_temp_uom
 * @property string $coolant_temp_in
 * @property string $coolant_temp_out
 * @property string $coolant_temp_uom
 * @property string $reservoir_temp
 * @property string $reservoir_temp_uom
 * @property string $total_engine_hours
 * @property string $hrs_since_last_overhaul
 * @property string $oil_service_hours
 * @property string $used_oil_volume
 * @property string $used_oil_volume_uom
 * @property string $oil_used_in_last_24hrs
 * @property string $oil_used_in_last_24hrs_uom
 * @property string $sulphur_porc
 * @property string $engine_power_at_sampling
 * @property string $date_landed
 * @property string $port_landed
 * @property string $ag_silver
 * @property string $result_ag
 * @property string $air_release_a50_min
 * @property string $result_air_release_a50_min
 * @property string $al_aluminum
 * @property string $result_al
 * @property string $appearance
 * @property string $result_appearance
 * @property string $b_boron
 * @property string $result__b
 * @property string $ba_barium
 * @property string $result_ba
 * @property string $ca_calcium
 * @property string $result_ca
 * @property string $cd_cadmium
 * @property string $result_cd
 * @property string $cl_chlorine_ppm__xray
 * @property string $result_cl_chlorine_ppm__xray
 * @property string $compatibility
 * @property string $result_compatibility
 * @property string $coolant_indicator
 * @property string $result_coolant_indicator
 * @property string $cr_chromium
 * @property string $result_cr
 * @property string $cu_copper
 * @property string $result_cu
 * @property string $dac_porcasphalt
 * @property string $result_dac_porcasphalt
 * @property string $demula54c__min
 * @property string $result_demula54c__min
 * @property string $demula54c_min
 * @property string $result_demula54c_min
 * @property string $demula54c_oilwater_emul_time
 * @property string $result_demula54c_oil_water_emul_time
 * @property string $demulsibility_a54c_timemin
 * @property string $result_demulsibility_a54c_timemin
 * @property string $demulsibility_a54c_oil
 * @property string $result_demulsibility_a54c_oil
 * @property string $demulsibility_a54c_water
 * @property string $result_demulsibility_a54c_water
 * @property string $demulsibility_a54c_emulsion
 * @property string $result_demulsibility_a54c_emulsion
 * @property string $fe_iron
 * @property string $result_fe_iron
 * @property string $foam_seq_1__stability_ml
 * @property string $result_foam_seq_1__stability_ml
 * @property string $foam_seq_1__tendency_ml
 * @property string $result_foam_seq_1__tendency_ml
 * @property string $fuel_dilut_volporc
 * @property string $result_fuel_dilut_volporc
 * @property string $initial_ph
 * @property string $result_initial_ph
 * @property string $insolubles_5u
 * @property string $result_insolubles_5u
 * @property string $k_potassium
 * @property string $result_k
 * @property string $mcr
 * @property string $result_mcr
 * @property string $mg_magnesium
 * @property string $result_mg
 * @property string $mn_manganese
 * @property string $result_mn_manganese
 * @property string $mo_molybdenum
 * @property string $result_mo
 * @property string $mpc_delta_e
 * @property string $result_mpc_delta_e
 * @property string $na_sodium
 * @property string $result_na
 * @property string $ni_nickel
 * @property string $result_ni
 * @property string $nitration_ab_cm
 * @property string $result_nitration_ab_cm
 * @property string $oxidation_ab_cm
 * @property string $result_oxidation_ab_cm
 * @property string $p__phosphorus
 * @property string $result_p__phosphorus
 * @property string $p_phosphorus
 * @property string $result_p_phosphorus
 * @property string $iso_code_4_6_14
 * @property string $result_iso_code_4_6_14
 * @property string $particle_count__4um
 * @property string $result_particle_count__4um
 * @property string $particle_count__6um
 * @property string $result_particle_count__6um
 * @property string $particle_count_14um
 * @property string $result_particle_count_14um
 * @property string $diluted_iso_code_4_6_14
 * @property string $result_diluted_iso_code_4_6_14
 * @property string $particle_count_diluted_4um
 * @property string $result_particle_count_diluted_4um
 * @property string $particle_count_diluted_6um
 * @property string $result_particle_count_diluted_6um
 * @property string $particle_count_diluted__14um
 * @property string $result_particle_count_diluted_14um
 * @property string $pb_lead
 * @property string $result_pb
 * @property string $pm_flash_pt_c
 * @property string $result_pm_flash_pt_c
 * @property string $pq_index
 * @property string $result_pq_index
 * @property string $result_product
 * @property string $rpvot_min
 * @property string $result_rpvot_min
 * @property string $ruleramine_porc_vs_new
 * @property string $result_ruleramine_porc_vs_new
 * @property string $rulerphenol_porc_vs_new
 * @property string $result_rulerphenol_porc_vs_new
 * @property string $sae_viscosity_grade
 * @property string $result_sae_viscosity_grade
 * @property string $si_silicon
 * @property string $result_si
 * @property string $sn_tin
 * @property string $result_sn
 * @property string $soot_wtporc
 * @property string $result_soot_wtporc
 * @property string $tan_mg_koh_g
 * @property string $result_tan_mg_koh_g
 * @property string $tbn_mg_koh_g
 * @property string $result_tbn_mg_koh_g
 * @property string $tbn_mg_koh_g_2
 * @property string $result_tbn_mg_koh_g_2
 * @property string $ti_titanium
 * @property string $result_ti
 * @property string $uc_rating
 * @property string $result_uc_rating
 * @property string $v_vanadium
 * @property string $result_v
 * @property string $visca100c_cst
 * @property string $result_visca100c_cst
 * @property string $visca40c_cst
 * @property string $result_visca40c_cst
 * @property string $water_hot_plate
 * @property string $result_water_hot_plate
 * @property string $water_1_vol_porc
 * @property string $result_water_volporc
 * @property string $water_2volporc
 * @property string $result_water_volporc_2
 * @property string $water_3volporc
 * @property string $result_water_volporc_3
 * @property string $water_free_est
 * @property string $result_water_free_est
 * @property string $zn_zinc
 * @property string $result_zn
 * @property string $zn_zinc_2
 * @property string $result_zn_2
 * @property string $soot_wtporc_no_ref
 * @property string $result_soot_wtporc_no_ref
 * @property string $oxidation_abs_cm_no_ref
 * @property string $result_oxidation_abs_cm_no_ref
 * @property string $nitration_abs_cm_no_ref
 * @property string $result_nitration_abs_cm_no_ref
 * @property string $water_abs_cm_no_ref
 * @property string $result_water_abs_cm__no_ref
 * @property string $aluminum__gr
 * @property string $result_aluminum__gr
 * @property string $antimony__gr
 * @property string $result_antimony__gr
 * @property string $appearance__gr
 * @property string $result_appearance__gr
 * @property string $barium__gr
 * @property string $result_barium__gr
 * @property string $boron__gr
 * @property string $result_boron__gr
 * @property string $cadmium__gr
 * @property string $result_cadmium__gr
 * @property string $calcium__gr
 * @property string $result_calcium__gr
 * @property string $chromium__gr
 * @property string $result_chromium__gr
 * @property string $copper__gr
 * @property string $result_copper__gr
 * @property string $ir_correlation__gr
 * @property string $result_ir_correlation__gr
 * @property string $ferrous_debris__gr
 * @property string $result_ferrous_debris__gr
 * @property string $stress_index__gr
 * @property string $result_stress_index__gr
 * @property string $grease_thief_video
 * @property string $result_grease_thief_video
 * @property string $iron__gr
 * @property string $result_iron__gr
 * @property string $lead__gr
 * @property string $result_lead__gr
 * @property string $magnesium__gr
 * @property string $result_magnesium__gr
 * @property string $manganese__gr
 * @property string $result_manganese__gr
 * @property string $molybdenum_gr
 * @property string $result_molybdenum_gr
 * @property string $nickel_gr
 * @property string $result_nickel_gr
 * @property string $phosphorus__gr
 * @property string $result_phosphorus__gr
 * @property string $potassium__gr
 * @property string $result_potassium__gr
 * @property string $silicon__gr
 * @property string $result_silicon__gr
 * @property string $silver__grease
 * @property string $result_silver__grease
 * @property string $sodium__gr
 * @property string $result_sodium__gr
 * @property string $tin__gr
 * @property string $result_tin__gr
 * @property string $titanium__gr
 * @property string $result_titanium__gr
 * @property string $vanadium__gr
 * @property string $result_vanadium__gr
 * @property string $water__gr
 * @property string $result_water__gr
 * @property string $zinc__gr
 * @property string $result_zinc__gr
 * @property string $fuel_dilution__indo
 * @property string $result_fuel_dilution__indo
 * @property string $tbn__indo
 * @property string $result_tbn__indo
 * @property string $soot__indo
 * @property string $result_soot__indo
 * @property string $water__indo
 * @property string $result_water__indo
 * @property string $oxidation__indo
 * @property string $result_oxidation__indo
 * @property string $nitration__indo
 * @property string $result_nitration__indo
 * @property string $boron
 * @property string $result_boron
 * @property string $barium
 * @property string $result_barium
 * @property string $calcium
 * @property string $result_calcium
 * @property string $magnesium
 * @property string $result_magnesium
 * @property string $lithium_gr
 * @property string $result_lithium_gr
 * @property string $color_gr
 * @property string $result_color_gr
 * @property string $chlorine
 * @property string $result_chlorine
 * @property string $lithium
 * @property string $result_lithium
 * @property string $antimony
 * @property string $result_antimony
 * @property string $sulfur
 * @property string $result_sulfur
 * @property string $insolubles
 * @property string $result_insolubles
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_empresa
 * @property string $fecha_creacion
 */
class RegistroMuestrasLubricante extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registro_muestras_lubricante';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sample_status', 'asset_id', 'date_sampled', 'date_registered', 'date_received', 'lims_sample_id', 'schedule', 'tested_lubricant_id', 'registered_lubricant', 'registered_lubricant_id', 'zone', 'work_id', 'sampler', 'imo_no', 'service_type', 'component_type', 'fuel_type', 'rpm', 'cycles', 'pressure', 'kw_rating', 'cylinder_number', 'target_pc_4', 'target_pc_6', 'target_pc_14', 'equipment_age', 'equipment_uom', 'oil_age', 'oil_age_uom', 'makeup_volume', 'makeup_volume_uom', 'oil_changed', 'filter_changed', 'oil_temp_in', 'oil_temp_out', 'oil_temp_uom', 'coolant_temp_in', 'coolant_temp_out', 'coolant_temp_uom', 'reservoir_temp', 'reservoir_temp_uom', 'total_engine_hours', 'hrs_since_last_overhaul', 'oil_service_hours', 'used_oil_volume', 'used_oil_volume_uom', 'oil_used_in_last_24hrs', 'oil_used_in_last_24hrs_uom', 'sulphur_porc', 'engine_power_at_sampling', 'date_landed', 'port_landed', 'ag_silver', 'result_ag', 'air_release_a50_min', 'result_air_release_a50_min', 'al_aluminum', 'result_al', 'appearance', 'result_appearance', 'b_boron', 'result__b', 'ba_barium', 'result_ba', 'ca_calcium', 'result_ca', 'cd_cadmium', 'result_cd', 'cl_chlorine_ppm__xray', 'result_cl_chlorine_ppm__xray', 'compatibility', 'result_compatibility', 'coolant_indicator', 'result_coolant_indicator', 'cr_chromium', 'result_cr', 'cu_copper', 'result_cu', 'dac_porcasphalt', 'result_dac_porcasphalt', 'demula54c__min', 'result_demula54c__min', 'demula54c_min', 'result_demula54c_min', 'demula54c_oilwater_emul_time', 'result_demula54c_oil_water_emul_time', 'demulsibility_a54c_timemin', 'result_demulsibility_a54c_timemin', 'demulsibility_a54c_oil', 'result_demulsibility_a54c_oil', 'demulsibility_a54c_water', 'result_demulsibility_a54c_water', 'demulsibility_a54c_emulsion', 'result_demulsibility_a54c_emulsion', 'fe_iron', 'result_fe_iron', 'foam_seq_1__stability_ml', 'result_foam_seq_1__stability_ml', 'foam_seq_1__tendency_ml', 'result_foam_seq_1__tendency_ml', 'fuel_dilut_volporc', 'result_fuel_dilut_volporc', 'initial_ph', 'result_initial_ph', 'insolubles_5u', 'result_insolubles_5u', 'k_potassium', 'result_k', 'mcr', 'result_mcr', 'mg_magnesium', 'result_mg', 'mn_manganese', 'result_mn_manganese', 'mo_molybdenum', 'result_mo', 'mpc_delta_e', 'result_mpc_delta_e', 'na_sodium', 'result_na', 'ni_nickel', 'result_ni', 'nitration_ab_cm', 'result_nitration_ab_cm', 'oxidation_ab_cm', 'result_oxidation_ab_cm', 'p__phosphorus', 'result_p__phosphorus', 'p_phosphorus', 'result_p_phosphorus', 'iso_code_4_6_14', 'result_iso_code_4_6_14', 'particle_count__4um', 'result_particle_count__4um', 'particle_count__6um', 'result_particle_count__6um', 'particle_count_14um', 'result_particle_count_14um', 'diluted_iso_code_4_6_14', 'result_diluted_iso_code_4_6_14', 'particle_count_diluted_4um', 'result_particle_count_diluted_4um', 'particle_count_diluted_6um', 'result_particle_count_diluted_6um', 'particle_count_diluted__14um', 'result_particle_count_diluted_14um', 'pb_lead', 'result_pb', 'pm_flash_pt_c', 'result_pm_flash_pt_c', 'pq_index', 'result_pq_index', 'result_product', 'rpvot_min', 'result_rpvot_min', 'ruleramine_porc_vs_new', 'result_ruleramine_porc_vs_new', 'rulerphenol_porc_vs_new', 'result_rulerphenol_porc_vs_new', 'sae_viscosity_grade', 'result_sae_viscosity_grade', 'si_silicon', 'result_si', 'sn_tin', 'result_sn', 'soot_wtporc', 'result_soot_wtporc', 'tan_mg_koh_g', 'result_tan_mg_koh_g', 'tbn_mg_koh_g', 'result_tbn_mg_koh_g', 'tbn_mg_koh_g_2', 'result_tbn_mg_koh_g_2', 'ti_titanium', 'result_ti', 'uc_rating', 'result_uc_rating', 'v_vanadium', 'result_v', 'visca100c_cst', 'result_visca100c_cst', 'visca40c_cst', 'result_visca40c_cst', 'water_hot_plate', 'result_water_hot_plate', 'water_1_vol_porc', 'result_water_volporc', 'water_2volporc', 'result_water_volporc_2', 'water_3volporc', 'result_water_volporc_3', 'water_free_est', 'result_water_free_est', 'zn_zinc', 'result_zn', 'zn_zinc_2', 'result_zn_2', 'soot_wtporc_no_ref', 'result_soot_wtporc_no_ref', 'oxidation_abs_cm_no_ref', 'result_oxidation_abs_cm_no_ref', 'nitration_abs_cm_no_ref', 'result_nitration_abs_cm_no_ref', 'water_abs_cm_no_ref', 'result_water_abs_cm__no_ref', 'aluminum__gr', 'result_aluminum__gr', 'antimony__gr', 'result_antimony__gr', 'appearance__gr', 'result_appearance__gr', 'barium__gr', 'result_barium__gr', 'boron__gr', 'result_boron__gr', 'cadmium__gr', 'result_cadmium__gr', 'calcium__gr', 'result_calcium__gr', 'chromium__gr', 'result_chromium__gr', 'copper__gr', 'result_copper__gr', 'ir_correlation__gr', 'result_ir_correlation__gr', 'ferrous_debris__gr', 'result_ferrous_debris__gr', 'stress_index__gr', 'result_stress_index__gr', 'grease_thief_video', 'result_grease_thief_video', 'iron__gr', 'result_iron__gr', 'lead__gr', 'result_lead__gr', 'magnesium__gr', 'result_magnesium__gr', 'manganese__gr', 'result_manganese__gr', 'molybdenum_gr', 'result_molybdenum_gr', 'nickel_gr', 'result_nickel_gr', 'phosphorus__gr', 'result_phosphorus__gr', 'potassium__gr', 'result_potassium__gr', 'silicon__gr', 'result_silicon__gr', 'silver__grease', 'result_silver__grease', 'sodium__gr', 'result_sodium__gr', 'tin__gr', 'result_tin__gr', 'titanium__gr', 'result_titanium__gr', 'vanadium__gr', 'result_vanadium__gr', 'water__gr', 'result_water__gr', 'zinc__gr', 'result_zinc__gr', 'fuel_dilution__indo', 'result_fuel_dilution__indo', 'tbn__indo', 'result_tbn__indo', 'soot__indo', 'result_soot__indo', 'water__indo', 'result_water__indo', 'oxidation__indo', 'result_oxidation__indo', 'nitration__indo', 'result_nitration__indo', 'boron', 'result_boron', 'barium', 'result_barium', 'calcium', 'result_calcium', 'magnesium', 'result_magnesium', 'lithium_gr', 'result_lithium_gr', 'color_gr', 'result_color_gr', 'chlorine', 'result_chlorine', 'lithium', 'result_lithium', 'antimony', 'result_antimony', 'sulfur', 'result_sulfur', 'insolubles', 'result_insolubles'], 'string'],
            [['date_reported', 'fecha_creacion'], 'safe'],
            [['model_year', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['usuario_id', 'id_empresa'], 'required'],
            [['report_status', 'days_since_sampled'], 'string', 'max' => 10],
            [['unit_id', 'asset_class', 'service_level', 'sample_bottle_id', 'manufacturer', 'alt_manufacturer', 'model', 'alt_model', 'account_name', 'account_id', 'oil_rating', 'contamination_rating', 'equipment_rating', 'parent_account_name', 'parent_account_id', 'erp_account_number', 'country', 'laboratory', 'business_lines'], 'string', 'max' => 50],
            [['unit_description', 'position'], 'string', 'max' => 30],
            [['tested_lubricant', 'serial_number', 'fully_qualified'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_registro_muestras_lubricante' => 'Id Registro Muestras Lubricante',
            'sample_status' => 'Sample Status',
            'report_status' => 'Report Status',
            'date_reported' => 'Date Reported',
            'asset_id' => 'Asset ID',
            'unit_id' => 'Unit ID',
            'unit_description' => 'Unit Description',
            'asset_class' => 'Asset Class',
            'position' => 'Position',
            'tested_lubricant' => 'Tested Lubricant',
            'service_level' => 'Service Level',
            'sample_bottle_id' => 'Sample Bottle ID',
            'manufacturer' => 'Manufacturer',
            'alt_manufacturer' => 'Alt Manufacturer',
            'model' => 'Model',
            'alt_model' => 'Alt Model',
            'model_year' => 'Model Year',
            'serial_number' => 'Serial Number',
            'account_name' => 'Account Name',
            'account_id' => 'Account ID',
            'oil_rating' => 'Oil Rating',
            'contamination_rating' => 'Contamination Rating',
            'equipment_rating' => 'Equipment Rating',
            'parent_account_name' => 'Parent Account Name',
            'parent_account_id' => 'Parent Account ID',
            'erp_account_number' => 'Erp Account Number',
            'days_since_sampled' => 'Days Since Sampled',
            'date_sampled' => 'Date Sampled',
            'date_registered' => 'Date Registered',
            'date_received' => 'Date Received',
            'country' => 'Country',
            'laboratory' => 'Laboratory',
            'business_lines' => 'Business Lines',
            'fully_qualified' => 'Fully Qualified',
            'lims_sample_id' => 'Lims Sample ID',
            'schedule' => 'Schedule',
            'tested_lubricant_id' => 'Tested Lubricant ID',
            'registered_lubricant' => 'Registered Lubricant',
            'registered_lubricant_id' => 'Registered Lubricant ID',
            'zone' => 'Zone',
            'work_id' => 'Work ID',
            'sampler' => 'Sampler',
            'imo_no' => 'Imo No',
            'service_type' => 'Service Type',
            'component_type' => 'Component Type',
            'fuel_type' => 'Fuel Type',
            'rpm' => 'Rpm',
            'cycles' => 'Cycles',
            'pressure' => 'Pressure',
            'kw_rating' => 'Kw Rating',
            'cylinder_number' => 'Cylinder Number',
            'target_pc_4' => 'Target Pc 4',
            'target_pc_6' => 'Target Pc 6',
            'target_pc_14' => 'Target Pc 14',
            'equipment_age' => 'Equipment Age',
            'equipment_uom' => 'Equipment Uom',
            'oil_age' => 'Oil Age',
            'oil_age_uom' => 'Oil Age Uom',
            'makeup_volume' => 'Makeup Volume',
            'makeup_volume_uom' => 'Makeup Volume Uom',
            'oil_changed' => 'Oil Changed',
            'filter_changed' => 'Filter Changed',
            'oil_temp_in' => 'Oil Temp In',
            'oil_temp_out' => 'Oil Temp Out',
            'oil_temp_uom' => 'Oil Temp Uom',
            'coolant_temp_in' => 'Coolant Temp In',
            'coolant_temp_out' => 'Coolant Temp Out',
            'coolant_temp_uom' => 'Coolant Temp Uom',
            'reservoir_temp' => 'Reservoir Temp',
            'reservoir_temp_uom' => 'Reservoir Temp Uom',
            'total_engine_hours' => 'Total Engine Hours',
            'hrs_since_last_overhaul' => 'Hrs Since Last Overhaul',
            'oil_service_hours' => 'Oil Service Hours',
            'used_oil_volume' => 'Used Oil Volume',
            'used_oil_volume_uom' => 'Used Oil Volume Uom',
            'oil_used_in_last_24hrs' => 'Oil Used In Last 24hrs',
            'oil_used_in_last_24hrs_uom' => 'Oil Used In Last 24hrs Uom',
            'sulphur_porc' => 'Sulphur Porc',
            'engine_power_at_sampling' => 'Engine Power At Sampling',
            'date_landed' => 'Date Landed',
            'port_landed' => 'Port Landed',
            'ag_silver' => 'Ag Silver',
            'result_ag' => 'Result Ag',
            'air_release_a50_min' => 'Air Release A50 Min',
            'result_air_release_a50_min' => 'Result Air Release A50 Min',
            'al_aluminum' => 'Al Aluminum',
            'result_al' => 'Result Al',
            'appearance' => 'Appearance',
            'result_appearance' => 'Result Appearance',
            'b_boron' => 'B Boron',
            'result__b' => 'Result  B',
            'ba_barium' => 'Ba Barium',
            'result_ba' => 'Result Ba',
            'ca_calcium' => 'Ca Calcium',
            'result_ca' => 'Result Ca',
            'cd_cadmium' => 'Cd Cadmium',
            'result_cd' => 'Result Cd',
            'cl_chlorine_ppm__xray' => 'Cl Chlorine Ppm  Xray',
            'result_cl_chlorine_ppm__xray' => 'Result Cl Chlorine Ppm  Xray',
            'compatibility' => 'Compatibility',
            'result_compatibility' => 'Result Compatibility',
            'coolant_indicator' => 'Coolant Indicator',
            'result_coolant_indicator' => 'Result Coolant Indicator',
            'cr_chromium' => 'Cr Chromium',
            'result_cr' => 'Result Cr',
            'cu_copper' => 'Cu Copper',
            'result_cu' => 'Result Cu',
            'dac_porcasphalt' => 'Dac Porcasphalt',
            'result_dac_porcasphalt' => 'Result Dac Porcasphalt',
            'demula54c__min' => 'Demula54c  Min',
            'result_demula54c__min' => 'Result Demula54c  Min',
            'demula54c_min' => 'Demula54c Min',
            'result_demula54c_min' => 'Result Demula54c Min',
            'demula54c_oilwater_emul_time' => 'Demula54c Oilwater Emul Time',
            'result_demula54c_oil_water_emul_time' => 'Result Demula54c Oil Water Emul Time',
            'demulsibility_a54c_timemin' => 'Demulsibility A54c Timemin',
            'result_demulsibility_a54c_timemin' => 'Result Demulsibility A54c Timemin',
            'demulsibility_a54c_oil' => 'Demulsibility A54c Oil',
            'result_demulsibility_a54c_oil' => 'Result Demulsibility A54c Oil',
            'demulsibility_a54c_water' => 'Demulsibility A54c Water',
            'result_demulsibility_a54c_water' => 'Result Demulsibility A54c Water',
            'demulsibility_a54c_emulsion' => 'Demulsibility A54c Emulsion',
            'result_demulsibility_a54c_emulsion' => 'Result Demulsibility A54c Emulsion',
            'fe_iron' => 'Fe Iron',
            'result_fe_iron' => 'Result Fe Iron',
            'foam_seq_1__stability_ml' => 'Foam Seq 1  Stability Ml',
            'result_foam_seq_1__stability_ml' => 'Result Foam Seq 1  Stability Ml',
            'foam_seq_1__tendency_ml' => 'Foam Seq 1  Tendency Ml',
            'result_foam_seq_1__tendency_ml' => 'Result Foam Seq 1  Tendency Ml',
            'fuel_dilut_volporc' => 'Fuel Dilut Volporc',
            'result_fuel_dilut_volporc' => 'Result Fuel Dilut Volporc',
            'initial_ph' => 'Initial Ph',
            'result_initial_ph' => 'Result Initial Ph',
            'insolubles_5u' => 'Insolubles 5u',
            'result_insolubles_5u' => 'Result Insolubles 5u',
            'k_potassium' => 'K Potassium',
            'result_k' => 'Result K',
            'mcr' => 'Mcr',
            'result_mcr' => 'Result Mcr',
            'mg_magnesium' => 'Mg Magnesium',
            'result_mg' => 'Result Mg',
            'mn_manganese' => 'Mn Manganese',
            'result_mn_manganese' => 'Result Mn Manganese',
            'mo_molybdenum' => 'Mo Molybdenum',
            'result_mo' => 'Result Mo',
            'mpc_delta_e' => 'Mpc Delta E',
            'result_mpc_delta_e' => 'Result Mpc Delta E',
            'na_sodium' => 'Na Sodium',
            'result_na' => 'Result Na',
            'ni_nickel' => 'Ni Nickel',
            'result_ni' => 'Result Ni',
            'nitration_ab_cm' => 'Nitration Ab Cm',
            'result_nitration_ab_cm' => 'Result Nitration Ab Cm',
            'oxidation_ab_cm' => 'Oxidation Ab Cm',
            'result_oxidation_ab_cm' => 'Result Oxidation Ab Cm',
            'p__phosphorus' => 'P  Phosphorus',
            'result_p__phosphorus' => 'Result P  Phosphorus',
            'p_phosphorus' => 'P Phosphorus',
            'result_p_phosphorus' => 'Result P Phosphorus',
            'iso_code_4_6_14' => 'Iso Code 4 6 14',
            'result_iso_code_4_6_14' => 'Result Iso Code 4 6 14',
            'particle_count__4um' => 'Particle Count  4um',
            'result_particle_count__4um' => 'Result Particle Count  4um',
            'particle_count__6um' => 'Particle Count  6um',
            'result_particle_count__6um' => 'Result Particle Count  6um',
            'particle_count_14um' => 'Particle Count 14um',
            'result_particle_count_14um' => 'Result Particle Count 14um',
            'diluted_iso_code_4_6_14' => 'Diluted Iso Code 4 6 14',
            'result_diluted_iso_code_4_6_14' => 'Result Diluted Iso Code 4 6 14',
            'particle_count_diluted_4um' => 'Particle Count Diluted 4um',
            'result_particle_count_diluted_4um' => 'Result Particle Count Diluted 4um',
            'particle_count_diluted_6um' => 'Particle Count Diluted 6um',
            'result_particle_count_diluted_6um' => 'Result Particle Count Diluted 6um',
            'particle_count_diluted__14um' => 'Particle Count Diluted  14um',
            'result_particle_count_diluted_14um' => 'Result Particle Count Diluted 14um',
            'pb_lead' => 'Pb Lead',
            'result_pb' => 'Result Pb',
            'pm_flash_pt_c' => 'Pm Flash Pt C',
            'result_pm_flash_pt_c' => 'Result Pm Flash Pt C',
            'pq_index' => 'Pq Index',
            'result_pq_index' => 'Result Pq Index',
            'result_product' => 'Result Product',
            'rpvot_min' => 'Rpvot Min',
            'result_rpvot_min' => 'Result Rpvot Min',
            'ruleramine_porc_vs_new' => 'Ruleramine Porc Vs New',
            'result_ruleramine_porc_vs_new' => 'Result Ruleramine Porc Vs New',
            'rulerphenol_porc_vs_new' => 'Rulerphenol Porc Vs New',
            'result_rulerphenol_porc_vs_new' => 'Result Rulerphenol Porc Vs New',
            'sae_viscosity_grade' => 'Sae Viscosity Grade',
            'result_sae_viscosity_grade' => 'Result Sae Viscosity Grade',
            'si_silicon' => 'Si Silicon',
            'result_si' => 'Result Si',
            'sn_tin' => 'Sn Tin',
            'result_sn' => 'Result Sn',
            'soot_wtporc' => 'Soot Wtporc',
            'result_soot_wtporc' => 'Result Soot Wtporc',
            'tan_mg_koh_g' => 'Tan Mg Koh G',
            'result_tan_mg_koh_g' => 'Result Tan Mg Koh G',
            'tbn_mg_koh_g' => 'Tbn Mg Koh G',
            'result_tbn_mg_koh_g' => 'Result Tbn Mg Koh G',
            'tbn_mg_koh_g_2' => 'Tbn Mg Koh G 2',
            'result_tbn_mg_koh_g_2' => 'Result Tbn Mg Koh G 2',
            'ti_titanium' => 'Ti Titanium',
            'result_ti' => 'Result Ti',
            'uc_rating' => 'Uc Rating',
            'result_uc_rating' => 'Result Uc Rating',
            'v_vanadium' => 'V Vanadium',
            'result_v' => 'Result V',
            'visca100c_cst' => 'Visca100c Cst',
            'result_visca100c_cst' => 'Result Visca100c Cst',
            'visca40c_cst' => 'Visca40c Cst',
            'result_visca40c_cst' => 'Result Visca40c Cst',
            'water_hot_plate' => 'Water Hot Plate',
            'result_water_hot_plate' => 'Result Water Hot Plate',
            'water_1_vol_porc' => 'Water 1 Vol Porc',
            'result_water_volporc' => 'Result Water Volporc',
            'water_2volporc' => 'Water 2volporc',
            'result_water_volporc_2' => 'Result Water Volporc 2',
            'water_3volporc' => 'Water 3volporc',
            'result_water_volporc_3' => 'Result Water Volporc 3',
            'water_free_est' => 'Water Free Est',
            'result_water_free_est' => 'Result Water Free Est',
            'zn_zinc' => 'Zn Zinc',
            'result_zn' => 'Result Zn',
            'zn_zinc_2' => 'Zn Zinc 2',
            'result_zn_2' => 'Result Zn 2',
            'soot_wtporc_no_ref' => 'Soot Wtporc No Ref',
            'result_soot_wtporc_no_ref' => 'Result Soot Wtporc No Ref',
            'oxidation_abs_cm_no_ref' => 'Oxidation Abs Cm No Ref',
            'result_oxidation_abs_cm_no_ref' => 'Result Oxidation Abs Cm No Ref',
            'nitration_abs_cm_no_ref' => 'Nitration Abs Cm No Ref',
            'result_nitration_abs_cm_no_ref' => 'Result Nitration Abs Cm No Ref',
            'water_abs_cm_no_ref' => 'Water Abs Cm No Ref',
            'result_water_abs_cm__no_ref' => 'Result Water Abs Cm  No Ref',
            'aluminum__gr' => 'Aluminum  Gr',
            'result_aluminum__gr' => 'Result Aluminum  Gr',
            'antimony__gr' => 'Antimony  Gr',
            'result_antimony__gr' => 'Result Antimony  Gr',
            'appearance__gr' => 'Appearance  Gr',
            'result_appearance__gr' => 'Result Appearance  Gr',
            'barium__gr' => 'Barium  Gr',
            'result_barium__gr' => 'Result Barium  Gr',
            'boron__gr' => 'Boron  Gr',
            'result_boron__gr' => 'Result Boron  Gr',
            'cadmium__gr' => 'Cadmium  Gr',
            'result_cadmium__gr' => 'Result Cadmium  Gr',
            'calcium__gr' => 'Calcium  Gr',
            'result_calcium__gr' => 'Result Calcium  Gr',
            'chromium__gr' => 'Chromium  Gr',
            'result_chromium__gr' => 'Result Chromium  Gr',
            'copper__gr' => 'Copper  Gr',
            'result_copper__gr' => 'Result Copper  Gr',
            'ir_correlation__gr' => 'Ir Correlation  Gr',
            'result_ir_correlation__gr' => 'Result Ir Correlation  Gr',
            'ferrous_debris__gr' => 'Ferrous Debris  Gr',
            'result_ferrous_debris__gr' => 'Result Ferrous Debris  Gr',
            'stress_index__gr' => 'Stress Index  Gr',
            'result_stress_index__gr' => 'Result Stress Index  Gr',
            'grease_thief_video' => 'Grease Thief Video',
            'result_grease_thief_video' => 'Result Grease Thief Video',
            'iron__gr' => 'Iron  Gr',
            'result_iron__gr' => 'Result Iron  Gr',
            'lead__gr' => 'Lead  Gr',
            'result_lead__gr' => 'Result Lead  Gr',
            'magnesium__gr' => 'Magnesium  Gr',
            'result_magnesium__gr' => 'Result Magnesium  Gr',
            'manganese__gr' => 'Manganese  Gr',
            'result_manganese__gr' => 'Result Manganese  Gr',
            'molybdenum_gr' => 'Molybdenum Gr',
            'result_molybdenum_gr' => 'Result Molybdenum Gr',
            'nickel_gr' => 'Nickel Gr',
            'result_nickel_gr' => 'Result Nickel Gr',
            'phosphorus__gr' => 'Phosphorus  Gr',
            'result_phosphorus__gr' => 'Result Phosphorus  Gr',
            'potassium__gr' => 'Potassium  Gr',
            'result_potassium__gr' => 'Result Potassium  Gr',
            'silicon__gr' => 'Silicon  Gr',
            'result_silicon__gr' => 'Result Silicon  Gr',
            'silver__grease' => 'Silver  Grease',
            'result_silver__grease' => 'Result Silver  Grease',
            'sodium__gr' => 'Sodium  Gr',
            'result_sodium__gr' => 'Result Sodium  Gr',
            'tin__gr' => 'Tin  Gr',
            'result_tin__gr' => 'Result Tin  Gr',
            'titanium__gr' => 'Titanium  Gr',
            'result_titanium__gr' => 'Result Titanium  Gr',
            'vanadium__gr' => 'Vanadium  Gr',
            'result_vanadium__gr' => 'Result Vanadium  Gr',
            'water__gr' => 'Water  Gr',
            'result_water__gr' => 'Result Water  Gr',
            'zinc__gr' => 'Zinc  Gr',
            'result_zinc__gr' => 'Result Zinc  Gr',
            'fuel_dilution__indo' => 'Fuel Dilution  Indo',
            'result_fuel_dilution__indo' => 'Result Fuel Dilution  Indo',
            'tbn__indo' => 'Tbn  Indo',
            'result_tbn__indo' => 'Result Tbn  Indo',
            'soot__indo' => 'Soot  Indo',
            'result_soot__indo' => 'Result Soot  Indo',
            'water__indo' => 'Water  Indo',
            'result_water__indo' => 'Result Water  Indo',
            'oxidation__indo' => 'Oxidation  Indo',
            'result_oxidation__indo' => 'Result Oxidation  Indo',
            'nitration__indo' => 'Nitration  Indo',
            'result_nitration__indo' => 'Result Nitration  Indo',
            'boron' => 'Boron',
            'result_boron' => 'Result Boron',
            'barium' => 'Barium',
            'result_barium' => 'Result Barium',
            'calcium' => 'Calcium',
            'result_calcium' => 'Result Calcium',
            'magnesium' => 'Magnesium',
            'result_magnesium' => 'Result Magnesium',
            'lithium_gr' => 'Lithium Gr',
            'result_lithium_gr' => 'Result Lithium Gr',
            'color_gr' => 'Color Gr',
            'result_color_gr' => 'Result Color Gr',
            'chlorine' => 'Chlorine',
            'result_chlorine' => 'Result Chlorine',
            'lithium' => 'Lithium',
            'result_lithium' => 'Result Lithium',
            'antimony' => 'Antimony',
            'result_antimony' => 'Result Antimony',
            'sulfur' => 'Sulfur',
            'result_sulfur' => 'Result Sulfur',
            'insolubles' => 'Insolubles',
            'result_insolubles' => 'Result Insolubles',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
            'fecha_creacion' => 'Fecha Creacion',
        ];
    }
}
