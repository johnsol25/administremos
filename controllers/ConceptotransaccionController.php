<?php

namespace app\controllers;

use Yii;
use app\models\ConceptoTransaccion;
use app\models\ConceptoTransaccionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use yii\web\UploadedFile;
use app\models\TipoTransaccion;
use app\models\ConceptoTransaccionTipoTransaccion;

/**
 * 
 Controller implements the CRUD actions for ConceptoTransaccion model.
 */
class ConceptotransaccionController extends Controller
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
     * Lists all ConceptoTransaccion models.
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

        $searchModel = new ConceptoTransaccionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Concepto Transacción',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single ConceptoTransaccion model.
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

		// Lista Tipo Transaccion
		$TipoTransaccion = TipoTransaccion::find()
			->andWhere(['activate' => 1, 'uso' => 'PARTE'])
			->orderBy('nombre')
		->all();
		$array_tipo_transaccion = [];
		foreach ($TipoTransaccion as $key => $value) {
			$array_tipo_transaccion[$value->id_tipo_transaccion] = $value->nombre;
		}

		// Consultas tipo de transacciones asociadas
		$array_asociaciones = ConceptoTransaccionTipoTransaccion::find()
			->andWhere(['id_concepto_transaccion' => $id])
		->all();


        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Concepto Transacción',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
			'array_tipo_transaccion' => $array_tipo_transaccion,
			'array_asociaciones' => $array_asociaciones,
        ]);
    }

    /**
     * Creates a new ConceptoTransaccion model.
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

            $model = new ConceptoTransaccion();
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); // die('---');
				if($model->save()){
					if(!Yii::$app->request->post('tipo_transaccion')){
						Yii::error("Se debe enviar tipo de transacciones: ", "error", "application.controller.ConceptoTransaccionController");
						$transaction->rollback();
						die('Error! Se debe enviar tipo de transacciones');
					}
				
					if(Yii::$app->request->post('tipo_transaccion')){
						foreach(Yii::$app->request->post('tipo_transaccion') AS $data){
							$asociacion = new ConceptoTransaccionTipoTransaccion();
							$asociacion->id_concepto_transaccion = $model->id_concepto_transaccion;
							$asociacion->id_tipo_transaccion = $data;
							$asociacion->usuario_id = Yii::$app->user->id;
							$asociacion->fecha_creacion = date('Y-m-d H:i:s');
							$asociacion->activate = 1;
							if(!$asociacion->save()){
								Yii::error("No se pudo crear asociacion concepto a tipo transaccion: " . print_r($asociacion->getErrors(), true), "error", "application.controller.ConceptoTransaccionController");
								$transaction->rollback();
							}
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_concepto_transaccion]);
				}else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Crear Concepto Transacción. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Concepto Transacción',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

			// Lista Tipo Transaccion
            $TipoTransaccion = TipoTransaccion::find()
                ->andWhere(['activate' => 1, 'uso' => 'PARTE'])
                ->orderBy('nombre')
            ->all();
            $array_tipo_transaccion = [];
            foreach ($TipoTransaccion as $key => $value) {
				$array_tipo_transaccion[$value->id_tipo_transaccion] = $value->nombre;
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Concepto Transacción',
                'model' => $model,
                'permisos' => $permisos,
				'array_tipo_transaccion' => $array_tipo_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing ConceptoTransaccion model.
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
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				if($model->save()){
					$count = count(Yii::$app->request->post('tipo_transaccion') ?? []);
					if($count == 0){
						Yii::error("Se debe envió tipo de transacciones: ", "error", "application.controller.ConceptoTransaccionController");
						$transaction->rollback();
					}

					ConceptoTransaccionTipoTransaccion::deleteAll('id_concepto_transaccion=:id_concepto_transaccion', [':id_concepto_transaccion' => $model->id_concepto_transaccion]);
					foreach(Yii::$app->request->post('tipo_transaccion') AS $data){
                        $asociacion = new ConceptoTransaccionTipoTransaccion();
                        $asociacion->id_concepto_transaccion = $model->id_concepto_transaccion;
                        $asociacion->id_tipo_transaccion = $data;
                        $asociacion->usuario_id = Yii::$app->user->id;
                        $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion->activate = 1;
                        if(!$asociacion->save()){
                            Yii::error("No se pudo crear asociacion concepto a tipo transaccion: " . print_r($asociacion->getErrors(), true), "error", "application.controller.ConceptoTransaccionController");
                            $transaction->rollback();
                        }
					}
					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_concepto_transaccion]);
				}else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Editar Concepto Transacción. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Concepto Transacción',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

			// Lista Tipo Transaccion
            $TipoTransaccion = TipoTransaccion::find()
                ->andWhere(['activate' => 1, 'uso' => 'PARTE'])
                ->orderBy('nombre')
            ->all();
            $array_tipo_transaccion = [];
            foreach ($TipoTransaccion as $key => $value) {
				$array_tipo_transaccion[$value->id_tipo_transaccion] = $value->nombre;
            }

			// Consultas tipo de transacciones asociadas
            $asociaciones = ConceptoTransaccionTipoTransaccion::find()
                ->andWhere(['id_concepto_transaccion' => $id])
            ->all();
			$array_asociaciones = [];
			foreach($asociaciones AS $data){
				$array_asociaciones[] = $data->id_tipo_transaccion;
			}

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Concepto Transacción',
                'model' => $model,
                'permisos' => $permisos,
				'array_tipo_transaccion' => $array_tipo_transaccion,
				'array_asociaciones' => $array_asociaciones,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing ConceptoTransaccion model.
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
     * Finds the ConceptoTransaccion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ConceptoTransaccion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ConceptoTransaccion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = ConceptoTransaccion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = ConceptoTransaccion::findOne(['id_concepto_transaccion' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = ConceptoTransaccion::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }


    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }    
}


