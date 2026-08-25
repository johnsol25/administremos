<?php

namespace app\controllers;

use Yii;
use app\models\FormularioAtributo;
use app\models\FormularioAtributoSearch;
use app\models\Formulario;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\OpcionFormularioAtributo;
use app\models\ElementoMenu;
use app\controllers\FuncionesController; 

/**
 * FormularioatributoController implements the CRUD actions for FormularioAtributo model.
 */
class FormularioatributoController extends Controller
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
     * Lists all FormularioAtributo models.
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

            $searchModel = new FormularioAtributoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado atributos formulario',
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single FormularioAtributo model.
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
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle atributo formulario',
                'model' => $this->findModel($id),
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Creates a new FormularioAtributo model.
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

            $model = new FormularioAtributo();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

				if(Yii::$app->params['tipo_letra'] == 'none')
					$model->nombre = $model->nombre;
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$model->nombre = mb_strtoupper($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$model->nombre = mb_strtolower($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$model->nombre = ucwords(mb_strtolower($model->nombre));

				if($model->url){
					$objetos = new FuncionesController();
					$model->nombre_tabladb = $objetos->obtenerNombretabladb($model->url);
				}

				if(Yii::$app->request->post('tablaempresa')){
					$objetos = new FuncionesController();
					$model->nombre_tabladb = Yii::$app->request->post('tablaempresa');
				}

                if($model->save()){
                    $opciones = explode(";", Yii::$app->request->post('opciones'));

					if($opciones[0]){
						foreach ($opciones as $key => $value) {
							$model_opciones = new OpcionFormularioAtributo();
							$model_opciones->id_formulario_atributo = $model->id_formulario_atributo;
							$model_opciones->nombre = $value;
							$model_opciones->usuario_id = Yii::$app->user->id;
							$model_opciones->fecha_creacion = date('Y-m-d H:i:s');
							$model_opciones->activate = 1;
							if(!$model_opciones->save()){
								Yii::error("No se pudo guardar la OpcionFormularioAtributo: " . print_r($model_opciones->getErrors(), true), "error", "application.controller.OpcionesParteAtributoController");
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la OpcionFormularioAtributo'));
								exit;
							}
						}
					}
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_formulario_atributo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Crear Formulario atributo. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear formulario atributo',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

			// Se obtiene lista tablas basicas sistema.
			$tablas_basicas = ElementoMenu::find()
				->select('elemento_menu.id_elemento, elemento_menu.nombre, elemento_menu.url, padre.nombre AS padre, padre.url AS url_padre')
				->innerJoin('elemento_menu AS padre', 'padre.id_elemento = elemento_menu.elemento_padre_id AND elemento_menu.elemento_padre_id <> 1')
				->where("elemento_menu.url IS NOT NULL AND elemento_menu.activate=:activate", [':activate' => 1])
				->andWhere(['<>','elemento_menu.url', 'tablaspropias'])
				->andWhere(['<>','elemento_menu.url', ''])
				->asArray()
			->All();
			$array_tablas_basicas = [];
			foreach($tablas_basicas AS $key => $data){
				if(Yii::$app->params['idelemento_tablabasica'][$data['id_elemento']]){
					$data['url'] = Yii::$app->params['idelemento_tablabasica'][$data['id_elemento']];
				}

				$array_tablas_basicas[$data['url']] = TRIM($data['padre']).' - '.TRIM($data['nombre']);
			}
			asort($array_tablas_basicas, SORT_STRING | SORT_FLAG_CASE);
			// echo "<pre>";print_r($array_tablas_basicas);die;

			// Se obtiene lista tablas empresa sistema.
			$tablas_empresa = Formulario::find()
				->innerJoin('campo_formulario AS cam_form', 'cam_form.id_formulario = formulario.id_formulario AND cam_form.activate = 1')
				->where("formulario.id_empresa=:id_empresa AND formulario.activate=:activate", [':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
			->All();
			// echo "<pre>";print_r($tablas_empresa);
			$array_tablas_empresa = [];$array_campos_tablas_empresa = [];
			foreach($tablas_empresa AS $keyformulario => $formulario){
				$array_tablas_empresa[strtolower('propia_'.str_replace(' ', '_', $formulario->nombre))] = TRIM($formulario->elementoPadre->nombre).' - '.TRIM($formulario->nombre);

				foreach($formulario->campoFormularios AS $keycampo => $campo){
					$array_campos_tablas_empresa[strtolower('propia_'.str_replace(' ', '_', $formulario->nombre))][$campo->nombre_campo] = TRIM($campo->nombre);
				}
			}

			asort($array_tablas_empresa, SORT_STRING | SORT_FLAG_CASE);
			// echo "<pre>";print_r($array_tablas_empresa);
			// echo "<pre>";print_r($array_campos_tablas_empresa);
			// die;

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear atributo formulario',
                'model' => $model,
                'permisos' => $permisos,
				'array_tablas_basicas' => $array_tablas_basicas,
				'array_tablas_empresa' => $array_tablas_empresa,
				'array_campos_tablas_empresa' => $array_campos_tablas_empresa,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing FormularioAtributo model.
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
			// echo "<pre>";print_r(Yii::$app->request->post());
            if ($model->load(Yii::$app->request->post())) {
			// echo "<pre>";print_r(str_replace(' ','',str_replace('//','',$model->campo_tabladb)));
				$model->campo_tabladb = str_replace(' ','',str_replace('//','',$model->campo_tabladb));

                $transaction = Yii::$app->db->beginTransaction();

				if(Yii::$app->params['tipo_letra'] == 'none')
					$model->nombre = $model->nombre;
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$model->nombre = mb_strtoupper($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$model->nombre = mb_strtolower($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$model->nombre = ucwords(mb_strtolower($model->nombre));

				if(TRIM($model->url)){
					$objetos = new FuncionesController();
					$model->nombre_tabladb = $objetos->obtenerNombretabladb($model->url);
				}

				if(Yii::$app->request->post('tablaempresa')){
					$model->nombre_tabladb = Yii::$app->request->post('tablaempresa');
				}

				if($model->campoFormularios && $model->activate == 0){
                    $respuesta_error = 'No se puede inactivar porque esta incluido en un formulario. Si desea hacerlo se debe retirar primero';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' -  Editar atributo formulario',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
					$transaction->rollback();
					exit();
				}

                if($model->save()){
                    $opciones = explode(";", strtoupper(trim(Yii::$app->request->post('opciones'),';')));

                    // Consultar opociones guardadas
                    $Opciones_guardadas = OpcionFormularioAtributo::find()
                        ->where("id_formulario_atributo=:id_formulario_atributo", [":id_formulario_atributo" => $model->id_formulario_atributo])
                        ->All();
                    $lista_opciones = [];
                    foreach ($Opciones_guardadas as $key => $value) {
                        $lista_opciones[] = strtoupper($value['nombre']);
                    }

                    foreach ($lista_opciones as $key => $value) {
                        $tareas = OpcionFormularioAtributo::updateAll(['activate' => 1], "nombre = upper('$value')");
                    }

                    $eliminar = array_diff($lista_opciones, $opciones);
                    $guardar = array_diff($opciones, $lista_opciones);
                    foreach ($eliminar as $key => $value) {
                        $tareas = OpcionFormularioAtributo::updateAll(['activate' => 0], "nombre = upper('$value')");
                    }

					$count = count($guardar ?? []);
					if($count>0){
						foreach ($guardar as $key => $value) {
							$model_opciones = new OpcionFormularioAtributo();
							$model_opciones->id_formulario_atributo = $model->id_formulario_atributo;
							$model_opciones->nombre = strtoupper($value);
							$model_opciones->usuario_id = Yii::$app->user->id;
							$model_opciones->fecha_creacion = date('Y-m-d H:i:s');
							$model_opciones->activate = 1;
							if(!$model_opciones->save()){
								Yii::error("No se pudo guardar OpcionFormularioAtributo: " . print_r($model_opciones->getErrors(), true), "error", "application.controller.OpcionesParteAtributoController");
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la OpcionFormularioAtributo'));
								exit;
							}
						}
					}

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_formulario_atributo]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo  Editar atributo formulario. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' -  Editar atributo formulario',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

			// Se obtiene lista tablas basicas sistema.
			$tablas_basicas = ElementoMenu::find()
				->select('elemento_menu.id_elemento, elemento_menu.nombre, elemento_menu.url, padre.nombre AS padre, padre.url AS url_padre')
				->innerJoin('elemento_menu AS padre', 'padre.id_elemento = elemento_menu.elemento_padre_id AND elemento_menu.elemento_padre_id <> 1')
				->where(" elemento_menu.activate=:activate", [':activate' => 1])
				->asArray()
			->All();
			$array_tablas_basicas = [];
			foreach($tablas_basicas AS $key => $data){
				if(Yii::$app->params['idelemento_tablabasica'][$data['id_elemento']]){
					$data['url'] = Yii::$app->params['idelemento_tablabasica'][$data['id_elemento']];
				}

				$array_tablas_basicas[$data['url']] = TRIM($data['padre']).' - '.TRIM($data['nombre']);
			}
			asort($array_tablas_basicas, SORT_STRING | SORT_FLAG_CASE);
			// echo "<pre>";print_r($array_tablas_basicas);die;

            $Opciones = OpcionFormularioAtributo::find()
                ->where("id_formulario_atributo=:id_formulario_atributo AND activate=:activate", [":id_formulario_atributo" => $model->id_formulario_atributo, ':activate' => 1])
                ->All();
            $lista_opciones = [];
            foreach ($Opciones as $key => $value) {
                $lista_opciones[] = $value['nombre'];
            }

			// Se obtiene lista tablas empresa sistema.
			$tablas_empresa = Formulario::find()
				->innerJoin('campo_formulario AS cam_form', 'cam_form.id_formulario = formulario.id_formulario AND cam_form.activate = 1')
				->where("formulario.id_empresa=:id_empresa AND formulario.activate=:activate", [':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
			->All();
			// echo "<pre>";print_r($tablas_empresa);
			$array_tablas_empresa = [];$array_campos_tablas_empresa = [];
			foreach($tablas_empresa AS $keyformulario => $formulario){
				$array_tablas_empresa[strtolower('propia_'.str_replace(' ', '_', $formulario->nombre))] = TRIM($formulario->elementoPadre->nombre).' - '.TRIM($formulario->nombre);

				foreach($formulario->campoFormularios AS $keycampo => $campo){
					$array_campos_tablas_empresa[strtolower('propia_'.str_replace(' ', '_', $formulario->nombre))][$campo->nombre_campo] = TRIM($campo->nombre);
				}
			}

			// asort($array_tablas_empresa, SORT_STRING | SORT_FLAG_CASE);
			// echo "<pre>";print_r($array_tablas_empresa);
			// echo "<pre>";print_r($array_campos_tablas_empresa);
			// die;

            $lista_opciones = implode(';', $lista_opciones );
            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar atributo formulario',
                'model' => $model,
                'opciones' => $lista_opciones,
                'permisos' => $permisos,
				'array_tablas_basicas' => $array_tablas_basicas,
				'array_campos_tablas_basicas' => json_decode($this->actionListacampostabla($model->url), true),
				'array_tablas_empresa' => $array_tablas_empresa,
				'array_campos_tablas_empresa' => $array_campos_tablas_empresa,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing FormularioAtributo model.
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
     * Finds the FormularioAtributo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return FormularioAtributo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FormularioAtributo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion')){
            $model = FormularioAtributo::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
    }   

    public function actionListacampostabla($url=null){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			if(!$url)
				$url = Yii::$app->request->post('url');

            if($url){
				$objetos = new FuncionesController();
				$campos = $objetos->obtenerCamposModelo($url);
				$tabla = $objetos->obtenerNombretabladb($url);

				if($campos){
					return json_encode(['success' => 1, 'tabla' => $tabla, 'msg' => $campos]);
				} else {
					return json_encode(['success' => 0, 'msg' =>  'Sin campos disponibles']);
				}
			}else{
				return json_encode(['success' => 0, 'msg' => '<label>No se envió tabla para consultar campos</label>']);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
}
