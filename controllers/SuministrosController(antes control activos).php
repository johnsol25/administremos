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
use app\models\Proveedor;

use app\models\Parte;
use app\models\ParteSearch;
use app\models\ParteMarca;
use app\models\Tarea;
use app\models\TareaParteMarca;
use app\models\OrdenTrabajoEstado;
use app\models\OrdenTrabajoParte;

use app\models\ParteParteAtributo;
use app\models\Inventario;

use app\models\TipoTransaccion;
use app\models\ConceptoTransaccion;
use app\models\ConceptoTransaccionTipoTransaccion;
use app\models\DetalleTransaccionParte;
use app\models\DetalleTransaccionParteSearch;
use app\models\ContenidoTransaccionParte;

use app\models\Empleado;
use app\models\Activo;
use app\models\Prioridad;
use app\models\CalidadRepuesto;


use app\models\EstructuraArbol;
use app\models\Bodega;
use app\models\Ubicacion;
use app\models\CuentaContable;
use app\models\SistemaMedida;
use app\models\TareaPolitica;



class SuministrosController extends Controller
{
	private $cod_requisicion;
	private $cod_cotizacion;
	private $cod_ordencompra;
	private $cod_remision;
	private $cod_factura;
	private $cod_entradaalmacen;
	private $cod_listasuministro;
	private $cod_salidaalmacen;
	private $estado_elaboracion = 4;
	private $estado_aprobada = 1;

	public $array_empleados = [];
	private $array_parte = [];
	private $array_activos = [];
	private $array_proveedor = [];
	private $array_data_proveedor = [];
	private $array_bodega = [];
	private $array_ubicacion = [];
	private $array_prioridad = [];

	/**
    * Cargar codigos documentos
    */
    public function actionCargarCodigos(){
		$data_tipo_conceptos = TipoTransaccion::find()
			->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
		->All();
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
				case 15:
					$this->cod_listasuministro = $data->codigo;
					break;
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
        // echo "id_elemento ".$id_elemento.' '."id_modulo ".$id_modulo;
        // echo "<pre>";print_r(Yii::$app->user->identity->menu[$id_elemento]);die;
        if(!isset(Yii::$app->user->identity->menu[$id_elemento])){
            return false;
        }
        $array = Yii::$app->user->identity->menu[$id_elemento];
        $keys = array();
        foreach ($array['opciones'] as $key => $cur_value) {
            if($key == $id_modulo){
                $permisos = $array['opciones'][$key]['permisos'];
            }
            if(count($cur_value['opciones']) >0 ){
                foreach ($cur_value['opciones'] as $key1 => $value) {
                    if($key1 == $id_modulo){
                        $permisos = $cur_value['opciones'][$key1]['permisos'];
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
					'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
				]);
			}

			$model = new EstadoDocumentoTipoTransaccion();

			$array_asociaciones_tipo = [];
			$array_asociaciones_estado = [];
			$array_tipo = [];
			$array_estado_documento = [];
			$data_estados_documento = [];

			foreach(Yii::$app->params['estado_documento_transaccion_parte'] AS $key => $name){
				$data_estados_documento[$key] = [
					'id_estado' => $key,
					'nombre' => $name,
				];
				$array_estado_documento[$key] = $name;
			}

            $searchModelTipo = new TipoTransaccionSearch();
            $searchModelTipo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderTipo = $searchModelTipo->search(Yii::$app->request->queryParams);
            return $this->render('asociacion_transaccion_estados', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Asociar estados a tipos de documento',
                'searchModelTipo' => $searchModelTipo,
                'dataProviderTipo' => $dataProviderTipo,
                'array_asociaciones_tipo' => $array_asociaciones_tipo,				
				'array_tipo' => $array_tipo,

				'data_estados_documento' => $data_estados_documento,
                'array_estado' => $array_estado_documento,
                'array_asociaciones_estado' => $array_asociaciones_estado,
                'permisos' => $permisos,
				// // 'id_formulario' => $respuesta['key'],
				// // 'controller' => Yii::$app->controller->id, 
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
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
							echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la asociacion realizada '));exit;
						}	
					}
				}

				$msg = '<label>Asociación creada correctamente</label>';
	die('--');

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

            return $this->render('Busqueda_inventario', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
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

			// Lista Bodegas
            $EstructuraArbol = EstructuraArbol::find()
                ->andWhere(['activate' => 1, 'id_arbol' => 2])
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
				$cantidad_columnas_validas = 8;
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
					$valores = explode('-', $data[3]);
					if(strlen($valores[0]) <> 4 || count($valores) <> 3 || !checkdate($valores[1], $valores[2], $valores[0])){
						$array_errores_archivo[] = "VERIFIQUE LA FECHA CADUCIDAD <em class = 'text-danger'><u>".$data[3]."</u></em> ÉSTA DEBE TENER EL FORMATO YYYY-MM-DD Y DEBE SER VÁLIDA.";
					}

					if(!is_numeric($data[6])){
						$array_errores_archivo[] = "EL VALOR DE EXISTENCIA <em class = 'text-danger'><u>".$data[6]."</u></em> DEBE SER UN NÚMERO";
					}else{
						if($data[6]<0){
							$array_errores_archivo[] = "EL VALOR DE EXISTENCIA <em class = 'text-danger'><u>".$data[6]."</u></em> DEBE SER MAYOR QUE CERO";
						}
					}

					if(!is_numeric($data[7])){
						$array_errores_archivo[] = "EL COSTO SIN IVA <em class = 'text-danger'><u>".$data[7]."</u></em> DEBE SER UN NÚMERO";
					}else{
						if($data[7]<0){
							$array_errores_archivo[] = "EL COSTO SIN IVA <em class = 'text-danger'><u>".$data[7]."</u></em> DEBE SER MAYOR QUE CERO";
						}
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				if(count($array_errores_archivo) > 0){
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

					$Inventario = Inventario::find()
						->select('precio_con_iva')
						->andWhere(['=', 'id_parte_marca', $Partes->attributes['id_parte_marca']])
					->All();
					$array_costos[] = str_replace(',', '', $data[7]);
					foreach($Inventario AS $data){
						$array_costos[] = $data->precio_con_iva;
					}

					$costo_promedio = array_sum($array_costos) / count($array_costos);

					$Iva = ParteParteAtributo::find()
						->innerJoin('parte_atributo', "parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_parte_atributo.activate = 1")
						->where("parte_atributo.codigo=:codigo", [":codigo" => 'IVA'])
						->andWhere(['=', 'parte_parte_atributo.id_parte_marca', $Partes->attributes['id_parte_marca']])					
						->andWhere(['=', 'parte_atributo.id_empresa', Yii::$app->user->identity->id_empresa])
						->andWhere(['=', 'parte_atributo.activate', 1])
					->One();

					$Bodega = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[4]])
					->One();

					$Ubicacion = Bodega::find()
						->where("codigo=:codigo", [":codigo" => $data[5]])
					->One();

					$Inventario = new Inventario;
					$Inventario->id_parte_marca = $Partes->attributes['id_parte_marca'];
					$Inventario->fecha_caducidad = $data[3];
					$Inventario->id_bodega = $Bodega->attributes['id_bodega'];
					$Inventario->id_ubicacion = $Ubicacion->attributes['id_bodega'];
					$Inventario->costo_promedio = $costo_promedio?$costo_promedio:0;
					$Inventario->iva = $Iva->attributes['valor']?$Iva->attributes['valor']:0;
					$Inventario->precio_con_iva = $data[7];
					$Inventario->cantidad_inventario = $data[6];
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

            // if(Yii::$app->request->post())
                // $_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] = Yii::$app->request->post();

			// foreach($_SESSION['param_busqueda_inventario_partes_'.Yii::$app->user->identity->id_usuario] AS $key => $value){
			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['ParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new ParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listapartes', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista partes',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'array_bodega' => $array_bodega,
				'array_ubicacion' => $array_ubicacion,
            ]);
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
				
				foreach(Yii::$app->request->post('informacion') AS $id_campo => $datos){
					if(is_array($datos)){
						// validar que la parte tenga por lo menos una extension osea tenga una parte marca
						if(strpos(base64_decode($id_campo), 'partemarca-') === false){
							return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la existencia.<br/> Error en la creación de la parte</label>'));                
							exit;
						}
						
						foreach($datos AS $campo => $valor){
							if(!$valor || (is_numeric($valor) && $valor < 1)){
								// Yii::error("Información no válida en campo: " . print_r($campo, true), "error", "application.controller.SuministrosController");
								return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la existencia.<br/> Información digitada no es válida</label>'));                
								exit;
							}
						}
					}else{
						if(!$datos || (is_numeric($datos) && $datos < 1)){
							// Yii::error("Información no válida en campo: " . print_r($id_campo, true), "error", "application.controller.SuministrosController");
							return json_encode(array('success' => 0, 'msg' => '<label>no se pudo actualizar la existencia.<br/> Información digitada no es válida</label>'));                
							exit;
						}
					}
				}

				foreach(Yii::$app->request->post('informacion') AS $id_campo => $datos){
					if(is_array($datos)){
						// Inactivar las actualizaciones actuales de la parte
						Inventario::updateAll(['activate' => 0], 'id_parte_marca = '.str_replace('partemarca-', '', base64_decode($datos['id'])));

						$Inventario = Inventario::find()
							->select('precio_con_iva')
							->andWhere(['=', 'id_parte_marca', str_replace('partemarca-', '', base64_decode($datos['id']))])
						->All();
						$array_costos[] = str_replace(',', '', $datos['costo_con_iva-'.$datos['id']]);
						foreach($Inventario AS $data){
							$array_costos[] = $data->precio_con_iva;
						}
						$costo_promedio = array_sum($array_costos) / count($array_costos);

						$Iva = ParteParteAtributo::find()
							->innerJoin('parte_atributo', "parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo AND parte_parte_atributo.activate = 1")
							->where("parte_atributo.codigo=:codigo", [":codigo" => 'IVA'])
							->andWhere(['=', 'parte_parte_atributo.id_parte_marca', str_replace('partemarca-', '', base64_decode($datos['id']))])
							->andWhere(['=', 'parte_atributo.id_empresa', Yii::$app->user->identity->id_empresa])
							->andWhere(['=', 'parte_atributo.activate', 1])
						->One();

						// Crear nueva actualización de la parte
						$Inventario = new Inventario;
						$Inventario->fecha_transaccion = Yii::$app->request->post('informacion')['fecha_transaccion'];
						$Inventario->consecutivo_alterno = Yii::$app->request->post('informacion')['consecutivo_alterno'];
						$Inventario->id_parte_marca = str_replace('partemarca-', '', base64_decode($datos['id']));
						$Inventario->fecha_caducidad = $datos['fecha_caducidad-'.$datos['id']];
						$Inventario->id_bodega = $datos['bodega-'.$datos['id']];
						$Inventario->id_ubicacion = $datos['ubicacion-'.$datos['id']]?$datos['ubicacion-'.$datos['id']]:null;
						$Inventario->costo_promedio = $costo_promedio?$costo_promedio:str_replace(',', '', $datos['costo_con_iva-'.$datos['id']]);
						$Inventario->iva = $Iva->attributes['valor']?$Iva->attributes['valor']:0;
						$Inventario->precio_con_iva = str_replace(',', '', $datos['costo_con_iva-'.$datos['id']]);
						$Inventario->cantidad_inventario = str_replace(',', '', $datos['valor_inventario-'.$datos['id']]);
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
            ]
            );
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

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros[$key] = $value;
			}
			// echo "<pre>";print_r(Yii::$app->request->post());die;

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
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos),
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

			foreach(Yii::$app->request->post() AS $key => $value){
				if($value)
					$parametros['DetalleTransaccionParteSearch'][$key] = $value;
			}
			// echo "<pre>";print_r($parametros);die;

			$searchModel = new DetalleTransaccionParteSearch();
			$dataProvider = $searchModel->search($parametros);
            return $this->render('Listasalidasalmacen', [
				'id_modulo' => $id_modulo['id_elemento'],
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Lista salida almacén',
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider,
				'permisos' => $permisos,
				'documento_transaccion' => $documento_transaccion,
				'items' => (new Consultas)->lista_ordenes_trabajo_planeacion($parametros_busqueda=null, $permisos),
				'importaciondocumentos' => isset(Yii::$app->params['consumo_ws_siesa'])?$this->actionActualizarsalidasAlmacen():null, // Actualizar salidas alamcen sistema financiero integrado
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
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

			// Si se envia id_orden_trabajo desde modulo planeacion ot
            if (Yii::$app->request->post('id_orden_trabajo')) {
                // print_r(Yii::$app->request->post());  die;

				$array_data_transaccion['accion'] = Yii::$app->request->post('accion');

				// Validar estado orden de trabajo, Debe estar en estado planeacion o ejecucion
				$ot = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => Yii::$app->request->post('id_orden_trabajo'), 'activate' => 1]);
				if($ot->attributes['id_estado'] <> Yii::$app->params['estado_planeacion'] && $ot->attributes['id_estado'] <> Yii::$app->params['ejecucion']){
					echo json_encode(array('success' => 0, 'msg' => '<label>La orden de trabajo debe estar planeado.</label>'));exit;
				}

                $Tareas = Tarea::find()
					->innerJoin ('tarea_estado','tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> '.Yii::$app->params['estado_abierto'])
                    ->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => Yii::$app->request->post('id_orden_trabajo')])
                ->All();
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
                    ];

                    $partesTarea = TareaParteMarca::find()
                        ->where("id_tarea=:id_tarea AND activate=:activate AND aprobado=:aprobado", [":id_tarea" => $dataTareas->id_tarea, ':aprobado' => 1, ':activate' => 1])
						// ->andWhere(['IN', 'id_parte_marca', Yii::$app->request->post('ids_partes')])
                    ->All();
                    foreach($partesTarea AS $dataPartesTarea){
                        if(Yii::$app->request->post('proceso') == 'planeacion'){
                            $cantidad = $dataPartesTarea->cantidad_planeacion;
                        }

						// Verificar que la parte no tenga salidas de almacen
						$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'], 'orden_trabajo_id' => $data->id_orden_trabajo, 'activate' => 1]);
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
							$data_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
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
								'centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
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

					// Verificar que la parte no tenga salidas de almacen
					$DetalleTransaccionParte = DetalleTransaccionParte::findOne(['id_tipo_transaccion' => Yii::$app->params['id_tipo_transaccion_salida_almacen'], 'orden_trabajo_id' => $data->id_orden_trabajo, 'activate' => 1]);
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
							// $cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
							// $cantidad_inventario = $cantidad_inventario[$dataPartesTarea->id_parte_marca]['cantidad_inventario'];

							
							// Consulta cantidad inventario
							$data_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
							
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
								// $cantidad_inventario = (new Consultas)->inventarioInfomante($dataPartesTarea->parte->id_parte);
								// $cantidad_inventario = $cantidad_inventario[$dataPartesTarea->parte->id_parte]['cantidad_inventario'];

								
								// Consulta cantidad inventario
								$data_inventario = (new Consultas)->inventarioInfomante($dataPartesTarea->parte->id_parte);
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

						$array_data_transaccion['ContenidoTransaccionParte'][count($array_data_transaccion['ContenidoTransaccionParte'])] = [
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
							'centro_costo' => $centro_costo->codigo.' - '.$centro_costo->nombre,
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

					$array_data_transaccion['DetalleTransaccionParte'] = [
						'consecutivo' => $DetalleTransaccionParte->attributes['codigo_doc'],
						'fecha_transaccion' => $DetalleTransaccionParte->attributes['fecha_transaccion'],
						'consecutivo_alterno' => $DetalleTransaccionParte->attributes['consecutivo_alterno'],
						'motivo_salida' => $DetalleTransaccionParte->attributes['motivo_id'],
						'nro_ot' => $DetalleTransaccionParte->attributes['orden_trabajo_id'],
						'prioridad_id' => $DetalleTransaccionParte->attributes['prioridad_id'],
						'proveedor_id' => $DetalleTransaccionParte->attributes['proveedor_id'],
						'descripcion_proveedor' => $array_data_proveedor[$DetalleTransaccionParte->attributes['proveedor_id']]['descripcion'],
						'nit_proveedor' => $array_data_proveedor[$DetalleTransaccionParte->attributes['proveedor_id']]['nit'],
						'ciudad_proveedor' => $array_data_proveedor[$DetalleTransaccionParte->attributes['proveedor_id']]['ciudad'],
						'telefono_proveedor' => $array_data_proveedor[$DetalleTransaccionParte->attributes['proveedor_id']]['telefono'],
						'direccion_proveedor' => $array_data_proveedor[$DetalleTransaccionParte->attributes['proveedor_id']]['direccion'],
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
					];

					$pos = 0;
					foreach($DetalleTransaccionParte->contenidoTransaccionPartes AS $dataConTra){
						if($dataConTra->activate == 1){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataConTra->attributes['parte_marca_id']]);

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
							
							// Consulta centro de costo del activo involucrado
							$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataConTra->attributes['id_centro_costo'], 'activate' => 1]);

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
								'nro_orden_compra' =>$dataConTra->attributes['nro_orden_compra'],
								'activo_id' => $dataConTra->attributes['activo_id'],
								'id_calidad_parte' => $dataConTra->attributes['id_calidad_parte'],
								'unidad_medida_garantia' => $dataConTra->attributes['unidad_medida_garantia_id'],
								'valor_garantia' => $dataConTra->attributes['valor_garantia'],
								'fecha_caducidad' => date_format(date_create($dataConTra->attributes['fecha_caducidad']), 'Y-m-d'),
								'fecha_fin_garantia' => date_format(date_create($dataConTra->attributes['fecha_fin_garantia']), 'Y-m-d'),
								'lugar_procedencia' => $dataConTra->attributes['ubicacion_procedencia_id'],
								'lugar_entrega' => $dataConTra->attributes['ubicacion_entrega_id'],
								'producto_conforme' => $dataConTra->attributes['producto_conforme'],
								'cantidad' => $dataConTra->attributes['cantidad'],
								'cantidad_solicitada' => $dataConTra->attributes['cantidad_solicitada'],
								'cantidad_ingresada' => $dataConTra->attributes['cantidad_ingresada'],
								'cantidad_inventario' => $cantidad_inventario[$dataConTra->attributes['parte_marca_id']]['cantidad_inventario'], // Consulta cantidad inventario de parte 
								'cantidad_pendiente' => $dataConTra->attributes['cantidad_pendiente'],
								'lote' => $dataConTra->attributes['lote'],
								'bodega' => $dataConTra->attributes['bodega_id'],
								'ubicacion' => $dataConTra->attributes['ubicacion_id'],
								'precio_unitario_promedio' => $dataConTra->attributes['precio_unitario_promedio'],
								'valor_total_con_iva' => $dataConTra->attributes['valor_total_con_iva'],
								'cod_marcado_fisico' => $dataConTra->attributes['cod_marcado_fisico'],
								'descuento' => $dataConTra->attributes['descuento'],
								'valor_unitario' => $dataConTra->attributes['precio_unitario'],
								'fecha_entrega_pendiente' => date_format(date_create($dataConTra->attributes['fecha_entrega_pendiente']), 'Y-m-d'),
								'fecha_entrega' => date_format(date_create($dataConTra->attributes['fecha_entrega']), 'Y-m-d'),
							];

							// Cantidad parte del documento padre asociado. Cuando es una requisición con entra a esta condicion porque no hay un documento precedente.
							if($DetalleTransaccionParte->attributes['detalle_transaccion_parte_padre_id']){
								$CantPadre = DetalleTransaccionParte::findOne(['id_detalle_transaccion_parte' => $DetalleTransaccionParte->attributes['detalle_transaccion_parte_padre_id']]);
								foreach($CantPadre->contenidoTransaccionPartes AS $dataContenido ){
									if($dataContenido->activate == 1){
										$cantidad = $dataContenido['cantidad'];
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

			$array_estado_documento_transaccion = []; 
			// Si se esta creando una documento
			if((Yii::$app->request->post('accion') == 'creacion' || !Yii::$app->request->post('accion')) || 
				!$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']
			){
				$array_estado_documento_transaccion[$this->estado_elaboracion] = [
					'value_opcion' => $this->estado_elaboracion,
					'texto_opcion' => Yii::$app->params['estado_documento_transaccion_parte'][$this->estado_elaboracion]
				];
			}else{
				// Estados documentos transaccion partes
				foreach (Yii::$app->params['estado_documento_transaccion_parte'] as $key => $value) {
					$array_estado_documento_transaccion[$key] = [
						'value_opcion' => $key,
						'texto_opcion' => $value
					];
				}
			}

			switch (Yii::$app->request->post('d')[0]['codigo']) {
				case $this->cod_requisicion:
					/*******************************REQUISICIÓN DE PRODUCTOS O SERVICIOS************************************/
					$data = $this->requisicion($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion);
					$array_campos = [];
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case $this->cod_cotizacion:
					/******************************************COTIZACIÓN***************************************************/
					$data = $array_campos[] = $this->cotizacion($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case  $this->cod_ordencompra:
					/*******************************************ORDEN COMPRA************************************************/
					$data = $array_campos[] = $this->ordencompra($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case $this->cod_remision:
					/*****************************************REMISIÓN MATERIALES*******************************************/
					$data = $array_campos[] = $this->remision($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case $this->cod_factura:
					/*********************************************FACTURA**************************************************/
					$data = $array_campos[] = $this->factura($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;

				case $this->cod_entradaalmacen:
					/*******************************************ENTRADA ALMACEN************************************************/
					$data = $array_campos[] = $this->entradaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case $this->cod_listasuministro:
					// /*******************************************LISTA SUMINISTROS************************************************/
					$data = $array_campos[] = $this->listasuministro($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_proveedor, $array_bodega, $array_ubicacion, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
					break;
				case $this->cod_salidaalmacen:
					/*******************************************SALIDA ALMACEN************************************************/
					$data = $array_campos[] = $this->salidaalmacen($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_bodega, $array_estado_documento_transaccion);
					foreach ($data as $key => $value) {
						$array_campos[$key] = $value;
					}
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
					if($DetalleTransaccionParte){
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
					'permisos' => $permisos,
					'rot' => $rot,
					'rot_existente' => $rot_existente,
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
	public function requisicion($array_data_transaccion, $array_activos, $array_parte, $array_prioridad, $array_estado_documento_transaccion){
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
					if($dataConcepto->activate == 1 &&
						($array_data_transaccion?($dataConcepto->id_concepto_transaccion == $array_data_transaccion['DetalleTransaccionParte']['motivo_salida']):(1==1))
					){
						$array_conceptos[$dataConcepto->conceptoTransaccion->id_concepto_transaccion] = [
							'value_opcion' => $dataConcepto->conceptoTransaccion->id_concepto_transaccion, 
							'texto_opcion' => $dataConcepto->conceptoTransaccion->nombre
						];
					}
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
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
                    'obligatorio_campo' => 1,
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
            $array_campos[$this->cod_requisicion] = $campos;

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
								'text_align' => 'left',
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
								'text_align' => 'left',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'centro_costo' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'centro_costo',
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
	public function cotizacion($array_data_transaccion, $array_activos, $array_empleados, $array_parte, $array_estado_documento_transaccion){
	   try {
		    $array_campos = [];
            $array_conceptos = [];
			$this->actionCargarCodigos();
			$data_tipo_transaccion = TipoTransaccion::find()
				->where("codigo=:codigo AND uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [":codigo" => $this->cod_cotizacion, ":uso" => "PARTE", ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			foreach($data_tipo_transaccion AS $dataTipo){
				foreach($dataTipo->conceptoTransaccionTipoTransaccions AS $dataConcepto){
					if($dataConcepto->activate == 1){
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
            $array_campos[$this->cod_cotizacion] = $campos;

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
								'text_align' => 'left',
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
								'text_align' => 'left',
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
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_entrega' => [
								'type' => 'date',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_entrega',
							],
							'lugar_entrega' => [
								'type' => 'select',
								'text_align' => 'left',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'valor_unitario' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_unitario',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],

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
					if($dataConcepto->activate == 1){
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
			->All();
			$array_documentos_asociados = [];
			foreach($lista_documentos_asociados AS $data){
				$array_documentos_asociados[$data->id_detalle_transaccion_parte] = [
					'value_opcion' => $data->id_detalle_transaccion_parte, 
					'texto_opcion' => $data->codigo_doc
				];
			}
			// echo "<pre>";print_r($array_documentos_asociados);die;
			// echo "<pre>";print_r($array_data_transaccion);die;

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
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
				],
            ];
            $array_campos[$this->cod_ordencompra] = $campos;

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
								'text_align' => 'left',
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
								'text_align' => 'left',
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
								'text_align' => 'left',
								'width' => '400px',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_entrega' => [
								'type' => 'date',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_entrega',
							],
							'lugar_entrega' => [
								'type' => 'select',
								'text_align' => 'left',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'valor_unitario' =>  [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_unitario',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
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
					if($dataConcepto->activate == 1){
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
					'texto_campo' => 'Items requisición',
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
								'text_align' => 'left',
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
								'text_align' => 'left',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'cantidad_pendiente' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_pendiente',
							],
							'fecha_entrega_pendiente' => [
								'type' => 'date',
								'text_align' => 'center',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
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
					if($dataConcepto->activate == 1){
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
					'texto_campo' => 'Items requisición',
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
								'text_align' => 'left',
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
								'text_align' => 'left',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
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
					if($dataConcepto->activate == 1){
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
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']:($array_data_transaccion['accion'] == 'ver')?$array_conceptos[$array_data_transaccion['DetalleTransaccionParte']['motivo_salida']]['texto_opcion']:null,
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
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?$array_data_transaccion['DetalleTransaccionParte']['proveedor_id']:($array_data_transaccion['accion'] == 'ver')?$array_proveedor[$array_data_transaccion['DetalleTransaccionParte']['proveedor_id']]['texto_opcion']:null,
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
					'tipo_campo_campo' => ($array_data_transaccion['accion'] == 'ver')?'label':'select',
					'obligatorio_campo' => 0,
					'documento_asociado' => $this->cod_factura,
					'valor_campo' => ($array_data_transaccion['accion'] == 'editar')?($array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']):(($array_data_transaccion['accion'] == 'ver')?$array_documentos_asociados[$array_data_transaccion['DetalleTransaccionParte']['detalle_transaccion_parte_padre_id']]['texto_opcion']:null),
					'texto_ayuda_campo' => '',
					'cell_bootstrap_campo' => 3,
					'salto_campo' => 'S',
					'opciones' => $array_documentos_asociados,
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
					'texto_campo' => 'Items requisición',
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
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nro_orden_compra' => [
								'type' => 'select',
								'text_align' => 'center',
								'width' => '200px',
								'class' => '',
								'id_campo_data' => 'nro_orden_compra',
								'data_name' => 'nro_orden_compra',
								'opciones' => $array_orden_compra,
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'left',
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
								'text_align' => 'left',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'activo_id' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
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
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'id_calidad_parte',
								'opciones' => $lista_calidad_repuesto,
							],
							'unidad_medida_garantia' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'unidad_medida_garantia',
								'opciones' => (new Consultas)->SistemasMedida(1),
							],
							'valor_garantia' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_garantia',
							],
							'fecha_caducidad' => [
								'type' => 'date',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_caducidad',
							],
							'lugar_procedencia' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'lugar_procedencia',
								'opciones' => (new Consultas)->lista_localidades(),
							],
							'producto_conforme' => [
								'type' => 'select',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'producto_conforme',
								'opciones' => $array = ['0' => 'NO', '1' => 'SI'],
							],
							'cantidad_factura' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad_factura',
							],
							'cantidad' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'lote' => [
								'type' => 'text',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega,
							],
							'ubicacion' => [
								'type' => 'select',
								'text_align' => 'left',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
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
					if($dataConcepto->activate == 1){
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
							'id_parte_marca' => [
								'type' => 'hidden',
								'width' => '1px',
								'class' => '',
								'id_campo_data' => 'identificador',
							],
							'nombre' => [
								'type' => 'label',
								'text_align' => 'left',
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
								'text_align' => 'left',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'lote' => [
								'type' => 'text',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'lote',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega
							],
							'ubicacion' => [
								'type' => 'select',
								'text_align' => 'left',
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
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],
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
					if($dataConcepto->activate == 1){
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
					'texto_campo' => 'Items requisición',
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
								'text_align' => 'left',
								'width' => '300px',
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
								'text_align' => 'left',
								'width' => '300px',
								'class' => '',
								'id_campo_data' => 'descripcion_extension',
							],
							'activo_id' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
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
							'cod_marcado_fisico' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
							],
							'fecha_fin_garantia' => [
								'type' => 'date',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'fecha_fin_garantia',
							],
							'bodega' => [
								'type' => 'select',
								'text_align' => 'left',
								'width' => '400px',
								'class' => '',
								'id_campo_data' => 'bodega',
								'data_name' => 'bodega',
								'opciones' => $array_bodega,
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'cantidad',
							],
							'precio_unitario_promedio' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								// 'id_campo_data' => 'precio_unitario_promedio',
								'id_campo_data' => 'valor_unitario',
							],
							'precio_unitario_promedio_con_iva' => [
								'type' => 'label',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'precio_unitario_promedio_con_iva',
							],
							'valor_unitario' => [
								'type' => 'number',
								'text_align' => 'center',
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'valor_unitario',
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
								'width' => '100px',
								'class' => '',
								'id_campo_data' => 'descuento',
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
						'Activo',						
						'Unidad Medida',
						'Cod. Marcado Fisico',
						'Fecha Fin Garantía',
						'Bodega Salida',
						'Cantidad Requisición',
						'Cantidad Salida(E/S)',
						'Costo promedio',
						'Costo promedio Con Iva',
						'Valor Unitario Con IVA',
						'Impuestos (%)',
						'Descuento (%)',
						''
					],
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'accion' => $array_data_transaccion['accion'],
					'data_select' => $array_parte, // Debe tener la información de las columnas de la tabla.
					'id_detalle_transaccion_parte' => $array_data_transaccion['id_detalle_transaccion_parte'],
					'data_columnas_table' => $array_data_transaccion['ContenidoTransaccionParte'],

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
			// echo "<pre>post = ";print_r(Yii::$app->request->post()); // die;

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
				// echo "<pre>array_data_parte = ";print_r($array_data_parte);die();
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
					$array_data_parte = [];
					
					$OrdenTrabajo = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $id_orden_trabajo, 'activate' => 1]);					

					// Consulta las tareas en la orden de trabajo
					$Tareas = Tarea::find()
						->where("id_orden_trabajo=:id_orden_trabajo", [":id_orden_trabajo" => $id_orden_trabajo])
					->All();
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
							$index = count($array_data_parte);
							if(Yii::$app->request->post('proceso') == 'planeacion'){
								$cantidad = $array_data_parte_aux[$dataPartesTarea->id_parte_marca]['cantidad-'.$dataPartesTarea->id_tarea];
							}

							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesTarea->id_parte_marca]);

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
							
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
						$index1 = count($array_data_parte);
						if(Yii::$app->request->post('proceso') == 'planeacion'){
							$cantidad = $array_data_parte_aux[$dataPartesOT->id_parte_marca]['cantidad'];
						}

						if(!$dataPartesOT->id_parte_marca){
							echo json_encode(array('success' => 0, 'msg' => '<label>Por favor actualice la parte con referencia '.$dataPartesOT->parte->referencia_inteligente.'</label>'));exit;
						}

						$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $dataPartesOT->id_parte_marca]);

						// Consulta cantidad inventario
						$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
						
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
				}else{
					if(Yii::$app->request->post('accion')=='editar' || Yii::$app->request->post('aprobacion') == 1){
						$array_data_transaccion['fecha_transaccion'] = date('Y-m-d H:i:s');
						$array_data_transaccion['nro_ot'] = $id_orden_trabajo;
						$OrdenTrabajo = OrdenTrabajoEstado::findOne(['id_orden_trabajo' => $id_orden_trabajo, 'activate' => 1]);
						
						$parte_marcas = explode(',', str_replace('Fila', '', Yii::$app->request->post('partes_solicitadas')));

						foreach($parte_marcas AS $id_parte_marca){
							$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $id_parte_marca]);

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

							// Consulta cantidad inventario
							$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
							$Activo = Activo::findOne(['id_activo' => $array_data_transaccion['activo']]);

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
								'id_centro_costo' => $Activo->id_ubicacion,
								'id_cuenta_contable' => $ParteMarca->parte->attributes['id_cuenta_contable'],
								'activo_id' => $Activo->attributes['id_ubicacion'],
								'cantidad_inventario_actual' => $cantidad_inventario[$id_parte_marca]['cantidad_inventario'], // Consulta cantidad inventario de parte
								'fecha_entrega' => date_format(date_create($OrdenTrabajo->attributes['fecha_inicio']), "Y-m-d"),
								'id_politica_tarea' => $politica->attributes['id_politica'],
							];
						
							foreach($ParteMarca->parteMarcaRelacionTmaestras AS $dataMRTM){
								if($dataMRTM->activate == 1){
									$array_data_parte[$id_parte_marca]['id_calidad_parte'] = $dataMRTM->id_calidad_repuesto;
								}
							}
						}
					}else{
						// Requisición materiales
						echo "creacion";
						// die('--');
					}
				}

				// echo "<pre>array_data_transaccion = ";print_r($array_data_transaccion);
				// echo "<pre>array_data_parte = ";print_r($array_data_parte);
				// die();
                if(!$array_data_transaccion['fecha_transaccion']){
					echo json_encode(array('success' => 0, 'msg' => '<label>El campo fecha transacción es obligatorio.</label>'));exit;
                }

				// Si se aprueba desde el boton aprobar se asigna estado aprobado para el documento.
				$array_data_transaccion['id_estado_documento_transaccion'] = (Yii::$app->request->post('aprobacion')==1)?$this->estado_aprobada:$array_data_transaccion['id_estado_documento_transaccion'];

				$this->actionCargarCodigos();
				if(!Yii::$app->request->post('accion') || Yii::$app->request->post('accion')=='creacion'){
					$DetalleTransaccionParte = new DetalleTransaccionParte();
					$DetalleTransaccionParte->consecutivo_alterno = $array_data_transaccion['consecutivo_alterno'];
					$DetalleTransaccionParte->activo_id = $array_data_transaccion['activo'];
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
					$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $array_data_transaccion['detalle_transaccion_parte_padre_id'];
					$DetalleTransaccionParte->observacion_transaccion = $array_data_transaccion['observaciones'];
					$DetalleTransaccionParte->fecha_creacion = date('Y-m-d H:i:s');
					$DetalleTransaccionParte->usuario_id = Yii::$app->user->id;
					$DetalleTransaccionParte->activate = 1;
					if(!$DetalleTransaccionParte->save()){
						Yii::error("No se pudo crear el DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el detalle de la transaccion '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
					}

					// Actualizar codigo transacción
					$cons = DetalleTransaccionParte::find()
						->select('codigo_doc')
						->where("id_tipo_transaccion=:id_tipo_transaccion AND codigo_doc IS NOT NULL", [':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion']])
						->orderBy('id_detalle_transaccion_parte DESC')
						->limit(1)
					->One();

					$TipoTransaccion = TipoTransaccion::findOne([$array_data_transaccion['id_tipo_transaccion']]);
					$ConceptoTransaccion = ConceptoTransaccion::findOne([$array_data_transaccion['motivo_salida']]);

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
						$DetalleTransaccionParte->usuario_recibe_id = $array_data_transaccion['usuario_recibe_id'];
						$DetalleTransaccionParte->usuario_revisa_aprueba_id = $array_data_transaccion['usuario_revisa_aprueba_id'];
						$DetalleTransaccionParte->detalle_transaccion_parte_padre_id = $array_data_transaccion['detalle_transaccion_parte_padre_id'];

						if(!$DetalleTransaccionParte->save()){
							Yii::error("No se pudo editar la editar DetalleTransaccionParte: " . print_r($DetalleTransaccionParte->getErrors(), true), "error", "application.controller.SuministrosController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo editar la transacción '.$DetalleTransaccionParte->codigo_doc.'</label>'));exit;
						}

						// Inctivar contenido transacción existentes
						ContenidoTransaccionParte::updateAll(['activate' => 0], 'id_detalle_transaccion_parte = '.$array_data_transaccion['id_detalle_transaccion_parte']);
					}

					$msg = '<label>Se realizó la edición de la transacción <em><u>'.$DetalleTransaccionParte->codigo_doc.'</u></em> correctamente.</label>';
				}

				// Guardar contenido transacción
				foreach($array_data_parte AS $key => $valor){
					// Validar que documento a guardar sea ROT
					if(Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot'] == $array_data_transaccion['id_tipo_transaccion']){
						$resp = $this->actionReglasdocumentoROT($valor);
						if($resp['success'] == 0){
							return json_encode($resp);exit;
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
					$ContenidoTransaccionParte->cantidad = ($valor['cantidad'] || $valor['cantidad'] == 0)?$valor['cantidad']:$data->attributes['cantidad'];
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
						echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar el contenido de la transacción '.Yii::$app->request->post('id_tipo_transaccion').'</label>'));exit;
					}
				}

				// Crear requisición en sistema SIESA
				if(Yii::$app->request->post('aprobacion') == 1){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);die('fin');
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.SuministrosController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));exit();
					}

					//---------------------------------INSERTAR  INFORMACIÓN ROT EN SIESA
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
					$id_concepto = str_pad(Yii::$app->params['id_concepto_siesa'], 3, "0", STR_PAD_LEFT); // Salida. Longitud registro = 3;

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
						str_pad('CSV', 5, " ", STR_PAD_RIGHT).	// Tercero solicitante
						$fecha_entrega.
						$dias_entrega.
						str_pad(74, 3, " ", STR_PAD_RIGHT). // Clase de documento
						'1'. // Estado del documento.  1=Aprobado/contabilizado.
						'0'. // Estado de impresión. 0=NO
						str_pad('OTADMIN = #'.$id_orden_trabajo.' || ESTADO = '.$estado.' || TEC = '.$nombre_tecnico, 255, " ", STR_PAD_RIGHT).	// Notas  OBSERVACION OT
						$id_concepto.
						str_pad('', 5, " ", STR_PAD_RIGHT).	// Bodega salida
						str_pad('', 5, " ", STR_PAD_RIGHT).	// Bodega entrada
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

						$unidad_negocio_movimiento = 'Transporte';
						$id_motivo = Yii::$app->params['id_motivo_requisicion_siesa'][$valor['id_politica_tarea']];
						if(!$id_motivo){
							echo json_encode(array('success' => 0, 'msg' => '<label>Todas las tareas de la orden de trabajo deben tener definida la politica de mantenimiento.</label>'));exit;
						}

						$caracteres_adic_extension = 20 + strlen(htmlspecialchars($valor['extension'])) - strlen($valor['extension']);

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
							str_pad(Yii::$app->params['bodegas_busqueda_repuestos'][0], 5, " ", STR_PAD_RIGHT). // Bodega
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
							str_pad('id_tarea_administremos = '.$valor['id_tarea'].' || ', 255, " ", STR_PAD_RIGHT).	// Notas	TAREA|SUBPROCESO|NOMBRE TECNICO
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

					$printTipoError = 0;
					$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
					// echo "<pre>";print_r($result);die;
					if($result->printTipoError <> 0){
						$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
						// print_r($a);die();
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
				}else{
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

				// die("finaliza transaccion");
                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));
            }

            return json_encode(array('success' => 0, 'msg' => '<label>No envió información de la transacción</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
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
					$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);

					// Consulta centro de costo del activo involucrado
					$centro_costo = Ubicacion::findOne(['id_ubicacion' => $dataConTra->attributes['id_centro_costo'], 'activate' => 1]);

					$array_data_transaccion['ContenidoTransaccionParte'][$pos] = [
						// 'id_contenido_transaccion_parte' => $dataConTra->attributes['id_contenido_transaccion_parte'],
						'identificador' => $dataConTra->attributes['parte_marca_id'],
						'nombre' => $ParteMarca->parte->attributes['nombre'],
						'referencia_inteligente' => $ParteMarca->parte->attributes['referencia_inteligente'],
						'marca' => $ParteMarca->marca->attributes['nombre'],
						'extension' => $ParteMarca->attributes['referencia_alterna'],
						'descripcion_extension' => $ParteMarca->attributes['descripcion_extension'],
						'unidad_medida' => $ParteMarca->parte->unidadMedidaCompra->attributes['nombre'],
						'cantidad' => $dataConTra->attributes['cantidad'],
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
						'lote' => $dataConTra->attributes['lote'],
						'bodega' => $dataConTra->attributes['bodega_id'],
						'ubicacion' => $dataConTra->attributes['ubicacion_id'],
						'precio_unitario_promedio' => $dataConTra->attributes['precio_unitario_promedio'],
						'valor_total_con_iva' => $dataConTra->attributes['valor_total_con_iva'],
						'cod_marcado_fisico' => $dataConTra->attributes['cod_marcado_fisico'],
						'descuento' => $dataConTra->attributes['descuento'],
						'valor_unitario' => $dataConTra->attributes['precio_unitario'],
						'cantidad_pendiente' => $dataConTra->attributes['cantidad_pendiente'],
						'fecha_entrega_pendiente' => date_format(date_create($dataConTra->attributes['fecha_entrega_pendiente']), 'Y-m-d'),
						'cantidad_inventario' => $cantidad_inventario[$dataConTra->attributes['parte_marca_id']]['cantidad_inventario'], // Consulta cantidad inventario de parte 
					];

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
				$cantidad_inventario = (new Consultas)->inventarioInfomante(Yii::$app->request->post('id_parte'));
				$cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['cantidad_inventario'];
				return json_encode(array('success' => 1, 'msg' => '<label>Consulta exitosa</label>', 'valor' => $cantidad_inventario[Yii::$app->request->post('id_parte_marca')]['cantidad_inventario']));
				exit;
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
				$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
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
				Yii::error("Error Consulta partes SIESA ".  $sp, "error", "application.controller.VehiculoController");
				$msg = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>Error consulta partes conexión siesa.<br/> <small><em>Reintente nuevamente, si el problema persiste, contacte al administrador</em></small></b></label></div></div>';
				return (object) array('success' => '0', 'msg' =>  $msg);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	** Consulta las requisiciones en el sistema comercial integrado 
	**/
	private function actionActualizarrequisiciones(){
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
			return json_encode(array('success' => 1, 'msg' => '<label>Se importaron las salidas de almacén correctamente.</label>'));exit;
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
						  select detalle_transaccion_parte_padre_id  FROM `detalle_transaccion_parte` WHERE id_tipo_transaccion= '.$TipoTransaccionSalida->attributes['id_tipo_transaccion'].' AND `id_estado_documento_transaccion` = '.$id_estado.')
						', ['id_tipo_transaccion' => $TipoTransaccion->attributes['id_tipo_transaccion']])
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

					// Actualizar codigo transacción
					$cons = DetalleTransaccionParte::find()
						->select('codigo_doc')
						->where("id_tipo_transaccion=:id_tipo_transaccion AND codigo_doc IS NOT NULL", [':id_tipo_transaccion' => $array_data_transaccion['id_tipo_transaccion']])
						->orderBy('id_detalle_transaccion_parte DESC')
						->limit(1)
					->One();

					$TipoTransaccion = TipoTransaccion::findOne([$array_data_transaccion['id_tipo_transaccion']]);
					$ConceptoTransaccion = ConceptoTransaccion::findOne([$array_data_transaccion['motivo_salida']]);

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
    public function actionReglasdocumentoROT($data){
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
				$cantidad_inventario = (new Consultas)->inventarioInfomante($ParteMarca->attributes['parte_id']);
				$cantidad_inventario = $cantidad_inventario[$data['identificador']]['cantidad_inventario'];

				// La cantidad requerida de la parte pedida no es valida
				if($data['cantidad_requerida'] <= 0 || !is_numeric($data['cantidad_requerida'])){
					return array(
						'success' => 0, 
						'msg' => 'La cantidad requerida no es valida en la generación de ROT para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>', 
						'valor' => $data['cantidad_requerida'],
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
					);
					exit();
				}

				// Si no hay inventario de la parte pedida
				if(empty($cantidad_inventario) || !is_numeric($cantidad_inventario)){
					return array(
						'success' => 0, 
						'msg' => 'Inventario insuficiente en la generación de ROT para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: <u><em>0 - '.$ParteMarca->parte->unidadMedidaCompra->nombre.'</em></u>', 
						'valor' => $cantidad_inventario,
						'campos_comparados' => ['cantidad_inventario_'.$data['identificador']]
					);
					exit();
				}

				// Si el inventario es menor a la cantidad pedida de la parte requerida
				if($cantidad_inventario < $data['cantidad_requerida']){
					return array(
						'success' => 0, 
						'msg' => 'Inventario insuficiente en la generación de ROT para la parte <u><em>'.$ParteMarca->parte->nombre.' - '.$ParteMarca->referencia_alterna.'</em></u><br/>Inventario actual: '.$cantidad_inventario.' '.$ParteMarca->parte->unidadMedidaCompra->nombre, 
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
			$this->actionCargarCodigos();

			$this->array_empleados = [];
			$this->array_parte = [];
			$this->array_activos = [];
			$this->array_proveedor = [];
			$this->array_data_proveedor = [];
			$this->array_bodega = [];
			$this->array_ubicacion = [];
			$this->array_prioridad = [];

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
						$cond = '1=1';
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
				break;
				default:
					// Consulta general partes
					$this->array_parte = Yii::$app->cache->get('actionInformacionlistadoPartes');
					if ($this->array_parte === false) {
						$this->array_parte = Yii::$app->cache->set('actionInformacionlistadoPartes', (new Consultas)->listadoPartes(), 172800);
					}

					// Lista Activos
					$cond = '1=1';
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
					$array_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_proveedor[$value['attributes']['id_proveedor']] = [
							'value_opcion' => $value['attributes']['id_proveedor'], 
							'texto_opcion' => $value['attributes']['descripcion']
						];
					}
					$this->array_proveedor = $array_proveedor;

					// Información Proveedores
					$proveedor = Proveedor::find()
						->andWhere(['proveedor.activate' => 1])
						->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('proveedor.descripcion')
					 ->all();
					$array_data_proveedor = [];
					foreach ($proveedor as $key => $value) {
						$array_data_proveedor[$value->id_proveedor] = [
							'descripcion' => $value->descripcion,
							'nit' => $value->id_tributaria,
							'ciudad' => $value->ciudad->nombre.' ('.$value->ciudad->departamento->nombre.')',
							'telefono' => $value->celular.' / '.$value->telefono,
							'direccion' => $value->direccion,
						];
					}
					$this->array_data_proveedor = $array_data_proveedor;

					// Lista Bodegas
					$EstructuraArbol = EstructuraArbol::find()
						->andWhere(['activate' => 1, 'id_arbol' => 2])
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
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			
			$cond_nombre = '';
			if($_GET['q'])
				$cond_nombre = "AND (parte.nombre like '%".$_GET['q']."%' OR parte.referencia_inteligente like '%".$_GET['q']."%'  OR parte_marca.referencia_alterna like '%".$_GET['q']."%')";

			$cond_idpartemarca = '';
			if($idpartemarca)
				$cond_idpartemarca = " AND parte_marca.id_parte_marca = ".$idpartemarca;

			$datapartemarca = ParteMarca::find()
				->innerJoin('parte', 'parte.id_parte = parte_marca.parte_id')
				->where("1=1 $cond_nombre $cond_idpartemarca")
			->All();
			$array = [];
			foreach($datapartemarca AS $partemarca){
				$array[$partemarca->id_parte_marca] = [
					'id_parte_marca' => $partemarca->id_parte_marca,
					'identificador' => $partemarca->id_parte_marca,
					'id_parte' => $partemarca->parte_id,
					'nombre' => $partemarca->parte->nombre.' - '.$partemarca->parte->referencia_inteligente.' - '.$partemarca->marca->nombre.' - '.$partemarca->referencia_alterna,
					'referencia_inteligente' => $partemarca->parte->referencia_inteligente,
					'marca' => $partemarca->marca->nombre,
					'extension' => $partemarca->referencia_alterna,
					'descripcion_extension' => $partemarca->descripcion_extension,
					'unidad_medida' => $partemarca->parte->unidadMedidaCompra->nombre,
				];	
			}
			return $array;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }
}