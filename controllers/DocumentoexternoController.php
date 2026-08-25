<?php

namespace app\controllers;

use Yii;
use app\models\DocumentoExterno;
use app\models\DocumentoExternoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\NormaIso;
use app\models\TipoDocumentoSig;
use app\models\DocumentoDocumentoExterno;
use app\models\Perfil;
use app\models\Area;
use app\models\DocumentoExternoPerfil;
use app\models\DocumentoExternoArea;



use yii\web\UploadedFile;

/**
 * DocumentoexternoController implements the CRUD actions for DocumentoExterno model.
 */
class DocumentoexternoController extends Controller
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
     * Lists all DocumentoExterno models.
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

		$TipoDocumento = TipoDocumentoSig::find()
			->select('id_tipo_documento_sig, codigo, nombre')
			->where("activate=:activate", ['activate' => 1])
			->orderBy('nombre DESC')
		->All();
		$array_tipo_documento_sig = [];
		foreach($TipoDocumento AS $datos){
			$array_tipo_documento_sig[$datos->id_tipo_documento_sig] = $datos->nombre;
			
		}

        $Area = Area::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
            $array_area[$value['id_area']] = $value['nombre'];
        }

        $searchModel = new DocumentoExternoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);



        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Documento',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
			'array_tipo_documento_sig' => $array_tipo_documento_sig,
            'array_area' => $array_area,
        ]);
    }

    /**
     * Displays a single DocumentoExterno model.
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

		$documento = DocumentoDocumentoExterno::find()
			->where("activate=:activate AND id_documento_externo=:id_documento_externo", [":activate" => 1, ":id_documento_externo" => $id])
			->orderBy(['nombre' => SORT_ASC])
		->All();
		$array_documento = [];
		foreach ($documento as $key => $value) {
			$array_documento[] = [
				"id_documento" => $value['attributes']['id_documento_documento_externo'],
				"nombre" => $value['attributes']['nombre'],
				"descripcion" => $value['attributes']['descripcion'],
				"fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
				'extension' => pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION),
			];
		}


        $array_asociacionperfil = DocumentoExternoPerfil::find()
        ->andWhere(['id_documento_externo' => $id])
        ->andWhere(['activate'=>1])
        ->all();

        $array_asociacionarea = DocumentoExternoArea::find()
        ->andWhere(['id_documento_externo' => $id])
        ->andWhere(['activate'=>1])
        ->all();


        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Documento',           
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
			'array_documento' => $array_documento,
            'array_asociacionperfil' => $array_asociacionperfil,
            'array_asociacionarea' => $array_asociacionarea,
        ]);
    }

    /**
     * Creates a new DocumentoExterno model.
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

            $model = new DocumentoExterno();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
				$model->descripcion = Yii::$app->request->post('descripcion');
                if($model->save()){

                    if(!Yii::$app->request->post('id_perfil')){
                        Yii::error("Se debe enviar perfil: ", "error", "application.controller.DocumentoexternoController");
                        $transaction->rollback();
                        die('Error! Se debe enviar perfil');
                    }
                
                    if(Yii::$app->request->post('id_perfil')){
                        foreach(Yii::$app->request->post('id_perfil') AS $data){
                            $asociacion = new DocumentoExternoPerfil();
                            $asociacion->id_documento_externo = $model->id_documento_externo;
                            $asociacion->id_perfil = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion documento externo a perfil: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                                $transaction->rollback();
                            }
                        }
                    }

                    if(!Yii::$app->request->post('id_area')){
                        Yii::error("Se debe enviar area: ", "error", "application.controller.DocumentoexternoController");
                        $transaction->rollback();
                        die('Error! Se debe enviar area');
                    }
                
                    if(Yii::$app->request->post('id_area')){
                        foreach(Yii::$app->request->post('id_area') AS $data){
                            $asociacion = new DocumentoExternoArea();
                            $asociacion->id_documento_externo = $model->id_documento_externo;
                            $asociacion->id_area = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion documento externo a area: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                                $transaction->rollback();
                            }
                        }
                    }



                    $archivo = (isset($_FILES)) ? $_FILES : null;

                    // Se inserta documentos1
                    if ($archivo['documentos1']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION),'', $archivo['documentos1']['name']).pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc1_'.$nombre_archivo);

                        $model_documentos1 = new DocumentoDocumentoExterno();
                        $model_documentos1->nombre = UploadedFile::getInstanceByName('documentos1');
                        $model_documentos1->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos1->nombre = $nombre_archivo;
                        $model_documentos1->descripcion = Yii::$app->request->post('documento1');
                        $model_documentos1->fecha_vencimiento = Yii::$app->request->post('fdocumento1');
                        $model_documentos1->usuario_id = Yii::$app->user->id;
                        $model_documentos1->id_documento_externo = $model->id_documento_externo;
                        $model_documentos1->activate = 1;
                        if(!$model_documentos1->save()){
                            Yii::error("No se pudo guardar el documentos1: " . print_r($model_documentos1->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos1'));
                            exit;
                        }
                    }

                    // Se inserta documentos2
                    if ($archivo['documentos2']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION),'', $archivo['documentos2']['name']).pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc2_'.$nombre_archivo);
                        $model_documentos2 = new DocumentoDocumentoExterno();
                        $model_documentos2->nombre = UploadedFile::getInstanceByName('documentos2');
                        $model_documentos2->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos2->nombre = $nombre_archivo;
                        $model_documentos2->descripcion = Yii::$app->request->post('documento2');
                        $model_documentos2->fecha_vencimiento = Yii::$app->request->post('fdocumento2');
                        $model_documentos2->usuario_id = Yii::$app->user->id;
                        $model_documentos2->id_documento_externo = $model->id_documento_externo;
                        $model_documentos2->activate = 1;
                        if(!$model_documentos2->save()){
                            Yii::error("No se pudo guardar el documentos2: " . print_r($model_documentos2->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos2'));
                            exit;
                        }
                    }

                    // Se inserta documentos3
                    if ($archivo['documentos3']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION),'', $archivo['documentos3']['name']).pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc3_'.$nombre_archivo);

                        $model_documentos3 = new DocumentoDocumentoExterno();
                        $model_documentos3->nombre = UploadedFile::getInstanceByName('documentos3');
                        $model_documentos3->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos3->nombre = $nombre_archivo;
                        $model_documentos3->descripcion = Yii::$app->request->post('documento3');
                        $model_documentos3->fecha_vencimiento = Yii::$app->request->post('fdocumento3');
                        $model_documentos3->usuario_id = Yii::$app->user->id;
                        $model_documentos3->id_documento_externo = $model->id_documento_externo;
                        $model_documentos3->activate = 1;
                        if(!$model_documentos3->save()){
                            Yii::error("No se pudo guardar el documentos3: " . print_r($model_documentos3->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos3'));
                            exit;
                        }
                    }

                    $transaction->commit();
                }
                return $this->redirect(['view', 'id' => $model->id_documento_externo]);
            }

			$NormaIso = NormaIso::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_norma_iso = [];
			foreach ($NormaIso as $key => $value) {
				$array_norma_iso[$value['id_norma_iso']] = $value['nombre'];
			}


			$TipoDocumentoSig = TipoDocumentoSig::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_documento_sig = [];
			foreach ($TipoDocumentoSig as $key => $value) {
				$array_tipo_documento_sig[$value['id_tipo_documento_sig']] = $value['nombre'];
			}

            $Perfil = Perfil::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_perfil = [];
            foreach ($Perfil as $key => $value) {
                $array_perfil[$value['id_perfil']] = $value['nombre'];
            }

            $Area = Area::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }


            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento',
                'model' => $model,
                'permisos' => $permisos,
				'array_norma_iso' => $array_norma_iso,
				'array_tipo_documento_sig' => $array_tipo_documento_sig,
                'array_perfil' => $array_perfil,
                'array_area' => $array_area
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing DocumentoExterno model.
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
				$model->descripcion = Yii::$app->request->post('descripcion');
                if($model->save()){
					$count = count(Yii::$app->request->post('id_perfil') ?? []);
					if($count == 0){
                        Yii::error("Se debe enviar perfil: ", "error", "application.controller.DocumentoexternoController");
                        $transaction->rollback();
                    }

                    DocumentoExternoPerfil::updateAll(['activate' => 0], 'id_documento_externo = '.$model->id_documento_externo);
                    foreach(Yii::$app->request->post('id_perfil') AS $data){
                        $asociacion = new DocumentoExternoPerfil();
                        $asociacion->id_documento_externo = $model->id_documento_externo;
                        $asociacion->id_perfil = $data;
                        $asociacion->usuario_id = Yii::$app->user->id;
                        $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion->activate = 1;
                        if(!$asociacion->save()){
                            Yii::error("No se pudo crear asociacion documento externo a perfil: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                            $transaction->rollback();
                        }
                    }

					$count = count(Yii::$app->request->post('id_area') ?? []);
					if($count == 0){
                        Yii::error("Se debe enviar area: ", "error", "application.controller.DocumentoexternoController");
                        $transaction->rollback();
                    }

                    DocumentoExternoArea::updateAll(['activate' => 0], 'id_documento_externo = '.$model->id_documento_externo);                
                    if(Yii::$app->request->post('id_area')){
                        foreach(Yii::$app->request->post('id_area') AS $data){
                            $asociacion = new DocumentoExternoArea();
                            $asociacion->id_documento_externo = $model->id_documento_externo;
                            $asociacion->id_area = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion documento externo a area: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                                $transaction->rollback();
                            }
                        }
                    }


                    //eliminar documentos descartados por el usuario
                    if(Yii::$app->request->post('envio_documentos')){
                        $model_borrado = DocumentoDocumentoExterno::find()
                            ->where("id_documento_externo = $id AND id_documento_documento_externo NOT IN (".trim(Yii::$app->request->post('envio_documentos'), ',').")")
                        ->All();
                    }else{
                        $model_borrado = DocumentoDocumentoExterno::find()
                            ->where("id_documento_externo=:id_documento_externo", [":id_documento_externo" => $id])
                        ->All();
                    }

                    foreach ($model_borrado as $key => $value) {
                        $doc = DocumentoDocumentoExterno::findOne($value['id_documento_documento_externo']);
                        if(!$doc->delete()){
                            echo json_encode(array('success' => 0, 'msg' => 'No se pudo borrar el registro del documento'));
                            $transaction->rollback();
                        }else{
                            if (file_exists("uploads/documentossig/{$doc['nombre']}")) {
                                if (!unlink("uploads/documentossig/{$doc['nombre']}")){
                                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo'));
                                    $transaction->rollback();
                                }
                            }
                        }
                    }
					
                    $archivo = (isset($_FILES)) ? $_FILES : null;

                    // Se inserta documentos1
                    if ($archivo['documentos1']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION),'', $archivo['documentos1']['name']).pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc1_'.$nombre_archivo);

                        $model_documentos1 = new DocumentoDocumentoExterno();
                        $model_documentos1->nombre = UploadedFile::getInstanceByName('documentos1');
                        $model_documentos1->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos1->nombre = $nombre_archivo;
                        $model_documentos1->descripcion = Yii::$app->request->post('documento1');
                        $model_documentos1->fecha_vencimiento = Yii::$app->request->post('fdocumento1');
                        $model_documentos1->usuario_id = Yii::$app->user->id;
                        $model_documentos1->id_documento_externo = $model->id_documento_externo;
                        $model_documentos1->activate = 1;
                        if(!$model_documentos1->save()){
                            Yii::error("No se pudo guardar el documentos1: " . print_r($model_documentos1->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos1'));
                            exit;
                        }
                    }

                    // Se inserta documentos2
                    if ($archivo['documentos2']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION),'', $archivo['documentos2']['name']).pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc2_'.$nombre_archivo);
                        $model_documentos2 = new DocumentoDocumentoExterno();
                        $model_documentos2->nombre = UploadedFile::getInstanceByName('documentos2');
                        $model_documentos2->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos2->nombre = $nombre_archivo;
                        $model_documentos2->descripcion = Yii::$app->request->post('documento2');
                        $model_documentos2->fecha_vencimiento = Yii::$app->request->post('fdocumento2');
                        $model_documentos2->usuario_id = Yii::$app->user->id;
                        $model_documentos2->id_documento_externo = $id;
                        $model_documentos2->activate = 1;
                        if(!$model_documentos2->save()){
                            Yii::error("No se pudo guardar el documentos2: " . print_r($model_documentos2->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos2'));
                            exit;
                        }
                    }

                    // Se inserta documentos3
                    if ($archivo['documentos3']['tmp_name']) {
                        $nombre_archivo = str_replace(pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION),'', $archivo['documentos3']['name']).pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION);
                        $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_documento_externo.'_doc3_'.$nombre_archivo);

                        $model_documentos3 = new DocumentoDocumentoExterno();
                        $model_documentos3->nombre = UploadedFile::getInstanceByName('documentos3');
                        $model_documentos3->nombre->saveAs('uploads/documentossig/'.$nombre_archivo);
                        $model_documentos3->nombre = $nombre_archivo;
                        $model_documentos3->descripcion = Yii::$app->request->post('documento3');
                        $model_documentos3->fecha_vencimiento = Yii::$app->request->post('fdocumento3');
                        $model_documentos3->usuario_id = Yii::$app->user->id;
                        $model_documentos3->id_documento_externo = $id;
                        $model_documentos3->activate = 1;
                        if(!$model_documentos3->save()){
                            Yii::error("No se pudo guardar el documentos3: " . print_r($model_documentos3->getErrors(), true), "error", "application.controller.NormaisoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos3'));
                            exit;
                        }
                    }

                    $transaction->commit();
                }
                return $this->redirect(['view', 'id' => $model->id_documento_externo]);
            }

			$NormaIso = NormaIso::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_norma_iso = [];
			foreach ($NormaIso as $key => $value) {
				$array_norma_iso[$value['id_norma_iso']] = $value['nombre'];
			}

			$TipoDocumentoSig = TipoDocumentoSig::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_documento_sig = [];
			foreach ($TipoDocumentoSig as $key => $value) {
				$array_tipo_documento_sig[$value['id_tipo_documento_sig']] = $value['nombre'];
			}


            $documento = DocumentoDocumentoExterno::find()
                ->where("activate=:activate AND id_documento_externo=:id_documento_externo", [":activate" => 1, ":id_documento_externo" => $id])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_documento = [];
            foreach ($documento as $key => $value) {
                $array_documento[] = [
                    "id_documento" => $value['attributes']['id_documento_documento_externo'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                    "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                    'extension' => pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION),
                ];
            }


            $Perfil = Perfil::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_perfil = [];
            foreach ($Perfil as $key => $value) {
                $array_perfil[$value['id_perfil']] = $value['nombre'];
            }

            $Area = Area::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_area = [];
            foreach ($Area as $key => $value) {
                $array_area[$value['id_area']] = $value['nombre'];
            }

            $DocumentoExternoPerfil = DocumentoExternoPerfil::find()
                ->andWhere(['id_documento_externo' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $DocumentoExternoArea = DocumentoExternoArea::find()
                ->andWhere(['id_documento_externo' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociacionperfil = [];
            foreach ($DocumentoExternoPerfil as $key => $value) {
                $array_asociacionperfil[] = $value->id_perfil;
            }

            $array_asociacionarea = [];
            foreach ($DocumentoExternoArea as $key => $value) {
                $array_asociacionarea[] = $value->id_area;
            }


            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento',
                'model' => $model,
                'permisos' => $permisos,
				'array_norma_iso' => $array_norma_iso,
				'array_tipo_documento_sig' => $array_tipo_documento_sig,
				'array_documento' => $array_documento,
                'array_perfil' => $array_perfil,
                'array_area' => $array_area,
                'array_asociacionarea' => $array_asociacionarea,
                'array_asociacionperfil' => $array_asociacionperfil,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing DocumentoExterno model.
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

            $model = DocumentoExterno::findOne(['id_documento_externo' => $id]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update()){
                echo "error al inactivar registro";
                Yii::error("No se pudo cambiar de estado del documento: " . print_r($model->getErrors(), true), "error", "application.controller.DocumentoExternoController");
            }
            return $this->redirect(['index']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Finds the DocumentoExterno model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DocumentoExterno the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DocumentoExterno::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = DocumentoExterno::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }
		
        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = DocumentoExterno::findOne(['id_documento_externo' => Yii::$app->request->post('edicion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
				$model = DocumentoExterno::findOne(['codigo' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);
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
