<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Continente;
use app\models\Pais;
use app\models\Departamento;
use app\models\Ciudad;
use app\models\Modelo;
use app\models\TipoActivo;

use app\models\Elemento_menu;
use app\models\ElementoMenuCampo;
use app\models\Archivo;
use yii\web\UploadedFile;
use app\models\ResultadoElemento;

use app\models\AlistamientoSearch;
use app\models\Empleado;
use app\models\Cargo;
use app\models\EmpleadoCargo;
use app\models\Consultas;
use app\models\AccidentesIncidentes;
// use app\models\ResultadoIndicadorPesv;
use app\models\Marca;
use app\models\Proveedor;
use app\models\AgrupacionKit;
use app\models\Parte;
use app\models\ParteMarca;
use app\models\GrupoInventario;
use app\models\SistemaMedida;
use app\models\Sintoma;
use app\models\CausaBasica;
use app\models\ZonaMaquina;
use app\models\Activo;
use app\models\Bodega;
use app\models\BodegaActivo;

use app\models\Arbol;
use app\models\EstructuraArbol; 
use app\models\TipoEmbalaje;
use app\models\DisposicionFinal;
use app\models\RequisitoAlmacenamiento;
use app\models\MaterialFabricacion;
use app\models\CalidadRepuesto;
use app\models\TipoFabricacion;
use app\models\VariableControl;
use app\models\IntervaloVolumen;
use app\models\IntervaloPeso;
use app\models\ParteAtributo;
use app\models\DocumentoExterno;
use app\models\ActivoAtributo;
use app\models\Criticidad;
use app\models\TipoServicio;
use app\models\ClaseActivo;
use app\models\ActivoSearch;

use app\models\ModoDeteccion;
use app\models\LugarOperacion;
use app\models\ValorVariableActivo;
use app\models\DetalleTransaccion;
use app\models\ContenidoTransaccion;

use app\models\Tarea;
use app\models\TareaEstado;
use app\models\TareaEmpleado;
use app\models\SolicitudTrabajoEstado;
use app\models\OrdenTrabajoEstado;
use app\models\CriterioCalculo;
use app\models\EstadoControlActivos;
use app\models\TareaPolitica;

use app\models\InspeccionActivo;
use app\models\InspeccionActivoSearch;
use app\models\InspeccionActivoEmpleado;
use app\models\Alistamiento;

use app\models\Accion;
use app\models\Prioridad;
use app\models\Subproceso;
use app\models\MotivoTransaccion;

use app\models\ZonaMaquinaTareaPolitica;
use app\models\BodegaTipoTransaccion;

class ControlactivosController extends Controller
{
	private $cod_requisicion;
	private $cod_cotizacion;
	private $cod_ordencompra;
	private $cod_remision;
	private $cod_factura;
	private $cod_entradaalmacen;
	private $cod_listasuministro;
	private $cod_salidaalmacen;
	
	
    /**
     * Displays homepage.
     *
     * @return string
     */

    public function actionSesion(){
		date_default_timezone_set('America/Bogota');
        if(!isset(Yii::$app->user->identity)){
            return 1;
        }
        return 2;
    }

    public function actionIndex()
    {
        //return $this->render('index');
        if(!isset(Yii::$app->user->identity)){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }else{
            return $this->redirect(["site/menu"]);
        }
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

    public function actionMenu(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            return $this->render('menu');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(){
        if (!\Yii::$app->user->isGuest) {
            return $this->redirect(["site/menu"]);
        }
                    
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(["site/menu"]);
        } else {
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(){
        @Yii::$app->user->logout();
        return $this->redirect(["site/login"]);
    }

    public function actionArbolacbod(){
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
				if($value['url'] == 'suministros')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

            $searchModel = new ActivoSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('bodega', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /*
	* Se obtiene informacion lista inspecciones
	* Este metodo se usa modulo control activos
    */
    public function actionInspecciones(){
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
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

			// Cargue masivo novedades
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 11;
				$array_errores_archivo = [];
				if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => "TIPO DE ARCHIVO NO PERMITIDO",
					]);
				}
				// https://github.com/moonlandsoft/yii2-phpexcel
				$config = [];
				$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				// echo "<pre>";print_r($info);// die;

				if(!isset($info[0]) || count($info) > 2) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS UNA HOJA CON INFORMACIÓN (INSPECCIONES)";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo inspecciones activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				//-------------------------- SE CARGA HOJA INSPECCIONES
				// echo "<pre>";print_r($info[0][0]);die;
				if(!isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA INSPECCIONES DEBE TENER INFORMACIÓN";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue inspecciones activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja1 = 10;$array_codigos_activos_hijos = [];
				foreach($info[0] AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i == 3){
							$array_codigos_activos_hijos[strtoupper(trim($valores))] = strtoupper(trim($valores));
						}

						if($i < $cantidad_columnas_validas_hoja1){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
			
                $activos = Activo::find()
                    ->select('activo.id_activo, activo.codigo, activo.placa, activo.id_estructura_arbol')
                    ->where("activo.activate=:activate AND id_version_pesv=:id_version_pesv", ['activate' => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
                ->All();
				$array_activos = [];
				foreach ($activos as $key => $data) {
					$array_activos[strtoupper(TRIM($data->codigo))] = [
						'id_activo' => $data->id_activo,
						'codigo' => $data->codigo,
						'placa' => $data->placa,
						'id_estructura_arbol' => $data->id_estructura_arbol,
					];

					if($array_codigos_activos_hijos[strtoupper(TRIM($data->codigo))]){						
						$array_activos[strtoupper(TRIM($data->codigo))]['taxonomia'] = (new Consultas)->taxonomiaNodo($array_activos[strtoupper(TRIM($data->codigo))]['id_estructura_arbol']);
					}
				}

				$variablecontrol = VariableControl::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_variable_control = [];
				foreach ($variablecontrol as $key => $data) {
					$array_variable_control[strtoupper($data->codigo)] = $data->id_variable_control;
				}

				$array_inspecciones_creadas = [];$array_inspecciones = [];
				foreach($array_data AS $valores){
					$partes_fecha = explode('-', $valores[0]);
					if(!$valores[0] || (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha inspección <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" debe tener el formato (YYYY-MM-DD).';
					}else{
						$interval = date_diff(date_create($valores[0]), date_create(date ('Y-m-d')));
						$dif_dias = $interval->format('%R%a');
						if($dif_dias < 0){
							$array_errores_archivo[] = 'La fecha inspección <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" debe ser menor o igual a hoy.';
						}
					}

					if(!$valores[1]){
						$array_errores_archivo[] = 'El número de inspección <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					if(!$array_activos[strtoupper($valores[2])]['id_activo']){
						$array_errores_archivo[] = 'El código del activo <em class = "text-danger"><u>'.$valores[2].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					if(!$array_activos[strtoupper($valores[3])]['id_activo']){
						$array_errores_archivo[] = 'El código del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> del activo <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					// validacion que el activo hijo pertenezca al activo padre
					if(!$array_activos[strtoupper(TRIM($valores[3]))]['taxonomia'][$array_activos[strtoupper($valores[2])]['id_estructura_arbol']]){
						// echo "<pre>";print_r($array_activos[strtoupper(TRIM($valores[3]))]['taxonomia']);die;
						$array_errores_archivo[] = 'El activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> no es hijo del activo <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					if(!$valores[4] || ($valores[4] < 0 || $valores[4] > Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa] || !is_numeric($valores[4]))){
						$array_errores_archivo[] = 'El valor profundidad exterior <em class = "text-danger"><u>'.$valores[4].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido. Éste debe debe ser mayor que cero y menor que '.Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa];
					}

					if(!$valores[5] || ($valores[5] < 0 || $valores[5] > Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa] || !is_numeric($valores[5]))){
						$array_errores_archivo[] = 'El valor profundidad centro <em class = "text-danger"><u>'.$valores[5].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido. Éste debe debe ser mayor que cero y menor que '.Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa];
					}

					if(!$valores[6] || ($valores[6] < 0 || $valores[6] > Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa] || !is_numeric($valores[6]))){
						$array_errores_archivo[] = 'El valor profundidad interior <em class = "text-danger"><u>'.$valores[6].'</u></em> del activo hijo<em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido. Éste debe debe ser mayor que cero y menor que '.Yii::$app->params['profundidadMax_llanta_cliente'][Yii::$app->user->identity->id_empresa];
					}

					if(!$valores[7] || !$array_variable_control[strtoupper($valores[7])]){
						$array_errores_archivo[] = 'La variable control de Código <em class = "text-danger"><u>'.$valores[7].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válida.';
					}

					if(!$valores[8] || ($valores[8] < 0 || !is_numeric($valores[8]))){
						$array_errores_archivo[] = 'El valor variable control <em class = "text-danger"><u>'.$valores[8].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					if(!$valores[9] || ($valores[9] < 0 || !is_numeric($valores[9]))){
						$array_errores_archivo[] = 'El valor presión encontrada <em class = "text-danger"><u>'.$valores[9].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" no es válido.';
					}

					$array_inspecciones[$valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[7]][] = $valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[7];

					$count1 = count($array_inspecciones[$valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[7]] ?? []);
					$count2 = count(array_unique($array_inspecciones[$valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[7]]) ?? []);
					if($count1 != $count2){
						$array_errores_archivo[] = 'La inspección <em class = "text-danger"><u>'.$valores[0].' - '.$valores[2].' - '.$valores[3].' - '.$valores[7].' (fecha inspección - nro inspección - código activo - código activo hijo)</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "inspecciones" se encuentra repetida.';
					}

					// echo "<pre>";print_r($array_errores_archivo); die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo inspecciones activos',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$inspeccion = new InspeccionActivo();
					$inspeccion->fecha_inspeccion = $valores[0];
					$inspeccion->nro_inspeccion = $valores[1];
					$inspeccion->id_activo_padre = $array_activos[strtoupper(TRIM($valores[2]))]['id_activo'];
					$inspeccion->id_activo = $array_activos[strtoupper(TRIM($valores[3]))]['id_activo'];
					$inspeccion->valor_externo = $valores[4];
					$inspeccion->valor_central = $valores[5];
					$inspeccion->valor_interno = $valores[6];
					$inspeccion->id_variable_control = $array_variable_control[strtoupper($valores[7])];
					$inspeccion->valor_variable_control_actual = $valores[8];
					$inspeccion->valor_encontrado = $valores[9];
					$inspeccion->usuario_id = Yii::$app->user->id;
					$inspeccion->fecha_creacion = date('Y-m-d H:i:s');
					$inspeccion->activate = 1;
					if(!$inspeccion->save()){
						Yii::error("No se pudo guardar el inspeccion: " . print_r($inspeccion->getErrors(), true), "error", "application.controller.ControlactivosController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($inspeccion->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}

					$array_inspecciones_creadas[$valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[7]] = $inspeccion->id_inspeccion_activo;
				}

				// -------------------------- SE CARGA HOJA NOVEDADES
				if(isset($info[1])) {
					// echo "<pre>";print_r($info[1]);die;
					$array_data = [];$cantidad_columnas_validas_hoja2 = 13;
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

					$empleados = Empleado::find()
						->select('empleado.id_empleado, empleado.nro_identificacion')
						->where("empleado.activate=:activate AND id_empresa=:id_empresa", [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
					->All();
					$array_empleados = [];
					foreach ($empleados as $key => $data) {
						$array_empleados[$data->nro_identificacion] = $data->id_empleado;
					}

					// Lista para cargar select modo deteccion
					$ModoDeteccion = ModoDeteccion::find()
						->where("activate=:activate AND uso=:uso", [":activate" => 1, "uso" => Yii::$app->params['uso_modo_deteccion']['REPORTE NOVEDAD']])
						->orderBy(['nombre' => SORT_ASC])
					->All();
					$array_mododeteccion = [];$array_mododeteccion_codigos = [];
					foreach ($ModoDeteccion as $key => $value) {
						$array_mododeteccion_codigos[strtoupper($value->codigo)] = $value->id_modo_deteccion;
					}

					$LugarOperacion = LugarOperacion::find()
						->where("activate=:activate", [":activate" => 1])
						->orderBy(['nombre' => SORT_ASC])
					->All();
					$array_lugaroperacion_codigos = [];
					foreach ($LugarOperacion as $key => $value) {
						$array_lugaroperacion_codigos[strtoupper($value->codigo)] = $value->id_lugar_operacion;
					}

					// Lista para cargar select novedad
					$Sintoma = Sintoma::find()
						->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 1])
						->orderBy(['nombre' => SORT_ASC])
					->All();
					$array_sintoma_codigos = [];
					foreach ($Sintoma as $key => $value) {
						$array_sintoma[$value['attributes']['id_sintoma']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
						$array_sintoma_codigos[strtoupper($value->codigo)] = $value->id_sintoma;
					}

					// echo "<pre>array_data = ";print_r($array_data);die;
					// echo "<pre>array_inspecciones_creadas = ";print_r($array_inspecciones_creadas);
					foreach($array_data AS $valores){
						if (!array_key_exists($valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[4], $array_inspecciones_creadas)) {
							$array_errores_archivo[] = 'La novedad <em class = "text-danger"><u>'.$valores[0].' - '.$valores[2].' - '.$valores[3].' - '.$valores[4].' (fecha inspección - código activo - código activo hijo - código variable control)</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no se relaciona con alguna inspección.';
						}

						if(!$valores[4] || !$array_variable_control[strtoupper($valores[4])]){
							$array_errores_archivo[] = 'La variable control de Código <em class = "text-danger"><u>'.$valores[4].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válida.';
						}

						if(!$valores[5] || ($valores[5] < 0 || !is_numeric($valores[5]))){
							$array_errores_archivo[] = 'El valor variable control <em class = "text-danger"><u>'.$valores[5].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válido.';
						}

						$partes_fecha = explode('-', $valores[6]);
						if(!$valores[6] || (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
							$array_errores_archivo[] = 'La fecha reporte <em class = "text-danger"><u>'.$valores[6].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" debe tener el formato (YYYY-MM-DD).';
						}else{
							$interval = date_diff(date_create($valores[6]), date_create(date ('Y-m-d')));
							$dif_dias = $interval->format('%R%a');
							if($dif_dias < 0){
								$array_errores_archivo[] = 'La fecha reporte <em class = "text-danger"><u>'.$valores[6].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" debe ser menor o igual a hoy.';
							}
						}

						if(!$valores[7] || ($valores[7] < 0 || !is_numeric($valores[7]))){
							$array_errores_archivo[] = 'El valor combustible <em class = "text-danger"><u>'.$valores[7].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válido.';
						}

						if(!$valores[8] || !$array_mododeteccion_codigos[strtoupper($valores[8])]){
							$array_errores_archivo[] = 'El código modo detección <em class = "text-danger"><u>'.$valores[8].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válido.';
						}

						if($valores[9] && !$array_empleados[$valores[9]]){
							$array_errores_archivo[] = 'La identificación posible responsable daño <em class = "text-danger"><u>'.$valores[9].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válida.';
						}

						if($valores[10] && !$array_lugaroperacion_codigos[strtoupper($valores[10])]){
							$array_errores_archivo[] = 'El código lugar operación <em class = "text-danger"><u>'.$valores[10].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válido.';
						}

						if(!$valores[11] && !$valores[12]){
							$array_errores_archivo[] = 'Se debe digitar la novedad o código de novedad (código síntoma) <em class = "text-danger"><u>'.$valores[11].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades".';
						}

						if($valores[11] && !$array_sintoma_codigos[strtoupper($valores[11])]){
							$array_errores_archivo[] = 'El código novedad (código síntoma) <em class = "text-danger"><u>'.$valores[11].'</u></em> del activo hijo <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "novedades" no es válido.';
						}

						// echo "<pre>array_errores_archivo = ";print_r($array_errores_archivo); die;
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

						$alistamiento_inspeccion = new Alistamiento();
						$alistamiento_inspeccion->fecha_reporte = TRIM($valores[6]);
						$alistamiento_inspeccion->novedad = $array_sintoma[$array_sintoma_codigos[strtoupper($valores[11])]]?$array_sintoma[$array_sintoma_codigos[strtoupper($valores[11])]]:TRIM($valores[12]);
						$alistamiento_inspeccion->combustible = TRIM($valores[7]);
						$alistamiento_inspeccion->id_activo = $array_activos[strtoupper(TRIM($valores[3]))]['id_activo'];
						$alistamiento_inspeccion->codigo = $array_activos[strtoupper(TRIM($valores[3]))]['codigo'];
						$alistamiento_inspeccion->placa = $array_activos[strtoupper(TRIM($valores[3]))]['placa'];
						$alistamiento_inspeccion->nro_revision = isset($nro_revision)?($nro_revision+1):1;
						$alistamiento_inspeccion->id_variable_control = $array_variable_control[strtoupper($valores[4])];
						$alistamiento_inspeccion->valor_variable = TRIM($valores[5]);
						$alistamiento_inspeccion->tipo = 'SYSSN';
						$alistamiento_inspeccion->id_modo_deteccion = $array_mododeteccion_codigos[strtoupper($valores[8])];
						$alistamiento_inspeccion->id_empleado_responsable = $array_empleados[$data->nro_identificacion];
						$alistamiento_inspeccion->id_lugar_operacion = $array_lugaroperacion_codigos[strtoupper($valores[10])];
						$alistamiento_inspeccion->instruccion_recibida = (TRIM($valores[13])?TRIM($valores[13]):null);
						$alistamiento_inspeccion->id_inspeccion_activo = $array_inspecciones_creadas[$valores[0].'-'.$valores[2].'-'.$valores[3].'-'.$valores[4]];
						$alistamiento_inspeccion->usuario_id = Yii::$app->user->id;
						$alistamiento_inspeccion->fecha_creacion = date('Y-m-d H:i:s');
						$alistamiento_inspeccion->activate = 1;
						if(!$alistamiento_inspeccion->save()){
							Yii::error("No se pudo guardar el alistamiento_inspeccion: " . print_r($alistamiento_inspeccion->getErrors(), true), "error", "application.controller.ControlactivosController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($alistamiento_inspeccion->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo inspecciones activos',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}
					}
				}

				$transaction->commit();
				return $this->refresh();
			}

			$searchModel = new InspeccionActivoSearch();
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			return $this->render('lista_inspecciones', [
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Inspecciones',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,

			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /*
	* Formulario para crear una inspeccion
	* Este metodo se usa modulo control activos
    */
    public function actionCreateinspeccion(){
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
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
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

			$model = new InspeccionActivo();
			if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); // die;
				
				// Se incluye consulta porque se estaba guardando mas de una vez
				$InspeccionActivo = InspeccionActivo::findOne([
					'fecha_inspeccion' => $model->fecha_inspeccion, 
					'nro_inspeccion' => $model->nro_inspeccion,  
					'id_activo_padre' => $model->id_activo_padre,  
					'id_activo' => $model->id_activo,  
					'valor_externo' => $model->valor_externo,  
					'valor_central' => $model->valor_central,  
					'valor_interno' => $model->valor_interno,  
					'valor_variable_control_actual' => $model->valor_variable_control_actual,  
					'activate' => $model->activate,
					'usuario_id' => $model->usuario_id,
				]);

				if(!$InspeccionActivo->id_inspeccion_activo){
					if(!$model->save()){
						Yii::error("No se pudo guardar la inspeccion: " . print_r($model->getErrors(), true), "error", "application.controller.SiteController");
						$transaction->rollback();
						$respuesta_error = 'No se pudo crear el Inspección. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Inspeccion',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}else{
						// Se inserta los empleados asociados a la inspeccion
						for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
							// echo Yii::$app->request->post('id_empleado-'.$e);
							if(Yii::$app->request->post('id_empleado-'.$e)){
								$modelInspeccionActivoEmpleado = new InspeccionActivoEmpleado();
								$modelInspeccionActivoEmpleado->id_inspeccion_activo = $model->id_inspeccion_activo;
								$modelInspeccionActivoEmpleado->id_empleado = Yii::$app->request->post('id_empleado-'.$e);
								$modelInspeccionActivoEmpleado->usuario_id = Yii::$app->user->id;
								$modelInspeccionActivoEmpleado->fecha_creacion = date('Y-m-d H:i:s');
								$modelInspeccionActivoEmpleado->activate = 1;
								if(!$modelInspeccionActivoEmpleado->save()){
									Yii::error("No se pudo crear la InspeccionActivoEmpleado: " . print_r($modelInspeccionActivoEmpleado->getErrors(), true), "error", "application.controller.ControlActivosController");
									$transaction->rollback();
									$respuesta_error = 'No se pudo crear el InspeccionActivoEmpleado. Contacte con el administrador';
									return $this->render('error-transaction', [
										'id_modulo' => $id_modulo,
										'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear InspeccionActivoEmpleado',
										'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
										'message' => $respuesta_error,
									]);
								}
							}
						}
					}
				}
				$transaction->commit();
				$nueva_insercion = 'S';
				$array_id_inspeccion[$model->id_inspeccion_activo] = $model->activo->codigo.' - '.$model->activo->nombre;				
			}

            return $this->render('formulario_inspeccion', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'nueva_insercion' => isset($nueva_insercion)?$nueva_insercion:'N',
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
                // 'id_activo' => isset($_POST['vehiculo'])?$_POST['vehiculo']:null,
                'activos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', $lista_ac_usuario),
				'activos_hijos' => [],
                // 'variables_vehiculos_empresa' => (new consultas)->variablesVehiculosEmpresa(null),
                'array_mododeteccion' =>  $array_mododeteccion,
                'array_sintoma' =>  $array_sintoma,
                'array_empleados' => $array_empleados,
                'array_lugaroperacion' => $array_lugaroperacion,
                'model' => $model,
				'array_id_inspeccion' => $array_id_inspeccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /*
	* Formulario para ver una inspeccion existente
	* Este metodo se usa modulo control activos
    */
    public function actionVerinspeccion($id){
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
			if($value['url'] == 'vehiculo')
				$id_modulo = $key;
		}

		$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
		if(!$permisos){
			return $this->render('error', [
				'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
				'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
			]);
		}

        return $this->render('ver_inspeccion', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Inspección',           
            'model' => InspeccionActivo::findOne($id),
            'usuario_creador' => (new Consultas)->usuarioCreador(InspeccionActivo::findOne($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /*
	* Formulario para editar una inspeccion existente
	* Este metodo se usa modulo control activos
    */
    public function actionUpdateinspeccion($id){
        try{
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
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

            $model = InspeccionActivo::findOne($id);
            if ($model->load(Yii::$app->request->post())) {

				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post());  die;
                if(!$model->save()){
                    Yii::error("No se pudo editar la inspeccion: " . print_r($model->getErrors(), true), "error", "application.controller.SiteController");
                    $transaction->rollback();
					$respuesta_error = 'No se pudo crear el Inspección. Contacte con el administrador';
					return $this->render('error-transaction', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Inspeccion',
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => $respuesta_error,
					]);
                }

				// Borrar todos los atributos guardados y guardar nuevamente
				InspeccionActivoEmpleado::deleteAll('id_inspeccion_activo=:id_inspeccion_activo', [':id_inspeccion_activo' => $model->id_inspeccion_activo]);
				// Se inserta los empleados asociados a la inspeccion
				for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
					// echo Yii::$app->request->post('id_empleado-'.$e);
					if(Yii::$app->request->post('id_empleado-'.$e)){
						$modelInspeccionActivoEmpleado = new InspeccionActivoEmpleado();
						$modelInspeccionActivoEmpleado->id_inspeccion_activo = $model->id_inspeccion_activo;
						$modelInspeccionActivoEmpleado->id_empleado = Yii::$app->request->post('id_empleado-'.$e);
						$modelInspeccionActivoEmpleado->usuario_id = Yii::$app->user->id;
						$modelInspeccionActivoEmpleado->fecha_creacion = date('Y-m-d H:i:s');
						$modelInspeccionActivoEmpleado->activate = 1;
						if(!$modelInspeccionActivoEmpleado->save()){
							Yii::error("No se pudo crear la InspeccionActivoEmpleado: " . print_r($modelInspeccionActivoEmpleado->getErrors(), true), "error", "application.controller.ControlActivosController");
							$transaction->rollback();
							$respuesta_error = 'No se pudo crear el InspeccionActivoEmpleado. Contacte con el administrador';
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear InspeccionActivoEmpleado',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}

				$nueva_insercion = 'S';
				$array_id_inspeccion[$model->id_inspeccion_activo] = $model->activo->codigo.' - '.$model->activo->nombre;
				$transaction->commit();
				// $edicion = 'S';				
            }

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadoscargo();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            }

			$array_id_inspeccion[$model->id_inspeccion_activo] = $model->activo->codigo.' - '.$model->activo->nombre;
            return $this->render('formulario_inspeccion', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Inspección',
                'edicion' => isset($edicion)?$edicion:'N',
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
                'activos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', $lista_ac_usuario),
				'activos_hijos' => [],
                'array_mododeteccion' =>  $array_mododeteccion,
                'array_sintoma' =>  $array_sintoma,
                'array_empleados' => $array_empleados,
                'array_lugaroperacion' => $array_lugaroperacion,
                'model' => $model,
				'array_id_inspeccion' => $array_id_inspeccion,
				'array_empleados' => $array_empleados,
				'nueva_insercion' => isset($nueva_insercion)?$nueva_insercion:'N',
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Metodo para guardar varias inspecciones activo dado
    **/
	public function actionMasivoinspecciones(){
		try {
			// echo "<pre>";print_r( Yii::$app->request->post());// die;
			$array_id_inspecciones = [];
			if(Yii::$app->request->post('data_inspecciones')){
				$transaction = Yii::$app->db->beginTransaction();
				foreach(Yii::$app->request->post('data_inspecciones') AS $key => $data){
					$model = new InspeccionActivo();
					$model->fecha_inspeccion = Yii::$app->request->post('fecha_inspeccion');
					$model->nro_inspeccion = Yii::$app->request->post('nro_inspeccion');
					$model->id_activo_padre = Yii::$app->request->post('id_activo');
					$model->id_activo = $key;
					$model->valor_externo = $data['valor_externo_'.$key];
					$model->valor_central = $data['valor_central_'.$key];
					$model->valor_interno = $data['valor_interno_'.$key];
					$model->valor_encontrado = $data['valor_encontrado_'.$key];
					$model->id_variable_control = $data['id_variable_control_'.$key];
					$model->valor_variable_control_actual = $data['valor_variable_control_'.$key];
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d');
					$model->activate = 1;
					if(!$model->save()){
						$transaction->rollback();
						Yii::error("No se pudo crear la inspeccion : " . print_r($model->getErrors(), true), "error", "application.controller.ControlactivosController");
						$errores = '<h4><label>No se pudo guardar la(s) inspeccion(es) por las siguiente(s) razon(es):</label></h4><ul>';
						foreach($model->getErrors() AS $data){
							$errores.='<li><label>'.$data[0].'</label></li>';
						}
						$errores.= '</ul>';

						return json_encode(array('success' => 0, 'msg' => $errores));exit();
					}

					$array_id_inspecciones[$model->id_inspeccion_activo] = $model->activo->codigo.' - '.$model->activo->nombre;
				}
				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>Se crearon correctamente las inspecciones: <label>', 'array_id_inspecciones' => $array_id_inspecciones));exit();
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió información</label>'));exit();
			}
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion inspecciones activo dado
    **/
	public function actionInformacioninspeccionesactivo(){
		try {
			$parametros = [
				'aux_lista_activos' => Yii::$app->request->post('id_activo_padre'),
				'aux_lista_activos_hijos' => Yii::$app->request->post('id_activo'),
				'aux_fecha_inicio' => '2000-01-01',
				'aux_fecha_final' => '2050-12-31'
			];

			return json_encode(array_reverse((new Consultas)->ConsultaInspeccionesActivos($parametros)));
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

	public function actionConsulta_inspecciones(){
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
				if($value['url'] == 'vehiculo')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos){
				return $this->render('error', [
					'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
					'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
				]);
			}

            if(!Yii::$app->request->get('aux_fecha_final')){
                $parametros = '';
            }else{
                $parametros = Yii::$app->request->get();
            }

            return $this->render('consulta_inspecciones', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
				'parametros' => $parametros,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', null, '1,0'),
				'items' => (new Consultas)->ConsultaInspeccionesActivos($parametros),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta estructura activos
	* Se usa formulario creacion inspecciones
	**/
    public function actionEstructuraactivo(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			$configuracion = [];
            $lista_activos_bodegas = [];
            $transaccionesbodegas = [];
            $configuracion = null;
 			$hijos_descartados = []; // Se almacena las llantas para descartarlas porque esta esta en el arreglo de ejes


			$vehiculo_consultado = Yii::$app->request->post('id_activo');
			$activo = Activo::find()
				->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => $vehiculo_consultado, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

			// if(!$activo->id_bodega){
				// die("SE DEBE PARAMETRIZAR EL VEHICULO PARA PODER REALIZAR MOVIMIENTOS.<br><b><em>ESTO SE HACE EN EL MODULO <a href='".Yii::$app->request->baseUrl."/index.php?r=controlactivos%2Fbodega'>CREAR BODEGA</em></b>");
			// }

			// Se consulta la bodega transito(PISO)
			if(isset(Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'][0])){
				die("ERROR DE INSTALACION SE DEBE CREAR BODEGA TRANSITO TALLER. CONTACTE AL ADMINISTRADOR");
			}

			$array = (new Consultas)->activosBodega(Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'])[0];
			if($array['llantas']){
				foreach ($array['llantas'] as $key => $value) {
					$consulta_activo = Activo::find()
						->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ['id_activo' => $key, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
					->One();

					$hijos_descartados[] = $consulta_activo['attributes']['id_bodega'];
				}
			}

			if(!isset($array)){
				$array = [
					'id' => Yii::$app->params['bodega_transito_taller']['id_bodega'],
					'text' => '',
					'llantas' => [],
				];
			}

			// Se agrega el inventario de la bodega piso.
			$lista_activos_bodegas[count($lista_activos_bodegas)+1] = array_merge($array, ['piso' => true]);

			// Se carga inventario del vehiculo seleccionado
			$lista_activos_bodegas[count($lista_activos_bodegas)+1] = [
				'id' => $activo->id_bodega,
				'vehiculo' => true,
				'text' => $activo->nombre,
				'llantas' => [],
			];

			$configuracion = (new Consultas)->EstructuraBodegasActivo($activo->id_estructura_arbol);
		
			if(!$configuracion['ejes'])$configuracion['ejes'] = null;
			else{
				$array_llantas = [];
				foreach ($configuracion['ejes'] as $key => $value) {
					if(isset($value['children'])){
						foreach ($value['children'] as $key1 => $value1) {
							$hijos_descartados[] = $value1['id'];
							if(!empty($value1['id_activo'])){
								$array_llantas[$value1['id']] = [$value1['id_activo'] => $value1['codigo']];
							}
							
					   }
					}
				}
				$lista_activos_bodegas[count($lista_activos_bodegas)]['llantas'] = $array_llantas;

				$array_componentes = [];
				foreach ($configuracion['hijos'] as $key => $value) {
					// if(!empty($value['id_activo'])){			
						if (!in_array($value['id'], $hijos_descartados)){
							$array_componentes[$value['id']] = [$value['id_activo'] => $value['codigo']];
						}else{
							unset($configuracion['hijos'][$key]);
						}
					// }
				}
				$lista_activos_bodegas[count($lista_activos_bodegas)]['componentes'] = $array_componentes;
			}
			// echo "<pre>";print_r($array_componentes);
			// Consultar parametrización bodegas
			$transacciones = (new Consultas)->TransaccionesBodegas();
			//Se agrega la configuracion para la bodega PISO del activo
			foreach($transacciones as $key => $value) {
				$transaccionesbodegas[] = $value;
				if($value['id_bodega1'] == $activo->id_bodega){
					$value['id_bodega1'] = $value['id_bodega1'].'P';
					$transaccionesbodegas[] = $value;
				}
				if($value['id_bodega2'] == $activo->id_bodega){
					$value['id_bodega2'] = $value['id_bodega2'].'P';
					$transaccionesbodegas[] = $value;
				}
			}

			$icono = ParteMarca::findOne(['id_parte_marca' => $activo->id_parte_marca]);

			// echo "<pre>icono = ";print_r($icono->parte->icono);die;
			// echo "<pre>configuracion = ";print_r($configuracion['ejes']);die;
			return $this->renderAjax('estructura_activo', [
				'configuracion' => $configuracion,
				'lista_activos_bodegas' => $lista_activos_bodegas,
				'vehiculo_consultado' => (isset($vehiculo_consultado)?$vehiculo_consultado:null),
				'activo_elegido' => TRIM($activo->codigo).' - '.TRIM($activo->placa).' - '.TRIM($activo->nombre),
				'data_activo_elegido' => $activo,
				'icono_activo_elegido' => $icono->parte->icono,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta activos hijos a partir de un activo dado
	* Se usa formulario creacion inspecciones
	**/
	public function actionConsultanodoshijos(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post('id_activo')){
				$array = [];
				$array = (new consultas)->hijosNodo('ACTIVO', Activo::findOne(Yii::$app->request->post('id_activo'))->id_estructura_arbol);

				$activos = Activo::find()
					->select('id_activo, codigo, nombre, placa')
					->where(['IN', 'id_estructura_arbol', explode(',',$array['ids'])])
				->all();
				$array_datos = [];
				foreach($activos AS $data){
					if(Yii::$app->request->post('id_activo') !=  $data->id_activo){
						$array_datos[] = [
							'id_activo' => $data->id_activo,
							'codigo' => $data->codigo,
							'nombre' => $data->nombre,
							'placa' => $data->placa,
						];
					}
				}

				return json_encode(array('success' => 1, 'msg' => $array_datos));
			}else{
				return json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /*
	* Se obtiene informacion sobre los activos (llantas)
	* Este metodo se usa modulo control activos
    */
	public function actionConsultainformacion(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post('id_activo'));die;
			if(Yii::$app->request->post('id_activo')){
				return json_encode((new Consultas)->informacionactivoinspeccion(Yii::$app->request->post('id_activo')));
			}else{
				return json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	// CARGAR UBICACION ACTIVOS BODEGA SOFTWARE BITACORA
    public function actionUbicacionactivobodega(){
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

            $lista_activos_bodegas = [];
            if(Yii::$app->request->post('lista_bodegas')){
                // print_r(Yii::$app->request->post());die;

				$lista_bodegas = str_replace(",","','",Yii::$app->request->post('lista_bodegas'));
				$consulta_lista_bodegas = Bodega::find()
					->select('bodega.id_bodega, bodega.nombre, bodega.id_estructura_arbol')
					->where("bodega.id_estructura_arbol IN('$lista_bodegas') AND id_empresa=:id_empresa", [":id_empresa" => Yii::$app->user->identity->id_empresa])
				->All();
				$lista_activos_bodegas = [];
				foreach($consulta_lista_bodegas AS $value){
					$lista_activos_bodegas[] = [
						'id' => $value->id_bodega,
						'text' => $value->nombre,
						'id_estructura_arbol' => $value->id_estructura_arbol,
					];
				}

// echo "<pre>lista_bodegas: ";print_r($lista_bodegas);
// echo "<pre>lista_activos_bodegas: ";print_r($lista_activos_bodegas);

				$objetos = new FuncionesController();
				$data = ($objetos->conexionBitacora());
				// echo "<pre>conexionBitacora: ";print_r($data);
				$lista_bodegas = implode("','",$data['array_bodegas']);
				$lista_activos_bodegas = [];
				foreach($data['array_bodegas'] AS $key => $value){
					$lista_activos_bodegas[] = [
						'id' => $value,
						'text' => $value.' - dashfleet',
						'id_estructura_arbol' => $key,
					];
				}
// echo "<pre>lista_bodegas: ";print_r($lista_bodegas);
// echo "<pre>lista_activos_bodegas: ";print_r($lista_activos_bodegas);
// die('termina');
            }

            $estadocontrolactivos = EstadoControlActivos::find()
                ->andWhere(['estado_control_activos.uso' => 2])	// Se toman solo los estados de uso(2) que es tarea
                ->andWhere(['estado_control_activos.activate' => 1])
                ->orderBy('estado_control_activos.nombre')
            ->all();
            $array_estadocontrolactivos = [];
            foreach ($estadocontrolactivos as $key => $value) {
                $array_estadocontrolactivos[$value['id_estado_control_activos']] = [
					'nombre' => $value['nombre'],
					'color' => $value['color'],
				];
            }
 
            return $this->render('ubicacion_activo_bodega', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'lista_bodegas' => (isset($lista_bodegas)?$lista_bodegas:null),
                'lista_activos_bodegas' => $lista_activos_bodegas,
                'permisos' => $permisos,
				'array_estadocontrolactivos' => $array_estadocontrolactivos,
				'offset' => 0,
				'limit' => 100,	
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    // Metodos llantas
    public function actionFormulariollantas(){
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

            $id_nodo_conf_llantas = null;
            $lista_activos_bodegas = [];
            $transaccionesbodegas = [];
            $configuracion = null;
            $param_busqueda = [];

            if(Yii::$app->request->post('lista_vehiculos') || Yii::$app->request->post('lista_bodegas')){
                // print_r(Yii::$app->request->post());die;

				if(isset(Yii::$app->params['consumo_api_bitacora']) && !empty(Yii::$app->params['consumo_api_bitacora'])){
					// Consultar Información bitácora
					$actualizacion_bitacora = $this->dataBitacora();
					// echo "<pre>actualizacion_bitacora: ";print_r($actualizacion_bitacora);
					// die;
				}

				$lista_bodegas = str_replace(",","','",Yii::$app->request->post('lista_bodegas'));
				$consulta_lista_bodegas = Bodega::find()
					->select('bodega.id_bodega, bodega.nombre, bodega.id_estructura_arbol')
					->where("bodega.id_estructura_arbol IN('$lista_bodegas') AND id_empresa=:id_empresa", [":id_empresa" => Yii::$app->user->identity->id_empresa])
				->All();
				$lista_activos_bodegas = [];
				foreach($consulta_lista_bodegas AS $value){
					$lista_activos_bodegas[] = [
						'id' => $value->id_bodega,
						'text' => $value->nombre,
						'id_estructura_arbol' => $value->id_estructura_arbol,
						'llantas' => [],
					];
				}

                // $lista_bodegas = Yii::$app->request->post('lista_bodegas');
                // // Se carga inventario bodegas elegidas por el usuario
                // $lista_activos_bodegas = (new Consultas)->activosBodega($lista_bodegas);

				$hijos_descartados = []; // Se almacena las llantas para descartarlas porque esta esta en el arreglo de ejes

				if(Yii::$app->request->post('lista_vehiculos')){
					$vehiculo_consultado = Yii::$app->request->post('lista_vehiculos');
					$activo = Activo::find()
						->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => $vehiculo_consultado, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
					->One();

					// if(!$activo->id_bodega){
						// die("SE DEBE PARAMETRIZAR EL VEHICULO PARA PODER REALIZAR MOVIMIENTOS.<br><b><em>ESTO SE HACE EN EL MODULO <a href='".Yii::$app->request->baseUrl."/index.php?r=controlactivos%2Fbodega'>CREAR BODEGA</em></b>");
					// }

					// Se consulta la bodega transito(PISO)
					if(isset(Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'][0])){
						die("ERROR DE INSTALACION SE DEBE CREAR BODEGA TRANSITO TALLER. CONTACTE AL ADMINISTRADOR");
					}

					$array = (new Consultas)->activosBodega(Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'])[0];
					if($array['llantas']){
						foreach ($array['llantas'] as $key => $value) {
							$consulta_activo = Activo::find()
								->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ['id_activo' => $key, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
							->One();

							$hijos_descartados[] = $consulta_activo['attributes']['id_bodega'];
						}
					}

					if(!isset($array)){
						$array = [
							'id' => Yii::$app->params['bodega_transito_taller']['id_bodega'],
							'text' => '',
							'llantas' => [],
						];
					}

					// Se agrega el inventario de la bodega piso.
					$lista_activos_bodegas[count($lista_activos_bodegas)+1] = array_merge($array, ['piso' => true]);

					// Se carga inventario del vehiculo seleccionado
					$lista_activos_bodegas[count($lista_activos_bodegas)+1] = [
						'id' => $activo->id_bodega,
						'vehiculo' => true,
						'text' => $activo->nombre,
						'llantas' => [],
					];

					$configuracion = (new Consultas)->EstructuraBodegasActivo($activo->id_estructura_arbol);

					// echo "<pre>";print_r($configuracion);die;

					// Se ordena los ejes de acuerdo al orden dado en el arbol de bodegas
					if($configuracion['hijos']){
						usort($configuracion['hijos'], function($a, $b) {
							return $a['orden'] <=> $b['orden'];
						});
					}

					if($configuracion['ejes']){
						usort($configuracion['ejes'], function($a, $b) {
							return $a['orden'] <=> $b['orden'];
						});
					}

					if(!$configuracion['ejes']){

						$configuracion['ejes'] = null;

						$EstructuraArbolActivo = EstructuraArbol::findOne(['id_estructura_arbol' => $activo->id_estructura_arbol]);
						$Bodega = Bodega::findOne(['id_bodega' => $activo->id_bodega]);
						$Parte = Parte::findOne(['id_parte' => $activo->id_parte]);

						$estructura_arbol_raiz = EstructuraArbol::findOne(['id_arbol' => 1, 'estructura_arbol_padre_id' => 0]);
						$EstructuraArbol = EstructuraArbol::findOne(['id_arbol' => Arbol::findOne(['tipo' => 'BODEGA'])->id_arbol, 'estructura_arbol_padre_id' => 0]);

						$parent_id = $EstructuraArbolActivo->estructura_arbol_padre_id;
						if($estructura_arbol_raiz->id_estructura_arbol == $EstructuraArbolActivo->estructura_arbol_padre_id){
							$parent_id = $EstructuraArbol->id_estructura_arbol;
						}

						// obtener el primero padre activo en el arbol taxonomico
						$array_data_padre = [];$array_data_padre_eje = [];
						foreach((new Consultas)->taxonomiaNodo($parent_id) AS $id => $value){
							$EstructuraArbolPadres = EstructuraArbol::findOne(['id_estructura_arbol' => $id, 'id_arbol' => 1, 'activate' => 1]);

							if($EstructuraArbolPadres){
								$array_data_padre = [
									'id_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['id_bodega'],
									'co_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['codigo'],
									'no_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['nombre'],
								];

								// si el activo tiene como padre un activo eje
								if($EstructuraArbolPadres->bodegas[0]->attributes['es_eje'] == 1){
									$array_data_padre_eje = [
										'id_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['id_bodega'],
										'co_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['codigo'],
										'no_bodega' => $EstructuraArbolPadres->bodegas[0]->attributes['nombre'],
									];
								}
							}
						}

						$configuracion = [
							'id' => $EstructuraArbolActivo->id_estructura_arbol,
							'text' => $EstructuraArbolActivo->nombre,
							'icon' => $EstructuraArbolActivo->icono,
							'parent_id' => $parent_id,
							'id_activo' => $activo->id_activo,
							'codigo' => $activo->codigo,
							'rotacion' => $activo->rotacion,
							'id_bodega' => $Bodega->id_bodega,
							'es_eje' => $Bodega->es_eje,
							'tipo_pacha' => $Bodega->tipo_pacha,
							'agrupador' => $Bodega->agrupador,
							'estado' => $Bodega->activate,
							'icono' => $Parte->icono,
							'activate' => $EstructuraArbolActivo->activate,
							'padre_eje' => $array_data_padre_eje,
							'data_bodega_padre' => $array_data_padre,
						];
					}else{
						$array_llantas = [];
						foreach ($configuracion['ejes'] as $key => $value) {
							if(isset($value['children'])){
								foreach ($value['children'] as $key1 => $value1) {
									$hijos_descartados[] = $value1['id'];
									if(!empty($value1['id_activo'])){
										$array_llantas[$value1['id']] = [$value1['id_activo'] => $value1['codigo']];
									}
									
							   }
							}
						}
						$lista_activos_bodegas[count($lista_activos_bodegas)]['llantas'] = $array_llantas;

						$array_componentes = [];
						foreach ($configuracion['hijos'] as $key => $value) {
							// if(!empty($value['id_activo'])){			
								if (!in_array($value['id'], $hijos_descartados)){
									$array_componentes[$value['id']] = [$value['id_activo'] => $value['codigo']];
								}else{
									unset($configuracion['hijos'][$key]);
								}
							// }
						}
						$lista_activos_bodegas[count($lista_activos_bodegas)]['componentes'] = $array_componentes;
					}
					// echo "<pre>";print_r($array_componentes);
					// Consultar parametrización bodegas
					$transacciones = (new Consultas)->TransaccionesBodegas();
					//Se agrega la configuracion para la bodega PISO del activo
					foreach($transacciones as $key => $value) {
						$transaccionesbodegas[] = $value;
						if($value['id_bodega1'] == $activo->id_bodega){
							$value['id_bodega1'] = $value['id_bodega1'].'P';
							$transaccionesbodegas[] = $value;
						}
						if($value['id_bodega2'] == $activo->id_bodega){
							$value['id_bodega2'] = $value['id_bodega2'].'P';
							$transaccionesbodegas[] = $value;
						}
					}

					// Buscar todos los hijos de activo elegido por el usuario, Para obtener sus respectivas ordenes de trabajo
					$lista_activo = Activo::find()
						->where("id_estructura_arbol IN (".(new Consultas)->hijosNodo('ACTIVO', $activo['attributes']['id_estructura_arbol'])['ids'].") AND id_version_pesv=:id_version_pesv", [ "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
					->All();
					$lista_id_activos = '';
					foreach($lista_activo AS $value){
						$lista_id_activos.= $value['attributes']['id_activo'].',';
					}
					$lista_id_activos = trim($lista_id_activos,',');
				}else{
					// Si no se elige un activo solo bodegas
					if(Yii::$app->request->post('lista_bodegas')){
						$transacciones = (new Consultas)->TransaccionesBodegas();
						foreach($transacciones as $key => $value) {
							$transaccionesbodegas[] = $value;
						}
					}
				}

                $param_busqueda = ['id_activo' => $lista_id_activos, 'id_estado' =>
                    Yii::$app->params['estado_abierto'].','.
                    Yii::$app->params['estado_ejecucion'].','.
                    Yii::$app->params['estado_planeacion'].','.
                    Yii::$app->params['estado_programacion']
                ];
            }

            // verificar si la empresa tiene el modulo de mantenimiento solicitudes
            $modulo_manto = elemento_menu::find()
				->where("activate=:activate AND codigo=:codigo AND id_version_pesv=:id_version_pesv", [":codigo" => '39', "id_version_pesv" => Yii::$app->user->identity->id_version_pesv, 'activate' => 1])
			->count();

            // $array_empleados = [];
            // $empleados = (new Consultas)->Empleadoscargo();
            // foreach ($empleados as $key => $value) {
                // $array_empleados[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
            // }

            // echo "<pre>";
            // print_r($configuracion);
            // print_r($lista_activos_bodegas);
            // print_r($transaccionesbodegas);
            // die;


			$data_arbol_vehiculo = [];
			if($vehiculo_consultado){
				// $informacion_hijos = $this->actionInformacionactivos_hijos($vehiculo_consultado, $configuracion['hijos'], $configuracion['ejes']);
				$id_estructura_vehiculo_consultado = activo::findOne(['id_activo' => $vehiculo_consultado]);
				$data_arbol_vehiculo['id_estructura_vehiculo_consultado'] = $id_estructura_vehiculo_consultado->id_estructura_arbol;
				$data_arbol_vehiculo['nombre_vehiculo_consultado'] = $id_estructura_vehiculo_consultado->nombre;
			}

            $CriterioCalculo = CriterioCalculo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_criterios = [];
            foreach ($CriterioCalculo as $key => $value) {
                $array_criterios[$value['attributes']['id_criterio_calculo']] = strtoupper($value['attributes']['nombre']);
            }

            $estadocontrolactivos = EstadoControlActivos::find()
                ->andWhere(['estado_control_activos.uso' => 2])	// Se toman solo los estados de uso(2) que es tarea
                ->andWhere(['estado_control_activos.activate' => 1])
                ->orderBy('estado_control_activos.nombre')
            ->all();
            $array_estadocontrolactivos = [];
            foreach ($estadocontrolactivos as $key => $value) {
                $array_estadocontrolactivos[$value['id_estado_control_activos']] = [
					'nombre' => $value['nombre'],
					'color' => $value['color'],
				];
            }
 
            return $this->render('form_llantas', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'configuracion' => (isset($configuracion)?$configuracion:null),
                'lista_bodegas' => (isset($lista_bodegas)?$lista_bodegas:null),
                'lista_activos_bodegas' => $lista_activos_bodegas,
                'transaccionesbodegas' => $transaccionesbodegas,
                'vehiculo_consultado' => (isset($vehiculo_consultado)?$vehiculo_consultado:null),
				'data_arbol_vehiculo' => $data_arbol_vehiculo,
                'ordenes_vehiculo_consultado' => [], // (new Consultas)->lista_general_ordenes_trabajo($vehiculo_consultado),
				'variables_vehiculos_empresa' => isset($vehiculo_consultado)?(new consultas)->variablesVehiculosEmpresa(null, null, $vehiculo_consultado):[],
                'informacion_hijos' => $informacion_hijos,
				// 'array_causabasica' => $array_causabasica,
                // 'array_empleados' => $array_empleados,
                'modulo_manto' => $modulo_manto,
                'permisos' => $permisos,
				'array_criterios' => $array_criterios,
				'array_estadocontrolactivos' => $array_estadocontrolactivos,
				'actualizacion_bitacora' => $actualizacion_bitacora,
				'offset' => 0,
				'limit' => 100,	
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	function actionConsultaactivosbodega(){
		try{
			// print_r(Yii::$app->request->post()); die;
			$lista_activos_bodegas = (new Consultas)->activosBodega(Yii::$app->request->post('id_estructura_arbol'), Yii::$app->request->post('offset'), Yii::$app->request->post('limit'), Yii::$app->request->post('textActivo'));
			return json_encode($lista_activos_bodegas);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function dataBitacora(){
		try{
			$objetos = new FuncionesController();
			$data = ($objetos->conexionBitacora());
			// echo "<pre>conexionBitacora: ";print_r($data);
			// echo "<pre>array_bodegas: ";print_r($data['array_bodegas']);
			$array_errores_data = [];

			// ------------------------------------------- Se valida bodegas entre los dos sistemas
			$codigosbodegasbitacora = array_keys($data['array_bodegas']);
			// echo "<pre>codigosbodegasbitacora : ";print_r($codigosbodegasbitacora);

			$BodegasEncontradas = Bodega::find()
				->select('id_bodega, codigo, nombre')
				->andWhere(['IN', 'nombre', $codigosbodegasbitacora])
			->All();
			// echo "<pre>BodegasEncontradas: ";print_r($BodegasEncontradas);
			$array_bodegas_encontradas = [];
			foreach($BodegasEncontradas AS $value){
				$array_bodegas_encontradas[strtoupper($value['nombre'])] = $value['id_bodega'];
			}
			// echo "<pre>array_bodegas_encontradas: ";print_r($array_bodegas_encontradas);die;
			if(count($codigosbodegasbitacora ?? []) != count($array_bodegas_encontradas ?? [])){
				$array_errores_data[] = '<label>Error en las bodegas con el sistema bitácora. revise que existan y los códigos coincidan</label>';
			}

			// ------------------------------------------- Se valida activos entre los dos sistemas
			// echo "<pre>dataActivos: ";print_r($data['dataActivos']);
			$codigosactivosbitacora = [];
			$estadoactivosbitacora = [];
			foreach($data['dataActivos'] AS $value){
				$codigosactivosbitacora[] = strtoupper('BUS'.$value['movil']);
				// Pueden llegar activos sin ubicacion.
				$estadoactivosbitacora[strtoupper($value['estado'])] = strtoupper($value['estado']);
			}
			// echo "<pre>codigosactivosbitacora: ";print_r($codigosactivosbitacora);
			// echo "<pre>estadoactivosbitacora: ";print_r($estadoactivosbitacora);

			$ActivosEncontrados = Activo::find()
				->select('id_activo, codigo')
				->andWhere(['IN', 'codigo', $codigosactivosbitacora])
			->All();
			// echo "<pre>ActivosEncontrados: ";print_r($ActivosEncontrados);
			$array_activos_encontrados = [];
			$array_activos_bodegas = [];
			foreach($ActivosEncontrados AS $value){
				$array_activos_encontrados[strtoupper($value['codigo'])] = $value['id_activo'];
				// echo "<pre>";print_r($value->bodegaActivos);
				foreach($value->bodegaActivos AS $bodegaActivos){
					if($bodegaActivos->activate == 1){
						// echo "<pre>";print_r($bodegaActivos->id_bodega);
						$array_activos_bodegas[strtoupper($value['codigo'])] = $bodegaActivos->id_bodega;
					}
				}
			}
			// echo "<pre>array_activos_bodegas: ";print_r($array_activos_bodegas);
			// echo "<pre>array_activos_encontrados: ";print_r($array_bodegas_encontradas);
			if(count($codigosactivosbitacora ?? []) != count($array_activos_encontrados ?? [])){
				$array_errores_data[] = '<label>Error en los activos con el sistema bitácora. revise que existan y los códigos coincidan</label>';
			}

			// ------------------------------------------- Se valida estados activos entre los dos sistemas
			$EstadosEncontrados = EstadoControlActivos::find()
				->select('id_estado_control_activos, codigo, nombre')
				->andWhere(['IN', 'nombre', $estadoactivosbitacora])
			->All();
			// echo "<pre>EstadosEncontrados: ";print_r($EstadosEncontrados);
			$array_estados_encontrados = [];
			foreach($EstadosEncontrados AS $value){
				$array_estados_encontrados[strtoupper($value['nombre'])] = $value['id_estado_control_activos'];
			}
			// echo "<pre>array_estados_encontrados: ";print_r($array_estados_encontrados);
			if(count($estadoactivosbitacora ?? []) != count($array_estados_encontrados ?? [])){
				$array_errores_data[] = '<label>Error en los estados control activos con el sistema bitácora. revise que existan y los nombres coincidan</label>';
			}

			// echo "<pre>array_errores_data: ";print_r($array_errores_data);
			if(count($array_errores_data ?? []) > 0){
				// return (array('success' => 0, 'msg' => $array_errores_data)); 
			}

// echo "<pre>array_bodegas_encontradas: ";print_r($array_bodegas_encontradas);
// echo "<pre>array_activos_bodegas: ";print_r($array_activos_bodegas);
// echo "<pre>array_activos_encontrados: ";print_r($array_activos_encontrados);
// echo "<pre>array_estados_encontrados: ";print_r($array_estados_encontrados);
// die;
			// ------------------------------------------- Se crean los movimientos
			foreach($data['dataActivos'] AS $value){
				// echo "<pre>value: ";print_r($value);
				// Si actualmente este en la misma bodega que la bitacora se deja quieto
				if($array_activos_bodegas[strtoupper('BUS'.$value['movil'])] != $array_activos_encontrados[strtoupper('BUS'.$value['movil'])]
					&& $array_activos_bodegas[strtoupper('BUS'.$value['movil'])] != $array_bodegas_encontradas[strtoupper($value['ubicacion_actual'])]
					&& !empty($array_bodegas_encontradas[strtoupper($value['ubicacion_actual'])])
					// && !empty($array_estados_encontrados[strtoupper($value['estado'])])
				){
					// echo "<pre>value: ";print_r($value);
					$array_movimiento = [
						'id_tipo_transaccion' => 6,
						'fecha_transaccion' => $value['fecha_hora_suceso'],
						'estado_activo' => $array_estados_encontrados[strtoupper($value['estado'])],
						// 'estado_activo' => 1,	// en patio - activo operativo
						'motivo_salida' => 7,	// CONSUMO INTERNO
						'fecha_probable_entrega' => null,
						'condicion_operacion' => 'NO ES PELIGROSO OPERAR ESTE ACTIVO',
						'id_activo' => $array_activos_encontrados[strtoupper('BUS'.$value['movil'])],
						'Observaciones' => 'transaccion dada desde la bitácora'.json_encode($value),
						'revisa_aprueba' => '1',
						'persona_entrega' => '1',
						'id_bodega_origen' => $array_activos_bodegas[strtoupper('BUS'.$value['movil'])],
						'id_bodega_destino' => $array_bodegas_encontradas[strtoupper($value['ubicacion_actual'])],
						'id_transaccion' => 'XXXX',
						'consultar' => 'undefined',
						'id_nodo_destino' => 'undefined',
						'id_ubicacion' => 'undefined',
					];
					// echo "<pre>array_movimiento: ";print_r($array_movimiento);
					// // return (array('success' => 0, 'msg' => '<label>Revise al información del activo '.strtoupper('BUS'.$value['movil']).'</label>')); 
					$resp = json_decode($this->actionCrear_documento_transaccion($array_movimiento));
					if(!isset($resp->success) || $resp->success != '1'){
						return (array('success' => 0, 'msg' => '<label>No se pudo realizar la actualización del activo '.strtoupper('BUS'.$value['movil']).'</label>')); 
					}
				}
			}

			return (array('success' => 1, 'msg' => '<label>Actualización desde la bitácora ejecutada correctamente</label>')); 
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Consulta tareas desde taxomonia de un activo elegido.
	* Se usa en transacciones.
	**/
    public function actionTareasxtaxonomia(){
		ini_set('memory_limit', '-1');
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('id_activo')){
				$data_activo = Activo::findOne(['id_activo' => Yii::$app->request->post('id_activo')]);

				$Tareas = (new Consultas)->tareasxtaxonomia(Parte::findOne([$data_activo->id_parte])->id_estructura_arbol);
				$array_tareas = [];$array_zonamaquina = [];
				foreach($Tareas AS $id_tarea_politica => $data_tarea){
					$taxonomia = implode(' / ', array_reverse(explode('|', $data_tarea['taxonomia'])));
					$array_tareas[$id_tarea_politica] = $data_tarea['id_tarea_teorica'].") ".$data_tarea['nombre']."".$taxonomia."";

					$array_zona_maquina = [];
					if($data_tarea['zona_maquina']){
						foreach($data_tarea['zona_maquina'] AS $datazm){
							$zoma = ZonaMaquina::findOne([$datazm]);
							$array_zona_maquina[$zoma->attributes['id_zona_maquina']] = $zoma->attributes['nombre'];
						}
					}

					$array_zonamaquina[$id_tarea_politica] = $array_zona_maquina;
				}

				if($array_tareas){
					return json_encode(array('success' => 1, 'msg' => $array_tareas, 'zonamaquina' => $array_zonamaquina));
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>no existen tareas para el activo <em><u>'.$data_activo->nombre.'</u></em></label>')); 
				}
            }else{
                return json_encode(array('success' => 0, 'msg' => '<label>no se enviaron datos para consultar tareas</label>')); 
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Metodo para consultar informacion de los activos hijos en el formulario de transacciones activos
    */
	public function actionInformacionactivos_hijos($id_activo_padre=null, $otroscomponente=null, $ejes=null){
		try {
			if(Yii::$app->request->post('id_activo_padre')){
				$id_activo_padre = Yii::$app->request->post('id_activo_padre');
			}
			if(Yii::$app->request->post('otroscomponente')){
				$otroscomponente = json_decode(base64_decode(Yii::$app->request->post('otroscomponente')), true);
			}
			if(Yii::$app->request->post('ejes')){
				$ejes = json_decode(base64_decode(Yii::$app->request->post('ejes')), true);
			}

			if($id_activo_padre){
				$array_ids_activos_hijos = [];

				if($ejes){
					foreach($ejes AS $data_activos){
						if($data_activos['activos_hijos'][0]['llantas']){
							foreach($data_activos['activos_hijos'][0]['llantas'] AS $key_activo => $data_hijos){
								$array_ids_activos_hijos[] = $key_activo;
							}
						}
					}
				}

				if($otroscomponente){
					foreach($otroscomponente AS $data_activos){
						$array_ids_activos_hijos[] = $data_activos['id_activo'];
					}
				}
				// echo "<pre>array_ids_activos_hijos = ";print_r($array_ids_activos_hijos);die;

				$Activo = Activo::find()
					->andWhere(['IN', 'id_activo', $array_ids_activos_hijos])
				->All();

				// Obtener id id_estructura_arbol asociado a la parte que esta incluida en el activo
				$ids_estructura_arbol_partes = [];
				foreach($Activo AS $id_activo => $data_activo){
					if(!$ids_estructura_arbol_partes[$data_activo->id_parte]){
						$ids_estructura_arbol_partes[$data_activo->id_parte] = Parte::findOne(['id_parte' => $data_activo->id_parte])->id_estructura_arbol;
					}
				}
				// echo "<pre>ids_estructura_arbol_partes = ";print_r($ids_estructura_arbol_partes); //die;

				$array_data = [];$array_lista_tareas = [];$array_lista_zonas = [];
				foreach($Activo AS $id_activo => $data_activo){
					foreach($data_activo->bodegaActivos AS $data_bodega){
						if($data_bodega->activate == 1){
							$posicion_absoluta = $data_bodega->attributes['posicion_absoluta'];
						}
					}

					// foreach($data_activo->inspeccionActivosHijo AS $data_inspeccion){
						// // echo "<pre>Activo = ";print_r($data_inspeccion->attributes]);die;
						// if($data_inspeccion->id_activo_padre == $id_activo_padre){
							// $fecha_ultima_inspeccion = $data_inspeccion->attributes['fecha_inspeccion'];
							// $nro_inspeccion = $data_inspeccion->attributes['nro_inspeccion'];
						// }
					// }

					$UltimaZonaMaquina = Tarea::find()
						->select('id_zona_maquina')
						->leftJoin('bodega_activo', 'tarea.id_tarea = bodega_activo.id_tarea')
						->where('bodega_activo.id_activo=:id_activo AND bodega_activo.activate=:activate',[':id_activo'=> $data_activo->id_activo, ':activate' => 1])
					->One();

					$array_data['activos'][$id_activo]['posicion absoluta'] = $posicion_absoluta;
					$array_data['activos'][$id_activo]['zona maquina'] = [];
					$array_data['activos'][$id_activo]['tarea manto'] = [];
					$array_data['activos'][$id_activo]['activo'] = $data_activo->id_activo;	
					$array_data['activos'][$id_activo]['codigo activo'] = $data_activo->codigo;
					$array_data['activos'][$id_activo]['zona_maquina'] = $UltimaZonaMaquina->attributes['id_zona_maquina'];
					$array_data['activos'][$id_activo]['id_estructura_arbol'] = $ids_estructura_arbol_partes[$data_activo->id_parte];						
					// $array_data['activos'][$id_activo]['ultima fecha inspeccion'] = $fecha_ultima_inspeccion;
					// $array_data['activos'][$id_activo]['formulario inspeccion'] = $nro_inspeccion;
				}

				$array_data['lista_tareas_manto'] = $array_lista_tareas;
				$array_data['lista_tareas_zonas'] = $array_lista_zonas;
				$array_data['ids_estructura_arbol_partes'] = $array_lista_zonas;
				// echo "<pre>array_data = ";print_r($array_data);die;

				if(Yii::$app->request->post('id_activo_padre')){
					return $this->renderAjax('InformacionHijosActivoTransaccion', [
						'informacion_hijos' => $array_data,
					]);
				}else{
					return $array_data;
				}
			}

			return [];
/*
			if(Yii::$app->request->post('id_activo_padre')){
				$id_activo_padre = Yii::$app->request->post('id_activo_padre');
			}
			if(Yii::$app->request->post('otroscomponente')){
				$otroscomponente = json_decode(base64_decode(Yii::$app->request->post('otroscomponente')), true);
			}
			if(Yii::$app->request->post('ejes')){
				$ejes = json_decode(base64_decode(Yii::$app->request->post('ejes')), true);
			}

			// die('id_activo_padre'. $id_activo_padre);
			// echo "<pre>";
			// print_r($otroscomponente);
			// print_r($ejes);
			// die;
			if($id_activo_padre){
				$array_ids_activos_hijos = [];
				
				if($ejes){
					foreach($ejes AS $data_activos){
						if($data_activos['activos_hijos'][0]['llantas']){
							foreach($data_activos['activos_hijos'][0]['llantas'] AS $key_activo => $data_hijos){
								$array_ids_activos_hijos[] = $key_activo;
							}
						}
					}
				}

				if($otroscomponente){
					foreach($otroscomponente AS $data_activos){
						$array_ids_activos_hijos[] = $data_activos['id_activo'];
					}
				}
				// echo "<pre>array_ids_activos_hijos = ";print_r($array_ids_activos_hijos);die;

				$Activo = Activo::find()
					->andWhere(['IN', 'id_activo', $array_ids_activos_hijos])
				->All();

				// Obtener id id_estructura_arbol asociado a la parte que esta incluida en el activo
				$ids_estructura_arbol_partes = [];
				foreach($Activo AS $id_activo => $data_activo){
					if(!$ids_estructura_arbol_partes[$data_activo->id_parte]){
						$ids_estructura_arbol_partes[$data_activo->id_parte] = Parte::findOne(['id_parte' => $data_activo->id_parte])->id_estructura_arbol;
					}
				}
				// echo "<pre>ids_estructura_arbol_partes = ";print_r($ids_estructura_arbol_partes); //die;

				$array_data = [];$array_lista_tareas = [];$array_lista_zonas = [];
				foreach($Activo AS $id_activo => $data_activo){
					foreach($data_activo->bodegaActivos AS $data_bodega){
						if($data_bodega->activate == 1){
							$posicion_absoluta = $data_bodega->attributes['posicion_absoluta'];
						}
					}

					foreach($data_activo->inspeccionActivosHijo AS $data_inspeccion){
						// echo "<pre>Activo = ";print_r($data_inspeccion->attributes]);die;
						if($data_inspeccion->id_activo_padre == $id_activo_padre){
							$fecha_ultima_inspeccion = $data_inspeccion->attributes['fecha_inspeccion'];
							$nro_inspeccion = $data_inspeccion->attributes['nro_inspeccion'];
						}
					}

					$array_data['activos'][$id_activo]['posicion absoluta'] = $posicion_absoluta;

					// Obtener tareas asociadas en el taxonomia de la parte
					$id_estructura_arbol = $ids_estructura_arbol_partes[$data_activo->id_parte];
					if($array_data_general_tareas[$id_estructura_arbol]){
						$Tareas = $array_data_general_tareas[$id_estructura_arbol];
					}else{
						$Tareas = (new Consultas)->tareasxtaxonomia($id_estructura_arbol);
						$array_data_general_tareas[$id_estructura_arbol] = $Tareas;
					}

					// $Tareas = (new Consultas)->tareasxtaxonomia(Parte::findOne([$data_activo->id_parte])->id_estructura_arbol);
					$array_tareas = [];$array_zonamaquina = [];
					foreach($Tareas AS $id_tarea_politica => $data_tarea){
						$taxonomia = implode(' / ', array_reverse(explode('| ', $data_tarea['taxonomia'])));

						$array_tareas[$id_tarea_politica] = $data_tarea['id_tarea_teorica'].') ||'.$data_tarea['nombre'].' - ||'.$data_tarea['referencia_inteligente'].' - ||'.$taxonomia;
						$array_lista_tareas[$id_tarea_politica] = $data_tarea['id_tarea_teorica'].') ||'.$data_tarea['nombre'].' - ||'.$data_tarea['referencia_inteligente'].' - ||'.$taxonomia;

						$ZonaMaquinaTareaPolitica = ZonaMaquinaTareaPolitica::find()
							->Where('id_tarea_politica=:id_tarea_politica AND activate=:activate', [':id_tarea_politica' =>  $id_tarea_politica, 'activate' => 1])
						->all();

						foreach($ZonaMaquinaTareaPolitica AS $zonas){
							$array_zonamaquina[$zonas->zonaMaquina->id_zona_maquina] = $zonas->zonaMaquina->nombre; 
							$array_lista_zonas[$zonas->zonaMaquina->id_zona_maquina] = $zonas->zonaMaquina->nombre; 
						}
					}
					$array_data['activos'][$id_activo]['zona maquina'] = $array_zonamaquina;
					
					// echo "<pre>array_tareas = ";print_r($array_tareas);die;

					$array_data['activos'][$id_activo]['tarea manto'] = $array_tareas;

					$UltimaZonaMaquina = Tarea::find()
						->select('id_zona_maquina')
						->leftJoin('bodega_activo', 'tarea.id_tarea = bodega_activo.id_tarea')
						->where('bodega_activo.id_activo=:id_activo AND bodega_activo.activate=:activate',[':id_activo'=> $data_activo->id_activo, ':activate' => 1])
					->One();

					$array_data['activos'][$id_activo]['activo'] = $data_activo->id_activo;	
					$array_data['activos'][$id_activo]['codigo activo'] = $data_activo->codigo;
					$array_data['activos'][$id_activo]['zona_maquina'] = $UltimaZonaMaquina->attributes['id_zona_maquina'];
					// $array_data['activos'][$id_activo]['ultima fecha inspeccion'] = $fecha_ultima_inspeccion;
					// $array_data['activos'][$id_activo]['formulario inspeccion'] = $nro_inspeccion;
				}

				$array_data['lista_tareas_manto'] = $array_lista_tareas;
				$array_data['lista_tareas_zonas'] = $array_lista_zonas;
				// echo "<pre>array_data = ";print_r($array_data);die;

				if(Yii::$app->request->post('id_activo_padre')){
					return $this->renderAjax('InformacionHijosActivoTransaccion', [
						'informacion_hijos' => $array_data,
					]);
				}else{
					return $array_data;
				}
			}

			return [];
*/
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

	public function actionInformaciontareasactivo($id_activo=null){
		try {
			// Obtener tareas asociadas en el taxonomia de la parte
			$id_estructura_arbol = Yii::$app->request->post('id_estructura_arbol');
			if($array_data_general_tareas[$id_estructura_arbol]){
				$Tareas = $array_data_general_tareas[$id_estructura_arbol];
			}else{
				$Tareas = (new Consultas)->tareasxtaxonomia($id_estructura_arbol);
				$array_data_general_tareas[$id_estructura_arbol] = $Tareas;
			}
// echo "<pre>";print_r($array_data_general_tareas);
			$array_tareas = [];$array_zonamaquina = [];
			foreach($Tareas AS $id_tarea_politica => $data_tarea){
				$taxonomia = implode(' / ', array_reverse(explode('| ', $data_tarea['taxonomia'])));

				$array_tareas[$id_tarea_politica] = $data_tarea['id_tarea_teorica'].') ||'.$data_tarea['nombre'].' - ||'.$data_tarea['referencia_inteligente'].' - ||'.$taxonomia;
				$array_lista_tareas[$id_tarea_politica] = $data_tarea['id_tarea_teorica'].') ||'.$data_tarea['nombre'].' - ||'.$data_tarea['referencia_inteligente'].' - ||'.$taxonomia;

				$ZonaMaquinaTareaPolitica = ZonaMaquinaTareaPolitica::find()
					->Where('id_tarea_politica=:id_tarea_politica AND activate=:activate', [':id_tarea_politica' =>  $id_tarea_politica, 'activate' => 1])
				->all();

				foreach($ZonaMaquinaTareaPolitica AS $zonas){
					$array_zonamaquina[$zonas->zonaMaquina->id_zona_maquina] = $zonas->zonaMaquina->nombre; 
					$array_lista_zonas[$zonas->zonaMaquina->id_zona_maquina] = $zonas->zonaMaquina->nombre; 
				}
			}
			$array_data['zona maquina'] = $array_zonamaquina;
			$array_data['tarea manto'] = $array_tareas;
			// echo "<pre>array_tareas = ";print_r($array_tareas);die;
			return json_encode($array_data);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion movimientos activo dado
    **/
	public function actionInformacionmovimientosactivo(){
		try {
			$parametros = [
				'aux_lista_activos' => Yii::$app->request->post('id_activo'),
				// 'aux_lista_bodegas' => null,
				'aux_fecha_inicio' => '2000-01-01',
				'aux_fecha_final' => '2100-12-31',
				'aux_criterio_calculo' => Yii::$app->request->post('criterio_calculo'),
				'modulo' => 'controlactivos',
			];

			return json_encode(array_reverse((new Consultas)->ConsultaTransaccionesBodegas($parametros)));
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion novedades activo dado
    **/
	public function actionInformacionovedadesactivo(){
		try {
			// echo "<pre>";print_r(Yii::$app->request->post());
			return json_encode((new AlistamientoSearch)->QueryAlistamiento($nro_revision=null, $fuente=null, $id_activo=Yii::$app->request->post('id_activo'), $id_area = Yii::$app->params['id_area_gestion_activos'], $filtros=Yii::$app->request->post('filtros'), $tipo=null));
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion tareas activo dado
    **/
	public function actionInformaciontareassolictadasactivo(){
		try {
			$tareas = Tarea::find()
				->select('tarea.id_tarea, tarea.id_orden_trabajo')
				->innerJoin('tarea_estado', 'tarea.id_tarea = tarea_estado.id_tarea AND tarea_estado.activate = 1')
				->where([
					'tarea.id_activo' => Yii::$app->request->post('id_activo'),
					'tarea.activate' => 1,
					'tarea_estado.id_estado' => explode(',',Yii::$app->request->post('estado')),
				])
				->andWhere('tarea.id_orden_trabajo IS NOT NULL')
				->orderBy(['tarea.fecha_inicio' => SORT_DESC])
				->limit(Yii::$app->request->post('cantidad_tareas'))
			->all();
			$array_tareas = null;
			foreach($tareas AS $dataTarea){
				$array_tareas.= $dataTarea->id_tarea.',';
			}

			if(isset($array_tareas) && !empty($array_tareas)){
				$cad_condicion = ' AND act.id_activo = '.Yii::$app->request->post('id_activo').' AND tar.id_tarea IN('.trim($array_tareas,',').')';
				$respuesta = (new Consultas)->tareas_pendientes_consulta_admon($cad_condicion, $descarga = 'S');
			}

			return json_encode($respuesta);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion estado bodega del activo dado
    **/
	public function actionInformacionestadobodegaactivo(){
		try {
			$BodegaActivo = BodegaActivo::findOne(['id_activo' => Yii::$app->request->post('id_activo'), 'activate' => 1]);

			// // Si es una transaccion entre bodegas
			// if($BodegaActivo->id_detalle_transaccion){
				$DetalleTransaccion = DetalleTransaccion::findOne(['id_detalle_transaccion' => $id_detalle_transaccion]);
			// }else{
				// // Si es por un cambio de estado
				// $DetalleTransaccion = DetalleTransaccion::find()
					// ->select('max(detalle_transaccion.fecha_probable_entrega) AS fecha_probable_entrega')
					// ->innerJoin('contenido_transaccion','contenido_transaccion.id_detalle_transaccion = detalle_transaccion.id_detalle_transaccion AND contenido_transaccion.activate = 1')
					// ->where('contenido_transaccion.activo_id=:activo_id AND contenido_transaccion.id_tipo_transaccion=:id_tipo_transaccion', [':activo_id' => $BodegaActivo->id_activo, ':id_tipo_transaccion' => 0])
				// ->one();
			// }

			$fecha1 = new \DateTime($BodegaActivo->fecha_creacion);
			$fecha2 = new \DateTime(date('Y-m-d H:i:s'));
			$diferencia = $fecha1->diff($fecha2);

			$respuesta = [
				'fecha_ingreso' => $BodegaActivo->fecha_creacion,
				'dias_duracion' => $diferencia->days.' días',
				'fecha_probable_entrega' => $DetalleTransaccion->fecha_probable_entrega?$DetalleTransaccion->fecha_probable_entrega:' - ',
			];

			return json_encode($respuesta);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion estado del activo dado
    **/
	public function actionInformacionestadoactivo(){
		try {
			$DetalleTransaccion = DetalleTransaccion::find()
				// ->select('detalle_transaccion.id_estado_control_activos, detalle_transaccion.fecha_transaccion, fecha_probable_entrega, condicion_operacion')
				->innerJoin('contenido_transaccion','contenido_transaccion.id_detalle_transaccion = detalle_transaccion.id_detalle_transaccion AND contenido_transaccion.activate = 1')
				->where('contenido_transaccion.activo_id=:activo_id AND detalle_transaccion.id_estado_control_activos IS NOT NULL AND detalle_transaccion.activate=:activate', [':activo_id' => Yii::$app->request->post('id_activo'), ':activate' => 1])
				->orderBy(['detalle_transaccion.fecha_transaccion' => SORT_DESC])
				->limit(1)
			->One();

			$EstadoControlActivos = EstadoControlActivos::findOne(['id_estado_control_activos' => $DetalleTransaccion->id_estado_control_activos]);
			if($EstadoControlActivos){
				$respuesta = [
					'fecha_cambio_estado' => $DetalleTransaccion->fecha_transaccion?$DetalleTransaccion->fecha_transaccion:'-',
					'nombre' => $EstadoControlActivos->nombre,
					'color' => $EstadoControlActivos->color,
					'fecha_probable_entrega' => $DetalleTransaccion->fecha_probable_entrega,
					'condicion_operacion' => $DetalleTransaccion->condicion_operacion,
					'orden_trabajo_id' => $DetalleTransaccion->contenidoTransaccions[0]->orden_trabajo_id,
					'alistamiento_id' => $DetalleTransaccion->contenidoTransaccions[0]->alistamiento_id,
					
				];
			}else{
				$respuesta = [];
			}

			return json_encode($respuesta);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar informacion de la ultima transaccion del activo dado
    **/
	public function actionInformacionultimatransaccion(){
		try {
			$BodegaActivo = BodegaActivo::find()
				->where('bodega_activo.id_activo=:activo_id AND bodega_activo.activate=:activate', [':activo_id' => Yii::$app->request->post('id_activo'), ':activate' => 1])
			->One();
			if($BodegaActivo){
				$respuesta = [
					'fecha' => $BodegaActivo->fecha_creacion?$BodegaActivo->fecha_creacion:'-',
					'nro_novedad' => $BodegaActivo->nro_novedad?$BodegaActivo->nro_novedad:'-',
					'nro_orden_trabajo' => $BodegaActivo->nro_orden_trabajo?$BodegaActivo->nro_orden_trabajo:null,
				];
			}else{
				$respuesta = [];
			}

			return json_encode($respuesta);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para crear tarea a partir de una lista dada.
    **/
	public function actionCreartareasactivos(){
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
				if($value['url'] == 'operaciones')
					$id_modulo = $key;
			}

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos || !isset($permisos[2])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			// echo "<pre>";
			// print_r(Yii::$app->request->get());
			// echo "<pre>"; print_r(base64_decode(Yii::$app->request->get('cadenatareasactivos')));
			// echo "<pre>"; print_r(base64_decode(Yii::$app->request->get('cadenatareaszonas')));
			// die;

			if(Yii::$app->request->get('cadenatareasactivos')){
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
					->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 2])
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
					->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate = 1 AND cargo.id_area = '. Yii::$app->params['id_area_gestion_activos'])
					->andWhere(['empleado.activate' => 1])
					->andWhere(['cargo.responsable_ejecucion' => 1])
					->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
				->all();
				$array_responsables = [];    
				foreach ($Responsable as $key => $value) {
					$array_responsables[$value['attributes']['id_empleado']] = TRIM($value['attributes']['nombre']).' '.TRIM($value['attributes']['apellido']);
				}

				$ModoDeteccion = ModoDeteccion::find()
				->where("activate=:activate AND uso=:uso", [":activate" => 1, "uso" => Yii::$app->params['uso_modo_deteccion']['CREACIÓN TAREA']])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_mododeteccion = [];
				foreach ($ModoDeteccion as $key => $value) {
					$array_mododeteccion[$value['attributes']['id_modo_deteccion']] = $value['attributes']['nombre'];
				}

				$Subproceso = Subproceso::find()
					->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
					->innerJoin('subproceso_clasificacion','subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate=1')
					->where("id_area=:id_area AND subproceso.activate=:activate AND clasificacion=:clasificacion", [":id_area" => Yii::$app->params['id_area_gestion_activos'], ":activate" => 1, ":clasificacion" => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_subproceso = [];
				foreach ($Subproceso as $key => $value) {
					$array_subproceso[$value['attributes']['id_subproceso']] = $value['attributes']['nombre'];
				}

				$array_zonas_maquina = json_decode(base64_decode(Yii::$app->request->get('cadenatareaszonas')));
				$array_tareas_seleccionadas = [];
				foreach(json_decode(base64_decode(Yii::$app->request->get('cadenatareasactivos'))) AS $id_activo => $id_tarea_politica){
					// echo "\nid_tarea_politica : ".$id_tarea_politica. ' ; id_activo = '.str_replace('lista_tareas_activo_', '', $id_activo);

					// Si es una tarea a partir de una parte
					$tarea = TareaPolitica::findOne([$id_tarea_politica]);
					$tarea_parte = null;
					if($tarea->tareaTeorica->id_parte){
						$tarea_parte = $tarea->tareaTeorica->id_parte;
						$id_tarea_teorica = $tarea->tareaTeorica->id_tarea_teorica;

						$datos = [
							'id_tarea_politica' => $id_tarea_politica,
							'complemento' => TRIM($tarea->tareaTeorica->accion->nombre).' '.TRIM($tarea->tareaTeorica->parte->nombre),
							'politica' => $tarea->politica->nombre,
							'id_activo' => $id_activo,
							'observacion' => 'observacion',
							'tiempo' => $tarea_parte = $tarea->tareaTeorica->tiempo_ejecucion,
						];

						$Activo = Activo::findOne(str_replace('lista_tareas_activo_', '', $id_activo));
						// echo "<pre>";print_r($Activo->attributes['codigo']);die;

						$array_tareas_seleccionadas[$id_tarea_politica]['id_activos'][$Activo->attributes['codigo']] = str_replace('lista_tareas_activo_', '', $id_activo);
						$array_tareas_seleccionadas[$id_tarea_politica]['id_tarea_teorica'] = $tarea->tareaTeorica->id_tarea_teorica;
						$array_tareas_seleccionadas[$id_tarea_politica]['nombre_tarea'] = TRIM($tarea->tareaTeorica->accion->nombre).' '.TRIM($tarea->tareaTeorica->parte->nombre);
						$array_tareas_seleccionadas[$id_tarea_politica]['id_estructura_arbol'] = $tarea->tareaTeorica->id_estructura_arbol;
					
						$index = 'lista_tareas_zonas_'.str_replace('lista_tareas_activo_', '', $id_activo);

						$array_tareas_seleccionadas[$id_tarea_politica]['id_zona_maquina'][$Activo->attributes['id_activo']] = $array_zonas_maquina->$index;
					}
				}

				// echo "<pre>";
				// print_r($array_tareas_seleccionadas);
				// die;

				return $this->render('crear_tareas', [   
					'id_modulo' => $id_modulo,
					// //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Solicitud tarea',
					// 'id_formulario' => $respuesta['key'],
					// 'controller' => Yii::$app->controller->id, 
					// 'vehiculos_empresa' => $lista_activos_new,
					// 'id_activo' =>  isset($data->id_activo)?$data->id_activo:null,
					'array_acciones' => $array_acciones,
					'array_tareas' => $array_tareas,
					'array_sintoma' => $array_sintoma,
					'array_causabasica' => $array_causabasica,
					'array_zonamaquina' => $array_zonamaquina,
					'array_prioridad' => $array_prioridad,
					'array_mododeteccion' => $array_mododeteccion,
					'array_responsables' => $array_responsables,
					'array_subproceso' => $array_subproceso,
					'datos' => $datos,
					'permisos' => $permisos,
					'observaciones' => 'Creación desde formulario transacciones',
					'id_tarea_teorica' => $id_tarea_teorica,
					'$id_tarea_politica' => $id_tarea_politica,
					'tarea_parte' => $tarea_parte,
					'array_tareas_seleccionadas' => $array_tareas_seleccionadas,
				]);
			}
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para cambiar de estado del activo en bodega.
    **/
	public function actionEdicionoperatividad(){
		try {
			// echo "<pre>";print_r(Yii::$app->request->post());die;
			if(!Yii::$app->request->post('id_estado_activo')){
				echo json_encode(array('success' => 0, 'msg' => '<label>No se eligio un estado en bodega</label>'));exit;
			}

            date_default_timezone_set('America/Bogota');
			$transaction = Yii::$app->db->beginTransaction();
            $DetalleTransaccion = new DetalleTransaccion();
            $DetalleTransaccion->fecha_transaccion = $data['fecha_transaccion']?$data['fecha_transaccion']:date('Y-m-d H:i:s');
            $DetalleTransaccion->id_tipo_transaccion =  0;
            $DetalleTransaccion->observacion_transaccion = 'Cambio estado Operativo Activo';
            $DetalleTransaccion->responsable_id = (string)Yii::$app->user->id;
			$DetalleTransaccion->id_estado_control_activos = Yii::$app->request->post('id_estado_activo');
			$DetalleTransaccion->fecha_probable_entrega = Yii::$app->request->post('fecha_probable_entrega');
			$DetalleTransaccion->condicion_operacion = Yii::$app->request->post('condicion_operacion');
            if(!$DetalleTransaccion->save()){
                Yii::error("No se pudo crear el DetalleTransaccion: " . print_r($DetalleTransaccion->getErrors(), true), "error", "application.controller.ParametrosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo realizar guardar el detalle de la transaccion '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
            }

			DetalleTransaccion::updateAll(['codigo_doc' => $DetalleTransaccion->id_detalle_transaccion], 'id_detalle_transaccion = '.$DetalleTransaccion->id_detalle_transaccion);

            $ContenidoTransaccion = new ContenidoTransaccion();
            $ContenidoTransaccion->activo_id = Yii::$app->request->post('idactivo');
            $ContenidoTransaccion->id_detalle_transaccion = $DetalleTransaccion->id_detalle_transaccion;
            $ContenidoTransaccion->id_tipo_transaccion = (int)$data['id_tipo_transaccion'];
            $ContenidoTransaccion->orden_trabajo_id = Yii::$app->request->post('nro_ot');
            $ContenidoTransaccion->alistamiento_id = Yii::$app->request->post('nro_novedad');
            if(!$ContenidoTransaccion->save()){
                Yii::error("No se pudo crear el ContenidoTransaccion: " . print_r($ContenidoTransaccion->getErrors(), true), "error", "application.controller.ParametrosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transaccion '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
            }

			$transaction->commit();
			echo json_encode(array('success' => 1, 'msg' => '<label>Se realizó correctamente el cambio de estado para el activo '.Yii::$app->request->post('noactivo').'</label>'));exit;
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar ordenes pendientes de una activo dado
     */
	public function actionConsultaots(){
		try {
			// echo "<pre>";print_r(Yii::$app->request->post('id_activo'));die;
			if(Yii::$app->request->post('id_activo')){
				return json_encode((new Consultas)->lista_general_ordenes_trabajo(Yii::$app->request->post('id_activo')));
			}
			return null;
			
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

    /**
     * Metodo para consultar novedades de una activo dado
     */
	public function actionConsultanov(){
		try {
			// echo "<pre>";print_r(Yii::$app->request->post('id_activo'));die;
			if(Yii::$app->request->post('id_activo')){
				
				$nov = Alistamiento::find()
					->where('alistamiento.id_activo=:id_activo AND activate=:activate',[':id_activo'=>Yii::$app->request->post('id_activo'), ':activate' => 1])
				->all();
				// echo "<pre>";print_r($nov);
				$array = [];
				foreach($nov AS $key => $data){
					// echo "<pre>$key ";print_r($data);
					$tareas = Tarea::find()
						->distinct()
						->select('tarea.id_tarea, tarea.id_tarea_politica')
						->where('tarea.id_alistamiento=:id_alistamiento AND activate=:activate',[':id_alistamiento'=>$data->id_alistamiento, ':activate' => 1])
					->all();
					$array_tareas = [];
					foreach($tareas AS $keytar => $datatar){
						$array_tareas[$datatar->id_tarea] = $datatar->tareaPolitica->tareaTeorica->complemento.' ('.$datatar->tareaPolitica->tareaTeorica->id_tarea_teorica.')';
					}

					$estado = null;
					if($data->solucionada){
						$estado = 'solucionada';
					}else{
						if($data->descartada){
							$estado = 'descartada';
						}else{
							if($tareas){
								$estado = 'gestionada';
							}else{
								$estado = 'sin gestionar';
							}
						}
					}

					$array[$data->id_alistamiento] = [
						'id_alistamiento' => $data->id_alistamiento,
						'estado' => $estado,
						'novedad' => $data->novedad,
						'tareas' => $array_tareas,
					];
				}

				return json_encode($array);
			}
			return null;
			
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
		}
	}

	public function actionDetalletarea(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post('id_tarea')){
				$array = [];
				$array['tarea'] = (new Consultas)->detalleTarea(Yii::$app->request->post('id_tarea'));	
				$array['var_activo_mayor'] = (new Consultas)->variablesVehiculosEmpresa(null, null, Yii::$app->request->post('id_activo_mayor'))[Yii::$app->request->post('id_activo_mayor')];

				return json_encode(array('success' => 1, 'msg' => $array));
			}else{
				return json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
			}		
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionEdiciontarea($datos_tarea = null, $transaction = null, $nro_novedad=null){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post('movimiento') || $datos_tarea){
                // echo "\n<pre>actionCierretarea-MOVIMIENTO= ";print_r(Yii::$app->request->post());
                // echo "\n<pre>actionCierretarea-DATOS_TAREA= ";print_r($datos_tarea);
                // echo "\n<pre>nro_novedad ";print_r($nro_novedad);
				// die;
 
				if(!$datos_tarea){
					$transaction = Yii::$app->db->beginTransaction();
				}

				// Movimiento activo con documento transaccion
				if($datos_tarea){
					$array_data = [
						'proceso' => $datos_tarea->proceso,
						'bloque' => $datos_tarea->bloque,
						'id_orden_trabajo' => $datos_tarea->id_orden,
						'idtarea' => $datos_tarea->idtarea,
						'fecha_inicio' => $datos_tarea->fecha_inicio,
						'fecha_final' => $datos_tarea->fecha_final,
						'id_variable' => $datos_tarea->id_variable_control,
						'valor_variable' => str_replace(',', '', $datos_tarea->valor_variable),
						'array_empleados' => $datos_tarea->array_empleados,
						'array_partes' => $datos_tarea->array_partes,
						'array_herramientas' => $datos_tarea->array_herramientas,
						'array_complementaria' => $datos_tarea->array_complementaria,
						'array_monitoreo' => $datos_tarea->array_monitoreo,
					];
					// echo "<pre>array_data = ";print_r($array_data);die;

					$id_orden = $datos_tarea->id_orden;
					$tarea_id = $datos_tarea->idtarea;
					$movimiento = json_decode(json_encode($datos_tarea->movimiento), true);
					$fecha_inicio = $datos_tarea->fecha_inicio;
					$fecha_final = $datos_tarea->fecha_final;
					$id_variable_control = $datos_tarea->id_variable_control;
					$valor_variable = $datos_tarea->valor_variable;

                    // if(isset($datos_tarea->motivo))
					   // $motivo = $datos_tarea->motivo;
					// $datos_envio = $datos_tarea->datos_envio;					
					// $presion = $datos_tarea->presion;
					// $profundidadInt = $datos_tarea->profundidadInt;
					// $profundidadCen = $datos_tarea->profundidadCen;
					// $profundidadExt = $datos_tarea->profundidadExt;					
					// $id_causa_basica = $datos_tarea->causabasica;
				}

				// Movimiento activo sin documento transaccion
				if(Yii::$app->request->post('movimiento')){
					$array_data = Yii::$app->request->post();
					$id_orden = Yii::$app->request->post('id_orden');
					$tarea_id = Yii::$app->request->post('idtarea');
					$movimiento = json_decode(Yii::$app->request->post('movimiento'), true);
					$fecha_inicio = Yii::$app->request->post('fecha_inicio');
					$fecha_final = Yii::$app->request->post('fecha_final');
					$id_variable_control = Yii::$app->request->post('id_variable_control');;
					$valor_variable = Yii::$app->request->post('valor_variable');
					
                    // if(Yii::$app->request->post('motivo'))
					   // $motivo = Yii::$app->request->post('motivo');
					// $datos_envio = Yii::$app->request->post('datos_envio');					
					// $presion = Yii::$app->request->post('presion');
					// $profundidadInt = Yii::$app->request->post('profundidadInt');
					// $profundidadCen = Yii::$app->request->post('profundidadCen');
					// $profundidadExt = Yii::$app->request->post('profundidadExt');					
					// $id_causa_basica = Yii::$app->request->post('causabasica');
				}

				// Edicion tarea incluida en el movimiento
				$objetos = new VehiculoController($param1 = null, $param2 = null);
				$ot = json_decode($objetos->actionGuardarinformacionot($array_data, $transaction));
				if(isset($ot->success) && $ot->success == 0){
					Yii::error("No se pudo editar la tarea incluida en el movimiento ".$ot->msg, "error", "application.controller.ControlactivosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo realizar el movimiento del activo '.$activo->codigo.'<br><span class="text-danger">Error al editar la ot. '.$ot->msg.'</span></label>'));exit;
				}

                // Consulta bodega origen
                $bodega_origen = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $movimiento['id_origen'], "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->One();

                // Se inactiva registros de bodegas anteriores
				BodegaActivo::updateAll(['activate' => 0], 'id_activo = '.$movimiento['id_activo']);

                $activo = Activo::find()
                    ->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => $movimiento['id_activo'], "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->One();

                $msg ='<label>Se realizó movimiento correctamente</label>';

				if($movimiento['id_destino'] || $movimiento['id_bodega_destino']){
					$id_destino = $movimiento['id_destino']?$movimiento['id_destino']:$movimiento['id_bodega_destino'];
					$id_estructura_arbol_activo = EstructuraArbol::find()
						->innerJoin('bodega','estructura_arbol.id_estructura_arbol = bodega.id_estructura_arbol AND estructura_arbol.id_arbol = bodega.id_arbol')
						// ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $activo->id_estructura_arbol])
						->where("id_bodega=:id_bodega", ["id_bodega" => $id_destino])
					->One();
					// $id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];
					$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_arbol'];
				}else{
					$id_estructura_arbol_activo = EstructuraArbol::find()
						->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $activo->id_estructura_arbol])
					->One();
					$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];
				}

				// Se crea nueva ubicacion
				$model = new BodegaActivo();
				$model->id_activo = $activo->id_activo;
				$model->codigo = $activo->codigo;
				$model->placa = $activo->placa;
				$model->id_bodega = str_replace('P','',$movimiento['id_destino']);
				$model->id_ubicacion = isset($movimiento['id_ubicacion'])?$movimiento['id_ubicacion']:null;
				$model->posicion_absoluta = isset($movimiento['id_nodo_destino'])?$movimiento['id_nodo_destino']:null;
				$model->usuario_id = Yii::$app->user->id;
				$model->fecha_creacion = date('Y-m-d H:i:s');
				$model->activate = 1;
				$model->nro_orden_trabajo = $id_orden;
				$model->id_tarea = $tarea_id;
				
				$model->nro_novedad = $nro_novedad;
				
                $model->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));
				// $model->presion_actual = $presion;
				// $model->profundidad_interna = $profundidadInt;
				// $model->profundidad_central = $profundidadCen;
				// $model->profundidad_externa = $profundidadExt;
				// $model->observacion = isset($motivo)?$motivo:null;
				if(!$model->save()){
					Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ControlactivosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo realizar el movimiento del activo '.$activo->codigo));exit;
				}

                // Obtener id_estructura_arbol del nuevo nodo padre
                $nodo_destino = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_bodega=:id_bodega", ["id_bodega" => $movimiento['id_destino'], "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->One();

                // Se actualiza nuevo padre del activo movido
                if($nodo_destino['attributes']['id_arbol'] == 1){
					if($movimiento['zona_origen'] == 'posicion' && $movimiento['zona_destino'] == 'posicion'){
						// Se actualiza arbol de activos
						EstructuraArbol::updateAll(['id_estructura_activo' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);

						// Se actualiza arbol de bodegas
						EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);
					}else{
						// Se actualiza arbol de activos
						EstructuraArbol::updateAll(['id_estructura_activo' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);

						// Se actualiza arbol de bodegas
						$nodo_raiz_bodega = EstructuraArbol::find()
							->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", ["id_arbol" => 2, "estructura_arbol_padre_id" => 0])
						->One();
						EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_raiz_bodega['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);
					}
				}else{
                    // Se actualiza arbol de bodegas
                    EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);

                    // Se actualiza arbol de activos
                    $nodo_raiz_bodega = EstructuraArbol::find()
                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", ["id_arbol" => 1, "estructura_arbol_padre_id" => 0])
                    ->One();
                    EstructuraArbol::updateAll(['id_estructura_activo' => $nodo_raiz_bodega['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo->id_estructura_arbol);
                }

				// die("finaliza cambio estado tarea");

				if(!$datos_tarea){
					// Guardar información historial movimientos activo
					$id_accion = Tarea::findOne(['id_tarea' => $tarea_id])->tareaPolitica->tareaTeorica->id_accion;
					$criterio_calculo = CriterioCalculo::find()
						->Where('id_accion2=:id_accion2',[':id_accion2' => $id_accion])
					->All();
					// echo "<pre>";print_r($criterio_calculo);
					if(!$criterio_calculo){
						$msg = $msg.' <br/><label class="text-warning"><small>No esta definido los criterios de cálculo.</small></label>';
						// $transaction->commit();
						// return json_encode(array('success' => 2, 'msg' => ));exit();
					} else {
						foreach($criterio_calculo AS $datacriterio){
							$parametros = [
								'aux_lista_activos' => $activo->id_activo,
								'aux_fecha_inicio' => '2001-01-01',
								'aux_fecha_final' => '3050-12-31',
								'aux_criterio_calculo' => $datacriterio->id_criterio_calculo,
							];
							// echo "<pre>";print_r($parametros);die;
							(new consultas)->ConsultaTransaccionesBodegas($parametros);
						}
					}

					$transaction->commit();
					return json_encode(array('success' => 1, 'msg' => $msg));
				}else{
					return $tarea_id;
				}
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }        
    }

    /**
     * Metodo para definir los campos de los documentos
     */
    public function actionFormatos(){
        try {
            date_default_timezone_set('America/Bogota');
            Yii::$app->response->format = Response::FORMAT_JSON;
            // echo "<pre>";print_r(Yii::$app->request->post()); die;

            $array_bodega_origen = [];
            foreach (Yii::$app->request->post('bo') as $key => $value) {
                $array_bodega_origen[] = $value;
            }

            $array_bodega_destino = [];
            foreach (Yii::$app->request->post('bd') as $key => $value) {
                $array_bodega_destino[] = $value;
            }

			// Consultar documento soporte 
			$id_tipo_transaccion = null;
            if(Yii::$app->request->post('d')){
                foreach (Yii::$app->request->post('d') as $key => $value) {
                    if(is_array($value)){ // Validar si el orden del flujo se salta
                        foreach ($value as $id => $valores) {
                            if($id == 'id_tipo_transaccion'){
                                // echo "<pre>";print_r($valores);
								$id_tipo_transaccion = $valores;
                            }
                        }
                    }
                }
            }

			$id_bodega1 =  Yii::$app->request->post('bo')['id'];
			$id_bodega2 = Yii::$app->request->post('bd')['id'];

			// Si el movimiento se hace desde el activo a una bodega
			if(Yii::$app->request->post('zonas')['zo'] == 'posicion'){
				$id_bodega1 = Bodega::find()
					->innerJoin('activo','activo.id_estructura_arbol = bodega.id_estructura_arbol')
					->Where('activo.id_activo=:id_activo',[':id_activo' => Yii::$app->request->post('id_v')])
				->One()['id_bodega'];
			}
			// Si el movimiento se hace desde el bodega a un activo
			if(Yii::$app->request->post('zonas')['zd'] == 'posicion'){
				$id_bodega2 = Bodega::find()
					->innerJoin('activo','activo.id_estructura_arbol = bodega.id_estructura_arbol')
					->Where('activo.id_activo=:id_activo',[':id_activo' => Yii::$app->request->post('id_v')])
				->One()['id_bodega'];
			}

			$documentoSoporte = BodegaTipoTransaccion::find()
				->select('id_empleado, id_tipo_transaccion, documento_soporte')
				->where("id_tipo_transaccion=:id_tipo_transaccion AND activate=:activate AND id_bodega1=:id_bodega1 AND id_bodega2=:id_bodega2", 
				[
					":id_tipo_transaccion" => $id_tipo_transaccion, 
					":activate" => 1, 
					":id_bodega1" => $id_bodega1, 
					":id_bodega2" => $id_bodega2 
				])
			->One();
			 // echo "<pre>";print_r($documentoSoporte->documento_soporte); // die;

            $estadocontrolactivos = EstadoControlActivos::find()
                ->andWhere(['estado_control_activos.uso' => 2])	// Se toman solo los estados de uso(2) que es tarea
                ->andWhere(['estado_control_activos.activate' => 1])
                ->orderBy('estado_control_activos.nombre')
            ->all();
            $array_estadocontrolactivos = [];
            foreach ($estadocontrolactivos as $key => $value) {
                $array_estadocontrolactivos[$value['id_estado_control_activos']] = [
                    'value_opcion' => $value['id_estado_control_activos'], 
                    'texto_opcion' => $value['nombre']
                ];
            }

            $empleado = Empleado::find()
                ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
                // ->andWhere(['empleado_cargo.id_cargo' => 28])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                ->orderBy('empleado.nombre, empleado.apellido')
            ->all();
            $array_empleados = [];
            foreach ($empleado as $key => $value) {
                $array_empleados[] = [
                    'value_opcion' => $value['attributes']['id_empleado'], 
                    'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
                ];
            }

             $array_campos = [];

            /*******************************REQUISICIÓN DE PRODUCTOS O SERVICIOS************************************/
			$data = $array_campos[] = $this->requisicion(Yii::$app->request->post('a'), $array_empleados, $documentoSoporte->documento_soporte);
            foreach ($data as $key => $value) {
                $array_campos[$key] = $value;
            }

            /*******************************DOCUMENTO SALIDA DE ALMACEN*********************************************/
            // $data = $this->salida_almacen($array_bodega_origen, $lista_calidad_repuesto, Yii::$app->request->post('a'), $array_proveedor, $array_sistema_medida, $array_empleados, $array_zona_maquina);
            $data = $this->salida_almacen($array_bodega_origen, $array_bodega_destino, $array_estadocontrolactivos, Yii::$app->request->post('a'), $array_empleados, $documentoSoporte->documento_soporte);
			foreach ($data as $key => $value) {
                $array_campos[$key] = $value;
            }

            /*******************************DOCUMENTO ENTRADA DE ALMACEN*********************************************/
            // $data = $this->entrada_almacen($array_bodega_origen, $array_bodega_destino, $lista_calidad_repuesto, Yii::$app->request->post('a'), $array_proveedor, $array_sistema_medida, $array_empleados, $array_lista_localidades, $array_marcas);
            $data = $this->entrada_almacen($array_bodega_origen, $array_bodega_destino, $array_estadocontrolactivos, Yii::$app->request->post('a'), $array_empleados, $documentoSoporte->documento_soporte);
			foreach ($data as $key => $value) {
                $array_campos[$key] = $value;
            }

            if(Yii::$app->request->post('d')){
                $array_data = [];$i=0;
                foreach (Yii::$app->request->post('d') as $key => $value) {
                    if(is_array($value)){ // Validar si el orden del flujo se salta
                        foreach ($value as $id => $valores) {
                            $array_data[$i][$id] = $valores;
                            if($id == 'id_tipo_transaccion' && isset($array_campos[$valores])){
                                $array_data[$i]['campos'] = $array_campos[$valores];
                            }
                        }
                        $i++;
                    }
                }

                return $this->renderAjax('formato_movimientos', [
                    'array_documentos' => $array_data,
                ]);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

	public function requisicion($data_activo, $array_empleados, $documentoSoporte = null){
	   try {
		   $array_campos = [];
            $array_conceptos = [];
            foreach (Yii::$app->params['conceptos_entrada']['conceptos'] as $key => $value) {
                $array_conceptos[(int)$value] = [
                    'value_opcion' => (int)$value, 
                    'texto_opcion' => Yii::$app->params['concepto_movimiento']['ACTIVO'][$value]
                ];
            }

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => null, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Solicitud', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'),
					'endDate' => date('Y-m-d'),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Remitente', 
                    'nombre_campo' => 'creador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[11] = $campos;

            // Campos body
            if(is_array($data_activo)){
                foreach ($data_activo as $key => $value) {
                    $campos = [	
                        [
                            'texto_campo' => 'Activo', 
                            'nombre_campo' => 'activo', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['nomactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Nro orden trabajo', 
                            'nombre_campo' => 'nro_ot', 
                            // 'tipo_campo_campo' => 'select',
                            'tipo_campo_campo' => 'field',
                            'obligatorio_campo' => 0,
                            'valor_campo' => null, 
                            'texto_ayuda_campo' => '',
                            'modal' => 'S',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                            // 'opciones' => $lista_ordenes,
                            'placeholder' => '',
                        ],
                        [
                            'texto_campo' => 'Motivo', 
                            'nombre_campo' => 'motivo_salida',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 1,
                            'valor_campo' => (int)Yii::$app->params['conceptos_entrada']['defecto'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                            'opciones' => $array_conceptos,
                        ],
                        [
                            'tipo_campo_campo' => 'vacio',
                            'cell_bootstrap_campo' => 12,
                            'salto_campo' => 'N',
                        ],
                        // campos ocultos
                        [
                            'texto_campo' => 'Id Activo', 
                            'nombre_campo' => 'id_activo',
                            'tipo_campo_campo' => 'hidden',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['idactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                        ],

                    ];	
                    $array_campos[11] = array_merge($array_campos[11], $campos);
                }
            }

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'Observaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
                ],
                [
                    'texto_campo' => 'Nombre Conductor Transportador', 
                    'nombre_campo' => 'transportador',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'placeholder' => '',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Conductor Transportador', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Destinatario', 
                    'nombre_campo' => 'persona_destinatario',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
                ],
                // campos ocultos
                [
                    'texto_campo' => 'Id Bodega Origen', 
                    'nombre_campo' => 'id_bodega_origen',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_origen[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Id Bodega Destino', 
                    'nombre_campo' => 'id_bodega_destino',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_destino[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[11] = array_merge($array_campos[11], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

    public function entrada_almacen($array_bodega_origen, $array_bodega_destino, $array_estadocontrolactivos, $data_activo, $array_empleados, $documentoSoporte = null){
		try {
            $array_campos = [];

            $array_conceptos = [];
			$data_motivo_transaccion = MotivoTransaccion::find()
				->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [ ":uso" => 1, ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_motivo_transaccion AS $dataMotivo){
				$array_conceptos[$dataMotivo->id_motivo_transaccion] = [
					'value_opcion' => $dataMotivo->id_motivo_transaccion, 
					'texto_opcion' => $dataMotivo->nombre
				];
			}

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],			
                [
                    'texto_campo' => 'Fecha Entrada', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'),
					'endDate' => date('Y-m-d'),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Entrada Almacen', 
                    'nombre_campo' => 'creador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Bodega/Ubicación Origen', 
                    'nombre_campo' => 'bodega_origen',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_origen[1], 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Bodega/Ubicación Destino', 
                    'nombre_campo' => 'bodega_ubicacion',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_destino[1], 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[5] = $campos;


            // Campos body
            if(is_array($data_activo)){
                foreach ($data_activo as $key => $value) {
                    $campos = [	
                        [
                            'texto_campo' => 'Activo', 
                            'nombre_campo' => 'activo', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['nomactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Estado Activo', 
                            'nombre_campo' => 'estado_activo',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 0,
                            'valor_campo' => null, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                            'opciones' => $array_estadocontrolactivos,
                        ],
                        [
                            'texto_campo' => 'Nro orden trabajo', 
                            'nombre_campo' => 'nro_ot', 
                            // 'tipo_campo_campo' => 'select',
                            'tipo_campo_campo' => 'field',
                            'obligatorio_campo' => 0,
                            'valor_campo' => null, 
                            'texto_ayuda_campo' => '',
                            'modal' => 'S',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'S',
                            // 'opciones' => $lista_ordenes,
                            'placeholder' => '',
                        ],
                        [
                            'texto_campo' => 'FECHA VALOR ACTUAL', 
                            'nombre_campo' => 'fecha_valor_actual', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => explode(' ', $activo->fecha_valor_actual)[0], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'VALOR ACTUAL', 
                            'nombre_campo' => 'valor_actual', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $activo->valor_actual, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'CALIDAD DE REPUESTO', 
                            'nombre_campo' => 'calidad_repuesto', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $calidad_repuesto->nombre, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Motivo', 
                            'nombre_campo' => 'motivo_salida',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 1,
                            'valor_campo' => (int)Yii::$app->params['conceptos_entrada']['defecto'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'S',
                            'opciones' => $array_conceptos,
                        ],
                        // [
                            // 'tipo_campo_campo' => 'vacio',
                            // 'cell_bootstrap_campo' => 12,
                            // 'salto_campo' => 'S',
                        // ],
                        // campos ocultos
                        [
                            'texto_campo' => 'Id Activo', 
                            'nombre_campo' => 'id_activo',
                            'tipo_campo_campo' => 'hidden',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['idactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                        ],

                    ];
                    $array_campos[5] = array_merge($array_campos[5], $campos);
                }
            }


            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'Observaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
                ],
                [
                    'texto_campo' => 'Nombre Conductor Transportador', 
                    'nombre_campo' => 'transportador',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'placeholder' => '',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Conductor Transportador', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Ingresa Producto', 
                    'nombre_campo' => 'persona_ingresa_producto',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
                ],
                // campos ocultos
                [
                    'texto_campo' => 'Id Bodega Origen', 
                    'nombre_campo' => 'id_bodega_origen',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_origen[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Id Bodega Destino', 
                    'nombre_campo' => 'id_bodega_destino',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_destino[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[5] = array_merge($array_campos[5], $campos);

            return $array_campos;
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

	public function salida_almacen($array_bodega_origen, $array_bodega_destino, $array_estadocontrolactivos, $data_activo, $array_empleados, $documentoSoporte = null){
        try {
            $array_campos = [];

            $array_motivo = [];
			$data_motivo_transaccion = MotivoTransaccion::find()
				->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [ ":uso" => 1, ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_motivo_transaccion AS $dataMotivo){
				$array_motivo[$dataMotivo->id_motivo_transaccion] = [
					'value_opcion' => $dataMotivo->id_motivo_transaccion, 
					'texto_opcion' => $dataMotivo->nombre
				];
			}

            $campos = [];
            // Campos header
            $campos = [
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Salida', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
					'endDate' => date('Y-m-d'),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Crea Salida', 
                    'nombre_campo' => 'creador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Origen', 
                    'nombre_campo' => 'ubicacion_origen', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_origen[1],
                    'texto_ayuda_campo' => null,
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Destino', 
                    'nombre_campo' => 'ubicacion_destino', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_destino[1],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[6] = $campos;

            // Campos body
            if(is_array($data_activo)){
				$array_documento_soporte = [];
				$data_documento_soporte = [];
				$data_soporte_ot = [];
				$data_soporte_novedad = [];
				switch ($documentoSoporte){
					case "ot":
						$data_documento_soporte = [
							'texto_campo' => Yii::$app->params['documento_soporte_transaccion'][$documentoSoporte], 
							'nombre_campo' => 'nro_ot', 
							// 'tipo_campo_campo' => 'select',
							'tipo_campo_campo' => 'field',
							'obligatorio_campo' => 1,
							'valor_campo' => null, 
							'texto_ayuda_campo' => '',
							'modal' => 'S',
							'cell_bootstrap_campo' => 3,
							'salto_campo' => 'N',
							// 'opciones' => $lista_ordenes,
							'placeholder' => '',
						];
						break;
					case "novedad":
						$data_documento_soporte = [
							'texto_campo' => Yii::$app->params['documento_soporte_transaccion'][$documentoSoporte], 
							'nombre_campo' => 'nro_novedad', 
							// 'tipo_campo_campo' => 'select',
							'tipo_campo_campo' => 'field',
							'obligatorio_campo' => 1,
							'valor_campo' => null, 
							'texto_ayuda_campo' => '',
							'modal' => 'S',
							'cell_bootstrap_campo' => 3,
							'salto_campo' => 'N',
							// 'opciones' => $lista_ordenes,
							'placeholder' => '',
						];
						break;
					case "Ninguno":
						$data_documento_soporte = [
                            'tipo_campo_campo' => 'vacio',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
						];
						break;
					default:
						$array_docsopor = [];
						foreach(explode(';', $documentoSoporte) AS $key => $doc){
							// echo " \n doc ";print_r($doc);
							if($doc == 'ot'){
								$data_soporte_ot = [
									'texto_campo' => Yii::$app->params['documento_soporte_transaccion'][$doc],
									'nombre_campo' => 'nro_ot', 
									// 'tipo_campo_campo' => 'select',
									'tipo_campo_campo' => 'field',
									'obligatorio_campo' => 1,
									'valor_campo' => null, 
									'texto_ayuda_campo' => '',
									'modal' => 'S',
									'cell_bootstrap_campo' => 3,
									'salto_campo' => 'N',
									// 'opciones' => $lista_ordenes,
									'placeholder' => '',
									'id_dependencia' => $doc,
								];
							}

							if($doc == 'novedad'){
								$data_soporte_novedad = [
									'texto_campo' => Yii::$app->params['documento_soporte_transaccion'][$doc], 
									'nombre_campo' => 'nro_novedad', 
									// 'tipo_campo_campo' => 'select',
									'tipo_campo_campo' => 'field',
									'obligatorio_campo' => 1,
									'valor_campo' => null,
									'texto_ayuda_campo' => '',
									'modal' => 'S',
									'cell_bootstrap_campo' => 3,
									'salto_campo' => 'N',
									// 'opciones' => $lista_ordenes,
									'placeholder' => '',
									'id_dependencia' => $doc,
								];
							}

							$array_docsopor[] = [
								'value_opcion' => $doc,
								'texto_opcion' => Yii::$app->params['documento_soporte_transaccion'][$doc],
							];
						}

						// Se obtiene la lista de solo los documentos seleccionados en la parametrizacion (La lista original puede tener mas que los parametrizados)
						$array_documento_soporte = [
							'texto_campo' => 'documento Soporte', 
							'nombre_campo' => 'documento_soporte',
							'tipo_campo_campo' => 'select',
							'obligatorio_campo' => 1,
							'valor_campo' => null, 
							'texto_ayuda_campo' => '',
							'cell_bootstrap_campo' => 3,
							'salto_campo' => 'N',
							'opciones' => $array_docsopor,
							'padre' => 'S',// Existe campos que dependen de este
						];
				}

                foreach ($data_activo as $key => $value) {
					$activo = Activo::findOne($value['idactivo']);
					$calidad_repuesto = CalidadRepuesto::findOne($activo->id_calidad_repuesto);
                    $campos = [
                        [
                            'texto_campo' => 'Activo', 
                            'nombre_campo' => 'activo', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['nomactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 3,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Fecha Valor Actual', 
                            'nombre_campo' => 'fecha_valor_actual', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => explode(' ', $activo->fecha_valor_actual)[0], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 2,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Valor Actual', 
                            'nombre_campo' => 'valor_actual', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $activo->valor_actual, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 2,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Calidad De Repuesto', 
                            'nombre_campo' => 'calidad_repuesto', 
                            'tipo_campo_campo' => 'label',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $calidad_repuesto->nombre, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 5,
                            'salto_campo' => 'N',
                        ],
                        [
                            'texto_campo' => 'Motivo', 
                            'nombre_campo' => 'motivo_salida',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 1,
                            'valor_campo' => (int)Yii::$app->params['conceptos_salida']['defecto'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 5,
                            'salto_campo' => 'N',
                            'opciones' => $array_motivo,
							
                        ],
						[
							'texto_campo' => 'Fecha Probable Entrega', 
							'nombre_campo' => 'fecha_probable_entrega', 
							'tipo_campo_campo' => 'date',
							'obligatorio_campo' => 0,
							'valor_campo' => null,
							'endDate' => null,
							'texto_ayuda_campo' => '',
							'cell_bootstrap_campo' => 3,
							'salto_campo' => 'N',
						],
                        [
                            'texto_campo' => 'Condición Operación', 
                            'nombre_campo' => 'condicion_operacion',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 0,
                            'valor_campo' => (string)Yii::$app->params['condiciones_operacion']['defecto'],
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 4,
                            'salto_campo' => 'N',
                            'opciones' => Yii::$app->params['condiciones_operacion']['condiciones'],
                        ],
						
                        [
                            'texto_campo' => 'Estado Activo', 
                            'nombre_campo' => 'estado_activo',
                            'tipo_campo_campo' => 'select',
                            'obligatorio_campo' => 1,
                            'valor_campo' => null, 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                            'opciones' => $array_estadocontrolactivos,
                        ],
						$array_documento_soporte,
                        $data_documento_soporte,
						$data_soporte_ot,
						$data_soporte_novedad,
						[
                            'tipo_campo_campo' => 'vacio',
                            'cell_bootstrap_campo' => 12,
                            'salto_campo' => 'S',
						],


                        // campos ocultos
                        [
                            'texto_campo' => 'Id Activo', 
                            'nombre_campo' => 'id_activo',
                            'tipo_campo_campo' => 'hidden',
                            'obligatorio_campo' => 0,
                            'valor_campo' => $value['idactivo'], 
                            'texto_ayuda_campo' => '',
                            'cell_bootstrap_campo' => 6,
                            'salto_campo' => 'N',
                        ],
                    ];
					$campos = array_filter($campos);
// echo "<pre>campos ";print_r($campos);
                    $array_campos[6] = array_merge($array_campos[6], $campos);
                }
            }

            // Campos footer
            $campos = [
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'Observaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 0,
                    'valor_campo' => null, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Entrega', 
                    'nombre_campo' => 'persona_entrega',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Persona Entrega', 
                    'nombre_campo' => 'firma_entrega',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                // campos ocultos
                [
                    'texto_campo' => 'Id Bodega Origen', 
                    'nombre_campo' => 'id_bodega_origen',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_origen[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Id Bodega Destino', 
                    'nombre_campo' => 'id_bodega_destino',
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => $array_bodega_destino[0],
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Id transaccion',
                    'nombre_campo' => 'id_transaccion', 
                    'tipo_campo_campo' => 'hidden',
                    'obligatorio_campo' => 0,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
            ];
            $array_campos[6] = array_merge($array_campos[6], $campos);

            return $array_campos;
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

    public function actionCrear_documento_transaccion($array_movimiento = null){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>array_movimiento : ";print_r($array_movimiento);
            // echo "<pre>post : ";print_r(Yii::$app->request->post()); // die;
			// Yii::error("campo novedad / ot : " . print_r(Yii::$app->request->post(), true), "error", "application.controller.ControlactivosController");

			if(!$array_movimiento){
				$array_movimiento = Yii::$app->request->post();
			}

            if ($array_movimiento) {
                // consultar que el origen del movimiento sea un activo.
                // Si lo es debe ingresar una orden de trabajo
                $origen = Bodega::find()
                    ->where("id_bodega=:id_bodega AND id_empresa=:id_empresa AND id_arbol=:id_arbol", ["id_bodega" =>$array_movimiento['id_bodega_origen'], "id_empresa" => Yii::$app->user->identity->id_empresa, "id_arbol" => 1])
                ->One();
                if($origen && !$array_movimiento['nro_ot-hide']){
                    echo json_encode(array('success' => 0, 'msg' => 'El campo nro de orden de trabajo es obligatorio'));exit;
                }

                if(!$array_movimiento['fecha_transaccion']){
                    echo json_encode(array('success' => 0, 'msg' => 'El campo fecha salida es obligatorio'));exit;
                }

                $transaction = Yii::$app->db->beginTransaction();
				$tarea = null;
				if($array_movimiento['nro_ot-hide']){
					$tarea = $this->actionEdiciontarea(json_decode($array_movimiento['nro_ot-hide']), $transaction, $array_movimiento['nro_novedad']);
				}

                // Se generan documento de la transaccion realiza por el usuario
                $array_data = [
                    'id_bodega_destino' => $array_movimiento['id_bodega_destino'],
                    'id_bodega_origen' => $array_movimiento['id_bodega_origen'],
                    'transportador' => $array_movimiento['transportador'],
                    'fecha_transaccion' => $array_movimiento['fecha_transaccion'],
                    'fecha_inicio_garantia' => $array_movimiento['fecha_inicio_garantia'],
                    'fecha_fin_garantia' => $array_movimiento['fecha_fin_garantia'],
                    'id_tipo_transaccion' => $array_movimiento['id_tipo_transaccion'],
                    'Observaciones' => $array_movimiento['Observaciones'],
                    'id_proveedor' => $array_movimiento['id_proveedor'],
                    'persona_recibe' => $array_movimiento['persona_recibe'],
                    'revisa_aprueba' => $array_movimiento['revisa_aprueba'],
                    'persona_entrega' => $array_movimiento['persona_entrega'],
                    'id_activo' => $array_movimiento['id_activo'],
                    'cantidad' => $array_movimiento['cantidad'],
                    'consecutivo_almacen' => $array_movimiento['consecutivo_almacen'],
                    'descuento' => $array_movimiento['descuento'],
                    'impuesto_iva' => $array_movimiento['impuesto_iva'],
                    'marcado_fisico' => $array_movimiento['marcado_fisico'],
                    'motivo_salida' => $array_movimiento['motivo_salida'],
					'marca_remanofactura' => Activo::findOne($array_movimiento['id_activo'])->attributes['marca'],
                    'nro_ot' => $array_movimiento['nro_ot'],
                    'nro_novedad' => $array_movimiento['nro_novedad'],
					'tarea_id' => $tarea,
                    'id_parte' => $array_movimiento['id_parte'],
                    'causabasica' => $array_movimiento['causabasica'],
                    'precio_unitario' => $array_movimiento['precio_unitario'],
                    'producto_confiable' => null,
                    'id_proveedor' => $array_movimiento['id_proveedor'],
                    'impuesto_retefuente' => $array_movimiento['impuesto_retefuente'],
                    'impuesto_reteica' => $array_movimiento['impuesto_reteica'],
                    'lugar_procedencia' => $array_movimiento['lugar_procedencia'],
                    'valor_total' => $array_movimiento['valor_total'],
                    'direccion_jefatura' => $array_movimiento['direccion_jefatura'],
                    'zona_maquina' => $array_movimiento['zona_maquina'],
                    'fecha_caducidad_parte' => $array_movimiento['fecha_caducidad_parte'],
                    'nro_factura' => $array_movimiento['nro_factura'],
                    'nro_orden_compra' => $array_movimiento['nro_orden_compra'],
                    'garantia' => $array_movimiento['garantia'],
					'id_calidad_repuesto' => Activo::findOne($array_movimiento['id_activo'])->attributes['id_calidad_repuesto'],
					'estado_activo' => $array_movimiento['calidad_repuesto'],
					'condicion_operacion' => $array_movimiento['condicion_operacion'],
					'fecha_probable_entrega' => $array_movimiento['fecha_probable_entrega'],
					'id_estado_control_activos' => $array_movimiento['estado_activo'],
                ];
                $id_documento = $this->generarDocumentoTransaccion($array_data, $transaction);

                // Se actualiza campo id_detalle transaccion
				if($tarea){
					BodegaActivo::updateAll(['id_detalle_transaccion' => $id_documento], 
					'id_activo = '.$array_movimiento['id_activo'].' AND id_bodega = '.$array_movimiento['id_bodega_destino'].' AND usuario_id = '.Yii::$app->user->id.' AND id_tarea = '.$tarea.' AND activate = 1');
				}else{
					BodegaActivo::updateAll(['id_detalle_transaccion' => $id_documento], 
					'id_activo = '.$array_movimiento['id_activo'].' AND id_bodega = '.$array_movimiento['id_bodega_destino'].' AND usuario_id = '.Yii::$app->user->id.' AND activate = 1');	
				}

               // consultar que el destino del movimiento sea una bodega. Para asociar al activo raiz taxonomia activo.
                $destino = Bodega::find()
                    ->where("id_bodega=:id_bodega AND id_empresa=:id_empresa AND id_arbol=:id_arbol", ["id_bodega" =>$array_movimiento['id_bodega_destino'], "id_empresa" => Yii::$app->user->identity->id_empresa, "id_arbol" => 2])
                ->One();
                if($destino){
                    // Se busca el id_estructura_arbol bodega del nodo origen(empresa activo)
                    $EstructuraArbolPadre = EstructuraArbol::find()
						->select('id_estructura_arbol')
                        ->where("estructura_arbol.id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", ["id_arbol" => 1, 'estructura_arbol_padre_id' => 0])
                    ->One();

                    // Se busca el id_estructura_arbol del activo
                    $EstructuraArbol = EstructuraArbol::find()
						->select('estructura_arbol.id_estructura_arbol')
						->innerJoin('activo', 'estructura_arbol.id_estructura_arbol = activo.id_estructura_arbol')
                        ->where("activo.id_activo=:id_activo", ["id_activo" => $array_movimiento['id_activo']])
                    ->One();
					if($EstructuraArbol){
						EstructuraArbol::updateAll(['id_estructura_activo' => $EstructuraArbolPadre->attributes['id_estructura_arbol']], 'id_estructura_arbol = '.$EstructuraArbol->attributes['id_estructura_arbol']);
					}
                }

                // consultar que el destino del movimiento sea un activo. Para asociar al activo raiz taxonomia activo.
				// Movimiento al bloque otros componentes de formulario transaccion
                $destino = Bodega::find()
                    ->where("id_bodega=:id_bodega AND id_empresa=:id_empresa AND id_arbol=:id_arbol", ["id_bodega" =>$array_movimiento['id_bodega_destino'], "id_empresa" => Yii::$app->user->identity->id_empresa, "id_arbol" => 1])
                ->One();
                if($destino){
                    // Se busca el id_estructura_arbol del activo
                    $EstructuraArbol = EstructuraArbol::find()
						->select('estructura_arbol.id_estructura_arbol')
						->innerJoin('activo', 'estructura_arbol.id_estructura_arbol = activo.id_estructura_arbol')
                        ->where("activo.id_activo=:id_activo", ["id_activo" => $array_movimiento['id_activo']])
                    ->One();
					if($EstructuraArbol){
						EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $destino->id_estructura_arbol], 'id_estructura_arbol = '.$EstructuraArbol->attributes['id_estructura_arbol']);
					}
				}

                // Se generan documentos automaticos apartir de la transaccion realiza por el usuario
                foreach (Yii::$app->params['tipo_transaccion_automatica'][$array_movimiento['id_tipo_transaccion']] as $key => $value) {
                    // Salida almacen
                    if($value == 6){
                        $array_data['nro_factura'] = null;
                        $array_data['nro_orden_compra'] = null;
                        $array_data['precio_unitario'] = null;
                        $array_data['impuesto_iva'] = null;
                        $array_data['impuesto_retefuente'] = null;
                        $array_data['impuesto_reteica'] = null;
                        $array_data['valor_total'] = null;
                        $array_data['descuento'] = null;
                        $array_data['garantia'] = null;
                        $array_data['fecha_caducidad_parte'] = null;
                        $array_data['lugar_procedencia'] = null;
                        $array_data['producto_confiable'] = null;
                        $array_data['transportador'] = null;
                    }
                    // Entrada almacen
                    if($value == 5){
                        $array_data['direccion_jefatura'] = null;
                        $array_data['fecha_inicio_garantia'] = null;
                        $array_data['fecha_fin_garantia'] = null;
                        $array_data['zona_maquina'] = null;
                        $array_data['marcado_fisico'] = null;
                        $array_data['fecha_caducidad_parte'] = null;
                        $array_data['consecutivo_almacen'] = null;
                        $array_data['persona_recibe'] = null;
                    }
                    $array_data['detalle_transaccion_padre_id'] = $id_documento;
					$array_data['id_tipo_transaccion'] = $value;
                    $this->generarDocumentoTransaccion($array_data, $transaction);
                }

				// Si no se envio orden de trabajo se registra el movimiento. Si se envio ot, éste se registra en el metodo del cierre de la tarea.
				if(!$array_movimiento['nro_ot']){
					$id_destino = $array_movimiento['id_bodega_destino'];

					// Consulta_registro activo
					$RegActivo = BodegaActivo::find()
						->where([
							'id_activo' =>  $array_movimiento['id_activo'],
							'activate' => 1,
						])
					->One();
					// Borrar registro que quede igual al editar el que se encuentre activo
					BodegaActivo::deleteAll('
						id_activo=:id_activo AND id_bodega=:id_bodega AND usuario_id=:usuario_id AND fecha_creacion=:fecha_creacion AND activate=:activate'
					, [
						':id_activo' => $RegActivo->id_activo,
						':id_bodega' => $RegActivo->id_bodega,
						':usuario_id' => $RegActivo->usuario_id,
						':fecha_creacion' => $RegActivo->fecha_creacion,
						':activate' => 0
					]);

					$fecha_actual = date('Y-m-d H:i:s');

					$existe = BodegaActivo::find()
						->where([
							'id_activo' =>  $array_movimiento['id_activo'],
							'id_bodega' =>  $id_destino,
							'activate' => 0,
							'usuario_id' => Yii::$app->user->id,
							'fecha_creacion' => $fecha_actual,
						])
					->count();
					if($existe == 0) {
						try {
							// Se inactiva ubicacion anteriores
							BodegaActivo::updateAll(['activate' => 0], 'id_activo = '.$array_movimiento['id_activo']);
						} catch (Exception $ba) {die('-');
							echo 'Excepción capturada : ',  $ba->getMessage(), "\n";
						}
					}

					$activo = Activo::find()
						->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" =>$array_movimiento['id_activo'], "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
					->One();

					$id_estructura_arbol_activo = EstructuraArbol::find()
						->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $activo->id_estructura_arbol])
					->One();
					$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];

					// print_r(implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo))));
					// die('---');
					// Se crea nueva ubicacion
					$model = new BodegaActivo();
					$model->id_activo = $activo->id_activo;
					$model->codigo = $activo->codigo;
					$model->placa = $activo->placa;
					$model->id_bodega = $id_destino;
					$model->id_ubicacion = ($array_movimiento['id_ubicacion'] != 'undefined')?$array_movimiento['id_ubicacion']:null;
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = $fecha_actual;
					$model->id_detalle_transaccion = isset($id_documento)?$id_documento:null;

					$model->nro_novedad = $array_movimiento['nro_novedad'];

					$model->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));
					$model->activate = 1;
					$model->observacion = 'Movimiento realizado de la bodega al activo elegido sin registrar OT';
					if(!$model->save()){
						Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ControlActivosController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo realizar el movimiento del activo '.$activo->codigo));exit;
					}
				}

				// Guardar información historial movimientos activo
				$id_accion = Tarea::findOne(['id_tarea' => $tarea])->tareaPolitica->tareaTeorica->id_accion;
				$criterio_calculo = CriterioCalculo::find()
					->Where('id_accion2=:id_accion2',[':id_accion2' => $id_accion])
				->All();
				// echo "<pre>";print_r($criterio_calculo);
				foreach($criterio_calculo AS $datacriterio){
					$parametros = [
						'aux_lista_activos' => $array_movimiento['id_activo'],
						'aux_fecha_inicio' => '2001-01-01',
						'aux_fecha_final' => '3050-12-31',
						'aux_criterio_calculo' => $datacriterio->id_criterio_calculo,
					];
					// echo "<pre>";print_r($parametros);die;
					(new consultas)->ConsultaTransaccionesBodegas($parametros);
				}

				// die("finaliza transaccion");
                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => '<label>Se realizó el movimiento correctamente</label>'));
			}
			return json_encode(array('success' => 0, 'msg' => '<label>No envió información del movimiento</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

    private function generarDocumentoTransaccion($data, &$transaction){
        try {
            date_default_timezone_set('America/Bogota');
			// echo "<pre>generarDocumentoTransaccion=";print_r($data);die;
			// echo "->id_tipo_transaccion: ".$data['id_tipo_transaccion'];

            $DetalleTransaccion = new DetalleTransaccion();
            $DetalleTransaccion->bodega_destino_id = $data['id_bodega_destino'];
            $DetalleTransaccion->bodega_origen_id = $data['id_bodega_origen'];
            $DetalleTransaccion->conductor_id = $data['transportador'];
            $DetalleTransaccion->fecha_transaccion = $data['fecha_transaccion'];
            $DetalleTransaccion->id_tipo_transaccion =  (int)$data['id_tipo_transaccion'];
            $DetalleTransaccion->observacion_transaccion = $data['Observaciones'];
            $DetalleTransaccion->proveedor_id = $data['id_proveedor'];
            $DetalleTransaccion->responsable_id = (string)Yii::$app->user->id;
            $DetalleTransaccion->ubicacion_destino_id = $data['direccion_jefatura'];
            // $DetalleTransaccion->ubicacion_id = Yii::$app->request->post('');
            // $DetalleTransaccion->ubicacion_origen_id = Yii::$app->request->post('');
            $DetalleTransaccion->codigo_doc = $data['nro_orden_compra'];
            $DetalleTransaccion->usuario_recibe_id = $data['persona_recibe'];
            $DetalleTransaccion->usuario_revisa_aprueba_id = $data['revisa_aprueba'];
            $DetalleTransaccion->empleado_entrega_id = $data['persona_entrega'];
            $DetalleTransaccion->detalle_transaccion_padre_id = isset($data['detalle_transaccion_padre_id'])?$data['detalle_transaccion_padre_id']:null;
            $DetalleTransaccion->id_estado_control_activos = Yii::$app->request->post('estado_activo');
            $DetalleTransaccion->condicion_operacion = $data['condicion_operacion'];
            $DetalleTransaccion->fecha_probable_entrega = $data['fecha_probable_entrega'];
            $DetalleTransaccion->id_estado_control_activos = $data['id_estado_control_activos'];
            // $DetalleTransaccion->vehiculo_id = Yii::$app->request->post('');
            $DetalleTransaccion->nro_factura = $data['nro_factura'];
            if(!$DetalleTransaccion->save()){
                Yii::error("No se pudo crear el DetalleTransaccion: " . print_r($DetalleTransaccion->getErrors(), true), "error", "application.controller.ControlActivosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo realizar guardar el detalle de la transaccion '.Yii::$app->request->post('id_tipo_transaccion')));exit;
            }

			DetalleTransaccion::updateAll(['codigo_doc' => $DetalleTransaccion->id_detalle_transaccion], 'id_detalle_transaccion = '.$DetalleTransaccion->id_detalle_transaccion);

            $ContenidoTransaccion = new ContenidoTransaccion();
            $ContenidoTransaccion->activo_id = $data['id_activo'];
            $ContenidoTransaccion->cantidad_id = $data['cantidad'];
            $ContenidoTransaccion->consecutivo_almacen = $data['consecutivo_almacen'];
            $ContenidoTransaccion->descuento = $data['descuento'];
            $ContenidoTransaccion->fecha_caducidad = $data['fecha_caducidad_parte'];
            $ContenidoTransaccion->id_detalle_transaccion = $DetalleTransaccion->id_detalle_transaccion;
            $ContenidoTransaccion->id_tipo_transaccion = (int)$data['id_tipo_transaccion'];
            $ContenidoTransaccion->iva = $data['impuesto_iva'];
            $ContenidoTransaccion->marcado_fisico_parte = $data['marcado_fisico'];
            $ContenidoTransaccion->motivo_id = $data['motivo_salida'];
            $ContenidoTransaccion->marca_remanofactura = $data['marca_remanofactura'];
            $ContenidoTransaccion->orden_trabajo_id = $data['nro_ot'];
            $ContenidoTransaccion->alistamiento_id = $data['nro_novedad'];
            $ContenidoTransaccion->parte_id = $data['id_parte'];
            $ContenidoTransaccion->precio_unitario = $data['precio_unitario'];
            $ContenidoTransaccion->producto_confiable = $data['producto_confiable'];
            $ContenidoTransaccion->proveedor_id = $data['id_proveedor'];
            $ContenidoTransaccion->rte_fuente = $data['impuesto_retefuente'];
            $ContenidoTransaccion->rte_ica = $data['impuesto_reteica'];

			$count = count(explode(',', $data['tarea_id']) ?? []);
			if($count < 2)
				$ContenidoTransaccion->tarea_id = $data['tarea_id'];

            $ContenidoTransaccion->id_zona_maquina = $data['zona_maquina'];
            $ContenidoTransaccion->id_calidad_repuesto = $data['id_calidad_repuesto'];
            $ContenidoTransaccion->ubicacion_procedencia_id = $data['lugar_procedencia'];
            $ContenidoTransaccion->valor = $data['valor_total'];
            if(!$ContenidoTransaccion->save()){
                Yii::error("No se pudo crear el ContenidoTransaccion: " . print_r($ContenidoTransaccion->getErrors(), true), "error", "application.controller.ControlActivosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar el contenido de la transaccion '.Yii::$app->request->post('id_tipo_transaccion')));exit;
            }

			// // Actualizar calidad de repuesto en el activo movido
			// if(isset($data['id_calidad_repuesto']) && !empty($data['id_calidad_repuesto']))
				// Activo::updateAll(['id_calidad_repuesto' => $data['id_calidad_repuesto']], 'id_activo = '.$data['id_activo']);	


            // Se actualiza nodo padre. Si no se envio orden de trabajo (de ser asi se actualiza en el metodo de cierre)
            if(!$data['nro_ot']){
                // Obtener id_estructura_arbol del activo movido
                $activo = Activo::find()
                    ->where("id_version_pesv=:id_version_pesv AND id_activo=:id_activo", ["id_activo" => $data['id_activo'], "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->One();

                // Obtener id_estructura_arbol del nuevo nodo padre
                $nodo_destino = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_bodega=:id_bodega", ["id_bodega" => $data['id_bodega_destino'], "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->One();

                // Se actualiza nuevo padre del activo movido
                if($nodo_destino['attributes']['id_arbol'] == 1){
                    // Se actualiza arbol de activos
                    EstructuraArbol::updateAll(['id_estructura_activo' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo['attributes']['id_estructura_arbol'].' AND id_arbol = 1');

                    // Se actualiza arbol de bodegas
                    $nodo_raiz_bodega = EstructuraArbol::find()
                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", ["id_arbol" => 2, "estructura_arbol_padre_id" => 0])
                    ->One();
                    EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_raiz_bodega['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo['attributes']['id_estructura_arbol'].' AND id_arbol = 2');
                }
				
                if($nodo_destino['attributes']['id_arbol'] == 2){
                    // Se actualiza arbol de activos
                    $nodo_raiz_activo = EstructuraArbol::find()
                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", ["id_arbol" => 1, "estructura_arbol_padre_id" => 0])
                    ->One();
                    EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_raiz_activo['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo['attributes']['id_estructura_arbol'].' AND id_arbol = 1');

                    // Se actualiza arbol de bodegas
                    EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $nodo_destino['attributes']['id_estructura_arbol']], 'id_estructura_arbol = '.$activo['attributes']['id_estructura_arbol'].' AND id_arbol = 2');
				}
            }

            return $DetalleTransaccion->id_detalle_transaccion;
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

	public function actionConsultas_transaccio(){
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

            $Bodegas = Bodega::find()
				->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = bodega.id_estructura_arbol AND estructura_arbol.id_arbol = bodega.id_arbol AND estructura_arbol.id_arbol = 2 AND estructura_arbol.id_estructura_activo IS NULL')
				->where("bodega.activate=:bactivate AND estructura_arbol.activate =:eactivate", [":bactivate" => 1, ":eactivate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_bodegas = [];
            foreach ($Bodegas as $key => $value) {
                $array_bodegas[$value['attributes']['id_bodega']] = $value['attributes']['nombre'];
            }
			
            if(!Yii::$app->request->get('aux_fecha_final')){
                $parametros = '';
            }else{
                $parametros = Yii::$app->request->get();
            }

            $CriterioCalculo = CriterioCalculo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_criterios = [];
            foreach ($CriterioCalculo as $key => $value) {
                $array_criterios[$value['attributes']['id_criterio_calculo']] = strtoupper($value['attributes']['nombre']);
            }

            return $this->render('consulta_transaccion', [
                'id_modulo' => $id_modulo,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
				'parametros' => $parametros,
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', null, '1,0'),
				'array_bodegas' => $array_bodegas,
				'array_criterios' => $array_criterios,
				'items' => (new Consultas)->ConsultaTransaccionesBodegas($parametros),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }
}