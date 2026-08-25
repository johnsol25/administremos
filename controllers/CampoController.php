<?php

namespace app\controllers;

use Yii;
use app\models\Campo;
use app\models\CampoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Opcion;
use app\models\CampoOpcion;

/**
 * CampoController implements the CRUD actions for Campo model.
 */
class CampoController extends Controller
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
     * Lists all Campo models.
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

		$params = Yii::$app->request->queryParams;
		$params['is_tipo_instrumento'] = '0';

        $searchModel = new CampoSearch();
        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Grupos Tareas Inspección',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Campo model.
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
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Grupo Tareas Inspección',
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Campo model.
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

			$model = new Campo();
			if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
				$model->tipo_campo = 'checkbox';
				$model->tipo_instrumento = 0;
				$model->id_tematica = 0;
                if($model->save()){
					CampoOpcion::deleteAll('id_campo=:id_campo', [':id_campo' => $model->id_campo]);
					foreach(Yii::$app->request->post('opcion') AS $id_opcion){
						$model_campo_opcion = new CampoOpcion();
						$model_campo_opcion->id_campo = $model->id_campo;
						$model_campo_opcion->id_opcion = $id_opcion;
						$model_campo_opcion->campo_padre_id = 0;
						$model_campo_opcion->opcion_padre_id = 0;
						$model_campo_opcion->opcion_correcta = 0;
						if(!$model_campo_opcion->save()){
							$transaction->rollback();
							Yii::error("No se pudo crear el campo " . print_r($model_campo_opcion->getErrors(), true), "error", "application.controller.CampoController");
							$respuesta_error = 'No se pudo editar el campo. Contacte con el administrador';
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Grupo Tareas Inspección',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_campo]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo crear el campo " . print_r($model->getErrors(), true), "error", "application.controller.CampoController");
                    $respuesta_error = 'No se pudo crear el campo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Grupo Tareas Inspección',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

			// Se obtiene lista opciones
            $opcion = Opcion::find()
				->distinct()
				->select('id_opcion, codigo, nombre')
                ->where("uso=:uso AND id_empresa=:id_empresa AND activate=:activate", [':uso' => 2, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1])
				->orderBy('nombre')
            ->All();
			$array_opcion = [];
			foreach($opcion AS $key => $data){
				$array_opcion[$data->id_opcion] = $data->codigo.' - '.$data->nombre;
			}

			return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Grupo Tareas Inspección',
                'model' => $model,
                'respuesta_error' => isset($respuesta_error)?$respuesta_error:'',
                'permisos' => $permisos,
				'array_opcion' => $array_opcion,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Campo model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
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

			$model = $this->findModel($id);
			if ($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());die;

                $transaction = Yii::$app->db->beginTransaction();
				$model->tipo_instrumento = 0;
				$model->id_tematica = 0;
                if($model->save()){
					if($model->tipo_campo != 'title'){
						CampoOpcion::deleteAll('id_campo=:id_campo', [':id_campo' => $model->id_campo]);
						foreach(Yii::$app->request->post('opcion') AS $id_opcion){
							$model_campo_opcion = new CampoOpcion();
							$model_campo_opcion->id_campo = $model->id_campo;
							$model_campo_opcion->id_opcion = $id_opcion;
							$model_campo_opcion->campo_padre_id = 0;
							$model_campo_opcion->opcion_padre_id = 0;
							$model_campo_opcion->opcion_correcta = 0;
							if(!$model_campo_opcion->save()){
								$transaction->rollback();
								Yii::error("No se pudo crear el campo " . print_r($model_campo_opcion->getErrors(), true), "error", "application.controller.CampoController");
								$respuesta_error = 'No se pudo editar el campo. Contacte con el administrador';
								return $this->render('error-transaction', [
									'id_modulo' => $id_modulo,
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Grupo Tareas Inspección',
									'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
									'message' => $respuesta_error,
								]);
							}
						}
					}

					$transaction->commit();
					$objetos = new FuncionesController();
					$objetos->campos_revisiones_preoperacionales_firestore($model);
					return $this->redirect(['view', 'id' => $model->id_campo]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo crear el campo " . print_r($model->getErrors(), true), "error", "application.controller.CampoController");
                    $respuesta_error = 'No se pudo editar el campo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Grupo Tareas Inspección',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

			// Se obtiene lista opciones
            $opcion = Opcion::find()
				->distinct()
				->select('id_opcion, codigo, nombre')
                ->where("uso=:uso AND id_empresa=:id_empresa AND activate=:activate", [':uso' => 2, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1])
				->orderBy('nombre')
            ->All();
			$array_opcion = [];
			foreach($opcion AS $key => $data){
				$array_opcion[$data->id_opcion] = $data->codigo.' - '.$data->nombre;
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Grupo Tareas Inspección',
                'model' => $model,
                'permisos' => $permisos,
				'array_opcion' => $array_opcion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Campo model.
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
     * Finds the Campo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Campo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Campo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Campo::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Campo::findOne(['id_campo' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Campo::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
