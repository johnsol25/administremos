<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;

use app\models\Consultas;
use app\models\Elemento_menu;
use app\models\NotaAyuda;

use app\models\Empleado;
use app\models\TipoActivo;
use app\models\AccidentesIncidentes;
use app\models\AccidentesIncidentesSearch;
use app\models\Alistamiento;
use app\models\AlistamientoSearch;
use app\models\AlistamientoAuditoria;
use app\models\AlistamientoSuperficialSearch;
use app\models\InspeccionBimensualSearch;
use app\models\Activo;
use app\models\ActivoSearch;
use app\models\TipoAlistamiento;
use app\models\ValorVariableActivo;
use app\models\EmpleadoActivo;
use app\models\SoporteAlistamiento;
use app\models\Revision;
use app\models\RevisionActivo;
use app\models\DefinicionAlistamiento;
use app\models\Opcion;
use app\models\IndicadorPesv;
use app\models\VehiculoTercero;
use app\models\Testigo;
use app\models\VariableControl;
use app\models\ModoDeteccion;


use app\models\IntervencionAccidenteIncidente;
use app\models\IntervencionAccidenteIncidenteAccidenteIncidente;
use app\models\ActorVial;
use app\models\ActorVialAccidenteIncidente;
use app\models\ClaseActivo;
use app\models\ClaseActivoAccidentesIncidentes;
use app\models\AccionAccidentesIncidentes;
use app\models\LesionOperadorAccidenteIncidente;
use app\models\Turno;
use app\models\LugarOperacion;
use app\models\Sintoma;
use app\models\Area;
use app\models\Subproceso;
use app\models\Cargo;
use app\models\ProcedimientoAplicadoAccidentesIncidentes;
use app\models\EstructuraArbol;
use app\models\AfectacionServicioOperacionAccidenteIncidente;
use app\models\AfecSerOpeAccIncAccInc;
use app\models\Accion;
use app\models\LesionAccidenteIncidente;
use app\models\LesionadoAccidenteIncidente;
use app\models\LesionAccIncLesionadoAcInc;
use app\models\Marca;
use app\models\Proveedor;
use app\models\TerceroAccidentesIncidentes;
use app\models\DanosTerceroAccidentesIncidentes;
use app\models\TestigoAccidentesIncidentes;
use app\models\RolLesionado;
use app\models\ZonaMaquina;
use app\models\CausaInmediata;
use app\models\CauInmAccInc;
use app\models\CausaBasica;
use app\models\CauBasAccInc;
use app\models\EfectoAccidenteIncidente;
use app\models\EfeAccIncAccInc;
use app\models\InvestigacionAccidenteIncidente;
use app\models\CauInmInvAccInc;
use app\models\CauBasInvAccInc;
use app\models\RolLesionadoInvestigacionAccidenteIncidente;
use app\models\InvestigacionAccidenteIncidenteAccionesCorrecMejor;
use app\models\AccionCorrectiva;
use app\models\AccionMejora;
use app\models\EspecificacionDisciplinaria;
use app\models\ParteInvestigacionAccidenteIncidente;
use app\models\Parte;

use app\models\JuridicaAccidenteIncidente;
use app\models\ResultadoFalloJuridico;
use app\models\TipoAcuerdo;
use app\models\TipoAfectacion;

use app\models\AseguradoraAccidenteIncidente;

use app\models\CierreAccidenteIncidente;
use app\models\FalloDisciplinario;
use app\models\EstadoEvento;
use app\models\InspeccionPeriodicaSearch;

use app\models\Documento;
use app\models\SoporteAccidentesIncidentes;
use app\models\SoporteJuridicaAccidenteIncidente;
use yii\web\UploadedFile;
use Mpdf\Mpdf; //https://mpdf.github.io/

// https://github.com/morrislaptop/firestore-php
use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;

/**
 * OperacionesController implements the CRUD actions for xxx model.
 */
class OperacionesController extends Controller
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

	private function eliminarSessionesUsuario(){
		// $_SESSION['param_busqueda_tareas_creacion_sol'.Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['param_busqueda_tareas_creacion_'.Yii::$app->user->identity->id_usuario] = '';
		$_SESSION['param_busqueda_solicitudes_'.Yii::$app->user->identity->id_usuario] = '';
		Yii::$app->session["Consultareadmon-id_estructura_arbol-".Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['param_busqueda_planeacion_'.Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['param_busqueda_ejecucion_'.Yii::$app->user->identity->id_usuario] = '';
		// $_SESSION['param_busqueda_cierre_'.Yii::$app->user->identity->id_usuario] = '';
        // $_SESSION['param_busqueda_tareas_solicitada_activos_'.Yii::$app->user->identity->id_usuario] = '';

		// Yii::$app->session["Consultareadmon-fecha_inicio-".Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["Consultareadmon-fecha_fin-".Yii::$app->user->identity->id_usuario] = '';
		Yii::$app->session["duplicartarea-".Yii::$app->user->identity->id_usuario] = '';
        $_SESSION['param_busqueda_consumos_partes_activo'.Yii::$app->user->identity->id_usuario] = '';
		Yii::$app->session["tareascerradasweibull_".Yii::$app->user->identity->id_usuario] = '';		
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

    public function actionRecorridos(){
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }


            return $this->render('Recorridos', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                // 'items' => (new AlistamientoSearch)->QueryAlistamiento(null),
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }        
    }

    public function actionReportegps(){
        try {
            $result_recorridos = [
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-95 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'kilometraje' => 120345, 'velocidad' => 0, 'coordenadas' =>'-74.0794938|4.6329252'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-85 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'kilometraje' => 120356, 'velocidad' => 0, 'coordenadas' =>'-74.111080|4.575832'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-75 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, centro', 'kilometraje' => 120375, 'velocidad' => 30, 'coordenadas' =>'-74.203673|4.638057'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-65 minute')),'vehiculo'=>'12', 'ubicacion' => 'Ciudad jardín', 'kilometraje' => 120425, 'velocidad' => 50, 'coordenadas' =>'-74.1384868|4.5709435'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-55 minute')),'vehiculo'=>'12', 'ubicacion' => 'Tunjuelito', 'kilometraje' => 120445, 'velocidad' => 20, 'coordenadas' =>'-74.1447321|4.5855467'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-45 minute')),'vehiculo'=>'12', 'ubicacion' => 'Avenida Boyacá', 'kilometraje' => 120450, 'velocidad' => 5, 'coordenadas' =>'-74.1566849|4.5909538'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-35 minute')),'vehiculo'=>'12', 'ubicacion' => 'Nuevo Muzu', 'kilometraje' => 120458, 'velocidad' => 0, 'coordenadas' =>'-74.1566849|4.5856303'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-25 minute')),'vehiculo'=>'12', 'ubicacion' => 'Nuevo Muzu', 'kilometraje' => 120463, 'velocidad' => 0, 'coordenadas' =>'-74.1794142|4.6048319'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-15 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bosa', 'kilometraje' => 120470, 'velocidad' => 12, 'coordenadas' =>'-74.0901774|4.624832'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-5 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'kilometraje' => 120492, 'velocidad' => 7, 'coordenadas' =>'-74.083675|4.602458'],
            ];

            $result_eventos = [
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-6 hour')),'vehiculo'=>'12', 'ubicacion' => 'Chapinero', 'evento' => 'Encendido vehículo'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-290 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'evento' => 'Apagado vehículo'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-280 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'evento' => 'Encendido vehículo'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-5 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'evento' => 'Apagado vehículo'],
                ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-2 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'evento' => 'Encendido vehículo'],
            ];

            switch ($_POST['lapso']) {
                case 'dia':
                    foreach ($result_recorridos as $key => $value) {//echo "<pre>";print_r($value);die;
                        $variables[] = ['fecha'=>$value['fecha_creacion'], 'vehiculo' => $value['vehiculo'], 'ubicacion' => $value['ubicacion'], 'kms'=>$value['kilometraje'], 'vel' => $value['velocidad'], 'coord' => $value['coordenadas']];
                    }

                    foreach ($result_eventos as $key => $value) {
                        $variables_eventos[] = ['fecha'=>$value['fecha_creacion'], 'vehiculo' => $value['vehiculo'], 'ubicacion' => $value['ubicacion'], 'evento'=>$value['evento']];
                    }

                    break;
                case 'semana':
                    $variables[] = ['fecha'=>'SIN INFORMACIÓN'];
                    $variables_eventos[] = ['fecha'=>'SIN INFORMACIÓN'];
                    break;
                case 'mensual':
                    $variables[] = ['fecha'=>'SIN INFORMACIÓN'];
                    $variables_eventos[] = ['fecha'=>'SIN INFORMACIÓN'];
                    break;
                default:
                    # code...
                    break;
            }

            //https://github.com/moonlandsoft/yii2-phpexcel
            \moonland\phpexcel\Excel::export([
                'isMultipleSheet' => true,
                'models' => [
                    'REPORTES UBICACION' => $variables, 
                    'REPORTES EVENTOS' => $variables_eventos
                ],
                'mode' => 'export', //default value as 'export' 
                'fileName' => date('Y-m-d H:s:i').'- Reporte seguimiento GPS', 
                'columns' => [
                    'REPORTES UBICACION' => ['fecha','vehiculo','ubicacion','kms','vel'],
                    'REPORTES EVENTOS' => ['fecha','vehiculo','ubicacion','evento']
                ],  
                'headers' => [
                    'REPORTES UBICACION' => [
                        'fecha' => 'FECHA REPORTE',
                        'vehiculo' => 'VEHÍCULO', 
                        'ubicacion' => 'UBICACIÓN', 
                        'kms' => 'KILOMETRAJE',
                        'vel' => 'VELOCIDAD'
                    ],
                    'REPORTES EVENTOS' => [
                        'fecha' => 'FECHA REPORTE',
                        'vehiculo' => 'VEHÍCULO', 
                        'ubicacion' => 'UBICACIÓN', 
                        'evento' => 'EVENTO',
                    ],
                ],
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionLinkgps(){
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


            return $this->render('LinkGps', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionFuec(){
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["fuec/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	// CARGAR LISTADO REGISTRO ACCIDENTES INCIDENTES
    /**
     * Lists all AccidentesIncidentes models.
     * @return mixed
     */
    public function actionRegistroincacc()
    {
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

			$estadoevento = EstadoEvento::find()
				->select('id_estado_evento, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_estado_evento = [];
			foreach ($estadoevento as $key => $value) {
				$array_estado_evento[$value->id_estado_evento] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$empleados = Empleado::find()
				->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = empleado.id_empleado')
				->andWhere(['empleado.activate' => 1])
				->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
			->all();
			$array_empleados = [];
			foreach ($empleados as $key => $value) {
				$array_empleados[$value['attributes']['id_empleado']] = $value['attributes']['nro_identificacion'].' - ('.$value['attributes']['codigo'].') '.TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
			}

 			$searchModel = new AccidentesIncidentesSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('Busqueda_registroIncAcc', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_empleados' => $array_empleados,
				'array_estado_evento' => $array_estado_evento,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionListaregistroincacc(){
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

			if($_FILES){
				// echo "<pre>";print_r($_FILES);
				ini_set('memory_limit', '-1');
				
				// Hojas que debe tener la plantilla correcta
				$hojas_plantilla = [
					'Accidente','Accidente - Interv. accidente','Accidente - Actor vial','Accidente - Infr. fisica involu','Accidente - Afec Serv y OPer'
					,'Accidente - Maniobra Mom. suces','Accidente - Operador part afect','Accidente - Lesionados','Accidente - Terceros','Accidente - Testigos'
					,'Accidente - Analisis - Cau. inm','Accidente - Analisis - Cau. Bas','Accidente - Analisis - Efec Acc','Investigación'
					,'Investigación - Causa Inmediata','Investigación - Causa Basica','Investigación - Responsa Evento','Investigación - Acciones'
					,'Investigación - Daños Activo','Jurídica','Aseguradora','Cierre'
				];
				// echo "<pre>hojas_plantilla = ";print_r($hojas_plantilla);

				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$max_nro_identificacion = 2140000000;

				$array_errores_archivo = [];
				if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
					return $this->render('error-cargue_archivo', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => "TIPO DE ARCHIVO NO PERMITIDO",
					]);
				}

				// https://github.com/moonlandsoft/yii2-phpexcel
				// Cargar nombre hojas plantilla
				$config = ['setIndexSheetByName' => true,];
				$info_sheet = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				$nombres_hojas_archivo = array_keys($info_sheet);
				// echo "<pre>nombres_hojas_archivo = ";print_r($info_sheet);print_r($nombres_hojas_archivo);

				// Cargar data hojas plantilla
				$config = [];
				$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				// echo "<pre>";print_r($info);echo count($info);die;

				$count = count($info ?? []);
				if($count < 1) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS 1 HOJA CON INFORMACIÓN (ACCIDENTE)";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$activo = Activo::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_activo = [];
				foreach ($activo as $key => $value) {
					$array_activo[strtoupper(TRIM($value->codigo))] = $value->id_activo;
				}

				$lugaroperacion = LugarOperacion::find()
					->andWhere(['activate' => 1])
				->all();
				$array_lugar_operacion = [];
				foreach ($lugaroperacion as $key => $value) {
					$array_lugar_operacion[strtoupper(TRIM($value->codigo))] = $value->id_lugar_operacion;
				}

				$sintoma = Sintoma::find()
					->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1 AND sintoma_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
					->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->andWhere(['sintoma.activate' => 1])
				->all();
				$array_sintoma = [];
				foreach ($sintoma as $key => $value) {
					$array_sintoma[strtoupper(TRIM($value->codigo))] = $value->id_sintoma;
				}

				// Se obtiene areas
				$area = Area::find()
					->select('area.id_area, codigo, UPPER(nombre) AS nombre')
					->where("activate=:activate", [':activate' => 1])
					->orderBy('nombre')
				->All();
				$array_areas = [];
				foreach ($area as $key => $value) {
					$array_areas[strtoupper(TRIM($value->codigo))] = $value->id_area;
				}

				// Se obtiene subprocesos
				$subprocesos = Subproceso::find()
					->select('subproceso.id_subproceso, codigo, UPPER(nombre) AS nombre')
					->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
					->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
					// ->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 2])
					->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
					->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->orderBy('nombre')
				->All();
				$array_subprocesos = [];
				foreach($subprocesos AS $key => $value) {
					foreach($value->subprocesoAreas AS $value1) {
						if($value1->activate == 1){
							$array_subprocesos[strtoupper(TRIM($value1->area->codigo))][strtoupper(TRIM($value->codigo))] = $value->id_subproceso;
						}
					}
				}

				// Se obtiene cargos
				$cargo = Cargo::find()
					->where("activate=:activate", [':activate' => 1])
					->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->orderBy('nombre')
				->All();
				$array_cargos = [];
				foreach ($cargo as $key => $value) {
					$array_cargos[strtoupper(TRIM($value->area->codigo))][strtoupper(TRIM($value->codigo))] = $value->id_cargo;
				}

				$procedimientoaplicadoaccidentesincidentes = ProcedimientoAplicadoAccidentesIncidentes::find()
					->where("activate=:activate", [':activate' => 1])
					->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->orderBy('nombre')
				->All();
				$array_procedimientoaplicadoaccidentesincidentes = [];
				foreach ($procedimientoaplicadoaccidentesincidentes as $key => $value) {
					$array_procedimientoaplicadoaccidentesincidentes[strtoupper(TRIM($value->codigo))] = $value->id_procedimiento_aplicado_accidentes_incidentes;
				}

				// Se obtiene area de trabajo
				$estructuraarbol = EstructuraArbol::find()
					->where("activate=:activate AND id_arbol = 2", [':activate' => 1])
					->orderBy('nombre')
				->All();
				$array_areatrabajo = [];
				foreach ($estructuraarbol as $key => $value) {
					foreach ($value->bodegas as $key1 => $value1) {
						if($value1->activate == 1){
							// $taxonomia = TRIM(str_replace("TAXONOMÍA BODEGA ".Yii::$app->user->identity->codigo_empresa,'',$value->taxonomia));

							$array_areatrabajo[strtoupper(TRIM($value1->codigo))] = $value1->id_bodega;
						}
					}
				}
				asort($array_areatrabajo);

				// Se obtiene empleados
				$empleados = Empleado::find()
					->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = empleado.id_empleado')
					// ->where("empleado.activate=:activate AND empleado.codigo IS NOT NULL AND empleado.codigo <> ''",[":activate"=>1])
					->where("empleado.codigo IS NOT NULL AND empleado.codigo <> ''")
					->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->all();
				$array_empleados = [];
				foreach ($empleados as $key => $value) {
					$array_empleados[strtoupper(TRIM($value->codigo))] = $value->id_empleado;
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[0] <> $hojas_plantilla[0]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 1 DEBE SER ".$hojas_plantilla[0];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>";print_r($info[0][0]);
				if(!isset($info[0][0])) {
					$array_errores_archivo[] = 'EN EL ARCHIVO LA HOJA "ACCIDENTE" DEBE TENER INFORMACIÓN';
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja1 = 30;
				foreach($info[0] AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas_hoja1){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				// echo "<pre>array_data = ";print_r($array_data);

				// Leer data hoja
				$array_identificador_registros = [];
				foreach($array_data AS $valores){
					$partes_fecha = explode('-', $valores[0]);
					if(!TRIM($valores[0]) || (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La información de la columna Fecha reporte <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[0].'" debe tener el formato (YYYY-MM-DD).';
					}

					if(!is_numeric(TRIM($valores[1])) || !in_array(TRIM($valores[1]), [1,2])){
						$array_errores_archivo[] = 'La información de la columna Tipo reporte <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(!TRIM($valores[2]) || !$array_activo[strtoupper(TRIM($valores[2]))]){
						$array_errores_archivo[] = 'La información de la columna Código activo <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[3]) && (!is_numeric(TRIM($valores[3])) || !in_array(TRIM($valores[3]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna Daños activo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[4]) && (!is_numeric(TRIM($valores[4])) || !in_array(TRIM($valores[4]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna Cotización reparación <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[5]) && (TRIM($valores[5]) < 0 || !is_numeric(TRIM($valores[5])))){
						$array_errores_archivo[] = 'La información de la columna Valor cotización <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[6]) && (!is_numeric(TRIM($valores[6])) || !in_array(TRIM($valores[6]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna Activo reparado <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[7]) && !$array_lugar_operacion[strtoupper(TRIM($valores[7]))]){
						$array_errores_archivo[] = 'La información de la columna Código ruta evento <em class = "text-danger"><u>'.$valores[7].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[8]) && !$array_sintoma[strtoupper(TRIM($valores[8]))]){
						$array_errores_archivo[] = 'La información de la columna código tipo incidente <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(!TRIM($valores[9])){
						$array_errores_archivo[] = 'La información de la columna Lugar <em class = "text-danger"><u>'.$valores[9].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[10]) && TRIM($valores[10]) < 0){
						$array_errores_archivo[] = 'La información de la columna Nro informe policial <em class = "text-danger"><u>'.$valores[10].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[11]) && TRIM($valores[11]) < 0){
						$array_errores_archivo[] = 'La información de la columna Id bitácora operacional <em class = "text-danger"><u>'.$valores[11].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[12]) && !$array_areas[strtoupper(TRIM($valores[12]))]){
						$array_errores_archivo[] = 'La información de la columna código proceso responsable <em class = "text-danger"><u>'.$valores[12].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[13]) && !$array_subprocesos[strtoupper(TRIM($valores[12]))][strtoupper(TRIM($valores[13]))]){
						$array_errores_archivo[] = 'La información de la columna código subproceso responsable <em class = "text-danger"><u>'.$valores[13].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[14]) && !$array_cargos[strtoupper(TRIM($valores[12]))][strtoupper(TRIM($valores[14]))]){
						$array_errores_archivo[] = 'La información de la columna Código cargo responsable <em class = "text-danger"><u>'.$valores[14].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[15]) && !$array_procedimientoaplicadoaccidentesincidentes[strtoupper(TRIM($valores[15]))]){
						$array_errores_archivo[] = 'La información de la columna código procedimiento aplicado accidente <em class = "text-danger"><u>'.$valores[15].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[16]) && TRIM($valores[16]) < 0){
						$array_errores_archivo[] = 'La información de la columna Número código ente gestor <em class = "text-danger"><u>'.$valores[16].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[17]) && (!is_numeric(TRIM($valores[17])) || !in_array(TRIM($valores[17]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna Atención jurídica <em class = "text-danger"><u>'.$valores[17].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[18]) && !$array_areatrabajo[strtoupper(TRIM($valores[18]))]){
						$array_errores_archivo[] = 'La información de la columna Area trabajo <em class = "text-danger"><u>'.$valores[18].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}
					
					if(TRIM($valores[19]) && !$array_empleados[strtoupper(TRIM($valores[19]))]){
						$array_errores_archivo[] = 'La información de la columna Código empleado reporte <em class = "text-danger"><u>'.$valores[19].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[20]) && !$array_empleados[strtoupper(TRIM($valores[20]))]){
						$array_errores_archivo[] = 'La información de la columna Código empleado promotor vial <em class = "text-danger"><u>'.$valores[20].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}
					
					if(TRIM($valores[21]) && !$array_empleados[strtoupper(TRIM($valores[21]))]){
						$array_errores_archivo[] = 'La información de la columna Código empleado auxiliar integracion <em class = "text-danger"><u>'.$valores[21].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(TRIM($valores[22]) && (!is_numeric(TRIM($valores[22])) || !in_array(TRIM($valores[22]), [1,2,3]))){
						$array_errores_archivo[] = 'La información de la columna gravedad accidente <em class = "text-danger"><u>'.$valores[22].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(!TRIM($valores[23])){
						$array_errores_archivo[] = 'La información de la columna descripción evento <em class = "text-danger"><u>'.$valores[23].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					if(!TRIM($valores[24]) || !$array_empleados[strtoupper(TRIM($valores[24]))]){
						$array_errores_archivo[] = 'La información de la columna Código operador <em class = "text-danger"><u>'.$valores[24].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}
					
					if(TRIM($valores[25]) && (!is_numeric(TRIM($valores[25])) || !in_array(TRIM($valores[25]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna Operador habitual ruta <em class = "text-danger"><u>'.$valores[25].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}					

					if(TRIM($valores[26]) && (!is_numeric(TRIM($valores[26])) || !in_array(TRIM($valores[26]), [1,2,3]))){
						$array_errores_archivo[] = 'La información de la columna gravedad accidente empleado <em class = "text-danger"><u>'.$valores[26].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}					

					if(TRIM($valores[27]) && (TRIM($valores[27]) < 0 || !is_numeric(TRIM($valores[27])))){
						$array_errores_archivo[] = 'La información de la columna Tiempo incapacidad (HRS) <em class = "text-danger"><u>'.$valores[27].'</u></em> en la hoja "'.$hojas_plantilla[0].'" no es válida.';
					}

					// echo "<pre>";print_r($array_errores_archivo);die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					// Insertar registro
					$Insert = new AccidentesIncidentes();
					$Insert->fecha_reporte = $valores[0];
					$Insert->tipo_reporte = $valores[1];
					$Insert->id_activo = $array_activo[strtoupper(TRIM($valores[2]))];
					$Insert->danos_activo = $valores[3];
					$Insert->cotizacion_reparacion = $valores[4];
					$Insert->valor_cotizacion = $valores[5];
					$Insert->activo_reparado = $valores[6];
					$Insert->id_lugar_operacion = $array_lugar_operacion[strtoupper(TRIM($valores[7]))];
					$Insert->id_sintoma = $array_sintoma[strtoupper(TRIM($valores[8]))];
					$Insert->lugar = $valores[9];
					$Insert->nro_informe_policial = $valores[10];
					$Insert->id_bitacora_operacional = $valores[11];
					$Insert->id_area = $array_areas[strtoupper(TRIM($valores[12]))];
					$Insert->id_subproceso = $array_subprocesos[strtoupper(TRIM($valores[12]))][strtoupper(TRIM($valores[13]))];
					$Insert->id_cargo = $array_cargos[strtoupper(TRIM($valores[12]))][strtoupper(TRIM($valores[14]))];
					$Insert->id_procedimiento_aplicado_accidente = $array_procedimientoaplicadoaccidentesincidentes[strtoupper(TRIM($valores[15]))];
					$Insert->nro_ipat = $valores[16];
					$Insert->atencion_juridica = $valores[17];
					$Insert->area_trabajo = (string)$array_areatrabajo[strtoupper(TRIM($valores[18]))];
					$Insert->id_empleado_reporta = $array_empleados[strtoupper(TRIM($valores[19]))];
					$Insert->id_empleado_promotor_vial = $array_empleados[strtoupper(TRIM($valores[20]))];
					$Insert->id_empleado_auxiliar_integracion = $array_empleados[strtoupper(TRIM($valores[21]))];
					$Insert->gravedad_accidente = $valores[22];
					$Insert->descripcion = TRIM($valores[23]);
					$Insert->id_empleado = $array_empleados[strtoupper(TRIM($valores[24]))];
					$Insert->operador_habitual_ruta = $valores[25];
					$Insert->gravedad_accidente_empleado = $valores[26];
					$Insert->tiempo_incapacidad = $valores[27];
					$Insert->notas_empleado = (string)$valores[28];
/*
$Insert->franja_horario
$Insert->id_accion
*/
					$Insert->usuario_id = Yii::$app->user->id;
					$Insert->fecha_creacion = date('Y-m-d h:i:s');
					$Insert->activate = 1;
					if(!$Insert->save()){
						Yii::error("No se pudo guardar información hoja accidente: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($Insert->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}

					$array_identificador_registros[$valores[29]] = [
						'id_accidentes_incidentes' => $Insert->id_accidentes_incidentes,
						'id_empleado' => $Insert->id_empleado
					];
				}
// echo "<pre>";print_r($array_identificador_registros);

				//-------------------------- SE CARGA HOJA ACCIDENTE - INTERV. ACCIDENTE
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[1] <> $hojas_plantilla[1]){
					$array_errores_archivo[] = "EN EL ARCHIVO HOJA 2 DEBE SER ".$hojas_plantilla[1];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[1] ";print_r($info[1]);
				if(isset($info[1][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[1] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Intervencion accidente incidente
					$intervencion = IntervencionAccidenteIncidente::find()
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_intervencion_accinc = [];
					foreach ($intervencion as $key => $value) {
						$array_intervencion_accinc[strtoupper(TRIM($value->codigo))] = $value->id_intervencion_accidente_incidente;
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[1].'" no es válido.';
						}

						if(!$valores[1] || !$array_intervencion_accinc[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código intervención del accidente <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[1].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$intervencionaccidenteincidenteaccidenteincidente = new IntervencionAccidenteIncidenteAccidenteIncidente();
						$intervencionaccidenteincidenteaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$intervencionaccidenteincidenteaccidenteincidente->id_intervencion_accidente_incidente = $array_intervencion_accinc[strtoupper($valores[1])];
						$intervencionaccidenteincidenteaccidenteincidente->usuario_id = Yii::$app->user->id;
						$intervencionaccidenteincidenteaccidenteincidente->fecha_creacion = date('Y-m-d H:i:s');
						$intervencionaccidenteincidenteaccidenteincidente->activate = 1;					
						if(!$intervencionaccidenteincidenteaccidenteincidente->save()){
							// echo "<pre>";print_r($intervencionaccidenteincidenteaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el intervencionaccidenteincidenteaccidenteincidente: " . print_r($intervencionaccidenteincidenteaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($intervencionaccidenteincidenteaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - ACTOR VIAL
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[2] <> $hojas_plantilla[2]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 3 DEBE SER ".$hojas_plantilla[2];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[2] ";print_r($info[2]);
				if(isset($info[2][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[2] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Actor Vial
					$actorvial = ActorVial::find()
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_actor_vial = [];
					foreach ($actorvial as $key => $value) {
						$array_actor_vial[strtoupper(TRIM($value->codigo))] = $value->id_actor_vial;
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[2].'" no es válido.';
						}

						if(!$valores[1] || !$array_actor_vial[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código actor vial <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[2].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$actorvialaccidenteincidente = new ActorVialAccidenteIncidente();
						$actorvialaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$actorvialaccidenteincidente->id_actor_vial = $array_actor_vial[strtoupper($valores[1])];
						$actorvialaccidenteincidente->usuario_id = Yii::$app->user->id;
						$actorvialaccidenteincidente->fecha_creacion = date('Y-m-d H:i:s');
						$actorvialaccidenteincidente->activate = 1;					
						if(!$actorvialaccidenteincidente->save()){
							// echo "<pre>";print_r($actorvialaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el actorvialaccidenteincidente: " . print_r($actorvialaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($actorvialaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - INFR. FISICA INVOLU
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[3] <> $hojas_plantilla[3]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 4 DEBE SER ".$hojas_plantilla[3];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[3] ";print_r($info[3]);
				if(isset($info[3][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[3] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Infraestructura Física Involucrada
					$infraestructura = ClaseActivo::find()
						->where("activate=:activate", [":activate" => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy(['nombre' => SORT_ASC])
					->All();
					$array_infraestructura = [];
					foreach ($infraestructura as $key => $value) {
						$array_infraestructura[strtoupper(TRIM($value->codigo))] = TRIM($value->id_clase_activo);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[3].'" no es válido.';
						}

						if(!$valores[1] || !$array_infraestructura[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código infraestructura física involucrada <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[3].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$claseactivoaccidentesincidentes = new ClaseActivoAccidentesIncidentes();
						$claseactivoaccidentesincidentes->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$claseactivoaccidentesincidentes->id_clase_activo = $array_infraestructura[strtoupper($valores[1])];
						$claseactivoaccidentesincidentes->usuario_id = Yii::$app->user->id;
						$claseactivoaccidentesincidentes->fecha_creacion = date('Y-m-d H:i:s');
						$claseactivoaccidentesincidentes->activate = 1;					
						if(!$claseactivoaccidentesincidentes->save()){
							// echo "<pre>";print_r($claseactivoaccidentesincidentes->getErrors());
							Yii::error("No se pudo guardar el claseactivoaccidentesincidentes: " . print_r($claseactivoaccidentesincidentes->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($claseactivoaccidentesincidentes->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - AFEC SERV Y OPER
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[4] <> $hojas_plantilla[4]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 5 DEBE SER ".$hojas_plantilla[4];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[4] ";print_r($info[4]);
				if(isset($info[4][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[4] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Afecta Servicio Y La Operación
					$afectacionserviciooperacionaccidenteincidente = AfectacionServicioOperacionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_afectacionserviciooperacionaccidenteincidente = [];
					foreach ($afectacionserviciooperacionaccidenteincidente as $key => $value) {
						$array_afectacionserviciooperacionaccidenteincidente[strtoupper(TRIM($value->codigo))] = TRIM($value->id_afectacion_servicio_operacion_accidente_incidente);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[4].'" no es válido.';
						}

						if(!$valores[1] || !$array_afectacionserviciooperacionaccidenteincidente[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código afecta servicio y la operación <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[4].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$afecseropeaccincaccinc = new AfecSerOpeAccIncAccInc();
						$afecseropeaccincaccinc->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$afecseropeaccincaccinc->id_afectacion_servicio_operacion_accidente_incidente = $array_afectacionserviciooperacionaccidenteincidente[strtoupper($valores[1])];
						$afecseropeaccincaccinc->usuario_id = Yii::$app->user->id;
						$afecseropeaccincaccinc->fecha_creacion = date('Y-m-d H:i:s');
						$afecseropeaccincaccinc->activate = 1;					
						if(!$afecseropeaccincaccinc->save()){
							// echo "<pre>";print_r($afecseropeaccincaccinc->getErrors());
							Yii::error("No se pudo guardar el afecseropeaccincaccinc: " . print_r($afecseropeaccincaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($afecseropeaccincaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - MANIOBRA MOM. SUCES
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[5] <> $hojas_plantilla[5]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 6 DEBE SER ".$hojas_plantilla[5];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[5] ";print_r($info[5]);
				if(isset($info[5][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[5] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Maniobra Del Momento Del Suceso
					$accion = Accion::find()
						->select('accion.id_accion, codigo, UPPER(nombre) AS nombre')
						->innerJoin('accion_area','accion_area.id_accion = accion.id_accion AND accion_area.activate=1 AND accion_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
						->where("id_empresa=:id_empresa AND accion.activate=:activate", [':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
						->andwhere(['id_area' => Yii::$app->params['id_area_gestion_operaciones']])
						->orderBy('nombre')
					->All();
					$array_maniobra = [];
					foreach ($accion as $key => $value) {
						$array_maniobra[strtoupper(TRIM($value->codigo))] = TRIM($value->id_accion);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[5].'" no es válido.';
						}

						if(!$valores[1] || !$array_maniobra[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código maniobra del momento del suceso <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[5].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$accionaccidentesincidentes = new AccionAccidentesIncidentes();
						$accionaccidentesincidentes->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$accionaccidentesincidentes->id_accion = $array_maniobra[strtoupper($valores[1])];
						$accionaccidentesincidentes->usuario_id = Yii::$app->user->id;
						$accionaccidentesincidentes->fecha_creacion = date('Y-m-d H:i:s');
						$accionaccidentesincidentes->activate = 1;					
						if(!$accionaccidentesincidentes->save()){
							// echo "<pre>";print_r($accionaccidentesincidentes->getErrors());
							Yii::error("No se pudo guardar el accionaccidentesincidentes: " . print_r($accionaccidentesincidentes->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($accionaccidentesincidentes->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - OPERADOR PART AFECT
				if($nombres_hojas_archivo[6] <> $hojas_plantilla[6]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 7 DEBE SER ".$hojas_plantilla[6];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[6] ";print_r($info[6]);
				if(isset($info[6][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[6] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					// Se obtiene Partes Afectadas
					$lesionaccidenteincidente = LesionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_lesionaccidenteincidente = [];
					foreach ($lesionaccidenteincidente as $key => $value) {
						$array_lesionaccidenteincidente[strtoupper(TRIM($value->codigo))] = TRIM($value->id_lesion_accidente_incidente);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[6].'" no es válido.';
						}

						if(!$valores[1] || !$array_lesionaccidenteincidente[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código parte afectada <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[6].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$lesionoperadoraccidenteincidente = new LesionOperadorAccidenteIncidente();
						$lesionoperadoraccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$lesionoperadoraccidenteincidente->id_lesion_accidente_incidente = $array_lesionaccidenteincidente[strtoupper($valores[1])];
						$lesionoperadoraccidenteincidente->id_empleado = $array_identificador_registros[$valores[0]]['id_empleado'];
						$lesionoperadoraccidenteincidente->usuario_id = Yii::$app->user->id;
						$lesionoperadoraccidenteincidente->fecha_creacion = date('Y-m-d H:i:s');
						$lesionoperadoraccidenteincidente->activate = 1;					
						if(!$lesionoperadoraccidenteincidente->save()){
							// echo "<pre>";print_r($lesionoperadoraccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el lesionoperadoraccidenteincidente: " . print_r($lesionoperadoraccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($lesionoperadoraccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - LESIONADOS
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[7] <> $hojas_plantilla[7]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 8 DEBE SER ".$hojas_plantilla[7];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[7] ";print_r($info[7]);
				if(isset($info[7][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 7;
					foreach($info[7] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					//Se obtiene Tipo Lesionado
					$rollesionado = RolLesionado::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_rol_lesionados = [];
					foreach($rollesionado AS $value){
						$array_rol_lesionados[strtoupper(TRIM($value->codigo))] = $value->id_rol_lesionado;
					}

					// Se obtiene Partes Afectadas
					$lesionaccidenteincidente = LesionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_lesionaccidenteincidente = [];
					foreach ($lesionaccidenteincidente as $key => $value) {
						$array_lesionaccidenteincidente[strtoupper(TRIM($value->codigo))] = TRIM($value->id_lesion_accidente_incidente);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válido.';
						}

						if(!$valores[1] || !$array_rol_lesionados[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código tipo lesionado <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válido.';
						}

						if(!TRIM($valores[2])){
							$array_errores_archivo[] = 'La información de la columna nombre <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válida.';
						}

						if(!TRIM($valores[3]) || (TRIM($valores[3]) < 0 || !is_numeric(TRIM($valores[3])))){
							$array_errores_archivo[] = 'La información de la columna nro identificación <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válida.';
						}
						if(TRIM($valores[3]) >= $max_nro_identificacion){
							$array_errores_archivo[] = 'La información de la columna nro identificación <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válida.';
						}

						if(!TRIM($valores[4]) || (TRIM($valores[4]) < 0 || !is_numeric(TRIM($valores[4])))){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válida.';
						}
						if(strlen($valores[4])<7 || strlen($valores[4])>10){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[7].'" debe tener 7 a 10 caracteres.';
						}

						$array_parte_afectada = [];
						foreach(explode(';',$valores[5]) AS $dataparteafectada){
							if(!$valores[5] || !$array_lesionaccidenteincidente[strtoupper($dataparteafectada)]){
								$array_errores_archivo[] = 'El código parte del cuerpo afectada <em class = "text-danger"><u>'.$dataparteafectada.'</u></em> en la hoja "'.$hojas_plantilla[7].'" no es válido.';
							}else{
								$array_parte_afectada[] = $dataparteafectada;
							}
						}

						if(TRIM($valores[6]) && (TRIM($valores[6]) < 0 || !is_numeric(TRIM($valores[6])))){
							$array_errores_archivo[] = 'La información de la columna días incapacidad <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja ""'.$hojas_plantilla[7].'" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$lesionadoaccidenteincidente = new LesionadoAccidenteIncidente();
						$lesionadoaccidenteincidente->id_rol_lesionado = $array_rol_lesionados[strtoupper($valores[1])];
						$lesionadoaccidenteincidente->nombre = TRIM($valores[2]);
						$lesionadoaccidenteincidente->cedula = TRIM($valores[3]);
						$lesionadoaccidenteincidente->telefono = TRIM($valores[4]);
						$lesionadoaccidenteincidente->dias_incapacidad = TRIM($valores[6]);
						$lesionadoaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$lesionadoaccidenteincidente->usuario_id = Yii::$app->user->id;
						$lesionadoaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$lesionadoaccidenteincidente->activate = 1;
						if(!$lesionadoaccidenteincidente->save()){
							// echo "<pre>";print_r($lesionadoaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el lesionadoaccidenteincidente: " . print_r($lesionadoaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($lesionadoaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}

						// echo "<pre>array_parte_afectada = ";print_r($array_parte_afectada);
						foreach($array_parte_afectada AS $dpartafec){
							$lesionaccinclesionadoacinc = new LesionAccIncLesionadoAcInc();
							$lesionaccinclesionadoacinc->usuario_id = Yii::$app->user->id;
							$lesionaccinclesionadoacinc->fecha_creacion = date('Y-m-d h:i:s');
							$lesionaccinclesionadoacinc->activate = 1;
							$lesionaccinclesionadoacinc->id_lesionado_accidente_incidente = $lesionadoaccidenteincidente->id_lesionado_accidente_incidente;
							$lesionaccinclesionadoacinc->id_lesion_accidente_incidente = $array_lesionaccidenteincidente[strtoupper($dpartafec)];
							if(!$lesionaccinclesionadoacinc->save()){
								// echo "<pre>";print_r($lesionaccinclesionadoacinc->getErrors());
								Yii::error("No se pudo guardar el lesionaccinclesionadoacinc: " . print_r($lesionaccinclesionadoacinc->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								$array_errores_archivo = [];
								foreach($lesionaccinclesionadoacinc->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
								return $this->render('error-cargue_archivo', [
									'id_modulo' =>  $id_modulo['id_elemento'],
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
									'message' => json_encode($array_errores_archivo),
								]);
								exit;
							}
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - TERCEROS
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[8] <> $hojas_plantilla[8]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 9 DEBE SER ".$hojas_plantilla[8];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[8] ";print_r($info[8]);
				if(isset($info[8][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 11;
					foreach($info[8] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					//Se obtiene Marca
					$marca = Marca::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_marca = [];
					foreach($marca AS $value){
						$array_marca[strtoupper(TRIM($value->codigo))] = $value->id_marca;
					}

					//Se obtiene Tipo Activo
					$tipoactivo = TipoActivo::find()
						->andWhere(['clasificacion' => 'EQUIPO'])
						->andWhere(['activate' => 1])
					->all();
					$array_tipoactivo = [];
					foreach($tipoactivo AS $value){
						$array_tipoactivo[strtoupper(TRIM($value->codigo))] = $value->id_tipo_activo;
					}

					//Se obtiene Clase Activo
					$claseactivo = ClaseActivo::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_claseactivo = [];
					foreach($claseactivo AS $value){
						$array_claseactivo[strtoupper(TRIM($value->codigo))] = $value->id_clase_activo;
					}

					//Se obtiene Aseguradora
					$proveedor = Proveedor::find()
						->where("(codigo IS NOT NULL AND codigo <> '') AND activate=:activate", [":activate" => 1])
						->orderBy(['descripcion' => SORT_ASC])
					->All();
					$array_proveedor = [];$array_data_contacto_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[strtoupper(TRIM($value->codigo))] = $value->id_proveedor;
					}

					//Se obtiene Inventario
					$zonamaquina = ZonaMaquina::find()
						->where("activate=:activate", [":activate" => 1])
						->orderBy(['nombre' => SORT_ASC])
					->All();
					$array_inventario = [];
					foreach ($zonamaquina as $key => $value) {
						$array_inventario[strtoupper(TRIM($value->codigo))] = $value->id_zona_maquina;
					}
// echo "<pre>array_inventario = ";print_r($array_inventario);

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
						}

						if(!TRIM($valores[1])){
							$array_errores_archivo[] = 'La información de la columna nombre <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válida.';
						}

						if(!TRIM($valores[2]) || (TRIM($valores[2]) < 0 || !is_numeric(TRIM($valores[2])))){
							$array_errores_archivo[] = 'La información de la columna nro identificación <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válida.';
						}
						if(TRIM($valores[2]) >= $max_nro_identificacion){
							$array_errores_archivo[] = 'La información de la columna nro identificación <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válida.';
						}

						if(!TRIM($valores[3]) || (TRIM($valores[3]) < 0 || !is_numeric(TRIM($valores[3])))){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válida.';
						}
						if(strlen($valores[3])<7 || strlen($valores[3])>10){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[8].'" debe tener 7 a 10 caracteres.';
						}

						if($valores[4] && !$array_marca[strtoupper($valores[4])]){
							$array_errores_archivo[] = 'El código marca <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
						}

						if($valores[5] && !$array_tipoactivo[strtoupper($valores[5])]){
							$array_errores_archivo[] = 'El código tipo activo <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
						}

						if($valores[6] && !$array_claseactivo[strtoupper($valores[6])]){
							$array_errores_archivo[] = 'El código clase activo <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
						}

						if($valores[8] && !$array_proveedor[strtoupper($valores[8])]){
							$array_errores_archivo[] = 'El código aseguradora <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
						}

						$array_danos = [];
						foreach(explode(';',$valores[9]) AS $dataparteafectada){
							if($valores[9] && !$array_inventario[strtoupper($dataparteafectada)]){
								$array_errores_archivo[] = 'El código inventario daños <em class = "text-danger"><u>'.$dataparteafectada.'</u></em> en la hoja "'.$hojas_plantilla[8].'" no es válido.';
							}else{
								$array_danos[] = $dataparteafectada;
							}
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$terceroaccidentesincidentes = new TerceroAccidentesIncidentes();
						$terceroaccidentesincidentes->nombre = TRIM($valores[1]);
						$terceroaccidentesincidentes->identificacion = TRIM($valores[2]);
						$terceroaccidentesincidentes->telefono = TRIM($valores[3]);
						$terceroaccidentesincidentes->id_marca = $array_marca[strtoupper($valores[4])];
						$terceroaccidentesincidentes->id_tipo_activo = $array_tipoactivo[strtoupper($valores[5])];
						$terceroaccidentesincidentes->id_clase_activo = $array_claseactivo[strtoupper($valores[6])];
						$terceroaccidentesincidentes->placa = TRIM($valores[7]);
						$terceroaccidentesincidentes->id_proveedor = $array_proveedor[strtoupper($valores[8])];
						$terceroaccidentesincidentes->empresa_afiliadora = TRIM($valores[10]);
						$terceroaccidentesincidentes->usuario_id = Yii::$app->user->id;
						$terceroaccidentesincidentes->fecha_creacion = date('Y-m-d h:i:s');
						$terceroaccidentesincidentes->activate = 1;
						$terceroaccidentesincidentes->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$terceroaccidentesincidentes->save()){
							// echo "<pre>";print_r($terceroaccidentesincidentes->getErrors());
							Yii::error("No se pudo guardar el terceroaccidentesincidentes: " . print_r($terceroaccidentesincidentes->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($terceroaccidentesincidentes->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}

						if($array_danos[0]){
							foreach($array_danos AS $dpartafec){
								$danosterceroaccidentesincidentes = new DanosTerceroAccidentesIncidentes();
								$danosterceroaccidentesincidentes->usuario_id = Yii::$app->user->id;
								$danosterceroaccidentesincidentes->fecha_creacion = date('Y-m-d h:i:s');
								$danosterceroaccidentesincidentes->activate = 1;
								$danosterceroaccidentesincidentes->id_tercero_accidentes_incidentes = $terceroaccidentesincidentes->id_tercero_accidentes_incidentes;
								$danosterceroaccidentesincidentes->id_zona_maquina = $array_inventario[strtoupper($dpartafec)];
								if(!$danosterceroaccidentesincidentes->save()){
									// echo "<pre>";print_r($danosterceroaccidentesincidentes->getErrors());
									Yii::error("No se pudo guardar el danosterceroaccidentesincidentes: " . print_r($danosterceroaccidentesincidentes->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									$array_errores_archivo = [];
									foreach($danosterceroaccidentesincidentes->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0].' - '.$hojas_plantilla[8];
									}
									return $this->render('error-cargue_archivo', [
										'id_modulo' =>  $id_modulo['id_elemento'],
										'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
										'message' => json_encode($array_errores_archivo),
									]);
									exit;
								}
							}
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - TESTIGOS
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[9] <> $hojas_plantilla[9]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 10 DEBE SER ".$hojas_plantilla[9];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[9] ";print_r($info[9]);
				if(isset($info[9][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 4;
					foreach($info[9] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[9].'" no es válido.';
						}

						if(!TRIM($valores[2]) || (TRIM($valores[2]) < 0 || !is_numeric(TRIM($valores[2])))){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[9].'" no es válida.';
						}
						if(strlen($valores[2])<7 || strlen($valores[2])>10){
							$array_errores_archivo[] = 'La información de la columna teléfono <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[9].'" debe tener 7 a 10 caracteres.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$testigoaccidentesincidentes = new TestigoAccidentesIncidentes();
						$testigoaccidentesincidentes->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$testigoaccidentesincidentes->nombre = TRIM($valores[1]);
						$testigoaccidentesincidentes->telefono = TRIM($valores[2]);
						$testigoaccidentesincidentes->direccion = TRIM($valores[3]);
						$testigoaccidentesincidentes->usuario_id = Yii::$app->user->id;
						$testigoaccidentesincidentes->fecha_creacion = date('Y-m-d h:i:s');
						$testigoaccidentesincidentes->activate = 1;
						if(!$testigoaccidentesincidentes->save()){
							// echo "<pre>";print_r($testigoaccidentesincidentes->getErrors());
							Yii::error("No se pudo guardar el testigoaccidentesincidentes: " . print_r($testigoaccidentesincidentes->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($testigoaccidentesincidentes->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - ANALISIS - CAU. INM
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[10] <> $hojas_plantilla[10]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 11 DEBE SER ".$hojas_plantilla[10];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[10] ";print_r($info[10]);
				if(isset($info[10][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 4;
					foreach($info[10] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$causainmediata = CausaInmediata::find()
						->select('causa_inmediata.id_causa_inmediata, codigo, UPPER(nombre) AS nombre')
						->innerJoin('causa_inmediata_area','causa_inmediata_area.id_causa_inmediata = causa_inmediata.id_causa_inmediata AND causa_inmediata_area.activate = 1 AND causa_inmediata_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
						->where("causa_inmediata.activate=:activate", [':activate' => 1])
						->orderBy('nombre')
					->All();
					$array_causa_inmediata = [];
					foreach ($causainmediata as $key => $value) {
						$array_causa_inmediata[strtoupper(TRIM($value->codigo))] = TRIM($value->id_causa_inmediata);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[10].'" no es válido.';
						}

						if(!$valores[1] || !$array_causa_inmediata[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código causa inmediata <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[10].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$cauinmaccinc = new CauInmAccInc();
						$cauinmaccinc->usuario_id = Yii::$app->user->id;
						$cauinmaccinc->fecha_creacion = date('Y-m-d h:i:s');
						$cauinmaccinc->activate = 1;
						$cauinmaccinc->id_causa_inmediata = $array_causa_inmediata[strtoupper($valores[1])];
						$cauinmaccinc->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$cauinmaccinc->save()){
							// echo "<pre>";print_r($cauinmaccinc->getErrors());
							Yii::error("No se pudo guardar el cauinmaccinc: " . print_r($cauinmaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($cauinmaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - ANALISIS - CAU. BAS
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[11] <> $hojas_plantilla[11]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 12 DEBE SER ".$hojas_plantilla[11];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[11] ";print_r($info[11]);
				if(isset($info[11][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[11] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$causabasica = CausaBasica::find()
						->select('causa_basica.id_causa_basica, codigo, UPPER(nombre) AS nombre')
						->innerJoin('causa_basica_area','causa_basica_area.id_causa_basica = causa_basica.id_causa_basica AND causa_basica_area.activate = 1 AND causa_basica_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
						->where("causa_basica.activate=:activate", [':activate' => 1])
						->orderBy('nombre')
					->All();
					$array_causa_basica = [];
					foreach ($causabasica as $key => $value) {
						$array_causa_basica[strtoupper(TRIM($value->codigo))] = TRIM($value->id_causa_basica);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[11].'" no es válido.';
						}

						if(!$valores[1] || !$array_causa_basica[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código causa básica <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[11].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$caubasaccinc = new CauBasAccInc();
						$caubasaccinc->usuario_id = Yii::$app->user->id;
						$caubasaccinc->fecha_creacion = date('Y-m-d h:i:s');
						$caubasaccinc->activate = 1;
						$caubasaccinc->id_causa_basica = $array_causa_basica[strtoupper($valores[1])];
						$caubasaccinc->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$caubasaccinc->save()){
							// echo "<pre>";print_r($caubasaccinc->getErrors());
							Yii::error("No se pudo guardar el caubasaccinc: " . print_r($caubasaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($caubasaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ACCIDENTE - ANALISIS - EFEC ACC
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[12] <> $hojas_plantilla[12]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 13 DEBE SER ".$hojas_plantilla[12];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[12] ";print_r($info[12]);
				if(isset($info[12][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[12] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$efectoaccidenteincidente = EfectoAccidenteIncidente::find()
						->select('id_efecto_accidente_incidente, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_efecto_accidente_incidente = [];
					foreach ($efectoaccidenteincidente as $key => $value) {
						$array_efecto_accidente_incidente[strtoupper(TRIM($value->codigo))] = TRIM($value->id_efecto_accidente_incidente);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[12].'" no es válido.';
						}

						if(!$valores[1] || !$array_efecto_accidente_incidente[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código efecto accidente <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[12].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$efeaccincaccinc = new EfeAccIncAccInc();
						$efeaccincaccinc->usuario_id = Yii::$app->user->id;
						$efeaccincaccinc->fecha_creacion = date('Y-m-d h:i:s');
						$efeaccincaccinc->activate = 1;
						$efeaccincaccinc->id_efecto_accidente_incidente = $array_efecto_accidente_incidente[strtoupper($valores[1])];
						$efeaccincaccinc->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$efeaccincaccinc->save()){
							// echo "<pre>";print_r($efeaccincaccinc->getErrors());
							Yii::error("No se pudo guardar el efeaccincaccinc: " . print_r($efeaccincaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($efeaccincaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}	
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[13] <> $hojas_plantilla[13]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 14 DEBE SER ".$hojas_plantilla[13];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[13] ";print_r($info[13]);
				if(isset($info[13][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 7;
					foreach($info[13] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$especificaciondisciplinaria = EspecificacionDisciplinaria::find()
						->select('id_especificacion_disciplinaria, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_especificacion_disciplinaria = [];
					foreach ($especificaciondisciplinaria as $key => $value) {
						$array_especificacion_disciplinaria[strtoupper(TRIM($value->codigo))] = TRIM($value->id_especificacion_disciplinaria);
					}

					$array_investigacion_accidente_incidente = [];
					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[13].'" no es válido.';
						}

						if(!TRIM($valores[1])){
							$array_errores_archivo[] = 'La información de la columna versión operador después del evento <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[13].'" no es válida.';
						}

						$partes_fecha = explode('-', $valores[2]);
						if(TRIM($valores[2]) && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
							$array_errores_archivo[] = 'La información de la columna fecha inicio reparación activo <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[13].'" debe tener el formato (YYYY-MM-DD).';
						}

						if(TRIM($valores[3]) && !$array_especificacion_disciplinaria[strtoupper(TRIM($valores[3]))]){
							$array_errores_archivo[] = 'La información de la columna código accion disciplinaria <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[13].'" no es válida.';
						}

						if(TRIM($valores[4]) && (TRIM($valores[4]) < 0 || !is_numeric(TRIM($valores[4])))){
							$array_errores_archivo[] = 'La información de la columna valor de reparación del activo dentro de la empresa <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[13].'" no es válida.';
						}

						$partes_fecha = explode('-', $valores[5]);
						if(TRIM($valores[5]) && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
							$array_errores_archivo[] = 'La información de la columna fecha fin reparación activo <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "'.$hojas_plantilla[13].'" debe tener el formato (YYYY-MM-DD).';
						}

						if(TRIM($valores[6]) && (TRIM($valores[6]) < 0 || !is_numeric(TRIM($valores[6])))){
							$array_errores_archivo[] = 'La información de la columna días del activo sin operar <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "'.$hojas_plantilla[13].'" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$investigacionaccidenteincidente = new InvestigacionAccidenteIncidente();
						$investigacionaccidenteincidente->observacion = TRIM($valores[1]);
						$investigacionaccidenteincidente->fecha_inicio_reparacion_activo = TRIM($valores[2]);
						$investigacionaccidenteincidente->fecha_fin_reparacion_activo = TRIM($valores[5]);
						$investigacionaccidenteincidente->id_especificacion_disciplinaria = $array_especificacion_disciplinaria[strtoupper(TRIM($valores[3]))];
						$investigacionaccidenteincidente->valor_reparacion_activo_empresa = str_replace(',','',$valores[4]);
						$investigacionaccidenteincidente->tiempo_activo_sin_operar = TRIM($valores[6]);
						$investigacionaccidenteincidente->usuario_id = Yii::$app->user->id;
						$investigacionaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$investigacionaccidenteincidente->activate = 1;
						$investigacionaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$investigacionaccidenteincidente->save()){
							// echo "<pre>";print_r($investigacionaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el investigacionaccidenteincidente: " . print_r($investigacionaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($investigacionaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}

						$array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']] = $investigacionaccidenteincidente->id_investigacion_accidente_incidente;
					}
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN - CAUSA INMEDIATA
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[14] <> $hojas_plantilla[14]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 15 DEBE SER ".$hojas_plantilla[14];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[14] ";print_r($info[14]);
				if(isset($info[14][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[14] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$causainmediata = CausaInmediata::find()
						->select('causa_inmediata.id_causa_inmediata, codigo, UPPER(nombre) AS nombre')
						->innerJoin('causa_inmediata_area','causa_inmediata_area.id_causa_inmediata = causa_inmediata.id_causa_inmediata AND causa_inmediata_area.activate = 1 AND causa_inmediata_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
						->where("causa_inmediata.activate=:activate", [':activate' => 1])
						->orderBy('nombre')
					->All();
					$array_causa_inmediata = [];
					foreach ($causainmediata as $key => $value) {
						$array_causa_inmediata[strtoupper(TRIM($value->codigo))] = TRIM($value->id_causa_inmediata);
					}

					foreach($array_data AS $valores){
						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[14].'" no es válido.';
						}

						if(!$valores[1] || !$array_causa_inmediata[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código causa inmediata <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[14].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$cauinminvaccinc = new CauInmInvAccInc();
						$cauinminvaccinc->usuario_id = Yii::$app->user->id;
						$cauinminvaccinc->fecha_creacion = date('Y-m-d h:i:s');
						$cauinminvaccinc->activate = 1;
						$cauinminvaccinc->id_causa_inmediata = $array_causa_inmediata[strtoupper($valores[1])];
						$cauinminvaccinc->id_investigacion_accidente_incidente = $array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']];
						if(!$cauinminvaccinc->save()){
							// echo "<pre>";print_r($cauinminvaccinc->getErrors());
							Yii::error("No se pudo guardar el cauinminvaccinc: " . print_r($cauinminvaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($cauinminvaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN - CAUSA BASICA
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[15] <> $hojas_plantilla[15]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 16 DEBE SER ".$hojas_plantilla[15];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[15] ";print_r($info[15]);
				if(isset($info[15][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[15] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$causabasica = CausaBasica::find()
						->select('causa_basica.id_causa_basica, codigo, UPPER(nombre) AS nombre')
						->innerJoin('causa_basica_area','causa_basica_area.id_causa_basica = causa_basica.id_causa_basica AND causa_basica_area.activate = 1 AND causa_basica_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
						->where("causa_basica.activate=:activate", [':activate' => 1])
						->orderBy('nombre')
					->All();
					$array_causa_basica = [];
					foreach ($causabasica as $key => $value) {
						$array_causa_basica[strtoupper(TRIM($value->codigo))] = TRIM($value->id_causa_basica);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[15].'" no es válido.';
						}

						if(!$valores[1] || !$array_causa_basica[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código causa básica <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[15].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$caubasinvaccinc = new CauBasInvAccInc();
						$caubasinvaccinc->usuario_id = Yii::$app->user->id;
						$caubasinvaccinc->fecha_creacion = date('Y-m-d h:i:s');
						$caubasinvaccinc->activate = 1;
						$caubasinvaccinc->id_causa_basica = $array_causa_basica[strtoupper($valores[1])];
						$caubasinvaccinc->id_investigacion_accidente_incidente = $array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']];;
						if(!$caubasinvaccinc->save()){
							// echo "<pre>";print_r($caubasinvaccinc->getErrors());
							Yii::error("No se pudo guardar el caubasinvaccinc: " . print_r($caubasinvaccinc->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($caubasinvaccinc->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN - RESPONSA EVENTO
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[16] <> $hojas_plantilla[16]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 17 DEBE SER ".$hojas_plantilla[16];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[16] ";print_r($info[16]);
				if(isset($info[16][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[16] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					//Se obtiene Tipo Lesionado
					$rollesionado = RolLesionado::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->andWhere(['activate' => 1])
					->all();
					$array_rol_lesionados = [];
					foreach($rollesionado AS $value){
						$array_rol_lesionados[strtoupper(TRIM($value->codigo))] = $value->id_rol_lesionado;
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[16].'" no es válido.';
						}

						if(!$valores[1] || !$array_rol_lesionados[strtoupper($valores[1])]){
							$array_errores_archivo[] = 'El código responsabilidad del evento <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[16].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$rollesionadoinvestigacionaccidenteincidente = new RolLesionadoInvestigacionAccidenteIncidente();
						$rollesionadoinvestigacionaccidenteincidente->usuario_id = Yii::$app->user->id;
						$rollesionadoinvestigacionaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$rollesionadoinvestigacionaccidenteincidente->activate = 1;
						$rollesionadoinvestigacionaccidenteincidente->id_rol_lesionado = $array_rol_lesionados[strtoupper($valores[1])];
						$rollesionadoinvestigacionaccidenteincidente->id_investigacion_accidente_incidente = $array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']];
						if(!$rollesionadoinvestigacionaccidenteincidente->save()){
							// echo "<pre>";print_r($rollesionadoinvestigacionaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el rollesionadoinvestigacionaccidenteincidente: " . print_r($rollesionadoinvestigacionaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($rollesionadoinvestigacionaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN - ACCIONES
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[17] <> $hojas_plantilla[17]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 18 DEBE SER ".$hojas_plantilla[15];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[17] ";print_r($info[17]);
				if(isset($info[17][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 3;
					foreach($info[17] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$accioncorrectiva = AccionCorrectiva::find()
						->select('id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_accion_correctiva = [];$array_accion_ids_correctiva = [];
					foreach ($accioncorrectiva as $key => $value) {
						$array_accion_correctiva[strtoupper(TRIM($value->codigo))] = TRIM($value->id_accion_correctiva);
						$array_accion_ids_correctiva[TRIM($value->id_accion_correctiva)] = strtoupper(TRIM($value->codigo));
					}

					$accionmejora = AccionMejora::find()
						->select('id_accion_mejora, id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_accion_mejora = [];
					foreach ($accionmejora as $key => $value) {
						$array_accion_mejora[$array_accion_ids_correctiva[TRIM($value->id_accion_correctiva)]][strtoupper(TRIM($value->codigo))] = TRIM($value->id_accion_mejora);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[17].'" no es válido.';
						}

						if(!TRIM($valores[1]) || !$array_accion_correctiva[strtoupper(TRIM($valores[1]))]){
							$array_errores_archivo[] = 'El código acción correctiva <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[17].'" no es válido.';
						}

						if(TRIM($valores[2]) && !$array_accion_mejora[strtoupper(TRIM($valores[1]))][strtoupper(TRIM($valores[2]))]){
							$array_errores_archivo[] = 'El código acción mejora <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[17].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$investigacionaccidenteincidenteaccionescorrecmejor = new InvestigacionAccidenteIncidenteAccionesCorrecMejor();
						$investigacionaccidenteincidenteaccionescorrecmejor->usuario_id = Yii::$app->user->id;
						$investigacionaccidenteincidenteaccionescorrecmejor->fecha_creacion = date('Y-m-d h:i:s');
						$investigacionaccidenteincidenteaccionescorrecmejor->activate = 1;
						$investigacionaccidenteincidenteaccionescorrecmejor->id_accion_correctiva = $array_accion_correctiva[strtoupper(TRIM($valores[1]))];
						$investigacionaccidenteincidenteaccionescorrecmejor->id_accion_mejora = $array_accion_mejora[strtoupper(TRIM($valores[1]))][strtoupper(TRIM($valores[2]))];
						$investigacionaccidenteincidenteaccionescorrecmejor->id_investigacion_accidente_incidente = $array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']];
						if(!$investigacionaccidenteincidenteaccionescorrecmejor->save()){
							// echo "<pre>";print_r($investigacionaccidenteincidenteaccionescorrecmejor->getErrors());
							Yii::error("No se pudo guardar el investigacionaccidenteincidenteaccionescorrecmejor: " . print_r($investigacionaccidenteincidenteaccionescorrecmejor->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($investigacionaccidenteincidenteaccionescorrecmejor->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA INVESTIGACIÓN - DAÑOS ACTIVO
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[18] <> $hojas_plantilla[18]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 19 DEBE SER ".$hojas_plantilla[18];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[18] ";print_r($info[18]);
				if(isset($info[18][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 2;
					foreach($info[18] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[18].'" no es válido.';
						}

						$dataparte = Parte::find()
							->where("referencia_inteligente=:referencia_inteligente AND activate=1",[":referencia_inteligente"=>TRIM($valores[1])])
						->One();
						if(!$dataparte){
							$array_errores_archivo[] = 'La referencia inteligente <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[18].'" no es válido.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$parteinvestigacionaccidenteincidente = new ParteInvestigacionAccidenteIncidente();
						$parteinvestigacionaccidenteincidente->usuario_id = Yii::$app->user->id;
						$parteinvestigacionaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$parteinvestigacionaccidenteincidente->activate = 1;
						$parteinvestigacionaccidenteincidente->id_parte = $dataparte->id_parte;
						$parteinvestigacionaccidenteincidente->id_investigacion_accidente_incidente = $array_investigacion_accidente_incidente[$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']];;
						if(!$parteinvestigacionaccidenteincidente->save()){
							// echo "<pre>";print_r($parteinvestigacionaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el parteinvestigacionaccidenteincidente: " . print_r($parteinvestigacionaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($parteinvestigacionaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA JURÍDICA
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[19] <> $hojas_plantilla[19]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 20 DEBE SER ".$hojas_plantilla[19];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[19] ";print_r($info[19]);
				if(isset($info[19][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 22;
					foreach($info[19] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					//Se obtiene Aseguradora
					$proveedor = Proveedor::find()
						->where("(codigo IS NOT NULL AND codigo <> '') AND activate=:activate", [":activate" => 1])
						->orderBy(['descripcion' => SORT_ASC])
					->All();
					$array_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[strtoupper(TRIM($value->codigo))] = $value->id_proveedor;
					}

					$resultadofallojuridico = ResultadoFalloJuridico::find()
						->select('id_resultado_fallo_juridico, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_resultado_fallo_juridico = [];
					foreach ($resultadofallojuridico as $key => $value) {
						$array_resultado_fallo_juridico[strtoupper(TRIM($value->codigo))] = TRIM($value->id_resultado_fallo_juridico);
					}

					$tipoacuerdo = TipoAcuerdo::find()
						->select('id_tipo_acuerdo, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_tipo_acuerdo = [];
					foreach ($tipoacuerdo as $key => $value) {
						$array_tipo_acuerdo[strtoupper(TRIM($value->codigo))] = TRIM($value->id_tipo_acuerdo);
					}

					$tipoafectacion = TipoAfectacion::find()
						->select('id_tipo_afectacion, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_tipo_afectacion = [];
					foreach ($tipoafectacion as $key => $value) {
						$array_tipo_afectacion[strtoupper(TRIM($value->codigo))] = TRIM($value->id_tipo_afectacion);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válido.';
						}

						$partes_fecha = explode('-', $valores[1]);
						if(TRIM($valores[1]) && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
							$array_errores_archivo[] = 'La información de la columna fecha audiencia <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[19].'" debe tener el formato (YYYY-MM-DD).';
						}

						if(TRIM($valores[3]) && (!is_numeric(TRIM($valores[3])) || !in_array(TRIM($valores[3]), [0,1]))){
							$array_errores_archivo[] = 'La información de la columna entrego poder representación audiencia <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[4]) && !$array_proveedor[strtoupper(TRIM($valores[4]))]){
							$array_errores_archivo[] = 'La información de la columna código proveedor atención jurídica <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[5]) && (TRIM($valores[5]) < 0 || !is_numeric(TRIM($valores[5])))){
							$array_errores_archivo[] = 'La información de la columna valor atención jurídica <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[6]) && (TRIM($valores[6]) < 0 || !is_numeric(TRIM($valores[6])))){
							$array_errores_archivo[] = 'La información de la columna valor recuperado aseguradora <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[7]) && !$array_resultado_fallo_juridico[strtoupper(TRIM($valores[7]))]){
							$array_errores_archivo[] = 'La información de la columna código resultado audiencia tránsito <em class = "text-danger"><u>'.$valores[7].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[8]) && (TRIM($valores[8]) < 0 || !is_numeric(TRIM($valores[8])))){
							$array_errores_archivo[] = 'La información de la columna valor reserva evento <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[9]) && (TRIM($valores[9]) < 0 || !is_numeric(TRIM($valores[9])))){
							$array_errores_archivo[] = 'La información de la columna valor pagado por operador a terceros <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[10]) && !$array_tipo_acuerdo[strtoupper(TRIM($valores[10]))]){
							$array_errores_archivo[] = 'La información de la columna código tipo acuerdo <em class = "text-danger"><u>'.$valores[10].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[11]) && !$array_tipo_afectacion[strtoupper(TRIM($valores[11]))]){
							$array_errores_archivo[] = 'La información de la columna código tipo afectación <em class = "text-danger"><u>'.$valores[11].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[12]) && (TRIM($valores[12]) < 0 || !is_numeric(TRIM($valores[12])))){
							$array_errores_archivo[] = 'La información de la columna valor pagado por la empresa a terceros <em class = "text-danger"><u>'.$valores[12].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[13]) && (TRIM($valores[13]) < 0 || !is_numeric(TRIM($valores[13])))){
							$array_errores_archivo[] = 'La información de la columna valor recuperado a tercero <em class = "text-danger"><u>'.$valores[13].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[14]) && (TRIM($valores[14]) < 0 || !is_numeric(TRIM($valores[14])))){
							$array_errores_archivo[] = 'La información de la columna valor pagado tercero aseguradora empresa <em class = "text-danger"><u>'.$valores[14].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[15]) && (TRIM($valores[15]) < 0 || !is_numeric(TRIM($valores[15])))){
							$array_errores_archivo[] = 'La información de la columna valor de los servicios jurídicos-polizas <em class = "text-danger"><u>'.$valores[15].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[16]) && (TRIM($valores[16]) < 0 || !is_numeric(TRIM($valores[16])))){
							$array_errores_archivo[] = 'La información de la columna días en patio de tránsito <em class = "text-danger"><u>'.$valores[16].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[17]) && (TRIM($valores[17]) < 0 || !is_numeric(TRIM($valores[17])))){
							$array_errores_archivo[] = 'La información de la columna valor parqueo en patio de tránsito <em class = "text-danger"><u>'.$valores[17].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[18]) && (TRIM($valores[18]) < 0 || !is_numeric(TRIM($valores[18])))){
							$array_errores_archivo[] = 'La información de la columna valor rodamiento <em class = "text-danger"><u>'.$valores[18].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[19]) && (TRIM($valores[19]) < 0 || !is_numeric(TRIM($valores[19])))){
							$array_errores_archivo[] = 'La información de la columna valor grúa <em class = "text-danger"><u>'.$valores[19].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(TRIM($valores[20]) && (TRIM($valores[20]) < 0 || !is_numeric(TRIM($valores[20])))){
							$array_errores_archivo[] = 'La información de la columna valor dejado de producir <em class = "text-danger"><u>'.$valores[20].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						if(!TRIM($valores[21])){
							$array_errores_archivo[] = 'La información de la columna observación costo <em class = "text-danger"><u>'.$valores[21].'</u></em> en la hoja "'.$hojas_plantilla[19].'" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$juridicaaccidenteincidente = new JuridicaAccidenteIncidente();
						if(TRIM($valores[1])){
							$juridicaaccidenteincidente->fecha_audiencia = $valores[1];
						}
						$juridicaaccidenteincidente->mesa_audiencia = str_replace(',','',TRIM($valores[2]));
						$juridicaaccidenteincidente->cede_poder = TRIM($valores[3]);
						$juridicaaccidenteincidente->id_proveedor = $array_proveedor[strtoupper(TRIM($valores[4]))];
						$juridicaaccidenteincidente->valor_atencion_juridica = str_replace(',','',TRIM($valores[5]));
						$juridicaaccidenteincidente->valor_recuperado_aseguradora = str_replace(',','',TRIM($valores[6]));
						$juridicaaccidenteincidente->id_resultado_audiencia = $array_resultado_fallo_juridico[strtoupper(TRIM($valores[7]))];
						$juridicaaccidenteincidente->valor_reserva_evento = str_replace(',','',TRIM($valores[8]));;
						$juridicaaccidenteincidente->valor_pagado_operador_terceros = str_replace(',','',TRIM($valores[9]));
						$juridicaaccidenteincidente->id_resultado_fallo_juridico = $array_resultado_fallo_juridico[strtoupper(TRIM($valores[7]))];;
						$juridicaaccidenteincidente->id_tipo_acuerdo = $array_tipo_acuerdo[strtoupper(TRIM($valores[10]))];
						$juridicaaccidenteincidente->id_tipo_afectacion = $array_tipo_afectacion[strtoupper(TRIM($valores[11]))];
						$juridicaaccidenteincidente->valor_pagado_empresa_terceros = str_replace(',','',TRIM($valores[12]));
						$juridicaaccidenteincidente->valor_pagado_recuperado_tercero = str_replace(',','',TRIM($valores[13]));
						$juridicaaccidenteincidente->valor_pagado_tercero_aseguradoraempresa = str_replace(',','',TRIM($valores[14]));
						$juridicaaccidenteincidente->valor_servicios_juridicos = str_replace(',','',TRIM($valores[15]));
						$juridicaaccidenteincidente->nro_dias_patios = str_replace(',','',TRIM($valores[16]));
						$juridicaaccidenteincidente->valor_patio_transito = str_replace(',','',TRIM($valores[17]));
						$juridicaaccidenteincidente->valor_rodamiento = str_replace(',','',TRIM($valores[18]));
						$juridicaaccidenteincidente->valor_grua = str_replace(',','',TRIM($valores[19]));
						$juridicaaccidenteincidente->valor_no_produccion = str_replace(',','',TRIM($valores[20]));
						$juridicaaccidenteincidente->observacion_costo = TRIM($valores[21]);
						$juridicaaccidenteincidente->usuario_id = Yii::$app->user->id;
						$juridicaaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$juridicaaccidenteincidente->activate = 1;
						$juridicaaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$juridicaaccidenteincidente->save()){
							// echo "<pre>";print_r($juridicaaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el juridicaaccidenteincidente: " . print_r($juridicaaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($juridicaaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA ASEGURADORA				
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[20] <> $hojas_plantilla[20]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 21 DEBE SER ".$hojas_plantilla[20];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[20] ";print_r($info[20]);
				if(isset($info[20][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 6;
					foreach($info[20] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					//Se obtiene Aseguradora
					$proveedor = Proveedor::find()
						->where("(codigo IS NOT NULL AND codigo <> '') AND activate=:activate", [":activate" => 1])
						->orderBy(['descripcion' => SORT_ASC])
					->All();
					$array_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[strtoupper(TRIM($value->codigo))] = $value->id_proveedor;
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[20].'" no es válido.';
						}

						$partes_fecha = explode('-', $valores[1]);
						if(!TRIM($valores[1]) || (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
							$array_errores_archivo[] = 'La información de la columna fecha reporte <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[20].'" debe tener el formato (YYYY-MM-DD).';
						}

						if(TRIM($valores[2]) && !$array_proveedor[strtoupper(TRIM($valores[2]))]){
							$array_errores_archivo[] = 'La información de la columna nombre <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[20].'" no es válida.';
						}

						if(TRIM($valores[3]) && (TRIM($valores[3]) < 0 || !is_numeric(TRIM($valores[3])))){
							$array_errores_archivo[] = 'La información de la columna valor reclamación <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[20].'" no es válida.';
						}

						if(TRIM($valores[4]) && (TRIM($valores[4]) < 0 || !is_numeric(TRIM($valores[4])))){
							$array_errores_archivo[] = 'La información de la columna recobro aseguradora <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[20].'" no es válida.';
						}

						if(TRIM($valores[5]) && (TRIM($valores[5]) < 0 || !is_numeric(TRIM($valores[5])))){
							$array_errores_archivo[] = 'La información de la columna valor deducible <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "'.$hojas_plantilla[20].'" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$aseguradoraaccidenteincidente = new AseguradoraAccidenteIncidente();
						$aseguradoraaccidenteincidente->fecha_reporte = TRIM($valores[1]);
						$aseguradoraaccidenteincidente->id_proveedor = $array_proveedor[strtoupper(TRIM($valores[2]))];
						$aseguradoraaccidenteincidente->valor_reclamacion = str_replace(',','',TRIM($valores[3]));
						$aseguradoraaccidenteincidente->valor_recobro = str_replace(',','',TRIM($valores[4]));
						$aseguradoraaccidenteincidente->valor_deducible = str_replace(',','',TRIM($valores[5]));
						$aseguradoraaccidenteincidente->usuario_id = Yii::$app->user->id;
						$aseguradoraaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$aseguradoraaccidenteincidente->activate = 1;
						$aseguradoraaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						if(!$aseguradoraaccidenteincidente->save()){
							// echo "<pre>";print_r($aseguradoraaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el aseguradoraaccidenteincidente: " . print_r($aseguradoraaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($aseguradoraaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				//-------------------------- SE CARGA HOJA CIERRE				
				// Validar nombre hoja plantilla
				if($nombres_hojas_archivo[21] <> $hojas_plantilla[21]){
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA 22 DEBE SER ".$hojas_plantilla[21];
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// echo "<pre>info[21] ";print_r($info[21]);
				if(isset($info[21][0])) {
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja2 = 5;
					foreach($info[21] AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja2){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					$fallodisciplinario = FalloDisciplinario::find()
						->select('id_fallo_disciplinario, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_fallo_disciplinario = [];
					foreach ($fallodisciplinario as $key => $value) {
						$array_fallo_disciplinario[strtoupper(TRIM($value->codigo))] = TRIM($value->id_fallo_disciplinario);
					}

					$estadoevento = EstadoEvento::find()
						->select('id_estado_evento, codigo, UPPER(nombre) AS nombre')
						->where("activate=:activate", [':activate' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('nombre')
					->All();
					$array_estado_evento = [];
					foreach ($estadoevento as $key => $value) {
						$array_estado_evento[strtoupper(TRIM($value->codigo))] = TRIM($value->id_estado_evento);
					}

					foreach($array_data AS $valores){
						// echo "<pre>";print_r($valores);

						if(!$valores[0] || !$array_identificador_registros[$valores[0]]['id_accidentes_incidentes']){
							$array_errores_archivo[] = 'El identificador <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "'.$hojas_plantilla[21].'" no es válido.';
						}

						if(!TRIM($valores[1]) || !$array_fallo_disciplinario[strtoupper(TRIM($valores[1]))]){
							$array_errores_archivo[] = 'La información de la columna código fallo disciplinario <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "'.$hojas_plantilla[21].'" no es válida.';
						}

						if(!TRIM($valores[2]) || !$array_estado_evento[strtoupper(TRIM($valores[2]))]){
							$array_errores_archivo[] = 'La información de la columna código estado evento <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "'.$hojas_plantilla[21].'" no es válida.';
						}

						if(!TRIM($valores[3]) || (!in_array(TRIM($valores[3]), ['GRAVISIMA','GRAVE','LEVE']))){
							$array_errores_archivo[] = 'La información de la columna severidad <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "'.$hojas_plantilla[21].'" no es válida.';
						}

						if((!TRIM($valores[4]) && TRIM($valores[3])<> 0) || (!is_numeric(TRIM($valores[4])) || !in_array(TRIM($valores[4]), [0,1]))){
							$array_errores_archivo[] = 'La información de la columna cierre definitivo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "'.$hojas_plantilla[21].'" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo);die;
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$cierreaccidenteincidente = new CierreAccidenteIncidente();
						$cierreaccidenteincidente->id_fallo_disciplinario = $array_fallo_disciplinario[strtoupper(TRIM($valores[1]))];
						$cierreaccidenteincidente->id_estado_evento = $array_estado_evento[strtoupper(TRIM($valores[2]))];
						$cierreaccidenteincidente->severidad = TRIM($valores[3]);
						$cierreaccidenteincidente->usuario_id = Yii::$app->user->id;
						$cierreaccidenteincidente->fecha_creacion = date('Y-m-d h:i:s');
						$cierreaccidenteincidente->activate = 1;
						$cierreaccidenteincidente->id_accidentes_incidentes = $array_identificador_registros[$valores[0]]['id_accidentes_incidentes'];
						$cierreaccidenteincidente->cierre_definitivo = TRIM($valores[4]);
						if(!$cierreaccidenteincidente->save()){
							// echo "<pre>";print_r($cierreaccidenteincidente->getErrors());
							Yii::error("No se pudo guardar el cierreaccidenteincidente: " . print_r($cierreaccidenteincidente->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($cierreaccidenteincidente->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' =>  $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo registros incidentes-accidentes',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				$transaction->commit();
				return $this->refresh();
			}

			$params = Yii::$app->request->queryParams;

			if(Yii::$app->request->post()){
				$busqueda_avanzada = [];
				foreach(Yii::$app->request->post() AS $key => $value){
					if($value){
						if($key == 'id_accidentes_incidentes'){
							$key = "accidentes_incidentes.$key";
						}

						if($key == 'id_activo'){
							$key = "accidentes_incidentes.$key";
						}

						if($key == 'id_empleado'){
							$key = "accidentes_incidentes.$key";
						}

						$busqueda_avanzada[$key] = $value;
					}
				}
			}

			if($params['r']){
				$_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['r'] = $params['r'];
				$r = $params['r'];
			}else{
				$r = $_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['r'];
			}
			$params['r'] = $r;
	
			if($params['AccidentesIncidentesSearch']){
				$_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['AccidentesIncidentesSearch'] = $params['AccidentesIncidentesSearch'];
				$AccidentesIncidentesSearch = $params['AccidentesIncidentesSearch'];
			}else{
				$AccidentesIncidentesSearch = $_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['AccidentesIncidentesSearch'];
			}
			$params['AccidentesIncidentesSearch'] = $AccidentesIncidentesSearch;
	
			if($busqueda_avanzada){
				$_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['busqueda_avanzada'] = $busqueda_avanzada;
			}else{
				$busqueda_avanzada = $_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['busqueda_avanzada'];
			}
			$params['busqueda_avanzada'] = $busqueda_avanzada;
			// echo "<pre>params2 ";print_r($params);die;

			$searchModel = new AccidentesIncidentesSearch();
			$dataProvider = $searchModel->search($params);
			return $this->render('registroIncAcc', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Displays a single AccidentesIncidentes model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionViewregistroincacc($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new AccidentesIncidentes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreateregistroincacc()
    {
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

			$model = new AccidentesIncidentes();
			if ($model->load(Yii::$app->request->post())) {
				$objetos = new FuncionesController();
                $transaction = Yii::$app->db->beginTransaction();

                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d h:i:s');
                $model->activate = 1;
                if($model->save()){
					// ------------------------------- DATOS ACCIDENTE
					//Insertar data campo INTERVENCIÓN DEL ACCIDENTE
					if(Yii::$app->request->post('id_intervacion_accidente')){
						foreach (Yii::$app->request->post('id_intervacion_accidente') as $key => $value) {
							$Insert = new IntervencionAccidenteIncidenteAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_intervencion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la intervencion del accidente para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo ACTOR VIAL
					if(Yii::$app->request->post('id_actor_vial')){
						foreach (Yii::$app->request->post('id_actor_vial') as $key => $value) {
							$Insert = new ActorVialAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_actor_vial = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el actor vial para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo INFRAESTRUCTURA FÍSICA INVOLUCRADA
					if(Yii::$app->request->post('Infraestructura_física_involucrada')){
						foreach (Yii::$app->request->post('Infraestructura_física_involucrada') as $key => $value) {
							$Insert = new ClaseActivoAccidentesIncidentes();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_clase_activo = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el actor vial para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo AFECTA SERVICIO Y LA OPERACIÓN
					if(Yii::$app->request->post('id_afectacion_servicio_operacion')){
						foreach (Yii::$app->request->post('id_afectacion_servicio_operacion') as $key => $value) {
							$Insert = new AfecSerOpeAccIncAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_afectacion_servicio_operacion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el afecta servicio y la operación para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo MANIOBRA DEL MOMENTO DEL SUCESO
					if(Yii::$app->request->post('id_accion')){
						foreach (Yii::$app->request->post('id_accion') AS $key => $value) {
							$Insert = new AccionAccidentesIncidentes();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_accion = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la maniobra del momento del suceso para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo PARTES AFECTADAS
					if(Yii::$app->request->post('id_parte_afectada')){
						foreach (Yii::$app->request->post('id_parte_afectada') AS $key => $value) {
							$Insert = new LesionOperadorAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_empleado = $model->id_empleado;
							$Insert->id_lesion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la maniobra del momento del suceso para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data LESIONADOS
					if(Yii::$app->request->post('id_rol_lesionado')[0]){
						$lesiones_accidente_incidente = array_values(Yii::$app->request->post('id_lesion_accidente_incidente'));
						foreach (Yii::$app->request->post('id_rol_lesionado') AS $key => $value) {
							$Insert = new LesionadoAccidenteIncidente();
							$Insert->id_rol_lesionado = $value;
							$Insert->nombre = Yii::$app->request->post('nombre_lesionado')[$key];
							$Insert->cedula = Yii::$app->request->post('identificacion_lesionado')[$key];
							$Insert->telefono = Yii::$app->request->post('telefono_lesionado')[$key];
							$Insert->dias_incapacidad = str_replace(',','',Yii::$app->request->post('diasincapacidad_lesionado')[$key]);
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los lesionados para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
							$id_lesionado_accidente_incidente = $Insert->id_lesionado_accidente_incidente;

							//Insertar data PARTE DEL CUERPO AFECTADA
							if($lesiones_accidente_incidente[$key]){
								foreach ($lesiones_accidente_incidente[$key] AS $key1 => $value1) {
									$Insert = new LesionAccIncLesionadoAcInc();
									$Insert->usuario_id = Yii::$app->user->id;
									$Insert->fecha_creacion = date('Y-m-d h:i:s');
									$Insert->activate = 1;
									$Insert->id_lesionado_accidente_incidente = $id_lesionado_accidente_incidente;
									$Insert->id_lesion_accidente_incidente = $value1;
									if(!$Insert->save()){
										print_r($Insert->getErrors());
										Yii::error("No se pudo guardar las parte del cuerpo afectada para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
									}
								}
							}
						}
					}

					//Insertar data TERCEROS INVOLUCRADOS
					if(Yii::$app->request->post('identificacion_tercero')[0]){
						foreach (Yii::$app->request->post('identificacion_tercero') AS $key => $value) {
							$Insert = new TerceroAccidentesIncidentes();
							$Insert->nombre = Yii::$app->request->post('nombre_tercero')[$key];
							$Insert->identificacion = $value;
							$Insert->telefono = Yii::$app->request->post('telefono_tercero')[$key];
							$Insert->id_marca = Yii::$app->request->post('marca_tercero')[$key];
							$Insert->id_tipo_activo = Yii::$app->request->post('tipo_tercero')[$key];
							$Insert->id_clase_activo = Yii::$app->request->post('clase_tercero')[$key];
							$Insert->placa = Yii::$app->request->post('placa_tercero')[$key];	
							$Insert->id_proveedor = Yii::$app->request->post('aseguradora_tercero')[$key];
							$Insert->empresa_afiliadora = Yii::$app->request->post('empresa_afiliadora')[$key];
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los terceros involucrados para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
							$id_tercero_accidentes_incidentes = $Insert->id_tercero_accidentes_incidentes;

							//Insertar data INVENTARIO DAÑOS
							if(Yii::$app->request->post('inventario_danos')){
								$inventario_danos = array_values(Yii::$app->request->post('inventario_danos'));
								if($inventario_danos[$key]){
									foreach ($inventario_danos[$key] AS $key1 => $value1) {
										$Insert = new DanosTerceroAccidentesIncidentes();
										$Insert->usuario_id = Yii::$app->user->id;
										$Insert->fecha_creacion = date('Y-m-d h:i:s');
										$Insert->activate = 1;
										$Insert->id_tercero_accidentes_incidentes = $id_tercero_accidentes_incidentes;
										$Insert->id_zona_maquina = $value1;
										if(!$Insert->save()){
											Yii::error("No se pudo guardar el inventario daños para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
										}
									}
								}
							}
						}
					}

					//Insertar data TESTIGOS
					if(Yii::$app->request->post('nombre')[0]){
						foreach (Yii::$app->request->post('nombre') AS $key => $value) {
							$Insert = new TestigoAccidentesIncidentes();
							$Insert->nombre = Yii::$app->request->post('nombre')[$key];
							$Insert->telefono = Yii::$app->request->post('telefono')[$key];
							$Insert->direccion = Yii::$app->request->post('direccion')[$key];
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los testigos para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data CAUSA INMEDIATA
					if(Yii::$app->request->post('id_causa_inmediata')){
						foreach (Yii::$app->request->post('id_causa_inmediata') AS $key => $value) {
							$Insert = new CauInmAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_causa_inmediata = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las causas inmediatas para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data CAUSA BÁSICA
					if(Yii::$app->request->post('id_causa_basica')){
						foreach (Yii::$app->request->post('id_causa_basica') AS $key => $value) {
							$Insert = new CauBasAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_causa_basica = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las causas basicas para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data EFECTO ACCIDENTE
					if(Yii::$app->request->post('id_efecto_accidente_incidente')){
						foreach (Yii::$app->request->post('id_efecto_accidente_incidente') AS $key => $value) {
							$Insert = new EfeAccIncAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_efecto_accidente_incidente = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las efecto accidente para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data EVIDENCIAS
					// echo "<pre>";print_r(Yii::$app->request->post('archivos'));die;
					$array_documentos = explode("<||>",trim(Yii::$app->request->post('archivos'), '<||>'));
					$array_documentos = array_unique($array_documentos);
					// echo "<pre>";print_r($array_documentos);die;
					$path = "./uploads/reportes/";
					$dir = opendir($path);

					//Insertar archivos en tabla documentos
					foreach ($array_documentos as $key => $value) {
						if($value){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-registro_inc_acc-'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_accidentes_incidentes.'-registro_inc_acc-'.$value);
							$model_documento = new SoporteAccidentesIncidentes();
							$model_documento->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del reporte inc-acc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}

					//Si existe algun archivo eliminado se borra de la carpeta
					while ($elemento=readdir($dir)){ 
						if(($elemento!='.')&&($elemento!='..')){
							if (strpos($elemento, 'temp_'.Yii::$app->user->id.'-registro_inc_acc-') !== false) {
								unlink("$path$elemento");
							}
						}
					}

					// ------------------------------- DATOS INVESTIGACION
					if(Yii::$app->request->post('observacion')){
						$Insert = new InvestigacionAccidenteIncidente();
						$Insert->observacion = Yii::$app->request->post('observacion');
						$Insert->fecha_inicio_reparacion_activo = Yii::$app->request->post('fecha_inicio_reparacion_activo');
						$Insert->fecha_fin_reparacion_activo = Yii::$app->request->post('fecha_fin_reparacion_activo');
						$Insert->id_especificacion_disciplinaria = Yii::$app->request->post('id_especificacion_disciplinaria');
						$Insert->valor_reparacion_activo_empresa = str_replace(',','',Yii::$app->request->post('valor_reparacion_activo_empresa'));
						$Insert->tiempo_activo_sin_operar = str_replace(',','',Yii::$app->request->post('tiempo_activo_sin_operar'));
						$Insert->usuario_id = Yii::$app->user->id;
						$Insert->fecha_creacion = date('Y-m-d h:i:s');
						$Insert->activate = 1;
						$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
						if(!$Insert->save()){
							Yii::error("No se pudo guardar las datos investigacion para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
						$id_investigacion = $Insert->id_investigacion_accidente_incidente;

						//Insertar data CAUSA INMEDIATA
						if(Yii::$app->request->post('id_causa_inmediata_investigacion')){
							foreach (Yii::$app->request->post('id_causa_inmediata_investigacion') AS $key => $value) {
								$Insert = new CauInmInvAccInc();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_causa_inmediata = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar la causa inmediata para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data CAUSA BASICA
						if(Yii::$app->request->post('id_causa_basica_investigacion')){
							foreach (Yii::$app->request->post('id_causa_basica_investigacion') AS $key => $value) {
								$Insert = new CauBasInvAccInc();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_causa_basica = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar la causa basica para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data RESPONSABILIDAD DEL EVENTO
						if(Yii::$app->request->post('id_rol_lesionado_investigacion')){
							foreach (Yii::$app->request->post('id_rol_lesionado_investigacion') AS $key => $value) {
								$Insert = new RolLesionadoInvestigacionAccidenteIncidente();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_rol_lesionado = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar las responsabilidad del evento para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data ACCIÓN CORRECTIVA
						if(Yii::$app->request->post('acciones_correc')){
							foreach (json_decode(Yii::$app->request->post('acciones_correc')) AS $key => $value) {
								$Insert = new InvestigacionAccidenteIncidenteAccionesCorrecMejor();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_accion_correctiva = $value->id_accion_correctiva;
								$Insert->id_accion_mejora = $value->id_accion_mejora;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar las acciones correctivas mejora para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data DAÑO PRESENTADO EN EL ACTIVO
						if(Yii::$app->request->post('id_dano_presentado_investigacion')){
							foreach (Yii::$app->request->post('id_dano_presentado_investigacion') AS $key => $value) {
								$Insert = new ParteInvestigacionAccidenteIncidente();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_parte = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar el daño presentado en el activo para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}
					}

					// ------------------------------- DATOS JURIDICA
					$Insert = new JuridicaAccidenteIncidente();
					$Insert->fecha_audiencia = Yii::$app->request->post('fecha_audiencia');
					$Insert->mesa_audiencia = str_replace(',','',Yii::$app->request->post('mesa_audiencia'));
					$Insert->cede_poder = Yii::$app->request->post('cede_poder');
					$Insert->id_proveedor = Yii::$app->request->post('id_proveedor_atencion_juridica');
					$Insert->valor_atencion_juridica = str_replace(',','',Yii::$app->request->post('valor_atencion_juridica'));
					$Insert->valor_recuperado_aseguradora = str_replace(',','',Yii::$app->request->post('valor_recuperado_aseguradora'));
					$Insert->id_resultado_audiencia = Yii::$app->request->post('id_resultado_audiencia');
					$Insert->valor_reserva_evento = str_replace(',','',Yii::$app->request->post('valor_reserva_evento'));
					$Insert->valor_pagado_operador_terceros = str_replace(',','',Yii::$app->request->post('valor_pagado_operador_terceros'));
					$Insert->id_resultado_fallo_juridico = Yii::$app->request->post('id_resultado_audiencia');
					$Insert->id_tipo_acuerdo = Yii::$app->request->post('id_tipo_acuerdo');
					$Insert->id_tipo_afectacion = Yii::$app->request->post('id_tipo_afectacion');
					$Insert->valor_pagado_empresa_terceros = str_replace(',','',Yii::$app->request->post('valor_pagado_empresa_terceros'));
					$Insert->valor_pagado_recuperado_tercero = str_replace(',','',Yii::$app->request->post('valor_pagado_recuperado_tercero'));
					$Insert->valor_pagado_tercero_aseguradoraempresa = str_replace(',','',Yii::$app->request->post('valor_pagado_recuperado_tercero_aseguradora_empresa'));
					$Insert->valor_servicios_juridicos = str_replace(',','',Yii::$app->request->post('valor_servicios_juridicos'));
					$Insert->nro_dias_patios = str_replace(',','',Yii::$app->request->post('nro_dias_patios'));
					$Insert->valor_rodamiento = str_replace(',','',Yii::$app->request->post('valor_rodamiento'));
					$Insert->valor_grua = str_replace(',','',Yii::$app->request->post('valor_grua'));
					$Insert->valor_patio_transito = str_replace(',','',Yii::$app->request->post('valor_patio_transito'));
					$Insert->valor_no_produccion = str_replace(',','',Yii::$app->request->post('valor_no_produccion'));
					$Insert->observacion_costo = Yii::$app->request->post('observacion_costo_juridica');
					$Insert->usuario_id = Yii::$app->user->id;
					$Insert->fecha_creacion = date('Y-m-d h:i:s');
					$Insert->activate = 1;
					$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
					if(!$Insert->save()){
						Yii::error("No se pudo guardar las datos juridica para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
					}
					$id_juridica = $Insert->id_juridica_accidente_incidente;

					//Insertar data EVIDENCIAS
					// echo "<pre>";print_r(Yii::$app->request->post('archivos_juridica'));die;
					$array_documentos = explode("<||>",trim(Yii::$app->request->post('archivos_juridica'), '<||>'));
					$array_documentos = array_unique($array_documentos);
					// echo "<pre>";print_r($array_documentos);die;
					$path = "./uploads/reportes/";
					$dir = opendir($path);

					//Insertar archivos en tabla documentos
					foreach ($array_documentos as $key => $value) {
						if($value){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_juridica_'.Yii::$app->user->id.'-registro_inc_acc-'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_accidentes_incidentes.'-registro_inc_acc-'.$value);
							$model_documento = new SoporteJuridicaAccidenteIncidente();
							$model_documento->id_juridica_accidente_incidente = $id_juridica;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								Yii::error("No se pudo guardar las evidencias soporte juridica del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias soporte juridica del reporte inc-acc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}

					//Si existe algun archivo eliminado se borra de la carpeta
					while ($elemento=readdir($dir)){ 
						if(($elemento!='.')&&($elemento!='..')){
							if (strpos($elemento, 'temp_juridica_'.Yii::$app->user->id.'-registro_inc_acc-') !== false) {
								unlink("$path$elemento");
							}
						}
					}
 
					// ------------------------------- DATOS ASEGURADORA
					if(Yii::$app->request->post('fecha_reporte_aseguradora')[0]){
						foreach (Yii::$app->request->post('fecha_reporte_aseguradora') AS $key => $value) {
							$Insert = new AseguradoraAccidenteIncidente();
							$Insert->fecha_reporte = Yii::$app->request->post('fecha_reporte_aseguradora')[$key];
							$Insert->id_proveedor = Yii::$app->request->post('nombre_aseguradora')[$key];
							$Insert->valor_reclamacion = str_replace(',','',Yii::$app->request->post('valor_reclamacion')[$key]);
							$Insert->valor_recobro = str_replace(',','',Yii::$app->request->post('valor_recobro')[$key]);
							$Insert->valor_deducible = str_replace(',','',Yii::$app->request->post('valor_deducible')[$key]);
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las datos aseguradora para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					// ------------------------------- DATOS CIERRE
					if(Yii::$app->request->post('id_fallo_disciplinario')){
						$Insert = new CierreAccidenteIncidente();
						$Insert->id_fallo_disciplinario = Yii::$app->request->post('id_fallo_disciplinario');
						$Insert->id_estado_evento = Yii::$app->request->post('id_estado_evento');
						$Insert->severidad = Yii::$app->request->post('severidad_accinc');
						$Insert->usuario_id = Yii::$app->user->id;
						$Insert->fecha_creacion = date('Y-m-d h:i:s');
						$Insert->activate = 1;
						$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
						$Insert->cierre_definitivo = Yii::$app->request->post('cierre_definitivo');
						if(!$Insert->save()){
							Yii::error("No se pudo guardar las datos cierre para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
						$id_cierre = $Insert->id_cierre_accidente_incidente;
					}

					$transaction->commit();
					$resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
					// Yii::$app->controller->refresh();

					return $this->redirect(['registroincacc', 'id' => $model->id_accidentes_incidentes]);
				}
			}

			$actorvial = ActorVial::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_actorvial = [];
			foreach ($actorvial as $key => $value) {
				$array_actorvial[$value->id_actor_vial] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$intervencionaccidenteincidente = IntervencionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_intervencionaccidenteincidente = [];
			foreach ($intervencionaccidenteincidente as $key => $value) {
				$array_intervencionaccidenteincidente[$value->id_intervencion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}		

			$turno = Turno::find()
				->andWhere(['franja_horaria' => 1])
				->andWhere(['activate' => 1])
			->all();
			$array_franja_horaria = [];
			foreach ($turno as $key => $value) {
				$array_franja_horaria[$value->id_turno] = [
					'label' => TRIM($value->codigo).' - '.TRIM($value->nombre).' ('.$value->hora_inicio.' - '.$value->hora_fin.')',
					'hora_inicio' => $value->hora_inicio,
					'hora_fin' => $value->hora_fin,
				];
			}

			$lugaroperacion = LugarOperacion::find()
				->andWhere(['activate' => 1])
			->all();
			$array_lugar_operacion = [];
			foreach ($lugaroperacion as $key => $value) {
				$array_lugar_operacion[$value->id_lugar_operacion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1 AND sintoma_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['sintoma.activate' => 1])
			->all();
			$array_sintoma = [];
			foreach ($sintoma as $key => $value) {
				$array_sintoma[$value->id_sintoma] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene areas
			$area = Area::find()
				->select('area.id_area, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areas = [];
			foreach ($area as $key => $value) {
				$array_areas[$value->id_area] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene subprocesos
			$subprocesos = Subproceso::find()
				->select('subproceso.id_subproceso, codigo, UPPER(nombre) AS nombre')
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				// ->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 2])
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_subprocesos = [];
			foreach($subprocesos AS $key => $value) {
				foreach($value->subprocesoAreas AS $value1) {
					if($value1->activate == 1){
						$array_subprocesos[$value1->id_area][$value->id_subproceso] = TRIM($value->codigo).' - '.TRIM($value->nombre);
					}
				}
			}

			// Se obtiene cargos
			$cargo = Cargo::find()
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_cargos = [];
			foreach ($cargo as $key => $value) {
				$array_cargos[$value->id_area][$value->id_cargo] = $value->codigo.' - '.$value->nombre;
			}

			$procedimientoaplicadoaccidentesincidentes = ProcedimientoAplicadoAccidentesIncidentes::find()
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_procedimientoaplicadoaccidentesincidentes = [];
			foreach ($procedimientoaplicadoaccidentesincidentes as $key => $value) {
				$array_procedimientoaplicadoaccidentesincidentes[$value->id_procedimiento_aplicado_accidentes_incidentes] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$infraestructura = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_infraestructura = [];
			foreach ($infraestructura as $key => $value) {
				$array_infraestructura[$value->id_clase_activo] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$estructuraarbol = EstructuraArbol::find()
				->where("activate=:activate AND id_arbol = 2", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areatrabajo = [];
			foreach ($estructuraarbol as $key => $value) {
				foreach ($value->bodegas as $key1 => $value1) {
					if($value1->activate == 1){
						$taxonomia = TRIM(str_replace("TAXONOMÍA BODEGA ".Yii::$app->user->identity->codigo_empresa,'',$value->taxonomia));
						$taxonomia = TRIM(TRIM($taxonomia), "|");
						$taxonomia = TRIM(TRIM($taxonomia), "/");
						$taxonomia = str_replace('|','/',$taxonomia);

						$array_areatrabajo[$value1->id_bodega] = $value1->codigo.' - '.$taxonomia;
					}
				}
			}
			asort($array_areatrabajo);

			$rollesionado = RolLesionado::find()
				->where("activate=:activate", [":activate" => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_rol_lesionado = [];
			foreach ($rollesionado as $key => $value) {
				$array_rol_lesionado[$value->id_rol_lesionado] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$afectacionserviciooperacionaccidenteincidente = AfectacionServicioOperacionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_afectacionserviciooperacionaccidenteincidente = [];
			foreach ($afectacionserviciooperacionaccidenteincidente as $key => $value) {
				$array_afectacionserviciooperacionaccidenteincidente[$value->id_afectacion_servicio_operacion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accion = Accion::find()
				->select('accion.id_accion, accion.codigo, UPPER(nombre) AS nombre')
				->innerJoin('accion_area','accion_area.id_accion = accion.id_accion AND accion_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("accion.activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_maniobra = [];
			foreach ($accion as $key => $value) {
				$array_maniobra[$value->id_accion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$empleados = Empleado::find()
				->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = empleado.id_empleado')
				->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
			->all();
			$array_empleados = [];
			foreach ($empleados as $key => $value) {
				$array_empleados[$value['attributes']['id_empleado']] = [
					'estado' => $value['attributes']['activate'],
					'nombre' => $value['attributes']['nombre'].' '.$value['attributes']['apellido'],
					'codigo' => $value['attributes']['codigo'],
					'identificacion' => $value['attributes']['nro_identificacion'],
				];
			}

			$lesionaccidenteincidente = LesionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_lesionaccidenteincidente = [];
			foreach ($lesionaccidenteincidente as $key => $value) {
				$array_lesionaccidenteincidente[$value->id_lesion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$marca = Marca::find()
				->select('id_marca, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_marca = [];
			foreach ($marca as $key => $value) {
				$array_marca[$value->id_marca] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoActivo = TipoActivo::find()
				->where("activate=:activate AND clasificacion=:clasificacion", [":activate" => 1, "clasificacion" => "EQUIPO"])
				// ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_activo = [];
			foreach ($tipoActivo as $key => $value) {
				$array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value->codigo.' - '.$value['attributes']['nombre'];
			}

			$proveedor = Proveedor::find()
				->where("(codigo IS NOT NULL AND codigo <> '') AND activate=:activate", [":activate" => 1])
				->orderBy(['descripcion' => SORT_ASC])
			->All();
			$array_proveedor = [];
			foreach ($proveedor as $key => $value) {
				$array_proveedor[$value->id_proveedor] = $value->codigo.' - '.TRIM($value->descripcion);
			}

			$zonamaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_inventario = [];
			foreach ($zonamaquina as $key => $value) {
				$array_inventario[$value->id_zona_maquina] = $value->codigo.' - '.TRIM($value->nombre);
			}

			$causainmediata = CausaInmediata::find()
				->select('causa_inmediata.id_causa_inmediata, codigo, UPPER(nombre) AS nombre')
				->innerJoin('causa_inmediata_area','causa_inmediata_area.id_causa_inmediata = causa_inmediata.id_causa_inmediata AND causa_inmediata_area.activate = 1 AND causa_inmediata_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("causa_inmediata.activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_causa_inmediata = [];
			foreach ($causainmediata as $key => $value) {
				$array_causa_inmediata[$value->id_causa_inmediata] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$causabasica = CausaBasica::find()
				->select('causa_basica.id_causa_basica, codigo, UPPER(nombre) AS nombre')
				->innerJoin('causa_basica_area','causa_basica_area.id_causa_basica = causa_basica.id_causa_basica AND causa_basica_area.activate = 1 AND causa_basica_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("causa_basica.activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_causa_basica = [];
			foreach ($causabasica as $key => $value) {
				$array_causa_basica[$value->id_causa_basica] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$efectoaccidenteincidente = EfectoAccidenteIncidente::find()
				->select('id_efecto_accidente_incidente, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_efecto_accidente_incidente = [];
			foreach ($efectoaccidenteincidente as $key => $value) {
				$array_efecto_accidente_incidente[$value->id_efecto_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accioncorrectiva = AccionCorrectiva::find()
				->select('id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_accion_correctiva = [];
			foreach ($accioncorrectiva as $key => $value) {
				$array_accion_correctiva[$value->id_accion_correctiva] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accionmejora = AccionMejora::find()
				->select('id_accion_mejora, id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_accion_mejora = [];
			foreach ($accionmejora as $key => $value) {
				$array_accion_mejora[$value->id_accion_correctiva][$value->id_accion_mejora] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$especificaciondisciplinaria = EspecificacionDisciplinaria::find()
				->select('id_especificacion_disciplinaria, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_especificacion_disciplinaria = [];
			foreach ($especificaciondisciplinaria as $key => $value) {
				$array_especificacion_disciplinaria[$value->id_especificacion_disciplinaria] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$resultadofallojuridico = ResultadoFalloJuridico::find()
				->select('id_resultado_fallo_juridico, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_resultado_fallo_juridico = [];
			foreach ($resultadofallojuridico as $key => $value) {
				$array_resultado_fallo_juridico[$value->id_resultado_fallo_juridico] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoacuerdo = TipoAcuerdo::find()
				->select('id_tipo_acuerdo, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_tipo_acuerdo = [];
			foreach ($tipoacuerdo as $key => $value) {
				$array_tipo_acuerdo[$value->id_tipo_acuerdo] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoafectacion = TipoAfectacion::find()
				->select('id_tipo_afectacion, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_tipo_afectacion = [];
			foreach ($tipoafectacion as $key => $value) {
				$array_tipo_afectacion[$value->id_tipo_afectacion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$fallodisciplinario = FalloDisciplinario::find()
				->select('id_fallo_disciplinario, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_fallo_disciplinario = [];
			foreach ($fallodisciplinario as $key => $value) {
				$array_fallo_disciplinario[$value->id_fallo_disciplinario] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$estadoevento = EstadoEvento::find()
				->select('id_estado_evento, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_estado_evento = [];
			foreach ($estadoevento as $key => $value) {
				$array_estado_evento[$value->id_estado_evento] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Obtener registros app
			$objetos = new FuncionesController();
			$resp_importacion_api_firebase = $objetos->actualizar_regis_acci_desde_firestore();

			return $this->render('formulario_registroIncAcc', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'model' => $model,
				'permisos' => $permisos,
				'resp_importacion_api_firebase' => $resp_importacion_api_firebase,

                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'empleados' => $array_empleados,
                'causas' => (new Consultas)->causasAccidentes(),
                'array_infraestructura' => $array_infraestructura,
                'array_tipo_activo' => $array_tipo_activo,
                'permisos' => $permisos,
                'indicadores' => (new AccidentesIncidentesSearch)->indicador(),
				'array_intervencionaccidenteincidente' => $array_intervencionaccidenteincidente,
				'array_franja_horaria' => $array_franja_horaria,
				'array_lugar_operacion' => $array_lugar_operacion,
				'array_sintoma' => $array_sintoma,
				'array_areas' => $array_areas,
				'array_subprocesos' => $array_subprocesos,
				'array_cargos' => $array_cargos,
				'array_procedimientoaplicadoaccidentesincidentes' => $array_procedimientoaplicadoaccidentesincidentes,
				'array_actorvial' => $array_actorvial,				
				'array_areatrabajo' => $array_areatrabajo,
				'array_rol_lesionado' => $array_rol_lesionado,
				'array_afectacionserviciooperacionaccidenteincidente' => $array_afectacionserviciooperacionaccidenteincidente,
				'array_maniobra' => $array_maniobra,
				'array_lesionaccidenteincidente' => $array_lesionaccidenteincidente,
				'array_marca' => $array_marca,
				'array_proveedor' => $array_proveedor,
				'array_inventario' => $array_inventario,
				'array_causa_inmediata' => $array_causa_inmediata,
				'array_causa_basica' => $array_causa_basica,
				'array_efecto_accidente_incidente' => $array_efecto_accidente_incidente,
				'array_accion_correctiva' => $array_accion_correctiva,
				'array_accion_mejora' => $array_accion_mejora,
				'array_especificacion_disciplinaria' => $array_especificacion_disciplinaria,
				'array_resultado_fallo_juridico' => $array_resultado_fallo_juridico,
				'array_tipo_acuerdo' => $array_tipo_acuerdo,
				'array_tipo_afectacion' => $array_tipo_afectacion,
				'array_fallo_disciplinario' => $array_fallo_disciplinario,
				'array_estado_evento' => $array_estado_evento,
				'busqueda_avanzada' => Yii::$app->request->get('busqueda_avanzada'),
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing AccidentesIncidentes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdateregistroincacc($id)
    {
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

			$model = $this->findModelregistroincacc($id);
			if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();

				if($model->save()){
					$objetos = new FuncionesController();

					// ------------------------------- DATOS ACCIDENTE
					//actualizar data campo INTERVENCIÓN DEL ACCIDENTE
					IntervencionAccidenteIncidenteAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_intervacion_accidente')){
						foreach (Yii::$app->request->post('id_intervacion_accidente') as $key => $value) {
							$Insert = new IntervencionAccidenteIncidenteAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_intervencion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la intervencion del accidente para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//actualizar data campo ACTOR VIAL
					ActorVialAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_actor_vial')){
						foreach (Yii::$app->request->post('id_actor_vial') as $key => $value) {
							$Insert = new ActorVialAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_actor_vial = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el actor vial para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo INFRAESTRUCTURA FÍSICA INVOLUCRADA
					ClaseActivoAccidentesIncidentes::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('Infraestructura_física_involucrada')){
						foreach (Yii::$app->request->post('Infraestructura_física_involucrada') as $key => $value) {
							$Insert = new ClaseActivoAccidentesIncidentes();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_clase_activo = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el actor vial para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo AFECTA SERVICIO Y LA OPERACIÓN
					AfecSerOpeAccIncAccInc::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_afectacion_servicio_operacion')){
						foreach (Yii::$app->request->post('id_afectacion_servicio_operacion') as $key => $value) {
							$Insert = new AfecSerOpeAccIncAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_afectacion_servicio_operacion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar el afecta servicio y la operación para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo MANIOBRA DEL MOMENTO DEL SUCESO
					AccionAccidentesIncidentes::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_accion')){
						foreach (Yii::$app->request->post('id_accion') AS $key => $value) {
							$Insert = new AccionAccidentesIncidentes();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_accion = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la maniobra del momento del suceso para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data campo PARTES AFECTADAS
					LesionOperadorAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_parte_afectada')){
						foreach (Yii::$app->request->post('id_parte_afectada') AS $key => $value) {
							$Insert = new LesionOperadorAccidenteIncidente();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->id_empleado = $model->id_empleado;
							$Insert->id_lesion_accidente_incidente = $value;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar la maniobra del momento del suceso para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data LESIONADOS
					$lesionados = LesionadoAccidenteIncidente::find()
						->select('id_lesionado_accidente_incidente')
						->where('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes])
						->asArray()
					->all();
					$array_lesionados = [];
					foreach($lesionados AS $data){
						$array_lesionados[] = $data['id_lesionado_accidente_incidente'];
					}

					if($array_lesionados){
						LesionAccIncLesionadoAcInc::deleteAll('id_lesionado_accidente_incidente IN ('.implode(',',$array_lesionados).')');
					}
					LesionadoAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_rol_lesionado')[0]){
						$lesiones_accidente_incidente = array_values(Yii::$app->request->post('id_lesion_accidente_incidente'));
						foreach (Yii::$app->request->post('id_rol_lesionado') AS $key => $value) {
							$Insert = new LesionadoAccidenteIncidente();
							$Insert->id_rol_lesionado = $value;
							$Insert->nombre = Yii::$app->request->post('nombre_lesionado')[$key];
							$Insert->cedula = Yii::$app->request->post('identificacion_lesionado')[$key];
							$Insert->telefono = Yii::$app->request->post('telefono_lesionado')[$key];
							$Insert->dias_incapacidad = str_replace(',','',Yii::$app->request->post('diasincapacidad_lesionado')[$key]);
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los lesionados para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
							$id_lesionado_accidente_incidente = $Insert->id_lesionado_accidente_incidente;

							//Insertar data PARTE DEL CUERPO AFECTADA
							if($lesiones_accidente_incidente[$key]){
								foreach ($lesiones_accidente_incidente[$key] AS $key1 => $value1) {
									$Insert = new LesionAccIncLesionadoAcInc();
									$Insert->usuario_id = Yii::$app->user->id;
									$Insert->fecha_creacion = date('Y-m-d h:i:s');
									$Insert->activate = 1;
									$Insert->id_lesionado_accidente_incidente = $id_lesionado_accidente_incidente;
									$Insert->id_lesion_accidente_incidente = $value1;
									if(!$Insert->save()){
										print_r($Insert->getErrors());
										Yii::error("No se pudo guardar las parte del cuerpo afectada para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
									}
								}
							}
						}
					}

					//Insertar data TERCEROS INVOLUCRADOS
					$terceros = TerceroAccidentesIncidentes::find()
						->select('id_tercero_accidentes_incidentes')
						->where('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes])
						->asArray()
					->all();
					$array_terceros = [];
					foreach($terceros AS $data){
						$array_terceros[] = $data['id_tercero_accidentes_incidentes'];
					}
					if($array_terceros){
						DanosTerceroAccidentesIncidentes::deleteAll('id_tercero_accidentes_incidentes IN ('.implode(',',$array_terceros).')');
					}

					TerceroAccidentesIncidentes::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('identificacion_tercero')[0]){
						foreach (Yii::$app->request->post('identificacion_tercero') AS $key => $value) {
							$Insert = new TerceroAccidentesIncidentes();
							$Insert->nombre = Yii::$app->request->post('nombre_tercero')[$key];
							$Insert->identificacion = $value;
							$Insert->telefono = Yii::$app->request->post('telefono_tercero')[$key];
							$Insert->id_marca = Yii::$app->request->post('marca_tercero')[$key];
							$Insert->id_tipo_activo = Yii::$app->request->post('tipo_tercero')[$key];
							$Insert->id_clase_activo = Yii::$app->request->post('clase_tercero')[$key];
							$Insert->placa = Yii::$app->request->post('placa_tercero')[$key];	
							$Insert->id_proveedor = Yii::$app->request->post('aseguradora_tercero')[$key];
							$Insert->empresa_afiliadora = Yii::$app->request->post('empresa_afiliadora')[$key];
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los terceros involucrados para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
							$id_tercero_accidentes_incidentes = $Insert->id_tercero_accidentes_incidentes;

							//Insertar data INVENTARIO DAÑOS
							if(Yii::$app->request->post('inventario_danos')){
								$inventario_danos = array_values(Yii::$app->request->post('inventario_danos'));
								if($inventario_danos[$key]){
									foreach ($inventario_danos[$key] AS $key1 => $value1) {
										$Insert = new DanosTerceroAccidentesIncidentes();
										$Insert->usuario_id = Yii::$app->user->id;
										$Insert->fecha_creacion = date('Y-m-d h:i:s');
										$Insert->activate = 1;
										$Insert->id_tercero_accidentes_incidentes = $id_tercero_accidentes_incidentes;
										$Insert->id_zona_maquina = $value1;
										if(!$Insert->save()){
											Yii::error("No se pudo guardar el inventario daños para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
										}
									}
								}
							}
						}
					}

					//Insertar data TESTIGOS
					TestigoAccidentesIncidentes::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('nombre')[0]){
						foreach (Yii::$app->request->post('nombre') AS $key => $value) {
							$Insert = new TestigoAccidentesIncidentes();
							$Insert->nombre = Yii::$app->request->post('nombre')[$key];
							$Insert->telefono = Yii::$app->request->post('telefono')[$key];
							$Insert->direccion = Yii::$app->request->post('direccion')[$key];
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar los testigos para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data CAUSA INMEDIATA
					CauInmAccInc::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_causa_inmediata')){
						foreach (Yii::$app->request->post('id_causa_inmediata') AS $key => $value) {
							$Insert = new CauInmAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_causa_inmediata = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las causas inmediatas para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data CAUSA BÁSICA
					CauBasAccInc::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_causa_basica')){
						foreach (Yii::$app->request->post('id_causa_basica') AS $key => $value) {
							$Insert = new CauBasAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_causa_basica = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las causas basicas para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data EFECTO ACCIDENTE
					EfeAccIncAccInc::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_efecto_accidente_incidente')){
						foreach (Yii::$app->request->post('id_efecto_accidente_incidente') AS $key => $value) {
							$Insert = new EfeAccIncAccInc();
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_efecto_accidente_incidente = $value;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las efecto accidente para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					//Insertar data EVIDENCIAS
					// echo "<pre>";print_r(Yii::$app->request->post('archivos'));die;
					$array_documentos = explode("<||>",trim(Yii::$app->request->post('archivos'), '<||>'));
					$array_documentos = array_unique($array_documentos);
					$array_documentos_insertar = $array_documentos;
					// echo "<pre>";print_r($array_documentos);die;
					$path = "./uploads/reportes/";
					$dir = opendir($path);

					// Se obtiene documentos a existentes a mantener
					$doc = SoporteAccidentesIncidentes::find()
						->select('id_soporte_accidentes_incidentes, nombre')
						->where('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes])
						->andWhere(['IN', 'nombre', $array_documentos])
					->All();
					foreach ($doc as $key => $value) {
						// Search value and delete
						if(($key = array_search($value->nombre, $array_documentos)) !== false) {
							unset($array_documentos_insertar[$key]);
						}
					}

					//Insertar archivos en tabla documentos
					foreach ($array_documentos_insertar as $key => $value) {
						if($value){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-registro_inc_acc-'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_accidentes_incidentes.'-registro_inc_acc-'.$value);
							$model_documento = new SoporteAccidentesIncidentes();
							$model_documento->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del reporte inc-acc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}

					//Si existe algun archivo eliminado se borra de la carpeta
					while ($elemento=readdir($dir)){ 
						if(($elemento!='.')&&($elemento!='..')){
							if (strpos($elemento, 'temp_'.Yii::$app->user->id.'-registro_inc_acc-') !== false) {
								unlink("$path$elemento");
							}
						}
					}

					// ------------------------------- DATOS INVESTIGACION
					//Insertar data CAUSA INMEDIATA
					$investigacion = InvestigacionAccidenteIncidente::find()
						->select('id_investigacion_accidente_incidente')
						->where('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes])
						->asArray()
					->all();
					$array_investigacion = [];
					foreach($investigacion AS $data){
						$array_investigacion[] = $data['id_investigacion_accidente_incidente'];
					}
					if($array_investigacion){
						CauInmInvAccInc::deleteAll('id_investigacion_accidente_incidente IN ('.implode(',',$array_investigacion).')');
						CauBasInvAccInc::deleteAll('id_investigacion_accidente_incidente IN ('.implode(',',$array_investigacion).')');
						RolLesionadoInvestigacionAccidenteIncidente::deleteAll('id_investigacion_accidente_incidente IN ('.implode(',',$array_investigacion).')');
						InvestigacionAccidenteIncidenteAccionesCorrecMejor::deleteAll('id_investigacion_accidente_incidente IN ('.implode(',',$array_investigacion).')');
						ParteInvestigacionAccidenteIncidente::deleteAll('id_investigacion_accidente_incidente IN ('.implode(',',$array_investigacion).')');
					}
					InvestigacionAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('observacion')){
						$Insert = new InvestigacionAccidenteIncidente();
						$Insert->observacion = Yii::$app->request->post('observacion');
						$Insert->fecha_inicio_reparacion_activo = Yii::$app->request->post('fecha_inicio_reparacion_activo');
						$Insert->fecha_fin_reparacion_activo = Yii::$app->request->post('fecha_fin_reparacion_activo');
						$Insert->id_especificacion_disciplinaria = Yii::$app->request->post('id_especificacion_disciplinaria');
						$Insert->valor_reparacion_activo_empresa = str_replace(',','',Yii::$app->request->post('valor_reparacion_activo_empresa'));
						$Insert->tiempo_activo_sin_operar = Yii::$app->request->post('tiempo_activo_sin_operar');
						$Insert->usuario_id = Yii::$app->user->id;
						$Insert->fecha_creacion = date('Y-m-d h:i:s');
						$Insert->activate = 1;
						$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
						if(!$Insert->save()){
							Yii::error("No se pudo guardar las datos investigacion para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
						$id_investigacion = $Insert->id_investigacion_accidente_incidente;

						//Insertar data CAUSA INMEDIATA
						if(Yii::$app->request->post('id_causa_inmediata_investigacion')){
							foreach (Yii::$app->request->post('id_causa_inmediata_investigacion') AS $key => $value) {
								$Insert = new CauInmInvAccInc();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_causa_inmediata = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar la causa inmediata para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data CAUSA BASICA
						if(Yii::$app->request->post('id_causa_basica_investigacion')){
							foreach (Yii::$app->request->post('id_causa_basica_investigacion') AS $key => $value) {
								$Insert = new CauBasInvAccInc();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_causa_basica = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar la causa basica para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data RESPONSABILIDAD DEL EVENTO
						if(Yii::$app->request->post('id_rol_lesionado_investigacion')){
							foreach (Yii::$app->request->post('id_rol_lesionado_investigacion') AS $key => $value) {
								$Insert = new RolLesionadoInvestigacionAccidenteIncidente();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_rol_lesionado = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar las responsabilidad del evento para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data ACCIÓN CORRECTIVA
						if(Yii::$app->request->post('acciones_correc')){
							foreach (json_decode(Yii::$app->request->post('acciones_correc')) AS $key => $value) {
								$Insert = new InvestigacionAccidenteIncidenteAccionesCorrecMejor();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_accion_correctiva = $value->id_accion_correctiva;
								$Insert->id_accion_mejora = $value->id_accion_mejora;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar las acciones correctivas mejora para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}

						//Insertar data DAÑO PRESENTADO EN EL ACTIVO
						if(Yii::$app->request->post('id_dano_presentado_investigacion')){
							foreach (Yii::$app->request->post('id_dano_presentado_investigacion') AS $key => $value) {
								$Insert = new ParteInvestigacionAccidenteIncidente();
								$Insert->usuario_id = Yii::$app->user->id;
								$Insert->fecha_creacion = date('Y-m-d h:i:s');
								$Insert->activate = 1;
								$Insert->id_parte = $value;
								$Insert->id_investigacion_accidente_incidente = $id_investigacion;
								if(!$Insert->save()){
									Yii::error("No se pudo guardar el daño presentado en el activo para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}
					}

					// ------------------------------- DATOS JURIDICA
					// Se obtiene documentos existentes en array y se eliminan
					$array_documentos_existentes = [];
					$docs_existentes = SoporteJuridicaAccidenteIncidente::find()
						->select('id_soporte_juridica_accidente_incidente, nombre')
						->innerJoin('juridica_accidente_incidente','juridica_accidente_incidente.id_juridica_accidente_incidente = soporte_juridica_accidente_incidente.id_juridica_accidente_incidente and juridica_accidente_incidente.activate=1')
						->where('id_accidentes_incidentes=:id_accidentes_incidentes AND soporte_juridica_accidente_incidente.activate=:activate', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes, ':activate' => 1])
					->All();
					foreach ($docs_existentes as $key => $value) {
						$array_documentos_existentes[$value->id_soporte_juridica_accidente_incidente] = $value->nombre;
						SoporteJuridicaAccidenteIncidente::deleteAll('id_soporte_juridica_accidente_incidente=:id_soporte_juridica_accidente_incidente', [':id_soporte_juridica_accidente_incidente' => $value->id_soporte_juridica_accidente_incidente]);
					}

					JuridicaAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					$Insert = new JuridicaAccidenteIncidente();
					$Insert->fecha_audiencia = Yii::$app->request->post('fecha_audiencia');
					$Insert->mesa_audiencia = str_replace(',','',Yii::$app->request->post('mesa_audiencia'));
					$Insert->cede_poder = Yii::$app->request->post('cede_poder');
					$Insert->id_proveedor = Yii::$app->request->post('id_proveedor_atencion_juridica');
					$Insert->valor_atencion_juridica = str_replace(',','',Yii::$app->request->post('valor_atencion_juridica'));
					$Insert->valor_recuperado_aseguradora = str_replace(',','',Yii::$app->request->post('valor_recuperado_aseguradora'));
					$Insert->id_resultado_audiencia = Yii::$app->request->post('id_resultado_audiencia');
					$Insert->valor_reserva_evento = str_replace(',','',Yii::$app->request->post('valor_reserva_evento'));
					$Insert->valor_pagado_operador_terceros = str_replace(',','',Yii::$app->request->post('valor_pagado_operador_terceros'));
					$Insert->id_resultado_fallo_juridico = Yii::$app->request->post('id_resultado_audiencia');
					$Insert->id_tipo_acuerdo = Yii::$app->request->post('id_tipo_acuerdo');
					$Insert->id_tipo_afectacion = Yii::$app->request->post('id_tipo_afectacion');
					$Insert->valor_pagado_empresa_terceros = str_replace(',','',Yii::$app->request->post('valor_pagado_empresa_terceros'));
					$Insert->valor_pagado_recuperado_tercero = str_replace(',','',Yii::$app->request->post('valor_pagado_recuperado_tercero'));
					$Insert->valor_pagado_tercero_aseguradoraempresa = str_replace(',','',Yii::$app->request->post('valor_pagado_recuperado_tercero_aseguradora_empresa'));
					$Insert->valor_servicios_juridicos = str_replace(',','',Yii::$app->request->post('valor_servicios_juridicos'));
					$Insert->nro_dias_patios = str_replace(',','',Yii::$app->request->post('nro_dias_patios'));
					$Insert->valor_rodamiento = str_replace(',','',Yii::$app->request->post('valor_rodamiento'));
					$Insert->valor_grua = str_replace(',','',Yii::$app->request->post('valor_grua'));
					$Insert->valor_patio_transito = str_replace(',','',Yii::$app->request->post('valor_patio_transito'));
					$Insert->valor_no_produccion = str_replace(',','',Yii::$app->request->post('valor_no_produccion'));
					$Insert->observacion_costo = Yii::$app->request->post('observacion_costo_juridica');
					$Insert->usuario_id = Yii::$app->user->id;
					$Insert->fecha_creacion = date('Y-m-d h:i:s');
					$Insert->activate = 1;
					$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
					if(!$Insert->save()){
						Yii::error("No se pudo guardar las datos juridica para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
					}
					$id_juridica = $Insert->id_juridica_accidente_incidente;

					//Insertar data EVIDENCIAS
					// echo "<pre>";print_r(Yii::$app->request->post('archivos_juridica'));die;
					$array_documentos = explode("<||>",trim(Yii::$app->request->post('archivos_juridica'), '<||>'));
					$array_documentos = array_unique($array_documentos);
					// echo "<pre>";print_r($array_documentos);die;
					$path = "./uploads/reportes/";
					$dir = opendir($path);

					// Se obtiene documentos a einsertar
					$array_documentos_nuevos = array_diff($array_documentos, $array_documentos_existentes);
					//Insertar documentos existentes en tabla documentos
					if($array_documentos_existentes){
						foreach ($array_documentos_existentes as $key => $value) {
							if($value){
								$model_documento = new SoporteJuridicaAccidenteIncidente();
								$model_documento->id_juridica_accidente_incidente = $id_juridica;
								$model_documento->nombre = $value;
								$model_documento->usuario_id = Yii::$app->user->id;
								$model_documento->fecha_creacion = date('Y-m-d h:i:s');
								$model_documento->activate = 1;
								if(!$model_documento->save()){
									Yii::error("No se pudo guardar las evidencias soporte juridica del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.OperacionesControllerEmpleadoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias soporte juridica del reporte inc-acc'));
									exit;
								}
							}
						}
					}

					//Insertar documentos nuevos en tabla documentos
					if($array_documentos_nuevos){
						foreach ($array_documentos_nuevos as $key => $value) {
							if($value){
								$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_juridica_'.Yii::$app->user->id.'-registro_inc_acc_juridica-'.$value);
								$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_accidentes_incidentes.'-registro_inc_acc_juridica-'.$value);
								$model_documento = new SoporteJuridicaAccidenteIncidente();
								$model_documento->id_juridica_accidente_incidente = $id_juridica;
								$model_documento->nombre = $nuevo_nombre_archivo;
								$model_documento->usuario_id = Yii::$app->user->id;
								$model_documento->fecha_creacion = date('Y-m-d h:i:s');
								$model_documento->activate = 1;
								if(!$model_documento->save()){
									Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.OperacionesControllerEmpleadoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del reporte inc-acc'));
									exit;
								}

								@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
							}
						}

						//Si existe algun archivo eliminado se borra de la carpeta
						while ($elemento=readdir($dir)){ 
							if(($elemento!='.')&&($elemento!='..')){
								if (strpos($elemento, 'temp_juridica_'.Yii::$app->user->id.'-registro_inc_acc-') !== false) {
									unlink("$path$elemento");
								}
							}
						}
					}

					// ------------------------------- DATOS ASEGURADORA
					AseguradoraAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('fecha_reporte_aseguradora')[0]){
						foreach (Yii::$app->request->post('fecha_reporte_aseguradora') AS $key => $value) {
							$Insert = new AseguradoraAccidenteIncidente();
							$Insert->fecha_reporte = Yii::$app->request->post('fecha_reporte_aseguradora')[$key];
							$Insert->id_proveedor = Yii::$app->request->post('nombre_aseguradora')[$key];
							$Insert->valor_reclamacion = str_replace(',','',Yii::$app->request->post('valor_reclamacion')[$key]);
							$Insert->valor_recobro = str_replace(',','',Yii::$app->request->post('valor_recobro')[$key]);
							$Insert->valor_deducible = str_replace(',','',Yii::$app->request->post('valor_deducible')[$key]);
							$Insert->usuario_id = Yii::$app->user->id;
							$Insert->fecha_creacion = date('Y-m-d h:i:s');
							$Insert->activate = 1;
							$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Insert->save()){
								Yii::error("No se pudo guardar las datos aseguradora para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}

					// ------------------------------- DATOS CIERRE
					CierreAccidenteIncidente::deleteAll('id_accidentes_incidentes=:id_accidentes_incidentes', [':id_accidentes_incidentes' => $model->id_accidentes_incidentes]);
					if(Yii::$app->request->post('id_fallo_disciplinario')){
						$Insert = new CierreAccidenteIncidente();
						$Insert->id_fallo_disciplinario = Yii::$app->request->post('id_fallo_disciplinario');
						$Insert->id_estado_evento = Yii::$app->request->post('id_estado_evento');
						$Insert->severidad = Yii::$app->request->post('severidad_accinc');
						$Insert->usuario_id = Yii::$app->user->id;
						$Insert->fecha_creacion = date('Y-m-d h:i:s');
						$Insert->activate = 1;
						$Insert->id_accidentes_incidentes = $model->id_accidentes_incidentes;
						$Insert->cierre_definitivo = Yii::$app->request->post('cierre_definitivo');
						if(!$Insert->save()){
							Yii::error("No se pudo guardar las datos cierre para registroIncAcc: " . print_r($Insert->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
						$id_cierre = $Insert->id_cierre_accidente_incidente;
					}

					$transaction->commit();
					$resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
					return $this->redirect(['registroincacc', 'id' => $model->id_accidentes_incidentes]);
				}
			}

			$actorvial = ActorVial::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_actorvial = [];
			foreach ($actorvial as $key => $value) {
				$array_actorvial[$value->id_actor_vial] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$intervencionaccidenteincidente = IntervencionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_intervencionaccidenteincidente = [];
			foreach ($intervencionaccidenteincidente as $key => $value) {
				$array_intervencionaccidenteincidente[$value->id_intervencion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}		

			$turno = Turno::find()
				->andWhere(['franja_horaria' => 1])
				->andWhere(['activate' => 1])
			->all();
			$array_franja_horaria = [];
			foreach ($turno as $key => $value) {
				$array_franja_horaria[$value->id_turno] = [
					'label' => TRIM($value->codigo).' - '.TRIM($value->nombre).' ('.$value->hora_inicio.' - '.$value->hora_fin.')',
					'hora_inicio' => $value->hora_inicio,
					'hora_fin' => $value->hora_fin,
				];
			}

			$lugaroperacion = LugarOperacion::find()
				->andWhere(['activate' => 1])
			->all();
			$array_lugar_operacion = [];
			foreach ($lugaroperacion as $key => $value) {
				$array_lugar_operacion[$value->id_lugar_operacion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1 AND sintoma_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['sintoma.activate' => 1])
			->all();
			$array_sintoma = [];
			foreach ($sintoma as $key => $value) {
				$array_sintoma[$value->id_sintoma] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene areas
			$area = Area::find()
				->select('area.id_area, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areas = [];
			foreach ($area as $key => $value) {
				$array_areas[$value->id_area] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene subprocesos
			$subprocesos = Subproceso::find()
				->select('subproceso.id_subproceso, codigo, UPPER(nombre) AS nombre')
				->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
				->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
				// ->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_rrhh'], ":activate" => 1, ":clasificacion" => 2])
				->where("subproceso.activate=:activate AND subproceso_clasificacion.clasificacion=:clasificacion", [":activate" => 1, ":clasificacion" => 2])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_subprocesos = [];
			foreach($subprocesos AS $key => $value) {
				foreach($value->subprocesoAreas AS $value1) {
					if($value1->activate == 1){
						$array_subprocesos[$value1->id_area][$value->id_subproceso] = TRIM($value->codigo).' - '.TRIM($value->nombre);
					}
				}
			}

			// Se obtiene cargos
			$cargo = Cargo::find()
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_cargos = [];
			foreach ($cargo as $key => $value) {
				$array_cargos[$value->id_area][$value->id_cargo] = $value->codigo.' - '.$value->nombre;
			}

			$procedimientoaplicadoaccidentesincidentes = ProcedimientoAplicadoAccidentesIncidentes::find()
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_procedimientoaplicadoaccidentesincidentes = [];
			foreach ($procedimientoaplicadoaccidentesincidentes as $key => $value) {
				$array_procedimientoaplicadoaccidentesincidentes[$value->id_procedimiento_aplicado_accidentes_incidentes] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$infraestructura = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_infraestructura = [];
			foreach ($infraestructura as $key => $value) {
				$array_infraestructura[$value->id_clase_activo] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$estructuraarbol = EstructuraArbol::find()
				->where("activate=:activate AND id_arbol = 2", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areatrabajo = [];
			foreach ($estructuraarbol as $key => $value) {
				foreach ($value->bodegas as $key1 => $value1) {
					if($value1->activate == 1){
						$taxonomia = TRIM(str_replace("TAXONOMÍA BODEGA ".Yii::$app->user->identity->codigo_empresa,'',$value->taxonomia));
						$taxonomia = TRIM(TRIM($taxonomia), "|");
						$taxonomia = TRIM(TRIM($taxonomia), "/");
						$taxonomia = str_replace('|','/',$taxonomia);

						$array_areatrabajo[$value1->id_bodega] = $value1->codigo.' - '.$taxonomia;
					}
				}
			}
			asort($array_areatrabajo);

			$rollesionado = RolLesionado::find()
				->where("activate=:activate", [":activate" => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_rol_lesionado = [];
			foreach ($rollesionado as $key => $value) {
				$array_rol_lesionado[$value->id_rol_lesionado] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$afectacionserviciooperacionaccidenteincidente = AfectacionServicioOperacionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_afectacionserviciooperacionaccidenteincidente = [];
			foreach ($afectacionserviciooperacionaccidenteincidente as $key => $value) {
				$array_afectacionserviciooperacionaccidenteincidente[$value->id_afectacion_servicio_operacion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accion = Accion::find()
				->select('accion.id_accion, codigo, UPPER(nombre) AS nombre')
				->innerJoin('accion_area','accion_area.id_accion = accion.id_accion AND accion_area.activate=1 AND accion_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("id_empresa=:id_empresa AND accion.activate=:activate", [':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
				->andwhere(['id_area' => Yii::$app->params['id_area_gestion_operaciones']])
				->orderBy('nombre')
			->All();
			$array_maniobra = [];
			foreach ($accion as $key => $value) {
				$array_maniobra[$value->id_accion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$empleados = Empleado::find()
				->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = empleado.id_empleado')
				->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
			->all();
			$array_empleados = [];
			foreach ($empleados as $key => $value) {
				$array_empleados[$value['attributes']['id_empleado']] = [
					'estado' => $value['attributes']['activate'],
					'nombre' => $value['attributes']['nombre'].' '.$value['attributes']['apellido'],
					'codigo' => $value['attributes']['codigo'],
					'identificacion' => $value['attributes']['nro_identificacion'],
				];
			}

			$lesionaccidenteincidente = LesionAccidenteIncidente::find()
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->andWhere(['activate' => 1])
			->all();
			$array_lesionaccidenteincidente = [];
			foreach ($lesionaccidenteincidente as $key => $value) {
				$array_lesionaccidenteincidente[$value->id_lesion_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$marca = Marca::find()
				->select('id_marca, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_marca = [];
			foreach ($marca as $key => $value) {
				$array_marca[$value->id_marca] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoActivo = TipoActivo::find()
				->where("activate=:activate AND clasificacion=:clasificacion", [":activate" => 1, "clasificacion" => "EQUIPO"])
				// ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_activo = [];
			foreach ($tipoActivo as $key => $value) {
				$array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value->codigo.' - '.$value['attributes']['nombre'];
			}

			$proveedor = Proveedor::find()
				->where("(codigo IS NOT NULL AND codigo <> '') AND activate=:activate", [":activate" => 1])
				->orderBy(['descripcion' => SORT_ASC])
			->All();
			$array_proveedor = [];$array_data_contacto_proveedor = [];
			foreach ($proveedor as $key => $value) {
				$array_proveedor[$value->id_proveedor] = $value->codigo.' - '.TRIM($value->descripcion);
				if($value->contactoProveedors[0]){
					$array_data_contacto_proveedor[$value->id_proveedor] = [
						'nombre' => $value->contactoProveedors[0]->nombre,
						'telefono' => $value->contactoProveedors[0]->telefono,
					];
				}
			}

			$zonamaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_inventario = [];
			foreach ($zonamaquina as $key => $value) {
				$array_inventario[$value->id_zona_maquina] = $value->codigo.' - '.TRIM($value->nombre);
			}

			$causainmediata = CausaInmediata::find()
				->select('causa_inmediata.id_causa_inmediata, codigo, UPPER(nombre) AS nombre')
				->innerJoin('causa_inmediata_area','causa_inmediata_area.id_causa_inmediata = causa_inmediata.id_causa_inmediata AND causa_inmediata_area.activate = 1 AND causa_inmediata_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("causa_inmediata.activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_causa_inmediata = [];
			foreach ($causainmediata as $key => $value) {
				$array_causa_inmediata[$value->id_causa_inmediata] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$causabasica = CausaBasica::find()
				->select('causa_basica.id_causa_basica, codigo, UPPER(nombre) AS nombre')
				->innerJoin('causa_basica_area','causa_basica_area.id_causa_basica = causa_basica.id_causa_basica AND causa_basica_area.activate = 1 AND causa_basica_area.id_area = '.Yii::$app->params['id_area_gestion_operaciones'])
				->where("causa_basica.activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_causa_basica = [];
			foreach ($causabasica as $key => $value) {
				$array_causa_basica[$value->id_causa_basica] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$efectoaccidenteincidente = EfectoAccidenteIncidente::find()
				->select('id_efecto_accidente_incidente, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_efecto_accidente_incidente = [];
			foreach ($efectoaccidenteincidente as $key => $value) {
				$array_efecto_accidente_incidente[$value->id_efecto_accidente_incidente] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accioncorrectiva = AccionCorrectiva::find()
				->select('id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_accion_correctiva = [];
			foreach ($accioncorrectiva as $key => $value) {
				$array_accion_correctiva[$value->id_accion_correctiva] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$accionmejora = AccionMejora::find()
				->select('id_accion_mejora, id_accion_correctiva, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_accion_mejora = [];
			foreach ($accionmejora as $key => $value) {
				$array_accion_mejora[$value->id_accion_correctiva][$value->id_accion_mejora] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$especificaciondisciplinaria = EspecificacionDisciplinaria::find()
				->select('id_especificacion_disciplinaria, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_especificacion_disciplinaria = [];
			foreach ($especificaciondisciplinaria as $key => $value) {
				$array_especificacion_disciplinaria[$value->id_especificacion_disciplinaria] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$resultadofallojuridico = ResultadoFalloJuridico::find()
				->select('id_resultado_fallo_juridico, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_resultado_fallo_juridico = [];
			foreach ($resultadofallojuridico as $key => $value) {
				$array_resultado_fallo_juridico[$value->id_resultado_fallo_juridico] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoacuerdo = TipoAcuerdo::find()
				->select('id_tipo_acuerdo, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_tipo_acuerdo = [];
			foreach ($tipoacuerdo as $key => $value) {
				$array_tipo_acuerdo[$value->id_tipo_acuerdo] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$tipoafectacion = TipoAfectacion::find()
				->select('id_tipo_afectacion, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_tipo_afectacion = [];
			foreach ($tipoafectacion as $key => $value) {
				$array_tipo_afectacion[$value->id_tipo_afectacion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$fallodisciplinario = FalloDisciplinario::find()
				->select('id_fallo_disciplinario, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_fallo_disciplinario = [];
			foreach ($fallodisciplinario as $key => $value) {
				$array_fallo_disciplinario[$value->id_fallo_disciplinario] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$estadoevento = EstadoEvento::find()
				->select('id_estado_evento, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_estado_evento = [];
			foreach ($estadoevento as $key => $value) {
				$array_estado_evento[$value->id_estado_evento] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Obtener registros app
			$objetos = new FuncionesController();
			$resp_importacion_api_firebase = $objetos->actualizar_regis_acci_desde_firestore();

			return $this->render('formulario_registroIncAcc', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'model' => $model,
				'permisos' => $permisos,
				'resp_importacion_api_firebase' => $resp_importacion_api_firebase,
				'opcion' => Yii::$app->request->post('view'),

                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'empleados' => $array_empleados,
                'causas' => (new Consultas)->causasAccidentes(),
                'array_infraestructura' => $array_infraestructura,
                'array_tipo_activo' => $array_tipo_activo,
                'permisos' => $permisos,
                'indicadores' => (new AccidentesIncidentesSearch)->indicador(),
				'array_intervencionaccidenteincidente' => $array_intervencionaccidenteincidente,
				'array_franja_horaria' => $array_franja_horaria,
				'array_lugar_operacion' => $array_lugar_operacion,
				'array_sintoma' => $array_sintoma,
				'array_areas' => $array_areas,
				'array_subprocesos' => $array_subprocesos,
				'array_cargos' => $array_cargos,
				'array_procedimientoaplicadoaccidentesincidentes' => $array_procedimientoaplicadoaccidentesincidentes,
				'array_actorvial' => $array_actorvial,				
				'array_areatrabajo' => $array_areatrabajo,
				'array_rol_lesionado' => $array_rol_lesionado,
				'array_afectacionserviciooperacionaccidenteincidente' => $array_afectacionserviciooperacionaccidenteincidente,
				'array_maniobra' => $array_maniobra,
				'array_lesionaccidenteincidente' => $array_lesionaccidenteincidente,
				'array_marca' => $array_marca,
				'array_proveedor' => $array_proveedor,
				'array_data_contacto_proveedor' => $array_data_contacto_proveedor,
				'array_inventario' => $array_inventario,
				'array_causa_inmediata' => $array_causa_inmediata,
				'array_causa_basica' => $array_causa_basica,
				'array_efecto_accidente_incidente' => $array_efecto_accidente_incidente,
				'array_accion_correctiva' => $array_accion_correctiva,
				'array_accion_mejora' => $array_accion_mejora,
				'array_especificacion_disciplinaria' => $array_especificacion_disciplinaria,
				'array_resultado_fallo_juridico' => $array_resultado_fallo_juridico,
				'array_tipo_acuerdo' => $array_tipo_acuerdo,
				'array_tipo_afectacion' => $array_tipo_afectacion,
				'array_fallo_disciplinario' => $array_fallo_disciplinario,
				'array_estado_evento' => $array_estado_evento,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing AccidentesIncidentes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDeleteregistroincacc($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AccidentesIncidentes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AccidentesIncidentes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelregistroincacc($id)
    {
        if (($model = AccidentesIncidentes::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionGuardadoarchivosreporte(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            if(Yii::$app->request->post()){
				SWITCH(Yii::$app->request->post('tab')){
					CASE 'accidente':
						$archivo = (isset($_FILES['Evidencias'])) ? $_FILES['Evidencias'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-'.$_POST['nombre_modulo'].'-'.$archivo['name']);

							$model = new SoporteAccidentesIncidentes();
							$model->nombre = UploadedFile::getInstanceByName('Evidencias');
							$model->nombre->saveAs('uploads/reportes/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del reporte inc-acc'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;
					CASE 'juridica':
						$archivo = (isset($_FILES['Evidencias_juridica'])) ? $_FILES['Evidencias_juridica'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_juridica_'.Yii::$app->user->id.'-'.$_POST['nombre_modulo'].'-'.$archivo['name']);

							$model = new SoporteJuridicaAccidenteIncidente();
							$model->nombre = UploadedFile::getInstanceByName('Evidencias_juridica');
							$model->nombre->saveAs('uploads/reportes/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar las evidencias juridica del reporte inc-acc: " . print_r($model->getErrors(), true), "error", "application.controller.OperacionesController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias juridica del reporte inc-acc'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;
				}
            }
            echo json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionEliminacionarchivos(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());
			// echo "<pre>";print_r(Yii::$app->request->get('data')['tab']);
			// die;

            if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				switch(Yii::$app->request->get('data')['tab']){
					CASE 'accidente': 
						$model_archivo = SoporteAccidentesIncidentes::find()
							->where("id_soporte_accidentes_incidentes=:id_soporte_accidentes_incidentes", [":id_soporte_accidentes_incidentes" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el registro del soporte accidentes incidentes'));
							$transaction->rollback();
						}

						if (file_exists("uploads/reportes/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/reportes/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte accidentes incidentes'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte accidentes incidentes eliminado correctamente'));
					BREAK;
					CASE 'juridica':
						$model_archivo = SoporteJuridicaAccidenteIncidente::find()
							->where("id_soporte_juridica_accidente_incidente=:id_soporte_juridica_accidente_incidente", [":id_soporte_juridica_accidente_incidente" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo el registro del soporte juridica accidentes incidentes'));
							$transaction->rollback();
						}

						if (file_exists("uploads/reportes/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/reportes/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte juridica accidentes incidentes'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte juridica accidentes incidentes eliminado correctamente'));
					BREAK;
				}
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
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
                    'message' => 'Section not allowed',
                ]);
            }

			$datos_reporte = $this->findModelregistroincacc(Yii::$app->request->post('id_accidentes_incidentes'));			

			$datos_activo = Activo::find()
				->andWhere(['id_activo' => $datos_reporte->id_activo])
			->One();

			$turno = Turno::find()
				->andWhere(['id_turno' => $datos_reporte->franja_horario])
				->andWhere(['franja_horaria' => 1])
			->One();

			$array_franja_horaria = [];
			if($turno){
				$array_franja_horaria = [
					'label' => TRIM($turno->codigo).' - '.TRIM($turno->nombre).' ('.$turno->hora_inicio.' - '.$turno->hora_fin.')',
					'hora_inicio' => $turno->hora_inicio,
					'hora_fin' => $turno->hora_fin,
				];
			}

			$lugaroperacion = LugarOperacion::find()
				->andWhere(['id_lugar_operacion' => $datos_reporte->id_lugar_operacion])
			->all();
			$array_lugar_operacion = [];
			foreach ($lugaroperacion as $key => $value) {
				$array_lugar_operacion[$value->id_lugar_operacion] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$sintoma = Sintoma::find()
				->andWhere(['id_sintoma' => $datos_reporte->id_sintoma])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
			->all();
			$array_sintoma = [];
			foreach ($sintoma as $key => $value) {
				$array_sintoma[$value->id_sintoma] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}


			// Se obtiene areas
			$area = Area::find()
				->select('area.id_area, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_area' => $datos_reporte->id_area])
			->All();
			$array_areas = [];
			foreach ($area as $key => $value) {
				$array_areas[$value->id_area] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene subprocesos
			$subprocesos = Subproceso::find()
				->andWhere(['id_subproceso' => $datos_reporte->id_subproceso])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_subprocesos = [];
			foreach($subprocesos AS $key => $value) {
				$array_subprocesos[$value->id_subproceso] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			// Se obtiene cargos
			$cargo = Cargo::find()
				->andWhere(['id_cargo' => $datos_reporte->id_cargo])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_cargos = [];
			foreach ($cargo as $key => $value) {
				$array_cargos[$value->id_cargo] = $value->codigo.' - '.$value->nombre;
			}

			$estructuraarbol = EstructuraArbol::find()
				->where("activate=:activate AND id_arbol = 2", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areatrabajo = [];
			foreach ($estructuraarbol as $key => $value) {
				foreach ($value->bodegas as $key1 => $value1) {
					if($value1->activate == 1){
						$taxonomia = TRIM(str_replace("TAXONOMÍA BODEGA ".Yii::$app->user->identity->codigo_empresa,'',$value->taxonomia));
						$taxonomia = TRIM(TRIM($taxonomia), "|");
						$taxonomia = TRIM(TRIM($taxonomia), "/");
						$taxonomia = str_replace('|','/',$taxonomia);

						$array_areatrabajo[$value1->id_bodega] = $value1->codigo.' - '.$taxonomia;
					}
				}
			}
			asort($array_areatrabajo);

			$empleados = Empleado::find()
				->andWhere(['IN', 'id_empresa', Yii::$app->user->identity->id_empresa])
				->andWhere(['IN', 'id_empleado', [$datos_reporte->id_empleado_reporta,$datos_reporte->id_empleado_promotor_vial,$datos_reporte->id_empleado_auxiliar_integracion]])
			->all();
			$array_empleados = [];
			foreach ($empleados as $key => $value) {
				$array_empleados[$value['attributes']['id_empleado']] = [
					'nombre' => $value['attributes']['nombre'].' '.$value['attributes']['apellido'],
					'codigo' => $value['attributes']['codigo'],
					'identificacion' => $value['attributes']['nro_identificacion'],
				];
			}

			$zonamaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_inventario = [];
			foreach ($zonamaquina as $key => $value) {
				$array_inventario[$value->id_zona_maquina] = $value->codigo.' - '.TRIM($value->nombre);
			}

			$especificaciondisciplinaria = EspecificacionDisciplinaria::find()
				->select('id_especificacion_disciplinaria, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_especificacion_disciplinaria = [];
			foreach ($especificaciondisciplinaria as $key => $value) {
				$array_especificacion_disciplinaria[$value->id_especificacion_disciplinaria] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$proveedor = Proveedor::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['descripcion' => SORT_ASC])
			->All();
			$array_proveedor = [];$array_data_contacto_proveedor = [];
			foreach ($proveedor as $key => $value) {
				$array_proveedor[$value->id_proveedor] = $value->codigo.' - '.TRIM($value->descripcion);

				if($value->contactoProveedors[0]){
					$array_data_contacto_proveedor[$value->id_proveedor] = [
						'nombre' => $value->contactoProveedors[0]->nombre,
						'telefono' => $value->contactoProveedors[0]->telefono,
					];
				}				
			}

			$resultadofallojuridico = ResultadoFalloJuridico::find()
				->select('id_resultado_fallo_juridico, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
				->orderBy('nombre')
			->All();
			$array_resultado_fallo_juridico = [];
			foreach ($resultadofallojuridico as $key => $value) {
				$array_resultado_fallo_juridico[$value->id_resultado_fallo_juridico] = TRIM($value->codigo).' - '.TRIM($value->nombre);
			}

			$mpdf = new mPDF([
				'mirrorMargins' => true,
				'format' => 'Legal',
				// 'orientation' => 'L',
				'margin_top' => 10,
				'margin_bottom' => 10,
				'margin_left' => 5,
				'margin_right' => 5,
				'margin_footer' => 5,
				'margin_header' => 5,
			]);

			$mpdf->keep_table_proportions = true;
            $mpdf->Bookmark('Start of the document');
            $mpdf->WriteHTML($this->renderPartial('formato_reporte', [
				'id_accidentes_incidentes' => Yii::$app->request->post('id_accidentes_incidentes')
				,'datos_reporte' => $datos_reporte
				,'datos_activo' => $datos_activo
				,'array_franja_horaria' => $array_franja_horaria
				,'array_lugar_operacion' => $array_lugar_operacion
				,'array_sintoma' => $array_sintoma
				,'array_areas' => $array_areas
				,'array_subprocesos' => $array_subprocesos
				,'array_cargos' => $array_cargos
				,'array_areatrabajo' => $array_areatrabajo
				,'array_empleados' => $array_empleados
				,'array_inventario' => $array_inventario
				,'array_especificacion_disciplinaria' => $array_especificacion_disciplinaria
				,'array_proveedor' => $array_proveedor
				,'array_data_contacto_proveedor' => $array_data_contacto_proveedor
				,'array_resultado_fallo_juridico' => $array_resultado_fallo_juridico
			]));
            $mpdf->Output(date('Y-m-d').'-reporte_incidentes_accidentes #'.Yii::$app->request->post('id_accidentes_incidentes').'.pdf','D');
            exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
    }

    public function actionBuscaroperador(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post()); die;

			$array = [];
			if (Yii::$app->request->post('id')) {
				$empleado = Empleado::find()
					->andWhere(['=','id_empleado', Yii::$app->request->post('id')])
				->all();
				foreach($empleado AS $data){
					// echo "<pre>";print_r($data->attributes);
					$array = $data->attributes;
					$array['padrino'] = TRIM($data->padrino->nombre).' '.TRIM($data->padrino->apellido);

					$datetime1 = date_create(date('Y-m-d'));
					$datetime2 = date_create($data->fecha_ingreso);
					$contador = date_diff($datetime1, $datetime2);
					$anios = (int)$contador->format('%y');
					$meses = round($contador->format('%m')/12,2);
					$array['antiguedad_anios'] = $anios+$meses;

					$array['nivel_experticia'] = (($anios*12) + $meses)>6?'Antiguo':'Nuevo';
					$array['estado'] = Yii::$app->params['estado_registro'][$data->activate];
					
					$datetime1 = date_create(date('Y-m-d'));
					$datetime2 = date_create($data->fecha_nacimiento);
					$contador = date_diff($datetime1, $datetime2);
					$anios = (int)$contador->format('%y');
					$meses = round($contador->format('%m')/12,2);
					$array['edad'] = $anios+$meses;
				}
			}

			// echo "<pre>";print_r($array);die;
			return json_encode($array);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }       
    }

    public function actionBuscaraseguradora(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post()); die;

			$array = [];
			if (Yii::$app->request->post('id')) {
				$proveedor = Proveedor::find()
					->andWhere(['=','id_proveedor', Yii::$app->request->post('id')])
				->all();
				foreach($proveedor AS $data){
					// echo "<pre>";print_r($data->attributes);
					$array = $data->contactoProveedors[0]->attributes;
				}
			}

			// echo "<pre>";print_r($array);die;
			return json_encode($array);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
    }

	// CARGAR LISTADO REVISIÓN PREOPERACIONAL
    public function actionRevision(){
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

            $objetos = new FuncionesController();
            $resp_importacion_api_firebase = $objetos->importar_revisiones_preoperacionales_firestore();

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }                      

            $searchModel = new AlistamientoSearch();
            $params = Yii::$app->request->queryParams;
            $params['permisos'] = $permisos; 
            $dataProvider = $searchModel->search($params); 
            return $this->render('revisionPreoperacional', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
				'formulario' => Yii::$app->controller->module->requestedAction->id,
				'resp_importacion_api_firebase'=> $resp_importacion_api_firebase,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionFormulariorevision(){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $searchModel = new AlistamientoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

			$id_revision = -1;$id_tipo_alistamiento = -1;
			$codigo_alistamiento = 'REVISION PREOPERACIONAL';
            if(isset(Yii::$app->request->post('Alistamiento')['novedad'])){
                $archivo = (isset($_FILES)) ? $_FILES : null;
                $transaction = Yii::$app->db->beginTransaction();
                $vehiculo = Activo::find()
                    ->where("id_activo=:vehiculo", [":vehiculo" => Yii::$app->request->post('vehiculo')])
                ->One();

				if($vehiculo->revisionActivos){
					foreach($vehiculo->revisionActivos AS $data){
						if($data->activate == 1)
							$id_revision = $data->id_revision;
							$id_tipo_alistamiento = $data->revision->tipoAlistamiento->id_tipo_alistamiento;
					}
				}

				// Obtener info del tipo alistamiento asignado a la marca del activo.
				$TipoAlistamiento = TipoAlistamiento::find()
					->innerJoin('tipo_alistamiento_campo', 'tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento')
					->where("tipo_alistamiento.id_tipo_alistamiento=:id_tipo_alistamiento /*AND id_marca=:id_marca*/ AND clase=:clase", [
						':id_tipo_alistamiento' => $id_tipo_alistamiento,
						// ':id_marca' => $vehiculo['attributes']['marca'],
						':clase' => $codigo_alistamiento
					])
				->One();
				// echo "<pre>";print_r($TipoAlistamiento->id_tipo_alistamiento);die;

                $nro_revision = Alistamiento::find()
                    ->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
                    ->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
                ->max('nro_revision');

                $id_fuente = "SYSRP";
                $idpreguntas = explode('||', trim(Yii::$app->request->post('Alistamiento')['idpregunta'], '||'));
                $novedades = explode('||', trim(Yii::$app->request->post('Alistamiento')['novedad'], '||'));
                $instrucciones = explode('||', trim(Yii::$app->request->post('Alistamiento')['instruccion'], '||'));
                $variable_control=VariableControl::findOne($_POST['Alistamiento']['id_variable_control']);

                $Usuario_registrado = Empleado::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id]);                    
                $array_data = [];
                $array_data['usuario_registrado']= strtoupper($Usuario_registrado->nombre).' '.strtoupper($Usuario_registrado->apellido);
                $array_data['nro_revision']= isset($nro_revision)?($nro_revision+1):1;
                $array_data['fecha_reporte']= date('Y-m-d H:i:s');
                $array_data['codigo']=  $vehiculo->codigo;
                $array_data['placa']= $vehiculo->placa;
                $array_data['variable_control']= $variable_control->nombre;
                $array_data['valor_variable']= Yii::$app->request->post('Alistamiento')['valor_variable'];
                $array_data['combustible']=Yii::$app->request->post('Alistamiento')['combustible'];
                $array_data['id_empleado_operador']=Yii::$app->request->post('Alistamiento')['id_empleado_operador'];

                foreach ($novedades as $key => $value) {
                    $alistamiento = new Alistamiento();
                    $alistamiento->fecha_reporte = date('Y-m-d H:i:s');
                    $alistamiento->novedad = $value;
                    $alistamiento->id_variable_control = $_POST['Alistamiento']['id_variable_control'];
                    $alistamiento->valor_variable = $_POST['Alistamiento']['valor_variable'];
                    $alistamiento->combustible = $_POST['Alistamiento']['combustible'];
                    $alistamiento->instruccion_recibida = (isset($instrucciones[$key]))?$instrucciones[$key]:null;
                    $alistamiento->usuario_id = Yii::$app->user->id;
                    $alistamiento->activate = '1';
                    $alistamiento->id_activo = $_POST['vehiculo'];
                    $alistamiento->placa = $vehiculo->placa;
                    $alistamiento->codigo = $vehiculo->codigo;
                    $alistamiento->id_pregunta = $idpreguntas[$key];
                    $alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
                    $alistamiento->tipo = $id_fuente;
                    $alistamiento->id_modo_deteccion = ModoDeteccion::findOne(['cod_system' => $id_fuente])->attributes['id_modo_deteccion'];
					$alistamiento->id_tipo_alistamiento = $TipoAlistamiento->id_tipo_alistamiento;
					$alistamiento->id_empleado_operador = $_POST['Alistamiento']['id_empleado_operador'];
					$alistamiento->id_area = Yii::$app->params['id_area_gestion_activos'];
                    if(!$alistamiento->save()){
                        Yii::error("No se pudo gurdar alistamiento: " . print_r($alistamiento->getErrors(), true), "error", "application.controller.OperacionesController");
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
						$ValorVariableActivo->fecha_lectura = date('Y-m-d H:i:s');
						$ValorVariableActivo->fuente_actualizacion = $id_fuente;
						if(!$ValorVariableActivo->save()){
							Yii::error("No se pudo guardar valor variable en el alistamiento: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
                    }
					//LLenar array con los datos necesarios para el envío del mensaje 
					$array_data['novedad'][]=$value;
					$array_data['instruccion_recibida'][]=(isset($instrucciones[$key]))?$instrucciones[$key]:'';					

                    // INSERTAR SOPORTES DE LA REVISION
                    foreach ($archivo as $id_archivo => $value) {
                        $id_pregunta = explode("-",$id_archivo);
                        if($archivo[$id_archivo]['name'] && $id_pregunta[1] == $idpreguntas[$key]){
                            $nombre_archivo = $alistamiento->nro_revision.'-SOPORTE_'.$id_pregunta[1].'-'.$id_pregunta[2].'.'.pathinfo($archivo[$id_archivo]['name'], PATHINFO_EXTENSION);
                            $model_soporte = new Documento();
                            $model_soporte->nombre = UploadedFile::getInstanceByName($id_archivo);
                            $model_soporte->nombre->saveAs('uploads/alistamiento/'.$nombre_archivo);
                            $model_soporte->nombre = $nombre_archivo;
                            $model_soporte->usuario_id = Yii::$app->user->id;
                            $model_soporte->id_alistamiento = $alistamiento->id_alistamiento;
                            if(!$model_soporte->save()){
                                Yii::error("No se pudo guardar: " . print_r($model_soporte->getErrors(), true), "error", "application.controller.OperacionesController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el soporte'));
                                exit;
                            }
                        }
                    }
                }
                if($array_data['novedad']){
                    $mensaje=(new consultas)->correoRevisionPreoperacional($array_data);
                    $array_correos_empresa=(new consultas)->consultarDestinatariosCorreos(Yii::$app->user->identity->empleado_id,14);
                    foreach ($array_correos_empresa as $id_empresa => $value) {
                        $controlador = new FuncionesController();
                        $controlador->sendMail($mensaje, $value);
                    }
                }
                $transaction->commit();
                return $this->redirect(["revision"]);
            }

            // Obtener la marca del vehiculo para obtener la respectivas lista revisión
            $vehiculo = Activo::find()
                ->where("id_activo=:vehiculo", [":vehiculo" => $_POST['vehiculo']])
            ->One();

			if($vehiculo->revisionActivos){
				foreach($vehiculo->revisionActivos AS $data){
					if($data->activate == 1){
						$id_revision = $data->id_revision;
						$id_tipo_alistamiento = $data->revision->tipoAlistamiento->id_tipo_alistamiento;
					}
				}
			}

            $images = TipoAlistamiento::find()
				->innerJoin('tipo_alistamiento_campo', 'tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento')
                ->where("tipo_alistamiento.id_tipo_alistamiento=:id_tipo_alistamiento /*AND id_marca=:id_marca*/ AND clase=:clase", [
					':id_tipo_alistamiento' => $id_tipo_alistamiento,
					// ':id_marca' => $vehiculo['attributes']['marca'],
					':clase' => $codigo_alistamiento
				])
            ->One();
            $array_images = [
                'img1' => $images['attributes']['imagen1'],
                'img2' => $images['attributes']['imagen2'],
            ];
			// Se obtiene la marca de la revision asociada al activo
			// $id_marca = $vehiculo['attributes']['marca'];
			$id_marca = $images->id_marca;

            // $array_seccion = (new Users)->seccionesFormulario_new($respuesta['key'], !empty($id_marca)?$id_marca:0, $codigo_alistamiento, $id_revision);
			$count = count($array_seccion ?? []);
			if($count==0){
				$array_seccion = (new InspeccionPeriodicaSearch)->seccionesFormulario($id_tipo_alistamiento);
			}

			// echo "<pre>array_seccion ";print_r($array_seccion);die;

			// echo ' <br/>id_revision '.$id_revision;
			// echo ' <br/>id_tipo_alistamiento '.$id_tipo_alistamiento;
			// echo ' <br/>id_elemento '.$id_modulo['id_elemento'];
			// echo ' <br/>key '.$respuesta['key'];
			// die;

			if($_POST['vehiculo']){
				$query = Empleado::find()
					->innerJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
					->innerJoin('cargo','cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1')
					->where("empleado.activate=:activate", [':activate' => 1]);

				// Aplicar filtro solo si hay códigos
				if (!empty(Yii::$app->params['codigo_cargos_revision_preoperacional'])) {
					$query->andWhere(['IN', 'cargo.codigo', Yii::$app->params['codigo_cargos_revision_preoperacional']]);
				}
				$Empleado = $query->all();

				$array_empleados_activo = [];
				foreach ($Empleado as $key => $value) {
					$array_empleados_activo[$value->id_empleado] = trim($value->nombre).' '.trim($value->apellido);
				}
			}

            $EmpleadoActivo = EmpleadoActivo::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":id_empleado" => Yii::$app->user->identity->empleado_id, 'activate' => 1])
            ->All();
            $lista_ac_usuario = '';
            foreach ($EmpleadoActivo as $key => $value) {
                $lista_ac_usuario.= $value['id_activo'].',';
            }
            $lista_ac_usuario = trim( $lista_ac_usuario, ',');

            return $this->render('formularioRevision', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'estandar' => $images->estandar,
				'items_marcados' => $images->items_marcados,
                'array_seccion' => $array_seccion,
                'array_images' => $array_images,
                'id_activo' => isset($_POST['vehiculo'])?$_POST['vehiculo']:null,
				'array_empleados_activo' => $array_empleados_activo,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa(null, $lista_ac_usuario),
                'variables_vehiculos_empresa' => isset($_POST['vehiculo'])?((new consultas)->variablesVehiculosEmpresa(null,'revision_preoperacional', $_POST['vehiculo'])):null,
                'model' => new Alistamiento(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
    }

    public function actionPdfrevision(){
        try {
			ini_set('pcre.backtrack_limit', '2000000');

            date_default_timezone_set('America/Bogota');
			ini_set('memory_limit', '512M');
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

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            // echo"<pre>-->";print_r(Yii::$app->request->post());die;

            // Obtener la marca del id_activo para obtener la respectivas lista revisión
            $vehiculo = Activo::find()
                ->where("id_activo=:id_activo", [":id_activo" => Yii::$app->request->post('id_activo')])
            ->One();

			if($vehiculo->revisionActivos){
				foreach($vehiculo->revisionActivos AS $data){
					if($data->activate == 1){
						$id_revision = $data->id_revision;
						$id_tipo_alistamiento = $data->revision->tipoAlistamiento->id_tipo_alistamiento;
					}
				}
			}

			$codigo_alistamiento = 'REVISION PREOPERACIONAL';
			// Obtener info del tipo alistamiento asignado a la marca del activo.
            $images = TipoAlistamiento::find()
				->innerJoin('revision', 'tipo_alistamiento.id_tipo_alistamiento = revision.id_tipo_alistamiento')
                ->where("revision.id_revision=:id_revision AND clase=:clase", [
					':id_revision' => $id_revision,
					':clase' => $codigo_alistamiento
				])
            ->One();
			$array_images = [
				'encabezado' => $images['attributes']['encabezado_formato'],
				'img1' => $images['attributes']['imagen1'],
				'img2' => $images['attributes']['imagen2'],
			];

			// Se obtiene la marca de la revision asociada al activo
			// $id_marca = $vehiculo['attributes']['marca'];
			$id_marca = $images->id_marca;
			$definicion_formulario = $images->estandar;
	
            // $array_seccion = (new Users)->seccionesFormulario_new(Yii::$app->request->post('id_formulario'), !empty($id_marca)?$id_marca:0, $codigo_alistamiento, $id_revision);
			$count = count($array_seccion ?? []);
			if($count==0){
				$array_seccion = (new InspeccionPeriodicaSearch)->seccionesFormulario($id_tipo_alistamiento);
			}

            $datos_revision = (new AlistamientoSearch)->QueryAlistamiento(Yii::$app->request->post('id_revision'), null, null, Yii::$app->params['id_area_gestion_activos'], $filtros=null, $tipo='SYSRP');

			$vista = 'formato_revision';
            $nombre_archivo = date('Y-m-d').'-Revision Preoperacional #'.Yii::$app->request->post('id_revision').'.pdf';
            if(Yii::$app->request->post('tipo') == 'IS'){
                $marca = Activo::find()
                    ->select('marca.nombre AS marca')
                    ->innerJoin('parte', 'parte.id_parte = activo.id_parte')
                    ->innerJoin('parte_marca', 'parte.id_parte = parte_marca.parte_id')
                    ->innerJoin('marca', 'parte_marca.marca_id = marca.id_marca')
                    ->where("id_activo=:vehiculo", [":vehiculo" => Yii::$app->request->post('id_activo')])
                ->One();

                $marca = $marca['attributes']['marca'];
                $array_seccion = (new Users)->seccionesFormulario(Yii::$app->request->post('id_formulario'), $definicion[$marca]['campos']);

                $vista = 'formato_alistamiento';
                $nombre_archivo = date('Y-m-d').'-Alistamiento Superficial #'.Yii::$app->request->post('id_revision').'.pdf';
            }

			if(Yii::$app->request->post('tipo') == 'IB'){
				$array_seccion = (new Users)->seccionesFormulario_new($respuesta['key'], !empty($vehiculo['attributes']['marca'])?$vehiculo['attributes']['marca']:0);

                $vista = 'formato_inspeccion_mensual';
                $nombre_archivo = date('Y-m-d').'-Inspección Bimensual #'.Yii::$app->request->post('id_revision').'.pdf';
			}

			$array_documentos = [];
			$documentos = Documento::find()
				->select('nombre, documento.id_alistamiento')
				->innerJoin('alistamiento', 'alistamiento.id_alistamiento = documento.id_alistamiento')
				->where("nro_revision=:nro_revision", [":nro_revision" => Yii::$app->request->post('id_revision')])
			->All();
			foreach ($documentos as $value) {
				$array_documentos[$value['id_alistamiento']][] = $value['nombre'];
			}

            $soportes = SoporteAlistamiento::find()
                ->select('nombre, soporte_alistamiento.id_alistamiento')
                ->innerJoin('alistamiento', 'alistamiento.id_alistamiento = soporte_alistamiento.id_alistamiento AND alistamiento.tipo="SYSRP"')
                ->where("nro_revision=:nro_revision", [":nro_revision" => Yii::$app->request->post('id_revision')])
            ->All();
            foreach ($soportes as $value) {
                $array_soportes[$value['id_alistamiento']][] = $value['nombre'];
            }

			$array_auditorias = (new AlistamientoSearch)->QueryAuditoria(Yii::$app->request->post('id_revision'));

			$mpdf = new mPDF(Yii::$app->params['impresion_formatos'][Yii::$app->user->identity->id_empresa]['revision_preoperacional']);
            $mpdf->Bookmark('Start of the document');
			$mpdf->setFooter('<div style="text-align: right;">Página Nro. {PAGENO}</div>', '0', true);
            $mpdf->WriteHTML($this->renderPartial($vista, ['nro_revision' => Yii::$app->request->post('id_revision'),'datos_revision' => $datos_revision, 'array_seccion' => $array_seccion, 'definicion_formulario' => $definicion_formulario, 'array_images' => $array_images, 'documentos' => $array_documentos, 'soportes' => $array_soportes, 'array_auditorias' => $array_auditorias]));	
			$mpdf->Output($nombre_archivo, 'D');
            exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }        
    }

	// CARGAR LISTADO REVISIÓN RESOLUCION 6148
    public function actionRevisionrutas(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $searchModel = new InspeccionBimensualSearch();
            $params = Yii::$app->request->queryParams;
            $params['permisos'] = $permisos;

			$codigo_alistamiento = 'REVISION RUTAS';
			// Obtener info del tipo alistamiento asignado a la marca del activo.
			$TipoAlistamiento = TipoAlistamiento::find()
				->where("activate=:activate AND clase=:clase", [
					':clase' => $codigo_alistamiento,
					':activate' => 1,
				])
			->One();
			$params['id_tipo_alistamiento'] = $TipoAlistamiento->id_tipo_alistamiento;
            $dataProvider = $searchModel->search($params);
            return $this->render('revisionRutas', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
	}

    public function actionFormulariorevisionrutas(){
        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $searchModel = new AlistamientoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);


            $vehiculo = Activo::find()
                ->where("id_activo=:vehiculo", [":vehiculo" => $_POST['vehiculo']])
            ->One();

			$codigo_alistamiento = 'REVISION RUTAS';
			$TipoAlistamiento = TipoAlistamiento::find()
				->where("activate=:activate AND clase=:clase /*AND id_marca=:id_marca*/", [
					':clase' => $codigo_alistamiento,
					// ':id_marca' => $vehiculo->marca,
					':activate' => 1,
				])
			->One();
			$id_tipo_alistamiento = $TipoAlistamiento->id_tipo_alistamiento?$TipoAlistamiento->id_tipo_alistamiento:-1;

            $images = TipoAlistamiento::find()
				->innerJoin('tipo_alistamiento_campo', 'tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento')
                ->where("tipo_alistamiento.id_tipo_alistamiento=:id_tipo_alistamiento /*AND id_marca=:id_marca*/ AND clase=:clase", [
					':id_tipo_alistamiento' => $id_tipo_alistamiento,
					// ':id_marca' => $vehiculo->marca,
					':clase' => $codigo_alistamiento
				])
            ->One();
            $array_images = [
                'img1' => $images['attributes']['imagen1'],
                'img2' => $images['attributes']['imagen2'],
            ];

            if(isset(Yii::$app->request->post('Alistamiento')['novedad'])){
                $archivo = (isset($_FILES)) ? $_FILES : null;
                $transaction = Yii::$app->db->beginTransaction();
                $vehiculo = Activo::find()
                    ->where("id_activo=:vehiculo", [":vehiculo" => Yii::$app->request->post('vehiculo')])
                ->One();

                $nro_revision = Alistamiento::find()
                    ->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
                    ->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
                ->max('nro_revision');

                $id_fuente = "SYSIB";
                $idpreguntas = explode('||', trim(Yii::$app->request->post('Alistamiento')['idpregunta'], '||'));
                $novedades = explode('||', trim(Yii::$app->request->post('Alistamiento')['novedad'], '||'));
                $instrucciones = explode('||', trim(Yii::$app->request->post('Alistamiento')['instruccion'], '||'));
                $variable_control=VariableControl::findOne($_POST['Alistamiento']['id_variable_control']);

                $Usuario_registrado = Empleado::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id]);                    
                $array_data = [];
                $array_data['usuario_registrado']= strtoupper($Usuario_registrado->nombre).' '.strtoupper($Usuario_registrado->apellido);
                $array_data['nro_revision']= isset($nro_revision)?($nro_revision+1):1;
                $array_data['fecha_reporte']= Yii::$app->request->post('Alistamiento')['fecha_reporte'];
                $array_data['codigo']=  $vehiculo->codigo;
                $array_data['placa']= $vehiculo->placa;
                $array_data['variable_control']= $variable_control->nombre;
                $array_data['valor_variable']= Yii::$app->request->post('Alistamiento')['valor_variable'];
                $array_data['combustible']=Yii::$app->request->post('Alistamiento')['combustible'];

                foreach ($novedades as $key => $value) {
                    $alistamiento = new Alistamiento();
                    $alistamiento->fecha_reporte = Yii::$app->request->post('Alistamiento')['fecha_reporte'];
                    $alistamiento->novedad = $value;
                    $alistamiento->id_variable_control = $_POST['Alistamiento']['id_variable_control'];
                    $alistamiento->valor_variable = $_POST['Alistamiento']['valor_variable'];
                    $alistamiento->combustible = $_POST['Alistamiento']['combustible'];
                    $alistamiento->instruccion_recibida = (isset($instrucciones[$key]))?$instrucciones[$key]:null;
                    $alistamiento->usuario_id = Yii::$app->user->id;
                    $alistamiento->activate = '1';
                    $alistamiento->id_activo = $_POST['vehiculo'];
                    $alistamiento->placa = $vehiculo->placa;
                    $alistamiento->codigo = $vehiculo->codigo;
                    $alistamiento->id_pregunta = $idpreguntas[$key];
                    $alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
                    $alistamiento->tipo = $id_fuente;
                    $alistamiento->id_modo_deteccion = ModoDeteccion::findOne(['cod_system' => $id_fuente])->attributes['id_modo_deteccion'];
					$alistamiento->id_tipo_alistamiento = $id_tipo_alistamiento;
					$alistamiento->id_area = Yii::$app->params['id_area_gestion_activos'];
                    if(!$alistamiento->save()){
                        Yii::error("No se pudo gurdar alistamiento: " . print_r($alistamiento->getErrors(), true), "error", "application.controller.OperacionesController");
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
						$ValorVariableActivo->fecha_lectura = date('Y-m-d H:i:s');
						$ValorVariableActivo->fuente_actualizacion = $id_fuente;
						if(!$ValorVariableActivo->save()){
							Yii::error("No se pudo guardar valor variable en el alistamiento: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.OperacionesController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
						}
                    }
					//LLenar array con los datos necesarios para el envío del mensaje 
					$array_data['novedad'][]=$value;
					$array_data['instruccion_recibida'][]=(isset($instrucciones[$key]))?$instrucciones[$key]:'';					

                    // INSERTAR SOPORTES DE LA REVISION
                    foreach ($archivo as $id_archivo => $value) {
                        $id_pregunta = explode("-",$id_archivo);
                        if($archivo[$id_archivo]['name'] && $id_pregunta[1] == $idpreguntas[$key]){
                            $nombre_archivo = $alistamiento->nro_revision.'-SOPORTE_'.$id_pregunta[1].'-'.$id_pregunta[2].'.'.pathinfo($archivo[$id_archivo]['name'], PATHINFO_EXTENSION);
                            $model_soporte = new Documento();
                            $model_soporte->nombre = UploadedFile::getInstanceByName($id_archivo);
                            $model_soporte->nombre->saveAs('uploads/alistamiento/'.$nombre_archivo);
                            $model_soporte->nombre = $nombre_archivo;
                            $model_soporte->usuario_id = Yii::$app->user->id;
                            $model_soporte->id_alistamiento = $alistamiento->id_alistamiento;
                            if(!$model_soporte->save()){
                                Yii::error("No se pudo guardar: " . print_r($model_soporte->getErrors(), true), "error", "application.controller.OperacionesController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el soporte'));
                                exit;
                            }
                        }
                    }
                }
                if($array_data['novedad']){
                    $mensaje=(new consultas)->correoRevisionPreoperacional($array_data);
                    $array_correos_empresa=(new consultas)->consultarDestinatariosCorreos(Yii::$app->user->identity->empleado_id,14);
                    foreach ($array_correos_empresa as $id_empresa => $value) {
                        $controlador = new FuncionesController();
                        $controlador->sendMail($mensaje, $value);
                    }
                }
                $transaction->commit();
                return $this->redirect(["revisionrutas"]);
            }

            // $array_seccion = (new Users)->seccionesAlistamiento($id_tipo_alistamiento, $respuesta['key']);
			$array_seccion = (new InspeccionPeriodicaSearch)->seccionesFormulario($id_tipo_alistamiento);
			// echo "<pre>";print_r($array_seccion);die;

            $EmpleadoActivo = EmpleadoActivo::find()
                ->where("id_empleado=:id_empleado AND activate=:activate", [":id_empleado" => Yii::$app->user->identity->empleado_id, 'activate' => 1])
            ->All();
            $lista_ac_usuario = '';
            foreach ($EmpleadoActivo as $key => $value) {
                $lista_ac_usuario.= $value['id_activo'].',';
            }
            $lista_ac_usuario = trim( $lista_ac_usuario, ',');

            return $this->render('formularioRevisionRutas', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'items_marcados' => $images->items_marcados,
                'estandar' => $images->estandar,
                'array_seccion' => $array_seccion,
                'array_images' => $array_images,
                'id_activo' => isset($_POST['vehiculo'])?$_POST['vehiculo']:null,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa(null, $lista_ac_usuario),
                'variables_vehiculos_empresa' => isset($_POST['vehiculo'])?((new consultas)->variablesVehiculosEmpresa(null,'revision_preoperacional', $_POST['vehiculo'])):null,
                'model' => new Alistamiento(),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
    }

    public function actionPdfrevisionrutas(){
        try {
            date_default_timezone_set('America/Bogota');
			ini_set('memory_limit', '512M');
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

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            // echo"<pre>-->";print_r(Yii::$app->request->post());die;
			$vehiculo = Activo::find()
				->where("id_activo=:vehiculo", [":vehiculo" => Yii::$app->request->post('id_activo')])
			->One();
			// echo "<pre>";print_r($vehiculo);die;

			$codigo_alistamiento = 'REVISION RUTAS';
			// Obtener info del tipo alistamiento asignado a la marca del activo.
			$TipoAlistamiento = TipoAlistamiento::find()
				->where("activate=:activate AND clase=:clase", [
					':clase' => $codigo_alistamiento,
					':activate' => 1,
				])
			->One();
			$id_tipo_alistamiento = $TipoAlistamiento->id_tipo_alistamiento;

			// Obtener info del tipo alistamiento asignado a la marca del activo.
			$images = TipoAlistamiento::find()
				->where("id_tipo_alistamiento=:id_tipo_alistamiento", [":id_tipo_alistamiento" => $id_tipo_alistamiento ])
			->One();
			$array_images = [
				'encabezado' => $images['attributes']['encabezado_formato'],
				'img1' => $images['attributes']['imagen1'],
				'img2' => $images['attributes']['imagen2'],
			];

            $array_seccion = (new Users)->seccionesAlistamiento($id_tipo_alistamiento, $respuesta['key']);
            $datos_revision = (new AlistamientoSearch)->QueryAlistamiento(Yii::$app->request->post('id_revision'), null, null, Yii::$app->params['id_area_gestion_activos']);
			$vista = 'formato_revision_rutas';
            $definicion_formulario = $images->estandar;;
            $nombre_archivo = date('Y-m-d').'- FICHA TÉCNICA DE REVISIÓN Y MANTENIMIENTO PREVENTIVO #'.Yii::$app->request->post('id_revision').'.pdf';

			$array_documentos = [];
			$documentos = Documento::find()
				->select('nombre, documento.id_alistamiento')
				->innerJoin('alistamiento', 'alistamiento.id_alistamiento = documento.id_alistamiento')
				->where("nro_revision=:nro_revision", [":nro_revision" => Yii::$app->request->post('id_revision')])
			->All();
			foreach ($documentos as $value) {
				$array_documentos[$value['id_alistamiento']][] = $value['nombre'];
			}

            $soportes = SoporteAlistamiento::find()
                ->select('nombre, soporte_alistamiento.id_alistamiento')
                ->innerJoin('alistamiento', 'alistamiento.id_alistamiento = soporte_alistamiento.id_alistamiento')
                ->where("nro_revision=:nro_revision", [":nro_revision" => Yii::$app->request->post('id_revision')])
            ->All();
            foreach ($soportes as $value) {
                $array_soportes[$value['id_alistamiento']][] = $value['nombre'];
            }

			$mpdf = new mPDF(Yii::$app->params['impresion_formatos'][Yii::$app->user->identity->id_empresa]['revision_rutas']);
            $mpdf->Bookmark('Start of the document');
			// // Marca de agua
			// $mpdf->SetWatermarkText('Administremos - Sigmansas');
			// $mpdf->watermark_font = 'DejaVuSansCondensed'; // Uses default font if left blank
			// $mpdf->watermarkTextAlpha = 0.02;
			// $mpdf->watermarkImageAlpha = 0.02;
			// $mpdf->showWatermarkText = true;
			// Nro pagina.
			$mpdf->setFooter('<div style="text-align: right;">Página Nro. {PAGENO}</div>', '0', true);

            $mpdf->WriteHTML($this->renderPartial($vista, [
				'id_tipo_alistamiento' => $id_tipo_alistamiento, 
				'nro_revision' => Yii::$app->request->post('id_revision'),
				'definicion_formulario' => $definicion_formulario,
				'datos_revision' => $datos_revision,
				'array_seccion' => $array_seccion, 
				'array_images' => $array_images, 
				'documentos' => $array_documentos, 
				'soportes' => $array_soportes,
				'activo' => $vehiculo,
			]));
			$mpdf->Output($nombre_archivo, 'D');
            exit;

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }        
    }

    public function actionRegistrocons(){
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["humano/registrocons"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionFormulariollantas(){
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["controlactivos/formulariollantas"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConsultas_transaccio(){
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            return $this->redirect(["controlactivos/consultas_transaccio"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
	
	// ASOCIACION REVISION-ACTIVO
    public function actionRevisionactivos(){
		$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
		$firebase = (new Factory)->withServiceAccount($serviceAccount)->create();

// $resultList1 = $firebase->getReference('Vehiculo')->orderByChild('nombre')->equalTo('xxx')->getValue();


// echo "<pre>";print_r($firebase);



// die;


        try {
            date_default_timezone_set('America/Bogota');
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->innerJoin('perfil_elemento_menu', 'perfil_elemento_menu.id_elemento = elemento_menu.id_elemento AND id_perfil = '.Yii::$app->user->identity->id_perfil)
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();

            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$revisiones = Revision::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy('nombre ASC')
			->all();
			$lista_revisiones = [];
			foreach ($revisiones as $key => $value) {
				$lista_revisiones[$value->id_revision] = $value->nombre;
			}

            $searchModelActivo = new ActivoSearch();
            $searchModelActivo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);			
			$dataProviderActivo->pagination->pageSize = 20; 
            // $dataProviderTarea->query->andWhere('id_clasificacion <> 1');
            return $this->render('formularioRevisionActivo', [
                'model' => new RevisionActivo(),
                'id_modulo' => $id_modulo['id_elemento'],
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
				'controller' => Yii::$app->controller->id,
				'id_formulario' => $respuesta['key'],
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                // 'searchModelTarea' => $searchModelTarea,
                // 'dataProviderTarea' => $dataProviderTarea,
                'lista_revisiones' => $lista_revisiones,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
    }

	function actionAsociacionrevisionactivos(){
        try {
			date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());//die;
            if(Yii::$app->request->post('id_revision') || Yii::$app->request->post('id_revision') == 0){
				$transaction = Yii::$app->db->beginTransaction();

				// Inactivar todas la asociaciones
				RevisionActivo::updateAll(['activate' => 0], 'id_revision = '.Yii::$app->request->post('id_revision'));					

// echo "<pre>";print_r(Yii::$app->request->post('activos'));// die;
				foreach(json_decode(Yii::$app->request->post('activos')) AS $id_activo){
					$RevisionActivo = new RevisionActivo();
					$RevisionActivo->id_revision = Yii::$app->request->post('id_revision');
					$RevisionActivo->id_activo = $id_activo;
					$RevisionActivo->usuario_id = Yii::$app->user->id;
					$RevisionActivo->fecha_creacion = date('Y-m-d H:i:s');
					$RevisionActivo->activate = '1';
					if(!$RevisionActivo->save()){
						Yii::error("No se pudo crear RevisionActivo: " . print_r($RevisionActivo->getErrors(), true), "error", "application.controller.OperacionesController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear asociaciones'));exit;
					}
				}

				return json_encode(array('success' => 0, 'msg' => '<label>Falta actualizar firebase</label>'));
				// Actualizar revision asociada en los activos en firestore
				$array_asignaciones_existentes = [];
				$EmpleadoActivo = EmpleadoActivo::find()
					->select('id_activo, id_empleado')
					->where('id_activo2=:id_activo AND activate=:activate',[':id_activo' => $id_activo, ':activate' => 1])
				->all();
				foreach($EmpleadoActivo AS $datempleadoactivo){
					$objetos = new FuncionesController();
					$objetos->actualizar_conductor_firestore($datempleadoactivo->id_empleado, $array_asignaciones_existentes, Yii::$app->request->post('id_revision'), $datempleadoactivo->id_activo, $transaction);
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se realiza asociaciones correctamente</label>'));
				
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se pudo realizar asociaciones porque nos envió información</label>'));
			}




        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.OperacionesController");
        }
	}

}