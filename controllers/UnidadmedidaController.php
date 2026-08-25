<?php

namespace app\controllers;

use Yii;
use app\models\UnidadMedida;
use app\models\UnidadMedidaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\SistemaMedida;
use app\models\Users;
use app\models\Consultas;

/**
 * UnidadmedidaController implements the CRUD actions for UnidadMedida model.
 */
class UnidadmedidaController extends Controller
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
     * Lists all UnidadMedida models.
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

        $grupomedida = SistemaMedida::find()
            ->where("activate=:activate AND tipo = 'G'", [":activate" => 1])
            ->All();
        $array_grupomedida = [];
        foreach ($grupomedida as $key => $value) {
            $array_grupomedida[$value['id_sistema_medida']] = $value['nombre'];
        }

        $searchModel = new UnidadMedidaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado unidad medida',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'array_grupomedida' => $array_grupomedida,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single UnidadMedida model.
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

        $grupomedida = SistemaMedida::find()
            ->where("activate=:activate AND tipo = 'G'", [":activate" => 1])
            ->All();
        $array_grupomedida = [];
        foreach ($grupomedida as $key => $value) {
            $array_grupomedida[$value['id_sistema_medida']] = $value['nombre'];
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle unidad medida',           
            'model' => $this->findModel($id),
            'array_grupomedida' => $array_grupomedida,
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,

        ]);
    }

    /**
     * Creates a new UnidadMedida model.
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

            $model = new UnidadMedida();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_sistema_medida]);
            }

            $grupomedida = SistemaMedida::find()
                ->where("activate=:activate AND tipo = 'G'", [":activate" => 1])
                ->All();
            $array_grupomedida = [];
            foreach ($grupomedida as $key => $value) {
                $array_grupomedida[$value['id_sistema_medida']] = $value['nombre'];
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear unidad medida',
                'model' => $model,
                'array_grupomedida' => $array_grupomedida,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }

    }

    /**
     * Updates an existing UnidadMedida model.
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

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_sistema_medida]);
            }

            $grupomedida = SistemaMedida::find()
                ->where("activate=:activate AND tipo = 'G'", [":activate" => 1])
                ->All();
            $array_grupomedida = [];
            foreach ($grupomedida as $key => $value) {
                $array_grupomedida[$value['id_sistema_medida']] = $value['nombre'];
            }

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Unidad Medida',
                'model' => $model,
                'array_grupomedida' => $array_grupomedida,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing UnidadMedida model.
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

            $model = UnidadMedida::findOne(['id_sistema_medida' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado UnidadMedida: " . print_r($model->getErrors(), true), "error", "application.controller.UnidadMedidaController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the UnidadMedida model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UnidadMedida the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UnidadMedida::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = UnidadMedida::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa, 'tipo'=> 'U']);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
		
        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = UnidadMedida::findOne(['id_sistema_medida' => Yii::$app->request->post('edicion'), 'id_empresa' => Yii::$app->user->identity->id_empresa, 'tipo'=> 'U']);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
				$model = UnidadMedida::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa, 'tipo'=> 'U']);//echo "<pre>";print_r($model);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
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
// echo "<pre>";print_r(Yii::$app->request->post());// die;
			$array_errores_archivo = [];
			if(TRIM(Yii::$app->request->post('codigo_unidadmedida'))) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.UnidadMedidaController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('codigo_unidadmedida')) != '%' && UnidadMedida::findOne(['codigo' => TRIM(Yii::$app->request->post('codigo_unidadmedida'))])){
						return json_encode(array('success' => 0, 'msg' => '<label>El unidad medida con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_unidadmedida')).'</u></em> ya existe.</label>'));
						exit;
					}

					$id_area = 1;

					$parametros = "
						<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
						<p_cod>".TRIM(Yii::$app->request->post('codigo_unidadmedida'))."</p_cod>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'UNIDADESMEDIDA');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp);die;
					if($resp[0]){
						foreach($resp AS $data){
							if(UnidadMedida::findOne(['codigo' => TRIM($data['f101_id'])])){
								// echo "\n unidad medida = ";print_r($data['f101_id']);
							}else{
								$unidadmedida = new SistemaMedida();
								$unidadmedida->codigo = $data['f101_id'];
								$unidadmedida->nombre = TRIM(utf8_decode($data['f101_descripcion']));
								$unidadmedida->usuario_id = Yii::$app->user->id;
								$unidadmedida->fecha_creacion = str_replace('T', ' ', substr(TRIM($data['f101_ts']), 0 , 19));
								$unidadmedida->activate = $data['f101_ind_estado'];
								$unidadmedida->id_empresa = Yii::$app->user->identity->id_empresa;
								$unidadmedida->sistema_medida_padre_id = null;
								$unidadmedida->tipo = 'U';
								if(!$unidadmedida->save()){
									Yii::error("No se pudo guardar la unidad medida: " . print_r($unidadmedida->getErrors(), true), "error", "application.controller.UnidadMedidaController");
									$transaction->rollback();
									foreach($unidadmedida->getErrors() AS $data_errores){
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
										'msg' => '<label>La unidad medida con código <em><u>'. TRIM(Yii::$app->request->post('codigo_unidadmedida')).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}
					}else{
						if($resp){
							$unidadmedida = new SistemaMedida();
							$unidadmedida->codigo = $resp['f101_id'];
							$unidadmedida->nombre = TRIM(utf8_decode($resp['f101_descripcion']));
							$unidadmedida->usuario_id = Yii::$app->user->id;
							$unidadmedida->fecha_creacion = str_replace('T', ' ', substr(TRIM($resp['f101_ts']), 0 , 19));
							$unidadmedida->activate = $resp['f101_ind_estado'];
							$unidadmedida->id_empresa = Yii::$app->user->identity->id_empresa;
							$unidadmedida->sistema_medida_padre_id = null;
							$unidadmedida->tipo = 'U';
							if(!$unidadmedida->save()){
								Yii::error("No se pudo guardar la unidad medida: " . print_r($unidadmedida->getErrors(), true), "error", "application.controller.UnidadMedidaController");
								$transaction->rollback();
								foreach($unidadmedida->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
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
										'msg' => '<label>La unidad medida con código <em><u>'. TRIM(Yii::$app->request->post('codigo_unidadmedida')).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>La unidad medida con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_unidadmedida')).'</u></em> no fue encontrado.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_unidadmedida')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Las unidades medida fueron importados correctamente.<br/><span class="text-warning">Por favor asocie el grupo medida a las unidades importadas</span></label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>La unidad medida con código <em><u>'. TRIM(Yii::$app->request->post('codigo_unidadmedida')).'</u></em> fue importado correctamente.<br/><span class="text-warning">Por favor asocie el grupo medida a la unidad importada</span></label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió código para importar unidad medida</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.UnidadMedidaController");
            $transaction->rollback();
        }
	}
}
