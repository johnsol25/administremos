<?php

namespace app\controllers;

use Yii;
use app\models\ClasificacionConfiabilidadRrhh;
use app\models\ClasificacionConfiabilidadRrhhSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;

use app\models\ClasificacionEtapaCompetencia;
use app\models\ClasificacionResultadoEsperado;
use app\models\SistemaMedida;
use app\models\ClasConfRrhhCargo;
use app\models\Cargo;
use app\models\Area;
use app\models\Tematica;


/**
 * ClasificacionconfiabilidadrrhhController implements the CRUD actions for ClasificacionConfiabilidadRrhh model.
 */
class ClasificacionconfiabilidadrrhhController extends Controller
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
     * Lists all ClasificacionConfiabilidadRrhh models.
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

            $Clasificacion_etapa = ClasificacionEtapaCompetencia::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_etapa = [];
            foreach ($Clasificacion_etapa as $key => $value) {
                $array_clas_etapa[$value['id_clas_etap_comp']] = $value['descripcion'];
            }

            $Clasificacion_resultado = ClasificacionResultadoEsperado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_resultado = [];
            foreach ($Clasificacion_resultado as $key => $value) {
                $array_clas_resultado[$value['id_clas_resu_espe']] = $value['descripcion'];
            }

            $Sistema_medida = SistemaMedida::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad_medida = [];
            foreach ($Sistema_medida as $key => $value) {
                $array_unidad_medida[$value['id_sistema_medida']] = $value['nombre'];
            }

            $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $searchModel = new ClasificacionConfiabilidadRrhhSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado calificaciones confiabilidad',
                'array_clas_etapa' => $array_clas_etapa,
                'array_clas_resultado' => $array_clas_resultado,
                'array_unidad_medida' => $array_unidad_medida,
                'array_area' => $array_area,

                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single ClasificacionConfiabilidadRrhh model.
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

            $Clasificacion_etapa = ClasificacionEtapaCompetencia::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_etapa = [];
            foreach ($Clasificacion_etapa as $key => $value) {
                $array_clas_etapa[$value['id_clas_etap_comp']] = $value['descripcion'];
            }

            $Clasificacion_resultado = ClasificacionResultadoEsperado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_resultado = [];
            foreach ($Clasificacion_resultado as $key => $value) {
                $array_clas_resultado[$value['id_clas_resu_espe']] = $value['descripcion'];
            }

            $Sistema_medida = SistemaMedida::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad_medida = [];
            foreach ($Sistema_medida as $key => $value) {
                $array_unidad_medida[$value['id_sistema_medida']] = $value['nombre'];
            }


            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $array_asociacioncargo = ClasConfRrhhCargo::find()
                ->andWhere(['id_clas_conf_rrhh' => $id])
                ->andWhere(['activate'=>1])
                ->andWhere(['lider_servicio'=>0])
            ->all();

             $array_asociacioncargolider = ClasConfRrhhCargo::find()
                ->andWhere(['id_clas_conf_rrhh' => $id])
                ->andWhere(['activate'=>1])
                ->andWhere(['lider_servicio'=>1])
            ->all();

             $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }
            

            return $this->render('view', [
                'model' => $this->findModel($id),
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle calificación confiabilidad',
                'array_clas_etapa' => $array_clas_etapa,
                'array_clas_resultado' => $array_clas_resultado,
                'array_unidad_medida' => $array_unidad_medida,
                'array_asociacioncargo' => $array_asociacioncargo,
                'array_asociacioncargolider' => $array_asociacioncargolider,
                'array_area' => $array_area,

            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Creates a new ClasificacionConfiabilidadRrhh model.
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

            $Clasificacion_etapa = ClasificacionEtapaCompetencia::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_etapa = [];
            foreach ($Clasificacion_etapa as $key => $value) {
                $array_clas_etapa[$value['id_clas_etap_comp']] = $value['descripcion'];
            }

            $Clasificacion_resultado = ClasificacionResultadoEsperado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_resultado = [];
            foreach ($Clasificacion_resultado as $key => $value) {
                $array_clas_resultado[$value['id_clas_resu_espe']] = $value['descripcion'];
            }

            $Sistema_medida = SistemaMedida::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad_medida = [];
            foreach ($Sistema_medida as $key => $value) {
                $array_unidad_medida[$value['id_sistema_medida']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

             $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $model = new ClasificacionConfiabilidadRrhh();

            //Inserción de datos que llegan por post en la base de datos
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    //INSEERCIÓN DE DATOS QUE LLEGAN EN POST
                    if(Yii::$app->request->post('id_cargo')){
                        foreach(Yii::$app->request->post('id_cargo') AS $data){
                            $asociacion = new ClasConfRrhhCargo();
                            $asociacion->id_clas_conf_rrhh = $model->id_clas_conf_rrhh;
                            $asociacion->id_cargo = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            $asociacion->lider_servicio = 0;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion cargo clasificacion confiabilidad cargos permitidos: " . print_r($asociacion->getErrors(), true), "error", "application.controller.EmpleadoController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la asociacion cargo calificación confiabilidad cargos permitidos:'));
                                exit;
                            }
                        }
                    }
                    
                    if(Yii::$app->request->post('lider_servicio')){
                        foreach(Yii::$app->request->post('lider_servicio') AS $data){
                            $asociacion2 = new ClasConfRrhhCargo();
                            $asociacion2->id_clas_conf_rrhh = $model->id_clas_conf_rrhh;
                            $asociacion2->id_cargo = $data;
                            $asociacion2->usuario_id = Yii::$app->user->id;
                            $asociacion2->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion2->activate = 1;
                            $asociacion2->lider_servicio = 1;
                            if(!$asociacion2->save()){
                                Yii::error("No se pudo crear asociacion cargo calificación confiabilidad cargos líderes: " . print_r($asociacion2->getErrors(), true), "error", "application.controller.EmpleadoController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la asociacion cargo calificación confiabilidad cargos líderes:'));
                                exit;
                            }
                        }
                    }

                    
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_clas_conf_rrhh]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo Crear calificación confiabilidad. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear calificación confiabilidad',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            } 

            return $this->render('_form', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear calificación confiabilidad',
                'permisos' => $permisos,
                'array_clas_etapa' => $array_clas_etapa,
                'array_clas_resultado' => $array_clas_resultado,
                'array_unidad_medida' => $array_unidad_medida,
                'array_cargos' => $array_cargos,
                'array_area' => $array_area,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing ClasificacionConfiabilidadRrhh model.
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

            $Clasificacion_etapa = ClasificacionEtapaCompetencia::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_etapa = [];
            foreach ($Clasificacion_etapa as $key => $value) {
                $array_clas_etapa[$value['id_clas_etap_comp']] = $value['descripcion'];
            }

            $Clasificacion_resultado = ClasificacionResultadoEsperado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clas_resultado = [];
            foreach ($Clasificacion_resultado as $key => $value) {
                $array_clas_resultado[$value['id_clas_resu_espe']] = $value['descripcion'];
            }

            $Sistema_medida = SistemaMedida::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad_medida = [];
            foreach ($Sistema_medida as $key => $value) {
                $array_unidad_medida[$value['id_sistema_medida']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Clasificacioncargo = ClasConfRrhhCargo::find()
                ->andWhere(['id_clas_conf_rrhh' => $id])
                ->andWhere(['activate'=>1])
                ->andWhere(['lider_servicio'=>0])
            ->all();
            
            $array_asociacioncargo = [];
            foreach ($Clasificacioncargo as $key => $value) {
                $array_asociacioncargo[] = $value->id_cargo;
            }

            $ClasificacioncargoLider = ClasConfRrhhCargo::find()
                ->andWhere(['id_clas_conf_rrhh' => $id])
                ->andWhere(['activate'=>1])
                ->andWhere(['lider_servicio'=>1])
            ->all();
            
            $array_asociacioncargoLider = [];
            foreach ($ClasificacioncargoLider as $key => $value) {
                $array_asociacioncargoLider[] = $value->id_cargo;
            }

            $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $model = $this->findModel($id);

            //Inserción de datos que llegan por post en la base de datos
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    //INSEERCIÓN DE DATOS QUE LLEGAN EN POST
                    
                    ClasConfRrhhCargo::deleteAll('id_clas_conf_rrhh = '.$model->id_clas_conf_rrhh);

                    if(Yii::$app->request->post('id_cargo')){
                        foreach(Yii::$app->request->post('id_cargo') AS $data){
                            $asociacion = new ClasConfRrhhCargo();
                            $asociacion->id_clas_conf_rrhh = $model->id_clas_conf_rrhh;
                            $asociacion->id_cargo = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            $asociacion->lider_servicio = 0;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion cargo calificación confiabilidad: " . print_r($asociacion->getErrors(), true), "error", "application.controller.ClasificacionconfiabilidadController");
                                $transaction->rollback();
                            }
                        }
                    }

                    if(Yii::$app->request->post('lider_servicio')){
                        foreach(Yii::$app->request->post('lider_servicio') AS $data){
                            $asociacion = new ClasConfRrhhCargo();
                            $asociacion->id_clas_conf_rrhh = $model->id_clas_conf_rrhh;
                            $asociacion->id_cargo = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            $asociacion->lider_servicio = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion cargo calificación confiabilidad: " . print_r($asociacion->getErrors(), true), "error", "application.controller.ClasificacionconfiabilidadrrhhController");
                                $transaction->rollback();
                            }
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_clas_conf_rrhh]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo  Editar calificación confiabilidad. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' -  Editar calificación confiabilidad',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            return $this->render('_form', [
                    'id_modulo' => $id_modulo,
                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar calificación confiabilidad',
                    'model' => $model,
                    'permisos' => $permisos,
                     'array_clas_etapa' => $array_clas_etapa,
                    'array_clas_resultado' => $array_clas_resultado,
                    'array_unidad_medida' => $array_unidad_medida,
                    'array_cargos' => $array_cargos,
                    'array_asociacioncargo' => $array_asociacioncargo,
                    'array_asociacioncargoLider' => $array_asociacioncargoLider,
                    'array_area' => $array_area,

            ]);
            
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }    
    }

    /**
     * Deletes an existing ClasificacionConfiabilidadRrhh model.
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
     * Finds the ClasificacionConfiabilidadRrhh model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ClasificacionConfiabilidadRrhh the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ClasificacionConfiabilidadRrhh::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = ClasificacionConfiabilidadRrhh::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = ClasificacionConfiabilidadRrhh::findOne(['id_clas_conf_rrhh' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = ClasificacionConfiabilidadRrhh::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
