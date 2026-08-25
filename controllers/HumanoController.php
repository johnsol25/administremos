<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Consultas;
use app\models\Empleado;
use app\models\EmpleadoSearch;
use app\models\CronogramaCapacitacionPesv;
use app\models\CronogramaCapacitacionPesvSearch;
use app\models\Elemento_menu;
use app\models\ModeloEvaluacion;
use yii\data\ActiveDataProvider;
use yii\web\Session;
use yii\web\NotFoundHttpException;

use app\models\NotaAyuda;
use app\models\Campo;
use app\models\CampoSearch;
use app\models\Tematica;
use app\models\Cargo;
use app\models\TareaTeorica;
use app\models\TareaTeoricaSearch;
use app\models\TareaTeoricaCargoEmpleado;


use app\models\Subproceso;
use app\models\Politica;
use app\models\TipoPolitica;
use app\models\Prioridad;
use app\models\Oficio;
use app\models\ModoDeteccion;
use app\models\Activo;
use app\models\TareaPolitica;
use app\models\Tarea;
use app\models\Tiempo;
use app\models\TareaEstado;
use app\models\ObservacionTarea;
use app\models\ActivoEmpleadoSearch;
use app\models\ActivoEmpleado;
use app\models\SolicitudTrabajo;
use app\models\SolicitudTrabajoEstado;
use app\models\OrdenTrabajo;
use app\models\OrdenTrabajoEstado;
use app\models\HistorialTareaSolicitudTrabajo;

/*inicio modelos solicitud novedad*/
use app\models\LugarOperacion;
/*fin modelos solicitud novedad*/


/*inicio modelos planeacion ot*/
use app\models\ParteTareaTeorica;
use app\models\CausaParadaTarea;
use app\models\TipoTransaccion;
use app\models\Alistamiento;
use app\models\AlistamientoSearch;
use app\models\TareaEmpleado;
use app\models\TareaParteMarca;
use app\models\TareaHerramienta;
use app\models\OrdenTrabajoEmpleado;
use app\models\OrdenTrabajoParte;
use app\models\OrdenTrabajoHerramienta;
use app\models\Herramienta;
use app\models\Parte;
use app\models\ParteMarca;
use app\models\Accion;
use app\models\Sintoma;
use app\models\CausaBasica;
use app\models\ZonaMaquina;
use app\models\AuditoriaTarea;
/*fin modelos planeacion ot*/


/*inicio modelos reporte novedades*/
use app\models\HistorialCambiosAlistamiento;
use app\models\SoporteAlistamiento;
/*fin modelos solicitud novedad*/


use app\models\VariableControlActivo;

use app\models\MantoExterno;
use app\models\MantoExternoSearch;
use app\models\TareasSolicitadasActivosSearch;
use app\models\PlanManto;

use app\models\Estado;
use app\models\Opcion;
use app\models\CampoOpcion;
use app\models\CampoTareaTeorica;
use app\models\CampoCargo;
use app\models\CampoPadre;
use app\models\Prueba;
use app\models\PruebaSearch;
use app\models\GrupoTrabajo;
use app\models\DefinicionPrueba;
use app\models\ClaseDocumento;
use app\models\ClasConfRrhhCargo;
use app\models\IndicadorDesempeno;
use app\models\IndicadorDesempenoSearch;
use app\models\VariableControl;
use app\models\ElementoMenu;
use app\models\ElementoMenuCampo;
use app\models\DefinicionPruebaCargo;
use app\models\EleMenCamDefPru;
use app\models\DefinicionPruebaTematica;
use app\models\Novedad;
use app\models\NovedadSearch;
use app\models\ClasificacionConfiabilidadRrhh;
use app\models\EmpleadoCargo;
use app\models\EmpleadoRestriccion;
use app\models\Usuario;
use app\models\UsuarioEmpleado;
use app\models\ResultadoPruebaCampo;
use app\models\Area;
use app\models\EmpleadoHorario;
use app\models\EmpleadoHorarioSearch;
use app\models\EmpleadoHorarioHoras;

use app\models\RegistroConsulta;
use app\models\RegistroConsultaSearch;
use app\models\Documento;
use yii\web\UploadedFile;
use Mpdf\Mpdf; //https://mpdf.github.io/
use ZipArchive;

use app\models\Turno;
use app\models\DiasFestivos;

class HumanoController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
		$this->eliminarSessionesUsuario();
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

	private function eliminarSessionesUsuario(){
		// echo Yii::$app->controller->module->requestedAction->id;die;
		if(Yii::$app->controller->module->requestedAction->id != 'asociaciontareatecnico'){
			Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario] = '';
		}
		$_SESSION['humano-param_busqueda_tareas_creacion_sol'.Yii::$app->user->identity->id_usuario] = '';
		$_SESSION['humano-param_busqueda_tareas_creacion_'.Yii::$app->user->identity->id_usuario] = '';
		$_SESSION['humano-param_busqueda_solicitudes_'.Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["humano-Consultareadmon-id_estructura_arbol-".Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['humano-param_busqueda_planeacion_'.Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['humano-param_busqueda_ejecucion_'.Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['humano-param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario] = '';
        // $_SESSION['humano-param_busqueda_cerrada_'.Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["humano-editarordencerrada-id_tarea-".Yii::$app->user->identity->id_usuario] = '';
        // $_SESSION['humano-param_busqueda_tareas_solicitada_activos_'.Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["humano-Consultareadmon-fecha_inicio-".Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["humano-Consultareadmon-fecha_fin-".Yii::$app->user->identity->id_usuario] = '';
		Yii::$app->session["humano-duplicartarea-".Yii::$app->user->identity->id_usuario] = '';
        $_SESSION['humano-param_busqueda_consumos_partes_activo'.Yii::$app->user->identity->id_usuario] = '';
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

    public function actionCronograma(){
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

            if(Yii::$app->request->post('hasEditable')){
                $transaction = Yii::$app->db->beginTransaction();
                $keyRegistro = json_decode(Yii::$app->request->post('editableKey'));
				

				if(!Yii::$app->request->post('cantidad_personas_capacitadas_ejecucion') || empty(Yii::$app->request->post('cantidad_personas_capacitadas_ejecucion'))){
					return json_encode(['success'=> '0', 'message'=>'<label>Se debe digitar la cantidad de personas capacitadas.<label>']);
					exit;
				}

                $actividad = CronogramaCapacitacionPesv::findOne($keyRegistro);
                $post = [];
                $posted = current($_POST['CronogramaCapacitacionPesv']);
                $post['CronogramaCapacitacionPesv'] = $posted;
                $resp = json_encode(array('success' => 0, 'msg' => 'Datos no guardados'));

				if($actividad->load($post)){
					$actividad->cantidad_personas_capacitadas_ejecucion = Yii::$app->request->post('cantidad_personas_capacitadas_ejecucion');
                    if(!$actividad->save()){
                        Yii::error("No se pudo actualizar el cronograma de capacitacion: " . print_r($actividad->getErrors(), true), "error", "application.controller.HumanoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                    }
                    $transaction->commit();
                    $resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
                }
                return $resp;
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtiene lista modelos evaluacion
            $modelos = ModeloEvaluacion::find()
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_modelo_evaluacion = [];
            foreach ($modelos as $key => $value) {
                $array_modelo_evaluacion[$value['id_modelo_evaluacion']] = $value['nombre'];
            }

            $searchModel = new CronogramaCapacitacionPesvSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);            
            return $this->render('cronogramaCapacitacion', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'array_modelo_evaluacion' => $array_modelo_evaluacion,
                'datos_graficar' =>  (new CronogramaCapacitacionPesvSearch)->estadisticaIndicadorCapacitacion(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionCrearactividad(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            $transaction = Yii::$app->db->beginTransaction();
            $codigo = CronogramaCapacitacionPesv::find()->where(['id_version_pesv' => Yii::$app->user->identity->id_version_pesv])->count();

            $model = new CronogramaCapacitacionPesv();
            $model->actor_vial = Yii::$app->request->post('persona');
            $model->tema = Yii::$app->request->post('tema');
            $model->intensidad_horaria = Yii::$app->request->post('Intensidad');
            $model->periodicidad_meses = Yii::$app->request->post('periodicidad');
            $model->responsable = Yii::$app->request->post('responsable');
            $model->fecha_inicio_ejecucion = Yii::$app->request->post('fecha_inicio');
            $model->entidad_responsable = Yii::$app->request->post('entidad');
            $model->recursos = Yii::$app->request->post('recursos');
            $model->numero_aciertos_aprobacion = Yii::$app->request->post('aciertos');
            $model->fecha_cumplimiento_inicial = Yii::$app->request->post('fecha_fin');
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            $model->id_modelo_evaluacion = Yii::$app->request->post('modelo');
            $model->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
            $model->cantidad_personas_capacitadas_planeacion = Yii::$app->request->post('cantidad_personas_capacitadas_planeacion');
            $model->cantidad_personas_capacitadas_ejecucion = Yii::$app->request->post('cantidad_personas_capacitadas_ejecucion');
            $model->codigo = $codigo;
            if(!$model->save()){
                Yii::error("No se pudo crear la actividad: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                $transaction->rollback();
                return json_encode(array('success' => 0, 'msg' => '<label>Error al crear actividad.</label>'));
            }

            $transaction->commit();
            return json_encode(array('success' => 1, 'msg' => '<label>Se creo la actividad correctamente.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
    }

    public function actionDocumentacion(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["empleado/index", /*'id_modulo' => $id_modulo ['id_elemento']*/]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVencimiento(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
		    if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // $searchModel = new EmpleadoSearch();
            // $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('vencimiento', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'items' => (new EmpleadoSearch)->vencimientos(15),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRepdocempleados(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
		    if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->render('ReporteDocumentos', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'items' => (new EmpleadoSearch)->reportes(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
    
	public function actionRegistrocons(){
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

            $model = new RegistroConsulta();
            if($model->load(Yii::$app->request->post())){
                date_default_timezone_set('America/Bogota');
                $nro_consulta = RegistroConsulta::find()
					->innerJoin('empleado', 'empleado.id_empleado = registro_consulta.id_empleado')
					->where("registro_consulta.activate=:activate AND empleado.activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, 'id_empresa' => Yii::$app->user->identity->id_empresa])
				->max('nro_consulta');

                $transaction = Yii::$app->db->beginTransaction();
                $model->nro_consulta = isset($nro_consulta)?($nro_consulta+1):1;
                $model->fuente = 'comparendos';
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d h:i:s');
                $model->activate = 1;
                if(!$model->save()){
                    Yii::error("No se pudo guardar Registrocons: " . print_r($model->getErrors(), true), "error", "application.controller.VictimasController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la informacion'));exit;
                }

                //Insertar archivos en tabla documentos
                // echo Yii::$app->request->post('archivos');
                $array_documentos = explode(",",Yii::$app->request->post('archivos'));
                $array_documentos = array_unique($array_documentos);//print_r($array_documentos);
                $path = "./uploads/registros/";
                $dir = opendir($path);
                foreach ($array_documentos as $key => $value) {
                    if($value){
                        $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-registro_consulta-'.$value);
                        $nuevo_nombre_archivo = $this->limpiarCaracteresEspeciales($model->id_registro_consulta.'-registro_consulta-'.$value);
                        $model_documento = new Documento();
                        $model_documento->nombre = $nuevo_nombre_archivo;
                        $model_documento->id_registro_consulta = $model->id_registro_consulta;
                        $model_documento->usuario_id = Yii::$app->user->id;
                        if(!$model_documento->save()){
                            Yii::error("No se pudo guardar las evidencias del Registrocons: " . print_r($model_documento->getErrors(), true), "error", "application.controller.EmpleadoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del registro de consulta'));
                            exit;
                        }
                        @rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
                    }
                }

                //Si existe algun archivo eliminado se borra de la carpeta
                while ($elemento=readdir($dir)){ 
                    if(($elemento!='.')&&($elemento!='..')){
                        if (strpos($elemento, 'temp_'.Yii::$app->user->id.'-registro_consulta-') !== false) {
                            unlink("$path$elemento");
                        }
                    }
                }                

                $transaction->commit();//die("guarda");
                $resp = json_encode(array('success' => 1, 'msg' => 'Registro guardado correctamente'));
                Yii::$app->controller->refresh();            
            }

            // Se obtiene el id del elmento padre del modulo
            $conductores = Empleado::find()
                ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                // ->andWhere(array('in', 'empleado_cargo.id_cargo', array(28, 35)))
                ->andWhere(['empleado.activate' => 1])
                ->all();
            $array_conductores = [];
            foreach ($conductores as $key => $value) {
                $array_conductores[$value['attributes']['id_empleado']] = $value['attributes']['nro_identificacion'].' - '.$value['attributes']['nombre'].' '.$value['attributes']['apellido'];
            }

            $searchModel = new RegistroConsultaSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('RegistroConsultas', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'conductores' => $array_conductores,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionGuardadoarchivosconsulta(){
        try {
            if(Yii::$app->request->post()){
                $archivo = (isset($_FILES['Evidencias'])) ? $_FILES['Evidencias'] : null;
                if ($archivo) {
                    $transaction = Yii::$app->db->beginTransaction();

                    $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-'.$_POST['nombre_modulo'].'-'.$archivo['name']);

                    $model = new Documento();
                    $model->nombre = UploadedFile::getInstanceByName('Evidencias');
                    $model->nombre->saveAs('uploads/registros/'.$nombre_archivo);
                    $model->nombre = $nombre_archivo;
                    $model->usuario_id = Yii::$app->user->id;

					if(Yii::$app->request->post('formulario') == 'tarea')
						$model->id_tarea = Yii::$app->request->post('id');
					else
						$model->id_orden = Yii::$app->request->post('id');


                    if(!$model->save()){
                        Yii::error("No se pudo guardar las evidencias del registro: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del registro'));
                        exit;
                    }

                    return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
                }else{
                    echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
                }
            }
            echo json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }

    public function actionPdfreporte(){
        try {
            date_default_timezone_set('America/Bogota');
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

            $datos_reporte = (new RegistroConsultaSearch)->datosReporte(Yii::$app->request->post('id_registro_consulta'));
            $mpdf=new mPDF();
            $mpdf->Bookmark('Start of the document');
            $mpdf->WriteHTML($this->renderPartial('formato_reporte', ['id_registro_consulta' => Yii::$app->request->post('id_registro_consulta'),'datos_reporte' => $datos_reporte]));
            $mpdf->Output(date('Y-m-d').'-reporte_consulta_comparendos #'.$datos_reporte[Yii::$app->request->post('id_registro_consulta')]['nro_registro_consulta'].'.pdf','D');
            exit;

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
    }

    public function actionKmdesempeno(){
      try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            //Se inicia procedimiento de excel masivo
            if($_FILES){
                ini_set('memory_limit', '-1');
                ini_set('max_execution_time', '120');
                $transaction = Yii::$app->db->beginTransaction();
                $extensiones = ['xls','xlsx'];
                $cantidad_columnas_validas = 7;

                $array_errores_archivo = [];
                if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
                    return $this->render('error-cargue_archivo', [
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }
 
                $config = [];
                $info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
                if(isset($info[0][0])) {
                    $array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
                } 

                // Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
                $array_data = []; $array_asociaciones_enteras = [];
                foreach($info AS $key => $data){
                    $i=0;$nuevo=[];
                    foreach($data AS $valores){
                        if($i <= $cantidad_columnas_validas){
                            if(trim($valores)){
                                $array_data[$key][$i] = trim($valores);
                                $nuevo[]= trim($valores);
                                $ult_fila=$key;
                            }   
                        }
                        $i++;
                    }
                    if($nuevo){
                        $array_asociaciones_enteras[] = implode(',',$nuevo);
                    }
                }
                $ult_fila=$ult_fila+1;

                // $array_data[$ult_fila]=$array_data[0];

                foreach ($array_data as $key => $data) {
                    $valor_ejecucion=0;
                    $valor_programacion=0;
                    $dif_dias=0;
                    $fila=$key+1;

                    if($data[6] && $data[4]){
                        if($data[6]!=$data[4]){
                            $array_errores_archivo[] = "LA FECHA DE INICIO DE EJECUCIÓN ".$data[6]." DEBE SER IGUAL A LA FECHA DE INICIO DE PROGRAMACIÓN ".$data[4];
                        }
                    }else{
                        $array_errores_archivo[] = "DEBE INGRESAR LA FECHA DE INICIO DE PROGRAMACIÓN E INICIO DE EJECUCIÓN EN LA FILA #".$fila;
                    }

                    if($data[7] && $data[5]){
                        if($data[7]!=$data[5]){
                            $array_errores_archivo[] = "LA FECHA FIN DE EJECUCIÓN ".$data[7]." DEBE SER IGUAL A LA FECHA FIN DE PROGRAMACIÓN ".$data[5];
                        }
                    }else{
                        $array_errores_archivo[] = "DEBE INGRESAR LA FECHA FIN DE PROGRAMACIÓN Y FIN DE EJECUCIÓN EN LA FILA #".$fila;
                    }

					$partes_fecha = explode('-', $data[4]);
					if($data[4] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
                        $array_errores_archivo[] = "LA FECHA DE INICIO DE PROGRAMACIÓN NO ES VÁLIDA. SU FORTAMO DEBE SER (YYYY-MM-DD)";
					}
					$partes_fecha = explode('-', $data[5]);
					if($data[5] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
                        $array_errores_archivo[] = "LA FECHA FIN DE PROGRAMACIÓN NO ES VÁLIDA. SU FORTAMO DEBE SER (YYYY-MM-DD)";
					}

                    $intervalo = date_diff(date_create($data[4]), date_create($data[5]));
                    $dif_dias = $intervalo->format('%R%a')+1;
                    if($dif_dias<0){
                         $array_errores_archivo[] = "LA FECHA DE INICIO DE PROGRAMACIÓN ".$data[4]." NO PUEDE SER MENOR A LA FECHA FIN DE PROGRAMACIÓN ".$data[5];
                    }

                    $valor_programacion=$data[2]/$dif_dias;
                    $valor_ejecucion=$data[3]/$dif_dias;
                    $array_data[$key][2]=$valor_programacion;
                    $array_data[$key][3]=$valor_ejecucion;

                    for ($i=1; $i <$dif_dias ; $i++) {
                        $array_data[$ult_fila]=$array_data[$key];
                        $data[4]=date("Y-m-d",strtotime($data[4]."+ 1 days"));
                        $array_data[$ult_fila][4]=$data[4];
                        $ult_fila=$ult_fila+1;

                    }
                }

				$count = count($array_errores_archivo ?? []);
				if($count > 0){
                    return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }
            

                $columna=0;
                $array_registro_programado = [];
                $noprogramado = [];
                $registro='';
                $rango_fechas_inicio_programacion=[];
                $rango_fechas_fin_programacion=[];
                foreach($array_data as $key => $data){
                        $registro=($data[0].','.$data[1].','.$data[4]);
                    if(in_array($registro,$noprogramado)){                        
                        $array_errores_archivo[] = "EN EL ARCHIVO HAY REGISTROS QUE SE PROGRAMARON EL MISMO DÍA PARA LA MISMA PERSONA.";
                    }else{
                        $noprogramado[]=$registro;
                    }
                    if(!$data[0] || !$data[1] || (!$data[2] && $data[2] <> 0) || (!$data[3] && $data[3] <> 0)  || !$data[4] || !$data[5] || !$data[6] || !$data[7]){
                        $columna=$key+1;
                        $array_errores_archivo[] = "HAY REGISTROS CON CAMPOS INCOMPLETOS EN LA FILA ".$columna." DEL ARCHIVO";
                    }
                    if(!$rango_fechas_inicio_programacion[$data[4]])
                        $rango_fechas_inicio_programacion[$data[4]]=$data[4];
                    if(!$rango_fechas_fin_programacion[$data[5]])
                        $rango_fechas_fin_programacion[$data[5]]=$data[5];

                }

                $dif = date_diff(date_create(Min($rango_fechas_inicio_programacion)), date_create(date(Max($rango_fechas_fin_programacion))));
                $cantidad_dias = $dif->format('%R%a')+1;

				$count = count($array_errores_archivo ?? []);
				if($count > 0){
                    return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }

                //Validar si hay registros duplicados
                $noduplicados=[];
                foreach($array_asociaciones_enteras AS $key => $data){
                    if(in_array($data,$noduplicados)){                        
                        $array_errores_archivo[] = "EN EL ARCHIVO EXISTEN REGISTROS DUPLICADOS. ";
                        return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                        'message' => json_encode($array_errores_archivo),
                    
                        ]);
                    }else{
                        $noduplicados[]=$data;
                    }                    
                }

                //Obtener personas con novedades en ese periodo de tiempo
                $cargos_requeridos=[];
                $Empleados_novedades= Empleado::find()
                    ->innerJoin("novedad","novedad.empleado_id = empleado.id_empleado AND novedad.fecha_inicio BETWEEN '".(date(Min($rango_fechas_inicio_programacion)))."' AND '".(date(Max($rango_fechas_fin_programacion)))."'" )
                    ->where("empleado.activate=:activate", [":activate" => 1])
                ->All();

                if($Empleados_novedades){
                    $array_empleados_minimos=[];
                    foreach ($Empleados_novedades as $key => $value) {
                        foreach ($value as $id_dato_empleado => $dato_empleado) {
                            if($id_dato_empleado=='id_empleado')
                            $array_empleados_minimos[$dato_empleado]= 0;
                        }
                    }
                }
                foreach($array_data as $key => $data){
                    $Empleado = Empleado::findOne(['codigo' => trim(strtoupper($data[0]))]);
                    $VariableControl = VariableControl::findOne(['codigo' => trim(strtoupper($data[1]))]);
                    
                    $idcodigo_Empleado[$Empleado->attributes['codigo']]=$Empleado->attributes['id_empleado'];
                    $idcodigo_Variable_control[$VariableControl->attributes['codigo']]=$VariableControl->attributes['id_variable_control'];

                    if(!$Empleado){ $array_errores_archivo[] = "EL EMPLEADO CON CÓDIGO ".$data[0]." NO FUE ENCONTRADO";}
                    if(!$VariableControl){  $array_errores_archivo[] = "LA VARIABLE DE CONTROL CON CÓDIGO ".$data[1]." NO FUE ENCONTRADO";}
					
					
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
                        return $this->render('error-cargue_archivo', [
                            'id_modulo' => $id_modulo['id_elemento'],
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                            'message' => json_encode($array_errores_archivo),
                        ]);
                    }

                    //Adicionar los empleados adicionales en el array de empleados minimos
                    if(!$array_empleados_minimos[$Empleado->attributes['id_empleado']]){
                        $array_empleados_minimos[$Empleado->attributes['id_empleado']]=0;
                    }

                    $fecha_programacion=0; $fecha_ejecucion=0;
                    // Validar fecha programacion 
                    $valores = explode('-', $data[4]);
					
					
					$count = count($valores ?? []);
                    if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
                        $array_errores_archivo[] = "LA FECHA DE INICIO DE PROGRAMACIÓN ".$data[0]." NO ES VÁLIDA";
                        $fecha_programacion=1;
                    }
                    $valores = explode('-', $data[5]);
                    if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
                        $array_errores_archivo[] = "LA FECHA DE FIN DE PROGRAMACIÓN ".$data[1]." NO ES VÁLIDA";
                        $fecha_ejecucion=1;
                    }

                    if(!is_numeric($data[2]) && $data[2]<>0){
                        $array_errores_archivo[] = "EL VALOR DE LA VARIABLE DE PROGRAMACIÓN ".$data[2].", NO ES UN DATO NUMÉRICO VÁLIDO.";
                    }

                    if(!is_numeric($data[3]) && $data[3]<>0){
                        $array_errores_archivo[] = "EL VALOR DE LA VARIABLE DE EJECUCIÓN ".$data[3].", NO ES UN DATO NUMÉRICO VÁLIDO.";
                    }

					$count = count($array_errores_archivo ?? []);
					if($count > 0){
                        return $this->render('error-cargue_archivo', [
                            'id_modulo' => $id_modulo['id_elemento'],
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                            'message' => json_encode($array_errores_archivo),
                        ]);
                    }

                    $programaciones_existentes=IndicadorDesempenoSearch::find()
                        ->where("fecha_programacion BETWEEN '".$data[4]."' AND '".$data[5]."'")
                    ->All();

                    if($programaciones_existentes){
                        $array_errores_archivo[] = "EXISTEN PROGRAMACIONES EN LA BASE DE DATOS QUE ESTÁN DENTRO DEL RANGO DE FECHAS ".Min($rango_fechas_inicio_programacion)." Y ".Max($rango_fechas_fin_programacion).". SI DESEA CARGAR NUEVOS REGISTROS DEBE ELIMINAR EL CARGUE RESPECTIVO Y CARGAR NUEVAMENTE EL ARCHIVO COMPLETO.";
                    }
                    $array_empleados_minimos[$Empleado->attributes['id_empleado']]=$array_empleados_minimos[$Empleado->attributes['id_empleado']]+1;
                }

                $id=[];
                $id_empleados=[];
                foreach($array_empleados_minimos AS $key => $id_empleado){ $id[]= $key; }
                if($id){ $id_empleados[] = implode(',',$id); }
                $empleados_faltantes=[];
                $add=[];

				/*
					$swich_registros=0;
					$swich_cant_registros=0;
					foreach ($array_empleados_minimos as $key => $value) {
						if($value==0) $swich_registros=1;
						if($value<>0 && $value<>$cantidad_dias) $swich_cant_registros=1;
						if($value==0 || $value<>$cantidad_dias)
							$add[] = trim($key);
					}
					$empleados_faltantes[]=implode(',',$add);

					if($empleados_faltantes[0]){
						$array_empleados_faltantes= Empleado::find()
							->where("activate=:activate AND id_empleado IN (".$empleados_faltantes[0].")", [":activate" => 1])
						->All();

						if($array_empleados_faltantes){
							if($swich_registros==1){
								foreach ($array_empleados_faltantes as $key => $value) {
										$datos_empleado='';

									foreach ($value as $key1 => $value1) {
										if($key1=="codigo") $datos_empleado=$value1;
										if($key1=="nombre") $datos_empleado=$datos_empleado.' - '.$value1;
										if($key1=="apellido") $datos_empleado=$datos_empleado.' '.$value1;
									}
										$array_errores_archivo[] = "DEBE CARGAR VALORES DE PROGRAMACIÓN-EJECUCIÓN PARA EL EMPLEADO ".$datos_empleado." YA QUE TIENE NOVEDADES EN EL RANGO DE FECHAS ".Min($rango_fechas_inicio_programacion)." Y ".Max($rango_fechas_fin_programacion);
								}  
							}
							if($swich_cant_registros==1){
								foreach ($array_empleados_faltantes as $key => $value) {
										$datos_empleado='';

									foreach ($value as $key1 => $value1) {
										if($key1=="codigo") $datos_empleado=$value1;
										if($key1=="nombre") $datos_empleado=$datos_empleado.' - '.$value1;
										if($key1=="apellido") $datos_empleado=$datos_empleado.' '.$value1;
									}
										$array_errores_archivo[] = "EL EMPLEADO ".$datos_empleado." NO TIENE LOS REGISTROS COMPLETOS EN EL RANGO DE FECHAS ".Min($rango_fechas_inicio_programacion)." Y ".Max($rango_fechas_fin_programacion);
								}
							}
						}
					}
				*/

                // SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
                    return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo',
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }

                // Insertar datos en bd
                IndicadorDesempeno::updateAll(['activate' => 0], 'id_empleado IN ('.$id_empleados[0].') AND fecha_programacion BETWEEN "'.Min($rango_fechas_inicio_programacion).'" AND "'.Max($rango_fechas_fin_programacion).'"');

                foreach($array_data as $key => $value){
                    $Empleado = Empleado::findOne(['codigo' => strtoupper($value[0])]);
                    $VariableControl = VariableControl::findOne(['codigo' => strtoupper($value[1])]);
                    $model = new IndicadorDesempeno();
                    $model->id_empleado = $Empleado->attributes['id_empleado'];
                    $model->id_variable_control = $VariableControl->attributes['id_variable_control'];
                    $valor2='';
                    if($value[2]==0){
                        $valor2=0;
                    }else{
                        $valor2=$value[2];
                    }
                    $model->valor_var_programacion = $valor2;
                    $valor3='';
                    if($value[3]==0){
                        $valor3=0;
                    }else{
                        $valor3=$value[3];
                    }
                    $model->valor_var_ejecucion = $valor3;
                    $model->fecha_programacion = $value[4];
                    $model->fecha_fin_programacion = $value[5];
                    $model->fecha_ejecucion = $value[6];
                    $model->fecha_fin_ejecucion = $value[7];
                    $model->fecha_creacion = date('Y-m-d H:i:s');
                    $model->usuario_id = Yii::$app->user->id;
                    $model->activate = 1;

                    if(!$model->save()){
                        Yii::error("No se pudo guardar los registros nuevos: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                        $transaction->rollback();
                        $array_errores_archivo = [];
                        foreach($activo->getErrors() AS $data_errores){
                            $array_errores_archivo[] = $data_errores[0];
                        }
                        return $this->render('error-cargue_archivo', [
                            'id_modulo' => $id_modulo,
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo programación-ejecución de Desempeño',
                            'message' => json_encode($array_errores_archivo),
                        ]);
                        exit;
                    }
                }  
                $transaction->commit();
                $respuesta_transaccion = array('success' => 1, 'msg' => '<label>La creación de la  programación-ejecución de Desempeño en forma masiva se realizó correctamente.<br/><br/></label>');     
                $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');
            }

            // Se obtiene el id del elmento padre del modulo
            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_kmdesempeno_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_kmdesempeno_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_kmdesempeno_'.Yii::$app->user->identity->id_usuario]:null;

            $params = Yii::$app->request->queryParams;
            $params['params_busqueda'] = $parametros_busqueda;

            $VariableControl = VariableControl::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_var_control = [];
            foreach ($VariableControl as $key => $value) {
                $array_var_control[$value['id_variable_control']] = $value['nombre'];
            }

            $Empleado = Empleado::find()
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados = [];
            foreach ($Empleado as $key => $value) {
                $array_empleados[$value['id_empleado']] = $value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $archivos_cargados = (new IndicadorDesempenoSearch)->registro_archivos();

            $searchModel = new IndicadorDesempenoSearch();
            $dataProvider = $searchModel->search($params);

            return $this->render('ListaKmDesempeno', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Programación y Ejecución de Desempeño',
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'array_var_control' => $array_var_control,
                'array_empleados' => $array_empleados,
                'archivos_cargados' => $archivos_cargados,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Visualizar a detalle programación-ejecución de Desempeño.
     */
    public function actionVerkmdesempeno($id=null){
        try{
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $VariableControl = VariableControl::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_var_control = [];
            foreach ($VariableControl as $key => $value) {
                $array_var_control[$value['id_variable_control']] = $value['nombre'];
            }

            $Empleado = Empleado::find()
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados = [];
            foreach ($Empleado as $key => $value) {
                $array_empleados[$value['id_empleado']] = $value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }
            
            return $this->render('VerKmDesempeno', [
                'model' => (new IndicadorDesempenoSearch)->detalle_registro($id),
                'usuario_creador' => (new Consultas)->usuarioCreador((new IndicadorDesempenoSearch)->detalle_registro($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_indicador_desempeno' =>Yii::$app->request->post('id'),
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle programación-ejecución de Desempeño',
                'array_var_control' => $array_var_control,
                'array_empleados' => $array_empleados,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEliminarkmdesempeno(){
        $transaction = Yii::$app->db->beginTransaction();
         IndicadorDesempeno::deleteAll("CAST(fecha_creacion AS date)=:fecha_creacion", [':fecha_creacion' => Yii::$app->request->post('fecha_archivo')]);
        $transaction->commit();

        $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
        shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');

        return 1;
    }

    protected function findModelKm($id)
    {
        if (($model = IndicadorDesempeno::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionInstrumentoteoria() {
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
            ->All();
            $array_tematica = [];
            foreach ($Tematica as $key => $value) {
                $array_tematica[$value['id_tematica']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_cargo = [];
            foreach ($Cargo as $key => $value) {
                $array_cargo[$value['id_cargo']] = $value['nombre'];
            }

            $TareaTeorica = TareaTeorica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['complemento' => SORT_ASC])
            ->All();
            $array_tarea_teorica = [];
            foreach ($TareaTeorica as $key => $value) {
                $array_tarea_teorica[$value['id_tarea_teorica']] = $value['complemento'];
            }

            return $this->render('BusquedaInstrumentoTeoria', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de instrumentos Teóricos',
                'permisos' => $permisos,
                'array_tematica' => $array_tematica,
                'array_cargo' => $array_cargo,
                'array_tematica' => $array_tematica,
                'array_tarea_teorica'=> $array_tarea_teorica,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionListainstrumentosteoria(){
      try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }
            // Se obtiene el id del elmento padre del modulo
            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_instrumentos_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            Yii::$app->session["humano-param_busqueda_instrumentos_-id_campo-".Yii::$app->user->identity->id_usuario] = '-1';

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_instrumentos_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_instrumentos_'.Yii::$app->user->identity->id_usuario]:null;

            $params = Yii::$app->request->queryParams;
            $params['params_busqueda'] = $parametros_busqueda;
            $params['is_tipo_instrumento'] = '1';

            $searchModel = new CampoSearch();
            $dataProvider = $searchModel->search($params);

            $datos = Yii::$app->request->post();

            return $this->render('ListaInstumentosTeoria', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de instrumentos Teóricos',
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'datos' => $datos,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Visualizar a detalle un instrumento de evaluación teórica.
     */
    public function actionVerinstrumentosteoria($id=null){
        try{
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[1])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $campo = Campo::find()
                ->where("activate=:activate AND id_campo=:id_campo", [":activate" => 1, ":id_campo" => $id])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_campo = [];$instrumentopadre = null;
            foreach ($campo as $key => $value) {
                $array_campo[] = [
                    "id_campo" => $value['attributes']['id_campo'],
                    "tipo_campo" => $value['attributes']['tipo_campo'],
                    "tipo_instrumento" => $value['attributes']['tipo_instrumento'],
                    "id_tematica" => $value['attributes']['id_tematica'],
                    //'extension' => pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION),
                ];

				// echo "<pre>";print_r($value->campoPadres);die;
				foreach($value->campoPadres AS $data){
					if($data->nombre_tabladb_opcion){
						$cond = "WHERE id_$data->nombre_tabladb_opcion = $data->id_opcion";
						$instrumentopadre = $data->campoPadre->label.' - <span style="color:#00000F"><b>'.(new Consultas)->consultarTabla($data->nombre_tabladb_opcion, 'nombre', $cond)[0]['nombre'].'</b></span>';
					}else{
						$instrumentopadre = $data->campoPadre->label.' - <span style="color:#00000F"><b>'.$data->opcion->nombre.'</b></span>';
					}
				}
            }

            $array_asociacioncargo = CampoCargo::find()
                ->andWhere(['id_campo' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociaciontareateorica = CampoTareaTeorica::find()
                ->andWhere(['id_campo' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociacionopcion = CampoOpcion::find()
				->andWhere(['id_campo' => $id])
            ->all();

            $array_asociacionopcioncorrecta = CampoOpcion::find()
                ->andWhere(['id_campo' => $id])
                ->andWhere(['opcion_correcta' => 1])
            ->all();

            return $this->render('VerInstrumentosTeoria', [
                'model' => $this->findModel($id),
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_campo' =>Yii::$app->request->post('id'),
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Instrumento',
                'array_asociacioncargo' => $array_asociacioncargo,
                'array_asociaciontareateorica' => $array_asociaciontareateorica,
                'array_asociacionopcion' => $array_asociacionopcion,
                'array_asociacionopcioncorrecta' => $array_asociacionopcioncorrecta,
                'array_campo' => $array_campo,
                'instrumentopadre' => $instrumentopadre,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Crear un instrumento de evaluación teórica.
     */
    public function actionCrearinstrumentosteoria(){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new Campo();
            if ($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());die;
                $model->codigo = 'CODIGO';
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    // Se actualiza el codigo del campo
                    Campo::updateAll(['codigo' => $model->id_campo], 'id_campo = '.$model->id_campo);

                    //INSERCIÓN DE DATOS QUE LLEGAN EN POST
                    if(Yii::$app->request->post('id_tarea_teorica')){
                        foreach(Yii::$app->request->post('id_tarea_teorica') AS $data){
                            $asociacion = new CampoTareaTeorica();
                            $asociacion->id_campo = $model->id_campo;
                            $asociacion->id_tarea_teorica = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;

                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion tarea teórica a campo: " . print_r($asociacion->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                            }
                        }
                    }

                    foreach(Yii::$app->request->post('id_cargo') AS $data){
                        $asociacion = new CampoCargo();
                        $asociacion->id_campo = $model->id_campo;
                        $asociacion->id_cargo = $data;
                        $asociacion->usuario_id = Yii::$app->user->id;
                        $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion->activate = 1;
                        if(!$asociacion->save()){
                            Yii::error("No se pudo crear asociacion cargo campo: " . print_r($asociacion->getErrors(), true), "error", "application.controller.HumanoController");
                            $transaction->rollback();
							die;
                        }
                    }

					if(Yii::$app->request->post('id_instrumento_padre')){
						$data = explode('||', TRIM(Yii::$app->request->post('id_instrumento_padre')));

						// Si la opcion seleccionada es de una tabla basica
						$partes = explode(':',$data[0]);
						$count = count($partes ?? []);
						if($count > 1){
							$nombre_tabladb_opcion = $partes[0];
							$campo_padre_id = $partes[1];
						}else{
							$campo_padre_id = $partes[0];
							$nombre_tabladb_opcion = null;
						}

						$CampoPadre = new CampoPadre();
						$CampoPadre->id_campo = $model->id_campo;
						$CampoPadre->id_opcion = $data[1];
						$CampoPadre->nombre_tabladb_opcion = $nombre_tabladb_opcion;
						$CampoPadre->campo_padre_id = $campo_padre_id;
						$CampoPadre->usuario_id = Yii::$app->user->id;
						$CampoPadre->fecha_creacion = date('Y-m-d');
						$CampoPadre->activate = 1;
						if(!$CampoPadre->save()){
							Yii::error("No se pudo crear CampoPadre: " . print_r($CampoPadre->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
						}
					}

                    if(Yii::$app->request->post('lista_opciones')){
                        foreach(explode('<||>', TRIM(Yii::$app->request->post('lista_opciones'), '<||>')) AS $data){
                            $string = explode(':CORRECTA', $data);
                            $id_opcion = '';
                            $buscarOpcion = Opcion::find()
                                ->where('TRIM(UPPER(nombre))=:nombre', [':nombre' => trim(strtoupper(base64_decode($string[0])))])
                            ->One();                            
                            if($buscarOpcion){
                                $id_opcion = $buscarOpcion->attributes['id_opcion'];
                            }else{
                                $opcion = new Opcion();
                                $opcion->codigo = null;
                                $opcion->nombre = base64_decode($string[0]);
                                $opcion->fecha_creacion = date('Y-m-d');
                                $opcion->usuario_id = Yii::$app->user->id;
                                $opcion->uso = 3;
                                $opcion->activate = 1;
								$opcion->id_empresa = Yii::$app->request->post('Campo')['id_empresa'];
                                if(!$opcion->save()){
                                    Yii::error("No se pudo crear opcion: " . print_r($opcion->getErrors(), true), "error", "application.controller.HumanoController");
                                    $transaction->rollback();
									die;
                                }
                                $id_opcion = $opcion->id_opcion;

								Opcion::updateAll(['codigo' => $id_opcion], 'id_opcion='.$id_opcion);
							}

                            $asociacion = new CampoOpcion();
                            $asociacion->id_campo = $model->id_campo;
                            $asociacion->id_opcion = $id_opcion;
                            $asociacion->campo_padre_id = 0;
                            $asociacion->opcion_padre_id = 0;
                            $asociacion->opcion_correcta = (count($string)>1)?1:0;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear opción: " . print_r($asociacion->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
								die;
                            }
                        }
                    }

                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta imagen del activo
                    if ($archivo['imagen']['tmp_name']) {
                        $nombre_archivo = $model->id_campo.'.'.pathinfo($archivo['imagen']['name'], PATHINFO_EXTENSION);
                        $model->imagen = UploadedFile::getInstanceByName('imagen');
                        $model->imagen->saveAs('uploads/instrumentoevaluacion/'.$nombre_archivo);
                        $model->imagen = $nombre_archivo;
                        $model->save();
                    }

                    $transaction->commit();
                }

                return $this->redirect(['verinstrumentosteoria', 'id' => $model->id_campo]);
            }

            $TareaTeorica = TareaTeorica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("id_clasificacion=:id_clasificacion", [":id_clasificacion" => 1])
                ->orderBy(['complemento' => SORT_ASC])
            ->All();
            $array_tareas = [];
            foreach ($TareaTeorica as $key => $value) {
                $array_tareas[$value['id_tarea_teorica']] = $value['complemento'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tematicas = [];
            foreach ($Tematica as $key => $value) {
                $array_tematicas[$value['id_tematica']] = $value['nombre'];
            }

            $Opcion = Opcion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 3])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_opciones = [];$array_existentes = [];
            foreach ($Opcion as $key => $value) {
				if(!$array_existentes[$value['nombre']]){
					$array_opciones[$value['id_opcion']] = $value['nombre'];
				}

				$array_existentes[$value['nombre']] = $value['nombre'];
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

            return $this->render('CreareditarInstrumentoTeoria', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Instrumento teórico',
                'permisos' => $permisos,
                'array_tareas' => $array_tareas,
                'array_cargos' => $array_cargos,
                'array_tematicas' => $array_tematicas,
                'array_opciones' => $array_opciones,
                'array_respuestas' => $array_respuestas,
				'array_tablas_basicas' => $array_tablas_basicas,

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Actualizar un instrumento de evaluación teórica.
     */
    public function actionEditarinstrumentosteoria($id=null){
        try {
            date_default_timezone_set('America/Bogota');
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());//die;
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
                    //MODIFICAR ANTERIORES CARGOS INACTIVAR
                    CampoTareaTeorica::updateAll(['activate' => 0], 'id_campo='.$model->id_campo);
                    if(Yii::$app->request->post('id_tarea_teorica')){

                        //INSERCIÓN DE DATOS QUE LLEGAN EN POST TABLA CAMPOTAREATEORICA
                        //Campo::updateAll(['activate' => $model->activate], 'id_campo = '.$model->id_campo); 
                        foreach(Yii::$app->request->post('id_tarea_teorica') AS $data){
                            $asociacion = new CampoTareaTeorica();
                            $asociacion->id_campo = $model->id_campo;
                            $asociacion->id_tarea_teorica = $data;
                            $asociacion->usuario_id = Yii::$app->user->id;
                            $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion->activate = 1;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear asociacion tarea teórica a campo: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                                $transaction->rollback();
                            }
                        }
                    }

                    //MODIFICAR ANTERIORES TAREAS INACTIVAR
                    CampoCargo::updateAll(['activate' => 0], 'id_campo='.$model->id_campo);
                    foreach(Yii::$app->request->post('id_cargo') AS $data){
                        $asociacion = new CampoCargo();
                        $asociacion->id_campo = $model->id_campo;
                        $asociacion->id_cargo = $data;
                        $asociacion->usuario_id = Yii::$app->user->id;
                        $asociacion->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion->activate = 1;
                        if(!$asociacion->save()){
                            Yii::error("No se pudo crear asociacion cargo campo: " . print_r($asociacion->getErrors(), true), "error", "application.controller.DocumentoexternoController");
                            $transaction->rollback();
                        }
                    }

                    //ELIMINAR RELACION ANTERIOR CON LAS OPCIONES
                    $ActualCampoOpciones = CampoOpcion::find()
                        ->where("id_campo=:id_campo", ["id_campo" => $model->id_campo])
                    ->all();
                    foreach ($ActualCampoOpciones as $key => $valueActualOpcion) {
                        CampoOpcion::deleteAll('id_campo=:id_campo', [':id_campo' => $valueActualOpcion->id_campo]);
                    }

                    CampoPadre::deleteAll('id_campo=:id_campo', [':id_campo' => $model->id_campo]);
					if(Yii::$app->request->post('id_instrumento_padre')){
						$data = explode('||', TRIM(Yii::$app->request->post('id_instrumento_padre')));

						// Si la opcion seleccionada es de una tabla basica
						$partes = explode(':',$data[0]);
						$count = count($partes ?? []);
						if($count > 1){
							$nombre_tabladb_opcion = $partes[0];
							$campo_padre_id = $partes[1];
						}else{
							$campo_padre_id = $partes[0];
							$nombre_tabladb_opcion = null;
						}

						$CampoPadre = new CampoPadre();
						$CampoPadre->id_campo = $model->id_campo;
						$CampoPadre->id_opcion = $data[1];
						$CampoPadre->nombre_tabladb_opcion = $nombre_tabladb_opcion;
						$CampoPadre->campo_padre_id = $campo_padre_id;
						$CampoPadre->usuario_id = Yii::$app->user->id;
						$CampoPadre->fecha_creacion = date('Y-m-d');
						$CampoPadre->activate = 1;
						if(!$CampoPadre->save()){
							Yii::error("No se pudo crear CampoPadre: " . print_r($CampoPadre->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
						}
					}

                    if(Yii::$app->request->post('lista_opciones')){
                        foreach(explode('<||>', TRIM(Yii::$app->request->post('lista_opciones'), '<||>')) AS $data){
                            $string = explode(':CORRECTA', $data);
                            $id_opcion = '';
                            // $buscarOpcion = Opcion::findOne(['UPPER(nombre)' => strtoupper(base64_decode($string[0]))]);
                            $buscarOpcion = Opcion::find()
                                ->where('nombre=TRIM(UPPER(:nombre))', [':nombre' => trim(strtoupper(base64_decode($string[0])))])
                            ->One();                            
                            if($buscarOpcion){
                                $id_opcion = $buscarOpcion->attributes['id_opcion'];
                            }else{
                                $opcion = new Opcion();
                                $opcion->codigo = null;
                                $opcion->nombre = base64_decode($string[0]);
                                $opcion->fecha_creacion = date('Y-m-d');
                                $opcion->usuario_id = Yii::$app->user->id;
                                $opcion->uso = 3;
                                $opcion->activate = 1;
                                $opcion->id_empresa = Yii::$app->user->identity->id_empresa;
                                if(!$opcion->save()){
                                    Yii::error("No se pudo crear opcion: " . print_r($opcion->getErrors(), true), "error", "application.controller.HumanoController");
                                    $transaction->rollback();
                                }
                                $id_opcion = $opcion->id_opcion;

								Opcion::updateAll(['codigo' => $id_opcion], 'id_opcion='.$id_opcion);
							}
                        
                            $asociacion = new CampoOpcion();
                            $asociacion->id_campo = $model->id_campo;
                            $asociacion->id_opcion = $id_opcion;
                            $asociacion->campo_padre_id = 0;
                            $asociacion->opcion_padre_id = 0;
                            $asociacion->opcion_correcta = (count($string)>1)?1:0;
                            if(!$asociacion->save()){
                                Yii::error("No se pudo crear opción: " . print_r($asociacion->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                            }
                        }
                    }

                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta imagen del instrumento                    
                    if ($model->imagen && !empty($archivo['tmp_name'])) {
                        $archivo['tmp_name']=null;
                    }

                    if ($model->imagen && !empty($archivo['imagen']['tmp_name'])) {
                        $nombre_archivo = $model->id_campo.'.'.pathinfo($archivo['imagen']['name'], PATHINFO_EXTENSION);
                        $model->imagen = UploadedFile::getInstanceByName('imagen');
                        $model->imagen->saveAs('uploads/instrumentoevaluacion/'.$nombre_archivo);
                        $model->imagen = $nombre_archivo;
                        $model->save();
                    }

                    if (!$model->imagen) {
                        $model->imagen = null;
                        $model->save();
                    }

                    $transaction->commit();
                }

                return $this->redirect(['verinstrumentosteoria', 'id' => $model->id_campo]);
            }

            $TareaTeorica = TareaTeorica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("id_clasificacion=:id_clasificacion", [":id_clasificacion" => 1])
                ->orderBy(['complemento' => SORT_ASC])
            ->All();
            $array_tareas = [];
            foreach ($TareaTeorica as $key => $value) {
                $array_tareas[$value['id_tarea_teorica']] = $value['complemento'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tematicas = [];
            foreach ($Tematica as $key => $value) {
                $array_tematicas[$value['id_tematica']] = $value['nombre'];
            }

            $campo = Campo::find()
                ->where("activate=:activate AND id_campo=:id_campo", [":activate" => 1, ":id_campo" => $id])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_campo = [];
            foreach ($campo as $key => $value) {
                $array_campo[] = [
                    "id_campo" => $value['attributes']['id_campo'],
                    "tipo_campo" => $value['attributes']['tipo_campo'],
                    "tipo_instrumento" => $value['attributes']['tipo_instrumento'],
                    "id_tematica" => $value['attributes']['id_tematica'],
                    //'extension' => pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION),
                ];
            }

            $CampoCargo= CampoCargo::find()
                ->andWhere(['id_campo' => $id])
                ->andWhere(['activate'=>1])
            ->all();
            
            $array_asociacioncargo = [];
            foreach ($CampoCargo as $key => $value) {
                $array_asociacioncargo[] = $value->id_cargo;
            }

            $CampoTareaTeorica = CampoTareaTeorica::find()
                ->andWhere(['id_campo' => $id])
                ->andWhere(['activate'=>1])
            ->all();

            $array_asociaciontareateorica = [];
            foreach ($CampoTareaTeorica as $key => $value) {
                $array_asociaciontareateorica[] = $value->id_tarea_teorica;
            }

            $Opcion = Opcion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 3])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_opciones = [];$array_existentes = [];
            foreach ($Opcion as $key => $value) {
				if(!$array_existentes[$value['nombre']]){
					$array_opciones[$value['id_opcion']] = $value['nombre'];
				}

				$array_existentes[$value['nombre']] = $value['nombre'];
            }

            $CampoOpcion = CampoOpcion::find()
                ->andWhere(['id_campo' => $id])
            ->all();
            $array_asociacionopcion = [];
            foreach ($CampoOpcion as $key => $value) {
                $array_asociacionopcion[$value->id_opcion] = [
                    'id_opcion' => $value->id_opcion,
                    'opcion_correcta' => $value->opcion_correcta
                ];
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

			$array_campo_padre = [];
			foreach($model->campoPadres AS $data){
				if($data->nombre_tabladb_opcion){
					$cond = "WHERE id_$data->nombre_tabladb_opcion = $data->id_opcion";
					$instrumentopadre = (new Consultas)->consultarTabla($data->nombre_tabladb_opcion, 'nombre', $cond);
					$array_campo_padre["$data->nombre_tabladb_opcion:".$data->campoPadre->id_campo.'||'.$data->id_opcion] = $data->campoPadre->label.' - <span style="color:#00000F"><b>'.$instrumentopadre[0]['nombre'].'</b></span>';
				}else{
					$array_campo_padre[$data->campoPadre->id_campo.'||'.$data->opcion->id_opcion] = $data->campoPadre->label.' - <span style="color:#00000F"><b>'.$data->opcion->nombre.'</b></span>';
				}
			}

            return $this->render('CreareditarInstrumentoTeoria', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Instrumento teórico',
                'permisos' => $permisos,
                'array_tareas' => $array_tareas,
                'array_cargos' => $array_cargos,
                'array_tematicas' => $array_tematicas,
                'array_opciones' => $array_opciones,
                'array_respuestas' => $array_respuestas,
                'array_asociacioncargo' => $array_asociacioncargo,
                'array_asociaciontareateorica' => $array_asociaciontareateorica,
                'array_asociacionopcion' => $array_asociacionopcion,
                'array_campo' => $array_campo,
				'array_tablas_basicas' => $array_tablas_basicas,
				'array_campo_padre' => $array_campo_padre,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo busqueda campos
    * Se usa en instrumentos evaluacion
    **/
    public function actionBusquedacamposajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			// echo "<pre>";print_r($_GET['q']);
			$campo = Campo::find()
				->leftJoin('campo_opcion', 'campo_opcion.id_campo = campo.id_campo')
				->leftJoin('opcion', 'opcion.id_opcion = campo_opcion.id_opcion AND opcion.activate=1')
				->Where('tipo_instrumento<>:tipo_instrumento AND campo.activate=:activate',[':tipo_instrumento' => 0, ':activate' => 1])
				->andWhere("opcion.nombre like '%".$_GET['q']."%' OR campo.label like '%".$_GET['q']."%'")
			->All();
			$array_data = [];
			foreach($campo AS $data){
				foreach($data->campoOpcions AS $opcion){
					$array_data[$data->id_campo.'||'.$opcion->opcion->id_opcion] = [
						'id' => $data->id_campo.'||'.$opcion->opcion->id_opcion,
						'campo' => $data->label,
						'opcion' => $opcion->opcion->nombre,
					];
				}
			}

			$tablas = Campo::find()
				->select('id_campo, label, nombre_tabladb, campo_tabladb')
				->Where("campo.label like '%".$_GET['q']."%' AND campo.activate=:activate",[':activate' => 1])
			->All();
			$opcion = '';
			foreach($tablas AS $data){
				$campo_tabladb = 'id_'.$data['nombre_tabladb'].','.$data['campo_tabladb'];
				$datatabla = (new Consultas)->consultarTabla($data['nombre_tabladb'], $campo_tabladb);
				// echo "datatabla : ";print_r($datatabla);
				foreach($datatabla AS $values){
					$array_data[$data->id_campo.'||'.$values['id_'.$data['nombre_tabladb']]] = [
						'id' => "$data[nombre_tabladb]:".$data->id_campo.'||'.$values['id_'.$data['nombre_tabladb']],
						'campo' => $data->label,
						'opcion' => $values['nombre'],
					];
				}
			}
// echo "array_data 2 : ";print_r($array_data);die;
			return $tareas['results'] = $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Finds the Localidad model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Localidad the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Campo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
    
    //ACCIONES REFERENTES A LA DEFINICIÓN DE PRUEBAS

    /**
     *  Buscador de pruebas definidas
     */

    public function actionDefinicionprueba($id_elemento=null){
        try {
            if(!$id_elemento){
                $id_elemento=Yii::$app->request->get('id');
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
            ->All();
            $array_tematica = [];
            foreach ($Tematica as $key => $value) {
                $array_tematica[$value['id_tematica']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_cargo = [];
            foreach ($Cargo as $key => $value) {
                $array_cargo[$value['id_cargo']] = $value['nombre'];
            }

            $tipo_prueba = ClaseDocumento::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 4])
            ->All();
            $array_tipo_prueba = [];
            foreach ($tipo_prueba as $key => $value) {
                $array_tipo_prueba[$value['id_clase_documento']] = $value['nombre'];
            }

            $nombre_prueba = DefinicionPrueba::find()
                ->distinct()
                ->select('nombre')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_nombre_prueba = [];
            foreach ($nombre_prueba as $key => $value) {
                $array_nombre_prueba[$value['nombre']] = $value['nombre'];
            }

            $codigo_prueba = DefinicionPrueba::find()
                ->distinct()
                ->select('codigo')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_codigo_prueba = [];
            foreach ($codigo_prueba as $key => $value) {
                $array_codigo_prueba[$value['codigo']] = $value['codigo'];
            }

            return $this->render('BusquedaDefinicionPrueba', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de definición pruebas',
                'permisos' => $permisos,
                'array_tematica' => $array_tematica,
                'array_cargo' => $array_cargo,
                'array_tipo_prueba'=> $array_tipo_prueba,
                'array_nombre_prueba'=> $array_nombre_prueba,
                'array_codigo_prueba'=> $array_codigo_prueba,
                'id_elemento'=> $id_elemento,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     *  Lista de pruebas definidas
     */

    public function actionListadefinicionprueba($id_elemento=null){
        try {
            if(!$id_elemento){
				if(Yii::$app->request->post('id_elemento')){
					$id_elemento = Yii::$app->request->post('id_elemento');
				}

				if(Yii::$app->request->get('params')['id_elemento']){
					$id_elemento = Yii::$app->request->get('params')['id_elemento'];
				}
            }

            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $datos = Yii::$app->request->post();

            // Se obtienen los valores seleccionados en el filtro
            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_def_prueba_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            Yii::$app->session["humano-param_busqueda_def_prueba_-id_definicion_prueba-".Yii::$app->user->identity->id_usuario] = '-1';

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_def_prueba_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_def_prueba_'.Yii::$app->user->identity->id_usuario]:null;

            return $this->render('ListaDefinicionPrueba', [
                'id_modulo' => $id_modulo['id_elemento'],
                'items' => (new Consultas)->definicionPrueba(Yii::$app->request->post(),'index'),
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de definición pruebas',
                'permisos' => $permisos,
                'id_formulario' => $respuesta['key'],
                'id_elemento'=> $id_elemento,
                'datos' => $datos,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Crear una nueva definición de pruebas
     */
    public function actionCreardefinicionprueba($id_elemento=null){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new DefinicionPrueba();

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){ 
                    // //INSEERCIÓN DE DATOS QUE LLEGAN EN POST
                    if(Yii::$app->request->post('admision')=='on'){
                        DefinicionPrueba::updateAll(['admision'=>1], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }

                    if(Yii::$app->request->post('encuesta')=='on'){
                        DefinicionPrueba::updateAll(['encuesta'=>1], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }

                    //CREAR O IDENTIFICAR LAS RELACIONES DE LAS PREGUNTAS CON EL ELEMENTO MENU (Instrumentos evaluación)
                    if(Yii::$app->request->post('cant_preguntas')>0){
                        for ($i=1; $i <= Yii::$app->request->post('cant_preguntas'); $i++) { 
                            if(Yii::$app->request->post('select_pregunta_'.$i)){
                                $asociacion_ele_men_cam = new ElementoMenuCampo();
                                $asociacion_ele_men_cam->id_campo = Yii::$app->request->post('select_pregunta_'.$i);
                                $asociacion_ele_men_cam->id_elemento = $id_elemento;
                                if(Yii::$app->request->post('preg_obligatoria_'.$i)){
                                    $asociacion_ele_men_cam->obligatorio = 1;
                                }else{
                                    $asociacion_ele_men_cam->obligatorio = 0;
                                }
                                $asociacion_ele_men_cam->cell_bootstrap = 12;
                                $asociacion_ele_men_cam->salto = 'S';
                                $asociacion_ele_men_cam->visible = 1;
                                $asociacion_ele_men_cam->orden = $i;
                                $asociacion_ele_men_cam->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
                                $asociacion_ele_men_cam->fecha_creacion = date('Y-m-d H:i:s');
                                $asociacion_ele_men_cam->activate =1 ;
                                $asociacion_ele_men_cam->id_definicion_prueba = $model->id_definicion_prueba;
                                $asociacion_ele_men_cam->usuario_id = Yii::$app->user->id ;


                                if(!$asociacion_ele_men_cam->save()){
                                    Yii::error("No se pudo crear asociaciones de elemento menu campos " . print_r($asociacion_ele_men_cam->getErrors(), true), "error", "application.controller.HumanoController");
                                    $transaction->rollback();
                                    $respuesta_error = 'No se pudo crear asociaciones de elemento menu campos. Contacte con el administrador';
                                    return $this->render('error-transaction', [
                                        'id_modulo' => $id_modulo['id_elemento'],
                                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                        'message' => $respuesta_error,
                                    ]);
                                }
                            }
                        }
                    }


                    //INCERSION DE LA RELACION DE CARGOS CON LA PRUEBA
                    foreach(Yii::$app->request->post('id_cargo') AS $data){
                        $asociacion_cargos = new DefinicionPruebaCargo();
                        $asociacion_cargos->id_definicion_prueba = $model->id_definicion_prueba;
                        $asociacion_cargos->id_cargo = $data;
                        $asociacion_cargos->usuario_id = Yii::$app->user->id;
                        $asociacion_cargos->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion_cargos->activate = 1;
                        if(!$asociacion_cargos->save()){
                            $transaction->rollback();
                            Yii::error("No se pudo crear asociaciones  definicion cargos " . print_r($asociacion_cargos->getErrors(), true), "error", "application.controller.HumanoController");
                            $respuesta_error = 'No se pudo crear crear asociaciones definicion cargos. Contacte con el administrador';
                            return $this->render('error-transaction', [
                                'id_modulo' => $id_modulo,
                                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                'message' => $respuesta_error,
                            ]);
                        }
                    }

                    //INCERSION DE LOS CAMPOS EN ELEMENTO MENU CAMPO DEFINICION PRUEBA
                    for ($i=1; $i <= Yii::$app->request->post('cant_preguntas'); $i++) { 
                        if(Yii::$app->request->post('select_pregunta_'.$i)){
                            $asociacion_ele_men_cam_def_pru = new EleMenCamDefPru();
                            $asociacion_ele_men_cam_def_pru->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
                            $asociacion_ele_men_cam_def_pru->id_elemento = $id_elemento;
                            $asociacion_ele_men_cam_def_pru->id_campo = Yii::$app->request->post('select_pregunta_'.$i);
                            $asociacion_ele_men_cam_def_pru->id_definicion_prueba = $model->id_definicion_prueba;
                            $asociacion_ele_men_cam_def_pru->peso = Yii::$app->request->post('peso_pregunta_'.$i);
                            $asociacion_ele_men_cam_def_pru->usuario_id = Yii::$app->user->id;
                            $asociacion_ele_men_cam_def_pru->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_ele_men_cam_def_pru->activate = 1;

                            if(!$asociacion_ele_men_cam_def_pru->save()){
                                Yii::error("No se pudo crear asociaciones elemento_menu_campo_definicion_prueba " . print_r($asociacion_ele_men_cam_def_pru->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones elemento_menu_campo_definicion_prueba. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                        
                    }

                    //INCERSION DE TEMÁTICAS Y PESOS EN LA PRUEBA
                    for ($i=1; $i <= Yii::$app->request->post('cant_tematicas'); $i++) {
                        if(Yii::$app->request->post('select_tematica_'.$i)){
                            $asociacion_tematicas = new DefinicionPruebaTematica();
                            $asociacion_tematicas->id_definicion_prueba = $model->id_definicion_prueba;
                            $asociacion_tematicas->id_tematica = Yii::$app->request->post('select_tematica_'.$i);
                            $asociacion_tematicas->peso_tematica = Yii::$app->request->post('peso_tematica_'.$i);
                            $asociacion_tematicas->usuario_id = Yii::$app->user->id;
                            $asociacion_tematicas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_tematicas->activate = 1;

                            if(!$asociacion_tematicas->save()){
                                Yii::error("No se pudo crear asociaciones de la prueba con tematicas " . print_r($asociacion_tematicas->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociacionesde la prueba con tematicas. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['verdefinicionprueba', 'id' => $model->id_definicion_prueba, 'id_elemento' => $id_elemento]);
                    // return $this->redirect(['listadefinicionprueba']);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear la definición de prueba. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }            
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Opcion = Opcion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 3])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_opciones = [];
            foreach ($Opcion as $key => $value) {
                $array_opciones[$value['id_opcion']] = $value['nombre'];
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tematicas = [];
            foreach ($Tematica as $key => $value) {
                $array_tematicas[$value['id_tematica']] = $value['nombre'];
            }

            $Tipo_prueba = ClaseDocumento::find()
                ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 4])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_prueba = [];
            foreach ($Tipo_prueba as $key => $value) {
                $array_tipo_prueba[$value['id_clase_documento']] = $value['nombre'];
            }

            return $this->render('CreareditarDefinicionPrueba', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Definición prueba',
                'permisos' => $permisos,
                'array_tareas' => $array_tareas,
                'array_cargos' => $array_cargos,
                'array_tematicas' => $array_tematicas,
                'array_opciones' => $array_opciones,
                'array_tipo_prueba' => $array_tipo_prueba,
                'id_elemento'=> $id_elemento

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Crear una nueva definición de pruebas
     */
    public function actionEditardefinicionprueba($id=null,$id_elemento=null){
        try {

            if(!$id){
                $id = Yii::$app->request->post('id');
            }

            if(!$id_elemento){
                $id_elemento=Yii::$app->request->post('id_elemento');
            }

            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModeldefinicionprueba($id);

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					// echo "<pre>";print_r(Yii::$app->request->post());//die;

                    // INSERCIÓN DE DATOS QUE LLEGAN EN POST
                    if(Yii::$app->request->post('admision')=='on'){
						DefinicionPrueba::updateAll(['admision'=>1], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }else{ 
						DefinicionPrueba::updateAll(['admision'=>0], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }

                    if(Yii::$app->request->post('clase_encuesta')=='1'){ 
						DefinicionPrueba::updateAll(['encuesta'=>1], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }else{ 
						DefinicionPrueba::updateAll(['encuesta'=>0], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    }

                    //CREAR O IDENTIFICAR LAS RELACIONES DE LAS PREGUNTAS CON EL ELEMENTO MENU (Instrumentos evaluación)
					ElementoMenuCampo::updateAll(['activate'=>0], 'id_definicion_prueba = '.$model->id_definicion_prueba);
                    if(Yii::$app->request->post('cant_preguntas')>0){
						foreach(explode(',', Yii::$app->request->post('orden')) AS $orden => $i){
                            if(Yii::$app->request->post('select_pregunta_'.$i)){
                                $asociacion_ele_men_cam = new ElementoMenuCampo();
                                $asociacion_ele_men_cam->id_campo = Yii::$app->request->post('select_pregunta_'.$i);
                                $asociacion_ele_men_cam->id_elemento = $id_elemento;
                                if(Yii::$app->request->post('preg_obligatoria_'.$i)){
                                    $asociacion_ele_men_cam->obligatorio = 1;
                                }else{
                                    $asociacion_ele_men_cam->obligatorio = 0;
                                }
                                $asociacion_ele_men_cam->cell_bootstrap = 12;
                                $asociacion_ele_men_cam->salto = 'S';
                                $asociacion_ele_men_cam->visible = 1;
                                $asociacion_ele_men_cam->orden = $orden+1;
                                $asociacion_ele_men_cam->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
                                $asociacion_ele_men_cam->fecha_creacion = date('Y-m-d H:i:s');
                                $asociacion_ele_men_cam->activate = 1;
                                $asociacion_ele_men_cam->id_definicion_prueba = $model->id_definicion_prueba;
                                $asociacion_ele_men_cam->usuario_id = Yii::$app->user->id ;
                                if(!$asociacion_ele_men_cam->save()){
                                    Yii::error("No se pudo crear asociaciones de elemento menu campos " . print_r($asociacion_ele_men_cam->getErrors(), true), "error", "application.controller.HumanoController");
                                    $transaction->rollback();
                                    $respuesta_error = 'No se pudo crear asociaciones de elemento menu campos. Contacte con el administrador';
                                    return $this->render('error-transaction', [
                                        'id_modulo' => $id_modulo['id_elemento'],
                                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                        'message' => $respuesta_error,
                                    ]);
                                }
                            }
                        }
                    }

                    DefinicionPruebaCargo::updateAll(['activate'=>0], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    // DefinicionPruebaCargo::deleteAll('id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);

					//INSERCION DE LA RELACION DE CARGOS CON LA PRUEBA
                    foreach(Yii::$app->request->post('id_cargo') AS $data){
                        $asociacion_cargos = new DefinicionPruebaCargo();
                        $asociacion_cargos->id_definicion_prueba = $model->id_definicion_prueba;
                        $asociacion_cargos->id_cargo = $data;
                        $asociacion_cargos->usuario_id = Yii::$app->user->id;
                        $asociacion_cargos->fecha_creacion = date('Y-m-d H:i:s');
                        $asociacion_cargos->activate = 1;
                        if(!$asociacion_cargos->save()){
                            $transaction->rollback();
                            Yii::error("No se pudo crear asociaciones  definicion cargos " . print_r($asociacion_cargos->getErrors(), true), "error", "application.controller.HumanoController");
                            $respuesta_error = 'No se pudo crear crear asociaciones definicion cargos. Contacte con el administrador';
                            return $this->render('error-transaction', [
                                'id_modulo' => $id_modulo,
                                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                'message' => $respuesta_error,
                            ]);
                        }
                    }

                    EleMenCamDefPru::updateAll(['activate'=>0], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    // EleMenCamDefPru::deleteAll('id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);

					//INSERCION DE LOS CAMPOS EN ELEMENTO MENU CAMPO DEFINICIO PRUEBA
					foreach(explode(',', Yii::$app->request->post('orden')) AS $orden => $i){
                        if(Yii::$app->request->post('select_pregunta_'.$i)){
                            $asociacion_ele_men_cam_def_pru = new EleMenCamDefPru();
                            $asociacion_ele_men_cam_def_pru->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
                            $asociacion_ele_men_cam_def_pru->id_elemento = $id_elemento;
                            $asociacion_ele_men_cam_def_pru->id_campo = Yii::$app->request->post('select_pregunta_'.$i);
                            $asociacion_ele_men_cam_def_pru->id_definicion_prueba = $model->id_definicion_prueba;
                            $asociacion_ele_men_cam_def_pru->peso = Yii::$app->request->post('peso_pregunta_'.$i);
                            $asociacion_ele_men_cam_def_pru->usuario_id = Yii::$app->user->id;
                            $asociacion_ele_men_cam_def_pru->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_ele_men_cam_def_pru->activate = 1;
                            if(!$asociacion_ele_men_cam_def_pru->save()){
                                Yii::error("No se pudo crear asociaciones elemento_menu_campo_definicion_prueba " . print_r($asociacion_ele_men_cam_def_pru->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones elemento_menu_campo_definicion_prueba. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    DefinicionPruebaTematica::updateAll(['activate'=>0], 'id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);
                    // DefinicionPruebaTematica::deleteAll('id_definicion_prueba=:id_definicion_prueba', [':id_definicion_prueba' => $model->id_definicion_prueba]);

					//INSERCION DE TEMÁTICAS Y PESOS EN LA PRUEBA
					foreach(explode(',', Yii::$app->request->post('orden')) AS $orden => $i){
                        if(Yii::$app->request->post('select_tematica_'.$i)){
                            $asociacion_tematicas = new DefinicionPruebaTematica();
                            $asociacion_tematicas->id_definicion_prueba = $model->id_definicion_prueba;
                            $asociacion_tematicas->id_tematica = Yii::$app->request->post('select_tematica_'.$i);
                            $asociacion_tematicas->peso_tematica = Yii::$app->request->post('peso_tematica_'.$i);
                            $asociacion_tematicas->usuario_id = Yii::$app->user->id;
                            $asociacion_tematicas->fecha_creacion = date('Y-m-d H:i:s');
                            $asociacion_tematicas->activate = 1;

                            if(!$asociacion_tematicas->save()){
                                Yii::error("No se pudo crear asociaciones de la prueba con tematicas " . print_r($asociacion_tematicas->getErrors(), true), "error", "application.controller.HumanoController");
                                $transaction->rollback();
                                $respuesta_error = 'No se pudo crear asociaciones de la prueba con tematicas. Contacte con el administrador';
                                return $this->render('error-transaction', [
                                    'id_modulo' => $id_modulo['id_elemento'],
                                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                                    'message' => $respuesta_error,
                                ]);
                            }
                        }
                    }

                    $transaction->commit();
                    return $this->redirect(['verdefinicionprueba', 'id' => $model->id_definicion_prueba, 'id_elemento' => $id_elemento]);
                    // return $this->redirect(['listadefinicionprueba']);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear la definición de prueba. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear definición prueba',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }            
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $Opcion = Opcion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 3])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_opciones = [];
            foreach ($Opcion as $key => $value) {
                $array_opciones[$value['id_opcion']] = $value['nombre'];
            }

            $Tematica = Tematica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andwhere("uso=:uso", [":uso" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tematicas = [];
            foreach ($Tematica as $key => $value) {
                $array_tematicas[$value['id_tematica']] = $value['nombre'];
            }

            $Tipo_prueba = ClaseDocumento::find()
                ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 4])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_prueba = [];
            foreach ($Tipo_prueba as $key => $value) {
                $array_tipo_prueba[$value['id_clase_documento']] = $value['nombre'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos = [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] = $value['nombre'];
            }

            $CampoCargo= DefinicionPruebaCargo::find()
                ->andWhere(['id_definicion_prueba' => $id])
                ->andWhere(['activate'=>1])
            ->all();
            
            $array_asociacioncargo = [];
            foreach ($CampoCargo as $key => $value) {
                $array_asociacioncargo[] = $value->id_cargo;
            }

            $array_seccion = (new Users)->seccionesPruebasDefinidas($id);

            return $this->render('CreareditarDefinicionPrueba', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Definición prueba',
                'permisos' => $permisos,
                'array_tareas' => $array_tareas,
                'array_cargos' => $array_cargos,
                'array_tematicas' => $array_tematicas,
                'array_opciones' => $array_opciones,
                'array_tipo_prueba' => $array_tipo_prueba,
                'array_asociacioncargo' => $array_asociacioncargo,
                'array_seccion' => $array_seccion,
                'id_elemento'=> $id_elemento

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     *  Formulario para ver una prueba
     */

    public function actionVerdefinicionprueba($id=null,$id_elemento=null){
        if(!$id){
            $id = Yii::$app->request->post('id');
        }

        if(!$id_elemento){
            $id_elemento=Yii::$app->request->post('id_elemento');
        }

        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }
        // Se obtiene el id del elmento padre del modulo

        $id_modulo = elemento_menu::find()
            ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
        ->One();

        $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);

        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $Evaluado = Empleado::find()
            ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $datos['id_persona_evaluada']])
            ->orderBy(['nombre' => SORT_ASC])
        ->One(); 

        $model=$this->findModeldefinicionprueba($id);
        $array_seccion = (new Users)->seccionesPruebasDefinidas($id);

        $Tipo_prueba = ClaseDocumento::find()
            ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 4])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();

        $array_tipo_prueba = [];
        foreach ($Tipo_prueba as $key => $value) {
            $array_tipo_prueba[$value['id_clase_documento']] = $value['nombre'];
        }

        $CampoCargo= DefinicionPruebaCargo::find()
            ->andWhere(['id_definicion_prueba' => $id])
            ->andWhere(['activate'=>1])
        ->all();
        
        $array_asociacioncargo ='';
        foreach ($CampoCargo as $key => $value) {
            $array_asociacioncargo .=$value->cargo->nombre.', ';
        }

        return $this->render('VerDefinicionPrueba', [
            'model' => $model,
            'id_modulo' => $id_modulo['id_elemento'],
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
            'permisos' => $permisos,
            'id_tipo_prueba' => $id,
            'array_seccion' => $array_seccion,
            'id_elemento' => $id_elemento,
            'array_tipo_prueba' => $array_tipo_prueba,
            'cargos' => trim($array_asociacioncargo, ', '),
        ]);
    }

    /**
    * Consulta preguntas de una tematica elegida
    **/
    public function actionPreguntasxcampoytematica(){
        try {
            $cargos='';
            foreach (Yii::$app->request->post('cargos') as $key => $value) {
                $cargos.=$value.",";
            }

            $condicion_cargos=rtrim($cargos, ",");
            $array_preguntas= (new Consultas)->preguntasPrueba(Yii::$app->request->post('tematica'), $condicion_cargos);

            if($array_preguntas){
                return json_encode(array('success' => 1, 'msg' => $array_preguntas));
            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>No se han encontrado preguntas de la temática seleccionada con los cargos seleccionados.</label>')); 
            }

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Consulta preguntas de una tematica elegida
    **/
    public function actionCargosxprueba(){
        try {

            if(Yii::$app->request->post('id_definicion_prueba')){

                if(!Yii::$app->request->post('permiso')){
                    $cond=' AND empleado.id_empleado='.Yii::$app->user->identity->empleado_id;
                }
                $Empleado = Empleado::find()
                    ->innerJoin("empleado_cargo", "empleado_cargo.id_empleado=empleado.id_empleado" )
                    ->innerJoin("cargo", "cargo.id_cargo=empleado_cargo.id_cargo AND cargo.activate=1" )
                    ->innerJoin("definicion_prueba_cargo", "definicion_prueba_cargo.id_cargo=cargo.id_cargo AND definicion_prueba_cargo.id_definicion_prueba=".Yii::$app->request->post('id_definicion_prueba') )
                    ->where("empleado.activate=:activate", [":activate" => 1])
                    ->andWhere("cargo.id_empresa=:id_empresa $cond", [":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->All();


                $array_empleado = [];
                foreach ($Empleado as $key => $value) {
                    $array_empleado[$value['id_empleado']] = $value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
                }

                if($array_empleado){
                    return json_encode(array('success' => 1, 'msg' => $array_empleado));
                }else{
                    return json_encode(array('success' => 0, 'msg' => '<label>No se han encontrado empleados para realizar el tipo de prueba seleccionada</label>')); 
                }

            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>No ha seleccionado ninguna prueba.</label>')); 
            }

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }


    /**
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Novedar the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModeldefinicionprueba($id)
    {
        if (($model = DefinicionPrueba::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('The requested page does not exist.');
    }


    //ACCIONES REFERENTES A LA REALIZACIÓN Y CARGUE DE PRUEBAS

    /**
     * Direccionar la carga de prueba
     */
    public function actionCargarprueba() {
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(['busquedaprueba', 'id_form' => 2]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Redireccionar la realización de pruebas.
     */
    public function actionRealizarprueba() {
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(['busquedaprueba', 'id_form' => 1]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Buscar pruebas.
     */
    public function actionBusquedaprueba($id_form) {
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Prueba = DefinicionPrueba::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_prueba = [];
            foreach ($Prueba as $key => $value) {
                $array_prueba[$value['id_definicion_prueba']] = $value['nombre'];
            }

            $Empleado = Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_empleado = [];
            foreach ($Empleado as $key => $value) {
                $array_empleado[$value['id_empleado']] = $value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $GrupoTrabajo = Prueba::find()
                ->distinct()
                ->select('grupo_trabajo')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_grupo_trabajo = [];
            foreach ($GrupoTrabajo as $key => $value) {
                $array_grupo_trabajo[$value['grupo_trabajo']] = $value['grupo_trabajo'];
            }

            $Estado = Prueba::find()
                ->distinct()
                ->select('estado_prueba')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_estado_prueba = [];
            foreach ($Estado as $key => $value) {
                $array_estado_prueba[$value['estado_prueba']] = $value['estado_prueba'];
            }

            $TipoPrueba = Prueba::find()
                ->distinct()
                ->select('tipo_prueba')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_tipo_prueba = [];
            foreach ($TipoPrueba as $key => $value) {
                $array_tipo_prueba[$value['tipo_prueba']] = $value['tipo_prueba'];
            }


            $modelo = DefinicionPrueba::find()
                ->where("id_definicion_prueba<>:id_definicion_prueba AND activate=:activate", [":id_definicion_prueba" => 0, ":activate" => 1])
            ->All();
            $array_modelo_prueba = [];
            foreach ($modelo as $key => $value) {
                $array_modelo_prueba[$value['id_definicion_prueba']] = $value['nombre'];
            }

            return $this->render('BuscadorPruebas', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Pruebas',
                'permisos' => $permisos,
                'array_prueba' => $array_prueba,
                'array_empleado' => $array_empleado,
                'array_grupo_trabajo' => $array_grupo_trabajo,
                'array_tipo_prueba' => $array_tipo_prueba,
                'array_modelo_prueba' => $array_modelo_prueba,
                'array_estado_prueba' => $array_estado_prueba,
                'id_form' => $id_form,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Lista de pruebas según filtro.
     */
    public function actionListapruebas(){
        try {
            $creacion_cargue=[];
            if(Yii::$app->request->post('id_form')==1 || $_GET['id_form'] ==1 ){
                $creacion_cargue=['id'=>1, 'proceso'=>'REALIZAR PRUEBA'];
                $_SESSION['humano-formulario'.Yii::$app->user->identity->id_usuario] =  $creacion_cargue;

            }elseif(Yii::$app->request->post('id_form')==2 || $_GET['id_form'] ==2){
                $creacion_cargue=['id'=>2, 'proceso'=>'CARGAR PRUEBA'];
                $_SESSION['humano-formulario'.Yii::$app->user->identity->id_usuario] =  $creacion_cargue;
            }

            $creacion_cargue = isset($_SESSION['humano-formulario'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-formulario'.Yii::$app->user->identity->id_usuario]:null;

            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);

            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_pruebas_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            Yii::$app->session["humano-param_busqueda_pruebas_-id_prueba-".Yii::$app->user->identity->id_usuario] = '-1';

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_pruebas_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_pruebas_'.Yii::$app->user->identity->id_usuario]:null;

            $params = Yii::$app->request->queryParams;
            $params['params_busqueda'] = $parametros_busqueda;

			// Permiso para visualizar todas las pruebas
            if(!isset($permisos[37])){
                $params['id_persona'] = Yii::$app->user->identity->empleado_id;
            }            
            $searchModel = new PruebaSearch();
            $dataProvider = $searchModel->search($params);

            $datos = Yii::$app->request->post();

            $Empleado = Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_empleado = [];
            foreach ($Empleado as $key => $value) {
                $array_empleado[$value['id_empleado']] = $value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $GrupoTrabajo = Prueba::find()
                ->distinct()
                ->select('grupo_trabajo')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_grupo_trabajo = [];
            foreach ($GrupoTrabajo as $key => $value) {
                $array_grupo_trabajo[$value['grupo_trabajo']] = $value['grupo_trabajo'];
            }

            $Estado = Prueba::find()
                ->distinct()
                ->select('estado_prueba')
            ->All();
            $array_estado_prueba = [];
            foreach ($Estado as $key => $value) {
                $array_estado_prueba[$value['estado_prueba']] = $value['estado_prueba'];
            }

            $modelo_filtro = Prueba::find()
                ->distinct()
                ->select('tipo_prueba')
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_modelo_prueba_filtro = [];
            foreach ($modelo_filtro as $key => $value) {
                $array_modelo_prueba_filtro[$value['tipo_prueba']] = $value['tipo_prueba'];
            }

            $modelo = DefinicionPrueba::find()
                ->where("id_definicion_prueba<>:id_definicion_prueba AND activate=:activate", [":id_definicion_prueba" => 0, ":activate" => 1])
            ->All();
            $array_modelo_prueba = [];
            foreach ($modelo as $key => $value) {
                $array_modelo_prueba[$value['id_definicion_prueba']] = $value['nombre'];
            }

            return $this->render('ListaPruebas', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Pruebas',
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'datos' => $datos,
                'creacion_cargue' => $_SESSION['humano-formulario'.Yii::$app->user->identity->id_usuario],
                'array_empleado' => $array_empleado,
                'array_grupo_trabajo' => $array_grupo_trabajo,
                'array_modelo_prueba' => $array_modelo_prueba,
                'array_estado_prueba' => $array_estado_prueba,
                'array_modelo_prueba_filtro' => $array_modelo_prueba_filtro,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     *  Formulario pare realizar une nueva prueba
     */
    public function actionRealizaprueba()
    {
       $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }
        // Se obtiene el id del elmento padre del modulo

        $id_modulo = elemento_menu::find()
            ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
        ->One();

        $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $datos=Yii::$app->request->post();
        $Evaluado = Empleado::find()
            ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $datos['id_persona_evaluada']])
            ->orderBy(['nombre' => SORT_ASC])
        ->One(); 

        $array_seccion = (new Users)->seccionesPruebasDefinidas($datos['id_tipo_prueba']);
        $model = new Prueba();
        if(!Yii::$app->request->post('id_persona_evaluada')){
			// echo"<pre>post :";print_r(Yii::$app->request->post());//die;
            if ($model->load(Yii::$app->request->post())){
                $transaction = Yii::$app->db->beginTransaction();
				Prueba::updateAll(['activate' => 0], 'id_tipo_prueba = '.Yii::$app->request->post('Prueba')['id_tipo_prueba'].' AND id_evaluado = '.Yii::$app->request->post('Prueba')['id_evaluado']);
                if($model->save()){
                    Prueba::updateAll(['activate' => 1,'codigo' => $model->id_prueba], 'id_prueba = '.$model->id_prueba);
                    $array_respuestas_multiple=array_filter(json_decode(base64_decode(Yii::$app->request->post('checkbox'))));

                    $campos_evaluados=[]; //Variable para que no se repita el registro por pregunta si tiene mas respuesta
                    // Datos iniciales para los cálculos de la prueba.
                    $calificacion_prueba=0;

                    // Recorre temáticas
                    foreach ($array_seccion as $key => $value) {
                        $calificacion_tematica=100; //Esto pesa la suma de las preguntas por temática
                        $calificacion_obtenida=0;
                        $Total_tematica=0;

                        //Revisar preguntas por temática
                        foreach ($value['campos'] as $id_pregunta => $atributos_pregunta) {
							if(Yii::$app->request->post($id_pregunta)){
								//Se guardan resultados por pregunta
								$model_resultado = new ResultadoPruebaCampo();
								$model_resultado->id_prueba = $model->id_prueba;
								$model_resultado->id_tematica = $key;
								$model_resultado->tematica = $value['nombre'];
								$model_resultado->peso_tematica = $value['peso_tematica'] ;
								$model_resultado->id_campo = $id_pregunta;
								$model_resultado->campo = $atributos_pregunta['texto_campo'];
								$model_resultado->peso_campo = $atributos_pregunta['peso_opcion'];
								$model_resultado->campo_obligatorio = $atributos_pregunta['obligatorio_campo'];;

								$model_resultado->id_definicion_prueba = $datos['id_tipo_prueba'];
								$model_resultado->id_empresa = Yii::$app->user->identity->id_empresa;
								$model_resultado->grupo_trabajo = Yii::$app->request->post('Prueba')['grupo_trabajo'];
								$model_resultado->observacion = Yii::$app->request->post('observacion-'.$id_pregunta);

								//Se define la calificación mínima para aprobar
								$Definicion_prueba_realizada = DefinicionPrueba::find()
									->where("id_definicion_prueba=:id_definicion_prueba", [":id_definicion_prueba" => $datos['id_tipo_prueba']])
								->One();
								//Se define como se evalua la pregunta según su tipo
								//Se revisan las opciones de cada pregunta y se define si están todas seleccionadas para dar su valor

								switch ($atributos_pregunta['tipo_campo_campo']){
									case 'radio':
										foreach ($atributos_pregunta['opciones'] as $id_opcion => $atributos_opcion) {
											if($atributos_opcion['value_opcion']==Yii::$app->request->post('id_opcion-'.$id_pregunta)){
												$model_resultado->valor = Yii::$app->request->post('texto-'.$id_pregunta)?Yii::$app->request->post('texto-'.$id_pregunta):'-' ;

												if($atributos_opcion['opcion_correcta']==1){
													$model_resultado->calificacion = $atributos_pregunta['peso_opcion'];
												}else{
													$model_resultado->calificacion = 0 ;
												}
											}

											$calificacion_obtenida=$calificacion_obtenida+$model_resultado->calificacion;
										}
									break;
									case 'select': case 'tablabasica':
										foreach ($atributos_pregunta['opciones'] as $id_opcion => $atributos_opcion) {
											if($atributos_opcion['value_opcion'] == Yii::$app->request->post($id_pregunta)){
												$model_resultado->valor = $atributos_opcion['texto_opcion'];

												if($atributos_opcion['opcion_correcta']==1){
													$model_resultado->calificacion = $atributos_pregunta['peso_opcion'];
												}else{
													$model_resultado->calificacion = 0;
												}
											}
											$calificacion_obtenida=$calificacion_obtenida+$model_resultado->calificacion;
										}	
									break;
									case 'checkbox':
	// echo"<pre>atributos_pregunta : ";print_r($atributos_pregunta);die;
	// echo"<pre>array_respuestas_multiple : ";print_r($array_respuestas_multiple);
	// echo '<br/>id_pregunta '.Yii::$app->request->post($id_pregunta);
										$respuesta_correcta="S";
										$cant_respuestas_correctas=0;
										$cant_aciertos=0;
										$valores=[];
										foreach ($atributos_pregunta['opciones'] as $id_opcion => $atributos_opcion) {
											foreach ($array_respuestas_multiple as $id_opcion_seleccionada => $id_preg) {
												if($id_opcion == $id_opcion_seleccionada){
													$valores[$atributos_opcion['texto_opcion']]=$atributos_opcion['texto_opcion'];
													if($atributos_opcion['opcion_correcta']==1){
														$cant_aciertos++;
													}
												}
											}

											if($atributos_opcion['opcion_correcta']==1){
												$cant_respuestas_correctas++;
											}
										}

										$model_resultado->valor = implode("||", $valores);

										if($cant_respuestas_correctas==$cant_aciertos){
											$model_resultado->calificacion = $atributos_pregunta['peso_opcion'] ;
										}else{
											$model_resultado->calificacion = 0;
										}
										$calificacion_obtenida=$calificacion_obtenida+$model_resultado->calificacion; 
									break;
									case 'textarea': case 'datetime';
										$model_resultado->valor = Yii::$app->request->post($id_pregunta) ;
										$model_resultado->calificacion = $atributos_pregunta['peso_opcion'];
									break;
								}

								if(!$model_resultado->save()){
									Yii::error("No se pudo guardar el resultado de la pregunta: " . print_r($model_resultado->getErrors(), true), "error", "application.controller.HumanoController");
									$transaction->rollback();
									$respuesta_error = 'No se pudo crear asociaciones de Resultado prueba campos. Contacte con el administrador';
									return $this->render('error-transaction', [
										'id_modulo' => $id_modulo['id_elemento'],
										'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Realizar prueba',
										'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
										'message' => $respuesta_error,
									]);
								}
							}
						}

                        $Porcentaje_cumplimiento=$calificacion_obtenida*100/100;
                        $Total_tematica=$value['peso_tematica']*$Porcentaje_cumplimiento/100;
                        $calificacion_prueba=$calificacion_prueba+$Total_tematica;
                    }

                    // Actualización en la tabla prueba según la calificación final de la prueba
                    Prueba::updateAll(['calificacion' => $calificacion_prueba], 'id_prueba = '.$model->id_prueba);

                    foreach (Yii::$app->params["array_tabla_calificaciones"] as $key => $value) {
						if($calificacion_prueba>=$value[0] && $calificacion_prueba<=$value[1]){
							$estado_prueba=$key;
						}
                    }
                    if($calificacion_prueba>=$Definicion_prueba_realizada->calificacion_minima){
                        Prueba::updateAll(['estado_prueba' => 'APROBADO'], 'id_prueba = '.$model->id_prueba);
                    }elseif($calificacion_prueba<$Definicion_prueba_realizada->calificacion_minima){
                        Prueba::updateAll(['estado_prueba' => 'NO APROBÓ'], 'id_prueba = '.$model->id_prueba);
                    }
                }else{
                    Yii::error("No se pudo crear la Prueba: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear la Prueba. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Realizar prueba',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }

                $transaction->commit();
                return $this->redirect(['listapruebas', 'id_form' => 1]);
            } 
        }

        $Usuarios = UsuarioEmpleado::find()
        ->All();

        $usuario_empleado= [];
        foreach ($Usuarios as $key => $value) {
             $usuario_empleado[$value['id']] = [
                'nombre_evaluador' => $value->empleado->codigo.' - '.$value->empleado->nombre.' '.$value->empleado->apellido ,
                'id_evaluador' => $value['id_empleado']
            ];
        }

        $Evaluador = Empleado::find()
            ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $usuario_empleado[Yii::$app->user->id]['id_evaluador']])
            ->orderBy(['nombre' => SORT_ASC])
        ->One();

        $EvaluadoRestriccion = EmpleadoRestriccion::find()
            ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, 'id_empleado' => $datos['id_persona_evaluada']])
        ->all();

        $array_asociacionrestriccion = [];
        foreach ($EvaluadoRestriccion as $key => $value) {
            $array_asociacionrestriccion[]  = $value->restriccion->nombre.' '.$value->restriccion->observacion;
        }

        $Documentos = Documento::find()
            ->where("activate=:activate AND tipo=:activate", [":activate" => 1])
        ->All();
        $array_documentos= [];
        foreach ($Documentos as $key => $value) {
            $array_documentos[$value['id_empleado']] =$value['fecha_vencimiento'];
        }

        $tipo_prueba = ClaseDocumento::find()
            ->innerJoin('definicion_prueba','definicion_prueba.id_tipo_prueba = clase_documento.id_clase_documento')
            ->where("definicion_prueba.id_definicion_prueba=:id_definicion_prueba", [':id_definicion_prueba' => $datos['id_tipo_prueba']])
        ->One();

        return $this->render('formulario_prueba', [
            'model' => $model,
            'id_modulo' => $id_modulo['id_elemento'],
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
            'permisos' => $permisos,
            'Evaluado' => $Evaluado,
            'Evaluador' => $Evaluador,
            'array_asociacionrestriccion' => $array_asociacionrestriccion,
            'array_documentos' => $array_documentos,
            'tipo_prueba' => $tipo_prueba,
            'array_seccion' => $array_seccion,
            'id_definicion_prueba' => $datos['id_tipo_prueba'],
            'id_form' => $datos['id_form'],
        ]);
    }

    /**
     *  Formulario pare Cargar une nueva prueba
     */

    public function actionCargaprueba()
    {
       $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }
        // Se obtiene el id del elmento padre del modulo

        $id_modulo = elemento_menu::find()
            ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
        ->One();

        $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $grupo_trabajo = GrupoTrabajo::find()
            ->where("activate=:activate", [":activate" => 1])
        ->All(); 

        $array_grupo_trabajo= [];
        foreach ($grupo_trabajo as $key => $value) {
            $array_grupo_trabajo[$value['id_grupo_trabajo']] =$value['nombre'];
        }  
        $model = new Prueba();
		if(!Yii::$app->request->post('id_tipo_prueba')){
			if ($model->load(Yii::$app->request->post())) {
			   $transaction = Yii::$app->db->beginTransaction();
				Prueba::updateAll(['activate' => 0], 'id_tipo_prueba = '.$model->id_tipo_prueba.' AND id_evaluado = '.$model->id_evaluado);
				if(!$model->save()){
					Yii::error("No se pudo crear la prueba: " . print_r($model->getErrors(), true), "error", "application.controller.PruebaController");
					$transaction->rollback();
				}
				Prueba::updateAll(['codigo' => $model->id_prueba], 'id_prueba = '.$model->id_prueba);
				Prueba::updateAll(['grupo_trabajo' => $array_grupo_trabajo[$model->grupo_trabajo]], 'id_prueba = '.$model->id_prueba);
				foreach (Yii::$app->params["array_tabla_calificaciones"] as $key => $value) {
					if($model->calificacion>=$value[0] && $model->calificacion<=$value[1]){
						$estado_prueba=$key;
					}
				}

				//Se define la calificación mínima para aprobar
				$Definicion_prueba_realizada = DefinicionPrueba::find()
					->where("id_definicion_prueba=:id_definicion_prueba", [":id_definicion_prueba" => $model->id_tipo_prueba])
				->One();


				if($model->calificacion>=$Definicion_prueba_realizada->calificacion_minima){
					Prueba::updateAll(['estado_prueba' => 'APROBADO'], 'id_prueba = '.$model->id_prueba);
				}elseif($model->calificacion<$Definicion_prueba_realizada->calificacion_minima){
					Prueba::updateAll(['estado_prueba' => 'NO APROBÓ'], 'id_prueba = '.$model->id_prueba);
				}
				$archivo = (isset($_FILES)) ? $_FILES : null;

				if ($archivo['prueba_cargue']['tmp_name']) {
					$nombre_archivo = date('Y-m-d').'_'.$model->grupo_trabajo.'_'.$model->identificacion_evaluado.'_prueba_'.$model->id_prueba.'.'.pathinfo($archivo['prueba_cargue']['name'], PATHINFO_EXTENSION);
					$model_prueba = new Documento();
					$model_prueba->nombre = UploadedFile::getInstanceByName('prueba_cargue');
					$model_prueba->nombre->saveAs('uploads/pruebas_desempeno/'.$nombre_archivo);
					$model_prueba->nombre = $nombre_archivo;
					$model_prueba->tipo = 100;
					$model_prueba->usuario_id = Yii::$app->user->id;
					$model_prueba->id_empleado = $model->id_evaluado;
					$model_prueba->descripcion = $model->tipo_prueba;
					$model_prueba->id_prueba = $model->id_prueba;
					if(!$model_prueba->save()){
						Yii::error("No se pudo guardar la prueba: " . print_r($model_prueba->getErrors(), true), "error", "application.controller.HumanoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la prueba'));
						exit;
					}
				}

				$transaction->commit();
				return $this->redirect(['listapruebas', 'id_form' => 2]);
			}
		}

        $Evaluado = Empleado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();

        $array_evaluados= [];
        $array_identificacion= [];
        foreach ($Evaluado as $key => $value) {
            $array_evaluados[$value['id_grupo_trabajo']][$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            $array_categoria[$value['id_empleado']] =$value->categoriaLicencia->nombre;
            $array_genero[$value['id_empleado']] =$value->genero->nombre;
        }

        $Evaluador = Empleado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();

        $array_empleados= [];
        foreach ($Evaluador as $key => $value) {
            $array_empleados[$value['id_empleado']] = [
                "identificacion" => $value['nro_identificacion'],
                "nombre" => $value['nombre'],
                "apellido" => $value['apellido'],
                "fecha_nacimiento" => $value['fecha_nacimiento'],
                "correo_electronico" => $value['correo_electronico'],
                "genero" => $value['genero'],
            ];  
        }

        $array_evaluador= [];
        foreach ($Evaluador as $key => $value) {
            $array_evaluador[$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
        }

        $Documentos = Documento::find()
            ->where("activate=:activate AND tipo=:activate", [":activate" => 1])
        ->All();
        $array_documentos= [];
        foreach ($Documentos as $key => $value) {
            $array_documentos[$value['id_empleado']] =$value['fecha_vencimiento'];
        }

        $ClaseDocumento = ClaseDocumento::find()
            ->where("id_clase_documento=:id_clase_documento AND activate=:activate AND uso=:uso", [':id_clase_documento' => 0, ':uso' => 4, ':activate' => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
            $array_clase_documento[$value->id_clase_documento] = $value->nombre;
        }

        return $this->render('formulario_prueba_cargue', [
            'model' => $model,
            'id_modulo' => $id_modulo['id_elemento'],
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
            'permisos' => $permisos,
            'datos' => $datos,
            'array_evaluados' => $array_evaluados,
            'array_evaluador' => $array_evaluador,
            'Restriccion' => $Restriccion,
            'array_asociacionrestriccion' => $array_asociacionrestriccion,
            'array_documentos' => $array_documentos,
            'array_grupo_trabajo' => $array_grupo_trabajo,
            'Definicion_prueba' => $Definicion_prueba['nombre'],
            'array_categoria' => $array_categoria,
            'array_genero' => $array_genero,
            'array_empleados' => $array_empleados,
            'array_grupo_trabajo_carga' => $array_grupo_trabajo_carga,
            'array_clase_documento' => $array_clase_documento,
            'id_form' => $_GET['id_form'],
			'id_tipo_prueba' => 0,
        ]);
    }

    /**
     * Visualizar a detalle una prueba
     */
    public function actionVerprueba($id=null,$id_form=null){
        try{
            //Recibir id_prueba
            if(!$id){
                $id = Yii::$app->request->post('id');
            }

            if(!$id_form){
                $id_form = Yii::$app->request->post('id_form');
            }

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
            // Se obtiene el id del elmento padre del modulo

            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[1])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModelprueba($id);
            $Evaluado = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

            $Evaluador = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluador']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

             $EvaluadoRestriccion = EmpleadoRestriccion::find()
                ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
            ->all();

            $array_asociacionrestriccion = [];
            foreach ($EvaluadoRestriccion as $key => $value) {
                $array_asociacionrestriccion[]  = $value->restriccion->nombre.' '.$value->restriccion->observacion;
            }

            $Documentos = Documento::find()
                ->where("activate=:activate AND tipo=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $model['id_evaluado']])
            ->One();

            $prueba_documento = Documento::find()
                ->where("activate=:activate AND id_prueba=:id_prueba AND tipo=:tipo", [":activate" => 1, ":id_prueba" => $model['id_prueba'], ":tipo" => 100])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();

            $array_documento = [];
            foreach ($prueba_documento as $key => $value) {
                $array_documento[$value['attributes']['tipo']][] = [
                    "id_documento" => $value['attributes']['id_documento'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                    "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                ];
            }

            $DefinicionPrueba= DefinicionPrueba::find()
                ->Where(['id_definicion_prueba' => $model['id_definicion_prueba']])
            ->one();

			// Cargar vista prueba o encuesta
			$view = 'VerPrueba';
			if($DefinicionPrueba->encuesta == 1){
				$view = 'VerEncuesta';
				$formulario_respondido = [];
			}

            return $this->render($view, [
                'id_form' => $id_form,
                'model' => $model,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModelprueba($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_prueba' => $model['id_prueba'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Prueba',
                'calificacion_minima' => $DefinicionPrueba->calificacion_minima,
                'Evaluado' => $Evaluado,
                'Evaluador' => $Evaluador,
                'array_asociacionrestriccion' => $array_asociacionrestriccion,
                'Documentos' => $Documentos,
                'array_documento' => $array_documento,
                'tematicas' => (new PruebaSearch)->resultadoPrueba($id),
                'campos' => (new PruebaSearch)->resultadoDetalle($id),
				'formulario_respondido' => $formulario_respondido?$formulario_respondido:null,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Editar a detalle una prueba
     */
    public function actionEditarprueba($id=null,$id_form=null){
        try{
            if(!$id){
                $id = Yii::$app->request->post('id');
            }

            if(!$id_form){
                $id_form = Yii::$app->request->post('id_form');
            }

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
            // Se obtiene el id del elmento padre del modulo

            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModelprueba($id);
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                Prueba::updateAll(['activate' => 0], 'id_tipo_prueba = '.$model->id_tipo_prueba.' AND id_evaluado = '.$model->id_evaluado);
                Prueba::updateAll(['activate' => 1], 'id_prueba = '.$model->id_prueba);
                return $this->redirect(['verprueba', 'id' => $model->id_prueba, 'id_form' => $id_form]);
            }

            $Evaluado = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

            $Evaluador = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluador']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

             $EvaluadoRestriccion = EmpleadoRestriccion::find()
                ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
            ->all();

            $array_asociacionrestriccion = [];
            foreach ($EvaluadoRestriccion as $key => $value) {
                $array_asociacionrestriccion[]  = $value->restriccion->nombre.' '.$value->restriccion->observacion;
            }

            $Documentos = Documento::find()
                ->where("activate=:activate AND tipo=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $model['id_evaluado']])
            ->One();

            $prueba_documento = Documento::find()
                ->where("activate=:activate AND id_prueba=:id_prueba AND tipo=:tipo", [":activate" => 1, ":id_prueba" => $model['id_prueba'], ":tipo" => 100])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();

            $array_documento = [];
                foreach ($prueba_documento as $key => $value) {
                    $array_documento[$value['attributes']['tipo']][] = [
                        "id_documento" => $value['attributes']['id_documento'],
                        "nombre" => $value['attributes']['nombre'],
                        "descripcion" => $value['attributes']['descripcion'],
                        "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                    ];
                }

            $array_pruebas = [];
            $ClaseDocumento = ClaseDocumento::find()
                ->where("activate=:activate AND uso=:uso", [':uso' => 4, ':activate' => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            if($ClaseDocumento){
                foreach ($ClaseDocumento as $key => $value) {
                    $array_pruebas[$value->id_clase_documento] = $value->nombre;
                }
            }

            return $this->render('EditarPrueba', [
                'id_form' => $id_form,
                'model' => $model,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModelprueba($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_prueba' => $model['id_prueba'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Prueba',
                'Evaluado' => $Evaluado,
                'Evaluador' => $Evaluador,
                'array_asociacionrestriccion' => $array_asociacionrestriccion,
                'Documentos' => $Documentos,
                'array_documento' => $array_documento,
                'array_pruebas' => $array_pruebas,
                'tematicas' => (new PruebaSearch)->resultadoPrueba($id),
                'campos' => (new PruebaSearch)->resultadoDetalle($id),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Novedar the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelprueba($id)
    {
        if (($model = Prueba::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionPdfprueba(){
        try {
            date_default_timezone_set('America/Bogota');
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

            $id = Yii::$app->request->post('id');
            $id_form = Yii::$app->request->post('id_form');

            // Se obtiene el id del elmento padre del modulo

            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model=$this->findModelprueba($id);

            $Evaluado = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

            $Evaluador = Empleado::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":activate" => 1, 'id_empleado' => $model['id_evaluador']])
                ->orderBy(['nombre' => SORT_ASC])
            ->One(); 

             $EvaluadoRestriccion = EmpleadoRestriccion::find()
                ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, 'id_empleado' => $model['id_evaluado']])
            ->all();

            $array_asociacionrestriccion = [];
            foreach ($EvaluadoRestriccion as $key => $value) {
                $array_asociacionrestriccion[]  = $value->restriccion->nombre.' '.$value->restriccion->observacion;
            }

            $Documentos = Documento::find()
                ->where("activate=:activate AND tipo=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $model['id_evaluado']])
            ->One();

            $prueba_documento = Documento::find()
                ->where("activate=:activate AND id_prueba=:id_prueba AND tipo=:tipo", [":activate" => 1, ":id_prueba" => $model['id_prueba'], ":tipo" => 100])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();

             $DefinicionPrueba= DefinicionPrueba::find()
                ->Where(['id_definicion_prueba' => $model['id_definicion_prueba']])
            ->one();

            $array_documento = [];
            $array_documento_pdf = [];
			foreach ($prueba_documento as $key => $value) {
				$array_documento[$value['attributes']['tipo']][] = [
					"id_documento" => $value['attributes']['id_documento'],
					"nombre" => $value['attributes']['nombre'],
					"descripcion" => $value['attributes']['descripcion'],
					"fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
				];

				if(pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION) == 'pdf'){
					$array_documento_pdf[$value['attributes']['tipo']][] = [
						"id_documento" => $value['attributes']['id_documento'],
						"nombre" => $value['attributes']['nombre'],
						"descripcion" => $value['attributes']['descripcion'],
						"fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
					];
				}
			}

            $certificado = (new PruebaSearch)->Certificado($model['id_evaluado'],$DefinicionPrueba->calificacion_minima);
            $mpdf=new mPDF();
            $mpdf->Bookmark('Start of the document');
            $mpdf->WriteHTML($this->renderPartial('formato_prueba', [
                'id_form' => $id_form,
                'model' => $model,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModelprueba($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_prueba' => $model['id_prueba'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Prueba',
                'Evaluado' => $Evaluado,
                'Evaluador' => $Evaluador,
                'array_asociacionrestriccion' => $array_asociacionrestriccion,
                'Documentos' => $Documentos,
                'array_documento' => $array_documento,
                'tematicas' => (new PruebaSearch)->resultadoPrueba($id),
                'campos' => (new PruebaSearch)->resultadoDetalle($id),
                'calificacion_minima' => $DefinicionPrueba->calificacion_minima,
            ]));

            $name_file = date('Y-m-d').'-reporte_prueba #'.$model['id_prueba'].'temporal.pdf';
            $mpdf->Output($name_file, 'F');
            // Creamos un instancia de la clase ZipArchive
            $nombre_zip = date('Y-m-d').'-Pruebas '.trim($model['nombre_evaluado']).' '.trim($model['apellido_evaluado']).".zip";
            $zip = new ZipArchive();
            // Creamos y abrimos un archivo zip temporal
            $zip->open($nombre_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            // // Añadimos un directorio

            // Añadimos un archivo en la raiz del zip.
            $zip->addFile(realpath(dirname(__FILE__) . '/../web/'.$name_file), date('Y-m-d').'-Pruebas '.trim($model['nombre_evaluado']).' '.trim($model['apellido_evaluado']).'.pdf');

            foreach($array_documento_pdf AS $tipo => $data_pdf){                
                foreach($data_pdf AS $tipo => $arch){
                    if(file_exists((dirname(__FILE__)).'/../web/uploads/pruebas_desempeno/'.$arch['nombre'])){
                        $file = realpath(dirname(__FILE__).'/../web/uploads/pruebas_desempeno/'.$arch['nombre']);
                    }
        
                    $zip->addFile($file, $arch['nombre']);  
                }
            }

            // Una vez añadido los archivos deseados cerramos el zip.
            $zip->close();
            // Creamos las cabeceras que forzaran la descarga del archivo como archivo zip.
            header("Content-type: application/octet-stream");
            header("Content-disposition: attachment; filename=$nombre_zip");
            // leemos el archivo creado
            readfile($nombre_zip);
            // Por último eliminamos el archivo temporal creado
            unlink($nombre_zip);//Destruye el archivo temporal

            exit;

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }        
    }

    public function actionPdfcertificado(){
        try {

            date_default_timezone_set('America/Bogota');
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

            $id = Yii::$app->request->post('id');
            $id_form = Yii::$app->request->post('id_form');

            // Se obtiene el id del elmento padre del modulo

            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $modelo=$this->findModelprueba($id);

            $DefinicionPrueba= DefinicionPrueba::find()
                ->Where(['id_definicion_prueba' => $modelo['id_definicion_prueba']])
            ->one();

            $certificado = (new PruebaSearch)->Certificado($modelo['id_evaluado'],$DefinicionPrueba->calificacion_minima);
            if($certificado){
                // Creamos un instancia de la clase ZipArchive
                $nombre_zip = date('Y-m-d').'-Pruebas '.trim($modelo['nombre_evaluado']).' '.trim($modelo['apellido_evaluado']).".zip";
                $zip = new ZipArchive();
                // Creamos y abrimos un archivo zip temporal
                $zip->open($nombre_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
                
                $mpdf=new mPDF();  
                $url= Yii::$app->request->baseUrl.'/img/imagen_cliente/AUTOMOVIL CLUB COLOMBIA/FONDOACC.jpg';
                $mpdf->SetDefaultBodyCSS('background', "url('".$url."')");
                $mpdf->SetDefaultBodyCSS('background-image-resize', 6);  
                $mpdf->Bookmark('Start of the document');            
                $mpdf->WriteHTML($this->renderPartial('formato_certificado', [
                    'id_form' => $id_form,
                    'model' => $modelo,
                    'usuario_creador' => (new Consultas)->usuarioCreador($this->findModelprueba($id)['usuario_id']),
                    'permisos' => $permisos,
                    'id_modulo' => $id_modulo['id_elemento'],
                ]));

                $name_file = date('Y-m-d').'-#CERTIFICADO '.$modelo['tipo_prueba'].' '.$modelo['nombre_evaluado'].' '.trim($modelo['apellido_evaluado']).'temporal.pdf';
                $mpdf->Output($name_file, 'I');
                $zip->addFile(realpath(dirname(__FILE__) . '/../web/'.$name_file), date('Y-m-d').'-CERTIFICADO '.$modelo['tipo_prueba'].' '.trim($model['nombre_evaluado']).' '.trim($modelo['apellido_evaluado']).'.pdf');
                // Una vez añadido los archivos deseados cerramos el zip.
                $zip->close();
                // Creamos las cabeceras que forzaran la descarga del archivo como archivo zip.
                header("Content-type: application/octet-stream");
                header("Content-disposition: attachment; filename=$nombre_zip");
                // leemos el archivo creado
                readfile($nombre_zip);
                // Por último eliminamos el archivo temporal creado
                unlink($nombre_zip);//Destruye el archivo temporal


            exit;
            }else{
               return $this->redirect(['listapruebas', 'id_form' => $id_form]);

            }

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }        
    }

	public function actionConsolidadoresultadospruebas(){
        try {
			// echo "<pre>post : ";print_r(Yii::$app->request->post());
			// ini_set('memory_limit', '128M');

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
				if($value['url'] == 'gestiontareas')
					$id_modulo = $key;
			}

			$id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

			$permisos = $this->consultaPermisos($id_modulo->id_elemento, $respuesta['key']);
			// echo "<pre>permisos : ";print_r($permisos);die;
			if(!$permisos[65]){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}	

            $modelo = DefinicionPrueba::find()
                ->where("id_definicion_prueba<>:id_definicion_prueba AND activate=:activate", [":id_definicion_prueba" => 0, ":activate" => 1])
            ->All();
            $array_modelo_prueba = [];
            foreach ($modelo as $key => $value) {
                $array_modelo_prueba[$value['id_definicion_prueba']] = $value['nombre'];
            }

			$id_modelo_prueba = Yii::$app->request->post('id_modelo_prueba');
			$id_persona_evaluada = Yii::$app->request->post('id_persona_evaluada');
			$array_personas_prueba = [];
			if($id_modelo_prueba){
				$array_personas_prueba = json_decode($this->actionPersonasevaluadasxprueba($id_modelo_prueba, $permisos), true)['msg'];

				$resultadopruebaempleado = $this->actionResultadopruebaempleado($id_modelo_prueba, $id_persona_evaluada);
			}

			$vista = 'ConsolidadoResultadosPrueba';

			return $this->render($vista, [
                'id_modulo' => $id_modulo->id_elemento,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Programa',
				'array_nota_ayuda' => $array_nota_ayuda,
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'array_modelo_prueba' => $array_modelo_prueba,
				'id_modelo_prueba' => $id_modelo_prueba,
				'id_persona_evaluada' => $id_persona_evaluada,
                'array_personas_prueba' => $array_personas_prueba,
				'resultadopruebaempleado' => $resultadopruebaempleado,
                'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        } 
	}
 
    /**
     * Buscar todas las personas que hayan realizado un modelo de prueba dada.
     */
    public function actionPersonasevaluadasxprueba($id_definicion_prueba=null, $permisos=null){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(!$id_definicion_prueba){
				$id_definicion_prueba = Yii::$app->request->post('id_definicion_prueba');
				$permisos =  json_decode(Yii::$app->request->post('permisos'), true);
			}
            if($id_definicion_prueba){
				$Prueba = Prueba::find()
					->Where('prueba.id_definicion_prueba=:id_definicion_prueba AND prueba.id_empresa=:id_empresa',[':id_definicion_prueba'=>$id_definicion_prueba, ':id_empresa'=>Yii::$app->user->identity->id_empresa])
				->All();
                $array_personas_evaluadas = [];
                foreach ($Prueba as $key => $value) {
					$array_personas_evaluadas[$value->id_evaluado] = TRIM($value->nombre_evaluado).' '.TRIM($value->apellido_evaluador);
				}

                if($array_personas_evaluadas){
                    return json_encode(array('success' => 1, 'msg' => $array_personas_evaluadas));
                }else{
                    return json_encode(array('success' => 0, 'msg' => '<label>No se ha encontrado empleados evaluados para este modelo de prueba.</label>')); 
                }

            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>No ha seleccionado ningun modelo prueba.</label>')); 
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Buscar todas las pruebas que unna personas que hayan realizado un modelo de prueba dada.
     */
    public function actionResultadopruebaempleado($id_definicion_prueba=null, $id_persona_evaluada = null){
        try {
            if($id_definicion_prueba){
				if(!$id_persona_evaluada){
					$ResultadoPruebaCampo = (new Consultas)->RespuestasPrueba($id_definicion_prueba);
				} else {
					$ResultadoPruebaCampo = (new Consultas)->RespuestasPrueba($id_definicion_prueba, $id_persona_evaluada);
				}
				return ($ResultadoPruebaCampo);
			}

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Buscar novedades.
     */
    public function actionBasedatosconfiabilidad() {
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

			$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

            $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_confiabilidad = [];
            foreach ($clasificacion_confiabilidad as $key => $value) {
                $array_clasificacion_confiabilidad[$value['id_clas_conf_rrhh']] = $value->area->nombre.' - '.$value['descripcion'];
            }

            $Empleado = Empleado::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados= [];
            foreach ($Empleado as $key => $value) {
                $array_empleados[$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $Cargos = EmpleadoCargo::find()
                ->where("id_empleado=:id_empleado", [":id_empleado" =>Yii::$app->user->identity->empleado_id])
            ->One();
           
            return $this->render('BusquedaDatosConfiabilidad', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Novedades',
                'permisos' => $permisos,
                'array_clasificacion_confiabilidad' => $array_clasificacion_confiabilidad,
                'array_empleados' => $array_empleados,
                'cargo_permiso' => $Cargos->id_empleado,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

      /**
     * Lista de novedades según filtro.
     */
    public function actionListadatosconfiabilidad(){
      try {

            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

			$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

            //Se inicia procedimiento de excel masivo
            if($_FILES){
                ini_set('memory_limit', '-1');
                $transaction = Yii::$app->db->beginTransaction();
                $extensiones = ['xls','xlsx'];
                $cantidad_columnas_validas = 5;

                $array_errores_archivo = [];
                if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
                    return $this->render('error-cargue_archivo', [
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }

                $config = [];
                $info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
                if(isset($info[0][0])) {
                    $array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
                } 
                // Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
                $array_data = []; $array_asociaciones_enteras = [];
                foreach($info AS $key => $data){
                    $i=0;$nuevo=[];
                    foreach($data AS $valores){
                        if($i < $cantidad_columnas_validas){
                            if(trim($valores)){
                                $array_data[$key][$i] = trim($valores);
                                $nuevo[]= trim($valores);
                            }   
                        }
                        $i++;
                    }
                    if($nuevo){
                        $array_asociaciones_enteras[] = implode(',',$nuevo);
                    }                   
                }

                $columna=0;
                foreach($array_data as $key => $data){
                    if(!$data[0] || !$data[1] || !$data[2] || !$data[3] || !$data[4]){
                        $columna=$key+1;
                        $array_errores_archivo[] = "HAY REGISTROS CON CAMPOS INCOMPLETOS EN LA FILA ".$columna." DEL ARCHIVO";
                    }
                }

				$count = count($array_errores_archivo ?? []);
				if($count > 0){
                    return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue Masivo',
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }

                //Validar si hay registros duplicados
                $noduplicados=[];
                foreach($array_asociaciones_enteras AS $key => $data){
                    if(in_array($data,$noduplicados)){                        
                        $array_errores_archivo[] = "EN EL ARCHIVO EXISTEN REGISTROS DUPLICADOS. ";
                        return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue Masivo',
                        'message' => json_encode($array_errores_archivo),
                    
                        ]);
                    }else{
                        $noduplicados[]=$data;
                    }                    
                }

                // Obtener errores
                $array_Empleados_noexistentes=[];
                $array_Clasificaciones_noexistentes=[];
                $idcodigo_Empleado=[];
                $idcodigo_Clasificacion=[];

                foreach($array_data as $key => $data){
                    $Empleado = Empleado::findOne(['codigo' => strtoupper($data[2])]);
                    $Clasificacion = ClasificacionConfiabilidadRrhh::findOne(['codigo' => strtoupper($data[3])]);
                    
                    $idcodigo_Empleado[trim(strtoupper($Empleado->attributes['codigo']))]=$Empleado->attributes['id_empleado'];
                    $idcodigo_Clasificacion[trim(strtoupper($Clasificacion->attributes['codigo']))]=$Clasificacion->attributes['id_clas_conf_rrhh'];

                    if(!$Empleado){ $array_errores_archivo[] = "EL EMPLEADO CON CÓDIGO ".$data[2]." NO FUE ENCONTRADO";}
                    if(!$Clasificacion){  $array_errores_archivo[] = "LA CLASIFICACIÓN CON CÓDIGO ".$data[3]." NO FUE ENCONTRADO";}

                    $fecha_inicial=0; $fecha_final=0;
                    // Validar fecha inicial 
                    $valores = explode('-', $data[0]);
					$count = count($valores ?? []);
                    if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
                        $array_errores_archivo[] = "LA FECHA INICIO DE NOVEDAD ".$data[0]." NO ES VÁLIDA";
                        $fecha_inicial=1;
                    }
                    $valores = explode('-', $data[1]);
                    if($count <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
                        $array_errores_archivo[] = "LA FECHA FINAL DE NOVEDAD ".$data[1]." NO ES VÁLIDA";
                        $fecha_final=1;
                    }

                    // // La fecha inicial debe ser menor al dia actual
                    if($fecha_inicial==0){
                        $interval = date_diff(date_create($data[0]), date_create(date('Y-m-d')));
                        $dif_dias = $interval->format('%R%a');
                        if($dif_dias <= 0){
                            $array_errores_archivo[] = "VERIFIQUE LA FECHA INICIAL ".$data[0].", ÉSTA NO PUEDE SER MAYOR A HOY.";
                        }
                    }
                    // No se permite que la fecha inicial sea mayor a la final.
                    if($fecha_inicial==0 && $fecha_final==0 ){
                        $interval = date_diff(date_create($data[0]), date_create($data[1]));
                        $dif_dias = $interval->format('%R%a');
                        if($dif_dias < 0){
                            $array_errores_archivo[] = "LA FECHA ".$data[1]." DEBE SER MENOR A LA FECHA ".$data[0];
                        }
                    }

					$count = count($array_errores_archivo ?? []);
					if($count > 0){
                        return $this->render('error-cargue_archivo', [
                            'id_modulo' => $id_modulo['id_elemento'],
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
                            'message' => json_encode($array_errores_archivo),
                        ]);
                    }

                    //Cargos permitidos
                    $array_cargos_permitidos_novedad=[];
                    $array_cargos_lideres_novedad= [];

                    //Identificar cargos a las que se pueden crear novedades
                    $Lider_servicio= Cargo::find()
                        // ->innerJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
                        // ->innerJoin('cargo','cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate=1')
                        ->innerJoin('clas_conf_rrhh_cargo','clas_conf_rrhh_cargo.id_cargo = cargo.id_cargo AND clas_conf_rrhh_cargo.lider_servicio=1')
                        ->innerJoin('clasificacion_confiabilidad_rrhh','clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh = clas_conf_rrhh_cargo.id_clas_conf_rrhh AND clasificacion_confiabilidad_rrhh.activate=1 AND clasificacion_confiabilidad_rrhh.codigo= "'.$data[3].'"')
                    ->All();
                    foreach ($Lider_servicio as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                        if($key1=='codigo')
                            $array_cargos_lideres_novedad[$value1]=$value1;
                        }
                    }

                    //Identificar cargos que pueden crear novedades
                    $Cargos_permitidos= Cargo::find()
                        // ->innerJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
                        // ->innerJoin('cargo','cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate=1')
                        ->innerJoin('clas_conf_rrhh_cargo','clas_conf_rrhh_cargo.id_cargo = cargo.id_cargo AND clas_conf_rrhh_cargo.lider_servicio=0')
                        ->innerJoin('clasificacion_confiabilidad_rrhh','clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh = clas_conf_rrhh_cargo.id_clas_conf_rrhh AND clasificacion_confiabilidad_rrhh.activate=1 AND clasificacion_confiabilidad_rrhh.codigo="'.$data[3].'"')
                    ->All();
                    foreach ($Cargos_permitidos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                        if($key1=='codigo')
                            $array_cargos_permitidos_novedad[$value1]=$value1;
                        }
                    }
                    $Switch=0; 
                    $persona_logueada = EmpleadoCargo::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id]);
                    $Cargo_persona_logueada = Cargo::findOne(['id_cargo' => $persona_logueada->attributes['id_cargo']]);

                    $persona_evaluar = EmpleadoCargo::findOne(['id_empleado' => $Empleado->attributes['id_empleado']]);
                    $Cargo_persona_evaluar = Cargo::findOne(['id_cargo' => $persona_evaluar->attributes['id_cargo']]);

                    if(!$array_cargos_lideres_novedad[$Cargo_persona_logueada['codigo']]){                        
                        $array_errores_archivo[] = "SU CARGO NO PERMITE REALIZAR REGISTROS PARA LA CALIFICACIÓN DE CONFIABILIDAD CON CÓDIGO ".$data[3];
                    }

                    if(!$array_cargos_permitidos_novedad[$Cargo_persona_evaluar['codigo']]) {    
                        $array_errores_archivo[] = "NO SE PUEDE REALIZAR ESTE TIPO DE NOVEDAD PARA EL EMPLEADO CON EL CÓDIGO ".$Empleado->attributes['codigo'];
                    }  

                    // if(strlen(strval($data[4]))>2000){
                    //     $array_errores_archivo[] = "EL LÍMITE DE LAS OBSERVACIONES SON 2000 CARACTERES, POR FAVOR REVISAR.";
                    //     $array_errores_archivo[] = "OBSERVACIÓN: ".$data[4];
                    // }          
                }   

                // SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
                    return $this->render('error-cargue_archivo', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
                        'message' => json_encode($array_errores_archivo),
                    ]);
                }
                // Insertar datos en bd
                foreach($array_data as $key => $value){
                    $model = new Novedad();
                    $model->codigo = 'CODIGO';
                    $model->fecha_inicio = $value[0];
                    $model->fecha_fin = $value[1];
                    $model->empleado_id = $idcodigo_Empleado[$value[2]];
                    $model->clas_conf_rrhh_id = $idcodigo_Clasificacion[$value[3]];
					$model->observaciones=utf8_encode(mb_convert_encoding($value[4], "ISO-8859-1"));
                    $model->fecha_creacion = date('Y-m-d H:i:s');
                    $model->usuario_id = Yii::$app->user->id;
                    $model->activate = 1;

                    $interval = date_diff(date_create($value[0]), date_create($value[1]));
                    $dif_dias = $interval->format('%R%a');
                    
                    $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                        ->where("id_clas_conf_rrhh=:id_clas_conf_rrhh", [":id_clas_conf_rrhh" => $model->clas_conf_rrhh_id])
                    ->One();

                    $Cargo_persona = EmpleadoCargo::find()
                        ->where("id_empleado=:id_empleado", [":id_empleado" => $model->empleado_id])
                    ->One();

                    $Bono = (new NovedadSearch)->bono_aplicable($model->fecha_inicio,$Cargo_persona->id_cargo, $model->empleado_id);

                    if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida']){
						$datetime1 = date_create($model->fecha_inicio);
						$datetime2 = date_create($model->fecha_fin);
						$interval = date_diff($datetime1, $datetime2);
						$diferencia_dias = $interval->format('%R%a') + 1;
						// echo $model->fecha_inicio.' - '.$model->fecha_fin.' = '.$diferencia_dias;die;

						if($diferencia_dias && !empty($diferencia_dias)){
							$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100)*($diferencia_dias);
						}else{
							$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100);
						}

						if(!$Bono[0]['bono']){
							$model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
						}else{
							$model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
						}
                    }else{
						// Si la unidad de medida es porcentaje (id_sistema_medida 46)
						if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida_porcentaje']){
							$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos']*100;
						}else{
							$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos'];
						}

						if(!$Bono[0]['bono']){
							$model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
						}else{
							$model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
						}
                    }

					// Si el descuento es mayor al bono
					if($Bono[0]['bono']<$model->valor_descontado){
						$model->valor_descontado = $Bono[0]['bono'];
					}

                    if(!$model->save()){
                        Yii::error("No se pudo guardar los registros nuevos: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                        $transaction->rollback();
                        $array_errores_archivo = [];
                        foreach($activo->getErrors() AS $data_errores){
                            $array_errores_archivo[] = $data_errores[0];
                        }
                        return $this->render('error-cargue_archivo', [
                            'id_modulo' => $id_modulo,
                            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo datos confiabilidad',
                            'message' => json_encode($array_errores_archivo),
                        ]);
                        exit;
                    }       

                    Novedad::updateAll(['codigo' => $model->id_novedad], 'id_novedad = '.$model->id_novedad); 
                }  
                $transaction->commit();
                $respuesta_transaccion = array('success' => 1, 'msg' => '<label>La creación de novedades en forma masiva se realizó correctamente.<br/><br/></label>');  
                $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');  

            }

            // Se obtiene el id del elmento padre del modulo
            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_datosconfiabilidad_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_datosconfiabilidad_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_datosconfiabilidad_'.Yii::$app->user->identity->id_usuario]:null;

            $params = Yii::$app->request->queryParams;
            $params['params_busqueda'] = $parametros_busqueda;

            $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_confiabilidad = [];
            foreach ($clasificacion_confiabilidad as $key => $value) {
                $array_clasificacion_confiabilidad[$value['id_clas_conf_rrhh']] = $value->area->nombre.' - '.$value['descripcion'];
            }

            $Empleado = Empleado::find()
                // ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados= [];
            foreach ($Empleado as $key => $value) {
                $array_empleados[$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];

            }

            $searchModel = new NovedadSearch();
            $dataProvider = $searchModel->search($params);

            $datos=Yii::$app->request->post();

            return $this->render('ListaDatosConfiabilidad', [
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Novedades',
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'datos' => $datos,
                'array_clasificacion_confiabilidad' => $array_clasificacion_confiabilidad,
                'array_empleados' => $array_empleados,
                'respuesta_transaccion' =>  $respuesta_transaccion,
                
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVerdatosconfiabilidad($id=null){
        try{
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[15])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_confiabilidad = [];
            foreach ($clasificacion_confiabilidad as $key => $value) {
                $array_clasificacion_confiabilidad[$value['id_clas_conf_rrhh']] = $value->area->nombre.' - '.$value['descripcion'];;
            }

            $Empleado = Empleado::find()
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados= [];
            foreach ($Empleado as $key => $value) {
                // $array_empleados[$value['id_empleado']]['id_empleado'] = $value['id_empleado'];
                $array_empleados[$value['id_empleado']] =$value['codigo'].'-'.$value['nombre'].' '.$value['apellido'];

            }

            return $this->render('VerDatosConfiabilidad', [
                'model' => $this->findModelNovedad($id),
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModelNovedad($id)['usuario_id']),
                'permisos' => $permisos,
                'id_modulo' => $id_modulo['id_elemento'],
                'id_campo' =>Yii::$app->request->post('id'),
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Novedad',
                'array_clasificacion_confiabilidad' => $array_clasificacion_confiabilidad,
                'array_empleados' => $array_empleados,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Crear una novedad.
     */
    public function actionCreardatosconfiabilidad(){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new Novedad();

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                    ->where("id_clas_conf_rrhh=:id_clas_conf_rrhh", [":id_clas_conf_rrhh" => $model->clas_conf_rrhh_id])
                ->One();

                $Cargo_persona = EmpleadoCargo::find()
                    ->where("id_empleado=:id_empleado", [":id_empleado" => $model->empleado_id])
                ->One();

                $Bono = (new NovedadSearch)->bono_aplicable($model->fecha_inicio,$Cargo_persona->id_cargo, $model->empleado_id);

				// Si la unidad de medida es dias(id_sistema_medida 46)
                if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida']){
					// echo "<pre>";print_r(Yii::$app->request->post()); die;
					if(Yii::$app->request->post('diferencia_dias') && !empty(Yii::$app->request->post('diferencia_dias'))){
						$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100)*(Yii::$app->request->post('diferencia_dias'));
					}else{
						$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100);
					}

                    if(!$Bono[0]['bono']){
                        $model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
                    }else{
                        $model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
                    }
                }else{
					// Si la unidad de medida es porcentaje (id_sistema_medida 46)
					if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida_porcentaje']){
						$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos']*100;
					}else{
						$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos'];						
					}

					if(!$Bono[0]['bono']){
						$model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
					}else{
						$model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
					}
                }

				// Si el descuento es mayor al bono
				if($Bono[0]['bono']<$model->valor_descontado){
					$model->valor_descontado = $Bono[0]['bono'];
				}

				$model->observaciones=utf8_encode(mb_convert_encoding($model->observaciones, "ISO-8859-1"));
                $model->activate=1;

                if(!$model->save()){
                    Yii::error("No se pudo crear la novedad: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                    $transaction->rollback();
                }

                Novedad::updateAll(['codigo' => $model->id_novedad], 'id_novedad = '.$model->id_novedad);
                $transaction->commit();
                $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');

                return $this->redirect(['verdatosconfiabilidad', 'id' => $model->id_novedad]);
            }

            $Cargos = EmpleadoCargo::find()
                ->where("id_empleado=:id_empleado", [":id_empleado" =>Yii::$app->user->identity->empleado_id])
            ->One();

            $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                ->JOIN('INNER JOIN', 'clas_conf_rrhh_cargo', 'clas_conf_rrhh_cargo.id_clas_conf_rrhh=clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh AND clas_conf_rrhh_cargo.activate = 1 AND clas_conf_rrhh_cargo.lider_servicio = 1 AND clas_conf_rrhh_cargo.id_cargo='.$Cargos->id_cargo)
                ->where("clasificacion_confiabilidad_rrhh.activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_confiabilidad = [];
            foreach ($clasificacion_confiabilidad as $key => $value) {
                $array_clasificacion_confiabilidad[$value['id_clas_conf_rrhh']] = $value->area->nombre.' - '.$value['descripcion'];
            }

            $clasificacion_confiabilidad_cargo = ClasConfRrhhCargo::find()
                ->where("activate=:activate AND lider_servicio=:lider_servicio", [":activate" => 1, ":lider_servicio" => 0])
            ->All();

            $array_cargos_clasificacion = [];
            foreach ($clasificacion_confiabilidad_cargo as $key => $value) {
                $array_cargos_clasificacion[$value['id_clas_conf_rrhh']] = $value['id_cargo'];
            }          

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos= [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] =$value['codigo'].' - '.$value['nombre'];
                // $array_empleados[$value['id_empleado']] =$value->empleadoCargos->cargo['nombre'];
            }

            $EmpleadoCargo = EmpleadoCargo::find()
            ->all();
            $array_asociacioncargo = [];
            foreach ($EmpleadoCargo as $key => $value) {
                $array_asociacioncargo[$value->id_empleado] = $value->cargo->nombre;
                $array_asociacioncargoempleado[$value->id_cargo] = $value->id_empleado;
            }

            return $this->render('CreareditarDatosConfiabilidad', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Novedad',
                'permisos' => $permisos,
                'array_clasificacion_confiabilidad' => $array_clasificacion_confiabilidad,
                'array_empleados' => $array_empleados,
                'array_cargos' => $array_cargos,
                'array_asociacioncargo' => $array_asociacioncargo,
                'array_asociacioncargoempleado' => $array_asociacioncargoempleado,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

     /**
     * Editar una novedad
     */
    public function actionEditardatosconfiabilidad($id=null){
        try {
            date_default_timezone_set('America/Bogota');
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
                    'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                ]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3]) && !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = $this->findModelNovedad($id);

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                    ->where("id_clas_conf_rrhh=:id_clas_conf_rrhh", [":id_clas_conf_rrhh" => $model->clas_conf_rrhh_id])
                ->One();

                $Cargo_persona = EmpleadoCargo::find()
                    ->where("id_empleado=:id_empleado", [":id_empleado" => $model->empleado_id])
                ->One();

                $Bono = (new NovedadSearch)->bono_aplicable($model->fecha_inicio,$Cargo_persona->id_cargo, $model->empleado_id);

				// Si la unidad de medida es dias(id_sistema_medida 46)
                if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida']){
					// echo "<pre>";print_r(Yii::$app->request->post());// die;
					if(Yii::$app->request->post('diferencia_dias') && !empty(Yii::$app->request->post('diferencia_dias'))){
						$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100)*(Yii::$app->request->post('diferencia_dias'));
					}else{
						$model->valor_desincentivo=($clasificacion_confiabilidad['puntos_perdidos']/Yii::$app->params['cantidad_dias_mes']*100);
					}

                    if(!$Bono[0]['bono']){
                        $model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
                    }else{
                        $model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
                    }
                }else{
					// Si la unidad de medida es porcentaje (id_sistema_medida 69)
					if($clasificacion_confiabilidad['sistema_medida_id']==Yii::$app->params['id_unidad_medida_porcentaje']){
						$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos']*100;
					}else{
						$model->valor_desincentivo=$clasificacion_confiabilidad['puntos_perdidos'];
					}

					if(!$Bono[0]['bono']){
						$model->valor_descontado=$clasificacion_confiabilidad['puntos_perdidos']*0/100;
					}else{
						$model->valor_descontado=$model->valor_desincentivo*$Bono[0]['bono']/100;
					}
                }

				// Si el descuento es mayor al bono
				if($Bono[0]['bono']<$model->valor_descontado){
					$model->valor_descontado = $Bono[0]['bono'];
				}

                $model->codigo=(string)$model->id_novedad;
				$model->observaciones=utf8_encode(mb_convert_encoding($model->observaciones, "ISO-8859-1"));

                $model->activate=1;
                if(!$model->save()){
                    Yii::error("No se pudo crear la novedad: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                    $transaction->rollback();
                }

                $transaction->commit();
                $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
                shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');

                return $this->redirect(['verdatosconfiabilidad', 'id' => $model->id_novedad]);
            }

            $Cargos = EmpleadoCargo::find()
                ->where("id_empleado=:id_empleado", [":id_empleado" =>Yii::$app->user->identity->empleado_id])
            ->One();

            $clasificacion_confiabilidad = ClasificacionConfiabilidadRrhh::find()
                ->JOIN('INNER JOIN', 'clas_conf_rrhh_cargo', 'clas_conf_rrhh_cargo.id_clas_conf_rrhh=clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh AND clas_conf_rrhh_cargo.activate = 1 AND clas_conf_rrhh_cargo.lider_servicio = 1 AND clas_conf_rrhh_cargo.id_cargo='.$Cargos->id_cargo)
                ->where("clasificacion_confiabilidad_rrhh.activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_confiabilidad = [];
            foreach ($clasificacion_confiabilidad as $key => $value) {
                $array_clasificacion_confiabilidad[$value['id_clas_conf_rrhh']] = $value->area->nombre.' - '.$value['descripcion'];
            }

            $Empleado = Empleado::find()
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleados= [];
            foreach ($Empleado as $key => $value) {
                $array_empleados[$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
            }

            $Cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargos= [];
            foreach ($Cargo as $key => $value) {
                $array_cargos[$value['id_cargo']] =$value['codigo'].' - '.$value['nombre'];
            }

            $EmpleadoCargo = EmpleadoCargo::find()
            ->all();
            $array_asociacioncargo = [];
            foreach ($EmpleadoCargo as $key => $value) {
                $array_asociacioncargo[$value->id_empleado] = $value->cargo->nombre;
            }

            return $this->render('CreareditarDatosConfiabilidad', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Novedad',
                'permisos' => $permisos,
                'array_clasificacion_confiabilidad' => $array_clasificacion_confiabilidad,
                'array_empleados' => $array_empleados,
                'array_cargos' => $array_cargos,
                'array_asociacioncargo' => $array_asociacioncargo,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Consulta empleados desde una clasificacion elegido.
    **/
    public function actionEmpleadosxclasificacion(){
        // ini_set('memory_limit', '-1');
        try {
            if(Yii::$app->request->post()){
                $Empleado = Empleado::find()
                    ->innerjoin("empleado_cargo", "empleado_cargo.id_empleado=empleado.id_empleado" )
                    ->innerjoin("cargo", "cargo.id_cargo=empleado_cargo.id_cargo" )
                    ->innerjoin("clas_conf_rrhh_cargo", "clas_conf_rrhh_cargo.id_cargo=cargo.id_cargo AND clas_conf_rrhh_cargo.lider_servicio=0 AND clas_conf_rrhh_cargo.id_clas_conf_rrhh=".Yii::$app->request->post('clasificacion') )

                    ->where("empleado.activate=:activate", [":activate" => 1])
                    ->orderBy(['empleado.nombre' => SORT_ASC])
                ->All();
                $array_empleados= [];
                foreach ($Empleado as $key => $value) {
                    $array_empleados[$value['id_empleado']] =$value['codigo'].' - '.$value['nombre'].' '.$value['apellido'];
                }
                if($array_empleados){
                    return json_encode(array('success' => 1, 'msg' => $array_empleados));
                }else{
                    return json_encode(array('success' => 0, 'msg' => '<label>No se han encontrado empleados con los cargos a los que puede realizar novedades.</label>')); 
                }

            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>No ha seleccionado ninguna novedad.</label>')); 
            }

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRevisarexistentesnovedad(){
        // Se valida si es creación

        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Novedad::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Novedad::findOne(['id_novedad' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Novedad::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }

    /**
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Novedar the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelNovedad($id)
    {
        if (($model = Novedad::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Eliminar un instrumento de evaluación teórica.
     */
    public function actionDelete($id){
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function actionHistcomparendos(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->render('ReporteComparendos', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'items' => (new Consultas)->ComparendosRealizados(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVerdocumento(){
        // exit(Yii::$app->request->baseUrl.'/uploads/empleados/'.Yii::$app->request->get('model'));
        ob_start();
        // ob_end_flush();
        $imagen = Yii::$app->request->baseUrl.'/uploads/empleados/'.Yii::$app->request->get('model');
        echo "<H4>VER DOCUMENTO ".Yii::$app->request->get('tipo_documento')."</H4>";
        echo "<div class='text-center'><img src='$imagen' style='width:100%; height:auto'></div>";
        echo "<br/><br/><div class='text-right'><button class='btn btn-default' data-dismiss='modal'>Cerrar</button></div>";
    }

	public function actionAsociacionhorario(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$empleados = Empleado::find()
				->Select('empleado.id_empleado, empleado.nro_identificacion, empleado.codigo, empleado.nombre, empleado.apellido, cargo.nombre AS cargo')
				->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
				->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND id_area = '.Yii::$app->params['id_area_gestion_rrhh'])
				->Where('empleado.id_empresa=:id_empresa AND empleado.activate=:activate',[':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
				->asArray()
			->All();

			$turno = Turno::find()
				->Select('id_turno, codigo, nombre, hora_inicio, hora_fin')
				->Where('id_empresa=:id_empresa AND activate=:activate',[':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
				->orderBy('nombre ASC')
			->All();
			$array_turno = [];
			foreach ($turno AS $key => $value) {
				$array_descansos = [];
				// echo "<pre>array_descansos : ";print_r($value->descansoTurnos);die;
				foreach ($value->descansoTurnos AS $key1 => $value2) {
					if($value2->activate == 1){
						// echo "<pre>descansos : ";print_r($value2);

						$tiempo_en_segundos = $value2->hora_inicio*3600;
						$horas = floor($tiempo_en_segundos / 3600);
						$minutos = floor(($tiempo_en_segundos - ($horas * 3600)) / 60);
						$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
						$hora_inicio_descanso = ($horas<=9?'0'.$horas:$horas) . ':' . ($minutos<=9?'0'.$minutos:$minutos);

						$tiempo_en_segundos = $value2->hora_fin*3600;
						$horas = floor($tiempo_en_segundos / 3600);
						$minutos = floor(($tiempo_en_segundos - ($horas * 3600)) / 60);
						$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
						$hora_fin_descanso = ($horas<=9?'0'.$horas:$horas) . ':' . ($minutos<=9?'0'.$minutos:$minutos);

						$array_descansos[$value2->id_descanso_turno] = [
							'nombre' => $value2->nombre,
							'horario' => $hora_inicio_descanso.' - '.$hora_fin_descanso,
						];
					}
				}
				
				$hora_inicio = date_format(date_create($value->hora_inicio), 'H:i');
				$hora_fin = date_format(date_create($value->hora_fin), 'H:i');
				$array_turno[$value->id_turno] = [
					'nombre' => '('.$value->codigo.')'.' '.$value->nombre,
					'horario' => $hora_inicio.' - '.$hora_fin,
					'descansos' => $array_descansos,
				];
			}

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			$diasfestivos = DiasFestivos::find()
				->Where('activate=:activate',[':activate' => 1])
			->All();		
			$array_diasfestivos = [];
			foreach ($diasfestivos AS $key => $value) {
				$array_diasfestivos[$value->fecha] = $value->nombre;
			}

            return $this->render('AsociacionHorario', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
				'empleados' => $empleados,
				'array_turno' => $array_turno,
				'array_diasfestivos' => $array_diasfestivos,
				'array_subproceso' => $array_subproceso,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionGuardadoasignacionhorario_empleado(){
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

			// echo "\n<pre>";print_r(Yii::$app->request->post()); // die;
			if(Yii::$app->request->post('horario')){
				$objetos = new FuncionesController();
				$transaction = Yii::$app->db->beginTransaction();
				$turnos_asociados = json_decode(Yii::$app->request->post('turnos_asociados'), true);
				$subproceso_empleados = json_decode(Yii::$app->request->post('subproceso_empleados'), true);

				// Se guarda por lapsos de tiempo teniendo en cuenta los descansos
				foreach(json_decode(Yii::$app->request->post('empleados')) AS $idempleado){
					$mismo_dia = null;$index_turno = 0;
					foreach(json_decode(Yii::$app->request->post('horario')) AS $fecha => $horas){
						if($turnos_asociados[$fecha]){
							$turno = Turno::findOne(['id_turno' => $turnos_asociados[$fecha], 'activate' => 1]);
							// echo "<pre>";print_r($turno);

							$dateTimeObject1 = date_create($turno->hora_inicio); 
							$dateTimeObject2 = date_create($turno->hora_fin);
						  
							$difference = date_diff($dateTimeObject1, $dateTimeObject2); 
							// echo "\n";print_r($difference);
							$diferencia = $difference->days * 24 * 60;
							$diferencia += $difference->h * 60;
							$diferencia += $difference->i;
							if($difference->invert == 1){
								$diferencia= $diferencia*-1;
								$mismo_dia = 0;
							}else{
								$mismo_dia = 1;
							}

							// echo "\ndiferencia: ".$diferencia;
							if($diferencia < 0){
								$fecha_inicio = $fecha;
								$fecha_fin = date("Y-m-d",strtotime($fecha_inicio."+ 1 days")); 
							}else{
								$fecha_inicio = $fecha;
								$fecha_fin = $fecha_inicio;
							}
						}else{
							$fecha_inicio = $fecha;
							$fecha_fin = $fecha_inicio;
							$mismo_dia = 1;
						}

						// echo "\nfecha_inicio : ".$fecha_inicio." / fecha_fin : ".$fecha_fin;
						// echo "\nmismo_dia : ".$mismo_dia;

						$hora_inicio = $turno->hora_inicio;
						$hora_fin = $turno->hora_fin;
						if(!$turnos_asociados[$fecha]){
							$hora_inicio = null;
							$hora_fin = null;
						}
						$array_data = [
							'id_turno' => $turnos_asociados[$fecha],
							'id_empleado' => $idempleado,
							'id_subproceso' => $subproceso_empleados[$idempleado],
							'fecha_inicio' => $fecha_inicio,
							'hora_inicio' => $hora_inicio,
							'fecha_fin' => $fecha_fin,
							'hora_fin' => $hora_fin,
							'fecha_creacion' => date('Y-m-d H:i:s'),
							'usuario_id' => Yii::$app->user->id,
							'activate' => 1
						];
						$array_data_guardar[$idempleado][$index_turno]['horario'] = $array_data;

						// Obtener las horas a partir de las selecciones dadas en el calendario
						$array_horas_seleccionadas = [];
						foreach($horas AS $keyhora => $datahora){
							if($datahora == 1){
								$m = (60/(float)Yii::$app->params['nro_divisiones_hora_calendario']) * ($keyhora);

								$d = (int)($m/1440);
								$m -= $d*1440;

								$h = (int)($m/60);
								$m -= $h*60;

								// echo "\n".($h<=9?"0$h":$h).':'.($m<=9?"0$m":$m);
								$array_horas_seleccionadas[$index][] = $objetos->round_time(($h<=9?"0$h":$h).':'.($m<=9?"0$m":$m),(60/Yii::$app->params['nro_divisiones_hora_calendario']));
							}else{
								$index++;
							}
						}

						// echo "\n<pre>array_horas_seleccionadas : ";print_r($array_horas_seleccionadas);
						// Obtener fecha inicio y fin de los rangos seleccionadas
						$array_horas_guardar = [];
						foreach($array_horas_seleccionadas AS $data){
							$array_horas_guardar[] = [
								'fi'=>$data[0],
								'ff'=> date("H:i", strtotime($data[count($data)-1]."+ ".(60/Yii::$app->params['nro_divisiones_hora_calendario'])." minutes")),
							];
						}
						// Reorganizar horas si son de diferente día.
						if($mismo_dia == 0){
							$array_horas_guardar = array_reverse($array_horas_guardar);
						}

						// echo "\n<pre>array_horas_guardar : ";print_r($array_horas_guardar);die;
						foreach($array_horas_guardar AS $data){
							// Asociar horario del rango seleccionado por el usuario cuando no hay turno
							if(!$turnos_asociados[$fecha]){
								$array_data_guardar[$idempleado][$index_turno]['horario']['hora_inicio'] = $data['fi'];
								$array_data_guardar[$idempleado][$index_turno]['horario']['hora_fin'] = $data['ff'];
							}

							$array_data = [
								'hora_inicio' => $data['fi'],
								'hora_fin' => $data['ff'],
							];

							$hr = explode(':', $data['ff']);
							$index = (($hr[0]*60)+($hr[1]));

							$array_data_guardar[$idempleado][$index_turno]['horas'][$index] = $array_data;
						}

						if($array_data_guardar[$idempleado][$index_turno]['horas']){
							ksort($array_data_guardar[$idempleado][$index_turno]['horas']);
						}else{
							unset($array_data_guardar[$idempleado][$index_turno]);
						}

						$index_turno++;
					}

					// echo "\n===============================================================";
				}

				// echo "\n<pre>array_data_guardar : ";print_r($array_data_guardar); die;
				$this->actionCrearRegistrohorario_empleado($array_data_guardar, $transaction);

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se asignan los horarios correctamente.</label>'));
			}

			return json_encode(array('success' => 0, 'msg' => '<label>No se envía horarios para asignar.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionAsociaciontareatecnico(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				$extensiones = ['xls','xlsx'];
				$array_errores_archivo = [];

				// echo "<pre>";print_r($_FILES);die;

				if($_FILES['file']){
					// echo "<pre>";print_r($_FILES['file']);

					if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
						return $this->render('error-cargue_archivo', [
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => "TIPO DE ARCHIVO NO PERMITIDO",
						]);
					}

					// https://github.com/moonlandsoft/yii2-phpexcel
					$config = [];
					$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
					// echo "<pre>";print_r($info);echo count($info);die;

					$count = count($info ?? []);
					if($count < 1) {
						$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS UNA HOJA CON INFORMACIÓN";
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo empleados - tareas',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					//-------------------------- SE CARGA HOJA
					// echo "<pre>";print_r($info[0]);die;
					if(!isset($info[0])) {
						$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA DEBE TENER INFORMACIÓN";
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo empleados - tareas',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$TareaTeorica = TareaTeorica::find()
						->where('activate=:activate', [':activate' => 1])
					->All();
					$array_tarea_teorica = [];
					foreach($TareaTeorica AS $data){
						$array_tarea_teorica[$data->id_tarea_teorica] = $data->id_tarea_teorica;
					}

					$Empleado = Empleado::find()
						->where("activate=:activate", [":activate" => 1])
					->all();
					$array_empleado = [];
					foreach ($Empleado as $key => $data) {
						$array_empleado[strtoupper($data->codigo)] = $data->id_empleado;
					}		

					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja1 = 2;
					foreach($info AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja1){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}

					foreach($array_data AS $valores){
						if(!$valores[0]){
							$array_errores_archivo[] = 'El código empleado es obligatorio en la tarea <em class = "text-danger"><u>'.$valores[1].'</u></em>.';
						}

						if( !$array_empleado[strtoupper($valores[0])]){
							$array_errores_archivo[] = 'El código empleado <em class = "text-danger"><u>'.$valores[0].'</u></em> en la tarea <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
						}

						if(!$valores[1]){
							$array_errores_archivo[] = 'La tarea es obligatoria en el empleado de codigo <em class = "text-danger"><u>'.$valores[0].'</u></em>.';
						}

						if(!$array_tarea_teorica[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'La tarea <em class = "text-danger"><u>'.$valores[1].'</u></em> en el empleado <em class = "text-danger"><u>'.$valores[0].'</u></em> no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);die;
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo empleados - tareas',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						// Inactivar asociaciones existentes
						TareaTeoricaCargoEmpleado::updateAll(['activate' => 0], 'id_empleado = '.$array_empleado[strtoupper($valores[0])].' AND id_tarea_teorica = '.$valores[1]);

						// Insertar nuevos asociaciones 
						$this->insertarAsociacionEmpTar(
							$array_empleado[strtoupper($valores[0])]
							, $valores[1]
							, $transaction
						);
					}
				}

				$transaction->commit();
				return $this->refresh();
			}

            $cargo = Cargo::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargo = [];
            foreach ($cargo as $key => $value) {
                $array_cargo[$value->id_cargo] = TRIM($value->nombre);
            }

            // Obtener agrupadores ya usadas en tareas teoricas
            $empleado = Empleado::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_empleado = [];
            foreach ($empleado as $key => $value) {
                $usos = TareaTeoricaCargoEmpleado::find()
                    ->where("activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_empleado' ,$value->id_empleado])
                ->count();
                $array_empleado[$value->id_empleado] = ['nombre' => strtoupper(TRIM($value->nombre).' '.TRIM($value->apellido)), 'usos' => $usos];
            }

            // Obtener agrupadores ya usados en tareas
            $array_tarea = [];
            foreach ((new Consultas)->lista_tareas() as $key => $value) {
                $usos = TareaTeoricaCargoEmpleado::find()
                    ->where("activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_tarea_teorica' ,$value->id_tarea_teorica])
                ->count();

                $array_tarea[$value['id_tarea_teorica']] = ['nombre' => strtoupper(TRIM($value['complemento'])), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de las tareas con tecnicos
            $asociaciones_tarea = TareaTeoricaCargoEmpleado::find()
                ->select(['id_tarea_teorica', 'COUNT(id_empleado) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_tarea_teorica')
				->createCommand()
            ->queryAll();
            $array_asociaciones_tarea = [];
            foreach ($asociaciones_tarea as $key => $value) {
                $array_asociaciones_tarea[$value['id_tarea_teorica']] = ['usos' => $value['usos']];
            }

            // Obtener numero de asociaciones de los tecnicos con tareas
            $asociaciones_empleado = TareaTeoricaCargoEmpleado::find()
                ->select(['id_empleado', 'COUNT(id_tarea_teorica) AS usos'])
                ->where("activate = :activate",  [":activate" => 1])
                ->groupBy('id_empleado')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_empleado = [];
            foreach ($asociaciones_empleado as $key => $value) {
                $array_asociaciones_empleado[$value['id_empleado']] = ['usos' => $value['usos']];
            }

			$NotaAyuda = NotaAyuda::find()
				->where("activate=:activate AND id_elemento=:id_elemento", [":activate" => 1, ":id_elemento" => $respuesta['key']])
				->orderBy(['orden' => SORT_ASC])
			->All();
			$array_nota_ayuda = [];
			foreach ($NotaAyuda as $key => $value) {
				$array_nota_ayuda[$value['attributes']['id_nota_ayuda']] = $value['attributes']['nota'];
			}

            $searchModelActivo = new EmpleadoSearch();
			$params = Yii::$app->request->queryParams;
			$params['empleado.activate'] = 1; // Se filtra solo los que esta activos

            $dataProviderActivo = $searchModelActivo->search($params);			
			// Se filtra con id_cargo seleccionado
			if(Yii::$app->request->post('id_cargo')){
				$id_cargo = Yii::$app->request->post('id_cargo');
				Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario] = $id_cargo;
			}else{
				if(Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario]){
					$id_cargo = Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario];
				}else{
					$id_cargo = -1;
				}
			}
			$dataProviderActivo->query->andWhere('empleado_cargo.id_cargo = '.$id_cargo);

            $searchModelTarea = new TareaTeoricaSearch();
            $searchModelTarea->activate = 1; // Se filtra solo las que esta activos
            $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
			// Se filtra con id_cargo seleccionado
			if(Yii::$app->request->post('id_cargo')){
				$id_cargo = Yii::$app->request->post('id_cargo');
				Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario] = $id_cargo;
			}else{
				if(Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario]){
					$id_cargo = Yii::$app->session["humano-asociaciontareatecnico-".Yii::$app->user->identity->id_usuario];
				}else{
					$id_cargo = -1;
				}
			}
			$dataProviderTarea->query->andWhere('tarea_teorica_cargo.id_cargo = '.$id_cargo);
            // $dataProviderTarea->pagination->pageSize = 3;
			// $dataProviderTarea->pagination->params = ['id_cargo' => $id_cargo];
            return $this->render('asociacion_tarea_tecnico', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                'searchModelTarea' => $searchModelTarea,
                'dataProviderTarea' => $dataProviderTarea,
                'array_activo' => $array_empleado,
                'array_asociaciones_activo' => $array_asociaciones_empleado,
                'array_tarea' => $array_tarea,
                'array_asociaciones_tarea' => $array_asociaciones_tarea,
                'array_cargo' => $array_cargo,
				'id_cargo' => $id_cargo,
                'permisos' => $permisos,
				'array_nota_ayuda' => $array_nota_ayuda,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVerhorariosasignados(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$turno = Turno::find()
				->Select('id_turno, codigo, nombre, hora_inicio, hora_fin')
				->Where('id_empresa=:id_empresa AND activate=:activate',[':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
				->orderBy('nombre ASC')
			->All();
			$array_turno = [];
			$objetos = new FuncionesController();
			foreach ($turno AS $key => $value) {
				$array_descansos = [];
				// echo "<pre>array_descansos : ";print_r($value->descansoTurnos);die;
				foreach ($value->descansoTurnos AS $key1 => $value2) {
					if($value2->activate == 1){
						// echo "<pre>descansos : ";print_r($value2);

						$tiempo_en_segundos = $value2->hora_inicio*3600;
						$horas = floor($tiempo_en_segundos / 3600);
						$minutos = floor(($tiempo_en_segundos - ($horas * 3600)) / 60);
						$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
						$hora_inicio_descanso = ($horas<=9?'0'.$horas:$horas) . ':' . ($minutos<=9?'0'.$minutos:$minutos);
						
						
						$tiempo_en_segundos = $value2->hora_fin*3600;
						$horas = floor($tiempo_en_segundos / 3600);
						$minutos = floor(($tiempo_en_segundos - ($horas * 3600)) / 60);
						$segundos = $tiempo_en_segundos - ($horas * 3600) - ($minutos * 60);
						$hora_fin_descanso = ($horas<=9?'0'.$horas:$horas) . ':' . ($minutos<=9?'0'.$minutos:$minutos);

						$array_descansos[$value2->id_descanso_turno] = [
							'nombre' => $value2->nombre,
							'horario' => $objetos->round_time($hora_inicio_descanso,(60/Yii::$app->params['nro_divisiones_hora_calendario'])).' - '.$objetos->round_time($hora_fin_descanso,(60/Yii::$app->params['nro_divisiones_hora_calendario'])),
						];
					}
				}
				
				$hora_inicio = date_format(date_create($value->hora_inicio), 'H:i');
				$hora_fin = date_format(date_create($value->hora_fin), 'H:i');
				$array_turno[$value->id_turno] = [
					'nombre' => '('.$value->codigo.')'.' '.$value->nombre,
					'horario' => $hora_inicio.' - '.$hora_fin,
					'descansos' => $array_descansos,
				];
			}

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			$diasfestivos = DiasFestivos::find()
				->Where('activate=:activate',[':activate' => 1])
			->All();		
			$array_diasfestivos = [];
			foreach ($diasfestivos AS $key => $value) {
				$array_diasfestivos[$value->fecha] = $value->nombre;
			}

            $searchModel = new EmpleadoHorarioSearch();
			// $params = Yii::$app->request->post();
			$params = Yii::$app->request->queryParams;
			$params['empleado_horario.activate'] = 1;
			$params['id_area'] = Yii::$app->params['id_area_gestion_rrhh'];			
			if(Yii::$app->request->get('id') !== '%' && Yii::$app->request->get('id')){
				$params['empleado_horario.id_empleado'] = Yii::$app->request->get('id');
			}

            $dataProvider = $searchModel->search($params);
			$dataProvider->query->andWhere('empleado_horario.activate = 1');

			if(Yii::$app->request->get('id') !== '%' && Yii::$app->request->get('id')){
				$dataProvider->query->andWhere('empleado_horario.id_empleado = '.Yii::$app->request->get('id'));
			}

            return $this->render('verHorariosAsignados', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Turnos Asignados',
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'data' => base64_encode(json_encode(Yii::$app->request->get())),
                'id' => Yii::$app->request->get('id'),
                'empleado' => Empleado::findOne(['id_empleado' => Yii::$app->request->get('id')]),
                'array_turno' => $array_turno,
				'array_diasfestivos' => $array_diasfestivos,
                'array_subproceso' => $array_subproceso,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionEdicionasignacionhorario_empleado(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // if($respuesta == 2){
                // return $this->render('error', [
                    // 'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    // 'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                // ]);
            // }

			// echo "\n<pre>";print_r(Yii::$app->request->post()); // die;
			if(Yii::$app->request->post()){
				$objetos = new FuncionesController();
				$transaction = Yii::$app->db->beginTransaction();

				$findme   = 'id_turno-';
				$array_registros = [];
				foreach(Yii::$app->request->post() AS $key => $data){
					if (strpos($key, $findme) !== false) {					
						$array_registros[] = str_replace($findme ,'', $key);
					}
				}
				// echo "\n<pre>array_registros : ";print_r($array_registros);

				// Inactivar registros de turnos eliminados
				if(Yii::$app->request->post('eliminados')){
					foreach(explode(',', TRIM(Yii::$app->request->post('eliminados'),',')) AS $key => $data){
						EmpleadoHorario::updateAll(['activate' => 0], 'id_empleado_horario = '.$data);					
						EmpleadoHorarioHoras::updateAll(['activate' => 0], 'id_empleado_horario = '.$data);					
					}
				}

				$array_empleado_horario = [];$array_horas_turno = [];
				foreach($array_registros AS $key => $data){
					// echo "\n id_empleado_horario : ".$data;
/*
					if(Yii::$app->request->post('id_turno-'.$data)){
						$index = Yii::$app->request->post('id_empleado-'.$data).
						'|'.Yii::$app->request->post('id_turno-'.$data).
						'|'.Yii::$app->request->post('fecha_inicio-'.$data).
						'|'.Yii::$app->request->post('fecha_fin-'.$data).
						'|'.Yii::$app->request->post('id_subproceso-'.$data);

						$array_empleado_horario[md5($index)] = [
							'id_empleado' => Yii::$app->request->post('id_empleado-'.$data),
							'id_subproceso' => Yii::$app->request->post('id_subproceso-'.$data),
							'id_turno' => Yii::$app->request->post('id_turno-'.$data),
							'fecha_inicio' => Yii::$app->request->post('fecha_inicio-'.$data),
							'fecha_fin' => Yii::$app->request->post('fecha_fin-'.$data),
						];

						// echo "<pre>";print_r(json_decode(Yii::$app->request->post('horario-'.$data)));
						if(!$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)]){
							foreach(json_decode(Yii::$app->request->post('horario-'.$data)) AS $datahorario){
								$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)][] = $datahorario->hora_inicio;
								$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)][] = $datahorario->hora_fin;
							}
						}
					}else{
						$index = Yii::$app->request->post('id_empleado-'.$data).
						'|'.Yii::$app->request->post('id_turno-'.$data).
						'|'.Yii::$app->request->post('fecha_inicio-'.$data).
						'|'.Yii::$app->request->post('hora_inicio-'.$data).
						'|'.Yii::$app->request->post('fecha_fin-'.$data).
						'|'.Yii::$app->request->post('hora_fin-'.$data).
						'|'.Yii::$app->request->post('id_subproceso-'.$data);

						$array_empleado_horario[md5($index)] = [
							'id_empleado' => Yii::$app->request->post('id_empleado-'.$data),
							'id_turno' => Yii::$app->request->post('id_turno-'.$data),
							'fecha_inicio' => Yii::$app->request->post('fecha_inicio-'.$data),
							'hora_inicio' => Yii::$app->request->post('hora_inicio-'.$data),
							'fecha_fin' => Yii::$app->request->post('fecha_fin-'.$data),
							'hora_fin' => Yii::$app->request->post('hora_fin-'.$data),
							'id_subproceso' => Yii::$app->request->post('id_subproceso-'.$data),
						];
					}
*/

					$index = Yii::$app->request->post('id_empleado-'.$data).
					'|'.Yii::$app->request->post('id_turno-'.$data).
					'|'.Yii::$app->request->post('fecha_inicio-'.$data).
					'|'.Yii::$app->request->post('hora_inicio-'.$data).
					'|'.Yii::$app->request->post('fecha_fin-'.$data).
					'|'.Yii::$app->request->post('hora_fin-'.$data).
					'|'.Yii::$app->request->post('id_subproceso-'.$data);

					$array_empleado_horario[md5($index)] = [
						'id_empleado' => Yii::$app->request->post('id_empleado-'.$data),
						'id_turno' => Yii::$app->request->post('id_turno-'.$data),
						'fecha_inicio' => Yii::$app->request->post('fecha_inicio-'.$data),
						'hora_inicio' => Yii::$app->request->post('hora_inicio-'.$data),
						'fecha_fin' => Yii::$app->request->post('fecha_fin-'.$data),
						'hora_fin' => Yii::$app->request->post('hora_fin-'.$data),
						'id_subproceso' => Yii::$app->request->post('id_subproceso-'.$data),
					];

					if(Yii::$app->request->post('id_turno-'.$data)){
						if(!$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)]){
							foreach(json_decode(Yii::$app->request->post('horario-'.$data)) AS $datahorario){
								$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)][] = $datahorario->hora_inicio;
								$array_horas_turno[Yii::$app->request->post('id_turno-'.$data)][] = $datahorario->hora_fin;
							}
						}
					}

					// Se inactiva registro anterior por proceso de edición
					EmpleadoHorario::updateAll(['activate' => 0], 'id_empleado_horario = '.$data);					
					EmpleadoHorarioHoras::updateAll(['activate' => 0], 'id_empleado_horario = '.$data);					
				}
				// echo "\n<pre>array_horas_turno = ";print_r($array_horas_turno);
				// echo "\n<pre>array_empleado_horario : ";print_r($array_empleado_horario); 
				// die;

				$index_turno = 0;
				foreach($array_empleado_horario AS $key => $data){
					// echo "\nid_turno = ".$data['id_turno'];
					if($data['id_turno']){
						$array_data = [
							'id_turno' => $data['id_turno'],
							'id_empleado' => $data['id_empleado'],
							'id_subproceso' => $data['id_subproceso'],
							'fecha_inicio' => $data['fecha_inicio'],
							// 'hora_inicio' => $array_horas_turno[$data['id_turno']][0],
							'hora_inicio' => $data['hora_inicio'],
							'fecha_fin' => $data['fecha_fin'],
							// 'hora_fin' => end($array_horas_turno[$data['id_turno']]),
							'hora_fin' => $data['hora_fin'],
							'fecha_creacion' => date('Y-m-d H:i:s'),
							'usuario_id' => Yii::$app->user->id,
							'activate' => 1
						];
						$array_data_guardar[$data['id_empleado']][$index_turno]['horario'] = $array_data;

						// echo "\n<pre>array_horas_turno : ";print_r($array_horas_turno[$data['id_turno']]); // die;
						foreach($array_horas_turno[$data['id_turno']] AS $keyhr => $datahr){
							if($keyhr%2 !== 0){
								$array_data = [
									'hora_inicio' => $array_horas_turno[$data['id_turno']][$keyhr-1],
									'hora_fin' => $datahr,
								];

								$hr = explode(':', $datahr);
								$index = (($hr[0]*60)+($hr[1]));

								$array_data_guardar[$data['id_empleado']][$index_turno]['horas'][$index] = $array_data;
							}
						}
					}else{
						// Crear nuevo empleado_horario cuando no se asocio turno
						$array_data = [
							'id_turno' => null,
							'id_empleado' => $data['id_empleado'],
							'id_subproceso' => $data['id_subproceso'],
							'fecha_inicio' => $data['fecha_inicio'],
							'hora_inicio' => $data['hora_inicio'],
							'fecha_fin' => $data['fecha_fin'],
							'hora_fin' => $data['hora_fin'],
							'fecha_creacion' => date('Y-m-d H:i:s'),
							'usuario_id' => Yii::$app->user->id,
							'activate' => 1
						];

						$array_data_guardar[$data['id_empleado']][$index_turno]['horario'] = $array_data;

						$array_data = [
							'hora_inicio' => $data['hora_inicio'],
							'hora_fin' => $data['hora_fin'],
						];

						$hr = explode(':', $data['hora_fin']);
						$index = (($hr[0]*60)+($hr[1]));

						$array_data_guardar[$data['id_empleado']][$index_turno]['horas'][$index] = $array_data;
					}
					$index_turno++;
				}

				// echo "\n<pre>array_data_guardar =  ";print_r($array_data_guardar);die;
				$this->actionCrearRegistrohorario_empleado($array_data_guardar, $transaction);

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se asignan los horarios correctamente.</label>'));
			}

			return json_encode(array('success' => 0, 'msg' => '<label>No se envía horarios para asignar.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function actionCrearRegistrohorario_empleado($array, $transaction){
		// echo "\n<pre>array =  ";print_r($array);die;
		if($array){
			foreach($array AS $data){
				foreach($data AS $data1){
					$activate = $data1['horario']['activate'];
					$usuario_id = $data1['horario']['usuario_id'];
					$fecha_creacion = $data1['horario']['fecha_creacion'];

					$empleadohorario = new EmpleadoHorario();
					$empleadohorario->id_turno = $data1['horario']['id_turno'];
					$empleadohorario->id_empleado = $data1['horario']['id_empleado'];
					$empleadohorario->id_subproceso = $data1['horario']['id_subproceso'];
					$empleadohorario->fecha_inicio = $data1['horario']['fecha_inicio'];
					$empleadohorario->hora_inicio = $data1['horario']['hora_inicio'];
					$empleadohorario->fecha_fin = $data1['horario']['fecha_fin'];
					$empleadohorario->hora_fin = $data1['horario']['hora_fin'];
					$empleadohorario->fecha_creacion = $fecha_creacion;
					$empleadohorario->usuario_id = $usuario_id;
					$empleadohorario->activate = $activate;
					if(!$empleadohorario->save()){
						Yii::error("No se pudo crear la horario al empleado: " . print_r($empleadohorario->getErrors(), true), "error", "application.controller.HumanoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el horario al empleado '.$idempleado.'</label>'));
					}

					if($data1['horas']){
						foreach($data1['horas'] AS $data2){
							$empleadohorariohoras = new EmpleadoHorarioHoras();
							$empleadohorariohoras->id_empleado_horario = $empleadohorario->id_empleado_horario;
							$empleadohorariohoras->hora_inicio = $data2['hora_inicio'];
							$empleadohorariohoras->hora_fin = $data2['hora_fin'];
							$empleadohorariohoras->fecha_creacion = $fecha_creacion;
							$empleadohorariohoras->usuario_id = $usuario_id;
							$empleadohorariohoras->activate = $activate;
							if(!$empleadohorariohoras->save()){die('2222');
								Yii::error("No se pudo crear las  horas del horario empleado: " . print_r($empleadohorariohoras->getErrors(), true), "error", "application.controller.HumanoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear las horas del horario empleado '.$idempleado.'</label>'));
							}
						}
					}
				}
			}
		}
	}

    /**
     * Displays a single TareaTeoricaCargoEmpleado model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionViewasocemptar(){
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
                if($value['url'] == 'humano')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // echo "<pre>";print_r(Yii::$app->request->get());die;
            $datos = null;
            if(Yii::$app->request->get('id_empleado')){
                $datos = $this->actionConsulta_tareas_empleado(Yii::$app->request->get('id_empleado'));
                $titulo = 'tareas con empleado '.Yii::$app->request->get('nombre');
            }else{
                $datos = $this->actionConsulta_empleado_tarea(Yii::$app->request->get('id_tarea'));
                $titulo = 'empleados con tarea '.Yii::$app->request->get('nombre');
            }

            return $this->renderAjax('view', [
                'id_modulo' => $id_modulo,
                'modulo' => $titulo,
                'datos' => $datos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConsulta_tareas_empleado($id_empleado = null){
        try {
            if(Yii::$app->request->post() || $id_empleado){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_empleado = Yii::$app->request->post('id');

                $tareas = TareaTeoricaCargoEmpleado::find()
                    ->where("id_empleado=:id_empleado", [':id_empleado' => $id_empleado])
                    ->andWhere("activate=:activate", [':activate' => 1])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($tareas as $key => $value){
					// echo "<pre>";print_r($value->tareaTeorica->tareaTeorica->accion->nombre);die;
                    $array[$value->id_tarea_teorica] = ['id_tarea' => $value->id_tarea_teorica, 'tarea' =>  TRIM($value->tareaTeorica->tareaTeorica->accion->nombre).' '.($value->tareaTeorica->tareaTeorica->parte->nombre?TRIM($value->tareaTeorica->tareaTeorica->parte->nombre):TRIM($value->tareaTeorica->tareaTeorica->complemento0->nombre))];

                    $array_nombre[$value->id_tarea_teorica] = (TRIM($value->tareaTeorica->tareaTeorica->accion->nombre).' '.($value->tareaTeorica->tareaTeorica->parte->nombre?TRIM($value->tareaTeorica->tareaTeorica->parte->nombre):TRIM($value->tareaTeorica->tareaTeorica->complemento0->nombre))).' <em><b>-> '.TRIM($value->empleado->nombre).' '.TRIM($value->empleado->apellido).' ('.TRIM($value->empleado->codigo).')</b></em>';
                }

                if(Yii::$app->request->post('id'))
                    return json_encode($array);
                else
                    return $array_nombre;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        } 
    }

    public function actionConsulta_empleado_tarea($id_tarea = null){
        try {
            if(Yii::$app->request->post() || $id_tarea){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_tarea = Yii::$app->request->post('id');

                $activos = TareaTeoricaCargoEmpleado::find()
                    ->where("id_tarea_teorica=:id_tarea_teorica", [':id_tarea_teorica' => $id_tarea])
					->andWhere("activate=:activate", [':activate' => 1])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($activos as $key => $value){
                    $array[$value['id_empleado']] = ['id_empleado' => $value['id_empleado'], 'empleado' => TRIM($value->empleado->nombre).' '.TRIM($value->empleado->apellido).' ('.$value->empleado->codigo.')'];
                
                    $array_nombre[$value->id_empleado] = (TRIM($value->tareaTeorica->tareaTeorica->accion->nombre).' '.($value->tareaTeorica->tareaTeorica->parte->nombre?TRIM($value->tareaTeorica->tareaTeorica->parte->nombre):TRIM($value->tareaTeorica->tareaTeorica->complemento0->nombre))).' <em><b>-> '.TRIM($value->empleado->nombre).' '.TRIM($value->empleado->apellido).' ('.TRIM($value->empleado->codigo).')</b></em>';
				}

                if(Yii::$app->request->post('id'))
                    return json_encode($array);
                else
                    return $array_nombre;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        } 
    }

    public function actionEdicionasociacionempltar(){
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
                if($value['url'] == 'humano')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->post('id_empleado')){
                Yii::$app->session->open(); 
                Yii::$app->session['humano-id_empleado'] = Yii::$app->request->post('id_empleado');
                $id_empleado = Yii::$app->request->post('id_empleado');

                Yii::$app->session['humano-id_tarea_teorica'] = null;
                $id_tarea_teorica = Yii::$app->session['humano-id_tarea_teorica'];

                Yii::$app->session['humano-nombre'] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['humano-id_empleado']){
                Yii::$app->session['humano-id_tarea_teorica'] = null;
                $id_empleado = Yii::$app->session['humano-id_empleado'];
                $nombre = Yii::$app->session['humano-nombre'];
            }

            if(Yii::$app->request->post('id_tarea_teorica')){
                Yii::$app->session->open();
                Yii::$app->session['humano-id_empleado'] = null;
                $id_empleado = Yii::$app->session['humano-id_empleado'];

                Yii::$app->session['humano-id_tarea_teorica'] = Yii::$app->request->post('id_tarea_teorica');
                $id_tarea_teorica = Yii::$app->request->post('id_tarea_teorica');

                Yii::$app->session['humano-nombre'] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['humano-id_tarea_teorica']){
                $id_tarea_teorica = Yii::$app->session['humano-id_tarea_teorica'];
                Yii::$app->session['humano-id_empleado'] = null;
                $nombre = Yii::$app->session['humano-nombre'];
            }

            if(isset($id_tarea_teorica)){
                $searchModelActivo = new EmpleadoSearch();
                $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);
				$dataProviderActivo->query->andWhere('empleado_cargo.id_cargo = '.Yii::$app->request->get('id_cargo'));
                $titulo = 'Edición Asociación Empleados';
            }

            if(isset($id_empleado)){
				$searchModelTarea = new TareaTeoricaSearch();
                $searchModelTarea->activate = 1; // Se filtra solo los que esta activos
                $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
				$dataProviderTarea->query->andWhere('tarea_teorica_cargo.id_cargo = '.Yii::$app->request->get('id_cargo'));
                $titulo = 'Edición Asociación Tareas';
            }

            $model = new TareaTeorica();
            return $this->render('edicionAsignaciones', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelActivo' => isset($searchModelActivo)?$searchModelActivo:null,
                'dataProviderActivo' => isset($dataProviderActivo)?$dataProviderActivo:null,           
                'id_tarea' => isset($id_tarea_teorica)?$id_tarea_teorica:null,
                'searchModelTarea' => isset($searchModelTarea)?$searchModelTarea:'',
                'dataProviderTarea' => isset($dataProviderTarea)?$dataProviderTarea:'',
                'id_activo' => isset($id_empleado)?$id_empleado:null,
                'id_cargo' => Yii::$app->request->get('id_cargo'),
                'nombre' => $nombre,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCreacionasociacionempltare(){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r(Yii::$app->request->post());// die;
            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();
                $msg = '';
                switch (Yii::$app->request->post('fuente')) {
                    case 'creacion':
                        // Se recorre empleados elegidas por el usuario.
                        foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                            // Se recorre tareas elegidas por el usuario.
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                if(!$this->insertarAsociacionEmpTar($id_activo, $id_tarea, $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear asociaciones con tarea_teorica: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                        }

                        $msg = '<label>Se creo la(s) asociaciones correctamente</label>';
                        break;
                    case 'edicion':
                        $array_elegidas = [];$array_usadas = [];$array_existentes = [];

                        // Si se edita un empleado
						$count = count(json_decode(Yii::$app->request->post('activos')) ?? []);
                        if($count == 1){
                            $id_activo = json_decode(Yii::$app->request->post('activos'))[0];
                            // tareas existentes en bd
                            $tarea_existente = TareaTeoricaCargoEmpleado::find()
								->innerJoin('tarea_teorica_cargo', 'tarea_teorica_cargo.id_tarea_teorica = tarea_teorica_cargo_empleado.id_tarea_teorica AND id_cargo = '.Yii::$app->request->post('id_cargo'))
                                ->where("tarea_teorica_cargo_empleado.id_empleado=:id_empleado AND tarea_teorica_cargo_empleado.activate=:activate", 
								[':id_empleado' => $id_activo, ':activate' => 1]
								)
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_empleado'].'-'.$value['id_tarea_teorica']] = $value['id_empleado'].'-'.$value['id_tarea_teorica'];
                            }

                            // tareas elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                $array_elegidas[$id_activo.'-'.$id_tarea] = $id_activo.'-'.$id_tarea;
                            }
                    
                            // // tareas teoricas incluidas en tareas de mantenimiento
                            // $tarea_usada = TareaTeorica::find()
                                // ->where("agrupacion_tarea=:agrupacion_tarea AND activate=:activate", [':agrupacion_tarea' => $id_activo, ':activate' => 1])
                                // ->groupBy('agrupacion_tarea, id_tarea_teorica')
                            // ->All();
                            // foreach ($tarea_usada as $key => $value){
                                // $array_usadas[$value['agrupacion_tarea'].'-'.$value['id_tarea_teorica']] = $value['agrupacion_tarea'].'-'.$value['id_tarea_teorica'];
                            // }
                        }

                        // Si se edita una tarea
						$count = count(json_decode(Yii::$app->request->post('tareas')) ?? []);
                        if($count == 1){
                            $id_tarea_teorica = json_decode(Yii::$app->request->post('tareas'))[0];

                            // tareas teoricas existentes en bd
                            $tarea_existente = TareaTeoricaCargoEmpleado::find()
                                ->where("id_tarea_teorica=:id_tarea_teorica", [':id_tarea_teorica' => $id_tarea_teorica])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['id_empleado'].'-'.$value['id_tarea_teorica']] = $value['id_empleado'].'-'.$value['id_tarea_teorica'];
                            }

                            // activos elegidas por el usuario
                            foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                                $array_elegidas[$id_activo.'-'.$id_tarea_teorica] = $id_activo.'-'.$id_tarea_teorica;
                            }
                        }

                        $array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
                        $array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);

                        // echo "<pre>array_existentes: ";print_r($array_existentes);
                        // echo "<pre>array_elegidas: ";print_r($array_elegidas);
                        // echo "<pre>array_usadas: ";print_r($array_usadas);
                        // echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
                        // echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
                        // die;

						$count = count($array_crear ?? []);
                        if($count > 0){
                            foreach ($array_crear as $key => $value) {
                               $datos = explode('-', $value);
                                if(!$this->insertarAsociacionEmpTar($datos[0], $datos[1], $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear asociaciones con tarea_teorica: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                            $msg = '<label>Se creo la(s) asociaciones(s) correctamente</label>';
                        }

						$count = count($array_borrar ?? []);
                        if($count > 0){
                            foreach ($array_borrar as $key => $value) {
                                $datos = explode('-', $value);
								TareaTeoricaCargoEmpleado::deleteAll("id_empleado=:id_empleado AND id_tarea_teorica=:id_tarea_teorica", [':id_empleado' => $datos[0],':id_tarea_teorica' => $datos[1]]);
							}
                            $msg = '<label>Se eliminó la(s) asociacione(s) correctamente</label>';
                        }

						$count1 = count($array_crear ?? []);
						$count2 = count($array_borrar ?? []);
                        if($count1 == 0 && $count2 == 0){
                            $msg = '<label>Se guardó correctamente sin cambios</label>';
                        }

                        if($count1 > 0 && $count2 == 0){
                            $msg = '<label>Se creo la(s) asociaciones(s) correctamente</label>';
                        }

                        if($count1 == 0 && $count2 > 0){
                            $msg = '<label>Se eliminó la(s) asociaciones(s) correctamente</label>';
                        }

                        if($count1 > 0 && $count2 > 0){
                            $msg = '<label>Se crea y elimina asociaciones(s) correctamente</label>';
                        }

                        break;
                    default:
                        return $this->render('error', [
                            'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                            'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                        ]);
                        break;
                }
                $transaction->commit();
                echo json_encode(array('success' => 1, 'msg' => $msg));exit;
            }else{
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para crear plan manto</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function insertarAsociacionEmpTar($id_empleado, $id_tarea, $transaction){
        try {
            // echo "\nid_empleado => ".$id_empleado; echo "\nid_tarea => ".$id_tarea;
            date_default_timezone_set('America/Bogota');
            $model = new TareaTeoricaCargoEmpleado();
			$model->id_tarea_teorica = $id_tarea;
            $model->id_empleado = $id_empleado;
			$model->fecha_creacion = date('Y-m-d H:i:s');
            $model->usuario_id = Yii::$app->user->id;
            $model->activate = 1;
            if(!$model->save()){
                print_r($model->getErrors());
                Yii::error('No se pudo asociar empleados a tareas '. $id_tarea . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                $transaction->rollback();
            }

            return true;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }


	// MODULO GESTION TAREAS

    // Formulario creación tareas con una novedad
    public function actionSolnovedadrrhh(){
        try {
			ini_set('memory_limit','-1');
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form..',
                ]);
            }

			// Lista para cargar select modo deteccion
             $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate AND uso=:uso", [":activate" => 1, ":id_area" => Yii::$app->params['id_area_gestion_rrhh'], "uso" => Yii::$app->params['uso_modo_deteccion']['REPORTE NOVEDAD']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];$array_mododeteccion_codigos = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
                $array_mododeteccion_codigos[strtoupper($value->codigo)] = $value->id_modo_deteccion;
            }
 
			// Lista para cargar select novedad
            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];$array_sintoma_codigos = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
                $array_sintoma_codigos[strtoupper($value->codigo)] = $value->id_sintoma;
            }

            $LugarOperacion = LugarOperacion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_lugaroperacion = [];$array_lugaroperacion_codigos = [];
            foreach ($LugarOperacion as $key => $value) {
                $array_lugaroperacion[$value['attributes']['id_lugar_operacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
                $array_lugaroperacion_codigos[strtoupper($value->codigo)] = $value->id_lugar_operacion;
            }

			// Cargue masivo novedades
			if($_FILES && !Yii::$app->request->post('Alistamiento')){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 11;
				$array_errores_archivo = [];
				if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
					return $this->render('error-cargue_archivo', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => "TIPO DE ARCHIVO NO PERMITIDO",
					]);
				}
				// https://github.com/moonlandsoft/yii2-phpexcel
				$config = [];
				$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				// echo "<pre>";print_r($info);// die;
				if(!isset($info[0]) || count($info) > 1) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SÓLO UNA HOJA CON INFORMACIÓN (NOVEDADES)";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo novedades activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$variablecontrol = VariableControl::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_variable_control = [];
				foreach ($variablecontrol as $key => $data) {
					$array_variable_control[strtoupper($data->codigo)] = $data->id_variable_control;
				}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				
				// echo "<pre>";print_r($array_data); die;
				
				foreach($array_data AS $valores){
					$partes_fecha = explode('-', $valores[0]);
					if(!$valores[0] || (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha reporte <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> debe tener el formato (YYYY-MM-DD).';
					}else{
						$interval = date_diff(date_create($valores[0]), date_create(date ('Y-m-d')));
						$dif_dias = $interval->format('%R%a');
						if($dif_dias < 0){
							$array_errores_archivo[] = 'La fecha reporte <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> debe ser menor o igual a hoy.';
						}
					}

					$vehiculo = Activo::findOne(['codigo' => TRIM(strtoupper($valores[1])), 'activate' => 1]);
					if(!$vehiculo){
						$array_errores_archivo[] = 'El código activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					if(!$valores[2] || !$array_variable_control[strtoupper($valores[2])]){
						$array_errores_archivo[] = 'La variable control de Código <em class = "text-danger"><u>'.$valores[2].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válida.';
					}

					if(!$valores[3] || ($valores[3] < 0 || !is_numeric($valores[3]))){
						$array_errores_archivo[] = 'El valor variable control <em class = "text-danger"><u>'.$valores[3].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					if($valores[4] && ($valores[4] < 0 || !is_numeric($valores[4]))){
						$array_errores_archivo[] = 'El combustible <em class = "text-danger"><u>'.$valores[4].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					if(!$valores[5] || !$array_mododeteccion_codigos[strtoupper($valores[5])]){
						$array_errores_archivo[] = 'El código modo detección <em class = "text-danger"><u>'.$valores[5].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					if($valores[6]){
						$id_empleado = Empleado::findOne(['nro_identificacion' => TRIM(strtoupper($valores[6])), 'activate' => 1])->id_empleado;
						if(!$id_empleado){
							$array_errores_archivo[] = 'La identificación posible responsable daño <em class = "text-danger"><u>'.$valores[6].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válida.';
						}
					}
					
					if($valores[7] && !$array_lugaroperacion_codigos[strtoupper($valores[7])]){
						$array_errores_archivo[] = 'El código lugar operación <em class = "text-danger"><u>'.$valores[7].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					if($valores[8] && !$array_sintoma_codigos[strtoupper($valores[8])]){
						$array_errores_archivo[] = 'El código novedad (código síntoma) <em class = "text-danger"><u>'.$valores[8].'</u></em> del activo <em class = "text-danger"><u>'.$valores[1].'</u></em> no es válido.';
					}

					// echo "<pre>";print_r($array_errores_archivo); die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$nro_revision = Alistamiento::find()
						->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
						->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
					->max('nro_revision');

					$alistamiento = new Alistamiento();
					$alistamiento->fecha_reporte = TRIM($valores[0]);
					$alistamiento->id_activo = $vehiculo->id_activo;
					$alistamiento->id_variable_control = $array_variable_control[strtoupper($valores[2])];
					$alistamiento->tipo = 'SYSSN';
					$alistamiento->valor_variable = TRIM($valores[3]);
					$alistamiento->combustible = TRIM($valores[4]);
                    $alistamiento->id_modo_deteccion = $array_mododeteccion_codigos[strtoupper($valores[5])];
                    $alistamiento->id_empleado_responsable = $id_empleado;
                    $alistamiento->id_lugar_operacion = $array_lugaroperacion_codigos[strtoupper($valores[7])];
                    $alistamiento->placa = $vehiculo->placa;
                    $alistamiento->codigo = $vehiculo->codigo;
					$alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
                    $alistamiento->instruccion_recibida = (TRIM($valores[10])?TRIM($valores[10]):'null');
                    $alistamiento->novedad = $array_sintoma[$array_sintoma_codigos[strtoupper($valores[8])]]?$array_sintoma[$array_sintoma_codigos[strtoupper($valores[8])]]:TRIM($valores[9]);
                    $alistamiento->id_area = Yii::$app->params['id_area_gestion_rrhh'];
					$alistamiento->usuario_id = Yii::$app->user->id;
                    $alistamiento->activate = 1;
					$alistamiento->fecha_creacion = date('Y-m-d H:i:s');
					if(!$alistamiento->save()){
						Yii::error("No se pudo guardar el alistamiento: " . print_r($alistamiento->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($alistamiento->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}

				$transaction->commit();
				return $this->refresh();
			}

			// Guardar novedad
			$id_alistamiento_creado = null;
            if(Yii::$app->request->post('Alistamiento')){
				// echo "<pre>";print_r(Yii::$app->request->post());die;
                $archivo = (isset($_FILES)) ? $_FILES : null;

                $transaction = Yii::$app->db->beginTransaction();
                $vehiculo = Activo::find()
					->where("id_activo=:vehiculo", [":vehiculo" => $_POST['vehiculo']])
				->One();
                // $nro_revision = Alistamiento::find()->max('nro_revision');

                $nro_revision = Alistamiento::find()
                    ->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
                    ->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
                ->max('nro_revision');

				$id_fuente = "SYSSN";
                $idpreguntas = explode('||', trim($_POST['id_pregunta'], '||'));
                $novedades = explode('||', trim($_POST['Alistamiento']['novedad'], '||'));
                $instrucciones = explode('||', trim($_POST['Alistamiento']['instruccion_recibida'], '||'));
				foreach ($novedades as $key => $value) {
                    $alistamiento = new Alistamiento();
                    $alistamiento->fecha_reporte = $_POST['Alistamiento']['fecha_reporte'];
                    $alistamiento->novedad = $value;
					$alistamiento->id_variable_control = $_POST['Alistamiento']['id_variable_control'];
					$alistamiento->valor_variable = $_POST['Alistamiento']['valor_variable'];
                    $alistamiento->combustible = $_POST['Alistamiento']['combustible'];
                    $alistamiento->instruccion_recibida = (isset($instrucciones[$key]))?$instrucciones[$key]:'null';
                    $alistamiento->usuario_id = Yii::$app->user->id;
                    $alistamiento->activate = '1';
                    $alistamiento->id_activo = $_POST['vehiculo'];
                    $alistamiento->placa = $vehiculo->placa;
                    $alistamiento->codigo = $vehiculo->codigo;
                    $alistamiento->id_pregunta = $idpreguntas[$key];
                    $alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
					$alistamiento->tipo = $id_fuente;
                    $alistamiento->id_modo_deteccion = Yii::$app->request->post('id_modo_deteccion');
                    $alistamiento->id_empleado_responsable = Yii::$app->request->post('id_empleado_responsable');
                    $alistamiento->id_lugar_operacion = Yii::$app->request->post('id_lugar_operacion');
                    $alistamiento->id_inspeccion_activo = Yii::$app->request->post('id_inspeccion_activo');
					$alistamiento->id_area = Yii::$app->params['id_area_gestion_rrhh'];
                    if(!$alistamiento->save()){
                        Yii::error("No se pudo guardar alistamiento: " . print_r($alistamiento->getErrors(), true), "error", "application.controller.HumanoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                    }

					// Actualizar variable de control
					if (in_array($id_fuente, Yii::$app->params['fuente_actualizacion_varcontrol_activa'])) {
						ValorVariableActivo::updateAll(['activate' => 0], 'id_activo = '.$_POST['vehiculo'].' AND id_variable_control = '.Yii::$app->request->post('Alistamiento')['id_variable_control']);

						$ValorVariableActivo = new ValorVariableActivo();
						$ValorVariableActivo->id_variable_control = (string)Yii::$app->request->post('Alistamiento')['id_variable_control'];
						$ValorVariableActivo->valor_variable = $_POST['Alistamiento']['valor_variable'];
						$ValorVariableActivo->usuario_id = Yii::$app->user->id;
						$ValorVariableActivo->fecha_creacion = date('Y-m-d H:i:s');
						$ValorVariableActivo->activate = 1;
						$ValorVariableActivo->id_activo = (string)$_POST['vehiculo'];
						$ValorVariableActivo->fecha_lectura = $_POST['Alistamiento']['fecha_reporte'];
						$ValorVariableActivo->fuente_actualizacion = $id_fuente;
						if(!$ValorVariableActivo->save()){
							Yii::error("No se pudo guardar valor variable en el alistamiento: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
					}

					// echo "<pre>";print_r(Yii::$app->request->post());
					// echo "<pre>";print_r($archivo);

                    // INSERTAR SOPORTES DE LA NOVEDAD
                    foreach ($archivo as $id_archivo => $value) {
                        $id_pregunta = explode("-",$id_archivo);
                        // echo "<pre>";print_r($id_pregunta[1]);die;
                        if($archivo[$id_archivo]['name'] && $id_pregunta[1] == $idpreguntas[$key]){
                            $nombre_archivo = $alistamiento->nro_revision.'-SOPORTE_'.$id_pregunta[1].'-'.$id_pregunta[2].'.'.pathinfo($archivo[$id_archivo]['name'], PATHINFO_EXTENSION);
                            $model_soporte = new Documento();
                            $model_soporte->nombre = UploadedFile::getInstanceByName($id_archivo);
                            $model_soporte->nombre->saveAs('uploads/alistamiento/'.$nombre_archivo);
                            $model_soporte->nombre = $nombre_archivo;
                            $model_soporte->usuario_id = Yii::$app->user->id;
                            $model_soporte->id_alistamiento = $alistamiento->id_alistamiento;
                            if(!$model_soporte->save()){
                                Yii::error("No se pudo guardar: " . print_r($model_soporte->getErrors(), true), "error", "application.controller.ActivoController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el soporte'));
                                exit;
                            }
                        }
                    }
					$id_alistamiento_creado.= $alistamiento->id_alistamiento.', ';
                }
                $transaction->commit();
                $nueva_insercion = 'S';
            }

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadoscargo();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['cargo']][$value['id_empleado']] = $value['codigo'].' - '.trim($value['nombre_empleado']);
            }

			// $vehiculosEmpresa = (new consultas)->vehiculosEmpresa('EMPLEADO', $lista_ac_usuario);
			// echo "<pre>vehiculosEmpresa : ";print_r($vehiculosEmpresa); // die;

			// Obtener lista empleados asignados al area del usuario logeado
			// Si existe el permiso Todas los activos muestra todos los empleados de la empresa
			if($permisos[13]){
				$vehiculo = Activo::find()
					->innerJoin('empleado', 'activo.id_empleado = empleado.id_empleado AND empleado.activate = 1 AND id_empresa = '.Yii::$app->user->identity->id_empresa)
					->innerJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
					->where("activo.activate=:activate AND id_version_pesv=:id_version_pesv", ['activate' => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
					->orderBy("TRIM(empleado.nombre) asc, TRIM(empleado.apellido) asc")
				->All();
			}else{
				$vehiculo = Activo::find()
					->innerJoin('empleado', 'activo.id_empleado = empleado.id_empleado AND empleado.activate = 1 AND id_empresa = '.Yii::$app->user->identity->id_empresa)
					->innerJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
					->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND id_area = '.Yii::$app->user->identity->id_area)
					->where("activo.activate=:activate AND id_version_pesv=:id_version_pesv", ['activate' => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
					->orderBy("TRIM(empleado.nombre) asc, TRIM(empleado.apellido) asc")
				->All();
			}

			$vehiculosEmpresa = [];
			foreach ($vehiculo as $key => $value) {
				// echo "<pre>$key : ";print_r($value->id_activo);// die;
				$vehiculosEmpresa[0]['empleado'][$value->id_activo] = TRIM($value->empleado->nro_identificacion).' - '.TRIM($value->empleado->nombre).' '.TRIM($value->empleado->apellido);
				$vehiculosEmpresa[0]['nombre'] = 'empleado';
			}
			// echo "<pre>vehiculosEmpresa : ";print_r($vehiculosEmpresa);die;

			$modulo = (new Users)->armarNombreModulo($respuesta['key']);
			// valores dados desde el formulario de inspeccion control de activos
			$array_data_inspeccion = [];
			if(Yii::$app->request->post('id_inspeccion_activo')){
				$array_data_inspeccion = [
					'id_inspeccion_activo' => Yii::$app->request->post('id_inspeccion_activo'),
					'fecha_inspeccion' => Yii::$app->request->post('fecha_inspeccion'),
					'id_activo' => Yii::$app->request->post('id_activo'),
					'valor_variable_control' => Yii::$app->request->post('valor_variable_control'),
				];

				$nombre = '';
				foreach(Yii::$app->user->identity->menu[$id_modulo['id_elemento']] AS $key => $data){
					if(is_array($data)){
						foreach($data AS $key2 => $data2){
							if($data2['opciones'][$respuesta['key']]){
								$nombre = ' - '.$data2['opciones'][$respuesta['key']]['nombre'];
							}
						}
					}
				}				
				$modulo = Yii::$app->request->post('modulo').$nombre;
				$vehiculosEmpresa = (new consultas)->vehiculosEmpresa('EMPLEADO', Yii::$app->request->post('id_activo'));
			}

            return $this->render('formularioNovedad', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => $modulo,
                'nueva_insercion' => isset($nueva_insercion)?$nueva_insercion:'N',
				'id_alistamiento_creado' => trim($id_alistamiento_creado,', '),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
                // 'id_activo' => isset($_POST['vehiculo'])?$_POST['vehiculo']:null,
                'vehiculos_empresa' => $vehiculosEmpresa,
                // 'variables_vehiculos_empresa' => (new consultas)->variablesVehiculosEmpresa(null),
                'array_mododeteccion' =>  $array_mododeteccion,
                'array_sintoma' =>  $array_sintoma,
				'array_empleados' => $array_empleados,
                'array_lugaroperacion' => $array_lugaroperacion,
                'model' => new Alistamiento(),
				'array_data_inspeccion' => $array_data_inspeccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	//-------------------------------------------------------------------------CONTROLADORES DE SOLICITUD TAREAS
	/**
	* Formulario busqueda avanzada tareas creadas
	* Se usa en solicitud de tareas
	**/
	public function actionBusquedatareasrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Estado = Estado::find()
				->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Planeacion']).")", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            $Oficio = Oficio::find()
                ->innerJoin('empleado_oficio', 'empleado_oficio.id_oficio = oficio.id_oficio')
                ->innerJoin('empleado', 'empleado.id_empleado = empleado_oficio.id_empleado')
                ->where("oficio.activate=:activate AND empleado.activate=:activate AND empleado.id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['oficio.nombre' => SORT_ASC])
               ->All();
            $array_oficio = [];    
            foreach ($Oficio as $key => $value) {
                $array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
            }

            return $this->render('Busqueda_tareas', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'metodo' => Yii::$app->requestedAction->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_prioridad' => $array_prioridad,
                'array_estado' => $array_estado,
                'array_subproceso' => $array_subproceso,
                'array_politica' => $array_politica,
                'array_tipo_politica' => $array_tipo_politica,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario donde esta el listado y creacion de tareas
	* Se usa en solicitud de tareas
	**/
    public function actionListareasrrhh(){
        try {	
			// Eliminar variables session usadas en este modulo
			// $this->eliminarSessionesUsuario();
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_tareas_creacion_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			// Yii::$app->session["humano-editarordenplaneacion-id_tarea-".Yii::$app->user->identity->id_usuario] = '-1';

			$parametros_busqueda = isset($_SESSION['humano-param_busqueda_tareas_creacion_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_tareas_creacion_'.Yii::$app->user->identity->id_usuario]:null;

			$cond = "tar_teo.id_clasificacion = '".Yii::$app->params['id_area_gestion_rrhh']."' AND ";
			if(!empty($parametros_busqueda)){
				unset($parametros_busqueda['metodo']);
				foreach ($parametros_busqueda as $key => $value) {
					if($key == 'id_activo')
						$key = 'tar.'.$key;
					if($key == 'id_causa_basica')
						$key = 'tar.'.$key;
					if($key == 'id_sintoma')
						$key = 'tar.'.$key;
					if($key == 'id_zona_maquina')
						$key = 'tar.'.$key;
					if($key == 'id_prioridad')
						$key = 'tar.'.$key;
					if($key == 'id_tarea_politica')
						$key = 'tar.'.$key;
					if($key == 'observacion')
						$key = 'tar.'.$key;
					if($key == 'id_tipo_activo')
						$key = 'act.'.$key;
					if($key == 'id_estado')
						$key = 'tar_est.'.$key;
					if($key == 'id_subproceso')
						$key = 'tar.'.$key;
					if($key == 'id_tipo_politica')
						$key = 'tip_pol.'.$key;
					if($key == 'id_politica')
						$key = 'tar.'.$key;

					if($value && $key != 'origen'){
						if($key == 'fecha_inicio' && $parametros_busqueda['fecha_final']){
							$cond.= "(CAST(tar.fecha_inicio AS date) between '".$parametros_busqueda['fecha_inicio']."' AND '".$parametros_busqueda['fecha_final']."') AND ";
						}
						if($key == 'fecha_inicio' && !$parametros_busqueda['fecha_final']){
							$cond.= "CAST(tar.fecha_inicio AS date) = '".$value."' AND ";
						}

						if($key == 'fecha_final' && !$parametros_busqueda['fecha_inicio']){
							$cond.= "CAST(tar.fecha_inicio AS date) = '".$value."' AND ";
						}

						if($key == 'tar.observacion')
							$cond.= $key ." LIKE '%".trim($value)."%' AND ";

						if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'tar.observacion')
							$cond.= $key ." IN (".$value.") AND ";
					}

					if($key == 'origen'){
						if($parametros_busqueda['origen'] == 2)
							$cond.= "tar.id_alistamiento IS NOT NULL AND tar.id_alistamiento <> 0";
						if($parametros_busqueda['origen'] == 1)
							$cond.= "tar.id_alistamiento IS NULL";
					}
				}
			}

			if($cond !='')
				$cond = "AND ".trim($cond, 'AND ');

            return $this->render('Listado_tareas', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'metodo' => Yii::$app->request->post('metodo'),
                // 'tareas' => (new Consultas)->tareas_pendientes($id_tarea=null, $cond), //tareas que no estan incluidas en alguna solicitud
				'filtro' => $cond,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionFormulariotareasrrhh(){
        try {
            $this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate AND uso=:uso", [":activate" => 1, ":id_area" => Yii::$app->params['id_area_gestion_rrhh'], "uso" => Yii::$app->params['uso_modo_deteccion']['CREACIÓN TAREA']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 2])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['nombre'];
            }

            $CausaBasica = CausaBasica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_causabasica = [];
            foreach ($CausaBasica as $key => $value) {
                $array_causabasica[$value['attributes']['id_causa_basica']] = $value['attributes']['nombre'];
            }

            $ZonaMaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_zonamaquina = [];
            foreach ($ZonaMaquina as $key => $value) {
                $array_zonamaquina[$value['attributes']['id_zona_maquina']] = $value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado.id_empleado = empleado_cargo.id_empleado')
				->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['cargo.responsable_ejecucion' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('empleado.nombre, empleado.apellido')
            ->all(); 	
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
            }

			$lista_activos = (new consultas)->vehiculosEmpresa('EMPLEADO'); // echo "<pre>";print_r($lista_activos);die;

			// // echo "<pre>";print_r(Yii::$app->request->post());die;
			// // Si es una tarea a partir de una parte
			// $tarea = Tarea::findOne(Yii::$app->request->post('id_tarea'));
			// $tarea_parte = null;
			// if($tarea->tareaPolitica->tareaTeorica['id_parte']){
				// $tarea_parte = $tarea->tareaPolitica->tareaTeorica['id_parte'];
				// $id_tarea_teorica = $tarea->tareaPolitica['id_tarea_teorica'];
			// }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

            return $this->render('CreacionTarea', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => $lista_activos ,
				'array_prioridad' => $array_prioridad,
                'array_sintoma' => $array_sintoma,
                'array_causabasica' => $array_causabasica,
                'array_mododeteccion' => $array_mododeteccion,
                'array_subproceso' => $array_subproceso,
                'array_zonamaquina' => $array_zonamaquina,
                'array_responsables' => $array_responsables,
                'datos' => Yii::$app->request->post(),
				'id_tarea_teorica' => $id_tarea_teorica,
				'tarea_parte' => $tarea_parte,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionTareasasociadasrrhh(){
        try {
			// // Obtener cargo del empleado seleccionado
			// $Empleado = Empleado::find()
				// ->innerJoin('activo','empleado.id_empleado=activo.id_empleado')
				// ->innerJoin('empleado_cargo','empleado_cargo.id_empleado=empleado.id_empleado')
				// ->where('id_activo=:id_activo',[':id_activo'=>Yii::$app->request->post('id_activo')])
			// ->all();
			// $id_cargo = 0;
			// foreach($Empleado AS $data){
				// foreach($data->empleadoCargos AS $data1){
					// $id_cargo = $data1->id_cargo;
				// }
			// }

            $TareaComplemento = TareaTeorica::find()
				// ->innerJoin('tarea_teorica_cargo','tarea_teorica_cargo.id_tarea_teorica=tarea_teorica.id_tarea_teorica AND tarea_teorica_cargo.id_cargo='.$id_cargo)
				// ->where("id_clasificacion=:id_clasificacion AND tarea_teorica.activate=:activate AND id_complemento IS NOT NULL", [":id_clasificacion" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1])
				->where("id_clasificacion=:id_clasificacion AND tarea_teorica.activate=:activate", [":id_clasificacion" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1])
				->orderBy(['complemento' => SORT_ASC])
			->All();		
            $array_data = [];
            foreach ($TareaComplemento as $key => $value) {
				$array_sintoma = [];$array_causa_basica = [];$array_zona_maquina = [];$array_nom_zona_maquina=[];
				foreach($value->tareaPoliticas AS $key1 => $value1){
				// echo "<pre>value1 : ";print_r($value1->sintomaTareaPoliticas);
					if($value1->activate == 1){
						foreach($value1->sintomaTareaPoliticas AS $key2 => $value2){
							// echo "<pre>value2 : ";print_r($value2->id_sintoma);
							if($value2->id_sintoma && $value2->activate == 1){
								$array_sintoma[$value2->id_sintoma] = $value2->id_sintoma;
							}
						}
					}

					foreach($value1->causaBasicaTareaPoliticas AS $key2 => $value2){
						if($value2->id_causa_basica && $value2->activate == 1)
							$array_causa_basica[$value2->id_causa_basica] = $value2->id_causa_basica;
					}

					foreach($value1->zonaMaquinaTareaPoliticas AS $key2 => $value2){
						if($value2->id_zona_maquina && $value2->activate == 1){
							$array_zona_maquina[$value2->id_zona_maquina] = $value2->id_zona_maquina;
							$array_nom_zona_maquina[$value2->id_zona_maquina] = TRIM($value2->zonaMaquina->nombre);
						}
					}
				}

                $array_data[$value->tareaPoliticas[0]->attributes['id_tarea_politica']] = [
					'id_tarea_teorica' => $value->id_tarea_teorica,
					'id_tarea_politica' => $value->tareaPoliticas[0]->attributes['id_tarea_politica'],
					'nombre' => trim($value->accion['nombre']).' '.($value->id_parte?trim($value->parte['nombre']):trim($value->complemento0['nombre'])),
					'tiempo_ejecucion' => $value['tiempo_ejecucion'],
					'politica_manto' => $value->tareaPoliticas[0]->politica->nombre,
					'sintoma' => $array_sintoma,
					'causa_basica' => $array_causa_basica,
					'zona_maquina' => $array_zona_maquina,
					'cadena_zonasmaquina' => $array_nom_zona_maquina,
				];
            }

			// Ordenar array por nombre tarea manteniendo los keys
			uasort($array_data, function ($a, $b) {
				return strcmp($a['nombre'], $b['nombre']);
			});
			// echo "<pre>array_data : ";print_r($array_data);die;			
			return json_encode($array_data);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Se crea una tarea.
	**/
    public function actionCreaciontarearrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); die();

				// obtener las variables de control asociadas al activo
				$array_varctrlactivos = [];
				$activo = Activo::findOne([Yii::$app->request->post('id_activo')]);
				foreach($activo->variableControlActivos AS $dataVarAct){
					if($dataVarAct->activate == 1){
						$array_varctrlactivos[] = $dataVarAct->id_variable_control;
					}
				}

				// Obtener la variable de control asociada a la tarea
				$TareaPolitica = TareaPolitica::findOne([Yii::$app->request->post('id_tarea')]);
				// echo "<pre>";print_r($TareaPolitica);
				$id_var_control = null;$var_control = null;$cod_var_control=null;
				if($TareaPolitica->tareaPoliticaFrecuencias){
					foreach($TareaPolitica->tareaPoliticaFrecuencias AS $data){
						if($data->activate == 1){
							$id_var_control = $data->frecuencia->variableControl->id_variable_control;
							$cod_var_control = $data->frecuencia->variableControl->codigo;
							$var_control = $data->frecuencia->variableControl->nombre;
						}
					}
				}

				if($TareaPolitica->attributes['id_variable_control']){
					$id_var_control = $TareaPolitica->variableControl->id_variable_control;
					$cod_var_control = $TareaPolitica->variableControl->codigo;
					$var_control =  $TareaPolitica->variableControl->nombre;
				}

				if(!in_array($id_var_control, $array_varctrlactivos)){
                    $transaction->rollback();
                    return json_encode(array('success' => 0, 'msg' => '<label>La variable '.$var_control.' de la tarea. no esta asignada al activo.</label>'));exit;
				}

                if(!Yii::$app->request->post('id_edicion')){
                    // Validar que no haya tareas no solicitadas identicas a la que se desea solicitar
                    $TareasExistentes = Tarea::find()
                        ->innerJoin('tarea_estado', 'tarea.id_tarea = tarea_estado.id_tarea AND tarea_estado.activate = 1')
                        ->where("id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo", 
                            [":id_tarea_politica" => Yii::$app->request->post('id_tarea'), ":id_activo" => Yii::$app->request->post('id_activo')])
                        ->andWhere(['IN','id_estado', Yii::$app->params['estados_no_solicitud_tarea']])
                    ->Count();
                    if($TareasExistentes > 0){
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => '<label>No se puede solicitar esta tarea porque existe una tarea que no ha sido cerrada.</label>'));
                    }

					// Obtener valor variable proyectado
					$tarea_politica = TareaPolitica::findOne(['id_tarea_politica' => Yii::$app->request->post('id_tarea'), 'activate' => 1]);
					Yii::error("TareaPolitica: " . print_r($tarea_politica, true), "error", "application.controller.EmpleadoController");
					// echo "<pre>";print_r($tarea_politica);

					// Tarea politica correctiva
					if($tarea_politica->id_politica == 3){
						$id_variable_control = $tarea_politica->id_variable_control;
					}else{
						foreach($tarea_politica->tareaPoliticaFrecuencias AS $data){
							if($data->activate == 1){
								$VariableControl = VariableControl::findOne(['id_sistema_medida' => $data->frecuencia->id_sistema_medida]);
								$id_variable_control = $VariableControl->id_variable_control;
							}
						}
					}

					if(!$id_variable_control){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se ha definido la politica de mantenimiento en la caracterización de la tarea</label>'));
					}

					$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, Yii::$app->request->post('id_activo'));
					// echo "<pre>";print_r($data_variables);

                    $insert_tarea = new Tarea;
                    $insert_tarea->fecha_inicio = Yii::$app->request->post('fecha_creacion');
                    $insert_tarea->usuario_id = Yii::$app->user->id;
                    $insert_tarea->urgente = 0;
                    $insert_tarea->id_variable_control = $id_variable_control;
					$insert_tarea->valor_var_actual = $data_variables[Yii::$app->request->post('id_activo')][$id_variable_control]['ValorMax'];
                    $insert_tarea->fecha_creacion = date('Y-m-d H:i:s');
                    // $insert_tarea->fecha_creacion = Yii::$app->request->post('fecha_creacion');

					$id_alistamiento = null;
					// Si el id_alistamiento viene desde el reporte de novedades
					if(!empty(Yii::$app->request->post('id_alistamiento'))){
						$id_alistamiento = Yii::$app->request->post('id_alistamiento');
					}else{
						// Si el id_alistamiento viene desde la creación de tareas
						if(!empty(Yii::$app->request->post('id_novedad'))){
							$id_alistamiento = Yii::$app->request->post('id_novedad');
						}
					}

                    $insert_tarea->id_alistamiento = $id_alistamiento;
                    $insert_tarea->activate = 1;
                    $insert_tarea->id_tarea_politica = Yii::$app->request->post('id_tarea');
					$insert_tarea->id_politica = $tarea_politica->id_politica;
					$accion = 'crear';
					$msg = '<label>Se creo la tarea correctamente</label>';
                }else{
                    $insert_tarea = Tarea::findOne(Yii::$app->request->post('id_edicion'));
					$insert_tarea->fecha_inicio = Yii::$app->request->post('fecha_requerida');
                    $id_tarea_politica = $insert_tarea['id_tarea_politica'];
                    $id_tarea = $insert_tarea['id_tarea'];
					$accion = 'editar';
					$msg = '<label>Se editó la tarea correctamente</label>';

					$id_alistamiento = null;
					if(!empty(Yii::$app->request->post('id_novedad'))){
						$id_alistamiento = Yii::$app->request->post('id_novedad');
					}
					$insert_tarea->id_alistamiento = $id_alistamiento;
                }

				// Si se envio una orden de trabajo se adjunta la tarea a dicha orden. Tareas creadas en planeación, programación, ejecución y cierre
				if(Yii::$app->request->post('id_orden_trabajo') && !empty(Yii::$app->request->post('id_orden_trabajo'))){
					$insert_tarea->id_solicitud_trabajo = Yii::$app->request->post('id_orden_trabajo');
					$insert_tarea->id_orden_trabajo = Yii::$app->request->post('id_orden_trabajo');
				}

				$dias_plazo = Prioridad::findOne(['id_prioridad' =>Yii::$app->request->post('id_prioridad')]);

				if($dias_plazo->attributes['plazo'] && !Yii::$app->request->post('fecha_requerida')){					
					$insert_tarea->fecha_fin = date("Y-m-d H:i:s", strtotime(Yii::$app->request->post('fecha_creacion')."+ ".$dias_plazo->attributes['plazo']." days")); 
				}else{
					// $insert_tarea->fecha_fin = Yii::$app->request->post('fecha_creacion');
					$fecha =  Yii::$app->request->post('fecha_requerida')?Yii::$app->request->post('fecha_requerida'): Yii::$app->request->post('fecha_creacion');
					$insert_tarea->fecha_fin = date("Y-m-d H:i:s", strtotime($fecha."+ ".$dias_plazo->attributes['plazo']." days")); 
				}

				$insert_tarea->id_activo = Yii::$app->request->post('id_activo');
				$insert_tarea->modo_deteccion = Yii::$app->request->post('modo_deteccion');
                $insert_tarea->id_sintoma = 1;
                $insert_tarea->id_subproceso = Yii::$app->request->post('id_subproceso');
                $insert_tarea->id_prioridad = Yii::$app->request->post('id_prioridad');
                $insert_tarea->id_causa_basica = 1;
                $insert_tarea->id_zona_maquina = 1;
                $insert_tarea->id_responsable = Yii::$app->request->post('id_responsable');
                $insert_tarea->observacion = Yii::$app->request->post('observacion');

                if(!$insert_tarea->save()){
                    Yii::error("No se pudo crear la tarea: " . print_r($insert_tarea->getErrors(), true), "error", "application.controller.EmpleadoController");
                    $transaction->rollback();
                    return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea</label>'));exit;
                }

				// Actualizar campo duración parte
				$tareas = Tarea::updateAll(['duracion_parte' => (new Consultas)->duracion_parte($insert_tarea->id_activo, $insert_tarea->id_tarea_politica, $insert_tarea->id_tarea, $insert_tarea->id_zona_maquina)], 'id_tarea = '.$insert_tarea->id_tarea);

                //Insertar tiempo ejecucion tarea
                if(Yii::$app->request->post('tiempo')){
                    //Inactivar los tiempo asignados anteriormente a la tarea
                    if(isset($id_tarea)){
                        $tareas = Tiempo::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);
                    }

                    $tiempo = explode(":", Yii::$app->request->post('tiempo'));
                    $insert_tiempo = new Tiempo;
                    $insert_tiempo->dias = '0';
                    $insert_tiempo->horas = (int)$tiempo[0];
                    $insert_tiempo->minutos = (int)$tiempo[1];
                    $insert_tiempo->usuario_id = Yii::$app->user->id;
                    // $insert_tiempo->fecha_creacion = date('Y-m-d H:i:s');
                    $insert_tiempo->fecha_creacion = Yii::$app->request->post('fecha_creacion');
                    $insert_tiempo->activate = 1;
                    if(isset($id_tarea)){
                        $insert_tiempo->id_tarea_politica = $id_tarea_politica;
                        $insert_tiempo->id_tarea = $id_tarea;
                    }else{
                        $insert_tiempo->id_tarea_politica = Yii::$app->request->post('id_tarea');
                        $insert_tiempo->id_tarea = $insert_tarea->id_tarea;
                    }

                    if(!$insert_tiempo->save()){
                        Yii::error("No se pudo crear el tiempo de la tarea: " . print_r($insert_tiempo->getErrors(), true), "error", "application.controller.EmpleadoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el tiempo de la tarea'));exit;
                    }
                }

				//Se crea estado de la tarea
				if(!Yii::$app->request->post('id_edicion')){
					$observacion = 'Se genera por creacion tarea';
					$fecha_creacion = Yii::$app->request->post('fecha_creacion');
				}else{
					$observacion = 'Se genera por edición tarea';
					TareaEstado::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);
				}

                //Se crea estado de la tarea
                $TareaEstado = new TareaEstado();
                $TareaEstado->id_estado = Yii::$app->params['estado_abierto'];
                $TareaEstado->observacion = $observacion;
                $TareaEstado->fecha_inicio = date("Y-m-d H:i:s");
                $TareaEstado->fecha_fin = date("Y-m-d H:i:s");
                $TareaEstado->fecha_creacion = date("Y-m-d H:i:s");
                $TareaEstado->activate = '1';
                $TareaEstado->usuario_id = Yii::$app->user->id;
                $TareaEstado->id_tarea = $insert_tarea->id_tarea;
                if(!$TareaEstado->save()){
                    Yii::error("No se pudo crear estado para tarea en creacion: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
                    $transaction->rollback();
                    return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear estado para tarea</label>'));exit;
                }

				// Si se envio una orden de trabajo agregar empleado y el tiempo a la tarea creada
				$array_empleados = [];
				if(Yii::$app->request->post('id_orden_trabajo') && !empty(Yii::$app->request->post('id_orden_trabajo'))){
					for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
						if(Yii::$app->request->post('id_empleado-'.$e)){
							$asignacion = new TareaEmpleado;
							$asignacion->id_tarea =  $insert_tarea->id_tarea;
							$asignacion->id_empleado = Yii::$app->request->post('id_empleado-'.$e);
							$array = explode(":", Yii::$app->request->post('tiempo'));
							$asignacion->tiempo_planeacion = '0';
							$asignacion->tiempo_programacion = '0';
							$asignacion->tiempo_ejecucion = $array[0]+($array[1]/60);
							$asignacion->tiempo_cierre = '0';
							$asignacion->activate = 1;
							$asignacion->aprobado = 1;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							$asignacion->proceso = Yii::$app->request->post('proceso');
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el empleado ".$e." en OrdenTrabajo: " . print_r($asignacion->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el empleado en Orden de Trabajo'));exit;
							}

							$empleado = Empleado::findOne(Yii::$app->request->post('id_empleado-'.$e));
							foreach($empleado->empleadoCargos AS $data_cargo){
								$id_cargo = $data_cargo->cargo['codigo'];
							}
							
							$array_empleados[] = [
								'cod_empleado' => $empleado->attributes['codigo'],
								'cargo' => $id_cargo,
							];
						}
					}

					//Se registra historial de inclusion tarea en una solicitud
					HistorialTareaSolicitudTrabajo::updateAll(['activate' => 0], 'id_tarea = '.$insert_tarea->id_tarea);

					$HistorialTareaSolicitudTrabajo = new HistorialTareaSolicitudTrabajo();
					$HistorialTareaSolicitudTrabajo->id_solicitud_trabajo = Yii::$app->request->post('id_orden_trabajo');
					$HistorialTareaSolicitudTrabajo->id_tarea = $insert_tarea->id_tarea;
					$HistorialTareaSolicitudTrabajo->accion = 'INCLUYE';
					$HistorialTareaSolicitudTrabajo->usuario_id = Yii::$app->user->id;
					$HistorialTareaSolicitudTrabajo->fecha_creacion = date('Y-m-d H:i:s');
					$HistorialTareaSolicitudTrabajo->activate = 1;
					if(!$HistorialTareaSolicitudTrabajo->save()){
						Yii::error("No se pudo crear historial HistorialTareaSolicitudTrabajo: " . print_r($HistorialTareaSolicitudTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear historial para incluir tarea en Solicitud de Trabajo'));exit;
					}
				}

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg, 'accion' => $accion, 'id_tarea' => $insert_tarea->id_tarea));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

    public function actionDetalletarearrhh(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            $Tarea = ObservacionTarea::find()
                ->andWhere(['=', 'id_tarea', Yii::$app->request->get('model')['id_tarea']])
                ->andWhere(['=', 'activate', 1])
                ->orderBy(['fecha_creacion' => SORT_ASC])
            ->All();
            $array_historial = [];
            foreach ($Tarea as $key => $data) {
                $data_empleado = UsuarioEmpleado::findOne(['id' => $data['usuario_id']])->empleado;
                $array_historial[] = [
                    'observacion' => $data['observacion'],
                    'fecha_creacion' => $data['fecha_creacion'],
                    'usuario' => trim($data_empleado['nombre']).' '.trim($data_empleado['apellido']),
                ];
            }

            return $this->renderAjax('DetalleTarea', [   
                'datos' => Yii::$app->request->get('model'),
                'array_historial' => $array_historial,
                'tipo_alistamiento' => $data->tipo,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

	/**
	** Formulario duplicar tarea existente
	** Se usa en solicitud de tareas
	**/
    public function actionFormularioduplicartarearrhh(){
        try {
            $this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate AND uso=:uso", [":activate" => 1, ":id_area" => Yii::$app->params['id_area_gestion_rrhh'], "uso" => Yii::$app->params['uso_modo_deteccion']['CREACIÓN TAREA']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado.id_empleado = empleado_cargo.id_empleado')
				->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['cargo.responsable_ejecucion' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('empleado.nombre, empleado.apellido')
            ->all();
            $array_responsables = [];    
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());die;
			// Si es una tarea a partir de una parte
			$tarea = Tarea::findOne(Yii::$app->request->post('id_tarea'));
			$tarea_parte = null;
			if($tarea->tareaPolitica->tareaTeorica['id_parte']){
				$tarea_parte = $tarea->tareaPolitica->tareaTeorica['id_parte'];
				$id_tarea_teorica = $tarea->tareaPolitica['id_tarea_teorica'];
			}

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			// echo "<pre>";print_r(Yii::$app->request->get());die;

			if(Yii::$app->request->post('id_activo')){
				$id_activo = Yii::$app->request->post('id_activo');
				Yii::$app->session["humano-duplicartarea-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->post('id_activo');
			}
			if(Yii::$app->request->get('params')['activo']){
				$id_activo = Yii::$app->request->get('params')['activo'];
				Yii::$app->session["humano-duplicartarea-".Yii::$app->user->identity->id_usuario] = Yii::$app->request->get('params')['activo'];
			}
			if(!$id_activo){
				$id_activo = Yii::$app->session["humano-duplicartarea-".Yii::$app->user->identity->id_usuario];
			}

			$Activo = ActivoEmpleado::findOne($id_activo);
			// echo "<pre>";print_r($Activo);die;
			$array_filtros['ActivoEmpleadoSearch'] = Yii::$app->request->queryParams['ActivoEmpleadoSearch'];
            // echo "<pre>array_filtros ";print_r($array_filtros);die;

            $searchModelActivo = new ActivoEmpleadoSearch();
            // $searchModelActivo->activate = 1;
			$array_filtros['activo.activate'] = 1;
            $dataProviderActivo = $searchModelActivo->search($array_filtros);
			$dataProviderActivo->sort->defaultOrder = ['codigo' => SORT_ASC];
            return $this->render('CreacionTarea', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'vehiculos_empresa' => $Activo,
                'array_mododeteccion' => $array_mododeteccion,
                'array_subproceso' => $array_subproceso,
				'array_prioridad' => $array_prioridad,
                'array_responsables' => $array_responsables,
                'datos' => Yii::$app->request->post(),
				'id_tarea_teorica' => $id_tarea_teorica,
				'tarea_parte' => $tarea_parte,
                'permisos' => $permisos,
				'accion' => 'duplicar', 
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se duplica una tarea para varios activos.
	* Se usa en gestion de mantenimiento.
	**/
    public function actionDuplicartarearrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); die;

				// $lista_activos = explode(',', Yii::$app->request->post('activos_seleccionados'));
				// echo "<pre>";print_r($lista_activos);die;
				foreach(explode(',', Yii::$app->request->post('activos_seleccionados')) AS $activo){
					// Obtener valor variable proyectado
					$tarea = Tarea::findOne(['id_tarea' => Yii::$app->request->post('id_tarea')]);
					// Yii::error("Tarea: " . print_r($tarea, true), "error", "application.controller.EmpleadoController");
					// echo "<pre>";print_r($tarea);die;

					// Validar que no hay tareas existentes abiertas
					$tarea_existente = Tarea::find()
						->innerJoin('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
						->where(['id_tarea_politica' => $tarea['id_tarea_politica'], 'id_activo' =>  $activo])
					->all();
					if($tarea_existente){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se puede duplicar la tarea en el empleado <em><u>'.$tarea_existente[0]->activo->nombre.'</u></em> porque existe una tarea igual que no ha sido cerrada</label>'));						exit;
					}else{
						$id_variable_control = $tarea->attributes['id_variable_control'];
						$data_variables = (new Consultas)->variablesVehiculosEmpresa(null, null, $activo);
						// echo "<pre>";print_r($data_variables);

						$insert_tarea = new Tarea;
						$insert_tarea->fecha_inicio = Yii::$app->request->post('fecha_creacion');
						$insert_tarea->usuario_id = Yii::$app->user->id;
						$insert_tarea->urgente = 0;
						$insert_tarea->id_variable_control = $id_variable_control;
						$insert_tarea->valor_var_actual = $data_variables[$activo][$id_variable_control]['ValorMax'];
						$insert_tarea->fecha_creacion = date('Y-m-d H:i:s');
						$insert_tarea->activate = 1;
						$insert_tarea->id_tarea_politica = $tarea->attributes['id_tarea_politica'];
						$insert_tarea->id_politica = $tarea->attributes['id_politica'];
						$accion = 'crear';
						$msg = '<label>Se creo la tarea correctamente</label>';

						$dias_plazo = Prioridad::findOne(['id_prioridad' =>Yii::$app->request->post('id_prioridad')]);
						if($dias_plazo->attributes['plazo'] && !Yii::$app->request->post('fecha_requerida')){
							$insert_tarea->fecha_fin = date("Y-m-d H:i:s",strtotime(Yii::$app->request->post('fecha_creacion')."+ ".$dias_plazo->attributes['plazo']." days")); 
						}else{
							// $insert_tarea->fecha_fin = Yii::$app->request->post('fecha_creacion');
							$insert_tarea->fecha_fin =  Yii::$app->request->post('fecha_requerida')?Yii::$app->request->post('fecha_requerida'): Yii::$app->request->post('fecha_creacion');
						}

						$insert_tarea->id_activo = $activo;
						$insert_tarea->modo_deteccion = Yii::$app->request->post('modo_deteccion');
						$insert_tarea->id_sintoma = 1;
						$insert_tarea->id_subproceso = Yii::$app->request->post('id_subproceso');
						$insert_tarea->id_prioridad = Yii::$app->request->post('id_prioridad');
						$insert_tarea->id_causa_basica = 1;
						$insert_tarea->id_zona_maquina = 1;
						$insert_tarea->id_responsable = Yii::$app->request->post('id_responsable');
						$insert_tarea->observacion = Yii::$app->request->post('observacion');
						if(!$insert_tarea->save()){
							Yii::error("No se pudo crear la tarea: " . print_r($insert_tarea->getErrors(), true), "error", "application.controller.EmpleadoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => 'No se pudo crear la tarea'));exit;
						}

						//Insertar tiempo ejecucion tarea
						if(Yii::$app->request->post('tiempo')){
							//Inactivar los tiempo asignados anteriormente a la tarea
							if(isset($id_tarea)){
								$tareas = Tiempo::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);
							}

							$tiempo = explode(":", Yii::$app->request->post('tiempo'));
							$insert_tiempo = new Tiempo;
							$insert_tiempo->dias = '0';
							$insert_tiempo->horas = (int)$tiempo[0];
							$insert_tiempo->minutos = (int)$tiempo[1];
							$insert_tiempo->usuario_id = Yii::$app->user->id;
							$insert_tiempo->fecha_creacion = date('Y-m-d H:i:s');
							$insert_tiempo->activate = 1;
							$insert_tiempo->id_tarea_politica = $tarea->attributes['id_tarea_politica'];
							$insert_tiempo->id_tarea = $insert_tarea->id_tarea;
							if(!$insert_tiempo->save()){
								Yii::error("No se pudo crear el tiempo de la tarea: " . print_r($insert_tiempo->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el tiempo de la tarea'));exit;
							}
						}

						//Se crea estado de la tarea
						$observacion = 'Se genera por creacion tarea. Tarea duplicada';
						$fecha_creacion = Yii::$app->request->post('fecha_creacion');

						//Se crea estado de la tarea
						$TareaEstado = new TareaEstado();
						$TareaEstado->id_estado = Yii::$app->params['estado_abierto'];
						$TareaEstado->observacion = $observacion;
						$TareaEstado->fecha_inicio = date("Y-m-d H:i:s");
						$TareaEstado->fecha_fin = date("Y-m-d H:i:s");
						$TareaEstado->fecha_creacion = date("Y-m-d H:i:s");
						$TareaEstado->activate = 1;
						$TareaEstado->usuario_id = Yii::$app->user->id;
						$TareaEstado->id_tarea = $insert_tarea->id_tarea;
						if(!$TareaEstado->save()){
							Yii::error("No se pudo crear estado para tarea en creacion: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear estado para tarea</label>'));exit;
						}
					}
				}

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

    /**
    * Metodo para descartar una tarea de la lista de tareas(nube tarea).
    **/
    public function actionAnulartarearrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();

				$resp = $this->cambioEstadoTarearrhh(Yii::$app->request->post('id_tarea'), date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), Yii::$app->params['estado_anulada'], trim(Yii::$app->request->post('causa')));
				if($resp){
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => $resp));exit;
				}

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => '<label>Tarea descartada correctamente</label>'));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

	/**
	* Se crea nuevo estado para una tarea.
	**/
    public function cambioEstadoTarearrhh($id_tarea, $fini, $ffin, $id_estado, $descripcion){
        try {
			date_default_timezone_set('America/Bogota');
			// Se inactiva estado actual
			// $TareaEstado = TareaEstado::find()
				// ->where("id_tarea=:id_tarea AND activate=:activate AND id_estado<>:id_estado", [":activate" => 1, ":id_tarea" => $id_tarea, ':id_estado' => $id_estado])
			// ->One();

			// Se valida fecha de creacion porque si se cambia la orden de estado. El flujo intenta crear un nuevo registro
			$TareaEstado = TareaEstado::find()
				->where("id_tarea=:id_tarea AND activate=:activate AND fecha_creacion<>:fecha_creacion", [":id_tarea" => $id_tarea, ":activate" => 1, "fecha_creacion" => date('Y-m-d H:i:s')])
			->One();

			if($TareaEstado){
				$TareaEstado->activate = 0;
				if(!$TareaEstado->save()){
					Yii::error("No se pudo inactivar estado tarea: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
					return 'No se pudo inactivar estado tarea';
				}

				//Se crea nuevo estado a la tarea 
				$TareaEstado = new TareaEstado();
				$TareaEstado->id_estado = $id_estado;
				$TareaEstado->fecha_inicio = $fini;
				$TareaEstado->fecha_fin = $ffin;
				$TareaEstado->observacion = $descripcion;
				$TareaEstado->fecha_creacion = date('Y-m-d H:i:s');
				$TareaEstado->activate = 1;
				$TareaEstado->usuario_id = Yii::$app->user->id;
				$TareaEstado->id_tarea = $id_tarea;
				if(!$TareaEstado->save()){
					Yii::error("No se pudo crear estado para tarea: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
					return 'No se pudo crear estado para tarea';
				}
			}
        } catch (Exception $e) {
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

    //-------------------------------------------------------------------------CONTROLADORES SOLICITUD TRABAJO
    public function actionFormatorrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            return $this->render('Busqueda_solicitudes_trabajo', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario busqueda avanzada tareas creadas
	* Se usa en solicitud ot
	**/
	public function actionBusquedatareacrearsolrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Estado = Estado::find()
				->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Planeacion']).")", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

            $Politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_politica = [];
            foreach ($Politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = $value['attributes']['nombre'];
            }

            $TipoPolitica = TipoPolitica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_tipo_politica = [];
            foreach ($TipoPolitica as $key => $value) {
                $array_tipo_politica[$value['attributes']['id_tipo_politica']] = $value['attributes']['nombre'];
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Oficio = Oficio::find()
                ->innerJoin('empleado_oficio', 'empleado_oficio.id_oficio = oficio.id_oficio')
                ->innerJoin('empleado', 'empleado.id_empleado = empleado_oficio.id_empleado')
                ->where("oficio.activate=:activate AND empleado.activate=:activate AND empleado.id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['oficio.nombre' => SORT_ASC])
               ->All();
            $array_oficio = [];    
            foreach ($Oficio as $key => $value) {
                $array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            return $this->render('Busqueda_tareas_crear_sol', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'metodo' => Yii::$app->requestedAction->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_prioridad' => $array_prioridad,
                'array_subproceso' => $array_subproceso,
                'array_politica' => $array_politica,
                'array_tipo_politica' => $array_tipo_politica,
                'array_estado' => $array_estado,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario donde esta el listado y creacion de solicitudes
	* Se usa en solicitud ot
	**/
    public function actionFormulariocreacionsoltarrrhh(){
        try {
            // $this->eliminarSessionesUsuario();
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadoscargo();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            }

            if(Yii::$app->request->post())
                $_SESSION['param_busqueda_tareas_creacion_sol'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			// Yii::$app->session["humano-editarordenplaneacion-id_tarea-".Yii::$app->user->identity->id_usuario] = '-1';

			$parametros_busqueda = isset($_SESSION['param_busqueda_tareas_creacion_sol'.Yii::$app->user->identity->id_usuario])?$_SESSION['param_busqueda_tareas_creacion_sol'.Yii::$app->user->identity->id_usuario]:null;

			$cond = "tar_teo.id_clasificacion = '".Yii::$app->params['id_area_gestion_rrhh']."' AND ";
			if(!empty($parametros_busqueda) && !isset($parametros_busqueda['url'])){
				unset($parametros_busqueda['metodo']);
				foreach ($parametros_busqueda as $key => $value) {
					if($key == 'id_activo')
						$key = 'tar.'.$key;
					if($key == 'id_causa_basica')
						$key = 'tar.'.$key;
					if($key == 'id_sintoma')
						$key = 'tar.'.$key;
					if($key == 'id_zona_maquina')
						$key = 'tar.'.$key;
					if($key == 'id_prioridad')
						$key = 'tar.'.$key;
					if($key == 'id_tarea_politica')
						$key = 'tar.'.$key;
					if($key == 'observacion')
						$key = 'tar.'.$key;
					if($key == 'id_tipo_activo')
						$key = 'act.'.$key;
					if($key == 'id_estado')
						$key = 'tar_est.'.$key;
					if($key == 'id_subproceso')
						$key = 'tar.'.$key;
					if($key == 'id_tipo_politica')
						$key = 'tip_pol.'.$key;
					if($key == 'id_politica')
						$key = 'tar.'.$key;

					if($value && $key != 'origen'){
						if($key == 'fecha_inicio' && $parametros_busqueda['fecha_final']){
							$cond.= "(CAST(tar.fecha_inicio AS date) between '".$parametros_busqueda['fecha_inicio']."' AND '".$parametros_busqueda['fecha_final']."') AND ";
						}
						if($key == 'fecha_inicio' && !$parametros_busqueda['fecha_final']){
							$cond.= "CAST(tar.fecha_inicio AS date) = '".$value."' AND ";
						}

						if($key == 'fecha_final' && !$parametros_busqueda['fecha_inicio']){
							$cond.= "CAST(tar.fecha_inicio AS date) = '".$value."' AND ";
						}

						if($key == 'tar.observacion')
							$cond.= $key ." LIKE '%".trim($value)."%' AND ";

						if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'tar.observacion')
							$cond.= $key ." IN (".$value.") AND ";
					}

					if($key == 'origen'){
						if($parametros_busqueda['origen'] == 2)
							$cond.= "tar.id_alistamiento IS NOT NULL AND tar.id_alistamiento <> 0";
						if($parametros_busqueda['origen'] == 1)
							$cond.= "tar.id_alistamiento IS NULL";
					}
				}
			}

			if($cond !='')
				$cond = "AND ".trim($cond, 'AND ');

            return $this->render('Lista_tareas', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
				'array_empleados' => $array_empleados,
                'controller' => Yii::$app->controller->id,
				'metodo' => Yii::$app->request->post('metodo'),
                // 'tareas' => (new Consultas)->tareas_pendientes($id_tarea=null, $cond), //tareas que no estan incluidas en alguna solicitud
				'filtro' => $cond,
                'permisos' => $permisos,
                'parametros' => Yii::$app->request->post(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se crea solicitud de trabajo.
	**/
    public function actionCreacionsolicitudtrabajorrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();

				//Se genera solicitud de trabajo
				$SolicitudTrabajo = new SolicitudTrabajo();
				$SolicitudTrabajo->fecha_entrega = date('Y-m-d');
				$SolicitudTrabajo->equipo_funciona = 1;
				$SolicitudTrabajo->observacion = trim(Yii::$app->request->post('observacion'));
				$SolicitudTrabajo->usuario_id = Yii::$app->user->id;
				$SolicitudTrabajo->fecha_creacion = date('Y-m-d H:i:s');
				$SolicitudTrabajo->id_area = Yii::$app->params['id_area_gestion_rrhh'];
				$SolicitudTrabajo->activate = '1';
				if(!$SolicitudTrabajo->save()){
					Yii::error("No se pudo crear la SolicitudTrabajo: " . print_r($SolicitudTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => 'No se pudo crear la Solicitud de Trabajo'));exit;
				}

				//Se registra estado inicial de la solicitud
				$SolicitudTrabajoEstado = new SolicitudTrabajoEstado();
				$SolicitudTrabajoEstado->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
				$SolicitudTrabajoEstado->id_estado = 1;
				$SolicitudTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
				$SolicitudTrabajoEstado->activate = '1';
				$SolicitudTrabajoEstado->usuario_id = Yii::$app->user->id;
				if(!$SolicitudTrabajoEstado->save()){
					Yii::error("No se pudo crear estado para SolicitudTrabajo: " . print_r($SolicitudTrabajoEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => 'No se pudo crear estado para la Solicitud de Trabajo'));exit;
				}

				$ids_tarea = explode(";",trim(Yii::$app->request->post('tareas'), ';'));
				$cod_tareas = [];
				$cod_activo = [];
				$array_partes = [];
				$array_cargos = [];
				$array_herramientas = [];
				foreach ($ids_tarea as $key => $id_tarea) {
					//Agregar a la tarea la solicitud y orden de trabajo en la cual se incluye la tarea
					$tarea = Tarea::findOne($id_tarea);
					$tarea->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
					if(!$tarea->save()){
						Yii::error("No se pudo actualizar la tarea con SolicitudTrabajo: " . print_r($tarea->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo actualizar la tarea con la Solicitud de Trabajo'));exit;
					}

					//Se registra historial de inclusion tarea en una solicitud
					HistorialTareaSolicitudTrabajo::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);

					$HistorialTareaSolicitudTrabajo = new HistorialTareaSolicitudTrabajo();
					$HistorialTareaSolicitudTrabajo->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
					$HistorialTareaSolicitudTrabajo->id_tarea = $id_tarea;
					$HistorialTareaSolicitudTrabajo->accion = 'INCLUYE';
					$HistorialTareaSolicitudTrabajo->usuario_id = Yii::$app->user->id;
					$HistorialTareaSolicitudTrabajo->fecha_creacion = date('Y-m-d H:i:s');
					$HistorialTareaSolicitudTrabajo->activate = 1;
					if(!$HistorialTareaSolicitudTrabajo->save()){
						Yii::error("No se pudo crear historial HistorialTareaSolicitudTrabajo: " . print_r($HistorialTareaSolicitudTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear historial para incluir tarea en Solicitud de Trabajo'));exit;
					}

					// Consultar cod tarea de administremos para verificar existencia en INFOMANTE 
					$codigo_tarea = TareaTeorica::find()
						->innerJoin('tarea_politica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
						->where("id_tarea_politica=:id_tarea_politica", [":id_tarea_politica" => $tarea['attributes']['id_tarea_politica']])
					->All();

					foreach($codigo_tarea AS $dataTarea){
						$idtarea = $dataTarea->attributes['id_tarea_teorica'];
						$tiempo_ejecucion = $dataTarea->attributes['tiempo_ejecucion'];
					}

					// Se agrega empleados
					$array_empleados = [];
					if(Yii::$app->request->post('array_empleado')){
						foreach(array_filter(Yii::$app->request->post('array_empleado')) AS $idempleado){
							$asignacion = new TareaEmpleado;
							$asignacion->id_tarea =  $id_tarea;
							$asignacion->id_empleado = $idempleado;
							$array = explode(":", $tiempo_ejecucion );
							$asignacion->tiempo_planeacion = $array[0]+($array[1]/60);
							$asignacion->tiempo_programacion = '0';
							$asignacion->tiempo_ejecucion = '0';
							$asignacion->tiempo_cierre = '0';
							$asignacion->activate = 1;
							$asignacion->aprobado = 0;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							$asignacion->proceso = 'planeacion';
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el empleado ".$idempleado." en SolicitudTrabajo: " . print_r($asignacion->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el empleado en Solicitud de Trabajo'));exit;
							}

							$empleado = Empleado::findOne($idempleado);
							foreach($empleado->empleadoCargos AS $data_cargo){
								$id_cargo = $data_cargo->cargo['codigo'];
							}
							
							$array_empleados[] = [
								'cod_empleado' => $empleado->attributes['codigo'],
								'cargo' => $id_cargo,
							];
						}
					}

					$activo = Activo::findOne($tarea->id_activo);
					$prioridad = Prioridad::findOne($tarea->id_prioridad);

					$tiempo = Tiempo::find()
						->select('dias, horas, minutos')
						->where("id_tarea=:id_tarea", [":id_tarea" => $id_tarea])
					->One();

					// Consultar partes asociadas a la tarea en la caracterización
					foreach($tarea->tareaPolitica->tareaTeorica->parteTareaTeoricas As $ind => $dataparte){
						if($dataparte->activate == 1){
							$extension = ParteMarca::findOne($dataparte->id_parte_marca);
							$array_partes[$dataparte->id_tarea_teorica][$dataparte->id_parte_marca] = [
								'rep_refe' => $dataparte->parte->referencia_inteligente,
								'id_parte_marca' => $dataparte->id_parte_marca,
								'rep_npar' => $extension->referencia_alterna,
								'id_parte' => $dataparte->id_parte,
								'cantidad' => $dataparte->cantidad,
								'ubicacion' => $dataparte->parte->ubicacion,
							];

							$asignacion = new TareaParteMarca;
							$asignacion->id_tarea = $id_tarea;
							$asignacion->id_parte = $dataparte->id_parte;
							$asignacion->id_parte_marca = $dataparte->id_parte_marca;
							$asignacion->cantidad_planeacion = (int)$dataparte->cantidad;
							$asignacion->cantidad_programacion = 0;
							$asignacion->cantidad_ejecucion = 0;
							$asignacion->cantidad_cierre = 0;
							$asignacion->aprobado = 0;
							$asignacion->proceso = 'solicitud';
							$asignacion->activate = 1;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el parte en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la parte en tarea.</label>'));exit;
							}
						}
					}

					// Consultar cargos asociados a la tarea en la caracterización
					$lista_cargo = '';
					foreach($tarea->tareaPolitica->tareaTeorica->tareaTeoricaCargos As $ind => $datacargo){
						if($datacargo->activate == 1){
							$array_cargos[$datacargo->id_tarea_teorica][] = $datacargo->cargo->codigo;
							$lista_cargo.= $datacargo->cargo->codigo.'<||>';
						}
					}
					$lista_cargo = trim($lista_cargo, '<||>');

					// Consultar herramientas asociadas a la tarea en la caracterización
					foreach($tarea->tareaPolitica->tareaTeorica->herramientaTareaTeoricas As $ind => $datacargo){
						if($datacargo->activate == 1){
							$array_herramientas[$datacargo->id_tarea_teorica][] = $datacargo->id_herramienta;
						}
					}

					$cod_tareas[] = [
						'id_tareasol_administremos' => $id_tarea,
						'activo' => strtoupper($activo->codigo),
						'nom_tarea' => $codigo_tarea[0]['attributes']['complemento'],
						// 'tarea' => ($codigo_tarea[0]['attributes']['codigo'])?strtoupper($codigo_tarea[0]['attributes']['codigo']):'-1',
						'tarea' => ($idtarea)?strtoupper($idtarea):'-1',
						'prioridad' => ($prioridad->codigo)?strtoupper($prioridad->codigo):'-1',
						'sintoma' => '',
						'causa_basica' => '-1',
						'zona_maquina' => '-1',
						'pol_manto' => 'MCNO',
						'empleados' => $array_empleados,
						'solicitante' => Yii::$app->user->identity->id_usuario,
						'operacion' => 'PT',
						'estado' => 'SOL',
						'tiempo' => round(($tiempo['attributes']['dias']*24)+$tiempo['attributes']['horas']+($tiempo['attributes']['minutos']/60),2),
						'cargo' => $lista_cargo,
						'observacion' => $tarea->observacion,
					];

					array_push($cod_activo, $activo->codigo);
				}

				$sol_infomante = '';
				// die("------------------------");
				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Proceso de creación exitoso.<br/>Se crea la solicitud <b>#'.$SolicitudTrabajo->id_solicitud_trabajo.'</b></label>'.$sol_infomante, 'id_solicitud_trabajo' =>$SolicitudTrabajo->id_solicitud_trabajo));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");  
        }
    }
 
	/**
	* Se crea solicitud de trabajo por cada tarea seleccionada.
	**/
    public function actionCreacionmultiplesolicitudtrabajorrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
				$array_creaciones = [];
				$ids_tarea = explode(";",trim(Yii::$app->request->post('tareas'), ';'));
				foreach ($ids_tarea as $key => $id_tarea) {
					$cod_tareas = [];
					$cod_activo = [];
					$array_partes = [];
					$array_cargos = [];
					$array_herramientas = [];

					//Se genera solicitud de trabajo
					$SolicitudTrabajo = new SolicitudTrabajo();
					$SolicitudTrabajo->fecha_entrega = date('Y-m-d');
					$SolicitudTrabajo->equipo_funciona = 1;
					$SolicitudTrabajo->observacion = trim(Yii::$app->request->post('observacion'));
					$SolicitudTrabajo->usuario_id = Yii::$app->user->id;
					$SolicitudTrabajo->fecha_creacion = date('Y-m-d H:i:s');
					$SolicitudTrabajo->activate = '1';
					$SolicitudTrabajo->id_area = Yii::$app->params['id_area_gestion_rrhh'];;
					if(!$SolicitudTrabajo->save()){
						Yii::error("No se pudo crear la SolicitudTrabajo: " . print_r($SolicitudTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear la Solicitud de Trabajo'));exit;
					}

					//Se registra estado inicial de la solicitud
					$SolicitudTrabajoEstado = new SolicitudTrabajoEstado();
					$SolicitudTrabajoEstado->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
					$SolicitudTrabajoEstado->id_estado = 1;
					$SolicitudTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
					$SolicitudTrabajoEstado->activate = '1';
					$SolicitudTrabajoEstado->usuario_id = Yii::$app->user->id;
					if(!$SolicitudTrabajoEstado->save()){
						Yii::error("No se pudo crear estado para SolicitudTrabajo: " . print_r($SolicitudTrabajoEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear estado para la Solicitud de Trabajo'));exit;
					}

					//Agregar a la tarea la solicitud y orden de trabajo en la cual se incluye la tarea
					$tarea = Tarea::findOne($id_tarea);
					$tarea->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
					if(!$tarea->save()){
						Yii::error("No se pudo actualizar la tarea con SolicitudTrabajo: " . print_r($tarea->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo actualizar la tarea con la Solicitud de Trabajo'));exit;
					}

					//Se registra historial de inclusion tarea en una solicitud
					HistorialTareaSolicitudTrabajo::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);

					$HistorialTareaSolicitudTrabajo = new HistorialTareaSolicitudTrabajo();
					$HistorialTareaSolicitudTrabajo->id_solicitud_trabajo = $SolicitudTrabajo->id_solicitud_trabajo;
					$HistorialTareaSolicitudTrabajo->id_tarea = $id_tarea;
					$HistorialTareaSolicitudTrabajo->accion = 'INCLUYE';
					$HistorialTareaSolicitudTrabajo->usuario_id = Yii::$app->user->id;
					$HistorialTareaSolicitudTrabajo->fecha_creacion = date('Y-m-d H:i:s');
					$HistorialTareaSolicitudTrabajo->activate = 1;
					if(!$HistorialTareaSolicitudTrabajo->save()){
						Yii::error("No se pudo crear historial HistorialTareaSolicitudTrabajo: " . print_r($HistorialTareaSolicitudTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear historial para incluir tarea en Solicitud de Trabajo'));exit;
					}

					// Consultar cod tarea de administremos para verificar existencia en INFOMANTE 
					$codigo_tarea = TareaTeorica::find()
						->innerJoin('tarea_politica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
						->where("id_tarea_politica=:id_tarea_politica", [":id_tarea_politica" => $tarea['attributes']['id_tarea_politica']])
					->All();

					foreach($codigo_tarea AS $dataTarea){
						$idtarea = $dataTarea->attributes['id_tarea_teorica'];
						$tiempo_ejecucion = $dataTarea->attributes['tiempo_ejecucion'];
					}

					// Se agrega empleados
					$array_empleados = [];
					if(Yii::$app->request->post('array_empleado')){
						foreach(array_filter(Yii::$app->request->post('array_empleado')) AS $idempleado){
							$asignacion = new TareaEmpleado;
							$asignacion->id_tarea =  $id_tarea;
							$asignacion->id_empleado = $idempleado;
							$array = explode(":", $tiempo_ejecucion );
							$asignacion->tiempo_planeacion = $array[0]+($array[1]/60);
							$asignacion->tiempo_programacion = '0';
							$asignacion->tiempo_ejecucion = '0';
							$asignacion->tiempo_cierre = '0';
							$asignacion->activate = 1;
							$asignacion->aprobado = 0;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							$asignacion->proceso = 'planeacion';
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el empleado ".$idempleado." en SolicitudTrabajo: " . print_r($asignacion->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el empleado en Solicitud de Trabajo'));exit;
							}

							$empleado = Empleado::findOne($idempleado);
							foreach($empleado->empleadoCargos AS $data_cargo){
								$id_cargo = $data_cargo->cargo['codigo'];
							}

							$array_empleados[] = [
								'cod_empleado' => $empleado->attributes['codigo'],
								'cargo' => $id_cargo,
							];
						}
					}

					$activo = Activo::findOne($tarea->id_activo);
					$prioridad = Prioridad::findOne($tarea->id_prioridad);

					$tiempo = Tiempo::find()
						->select('dias, horas, minutos')
						->where("id_tarea=:id_tarea", [":id_tarea" => $id_tarea])
					->One();

					// Consultar partes asociadas a la tarea en la caracterización
					foreach($tarea->tareaPolitica->tareaTeorica->parteTareaTeoricas As $ind => $dataparte){
						if($dataparte->activate == 1){
							$extension = ParteMarca::findOne($dataparte->id_parte_marca);
							$array_partes[$dataparte->id_tarea_teorica][] = [
								'rep_refe' => $dataparte->parte->referencia_inteligente,
								'id_parte_marca' => $dataparte->id_parte_marca,
								'rep_npar' => $extension->referencia_alterna,
								'id_parte' => $dataparte->id_parte,
								'cantidad' => $dataparte->cantidad,
								'ubicacion' => $dataparte->parte->ubicacion,
							];
						}
					}

					// Consultar cargos asociados a la tarea en la caracterización
					$lista_cargo = '';
					foreach($tarea->tareaPolitica->tareaTeorica->tareaTeoricaCargos As $ind => $datacargo){
						if($datacargo->activate == 1){
							$array_cargos[$datacargo->id_tarea_teorica][] = $datacargo->cargo->codigo;
							$lista_cargo.= $datacargo->cargo->codigo.'<||>';
						}
					}
					$lista_cargo = trim($lista_cargo, '<||>');

					// Consultar herramientas asociadas a la tarea en la caracterización
					foreach($tarea->tareaPolitica->tareaTeorica->herramientaTareaTeoricas As $ind => $datacargo){
						if($datacargo->activate == 1){
							$array_herramientas[$datacargo->id_tarea_teorica][] = $datacargo->id_herramienta;
						}
					}

					$cod_tareas[] = [
						'id_tareasol_administremos' => $id_tarea,
						'activo' => strtoupper($activo->codigo),
						'nom_tarea' => $codigo_tarea[0]['attributes']['complemento'],
						// 'tarea' => ($codigo_tarea[0]['attributes']['codigo'])?strtoupper($codigo_tarea[0]['attributes']['codigo']):'-1',
						'tarea' => ($idtarea)?strtoupper($idtarea):'-1',
						'prioridad' => ($prioridad->codigo)?strtoupper($prioridad->codigo):'-1',
						'sintoma' => '',
						'causa_basica' => '-1',
						'zona_maquina' => '-1',
						'pol_manto' => 'MCNO',
						'solicitante' => Yii::$app->user->identity->id_usuario,
						'empleados' => $array_empleados,
						'operacion' => 'PT',
						'estado' => 'SOL',
						'tiempo' => round(($tiempo['attributes']['dias']*24)+$tiempo['attributes']['horas']+($tiempo['attributes']['minutos']/60),2),
						'cargo' => $lista_cargo,
						'observacion' => $tarea->observacion,
					];

					array_push($cod_activo, $activo->codigo);

					$sol_infomante = '';
					$array_creaciones[] = 'Se crea la solicitud <b>#'.$SolicitudTrabajo->id_solicitud_trabajo.'</b>. '.$sol_infomante;
				}
			}
        // echo "<pre>";print_r($array_creaciones);// die;
			$transaction->commit();
			return json_encode(array('success' => 1, 'msg' => ($array_creaciones)));

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");  
        }
    }
 
	/**
	* Formulario lista las solicitudes de trabajo creadas
	* Se usa en solicitudes de ordenes de trabajo
	**/
    public function actionListadosolicitudtrabajorrhh(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(!Yii::$app->request->get('vehiculo')){
                $id_activo = '';
            }else{
                $id_activo = Yii::$app->request->get('vehiculo');
            }

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_solicitudes_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

            $parametros_busqueda = isset($_SESSION['humano-param_busqueda_solicitudes_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_solicitudes_'.Yii::$app->user->identity->id_usuario]:null;
			
			if(!isset($parametros_busqueda) || empty($parametros_busqueda)){
				$parametros_busqueda = [];
			}
			$parametros_busqueda['id_area'] = Yii::$app->params['id_area_gestion_rrhh'];

			return $this->render('ListaSolicitudes', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'items' => (new Consultas)->solicitudes_pendientes($parametros_busqueda),
                'permisos' => $permisos,
            ]
            );
         } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }    

    //Se crea formato solicitud de trabajo sistematica y/o correctiva por aprobar
    public function actionSolicitudtrabajorrhh(){
        try {
            $data_model = (array)json_decode(base64_decode(Yii::$app->request->get('model')));

            $respuesta = $this->verificarAcceso();

            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            $datos = Yii::$app->request->get('model');
            $lista_tareas = (new Consultas)->tareasSolicitud($data_model['id_solicitud_trabajo']);
            $vista = 'Solicitudtrabajo';
  
            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->renderAjax($vista, [
                'datos' => $data_model,
                'lista_tareas' => $lista_tareas,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

	/**
	* Se crea aprueba una solicitud de trabajo.
	**/
    public function actionAprobacionsolicitudesrrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // echo Yii::$app->request->post('id_solicitud_trabajo');die;
            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
                $id_solicitud = explode(';', trim(Yii::$app->request->post('id_solicitud_trabajo'), ';'));

                $cond_descartadas = '';$cond_descartadas1 = '';
                if(!empty(Yii::$app->request->post('tareas_descartadas'))){
                   $tareas_descartadas = trim(Yii::$app->request->post('tareas_descartadas'),',');
                   $cond_descartadas = ' AND id_tarea NOT IN ('.$tareas_descartadas.')';
                   $cond_descartadas1 = ' AND id_tarea IN ('.$tareas_descartadas.')';
                }
                
                foreach ($id_solicitud as $key => $value) {
                    //Se genera orden de trabajo
                    $OrdenTrabajo = new OrdenTrabajo();
                    $OrdenTrabajo->id_orden_trabajo = $value;
                    $OrdenTrabajo->usuario_id = Yii::$app->user->id;
                    $OrdenTrabajo->fecha_creacion = date('Y-m-d H:i:s');
                    $OrdenTrabajo->activate = '1';
					$OrdenTrabajo->id_area = Yii::$app->params['id_area_gestion_rrhh'];
                    if(!$OrdenTrabajo->save()){
                        Yii::error("No se pudo crear la OrdenTrabajo: " . print_r($OrdenTrabajo->getErrors(), true), "error", "application.controller.EmpleadoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la Orden de Trabajo</label>'));exit;
                    }
					
					// Agregar nuevo estado orden de trabajo
					$resp = $this->cambioEstadoOT($value, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), null, null, Yii::$app->params['estado_abierto'], 'Se genera en proceso de aprobación');
					if($resp){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => $resp));exit;
					}

                    $tareas = Tarea::updateAll(['id_orden_trabajo' => $value], 'id_solicitud_trabajo = '.$value.$cond_descartadas);

                    if(!empty($cond_descartadas1))
                        $tareas = Tarea::updateAll(['id_solicitud_trabajo' => null], 'id_solicitud_trabajo = '.$value.$cond_descartadas1);
                }

				// APROBACIÓN DE ORDENES DE TRABAJO CUANDO HAY INTEGRACIÓN CON INFOMANTE
				$sol_infomante = '';
                $msg = '<label>Las solicitudes fueron aprobadas correctamente. Se crearon las respectivas ordenes</label>';
				$count = count($id_solicitud ?? []);
                if($count == 1){
                    $msg = '<label>La solicitud fue aprobada correctamente. Se crea la orden de trabajo <b>#'.$OrdenTrabajo->id_orden_trabajo.'</b>'.$sol_infomante.'</label>';
                }

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

    //---------------------------------------------------------------------CONTROLADORES PLANEACION ORDEN TRABAJO
	/**
	* Formulario busqueda avanzada ordenes de trabajo creadas
	* Se usa en planeacion de ordenes de trabajo
	**/
	public function actionPlaneacionrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Estado = Estado::find()
				->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Planeacion']).")", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            return $this->render('Busqueda_ordenes_trabajo', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_tareas' => $array_tareas,
                'array_prioridad' => $array_prioridad,
                'array_estado' => $array_estado,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario lista las ordenes de trabajo
	* Se usa en planeacion de ordenes de trabajo
	**/
    public function actionListadordenestrabajorrhh(){
        ini_set('max_execution_time', 300); //300 seconds = 5 minutes
		// ini_set('memory_limit', '-1');
        try {
            $proceso = 'planeacion';
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Estados asignados al empleado logeado
            $Estado = Estado::find()
                ->innerJoinWith('empleadoEstados', 'empleadoEstados.id_estado = Estado.id_estado ')
                ->andWhere(['empleado_estado.id_empleado' => Yii::$app->user->identity->empleado_id])
                ->andWhere(['estado.activate' => 1])
            ->all();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            if(!Yii::$app->request->get('vehiculo')){
                $id_activo = '';
            }else{
                $id_activo = Yii::$app->request->get('vehiculo');
            }

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_planeacion_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			Yii::$app->session["editarordenplaneacion-id_tarea-".Yii::$app->user->identity->id_usuario] = '-1';

			$parametros_busqueda = isset($_SESSION['humano-param_busqueda_planeacion_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_planeacion_'.Yii::$app->user->identity->id_usuario]:null;

			if(!isset($parametros_busqueda) || empty($parametros_busqueda)){
				$parametros_busqueda = [];
			}
			$parametros_busqueda['id_clasificacion'] = Yii::$app->params['id_area_gestion_rrhh'];

			return $this->render('ListaOrdenesPlaneacion', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                // 'controller' => Yii::$app->controller->id, 
                'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda, $permisos, Yii::$app->params['id_area_gestion_rrhh']),
                'array_estado' => $array_estado,
                // 'array_partes' => (new Consultas)->listadoPartes(),
                'permisos' => $permisos,
                'proceso' => $proceso,
            ]);
         } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }   

	/**
	* Formulario creacion tarea a una orden de trabajo en ejecución
	* Se usa en planeacion de ordenes de trabajo
	**/
    public function actionCreartareaplaneacionrrhh(){
		$proceso = 'planeacion';
		$data = json_decode(Yii::$app->request->post('model'));
		$data->observacion = '';
        if($data->id_orden_trabajo){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[16])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Tarea = TareaPolitica::find()
                ->innerJoinWith('tareaTeorica', 'tareaTeorica.id_tarea_teorica = TareaPolitica.id_tarea_teorica')
                ->Where('tarea_politica.tarea_politica_padre_id = 1 OR tarea_politica.tarea_politica_padre_id IS NULL')
                ->andWhere(['tarea_politica.activate' => 1])
                ->andWhere(array('in', 'tarea_politica.id_politica', array(1, 3)))
                ->andWhere(['tarea_teorica.activate' => 1])
            ->all();
            $array_tareas = [];$acciones[] = '';
            foreach ($Tarea as $key => $value) {
                $complemento = strtoupper($value['tareaTeorica']['attributes']['complemento']);
                $complemento = substr($complemento, strpos($complemento, " "));
                $array_tareas[$value['tareaTeorica']['attributes']['id_accion']][$value['attributes']['id_tarea_politica']] = $complemento;
                $acciones[$value['tareaTeorica']['attributes']['id_accion']] = $value['tareaTeorica']['attributes']['id_accion'];
            }

            $Accion = Accion::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_acciones = [];
            foreach ($Accion as $key => $value) {
                if(in_array($value['attributes']['id_accion'], $acciones))
                    $array_acciones[$value['attributes']['id_accion']] = strtoupper($value['attributes']['nombre']);
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 2])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['nombre'];
            }

            $CausaBasica = CausaBasica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_causabasica = [];
            foreach ($CausaBasica as $key => $value) {
                $array_causabasica[$value['attributes']['id_causa_basica']] = $value['attributes']['nombre'];
            }

            $ZonaMaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_zonamaquina = [];
            foreach ($ZonaMaquina as $key => $value) {
                $array_zonamaquina[$value['attributes']['id_zona_maquina']] = $value['attributes']['nombre'];
            }

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadoscargo();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado.id_empleado = empleado_cargo.id_empleado')
				->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['cargo.responsable_ejecucion' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all();
            $array_responsables = [];    
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
            }

            $documentos = Documento::find()
                ->select('nombre, documento.id_alistamiento')
                ->where("id_alistamiento=:id_alistamiento", [":id_alistamiento" =>  $data->id_alistamiento])
            ->All();
            foreach ($documentos as $value) {
                $array_documentos[$value['id_alistamiento']][] = $value['nombre'];
            }

			$lista_activos = (new consultas)->vehiculosEmpresa('EMPLEADO'); // echo "<pre>";print_r($lista_activos);die;

			// Buscar activos relacionados en la ot
            $Activos = Activo::find()
                ->innerJoin('tarea', 'tarea.id_activo = activo.id_activo')
                ->andWhere(['tarea.id_orden_trabajo' => $data->id_orden_trabajo])
                ->andWhere(['activo.activate' => 1])
                ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
            ->all();
			$lista_ids = '';
			foreach($Activos AS $key => $data_activo){
				$lista_ids.= $data_activo['id_estructura_arbol'].',';
			}
			$lista_ids = trim($lista_ids,',');

			$hijos_estructura_activo_seleccionado = explode(',', (new consultas)->hijosNodo('ACTIVO', $lista_ids)['ids']);
			foreach($hijos_estructura_activo_seleccionado AS $key => $idestructurahijo){
				$hijos_activo_seleccionado[] = Activo::findOne(['id_estructura_arbol' => $idestructurahijo])->attributes['id_activo'];
			}

			// $lista_activos_new = [];
			// foreach($lista_activos AS $id => $clases){
				// foreach($clases AS $nomclase => $activos){
					// if(is_array($activos)){
						// foreach($activos AS $idactivo => $dataActivo){
							// foreach($hijos_activo_seleccionado AS $key => $idhijo){
								// if($idactivo  == $idhijo){
									// $lista_activos_new[$id][$nomclase][$idactivo] =  $dataActivo;
									// $lista_activos_new[$id]['nombre'] = $nomclase;
								// }
							// }
						// }
						
					// }
				// }
			// }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			return $this->render('CreacionTareaOT', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
				'etapa' => 'Planeación',
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => $lista_activos,
                'id_activo' =>  isset($data->id_activo)?$data->id_activo:null,
                'array_acciones' => $array_acciones,
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
				'array_subproceso' => $array_subproceso,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
				'array_mododeteccion' => $array_mododeteccion,
                'array_empleados' => $array_empleados,
                'array_responsables' => $array_responsables,
                'datos' => json_decode(json_encode($data), true),
                'permisos' => $permisos,
                'url' => Yii::$app->request->post('url'),
                'etapa' => Yii::$app->request->post('proceso'),
                'data' => Yii::$app->request->post('model'),
                'documentos' => isset($array_documentos)?$array_documentos:null,
				'proceso' => $proceso,
                'parametros' => base64_encode(json_encode(Yii::$app->request->post())),
            ]);
        }else{
			return $this->redirect(["vehiculo/listadordenestrabajoplaneacion"]);
		}
    }

	/**
	* Formulario editacion una orden de trabajo en ejecución
	* Se usa en planeacion de ordenes de trabajo
	**/
    public function actionEditarordenplaneacionrrhh(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			$proceso = 'planeacion';
            if(Yii::$app->request->get('data')){
               $data = json_decode(base64_decode(Yii::$app->request->get('data')));
               $url = base64_encode(explode('&',$_SERVER["REQUEST_URI"])[0]);
            } else{
                $data = json_decode(base64_decode(Yii::$app->request->post('model')));
                $url = Yii::$app->request->post('url');
            }

			if($data->id_orden_trabajo){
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

				// Se obtiene el id del elmento padre del modulo
				$id_modulo = elemento_menu::find()
					->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
				->One();

				$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
				if(!isset($permisos[3]) && !isset($permisos[15])){
					return $this->render('error', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
					]);
				}

				if(!Yii::$app->request->post('id_tarea')){
					$tarea = Tarea::findOne(['id_orden_trabajo' => $data->id_orden_trabajo]);
					$id_tarea = $tarea->attributes['id_tarea'];
					$id_tarea_politica = $tarea->attributes['id_tarea_politica'];
				}else{
					$id_tarea = Yii::$app->request->post('id_tarea');
					$id_tarea_politica = Yii::$app->request->post('id_tarea_politica');
				}

				$tarea_politica = Yii::$app->cache->get('Editarordenplaneacion_tarea_politica-'.Yii::$app->request->baseUrl.$id_tarea);
				if ($tarea_politica === false) {
					// Consulta tareas teoricas de las tareas incluidas en un orden de trabajo
					$tarea_politica = Tarea::find()
						->where("id_tarea =:id_tarea AND id_orden_trabajo=:id_orden_trabajo AND activate=:activate", [
							":id_orden_trabajo" => $data->id_orden_trabajo ,
							":id_tarea" => $id_tarea,
							":activate" => 1,
					])
					->All();
					Yii::$app->cache->set('Editarordenplaneacion_tarea_politica-'.Yii::$app->request->baseUrl.$id_tarea, $tarea_politica, 120);
				}

				// Consulta empleados por cargo configurado en las tareas incluidas en una orden de trabajo
				$lista_empleados = Yii::$app->cache->get('Editarordenplaneacion_lista_empleados-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($lista_empleados === false) {
					$lista_empleados = [];
					foreach ($tarea_politica as $key => $value) {
						foreach ($value->tareaPolitica->tareaTeorica->tareaTeoricaCargos as $key1 => $cargo) {
							if($cargo->activate == 1){
								$EmpleadoCargo = EmpleadoCargo::find()
									->where("id_cargo=:id_cargo", [":id_cargo" => $cargo->id_cargo])
								->All();
								foreach ($EmpleadoCargo as $key2 => $empleados) {
									if($empleados->empleado->activate == 1)
										$lista_empleados[$value->tareaPolitica->id_tarea_politica][$empleados->cargo->nombre][$empleados->empleado->id_empleado] = trim($empleados->empleado->nombre).' '.trim($empleados->empleado->apellido);
								}
							}
						}
					}
					Yii::$app->cache->set('Editarordenplaneacion_lista_empleados-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $lista_empleados, 120);
				}

				// Consulta partes caracterizadas en las tareas incluidas en una orden de trabajo
				$array_parte = Yii::$app->cache->get('Editarordenplaneacion_array_parte-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($array_parte === false) {
					$array_parte = [];
					foreach ($tarea_politica as $key => $value) {
						$caracterizacion = ParteTareaTeorica::find()
							->where("activate=:activate AND id_tarea_teorica=:id_tarea_teorica", [":activate" => 1, "id_tarea_teorica" => $value->tareaPolitica->tareaTeorica->id_tarea_teorica])
							// ->orderBy(['nombre' => SORT_ASC])
						->All();
						foreach ($caracterizacion AS $data_caracterizacion){
							if($data_caracterizacion->id_parte_marca){
								$array_extension = ParteMarca::findOne([$data_caracterizacion->id_parte_marca]);
								foreach ($data_caracterizacion->parte->parteMarcas as $key => $parteMarcas) {
									if($parteMarcas->activate == 1){
										$array_parte[$value->tareaPolitica->id_tarea_politica]['PM-'.$data_caracterizacion->id_parte_marca] = trim($data_caracterizacion->parte->referencia_inteligente).' - '.trim($data_caracterizacion->parte->nombre.' ('.trim($array_extension->referencia_alterna).')');
									}
								}
							}else{
								$array_parte[$value->tareaPolitica->id_tarea_politica]['P-'.$data_caracterizacion->id_parte] = trim($data_caracterizacion->parte->referencia_inteligente).' - '.trim($data_caracterizacion->parte->nombre.' ()');
							}
						}
					}
					Yii::$app->cache->set('Editarordenplaneacion_array_parte-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $array_parte, 120);
				}
				// echo "<pre>";print_r($array_parte);die;

				// Consulta herramientas configuradas en las tareas incluidas en una orden de trabajo
				$array_herramientas = Yii::$app->cache->get('Editarordenplaneacion_array_herramientas-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($array_herramientas === false) {
					$array_herramientas = [];
					foreach ($tarea_politica as $key => $value) {
						foreach ($value->tareaPolitica->tareaTeorica->herramientaTareaTeoricas as $key1 => $herramientas) {
							$array_herramientas[$value->tareaPolitica->id_tarea_politica][$herramientas->herramienta->id_herramienta] = trim($herramientas->herramienta->nombre);
						}
					}
					Yii::$app->cache->set('Editarordenplaneacion_array_herramientas'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $array_herramientas, 120);
				}

				// Consulta estados
				$Estado = Estado::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_estado = [];
				foreach ($Estado as $key => $value) {
					$array_estado[$value['id_estado']] = [
						'codigo' => trim($value['codigo']),
						'nombre' => trim($value['nombre']),
						'color' => trim($value['color_identificador']),
					];
				}

				// Consulta variables control
				$Variable = VariableControl::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_variable_control = [];
				foreach ($Variable as $key => $value) {
					$array_variable_control[$value['id_variable_control']] =  trim($value['nombre']);
				}

                $MotivoDescarte = CausaParadaTarea::find()
                    ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 2])
                    ->orderBy('nombre')
                ->All();
                $array_motivo_descarte = [];
                foreach ($MotivoDescarte as $key => $value) {
                    $array_motivo_descarte[$value->id_causa_parada_tarea] = $value->nombre;
                }

                // Consultar data ultimo estado Ot
                $OrdenTrabajoEstado = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $data->id_orden_trabajo,'activate' => 1]);

				// Buscar informacion si existe creado documento ROT
				$TipoTransaccion = TipoTransaccion::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'], 'uso' => 'PARTE']);
				// echo "<pre>";print_r($TipoTransaccion->attributes);die;
				$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

				// Consultar data novedades registradas al activo incluido en la orden
				$array_data_reporte_novedades = [];
				foreach((new AlistamientoSearch)->QueryAlistamiento(null, 'manto', Tarea::findOne(['id_tarea' => $id_tarea])->attributes['id_activo'], Yii::$app->params['id_area_gestion_rrhh']) AS $datarev){
					$array_data_reporte_novedades[$datarev['id_alistamiento']] = $datarev['nro_novedad'].') '.$datarev['novedad'];
				}

				$array_info_auditoria = [];$array_info_auditoria_ot = [];
				foreach ($OrdenTrabajoEstado->ordenTrabajo->auditoriaTareas as $key => $value) {
					if($value->activate == 1 && $value->id_tarea){
						$array_info_auditoria['id_resultado'] = $value->id_resultado;
						$array_info_auditoria['observacion'] = $value->observacion;
						$array_info_auditoria['fecha_creacion'] = $value->fecha_creacion;
						$array_info_auditoria['usuario_creador'] = (new Consultas)->usuarioCreador($value->usuario_id)['usuario'];
					}else{
						if($value->activate == 1 && !$value->id_tarea){
							$array_info_auditoria_ot['id_resultado'] = $value->id_resultado;
							$array_info_auditoria_ot['observacion'] = $value->observacion;
							$array_info_auditoria_ot['fecha_creacion'] = $value->fecha_creacion;
							$array_info_auditoria_ot['usuario_creador'] = (new Consultas)->usuarioCreador($value->usuario_id)['usuario'];
						}
					}
				}

                return $this->render('EdicionOrdenPlaneacion', [
                    'id_modulo' => $id_modulo['id_elemento'],
                    //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                    'id_formulario' => $respuesta['key'],
                    'controller' => Yii::$app->controller->id,
                    'datos' => json_decode(json_encode($data), true),
                    'permisos' => $permisos,

					'url' => $url,
					'proceso' => $proceso,
					// Informacion cargada a la tarea
					'informaciontarea' => $this->actionInformaciontarearrhh($data->id_orden_trabajo, $id_tarea),
					'array_empleados' => $this->actionInformacionempleadorrhh($id_tarea, $proceso),
					'array_partes' => $this->actionInformacionpartesrrhh($id_tarea, $id_tarea_politica, $proceso),
					'array_herramientas' => $this->actionInformacionherramientasrrhh($id_tarea, $id_tarea_politica, $proceso),
					'array_complementaria' => $this->actionInformacioncomplementariarrhh($id_tarea, $id_tarea_politica),
					'array_evidencias' => $this->actionInformacionevidenciasrrhh($id_tarea),
					// // Información caractetizada a la tarea
					'lista_empleados' => $lista_empleados,
					'lista_partes' => $array_parte,
					'lista_herramientas' => $array_herramientas,
					// Listas generales de información
					// 'lista_general_empleados' => $array_general_empleado,
					// 'lista_general_partes' => $array_general_parte,
					// 'lista_general_herramientas' => $array_general_herramientas,
					'data_ot' => Yii::$app->request->post('model'),
					'array_estado' => $array_estado,
					'array_variable_control' => $array_variable_control,
					'data_ultimoestado_ot' => $OrdenTrabajoEstado->attributes,
					'array_info_auditoria' => $array_info_auditoria,
					'array_info_auditoria_ot' => $array_info_auditoria_ot,
					'id_tarea' => $id_tarea,
					'id_tarea_politica' => $id_tarea_politica,
                    'array_motivo_descarte' => $array_motivo_descarte,
					'array_data_reporte_novedades' => $array_data_reporte_novedades,
                    'documento_transaccion' => $documento_transaccion,
					'rot' => $rot
				]);
			}else{
				return $this->redirect(["humano/listadordenestrabajorrhh"]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario editacion varias ordenes de trabajo en ejecución
	* Se usa en planeacion de ordenes de trabajo
	**/
    public function actionEditarordenplaneacionmasivarrhh(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post('lista_ordenes')){
				$data = explode(',', Yii::$app->request->post('lista_ordenes'));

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

				// Se obtiene el id del elmento padre del modulo
				$id_modulo = elemento_menu::find()
					->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
				->One();

				$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
				if(!isset($permisos[3]) && !isset($permisos[15])){
					return $this->render('error', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
					]);
				}

				// Consulta general empleados
				$empleados = (new Consultas)->Empleadoscargo();
				$array_general_empleado= [];
				foreach ($empleados as $key => $value) {
					$array_general_empleado[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
				}

				// Consulta general partes
				$Partes = Parte::find()
					->select('id_parte, referencia_inteligente, nombre')
					->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
				->All();
				$array_general_parte = [];
				if($Partes){
					foreach ($Partes as $key => $value) {
						if($value->parteMarcas){
							foreach ($value->parteMarcas AS $key1 => $parteMarcas) {
								$array_general_parte['PM-'.$parteMarcas->id_parte_marca] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
							}
						}else{
							$array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
						}	
					}
				}

				// Consulta general herramientas
				$herramientas = Herramienta::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_general_herramientas = [];
				foreach ($herramientas as $key => $value) {
					$array_general_herramientas[$value['id_herramienta']] = trim($value['nombre']);
				}

				// Consulta estados
				$Estado = Estado::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_estado = [];
				foreach ($Estado as $key => $value) {
					$array_estado[$value['id_estado']] = [
						'codigo' => trim($value['codigo']),
						'nombre' => trim($value['nombre']),
						'color' => trim($value['color_identificador']),
					];
				}

				return $this->render('EdicionOrdenPlaneacionMasiva', [   
					'id_modulo' => $id_modulo['id_elemento'],
					//Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
					'id_formulario' => $respuesta['key'],
					'controller' => Yii::$app->controller->id,
					'datos' => json_decode(json_encode($data), true),
					'permisos' => $permisos,
					'url' => Yii::$app->request->post('url'),
					'lista_general_empleados' => $array_general_empleado,
					'lista_general_partes' => $array_general_parte,
					'lista_general_herramientas' => $array_general_herramientas,
					'data_ot' => $data,
					'array_estado' => $array_estado,
				]);
			}else{
				return $this->redirect(["humano/listadordenestrabajorrhh"]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo para consultas las tarea de una orden de trabajo en el proceso gestion mantenimiento (planeación).
    **/
    public function actionEditartareaplaneacionmasivarrhh(){
        try {
            // echo "<pre>";
            // print_r(Yii::$app->request->post());
            // die;

            // Eliminar variables session usadas en este modulo
            $this->eliminarSessionesUsuario();

            $proceso = Yii::$app->request->post('proceso')?Yii::$app->request->post('proceso'):Yii::$app->request->post('modulo');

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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $id_orden_trabajo = base64_decode(Yii::$app->request->post('id_orden_trabajo'));
            $Tareas = Tarea::find()
                ->innerjoin('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
                ->where("tarea.id_orden_trabajo=:id_orden_trabajo AND tarea.activate=:activate", [":id_orden_trabajo" => $id_orden_trabajo, ":activate" => 1])
            ->All();
            // echo"<pre>";print_r($Tareas);
			 $array_tarea = [];
            foreach($Tareas AS $tarea){
                $id_var_control = null;$var_control = null;$cod_var_control=null;
                // echo"<pre>";print_r($tarea->tareaPolitica);
                if($tarea->tareaPolitica->activate == 1 && $tarea->tareaPolitica->id_politica == 3){
                    $id_var_control = $tarea->tareaPolitica->variableControl->id_variable_control;
                    $var_control = $tarea->tareaPolitica->variableControl->nombre;
                    $cod_var_control = $tarea->tareaPolitica->variableControl->codigo;
                    $valor_var_actual = $tarea->valor_var_actual;
                }else{
                    foreach($tarea->tareaPolitica->tareaPoliticaFrecuencias AS $data){
                        if($data->activate == 1){
                            $VariableControl = VariableControl::findOne(['id_sistema_medida' => $data->frecuencia->id_sistema_medida]);
                            $id_var_control = $VariableControl->id_variable_control;
                            $cod_var_control = $VariableControl->codigo;
                            $var_control = $VariableControl->nombre;
                            $valor_var_actual = $tarea->valor_var_actual;
                        }
                    }
                }

                // Consultar estado tarea
                foreach($tarea->tareaEstados AS $estado){
                    if($estado['activate'] == 1){
                        $nombre_estado = $estado->estado->nombre;
                    }
                }

                // Consultar variable control activo
                foreach($tarea->activo->variableControlActivos AS $variablecontrol){
                    if($variablecontrol->activate == 1 && $variablecontrol->num_variable == 1){
                        foreach($tarea->activo->valorVariableActivos AS $valorvariablecontrol){
                            if($valorvariablecontrol->activate == 1 && $valorvariablecontrol->id_variable_control == $variablecontrol->id_variable_control){
                                $nombre_variable = $variablecontrol->variableControl->nombre;
                                $valor_variable =  $valorvariablecontrol->valor_variable;
                            }
                        }
                    }
                }

                // Consultar empleados tarea
                $array_empleados = [];
                if($tarea->tareaEmpleados){
                    foreach($tarea->tareaEmpleados AS $value){
                        // echo "<pre>";print_r($value);die;
                        if($value->activate == 1){                          
                            if($value->proceso == $proceso || $value->proceso == 'cierre'){
                                $tiempo_planeacion = $value->tiempo_planeacion;
                                $tiempo_programacion = $value->tiempo_programacion;
                                $tiempo_ejecucion = $value->tiempo_ejecucion;
                                $tiempo_cierre = $value->tiempo_cierre;
                            }else{
                                // Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
                                $tiempo_planeacion = $value->tiempo_planeacion;
                                $tiempo_programacion = $value->tiempo_programacion;
                                $tiempo_ejecucion = $value->tiempo_ejecucion;
                                $tiempo_cierre = $value->tiempo_planeacion;
                            }

                            // tiempo planeacion
                            if(isset($tiempo_planeacion)){
                                $hora = ((int)$tiempo_planeacion<10)?'0'.(int)$tiempo_planeacion:(int)$tiempo_planeacion;
                                $minutos = (($tiempo_planeacion - $hora)*60) < 10?'0'.round(($tiempo_planeacion - $hora)*60):round(($tiempo_planeacion - $hora)*60);
                                $tiempo_plan = $hora.':'.$minutos;
                            }

                            // tiempo programacion
                            if(isset($tiempo_programacion)){
                                $hora = ((int)$tiempo_programacion<10)?'0'.(int)$tiempo_programacion:(int)$tiempo_programacion;
                                $minutos = (($tiempo_programacion - $hora)*60) < 10?'0'.round(($tiempo_programacion - $hora)*60):round(($tiempo_programacion - $hora)*60);
                                $tiempo_prog = $hora.':'.$minutos;
                            }

                            // tiempo ejecucion
                            if(isset($tiempo_ejecucion)){
                                $hora = ((int)$tiempo_ejecucion<10)?'0'.(int)$tiempo_ejecucion:(int)$tiempo_ejecucion;
                                $minutos = (($tiempo_ejecucion - $hora)*60) < 10?'0'.round(($tiempo_ejecucion - $hora)*60):round(($tiempo_ejecucion - $hora)*60);
                                $tiempo_ejec = $hora.':'.$minutos;
                            }
                            
                            // tiempo cierre
                            if(isset($tiempo_cierre)){
                                $hora = ((int)$tiempo_cierre<10)?'0'.(int)$tiempo_cierre:(int)$tiempo_cierre;
                                $minutos = (($tiempo_cierre - $hora)*60) < 10?'0'.round(($tiempo_cierre - $hora)*60):round(($tiempo_cierre - $hora)*60);
                                $tiempo_cier = $hora.':'.$minutos;
                            }

                            if($value->activate == 1 /*&& $value->empleado->activate == 1*/){
                                $array_empleados[$value->id_empleado] = [
                                    'nombre_empleado' => trim($value->empleado->nombre).' '.trim($value->empleado->apellido),
                                    'tiempo_planeacion' => $tiempo_plan,
                                    'tiempo_programacion' => $tiempo_prog,
                                    'tiempo_ejecucion' => $tiempo_ejec,
                                    'tiempo_cierre' => $tiempo_cier,
                                    // 'aprobado' => $value->aprobado,
                                    // 'proceso' => $value->proceso,
                                ];
                            }
                        }
                    }
                }

                // PARTES YA PLANEADAS
                $array_partes = [];
                // Partes asociadas a la tarea incluida en la tarea
                $TareaParteMarca = TareaParteMarca::find()
                    ->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $tarea->id_tarea, ":activate" => 1])
                    ->orderBy(['id_tarea' => SORT_ASC])
                ->All();
                foreach ($TareaParteMarca as $key => $value) {
                    // echo "<pre>";print_r($value->tarea->tareaPolitica->tareaTeorica->parteTareaTeoricas);die;

                    if($value['id_parte_marca'])
                        $caracterizacion = ParteTareaTeorica::findOne(['id_parte_marca' => $value['id_parte_marca'], 'id_tarea_teorica' =>  $value->tarea->tareaPolitica->id_tarea_teorica, 'activate' => 1]);                  
                    else
                        $caracterizacion = ParteTareaTeorica::findOne(['id_parte' => $value['id_parte'], 'id_tarea_teorica' =>  $value->tarea->tareaPolitica->id_tarea_teorica, 'activate' => 1]);                  

                    if($value->proceso == $proceso || $value->proceso == 'cierre'){
                        $cantidad_planeacion = $value['cantidad_planeacion'];
                        $cantidad_programacion = $value['cantidad_programacion'];
                        $cantidad_ejecucion = $value['cantidad_ejecucion'];
                        $cantidad_cierre = $value['cantidad_cierre'];
                    }else{
                        // Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
                        $cantidad_planeacion = $value->cantidad_planeacion;
                        $cantidad_programacion = $value->cantidad_programacion;
                        $cantidad_ejecucion = $value->cantidad_ejecucion;
                        $cantidad_cierre = $value->cantidad_planeacion;
                    }

                    if($value['id_parte_marca']){
                        $id = $value['id_parte_marca'];
                        $referencia_inteligente = trim($value->parteMarca->parte->referencia_inteligente);
                        $nombre = trim($value->parteMarca->parte->nombre);
                        $extension = trim($value->parteMarca->referencia_alterna);
                    }else{
                        $id = $value['id_parte'];
                        $referencia_inteligente = $value->parte->referencia_inteligente;
                        $nombre = $value->parte->nombre;
                        $extension = null;
                    }

                    $array_partes[$id] = [
                        'nombre' => $referencia_inteligente.' - '.$nombre.' '.'('.$extension.')',
                        'cantidad_inventario' => isset($result->cantidad)?$result->cantidad:0,
                        'cantidad_caracterizacion' => $caracterizacion->attributes['cantidad'],
                        'cantidad_planeacion' => $cantidad_planeacion,
                        'cantidad_programacion' => $cantidad_programacion,
                        'cantidad_ejecucion' => $cantidad_ejecucion,
                        'cantidad_cierre' => $cantidad_cierre,
                        'aprobado' => 1,
                        'proceso' => $value['proceso'],
                    ];
                }

                // Consultar total asignaciones realizadas
                $AsignacionesRealizadas = TareaParteMarca::find()
                    ->where("id_tarea=:id_tarea", [":id_tarea" => $tarea->id_tarea])
                    ->orderBy(['id_tarea' => SORT_ASC])
                ->count();

                if(!$TareaParteMarca && $AsignacionesRealizadas == 0){
                    $id_tarea_teorica = Tarea::findOne($tarea->id_tarea);
                    $id_tarea_teorica = $id_tarea_teorica->tareaPolitica->tareaTeorica->id_tarea_teorica;
                    $array_partes = (new Consultas)->ListadoPartesTareaTeorica($id_tarea_teorica);
                }

                // Consultar herramientas tarea
                $array_herramientas = [];
                if($tarea->tareaHerramienta){
                    foreach($tarea->tareaHerramienta AS $value){
                        // print_r($value->parteMarca->parte->nombre);
                        if($value->activate == 1){
                            if($value->proceso == $proceso || $value->proceso == 'cierre'){
                                $cantidad_planeacion = $value['cantidad_planeacion'];
                                $cantidad_programacion = $value['cantidad_programacion'];
                                $cantidad_ejecucion = $value['cantidad_ejecucion'];
                                $cantidad_cierre = $value['cantidad_cierre'];
                            }else{
                                // Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
                                $cantidad_planeacion = $value->cantidad_planeacion;
                                $cantidad_programacion = $value->cantidad_programacion;
                                $cantidad_ejecucion = $value->cantidad_ejecucion;
                                $cantidad_cierre = $value->cantidad_cierre;
                            }

                            $array_herramientas[$value->id_herramienta] = [
                                'nombre_herramienta' => trim($value->herramienta->nombre),
                                'tiempo_planeacion' => $cantidad_planeacion,
                                'tiempo_programacion' => $cantidad_programacion,
                                'tiempo_ejecucion' => $cantidad_ejecucion,
                                'tiempo_cierre' => $cantidad_cierre,
                                // 'aprobado' => $value->aprobado,
                                // 'proceso' => $value->proceso,
                            ];  
                        }
                    }
                }

                // Obtener frecuencia tarea politica
                $valor_frecuencia_tarea = null;
                foreach($tarea->tareaPolitica->tareaPoliticaFrecuencias AS $frecuencia){
                    if($frecuencia->activate == 1){
                        $valor_frecuencia_tarea = $frecuencia->frecuencia->valor;
                    }
                }

                // Ultima ejecución de la tarea
                $array_ultima_ejecucion = [];
				$cond_tarea = "tarea.id_tarea < ".$tarea->id_tarea." AND tarea.fecha_fin < (SELECT fecha_inicio FROM tarea WHERE tarea.id_tarea = ".$tarea->id_tarea.")";
                $Ultima_ejecucion = Tarea::find()
                    ->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
                    ->where("$cond_tarea AND id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo", [":id_tarea_politica" => $tarea->id_tarea_politica, ":id_activo" => $tarea->id_activo])
                    ->OrderBy('tarea.fecha_fin desc')
                    ->limit(1)
                ->One();
                if($Ultima_ejecucion){
                    $array_ultima_ejecucion['fecha_fin'] = $Ultima_ejecucion->fecha_fin;
                    $array_ultima_ejecucion['valor_variable'] =  $Ultima_ejecucion->valor_var_actual;
                }

                // Lista cargos y empleados agregados en la caracterizacion por tarea
                $ids_cargos = [];
                foreach ($tarea->tareaPolitica->tareaTeorica->tareaTeoricaCargos as $key1 => $cargo) {
                    if($cargo->activate == 1){
                        $ids_cargos[] = $cargo->id_cargo;
                    }
                }

                $lista_empleados = [];
                $EmpleadoCargo = EmpleadoCargo::find()
					->innerJoin('empleado', 'empleado_cargo.id_empleado = empleado.id_empleado AND empleado.activate = 1')
                    ->where(["IN", "id_cargo", $ids_cargos])
                ->All();
                foreach ($EmpleadoCargo as $key2 => $empleados) {
                    $lista_empleados[$empleados->cargo->nombre][$empleados->empleado->id_empleado] = trim($empleados->empleado->nombre).' '.trim($empleados->empleado->apellido);
                }

                // Lista partes agregadas en la caracterizacion por tarea
                $lista_partes = [];
                foreach ($tarea->tareaPolitica->tareaTeorica->parteTareaTeoricas as $key1 => $parte) {
                    if($parte->activate == 1){
                        foreach($parte->parte->parteMarcas AS $parteMarcas){
                            if( $parteMarcas->activate == 1)
                                $referencia_alterna = $parteMarcas->referencia_alterna;
                        }

                        $lista_partes[$parte->id_parte_marca] = trim($parte->parte->referencia_inteligente).' - '.trim($parte->parte->nombre.' ('.trim($referencia_alterna).')');
                    }
                }

                // Lista herramientas agregadas en la caracterizacion por tarea
                $lista_herramientas = [];
                foreach ($tarea->tareaPolitica->tareaTeorica->herramientaTareaTeoricas as $key1 => $herramientas) {
                    if($herramientas->activate == 1){
                        $lista_herramientas[$herramientas->id_herramienta] = trim($herramientas->herramienta->nombre);
                    }
                }

                $array_caus_inme = [];
                foreach ($tarea->tareaPolitica->causaInmediataTareaPoliticas as $key => $data) {
                    if($data->activate == 1){
                        $array_caus_inme[$data->id_causa_inmediata] = $data->causaInmediata->nombre;
                    }
                }

                $array_zona_maqu = [];
                foreach ($tarea->tareaPolitica->zonaMaquinaTareaPoliticas as $key => $data) {
                    if($data->activate == 1){
                        $array_zona_maqu[$data->id_zona_maquina] = $data->zonaMaquina->nombre;
                    }
                }

                $nombre_tarea = trim($tarea->tareaPolitica->tareaTeorica->accion->nombre).' ';
                $nombre_tarea.= ($tarea->tareaPolitica->tareaTeorica->id_parte)?($tarea->tareaPolitica->tareaTeorica->parte->nombre):($tarea->tareaPolitica->tareaTeorica->complemento0->nombre);
                $array_tarea[$tarea->id_tarea] = [
                    // Activo
                    'activo' => $tarea->activo->codigo,
                    'variable_activo' => $nombre_variable,
                    'valor_variable_control' => $valor_variable,

                    // Tarea Politica
                    'tiempo_caracterizacion' => $tarea->tareaPolitica->tareaTeorica->tiempo_ejecucion,
                    'tiempo_desplazamiento' => $tarea->tareaPolitica->tareaTeorica->tiempo_desplazamiento,
                    'frecuencia' => $valor_frecuencia_tarea,                    

                    //Tarea OT
                    'fecha_final' => $tarea->fecha_fin,
                    'fecha_inicio' => $tarea->fecha_inicio,

                    'id_variable_control' => $id_var_control,
                    'variable_control' => $var_control,
                    'valor_var_actual' => $valor_var_actual,
                    
                    'sintoma' => $tarea->sintoma->nombre,
                    'zona_maquina' => $tarea->zonaMaquina->id_zona_maquina,
                    'prioridad' => $tarea->prioridad->nombre,
                    'causa_basica' => $tarea->causaBasica->nombre,
                    'causa_inmediata' => $tarea->id_causa_inmediata,
                    'nombre_tarea' => $nombre_tarea,
                    'estado_tarea' => $nombre_estado,
                    'observacion' => $tarea->observacion,
                    'codigo_variable_control' => $cod_var_control,
                    'ultima_ejecucion' => $array_ultima_ejecucion,
                    'empleados' => $array_empleados,
                    'partes' => $array_partes,
                    'herramientas' => $array_herramientas,
                    'array_causa_inmediata' => $array_caus_inme,
                    'array_zona_maquina' => $array_zona_maqu,
                    'lista_empleados' => $lista_empleados,
                    'lista_partes' => $lista_partes,
                    'lista_herramientas' => $lista_herramientas,
                ];
            }

            // echo "<pre>";
            // print_r($array_tarea);
            // die;

            // Consulta general empleados
            $empleados = (new Consultas)->Empleadoscargo();
            $array_general_empleado = [];           
            foreach ($empleados as $key => $value) {
                $array_general_empleado[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            }

            // Consulta general partes
            $Partes = Parte::find()
                ->select('id_parte, referencia_inteligente, nombre')
                ->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
            ->All();
            $array_general_parte = [];
            if($Partes){
                foreach ($Partes as $key => $value) {
                    if($value->parteMarcas){
                        foreach ($value->parteMarcas AS $key1 => $parteMarcas) {
                            $array_general_parte['PM-'.$parteMarcas->id_parte_marca] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
                        }
                    }else{
                        $array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
                    }
                }
            }

            // Consulta general herramientas
            $herramientas = Herramienta::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy('nombre')
            ->All();
            $array_general_herramientas = [];
            foreach ($herramientas as $key => $value) {
                $array_general_herramientas[$value['id_herramienta']] = trim($value['nombre']);
            }

			$MotivoDescarte = CausaParadaTarea::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 2])
				->orderBy('nombre')
			->All();
			$array_motivo_descarte = [];
			foreach ($MotivoDescarte as $key => $value) {
				$array_motivo_descarte[$value->id_causa_parada_tarea] = $value->nombre;
			}
            return $this->render('EdicionTareaPlaneacionMasivo', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'permisos' => $permisos,
                'url' => Yii::$app->request->post('url'),
                'lista_general_empleados' => $array_general_empleado,
                'lista_general_partes' => $array_general_parte,
                // 'data_ot' => $data,
                // 'datos' => json_decode(json_encode($data), true),
                // 'array_estado' => $array_estado,
                // 'data_ultimoestado_ot' => $OrdenTrabajoEstado->attributes,
                'id_orden_trabajo' => $id_orden_trabajo,
                'url_listado' => Yii::$app->request->post('url_listado'),
                'model' => Yii::$app->request->post('model'),
                'array_tarea' => $array_tarea,
                'proceso' => $proceso,
				'array_motivo_descarte' => $array_motivo_descarte,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
	}

    //-------------------------------------------------------------------------CONTROLADORES CIERRE ORDEN TRABAJO
	/**
	* Formulario busqueda avanzada ordenes de trabajo creadas
	* Se usa en cierre de ordenes de trabajo
	**/ 
	public function actionCierrerrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Estado = Estado::find()
				->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Cierre']).")", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            return $this->render('Busqueda_ordenes_trabajo_cierre', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
                'array_estado' => $array_estado,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
            ]
            );

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario lista las ordenes de trabajo
	* Se usa en cierre de ordenes de trabajo
	**/
    public function actionListadordenestrabajocierrerrhh(){
        ini_set('max_execution_time', 300); //300 seconds = 5 minutes
		// ini_set('memory_limit', '-1');
        try {
            $proceso = 'cierre';
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->get('id_solicitud_trabajo')){
				$array_data['id_solicitud_trabajo'] = Yii::$app->request->get('id_solicitud_trabajo');
				$_SESSION['humano-param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario] = $array_data;
			}

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			Yii::$app->session["editarordencierre-id_tarea-".Yii::$app->user->identity->id_usuario] = '-1';

			$parametros_busqueda = isset($_SESSION['humano-param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario]:null;
			if(!isset($parametros_busqueda) || empty($parametros_busqueda)){
				$parametros_busqueda = [];
			}
			$parametros_busqueda['id_clasificacion'] = Yii::$app->params['id_area_gestion_rrhh'];
			if(!$parametros_busqueda['id_estado']){
				$parametros_busqueda['id_estado'] = null; // Crear posicion para que en ele metodo tome todas las diferentes a las  ot cerradas
			}
			return $this->render('ListaOrdenesCierre', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                // 'controller' => Yii::$app->controller->id, 
                'items' => (new Consultas)->lista_ordenes_trabajo_cierre($parametros_busqueda, Yii::$app->params['id_area_gestion_rrhh']),
                'permisos' => $permisos,
                'proceso' => $proceso,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario creacion tarea a una orden de trabajo en cierre
	* Se usa en cierre de ordenes de trabajo
	**/
    public function actionCreartareacierrerrhh(){
        $proceso = 'cierre';
		$data = json_decode(Yii::$app->request->post('model'));
		// echo "<pre>";print_r($data);die;
		$data->observacion = '';

        if($data->id_orden_trabajo){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!isset($permisos[16])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Tarea = TareaPolitica::find()
                ->innerJoinWith('tareaTeorica', 'tareaTeorica.id_tarea_teorica = TareaPolitica.id_tarea_teorica')
                ->Where('tarea_politica.tarea_politica_padre_id = 1 OR tarea_politica.tarea_politica_padre_id IS NULL')
                ->andWhere(['tarea_politica.activate' => 1])
                ->andWhere(array('in', 'tarea_politica.id_politica', array(1, 3)))
                ->andWhere(['tarea_teorica.activate' => 1])
            ->all();
            $array_tareas = [];$acciones[] = '';
            foreach ($Tarea as $key => $value) {
                $complemento = strtoupper($value['tareaTeorica']['attributes']['complemento']);
                $complemento = substr($complemento, strpos($complemento, " "));
                $array_tareas[$value['tareaTeorica']['attributes']['id_accion']][$value['attributes']['id_tarea_politica']] = $complemento;
                $acciones[$value['tareaTeorica']['attributes']['id_accion']] = $value['tareaTeorica']['attributes']['id_accion'];
            }

            $Accion = Accion::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_acciones = [];
            foreach ($Accion as $key => $value) {
                if(in_array($value['attributes']['id_accion'], $acciones))
                    $array_acciones[$value['attributes']['id_accion']] = strtoupper($value['attributes']['nombre']);
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 2])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['nombre'];
            }

            $CausaBasica = CausaBasica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_causabasica = [];
            foreach ($CausaBasica as $key => $value) {
                $array_causabasica[$value['attributes']['id_causa_basica']] = $value['attributes']['nombre'];
            }

            $ZonaMaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_zonamaquina = [];
            foreach ($ZonaMaquina as $key => $value) {
                $array_zonamaquina[$value['attributes']['id_zona_maquina']] = $value['attributes']['nombre'];
            }

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadoscargo();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado.id_empleado = empleado_cargo.id_empleado')
                ->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['cargo.responsable_ejecucion' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
            ->all();
            $array_responsables = [];    
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
            }

            $documentos = Documento::find()
                ->select('nombre, documento.id_alistamiento')
                ->where("id_alistamiento=:id_alistamiento", [":id_alistamiento" =>  $data->id_alistamiento])
            ->All();
            foreach ($documentos as $value) {
                $array_documentos[$value['id_alistamiento']][] = $value['nombre'];
            }

			$lista_activos = (new consultas)->vehiculosEmpresa('EMPLEADO'); // echo "<pre>";print_r($lista_activos);die;

			// Buscar activos relacionados en la ot
            $Activos = Activo::find()
                ->innerJoin('tarea', 'tarea.id_activo = activo.id_activo')
                ->andWhere(['tarea.id_orden_trabajo' => $data->id_orden_trabajo])
                ->andWhere(['activo.activate' => 1])
                ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
            ->all();
			$lista_ids = '';
			foreach($Activos AS $key => $data_activo){
				$lista_ids.= $data_activo['id_estructura_arbol'].',';
			}
			$lista_ids = trim($lista_ids,',');

			$hijos_estructura_activo_seleccionado = explode(',', (new consultas)->hijosNodo('ACTIVO', $lista_ids)['ids']);
			foreach($hijos_estructura_activo_seleccionado AS $key => $idestructurahijo){
				$hijos_activo_seleccionado[] = Activo::findOne(['id_estructura_arbol' => $idestructurahijo])->attributes['id_activo'];
			}
			
			// $lista_activos_new = [];
			// foreach($lista_activos AS $id => $clases){
				// foreach($clases AS $nomclase => $activos){
					// if(is_array($activos)){
						// foreach($activos AS $idactivo => $dataActivo){
							// foreach($hijos_activo_seleccionado AS $key => $idhijo){
								// if($idactivo  == $idhijo){
									// $lista_activos_new[$id][$nomclase][$idactivo] =  $dataActivo;
									// $lista_activos_new[$id]['nombre'] = $nomclase;
								// }
							// }
						// }
					// }
				// }
			// }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			// return $this->render('CreacionTareaEjecucion', [   
			return $this->render('CreacionTareaOT', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
				'etapa' => 'Cierre',
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => $lista_activos,
                'id_activo' =>  isset($data->id_activo)?$data->id_activo:null,
                'array_acciones' => $array_acciones,
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
				'array_subproceso' => $array_subproceso,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
				'array_mododeteccion' => $array_mododeteccion,
                'array_empleados' => $array_empleados,
                'array_responsables' => $array_responsables,
                'datos' => json_decode(json_encode($data), true),
                'permisos' => $permisos,
                'url' => Yii::$app->request->post('url'),
                'documentos' => isset($array_documentos)?$array_documentos:null,
				'proceso' => $proceso,
                'parametros' => base64_encode(json_encode(Yii::$app->request->post())),
            ]);
        }else{
			return $this->redirect(["vehiculo/listadordenestrabajoejecucion"]);
		}
    }

	/**
	* Formulario editacion una orden de trabajo en cierre
	* Se usa en cierre de ordenes de trabajo
	**/
    public function actionEditarordencierrerrhh(){
        try {
			$proceso = 'cierre';
            if(Yii::$app->request->get('data')){
               $data = json_decode(base64_decode(Yii::$app->request->get('data')));
               $url = base64_encode(explode('&',$_SERVER["REQUEST_URI"])[0]);
            } else{
                $data = json_decode(base64_decode(Yii::$app->request->post('model')));
                $url = Yii::$app->request->post('url');
            }

			if($data->id_orden_trabajo){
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

				// Se obtiene el id del elmento padre del modulo
				$id_modulo = elemento_menu::find()
					->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
				->One();

				$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
				if(!isset($permisos[3]) && !isset($permisos[15])){
					return $this->render('error', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
					]);
				}

				if(Yii::$app->request->post('permisos')){
					$permisos = json_decode(base64_decode(Yii::$app->request->post('permisos')), true);
					// echo "<pre>";print_r($permisos);die;
					$OrdenTrabajo = OrdenTrabajo::findOne([$data->id_orden_trabajo]);

					// Si la orden esta cerrada definitivamente se quitan permisos de edicion cerradas(29) y cierre definitivo(30).
					if($OrdenTrabajo->attributes['cierre_definitivo'] == 1){
						unset($permisos[29]);
						unset($permisos[30]);
					}
				}

				if(!Yii::$app->request->post('id_tarea')){
					$tarea = Tarea::findOne(['id_orden_trabajo' => $data->id_orden_trabajo]);
					$id_tarea = $tarea->attributes['id_tarea'];
					$id_tarea_politica = $tarea->attributes['id_tarea_politica'];
				}else{
					$id_tarea = Yii::$app->request->post('id_tarea');
					$id_tarea_politica = Yii::$app->request->post('id_tarea_politica');
				}

				// Consulta tareas teoricas de las tareas incluidas en un orden de trabajo
				$tarea_politica = Tarea::find()
					->where("id_tarea =:id_tarea AND id_orden_trabajo=:id_orden_trabajo AND activate=:activate", [
						":id_orden_trabajo" => $data->id_orden_trabajo ,
						":id_tarea" => $id_tarea,
						":activate" => 1,
				])
				->All();

				// Consulta empleados por cargo configurado en las tareas incluidas en una orden de trabajo
				$lista_empleados = Yii::$app->cache->get('Editarordencierre_lista_empleados-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($lista_empleados === false) {
					$lista_empleados = [];
					foreach ($tarea_politica as $key => $value) {
						foreach ($value->tareaPolitica->tareaTeorica->tareaTeoricaCargos as $key1 => $cargo) {
							if($cargo->activate == 1){
								$EmpleadoCargo = EmpleadoCargo::find()
									->where("id_cargo=:id_cargo", [":id_cargo" => $cargo->id_cargo])
								->All();
								foreach ($EmpleadoCargo as $key2 => $empleados) {
									if($empleados->empleado->activate == 1)
										$lista_empleados[$value->tareaPolitica->id_tarea_politica][$empleados->cargo->nombre][$empleados->empleado->id_empleado] = trim($empleados->empleado->nombre).' '.trim($empleados->empleado->apellido);
								}
							}
						}
					}
					Yii::$app->cache->set('Editarordencierre_lista_empleados-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $lista_empleados, 120);
				}

				// Consulta partes caracterizadas en las tareas incluidas en una orden de trabajo
				$array_parte = Yii::$app->cache->get('Editarordencierre_array_parte-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($array_parte === false) {
					$array_parte = [];
					foreach ($tarea_politica as $key => $value) {
						$caracterizacion = ParteTareaTeorica::find()
							->where("activate=:activate AND id_tarea_teorica=:id_tarea_teorica", [":activate" => 1, "id_tarea_teorica" => $value->tareaPolitica->tareaTeorica->id_tarea_teorica])
							// ->orderBy(['nombre' => SORT_ASC])
						->All();
						foreach ($caracterizacion AS $data_caracterizacion){
							if($data_caracterizacion->id_parte_marca){
								$array_extension = ParteMarca::findOne([$data_caracterizacion->id_parte_marca]);
								foreach ($data_caracterizacion->parte->parteMarcas as $key => $parteMarcas) {
									if($parteMarcas->activate == 1){
										$array_parte[$value->tareaPolitica->id_tarea_politica]['PM-'.$data_caracterizacion->id_parte_marca] = trim($data_caracterizacion->parte->referencia_inteligente).' - '.trim($data_caracterizacion->parte->nombre.' ('.trim($array_extension->referencia_alterna).')');
									}
								}
							}else{
								$array_parte[$value->tareaPolitica->id_tarea_politica]['P-'.$data_caracterizacion->id_parte] = trim($data_caracterizacion->parte->referencia_inteligente).' - '.trim($data_caracterizacion->parte->nombre.' ()');
							}
						}
					}
					Yii::$app->cache->set('Editarordenplaneacion_array_parte-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $array_parte, 120);
				}
				// echo "<pre>";print_r($array_parte);die;

				// Consulta herramientas configuradas en las tareas incluidas en una orden de trabajo
				$array_herramientas = Yii::$app->cache->get('Editarordenplaneacion_array_herramientas-'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea);
				if ($array_herramientas === false) {
					$array_herramientas = [];
					foreach ($tarea_politica as $key => $value) {
						foreach ($value->tareaPolitica->tareaTeorica->herramientaTareaTeoricas as $key1 => $herramientas) {
							$array_herramientas[$value->tareaPolitica->id_tarea_politica][$herramientas->herramienta->id_herramienta] = trim($herramientas->herramienta->nombre);
						}
					}
					Yii::$app->cache->set('Editarordenplaneacion_array_herramientas'.Yii::$app->request->baseUrl.$data->id_orden_trabajo.'-'.$id_tarea, $array_herramientas, 120);
				}

				// Consulta estados
				$Estado = Estado::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_estado = [];
				foreach ($Estado as $key => $value) {
					$array_estado[$value['id_estado']] = [
						'codigo' => trim($value['codigo']),
						'nombre' => trim($value['nombre']),
						'color' => trim($value['color_identificador']),
					];
				}

                $MotivoDescarte = CausaParadaTarea::find()
                    ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 2])
                    ->orderBy('nombre')
                ->All();
                $array_motivo_descarte = [];
                foreach ($MotivoDescarte as $key => $value) {
                    $array_motivo_descarte[$value->id_causa_parada_tarea] = $value->nombre;
                }

				// Consultar data ultimo estado Ot
				$OrdenTrabajoEstado = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $data->id_orden_trabajo,'activate' => 1]);
				$empl = UsuarioEmpleado::findOne(['id' => $OrdenTrabajoEstado->attributes['usuario_id']]);
				$usu = Users::findOne(['id' => $OrdenTrabajoEstado->attributes['usuario_id']]);

				$data_usuario_cierre = [
					'usuario' => $usu->attributes['id_usuario'],
					'nombre' => trim($empl->empleado->nombre).' '.trim($empl->empleado->apellido),
					'fecha_cierre' => $OrdenTrabajoEstado->attributes['fecha_creacion'],
				];

				// Consultar data novedades registradas al activo incluido en la orden
				$array_data_reporte_novedades = [];
				foreach((new AlistamientoSearch)->QueryAlistamiento(null, 'manto', Tarea::findOne(['id_tarea' => $id_tarea])->attributes['id_activo'], Yii::$app->params['id_area_gestion_rrhh']) AS $datarev){
					$array_data_reporte_novedades[$datarev['id_alistamiento']] = $datarev['nro_novedad'].') '.$datarev['novedad'];
				}

				$array_info_auditoria = [];$array_info_auditoria_ot = [];
				foreach ($OrdenTrabajoEstado->ordenTrabajo->auditoriaTareas as $key => $value) {
					if($value->activate == 1 && $value->id_tarea){
						$array_info_auditoria['id_resultado'] = $value->id_resultado;
						$array_info_auditoria['observacion'] = $value->observacion;
						$array_info_auditoria['fecha_creacion'] = $value->fecha_creacion;
						$array_info_auditoria['usuario_creador'] = (new Consultas)->usuarioCreador($value->usuario_id)['usuario'];
					}else{
						if($value->activate == 1 && !$value->id_tarea){
							$array_info_auditoria_ot['id_resultado'] = $value->id_resultado;
							$array_info_auditoria_ot['observacion'] = $value->observacion;
							$array_info_auditoria_ot['fecha_creacion'] = $value->fecha_creacion;
							$array_info_auditoria_ot['usuario_creador'] = (new Consultas)->usuarioCreador($value->usuario_id)['usuario'];
						}
					}
				}

				return $this->render('EdicionOrdenCierre', [
					'id_modulo' => $id_modulo['id_elemento'],
					//Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
					'id_formulario' => $respuesta['key'],
					'controller' => Yii::$app->controller->id,
					'datos' => json_decode(json_encode($data), true),
					'permisos' => $permisos,
					'url' => $url,
					'proceso' => $proceso,

					// Informacion cargada a la tarea
					'informaciontarea' => $this->actionInformaciontarearrhh($data->id_orden_trabajo, $id_tarea),
					'array_empleados' => $this->actionInformacionempleadorrhh($id_tarea, $proceso),
					'array_partes' => $this->actionInformacionpartesrrhh($id_tarea, $id_tarea_politica, $proceso),
					'array_herramientas' => $this->actionInformacionherramientasrrhh($id_tarea, $id_tarea_politica, $proceso),
					'array_complementaria' => $this->actionInformacioncomplementariarrhh($id_tarea, $id_tarea_politica),
					'array_evidencias' => $this->actionInformacionevidenciasrrhh($id_tarea),

					// // Información caracterizada a la tarea
					'lista_empleados' => $lista_empleados,
					'lista_partes' => $array_parte,
					'lista_herramientas' => $array_herramientas,

					// Listas generales de información
					'lista_general_empleados' => $array_general_empleado,
					'lista_general_partes' => $array_general_parte,
					'lista_general_herramientas' => $array_general_herramientas,

					'data_ot' => Yii::$app->request->post('model'),
					'array_estado' => $array_estado,
					'data_ultimoestado_ot' => $OrdenTrabajoEstado->attributes,

					'array_info_auditoria' => $array_info_auditoria,
					'array_info_auditoria_ot' => $array_info_auditoria_ot,

					'data_usuario_cierre' => $data_usuario_cierre,
					'id_tarea' => $id_tarea,
					'id_tarea_politica' => $id_tarea_politica,
                    'array_motivo_descarte' => $array_motivo_descarte,
					'array_data_reporte_novedades' => $array_data_reporte_novedades,
                    // 'model' => Yii::$app->request->post('model'),
				]);
			}else{
				return $this->redirect(["humano/listadordenestrabajocierrerrhh"]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo para consultas las tarea de una orden de trabajo en el proceso gestion mantenimiento (planeación, programación, ejecución, cierre).
    **/
    public function actionListatareasotrrhh(){
        try {
			// echo "<pre>";
			// print_r(Yii::$app->request->get());
			// die;
			$id_orden_trabajo = base64_decode(Yii::$app->request->get('model'));
			$Tareas = Tarea::find()
				->innerjoin('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
				->where("tarea.id_orden_trabajo=:id_orden_trabajo AND tarea.activate=:activate", [":id_orden_trabajo" => $id_orden_trabajo, ":activate" => 1])
			->All();
			// print_r($Tareas);
			foreach($Tareas AS $tarea){
				// print_r($tarea);
				$id_var_control = null;$var_control = null;$cod_var_control=null;
				// echo"<pre>";print_r($tarea->tareaPolitica);
				if($tarea->tareaPolitica->activate == 1 && $tarea->tareaPolitica->id_politica == 3){
					$id_var_control = $tarea->tareaPolitica->variableControl->id_variable_control;
					$var_control = $tarea->tareaPolitica->variableControl->nombre;
					$cod_var_control = $tarea->tareaPolitica->variableControl->codigo;
					$valor_var_actual = $tarea->valor_var_actual;
				}else{
					foreach($tarea->tareaPolitica->tareaPoliticaFrecuencias AS $data){
						if($data->activate == 1){
							$VariableControl = VariableControl::findOne(['id_sistema_medida' => $data->frecuencia->id_sistema_medida]);
							$id_var_control = $VariableControl->id_variable_control;
							$cod_var_control = $VariableControl->codigo;
							$var_control = $VariableControl->nombre;
							$valor_var_actual = $tarea->valor_var_actual;
						}
					}
				}

				// Consultar estado tarea
				foreach($tarea->tareaEstados AS $estado){
					if($estado['activate'] == 1){
						$nombre_estado = $estado->estado->nombre;
					}
				}

				// Consultar variable control activo
				foreach($tarea->activo->variableControlActivos AS $variablecontrol){
					if($variablecontrol->activate == 1 && $variablecontrol->num_variable == 1){
						foreach($tarea->activo->valorVariableActivos AS $valorvariablecontrol){
							if($valorvariablecontrol->activate == 1 && $valorvariablecontrol->id_variable_control == $variablecontrol->id_variable_control){
								$nombre_variable = $variablecontrol->variableControl->nombre;
								$valor_variable =  $valorvariablecontrol->valor_variable;
							}
						}
					}
				}

				// Consultar empleados tarea
				$array_empleados = [];
				if($tarea->tareaEmpleados){
					foreach($tarea->tareaEmpleados AS $value){
						// print_r($value);
						if($value->activate == 1){
							if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
								$tiempo_planeacion = $value->tiempo_planeacion;
								$tiempo_programacion = $value->tiempo_programacion;
								$tiempo_ejecucion = $value->tiempo_ejecucion;
								$tiempo_cierre = $value->tiempo_cierre;
							}else{
								// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
								$tiempo_planeacion = $value->tiempo_planeacion;
								$tiempo_programacion = $value->tiempo_programacion;
								$tiempo_ejecucion = $value->tiempo_ejecucion;
								$tiempo_cierre = $value->tiempo_planeacion;
							}

							// tiempo planeacion
							if(isset($tiempo_planeacion)){
								$hora = ((int)$tiempo_planeacion<10)?'0'.(int)$tiempo_planeacion:(int)$tiempo_planeacion;
								$minutos = (($tiempo_planeacion - $hora)*60) < 10?'0'.round(($tiempo_planeacion - $hora)*60):round(($tiempo_planeacion - $hora)*60);
								$tiempo_plan = $hora.':'.$minutos;
							}

							// tiempo programacion
							if(isset($tiempo_programacion)){
								$hora = ((int)$tiempo_programacion<10)?'0'.(int)$tiempo_programacion:(int)$tiempo_programacion;
								$minutos = (($tiempo_programacion - $hora)*60) < 10?'0'.round(($tiempo_programacion - $hora)*60):round(($tiempo_programacion - $hora)*60);
								$tiempo_prog = $hora.':'.$minutos;
							}

							// tiempo ejecucion
							if(isset($tiempo_ejecucion)){
								$hora = ((int)$tiempo_ejecucion<10)?'0'.(int)$tiempo_ejecucion:(int)$tiempo_ejecucion;
								$minutos = (($tiempo_ejecucion - $hora)*60) < 10?'0'.round(($tiempo_ejecucion - $hora)*60):round(($tiempo_ejecucion - $hora)*60);
								$tiempo_ejec = $hora.':'.$minutos;
							}
							
							// tiempo cierre
							if(isset($tiempo_cierre)){
								$hora = ((int)$tiempo_cierre<10)?'0'.(int)$tiempo_cierre:(int)$tiempo_cierre;
								$minutos = (($tiempo_cierre - $hora)*60) < 10?'0'.round(($tiempo_cierre - $hora)*60):round(($tiempo_cierre - $hora)*60);
								$tiempo_cier = $hora.':'.$minutos;
							}

							if($value->activate == 1){
								$array_empleados[$value->id_empleado] = [
									'nombre_empleado' => trim($value->empleado->nombre).' '.trim($value->empleado->apellido),
									'tiempo_planeacion' => $tiempo_plan,
									'tiempo_programacion' => $tiempo_prog,
									'tiempo_ejecucion' => $tiempo_ejec,
									'tiempo_cierre' => $tiempo_cier,
									// 'aprobado' => $value->aprobado,
									// 'proceso' => $value->proceso,
								];
							}
						}
					}
				}
				
				// Consultar partes tarea
				$array_partes = [];
				if($tarea->tareaParteMarca){
					foreach($tarea->tareaParteMarca AS $value){
						// print_r($value->parteMarca->parte->nombre);
						if($value->activate == 1){

							if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
								$cantidad_planeacion = $value['cantidad_planeacion'];
								$cantidad_programacion = $value['cantidad_programacion'];
								$cantidad_ejecucion = $value['cantidad_ejecucion'];
								$cantidad_cierre = $value['cantidad_cierre'];
							}else{
								// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
								$cantidad_planeacion = $value->cantidad_planeacion;
								$cantidad_programacion = $value->cantidad_programacion;
								$cantidad_ejecucion = $value->cantidad_ejecucion;
								$cantidad_cierre = $value->cantidad_planeacion;
							}
							
							$array_partes[$value->id_parte_marca] = [
								'nombre_parte' => trim($value->parteMarca->parte->referencia_inteligente).' - '.trim($value->parteMarca->parte->nombre).' '.trim($value->parteMarca->referencia_alterna),
								'cantidad_planeacion' => $cantidad_planeacion,
								'cantidad_programacion' => $cantidad_programacion,
								'cantidad_ejecucion' => $cantidad_ejecucion,
								'cantidad_cierre' => $cantidad_cierre,
								// 'aprobado' => $value->aprobado,
								// 'proceso' => $value->proceso,
							];	
						}
					}
				}

				// Consultar herramientas tarea
				$array_herramientas = [];
				if($tarea->tareaHerramienta){
					foreach($tarea->tareaHerramienta AS $value){
						// print_r($value->parteMarca->parte->nombre);
						if($value->activate == 1){
							
							if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
								$cantidad_planeacion = $value['cantidad_planeacion'];
								$cantidad_programacion = $value['cantidad_programacion'];
								$cantidad_ejecucion = $value['cantidad_ejecucion'];
								$cantidad_cierre = $value['cantidad_cierre'];
							}else{
								// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
								$cantidad_planeacion = $value->cantidad_planeacion;
								$cantidad_programacion = $value->cantidad_programacion;
								$cantidad_ejecucion = $value->cantidad_ejecucion;
								$cantidad_cierre = $value->cantidad_cierre;
							}	

							$array_herramientas[$value->id_herramienta] = [
								'nombre_herramienta' => trim($value->herramienta->nombre),
								'tiempo_planeacion' => $cantidad_planeacion,
								'tiempo_programacion' => $cantidad_programacion,
								'tiempo_ejecucion' => $cantidad_ejecucion,
								'tiempo_cierre' => $cantidad_cierre,
								// 'aprobado' => $value->aprobado,
								// 'proceso' => $value->proceso,
							];	
						}
					}
				}

				// Obtener frecuencia tarea politica
				$valor_frecuencia_tarea = null;
				foreach($tarea->tareaPolitica->tareaPoliticaFrecuencias AS $frecuencia){
					if($frecuencia->activate == 1){
						$valor_frecuencia_tarea = $frecuencia->frecuencia->valor;
					}
				}

				// Ultima ejecución de la tarea
				$array_ultima_ejecucion = [];
				$cond_tarea = "tarea.id_tarea < ".$tarea->id_tarea." AND tarea.fecha_fin < (SELECT fecha_inicio FROM tarea WHERE tarea.id_tarea = ".$tarea->id_tarea.")";
				$Ultima_ejecucion = Tarea::find()
					->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
					->where("$cond_tarea AND id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo", [":id_tarea_politica" => $tarea->id_tarea_politica, ":id_activo" => $tarea->id_activo])
					->OrderBy('tarea.fecha_fin desc')
					->limit(1)
				->One();
				if($Ultima_ejecucion){
					$array_ultima_ejecucion['fecha_fin'] = $Ultima_ejecucion->fecha_fin;
					$array_ultima_ejecucion['valor_variable'] =  $Ultima_ejecucion->valor_var_actual;
				}

				// print_r($array_empleados);
				$nombre_tarea = trim($tarea->tareaPolitica->tareaTeorica->accion->nombre).' ';
				$nombre_tarea.= ($tarea->tareaPolitica->tareaTeorica->id_parte)?($tarea->tareaPolitica->tareaTeorica->parte->nombre):($tarea->tareaPolitica->tareaTeorica->complemento0->nombre);
				$array_tarea[$tarea->id_tarea] = [
					// Activo
					'activo' => $tarea->activo->codigo,

					'variable_activo' => $nombre_variable,
					'valor_variable_control' => $valor_variable,

					// Tarea Politica
					'tiempo_caracterizacion' => $tarea->tareaPolitica->tareaTeorica->tiempo_ejecucion,
					'tiempo_desplazamiento' => $tarea->tareaPolitica->tareaTeorica->tiempo_desplazamiento,
                    'frecuencia' => $valor_frecuencia_tarea,

					//Tarea OT
					'fecha_final' => $tarea->fecha_fin,
					'fecha_inicio' => $tarea->fecha_inicio,
					'id_variable_control' => $id_var_control,
					'variable_control' => $var_control,					
					'valor_var_actual' => $valor_var_actual,
					'sintoma' => $tarea->sintoma->nombre,
					'zona_maquina' => $tarea->zonaMaquina->nombre,
					'prioridad' => $tarea->prioridad->nombre,
					'causa_basica' => $tarea->causaBasica->nombre,
					'causa_inmediata' => $tarea->id_causa_inmediata?$tarea->id_causa_inmediata.'=>'.$tarea->causaInmediata->nombre:null,
					'nombre_tarea' => $nombre_tarea,
					'estado_tarea' => $nombre_estado,
					'observacion' => $tarea->observacion,
					'codigo_variable_control' => $cod_var_control,
					'ultima_ejecucion' => $array_ultima_ejecucion,
					'empleados' => $array_empleados,
					'partes' => $array_partes,
					'herramientas' => $array_herramientas,

					// 'paradas_tarea' => $value2->paradas_tarea,
					// 'plan_trabajo' => $value2->plan_trabajo,
				];
			}

			$array_general_empleado = [];
			$array_general_parte = [];
			$array_general_herramientas = [];

			// echo "<pre>";
			// print_r($array_tarea);
			// die;

			$vista = '';
			if(Yii::$app->request->get('modulo') == 'planeacion'){
				$vista = 'ListaTareasOrdenTrabajoPlaneacionMasivo';

				// Consulta general empleados
				$empleados = (new Consultas)->Empleadoscargo();
				foreach ($empleados as $key => $value) {
					$array_general_empleado[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
				}

				// Consulta general partes
				$Partes = Parte::find()
					->select('id_parte, referencia_principal, nombre')
					->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
				->All();
				if($Partes){
					foreach ($Partes as $key => $value) {
						foreach ($value->parteMarcas AS $key1 => $parteMarcas) {
							$array_general_parte[$parteMarcas->id_parte_marca] = trim($value->referencia_principal).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
						}
					}
				}

				// Consulta general herramientas
				$herramientas = Herramienta::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				foreach ($herramientas as $key => $value) {
					$array_general_herramientas[$value['id_herramienta']] = trim($value['nombre']);
				}
			}

			if(Yii::$app->request->get('modulo') == 'cierre'){
				$vista = 'ListaTareasOrdenTrabajoCierreMasivo';
			}

            return $this->renderAjax($vista, [
                'id_orden_trabajo' => $id_orden_trabajo,
                'array_tarea' => $array_tarea,
                'permisos' => Yii::$app->request->get('permisos'),
				'proceso' => Yii::$app->request->get('modulo'),
				'lista_general_empleados' => $array_general_empleado,
				'lista_general_partes' => $array_general_parte,
				'lista_general_herramientas' => $array_general_herramientas,
            ]);
			return json_encode(array('success' => 1, 'msg' => $msg));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
	}

    /**
    * Metodo para cierra tareas asociadas a orden de trabajo en el proceso gestion mantenimiento (cierre).
    **/
    public function actionCierremultipletareasotrrhh(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			date_default_timezone_set('America/Bogota');
			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post('id_tarea')){
				foreach(json_decode(Yii::$app->request->post('array_variables')) AS $var){
					$data_variable = explode('=>',$var);
					$array_data_variables [trim(str_replace('id_variable_control_','',$data_variable[0]))] = trim(str_replace(',','',$data_variable[1]));
				}

				$orden_cerrada = 'N';
				foreach(json_decode(Yii::$app->request->post('id_tarea')) AS $data){
					// echo "<pre>";print_r(str_replace('CheckboxTarea-', '', $data));
					$idtarea = str_replace('CheckboxTarea-', '', $data);

					$Tarea = Tarea::find()
						->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => str_replace('CheckboxTarea-', '', $data), ":activate" => 1])
					->One();
					// echo "->";print_r($Tarea);die;
					// echo "->";print_r($Tarea->tareaPolitica->id_tarea_teorica);
					
					$fecha_inicio = $Tarea->fecha_inicio;
					$fecha_final = $Tarea->fecha_fin;

					// validar fecha fin de la tarea
					$interval = date_diff(date_create($fecha_final), date_create(date ('Y-m-d H:i:s')));
					$dif_dias = $interval->format('%R%a');
					if($dif_dias < 0){
						return json_encode(array('success' => 0, 'msg' => 'La fecha inicio dada <em>'.$fecha_inicio.'</em> para la tarea <u><em>'.($Tarea->tareaPolitica->tareaTeorica->accion->nombre.' '.($Tarea->tareaPolitica->tareaTeorica->id_parte?TRIM($Tarea->tareaPolitica->tareaTeorica->parte->nombre):TRIM($Tarea->tareaPolitica->tareaTeorica->complemento0->nombre))).'</em></u> es mayor que hoy.'));
						exit();
					}

					if(!$Tarea->id_variable_control){
						foreach($Tarea->tareaPolitica->tareaPoliticaFrecuencias AS $data1){
							if($data1->activate == 1){
								$VariableControl = VariableControl::findOne(['id_sistema_medida' => $data1->frecuencia->id_sistema_medida]);
								$id_variable_control = $VariableControl->id_variable_control;
							}
						}

						if($Tarea->tareaPolitica->id_variable_control){
							$id_variable_control = $Tarea->tareaPolitica->variableControl->id_variable_control;
						}
					}else{
						$id_variable_control = $Tarea->id_variable_control;
					}
					$valor_var_actual = $array_data_variables[$id_variable_control]?$array_data_variables[$id_variable_control]:$Tarea->valor_var_actual;

					// echo "->".$fecha_inicio.' '.$fecha_final."<br>\n";

					$valorVarCtrl = (new Consultas)->variablesVehiculosEmpresa(null, null, $Tarea->id_activo)[$Tarea->id_activo][$Tarea->id_variable_control];
					// echo "<pre>";print_r($valorVarCtrl);
					// valor variable no puede ser mayor al maximo permitido
					if($valorVarCtrl['ValorMax'] < $valor_var_actual){
						return json_encode(array('success' => 0, 'msg' => 'El valor dado a la variable <em>'.$Tarea->tareaPolitica->variableControl->nombre.'</em> para la tarea, es mayor al máximo permitido <em>('.$valorVarCtrl['ValorMax'].')</em>.'));
						exit();
					}

					// valor variable digitada no puede ser menor a la última ejecución
					// Ultima ejecución de la tarea
					$array_ultima_ejecucion = [];
					$cond_tarea = "tarea.id_tarea < $idtarea AND tarea.fecha_fin < (SELECT fecha_inicio FROM tarea WHERE tarea.id_tarea = $idtarea)";
					$Ultima_ejecucion = Tarea::find()
						->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
						->where("$cond_tarea AND id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo AND id_zona_maquina=:id_zona_maquina", [":id_tarea_politica" => $Tarea->id_tarea_politica, ":id_activo" => $Tarea->id_activo, ":id_zona_maquina" => $Tarea->id_zona_maquina])
						->OrderBy('tarea.fecha_fin desc')
						->limit(1)
					->One();
					$valor_variable_ultima_ejecucion = 0;
					if($Ultima_ejecucion){
						$fecha_ultima_ejecucion = $Ultima_ejecucion->fecha_fin;
						$valor_variable_ultima_ejecucion =  $Ultima_ejecucion->valor_var_actual;
					}

					// valor variable digitada no puede ser menor a la última ejecución
					if($valor_variable_ultima_ejecucion > $valor_var_actual){
						return json_encode(array('success' => 0, 'msg' => 'El valor dado a la variable <em>'.$Tarea->tareaPolitica->variableControl->nombre.'</em> para la tarea, es menor a la última ejecución <em>('.$valor_variable_ultima_ejecucion.')</em>.'));
						exit();
					}

					// fecha digitada no puede ser menor a la última ejecución
					$interval = date_diff(date_create($Tarea->fecha_inicio), date_create($fecha_ultima_ejecucion));
					$dif_dias = $interval->format('%R%a');
					if($dif_dias < 0){
						$array_errores_archivo[] = 'La fecha fin dada <em class = "text-danger"><u>'.$Tarea->fecha_inicio.'</u></em> para la tarea, es menor a la última ejecución <em>('.$fecha_ultima_ejecucion.')</em>.';
					}

					// valor variable no puede ser menor al mínimo permitido
					if($valorVarCtrl['ValorMin'] > $valor_var_actual){
						return json_encode(array('success' => 0, 'msg' => 'El valor dado a la variable <em>'.$Tarea->tareaPolitica->variableControl->nombre.'</em> para la tarea, es menor al minímo permitido <em>('.$valorVarCtrl['ValorMax'].')</em>.'));
						exit();
					}

					$descripcion = 'Se genera en proceso '.Yii::$app->request->post('proceso');
					$resp = $this->cambioEstadoTarea($Tarea->id_tarea, $fecha_inicio, $fecha_final, Yii::$app->params['estado_cierre'], $descripcion);
					if($resp){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => $resp));exit;
					}
					$mensaje_estado = '<label>La tarea está en estado '.Yii::$app->request->post('proceso').'</label>';

					// Obtener empleados activos
					$var_array_empleados = TareaEmpleado::find()
						->where('id_tarea=:id_tarea AND activate=:activate', [':id_tarea' => $Tarea->id_tarea, ':activate' => 1])
					->all();

					// Inactivar empleados existentes
					$TareaEmpleado = TareaEmpleado::updateAll(['activate' => 0], "id_tarea = ".$Tarea->id_tarea);
					// Agregar empleados
					if($var_array_empleados){
						// echo "<pre>";print_r($var_array_empleados);die;
						foreach($var_array_empleados AS $value){

							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$tiempo_cierre = $value->tiempo_planeacion;
							}
							if(Yii::$app->request->post('proceso') == 'programacion'){
								$tiempo_cierre = $value->tiempo_programacion;
							}
							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$tiempo_cierre = $value->tiempo_ejecucion;
							}
							if(Yii::$app->request->post('proceso') == 'cierre'){
								$tiempo_cierre = $value->tiempo_planeacion;
							}

							$asignacion = new TareaEmpleado;
							$asignacion->id_tarea = $Tarea->id_tarea;
							$asignacion->id_empleado = $value->id_empleado;
							$asignacion->tiempo_planeacion = $value->tiempo_planeacion;
							$asignacion->tiempo_programacion = $value->tiempo_programacion;
							$asignacion->tiempo_ejecucion = $value->tiempo_ejecucion;
							$asignacion->tiempo_cierre = $tiempo_cierre;
							$asignacion->activate = 1;
							$asignacion->aprobado = $value->aprobado;
							$asignacion->proceso = Yii::$app->request->post('proceso');
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							$asignacion->emp_item_infomante = $value->emp_item_infomante;
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el empleado en la tarea : " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el empleado en la tarea.</label>'));exit;
							}
						}
					}
	
					// Actualizar plan de mantenimiento
					$resp = $this->actionActualizarplanmanto($Tarea->id_tarea_politica, $Tarea->id_activo, $valor_var_actual, $id_variable_control, $Tarea->fecha_fin, $Tarea->id_tarea, $transaction);				
					if(json_decode($resp)->success == 0){
						return json_encode(array('success' => 0, 'msg' => $resp));exit;
					}

					// actualizar variable de control
					Tarea::updateAll([
						'valor_var_actual' => $valor_var_actual,
					], 'id_tarea = '.str_replace('CheckboxTarea-', '', $data));

					//Consultar cantidad total tareas de la orden de trabajo
					$total_tareas = Tarea::find()
						->select('id_tarea')
						->where('id_orden_trabajo = '.Yii::$app->request->post('id_orden_trabajo'))
						->andWhere(['activate' => 1])
					->count();

					//Consultar cantidad total tareas de la orden de trabajo que estan en el estado cerrado
					$total_tareas_estado = TareaEstado::find()
						->select('tarea_estado.id_tarea')
						->innerJoin('tarea', 'tarea_estado.id_tarea = tarea.id_tarea')
						->where('tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
						->andWhere(['tarea_estado.activate' => 1])
						->andWhere(['tarea.id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo')])
					->count();

					if($total_tareas == $total_tareas_estado){
						$orden_cerrada = 'S';
						//-------------------CERRAR ORDEN DE TRABAJO
						$var_fecha_inicio = Tarea::find()
							->select('fecha_inicio')
							->andWhere(['id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo')])
						->min('fecha_inicio');

						$var_fecha_fin = Tarea::find()
							->select('fecha_inicio')
							->andWhere(['id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo')])
						->max('fecha_inicio');

						$resp = $this->actionCerrarOT(Yii::$app->request->post('id_orden_trabajo'), $var_fecha_inicio, $var_fecha_fin, null, null, $transaction);
						if(json_decode($resp)->success == 0){
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => json_decode($resp)->msg));exit;
						}
						$mensaje_estado = json_decode($resp)->msg;
					}

					$estado_ot =  Yii::$app->params['estado'][Yii::$app->request->post('proceso')];
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => $mensaje_estado));
			}else{
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => "No se ha enviado información de las tareas para cerrar."));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
	}

    /**
    * Metodo para cerrar una orden de trabajo en el proceso gestion mantenimiento (cierre).
    **/
	private function actionCerrarOT($id_orden_trabajo = null, $fini, $ffin, $id_variable_control = null, $valor_variable_control = null, &$transaction){
        try {
			// echo "<pre>";
			// print_r($id_orden_trabajo);
			// die;
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			if($id_orden_trabajo){
				//Se cierre solicitud de trabajo
				SolicitudTrabajoEstado::updateAll(['activate' => 0], 'id_solicitud_trabajo = '.$id_orden_trabajo);
				$SolicitudTrabajoEstado = new SolicitudTrabajoEstado();
				$SolicitudTrabajoEstado->id_solicitud_trabajo = $id_orden_trabajo;
				$SolicitudTrabajoEstado->id_estado = Yii::$app->params['estado_cierre'];
				$SolicitudTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
				$SolicitudTrabajoEstado->activate = '1';
				$SolicitudTrabajoEstado->usuario_id = Yii::$app->user->id;
				if(!$SolicitudTrabajoEstado->save()){
					Yii::error("No se pudo cerrar SolicitudTrabajo: " . print_r($SolicitudTrabajoEstado->getErrors(), true), "error", "application.controller.VehiculoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => 'No se pudo cerrar Solicitud de Trabajo'));exit;
				}	

				// Se cierra orden de trabajo
				$resp = $this->cambioEstadoOT($id_orden_trabajo, $fini, $ffin, $id_variable_control, $valor_variable_control, Yii::$app->params['estado_cierre'], 'Se genera en proceso cierre');
				if($resp){
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => $resp));exit;
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió orden de trabajo para cerrar</label>'));
			}
			return json_encode(array('success' => 1, 'msg' => '<label>La orden de trabajo se cerro correctamente</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.VehiculoController");
        }
	}

    //-------------------------------------------------------------------------CONTROLADORES EDICION CIERRE ORDEN TRABAJO
	/**
	* Formulario busqueda avanzada ordenes de trabajo cerradas
	* Se usa en ot cerradas
	**/ 
	public function actionEdicionotcerradarrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();
			$permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
			if(!isset($permisos)){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			/*
				$Tarea = TareaPolitica::find()
					->innerJoinWith('tareaTeorica', 'tareaTeorica.id_tarea_teorica = TareaPolitica.id_tarea_teorica')
					->andWhere(['tarea_politica.activate' => 1])
					->andWhere(array('in', 'tarea_politica.id_politica', array(1, 3)))
					->andWhere(['tarea_teorica.activate' => 1])
				 ->all();
				$array_tareas = [];$acciones[] = '';
				foreach ($Tarea as $key => $value) {
					$array_tareas[$value['attributes']['id_tarea_politica']] = $value['tareaTeorica']['attributes']['complemento'];
				}

				$Prioridad = Prioridad::find()
					->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_prioridad = [];
				foreach ($Prioridad as $key => $value) {
					$array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
				}

				$Sintoma = Sintoma::find()
					->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
					->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 2])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_sintoma = [];
				foreach ($Sintoma as $key => $value) {
					$array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['nombre'];
				}

				$CausaBasica = CausaBasica::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_causabasica = [];
				foreach ($CausaBasica as $key => $value) {
					$array_causabasica[$value['attributes']['id_causa_basica']] = $value['attributes']['nombre'];
				}

				$ZonaMaquina = ZonaMaquina::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_zonamaquina = [];
				foreach ($ZonaMaquina as $key => $value) {
					$array_zonamaquina[$value['attributes']['id_zona_maquina']] = $value['attributes']['nombre'];
				}

				$Oficio = Oficio::find()
					->innerJoin('empleado_oficio', 'empleado_oficio.id_oficio = oficio.id_oficio')
					->innerJoin('empleado', 'empleado.id_empleado = empleado_oficio.id_empleado')
					->where("oficio.activate=:activate AND empleado.activate=:activate AND empleado.id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
					->orderBy(['oficio.nombre' => SORT_ASC])
				->All();
				$array_oficio = [];    
				foreach ($Oficio as $key => $value) {
					$array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
				}
			*/

            $Estado = Estado::find()
				// ->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Cierre']).")", [":activate" => 1])
				->where("activate=:activate AND id_estado=:id_estado", [":activate" => 1, ":id_estado" => Yii::$app->params['estado_cierre']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                ->innerJoin('cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND cargo.responsable_ejecucion = 1 AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre, apellido')
            ->all(); 
            $array_responsables = [];
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
            }

            return $this->render('Busqueda_ordenes_trabajo_cerradas', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
                'array_estado' => $array_estado,
                'array_responsables' => $array_responsables,
                'array_oficio' => $array_oficio,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario lista las ordenes de trabajo
	* Se usa en cierre de ordenes de trabajo
	**/
    public function actionListadordenestrabajocerradarrhh(){
        ini_set('max_execution_time', 300); //300 seconds = 5 minutes
		// ini_set('memory_limit', '-1');
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_cerrada_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			Yii::$app->session["humano-editarordencerrada-id_tarea-".Yii::$app->user->identity->id_usuario] = '-1';

			$parametros_busqueda = isset($_SESSION['humano-param_busqueda_cerrada_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_cerrada_'.Yii::$app->user->identity->id_usuario]:null;

			// // Se quita la condicion porque puede haber una tarea que se cambio de proceso despues de estar en un ot
			// if(!isset($parametros_busqueda) || empty($parametros_busqueda)){
				// $parametros_busqueda = [];
			// }
			// $parametros_busqueda['id_clasificacion'] = Yii::$app->params['id_area_gestion_rrhh'];
			return $this->render('ListaOrdenesCerradas', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                // 'controller' => Yii::$app->controller->id, 
                'items' => (new Consultas)->lista_ordenes_trabajo_cierre($parametros_busqueda, Yii::$app->params['id_area_gestion_rrhh']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRepnovedadesrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elemento
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[1])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $objetos = new FuncionesController();
            $resp_importacion_api_firebase[] = $objetos->importar_revisiones_preoperacionales_firestore();
			$resp_importacion_api_firebase[] = $objetos->importar_solicitud_novedades_firestore();

			// Lista para cargar select modo deteccion
             $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate AND uso=:uso", [":activate" => 1, ":id_area" => Yii::$app->params['id_area_gestion_rrhh'], "uso" => Yii::$app->params['uso_modo_deteccion']['REPORTE NOVEDAD']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value->id_modo_deteccion] = $value->nombre;
            }
 
            return $this->render('Busqueda_reporte_novedades', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'resp_importacion_api_firebase'=> $resp_importacion_api_firebase,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
				'array_estado_novedad' => [Yii::$app->params['estado_novedad']['Sin gestionar']=>Yii::$app->params['estado_novedad']['Sin gestionar'], Yii::$app->params['estado_novedad']['Gestionadas'] => Yii::$app->params['estado_novedad']['Gestionadas']],
				'array_modo_deteccion' => $array_mododeteccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionListarepnovedadesrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elemento
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[1])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

			// Lista para cargar select novedad
            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
            }

			if(Yii::$app->request->post('fecha_inicio') || Yii::$app->request->post('id_alistamiento')){
				$parametros_busqueda = Yii::$app->request->post();
                $_SESSION['param_busqueda_reporte_novedades_'.Yii::$app->user->identity->id_usuario] = $parametros_busqueda;
			}else{
				$parametros_busqueda = $_SESSION['param_busqueda_reporte_novedades_'.Yii::$app->user->identity->id_usuario];
			}

            // $searchModel = new EmpleadoSearch();
            // $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('ReporteNovedades', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'items' => (new AlistamientoSearch)->QueryAlistamiento(null, 'manto',null, Yii::$app->params['id_area_gestion_rrhh'], $parametros_busqueda),
				'permisos' => $permisos,
				'array_sintoma' => $array_sintoma,
				
				'parametros_busqueda' => json_encode($parametros_busqueda),
				
				
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCreartareanovedadrrhh(){
        $this->eliminarSessionesUsuario();
		$data = json_decode(Yii::$app->request->post('model'));

		// echo "<pre>";print_r($data);die;

        if($data->id_alistamiento){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Tarea = TareaPolitica::find()
                ->innerJoinWith('tareaTeorica', 'tareaTeorica.id_tarea_teorica = TareaPolitica.id_tarea_teorica')
                ->Where('tarea_politica.tarea_politica_padre_id = 1 OR tarea_politica.tarea_politica_padre_id IS NULL')
                ->andWhere(['tarea_politica.activate' => 1])
                ->andWhere(array('in', 'tarea_politica.id_politica', array(1, 3)))
                ->andWhere(['tarea_teorica.activate' => 1])
            ->all();
            $array_tareas = [];$acciones[] = '';
            foreach ($Tarea as $key => $value) {
                $complemento = strtoupper($value['tareaTeorica']['attributes']['complemento']);
                $complemento = substr($complemento, strpos($complemento, " "));
                $array_tareas[$value['tareaTeorica']['attributes']['id_accion']][$value['attributes']['id_tarea_politica']] = $complemento;
                $acciones[$value['tareaTeorica']['attributes']['id_accion']] = $value['tareaTeorica']['attributes']['id_accion'];
            }

            $Accion = Accion::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_acciones = [];
            foreach ($Accion as $key => $value) {
                if(in_array($value['attributes']['id_accion'], $acciones))
                    $array_acciones[$value['attributes']['id_accion']] = strtoupper($value['attributes']['nombre']);
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'Ot'])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":uso" => 2])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_sintoma = [];
            foreach ($Sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['nombre'];
            }

            $CausaBasica = CausaBasica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_causabasica = [];
            foreach ($CausaBasica as $key => $value) {
                $array_causabasica[$value['attributes']['id_causa_basica']] = $value['attributes']['nombre'];
            }

            $ZonaMaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_zonamaquina = [];
            foreach ($ZonaMaquina as $key => $value) {
                $array_zonamaquina[$value['attributes']['id_zona_maquina']] = $value['attributes']['nombre'];
            }

            $Responsable = Empleado::find()
                ->innerJoin('empleado_cargo', 'empleado.id_empleado = empleado_cargo.id_empleado')
                ->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_rrhh'])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['cargo.responsable_ejecucion' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
            ->all();
            $array_responsables = [];    
            foreach ($Responsable as $key => $value) {
                $array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
            }

            $documentos = Documento::find()
                ->select('nombre, documento.id_alistamiento')
                ->where("id_alistamiento=:id_alistamiento", [":id_alistamiento" =>  $data->id_alistamiento])
            ->All();
            foreach ($documentos as $value) {
                $array_documentos[$value['id_alistamiento']][] = $value['nombre'];
            }

            $soportes = SoporteAlistamiento::find()
                ->select('nombre, id_alistamiento')
                ->where("id_alistamiento=:id_alistamiento", [":id_alistamiento" =>  $data->id_alistamiento])
            ->All();
            foreach ($soportes as $value) {
                $array_soportes[$value['id_alistamiento']][] = $value['nombre'];
            }

			$lista_activos = (new consultas)->vehiculosEmpresa('EMPLEADO'); // echo "<pre>";print_r($lista_activos);die;

			$Activo = Activo::findOne($data->id_activo); // echo "<pre>";print_r($Activo->attributes);
			// echo "<pre>";print_r((new consultas)->hijosNodo('ACTIVO', $Activo->attributes['id_estructura_arbol']));
			$hijos_estructura_activo_seleccionado = explode(',', (new consultas)->hijosNodo('ACTIVO', $Activo->attributes['id_estructura_arbol'])['ids']);
			foreach($hijos_estructura_activo_seleccionado AS $key => $idestructurahijo){
				$hijos_activo_seleccionado[] = Activo::findOne(['id_estructura_arbol' => $idestructurahijo])->attributes['id_activo'];
			}

			// $lista_activos_new = [];
			// foreach($lista_activos AS $id => $clases){
				// foreach($clases AS $nomclase => $activos){
					// if(is_array($activos)){
						// foreach($activos AS $idactivo => $dataActivo){
							// foreach($hijos_activo_seleccionado AS $key => $idhijo){
								// if($idactivo  == $idhijo){
									// $lista_activos_new[$id][$nomclase][$idactivo] =  $dataActivo;
									// $lista_activos_new[$id]['nombre'] = $nomclase;
								// }
							// }
						// }
						
					// }
				// }
			// }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            $Subproceso = Subproceso::find()
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_subproceso = [];
            foreach ($Subproceso as $key => $value) {
                $array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
            }

			return $this->render('CreacionTarea', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', Yii::$app->request->post('model')['id_activo']),
                'vehiculos_empresa' => $lista_activos,
                'id_activo' =>  isset($data->id_activo)?$data->id_activo:null,
                'array_acciones' => $array_acciones,
                'array_tareas' => $array_tareas,
                'array_sintoma' => $array_sintoma,
                'array_causabasica' => $array_causabasica,
                'array_zonamaquina' => $array_zonamaquina,
                'array_prioridad' => $array_prioridad,
				'array_mododeteccion' => $array_mododeteccion,
                'array_responsables' => $array_responsables,
				'array_subproceso' => $array_subproceso,
                'datos' => json_decode(json_encode($data), true),
                'permisos' => $permisos,
                'novedad' => $data->novedad,
                'observaciones' => $data->observaciones,
                'id_alistamiento' => $data->id_alistamiento,
                'tipo_alistamiento' => $data->tipo,
                'documentos' => isset($array_documentos)?$array_documentos:null,
                'soportes' => isset($array_soportes)?$array_soportes:null,
            ]);
        }else{
			return $this->redirect(["vehiculo/repnovedades"]);
		}
    }

    public function actionEdicionnovedadrrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
				if(!TRIM(Yii::$app->request->post('novedad'))){
					return json_encode(array('success' => 0, 'msg' => '<em>error! se debe digitar la novedad</em>'));
				}

                $transaction = Yii::$app->db->beginTransaction();

                HistorialCambiosAlistamiento::updateAll([
					'activate' => 0,
				], 'id_alistamiento = '.Yii::$app->request->post('id_alistamiento'));

				$data_alistamiento = Alistamiento::findOne([Yii::$app->request->post('id_alistamiento')]);

				$novedad = $data_alistamiento->novedad;
				$observacion = $data_alistamiento->instruccion_recibida;
                $model = new HistorialCambiosAlistamiento();
                $model->id_alistamiento = Yii::$app->request->post('id_alistamiento');
                $model->novedad_old = $novedad;
                $model->novedad_new = Yii::$app->request->post('novedad');
				$model->observacion_old = $observacion;
                $model->observacion_new = Yii::$app->request->post('observaciones');
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d H:i:s');
                $model->activate = 1;
                if(!$model->save()){
                    Yii::error("No se pudo guardar la auditoria de la revision: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                    $transaction->rollback();
                    return json_encode(array('success' => 0, 'msg' => 'Error al insertar el historial del cambio en la novedad.'));
                    exit;
                }

                Alistamiento::updateAll([
					'novedad' => Yii::$app->request->post('novedad'),
					'instruccion_recibida' => Yii::$app->request->post('observaciones'),
				], 'id_alistamiento = '.Yii::$app->request->post('id_alistamiento'));

				$transaction->commit();
                return json_encode(array('success' => 1, 'msg' => '<label>La novedad guardada correctamente.</label>'));
            }else{
				return json_encode(array('success' => 0, 'msg' => 'Error al insertar el historial del cambio en la novedad.'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        } 
    }

    public function actionDescartarnovedadrrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
                Alistamiento::updateAll([
					'descartada' => 1,
					'usuario_descarta' => Yii::$app->user->id,
					'motivo_descarte' => Yii::$app->request->post('motivo'),
					'notas_descarte' => Yii::$app->request->post('notas_descarte'),
					'fecha_descarte' => date('Y-m-d H:i:s'),
				], 'id_alistamiento = '.Yii::$app->request->post('id_alistamiento'));
                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => '<label>Novedad descartada correctamente</label>'));                
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        } 
    }

    /**
    * Metodo para cerrar orden de trabajo definitivamente en el proceso gestion mantenimiento (ot cerrada).
    **/
    public function actionCierredefinitivootrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());die;
			date_default_timezone_set('America/Bogota');
			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post('id_orden_trabajo')){

				$OrdenTrabajo = OrdenTrabajo::findOne(Yii::$app->request->post('id_orden_trabajo'));
				if($OrdenTrabajo->cierre_definitivo == 1){
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => "<label>La orden de trabajo ya fue cerrada definitivamente anteriormente.<label>"));
				}

				// actualizar variable de control
				OrdenTrabajo::updateAll([
					'cierre_definitivo' => 1,
				], 'id_orden_trabajo = '.Yii::$app->request->post('id_orden_trabajo'));

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => "<label>La orden de trabajo fue cerrada definitivamente.</label>"));
			}else{
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => "No se ha enviado orden de trabajo para cierre definitivo."));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.VehiculoController");
        }
	}

 	/**
	* Se agrega observacion a tarea
	* Se usa en consulta de tareas a los activos
	**/
    public function actionObservaciontarearrhh(){
        try {
			// echo "<pre>";print_r( Yii::$app->request->get());
			// die('eeeeee');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$Tarea = ObservacionTarea::find()
				->andWhere(['=', 'id_tarea', Yii::$app->request->get('model')['id_tarea']])
				->andWhere(['=', 'activate', 1])
				->orderBy(['fecha_creacion' => SORT_ASC])
			->All();
			$array_historial = [];
			foreach ($Tarea as $key => $data) {
				$data_empleado = UsuarioEmpleado::findOne(['id' => $data['usuario_id']])->empleado;
				$array_historial[] = [
					'observacion' => $data['observacion'],
					'fecha_creacion' => $data['fecha_creacion'],
					'usuario' => trim($data_empleado['nombre']).' '.trim($data_empleado['apellido']),
				];
			}

            return $this->renderAjax('ObservacionTarea', [   
                'datos' => Yii::$app->request->get('model'),
				'array_historial' => $array_historial,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

 	/**
	* Se guardar observacion a tarea
	* Se usa en consulta de tareas a los activos
	**/
    public function actionGuardarobservaciontarearrhh(){
        try {
			// // echo "<pre>";print_r( Yii::$app->request->post());
			// // die('eeeeee');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$transaction = Yii::$app->db->beginTransaction();
            if(Yii::$app->request->post()){
				$ObservacionTarea = new ObservacionTarea();
				$ObservacionTarea->id_tarea = trim(Yii::$app->request->post('id_tarea'));
				$ObservacionTarea->observacion = trim(Yii::$app->request->post('observacion'));
				$ObservacionTarea->usuario_id = Yii::$app->user->id;
				$ObservacionTarea->fecha_creacion = date('Y-m-d H:i:s');
				$ObservacionTarea->activate = '1';
				if(!$ObservacionTarea->save()){
					Yii::error("No se pudo crear la ObservacionTarea: " . print_r($ObservacionTarea->getErrors(), true), "error", "application.controller.VehiculoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la observación</label>'));exit;
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se guardo la observación correctamente.</label>'));
            }
			return json_encode(array('success' => 0, 'msg' => '<label>No hay observación que guardar.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo para actualizar plan de mantenimiento cerrar una tarea en el proceso gestion mantenimiento (cierre).
    **/
	public function actionActualizarplanmanto($id_tarea_politica, $id_activo, $valor_variable, $id_variable, $fecha_fin, $id_tarea, &$transaction){
        try {
			date_default_timezone_set('America/Bogota');
			// Buscar plan manto activo de la tarea 
			$PlanManto = PlanManto::find()
				->innerjoin('tarea_politica', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica AND tarea_politica.activate = 1')
				->innerjoin('tarea_teorica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica AND tarea_teorica.activate = 1')
				->where("plan_trabajo.activate=:activate AND plan_trabajo.id_activo=:id_activo AND plan_trabajo.id_tarea_politica=:id_tarea_politica", [":activate" => 1, ":id_activo" => $id_activo, ':id_tarea_politica' => $id_tarea_politica])
				// ->where("plan_trabajo.activate=:activate AND plan_trabajo.id_activo=:id_activo AND plan_trabajo.id_tarea_politica=:id_tarea_politica AND tarea_politica.id_politica<>:id_politica", [":activate" => 1, ":id_activo" => $id_activo, ':id_tarea_politica' => $id_tarea_politica, ":id_politica" => 3])
			->One();
			if($PlanManto){
				$valor_frecuencia_tarea = 0;
				foreach($PlanManto->tareaPolitica->tareaPoliticaFrecuencias AS $frecuencia){
					if($frecuencia->activate == 1){
						$valor_frecuencia_tarea = $frecuencia->frecuencia->valor;
					}
				}

				$model = new PlanManto();
				$model->valor_variable = (float)(str_replace(',','',$valor_variable)+$valor_frecuencia_tarea);
				$model->fecha_inicio = $PlanManto->fecha_inicio;
				$model->fecha_final = $PlanManto->fecha_final;
				$model->usuario_id = Yii::$app->user->id;
				$model->fecha_creacion = date('Y-m-d H:i:s');
				$model->activate = 1;
				$model->id_activo = $PlanManto->id_activo;
				$model->id_tarea_politica = $PlanManto->id_tarea_politica;
				$model->f_ultima_ejecucion = null;
				$model->nombre = $PlanManto->nombre;
				if(!$model->save()){
					Yii::error("Error al actualizar el valor de la variable en el programa de mantenimiento " . print_r($model->getErrors(), true), "error", "application.controller.PlanMantoController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'Error al actualizar el valor de la variable en el programa de mantenimiento'));
					exit;
				}

				if(!$valor_frecuencia_tarea){
					echo json_encode(array('success' => 0, 'msg' => '<label>La tarea no tiene frecuencia para recalcular en plan.</label>'));
					exit();
				}

				// Inactivar registro plan de mantenimiento anterior
				PlanManto::updateAll(['activate' => 0], 'id_activo = '.$id_activo.' AND id_tarea_politica = '.$id_tarea_politica.' AND id_plan_trabajo <> '.$model->id_plan_trabajo);


				//Se Reprograma plan ya generado
				$proyeccion = new PlanmantoController($param1 = null, $param2 = null);
				$ied = VariableControlActivo::findOne(['id_activo' => $id_activo, 'id_variable_control' => $id_variable]);
				// echo "<pre>";print_r($ied->attributes['ied_estimado_diario']);

				$array = [];
				$array['fecha_ejecucion'] = $fecha_fin;
				$array['valor_frecuencia'] = $valor_frecuencia_tarea;
				$array['incr_est_diario'] = $ied->attributes['ied_estimado_diario'];
				$array['vlr_var_ejecucion'] = str_replace(',','',$valor_variable);

				// proyectar nuevas fechas del plan
				$data_proyecc = $proyeccion->CronogramaProyeccionPlan($array, $fecha_final = '3000-01-01', $fecha_inicio=$fecha_fin);		
				// echo "<pre>";print_r($data_proyecc);

                $tareas = Tarea::find()
					->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND id_estado NOT IN ('.Yii::$app->params['estado_anulada'].','.Yii::$app->params['estado_cierre'].')')
					->where("id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo AND tarea.id_tarea >:id_tarea AND tarea.activate = 1", [":id_tarea_politica" => $id_tarea_politica, 'id_tarea' => $id_tarea, 'id_activo' => $id_activo])
				->All();
				// echo "<pre>";print_r($tareas);
				$proy = 1;
				foreach($tareas AS $data_tarea){
					// echo "\n<br>nueva progr tarea = ". $data_tarea->id_tarea.' fecha '.$data_proyecc[$proy]['fecha_ejecucion'].' variable '.$data_proyecc[$proy]['vlr_actual_var'];
					// echo "<pre>";print_r($data_proyecc[$proy]);
					// echo "<pre>";print_r($data_tarea->id_plan_trabajo);die;
					if($data_tarea->id_plan_trabajo){
						Tarea::updateAll([
								'fecha_inicio' => $data_proyecc[$proy]['fecha_ejecucion'], 
								'fecha_fin' => date('Y-m-d', strtotime ( "+".floor($data_tarea->prioridad->plazo)." days" , strtotime ($data_proyecc[$proy]['fecha_ejecucion']))), 
								'valor_var_actual' => $data_proyecc[$proy]['vlr_actual_var']
							], 
							'id_tarea = '.$data_tarea->id_tarea
						);
						PlanManto::updateAll([
								'fecha_inicio' => $data_proyecc[$proy]['fecha_ejecucion'], 
								'fecha_final' => date('Y-m-d', strtotime ( "+".floor($data_tarea->prioridad->plazo)." days" , strtotime ($data_proyecc[$proy]['fecha_ejecucion']))),
								'valor_variable' => $data_proyecc[$proy]['vlr_actual_var']
							], 
							'id_plan_trabajo = '.$data_tarea->id_plan_trabajo
						);
						$proy++;
					}
				}
			}
            // die('------------------------------actionActualizarplanmanto');
			return json_encode(array('success' => 1, 'msg' => 'plan de mantenimiento actualizado correctamente.'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
	}

	/**
	* Consulta variables control de un activo elegido.
	* Se usa en solicitudes de novedades.
	**/
	public function actionVariablescontrol(){
		try{
			ob_start();
			if(Yii::$app->request->post('id_activo')){
				return json_encode((new consultas)->variablesVehiculosEmpresa(null, null, Yii::$app->request->post('id_activo')));
			}else{
				return json_encode([]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta las novedades reportadas de un activo dado.
	* Se usa en solicitudes de novedades.
	**/
	public function actionRevisarexistencianovedad(){
		try{
			$novedades = Alistamiento::find()
				->leftJoin('tarea','tarea.id_alistamiento = alistamiento.id_alistamiento AND tarea.id_activo = alistamiento.id_activo')
				->Where('alistamiento.id_activo=:id_activo AND TRIM(alistamiento.novedad)=:novedad AND alistamiento.descartada is null AND tarea.id_alistamiento IS NULL AND alistamiento.activate=:activate', [':id_activo' => Yii::$app->request->post('id_activo'), ':novedad' => TRIM(Yii::$app->request->post('novedad')), ':activate' => 1])
			->One();
			$existe = 'N';
			if($novedades){
				$existe = 'S';
			}

			return json_encode($existe);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta lista novedades reportadas de un activo elegido.
	* Se usa en solicitudes de novedades.
	**/
	public function actionListadoreportesnovedades(){
		try{
			ob_start();
			if(Yii::$app->request->post('id_activo')){
				return json_encode((new AlistamientoSearch)->QueryAlistamiento(null, 'manto', Yii::$app->request->post('id_activo'), Yii::$app->params['id_area_gestion_rrhh'])); 
				// return json_encode((new AlistamientoSearch)->QueryAlistamientoActivos('manto', Yii::$app->request->post('id_activo')));
			}else{
				return json_encode([]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}


    /**
    ** Metodo para guardar información asociada a orden de trabajo en el proceso gestion mantenimiento (planeación, programación, ejecución, cierre).
	** parametro viene de control de activos $array_data
    **/
    public function actionGuardarinformacionotrrhh($array_data = null, $transaction = null){
        try {
			// echo "<pre>";
			if($array_data){
				// echo "actionGuardarinformacionot -> array_data";print_r($array_data);

				$var_fecha_inicio = $array_data['fecha_inicio'];
				$var_fecha_final = $array_data['fecha_final'];
				$var_proceso = $array_data['proceso'];
				$var_bloque = $array_data['bloque'];
				$var_id_variable = $array_data['id_variable'];
				$var_valor_variable = $array_data['valor_variable'];
				$var_idtarea = $array_data['idtarea'];
				$var_id_orden_trabajo = $array_data['id_orden_trabajo'];
				$var_array_empleados = $array_data['array_empleados'];
				$var_array_partes = $array_data['array_partes'];
				$var_array_herramientas = $array_data['array_herramientas'];
				$var_array_complementaria = $array_data['array_complementaria'];
				$var_array_auditoria = $array_data['array_auditoria'];
				$var_array_auditoria_ot = $array_data['array_auditoria_ot'];
				$var_array_monitoreo = $array_data['array_monitoreo'];
				$var_correo_falta_consumo = '0';
			}else{
				// echo "<pre>app->request->post";print_r(Yii::$app->request->post());

				$var_fecha_inicio = Yii::$app->request->post('fecha_inicio');
				$var_fecha_final = Yii::$app->request->post('fecha_final');
				$var_proceso = Yii::$app->request->post('proceso');
				$var_bloque = Yii::$app->request->post('bloque');
				$var_id_variable = Yii::$app->request->post('id_variable');
				$var_valor_variable = Yii::$app->request->post('valor_variable');
				$var_idtarea = Yii::$app->request->post('idtarea');
				$var_id_orden_trabajo = Yii::$app->request->post('id_orden_trabajo');
				$var_array_empleados = Yii::$app->request->post('array_empleados');
				$var_array_partes = Yii::$app->request->post('array_partes');
				$var_array_herramientas = Yii::$app->request->post('array_herramientas');
				$var_array_complementaria = Yii::$app->request->post('array_complementaria');
				$var_array_auditoria = Yii::$app->request->post('array_auditoria');
				$var_array_auditoria_ot = Yii::$app->request->post('array_auditoria_ot');
				$var_array_monitoreo = Yii::$app->request->post('array_monitoreo');
				$var_correo_falta_consumo = Yii::$app->request->post('correo_falta_consumo');
			}
			// print_r($_FILES);
			// die;

			date_default_timezone_set('America/Bogota');
			if(!$array_data){
				$transaction = Yii::$app->db->beginTransaction();
			}

			$data_fecha_inicio =  explode(' ', $var_fecha_inicio);
			// $fecha_inicio = date('Y-d-m', strtotime($data_fecha_inicio[0]));
			// $hora_inicio = $data_fecha_inicio[1];


			$data_fecha_final =  explode(' ', $var_fecha_final);
			// $fecha_final = date('Y-d-m', strtotime($data_fecha_final[0]));
			// $hora_final = $data_fecha_final[1];

			$orden_cerrada = 'N';
			$OrdenTrabajoEstado = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $var_id_orden_trabajo, 'activate' => 1]);
			// echo "<pre>";print_r($OrdenTrabajoEstado->attributes['id_estado']);
			// die;

			$TareaEstado = TareaEstado::findOne(['id_tarea' => $var_idtarea, 'activate' => 1]);
			// echo "<pre>";print_r($TareaEstado->attributes['id_estado']);
			// die;

			if($var_proceso == 'planeacion'){
				$estado = Yii::$app->params['estado_planeacion'];
				$aprobado = Yii::$app->params['etapas_sistema'][$var_proceso]['aprobacion_recursos'];

				// validar que la ot no haya sido cerrada
				if($OrdenTrabajoEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($OrdenTrabajoEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}

				// validar que la tarea no haya sido cerrada
				if($TareaEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La tarea ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($TareaEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}
			}
			if($var_proceso == 'programacion'){
				$estado = Yii::$app->params['estado_programacion'];
				$aprobado = Yii::$app->params['etapas_sistema'][$var_proceso]['aprobacion_recursos'];

				// validar que la ot no haya sido cerrada
				if($OrdenTrabajoEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($OrdenTrabajoEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}

				// validar que la tarea no haya sido cerrada
				if($TareaEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La tarea ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($TareaEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}
			}
			if($var_proceso == 'ejecucion'){
				$estado = Yii::$app->params['estado_ejecucion'];
				// Estado recurso aprobado dependiendo de la etapa del proceso o permiso aprobacion.
				if($permisos[15]){
					$aprobado = Yii::$app->params['etapas_sistema'][$var_proceso]['aprobacion_recursos'];
				}

				// validar que la ot no haya sido cerrada
				if($OrdenTrabajoEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($OrdenTrabajoEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}

				// validar que la tarea no haya sido cerrada
				if($TareaEstado->attributes['id_estado'] == Yii::$app->params["estado_cierre"]){
					return json_encode(array('success' => 0, 'msg' => '<label>La tarea ya fue cerrada por el usuario <em>'.(new Consultas)->usuarioCreador($TareaEstado->attributes['usuario_id'])['usuario'].'</em></label>'));
					exit();
				}
			}
			if($var_proceso == 'cierre'){
				$estado = Yii::$app->params['estado_cierre'];
				$aprobado = Yii::$app->params['etapas_sistema'][$var_proceso]['aprobacion_recursos'];

				// validar fecha fin de la tarea
				$interval = date_diff(date_create($var_fecha_final), date_create(date ('Y-m-d H:i:s')));
				$dif_dias = $interval->format('%R%a');
				if($dif_dias < 0){
					return json_encode(array('success' => 0, 'msg' => '<label>La fecha fin dada <em class = "text-danger">'.$var_fecha_final.'</em> para la tarea, es mayor que hoy.</label>'));
					exit();
				}
			}
			$observacion = 'Se genera en proceso '.$var_proceso;

			if($var_bloque == 'TAREA'){
				$Tarea = Tarea::find()
					->where("activate=:activate AND id_tarea=:id_tarea", [":activate" => 1, "id_tarea" => $var_idtarea])
				->One();
				// echo "<pre>";print_r($Tarea);

				Tarea::updateAll([
					'fecha_inicio' => $var_fecha_inicio,
					'fecha_fin' => $var_fecha_final,
					'id_variable_control' => $var_id_variable,
					'valor_var_actual' => str_replace(',','',$var_valor_variable),
				], 'id_tarea = '.$var_idtarea);

				// Agregar nuevo estado tarea
				$resp = $this->cambioEstadoTarea($var_idtarea, $var_fecha_inicio, $var_fecha_final, $estado, $observacion);
				if($resp){
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => $resp));exit;
				}

				if(Yii::$app->params['estado_cierre'] == $estado){
					//-------------------ACTUALIZAR VARIABLE PLAN MANTO
					$resp = $this->actionActualizarplanmanto($Tarea->id_tarea_politica, $Tarea->id_activo, $var_valor_variable, $var_id_variable ,$var_fecha_final, $var_idtarea, $transaction);
					if(json_decode($resp)->success == 0){
						return json_encode(array('success' => 0, 'msg' => $resp));exit;
					}
				}

				$mensaje_estado = '<label>La tarea está en estado '.$var_proceso.'</label>';

				// Se edita en distinto tiempo para que tome encuenta el valor de variable de control asignado en este proceso de edicion
				$tareas_similares_cerradas = Tarea::find()
					->select('id_tarea, id_orden_trabajo, id_zona_maquina, valor_var_actual, duracion_parte')
					->where('id_activo=:id_activo AND id_tarea_politica=:id_tarea_politica AND id_orden_trabajo IS NOT NULL', 
						[
							':id_activo' => $Tarea->attributes['id_activo'], 
							':id_tarea_politica' => $Tarea->attributes['id_tarea_politica'],
						]
					)
				->All();
				//echo "<pre>"; print_r($tareas_cerradas);
				foreach($tareas_similares_cerradas AS $data_tareas_similares_cerradas){
					foreach($data_tareas_similares_cerradas->tareaEstados AS $data_tareas_similares_cerradas_estado){
						if($data_tareas_similares_cerradas_estado->activate == 1 && $data_tareas_similares_cerradas_estado->id_estado == 7){
							$data_tareas_similares_cerradas->duracion_parte = (new Consultas)->duracion_parte($Tarea->attributes['id_activo'], $Tarea->attributes['id_tarea_politica'], $data_tareas_similares_cerradas->id_tarea, $data_tareas_similares_cerradas->id_zona_maquina);
							Tarea::updateAll([
								'duracion_parte' => (new Consultas)->duracion_parte(
									$Tarea->attributes['id_activo'], 
									$Tarea->attributes['id_tarea_politica'], 
									$data_tareas_similares_cerradas->id_tarea, 
									$data_tareas_similares_cerradas->id_zona_maquina),
							], 'id_tarea = '.$data_tareas_similares_cerradas->id_tarea);
						}
					}
				}

				// Se guarda duracion_parte para que se envie correo de confiabilidad
				if($var_proceso == 'planeacion'){
					$data_tareas_similares_cerradas->duracion_parte = (new Consultas)->duracion_parte($Tarea->attributes['id_activo'], $Tarea->attributes['id_tarea_politica'], $data_tareas_similares_cerradas->id_tarea, $data_tareas_similares_cerradas->id_zona_maquina);
					Tarea::updateAll([
						'duracion_parte' => (new Consultas)->duracion_parte(
							$Tarea->attributes['id_activo'], 
							$Tarea->attributes['id_tarea_politica'], 
							$data_tareas_similares_cerradas->id_tarea, 
							$data_tareas_similares_cerradas->id_zona_maquina),
					], 'id_tarea = '.$var_idtarea);
				}

				//Consultar cantidad total tareas de la orden de trabajo
				$total_tareas = Tarea::find()
					->select('id_tarea')
					->where('id_orden_trabajo = '.$var_id_orden_trabajo)
					->andWhere(['activate' => 1])
				->count();

				$cond_cerradas = '';
				if($var_proceso == 'planeacion' || $var_proceso == 'programacion' || $var_proceso == 'ejecucion'){
					$cond_cerradas = ' OR tarea_estado.id_estado IN ('.Yii::$app->params['estado_programacion'].','.Yii::$app->params['estado_ejecucion'].','.Yii::$app->params['estado_cierre'].')';
				}

				//Consultar cantidad total tareas de la orden de trabajo que estan en el estado del proceso actual
				$total_tareas_estado = TareaEstado::find()
					->select('tarea_estado.id_tarea')
					->distinct('tarea_estado.id_tarea')
					->innerJoin('tarea', 'tarea_estado.id_tarea = tarea.id_tarea')
					->where('tarea_estado.id_estado = '.$estado.$cond_cerradas)
					->andWhere(['tarea_estado.activate' => 1])
					->andWhere(['tarea.id_orden_trabajo' => $var_id_orden_trabajo])
				->count();
				// echo "<pre>";print_r('total_tareas = '.$total_tareas.'; total_tareas_estado = '.$total_tareas_estado);
				$estado_ot = '';$estado_orden_trabajo = '';
				if($total_tareas == $total_tareas_estado){
					// Obtener fecha inicio menor de las tareas
					$var_fecha_inicio = Tarea::find()
						->select('fecha_inicio')
						->andWhere(['id_orden_trabajo' => $var_id_orden_trabajo])
					->min('fecha_inicio');

					// Obtener fecha inicio mayor de las tareas
					$var_fecha_fin = Tarea::find()
						->select('fecha_fin')
						->andWhere(['id_orden_trabajo' => $var_id_orden_trabajo])
					->max('fecha_fin');

					if(Yii::$app->params['estado_cierre'] <> $estado){
						// // Cambiar de estado sino esta en este.
						// $OrdenTrabajoEstado = OrdenTrabajoEstado::findOne(['activate' => 1, 'id_orden_trabajo' => $var_id_orden_trabajo, 'id_estado' => $estado]);
						// if(!$OrdenTrabajoEstado){
							$resp = $this->cambioEstadoOT($var_id_orden_trabajo, $var_fecha_inicio, $var_fecha_fin, null, null, $estado, $observacion);
							if($resp){
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => $resp));exit;
							}
							$mensaje_estado = '<label>La orden de trabajo está en estado '.$var_proceso.'</label>';
						// }
					}else{
						$orden_cerrada = 'S';
						//-------------------CERRAR ORDEN DE TRABAJO
						$resp = $this->actionCerrarOT($var_id_orden_trabajo, $var_fecha_inicio, $var_fecha_fin, null, null, $transaction);
						if(json_decode($resp)->success == 0){
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => json_decode($resp)->msg));exit;
						}
						$mensaje_estado = json_decode($resp)->msg;
					}
					$estado_ot =  Yii::$app->params['estado'][$var_proceso];
					$estado_orden_trabajo = $estado;
				}

				// echo "<pre>";print_r(Yii::$app->request->post('array_empleados'));die;
				// Inactivar empleados existentes
				$TareaEmpleado = TareaEmpleado::updateAll(['activate' => 0], "id_tarea = ".$var_idtarea);
				// Agregar empleados
				if($var_array_empleados){
					$array_empleados = explode(',', $var_array_empleados);
					$array_empleados_infomante = [];
					foreach($array_empleados AS $value){
						$data = explode(';',$value);

						$tiempo_planeacion = $data[1];
						$array = explode(":", $tiempo_planeacion);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_planeacion = $array[0]+($array[1]/60);
						}

						$tiempo_programacion = $data[2];
						$array = explode(":", $tiempo_programacion);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_programacion = $array[0]+($array[1]/60);
						}

						$tiempo_ejecucion = $data[3];
						$array = explode(":", $tiempo_ejecucion);
						$count = count($array ?? []);
						if($count >1){
							$tiempo_ejecucion = $array[0]+($array[1]/60);
						}

						$tiempo_cierre = $data[4];
						$array = explode(":", $tiempo_cierre);
						$count = count($array ?? []);
						if($count >1){
							$tiempo_cierre = $array[0]+($array[1]/60);
						}

						if($var_proceso == 'planeacion'){
							$tiempo = $tiempo_planeacion;
						}
						if($var_proceso == 'programacion'){
							$tiempo = $tiempo_programacion;
						}
						if($var_proceso == 'ejecucion'){
							$tiempo = $tiempo_ejecucion;
						}
						if($var_proceso == 'cierre'){
							$tiempo = $tiempo_cierre;
						}
						// data desde modulo control activos
						if($data[6] == 'cierre'){
							$array = explode(":", $data[4]);
							$tiempo = $array[0]+($array[1]/60);
						}

						$empleado = Empleado::findOne($data[0]);
                        // echo "<pre>empleadoCargos";print_r($empleado->empleadoCargos);die;
						foreach($empleado->empleadoCargos AS $data_cargo){
							$id_cargo = $data_cargo->cargo['codigo'];
						}

						$TareaEmpleado = TareaEmpleado::findOne([
							"id_tarea" => Yii::$app->request->post('idtarea'),
							"id_empleado" => $data[0]
						]);
 
						$array_empleados_infomante[$var_idtarea][$data[0]] = [
							'emp_item_infomante' => $TareaEmpleado->attributes['emp_item_infomante'],
							'fecha_planeacion' => date('Y-d-m', strtotime($var_fecha_inicio)), //formato aaaa-dd-mm
							'cod_empleado' => ($empleado->attributes['codigo']),
							'cargo' => $id_cargo,
							'diurnas' => $tiempo,
							'ext_diurnas' => '',
							'fes_diurnas' => '',
							'ext_fes_diurnas' => '',
							'dom_diurnas' => '',

							'nocturnas' => '',
							'ext_nocturnas' => '',
							'fes_nocturnas' => '',
							'ext_fes_nocturnas' => '',
							'fes_rec_nocturnas' => '',
							'dom_nocturnas' => '',
						];

						$asignacion = new TareaEmpleado;
						$asignacion->id_tarea = $var_idtarea;
						$asignacion->id_empleado = $data[0];
						$asignacion->tiempo_planeacion = $tiempo_planeacion;
						$asignacion->tiempo_programacion = $tiempo_programacion;
						$asignacion->tiempo_ejecucion = $tiempo_ejecucion;
						$asignacion->tiempo_cierre = $tiempo_cierre;
						$asignacion->activate = 1;
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear el empleado en la tarea : " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el empleado en la tarea.</label>'));exit;
						}
					}
				}
				// echo "<pre>";print_r($array_empleados_infomante);die;

				// Obtener nro item empleados inactivos de la ot
				$EmpleadosOtrasTareas = TareaEmpleado::find()
					->innerJoin('tarea', 'tarea.id_tarea = tarea_empleado.id_tarea AND tarea.activate = 1')
					->where('id_orden_trabajo = '.$var_id_orden_trabajo)
					->andWhere(['tarea_empleado.activate' => 1])
				->All();
				$array_item_empleados_activos = [];
				// echo "<pre>";print_r($EmpleadosOtrasTareas);die;
				foreach($EmpleadosOtrasTareas AS $otempl){
					// echo "<pre>";print_r($otempl);die;
					$array_item_empleados_activos[$otempl['emp_item_infomante']] = $otempl['emp_item_infomante'];
				}
				$array_item_empleados_activos = array_filter($array_item_empleados_activos);

				// Inactivar partes existentes
				$TareaParteMarca = TareaParteMarca::updateAll(['activate' => 0], 'id_tarea = '.$var_idtarea);
				// Agregar partes
				if($var_array_partes){
					$array_partes = explode(',', $var_array_partes);
					$array_partes_infomante = [];
					
					foreach($array_partes AS $value){
						$data = explode(';',$value);

						// if (strpos($data[0], 'PM') === false) {
							// $dato = str_replace('P-','',$data[0]);
							// $parte = Parte::findOne($dato);
							// $TareaParteMarca = TareaParteMarca::findOne(['id_tarea' => $var_idtarea]);
							// $array_partes_infomante[$var_idtarea][$data[0]] = [
								// 'rep_item_infomante' => $TareaParteMarca->attributes['rep_item_infomante'],
								// 'cod_parte' => $parte->referencia_inteligente,
								// 'extension' => null,
								// 'cantidad' => $data[1],
								// 'ubicacion' => $parte['ubicacion'],
							// ];

							// $id_parte = $dato;
							// $id_parte_marca = null;
						// } else {
							$dato = str_replace('PM-','',$data[0]);
							$parte = ParteMarca::findOne($dato);

							$TareaParteMarca = TareaParteMarca::findOne(['id_tarea' => $var_idtarea]);
							$array_partes_infomante[$var_id_orden_trabajo][$data[0]] = [
								'rep_item_infomante' => $TareaParteMarca->attributes['rep_item_infomante'],
								'cod_parte' => $parte->parte['referencia_inteligente'],
								'extension' => $parte['referencia_alterna'],
								'cantidad' => $data[1],
								'ubicacion' => $parte->parte['ubicacion'],
							];

							$id_parte = $parte->parte['id_parte'];
							$id_parte_marca = $dato;
						// }

						$asignacion = new TareaParteMarca;
						$asignacion->id_tarea = $var_idtarea;
						$asignacion->id_parte = $id_parte;
						$asignacion->id_parte_marca = $id_parte_marca;
						$asignacion->cantidad_planeacion = str_replace(',', '', round($data[1]));
						$asignacion->cantidad_programacion = str_replace(',', '', round($data[2]));
						$asignacion->cantidad_ejecucion = str_replace(',', '', round($data[3]));
						$asignacion->cantidad_cierre = str_replace(',', '', round($data[4]));
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->activate = 1;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear el parte en la tarea--------: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la parte en tarea.</label>'));exit;
						}
					}
				}
				// echo "<pre>";print_r($array_partes_infomante);die;

				// Obtener nro item repuestos inactivos de la ot
				$PartesOtrasTareas = TareaParteMarca::find()
					->innerJoin('tarea', 'tarea.id_tarea = tarea_parte_marca.id_tarea AND tarea.activate = 1')
					->innerJoin('parte_marca', 'parte_marca.id_parte_marca = tarea_parte_marca.id_parte_marca AND parte_marca.activate = 1')
					->where('id_orden_trabajo = '.$var_id_orden_trabajo)
					->andWhere(['tarea_parte_marca.activate' => 1])
				->All();
				$array_item_repuestos_activos = [];
				// echo "<pre>";print_r($EmpleadosOtrasTareas);die;
				foreach($PartesOtrasTareas AS $otrepu){
					// echo "<pre>";print_r($otrepu);die;
					$array_item_repuestos_activos[$otrepu['rep_item_infomante']] = $otrepu['rep_item_infomante'];
				}
				$array_item_repuestos_activos = array_filter($array_item_repuestos_activos);

				// Inactivar herramientas existentes
				$Herramientas = TareaHerramienta::updateAll(['activate' => 0], 'id_tarea = '.$var_idtarea);
				// Agregar herramientas
				if($var_array_herramientas){
					$array_herramientas = explode(',', $var_array_herramientas);
					foreach($array_herramientas AS $value){
						$data = explode(';',$value);
						$asignacion = new TareaHerramienta;
						$asignacion->id_tarea = $var_idtarea;
						$asignacion->id_herramienta = $data[0];
						$asignacion->cantidad_planeacion = $data[1];
						$asignacion->cantidad_programacion = $data[2];
						$asignacion->cantidad_ejecucion = $data[3];
						$asignacion->cantidad_cierre = $data[4];
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->activate = 1;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear la herramienta en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la herramienta en la tarea</label>'));exit;
						}
					}
				}

				// Agregar complementaria
				if($var_array_complementaria){
					$array_complementaria = explode('<||>', $var_array_complementaria);
					$cad_update = '';
					foreach($array_complementaria AS $value){
						$data = explode(' => ',$value);
						$valor = trim($data[1])?'"'.trim($data[1]).'"':'null';
						$cad_update.= trim($data[0])." = ".$valor.",";
					}

					$update = 'UPDATE tarea SET '.trim($cad_update, ',').' WHERE id_tarea = '.$var_idtarea;
					Yii::$app->db->createCommand($update)->query();
				}

				// Agregar monitoreo de la condición
				if($var_array_monitoreo){
					$Tarea = Tarea::findOne($var_idtarea);
					$array_monitoreo = explode('<||>', $var_array_monitoreo);

					if(!empty(explode(' => ', $array_monitoreo[4])[1]) && !empty(explode(' => ', $array_monitoreo[8])[1])){
						$ValorMonitoreoCondicionActivo = ValorMonitoreoCondicionActivo::updateAll(['activate' => 0], 'id_activo = '.$Tarea->attributes['id_activo']);
						$monitoreocondicion = new ValorMonitoreoCondicionActivo;
						$monitoreocondicion->valor_interno = explode(' => ', $array_monitoreo[0])[1];
						$monitoreocondicion->valor_central = explode(' => ', $array_monitoreo[1])[1];
						$monitoreocondicion->valor_externo = explode(' => ', $array_monitoreo[2])[1];
						$monitoreocondicion->presion_inflado = explode(' => ', $array_monitoreo[3])[1];
						$monitoreocondicion->id_monitoreo_condicion = explode(' => ', $array_monitoreo[4])[1];
						$monitoreocondicion->id_sistema_medida = explode(' => ', $array_monitoreo[5])[1];
						$monitoreocondicion->valor_uso_nuevo = explode(' => ', $array_monitoreo[6])[1];
						$monitoreocondicion->valor_uso_limite = explode(' => ', $array_monitoreo[7])[1];
						$monitoreocondicion->valor_desgaste = explode(' => ', $array_monitoreo[8])[1];
						$monitoreocondicion->id_activo = $Tarea->attributes['id_activo'];
						$monitoreocondicion->id_tarea = $var_idtarea;
						$monitoreocondicion->activate = 1;
						$monitoreocondicion->fecha_creacion = date('Y-m-d H:i:s');
						$monitoreocondicion->usuario_id = Yii::$app->user->id;
						if(!$monitoreocondicion->save()){
							Yii::error("No se pudo crear la herramienta el monitoreo condicion: " . print_r($monitoreocondicion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el monitoreo condicion</label>'));exit;
						}
					}
				}

				// Agregar evidencias
				if($_FILES){
					foreach($_FILES AS $key_archivo => $archivo){
						// echo $key_archivo;
						// print_r($archivo);
						$nombre = substr($archivo['name'], 0, 150);
						$nombre_archivo = date('Y.m.d H.s').' TA-'.$this->limpiarCaracteresEspeciales($var_idtarea.'_'.$nombre);		
					
						$model = new Documento();
						$model->nombre = UploadedFile::getInstanceByName($key_archivo);
						$model->nombre->saveAs('uploads/soportesot/'.$nombre_archivo);
						$model->nombre = $nombre_archivo;
						$model->usuario_id = Yii::$app->user->id;
						$model->id_tarea = $var_idtarea;
						if(!$model->save()){
							Yii::error("No se pudo guardar la evidencia a la tarea : ". $var_idtarea . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar la evidencia '.$archivo['name'].' a la tarea.</label>'));
							exit;
						}	
					}
				}
			}

			if($var_bloque == 'OT'){
				$Tareas = Tarea::find()
					->where("activate=:activate AND id_orden_trabajo=:id_orden_trabajo", [":activate" => 1, "id_orden_trabajo" => $var_id_orden_trabajo])
				->all();

				$planeada = 'N';
				foreach($Tareas AS $data_tareas){
					foreach($data_tareas->tareaEstados AS $data_estados_tareas){
						if($data_estados_tareas->activate == 1 && $data_estados_tareas->id_estado == $estado){
							$planeada = 'S';
						}
					}
				}

				if($planeada == 'N'){
					Tarea::updateAll([
						'fecha_inicio' => $var_fecha_inicio,
						'fecha_fin' => $var_fecha_final,
						// 'id_variable_control' => $var_id_variable,
						// 'valor_var_actual' => str_replace(',','',$var_valor_variable),
					], 'id_orden_trabajo = '.$var_id_orden_trabajo);
				}

				// Agregar nuevo estado orden de trabajo
				if(Yii::$app->params['estado_cierre'] <> $estado){
					$resp = $this->cambioEstadoOT($var_id_orden_trabajo, $var_fecha_inicio, $var_fecha_final, $var_id_variable, str_replace(',','',$var_valor_variable), $estado, $observacion);
					if($resp){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => $resp));exit;
					}
					$mensaje_estado = '<label>La orden de trabajo está en estado '.$var_proceso.'</label>';
				}else{
					$orden_cerrada = 'S';
					//-------------------ACTUALIZAR VARIABLE PLAN MANTO
					$tareas = Tarea::find()
						->where('id_orden_trabajo = '.$var_id_orden_trabajo)
						->andWhere(['activate' => 1])
					->All();
					foreach($tareas AS $data){
						// echo "<pre>";print_r($data);
						$resp = $this->actionActualizarplanmanto($data->id_tarea_politica, $data->id_activo, $data->valor_var_actual, $data->id_variable_control, $var_fecha_final, $var_idtarea, $transaction);
						if(json_decode($resp)->success == 0){
							return json_encode(array('success' => 0, 'msg' => $resp));exit;
						}
					}

					//-------------------CERRAR ORDEN DE TRABAJO
					$resp = $this->actionCerrarOT($var_id_orden_trabajo, $var_fecha_inicio, $var_fecha_final, $var_id_variable, str_replace(',','',$var_valor_variable), $transaction);
					if(json_decode($resp)->success == 0){
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => json_decode($resp)->msg));exit;
					}
					$mensaje_estado = json_decode($resp)->msg;
				}
				$estado_ot = Yii::$app->params['estado'][$var_proceso];
				$estado_orden_trabajo = $estado;

				// Inactivar empleados existentes
				$OrdenTrabajoEmpleado = OrdenTrabajoEmpleado::updateAll(['activate' => 0], "id_orden_trabajo = ".$var_id_orden_trabajo);				
				if($var_array_empleados){
					// Agregar empleados
					$array_empleados = explode(',', $var_array_empleados);
					$array_empleados_infomante = [];
					foreach($array_empleados AS $value){
						$data = explode(';',$value);

						$tiempo_planeacion = $data[1];
						$array = explode(":", $tiempo_planeacion);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_planeacion = $array[0]+($array[1]/60);
						}
						
						$tiempo_programacion = $data[2];
						$array = explode(":", $tiempo_programacion);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_programacion = $array[0]+($array[1]/60);
						}

						$tiempo_ejecucion = $data[3];
						$array = explode(":", $tiempo_ejecucion);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_ejecucion = $array[0]+($array[1]/60);
						}

						$tiempo_cierre = $data[4];
						$array = explode(":", $tiempo_cierre);
						$count = count($array ?? []);
						if($count>1){
							$tiempo_cierre = $array[0]+($array[1]/60);
						}

						if($var_proceso == 'planeacion'){
							$tiempo = $tiempo_planeacion;
						}
						if($var_proceso == 'programacion'){
							$tiempo = $tiempo_programacion;
						}
						if($var_proceso == 'ejecucion'){
							$tiempo = $tiempo_ejecucion;
						}
						if($var_proceso == 'cierre'){
							$tiempo = $tiempo_cierre;
						}
                        // die($tiempo);
						$empleado = Empleado::findOne($data[0]);
						foreach($empleado->empleadoCargos AS $data_cargo){
							$id_cargo = $data_cargo->cargo['codigo'];
						}

						$array_empleados_infomante[$var_id_orden_trabajo][$data[0]] = [
							'fecha_planeacion' => date('Y-d-m', strtotime($var_fecha_inicio)), //formato aaaa-dd-mm
							'cod_empleado' => ($empleado->attributes['codigo']),
							'cargo' => $id_cargo,
							'diurnas' => $tiempo,
							'ext_diurnas' => '',
							'fes_diurnas' => '',
							'ext_fes_diurnas' => '',
							'dom_diurnas' => '',

							'nocturnas' => '',
							'ext_nocturnas' => '',
							'fes_nocturnas' => '',
							'ext_fes_nocturnas' => '',
							'fes_rec_nocturnas' => '',
							'dom_nocturnas' => '',
						];

						$asignacion = new OrdenTrabajoEmpleado;
						$asignacion->id_orden_trabajo =  $var_id_orden_trabajo;
						$asignacion->id_empleado = $data[0];
						$asignacion->tiempo_planeacion = $tiempo_planeacion;
						$asignacion->tiempo_programacion = $tiempo_programacion;
						$asignacion->tiempo_ejecucion = $tiempo_ejecucion;
						$asignacion->tiempo_cierre = $tiempo_cierre;
						$asignacion->activate = 1;
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear el empleado en la orden de trabajo : " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el empleado en la orden de trabajo.</label>'));exit;
						}
					}	
				}

				// Inactivar partes existentes
				$OrdenTrabajoParte = OrdenTrabajoParte::updateAll(['activate' => 0], 'id_orden_trabajo = '.$var_id_orden_trabajo);
				// Agregar partes
				if($var_array_partes){
					$array_partes = explode(',', $var_array_partes);
					// Agregar de nuevos
					$array_partes_infomante = [];
					foreach($array_partes AS $value){
						$data = explode(';',$value);
						if (strpos($data[0], 'PM') === false) {
							$dato = str_replace('P-','',$data[0]);
							$parte = Parte::findOne($dato);
							$array_partes_infomante[$var_id_orden_trabajo][$data[0]] = [
								'cod_parte' => $parte['referencia_inteligente'],
								'extension' => null,
								'cantidad' => $data[1],
								'ubicacion' => $parte['ubicacion'],
							];
							$id_parte = $dato;
							$id_parte_marca = !empty($parte->parteMarcas[0]->id_parte_marca)?$parte->parteMarcas[0]->id_parte_marca:null; 
						} else {
							$dato = str_replace('PM-','',$data[0]);
							$parte = ParteMarca::findOne($dato);
							$array_partes_infomante[$var_id_orden_trabajo][$data[0]] = [
								'cod_parte' => $parte->parte['referencia_inteligente'],
								'extension' => $parte['referencia_alterna'],
								'cantidad' => $data[1],
								'ubicacion' => $parte->parte['ubicacion'],
							];
							$id_parte = $parte->parte['id_parte'];
							$id_parte_marca = $dato;
						}

						$asignacion = new OrdenTrabajoParte;
						$asignacion->id_orden_trabajo = $var_id_orden_trabajo;
						$asignacion->id_parte = $id_parte;
						$asignacion->id_parte_marca = $id_parte_marca;
						$asignacion->cantidad_planeacion = str_replace(',', '', round($data[1]));
						$asignacion->cantidad_programacion = str_replace(',', '', round($data[2]));
						$asignacion->cantidad_ejecucion = str_replace(',', '', round($data[3]));
						$asignacion->cantidad_cierre = str_replace(',', '', round($data[4]));
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->activate = 1;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear el parte en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la parte en orden de trabajo.</label>'));exit;
						}
					}
				}

				// Inactivar herramientas existentes
				$OrdenTrabajoHerramienta = OrdenTrabajoHerramienta::updateAll(['activate' => 0], 'id_orden_trabajo = '.$var_id_orden_trabajo);
				if($var_array_herramientas){
					// Agregar herramientas
					$array_herramientas = explode(',', $var_array_herramientas);
					foreach($array_herramientas AS $value){
						$data = explode(';',$value);

						$asignacion = new OrdenTrabajoHerramienta;
						$asignacion->id_orden_trabajo = $var_id_orden_trabajo;
						$asignacion->id_herramienta = $data[0];
						$asignacion->cantidad_planeacion = $data[1];
						$asignacion->cantidad_programacion = $data[2];
						$asignacion->cantidad_ejecucion = $data[3];
						$asignacion->cantidad_cierre = $data[4];
						$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
						$asignacion->proceso = $var_proceso;
						$asignacion->activate = 1;
						$asignacion->fecha_creacion = date('Y-m-d H:i:s');
						$asignacion->usuario_id = Yii::$app->user->id;
						if(!$asignacion->save()){
							Yii::error("No se pudo crear la herramienta en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la herramienta en la orden de trabajo.</label>'));exit;
						}
					}
				}

				// Agregar complementaria
				if($var_array_complementaria){
					$array_complementaria = explode('<||>', $var_array_complementaria);
					$cad_update = '';
					foreach($array_complementaria AS $value){
						$data = explode(' => ',$value);
						$cad_update.= trim($data[0])." = '".trim($data[1])."',";
					}

					$update = "UPDATE orden_trabajo SET ".trim($cad_update, ',')." WHERE id_orden_trabajo = ".$var_id_orden_trabajo;
					Yii::$app->db->createCommand($update)->query();
				}

				// Agregar evidencias
				if($_FILES){
					foreach($_FILES AS $key_archivo => $archivo){
						$nombre = substr($archivo['name'], 0, 150);
						$nombre_archivo = date('Y.m.d H.s').' OT-'.$this->limpiarCaracteresEspeciales($var_id_orden_trabajo.'_'.$nombre);		

						$model = new Documento();
						$model->nombre = UploadedFile::getInstanceByName($key_archivo);
						$model->nombre->saveAs('uploads/soportesot/'.$nombre_archivo);
						$model->nombre = $nombre_archivo;
						$model->usuario_id = Yii::$app->user->id;
						$model->id_orden = $var_id_orden_trabajo;
						if(!$model->save()){
							Yii::error("No se pudo guardar la evidencia a la orden de trabajo : ". $var_id_orden_trabajo . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar la evidencia '.$archivo['name'].' a la orden de trabajo.</label>'));
							exit;
						}	
					}
				}
			}

			// Agregar auditoria
			if($var_array_auditoria){
				$array_auditoria = explode('<||>', $var_array_auditoria);
				if(!empty(explode(' => ', $array_auditoria[0])[1]) && !empty(explode(' => ', $array_auditoria[1])[1])){
					$AuditoriaTarea = AuditoriaTarea::updateAll(['activate' => 0], 'id_tarea = '.$var_idtarea.' AND id_orden_trabajo = '.$var_id_orden_trabajo);

					$AuditoriaTarea = new AuditoriaTarea;
					$AuditoriaTarea->id_tarea = $var_idtarea;
					$AuditoriaTarea->id_orden_trabajo = $var_id_orden_trabajo;
					$AuditoriaTarea->proceso = $var_proceso;
					$AuditoriaTarea->id_resultado = TRIM(explode(' => ', $array_auditoria[0])[1]);
					$AuditoriaTarea->observacion = TRIM(explode(' => ', $array_auditoria[1])[1]);
					$AuditoriaTarea->activate = 1;
					$AuditoriaTarea->fecha_creacion = date('Y-m-d H:i:s');
					$AuditoriaTarea->usuario_id = Yii::$app->user->id;
					if(!$AuditoriaTarea->save()){
						Yii::error("No se pudo crear la auditoria tarea: " . print_r($AuditoriaTarea->getErrors(), true), "error", "application.controller.HumanoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la auditoria tarea</label>'));exit;
					}
				}
			}

			// Agregar auditoria ot
			if($var_array_auditoria_ot){
				$array_auditoria = explode('<||>', $var_array_auditoria_ot);	
				if(!empty(explode(' => ', $array_auditoria[0])[1]) && !empty(explode(' => ', $array_auditoria[1])[1])){
					$AuditoriaTarea = AuditoriaTarea::updateAll(['activate' => 0], 'id_tarea = null AND id_orden_trabajo = '.$var_id_orden_trabajo);

					$AuditoriaTarea = new AuditoriaTarea;
					$AuditoriaTarea->id_tarea = null;
					$AuditoriaTarea->id_orden_trabajo = $var_id_orden_trabajo;
					$AuditoriaTarea->proceso = $var_proceso;
					$AuditoriaTarea->id_resultado = TRIM(explode(' => ', $array_auditoria[0])[1]);
					$AuditoriaTarea->observacion = TRIM(explode(' => ', $array_auditoria[1])[1]);
					$AuditoriaTarea->activate = 1;
					$AuditoriaTarea->fecha_creacion = date('Y-m-d H:i:s');
					$AuditoriaTarea->usuario_id = Yii::$app->user->id;
					if(!$AuditoriaTarea->save()){
						Yii::error("No se pudo crear la auditoria ot: " . print_r($AuditoriaTarea->getErrors(), true), "error", "application.controller.HumanoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la auditoria ot</label>'));exit;
					}
				}
			}

			// desde formulario de ot
			if(!$array_data){
				$transaction->commit();

				if($var_bloque == 'TAREA'){
					// Revisar confiabilidad para enviar correos alerta
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->envioCorreos($informacion = 'confiabilidad', $var_id_orden_trabajo, $var_idtarea, $var_proceso));

					// Revisar alerta consumo para enviar correos alerta
					if($Tarea->tareaPolitica->tareaTeorica->parte['alerta_consumo'] == 1){
						$resp = json_decode($objetos->envioCorreos($informacion = 'alerta_consumo', $var_id_orden_trabajo, $var_idtarea, $var_proceso));
					}

					// Se envia correo si la tarea tiene partes asociadas y no se genero consumos (salidas de almacen)
					if($var_correo_falta_consumo == '1'){
						Yii::error("Se envia alerta_correo_falta_consumo para la tarea $var_idtarea orden de trabajo $var_id_orden_trabajo en la fecha ".date('Y-m-d H:i:s'), "error", "application.controller.HumanoController");
						$resp = json_decode($objetos->envioCorreos($informacion = 'alerta_correo_falta_consumo', $var_id_orden_trabajo, $var_idtarea, $var_proceso));
					}
				}

				return json_encode(array('success' => 1, 'msg' => "<label>Información guardada correctamente.</label><br/><span class='text-success'><em>".$mensaje_estado."</em></span>", "estado_tarea" => $estado, 'estado_ot' => $estado_orden_trabajo));
			}else{
				// desde formulario control activos
				return true;
			}
		} catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo para guardar información asociada a orden de trabajo en el proceso gestion mantenimiento (planeación, programación, ejecución, cierre).
    **/
    public function actionGuardarmasivainformacionotrrhh(){
        try {
			// echo "<pre>";
			// print_r(Yii::$app->request->post());
			// print_r($_FILES);
			// die;

			date_default_timezone_set('America/Bogota');
			$transaction = Yii::$app->db->beginTransaction();

			$data_fecha_inicio =  explode(' ', Yii::$app->request->post('fecha_inicio'));
			$fecha_inicio = date('Y-d-m', strtotime($data_fecha_inicio[0]));
			$hora_inicio = $data_fecha_inicio[1];

			$data_fecha_final =  explode(' ', Yii::$app->request->post('fecha_final'));
			$fecha_final = date('Y-d-m', strtotime($data_fecha_final[0]));
			$hora_final = $data_fecha_final[1];
			$orden_cerrada = 'N';

			if(Yii::$app->request->post('proceso') == 'planeacion'){
				$estado = Yii::$app->params['estado_planeacion'];
				$aprobado = Yii::$app->params['etapas_sistema'][Yii::$app->request->post('proceso')]['aprobacion_recursos'];
			}
			if(Yii::$app->request->post('proceso') == 'programacion'){
				$estado = Yii::$app->params['estado_programacion'];
				$aprobado = Yii::$app->params['etapas_sistema'][Yii::$app->request->post('proceso')]['aprobacion_recursos'];
			}
			if(Yii::$app->request->post('proceso') == 'ejecucion'){
				$estado = Yii::$app->params['estado_ejecucion'];
				// Estado recurso aprobado dependiendo de la etapa del proceso o permiso aprobacion.
				if($permisos[15]){
					$aprobado = Yii::$app->params['etapas_sistema'][Yii::$app->request->post('proceso')]['aprobacion_recursos'];
				}
			}
			if(Yii::$app->request->post('proceso') == 'cierre'){
				$estado = Yii::$app->params['estado_cierre'];
				$aprobado = Yii::$app->params['etapas_sistema'][Yii::$app->request->post('proceso')]['aprobacion_recursos'];
			}
			$observacion = 'Se genera en proceso '.Yii::$app->request->post('proceso').' orden de trabajo masiva';

			if(Yii::$app->request->post('bloque') == 'OT'){
				$ots = explode(',',Yii::$app->request->post('id_orden_trabajo'));
				foreach($ots AS $id_orden_trabajo){
					// echo 'id_orden_trabajo = '.$id_orden_trabajo;die;

					$Tareas = Tarea::find()
						->where("activate=:activate AND id_orden_trabajo=:id_orden_trabajo", [":activate" => 1, "id_orden_trabajo" => $id_orden_trabajo])
					->all();

					$planeada = 'N';
					$id_variable_control= '';
					$valor_variable_control= '';
					foreach($Tareas AS $data_tareas){
						foreach($data_tareas->tareaEstados AS $data_estados_tareas){
							if($data_estados_tareas->activate == 1 && $data_estados_tareas->id_estado == $estado){
								$planeada = 'S';
							}
						}

						$id_variable_control = $data_tareas->id_variable_control;
						$valor_variable_control = $data_tareas->valor_var_actual;
					}

					if($planeada == 'N'){
						Tarea::updateAll([
							'fecha_inicio' => Yii::$app->request->post('fecha_inicio'),
							'fecha_fin' => Yii::$app->request->post('fecha_final'),
						], 'id_orden_trabajo = '.$id_orden_trabajo);
					}

					// Agregar nuevo estado orden de trabajo
					if(Yii::$app->params['estado_cierre'] <> $estado){
						$resp = $this->cambioEstadoOT($id_orden_trabajo, Yii::$app->request->post('fecha_inicio'), Yii::$app->request->post('fecha_final'), $id_variable_control, $valor_variable_control, $estado, $observacion);
						if($resp){
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => $resp));exit;
						}
						$mensaje_estado = '<label>La orden de trabajo está en estado '.Yii::$app->request->post('proceso').'</label>';
					}

					$estado_ot = Yii::$app->params['estado'][Yii::$app->request->post('proceso')];

					// Inactivar empleados existentes
					$OrdenTrabajoEmpleado = OrdenTrabajoEmpleado::updateAll(['activate' => 0], "id_orden_trabajo = ".$id_orden_trabajo);				
					if(Yii::$app->request->post('array_empleados')){
						// Agregar empleados
						$array_empleados = explode(',', Yii::$app->request->post('array_empleados'));
						$array_empleados_infomante = [];
						foreach($array_empleados AS $value){
							$data = explode(';',$value);

							$tiempo_planeacion = $data[1];
							$array = explode(":", $tiempo_planeacion);
							$count = count($array ?? []);
							if($count>1){
								$tiempo_planeacion = $array[0]+($array[1]/60);
							}
							
							$tiempo_programacion = $data[2];
							$array = explode(":", $tiempo_programacion);
							$count = count($array ?? []);
							if($count>1){
								$tiempo_programacion = $array[0]+($array[1]/60);
							}

							$tiempo_ejecucion = $data[3];
							$array = explode(":", $tiempo_ejecucion);
							$count = count($array ?? []);
							if($count>1){
								$tiempo_ejecucion = $array[0]+($array[1]/60);
							}

							$tiempo_cierre = $data[4];
							$array = explode(":", $tiempo_cierre);
							$count = count($array ?? []);
							if($count>1){
								$tiempo_cierre = $array[0]+($array[1]/60);
							}

							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$tiempo = $tiempo_planeacion;
							}
							if(Yii::$app->request->post('proceso') == 'programacion'){
								$tiempo = $tiempo_programacion;
							}
							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$tiempo = $tiempo_ejecucion;
							}
							if(Yii::$app->request->post('proceso') == 'cierre'){
								$tiempo = $tiempo_cierre;
							}
							// die($tiempo);
							$empleado = Empleado::findOne($data[0]);
							foreach($empleado->empleadoCargos AS $data_cargo){
								$id_cargo = $data_cargo->cargo['codigo'];
							}

							$array_empleados_infomante[$id_orden_trabajo][$data[0]] = [
								'fecha_planeacion' => date('Y-d-m', strtotime(Yii::$app->request->post('fecha_inicio'))), //formato aaaa-dd-mm
								'cod_empleado' => ($empleado->attributes['codigo']),
								'cargo' => $id_cargo,
								'diurnas' => $tiempo,
								'ext_diurnas' => '',
								'fes_diurnas' => '',
								'ext_fes_diurnas' => '',
								'dom_diurnas' => '',

								'nocturnas' => '',
								'ext_nocturnas' => '',
								'fes_nocturnas' => '',
								'ext_fes_nocturnas' => '',
								'fes_rec_nocturnas' => '',
								'dom_nocturnas' => '',
							];

							$asignacion = new OrdenTrabajoEmpleado;
							$asignacion->id_orden_trabajo = $id_orden_trabajo;
							$asignacion->id_empleado = $data[0];
							$asignacion->tiempo_planeacion = $tiempo_planeacion;
							$asignacion->tiempo_programacion = $tiempo_programacion;
							$asignacion->tiempo_ejecucion = $tiempo_ejecucion;
							$asignacion->tiempo_cierre = $tiempo_cierre;
							$asignacion->activate = 1;
							$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
							$asignacion->proceso = Yii::$app->request->post('proceso');
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el empleado en la orden de trabajo : " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el empleado en la orden de trabajo.</label>'));exit;
							}
						}	
					}

					// Inactivar partes existentes
					$OrdenTrabajoParte = OrdenTrabajoParte::updateAll(['activate' => 0], 'id_orden_trabajo = '.$id_orden_trabajo);
					// Agregar partes
					if(Yii::$app->request->post('array_partes')){
						$array_partes = explode(',', Yii::$app->request->post('array_partes'));
						// Agregar de nuevos
						$array_partes_infomante = [];
						foreach($array_partes AS $value){
							$data = explode(';',$value);
							if (strpos($data[0], 'PM') === false) {
								$dato = str_replace('P-','',$data[0]);
								$parte = Parte::findOne($dato);
								$array_partes_infomante[Yii::$app->request->post('id_orden_trabajo')][$data[0]] = [
									'cod_parte' => $parte['referencia_inteligente'],
									'extension' => null,
									'cantidad' => $data[1],
									'ubicacion' => $parte['ubicacion'],
								];
								$id_parte = $dato;
								$id_parte_marca = null;
							} else {
								$dato = str_replace('PM-','',$data[0]);
								$parte = ParteMarca::findOne($dato);
								$array_partes_infomante[Yii::$app->request->post('id_orden_trabajo')][$data[0]] = [
									'cod_parte' => $parte->parte['referencia_inteligente'],
									'extension' => $parte['referencia_alterna'],
									'cantidad' => $data[1],
									'ubicacion' => $parte->parte['ubicacion'],
								];
								$id_parte = $parte->parte['id_parte'];
								$id_parte_marca = $dato;
							}

							$asignacion = new OrdenTrabajoParte;
							$asignacion->id_orden_trabajo = $id_orden_trabajo;
							$asignacion->id_parte = $id_parte;
							$asignacion->id_parte_marca = $id_parte_marca;
							$asignacion->cantidad_planeacion = $data[1];
							$asignacion->cantidad_programacion = $data[2];
							$asignacion->cantidad_ejecucion = $data[3];
							$asignacion->cantidad_cierre = $data[4];
							$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
							$asignacion->proceso = Yii::$app->request->post('proceso');
							$asignacion->activate = 1;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							if(!$asignacion->save()){
								Yii::error("No se pudo crear el parte en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la parte en orden de trabajo.</label>'));exit;
							}
						}
					}

					// Inactivar herramientas existentes
					$OrdenTrabajoHerramienta = OrdenTrabajoHerramienta::updateAll(['activate' => 0], 'id_orden_trabajo = '.$id_orden_trabajo);
					if(Yii::$app->request->post('array_herramientas')){
						// Agregar herramientas
						$array_herramientas = explode(',', Yii::$app->request->post('array_herramientas'));
						foreach($array_herramientas AS $value){
							$data = explode(';',$value);

							$asignacion = new OrdenTrabajoHerramienta;
							$asignacion->id_orden_trabajo = $id_orden_trabajo;
							$asignacion->id_herramienta = $data[0];
							$asignacion->cantidad_planeacion = $data[1];
							$asignacion->cantidad_programacion = $data[2];
							$asignacion->cantidad_ejecucion = $data[3];
							$asignacion->cantidad_cierre = $data[4];
							$asignacion->aprobado = isset($aprobado)?$aprobado:$data[5];
							$asignacion->proceso = Yii::$app->request->post('proceso');
							$asignacion->activate = 1;
							$asignacion->fecha_creacion = date('Y-m-d H:i:s');
							$asignacion->usuario_id = Yii::$app->user->id;
							if(!$asignacion->save()){
								Yii::error("No se pudo crear la herramienta en la tarea: " . print_r($asignacion->getErrors(), true), "error", "application.controller.HumanoController");
								$transaction->rollback();
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la herramienta en la orden de trabajo.</label>'));exit;
							}
						}
					}

					// Agregar complementaria
					if(Yii::$app->request->post('array_complementaria')){
						$array_complementaria = explode('<||>', Yii::$app->request->post('array_complementaria'));
						$cad_update = '';
						foreach($array_complementaria AS $value){
							$data = explode(' => ',$value);
							$cad_update.= trim($data[0])." = '".trim($data[1])."',";
						}

						$update = "UPDATE orden_trabajo SET ".trim($cad_update, ',')." WHERE id_orden_trabajo = ".$id_orden_trabajo;
						Yii::$app->db->createCommand($update)->query();
					}
				}
			}
			// die('---------------------------');
			$transaction->commit();
            return json_encode(array('success' => 1, 'msg' => "<label>Información guardada correctamente.</label><br/><span class='text-success'><em>".$mensaje_estado."</em></span>", "estado_tarea" => $estado, 'estado_ot' => $estado_orden_trabajo));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Consulta taxomonia de una tarea elegida.
	**/
    public function actionTaxonomia_tarearrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->get());die;
			if(!Yii::$app->request->get('tar_pol')){
				$array_data = Array ([
					'text' => 'Sin selección', 
					'icon' => 'glyphicon glyphicon-unchecked',
				]);
				ob_start();
				echo json_encode($array_data);exit();
			}

			$array_data = Yii::$app->cache->get('Taxonomia_tarea-'.Yii::$app->request->baseUrl.Yii::$app->request->get('id_orden_trabajo').Yii::$app->request->get('tar_pol'));
			if ($array_data === false) {
				$tar_pol = TareaPolitica::findOne(['id_tarea_politica' => Yii::$app->request->get('tar_pol')]);
				$nombre_tarea_teorica = TRIM($tar_pol->tareaTeorica->accion->nombre).' '.(($tar_pol->tareaTeorica->id_parte)?$tar_pol->tareaTeorica->parte->nombre:$tar_pol->tareaTeorica->complemento0->nombre);

				$idtareapadre = $tar_pol->attributes['tarea_politica_padre_id']?$tar_pol->attributes['tarea_politica_padre_id']:-1;
				$tar_pol = Yii::$app->request->get('tar_pol');
				

				// Obtener datos de los nodos hermanos de la tarea en el arbol.
				$data = (new Consultas)->estructuraArbolTareas(null, $idtareapadre, /*$id_orden_trabajo =*/ null); // echo "<pre>estructuraArbolTareas: ";print_r($data);die;

				$lista_nodos_hermanos = [];
				foreach($data AS $id){
					if(Yii::$app->request->get('tar_pol') != $id['id'])
						$lista_nodos_hermanos[] = $id['id'];
				}

				// Obtener nodos hijos del nodo taxonomico tarea elegida
				$ids = (new Consultas)->hijosNodoTarea(Yii::$app->request->get('tar_pol')); // echo "<pre>hijosNodoTarea: ";print_r($ids);die;
				$ids = $ids['ids'];

				// Obtener estructura de los nodos del arbol de la tarea elegida
				$data = (new Consultas)->estructuraArbolTareas($ids, $idtareapadre = null, Yii::$app->request->get('id_orden_trabajo'));
 
				// Recorre nodos resultados para descartar nodos hermanos de la tarea elegida
				$array_data = [];
				foreach($data as $nodos){
					if(!in_array($nodos['id'], $lista_nodos_hermanos)){
						$array_data[] = $nodos;
					}
				}

				if(empty($array_data)){
					$array_data = Array ([
						'text' => strtoupper($nombre_tarea_teorica), 
						'icon' => Yii::$app->params['iconos']['1']['tarea'],
					]);
				}

				Yii::$app->cache->set('Taxonomia_tarea-'.Yii::$app->request->baseUrl.Yii::$app->request->get('id_orden_trabajo').Yii::$app->request->get('tar_pol'), $array_data, 60);
			}
			
			ob_start();
			echo json_encode($array_data);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
	public function actionInformaciontarearrhh($idOrden=null, $idtarea=null, $proceso=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			if(Yii::$app->request->post('id_orden_trabajo')){
				$idOrden = Yii::$app->request->post('id_orden_trabajo');
			}
			
			if(Yii::$app->request->post('id_tarea')){
				$idtarea = Yii::$app->request->post('id_tarea');
			}
			
			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			// $array_tarea = Yii::$app->cache->get('Informaciontarea_array_tarea-'.Yii::$app->request->baseUrl.$idtarea);
			// $array_activos = Yii::$app->cache->get('Informaciontarea_array_activos-'.Yii::$app->request->baseUrl.$idtarea);
			// if ($array_tarea === false) {
				$data = (new Consultas)->detalleTareasSolicitud($idOrden, null, $idtarea);

				foreach($data as $key => $value){
					foreach($value as $key1 => $value1){
						$datos = explode('<||>', $key1);
						if($datos[0] == $idtarea){
							foreach($value1 as $key2 => $value2){
								foreach($value2['infoKms'] as $key3 => $value3){
									$array_activos[$key3]['codigo'] = $value3['placa']; // La variable placa cargado con el codigo y no esta vacio de lo contrario tiene placa
									$array_activos[$key3]['id_activo'] = $key3;
									$array_activos[$key3]['nombre_activo'] = $value2['nombre_activo'];
									if(is_array($value3) || is_object($value3)){
										foreach($value3 as $key4 => $value4){
											if(is_array($value4) || is_object($value4)){
												// if($value4->num_variable == 1){
													$array_activos[$key3]['variables_control'][$value4['codigo_variable']] = ($value4);
												// }
											}
										}
									}
								}

								$Tarea = Tarea::find()
									->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
								->One();
								$id_var_control = null;$var_control = null;$cod_var_control=null;
								foreach($Tarea->tareaPolitica->tareaPoliticaFrecuencias AS $data){
									if($data->activate == 1){
										// $VariableControl = VariableControl::findOne(['id_variable_control'=> $Tarea->id_variable_control , 'id_sistema_medida' => $data->frecuencia->id_sistema_medida]);
										// $id_var_control = $VariableControl->id_variable_control;
										// $cod_var_control = $VariableControl->codigo;
										// $var_control = $VariableControl->nombre;

										$id_var_control = $data->frecuencia->variableControl->id_variable_control;
										$cod_var_control = $data->frecuencia->variableControl->codigo;
										$var_control = $data->frecuencia->variableControl->nombre;
									}
								}

								if($Tarea->tareaPolitica->id_variable_control){
									// echo "<pre>->";print_r($Tarea->tareaPolitica->variableControl);
									$id_var_control = $Tarea->tareaPolitica->variableControl->id_variable_control;
									$cod_var_control = $Tarea->tareaPolitica->variableControl->codigo;
									$var_control = 	$Tarea->tareaPolitica->variableControl->nombre;
								}

								$array_tarea[$datos[0]] = [
									'nombre_tarea' => $datos[1],
									'estado_tarea' => $value2['estado_tarea'],
									'fecha_inicio' => $Tarea->fecha_inicio,
									'fecha_final' => $Tarea->fecha_fin,
									'valor_var_actual' => $Tarea->valor_var_actual,
									'tiempo_caracterizacion' => $Tarea->tareaPolitica->tareaTeorica->tiempo_ejecucion,
									'tiempo_desplazamiento' => $Tarea->tareaPolitica->tareaTeorica->tiempo_desplazamiento,
									// 'paradas_tarea' => $value2['paradas_tarea'],
									'plan_trabajo' => $value2['plan_trabajo'],
									'sintoma' => $Tarea->id_sintoma.'=>'.$Tarea->sintoma->nombre,
									'zona_maquina' => $Tarea->id_zona_maquina.'=>'.$Tarea->zonaMaquina->nombre,
									'prioridad' => $Tarea->id_prioridad.'=>'.$Tarea->prioridad->nombre,
									'causa_basica' => $Tarea->id_causa_basica.'=>'.$Tarea->causaBasica->nombre,
									'causa_inmediata' => $Tarea->id_causa_inmediata?$Tarea->id_causa_inmediata.'=>'.$Tarea->causaInmediata->nombre:null,
									'observacion' => $Tarea->observacion,
									'id_variable_control' => $id_var_control,
									'variable_control' => $var_control,
									'codigo_variable_control' => $cod_var_control,
									'politica_manto' => $Tarea->tareaPolitica->id_politica,
								];

								$array_empleados[$key2] = [
									'nombre_empleado' => $value2['nombre_empleado'],
									'tiempo_ejecucion' => $value2['tiempo_ejecucion'],
									'aprobado' => $value2['aprobado'],
									// 'tiempo_usado' => $value2['tiempo_usado'],
								];
							}
						}
					}
				}
				// Yii::$app->cache->set('Informaciontarea_array_tarea-'.Yii::$app->request->baseUrl.$idtarea, $array_tarea, 30);
				// Yii::$app->cache->set('Informaciontarea_array_activos-'.Yii::$app->request->baseUrl.$idtarea, $array_activos, 30);
			// }

			// echo "<pre>array_tarea ";print_r($array_tarea);
			// echo "<pre>array_activos ";print_r($array_activos);
			// die;

			// Si se hace carga desde el modulo control de activos
			if(Yii::$app->request->post('id_orden_trabajo')){
				return $this->renderAjax('InformacionTarea', [
					'proceso' => $proceso,
					'idtarea' => $idtarea,
					'array_activos' => ($array_activos),
					'array_tarea' => ($array_tarea),
				], false);
			}

			return array('success' => 1, 'array_tarea' => $array_tarea, 'array_activos' => $array_activos);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de empleados asociados a una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionempleadorrhh($idtarea=null, $proceso=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}
			
			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			// empleados asociadas a la tarea incluida en la ot
			// $array_empleados = Yii::$app->cache->get('Informacionempleado_array_empleados-'.Yii::$app->request->baseUrl.$idtarea);
			// if ($array_empleados === false) {
				$TareaEmpleado = TareaEmpleado::find()
					->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
					->orderBy(['id_tarea_empleado' => SORT_ASC])
				->All();
				$array_empleados = [];
				foreach ($TareaEmpleado as $key => $value) {
					$tiempo_ejecucion = $value->tiempo_ejecucion;
					if($proceso == 'ejecucion'){
						$fechas = (new Consultas)->fechasEjecucionTareas(json_decode(Base64_decode(Yii::$app->request->post('model')))->id_orden_trabajo, $idtarea, $value->tarea->id_tarea_politica, $value->id_empleado);
						// echo "\n<pre>fechas = ";print_r($fechas);
						// echo "\n<pre>id_empleado = ";print_r($value->id_empleado);
						// echo "\n<pre>min_fecha_creacion = ";print_r($fechas[0]['fecha_minima']);
						// echo "\n<pre>max_fecha_creacion = ";print_r($fechas[0]['fecha_maxima']);
						if($fechas[0]['fecha_minima']){
							$datetime1 = date_create($fechas[0]['fecha_maxima']);
							$datetime2 = date_create($fechas[0]['fecha_minima']);
							$interval = date_diff($datetime2, $datetime1);

							$dif_mes = $interval->format('%m');
							$dif_dias = $interval->format('%d');
							$dif_horas = $interval->format('%h');
							$dif_minutos = $interval->format('%i');

							$horas = 0;
							if($dif_mes>0){
								$fecha = $min_fecha_creacion;
								$timestamp = strtotime( $fecha );
								$diasdelmes = date( "t", $timestamp )- date( "d", $timestamp );
								$horas+= $diasdelmes*24;
							}

							if($dif_dias>0)
								$horas+= $dif_dias*24;

							if($dif_horas>0)
								$horas+= $dif_horas;

							$tiempo_ejecucion = $horas+($dif_minutos/60);
						}
					}

					if($value->proceso == $proceso || $value->proceso == 'cierre'){
						$tiempo_planeacion = $value->tiempo_planeacion;
						$tiempo_programacion = $value->tiempo_programacion;
						$tiempo_cierre = $value->tiempo_cierre;
					}else{
						// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
						$tiempo_planeacion = $value->tiempo_planeacion;
						$tiempo_programacion = $value->tiempo_programacion;
						$tiempo_cierre = $value->tiempo_planeacion;
					}

					$array_empleados[$value->id_empleado] = [
						'nombre_empleado' => trim($value->empleado->nombre).' '.trim($value->empleado->apellido),
						'tiempo_planeacion' => $tiempo_planeacion,
						'tiempo_programacion' => $tiempo_programacion,
						'tiempo_ejecucion' => $tiempo_ejecucion,
						'tiempo_cierre' => $tiempo_cierre,
						'aprobado' => $value->aprobado,
						'proceso' => $value->proceso,
					];
				}
				// Yii::$app->cache->set('Informacionempleado_array_empleados-'.Yii::$app->request->baseUrl.$idtarea, $array_empleados, 2);
			// }

			if(Yii::$app->request->post('idtarea')){
				return $this->renderAjax('InformacionEmpleado', [
					'idtarea' => $idtarea,
					'array_empleados' => ($array_empleados),
					'proceso' => $proceso,
				], false);
			}

			// echo "<pre>array_empleados ";print_r($array_empleados); die;
			return array('success' => 1, 'array_empleados' => $array_empleados);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de partes asociadas a una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionpartesrrhh($idtarea=null, $tar_pol=null, $proceso=null){
        try {
			ini_set('default_socket_timeout', 600);
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post()); die;

			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}

			if(Yii::$app->request->post('tar_pol')){
				$tar_pol = Yii::$app->request->post('tar_pol');
			}

			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			if($idtarea){
				// Partes asociadas a la tarea incluida en la tarea
				$TareaParteMarca = TareaParteMarca::find()
					->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
					->orderBy(['id_tarea' => SORT_ASC])
				->All();
				$array_partes = [];
				foreach ($TareaParteMarca as $key => $value) {
					// echo "<pre>";print_r($value->tarea->tareaPolitica->tareaTeorica->parteTareaTeoricas);die;

                    if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
                        if(TRIM($value->parteMarca->marca_id)){
							// Validar disponibilidad WS SIESA
							$objetos = new FuncionesController();
							$resp = json_decode($objetos->disponibilidadWSSIESA());
							// echo "<pre>";print_r($resp);die('fin');
							if($resp->success == 0){
								Yii::error($resp->msg, "error", "application.controller.HumanoController");
								$array_partes = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
								return array('success' => 0, 'array_partes' => $array_partes);
							}

							try {
								//--------------------------------- CONSULTA INVENTARIO DE UN PARTE DADA
								$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
								$pvstrxmlParametros = '
									<Consulta>
										<NombreConexion>'.Yii::$app->params['consumo_ws_siesa']['NombreConexion'].'</NombreConexion>
										<IdCia>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</IdCia> 
										<IdProveedor>'.Yii::$app->params['consumo_ws_siesa']['IdProveedor'].'</IdProveedor>
										<IdConsulta>INVENTARIO</IdConsulta> 
										<Usuario>'.Yii::$app->params['consumo_ws_siesa']['Usuario'].'</Usuario> 
										<Clave>'.Yii::$app->params['consumo_ws_siesa']['Clave'].'</Clave> 
										<Parametros>
											<p_id>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</p_id>
											<p_bod>'.Yii::$app->params['bodegas_busqueda_repuestos'][0].'</p_bod> 
											<p_ref>'.TRIM($value->parte->referencia_inteligente).'</p_ref>
											<p_ext>'.($value->parteMarca->referencia_alterna?TRIM(htmlspecialchars($value->parteMarca->referencia_alterna)):'%').'</p_ext>
										</Parametros>
									</Consulta>
								';
								// Yii::error("Consuta inventario parte dada SIESA ".  $pvstrxmlParametros, "error", "application.controller.HumanoController");
								$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros'=>$pvstrxmlParametros));
							} catch (\Exception $sp) {
								// // echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');
								Yii::error("Error Consulta partes SIESA ".  $sp, "error", "application.controller.HumanoController");
								$array_partes = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>Error consulta partes conexión siesa</b></label></div></div>';
								return array('success' => 0, 'array_partes' => $array_partes);
							}

                            // echo "<pre>";print_r($result->EjecutarConsultaXMLResult);
                            $a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
                            // print_r($a);die;
                            $cantidad_disponible = round($a['NewDataSet']['Resultado']['f_cant_disponible'],2);
                        }else{
                            $cantidad_disponible = 'ND';
                        }
                    }


                    // echo "<br>".$value['id_parte_marca'];
                    // echo "<br>".$value->tarea->tareaPolitica->id_tarea_teorica;
                    // echo "<br>".$value->parteMarca->parte->nombre;
                    // echo "<br>-------------------------";

                    if($value['id_parte_marca'])
                        $caracterizacion = ParteTareaTeorica::findOne(['id_parte_marca' => $value['id_parte_marca'], 'id_tarea_teorica' =>  $value->tarea->tareaPolitica->id_tarea_teorica, 'activate' => 1]);                  
                    else
                        $caracterizacion = ParteTareaTeorica::findOne(['id_parte' => $value['id_parte'], 'id_tarea_teorica' =>  $value->tarea->tareaPolitica->id_tarea_teorica, 'activate' => 1]);                  


                    if($value->proceso == $proceso || $value->proceso == 'cierre'){
                        $cantidad_planeacion = $value['cantidad_planeacion'];
                        $cantidad_programacion = $value['cantidad_programacion'];
                        $cantidad_ejecucion = $value['cantidad_ejecucion'];
                        $cantidad_cierre = $value['cantidad_cierre'];
                    }else{
                        // Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
                        $cantidad_planeacion = $value->cantidad_planeacion;
                        $cantidad_programacion = $value->cantidad_programacion;
                        $cantidad_ejecucion = $value->cantidad_ejecucion;
                        $cantidad_cierre = $value->cantidad_planeacion;
                    }

                    if($value->parteMarca->referencia_alterna && $value->parteMarca->activate == 1){
                        $id = 'PM-'.$value['id_parte_marca'];
                        $referencia_inteligente = trim($value->parteMarca->parte->referencia_inteligente);
                        $nombre = trim($value->parteMarca->parte->nombre);
                        $extension = trim($value->parteMarca->referencia_alterna);
                    }else{
                        $id = 'P-'.$value['id_parte'];
                        $referencia_inteligente = $value->parte->referencia_inteligente;
                        $nombre = $value->parte->nombre;
                        $extension = null;
                    }
                    
                    $array_partes[$id] = [
                        // 'nombre' => trim($value->parteMarca->parte->referencia_inteligente).' - '.trim($value->parteMarca->parte->nombre).' '.'('.trim($value->parteMarca->referencia_alterna).')',
                        'nombre' => $referencia_inteligente.' - '.$nombre.' '.'('.$extension.')',
                        'cantidad_inventario' => isset($cantidad_disponible)?$cantidad_disponible:0,
                        'cantidad_caracterizacion' => $caracterizacion->attributes['cantidad'],
                        'cantidad_planeacion' => $cantidad_planeacion,
                        'cantidad_programacion' => $cantidad_programacion,
                        'cantidad_ejecucion' => $cantidad_ejecucion,
                        'cantidad_cierre' => $cantidad_cierre,
                        'aprobado' => $value['aprobado'],
                        'proceso' => $value['proceso'],
                    ];
                }

                // Consultar total asignaciones realizadas
                $AsignacionesRealizadas = TareaParteMarca::find()
                    ->where("id_tarea=:id_tarea", [":id_tarea" => $idtarea])
                    ->orderBy(['id_tarea' => SORT_ASC])
                ->count();

                if(!$TareaParteMarca && $AsignacionesRealizadas == 0){
                    // Partes asociadas a la tarea teorica en la caracterización
                    $id_tarea_teorica = TareaPolitica::findOne($tar_pol);
                    $array_partes =  (new Consultas)->ListadoPartesTareaTeorica($id_tarea_teorica->attributes['id_tarea_teorica']);
                }

                // echo "<pre>";print_r($array_partes);die;
                if(Yii::$app->request->post('idtarea')){
                    return $this->renderAjax('InformacionPartes', [
                        'idtarea' => $idtarea,
                        'array_partes' => ($array_partes),
                        'proceso' => $proceso,
                    ], false);
                }   

                return array('success' => 1, 'array_partes' => $array_partes);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de herramientas asociadas a una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionherramientasrrhh($idtarea=null, $tar_pol=null, $proceso=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			
			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}

			if(Yii::$app->request->post('tar_pol')){
				$tar_pol = Yii::$app->request->post('tar_pol');
			}

			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			if($idtarea){
				// Herramientas asociadas a la tarea incluida en la ot
				$TareaHerramienta  = TareaHerramienta::find()
					->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
					->orderBy(['id_tarea_herramienta' => SORT_ASC])
				->All();

				$array_herramientas = [];
				foreach ($TareaHerramienta as $key => $value) {
					if($value->proceso == $proceso || $value->proceso == 'cierre'){
						$cantidad_planeacion = $value['cantidad_planeacion'];
						$cantidad_programacion = $value['cantidad_programacion'];
						$cantidad_ejecucion = $value['cantidad_ejecucion'];
						$cantidad_cierre = $value['cantidad_cierre'];
					}else{
						// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
						$cantidad_planeacion = $value->cantidad_planeacion;
						$cantidad_programacion = $value->cantidad_programacion;
						$cantidad_ejecucion = $value->cantidad_ejecucion;
						$cantidad_cierre = $value->cantidad_planeacion;
					}

					$array_herramientas[$value['id_herramienta']] = [
						'id_herramienta' => $value['id_herramienta'],
						'id_tarea_teorica' => $value->tarea->tareaPolitica->id_tarea_teorica,
						'nombre' => trim($value->herramienta->nombre),
						'cantidad_planeacion' => $cantidad_planeacion,
						'cantidad_programacion' => $cantidad_programacion,
						'cantidad_ejecucion' => $cantidad_ejecucion,
						'cantidad_cierre' => $cantidad_cierre,
						'aprobado' => $value['aprobado'],
						'proceso' => $value['proceso'],
					];
				}
				
				// Consultar total asignaciones realizadas
				$AsignacionesRealizadas = TareaHerramienta::find()
					->where("id_tarea=:id_tarea", [":id_tarea" => $idtarea])
					->orderBy(['id_tarea' => SORT_ASC])
				->count();
				
				if(!$TareaHerramienta && $AsignacionesRealizadas ==0){
					// Herramientas asociadas a la tarea teorica en la caracterización
					$id_tarea_teorica = TareaPolitica::findOne($tar_pol);
					$array_herramientas = (new Consultas)->ListaherramientasTareaTeorica($id_tarea_teorica->attributes['id_tarea_teorica']);
				}

				// echo "<pre>array_herramientas = ";print_r($array_herramientas);die;
				
				// echo "<pre>";print_r($array_partes);die;
				if(Yii::$app->request->post('idtarea')){
					return $this->renderAjax('InformacionHerramientas', [
						'idtarea' => $idtarea,
						'array_herramientas' => ($array_herramientas),
						'proceso' => $proceso,
					], false);
				}				

				return array('success' => 1, 'array_herramientas' => $array_herramientas);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacioncomplementariarrhh($idtarea=null, $tar_pol=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;

			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}

			if(Yii::$app->request->post('tar_pol')){
				$tar_pol = Yii::$app->request->post('tar_pol');
			}

			if($idtarea){
				$Tarea = Tarea::find()
					->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
				->One();
				// echo "<pre>";print_r($Tarea);die;

				foreach($Tarea->tareaEstados AS $value){
					if($value->activate == 1){
						$estado = $value->estado->nombre;
						$id_estado = $value->estado->id_estado;
					}
				}

				// Obtener frecuencia tarea politica
				$valor_frecuencia_tarea = null;
				foreach($Tarea->tareaPolitica->tareaPoliticaFrecuencias AS $frecuencia){
					if($frecuencia->activate == 1){
						$valor_frecuencia_tarea = $frecuencia->frecuencia->valor;
					}
				}


				// Si la tarea esta cerrada se debe obtener tarea de la anterior ejecucion
				$cond_tarea = '';
				if($id_estado == Yii::$app->params['estado_cierre']){
					$cond_tarea = "AND tarea.id_tarea < $idtarea AND tarea.fecha_fin < (SELECT fecha_inicio FROM tarea WHERE tarea.id_tarea = $idtarea)";
				}

				// Si se consume desde el modulo control de activos
				if(Yii::$app->request->post('array_data_mov')){
					$BodegaActivo = BodegaActivo::find()
						->innerJoin('tarea', 'bodega_activo.id_tarea = tarea.id_tarea AND tarea.id_tarea_politica=:id_tarea_politica')
						->where("bodega_activo.id_activo=:id_activo AND id_tarea_politica=:id_tarea_politica", [":id_activo" => $Tarea->id_activo, ":id_tarea_politica" => $Tarea->id_tarea_politica])
						->OrderBy('bodega_activo.fecha_creacion desc')
						->limit(1)
					->One();

					$DetalleTransaccion = DetalleTransaccion::find()
						->where("id_detalle_transaccion=:id_detalle_transaccion", [":id_detalle_transaccion" => $BodegaActivo->attributes['id_detalle_transaccion']])
						->limit(1)
					->One();

					// echo "<pre>bodega destino ultima ejecución: ";print_r($BodegaActivo->attributes['id_bodega']); 
					// echo "<pre>bodega destino movimiento actual: ";print_r(json_decode(Yii::$app->request->post('array_data_mov'))->id_destino);
					// echo "<pre>bodega origen ultima ejecución: ";print_r($DetalleTransaccion->attributes['bodega_origen_id']);
					// echo "<pre>bodega origen movimiento actual: ";print_r(json_decode(Yii::$app->request->post('array_data_mov'))->id_origen);

					// Ultima ejecución de la tarea si las bodegas origen y destino son iguales en los movimientos
					$array_ultima_ejecucion = [];
					if($BodegaActivo->attributes['id_bodega'] == json_decode(Yii::$app->request->post('array_data_mov'))->id_destino
						&& $DetalleTransaccion->attributes['bodega_origen_id'] == json_decode(Yii::$app->request->post('array_data_mov'))->id_origen
					){
						$Ultima_ejecucion = Tarea::find()
							->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
							->where("id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo AND id_zona_maquina=:id_zona_maquina $cond_tarea", [":id_tarea_politica" => $Tarea->id_tarea_politica, ":id_activo" => $Tarea->id_activo, ":id_zona_maquina" => $Tarea->id_zona_maquina])
							->OrderBy('tarea.fecha_fin desc')
							->limit(1)
						->One();
						if($Ultima_ejecucion){
							$array_ultima_ejecucion['fecha_fin'] = $Ultima_ejecucion->fecha_fin;
							$array_ultima_ejecucion['valor_variable'] =  $Ultima_ejecucion->valor_var_actual;
							$array_ultima_ejecucion['frecuencia_tarea'] =  $valor_frecuencia_tarea;
							$array_ultima_ejecucion['id_zona_maquina'] =  $Ultima_ejecucion->id_zona_maquina;
						}
					}
				}else{
					// Ultima ejecución de la tarea
					$array_ultima_ejecucion = [];
					$Ultima_ejecucion = Tarea::find()
						->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = '.Yii::$app->params['estado_cierre'])
						->where("id_tarea_politica=:id_tarea_politica AND id_activo=:id_activo AND id_zona_maquina=:id_zona_maquina $cond_tarea", [":id_tarea_politica" => $Tarea->id_tarea_politica, ":id_activo" => $Tarea->id_activo, ":id_zona_maquina" => $Tarea->id_zona_maquina])
						->OrderBy('tarea.fecha_fin desc')
						->limit(1)
					->One();
					if($Ultima_ejecucion){
						$array_ultima_ejecucion['fecha_fin'] = $Ultima_ejecucion->fecha_fin;
						$array_ultima_ejecucion['valor_variable'] =  $Ultima_ejecucion->valor_var_actual;
						$array_ultima_ejecucion['frecuencia_tarea'] =  $valor_frecuencia_tarea;
						$array_ultima_ejecucion['id_zona_maquina'] =  $Ultima_ejecucion->id_zona_maquina;
					}
				}

				$variablesActivo = (new consultas)->variablesVehiculosEmpresa(null, null, $Tarea->id_activo)[$Tarea->id_activo];
				$array_valores_variables = [];
				// $array_valores_variables['valor variable generación plan'] = $Tarea->valor_var_propuesto?number_format($Tarea->valor_var_propuesto):'-';
				// $array_valores_variables['valor variable del activo proyectada a hoy'] = number_format($variablesActivo[$Tarea->id_variable_control]['ValorProy']);
				// $array_valores_variables['valor máx. variable del activo proyectada a hoy'] = isset($variablesActivo[$Tarea->id_variable_control])?number_format($variablesActivo[$Tarea->id_variable_control]['ValorMax']):'-';
				// $array_valores_variables['valor última actualización variable historica'] = isset($variablesActivo[$Tarea->id_variable_control])?number_format($variablesActivo[$Tarea->id_variable_control]['ValorActu']):'-';

				// $Activo = Activo::findOne([$Tarea->id_activo]);
				// $ActivoMayor = Activo::findOne(['id_estructura_arbol' => (new Consultas)->activo_mayor($Activo->id_estructura_arbol)]);
				// echo "<pre>";print_r($ActivoMayor);

				// $variablesActivoMayor = (new consultas)->variablesVehiculosEmpresa($placa=null, $fuente=null, $ActivoMayor->id_activo)[$ActivoMayor->id_activo];
				// // echo "<pre>";print_r($variablesActivoMayor);
				// $cad_data = '';
				// if($variablesActivoMayor){
					// foreach($variablesActivoMayor AS $keypos => $datapos){
						// // echo $keypos;
						// if($keypos != 'placa'){
							// if(is_array($datapos)){
								// // echo "<pre>";print_r($datapos);
								// $cad_data.= '<li>Fecha Actualización: <u>'.date_format(date_create($datapos['fecha_inferior']), 'Y-m-d').'</u>';
								// $cad_data.= ' valor: <u>'.TRIM($datapos['ValorActu']).' '.TRIM($datapos['nombre_variable']).'</u></li>';			
							// }
						// }
					// }
				// }

				$array_data_activo_mayor_padre['activo'] = TRIM($ActivoMayor->codigo).' - '.TRIM($ActivoMayor->nombre);
				$array_data_activo_mayor_padre['variable control'] = $cad_data;

				$Novedad = Alistamiento::findOne(['id_alistamiento' => $Tarea->attributes['id_alistamiento']]);
				$array_data_tarea[$idtarea] = [
					'tiposeguridadcomponente' => $Tarea->tareaPolitica->tareaTeorica->tipoSeguridadComponente->nombre,
					'estado' => $estado,
					'id_estado' => $id_estado,
					'sintoma' => $Tarea->id_sintoma.'=>'.$Tarea->sintoma->nombre,
					'zona_maquina' => $Tarea->id_zona_maquina.'=>'.$Tarea->zonaMaquina->nombre,
					'prioridad' => $Tarea->id_prioridad.'=>'.$Tarea->prioridad->nombre,
					'causa_basica' => $Tarea->id_causa_basica.'=>'.$Tarea->causaBasica->nombre,
					'causa_inmediata' => $Tarea->id_causa_inmediata?$Tarea->id_causa_inmediata.'=>'.$Tarea->causaInmediata->nombre:null,
					'observacion' => $Tarea->observacion,
					'array_evidencias' =>(new Consultas)->soportesTarea($idtarea),
					'array_ultima_ejecucion' => $array_ultima_ejecucion,
					'array_valores_variables' => $array_valores_variables,
					'array_data_activo_mayor_padre' => $array_data_activo_mayor_padre,
					'reportenov' => $Tarea->attributes['id_alistamiento'].'=>'.$Novedad->attributes['novedad'],
				];

				$TareaPolitica = TareaPolitica::find()
					->where("activate=:activate AND id_tarea_politica=:id_tarea_politica", [":id_tarea_politica" => $tar_pol, ":activate" => 1])
				->All();
				$array_complementaria = [];
				foreach ($TareaPolitica as $tarpol => $data_tarpol) {
					$array_complementaria['agrupacion_tarea'] = $data_tarpol->tareaTeorica->agrupacion_tarea;
					$array_complementaria['tiempo_paro'] = $Tarea->tiempo_paro;

					if($id_estado == Yii::$app->params['estado_cierre'])
						$array_complementaria['tiempo_desplazamiento'] = $Tarea->tiempo_desplazamiento;
					else
						$array_complementaria['tiempo_desplazamiento'] = $data_tarpol->tareaTeorica->tiempo_desplazamiento;

					$array_complementaria['politica_manto'] = $data_tarpol->politica->nombre;
					$array_complementaria['tipo_politica'] = $data_tarpol->tipoPolitica ->nombre;
					foreach ($data_tarpol->tareaPoliticaFrecuencias as $key => $data) {
						if($data->activate == 1){
							$array_complementaria['frecuencia'] = $data->frecuencia->nombre;
						}
					}

					foreach ($data_tarpol->causaInmediataTareaPoliticas as $key => $data) {
						if($data->activate == 1){
							$array_complementaria['caus_inme'][$data->id_causa_inmediata] = $data->causaInmediata->nombre;
						}
					}

					foreach ($data_tarpol->causaBasicaTareaPoliticas as $key => $data) {
						if($data->activate == 1){
							$array_complementaria['caus_basi'][$data->id_causa_basica] = $data->causaBasica->nombre;
						}
					}

					foreach ($data_tarpol->zonaMaquinaTareaPoliticas as $key => $data) {
						if($data->activate == 1){
							$array_complementaria['zona_maqu'][$data->id_zona_maquina] = $data->zonaMaquina->nombre;
						}
					}

					foreach ($data_tarpol->permisoTrabajoTareaPoliticas as $key => $data) {
						if($data->activate == 1){
							$array_complementaria['perm_trab'][$data->id_permiso_trabajo] = [
								'nombre' => $data->permisoTrabajo->nombre
							];
						}
					}

					foreach ($data_tarpol->tareaTeorica->planTrabajoTareaTareaTeoricas as $key => $data) {
						foreach($data->planTrabajoTarea->documentos AS $doc){
							if($doc->activate == 1)
								$archivo = $doc->nombre;
						}
						
						if($data->activate == 1){
							$array_complementaria['plan_trab'][$data->id_plan_trabajo_tarea] = [
								'nombre' => $data->planTrabajoTarea->nombre,
								'archivo' => '/uploads/tareas/'.$archivo,
							];
						}
					}
				}

				// echo "<pre>array_complementaria = ";print_r($array_complementaria);
				// echo "<pre>array_data_tarea = ";print_r($array_data_tarea);
				// die;
				if(Yii::$app->request->post('idtarea')){
					return $this->renderAjax('AgregarComplementaria', [
						'idtarea' => $idtarea,
						'array_complementaria' => $array_complementaria,
						'array_data_tarea' => $array_data_tarea,
					], false);
				}

				return array('success' => 1, 'array_complementaria' => $array_complementaria, 'array_data_tarea' => $array_data_tarea);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de evidencias asociadas a una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionevidenciasrrhh($idtarea=null, $proceso=null, $permisos=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			
			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}

			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			if(Yii::$app->request->post('idtarea')){
				$permisos = Yii::$app->request->post('permisos');
			}

			if($idtarea){
				$array_evidencias = [];
				$array_evidencias = (new Consultas)->evidenciasTareaOrden($idtarea);
				// echo "<pre>";print_r($array_evidencias);die;

				if(Yii::$app->request->post('idtarea')){
					
					// echo "<pre>";print_r(json_decode($permisos, true));die;
					
					return $this->renderAjax('InformacionEvidencias', [
						'idtarea' => $idtarea,
						'array_evidencias' => $array_evidencias,
						'proceso' => $proceso,
						'permisos' => json_decode($permisos, true),
					], false);
				}

				return array('success' => 1, 'array_evidencias' => $array_evidencias);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de monitoreo de una tarea solicitada
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionmonitoreotarearrhh($idtarea=null, $proceso=null){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;

			if(Yii::$app->request->post('idtarea')){
				$idtarea = Yii::$app->request->post('idtarea');
			}

			if(Yii::$app->request->post('proceso')){
				$proceso = Yii::$app->request->post('proceso');
			}

			$array_complementaria = [];
			if($idtarea){
				$Tarea = Tarea::find()
					->where("id_tarea=:id_tarea AND activate=:activate", [":id_tarea" => $idtarea, ":activate" => 1])
				->One();
				// echo "<pre>";print_r($Tarea);

                // echo "<pre>";print_r($Tarea->tareaPolitica->id_politica);
                // Solo aplica para preventivo frecuencia variable
                if($Tarea->tareaPolitica->id_politica == 1){
                    $array_monitoreo = [];
    				$ParteMarca = ParteMarca::find()
    					->where("id_parte_marca=:id_parte_marca AND activate=:activate", [":id_parte_marca" => $Tarea->activo->id_parte_marca, ":activate" => 1])
    				->One();
    				// echo "<pre>";print_r($ParteMarca);die;

					foreach($Tarea->tareaPolitica->tareaPoliticaMonitoreoCondicions AS $datatarpolmoco){
						if($datatarpolmoco->activate == 1 && !$MonitoreoCondicion){
							$MonitoreoCondicion = MonitoreoCondicion::find()
								->where("id_monitoreo_condicion=:id_monitoreo_condicion AND id_sistema_medida=:id_sistema_medida AND activate=:activate", [":id_monitoreo_condicion" => $datatarpolmoco->id_monitoreo_condicion, ':id_sistema_medida' => $ParteMarca->unidad_medida_id, ":activate" => 1])
							->One();
						}
					}

    				$fecha_actualizacion = null; $valor_actualizacion= null;
    				foreach($Tarea->activo->valorMonitoreoCondicionActivos AS $data_moco){
    					if($data_moco->activate == 1){
    						$fecha_actualizacion = $data_moco->fecha_creacion;
    						$valor_actualizacion = $data_moco->valor_desgaste;
    					}
    				}

					$data_inspeccion = ValorMonitoreoCondicionActivo::findOne(['id_tarea' => $idtarea]);
					if($data_inspeccion){
						$valor_interno = $data_inspeccion->attributes['valor_interno'];
						$valor_central = $data_inspeccion->attributes['valor_central'];
						$valor_externo = $data_inspeccion->attributes['valor_externo'];
						$presion_inflado = $data_inspeccion->attributes['presion_inflado'];
						$valor_actualizacion = $data_inspeccion->attributes['valor_desgaste'];
					}

    				// echo "<pre>";print_r($MonitoreoCondicion);// die;
    				$array_monitoreo = [
    					'id_monitoreo_condicion' => $MonitoreoCondicion->id_monitoreo_condicion,
    					'nombre_monitoreo' => $MonitoreoCondicion->nombre,
    					'id_unidad_medida' => $MonitoreoCondicion->sistemaMedida->id_sistema_medida,
    					'unidad_medida' => $MonitoreoCondicion->sistemaMedida->nombre,
    					'valor_nuevo' => $ParteMarca->valor_nuevo,
    					'valor_limite' => $ParteMarca->valor_limite,
						'valor_interno' => $valor_interno,
						'valor_central' => $valor_central,
						'valor_externo' => $valor_externo,
						'presion_inflado' => $presion_inflado,
    					'fecha_actualizacion' => $fecha_actualizacion,
    					'valor_actualizacion' => $valor_actualizacion,
    				];
    				// echo "<pre>array_monitoreo ";print_r($array_monitoreo);die;
    				
    				if(Yii::$app->request->post('idtarea')){
    					return $this->renderAjax('AgregarMonitoreo', [
    						'idtarea' => $idtarea,
    						'array_monitoreo' => $array_monitoreo,
    						'proceso' => $proceso,
    					], false);
    				}

                    return array('success' => 1, 'array_monitoreo' => $array_monitoreo);
                }

			}

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de empleados asociados a una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionempleadootrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post()){
				// empleados asociadas a la tarea incluida en la ot
				$OrdenTrabajoEmpleado = OrdenTrabajoEmpleado::find()
					// ->where("id_orden_trabajo IN (".Yii::$app->request->post('id_orden_trabajo').") AND activate=:activate", [":activate" => 1])
					->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo'), ":activate" => 1])
					->orderBy(['id_orden_trabajo_empleado' => SORT_ASC])
				->All();
				$array_empleados = [];
				foreach ($OrdenTrabajoEmpleado as $key => $value) {
					if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
						$tiempo_planeacion = $value->tiempo_planeacion;
						$tiempo_programacion = $value->tiempo_programacion;
						$tiempo_ejecucion = $value->tiempo_ejecucion;
						$tiempo_cierre = $value->tiempo_cierre;
					}else{
						// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
						$tiempo_planeacion = $value->tiempo_planeacion;
						$tiempo_programacion = $value->tiempo_programacion;
						$tiempo_ejecucion = $value->tiempo_ejecucion;
						$tiempo_cierre = $value->tiempo_planeacion;
					}

					$array_empleados[$value->id_empleado] = [
						'nombre_empleado' => trim($value->empleado->nombre).' '.trim($value->empleado->apellido),
						'tiempo_planeacion' => $tiempo_planeacion,
						'tiempo_programacion' => $tiempo_programacion,
						'tiempo_ejecucion' => $tiempo_ejecucion,
						'tiempo_cierre' => $tiempo_cierre,
						'aprobado' => $value->aprobado,
						'proceso' => $value->proceso,
					];
				}

				$count = count(explode(',',Yii::$app->request->post('id_orden_trabajo')) ?? []);
				if($count > 1){
					$array_empleados = [];
				}

				// echo "<pre>array_empleados ";print_r($array_empleados); die;
				if($array_empleados){
					return $this->renderAjax('InformacionEmpleadoOt', [
						'id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'),
						'array_empleados' => $array_empleados,
						'proceso' => Yii::$app->request->post('proceso'),
					]);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de partes asociadas a una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionpartesotrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());// die;
			if(Yii::$app->request->post()){
				// Partes asociadas a la tarea incluida en la ot
				$OrdenTrabajoParte = OrdenTrabajoParte::find()
					->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo'), ":activate" => 1])
					->orderBy(['id_orden_trabajo' => SORT_ASC])
				->All();
				$array_partes = [];
				foreach ($OrdenTrabajoParte as $key => $value) {
					if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
						$cantidad_planeacion = $value['cantidad_planeacion'];
						$cantidad_programacion = $value['cantidad_programacion'];
						$cantidad_ejecucion = $value['cantidad_ejecucion'];
						$cantidad_cierre = $value['cantidad_cierre'];
					}else{
						// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
						$cantidad_planeacion = $value->cantidad_planeacion;
						$cantidad_programacion = $value->cantidad_programacion;
						$cantidad_ejecucion = $value->cantidad_ejecucion;
						$cantidad_cierre = $value->cantidad_planeacion;
					}

					if($value->parteMarca->referencia_alterna && $value->parteMarca->activate == 1){
						$id = 'PM-'.$value['id_parte_marca'];
						$referencia_inteligente = trim($value->parteMarca->parte->referencia_inteligente);
						$nombre = trim($value->parteMarca->parte->nombre);
						$extension = trim($value->parteMarca->referencia_alterna);
					}else{
						$id = 'P-'.$value['id_parte'];
						
						$referencia_inteligente = $value->parte->referencia_inteligente;
						$nombre = $value->parte->nombre;
						$extension = '%';
					}

					$cantidad_disponible = 0;
					$array_errores = [];
                    if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
                        if(TRIM($value->parteMarca->marca_id)){
							// Validar disponibilidad WS SIESA
							$objetos = new FuncionesController();
							$resp = json_decode($objetos->disponibilidadWSSIESA());
							// echo "<pre>";print_r($resp);die('fin');
							if($resp->success == 0){
								Yii::error($resp->msg, "error", "application.controller.HumanoController");
								$array_errores = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
								return array('success' => 0, 'array_errores' => $array_errores);
							}

							try {
								//--------------------------------- CONSULTA INVENTARIO DE UN PARTE DADA
								$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
								$pvstrxmlParametros = '
									<Consulta>
										<NombreConexion>'.Yii::$app->params['consumo_ws_siesa']['NombreConexion'].'</NombreConexion>
										<IdCia>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</IdCia> 
										<IdProveedor>'.Yii::$app->params['consumo_ws_siesa']['IdProveedor'].'</IdProveedor>
										<IdConsulta>INVENTARIO</IdConsulta> 
										<Usuario>'.Yii::$app->params['consumo_ws_siesa']['Usuario'].'</Usuario> 
										<Clave>'.Yii::$app->params['consumo_ws_siesa']['Clave'].'</Clave> 
										<Parametros>
											<p_id>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</p_id>
											<p_bod>'.Yii::$app->params['bodegas_busqueda_repuestos'][0].'</p_bod> 
											<p_ref>'.TRIM($referencia_inteligente).'</p_ref>
											<p_ext>'.TRIM(htmlspecialchars($extension)).'</p_ext>
										</Parametros>
									</Consulta>
								';
								$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros'=>$pvstrxmlParametros));
							} catch (\Exception $sp) {
								// echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');
								Yii::error("Error Consulta partes SIESA ".  $sp, "error", "application.controller.HumanoController");
								$array_errores = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>Error consulta partes conexión siesa</b></label></div></div>';
								return array('success' => 0, 'array_errores' => $array_errores);
							}

                            // echo "<pre>";print_r($result->EjecutarConsultaXMLResult);
                            $a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
                            // print_r($a);die;
                            $cantidad_disponible = round($a['NewDataSet']['Resultado']['f_cant_disponible'],2);
                        }else{
                            $cantidad_disponible = 'ND';
                        }
                    }

					$array_partes[$id] = [
						'nombre' => $referencia_inteligente.' - '.$nombre.' '.'('.$extension.')',
						'cantidad_inventario' => $cantidad_disponible,
						'cantidad_planeacion' => $cantidad_planeacion,
						'cantidad_programacion' => $cantidad_programacion,
						'cantidad_ejecucion' => $cantidad_ejecucion,
						'cantidad_cierre' => $cantidad_cierre,
						'aprobado' => $value['aprobado'],
						'proceso' => $value['proceso'],
					];
				}

				$count = count(explode(',',Yii::$app->request->post('id_orden_trabajo')) ?? []);
				if($count > 1){
					$array_partes = [];
				}

				// echo "<pre>";print_r($array_partes);die;
				if($array_partes){
					return $this->renderAjax('InformacionPartesOt', [
						'id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'),
						'array_partes' => $array_partes,
						'proceso' => Yii::$app->request->post('proceso'),
					]);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de herramientas asociadas a una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionherramientasotrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post()){
				// Herramientas asociadas a la tarea incluida en la ot
				$OrdenTrabajoHerramienta = OrdenTrabajoHerramienta::find()
					->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo'), ":activate" => 1])
					->orderBy(['id_orden_trabajo_herramienta' => SORT_ASC])
				->All();
				$array_herramientas = [];
				foreach ($OrdenTrabajoHerramienta as $key => $value) {
					if($value->proceso == Yii::$app->request->post('proceso') || $value->proceso == 'cierre'){
						$cantidad_planeacion = $value['cantidad_planeacion'];
						$cantidad_programacion = $value['cantidad_programacion'];
						$cantidad_ejecucion = $value['cantidad_ejecucion'];
						$cantidad_cierre = $value['cantidad_cierre'];
					}else{
						// Modulo programacion y ejecucion no existe por eso se pone info de planeacion en cierre
						$cantidad_planeacion = $value->cantidad_planeacion;
						$cantidad_programacion = $value->cantidad_programacion;
						$cantidad_ejecucion = $value->cantidad_ejecucion;
						$cantidad_cierre = $value->cantidad_planeacion;
					}

					$array_herramientas[$value['id_herramienta']] = [
						'id_herramienta' => $value['id_herramienta'],
						'nombre' => trim($value->herramienta->nombre),
						'cantidad_planeacion' => $cantidad_planeacion,
						'cantidad_programacion' => $cantidad_programacion,
						'cantidad_ejecucion' => $cantidad_ejecucion,
						'cantidad_cierre' => $cantidad_cierre,
						'aprobado' => $value['aprobado'],
						'proceso' => $value['proceso'],
					];
				}

				$count = count(explode(',',Yii::$app->request->post('id_orden_trabajo')) ?? []);
				if($count > 1){
					$array_herramientas = [];
				}

				// echo "<pre>array_herramientas = ";print_r($array_herramientas);die;
				if($array_herramientas){
					return $this->renderAjax('InformacionHerramientasOt', [
						'id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'),
						'array_herramientas' => $array_herramientas,
						'proceso' => Yii::$app->request->post('proceso'),
					]);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de herramientas asociadas a una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacioncomplementariaotrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post()){

				$OrdenTrabajo = OrdenTrabajo::find()
					->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo')])
				->One();
				// echo "<pre>";print_r($OrdenTrabajo->ordenTrabajoEstados);// die;
				$array_complementaria = [];
				foreach($OrdenTrabajo->ordenTrabajoEstados AS $value){
					if($value->activate == 1){
						$array_complementaria['estado'] = $value->estado->nombre;
						$array_complementaria['id_estado'] = $value->estado->id_estado;
					}
				}
				$array_complementaria['observacion'] = $OrdenTrabajo->attributes['observacion'];

				// echo "<pre>array_complementaria = ";print_r($array_complementaria);die;
				if($array_complementaria){
					return $this->renderAjax('AgregarComplementariaOt', [
						'array_complementaria' => ($array_complementaria),
						'permisos' => Yii::$app->request->post('permisos'),
                        'idtarea' => Yii::$app->request->post('idtarea'),
						'data_usuario_cierre' => Yii::$app->request->post('data_usuario_cierre'),
						'proceso' => Yii::$app->request->post('proceso'),
					]);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de evidencias asociadas a una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacionevidenciasotrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post()){
				$array_evidencias = [];
				$array_evidencias = (new Consultas)->evidenciasOrden(Yii::$app->request->post('id_orden_trabajo'));
				// echo "<pre>";print_r($array_evidencias);die;
				return $this->renderAjax('InformacionEvidenciasOt', [
					'id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'),
					'array_evidencias' => $array_evidencias,
					'proceso' => Yii::$app->request->post('proceso'),
					'permisos' => Yii::$app->request->post('permisos'),
				]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de costos asociados en una orden de trabajo
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformacioncostosotrrhh(){
        try {
	        date_default_timezone_set('America/Bogota');

            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }			

            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			if(Yii::$app->request->post()){
				$array_data_partes = [];$array_data_ot = [];$array_data_ot_tar = [];
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);die('fin');
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.SuministrosController");
						return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
					}

					$id_estado = 1;
					$parametros_sa = "
						<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
						<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
						<p_dent>".Yii::$app->params['id_codigo_ead_siesa']."</p_dent>
						<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
						<p_est>".$id_estado."</p_est>
						<p_tar>%</p_tar>
					";

					try {
						//---------------------------------CONSULTA INFORMACIÓN SALIDAS EN SIESA
						$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));

						$pvstrxmlParametros_sa = "
							<Consulta>
								<NombreConexion>".Yii::$app->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<IdProveedor>".Yii::$app->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
								<IdConsulta>COSTOSASOCIADOSOT</IdConsulta>
								<Usuario>".Yii::$app->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".Yii::$app->params['consumo_ws_siesa']['Clave']."</Clave>
								<Parametros>
									".$parametros_sa."
								</Parametros>
							</Consulta>
						";
						$result_sa = $client->EjecutarConsultaXML(array('pvstrxmlParametros'=>$pvstrxmlParametros_sa));
					} catch (\Exception $sp) {
						echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');
						Yii::error("Error Consulta salidas SIESA ".  $sp, "error", "application.controller.HumanoController");
						return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">Error consulta salidas en siesa</em></label>'));
						exit();
					}

					// Validar que tenga salidas de almacen
					$resp = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros_sa));
					$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>$pvstrxmlParametros_sa => <br/>resp_sa = ";print_r($resp); // die;

					// Salida con varias partes
					if($resp[0]['orden_interno']){
						$array_data_partes = $resp;
					}

					// Salida con una sola parte
					if($resp['orden_interno']){
						$array_data_partes[] = $resp;
					}

					// echo "<pre>array_data_partes = ";print_r($array_data_partes);// die;
					foreach($array_data_partes AS $data_respuesta){
						$p = explode('||', $data_respuesta['f470_notas']);
						$p1 = explode('=', $p[0]);

						$datatarea = Tarea::findOne($p1[1]);
						$data_respuesta['tarea'] = $datatarea->tareaPolitica->id_tarea_teorica;

						// Obtener persona que genero ROT
						$rot = Usuario::find()
							->innerJoin('detalle_transaccion_parte','
								detalle_transaccion_parte.usuario_id = usuario.id AND detalle_transaccion_parte.activate = 1
							')
							->Where('codigo_doc=:codigo_doc AND orden_trabajo_id=:orden_trabajo_id',[':codigo_doc' => $data_respuesta['f350_referencia'], 'orden_trabajo_id' => Yii::$app->request->post('id_orden_trabajo')])
						->One();

						$data_respuesta['generador_rot'] =  TRIM($rot->empleados[0]->nombre).' '.TRIM($rot->empleados[0]->apellido);
						$array_data_ot[] = $data_respuesta;

						// Si tiene id_tarea asociada
						if(TRIM($p1[1])){
							// echo '<br/>\n'.TRIM($p1[1]).' == '.Yii::$app->request->post('id_tarea');
							if(TRIM($p1[1]) == Yii::$app->request->post('id_tarea')){
								$array_data_ot_tar[] = $data_respuesta;
							}							
						}
					}
				}else{
					// Si no esta el ws habilitado
					$datacostos = (new Consultas)->consultarCostosOt(Yii::$app->request->post('id_orden_trabajo'));
// echo "<pre>datacostos = ";print_r($datacostos);die;
					foreach($datacostos AS $key => $costos){
						$array_data_ot[$key] = $costos;

						// Si tiene id_tarea asociada
						if($costos['f470_notas'] == Yii::$app->request->post('id_tarea')){
							$array_data_ot_tar[$key] = $costos;
						}
					}
				}
// echo "<pre>array_data_ot = ";print_r($array_data_ot);
// echo "<pre>array_data_ot_tar = ";print_r($array_data_ot_tar);
// die('----');
				return json_encode(
					array(
						'ot' => $this->renderAjax('InformacionCostosOt', ['array_data_partes' => $array_data_ot]),
						'tarea' => $this->renderAjax('InformacionCostosOtTar', ['array_data_partes' => $array_data_ot_tar]),
						'cant_items_consumidos_tarea' => count($array_data_ot_tar)
					)
				);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de todos los empleados 
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformaciongeneralempleadosrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// Consulta general empleados
			$array_general_empleado = Yii::$app->cache->get('Informaciongeneralempleados'.Yii::$app->request->baseUrl);
			if ($array_general_empleado === false) {
				$empleados = (new Consultas)->Empleadoscargo();
				$array_general_empleado = [];
				foreach ($empleados as $key => $value) {
					$array_general_empleado[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
				}
				Yii::$app->cache->set('Informaciongeneralempleados'.Yii::$app->request->baseUrl, $array_general_empleado, 172800);
			}
	
			// echo "<pre>";print_r($array_general_empleado);die;
			return $this->renderAjax('AgregarEmpleadosOt', [
				'lista_empleados' => $array_general_empleado,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de todos las partes 
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformaciongeneralpartesrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// Consulta general partes
			$array_general_parte = Yii::$app->cache->get('actionInformaciongeneralpartes'.Yii::$app->request->baseUrl);
			if ($array_general_parte === false) {
				$Partes = Parte::find()
					->select('id_parte, referencia_inteligente, nombre')
					->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
				->All();
				$array_general_parte = [];
				$cant_marcas = 0;
				if($Partes){
					foreach ($Partes as $key => $value) {
						foreach ($value->parteMarcas AS $key1 => $parteMarcas) {
							if($parteMarcas){
								if($parteMarcas->activate == 1){
									$array_general_parte['PM-'.$parteMarcas->id_parte_marca] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
								}
								$cant_marcas++;
							}else{
								$array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre);
							}
						}
					}

					if($cant_marcas == 0){
						$array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre);
					}
				}
				Yii::$app->cache->set('actionInformaciongeneralpartes'.Yii::$app->request->baseUrl, $array_general_parte, 172800);
			}
	
			// echo "<pre>";print_r($array_general_parte);die;
			return $this->renderAjax('AgregarPartesOt', [
				'lista_partes' => $array_general_parte,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta informacion de todos las herramientas 
	* Se usa en proceso gestion mantenimiento.
	**/
    public function actionInformaciongeneralherramientasrrhh(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// Consulta general partes
			$array_general_herramientas = Yii::$app->cache->get('actionInformaciongeneralherramientas'.Yii::$app->request->baseUrl);
			if ($array_general_herramientas === false) {
				$herramientas = Herramienta::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy('nombre')
				->All();
				$array_general_herramientas = [];
				foreach ($herramientas as $key => $value) {
					$array_general_herramientas[$value['id_herramienta']] = trim($value['nombre']);
				}
				Yii::$app->cache->set('actionInformaciongeneralherramientas'.Yii::$app->request->baseUrl, $array_general_herramientas, 120);
			}
	
			// echo "<pre>";print_r($array_general_herramientas);die;
			return $this->renderAjax('AgregarHerramientasOt', [
				'lista_herramientas' => $array_general_herramientas,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Se consulta estado orden de trabajo.
	* Se usa en gestion de mantenimiento.
	**/
    public function actionEstadordenrrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post()){
				$estado = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'), 'activate' => 1]);
				// echo "<pre>";print_r($estado->id_estado);die;
				return json_encode(array('success' => 1, 'msg' => null, 'estado' => $estado->id_estado));exit;              
            }
			return json_encode(array('success' => 0, 'msg' => '<label>No se envió información orden trabajo para consultar</label>', 'estado' => null));exit; 

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.HumanoController");
        }
    }

    //Se crea formato orden de trabajo
    public function actionOrdentrabajorrhh(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            $data_model = (array)json_decode(base64_decode(Yii::$app->request->get('model')));

			$datos_solicitud = [
				'id_orden_trabajo' => $data_model['id_orden_trabajo'],
				'estado' => $data_model['estado'],
				'fecha_inicio' => $data_model['fecha_inicio'],
				'fecha_fin' => $data_model['fecha_fin'],
				'observacion' => $data_model['observacion'],
			];
			
			$array_data_tareas = [];
			$array_data_repuestos = [];
			$array_data_empleados = [];
			$array_data_herramientas = [];
			$array_data_permiso_trabajo = [];
			$array_data_plan_trabajo = [];
            $Tarea = Tarea::find()
				->innerJoin('tarea_politica', 'tarea_politica.id_tarea_politica = tarea.id_tarea_politica')
				->innerJoin('tarea_teorica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
                ->where("id_orden_trabajo=:id_orden_trabajo", ["id_orden_trabajo" => $data_model['id_orden_trabajo']])
				->orderBy('complemento ASC')
            ->All();
			$tiempo_total_ejecucion = 0;
            foreach ($Tarea as $key => $value) {
				$datos_solicitud['id_solicitud_infomante'] = $value->solicitudTrabajo->id_solicitud_infomante;
				// echo "<pre>";print_r($value->solicitudTrabajo);die;
				
				foreach($value->tareaEstados AS $data_fechas_tarea){
					if($id_estado_tarea <> Yii::$app->params['estado_cierre']){
						$fini = $data_fechas_tarea->fecha_inicio;
						$ffin = $data_fechas_tarea->fecha_fin;;
					}
					
					if($data_fechas_tarea->activate == 1){
						$id_estado_tarea = $data_fechas_tarea->id_estado;

						if($id_estado_tarea == Yii::$app->params['estado_cierre']){
							$finicio_tarea_plan = $fini;
							$ffin_tarea_plan = $ffin;

							$finicio_tarea_cierre = $data_fechas_tarea->fecha_inicio;
							$ffin_tarea_cierre = $data_fechas_tarea->fecha_fin;
						}else{
							$finicio_tarea_plan = $data_fechas_tarea->fecha_inicio;
							$ffin_tarea_plan = $data_fechas_tarea->fecha_fin;

							$finicio_tarea_cierre = null;
							$ffin_tarea_cierre = null;
						}
					}
				}

				$var_control = null;
				// Tarea politica correctiva
				if($value->tareaPolitica->id_politica == 3){
					$var_control = $value->tareaPolitica->variableControl->nombre;	
				}else{
					foreach($value->tareaPolitica->tareaPoliticaFrecuencias AS $data){
						if($data->activate == 1){
							$VariableControl = VariableControl::findOne(['id_sistema_medida' => $data->frecuencia->id_sistema_medida]);
							$var_control = $VariableControl->nombre;
						}
					}
				}

				$array_data_tareas[$value->id_tarea] = [
					'nombre' => TRIM($value->tareaPolitica->tareaTeorica->accion->nombre).' '.(($value->tareaPolitica->tareaTeorica->id_parte)?TRIM($value->tareaPolitica->tareaTeorica->parte->nombre):TRIM($value->tareaPolitica->tareaTeorica->complemento0->nombre)),
					'id_tarea' => $value->tareaPolitica->id_tarea_teorica,
					'fecha_inicio' => $value->fecha_inicio,
					'fecha_fin' => $value->fecha_fin,
					'nro_ejecuciones' => $value->tareaPolitica->tareaTeorica->ejecuciones,
					'zona_maquina' => $value->zonaMaquina->nombre,
					'activo' => $value->activo->codigo.' '.$value->activo->placa,
					'tiempo_caracterizacion' => $value->tareaPolitica->tareaTeorica->tiempo_ejecucion,
					'variable' => $var_control,
					'valor_variable' => $value->valor_var_actual,
					'tipo_seguridad' => $value->tareaPolitica->tareaTeorica->tipoSeguridadComponente->nombre,
					'observacion' => $value->observacion,
					'id_estado_tarea' => $id_estado_tarea,
				];

				foreach($value->tareaEmpleados AS $data_empleado){
					if($data_empleado->activate == 1){
						$tiempo = $data_empleado->tiempo_planeacion;
						$hpla = floor($tiempo);
						$mpla = floor(($tiempo - floor($tiempo))*60);
						$tpla = ($hpla<10?('0'.$hpla):$hpla).':'.($mpla<10?('0'.$mpla):$mpla).':00';

						$tiempo = $data_empleado->tiempo_cierre;
						$hcie = floor($tiempo);
						$mcie = round(($tiempo - floor($tiempo))*60);
						$tcie = ($hcie<10?('0'.$hcie):$hcie).':'.($mcie<10?('0'.$mcie):$mcie).':00';

						// echo "<br/>id_tarea_teorica = ".$value->tareaPolitica->id_tarea_teorica.' = ';
						// echo "<br/>===========>".$data_empleado->tiempo_planeacion.' : '.gmdate('H:i:s', floor($data_empleado->tiempo_planeacion * 3600)).' : '.$tpla;
						// echo "<br/>===========>".$data_empleado->tiempo_cierre.' : '.gmdate('H:i:s', floor($data_empleado->tiempo_cierre * 3600)).' : '.$tcie;

						$array_data_empleados[] = [
							'id_tarea' => $value->tareaPolitica->id_tarea_teorica,
							'nombre' => trim($data_empleado->empleado['nombre']).' '.trim($data_empleado->empleado['apellido']),
							'fecha_inicio' => $finicio_tarea_plan,
							'fecha_fin' => $ffin_tarea_plan,
							// 'tiempo_planeacion' => $data_empleado->tiempo_planeacion,
							'tiempo_planeacion' => $tpla,
							'fecha_inicio_cierre' => $finicio_tarea_cierre,
							'fecha_fin_cierre' => $ffin_tarea_cierre,
							'tiempo_cierre' => ($id_estado_tarea == Yii::$app->params['estado_cierre'])?$tcie:null,
							'id_estado_tarea' => $id_estado_tarea,
						];

						if($id_estado_tarea == Yii::$app->params['estado_cierre']){
							$tiempo_total_ejecucion+=$data_empleado->tiempo_cierre;
						}else{
							$tiempo_total_ejecucion+=$data_empleado->tiempo_planeacion;
						}
						// die('--'.$tiempo_total_ejecucion);
					}
				}

				foreach($value->tareaParteMarca AS $data_parte){
					if($data_parte->activate == 1){
						$array_data_repuestos[] = [
							'id_tarea' => $value->tareaPolitica->id_tarea_teorica,
							'nombre' => TRIM($data_parte->parte->referencia_inteligente).' - '.TRIM($data_parte->parte->nombre).' ('.TRIM($data_parte->parteMarca->referencia_alterna).')',
							'unidad_medida' => $data_parte->parte->unidadMedidaCompra->nombre,
							'cantidad_planeacion' => $data_parte['cantidad_planeacion'],
							'cantidad_cierre' => $data_parte['cantidad_cierre'],
							'id_estado_tarea' => $id_estado_tarea,
						];
					}
				}

				foreach($value->tareaHerramienta AS $key => $data_herramientas){
					if($data_herramientas->activate == 1){
						$array_data_herramientas[$key] = [
							'id_tarea' => $value->tareaPolitica->id_tarea_teorica,
							'nombre' => TRIM($data_herramientas->herramienta->nombre),
							'unidad_medida' => 'UNIDAD',
							'cantidad_planeacion' => $data_herramientas->cantidad_planeacion,
							'cantidad_cierre' => $data_herramientas->cantidad_cierre,
							'id_estado_tarea' => $id_estado_tarea,
						];
					}
				}

				foreach($value->tareaPolitica->permisoTrabajoTareaPoliticas AS $key => $data_permiso_trabajo){
					if($data_permiso_trabajo->activate == 1){
						$array_data_permiso_trabajo[$key] = [
							'id_tarea' => $value->tareaPolitica->id_tarea_teorica,
							'nombre' => TRIM($data_permiso_trabajo->permisoTrabajo->nombre),
						];
					}
				}
				
				foreach($value->tareaPolitica->tareaTeorica->planTrabajoTareaTareaTeoricas AS $key => $data_plan_trabajo){
					// echo "<pre>";print_r($data_plan_trabajo);die;
					if($data_plan_trabajo->activate == 1){
						$array_data_plan_trabajo[$key] = [
							'id_tarea' => $data_plan_trabajo->id_tarea_teorica,
							'nombre' => TRIM($data_plan_trabajo->planTrabajoTarea->nombre),
						];
					}
				}

            /*
				// $soportes = SoporteAlistamiento::find()
					// ->select('nombre, id_alistamiento')
					// ->where("id_alistamiento=:id_alistamiento", [":id_alistamiento" =>  $data->id_alistamiento])
				// ->All();
				// foreach ($soportes as $value) {
					// $array_soportes[$value['id_alistamiento']][] = $value['nombre'];
				// }
            */
			}

			// Datos ot
            $OrdenTrabajo = OrdenTrabajo::find()
                ->where("id_orden_trabajo=:id_orden_trabajo", ["id_orden_trabajo" => $data_model['id_orden_trabajo']])
            ->One();

			foreach($OrdenTrabajo->ordenTrabajoEstados AS $data_fechas_ot){
				if($data_fechas_ot->id_estado <> Yii::$app->params['estado_cierre']){
					$fini = $data_fechas_ot->fecha_inicio;
					$ffin = $data_fechas_ot->fecha_fin;
				}

				if($data_fechas_ot->activate == 1){
					$id_estado_ot = $data_fechas_ot->id_estado;

					if($id_estado_ot == Yii::$app->params['estado_cierre']){
						$finicio_ot_plan = $fini;
						$ffin_ot_plan = $ffin;

						$finicio_ot_cierre = $data_fechas_ot->fecha_inicio;
						$ffin_ot_cierre = $data_fechas_ot->fecha_fin;
					}else{
						$finicio_ot_plan = $data_fechas_ot->fecha_inicio;
						$ffin_ot_plan = $data_fechas_ot->fecha_fin;

						$finicio_ot_cierre = null;
						$ffin_ot_cierre = null;
					}
				}
			}

			$datos_solicitud['fecha_inicio'] = $finicio_ot_plan;
			$datos_solicitud['fecha_fin'] = $ffin_ot_plan;

			foreach($OrdenTrabajo->ordenTrabajoEmpleados AS $data_empleado){
				if($data_empleado->activate == 1){
					$tiempo = $data_empleado->tiempo_planeacion;
					$hpla = floor($tiempo);
					$mpla = floor(($tiempo - floor($tiempo))*60);
					$tpla = ($hpla<10?('0'.$hpla):$hpla).':'.($mpla<10?('0'.$mpla):$mpla).':00';

					$tiempo = $data_empleado->tiempo_cierre;
					$hcie = floor($tiempo);
					$mcie = round(($tiempo - floor($tiempo))*60);
					$tcie = ($hcie<10?('0'.$hcie):$hcie).':'.($mcie<10?('0'.$mcie):$mcie).':00';

					// echo "<pre>";
					// echo "\nOrden trabajo";
					// echo "\ntiempo_planeacion===========>".$data_empleado->tiempo_planeacion.' : '.gmdate('H:i:s', floor($data_empleado->tiempo_planeacion * 3600)).' : '.$tpla;
					// echo "\ntiempo_cierre===========>".$data_empleado->tiempo_cierre.' || '.gmdate('H:i:s', floor($data_empleado->tiempo_cierre * 3600)).' || '.$tcie;

					$array_data_empleados[] = [
						'id_tarea' => null,
						'nombre' => trim($data_empleado->empleado['nombre']).' '.trim($data_empleado->empleado['apellido']),
						'fecha_inicio' => $finicio_ot_plan,
						'fecha_fin' => $ffin_ot_plan,
						'tiempo_planeacion' => $tpla,
						'fecha_inicio_cierre' => $finicio_ot_cierre,
						'fecha_fin_cierre' => $ffin_ot_cierre,
						'tiempo_cierre' => ($id_estado_ot == Yii::$app->params['estado_cierre'])?$tcie:null,
						'id_estado_tarea' => $id_estado_ot,
					];

					if($id_estado_ot == Yii::$app->params['estado_cierre']){
						$tiempo_total_ejecucion_ot+=$data_empleado->tiempo_cierre;
					}else{
						$tiempo_total_ejecucion_ot+=$data_empleado->tiempo_planeacion;
					}
				}
			}

			foreach($OrdenTrabajo->ordenTrabajoPartes AS $data_parte){
				if($data_parte->activate == 1){
					$array_data_repuestos[] = [
						'id_tarea' => null,
						'nombre' => TRIM($data_parte->parte->referencia_inteligente).' - '.TRIM($data_parte->parte->nombre).' ('.TRIM($data_parte->parteMarca->referencia_alterna).')',
						'unidad_medida' => $data_parte->parte->unidadMedidaCompra->nombre,
						'cantidad_planeacion' => $data_parte['cantidad_planeacion'],
						'cantidad_cierre' => $data_parte['cantidad_cierre'],
						'id_estado_tarea' => $id_estado_ot,
					];
				}
			}

			foreach($OrdenTrabajo->ordenTrabajoHerramientas AS $key => $data_herramientas){
				if($data_herramientas->activate == 1){
					$array_data_herramientas[$key] = [
						'id_tarea' => null,
						'nombre' => TRIM($data_herramientas->herramienta->nombre),
						'unidad_medida' => 'UNIDAD',
						'cantidad_planeacion' => $data_herramientas->cantidad_planeacion,
						'cantidad_cierre' => $data_herramientas->cantidad_cierre,
						'id_estado_tarea' => $id_estado_ot,
					];
				}
			}

			if($tiempo_total_ejecucion_ot)
				$tiempo_total_ejecucion+=$tiempo_total_ejecucion_ot;

			$datos_solicitud['tiempo'] = gmdate('H:i:s', floor($tiempo_total_ejecucion * 3600));
			$datos_solicitud['tiempo_ot'] = $tiempo_total_ejecucion_ot?gmdate('H:i:s', floor($tiempo_total_ejecucion_ot * 3600)):null;
			$datos_solicitud['tareas'] = $array_data_tareas;
			$datos_solicitud['empleados'] = $array_data_empleados;
			$datos_solicitud['partes'] = $array_data_repuestos;
			$datos_solicitud['herramientas'] = $array_data_herramientas;
			$datos_solicitud['plan_trabajo'] = $array_data_plan_trabajo;
			$datos_solicitud['permiso_trabajo'] = $array_data_permiso_trabajo;

			$array_data = [];
            $documentos = Documento::find()
				->where("id_orden=:id_orden AND (tipo<>:tipo OR tipo IS NULL) AND activate=:activate", [":activate" => 1, "id_orden" => $data_model['id_orden_trabajo'], "tipo" => 20])
			->All();
            foreach ($documentos as $key => $value) {
                $array_data[] = [
                    'id_documento' => $value['id_documento'],
                    'nombre' => $value['nombre'],
                ];
            }
			$datos_solicitud['documentos'] = $array_data;

			$vista = 'OrdenTrabajo';
			$datos = $datos_solicitud;
			// echo "<pre>";print_r($datos);die;

            return $this->renderAjax($vista, [   
                'datos' => $datos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se cambia la orden de trabajo a un estado determinado.
	* Se usa en gestion de mantenimiento.
	**/
    public function actionCambioestadordenrrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "$ids_orden";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();
                $ids_orden = explode(',', trim(Yii::$app->request->post('ordenes'), ','));

                foreach ($ids_orden as $key => $value) {
					$fechas = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $value, 'activate' => 1]);
					$resp = $this->cambioEstadoOT($value, $fechas->attributes['fecha_inicio'], $fechas->attributes['fecha_fin'], $fechas->attributes['id_variable_control'], $fechas->attributes['valor_variable_control'], Yii::$app->request->post('id_estado'), 'Se genera por cambio de estado de la orden de trabajo');
                    if($resp){
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => $resp));exit;
                    }
                }

                $msg = '<label>Las ordenes fueron cambiadas de estado correctamente.</label>';
				$count = count($ids_orden ?? []);
                if($count == 1){
                    $msg = '<label>La orden fue cambiada de estado correctamente.</label>';
                }

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));                
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }
 
	/**
	* Se crea nuevo estado para una tarea.
	**/
    public function cambioEstadoTarea($id_tarea, $fini, $ffin, $id_estado, $descripcion){
        try {
			date_default_timezone_set('America/Bogota');
			// Se inactiva estado actual
			// $TareaEstado = TareaEstado::find()
				// ->where("id_tarea=:id_tarea AND activate=:activate AND id_estado<>:id_estado", [":activate" => 1, ":id_tarea" => $id_tarea, ':id_estado' => $id_estado])
			// ->One();

			// Se valida fecha de creacion porque si se cambia la orden de estado. El flujo intenta crear un nuevo registro
			$TareaEstado = TareaEstado::find()
				->where("id_tarea=:id_tarea AND activate=:activate AND fecha_creacion<>:fecha_creacion", [":id_tarea" => $id_tarea, ":activate" => 1, "fecha_creacion" => date('Y-m-d H:i:s')])
			->One();

			if($TareaEstado){
				$TareaEstado->activate = 0;
				if(!$TareaEstado->save()){
					Yii::error("No se pudo inactivar estado tarea: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
					return 'No se pudo inactivar estado tarea';
				}

				//Se crea nuevo estado planeado a la tarea 
				$TareaEstado = new TareaEstado();
				$TareaEstado->id_estado = $id_estado;
				$TareaEstado->fecha_inicio = $fini;
				$TareaEstado->fecha_fin = $ffin;
				$TareaEstado->observacion = $descripcion;
				$TareaEstado->fecha_creacion = date('Y-m-d H:i:s');
				$TareaEstado->activate = 1;
				$TareaEstado->usuario_id = Yii::$app->user->id;
				$TareaEstado->id_tarea = $id_tarea;
				if(!$TareaEstado->save()){
					Yii::error("No se pudo crear estado para tarea: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
					return 'No se pudo crear estado para tarea';
				}
			}
        } catch (Exception $e) {
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

	/**
	* Se crea nuevo estado para una orden de trabajo. 
	* Cambia de estado las tareas que componen la orden
	* No toma encuenta tareas cerradas
	**/
    public function cambioEstadoOT($id_orden_trabajo, $fini, $ffin, $id_variable_control, $valor_variable_control, $id_estado, $descripcion){
        try {
            //Se inactiva estados anteriores
            OrdenTrabajoEstado::updateAll(['activate' => 0], 'id_orden_trabajo = '.$id_orden_trabajo);

            // Se crea nuevo estado
            $OrdenTrabajoEstado = new OrdenTrabajoEstado();
            $OrdenTrabajoEstado->id_orden_trabajo = $id_orden_trabajo;
            $OrdenTrabajoEstado->id_estado = $id_estado;
			$OrdenTrabajoEstado->fecha_inicio = $fini;
			$OrdenTrabajoEstado->fecha_fin = $ffin;
			$OrdenTrabajoEstado->id_variable_control = $id_variable_control;
			$OrdenTrabajoEstado->valor_variable_control = $valor_variable_control;
            $OrdenTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
            $OrdenTrabajoEstado->activate = 1;
            $OrdenTrabajoEstado->usuario_id = Yii::$app->user->id;
            if(!$OrdenTrabajoEstado->save()){
                Yii::error("No se pudo crear estado para OrdenTrabajo: " . print_r($OrdenTrabajoEstado->getErrors(), true), "error", "application.controller.EmpleadoController");
                return 'No se pudo crear estado para la Orden de Trabajo';
            }

            $Tareas = Tarea::find()
                ->innerJoin('tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea')
                ->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => $id_orden_trabajo])
                ->andWhere('tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
                ->andWhere(['tarea_estado.activate' => 1])
            ->All();
            foreach ($Tareas AS $data) {
				$this->cambioEstadoTarea($data['id_tarea'], $data['fecha_inicio'], $data['fecha_fin'], $id_estado, $descripcion);
            }
        } catch (Exception $e) {
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
        }
    }

    /**
    * Metodo busqueda tareas teoricas
    * Se usa en tareas solicitadas activos
    **/
    public function actionBusquedatareasajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			// echo "<pre>";print_r($_GET['q']);
			return $tareas['results'] = (new Consultas)->busqueda_tareasxnombre($_GET['q'], Yii::$app->params['id_area_gestion_rrhh']);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionExternorrhh(){
       try {
            date_default_timezone_set('America/Bogota');
            // Eliminar variables session usadas en este modulo
            $this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();
            
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $model = new MantoExterno();
            if ($model->load(Yii::$app->request->post())) {
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                $transaction = Yii::$app->db->beginTransaction();
                $model_activo = Activo::findOne(['id_activo' => $model->id_activo, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv]);
                $model->fecha = date('Y-m-d H:i:s');
                $model->codigo = $model_activo->codigo;
                $model->placa = $model_activo->placa;                
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d H:i:s');
                $model->costo = str_replace(',','',Yii::$app->request->post('MantoExterno')['costo']);
                $model->id_area = Yii::$app->params['id_area_gestion_rrhh'];
                $model->id_empresa = Yii::$app->user->identity->id_empresa;
                $model->activate = 1;
                if(!$model->save()){
                    Yii::error("No se pudo guardar MantoExterno: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                }

                $array_documentos = explode(",",Yii::$app->request->post('archivos'));
                $array_documentos = array_unique($array_documentos);//print_r($array_documentos);
                $path = "./uploads/mantosexternos/";
                $dir = opendir($path);
                foreach ($array_documentos as $key => $value) {
                    $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.Yii::$app->user->id.'-manto_externo-'.$value);
                    $nuevo_nombre_archivo = $this->limpiarCaracteresEspeciales($model->id_manto_externo.' '.$model->id_activo.'-manto_externo-'.$value);  

                    $model_documento = new Documento();
                    $model_documento->nombre = $nuevo_nombre_archivo;
                    $model_documento->descripcion = 'Mantenimiento realizado por tercero';
                    $model_documento->tipo = 8;
                    $model_documento->usuario_id = Yii::$app->user->id;
                    $model_documento->fecha_creacion = date('Y-m-d H:i:s');
                    $model_documento->activate = 1;
                    $model_documento->id_manto_externo = $model->id_manto_externo;
                    $model_documento->id_orden = $model->id_solicitud_trabajo;
                    if(!$model_documento->save()){
                        Yii::error("No se pudo guardar los soportes de manto externo: " . print_r($model_documento->getErrors(), true), "error", "application.controller.HumanoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes de manto externo'));
                        exit;
                    }

                    @rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
                }

                //Si existe algun archivo eliminado se borra de la carpeta
                while ($elemento=readdir($dir)){ 
                    if(($elemento!='.')&&($elemento!='..')){
                        if (strpos($elemento, 'temp_'.Yii::$app->user->id.'-manto_externo-') !== false) {
                            unlink("$path$elemento");
                        }
                    }
                }


				$fecha_inicio = date('Y-m-d');
				$fecha_final = date('Y-m-d');
				$observacion = 'Se genera por cierre de orden de trabajo. Mantenimiento externo';
				Tarea::updateAll([
					'fecha_inicio' => $fecha_inicio,
					'fecha_fin' => $fecha_final,
					'valor_var_actual' => Yii::$app->request->post('MantoExterno')['kilometraje'],
				], 'id_orden_trabajo = '.$model->id_solicitud_trabajo);


				// Agregar nuevo estado orden de trabajo
				$resp = $this->cambioEstadoOT($model->id_solicitud_trabajo, $fecha_inicio, $fecha_final, $id_variable_control, Yii::$app->request->post('MantoExterno')['kilometraje'], Yii::$app->params['estado_cierre'], $observacion);
				if($resp){
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => $resp));exit;
				}
				$mensaje_estado = '<label>La orden de trabajo está en estado '.Yii::$app->params['estado_cierre'].'</label>';

                $transaction->commit();
                $resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
                Yii::$app->controller->refresh();
            }       

            $searchModel = new MantoExternoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('MantoExterno', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,             
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionSolicitudesactivorrhh(){
        try {
            if(Yii::$app->request->post()){
                $placa = Activo::findOne(['id_activo' => Yii::$app->request->post('id_activo')]);
                $array_solicitudes = [];
                foreach ((new consultas)->ordenes_trabajo_manto_externo(Yii::$app->request->post('id_activo')) as $key => $value) {
                    $array_solicitudes[$value['id_solicitud_trabajo']] = $value['id_solicitud_trabajo'];
                }

                return json_encode(array('success' => 1, 'msg' => $array_solicitudes, 'kms' => (new consultas)->calculoIED($placa['attributes']['placa'], 'externo')[0]['kilometraje']));
            }else{
                return json_encode(array('success' => 0, 'msg' => 'No se envía activo a consultar'));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionGuardadosoportemantoexternorrhh(){
        try {
            date_default_timezone_set('America/Bogota');
            if(Yii::$app->request->post()){
                $archivo = (isset($_FILES['Evidencias'])) ? $_FILES['Evidencias'] : null;//echo "<pre>";print_r($archivo);die;
                if ($archivo) {
                    $transaction = Yii::$app->db->beginTransaction();
               
                    $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.Yii::$app->user->id.'-'.$_POST['nombre_modulo'].'-'.$archivo['name']);

                    $model = new Documento();
                    $model->nombre = UploadedFile::getInstanceByName('Evidencias');
                    $model->nombre->saveAs('uploads/mantosexternosrrhh/'.$nombre_archivo);
                    $model->nombre = $nombre_archivo;
                    $model->usuario_id = Yii::$app->user->id;
                    if(!$model->save()){
                        Yii::error("No se pudo guardar los soportes de manto externo: " . print_r($model->getErrors(), true), "error", "application.controller.HumanoController");
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes de manto externo'));
                        exit;
                    }

                    return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
                }else{
                    return json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
                }
            }
            return json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }
	
	/**
	* Formulario busqueda avanzada tareas solicitadas a todos los activos
	* Se usa en consultas
	**/
	public function actionBconsultareadmonrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $Estado = Estado::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            $Politica = Politica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_politica = [];
            foreach ($Politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = $value['attributes']['nombre'];
            }

            $ModoDeteccion = ModoDeteccion::find()
				->innerJoin('modo_deteccion_area','modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate=1')
				->where("id_area=:id_area AND modo_deteccion.activate=:activate AND uso=:uso", [":activate" => 1, ":id_area" => Yii::$app->params['id_area_gestion_rrhh'], "uso" => Yii::$app->params['uso_modo_deteccion']['REPORTE NOVEDAD']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_mododeteccion = [];
            foreach ($ModoDeteccion as $key => $value) {
                $array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
            }

            return $this->render('Busqueda_consultareadmon', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'metodo' => Yii::$app->requestedAction->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_tareas' => $array_tareas,
                'array_politica' => $array_politica,
                'array_estado' => $array_estado,
				'array_mododeteccion' => $array_mododeteccion,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Metodo para consultar tareas. Esta consulta esta orientada al personal administrativo
    **/
    public function actionConsultareadmonrrhh(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>post = ";print_r(Yii::$app->request->post());
			// echo "<preget = ";print_r(Yii::$app->request->get());
			// die;

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$estados = Estado::find()
				->where("activate=:activate", ["activate" => 1])
			->All();
			$estados_tarea = [];
			foreach($estados AS $data){
				$estados_tarea[$data->nombre] = $data->nombre;
			}

			// Si se realiza una busqueda por arbol taxonomico
			// viene desde el formulario busqueda avanzada
			if(Yii::$app->request->post('id_activo')){
				$activo = Yii::$app->request->post('id_activo');
				$id_estructura_arbol = Yii::$app->request->post('id_estructura_arbol');
			}

			// viene desde el arbol taxonomico
			if(Yii::$app->request->post('activo')){
				$activo = Yii::$app->request->post('activo');
				$id_estructura_arbol = Yii::$app->request->post('id_estructura_arbol');
			}

            if(Yii::$app->request->post())
                $_SESSION['humano-param_busqueda_tareas_solicitada_activos_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();
 
            // echo "<pre>";print_r($params);
            // echo "<pre>";print_r(Yii::$app->request->queryParams);
            // die;

            $params = Yii::$app->request->queryParams;
            $params['condicion_bavanzada'] = isset($_SESSION['humano-param_busqueda_tareas_solicitada_activos_'.Yii::$app->user->identity->id_usuario])?$_SESSION['humano-param_busqueda_tareas_solicitada_activos_'.Yii::$app->user->identity->id_usuario]:null;
			if(!$params['condicion_bavanzada']){
				$params['condicion_bavanzada'] = [];
			}
			$params['condicion_bavanzada']['id_clasificacion'] = Yii::$app->params['id_area_gestion_rrhh'];

			$params['permisos'] = $permisos;

            // $params['fecha_inicio'] = $fecha_inicio;
            // $params['fecha_fin'] = $fecha_fin;
            // $params['activo'] = $activo;
            // $params['id_estructura_arbol'] = $id_estructura_arbol;
            // $params['condicion'] = $cad_condicion;

            // echo "<pre>";print_r($params);
            // echo "<pre>";print_r(Yii::$app->request->queryParams);
            // die;

            $searchModel = new TareasSolicitadasActivosSearch();
            $dataProvider = $searchModel->search($params);
			$dataProvider->pagination->pageSize = 15;
            return $this->render('Consulta_listado_tareas_admon', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
                // 'tareas' => (new Consultas)->tareas_pendientes_consulta_admon($cad_condicion, null), //tareas que no estan incluidas en alguna solicitud
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'permisos' => $permisos,
				'id_estructura_arbol' => $id_estructura_arbol,
				'estados_tarea' => $estados_tarea,
				'id_activo' => $activo,
				'fecha_inicio' => $fecha_inicio,
				'fecha_fin' => $fecha_fin,
				'condicion_bavanzada' => base64_encode(json_encode($params['condicion_bavanzada'])),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Formulario busqueda avanzada tareas solicitadas a todos los activos
	* Se usa en consultas
	**/
	public function actionBotscerradasrrhh(){
        try {
			// Eliminar variables session usadas en este modulo
			$this->eliminarSessionesUsuario();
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }


            $Estado = Estado::find()
				// ->where("activate=:activate AND id_estado NOT IN (".implode(',',Yii::$app->params['estado_descartados_proceso']['Cierre']).")", [":activate" => 1])
				->where("activate=:activate AND id_estado=:id_estado", [":activate" => 1, ":id_estado" => Yii::$app->params['estado_cierre']])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_estado = [];
            foreach ($Estado as $key => $value) {
                $array_estado[$value['attributes']['id_estado']] = '('.$value['attributes']['codigo'].') '.$value['attributes']['nombre'];
            }

            return $this->render('Busqueda_consulta_ordenes_trabajo_cerradas', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EMPLEADO'),
                'array_estado' => $array_estado,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    ** Metodo para consultar ordenes cerradas. 
    **/
    public function actionListaotscerradasrrhh(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());
			// echo "<pre>";print_r(Yii::$app->request->get());
			// die;

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$cond = "ots.id_area = ".Yii::$app->params['id_area_gestion_rrhh'];
			if(Yii::$app->request->post('id_solicitud_trabajo'))
				$cond.= " AND ots.id_orden_trabajo = ".Yii::$app->request->post('id_solicitud_trabajo');

			if(Yii::$app->request->post('id_tipo_activo'))
				$cond.= " AND activos.id_tipo_activo = '".Yii::$app->request->post('id_tipo_activo')."'";

			if(Yii::$app->request->post('id_activo'))
				$cond.= " AND activos.id_activo = '".Yii::$app->request->post('id_activo')."'";

			if(Yii::$app->request->post('fecha_inicio') && Yii::$app->request->post('fecha_final')){
				$cond.= " AND CAST(fechas.fecha_inicio AS date) BETWEEN '".Yii::$app->request->post('fecha_inicio')."' AND '".Yii::$app->request->post('fecha_final')."'";
			}else{
				if(Yii::$app->request->post('fecha_inicio'))
					$cond.= " AND CAST(fechas.fecha_inicio AS date) = '".Yii::$app->request->post('fecha_inicio')."'";

				if(Yii::$app->request->post('fecha_final'))
					$cond.= " AND CAST(fechas.fecha_fin AS date) = '".Yii::$app->request->post('fecha_final')."'";
			}

// echo 'cond : '.$cond;die;

            return $this->render('Lista_ordenes_cerradas', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                // 'searchModel' => $searchModel,
                // 'dataProvider' => $dataProvider,
                'items' => (new Consultas)->Lista_ordenes_cerradas($cond, Yii::$app->params['id_area_gestion_rrhh']),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
    * Asignación tareas empleados para crear plan de mantenimiento
    **/
    public function actionAsociaciontareasactrrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/asociaciontareasactrrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    /**
    * Fechas inicio plan
    **/
    public function actionFechasprogramarrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/fechasprogramarrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    /**
    * Consultar plan no generado
    **/
    public function actionProgramanogeneradorrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/programanogeneradorrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

    /**
    * Generación del cronograma de mantenimiento
    **/
    public function actionGeneracionprogramarrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/generacionprogramarrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    /**
    * Reprogramacion del programa de mantenimiento
    **/
    public function actionReprogramacionprogramarrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/reprogramacionprogramarrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

    /**
    * Consultar programa de mantenimiento generado
    **/
    public function actionCronogramaprogramarrhh(){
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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["planmanto/cronogramaprogramarrhh"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }















}
