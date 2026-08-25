<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Consultas;
use app\models\encuesta;
use app\models\TipoEmpresa;
use app\models\genero;
use app\models\CategoriaLicencia;
use app\models\ElementoMenu;

use app\models\TematicaBitacora;
use app\models\CronogramaBitacora;
use app\models\CronogramaBitacoraSearch;
use app\models\CronogramaBitacoraNivel;
use app\models\CronogramaBitacoraSeguimiento;
use app\models\CronogramaBitacoraFechaSeguimiento;
use app\models\Subproceso;
use app\models\ModoDeteccion;
use app\models\Prioridad;
use app\models\CausaBasica;
use app\models\Empleado;
use app\models\Area;
use app\models\DocumentoExterno;

use app\models\CronogramaImplementacionPesv;
use app\models\CronogramaImplementacionPesvSearch;

use app\models\DocumentoDocumentoExternoSearch;
use app\models\TipoDocumentoSig;
use app\models\SistemaMedida;
use app\models\Usuario;

use app\models\ArbolNormaIso;
use app\models\NormaIso;
use app\models\ResultadoIndicadorPesvSearch;

use app\models\Elemento_menu;
use app\models\IndicadorPesv;
use app\models\IndicadorPesvElemento;
use app\models\ArbolUbicacionIndicador;
use app\models\ResultadoIndicadorPesv;
use yii\data\ActiveDataProvider;

use Mpdf\Mpdf; //https://mpdf.github.io/
use ZipArchive;

class FortalecimientoController extends Controller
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

        // echo "<pre>";print_r($permisos);die;
        if(!isset($permisos) || empty($permisos)){
            return false;
        }
        return $permisos;
    }

    public function actionCronogramabitacora(){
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

            if(Yii::$app->request->post('hasEditable')){
                // echo "<pre>";print_r(Yii::$app->request->post()); // die;
                $transaction = Yii::$app->db->beginTransaction();

			    $keyRegistro = Yii::$app->request->get('editableKey');
                $actividad = CronogramaBitacora::findOne($keyRegistro);

                $resp = json_encode(array('success' => 0, 'msg' => '<label>Datos no guardados</label>'));
				if(Yii::$app->request->post()){
					date_default_timezone_set('America/Bogota');

					if(Yii::$app->request->post('numero_criticidad') && (!is_numeric(Yii::$app->request->post('numero_criticidad')) || Yii::$app->request->post('numero_criticidad') <= 0)){
						return json_encode(array('success' => 0, 'msg' => '<label>El valor numero de criticidad digitado no es válido</label>'));
					}

					if(Yii::$app->request->post('porcentaje_avance') && (!is_numeric(Yii::$app->request->post('porcentaje_avance')) || Yii::$app->request->post('porcentaje_avance') > 100 || Yii::$app->request->post('porcentaje_avance') <= 0)){
						return json_encode(array('success' => 0, 'msg' => '<label>El valor porcentaje avance digitado no es válido</label>'));
					}

                    if(Yii::$app->request->post('id_modo_deteccion_edit')){
                        $actividad->id_modo_deteccion = Yii::$app->request->post('id_modo_deteccion_edit');
                    }

                    if(Yii::$app->request->post('id_subproceso_edit')){
                        $actividad->id_subproceso = Yii::$app->request->post('id_subproceso_edit');
                    }

                    if(Yii::$app->request->post('id_causa_basica_edit')){
                        $actividad->id_causa_basica = Yii::$app->request->post('id_causa_basica_edit');
                    }

                    if(Yii::$app->request->post('cronograma_bitacora_padre_id_edit')){
                        $actividad->cronograma_bitacora_padre_id = Yii::$app->request->post('cronograma_bitacora_padre_id_edit');
                    }

                    if(Yii::$app->request->post('actividad')){
                        $actividad->actividad = Yii::$app->request->post('actividad');
                    }

                    if(Yii::$app->request->post('editableAttribute') == 'id_tematica_bitacora_1' && Yii::$app->request->post('id_tematica_bitacora_1')){
						CronogramaBitacoraNivel::deleteAll('id_cronograma_bitacora=:id_cronograma_bitacora AND nivel=:nivel', [':id_cronograma_bitacora' => $keyRegistro, ':nivel' => 1]);

						$model_nivel = new CronogramaBitacoraNivel();
						$model_nivel->id_cronograma_bitacora = $keyRegistro;
						$model_nivel->id_tematica_bitacora = Yii::$app->request->post('id_tematica_bitacora_1');
						$model_nivel->nivel = 1;
						$model_nivel->usuario_id = Yii::$app->user->id;			
						$model_nivel->fecha_creacion = date('Y-m-d H:i:s');
						$model_nivel->activate = 1;
						if(!$model_nivel->save()){
							Yii::error("No se pudo crear el id_tematica_bitacora_1: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
						}
					}

                    if(Yii::$app->request->post('editableAttribute') == 'id_tematica_bitacora_2' && Yii::$app->request->post('id_tematica_bitacora_2')){
						CronogramaBitacoraNivel::deleteAll('id_cronograma_bitacora=:id_cronograma_bitacora AND nivel=:nivel', [':id_cronograma_bitacora' => $keyRegistro, ':nivel' => 2]);

						$model_nivel = new CronogramaBitacoraNivel();
						$model_nivel->id_cronograma_bitacora = $keyRegistro;
						$model_nivel->id_tematica_bitacora = Yii::$app->request->post('id_tematica_bitacora_2');
						$model_nivel->nivel = 2;
						$model_nivel->usuario_id = Yii::$app->user->id;			
						$model_nivel->fecha_creacion = date('Y-m-d H:i:s');
						$model_nivel->activate = 1;
						if(!$model_nivel->save()){
							Yii::error("No se pudo crear el id_tematica_bitacora_2: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
						}
					}

                    if(Yii::$app->request->post('editableAttribute') == 'id_tematica_bitacora_3' && Yii::$app->request->post('id_tematica_bitacora_3')){
						CronogramaBitacoraNivel::deleteAll('id_cronograma_bitacora=:id_cronograma_bitacora AND nivel=:nivel', [':id_cronograma_bitacora' => $keyRegistro, ':nivel' => 3]);

						$model_nivel = new CronogramaBitacoraNivel();
						$model_nivel->id_cronograma_bitacora = $keyRegistro;
						$model_nivel->id_tematica_bitacora = Yii::$app->request->post('id_tematica_bitacora_3');
						$model_nivel->nivel = 3;
						$model_nivel->usuario_id = Yii::$app->user->id;			
						$model_nivel->fecha_creacion = date('Y-m-d H:i:s');
						$model_nivel->activate = 1;
						if(!$model_nivel->save()){
							Yii::error("No se pudo crear el id_tematica_bitacora_3: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
						}
					}

                    //Si se guarda estado ejecutado la actividad se cierra en la fecha actual
                    if(Yii::$app->request->post('editableAttribute') == 'numero_criticidad' && Yii::$app->request->post('numero_criticidad') >= 0){
                        $actividad->numero_criticidad = Yii::$app->request->post('numero_criticidad');
                    }

                    //Si se guarda estado ejecutado la actividad se cierra en la fecha actual
                    if(Yii::$app->request->post('editableAttribute') == 'porcentaje_avance' && Yii::$app->request->post('porcentaje_avance') >= 0){
                        $actividad->porcentaje_avance = Yii::$app->request->post('porcentaje_avance');
                    }

                    if(Yii::$app->request->post('estado')){
                        $actividad->estado = Yii::$app->request->post('estado');
                    }

                    //Si se guarda estado ejecutado la actividad se cierra en la fecha actual
                    if(Yii::$app->request->post('estado') == 'SI (EJECUTADAS)'){
                        $actividad->fecha_terminacion = date('Y-m-d H:i:s');
                    }else{
                        $actividad->fecha_terminacion = $actividad->fecha_terminacion;
                    }

                    if(Yii::$app->request->post('fecha_inicio')){
						$actividad->fecha_inicio = Yii::$app->request->post('fecha_inicio');
                    }

                    //Si se guarda fecha de terminacion la actividad se cierra
                    if(Yii::$app->request->post('fecha_terminacion')){
                        $actividad->estado = 'SI (EJECUTADAS)';
						$actividad->fecha_terminacion = Yii::$app->request->post('fecha_terminacion');
                    }

                    if(Yii::$app->request->post('responsable_principal')){
                        $actividad->responsable_principal = Yii::$app->request->post('responsable_principal');
                    }

                    if(Yii::$app->request->post('entregable')){
                        $actividad->entregable = Yii::$app->request->post('entregable');
                    }

                    if(Yii::$app->request->post('observacion')){
                        $actividad->observacion = Yii::$app->request->post('observacion');
                    }

                    if(!$actividad->save()){
                        Yii::error("No se pudo actualizar el cronograma: " . print_r($actividad->getErrors(), true), "error", "application.controller.FortalecimientoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));
                    }

                    $transaction->commit();
                    $resp = json_encode(array('success' => 1, 'msg' => '<label>Dato guardado correctamente</label>'));
				}

                return $resp;
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtiene lista modos deteccion
            $ModoDeteccion = ModoDeteccion::find()
				->select('id_modo_deteccion, UPPER(nombre) AS nombre')
                ->where("activate=:activate AND uso=:uso", [':activate' => 1, ':uso' => 3])
                ->orderBy('nombre')
            ->All();
            $array_modo_deteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_modo_deteccion[$value['id_modo_deteccion']] = $value['nombre'];
            }

            // Se obtiene areas
            $area = Area::find()
				->select('area.id_area, UPPER(nombre) AS nombre')
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
			$array_areas = [];
            foreach ($area as $key => $value) {
                $array_areas[$value->id_area] = $value->nombre;
            }

            // Se obtiene lista subprocesos
            $subprocesos = Subproceso::find()
				->select('subproceso.id_subproceso, UPPER(nombre) AS nombre')
				// ->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				// ->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 2])
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
                ->orderBy('nombre')
            ->All();
            $array_subprocesos = [];
            foreach ($subprocesos as $key => $value) {
                $array_subprocesos[$value['id_subproceso']] = $value['nombre'];
            }

            // Se obtiene prioridades
            $prioridad = Prioridad::find()
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_prioridades = [];
            foreach ($prioridad as $key => $value) {
                $array_prioridades[$value['id_prioridad']] = [ 
                    'nombre' => $value['nombre'],
                    'plazo' => $value['plazo'],
                ];
            }

            $empleados = Empleado::find()
            ->All();
			$array_empleados = [];
			foreach($empleados AS $key => $data){
				foreach($data->empleadoCargos AS $key1 => $data1){
					$array_empleados[$data1->cargo->nombre][$data->id_empleado] = strtoupper(trim($data->nombre)).' '.strtoupper(trim($data->apellido));
				}
			}

            $empleadosAsignados = CronogramaBitacora::find()
                ->where("activate=:activate", [':activate' => 1])
            ->All();
            $array_empleados_asignados = [];$array_actividades_cronograma = [];
            foreach ($empleadosAsignados as $key => $value) {
                $empl = Empleado::findOne([$value['responsable_principal']]);
                $array_empleados_asignados[$value['responsable_principal']] = strtoupper(trim($empl->attributes['nombre'])).' '.strtoupper($empl->attributes['apellido']);

				if($data_model['id_cronograma_bitacora'] != $value->id_cronograma_bitacora){
					$array_actividades_cronograma[$value->id_cronograma_bitacora] = $value->id_cronograma_bitacora.') '.strtoupper(trim($value->actividad));
				}
			}

            $tematicaBitacora = TematicaBitacora::find()
				->select('tematica_bitacora.id_tematica_bitacora, nombre, tematica_bitacora_padre_id, nivel')
				->leftJoin('tematica_bitacora_subproceso', 'tematica_bitacora_subproceso.id_tematica_bitacora = tematica_bitacora.id_tematica_bitacora AND tematica_bitacora_subproceso.activate=1')
                ->where("tematica_bitacora.activate=:activate", [':activate' => 1])
            ->All();
            $array_tematicas_bitacora_general = [];$array_tematicas_bitacora_padres = [];
            foreach ($tematicaBitacora as $key => $value) {
                $array_tematicas_bitacora_general[$value->nivel][$value->id_tematica_bitacora] = strtoupper($value->nombre);
				$array_tematicas_bitacora_padres[$value->id_tematica_bitacora] = $value->tematica_bitacora_padre_id;

				foreach($value->tematicaBitacoraSubprocesos AS $datasubproceso){
					if($datasubproceso->activate == 1){
						$array_tematicas_bitacora_subproceso[$value->nivel][$datasubproceso->id_subproceso][$value->id_tematica_bitacora] = strtoupper($value->nombre);
					}
				}
			}

            // Se obtiene lista causabasica
            $causabasica = CausaBasica::find()
				->select('id_causa_basica, UPPER(nombre) AS nombre')
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_causa_basica = [];
            foreach ($causabasica as $key => $value) {
                $array_causa_basica[$value->id_causa_basica] = $value->nombre;
            }

            $searchModel = new CronogramaBitacoraSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('cronogramaBitacora', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'array_prioridades' => $array_prioridades,
                'array_modo_deteccion' => $array_modo_deteccion,
                'array_areas' => $array_areas,
                'array_subprocesos' => $array_subprocesos,
                'array_causa_basica' => $array_causa_basica,
                'array_actividades_cronograma' => $array_actividades_cronograma,
                'array_empleados' => $array_empleados,
                'array_empleados_asignados' => $array_empleados_asignados,
                'array_tematicas_bitacora_general' => $array_tematicas_bitacora_general,
				'array_tematicas_bitacora_padres' => $array_tematicas_bitacora_padres,
				'array_tematicas_bitacora_subproceso' => $array_tematicas_bitacora_subproceso,
                'array_tematicas_bitacora' => (new Consultas)->lista_tematicas_bitacora(),
                // 'array_cronograma_bitacora_nivel' => $array_cronograma_bitacora_nivel,
                'datos_graficar' => (new CronogramaBitacoraSearch)->estadisticaIndicadorBitacora(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    //Se crea formato creación actividad
    public function actionFormularioactividadbitacora(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            $data_model = (array)json_decode(base64_decode(Yii::$app->request->get('model')));
			// echo "<pre>";print_r($data_model);die;

            // Se obtiene lista modos deteccion
            $ModoDeteccion = ModoDeteccion::find()
				->select('id_modo_deteccion, UPPER(nombre) AS nombre')
                ->where("activate=:activate AND uso=:uso", [':activate' => 1, ':uso' => 3])
                ->orderBy('nombre')
            ->All();
            $array_modo_deteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_modo_deteccion[$value['id_modo_deteccion']] = $value['nombre'];
            }

            // Se obtiene lista areas(proceso)
            $Area = Area::find()
				->select('id_area, UPPER(nombre) AS nombre')
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value->id_area] = $value->nombre;
            }

            // Se obtiene lista subprocesos
            $subprocesos = Subproceso::find()
				->select('subproceso.id_subproceso, UPPER(nombre) AS nombre')
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				// ->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 2])
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
                ->orderBy('nombre')
            ->All();
            $array_subprocesos = [];
            foreach($subprocesos AS $key => $value) {
				foreach($value->subprocesoAreas AS $value1) {
					if($value1->activate == 1){
						$array_subprocesos[$value1->id_area][$value->id_subproceso] = $value->nombre;
					}
				}
            }

            // Se obtiene prioridades
            $prioridad = Prioridad::find()
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_prioridades = [];
            foreach ($prioridad as $key => $value) {
                $array_prioridades[$value['id_prioridad']] = [ 
                    'nombre' => $value['nombre'],
                    'plazo' => $value['plazo'],
                ];
            }

            // Se obtiene lista causabasica
            $causabasica = CausaBasica::find()
				->select('id_causa_basica, UPPER(nombre) AS nombre')
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_causa_basica = [];
            foreach ($causabasica as $key => $value) {
                $array_causa_basica[$value->id_causa_basica] = $value->nombre;
            }

            $empleados = Empleado::find()
            ->All();
			$array_empleados = [];
			foreach($empleados AS $key => $data){
				foreach($data->empleadoCargos AS $key1 => $data1){
					$array_empleados[$data1->cargo->nombre][$data->id_empleado] = strtoupper(trim($data->nombre)).' '.strtoupper(trim($data->apellido));
				}
			}

            $empleadosAsignados = CronogramaBitacora::find()
                ->where("activate=:activate", [':activate' => 1])
            ->All();
            $array_empleados_asignados = [];$array_actividades_cronograma = [];
            foreach ($empleadosAsignados AS $key => $value) {
                $empl = Empleado::findOne([$value->responsable_principal]);
                $array_empleados_asignados[$value->responsable_principal] = strtoupper(trim($empl->attributes['nombre'])).' '.strtoupper($empl->attributes['apellido']);

				if($data_model['id_cronograma_bitacora'] != $value->id_cronograma_bitacora){
					$array_actividades_cronograma[$value->id_cronograma_bitacora] = $value->id_cronograma_bitacora.') '.$value->actividad;
				}
			}

			$CronogramaBitacoraFechaSeguimiento = CronogramaBitacoraFechaSeguimiento::find()
				->Where('id_cronograma_bitacora=:id_cronograma_bitacora AND activate=:activate', [':activate' => 1, ':id_cronograma_bitacora' => $data_model['id_cronograma_bitacora']])
			->All();
			$array_cronogramabitacorafechaseguimiento = [];
			foreach($CronogramaBitacoraFechaSeguimiento AS $key => $data){
				$array_cronogramabitacorafechaseguimiento[$key]['fecha_seguimiento'] = $data->fecha_seguimiento;
				if($data->cronogramaBitacoraSeguimientos){
					$array_cronogramabitacorafechaseguimiento[$key]['existe_seguimiento'] = 'S';
				}else{
					$array_cronogramabitacorafechaseguimiento[$key]['existe_seguimiento'] = 'N';
				}
			}

            return $this->renderAjax('FormularioActividadBitacora', [   
				'data_model' => $data_model,
                'array_prioridades' => $array_prioridades,
                'array_modo_deteccion' => $array_modo_deteccion,
                'array_area' => $array_area,
                'array_subprocesos' => $array_subprocesos,
                'array_causa_basica' => $array_causa_basica,
                'array_empleados' => $array_empleados,
                'array_empleados_asignados' => $array_empleados_asignados,
				'array_actividades_cronograma' => $array_actividades_cronograma,
                'array_tematicas_bitacora' => (new Consultas)->lista_tematicas_bitacora(),
                'array_cronogramabitacorafechaseguimiento' => $array_cronogramabitacorafechaseguimiento,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCrearactividadcronogramabitacora(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            // ob_start();
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            $transaction = Yii::$app->db->beginTransaction();
            $codigo = CronogramaBitacora::find()->where(['id_version_pesv' => Yii::$app->user->identity->id_version_pesv])->count();

			if(Yii::$app->request->post('id_cronograma_bitacora'))
				$model = CronogramaBitacora::findOne([Yii::$app->request->post('id_cronograma_bitacora')]);
			else
				$model = new CronogramaBitacora();

            $model->actividad = Yii::$app->request->post('actividad');
            $model->estado = Yii::$app->request->post('estado');
            $model->fecha_inicio = Yii::$app->request->post('fecha_inicio');
            $model->fecha_terminacion_inicial = Yii::$app->request->post('fecha_terminacion');
            $model->responsable_principal = Yii::$app->request->post('responsable');
            $model->entregable = Yii::$app->request->post('entregable');
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            $model->cronograma_bitacora_padre_id = Yii::$app->request->post('cronograma_bitacora_padre_id');
            $model->id_subproceso = Yii::$app->request->post('id_subproceso');
            $model->id_modo_deteccion = Yii::$app->request->post('id_modo_deteccion');
            $model->id_prioridad = Yii::$app->request->post('id_prioridad');
            $model->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
            $model->codigo = (string)$codigo;
            $model->observacion = Yii::$app->request->post('observacion');
            $model->numero_criticidad = Yii::$app->request->post('numero_criticidad');
            $model->id_causa_basica = Yii::$app->request->post('id_causa_basica');
			$model->porcentaje_avance = "0";
            if(!$model->save()){
                Yii::error("No se pudo crear la actividad: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
                $transaction->rollback();
                return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
            }

			// Guardar seguimientos
			CronogramaBitacoraNivel::deleteAll('id_cronograma_bitacora=:id_cronograma_bitacora', [':id_cronograma_bitacora' => $model->id_cronograma_bitacora]);
			$niv = 1;
			while(Yii::$app->request->post('nivel'.$niv)){
				$model_nivel = new CronogramaBitacoraNivel();
				$model_nivel->id_cronograma_bitacora = $model->id_cronograma_bitacora;
				$model_nivel->id_tematica_bitacora = Yii::$app->request->post('nivel'.$niv);
				$model_nivel->nivel = $niv;
				$model_nivel->usuario_id = Yii::$app->user->id;			
				$model_nivel->fecha_creacion = date('Y-m-d H:i:s');
				$model_nivel->activate = 1;
				if(!$model_nivel->save()){
					Yii::error("No se pudo crear la tematica nivel $niv de actividad: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
				}
				$niv++;
			}

			// Guardar seguimientos
			if($model->cronogramaBitacoraFechaSeguimientos){
				foreach($model->cronogramaBitacoraFechaSeguimientos AS $seguimientos){				
					if(!$seguimientos->cronogramaBitacoraSeguimientos){
						CronogramaBitacoraFechaSeguimiento::deleteAll('id_cronograma_bitacora=:id_cronograma_bitacora AND id_cronograma_bitacora_fecha_seguimiento=:id_cronograma_bitacora_fecha_seguimiento', [
							':id_cronograma_bitacora' => $model->id_cronograma_bitacora,
							':id_cronograma_bitacora_fecha_seguimiento' => $seguimientos->id_cronograma_bitacora_fecha_seguimiento
						]);
					}
				}
			}

			for($seg = 1; $seg<=Yii::$app->params['nro_seguimientos_cronograma'];$seg++){
				if(Yii::$app->request->post('fecha_seguimiento-'.$seg)){
					$CronogramaBitacoraFechaSeguimiento = new CronogramaBitacoraFechaSeguimiento();
					$CronogramaBitacoraFechaSeguimiento->id_cronograma_bitacora = $model->id_cronograma_bitacora;
					$CronogramaBitacoraFechaSeguimiento->fecha_seguimiento = Yii::$app->request->post('fecha_seguimiento-'.$seg);
					$CronogramaBitacoraFechaSeguimiento->usuario_id = Yii::$app->user->id;
					$CronogramaBitacoraFechaSeguimiento->fecha_creacion = date('Y-m-d H:i:s');
					$CronogramaBitacoraFechaSeguimiento->activate = 1;
					if(!$CronogramaBitacoraFechaSeguimiento->save()){
						Yii::error("No se pudo crear la CronogramaBitacoraFechaSeguimiento: " . print_r($CronogramaBitacoraFechaSeguimiento->getErrors(), true), "error", "application.controller.FortalecimientoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>Error al crear CronogramaBitacoraFechaSeguimiento.</label>'));
					}
				}
			}

            $transaction->commit();
            return json_encode(array('success' => 1, 'msg' => '<label>Se creo la actividad correctamente.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FortalecimientoController");
        }
    }

 	/**
	* Se agrega seguimiento a la actividad
	* Se usa en cronogramas
	**/
    public function actionSeguimientoactividad(){
        try {
			// echo "<pre>";print_r( Yii::$app->request->post());
			// die('eeeeee');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$array_niveles = '';$array_historial = [];$modo_deteccion = null;
			if(Yii::$app->request->post('cronograma') == 'bitacora'){
				$Actividad = CronogramaBitacora::find()
					->Where('id_cronograma_bitacora=:id_cronograma_bitacora AND activate=:activate', [':activate' => 1, ':id_cronograma_bitacora' => Yii::$app->request->post('id')])
					->orderBy(['fecha_creacion' => SORT_ASC])
				->One();
				$datos = $Actividad;

				foreach($Actividad->cronogramaBitacoraNivels AS $nivel){
					$array_niveles.= $nivel->nivel.') '.$nivel->tematicaBitacora->nombre.'<br/>';
				}

				$CronogramaBitacoraFechaSeguimiento = CronogramaBitacoraFechaSeguimiento::find()
					->Select('id_cronograma_bitacora_fecha_seguimiento, fecha_seguimiento')
					->Where('id_cronograma_bitacora=:id_cronograma_bitacora AND activate=:activate', [':activate' => 1, ':id_cronograma_bitacora' => Yii::$app->request->post('id')])
					->asArray()
				->All();

				$array_seguimientosxfecha = [];
				foreach ($Actividad->cronogramaBitacoraSeguimientos as $key => $data) {
					if(!$data->id_cronograma_bitacora_fecha_seguimiento){
						$usuario = Usuario::findOne(['id' => $data->usuario_id]);

						$array_historial[] = [
							'observacion' => $data->observacion,
							'fecha_creacion' => $data->fecha_creacion,
							'porcentaje_avance' => $data->porcentaje_avance,
							'usuario' => trim($usuario->empleados[0]->nombre).' '.trim($usuario->empleados[0]->apellido),
						];
					}else{
						$array_seguimientosxfecha[$data->id_cronograma_bitacora_fecha_seguimiento] = TRIM($data->observacion);
						
					}
				}

				$modo_deteccion = ModoDeteccion::findOne([$datos->attributes['id_modo_deteccion']]);
			}

			return $this->renderAjax('ObservacionActividad', [
				'datos' => $datos,
				'modo_deteccion' => $modo_deteccion->attributes['nombre'],
				'array_niveles' => $array_niveles,
				'array_historial' => $array_historial,
				'array_seguimientosxfecha' => $array_seguimientosxfecha,
				'array_cronogramabitacorafechaseguimiento' => $CronogramaBitacoraFechaSeguimiento,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se guardar seguimiento a la actividad
	* Se usa en cronogramas
	**/
    public function actionGuardarseguimientoactividad(){
        try {
			// echo "<pre>";print_r( Yii::$app->request->post());// die;
			$respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$transaction = Yii::$app->db->beginTransaction();
            if(Yii::$app->request->post('id_cronograma_bitacora')){
				$cronogramaBitacora = cronogramaBitacora::findOne(['id_cronograma_bitacora' => Yii::$app->request->post('id_cronograma_bitacora')]);

				if(Yii::$app->request->post('observacion')){
					$Observacion = new CronogramaBitacoraSeguimiento();
					$Observacion->id_cronograma_bitacora = trim(Yii::$app->request->post('id_cronograma_bitacora'));
					$Observacion->observacion = trim(Yii::$app->request->post('observacion'));
					$Observacion->porcentaje_avance = $cronogramaBitacora->attributes['porcentaje_avance'];
					$Observacion->usuario_id = Yii::$app->user->id;
					$Observacion->fecha_creacion = date('Y-m-d H:i:s');
					$Observacion->activate = '1';
					if(!$Observacion->save()){
						Yii::error("No se pudo crear el SeguimientoBitacora: " . print_r($Observacion->getErrors(), true), "error", "application.controller.FortalecimientoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el seguimiento</label>'));exit;
					}
				}

				if(Yii::$app->request->post('seguimientos_programados')){
					foreach(json_decode(Yii::$app->request->post('seguimientos_programados')) AS $key => $data){
						$Observacion = new CronogramaBitacoraSeguimiento();
						$Observacion->id_cronograma_bitacora = trim(Yii::$app->request->post('id_cronograma_bitacora'));
						$Observacion->id_cronograma_bitacora_fecha_seguimiento = str_replace('id_cronograma_bitacora_fecha_seguimiento-','',$key);
						$Observacion->observacion = trim($data); 
						$Observacion->porcentaje_avance = $cronogramaBitacora->attributes['porcentaje_avance'];
						$Observacion->usuario_id = Yii::$app->user->id;
						$Observacion->fecha_creacion = date('Y-m-d H:i:s');
						$Observacion->activate = '1';
						if(!$Observacion->save()){
							Yii::error("No se pudo crear el SeguimientoBitacora: " . print_r($Observacion->getErrors(), true), "error", "application.controller.FortalecimientoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el seguimiento programado</label>'));exit;
						}
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se guardo el seguimiento correctamente.</label>'));
            }
			return json_encode(array('success' => 0, 'msg' => '<label>No hay seguimiento que guardar.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionElaboracion(){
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

            if(Yii::$app->request->post('hasEditable')){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                $transaction = Yii::$app->db->beginTransaction();
                $keyRegistro = Yii::$app->request->post('editableKey');
                $actividad = CronogramaImplementacionPesv::findOne($keyRegistro);
                $post = [];
                $posted = current($_POST['CronogramaImplementacionPesv']);
                $post['CronogramaImplementacionPesv'] = $posted;
                $resp = json_encode(array('success' => 0, 'msg' => 'Datos no guardados'));
                if($actividad->load($post)){
                    date_default_timezone_set('America/Bogota');
                    //Si se guarda fecha de terminacion la actividad se cierra
                    if(Yii::$app->request->post('editableAttribute') == 'fecha_terminacion'){
                        $actividad->estado = 'SI (EJECUTADAS)';
                    }else{
                        $actividad->fecha_terminacion = null;
                    }

                    //Si se guarda estado ejecutado la actividad se cierra en la fecha actual
                    if(isset(Yii::$app->request->post('CronogramaImplementacionPesv')[Yii::$app->request->post('editableIndex')]['estado']) &&
                        Yii::$app->request->post('CronogramaImplementacionPesv')[Yii::$app->request->post('editableIndex')]['estado'] == 'SI (EJECUTADAS)'){
                        $actividad->fecha_terminacion = date('Y-m-d h:i:s');
                    }

                    if(!$actividad->save()){
                        Yii::error("No se pudo actualizar el cronograma de implementacion: " . print_r($actividad->getErrors(), true), "error", "application.controller.FortalecimientoController");
                        $transaction->rollback();   
                        return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));                
                    }

    
                    $transaction->commit();
                    $resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
                }
                return $resp;
            }


            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                        ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                        ->One();


            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtiene lista pilares pesv
            $pilares = elemento_menu::find()
                ->where("elemento_padre_id=:elemento_padre_id AND id_version_pesv=:id_version_pesv AND codigo<:codigo", [":elemento_padre_id" => 1, ":id_version_pesv" => Yii::$app->user->identity->id_version_pesv, ':codigo' => 1000])
                ->orderBy('id_elemento')
            ->All();
            $array_pilares = [];
            foreach ($pilares as $key => $value) {
                $array_pilares[$value['id_elemento']] = $value['nombre'];
            }

            $searchModel = new CronogramaImplementacionPesvSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('cronogramaImplementacion', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'array_pilares' => $array_pilares,
                'datos_graficar' =>  (new CronogramaImplementacionPesvSearch)->estadisticaIndicadorImplementacion(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionCrearactividad(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            // ob_start();
            // echo "<pre>";print_r(Yii::$app->request->post('actividad'));die;
            $transaction = Yii::$app->db->beginTransaction();
            $codigo = CronogramaImplementacionPesv::find()->where(['id_version_pesv' => Yii::$app->user->identity->id_version_pesv])->count();
            $model = new CronogramaImplementacionPesv();
            $model->actividad = Yii::$app->request->post('actividad');
            $model->estado = Yii::$app->request->post('estado');
            $model->fecha_inicio = Yii::$app->request->post('fecha_inicio');
            $model->fecha_terminacion_inicial = Yii::$app->request->post('fecha_terminacion');
            $model->responsable_principal = Yii::$app->request->post('responsable');
            $model->entregable = Yii::$app->request->post('entregable');
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            $model->id_elemento = Yii::$app->request->post('pilar');
            $model->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
            $model->codigo = $codigo;
            $model->observacion = Yii::$app->request->post('observacion');
            if(!$model->save()){
                Yii::error("No se pudo crear la actividad: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
                $transaction->rollback();
                return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
            }

            $transaction->commit();
            return json_encode(array('success' => 1, 'msg' => '<label>Se creo la actividad correctamente.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.VehiculoController");
        }
    }
    
	public function actionDocumentosig(){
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

            // Se obtiene el id del elemento padre del modulo teniendo encuenta el perfil del usuario logeado
            $id_modulo = ElementoMenu::find()
                ->innerJoinWith('perfilElementoMenus', 'perfilElementoMenus.id_elemento = ElementoMenu.id_elemento')
                ->where("url=:url AND id_version_pesv=:id_version_pesv AND id_perfil=:id_perfil", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv, 'id_perfil' => Yii::$app->user->identity->id_perfil])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $id_perfil = Yii::$app->user->identity->id_perfil;

            $array = [];
            foreach(Yii::$app->params['id_clasificacion_documento'] AS $key => $value){
                $array[$value] = $key;
            }

            $DocExterno = DocumentoExterno::find()
                ->innerJoin('documento_externo_perfil', 'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil ='.$id_perfil)
                ->where("documento_externo.activate=:activate", [':activate' => 1])
            ->All();
            $array_clasificacion = [];
            foreach($DocExterno AS $key => $value){
                $array_clasificacion[$value->id_clasificacion] = $array[$value->id_clasificacion];
            }

            if(sizeof($array_clasificacion)>0){	
                if(!Yii::$app->request->post('clasificacion') && !Yii::$app->request->get('params')['clasificacion'] && !Yii::$app->request->get('clasificacion')){
                    $id_clasificacion = array_keys($array_clasificacion)[0];
                }else{
					// Datos enviados cuando se realiza un filtro desde campos de la tabla
					if(Yii::$app->request->get('params')['clasificacion'])
						$id_clasificacion = Yii::$app->request->get('params')['clasificacion'];
					// Datos enviados cuando se cambia la paginación
					if(Yii::$app->request->get('clasificacion'))
						$id_clasificacion = Yii::$app->request->get('clasificacion');
					// Datos enviados realiza una busqueda desde el boton
					if(Yii::$app->request->post('clasificacion'))
						$id_clasificacion = Yii::$app->request->post('clasificacion');
                }
            }else{
                $id_clasificacion=-1;
            } 

            $Area = Area::find()
                ->innerJoin('documento_externo_area', 'area.id_area=documento_externo_area.id_area AND documento_externo_area.activate = 1')
                ->innerJoin('documento_externo', 'documento_externo.id_documento_externo = documento_externo_area.id_documento_externo AND documento_externo.activate = 1 AND documento_externo.id_clasificacion ='.$id_clasificacion)
                ->innerJoin('documento_externo_perfil', 'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil ='.$id_perfil)
				->where("area.activate=:activate", [':activate' => 1])
			->All();
            $array_areas = [];
            foreach($Area AS $key => $data){
                $array_areas[$data->id_area] = $data->nombre;
            }
            
            if(sizeof($array_areas)>0){
                if(!Yii::$app->request->post('area') && !Yii::$app->request->get('params')['area'] && !Yii::$app->request->get('area')){
                    $id_area = array_keys($array_areas)[0];
                }else{
					// Datos enviados cuando se realiza un filtro desde campos de la tabla
					if(Yii::$app->request->get('params')['area'])
						$id_area = Yii::$app->request->get('params')['area'];
					// Datos enviados cuando se cambia la paginación
					if(Yii::$app->request->get('area'))
						$id_area = Yii::$app->request->get('area');
					// Datos enviados realiza una busqueda desde el boton
					if(Yii::$app->request->post('area'))
						$id_area = Yii::$app->request->post('area');
                }
            }else{
                $id_area=-1;
            }

            // Se obtiene el id del elemento padre del modulo teniendo en cuenta el perfil del usuario logeado
            $TipoDocumento = TipoDocumentoSig::find()
				->distinct()
                ->select('tipo_documento_sig.id_tipo_documento_sig, tipo_documento_sig.codigo, tipo_documento_sig.nombre')
                ->innerJoin('documento_externo', 'tipo_documento_sig.id_tipo_documento_sig = documento_externo.id_tipo_documento_sig AND documento_externo.activate = 1 AND documento_externo.id_clasificacion='.$id_clasificacion)
                ->innerJoin('documento_externo_area', 'documento_externo_area.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_area.activate = 1 AND documento_externo_area.id_area = '.$id_area)
                ->innerJoin('documento_externo_perfil', 'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil = '.$id_perfil)
                ->where("tipo_documento_sig.activate=:activate", [':activate' => 1])
                ->orderBy('nombre DESC')
            ->All();
            $array_tipodocumento = [];
            foreach($TipoDocumento AS $key => $data){
                $array_tipodocumento[$data->id_tipo_documento_sig] = $data->nombre;
            }

            if(sizeof($array_tipodocumento)>0){
                if(!Yii::$app->request->post('tipodocumento') && !Yii::$app->request->get('params')['tipodocumento'] && !Yii::$app->request->get('tipodocumento')){
                    $id_tipodocumento = array_keys($array_tipodocumento)[0];
                }else{
					// Datos enviados cuando se realiza un filtro desde campos de la tabla
					if(Yii::$app->request->get('params')['tipodocumento'])
						$id_tipodocumento = Yii::$app->request->get('params')['tipodocumento'];
					// Datos enviados cuando se cambia la paginación
					if(Yii::$app->request->get('tipodocumento'))
						$id_tipodocumento = Yii::$app->request->get('tipodocumento');
					// Datos enviados realiza una busqueda desde el boton
					if(Yii::$app->request->post('tipodocumento'))
						$id_tipodocumento = Yii::$app->request->post('tipodocumento');
                }
            }else{
                $id_tipodocumento=-1;
			}

			// Cuando se cambia de area y el tipo de documento enviado pertenece al area anterior
			if(!isset($array_tipodocumento[$id_tipodocumento]) && $id_tipodocumento != -1){
				foreach($array_tipodocumento AS $keytipodocumento => $datatipodocumento){
					// echo "<pre>datatipodocumento";print_r($keytipodocumento);					
					$id_tipodocumento = $keytipodocumento;
				}
			}

			$params = Yii::$app->request->queryParams;
			$params['id_tipo_documento_sig'] = $id_tipodocumento;
			$params['id_area'] = $id_area;
			$params['id_clasificacion'] = $id_clasificacion;
			$searchModel = new DocumentoDocumentoExternoSearch();
			$dataProvider = $searchModel->search($params);

            return $this->render('documentossig', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado documentos',
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
                'TipoDocumento' => $TipoDocumento,
                'array_areas' => $array_areas,
                'id_area' => $id_area,
                'array_clasificacion' => $array_clasificacion,
                'id_clasificacion' => $id_clasificacion,
				'id_tipodocumento' => $id_tipodocumento,

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionArbolnormaiso(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->post('ArbolNormaIso')['id_arbol_norma_iso'] && isset($permisos[3])){
                $model = ArbolNormaIso::findOne(['id_arbol_norma_iso' => Yii::$app->request->post('ArbolNormaIso')['id_arbol_norma_iso']]);
				$arbol_norma_iso_padre_id = $model->arbol_norma_iso_padre_id;
				$codigo = $model->codigo;
				// Si no tiene permiso edición no se puede editar codigo
				if(isset($permisos[11]) && $model->default_system == 0){
					$codigo = Yii::$app->request->post('ArbolNormaIso')['codigo'];
				}

				$orden = 1;
			}else{
				if(isset($permisos[2]) || isset($permisos[1])){
					$model = new ArbolNormaIso();
					$codigo = Yii::$app->request->post('ArbolNormaIso')['codigo'];
					$orden = 1;	
				}
            }

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post());die;

				// Si no se elije padre se deja como padre la raiz
				if(!Yii::$app->request->post('ArbolNormaIso')['arbol_norma_iso_padre_id']){
					$model->arbol_norma_iso_padre_id = 0;
				}

				// Si se elige como padre el mismo nodo. Se deja en padre actual.
				if($model->arbol_norma_iso_padre_id !== $model->arbol_norma_iso_padre_id){
					$model->arbol_norma_iso_padre_id = $arbol_norma_iso_padre_id;
				}

                $model->codigo = $codigo;
                $model->orden = $orden;
                $model->usuario_id = Yii::$app->user->id;
                $model->id_empresa = Yii::$app->user->identity->id_empresa;
                if(!$model->save()){
                    Yii::error("No se pudo guardar el nodo arbol norma iso: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el nodo de árbol '));
                    exit;
                }

                $transaction->commit();
                Yii::$app->controller->refresh();
            }

			$ArbolNormaIso = ArbolNormaIso::find()
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_arbol = [];
			foreach ($ArbolNormaIso as $key => $value) {
				$array_arbol[$value->id_arbol_norma_iso] = $value->codigo.' - '.$value->nombre;
			}

			// Se obtiene lista menu
			foreach (Yii::$app->user->identity->menu AS $key => $value) {
				// echo "<pre>value $key : ";print_r($value);

				$value['nombre'] = str_replace('<br/>','',$value['nombre']);

				if(isset($value['opciones'])){
					foreach ($value['opciones'] as $key1 => $items) {
						// echo "<pre>items $key1 : ";print_r($items);
						if(isset($items['opciones'])){
							foreach ($items['opciones'] as $key2 => $items1) {
								// echo "<pre>items $key2 : ";print_r($items1);
								if(isset($items1['opciones'])){
									// Agregar recorrido a nuevo nivel
									foreach ($items1['opciones'] as $key3 => $items2) {
										if($items2['url']){
											$array_modulos_menu[$value['url'].'/'.$items2['url']."&id=$key1&idelemento=$key3"] = $value['nombre'].' - '.$items['nombre'].' - '.$items1['nombre'].' - '.$items2['nombre'];
										}

										// Listar documentos iso cargados a las normas
										if($items2['url'] == 'normaiso'){
											// Lista normas
											$normas = NormaIso::find()
												->leftJoin('documento_externo','documento_externo.id_norma_iso = norma_iso.id_norma_iso AND documento_externo.activate = 1')
												->Where('norma_iso.activate=:activate',[':activate' => 1])
											->All();
											foreach($normas AS $datanormas){
												// $array_modulos_menu[$value['url'].'/'.$items2['url']."&id=$key1&idelemento=$key2&id_norma_iso=".$datanormas['id_norma_iso']] = $value['nombre'].' - '.$items['nombre'].' - '.$items2['nombre'].' - '.$datanormas['nombre'];

												foreach($datanormas->documentoExternos AS $datadocumentosiso){
													// echo "<pre>datadocumentosiso : ";print_r($datadocumentosiso);
													$array_modulos_menu[$value['url'].'/'.$items2['url']."&id=$key1&idelemento=$key2&id_norma_iso=".$datanormas['id_norma_iso']."&id_documento_norma_iso=".$datadocumentosiso['id_documento_externo']] = $value['nombre'].' - '.$items['nombre'].' - '.$items2['nombre'].' - '.$datanormas['nombre'].' - '.$datadocumentosiso['nombre'];
												}
											}
										}
									}
								}else{
									if($items1['url']){
										$array_modulos_menu[$value['url'].'/'.$items1['url']."&id=$key1&idelemento=$key2"] = $value['nombre'].' - '.$items['nombre'].' - '.$items1['nombre'];
									}

									// Listar documentos iso cargados a las normas
									if($items1['url'] == 'normaiso'){
										// Lista normas
										$normas = NormaIso::find()
											->leftJoin('documento_externo','documento_externo.id_norma_iso = norma_iso.id_norma_iso AND documento_externo.activate = 1')
											->Where('norma_iso.activate=:activate',[':activate' => 1])
										->All();
										foreach($normas AS $datanormas){
											// $array_modulos_menu[$value['url'].'/'.$items1['url']."&id=$key1&idelemento=$key2&id_norma_iso=".$datanormas['id_norma_iso']] = $value['nombre'].' - '.$items['nombre'].' - '.$items1['nombre'].' - '.$datanormas['nombre'];

											foreach($datanormas->documentoExternos AS $datadocumentosiso){
												// echo "<pre>datadocumentosiso : ";print_r($datadocumentosiso);
												$array_modulos_menu[$value['url'].'/'.$items1['url']."&id=$key1&idelemento=$key2&id_norma_iso=".$datanormas['id_norma_iso']."&id_documento_norma_iso=".$datadocumentosiso['id_documento_externo']] = $value['nombre'].' - '.$items['nombre'].' - '.$items1['nombre'].' - '.$datanormas['nombre'].' - '.$datadocumentosiso['nombre'];
											}
										}
									}
								}
							}
						}else{
							if($items['url']){
								$array_modulos_menu[$value['url'].'/'.$items['url']."&id=$key1&idelemento=$key1"] = $value['nombre'].' - '.$items['nombre'];

								// Listar indicadores por cada submodulo de indicadores generales
								if($items['url'] == 'indicadores'){
									$ubicaciones=(new Consultas)->taxonomiaUbicacionesIndicadores($key1);
									// echo "<pre>$key1 = ";print_r($ubicaciones);
									foreach($ubicaciones AS $dataubicaciones){
										// echo "<pre>dataubicaciones = ";print_r($dataubicaciones);		

										$dataindicador = IndicadorPesv::findOne(['id_elemento' => $dataubicaciones['id_arbol_ubicacion_indicador'], 'activate' => 1]);
										// echo "<pre>dataindicador ";print_r($dataindicador->nombre);
										if($dataindicador->id_indicador_pesv){
											$array_modulos_menu[$value['url'].'/'.$items['url']."&id=$key1&idelemento=$key1&id_indicador=".$dataindicador->id_indicador_pesv] = $value['nombre'].' - '.$items['nombre'].' - '.$dataindicador->nombre;
										}
									}
								}
							}
						}
					}
				}else{
					$array_modulos_menu[$value['url']] = $value['nombre'];
				}
			}

            return $this->render('arbol_norma_iso', [
                'id_modulo' => $id_modulo['id_elemento'],
				'model' => new ArbolNormaIso(),
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'array_arbol' => $array_arbol,
				'array_modulos_menu' => $array_modulos_menu,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se carga informacion del arbol norma ISO
	**/
    public function actionConsultaarbolnormaiso(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbolNormaIso();
            if(empty($data)){
                $data = Array ([
                    'text' => 'No configurado', 
                    'icon' => 'glyphicon glyphicon-ban-circle',
                ]);
            }
            ob_start();
            echo json_encode($data);
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Consultar descripción de nodo norma ISO
	* variable de entrada id_arbol_norma_iso norma ISO
	**/
    public function actionBuscardesdearbolnormaiso(){
        try {
			if(!Yii::$app->request->post('id_arbol_norma_iso')[0]){
				return json_encode(array('success' => 0, 'msg' => '<label>No se ha elegido un nodo del árbol norma ISO.</label>'));
			}

			$ArbolNormaIso = ArbolNormaIso::findOne(['id_arbol_norma_iso' => Yii::$app->request->post('id_arbol_norma_iso')[0],]);
			$data = [];
			if($ArbolNormaIso){
				// print_r($ArbolNormaIso['attributes']);die;
				$data['id_arbol_norma_iso'] = $ArbolNormaIso['attributes']['id_arbol_norma_iso'];
				$data['codigo'] = $ArbolNormaIso['attributes']['codigo'];
				$data['nombre'] = $ArbolNormaIso['attributes']['nombre'];
				$data['descripcion'] = $ArbolNormaIso['attributes']['descripcion'];
				$data['orden'] = $ArbolNormaIso['attributes']['orden'];				
				$data['link'] = $ArbolNormaIso['attributes']['link'];
				$data['arbol_norma_iso_padre_id'] = $ArbolNormaIso['attributes']['arbol_norma_iso_padre_id'];
				$data['activate'] = $ArbolNormaIso['attributes']['activate'];
				$data['default_system'] = $ArbolNormaIso['attributes']['default_system'];
				return json_encode(array('success' => 1, 'msg' => $data));
			}
			return json_encode(array('success' => 0, 'msg' => '<label>No se ha encontrado información de la norma ISO.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

	/**
	* Consultar información de un documento ISO dado
	* variable de entrada id_documento_norma_iso
	**/
    public function actionBuscardocumentonormaiso(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());
			if(!Yii::$app->request->post('id_documento_norma_iso')){
				return '<h4><label class = "alert alert-danger" role = "alert">No se ha enviado información del documento.</label><h4>';
			}

			// echo "<pre>";print_r(Yii::$app->user->identity);
            // Se obtiene el id del elemento padre del modulo teniendo en cuenta el perfil del usuario logeado
            $Documento = TipoDocumentoSig::find()
				->distinct()
                ->select('tipo_documento_sig.id_tipo_documento_sig, tipo_documento_sig.codigo, tipo_documento_sig.nombre')
                ->innerJoin('documento_externo', 'tipo_documento_sig.id_tipo_documento_sig = documento_externo.id_tipo_documento_sig 
					AND documento_externo.id_documento_externo = '.Yii::$app->request->post('id_documento_norma_iso').'
					AND documento_externo.activate = 1')
                ->innerJoin('documento_externo_area', 'documento_externo_area.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_area.activate = 1 AND documento_externo_area.id_area = '.Yii::$app->user->identity->id_area)
                ->innerJoin('documento_externo_perfil', 'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("tipo_documento_sig.activate=:activate", [':activate' => 1])
            ->All();
			// echo "<pre>";print_r($Documento);die;
            if(!$Documento){
				return '<h4><label class = "alert alert-warning" role = "alert"><span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span> No tiene acceso a este documento. Por favor solicitelo.<br>'.Yii::$app->params['errores_sistema']['permiso_acceso'].'<br/><br/><span class="label label-danger">Revise configuración del área y perfil en el documento; deben coincidir con las del usuario que inicio ésta sesión</span></label></h4>';
			}

			$DocumentoExterno = DocumentoExterno::findOne(['id_documento_externo' => Yii::$app->request->post('id_documento_norma_iso'), 'activate' => 1]);
			// echo "<pre>";print_r($DocumentoExterno);
			$data = [];$TipoDocumento = [];
			if($DocumentoExterno){
				// echo "<pre>";print_r($DocumentoExterno);
				$data['norma_iso'] = $DocumentoExterno->normaIso->nombre;
				$data['documento'] = $DocumentoExterno->nombre;
				$data['edicion'] = $DocumentoExterno->edicion;
				$data['fecha_edicion'] = $DocumentoExterno->fecha_edicion;
				$data['descripcion'] = $DocumentoExterno->descripcion;

				$array = [];$array_clasificacion = [];
				foreach(Yii::$app->params['id_clasificacion_documento'] AS $key => $value){
					$array[$value] = $key;
				}
				$array_clasificacion[$DocumentoExterno->id_clasificacion] = $array[$DocumentoExterno->id_clasificacion];

				$array_areas = [];
				foreach($DocumentoExterno->documentoExternoAreas AS $datareas){
					if($datareas->activate == 1 && $datareas->area->activate == 1){
						$array_areas[]= $datareas->area->nombre;
					}
				}

				$TipoDocumento[$DocumentoExterno->id_tipo_documento_sig] = $DocumentoExterno->tipoDocumentoSig->nombre;

				// echo "<pre>";print_r($DocumentoExterno->documentoDocumentoExternos);

				if($DocumentoExterno->documentoDocumentoExternos){
					foreach($DocumentoExterno->documentoDocumentoExternos AS $keydoc => $documentos){
						if($documentos->activate == 1){
							$data['documentos'][$keydoc] = [
								'nombre_documento' => $documentos->descripcion,
								'link' => $documentos->nombre,
								'fecha_vencimiento' => $documentos->fecha_vencimiento,
							];
						}
					}
				}else{
					$data['documentos'][0] = [
						'nombre_documento' => $DocumentoExterno->nombre,
						'link' => null,
						'fecha_vencimiento' => null,
					];
				}

				// echo "<pre>";print_r($array_clasificacion);die;

				return $this->renderAjax('documentossig_arboliso', [   
					'datos' => $data,
					'array_clasificacion' => $array_clasificacion,
					'array_areas' => $array_areas,
					'TipoDocumento' => $TipoDocumento,
				]);

				// return json_encode(array('success' => 1, 'msg' => $data));
			}
			return '<h4><label class = "alert alert-warning" role = "alert">No se ha encontrado información del documento ISO.</label><h4>';
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

    public function actionDataindicadorespesv(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->render('IndicadoresPESV', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'controller' => Yii::$app->controller->id, 
                'indicadores' => (new Consultas)->indicadores_pesv(),
                'permisos' => $permisos,
                'tipo' => 'Información indicadores',
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

    public function actionGuardataindicadorpesv(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// echo "<pre>post : ";print_r(Yii::$app->request->post());
			// echo "<pre>get : ";print_r(Yii::$app->request->get());

            if(Yii::$app->request->post('hasEditable')){
                // echo "<pre>";print_r(Yii::$app->request->post()); // die;
                $transaction = Yii::$app->db->beginTransaction();

			    $keyRegistro = Yii::$app->request->get('id_resultado_indicador_pesv');
                $Resultado = ResultadoIndicadorPesv::findOne(['periodo' => Yii::$app->request->get('periodo'), 'id_indicador_pesv' => Yii::$app->request->get('id_indicador_pesv')]);
				// Si ya hay un registro existente
				if($Resultado){
					if(Yii::$app->request->post('planeadas') && (!is_numeric(Yii::$app->request->post('planeadas')) || Yii::$app->request->post('planeadas') <= 0)){
						return json_encode(array('success' => 0, 'msg' => '<label>El valor número planeadas digitado no es válido</label>'));
					}

					if(Yii::$app->request->post('ejecutadas') && (!is_numeric(Yii::$app->request->post('ejecutadas')) || Yii::$app->request->post('ejecutadas') <= 0)){
						return json_encode(array('success' => 0, 'msg' => '<label>El valor número ejecutadas digitado no es válido</label>'));
					}

                    if(Yii::$app->request->post('planeadas')){
                        $Resultado->planeadas = Yii::$app->request->post('planeadas');
                    }

                    if(Yii::$app->request->post('ejecutadas')){
                        $Resultado->ejecutadas = Yii::$app->request->post('ejecutadas');
                    }
				}else{
					$Resultado = new ResultadoIndicadorPesv();
					$Resultado->periodo = Yii::$app->request->get('periodo');
					$planeadas = 0;
					if(Yii::$app->request->post('planeadas')){
						$planeadas = Yii::$app->request->post('planeadas');
					}
					$Resultado->planeadas = $planeadas;

					$ejecutadas = 0;
					if(Yii::$app->request->post('ejecutadas')){
						$ejecutadas = Yii::$app->request->post('ejecutadas');
					}
					$Resultado->ejecutadas = $ejecutadas;

					$Resultado->usuario_id = Yii::$app->user->id;

					$Resultado->fecha_creacion = date('Y-m-d H:i:s');
					$Resultado->activate = 1;
					$Resultado->id_indicador_pesv = Yii::$app->request->get('id_indicador_pesv');
				}

				if(!$Resultado->save()){
					// echo "<pre>";print_r($Resultado->getErrors());
					Yii::error("No se pudo actualizar los datos de indicador: " . print_r($Resultado->getErrors(), true), "error", "application.controller.FortalecimientoController");
					$transaction->rollback();

					$msj_errors = 'No se pudo guardar la informacion por la siguiente causa.';
					foreach($Resultado->getErrors() AS $errors){
						foreach($errors AS $err){
							// echo "errors";print_r($err);
							$msj_errors.='<li><small>'.$err.'</small></li>';
						}
					}
					
					return json_encode(array('success' => 0, 'msg' => '<label>'.$msj_errors.'</label>'));
				}

				$transaction->commit();
				$resp = json_encode(array('success' => 1, 'msg' => '<label>Dato guardado correctamente</label>'));
				
				return $resp;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}
	
    public function actionReporteautogestionpesv(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			preg_match('/\d{4}/', Yii::$app->user->identity->fecha_fin, $matches);
			$year = $matches[0]; // El primer grupo capturado es el año
			$anio_maximo = $year>date("Y")?date("Y"):$year;

			$array_anios = [];
			for($a=date("Y", strtotime(Yii::$app->user->identity->fecha_inicio)); $a<=$anio_maximo; $a++){
				$array_anios[$a] = $a;
			}

			if(Yii::$app->request->post('anio')){
				$anio = Yii::$app->request->post('anio');
			}else{
				$anio = date('Y');
			}

            return $this->render('Reporteautogestionpesv', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'controller' => Yii::$app->controller->id, 
                'data' => (new Consultas)->reporteAutogestionPESV($anio),
				'array_anios' => $array_anios,
				'anio' => $anio,
				'firma' => Empleado::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id])->firma,
				'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

	public function actionPdfreporteautogestionpesv(){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$data = (new Consultas)->reporteAutogestionPESV(Yii::$app->request->get('anio'));

            $mpdf=new mPDF();
            $mpdf->keep_table_proportions = false;
            $mpdf->SetDefaultFontSize(8);
            $mpdf->WriteHTML($this->renderPartial('PDFReporteautogestionpesv', [
				'id_modulo' => $id_modulo['id_elemento'],
				'anio' => Yii::$app->request->get('anio'),
				'data' => $data,
				'firma' => Empleado::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id])->firma,
				'permisos' => $permisos,
            ]));
			$name_file =  Yii::$app->user->identity->id_usuario.'_reporte_autogestion_temp.pdf';
			$mpdf->Output($name_file, 'F');

            // https://reviblog.net/2016/04/18/como-crear-un-archivo-zip-y-forzar-su-descarga-en-php/
            // Creamos un instancia de la clase ZipArchive
            $nombre_zip = date('Y-m-d').'-REPORTE DE AUTO GESTIÓN '.$data['empresa']['nombre'].' AÑO '.Yii::$app->request->get('anio').'.zip';
            $zip = new ZipArchive();
            // Creamos y abrimos un archivo zip temporal
            $zip->open($nombre_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            // // Añadimos un directorio
            // $dir = 'miDirectorio';
            // $zip->addEmptyDir($dir);
            // Añadimos un archivo en la raiz del zip.
            $zip->addFile(realpath(dirname(__FILE__) . '/../web/'.$name_file), date('Y-m-d').'-REPORTE DE AUTO GESTIÓN '.$data['empresa']['nombre'].' AÑO '.Yii::$app->request->get('anio').'.pdf');

			foreach($data['documentacion'] AS $keydoc => $doc){
				if($doc){
					if(file_exists((dirname(__FILE__)).'/../web/uploads/documentossig/'.$doc)){
						$file = realpath(dirname(__FILE__).'/../web/uploads/documentossig/'.$doc);
					}

					$zip->addFile($file, $doc);
				}
			}

            //Añadimos un archivo dentro del directorio que hemos creado
            // $zip->addFile("imagen2.jpg",$dir."/mi_imagen2.jpg");
            // Una vez añadido los archivos deseados cerramos el zip.
            $zip->close();
            // Creamos las cabeceras que forzaran la descarga del archivo como archivo zip.
            header("Content-type: application/octet-stream");
            header("Content-disposition: attachment; filename=$nombre_zip");
            // leemos el archivo creado
            readfile($nombre_zip);
            // Por último eliminamos el archivo temporal creado
            unlink($nombre_zip);//Destruye el archivo temporal
			unlink($name_file);//Destruye el archivo temporal
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        } 
    }
}
