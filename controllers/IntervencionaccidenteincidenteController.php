<?php

namespace app\controllers;

use Yii;
use app\models\IntervencionAccidenteIncidente;
use app\models\IntervencionAccidenteIncidenteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;

/**
 * IntervencionaccidenteincidenteController implements the CRUD actions for IntervencionAccidenteIncidente model.
 */
class IntervencionaccidenteincidenteController extends Controller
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
     * Lists all IntervencionAccidenteIncidente models.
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

        $searchModel = new IntervencionAccidenteIncidenteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Intervenciones  Accidentes Incidentes',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single IntervencionAccidenteIncidente model.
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
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Intervención Accidente Incidente',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new IntervencionAccidenteIncidente model.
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

			$model = new IntervencionAccidenteIncidente();

			if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $model->id_intervencion_accidente_incidente]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo crear el Intervencion Accidente Incidente " . print_r($model->getErrors(), true), "error", "application.controller.IntervencionaccidenteincidenteController");
                    $respuesta_error = 'No se pudo crear el Intervención Accidente Incidente. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Intervención Accidente Incidente',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Intervención Accidente Incidente',
                'model' => $model,
                'respuesta_error' => isset($respuesta_error)?$respuesta_error:'',
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing IntervencionAccidenteIncidente model.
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
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_intervencion_accidente_incidente]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar el Intervención Accidente Incidente. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Intervención Accidente Incidente',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Intervención Accidente Incidente',
                'model' => $model,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing IntervencionAccidenteIncidente model.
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
     * Finds the IntervencionAccidenteIncidente model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return IntervencionAccidenteIncidente the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = IntervencionAccidenteIncidente::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = IntervencionAccidenteIncidente::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = IntervencionAccidenteIncidente::findOne(['id_intervencion_accidente_incidente' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = IntervencionAccidenteIncidente::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
