<?php

namespace app\controllers;

use Yii;
use app\models\Proveedor;
use app\models\ProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\ClaseDocumento;
use app\models\Documento;
use yii\web\UploadedFile;
use app\models\ContactoProveedor;
use app\models\Pais;
use app\models\Departamento;
use app\models\Ciudad;
use app\models\Empleado;

/**
 * ProveedorController implements the CRUD actions for Proveedor model.
 */
class ProveedorController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        date_default_timezone_set('America/Bogota');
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
     * Lists all Proveedor models.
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

        $searchModel = new ProveedorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado proveedores',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Proveedor model.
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

        $ContactoProveedor = ContactoProveedor::find()
            ->select('area, nombre, cargo, telefono, correo_electronico')
            ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => $id])
            ->orderBy(['nombre' => SORT_ASC])
            ->All();
        $data_contactos = [];
        $i=0;
        foreach ($ContactoProveedor as $key => $value) {
            $data_contactos[$i]['area'] = $value['attributes']['area'];
            $data_contactos[$i]['nombre'] = $value['attributes']['nombre'];
            $data_contactos[$i]['cargo'] = $value['attributes']['cargo'];
            $data_contactos[$i]['telefono'] = $value['attributes']['telefono'];
            $data_contactos[$i]['correo_electronico'] = $value['attributes']['correo_electronico'];
            $i++;
        }

		$ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 3, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
		Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa]= [];
		foreach ($ClaseDocumento as $key => $value) {
			Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value->id_clase_documento] = $value->nombre;
		}

        $documento = Documento::find()
            ->select('id_documento, id_documento_proveedor, nombre, descripcion, fecha_vencimiento, fecha_seguimiento')
            ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => $id])
            ->orderBy(['nombre' => SORT_ASC])
            ->All();
        $data = [];
        $i=0;
        foreach ($documento as $key => $value) {
            $data[$i]['id_documento'] = $value['attributes']['id_documento'];
            $data[$i]['id_documento_proveedor'] = $value['attributes']['id_documento_proveedor'];
            $data[$i]['nombre'] = $value['attributes']['nombre'];
			$data[$i]['descripcion'] = !empty($value['attributes']['descripcion'])?$value['attributes']['descripcion']:Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value['attributes']['id_documento_proveedor']];
            $data[$i]['fecha_vencimiento'] = $value['attributes']['fecha_vencimiento'];
            $data[$i]['fecha_seguimiento'] = $value['attributes']['fecha_seguimiento'];
            $i++;
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Proveedor',
            'model' => $this->findModel($id),
            'lista_ciudades' => (new Consultas)->lista_ciudades(),
            'data_contactos' => $data_contactos,
            'data_documentos' => $data,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Proveedor model.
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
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
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new Proveedor();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if(!$model->save()){
                    Yii::error("No se pudo guardar el proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el proveedor'));
                    exit;
                }

                //Insertar contactos del proveedor
                $area = 'area';
                $contacto = 'contacto';
                $cargo = 'cargo';
                $telefono = 'telefono';
                $correo = 'correo';
                $ind = 1;
                while (Yii::$app->request->post($area)) {
                    $ContactoProveedor = new ContactoProveedor();
                    $ContactoProveedor->area = Yii::$app->request->post($area);
                    $ContactoProveedor->nombre = Yii::$app->request->post($contacto);
                    $ContactoProveedor->cargo = Yii::$app->request->post($cargo);
                    $ContactoProveedor->telefono = Yii::$app->request->post($telefono);
                    $ContactoProveedor->correo_electronico = Yii::$app->request->post($correo);
                    $ContactoProveedor->id_proveedor = $model->id_proveedor;
                    $ContactoProveedor->usuario_id = Yii::$app->user->id;
                    $ContactoProveedor->fecha_creacion = date('Y-m-d h:i:s');
                    $ContactoProveedor->activate = 1;
                    if(!$ContactoProveedor->save()){
                        Yii::error("No se pudo crear la ContactoProveedor: " . print_r($ContactoProveedor->getErrors(), true), "error", "application.controller.ProveedorController");
                        $transaction->rollback();
                    }
                    $area = 'area'.$ind;
                    $contacto = 'contacto'.$ind;
                    $cargo = 'cargo'.$ind;
                    $telefono = 'telefono'.$ind;
                    $correo_electronico = 'correo'.$ind;
                    $ind++;
                }

				// Si crear como empleado
				if(Yii::$app->request->post('is_empleado') == 1){
					$Empleado = new Empleado();
					$Empleado->nro_identificacion = (string)$model->id_tributaria;
					$Empleado->tipo_identificacion = '2';
					$Empleado->codigo = $model->codigo;
					$Empleado->nombre = $model->descripcion;
					$Empleado->apellido = !empty($model->tipo)?$model->tipo:'-';
					$Empleado->fecha_ingreso = date('Y-m-d h:i:s');
					$Empleado->correo_electronico = $model->correo_electronico;
					$Empleado->id_genero = 3;
					$Empleado->celular = $model->celular;
					$Empleado->telefono = substr($model->telefono,0,9);
					$Empleado->id_empresa = Yii::$app->user->identity->id_empresa;
					$Empleado->is_funcionario = 0;
					$Empleado->id_proveedor = $id;
					$Empleado->activate = $model->activate;
					$Empleado->usuario_id = Yii::$app->user->id;
					$Empleado->fecha_creacion = date('Y-m-d h:i:s');
					if(!$Empleado->save()){
						Yii::error("No se pudo crear la Empleado: " . print_r($Empleado->getErrors(), true), "error", "application.controller.ProveedorController");
						$transaction->rollback();
					}
				}

                // Editar el id_proveedor real al guardar el proveedor
                $documento = Documento::find()
                    ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => Yii::$app->request->post('id_aux').Yii::$app->user->id])
                    ->All();
                $lista = '';
                foreach ($documento as $key => $value) {
                    $lista.= $value['attributes']['id_documento'].',';
                }
                if($lista)
                    Documento::updateAll(['id_proveedor' => $model->id_proveedor], 'id_documento IN ('.trim($lista,',').')');
                $transaction->commit();

                return $this->redirect(['view', 'id' => $model->id_proveedor]);
            }

			$ClaseDocumento = ClaseDocumento::find()
				->where("activate=:activate AND uso=:uso", [':uso' => 3, ':activate' => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa]= [];
			foreach ($ClaseDocumento as $key => $value) {
				Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value->id_clase_documento] = $value->nombre;
			}

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Proveedor',
                'model' => $model,
                'lista_ciudades' => (new Consultas)->lista_ciudades(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Proveedor model.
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
            if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }
            
            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());die;

                $transaction = Yii::$app->db->beginTransaction();
                if(!$model->save()){
                    Yii::error("No se pudo editar el proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al editar el proveedor'));
                    exit;
                }

                // Inactivar registros proveedor
                ContactoProveedor::updateAll(['activate' => 0], 'id_proveedor = '.$id);
                //Insertar contactos del proveedor
                $area = 'area';
                $contacto = 'contacto';
                $cargo = 'cargo';
                $telefono = 'telefono';
                $correo = 'correo';
                $ind = 1;
                while (Yii::$app->request->post($area)) {
                    $ContactoProveedor = new ContactoProveedor();
                    $ContactoProveedor->area = Yii::$app->request->post($area);
                    $ContactoProveedor->nombre = Yii::$app->request->post($contacto);
                    $ContactoProveedor->cargo = Yii::$app->request->post($cargo);
                    $ContactoProveedor->telefono = Yii::$app->request->post($telefono);
                    $ContactoProveedor->correo_electronico = Yii::$app->request->post($correo);
                    $ContactoProveedor->id_proveedor = $id;
                    $ContactoProveedor->usuario_id = Yii::$app->user->id;
                    $ContactoProveedor->fecha_creacion = date('Y-m-d h:i:s');
                    $ContactoProveedor->activate = 1;
                    if(!$ContactoProveedor->save()){
                        Yii::error("No se pudo crear la ContactoProveedor: " . print_r($ContactoProveedor->getErrors(), true), "error", "application.controller.ProveedorController");
                        $transaction->rollback();
                    }
                    $area = 'area'.$ind;
                    $contacto = 'contacto'.$ind;
                    $cargo = 'cargo'.$ind;
                    $telefono = 'telefono'.$ind;
                    $correo_electronico = 'correo'.$ind;
                    $ind++;
                }

				// Si crear como empleado, si no existe
				if(Yii::$app->request->post('is_empleado') == 1 && !$model->empleados){
					$Empleado = new Empleado();
					$Empleado->nro_identificacion = (string)$model->id_tributaria;
					$Empleado->tipo_identificacion = '2';
					$Empleado->codigo = $model->codigo;
					$Empleado->nombre = $model->descripcion;
					$Empleado->apellido = !empty($model->tipo)?$model->tipo:'-';
					$Empleado->fecha_ingreso = date('Y-m-d h:i:s');
					$Empleado->correo_electronico = $model->correo_electronico;
					$Empleado->id_genero = 3;
					$Empleado->celular = $model->celular;
					$Empleado->telefono = substr($model->telefono,0,9);
					$Empleado->id_empresa = Yii::$app->user->identity->id_empresa;
					$Empleado->is_funcionario = 0;
					$Empleado->id_proveedor = $id;
					$Empleado->activate = $model->activate;
					$Empleado->usuario_id = Yii::$app->user->id;
					$Empleado->fecha_creacion = date('Y-m-d h:i:s');
					if(!$Empleado->save()){
						Yii::error("No se pudo crear la Empleado: " . print_r($Empleado->getErrors(), true), "error", "application.controller.ProveedorController");
						$transaction->rollback();
					}
				}

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_proveedor]);
            }

            $ContactoProveedor = ContactoProveedor::find()
                ->select('area, nombre, cargo, telefono, correo_electronico')
                ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => $id])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $data_contactos = [];
            $i=0;
            foreach ($ContactoProveedor as $key => $value) {
                $data_contactos[$i]['area'] = $value['attributes']['area'];
                $data_contactos[$i]['nombre'] = $value['attributes']['nombre'];
                $data_contactos[$i]['cargo'] = $value['attributes']['cargo'];
                $data_contactos[$i]['telefono'] = $value['attributes']['telefono'];
                $data_contactos[$i]['correo_electronico'] = $value['attributes']['correo_electronico'];
                $i++;
            }

			$ClaseDocumento = ClaseDocumento::find()
				->where("activate=:activate AND uso=:uso", [':uso' => 3, ':activate' => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa]= [];
			foreach ($ClaseDocumento as $key => $value) {
				Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value->id_clase_documento] = $value->nombre;
			}

            $documento = Documento::find()
                ->select('id_documento, id_documento_proveedor, nombre, descripcion, fecha_vencimiento, fecha_seguimiento')
                ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => $id])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $data = [];
            $i=0;
            foreach ($documento as $key => $value) {
                $data[$i]['id_documento'] = $value['attributes']['id_documento'];
                $data[$i]['id_documento_proveedor'] = $value['attributes']['id_documento_proveedor'];
                $data[$i]['nombre'] = $value['attributes']['nombre'];
                $data[$i]['descripcion'] = !empty($value['attributes']['descripcion'])?$value['attributes']['descripcion']:Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value['attributes']['id_documento_proveedor']];
                $data[$i]['fecha_vencimiento'] = $value['attributes']['fecha_vencimiento'];
                $data[$i]['fecha_seguimiento'] = $value['attributes']['fecha_seguimiento'];
                $i++;
            }

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar proveedor',
                'model' => $model,
                'lista_ciudades' => (new Consultas)->lista_ciudades(),
                'documentos' => $data,
                'contactos' => $data_contactos,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Proveedor model.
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'parametros')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos || (!isset($permisos[4]))){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = Proveedor::findOne(['id_proveedor' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the Proveedor model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Proveedor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Proveedor::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion')){
            $model = Proveedor::findOne(['id_tributaria' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
    }

    public function actionDocumentacion(){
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

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            $archivo = (isset($_FILES['file'])) ? $_FILES['file'] : null;//echo "<pre>";print_r($archivo);die;
            if ($archivo) {
                if(!Yii::$app->request->post('id_proveedor')){
                    return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el documento</label>'));
                }
                if(!Yii::$app->request->post('documento')){
                    return json_encode(array('success' => 0, 'msg' => '<label>Elija el nombre del documento a guardar</label>'));
                }
                if(!Yii::$app->request->post('fecha_seguimiento')){
                    return json_encode(array('success' => 0, 'msg' => '<label>Elija la fecha de seguimiento<label>'));
                }
                if(!Yii::$app->request->post('fecha_vencimiento')){
                    return json_encode(array('success' => 0, 'msg' => '<label>Elija la fecha de vencimiento</label>'));
                }

                $transaction = Yii::$app->db->beginTransaction();

                $nombre_archivo = Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][Yii::$app->request->post('documento')];
                $archivo['name'] = substr($archivo['name'], (strlen($archivo['name'])-30), strlen($archivo['name']));

                $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Y-h-d_H.i.s').'_'.$nombre_archivo.'_'.$archivo['name']);
                $model = new Documento();
                $model->nombre = UploadedFile::getInstanceByName('file');
                $model->nombre->saveAs('uploads/proveedores/'.$nombre_archivo);
                $model->nombre = $nombre_archivo;
                $model->descripcion = Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][Yii::$app->request->post('documento')];
                $model->id_proveedor = Yii::$app->request->post('id_proveedor');
                $model->id_documento_proveedor = Yii::$app->request->post('documento');
                $model->fecha_vencimiento = Yii::$app->request->post('fecha_vencimiento');
                $model->fecha_seguimiento = Yii::$app->request->post('fecha_seguimiento');
                $model->usuario_id = Yii::$app->user->id;
                if(!$model->save()){
                    Yii::error("No se pudo guardar el documento del proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProvedorController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al subir el documento'));
                    exit;
                }

				$ClaseDocumento = ClaseDocumento::find()
					->where("activate=:activate AND uso=:uso", [':uso' => 3, ':activate' => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa]= [];
				foreach ($ClaseDocumento as $key => $value) {
					Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value->id_clase_documento] = $value->nombre;
				}

                $documento = Documento::find()
                    ->select('id_documento, id_documento_proveedor, nombre, descripcion, fecha_vencimiento, fecha_seguimiento')
                    ->where("activate=:activate AND id_proveedor=:id_proveedor", [":activate" => 1, ":id_proveedor" => Yii::$app->request->post('id_proveedor')])
                    ->orderBy(['nombre' => SORT_ASC])
                 ->All();
                $data = [];
                $i=0;
                foreach ($documento as $key => $value) {
                    $data[$i]['id_documento'] = $value['attributes']['id_documento'];
                    $data[$i]['id_documento_proveedor'] = $value['attributes']['id_documento_proveedor'];
                    $data[$i]['nombre'] = $value['attributes']['nombre'];

					$data[$i]['descripcion'] = !empty($data[$i]['descripcion'])?$data[$i]['descripcion']:Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$data[$i]['id_documento_proveedor']];

                    $data[$i]['fecha_vencimiento'] = $value['attributes']['fecha_vencimiento'];
                    $data[$i]['fecha_seguimiento'] = $value['attributes']['fecha_seguimiento'];
                    $i++;
                }

                $transaction->commit();
                return json_encode(array('success'=>1, 'msg'=>'<label>Archivo subido correctamente</label>', 'data'=>$data));
            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>No se agrego archivo</label>'));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEliminardocumento(){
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

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            $transaction = Yii::$app->db->beginTransaction();
            $model = Documento::findOne(['id_documento' => Yii::$app->request->post('id_documento')]);
            $model->activate = 0;
            if(!$model->update()){
                $transaction->rollback();
                Yii::error("No se pudo cambiar de estado del documento del proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
                echo json_encode(array('success' => 0, 'msg' => 'Se pudo eliminar el documento'));
            }
            $transaction->commit();

            $documento = Documento::find()
                ->select('id_documento_proveedor')
                ->where("activate=:activate AND id_documento=:id_documento", [":activate" => 0, ":id_documento" => Yii::$app->request->post('id_documento')])
            ->One();

            $data[$documento['attributes']['id_documento_proveedor']] = Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$documento['attributes']['id_documento_proveedor']];

            return json_encode(array('success' => 1, 'msg' => '<label>Se elimino el documento correctamente</label>', 'data' => $data));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }

    public function actionImportarinfo(){
        try {
            date_default_timezone_set('America/Bogota');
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

			$array_errores_archivo = [];
			if(TRIM(Yii::$app->request->post('codigo_proveedor'))) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.ProveedorController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('codigo_proveedor')) != '%' && Proveedor::findOne(['codigo' => TRIM(Yii::$app->request->post('codigo_proveedor'))])){
						return json_encode(array('success' => 0, 'msg' => '<label>El proveedor con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_proveedor')).'</u></em> ya existe.</label>'));
						exit;
					}

					$id_continente = 1;

					$parametros = "
						<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
						<p_est>%</p_est>
						<p_doc>".TRIM(Yii::$app->request->post('codigo_proveedor'))."</p_doc>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'PROVEEDORES');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp);die;
					if($resp[0]){
						foreach($resp AS $data){
							if(Proveedor::findOne(['id_tributaria' => TRIM($data['codigo']), 'id_empresa' => $id_empresa])){
								echo "\n Proveedor existente = ".($data['codigo']);
							}else{
								// echo "\n Proveedor no existente = ".($data['codigo']);
								$departamento = Departamento::findOne([
									'codigo' => TRIM($data['f015_id_depto']), 
									'id_pais' => Pais::findOne(['codigo' => TRIM($data['f015_id_pais'])])->id_pais
								]);
								if(!$departamento->id_departamento){
									$valido = 0;
									$array_errores_archivo[] = 'El departamento con código <em class = "text-danger"><u>'.TRIM($data['f013_id_depto']).'</u></em> no existe en administremos.';
								}

								$ciudad = Ciudad::find()
									->innerJoin("departamento", "departamento.id_departamento = ciudad.id_departamento AND departamento.codigo = '".TRIM($data['f015_id_depto'])."'")
									->innerJoin("pais", "pais.id_pais = departamento.id_pais AND pais.codigo = '".TRIM($data['f015_id_pais'])."'")
									->where("ciudad.codigo=:codigo", [":codigo" => TRIM($data['f015_id_depto']).TRIM($data['f015_id_ciudad'])])
								->One();
								$data['f015_id_ciudad'] = $ciudad->id_ciudad;
								if(!$data['f015_id_ciudad']){
									$valido = 0;
									$array_errores_archivo[] = 'La ciudad con código <em class = "text-danger"><u>'.TRIM($data['f015_id_ciudad']).'</u></em> no existe en administremos.';
								}

								if(is_array($data['f015_telefono'])){
									if(count($data['f015_telefono'] ?? []) > 0){
										$f015_telefono = TRIM(utf8_decode($data['f015_telefono']));
									}else{
										
										$f015_telefono = null;
									}
								}else{
									if(is_numeric($data['f015_telefono']))
										$f015_telefono = TRIM(utf8_decode($data['f015_telefono']));
									else
										$f015_telefono = null;
								}

								if(is_array($data['f015_fax'])){
									if(count($data['f015_fax'] ?? []) > 0){
										$f015_fax = TRIM(utf8_decode($data['f015_fax']));
									}else{
										$f015_fax = null;
									}
								}else{
									$f015_fax = TRIM(utf8_decode($data['f015_fax']));
								}

								if(is_array($data['f015_cod_postal'])){
									if(count($data['f015_cod_postal'] ?? []) > 0){
										$f015_cod_postal = TRIM(utf8_decode($data['f015_cod_postal']));
									}else{
										$f015_cod_postal = '';
									}
								}else{
									$f015_cod_postal = TRIM(utf8_decode($data['f015_cod_postal']));
								}

								if(is_array($data['direccion'])){
									if(count($data['direccion'] ?? []) > 0){
										$direccion = TRIM(utf8_decode($data['direccion']));
									}else{
										$direccion = '-';
									}
								}else{
									$direccion = TRIM(utf8_decode($data['direccion']));
								}

								if(is_array($data['f015_email'])){
									if(count($data['f015_email'] ?? []) > 0){
										$f015_email = TRIM(utf8_decode($data['f015_email']));
									}else{
										$f015_email = null;
									}
								}else{
									$f015_email = TRIM(utf8_decode($data['f015_email']));
								}

								if(is_array($data['f015_celular'])){
									if(count($data['f015_celular'] ?? []) > 0){
										$f015_celular = TRIM(utf8_decode($data['f015_celular']));
									}else{
										$f015_celular = null;
									}
								}else{
									if(strlen($data['f015_celular'])==10){
										$f015_celular = TRIM(utf8_decode($data['f015_celular']));
									}else{
										if(strlen($data['f015_celular'])<10){
											$f015_celular = str_pad(utf8_decode($data['f015_celular']), 10, "0", STR_PAD_RIGHT);
										}else{
											$f015_celular = substr(utf8_decode($data['f015_celular']), 0, 10);
										}
									}
								}

								$proveedor = new Proveedor();
								$proveedor->codigo = TRIM(utf8_decode($data['codigo']));
								$proveedor->descripcion = mb_convert_encoding(($data['descripcion']), 'UTF-8', 'auto'); // TRIM(utf8_decode($data['descripcion']));
								$proveedor->tipo = mb_convert_encoding(($data['nombre_comercial']), 'UTF-8', 'auto'); // TRIM(utf8_decode(str_replace("'",'',$data['nombre_comercial'])));								
								$proveedor->id_tributaria = TRIM(utf8_decode($data['f200_nit']));
								$proveedor->celular = $f015_celular;
								$proveedor->telefono = $f015_telefono;
								$proveedor->fax = $f015_fax;
								$proveedor->apartado_postal = $f015_cod_postal;
								$proveedor->direccion = $direccion;
								$proveedor->correo_electronico = $f015_email;
								$proveedor->productos_servicios = 'Productos y Servicios';
								$proveedor->fecha_creacion = date('Y-m-d H:i:s');
								$proveedor->usuario_id = Yii::$app->user->id;
								$proveedor->activate = TRIM(utf8_decode($data['estado']));
								$proveedor->id_ciudad = TRIM(utf8_decode($data['f015_id_ciudad']));
								$proveedor->id_empresa = Yii::$app->user->identity->id_empresa;
								if(!$proveedor->save()){
									Yii::error("No se pudo guardar el proveedor: " . print_r($proveedor->getErrors(), true), "error", "application.controller.ProveedorController");
									$transaction->rollback();
									foreach($proveedor->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0];
									}
								}

								if(is_array($data['nombre_contacto'])){
									$count1 = count($data['nombre_contacto'] ?? []);
								}else{
									if($data['nombre_contacto']){
										$count1 = 1;
									}
								}

								if($count1>0 && $proveedor->id_proveedor){
									if(is_array($data['correo_contacto'])){
										if(count($data['correo_contacto'] ?? []) > 0){
											$correo_contacto = TRIM(utf8_decode($data['correo_contacto']));
										}else{
											$correo_contacto = null;
										}
									}else{
										$correo_contacto = TRIM(utf8_decode($data['correo_contacto']));
									}

									if(is_array($data['telefono_contacto'])){
										if(count($data['telefono_contacto'] ?? []) > 0){
											$telefono_contacto = TRIM(utf8_decode($data['telefono_contacto']));
										}else{
											$telefono_contacto = null;
										}
									}else{
										$telefono_contacto = TRIM(utf8_decode($data['telefono_contacto']));
									}

									$contacto_proveedor = new ContactoProveedor();
									$contacto_proveedor->area = TRIM(utf8_decode($data['area_contacto']));
									$contacto_proveedor->nombre = mb_convert_encoding(($data['nombre_contacto']), 'UTF-8', 'auto'); // TRIM(utf8_decode($data['nombre_contacto']));
									$contacto_proveedor->cargo = TRIM(utf8_decode($data['cargo_contacto']));
									$contacto_proveedor->telefono = $telefono_contacto;
									$contacto_proveedor->correo_electronico = $correo_contacto;
									$contacto_proveedor->usuario_id = Yii::$app->user->id;
									$contacto_proveedor->fecha_creacion = date('Y-m-d H:i:s');
									$contacto_proveedor->activate = TRIM(utf8_decode($data['estado']));
									$contacto_proveedor->id_proveedor = $proveedor->id_proveedor;
									if(!$contacto_proveedor->save()){
										Yii::error("No se pudo guardar el contacto proveedor: " . print_r($contacto_proveedor->getErrors(), true), "error", "application.controller.ProveedorController");
										$transaction->rollback();
										foreach($contacto_proveedor->getErrors() AS $data_errores){
											$array_errores_archivo[] = $data_errores[0];
										}
									}
								}	
							}

							$count = count($array_errores_archivo ?? []);
							if($count > 0){
								$errores = '';
								foreach($array_errores_archivo AS $data_error){
									$errores.= '<li><label>'.$data_error.'</label></li>';
								}

								return json_encode(
									array(
										'success' => 0, 
										'msg' => '<label>El proveedor con código <em>'.(TRIM($data['f011_id'])?TRIM($data['f011_id']):TRIM(utf8_decode($data['codigo']))).'</em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}

						}
					}else{
						if($resp){
							// echo "\n <pre>resp = ";print_r($resp); // die;

							$departamento = Departamento::findOne([
								'codigo' => TRIM($resp['f015_id_depto']), 
								'id_pais' => Pais::findOne(['codigo' => TRIM($resp['f015_id_pais'])])->id_pais
							]);
							if(!$departamento->id_departamento){
								$valido = 0;
								$array_errores_archivo[] = 'El departamento con código <em class = "text-danger"><u>'.TRIM($resp['f013_id_depto']).'</u></em> no existe en administremos.';
							}

							$ciudad = Ciudad::find()
								->innerJoin("departamento", "departamento.id_departamento = ciudad.id_departamento AND departamento.codigo = '".TRIM($resp['f015_id_depto'])."'")
								->innerJoin("pais", "pais.id_pais = departamento.id_pais AND pais.codigo = '".TRIM($resp['f015_id_pais'])."'")
								->where("ciudad.codigo=:codigo", [":codigo" => TRIM($resp['f015_id_depto']).TRIM($resp['f015_id_ciudad'])])
							->One();
							$resp['f015_id_ciudad'] = $ciudad->id_ciudad;
							if(!$resp['f015_id_ciudad']){
								$valido = 0;
								$array_errores_archivo[] = 'La ciudad con código <em class = "text-danger"><u>'.TRIM($resp['f015_id_ciudad']).'</u></em> no existe en administremos.';
							}

							if(is_array($resp['f015_telefono'])){
								if(count($resp['f015_telefono'] ?? []) > 0 && is_numeric($resp['f015_telefono'])){
									$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
								}else{
									$f015_telefono = null;
								}
							}else{
								if(is_numeric($resp['f015_telefono']))
									$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
								else
									$f015_telefono = null;
							}

							if(is_array($resp['f015_fax'])){
								if(count($resp['f015_fax'] ?? []) > 0){
									$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
								}else{
									$f015_fax = null;
								}
							}else{
								$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
							}

							if(is_array($resp['f015_cod_postal'])){
								if(count($resp['f015_cod_postal'] ?? []) > 0){
									$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
								}else{
									$f015_cod_postal = '';
								}
							}else{
								$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
							}

							if(is_array($resp['direccion'])){
								if(count($resp['direccion'] ?? []) > 0){
									$direccion = TRIM(utf8_decode($resp['direccion']));
								}else{
									$direccion = '-';
								}
							}else{
								$direccion = TRIM(utf8_decode($resp['direccion']));
							}

							if(is_array($resp['f015_email'])){
								if(count($resp['f015_email'] ?? []) > 0){
									$f015_email = TRIM(utf8_decode($resp['f015_email']));
								}else{
									$f015_email = null;
								}
							}else{
								$f015_email = TRIM(utf8_decode($data['f015_email']));
							}

							if(strlen($resp['f015_celular'])==10){
								$f015_celular = TRIM(utf8_decode($resp['f015_celular']));
							}else{
								if(strlen($resp['f015_celular'])<10){
									$f015_celular = str_pad(utf8_decode($resp['f015_celular']), 10, "0", STR_PAD_RIGHT);
								}else{
									$f015_celular = substr(utf8_decode($resp['f015_celular']), 0, 10);
								}
							}

							$proveedor = new Proveedor();
							$proveedor->codigo = TRIM(utf8_decode($resp['codigo']));
							$proveedor->descripcion = mb_convert_encoding(($resp['descripcion']), 'UTF-8', 'auto'); // TRIM(utf8_decode($resp['descripcion']));
							$proveedor->tipo = mb_convert_encoding(($resp['nombre_comercial']), 'UTF-8', 'auto'); // TRIM(utf8_decode(str_replace("'",'',$resp['nombre_comercial'])));								
							$proveedor->id_tributaria = TRIM(utf8_decode($resp['f200_nit']));
							$proveedor->celular = $f015_celular;
							$proveedor->telefono = $f015_telefono;
							$proveedor->fax = $f015_fax;
							$proveedor->apartado_postal = $f015_cod_postal;
							$proveedor->direccion = $direccion;
							$proveedor->correo_electronico = $f015_email;
							$proveedor->productos_servicios = 'Productos y Servicios';
							$proveedor->fecha_creacion = date('Y-m-d H:i:s');								
							$proveedor->usuario_id = Yii::$app->user->id;
							$proveedor->activate = TRIM(utf8_decode($resp['estado']));
							$proveedor->id_ciudad = TRIM(utf8_decode($resp['f015_id_ciudad']));
							$proveedor->id_empresa = Yii::$app->user->identity->id_empresa;
							if(!$proveedor->save()){
								// echo "<pre>";print_r($proveedor);
								// echo "<pre>";print_r($proveedor->getErrors());
								Yii::error("No se pudo guardar el proveedor: " . print_r($proveedor->getErrors(), true), "error", "application.controller.ProveedorController");
								$transaction->rollback();
								foreach($proveedor->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
							}

							if(is_array($resp['nombre_contacto'])){
								$count = count($resp['nombre_contacto'] ?? []);
							}else{
								if($resp['nombre_contacto']){
									$count = 1;
								}
							}

							if($count>0){
								if(is_array($resp['correo_contacto'])){
									if(count($resp['correo_contacto'] ?? []) > 0){
										$correo_contacto = TRIM(utf8_decode($resp['correo_contacto']));
									}else{
										$correo_contacto = null;
									}
								}else{
									$correo_contacto = TRIM(utf8_decode($resp['correo_contacto']));
								}

								if(is_array($resp['telefono_contacto'])){
									if(count($resp['telefono_contacto'] ?? []) > 0){
										$telefono_contacto = TRIM(utf8_decode($resp['telefono_contacto']));
									}else{
										$telefono_contacto = null;
									}
								}else{
									$telefono_contacto = TRIM(utf8_decode($resp['telefono_contacto']));
								}
								
								$contacto_proveedor = new ContactoProveedor();
								$contacto_proveedor->area = TRIM(utf8_decode($resp['area_contacto']));
								$contacto_proveedor->nombre = mb_convert_encoding(($resp['nombre_contacto']), 'UTF-8', 'auto'); // TRIM(utf8_decode($resp['nombre_contacto']));
								$contacto_proveedor->cargo = TRIM(utf8_decode($resp['cargo_contacto']));
								$contacto_proveedor->telefono = $telefono_contacto;
								$contacto_proveedor->correo_electronico = $correo_contacto;
								$contacto_proveedor->usuario_id = Yii::$app->user->id;
								$contacto_proveedor->fecha_creacion = date('Y-m-d H:i:s');
								$contacto_proveedor->activate = TRIM(utf8_decode($resp['estado']));
								$contacto_proveedor->id_proveedor = $proveedor->id_proveedor;
								if(!$contacto_proveedor->save()){
									Yii::error("No se pudo guardar el contacto proveedor: " . print_r($contacto_proveedor->getErrors(), true), "error", "application.controller.ProveedorController");
									$transaction->rollback();
									foreach($contacto_proveedor->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0];
									}
								}
							}

							$count = count($array_errores_archivo ?? []);
							if($count > 0){
								$errores = '';
								foreach($array_errores_archivo AS $data_error){
									$errores.= '<li><label>'.$data_error.'</label></li>';
								}

								return json_encode(
									array(
										'success' => 0, 
										'msg' => '<label>El proveedor con código <em><u>'.TRIM($resp['f011_id']).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>El proveedor con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_proveedor')).'</u></em> no fue encontrado.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_proveedor')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Los proveedores fueron importados correctamente.</label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>El proveedor con código <em><u>'. TRIM(Yii::$app->request->post('codigo_proveedor')).'</u></em> fue importado correctamente.</label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió código para importar el proveedor</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.ProveedorController");
            $transaction->rollback();
        }
	}

    /**
    * Metodo busqueda proveedores
    * Se usa en hoja de vida gestion rrhh
    **/
    public function actionBusquedaproveedoresajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

            // Se obtiene el id del elmento padre del modulo
            $result = Proveedor::find()
				->select("id_proveedor, codigo, trim(descripcion) AS descripcion")
                ->where("trim(descripcion) like '%".$_GET['q']."%'")
            ->All();
			$array_data = [];
			foreach ($result as $key => $value) {
				$array_data[$value['id_proveedor']] = [
					'id_proveedor' => $value['id_proveedor'],
					'codigo' => $value['codigo'],
					'nombre' => $value['descripcion'],
				];	
			}
			return $tareas['results'] = $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
}
