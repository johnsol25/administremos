<?php

namespace app\controllers;

use Yii;
use app\models\ModoDeteccion;
use app\models\ModoDeteccionSearch;
use app\models\ModoDeteccionArea;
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
 * MododeteccionController implements the CRUD actions for ModoDeteccion model.
 */
class MododeteccionController extends Controller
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
     * Lists all ModoDeteccion models.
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

		$area = Area::find()
			->andWhere(['=', 'activate', 1])
		->All();
		$array_area = [];
		foreach ($area as $key => $data) {
			$array_area[$data->id_area] = $data->nombre;
		}

		$areasasociadas = ModoDeteccionArea::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_area_asociadas = [];
		foreach($areasasociadas AS $data){
			if($data->activate == 1){
				$array_area_asociadas[$data->id_modo_deteccion][$data->id_area] = $data->id_area;
			}
		}

        $searchModel = new ModoDeteccionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Modo detección',
			'array_area' => $array_area,
			'array_area_asociadas'=> $array_area_asociadas,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single ModoDeteccion model.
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
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Modo detección',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
			'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase,
        ]);
    }

    /**
     * Creates a new ModoDeteccion model.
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

            $model = new ModoDeteccion();
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if($model->save()){
					foreach(Yii::$app->request->post('id_area') AS $data){
						$modoteccionarea = new ModoDeteccionArea();
						$modoteccionarea->id_modo_deteccion = $model->id_modo_deteccion;
						$modoteccionarea->id_area = $data;						
						$modoteccionarea->usuario_id = Yii::$app->user->id;
						$modoteccionarea->fecha_creacion = date('Y-m-d H:i:s');
						$modoteccionarea->activate = 1;
						if(!$modoteccionarea->save()){
							Yii::error("No se pudo guardar el modo detección: " . print_r($modoteccionarea->getErrors(), true), "error", "application.controller.ModoDeteccionController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($modoteccionarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Modo Detección',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();

					// actualizar el modo de deteccion en firestore
					$resp_actualizacion_api_firebase = $this->actualizarfirestore($model);
					return $this->redirect(['view', 'id' => $model->id_modo_deteccion, 'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase]);
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el modo detección. Contacte con el administrador</label>';
				}
            }

            $area = Area::find()
                ->andWhere(['=', 'activate', 1])
            ->All();
            $array_area = [];
            foreach ($area as $key => $data) {
				$array_area[$data->id_area] = $data->nombre;
			}

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Modo detección',
                'model' => $model,
				'array_area' => $array_area,
				'array_area_asociadas'=> [],
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing ModoDeteccion model.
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
				if($model->save()){
					ModoDeteccionArea::updateAll(['activate' => 0], 'id_modo_deteccion = '.$model->id_modo_deteccion);
					foreach(Yii::$app->request->post('id_area') AS $data){
						$modoteccionarea = new ModoDeteccionArea();
						$modoteccionarea->id_modo_deteccion = $model->id_modo_deteccion;
						$modoteccionarea->id_area = $data;						
						$modoteccionarea->usuario_id = Yii::$app->user->id;
						$modoteccionarea->fecha_creacion = date('Y-m-d H:i:s');
						$modoteccionarea->activate = 1;
						if(!$modoteccionarea->save()){
							Yii::error("No se pudo guardar el modo detección: " . print_r($modoteccionarea->getErrors(), true), "error", "application.controller.ModoDeteccionController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($modoteccionarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Modo Detección',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();

					// actualizar el modo de deteccion en firestore
					$resp_actualizacion_api_firebase = $this->actualizarfirestore($model);
					return $this->redirect(['view', 'id' => $model->id_modo_deteccion, 'resp_actualizacion_api_firebase' => $resp_actualizacion_api_firebase]);
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el modo detección. Contacte con el administrador</label>';
				}
            }

            $area = Area::find()
                ->andWhere(['=', 'activate', 1])
            ->All();
            $array_area = [];
            foreach ($area as $key => $data) {
				$array_area[$data->id_area] = $data->nombre;
			}

			$array_area_asociadas = [];
			foreach($model->modoDeteccionAreas AS $data){
				if($data->activate == 1){
					$array_area_asociadas[] = $data->id_area;
				}
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Modo detección',
                'model' => $model,
				'array_area' => $array_area,
				'array_area_asociadas'=> $array_area_asociadas,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	public function actualizarfirestore($model){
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

			$collection = $firestore->collection('mododeteccion');
			$key = $model->id_empresa.'-'.$model->id_modo_deteccion;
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

			if($model->uso == 1){
				$registro->set([
					'id' => (string)$model->id_modo_deteccion,
					'codigo' => trim($model->codigo),
					'nombre' => strtoupper(trim($model->nombre)),
					'id_empresa' => $id_empresa,
					'activate' => $model->activate,
				], $editar);
			}else{
				$registro = $collection->document($key)->delete();
			}
			return json_encode(array('success' => 1, 'msg' => 'Se actualizó correctamente la información del modo de detección en la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo actualizar la información del modo de detección en la versión móvil'));exit;
		}
	}

    /**
     * Deletes an existing ModoDeteccion model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ModoDeteccion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ModoDeteccion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ModoDeteccion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = ModoDeteccion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = ModoDeteccion::findOne(['id_modo_deteccion' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = ModoDeteccion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
