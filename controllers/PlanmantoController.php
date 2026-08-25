<?php

namespace app\controllers;

use Yii;
use app\models\PlanManto;
use app\models\PlanMantoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\NotaAyuda;
use app\models\Parte;
use app\models\Activo;
use app\models\ActivoSearch;
use app\models\ActivoEmpleadoSearch;
use app\models\EmpleadoActivo;


use app\models\TareaTeorica;
use app\models\TareaTeoricaSearch;
use app\models\TareaTeoricaPlanSearch;
use app\models\TareaTeoricaPlanEmpleadoSearch;
use app\models\TareaPolitica;
use app\models\TareaPoliticaSearch;
// use app\models\TareaPoliticaFrecuencia;
use app\models\Tarea;
use app\models\PlanTareaSearch;
use app\models\Frecuencia;
use app\models\SistemaMedida;
use app\models\VariableControl;
use app\models\VariableControlActivo;
use app\models\TareaEstado;
use app\models\Tiempo;
use app\models\Prioridad;
use app\models\Subproceso;
use app\models\Politica;
use app\models\Area;
use app\models\ValorVariableActivo;
use app\models\ValorVariableActivoSearch;
use app\models\ValorVariableActivoIdf;
use app\models\ValorVariableActivoIdfSearch;

use app\models\ValorVariableActivoPre;
use app\models\ValorVariableActivoPreSearch;

use app\models\PlanTrabajo;
use yii\web\UploadedFile;

use yii\db\Query;
use yii\web\JsExpression;

use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;

/**
 * PlanmantoController implements the CRUD actions for PlanManto model.
 */
class PlanmantoController extends Controller
{
	// public function __construct(){
		// //$this->validatePermisosUrl();
	// }
	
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

        $objeto = Yii::$app->user->identity->menu; //echo "<pre>";print_r($objeto);die;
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
     * Displays a single PlanManto model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView()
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


            // echo "<pre>";print_r(Yii::$app->request->get());die;
            $datos = null;
            if(Yii::$app->request->get('id_activo')){
                $datos = $this->actionConsulta_tareas_activo(Yii::$app->request->get('id_activo'));
                $titulo = 'tareas con activo '.Yii::$app->request->get('nombre');
            }else{
                $datos = $this->actionConsulta_activos_tarea(Yii::$app->request->get('id_tarea'));
                $titulo = 'activos con tarea '.Yii::$app->request->get('nombre');
            }

            return $this->renderAjax('view', [
                'id_modulo' => $id_modulo,
                'modulo' => $titulo,
                'datos' => $datos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionAsociaciontareasact(){
        try {
			ini_set('memory_limit', '256M');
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

			// echo "<pre>";print_r($_FILES);
			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 2;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
			 

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_tarea = [];$array_activo = [];$array_variable_activo = [];// $array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_activo[$data[0]] = $data[0];
					$array_tarea[$data[1]] = $data[1];
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[0],
						'ID_TAREA' => $data[1],
					];
				}	

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>ActivosExistentes : ";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar id tarea incluidos en el archivo
				$TareasExistentes = TareaTeorica::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->count();
				// echo "<pre>TareasExistentes : ";echo $TareasExistentes.' = '.count($array_tarea);
				if($TareasExistentes <> count($array_tarea)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY TAREAS QUE NO EXISTEN";
				}

				// Validar qur las acciones de las tareas esten inactivas.
				$TareasExistentes = TareaTeorica::find()
					// ->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->All();
				foreach($TareasExistentes AS $data){
					if($data->accion->activate == 0){
						$array_errores_archivo[] = "LA ACCIÓN INCLUIDA EN LA TAREA <em class = 'text-danger'><u>".$data->id_tarea_teorica."</u></em> ESTA INACTIVA.";
					}
				}


				// echo "<pre>";print_r($array_activo);
				// echo "<pre>";print_r($array_tarea);die;

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// Validar asignacion de tareas - activos
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data['ID_TAREA']]);

					// Consultar si tarea ya esta asignada al activo
					$Asignaciones = PlanManto::find()
						->select('id_plan_trabajo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_tarea_politica', $Tarea->attributes['id_tarea_politica']])
					->count();
					if($Asignaciones > 0){
						$array_errores_archivo[] = "LA TAREA <em class = 'text-danger'><u>".$data['ID_TAREA']."</u></em> YA ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// echo "<pre>";print_r($array_data);die;

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$model = new PlanManto();
					$Activo = Activo::findOne(['codigo' => $data[0]]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data[1]]);

					$model->valor_variable = 0;
					$model->fecha_inicio = date('Y-m-d H:i:s');
					$model->fecha_final = null;
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 1;
					$model->id_activo = $Activo->attributes['id_activo'];
					$model->id_tarea_politica = $Tarea->attributes['id_tarea_politica'];
					$model->f_ultima_ejecucion = null;
					$model->nombre = trim($Tarea->tareaTeorica->accion->nombre).' '.(($Tarea->tareaTeorica->id_parte)?$Tarea->tareaTeorica->parte->nombre:$Tarea->tareaTeorica->complemento0->nombre);
					if(!$model->save()){
						Yii::error("No se pudo guardar la asociacion de tareas - activos: " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar asociación de tareas - activos'));
						exit;
					}
				}

				$transaction->commit();
			}

            $model = new PlanManto();
 
            // Obtener activos ya usadas en planes de mantenimiento
            $activo = Activo::find()
                ->where("activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, ":id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_activo = [];
            foreach ($activo as $key => $value) {
                $usos = PlanManto::find()
                    ->innerJoin('activo', 'activo.id_activo = plan_trabajo.id_activo')
                    ->where("plan_trabajo.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'plan_trabajo.id_activo' ,$value['id_activo']])
                ->count();
                $array_activo[$value['attributes']['id_activo']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de los activos en planes
            $asociaciones_activo = PlanManto::find()
                ->select(['id_activo', 'COUNT(id_tarea_politica) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_activo')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_activo = [];
            foreach ($asociaciones_activo as $key => $value) {
                $array_asociaciones_activo[$value['id_activo']] = ['usos' => $value['usos']];
            }

            // Obtener tareas ya usadas en planes de mantenimiento
            $array_tarea = [];
            foreach ((new Consultas)->lista_tareas() as $key => $value) {
                $usos = PlanManto::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
                    ->where("plan_trabajo.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'plan_trabajo.id_tarea_politica' ,$value['id_tarea_politica']])
                ->count();

                $array_tarea[$value['id_tarea_politica']] = ['padre' => strtoupper(trim($value['padre'])),'nombre' => strtoupper($value['accion'].' '.$value['parte']), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de las tareas en planes
            $asociaciones_tarea = PlanManto::find()
                ->select(['id_tarea_politica', 'COUNT(id_activo) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_tarea_politica')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_tarea = [];
            foreach ($asociaciones_tarea as $key => $value) {
                $array_asociaciones_tarea[$value['id_tarea_politica']] = ['usos' => $value['usos']];
            }

			$politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
				->All();
			$array_politica = [];
			foreach ($politica as $key => $value) {
				$array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
			}

            $searchModelActivo = new ActivoSearch();
            $searchModelActivo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);			
			
            $searchModelTarea = new TareaTeoricaPlanSearch();
            $searchModelTarea->activate = 1; // Se filtra solo las que esta activos
            $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);	
            // $dataProviderTarea->query->andWhere('id_clasificacion <> 1');
            // $dataProviderTarea->pagination->pageSize = 3; 
            return $this->render('asignacion', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Plan Mantenimiento',
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                'searchModelTarea' => $searchModelTarea,
                'dataProviderTarea' => $dataProviderTarea,
                'array_activo' => $array_activo,
                'array_asociaciones_activo' => $array_asociaciones_activo,
                'array_tarea' => $array_tarea,
                'array_asociaciones_tarea' => $array_asociaciones_tarea,
                'permisos' => $permisos,
				'array_politica_manto' => $array_politica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    /**
     * Data formulario para inicializar fechas plan de mantenimiento.
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionFechasprograma(){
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
		
			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}

			if(Yii::$app->request->post('hasEditable')){
				$transaction = Yii::$app->db->beginTransaction();

				// echo "<pre>";print_r(Yii::$app->request->post());
				// echo "<pre>";print_r(Yii::$app->request->get());
				// echo "<pre>";print_r($plan->attributes);
				// die;
				
				// validar envió de información necesaria para realizar la actualización. Esta información no depende del usuario
				if(
					!Yii::$app->request->get('editableKey') || 
					empty(Yii::$app->request->get('editableKey'))
				){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar la información necesario para realizar la actualización.<label>']);
					exit;
				}


				if(!Yii::$app->request->post('valor_variable') || empty(Yii::$app->request->post('valor_variable'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar el valor de la variable para actualizar.<label>']);
					exit;
				}

				if(!Yii::$app->request->post('hijas') || empty(Yii::$app->request->post('hijas'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.<label>']);
					exit;
				}

				$keyRegistro = Yii::$app->request->get('editableKey');
				$plan = PlanManto::findOne($keyRegistro);

				// echo $plan->attributes['valor_variable']." >= ".Yii::$app->request->post('valor_variable');die;
				if($plan->attributes['valor_variable'] >= Yii::$app->request->post('valor_variable')){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor digitado debe ser mayor que el valor actual.<label>']);
				}

				if(!$plan->activo['fecha_inicio_operacion']){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe establecer la fecha de inicio de operación del activo.<label>']);
				}				
				
				$plan->valor_variable = Yii::$app->request->post('valor_variable');
				
				if(!$plan->save()){
					Yii::error("No se pudo asignar fecha inicio plan manto: " . print_r($plan->getErrors(), true), "error", "application.controller.PlanmantoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));
				}

				$Tareas = (new Consultas)->hijosTarea($plan->attributes['id_tarea_politica']);
				$array_tarea = [];
				foreach(explode(',',$Tareas['ids']) AS $value){
					$array_tarea[$value] = $value;
				}

				// Se descarta el id_tarea elegida, porque ya se inicializo mas arriba.
				unset($array_tarea[$plan->attributes['id_tarea_politica']]);

				// echo "<pre>keyRegistro: ";print_r($keyRegistro);
				// echo "<pre>valor_variable: ";print_r($plan->attributes['valor_variable']);
				// echo "<pre>keyRegistro: ";print_r($id_estructura_arbol->attributes['id_estructura_arbol']);
				// echo "<pre>array_tarea: ";print_r($array_tarea);die;
				foreach($array_tarea AS $id_tarea_pol => $tarea){
					// echo "<pre>=>$id_tarea_pol : ";print_r($tarea);
					$plan_hijo = PlanManto::findOne(['id_activo' => $plan->attributes['id_activo'], 'id_tarea_politica' => $id_tarea_pol]);
					// Si la tarea esta incluida en un plan.
					if($plan_hijo){
						// Si la tarea no esta inicializada o el usuario decide incluir las hijas
						if($plan_hijo->valor_variable == 0 || Yii::$app->request->post('hijas') == 'S'){
							$plan_hijo->valor_variable = $plan->attributes['valor_variable'];
							if(!$plan_hijo->save()){
								Yii::error("No se pudo asignar fecha inicio plan manto hijo: " . print_r($plan_hijo->getErrors(), true), "error", "application.controller.PlanmantoController");
								$transaction->rollback();   
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información plan manto hijo</label>')); 
							}
						}
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Dato guardado correctamente</label>'));
			}

			if(!Yii::$app->request->post('lista_vehiculos')){
				if(Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario]){
					$id_activo = Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario];
					$var_control = Yii::$app->session["variable_control-".Yii::$app->user->identity->id_usuario];
				}else{
					Yii::$app->session->open();
					Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario] = '-1';
					Yii::$app->session["variable_control-".Yii::$app->user->identity->id_usuario] = '-1';

					$id_activo = Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario];
					$var_control = Yii::$app->session["variable_control-".Yii::$app->user->identity->id_usuario];
				}
			}else{
				Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->post('lista_vehiculos');
				Yii::$app->session["variable_control-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->post('variable_control');
				$id_activo = Yii::$app->session["lista_vehiculos-".Yii::$app->user->identity->id_usuario];
				$var_control = Yii::$app->session["variable_control-".Yii::$app->user->identity->id_usuario];
			}

			// echo "<pre>";print_r((new Consultas)->CalculoIncrementoEstimadoDiario($id_activo, $var_control)[$id_activo][$var_control]);die;

			$searchModel = new PlanMantoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			$dataProvider->query->andWhere('plan_trabajo.id_activo = '.$id_activo);
			$dataProvider->query->andWhere('variable_control_activo.id_variable_control = '.$var_control);

			return $this->render('inicializar', [
				'id_modulo' => $id_modulo,
				'model' => $dataProvider,
				'array_nota_ayuda' => $array_nota_ayuda,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'vehiculo_consultado' => $id_activo,
				'variable_consultada' => $var_control,
				'info_var_ctrl' => (new Consultas)->CalculoIncrementoEstimadoDiario($id_activo, $var_control)[$id_activo][$var_control],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado tareas',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Data formulario para inicializar fechas plan de mantenimiento.
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionActualizarvalorvariable(){
        try {
			// Buscar plan manto activo de la tarea 
			$PlanManto = PlanManto::find()
				->where("id_plan_trabajo=:id_plan_trabajo ", [":id_plan_trabajo" => Yii::$app->request->post('id_plan_trabajo')])
			->One();
			// echo "<pre>";print_r($PlanManto);die;
			$PlanManto->valor_variable = number_format(Yii::$app->request->post('valor_variable'),0,'.','');
			if(!$PlanManto->save()){
				Yii::error("Error al actualizar el valor de la variable en el programa de mantenimiento " . print_r($PlanManto->getErrors(), true), "error", "application.controller.PlanMantoController");
				// $transaction->rollback();
				echo json_encode(array('success' => 0, 'msg' => 'Error al actualizar el valor de la variable en el programa de mantenimiento'));
				exit;
			}
			return json_encode(array('success' => 1, 'msg' => '<label>Se asigno valores correctamente</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Consultar cronograma de mantenimiento generado
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionCronogramaprograma(){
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

            $datosplan = '';
            if(Yii::$app->request->post('lista_vehiculos')){
                $fecha_inicio = Yii::$app->request->post('fecha_inicio');
                $fecha_final = Yii::$app->request->post('fecha_final');
                $datosplan = (new consultas)->cronograma_preventivo(
                                Yii::$app->request->post('lista_vehiculos'),
                                $fecha_inicio,
                                $fecha_final,
								Yii::$app->params['id_area_gestion_activos']
                            );
            }

			return $this->render('cronograma', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'items' => $datosplan,
                'vehiculo_consultado' => Yii::$app->request->post('lista_vehiculos'),
                'fecha_inicio' => isset($fecha_inicio)?$fecha_inicio:null,
                'fecha_final' => isset($fecha_final)?$fecha_final:null,
                'permisos' => $permisos,
			]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
	}
	
    /**
     * Se genera cronograma de mantenimiento teniendo en cuenta proyecciones.
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionGeneracionprograma(){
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

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}
			
			$Prioridad = Prioridad::find()
				->where("activate=:activate AND uso='Ot'", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_prioridad = [];
			foreach ($Prioridad as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));
				
				$array_prioridad[$value['attributes']['id_prioridad']] = $label;
			}

			$Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->where("id_area=:id_area AND id_empresa=:id_empresa AND subproceso.activate=:activate", [":id_area" => Yii::$app->params['id_area_gestion_activos'], ":id_empresa" => Yii::$app->user->identity->id_empresa,":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_subproceso = [];
			foreach ($Subproceso as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));
				
				$array_subproceso[$value['attributes']['id_subproceso']] = $label;
			}
			
			$VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			} 

			// echo "<pre>get = ";print_r(Yii::$app->request->get('params'));
			// echo "<pre>post = ";print_r(Yii::$app->request->post());
			// die;

			$fecha_inicio = '';
			$variable_control = '%';
			if(Yii::$app->request->get('params')['lista_vehiculos'])
				$lista_vehiculos = Yii::$app->request->get('params')['lista_vehiculos'];
			if(Yii::$app->request->post('lista_vehiculos'))
				$lista_vehiculos = Yii::$app->request->post('lista_vehiculos');
		

			if(Yii::$app->request->get('params')['fecha_final'])
				$fecha_final = Yii::$app->request->get('params')['fecha_final'];
			if(Yii::$app->request->post('fecha_final'))
				$fecha_final = Yii::$app->request->post('fecha_final');	

			if(!$lista_vehiculos){
				$id_activo = '';
				$fecha_final = '';
			}else{
				$id_activo = $lista_vehiculos;
			}

			$datosplan = [];
			if($lista_vehiculos){
				$datosplan = (new consultas)->plan_mantenimiento('generar', $id_activo, $variable_control, $fecha_final, Yii::$app->params['id_area_gestion_activos']);

				foreach((array)$datosplan AS $id_key => $tarea){
					$lista_variable_control[$tarea['variable_control']] = $tarea['variable_control'];
					$lista_tipo_politica[$tarea['tipo_politica']] = $tarea['tipo_politica'];

					$datosProyeccion = $this->CronogramaProyeccionPlan($tarea, $fecha_final, null);
					
					$count = count($datosProyeccion ?? []);
					if($count > 0){
						$items[] = $tarea;
					}
				}
				$datosplan = $items;
			}

			$searchModel = new PlanMantoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('generacion', [
				'id_modulo' => $id_modulo,
				'array_nota_ayuda' => $array_nota_ayuda,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'vehiculo_consultado' => $id_activo,
				'fecha_inicio' => null,
				'fecha_final' => $fecha_final,
				'lista_variable_control' => $lista_variable_control,
				'lista_tipo_politica' => $lista_tipo_politica,					
				'array_prioridad' => $array_prioridad,
				'array_subproceso' => $array_subproceso,
				'array_variable_control' => $array_variable_control,
				'items' => $datosplan,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado tareas',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
	
    /**
     * Se reprograma programa de mantenimiento de las tareas ya generada.
	 * @return Lista de tareas del plan generado
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionReprogramacionprograma(){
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
		
			$VariableControl = VariableControl::find()
				->where("id_empresa=:id_empresa AND activate=:activate", [":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			} 

			Yii::$app->session->open();			
			if(Yii::$app->request->post()){
				$id_activo = Yii::$app->request->post('lista_vehiculos');
				$variable_control = Yii::$app->request->post('variable_control');
				$fecha_inicial = Yii::$app->request->post('fecha_inicial');
				$fecha_final = Yii::$app->request->post('fecha_final');

				Yii::$app->session['id_activo-'.Yii::$app->user->id] = $id_activo;
				Yii::$app->session['fecha_inicial-'.Yii::$app->user->id] = $fecha_inicial;
				Yii::$app->session['fecha_final-'.Yii::$app->user->id] = $fecha_final;
				Yii::$app->session['variable_control-'.Yii::$app->user->id] = $variable_control;
			}else{
				$id_activo = Yii::$app->session['id_activo-'.Yii::$app->user->id]?Yii::$app->session['id_activo-'.Yii::$app->user->id]:'-1';
				$fecha_inicial = Yii::$app->session['fecha_inicial-'.Yii::$app->user->id]?Yii::$app->session['fecha_inicial-'.Yii::$app->user->id]:null;
				$fecha_final = Yii::$app->session['fecha_final-'.Yii::$app->user->id]?Yii::$app->session['fecha_final-'.Yii::$app->user->id]:null;
				$variable_control = Yii::$app->session['variable_control-'.Yii::$app->user->id]?Yii::$app->session['variable_control-'.Yii::$app->user->id]:'';
			}
			
			if(Yii::$app->session['id_activo-'.Yii::$app->user->id]){
				if(Yii::$app->session['id_activo-'.Yii::$app->user->id] == '%')
					$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']." AND variable_control.id_variable_control = $variable_control AND tarea.fecha_propuesta BETWEEN '$fecha_inicial' AND '$fecha_final'";
				else
					$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']." AND activo.id_activo = $id_activo AND variable_control.id_variable_control = $variable_control AND tarea.fecha_propuesta BETWEEN '$fecha_inicial' AND '$fecha_final'";
			}else{
				$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']." AND activo.id_activo = -1";
			}

			$ied = VariableControlActivo::find()
				->where("activate=:activate AND id_variable_control=:id_variable_control AND id_activo=:id_activo", 
					[":activate" => 1, "id_variable_control" => $variable_control, ':id_activo' => $id_activo]
				)
			->One();

            $searchModel = new PlanTareaSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			$dataProvider->query->andWhere($cond);
			return $this->render('reprogramacion', [
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',			
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
				'id_modulo' => $id_modulo,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'vehiculo_consultado' => $id_activo,
				'fecha_inicial' => $fecha_inicial,
				'fecha_final' => $fecha_final,
				'variable_consultada' => $variable_control,
				'array_variable_control' => $array_variable_control,
				'ied' => $ied?$ied:null,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Consultar programa de mantenimiento no generado
     * @return Lista de tareas a ejecutar en un periodo de tiempo
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionProgramanogenerado(){
        try {
			// ini_set('memory_limit', '128M');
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

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}	

			$objetos = new FuncionesController();
            $datosplan = [];
		   
			
			if(Yii::$app->request->get('params')['lista_vehiculos'])
				$lista_vehiculos = Yii::$app->request->get('params')['lista_vehiculos'];
			if(Yii::$app->request->post('lista_vehiculos'))
				$lista_vehiculos = Yii::$app->request->post('lista_vehiculos');			
			
			if(Yii::$app->request->get('params')['fecha_inicio'])
				$fecha_inicio = Yii::$app->request->get('params')['fecha_inicio'];
			if(Yii::$app->request->post('fecha_inicio'))
				$fecha_inicio = Yii::$app->request->post('fecha_inicio');			

			if(Yii::$app->request->get('params')['fecha_final'])
				$fecha_final = Yii::$app->request->get('params')['fecha_final'];
			if(Yii::$app->request->post('fecha_final'))
				$fecha_final = Yii::$app->request->post('fecha_final');	


            if($lista_vehiculos){
				$i = 0;
				$lista_variable_control = [];
				$lista_tipo_politica = [];
				$lista_variable = $this->actionVariableactivo($lista_vehiculos);
				foreach(json_decode($lista_variable) AS $id_variable => $variable){
					$lista_variable_control[$variable] = $variable;
					$data_tarea = (new consultas)->plan_mantenimiento('nogenerado', $lista_vehiculos, $id_variable, null, Yii::$app->params['id_area_gestion_activos']);

					foreach((array)$data_tarea AS $id_key => $tarea){
						$datosProyeccion = $this->CronogramaProyeccionPlan($tarea, $fecha_final, $fecha_inicio);
						$lista_tipo_politica[$tarea['tipo_politica']] = $tarea['tipo_politica'];
						foreach($datosProyeccion AS $key => $value){
							$datosplan[$i] = [
								'politica_mantenimiento' => $tarea['política_mantenimiento'],
								'parte' => $tarea['parte'],
								'tarea' => $tarea['tarea'],
								'tipo_politica' => $tarea['tipo_politica'],
								'frecuencia' => $tarea['frecuencia'],
								'tiempo_caracterizacion' => $tarea['tiempo_ejecucion'],
								'agrupacion_tarea' => $tarea['agrupacion_tarea'],
								'activo' => $tarea['activo'],
								'fecha_ejecución' => $value['fecha_ejecucion'],
								'mes' => date('m', strtotime($value['fecha_ejecucion'])),
								'dia' => date('d', strtotime($value['fecha_ejecucion'])),
								'nombre_dia' => $objetos->nombreDia(date('w', strtotime($value['fecha_ejecucion']))),
								'variable_control' => $variable,
								'vlr_variable_ejecución' => number_format($value['vlr_actual_var']),
							];
							$i++;
						}
					}
				}
            }

			return $this->render('programaNoGenerado', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',
				'array_nota_ayuda' => $array_nota_ayuda,
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'items' => $datosplan,
                'vehiculo_consultado' => $lista_vehiculos,
                'fecha_inicio' => isset($fecha_inicio)?$fecha_inicio:null,
                'fecha_final' => isset($fecha_final)?$fecha_final:null,
				'lista_variable_control' => $lista_variable_control,
				'lista_tipo_politica' => $lista_tipo_politica,
                'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
	}

    public function actionCreacion_planmanto(){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();
                $msg = '';
                switch (Yii::$app->request->post('fuente')) {
                    case 'creacion':
                        // Se recorre activos elegidas por el usuario.
                        foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                            // Se recorre tareas elegidas por el usuario.
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                if(!$this->insertarPlanManto($id_activo, $id_tarea, $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el plan manto con tarea_politica id: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                        }

                        $msg = '<label>Se creo lo(s) plane(s) de mantenimiento correctamente</label>';
                        break;
                    case 'edicion':
                        $array_elegidas = [];$array_usadas = [];$array_existentes = [];

                        // Si se edita un activo
						$count = count(json_decode(Yii::$app->request->post('activos')) ?? []);
                        if($count == 1){
                            $id_activo = json_decode(Yii::$app->request->post('activos'))[0];
                            // tareas existentes en bd
                            $tarea_existente = PlanManto::find()
                                ->where("id_activo=:id_activo AND activate=:activate", [':id_activo' => $id_activo, ':activate' => 1])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }

                            // tareas elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                $array_elegidas[$id_activo.'-'.$id_tarea] = $id_activo.'-'.$id_tarea;
                            }
                    
                            // tareas teoricas incluidas en tareas de mantenimiento
                            $tarea_usada = PlanManto::find()
                                ->select('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                                ->innerJoin('tarea', 'plan_trabajo.id_tarea_politica = tarea.id_tarea_politica AND tarea.id_activo = plan_trabajo.id_activo')
								->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND id_estado NOT IN ('.Yii::$app->params['estado_cierre'].','.Yii::$app->params['estado_anulada'].')')
                                ->where("plan_trabajo.id_activo=:id_activo AND plan_trabajo.activate=:activate", [':id_activo' => $id_activo, ':activate' => 1])
                                ->groupBy('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                            ->All();
                            foreach ($tarea_usada as $key => $value){
                                $array_usadas[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }
                        }

                        // Si se edita una tarea
						$count = count(json_decode(Yii::$app->request->post('tareas')) ?? []);
                        if($count == 1){
                            $id_tarea_politica = json_decode(Yii::$app->request->post('tareas'))[0];

                            // tareas teoricas existentes en bd
                            $tarea_existente = PlanManto::find()
                                ->where("id_tarea_politica=:id_tarea_politica AND activate=:activate", [':id_tarea_politica' => $id_tarea_politica, ':activate' => 1])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }

                            // activos elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                                $array_elegidas[$id_activo.'-'.$id_tarea_politica] = $id_activo.'-'.$id_tarea_politica;
                            }

                            // // tareas teoricas incluidas en tareas de mantenimiento
                            // $tarea_usada = PlanManto::find()
                                // ->select('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                                // ->innerJoin('tarea', 'plan_trabajo.id_tarea_politica = tarea.id_tarea_politica')
                                // ->where("plan_trabajo.id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea_politica])
                                // ->groupBy('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                            // ->All();
                            // foreach ($tarea_usada as $key => $value){
                                // $array_usadas[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            // }
                        }

                        $array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
                        $array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);

                        // echo "<pre>array_existentes: ";print_r($array_existentes);
                        // echo "<pre>array_elegidas: ";print_r($array_elegidas);
                        // echo "<pre>array_usadas: ";print_r($array_usadas);
                        // echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
                        // echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
                        // die;

						$count = count($array_crear ?? []);
                        if($count > 0){
                            foreach ($array_crear as $key => $value) {
                               $datos = explode('-', $value);
                                if(!$this->insertarPlanManto($datos[0], $datos[1], $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el plan manto con tarea_politica id: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                            $msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
                        }

						$count = count($array_borrar ?? []);
                        if($count > 0){
                            foreach ($array_borrar as $key => $value) {
                                $datos = explode('-', $value);
                                // PlanManto::deleteAll('id_activo=:id_activo AND id_tarea_politica=:id_tarea_politica', ['id_activo' => $datos[0], ':id_tarea_politica' =>  $datos[1]]);
								PlanManto::updateAll(['activate' => 0], "id_activo = ".$datos[0]." AND id_tarea_politica = ".$datos[1]);
							}
                            $msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
                        }

						$count1 = count($array_crear ?? []);
						$count2 = count($array_borrar ?? []);
                        if($count1 == 0 && $count2 == 0){
                            $msg = '<label>Se guardó correctamente sin cambios<br><span class="text-danger" style="font-size:0.7em"><em>las tarea usadas no se pueden borrar</em></span></label>';
                        }

                        if($count1 > 0 && $count2 == 0){
                            $msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
                        }

                        if($count1 == 0 && $count2 > 0){
                            $msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
                        }

                        if($count1 > 0 && $count2 > 0){
                            $msg = '<label>Se crea y elimina tarea(s) correctamente</label>';
                        }

                        break;
                    default:
                        return $this->render('error', [
                            'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                            'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                        ]);
                        break;
                }
                $transaction->commit();
                echo json_encode(array('success' => 1, 'msg' => $msg));exit;
            }else{
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para crear plan manto</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function insertarPlanManto($id_activo, $id_tarea, $transaction){
        try {
            // echo "\nid_activo => ".$id_activo;// echo "\nid_tarea => ".$id_tarea;
            date_default_timezone_set('America/Bogota');
            $frecuencia = Frecuencia::find()
                ->innerJoin('tarea_politica_frecuencia', 'tarea_politica_frecuencia.id_frecuencia = frecuencia.id_frecuencia')
                ->where("tarea_politica_frecuencia.id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea])
            ->One();

            $Tarea = TareaTeorica::find()
                ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
                ->where("tarea_politica.id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea])
            ->One();


            $model = new PlanManto();
            $model->id_activo = $id_activo;
            $model->id_tarea_politica = $id_tarea;
            $model->nombre = $Tarea['attributes']['complemento'];
            $model->valor_variable = 0;
            $model->f_ultima_ejecucion = null;
            $model->fecha_inicio = date('Y-m-d H:i:s');
            $model->fecha_final = date('Y-m-d H:i:s');          
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            if(!$model->save()){
                print_r($model->getErrors());
                Yii::error('No se pudo crear el plan de manto con tarea '. $id_tarea . print_r($model->getErrors(), true), "error", "application.controller.PlanmantoController");
                $transaction->rollback();
            }
            return true;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    public function actionConsulta_tareas_activo($id_activo = null){
        try {
            if(Yii::$app->request->post() || $id_activo){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_activo = Yii::$app->request->post('id');

                $activo = Activo::findOne($id_activo);

                $tareas = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica AND tarea_politica.activate=1')
                    ->innerJoin('plan_trabajo', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica AND plan_trabajo.activate=1')
                    ->where("plan_trabajo.id_activo=:id_activo", [':id_activo' => $id_activo])
                    ->andWhere("tarea_teorica.activate=:activate", [':activate' => 1])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($tareas as $key => $value){
                    $array[$value->tareaPoliticas[0]->id_tarea_politica] = ['id_tarea' => $value->tareaPoliticas[0]->id_tarea_politica, 'tarea' =>  TRIM($value->accion->nombre).' '.($value->parte->nombre?TRIM($value->parte->nombre):TRIM($value->complemento0->nombre))];

                    $array_nombre[$value->tareaPoliticas[0]->id_tarea_politica] = (TRIM($value->accion->nombre).' '.($value->parte->nombre?TRIM($value->parte->nombre):TRIM($value->complemento0->nombre))).' '.$activo['attributes']['nombre'].'('.$activo['attributes']['codigo'].')';
                }

                if(Yii::$app->request->post('id'))
                    return json_encode($array);
                else
                    return $array_nombre;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        } 
    }

    public function actionConsulta_activos_tarea($id_tarea = null){
        try {
            if(Yii::$app->request->post() || $id_tarea){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_tarea = Yii::$app->request->post('id');

                $tarea_teorica = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
                    ->where("tarea_politica.id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea])
                ->One();

                $activos = Activo::find()
                    ->innerJoin('plan_trabajo', 'plan_trabajo.id_activo = activo.id_activo AND plan_trabajo.activate = 1')
                    ->where("id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($activos as $key => $value){
                    $array[$value['id_activo']] = ['id_activo' => $value['id_activo'], 'activo' => $value['nombre'].'('.$value['codigo'].')'];

                    $array_nombre[$value['id_activo']] = $tarea_teorica['attributes']['complemento'].' '.$value['nombre'].'('.$value['codigo'].')';
                }

                if(Yii::$app->request->post('id'))
                    return json_encode($array);
                else
                    return $array_nombre;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        } 
    }

    public function actionEdicionasignacion(){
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
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }
			
            if(Yii::$app->request->post('id_activo')){
                Yii::$app->session->open(); 
                Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id] = Yii::$app->request->post('id_activo');
                $id_activo = Yii::$app->request->post('id_activo');

                Yii::$app->session['vehiculo-id_tarea_teorica-'.Yii::$app->user->id] = null;
                $id_tarea_teorica = Yii::$app->session['vehiculo-id_tarea_teorica-'.Yii::$app->user->id];

                Yii::$app->session['vehiculo-nombre-'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id]){
                Yii::$app->session['vehiculo-id_tarea_politica-'.Yii::$app->user->id] = null;
                $id_activo = Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id];
                $nombre = Yii::$app->session['vehiculo-nombre-'.Yii::$app->user->id];
            }

            if(Yii::$app->request->post('id_tarea_politica')){
                Yii::$app->session->open();
                Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id] = null;
                $id_activo = Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id];

                Yii::$app->session['vehiculo-id_tarea_politica-'.Yii::$app->user->id] = Yii::$app->request->post('id_tarea_politica');
                $id_tarea_politica = Yii::$app->request->post('id_tarea_politica');

                Yii::$app->session['vehiculo-nombre-'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }
            
            if(Yii::$app->session['vehiculo-id_tarea_politica-'.Yii::$app->user->id]){
                $id_tarea_politica = Yii::$app->session['vehiculo-id_tarea_politica-'.Yii::$app->user->id];
                Yii::$app->session['vehiculo-id_activo-'.Yii::$app->user->id] = null;
                $nombre = Yii::$app->session['vehiculo-nombre-'.Yii::$app->user->id];
            }           

            if(isset($id_tarea_politica)){
                $searchModelActivo = new ActivoSearch();
                $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Activos';
            }

            if(isset($id_activo)){
                // $searchModelTarea = new TareaTeoricaSearch();
				$searchModelTarea = new TareaTeoricaPlanSearch();
                $searchModelTarea->activate = 1; // Se filtra solo los que esta activos
                $searchModelTarea->id_clasificacion = Yii::$app->params['id_area_gestion_activos']; // Se filtra solo las de clasificación técnica
                $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Tareas';
            }

			$politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_politica = [];
			foreach ($politica as $key => $value) {
				$array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
			}

            $model = new TareaTeorica();
            return $this->render('edicionAsignaciones', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelActivo' => isset($searchModelActivo)?$searchModelActivo:null,
                'dataProviderActivo' => isset($dataProviderActivo)?$dataProviderActivo:null,           
                'id_tarea' => isset($id_tarea_politica)?$id_tarea_politica:null,
                'searchModelTarea' => isset($searchModelTarea)?$searchModelTarea:'',
                'dataProviderTarea' => isset($dataProviderTarea)?$dataProviderTarea:'',
                'id_activo' => isset($id_activo)?$id_activo:null,
                'nombre' => $nombre,
                'permisos' => $permisos,
				'array_politica_manto' => $array_politica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Data de las variables de control asignada a un activo.
	 * Recibe parametro cuando se usa el metodo en el programa sin generar plan.
     * @return Lista variables de control asignada a un activo
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionVariableactivo($id_activo = null){
        try {	
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

		    if (Yii::$app->user->identity && !Yii::$app->request->post() && !$id_activo) {
                return $this->redirect(["site/menu"]);
            }

			if(!$id_activo){
				// $id_activo = Yii::$app->request->post('id_activo');
				$id_activo = 'AND activo.id_activo = '.Yii::$app->request->post('id_activo');
			}else{
				if($id_activo == '%'){
					$id_activo = '';
				}else{
					$id_activo = 'AND activo.id_activo = '.$id_activo;
				}
			}

			$VariableControl = VariableControl::find()
				->select('variable_control.id_variable_control, variable_control.nombre, variable_control.id_sistema_medida')
				->innerJoin('variable_control_activo', 'variable_control.id_variable_control = variable_control_activo.id_variable_control')
				// ->innerJoin('activo','activo.id_activo = variable_control_activo.id_activo and activo.id_activo = '.$id_activo )
				->innerJoin('activo','activo.id_activo = variable_control_activo.id_activo '.$id_activo)
				->where("variable_control.activate=:activate", [":activate" => 1])
				->groupBy('variable_control.id_variable_control, variable_control.nombre, variable_control.id_sistema_medida')
				->orderBy(['variable_control.nombre' => SORT_ASC])
			->All();
				
			$array_variable_control = [];
			foreach ($VariableControl as $key => $value) {
				$array_variable_control[$value->id_variable_control] = $value->nombre;
				
				// $ied = VariableControlActivo::findOne(['id_variable_control' => $value->id_variable_control]);
				// echo '<pre>';print_r($ied['attributes']['ied_estimado_diario']);
			}
			
			return json_encode($array_variable_control);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionAsignacionvalorinicial(){
		try {
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

		    if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }
	
			$transaction = Yii::$app->db->beginTransaction();
			// echo "<pre>";print_r(Yii::$app->request->post('valorvariable'));die;
			
			if(!Yii::$app->request->post('hijas') || empty(Yii::$app->request->post('hijas'))){
				return json_encode(['success'=> '0', 'msg'=>'<label>Se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.<label>']);
				exit;
			}
			
			$planes = explode(";", trim(Yii::$app->request->post('id_plan'),';'));
			foreach($planes as $id_plan => $plan){
				$model_plan = PlanManto::findOne($plan);
				$model_plan->valor_variable = Yii::$app->request->post('valorvariable');
				if(!$model_plan->save()){
					Yii::error("No se pudo asignar fecha inicio plan manto: " . print_r($model_plan->getErrors(), true), "error", "application.controller.PlanmantoController");
					$transaction->rollback();   
					return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));
				}
				
				// Asignar valor a tareas hijas
				$Tareas = (new Consultas)->hijosTarea($model_plan->attributes['id_tarea_politica']);
				$array_tarea = [];
				foreach(explode(',',$Tareas['ids']) AS $value){
					$array_tarea[$value] = $value;
				}

				// Se descarta el id_tarea elegida, porque ya se inicializo mas arriba.
				unset($array_tarea[$model_plan->attributes['id_tarea_politica']]);

				foreach($array_tarea AS $id_tarea_pol => $tarea){
					// echo "<pre>=>$id_tarea_pol : ";print_r($tarea);
					$plan_hijo = PlanManto::findOne(['id_tarea_politica' => $id_tarea_pol]);
					// Si la tarea esta incluida en un plan.
					if($plan_hijo){
						// Si la tarea no esta inicializada o el usuario decide incluir las hijas
						if($plan_hijo->valor_variable == 0 || Yii::$app->request->post('hijas') == 'S'){								
							$plan_hijo->valor_variable = Yii::$app->request->post('valorvariable');
							if(!$plan_hijo->save()){
								Yii::error("No se pudo asignar fecha inicio plan manto hijo: " . print_r($plan_hijo->getErrors(), true), "error", "application.controller.PlanmantoController");
								$transaction->rollback();   
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información plan manto hijo</label>')); 
							}
						}
					}
				}
			}
			$transaction->commit();
			return json_encode(array('success' => 1, 'msg' => '<label>Se asigno valores correctamente</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
	
	public function actionPlanproyectado(){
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

		    if (Yii::$app->request->get()) {
				$data_model = (array)json_decode(base64_decode(Yii::$app->request->get('model')));
				// echo "<pre>";print_r($data_model);print_r(Yii::$app->request->get('fecha_final'));die;
				$datos_proyeccion = $this->CronogramaProyeccionPlan($data_model, Yii::$app->request->get('fecha_final'));
				$array = [];
				foreach($datos_proyeccion AS $data){
					$array[$data['fecha_ejecucion']] = [
						'vlr_actual_var' => $data['vlr_actual_var'],
					];
				}

				return $this->renderAjax('viewProyeccion', [
					'id_modulo' => $id_modulo,
					'modulo' => $titulo,
					'datos' => $data_model,
					'array_datos' => $array,
					'id_area' => Yii::$app->request->get('id_area'),
				]);
            }else{
				return json_encode(array('success' => 0, 'msg' => '<label>Datos no enviados para consultar proyección</label>'));
				exit();
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Crea cronograma proyectado de las tareas del programa de mantenimiento
    **/
	public function CronogramaProyeccionPlan($array, $fecha_final, $fecha_inicio=null){
		// ini_set('memory_limit','-1');
		// ini_set('max_execution_time', 300);
		try {
			// echo "<pre>->";print_r($array); // die;
			$array_data = [];$i = 0;
			$fecha_ejecucion = $array['fecha_ejecucion'];
			$dias_incremento = ($array['valor_frecuencia']/$array['incr_est_diario'])>0?($array['valor_frecuencia']/$array['incr_est_diario']):1;
			$vlr_actual_var = $array['vlr_var_ejecucion'];			

			$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
			$dif_dias = $interval->format('%R%a');
			// Si la diferencia entre las fecha es mayor o cero se proyecta ejecuciones
			while($dif_dias >= 0){
				// Se limita cronograma si se pasa una fecha de inicio. 
				// Sino se toma desde la fecha del parametro $array . Para esto se pone diferencia en 0 para evadir condicion if
				if($fecha_inicio){// die('-');
					$diferencia = date_diff(date_create($fecha_inicio), date_create($fecha_ejecucion));
				}else{
					$diferencia = date_diff(date_create($fecha_ejecucion), date_create($fecha_ejecucion));
				}

				// Solo se toma en cuenta los registros de variable de control que sean mayores a la ultima generación
				if($diferencia->format('%R%a') >= 0 && $array['max_valor_variable_generado'] < $vlr_actual_var){
					$array_data[$i] = [
						'id_plan_trabajo' => $array['id_plan_trabajo'],
						'id_tarea_politica' => $array['id_tarea_politica'],
						'id_tarea_teorica' => $array['id_tarea_teorica'],
						'fecha_ejecucion' => $fecha_ejecucion,
						'incr_est_diario' => $array['incr_est_diario'],
						'id_variable_control' => $array['id_variable_control'],
						'dias_incremento' => $dias_incremento,
						'vlr_actual_var' => $vlr_actual_var,
						'id_activo' => $array['id_activo'],
					];
				}

				$vlr_actual_var = $vlr_actual_var + ($dias_incremento*$array['incr_est_diario']);
				$fecha_ejecucion = date('Y-m-d', strtotime ( "+".floor($dias_incremento)." days" , strtotime ($fecha_ejecucion)));
				$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
				$dif_dias = $interval->format('%R%a');
				$i++;
			}
			// echo "<pre>";print_r($array_data);die;
			return $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    ** Consultar tareas del plan de mantenimiento que se encuentran pendientes
    **/
	public function actionTareaspendientes(){
        try {
		    if (!Yii::$app->user->identity) {
                return $this->redirect(["site/menu"]);
            }

			if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				$act = explode('<||>', trim(Yii::$app->request->post('data'),'<||>'));
				$array_tareas = [];
				foreach ($act as $key => $value) {
					// Convetir obj a un array
					$data_model = json_decode(json_encode(json_decode(base64_decode($value))), true );
					// Buscar iguales a la elegida
					$tareas = Tarea::find()
						->join('INNER JOIN', 'tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea')
						->where("id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo AND tarea.activate=:activate AND tarea_estado.activate=:activate AND tarea_estado.id_estado<>:id_estado", [
								"id_activo" => $data_model['id_activo'],
								"id_tarea_politica" => $data_model['id_tarea_politica'],
								":activate" => 1,
								":id_estado" => Yii::$app->params['estado_cierre']
							])
					->One();
					if($tareas){
						if($tareas->tareaPolitica->tareaTeorica->parte->nombre)
							$array_tareas[] = $tareas->tareaPolitica->tareaTeorica->accion->nombre.' '.trim($tareas->tareaPolitica->tareaTeorica->parte->nombre);
						if($tareas->tareaPolitica->tareaTeorica->complemento0->nombre)
							$array_tareas[] = $tareas->tareaPolitica->tareaTeorica->accion->nombre.' '.trim($tareas->tareaPolitica->tareaTeorica->complemento0->nombre);
					}
				}

				return json_encode(array('success' => 1, 'msg' => $array_tareas));
				$transaction->commit();
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Generar tareas del programa de mantenimiento mantenimiento
    **/
	public function actionGenerarplantarea(){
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

		    if (!Yii::$app->user->identity) {
                return $this->redirect(["site/menu"]);
            }

			//Se consulta id_modulo porque esta en otro controlador
			foreach (Yii::$app->user->identity->menu as $key => $value) {
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}
		
			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos[2]){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				$act = explode('<||>', trim(Yii::$app->request->post('data'),'<||>'));
				foreach ($act as $key => $value) {
					// Convetir obj a un array
					$data_model = json_decode(json_encode(json_decode(base64_decode($value))), true );
					$datos_proyeccion = $this->CronogramaProyeccionPlan($data_model, Yii::$app->request->post('fecha_final'));
					foreach($datos_proyeccion AS $data){
						$data['prioridad'] = Yii::$app->request->post('prioridad');
						$data['subproceso'] = Yii::$app->request->post('subproceso');
						if($this->Creaciontarea($data) <> 1){
							$transaction->rollback;
							return json_encode(array('success' => 1, 'msg' => '<label>Proceso de creación fallido.<br/>No crea las tareas para plan de mantenimiento</label>'));
							exit;
						}
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Proceso de creación exitoso.<br/>Se crea las tareas para plan de mantenimiento</label>'));
			}
		} catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function Creaciontarea($datos){
        try {
			date_default_timezone_set('America/Bogota');
			$TareaPolitica = TareaPolitica::findOne($datos['id_tarea_politica']);
			$TareaTeorica = TareaTeorica::findOne($datos['id_tarea_teorica']);

			$insert_tarea = new Tarea;
			$insert_tarea->usuario_id = Yii::$app->user->id;
			$insert_tarea->fecha_inicio = $datos['fecha_ejecucion'];

			$dias_plazo = Prioridad::findOne(['id_prioridad' => $datos['prioridad']]);
			$insert_tarea->fecha_fin = date("Y-m-d H:i:s",strtotime($datos['fecha_ejecucion']."+ ".$dias_plazo->attributes['plazo']." days")); 
			// $insert_tarea->fecha_fin = $datos['fecha_ejecucion'];

			$insert_tarea->fecha_propuesta = $datos['fecha_ejecucion'];
			$insert_tarea->valor_var_propuesto =  $datos['vlr_actual_var'];
			$insert_tarea->valor_var_actual =  $datos['vlr_actual_var'];
			$insert_tarea->urgente = 0;
			$insert_tarea->fecha_creacion = date('Y-m-d H:i:s');
			$insert_tarea->activate = 1;
			$insert_tarea->id_zona_maquina = $TareaPolitica->zonaMaquinaTareaPoliticas['0']->id_zona_maquina;
			$insert_tarea->id_sintoma = $TareaPolitica->sintomaTareaPoliticas['0']->id_sintoma;
			$insert_tarea->id_subproceso = $datos['subproceso'];
			$insert_tarea->id_prioridad = $datos['prioridad'];
			$insert_tarea->id_causa_basica = $TareaPolitica->causaBasicaTareaPoliticas['0']->id_causa_basica;
			$insert_tarea->id_plan_trabajo = $datos['id_plan_trabajo'];
			$insert_tarea->id_variable_control = $datos['id_variable_control'];
			$insert_tarea->id_activo = $datos['id_activo'];
			$insert_tarea->id_tarea_politica = $datos['id_tarea_politica'];
			$insert_tarea->id_politica = $TareaPolitica->id_politica;
			$insert_tarea->observacion = 'tarea plan de mantenimiento';
			if(!$insert_tarea->save()){
				Yii::error("No se pudo crear la tarea al generar el plan de mantenimiento: " . print_r($insert_tarea->getErrors(), true), "error", "application.controller.PlanMantoController");
				return 0;
			}

			//Se inserta estado abierto de la tarea
			$TareaEstado = new TareaEstado();
			$TareaEstado->id_estado = 1;
			$TareaEstado->observacion = 'Se genera estado por creacion de tarea plan manto';
			$TareaEstado->fecha_inicio = $insert_tarea->fecha_inicio; // date('Y-m-d H:i:s');
			$TareaEstado->fecha_fin = $insert_tarea->fecha_fin; // date('Y-m-d H:i:s');
			$TareaEstado->fecha_creacion = date('Y-m-d H:i:s');
			$TareaEstado->activate = '1';
			$TareaEstado->usuario_id = Yii::$app->user->id;
			$TareaEstado->id_tarea = $insert_tarea->id_tarea;
			if(!$TareaEstado->save()){
				Yii::error("No se pudo crear estado para tarea en plan manto: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.VehiculoController");
				return 0;
			}
			
			//Se inserta  tiempo tarea
			$tiempo = explode(':', $TareaTeorica->tiempo_ejecucion);
			$insert_tiempo = new Tiempo;
			$insert_tiempo->dias = 0;
			$insert_tiempo->horas = (int)$tiempo[0];
			$insert_tiempo->minutos = (int)$tiempo[1];
			$insert_tiempo->usuario_id = Yii::$app->user->id;
			$insert_tiempo->fecha_creacion = date('Y-m-d H:i:s');
			$insert_tiempo->activate = 1;
			$insert_tiempo->id_tarea_politica =  $datos['id_tarea_politica'];
			$insert_tiempo->id_tarea = $insert_tarea->id_tarea;
			if(!$insert_tiempo->save()){
				Yii::error("No se pudo crear el tiempo de la tarea: " . print_r($insert_tiempo->getErrors(), true), "error", "application.controller.VehiculoController");
				return 0;
			}
		
			return 1;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}	

    /**
    * Reprogramar tareas del programa de mantenimiento mantenimiento
    **/
	public function actionReprogramarfecha(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->get());
			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				if(!Yii::$app->request->post('hijas') || empty(Yii::$app->request->post('hijas'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.<label>']);
					exit;
				}

				// echo $posted['valor_variable']." < ".Yii::$app->request->get('valor_variable');die;
				if(Yii::$app->request->post('valor_variable') <= Yii::$app->request->get('valor_variable_actual')){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor no puede ser menor que el valor actual del asignado<label>']);
					exit;
				}

				// Consultar información de la tarea elegida
				$tarea_elegida = Tarea::findOne(Yii::$app->request->get('editableKey'));
				// echo "<pre>";print_r($tarea_elegida);
				
				$UltimaActualizacion = ValorVariableActivo::findOne(['id_activo' => $tarea_elegida->id_activo, 'id_variable_control' => $tarea_elegida->id_variable_control, 'activate' => 1]);
				// echo "<pre>UltimaActualizacion = ";print_r($UltimaActualizacion);

				// El valor para actualizar debe ser mayor a la ultima actualización realizada
				if(Yii::$app->request->post('valor_variable') < $UltimaActualizacion->valor_variable){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor no puede ser menor que el último valor actualizado<label>']);
					exit;
				}

                foreach ($tarea_elegida->tareaPolitica->tareaPoliticaFrecuencias as $key => $value) {
                    if($value->activate == 1){
						$frecuencia = $value->frecuencia->nombre;
						$valor_frecuencia = $value->frecuencia->valor;
                    }
                }

				$ied =(new Consultas)->CalculoIncrementoEstimadoDiario($tarea_elegida->id_activo, $tarea_elegida->id_variable_control)[$tarea_elegida->id_activo][$tarea_elegida->id_variable_control]['ied'];

				$dias = floor((Yii::$app->request->post('valor_variable') - $UltimaActualizacion->valor_variable)/ $ied);
				$fecha = date("Y-m-d", strtotime($UltimaActualizacion->fecha_lectura."+ $dias days"));

				$array_proyeccion = [
					// 'id_plan_trabajo' => $tarea_elegida->id_plan_trabajo,
					'id_tarea_teorica' => $tarea_elegida->tareaPolitica->id_tarea_teorica,
					'id_tarea_politica' => $tarea_elegida->id_tarea_politica,
					// 'política_mantenimiento' => $tarea_elegida->tareaPolitica->politica->nombre,
					// 'id_activo' => $tarea_elegida->id_activo,
					// 'activo' => $tarea_elegida->activo->nombre,
					// 'parte' => strtoupper(TRIM($tarea_elegida->tareaPolitica->tareaTeorica->parte->nombre)),
					// 'tarea' => strtoupper(TRIM($tarea_elegida->tareaPolitica->tareaTeorica->accion->nombre).' '.TRIM($tarea_elegida->tareaPolitica->tareaTeorica->parte->nombre)),
					'id_variable_control' => $tarea_elegida->id_variable_control,
					// 'variable_control' => $tarea_elegida->variableControl[0]->nombre,
					// 'tiempo_ejecucion' => $tarea_elegida->tareaPolitica->tareaTeorica->tiempo_ejecucion,
					// 'tipo_politica' => $tarea_elegida->tareaPolitica->tipoPolitica->nombre,
					// 'frecuencia' => $frecuencia,
					'valor_frecuencia' => $valor_frecuencia,
					// 'agrupacion_tarea' => $tarea_elegida->tareaPolitica->tareaTeorica->agrupacion_tarea,
					'incr_est_diario' => $ied,
					'vlr_var_ejecucion' => Yii::$app->request->post('valor_variable'),
					'fecha_ejecucion' => $fecha
				];

				// echo "<pre>array_proyeccion = ";print_r($array_proyeccion);
				$CronogramaProyeccionPlan = $this->CronogramaProyeccionPlan($array_proyeccion, $fecha_final = '3000-01-01', $fecha_inicio=null);
				// echo "<pre>CronogramaProyeccionPlan = ";print_r($CronogramaProyeccionPlan);die;

				// Buscar iguales a la elegida
				$tareas = Tarea::find()
					->innerJoin('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
					->where("tarea.id_tarea_politica=:id_tarea_politica AND tarea.id_activo=:id_activo AND tarea.activate=:activate AND tarea.id_tarea >=:id_tarea", [":id_tarea" => Yii::$app->request->get('editableKey'), ":id_activo" => $tarea_elegida->id_activo, ":id_tarea_politica"=> $tarea_elegida->id_tarea_politica, ":activate" => 1])
					->orderBy('id_tarea')
				->All();
				$ind = 0;
				foreach($tareas AS $tarea_generada){
					// Reprogramar las tareas
					$model_tarea = Tarea::findOne($tarea_generada->id_tarea);
					$model_tarea->fecha_inicio = $CronogramaProyeccionPlan[$ind]['fecha_ejecucion'];
					$model_tarea->fecha_fin = date('Y-m-d', strtotime ( "+".floor($tarea_generada->prioridad->plazo)." days" , strtotime ($CronogramaProyeccionPlan[$ind]['fecha_ejecucion'])));
					$model_tarea->valor_var_actual = $CronogramaProyeccionPlan[$ind]['vlr_actual_var'];
					if(!$model_tarea->save()){
						Yii::error("No se pudo asignar nueva fecha inicio tarea de plan manto: " . print_r($model_tarea->getErrors(), true), "error", "application.controller.PlanmantoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la reprogramación tarea id: '.$tarea_generada->id_tarea.'</label>'));                
						exit;
					}
					$ind++;
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Dato guardado correctamente</label>'));
			}
		
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
	** Formulario actualización variable de control
    ** Actualizacion variables de control
    **/
	public function actionActualizavariablecontrol(){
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

			$VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			}

			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				ini_set('max_execution_time', '300');	//300 seconds = 5 minutes
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 4;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
				// echo "<pre>";print_r($array_data);die;

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_variable = [];$array_activo = [];$array_variable_activo = [];$array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_variable[$data[0]] = $data[0];
					$array_activo[$data[1]] = $data[1];	
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[1],
						'CODIGO_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
					];
					$array_info_activo[$data[1]][] = [
						'COD_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
						'FECHA_LECTURA' => $data[3],
					];
					$lista_var_activo[$data[1]][$data[0]] = $data[0];
				}	

				// echo "<pre>";print_r($array_variable);die;
				// echo "<pre>";print_r($array_activo);die;
				// echo "<pre>";print_r($array_variable_activo);
				// echo "<pre>";print_r($lista_var_activo);
				// echo "<pre>array_info_activo: ";print_r($array_info_activo);

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar codigo de variables incluidos en el archivo
				$VariablesExistentes = VariableControl::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_variable])
				->count();
				// echo "<pre>";echo $VariablesExistentes.' = '.count($array_variable);
				if($VariablesExistentes <> count($array_variable)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY VARIABLES DE CONTROL QUE NO EXISTEN";
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}
		
				// Validar asignacion de variables - activos
				$array_variable_actualizadas = [];
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$VariableControl = VariableControl::findOne(['codigo' => $data['CODIGO_VARIABLE']]);
					// Validar codigo de variables este asignada al activo
					$Asignaciones = VariableControlActivo::find()
						->select('codigo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_variable_control', $VariableControl->attributes['id_variable_control']])
					->count();
					if($Asignaciones == 0){
						$array_errores_archivo[] = "LA VARIABLE <em class = 'text-danger'><u>".$data['CODIGO_VARIABLE']."</u></em> NO ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
					$array_variable_actualizadas[$Activo->attributes['id_activo'].'-'.$VariableControl->attributes['id_variable_control']] = [
						'id_activo' => $Activo->attributes['id_activo'],
						'id_variable_control' => $VariableControl->attributes['id_variable_control']
					];
				}

				// Consultar ultimos registros de valor variables por activo
				$array_valor_actual_variable = [];
				foreach($lista_var_activo AS $cod_activo => $listaVari){
					$data_variable = (new Consultas)->valorVariablesActivo($id_activo = null,$cod_activo);
					// echo "<pre>";print_r($data_variable);die;
					foreach($data_variable AS $data){
						$array_valor_actual_variable[$cod_activo][$data['codigo']] = [
							'id_activo' => $data['id_activo'],
							'fecha_valor_variable' => $data['fecha_valor_variable'],
							'valor_variable' => $data['valor_variable'],
						];
					}
				}

				// echo "<pre>array_valor_actual_variable: ";print_r($array_valor_actual_variable);  die;

				// Validar informacion sobre fechas y valores de variables de cada activo.
				foreach($array_info_activo AS $activo => $data_activo){
					$data_var = [];$data_fec = [];

					// validar valor maximo variable de control
					$Activo = Activo::findOne(['codigo' => $activo]);
					$VariableControl = VariableControl::findOne(['codigo' => $data_activo[0]['COD_VARIABLE']]);
					$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, $Activo->attributes['id_activo']);
					// echo "<pre>VALORMAX = ";print_r($data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax']);
					// echo "<pre>VALOR_VARIABLE_ARCHIVO = ";print_r($data_activo[0]['VALOR_VARIABLE']);die;
					if((float)$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax'] < (float)$data_activo[0]['VALOR_VARIABLE']){	
						$array_errores_archivo[$activo.$data_var[$data_activo[0]['COD_VARIABLE']]] = "EL MAXIMO VALOR DE LA VARIABLE <em class = 'text-danger'><u>".$data_activo[0]['COD_VARIABLE']."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MENOR AL PROYECTADO <em class = 'text-danger'><u>".$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax']."</u></em>.";
					}

					// Validar que el incremento estimado diario con la actualizacion que se desea realizar no sea mayor iedmax al dado en el formulario del activo.
					// Validacion agregada el dia 2025-09-12 por instrucción del ing. Arnaldo en prueba de actualizacion planto
					$datetime1 = date_create($data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['fecha_inferior']);
					$datetime2 = date_create($data_activo[0]['FECHA_LECTURA']);
					$interval = date_diff($datetime1, $datetime2);
					$Nied = ((float)str_replace(',','',$data_activo[0]['VALOR_VARIABLE']) - $data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorActu']) / $interval->format('%R%a');
					$Mied = (float)$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['iedmax'];


// echo "<pre>data_activo: $activo -> ";print_r($data_activo);
// echo "<pre>data_variables ";print_r($data_variables);
// echo "<pre>datetime1: ";print_r($datetime1);
// echo "<pre>datetime2: ";print_r($datetime2);
// echo "<pre>diferencia: ";print_r($interval->format('%R%a'));
// echo "<pre>diferencia var ";print_r((float)str_replace(',','',$data_activo[0]['VALOR_VARIABLE']) - $data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorActu']);
// echo "<pre>Nied: ".$Nied;
// echo "<pre>Mied: ".$Mied;

					if($Nied > $Mied){
						$array_errores_archivo[$activo.$data_var[$data_activo[0]['COD_VARIABLE']]] = "EL NUEVO INCREMENTO ESTIMADO DIARIO <em class = 'text-danger'><u>".round($Nied)."</u></em>, DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> ES MAYOR AL MÁXIMO PERMITIDO <em class = 'text-danger'><u>".$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['iedmax']."</u></em>.";	
					}

					// $ActualizacionesVariableActivo = ValorVariableActivo::find()
						// ->where(['id_activo' => $Activo->attributes['id_activo'], 'id_variable_control' => $VariableControl->attributes['id_variable_control']])
						// ->orderBy('fecha_lectura desc')
						// ->limit(3)
					// ->all();
					// $array_data_actualizacion[0] = ['fecha_valor_variable' => $data_activo[0]['FECHA_LECTURA'], 'valor_variable' => (float)str_replace(',','',$data_activo[0]['VALOR_VARIABLE'])];
					// foreach($ActualizacionesVariableActivo AS $keyAct => $dataAct){
						// $array_data_actualizacion[($keyAct+1)] = ['fecha_valor_variable' => $dataAct->fecha_lectura, 'valor_variable' => $dataAct->valor_variable];
					// }
					// // echo "<pre>->array_data_actualizacion : ";print_r($array_data_actualizacion);
					// $array = [];$fecha_anterior = null;$valor_anterior = null;
					// foreach($array_data_actualizacion as $id => $registro) {
						// if(!isset($fecha_anterior)){
							// $fecha_anterior = $registro['fecha_valor_variable'];
							// $valor_anterior = $registro['valor_variable'];
						// }else{
							// $datetime1 = date_create($fecha_anterior);
							// $datetime2 = date_create($registro['fecha_valor_variable']);
							// $interval = date_diff($datetime2, $datetime1);
							// $dif_dias = $interval->format('%R%a');
							// $dif_kms = $valor_anterior - $registro['valor_variable'];
							// // echo $fecha_anterior. ' - '. $registro['fecha_valor_variable'].' = '.$dif_dias.'<br>';
							// // echo $valor_anterior.' - '.$registro['valor_variable'].' = '.$dif_kms;echo "<br>";
							// $array[] = $dif_kms / (($dif_dias > 0)?$dif_dias:1);
							// $fecha_anterior = $registro['fecha_valor_variable'];
							// // $valor_anterior = number_format($registro['valor_variable'],0);
							// $valor_anterior = $registro['valor_variable'];
						// }
					// }

					// $count1 = count($array ?? []);
					// if($count1>0){
						// if((array_sum($array) / count($array))<1){
							// $Nied = 1;
						// }else{
							// $Nied = array_sum($array) / count($array);
						// }
					// }else{
						// $Nied = $registro['ied'];
					// }
					// if((float)$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['iedmax'] < (float)$Nied){
						// $array_errores_archivo[$activo.$data_var[$data_activo[0]['COD_VARIABLE']]] = "EL NUEVO INCREMENTO ESTIMADO DIARIO <em class = 'text-danger'><u>".round($Nied)."</u></em> (se calcula la con la nueva actualización), DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> ES MAYOR AL MÁXIMO PERMITIDO <em class = 'text-danger'><u>".$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['iedmax']."</u></em>.";
					// }

					// Se carga el array con los ultimos datos registrados en el sistema de cada variable de control incluida en el archivo
					foreach($data_activo AS $data){
						// echo "<pre>data ";print_r($data);
						$data_var[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['valor_variable'];
						$data_fec[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['fecha_valor_variable'];
					}

					// echo "<pre>data ";print_r($data_activo);die;
					// echo "<pre>data ";print_r($data_var);die;
					foreach($data_activo AS $data){
						// echo "<pre>";print_r($data);
						// print_r($data_var[$activo][$data['COD_VARIABLE']]);die;
						$var = count($data_var[$activo][$data['COD_VARIABLE']]);
						$fec = count($data_fec[$activo][$data['COD_VARIABLE']]);
						$data_var[$activo][$data['COD_VARIABLE']][$var] = $data['VALOR_VARIABLE'];
						$data_fec[$activo][$data['COD_VARIABLE']][$fec] = $data['FECHA_LECTURA'];

						if(!empty($data_fec[$activo][$data['COD_VARIABLE']][0])){

							// definir mensajes de error por valores variable control
							if($var == 1){
								$error_var = "EL MÍNIMO VALOR DE LA VARIABLE <em class = 'text-danger'><u>".$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR AL ÚLTIMO REGISTRADO EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
								$error_fec = "EL MÍNIMO VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR A LA ÚLTIMA REGISTRADA EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
							}else{
								$error_var = "EL VALOR DE LA VARIABLE <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> NO PUEDE SER MENOR Ó IGUAL QUE EL ANTERIOR <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] ."</u></em> EN EL ACTIVO ".$activo;
								$error_fec = "EL VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> NO PUEDE SER MENOR Ó IGUAL A LA ANTERIOR <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec-1] ."</u></em> EN EL ACTIVO ".$activo;
							}

							// Se permite variables control iguales de diferentes fechas
							// if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] > (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
							if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] >= (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
								$array_errores_archivo[$activo.$data_var[$activo][$data['COD_VARIABLE']][$var]] = $error_var;
							}
							
							// Validar fechas del archivo
							$valores = explode('-', $data_fec[$activo][$data['COD_VARIABLE']][$fec]);

							$count = count($valores ?? []);
							if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
								$array_errores_archivo[] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
							}

							// La fecha debe ser menor al dia actual
							$interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]), date_create(date('Y-m-d')));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias <= 0){
								$array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA NO PUEDE SER MAYOR A HOY.";
							}

							// No se permite que la fecha anterior sea mayor o igual a la actual.
							$interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec-1]), date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias <= 0){
								$array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = $error_fec;
							}
						}
					}
				}
				// echo "<pre>";print_r($array_errores_archivo); die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// echo "<pre>";print_r($array_variable_actualizadas);
				foreach($array_variable_actualizadas AS $key => $data){
				// echo "<pre>";print_r($data['id_activo'].' - '.$data['id_variable_control']);
					ValorVariableActivo::updateAll(['activate' => 0], 'id_variable_control = '.$data['id_variable_control'].' AND id_activo = '.$data['id_activo']);
				}

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$VariableControl = VariableControl::findOne(['codigo' => $data[0]]);
					$Activo = Activo::findOne(['codigo' => $data[1]]);
					$model = new ValorVariableActivo();
					$model->id_variable_control = (string)$VariableControl->attributes['id_variable_control'];
					$model->id_activo = (string)$Activo->attributes['id_activo'];
					$model->valor_variable = $data[2];
					$model->fecha_lectura = $data[3];
					$model->fuente_actualizacion = 'SYSFA';
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 0;
					if(!$model->save()){
						Yii::error("No se pudo guardar la actualización variable: " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la actualización variable'));
						exit;
					}

					$data = [
						'activo' => (string)$Activo->attributes['id_activo'],
						'variable_control' => (string)$VariableControl->attributes['id_variable_control'],
						'valor_variable' => $data[2],
					];

					// // Actualizar variable control en firestore
					// $this->Actualizavariablefirestore($data);
				}

				// activar el ultimo registro del archivo.
				foreach($array_activo AS $cod_activo){
					$idActivo = Activo::findOne(['codigo' => $cod_activo]);
					$id_valor_variable_activo = ValorVariableActivo::find()
						->where("activate=:activate AND id_activo=:id_activo", [":activate" => 0, 'id_activo' => $idActivo->attributes['id_activo']])
					->max('id_valor_variable_activo');
					ValorVariableActivo::updateAll(['activate' => 1], 'id_valor_variable_activo = '.$id_valor_variable_activo);
				}

				$transaction->commit();

				if(Yii::$app->request->post('modo') == 1){
					// Se actualiza el plan de manto
					// echo "<pre>";print_r(($array_data));die;
					// $outputFile = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/actualizar_plan_manto_con_actualizacion_varctrl.log'; // Archivo temporal para almacenar la salida
					$outputFile = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../web/actualizar_plan_manto_con_actualizacion_varctrl.log'; // Archivo temporal para almacenar la salida
					$arg1 = base64_encode(json_encode($array_data));
					$arg2 = null;

					$url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/actualizar_plan_manto_con_actualizacion_varctrl.php';

					$command = 'php "' . $url . '" "' . $arg1 . '" "' . $arg2 . '" > "' . $outputFile . '" 2>/dev/null &';
					$output = shell_exec($command);
					// Capturar cualquier salida de la ejecución del comando
					if ($output !== null) {
						if (file_exists($outputFile)) {
							file_put_contents($outputFile, $output, FILE_APPEND);
						} else {
							echo "No se pudo generar la salida del script.";
						}
					}

					// // Se actualiza kilometrajes activos firestore
					// $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/actualizar_varctrl_firestore.php';
					// $arg1 = Yii::$app->user->identity->id_empresa; // id empresa
					// $arg2 = (string)$VariableControl->attributes['id_variable_control']; // variable de control
					// shell_exec('php "'.$url.'" "'.$arg1.'" "'.$arg2.'" > /dev/null 2>/dev/null &');
				}

				$this->refresh();
			}

            $area = Area::find()
                ->andWhere(['=', 'activate', 1])
            ->All();
            $array_area = [];
            foreach ($area as $key => $data) {
				$array_area[$data->id_area] = $data->nombre;
			}

			$searchModel = new ValorVariableActivoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('variablescontrol', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Variables control',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'array_nota_ayuda' => [],
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_variable_control' => $array_variable_control,
				'array_area' => $array_area,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
	** actualización individual variable de control
    **/
	public function actionActualizarvarcontrol(){
        try {
			date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post()){
				// echo "<pre>";print_r(Yii::$app->request->post());
				foreach(Yii::$app->request->post() AS $valor){
					if(!$valor && $valor != 0){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. Falta información</label>'));                
						exit;
					}
				}

				// Se toma encuenta la ultima actualizacion realizada
				$ValorVariableActivo = ValorVariableActivo::findOne(['activate' => 1, 'id_activo' => Yii::$app->request->post('activo'), 'id_variable_control' => Yii::$app->request->post('variable_control')]);
				// echo " \n <pre>ValorVariableActivo ";print_r($ValorVariableActivo);
				if((float)$ValorVariableActivo->attributes['valor_variable'] >= (float)str_replace(',','',Yii::$app->request->post('valor_variable'))){
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>el valor variable debe ser mayor que la última actualización '.$ValorVariableActivo->attributes['valor_variable'].'</em></label>'));                
					exit;
				}

				$diferencia = date_diff(date_create($ValorVariableActivo->attributes['fecha_lectura']), date_create(Yii::$app->request->post('fecha_lectura')));
				if($ValorVariableActivo->attributes['fecha_lectura']){
					// se incluyo el igual porque se genera error el lo calculos 2025-12-03
					if($diferencia->format('%R%a') <= 0){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>la fecha de lectura debe ser mayor que la última actualización.</em></label>'));                
						exit;
					}
				}
				$diferencia_fechas_lectura = $diferencia->format('%R%a');
				$Valor_Variable_Activo = $ValorVariableActivo->valor_variable;
				
				// Si no hay actualizacion se toma el valor dado en la creacion del activo
				if(!$ValorVariableActivo){
					$VariableControlActivo = VariableControlActivo::findOne(['activate' => 1, 'id_activo' => Yii::$app->request->post('activo'), 'id_variable_control' => Yii::$app->request->post('variable_control')]);
					// echo "<pre>VariableControlActivo ";print_r($VariableControlActivo->activo->fecha_inicio_operacion);

					if((float)$VariableControlActivo->attributes['valor_variable'] >= (float)str_replace(',','',Yii::$app->request->post('valor_variable'))){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>el valor variable debe ser mayor que el valor acum inicial ('.$VariableControlActivo->attributes['valor_variable'].') dado en el formulario del activo.</em></label>'));                
						exit;
					}

					if(!$VariableControlActivo->activo->fecha_inicio_operacion){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>Se debe seleccionar la fecha inicio de operación en el formulario del activo.</em></label>'));                
						exit;
					}

					$diferencia = date_diff(date_create($VariableControlActivo->activo->fecha_inicio_operacion), date_create(Yii::$app->request->post('fecha_lectura')));
					if($VariableControlActivo->activo->fecha_inicio_operacion){
						if($diferencia->format('%R%a') <= 0){
							return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>la fecha de lectura debe ser mayor que la fecha inicio de operación ('.$VariableControlActivo->activo->fecha_inicio_operacion.') dada en el formulario del activo.</em></label>'));                
							exit;
						}
					}
					$diferencia_fechas_lectura = $diferencia->format('%R%a');
					$Valor_Variable_Activo = $VariableControlActivo->attributes['valor_variable'];
				}

				$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, Yii::$app->request->post('activo'));
				// echo "<pre>->";print_r($data_variables);die;
				if((float)$data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['ValorMax'] < (float)str_replace(',','',Yii::$app->request->post('valor_variable'))){
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>el valor variable no puede ser mayor que al proyectado ('.number_format($data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['ValorMax']).').</em></label>'));                
					exit;
				}

// echo " \n <pre>post ";print_r(Yii::$app->request->post());
// echo " \n <pre>Valor_Variable_Activo ";print_r($Valor_Variable_Activo);
// echo " \n <pre>diferencia var ";print_r((float)str_replace(',','',Yii::$app->request->post('valor_variable')) - $Valor_Variable_Activo);
// echo " \n <pre>diferencia_fechas_lectura dias ";print_r($diferencia_fechas_lectura);die;
				$Nied = ((float)str_replace(',','',Yii::$app->request->post('valor_variable')) - $Valor_Variable_Activo) / $diferencia_fechas_lectura;
				$Mied = (float)$data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['iedmax'];
// echo " \n <pre>Nied: ".$Nied;
// echo " \n <pre>Mied: ".$Mied;

				// Validar que el incremento estimado diario con la actualizacion que se desea realizar no sea mayor iedmax al dado en el formulario del activo.
				// Validacion agregada el dia 2025-09-12 por instrucción del ing. Arnaldo en prueba de actualizacion planto
				if($Nied > $Mied){
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control.<br/>El nuevo incremento estimado diario <em>('.round($Nied).')</em>, es mayor al máximo permitido <em>('.number_format($Mied).').</em></label>'));                
					exit;
				}

				// $ActualizacionesVariableActivo = ValorVariableActivo::find()
					// ->where(['id_activo' => Yii::$app->request->post('activo'), 'id_variable_control' => Yii::$app->request->post('variable_control')])
					// ->orderBy('fecha_lectura desc')
					// ->limit(3)
				// ->all();
				// $array_data_actualizacion[0] = ['fecha_valor_variable' => Yii::$app->request->post('fecha_lectura'), 'valor_variable' => (float)str_replace(',','',Yii::$app->request->post('valor_variable'))];
				// foreach($ActualizacionesVariableActivo AS $keyAct => $dataAct){
					// $array_data_actualizacion[($keyAct+1)] = ['fecha_valor_variable' => $dataAct->fecha_lectura, 'valor_variable' =>$dataAct->valor_variable];
				// }
				// // echo "<pre>->array_data_actualizacion : ";print_r($array_data_actualizacion);
				// $array = [];$fecha_anterior = null;$valor_anterior = null;
				// foreach($array_data_actualizacion as $id => $registro) {
					// if(!isset($fecha_anterior)){
						// $fecha_anterior = $registro['fecha_valor_variable'];
						// $valor_anterior = $registro['valor_variable'];
					// }else{
						// $datetime1 = date_create($fecha_anterior);
						// $datetime2 = date_create($registro['fecha_valor_variable']);
						// $interval = date_diff($datetime2, $datetime1);
						// $dif_dias = $interval->format('%R%a');
						// $dif_kms = $valor_anterior - $registro['valor_variable'];
						// // echo $fecha_anterior. ' - '. $registro['fecha_valor_variable'].' = '.$dif_dias.'<br>';
						// // echo $valor_anterior.' - '.$registro['valor_variable'].' = '.$dif_kms;echo "<br>";
						// $array[] = $dif_kms / (($dif_dias > 0)?$dif_dias:1);
						// $fecha_anterior = $registro['fecha_valor_variable'];
						// // $valor_anterior = number_format($registro['valor_variable'],0);
						// $valor_anterior = $registro['valor_variable'];
					// }
				// }

				// $count1 = count($array ?? []);
				// if($count1>0){
					// if((array_sum($array) / count($array))<1){
						// $Nied = 1;
					// }else{
						// $Nied = array_sum($array) / count($array);
					// }
				// }else{
					// $Nied = $registro['ied'];
				// }
				// if((float)$data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['iedmax'] < (float)$Nied){
					// return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br/> El nuevo incremento estimado diario <em>('.round($Nied).')</em> (se calcula la con la nueva actualización), es mayor al máximo permitido <em>('.number_format($data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['iedmax']).').</em></label>'));                
					// exit;
				// }

				// inactivar las anteriores actualizaciones de la variable
				ValorVariableActivo::updateAll(['activate' => 0], 'id_activo = '.Yii::$app->request->post('activo').' AND id_variable_control = '.Yii::$app->request->post('variable_control'));

				// Insertar nueva actualización de la variable
				$Model = new ValorVariableActivo();	
				$Model->valor_variable = str_replace(',','',Yii::$app->request->post('valor_variable'));
				$Model->id_variable_control = Yii::$app->request->post('variable_control');
				$Model->id_activo = Yii::$app->request->post('activo');
				$Model->fecha_lectura = Yii::$app->request->post('fecha_lectura');
				$Model->activate = 1;
				$Model->usuario_id = Yii::$app->user->id;
				$Model->fecha_creacion = date('Y-m-d H:i:s');
				$Model->fuente_actualizacion = 'SYSFA';
				if(!$Model->save()){
					Yii::error("No se pudo crear la actualización de la variable de control: " . print_r($Model->getErrors(), true), "error", "application.controller.VehiculoController");
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control</label>'));
					exit;
				}

				// Se actualiza el plan de manto
				$array_data[0] = [
					0 => $ValorVariableActivo->variableControl->codigo,
					1 => $ValorVariableActivo->activo->codigo,
					2 => str_replace(',','',Yii::$app->request->post('valor_variable')),
					3 => Yii::$app->request->post('fecha_lectura')
				];				
				// echo "<pre>";print_r($array_data);
				// // Actualizar variable control en firestore
				// $this->Actualizavariablefirestore(Yii::$app->request->post());

				$transaction->commit();

				if(Yii::$app->request->post('modo') == 1){
					// $outputFile = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/actualizar_plan_manto_con_actualizacion_varctrl.log'; // Archivo temporal para almacenar la salida
					$outputFile = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../web/actualizar_plan_manto_con_actualizacion_varctrl.log'; // Archivo temporal para almacenar la salida
					$arg1 = base64_encode(json_encode($array_data));
					$arg2 = null;

					$url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/actualizar_plan_manto_con_actualizacion_varctrl.php';
					$command = 'php "' . $url . '" "' . $arg1 . '" "' . $arg2 . '" > "' . $outputFile . '" 2>/dev/null &';
					$output = shell_exec($command);			
					// Capturar cualquier salida de la ejecución del comando
					if ($output !== null) {
						if (file_exists($outputFile)) {
							file_put_contents($outputFile, $output, FILE_APPEND);
						} else {
							echo "No se pudo generar la salida del script.";
						}
					}
				}

				return json_encode(array('success' => 1, 'msg' => '<label>la variable se actualizó correctamente</label>'));
				exit;
			}else{
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label>no se envió información para la actualización</label>'));
				exit;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionCalculo_ied(){
		try{	
			// echo "<pre>post ";print_r(Yii::$app->request->post());
			$calculos = (new Consultas)->CalculoIncrementoEstimadoDiario(
				$id_activo = Yii::$app->request->post('activo_ied'), 
				$id_variable_control = Yii::$app->request->post('variable_control_ied'),
				$consulta_data_calculos = 'S',
			);

			// Cambiar id_activo por codigo_activo en la posicion Activo del array calculos
			$activo = Activo::findOne(['id_activo' => Yii::$app->request->post('activo_ied')]);
			// echo "<pre>activo codigo ";print_r($activo);
			$codigoActivo = $activo->codigo;
			foreach ($calculos['array_data'] as $idActivo => &$niveles) {
				foreach ($niveles as &$items) {
					foreach ($items as &$registro) {
						if (isset($registro['Activo'])) {
							$registro['Activo'] = $codigoActivo;
						}
					}
				}
			}
			unset($niveles, $items, $registro);

			$data['data_calculos'] = $calculos['array_data'][Yii::$app->request->post('activo_ied')][Yii::$app->request->post('variable_control_ied')];
			$data['array_ied'] = $calculos['array_ied'][Yii::$app->request->post('activo_ied')][Yii::$app->request->post('variable_control_ied')];

			// echo "<pre>data ";print_r($data);
			return json_encode(array('success' => 1, 'msg' => $data));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Edición valor actulizacion variable control historico
     * @return exito o error actualizacion
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionEditarvarctrl(){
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
			if(!$permisos[3]){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			if(Yii::$app->request->post('hasEditable')){
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>post = ";print_r(Yii::$app->request->post());
				// echo "<pre>get = ";print_r(Yii::$app->request->get());
				// die;


				// validar envió de información necesaria para realizar la actualización. Esta información no depende del usuario
				if(!Yii::$app->request->get('editableKey') || empty(Yii::$app->request->get('editableKey'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar la información necesaria para realizar la actualización.</label>']);
					exit;
				}

				if(!Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable'] || empty(Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar el valor de la variable para actualizar.</label>']);
					exit;
				}

				if(!is_numeric(Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor de la variable debe ser un número.</label>']);
					exit;
				}

				// Se realiza validaciones 
				$varActivo = ValorVariableActivo::findOne(Yii::$app->request->get('editableKey'));
				// echo "<pre>plan = ";print_r($varActivo->attributes);// die;

				$data_variables = (new Consultas)->validarDataEdicionVarCtrl(
					$varActivo->attributes['id_activo'], 
					$varActivo->attributes['id_variable_control'],
					$varActivo->attributes['fecha_lectura']
				);
				// echo "<pre>->";print_r($data_variables);die;

				if((float)$data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMax'] < (float)str_replace(',','',Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(array('success' => '0', 'message' => '<label>El valor variable no puede ser mayor que el proyectado ('.number_format($data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMax']).').</label>'));                
					exit;
				}

				if((float)$data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMin'] > (float)str_replace(',','',Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(array('success' => '0', 'message' => '<label>El valor variable no puede ser menor que el proyectado ('.number_format($data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMin']).').</label>'));                
					exit;
				}

				ValorVariableActivo::updateAll(['valor_variable' => Yii::$app->request->post('ValorVariableActivo')[Yii::$app->request->post('editableIndex')]['valor_variable']], 'id_valor_variable_activo = '.Yii::$app->request->get('editableKey'));

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>La edición se realizó correctamente</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			return json_encode(array('success' => 0, 'msg' => '<label>No se pudo editar la variable de control</label>'));exit();
        }
    }

    /**
     * Edición valor actulizacion variable control preliminar
     * @return exito o error actualizacion
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionEditarvarctrlpre(){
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
			if(!$permisos[3]){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			if(Yii::$app->request->post('hasEditable')){
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>post = ";print_r(Yii::$app->request->post());
				// echo "<pre>get = ";print_r(Yii::$app->request->get());
				// die;


				// validar envió de información necesaria para realizar la actualización. Esta información no depende del usuario
				if(!Yii::$app->request->get('editableKey') || empty(Yii::$app->request->get('editableKey'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar la información necesaria para realizar la actualización.</label>']);
					exit;
				}

				if(!Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable'] || empty(Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar el valor de la variable para actualizar.</label>']);
					exit;
				}

				if(!is_numeric(Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor de la variable debe ser un número.</label>']);
					exit;
				}

				// Se realiza validaciones 
				$varActivo = ValorVariableActivoPre::findOne(Yii::$app->request->get('editableKey'));
				// echo "<pre>plan = ";print_r($varActivo->attributes);// die;

				$data_variables = (new Consultas)->validarDataEdicionVarCtrl(
					$varActivo->attributes['id_activo'], 
					$varActivo->attributes['id_variable_control'],
					$varActivo->attributes['fecha_lectura']
				);
				// echo "<pre>->";print_r($data_variables);die;

				if((float)$data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMax'] < (float)str_replace(',','',Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(array('success' => '0', 'message' => '<label>El valor variable no puede ser mayor que el proyectado ('.number_format($data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMax']).').</label>'));                
					exit;
				}

				if((float)$data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMin'] > (float)str_replace(',','',Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable'])){
					return json_encode(array('success' => '0', 'message' => '<label>El valor variable no puede ser menor que el proyectado ('.number_format($data_variables[$varActivo->attributes['id_activo']][$varActivo->attributes['id_variable_control']]['ValorMin']).').</label>'));                
					exit;
				}

				ValorVariableActivoPre::updateAll(['valor_variable' => Yii::$app->request->post('ValorVariableActivoPre')[Yii::$app->request->post('editableIndex')]['valor_variable']], 'id_valor_variable_activo_pre = '.Yii::$app->request->get('editableKey'));

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>La edición se realizó correctamente</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			return json_encode(array('success' => 0, 'msg' => '<label>No se pudo editar la variable de control</label>'));exit();
        }
    }

    /**
    * Actualizacion variables de control IDF
    **/
	public function actionActualizavariablecontrolidf(){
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

			//Se consulta id_modulo porque esta en otro controlador
			foreach (Yii::$app->user->identity->menu as $key => $value) {
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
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

			$VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			}

			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				ini_set('max_execution_time', '300');	//300 seconds = 5 minutes
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 4;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
				// echo "<pre>";print_r($array_data);die;

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_variable = [];$array_activo = [];$array_variable_activo = [];$array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_variable[$data[0]] = $data[0];
					$array_activo[$data[1]] = $data[1];	
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[1],
						'CODIGO_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
					];
					$array_info_activo[$data[1]][] = [
						'COD_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
						'FECHA_LECTURA' => $data[3],
					];
					$lista_var_activo[$data[1]][$data[0]] = $data[0];
				}	

				// echo "<pre>";print_r($array_variable);die;
				// echo "<pre>";print_r($array_activo);die;
				// echo "<pre>";print_r($array_variable_activo);
				// echo "<pre>";print_r($lista_var_activo);
				// echo "<pre>array_info_activo: ";print_r($array_info_activo);

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar codigo de variables incluidos en el archivo
				$VariablesExistentes = VariableControl::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_variable])
				->count();
				// echo "<pre>";echo $VariablesExistentes.' = '.count($array_variable);
				if($VariablesExistentes <> count($array_variable)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY VARIABLES DE CONTROL QUE NO EXISTEN";
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// Validar asignacion de variables - activos
				$array_variable_actualizadas = [];
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$VariableControl = VariableControl::findOne(['codigo' => $data['CODIGO_VARIABLE']]);
					// Validar codigo de variables este asignada al activo
					$Asignaciones = VariableControlActivo::find()
						->select('codigo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_variable_control', $VariableControl->attributes['id_variable_control']])
					->count();
					if($Asignaciones == 0){
						$array_errores_archivo[] = "LA VARIABLE <em class = 'text-danger'><u>".$data['CODIGO_VARIABLE']."</u></em> NO ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
					$array_variable_actualizadas[$Activo->attributes['id_activo'].'-'.$VariableControl->attributes['id_variable_control']] = [
						'id_activo' => $Activo->attributes['id_activo'],
						'id_variable_control' => $VariableControl->attributes['id_variable_control']
					];
				}

				// Eliminar registros guardados
				foreach($array_variable_actualizadas AS $key => $data){
				// echo "<pre>";print_r($data['id_activo'].' - '.$data['id_variable_control']);
					// ValorVariableActivo::updateAll(['activate' => 0], 'id_variable_control = '.$data['id_variable_control'].' AND id_activo = '.$data['id_activo']);
					ValorVariableActivoIdf::deleteAll('fuente_actualizacion=:fuente_actualizacion AND id_variable_control=:id_variable_control', [':id_variable_control' => $data['id_variable_control'], ':fuente_actualizacion' => 'SYSIDF']);
				}	

				// Consultar ultimos registro de valor variables por activo
				$array_valor_actual_variable = [];
				foreach($lista_var_activo AS $cod_activo => $listaVari){
					$data_variable = (new Consultas)->valorVariablesActivoIDF($id_activo = null,$cod_activo);
					// echo "<pre>";print_r($data_variable);die;	
					foreach($data_variable AS $data){
						$array_valor_actual_variable[$cod_activo][$data['codigo']] = [
							'id_activo' => $data['id_activo'],
							'fecha_valor_variable' => $data['fecha_valor_variable'],
							'valor_variable' => $data['valor_variable'],
						];
					}
				}

				// echo "<pre>array_valor_actual_variable: ";print_r($array_valor_actual_variable);die;

				// Validar informacion sobre fechas y valores de variables de cada activo.
				foreach($array_info_activo AS $activo => $data_activo){
					$data_var = [];$data_fec = [];
	
					// Se carga el array con los ultimos datos registrados en el sistema de cada variable de control incluida en el archivo
					foreach($data_activo AS $data){
						// echo "<pre>data ";print_r($data);
						$data_var[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['valor_variable'];
						$data_fec[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['fecha_valor_variable'];
					}
					// echo "<pre>data ";print_r($data_activo);die;
					// echo "<pre>data ";print_r($data_var);die;
					foreach($data_activo AS $data){
						// echo "<pre>";print_r($data);
						// print_r($data_var[$activo][$data['COD_VARIABLE']]);die;
						$var = count($data_var[$activo][$data['COD_VARIABLE']]);
						$fec = count($data_fec[$activo][$data['COD_VARIABLE']]);
						$data_var[$activo][$data['COD_VARIABLE']][$var] = $data['VALOR_VARIABLE'];
						$data_fec[$activo][$data['COD_VARIABLE']][$fec] = $data['FECHA_LECTURA'];

						if(!empty($data_fec[$activo][$data['COD_VARIABLE']][0])){

							// deifinir mensajes de error por valores variable control
							if($var == 1){
								$error_var = "EL MÍNIMO VALOR DE LA VARIABLE <em class = 'text-danger'><u>".$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR AL ÚLTIMO REGISTRADO EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
								$error_fec = "EL MÍNIMO VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR A LA ÚLTIMA REGISTRADA EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
							}else{
								$error_var = "EL VALOR DE LA VARIABLE <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> NO PUEDE SER MENOR Ó IGUAL QUE EL ANTERIOR <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] ."</u></em> EN EL ACTIVO ".$activo;
								$error_fec = "EL VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> NO PUEDE SER MENOR Ó IGUAL A LA ANTERIOR <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec-1] ."</u></em> EN EL ACTIVO ".$activo;
							}

							// Se permite variables control iguales de diferentes fechas
							// if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] >= (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
							if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] > (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
								$array_errores_archivo[$activo.$data_var[$activo][$data['COD_VARIABLE']][$var]] = $error_var;
							}
							
							// Validar fechas del archivo
							$valores = explode('-', $data_fec[$activo][$data['COD_VARIABLE']][$fec]);
							$count = count($valores ?? []);
							if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
								$array_errores_archivo[] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
							}

							// // La fecha debe ser menor al dia actual
							// $interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]), date_create(date('Y-m-d')));
							// $dif_dias = $interval->format('%R%a');
							// if($dif_dias <= 0){
								// $array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA NO PUEDE SER MAYOR A HOY.";
							// }

							// No se permite que la fecha anterior sea mayor o igual a la actual.
							$interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec-1]), date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias <= 0){
								$array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = $error_fec;
							}
						}
					}
				}
				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$VariableControl = VariableControl::findOne(['codigo' => $data[0]]);
					$Activo = Activo::findOne(['codigo' => $data[1]]);
					$model = new ValorVariableActivoIdf();
					$model->id_variable_control = (string)$VariableControl->attributes['id_variable_control'];					
					$model->id_activo = (string)$Activo->attributes['id_activo'];
					$model->valor_variable = $data[2];
					$model->fecha_lectura = $data[3];
					$model->fuente_actualizacion = 'SYSIDF';
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 1;
					if(!$model->save()){
						Yii::error("No se pudo guardar la actualización variable: " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la actualización variable'));
						exit;
					}
				}

				$transaction->commit();
				$this->refresh();
			}

			$searchModel = new ValorVariableActivoIDFSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('variablescontrolIDF', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Variables control',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'array_nota_ayuda' => [],
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_variable_control' => $array_variable_control,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Actualizacion variables de control PRELIMINARES
    **/
	public function actionActualizavariablecontrolpre(){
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

			$VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			}

			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				ini_set('max_execution_time', '300');	//300 seconds = 5 minutes
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 5;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
				// echo "<pre>";print_r($array_data);die;

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_variable = [];$array_activo = [];$array_variable_activo = [];$array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_variable[$data[0]] = $data[0];
					$array_activo[$data[1]] = $data[1];	
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[1],
						'CODIGO_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
					];
					$array_info_activo[$data[1]][] = [
						'COD_VARIABLE' => $data[0],
						'VALOR_VARIABLE' => $data[2],
						'FECHA_LECTURA' => $data[3],
						'FUENTE_ACTUALIZACIÓN' => $data[4],
					];
					$lista_var_activo[$data[1]][$data[0]] = $data[0];
				}	

				// echo "<pre>";print_r($array_variable);die;
				// echo "<pre>";print_r($array_activo);die;
				// echo "<pre>";print_r($array_variable_activo);
				// echo "<pre>";print_r($lista_var_activo);
				// echo "<pre>array_info_activo: ";print_r($array_info_activo);

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar codigo de variables incluidos en el archivo
				$VariablesExistentes = VariableControl::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_variable])
				->count();
				// echo "<pre>";echo $VariablesExistentes.' = '.count($array_variable);
				if($VariablesExistentes <> count($array_variable)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY VARIABLES DE CONTROL QUE NO EXISTEN";
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}
		
				// Validar asignacion de variables - activos
				$array_variable_actualizadas = [];
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$VariableControl = VariableControl::findOne(['codigo' => $data['CODIGO_VARIABLE']]);
					// Validar codigo de variables este asignada al activo
					$Asignaciones = VariableControlActivo::find()
						->select('codigo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_variable_control', $VariableControl->attributes['id_variable_control']])
					->count();
					if($Asignaciones == 0){
						$array_errores_archivo[] = "LA VARIABLE <em class = 'text-danger'><u>".$data['CODIGO_VARIABLE']."</u></em> NO ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
					$array_variable_actualizadas[$Activo->attributes['id_activo'].'-'.$VariableControl->attributes['id_variable_control']] = [
						'id_activo' => $Activo->attributes['id_activo'],
						'id_variable_control' => $VariableControl->attributes['id_variable_control']
					];
				}

				// Consultar ultimos registros de valor variables por activo
				$array_valor_actual_variable = [];
				foreach($lista_var_activo AS $cod_activo => $listaVari){
					$data_variable = (new Consultas)->valorVariablesActivoPRE($id_activo = null,$cod_activo);
					// echo "<pre>";print_r($data_variable);die;
					foreach($data_variable AS $data){
						$array_valor_actual_variable[$cod_activo][$data['codigo']] = [
							'id_activo' => $data['id_activo'],
							'fecha_valor_variable' => $data['fecha_valor_variable'],
							'valor_variable' => $data['valor_variable'],
						];
					}
				}

				// echo "<pre>array_valor_actual_variable: ";print_r($array_valor_actual_variable);  die;

				// Validar informacion sobre fechas y valores de variables de cada activo.
				foreach($array_info_activo AS $activo => $data_activo){
					$data_var = [];$data_fec = [];
/*
					// validar valor maximo variable de control
					$Activo = Activo::findOne(['codigo' => $activo]);
					$VariableControl = VariableControl::findOne(['codigo' => $data_activo[0]['COD_VARIABLE']]);
					$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, $Activo->attributes['id_activo']);
					// echo "<pre>VALORMAX = ";print_r($data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax']);
					// echo "<pre>VALOR_VARIABLE_ARCHIVO = ";print_r($data_activo[0]['VALOR_VARIABLE']);die;
					if((float)$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax'] < (float)$data_activo[0]['VALOR_VARIABLE']){	
						$array_errores_archivo[$activo.$data_var[$data_activo[0]['COD_VARIABLE']]] = "EL MAXIMO VALOR DE LA VARIABLE <em class = 'text-danger'><u>".$data_activo[0]['COD_VARIABLE']."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MENOR AL PROYECTADO <em class = 'text-danger'><u>".$data_variables[$Activo->attributes['id_activo']][$VariableControl->attributes['id_variable_control']]['ValorMax']."</u></em>.";
					}
*/
					// Se carga el array con los ultimos datos registrados en el sistema de cada variable de control incluida en el archivo
					foreach($data_activo AS $data){
						// echo "<pre>data ";print_r($data);
						$data_var[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['valor_variable'];
						$data_fec[$activo][$data['COD_VARIABLE']][0] = $array_valor_actual_variable[$activo][$data['COD_VARIABLE']]['fecha_valor_variable'];
					}

					// echo "<pre>data ";print_r($data_activo);die;
					// echo "<pre>data ";print_r($data_var);die;
					foreach($data_activo AS $data){
						// echo "<pre>";print_r($data);die;

						// Verificar fuente actualización
						if(!Yii::$app->params['fuente_actualizacion_varcontrol_preliminar'][$data['FUENTE_ACTUALIZACIÓN']]){
							$array_errores_archivo[] = "VERIFIQUE LA FUENTE DE ACTUALIZACIÓN <em class = 'text-danger'><u>".$data['FUENTE_ACTUALIZACIÓN']."</u></em> EN ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em>.";
						}

						// print_r($data_var[$activo][$data['COD_VARIABLE']]);die;
						$var = count($data_var[$activo][$data['COD_VARIABLE']]);
						$fec = count($data_fec[$activo][$data['COD_VARIABLE']]);
						$data_var[$activo][$data['COD_VARIABLE']][$var] = $data['VALOR_VARIABLE'];
						$data_fec[$activo][$data['COD_VARIABLE']][$fec] = $data['FECHA_LECTURA'];

						if(!empty($data_fec[$activo][$data['COD_VARIABLE']][0])){

							// definir mensajes de error por valores variable control
							if($var == 1){
								$error_var = "EL MÍNIMO VALOR DE LA VARIABLE <em class = 'text-danger'><u>".$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR AL ÚLTIMO REGISTRADO EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
								$error_fec = "EL MÍNIMO VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> DEL ACTIVO <em class = 'text-danger'><u>".$activo."</u></em> DEBE SER MAYOR A LA ÚLTIMA REGISTRADA EN EL SISTEMA PARA LA VARIABLE ".$data['COD_VARIABLE'];
							}else{
								$error_var = "EL VALOR DE LA VARIABLE <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var]."</u></em> NO PUEDE SER MENOR Ó IGUAL QUE EL ANTERIOR <em class = 'text-danger'><u>".(float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] ."</u></em> EN EL ACTIVO ".$activo;
								$error_fec = "EL VALOR DE LA FECHA DE LECTURA <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec]."</u></em> NO PUEDE SER MENOR Ó IGUAL A LA ANTERIOR <em class = 'text-danger'><u>".$data_fec[$activo][$data['COD_VARIABLE']][$fec-1] ."</u></em> EN EL ACTIVO ".$activo;
							}
/*
							// Se permite variables control iguales de diferentes fechas
							// if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] >= (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
							if((float)$data_var[$activo][$data['COD_VARIABLE']][$var-1] > (float)$data_var[$activo][$data['COD_VARIABLE']][$var]){
								$array_errores_archivo[$activo.$data_var[$activo][$data['COD_VARIABLE']][$var]] = $error_var;
							}
*/
							// Validar fechas del archivo
							$valores = explode('-', $data_fec[$activo][$data['COD_VARIABLE']][$fec]);
							$count = count($valores ?? []);
							if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
								$array_errores_archivo[] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
							}

							// La fecha debe ser menor al dia actual
							$interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]), date_create(date('Y-m-d')));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias < 0){
								$array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = "VERIFIQUE LA FECHA LECTURA <em class = 'text-danger'><u>".$data['FECHA_LECTURA']."</u></em> en ACTIVO <em class = 'text-danger'><u>".$activo.".</u></em> ÉSTA NO PUEDE SER MAYOR A HOY.";
							}

							// No se permite que la fecha anterior sea mayor o igual a la actual.
							$interval = date_diff(date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec-1]), date_create($data_fec[$activo][$data['COD_VARIABLE']][$fec]));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias <= 0){
								$array_errores_archivo[$data_fec[$activo][$data['COD_VARIABLE']][$fec]] = $error_fec;
							}
						}
					}
				}
				// echo "<pre>";print_r($array_errores_archivo); die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// echo "<pre>";print_r($array_variable_actualizadas);
				foreach($array_variable_actualizadas AS $key => $data){
				// echo "<pre>";print_r($data['id_activo'].' - '.$data['id_variable_control']);
					ValorVariableActivoPre::updateAll(['activate' => 0], 'id_variable_control = '.$data['id_variable_control'].' AND id_activo = '.$data['id_activo']);
				}

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$VariableControl = VariableControl::findOne(['codigo' => $data[0]]);
					$Activo = Activo::findOne(['codigo' => $data[1]]);
					$model = new ValorVariableActivoPre();
					$model->id_variable_control = (string)$VariableControl->attributes['id_variable_control'];
					$model->id_activo = (string)$Activo->attributes['id_activo'];
					$model->valor_variable = $data[2];
					$model->fecha_lectura = $data[3];
					$model->fuente_actualizacion = $data[4];
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 0;
					if(!$model->save()){
						Yii::error("No se pudo guardar la actualización variable: " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la actualización variable'));
						exit;
					}

					$data = [
						'activo' => (string)$Activo->attributes['id_activo'],
						'variable_control' => (string)$VariableControl->attributes['id_variable_control'],
						'valor_variable' => $data[2],
					];
				}

				// activar el ultimo registro del archivo.
				foreach($array_activo AS $cod_activo){
					$idActivo = Activo::findOne(['codigo' => $cod_activo]);
					$id_valor_variable_activo_pre = ValorVariableActivoPre::find()
						->where("activate=:activate AND id_activo=:id_activo", [":activate" => 0, 'id_activo' => $idActivo->attributes['id_activo']])
					->max('id_valor_variable_activo_pre');
					ValorVariableActivoPre::updateAll(['activate' => 1], 'id_valor_variable_activo_pre = '.$id_valor_variable_activo_pre);
				}

				$transaction->commit();
				$this->refresh();
			}

			$searchModel = new ValorVariableActivoPRESearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('variablescontrolPRE', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Variables control',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'array_nota_ayuda' => [],
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_variable_control' => $array_variable_control,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
	** actualización individual variable de control
    **/
	public function actionActualizarvarcontrolpre(){
        try {
			date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}
		
			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post()){
				foreach(Yii::$app->request->post() AS $valor){
					if(!$valor){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. Falta información</label>'));                
						exit;
					}
				}
/*
				$ValorVariableActivo = ValorVariableActivoPre::findOne(['activate' => 1, 'id_activo' => Yii::$app->request->post('activo'), 'id_variable_control' => Yii::$app->request->post('variable_control')]);
				if((float)$ValorVariableActivo->attributes['valor_variable'] >= (float)str_replace(',','',Yii::$app->request->post('valor_variable'))){
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>el valor variable debe ser mayor que la última actualización '.$ValorVariableActivo->attributes['valor_variable'].'</em></label>'));                
					exit;
				}
*/
				$diferencia = date_diff(date_create($ValorVariableActivo->attributes['fecha_lectura']), date_create(Yii::$app->request->post('fecha_lectura')));
				if($ValorVariableActivo->attributes['fecha_lectura']){
					if($diferencia->format('%R%a') < 0){
						return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>la fecha de lectura debe ser mayor que la última actualización.</em></label>'));                
						exit;
					}
				}
/*
				$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, Yii::$app->request->post('activo'));
				// echo "<pre>->";print_r($data_variables);die;
				if((float)$data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['ValorMax'] < (float)str_replace(',','',Yii::$app->request->post('valor_variable'))){
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control. <br><em>el valor variable no puede ser mayor que al proyectado ('.number_format($data_variables[Yii::$app->request->post('activo')][Yii::$app->request->post('variable_control')]['ValorMax']).').</em></label>'));                
					exit;
				}
*/
				// inactivar las anteriores actualizaciones de la variable
				ValorVariableActivoPre::updateAll(['activate' => 0], 'id_activo = '.Yii::$app->request->post('activo').' AND id_variable_control = '.Yii::$app->request->post('variable_control'));

				// Insertar nueva actualización de la variable
				$Model = new ValorVariableActivoPre();	
				$Model->valor_variable = str_replace(',','',Yii::$app->request->post('valor_variable'));
				$Model->id_variable_control = Yii::$app->request->post('variable_control');
				$Model->id_activo = Yii::$app->request->post('activo');
				$Model->fecha_lectura = Yii::$app->request->post('fecha_lectura');
				$Model->activate = 1;
				$Model->usuario_id = Yii::$app->user->id;
				$Model->fecha_creacion = date('Y-m-d H:i:s');
				$Model->fuente_actualizacion = Yii::$app->request->post('fuente_actualizacion');
				if(!$Model->save()){
					Yii::error("No se pudo crear la actualización de la variable de control: " . print_r($Model->getErrors(), true), "error", "application.controller.VehiculoController");
					return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la variable de control</label>'));
					exit;
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>la variable se actualizó correctamente</label>'));
				exit;
			}else{
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label>no se envió información para la actualización</label>'));
				exit;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Actualizacion valor variable de control en firestore
    **/
	private function Actualizavariablefirestore($data){
        try {
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);

            $firestore = (new Factory)
                ->withServiceAccount($serviceAccount)
                ->createFirestore();

          // Se obtiene el id de la empresa asignado en firestore
            $collectionReference = $firestore->collection('empresas');
            $snapshot = $collectionReference->documents();
            foreach ($snapshot as $value) {
                if($value->existencia('id_administremos') && $value->existencia('id_administremos') == Yii::$app->user->identity->id_empresa)
                    $id_empresa = $value->get('id_empresa');
            }

			// Se consulta información del activo actualizado
			$activo = Activo::findOne([$data['activo']]);

			foreach ($activo->revisionActivos as $value) {
				if($value->activate == 1){
					$id_revision = $value->id_revision;
				}
			}
			
			foreach ($activo->variableControlActivos as $value) {
				if($value->activate == 1 && $value->num_variable == 1){
					$ied_variable_kms = $value->valor_max_diario;
					$id_variable_control_principal = $value->id_variable_control;
				}
			}

			// Si variable actualizada en la misma que la primera variable asignada al activo
			if($id_variable_control_principal == $data['variable_control']){
				// Se borra las asignaciones creadas
				$id_empleado = EmpleadoActivo::find()
					->select('id_empleado')
					->Where(['in', 'id_activo', $data['activo']])
				->All();
				$array = [];
				foreach ($id_empleado as $key => $value) {
					$array[$value->id_empleado] = $value->id_empleado;
				}
				foreach ($array as $value) {
					$name = strtoupper($activo->attributes['codigo']).'-'.$value;
					$firestore->collection('Vehiculos')->document($name)->delete();
				}
			}

			// Actualizar kilometraje en el vehiculo
			$collection = $firestore->collection('Vehiculos');
            $id_empleado = EmpleadoActivo::find()
                ->select('id_empleado')
                ->Where(['in', 'id_activo', $data['activo']])
                ->andWhere(['in', 'activate', 1])
				->groupBy('id_empleado')
            ->All();
            $array = [];
            foreach ($id_empleado as $key => $value) {
                // echo '<br>->'.strtoupper($activo->attributes['codigo'].'-'.$value->id_empleado);
				// Si variable actualizada en la misma que la primera variable asignada al activo
				if($id_variable_control_principal == $data['variable_control']){
					$vehiculo = $collection->document(strtoupper($activo->attributes['codigo'].'-'.$value->id_empleado));
					$vehiculo->set([
						'combustible' => 0, 
						'empresa' => '/empresas/empresa'.$id_empresa,
						'id' => $data['activo'],
						'id_empleado' => (string)$value->id_empleado,
						'id_empresa' => $id_empresa,
						'id_revision' => (string)$id_revision,
						'id_variable_control' => $data['variable_control'],
						'ied' => (string)$ied_variable_kms,
						'kilometraje' => str_replace(',', '', $data['valor_variable']),
						'nombre' => strtoupper($activo->attributes['codigo']),
					], true);
				}
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionAsociaciontareasactrrhh(){
        try {
			ini_set('memory_limit', '256M');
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

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'humano')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			// echo "<pre>";print_r($_FILES);
			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 2;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
			 

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_tarea = [];$array_activo = [];$array_variable_activo = [];// $array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_activo[$data[0]] = $data[0];
					$array_tarea[$data[1]] = $data[1];
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[0],
						'ID_TAREA' => $data[1],
					];
				}	

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>ActivosExistentes : ";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar id tarea incluidos en el archivo
				$TareasExistentes = TareaTeorica::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->count();
				// echo "<pre>TareasExistentes : ";echo $TareasExistentes.' = '.count($array_tarea);
				if($TareasExistentes <> count($array_tarea)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY TAREAS QUE NO EXISTEN";
				}

				// Validar qur las acciones de las tareas esten inactivas.
				$TareasExistentes = TareaTeorica::find()
					// ->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->All();
				foreach($TareasExistentes AS $data){
					if($data->accion->activate == 0){
						$array_errores_archivo[] = "LA ACCIÓN INCLUIDA EN LA TAREA <em class = 'text-danger'><u>".$data->id_tarea_teorica."</u></em> ESTA INACTIVA.";
					}
				}


				// echo "<pre>";print_r($array_activo);
				// echo "<pre>";print_r($array_tarea);die;

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// Validar asignacion de tareas - activos
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data['ID_TAREA']]);

					// Consultar si tarea ya esta asignada al activo
					$Asignaciones = PlanManto::find()
						->select('id_plan_trabajo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_tarea_politica', $Tarea->attributes['id_tarea_politica']])
					->count();
					if($Asignaciones > 0){
						$array_errores_archivo[] = "LA TAREA <em class = 'text-danger'><u>".$data['ID_TAREA']."</u></em> YA ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// echo "<pre>";print_r($array_data);die;

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$model = new PlanManto();
					$Activo = Activo::findOne(['codigo' => $data[0]]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data[1]]);

					$model->valor_variable = 0;
					$model->fecha_inicio = date('Y-m-d H:i:s');
					$model->fecha_final = null;
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 1;
					$model->id_activo = $Activo->attributes['id_activo'];
					$model->id_tarea_politica = $Tarea->attributes['id_tarea_politica'];
					$model->f_ultima_ejecucion = null;
					$model->nombre = trim($Tarea->tareaTeorica->accion->nombre).' '.(($Tarea->tareaTeorica->id_parte)?$Tarea->tareaTeorica->parte->nombre:$Tarea->tareaTeorica->complemento0->nombre);
					if(!$model->save()){
						Yii::error("No se pudo guardar la asociacion de tareas - activos: " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar asociación de tareas - activos'));
						exit;
					}
				}

				$transaction->commit();
			}

            $model = new PlanManto();
 
            // Obtener activos ya usadas en planes de mantenimiento
            $activo = Activo::find()
                ->where("activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, ":id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_activo = [];
            foreach ($activo as $key => $value) {
                $usos = PlanManto::find()
                    ->innerJoin('activo', 'activo.id_activo = plan_trabajo.id_activo')
                    ->where("plan_trabajo.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'plan_trabajo.id_activo' ,$value['id_activo']])
                ->count();
                $array_activo[$value['attributes']['id_activo']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de los activos en planes
            $asociaciones_activo = PlanManto::find()
                ->select(['id_activo', 'COUNT(id_tarea_politica) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_activo')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_activo = [];
            foreach ($asociaciones_activo as $key => $value) {
                $array_asociaciones_activo[$value['id_activo']] = ['usos' => $value['usos']];
            }

            // Obtener tareas ya usadas en planes de mantenimiento
            $array_tarea = [];
            foreach ((new Consultas)->lista_tareas() as $key => $value) {
                $usos = PlanManto::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
                    ->where("plan_trabajo.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'plan_trabajo.id_tarea_politica' ,$value['id_tarea_politica']])
                ->count();

                $array_tarea[$value['id_tarea_politica']] = ['padre' => strtoupper(trim($value['padre'])),'nombre' => strtoupper($value['accion'].' '.$value['parte']), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de las tareas en planes
            $asociaciones_tarea = PlanManto::find()
                ->select(['id_tarea_politica', 'COUNT(id_activo) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_tarea_politica')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_tarea = [];
            foreach ($asociaciones_tarea as $key => $value) {
                $array_asociaciones_tarea[$value['id_tarea_politica']] = ['usos' => $value['usos']];
            }

			$politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
				->All();
			$array_politica = [];
			foreach ($politica as $key => $value) {
				$array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
			}

            $searchModelActivo = new ActivoEmpleadoSearch();
			$params = Yii::$app->request->queryParams;

			$params['activo.activate'] = 1; // Se filtra solo los que esta activos
            $dataProviderActivo = $searchModelActivo->search($params);

            $searchModelTarea = new TareaTeoricaPlanEmpleadoSearch();
            $searchModelTarea->activate = 1; // Se filtra solo las que esta activos
            $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);	
            // $dataProviderTarea->query->andWhere('id_clasificacion <> 1');
            // $dataProviderTarea->pagination->pageSize = 3; 
            return $this->render('asignacionrrhh', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Plan Mantenimiento',
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                'searchModelTarea' => $searchModelTarea,
                'dataProviderTarea' => $dataProviderTarea,
                'array_activo' => $array_activo,
                'array_asociaciones_activo' => $array_asociaciones_activo,
                'array_tarea' => $array_tarea,
                'array_asociaciones_tarea' => $array_asociaciones_tarea,
                'permisos' => $permisos,
				'array_politica_manto' => $array_politica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    public function actionCreacion_planmantorrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();
                $msg = '';
                switch (Yii::$app->request->post('fuente')) {
                    case 'creacion':
                        // Se recorre activos elegidas por el usuario.
                        foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                            // Se recorre tareas elegidas por el usuario.
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                if(!$this->insertarPlanManto($id_activo, $id_tarea, $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el plan manto con tarea_politica id: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                        }

                        $msg = '<label>Se creo lo(s) plane(s) correctamente</label>';
                        break;
                    case 'edicion':
                        $array_elegidas = [];$array_usadas = [];$array_existentes = [];

                        // Si se edita un activo
						$count = count(json_decode(Yii::$app->request->post('activos')) ?? []);
                        if($count == 1){
                            $id_activo = json_decode(Yii::$app->request->post('activos'))[0];
                            // tareas existentes en bd
                            $tarea_existente = PlanManto::find()
                                ->where("id_activo=:id_activo AND activate=:activate", [':id_activo' => $id_activo, ':activate' => 1])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }

                            // tareas elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                $array_elegidas[$id_activo.'-'.$id_tarea] = $id_activo.'-'.$id_tarea;
                            }
                    
                            // tareas teoricas incluidas en tareas de mantenimiento
                            $tarea_usada = PlanManto::find()
                                ->select('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                                ->innerJoin('tarea', 'plan_trabajo.id_tarea_politica = tarea.id_tarea_politica AND tarea.id_activo = plan_trabajo.id_activo')
								->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND id_estado NOT IN ('.Yii::$app->params['estado_cierre'].','.Yii::$app->params['estado_anulada'].')')
                                ->where("plan_trabajo.id_activo=:id_activo AND plan_trabajo.activate=:activate", [':id_activo' => $id_activo, ':activate' => 1])
                                ->groupBy('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                            ->All();
                            foreach ($tarea_usada as $key => $value){
                                $array_usadas[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }
                        }

                        // Si se edita una tarea
						$count = count(json_decode(Yii::$app->request->post('tareas')) ?? []);
                        if($count == 1){
                            $id_tarea_politica = json_decode(Yii::$app->request->post('tareas'))[0];

                            // tareas teoricas existentes en bd
                            $tarea_existente = PlanManto::find()
                                ->where("id_tarea_politica=:id_tarea_politica AND activate=:activate", [':id_tarea_politica' => $id_tarea_politica, ':activate' => 1])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            }

                            // activos elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                                $array_elegidas[$id_activo.'-'.$id_tarea_politica] = $id_activo.'-'.$id_tarea_politica;
                            }

                            // // tareas teoricas incluidas en tareas de mantenimiento
                            // $tarea_usada = PlanManto::find()
                                // ->select('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                                // ->innerJoin('tarea', 'plan_trabajo.id_tarea_politica = tarea.id_tarea_politica')
                                // ->where("plan_trabajo.id_tarea_politica=:id_tarea_politica", [':id_tarea_politica' => $id_tarea_politica])
                                // ->groupBy('plan_trabajo.id_activo, plan_trabajo.id_tarea_politica')
                            // ->All();
                            // foreach ($tarea_usada as $key => $value){
                                // $array_usadas[$value['id_activo'].'-'.$value['id_tarea_politica']] = $value['id_activo'].'-'.$value['id_tarea_politica'];
                            // }
                        }

                        $array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
                        $array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);

                        // echo "<pre>array_existentes: ";print_r($array_existentes);
                        // echo "<pre>array_elegidas: ";print_r($array_elegidas);
                        // echo "<pre>array_usadas: ";print_r($array_usadas);
                        // echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
                        // echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
                        // die;

						$count = count($array_crear ?? []);
                        if($count > 0){
                            foreach ($array_crear as $key => $value) {
                               $datos = explode('-', $value);
                                if(!$this->insertarPlanManto($datos[0], $datos[1], $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el plan manto con tarea_politica id: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                            $msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
                        }

						$count = count($array_borrar ?? []);
                        if($count > 0){
                            foreach ($array_borrar as $key => $value) {
                                $datos = explode('-', $value);
                                // PlanManto::deleteAll('id_activo=:id_activo AND id_tarea_politica=:id_tarea_politica', ['id_activo' => $datos[0], ':id_tarea_politica' =>  $datos[1]]);
								PlanManto::updateAll(['activate' => 0], "id_activo = ".$datos[0]." AND id_tarea_politica = ".$datos[1]);
							}
                            $msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
                        }

						$count1 = count($array_crear ?? []);
						$count2 = count($array_borrar ?? []);
                        if($count1 == 0 && count($array_borrar) == 0){
                            $msg = '<label>Se guardó correctamente sin cambios<br><span class="text-danger" style="font-size:0.7em"><em>las tarea usadas no se pueden borrar</em></span></label>';
                        }

                        if($count1 > 0 && $count2 == 0){
                            $msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
                        }

                        if($count1 == 0 && $count2 > 0){
                            $msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
                        }

                        if($count1 > 0 && $count2 > 0){
                            $msg = '<label>Se crea y elimina tarea(s) correctamente</label>';
                        }

                        break;
                    default:
                        return $this->render('error', [
                            'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                            'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                        ]);
                        break;
                }
                $transaction->commit();
                echo json_encode(array('success' => 1, 'msg' => $msg));exit;
            }else{
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para crear plan manto</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEdicionasignacionrrhh(){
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
                if($value['url'] == 'humano')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }
			
            if(Yii::$app->request->post('id_activo')){
                Yii::$app->session->open(); 
                Yii::$app->session['humano-id_activo-'.Yii::$app->user->id] = Yii::$app->request->post('id_activo');
                $id_activo = Yii::$app->request->post('id_activo');

                Yii::$app->session['humano-id_tarea_teorica-'.Yii::$app->user->id] = null;
                $id_tarea_teorica = Yii::$app->session['humano-id_tarea_teorica-'.Yii::$app->user->id];

                Yii::$app->session['humano-nombre-'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['humano-id_activo-'.Yii::$app->user->id]){
                Yii::$app->session['humano-id_tarea_politica-'.Yii::$app->user->id] = null;
                $id_activo = Yii::$app->session['humano-id_activo-'.Yii::$app->user->id];
                $nombre = Yii::$app->session['humano-nombre-'.Yii::$app->user->id];
            }

            if(Yii::$app->request->post('id_tarea_politica')){
                Yii::$app->session->open();
                Yii::$app->session['humano-id_activo-'.Yii::$app->user->id] = null;
                $id_activo = Yii::$app->session['humano-id_activo-'.Yii::$app->user->id];

                Yii::$app->session['humano-id_tarea_politica-'.Yii::$app->user->id] = Yii::$app->request->post('id_tarea_politica');
                $id_tarea_politica = Yii::$app->request->post('id_tarea_politica');

                Yii::$app->session['humano-nombre-'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }
            
            if(Yii::$app->session['humano-id_tarea_politica-'.Yii::$app->user->id]){
                $id_tarea_politica = Yii::$app->session['humano-id_tarea_politica-'.Yii::$app->user->id];
                Yii::$app->session['humano-id_activo-'.Yii::$app->user->id] = null;
                $nombre = Yii::$app->session['humano-nombre-'.Yii::$app->user->id];
            }           

            if(isset($id_tarea_politica)){
                $searchModelActivo = new ActivoEmpleadoSearch();
                $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Empleados';
            }

            if(isset($id_activo)){
				$searchModelTarea = new TareaTeoricaPlanEmpleadoSearch();
                $searchModelTarea->activate = 1; // Se filtra solo los que esta empleados
                $searchModelTarea->id_clasificacion = Yii::$app->params['id_area_gestion_rrhh']; // Se filtra solo las de clasificación técnica
                $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Tareas';
            }

			$politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_politica = [];
			foreach ($politica as $key => $value) {
				$array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
			}

            $model = new TareaTeorica();
            return $this->render('edicionAsignacionesrrhh', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelActivo' => isset($searchModelActivo)?$searchModelActivo:null,
                'dataProviderActivo' => isset($dataProviderActivo)?$dataProviderActivo:null,           
                'id_tarea' => isset($id_tarea_politica)?$id_tarea_politica:null,
                'searchModelTarea' => isset($searchModelTarea)?$searchModelTarea:'',
                'dataProviderTarea' => isset($dataProviderTarea)?$dataProviderTarea:'',
                'id_activo' => isset($id_activo)?$id_activo:null,
                'nombre' => $nombre,
                'permisos' => $permisos,
				'array_politica_manto' => $array_politica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Data formulario para inicializar fechas plan de mantenimiento.
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionFechasprogramarrhh(){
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
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}
		
			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}

			if(Yii::$app->request->post('hasEditable')){
				$transaction = Yii::$app->db->beginTransaction();

				// echo "<pre>";print_r(Yii::$app->request->post());
				// echo "<pre>";print_r(Yii::$app->request->get());
				// echo "<pre>";print_r($plan->attributes);
				// die;
				
				// validar envió de información necesaria para realizar la actualización. Esta información no depende del usuario
				if(
					!Yii::$app->request->get('editableKey') || 
					empty(Yii::$app->request->get('editableKey'))
				){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar la información necesario para realizar la actualización.<label>']);
					exit;
				}

				if(!Yii::$app->request->post('valor_variable') || empty(Yii::$app->request->post('valor_variable'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe enviar el valor de la variable para actualizar.<label>']);
					exit;
				}

				// if(!Yii::$app->request->post('hijas') || empty(Yii::$app->request->post('hijas'))){
					// return json_encode(['success'=> '0', 'message'=>'<label>Se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.<label>']);
					// exit;
				// }

				$keyRegistro = Yii::$app->request->get('editableKey');
				$plan = PlanManto::findOne($keyRegistro);

				// echo $plan->attributes['valor_variable']." >= ".Yii::$app->request->post('valor_variable');die;
				if($plan->attributes['valor_variable'] >= Yii::$app->request->post('valor_variable')){
					return json_encode(['success'=> '0', 'message'=>'<label>El valor digitado debe ser mayor que el valor actual.<label>']);
				}

				
				$plan->valor_variable = Yii::$app->request->post('valor_variable');
				
				if(!$plan->save()){
					Yii::error("No se pudo asignar fecha inicio plan manto: " . print_r($plan->getErrors(), true), "error", "application.controller.PlanmantoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));
				}

				$Tareas = (new Consultas)->hijosTarea($plan->attributes['id_tarea_politica']);
				$array_tarea = [];
				foreach(explode(',',$Tareas['ids']) AS $value){
					$array_tarea[$value] = $value;
				}

				// Se descarta el id_tarea elegida, porque ya se inicializo mas arriba.
				unset($array_tarea[$plan->attributes['id_tarea_politica']]);

				// echo "<pre>keyRegistro: ";print_r($keyRegistro);
				// echo "<pre>valor_variable: ";print_r($plan->attributes['valor_variable']);
				// echo "<pre>keyRegistro: ";print_r($id_estructura_arbol->attributes['id_estructura_arbol']);
				// echo "<pre>array_tarea: ";print_r($array_tarea);die;
				foreach($array_tarea AS $id_tarea_pol => $tarea){
					// echo "<pre>=>$id_tarea_pol : ";print_r($tarea);
					$plan_hijo = PlanManto::findOne(['id_activo' => $plan->attributes['id_activo'], 'id_tarea_politica' => $id_tarea_pol]);
					// Si la tarea esta incluida en un plan.
					if($plan_hijo){
						// Si la tarea no esta inicializada o el usuario decide incluir las hijas
						if($plan_hijo->valor_variable == 0 || Yii::$app->request->post('hijas') == 'S'){
							$plan_hijo->valor_variable = $plan->attributes['valor_variable'];
							if(!$plan_hijo->save()){
								Yii::error("No se pudo asignar fecha inicio plan manto hijo: " . print_r($plan_hijo->getErrors(), true), "error", "application.controller.PlanmantoController");
								$transaction->rollback();   
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información plan manto hijo</label>')); 
							}
						}
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Dato guardado correctamente</label>'));
			}

			if(!Yii::$app->request->post('lista_vehiculos')){
				if(Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario]){
					$id_activo = Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario];
					$var_control = Yii::$app->session["hummano-variable_control-".Yii::$app->user->identity->id_usuario];
				}else{
					Yii::$app->session->open();
					Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario] = '-1';
					Yii::$app->session["hummano-variable_control-".Yii::$app->user->identity->id_usuario] = '-1';

					$id_activo = Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario];
					$var_control = Yii::$app->session["hummano-variable_control-".Yii::$app->user->identity->id_usuario];
				}
			}else{
				Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->post('lista_vehiculos');
				Yii::$app->session["hummano-variable_control-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->post('variable_control');
				$id_activo = Yii::$app->session["hummano-lista_vehiculos-".Yii::$app->user->identity->id_usuario];
				$var_control = Yii::$app->session["hummano-variable_control-".Yii::$app->user->identity->id_usuario];
			}

			// echo "<pre>";print_r((new Consultas)->CalculoIncrementoEstimadoDiario($id_activo, $var_control)[$id_activo][$var_control]);die;

			$searchModel = new PlanMantoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			$dataProvider->query->andWhere('plan_trabajo.id_activo = '.$id_activo);
			$dataProvider->query->andWhere('variable_control_activo.id_variable_control = '.$var_control);

			return $this->render('inicializarrrhh', [
				'id_modulo' => $id_modulo,
				'model' => $dataProvider,
				'array_nota_ayuda' => $array_nota_ayuda,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
				'vehiculo_consultado' => $id_activo,
				'variable_consultada' => $var_control,
				'info_var_ctrl' => (new Consultas)->CalculoIncrementoEstimadoDiario($id_activo, $var_control)[$id_activo][$var_control],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado tareas',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Consultar programa de mantenimiento no generado
     * @return Lista de tareas a ejecutar en un periodo de tiempo
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionProgramanogeneradorrhh(){
        try {
			// ini_set('memory_limit', '128M');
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
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}	

			$objetos = new FuncionesController();
            $datosplan = [];
		   
			
			if(Yii::$app->request->get('params')['lista_vehiculos'])
				$lista_vehiculos = Yii::$app->request->get('params')['lista_vehiculos'];
			if(Yii::$app->request->post('lista_vehiculos'))
				$lista_vehiculos = Yii::$app->request->post('lista_vehiculos');			
			
			if(Yii::$app->request->get('params')['fecha_inicio'])
				$fecha_inicio = Yii::$app->request->get('params')['fecha_inicio'];
			if(Yii::$app->request->post('fecha_inicio'))
				$fecha_inicio = Yii::$app->request->post('fecha_inicio');			

			if(Yii::$app->request->get('params')['fecha_final'])
				$fecha_final = Yii::$app->request->get('params')['fecha_final'];
			if(Yii::$app->request->post('fecha_final'))
				$fecha_final = Yii::$app->request->post('fecha_final');	


            if($lista_vehiculos){
				$i = 0;
				$lista_variable_control = [];
				$lista_tipo_politica = [];
				$lista_variable = $this->actionVariablerrhh($lista_vehiculos);				
				foreach(json_decode($lista_variable) AS $id_variable => $variable){
					$lista_variable_control[$variable] = $variable;
					$data_tarea = (new consultas)->plan_mantenimiento('nogenerado', $lista_vehiculos, $id_variable, null, Yii::$app->params['id_area_gestion_rrhh']);

					foreach((array)$data_tarea AS $id_key => $tarea){
						$datosProyeccion = $this->CronogramaProyeccionPlan($tarea, $fecha_final, $fecha_inicio);
						$lista_tipo_politica[$tarea['tipo_politica']] = $tarea['tipo_politica'];
						foreach($datosProyeccion AS $key => $value){
							$datosplan[$i] = [
								'politica_mantenimiento' => $tarea['política_mantenimiento'],
								'parte' => $tarea['parte'],
								'tarea' => $tarea['tarea'],
								'tipo_politica' => $tarea['tipo_politica'],
								'frecuencia' => $tarea['frecuencia'],
								'tiempo_caracterizacion' => $tarea['tiempo_ejecucion'],
								'agrupacion_tarea' => $tarea['agrupacion_tarea'],
								'activo' => $tarea['activo'],
								'fecha_ejecución' => $value['fecha_ejecucion'],
								'mes' => date('m', strtotime($value['fecha_ejecucion'])),
								'dia' => date('d', strtotime($value['fecha_ejecucion'])),
								'nombre_dia' => $objetos->nombreDia(date('w', strtotime($value['fecha_ejecucion']))),
								'variable_control' => $variable,
								'vlr_variable_ejecución' => number_format($value['vlr_actual_var']),
							];
							$i++;
						}
					}
				}
            }

			return $this->render('programaNoGeneradorrhh', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',
				'array_nota_ayuda' => $array_nota_ayuda,
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'items' => $datosplan,
                'vehiculo_consultado' => $lista_vehiculos,
                'fecha_inicio' => isset($fecha_inicio)?$fecha_inicio:null,
                'fecha_final' => isset($fecha_final)?$fecha_final:null,
				'lista_variable_control' => $lista_variable_control,
				'lista_tipo_politica' => $lista_tipo_politica,
                'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
	}

    /**
     * Data de las variables de control asignada a un activo.
	 * Recibe parametro cuando se usa el metodo en el programa sin generar plan.
     * @return Lista variables de control asignada a un activo
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionVariablerrhh($id_activo = null){
        try {	
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

		    if (Yii::$app->user->identity && !Yii::$app->request->post() && !$id_activo) {
                return $this->redirect(["site/menu"]);
            }

			if(!$id_activo){
				// $id_activo = Yii::$app->request->post('id_activo');
				$id_activo = 'AND activo.id_activo = '.Yii::$app->request->post('id_activo');
			}else{
				if($id_activo == '%'){
					$id_activo = '';
				}else{
					$id_activo = 'AND activo.id_activo = '.$id_activo;
				}
			}

			$VariableControl = VariableControl::find()
				->select('variable_control.id_variable_control, variable_control.nombre, variable_control.id_sistema_medida')
				->innerJoin('variable_control_activo', 'variable_control.id_variable_control = variable_control_activo.id_variable_control')
				// ->innerJoin('activo','activo.id_activo = variable_control_activo.id_activo and activo.id_activo = '.$id_activo )
				->innerJoin('activo','activo.id_activo = variable_control_activo.id_activo '.$id_activo)
				->where("variable_control.activate=:activate AND id_tipo_activo=:id_tipo_activo", [":id_tipo_activo" => 0,":activate" => 1])
				->groupBy('variable_control.id_variable_control, variable_control.nombre, variable_control.id_sistema_medida')
				->orderBy(['variable_control.nombre' => SORT_ASC])
			->All();
				
			$array_variable_control = [];
			foreach ($VariableControl as $key => $value) {
				$array_variable_control[$value->id_variable_control] = $value->nombre;
				
				// $ied = VariableControlActivo::findOne(['id_variable_control' => $value->id_variable_control]);
				// echo '<pre>';print_r($ied['attributes']['ied_estimado_diario']);
			}
			
			return json_encode($array_variable_control);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Se genera cronograma de mantenimiento teniendo en cuenta proyecciones.
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionGeneracionprogramarrhh(){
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
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}
			
			$Prioridad = Prioridad::find()
				->where("activate=:activate AND uso='Ot'", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_prioridad = [];
			foreach ($Prioridad as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));
				
				$array_prioridad[$value['attributes']['id_prioridad']] = $label;
			}

			$Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->where("id_area=:id_area AND id_empresa=:id_empresa AND subproceso.activate=:activate", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":id_empresa" => Yii::$app->user->identity->id_empresa,":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_subproceso = [];
			foreach ($Subproceso as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));
				
				$array_subproceso[$value['attributes']['id_subproceso']] = $label;
			}
			
			$VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			} 

			// echo "<pre>get = ";print_r(Yii::$app->request->get('params'));
			// echo "<pre>post = ";print_r(Yii::$app->request->post());
			// die;

			$fecha_inicio = '';
			$variable_control = '%';
			if(Yii::$app->request->get('params')['lista_vehiculos'])
				$lista_vehiculos = Yii::$app->request->get('params')['lista_vehiculos'];
			if(Yii::$app->request->post('lista_vehiculos'))
				$lista_vehiculos = Yii::$app->request->post('lista_vehiculos');
		

			if(Yii::$app->request->get('params')['fecha_final'])
				$fecha_final = Yii::$app->request->get('params')['fecha_final'];
			if(Yii::$app->request->post('fecha_final'))
				$fecha_final = Yii::$app->request->post('fecha_final');	

			if(!$lista_vehiculos){
				$id_activo = '';
				$fecha_final = '';
			}else{
				$id_activo = $lista_vehiculos;
			}

			$datosplan = [];
			if($lista_vehiculos){
				$datosplan = (new consultas)->plan_mantenimiento('generar', $id_activo, $variable_control, $fecha_final, Yii::$app->params['id_area_gestion_rrhh']);

				foreach((array)$datosplan AS $id_key => $tarea){
					$lista_variable_control[$tarea['variable_control']] = $tarea['variable_control'];
					$lista_tipo_politica[$tarea['tipo_politica']] = $tarea['tipo_politica'];

					$datosProyeccion = $this->CronogramaProyeccionPlan($tarea, $fecha_final, null);
					$count = count($datosProyeccion ?? []);
					if($count > 0){
						$items[] = $tarea;
					}
				}
				$datosplan = $items;
			}

			$searchModel = new PlanMantoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('generacionrrhh', [
				'id_modulo' => $id_modulo,
				'array_nota_ayuda' => $array_nota_ayuda,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
				'vehiculo_consultado' => $id_activo,
				'fecha_inicio' => null,
				'fecha_final' => $fecha_final,
				'lista_variable_control' => $lista_variable_control,
				'lista_tipo_politica' => $lista_tipo_politica,					
				'array_prioridad' => $array_prioridad,
				'array_subproceso' => $array_subproceso,
				'array_variable_control' => $array_variable_control,
				'items' => $datosplan,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado tareas',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Se reprograma programa de mantenimiento de las tareas ya generada.
	 * @return Lista de tareas del plan generado
     * @throws NotFoundHttpException if the model cannot be found
    */
    public function actionReprogramacionprogramarrhh(){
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
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}
		
			$VariableControl = VariableControl::find()
				->where("id_empresa=:id_empresa AND activate=:activate", [":id_empresa" => 1, ":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				if(Yii::$app->params['tipo_letra'] == 'none')
					$label = $value['attributes']['nombre'];
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$label = mb_strtoupper($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$label = mb_strtolower($value['attributes']['nombre']);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$label = ucwords(mb_strtolower($value['attributes']['nombre']));

				$array_variable_control[$value['attributes']['id_variable_control']] = $label;
			} 

			Yii::$app->session->open();			
			if(Yii::$app->request->post()){
				$id_activo = Yii::$app->request->post('lista_vehiculos');
				$variable_control = Yii::$app->request->post('variable_control');
				$fecha_inicial = Yii::$app->request->post('fecha_inicial');
				$fecha_final = Yii::$app->request->post('fecha_final');

				Yii::$app->session['humano-id_activo-'.Yii::$app->user->id] = $id_activo;
				Yii::$app->session['humano-fecha_inicial-'.Yii::$app->user->id] = $fecha_inicial;
				Yii::$app->session['humano-fecha_final-'.Yii::$app->user->id] = $fecha_final;
				Yii::$app->session['humano-variable_control-'.Yii::$app->user->id] = $variable_control;
			}else{
				$id_activo = Yii::$app->session['humano-id_activo-'.Yii::$app->user->id]?Yii::$app->session['humano-id_activo-'.Yii::$app->user->id]:'-1';
				$fecha_inicial = Yii::$app->session['humano-fecha_inicial-'.Yii::$app->user->id]?Yii::$app->session['humano-fecha_inicial-'.Yii::$app->user->id]:null;
				$fecha_final = Yii::$app->session['humano-fecha_final-'.Yii::$app->user->id]?Yii::$app->session['humano-fecha_final-'.Yii::$app->user->id]:null;
				$variable_control = Yii::$app->session['humano-variable_control-'.Yii::$app->user->id]?Yii::$app->session['humano-variable_control-'.Yii::$app->user->id]:'';
			}
			
			if(Yii::$app->session['humano-id_activo-'.Yii::$app->user->id]){
				if(Yii::$app->session['humano-id_activo-'.Yii::$app->user->id] == '%')
					$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_rrhh']." AND variable_control.id_variable_control = $variable_control AND tarea.fecha_propuesta BETWEEN '$fecha_inicial' AND '$fecha_final'";
				else
					$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_rrhh']." AND activo.id_activo = $id_activo AND variable_control.id_variable_control = $variable_control AND tarea.fecha_propuesta BETWEEN '$fecha_inicial' AND '$fecha_final'";
			}else{
				$cond = "tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_rrhh']." AND activo.id_activo = -1";
			}

			$ied = VariableControlActivo::find()
				->where("activate=:activate AND id_variable_control=:id_variable_control AND id_activo=:id_activo", 
					[":activate" => 1, "id_variable_control" => $variable_control, ':id_activo' => $id_activo]
				)
			->One();

            $searchModel = new PlanTareaSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			$dataProvider->query->andWhere($cond);
			return $this->render('reprogramacionrrhh', [
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',			
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
				'id_modulo' => $id_modulo,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
				'vehiculo_consultado' => $id_activo,
				'fecha_inicial' => $fecha_inicial,
				'fecha_final' => $fecha_final,
				'variable_consultada' => $variable_control,
				'array_variable_control' => $array_variable_control,
				'ied' => $ied?$ied:null,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Consultar cronograma de mantenimiento generado
     * @return Lista de tareas a ejecutar
     * @throws NotFoundHttpException if the model cannot be found
    */
	public function actionCronogramaprogramarrhh(){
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
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

           $datosplan = '';
            if(Yii::$app->request->post('lista_vehiculos')){
                $fecha_inicio = Yii::$app->request->post('fecha_inicio');
                $fecha_final = Yii::$app->request->post('fecha_final');
                $datosplan = (new consultas)->cronograma_preventivo(
                                Yii::$app->request->post('lista_vehiculos'),
                                $fecha_inicio,
                                $fecha_final,
								Yii::$app->params['id_area_gestion_rrhh']
                            );
            }

			return $this->render('cronogramarrhh', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'items' => $datosplan,
                'vehiculo_consultado' => Yii::$app->request->post('lista_vehiculos'),
                'fecha_inicio' => isset($fecha_inicio)?$fecha_inicio:null,
                'fecha_final' => isset($fecha_final)?$fecha_final:null,
                'permisos' => $permisos,
			]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
	}
}
