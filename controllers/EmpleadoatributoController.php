<?php

namespace app\controllers;

use Yii;
use app\models\EmpleadoAtributo;
use app\models\EmpleadoAtributoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\OpcionesEmpleadoAtributo;

/**
 * EmpleadoatributoController implements the CRUD actions for EmpleadoAtributo model.
 */
class EmpleadoatributoController extends Controller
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
     * Lists all EmpleadoAtributo models.
     * @return mixed
     */
    public function actionIndex()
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

            $searchModel = new EmpleadoAtributoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado atributos empleado',
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single EmpleadoAtributo model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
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

            return $this->render('view', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle atributo empleado',
                'model' => $this->findModel($id),
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Creates a new EmpleadoAtributo model.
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

            $model = new EmpleadoAtributo();

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    $opciones = explode(";", Yii::$app->request->post('opciones'));
                    foreach ($opciones as $key => $value) {
                        $model_opciones = new OpcionesEmpleadoAtributo();
                        $model_opciones->id_empleado_atributo = $model->id_empleado_atributo;
                        $model_opciones->nombre = $value;
                        $model_opciones->usuario_id = Yii::$app->user->id;
                        $model_opciones->fecha_creacion = date('Y-m-d H:i:s');
                        $model_opciones->activate = 1;
                        if(!$model_opciones->save()){
                            Yii::error("No se pudo guardar la OpcionesempleadoAtributo: " . print_r($model_opciones->getErrors(), true), "error", "application.controller.OpcionesParteAtributoController");
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la OpcionesempleadoAtributo'));
                            exit;
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_empleado_atributo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Crear empleado atributo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear empleado atributo',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear atributo empleado',
                'model' => $model,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing EmpleadoAtributo model.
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
                    $opciones = explode(";", strtoupper(trim(Yii::$app->request->post('opciones'),';')));

                    // Consultar opociones guardadas
                    $Opciones_guardadas = OpcionesEmpleadoAtributo::find()
                        ->where("id_empleado_atributo=:id_empleado_atributo", [":id_empleado_atributo" => $model->id_empleado_atributo])
                        ->All();
                    $lista_opciones = [];
                    foreach ($Opciones_guardadas as $key => $value) {
                        $lista_opciones[] = strtoupper($value['nombre']);
                    }

                    foreach ($lista_opciones as $key => $value) {
                        $tareas = OpcionesEmpleadoAtributo::updateAll(['activate' => 1], "nombre = upper('$value')");
                    }

                    $eliminar = array_diff($lista_opciones, $opciones);
                    $guardar = array_diff($opciones, $lista_opciones);
                    foreach ($eliminar as $key => $value) {
                        $tareas = OpcionesEmpleadoAtributo::updateAll(['activate' => 0], "nombre = upper('$value')");
                    }

                    foreach ($guardar as $key => $value) {
                        $model_opciones = new OpcionesEmpleadoAtributo();
                        $model_opciones->id_empleado_atributo = $model->id_empleado_atributo;
                        $model_opciones->nombre = strtoupper($value);
                        $model_opciones->usuario_id = Yii::$app->user->id;
                        $model_opciones->fecha_creacion = date('Y-m-d H:i:s');
                        $model_opciones->activate = 1;
                        if(!$model_opciones->save()){
                            Yii::error("No se pudo guardar OpcionesempleadoAtributo: " . print_r($model_opciones->getErrors(), true), "error", "application.controller.OpcionesParteAtributoController");
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la OpcionesempleadoAtributo'));
                            exit;
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_empleado_atributo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo  Editar atributo empleado. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' -  Editar atributo empleado',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $Opciones = OpcionesEmpleadoAtributo::find()
                ->where("id_empleado_atributo=:id_empleado_atributo AND activate=:activate", [":id_empleado_atributo" => $model->id_empleado_atributo, ':activate' => 1])
                ->All();
            $lista_opciones = [];
            foreach ($Opciones as $key => $value) {
                $lista_opciones[] = $value['nombre'];
            }

            $lista_opciones = implode(';', $lista_opciones );
            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar atributo empleado',
                'model' => $model,
                'opciones' => $lista_opciones,
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing EmpleadoAtributo model.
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
     * Finds the EmpleadoAtributo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return EmpleadoAtributo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = EmpleadoAtributo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion')){
            $model = EmpleadoAtributo::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
    }   
}
