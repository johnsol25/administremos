<?php

namespace app\controllers;

use Yii;
use app\models\RegistroMuestrasLubricante;
use app\models\RegistroMuestrasLubricanteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;

/**
 * RegistromuestraslubricanteController implements the CRUD actions for RegistroMuestrasLubricante model.
 */
class RegistromuestraslubricanteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function verificarAcceso(){
        if(!isset(Yii::$app->user->identity)){
            return 1;
        }

        $objeto = Yii::$app->user->identity->menu;//echo "<pre>";print_r($objeto);die;
        //Se quita posiciones que no son opciones. Ejemplo logo
        foreach($objeto as $key => $valor) {
            if(!is_array($valor))
                unset($objeto[$key]);
        }

        $respuesta = (new Users)->verificar_accesos_opciones_user($objeto);
        if(!$respuesta){
            return 2;
        }

        return $respuesta;
    }

    private function consultaPermisos($id_elemento, $id_modulo){
        // echo "id_elemento ".$id_elemento.' '."id_modulo ".$id_modulo;die;
		Yii::$app->params['modulo_seleccionado'] = $id_elemento;
		Yii::$app->params['menu_seleccionado'] = $id_modulo;
		
        // echo "<pre>";print_r(Yii::$app->user->identity->menu[$id_elemento]);
        if(!isset(Yii::$app->user->identity->menu[$id_elemento])){
            return false;
        }
        $array = Yii::$app->user->identity->menu[$id_elemento];
        $keys = array();
        foreach ($array['opciones'] as $key => $cur_value) {
           if($key == $id_modulo){
                $permisos = $array['opciones'][$key]['permisos'];
           }

			$count = count($cur_value['opciones'] ?? []);
            if($count > 0) {
                foreach ($cur_value['opciones'] as $key1 => $value) {
					$count = count($value['opciones'] ?? []);
					if($count > 0){
						foreach ($value['opciones'] as $key2 => $value2) {
							if($key2 == $id_modulo){
								$permisos = $value['opciones'][$key2]['permisos'];
							}
						}
					}else{
						if($key1 == $id_modulo){
							$permisos = $cur_value['opciones'][$key1]['permisos'];
						}
					}
                }
            }
        }

        // echo "<pre>permisos : ";print_r($permisos);die;
        if(!isset($permisos) || empty($permisos)){
            return false;
        }
        return $permisos;
    }
    /**
     * Lists all RegistroMuestrasLubricante models.
     * @return mixed
     */
    public function actionIndex()
    {
        try {
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

		   if($respuesta == 2){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
				]);
			}

			//Se consulta id_modulo porque esta en otro controlador
			foreach (Yii::$app->user->identity->menu as $key => $value) {
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			// Cargue masivo registros
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 11;
				$array_errores_archivo = [];
				if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
					return $this->render('error-cargue_archivo', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => "TIPO DE ARCHIVO NO PERMITIDO",
					]);
				}
				// https://github.com/moonlandsoft/yii2-phpexcel
				$config = [];
				$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				// echo "<pre>";print_r($info); die;

				if(!isset($info)) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS UNA HOJA CON INFORMACIÓN (REGISTROS)";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				if(!$info[0]) {
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA REGISTROS DEBE TENER INFORMACIÓN";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue inspecciones activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}
				
				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja1 = 326;
				foreach($info AS $key => $data){
					$i=1;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas_hoja1){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}

				foreach($array_data AS $valores){
					
					$partes_fecha = explode('-', $valores[3]);
					if($valores[3] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha date_reported <em class = "text-danger"><u>'.$valores[3].' en la hoja "registros" debe tener el formato (YYYY-MM-DD).';
					}

					// echo "<pre>";print_r($array_errores_archivo); die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo inspecciones activos',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

// echo "<pre>";print_r($valores);die;
					$registro = new RegistroMuestrasLubricante();
					$registro->sample_status = $valores[1];
					$registro->report_status = $valores[2];
					$registro->date_reported = $valores[3];
					$registro->asset_id = $valores[4];
					$registro->unit_id = $valores[5];
					$registro->unit_description = $valores[6];
					$registro->asset_class = $valores[7];
					$registro->position = $valores[8];
					$registro->tested_lubricant = $valores[9];
					$registro->service_level = $valores[10];
					$registro->sample_bottle_id = $valores[11];
					$registro->manufacturer = $valores[12];
					$registro->alt_manufacturer = $valores[13];
					$registro->model = $valores[14];
					$registro->alt_model = $valores[15];
					$registro->model_year = $valores[16];
					$registro->serial_number = $valores[17];
					$registro->account_name = $valores[18];
					$registro->account_id = $valores[19];
					$registro->oil_rating = $valores[20];
					$registro->contamination_rating = $valores[21];
					$registro->equipment_rating = $valores[22];
					$registro->parent_account_name = $valores[23];
					$registro->parent_account_id = $valores[24];
					$registro->erp_account_number = $valores[25];
					$registro->days_since_sampled = $valores[26];
					$registro->date_sampled = $valores[27];
					$registro->date_registered = $valores[28];
					$registro->date_received = $valores[29];
					$registro->country = $valores[30];
					$registro->laboratory = $valores[31];
					$registro->business_lines = $valores[32];
					$registro->fully_qualified = $valores[33];
					$registro->lims_sample_id = $valores[34];
					$registro->schedule = $valores[35];
					$registro->tested_lubricant_id = $valores[36];
					$registro->registered_lubricant = $valores[37];
					$registro->registered_lubricant_id = $valores[38];
					$registro->zone = $valores[39];
					$registro->work_id = $valores[40];
					$registro->sampler = $valores[41];
					$registro->imo_no = $valores[42];
					$registro->service_type = $valores[43];
					$registro->component_type = $valores[44];
					$registro->fuel_type = $valores[45];
					$registro->rpm = $valores[46];
					$registro->cycles = $valores[47];
					$registro->pressure = $valores[48];
					$registro->kw_rating = $valores[49];
					$registro->cylinder_number = $valores[50];
					$registro->target_pc_4 = $valores[51];
					$registro->target_pc_6 = $valores[52];
					$registro->target_pc_14 = $valores[53];
					$registro->equipment_age = $valores[54];
					$registro->equipment_uom = $valores[55];
					$registro->oil_age = $valores[56];
					$registro->oil_age_uom = $valores[57];
					$registro->makeup_volume = $valores[58];
					$registro->makeup_volume_uom = $valores[59];
					$registro->oil_changed = $valores[60];
					$registro->filter_changed = $valores[61];
					$registro->oil_temp_in = $valores[62];
					$registro->oil_temp_out = $valores[63];
					$registro->oil_temp_uom = $valores[64];
					$registro->coolant_temp_in = $valores[65];
					$registro->coolant_temp_out = $valores[66];
					$registro->coolant_temp_uom = $valores[67];
					$registro->reservoir_temp = $valores[68];
					$registro->reservoir_temp_uom = $valores[69];
					$registro->total_engine_hours = $valores[70];
					$registro->hrs_since_last_overhaul = $valores[71];
					$registro->oil_service_hours = $valores[72];
					$registro->used_oil_volume = $valores[73];
					$registro->used_oil_volume_uom = $valores[74];
					$registro->oil_used_in_last_24hrs = $valores[75];
					$registro->oil_used_in_last_24hrs_uom = $valores[76];
					$registro->sulphur_porc = $valores[77];
					$registro->engine_power_at_sampling = $valores[78];
					$registro->date_landed = $valores[79];
					$registro->port_landed = $valores[80];
					$registro->ag_silver = $valores[81];
					$registro->result_ag = $valores[82];
					$registro->air_release_a50_min = $valores[83];
					$registro->result_air_release_a50_min = $valores[84];
					$registro->al_aluminum = $valores[85];
					$registro->result_al = $valores[86];
					$registro->appearance = $valores[87];
					$registro->result_appearance = $valores[88];
					$registro->b_boron = $valores[89];
					$registro->result__b = $valores[90];
					$registro->ba_barium = $valores[91];
					$registro->result_ba = $valores[92];
					$registro->ca_calcium = $valores[93];
					$registro->result_ca = $valores[94];
					$registro->cd_cadmium = $valores[95];
					$registro->result_cd = $valores[96];
					$registro->cl_chlorine_ppm__xray = $valores[97];
					$registro->result_cl_chlorine_ppm__xray = $valores[98];
					$registro->compatibility = $valores[99];
					$registro->result_compatibility = $valores[100];
					$registro->coolant_indicator = $valores[101];
					$registro->result_coolant_indicator = $valores[102];
					$registro->cr_chromium = $valores[103];
					$registro->result_cr = $valores[104];
					$registro->cu_copper = $valores[105];
					$registro->result_cu = $valores[106];
					$registro->dac_porcasphalt = $valores[107];
					$registro->result_dac_porcasphalt = $valores[108];
					$registro->demula54c__min = $valores[109];
					$registro->result_demula54c__min = $valores[110];
					$registro->demula54c_min = $valores[111];
					$registro->result_demula54c_min = $valores[112];
					$registro->demula54c_oilwater_emul_time = $valores[113];
					$registro->result_demula54c_oil_water_emul_time = $valores[114];
					$registro->demulsibility_a54c_timemin = $valores[115];
					$registro->result_demulsibility_a54c_timemin = $valores[116];
					$registro->demulsibility_a54c_oil = $valores[117];
					$registro->result_demulsibility_a54c_oil = $valores[118];
					$registro->demulsibility_a54c_water = $valores[119];
					$registro->result_demulsibility_a54c_water = $valores[120];
					$registro->demulsibility_a54c_emulsion = $valores[121];
					$registro->result_demulsibility_a54c_emulsion = $valores[122];
					$registro->fe_iron = $valores[123];
					$registro->result_fe_iron = $valores[124];
					$registro->foam_seq_1__stability_ml = $valores[125];
					$registro->result_foam_seq_1__stability_ml = $valores[126];
					$registro->foam_seq_1__tendency_ml = $valores[127];
					$registro->result_foam_seq_1__tendency_ml = $valores[128];
					$registro->fuel_dilut_volporc = $valores[129];
					$registro->result_fuel_dilut_volporc = $valores[130];
					$registro->initial_ph = $valores[131];
					$registro->result_initial_ph = $valores[132];
					$registro->insolubles_5u = $valores[133];
					$registro->result_insolubles_5u = $valores[134];
					$registro->k_potassium = $valores[135];
					$registro->result_k = $valores[136];
					$registro->mcr = $valores[137];
					$registro->result_mcr = $valores[138];
					$registro->mg_magnesium = $valores[139];
					$registro->result_mg = $valores[140];
					$registro->mn_manganese = $valores[141];
					$registro->result_mn_manganese = $valores[142];
					$registro->mo_molybdenum = $valores[143];
					$registro->result_mo = $valores[144];
					$registro->mpc_delta_e = $valores[145];
					$registro->result_mpc_delta_e = $valores[146];
					$registro->na_sodium = $valores[147];
					$registro->result_na = $valores[148];
					$registro->ni_nickel = $valores[149];
					$registro->result_ni = $valores[150];
					$registro->nitration_ab_cm = $valores[151];
					$registro->result_nitration_ab_cm = $valores[152];
					$registro->oxidation_ab_cm = $valores[153];
					$registro->result_oxidation_ab_cm = $valores[154];
					$registro->p__phosphorus = $valores[155];
					$registro->result_p__phosphorus = $valores[156];
					$registro->p_phosphorus = $valores[157];
					$registro->result_p_phosphorus = $valores[158];
					$registro->iso_code_4_6_14 = $valores[159];
					$registro->result_iso_code_4_6_14 = $valores[160];
					$registro->particle_count__4um = $valores[161];
					$registro->result_particle_count__4um = $valores[162];
					$registro->particle_count__6um = $valores[163];
					$registro->result_particle_count__6um = $valores[164];
					$registro->particle_count_14um = $valores[165];
					$registro->result_particle_count_14um = $valores[166];
					$registro->diluted_iso_code_4_6_14 = $valores[167];
					$registro->result_diluted_iso_code_4_6_14 = $valores[168];
					$registro->particle_count_diluted_4um = $valores[169];
					$registro->result_particle_count_diluted_4um = $valores[170];
					$registro->particle_count_diluted_6um = $valores[171];
					$registro->result_particle_count_diluted_6um = $valores[172];
					$registro->particle_count_diluted__14um = $valores[173];
					$registro->result_particle_count_diluted_14um = $valores[174];
					$registro->pb_lead = $valores[175];
					$registro->result_pb = $valores[176];
					$registro->pm_flash_pt_c = $valores[177];
					$registro->result_pm_flash_pt_c = $valores[178];
					$registro->pq_index = $valores[179];
					$registro->result_pq_index = $valores[180];
					$registro->result_product = $valores[181];
					$registro->rpvot_min = $valores[182];
					$registro->result_rpvot_min = $valores[183];
					$registro->ruleramine_porc_vs_new = $valores[184];
					$registro->result_ruleramine_porc_vs_new = $valores[185];
					$registro->rulerphenol_porc_vs_new = $valores[186];
					$registro->result_rulerphenol_porc_vs_new = $valores[187];
					$registro->sae_viscosity_grade = $valores[188];
					$registro->result_sae_viscosity_grade = $valores[189];
					$registro->si_silicon = $valores[190];
					$registro->result_si = $valores[191];
					$registro->sn_tin = $valores[192];
					$registro->result_sn = $valores[193];
					$registro->soot_wtporc = $valores[194];
					$registro->result_soot_wtporc = $valores[195];
					$registro->tan_mg_koh_g = $valores[196];
					$registro->result_tan_mg_koh_g = $valores[197];
					$registro->tbn_mg_koh_g = $valores[198];
					$registro->result_tbn_mg_koh_g = $valores[199];
					$registro->tbn_mg_koh_g_2 = $valores[200];
					$registro->result_tbn_mg_koh_g_2 = $valores[201];
					$registro->ti_titanium = $valores[202];
					$registro->result_ti = $valores[203];
					$registro->uc_rating = $valores[204];
					$registro->result_uc_rating = $valores[205];
					$registro->v_vanadium = $valores[206];
					$registro->result_v = $valores[207];
					$registro->visca100c_cst = $valores[208];
					$registro->result_visca100c_cst = $valores[209];
					$registro->visca40c_cst = $valores[210];
					$registro->result_visca40c_cst = $valores[211];
					$registro->water_hot_plate = $valores[212];
					$registro->result_water_hot_plate = $valores[213];
					$registro->water_1_vol_porc = $valores[214];
					$registro->result_water_volporc = $valores[215];
					$registro->water_2volporc = $valores[216];
					$registro->result_water_volporc_2 = $valores[217];
					$registro->water_3volporc = $valores[218];
					$registro->result_water_volporc_3 = $valores[219];
					$registro->water_free_est = $valores[220];
					$registro->result_water_free_est = $valores[221];
					$registro->zn_zinc = $valores[222];
					$registro->result_zn = $valores[223];
					$registro->zn_zinc_2 = $valores[224];
					$registro->result_zn_2 = $valores[225];
					$registro->soot_wtporc_no_ref = $valores[226];
					$registro->result_soot_wtporc_no_ref = $valores[227];
					$registro->oxidation_abs_cm_no_ref = $valores[228];
					$registro->result_oxidation_abs_cm_no_ref = $valores[229];
					$registro->nitration_abs_cm_no_ref = $valores[230];
					$registro->result_nitration_abs_cm_no_ref = $valores[231];
					$registro->water_abs_cm_no_ref = $valores[232];
					$registro->result_water_abs_cm__no_ref = $valores[233];
					$registro->aluminum__gr = $valores[234];
					$registro->result_aluminum__gr = $valores[235];
					$registro->antimony__gr = $valores[236];
					$registro->result_antimony__gr = $valores[237];
					$registro->appearance__gr = $valores[238];
					$registro->result_appearance__gr = $valores[239];
					$registro->barium__gr = $valores[240];
					$registro->result_barium__gr = $valores[241];
					$registro->boron__gr = $valores[242];
					$registro->result_boron__gr = $valores[243];
					$registro->cadmium__gr = $valores[244];
					$registro->result_cadmium__gr = $valores[245];
					$registro->calcium__gr = $valores[246];
					$registro->result_calcium__gr = $valores[247];
					$registro->chromium__gr = $valores[2408];
					$registro->result_chromium__gr = $valores[249];
					$registro->copper__gr = $valores[250];
					$registro->result_copper__gr = $valores[251];
					$registro->ir_correlation__gr = $valores[252];
					$registro->result_ir_correlation__gr = $valores[253];
					$registro->ferrous_debris__gr = $valores[254];
					$registro->result_ferrous_debris__gr = $valores[255];
					$registro->stress_index__gr = $valores[256];
					$registro->result_stress_index__gr = $valores[257];
					$registro->grease_thief_video = $valores[258];
					$registro->result_grease_thief_video = $valores[259];
					$registro->iron__gr = $valores[260];
					$registro->result_iron__gr = $valores[261];
					$registro->lead__gr = $valores[262];
					$registro->result_lead__gr = $valores[263];
					$registro->magnesium__gr = $valores[264];
					$registro->result_magnesium__gr = $valores[265];
					$registro->manganese__gr = $valores[266];
					$registro->result_manganese__gr = $valores[267];
					$registro->molybdenum_gr = $valores[268];
					$registro->result_molybdenum_gr = $valores[269];
					$registro->nickel_gr = $valores[270];
					$registro->result_nickel_gr = $valores[271];
					$registro->phosphorus__gr = $valores[272];
					$registro->result_phosphorus__gr = $valores[273];
					$registro->potassium__gr = $valores[274];
					$registro->result_potassium__gr = $valores[275];
					$registro->silicon__gr = $valores[276];
					$registro->result_silicon__gr = $valores[277];
					$registro->silver__grease = $valores[278];
					$registro->result_silver__grease = $valores[279];
					$registro->sodium__gr = $valores[280];
					$registro->result_sodium__gr = $valores[281];
					$registro->tin__gr = $valores[282];
					$registro->result_tin__gr = $valores[283];
					$registro->titanium__gr = $valores[284];
					$registro->result_titanium__gr = $valores[285];
					$registro->vanadium__gr = $valores[286];
					$registro->result_vanadium__gr = $valores[287];
					$registro->water__gr = $valores[288];
					$registro->result_water__gr = $valores[289];
					$registro->zinc__gr = $valores[290];
					$registro->result_zinc__gr = $valores[291];
					$registro->fuel_dilution__indo = $valores[292];
					$registro->result_fuel_dilution__indo = $valores[293];
					$registro->tbn__indo = $valores[294];
					$registro->result_tbn__indo = $valores[295];
					$registro->soot__indo = $valores[296];
					$registro->result_soot__indo = $valores[297];
					$registro->water__indo = $valores[298];
					$registro->result_water__indo = $valores[299];
					$registro->oxidation__indo = $valores[300];
					$registro->result_oxidation__indo = $valores[301];
					$registro->nitration__indo = $valores[302];
					$registro->result_nitration__indo = $valores[303];
					$registro->boron = $valores[304];
					$registro->result_boron = $valores[305];
					$registro->barium = $valores[306];
					$registro->result_barium = $valores[307];
					$registro->calcium = $valores[308];
					$registro->result_calcium = $valores[309];
					$registro->magnesium = $valores[310];
					$registro->result_magnesium = $valores[311];
					$registro->lithium_gr = $valores[312];
					$registro->result_lithium_gr = $valores[313];
					$registro->color_gr = $valores[314];
					$registro->result_color_gr = $valores[315];
					$registro->chlorine = $valores[316];
					$registro->result_chlorine = $valores[317];
					$registro->lithium = $valores[318];
					$registro->result_lithium = $valores[319];
					$registro->antimony = $valores[320];
					$registro->result_antimony = $valores[321];
					$registro->sulfur = $valores[322];
					$registro->result_sulfur = $valores[323];
					$registro->insolubles = $valores[324];
					$registro->result_insolubles = $valores[325];
					$registro->usuario_id = Yii::$app->user->id;
					$registro->activate = 1;
					$registro->id_empresa = Yii::$app->user->identity->id_empresa;
					$registro->fecha_creacion = date('Y-m-d H:i:s');
					if(!$registro->save()){
						Yii::error("No se pudo guardar el registros: " . print_r($registro->getErrors(), true), "error", "application.controller.RegistromuestraslubricanteController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($registro->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}

				$transaction->commit();
				return $this->refresh();
			}

			$searchModel = new RegistroMuestrasLubricanteSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('index', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Registro Muestra',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single RegistroMuestrasLubricante model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
		try {
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

		   if($respuesta == 2){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
				]);
			}

			//Se consulta id_modulo porque esta en otro controlador
			foreach (Yii::$app->user->identity->menu as $key => $value) {
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){

				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}
			return $this->render('view', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Registro Muestra',           
				'model' => $this->findModel($id),
				'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Creates a new RegistroMuestrasLubricante model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

           if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$model = new RegistroMuestrasLubricante();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    $transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_registro_muestras_lubricante]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el Registro Muestra. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Registro Muestra',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Registro Muestra',
                'model' => $model,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing RegistroMuestrasLubricante model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

           if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    $transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_registro_muestras_lubricante]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar el Registro Muestra. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Registro Muestra',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar registro Muestra',
                'model' => $model,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing RegistroMuestrasLubricante model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

           if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'parametros')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }


	        $this->findModel($id)->delete();
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the RegistroMuestrasLubricante model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return RegistroMuestrasLubricante the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = RegistroMuestrasLubricante::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = RegistroMuestrasLubricante::findOne(['codigo' => Yii::$app->request->post('identificacion')]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = RegistroMuestrasLubricante::findOne(['id_registro_muestras_lubricante' => Yii::$app->request->post('edicion')]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
				$model = RegistroMuestrasLubricante::findOne(['codigo' => Yii::$app->request->post('identificacion')]);//echo "<pre>";print_r($model);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
        }
    }

}
