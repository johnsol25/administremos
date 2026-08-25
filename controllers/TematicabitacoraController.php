<?php

namespace app\controllers;
use Yii;
use app\models\TematicaBitacora;
use app\models\TematicaBitacoraSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\TematicaBitacoraSubproceso;
use app\models\Subproceso;

/**
 * TematicaBitacoraController implements the CRUD actions for TematicaBitacora model.
 */
class TematicabitacoraController extends Controller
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
     * Lists all TematicaBitacora models.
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
                'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
            ]);
        }

        $searchModel = new TematicaBitacoraSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Temáticas bitácora',
            'permisos' => $permisos,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TematicaBitacora model.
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
                'message' => Yii::$app->params['errores_sistema']['error_seccion'],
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
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Temática bitácora',
        ]);
    }

    /**
     * Creates a new TematicaBitacora model.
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

			$model = new TematicaBitacora();
			if ($model->load(Yii::$app->request->post())) {
				// echo "\n<pre>";print_r(Yii::$app->request->post());// die;

				$transaction = Yii::$app->db->beginTransaction();
				if ($model->save()) {
					if(Yii::$app->request->post('id_subproceso')){
						foreach(Yii::$app->request->post('id_subproceso') AS $key => $value){
							$TematicaBitacoraSubproceso =  new TematicaBitacoraSubproceso();
							$TematicaBitacoraSubproceso->id_tematica_bitacora = $model->id_tematica_bitacora;
							$TematicaBitacoraSubproceso->id_subproceso = $value;
							$TematicaBitacoraSubproceso->fecha_creacion = date('Y-m-d H:i:s');
							$TematicaBitacoraSubproceso->usuario_id = Yii::$app->user->id;
							$TematicaBitacoraSubproceso->activate = 1;
							if(!$TematicaBitacoraSubproceso->save()){
								Yii::error("No se pudo crear la horario al empleado: " . print_r($TematicaBitacoraSubproceso->getErrors(), true), "error", "application.controller.TematicaBitacoraController");
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el horario al empleado '.$idempleado.'</label>'));
								$transaction->rollback();
							}
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_tematica_bitacora]);							
				}else{
					$transaction->commit();
					die('Error al editar el subproceso');
				}
			}

            $tematicaBitacora = TematicaBitacora::find()
				->select('id_tematica_bitacora, UPPER(nombre) AS nombre')
                ->where("activate=:activate", [':activate' => 1])
            ->All();
            $array_tematicas_bitacora = [];
            foreach ($tematicaBitacora as $key => $value) {
                $array_tematicas_bitacora[$value->id_tematica_bitacora] = $value->nombre;
            }

			$subproceso = Subproceso::find()
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
			->All();
			$array_subproceso = [];
			foreach ($subproceso as $key => $value) {
				$array_subproceso[$value->id_subproceso] = strtoupper($value->nombre);
			}

 			return $this->render('create', [
				'model' => $model,
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Temática bitácora',
				'array_tematicas_bitacora' => $array_tematicas_bitacora,
				'array_subproceso' => $array_subproceso,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing TematicaBitacora model.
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
				// echo "\n<pre>";print_r(Yii::$app->request->post());// die;

				$transaction = Yii::$app->db->beginTransaction();
				if ($model->save()) {
					TematicaBitacoraSubproceso::updateAll(['activate' => 0], 'id_tematica_bitacora = '.$model->id_tematica_bitacora);
					if(Yii::$app->request->post('id_subproceso')){
						foreach(Yii::$app->request->post('id_subproceso') AS $key => $value){
							$TematicaBitacoraSubproceso =  new TematicaBitacoraSubproceso();
							$TematicaBitacoraSubproceso->id_tematica_bitacora = $model->id_tematica_bitacora;
							$TematicaBitacoraSubproceso->id_subproceso = $value;
							$TematicaBitacoraSubproceso->fecha_creacion = date('Y-m-d H:i:s');
							$TematicaBitacoraSubproceso->usuario_id = Yii::$app->user->id;
							$TematicaBitacoraSubproceso->activate = 1;
							if(!$TematicaBitacoraSubproceso->save()){
								Yii::error("No se pudo crear la horario al empleado: " . print_r($TematicaBitacoraSubproceso->getErrors(), true), "error", "application.controller.TematicaBitacoraController");
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el horario al empleado '.$idempleado.'</label>'));
								$transaction->rollback();
							}
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_tematica_bitacora]);							
				}else{
					$transaction->commit();
					die('Error al editar el subproceso');
				}
			}

			// Se descarta tematica actual porque no se puede asociar como padre(nivel superior) el mismo
            $tematicaBitacora = TematicaBitacora::find()
				->select('id_tematica_bitacora, UPPER(nombre) AS nombre')
                ->where("activate=:activate AND id_tematica_bitacora<>:id_tematica_bitacora", ['id_tematica_bitacora' => $id, ':activate' => 1])
            ->All();
            $array_tematicas_bitacora = [];
            foreach ($tematicaBitacora as $key => $value) {
                $array_tematicas_bitacora[$value->id_tematica_bitacora] = $value->nombre;
            }

			$subproceso = Subproceso::find()
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
			->All();
			$array_subproceso = [];
			foreach ($subproceso as $key => $value) {
				$array_subproceso[$value->id_subproceso] = strtoupper($value->nombre);
			}

			return $this->render('update', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Temática bitácora',
				'model' => $model,
				'array_tematicas_bitacora' => $array_tematicas_bitacora,
				'array_subproceso' => $array_subproceso,
				'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing TematicaBitacora model.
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
     * Finds the TematicaBitacora model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TematicaBitacora the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TematicaBitacora::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

	public function actionRevisarexistentes(){
			// Se valida si es creación
			if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
				$model = TematicaBitacora::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
				if($model){
					return 1;
				}
				return 0;
			}

			// Si el codigo del registro editado cambia se debe validar su existencia
			if(Yii::$app->request->post('edicion')){
				$model = TematicaBitacora::findOne(['id_tematica_bitacora' => Yii::$app->request->post('edicion')]);
				// si se cambio el codigo se debe validar su existencia
				if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
					$model = TematicaBitacora::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
					if($model){
						return 1;
					}
					return 0;
				}
				return 0;
			}
	}
}
