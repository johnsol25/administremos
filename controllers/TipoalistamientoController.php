<?php

namespace app\controllers;

use Yii;
use app\models\TipoAlistamiento;
use app\models\TipoAlistamientoSearch;
use app\models\TipoAlistamientoCampo;

use app\models\Revision;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\Marca;
use app\models\Campo;
use app\models\ElementoMenuCampo;
use app\models\Opcion;
use yii\web\UploadedFile;

/**
 * TipoAlistamientoController implements the CRUD actions for TipoAlistamiento model.
 */
class TipoalistamientoController extends Controller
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
     * Lists all TipoAlistamiento models.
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

		$params = Yii::$app->request->queryParams;
		$params['is_tipo_instrumento'] = '0';

        $searchModel = new TipoAlistamientoSearch();
        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Tipo Inspección',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single TipoAlistamiento model.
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

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Tipo Inspección',
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new TipoAlistamiento model.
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

			$model = new TipoAlistamiento();
			if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

				$carpeta = '';$id_elemento = null;
				switch ($model->clase) {
					case 'INSPECCIÓN BIMESTRAL':
						$carpeta = 'bimestral';
						$id_elemento = 425;
						break;
					case 'INSPECCIÓN PERIODICA':
						$carpeta = 'periodica';
						$id_elemento = 115;
						break;
					case 'INSPECCIÓN SUPERFICIAL':
						$carpeta = 'alistamiento_superficial';
						$id_elemento = 338;
						break;
					case 'REVISION PREOPERACIONAL':
						$carpeta = 'preoperacional';
						$id_elemento = 36;
						break;
					case 'REVISION RUTAS':
						$carpeta = 'rutas';
						$id_elemento = 98;
						break;
				}

				$folderPath = '../web/img/imagen_cliente/'.TRIM(Yii::$app->user->identity->empresa).'/'.$carpeta;				
				// Verificar si la carpeta existe
				if (!is_dir($folderPath)) {
					Yii::error("No se pudo crear el tipo inspección. No existe la carpeta para guardar las imagenes " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
					$respuesta_error = 'No se pudo crear el tipo inspección. No existe la carpeta <u><em>'.$carpeta.'<em></u> para almacenar las imagenes. Contacte con el administrador';
					return $this->render('error-transaction', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Revisión',
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => $respuesta_error,
					]);
				}

				$model->id_marca = 0; // Marca::findOne(['activate' => 1])->id_marca;
				$model->fecha_creacion = date('Y-m-d H:i:s');
// echo "<pre>";print_r(Yii::$app->request->post());
// echo "<pre>";print_r($model);
// echo "<pre>";print_r($_FILES);
// die;
				if($model->save()){
					$model_revision = new Revision();
					$model_revision->codigo = $model->codigo;
					$model_revision->nombre = $model->nombre;
					$model_revision->id_tipo_alistamiento = $model->id_tipo_alistamiento;
					$model_revision->usuario_id = $model->usuario_id;
					$model_revision->fecha_creacion = $model->fecha_creacion;
					$model_revision->activate = $model->activate;
					if($model_revision->save()){
						if(Yii::$app->request->post('campo')){
							foreach(Yii::$app->request->post('campo') AS $key => $idcampo){
								$model_tipo_alistamiento_campo = new TipoAlistamientoCampo();
								$model_tipo_alistamiento_campo->id_tipo_alistamiento = $model->id_tipo_alistamiento;
								$model_tipo_alistamiento_campo->id_campo = $idcampo;
								$model_tipo_alistamiento_campo->usuario_id = $model->usuario_id;
								$model_tipo_alistamiento_campo->fecha_creacion = $model->fecha_creacion;
								$model_tipo_alistamiento_campo->activate = $model->activate;
								if(!$model_tipo_alistamiento_campo->save()){
									$transaction->rollback();
									// echo "<pre>";print_r($model_revision->getErrors());die;
									Yii::error("No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
									$respuesta_error = 'No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección. Contacte con el administrador';
									return $this->render('error-transaction', [
										'id_modulo' => $id_modulo,
										'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear TipoAlistamientoCampo',
										'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
										'message' => $respuesta_error,
									]);
								}else{
									$model_elemento_menu_campo = new ElementoMenuCampo();
									$model_elemento_menu_campo->id_campo = $idcampo;
									$model_elemento_menu_campo->id_elemento = $id_elemento;
									$model_elemento_menu_campo->obligatorio = 1;
									$model_elemento_menu_campo->cell_bootstrap = 12;
									$model_elemento_menu_campo->salto = 'S';
									$model_elemento_menu_campo->visible = 1;
									$model_elemento_menu_campo->orden = ($key+1);
									$model_elemento_menu_campo->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
									$model_elemento_menu_campo->fecha_creacion = $model->fecha_creacion;
									$model_elemento_menu_campo->activate = $model->activate;
									$model_elemento_menu_campo->usuario_id = $model->usuario_id;
									$model_elemento_menu_campo->id_definicion_prueba = null;
									if(!$model_elemento_menu_campo->save()){
										$transaction->rollback();
										// echo "<pre>";print_r($model_elemento_menu_campo->getErrors());die;
										Yii::error("No se pudo crear el tipo inspección. Error al crear los campos del ElementoMenuCampo " . print_r($model_elemento_menu_campo->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
										$respuesta_error = 'No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección. Contacte con el administrador';
										return $this->render('error-transaction', [
											'id_modulo' => $id_modulo,
											'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear TipoAlistamientoCampo',
											'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
											'message' => $respuesta_error,
										]);
									}
								}
							}
						}

						$transaction->commit();

						$imagenesSubidas = [];$imagenesEliminadas = [];
						if($_FILES['imagen1']['name']){
							$nombre_archivo = $carpeta.'/'.'Img1-'.$model->id_tipo_alistamiento.'_'.$_FILES['imagen1']['name'];
							$model->imagen1 = UploadedFile::getInstanceByName('imagen1');
							$rutaGuardada = '../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo;
							$model->imagen1->saveAs($rutaGuardada);
							$model->imagen1 = $nombre_archivo;
							$model->save();
							$imagenesSubidas['imagen1'] = $rutaGuardada;
						}

						if($_FILES['imagen2']['name']){
							$nombre_archivo = $carpeta.'/'.'Img2-'.$model->id_tipo_alistamiento.'_'.$_FILES['imagen2']['name'];
							$model->imagen2 = UploadedFile::getInstanceByName('imagen2');
							$model->imagen2->saveAs('../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
							$model->imagen2->saveAs($rutaGuardada);
							$model->imagen2 = $nombre_archivo;
							$model->save();
							$imagenesSubidas['imagen2'] = $rutaGuardada;
						}

						if($model->clase == 'REVISION PREOPERACIONAL'){
							$objetos = new FuncionesController();
							$objetos->tipo_alistamiento_firestore($model, $imagenesSubidas, $imagenesEliminadas);
						}

						return $this->redirect(['view', 'id' => $model->id_tipo_alistamiento]);
					}else{
						$transaction->rollback();
						// echo "<pre>";print_r($model_revision->getErrors());die;
						Yii::error("No se pudo crear el tipo inspección. Error al crear la revision " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
						$respuesta_error = 'No se pudo crear el tipo inspección. Error al crear la revision. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Revisión',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}
				}else{
                    $transaction->rollback();
					// echo "<pre>";print_r($model->getErrors());die;
                    Yii::error("No se pudo crear el tipo inspección " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
                    $respuesta_error = 'No se pudo crear el tipo inspección. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Tipo Inspección',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
				}
			}

			// Se obtiene lista campos
            $campo = Campo::find()
				->distinct()
				->select('id_campo, codigo, label')
                ->where("id_campo>0 AND tipo_campo IN ('radio','checkbox') AND tipo_instrumento=:tipo_instrumento AND id_empresa=:id_empresa AND activate=:activate", [':tipo_instrumento' => 0, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1])
				->orderBy('label')
            ->All();
			$array_campo = [];
			foreach($campo AS $key => $data){
				$array_campo[$data->id_campo] = $data->codigo.' - '.$data->label;
			}

			// Se obtiene lista opciones
            $opcion = Opcion::find()
				->distinct()
				->select('id_opcion, codigo, nombre')
                ->where("uso=:uso AND id_empresa=:id_empresa AND activate=:activate", [':uso' => 2, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1])
				->orderBy('nombre')
            ->All();
			$array_opcion = [];
			foreach($opcion AS $key => $data){
				$array_opcion[$data->id_opcion] = $data->codigo.' - '.$data->nombre;
			}

			return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Tipo Inspección',
                'model' => $model,
                'respuesta_error' => isset($respuesta_error)?$respuesta_error:'',
                'permisos' => $permisos,
				'array_clase_alistamiento' => Yii::$app->params['clase_alistamiento'],
                'array_campo' => $array_campo,
                'array_opcion' => $array_opcion,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing TipoAlistamiento model.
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

				$carpeta = '';$id_elemento = null;
				switch ($model->clase) {
					case 'INSPECCIÓN BIMESTRAL':
						$carpeta = 'bimestral';
						$id_elemento = 425;
						break;
					case 'INSPECCIÓN PERIODICA':
						$carpeta = 'periodica';
						$id_elemento = 115;
						break;
					case 'INSPECCIÓN SUPERFICIAL':
						$carpeta = 'alistamiento_superficial';
						$id_elemento = 338;
						break;
					case 'REVISION PREOPERACIONAL':
						$carpeta = 'preoperacional';
						$id_elemento = 36;
						break;
					case 'REVISION RUTAS':
						$carpeta = 'rutas';
						$id_elemento = 98;
						break;
				}
 
// echo "<pre>";print_r(Yii::$app->request->post());
// echo "<pre>";print_r($model);
// echo "<pre>";print_r($_FILES);
// die;
 
                if($model->save()){
					Revision::updateAll(['codigo' => $model->codigo, 'nombre' => $model->nombre], 'id_tipo_alistamiento = '.$model->id_tipo_alistamiento);	

					TipoAlistamientoCampo::deleteAll('id_tipo_alistamiento=:id_tipo_alistamiento', [':id_tipo_alistamiento' => $model->id_tipo_alistamiento]);
					if(Yii::$app->request->post('campo')){
						foreach(Yii::$app->request->post('campo') AS $key => $idcampo){
							$model_tipo_alistamiento_campo = new TipoAlistamientoCampo();
							$model_tipo_alistamiento_campo->id_tipo_alistamiento = $model->id_tipo_alistamiento;
							$model_tipo_alistamiento_campo->id_campo = $idcampo;
							$model_tipo_alistamiento_campo->usuario_id = $model->usuario_id;
							$model_tipo_alistamiento_campo->fecha_creacion = $model->fecha_creacion;
							$model_tipo_alistamiento_campo->activate = $model->activate;
							if(!$model_tipo_alistamiento_campo->save()){
								$transaction->rollback();
								// echo "<pre>";print_r($model_revision->getErrors());die;
								Yii::error("No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
								$respuesta_error = 'No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección. Contacte con el administrador';
								return $this->render('error-transaction', [
									'id_modulo' => $id_modulo,
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear TipoAlistamientoCampo',
									'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
									'message' => $respuesta_error,
								]);
							}else{
								ElementoMenuCampo::deleteAll('id_campo=:id_campo AND id_elemento=:id_elemento AND id_version_pesv=:id_version_pesv', [
									':id_campo' => $idcampo, 
									':id_elemento' => $id_elemento,
									':id_version_pesv' => Yii::$app->user->identity->id_version_pesv,
								]);
								$model_elemento_menu_campo = new ElementoMenuCampo();
								$model_elemento_menu_campo->id_campo = $idcampo;
								$model_elemento_menu_campo->id_elemento = $id_elemento;
								$model_elemento_menu_campo->obligatorio = 1;
								$model_elemento_menu_campo->cell_bootstrap = 12;
								$model_elemento_menu_campo->salto = 'S';
								$model_elemento_menu_campo->visible = 1;
								$model_elemento_menu_campo->orden = ($key+1);
								$model_elemento_menu_campo->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
								$model_elemento_menu_campo->fecha_creacion = $model->fecha_creacion;
								$model_elemento_menu_campo->activate = $model->activate;
								$model_elemento_menu_campo->usuario_id = $model->usuario_id;
								$model_elemento_menu_campo->id_definicion_prueba = null;
								if(!$model_elemento_menu_campo->save()){
									$transaction->rollback();
									// echo "<pre>";print_r($model_elemento_menu_campo->getErrors());die;
									Yii::error("No se pudo crear el tipo inspección. Error al crear los campos del ElementoMenuCampo " . print_r($model_elemento_menu_campo->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
									$respuesta_error = 'No se pudo crear el tipo inspección. Error al crear los campos del tipo inspección. Contacte con el administrador';
									return $this->render('error-transaction', [
										'id_modulo' => $id_modulo,
										'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear TipoAlistamientoCampo',
										'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
										'message' => $respuesta_error,
									]);
								}
							}
						}
					}

					$transaction->commit();
					$imagenesSubidas = [];$imagenesEliminadas = [];
					if(Yii::$app->request->post('archivo_imagen1') == '1'){
						if($_FILES['imagen1']['name']){
							$archivo = $model->imagen1;
							$nombre_archivo = $carpeta.'/'.'Img1-'.$model->id_tipo_alistamiento.'_'.$_FILES['imagen1']['name'];
							$model->imagen1 = UploadedFile::getInstanceByName('imagen1');
							$rutaGuardada = '../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo;
							$model->imagen1->saveAs($rutaGuardada);
							$model->imagen1 = $nombre_archivo;
							$model->save();

							$imagenesSubidas['imagen1'] = $rutaGuardada;
						}
					}
					if(Yii::$app->request->post('archivo_imagen1') == '0'){
						$imagenesEliminadas['imagen1'] = str_replace($carpeta.'/', '', $model->imagen1);
						$archivo = '../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen1;
						$model->imagen1 = null;
						$model->save();
						if (file_exists($archivo) && $model->imagen1) { // Verifica si el archivo existe
							if (!unlink($archivo)) { // Intenta eliminar el archivo
								echo "Error al intentar eliminar el archivo.";
							}
						}
						
					}

					if(Yii::$app->request->post('archivo_imagen2') == '1'){
						if($_FILES['imagen2']['name']){
							$nombre_archivo = $carpeta.'/'.'Img2-'.$model->id_tipo_alistamiento.'_'.$_FILES['imagen2']['name'];
							$model->imagen2 = UploadedFile::getInstanceByName('imagen2');
							$rutaGuardada = '../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo;
							$model->imagen2->saveAs($rutaGuardada);
							$model->imagen2 = $nombre_archivo;
							$model->save();

							$imagenesSubidas['imagen2'] = $rutaGuardada;
						}
					}
					if(Yii::$app->request->post('archivo_imagen2') == '0'){
						$imagenesEliminadas['imagen2'] = str_replace($carpeta.'/', '', $model->imagen2);
						$archivo = '../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen2;
						$model->imagen2 = null;
						$model->save();
						if (file_exists($archivo) && $model->imagen2) { // Verifica si el archivo existe
							if (!unlink($archivo)) { // Intenta eliminar el archivo
								echo "Error al intentar eliminar el archivo.";
							}
						}
						
					}

					if($model->clase == 'REVISION PREOPERACIONAL'){
						$objetos = new FuncionesController();
						$objetos->tipo_alistamiento_firestore($model, $imagenesSubidas, $imagenesEliminadas);
					}

					return $this->redirect(['view', 'id' => $model->id_tipo_alistamiento]);
                }else{
                    $transaction->rollback();
                    Yii::error("No se pudo crear el tipo inspección " . print_r($model->getErrors(), true), "error", "application.controller.TipoAlistamientoController");
                    $respuesta_error = 'No se pudo editar el tipo inspección. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Tipo Inspección',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

			// Se obtiene lista campos
            $campo = Campo::find()
				->distinct()
				->select('id_campo, codigo, label')
                ->where("id_campo>0 AND tipo_campo IN ('radio','checkbox','title') AND tipo_instrumento=:tipo_instrumento AND id_empresa=:id_empresa AND activate=:activate", 
					[':tipo_instrumento' => 0, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1]
				)
				->orderBy('label')
            ->All();
			$array_campo = [];
			foreach($campo AS $key => $data){
				$array_campo[$data->id_campo] = $data->codigo.' - '.$data->label;
			}

			// Se obtiene lista opciones
            $opcion = Opcion::find()
				->distinct()
				->select('id_opcion, codigo, nombre')
                ->where("uso=:uso AND id_empresa=:id_empresa AND activate=:activate", 
					[':uso' => 2, ':id_empresa' => Yii::$app->user->identity->id_empresa,':activate' => 1]
				)
				->orderBy('nombre')
            ->All();
			$array_opcion = [];
			foreach($opcion AS $key => $data){
				$array_opcion[$data->id_opcion] = $data->codigo.' - '.$data->nombre;
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Tipo Inspección',
                'model' => $model,
                'permisos' => $permisos,
                'array_clase_alistamiento' => Yii::$app->params['clase_alistamiento'],
                'array_campo' => $array_campo,
                'array_opcion' => $array_opcion,
            ]);
        } catch (Exception $e) {
			$transaction->rollBack();
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing TipoAlistamiento model.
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
     * Finds the TipoAlistamiento model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TipoAlistamiento the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TipoAlistamiento::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = TipoAlistamiento::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = TipoAlistamiento::findOne(['id_tipo_alistamiento' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = TipoAlistamiento::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }

}
