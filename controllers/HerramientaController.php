<?php

namespace app\controllers;

use Yii;
use app\models\Herramienta;
use app\models\HerramientaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Parte;
use app\models\Area;

/**
 * HerramientaController implements the CRUD actions for Herramienta model.
 */
class HerramientaController extends Controller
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
     * Lists all Herramienta models.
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
		
        $searchModel = new HerramientaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Herramientas',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
			'array_grupoinventario' => (new Consultas)->GrupoInventario(1),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Herramienta model.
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

		$model = $this->findModel($id);
		$inventario = json_decode($this->actionInventario($model->id_parte), true);

		// Se obtiene id_parte_marca de la marcas
		$cantinventario = 0;
		foreach($model->parte->parteMarcas AS $datapartemarca){
			if($datapartemarca->activate == 1){
				$idpartemarca = $datapartemarca->id_parte_marca;
				$cantinventario+=$inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'];
			}
		}

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Herramienta',           
            'model' => $model,
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
            'cantinventario' => $cantinventario,
        ]);
    }

    /**
     * Creates a new Herramienta model.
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

            $model = new Herramienta();
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_herramienta]);
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Herramienta',
                'model' => $model,
				'array_grupoinventario' => (new Consultas)->GrupoInventario(1),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Herramienta model.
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
                return $this->redirect(['view', 'id' => $model->id_herramienta]);
            }

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Herramienta',
                'model' => $model,
				'array_grupoinventario' => (new Consultas)->GrupoInventario(1),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Herramienta model.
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
     * Finds the Herramienta model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Herramienta the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Herramienta::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

	public function actionPartesgrupoinventario(){
        try{
			if(Yii::$app->request->post('grupo_inventario')){
				$Partes = Parte::find()
					->where("activate=:activate AND grupo_inventario_id=:grupo_inventario_id", [":activate" => 1, "grupo_inventario_id" => Yii::$app->request->post('grupo_inventario')])
				->all();
				$array_partes = [];
				foreach ($Partes as $key => $value) {
					$array_partes[$value->attributes['id_parte']] = [
						'codigo' => $value->attributes['id_parte'],
						'nombre' => $value->attributes['referencia_inteligente'].' - '.$value->attributes['nombre'],
					];
				}
				return json_encode(array('success' => 1, 'msg' => $array_partes));
			}
			return json_encode(array('success' => 0, 'msg' => '<label>No se ha enviado grupo de inventario</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Herramienta::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }		
		
        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Herramienta::findOne(['id_herramienta' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Herramienta::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }

	/**
	** Consulta inventario para una parte como sus respectivas extensiones
	**/
    public function actionInventario($id_parte = null){
		try{
			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			$array_partes = [];

			if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
				// Validar disponibilidad WS infomante
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWS());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.ParteController");
					$array_partes['success'] = $resp->success;
					$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
					return json_encode($array_partes);
					exit();
				}
			}

			if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
				// Validar disponibilidad WS SIESA
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWSSIESA());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.ParteController");
					$array_partes['success'] = $resp->success;
					$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
					// return json_encode($array_partes);
					// exit();
				}
			}

			if(!$id_parte)
				$id_parte = Yii::$app->request->post('id_parte');

			$array_partes = (new Consultas)->inventarioInfomante($id_parte, 'bodegas_busqueda_herramientas');

			// echo "<pre>";print_r($array_partes);die;
			return json_encode($array_partes);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Se busca partes con sus extensiones mediante metodo ajax
     * @param string nombre parte
     * @return $array
     */
    public function actionBusquedaherramientaajax(){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			// echo "<pre>";print_r($_GET);die;
			$herramientas = Herramienta::find()
				->innerJoin('parte', 'parte.id_parte = herramienta.id_parte')
				->where("(herramienta.nombre like '%".$_GET['q']."%' OR referencia_inteligente like '%".$_GET['q']."%') AND herramienta.activate=:activate", [":activate" => 1])
				->orderBy('nombre')
			->All();
			$array = [];
			foreach ($herramientas as $key => $value) {
				$array[$value['id_herramienta']] = [
					'id_herramienta' => trim($value->id_herramienta),
					'nombre' => trim($value->nombre),
					'referencia_inteligente' => $value->parte->referencia_inteligente,
				];
			}

			// echo "<pre>";print_r($array);die;
			return $array;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo consultar la herramienta: " . print_r($e->getErrors(), true), "error", "application.controller.HerramientaController");
        }
    }
}
