<?php

namespace app\controllers;

use Yii;
use app\models\Ciudad;
use app\models\CiudadSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Departamento;
use app\models\Localidad;
use app\models\Users;
use app\models\Consultas;

/**
 * CiudadController implements the CRUD actions for Ciudad model.
 */
class CiudadController extends Controller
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
     * Lists all Ciudad models.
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

        $departamento = Departamento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        $array_departamento = [];
        foreach ($departamento as $key => $value) {
            $array_departamento[$value['id_departamento']] = $value['nombre'];
        }

        $searchModel = new CiudadSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Ciudad',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'array_departamento' => $array_departamento,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Ciudad model.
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

        $departamento = Departamento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        $array_departamento = [];
        foreach ($departamento as $key => $value) {
            $array_departamento[$value['id_departamento']] = $value['nombre'];
        }

        $Localidad = Localidad::find()
            ->where("activate=:activate AND id_ciudad=:id_ciudad", [":activate" => 1, 'id_ciudad' => $id])
            ->One();

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Ciudad',           
            'model' => $this->findModel($id),
            'array_departamento' => $array_departamento,
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'localidad' => $Localidad['nombre'],
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Ciudad model.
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

            $departamento = Departamento::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_departamento = [];
            foreach ($departamento as $key => $value) {
                $array_departamento[$value['id_departamento']] = $value['nombre'];
                $array_departamento_codigo[$value['id_departamento']] = $value['codigo'];
            }

            $model = new Ciudad();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
				$model->codigo = $array_departamento_codigo[$model->id_departamento].$model->codigo;
                if($model->save()){
                    $localidad = new Localidad();
                    $localidad->codigo = Yii::$app->request->post('codigo_localidad');
                    $localidad->nombre = Yii::$app->request->post('nombre_localidad');
                    $localidad->usuario_id = Yii::$app->user->id;
                    $localidad->fecha_creacion = date('Y-m-d H:i:s');
                    $localidad->activate = '1';
                    $localidad->id_ciudad = $model->id_ciudad;
                    // $localidad->id_empresa = (int)Yii::$app->user->identity->id_empresa;
                    if(!$localidad->save()){
                        Yii::error("No se pudo guardar localidad: " . print_r($localidad->getErrors(), true), "error", "application.controller.CiudadController");
                        return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_ciudad]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear la ciudad. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Ciudad',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Ciudad',
                'model' => $model,
                'array_departamento' => $array_departamento,
                'array_departamento_codigo' => $array_departamento_codigo,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Ciudad model.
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

            $departamento = Departamento::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_departamento = [];
            foreach ($departamento as $key => $value) {
                $array_departamento[$value['id_departamento']] = $value['nombre'];
				$array_departamento_codigo[$value['id_departamento']] = $value['codigo'];
            }

            $Localidad = Localidad::find()
                ->where("activate=:activate AND id_ciudad=:id_ciudad", [":activate" => 1, 'id_ciudad' => $id])
            ->One();

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
				$model->codigo = $array_departamento_codigo[$model->id_departamento].$model->codigo;
                if($model->save()){
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_ciudad]);
                }else{					
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar la ciudad. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' -Editar Ciudad',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Ciudad',
                'model' => $model,
                'array_departamento' => $array_departamento,
				'array_departamento_codigo' => $array_departamento_codigo,
                'localidad' => $Localidad['nombre'],
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Ciudad model.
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

            $model = Ciudad::findOne(['id_ciudad' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del ciudad: " . print_r($model->getErrors(), true), "error", "application.controller.CiudadController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the Ciudad model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Ciudad the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Ciudad::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        try {
            // Creación
            if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
                $model = Ciudad::find()
                    ->where("codigo=:codigo", [":codigo" =>  Yii::$app->request->post('identificacion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }

            // Edicion
            if(Yii::$app->request->post('edicion')){
                $model = Ciudad::find()
			->where("codigo=:codigo AND id_ciudad<>:id_ciudad", [":codigo" =>  Yii::$app->request->post('identificacion'), ':id_ciudad' => Yii::$app->request->post('edicion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.AgrupacionKitController");
            $transaction->rollback();
        }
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
			if(TRIM(Yii::$app->request->post('codigo_ciudad'))) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.CiudadController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('codigo_ciudad')) != '%' && Ciudad::findOne(['codigo' => TRIM(Yii::$app->request->post('codigo_ciudad'))])){
						return json_encode(array('success' => 0, 'msg' => '<label>La ciudad con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_ciudad')).'</u></em> ya existe.</label>'));
						exit;
					}

					$parametros = "
						<p_cod>".TRIM(Yii::$app->request->post('codigo_ciudad'))."</p_cod>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'CIUDADES');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp);die;
					if($resp[0]){
						foreach($resp AS $data){
							if(Ciudad::findOne(['codigo' => TRIM($data['f013_id_depto']).TRIM($data['f013_id'])])){
								// echo "\n Ciudad existente = ".($data['f013_id_depto'].$data['f013_id']);
							}else{
								// echo "\n Ciudad no existente = ".($data['f013_id_depto'].$data['f013_id']);
								$id_departamento = Departamento::findOne(['codigo' => TRIM($data['f013_id_depto'])])->id_departamento;
								$valido = 1;
								if(TRIM($data['f013_id_depto']) && !$id_departamento){
									$array_errores_archivo[] = 'El departamento código <em class = "text-danger"><u>'.TRIM($data['f013_id_depto']).'</u></em> no existe en administremos. Se debe crear primero el departamento';
									$valido = 0;
								}

								if($valido == 1){
									$ciudad = new Ciudad();
									$ciudad->codigo = TRIM($data['f013_id_depto']).TRIM($data['f013_id']);
									$ciudad->indicativo = TRIM($data['f013_indicativo'][0]);
									$ciudad->nombre = TRIM(($data['f013_descripcion']));	// Si se agrega utf8_decode() genera error
									// $ciudad->capital = '0';
									$ciudad->usuario_id = Yii::$app->user->id;
									$ciudad->fecha_creacion = date('Y-m-d H:i:s');
									$ciudad->activate = 1;
									$ciudad->id_departamento = $id_departamento;
									$ciudad->id_empresa = Yii::$app->user->identity->id_empresa;
									if(!$ciudad->save()){
										Yii::error("No se pudo guardar la ciudad: " . print_r($ciudad->getErrors(), true), "error", "application.controller.CiudadController");
										$transaction->rollback();
										foreach($ciudad->getErrors() AS $data_errores){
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
										'msg' => '<label>La ciudad con código <em><u>'.TRIM($data['f013_id_depto']).TRIM($data['f013_id']).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}
					}else{
						if($resp){
							$id_departamento = Departamento::findOne(['codigo' => TRIM($resp['f013_id_depto'])])->id_departamento;
							$valido = 1;
							if(TRIM($resp['f013_id_depto']) && !$id_departamento){
								$array_errores_archivo[] = 'El departamento código <em class = "text-danger"><u>'.TRIM($resp['f013_id_depto']).'</u></em> no existe en administremos. Se debe crear primero el departamento';
								$valido = 0;
							}

							if($valido == 1){
								$ciudad = new Ciudad();
								$ciudad->codigo = TRIM($resp['f013_id_depto']).TRIM($resp['f013_id']);
								$ciudad->indicativo = TRIM($resp['f013_indicativo'][0]);
								$ciudad->nombre = TRIM(($resp['f013_descripcion']));	// Si se agrega utf8_decode() genera error
								// $ciudad->capital = '0';
								$ciudad->usuario_id = Yii::$app->user->id;
								$ciudad->fecha_creacion = date('Y-m-d H:i:s');
								$ciudad->activate = 1;
								$ciudad->id_departamento = $id_departamento;
								$ciudad->id_empresa = Yii::$app->user->identity->id_empresa;
								if(!$ciudad->save()){
									Yii::error("No se pudo guardar la ciudad: " . print_r($ciudad->getErrors(), true), "error", "application.controller.CiudadController");
									$transaction->rollback();
									foreach($ciudad->getErrors() AS $data_errores){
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
										'msg' => '<label>La ciudad con código <em><u>'.TRIM($resp['f013_id_depto']).TRIM($resp['f013_id']).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>La ciudad con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_ciudad')).'</u></em> no fue encontrada.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_ciudad')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Las ciudades fueron importadas correctamente.</label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>La ciudad con código <em><u>'. TRIM(Yii::$app->request->post('codigo_ciudad')).'</u></em> fue importada correctamente.</label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió código para importar la ciudad</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.CiudadController");
            $transaction->rollback();
        }
	}
}
