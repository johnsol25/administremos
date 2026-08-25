<?php

namespace app\controllers;

use Yii;
use app\models\Contrato;
use app\models\ContratoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Contratante;
use app\models\Ciudad;
use app\models\ContratoRuta;

/**
 * ContratoController implements the CRUD actions for Contrato model.
 */
class ContratoController extends Controller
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
     * Lists all Contrato models.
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

        $searchModel = new ContratoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Contratos',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Contrato model.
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
        $Contratantes = Contratante::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->orderBy('descripcion')
        ->all();
        $array_contratantes = [];
        foreach ($Contratantes as $key => $value) {
            $array_contratantes[$value->id_contratante] = $value->id_tributaria.' '.$value->descripcion;
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Contrato',
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'model' => $this->findModel($id),
            'permisos' => $permisos,
            'array_contratantes' => $array_contratantes,
        ]);
    }

    /**
     * Creates a new Contrato model.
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

            $model = new Contrato();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    // echo "<pre>";print_r(Yii::$app->request->post('cant_rutas'));die;
                    //INCERSION DE RUTAS 
                    for ($i=1; $i <= Yii::$app->request->post('cant_rutas'); $i++) {
                        if(Yii::$app->request->post('select_origen_'.$i)){
                            $asociacion_rutas = new ContratoRuta();
                            $asociacion_rutas->id_contrato = $model->id_contrato;
                            $asociacion_rutas->id_ciudad_origen = Yii::$app->request->post('select_origen_'.$i);
                            $asociacion_rutas->id_ciudad_destino = Yii::$app->request->post('select_destino_'.$i);
                            $asociacion_rutas->usuario_id = Yii::$app->user->id;
                            $asociacion_rutas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_rutas->activate = 1;

                            if(!$asociacion_rutas->save()){
                                Yii::error("No se pudo crear asociaciones de las rutas con el Contrato" . print_r($asociacion_rutas->getErrors(), true), "error", "application.controller.ContratoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones  de las rutas con el Contrato. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contrato',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_contrato]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el Contrato. Contacte con el administrador';
                    Yii::error("No se pudo crear el Contrato " . print_r($model->getErrors(), true), "error", "application.controller.contratoController");
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contrato',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }
            
            $Contratantes = Contratante::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy('descripcion')
            ->all();
            $array_contratantes = [];
            foreach ($Contratantes as $key => $value) {
                $array_contratantes[$value->id_contratante] = $value->id_tributaria.' '.$value->descripcion;
            }

            $ciudad= Ciudad::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_ciudad = [];
            foreach ($ciudad as $key => $value) {
                $array_ciudad[$value['id_ciudad']] = $value->departamento->nombre.' - '.$value['nombre'];
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contrato',
                'model' => $model,
                'permisos' => $permisos,
                'array_contratantes' => $array_contratantes,
                'array_ciudad' =>$array_ciudad,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Contrato model.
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
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    //Incersión de rutas en contrato
                    ContratoRuta::deleteAll('id_contrato=:id_contrato', [':id_contrato' => $id]);
                    for ($i=1; $i <= Yii::$app->request->post('cant_rutas'); $i++) {
                        if(Yii::$app->request->post('select_origen_'.$i)){
                            $asociacion_rutas = new ContratoRuta();
                            $asociacion_rutas->id_contrato = $model->id_contrato;
                            $asociacion_rutas->id_ciudad_origen = Yii::$app->request->post('select_origen_'.$i);
                            $asociacion_rutas->id_ciudad_destino = Yii::$app->request->post('select_destino_'.$i);
                            $asociacion_rutas->usuario_id = Yii::$app->user->id;
                            $asociacion_rutas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_rutas->activate = 1;

                            if(!$asociacion_rutas->save()){
                                Yii::error("No se pudo crear asociaciones de las rutas con el Contrato" . print_r($asociacion_rutas->getErrors(), true), "error", "application.controller.ContratoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones  de las rutas con el Contrato. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contrato',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_contrato]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar el Contrato. Contacte con el administrador';
                    Yii::error("No se pudo editar el Contrato " . print_r($model->getErrors(), true), "error", "application.controller.contratoController");
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contrato',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }
            
            $Contratantes = Contratante::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy('descripcion')
            ->all();
            $array_contratantes = [];
            foreach ($Contratantes as $key => $value) {
                $array_contratantes[$value->id_contratante] = $value->id_tributaria.' '.$value->descripcion;
            }

            $ciudad= Ciudad::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_ciudad = [];
            foreach ($ciudad as $key => $value) {
                $array_ciudad[$value['id_ciudad']] = $value->departamento->nombre.' - '.$value['nombre'];
            }

            $array_asociacion_rutas= [];
            $asociacion_rutas= ContratoRuta::find()
                ->where("activate=:activate", [":activate" => 1])
                ->AndWhere("id_contrato=:id_contrato", [":id_contrato" => $id])
            ->All();
            foreach ($asociacion_rutas as $key => $value) {
                $array_asociacion_rutas[$value['id_contrato_ruta']]['origen'] = $value['id_ciudad_origen'];
                $array_asociacion_rutas[$value['id_contrato_ruta']]['destino'] = $value['id_ciudad_destino'];
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Contrato',
                'model' => $model,
                'permisos' => $permisos,
                'array_contratantes' => $array_contratantes,
                'array_ciudad' =>$array_ciudad,
                'array_asociacion_rutas' =>$array_asociacion_rutas,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Contrato model.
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
     * Finds the Contrato model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Contrato the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Contrato::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){

        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Contrato::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Contrato::findOne(['id_contrato' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Contrato::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
