<?php

namespace app\controllers;

use Yii;
use app\models\Sintoma;
use app\models\SintomaSearch;
use app\models\SintomaArea;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Area;

/**
 * SintomaController implements the CRUD actions for Sintoma model.
 */
class SintomaController extends Controller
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
     * Lists all Sintoma models.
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

		$areasasociadas = SintomaArea::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_area_asociadas = [];
		foreach($areasasociadas AS $data){
			if($data->activate == 1){
				$array_area_asociadas[$data->id_sintoma][$data->id_area] = $data->id_area;
			}
		}

        $searchModel = new SintomaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Síntoma',
			'array_area' => $array_area,
			'array_area_asociadas'=> $array_area_asociadas,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Sintoma model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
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
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Síntoma',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Sintoma model.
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

            $model = new Sintoma();
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if($model->save()){
					// Esto valida en infomante si el código que desea crear existe
					// if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						// $parametros = [
							// 'id_empresa' => Yii::$app->params['id_empresa_infomante'],
							// 'tabla' => 'sintoma',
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
							// return $this->redirect(['view', 'id' => $model->id_sintoma]);
							// exit;
						// }
					// }else{
						foreach(Yii::$app->request->post('id_area') AS $data){
							$sintoma = new SintomaArea();
							$sintoma->id_sintoma = $model->id_sintoma;
							$sintoma->id_area = $data;						
							$sintoma->usuario_id = Yii::$app->user->id;
							$sintoma->fecha_creacion = date('Y-m-d H:i:s');
							$sintoma->activate = 1;						
							if(!$sintoma->save()){
								Yii::error("No se pudo guardar el sintoma: " . print_r($sintoma->getErrors(), true), "error", "application.controller.SintomaController");
								$transaction->rollback();
								$array_errores_archivo = [];
								foreach($sintoma->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
								return $this->render('error-cargue_archivo', [
									'id_modulo' => $id_modulo,
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Síntoma',
									'message' => json_encode($array_errores_archivo),
								]);
								exit;
							}
						}

						$transaction->commit();
						return $this->redirect(['view', 'id' => $model->id_sintoma]);
					// }
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el síntoma. Contacte con el administrador</label>';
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
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Síntoma',
                'model' => $model,
				'array_area' => $array_area,
				'array_area_asociadas'=> [],
				'respuesta_error' => isset($respuesta_error)?$respuesta_error:'',
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Sintoma model.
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
					SintomaArea::updateAll(['activate' => 0], 'id_sintoma = '.$model->id_sintoma);
					foreach(Yii::$app->request->post('id_area') AS $data){
						$sintoma = new SintomaArea();
						$sintoma->id_sintoma = $model->id_sintoma;
						$sintoma->id_area = $data;						
						$sintoma->usuario_id = Yii::$app->user->id;
						$sintoma->fecha_creacion = date('Y-m-d H:i:s');
						$sintoma->activate = 1;						
						if(!$sintoma->save()){
							Yii::error("No se pudo guardar el sintoma: " . print_r($sintoma->getErrors(), true), "error", "application.controller.SintomaController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($sintoma->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Síntoma',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_sintoma]);
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el síntoma. Contacte con el administrador</label>';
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
			foreach($model->sintomaAreas AS $data){
				if($data->activate == 1){
					$array_area_asociadas[] = $data->id_area;
				}
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Síntoma',
                'model' => $model,
				'array_area' => $array_area,
				'array_area_asociadas'=> $array_area_asociadas,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Sintoma model.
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

            $model = Sintoma::findOne(['id_sintoma' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del Sintoma: " . print_r($model->getErrors(), true), "error", "application.controller.SintomaController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the Sintoma model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Sintoma the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Sintoma::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Sintoma::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            // echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
		
        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Sintoma::findOne(['id_sintoma' => Yii::$app->request->post('edicion')]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
				$model = Sintoma::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
        }
    }
}
