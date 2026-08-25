<?php

namespace app\controllers;

use Yii;
use app\models\IndicadorPesv;
use app\models\IndicadorPesvSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\SistemaMedida;
use app\models\Perfil;
use app\models\IndicadorPesvPerfil;
use app\models\ArbolUbicacionIndicador;

use app\models\ElementoMenu;

/**
 * IndicadorpesvController implements the CRUD actions for IndicadorPesv model.
 */
class IndicadorpesvController extends Controller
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
     * Lists all IndicadorPesv models.
     * @return mixed
     */
    public function actionIndex(){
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

            $elemento = ElementoMenu::find()
                ->where("activate=:activate AND elemento_padre_id=:elemento_padre_id", [":activate" => 1, ":elemento_padre_id" =>  Yii::$app->params['elemento_padre_indicadores']])
				->orderBy('orden')
			->All();
            $array_elemento = [];
            
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->nombre;

            }
            $elemento = ElementoMenu::find()
                ->leftjoin("elemento_menu as padre", "padre.id_elemento=elemento_menu.elemento_padre_id" )
                ->where("elemento_menu.activate=:activate", [":activate" => 1])
                ->andWhere(["IN", "elemento_menu.id_elemento", [461]])
            ->All();
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->nombre;

            }

            $searchModel = new IndicadorpesvSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Indicadores',
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'array_elemento' => $array_elemento,
                'permisos' => $permisos,
            ]);

        }catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }  
       
    }

    /**
     * Displays a single IndicadorPesv model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id){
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

            $elemento = ElementoMenu::find()
                ->where("activate=:activate AND elemento_padre_id=:elemento_padre_id", [":activate" => 1, ":elemento_padre_id" =>  Yii::$app->params['elemento_padre_indicadores']])
            ->All();
            $array_elemento = [];
            
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->nombre;

            }
            $elemento = ElementoMenu::find()
                ->leftjoin("elemento_menu as padre", "padre.id_elemento=elemento_menu.elemento_padre_id" )
                ->where("elemento_menu.activate=:activate", [":activate" => 1])
                ->andWhere(["IN", "elemento_menu.id_elemento", [72,73]])
                ->All();
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->elementoPadre->nombre." ".$value->nombre;

            }

            $unidad = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
                ->All();
            $array_unidad = [];
            foreach ($unidad as $key => $value) {
                $array_unidad[$value->id_sistema_medida] = $value->nombre;

            }
            $array_asociacionperfil = IndicadorPesvPerfil::find()
                ->andWhere(['id_indicador_pesv' => $id])
                ->andWhere(['activate'=>1])
            ->all();

			$ArbolUbicacionIndicador = ArbolUbicacionIndicador::find()
				->innerJoin('indicador_pesv', 'indicador_pesv.id_elemento = arbol_ubicacion_indicador.id_arbol_ubicacion_indicador AND indicador_pesv.id_indicador_pesv='.$id)
				->andWhere(['arbol_ubicacion_indicador.activate' => 1])
			->all();
			// echo "<pre>";print_r($ArbolUbicacionIndicador);die;
			$ubicacion_indicador = '';
			foreach ($ArbolUbicacionIndicador AS $key => $value) {
				$ubicacion_indicador = $value->nombre;
			}

            $model = $this->findModel($id);
			if($model->link){
				$model->link=md5($model->link);
			}

            return $this->render('view', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Indicador',           
                'model' => $model,
                'array_departamento' => $array_departamento,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'array_elemento' => $array_elemento,
                'array_unidad' => $array_unidad,
                'permisos' => $permisos,
                'ubicacion_indicador' => $ubicacion_indicador,
                'array_asociacionperfil' => $array_asociacionperfil,
            ]);

        }catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }  
    }

    /**
     * Creates a new IndicadorPesv model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate(){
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

            $model = new IndicadorPesv();
            // echo "<pre>";print_r(Yii::$app->request->post());

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

				$model->id_elemento = Yii::$app->request->post('id_ubicacion');
                if($model->save()){
                    if(Yii::$app->request->post('id_perfil')){
                        foreach(Yii::$app->request->post('id_perfil') AS $data){
                            $asociacion = new IndicadorPesvPerfil();
                            $asociacion->id_indicador_pesv = $model->id_indicador_pesv;
                            $asociacion->id_perfil = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion indicador pesv a perfil: " . print_r($asociacion->getErrors(), true), "error", "application.controller.IndicadorPesvController");
                                $transaction->rollback();
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_indicador_pesv]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el Indicador. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Indicador',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $elemento = ElementoMenu::find()
                ->where("activate=:activate AND elemento_padre_id=:elemento_padre_id", [":activate" => 1, ":elemento_padre_id" =>  Yii::$app->params['elemento_padre_indicadores']])
            ->All();
            $array_elemento = [];
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->nombre;

            }

            $elemento = ElementoMenu::find()
                ->leftjoin("elemento_menu as padre", "padre.id_elemento=elemento_menu.elemento_padre_id" )
                ->where("elemento_menu.activate=:activate", [":activate" => 1])
                ->andWhere(["IN", "elemento_menu.id_elemento", [72,73]])
                ->All();
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->elementoPadre->nombre." ".$value->nombre;

            }

            $unidad = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
                ->All();
            $array_unidad = [];
            foreach ($unidad as $key => $value) {
                $array_unidad[$value->id_sistema_medida] = $value->nombre;

            }

            $Perfil = Perfil::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_perfil = [];
            foreach ($Perfil as $key => $value) {
                $array_perfil[$value['id_perfil']] = $value['nombre'];
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Indicador',
                'model' => $model,
                'array_elemento' => $array_elemento,
                'array_unidad' => $array_unidad,
                'permisos' => $permisos,
                'array_perfil' => $array_perfil,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing IndicadorPesv model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id){
        // echo "<pre>";print_r($id);die;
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
            $link_or=$model->link;
            if(Yii::$app->request->post()){
				// echo "<pre>";print_r(Yii::$app->request->post());die;

                if ($model->load(Yii::$app->request->post())) {
                    $transaction = Yii::$app->db->beginTransaction();
                    if($id!=51){
                        $model->load(Yii::$app->request->post());
                    }else{
                        $model->usuario_id = Yii::$app->request->post('IndicadorPesv')['usuario_id'];
                        $model->fecha_creacion = Yii::$app->request->post('IndicadorPesv')['fecha_creacion'];
                        $model->activate = Yii::$app->request->post('IndicadorPesv')['activate'];

                        $model->load($model);
                    }
                    if($model->link==md5($link_or)){
                        $model->link=$link_or;
                    }

					$model->id_elemento = Yii::$app->request->post('id_ubicacion');
                    if($model->save()){
                        // IndicadorPesvPerfil::deleteAll('id_indicador_pesv = '.$model->id_indicador_pesv);

                        IndicadorPesvPerfil::updateAll(['activate' => 0], 'id_indicador_pesv = '.$model->id_indicador_pesv);
                        if(Yii::$app->request->post('id_perfil')){
                            foreach(Yii::$app->request->post('id_perfil') AS $data){
                                $asociacion = new IndicadorPesvPerfil();
                                $asociacion->id_indicador_pesv = $model->id_indicador_pesv;
                                $asociacion->id_perfil = $data;
                                $asociacion->usuario_id = Yii::$app->user->id;
                                $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                                $asociacion->activate = 1;
                                if(!$asociacion->save()){
                                    Yii::error("No se pudo crear asociacion indicador pesv a perfil: " . print_r($asociacion->getErrors(), true), "error", "application.controller.IndicadorPesvController");
                                    $transaction->rollback();
                                }
                            }
                        }

                        $transaction->commit();
                        return $this->redirect(['view', 'id' => $model->id_indicador_pesv]);
                    }else{
                        $transaction->rollback();
                        $respuesta_error = 'No se pudo Editar Indicador. Contacte con el administrador';
                        return $this->render('error-transaction', [
                            'id_modulo' => $id_modulo,
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Indicador',
                            'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                            'message' => $respuesta_error,
                        ]);
                    }
                }
            }

            $elemento = ElementoMenu::find()
                ->where("activate=:activate AND elemento_padre_id=:elemento_padre_id", [":activate" => 1, ":elemento_padre_id" => Yii::$app->params['elemento_padre_indicadores']])
				->orderBy('orden')
			->All();
            $array_elemento = [];
            foreach ($elemento as $key => $value) {
                $array_elemento[$value->id_elemento] = $value->nombre;
            }

            $elemento = ElementoMenu::find()
                ->leftjoin("elemento_menu as padre", "padre.id_elemento=elemento_menu.elemento_padre_id" )
                ->where("elemento_menu.activate=:activate", [":activate" => 1])
                ->andWhere(["IN", "elemento_menu.id_elemento", [461]])
            ->All();
            foreach ($elemento as $key => $value) {
				$array_elemento[$value->id_elemento] = $value->nombre;
            }

            $unidad = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad = [];
            foreach ($unidad as $key => $value) {
                $array_unidad[$value->id_sistema_medida] = $value->nombre;
            }

            $Perfil = Perfil::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_perfil = [];
            foreach ($Perfil as $key => $value) {
                $array_perfil[$value['id_perfil']] = $value['nombre'];
            }

            $IndicadorPesvPerfil = IndicadorPesvPerfil::find()
                ->andWhere(['id_indicador_pesv' => $id])
				->andWhere(['activate' => 1])
            ->all();
            $array_asociacionperfil = [];
            foreach ($IndicadorPesvPerfil as $key => $value) {
                $array_asociacionperfil[] = $value->id_perfil;
            }

			// Si existe link. Este se encripta
			if($model->link){
				$model->link=md5($model->link);
			}

			$ArbolUbicacionIndicador = ArbolUbicacionIndicador::find()
				->where('activate=:activate',[':activate' => 1])
			->all();
            $array_arbolubicacionindicador = [];
            foreach ($ArbolUbicacionIndicador as $key => $value) {
				$array_arbolubicacionindicador[$value->id_arbol_ubicacion_indicador] = $value->nombre;
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Indicador',
                'model' => $model,
                'array_elemento' => $array_elemento,
                'array_unidad' => $array_unidad,
                'permisos' => $permisos,
                'unidad_medida' => $model->unidad_medida,
                'array_asociacionperfil' => $array_asociacionperfil,
                'array_arbolubicacionindicador' => $array_arbolubicacionindicador,
                'array_perfil' => $array_perfil,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing IndicadorPesv model.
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

            $model = IndicadorPesv::findOne(['id_indicador_pesv' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del ciudad: " . print_r($model->getErrors(), true), "error", "application.controller.IndicadorpesvController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the IndicadorPesv model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return IndicadorPesv the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = IndicadorPesv::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        // echo "<pre>";print_r($_POST);die;
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = IndicadorPesv::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = IndicadorPesv::findOne(['id_indicador_pesv' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = IndicadorPesv::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
	}

	/**
	* Se carga informacion del arbol ubicaciones indicador
	**/
    public function actionConsultaarbolubicacionindicadores($idpadre=null){
        try {
// echo "<pre>";print_r(Yii::$app->request->get('idpadre'));die;
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbolUbicacionIndicadores(Yii::$app->request->get('idpadre'));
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

    public function actionConsultalistaubicacionesindicadores(){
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

			$transaction = Yii::$app->db->beginTransaction();
			$data = ((new Consultas)->taxonomiaUbicacionesIndicadores());
			// echo "<pre>";print_r($data);
			return json_encode(array('success' => 1, 'msg' => 'Exito al insertar el nodo de árbol ubicacion indicadores', 'data' => $data));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionGuardarubicacionindicador(){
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

            if(Yii::$app->request->post('nombre')) {
// echo "<pre>";print_r(Yii::$app->request->post()); die;
                $transaction = Yii::$app->db->beginTransaction();

				$orden = 8;
				if(Yii::$app->request->post('id')) {
					// Consultar que la ubicacion no tenga indicadores para permitir inactivar
					$indicadores_ubicacion = IndicadorPesv::findOne(['id_elemento' => Yii::$app->request->post('id')]);
// echo "<pre>";print_r($indicadores_ubicacion);
					if($indicadores_ubicacion && Yii::$app->request->post('estado') == 0){
						return json_encode(array('success' => 0, 'msg' => '<label>No se puede inactivar esta ubicación porque existe indicadores en ella. Para inactivarla primero quite todos los indicadores</label>'));
					}

					// Consultar que la ubicacion padre no tenga indicadores para permitir asociar hijos
					$indicadores_ubicacion_padre = IndicadorPesv::findOne(['id_elemento' => Yii::$app->request->post('id_padre')]);
// echo "<pre>";print_r($indicadores_ubicacion_padre);die;
					if($indicadores_ubicacion_padre){
						return json_encode(array('success' => 0, 'msg' => '<label>No se puede asociar esta ubicación a la ubicación padre porque existe indicadores en ella. Para realizar la asociación primero quite todos los indicadores de la ubicación padre</label>'));
					}

					$ubicacion = ArbolUbicacionIndicador::findOne(['id_arbol_ubicacion_indicador' => Yii::$app->request->post('id')]);

					// Si se elige como padre el mismo nodo. Se deja en padre actual.
					if(Yii::$app->request->post('id_padre') !== Yii::$app->request->post('id')){
						$padre = Yii::$app->request->post('id_padre');
					}else{
						$padre = $ubicacion->arbol_ubicacion_indicador_padre_id;
					}

					// Si padre viene en blanco
					if(!Yii::$app->request->post('id_padre')){
						$padre = null;
					}

					$ubicacion->nombre = Yii::$app->request->post('nombre');
					$ubicacion->arbol_ubicacion_indicador_padre_id = $padre;
					$ubicacion->activate = Yii::$app->request->post('estado');
					if(!$ubicacion->save()){
						// print_r($ubicacion->getErrors());
						Yii::error("No se pudo editar el nodo arbol ubicacion indicadores: " . print_r($ubicacion->getErrors(), true), "error", "application.controller.IndicadorPesvController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>Error al editar el nodo de árbol ubicacion indicadores</label>'));
						exit;
					}
				}else{
					$padre = Yii::$app->request->post('id_padre');
					// Si padre viene en blanco
					if(!Yii::$app->request->post('id_padre')){
						$padre = null;
					}

					$ubicacion = new ArbolUbicacionIndicador();
					$ubicacion->nombre = Yii::$app->request->post('nombre');
					$ubicacion->imagen = 'Indicadores1.png';
					$ubicacion->arbol_ubicacion_indicador_padre_id = $padre;
					$ubicacion->orden = $orden;
					$ubicacion->activate = Yii::$app->request->post('estado');
					$ubicacion->fecha_creacion = date('Y-m-d H:i:s');
					$ubicacion->usuario_id = Yii::$app->user->id;
					$ubicacion->default_system = 0;
					$ubicacion->id_empresa = Yii::$app->user->identity->id_empresa;
					if(!$ubicacion->save()){
						// print_r($ubicacion->getErrors());
						Yii::error("No se pudo guardar el nodo arbol ubicacion indicadores: " . print_r($ubicacion->getErrors(), true), "error", "application.controller.IndicadorPesvController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar el nodo de árbol ubicacion indicadores</label>'));
						exit;
					}
				}

                $transaction->commit();
                // Yii::$app->controller->refresh();
                return json_encode(array('success' => 1, 'msg' => '<label>Se creo la ubicacion indicadores correctamente</label>', 'id_arbol_ubicacion_indicador' => $ubicacion->id_arbol_ubicacion_indicador));
            }else{
				return json_encode(array('success' => 0, 'msg' => '<label>Error al crear la ubicación. No se envió información.</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEliminarubicacionindicador(){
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

            if(Yii::$app->request->post('id')) {
// echo "<pre>";print_r(Yii::$app->request->post()); // die;
                $transaction = Yii::$app->db->beginTransaction();

				// Consultar que la ubicacion no tenga indicadores para permitir eliminar
				$indicadores_ubicacion = IndicadorPesv::findOne(['id_elemento' => Yii::$app->request->post('id')]);
// echo "<pre>";print_r($indicadores_ubicacion);die;
				if($indicadores_ubicacion){
					return json_encode(array('success' => 0, 'msg' => '<label>No se puede eliminar esta ubicación porque existe indicadores en ella. Para eliminarla primero quite todos los indicadores</label>'));
				}

				$ubicacion_hijas = ArbolUbicacionIndicador::findOne(['arbol_ubicacion_indicador_padre_id' => Yii::$app->request->post('id')]);
// echo "<pre>";print_r($ubicacion_hijas);die;
				if($ubicacion_hijas){
					return json_encode(array('success' => 0, 'msg' => '<label>No se puede eliminar esta ubicación porque tiene ubicaciones hijas. Para eliminarla primero quitelas</label>'));
				}

				ArbolUbicacionIndicador::deleteAll('id_arbol_ubicacion_indicador = '.Yii::$app->request->post('id'));

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => '<label>Se eliminó la ubicacion indicadores correctamente</label>', 'id_arbol_ubicacion_indicador' => $ubicacion->id_arbol_ubicacion_indicador));
            }else{
				return json_encode(array('success' => 0, 'msg' => '<label>Error al eliminar la ubicación. No se envió información.</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
}