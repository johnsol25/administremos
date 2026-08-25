<?php

namespace app\controllers;

use Yii;
use app\models\Contratante;
use app\models\ContratanteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\EmpleadoContratante;
use app\models\Ciudad;

/**
 * ContratanteController implements the CRUD actions for Contratante model.
 */
class ContratanteController extends Controller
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
     * Lists all Contratante models.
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
        $searchModel = new ContratanteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Contratantes',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Contratante model.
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

        $Ciudad = Ciudad::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        $array_ciudad = [];
        foreach ($Ciudad as $key => $value) {
            $array_ciudad[$value['id_ciudad']] = $value['nombre'];
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Contratante',
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'model' => $this->findModel($id),
            'permisos' => $permisos,
            'lista_ciudades' => $array_ciudad,

        ]);
    }

    /**
     * Creates a new Contratante model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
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
            if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            $model = new Contratante();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){

                    //Insertar contactos del contratante
                    $area = 'area';
                    $nro_documento = 'nro_documento';
                    $empleado = 'empleado';
                    $cargo = 'cargo';
                    $correo = 'correo';
                    $telefono = 'telefono';
                    $clase_empleado = 'clase_empleado';
                    $direccion = 'direccion';
                    $ind = 1;
                    while (Yii::$app->request->post($area)) {
                        $EmpleadoContratante = new EmpleadoContratante();
                        $EmpleadoContratante->codigo = '1';
                        $EmpleadoContratante->nombre = Yii::$app->request->post($empleado);
                        $EmpleadoContratante->nro_documento = Yii::$app->request->post($nro_documento);
                        $EmpleadoContratante->area = Yii::$app->request->post($area);
                        $EmpleadoContratante->cargo = Yii::$app->request->post($cargo);
                        $EmpleadoContratante->responsable = Yii::$app->request->post($clase_empleado);
                        $EmpleadoContratante->telefono = Yii::$app->request->post($telefono);
                        $EmpleadoContratante->direccion = Yii::$app->request->post($direccion);
                        $EmpleadoContratante->correo_electronico = Yii::$app->request->post($correo);
                        $EmpleadoContratante->id_contratante = $model->id_contratante;
                        $EmpleadoContratante->usuario_id = Yii::$app->user->id;
                        $EmpleadoContratante->fecha_creacion = date('Y-m-d h:i:s');
                        $EmpleadoContratante->activate = 1;
                        if(!$EmpleadoContratante->save()){
                            Yii::error("No se pudo crear los empleados del contratante: " . print_r($EmpleadoContratante->getErrors(), true), "error", "application.controller.ContratanteController");

                            $transaction->rollback();
                            $respuesta_error = 'No se pudo crear los empleados del contratante. Contacte con el administrador';
                            return $this->render('error-transaction', [
                                'id_modulo' => $id_modulo,
                                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contratante',
                                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                'message' => $respuesta_error,
                            ]);
                        }
                        $ind++;
                        $area = 'area'.$ind;
                        $nro_documento = 'nro_documento'.$ind;
                        $empleado = 'empleado'.$ind;
                        $cargo = 'cargo'.$ind;
                        $correo = 'correo'.$ind;
                        $telefono = 'telefono'.$ind;
                        $clase_empleado = 'clase_empleado'.$ind;
                        $direccion = 'direccion'.$ind;
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_contratante]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo crear el contratante.: " . print_r($model->getErrors(), true), "error", "application.controller.ContratanteController");
                    $respuesta_error = 'No se pudo crear el contratante. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contratante',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contratante',
                'model' => $model,
                'permisos' => $permisos,
                'lista_ciudades' => (new Consultas)->lista_ciudades(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Contratante model.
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
            if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

                if($model->save()){
                    EmpleadoContratante::deleteAll("id_contratante=:id_contratante", [':id_contratante' => $model->id_contratante]);

                    //Insertar contactos del contratante
                    $area = 'area';
                    $nro_documento = 'nro_documento';
                    $empleado = 'empleado';
                    $cargo = 'cargo';
                    $correo = 'correo';
                    $telefono = 'telefono';
                    $clase_empleado = 'clase_empleado';
                    $direccion = 'direccion';
                    $ind = 1;
                    while (Yii::$app->request->post($area)) {
                        $EmpleadoContratante = new EmpleadoContratante();
                        $EmpleadoContratante->codigo = '1';
                        $EmpleadoContratante->nombre = Yii::$app->request->post($empleado);
                        $EmpleadoContratante->nro_documento = Yii::$app->request->post($nro_documento);
                        $EmpleadoContratante->area = Yii::$app->request->post($area);
                        $EmpleadoContratante->cargo = Yii::$app->request->post($cargo);
                        $EmpleadoContratante->responsable = Yii::$app->request->post($clase_empleado);
                        $EmpleadoContratante->telefono = Yii::$app->request->post($telefono);
                        $EmpleadoContratante->direccion = Yii::$app->request->post($direccion);
                        $EmpleadoContratante->correo_electronico = Yii::$app->request->post($correo);
                        $EmpleadoContratante->id_contratante = $model->id_contratante;
                        $EmpleadoContratante->usuario_id = Yii::$app->user->id;
                        $EmpleadoContratante->fecha_creacion = date('Y-m-d h:i:s');
                        $EmpleadoContratante->activate = 1;
                        if(!$EmpleadoContratante->save()){
                            Yii::error("No se pudo crear los empleados del contratante: " . print_r($EmpleadoContratante->getErrors(), true), "error", "application.controller.ContratanteController");

                            $transaction->rollback();
                            $respuesta_error = 'No se pudo crear los empleados del contratante. Contacte con el administrador';
                            return $this->render('error-transaction', [
                                'id_modulo' => $id_modulo,
                                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Contratante',
                                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                'message' => $respuesta_error,
                            ]);
                        }
                        $ind++;
                        $area = 'area'.$ind;
                        $nro_documento = 'nro_documento'.$ind;
                        $empleado = 'empleado'.$ind;
                        $cargo = 'cargo'.$ind;
                        $correo = 'correo'.$ind;
                        $telefono = 'telefono'.$ind;
                        $clase_empleado = 'clase_empleado'.$ind;
                        $direccion = 'direccion'.$ind;
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_contratante]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo editar el contratante.: " . print_r($model->getErrors(), true), "error", "application.controller.ContratanteController");
                    $respuesta_error = 'No se pudo editar el contratante. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Contratante',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $EmpleadoContratante = EmpleadoContratante::find()
                ->select('codigo,area, nombre, nro_documento, cargo, telefono, direccion, correo_electronico,responsable')
                ->where("activate=:activate AND id_contratante=:id_contratante", [":activate" => 1, ":id_contratante" => $id])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $data_empleados = [];
            $i=0;
            foreach ($EmpleadoContratante as $key => $value) {
                $data_empleados[$i]['area'] = $value['attributes']['area'];
                $data_empleados[$i]['nombre'] = $value['attributes']['nombre'];
                $data_empleados[$i]['nro_documento'] = $value['attributes']['nro_documento'];
                $data_empleados[$i]['cargo'] = $value['attributes']['cargo'];
                $data_empleados[$i]['telefono'] = $value['attributes']['telefono'];
                $data_empleados[$i]['correo_electronico'] = $value['attributes']['correo_electronico'];
                $data_empleados[$i]['responsable'] = $value['attributes']['responsable'];
                $data_empleados[$i]['direccion'] = $value['attributes']['direccion'];
                $i++;
            }


            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Contratante',
                'model' => $model,
                'permisos' => $permisos,
                'lista_ciudades' => (new Consultas)->lista_ciudades(),
                'empleados' => $data_empleados,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Contratante model.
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
     * Finds the Contratante model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Contratante the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Contratante::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Contratante::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Contratante::findOne(['id_contratante' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Contratante::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
