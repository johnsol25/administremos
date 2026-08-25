<?php

namespace app\controllers;

use Yii;
use app\models\Frecuencia;
use app\models\FrecuenciaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\SistemaMedida;
use app\models\VariableControl;

/**
 * FrecuenciaController implements the CRUD actions for Frecuencia model.
 */
class FrecuenciaController extends Controller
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
     * Lists all Frecuencia models.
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

        $variable_control = VariableControl::find()
            ->where("activate=:activate", [":activate" => 1])
            // ->andWhere(['=','uso','A'])
			->orderBy('nombre ASC')
        ->All();
        $array_variable_control = [];
        foreach ($variable_control as $key => $value) {
            $array_variable_control[$value['id_variable_control']] = $value['nombre'];
        }


        $frecuencia = Frecuencia::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
        ->All();
        $array_frecuencia = [];$array_unidadmedida = [];
        foreach ($frecuencia as $key => $value) {
            $array_frecuencia[$value->id_sistema_medida][$value->id_frecuencia] = [
				'id_frecuencia' => $value->id_frecuencia,
				'nombre' => $value->nombre,
				'valor' => $value->valor,
			];
			$array_unidadmedida[$value->sistemaMedida->id_sistema_medida] = $value->sistemaMedida->nombre;
        }

        $sistema_medida = SistemaMedida::find()
            ->where("activate=:activate", [":activate" => 1])
            ->andWhere(['=','tipo','U'])
        ->All();
        $array_sistema_medida = [];
        foreach ($sistema_medida as $key => $value) {
            $array_sistema_medida[$value['id_sistema_medida']] = $value['nombre'];
        }

		$ponderacion = Frecuencia::find()
			->select('id_sistema_medida, ponderacion')
			->addselect(['frecuencia_min' => new \yii\db\Expression(" min(frecuencia.valor)")])
			->addselect(['frecuencia_max' => new \yii\db\Expression(" max(frecuencia.valor)")])
            ->where("id_empresa=:id_empresa AND ponderacion IS NOT NULL", [":id_empresa" => Yii::$app->user->identity->id_empresa])
			->groupBy('id_sistema_medida, ponderacion')
			->createCommand()
        ->queryAll();
		$array_ponderacion = [];
		foreach ($ponderacion as $key => $value) {
			$array_ponderacion[] = [
				'id_sistema_medida' => $value['id_sistema_medida'],
				'sistema_medida' => $array_sistema_medida[$value['id_sistema_medida']],
				'id_frecuencia_min' => Frecuencia::findOne(['id_sistema_medida' => $value['id_sistema_medida'], 'valor' =>$value['frecuencia_min']])->id_frecuencia,
				'min' => $value['frecuencia_min'],
				'id_frecuencia_max' => Frecuencia::findOne(['id_sistema_medida' => $value['id_sistema_medida'], 'valor' =>$value['frecuencia_max']])->id_frecuencia,
				'max' => $value['frecuencia_max'],
				'ponderacion' => $value['ponderacion'],
			];
		}

        $searchModel = new FrecuenciaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado frecuencias',
            'array_variable_control' => $array_variable_control,
            'array_sistema_medida' => $array_sistema_medida,
			'array_grupo_sistema_medida' => (new Consultas)->SistemasMedida(1),
			'array_unidadmedida' => $array_unidadmedida,
            'array_frecuencia' => $array_frecuencia,
            'array_ponderacion' => $array_ponderacion,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Frecuencia model.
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

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle frecuencia',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Frecuencia model.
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

            $model = new Frecuencia();
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_frecuencia]);
            }

			$variable_control = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				// ->andWhere(['=','uso','A'])
				->orderBy('nombre ASC')
			->All();
			$array_variable_control = [];
			$array_variable_control_unidad_medida = [];
			foreach ($variable_control as $key => $value) {
				$array_variable_control[$value['id_variable_control']] = $value['nombre'];
				$array_variable_control_unidad_medida[$value->id_variable_control] = $value->id_sistema_medida;
			}

            $sistema_medida = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andWhere(['=','tipo','U'])
            ->All();
            $array_sistema_medida = [];
            foreach ($sistema_medida as $key => $value) {
                $array_sistema_medida[$value['id_sistema_medida']] = $value['nombre'];
            }

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear frecuencia',
                'model' => $model,
                'array_variable_control' => $array_variable_control,
				'array_variable_control_unidad_medida' => $array_variable_control_unidad_medida,
                // 'array_sistema_medida' => (new Consultas)->SistemasMedida(1),
				'array_sistema_medida' => $array_sistema_medida,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Frecuencia model.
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
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_frecuencia]);
            }

			$variable_control = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				// ->andWhere(['=','uso','A'])
				->orderBy('nombre ASC')
			->All();
			$array_variable_control = [];
			$array_variable_control_unidad_medida = [];
			foreach ($variable_control as $key => $value) {
				$array_variable_control[$value['id_variable_control']] = $value['nombre'];
				$array_variable_control_unidad_medida[$value->id_variable_control] = $value->id_sistema_medida;
			}

            $sistema_medida = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andWhere(['=','tipo','U'])
            ->All();
            $array_sistema_medida = [];
            foreach ($sistema_medida as $key => $value) {
                $array_sistema_medida[$value['id_sistema_medida']] = $value['nombre'];
            }

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar frecuencia',
                'model' => $model,
				'array_variable_control' => $array_variable_control,
				'array_variable_control_unidad_medida' => $array_variable_control_unidad_medida,
                'array_sistema_medida' => $array_sistema_medida,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Frecuencia model.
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
     * Finds the Frecuencia model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Frecuencia the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Frecuencia::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        try{
            // Creación
            if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
                $model = Frecuencia::find()
                    ->where("codigo=:codigo", [":codigo" =>  Yii::$app->request->post('identificacion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }

            // Edicion
            if(Yii::$app->request->post('edicion')){
                $model = Frecuencia::find()
			->where("codigo=:codigo AND id_frecuencia<>:id_frecuencia", [":codigo" =>  Yii::$app->request->post('identificacion'), ':id_frecuencia' => Yii::$app->request->post('edicion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo busqueda frecuencias
    **/
    public function actionBusquedafrecuenciasajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			// echo "<pre>";print_r($_GET);

			// echo "<pre>";print_r((new Consultas)->busqueda_tareasxnombre($_GET['q']));
			// return $tareas['results'] = (new Consultas)->busqueda_tareasxnombre($_GET['q']);
			
			$frecuencias = Frecuencia::find()
				->select('id_frecuencia, nombre, valor, id_sistema_medida')
				->Where("nombre like ('%$_GET[q]%')")
			->All();
			$array_frecuencias = [];
			foreach($frecuencias AS $data){
				$array_frecuencias[$data->id_sistema_medida][$data->id_frecuencia] = [
					'id_frecuencia' => $data->id_frecuencia,
					'id_sistema_medida' => $data->id_sistema_medida,
					'nombre' => $data->nombre,
					'valor' => $data->valor,
				];
			}

			return $tareas['results'] = $array_frecuencias;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionPoderacionfrecuencia(){
        try{
			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post()){
				if(!Yii::$app->request->post('valor_frecuencia_min')){
					return json_encode(array('success' => 0, 'msg' => '<label>Se debe seleccionar la frecuencia mínima.</label>'));
				}

				if(!Yii::$app->request->post('valor_frecuencia_max')){
					return json_encode(array('success' => 0, 'msg' => '<label>error! Se debe seleccionar la frecuencia máxima.</label>'));
				}

				if(Yii::$app->request->post('valor_frecuencia_min') > Yii::$app->request->post('valor_frecuencia_max')){
					return json_encode(array('success' => 0, 'msg' => '<label>La frecuencia mínima debe ser menor a la frecuencia máxima seleccionada.</label>'));
				}

				if(!Yii::$app->request->post('ponderacion')){
					return json_encode(array('success' => 0, 'msg' => '<label>Se debe digitar el valor de ponderación.</label>'));
				}

				if(!is_numeric(Yii::$app->request->post('ponderacion'))){
					return json_encode(array('success' => 0, 'msg' => '<label>El valor de ponderación debe ser un número entero.</label>'));
				}

				Frecuencia::updateAll(['ponderacion' => Yii::$app->request->post('ponderacion')], 
				'id_sistema_medida = '.Yii::$app->request->post('id_sistema_medida').' AND valor BETWEEN '.Yii::$app->request->post('valor_frecuencia_min').' AND '.Yii::$app->request->post('valor_frecuencia_max'));

				return json_encode(array('success' => 1, 'msg' => '<label>La ponderación se realiza correctamente</label>'));
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió datos para realizar la ponderación</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
}
