<?php

namespace app\controllers;

use Yii;
use app\models\Fuec;
use app\models\FuecSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Consultas;
use app\models\Users;
use app\models\Elemento_menu;
use app\models\Contratante;
use app\models\EmpleadoContratante;
use app\models\Activo;
use app\models\Contrato;
use app\models\Empleado;
use app\models\FuecRuta;
use app\models\FuecConductor;
use app\models\MarcaActivo;
use app\models\TipoActivo;
use app\models\Documento;
use app\models\ActivoActivoAtributo;
use app\models\Ciudad;
use app\models\Convenio;
use app\models\HistorialFuec;
use app\models\EmpleadoActivo;
use app\models\ContratoRuta;
use Mpdf\Mpdf; //https://mpdf.github.io/



/**
 * FuecController implements the CRUD actions for Fuec model.
 */
class FuecController extends Controller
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

        $objeto = Yii::$app->user->identity->menu;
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
        // echo "id_elemento ".$id_elemento.' '."id_modulo ".$id_modulo;die;
		Yii::$app->params['modulo_seleccionado'] = $id_elemento;
		Yii::$app->params['menu_seleccionado'] = $id_modulo;
		
        // echo "<pre>";print_r(Yii::$app->user->identity->menu[$id_elemento]);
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

        // echo "<pre>permisos : ";print_r($permisos);die;
        if(!isset($permisos) || empty($permisos)){
            return false;
        }
        return $permisos;
    }

    /**
     * Buscador de fuec.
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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $contratante = Contratante::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_contratante = [];
            foreach ($contratante as $key => $value) {
                $array_contratante[$value['id_contratante']] = $value['id_tributaria'].' - '.$value['descripcion'];
            }

            $vehiculo = Activo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_vehiculo = [];
            foreach ($vehiculo as $key => $value) {     
                $array_vehiculo[$value['id_activo']] = $value['codigo'].' - '.$value['placa'];
            }

            $responsable_fuec= Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_responsable_fuec = [];
            foreach ($responsable_fuec as $key => $value) {
                $array_responsable_fuec[$value['id_empleado']] = $value['nro_identificacion'].' - '.strtoupper($value['nombre']).' '.strtoupper($value['apellido']);
            }

            $contrato= Contrato::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_contrato = [];
            foreach ($contrato as $key => $value) {
                $array_contrato[$value['id_contrato']] = $value['nro_contrato'];
            }

            $fuec= Fuec::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_fuec = [];
            foreach ($fuec as $key => $value) {
                $array_fuec[$value['id_fuec']] = $value['codigo'];
            }

            return $this->render('BusquedaFuec', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Buscador de FUEC',
                'permisos' => $permisos,
                'array_contratante' => $array_contratante,
                'array_vehiculo' => $array_vehiculo,
                'array_responsable_fuec' => $array_responsable_fuec,
                'array_contrato' => $array_contrato,
                'array_fuec' => $array_fuec,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

     /**
     *  Lista de FUEC
     */
    public function actionLista(){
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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtienen los valores seleccionados en el filtro
            if(Yii::$app->request->post())
                $_SESSION['param_busqueda_fuec_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            Yii::$app->session["param_busqueda_fuec_-id_fuec-".Yii::$app->user->identity->id_usuario] = '-1';

            $parametros_busqueda = isset($_SESSION['param_busqueda_fuec_'.Yii::$app->user->identity->id_usuario])?$_SESSION['param_busqueda_fuec_'.Yii::$app->user->identity->id_usuario]:null;

            $params = Yii::$app->request->queryParams;
            $params['params_busqueda'] = $parametros_busqueda;

            $searchModel = new FuecSearch();
            $dataProvider = $searchModel->search($params);

            $datos = Yii::$app->request->post();

            $empleados = Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_empleado = [];
            foreach ($empleados as $key => $value) {
                $array_empleado[$value['id_empleado']] = $value['nro_identificacion'].' - '.$value['nombre'].' '.$value['apellido'];
            }


            return $this->render('ListaFuec', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Fuec',
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'datos' => $datos,
                'array_empleado' => $array_empleado,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single Fuec model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id=null)
    {
        try {
            if(!$id){
                $id = Yii::$app->request->post('id');
            }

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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModel($id);
            if (Yii::$app->request->post('form')) {
                $historial = HistorialFuec::find()
                    ->andWhere(['id_fuec' => $id])
                    ->andWhere(['activate'=>1])
                ->one(); 

                if(!$historial){
                    $transaction = Yii::$app->db->beginTransaction();
                    //INSERCIÓN DE HISTORIAL
                    $historial_fuec = new HistorialFuec();
                    $historial_fuec->id_fuec = $model->id_fuec;
                    $historial_fuec->codigo_html_fuec = Yii::$app->request->post('form');
                    $historial_fuec->usuario_id = Yii::$app->user->id;
                    $historial_fuec->fecha_creacion = date('Y-m-d H:i:s');
                    $historial_fuec->activate = 1;

                    if(!$historial_fuec->save()){
                        Yii::error("No se pudo crear el historial del fuec" . print_r($historial_fuec->getErrors(), true), "error", "application.controller.FuecController");
                        $transaction->rollback();
                        $respuesta_error = 'No se pudo crear el historial del fuec. Contacte con el administrador';
                        return $this->render('error-transaction', [
                            'id_modulo' => $id_modulo['id_elemento'],
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - ver fuec',
                            'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                            'message' => $respuesta_error,
                        ]);
                    }

                    $transaction->commit();                      
                }
            }

            $asociacionrutas = FuecRuta::find()
                ->andWhere(['id_fuec' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociacionrutas = [];
            foreach ($asociacionrutas as $key => $value) {
                $array_asociacionrutas[$value['id_fuec_ruta']]['origen'] = strtoupper($value->ciudadOrigen->nombre);
                $array_asociacionrutas[$value['id_fuec_ruta']]['destino'] = strtoupper($value->ciudadDestino->nombre);
            }

            $array_asociacion_empleadoscontratante = EmpleadoContratante::find()
                ->andWhere(['id_contratante' => $model->contrato->contratante->id_contratante])
                ->andWhere(['activate'=>1])
                ->andWhere(['responsable'=>1])
            ->all();

            $conductores = FuecConductor::find()
                ->andWhere(['id_fuec' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociacionconductores = [];
            foreach ($conductores as $key => $value) {
                $array_asociacionconductores[$value['id_conductor']]['nombre'] = strtoupper($value->conductor->nombre).' '.strtoupper($value->conductor->apellido);
                $array_asociacionconductores[$value['id_conductor']]['cedula'] = strtoupper($value->conductor->nro_identificacion);
                $array_asociacionconductores[$value['id_conductor']]['nro_licencia'] = strtoupper($value->conductor->categoriaLicencia->nombre).'- ';

                $Documentos = Documento::find()
                    ->where("activate=:activate AND tipo=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $value['id_conductor']])
                ->One();

                $array_asociacionconductores[$value['id_conductor']]['vigencia'] = strtoupper($Documentos->fecha_vencimiento);
            }

            $marca_vehiculo = MarcaActivo::find()
                ->where("id_activo=:id_activo", [":id_activo" => $model->id_activo])
            ->one();

            $tipo_vehiculo = TipoActivo::find()
                ->where("id_tipo_activo=:id_tipo_activo", [":id_tipo_activo" => $model->activo->id_tipo_activo])
            ->one();

            $tarjeta_operacion = ActivoActivoAtributo::find()
                ->where("id_activo=:id_tipo_activo", [":id_tipo_activo" => $model->id_activo])
                ->AndWhere("id_activo_atributo=:id_activo_atributo", [":id_activo_atributo" => Yii::$app->params['id_tarjeta_operacion']])
            ->one();

            if(Yii::$app->request->post('fuente')=='lista_fuec'){
                $historial = HistorialFuec::find()
                    ->andWhere(['id_fuec' => $id])
                    ->andWhere(['activate'=>1])
                ->one(); 
            }

            return $this->render('View', [
                'id_modulo' => $id_modulo,
                'model' => $model,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Buscador de FUEC',
                'permisos' => $permisos,
                'array_asociacionrutas' => $array_asociacionrutas,
                'array_asociacion_empleadoscontratante' => $array_asociacion_empleadoscontratante,
                'array_asociacionconductores' => $array_asociacionconductores,
                'marca_activo' =>  strtoupper($marca_vehiculo->marca->nombre),
                'tipo_vehiculo' =>  strtoupper($tipo_vehiculo->nombre),
                'tarjeta_operacion' =>  $tarjeta_operacion->valor,
                'codigo_html_fuec' => $historial['codigo_html_fuec'],
                'documentos_activo' => $documentos_activo,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Creates a new Fuec model.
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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new Fuec();

            $ult_codigo = Fuec::find()
                ->max('codigo');

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

                if($model->save()){ 
                    //INSERCIÓN DE RUTAS
                    if($ult_codigo){
                        $codigo = $ult_codigo+1;
                        Fuec::updateAll(['codigo' => $codigo], 'id_fuec = '.$model->id_fuec);
                    }
                    for ($i=1; $i <= Yii::$app->request->post('cant_rutas'); $i++) {
                        if(Yii::$app->request->post('select_origen_'.$i)){
                            $asociacion_rutas = new FuecRuta();
                            $asociacion_rutas->id_fuec = $model->id_fuec;
                            $asociacion_rutas->id_ciudad_origen = Yii::$app->request->post('select_origen_'.$i);
                            $asociacion_rutas->id_ciudad_destino = Yii::$app->request->post('select_destino_'.$i);
                            $asociacion_rutas->usuario_id = Yii::$app->user->id;
                            $asociacion_rutas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_rutas->activate = 1;

                            if(!$asociacion_rutas->save()){
                                Yii::error("No se pudo crear asociaciones de las rutas con el fuec" . print_r($asociacion_rutas->getErrors(), true), "error", "application.controller.FuecController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones  de las rutas con el fuec. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear fuec',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    //MODIFICACIÓN DE FECHAS SEGUN EL CONTRATO DEL FUEC
                    //Definir fecha final del fuec según vencimiento de sus documentos
                    // $documentos_activo=(new Fuec)->vencimiento_docs($model->id_activo,$model->contrato->fecha_inicio_vigencia,$model->contrato->fecha_fin_vigencia);
                    $documentos_activo=(new Fuec)->vencimiento_docs($model->id_activo, $model->fecha_inicio_fuec, $model->fecha_fin_fuec);

                    if($documentos_activo){ 
						$fecha_fin_vigencia=$documentos_activo['fecha_vencimiento'];
                    }else{ 
						// $fecha_fin_vigencia=$model->contrato->fecha_fin_vigencia;
						$fecha_fin_vigencia=$model->fecha_fin_fuec;
					}

                    Fuec::updateAll(['fecha_fin_fuec' => $fecha_fin_vigencia], 'id_fuec = '.$model->id_fuec);

                    //Definir fecha inicial del fuec dependiendo si existe un fuec anterior con sus rutas, contrato y activo
                    $asociacion_rutas= FuecRuta::find()
                        ->where("activate=:activate", [":activate" => 1])
                        ->AndWhere("id_fuec=:id_fuec", [":id_fuec" => $model->id_fuec])
                    ->All();
                    foreach ($asociacion_rutas as $key => $value) {
                        $array_asociacion_rutas[$value['id_fuec_ruta']]['origen'] = $value['id_ciudad_origen'];
                        $array_asociacion_rutas[$value['id_fuec_ruta']]['destino'] = $value['id_ciudad_destino'];
                    }

                    $fuec_existente=(new Fuec)->fuec_existente($model,$array_asociacion_rutas);

                    if($fuec_existente[0]){
                        foreach ($fuec_existente[0] as $key => $value) {
                            $fecha_inicio_vigencia=$documentos_activo['fecha_vencimiento'];
                        }
                    }else{
                        // $fecha_inicio_vigencia=$model->contrato->fecha_inicio_vigencia;
                        $fecha_inicio_vigencia=$model->fecha_inicio_fuec;
                    }

                    Fuec::updateAll(['fecha_inicio_fuec' => $fecha_inicio_vigencia], 'id_fuec = '.$model->id_fuec);

                    //INSERCIÓN DE CONDUCTORES 
                    for ($i=1; $i <= Yii::$app->request->post('cant_conductores'); $i++) {
                        if(Yii::$app->request->post('select_conductor_'.$i)){
                            $asociacion_conductor = new FuecConductor();
                            $asociacion_conductor->id_fuec = $model->id_fuec;
                            $asociacion_conductor->id_conductor = Yii::$app->request->post('select_conductor_'.$i);
                            $asociacion_conductor->usuario_id = Yii::$app->user->id;
                            $asociacion_conductor->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_conductor->activate = 1;

                            if(!$asociacion_conductor->save()){
                                Yii::error("No se pudo crear asociaciones de los conductores con el fuec" . print_r($asociacion_conductor->getErrors(), true), "error", "application.controller.FuecController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones de los conductores con el fuec. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear fuec',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_fuec]);
                }else{
                    Yii::error("No se pudo crear el fuec" . print_r($model->getErrors(), true), "error", "application.controller.FuecController");
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el FUEC. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }            
            }

            $vehiculo = Activo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_vehiculo = [];
            foreach ($vehiculo as $key => $value) {
                $array_vehiculo[$value['id_activo']] = $value['codigo'].' - '.$value['placa'];
            }

            $contrato= Contrato::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();

            $array_contratante = [];
            $array_contrato = [];
			$array_fechas_contrato = [];
            foreach ($contrato as $key => $value) {
                $array_contrato[$value->id_contrato] = $value->nro_contrato.' - '.$value->contratante->descripcion;
                $array_contratante[$value->id_contrato] = $value->contratante->id_tributaria.' - '.$value->contratante->descripcion;
				$array_fechas_contrato[$value->id_contrato] = ['0' => $value->fecha_inicio_vigencia,'1' =>$value->fecha_fin_vigencia];
            }

            $ciudad= Ciudad::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_ciudad = [];
            foreach ($ciudad as $key => $value) {
                $array_ciudad[$value['id_ciudad']] = $value->departamento->nombre.' - '.$value['nombre'];
            }

           $empleado= Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_empleado = [];
            foreach ($empleado as $key => $value) {
                $array_empleado[$value['id_empleado']] = $value['nro_identificacion'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $convenio= Convenio::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_convenios = [];
            foreach ($convenio as $key => $value) {
                $array_convenios[$value['id_convenio']] = $value['codigo'].' - '.$value['nombre'];
            }

            return $this->render('CrearEditarFuec', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Fuec',
                'permisos' => $permisos,
                'accion' =>1,
                'array_contratante' =>$array_contratante,
                'array_fechas_contrato' =>$array_fechas_contrato,
                'array_vehiculo' =>$array_vehiculo,
                'array_responsable_contratante' =>$array_responsable_contratante,
                'array_empleado' =>$array_empleado,
                'array_contrato' =>$array_contrato,
                'array_ciudad' =>$array_ciudad,
                'array_convenios' =>$array_convenios,
                'inicializar' =>isset($ult_codigo)?0:1,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
        
    }

    /**
     * Updates an existing Fuec model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id=null)
    {
        try {
            if(!$id){
                $id = Yii::$app->request->post('id');
            }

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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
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
                    //INSERCIÓN DE RUTAS 
                    FuecRuta::deleteAll('id_fuec=:id_fuec', [':id_fuec' => $id]);
                    for ($i=1; $i <= Yii::$app->request->post('cant_rutas'); $i++) {
                        if(Yii::$app->request->post('select_origen_'.$i)){
                            $asociacion_rutas = new FuecRuta();
                            $asociacion_rutas->id_fuec = $model->id_fuec;
                            $asociacion_rutas->id_ciudad_origen = Yii::$app->request->post('select_origen_'.$i);
                            $asociacion_rutas->id_ciudad_destino = Yii::$app->request->post('select_destino_'.$i);
                            $asociacion_rutas->usuario_id = Yii::$app->user->id;
                            $asociacion_rutas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_rutas->activate = 1;

                            if(!$asociacion_rutas->save()){
                                Yii::error("No se pudo crear asociaciones de las rutas con el fuec" . print_r($asociacion_rutas->getErrors(), true), "error", "application.controller.FuecController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones  de las rutas con el fuec. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear fuec',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }
                    FuecConductor::deleteAll('id_fuec=:id_fuec', [':id_fuec' => $id]);
                    //INSERCIÓN DE CONDUCTORES 
                    for ($i=1; $i <= Yii::$app->request->post('cant_conductores'); $i++) {
                        if(Yii::$app->request->post('select_conductor_'.$i)){
                            $asociacion_conductor = new FuecConductor();
                            $asociacion_conductor->id_fuec = $model->id_fuec;
                            $asociacion_conductor->id_conductor = Yii::$app->request->post('select_conductor_'.$i);
                            $asociacion_conductor->usuario_id = Yii::$app->user->id;
                            $asociacion_conductor->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_conductor->activate = 1;

                            if(!$asociacion_conductor->save()){
                                Yii::error("No se pudo crear asociaciones de los conductores con el fuec" . print_r($asociacion_conductor->getErrors(), true), "error", "application.controller.FuecController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones de los conductores con el fuec. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear fuec',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id_fuec]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el FUEC. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }            
            }

            $vehiculo = Activo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_vehiculo = [];
            foreach ($vehiculo as $key => $value) {
                $array_vehiculo[$value['id_activo']] = $value['codigo'].' - '.$value['placa'];
            }

            $contrato= Contrato::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();

            $array_contratante = [];
            $array_contrato = [];
            foreach ($contrato as $key => $value) {
                $array_contrato[$value['id_contrato']] = $value['nro_contrato'];
                $array_contratante[$value['id_contrato']] = $value->contratante->id_tributaria.' - '.$value->contratante->descripcion;
            }

            $ciudad= Ciudad::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_ciudad = [];
            foreach ($ciudad as $key => $value) {
                $array_ciudad[$value['id_ciudad']] = $value->departamento->nombre.' - '.$value['nombre'];
            }

           $empleado= Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_empleado = [];
            foreach ($empleado as $key => $value) {
                $array_empleado[$value['id_empleado']] = $value['nro_identificacion'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $array_asociacion_rutas= [];
            $asociacion_rutas= FuecRuta::find()
                ->where("activate=:activate", [":activate" => 1])
                ->AndWhere("id_fuec=:id_fuec", [":id_fuec" => $id])
            ->All();
            foreach ($asociacion_rutas as $key => $value) {
                $array_asociacion_rutas[$value['id_fuec_ruta']]['origen'] = $value['id_ciudad_origen'];
                $array_asociacion_rutas[$value['id_fuec_ruta']]['destino'] = $value['id_ciudad_destino'];
            }

            $array_asociacion_conductores= [];
            $asociacion_conductores= FuecConductor::find()
                ->where("activate=:activate", [":activate" => 1])
                ->AndWhere("id_fuec=:id_fuec", [":id_fuec" => $id])
            ->All();
            foreach ($asociacion_conductores as $key => $value) {
                $array_asociacion_conductores[$value['id_fuec_conductor']]['id_conductor'] = $value['id_conductor'];
            }

            return $this->render('CrearEditarFuec', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Fuec',
                'permisos' => $permisos,
                'accion' =>1,
                'array_contratante' =>$array_contratante,
                'array_vehiculo' =>$array_vehiculo,
                'array_responsable_contratante' =>$array_responsable_contratante,
                'array_empleado' =>$array_empleado,
                'array_contrato' =>$array_contrato,
                'array_ciudad' =>$array_ciudad,
                'array_asociacion_rutas' =>$array_asociacion_rutas,
                'array_asociacion_conductores' =>$array_asociacion_conductores,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Fuec model.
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
     * Finds the Fuec model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Fuec the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Fuec::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * envia correos al id seleccionado
     */
    public function actionEnviarcorreo($id=null)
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

            // Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'operaciones')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModel($id);

            $historial = HistorialFuec::find()
                ->andWhere(['id_fuec' => $id])
                ->andWhere(['activate'=>1])
            ->one();

            $conductores = FuecConductor::find()
                ->andWhere(['id_fuec' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_correos = [];
            foreach ($conductores as $key => $value) {
                if($value->conductor->correo_electronico){
                    $array_correos['destinatarios'][$value->conductor->correo_electronico] = $value->conductor->nombre.' '.$value->conductor->apellido;
                }
            }

            $array_correos['nombre_alerta']="FUEC #".$model['codigo'];

            $contenido_correo=$historial['codigo_html_fuec'];
            $cuerpo_correo='
                    <p>Buenos días. Se generó el documento FUEC #'.$model['codigo'].'</b>.</b></p>
                    </table>
                    <em><br/><hr/>
                    <table style="color:red">
                        <tr>
                            <td>
                                <img src="../web/img/sigman.png" alt="">
                            </td>
                            <td>
                                <em><b>
                                    ADMINISTREMOS - SIGMANSAS SAS<br/>
                                    Departamento de Sistemas
                                </b></em>
                            </td>
                        </tr>
                    </table>
			';

			$img = explode('src="data:image/png;base64,', $contenido_correo);
			$img = explode('" style="', $img[1]);
			$contenido_correo = str_replace('data:image/png;base64,'.$img[0],'',$contenido_correo);
			$contenido_correo = str_replace('img id="Imgfirma"','label',$contenido_correo);

            $mpdf=new mPDF();
            // $mpdf->showImageErrors = true;
            $mpdf->keep_table_proportions = false;
            $mpdf->SetDefaultFontSize(8);
            $mpdf->WriteHTML($contenido_correo);
            $name_file = date('Y-m-d').'-reporte_fuec_'.$model['codigo'].'.pdf';
            $mpdf->Output($name_file, 'F');

            $ruta['ruta']=Yii::$app->request->baseUrl.'/'.date('Y-m-d').'-reporte_fuec_'.$model['codigo'].'.pdf';
            $ruta['nombre_archivo']=date('Y-m-d').'-reporte_fuec_'.$model['codigo'].'.pdf';

            $envio_correos = new FuncionesController();
            $envio_correos->SendMail($cuerpo_correo,$array_correos,$ruta);

			if (file_exists( date('Y-m-d').'-reporte_fuec_'.$model['codigo'].'.pdf')) {
				if (!unlink( date('Y-m-d').'-reporte_fuec_'.$model['codigo'].'.pdf')){
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo firma'));die;
				}
			}

            return $this->redirect(['view', 'id' => $model->id_fuec]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * devuelve los conductores con los que está asociado el activo
     */
    public function actionConsultaconductores(){

        $conductores_activo= EmpleadoActivo::find()
            ->where("activate=:activate", [":activate" => 1])
            ->andWhere("id_activo=:id_activo", [":id_activo" => Yii::$app->request->post('id_activo')])
        ->All();
        $array_conductores_activo = [];
        foreach ($conductores_activo as $key => $value) {
            $array_conductores_activo[$value['id_empleado']] = $value->empleado['nro_identificacion'].' - '.$value->empleado['nombre'].' '.$value->empleado['apellido'];
        }

        $documentos_activo=(new Fuec)->vencimiento_docs(Yii::$app->request->post('id_activo'),null,date('d-m-Y'));

        if($documentos_activo){
            return 1;
        }else{
            if($conductores_activo){
                return json_encode($array_conductores_activo);
            }else{
                return 2;
            }
        }
    }

    /**
     * devuelve las rutas con las que está asociado el contrato
     */
    public function actionConsultarutas(){

        $rutas_contrato= ContratoRuta::find()
            ->where("activate=:activate", [":activate" => 1])
            ->andWhere("id_contrato=:id_contrato", [":id_contrato" => Yii::$app->request->post('id_contrato')])
        ->All();
        $array_rutas_contrato = [];
        foreach ($rutas_contrato as $key => $value) {
            $array_rutas_contrato[$value['id_contrato_ruta']]['origen'] = $value['id_ciudad_origen'];
            $array_rutas_contrato[$value['id_contrato_ruta']]['destino'] = $value['id_ciudad_destino'];
        }

        return json_encode($array_rutas_contrato);
    }



}
