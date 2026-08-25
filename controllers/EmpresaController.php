<?php

namespace app\controllers;

use Yii;
use app\models\Empresa;
use app\models\EmpresaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use yii\web\UploadedFile;
use app\models\TipoEmpresa;
use app\models\Empleado;
use app\models\VersionPesv;

/**
 * EmpresaController implements the CRUD actions for Empresa model.
 */
class EmpresaController extends Controller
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
     * Lists all Empresa models.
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

        $searchModel = new EmpresaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Empresas',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Empresa model.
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

        $lista_localidades=(new Consultas)->lista_localidades();

        $tipo_empresas = TipoEmpresa::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        $array_tipo_empresas = [];
        foreach ($tipo_empresas as $key => $value) {
            $array_tipo_empresas[$value->id_tipo_empresa] = $value['nombre'].' - '.$value['razon_encuesta'];
        }
        
        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Empresa',
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'model' => $this->findModel($id),
            'permisos' => $permisos,
            'lista_localidades' => $lista_localidades,
            'array_tipo_empresas' => $array_tipo_empresas,
        ]);
    }

    // /**
    //  * Creates a new Empresa model.
    //  * If creation is successful, the browser will be redirected to the 'view' page.
    //  * @return mixed
    //  */
    // public function actionCreate()
    // {
    //     try {
    //         $respuesta = $this->verificarAcceso();
    //         if($respuesta == 1){
    //             Yii::$app->user->logout();
    //             return $this->redirect(["site/login"]);
    //         }

    //        if($respuesta == 2){
    //             return $this->render('error', [
    //                 'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
    //                 'message' => Yii::$app->params['errores_sistema']['error_seccion'],
    //             ]);
    //         }

    //         //Se consulta id_modulo porque esta en otro controlador
    //         foreach (Yii::$app->user->identity->menu as $key => $value) {
    //             if($value['url'] == 'parametros')
    //                 $id_modulo = $key;
    //         }

    //         $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
    //         if(!$permisos){
    //             return $this->render('error', [
    //                 'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
    //                 'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
    //             ]);
    //         }

    //         $model = new Empresa();
    //         if ($model->load(Yii::$app->request->post())) {
    //             $transaction = Yii::$app->db->beginTransaction();
    //             if($model->save()){
    //                 $archivo = (isset($_FILES)) ? $_FILES : null;
    //                 // Se inserta logo de la empresa
    //                     // echo "<pre>";print_r($archivo);die;

    //                 if ($archivo['logo']['tmp_name']) {
    //                     $nombre_archivo = pathinfo($archivo['logo']['name'], PATHINFO_EXTENSION);
    //                     $model->logo = UploadedFile::getInstanceByName('logo');
    //                     $model->logo->saveAs(Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
    //                     $model->logo = $nombre_archivo;
    //                     $model->save();
    //                 }
    //                     $transaction->commit();
    //                     return $this->redirect(['view', 'id' => $model->id_empresa]);
    //             }else{
    //                 $transaction->rollback();
    //                 $respuesta_error = 'No se pudo crear la empresa. Contacte con el administrador';
    //                 Yii::error("No se pudo crear la empresa " . print_r($model->getErrors(), true), "error", "application.controller.empresaController");
    //                 return $this->render('error-transaction', [
    //                     'id_modulo' => $id_modulo,
    //                     'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Empresa',
    //                     'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
    //                     'message' => $respuesta_error,
    //                 ]);
    //             }
    //         }

    //         return $this->render('_form', [
    //             'id_modulo' => $id_modulo,
    //             'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Empresa',
    //             'model' => $model,
    //             'permisos' => $permisos,
    //         ]);
    //     } catch (Exception $e) {
    //         echo 'Excepción capturada: ',  $e->getMessage(), "\n";
    //     }
    // }

    /**
     * Updates an existing Empresa model.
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

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    // echo "<pre>";print_r(Yii::$app->request->post());die;

                    //Renombrar carpeta
                    $nombre_inicial='../web/img/imagen_cliente/'.Yii::$app->request->post('nombre_carpeta_actual');
                    $nombre_final='../web/img/imagen_cliente/'.$model['nombre'];

                    rename($nombre_inicial,$nombre_final);

                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta logo de la empresa
                        // echo "<pre>";print_r($archivo['logo']['tmp_name']);die;

                    // if ($archivo['logo']['tmp_name']) {
                    //     $nombre_archivo = $archivo['logo']['name'];
                    //     $model->logo = UploadedFile::getInstanceByName('logo');
                    //     $model->logo->saveAs('/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
                    //     $model->logo = $nombre_archivo;
                    //     $model->save();
                    // }
					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_empresa]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo editar la empresa. Contacte con el administrador';
                    Yii::error("No se pudo editar la empresa " . print_r($model->getErrors(), true), "error", "application.controller.empresaController");
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Empresa',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
            }

            $lista_localidades=(new Consultas)->lista_localidades();

            $tipo_empresas = TipoEmpresa::find()
                ->where("activate=:activate", [":activate" => 1])
            ->all();
            $array_tipo_empresas = [];
            foreach ($tipo_empresas as $key => $value) {
                $array_tipo_empresas[$value->id_tipo_empresa] = $value['nombre'].' - '.$value['razon_encuesta'];
            }

            $empleado = Empleado::find()
                ->where("id_empresa=:id_empresa AND activate=:activate", [":id_empresa" => $id, ":activate" => 1])
				->orderBy('nombre, apellido ASC')
            ->all();
            $array_empleados = [];
            foreach ($empleado as $key => $value) {
                $array_empleados[$value->id_empleado] = TRIM($value->nombre).' '.TRIM($value->apellido);
            }

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Empresa',
                'model' => $model,
                'permisos' => $permisos,
                'lista_localidades' => $lista_localidades,
                'array_tipo_empresas' => $array_tipo_empresas,
                'array_empleados' => $array_empleados,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Empresa model.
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
     * Finds the Empresa model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Empresa the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Empresa::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Empresa::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Empresa::findOne(['id_empresa' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Empresa::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }
}
