<?php

namespace app\controllers;

use Yii;
use app\models\EmpleadoEstado;
use app\models\EmpleadoEstadoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;

use app\models\Estado;
use app\models\Empleado;
use app\models\EstadoSearch;
use app\models\EmpleadoSearch;

use app\models\PlanManto;
use app\models\PlanMantoSearch;
use app\models\Politica;
use app\models\ActivoSearch;
use app\models\TareaSearch;
use app\models\TareaTeoricaPlanSearch;

use app\models\Activo;
use app\models\Tarea;

/**
 * EmpleadoestadoController implements the CRUD actions for EmpleadoEstado model.
 */
class EmpleadoestadoController extends Controller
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
		Yii::$app->params['modulo_seleccionado'] = $id_elemento;
		Yii::$app->params['menu_seleccionado'] = $id_modulo;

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

    public function actionIndex(){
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

            $model = new EmpleadoEstado();
 
            // Obtener numero de asociaciones de los empleados
            $asociaciones_activo = EmpleadoEstado::find()
                ->select(['id_empleado', 'COUNT(id_estado) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_empleado')
				->createCommand()
            ->queryAll();
            $array_asociaciones_activo = [];
            foreach ($asociaciones_activo as $key => $value) {
                $array_asociaciones_activo[$value['id_empleado']] = ['usos' => $value['usos']];
            }

            // Obtener numero de asociaciones de los estados
            $asociaciones_tarea = EmpleadoEstado::find()
                ->select(['id_estado', 'COUNT(id_empleado) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_estado')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_tarea = [];
            foreach ($asociaciones_tarea as $key => $value) {
                $array_asociaciones_tarea[$value['id_estado']] = ['usos' => $value['usos']];
            }


			$array_politica = [];

// empleado x ACTIVO
// tarea x estado

            $searchModelActivo = new EmpleadoSearch();
            $searchModelActivo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);			

            $searchModelTarea = new EstadoSearch();
            $searchModelTarea->activate = 1; // Se filtra solo las que esta activos
            $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
            // $dataProviderTarea->query->andWhere('id_clasificacion <> 1');
            // $dataProviderTarea->pagination->pageSize = 3; 
            return $this->render('asignacion', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                'searchModelTarea' => $searchModelTarea,
                'dataProviderTarea' => $dataProviderTarea,
                'array_asociaciones_activo' => $array_asociaciones_activo,
                'array_asociaciones_tarea' => $array_asociaciones_tarea,
                'permisos' => $permisos,
				'array_politica_manto' => $array_politica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    public function actionCreacion_empleadoestado(){
        try {
            date_default_timezone_set('America/Bogota');       

            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();

                // echo "<pre> POST";print_r($transaction);
                $msg = '';
                switch (Yii::$app->request->post('fuente')) {
                    case 'creacion':
                        // Se recorre aempleados elegidas por el usuario.
                        foreach (json_decode(Yii::$app->request->post('empleados')) as $key_empleado => $id_empleado) {
                            // Se recorre estados elegidas por el usuario.
                            foreach (json_decode(Yii::$app->request->post('estados')) as $key_estado => $id_estado) {
                            //  echo "<pre> EMPLEADOS";print_r($id_empleado);
                                // echo "<pre> ESTADOS";print_r($id_estado);

                                if(!$this->insertarEmpleadoEstado($id_empleado, $id_estado, $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la relacion en empleadoestado. </label>'));exit;
                                }

                            }
                        }
                        $msg = '<label>Se creó la asociación correctamente</label>';
                        break;
                    case 'edicion':
                        // Si se edita un estado
						$count = count(json_decode(Yii::$app->request->post('estados')) ?? []);
                        if($count == 1){
                            $id_estado = json_decode(Yii::$app->request->post('estados'))[0];;
                            //echo "<pre> ID ESTADO";print_r($id_estado);die;

                            EmpleadoEstado::deleteAll("id_estado = ".$id_estado);

                            foreach(json_decode(Yii::$app->request->post('empleados')) AS $data){
                                $asociacion = new EmpleadoEstado();
                                $asociacion->id_estado = $id_estado;
                                $asociacion->id_empleado = $data;
                                $asociacion->usuario_id = Yii::$app->user->id;
                                $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                                $asociacion->activate = 1;
                                if(!$asociacion->save()){
                                    Yii::error("No se pudo crear asociacion estado a empleados: " . print_r($asociacion->getErrors(), true), "error", "application.controller.EmpleadoestadoController");
                                    $transaction->rollback();
                                }
                            }
                        }

						$count = count(json_decode(Yii::$app->request->post('empleados')) ?? []);
                        if($count == 1){
                            $id_empleado = json_decode(Yii::$app->request->post('empleados'))[0];

                            EmpleadoEstado::deleteAll("id_empleado = ".$id_empleado);

                            foreach(json_decode(Yii::$app->request->post('estados')) AS $data){
                                $asociacion = new EmpleadoEstado();
                                $asociacion->id_estado = $data;
                                $asociacion->id_empleado = $id_empleado;
                                $asociacion->usuario_id = Yii::$app->user->id;
                                $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                                $asociacion->activate = 1;
                                if(!$asociacion->save()){
                                    Yii::error("No se pudo crear asociacion estado a empleados: " . print_r($asociacion->getErrors(), true), "error", "application.controller.EmpleadoestadoController");
                                    $transaction->rollback();
                                }
                            }
                        }

                        $msg = '<label>Se actualizó la asociación correctamente</label>';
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
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para la creación de relación</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function insertarEmpleadoEstado($id_empleado, $id_estado, $transaction){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r($id_empleado);
            // echo "<pre>";print_r($id_estado);
            // echo "<pre>";print_r($transaction);die;
            
            $model = new EmpleadoEstado();
            $model->id_empleado = $id_empleado;
            $model->id_estado = $id_estado;
            $model->fecha_creacion = date('Y-m-d H:i:s');         
            $model->usuario_id = Yii::$app->user->id;            
            $model->activate = 1;

            if(!$model->save()){
                print_r($model->getErrors());
                Yii::error('No se pudo crear la relación'. $id_estado . print_r($model->getErrors(), true), "error", "application.controller.EmpleadoestadoController");
                $transaction->rollback();
            }
            return true;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    public function actionView(){
       try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

           if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' =>  Yii::$app->params['errores_sistema']['error_seccion'],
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

            $datos = null;
                // echo "<pre>";print_r(Yii::$app->request->get());die;

            if(Yii::$app->request->get('id_empleado')){
                $datos = $this->actionConsulta_estados_empleado(Yii::$app->request->get('id_empleado'));
                $titulo = 'Estados con empleado '.Yii::$app->request->get('nombre');
                $seccion= 'ESTADOS';
            }else{
                $datos = $this->actionConsulta_empleados_estado(Yii::$app->request->get('id_estado'));
                $titulo = 'Empleados con estado '.Yii::$app->request->get('nombre');
                $seccion= 'EMPLEADOS';
            }

            return $this->renderAjax('view', [
                'id_modulo' => $id_modulo,
                'modulo' => $titulo,
                'datos' => $datos,
                'seccion' => $seccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConsulta_estados_empleado($id_empleado = null){
        try { 
			// echo 'id_empleado '.$id_empleado;
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post() || $id_empleado){
                if(Yii::$app->request->post('id'))
                    $id_empleado = Yii::$app->request->post('id');

                $estados = EmpleadoEstado::find()
                    ->where("id_empleado=:id_empleado", [':id_empleado' => $id_empleado])
                    ->andWhere("activate=:activate", [':activate' => 1])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($estados as $key => $value){
                    $array[$value->id_estado] = [
                        'id_estado' => $value->id_estado,
                        'estado' =>  $value->estado->nombre
                    ];

                    $array_nombre[$value->id_estado] = $value->estado->nombre;
                }

                // echo "<pre>";print_r($array);
                // echo "<pre>";print_r($array_nombre);die;

                if(Yii::$app->request->post('id'))
                    return json_encode($array);
                else
                    return ($array_nombre);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        } 
    }

    public function actionConsulta_empleados_estado($id_estado = null){
        try { 
            if(Yii::$app->request->post() || $id_estado){
               
                if(Yii::$app->request->post('id'))
                    $id_estado = Yii::$app->request->post('id');

                $empleados = EmpleadoEstado::find()
                    ->where("id_estado=:id_estado", [':id_estado' => $id_estado])
                    ->andWhere("activate=:activate", [':activate' => 1])
                ->All();

                $array = [];$array_nombre = [];                
                foreach ($empleados as $key => $value){
                    
                    $array[$value->id_empleado] = [
                        'id_empleado' => $value->id_empleado,
                        'empleado' =>  $value->empleado->nombre.' '.$value->empleado->apellido
                    ];

                    $array_nombre[$value->id_empleado] = $value->empleado->nombre.' '.$value->empleado->apellido;
                }
                 // echo "<pre>";print_r($array);
                 // echo "<pre>";print_r($array_nombre);die;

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
                    'message' =>  Yii::$app->params['errores_sistema']['error_seccion'],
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

// echo "<pre>";print_r(Yii::$app->request->post());die;

            if(Yii::$app->request->post('id_empleado')){
                Yii::$app->session->open(); 
                Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = Yii::$app->request->post('id_empleado');
                $id_empleado = Yii::$app->request->post('id_empleado');

                Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = null;
                $id_estado = Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id];

                Yii::$app->session['nombre-empleadoestado-edicionasignacion'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id]){
                Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = null;
                $id_empleado = Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id];
                $nombre = Yii::$app->session['nombre-empleadoestado-edicionasignacion'.Yii::$app->user->id];
            }

            if(Yii::$app->request->post('id_estado')){
                Yii::$app->session->open();
                Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = null;
                $id_empleado = Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id];

                Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = Yii::$app->request->post('id_estado');
                $id_estado = Yii::$app->request->post('id_estado');

                Yii::$app->session['nombre-empleadoestado-edicionasignacion'.Yii::$app->user->id] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }
            
            if(Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id]){
                $id_estado = Yii::$app->session['id_estado-empleadoestado-edicionasignacion'.Yii::$app->user->id];
                Yii::$app->session['id_empleado-empleadoestado-edicionasignacion'.Yii::$app->user->id] = null;
                $nombre = Yii::$app->session['nombre-empleadoestado-edicionasignacion'.Yii::$app->user->id];
            }           

            if(isset($id_estado)){
                $searchModelEmpleado = new EmpleadoSearch();
                $dataProviderEmpleado = $searchModelEmpleado->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Empleados';
            }

            if(isset($id_empleado)){
                $searchModelEstado = new EstadoSearch();
                $searchModelEstado->activate = 1; // Se filtra solo los que esta activos
                $dataProviderEstado = $searchModelEstado->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Estados';
            }

            $model = new Estado();
            return $this->render('edicionAsignaciones', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelActivo' => isset($searchModelEmpleado)?$searchModelEmpleado:null,
                'dataProviderActivo' => isset($dataProviderEmpleado)?$dataProviderEmpleado:null,           
                'id_tarea' => isset($id_estado)?$id_estado:null,
                'searchModelTarea' => isset($searchModelEstado)?$searchModelEstado:'',
                'dataProviderTarea' => isset($dataProviderEstado)?$dataProviderEstado:'',
                'id_activo' => isset($id_empleado)?$id_empleado:null,
                'nombre' => $nombre,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the EmpleadoEstado model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id_empleado
     * @param integer $id_estado
     * @return EmpleadoEstado the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_empleado, $id_estado)
    {
        if (($model = EmpleadoEstado::findOne(['id_empleado' => $id_empleado, 'id_estado' => $id_estado])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
