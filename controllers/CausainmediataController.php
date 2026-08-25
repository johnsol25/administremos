<?php

namespace app\controllers;

use Yii;
use app\models\CausaInmediata;
use app\models\CausaInmediataArea;
use app\models\CausaInmediataSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Area;

/**
 * CausainmediataController implements the CRUD actions for CausaInmediata model.
 */
class CausainmediataController extends Controller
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
     * Lists all CausaInmediata models.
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

		$areasasociadas = CausaInmediataArea::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_area_asociadas = [];
		foreach($areasasociadas AS $data){
			if($data->activate == 1){
				$array_area_asociadas[$data->id_causa_inmediata][$data->id_area] = $data->id_area;
			}
		}

        $searchModel = new CausaInmediataSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado causa inmediata',
			'array_area' => $array_area,
			'array_area_asociadas'=> $array_area_asociadas,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single CausaInmediata model.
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
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle causa inmediata',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new CausaInmediata model.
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

            $model = new CausaInmediata();

            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if($model->save()){
					foreach(Yii::$app->request->post('id_area') AS $data){
						$causainmediataarea = new CausaInmediataArea();
						$causainmediataarea->id_causa_inmediata = $model->id_causa_inmediata;
						$causainmediataarea->id_area = $data;						
						$causainmediataarea->usuario_id = Yii::$app->user->id;
						$causainmediataarea->fecha_creacion = date('Y-m-d H:i:s');
						$causainmediataarea->activate = 1;
						if(!$causainmediataarea->save()){
							Yii::error("No se pudo guardar el causainmediataarea: " . print_r($causainmediataarea->getErrors(), true), "error", "application.controller.CausaInmediataController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($causainmediataarea->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Causa Inmediata',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_causa_inmediata]);
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear el causa inmediata. Contacte con el administrador</label>';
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
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear causa inmediata',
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
     * Updates an existing CausaInmediata model.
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
					CausaInmediataArea::updateAll(['activate' => 0], 'id_causa_inmediata = '.$model->id_causa_inmediata);
					foreach(Yii::$app->request->post('id_area') AS $data){
						$causainmediata = new CausaInmediataArea();
						$causainmediata->id_causa_inmediata = $model->id_causa_inmediata;
						$causainmediata->id_area = $data;						
						$causainmediata->usuario_id = Yii::$app->user->id;
						$causainmediata->fecha_creacion = date('Y-m-d H:i:s');
						$causainmediata->activate = 1;						
						if(!$causainmediata->save()){
							Yii::error("No se pudo guardar el CausaInmediataArea: " . print_r($causainmediata->getErrors(), true), "error", "application.controller.causainmediataController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($causainmediata->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Causa Inmediata',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_causa_inmediata]);
				}else{
					$transaction->rollback();
					$respuesta_error = '<label>No se pudo crear la causa inmediata. Contacte con el administrador</label>';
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
			foreach($model->causaInmediataAreas AS $data){
				if($data->activate == 1){
					$array_area_asociadas[] = $data->id_area;
				}
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar causa inmediata',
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
     * Deletes an existing CausaInmediata model.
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
     * Finds the CausaInmediata model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CausaInmediata the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CausaInmediata::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        try {
            // Creación
            if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
                $model = CausaInmediata::find()
                    ->where("codigo=:codigo", [":codigo" =>  Yii::$app->request->post('identificacion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }

            // Edicion
            if(Yii::$app->request->post('edicion')){
                $model = Empleado::find()
                    ->where("codigo=:codigo AND id_causa_inmediata<>:id_causa_inmediata", [":codigo" =>  Yii::$app->request->post('identificacion'), ':id_causa_inmediata' => Yii::$app->request->post('edicion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }
    }
}
