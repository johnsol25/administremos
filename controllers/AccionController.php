<?php

namespace app\controllers;

use Yii;
use app\models\Accion;
use app\models\AccionArea;
use app\models\AccionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Area;

/**
 * AccionController implements the CRUD actions for Accion model.
 */
class AccionController extends Controller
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
     * Lists all Accion models.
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

		$area = Area::find()
			->andWhere(['=', 'activate', 1])
		->All();
		$array_area = [];
		foreach ($area as $key => $data) {
			$array_area[$data->id_area] = $data->nombre;
		}

        $searchModel = new AccionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Acciones',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
			'array_area' => $array_area,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Accion model.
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

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Acción',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Accion model.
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

            $model = new Accion();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					foreach(Yii::$app->request->post('id_area') AS $data){
						$accionarea = new AccionArea();
						$accionarea->id_accion = $model->id_accion;
						$accionarea->id_area = $data;						
						$accionarea->usuario_id = Yii::$app->user->id;
						$accionarea->fecha_creacion = date('Y-m-d H:i:s');
						$accionarea->activate = 1;
						if(!$accionarea->save()){
							Yii::error("No se pudo guardar el accionarea: " . print_r($accionarea->getErrors(), true), "error", "application.controller.AccionController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($accionarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Acción',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_accion]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Crear Acción. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Acción',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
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
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Acción',
                'model' => $model,
				'array_area' => $array_area,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Accion model.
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

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					AccionArea::updateAll(['activate' => 0], 'id_accion = '.$model->id_accion);
					foreach(Yii::$app->request->post('id_area') AS $data){
						$accionarea = new AccionArea();
						$accionarea->id_accion = $model->id_accion;
						$accionarea->id_area = $data;						
						$accionarea->usuario_id = Yii::$app->user->id;
						$accionarea->fecha_creacion = date('Y-m-d H:i:s');
						$accionarea->activate = 1;
						if(!$accionarea->save()){
							Yii::error("No se pudo guardar el accionarea: " . print_r($accionarea->getErrors(), true), "error", "application.controller.AccionController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($accionarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Acción',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_accion]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Editar Acción. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Acción',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

			$area = Area::find()
				->andWhere(['=', 'activate', 1])
			->All();
			$array_area = [];
			foreach ($area as $key => $data) {
				$array_area[$data->id_area] = $data->nombre;
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Acción',
                'model' => $model,
				'array_area' => $array_area,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Accion model.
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
     * Finds the Accion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Accion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Accion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Accion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Accion::findOne(['id_accion' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Accion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
