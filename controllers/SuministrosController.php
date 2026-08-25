<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Session;
use yii\web\Response;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Usuario;
use app\models\Consultas;

use app\models\Elemento_menu;

use app\models\EstadoDocumentoTipoTransaccion;
use app\models\TipoTransaccionSearch;

use app\models\Marca;
use app\models\Cliente;
use app\models\Proveedor;

use app\models\Parte;
use app\models\ParteSearch;
use app\models\ParteMarca;
use app\models\Tarea;
use app\models\TareaParteMarca;
use app\models\OrdenTrabajoEstado;
use app\models\OrdenTrabajo;
use app\models\OrdenTrabajoParte;

use app\models\TareaHerramienta;
use app\models\OrdenTrabajoHerramienta;

use app\models\ParteParteAtributo;
use app\models\ParteInventarioSearch;
use app\models\Inventario;

use app\models\TipoTransaccion;
use app\models\BodegaTipoTransaccion;
use app\models\ConceptoTransaccion;
use app\models\ConceptoTransaccionTipoTransaccion;
use app\models\DetalleTransaccionParte;
use app\models\DetalleTransaccionParteSearch;
use app\models\ContenidoTransaccionParte;
use app\models\DetalleTransaccionSearch;

use app\models\DetalleTransaccion;
use app\models\ContenidoTransaccion;
use app\models\SoporteDetalleTransaccionParte;

use app\models\Empleado;
use app\models\Activo;
use app\models\Prioridad;
use app\models\CalidadRepuesto;

use app\models\TipoEje;
use app\models\ParteMarcaTipoEje;
use app\models\BodegaTipoEje;

use app\models\Cargo;
use app\models\EmpleadoCargo;

use app\models\EstructuraArbol;
use app\models\Bodega;
use app\models\Ubicacion;
use app\models\CuentaContable;
use app\models\SistemaMedida;
use app\models\TareaPolitica;

use app\models\EstadoControlActivos;
use app\models\MotivoTransaccion;
use app\models\EstadoDocumentoTransaccionParte;
use app\models\EstadoDocumentoTransaccionParteSearch;

use app\models\BodegaActivo;

use app\models\PncTarea;
use app\models\PncTareaSearch;
use app\models\EnvioGarantiaPnc;
use app\models\ProveedorPnc;
use app\models\CierrePnc;
use app\models\TipoGarantia;

use app\models\SoportePncTarea;
use app\models\SoporteEnvioGarantiaPnc;
use app\models\SoporteProveedorPnc;
use app\models\SoporteCierrePnc;

use app\models\UbicacionCliente;
use app\models\SucursalCliente;

use yii\web\UploadedFile;
use Mpdf\Mpdf; //https://mpdf.github.io/

use app\models\Documento;
use app\models\Sintoma;
use app\models\CausaBasica;
use app\models\CausaInmediata;
use app\models\ZonaMaquina;
use app\models\MomentoDeteccion;

class SuministrosController extends Controller
{
	public $cod_requisicion;
	public $cod_cotizacion;
	public $cod_ordencompra;
	public $cod_solicitudcompra;
	public $cod_remision;
	public $cod_factura;
	public $cod_entradaalmacen;
	public $cod_listasuministro;
	public $cod_salidaalmacen;
	private $cod_translado;
	private $estado_elaboracion = 4;
	private $estado_aprobada = 1;

	private $cod_requisicionactivo;
	private $cod_cotizacionactivo;
	private $cod_ordencompraactivo;
	private $cod_remisionactivo;
	private $cod_facturaactivo;
	private $cod_entradaactivo;
	private $cod_listasuministroactivo;
	private $cod_salidaactivo;

	public $array_empleados = [];
	private $array_parte = [];
	private $array_activos = [];
	private $array_proveedor = [];
	private $array_data_proveedor = [];
	private $array_bodega = [];
	private $array_ubicacion = [];
	private $array_prioridad = [];

	/**
    * Cargar codigos documentos parte
    */
    public function actionCargarCodigos(){
		$data_tipo_conceptos = TipoTransaccion::find()
			->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
		->All();
		
		$this->cod_requisicion = null;
		$this->cod_cotizacion = null;
		$this->cod_solicitudcompra = null;
		$this->cod_ordencompra = null;
		$this->cod_remision = null;
		$this->cod_factura = null;
		$this->cod_salidaalmacen = null;
		$this->cod_entradaalmacen = null;
		$this->cod_listasuministro = null;
		$this->cod_translado = null;

		foreach($data_tipo_conceptos AS $data){
			switch ($data->id_tipo_transaccion) {
				case 1:
					$this->cod_requisicion = $data->codigo;
					break;
				case 2:
					$this->cod_cotizacion = $data->codigo;
					break;
				case 3:
					$this->cod_ordencompra = $data->codigo;
					break;
				case 4:
					$this->cod_remision = $data->codigo;
					break;
				case 7:
					$this->cod_factura = $data->codigo;
					break;
				case 10:
					$this->cod_salidaalmacen = $data->codigo;
					break;
				case 12:
					$this->cod_entradaalmacen = $data->codigo;
					break;
				case 13:
					$this->cod_translado = $data->codigo;
					// $this->cod_translado = 'EA';
					break;
				case 14:
					$this->cod_listasuministro = $data->codigo;
					break;
			}
		}
	}

	/**
    * Cargar codigos documentos activo
    */
    public function actionCargarCodigosActivo(){
		$data_tipo_conceptos = TipoTransaccion::find()
			->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":uso" => "ACTIVO", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
		->All();

		$this->cod_requisicionactivo = null;
		$this->cod_cotizacionactivo = null;
		$this->cod_ordencompraactivo = null;
		$this->cod_remisionactivo = null;
		$this->cod_facturaactivo = null;
		$this->cod_salidaactivo = null;
		$this->cod_entradaactivo = null;
		$this->cod_listasuministroactivo = null;

		foreach($data_tipo_conceptos AS $data){
			switch ($data->id_tipo_transaccion) {
				// case 1:
					// $this->cod_requisicionactivo = $data->codigo;
					// break;
				// case 2:
					// $this->cod_cotizacionactivo = $data->codigo;
					// break;
				// case 3:
					// $this->cod_ordencompraactivo = $data->codigo;
					// break;
				case 11:
					$this->cod_remisionactivo = $data->codigo;
					break;
				// case 7:
					// $this->cod_facturaactivo = $data->codigo;
					break;
				case 6:
					$this->cod_salidaactivo = $data->codigo;
					break;
				case 5:
					$this->cod_entradaactivo = $data->codigo;
					break;
				// case 14:
					// $this->cod_listasuministroactivo = $data->codigo;
					// break;
			}
		}
	}

	/**
    * Displays homepage.
    *
    * @return string
    */
    public function actionSesion(){
        if(!isset(Yii::$app->user->identity)){
            return 1;
        }
        return 2;
    }

	private function eliminarSessionesUsuario(){
		$_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] = '';
		// Yii::$app->session["Consultareadmon-id_estructura_arbol-".Yii::$app->user->identity->id_usuario] = '';
	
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

    /**
     * Informacion para construir el arbol de bodega.
     *
     * @return Array
     */
    public function actionBodega(){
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

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
            ->One();
     
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            if(Yii::$app->request->post('Bodega')['id_bodega']){
                $model = Bodega::findOne(Yii::$app->request->post('Bodega')['id_bodega']);
            }else{
                $model = new Bodega();
            }

			$TipoEje = TipoEje::find()
				->select('id_tipo_eje, nombre')
				->where("activate=:activate AND id_empresa=:id_empresa", [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_tipo_eje = [];
			foreach ($TipoEje as $key => $data) {
				$array_tipo_eje[$data->id_tipo_eje] = TRIM($data->nombre);
			}

            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                $arbol = EstructuraArbol::findOne(Yii::$app->request->post('Bodega')['id_estructura_arbol']);
                $model->id_arbol = $arbol->id_arbol;				
                $model->agrupador = Yii::$app->request->post('Bodega')['agrupador'];
                $model->usuario_id = Yii::$app->user->id;
                $model->id_empresa = Yii::$app->user->identity->id_empresa;
                if(!$model->save()){
                    Yii::error("No se pudo guardar la bodega: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la bodega '));
                    exit;
                }

				if(Yii::$app->request->post('Bodega')['agrupador']){
					Bodega::updateAll(['agrupador' => null], "id_estructura_arbol IN (".Yii::$app->request->post('lista_total_ejes').") AND agrupador = '". Yii::$app->request->post('Bodega')['agrupador']."' AND activate = 1");
				}

				if(Yii::$app->request->post('lista_ejes')){
					foreach(Yii::$app->request->post('lista_ejes') AS $data_lista_ejes){
						if(Yii::$app->request->post('Bodega')['agrupador']){
							Bodega::updateAll(['agrupador' => Yii::$app->request->post('Bodega')['agrupador']], 'id_estructura_arbol = '.$data_lista_ejes.' AND activate = 1');
						}else{
							Bodega::updateAll(['agrupador' => null], 'id_estructura_arbol = '.$data_lista_ejes.' AND activate = 1');
						}
					}
				}

                // Se actualiza campo id_bodega en el activo
				if(Yii::$app->request->post('Bodega')['id_estructura_arbol'])
					$Activo = Activo::updateAll(['id_bodega' => $model->id_bodega], 'id_estructura_arbol = '.Yii::$app->request->post('Bodega')['id_estructura_arbol']);

                // Se agrega hijos activos a la bodega creada en la parametrizacion.
                $EstructuraArbol = Activo::find()
                    ->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = activo.id_estructura_arbol')
                    ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => Yii::$app->request->post('Bodega')['id_estructura_arbol'], "id_arbol" => 1])
                ->all();
                foreach ($EstructuraArbol as $key => $value) {
                    $id_estructura_arbol_activo = EstructuraArbol::find()
                        ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $value['id_estructura_arbol']])
                    ->One();
                    $id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];


                    BodegaActivo::updateAll(['activate' => 0], 'id_activo = '.$value['id_activo']);
                    // Insertar activo en la Bodega Empresa
                    $BodegaActivo = new BodegaActivo();
                    $BodegaActivo->id_activo = $value['id_activo'];
                    $BodegaActivo->codigo =  $value['codigo'];
                    $BodegaActivo->placa = $value['placa'];
                    $BodegaActivo->id_bodega = $model->id_bodega;
					$BodegaActivo->id_ubicacion = $key + 1;
                    $BodegaActivo->usuario_id = Yii::$app->user->id;
                    $BodegaActivo->fecha_creacion = date('Y-m-d H:i:s');

					if($id_estructura_arbol_activo)
						$BodegaActivo->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));

					$BodegaActivo->activate = $value['activate'];

                    if(!$BodegaActivo->save()){
                        Yii::error("No se pudo insertar activo en la bodega parametrizada: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar insertar activo en la bodega parametrizada.'));
                        exit;
                    }
                }

				// Se actualiza presiones recomendadas de los activos
				/*
				ParteMarcaTipoEje::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
				foreach($array_tipo_eje AS $key_tipo_eje => $data_tipo_eje){
					if(!empty(Yii::$app->request->post('cond_uso_llanta'.$key_tipo_eje))){
						$Activo = Activo::findOne(['id_bodega' => $model->id_bodega], 'id_estructura_arbol = '.Yii::$app->request->post('Bodega')['id_estructura_arbol']);

						if($Activo->id_parte_marca){
							$ParteMarcaTipoEje = new ParteMarcaTipoEje();
							$ParteMarcaTipoEje->id_tipo_eje = $key_tipo_eje;
							$ParteMarcaTipoEje->id_sistema_medida = Yii::$app->request->post('cond_uso_llanta'.$key_tipo_eje);
							$ParteMarcaTipoEje->id_parte_marca = $Activo->id_parte_marca;
							$ParteMarcaTipoEje->valor = Yii::$app->request->post('presion_uso_llanta'.$key_tipo_eje);
							$ParteMarcaTipoEje->usuario_id = Yii::$app->user->id;
							$ParteMarcaTipoEje->fecha_creacion = date('Y-m-d H:i:s');
							$ParteMarcaTipoEje->activate = 1;
							if(!$ParteMarcaTipoEje->save()){
								Yii::error("No se pudo crear la ParteMarcaTipoEje: " . print_r($ParteMarcaTipoEje->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								exit();
							}
						}else{
							$respuesta_error = "La id_parte $Activo->id_parte que esta asociada a este activo no tiene asociada una marca";
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear ',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}
				*/
				
				BodegaTipoEje::deleteAll('id_bodega=:id_bodega', [':id_bodega' => $model->id_bodega]);
				foreach($array_tipo_eje AS $key_tipo_eje => $data_tipo_eje){
					if(!empty(Yii::$app->request->post('cond_uso_llanta'.$key_tipo_eje))){
						$Activo = Activo::findOne(['id_bodega' => $model->id_bodega], 'id_estructura_arbol = '.Yii::$app->request->post('Bodega')['id_estructura_arbol']);

						if($Activo->id_parte_marca){
							$BodegaTipoEje = new BodegaTipoEje();
							$BodegaTipoEje->id_tipo_eje = $key_tipo_eje;
							$BodegaTipoEje->id_sistema_medida = Yii::$app->request->post('cond_uso_llanta'.$key_tipo_eje);
							$BodegaTipoEje->id_bodega = $model->id_bodega;
							$BodegaTipoEje->valor = Yii::$app->request->post('presion_uso_llanta'.$key_tipo_eje);
							$BodegaTipoEje->usuario_id = Yii::$app->user->id;
							$BodegaTipoEje->fecha_creacion = date('Y-m-d H:i:s');
							$BodegaTipoEje->activate = 1;
							if(!$BodegaTipoEje->save()){
								Yii::error("No se pudo crear la BodegaTipoEje: " . print_r($BodegaTipoEje->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								$array_errores_archivo = [];
								foreach($BodegaTipoEje->getErrors() AS $data_errores){
									$array_errores_archivo[] = $data_errores[0];
								}
								return $this->render('error-transaction', [
									'id_modulo' => $id_modulo['id_elemento'],
									'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
									'message' => json_encode($array_errores_archivo),
								]);
								exit;
							}
						}else{
							$respuesta_error = "La id_parte $Activo->id_parte que esta asociada a este activo no tiene asociada una marca";
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear ',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}

                $transaction->commit();
                Yii::$app->controller->refresh();
            }

            $bodegas = Bodega::find()
                ->where("id_empresa=:id_empresa", ["id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_bodegas = [];
            foreach ($bodegas as $key => $value) {
                $array_bodegas[$value['attributes']['id_bodega']][$value['attributes']['id_estructura_arbol']] = [
                    'codigo' => $value['attributes']['codigo'],
                    'nombre' => $value['attributes']['nombre'],
                    'descripcion' => $value['attributes']['descripcion'],
                    'estado' => $value['attributes']['activate'],
                    'cant_max_activos' => $value['attributes']['cant_max_activos'],
                    'ubicacion_bodega' => $value['attributes']['ubicacion_bodega'],
                    'es_eje' => $value['attributes']['es_eje'],
                    'tipo_pacha' => $value['attributes']['tipo_pacha'],
                    'agrupador' => $value['attributes']['agrupador'],
                    'operacional' => $value['attributes']['operacional'],
                ];
            }

            // return $this->render('configuracion\arbol_bodega', [
            return $this->render('arbol_bodega', [
                'id_modulo' => $id_modulo['id_elemento'],
                'model_bodega' => new Bodega(),
                'lista_bodegas' => $array_bodegas,
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
                'array_tipo_eje' => $array_tipo_eje,
				'SistemasMedida' => (new Consultas)->SistemasMedida(1),
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Informacion del nodo definido como eje en la creación de bodega.
     *
     * @return Array
     */
    public function actionDatosnodoeje(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post('id_estructura_arbol')){
				// obtener nodos hermanos
				$nodopadre = EstructuraArbol::findOne(['id_estructura_arbol' => Yii::$app->request->post('id_estructura_arbol')]);
				$nodohermanos = EstructuraArbol::find()
					->innerJoin('bodega', 'bodega.id_estructura_arbol = estructura_arbol.id_estructura_arbol AND bodega.es_eje = 1')
					->where('estructura_arbol_padre_id=:estructura_arbol_padre_id', [':estructura_arbol_padre_id' => $nodopadre->estructura_arbol_padre_id])
				->All();
				$array_nodohermanos = [];
				$array_agrupacion[] = Yii::$app->request->post('id_estructura_arbol'); // se pone por defecto el activo que se esta editando.
				foreach($nodohermanos AS $data_nodohermanos){
					$array_nodohermanos[$data_nodohermanos->id_estructura_arbol] = $data_nodohermanos->nombre;
					foreach($data_nodohermanos->bodegas AS $data_bodega){
						// echo "<pre>data_bodega = ";print_r($data_bodega);
						if(Yii::$app->request->post('id_agrupador_eje') && $data_bodega->agrupador == Yii::$app->request->post('id_agrupador_eje')){
							$array_agrupacion[] = $data_bodega->id_estructura_arbol;
						}
					}
				}

				return json_encode(['array_nodohermanos' => $array_nodohermanos, 'array_agrupacion' => $array_agrupacion]);				
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Informacion de la presiones recomendadas del activo.
     *
     * @return Array
    */
    public function actionDatosvaloresrecomendadas(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post('id_estructura_arbol')){
				
				// Se revisa si hubo cambio en las presiones recomendadas para la bodega elegida
				$bodega = Bodega::findOne(['id_estructura_arbol' => Yii::$app->request->post('id_estructura_arbol')]);
				if($bodega->bodegaTipoEjes){
					foreach($bodega->bodegaTipoEjes AS $data){
						$parte_marca_tipo_eje[] = $data->attributes;
					}
				}else{
					// Se toma las medidas recomendadas en la parte
					$activo = Activo::findOne(['id_estructura_arbol' => Yii::$app->request->post('id_estructura_arbol')]);
					$parte_marca_tipo_eje = ParteMarcaTipoEje::find()
						->Where('id_parte_marca=:id_parte_marca AND activate=:activate',[':id_parte_marca' => $activo->id_parte_marca, ':activate' => 1])
						->asArray()
					->All();
					
				}
				// echo "<pre>";print_r($parte_marca_tipo_eje);die;

				return json_encode(['parte_marca_tipo_eje' => $parte_marca_tipo_eje]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Consulta para crear arbol creación de bodegas
	**/
    public function actionArbolbodegas(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbol('BODEGA', $_REQUEST['f'], $_REQUEST['mod']);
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

    public function actionArbolacbod(){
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

            return $this->redirect(["controlactivos/arbolacbod"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Consulta para parametrización de bodegas
	**/
    public function actionDocutrans(){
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

            $id_modulo = elemento_menu::find()
                ->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->One();
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            // Se obtiene el id del elemento padre del modulo
            $bodegas = Bodega::find()
                ->where("id_empresa=:id_empresa", ["id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_bodegas = [];
            foreach ($bodegas as $key => $value) {
                $array_bodegas[$value['attributes']['id_bodega']][$value['attributes']['id_estructura_arbol']] = [
                    'codigo' => $value['attributes']['codigo'],
                    'nombre' => $value['attributes']['nombre'],
                    'descripcion' => $value['attributes']['descripcion'],
                    'estado' => $value['attributes']['activate'],
                ];
            }

            $transacciones = TipoTransaccion::find()
                ->where("id_empresa=:id_empresa AND activate=:activate AND uso=:uso", [":id_empresa" => Yii::$app->user->identity->id_empresa, ":uso" => "ACTIVO", "activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_transacciones = [];
            foreach ($transacciones as $key => $value) {
                $array_transacciones[$value['attributes']['id_tipo_transaccion']] = trim($value['attributes']['nombre']);
            }

            // $empleados = Empleado::find()
                // ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                // ->orderBy(['nombre' => SORT_ASC, 'apellido' => SORT_ASC])
                // ->All();
            // $array_empleados = [];
            // foreach ($empleados as $key => $value) {
                // $array_empleados[$value['attributes']['id_empleado']] = trim($value['attributes']['nombre']).' '.
                    // trim($value['attributes']['apellido']);
            // }
			
            $cargos = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_cargos = [];
            foreach ($cargos as $key => $value) {
                $array_cargos[$value['attributes']['id_cargo']] = trim($value['attributes']['nombre']);
            }

            return $this->render('documentos_transaccion', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'model_bodega' => new Bodega(),
                'lista_bodegas' => $array_bodegas,
                'array_transacciones' => $array_transacciones,
                // 'lista_empleados' => $array_empleados,
                'lista_cargos' => $array_cargos,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Guardar para parametrización de bodegas
	**/
    public function actionGuardardocutrans(){
        try{
            date_default_timezone_set('America/Bogota');
            // Se guardan los documentos para las transacciones en las bodegas definidas
            if(Yii::$app->request->post()){
				// echo "<pre>";print_r(Yii::$app->request->post());die;

                $transaction = Yii::$app->db->beginTransaction();
                $arbol1 = Bodega::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('arbol1')])
                ->One();
				if(!$arbol1){
					echo json_encode(array('success' => 0, 'msg' => '<label>La bodega 1 no se puede usar en la parametrización.</label>'));exit;
				}

                $arbol2 = Bodega::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('arbol2')])
                ->One();
				if(!$arbol2){
					echo json_encode(array('success' => 0, 'msg' => '<label>La bodega 2 no se puede usar en la parametrización.</label>'));exit;
				}

                if(empty(Yii::$app->request->post('id_documento'))){
                    echo json_encode(array('success' => 0, 'msg' => '<label>Debe elegir el documento ha parametrizar<label>'));exit;
                }

				// Inactivar registros
				BodegaTipoTransaccion::updateAll(
					['activate' => 0, 'usuario_id' => Yii::$app->user->id, 'fecha_creacion' => date('Y-m-d H:i:s')], 
					"id_bodega1 = ".$arbol1->id_bodega." AND id_bodega2 = ".$arbol2->id_bodega.' AND id_tipo_transaccion = '.Yii::$app->request->post('id_documento')
				);

                // // Crear/ editar transacciones
                // if(!empty(Yii::$app->request->post('id_empleado')) && !empty(Yii::$app->request->post('id_documento'))){
                    // $array_data = [];
                    // if($arbol1 && $arbol2){
						// // Insertar registros
						// foreach (Yii::$app->request->post('id_empleado') as $key2 => $vaLEmpleado) {
							// $array_data = [
								// 'id_bodega1' => $arbol1->id_bodega,
								// 'id_bodega2' => $arbol2->id_bodega,
								// 'id_tipo_transaccion' => Yii::$app->request->post('id_documento'),
								// 'id_empleado' => $vaLEmpleado,
							// ];
							// $this->InsertarDocTransaccion($array_data, $transaction);
						// }
					// }
					// $msg = '<label class="text-succes">Parametrización creada exitosamente</label>';
                // }
                // Crear/ editar transacciones
                if(!empty(Yii::$app->request->post('id_cargo')) && !empty(Yii::$app->request->post('id_documento'))){
                    $array_data = [];
                    if($arbol1 && $arbol2){
						// Insertar registros
						foreach (Yii::$app->request->post('id_cargo') as $key2 => $vaLCargo) {
							$empleados = EmpleadoCargo::find()
								->where("id_cargo=:id_cargo", ["id_cargo" => $vaLCargo])
							->All();
							foreach ($empleados as $empl) {
								$array_data = [
									'id_bodega1' => $arbol1->id_bodega,
									'id_bodega2' => $arbol2->id_bodega,
									'id_tipo_transaccion' => Yii::$app->request->post('id_documento'),
									'id_empleado' => $empl->id_empleado,
									'documento_soporte' => Yii::$app->request->post('documento_soporte'),
								];
								// echo "<pre>";print_r($array_data);// die;
								$this->InsertarDocTransaccion($array_data, $transaction);
							}	
						}
					}
					$msg = '<label class="text-succes">Parametrización creada exitosamente</label>';
                }

                //Inactivar transacciones por que el usuario elimino todos los empleados
                // if(empty(Yii::$app->request->post('id_empleado'))){
                if(empty(Yii::$app->request->post('id_cargo'))){
                    $msg = '<label class="text-danger">Parametrización eliminada exitosamente</label>';
                }

                $transaction->commit();
                ob_start();
                echo json_encode(array('success' => 1, 'msg' => $msg));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	**Metodo para la inserción de la parametrización de las bodegas
	**/
    private function InsertarDocTransaccion($array, &$transaction){
        try{
            date_default_timezone_set('America/Bogota');
			$documento_soporte = isset($array['documento_soporte'][0])?implode(';', $array['documento_soporte']):'Ninguno';

			// $transaction = Yii::$app->db->beginTransaction();
            // Buscar si existe asignaciones
            $model = BodegaTipoTransaccion::find()
                ->select('id_empleado, id_tipo_transaccion')
                ->where("id_bodega1=:id_bodega1 AND id_bodega2=:id_bodega2 AND id_tipo_transaccion=:id_tipo_transaccion AND id_empleado=:id_empleado AND documento_soporte=:documento_soporte", [
					":id_bodega1" => $array['id_bodega1'], 
					":id_bodega2" => $array['id_bodega2'], 
					":id_tipo_transaccion" => $array['id_tipo_transaccion'], 
					":id_empleado" => $array['id_empleado'],
					":documento_soporte" => $documento_soporte,
				])
            ->One();
            // Si no existe asignacion se crea
            if(!$model){
                $model = new BodegaTipoTransaccion;
                $model->id_bodega1 = $array['id_bodega1'];
                $model->id_bodega2 = $array['id_bodega2'];
                $model->id_tipo_transaccion = $array['id_tipo_transaccion'];  
                $model->id_empleado = $array['id_empleado'];
                $model->documento_soporte = $documento_soporte;
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d H:i:s');
                $model->activate = 1;
                $error = "No se pudo crear el DocumentosTransaccion: ";
                if(!$model->save()){
                    Yii::error($error . print_r($model->getErrors(), true), "error", "application.controller.suministrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => $error));exit;
                }
            }else{
				// echo "->".$array['id_empleado'];
                BodegaTipoTransaccion::updateAll(
                    ['activate' => 1, 'usuario_id' => Yii::$app->user->id/*, 'fecha_creacion' => date('Y-m-d H:i:s')*/], 
                    "id_bodega1 = ".$array['id_bodega1']." AND id_bodega2 = ".$array['id_bodega2']." AND id_tipo_transaccion = ".$array['id_tipo_transaccion']." AND id_empleado = ".$array['id_empleado']." AND documento_soporte = '".$documento_soporte."'"
                );
            }
			// $transaction->commit();
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Consulta de parametrización entre dos bodegas
	**/
    public function actionConsultadocutrans(){
        try{
            // Se guardan los documentos para las transacciones en las bodegas definidas
            if(Yii::$app->request->post()){
                // echo"<pre>";print_r(Yii::$app->request->post());die;              
                $transaction = Yii::$app->db->beginTransaction();

                if(!Yii::$app->request->post('arbol1') || !Yii::$app->request->post('arbol2')){
                    return json_encode(array('success' => 0, 'array_empleados' => [], 'array_documentos' => []));
                    exit();
                }

                $arbol1 = Bodega::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('arbol1')])
                    ->One();

                $arbol2 = Bodega::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('arbol2')])
                    ->One();

                $data = BodegaTipoTransaccion::find()
                    ->select('id_empleado, id_tipo_transaccion, documento_soporte')
                    ->where("id_tipo_transaccion=:id_tipo_transaccion AND activate=:activate AND id_bodega1=:id_bodega1 AND id_bodega2=:id_bodega2", [":id_tipo_transaccion" => Yii::$app->request->post('id_tipo_transaccion'), "activate" => 1, "id_bodega1" => $arbol1->id_bodega, "id_bodega2" => $arbol2->id_bodega])
                ->All();

                $array_empleados = [];$array_documentos = [];$documento_soporte = null;
                foreach ($data as $key => $value) {
                    if($value['attributes']['id_empleado'])
                        $array_empleados[] = $value['attributes']['id_empleado'];
                    if($value['attributes']['id_tipo_transaccion'])
                        $array_documentos[] = $value['attributes']['id_tipo_transaccion'];

					$documento_soporte = explode(";", $value['attributes']['documento_soporte']);
                }

				$array_cargos = [];
				if($array_empleados){
					$cargos = EmpleadoCargo::find()
						->where("id_empleado IN (".implode(',',$array_empleados).")")
					->All();
					// echo "<pre>array_empleados";print_r($cargos);
					foreach ($cargos as $key => $value) {
						$array_cargos[] = $value->id_cargo;
					}
				}

                // return json_encode(array('success' => 1, 'array_empleados' => $array_empleados, 'array_documentos' => $array_documentos));
                return json_encode(array('success' => 1, 'array_cargos' => $array_cargos, 'array_documentos' => $array_documentos, 'documento_soporte' => $documento_soporte));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Formulario  para  busqueda avanzada inventario
	** Se usa en inventario
	**/
    public function actionEstadodoctipodoc(){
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

            // Obtener numero de asignaciones de los tipos en estados
            $asociaciones_tipos = EstadoDocumentoTipoTransaccion::find()
                ->select(['id_tipo_transaccion', 'COUNT(id_tipo_transaccion) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_tipo_transaccion')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_tipo = [];
            foreach ($asociaciones_tipos as $key => $value) {
                $array_asociaciones_tipo[$value['id_tipo_transaccion']] = ['usos' => $value['usos']];
            }
 
            // Obtener tipos ya usados en estados
            $TipoTransaccion = TipoTransaccion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_transaccion = [];
            foreach ($TipoTransaccion as $key => $value) {
                $usos = EstadoDocumentoTipoTransaccion::find()
                    ->where("activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_tipo_transaccion' ,$value['id_tipo_transaccion']])
                ->count();
                $array_tipo_transaccion[$value->id_tipo_transaccion] = ['nombre' => strtoupper($value->nombre), 'usos' => $usos];
            }
 
            // Obtener numero de asignaciones de los tipos en estados
            $asociaciones_tipos = EstadoDocumentoTipoTransaccion::find()
                ->select(['id_estado_documento', 'COUNT(id_estado_documento) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_estado_documento')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_estado_transaccion_parte = [];
            foreach ($asociaciones_tipos as $key => $value) {
                $array_asociaciones_estado_transaccion_parte[$value['id_estado_documento']] = ['usos' => $value['usos']];
            }

			$EstadoDocumentoTransaccionParte = EstadoDocumentoTransaccionParte::find()
				->Where('activate=:activate',[':activate' => 1])
			->All();
			$array_estado_documento = [];
			foreach($EstadoDocumentoTransaccionParte AS $dataestadoparte){
				// $data_estados_documento[$dataestadoparte->id_estado_documento_transaccion_parte] = [
					// 'id_estado' => $dataestadoparte->id_estado_documento_transaccion_parte,
					// 'nombre' => $dataestadoparte->nombre,
				// ];
				$array_estado_documento[$dataestadoparte->id_estado_documento_transaccion_parte] = $dataestadoparte->nombre;
			}

            $searchModelTipo = new TipoTransaccionSearch();
            $searchModelTipo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderTipo = $searchModelTipo->search(Yii::$app->request->queryParams);
			
            $searchModelEstadoTransaccionParte = new EstadoDocumentoTransaccionParteSearch();
            $searchModelEstadoTransaccionParte->activate = 1; // Se filtra solo las que esta activos
            $dataProviderEstadoTransaccionParte = $searchModelEstadoTransaccionParte->search(Yii::$app->request->queryParams);
            return $this->render('asociacion_transaccion_estados', [
                'model' => new EstadoDocumentoTipoTransaccion(),
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Asociar estados a tipos de documento',
                'searchModelTipo' => $searchModelTipo,
                'dataProviderTipo' => $dataProviderTipo,
				'searchModelEstadoTransaccionParte' => $searchModelEstadoTransaccionParte,
				'dataProviderEstadoTransaccionParte' => $dataProviderEstadoTransaccionParte,

                'array_asociaciones_tipo' => $array_asociaciones_tipo,				
				'array_tipo_transaccion' => $array_tipo_transaccion,

				'array_asociaciones_estado_transaccion_parte' => $array_asociaciones_estado_transaccion_parte,
                'array_estado_documento' => $array_estado_documento,
				// 'data_estados_documento' => $data_estados_documento,
				
                'permisos' => $permisos,
            ]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * ver asociacion estados a tipos transaccion
     */
    public function actionViewasocioaciontipoestado(){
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

            // echo "<pre>";print_r(Yii::$app->request->get());die;
            $datos = null;
            if(Yii::$app->request->get('id_tipo_transaccion')){
                $datos = $this->actionConsulta_estados_tipo(Yii::$app->request->get('id_tipo_transaccion'));
                $titulo = 'estados transaccion parte para '.Yii::$app->request->get('nombre');
            }else{
                $datos = $this->actionConsulta_tipo_estados(Yii::$app->request->get('id_estado_documento_transaccion_parte'));
                $titulo = 'tipos transacción para '.Yii::$app->request->get('nombre');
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

    public function actionConsulta_estados_tipo($id_tipo_transaccion = null){
        try {
            if(Yii::$app->request->post() || $id_tipo_transaccion){
                // echo "<pre>";print_r(Yii::$app->request->post());die;

                if(Yii::$app->request->post('id'))
                    $id_tipo_transaccion = Yii::$app->request->post('id');


                $estados = EstadoDocumentoTipoTransaccion::find()
                    ->where("id_tipo_transaccion=:id_tipo_transaccion", [':id_tipo_transaccion' => $id_tipo_transaccion])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($estados as $key => $value){
					$estado_documento = EstadoDocumentoTransaccionParte::findOne($value->id_estado_documento);
					$array[$estado_documento->id_estado_documento_transaccion_parte] = ['id' => $estado_documento->id_estado_documento_transaccion_parte, 'nombre' => $estado_documento->nombre];
					$array_nombre[$estado_documento->id_estado_documento_transaccion_parte]['id'] = trim($estado_documento->nombre);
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

    public function actionConsulta_tipo_estados($id_estado_documento = null){
        try {
            if(Yii::$app->request->post() || $id_estado_documento){
                // echo "<pre>";print_r(Yii::$app->request->post());die;

                if(Yii::$app->request->post('id'))
                    $id_estado_documento = Yii::$app->request->post('id');


                $tipos = EstadoDocumentoTipoTransaccion::find()
                    ->where("id_estado_documento=:id_estado_documento", [':id_estado_documento' => $id_estado_documento])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($tipos as $key => $value){
					$tipos = TipoTransaccion::findOne($value->id_tipo_transaccion);

					$array[$tipos->id_tipo_transaccion] = ['id' => $tipos->id_tipo_transaccion, 'nombre' => $tipos->nombre];
					$array_nombre[$tipos->id_tipo_transaccion]['id'] = trim($tipos->nombre);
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

    public function actionEdicionasignacionasocioaciontipoestado(){
        try {
			ini_set("memory_limit", "-1");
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

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'parametros')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			if(Yii::$app->request->post('id_tipo_transaccion')){
				Yii::$app->session->open();
				Yii::$app->session['id_estado_transaccion_parte'] = null;
				$id_estado_transaccion_parte = Yii::$app->session['id_estado_transaccion_parte'];

				Yii::$app->session['id_tipo_transaccion'] = Yii::$app->request->post('id_tipo_transaccion');
				$id_tipo_transaccion = Yii::$app->request->post('id_tipo_transaccion');

				Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
				$nombre = Yii::$app->request->post('nombre');
			}

			if(Yii::$app->session['id_tipo_transaccion']){
				$id_tipo_transaccion = Yii::$app->session['id_tipo_transaccion'];
				Yii::$app->session['id_estado_transaccion_parte'] = null;
				$nombre = Yii::$app->session['nombre'];
			}			

			if(Yii::$app->request->post('id_estado_transaccion_parte')){
				Yii::$app->session->open(); 
				Yii::$app->session['id_estado_transaccion_parte'] = Yii::$app->request->post('id_estado_transaccion_parte');
				$id_estado_transaccion_parte = Yii::$app->request->post('id_estado_transaccion_parte');

				Yii::$app->session['id_tipo_transaccion'] = null;
				$id_tipo_transaccion = Yii::$app->session['id_tipo_transaccion'];

				Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
				$nombre = Yii::$app->request->post('nombre');
			}

			if(Yii::$app->session['id_estado_transaccion_parte']){
				Yii::$app->session['id_tipo_transaccion'] = null;
				$id_estado_transaccion_parte = Yii::$app->session['id_estado_transaccion_parte'];
				$nombre = Yii::$app->session['nombre'];
			}
			
            if($id_tipo_transaccion){
				$searchModelEstadoTransaccionParte = new EstadoDocumentoTransaccionParteSearch();
				$searchModelEstadoTransaccionParte->activate = 1;
				$dataProviderEstadoTransaccionParte = $searchModelEstadoTransaccionParte->search(Yii::$app->request->queryParams);
				// $dataProviderEstadoTransaccionParte->pagination->pageSize = 3;
				$titulo = 'Edición Asociación Estados Transacción Parte';
            }

			if($id_estado_transaccion_parte){
				$searchModelTipo = new TipoTransaccionSearch();
				$searchModelTipo->activate = 1;
				$dataProviderTipo = $searchModelTipo->search(Yii::$app->request->queryParams);
				$titulo = 'Edición Asociación Tipos Inventario';
			}

            $model = new EstadoDocumentoTipoTransaccion();
            return $this->render('edicionAsignaciones', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelEstadoTransaccionParte' => isset($searchModelEstadoTransaccionParte)?$searchModelEstadoTransaccionParte:null,
                'dataProviderEstadoTransaccionParte' => isset($dataProviderEstadoTransaccionParte)?$dataProviderEstadoTransaccionParte:null,			
				'id_tipo_transaccion' => isset($id_tipo_transaccion)?$id_tipo_transaccion:null,
                'searchModelTipo' => isset($searchModelTipo)?$searchModelTipo:'',
                'dataProviderTipo' => isset($dataProviderTipo)?$dataProviderTipo:'',
				'id_estado_transaccion_parte' => isset($id_estado_transaccion_parte)?$id_estado_transaccion_parte:null,
				'nombre' => $nombre,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Se guarda asociaciones tipos transaccion a estados documentos
	** Se usa en inventario
	**/
    public function actionAsociacion_tipos_estado(){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();
				foreach (json_decode(Yii::$app->request->post('tipos')) as $key_tipo => $id_tipo) {

					EstadoDocumentoTipoTransaccion::deleteAll('id_tipo_transaccion=:id_tipo_transaccion', [':id_tipo_transaccion' => $id_tipo]);

					// Se recorre estados elegidas por el usuario.
					foreach (json_decode(Yii::$app->request->post('estados')) as $key_estado => $id_estado) {
						$EstadoDocumentoTipoTransaccion = new EstadoDocumentoTipoTransaccion();
						$EstadoDocumentoTipoTransaccion->id_tipo_transaccion = $id_tipo;
						$EstadoDocumentoTipoTransaccion->id_estado_documento = $id_estado;
						$EstadoDocumentoTipoTransaccion->fecha_creacion = date('Y-m-d H:i:s');
						$EstadoDocumentoTipoTransaccion->usuario_id = Yii::$app->user->id;
						$EstadoDocumentoTipoTransaccion->activate = 1;
						if(!$EstadoDocumentoTipoTransaccion->save()){
							Yii::error("No se pudo crear el EstadoDocumentoTipoTransaccion: " . print_r($EstadoDocumentoTipoTransaccion->getErrors(), true), "error", "application.controller.SuministrosController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la asociacion realizada.</label>'));exit;
						}
					}
				}

				$msg = '<label>Asociación creada correctamente</label>';
                $transaction->commit();
                echo json_encode(array('success' => 1, 'msg' => $msg));exit;
            }else{
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para asociar tipos transaccion a estados documentos</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Se guarda edicion asociaciones tipos transaccion a estados documentos
	** Se usa en inventario
	**/
    public function actionEdicion_asociacion_tipos_estado(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());  die;
            date_default_timezone_set('America/Bogota');
            if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				$msg = '';
				switch (Yii::$app->request->post('fuente')) {
					case 'creacion':
						$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
						break;
					case 'edicion':
						// Si se edita un estado
						if(Yii::$app->request->post('editar') == 'estado'){
							$id_estado = json_decode(Yii::$app->request->post('estados'))[0];

							EstadoDocumentoTipoTransaccion::deleteAll('id_estado_documento=:id_estado_documento', [':id_estado_documento' => $id_estado]);

							foreach (json_decode(Yii::$app->request->post('tipos')) as $key_tipo => $id_tipo) {
								$id_tipo = str_replace('Selec-chkT_','',$id_tipo);

								$EstadoDocumentoTipoTransaccion = new EstadoDocumentoTipoTransaccion();
								$EstadoDocumentoTipoTransaccion->id_tipo_transaccion = $id_tipo;
								$EstadoDocumentoTipoTransaccion->id_estado_documento = $id_estado;
								$EstadoDocumentoTipoTransaccion->fecha_creacion = date('Y-m-d H:i:s');
								$EstadoDocumentoTipoTransaccion->usuario_id = Yii::$app->user->id;
								$EstadoDocumentoTipoTransaccion->activate = 1;
								if(!$EstadoDocumentoTipoTransaccion->save()){
									Yii::error("No se pudo crear el EstadoDocumentoTipoTransaccion: " . print_r($EstadoDocumentoTipoTransaccion->getErrors(), true), "error", "application.controller.SuministrosController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la asociacion realizada.</label>'));exit;
								}
							}
						}

						// Si se edita un tipo
						if(Yii::$app->request->post('editar') == 'tipo'){							
							$id_tipo = json_decode(Yii::$app->request->post('tipos'))[0];

							EstadoDocumentoTipoTransaccion::deleteAll('id_tipo_transaccion=:id_tipo_transaccion', [':id_tipo_transaccion' => $id_tipo]);

							foreach (json_decode(Yii::$app->request->post('estados')) as $key_estado => $id_estado) {
								$id_estado = str_replace('Selec-chkE_','',$id_estado);
								
								$EstadoDocumentoTipoTransaccion = new EstadoDocumentoTipoTransaccion();
								$EstadoDocumentoTipoTransaccion->id_tipo_transaccion = $id_tipo;
								$EstadoDocumentoTipoTransaccion->id_estado_documento = $id_estado;
								$EstadoDocumentoTipoTransaccion->fecha_creacion = date('Y-m-d H:i:s');
								$EstadoDocumentoTipoTransaccion->usuario_id = Yii::$app->user->id;
								$EstadoDocumentoTipoTransaccion->activate = 1;
								if(!$EstadoDocumentoTipoTransaccion->save()){
									Yii::error("No se pudo crear el EstadoDocumentoTipoTransaccion: " . print_r($EstadoDocumentoTipoTransaccion->getErrors(), true), "error", "application.controller.SuministrosController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la asociacion realizada.</label>'));exit;
								}
							}
						}

						$msg = '<label>Se guardó correctamente.</label>';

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
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para realizar asociaciones</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			$transaction->rollback();
        }
    }

	/**
	** Formulario  para  busqueda avanzada inventario
	** Se usa en inventario
	**/
    public function actionInventario(){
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

            $Bodegas = Bodega::find()
				->where("bodega.activate=:bactivate", [":bactivate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_bodegas = [];
            foreach ($Bodegas as $key => $value) {
                $array_bodegas[$value->id_bodega] = $value->nombre;
            }

            return $this->render('Busqueda_inventario', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
				'array_bodegas' => $array_bodegas,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las partes creadas
	** Se usa en inventario
	**/
    public function actionListapartesinventario(){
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

			// Lista Bodegas y activos que se comportan como bodegas
            $EstructuraArbol = EstructuraArbol::find()
                ->andWhere(['activate' => 1])
                ->andWhere(['IN', 'id_arbol', [1,2]])
                ->orderBy('nombre')
            ->all();
            $array_bodega = [];
            foreach ($EstructuraArbol as $key => $value) {
				if($value->bodegas[0]['activate'] == 1 && $value->bodegas[0]['ubicacion_bodega'] == 0 && $value->bodegas[0]['id_bodega'] > 0){
					$array_bodega[$value->bodegas[0]['id_bodega']] = [
						'id_estructura_arbol' => $value->id_estructura_arbol,
						'nombre' => $value->bodegas[0]['nombre']
					];
				}
            }

			// Lista Ubicaciones
            $Bodega = Bodega::find()
                ->andWhere(['activate' => 1, 'id_arbol' => 2, 'ubicacion_bodega' => 1])
                ->orderBy('nombre')
            ->all();
            $array_ubicacion = [];
            foreach ($Bodega as $key => $value) {
				if($value->estructuraArbol->activate == 1){
					// echo "<pre>";
					// $padre = EstructuraArbol::findOne([$value->estructuraArbol->estructura_arbol_padre_id]);
					// print_r('Padre = '.$padre->attributes['nombre']);
					// print_r(' De ='.$value->nombre);
					$array_ubicacion[$value->estructuraArbol->estructura_arbol_padre_id][$value->id_bodega] = $value->nombre;
				}
            }

			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 9;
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
				// echo "<pre>";print_r($info);
				if(isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER SOLO UNA HOJA CON LA INFORMACIÓN";
				} 
				// else {echo "una hoja";}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas){
							if(trim($valores))
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				// echo "<pre>";print_r($array_data);die;

				// Validar información incluida en el archivo.
				$array_info_parte = [];
				foreach($array_data as $key => $data){
					// Validar referencia inteligente y extension de las partes incluidas en el archivo
					$Partes = Parte::find()
						->select('codigo')
						->innerJoin('parte_marca', "parte_marca.parte_id = parte.id_parte AND referencia_alterna = '".$data[1]."' AND parte_marca.activate = 1")
						->andWhere(['=', 'parte.activate', 1])
						->andWhere(['=', 'referencia_inteligente', $data[0]])
					->count();
					if($Partes == 0){
						$array_errores_archivo[] = "EN EL ARCHIVO HAY PARTES QUE NO EXISTEN <em class = 'text-danger'><u>".$data[0]." - ".$data[1]."</u></em> O ESTAN INACTIVAS";
					}

					// Validar fechas del archivo
					$valores = explode('-', $data[2]);
					if(strlen($valores[0]) <> 4 || count($valores ?? []) <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
						$array_errores_archivo[] = "VERIFIQUE LA FECHA TRANSACCIÓN <em class = 'text-danger'><u>".$data[2]."</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
					}

					// Validar fechas del archivo
					$valores = explode('-', $data[3]);
					if(strlen($valores[0]) <> 4 || count($valores ?? []) <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
						$array_errores_archivo[] = "VERIFIQUE LA FECHA CADUCIDAD <em class = 'text-danger'><u>".$data[3]."</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
					}

					$Bodega = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[5]])
					->count();
					if(empty($data[5]) || $Bodega == 0){
						$array_errores_archivo[] = "EN EL ARCHIVO HAY BODEGAS QUE NO EXISTEN <em class = 'text-danger'><u>".$data[0]." - ".$data[1]."</u></em> O ESTAN INACTIVAS";
					}

					$Ubicacion = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[6]])
					->count();
					if($data[6] && $Ubicacion == 0){
						$array_errores_archivo[] = "EN EL ARCHIVO HAY UBICACIONES QUE NO EXISTEN <em class = 'text-danger'><u>".$data[0]." - ".$data[1]."</u></em> O ESTAN INACTIVAS";
					}

					if(!is_numeric($data[7])){
						$array_errores_archivo[] = "EL VALOR DE EXISTENCIA <em class = 'text-danger'><u>".$data[7]."</u></em> DEBE SER UN NÚMERO";
					}else{
						if($data[7]<0){
							$array_errores_archivo[] = "EL VALOR DE EXISTENCIA <em class = 'text-danger'><u>".$data[7]."</u></em> DEBE SER MAYOR QUE CERO";
						}
					}

					if(!is_numeric($data[8])){
						$array_errores_archivo[] = "EL COSTO SIN IVA <em class = 'text-danger'><u>".$data[8]."</u></em> DEBE SER UN NÚMERO";
					}else{
						if($data[8]<0){
							$array_errores_archivo[] = "EL COSTO SIN IVA <em class = 'text-danger'><u>".$data[8]."</u></em> DEBE SER MAYOR QUE CERO";
						}
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}			

				// Actulizar datos en bd
				foreach($array_data as $key => $data){
					$Partes = ParteMarca::find()
						->innerJoin('parte', "parte_marca.parte_id = parte.id_parte AND referencia_alterna = '".$data[1]."' AND parte.activate = 1")
						->where("referencia_inteligente=:referencia_inteligente", [":referencia_inteligente" => $data[0]])
						->andWhere(['=', 'parte_marca.activate', 1])
					->One();

					$Bodega = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[5]])
					->One();

					$Ubicacion = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[6]])
					->One();

					// Inactivar las actualizaciones actuales de la parte
					if($data[4])
						Inventario::updateAll(['activate' => 0], 'id_parte_marca = '.$Partes->attributes['id_parte_marca']. ' AND id_bodega = '.$Bodega->attributes['id_bodega'].' AND lote = '.$data[4]);
					else
						Inventario::updateAll(['activate' => 0], 'id_parte_marca = '.$Partes->attributes['id_parte_marca']. ' AND id_bodega = '.$Bodega->attributes['id_bodega']);

					$Inventario = Inventario::find()
						->select('precio_con_iva')
						->andWhere(['=', 'id_parte_marca', $Partes->attributes['id_parte_marca']])
					->All();
					$array_costos[] = str_replace(',', '', $data[8]);
					foreach($Inventario AS $dataP){
						$array_costos[] = $dataP->precio_con_iva;
					}

					$costo_promedio = array_sum($array_costos) / count($array_costos ?? []);

					$Iva = ParteParteAtributo::find()
						->innerJoin('parte_atributo', "parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_parte_atributo.activate = 1")
						->where("parte_atributo.codigo=:codigo", [":codigo" => 'IVA'])
						->andWhere(['=', 'parte_parte_atributo.id_parte_marca', $Partes->attributes['id_parte_marca']])					
						->andWhere(['=', 'parte_atributo.id_empresa', Yii::$app->user->identity->id_empresa])
						->andWhere(['=', 'parte_atributo.activate', 1])
					->One();

					$Inventario = new Inventario;
					$Inventario->id_parte_marca = $Partes->attributes['id_parte_marca'];
					$Inventario->fecha_transaccion = $data[2];
					$Inventario->fecha_caducidad = $data[3];
					$Inventario->id_bodega = $Bodega->attributes['id_bodega'];
					$Inventario->id_ubicacion = $Ubicacion->attributes['id_bodega'];
					$Inventario->lote = $data[4];
					$Inventario->costo_promedio = $costo_promedio?$costo_promedio:0;
					$Inventario->iva = $Iva->attributes['valor']?$Iva->attributes['valor']:0;
					$Inventario->precio_con_iva = $data[8];
					$Inventario->cantidad_inventario = $data[7];
					$Inventario->usuario_id = Yii::$app->user->id;
					$Inventario->fecha_creacion = date('Y-m-d H:i:s');
					$Inventario->activate = 1;
					if(!$Inventario->save()){
						Yii::error("No se pudo crear la inventario: " . print_r($Inventario->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar el inventario.</label>'));
						exit;
					}
				}

				$transaction->commit();
			}

			$parametros = Yii::$app->request->queryParams;

			// echo "<pre>post = ";print_r(Yii::$app->request->post());
			// echo "<pre>parametros = ";print_r($parametros);
			// die;

			if(Yii::$app->request->post('parametros')){
				$data = json_decode(base64_decode(Yii::$app->request->post('parametros')));
				// $data->id_parte = Yii::$app->request->post('id_parte');
				// echo "<pre>data = ";print_r($data);die;

				$array_data_post = [];
				if($data->ParteInventarioSearch){
					foreach($data->ParteInventarioSearch AS $key => $valores){
						$array_data_post[$key] = $valores;
					}
					$id_bodega = Yii::$app->request->post('id_bodega')?Yii::$app->request->post('id_bodega'):null;
					$array_data_post['or'] = ['id_parte' => Yii::$app->request->post('id_parte')];
					// echo "<pre>array_data_post = ";print_r($array_data_post);die;
				}
				$_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] = $array_data_post;
			}else{
				if(Yii::$app->request->post())
					$_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();
			}

			foreach($_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] AS $key => $value){
			// foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['ParteInventarioSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new ParteInventarioSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listapartes', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista partes Inventario',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'array_bodega' => $array_bodega,
				'array_ubicacion' => $array_ubicacion,
				'id_bodega' => Yii::$app->request->post('id_bodega'),
				'parametros' => $parametros,
				// 'lista_partes' => array_values((new Consultas)->listadoPartes()),
				'lista_partes' => $partes = Parte::find()
									->select('id_parte, referencia_principal, referencia_inteligente, nombre_fabricante, nombre')
									->asArray()
								->All(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Formulario lista las partes creadas
	** Se usa en inventario
	**/
    public function actionConsultainventarioactivo(){
        try {
			date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

			// echo "<pre>post = ";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post('id_parte')){
				return json_encode((new consultas)->inventarioActivoParte(Yii::$app->request->post('id_parte'), Yii::$app->request->post('id_bodega'), Yii::$app->request->post('nueva_parte')));
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No hay información</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
	** actualización individual existencia de una parte dada
	** Se usa en inventario
    **/
	public function actionActualizarexistencia(){
        try {
			date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post()){
				// echo "<pre>";print_r(Yii::$app->request->post('informacion'));  die;

				foreach(Yii::$app->request->post('informacion')['requeridos'] AS $id_campo => $datos){
					if(is_array($datos)){
						// validar que la parte tenga por lo menos una extension osea tenga una parte marca
						if(!$id_campo){
							return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la existencia.<br/> Error en la creación de la parte</label>'));                
							exit;
						}

						foreach($datos AS $campo => $valor){
							// echo "valor = $valor";
							if($valor == 0){
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar la existencia.<br/><small class="text-danger"><b><em>La información digitada no es válida. Debe ser mayor a Cero.</em></b><small></label>'));                
								exit;
							}

							if(!$valor || (is_numeric($valor) && $valor < 1)){
								// Yii::error("Información no válida en campo: " . print_r($campo, true), "error", "application.controller.SuministrosController");
								return json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar la existencia.<br/><small class="text-danger"<b><em>>La Información digitada no es válida.</em></b></small></label>'));                
								exit;
							}
						}
					}else{
						if(!$datos || (is_numeric($datos) && $datos < 1)){
							// Yii::error("Información no válida en campo: " . print_r($id_campo, true), "error", "application.controller.SuministrosController");
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar la existencia.<br/><small class="text-danger"><b><em>Información digitada no es válida.</em></b></small></label>'));                
							exit;
						}
					}
				}

				foreach(Yii::$app->request->post('informacion')['requeridos'] AS $id_campo => $datos){
					if(is_array($datos)){
						$partes_data = explode('_',$id_campo);
						// echo "<pre>";print_r($partes_data);
						$id_parte_marca = $datos['id'];

						$count = count($partes_data ?? []);
						if($count > 1){
							$id_activo = $partes_data[0];
						}

						// Inactivar las actualizaciones actuales de la parte
						if(Yii::$app->request->post('informacion')['no_requeridos'][$id_campo]['lote-'.$id_campo])
							Inventario::updateAll(['activate' => 0], 'id_parte_marca = '.$id_parte_marca. ' AND id_bodega = '.$datos['bodega-'.$id_campo].' AND lote = '.Yii::$app->request->post('informacion')['no_requeridos'][$id_campo]['lote-'.$id_campo]);
						else
							Inventario::updateAll(['activate' => 0], 'id_parte_marca = '.$id_parte_marca. ' AND id_bodega = '.$datos['bodega-'.$id_campo]);

						$Inventario = Inventario::find()
							->select('precio_con_iva')
							->andWhere(['=', 'id_parte_marca', $id_parte_marca])
						->All();
						$array_costos[] = str_replace(',', '', $datos['costo_con_iva-'.$id_campo]);
						foreach($Inventario AS $data){
							$array_costos[] = $data->precio_con_iva;
						}
						$costo_promedio = array_sum($array_costos) /count($array_costos ?? []);

						$Iva = ParteParteAtributo::find()
							->innerJoin('parte_atributo', "parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_parte_atributo.activate = 1")
							->where("parte_atributo.codigo=:codigo", [":codigo" => 'IVA'])
							->andWhere(['=', 'parte_parte_atributo.id_parte_marca', $id_parte_marca])
							->andWhere(['=', 'parte_atributo.id_empresa', Yii::$app->user->identity->id_empresa])
							->andWhere(['=', 'parte_atributo.activate', 1])
						->One();

						// Crear nueva actualización de la parte
						$Inventario = new Inventario;
						$Inventario->fecha_transaccion = date('Y-m-d H:i:s');
						// $Inventario->consecutivo_alterno = Yii::$app->request->post('informacion')['consecutivo_alterno'];
						$Inventario->id_parte_marca = $id_parte_marca;
						$Inventario->lote = Yii::$app->request->post('informacion')['no_requeridos'][$id_campo]['lote-'.$id_campo];
						$Inventario->fecha_caducidad = $datos['fecha_caducidad-'.$id_campo]?$datos['fecha_caducidad-'.$id_campo]:Yii::$app->request->post('informacion')['no_requeridos'][$id_campo]['fecha_caducidad-'.$id_campo];
						$Inventario->id_bodega = $datos['bodega-'.$id_campo];
						$Inventario->id_ubicacion = $datos['ubicacion-'.$id_campo]?$datos['ubicacion-'.$id_campo]:null;
						$Inventario->costo_promedio = $costo_promedio?$costo_promedio:str_replace(',', '', $datos['costo_con_iva-'.$id_campo]);
						$Inventario->iva = $Iva->attributes['valor']?$Iva->attributes['valor']:0;
						$Inventario->precio_con_iva = str_replace(',', '', $datos['costo_con_iva-'.$id_campo]);
						$Inventario->cantidad_inventario = str_replace(',', '', $datos['valor_inventario-'.$id_campo]);
						$Inventario->usuario_id = Yii::$app->user->id;
						$Inventario->fecha_creacion = date('Y-m-d H:i:s');
						$Inventario->activate = 1;
						if(!$Inventario->save()){
							Yii::error("No se pudo crear la inventario: " . print_r($Inventario->getErrors(), true), "error", "application.controller.SuministrosController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar el inventario.</label>'));
							exit;
						}
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>El inventario se actualizó correctamente</label>'));
				exit;
			}else{
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label>no se envió información para la actualización</label>'));                
				exit;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			return json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar información</label>'));
        }
	}

	/**
	** Formulario  para  busqueda avanzada requisión
	** Se usa en requision de materiales
	**/
    public function actionRequisicionmateriales(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_requisicion', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las requisiones creadas
	** Se usa en requision de materiales
	**/
    public function actionListarequisiciones(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

            if(Yii::$app->request->post())
                $_SESSION['param_busqueda_lista_requisiciones_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			$params = $_SESSION['param_busqueda_lista_requisiciones_'.Yii::$app->user->identity->id_usuario];

			foreach($params AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>params ";print_r($params);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listarequisiciones', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista requisiciones',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
                'datos' => $params,
				// 'importaciondocumentos' => isset(Yii::$app->params['consumo_ws_siesa'])?$this->actionActualizarrequisiciones():null, // Actualizar salidas alamcen sistema financiero integrado

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionListaots(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post());

			if(Yii::$app->request->post('id_detalle_transaccion_parte')){
				$id_activo = DetalleTransaccionParte::findOne(Yii::$app->request->post('id_detalle_transaccion_parte'))->activo_id;
				$parametros_busqueda['id_activo'] = $id_activo;
				$items = (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda, $permisos, Yii::$app->params['id_area_gestion_activos']);
			}else{
				$ordenTrabajo = OrdenTrabajo::find()
					->distinct()
					->select('orden_trabajo.id_orden_trabajo, orden_trabajo.observacion')
					->innerJoin('orden_trabajo_estado','orden_trabajo.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo 
						AND orden_trabajo_estado.id_estado IN ('.Yii::$app->params['estado_abierto'].','.Yii::$app->params['estado_ejecucion'].','.Yii::$app->params['estado_planeacion'].','.Yii::$app->params['estado_programacion'].') AND orden_trabajo_estado.activate = 1'
					)
					->innerJoin('tarea','tarea.id_orden_trabajo = orden_trabajo.id_orden_trabajo and tarea.activate=1')
					->where('orden_trabajo.id_area=:id_area AND orden_trabajo.activate=:activate', [':id_area' => Yii::$app->params['id_area_gestion_activos'], ':activate' => 1])
				->All();
				// print_r($ordenTrabajo);
				$items = [];
				foreach($ordenTrabajo AS $data){
					// print_r($data->ordenTrabajoEstados);die;
					$fecha_inicio = null;$fecha_fin = null;$estado = null;
					foreach($data->ordenTrabajoEstados AS $dordenestados){
						if($dordenestados->activate == 1){
							$fecha_inicio = $dordenestados->fecha_inicio;
							$fecha_fin = $dordenestados->fecha_fin;
							$estado = $dordenestados->estado->nombre;
						}
					}

					$items[] = [
						'id_orden_trabajo' => $data->id_orden_trabajo,
						'activo' => $data->tareas[0]->activo->codigo,
						'estado' => $estado,
						'observacion' => $data->observacion,
						'fecha_inicio' => $fecha_inicio,
						'fecha_fin' => $fecha_fin,
						// '' =>,
					];
				}

				// print_r($items);
				// die('-');
			}
			
			return $this->renderAjax('ListaOtsAbiertas', [
				'items' => $items,
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.SuministrosController");
            $transaction->rollback();
        }
	}

	/**
	** Formulario  para  busqueda avanzada requisión
	** Se usa en solicitud de compra
	**/
    public function actionSolicitudcompra(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

            return $this->render('Busqueda_solicitudcompra', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las solicitudes de compra creadas
	** Se usa en solicitud de compra
	**/
    public function actionListasolicitudcompra(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_solicitudcompra, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros[$key] = $value;
			}
			// echo "<pre>";print_r(Yii::$app->request->post());die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listasolicitudcompra', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista solicitudes compra',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos, Yii::$app->params['id_area_gestion_activos']),
                'datos' => Yii::$app->request->post(),
				'importaciondocumentos' => isset(Yii::$app->params['consumo_ws_siesa'])?$this->actionActualizarrequisiciones():null, // Actualizar salidas alamcen sistema financiero integrado

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada cotizacion
	** Se usa en requision de materiales
	**/
    public function actionCotizacion(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_cotizacion, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_cotizacion', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las cotizaciones creadas
	** Se usa en cotizaciones
	**/
    public function actionListacotizaciones(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_cotizacion, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];			

			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listacotizaciones', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista cotizaciones',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada orden compra
	** Se usa en orden compra
	**/
    public function actionOrdencompra(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_ordencompra, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_ordencompra', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las ordenes de compra creadas
	** Se usa en ordenes de compra
	**/
    public function actionListaordenescompra(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_ordencompra, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listaordenescompra', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista órden compra',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada remisiones
	** Se usa en remisiones
	**/
    public function actionRemision(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_remision, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_remision', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las remisiones creadas
	** Se usa en remisiones
	**/
    public function actionListaremisiones(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_remision, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listaremisiones', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista remisiones',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada facturas
	** Se usa en factura
	**/
    public function actionFactura(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

            return $this->render('Busqueda_factura', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las facturas creadas
	** Se usa en facturas
	**/
    public function actionListafacturas(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_factura, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listafacturas', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista facturas',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada entradas almacen
	** Se usa en entradas almacen
	**/
    public function actionEntradaalmacen(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_entradaalmacen, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_entradaalmacen', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las entradas almacen creadas
	** Se usa en entradas almacen
	**/
    public function actionListaentradasalmacen(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_entradaalmacen, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listaentradasalmacen', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista entrada almacén',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para busqueda avanzada lista de suministros
	** Se usa en lista suministros
	**/
    public function actionListasuministro(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

            return $this->render('Busqueda_listasuministro', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las lista de suministros creadas
	** Se usa en lista suministros
	**/
    public function actionListalistasuministro(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_listasuministro, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listasuministros', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista suministros',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada salidas almacen
	** Se usa en salidas almacen
	**/
    public function actionSalidaalmacen(){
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

			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			foreach ($Partes as $key => $value) {
				$array_general_parte[$value->id_parte] = TRIM($value->referencia_inteligente).' - '.TRIM($value->nombre);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_salidaalmacen, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_salidaalmacen', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
				'array_general_parte' => $array_general_parte,
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las salidas almacen creadas
	** Se usa en salidas almacen
	**/
    public function actionListasalidasalmacen(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_salidaalmacen, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

            if(Yii::$app->request->post())
                $_SESSION['param_busqueda_lista_salidasalmacen_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			$params = $_SESSION['param_busqueda_lista_salidasalmacen_'.Yii::$app->user->identity->id_usuario];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listasalidasalmacen', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista salida almacén',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos, Yii::$app->params['id_area_gestion_activos']),
				'importaciondocumentos' => isset(Yii::$app->params['consumo_ws_siesa'])?$this->actionActualizarsalidasAlmacen():null, // Actualizar salidas alamcen sistema financiero integrado
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada translados
	** Se usa en translados
	**/
    public function actionTranslado(){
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

            $Bodegas = Bodega::find()
				->where("bodega.activate=:bactivate", [":bactivate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_bodegas = [];
            foreach ($Bodegas as $key => $value) {
                $array_bodegas[$value->id_bodega] = $value->nombre;
            }

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_translado, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_translado', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'array_bodegas' => $array_bodegas,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista los translados creados
	** Se usa en translados
	**/
    public function actionListatranslados(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_translado, 'uso' => 'PARTE']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listatranslados', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista translados',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario  para  busqueda avanzada transaccion salidas activo
	** Se usa en salidas activo
	**/
    public function actionSalidaactivo(){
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

            return $this->render('Busqueda_salidaactivo', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', null, '1,0'),
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista las salidas activo creadas
	** Se usa en salidas activo
	**/
    public function actionListasalidasactivo(){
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

			// Se toman solo los estados de uso(2) que es tarea
			$EstadoControlActivos = EstadoControlActivos::find()
				->where("activate=:activate", [":activate" => 1])
				->andWhere(['estado_control_activos.uso' => 2])	// Se toman solo los estados de uso(2) que es tarea
				->All();
			$array_estadocontrolactivos = [];
			foreach ($EstadoControlActivos as $key => $value) {
				$array_estadocontrolactivos[$value['id_estado_control_activos']] = 	TRIM($value['nombre']);
			}


			// Se toman solo los estados de uso(1) que es activo
            $array_motivo = [];
			$data_motivo_transaccion = MotivoTransaccion::find()
				->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [ ":uso" => 1, ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_motivo_transaccion AS $dataMotivo){
				$array_motivo[$dataMotivo->id_motivo_transaccion] =  TRIM($dataMotivo->nombre);
			}


			$this->actionCargarCodigosActivo();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_salidaactivo, 'uso' => 'ACTIVO']);
			// echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listasalidasactivo', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista salida activo',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos, Yii::$app->params['id_area_gestion_activos']),
				'array_estadocontrolactivos' => $array_estadocontrolactivos,
				'array_motivo' => $array_motivo,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Se define los formatos para documentos transacción activo
	** Se usa en transacciones suministros transacciones realizadas activos
	**/
    public function actionFormatosactivo(){
        try {
            date_default_timezone_set('America/Bogota');
            Yii::$app->response->format = Response::FORMAT_JSON;

            // echo "<pre>";print_r(Yii::$app->request->post()); die;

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

            $DetalleTransaccion = DetalleTransaccion::find()
				->Where('id_detalle_transaccion=:id_detalle_transaccion',['id_detalle_transaccion' => Yii::$app->request->post('id_detalle_transaccion')])
            ->One();
			$array_data_transaccion = [];
			foreach($DetalleTransaccion AS $key => $data){
				$array_data_transaccion[$key] = $data;
			}

			foreach($DetalleTransaccion->contenidoTransaccions AS $dataConTra){
				if($dataConTra->activate == 1){
					foreach($dataConTra AS $key => $valor){
						$array_data_transaccion[$key] = $valor;
					}

					if($dataConTra->activo_id){
						$activo = Activo::findOne([$dataConTra->activo_id]);
						$dataActivo[] = ['idactivo' => $activo->attributes['id_activo'] ,'nomactivo' => $activo->attributes['nombre']];
					}
				}
			}

			// echo "<pre>array_data_transaccion => ";print_r($array_data_transaccion);

			$BodegaOrigen = Bodega::findOne([$DetalleTransaccion->bodega_origen_id]);
			$dataBodegaOrigen = ['id' => $BodegaOrigen->attributes['id_bodega'] ,'nombre' => $BodegaOrigen->attributes['nombre']];

			$BodegaDestino = Bodega::findOne([$DetalleTransaccion->bodega_destino_id]);
			$dataBodegaDestino = ['id' => $BodegaDestino->attributes['id_bodega'] ,'nombre' => $BodegaDestino->attributes['nombre']];

			$data_motivo_transaccion = MotivoTransaccion::find()
				->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [ ":uso" => 1, ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_motivo_transaccion AS $dataMotivo){
				$array_motivo[$dataMotivo->id_motivo_transaccion] = [
					'value_opcion' => $dataMotivo->id_motivo_transaccion, 
					'texto_opcion' => $dataMotivo->nombre
				];
			}

            $array_campos = [];
			$this->actionCargarCodigosActivo();
			$objetos = new ControlactivosController(null, null);
			switch (Yii::$app->request->post('d')[0]['codigo']) {
				// case $this->cod_requisicionactivo:
				// /*******************************REQUISICIÓN DE ACTIVOS************************************/
					// $data = $array_campos[] = $objetos->requisicionactivo($dataActivo, $array_empleados);
					// break;
				// case $this->cod_remisionactivo:
				// /*******************************REMISIÓN DE ACTIVOS************************************/
					// // $array_data_transaccion['ContenidoTransaccion'][$pos]['cantidad_ordencompra'] = $cantidad;
					// break;
				case $this->cod_salidaactivo:
				/*******************************DOCUMENTO SALIDA ACTIVO*********************************************/
					$data = $objetos->salida_almacen($dataBodegaOrigen, $dataBodegaDestino , $array_estadocontrolactivos, $dataActivo, $array_empleados);
					break;
				// case $this->cod_entradaactivo:
				// /*******************************DOCUMENTO ENTRADA ACTIVO*********************************************/
					// $data = $objetos->entrada_almacen($dataBodegaOrigen, $dataBodegaDestino, $array_estadocontrolactivos, $dataActivo, $array_empleados);
					// break;
			}

			// Se relaciona los nombre de los campos que vienen de la consulta versus los de los campos para cargar la información correspondiente
			// Se construye de esta forma para que los campos solo se administren desde control de activos.
			$array_campos_equivalentes = [
				'id_transaccion' => 'id_detalle_transaccion',
				'consecutivo' => 'codigo_doc',	
				'ubicacion_origen' => 'bodega_origen_id',	
				'ubicacion_destino' => 'bodega_destino_id',
				'fecha_transaccion' => 'fecha_transaccion',
				'revisa_aprueba' => 'usuario_revisa_aprueba_id',
				'persona_entrega' => 'empleado_entrega_id',
				'Observaciones' => 'observacion_transaccion',
				// 'id_transaccion' => 'id_tipo_transaccion',
				'estado_activo' => 'id_estado_control_activos',
				'activo' => 'activo_id',
				'motivo_salida' => 'motivo_id',
				'calidad_repuesto' => 'id_calidad_repuesto',
				'marca_remanofactura' => 'marca_remanofactura',
				'nro_ot' => 'orden_trabajo_id',
			];
			// echo "<pre>array_campos_equivalentes => ";print_r($array_campos_equivalentes);
 
			// echo "<pre>data => ";print_r($data);die;
			foreach ($data as $key => $value) {
				// Carga en campos información de la transaccion
				foreach($value AS $key1 => $value1){
					// echo "\n<pre>$value1[nombre_campo] => ".$array_campos_equivalentes[$value1['nombre_campo']].'	= '.$array_data_transaccion[$array_campos_equivalentes[$value1['nombre_campo']]];
					if($array_campos_equivalentes[$value1['nombre_campo']]){
						$value[$key1]['valor_campo'] = $array_data_transaccion[$array_campos_equivalentes[$value1['nombre_campo']]];
					}

					if($value1['nombre_campo'] == 'nro_ot'){
						$value[$key1]['tipo_campo_campo'] = 'label';
					}

					if($value1['nombre_campo'] == 'ubicacion_origen'){
						$value[$key1]['valor_campo'] = $dataBodegaOrigen['nombre'];
					}

					if($value1['nombre_campo'] == 'ubicacion_destino'){
						$value[$key1]['valor_campo'] = $dataBodegaDestino['nombre'];
					}

					if($value1['nombre_campo'] == 'activo'){
						$activo = Activo::findOne([$array_data_transaccion[$array_campos_equivalentes[$value1['nombre_campo']]]]);
						$value[$key1]['valor_campo'] = $activo->attributes['codigo'];
					}

					if($value1['nombre_campo'] == 'calidad_repuesto'){
						$calidad_repuesto = CalidadRepuesto::findOne([$array_data_transaccion[$array_campos_equivalentes[$value1['nombre_campo']]]]);
						$value[$key1]['valor_campo'] = $calidad_repuesto->attributes['nombre'];
					}
				}

                $array_campos[$key] = $value;
            }
			// echo "<pre>array_campos =>";print_r($array_campos);die;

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

                return $this->renderAjax('formato_movimientos_activos', [
                    'array_documentos' => $array_data,
                    'accion' => Yii::$app->request->post('accion'),
                ]);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Se editan los documentos transacción activo
	** Se usa en transacciones suministros transacciones realizadas activos
	**/
    public function actionEdicion_documento_transaccion(){
        try {
			// echo "<pre>array_campos =>";print_r(Yii::$app->request->post());die;
			if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();

				//--------------------Se edita documento principal
				$detalle_transaccion = DetalleTransaccion::findOne([Yii::$app->request->post('id_transaccion')]);
				$detalle_transaccion->fecha_transaccion = Yii::$app->request->post('fecha_transaccion');
				$detalle_transaccion->id_estado_control_activos = Yii::$app->request->post('estado_activo');
				$detalle_transaccion->usuario_revisa_aprueba_id = Yii::$app->request->post('revisa_aprueba');
				$detalle_transaccion->empleado_entrega_id = Yii::$app->request->post('persona_entrega');
				$detalle_transaccion->observacion_transaccion = Yii::$app->request->post('Observaciones');
				if(!$detalle_transaccion->save()){
					Yii::error("No se pudo pudo editar el detalle transacción: " . print_r($detalle_transaccion->getErrors(), true), "error", "application.controller.ParametrosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo editar la transaccion '.Yii::$app->request->post('id_transaccion')));exit;
				}

				$contenido_transaccion = ContenidoTransaccion::findOne(['id_detalle_transaccion' => Yii::$app->request->post('id_transaccion')]);
				$contenido_transaccion->motivo_id = Yii::$app->request->post('motivo_salida');
				if(!$contenido_transaccion->save()){
					Yii::error("No se pudo pudo editar el contenido transacción: " . print_r($contenido_transaccion->getErrors(), true), "error", "application.controller.ParametrosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo editar la transaccion '.Yii::$app->request->post('id_transaccion')));exit;
				}

				//--------------------Se edita documento secundario
				$detalle_transaccion = DetalleTransaccion::findOne(['detalle_transaccion_padre_id' => Yii::$app->request->post('id_transaccion')]);
				$detalle_transaccion->fecha_transaccion = Yii::$app->request->post('fecha_transaccion');
				$detalle_transaccion->id_estado_control_activos = Yii::$app->request->post('estado_activo');
				$detalle_transaccion->usuario_revisa_aprueba_id = Yii::$app->request->post('revisa_aprueba');
				$detalle_transaccion->empleado_entrega_id = Yii::$app->request->post('persona_entrega');
				$detalle_transaccion->observacion_transaccion = Yii::$app->request->post('Observaciones');
				if(!$detalle_transaccion->save()){
					Yii::error("No se pudo pudo editar el detalle transacción: " . print_r($detalle_transaccion->getErrors(), true), "error", "application.controller.ParametrosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo editar la transaccion '.Yii::$app->request->post('id_transaccion')));exit;
				}

				$contenido_transaccion = ContenidoTransaccion::findOne(['id_detalle_transaccion' => $detalle_transaccion->attributes['id_detalle_transaccion']]);
				$contenido_transaccion->motivo_id = Yii::$app->request->post('motivo_salida');
				if(!$contenido_transaccion->save()){
					Yii::error("No se pudo pudo editar el contenido transacción: " . print_r($contenido_transaccion->getErrors(), true), "error", "application.controller.ParametrosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'No se pudo editar la transaccion '.Yii::$app->request->post('id_transaccion')));exit;
				}

				$transaction->commit();
				echo json_encode(array('success' => 1, 'msg' => '<label>La transacción <em><u>'.Yii::$app->request->post('id_transaccion').'</u></em> se edito correctamente.</label>'));exit;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Se define los formatos para documentos transacción
	** Se usa en requision de materiales
	**/
    public function actionFormatos(){
        try {
            date_default_timezone_set('America/Bogota');
			$this->actionCargarCodigos();
            Yii::$app->response->format = Response::FORMAT_JSON;
			$origen = Yii::$app->request->post('origen');

			// Si se envia id_orden_trabajo desde modulo planeacion ot
            if (Yii::$app->request->post('id_orden_trabajo')) {
                // echo '<pre>';print_r(Yii::$app->request->post());  die;

				$array_data_transaccion['accion'] = Yii::$app->request->post('accion');
/*
				// Validar estado orden de trabajo, Debe estar en estado planeacion o ejecucion
				$ot = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'), 'activate' => 1]);
				if($ot->attributes['id_estado'] <> Yii::$app->params['estado_planeacion'] && $ot->attributes['id_estado'] <> Yii::$app->params['ejecucion']){
					echo json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo debe estar planeado.</label>'));exit;
				}
*/
				$Tareas = Tarea::find()
					->innerJoin ('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> '.Yii::$app->params['estado_abierto'])
					->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo')])
				->All();

				if(!$Tareas){
					echo json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo debe tareas en estado '.Yii::$app->request->post('proceso').'.</label>'));exit;
				}

				if(Yii::$app->request->post('clase') == 'herramientas'){
					// herramientas asociadas en la planeación a la tarea
					foreach($Tareas AS $dataTareas){
						$array_data_transaccion['DetalleTransaccionParte'] = [
							'consecutivo' => $this->cod_requisicion.'-XXXX',
							'fecha_transaccion' => date('Y-m-d'),
							'prioridad_id' => $dataTareas->id_prioridad,
							'id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'],
							'activo' => $dataTareas->id_activo,
							'motivo_salida' => ConceptoTransaccion::findOne(['codigo' => Yii::$app->params['cod_concepto_transaccion_requisicion_parte_ot']])->attributes['id_concepto_transaccion'],
							'fecha_requerido' => $dataTareas->fecha_inicio,
							'nro_ot' => Yii::$app->request->post('id_orden_trabajo'),
							'proveedor_id' => null,
							'observaciones' => 'ROT generada en el proceso de '.Yii::$app->request->post('proceso').' orden de trabajo',
							'aprobacion_documento' => 1,
						];

						$herramientasTarea = TareaHerramienta::find()
							->where("id_tarea=:id_tarea AND activate=:activate AND aprobado=:aprobado", [":id_tarea" => $dataTareas->id_tarea, ':aprobado' => 1, ':activate' => 1])
						->All();
						foreach($herramientasTarea AS $dataHerramientasTarea){
							$referencia_inteligente = $dataHerramientasTarea->herramienta->parte->referencia_inteligente;

							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$cantidad = $dataHerramientasTarea->cantidad_planeacion;
							}

							if(Yii::$app->request->post('proceso') == 'programacion'){
								$cantidad = $dataHerramientasTarea->cantidad_programacion;
							}

							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$cantidad = $dataHerramientasTarea->cantidad_ejecucion;
							}

							$inventario = (new Consultas)->inventarioInfomante($dataHerramientasTarea->herramienta->id_parte, 'bodegas_busqueda_herramientas');
							// Se obtiene id_parte_marca de la marcas
							$cantinventario = 0;
							$id_parte_marca = null;
							foreach($dataHerramientasTarea->herramienta->parte->parteMarcas AS $datapartemarca){
								if($datapartemarca->activate == 1){
									if($inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'] >= $cantidad){
										$id_parte_marca = $datapartemarca->id_parte_marca;
										$referencia_alterna = $datapartemarca->referencia_alterna;
										$marca = $datapartemarca->marca->nombre;
										$cantinventario+=$inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'];
									}
								}
							}

// echo "<pre>cantinventario = ";print_r($cantinventario);
// echo "<pre>id_parte_marca = ";print_r($id_parte_marca);
// echo "<pre>referencia_inteligente = ";print_r($referencia_inteligente);
// echo "<pre>referencia_alterna = ";print_r($referencia_alterna);
// echo "<pre>inventario = ";print_r($inventario);

							// Verificar que la herramienta no tenga salidas de almacen
							$DetalleTransaccionParte = DetalleTransaccionParte::find()
								->InnerJoin('contenido_transaccion_parte','contenido_transaccion_parte.id_contenido_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.activate = 1')
								->where('detalle_transaccion_parte.id_tipo_transaccion=:id_tipo_transaccion 
										AND orden_trabajo_id=:orden_trabajo_id 
										AND parte_marca_id=:parte_marca_id 
										AND detalle_transaccion_parte.activate=:activate
								',[
									':id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'],
									':orden_trabajo_id' => $dataTareas->id_orden_trabajo,
									':parte_marca_id' => $id_parte_marca,
									':activate' => 1
								])
							->One();
							// Consultar si la orden ya tiene una Salida 
							if($DetalleTransaccionParte){
								$descartar = 'S';
							}else{
								$descartar = 'N';
								if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
									$objetos = new FuncionesController();
									$resp = json_decode($objetos->disponibilidadWSSIESA());
									// echo "<pre>";print_r($resp);die('fin');
									if($resp->success == 0){
										Yii::error($resp->msg, "error", "application.controller.SuministrosController");
										return '<div class="alert alert-danger"><label>'.$resp->msg.'</label></div>';exit();
									}
									
									$id_estado = 1;
									$parametros = "
										<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
										<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
										<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
										<p_ref>".TRIM($referencia_inteligente)."</p_ref>
										<p_ext>".TRIM(htmlspecialchars($referencia_alterna))."</p_ext>
										<p_est>".$id_estado."</p_est>
										<p_tar>".$dataTareas->id_tarea."</p_tar>
									";
// echo '---'.$parametros;
									$objetos = new SuministrosController(null, null);
									$resp = $objetos->consultaSIESA($parametros, 'SALIDAALMACENPAOT');
									$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
									// echo "<pre>resp = ";print_r($resp);die;
									if($resp['f350_consec_docto']){
										$descartar = 'S';
									}
								}
							}

							if($descartar == 'N'){
								if (!isset($inventario)) {
									Yii::error("error consulta inventario herramientas SIESA para : " . print_r($dataHerramientasTarea->id_herramienta, true), "error", "application.controller.SuministrosController");

									return $this->renderAjax('formato_movimientos', [
										'array_documentos' => [],
										'array_data_proveedor' => [],
										'permisos' => [],
										'rot' => 'S',
										'rot_existente' => 'S',
										'error_siesa' => 'S',
									]);
									exit;
								}

								// Consulta centro de costo del activo involucrado
								$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataTareas->activo->id_ubicacion, 'activate' => 1]);

								$array_data_transaccion['ContenidoTransaccionParte'][] = [
									// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
									'id_tarea' => $dataHerramientasTarea->id_tarea,
									'identificador' => $id_parte_marca,
									'nombre' => $dataHerramientasTarea->herramienta->parte->nombre,
									'referencia_inteligente' => $referencia_inteligente,
									'marca' => $marca,
									'extension' => $referencia_alterna,
									'descripcion_extension' => null, // $ParteMarca->attributes['descripcion_extension'],
									'unidad_medida' => $dataHerramientasTarea->herramienta->parte->unidadMedidaCompra->attributes['nombre'],
									'cantidad' => $cantidad,
									'activo_id' => $dataTareas->id_activo,
									'id_centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
									// 'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
									// 'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
									// 'valor_garantia' => $dataConTra->attributes['valor_garantia'],
									// 'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
									// 'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
									// 'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
									'cantidad_requerida' => $cantidad,
									'cantidad_solicitada' => $cantidad,
									'cantidad_inventario' => $cantinventario, // Consulta cantidad inventario de parte 
								];
							}
						}
					}

					// herramientas asociadas en la planeación a la orden de trabajo
					$HerramientasOT = OrdenTrabajoHerramienta::find()
						->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate AND aprobado=:aprobado", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo'), ':aprobado' => 1, ':activate' => 1])
					->All();
					// echo "<pre>";print_r($HerramientasOT); // die;
					foreach($HerramientasOT AS $dataHerramientasOt){
						if(Yii::$app->request->post('proceso') == 'planeacion'){
							$cantidad = $dataHerramientasOt->cantidad_planeacion;
						}

						if(Yii::$app->request->post('proceso') == 'programacion'){
							$cantidad = $dataHerramientasOt->cantidad_programacion;
						}

						if(Yii::$app->request->post('proceso') == 'ejecucion'){
							$cantidad = $dataHerramientasOt->cantidad_ejecucion;
						}

						$inventario = (new Consultas)->inventarioInfomante($dataHerramientasOt->herramienta->id_parte, 'bodegas_busqueda_herramientas');
						$referencia_inteligente = $dataHerramientasOt->herramienta->parte->referencia_inteligente;
						
						// Se obtiene id_parte_marca de la marcas
						$cantinventario = 0;
						$id_parte_marca = null;
						foreach($dataHerramientasOt->herramienta->parte->parteMarcas AS $datapartemarca){
							if($datapartemarca->activate == 1){
								$id_parte_marca = $datapartemarca->id_parte_marca;
								$referencia_alterna = $datapartemarca->referencia_alterna;
								$marca = $datapartemarca->marca->nombre;
								$cantinventario+=$inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'];
							}
						}
											
						// Verificar que la herramienta no tenga salidas de almacen
						$DetalleTransaccionParte = DetalleTransaccionParte::find()
							->InnerJoin('contenido_transaccion_parte','contenido_transaccion_parte.id_contenido_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.activate = 1')
							->where('detalle_transaccion_parte.id_tipo_transaccion=:id_tipo_transaccion 
									AND orden_trabajo_id=:orden_trabajo_id 
									AND parte_marca_id=:parte_marca_id 
									AND detalle_transaccion_parte.activate=:activate
							',[
								':id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'],
								':orden_trabajo_id' => $dataTareas->id_orden_trabajo,
								':parte_marca_id' => $id_parte_marca,
								':activate' => 1
							])
						->One();
						// Consultar si la orden ya tiene una Salida 
						if($DetalleTransaccionParte){
							$descartar = 'S';
						}else{
							$descartar = 'N';
							if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
								$id_estado = 1;
								$parametros = "
									<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
									<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
									<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
										<p_ref>".TRIM($referencia_inteligente)."</p_ref>
										<p_ext>".TRIM(htmlspecialchars($referencia_alterna))."</p_ext>
										<p_est>".$id_estado."</p_est>
									<p_tar>%</p_tar>
								";

								$objetos = new SuministrosController(null, null);
								$resp = $objetos->consultaSIESA($parametros, 'SALIDAALMACENPAOT');
								$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
								// echo "<pre>resp = ";print_r($resp);die;
								if($resp['f350_consec_docto']){
									$descartar = 'S';
								}
							}
						}

						if($descartar == 'N'){
							if (!isset($inventario)) {
								Yii::error("error consulta inventario SIESA para : " . print_r($id_parte_marca, true), "error", "application.controller.SuministrosController");

								return $this->renderAjax('formato_movimientos', [
									'array_documentos' => [],
									'array_data_proveedor' => [],
									'permisos' => [],
									'rot' => 'S',
									'rot_existente' => 'S',
									'error_siesa' => 'S',
								]);
								exit;
							}

							// Consulta centro de costo del activo involucrado
							$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataTareas->activo->id_ubicacion, 'activate' => 1]);

							$array_data_transaccion['ContenidoTransaccionParte'][] = [
								// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
								'id_tarea' => null, // $dataHerramientasOt->id_orden_trabajo,
								'identificador' => $id_parte_marca,
								'nombre' => $dataHerramientasOt->herramienta->parte->nombre,
								'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
								'marca' => $marca,
								'extension' => $referencia_alterna,
								'descripcion_extension' => null, // $ParteMarca->attributes['descripcion_extension'],
								'unidad_medida' => $dataHerramientasOt->herramienta->parte->unidadMedidaCompra->attributes['nombre'],
								'cantidad' => $cantidad,
								'activo_id' => $dataTareas->id_activo,
								'id_centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
								// 'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
								// 'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
								// 'valor_garantia' => $dataConTra->attributes['valor_garantia'],
								// 'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
								// 'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
								// 'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
								'cantidad_requerida' => $cantidad,
								'cantidad_solicitada' => $cantidad,
								'cantidad_inventario' => $cantinventario, // Consulta cantidad inventario de parte 
							];
						}
					}

					$this->tablasBasicas($array_data_transaccion, Yii::$app->request->post('d')[0]['codigo'], Yii::$app->request->post('accion')); // no se filtra alguna lista
				} else {
					foreach($Tareas AS $dataTareas){
						$array_data_transaccion['DetalleTransaccionParte'] = [
							'consecutivo' => $this->cod_requisicion.'-XXXX',
							'fecha_transaccion' => date('Y-m-d'),
							'prioridad_id' => $dataTareas->id_prioridad,
							'id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'],
							'activo' => $dataTareas->id_activo,
							'motivo_salida' => ConceptoTransaccion::findOne(['codigo' => Yii::$app->params['cod_concepto_transaccion_requisicion_parte_ot']])->attributes['id_concepto_transaccion'],
							'fecha_requerido' => $dataTareas->fecha_inicio,
							'nro_ot' => Yii::$app->request->post('id_orden_trabajo'),
							'proveedor_id' => null,
							'observaciones' => 'ROT generada en el proceso de '.Yii::$app->request->post('proceso').' orden de trabajo',
							'aprobacion_documento' => 1,
						];

						$partesTarea = TareaParteMarca::find()
							->where("id_tarea=:id_tarea AND activate=:activate AND aprobado=:aprobado", [":id_tarea" => $dataTareas->id_tarea, ':aprobado' => 1, ':activate' => 1])
							// ->andWhere(['IN', 'id_parte_marca', Yii::$app->request->post('ids_partes')])
						->All();
						foreach($partesTarea AS $dataPartesTarea){
							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$cantidad = $dataPartesTarea->cantidad_planeacion;
							}

							if(Yii::$app->request->post('proceso') == 'programacion'){
								$cantidad = $dataPartesTarea->cantidad_programacion;
							}

							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$cantidad = $dataPartesTarea->cantidad_ejecucion;
							}

							// Verificar que la parte no tenga salidas de almacen
							$DetalleTransaccionParte = DetalleTransaccionParte::find()
								->InnerJoin('contenido_transaccion_parte','contenido_transaccion_parte.id_contenido_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.activate = 1')
								->where('detalle_transaccion_parte.id_tipo_transaccion=:id_tipo_transaccion 
										AND orden_trabajo_id=:orden_trabajo_id 
										AND parte_marca_id=:parte_marca_id 
										AND detalle_transaccion_parte.activate=:activate
								',[
									':id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'],
									':orden_trabajo_id' => $dataTareas->id_orden_trabajo,
									':parte_marca_id' => $dataPartesTarea->id_parte_marca,
									':activate' => 1
								])
							->One();
							// Consultar si la orden ya tiene una Salida 
							if($DetalleTransaccionParte){
								$descartar = 'S';
							}else{
								$descartar = 'N';
								if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){

									$objetos = new FuncionesController();
									$resp = json_decode($objetos->disponibilidadWSSIESA());
									// echo "<pre>";print_r($resp);die('fin');
									if($resp->success == 0){
										Yii::error($resp->msg, "error", "application.controller.SuministrosController");
										return '<div class="alert alert-danger"><label>'.$resp->msg.'</label></div>';exit();
									}
									
									$id_estado = 1;
									$parametros = "
										<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
										<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
										<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
										<p_ref>".TRIM($dataPartesTarea->parte->referencia_inteligente)."</p_ref>
										<p_ext>".TRIM(htmlspecialchars($dataPartesTarea->parteMarca->referencia_alterna))."</p_ext>
										<p_est>".$id_estado."</p_est>
										<p_tar>".$dataTareas->id_tarea."</p_tar>
									";

									$objetos = new SuministrosController(null, null);
									$resp = $objetos->consultaSIESA($parametros, 'SALIDAALMACENPAOT');
									$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
									// echo "<pre>resp = ";print_r($resp);die;
									if($resp['f350_consec_docto']){
										$descartar = 'S';
									}
								}
							}

							if($descartar == 'N'){
								$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesTarea->id_parte_marca]);
								// Consulta cantidad inventario
								$data_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
								if(!isset($data_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'])){
									Yii::error("error consulta inventario SIESA para : " . print_r($dataPartesTarea->id_parte_marca, true), "error", "application.controller.SuministrosController");

									return $this->renderAjax('formato_movimientos', [
										'array_documentos' => [],
										'array_data_proveedor' => [],
										'permisos' => [],
										'rot' => 'S',
										'rot_existente' => 'S',
										'error_siesa' => 'S',
									]);
									exit;
								}
								$cantidad_inventario = $data_inventario;

								// Consulta centro de costo del activo involucrado
								$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataTareas->activo->id_ubicacion, 'activate' => 1]);

								$array_data_transaccion['ContenidoTransaccionParte'][] = [
									// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
									'id_tarea' => $dataPartesTarea->id_tarea,
									'identificador' => $dataPartesTarea->id_parte_marca,
									'nombre' => $ParteMarca->parte->attributes['nombre'],
									'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
									'marca' => $ParteMarca->marca->attributes['nombre'],
									'extension' => $ParteMarca->attributes['referencia_alterna'],
									'descripcion_extension' => $ParteMarca->attributes['descripcion_extension'],
									'unidad_medida' => $ParteMarca->parte->unidadMedidaCompra->attributes['nombre'],
									'cantidad' => $cantidad,
									'activo_id' => $dataTareas->id_activo,
									'id_centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
									// 'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
									// 'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
									// 'valor_garantia' => $dataConTra->attributes['valor_garantia'],
									// 'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
									// 'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
									// 'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
									'cantidad_requerida' => $cantidad,
									'cantidad_solicitada' => $cantidad,
									'cantidad_inventario' => $cantidad_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte 
								];
							}
						}
					}

					// Partes asociadas en la planeación a la orden de trabajo
					$partesOT = OrdenTrabajoParte::find()
						->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate AND aprobado=:aprobado", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo'), ':aprobado' => 1, ':activate' => 1])
					->All();
					 // echo "<pre>";print_r($partesOT);  die;
					foreach($partesOT AS $dataPartesTarea){
						if(Yii::$app->request->post('proceso') == 'planeacion'){
							$cantidad = $dataPartesTarea->cantidad_planeacion;
						}

						if(Yii::$app->request->post('proceso') == 'programacion'){
							$cantidad = $dataPartesTarea->cantidad_programacion;
						}

						if(Yii::$app->request->post('proceso') == 'ejecucion'){
							$cantidad = $dataPartesTarea->cantidad_ejecucion;
						}

						// Verificar que la parte no tenga salidas de almacen
						$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'], 'orden_trabajo_id' => $dataTareas->id_orden_trabajo, 'activate' => 1]);
						$DetalleTransaccionParte = null;
						// Consultar si la orden ya tiene una Salida 
						if($DetalleTransaccionParte){
							$descartar = 'S';
						}else{
							$descartar = 'N';
							if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
								$id_estado = 1;
								$parametros = "
									<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
									<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
									<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
									<p_ref>".TRIM($dataPartesTarea->parte->referencia_inteligente)."</p_ref>
									<p_ext>".TRIM(htmlspecialchars($dataPartesTarea->parteMarca->referencia_alterna))."</p_ext>
									<p_est>".$id_estado."</p_est>
									<p_tar>%</p_tar>
								";

								$objetos = new SuministrosController(null, null);
								$resp = $objetos->consultaSIESA($parametros, 'SALIDAALMACENPAOT');
								$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
								// echo "<pre>resp = ";print_r($resp);die;
								if($resp['f350_consec_docto']){
									$descartar = 'S';
								}
							}
						}

						if($descartar == 'N'){
							if($dataPartesTarea->parteMarca->marca_id){
								$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesTarea->id_parte_marca]);
								$identificador = $dataPartesTarea->id_parte_marca;
								$nombre = $ParteMarca->parte->attributes['nombre'];
								$referencia_inteligente = $ParteMarca->parte->attributes['referencia_inteligente'];
								$unidad_medida = $ParteMarca->parte->unidadMedidaCompra->attributes['nombre'];
								$extension = $ParteMarca->attributes['referencia_alterna'];
								$descripcion_extension = $ParteMarca->attributes['descripcion_extension'];

								// // Consulta cantidad inventario
								// $cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
								// $cantidad_inventario = $cantidad_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'];


								// Consulta cantidad inventario
								$data_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');

								// Yii::error("data_inventario: " . print_r($data_inventario, true), "error", "application.controller.SuministrosController");

								if(!isset($data_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'])){

									Yii::error("error data_inventario: " . print_r($data_inventario, true), "error", "application.controller.SuministrosController");
								
									return $this->renderAjax('formato_movimientos', [
										'array_documentos' => [],
										'array_data_proveedor' => [],
										'permisos' => [],
										'rot' => 'S',
										'rot_existente' => 'S',
										'error_siesa' => 'S',
									]);
									exit;
								}
								$cantidad_inventario = $data_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'];
							}else{
								return $this->renderAjax('formato_movimientos', [
									'array_documentos' => [],
									'array_data_proveedor' => [],
									'permisos' => [],
									'rot' => 'S',
									'rot_existente' => 'S',
									'error_siesa' => 'N',
									'error_administremos' => '<label>La parte '.$dataPartesTarea->parte->referencia_inteligente .' - '. $dataPartesTarea->parte->nombre.' debe tener por lo menos una marca.</label> <br/>
									<div style = "width: auto;text-align: justify;float: right;"><li>Se debe verificar que la parte tenga por lo menos una marca y volver a guardar.</li>
									<li>Despues en la orden de trabajo quitar esta parte y guardar</li> 
									<li>Despues volver agregar la parte y guardar</li> 
									<li>Por último volver a generar la ROT</li></div>',
								]);
								exit;

								/*
									$Parte = Parte::findOne(['id_parte' => $dataPartesTarea->parte->id_parte]);
									$identificador = $dataPartesTarea->parte->id_parte;
									$nombre = $Parte->attributes['nombre'];
									$referencia_inteligente = $Parte->referencia_inteligente;
									$unidad_medida = $Parte->unidadMedidaCompra->attributes['nombre'];
									
									foreach($Parte->parteMarcas AS $dataparma){
										if($dataparma->activate == 1){
											$extension = $dataparma->referencia_alterna;
											$descripcion_extension = $dataparma->descripcion_extension;	
										}
									}

									// // Consulta cantidad inventario
									// $cantidad_inventario = (new Consultas)->inventarioInfomante($dataPartesTarea->parte->id_parte, 'bodegas_busqueda_repuestos');
									// $cantidad_inventario = $cantidad_inventario[$dataPartesTarea->parte->id_parte]['cantidad_inventario'];

									
									// Consulta cantidad inventario
									$data_inventario = (new Consultas)->inventarioInfomante($dataPartesTarea->parte->id_parte, 'bodegas_busqueda_repuestos');
									if(!isset($data_inventario[$dataPartesTarea->parte->id_parte]['cantidad_inventario'])){
										return $this->renderAjax('formato_movimientos', [
											'array_documentos' => [],
											'array_data_proveedor' => [],
											'permisos' => [],
											'rot' => 'S',
											'rot_existente' => 'S',
											'error_siesa' => 'S',
										]);
										exit;
									}
									$cantidad_inventario = $data_inventario[$dataPartesTarea->parte->id_parte]['cantidad_inventario'];
								*/
							}

							// Consulta centro de costo del activo involucrado
							$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataTareas->activo->id_ubicacion, 'activate' => 1]);

							$array_data_transaccion['ContenidoTransaccionParte'][count($array_data_transaccion['ContenidoTransaccionParte'] ?? [])] = [
								// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
								'identificador' => $identificador,
								'nombre' => $nombre,
								'referencia_inteligente' => $referencia_inteligente,
								'marca' => $ParteMarca->marca->attributes['nombre'],
								'extension' => $extension,
								'descripcion_extension' => $descripcion_extension,
								'unidad_medida' => $unidad_medida,
								'cantidad' => $cantidad,
								'activo_id' => $dataTareas->id_activo,
								'id_centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
								// 'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
								// 'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
								// 'valor_garantia' => $dataConTra->attributes['valor_garantia'],
								// 'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
								// 'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
								// 'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
								'cantidad_requerida' => $cantidad,
								'cantidad_solicitada' => $cantidad,
								'cantidad_inventario' => $cantidad_inventario, // Consulta cantidad inventario de parte 
							];
						}
					}

					$this->tablasBasicas($dataTareas, Yii::$app->request->post('d')[0]['codigo'], Yii::$app->request->post('accion'));
					// $this->tablasBasicas(null, Yii::$app->request->post('d')[0]['codigo'], Yii::$app->request->post('accion')); // no se filtra alguna lista
				}

				$array_empleados = $this->array_empleados;
				$array_parte = $this->array_parte;
				$array_activos = $this->array_activos;
				$array_prioridad = $this->array_prioridad;
            }else{
				// Consultar data transaccion realizada
				$array_data_transaccion = [];
				if(Yii::$app->request->post('id_detalle_transaccion_parte')){
					$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => Yii::$app->request->post('id_detalle_transaccion_parte'), 'activate' => 1]);
					$array_data_transaccion['accion'] = Yii::$app->request->post('accion');

					// Si ya esta cumplida, se muestra modo vista
					if($DetalleTransaccionParte->id_estado_documento_transaccion == 3){
						$array_data_transaccion['accion'] = 'ver';
					}

					// Información Proveedor
					$dataproveedor = Proveedor::findOne(['id_proveedor' => $DetalleTransaccionParte->attributes['proveedor_id'], 'id_empresa' => Yii::$app->user->identity->id_empresa]);
					$array_data_transaccion['DetalleTransaccionParte'] = [
						'consecutivo' => $DetalleTransaccionParte->attributes['codigo_doc'],
						'fecha_transaccion' => $DetalleTransaccionParte->attributes['fecha_transaccion'],
						'consecutivo_alterno' => $DetalleTransaccionParte->attributes['consecutivo_alterno'],
						'motivo_salida' => $DetalleTransaccionParte->attributes['motivo_id'],
						'nro_ot' => $DetalleTransaccionParte->attributes['orden_trabajo_id'],
						'prioridad_id' => $DetalleTransaccionParte->attributes['prioridad_id'],
						'proveedor_id' => $DetalleTransaccionParte->attributes['proveedor_id'],
						'descripcion_proveedor' => $dataproveedor->attributes['descripcion'],
						'nit_proveedor' => $dataproveedor->attributes['id_tributaria'],
						'ciudad_proveedor' => $dataproveedor->ciudad->attributes['nombre'].' ('.$dataproveedor->ciudad->departamento->attributes['nombre'].')',
						'telefono_proveedor' => $dataproveedor->attributes['celular'].' / '.$dataproveedor->attributes['telefono'],
						'direccion_proveedor' => $dataproveedor->attributes['direccion'],

						'responsable_id' => $DetalleTransaccionParte->attributes['responsable_id'],
						'empresa_transportadora' => $DetalleTransaccionParte->attributes['empresa_transportadora'],
						'num_interno_vehiculo_transporta' => $DetalleTransaccionParte->attributes['num_interno_vehiculo_transporta'],
						'placa_vehiculo_transporta' => $DetalleTransaccionParte->attributes['placa_vehiculo_transporta'],
						'conductor_transportador' => $DetalleTransaccionParte->attributes['conductor_transportador'],
						'usuario_recibe_id' => $DetalleTransaccionParte->attributes['usuario_recibe_id'],
						'detalle_transaccion_parte_padre_id' => $DetalleTransaccionParte->attributes['detalle_transaccion_parte_padre_id'],
						'usuario_revisa_aprueba_id' => $DetalleTransaccionParte->attributes['usuario_revisa_aprueba_id'],
						'fecha_requerido' => $DetalleTransaccionParte->attributes['fecha_requerido'],
						'activo' => $DetalleTransaccionParte->attributes['activo_id'],
						'observaciones' => $DetalleTransaccionParte->attributes['observacion_transaccion'],
						'usuario_id' => (new Consultas)->usuarioCreador($DetalleTransaccionParte->attributes['usuario_id'])['usuario'],
						'usuario_aprobador_id' => (new Consultas)->usuarioCreador($DetalleTransaccionParte->attributes['usuario_aprobador_id'])['usuario'],
						'nro_cotizacion' => '',
						'nro_factura' => '',
						'id_estado_documento_transaccion_parte' => $DetalleTransaccionParte->attributes['id_estado_documento_transaccion'],
						'id_tipo_transaccion' => $DetalleTransaccionParte->attributes['id_tipo_transaccion'],
						'aprobacion_documento' => $DetalleTransaccionParte->attributes['aprobacion_documento'],
						'bodega_origen_id' => $DetalleTransaccionParte->attributes['bodega_origen_id'],
						'bodega_destino_id' => $DetalleTransaccionParte->attributes['bodega_destino_id'],
					];

					$pos = 0;
					foreach($DetalleTransaccionParte->contenidoTransaccionPartes AS $dataConTra){
						if($dataConTra->activate == 1){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataConTra->attributes['parte_marca_id']]);

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');

							// Consulta centro de costo del activo involucrado
							$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataConTra->attributes['id_centro_costo'], 'activate' => 1]);

							if($dataConTra->attributes['valor_iva'])
								$iva = (float)$dataConTra->attributes['valor_total_con_iva'] / ((float)($dataConTra->attributes['valor_iva'])/100)+1;
							else 
								$iva = 1;
	
							// Obtener descuento e impuestos de la parte
							$dataparteparteatributo = ParteParteAtributo::find()
								->innerJoin('parte_atributo','parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_atributo.activate = 1 AND parte_atributo.default_system = 1')
								->Where('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND parte_parte_atributo.activate=:activate',[':id_parte' => $ParteMarca->attributes['parte_id'], 'id_parte_marca' => $dataConTra->attributes['parte_marca_id'], ':activate' => 1])
							->All();
							$descuento = '';$cad_impuestos = '';
							foreach($dataparteparteatributo AS $parteparteatributo){
								if($parteparteatributo->valor){
									if($parteparteatributo->parteAtributo->codigo == 'DESCUE'){
										$descuento = $parteparteatributo->valor;
									}else{
										if($parteparteatributo->parteAtributo->codigo == 'IVA'){
											if($dataConTra->attributes['valor_iva'])
												$cad_impuestos.= '<li>'.$parteparteatributo->parteAtributo->nombre.' = '.$dataConTra->attributes['valor_iva'].'</li>';
											else
												$cad_impuestos.= '<li>'.$parteparteatributo->parteAtributo->nombre.' = '.$parteparteatributo->valor.'</li>';
										}else{
											$cad_impuestos.= '<li>'.$parteparteatributo->parteAtributo->nombre.' = '.$parteparteatributo->valor.'</li>';
										}
									}
								}
							}

							$costos_promedio = (new Consultas)->inventarioCostosParte($ParteMarca->parte_id, $ParteMarca->id_parte_marca);

							$array_data_transaccion['ContenidoTransaccionParte'][$pos] = [
								// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
								'identificador' => $dataConTra->attributes['parte_marca_id'],
								'nombre' => $ParteMarca->parte->attributes['nombre'],
								'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
								'marca' => $ParteMarca->marca->attributes['nombre'],
								'extension' => $ParteMarca->attributes['referencia_alterna'],
								'descripcion_extension' => $ParteMarca->attributes['descripcion_extension'],
								'unidad_medida' => $ParteMarca->parte->unidadMedidaCompra->attributes['nombre'],
								'centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
								'nro_solicitud_compra' =>$dataConTra->attributes['nro_solicitud_compra'],
								'nro_orden_compra' =>$dataConTra->attributes['nro_orden_compra'],
								'activo_id' => $dataConTra->attributes['activo_id'],
								'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
								'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
								'valor_garantia' => $dataConTra->attributes['valor_garantia'],
								'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
								'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
								'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
								'lugar_entrega' => $dataConTra->attributes['ubicacion_entrega_id'],
								'producto_conforme' => $dataConTra->attributes['producto_conforme']?$dataConTra->attributes['producto_conforme']:'0',
								'cantidad' => $dataConTra->attributes['cantidad'],
								'cantidad_solicitada' => $dataConTra->attributes['cantidad_solicitada'],
								'cantidad_ingresada' => $dataConTra->attributes['cantidad_ingresada'],
								'cantidad_inventario' => $cantidad_inventario[$dataConTra->attributes['parte_marca_id']]['cantidad_inventario'], // Consulta cantidad inventario de parte 
								'cantidad_pendiente' => $dataConTra->attributes['cantidad_pendiente'],
								'lote' => $dataConTra->attributes['lote'],
								'bodega' => $dataConTra->attributes['bodega_id'],
								'ubicacion' => $dataConTra->attributes['ubicacion_id'],
								'precio_unitario_promedio' => !empty($dataConTra->attributes['precio_unitario_promedio'])?$dataConTra->attributes['precio_unitario_promedio']:$costos_promedio['costo_promedio'],
								'precio_unitario_promedio_con_iva' => $costos_promedio['costo_promedio_con_iva'],
								'valor_total_con_iva' => $dataConTra->attributes['valor_total_con_iva'],
								'cod_marcado_fisico' => $dataConTra->attributes['cod_marcado_fisico'],
								'descuento' => $dataConTra->attributes['descuento'],
								'precio_unitario' => $dataConTra->attributes['precio_unitario'],
								'fecha_entrega_pendiente' => date_format(date_create($dataConTra->attributes['fecha_entrega_pendiente']), 'Y-m-d'),
								'fecha_entrega' => date_format(date_create($dataConTra->attributes['fecha_entrega']), 'Y-m-d'),
								'id_centro_costo' => $dataConTra->attributes['id_centro_costo'],
								'cad_impuestos' => $cad_impuestos,
							];

							// Cantidad parte del documento padre asociado. Cuando es una requisición con entra a esta condicion porque no hay un documento precedente.
							if($DetalleTransaccionParte->attributes['detalle_transaccion_parte_padre_id']){
								$CantPadre = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => $DetalleTransaccionParte->attributes['detalle_transaccion_parte_padre_id']]);
								if($CantPadre->contenidoTransaccionPartes){
									foreach($CantPadre->contenidoTransaccionPartes AS $dataContenido ){
										if($dataConTra->attributes['parte_marca_id'] == $dataContenido->parte_marca_id && $dataContenido->activate == 1){
											$cantidad = $dataContenido['cantidad'];
										}
									}
								}
							}

							// echo "<pre>";print_r($DetalleTransaccionParte->tipoTransaccion->codigo);die;
							switch ($DetalleTransaccionParte->tipoTransaccion->codigo) {
								case $this->cod_requisicion:
									// $array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_requerida'] = $dataConTra->attributes['cantidad']?$dataConTra->attributes['cantidad']:$dataConTra->attributes['cantidad_solicitada'];
									break;
								case $this->cod_cotizacion:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_requerida'] = $cantidad?$cantidad:$dataConTra->attributes['cantidad_solicitada'];
									break;
								case $this->cod_ordencompra:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_cotizada'] = $cantidad;
									break;
								case $this->cod_remision:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_ordencompra'] = $cantidad;
									break;
								case $this->cod_factura:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_ordencompra'] = $cantidad;
									break;
								case $this->cod_entradaalmacen:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_factura'] = $cantidad;
									break;
								case $this->cod_listasuministro:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_requerida'] = $cantidad;
									break;
								case $this->cod_salidaalmacen:
									$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_requerida'] = $cantidad;
									break;
							}

							$pos++;
						}
					}
				}else{
					$array_data_transaccion['DetalleTransaccionParte']['id_tipo_transaccion'] = Yii::$app->request->post('d')[0]['id_tipo_transaccion'];
				}

				$this->tablasBasicas($array_data_transaccion, Yii::$app->request->post('d')[0]['codigo'], Yii::$app->request->post('accion'));
				$array_empleados = $this->array_empleados;
				$array_parte = $this->array_parte;
				$array_activos = $this->array_activos;
				$array_proveedor = $this->array_proveedor;
				$array_data_proveedor = $this->array_data_proveedor;
				$array_bodega = $this->array_bodega;
				$array_ubicacion = $this->array_ubicacion;
				$array_prioridad = $this->array_prioridad;
			}

			// Yii::error("array_data_transaccion: " . print_r($array_data_transaccion, true), "error", "application.controller.SuministrosController");
			// Yii::error("array_data_parte: " . print_r($array_data_parte, true), "error", "application.controller.SuministrosController");
			// echo "<pre>array_data_transaccion = ";print_r($array_data_transaccion);die;
			$array_estado_documento_transaccion = []; 
			// // Si se esta creando una documento
			// if((Yii::$app->request->post('accion') == 'creacion' || !Yii::$app->request->post('accion')) || 
				// !$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']
			// ){
				// // Estados documentos transaccion partes
				// $EstadoDocumentoTransaccionParte = EstadoDocumentoTransaccionParte::find()
					// ->Where('id_estado_documento_transaccion_parte=:id_estado_documento_transaccion_parte AND activate=:activate',
					// [':id_estado_documento_transaccion_parte' => $this->estado_elaboracion,':activate' => 1])
				// ->One();

				// $array_estado_documento_transaccion[$this->estado_elaboracion] = [
					// 'value_opcion' => $this->estado_elaboracion,
					// 'texto_opcion' => $EstadoDocumentoTransaccionParte->attributes['nombre']
				// ];
			// }else{
				// // Estados documentos transaccion partes
				// $EstadoDocumentoTransaccionParte = EstadoDocumentoTransaccionParte::find()
					// ->innerJoin('estado_documento_tipo_transaccion', 'estado_documento_transaccion_parte.id_estado_documento_transaccion_parte = estado_documento_tipo_transaccion.id_estado_documento')
					// ->Where('id_tipo_transaccion=:id_tipo_transaccion AND estado_documento_tipo_transaccion.activate=:activate',
					// [':id_tipo_transaccion' => $array_data_transaccion['DetalleTransaccionParte']['id_tipo_transaccion'],':activate' => 1])
				// ->All();
				// $array_estado_documento = [];
				// foreach($EstadoDocumentoTransaccionParte AS $dataestadoparte){
					// $array_estado_documento_transaccion[$dataestadoparte->id_estado_documento_transaccion_parte] = [
						// 'value_opcion' => $dataestadoparte->id_estado_documento_transaccion_parte,
						// 'texto_opcion' => $dataestadoparte->nombre,
					// ];
				// }
			// }
			// Estados documentos transaccion partes
			$EstadoDocumentoTransaccionParte = EstadoDocumentoTransaccionParte::find()
				->innerJoin('estado_documento_tipo_transaccion', 'estado_documento_transaccion_parte.id_estado_documento_transaccion_parte = estado_documento_tipo_transaccion.id_estado_documento')
				->Where('id_tipo_transaccion=:id_tipo_transaccion AND estado_documento_tipo_transaccion.activate=:activate',
				[':id_tipo_transaccion' => $array_data_transaccion['DetalleTransaccionParte']['id_tipo_transaccion'],':activate' => 1])
			->All();
			$array_estado_documento = [];
			foreach($EstadoDocumentoTransaccionParte AS $dataestadoparte){
				$array_estado_documento_transaccion[$dataestadoparte->id_estado_documento_transaccion_parte] = [
					'value_opcion' => $dataestadoparte->id_estado_documento_transaccion_parte,
					'texto_opcion' => $dataestadoparte->nombre,
				];
			}

			$codigo_documento = '';
			switch (Yii::$app->request->post('d')[0]['codigo']) {
				case $this->cod_requisicion:
					/*******************************REQUISICIÓN DE PRODUCTOS O SERVICIOS************************************/
					$data = $this->requisicion($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion, Yii::$app->request->post('origen'));
					$array_campos = [];
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_requisicion;
					break;
				case $this->cod_cotizacion:
					/******************************************COTIZACIÓN***************************************************/
					$data = $array_campos[] = $this->cotizacion($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_cotizacion;
					break;
				case $this->cod_solicitudcompra:
					/******************************************SOLICITUD COMPRA***************************************************/
					$data = $array_campos[] = $this->solicitudcompra($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion);					
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_solicitudcompra;
					break;
				case  $this->cod_ordencompra:
					/*******************************************ORDEN COMPRA************************************************/
					$data = $array_campos[] = $this->ordencompra($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_ordencompra;
					break;
				case $this->cod_remision:
					/*****************************************REMISIÓN MATERIALES*******************************************/
					$data = $array_campos[] = $this->remision($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_remision;
					break;
				case $this->cod_factura:
					/*********************************************FACTURA**************************************************/
					$data = $array_campos[] = $this->factura($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_factura;
					break;
				case $this->cod_entradaalmacen:
					/*******************************************ENTRADA ALMACEN************************************************/
					$data = $array_campos[] = $this->entradaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_entradaalmacen;
					break;
				case $this->cod_translado:
					/*****************************************TRANSLADO*******************************************/
					$data = $array_campos[] = $this->translado($array_data_transaccion, $array_empleados, $array_parte, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_translado;
					break;
				case $this->cod_listasuministro:
					// /*******************************************LISTA SUMINISTROS************************************************/
					$data = $array_campos[] = $this->listasuministro($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_listasuministro;
					break;
				case $this->cod_salidaalmacen:
					/*******************************************SALIDA ALMACEN************************************************/
					$data = $array_campos[] = $this->salidaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_bodega, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					$codigo_documento = $this->cod_salidaalmacen;
					break;
			}

			$array_data = [];
            if(Yii::$app->request->post('d')){
                $array_data = [];$i=0;
                foreach (Yii::$app->request->post('d') as $key => $value) {
					$array_data[$i]['accion'] = Yii::$app->request->post('accion');
					$array_data[$i]['id_detalle_transaccion_parte'] = Yii::$app->request->post('id_detalle_transaccion_parte');
					$array_data[$i]['id_orden_trabajo'] = Yii::$app->request->post('id_orden_trabajo');
					$array_data[$i]['proceso'] = Yii::$app->request->post('proceso');
					$array_data[$i]['aprobacion_documento'] = $array_data_transaccion['DetalleTransaccionParte']['aprobacion_documento'];
					$array_data[$i]['id_estado_documento_transaccion_parte'] = $array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'];

                    if(is_array($value)){ // Validar si el orden del flujo se salta
                        foreach ($value as $id => $valores) {
                            $array_data[$i][$id] = $valores;
                            if($id == 'codigo' && isset($array_campos[$valores])){
                                $array_data[$i]['campos'] = $array_campos[$valores];
                            }
                        }
                        $i++;
                    }
                }

				// foreach ($array_data[0]['campos'] as $id => $valores) {
					// if($valores['nombre_campo'] == 'consecutivo')
						// $codigo_doc = $valores['valor_campo'];
					// if($valores['nombre_campo'] == 'nro_ot')	
						// $orden_trabajo = $valores['valor_campo'];
				// }

				// // Validar que no exista salida para esta orden en SIESA
				// if(Yii::$app->request->post('d')[0]['codigo'] == $this->cod_requisicion){

					// // Consultar si la orden ya tiene una Salida 
					// $DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'], 'orden_trabajo_id' => $array_data_transaccion['DetalleTransaccionParte']['nro_ot'], 'activate' => 1]);
					// if($DetalleTransaccionParte){
						// $rot = 'S';
					// }else{
						// $rot = 'N';
						// // Se realiza la consulta en siesa si existe una salida y no se ha importado administremos
						// $objetos = new SuministrosController(null, null);
						// $parametros = "
							// <p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
							// <p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
							// <p_ot>OTADMIN = #".$array_data_transaccion['DetalleTransaccionParte']['nro_ot']."</p_ot>
						// ";

						// $f = $objetos->consultaSIESA($parametros, 'SALIDASALMACENOT');
						// $a = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
						// // echo "<pre>a = ";print_r($a);die;
						// if($a){
							// $rot = 'S';
						// }
					// }

					// Consultar si la orden ya tiene una Salida 
					$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'], 'orden_trabajo_id' => $array_data_transaccion['DetalleTransaccionParte']['nro_ot'], 'activate' => 1]);
					if($DetalleTransaccionParte && $array_data_transaccion['DetalleTransaccionParte']['nro_ot']){
						$rot_existente = 'S';
					}else{
						// Consulta si ya existe una requisicion en SIESA para la ot
						$rot_existente = 'N';
						// $id_estado_aprobado_siesa = 1;
						// $parametros = "
							// <p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
							// <p_dref>".$array_data_transaccion['DetalleTransaccionParte']['consecutivo']."</p_dref>
							// <p_est>".$id_estado_aprobado_siesa."</p_est>
							// <p_ot>OTADMIN = #".$array_data_transaccion['DetalleTransaccionParte']['nro_ot']."</p_ot>
						// ";

						// $objetos = new SuministrosController(null, null);
						// $f = $objetos->consultaSIESA($parametros, 'REQUISICIONES');
						// $a = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
						// // echo "<pre>a = ";print_r($a);// die;
						// if(isset($a) && !empty($a)){
							// $rot_existente = 'S';
						// }
					}
				// }
				// // $rot = 'N';

				$permisos = '';
				if(Yii::$app->request->post('permisos')){
					if(is_array(Yii::$app->request->post('permisos'))){
						$permisos = Yii::$app->request->post('permisos');
					}else{
						$permisos = json_decode(Yii::$app->request->post('permisos'), true);
					}
				}

                return $this->renderAjax('formato_movimientos', [
                    'array_documentos' => $array_data,
					'array_data_proveedor' => $array_data_proveedor,
					'array_prioridad' => $array_prioridad,
					'permisos' => $permisos,
					'codigo_documento' => $codigo_documento,
					'origen' => Yii::$app->request->post('origen'),
					'rot' => $rot,
					'rot_existente' => $rot_existente,
					'clase_rot' => Yii::$app->request->post('clase')
                ]);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

	/**
	** Formulario para requision de materiales
	** Se usa en requision de materiales
	**/
	public function requisicion($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion, $origen=null){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_requisicion, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					// Debe estar activo el concepto y se valida. Si es edicion viene un id_concepto por defecto por lo cual solo debe cargar esa opcion
					if($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']){
						if($dataConcepto->activate == 1 &&
							$dataConcepto->conceptoTransaccion->activate == 1 &&
							($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
						){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}else{
						if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}
				}
			}

			// Mostrar centros de costo determinados para modulo suministros-requisiciones
			$cond = '';
			if($origen == 'requisiciones'){
				if(isset(Yii::$app->params['centros_costo_rq_productos_servicios']) && count(Yii::$app->params['centros_costo_rq_productos_servicios'] ?? []) > 0){
					foreach(Yii::$app->params['centros_costo_rq_productos_servicios'] AS $ccost){
						 $cond.= "'$ccost',";
					}
					$cond = "codigo IN (".TRIM($cond,',').") AND ";
				}
			}else{
				// Mostrar centros de costo determinados para modulo Gestion RRHH - planeacion
				$cond = '';
				if($origen == 'ot-rrhh'){
					if(isset(Yii::$app->params['centros_costo_rq_ot-rrhh']) && count(Yii::$app->params['centros_costo_rq_ot-rrhh'] ?? []) > 0){
						foreach(Yii::$app->params['centros_costo_rq_ot-rrhh'] AS $ccost){
							 $cond.= "'$ccost',";
						}
						$cond = "codigo IN (".TRIM($cond,',').") AND ";
					}
				}
			}

			$centroCosto = Ubicacion::find()
				->where("$cond activate=:activate", [":activate" => 1])
			->all();
			$array_centrocosto = [];
			foreach($centroCosto as $key => $value) {
				$array_centrocosto[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
			}

			$activo_obligatorio = 0;
			if($origen == 'ot'){
				$activo_obligatorio = 1;
			}

			// Validar permiso ver costos
			$class_visible = 'hide';
			if(isset(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][476]['permisos'][86])){
				$class_visible = '';
			}

			$campo_bodega_origen = null;
			$campo_bodega_destino = null;
			if(!isset($array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id']) && !isset($array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id'])){
				$campo_bodegas = [
					'nombre_campo' => 'bodegas',
					'tipo_campo_campo' => 'vacio',
					'obligatorio_campo' => 0,
					'valor_campo' => null,
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
				];
			}else{
				$campo_bodegas = [
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				];	

				$bodegas = Bodega::find()
					->where('activate=:activate /*AND operacional=1*/',[':activate' => 1])
				->all();
				$array_bodegas_salida = [];
				$array_bodegas_entrada = [];
				foreach($bodegas AS $dataBodega){
					if($dataBodega->id_bodega == $array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id']){
						$array_bodegas_salida[$dataBodega->id_bodega] = [
							'value_opcion' => $dataBodega->id_bodega, 
							'texto_opcion' =>  TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre)
						];
					}

					if($dataBodega->id_bodega == $array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id']){
						$array_bodegas_entrada[$dataBodega->id_bodega] = [
							'value_opcion' => $dataBodega->id_bodega, 
							'texto_opcion' =>  TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre)
						];
					}
				}

				if(isset($array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id'])){
					$campo_bodega_origen = [
						'texto_campo' => 'Bodega Salida', 
						'nombre_campo' => 'bodega_origen_id',
						'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
						'obligatorio_campo' => 1,
						'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id'],
						// 'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
						'cell_bootstrap_campo' => 6,
						'salto_campo' => 'N',
						'opciones' => $array_bodegas_salida,
					];
				}

				if(isset($array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id'])){
					$campo_bodega_destino = [
						'texto_campo' => 'Bodega Entrada', 
						'nombre_campo' => 'bodega_entrada_id',
						'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
						'obligatorio_campo' => 1,
						'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id'],
						// 'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
						'cell_bootstrap_campo' => 6,
						'salto_campo' => 'N',
						'opciones' => $array_bodegas_entrada,
					];
				}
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
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_requisicion.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver' || $array_data_transaccion['accion'] == 'creacion')?'label':'date',
                    'obligatorio_campo' => ($array_data_transaccion['accion'] == 'creacion')?0:1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'min_fecha_fin' => date('Y-m-d', strtotime('-60 day', strtotime(date('Y-m-d')))),
					'max_fecha_fin' => date('Y-m-d'),
					'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => 
						($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Nro orden trabajo', 
					'nombre_campo' => 'nro_ot', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver' || $array_data_transaccion['accion'] == 'creacion')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['nro_ot']:null, 
					'texto_ayuda_campo' => '',
					'modal' => 'data-modal="S"',
					'nombre_modal' => 'Lista_ots',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					// 'opciones' => $lista_ordenes,
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Prioridad Requisición', 
					'nombre_campo' => 'prioridad_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['prioridad_id']):(($array_data_transaccion['accion'] == 'ver')?$array_prioridad[$array_data_transaccion['DetalleTransaccionParte']['prioridad_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_prioridad,
				],
                [
                    'texto_campo' => 'Fecha Requerida', 
                    'nombre_campo' => 'fecha_requerido', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_requerido']:date('Y-m-d'),
					'min_fecha_fin' => date('Y-m-d'),
                    'max_fecha_fin' => date('Y-m-d', strtotime('+365 day', strtotime(date('Y-m-d')))),
					'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'activo', 
                    'nombre_campo' => 'activo',
                    'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => ($array_data_transaccion['DetalleTransaccionParte']['motivo_salida'] == 10)?'hidden':(($array_data_transaccion['accion'] == 'ver')?'label':'select'),
					'obligatorio_campo' => $activo_obligatorio ,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['activo']):(($array_data_transaccion['accion'] == 'ver')?$array_activos[$array_data_transaccion['DetalleTransaccionParte']['activo']]['texto_opcion']:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                    'opciones' => $array_activos,
                    'ajax' => ($array_data_transaccion['accion'] != 'creacion')?'activo%2Fbusquedaactivosajax':null,
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				// Campo para mostrar bodegas si el concepto es requisicion por translado. Siempre se debe dejar.
				$campo_bodegas,
				$campo_bodega_origen,
				$campo_bodega_destino,
            ];

			$campos = array_values(array_filter($campos));
            $array_campos[$this->cod_requisicion] = $campos;

// echo "<pre>array_campos = ";print_r($array_campos);
// echo "<pre>array_centrocosto = ";print_r($array_centrocosto);
// echo "<br/> accion ".$array_data_transaccion['accion'];
// echo "<br/> origen ".$origen;
// die;
			if($array_data_transaccion['accion'] == 'creacion' && $origen == 'ot'){
				$id_centro_costo = [
					'type' => 'label',
					'text_align' => 'center',
					'obligatorio_campo' => 1,
					'width' => '400px',
					'class' => '',
					'id_campo_data' => 'id_centro_costo',
					'opciones' => $array_centrocosto,
				];
			}else{
				$id_centro_costo = [
					'type' => 'select',
					'text_align' => 'center',
					'obligatorio_campo' => 1,
					'width' => '400px',
					'class' => '',
					'id_campo_data' => 'id_centro_costo',
					'opciones' => $array_centrocosto,
				];
			}

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items requisición',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '1500px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_tarea' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'id_tarea',
							],
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cantidad_inventario' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => 'form-control text-center',
								'id_campo_data' => 'cantidad_inventario',
							],
							'cantidad_solicitada' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_solicitada',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
								'readonly' => 'readonly',
								// 'readonly' => ($array_data_transaccion['accion'] == 'editar')?null:'readonly',
							],
							'id_centro_costo' => $id_centro_costo,							
						],
						'acciones' => ['marcar', 'editar', 'eliminar'],
					],
					'titulos_columnas' => [
						'Nombre Según Empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Cantidad Inventario', 
						'Cantidad Solicitada',
						'Cantidad Requerida', 
						'Centro Costo',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_requisicion] = array_merge($array_campos[$this->cod_requisicion], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Que Aprueba', 
                    'nombre_campo' => 'usuario_aprobador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['usuario_aprobador_id'],
                    'texto_ayuda_campo' => 'Persona que aprueba la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Recibido', 
                    'nombre_campo' => 'recibido',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				// campos ocultos
				[
					'texto_campo' => 'Centro Costo', 
					'nombre_campo' => 'centro_costo',
					'tipo_campo_campo' => 'hidden',
					'obligatorio_campo' => 0,
					'valor_campo' => null,
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
					'opciones' => $array_centrocosto,
				],
            ];

            $array_campos[$this->cod_requisicion] = array_merge($array_campos[$this->cod_requisicion], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para cotización
	** Se usa en cotización
	**/
	public function cotizacion($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_cotizacion, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_requisicion, ":activate" => 1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_cotizacion.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'proveedor_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['proveedor_id']):(($array_data_transaccion['accion'] == 'ver')?$array_proveedor[$array_data_transaccion['DetalleTransaccionParte']['proveedor_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'Nombre del proveedor',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => $array_proveedor,
				],
				[
					'texto_campo' => 'Nit Proveedor',
					'nombre_campo' => 'nit_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['nit_proveedor'],
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Ciudad proveedor',
					'nombre_campo' => 'ciudad_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['ciudad_proveedor'],
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Teléfono proveedor',
					'nombre_campo' => 'telefono_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['telefono_proveedor'], 
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Dirección proveedor',
					'nombre_campo' => 'direccion_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['direccion_proveedor'], 
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Requisición', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_requisicion,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
            ];
            $array_campos[$this->cod_cotizacion] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items cotización',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '2300px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'especificaciones_tecnicas' => [
								'type' => 'label',
								'text_align' => 'left',
								'width' => '200px',
								'class' => '',
								'id_campo_data' => 'especificaciones_tecnicas',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'unidad_medida_garantia' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,								
								'width' => '200px',
								'class' => '',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_entrega' => [
								'type' => 'date',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_entrega',
							],
							'lugar_entrega' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'lugar_entrega',
								'opciones' => (new Consultas)->lista_localidades()
							],
							'cantidad_requerida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_requerida',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'precio_unitario' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'precio_unitario',
							],
							'cad_impuestos' => [
								'type' => 'label',
								'text_align' => 'left',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'cad_impuestos',
							],
							'descuento' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'descuento',
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre Según Empresa',
						'Referencia Inteligente',
						'Especificaciones Técnicas',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Var. Garantía',
						'Vlr. Garantía',
						'Fecha Entrega',
						'Lugar Entrega',
						'Cantidad Requisición',
						'Cantidad Cotización',
						'Valor Unitario',
						'Impuestos (%)',
						'Descuento (%)',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_cotizacion] = array_merge($array_campos[$this->cod_cotizacion], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_cotizacion] = array_merge($array_campos[$this->cod_cotizacion], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para solicitud compra
	** Se usa en solicitud compra
	**/
	public function solicitudcompra($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion){
	   try {
			$array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_solicitudcompra, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					// Debe estar activo el concepto y se valida. Si es edicion viene un id_concepto por defecto por lo cual solo debe cargar esa opcion
					if($dataConcepto->activate == 1 &&
						$dataConcepto->conceptoTransaccion->activate == 1 &&
						($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
					){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
					}
				}
			}

			$centroCosto = Ubicacion::find()
				->where("activate=:activate", [":activate" => 1])
			->all();
			$array_centrocosto = [];
			foreach($centroCosto as $key => $value) {
				$array_centrocosto[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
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
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_solicitudcompra.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver' || $array_data_transaccion['accion'] == 'creacion')?'label':'date',
                    'obligatorio_campo' => ($array_data_transaccion['accion'] == 'creacion')?0:1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => 
						($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Nro orden trabajo', 
					'nombre_campo' => 'nro_ot', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver' || $array_data_transaccion['accion'] == 'creacion')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['nro_ot']:null, 
					'texto_ayuda_campo' => '',
					'modal' => 'data-modal="S"',
					'nombre_modal' => 'Lista_ots',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					// 'opciones' => $lista_ordenes,
					'placeholder' => '',
				],				
				[
					'texto_campo' => 'Prioridad Requisición', 
					'nombre_campo' => 'prioridad_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['prioridad_id']):(($array_data_transaccion['accion'] == 'ver')?$array_prioridad[$array_data_transaccion['DetalleTransaccionParte']['prioridad_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_prioridad,
				],
                [
                    'texto_campo' => 'Fecha Requerida', 
                    'nombre_campo' => 'fecha_requerido', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_requerido']:date('Y-m-d'), 
                    'texto_ayuda_campo' => 'Información que puede venir de la OT si esta existe',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'activo', 
                    'nombre_campo' => 'activo',
                    'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => ($array_data_transaccion['DetalleTransaccionParte']['motivo_salida'] == 10)?'hidden':(($array_data_transaccion['accion'] == 'ver')?'label':'select'),
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar' || $array_data_transaccion['accion'] == 'creacion')?($array_data_transaccion['DetalleTransaccionParte']['activo']):(($array_data_transaccion['accion'] == 'ver')?$array_activos[$array_data_transaccion['DetalleTransaccionParte']['activo']]['texto_opcion']:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                    'opciones' => $array_activos,
                    'ajax' => ($array_data_transaccion['accion'] != 'creacion')?'activo%2Fbusquedaactivosajax':null,
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'S',
					'opciones' => $array_estado_documento_transaccion,
				],
            ];
            $array_campos[$this->cod_solicitudcompra] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items solicitud compra',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '1500px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_tarea' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'id_tarea',
							],
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cantidad_inventario' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => 'form-control text-center',
								'id_campo_data' => 'cantidad_inventario',
							],
							'cantidad_solicitada' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_solicitada',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,								
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'id_centro_costo' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'id_centro_costo',
								'opciones' => $array_centrocosto,
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar'],
					],
					'titulos_columnas' => [
						'Nombre Según Empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Cantidad Inventario', 
						'Cantidad Solicitada',
						'Cantidad Requerida', 
						'Centro Costo',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_solicitudcompra] = array_merge($array_campos[$this->cod_solicitudcompra], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Que Aprueba', 
                    'nombre_campo' => 'usuario_aprobador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['usuario_aprobador_id'],
                    'texto_ayuda_campo' => 'Persona que aprueba la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Recibido', 
                    'nombre_campo' => 'recibido',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				// campos ocultos
				[
					'texto_campo' => 'Centro Costo', 
					'nombre_campo' => 'centro_costo',
					'tipo_campo_campo' => 'hidden',
					'obligatorio_campo' => 0,
					'valor_campo' => null,
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
					'opciones' => $array_centrocosto,
				],
            ];

            $array_campos[$this->cod_solicitudcompra] = array_merge($array_campos[$this->cod_solicitudcompra], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para orden de compra
	** Se usa en orden de compra
	**/
	public function ordencompra($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_ordencompra, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_cotizacion, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_solicitudcompra, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_solicitudescompra = [];
			foreach($lista_documentos_asociados AS $data){
				$array_solicitudescompra[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}

			// echo "<pre>";print_r($array_documentos_asociados);die;
			// echo "<pre>";print_r($array_solicitudescompra);die;			
			// echo "<pre>";print_r($array_data_transaccion['ContenidoTransaccionParte'][0]);die;

			// Validar permiso ver costos
			$class_visible = 'hide';
			if(isset(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][492]['permisos'][86])){
				$class_visible = '';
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
                    'valor_campo' => $this->cod_ordencompra.'-XXXX',
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_ordencompra.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'proveedor_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['proveedor_id']):(($array_data_transaccion['accion'] == 'ver')?$array_proveedor[$array_data_transaccion['DetalleTransaccionParte']['proveedor_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'Nombre del proveedor',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => $array_proveedor,
				],
				[
					'texto_campo' => 'Nit Proveedor',
					'nombre_campo' => 'nit_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['nit_proveedor'],
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Ciudad proveedor',
					'nombre_campo' => 'ciudad_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['ciudad_proveedor'],
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Teléfono proveedor',
					'nombre_campo' => 'telefono_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['telefono_proveedor'], 
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Dirección proveedor',
					'nombre_campo' => 'direccion_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['direccion_proveedor'], 
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
                [
                    'texto_campo' => 'Persona Compra', 
                    'nombre_campo' => 'responsable_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['responsable_id']):(($array_data_transaccion['accion'] == 'ver')?$array_empleados[$array_data_transaccion['DetalleTransaccionParte']['responsable_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'Persona que compra',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Cotización', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_requisicion,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'N',
					'opciones' => $array_documentos_asociados,
				],
				[
					'texto_campo' => 'Solicitud Compra', 
					'nombre_campo' => 'nro_solicitud_compra',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_solicitudcompra,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['ContenidoTransaccionParte'][0]):(($array_data_transaccion['accion'] == 'ver')?$array_solicitudescompra[$array_data_transaccion['ContenidoTransaccionParte'][0]['nro_solicitud_compra']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_solicitudescompra,
				],
            ];
            $array_campos[$this->cod_ordencompra] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items orden compra',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '2200px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],		
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'unidad_medida_garantia' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '200px',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_entrega' => [
								'type' => 'date',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_entrega',
							],
							'lugar_entrega' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'lugar_entrega',
								'opciones' => (new Consultas)->lista_localidades()
							],
							'cantidad_cotizada' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_cotizada',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'precio_unitario' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'precio_unitario',
							],
							'cad_impuestos' => [
								'type' => 'label',
								'text_align' => 'left',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'cad_impuestos',
							],
							'descuento' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'descuento',
							],	
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Var. Garantía',
						'Vlr. Garantía',
						'Fecha Entrega',
						'Lugar Entrega',
						'Cantidad Cotización',
						'Cantidad Compra',
						'Valor Unitario',
						'Impuestos (%)',
						'Descuento (%)',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_ordencompra] = array_merge($array_campos[$this->cod_ordencompra], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_ordencompra] = array_merge($array_campos[$this->cod_ordencompra], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para remisión
	** Se usa en remisión
	**/
	public function remision($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_remision, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					// Debe estar activo el concepto y se valida. Si es edicion viene un id_concepto por defecto por lo cual solo debe cargar esa opcion
					if($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']){
						if($dataConcepto->activate == 1 &&
							$dataConcepto->conceptoTransaccion->activate == 1 &&
							($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
						){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}else{
						if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}
				}
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_ordencompra, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;
			// Validar permiso ver costos
			$class_visible = 'hide';
			if(isset(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][493]['permisos'][86])){
				$class_visible = '';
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
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_remision.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'N',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Orden Compra', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_requisicion,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
            ];
            $array_campos[$this->cod_remision] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items remisión',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '100%',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cantidad_ordencompra' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_ordencompra',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'cantidad_pendiente' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_pendiente',
							],
							'fecha_entrega_pendiente' => [
								'type' => 'date',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_entrega_pendiente',
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Cantidad Orden Compra',
						'Cantidad Remisión',
						'Cantidad Pendiente',
						'Fecha Entrega Cantidad Pendiente',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_remision] = array_merge($array_campos[$this->cod_remision], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 6,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Empresa Transportadora',
					'nombre_campo' => 'empresa_transportadora', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['empresa_transportadora']:null, 
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 6,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Placa Vehículo Transporta',
					'nombre_campo' => 'placa_vehiculo_transporta', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['placa_vehiculo_transporta']:null, 
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],			
				[
					'texto_campo' => 'Nro Interno Vehículo Transporta',
					'nombre_campo' => 'num_interno_vehiculo_transporta', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['num_interno_vehiculo_transporta']:null, 
					'texto_ayuda_campo' => 'Número interno vehículo que transporta la remisión.',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Nombre de conductor Transporta',
					'nombre_campo' => 'conductor_transportador', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['conductor_transportador']:null, 
					'texto_ayuda_campo' => 'Nombre de conductor empresa transportadora.',
					'cell_bootstrap_campo' => 6,
					'salto_campo' => 'n',
					'placeholder' => '',
				],	
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 8,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Firma Conductor', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_remision] = array_merge($array_campos[$this->cod_remision], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para factura
	** Se usa en factura
	**/
	public function factura($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_factura, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_ordencompra, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_factura.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => 'N',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Persona Responsable', 
                    'nombre_campo' => 'responsable_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['responsable_id']):(($array_data_transaccion['accion'] == 'ver')?$array_empleados[$array_data_transaccion['DetalleTransaccionParte']['responsable_id']]['texto_opcion']:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados,
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Orden Compra', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_ordencompra,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
            ];
            $array_campos[$this->cod_factura] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items factura',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '100%',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cantidad_ordencompra' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_ordencompra',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
						],
						'acciones' => ['marcar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Cantidad Orden Compra',
						'Cantidad Factura',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_factura] = array_merge($array_campos[$this->cod_factura], $campos);

            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
				
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 6,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Empresa Transportadora',
					'nombre_campo' => 'empresa_transportadora', 
					'tipo_campo_campo' => 'field',
					'obligatorio_campo' => 0,
					'valor_campo' => null, 
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 6,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Placa Vehículo Transporta',
					'nombre_campo' => 'placa_vehiculo_transportador', 
					'tipo_campo_campo' => 'field',
					'obligatorio_campo' => 0,
					'valor_campo' => null, 
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],			
				[
					'texto_campo' => 'Nro Interno Vehículo Transporta',
					'nombre_campo' => 'nro_vehiculo_transportador', 
					'tipo_campo_campo' => 'field',
					'obligatorio_campo' => 0,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Número interno vehículo que transporta la remisión.',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Nombre de conductor Transporta',
					'nombre_campo' => 'conductor_transportador', 
					'tipo_campo_campo' => 'field',
					'obligatorio_campo' => 0,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Nombre de conductor empresa transportadora.',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'n',
					'placeholder' => '',
				],	
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 8,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Firma Conductor', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_factura] = array_merge($array_campos[$this->cod_factura], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para entrada almacen
	** Se usa en entrada almacen
	**/
	public function entradaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_entradaalmacen, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			// Lista ordenes compra
			$lista_orden_compra = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_ordencompra, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_orden_compra = [];
			foreach($lista_orden_compra AS $data){
				$array_orden_compra[$data->id_detalle_transaccion_parte] = $data->codigo_doc;
			}


			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_factura, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }
			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_ordencompra, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_ordencompra = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_ordencompra[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_ordencompra);die;

			// Validar permiso ver costos
			$class_visible = 'hide';
			if(isset(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][495]['permisos'][86])){
				$class_visible = '';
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
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_entradaalmacen.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'proveedor_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null, 
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['proveedor_id']):(($array_data_transaccion['accion'] == 'ver')?$array_proveedor[$array_data_transaccion['DetalleTransaccionParte']['proveedor_id']]['texto_opcion']:null),
					'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => $array_proveedor,
				],
				[
					'texto_campo' => 'Nit Proveedor',
					'nombre_campo' => 'nit_proveedor', 
					'tipo_campo_campo' => 'label',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['nit_proveedor'], 
					'texto_ayuda_campo' => 'Campo depende de la elección del proveedor',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 1,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Factura',
					'nombre_campo' => 'detalle_transaccion_parte_padre_id', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => $array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id'],
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Orden Compra', 
					'nombre_campo' => 'lista_orden_compra',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_entradaalmacen,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_ordencompra,
				],
            ];
            $array_campos[$this->cod_entradaalmacen] = $campos;


            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items entrada almacén',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '3000px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'obligatorio_campo' => 1,
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nro_orden_compra' => [
								'type' => 'select',
								'text_align' => 'center',
								'width' => '150px',
								'obligatorio_campo' => 0,
								'class' => '',
								'id_campo_data' => 'nro_orden_compra',
								'data_name' => 'nro_orden_compra',
								'opciones' => $array_orden_compra,
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'activo_id' => [
								'type' => 'select',
								'text_align' => 'center',
								// 'obligatorio_campo' => 1,
								'width' => '370px',
								'class' => '',
								'id_campo_data' => 'activo_id',
								'data_name' => 'activo_id',
								'opciones' => $array_activos,
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'id_calidad_parte' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'id_calidad_parte',
								'opciones' => $lista_calidad_repuesto,
							],
							'unidad_medida_garantia' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								// 'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_caducidad' => [
								'type' => 'date',
								'text_align' => 'center',
								// 'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_caducidad',
							],
							'lugar_procedencia' => [
								'type' => 'select',
								'text_align' => 'center',
								// 'obligatorio_campo' => 0,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'lugar_procedencia',
								'opciones' => (new Consultas)->lista_localidades(),
							],
							'producto_conforme' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'producto_conforme',
								'opciones' => $array = ['0' => 'NO', '1' => 'SI'],
							],
							'cantidad_factura' => [
								'type' => 'label',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_factura',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'lote' => [
								'type' => 'text',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega,
							],
							'ubicacion' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'ubicacion',
								'data_name' => 'ubicacion',
								'opciones' => $array_ubicacion,
							],
							'precio_unitario_promedio' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'precio_unitario_promedio',
							],
							'valor_total_con_iva' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_total_con_iva',
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nro Orden Compra',
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Activo',
						'Unidad Medida',
						'Calidad Parte',
						'Var. Garantía',
						'Vlr. Garantía',
						'Fecha Caducidad',
						'Lugar Procedencia',
						'Producto Conforme',
						'Cantidad Factura',
						'Cantidad Entrada',
						'Lote',
						'Bodega',
						'Ubicación',
						'Precio Unitario Promedio',
						'Valor total con IVA',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_entradaalmacen] = array_merge($array_campos[$this->cod_entradaalmacen], $campos);

			$usuario_revisa_aprueba_id = null;
			$usuario_recibe_id = null;
			foreach($array_empleados AS $dataEmp){
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id'])
					$usuario_revisa_aprueba_id = $dataEmp['texto_opcion'];
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id'])
					$usuario_recibe_id = $dataEmp['texto_opcion'];
			}
            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'usuario_revisa_aprueba_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_revisa_aprueba_id:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Ingresa Parte', 
                    'nombre_campo' => 'usuario_recibe_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_recibe_id:null),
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
                    'texto_campo' => 'Firma Persona Ingresa Parte', 
                    'nombre_campo' => 'firma_entrega',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_entradaalmacen] = array_merge($array_campos[$this->cod_entradaalmacen], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para translado
	** Se usa en translado
	**/
	public function translado($array_data_transaccion, $array_empleados, $array_parte, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion){
	  try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_translado, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			// Lista bodegas destino
			$array_lista_bodegas = [];
			foreach($array_bodega AS $keyBod => $dataBod){
				$array_lista_bodegas[$keyBod] = [
					'value_opcion' => $keyBod, 
					'texto_opcion' => $dataBod['nombre']
				];
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_translado.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema. <br>Se asignará cuando se guarde la transacción',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],

                [
                    'texto_campo' => 'Bodega Origen', 
                    'nombre_campo' => 'bodega_origen_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null, 
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id']):(($array_data_transaccion['accion'] == 'ver')?$array_lista_bodegas[$array_data_transaccion['DetalleTransaccionParte']['bodega_origen_id']]['texto_opcion']:null),
					'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_lista_bodegas,
				],
                [
                    'texto_campo' => 'Bodega destino', 
                    'nombre_campo' => 'bodega_destino_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => null, 
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id']):(($array_data_transaccion['accion'] == 'ver')?$array_lista_bodegas[$array_data_transaccion['DetalleTransaccionParte']['bodega_destino_id']]['texto_opcion']:null),
					'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_lista_bodegas,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
				],
            ];
            $array_campos[$this->cod_translado] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items translado',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '2000px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'obligatorio_campo' => 1,
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'fecha_caducidad' => [
								'type' => 'date',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_caducidad',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'lote' => [
								// 'type' => 'text',
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Fecha Caducidad',
						'Cantidad Transladada',
						'Lote',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_translado] = array_merge($array_campos[$this->cod_translado], $campos);

			$usuario_revisa_aprueba_id = null;
			$usuario_recibe_id = null;
			foreach($array_empleados AS $dataEmp){
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id'])
					$usuario_revisa_aprueba_id = $dataEmp['texto_opcion'];
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id'])
					$usuario_recibe_id = $dataEmp['texto_opcion'];
			}
            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'usuario_revisa_aprueba_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_revisa_aprueba_id:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Ingresa Parte', 
                    'nombre_campo' => 'usuario_recibe_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_recibe_id:null),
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
                    'texto_campo' => 'Firma Persona Ingresa Parte', 
                    'nombre_campo' => 'firma_entrega',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_translado] = array_merge($array_campos[$this->cod_translado], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para lista suministros
	** Se usa en lista suministros
	**/
	public function listasuministro($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_listasuministro, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
						
					}
				}
			}

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_requisicion, ":activate" => 1])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;

            $campos = [];
            // Campos header
            $campos = [
                // Campos encabezado
                [
                    'texto_campo' => 'Nro Consecutivo',
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_listasuministro.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Requisición', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_requisicion,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
            ];
            $array_campos[$this->cod_listasuministro] = $campos;


            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items lista suministro',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '1500px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'id_campo_data' => 'descripcion_extension',
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cantidad_requerida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_requerida',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'lote' => [
								'type' => 'text',
								'text_align' => 'center',
								'obligatorio_campo' => 0,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'center',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega
							],
							'ubicacion' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'ubicacion',
								'data_name' => 'ubicacion',
								'opciones' => $array_ubicacion
							],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Unidad Medida',
						'Cantidad Requisición',
						'Cantidad',
						'Lote',
						'Bodega',
						'Ubicación',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_listasuministro] = array_merge($array_campos[$this->cod_listasuministro], $campos);

			$usuario_revisa_aprueba_id = null;
			$usuario_recibe_id = null;
			foreach($array_empleados AS $dataEmp){
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id'])
					$usuario_revisa_aprueba_id = $dataEmp['texto_opcion'];
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id'])
					$usuario_recibe_id = $dataEmp['texto_opcion'];
			}
            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'usuario_revisa_aprueba_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_revisa_aprueba_id:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Recibe Parte', 
                    'nombre_campo' => 'usuario_recibe_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_recibe_id:null),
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
                    'texto_campo' => 'Firma Persona Ingresa Parte', 
                    'nombre_campo' => 'firma_entrega',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_listasuministro] = array_merge($array_campos[$this->cod_listasuministro], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Formulario para salida almacén
	** Se usa en salida almacén
	**/
	public function salidaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_bodega, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_salidaalmacen, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					// Debe estar activo el concepto y se valida. Si es edicion viene un id_concepto por defecto por lo cual solo debe cargar esa opcion
					if($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']){
						if($dataConcepto->activate == 1 &&
							$dataConcepto->conceptoTransaccion->activate == 1 &&
							($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
						){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}else{
						if($dataConcepto->activate == 1 && $dataConcepto->conceptoTransaccion->activate == 1){
							$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
								'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
								'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
							];
						}
					}
				}
			}

			// Si es una creacion documento se valida que no este asociados a otro documento actualmente
			$cond_doc = '';
			// if($array_data_transaccion['accion'] != 'editar' && $array_data_transaccion['accion'] != 'ver'){
				// $cond_doc = ' AND detalle_transaccion_parte_padre_id IS NOT NULL';
			// }

			$lista_documentos_asociados = DetalleTransaccionParte::find()
				->select('detalle_transaccion_parte.id_detalle_transaccion_parte, codigo_doc, detalle_transaccion_parte.id_estado_documento_transaccion, detalle_transaccion_parte.motivo_id')
				->innerJoin('tipo_transaccion', 'detalle_transaccion_parte.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion')
				->where("tipo_transaccion.codigo=:codigo AND detalle_transaccion_parte.activate=:activate $cond_doc", 
				[":codigo" => $this->cod_requisicion, ":activate" => 1])
				->andWhere(['<>','id_estado_documento_transaccion',3])
				->andWhere(['=','aprobacion_documento',1])
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->motivo->nombre.' -> '.$data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;

			$centroCosto = Ubicacion::find()
				->where("activate=:activate", [":activate" => 1])
			->all();
			$array_centrocosto = [];
			foreach($centroCosto as $key => $value) {
				$array_centrocosto[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
			}

			// Validar permiso ver costos
			$class_visible = 'hide';
			if(isset(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][475]['permisos'][86])){
				$class_visible = '';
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
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo']:$this->cod_salidaalmacen.'-XXXX',
                    'texto_ayuda_campo' => 'Código del documento dado por el sistema',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Transacción', 
                    'nombre_campo' => 'fecha_transaccion', 
                    'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['fecha_transaccion']:date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 2,
                    'salto_campo' => 'N',
                ],
				[
					'texto_campo' => 'Consecutivo Alterno',
					'nombre_campo' => 'consecutivo_alterno', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['consecutivo_alterno']:null, 
					'texto_ayuda_campo' => 'Código del documento dado por otro sistema',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'n',
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Concepto', 
					'nombre_campo' => 'motivo_salida',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_conceptos,
				],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
				],
				[
					'texto_campo' => 'Nro orden trabajo', 
					'nombre_campo' => 'nro_ot', 
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'field',
					'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['nro_ot']:null, 
					'texto_ayuda_campo' => '',
					'modal' => 'data-modal="S"',
					'nombre_modal' => 'Lista_ots',
					'cell_bootstrap_campo' => 2,
					'salto_campo' => 'N',
					// 'opciones' => $lista_ordenes,
					'placeholder' => '',
				],
				[
					'texto_campo' => 'Estado documento', 
					'nombre_campo' => 'id_estado_documento_transaccion',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')
						?($array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
						:(($array_data_transaccion['accion'] == 'creacion' || !$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte'])
							?($this->estado_elaboracion)
							:($array_estado_documento_transaccion[$array_data_transaccion['DetalleTransaccionParte']['id_estado_documento_transaccion_parte']]['texto_opcion'])
						),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 4,
					'salto_campo' => 'N',
					'opciones' => $array_estado_documento_transaccion,
				],
				[
					'texto_campo' => 'Requisición', 
					'nombre_campo' => 'detalle_transaccion_parte_padre_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_requisicion,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
            ];
            $array_campos[$this->cod_salidaalmacen] = $campos;

            // Campos body
            $campos = [
				[
					'texto_campo' => 'Items salida almacén',
					'nombre_campo' => 'items_requisicion', 
					'tipo_campo_campo' => 'table',
					'obligatorio_campo' => null,
					'valor_campo' => null, 
					'texto_ayuda_campo' => 'Lista de partes requeridas',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'S',
					'placeholder' => '',
					'width_table' => '2300px',
					'columnas' => [
						'id' => ['indice'], 
						'cols' => [
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'id_campo_data' => 'identificador',
								'text_value' => null,
								'value' => $array_data_transaccion['ContenidoTransaccionParte']['id_parte_marca'],
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '250px',
								'id_campo_data' => 'nombre',
							],
							'referencia_inteligente' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'referencia_inteligente',
							],
							'marca' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'marca',
							],
							'extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'extension',
							],
							'descripcion_extension' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'activo_id' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'activo_id',
								'data_name' => 'activo_id',
								'opciones' => $array_activos,
							],
							'id_centro_costo' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'id_centro_costo',
								'opciones' => $array_centrocosto,
							],
							'unidad_medida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'unidad_medida',
							],
							'cod_marcado_fisico' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
							],
							'fecha_fin_garantia' => [
								'type' => 'date',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '150px',
								'class' => '',
								'id_campo_data' => 'fecha_fin_garantia',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega,
							],
							'lote' => [
								// 'type' => 'text',
								'type' => 'select',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
							'cantidad_inventario' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => 'form-control text-center',
								'id_campo_data' => 'cantidad_inventario',
							],
							'cantidad_requerida' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_requerida',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'precio_unitario' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => "$class_visible",
								'id_campo_data' => 'precio_unitario',
								// 'id_campo_data' => 'valor_unitario',
							],
							'precio_unitario_promedio' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => "$class_visible",
								'id_campo_data' => 'precio_unitario_promedio',
								// 'id_campo_data' => 'valor_unitario',
							],
							'precio_unitario_promedio_con_iva' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => "$class_visible",
								'id_campo_data' => 'precio_unitario_promedio_con_iva',
							],
							'valor_total_con_iva' => [
								'type' => 'number',
								'text_align' => 'center',
								'obligatorio_campo' => 1,
								'width' => '100px',
								'class' => "$class_visible",
								'id_campo_data' => 'valor_total_con_iva',
							],
							'cad_impuestos' => [
								'type' => 'label',
								'text_align' => 'left',
								'width' => '250px',
								'class' => '',
								'id_campo_data' => 'cad_impuestos',
							],
							// 'descuento' =>  [
								// 'type' => 'number',
								// 'text_align' => 'center',
								// 'obligatorio_campo' => 1,
								// 'width' => '100px',
								// 'class' => '',
								// 'id_campo_data' => 'descuento',
							// ],
						],
						'acciones' => ['marcar', 'editar', 'eliminar']
					],
					'titulos_columnas' => [
						'Nombre según empresa',
						'Referencia Inteligente',
						'marca',
						'Extensión',
						'descripción extensión',
						'Activo',
						'Centro Costo',
						'Unidad Medida',
						'Cod. Marcado Fisico',
						'Fecha Fin Garantía',
						'Bodega Salida',
						'Lote',
						'Cantidad Inventario', 
						'Cantidad Requisición',
						'Cantidad Salida(E/S)',
						'Costo Unitario',
						'Costo promedio',
						'Costo promedio Con Iva',
						'Valor Total Con IVA',
						'Impuestos (%)',
						// 'Descuento (%)',
						''
					],
					// 'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
					'ajax' => 'suministros%2Fbusqueda_partemarca',
				],
			];
			$array_campos[$this->cod_salidaalmacen] = array_merge($array_campos[$this->cod_salidaalmacen], $campos);

			$usuario_revisa_aprueba_id = null;
			$usuario_recibe_id = null;
			foreach($array_empleados AS $dataEmp){
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id'])
					$usuario_revisa_aprueba_id = $dataEmp['texto_opcion'];
				if($dataEmp['value_opcion'] == $array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id'])
					$usuario_recibe_id = $dataEmp['texto_opcion'];
			}
            // Campos footer
            $campos = [
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => 'observaciones',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'textarea',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion'])?$array_data_transaccion['DetalleTransaccionParte']['observaciones']:'', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'usuario_revisa_aprueba_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_revisa_aprueba_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_revisa_aprueba_id:null),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Recibe Parte', 
                    'nombre_campo' => 'usuario_recibe_id',
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['usuario_recibe_id']):(($array_data_transaccion['accion'] == 'ver')?$usuario_recibe_id:null),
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
                    'texto_campo' => 'Firma Persona Recibe Parte', 
                    'nombre_campo' => 'firma_entrega',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 0,
                    'valor_campo' => '<br/><br/><br/><p class = "text-left" style="font-size:0.6em">Firme acá</p>', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
				[
					'tipo_campo_campo' => 'vacio',
					'cell_bootstrap_campo' => 12,
					'salto_campo' => 'N',
				],
                [
                    'texto_campo' => 'Persona Realiza Documento', 
                    'nombre_campo' => 'usuario_id', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 0,
					'valor_campo' => ($array_data_transaccion['accion']=='ver')?$array_data_transaccion['DetalleTransaccionParte']['usuario_id']:Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => 'Persona que realiza la transacción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            $array_campos[$this->cod_salidaalmacen] = array_merge($array_campos[$this->cod_salidaalmacen], $campos);

			return $array_campos;
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Metodo para guardar documento transaccion de
	** Por POST se usa desde suministros
	** Por POST se usa desde gestion de mantenimiento(planeacion, programacion y ejecucion)
	**/
    public function actionCrear_documento_transaccion(){
        try {
            date_default_timezone_set('America/Bogota');
			ini_set('default_socket_timeout', 600);

			// echo "<pre>post = ";print_r(Yii::$app->request->post());  die;

            if (Yii::$app->request->post() || $array_data_transaccion) {
				$transaction = Yii::$app->db->beginTransaction();

				if(Yii::$app->request->post() && !$array_data_transaccion){
					$id_parte = null;$array_data_parte = [];$array_data_transaccion = [];
					foreach(Yii::$app->request->post() AS $key => $valor){
						if (strpos($key, 'identificador_') !== false) {
							$id_parte = str_replace(',', '', $valor);
							$array_data_parte[$id_parte]['identificador'] = str_replace(',', '', $valor);
						}else{
							if(isset($id_parte) && strpos($key, (string)$id_parte) !== false) {
								$array_data_parte[$id_parte][str_replace('_'.$id_parte, '', $key)] = str_replace(',', '', $valor);
							}else{
								$array_data_transaccion[$key] = str_replace(',', '', $valor);
							}
						}
					}
				}
				// echo "<pre>array_data_parte = ";print_r($array_data_parte);//die();
				// Obtener información orden trabajo
				if(Yii::$app->request->post('accion')=='creacion'){
					$id_orden_trabajo = Yii::$app->request->post('id_orden_trabajo');
				}else{
					$id_orden_trabajo = Yii::$app->request->post('nro_ot');
				}

				// Si el documento se realiza desde modulo de activos seguros - planeacion ot
				if(Yii::$app->request->post('accion')=='creacion'){
					$array_data_transaccion['fecha_transaccion'] = date('Y-m-d H:i:s');
					$array_data_transaccion['nro_ot'] = $id_orden_trabajo;
					$array_data_parte_aux = $array_data_parte;
					// $array_data_parte_aux = array_values($array_data_parte_aux);
					$array_data_parte = [];

					$OrdenTrabajo = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $id_orden_trabajo, 'activate' => 1]);					

					// Consulta las tareas en la orden de trabajo
					$Tareas = Tarea::find()
						->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => $id_orden_trabajo])
					->All();

					if(Yii::$app->request->post('clase_rot') == 'herramientas'){
						$ids_identificador = [];
						foreach($array_data_parte_aux AS $key => $values){
							$ids_identificador[$values['identificador']] = $values['identificador'];
						}

						foreach($Tareas AS $dataTareas){
							// Herramientas asociadas en la planeación a cada una de las tareas en la orden de trabajo
							$partesTarea = TareaHerramienta::find()
								->innerJoin('herramienta','herramienta.id_herramienta = tarea_herramienta.id_herramienta')
								->innerJoin('parte_marca', 'parte_marca.parte_id = herramienta.id_parte')
								->where("tarea_herramienta.id_tarea=:id_tarea AND tarea_herramienta.activate=:activate AND aprobado=:aprobado", [":id_tarea" => $dataTareas->id_tarea, ':aprobado' => 1, ':activate' => 1])
								->andWhere(['IN', 'parte_marca.id_parte_marca', $ids_identificador])
							->All();
							foreach($partesTarea AS $index => $dataPartesTarea){
								// echo "<pre>partesTarea ";print_r($dataPartesTarea->herramienta->parte->parteMarcas);die;
								$index = count($array_data_parte ?? []);

								$referencia_inteligente = $dataPartesTarea->herramienta->parte->referencia_inteligente;

								if(Yii::$app->request->post('proceso') == 'planeacion'){
									$cantidad = $dataPartesTarea->cantidad_planeacion;
								}

								if(Yii::$app->request->post('proceso') == 'programacion'){
									$cantidad = $dataPartesTarea->cantidad_programacion;
								}

								if(Yii::$app->request->post('proceso') == 'ejecucion'){
									$cantidad = $dataPartesTarea->cantidad_ejecucion;
								}

								$inventario = (new Consultas)->inventarioInfomante($dataPartesTarea->herramienta->id_parte, 'bodegas_busqueda_herramientas');
								// Se obtiene id_parte_marca de la marcas
								$cantinventario = 0;
								$id_parte_marca = null;
								foreach($dataPartesTarea->herramienta->parte->parteMarcas AS $datapartemarca){
									if($datapartemarca->activate == 1){
										if($inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'] >= $cantidad){
											$id_parte_marca = $datapartemarca->id_parte_marca;
											$referencia_alterna = $datapartemarca->referencia_alterna;
											$marca = $datapartemarca->marca->nombre;
											$unidad_medida_garantia = $datapartemarca->unidad_medida_garantia;
											$cantinventario+=$inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'];
										}
									}
								}
								$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $id_parte_marca]);

								$array_data_parte[$index] = [
									'id_tarea' => $dataPartesTarea->id_tarea,
									'identificador' => $id_parte_marca,
									'id_parte' => $dataPartesTarea->herramienta->id_parte,
									'referencia_inteligente' => $referencia_inteligente,
									'extension' => $referencia_alterna,
									'cantidad' => $cantidad,
									'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
									'unidad_medida_garantia' => $unidad_medida_garantia,
									'cod_unidad_medida_garantia' => $dataPartesTarea->herramienta->parte->unidadMedidaCompra->codigo,
									'valor_garantia' => $ParteMarca->attributes['valor_garantia'],
									'cantidad_requerida' => $cantidad,
									'cantidad_solicitada' => $cantidad, 
									'id_centro_costo' => $dataTareas->activo->id_ubicacion,
									'id_cuenta_contable' => $dataPartesTarea->herramienta->parte->attributes['id_cuenta_contable'],
									'activo_id' => $dataTareas->id_activo,
									'cantidad_inventario_actual' => $cantinventario, // Consulta cantidad inventario de parte
									'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
									'id_politica_tarea' => $dataTareas->tareaPolitica->id_politica,
								];

								if($ParteMarca->parteMarcaRelacionTmaestras){
									foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
										if($dataMRTM->activate == 1){
											$array_data_parte[$index]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
										}
									}
								}
							}
						}

						// herramientas asociadas en la planeación a la orden de trabajo
						$HerramientasOT = OrdenTrabajoHerramienta::find()
							->innerJoin('herramienta','herramienta.id_herramienta = orden_trabajo_herramienta.id_herramienta')
							->innerJoin('parte_marca', 'parte_marca.parte_id = herramienta.id_parte')
							->where("id_orden_trabajo=:id_orden_trabajo AND orden_trabajo_herramienta.activate=:activate AND aprobado=:aprobado", [":id_orden_trabajo" => $id_orden_trabajo, ':aprobado' => 1, ':activate' => 1])
							->andWhere(['IN', 'parte_marca.id_parte_marca', $ids_identificador])
						->All();
						 // echo "<pre>";print_r($HerramientasOT);  die;
						foreach($HerramientasOT AS $dataHerramientasOt){
							$index1 = count($array_data_parte ?? []);
							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$cantidad = $dataHerramientasOt->cantidad_planeacion;
							}

							if(Yii::$app->request->post('proceso') == 'programacion'){
								$cantidad = $dataHerramientasOt->cantidad_programacion;
							}

							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$cantidad = $dataHerramientasOt->cantidad_ejecucion;
							}

							$inventario = (new Consultas)->inventarioInfomante($dataHerramientasOt->herramienta->id_parte, 'bodegas_busqueda_herramientas');
							$referencia_inteligente = $dataHerramientasOt->herramienta->parte->referencia_inteligente;

							// Se obtiene id_parte_marca de la marcas
							$cantinventario = 0;
							$id_parte_marca = null;
							foreach($dataHerramientasOt->herramienta->parte->parteMarcas AS $datapartemarca){
								if($datapartemarca->activate == 1){
									$id_parte_marca = $datapartemarca->id_parte_marca;
									$referencia_alterna = $datapartemarca->referencia_alterna;
									$marca = $datapartemarca->marca->nombre;
									$unidad_medida_garantia = $datapartemarca->unidad_medida_garantia;
									$valor_garantia = $datapartemarca->valor_garantia;
									$cantinventario+=$inventario[$datapartemarca->id_parte_marca]['cantidad_inventario'];
								}
							}

							// Verificar que la herramienta no tenga salidas de almacen
							$DetalleTransaccionParte = DetalleTransaccionParte::find()
								->InnerJoin('contenido_transaccion_parte','contenido_transaccion_parte.id_contenido_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.activate = 1')
								->where('detalle_transaccion_parte.id_tipo_transaccion=:id_tipo_transaccion 
										AND orden_trabajo_id=:orden_trabajo_id 
										AND parte_marca_id=:parte_marca_id 
										AND detalle_transaccion_parte.activate=:activate
								',[
									':id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'],
									':orden_trabajo_id' => $dataTareas->id_orden_trabajo,
									':parte_marca_id' => $id_parte_marca,
									':activate' => 1
								])
							->One();
							// Consultar si la orden ya tiene una Salida 
							if($DetalleTransaccionParte){
								$descartar = 'S';
							}else{
								$descartar = 'N';
								if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
									$id_estado = 1;
									$parametros = "
										<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
										<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
										<p_ot>OTADMIN = #".Yii::$app->request->post('id_orden_trabajo')."</p_ot>
											<p_ref>".TRIM($referencia_inteligente)."</p_ref>
											<p_ext>".TRIM(htmlspecialchars($referencia_alterna))."</p_ext>
										<p_est>".$id_estado."</p_est>
										<p_tar>%</p_tar>
									";

									$objetos = new SuministrosController(null, null);
									$resp = $objetos->consultaSIESA($parametros, 'SALIDAALMACENPAOT');
									$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
									// echo "<pre>resp = ";print_r($resp);die;
									if($resp['f350_consec_docto']){
										$descartar = 'S';
									}
								}
							}
							
							if($descartar == 'N'){
								if (!isset($inventario)) {
									Yii::error("error consulta inventario SIESA para : " . print_r($id_parte_marca, true), "error", "application.controller.SuministrosController");

									return $this->renderAjax('formato_movimientos', [
										'array_documentos' => [],
										'array_data_proveedor' => [],
										'permisos' => [],
										'rot' => 'S',
										'rot_existente' => 'S',
										'error_siesa' => 'S',
									]);
									exit;
								}

								// Consulta centro de costo del activo involucrado
								$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataHerramientasOt->ordenTrabajo->tareas[0]->activo->id_ubicacion, 'activate' => 1]);

								$array_data_parte[$index1] = [
									'id_tarea' => null, // $dataHerramientasTarea->id_tarea,
									'identificador' => $id_parte_marca,
									'id_parte' => $dataHerramientasOt->herramienta->parte->id_parte,
									'referencia_inteligente' => $referencia_inteligente,
									'extension' => $referencia_alterna,
									'cantidad' => $cantidad,
									'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
									'unidad_medida_garantia' => $unidad_medida_garantia,
									'cod_unidad_medida_garantia' => $dataHerramientasOt->herramienta->parte->unidadMedidaCompra->codigo,
									'valor_garantia' => $valor_garantia,
									'cantidad_requerida' => $cantidad,
									'cantidad_solicitada' => $cantidad, 
									'id_centro_costo' => $centro_costo->id_ubicacion,
									'id_cuenta_contable' => $dataHerramientasOt->herramienta->parte->id_cuenta_contable,
									'activo_id' => $dataHerramientasOt->ordenTrabajo->tareas[0]->activo->id_activo,
									'cantidad_inventario_actual' => $cantinventario, // Consulta cantidad inventario de parte
									'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
									'id_politica_tarea' => $dataTareas->tareaPolitica->id_politica,
								];
							}
						}
					}else{
						foreach($Tareas AS $dataTareas){
							// $id_parte_marcas = explode(',', str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')));

							$id_parte_marcas = [];$id_tareas = [];
							$ids_partes = explode(',', str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')));
							foreach($ids_partes AS $values){
								$data = explode('-', $values);
								$id_parte_marcas[] = $data[0];
								if($data[1])
									$id_tareas[] = $data[1];
							}

							// Partes asociadas en la planeación a cada una de las tareas en la orden de trabajo
							$partesTarea = TareaParteMarca::find()
								->where("id_tarea=:id_tarea AND activate=:activate AND aprobado=:aprobado", [":id_tarea" => $dataTareas->id_tarea, ':aprobado' => 1, ':activate' => 1])
								->andWhere(['IN', 'id_parte_marca', $id_parte_marcas])
								->andWhere(['IN', 'id_tarea', $id_tareas])
							->All();

							foreach($partesTarea AS $index => $dataPartesTarea){
								$index = count($array_data_parte ?? []);
								if(Yii::$app->request->post('proceso') == 'planeacion'){
									$cantidad = $array_data_parte_aux[$dataPartesTarea->id_parte_marca]['cantidad-'.$dataPartesTarea->id_tarea];
								}

								if(Yii::$app->request->post('proceso') == 'programacion'){
									$cantidad = $array_data_parte_aux[$dataPartesTarea->id_parte_marca]['cantidad-'.$dataPartesTarea->id_tarea];
								}

								if(Yii::$app->request->post('proceso') == 'ejecucion'){
									$cantidad = $array_data_parte_aux[$dataPartesTarea->id_parte_marca]['cantidad-'.$dataPartesTarea->id_tarea];
								}
								$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesTarea->id_parte_marca]);

								// Consulta cantidad inventario
								$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');

								$array_data_parte[$index] = [
									'id_tarea' => $dataPartesTarea->id_tarea,
									'identificador' => $dataPartesTarea->id_parte_marca,
									'id_parte' => $ParteMarca->parte->attributes['id_parte'],
									'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
									'extension' => $ParteMarca->attributes['referencia_alterna'],
									'cantidad' => $cantidad,
									'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
									'unidad_medida_garantia' => $ParteMarca->attributes['unidad_medida_garantia'],
									'cod_unidad_medida_garantia' => $ParteMarca->parte->unidadMedidaCompra->codigo,
									'valor_garantia' => $ParteMarca->attributes['valor_garantia'],
									'cantidad_requerida' => $cantidad,
									'cantidad_solicitada' => $cantidad, 
									'id_centro_costo' => $dataTareas->activo->id_ubicacion,
									'id_cuenta_contable' => $ParteMarca->parte->attributes['id_cuenta_contable'],
									'activo_id' => $dataTareas->id_activo,
									'cantidad_inventario_actual' => $cantidad_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte
									'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
									'id_politica_tarea' => $dataTareas->tareaPolitica->id_politica,
								];

								foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
									if($dataMRTM->activate == 1){
										$array_data_parte[$index]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
									}
								}
							}
						}

						// Partes asociadas en la planeación a la orden de trabajo
						$partesOT = OrdenTrabajoParte::find()
							->where("id_orden_trabajo=:id_orden_trabajo AND activate=:activate AND aprobado=:aprobado AND 
							(
								id_parte_marca IN (".str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')).")
								OR
								id_parte IN (".str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')).")
							)
							", [":id_orden_trabajo" => $id_orden_trabajo, ':aprobado' => 1, ':activate' => 1])
						->All();
						// echo "<pre>partesOT = ";print_r($partesOT);die;
						foreach($partesOT AS $index0 => $dataPartesOT){
							$index1 = count($array_data_parte ?? []);
							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$cantidad = $array_data_parte_aux[$dataPartesOT->id_parte_marca]['cantidad'];
							}

							if(Yii::$app->request->post('proceso') == 'programacion'){
								$cantidad = $array_data_parte_aux[$dataPartesOT->id_parte_marca]['cantidad'];
							}

							if(Yii::$app->request->post('proceso') == 'ejecucion'){
								$cantidad = $array_data_parte_aux[$dataPartesOT->id_parte_marca]['cantidad'];
							}

							if(!$dataPartesOT->id_parte_marca){
								echo json_encode(array('success' => 0, 'msg' => '<label>Por favor actualice la parte con referencia '.$dataPartesOT->parte->referencia_inteligente.'</label>'));exit;
							}

							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesOT->id_parte_marca]);

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
							
							$array_data_parte[$index1] =  [
								'identificador' => $dataPartesOT->id_parte_marca,
								'id_parte' => $ParteMarca->parte->attributes['id_parte'],
								'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
								'extension' => $ParteMarca->attributes['referencia_alterna'],
								'cantidad' => $cantidad,
								'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
								'unidad_medida_garantia' => $ParteMarca->attributes['unidad_medida_garantia'],
								'cod_unidad_medida_garantia' => $ParteMarca->parte->unidadMedidaCompra->codigo,
								'valor_garantia' => $ParteMarca->attributes['valor_garantia'],
								'cantidad_requerida' => $cantidad,
								'cantidad_solicitada' => $cantidad, 
								'id_centro_costo' => $dataTareas->activo->id_ubicacion,
								'id_cuenta_contable' => $ParteMarca->parte->attributes['id_cuenta_contable'],
								'activo_id' => $dataTareas->id_activo,
								'cantidad_inventario_actual' => $cantidad_inventario[$dataPartesOT->id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte
								'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
								'id_politica_tarea' => $dataTareas->tareaPolitica->id_politica,
							];

							foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
								if($dataMRTM->activate == 1){
									$array_data_parte[$index1]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
								}
							}
						}
					}
				}else{
					if(Yii::$app->request->post('accion')=='editar' || Yii::$app->request->post('aprobacion') == 1){
						$array_data_transaccion['fecha_transaccion'] = date('Y-m-d H:i:s');
						$array_data_transaccion['nro_ot'] = $id_orden_trabajo;
						$OrdenTrabajo = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $id_orden_trabajo, 'activate' => 1]);

						$parte_marcas = explode(',', str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')));

						foreach($parte_marcas AS $id_parte_marca){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $id_parte_marca]);

							if($id_orden_trabajo){
								$politica = TareaPolitica::find()
									->select('tarea_politica.id_politica')
									->innerJoin("tarea", "tarea.id_tarea_politica = tarea_politica.id_tarea_politica
												AND tarea.id_orden_trabajo = ".$id_orden_trabajo)
									->innerJoin("tarea_teorica","tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica 
												AND tarea_teorica.activate = 1")
									->leftJoin("parte","parte.id_parte = tarea_teorica.id_parte
												AND parte.referencia_inteligente = '".$ParteMarca->parte->attributes['referencia_inteligente']."'")
									->leftJoin("parte_marca","parte.id_parte = parte_marca.parte_id 
												AND parte_marca.activate = 1
												AND parte_marca.id_parte_marca = $id_parte_marca
												AND parte_marca.referencia_alterna = '".$ParteMarca->attributes['referencia_alterna']."'")
									->Where(["=", "tarea_politica.activate", 1])
									->limit(1)
								->One();
								$idpolitica = $politica->attributes['id_politica'];

								if(Yii::$app->request->post('origen') == 'requisiciones'){
									$idpolitica = $ParteMarca->parte->id_politica_mantenimiento;
								}
							}else{
								// echo "<pre>";print_r($ParteMarca->parte->id_politica_mantenimiento);
								$idpolitica = $ParteMarca->parte->id_politica_mantenimiento;
							}

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
							$Activo = Activo::findOne(['id_activo' => $array_data_transaccion['activo']]);
							$id_centro_costo = $Activo->id_ubicacion;
							// En una requisición si activo se toma el centro de costo de las tardes agregadas en la tabla de items
							if(Yii::$app->request->post('origen')=='requisiciones'){
								$id_centro_costo = $array_data_parte[$id_parte_marca]['id_centro_costo'];
							}

							// Si es salida de almacen
							if(Yii::$app->request->post('id_tipo_transaccion')=='10'){
								$id_centro_costo = $array_data_parte[$id_parte_marca]['id_centro_costo'];
							}

							$bodega_id = $array_data_parte[$id_parte_marca]['bodega'];
							$ubicacion_id = $array_data_parte[$id_parte_marca]['ubicacion'];
							$lote = $array_data_parte[$id_parte_marca]['lote'];
							$ubicacion_procedencia_id = $array_data_parte[$id_parte_marca]['lugar_procedencia'];
							$fecha_fin_garantia = $array_data_parte[$id_parte_marca]['fecha_fin_garantia'];

							$array_data_parte[$id_parte_marca] =  [
								'identificador' => $id_parte_marca,
								'id_parte' => $ParteMarca->parte->attributes['id_parte'],
								'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
								'extension' => $ParteMarca->attributes['referencia_alterna'],
								'cantidad' => $array_data_parte[$id_parte_marca]['cantidad'],
								'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
								'unidad_medida_garantia' => $ParteMarca->attributes['unidad_medida_garantia'],
								'cod_unidad_medida_garantia' => $ParteMarca->parte->unidadMedidaCompra->codigo,
								'valor_garantia' => $ParteMarca->attributes['valor_garantia'],
								'cantidad_requerida' => $array_data_parte[$id_parte_marca]['cantidad'],
								'cantidad_solicitada' => $array_data_parte[$id_parte_marca]['cantidad'],
								'cantidad_pendiente' => $array_data_parte[$id_parte_marca]['cantidad_pendiente'],
								'id_centro_costo' => $array_data_parte[$id_parte_marca]['centro_costo']?$array_data_parte[$id_parte_marca]['centro_costo']:$id_centro_costo,
								'id_cuenta_contable' => $ParteMarca->parte->attributes['id_cuenta_contable'],
								'activo_id' => $Activo->attributes['id_ubicacion'],
								'cantidad_inventario_actual' => $cantidad_inventario[$id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte
								'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
								'id_politica_tarea' => $idpolitica,
								'bodega' => $bodega_id,
								'ubicacion' => $ubicacion_id,
								'lote' => $lote,
								'fecha_fin_garantia' => date_format(date_create($fecha_fin_garantia), "Y-m-d"),
							];

							foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
								if($dataMRTM->activate == 1){
									$array_data_parte[$id_parte_marca]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
								}
							}
						}
					}else{
						// Requisición materiales
						$parte_marcas = explode(',', str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')));

						foreach($parte_marcas AS $id_parte_marca){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $id_parte_marca]);

							$politica = TareaPolitica::find()
								->select('tarea_politica.id_politica')
								// ->innerJoin("tarea", "tarea.id_tarea_politica = tarea_politica.id_tarea_politica
											// AND tarea.id_orden_trabajo = ".$id_orden_trabajo)
								->innerJoin("tarea_teorica","tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica 
											AND tarea_teorica.activate = 1")
								->leftJoin("parte","parte.id_parte = tarea_teorica.id_parte
											AND parte.referencia_inteligente = '".$ParteMarca->parte->attributes['referencia_inteligente']."'")
								->leftJoin("parte_marca","parte.id_parte = parte_marca.parte_id 
											AND parte_marca.activate = 1
											AND parte_marca.id_parte_marca = $id_parte_marca
											AND parte_marca.referencia_alterna = '".$ParteMarca->attributes['referencia_alterna']."'")
								->Where(["=", "tarea_politica.activate", 1])
								->limit(1)
							->One();

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
							$Activo = Activo::findOne(['id_activo' => $array_data_transaccion['activo']]);

							$id_centro_costo = $array_data_parte[$id_parte_marca]['id_centro_costo'];
							$bodega_id = $array_data_parte[$id_parte_marca]['bodega'];
							$ubicacion_id = $array_data_parte[$id_parte_marca]['ubicacion'];
							$lote = $array_data_parte[$id_parte_marca]['lote'];
							$fecha_fin_garantia = $array_data_parte[$id_parte_marca]['fecha_fin_garantia'];
							$ubicacion_procedencia_id = $array_data_parte[$id_parte_marca]['lugar_procedencia'];

							$cantidad_requerida = 0;$cantidad_solicitada=0;
							if(Yii::$app->request->post('origen') == 'requisiciones'){
								$cantidad_requerida = $array_data_parte[$id_parte_marca]['cantidad'];
								$cantidad_solicitada = $array_data_parte[$id_parte_marca]['cantidad'];
							}

							$array_data_parte[$id_parte_marca] =  [
								'identificador' => $id_parte_marca,
								'id_parte' => $ParteMarca->parte->attributes['id_parte'],
								'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
								'extension' => $ParteMarca->attributes['referencia_alterna'],
								'cantidad' => $array_data_parte[$id_parte_marca]['cantidad'],
								'id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
								'unidad_medida_garantia' => $array_data_parte[$id_parte_marca]['unidad_medida_garantia'],
								'cod_unidad_medida_garantia' => $ParteMarca->parte->unidadMedidaCompra->codigo,
								'valor_garantia' => $array_data_parte[$id_parte_marca]['valor_garantia'],
								'cantidad_requerida' => $cantidad_requerida,
								'cantidad_solicitada' => $cantidad_solicitada,
								'cantidad_pendiente' => $array_data_parte[$id_parte_marca]['cantidad_pendiente'],
								'id_centro_costo' => $id_centro_costo?$id_centro_costo:$Activo->id_ubicacion,
								'id_cuenta_contable' => $ParteMarca->parte->attributes['id_cuenta_contable'],
								'activo_id' => $array_data_parte[$id_parte_marca]['activo_id']?$array_data_parte[$id_parte_marca]['activo_id']:$Activo->attributes['id_ubicacion'],
								'cantidad_inventario_actual' => $cantidad_inventario[$id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte
								'fecha_entrega' => $array_data_parte[$id_parte_marca]['fecha_entrega']?$array_data_parte[$id_parte_marca]['fecha_entrega']:date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
								'id_politica_tarea' => $politica->attributes['id_politica'],
								'ubicacion_entrega_id' => $array_data_parte[$id_parte_marca]['lugar_entrega'],
								'valor_unitario' => $array_data_parte[$id_parte_marca]['precio_unitario'],
								'descuento' => $array_data_parte[$id_parte_marca]['descuento'],
								'nro_solicitud_compra' => Yii::$app->request->post('nro_solicitud_compra'),
								'nro_orden_compra' => $array_data_parte[$id_parte_marca]['nro_orden_compra'],
								'lugar_procedencia' => $ubicacion_procedencia_id,
								'producto_conforme' => $array_data_parte[$id_parte_marca]['producto_conforme'],
								'bodega' => $bodega_id,
								'ubicacion' => $ubicacion_id,
								'lote' => $lote,
								'fecha_fin_garantia' => date_format(date_create($fecha_fin_garantia), "Y-m-d"),
								'valor_total_con_iva' => $array_data_parte[$id_parte_marca]['valor_total_con_iva'],	
							];

							foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
								if($dataMRTM->activate == 1){
									$array_data_parte[$id_parte_marca]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
								}
							}
						}
					}
				}

				// echo "<pre>array_data_transaccion = ";print_r($array_data_transaccion);
				// echo "<pre>array_data_parte = ";print_r($array_data_parte);
				// die();
                if(!$array_data_transaccion['fecha_transaccion']){
					echo json_encode(array('success' => 0, 'msg' => '<label>El campo fecha transacción es obligatorio.</label>'));exit;
                }

                if(!$array_data_transaccion['motivo_salida']){
					echo json_encode(array('success' => 0, 'msg' => '<label>El campo concepto es obligatorio.</label>'));exit;
                }

				// // Si se aprueba desde el boton aprobar se asigna estado aprobado para el documento.
				// $array_data_transaccion['id_estado_documento_transaccion'] = (Yii::$app->request->post('aprobacion')==1)?$this->estado_aprobada:$array_data_transaccion['id_estado_documento_transaccion'];
				$this->actionCargarCodigos();
				if(!Yii::$app->request->post('accion') || Yii::$app->request->post('accion')=='creacion'){
					$DetalleTransaccionParte = new DetalleTransaccionParte();
					$DetalleTransaccionParte->consecutivo_alterno = $array_data_transaccion['consecutivo_alterno'];
					// $DetalleTransaccionParte->activo_id = ($array_data_transaccion['motivo_salida']==1)?$array_data_transaccion['activo']:null;
					$DetalleTransaccionParte->activo_id = ($array_data_transaccion['motivo_salida'])?$array_data_transaccion['activo']:null;
					$DetalleTransaccionParte->prioridad_id = $array_data_transaccion['prioridad_id'];
					$DetalleTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
					$DetalleTransaccionParte->fecha_transaccion = $array_data_transaccion['fecha_transaccion'];
					$DetalleTransaccionParte->motivo_id = $array_data_transaccion['motivo_salida'];
					$DetalleTransaccionParte->fecha_requerido = $array_data_transaccion['fecha_requerido'];
					$DetalleTransaccionParte->orden_trabajo_id = $array_data_transaccion['nro_ot'];
					$DetalleTransaccionParte->responsable_id = $array_data_transaccion['responsable_id'];
					if($array_data_transaccion['bodega_origen_id'])
						$DetalleTransaccionParte->bodega_origen_id = $array_data_transaccion['bodega_origen_id'];
					if($array_data_transaccion['bodega_destino_id'])
						$DetalleTransaccionParte->bodega_destino_id = $array_data_transaccion['bodega_destino_id'];
					$DetalleTransaccionParte->proveedor_id = $array_data_transaccion['proveedor_id'];
					$DetalleTransaccionParte->empresa_transportadora = $array_data_transaccion['empresa_transportadora'];
					$DetalleTransaccionParte->placa_vehiculo_transporta = $array_data_transaccion['placa_vehiculo_transporta'];
					$DetalleTransaccionParte->num_interno_vehiculo_transporta = $array_data_transaccion['num_interno_vehiculo_transporta'];
					$DetalleTransaccionParte->conductor_transportador = $array_data_transaccion['conductor_transportador'];
					$DetalleTransaccionParte->id_estado_documento_transaccion = $array_data_transaccion['id_estado_documento_transaccion'];
					$DetalleTransaccionParte->usuario_recibe_id = $array_data_transaccion['usuario_recibe_id'];
					$DetalleTransaccionParte->usuario_revisa_aprueba_id = $array_data_transaccion['usuario_revisa_aprueba_id'];
					$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $array_data_transaccion['detalle_transaccion_parte_padre_id'];
					$DetalleTransaccionParte->observacion_transaccion = $array_data_transaccion['observaciones'];

					// Si se realiza desde modulo planeación se marca estado documento como aprobada.
					if(Yii::$app->request->post('aprobacion') == 1 || $array_data_transaccion['id_estado_documento_transaccion'] == 3){
						$DetalleTransaccionParte->aprobacion_documento = 1;
						$DetalleTransaccionParte->usuario_aprobador_documento_id = Yii::$app->user->id;
						$DetalleTransaccionParte->fecha_aprobacion_documento = date('Y-m-d H:i:s');
					}

					$DetalleTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
					$DetalleTransaccionParte->usuario_id = Yii::$app->user->id;
					$DetalleTransaccionParte->activate = 1;
					if(!$DetalleTransaccionParte->save()){
						Yii::error("No se pudo crear el DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
					}

					// Si la salida esta completa o estado cumplido. Se da por cumplido el documento padre
					if($array_data_transaccion['id_estado_documento_transaccion'] == 3 && $array_data_transaccion['detalle_transaccion_parte_padre_id']){
						DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $array_data_transaccion['id_estado_documento_transaccion']], 'id_detalle_transaccion_parte = '.$array_data_transaccion['detalle_transaccion_parte_padre_id']);
					}

					$TipoTransaccion = TipoTransaccion::findOne([$array_data_transaccion['id_tipo_transaccion']]);
					$ConceptoTransaccion = ConceptoTransaccion::findOne([$array_data_transaccion['motivo_salida']]);

					// Actualizar codigo transacción
					$cons = DetalleTransaccionParte::find()
						->select('codigo_doc')
						->where("id_tipo_transaccion=:id_tipo_transaccion AND motivo_id=:motivo_id AND codigo_doc IS NOT NULL", [':motivo_id' => $array_data_transaccion['motivo_salida'],':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion']])
						->orderBy('id_detalle_transaccion_parte DESC')
						->limit(1)
					->One();

					// Se hace este proceso si ya existen documento y se cambian codigo de los conceptos y transacciones
					$ultimo_codigo = $cons->attributes['codigo_doc'];
					$codigo_concepto = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-';
					$pos = strpos($ultimo_codigo, $codigo_concepto);
					if ($pos !== false) {
						$siguiente = str_replace($codigo_concepto, '', $ultimo_codigo) + 1;
					}else{
						$siguiente = 1;
					}

					$cod_transaccion = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-'.$siguiente;

					DetalleTransaccionParte::updateAll(['codigo_doc' => $cod_transaccion], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte->id_detalle_transaccion_parte);

					$msg = '<label>Se realizó la transacción correctamente. <br><em>El código asignado es <u>'.$cod_transaccion.'</u></em></label>';
				}else{
					$DetalleTransaccionParte = DetalleTransaccionParte::find()
						// ->select('codigo_doc')
						->where("id_detalle_transaccion_parte=:id_detalle_transaccion_parte", [':id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte']])
					->One();

					if($DetalleTransaccionParte){
						$DetalleTransaccionParte->consecutivo_alterno = $array_data_transaccion['consecutivo_alterno'];
						$DetalleTransaccionParte->motivo_id = $array_data_transaccion['motivo_salida'];
						$DetalleTransaccionParte->orden_trabajo_id = $array_data_transaccion['nro_ot'];
						$DetalleTransaccionParte->prioridad_id = $array_data_transaccion['prioridad_id'];
						$DetalleTransaccionParte->fecha_requerido = $array_data_transaccion['fecha_requerido'];
						$DetalleTransaccionParte->activo_id = $array_data_transaccion['activo'];
						$DetalleTransaccionParte->proveedor_id = $array_data_transaccion['proveedor_id'];
						$DetalleTransaccionParte->empresa_transportadora = $array_data_transaccion['empresa_transportadora'];
						$DetalleTransaccionParte->placa_vehiculo_transporta = $array_data_transaccion['placa_vehiculo_transporta'];
						$DetalleTransaccionParte->num_interno_vehiculo_transporta = $array_data_transaccion['num_interno_vehiculo_transporta'];
						$DetalleTransaccionParte->conductor_transportador = $array_data_transaccion['conductor_transportador'];
						$DetalleTransaccionParte->observacion_transaccion = $array_data_transaccion['observaciones'];
						$DetalleTransaccionParte->id_estado_documento_transaccion = $array_data_transaccion['id_estado_documento_transaccion'];

						$DetalleTransaccionParte->aprobacion_documento = Yii::$app->request->post('aprobacion');
						// Si se realiza desde modulo planeación se marca estado documento como aprobada.
						if(Yii::$app->request->post('aprobacion') == 1 || $array_data_transaccion['id_estado_documento_transaccion'] == 3){
							$DetalleTransaccionParte->aprobacion_documento = 1;
							$DetalleTransaccionParte->usuario_aprobador_documento_id = Yii::$app->user->id;
							$DetalleTransaccionParte->fecha_aprobacion_documento = date('Y-m-d H:i:s');
						}

						$DetalleTransaccionParte->usuario_recibe_id = $array_data_transaccion['usuario_recibe_id'];
						$DetalleTransaccionParte->usuario_revisa_aprueba_id = $array_data_transaccion['usuario_revisa_aprueba_id'];
						$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $array_data_transaccion['detalle_transaccion_parte_padre_id'];
						if(!$DetalleTransaccionParte->save()){
							Yii::error("No se pudo editar la editar DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo editar la transacción '.$DetalleTransaccionParte->codigo_doc.'</label>'));exit;
						}

						// Si la salida esta completa o estado cumplido. Se da por cumplido el documento padre
						if($array_data_transaccion['id_estado_documento_transaccion'] == 3 && $array_data_transaccion['detalle_transaccion_parte_padre_id']){
							DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $array_data_transaccion['id_estado_documento_transaccion']], 'id_detalle_transaccion_parte = '.$array_data_transaccion['detalle_transaccion_parte_padre_id']);
						}

						$cod_transaccion = $DetalleTransaccionParte->codigo_doc;
					}

					$msg = '<label>Se realizó la edición de la transacción <em><u>'.$DetalleTransaccionParte->codigo_doc.'</u></em> correctamente.</label>';
				}

				// Validar inventario partes de la transaccion
				foreach($array_data_parte AS $key => $valor){
					// Validar que documento a guardar sea ROT
					if(Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'] == $array_data_transaccion['id_tipo_transaccion']){
						$resp = $this->actionReglasdocumentoROT($valor, Yii::$app->request->post('clase_rot'), Yii::$app->request->post('origen'));
						if($resp['success'] == 0){
							return json_encode($resp);exit;
						}
					}

					// Validar que documento a guardar sea SA
					if(Yii::$app->params['id_tipo_transaccion_salida_almacen'] == $array_data_transaccion['id_tipo_transaccion']){
						$resp = $this->actionReglasdocumentoSA($valor, Yii::$app->request->post('clase_rot'), Yii::$app->request->post('origen'));
						if($resp['success'] == 0){
							return json_encode($resp);exit;
						}
					}
				}

				// Inactivar contenido transacción existentes
				if($array_data_transaccion['id_detalle_transaccion_parte']){
					ContenidoTransaccionParte::updateAll(['activate' => 0], 'id_detalle_transaccion_parte = '.$array_data_transaccion['id_detalle_transaccion_parte']);
				}
// echo "<pre>array_data_parte = ";print_r($array_data_parte);  die;
				// Guardar contenido transacción
				foreach($array_data_parte AS $key => $valor){
					$data = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'], 'parte_marca_id' => $valor['identificador']]);
// echo "<pre>data = ";print_r($data->attributes['valor_total_con_iva']);  die;
					$Activo = Activo::findOne(['id_activo' =>  $array_data_transaccion['activo']]);

					// echo '\nid_tipo_transaccion -> '.$array_data_transaccion['id_tipo_transaccion'];
					// echo '\nid_detalle_transaccion_parte'.$DetalleTransaccionParte->id_detalle_transaccion_parte;
					// die;
					$ContenidoTransaccionParte = new ContenidoTransaccionParte();
					$ContenidoTransaccionParte->id_detalle_transaccion_parte = $DetalleTransaccionParte->id_detalle_transaccion_parte;
					$ContenidoTransaccionParte->parte_marca_id = $valor['identificador'];
					$ContenidoTransaccionParte->cantidad = ($valor['cantidad'] || $valor['cantidad'] == 0)?$valor['cantidad']:$data->attributes['cantidad'];
					$ContenidoTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
					$ContenidoTransaccionParte->unidad_medida_garantia_id = $valor['unidad_medida_garantia'];
					$ContenidoTransaccionParte->valor_garantia = $valor['valor_garantia'];
					$ContenidoTransaccionParte->fecha_entrega = $valor['fecha_entrega']?$valor['fecha_entrega']:'';
					$ContenidoTransaccionParte->ubicacion_entrega_id = $valor['lugar_entrega'];

					if($valor['valor_unitario']){
						$ContenidoTransaccionParte->precio_unitario = $valor['valor_unitario'];
					}else{
						if($valor['precio_unitario']){
							$ContenidoTransaccionParte->precio_unitario = $valor['precio_unitario'];
						}else{
							$ContenidoTransaccionParte->precio_unitario = $data->attributes['precio_unitario'];
						}
					}

					$ContenidoTransaccionParte->descuento = $valor['descuento'];

					if($valor['cantidad_pendiente']){
						$ContenidoTransaccionParte->cantidad_pendiente = $valor['cantidad_pendiente'];
					}else{
						$ContenidoTransaccionParte->cantidad_pendiente = $data->attributes['cantidad_pendiente'];
					}

					$ContenidoTransaccionParte->fecha_entrega_pendiente = $valor['fecha_entrega_pendiente'];
					$ContenidoTransaccionParte->nro_orden_compra = $valor['nro_orden_compra'];

					if($valor['id_calidad_parte']){
						$ContenidoTransaccionParte->id_calidad_parte = $valor['id_calidad_parte'];
					}else{
						$ContenidoTransaccionParte->id_calidad_parte = $data->attributes['id_calidad_parte'];
					}

					$ContenidoTransaccionParte->fecha_caducidad = $valor['fecha_caducidad'];
					$ContenidoTransaccionParte->ubicacion_procedencia_id = $valor['lugar_procedencia'];
					$ContenidoTransaccionParte->producto_conforme = $valor['producto_conforme'];
					// $ContenidoTransaccionParte->cantidad_ingresada = $valor['cantidad_ingresada'];
					$ContenidoTransaccionParte->lote = $valor['lote'];

					if($valor['cantidad_solicitada']){
						$ContenidoTransaccionParte->cantidad_solicitada = $valor['cantidad_solicitada'];
					}else{
						$ContenidoTransaccionParte->cantidad_solicitada = $data->attributes['cantidad_solicitada'];
					}

					$ContenidoTransaccionParte->bodega_id = $valor['bodega'];
					$ContenidoTransaccionParte->ubicacion_id = $Activo->attributes['id_ubicacion'];

					if(Yii::$app->request->post('origen') == 'requisiciones'){
						$ContenidoTransaccionParte->id_centro_costo = $valor['id_centro_costo'];
					}else{
						if($valor['id_centro_costo']){
							$ContenidoTransaccionParte->id_centro_costo = $valor['id_centro_costo'];
						}else{
							$ContenidoTransaccionParte->id_centro_costo = $Activo->attributes['id_ubicacion'];
						}
					}

					if($valor['cantidad_inventario_actual']){
						$ContenidoTransaccionParte->cantidad_inventario_actual = $valor['cantidad_inventario_actual'];
					}else{
						$ContenidoTransaccionParte->cantidad_inventario_actual = $data->attributes['cantidad_inventario_actual'];
					}

					if($valor['valor_total_con_iva']){
						$ContenidoTransaccionParte->valor_total_con_iva = $valor['valor_total_con_iva'];
					}else{
						$ContenidoTransaccionParte->valor_total_con_iva = $data->attributes['valor_total_con_iva'];
					}

					$ContenidoTransaccionParte->fecha_fin_garantia = $valor['fecha_fin_garantia'];
					$ContenidoTransaccionParte->activo_id = $valor['activo_id']?$valor['activo_id']:$array_data_transaccion['activo'];
					$ContenidoTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
					$ContenidoTransaccionParte->usuario_id = Yii::$app->user->id;
					$ContenidoTransaccionParte->activate = 1;
					if(!$ContenidoTransaccionParte->save()){
						Yii::error("No se pudo crear ContenidoTransaccionParte: " . print_r($ContenidoTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transacción '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
					}
				}

// echo " \n origen = ";print_r(Yii::$app->request->post('origen'));
// echo " \n <pre>array_data_transaccion = ";print_r($array_data_transaccion);
// echo " \n <pre>array_data_parte = ";print_r($array_data_parte);
// die('die');
				// Crear documentos asociados al translado
				if(Yii::$app->request->post('origen') == 'translado'){
					// Salida almacen bodega origen
					$array_data_transaccion['id_tipo_transaccion'] = Yii::$app->params['id_tipo_transaccion_salida_almacen'];
					$array_data_transaccion['motivo_salida'] = 2;
					$this->crearDocumentosAsociadosTranslado($array_data_transaccion, $array_data_parte, $DetalleTransaccionParte->id_detalle_transaccion_parte, Yii::$app->request->post('accion'), Yii::$app->request->post('bodega_origen_id'));

					// Entrada almacen bodega destino
					$array_data_transaccion['id_tipo_transaccion'] = Yii::$app->params['id_tipo_transaccion_entrada_almacen'];
					$array_data_transaccion['motivo_salida'] = 7;
					$this->crearDocumentosAsociadosTranslado($array_data_transaccion, $array_data_parte, $DetalleTransaccionParte->id_detalle_transaccion_parte, Yii::$app->request->post('accion'), Yii::$app->request->post('bodega_destino_id'));
				}

				// Crear requisición en sistema SIESA
				if(Yii::$app->request->post('aprobacion') == 1){
					if(isset(Yii::$app->params['consumo_ws_siesa'])){
						// Validar disponibilidad WS SIESA
						$objetos = new FuncionesController();
						$resp = json_decode($objetos->disponibilidadWSSIESA());
						// echo "<pre>";print_r($resp);die('fin');
						if($resp->success == 0){
							Yii::error($resp->msg, "error", "application.controller.SuministrosController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
						}

						//---------------------------------INSERTAR INFORMACIÓN ROT EN SIESA
						$nro_registro = '0000000'; // Longitud registro = 7
						$subtipo_registro = '00';	// Longitud registro = 2
						$version_tipo_registro = '01';	// Longitud registro = 2
						$cia = str_pad(Yii::$app->params['consumo_ws_siesa']['IdCia'], 3, "0", STR_PAD_LEFT);	// Longitud registro = 3
						$tipo_consec = ['manual' => '0', 'autom' => 1];	// Longitud registro = 1
						$centro_operacion = Yii::$app->params['centro_operacion_siesa'];	// Longitud registro = 3
						$tipo_doc = str_pad(ConceptoTransaccion::findOne(['id_concepto_transaccion' => Yii::$app->request->post('motivo_salida')])->attributes['codigo'], 3, "0", STR_PAD_LEFT);	// Longitud registro = 3
						$consecutivo = str_pad('00000000', 8, " ", STR_PAD_RIGHT);	// Consecutivo de documento. Longitud registro = 8
						// $fecha_entrega = date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Ymd")?date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Ymd"):date('Ymd');	// Longitud registro = 8
						$fecha_entrega = date('Ymd');	// Longitud registro = 8
						$dias_entrega = '008';	// Longitud registro = 3
						$id_clase_documento = Yii::$app->params['id_clase_documento_siesa'];
						$id_concepto = str_pad(Yii::$app->params['id_concepto_siesa'], 3, "0", STR_PAD_LEFT); // Salida. Longitud registro = 3;
						$id_bodega_movimiento = Yii::$app->params['bodegas_busqueda_repuestos'][0];
						$id_bodega_salida = '';
						$id_bodega_entrada = '';

						$unidad_negocio_movimiento = Yii::$app->params['unidad_negocio_movimiento'];
						$id_motivo = Yii::$app->params['id_motivo_requisicion_siesa'][$valor['id_politica_tarea']];
						if(!$id_motivo){
							echo json_encode(array('success' => 0, 'msg' => '<label>Todas las tareas de la orden de trabajo deben tener definida la politica de mantenimiento.</label>'));exit;
						}

						$data_ot = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $id_orden_trabajo, 'activate' => 1]);
						
						$estado = strtoupper($data_ot->estado->nombre);
						$nombre_tecnico = null;
						if($data_ot){
							foreach($data_ot->ordenTrabajo->tareas[0]->tareaEmpleados AS $key => $valor){
								if($valor->activate == 1){
									if(!$nombre_tecnico){
										$nombre_tecnico = strtoupper(trim($valor->empleado->nombre).' '.trim($valor->empleado->apellido));
									}
								}
							}
							$objetos = new FuncionesController();
							$nombre_tecnico = $objetos->limpiarCaracteresEspeciales($nombre_tecnico);
						}

						$l=1;
						// Inicio transacción
						$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";

						if(Yii::$app->request->post('origen') == 'ot'){
							$observacion_ot = 'OTADMIN = #'.$id_orden_trabajo.' || ESTADO = '.$estado.' || TEC = '.$nombre_tecnico;
						}else{
							$observacion_ot = $array_data_transaccion['observaciones'];
						}

						// Asignacion codigos para transferencias de herramientas
						if(Yii::$app->request->post('clase_rot') == 'herramientas'){
							$id_clase_documento = Yii::$app->params['id_clase_requisicion_translado_documento_siesa'];
							$id_concepto = str_pad(Yii::$app->params['id_concepto_requisicion_translado_siesa'], 3, "0", STR_PAD_LEFT); // Salida. Longitud registro = 3;
							$id_bodega_salida = Yii::$app->params['bodegas_busqueda_herramientas'][0];
							$id_bodega_entrada = Yii::$app->params['bodegas_busqueda_herramientas_patio'][0];
							$id_motivo = Yii::$app->params['id_motivo_requisicion_translado_siesa'];
							$id_bodega_movimiento = $id_bodega_salida;
						}

						// Detalle documento
						$lineas.= "<Linea>".
							str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
							str_pad('440', 4, "0", STR_PAD_LEFT).	// Tipo de registro
							$subtipo_registro.
							$version_tipo_registro.
							$cia.
							$tipo_consec['autom'].
							$centro_operacion.
							$tipo_doc.
							$consecutivo.
							date('Ymd'). // Fecha del documento
							str_pad('', 15, " ", STR_PAD_RIGHT).	// Tercero
							// str_pad(Yii::$app->user->identity->codigo, 5, " ", STR_PAD_RIGHT).	// Tercero solicitante
							str_pad('JCCG', 5, " ", STR_PAD_RIGHT).	// Tercero solicitante (funcionario siesa)
							$fecha_entrega.
							$dias_entrega.
							str_pad($id_clase_documento, 3, " ", STR_PAD_RIGHT). // Clase de documento
							'1'. // Estado del documento.  1=Aprobado/contabilizado.
							'0'. // Estado de impresión. 0=NO
							str_pad($observacion_ot, 255, " ", STR_PAD_RIGHT).	// Notas  OBSERVACION OT
							$id_concepto.
							str_pad($id_bodega_salida, 5, " ", STR_PAD_RIGHT).	// Bodega salida
							str_pad($id_bodega_entrada, 5, " ", STR_PAD_RIGHT).	// Bodega entrada
							str_pad($cod_transaccion, 20, " ", STR_PAD_RIGHT).	// Documento referencia
						"</Linea>\n\t\t";

						$mvto = 1;
						foreach($array_data_parte AS $key => $valor){
							// Se valida que la marca tenga asignada la unidad de medida.
							if(!$valor['cod_unidad_medida_garantia']){
								echo json_encode(array('success' => 0, 'msg' => '<label>Las marcas de la parte <em><u>'.$valor['referencia_inteligente'].'</u></em> deben tener unidad de medida.</label>'));exit;
							}else{
								if(strlen($valor['cod_unidad_medida_garantia'])> 4){
									echo json_encode(array('success' => 0, 'msg' => '<label>Las marcas de la parte <em><u>'.$valor['referencia_inteligente'].'</u></em> deben tener unidad de medida de máximo 4 caracteres.</label>'));exit;
								}
							}

							// // Se valida que la marca tenga asignada la extension de la parte.
							// if(!$valor['extension']){
								// echo json_encode(array('success' => 0, 'msg' => '<label>Las marcas de la parte <em><u>'.$ParteMarca->parte->attributes['referencia_inteligente'].'</u></em> deben tener la respectiva extensión de la parte.</label>'));exit;
							// }else{
								// if(strlen($valor['extension'])> 20){
									// echo json_encode(array('success' => 0, 'msg' => '<label>Las marcas de la parte <em><u>'.$ParteMarca->parte->attributes['referencia_inteligente'].'</u></em> deben tener una extensión de la parte de máximo 20 caracteres.</label>'));exit;
								// }
							// } 

							$caracteres_adic_extension = 20 + strlen(htmlspecialchars($valor['extension'])) - strlen($valor['extension']);

							$tarea = Tarea::findOne(['id_tarea' => $valor['id_tarea']]);

							$linea_xml = "".
							// $lineas.= "<Linea>".
								str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).
								str_pad('441' ,4, "0", STR_PAD_LEFT).	// Tipo de registro
								$subtipo_registro.
								'02'.	// Version del tipo de registro
								$cia.
								$centro_operacion.	// Centro de operación
								$tipo_doc.
								$consecutivo.
								str_pad(($mvto++), 10, "0", STR_PAD_LEFT).
								str_pad('', 7, "0", STR_PAD_LEFT). // id_parte
								str_pad($valor['referencia_inteligente'], 50, " ", STR_PAD_RIGHT). // extension
								str_pad('', 20, " ", STR_PAD_RIGHT). // codigo barras
								str_pad(htmlspecialchars($valor['extension']), $caracteres_adic_extension, " ", STR_PAD_RIGHT). // extensión 1
								str_pad('', 20, " ", STR_PAD_RIGHT). // extensión 2
								str_pad($id_bodega_movimiento, 5, " ", STR_PAD_RIGHT). // Bodega
								$id_concepto. //	Concepto
								$id_motivo.	// Motivo
								str_pad($valor['cod_unidad_medida_garantia'], 4, " ", STR_PAD_RIGHT).	//Unidad medida.
								str_pad($valor['cantidad'], 15, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT). // Cantidad base
								// str_pad(1, 15, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT). // Cantidad base 
								str_pad(0, 15, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT). // Cantidad adicional
								$fecha_entrega.
								$dias_entrega.
								'001'.	// Centro de operación movimiento
								str_pad('', 2, " ", STR_PAD_RIGHT).	// Campos vacios
								str_pad(Ubicacion::findOne(['id_ubicacion' => $valor['id_centro_costo']])->attributes['codigo'], 15, " ", STR_PAD_RIGHT).	// Centro de costo movimiento
								str_pad('', 15, " ", STR_PAD_RIGHT).	// Proyecto
								str_pad('id_tarea_administremos = '.$valor['id_tarea'].' || '.$objetos->limpiarCaracteresEspeciales($tarea->subproceso->nombre).' || ', 255, " ", STR_PAD_RIGHT).	// Notas	TAREA|SUBPROCESO|NOMBRE TECNICO
								str_pad($valor['referencia_inteligente'], 2000, " ", STR_PAD_RIGHT).	// Descripción
								// str_pad(CuentaContable::findOne(['id_cuenta_contable' => $valor['id_cuenta_contable']])->attributes['codigo'], 20, " ", STR_PAD_RIGHT).	// Unidad de negocio movimiento
								str_pad($unidad_negocio_movimiento, 20, " ", STR_PAD_RIGHT).	// Unidad de negocio movimiento
							// "</Linea>\n\t\t";
							"";

							// $linea_xml = $linea_xml.'    ';
							$lineas.= "<Linea>".$linea_xml."</Linea>\n\t\t";
						}

						// Fin transacción
						$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";

						$pvstrDatos = "
							<Importar>
								<NombreConexion>".Yii::$app->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<Usuario>".Yii::$app->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".Yii::$app->params['consumo_ws_siesa']['Clave']."</Clave>
								<Datos>
								".$lineas."
								</Datos>
							</Importar>
						";

						// echo "<pre>";echo $pvstrDatos;die;
						Yii::error('PARAMETROS AGREGA ROT EN SIESA = '.$pvstrDatos, "info", "application.controller.SuministrosController");
						try {
							$printTipoError = 0;
							$client = new \SoapClient(
								Yii::$app->params['consumo_ws_siesa']['Ip'], 
								array(
									'wsdl_cache' => 0
									, 'trace' => true
									, "exceptions" => true
									, 'cache_wsdl' => WSDL_CACHE_NONE
									, 'connection_timeout' => 5000
									, 'compression'   => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
								)
							);
							$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
							// echo "<pre>";print_r($result);die;
							Yii::error('CREACION ROT EN SIESA TODOS LOS ERRORES DEVUELTOS = '.print_r($result, true), "info", "application.controller.SuministrosController");
							if($result->printTipoError <> 0){
								$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
								// print_r($a);die();
								Yii::error('CREACION ROT EN SIESA ERRORES DEVUELTOS = '.print_r($a, true), "info", "application.controller.SuministrosController");
								$array_errores = '<h5><b>ERRORES SISTEMA SIESA</b></h5>';
								$array_errores.= '<table width = "100%"><tr><th>Descripción</th><th>Dato</th></tr>';

								// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
								if(isset($a['NewDataSet']['Table']['f_detalle'])){
									if(is_array($a['NewDataSet']['Table']['f_valor']))
										$array_errores.= '<tr><td>'.$a['NewDataSet']['Table']['f_detalle'].'</td><td>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</td></tr>';
									else
										$array_errores.= '<tr><td>'.$a['NewDataSet']['Table']['f_detalle'].'</td><td>'.$a['NewDataSet']['Table']['f_valor'].'</td></tr>';
								}else{
									foreach($a['NewDataSet']['Table'] AS $errores){
										if(is_array($errores['f_valor']))
											$array_errores.= '<tr><td>'.$errores['f_detalle'].'</td><td>'.implode(', ', $errores['f_valor']).'</td></tr>';
										else
											$array_errores.= '<tr><td>'.$errores['f_detalle'].'</td><td>'.$errores['f_valor'].'</td></tr>';
									}
								}

								$array_errores.='</table>';
								return json_encode(array('success' => 0, 'msg' => $array_errores));
								exit();
							}
						} catch (\Exception $sp) {
							// echo "<pre>";echo $pvstrDatos; //die;
							// echo "<pre>Error creación ROT SIESA ";print_r($sp);die;
							Yii::error("Error creación ROT SIESA ".  $sp, "error", "application.controller.SuministrosController");
							return json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la ROT. Error en la transacción con SIESA</label>'));exit;
						}
					}
				}else{
					if(isset(Yii::$app->params['consumo_ws_siesa'])){
						// Validar disponibilidad WS SIESA
						$objetos = new FuncionesController();
						$resp = json_decode($objetos->disponibilidadWSSIESA());
						// echo "<pre>";print_r($resp);die('fin');
						if($resp->success == 0){
							Yii::error($resp->msg, "error", "application.controller.SuministrosController");
							$transaction->rollback();
							return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
						}

						//---------------------------------EDITAR CANTIDAD PARTES DE UNA ROT GENERADA EN SIESA
						$id_estado  = '1';
						$detalle_docu = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte']]);
						// echo "<pre>detalle_docu = ";print_r($detalle_docu->attributes['codigo_doc']);

						//---------------------------------AGREGAR ITEMS A LA ROT GENERADA EN SIESA
						$partes_iniciales = explode(',',Yii::$app->request->post('partes_iniciales'));
						$partes_solicitadas = explode(',',Yii::$app->request->post('partes_solicitadas'));
						$partes_nuevas = $array_crear = array_diff($partes_solicitadas, $partes_iniciales);
						$partes_eliminadas = $array_crear = array_diff($partes_iniciales, $partes_solicitadas);

						$datetime1 = date_create(date('Y-m-d'));
						$datetime2 = date_create($detalle_docu->attributes['fecha_requerido']);
						$contador = date_diff($datetime1, $datetime2);
						$differenceFormat = '%a';

						// $id_motivo = '51';
						$centro_operacion = Yii::$app->params['centro_operacion_siesa'];
						$tipo_doc = str_pad(ConceptoTransaccion::findOne(['id_concepto_transaccion' => Yii::$app->request->post('motivo_salida')])->attributes['codigo'], 3, "0", STR_PAD_LEFT);	// Longitud registro = 3

						//---------------------------------AGREGAR ITEMS A LA ROT GENERADA EN SIESA
						foreach($partes_nuevas AS $valor){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => str_replace('Fila','',$valor)]);

							$unidad_negocio_movimiento = 'Transporte';
							$id_motivo = Yii::$app->params['id_motivo_requisicion_siesa'][$array_data_parte[str_replace('Fila','',$valor)]['id_politica_tarea']];
							if(!$id_motivo){
								echo json_encode(array('success' => 0, 'msg' => '<label>Todas las tareas de la orden de trabajo deben tener definida la politica de mantenimiento.</label>'));exit;
							}

							$parametros = "
								<p_cons>".$detalle_docu->attributes['codigo_doc']."</p_cons>
								<p_ot>OTADMIN = #".$detalle_docu->attributes['orden_trabajo_id']."</p_ot>
								<p_ref>".$ParteMarca->parte->attributes['referencia_inteligente']."</p_ref>
								<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
								<p_est>".$id_estado."</p_est>
								<p_cant>".$array_data_parte[str_replace('Fila','',$valor)]['cantidad']."</p_cant>
								<p_idco>".Yii::$app->params['id_concepto_siesa']."</p_idco>
								<p_mtv>".$id_motivo."</p_mtv>
								<p_idmvto>".$centro_operacion."</p_idmvto>
								<p_itpdo>".$tipo_doc."</p_itpdo>
								<p_ext>".htmlspecialchars($ParteMarca->attributes['referencia_alterna'])."</p_ext>
								<p_bod>".Yii::$app->params['bodegas_busqueda_repuestos'][0]."</p_bod>
								<p_fent>".date_format(date_create($detalle_docu->attributes['fecha_requerido']), 'Y-d-m')."</p_fent>
								<p_dent>".$contador->format($differenceFormat)."</p_dent>
								<p_idunmto>".$unidad_negocio_movimiento."</p_idunmto>
							";

							// die("<pre>AGREGAR ITEMS = ".$parametros);
							Yii::error('PARAMETROS AGREGA ITEMS  EN SIESA = '.$parametros, "info", "application.controller.SuministrosController");
							
							$result = $this->consultaSIESA($parametros, 'ROT3');
							$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
							// echo "<pre>a = ";print_r($a[0]['edicion']); // die;
						}

						//---------------------------------EDITAR CANTIDAD PARTES DE UNA ROT GENERADA EN SIESA
						foreach($array_data_parte AS $key => $valor){
							// $ParteMarca = ParteMarca::findOne(['id_parte_marca' => $valor['identificador']]);
							// <p_ref>".$ParteMarca->parte->attributes['referencia_inteligente']."</p_ref>
							// <p_ext>".$ParteMarca->attributes['referencia_alterna']."</p_ext>
							$parametros = "
								<p_cant>".$valor['cantidad']."</p_cant>
								<p_idcp>".Yii::$app->params['id_concepto_siesa']."</p_idcp>
								<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
								<p_ref>".$valor['referencia_inteligente']."</p_ref>
								<p_ext>".htmlspecialchars($valor['extension']?$valor['extension']:'%')."</p_ext>
								<p_est>".$id_estado."</p_est>
								<p_cons>".$detalle_docu->attributes['codigo_doc']."</p_cons>
							";
							// echo "<pre>EDITAR CANTIDAD = ".$parametros;
							Yii::error('PARAMETROS EDITAR ITEMS EN SIESA= '.$parametros, "info", "application.controller.SuministrosController");

							$result = $this->consultaSIESA($parametros, 'UPDATEROT');
							$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
							// echo "<pre>a = ";print_r($a[0]['edicion']); // die;
							if(!empty($a[0]['edicion']) && !($a[0]['edicion'])){
								return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">No se pudo realizar la actualización del documento en SIESA</em></label>'));exit;
							}
						}

						// // ---------------------------------ELIMINAR ITEMS A LA ROT GENERADA EN SIESA
						foreach($partes_eliminadas AS $valor){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => str_replace('Fila','',$valor)]);

							$parametros = "
								<p_cons>".$detalle_docu->attributes['codigo_doc']."</p_cons>
								<p_ot>OTADMIN = #".$detalle_docu->attributes['orden_trabajo_id']."</p_ot>
								<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
								<p_ref>".$ParteMarca->parte->attributes['referencia_inteligente']."</p_ref>
								<p_est>".$id_estado."</p_est>
								<p_idco>".Yii::$app->params['id_concepto_siesa']."</p_idco>
								<p_itpdo>".$tipo_doc."</p_itpdo>
								<p_ext>".htmlspecialchars($ParteMarca->attributes['referencia_alterna']?$ParteMarca->attributes['referencia_alterna']:null)."</p_ext>
							";
							Yii::error('PARAMETROS ELIMINAR ITEMS EN SIESA = '.$parametros, "info", "application.controller.SuministrosController");
							// die("<pre>".$parametros);

							$result = $this->consultaSIESA($parametros, 'ROT5');
							$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
							// echo "<pre>a = ";print_r($a[0]['edicion']); // die;
						}
					}
				}

				// die("finaliza transaccion");
                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));
            }

            return json_encode(array('success' => 0, 'msg' => '<label>No envió información de la transacción</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

    public function actionAprobar_documento_transaccion(){
        try {
            date_default_timezone_set('America/Bogota');
			// echo "<pre>post = ";print_r(Yii::$app->request->post());  die;

			$transaction = Yii::$app->db->beginTransaction();
			if(Yii::$app->request->post('accion')){

				DetalleTransaccionParte::updateAll(['aprobacion_documento' => Yii::$app->request->post('accion'), 'usuario_aprobador_documento_id' => Yii::$app->user->id, 'fecha_aprobacion_documento' => date('Y-m-d H:i:s')], 'id_detalle_transaccion_parte = '.Yii::$app->request->post('id_detalle_transaccion_parte'));

				if(Yii::$app->request->post('accion') == 1){
					$msg = '<label>La aprobación se realizó correctamente</label>';
				}
				if(Yii::$app->request->post('accion') == 2){
					$msg = '<label>La desaprobación se realizó correctamente</label>';
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envio información para realizar la acción deseada</label>'));
			}
			$transaction->commit();
			return json_encode(array('success' => 1, 'msg' => $msg));
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
			return $procesocorrecto = 'N';
        }
	}

	/**
	** Actulizacion estado de documentos relacionados en la transaccion
	**/
	private function actualizaciondocumentorelacionado($data, $DetalleTransaccionParte){
        try {
			// echo "<pre>";print_r($data); // die;
			// echo "<pre>";print_r($DetalleTransaccionParte); // die;
			$tipoTransaccion = TipoTransaccion::findOne([$data['id_tipo_transaccion']]);
			
			switch ($tipoTransaccion->codigo) {
				case $this->cod_requisicion:
					break;
				case $this->cod_cotizacion:
					break;
				case $this->cod_ordencompra:
					// Obtener información del documento relacionado nro_solicitud_compra
					$ContenidoTransaccionParte = ContenidoTransaccionParte::findOne(['nro_solicitud_compra' => $data['nro_solicitud_compra']]);
					// Obtener entradas realizadas anteriormente
					$cantidadentradas = ContenidoTransaccionParte::find()
						->select(['cantidad' => new \yii\db\Expression(" sum(cantidad)")])
						->where('nro_orden_compra=:nro_orden_compra', [':nro_orden_compra' => $data['nro_solicitud_compra']])
					->One();
					if($ContenidoTransaccionParte->cantidad <= ($data['cantidad']+$cantidadentradas->cantidad)){
						$id_estado = 3; // estado cumplido
					}else{
						$id_estado = 6; // estado parcial
					}

					// Se afecta el estado de la nro solicitud compra
					if($data['nro_solicitud_compra']){
						DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $id_estado], 'id_detalle_transaccion_parte = '.$data['nro_solicitud_compra']);
					}

					// Obtener información del documento relacionado nro_cotización
					$ContenidoTransaccionParte = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $data['detalle_transaccion_parte_padre_id']]);
					// Obtener salidas realizadas anteriormente
					$cantidadsalidas = ContenidoTransaccionParte::find()
						->select(['cantidad' => new \yii\db\Expression(" sum(cantidad)")])
						->innerJoin('detalle_transaccion_parte','contenido_transaccion_parte.id_detalle_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.id_tipo_transaccion = detalle_transaccion_parte.id_tipo_transaccion')
						->where('detalle_transaccion_parte_padre_id=:detalle_transaccion_parte_padre_id', [':detalle_transaccion_parte_padre_id' => $DetalleTransaccionParte['detalle_transaccion_parte_padre_id']])
					->One();
					if($ContenidoTransaccionParte->cantidad <= ($cantidadsalidas->cantidad)){
						$id_estado = 3; // estado cumplido
					}else{
						$id_estado = 6; // estado parcial
					}

					// Se afecta el estado de la cotización
					if($DetalleTransaccionParte['detalle_transaccion_parte_padre_id']){
						DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $id_estado], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte['detalle_transaccion_parte_padre_id']);
					}

					$procesocorrecto = 'S';

					break;
				case $this->cod_remision:
					$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_remision'] = $dataConTra->attributes['cantidad'];
					break;
				case $this->cod_factura:
					$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_factura'] = $dataConTra->attributes['cantidad'];
					break;
				case $this->cod_entradaalmacen:
					// Obtener información del documento relacionado
					$ContenidoTransaccionParte = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $data['nro_orden_compra']]);

					// Obtener entradas realizadas anteriormente
					$cantidadentradas = ContenidoTransaccionParte::find()
						->select(['cantidad' => new \yii\db\Expression(" sum(cantidad)")])
						->where('nro_orden_compra=:nro_orden_compra', [':nro_orden_compra' => $data['nro_orden_compra']])
					->One();
					if($ContenidoTransaccionParte->cantidad <= ($data['cantidad']+$cantidadentradas->cantidad)){
						$id_estado = 3; // estado cumplido
					}else{
						$id_estado = 6; // estado parcial
					}

					// Se afecta el estado de la orden de compra
					if($data['nro_orden_compra']){
						DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $id_estado], 'id_detalle_transaccion_parte = '.$data['nro_orden_compra']);
					}

					$procesocorrecto = 'S';

					break;
				case $this->cod_listasuministro:
					$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_listasuministro'] = $dataConTra->attributes['cantidad'];
					break;
				case $this->cod_salidaalmacen:
					// Obtener información del documento relacionado
					$ContenidoTransaccionParte = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $DetalleTransaccionParte['detalle_transaccion_parte_padre_id']]);

					// Obtener salidas realizadas anteriormente
					$cantidadsalidas = ContenidoTransaccionParte::find()
						->select(['cantidad' => new \yii\db\Expression(" sum(cantidad)")])
						->innerJoin('detalle_transaccion_parte','contenido_transaccion_parte.id_detalle_transaccion_parte = detalle_transaccion_parte.id_detalle_transaccion_parte AND contenido_transaccion_parte.id_tipo_transaccion = detalle_transaccion_parte.id_tipo_transaccion')
						->where('detalle_transaccion_parte_padre_id=:detalle_transaccion_parte_padre_id', [':detalle_transaccion_parte_padre_id' => $DetalleTransaccionParte['detalle_transaccion_parte_padre_id']])
					->One();
					if($ContenidoTransaccionParte->cantidad <= $cantidadsalidas->cantidad){
						$id_estado = 3; // estado cumplido
					}else{
						$id_estado = 6; // estado parcial
					}

					// Se afecta el estado de la requisición
					if($DetalleTransaccionParte['detalle_transaccion_parte_padre_id']){
						DetalleTransaccionParte::updateAll(['id_estado_documento_transaccion' => $id_estado], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte['detalle_transaccion_parte_padre_id']);
					}

					$procesocorrecto = 'S';

					break;
			}

			return $procesocorrecto;
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
			return $procesocorrecto = 'N';
        }
	}

	/**
	** Creacion de asignacion id_detalle_transaccion a la ot
	**/
	private function creacion_log_detalle_transaccion($id_detalle_transaccion, $id_detalle_transaccion_parte, $cod_transaccion, $accion, $estado_proceso){
		try {
			$DetalleTransaccionLogCreacion = new DetalleTransaccionLogCreacion();
			$DetalleTransaccionLogCreacion->id_detalle_transaccion_parte = $id_detalle_transaccion_parte;
			$DetalleTransaccionLogCreacion->id_detalle_transaccion = $id_detalle_transaccion;
			$DetalleTransaccionLogCreacion->proceso_creacion = $estado_proceso;
			$DetalleTransaccionLogCreacion->usuario_id = Yii::$app->user->id;
			$DetalleTransaccionLogCreacion->fecha_creacion = date('Y-m-d H:i:s');
			$DetalleTransaccionLogCreacion->activate = 1;
			if(!$DetalleTransaccionLogCreacion->save()){
				Yii::error("No se pudo crear el DetalleTransaccionLogCreacion: " . print_r($DetalleTransaccionLogCreacion->getErrors(), true), "error", "application.controller.SuministrosController");
				
				if($id_detalle_transaccion_parte){
					echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion parte '.$id_detalle_transaccion_parte.'</label>'));
				}

				if($id_detalle_transaccion){
					echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion '.$id_detalle_transaccion.'</label>'));
				}
			}
			
			echo json_encode(array('success' => 1, 'msg' => '<label>Se guardo el DetalleTransaccionLogCreacion</label>'));
		} catch (Exception $e) {
			echo 'Excepción capturada : ',  $e->getMessage(), "\n";
		}
	}

	/**
	** Creacion de documentos salida y entrada relacionados translado
	**/
	private function crearDocumentosAsociadosTranslado($array_data_transaccion, $array_data_parte, $id_detalle_transaccion_parte, $accion, $id_bodega){
		// echo " \n <pre>array_data_transaccion = ";print_r($array_data_transaccion);
		// echo " \n <pre>array_data_parte = ";print_r($array_data_parte);
		// echo " \n <pre>id_detalle_transaccion_parte = ";print_r($id_detalle_transaccion_parte);
		// echo " \n <pre>accion = ";print_r($accion);
		// echo " \n <pre>id_bodega = ";print_r($id_bodega);
		// die;

		if(!$accion || $accion == 'creacion'){
			$DetalleTransaccionParte = new DetalleTransaccionParte();
		}else{
			$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['detalle_transaccion_parte_padre_id'=>$id_detalle_transaccion_parte, 'id_tipo_transaccion'=>$array_data_transaccion['id_tipo_transaccion']]);
		}

		$DetalleTransaccionParte->consecutivo_alterno = $array_data_transaccion['consecutivo_alterno'];
		// $DetalleTransaccionParte->activo_id = ($array_data_transaccion['motivo_salida']==1)?$array_data_transaccion['activo']:null;
		$DetalleTransaccionParte->activo_id = ($array_data_transaccion['motivo_salida'])?$array_data_transaccion['activo']:null;
		$DetalleTransaccionParte->prioridad_id = $array_data_transaccion['prioridad_id'];
		$DetalleTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
		$DetalleTransaccionParte->fecha_transaccion = $array_data_transaccion['fecha_transaccion'];
		$DetalleTransaccionParte->motivo_id = $array_data_transaccion['motivo_salida'];
		$DetalleTransaccionParte->fecha_requerido = $array_data_transaccion['fecha_requerido'];
		$DetalleTransaccionParte->orden_trabajo_id = $array_data_transaccion['nro_ot'];
		$DetalleTransaccionParte->responsable_id = $array_data_transaccion['responsable_id'];
		$DetalleTransaccionParte->proveedor_id = $array_data_transaccion['proveedor_id'];
		$DetalleTransaccionParte->empresa_transportadora = $array_data_transaccion['empresa_transportadora'];
		$DetalleTransaccionParte->placa_vehiculo_transporta = $array_data_transaccion['placa_vehiculo_transporta'];
		$DetalleTransaccionParte->num_interno_vehiculo_transporta = $array_data_transaccion['num_interno_vehiculo_transporta'];
		$DetalleTransaccionParte->conductor_transportador = $array_data_transaccion['conductor_transportador'];
		$DetalleTransaccionParte->id_estado_documento_transaccion = $array_data_transaccion['id_estado_documento_transaccion'];
		$DetalleTransaccionParte->usuario_recibe_id = $array_data_transaccion['usuario_recibe_id'];
		$DetalleTransaccionParte->usuario_revisa_aprueba_id = $array_data_transaccion['usuario_revisa_aprueba_id'];
		$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $id_detalle_transaccion_parte;
		$DetalleTransaccionParte->observacion_transaccion = $array_data_transaccion['observaciones'];

		// Si se realiza desde modulo planeación se marca estado documento como aprobada.
		if(Yii::$app->request->post('aprobacion') == 1){
			$DetalleTransaccionParte->aprobacion_documento = 1;
			$DetalleTransaccionParte->usuario_aprobador_documento_id = Yii::$app->user->id;
			$DetalleTransaccionParte->fecha_aprobacion_documento = date('Y-m-d H:i:s');
		}

		$DetalleTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
		$DetalleTransaccionParte->usuario_id = Yii::$app->user->id;
		$DetalleTransaccionParte->activate = 1;
		if(!$DetalleTransaccionParte->save()){
			Yii::error("No se pudo crear el DetalleTransaccionParte asociado al translado: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
			$transaction->rollback();
			echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion asociada al translado '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
		}

		$TipoTransaccion = TipoTransaccion::findOne([$array_data_transaccion['id_tipo_transaccion']]);
		$ConceptoTransaccion = ConceptoTransaccion::findOne([$array_data_transaccion['motivo_salida']]);

		// Actualizar codigo transacción
		$cons = DetalleTransaccionParte::find()
			->select('codigo_doc')
			->where("id_tipo_transaccion=:id_tipo_transaccion AND motivo_id=:motivo_id AND codigo_doc IS NOT NULL", [':motivo_id' => $array_data_transaccion['motivo_salida'],':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion']])
			->orderBy('id_detalle_transaccion_parte DESC')
			->limit(1)
		->One();

		// Se hace este proceso si ya existen documento y se cambian codigo de los conceptos y transacciones
		$ultimo_codigo = $cons->attributes['codigo_doc'];
		$codigo_concepto = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-';
		$pos = strpos($ultimo_codigo, $codigo_concepto);
		if ($pos !== false) {
			$siguiente = str_replace($codigo_concepto, '', $ultimo_codigo) + 1;
		}else{
			$siguiente = 1;
		}

		$cod_transaccion = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-'.$siguiente;

		DetalleTransaccionParte::updateAll(['codigo_doc' => $cod_transaccion], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte->id_detalle_transaccion_parte);

		$msg = '<label>Se realizó la transacción correctamente. <br><em>El código asignado es <u>'.$cod_transaccion.'</u></em></label>';


		// Guardar contenido transacción
		ContenidoTransaccionParte::updateAll(['activate' => 0], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte->id_detalle_transaccion_parte.' AND id_tipo_transaccion = '.$array_data_transaccion['id_tipo_transaccion']);
		foreach($array_data_parte AS $key => $valor){
			$data = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $id_detalle_transaccion_parte, 'parte_marca_id' => $valor['identificador']]);

			$Activo = Activo::findOne(['id_activo' =>  $array_data_transaccion['activo']]);
			// print_r($valor);
			// echo '\nid_tipo_transaccion -> '.$array_data_transaccion['id_tipo_transaccion'];
			// echo '\nid_detalle_transaccion_parte'.$DetalleTransaccionParte->id_detalle_transaccion_parte;
			// die;
			$ContenidoTransaccionParte = new ContenidoTransaccionParte();
			$ContenidoTransaccionParte->id_detalle_transaccion_parte = $DetalleTransaccionParte->id_detalle_transaccion_parte;
			$ContenidoTransaccionParte->parte_marca_id = $valor['identificador'];
			$ContenidoTransaccionParte->cantidad = ($valor['cantidad'] || $valor['cantidad'] == 0)?$valor['cantidad']:$data->attributes['cantidad'];
			$ContenidoTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
			$ContenidoTransaccionParte->unidad_medida_garantia_id = $valor['unidad_medida_garantia'];
			$ContenidoTransaccionParte->valor_garantia = $valor['valor_garantia'];
			$ContenidoTransaccionParte->fecha_entrega = $valor['fecha_entrega']?$valor['fecha_entrega']:'';
			$ContenidoTransaccionParte->ubicacion_entrega_id = $valor['lugar_entrega'];

			if($valor['valor_unitario'])
				$ContenidoTransaccionParte->precio_unitario = $valor['valor_unitario'];
			else 
				$ContenidoTransaccionParte->precio_unitario = $data->attributes['precio_unitario'];
			$ContenidoTransaccionParte->descuento = $valor['descuento'];

			if($valor['cantidad_pendiente'])
				$ContenidoTransaccionParte->cantidad_pendiente = $valor['cantidad_pendiente'];
			else 
				$ContenidoTransaccionParte->cantidad_pendiente = $data->attributes['cantidad_pendiente'];

			$ContenidoTransaccionParte->fecha_entrega_pendiente = $valor['fecha_entrega_pendiente'];
			$ContenidoTransaccionParte->nro_orden_compra = $valor['nro_orden_compra'];

			if($valor['id_calidad_parte'])
				$ContenidoTransaccionParte->id_calidad_parte = $valor['id_calidad_parte'];
			else 
				$ContenidoTransaccionParte->id_calidad_parte = $data->attributes['id_calidad_parte'];

			$ContenidoTransaccionParte->fecha_caducidad = $valor['fecha_caducidad'];
			$ContenidoTransaccionParte->ubicacion_procedencia_id = $valor['lugar_procedencia'];
			$ContenidoTransaccionParte->producto_conforme = $valor['producto_conforme'];
			// $ContenidoTransaccionParte->cantidad_ingresada = $valor['cantidad_ingresada'];
			$ContenidoTransaccionParte->lote = $valor['lote'];

			if($valor['cantidad_solicitada'])
				$ContenidoTransaccionParte->cantidad_solicitada = $valor['cantidad_solicitada'];
			else 
				$ContenidoTransaccionParte->cantidad_solicitada = $data->attributes['cantidad_solicitada'];

			$ContenidoTransaccionParte->bodega_id = $id_bodega;
			$ContenidoTransaccionParte->ubicacion_id = null;

			$ContenidoTransaccionParte->id_centro_costo = $Activo->attributes['id_ubicacion'];

			if($valor['cantidad_inventario_actual'])
				$ContenidoTransaccionParte->cantidad_inventario_actual = $valor['cantidad_inventario_actual'];
			else 
				$ContenidoTransaccionParte->cantidad_inventario_actual = $data->attributes['cantidad_inventario_actual'];

			if($valor['valor_total_con_iva'])
				$ContenidoTransaccionParte->valor_total_con_iva = $valor['valor_total_con_iva'];
			else 
				$ContenidoTransaccionParte->valor_total_con_iva = $data->attributes['valor_total_con_iva'];

			$ContenidoTransaccionParte->fecha_fin_garantia = $valor['fecha_fin_garantia'];
			$ContenidoTransaccionParte->activo_id = $valor['activo_id']?$valor['activo_id']:$array_data_transaccion['activo'];
			$ContenidoTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
			$ContenidoTransaccionParte->usuario_id = Yii::$app->user->id;
			$ContenidoTransaccionParte->activate = 1;
			if(!$ContenidoTransaccionParte->save()){
				Yii::error("No se pudo crear ContenidoTransaccionParte asociado al translado: " . print_r($ContenidoTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
				$transaction->rollback();
				echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transacción asociada al translado '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
			}
		}
	}

	/**
	** Consulta las parte involucradas en un documento de transaccion de parte elegido por el usuario
	**/
    public function actionDocumento_asociado(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			$this->actionCargarCodigos();
			$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => Yii::$app->request->post('id_detalle_transaccion_parte'), 'activate' => 1]);
			$pos = 0;
			foreach($DetalleTransaccionParte->contenidoTransaccionPartes AS $dataConTra){
				if($dataConTra->activate == 1){
					$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataConTra->attributes['parte_marca_id']]);

					// Consulta cantidad inventario
					$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'],'bodegas_busqueda_repuestos');

					// Consulta centro de costo del activo involucrado
					$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataConTra->attributes['id_centro_costo'], 'activate' => 1]);

					$array_data_transaccion['ContenidoTransaccionParte'][$pos] = [
						// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
						'id_parte' => $ParteMarca->attributes['parte_id'],
						'identificador' => $dataConTra->attributes['parte_marca_id'],
						'nombre' => $ParteMarca->parte->attributes['nombre'],
						'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
						'marca' => $ParteMarca->marca->attributes['nombre'],
						'extension' => $ParteMarca->attributes['referencia_alterna'],
						'descripcion_extension' => $ParteMarca->attributes['descripcion_extension'],
						'unidad_medida' => $ParteMarca->parte->unidadMedidaCompra->attributes['nombre'],
						'cantidad' => $dataConTra->attributes['cantidad'],
						'id_centro_costo' => $centro_costo->id_ubicacion,
						'centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
						'nro_orden_compra' =>$dataConTra->attributes['nro_orden_compra'],
						'activo_id' => $dataConTra->attributes['activo_id'],
						'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
						'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
						'valor_garantia' => $dataConTra->attributes['valor_garantia'],
						'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
						'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
						'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
						'producto_conforme' => $dataConTra->attributes['producto_conforme'],
						'cantidad_solicitada' => $dataConTra->attributes['cantidad_solicitada'],
						'cantidad_ingresada' => $dataConTra->attributes['cantidad_ingresada'],
						'cantidad_requerida' => $dataConTra->attributes['cantidad_solicitada'],
						'lote' => $dataConTra->attributes['lote'],
						'bodega' => $dataConTra->attributes['bodega_id'],
						'ubicacion' => $dataConTra->attributes['ubicacion_id'],
						'precio_unitario_promedio' => $dataConTra->attributes['precio_unitario_promedio'],
						'valor_total_con_iva' => $dataConTra->attributes['valor_total_con_iva'],
						'cod_marcado_fisico' => $dataConTra->attributes['cod_marcado_fisico'],
						'descuento' => $dataConTra->attributes['descuento'],
						'precio_unitario' => $dataConTra->attributes['precio_unitario'],
						'cantidad_pendiente' => $dataConTra->attributes['cantidad_pendiente'],
						'fecha_entrega_pendiente' => date_format(date_create($dataConTra->attributes['fecha_entrega_pendiente']), 'Y-m-d'),
						'cantidad_inventario' => $cantidad_inventario[$dataConTra->attributes['parte_marca_id']]['cantidad_inventario'], // Consulta cantidad inventario de parte 
					];

					// Valores promedio
					$datacostos = (new Consultas)->inventarioCostosParte($ParteMarca->parte_id, $ParteMarca->id_parte_marca);
					// echo "<pre>datacostos = ";print_r($datacostos);die('<-');

					$array_data_transaccion['ContenidoTransaccionParte'][$pos]['precio_unitario_promedio'] = $datacostos['costo_promedio'];
					$array_data_transaccion['ContenidoTransaccionParte'][$pos]['precio_unitario_promedio_con_iva'] = $datacostos['costo_promedio_con_iva'];

					// echo "<pre>";print_r(Yii::$app->request->post('doc_asoc'));die('--'.$this->cod_requisicion);
					switch (Yii::$app->request->post('doc_asoc')) {
						case $this->cod_requisicion:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_requerida'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_cotizacion:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_cotizada'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_ordencompra:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_ordencompra'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_remision:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_remision'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_factura:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_factura'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_entradaalmacen:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_entradaalmacen'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_listasuministro:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_listasuministro'] = $dataConTra->attributes['cantidad'];
							break;
						case $this->cod_salidaalmacen:
							$array_data_transaccion['ContenidoTransaccionParte'][$pos]['cantidad_salidaalmacen'] = $dataConTra->attributes['cantidad'];
							break;
					}

					$pos++;
				}
			}

			// echo "<pre>";print_r($array_data_transaccion);die;
            return json_encode($array_data_transaccion);
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Consulta cantidad inventario parte
	** Se usa en requision de materiales
	**/
    public function actionConsultainventarioparte(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post()){
				if(!empty(Yii::$app->request->post('id_parte'))){
					$id_parte = Yii::$app->request->post('id_parte');
				}else{
					$id_parte = ParteMarca::findOne(['id_parte_marca' => Yii::$app->request->post('id_parte_marca')])->parte_id;
				}

				if(Yii::$app->request->post('id_bodega')){
					$cantidad_inventario = (new Consultas)->inventarioBodegaLoteInfomante($id_parte, 'bodegas_busqueda_repuestos', Yii::$app->request->post('id_bodega'));
					return json_encode(array('success' => 1, 'msg' => '<label>Consulta exitosa</label>', 'datos_inventario' => ($cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['datos_inventario'])));
					exit;
				}else{
					$cantidad_inventario = (new Consultas)->inventarioInfomante($id_parte, 'bodegas_busqueda_repuestos');
					$cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['cantidad_inventario'];
					return json_encode(array('success' => 1, 'msg' => '<label>Consulta exitosa</label>', 'valor' => $cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['cantidad_inventario'], 'datos_inventario' => ($cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['datos_inventario'])));
					exit;
				}
			}
            return json_encode(array('success' => 0, 'msg' => '<label>No envió información para consultar inventario</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Se realiza consulta en sistema financiero
	** Recibe los parametros de la consulta que se va a ejecutar
	** Recibe el is de la consulta que se va a ejecutar
	** Retorna la información consultada.
	**/
	public function consultaSIESA($parametros, $id_consulta){
		ini_set('default_socket_timeout', 600); 

		// echo "<pre>$id_consulta = ";print_r($parametros);die;
        try {
			// $transaction = Yii::$app->db->beginTransaction();
			date_default_timezone_set('America/Bogota');
			// Validar disponibilidad WS SIESA
			$objetos = new FuncionesController();
			$resp = json_decode($objetos->disponibilidadWSSIESA());
			// echo "<pre>";print_r($resp);die('fin');
			if($resp->success == 0){
				Yii::error($resp->msg, "error", "application.controller.SuministrosController");
				// $transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
			}

			try {
				$client = new \SoapClient(
					Yii::$app->params['consumo_ws_siesa']['Ip'], 
					array(
						'wsdl_cache' => 0
						, 'trace' => true
						, "exceptions" => true
						, 'cache_wsdl' => WSDL_CACHE_NONE
						, 'connection_timeout' => 5000
						, 'compression'   => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
					)
				);

				$pvstrxmlParametros = "
					<Consulta>
						<NombreConexion>".Yii::$app->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
						<IdCia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</IdCia>
						<IdProveedor>".Yii::$app->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
						<IdConsulta>".$id_consulta."</IdConsulta>
						<Usuario>".Yii::$app->params['consumo_ws_siesa']['Usuario']."</Usuario>
						<Clave>".Yii::$app->params['consumo_ws_siesa']['Clave']."</Clave>
						<Parametros>
							".$parametros."
						</Parametros>
					</Consulta>
				";
				return $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
			} catch (\Exception $sp) {
				// echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');
				Yii::error("Error en consulta SIESA ".  $sp, "error", "application.controller.SuministrosController");
				$msg = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>Error en la consulta siesa.<br/> <small><em>Reintente nuevamente, si el problema persiste, contacte al administrador</em></small></b></label></div></div>';
				return (object) array('success' => '0', 'msg' =>  $msg);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Consulta las requisiciones en el sistema comercial integrado 
	**/
	public function actionActualizarrequisiciones(){
        try {
			$transaction = Yii::$app->db->beginTransaction();
			date_default_timezone_set('America/Bogota');
			// Validar disponibilidad WS SIESA
			$objetos = new FuncionesController();
			$resp = json_decode($objetos->disponibilidadWSSIESA());
			// echo "<pre>";print_r($resp);die('fin');
			if($resp->success == 0){
				Yii::error($resp->msg, "error", "application.controller.SuministrosController");
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
			}

			$this->actionCargarCodigos();

			$id_estado = 3; // estado cumplido
			// Consultar las requisiciones creadas en administremos
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);			
			$documentos = DetalleTransaccionParte::find()
				->select('id_detalle_transaccion_parte, codigo_doc, orden_trabajo_id')
				->where('id_tipo_transaccion=:id_tipo_transaccion AND detalle_transaccion_parte_padre_id IS NULL', ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion']])
				->andWhere(['<>','id_estado_documento_transaccion', $id_estado]) // Descartar las ots cumplidas
			->all();
			// echo "<pre>";print_r($documentos);  die('-');
			if($documentos){
				foreach($documentos AS $key => $datadoc){
					$parametros = "
						<p_cons>".$datadoc->codigo_doc."</p_cons>
						<p_ot>OTADMIN = #".$datadoc->orden_trabajo_id."</p_ot>
						<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
						<p_est>".$id_estado."</p_est>
						<p_idco>".Yii::$app->params['id_concepto_siesa']."</p_idco>
					";
					// die("<pre>".$parametros);
					$result = $this->consultaSIESA($parametros, 'ROT4');
					if(isset($result->success) && $result->success == 0){
						return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
					}
					$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>a = ";print_r($a); die;
					if($a){
						if(isset($a[0])){
							// echo "<pre>a = ";print_r($a); // die;
							foreach($a AS $datarespuesta){
								DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => $datarespuesta['f440_ind_estado'], 'consecutivo_alterno' => $datarespuesta['f440_consec_docto']], 
									"id_detalle_transaccion_parte = ".$datadoc->id_detalle_transaccion_parte
								);
							}
						}else{
							DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => $a['f440_ind_estado'], 'consecutivo_alterno' => $a['f440_consec_docto']], 
								"id_detalle_transaccion_parte = ".$datadoc->id_detalle_transaccion_parte
							);
						}
					}
				}
			}

			$transaction->commit();
			return json_encode(array('success' => 1, 'msg' => '<label>Se importaron las requisiciones correctamente.</label>'));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Consulta las salidas de almacen generadas en el sistema comercial integrado 
	**/
	private function actionActualizarsalidasAlmacen(){
        try {
			date_default_timezone_set('America/Bogota');
			// Validar disponibilidad WS SIESA
			$objetos = new FuncionesController();
			$resp = json_decode($objetos->disponibilidadWSSIESA());
			// echo "<pre>";print_r($resp);die('fin');
			if($resp->success == 0){
				Yii::error($resp->msg, "error", "application.controller.SuministrosController");
				$transaction->rollback();
				return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
			}

			$this->actionCargarCodigos();

			// Consultar salidas de almacen siesa de las requisiciones creadas desde administremos
			$id_estado = 3; // estado cumplido
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);
			$TipoTransaccionSalida = TipoTransaccion::findOne(['codigo' => $this->cod_salidaalmacen, 'uso' => 'PARTE']);
			$documentos = DetalleTransaccionParte::find()
				->select('codigo_doc')
				->where('id_tipo_transaccion=:id_tipo_transaccion AND id_detalle_transaccion_parte NOT IN (
						  select detalle_transaccion_parte_padre_id FROM `detalle_transaccion_parte` WHERE id_tipo_transaccion= '.$TipoTransaccionSalida->attributes['id_tipo_transaccion'].' AND `id_estado_documento_transaccion` = '.$id_estado.')
						', [':id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion']])
				->andWhere(['<>','id_estado_documento_transaccion', 3])
				// ->andWhere(['<=','id_detalle_transaccion_parte', 46000])
			->all();
			// echo "<pre>";print_r($documentos);die('-');
			foreach($documentos AS $key => $datadoc){
				$parametros = "
					<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
					<p_bod>".implode(',', Yii::$app->params['bodegas_busqueda_repuestos'])."</p_bod>
					<p_cdoc>".Yii::$app->params['id_codigo_sa_siesa']."</p_cdoc>
					<p_dref>$datadoc->codigo_doc</p_dref>
				";
				$result = $this->consultaSIESA($parametros, 'SALIDAS');
				if(isset($result->success) && $result->success == 0){
					return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
				}

				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a);  die;
				if($a){
					$transaction = Yii::$app->db->beginTransaction();
					// Si una requisicion tiene las de una salida
					if(isset($a[0])){
						// echo '<br>is_array';
						$array_detalle_transaccion = [];
						$array_contenido_transaccion = [];
						foreach($a AS $idregistro => $dataconsulta){
							// echo "<pre>";print_r($dataconsulta);die('<<<<');

							$array_detalle_transaccion[$dataconsulta['f350_consec_docto']] = [
								'f350_consec_docto' => $dataconsulta['f350_consec_docto'],
								'f350_referencia' => $dataconsulta['f350_referencia'],
								'f350_fecha' => $dataconsulta['f350_fecha'],
								'f350_id_tipo_docto' => $dataconsulta['f350_id_tipo_docto'],
								'f021_descripcion' => $dataconsulta['f021_descripcion'],
								'f350_notas' => $dataconsulta['f350_notas'],
								'f350_ind_estado' => $dataconsulta['f350_ind_estado'],
								'estado_documento' => $dataconsulta['estado_documento'],
								'usuario_aprobacion' => $dataconsulta['usuario_aprobacion'],
								'usuario_creacion' => $dataconsulta['usuario_creacion'],
								'fecha_creacion' =>  $dataconsulta['fecha_creacion'],
							];

							$array_contenido_transaccion[$dataconsulta['f350_consec_docto']][$dataconsulta['f_referencia'].$dataconsulta['extension']] = [
								'f350_consec_docto' => $dataconsulta['f350_consec_docto'],
								'f_referencia' => $dataconsulta['f_referencia'],
								'f_desc_item' => $dataconsulta['f_desc_item'],
								'extension' => $dataconsulta['extension'],
								'valor_unitario' => $dataconsulta['valor_unitario'],
								'ccosto' => $dataconsulta['ccosto'],
								'bodega' => $dataconsulta['bodega'],
								'f_cant_sal_1' => $dataconsulta['f_cant_sal_1'],
								'f_costo_prom_sal' => $dataconsulta['f_costo_prom_sal'],
							];
							
							$array_detalle_transaccion[$dataconsulta['f350_consec_docto']]['partes'] = $array_contenido_transaccion[$dataconsulta['f350_consec_docto']];
						}

						foreach($array_detalle_transaccion AS $key => $array_doc){
							// echo "<pre>";print_r($array_doc);
							$array = [];
							$array[$key] = $array_doc;
							// echo "<pre>";print_r($array);
							$respuesta = $this->insertarSalidasAlmacen($transaction, $datadoc, $array, $this->cod_salidaalmacen);
							// echo "<pre>";print_r($respuesta);
							if($respuesta['success'] == 0){
								$transaction->rollback();
								return json_encode(array('success' => $respuesta['success'], 'msg' => '<label>No se importaron las salidas por error en el proceso.</label><small class="text-danger">'.$respuesta['msg'].'</small>'));exit;
							}

							// Dar por cumplida la requisicion
							foreach($array AS $dataSalida){
								// 'estado_documento_transaccion_parte' => [
									// '1' => 'APROBADA',
									// '2' => 'CONTABILIZADA',
									// '3' => 'CUMPLIDA',
									// '4' => 'ELABORACIÓN',
									// '5' => 'FACTURADA',
									// '6' => 'PARCIAL',
								// ],

								DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => 3], 
									"codigo_doc = '".TRIM(str_replace('ADM. ', '', $dataSalida['f350_referencia'])).
									"' AND orden_trabajo_id = ".TRIM(str_replace('OTADMIN = #', '', explode('||', $dataSalida['f350_notas'])[0]))
								);
							}
						}
					}else{
						// echo '<br>not_array';
						$array_detalle_transaccion = [];
						$array_detalle_transaccion[$a['f350_consec_docto']] = [
							'f350_consec_docto' => $a['f350_consec_docto'],
							'f350_referencia' => $a['f350_referencia'],
							'f350_fecha' => $a['f350_fecha'],
							'f350_id_tipo_docto' => $a['f350_id_tipo_docto'],
							'f021_descripcion' => $a['f021_descripcion'],
							'f350_notas' => $a['f350_notas'],
							'f350_ind_estado' => $a['f350_ind_estado'],
							'estado_documento' => $a['estado_documento'],
							'usuario_aprobacion' => $a['usuario_aprobacion'],
							'usuario_creacion' => $a['usuario_creacion'],
							'fecha_creacion' =>  $a['fecha_creacion'],
						];

						$array_contenido_transaccion = [];
						$array_contenido_transaccion[$a['f350_consec_docto']][$a['f_referencia'].$a['extension']] = [
							'f350_consec_docto' => $a['f350_consec_docto'],
							'f_referencia' => $a['f_referencia'],
							'f_desc_item' => $a['f_desc_item'],
							'extension' => $a['extension'],
							'valor_unitario' => $a['valor_unitario'],
							'ccosto' => $a['ccosto'],
							'bodega' => $a['bodega'],
							'f_cant_sal_1' => $a['f_cant_sal_1'],
							'f_costo_prom_sal' => $a['f_costo_prom_sal'],
						];
						
						$array_detalle_transaccion[$a['f350_consec_docto']]['partes'] = $array_contenido_transaccion[$a['f350_consec_docto']];
						// echo "<pre>";print_r($array_detalle_transaccion);die;
						$respuesta = $this->insertarSalidasAlmacen($transaction, $datadoc, $array_detalle_transaccion, $this->cod_salidaalmacen);
						// echo "<pre>";print_r($respuesta);
						if($respuesta['success'] == 0){
							$transaction->rollback();
							return json_encode(array('success' => $respuesta['success'], 'msg' => '<label>No se importaron las salidas por error en el proceso.</label><small class="text-danger">'.$respuesta['msg'].'</small>'));exit;
						}

						// Dar por cumplida la requisicion	
						DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => 3 /*, 'consecutivo_alterno' => $a['f440_consec_docto']*/], 
							"codigo_doc = '".TRIM(str_replace('ADM. ', '', $array_detalle_transaccion[$a['f350_consec_docto']]['f350_referencia'])).
							"' AND orden_trabajo_id = ".TRIM(str_replace('OTADMIN = #', '', explode('||', $array_detalle_transaccion[$a['f350_consec_docto']]['f350_notas'])[0]))
						);	
					}
				
					$transaction->commit();	
				}
			}

			return json_encode(array('success' => 1, 'msg' => '<label>Se importaron las salidas de almacén correctamente.</label>'));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Inserción salidas de almacen consultas del sistema comercial integrado 
	**/
	private function insertarSalidasAlmacen($transaction, $datadoc, $a, $cod_salidaalmacen=null){
		try{
			date_default_timezone_set('America/Bogota');
			// echo '<br><pre>a = ';print_r($a); // die;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $cod_salidaalmacen, 'uso' => 'PARTE']);
			foreach($a AS $dataSalida){
				$ot = TRIM(str_replace('OTADMIN = #', '', explode('||', $dataSalida['f350_notas'])[0]));

				$Motivo = ConceptoTransaccion::findOne(['codigo' => TRIM($dataSalida['f350_id_tipo_docto'])]);
				if(!$Motivo){
					return array('success' => 0, 'msg' => '<label>Concepto de transacción no existente en administremos</label>');exit;
				}

				$Transaccion = DetalleTransaccionParte::findOne(['codigo_doc' => str_replace('ADM. ', '', $dataSalida['f350_referencia'])]);

				// $dataSalida['usuario_aprobacion'] = 'adminSao6';
				$PAprueba = Usuario::find()
					->where("id_usuario=:id_usuario", [":id_usuario" => $dataSalida['usuario_aprobacion']])
				->One();

				// $dataSalida['usuario_recibe'] = 'jjsolano1';
				$PRecibe = Usuario::find()
					->where("id_usuario=:id_usuario", [":id_usuario" => $dataSalida['usuario_recibe']])
				->One();

				// $dataSalida['usuario_creacion'] = 'arodriguez';
				$dataSalida['usuario_creacion'] = 'adminSao6';
				$PCreador = Usuario::find()
					->where("id_usuario=:id_usuario", [":id_usuario" => $dataSalida['usuario_creacion']])
				->One();
				
				$array_data_documento = [
					'id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'],
					'aprobacion' => '0',
					'fecha_transaccion' => date_format(date_create($dataSalida['f350_fecha']), "Y-m-d"),
					'consecutivo_alterno' => $dataSalida['f350_consec_docto'],
					'motivo_salida' => $Motivo->attributes['id_concepto_transaccion'],
					'nro_ot' => $ot,
					'id_estado_documento_transaccion' => $dataSalida['f350_ind_estado'],
					'detalle_transaccion_parte_padre_id' => $Transaccion->attributes['id_detalle_transaccion_parte'],
					'observaciones' => $dataSalida['f350_notas'],
					'usuario_revisa_aprueba_id' => $PAprueba->usuarioEmpleados[0]->id_empleado,
					'usuario_recibe_id' => $PRecibe->usuarioEmpleados[0]->id_empleado,
					'usuario_creacion' => $PCreador->attributes['id'],
					'fecha_creacion' => date_format(date_create($dataSalida['fecha_creacion']), "Y-m-d"),
				];

				foreach($dataSalida['partes'] AS $datapartes){
					if($datapartes['extension']){
						$ParteMarca = ParteMarca::find()
							->leftJoin('parte', 'parte_marca.parte_id = parte.id_parte AND parte_marca.activate = 1')
							->Where(['=', 'parte.referencia_inteligente', $datapartes['f_referencia']])
							->andwhere(['=', 'parte_marca.referencia_alterna', $datapartes['extension']])
						->One();
					}else{
						$ParteMarca = ParteMarca::find()
							->leftJoin('parte', 'parte_marca.parte_id = parte.id_parte AND parte_marca.activate = 1')
							->Where(['=', 'parte.referencia_inteligente', $datapartes['f_referencia']])
						->One();
					}

					if($datapartes['ccosto']){
						$Activo = Activo::find()
							->innerJoin('ubicacion', 'activo.id_ubicacion = ubicacion.id_ubicacion AND ubicacion.codigo = '.$datapartes['ccosto'])
						->One();

						$Bodega = Bodega::findOne(['codigo' => $datapartes['bodega']]);					

						$array_data_documento['identificador_'.$ParteMarca->attributes['id_parte_marca']] = $ParteMarca->attributes['id_parte_marca'];
						$array_data_documento['activo_id_'.$ParteMarca->attributes['id_parte_marca']] = $Activo->attributes['id_activo'];
						$array_data_documento['fecha_fin_garantia_'.$ParteMarca->attributes['id_parte_marca']] = '';
						$array_data_documento['bodega_'.$ParteMarca->attributes['id_parte_marca']] = $Bodega->attributes['id_bodega'];
						$array_data_documento['cantidad_'.$ParteMarca->attributes['id_parte_marca']] = round($datapartes['f_cant_sal_1'], 0);
						$array_data_documento['valor_unitario_'.$ParteMarca->attributes['id_parte_marca']] = round($datapartes['f_costo_prom_sal'],0);
						$array_data_documento['descuento_'.$ParteMarca->attributes['id_parte_marca']] = '';
					}else{
						$array_data_documento = [];
						// echo "<pre>";print_r($datapartes); die;
					}
				}
			}

			// echo "<pre>";print_r($array_data_documento); die;

			if($array_data_documento){
				$id_parte = null;$array_data_parte = [];$array_data_transaccion = [];
				foreach($array_data_documento AS $key => $valor){				
					if (strpos($key, 'identificador_') !== false) {
						$id_parte = str_replace(',', '', $valor);
						if($id_parte){ // Si la extension o referencia no coinciden entre admon y siesa
							$array_data_parte[$id_parte]['identificador'] = str_replace(',', '', $valor);
						}
					}else{
						// !empty($id_parte) = Si la extension o referencia no coinciden entre admon y siesa
						if (isset($id_parte) && !empty($id_parte) && strpos($key, (string)$id_parte) !== false) {
							$array_data_parte[$id_parte][str_replace('_'.$id_parte, '', $key)] = str_replace(',', '', $valor);
						}else{
							$array_data_transaccion[$key] = str_replace(',', '', $valor);
						}
					}
				}
			}

			// echo "<pre>";
			// print_r($array_data_transaccion);
			// print_r($array_data_parte);
			// die;

			if($array_data_transaccion){
				// Consultar que documento no existe en db de administremos
				$CDetalleTransaccionParte = DetalleTransaccionParte::find()
					->where(
					"detalle_transaccion_parte_padre_id=:detalle_transaccion_parte_padre_id AND 
					id_tipo_transaccion=:id_tipo_transaccion AND 
					consecutivo_alterno=:consecutivo_alterno", 
					[
						':detalle_transaccion_parte_padre_id' => $array_data_transaccion['detalle_transaccion_parte_padre_id'], 
						':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion'],
						':consecutivo_alterno' => $array_data_transaccion['consecutivo_alterno']
					])
				->One();
				if(!$CDetalleTransaccionParte){
					$DetalleTransaccionParte = new DetalleTransaccionParte();
					$DetalleTransaccionParte->consecutivo_alterno = $array_data_transaccion['consecutivo_alterno'];
					$DetalleTransaccionParte->activo_id = $array_data_transaccion['activo'];
					$DetalleTransaccionParte->prioridad_id = $array_data_transaccion['prioridad_id'];
					$DetalleTransaccionParte->activo_id = $Activo->attributes['id_activo'];
					$DetalleTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
					$DetalleTransaccionParte->fecha_transaccion = $array_data_transaccion['fecha_transaccion'];
					$DetalleTransaccionParte->motivo_id = $array_data_transaccion['motivo_salida'];
					$DetalleTransaccionParte->fecha_requerido = $array_data_transaccion['fecha_requerido'];
					$DetalleTransaccionParte->orden_trabajo_id = $array_data_transaccion['nro_ot'];
					$DetalleTransaccionParte->responsable_id = $array_data_transaccion['responsable_id'];
					$DetalleTransaccionParte->proveedor_id = $array_data_transaccion['proveedor_id'];
					$DetalleTransaccionParte->empresa_transportadora = $array_data_transaccion['empresa_transportadora'];
					$DetalleTransaccionParte->placa_vehiculo_transporta = $array_data_transaccion['placa_vehiculo_transporta'];
					$DetalleTransaccionParte->num_interno_vehiculo_transporta = $array_data_transaccion['num_interno_vehiculo_transporta'];
					$DetalleTransaccionParte->conductor_transportador = $array_data_transaccion['conductor_transportador'];

// 'estado_documento_transaccion_parte' => [
	// '1' => 'APROBADA',
	// '2' => 'CONTABILIZADA',
	// '3' => 'CUMPLIDA',
	// '4' => 'ELABORACIÓN',
	// '5' => 'FACTURADA',
	// '6' => 'PARCIAL',
// ],

					// $DetalleTransaccionParte->id_estado_documento_transaccion = $array_data_transaccion['id_estado_documento_transaccion'];
					$DetalleTransaccionParte->id_estado_documento_transaccion = 3;
					$DetalleTransaccionParte->usuario_recibe_id = $array_data_transaccion['usuario_recibe_id'];
					$DetalleTransaccionParte->usuario_revisa_aprueba_id = $array_data_transaccion['usuario_revisa_aprueba_id'];
					$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $array_data_transaccion['detalle_transaccion_parte_padre_id'];
					$DetalleTransaccionParte->observacion_transaccion = $array_data_transaccion['observaciones'];
					// $DetalleTransaccionParte->usuario_id = Yii::$app->user->id;						
					// $DetalleTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
					$DetalleTransaccionParte->usuario_id = $array_data_transaccion['usuario_creacion'];
					$DetalleTransaccionParte->fecha_creacion = $array_data_transaccion['fecha_creacion'];
					$DetalleTransaccionParte->activate = 1;
					if(!$DetalleTransaccionParte->save()){
						Yii::error("No se pudo crear el DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						return array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion salida de almacen para el documento '.$datadoc->codigo_doc.'</label>');exit;
					}

					$TipoTransaccion = TipoTransaccion::findOne([$array_data_transaccion['id_tipo_transaccion']]);
					$ConceptoTransaccion = ConceptoTransaccion::findOne([$array_data_transaccion['motivo_salida']]);

					// Actualizar codigo transacción
					$cons = DetalleTransaccionParte::find()
						->select('codigo_doc')
						->where("id_tipo_transaccion=:id_tipo_transaccion AND motivo_id=:motivo_id AND codigo_doc IS NOT NULL", [':motivo_id' => $array_data_transaccion['motivo_salida'],':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion']])
						->orderBy('id_detalle_transaccion_parte DESC')
						->limit(1)
					->One();

					// Se hace este proceso si ya existen documento y se cambian codigo de los conceptos y transacciones
					$ultimo_codigo = $cons->attributes['codigo_doc'];
					$codigo_concepto = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-';
					$pos = strpos($ultimo_codigo, $codigo_concepto);
					if ($pos !== false) {
						$siguiente = str_replace($codigo_concepto, '', $ultimo_codigo) + 1;
					}else{
						$siguiente = 1;
					}

					$cod_transaccion = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-'.$siguiente;

					DetalleTransaccionParte::updateAll(['codigo_doc' => $cod_transaccion], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte->id_detalle_transaccion_parte);

					// Guardar contenido transacción
					if($array_data_parte){
						foreach($array_data_parte AS $key => $valor){
							// Validar que documento a guardar sea ROT
							if(Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'] == $array_data_transaccion['id_tipo_transaccion']){
								$resp = $this->actionReglasdocumentoROT($valor);
								if($resp['success'] == 0){
									return $resp;exit;
								}
							}

							$data = ContenidoTransaccionParte::findOne(['id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'], 'parte_marca_id' => $valor['identificador']]);

							$Activo = Activo::findOne(['id_activo' =>  $array_data_transaccion['activo']]);
							// print_r($valor);
							// echo '\nid_tipo_transaccion -> '.$array_data_transaccion['id_tipo_transaccion'];
							// echo '\nid_detalle_transaccion_parte'.$DetalleTransaccionParte->id_detalle_transaccion_parte;
							// die;
							$ContenidoTransaccionParte = new ContenidoTransaccionParte();
							$ContenidoTransaccionParte->id_detalle_transaccion_parte = $DetalleTransaccionParte->id_detalle_transaccion_parte;
							$ContenidoTransaccionParte->parte_marca_id = $valor['identificador'];
							$ContenidoTransaccionParte->cantidad = $valor['cantidad']?$valor['cantidad']:$data->attributes['cantidad'];
							$ContenidoTransaccionParte->id_tipo_transaccion = $array_data_transaccion['id_tipo_transaccion'];
							$ContenidoTransaccionParte->unidad_medida_garantia_id = $valor['unidad_medida_garantia'];
							$ContenidoTransaccionParte->valor_garantia = $valor['valor_garantia'];
							$ContenidoTransaccionParte->fecha_entrega = $valor['fecha_entrega']?$valor['fecha_entrega']:'';
							$ContenidoTransaccionParte->ubicacion_entrega_id = $valor['lugar_entrega'];

							$ContenidoTransaccionParte->precio_unitario = $valor['valor_unitario'];
							$ContenidoTransaccionParte->descuento = $valor['descuento'];
							$ContenidoTransaccionParte->cantidad_pendiente = $valor['cantidad_pendiente'];
							$ContenidoTransaccionParte->fecha_entrega_pendiente = $valor['fecha_entrega_pendiente'];
							$ContenidoTransaccionParte->nro_orden_compra = $valor['nro_orden_compra'];
							$ContenidoTransaccionParte->id_calidad_parte = $valor['id_calidad_parte'];
							$ContenidoTransaccionParte->fecha_caducidad = $valor['fecha_caducidad'];
							$ContenidoTransaccionParte->ubicacion_procedencia_id = $valor['lugar_procedencia'];
							$ContenidoTransaccionParte->producto_conforme = $valor['producto_conforme'];
							// $ContenidoTransaccionParte->cantidad_ingresada = $valor['cantidad_ingresada'];
							$ContenidoTransaccionParte->lote = $valor['lote'];
							$ContenidoTransaccionParte->cantidad_solicitada = $valor['cantidad_solicitada'];
							$ContenidoTransaccionParte->bodega_id = $valor['bodega'];
							$ContenidoTransaccionParte->ubicacion_id = $valor['ubicacion'];
							$ContenidoTransaccionParte->id_centro_costo = $Activo->attributes['id_ubicacion'];
							$ContenidoTransaccionParte->cantidad_inventario_actual = $valor['cantidad_inventario_actual']; // Consulta cantidad inventario de parte
							$ContenidoTransaccionParte->valor_total_con_iva = $valor['valor_total_con_iva'];
							$ContenidoTransaccionParte->fecha_fin_garantia = $valor['fecha_fin_garantia'];
							$ContenidoTransaccionParte->activo_id = $valor['activo_id']?$valor['activo_id']:$array_data_transaccion['activo'];
							$ContenidoTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
							$ContenidoTransaccionParte->usuario_id = Yii::$app->user->id;
							$ContenidoTransaccionParte->activate = 1;
							if(!$ContenidoTransaccionParte->save()){
								Yii::error("No se pudo crear ContenidoTransaccionParte: " . print_r($ContenidoTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								return array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transaccion salida de almacen para el documento '.$datadoc->codigo_doc.'</label>');exit;
							}
						}
					}

				}
			}
			return array('success' => 1, 'msg' => '<label>Se guardo correctamente salida de almacen para el documento '.$datadoc->codigo_doc.'</label>');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            echo '$datapartes: ',  $datapartes, "\n";
        }
	}

	/**
	** Validar reglas generación ROT
	**/
    public function actionReglasdocumentoROT($data, $clase_rot=null, $origen=null){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>data = ";print_r($data); // die;
			if($data){
				$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $data['identificador']]);
				// Consulta cantidad inventario
				$bodega = 'bodegas_busqueda_repuestos';
				if($clase_rot == 'herramientas'){
					$bodega = 'bodegas_busqueda_herramientas';
				}

				$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], $bodega);
				if($clase_rot == 'herramientas'){
					// Pasa cuando se asocia a la ot
					if(!empty($data['id_tarea'])){
						$cantidad_inventario = $cantidad_inventario[$data['identificador']]['cantidad_inventario'];
					}else{
						$cant = 0;
						foreach($cantidad_inventario AS $datacanInv){
							$cant+= $datacanInv['cantidad_inventario'];
						}
						$cantidad_inventario = $cant;
					}
				}else{
					$cantidad_inventario = $cantidad_inventario[$data['identificador']]['cantidad_inventario'];	
				}

				// La cantidad requerida de la parte pedida no es valida
				if($data['cantidad_requerida'] <= 0 || !is_numeric($data['cantidad_requerida'])){
					return array(
						'success' => 0, 
						'msg' => 'La cantidad requerida no es valida en la generación de ROT <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>', 
						'valor' => $data['cantidad_requerida'],
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
					);
					exit();
				}

				if($origen != 'requisiciones'){
					// Si no hay inventario de la parte pedida
					if(empty($cantidad_inventario) || !is_numeric($cantidad_inventario)){
						return array(
							'success' => 0, 
							'msg' => 'Inventario insuficiente en la generación de ROT <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: <u><em>0 - '.$ParteMarca->parte->unidadMedidaCompra->nombre.'</em></u>', 
							'valor' => $cantidad_inventario,
							'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
						);
						exit();
					}

					// Si el inventario es menor a la cantidad pedida de la parte requerida
					if($cantidad_inventario < $data['cantidad_requerida']){
						return array(
							'success' => 0, 
							'msg' => 'Inventario insuficiente en la generación de ROT <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: '.$cantidad_inventario.' '.$ParteMarca->parte->unidadMedidaCompra->nombre, 
							'valor' => $cantidad_inventario,
							'campos_comparados' => ['cantidad_inventario_'.$data['identificador'], 'cantidad_requerida_'.$data['identificador']]
						);
						exit();
					}
				}

				// AGREGAR MAS REGLAS..........................

				return array('success' => 1, 'msg' => '<label>Generación de ROT exitosa</label>', 'valor' => $cantidad_inventario);
				exit;
			}
            return array('success' => 0, 'msg' => 'No envió información para consultar inventario');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Validar reglas generación SA
	**/
    public function actionReglasdocumentoSA($data, $clase_rot=null, $origen=null){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r($data);  die;
			if($data){
				$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $data['identificador']]);
				// Consulta cantidad inventario
				$bodega = 'bodegas_busqueda_repuestos';
				if($clase_rot == 'herramientas')
					$bodega = 'bodegas_busqueda_herramientas';

				$cantidad_inventario = 0;
				$data_inventario = (new Consultas)->inventarioBodegaLoteInfomante($ParteMarca->attributes['parte_id'], $bodega, $data['bodega']);
				// echo "<pre>data_inventario: ";print_r($data_inventario[$data['identificador']]); // die;
				if($data_inventario[$data['identificador']]['datos_inventario']){
					foreach($data_inventario[$data['identificador']]['datos_inventario'] AS $dataInvent){
						if($dataInvent['f_lote'] == $data['lote']){
							$cantidad_inventario = $dataInvent['f_cant_disponible'];
						}
					}
				}else{
					$cantidad_inventario = $cantidad_inventario[$data['identificador']]['cantidad_inventario'];
				}

				// La cantidad salida de la parte no es valida
				if($data['cantidad'] <= 0 || !is_numeric($data['cantidad'])){
					return array(
						'success' => 0, 
						'msg' => 'La cantidad de salida no es valida en la generación del documento <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>', 
						'valor' => $data['cantidad'],
					);
					exit();
				}

				// Si el inventario es menor a la cantidad pedida de la parte requerida
				if($cantidad_inventario < $data['cantidad']){
					return array(
						'success' => 0, 
						'msg' => 'Inventario insuficiente en la generación del documento <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: '.$cantidad_inventario.' '.$ParteMarca->parte->unidadMedidaCompra->nombre, 
						'valor' => $cantidad_inventario,
					);
					exit();
				}

				// AGREGAR MAS REGLAS..........................

				return array('success' => 1, 'msg' => '<label>Generación de SA exitosa</label>', 'valor' => $cantidad_inventario);
				exit;
			}
            return array('success' => 0, 'msg' => 'No envió información para consultar inventario');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Validar cantidad partes dadastransacciones ante inventario 
	**/
    public function actionValidaranteinventario($data){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r($data); // die;
			if($data){
				$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $data['identificador']]);
				// Consulta cantidad inventario
				$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id'], 'bodegas_busqueda_repuestos');
				// Si el inventario consulta es administremos
				if(is_array($cantidad_inventario)){
					$cantidad_inventario = $cantidad_inventario[$ParteMarca->id_parte_marca]['cantidad_inventario'];
				}

				// La cantidad requerida de la parte pedida no es valida
				if($data['cantidad_requerida'] <= 0 || !is_numeric($data['cantidad_requerida'])){
					return array(
						'success' => 0, 
						'msg' => 'La cantidad requerida no es valida en la generación del documento para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>', 
						'valor' => $data['cantidad_requerida'],
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
					);
					exit();
				}

				if(empty($cantidad_inventario) || !is_numeric($cantidad_inventario)){
					return array(
						'success' => 0,
						'msg' => 'Inventario insuficiente en la generación del documento para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: <u><em>0 - '.$ParteMarca->parte->unidadMedidaCompra->nombre.'</em></u>', 
						'valor' => $cantidad_inventario,
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
					);
					exit();
				}

				// Si el inventario es menor a la cantidad pedida de la parte requerida
				if( $cantidad_inventario < $data['cantidad_requerida']){
					return array(
						'success' => 0, 
						'msg' => 'Inventario insuficiente en la generación del documento para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: '.$cantidad_inventario.' '.$ParteMarca->parte->unidadMedidaCompra->nombre, 
						'valor' => $cantidad_inventario,
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador'], 'cantidad_requerida_'.$data['identificador']]
					);
					exit();
				}
	
				// AGREGAR MAS REGLAS..........................
				return array('success' => 1, 'msg' => '<label>Generación de ROT exitosa</label>', 'valor' => $cantidad_inventario);
				exit;
			}
            return array('success' => 0, 'msg' => 'No envió información para consultar inventario');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Consultar información para listas de documentos de transacción
	**/
	public function tablasBasicas($dataTareas=null, $codigo_doc_transaccion, $accion){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$this->actionCargarCodigos();

			$this->array_empleados = [];
			$this->array_parte = [];
			$this->array_activos = [];
			$this->array_proveedor = [];
			$this->array_data_proveedor = [];
			$this->array_bodega = [];
			$this->array_ubicacion = [];
			$this->array_prioridad = [];

			// die('--'.$codigo_doc_transaccion.' = '.$this->cod_entradaalmacen);
			switch($codigo_doc_transaccion){
				case $this->cod_requisicion:
					// Si se va crear o editar se carga la lista de parte
					if(!$accion || $accion == 'editar'){
						// if(isset($dataTareas['ContenidoTransaccionParte'])){
							// $array_idpartemarca = $dataTareas['ContenidoTransaccionParte'];
							// // echo "<pre>";print_r($array_idpartemarca);die;
							// foreach($array_idpartemarca AS $datapartemarca){
								// $array[$datapartemarca['identificador']] = $this->actionBusqueda_partemarca($datapartemarca['identificador'])[$datapartemarca['identificador']];								
							// }
							// $this->array_parte = $array;
						// }
						// // echo "<pre>";print_r($this->array_parte);
						// // die;
					}

					// Lista Activos
					if($dataTareas->id_activo || isset($dataTareas['DetalleTransaccionParte']['activo'])){
						$id_activo = isset($dataTareas->id_activo)?$dataTareas->id_activo:$dataTareas['DetalleTransaccionParte']['activo'];
						$cond = 'activo.id_activo = '.$id_activo;

						$activo = Activo::find()
							->select('activo.id_activo, activo.codigo, activo.nombre')
							->Where($cond)
							->andWhere(['activo.activate' => 1])
							->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
							->orderBy('activo.codigo, activo.nombre')
						->all();
						$array_activos = [];
						foreach ($activo as $key => $value) {
							$array_activos[$value->attributes['id_activo']] = [
								'value_opcion' => $value->attributes['id_activo'], 
								'texto_opcion' => $value->attributes['codigo'].' - '.$value->attributes['nombre']
							];
						}
						$this->array_activos = $array_activos;
					}

					// Lista Prioridades
					$cond = '1=1';
					if($dataTareas->id_prioridad)
						$cond = 'prioridad.id_prioridad = '.$dataTareas->id_prioridad;

					$Prioridad = Prioridad::find()
						->select('prioridad.id_prioridad, prioridad.nombre, prioridad.plazo')
						// ->andWhere(['prioridad.id_prioridad' => $dataTareas->id_prioridad])
						->Where($cond)
						->andWhere(['prioridad.uso' => 'Ot'])
						->andWhere(['prioridad.activate' => 1])
						->orderBy('prioridad.nombre')
					->all();
					$array_prioridad = [];
					foreach ($Prioridad as $key => $value) {
						$array_prioridad[$value->attributes['id_prioridad']] = [
							'value_opcion' => $value->attributes['id_prioridad'], 
							'texto_opcion' => $value->attributes['nombre'],
							'plazo' => $value->attributes['plazo'],
						];
					}
					$this->array_prioridad = $array_prioridad;
				break;
				case $this->cod_cotizacion:
					// Lista Proveedores
					$proveedor = Proveedor::find()
						->andWhere(['proveedor.activate' => 1])
						->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('proveedor.descripcion')
					 ->all();
					$array_proveedor = [];$array_data_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[$value['attributes']['id_proveedor']] = [
							'value_opcion' => $value['attributes']['id_proveedor'], 
							'texto_opcion' => $value['attributes']['descripcion']
						];

						$array_data_proveedor[$value->id_proveedor] = [
							'descripcion' => $value->descripcion,
							'nit' => $value->id_tributaria,
							'ciudad' => $value->ciudad->nombre.' ('.$value->ciudad->departamento->nombre.')',
							'telefono' => $value->celular.' / '.$value->telefono,
							'direccion' => $value->direccion,
						];
					}
					$this->array_proveedor = $array_proveedor;
					$this->array_data_proveedor = $array_data_proveedor;
				break;
				case $this->cod_solicitudcompra:
					// Si se va crear o editar se carga la lista de parte
					if(!$accion || $accion == 'editar'){
						// if(isset($dataTareas['ContenidoTransaccionParte'])){
							// $array_idpartemarca = $dataTareas['ContenidoTransaccionParte'];
							// // echo "<pre>";print_r($array_idpartemarca);die;
							// foreach($array_idpartemarca AS $datapartemarca){
								// $array[$datapartemarca['identificador']] = $this->actionBusqueda_partemarca($datapartemarca['identificador'])[$datapartemarca['identificador']];								
							// }
							// $this->array_parte = $array;
						// }
						// // echo "<pre>";print_r($this->array_parte);
						// // die;
					}

					// Lista Activos
					if($dataTareas->id_activo || isset($dataTareas['DetalleTransaccionParte']['activo'])){
						$id_activo = isset($dataTareas->id_activo)?$dataTareas->id_activo:$dataTareas['DetalleTransaccionParte']['activo'];
						$cond = 'activo.id_activo = '.$id_activo;

						$activo = Activo::find()
							->select('activo.id_activo, activo.codigo, activo.nombre')
							->Where($cond)
							->andWhere(['activo.activate' => 1])
							->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
							->orderBy('activo.codigo, activo.nombre')
						->all();
						$array_activos = [];
						foreach ($activo as $key => $value) {
							$array_activos[$value->attributes['id_activo']] = [
								'value_opcion' => $value->attributes['id_activo'], 
								'texto_opcion' => $value->attributes['codigo'].' - '.$value->attributes['nombre']
							];
						}
						$this->array_activos = $array_activos;
					}

					// Lista Prioridades
					$cond = '1=1';
					if($dataTareas->id_prioridad)
						$cond = 'prioridad.id_prioridad = '.$dataTareas->id_prioridad;

					$Prioridad = Prioridad::find()
						->select('prioridad.id_prioridad, prioridad.nombre, prioridad.plazo')
						// ->andWhere(['prioridad.id_prioridad' => $dataTareas->id_prioridad])
						->Where($cond)
						->andWhere(['prioridad.uso' => 'Ot'])
						->andWhere(['prioridad.activate' => 1])
						->orderBy('prioridad.nombre')
					->all();
					$array_prioridad = [];
					foreach ($Prioridad as $key => $value) {
						$array_prioridad[$value->attributes['id_prioridad']] = [
							'value_opcion' => $value->attributes['id_prioridad'], 
							'texto_opcion' => $value->attributes['nombre'],
							'plazo' => $value->attributes['plazo'],
						];
					}
					$this->array_prioridad = $array_prioridad;
				break;
				case $this->cod_ordencompra:
					// Lista Proveedores
					$proveedor = Proveedor::find()
						->andWhere(['proveedor.activate' => 1])
						->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('proveedor.descripcion')
					 ->all();
					$array_proveedor = [];$array_data_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[$value['attributes']['id_proveedor']] = [
							'value_opcion' => $value['attributes']['id_proveedor'], 
							'texto_opcion' => $value['attributes']['descripcion']
						];

						$array_data_proveedor[$value->id_proveedor] = [
							'descripcion' => $value->descripcion,
							'nit' => $value->id_tributaria,
							'ciudad' => $value->ciudad->nombre.' ('.$value->ciudad->departamento->nombre.')',
							'telefono' => $value->celular.' / '.$value->telefono,
							'direccion' => $value->direccion,
						];
					}
					$this->array_proveedor = $array_proveedor;
					$this->array_data_proveedor = $array_data_proveedor;

					// Lista Empleados
					$empleado = Empleado::find()
						// ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
						->andWhere(['empleado.activate' => 1])
						->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('empleado.nombre, empleado.apellido')
					->all();
					$array_empleados = [];
					foreach ($empleado as $key => $value) {
						$array_empleados[$value['attributes']['id_empleado']] = [
							'value_opcion' => $value['attributes']['id_empleado'], 
							'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
						];
					}
					$this->array_empleados = $array_empleados;
				break;
				case $this->cod_remision:
				break;
				case $this->cod_entradaalmacen:
					// Lista Proveedores
					$proveedor = Proveedor::find()
						->andWhere(['proveedor.activate' => 1])
						->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('proveedor.descripcion')
					 ->all();
					$array_proveedor = [];$array_data_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[$value['attributes']['id_proveedor']] = [
							'value_opcion' => $value['attributes']['id_proveedor'], 
							'texto_opcion' => $value['attributes']['descripcion']
						];

						$array_data_proveedor[$value->id_proveedor] = [
							'descripcion' => $value->descripcion,
							'nit' => $value->id_tributaria,
							'ciudad' => $value->ciudad->nombre.' ('.$value->ciudad->departamento->nombre.')',
							'telefono' => $value->celular.' / '.$value->telefono,
							'direccion' => $value->direccion,
						];
					}
					$this->array_proveedor = $array_proveedor;
					$this->array_data_proveedor = $array_data_proveedor;

					// Lista Empleados
					$empleado = Empleado::find()
						// ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
						->andWhere(['empleado.activate' => 1])
						->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('empleado.nombre, empleado.apellido')
					->all();
					$array_empleados = [];
					foreach ($empleado as $key => $value) {
						$array_empleados[$value['attributes']['id_empleado']] = [
							'value_opcion' => $value['attributes']['id_empleado'], 
							'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
						];
					}
					$this->array_empleados = $array_empleados;

					$cond = 'activo.id_tipo_activo > 0';
					$activo = Activo::find()
						->select('activo.id_activo, activo.codigo, activo.nombre')
						->Where($cond)
						->andWhere(['activo.activate' => 1])
						->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->orderBy('activo.codigo, activo.nombre')
					->all();
					$array_activos = [];
					foreach ($activo as $key => $value) {
						$array_activos[$value->attributes['id_activo']] = [
							'value_opcion' => $value->attributes['id_activo'], 
							'texto_opcion' => $value->attributes['codigo'].' - '.$value->attributes['nombre']
						];
					}

					$this->array_activos = $array_activos;

					// Lista Bodegas
					$EstructuraArbol = EstructuraArbol::find()
						->andWhere(['activate' => 1])
						->andWhere(['IN', 'id_arbol', [1,2]])
						->orderBy('nombre')
					->all();
					$array_bodega = [];
					foreach ($EstructuraArbol as $key => $value) {
						if($value->bodegas[0]['activate'] == 1 && $value->bodegas[0]['ubicacion_bodega'] == 0 && $value->bodegas[0]['id_bodega'] > 0 && $value->bodegas[0]['operacional'] == 0){
							$array_bodega[$value->bodegas[0]['id_bodega']] = [
								'id_estructura_arbol' => $value->id_estructura_arbol,
								'nombre' => $value->bodegas[0]['nombre']
							];
						}
					}
					$this->array_bodega = $array_bodega;

					// Lista Ubicaciones
					$Bodega = Bodega::find()
						->andWhere(['activate' => 1, 'id_arbol' => 1, 'ubicacion_bodega' => 1, 'operacional' => 0])
						->orderBy('nombre')
					->all();
					$array_ubicacion = [];
					foreach ($Bodega as $key => $value) {
						if($value->estructuraArbol->activate == 1){
							$array_ubicacion[$value->estructuraArbol->estructura_arbol_padre_id][$value->id_bodega] = $value->nombre;
						}
					}
					$this->array_ubicacion = $array_ubicacion;
				break;
				case $this->cod_salidaalmacen:
					// Si se va crear o editar se carga la lista de parte
					if(!$accion || $accion == 'editar'){
						// Consulta general partes
						$this->array_parte = Yii::$app->cache->get('actionInformacionlistadoPartes');
						if ($this->array_parte === false) {
							$this->array_parte = Yii::$app->cache->set('actionInformacionlistadoPartes', (new Consultas)->listadoPartes(), 172800);
						}
					}

					// Lista Empleados
					$empleado = Empleado::find()
						// ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
						->andWhere(['empleado.activate' => 1])
						->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('empleado.nombre, empleado.apellido')
					->all();
					$array_empleados = [];
					foreach ($empleado as $key => $value) {
						$array_empleados[$value['attributes']['id_empleado']] = [
							'value_opcion' => $value['attributes']['id_empleado'], 
							'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
						];
					}
					$this->array_empleados = $array_empleados;

					// Lista Activos
					$cond = 'activo.id_tipo_activo > 0';
					if($dataTareas->id_activo)
						$cond = 'activo.id_activo = '.$dataTareas->id_activo;
				
					$activo = Activo::find()
						->select('activo.id_activo, activo.codigo, activo.nombre')
						->Where($cond)
						->andWhere(['activo.activate' => 1])
						->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->orderBy('activo.codigo, activo.nombre')
					->all();
					$array_activos = [];
					foreach ($activo as $key => $value) {
						$array_activos[$value->attributes['id_activo']] = [
							'value_opcion' => $value->attributes['id_activo'], 
							'texto_opcion' => $value->attributes['codigo'].' - '.$value->attributes['nombre']
						];
					}

					$this->array_activos = $array_activos;			

					// Lista Bodegas
					$EstructuraArbol = EstructuraArbol::find()
						->andWhere(['IN', 'id_arbol', [1,2]])
						->orderBy('nombre')
					->all();
					$array_bodega = [];
					foreach ($EstructuraArbol as $key => $value) {
						if($value->bodegas[0]['activate'] == 1 && $value->bodegas[0]['ubicacion_bodega'] == 0 && $value->bodegas[0]['id_bodega'] > 0 && $value->bodegas[0]['operacional'] == 0){
							$array_bodega[$value->bodegas[0]['id_bodega']] = [
								'id_estructura_arbol' => $value->id_estructura_arbol,
								'nombre' => $value->bodegas[0]['nombre']
							];
						}
					}
					$this->array_bodega = $array_bodega;

					// Lista Ubicaciones
					$Bodega = Bodega::find()
						->andWhere(['activate' => 1, 'id_arbol' => 1, 'ubicacion_bodega' => 1, 'operacional' => 0])
						->orderBy('nombre')
					->all();
					$array_ubicacion = [];
					foreach ($Bodega as $key => $value) {
						if($value->estructuraArbol->activate == 1){
							$array_ubicacion[$value->estructuraArbol->estructura_arbol_padre_id][$value->id_bodega] = $value->nombre;
						}
					}
					$this->array_ubicacion = $array_ubicacion;
				break;
				case $this->cod_translado:
					// Lista Empleados
					$empleado = Empleado::find()
						// ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
						->andWhere(['empleado.activate' => 1])
						->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('empleado.nombre, empleado.apellido')
					->all();
					$array_empleados = [];
					foreach ($empleado as $key => $value) {
						$array_empleados[$value['attributes']['id_empleado']] = [
							'value_opcion' => $value['attributes']['id_empleado'], 
							'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
						];
					}
					$this->array_empleados = $array_empleados;

					// Lista Bodegas
					$EstructuraArbol = EstructuraArbol::find()
						->andWhere(['activate' => 1])
						->andWhere(['IN', 'id_arbol', [1,2]])
						->orderBy('nombre')
					->all();
					$array_bodega = [];
					foreach ($EstructuraArbol as $key => $value) {
						if($value->bodegas[0]['activate'] == 1 && $value->bodegas[0]['ubicacion_bodega'] == 0 && $value->bodegas[0]['id_bodega'] > 0 && $value->bodegas[0]['operacional'] == 0){
							$array_bodega[$value->bodegas[0]['id_bodega']] = [
								'id_estructura_arbol' => $value->id_estructura_arbol,
								'nombre' => $value->bodegas[0]['nombre']
							];
						}
					}
					$this->array_bodega = $array_bodega;

					// Lista Ubicaciones
					$Bodega = Bodega::find()
						->andWhere(['activate' => 1, 'id_arbol' => 1, 'ubicacion_bodega' => 1, 'operacional' => 0])
						->orderBy('nombre')
					->all();
					$array_ubicacion = [];
					foreach ($Bodega as $key => $value) {
						if($value->estructuraArbol->activate == 1){
							$array_ubicacion[$value->estructuraArbol->estructura_arbol_padre_id][$value->id_bodega] = $value->nombre;
						}
					}
					$this->array_ubicacion = $array_ubicacion;
				break;
				default:
					// Consulta general partes
					$this->array_parte = Yii::$app->cache->get('actionInformacionlistadoPartes');
					if ($this->array_parte === false) {
						$this->array_parte = Yii::$app->cache->set('actionInformacionlistadoPartes', (new Consultas)->listadoPartes(), 172800);
					}

					// Lista Activos
					$cond = 'activo.id_tipo_activo > 0';
					if($dataTareas->id_activo)
						$cond = 'activo.id_activo = '.$dataTareas->id_activo;

					$activo = Activo::find()
						->select('activo.id_activo, activo.codigo, activo.nombre')
						->Where($cond)
						->andWhere(['activo.activate' => 1])
						->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->orderBy('activo.codigo, activo.nombre')
					->all();
					$array_activos = [];
					foreach ($activo as $key => $value) {
						$array_activos[$value->attributes['id_activo']] = [
							'value_opcion' => $value->attributes['id_activo'], 
							'texto_opcion' => $value->attributes['codigo'].' - '.$value->attributes['nombre']
						];
					}

					$this->array_activos = $array_activos;

					// Lista Prioridades
					$cond = '1=1';
					if($dataTareas->id_prioridad)
						$cond = 'prioridad.id_prioridad = '.$dataTareas->id_prioridad;

					$Prioridad = Prioridad::find()
						->select('prioridad.id_prioridad, prioridad.nombre')
						// ->andWhere(['prioridad.id_prioridad' => $dataTareas->id_prioridad])
						->Where($cond)
						->andWhere(['prioridad.activate' => 1])
						->orderBy('prioridad.nombre')
					->all();
					$array_prioridad = [];
					foreach ($Prioridad as $key => $value) {
						$array_prioridad[$value->attributes['id_prioridad']] = [
							'value_opcion' => $value->attributes['id_prioridad'], 
							'texto_opcion' => $value->attributes['nombre']
						];
					}
					$this->array_prioridad = $array_prioridad;

					// Lista Empleados
					$empleado = Empleado::find()
						// ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
						->andWhere(['empleado.activate' => 1])
						->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('empleado.nombre, empleado.apellido')
					->all();
					$array_empleados = [];
					foreach ($empleado as $key => $value) {
						$array_empleados[$value['attributes']['id_empleado']] = [
							'value_opcion' => $value['attributes']['id_empleado'], 
							'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
						];
					}
					$this->array_empleados = $array_empleados;

					// Lista Proveedores
					$proveedor = Proveedor::find()
						->andWhere(['proveedor.activate' => 1])
						->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('proveedor.descripcion')
					 ->all();
					$array_proveedor = [];$array_data_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[$value['attributes']['id_proveedor']] = [
							'value_opcion' => $value['attributes']['id_proveedor'], 
							'texto_opcion' => $value['attributes']['descripcion']
						];

						$array_data_proveedor[$value->id_proveedor] = [
							'descripcion' => $value->descripcion,
							'nit' => $value->id_tributaria,
							'ciudad' => $value->ciudad->nombre.' ('.$value->ciudad->departamento->nombre.')',
							'telefono' => $value->celular.' / '.$value->telefono,
							'direccion' => $value->direccion,
						];
					}
					$this->array_proveedor = $array_proveedor;
					$this->array_data_proveedor = $array_data_proveedor;

					// Lista Bodegas
					$EstructuraArbol = EstructuraArbol::find()
						->andWhere(['IN', 'id_arbol', [1,2]])
						->orderBy('nombre')
					->all();
					$array_bodega = [];
					foreach ($EstructuraArbol as $key => $value) {
						if($value->bodegas[0]['activate'] == 1 && $value->bodegas[0]['ubicacion_bodega'] == 0 && $value->bodegas[0]['id_bodega'] > 0){
							$array_bodega[$value->bodegas[0]['id_bodega']] = [
								'id_estructura_arbol' => $value->id_estructura_arbol,
								'nombre' => $value->bodegas[0]['nombre']
							];
						}
					}
					$this->array_bodega = $array_bodega;

					// Lista Ubicaciones
					$Bodega = Bodega::find()
						->andWhere(['activate' => 1, 'id_arbol' => 2, 'ubicacion_bodega' => 1])
						->orderBy('nombre')
					->all();
					$array_ubicacion = [];
					foreach ($Bodega as $key => $value) {
						if($value->estructuraArbol->activate == 1){
							$array_ubicacion[$value->estructuraArbol->estructura_arbol_padre_id][$value->id_bodega] = $value->nombre;
						}
					}
					$this->array_ubicacion = $array_ubicacion;
				break;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
     * Se busca el id de parte con base en la estructura del arbol taxonomico
     * @param integer $id_estructura_arbol
     * @return id_parte
     */
    public function actionBusqueda_partemarca($idpartemarca=null){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
// echo "<pre>";print_r($_GET);die;
			$cond_nombre = '';
			if($_GET['q']){
				$cond_nombre = "AND (
					TRIM(parte.nombre) like '%".$_GET['q']."%' 
					OR TRIM(parte.referencia_inteligente) like '%".$_GET['q']."%' 
					OR TRIM(parte_marca.referencia_alterna) like '%".$_GET['q']."%'
					OR TRIM(parte_marca.codigo_barra_id) like '%".$_GET['q']."%'
				)";
			}


			$cond_idpartemarca = '';
			if($idpartemarca)
				$cond_idpartemarca = " AND parte_marca.id_parte_marca = ".$idpartemarca;

			$query = ParteMarca::find()
				->innerJoin('parte', 'parte.id_parte = parte_marca.parte_id')
				->where("parte_marca.activate = 1 $cond_nombre $cond_idpartemarca");

			if($_GET['bodega_origen_id']){
				$query->innerJoin('inventario', 'inventario.id_parte_marca = parte_marca.id_parte_marca AND inventario.id_bodega = '.$_GET['bodega_origen_id']);
			}

			$datapartemarca = $query->limit(50)->all();

			$array = [];
			foreach($datapartemarca AS $partemarca){
				// Obtener descuento e impuestos de la parte
				$dataparteparteatributo = ParteParteAtributo::find()
					->innerJoin('parte_atributo','parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_atributo.activate = 1 AND parte_atributo.default_system = 1')
					->Where('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND parte_parte_atributo.activate=:activate',[':id_parte' => $partemarca->parte_id, 'id_parte_marca' =>$partemarca->id_parte_marca, ':activate' => 1])
				->All();
				// echo "<pre>";print_r($dataparteparteatributo);die;
				$descuento = '';$cad_impuestos = '';
				foreach($dataparteparteatributo AS $parteparteatributo){
					if($parteparteatributo->valor){
						if($parteparteatributo->parteAtributo->codigo == 'DESCUE'){
							$descuento = $parteparteatributo->valor;
						}else{
							$cad_impuestos.= '<li>'.$parteparteatributo->parteAtributo->nombre.' = '.$parteparteatributo->valor.'</li>';
						}
					}
				}

				if($_GET['q'])
					$costos_promedio = null;
				else
					$costos_promedio = (new Consultas)->inventarioCostosParte($partemarca->parte_id, $partemarca->id_parte_marca);

				$array[$partemarca->id_parte_marca] = [
					'id_parte_marca' => $partemarca->id_parte_marca,
					'identificador' => $partemarca->id_parte_marca,
					'id_parte' => $partemarca->parte_id,
					'nombre' => TRIM($partemarca->parte->nombre).' - '.TRIM($partemarca->parte->referencia_inteligente).' - '.TRIM($partemarca->marca->nombre).' - '.TRIM($partemarca->referencia_alterna),
					'referencia_inteligente' => $partemarca->parte->referencia_inteligente,
					'marca' => $partemarca->marca->nombre,
					'extension' => $partemarca->referencia_alterna,
					'descripcion_extension' => $partemarca->descripcion_extension,
					'unidad_medida' => $partemarca->parte->unidadMedidaCompra->nombre,
					'cad_impuestos' => $cad_impuestos,
					'descuento' => $descuento,
					'precio_unitario_promedio' => $costos_promedio['costo_promedio'], 
					'precio_unitario_promedio_con_iva' => $costos_promedio['costo_promedio_con_iva'],
					'codigo_barras' => $partemarca->codigo_barra_id?$partemarca->codigo_barra_id:null,
				];
			}
			return $array;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Se consulta las bodegas en las cuales hay entradas almacen de una parte
     * @param integer $id_parte_marca
     * @return array array_bodegas
     */
    public function actionBusqueda_bodegasparte(){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			$datapartemarca = ParteMarca::find()
				->where("parte_marca.id_parte_marca = ".Yii::$app->request->post('identificador'))
			->All();
			$array_bodegas = [];
			foreach($datapartemarca AS $partemarca){
				$bodegas = (new Consultas)->bodegasInventarioParte($partemarca->parte_id, $partemarca->id_parte_marca);
				foreach($bodegas AS $data){
					$array_bodegas[$data['id_bodega']] = $data['bodega'];
				}
			}

			return $array_bodegas;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Se consulta las bodegas en las cuales hay entradas almacen de una parte
     * @param integer $id_parte_marca
     * @return array array_bodegas
     */
    public function actionBusqueda_ubicacionesbodega(){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			$bodega = Bodega::find()
				->select('bodega.id_bodega, bodega.nombre ')
				->innerJoin('estructura_arbol','
					bodega.id_estructura_arbol = estructura_arbol.id_estructura_arbol 
					AND estructura_arbol.id_arbol = bodega.id_arbol
					AND estructura_arbol.estructura_arbol_padre_id = (select id_estructura_arbol from bodega where id_bodega = '. Yii::$app->request->post("id_bodega").')
				')
				->where("bodega.ubicacion_bodega=:ubicacion_bodega AND bodega.activate=:activate",
				[':ubicacion_bodega' => 1, ':activate' => 1]
			)
			->All();
			$array_bodegas = [];
			foreach($bodega AS $data){
				$array_bodegas[$data['id_bodega']] = $data['nombre'];
			}

			return $array_bodegas;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    public function actionConsultainformacionconceptotransaccion(){
		try{
			$ConceptoTransaccion = ConceptoTransaccion::findOne(['id_concepto_transaccion' => Yii::$app->request->post('id_concepto_transaccion')])->codigo;
			$data_bodegas = [];
			if($ConceptoTransaccion == 'RTR'){
				$bodegas = Bodega::find()
					->where('activate=:activate /*AND operacional=1*/',[':activate' => 1])
				->all();
				$array_bodegas_salida = [];
				$array_bodegas_entrada = [];
				foreach($bodegas AS $dataBodega){
					if(Yii::$app->params['bodegas_salida_requisicion_translado']){
						if(in_array(TRIM(strtolower($dataBodega->codigo)), array_map('strtolower', Yii::$app->params['bodegas_salida_requisicion_translado']))){
							$array_bodegas_salida[$dataBodega->id_bodega] = TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre);
						}
					}else{
						$array_bodegas_salida[$dataBodega->id_bodega] = TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre);
					}

					if(Yii::$app->params['bodegas_entrada_requisicion_translado']){
						if(in_array(TRIM(strtolower($dataBodega->codigo)), array_map('strtolower', Yii::$app->params['bodegas_entrada_requisicion_translado']))){
							$array_bodegas_entrada[$dataBodega->id_bodega] = TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre);
						}
					}else{
						$array_bodegas_entrada[$dataBodega->id_bodega] = TRIM($dataBodega->codigo).' '.TRIM($dataBodega->nombre);
					}
				}
				
				$data_bodegas = [
					'salida' => $array_bodegas_salida,
					'entrada' => $array_bodegas_entrada,
				];
			}
			
			// echo "<pre>";print_r($data_bodegas);
			return json_encode($data_bodegas);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
	}

	/**
	** Formulario para  busqueda avanzada pnc
	** Se usa en pnc
	**/
    public function actionPnc(){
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

            return $this->render('Busqueda_pnc', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				// 'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO', null, '1,0'),
				// 'array_marca' => $array_marca,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	** Formulario lista los documentos pnc creados
	** Se usa en pnc
	**/
    public function actionListadocumentospnc(){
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

            $parametros = Yii::$app->request->queryParams;
			if(Yii::$app->request->post()){
				$_SESSION['param_busqueda_pnc_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();
				$parametros['condicion_bavanzada'] = $_SESSION['param_busqueda_pnc_'.Yii::$app->user->identity->id_usuario];
			}

			$parametros['condicion_bavanzada'] = isset($_SESSION['param_busqueda_pnc_'.Yii::$app->user->identity->id_usuario])?$_SESSION['param_busqueda_pnc_'.Yii::$app->user->identity->id_usuario]:null;

			// echo "<pre>post = ";print_r($parametros);
			// die;

			$searchModel = new PncTareaSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listadocumentospnc', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista Documentos pnc',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				// 'array_motivo' => $array_motivo,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario crea documento pnc creado
	** Se usa en pnc
	**/
    public function actionCreate_pnc(){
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

			$model = new PncTarea();
			$model_garantia = new EnvioGarantiaPnc();
			$model_proveedor = new ProveedorPnc();
			$model_cierre = new CierrePnc();
            if($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());
				$transaction = Yii::$app->db->beginTransaction();
				$path = "./uploads/pnc/";
				$dir = opendir($path);
				$objetos = new FuncionesController();

				$model->proceso = '-';
				$model->id_empresa = Yii::$app->user->identity->id_empresa;
				$model->activate = 1;
				$model->fecha_creacion = date('Y-m-d H:i:s');
				$model->usuario_id = Yii::$app->user->id;
				// echo "<pre>model = ";print_r($model);die;
				if(!$model->save()){
					// echo "<pre>";print_r($model->getErrors());die;
                    $transaction->rollback();
                    Yii::error("No se pudo crear el pnc " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
                    $respuesta_error = 'No se pudo crear el pnc. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo['id_elemento'],
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento Pnc',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
				}else{
					// Insertar archivos del pnc
					$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos'),'=>>)'));
					$array_documentos = array_unique($array_documentos);
					// echo "<pre>";print_r($array_documentos);
					foreach ($array_documentos as $key => $value) {
						if($value){
							// Validar que archivo no exista
							$SoportePncTarea = SoportePncTarea::findOne(['id_pnc_tarea' => $model->id_pnc_tarea,'nombre' => $value]);
							if(!$SoportePncTarea){
								$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_pnc_'.$value);
								$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_pnc_'.$value);
								$model_documento = new SoportePncTarea();
								$model_documento->id_pnc_tarea = $model->id_pnc_tarea;
								$model_documento->nombre = $nuevo_nombre_archivo;
								$model_documento->usuario_id = Yii::$app->user->id;
								$model_documento->fecha_creacion = date('Y-m-d h:i:s');
								$model_documento->activate = 1;
								if(!$model_documento->save()){
									// echo "<pre>"; print_r($model_documento->getErrors());
									Yii::error("No se pudo guardar los soportes del pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del pnc'));
									exit;
								}
								@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
							}
						}
					}

					//Si existe algun archivo eliminado se borra de la carpeta
					while ($elemento=readdir($dir)){ 
						if(($elemento!='.')&&($elemento!='..')){
							if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_pnc_') !== false) {
								unlink("$path$elemento");
							}
						}
					}
				}

				if($model_garantia->load(Yii::$app->request->post('fecha_informe_garantia_proveedor'))) {
					// echo "<pre>model_garantia = ";print_r($model_garantia);die;
					$model_garantia->id_pnc_tarea = $model->id_pnc_tarea;
					$model_garantia->usuario_id = Yii::$app->user->id;
					$model_garantia->fecha_creacion = date('Y-m-d H:i:s');
					$model_garantia->activate = 1;
					// echo "<pre>model_garantia = ";print_r($model_garantia);die;
					if($model_garantia->save()){
						// echo "<pre>";print_r($model_garantia->getErrors());die;
						$transaction->rollback();
						Yii::error("No se pudo crear el envío a garantia en el pnc " . print_r($model_garantia->getErrors(), true), "error", "application.controller.SuministrosController");
						$respuesta_error = 'No se pudo crear envío a garantia en el pnc. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento Pnc',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}else{
						// Insertar archivos envio garantia pnc
						$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_garantia'),'=>>)'));
						$array_documentos = array_unique($array_documentos);
						// echo "<pre>";print_r($array_documentos);
						foreach ($array_documentos as $key => $value) {
							if($value){
								// Validar que archivo no exista
								$SoporteEnvioGarantiaPnc = SoporteEnvioGarantiaPnc::findOne(['id_envio_garantia_pnc' => $model_garantia->id_envio_garantia_pnc,'nombre' => $value]);
								if(!$SoporteEnvioGarantiaPnc){
									$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_envio_garantia_'.$value);
									$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_garantia->id_envio_garantia_pnc.'_soporte_envio_garantia_'.$value);
									$model_documento = new SoporteEnvioGarantiaPnc();
									$model_documento->id_envio_garantia_pnc = $model_garantia->id_envio_garantia_pnc;
									$model_documento->nombre = $nuevo_nombre_archivo;
									$model_documento->usuario_id = Yii::$app->user->id;
									$model_documento->fecha_creacion = date('Y-m-d h:i:s');
									$model_documento->activate = 1;
									if(!$model_documento->save()){
										// echo "<pre>"; print_r($model_documento->getErrors());
										Yii::error("No se pudo guardar los soportes del envio a garantia pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del envio a garantia pnc'));
										exit;
									}
									@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
								}
							}
						}

						//Si existe algun archivo eliminado se borra de la carpeta
						while ($elemento=readdir($dir)){
							if(($elemento!='.')&&($elemento!='..')){
								if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_envio_garantia_') !== false) {
									unlink("$path$elemento");
								}
							}
						}
					}
				}

				if($model_proveedor->load(Yii::$app->request->post('fecha_respuesta_proveedor'))) {
					$model_proveedor->id_pnc_tarea = $model->id_pnc_tarea;
					$model_proveedor->usuario_id = Yii::$app->user->id;
					$model_proveedor->fecha_creacion = date('Y-m-d H:i:s');
					$model_proveedor->activate = 1;
					// echo "<pre>model_proveedor = ";print_r($model_proveedor);// die;
					if(!$model_proveedor->save()){
						// echo "<pre>";print_r($model_proveedor->getErrors());die;
						$transaction->rollback();
						Yii::error("No se pudo crear la respuesta del proveedor en el pnc " . print_r($model_proveedor->getErrors(), true), "error", "application.controller.SuministrosController");
						$respuesta_error = 'No se pudo crear la respuesta del proveedor en el pnc. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento Pnc',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}else{
						//Insertar archivos proveedor
						$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_proveedor'),'=>>)'));
						$array_documentos = array_unique($array_documentos);
						// echo "<pre>";print_r($array_documentos);
						foreach ($array_documentos as $key => $value) {
							if($value){
								// Validar que archivo no exista
								$SoporteProveedorPnc = SoporteProveedorPnc::findOne(['id_proveedor_pnc' => $model_proveedor->id_proveedor_pnc,'nombre' => $value]);
								if(!$SoporteProveedorPnc){
									$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_proveedor_'.$value);
									$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_proveedor->id_proveedor_pnc.'_soporte_proveedor_'.$value);
									$model_documento = new SoporteProveedorPnc();
									$model_documento->id_proveedor_pnc = $model_proveedor->id_proveedor_pnc;
									$model_documento->nombre = $nuevo_nombre_archivo;
									$model_documento->usuario_id = Yii::$app->user->id;
									$model_documento->fecha_creacion = date('Y-m-d h:i:s');
									$model_documento->activate = 1;
									if(!$model_documento->save()){
										// echo "<pre>"; print_r($model_documento->getErrors());
										Yii::error("No se pudo guardar los soportes del proveedor pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del proveedor pnc'));
										exit;
									}
									@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
								}
							}
						}

						//Si existe algun archivo eliminado se borra de la carpeta
						while ($elemento=readdir($dir)){
							if(($elemento!='.')&&($elemento!='..')){
								if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_proveedor_') !== false) {
									unlink("$path$elemento");
								}
							}
						}
					}
				}

				if($model_cierre->load(Yii::$app->request->post('fecha_cierre_garantia'))) {
					$model_cierre->id_pnc_tarea = $model->id_pnc_tarea;
					$model_cierre->usuario_id = Yii::$app->user->id;
					$model_cierre->fecha_creacion = date('Y-m-d H:i:s');
					$model_cierre->activate = 1;
					// echo "<pre>model_cierre = ";print_r($model_cierre); die;
					if(!$model_cierre->save()){
						// echo "<pre>";print_r($model_cierre->getErrors());die;
						$transaction->rollback();
						Yii::error("No se pudo crear el cierre en el pnc " . print_r($model_cierre->getErrors(), true), "error", "application.controller.SuministrosController");
						$respuesta_error = 'No se pudo crear el cierre en el pnc. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento Pnc',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}else{
						//Insertar archivos cierre 
						$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_cierre'),'=>>)'));
						$array_documentos = array_unique($array_documentos);
						// echo "<pre>";print_r($array_documentos);
						foreach ($array_documentos as $key => $value) {
							if($value){
								// Validar que archivo no exista
								$SoporteCierrePnc = SoporteCierrePnc::findOne(['id_cierre_pnc' => $model_cierre->id_cierre_pnc,'nombre' => $value]);
								if(!$SoporteCierrePnc){
									$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_cierre_'.$value);
									$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_cierre->id_cierre_pnc.'_soporte_cierre_'.$value);
									$model_documento = new SoporteCierrePnc();
									$model_documento->id_cierre_pnc = $model_cierre->id_cierre_pnc;
									$model_documento->nombre = $nuevo_nombre_archivo;
									$model_documento->usuario_id = Yii::$app->user->id;
									$model_documento->fecha_creacion = date('Y-m-d h:i:s');
									$model_documento->activate = 1;
									if(!$model_documento->save()){
										// echo "<pre>"; print_r($model_documento->getErrors());
										Yii::error("No se pudo guardar los soportes del cierre pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del cierre pnc'));
										exit;
									}
									@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
								}
							}
						}

						//Si existe algun archivo eliminado se borra de la carpeta
						while ($elemento=readdir($dir)){
							if(($elemento!='.')&&($elemento!='..')){
								if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_cierre_') !== false) {
									unlink("$path$elemento");
								}
							}
						}
					}
				}

				$transaction->commit();
				return $this->redirect(['view_pnc', 'id' => $model->id_pnc_tarea]);
			}

			$MomentoDeteccion = MomentoDeteccion::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_momento_deteccion = [];
			foreach ($MomentoDeteccion as $key => $value) {
				$array_momento_deteccion[$value->id_momento_deteccion] = $value->nombre;
			}

			$Sintoma = Sintoma::find()
				->innerJoin('sintoma_area','sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1')
				->where("id_area=:id_area AND sintoma.activate=:activate AND uso=:uso AND id_empresa=:id_empresa", [":id_area" => Yii::$app->params['id_area_gestion_activos'], ":activate" => 1, ":uso" => 2, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_sintoma = [];
			foreach ($Sintoma as $key => $value) {
				$array_sintoma[$value->id_sintoma] = $value->nombre;
			}

			$CausaBasica = CausaBasica::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_causabasica = [];
			foreach ($CausaBasica as $key => $value) {
				$array_causabasica[$value->id_causa_basica] = $value->nombre;
			}

			$CausaInmediata = CausaInmediata::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_causainmediata = [];
			foreach ($CausaInmediata as $key => $value) {
				$array_causainmediata[$value->id_causa_inmediata] = $value->nombre;
			}

			$ZonaMaquina = ZonaMaquina::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_zonamaquina = [];
			foreach ($ZonaMaquina as $key => $value) {
				$array_zonamaquina[$value->id_zona_maquina] = $value->nombre;
			}

			$Proveedor = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['descripcion' => SORT_ASC])
			->All();
			$array_proveedor = [];
			foreach ($Proveedor as $key => $value) {
				foreach($value->contactoProveedors AS $contactosproveedor){
					if($contactosproveedor->activate == 1){
						$nombre_contacto = $contactosproveedor->nombre;
						$numero_contacto = $contactosproveedor->telefono;
					}
				}

				$array_proveedor[$value->id_proveedor] = 
				[
					'id_proveedor' => $value->id_proveedor,
					'identificacion' => $value->id_tributaria,
					'nombre' => $value->descripcion,
					'nombre_contacto' => $nombre_contacto,
					'numero_contacto' => $numero_contacto,
				];
			}

			$TipoGarantia = TipoGarantia::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_garantia = [];
			foreach ($TipoGarantia as $key => $value) {
				$array_tipo_garantia[$value->id_tipo_garantia] = $value->nombre;
			}

            return $this->render('formulario_pnc', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Documento PNC',
				'model' => $model,
				'model_garantia' => $model_garantia,
				'model_proveedor' => $model_proveedor,
				'model_cierre' => $model_cierre,
				'permisos' => $permisos,
				'array_soportes' => [],
				'array_sintoma' => $array_sintoma,
				'array_causabasica' => $array_causabasica,
				'array_causainmediata' => $array_causainmediata,
				'array_zonamaquina' => $array_zonamaquina,
				'array_proveedor' => $array_proveedor,
				'array_momento_deteccion' => $array_momento_deteccion,
				'array_tipo_garantia' => $array_tipo_garantia,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario edita documento pnc creado
	** Se usa en pnc
	**/
    public function actionUpdate_pnc($id){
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

			$model = PncTarea::findOne($id);
			$model_garantia = EnvioGarantiaPnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_garantia){
				$model_garantia = new EnvioGarantiaPnc();
			}
			$model_proveedor = ProveedorPnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_proveedor){
				$model_proveedor = new ProveedorPnc();
			}
			$model_cierre = CierrePnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_cierre){
				$model_cierre = new CierrePnc();
			}

            if ($model->load(Yii::$app->request->post())) {
				// echo "<pre>";print_r(Yii::$app->request->post());die;
				// echo "<pre>";print_r($model);die;
				$transaction = Yii::$app->db->beginTransaction();
				$path = "./uploads/pnc/";
				$dir = opendir($path);
				$objetos = new FuncionesController();
				
				if($objetos->validarCambiosFormulario($model, 'informacion_basica') == 'S'){
					$model->fecha_actualizacion = date('Y-m-d H:i:s');
					$model->usuario_id_actualizacion = Yii::$app->user->id;
					if(!$model->save()){
						// echo "<pre>No se pudo editar el pnc = ";print_r($model->getErrors());die;
						$transaction->rollback();
						Yii::error("No se pudo editar el pnc " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
						$respuesta_error = 'No se pudo editar el pnc. Contacte con el administrador';
						return $this->render('error-transaction', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento Pnc',
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => $respuesta_error,
						]);
					}
				}

				// Insertar archivos del pnc
				$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos'),'=>>)'));
				$array_documentos = array_unique($array_documentos);
				// echo "<pre>";print_r($array_documentos);
				foreach ($array_documentos as $key => $value) {
					if($value){
						// Validar que archivo no exista
						$SoportePncTarea = SoportePncTarea::findOne(['id_pnc_tarea' => $model->id_pnc_tarea,'nombre' => $value]);
						if(!$SoportePncTarea){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_pnc_'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_pnc_'.$value);
							$model_documento = new SoportePncTarea();
							$model_documento->id_pnc_tarea = $model->id_pnc_tarea;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								// echo "<pre>"; print_r($model_documento->getErrors());
								Yii::error("No se pudo guardar los soportes del pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del pnc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}
				}
				//Si existe algun archivo eliminado se borra de la carpeta
				while ($elemento=readdir($dir)){ 
					if(($elemento!='.')&&($elemento!='..')){
						if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_pnc_') !== false) {
							unlink("$path$elemento");
						}
					}
				}

				if (Yii::$app->request->post('EnvioGarantiaPnc')['fecha_informe_garantia_proveedor']) {
					if ($model_garantia->load(Yii::$app->request->post())) {
						if(!$model_garantia->id_pnc_tarea){
							$model_garantia->id_pnc_tarea = $model->id_pnc_tarea;
							$model_garantia->usuario_id = Yii::$app->user->id;
							$model_garantia->fecha_creacion = date('Y-m-d H:i:s');
							$model_garantia->activate = 1;
						}else{
							if($objetos->validarCambiosFormulario($model_garantia, 'garantia') == 'S'){
								$model_garantia->fecha_actualizacion = date('Y-m-d H:i:s');
								$model_garantia->usuario_id_actualizacion = Yii::$app->user->id;
							}
						}
						
						if(!$model_garantia->save()){
							// echo "<pre>No se pudo editar el envío a garantia en el pnc : ";print_r($model_garantia->getErrors());die;
							$transaction->rollback();
							Yii::error("No se pudo editar el envío a garantia en el pnc " . print_r($model_garantia->getErrors(), true), "error", "application.controller.SuministrosController");
							$respuesta_error = 'No se pudo editar envío a garantia en el pnc. Contacte con el administrador';
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento Pnc',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}
				// Insertar archivos envio garantia pnc
				$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_garantia'),'=>>)'));
				$array_documentos = array_unique($array_documentos);
				// echo "<pre>";print_r($array_documentos);
				foreach ($array_documentos as $key => $value) {
					if($value){
						// Validar que archivo no exista
						$SoporteEnvioGarantiaPnc = SoporteEnvioGarantiaPnc::findOne(['id_envio_garantia_pnc' => $model_garantia->id_envio_garantia_pnc,'nombre' => $value]);
						if(!$SoporteEnvioGarantiaPnc){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_envio_garantia_'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_garantia->id_envio_garantia_pnc.'_soporte_envio_garantia_'.$value);
							$model_documento = new SoporteEnvioGarantiaPnc();
							$model_documento->id_envio_garantia_pnc = $model_garantia->id_envio_garantia_pnc;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								// echo "<pre>"; print_r($model_documento->getErrors());
								Yii::error("No se pudo guardar los soportes del envio a garantia pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del envio a garantia pnc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}
				}
				//Si existe algun archivo eliminado se borra de la carpeta
				while ($elemento=readdir($dir)){
					if(($elemento!='.')&&($elemento!='..')){
						if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_envio_garantia_') !== false) {
							unlink("$path$elemento");
						}
					}
				}

				if (Yii::$app->request->post('ProveedorPnc')['fecha_respuesta_proveedor']) {
					if ($model_proveedor->load(Yii::$app->request->post())) {
						if(!$model_proveedor->id_pnc_tarea) {
							$model_proveedor->id_pnc_tarea = $model->id_pnc_tarea;
							$model_proveedor->usuario_id = Yii::$app->user->id;
							$model_proveedor->fecha_creacion = date('Y-m-d H:i:s');
							$model_proveedor->activate = 1;
						}else{
							if($objetos->validarCambiosFormulario($model_proveedor, 'proveedor') == 'S'){
								$model_proveedor->fecha_actualizacion = date('Y-m-d H:i:s');
								$model_proveedor->usuario_id_actualizacion = Yii::$app->user->id;
							}
						}

						if(!$model_proveedor->save()){
							// echo "<pre>";print_r($model_proveedor->getErrors());die;
							$transaction->rollback();
							Yii::error("No se pudo editar el proveedor en el pnc " . print_r($model_proveedor->getErrors(), true), "error", "application.controller.SuministrosController");
							$respuesta_error = 'No se pudo editar el proveedor en el pnc. Contacte con el administrador';
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento Pnc',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}
				//Insertar archivos proveedor
				$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_proveedor'),'=>>)'));
				$array_documentos = array_unique($array_documentos);
				// echo "<pre>";print_r($array_documentos);
				foreach ($array_documentos as $key => $value) {
					if($value){
						// Validar que archivo no exista
						$SoporteProveedorPnc = SoporteProveedorPnc::findOne(['id_proveedor_pnc' => $model_proveedor->id_proveedor_pnc,'nombre' => $value]);
						if(!$SoporteProveedorPnc){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_proveedor_'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_proveedor->id_proveedor_pnc.'_soporte_proveedor_'.$value);
							$model_documento = new SoporteProveedorPnc();
							$model_documento->id_proveedor_pnc = $model_proveedor->id_proveedor_pnc;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								// echo "<pre>"; print_r($model_documento->getErrors());
								Yii::error("No se pudo guardar los soportes del proveedor pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del proveedor pnc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}
				}
				//Si existe algun archivo eliminado se borra de la carpeta
				while ($elemento=readdir($dir)){
					if(($elemento!='.')&&($elemento!='..')){
						if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_proveedor_') !== false) {
							unlink("$path$elemento");
						}
					}
				}

				if (Yii::$app->request->post('CierrePnc')['fecha_cierre_garantia']) {
					if ($model_cierre->load(Yii::$app->request->post())) {
						if(!$model_cierre->id_pnc_tarea) {
							$model_cierre->id_pnc_tarea = $model->id_pnc_tarea;
							$model_cierre->usuario_id = Yii::$app->user->id;
							$model_cierre->fecha_creacion = date('Y-m-d H:i:s');
							$model_cierre->activate = 1;
						}else{
							if($objetos->validarCambiosFormulario($model_cierre, 'cierre') == 'S'){
								$model_cierre->fecha_actualizacion = date('Y-m-d H:i:s');
								$model_cierre->usuario_id_actualizacion = Yii::$app->user->id;
							}
						}

						if(!$model_cierre->save()){
							// echo "<pre>";print_r($model_cierre->getErrors());die;
							$transaction->rollback();
							Yii::error("No se pudo editar el proveedor en el pnc " . print_r($model_cierre->getErrors(), true), "error", "application.controller.SuministrosController");
							$respuesta_error = 'No se pudo editar el proveedor en el pnc. Contacte con el administrador';
							return $this->render('error-transaction', [
								'id_modulo' => $id_modulo['id_elemento'],
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento Pnc',
								'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
								'message' => $respuesta_error,
							]);
						}
					}
				}
				//Insertar archivos cierre 
				$array_documentos = explode('=>>)', trim(Yii::$app->request->post('archivos_cierre'),'=>>)'));
				$array_documentos = array_unique($array_documentos);
				// echo "<pre>";print_r($array_documentos);
				foreach ($array_documentos as $key => $value) {
					if($value){
						// Validar que archivo no exista
						$SoporteCierrePnc = SoporteCierrePnc::findOne(['id_cierre_pnc' => $model_cierre->id_cierre_pnc,'nombre' => $value]);
						if(!$SoporteCierrePnc){
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_soporte_cierre_'.$value);
							$nuevo_nombre_archivo = $objetos->limpiarCaracteresEspeciales($model->id_pnc_tarea.'_'.$model_cierre->id_cierre_pnc.'_soporte_cierre_'.$value);
							$model_documento = new SoporteCierrePnc();
							$model_documento->id_cierre_pnc = $model_cierre->id_cierre_pnc;
							$model_documento->nombre = $nuevo_nombre_archivo;
							$model_documento->usuario_id = Yii::$app->user->id;
							$model_documento->fecha_creacion = date('Y-m-d h:i:s');
							$model_documento->activate = 1;
							if(!$model_documento->save()){
								// echo "<pre>"; print_r($model_documento->getErrors());
								Yii::error("No se pudo guardar los soportes del cierre pnc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.SuministrosControllerEmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soportes del cierre pnc'));
								exit;
							}
							@rename("$path$nombre_archivo", "$path$nuevo_nombre_archivo");
						}
					}
				}

				//Si existe algun archivo eliminado se borra de la carpeta
				while ($elemento=readdir($dir)){
					if(($elemento!='.')&&($elemento!='..')){
						if (strpos($elemento, 'temp_'.Yii::$app->user->id.'_soporte_cierre_') !== false) {
							unlink("$path$elemento");
						}
					}
				}

				$transaction->commit();
				return $this->redirect(['view_pnc', 'id' => $model->id_pnc_tarea]);
			}

			// echo "<pre>";print_r($model);die;
			// echo "<pre>";print_r($model->id_orden_trabajo);die;
			// echo "<pre>";print_r($model->id_tarea);die;

			$tarea_montaje = Tarea::find()
				->select('id_tarea, id_orden_trabajo, id_tarea_politica, id_activo, id_zona_maquina, fecha_fin, valor_var_actual, duracion_parte')
				->where('id_tarea=:id_tarea',[':id_tarea'=>$model->id_tarea_montaje])
			->One();

			$Proveedor = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['descripcion' => SORT_ASC])
			->All();
			$array_proveedor = [];
			foreach ($Proveedor as $key => $value) {
				foreach($value->contactoProveedors AS $contactosproveedor){
					if($contactosproveedor->activate == 1){
						$nombre_contacto = $contactosproveedor->nombre;
						$numero_contacto = $contactosproveedor->telefono;
					}
				}

				$array_proveedor[$value->id_proveedor] = 
				[
					'id_proveedor' => $value->id_proveedor,
					'identificacion' => $value->id_tributaria,
					'nombre' => $value->descripcion,
					'nombre_contacto' => $nombre_contacto,
					'numero_contacto' => $numero_contacto,
				];
			}

			$TipoGarantia = TipoGarantia::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_tipo_garantia = [];
			foreach ($TipoGarantia as $key => $value) {
				$array_tipo_garantia[$value->id_tipo_garantia] = $value->nombre;
			}

			$array_soportes = [];
			$Documento = Documento::find()
				->select('id_documento, nombre')
				->where('(tipo=:tipo) AND activate=:activate AND id_orden=:id_orden AND id_tarea IS NULL',['tipo'=>22,'activate'=>1,'id_orden'=>$model->id_orden_trabajo])
			->All();
			foreach($Documento AS $data){
				$array_soportes[$data->id_documento] = $data->nombre;
			}

			$Documento = Documento::find()
				->select('id_documento, nombre')
				->where('(tipo=:tipo) AND activate=:activate AND id_tarea=:id_tarea',['tipo'=>22,'activate'=>1,'id_tarea'=>$model->id_tarea])
			->All();
			foreach($Documento AS $data){
				$array_soportes[$data->id_documento] = $data->nombre;
			}

            return $this->render('formulario_pnc', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Documento PNC',
				'model' => $model,
				'model_garantia' => $model_garantia,
				'model_proveedor' => $model_proveedor,
				'model_cierre' => $model_cierre,
				'permisos' => $permisos,
				'array_soportes' => $array_soportes,
				'tarea_montaje' => $tarea_montaje,
				'array_proveedor' => $array_proveedor,
				'array_tipo_garantia' => $array_tipo_garantia,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario vista documento pnc creado
	** Se usa en pnc
	**/
    public function actionView_pnc($id){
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

			$model = PncTarea::findOne($id);
			$model_garantia = EnvioGarantiaPnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_garantia){
				$model_garantia = new EnvioGarantiaPnc();
			}

			$model_proveedor = ProveedorPnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_proveedor){
				$model_proveedor = new ProveedorPnc();
			}
			$model_cierre = CierrePnc::findOne(['id_pnc_tarea' => $id, 'activate' => 1]);
			if(!$model_cierre){
				$model_cierre = new CierrePnc();
			}

			$tarea_montaje = Tarea::find()
				->select('id_tarea, id_orden_trabajo, id_tarea_politica, id_activo, id_zona_maquina, fecha_fin, valor_var_actual, duracion_parte')
				->where('id_tarea=:id_tarea',[':id_tarea'=>$model->id_tarea_montaje])
			->One();

			$array_soportes = [];
			$Documento = Documento::find()
				->select('id_documento, nombre')
				->where('(tipo=:tipo) AND activate=:activate AND id_orden=:id_orden AND id_tarea IS NULL',['tipo'=>22,'activate'=>1,'id_orden'=>$model->id_orden_trabajo])
			->All();
			foreach($Documento AS $data){
				$array_soportes[$data->id_documento] = $data->nombre;
			}

			$Documento = Documento::find()
				->select('id_documento, nombre')
				->where('(tipo=:tipo) AND activate=:activate AND id_tarea=:id_tarea',['tipo'=>22,'activate'=>1,'id_tarea'=>$model->id_tarea])
			->All();
			foreach($Documento AS $data){
				$array_soportes[$data->id_documento] = $data->nombre;
			}

            return $this->render('formulario_pnc', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Ver Documento PNC',
				'model' => $model,
				'model_garantia' => $model_garantia,
				'model_proveedor' => $model_proveedor,
				'model_cierre' => $model_cierre,
				'permisos' => $permisos,
				'array_soportes' => $array_soportes,
				'tarea_montaje' => $tarea_montaje,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionGuardadoarchivospnc(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            if(Yii::$app->request->post('tab')){
				SWITCH(Yii::$app->request->post('tab')){
					CASE 'Gestion Tareas':
						$archivo = (isset($_FILES['soporte_pnc'])) ? $_FILES['soporte_pnc'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.Yii::$app->request->post('id_orden_trabajo').'_'.Yii::$app->request->post('id').'_'.$_POST['nombre_modulo'].'_'.$archivo['name']);

							$model = new SoportePncTarea();
							$model->nombre = UploadedFile::getInstanceByName('soporte_pnc');
							$model->nombre->saveAs('uploads/pnc/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar los soporte_pnc del pnc Informacion básica: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soporte_pnc del pnc Informacion básica'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;					
					CASE 'Información Básica':CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][1]:
						$archivo = (isset($_FILES['soporte_pnc'])) ? $_FILES['soporte_pnc'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.$_POST['nombre_modulo'].'_'.$archivo['name']);

							$model = new SoportePncTarea();
							$model->nombre = UploadedFile::getInstanceByName('soporte_pnc');
							$model->nombre->saveAs('uploads/pnc/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar los soporte_pnc del pnc Informacion básica: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soporte_pnc del pnc Informacion básica'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][2]:
						$archivo = (isset($_FILES['soporte_garantia'])) ? $_FILES['soporte_garantia'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.$_POST['nombre_modulo'].'_'.$archivo['name']);

							$model = new SoporteEnvioGarantiaPnc();
							$model->nombre = UploadedFile::getInstanceByName('soporte_garantia');
							$model->nombre->saveAs('uploads/pnc/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar los soporte_garantia del pnc Informacion básica: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soporte_garantia del pnc Informacion básica'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][3]:
						$archivo = (isset($_FILES['soporte_proveedor'])) ? $_FILES['soporte_proveedor'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.$_POST['nombre_modulo'].'_'.$archivo['name']);

							$model = new SoporteProveedorPnc();
							$model->nombre = UploadedFile::getInstanceByName('soporte_proveedor');
							$model->nombre->saveAs('uploads/pnc/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar los soporte_proveedor del pnc Proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soporte_proveedor del pnc Proveedor'));
								exit;
							}

							return json_encode(array('success' => 1, 'msg' => 'Archivo subidos correctamente'));
						}else{
							echo json_encode(array('success' => 0, 'msg' => 'No se envio archivo(s)'));
						}
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][4]:
						$archivo = (isset($_FILES['soporte_cierre'])) ? $_FILES['soporte_cierre'] : null;//echo "<pre>";print_r($archivo);die;
						if ($archivo) {
							$transaction = Yii::$app->db->beginTransaction();

							$objetos = new FuncionesController();
							$nombre_archivo = $objetos->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'_'.$_POST['nombre_modulo'].'_'.$archivo['name']);

							$model = new SoporteCierrePnc();
							$model->nombre = UploadedFile::getInstanceByName('soporte_cierre');
							$model->nombre->saveAs('uploads/pnc/'.$nombre_archivo);
							$model->nombre = $nombre_archivo;
							$model->usuario_id = Yii::$app->user->id;
							if(!$model->save()){
								Yii::error("No se pudo guardar los soporte_cierre del pnc: " . print_r($model->getErrors(), true), "error", "application.controller.SuministrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar los soporte_cierre del pnc'));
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

    public function actionEliminacionarchivospnc(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }
			// echo "<pre>";print_r(Yii::$app->request->post());
			// echo "<pre>";print_r(Yii::$app->request->get('tab'));
			// die;

            if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				switch(Yii::$app->request->get('tab')){
					CASE 'Gestion Tareas': CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][1]:
						$model_archivo = SoportePncTarea::find()
							->where("id_soporte_pnc_tarea=:id_soporte_pnc_tarea", [":id_soporte_pnc_tarea" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el registro del soporte pnc tarea'));
							$transaction->rollback();
						}

						if (file_exists("uploads/pnc/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/pnc/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte pnc tarea'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte pnc tarea eliminado correctamente'));
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][2]:
						$model_archivo = SoporteEnvioGarantiaPnc::find()
							->where("id_soporte_envio_garantia_pnc=:id_soporte_envio_garantia_pnc", [":id_soporte_envio_garantia_pnc" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el registro del soporte envío a garantia pnc'));
							$transaction->rollback();
						}

						if (file_exists("uploads/pnc/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/pnc/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte envío a garantia pnc'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte envio a garantia eliminado correctamente'));
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][3]:
						$model_archivo = SoporteProveedorPnc::find()
							->where("id_soporte_proveedor_pnc=:id_soporte_proveedor_pnc", [":id_soporte_proveedor_pnc" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el registro del soporte proveedor pnc'));
							$transaction->rollback();
						}

						if (file_exists("uploads/pnc/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/pnc/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte proveedor pnc'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte pnc tarea eliminado correctamente'));
					BREAK;
					CASE Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][4]:
						$model_archivo = SoporteCierrePnc::find()
							->where("id_soporte_cierre_pnc=:id_soporte_cierre_pnc", [":id_soporte_cierre_pnc" => $_POST['key']])
						->One();

						if(!$model_archivo->delete()){
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el registro del soporte cierre pnc'));
							$transaction->rollback();
						}

						if (file_exists("uploads/pnc/{$model_archivo['nombre']}")) {
							if (@!unlink("uploads/pnc/{$model_archivo['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar soporte cierre pnc'));
								$transaction->rollback();
							}
						}

						$transaction->commit();
						return json_encode(array('success' => 1, 'msg' => 'Soporte cierre pnc eliminado correctamente'));
					BREAK;
				}
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionPdfpnc(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // if($respuesta == 2){
                // return $this->render('error', [
                    // 'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    // 'message' => 'Section not allowed',
                // ]);
            // }

			$datos_pnc = PncTarea::find()
				->Where('id_pnc_tarea=:id_pnc_tarea',[':id_pnc_tarea' => Yii::$app->request->post('id_pnc_tarea')])
				->andWhere(['activate' => 1])
				->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
			->all();

			$tarea_montaje = Tarea::find()
				->select('id_tarea, id_orden_trabajo, id_tarea_politica, id_activo, id_zona_maquina, fecha_fin, valor_var_actual, duracion_parte')
				->where('id_tarea=:id_tarea',[':id_tarea'=>$datos_pnc[0]->id_tarea_montaje])
			->One();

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
            $mpdf->WriteHTML($this->renderPartial('formato_pnc', ['id_pnc_tarea' => Yii::$app->request->post('id_pnc_tarea'),'datos_pnc' => $datos_pnc,'tarea_montaje' => $tarea_montaje]));
            $mpdf->Output(date('Y-m-d').'-formato PNC #'.Yii::$app->request->post('id_pnc_tarea').'.pdf','D');
            exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.VehiculoController");
        }
    }

    public function actionImportarinfobodega(){
        try {
            date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

			$array_errores_archivo = [];
			if(TRIM(Yii::$app->request->post('codigo_bodega'))) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.SuministrosController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('codigo_bodega')) != '%' && Proveedor::findOne(['codigo' => TRIM(Yii::$app->request->post('codigo_bodega'))])){
						return json_encode(array('success' => 0, 'msg' => '<label>El proveedor con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_bodega')).'</u></em> ya existe.</label>'));
						exit;
					}

					$parametros = "
						<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
						<p_est>%</p_est>
						<p_idco>".Yii::$app->params['centro_operacion_siesa']."</p_idco>
						<p_cod>".TRIM(Yii::$app->request->post('codigo_bodega'))."</p_cod>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'BODEGAS');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp);die;
					if($resp[0]){
						foreach($resp AS $data){
							$existe_bodega = EstructuraArbol::findOne(['codigo'=> $data['f150_id']]);
							if($existe_bodega->id_estructura_arbol){
								// echo "\n Bodega existente = ".($data['f150_id']);

								// Actualizar EstructuraArbol
								EstructuraArbol::updateAll([
									'nombre' => TRIM(utf8_decode($data['f150_descripcion'])).' - SIESA',
									'activate' => TRIM(utf8_decode($data['f150_ind_estado'])),
								], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);

								// Actualizar Bodega
								Bodega::updateAll([
									'nombre' =>  TRIM(utf8_decode($data['f150_descripcion'])).' - SIESA',
									'activate' => TRIM(utf8_decode($data['f150_ind_estado'])),
									'descripcion' =>((count($data['f150_notas']) > 0) ? $data['f150_notas'] : ''),
								], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);

								// Actualizar taxonomia
								if($existe_bodega->activate == 1){
									EstructuraArbol::updateAll([
										'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($existe_bodega->id_estructura_arbol))),
									], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);
								}
							}else{
								// echo "\n Bodega no existente = ".($data['f150_id']);
								$bodega_empresa_siesa = EstructuraArbol::findOne(['codigo'=> $data['f010_nit']])->id_estructura_arbol;
								if(!$bodega_empresa_siesa){
									$estructuraarbolempresa = new EstructuraArbol();
									$estructuraarbolempresa->codigo = TRIM(utf8_decode($data['f010_nit']));
									$estructuraarbolempresa->nombre = mb_convert_encoding(($data['f010_razon_social']), 'UTF-8', 'auto').' - SIESA'; //  TRIM(utf8_decode($data['f010_razon_social'])).' - SIESA';
									$estructuraarbolempresa->orden = 1;
									$estructuraarbolempresa->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
									$estructuraarbolempresa->estructura_arbol_padre_id = EstructuraArbol::findOne(['estructura_arbol_padre_id'=> 0, 'id_arbol' => 2])->id_estructura_arbol;
									$estructuraarbolempresa->clase_original_id = 0;
									$estructuraarbolempresa->usuario_id = Yii::$app->user->id;
									$estructuraarbolempresa->fecha_creacion = date('Y-m-d H:i:s');
									$estructuraarbolempresa->activate = 1;
									$estructuraarbolempresa->id_arbol = 2;
									$estructuraarbolempresa->id_estructura_arbol_clon = null;
									$estructuraarbolempresa->temporal = 0;
									$estructuraarbolempresa->id_estructura_activo = null;
									$estructuraarbolempresa->orden_activo = null;
									$estructuraarbolempresa->cant_parte = null;
									$estructuraarbolempresa->ponderacion = null;
									$estructuraarbolempresa->default_system = 0;
									$estructuraarbolempresa->taxonomia = null;
									if(!$estructuraarbolempresa->save()){
										// print_r('estructuraarbolempresa '.$estructuraarbolempresa->getErrors());
										Yii::error("No se pudo la taxomina de la bodega padre siesa: " . print_r($estructuraarbolempresa->getErrors(), true), "error", "application.controller.SuministrosController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la bodega emppres siesa'));
										exit;
									}

									// Actualizar taxonomia
									EstructuraArbol::updateAll([
										'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($estructuraarbolempresa->id_estructura_arbol))),
										'clase_original_id' => $estructuraarbolempresa->id_estructura_arbol
									], 'id_estructura_arbol = '.$estructuraarbolempresa->id_estructura_arbol);

									$estructura_arbol_padre_id = $estructuraarbolempresa->id_estructura_arbol;
								}else{
									$estructura_arbol_padre_id = $bodega_empresa_siesa;
								}

								$existe_bodega = EstructuraArbol::findOne(['codigo'=> $data['f150_id']]);
								if(!$existe_bodega->id_estructura_arbol){
									$estructuraarbol = new EstructuraArbol();
									$estructuraarbol->codigo = TRIM(utf8_decode($data['f150_id']));
									$estructuraarbol->nombre = mb_convert_encoding(($data['f150_descripcion']), 'UTF-8', 'auto').' - SIESA'; // TRIM(utf8_decode($data['f150_descripcion'])).' - SIESA';
									$estructuraarbol->orden = 1;
									$estructuraarbol->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
									$estructuraarbol->estructura_arbol_padre_id = $estructura_arbol_padre_id;
									$estructuraarbol->clase_original_id = 0;
									$estructuraarbol->usuario_id = Yii::$app->user->id;
									$estructuraarbol->fecha_creacion = date('Y-m-d H:i:s');
									$estructuraarbol->activate = TRIM(utf8_decode($data['f150_ind_estado']));
									$estructuraarbol->id_arbol = 2;
									$estructuraarbol->id_estructura_arbol_clon = null;
									$estructuraarbol->temporal = 0;
									$estructuraarbol->id_estructura_activo = null;
									$estructuraarbol->orden_activo = null;
									$estructuraarbol->cant_parte = null;
									$estructuraarbol->ponderacion = null;
									$estructuraarbol->default_system = 0;
									$estructuraarbol->taxonomia = null;
									if(!$estructuraarbol->save()){
										// print_r('estructuraarbol '.$estructuraarbol->getErrors());
										Yii::error("No se pudo la taxomina de la bodega: " . print_r($estructuraarbol->getErrors(), true), "error", "application.controller.SuministrosController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la bodega '));
										exit;
									}

									// Actualizar clase_original_id
									EstructuraArbol::updateAll([
										'clase_original_id' => $estructuraarbol->id_estructura_arbol
									], 'id_estructura_arbol = '.$estructuraarbol->id_estructura_arbol);

									// echo "<pre>";print_r($estructuraarbol->id_estructura_arbol);
									if($estructuraarbol->activate == 1){
										// Actualizar taxonomia
										EstructuraArbol::updateAll([
											'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($estructuraarbol->id_estructura_arbol))),
											'clase_original_id' => $estructuraarbol->id_estructura_arbol
										], 'id_estructura_arbol = '.$estructuraarbol->id_estructura_arbol);
									}

									$bodega = new Bodega();
									$bodega->codigo = TRIM(utf8_decode($data['f150_id']));
									$bodega->nombre = mb_convert_encoding(($data['f150_descripcion']), 'UTF-8', 'auto').' - SIESA'; // TRIM(utf8_decode($data['f150_descripcion'])).' - SIESA';
									$bodega->descripcion = ((count($data['f150_notas']) > 0) ? $data['f150_notas'] : '');
									$bodega->id_estructura_arbol = $estructuraarbol->id_estructura_arbol;
									$bodega->id_arbol = 2;
									$bodega->id_empresa = Yii::$app->user->identity->id_empresa;
									$bodega->es_eje = 0;
									$bodega->ubicacion_bodega = 0;
									$bodega->cant_max_activos = 0;
									$bodega->tipo_pacha = null;
									$bodega->operacional = 0;
									$bodega->agrupador = null;
									$bodega->fecha_creacion = date('Y-m-d H:i:s');
									$bodega->usuario_id = Yii::$app->user->id;
									$bodega->activate = TRIM(utf8_decode($data['f150_ind_estado']));
									if(!$bodega->save()){
										// print_r('bodega '.$bodega->getErrors());
										Yii::error("No se pudo guardar la bodega: " . print_r($bodega->getErrors(), true), "error", "application.controller.SuministrosController");
										$transaction->rollback();
										foreach($bodega->getErrors() AS $data_errores){
											$array_errores_archivo[] = $data_errores[0];
										}
									}
								}
							}

							$count = count($array_errores_archivo ?? []);
							if($count > 0){
								$errores = '';
								foreach($array_errores_archivo AS $data_error){
									$errores.= '<li><label>'.$data_error.'</label></li>';
								}

								return json_encode(
									array(
										'success' => 0, 
										'msg' => '<label>La bodega con código <em>'.TRIM($data['f011_id']).'</em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}
					}else{
						if($resp){
							// echo "\n <pre>resp = ";print_r($resp);  die;
							$bodega_empresa_siesa = EstructuraArbol::findOne(['codigo'=> $resp['f010_nit']])->id_estructura_arbol;
							if(!$bodega_empresa_siesa){
								$estructuraarbolempresa = new EstructuraArbol();
								$estructuraarbolempresa->codigo = TRIM(utf8_decode($resp['f010_nit']));
								$estructuraarbolempresa->nombre = TRIM(utf8_decode($resp['f010_razon_social'])).' - SIESA';
								$estructuraarbolempresa->orden = 1;
								$estructuraarbolempresa->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
								$estructuraarbolempresa->estructura_arbol_padre_id = EstructuraArbol::findOne(['estructura_arbol_padre_id'=> 0, 'id_arbol' => 2])->id_estructura_arbol;
								$estructuraarbolempresa->clase_original_id = 0;
								$estructuraarbolempresa->usuario_id = Yii::$app->user->id;
								$estructuraarbolempresa->fecha_creacion = date('Y-m-d H:i:s');
								$estructuraarbolempresa->activate = 1;
								$estructuraarbolempresa->id_arbol = 2;
								$estructuraarbolempresa->id_estructura_arbol_clon = null;
								$estructuraarbolempresa->temporal = 0;
								$estructuraarbolempresa->id_estructura_activo = null;
								$estructuraarbolempresa->orden_activo = null;
								$estructuraarbolempresa->cant_parte = null;
								$estructuraarbolempresa->ponderacion = null;
								$estructuraarbolempresa->default_system = 0;
								$estructuraarbolempresa->taxonomia = null;
								if(!$estructuraarbolempresa->save()){
									// print_r('estructuraarbolempresa '.$estructuraarbolempresa->getErrors());
									Yii::error("No se pudo la taxomina de la bodega padre siesa: " . print_r($estructuraarbolempresa->getErrors(), true), "error", "application.controller.SuministrosController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la bodega emppres siesa'));
									exit;
								}

								// Actualizar taxonomia
								EstructuraArbol::updateAll([
									'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($estructuraarbolempresa->id_estructura_arbol))),
									'clase_original_id' => $estructuraarbolempresa->id_estructura_arbol
								], 'id_estructura_arbol = '.$estructuraarbolempresa->id_estructura_arbol);

								$estructura_arbol_padre_id = $estructuraarbolempresa->id_estructura_arbol;
							}else{
								$estructura_arbol_padre_id = $bodega_empresa_siesa;
							}

							$existe_bodega = EstructuraArbol::findOne(['codigo'=> $resp['f150_id']]);
							if($existe_bodega->id_estructura_arbol){
								// echo "\n Bodega existente = ".($resp['f150_id']);

								// Actualizar EstructuraArbol
								EstructuraArbol::updateAll([
									'nombre' => TRIM(utf8_decode($resp['f150_descripcion'])).' - SIESA',
									'activate' => TRIM(utf8_decode($resp['f150_ind_estado'])),
								], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);

								// // Actualizar clase_original_id
								Bodega::updateAll([
									'nombre' =>  TRIM(utf8_decode($resp['f150_descripcion'])).' - SIESA',
									'activate' => TRIM(utf8_decode($resp['f150_ind_estado'])),
									'descripcion' =>((count($resp['f150_notas'] ?? []) > 0) ? $resp['f150_notas'] : ''),
								], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);
								

								// Actualizar taxonomia
								if($existe_bodega->activate == 1){
									EstructuraArbol::updateAll([
										'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($existe_bodega->id_estructura_arbol))),
									], 'id_estructura_arbol = '.$existe_bodega->id_estructura_arbol);
								}
							}else{
								// echo "\n Bodega no existente = ".($data['f150_id']);
								$estructuraarbol = new EstructuraArbol();
								$estructuraarbol->codigo = TRIM(utf8_decode($resp['f150_id']));
								$estructuraarbol->nombre = TRIM(utf8_decode($resp['f150_descripcion'])).' - SIESA';
								$estructuraarbol->orden = 1;
								$estructuraarbol->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
								$estructuraarbol->estructura_arbol_padre_id = $estructura_arbol_padre_id;
								$estructuraarbol->clase_original_id = 0;
								$estructuraarbol->usuario_id = Yii::$app->user->id;
								$estructuraarbol->fecha_creacion = date('Y-m-d H:i:s');
								$estructuraarbol->activate = TRIM(utf8_decode($resp['f150_ind_estado']));
								$estructuraarbol->id_arbol = 2;
								$estructuraarbol->id_estructura_arbol_clon = null;
								$estructuraarbol->temporal = 0;
								$estructuraarbol->id_estructura_activo = null;
								$estructuraarbol->orden_activo = null;
								$estructuraarbol->cant_parte = null;
								$estructuraarbol->ponderacion = null;
								$estructuraarbol->default_system = 0;
								$estructuraarbol->taxonomia = null;
								if(!$estructuraarbol->save()){
									// print_r('estructuraarbol '.$estructuraarbol->getErrors());
									Yii::error("No se pudo la taxomina de la bodega: " . print_r($estructuraarbol->getErrors(), true), "error", "application.controller.SuministrosController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la bodega '));
									exit;
								}

								// Actualizar clase_original_id
								EstructuraArbol::updateAll([
									'clase_original_id' => $estructuraarbol->id_estructura_arbol
								], 'id_estructura_arbol = '.$estructuraarbol->id_estructura_arbol);

								// echo "<pre>";print_r($estructuraarbol->id_estructura_arbol);
								if($estructuraarbol->activate == 1){
									// Actualizar taxonomia
									EstructuraArbol::updateAll([
										'taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($estructuraarbol->id_estructura_arbol))),
										'clase_original_id' => $estructuraarbol->id_estructura_arbol
									], 'id_estructura_arbol = '.$estructuraarbol->id_estructura_arbol);
								}

								$bodega = new Bodega();
								$bodega->codigo = TRIM(utf8_decode($resp['f150_id']));
								$bodega->nombre = TRIM(utf8_decode($resp['f150_descripcion'])).' - SIESA';
								$bodega->descripcion = ((count($resp['f150_notas'] ?? []) > 0) ? $resp['f150_notas'] : '');
								$bodega->id_estructura_arbol = $estructuraarbol->id_estructura_arbol;
								$bodega->id_arbol = 2;
								$bodega->id_empresa = Yii::$app->user->identity->id_empresa;
								$bodega->es_eje = 0;
								$bodega->ubicacion_bodega = 0;
								$bodega->cant_max_activos = 0;
								$bodega->tipo_pacha = null;
								$bodega->operacional = 0;
								$bodega->agrupador = null;
								$bodega->fecha_creacion = date('Y-m-d H:i:s');
								$bodega->usuario_id = Yii::$app->user->id;
								$bodega->activate = TRIM(utf8_decode($resp['f150_ind_estado']));
								if(!$bodega->save()){
									// print_r('bodega '.$bodega->getErrors());
									Yii::error("No se pudo guardar la bodega: " . print_r($bodega->getErrors(), true), "error", "application.controller.SuministrosController");
									$transaction->rollback();
									foreach($bodega->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0];
									}
								}
							}

							$count = count($array_errores_archivo ?? []);
							if($count > 0){
								$errores = '';
								foreach($array_errores_archivo AS $data_error){
									$errores.= '<li><label>'.$data_error.'</label></li>';
								}

								return json_encode(
									array(
										'success' => 0, 
										'msg' => '<label>La bodega con código <em><u>'.TRIM($resp['f011_id']).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>La bodega con código <em class = "text-danger"><u>'. TRIM(Yii::$app->request->post('codigo_bodega')).'</u></em> no fue encontrado.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_bodega')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Las bodegas fueron importados correctamente.</label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>La bodega con código <em><u>'. TRIM(Yii::$app->request->post('codigo_bodega')).'</u></em> fue importado correctamente.</label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió código para importar la bodega</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.SuministrosController");
            $transaction->rollback();
        }
	}

    public function actionInformacioncostosotpnc(){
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

			// echo "<pre>";print_r(Yii::$app->request->post()); // die;
			if(Yii::$app->request->post()){
				$array_data_partes = [];$array_data_ot = [];$array_data_ot_tar = [];
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);die('fin');
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.VehiculoController");
						// return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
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
						$client = new \SoapClient(
							Yii::$app->params['consumo_ws_siesa']['Ip'], 
							array(
								'wsdl_cache' => 0
								, 'trace' => true
								, "exceptions" => true
								, 'cache_wsdl' => WSDL_CACHE_NONE
								, 'connection_timeout' => 5000
								, 'compression'   => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
							)
						);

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

						// Validar que tenga salidas de almacen
						$resp = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros_sa));
						$resp = json_decode(json_encode((array) simplexml_load_string($resp->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
						$fuente_datos = 'consumo_ws_siesa';
						// echo "<pre>$pvstrxmlParametros_sa => <br/>resp_sa = ";print_r($resp); // die;
					} catch (\Exception $sp) {
						// echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');
						Yii::error("Error Consulta salidas SIESA ".  $sp, "error", "application.controller.VehiculoController");
						// return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">Error consulta salidas en siesa</em></label>'));
						// exit();

						$resp = (new Consultas)->salidasDataImportadaSiesa(TRIM(Yii::$app->request->post('id_orden_trabajo')), null, $id_estado);
						$fuente_datos = '0';
					}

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
				return json_encode($array_data_ot_tar);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Formulario para busqueda requisicion producto
	** Se usa en empresa KEVS
	**/
    public function actionRequisicion_producto(){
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

			$clientes = Proveedor::find()
				->where("id_empresa=:id_empresa AND activate=:activate AND is_cliente=:is_cliente", [":is_cliente" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_clientes = [];
			foreach ($clientes AS $key => $value) {
				$array_clientes[$value->id_proveedor] = TRIM($value->codigo).' - '.TRIM($value->descripcion);
			}

			$this->actionCargarCodigos();
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];

            return $this->render('Busqueda_requisicion_productos', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'array_clientes' => $array_clientes,
                'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

	/**
	** Formulario lista las requisiones producto creadas
	** Se usa en requision de productos
	**/
    public function actionListarequisicionesproducto(){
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

			$this->actionCargarCodigos();
			$parametros = Yii::$app->request->queryParams;
			$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $this->cod_requisicion, 'uso' => 'PARTE']);
			// // echo "<pre>";print_r($TipoTransaccion->attributes);die;
			$documento_transaccion = ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion'], 'codigo' => $TipoTransaccion->attributes['codigo'], 'nombre_transaccion' => $TipoTransaccion->attributes['nombre']];
			$parametros['id_tipo_transaccion'] = $TipoTransaccion->attributes['id_tipo_transaccion'];

            if(Yii::$app->request->post())
                $_SESSION['param_busqueda_lista_requisiciones_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			$params = $_SESSION['param_busqueda_lista_requisiciones_'.Yii::$app->user->identity->id_usuario];

			foreach($params AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>params ";print_r($params);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listarequisicionesproducto', [
				'id_modulo' => $id_modulo['id_elemento'],
				'id_elemento_menu' => $respuesta['key'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista Pedidos',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
                'datos' => $params,
				// 'importaciondocumentos' => isset(Yii::$app->params['consumo_ws_siesa'])?$this->actionActualizarrequisiciones():null, // Actualizar salidas alamcen sistema financiero integrado

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionFormulariorequisicionproducto(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_requisicion, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_concepto_transaccion = [];
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					// Debe estar activo el concepto y se valida. Si es edicion viene un id_concepto por defecto por lo cual solo debe cargar esa opcion
					if($dataConcepto->activate == 1 &&
						$dataConcepto->conceptoTransaccion->activate == 1 &&
						($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
					){
						$array_concepto_transaccion[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = TRIM($dataConcepto->conceptoTransaccion->codigo).' - '.TRIM($dataConcepto->conceptoTransaccion->nombre);
					}
					
					$id_tipo_transaccion = $dataConcepto->id_tipo_transaccion;
				}
			}

			$data_tipo_transaccion = EstadoDocumentoTransaccionParte::find()
				->innerJoin('estado_documento_tipo_transaccion','estado_documento_transaccion_parte.id_estado_documento_transaccion_parte = estado_documento_tipo_transaccion.id_estado_documento AND estado_documento_tipo_transaccion.activate = 1 AND estado_documento_transaccion_parte.id_estado_documento_transaccion_parte <> 3')
				->where('estado_documento_tipo_transaccion.id_tipo_transaccion=:id_tipo_transaccion AND estado_documento_transaccion_parte.id_empresa=:id_empresa AND estado_documento_transaccion_parte.activate=:activate', [':id_tipo_transaccion' => $id_tipo_transaccion, ':id_empresa' => Yii::$app->user->identity->id_empresa, ':activate' => 1])
			->All();
			$array_estados_transaccion_tipo_transaccion = [];
			if($data_tipo_transaccion){
				foreach($data_tipo_transaccion AS $dataEstadoTrans){
					$array_estados_transaccion_tipo_transaccion[$dataEstadoTrans->id_estado_documento_transaccion_parte] = TRIM($dataEstadoTrans->codigo).' - '.TRIM($dataEstadoTrans->nombre);
				}
			}

			if(Yii::$app->request->get('id_detalle_transaccion_parte')){
				$data = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => Yii::$app->request->get('id_detalle_transaccion_parte')]);
				// echo "<pre>";print_r($data->contenidoTransaccionPartes);die;
				$dataproductos = [];
				foreach($data->contenidoTransaccionPartes AS $produc){
					if($produc->activate == 1){
						$partemarca = ParteMarca::findOne(['id_parte_marca' => $produc->parte_marca_id]);
						$dataproductos[] = [
							'parte_marca_id' => $produc->parte_marca_id,
							'parte' => $partemarca->parte->nombre.' - '.$partemarca->parte->referencia_inteligente.' - '.$partemarca->referencia_alterna,
							'cantidad_solicitada' => $produc->cantidad_solicitada,
							'precio_unitario' => $produc->precio_unitario,
							'valor_total_con_iva' => $produc->valor_total_con_iva,
						];
					}
				}

				$datos['data-documento'] = [
					'id_detalle_transaccion_parte' => Yii::$app->request->get('id_detalle_transaccion_parte'),
					'id_documento' => $data->codigo_doc,
					'fecha_requisicion' => $data->fecha_transaccion,
					'usuario_creador' => Yii::$app->user->identity->id_usuario.' - '.Yii::$app->user->identity->nombre,
					'id_concepto_transaccion' => $data->motivo_id,
					'id_cliente' => UbicacionCliente::findOne(['id_ubicacion_cliente' => $data->ubicacion_cliente_id])->id_cliente,
					'id_sucursal' => $data->sucursal_cliente_id,
					'id_ubicacion' => $data->ubicacion_cliente_id,
					'observacion' => $data->observacion_transaccion,
					'accion' => Yii::$app->request->get('accion'),
					'productos' => $dataproductos,
				];
			} else {
				$datos['data-documento'] = [
					'id_detalle_transaccion_parte' => null,
					'id_documento' => null,
					'fecha_requisicion' => date('Y-m-d'),
					'usuario_creador' => Yii::$app->user->identity->id_usuario.' - '.Yii::$app->user->identity->nombre,
					'id_concepto_transaccion' => null,
					'id_cliente' => null,
					'id_sucursal' => null,
					'id_ubicacion' => null,
					'observacion' => '',
					'accion' => Yii::$app->request->get('accion'),
				];
			}

			$clientes = Cliente::find()
				->where("id_empresa=:id_empresa AND activate=:activate", [":id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_clientes = [];
			foreach ($clientes AS $key => $value) {
				$array_clientes[$value->id_cliente] = TRIM($value->codigo).' - '.TRIM($value->descripcion);
			}

			$datos['concepto_transaccion'] = $array_concepto_transaccion;
			$datos['array_estados_transaccion_tipo_transaccion'] = $array_estados_transaccion_tipo_transaccion;
			// $datos['partes'] = $array_general_parte;
			$datos['clientes'] = $array_clientes;

			// echo "<pre>";print_r($datos);die;
            return $this->renderAjax('Formulariorequisicionproducto', [   
                'datos' => $datos,
                'permisos' => json_decode(base64_decode(Yii::$app->request->get('permisos')), true),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	function actionDatacliente(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>post ";print_r(Yii::$app->request->post());

			$array = [];
			$array_ubicaciones = [];
            $ubicaciones = UbicacionCliente::find()
				->where("id_cliente=:id_cliente AND activate=:activate", [":id_cliente" => Yii::$app->request->post('id_cliente'),":activate" => 1])
			->All();
            foreach ($ubicaciones as $key => $value) {
                $array_ubicaciones[$value->id_ubicacion_cliente] =  TRIM($value->nombre);
            }

			$array_sucursales = [];
            $sucursales = SucursalCliente::find()
				->where("id_cliente=:id_cliente AND activate=:activate", [":id_cliente" => Yii::$app->request->post('id_cliente'),":activate" => 1])
			->All();
            foreach ($sucursales as $key => $value) {
                $array_sucursales[$value->id_sucursal_cliente] =  TRIM($value->nombre);
            }

			$array = [
				'array_ubicaciones' => $array_ubicaciones,
				'array_sucursales' => $array_sucursales,
			];

			// echo "<pre>post ";print_r($array);
			return json_encode($array);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionGuardarinformacionreqproductos(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>post ";print_r(Yii::$app->request->post());die;
			// echo "<pre>";print_r(Yii::$app->user->identity);
			// echo "<pre>";print_r($_FILES);
			if (Yii::$app->request->isPost) {
				$transaction = Yii::$app->db->beginTransaction();
				$data_transaccion = json_decode(Yii::$app->request->post('array_data_requisicion'), true);
				// echo "<pre>data_transaccion : "; print_r($data_transaccion);

				$fecha_creacion = date('Y-m-d H:i:s');
				$id_tipo_transaccion = ConceptoTransaccionTipoTransaccion::findOne(['id_concepto_transaccion' => $data_transaccion['id_concepto_transaccion'], 'activate' => 1])->id_tipo_transaccion;

				if(Yii::$app->request->post('accion') == 'edit'){
					$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => Yii::$app->request->post('id_detalle_transaccion_parte')]);

					ContenidoTransaccionParte::updateAll(['activate' => 0], 'id_detalle_transaccion_parte = '.Yii::$app->request->post('id_detalle_transaccion_parte'));
				} else {
					$DetalleTransaccionParte = new DetalleTransaccionParte();
					$DetalleTransaccionParte->fecha_creacion = $fecha_creacion;
					$DetalleTransaccionParte->usuario_id = Yii::$app->user->id;
				}

				// Data basica requisicion
				$DetalleTransaccionParte->consecutivo_alterno = null;
				$DetalleTransaccionParte->activo_id = null;
				$DetalleTransaccionParte->prioridad_id = null;
				$DetalleTransaccionParte->id_tipo_transaccion = $id_tipo_transaccion;
				$DetalleTransaccionParte->fecha_transaccion = date('Y-m-d H:i:s');
				$DetalleTransaccionParte->motivo_id = $data_transaccion['id_concepto_transaccion'];
				$DetalleTransaccionParte->fecha_requerido = null;
				$DetalleTransaccionParte->orden_trabajo_id = null;
				$DetalleTransaccionParte->responsable_id = (string)Yii::$app->user->identity->empleado_id;
				$DetalleTransaccionParte->proveedor_id = null;
				$DetalleTransaccionParte->ubicacion_cliente_id = $data_transaccion['id_ubicacion'];
				$DetalleTransaccionParte->sucursal_cliente_id = $data_transaccion['id_sucursal'];
				$DetalleTransaccionParte->empresa_transportadora = null;
				$DetalleTransaccionParte->placa_vehiculo_transporta = null;
				$DetalleTransaccionParte->num_interno_vehiculo_transporta = null;
				$DetalleTransaccionParte->conductor_transportador = null;
				$DetalleTransaccionParte->id_estado_documento_transaccion = $data_transaccion['id_estado_documento_transaccion_parte'];
				$DetalleTransaccionParte->usuario_recibe_id = null;
				$DetalleTransaccionParte->usuario_revisa_aprueba_id = null;
				$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = null;
				$DetalleTransaccionParte->observacion_transaccion = Yii::$app->request->post('observaciones');
				$DetalleTransaccionParte->activate = 1;
				if(!$DetalleTransaccionParte->save()){
					Yii::error("No se pudo crear el DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion '.$id_tipo_transaccion.'</label>'));exit;
				}

				if(Yii::$app->request->post('accion') == 'edit'){
					$msg = '<label>Se editó la transacción <em><u>'.$DetalleTransaccionParte->codigo_doc.'</u></em> correctamente.</label>';
				}else{
					// Actualizar codigo transacción
					$cons = DetalleTransaccionParte::find()
						->select('codigo_doc')
						->where("id_tipo_transaccion=:id_tipo_transaccion AND motivo_id=:motivo_id AND codigo_doc IS NOT NULL", [':id_tipo_transaccion' => $id_tipo_transaccion, ':motivo_id' => $data_transaccion['id_concepto_transaccion']])
						->orderBy('id_detalle_transaccion_parte DESC')
						->limit(1)
					->One();

					$TipoTransaccion = TipoTransaccion::findOne(['id_tipo_transaccion' => $id_tipo_transaccion]);
					$ConceptoTransaccion = ConceptoTransaccion::findOne([$data_transaccion['id_concepto_transaccion']]);

					// Se hace este proceso si ya existen documento y se cambian codigo de los conceptos y transacciones
					$ultimo_codigo = $cons->attributes['codigo_doc'];
					$codigo_concepto = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-';
					$pos = strpos($ultimo_codigo, $codigo_concepto);
					if ($pos !== false) {
						$siguiente = str_replace($codigo_concepto, '', $ultimo_codigo) + 1;
					}else{
						$siguiente = 1;
					}

					$cod_transaccion = $TipoTransaccion->attributes['codigo'].'-'.$ConceptoTransaccion->attributes['codigo'].'-'.$siguiente;
					DetalleTransaccionParte::updateAll(['codigo_doc' => $cod_transaccion], 'id_detalle_transaccion_parte = '.$DetalleTransaccionParte->id_detalle_transaccion_parte);

					$msg = '<label>Se creó la transacción correctamente. <br><em>El código asignado es <u>'.$cod_transaccion.'</u></em></label>';
				}

				// Insertar data productos requisicion
				$data_general_productos = json_decode(Yii::$app->request->post('array_data_general_productos'), true);
				// echo "<pre>data_general_productos : "; print_r($data_general_productos);
				foreach($data_general_productos AS $dataproduc){
					// echo "<pre>dataproduc : "; print_r($dataproduc); // die;

					$partemarca = ParteMarca::findOne(['id_parte_marca'=> str_replace('PM-', '', $dataproduc['Producto']),'activate'=> 1]);
					// echo "<pre>parte : "; print_r($partemarca->parte);
					$id_calidad_parte = null;
					foreach($partemarca->parteMarcaRelacionTmaestras AS $data1){
						if($data1->activate == 1){
							$id_calidad_parte = $data1->id_calidad_repuesto;
						}
					}

					// Validar que documento a guardar sea ROT
					$valores = [
						'identificador' => str_replace('PM-', '', $dataproduc['Producto']),
						'cantidad_requerida' => $dataproduc['Cantidad Solicitada'],
						'unidad_medida_garantia' => $partemarca->unidad_medida_garantia,
						'valor_garantia' => $partemarca->valor_garantia,
						'fecha_entrega' => null,
						'lugar_entrega' => null,
						'descuento' => 0,
						'cantidad_pendiente' => 0,
						'fecha_entrega_pendiente' => null,
						'nro_orden_compra' => null,
						'id_calidad_parte' => $id_calidad_parte,
						'fecha_caducidad' => null,
						'lugar_procedencia' => null,
						'producto_conforme' => null,
						'cantidad_ingresada' => null,
						'lote' => null,
						'bodega' => null,
						'cantidad_inventario_actual' => 0,
						'precio_unitario' => str_replace(',', '', $dataproduc['Precio Más Iva']),
						'valor_total_con_iva' => $dataproduc['Cantidad Solicitada'] * str_replace(',', '', $dataproduc['Precio Más Iva']),
						'fecha_fin_garantia' => null,
						'id_centro_costo' => null,
					];
					// echo "<pre>valores : "; print_r($valores); // die;
					if(Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'] == $id_tipo_transaccion){
						$resp = $this->actionReglasdocumentoROT($valores, null, 'requisiciones');
						if($resp['success'] == 0){
							return json_encode($resp);exit;
						}
					}
					
					$ContenidoTransaccionParte = new ContenidoTransaccionParte();
					$ContenidoTransaccionParte->id_detalle_transaccion_parte = $DetalleTransaccionParte->id_detalle_transaccion_parte;
					$ContenidoTransaccionParte->parte_marca_id = $valores['identificador'];
					$ContenidoTransaccionParte->cantidad = $valores['cantidad_requerida'];
					$ContenidoTransaccionParte->id_tipo_transaccion = $id_tipo_transaccion;
					$ContenidoTransaccionParte->unidad_medida_garantia_id = $valores['unidad_medida_garantia'];
					$ContenidoTransaccionParte->valor_garantia = $valores['valor_garantia'];
					$ContenidoTransaccionParte->fecha_entrega = $valores['fecha_entrega']?$valores['fecha_entrega']:'';
					$ContenidoTransaccionParte->ubicacion_entrega_id = $valores['lugar_entrega'];
					$ContenidoTransaccionParte->precio_unitario = str_replace(',', '', $dataproduc['Precio Más Iva']);
					$ContenidoTransaccionParte->descuento = $valores['descuento'];
					$ContenidoTransaccionParte->cantidad_pendiente = $valores['cantidad_pendiente'];
					$ContenidoTransaccionParte->fecha_entrega_pendiente = $valores['fecha_entrega_pendiente'];
					$ContenidoTransaccionParte->nro_orden_compra = $valores['nro_orden_compra'];
					$ContenidoTransaccionParte->id_calidad_parte = $valores['id_calidad_parte'];
					$ContenidoTransaccionParte->fecha_caducidad = $valores['fecha_caducidad'];
					$ContenidoTransaccionParte->ubicacion_procedencia_id = $valores['lugar_procedencia'];
					$ContenidoTransaccionParte->producto_conforme = $valores['producto_conforme'];
					$ContenidoTransaccionParte->cantidad_ingresada = $valores['cantidad_ingresada'];
					$ContenidoTransaccionParte->lote = $valores['lote'];
					$ContenidoTransaccionParte->cantidad_solicitada = $dataproduc['Cantidad Solicitada'];
					$ContenidoTransaccionParte->bodega_id = $valores['bodega'];
					$ContenidoTransaccionParte->ubicacion_id = null;
					$ContenidoTransaccionParte->id_centro_costo = $valores['id_centro_costo'];
					$ContenidoTransaccionParte->cantidad_inventario_actual = $valores['cantidad_inventario_actual']; // Consulta cantidad inventario de parte
					$ContenidoTransaccionParte->valor_total_con_iva = $valores['valor_total_con_iva'];
					$ContenidoTransaccionParte->fecha_fin_garantia = $valores['fecha_fin_garantia'];
					$ContenidoTransaccionParte->fecha_creacion = $fecha_creacion;
					$ContenidoTransaccionParte->usuario_id = Yii::$app->user->id;
					$ContenidoTransaccionParte->activate = 1;
					if(!$ContenidoTransaccionParte->save()){
						Yii::error("No se pudo crear ContenidoTransaccionParte: " . print_r($ContenidoTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transacción '.$id_tipo_transaccion.'</label>'));exit;
					}
				}

				// echo "<pre>";print_r($_FILES);
				foreach($_FILES AS $id_archivo => $archivo){
					$nombre_archivo = $DetalleTransaccionParte->id_detalle_transaccion_parte.'_'.$id_archivo.'.'.pathinfo($archivo['name'], PATHINFO_EXTENSION);
					$model_soporte = new SoporteDetalleTransaccionParte();
					$model_soporte->nombre = UploadedFile::getInstanceByName($id_archivo);
					$model_soporte->nombre->saveAs('uploads/transaccion_partes/'.$nombre_archivo);
					$model_soporte->nombre = $nombre_archivo;
					$model_soporte->id_detalle_transaccion_parte = $DetalleTransaccionParte->id_detalle_transaccion_parte;
					$model_soporte->usuario_id = Yii::$app->user->id;
					$model_soporte->fecha_creacion = $fecha_creacion;
					$model_soporte->activate = 1;
					if(!$model_soporte->save()){
						Yii::error("No se pudo guardar: " . print_r($model_soporte->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el soporte'));
						exit;
					}
				}

				$transaction->commit();

				return json_encode([
					'success' => 1,
					'msg' => $msg
				]);
			}

			return json_encode([
				'success' => 0,
				'msg' => "<label>No se envió Información para crear la requisición.</label>"
			]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
}