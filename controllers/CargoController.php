<?php

namespace app\controllers;

use Yii;
use app\models\Cargo;
use app\models\CargoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Area;
use app\models\Empleado;
use app\models\HistorialBonoCargo;
use app\models\Novedad;

/**
 * CargoController implements the CRUD actions for Cargo model.
 */
class CargoController extends Controller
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
     * Lists all Cargo models.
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

        $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
        ->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
            $array_area[$value['id_area']] = $value['nombre'];
        }

        $searchModel = new CargoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado cargos',
            'array_area' => $array_area,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Cargo model.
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

        $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
            $array_area[$value['id_area']] = $value['nombre'];
        }

		$Cargo = Cargo::find()
			->where("activate=:activate", [":activate" => 1])
		->All();
		$array_cargos = [];
		foreach ($Cargo as $key => $value) {
			$array_cargos[$value['id_cargo']] = $value['nombre'];
		}

		$array_idcargos_reportan = [];
		$cargos_reportan = Cargo::find()
			->select('id_cargo')
			->where("cargo_padre_id=:id_cargo AND id_empresa=:id_empresa AND activate=:activate", [ ":id_cargo" => $id, ":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
		->All();
		foreach($cargos_reportan AS $idcargo){
			$array_idcargos_reportan[] = $idcargo->id_cargo;
		}

		$cantidad_personas_cargos_reportan = Cargo::find()
			->innerJoin('empleado_cargo', 'empleado_cargo.id_cargo = cargo.id_cargo')
			->where("cargo_padre_id=:id_cargo AND id_empresa=:id_empresa AND cargo.activate=:activate", [ ":id_cargo" => $id, ":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])				
		->count();

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle cargo',           
            'model' => $this->findModel($id),
            'array_area' => $array_area,
			'array_cargos' => $array_cargos,
			'cantidad_cargos_reportan' => count($array_idcargos_reportan),
			'cantidad_personas_cargos_reportan' => $cantidad_personas_cargos_reportan,
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Cargo model.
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

            $model = new Cargo();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

                if(!Yii::$app->request->post('Cargo')['valor_bono']){$model->valor_bono=0;
                }else{$model->$model->valor_bono=Yii::$app->request->post('Cargo')['valor_bono'];}

                if($model->save()){
					Cargo::updateAll(['taxonomia' => (new Consultas)->taxonomiaCargo($model->id_cargo)], 'id_cargo = '.$model->id_cargo);

                    HistorialBonoCargo::updateAll(['activate' => 0], 'id_cargo = '.$model->id_cargo);
                    $model_bono = new HistorialBonoCargo();
                    $model_bono->id_cargo = $model->id_cargo;
                    $model_bono->valor_bono = $model->valor_bono;
                    $model_bono->usuario_id = Yii::$app->user->id;
                    $model_bono->activate = 1;
                    $model_bono->fecha_creacion = Yii::$app->request->post('fecha_vigencia');
                    if(!$model_bono->save()){
                        Yii::error("No se pudo guardar el cargo: " . print_r($model_bono->getErrors(), true), "error", "application.controller.CargoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el valor del bono para el cargo'));
                        exit;
                    }

                    $transaction->commit();
                    // $Actualiza_clasificacion_padrinos=(new Consultas)->ConsultaClasificacionPadrinos();
                    $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                    shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');

                    return $this->redirect(['view', 'id' => $model->id_cargo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el cargo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear cargo',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $Area = Area::find()
                ->where("activate=:activate", [":activate" => 1])
                ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $lista_general_cargos = [];
            foreach ($Cargo as $key => $value) {
                $lista_general_cargos[$value['id_cargo']] = $value['nombre'];
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear cargo',
                'model' => $model,
                'array_area' => $array_area,
				'array_cargos' => $array_cargos,
				'lista_general_cargos' => $lista_general_cargos,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Cargo model.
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

            $model = $this->findModel($id);

			// Vigencia actual del vlr del bono guardado en la bd
			$fecha_vigencia = date('Y-m-d H:i:s');
			// echo "<pre>";print_r($model->historialBonoCargos);
			foreach($model->historialBonoCargos AS $datahistorial){
				// echo "<pre>";print_r($datahistorial);
				if($datahistorial->activate == 1){
					$fecha_vigencia = $datahistorial->fecha_creacion;
				}
			}

			// Fecha de la ultima novedad registrada en la bd de todos los empleados que tiene el cargo editado
			$fecha_ultima_novedad = Novedad::find()
				->select('fecha_fin')
				->innerJoin("empleado_cargo", "empleado_cargo.id_empleado = novedad.empleado_id AND empleado_cargo.id_cargo = $id")
				->where('novedad.activate=:activate',[':activate' => 1])
			->max('fecha_fin');

			if(!$fecha_ultima_novedad){
				$fecha_ultima_novedad = $fecha_vigencia;
			}

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if(!Yii::$app->request->post('Cargo')['valor_bono']){$model->valor_bono=0;
                }else{$model->valor_bono=Yii::$app->request->post('Cargo')['valor_bono'];}

                if($model->save()){
					Cargo::updateAll(['taxonomia' => (new Consultas)->taxonomiaCargo($model->id_cargo)], 'id_cargo = '.$model->id_cargo);

                    HistorialBonoCargo::updateAll(['activate' => 0], 'id_cargo = '.$model->id_cargo);

                    $model_bono = new HistorialBonoCargo();
                    $model_bono->id_cargo = $model->id_cargo;
                    $model_bono->valor_bono = $model->valor_bono;
                    $model_bono->usuario_id = Yii::$app->user->id;
                    $model_bono->activate = 1;
                    $model_bono->fecha_creacion = Yii::$app->request->post('fecha_vigencia');
                    if(!$model_bono->save()){
                        Yii::error("No se pudo guardar el cargo: " . print_r($model_bono->getErrors(), true), "error", "application.controller.CargoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el valor del bono para el cargo'));
                        exit;
                    }
                    $transaction->commit();
                    // $Actualiza_clasificacion_padrinos=(new Consultas)->ConsultaClasificacionPadrinos();
                    $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                    shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');
                    
                    return $this->redirect(['view', 'id' => $model->id_cargo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar el cargo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar cargo',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $Area = Area::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate AND id_cargo<>:id_cargo", [":activate" => 1, ':id_cargo' => $id])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }
			
            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $lista_general_cargos = [];
            foreach ($Cargo as $key => $value) {
                $lista_general_cargos[$value['id_cargo']] = $value['nombre'];
            }

			$array_idcargos_reportan = [];
			$cargos_reportan = Cargo::find()
				->select('id_cargo')
				->where("cargo_padre_id=:id_cargo AND id_empresa=:id_empresa AND activate=:activate", [ ":id_cargo" => $id, ":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			foreach($cargos_reportan AS $idcargo){
				$array_idcargos_reportan[] = $idcargo->id_cargo;
			}

			$cantidad_personas_cargos_reportan = Cargo::find()
				->innerJoin('empleado_cargo', 'empleado_cargo.id_cargo = cargo.id_cargo')
				->where("cargo_padre_id=:id_cargo AND id_empresa=:id_empresa AND cargo.activate=:activate", [ ":id_cargo" => $id, ":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])				
			->count();			

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar cargo',
                'model' => $model,
                'array_area' => $array_area,
                'array_cargos' => $array_cargos,
				'fecha_vigencia' => $fecha_vigencia,
				'fecha_ultima_novedad' => $fecha_ultima_novedad,
                'lista_general_cargos' => $lista_general_cargos,
				'cantidad_cargos_reportan' => count($array_idcargos_reportan),
				'cantidad_personas_cargos_reportan' => $cantidad_personas_cargos_reportan,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Cargo model.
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
     * Finds the Cargo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Cargo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Cargo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Cargo::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Cargo::findOne(['id_cargo' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Cargo::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }

	/**
	* Se carga informacion del arbol cargos
	**/
    public function actionArbolcargos(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbolCargos();
            if(empty($data)){
                $data = Array ([
                    'text' => 'No configurado', 
                    'icon' => 'glyphicon glyphicon-ban-circle',
                ]);
            }
            ob_start();
            echo json_encode($data);
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

    public function actionRevisarhijos(){
        try {
			if(Yii::$app->request->post('id_cargo')){
				$model = Cargo::findOne(['cargo_padre_id' => Yii::$app->request->post('id_cargo')]);
				if($model){
					return 1;
				}
				return 0;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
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
			if(TRIM(Yii::$app->request->post('codigo_cargo'))) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.CargoController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('codigo_cargo')) != '%' && Cargo::findOne(['codigo' => TRIM(Yii::$app->request->post('codigo_cargo'))])){
						return json_encode(array('success' => 0, 'msg' => '<label>El cargo con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_cargo')).'</u></em> ya existe.</label>'));
						exit;
					}

					$id_area = 2;

					$parametros = "
						<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
						<p_cod>".TRIM(Yii::$app->request->post('codigo_cargo'))."</p_cod>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'CARGOS');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp);die;
					if($resp[0]){
						foreach($resp AS $data){
							if(Cargo::findOne(['codigo' => TRIM($data['c0763_id'])])){
								// echo "\n Cargo existente = ";print_r($data['c0763_id']);
							}else{
								$cargo = new Cargo();
								$cargo->codigo = $data['c0763_id'];
								$cargo->nombre = TRIM(($data['c0763_descripcion']));	// Si se agrega utf8_decode() genera error
								$cargo->id_area = isset($data['c0763_id_area_organizacion'])?$data['c0763_id_area_organizacion']:$id_area;
								$cargo->usuario_id = Yii::$app->user->id;
								$cargo->fecha_creacion = str_replace('T', ' ', substr(TRIM($data['c0763_fecha_creacion']), 0 , 19));
								$cargo->activate = $data['c0763_ind_estado'];
								$cargo->responsable_ejecucion = 0;
								$cargo->id_empresa = Yii::$app->user->identity->id_empresa;
								if(!$cargo->save()){
									Yii::error("No se pudo guardar el cargo: " . print_r($cargo->getErrors(), true), "error", "application.controller.CargoController");
									$transaction->rollback();
									foreach($cargo->getErrors() AS $data_errores){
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
										'msg' => '<label>El cargo con código <em><u>'. TRIM(Yii::$app->request->post('codigo_cargo')).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}
					}else{
						if($resp){
							$cargo = new Cargo();
							$cargo->codigo = $resp['c0763_id'];
							$cargo->nombre = TRIM(($resp['c0763_descripcion']));	// Si se agrega utf8_decode() genera error
							$cargo->id_area = isset($resp['c0763_id_area_organizacion'])?$resp['c0763_id_area_organizacion']:$id_area;
							$cargo->usuario_id = Yii::$app->user->id;
							$cargo->fecha_creacion = str_replace('T', ' ', substr(TRIM($data['c0763_fecha_creacion']), 0 , 19));
							$cargo->activate = $resp['c0763_ind_estado'];
							$cargo->responsable_ejecucion = 0;
							$cargo->id_empresa = Yii::$app->user->identity->id_empresa;
							if(!$cargo->save()){
								Yii::error("No se pudo guardar el cargo: " . print_r($cargo->getErrors(), true), "error", "application.controller.CargoController");
								$transaction->rollback();
								foreach($cargo->getErrors() AS $data_errores){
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
										'msg' => '<label>El cargo con código <em><u>'. TRIM(Yii::$app->request->post('codigo_cargo')).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>El cargo con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_cargo')).'</u></em> no fue encontrado.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_cargo')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Los cargos fueron importados correctamente.</label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>El cargo con código <em><u>'. TRIM(Yii::$app->request->post('codigo_cargo')).'</u></em> fue importado correctamente.</label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió código para importar cargo</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.CargoController");
            $transaction->rollback();
        }
	}
}