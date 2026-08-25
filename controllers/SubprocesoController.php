<?php

namespace app\controllers;

use Yii;
use app\models\Subproceso;
use app\models\SubprocesoSearch;
use app\models\SubprocesoArea;
use app\models\SubprocesoClasificacion;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Area;

// https://github.com/morrislaptop/firestore-php
use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;

/**
 * SubprocesoController implements the CRUD actions for Subproceso model.
 */
class SubprocesoController extends Controller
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

    /**
     * Lists all Subproceso models.
     * @return mixed
     */
    public function actionIndex()
    {
        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }

       if($respuesta == 2){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Section not allowed',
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
                'message' => 'Error creating user form',
            ]);
        }

		$proceso = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
		$array_proceso = [];
		foreach ($proceso as $key => $value) {
			$array_proceso[$value->id_area] = strtoupper($value->nombre);
		}

		$procesosasociados = SubprocesoArea::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_proceso_asociados = [];
		foreach($procesosasociados AS $data){
			if($data->activate == 1){
				$array_proceso_asociados[$data->id_subproceso][$data->id_area] = $data->id_area;
			}
		}

		$clasificacionesasociadas = SubprocesoClasificacion::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_clasificaciones_asociadas = [];
		foreach($clasificacionesasociadas AS $data){
			if($data->activate == 1){
				$array_clasificaciones_asociadas[$data->id_subproceso][$data->clasificacion] = $data->clasificacion;
			}
		}

        $searchModel = new SubprocesoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Subproceso',
			'array_proceso' => $array_proceso,
			'array_proceso_asociados'=> $array_proceso_asociados,
			'array_clasificaciones_asociadas'=> $array_clasificaciones_asociadas,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Subproceso model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $resp_actualizacion_api_firebase=null)
    {
        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }

       if($respuesta == 2){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Section not allowed',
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
                'message' => 'Error creating user form',
            ]);
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Subproceso',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
			'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase,
        ]);
    }

    /**
     * Creates a new Subproceso model.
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
                    'message' => 'Section not allowed',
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
                    'message' => 'Error creating user form',
                ]);
            }

            $model = new Subproceso();
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if($model->save()){
					// Esto valida en infomante si el código que desea crear existe
					// if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						// $parametros = [
							// 'id_empresa' => Yii::$app->params['id_empresa_infomante'],
							// 'tabla' => 'Subproceso',
							// 'data' => Yii::$app->request->post(),
						// ];
						
						// $soapURL = Yii::$app->params['consumo_ws_infomante'];
						// $header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
						// $client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
						// $client->__setSoapHeaders($header);
						// $result = json_decode($client->getCrearbasicas($parametros));
						// // echo "<pre>result";print_r($result);die;
						// if($result->code == '99'){
							// $transaction->rollback();
							// $respuesta_error = $result->response;
						// }else{
							// $transaction->commit();
							// return $this->redirect(['view', 'id' => $model->id_subproceso]);
							// exit;
						// }
					// }else{
						foreach(Yii::$app->request->post('id_area') AS $data){
							$subprocesoarea = new SubprocesoArea();
							$subprocesoarea->id_subproceso = $model->id_subproceso;
							$subprocesoarea->id_area = $data;						
							$subprocesoarea->usuario_id = Yii::$app->user->id;
							$subprocesoarea->fecha_creacion = date('Y-m-d H:i:s');
							$subprocesoarea->activate = 1;
							if(!$subprocesoarea->save()){
								Yii::error("No se pudo guardar el area del subproceso: " . print_r($subprocesoarea->getErrors(), true), "error", "application.controller.SubprocesoController");
								$transaction->rollback();
								$array_errores_archivo = [];
								foreach($subprocesoarea->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
								return $this->render('error-cargue_archivo', [
									'id_modulo' => $id_modulo,
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Subproceso',
									'message' => json_encode($array_errores_archivo),
								]);
								exit;
							}
						}

						$array_clasificaciones = [];
						foreach(Yii::$app->request->post('clasificacion') AS $data){
							$array_clasificaciones[] = $data;
							$subprocesoclasificacion = new SubprocesoClasificacion();
							$subprocesoclasificacion->id_subproceso = $model->id_subproceso;
							$subprocesoclasificacion->clasificacion = $data;
							$subprocesoclasificacion->usuario_id = Yii::$app->user->id;
							$subprocesoclasificacion->fecha_creacion = date('Y-m-d H:i:s');
							$subprocesoclasificacion->activate = 1;
							if(!$subprocesoclasificacion->save()){
								Yii::error("No se pudo guardar la clasificacion del subproceso: " . print_r($subprocesoclasificacion->getErrors(), true), "error", "application.controller.SubprocesoController");
								$transaction->rollback();
								$array_errores_archivo = [];
								foreach($subprocesoclasificacion->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
								return $this->render('error-cargue_archivo', [
									'id_modulo' => $id_modulo,
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Subproceso',
									'message' => json_encode($array_errores_archivo),
								]);
								exit;
							}
						}

						$transaction->commit();

						// actualizar el subproceso en firestore
						$resp_actualizacion_api_firebase = $this->actualizarfirestore($model, $array_clasificaciones);
						return $this->redirect(['view', 'id' => $model->id_subproceso, 'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase]);
					// }
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el Subproceso. Contacte con el administrador</label>';
				}
            }

            $proceso = Area::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_proceso = [];
            foreach ($proceso as $key => $value) {
                $array_proceso[$value->id_area] = strtoupper($value->nombre);
            }

           return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Subproceso',
                'model' => $model,
				'array_proceso' => $array_proceso,
				'array_proceso_asociados'=> [],
				'array_clasificaciones_asociadas'=> [],
				'respuesta_error' => isset($respuesta_error)?$respuesta_error:'',
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Subproceso model.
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
                    'message' => 'Section not allowed',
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
                    'message' => 'Error creating user form',
                ]);
            }

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if ($model->save()) {
					SubprocesoArea::updateAll(['activate' => 0], 'id_subproceso = '.$model->id_subproceso);
					foreach(Yii::$app->request->post('id_area') AS $data){
						$subprocesoarea = new SubprocesoArea();
						$subprocesoarea->id_subproceso = $model->id_subproceso;
						$subprocesoarea->id_area = $data;						
						$subprocesoarea->usuario_id = Yii::$app->user->id;
						$subprocesoarea->fecha_creacion = date('Y-m-d H:i:s');
						$subprocesoarea->activate = 1;						
						if(!$subprocesoarea->save()){
							Yii::error("No se pudo guardar el area del subproceso: " . print_r($subprocesoarea->getErrors(), true), "error", "application.controller.SubprocesoController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($subprocesoarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Subproceso',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					SubprocesoClasificacion::updateAll(['activate' => 0], 'id_subproceso = '.$model->id_subproceso);
					$array_clasificaciones = [];
					foreach(Yii::$app->request->post('clasificacion') AS $data){
						$array_clasificaciones[] = $data;
						$subprocesoclasificacion = new SubprocesoClasificacion();
						$subprocesoclasificacion->id_subproceso = $model->id_subproceso;
						$subprocesoclasificacion->clasificacion = $data;
						$subprocesoclasificacion->usuario_id = Yii::$app->user->id;
						$subprocesoclasificacion->fecha_creacion = date('Y-m-d H:i:s');
						$subprocesoclasificacion->activate = 1;						
						if(!$subprocesoclasificacion->save()){
							Yii::error("No se pudo guardar la clasificacion del subproceso: " . print_r($subprocesoclasificacion->getErrors(), true), "error", "application.controller.SubprocesoController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($subprocesoclasificacion->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Subproceso',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();

					// actualizar el subproceso en firestore
					$resp_actualizacion_api_firebase = $this->actualizarfirestore($model, $array_clasificaciones);
					return $this->redirect(['view', 'id' => $model->id_subproceso, 'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase]);
				}
            }

            $proceso = Area::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_proceso = [];
            foreach ($proceso as $key => $value) {
                $array_proceso[$value->id_area] = strtoupper($value->nombre);
            }

			$array_proceso_asociados = [];
			foreach($model->subprocesoAreas AS $data){
				if($data->activate == 1){
					$array_proceso_asociados[] = $data->id_area;
				}
			}

			$array_clasificaciones_asociadas = [];
			foreach($model->subprocesoClasificacions AS $data){
				if($data->activate == 1){
					$array_clasificaciones_asociadas[] = $data->clasificacion;
				}
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Subproceso',
                'model' => $model,
                'permisos' => $permisos,
				'array_proceso' => $array_proceso,
				'array_proceso_asociados'=> $array_proceso_asociados,
				'array_clasificaciones_asociadas'=> $array_clasificaciones_asociadas,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	public function actualizarfirestore($model, $array_clasificaciones){
		try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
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
				if($value->existencia('id_administremos') == '0' && $value->existencia('id_administremos') === Yii::$app->user->identity->id_empresa)
					$id_empresa = '0';
			}

			$collection = $firestore->collection('subproceso');
			$key = $model->id_empresa.'-'.$model->id_subproceso;
			$registro = $collection->document($key);
			if($model->activate == 1){
				$existe = $registro->document_exists($key);// Verificar si documento existe
				if($existe){
					$editar = true;
				}else{
					$editar = false;
				}
			}else{
				$editar = true;
			}

			if(in_array(1,$array_clasificaciones)){
				$registro->set([
					'id' => (string)$model->id_subproceso,
					'codigo' => trim($model->codigo),
					'nombre' => strtoupper(trim($model->nombre)),
					'id_empresa' => $id_empresa,
					'activate' => $model->activate,
				], $editar);
			}else{
				$registro = $collection->document($key)->delete();
			}
			return json_encode(array('success' => 1, 'msg' => 'Se actualizó correctamente la información del subproceso en la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo actualizar la información del subproceso en la versión móvil'));exit;
		}
	}

    /**
     * Deletes an existing Subproceso model.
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
                    'message' => 'Section not allowed',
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
                    'message' => 'Error creating user form',
                ]);
            }

            $model = Subproceso::findOne(['id_subproceso' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del Subproceso: " . print_r($model->getErrors(), true), "error", "application.controller.SubprocesoController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the Subproceso model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Subproceso the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Subproceso::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Subproceso::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            // echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
		
        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Subproceso::findOne(['id_subproceso' => Yii::$app->request->post('edicion')]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
				$model = Subproceso::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
        }
    }
}
