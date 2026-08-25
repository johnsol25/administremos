<?php

namespace app\controllers;

use Yii;
use app\models\Parte;
use app\models\ParteSearch;
use app\models\ParteAtributo;
use app\models\TipoEmbalaje;
use app\models\DisposicionFinal;
use app\models\RequisitoAlmacenamiento;
use app\models\MaterialFabricacion;
use app\models\CalidadRepuesto;
use app\models\TipoFabricacion;
use app\models\IntervaloPeso;
use app\models\IntervaloVolumen;
use app\models\ParteMarcaMaterialFabricacion;
use app\models\ParteMarcaRequisitoAlmacenamiento;
use app\models\ParteMarcaRelacionTmaestra;
use app\models\ParteParteAtributo;
use app\models\TareaParteMarca;
use app\models\OrdenTrabajoParte;
use app\models\ParteTareaTeorica;
use app\models\Modelo;
use app\models\ClaseActivo;
use app\models\Documento;
use yii\web\UploadedFile;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\GrupoInventario;
use app\models\CuentaContable;
use app\models\Marca;
use app\models\ParteMarca;
use app\models\ParteMarcaUbicacion;
use app\models\TipoEje;
use app\models\ParteMarcaTipoEje;
use app\models\LugarFabricacionParte;
use app\models\Proveedor;
use app\models\Politica;
use app\models\VariableControl;
use app\models\EstructuraArbol;
use app\models\LugarAlmacenamiento;
use app\models\ClasificacionAbc;

use app\models\DocumentoExterno;
use app\models\DocumentoExternoParte;
use app\models\Empresa;
use app\models\SistemaMedida;
use app\models\TipoInventario;
use app\models\TipoRepuestoInventario;
use app\models\TipoInventarioExtension;
use app\models\GrupoImpositivo;
use app\models\Seriales;

use app\models\Localidad;

/**
 * ParteController implements the CRUD actions for Parte model.
 */
class ParteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        date_default_timezone_set('America/Bogota');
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
     * Lists all Parte models.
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
                'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
            ]);
        }

		// $EstructuraArbol = EstructuraArbol::find()
			// ->select('id_estructura_arbol')
			// ->where('id_arbol=:id_arbol', [":id_arbol" => 3])
		// ->All();
        // foreach ($EstructuraArbol as $key => $value) {
			// // Actualizar taxonomia parte
			// $objetos = new FuncionesController();
			// $resp = json_decode($objetos->actualizar_taxonomia_parte($value->id_estructura_arbol));
        // }
// die('termina');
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

        $lugar_almacenamiento = LugarAlmacenamiento::find()
            ->where("activate=:activate", [":activate" => 1])
		->All();
		$array_lugar_almacenamiento = [];
		foreach ($lugar_almacenamiento as $key => $value) {
			$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
        }

        $clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
		->All();
		$array_clasificacion_abc = [];
		foreach ($clasificacion_abc as $key => $value) {
            $array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
        }

		if($_FILES){
			// echo "<pre>";print_r($_FILES);
			ini_set('memory_limit', '-1');
			$transaction = Yii::$app->db->beginTransaction();
			// echo "<pre>";print_r($_FILES['file']);
			$extensiones = ['xls','xlsx'];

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
			// echo "<pre>";print_r($info);echo count($info);die;

			$count = count($info ?? []);
			if($count < 2) {
				$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS DOS HOJAS CON INFORMACIÓN (PARTES Y MARCAS)";
				return $this->render('error-cargue_archivo', [
					'id_modulo' => $id_modulo,
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
					'message' => json_encode($array_errores_archivo),
				]);
				die;
			}

			$politica = Politica::find()
				->where('activate=:activate', [':activate' => 1])
			->All();
			$array_politica = [];
			foreach($politica AS $data){
				$array_politica[strtoupper(TRIM($data->codigo))] = $data->id_politica;
			}

			$SistemaMedida = SistemaMedida::find()
				->where('activate=:activate AND tipo=:tipo AND id_empresa=:id_empresa', [':activate' => 1, ':tipo' => 'U', ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_sistema_medida = [];
			foreach($SistemaMedida AS $data){
				$array_sistema_medida[strtoupper(TRIM($data->codigo))] = $data->id_sistema_medida;
			}

			$grupoinventario = GrupoInventario::find()
				->where('activate=:activate AND grupo_inventario_padre_id IS NOT NULL AND id_empresa=:id_empresa', [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_grupo_inventario = [];
			foreach($grupoinventario AS $data){
				$array_grupo_inventario[strtoupper(TRIM($data->codigo))] = $data->id_grupo_inventario;
			}

			$cuentacontable = CuentaContable::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_cuenta_contable = [];
			foreach($cuentacontable AS $data){
				$array_cuenta_contable[strtoupper(TRIM($data->codigo))] = $data->id_cuenta_contable;
			}

			$tipoinventario = TipoInventario::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_tipo_inventario = [];
			foreach($tipoinventario AS $data){
				$array_tipo_inventario[strtoupper(TRIM($data->codigo))] = $data->id_tipo_inventario;
			}

			$GrupoImpositivo = GrupoImpositivo::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
			$array_grupo_impositivo = [];
			foreach ($GrupoImpositivo as $key => $data) {
				$array_grupo_impositivo[strtoupper(TRIM($data->codigo))] = $data->id_grupo_impositivo;
			}

			//-------------------------- SE CARGA HOJA PARTES
			// echo "<pre>";print_r($info[0][0]);
			if(!isset($info[0][0])) {
				$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA PARTES DEBE TENER INFORMACIÓN";
				return $this->render('error-cargue_archivo', [
					'id_modulo' => $id_modulo,
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
					'message' => json_encode($array_errores_archivo),
				]);
				die;
			}
			
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja1 = 26;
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

			$array_partes_creadas = [];$array_taxonomia_partes = [];
			foreach($array_data AS $valores){
				// echo "<pre>";print_r($valores);
				if(!$valores[0]){
					$array_errores_archivo[] = 'El nombre según el fabricante de la parte es obligatorio en la hoja "partes".';
				}

				if(!$valores[1]){
					$array_errores_archivo[] = 'El nombre según la empresa de la parte es obligatorio en la hoja "partes".';
				}

				if(!$valores[2]){
					$array_errores_archivo[] = 'La referencia principal de la parte es obligatoria en la hoja "partes".';
				}

				if(!$valores[3]){
					$array_errores_archivo[] = 'La referencia inteligente de la parte es obligatoria en la hoja "partes".';
				}else{
					$ref_repetidas = Parte::find()
						->where("referencia_inteligente=:referencia_inteligente", [":referencia_inteligente" =>  $valores[3]])
					->count();
					if($ref_repetidas > 1 ){
						$array_errores_archivo[] = 'La referencia inteligente <em class = "text-danger"><u>'.$valores[3].'</u></em> de la parte ya existe en la hoja "partes". (Ésta referencia puede estar más de una vez en el archivo o ya fue creada anteriormente).';
					}
				}

				if(!$array_grupo_inventario[strtoupper($valores[4])]){
					$array_errores_archivo[] = 'El subgrupo de inventario de Código <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "partes" no es válido.';
				}

				if(!$array_cuenta_contable[strtoupper($valores[5])]){
					$array_errores_archivo[] = 'La cuenta contable de Código <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "partes" no es válida.';
				}

				if(!$array_cuenta_contable[strtoupper($valores[6])]){
					$array_errores_archivo[] = 'La cuenta contable costo de Código <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "partes" no es válida.';
				}

				if(!$array_tipo_inventario[strtoupper($valores[7])]){
					$array_errores_archivo[] = 'El tipo de Inventario <em class = "text-danger"><u>'.$valores[7].'</u></em> en la hoja "partes" no es válid0.';
				}

				if(!$array_politica[strtoupper($valores[8])]){
					$array_errores_archivo[] = 'La politica mantenimiento de Código <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "partes" no es válida.';
				}

				if(!$array_sistema_medida[strtoupper($valores[9])]){
					$array_errores_archivo[] = 'La unidad medida compra de Código <em class = "text-danger"><u>'.$valores[9].'</u></em> en la hoja "partes" no es válida.';
				}

				if(TRIM($valores[12]) && !$array_sistema_medida[strtoupper($valores[12])]){
					$array_errores_archivo[] = 'La unidad medida adicional para la compra de Código <em class = "text-danger"><u>'.$valores[12].'</u></em> en la hoja "partes" no es válida.';
				}

				if(!is_numeric($valores[14]) || !in_array(TRIM($valores[14]), [0,1])){
					$array_errores_archivo[] = 'La información de la columna parte se comporta como activo <em class = "text-danger"><u>'.$valores[14].'</u></em> en la hoja "parte" no es válida.';
				}

				if(!is_numeric($valores[17]) || !in_array(TRIM($valores[17]), [0,1])){
					$array_errores_archivo[] = 'La información de la columna activo <em class = "text-danger"><u>'.$valores[17].'</u></em> en la hoja "parte" no es válida.';
				}

				if(TRIM($valores[20]) && !$array_lugar_almacenamiento[strtoupper($valores[20])]){
					$array_errores_archivo[] = 'El lugar de almacenamiento de Código <em class = "text-danger"><u>'.$valores[20].'</u></em> en la hoja "partes" no es válido.';
				}

				if(TRIM($valores[21]) && !$array_grupo_impositivo[strtoupper(TRIM($valores[21]))]){
					$array_errores_archivo[] = 'El grupo impositivo de Código <em class = "text-danger"><u>'.$valores[21].'</u></em> en la hoja "partes" no es válido.';
				}

				if($valores[22] && !$array_clasificacion_abc[strtoupper(TRIM($valores[22]))]){
					$array_errores_archivo[] = 'La clasificación ABC de Código <em class = "text-danger"><u>'.$valores[22].'</u></em> en la hoja "partes" no es válida.';
				}

				if($valores[23] && !is_numeric($valores[23])){
					$array_errores_archivo[] = 'La información de la columna cantidad reorden <em class = "text-danger"><u>'.$valores[23].'</u></em> en la hoja "parte" no es válida.';
				}

				if(!is_numeric($valores[24]) || !in_array(TRIM($valores[24]), [0])){
					$array_errores_archivo[] = 'La información de la columna parte id <em class = "text-danger"><u>'.$valores[24].'</u></em> en la hoja "parte" no es válida.';
				}

				if(strtoupper(Yii::$app->user->identity->codigo_empresa) != strtoupper($valores[25])){
					$array_errores_archivo[] = 'El Código de la empresa <em class = "text-danger"><u>'.$valores[25].'</u></em> en la hoja "activos" no es válido.';
				}

				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$estructuraarbol = new EstructuraArbol();
				$estructuraarbol->codigo = null;
				$estructuraarbol->nombre = TRIM($valores[1]);
				$estructuraarbol->orden = 1;
				$estructuraarbol->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'];
				$estructuraarbol->estructura_arbol_padre_id = 0;
				$estructuraarbol->clase_original_id = 0;
				$estructuraarbol->id_arbol = 3;
				$estructuraarbol->temporal = 0;
				$estructuraarbol->default_system = 0;
				$estructuraarbol->usuario_id = Yii::$app->user->id;
				$estructuraarbol->fecha_creacion = date('Y-m-d H:i:s');
				$estructuraarbol->activate = 1;
				if(!$estructuraarbol->save()){
					Yii::error("No se pudo guardar la estructura arbol: " . print_r($estructuraarbol->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($estructuraarbol->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}

				$parte = new Parte();
				$parte->nombre_fabricante = TRIM($valores[0]);
				$parte->nombre = TRIM($valores[1]);
				$parte->referencia_principal = TRIM($valores[2]);
				$parte->referencia_inteligente = TRIM($valores[3]);				
				$parte->grupo_inventario_id = $array_grupo_inventario[strtoupper($valores[4])];
				$parte->id_cuenta_contable = $array_cuenta_contable[strtoupper($valores[5])];				
				// $parte->id_cuenta_contable_costo = $array_cuenta_contable[strtoupper($valores[6])];
				$parte->id_tipo_inventario = $array_tipo_inventario[strtoupper($valores[7])];
				$parte->id_politica_mantenimiento = $array_politica[strtoupper($valores[8])];
				$parte->unidad_medida_compra_id = $array_sistema_medida[strtoupper($valores[9])];
				$parte->cantidad_medida_compra = TRIM($valores[10]);
				$parte->periodo_cubrimiento_lote_economico = TRIM($valores[11]);
				$parte->unidad_medida_adicional_id = $array_sistema_medida[strtoupper($valores[12])];
				$parte->cantidad_medida_adicional = TRIM($valores[13]);
				$parte->is_activo = TRIM($valores[14]);
				$parte->id_estructura_arbol = $estructuraarbol->id_estructura_arbol;
				$parte->cantidad_en_activo_mayor = TRIM($valores[16]);
				$parte->activate = TRIM($valores[17]);
				// documentos externos $valores[18];
				$parte->ubicacion = TRIM($valores[19]);
				$parte->id_lugar_almacenamiento = $array_lugar_almacenamiento[strtoupper($valores[20])];
				$parte->id_grupo_impositivo = $array_grupo_impositivo[strtoupper($valores[21])];
				$parte->id_clasificacion_abc = $array_clasificacion_abc[strtoupper($valores[22])];
				$parte->cantidad_reorden = TRIM($valores[23]);
				$parte->parte_id = TRIM($valores[24]);
				$parte->id_empresa = Empresa::findOne(['codigo' => $valores[25]])->id_empresa;
				$parte->usuario_id = Yii::$app->user->id;
				$parte->fecha_creacion = date('Y-m-d H:i:s');
				if(!$parte->save()){
					// echo "<pre>";print_r($parte->getErrors());
					Yii::error("No se pudo guardar la parte: " . print_r($parte->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($parte->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}

				$array_partes_creadas[TRIM(strtoupper($parte->referencia_inteligente))] = $parte->id_parte;

				$array_taxonomia_partes[$parte->id_estructura_arbol] = [
					'referencia_inteligente' => TRIM(strtoupper($valores[3])),
					'referencia_inteligente_padre' => TRIM(strtoupper($valores[15])),
				];
			}

			// Validar que las partes padres existen. Si se asigna un padre
			foreach($array_taxonomia_partes AS $id_estructura_arbol => $valores){
				$parte_padre =  Parte::findOne(['referencia_inteligente' => $valores['referencia_inteligente']]);
				if(!$parte_padre && $valores['referencia_inteligente_padre']){
					$array_errores_archivo[] = 'La referencia inteligente de la parte padre <em class = "text-danger"><u>'.$valores['referencia_inteligente_padre'].'</u></em> de la parte <em class = "text-danger"><u>'.$valores['referencia_inteligente'].'</u></em> en la hoja "partes" no es válido.';
				}

				$parte_padre =  Parte::findOne(['referencia_inteligente' => $valores['referencia_inteligente_padre']]);
				if(!$parte_padre && $valores['referencia_inteligente_padre']){
					$array_errores_archivo[] = 'La referencia inteligente de la parte <em class = "text-danger"><u>'.$valores['referencia_inteligente'].'</u></em> de la parte padre <em class = "text-danger"><u>'.$valores['referencia_inteligente_padre'].'</u></em> en la hoja "partes" no es válido.';
				}
			}

			// echo "<pre>";print_r($array_errores_archivo);die;
			// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
			$count = count($array_errores_archivo ?? []);
			if($count > 0){
				return $this->render('error-cargue_archivo', [
					'id_modulo' => $id_modulo,
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
					'message' => json_encode($array_errores_archivo),
				]);
				die;
			}

			foreach($array_taxonomia_partes AS $id_estructura_arbol => $valores){
				// Si se agrega nodo padre a la parte en el archivo excel
				if($valores['referencia_inteligente_padre']){
					$id_estructura_arbol_padre = Parte::findOne(['referencia_inteligente' => $valores['referencia_inteligente_padre']])->id_estructura_arbol;
				}else{
					$id_estructura_arbol_padre = EstructuraArbol::findOne(['activate' => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])->attributes['id_estructura_arbol'];
				}

				EstructuraArbol::updateAll(['clase_original_id' => $id_estructura_arbol, 'codigo' => $id_estructura_arbol, 'estructura_arbol_padre_id' => $id_estructura_arbol_padre], 'id_estructura_arbol = '.$id_estructura_arbol);
			}

			//-------------------------- SE CARGA HOJA MARCAS
			// echo "<pre>";print_r($info[1]);
			if(!isset($info[1][0])) {
				$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA MARCAS DEBE TENER INFORMACIÓN";
				return $this->render('error-cargue_archivo', [
					'id_modulo' => $id_modulo,
					'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
					'message' => json_encode($array_errores_archivo),
				]);
				die;
			}

			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja2 = 24;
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

			$marcas = Marca::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_marcas = [];
			foreach($marcas AS $data){
				$array_marcas[strtoupper($data->codigo)] = $data->id_marca;
			}

			$TipoEmbalaje = TipoEmbalaje::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_tipo_embalaje = [];
			foreach($TipoEmbalaje AS $data){
				$array_tipo_embalaje[strtoupper($data->codigo)] = $data->id_tipo_embalaje;
			}

			$DisposicionFinal = DisposicionFinal::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_disposicion_final = [];
			foreach($DisposicionFinal AS $data){
				$array_disposicion_final[strtoupper($data->codigo)] = $data->id_disposicion_final;
			}

			$CalidadRepuesto = CalidadRepuesto::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_calidad_repuesto = [];
			foreach($CalidadRepuesto AS $data){
				$array_calidad_repuesto[strtoupper($data->codigo)] = $data->id_calidad_repuesto;
			}

			$TipoFabricacion = TipoFabricacion::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_tipo_fabricacion = [];
			foreach($TipoFabricacion AS $data){
				$array_tipo_fabricacion[strtoupper($data->codigo)] = $data->id_tipo_fabricacion;
			}

			$IntervaloVolumen = IntervaloVolumen::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_intervalo_volumen = [];
			foreach($IntervaloVolumen AS $data){
				$array_intervalo_volumen[strtoupper($data->codigo)] = $data->id_intervalo_volumen;
			}

			$IntervaloPeso = IntervaloPeso::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_intervalo_peso = [];
			foreach($IntervaloPeso AS $data){
				$array_intervalo_peso[strtoupper($data->codigo)] = $data->id_intervalo_peso;
			}

			$ClaseActivo = ClaseActivo::find()
				->where('activate=:activate', [':activate' => 1])
			->All();
			$array_clase_activo = [];
			foreach($ClaseActivo AS $data){
				$array_clase_activo[strtoupper($data->codigo)] = $data->id_clase_activo;
			}
			
			$Modelo = Modelo::find()
				->where('activate=:activate', [':activate' => 1])
			->All();
			$array_modelo = [];
			foreach($Modelo AS $data){
				$array_modelo[strtoupper($data->codigo)] = $data->id_modelo;
			}

			$iva = ParteAtributo::findOne(['codigo' => 'IVA', 'proceso' => 2,'activate' => 1])->id_parte_atributo;
			$ica = ParteAtributo::findOne(['codigo' => 'ICA', 'proceso' => 2,'activate' => 1])->id_parte_atributo;
			$retfue = ParteAtributo::findOne(['codigo' => 'RETFUE', 'proceso' => 2,'activate' => 1])->id_parte_atributo;
			$descue = ParteAtributo::findOne(['codigo' => 'DESCUE', 'proceso' => 2,'activate' => 1])->id_parte_atributo;

			$array_partes_marcas_creadas = [];
			foreach($array_data AS $valores){
				// echo "<pre>";print_r($valores);
				// echo "<pre>array_partes_creadas = ";print_r($array_partes_creadas);die;

				$valido = 'S';
				if(!$valores[0] || !$array_partes_creadas[strtoupper($valores[0])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if(!$valores[1] || !$array_marcas[strtoupper($valores[1])]){
					$array_errores_archivo[] = 'La marca de Código <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}
				
				if(!$valores[4] || !$array_tipo_embalaje[strtoupper($valores[4])]){
					$array_errores_archivo[] = 'El tipo de embalaje de Código <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "marcas" no es válido.';
					$valido = 'N';
				}

				if(!$valores[5] || !$array_disposicion_final[strtoupper($valores[5])]){
					$array_errores_archivo[] = 'La disposición final de Código <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if(!is_numeric($valores[6]) || !in_array(TRIM($valores[6]), [0,1])){
					$array_errores_archivo[] = 'La información de la columna contaminante <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[7] && !$array_sistema_medida[strtoupper($valores[7])]){
					$array_errores_archivo[] = 'La unidad medida condición uso fabricante de Código <em class = "text-danger"><u>'.$valores[7].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[8] && !is_numeric($valores[8])){
					$array_errores_archivo[] = 'La información de la columna valor nuevo uso <em class = "text-danger"><u>'.$valores[8].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[9] && !is_numeric($valores[9])){
					$array_errores_archivo[] = 'La información de la columna valor limite uso <em class = "text-danger"><u>'.$valores[9].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}
				
				if($valores[10] && !$array_sistema_medida[strtoupper($valores[10])]){
					$array_errores_archivo[] = 'La unidad medida garantía de Código <em class = "text-danger"><u>'.$valores[10].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if(!$valores[12] || !$array_calidad_repuesto[strtoupper($valores[12])]){
					$array_errores_archivo[] = 'La calidad repuesto de Código <em class = "text-danger"><u>'.$valores[12].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if(!$valores[13] || !$array_tipo_fabricacion[strtoupper($valores[13])]){
					$array_errores_archivo[] = 'El tipo de fabricación de Código <em class = "text-danger"><u>'.$valores[13].'</u></em> en la hoja "marcas" no es válido.';
					$valido = 'N';
				}

				if(!is_numeric($valores[14]) || !in_array(TRIM($valores[14]), [0,1])){
					$array_errores_archivo[] = 'La información de la columna caducidad <em class = "text-danger"><u>'.$valores[14].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if(!$valores[15] || !$array_intervalo_volumen[strtoupper($valores[15])]){
					$array_errores_archivo[] = 'El intervalo volumen de Código <em class = "text-danger"><u>'.$valores[15].'</u></em> en la hoja "marcas" no es válido.';
					$valido = 'N';
				}

				if(!$valores[16] || !$array_intervalo_peso[strtoupper($valores[16])]){
					$array_errores_archivo[] = 'El intervalo peso de Código <em class = "text-danger"><u>'.$valores[16].'</u></em> en la hoja "marcas" no es válido.';
					$valido = 'N';
				}

				if($valores[17] && !$array_clase_activo[strtoupper($valores[17])]){
					$array_errores_archivo[] = 'La clase parte de Código <em class = "text-danger"><u>'.$valores[17].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[18] && !$array_modelo[strtoupper($valores[18])]){
					$array_errores_archivo[] = 'El modelo de Código <em class = "text-danger"><u>'.$valores[18].'</u></em> en la hoja "marcas" no es válido.';
					$valido = 'N';
				}

				if(!is_numeric($valores[19]) || !in_array(TRIM($valores[19]), [0,1])){
					$array_errores_archivo[] = 'La información de la columna original <em class = "text-danger"><u>'.$valores[19].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[20] && !is_numeric($valores[20])){
					$array_errores_archivo[] = 'La información de la columna % impuestos iva <em class = "text-danger"><u>'.$valores[20].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}
				
				if($valores[21] && !is_numeric($valores[21])){
					$array_errores_archivo[] = 'La información de la columna % impuestos ica <em class = "text-danger"><u>'.$valores[21].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[22] && !is_numeric($valores[22])){
					$array_errores_archivo[] = 'La información de la columna % impuestos retefuente <em class = "text-danger"><u>'.$valores[22].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				if($valores[23] && !is_numeric($valores[23])){
					$array_errores_archivo[] = 'La información de la columna % descuento <em class = "text-danger"><u>'.$valores[23].'</u></em> en la hoja "marcas" no es válida.';
					$valido = 'N';
				}

				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$partemarca = new ParteMarca();
				$partemarca->parte_id = $array_partes_creadas[strtoupper($valores[0])];
				$partemarca->marca_id = $array_marcas[strtoupper($valores[1])];
				$partemarca->referencia_alterna = TRIM($valores[2]);
				$partemarca->descripcion_extension = TRIM($valores[3]);
				$partemarca->id_tipo_embalaje = $array_tipo_embalaje[strtoupper($valores[4])];
				$partemarca->id_disposicion_final = $array_disposicion_final[strtoupper($valores[5])];
				$partemarca->contaminante_id = TRIM($valores[6]);
				$partemarca->unidad_medida_id = $array_sistema_medida[strtoupper($valores[7])];
				$partemarca->valor_nuevo = TRIM($valores[8]);
				$partemarca->valor_limite = TRIM($valores[9]);
				$partemarca->unidad_medida_garantia = $array_sistema_medida[strtoupper($valores[10])];
				$partemarca->valor_garantia = TRIM($valores[11]);
				$partemarca->id_clase_activo = $array_clase_activo[strtoupper($valores[17])];
				$partemarca->id_modelo = $array_modelo[strtoupper($valores[18])];
				$partemarca->original = TRIM($valores[19]);
				$partemarca->usuario_id = Yii::$app->user->id;
				$partemarca->fecha_creacion = date('Y-m-d H:i:s');
				$partemarca->activate = 1;
				if(!$partemarca->save()){
					// echo "<pre>";print_r($partemarca->getErrors());
					Yii::error("No se pudo guardar la parte marca: " . print_r($partemarca->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($partemarca->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}

				$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])] = $partemarca->id_parte_marca;

				$partemarcarelaciontmaestra = new ParteMarcaRelacionTmaestra();
				$partemarcarelaciontmaestra->id_parte_marca = $partemarca->id_parte_marca;
				$partemarcarelaciontmaestra->id_calidad_repuesto = $array_calidad_repuesto[strtoupper($valores[12])];
				$partemarcarelaciontmaestra->id_tipo_fabricacion =  $array_tipo_fabricacion[strtoupper($valores[13])];
				$partemarcarelaciontmaestra->caducidad = TRIM($valores[14]);
				$partemarcarelaciontmaestra->id_intervalo_volumen = $array_intervalo_volumen[strtoupper($valores[15])];
				$partemarcarelaciontmaestra->id_intervalo_peso = $array_intervalo_peso[strtoupper($valores[16])];
				$partemarcarelaciontmaestra->usuario_id = Yii::$app->user->id;
				$partemarcarelaciontmaestra->fecha_creacion = date('Y-m-d H:i:s');
				$partemarcarelaciontmaestra->activate = 1;
				if(!$partemarcarelaciontmaestra->save()){
					// echo "<pre>";print_r($partemarcarelaciontmaestra->getErrors());
					Yii::error("No se pudo guardar la partemarcarelaciontmaestra: " . print_r($partemarcarelaciontmaestra->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($partemarcarelaciontmaestra->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}

				// Valor IVA
				if(TRIM($valores[20])){
					$parteparteatributo = new ParteParteAtributo();
					$parteparteatributo->id_parte_atributo = $iva;
					$parteparteatributo->id_parte = $array_partes_creadas[$valores[0]];
					$parteparteatributo->id_parte_marca = $partemarca->id_parte_marca;
					$parteparteatributo->valor = TRIM($valores[20]);
					$parteparteatributo->creador = 2;
					$parteparteatributo->usuario_id = Yii::$app->user->id;
					$parteparteatributo->fecha_creacion = date('Y-m-d H:i:s');
					$parteparteatributo->activate = 1;
					if(!$parteparteatributo->save()){
						// echo "<pre>";print_r($parteparteatributo->getErrors());
						Yii::error("No se pudo guardar la parteparteatributo IVA: " . print_r($parteparteatributo->getErrors(), true), "error", "application.controller.ParteController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($activo->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}

				// Valor ICA
				if(TRIM($valores[21])){
					$parteparteatributo = new ParteParteAtributo();
					$parteparteatributo->id_parte_atributo = $ica;
					$parteparteatributo->id_parte = $array_partes_creadas[$valores[0]];
					$parteparteatributo->id_parte_marca = $partemarca->id_parte_marca;
					$parteparteatributo->valor = TRIM($valores[21]);
					$parteparteatributo->creador = 2;
					$parteparteatributo->usuario_id = Yii::$app->user->id;
					$parteparteatributo->fecha_creacion = date('Y-m-d H:i:s');
					$parteparteatributo->activate = 1;
					if(!$parteparteatributo->save()){
						// echo "<pre>";print_r($parteparteatributo->getErrors());
						Yii::error("No se pudo guardar la parteparteatributo ICA: " . print_r($parteparteatributo->getErrors(), true), "error", "application.controller.ParteController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($activo->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}

				// Valor RETEFUENTE
				if(TRIM($valores[22])){
					$parteparteatributo = new ParteParteAtributo();
					$parteparteatributo->id_parte_atributo = $retfue;
					$parteparteatributo->id_parte = $array_partes_creadas[$valores[0]];
					$parteparteatributo->id_parte_marca = $partemarca->id_parte_marca;
					$parteparteatributo->valor = TRIM($valores[22]);
					$parteparteatributo->creador = 2;
					$parteparteatributo->usuario_id = Yii::$app->user->id;
					$parteparteatributo->fecha_creacion = date('Y-m-d H:i:s');
					$parteparteatributo->activate = 1;
					if(!$parteparteatributo->save()){
						// echo "<pre>";print_r($parteparteatributo->getErrors());
						Yii::error("No se pudo guardar la parteparteatributo RETFUE: " . print_r($parteparteatributo->getErrors(), true), "error", "application.controller.ParteController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($activo->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}

				// Valor DESCUENTO
				if(TRIM($valores[23])){
					$parteparteatributo = new ParteParteAtributo();
					$parteparteatributo->id_parte_atributo = $descue;
					$parteparteatributo->id_parte = $array_partes_creadas[$valores[0]];
					$parteparteatributo->id_parte_marca = $partemarca->id_parte_marca;
					$parteparteatributo->valor = TRIM($valores[23]);
					$parteparteatributo->creador = 2;
					$parteparteatributo->usuario_id = Yii::$app->user->id;
					$parteparteatributo->fecha_creacion = date('Y-m-d H:i:s');
					$parteparteatributo->activate = 1;
					if(!$parteparteatributo->save()){
						// echo "<pre>";print_r($parteparteatributo->getErrors());
						Yii::error("No se pudo guardar la parteparteatributo DESCUE: " . print_r($parteparteatributo->getErrors(), true), "error", "application.controller.ParteController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($activo->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}
				}
			}

			//-------------------------- SE CARGA HOJA REQUISITO ALMACENAMIENTO
			$requisitoalmacenamiento = RequisitoAlmacenamiento::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_requisito_almacenamiento = [];
			foreach($requisitoalmacenamiento AS $data){
				$array_requisito_almacenamiento[strtoupper($data->codigo)] = $data->id_requisito_almacenamiento;
			}

			// echo "<pre>";print_r($info[2]);
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja3 = 4;
			foreach($info[2] AS $key => $data){
				$i=0;
				foreach($data AS $valores){
					if($i < $cantidad_columnas_validas_hoja3){
						if(trim($valores) || $valores == 0){
							$array_data[$key][$i] = trim($valores);
						}
					}
					$i++;
				}
			}
			// echo "<pre>array_data = ";print_r($array_data);die;

			foreach($array_data AS $valores){
				if(!$valores[0] || !$valores[1] || !$valores[2] || !$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em>, marca <em class = "text-danger"><u>'.$valores[1].'</u></em> y extensión <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "requisito almacenamiento" no es válida.';
				}

				if(!$valores[3] || !$array_requisito_almacenamiento[strtoupper($valores[3])]){
					$array_errores_archivo[] = 'El requisito almacenamiento de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "requisito almacenamiento" no es válido.';
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}
				
				$partemarcarequisitoalmacenamiento = new ParteMarcaRequisitoAlmacenamiento();
				$partemarcarequisitoalmacenamiento->id_parte_marca = $array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])];
				$partemarcarequisitoalmacenamiento->id_requisito_almacenamiento = $array_requisito_almacenamiento[strtoupper($valores[3])];
				$partemarcarequisitoalmacenamiento->usuario_id = Yii::$app->user->id;
				$partemarcarequisitoalmacenamiento->fecha_creacion = date('Y-m-d H:i:s');
				$partemarcarequisitoalmacenamiento->activate = 1;
				if(!$partemarcarequisitoalmacenamiento->save()){
					// echo "<pre>";print_r($partemarcarequisitoalmacenamiento->getErrors());
					Yii::error("No se pudo guardar el partemarcarequisitoalmacenamiento: " . print_r($partemarcarequisitoalmacenamiento->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($partemarcarequisitoalmacenamiento->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}
			}

			//-------------------------- SE CARGA HOJA LUGAR FABRICACIÓN
			$localidad = Localidad::find()
				->where('activate=:activate', [':activate' => 1])
			->All();
			$array_localidad = [];
			foreach($localidad AS $data){
				$array_localidad[strtoupper($data->codigo)] = $data->id_localidad;
			}
		
			// echo "<pre>";print_r($info[3]);
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja4 = 4;
			foreach($info[3] AS $key => $data){
				$i=0;
				foreach($data AS $valores){
					if($i < $cantidad_columnas_validas_hoja4){
						if(trim($valores) || $valores == 0){
							$array_data[$key][$i] = trim($valores);
						}
					}
					$i++;
				}
			}
			// echo "<pre>array_data = ";print_r($array_data);die;

			foreach($array_data AS $valores){
				if(!$valores[0] || !$valores[1] || !$valores[2] || !$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em>, marca <em class = "text-danger"><u>'.$valores[1].'</u></em> y extensión <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "lugar fabricación" no es válida.';
				}
				
				if(!$valores[3] || !$array_localidad[strtoupper($valores[3])]){
					$array_errores_archivo[] = 'La localidad de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "lugar fabricación" no es válida.';
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}			

				$lugarfabricacionparte = new LugarFabricacionParte();
				$lugarfabricacionparte->id_parte_marca = $array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])];
				$lugarfabricacionparte->id_localidad = $array_localidad[strtoupper($valores[3])];
				$lugarfabricacionparte->usuario_id = Yii::$app->user->id;
				$lugarfabricacionparte->fecha_creacion = date('Y-m-d H:i:s');
				$lugarfabricacionparte->activate = 1;
				if(!$lugarfabricacionparte->save()){
					// echo "<pre>";print_r($lugarfabricacionparte->getErrors());
					Yii::error("No se pudo guardar el lugarfabricacionparte: " . print_r($lugarfabricacionparte->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($lugarfabricacionparte->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}
			}

			//-------------------------- SE CARGA MATERIAL FABRICACIÓN
			$materialfabricacion = MaterialFabricacion::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
			->All();
			$array_material_fabricacion = [];
			foreach($materialfabricacion AS $data){
				$array_material_fabricacion[strtoupper($data->codigo)] = $data->id_material_fabricacion;
			}

			// echo "<pre>";print_r($info[4]);
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja5 = 5;
			foreach($info[4] AS $key => $data){
				$i=0;
				foreach($data AS $valores){
					if($i < $cantidad_columnas_validas_hoja5){
						if(trim($valores) || $valores == 0){
							$array_data[$key][$i] = trim($valores);
						}
					}
					$i++;
				}
			}
			// echo "<pre>array_data = ";print_r($array_data);die;

			foreach($array_data AS $valores){
				if(!$valores[0] || !$valores[1] || !$valores[2] || !$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em>, marca <em class = "text-danger"><u>'.$valores[1].'</u></em> y extensión <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "material fabricación" no es válida.';
				}

				if(!$valores[3] || !$array_material_fabricacion[strtoupper($valores[3])]){
					$array_errores_archivo[] = 'El material fabricación de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "material fabricación" no es válido.';
				}

				if(!$valores[4] || !is_numeric($valores[4])){
					$array_errores_archivo[] = 'La información de la columna valor porcentaje material fabricación <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "material fabricación" no es válida.';
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}	
				
				$partemarcamaterialfabricacion = new ParteMarcaMaterialFabricacion();
				$partemarcamaterialfabricacion->id_parte_marca = $array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1].'-'.strtoupper($valores[2]))];
				$partemarcamaterialfabricacion->id_material_fabricacion = $array_material_fabricacion[strtoupper($valores[3])];
				$partemarcamaterialfabricacion->valor_porcentaje = $valores[4];
				$partemarcamaterialfabricacion->usuario_id = Yii::$app->user->id;
				$partemarcamaterialfabricacion->fecha_creacion = date('Y-m-d H:i:s');
				$partemarcamaterialfabricacion->activate = 1;
				if(!$partemarcamaterialfabricacion->save()){
					// echo "<pre>";print_r($partemarcamaterialfabricacion->getErrors());
					Yii::error("No se pudo guardar la partemarcamaterialfabricacion: " . print_r($partemarcamaterialfabricacion->getErrors(), true), "error", "application.controller.ParteController");
					$array_errores_archivo = [];
					foreach($partemarcamaterialfabricacion->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}
			}

			//-------------------------- SE CARGA HOJA CONSECUCIÓN PARTE
			$proveedor = Proveedor::find()
				->where('activate=:activate', [':activate' => 1])
			->All();
			$array_proveedor = [];
			foreach($proveedor AS $data){
				$array_proveedor[strtoupper($data->codigo)] = $data->id_proveedor;
			}

			// echo "<pre>";print_r($info[5]);
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja6 = 7;
			foreach($info[5] AS $key => $data){
				$i=0;
				foreach($data AS $valores){
					if($i < $cantidad_columnas_validas_hoja6){
						if(trim($valores) || $valores == 0){
							$array_data[$key][$i] = trim($valores);
						}
					}
					$i++;
				}
			}
			// echo "<pre>array_data = ";print_r($array_data);die;

			foreach($array_data AS $valores){
				if(!$valores[0] || !$valores[1] || !$valores[2] || !$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em>, marca <em class = "text-danger"><u>'.$valores[1].'</u></em> y extensión <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "Consecución Parte.';
				}
				
				if(!$valores[3] || !$array_localidad[strtoupper($valores[3])]){
					$array_errores_archivo[] = 'La localidad de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "Consecución Parte" no es válida.';
				}

				if(!$valores[4] || !$array_proveedor[strtoupper($valores[4])]){
					$array_errores_archivo[] = 'El proveedor de Código <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "Consecución Parte" no es válido.';
				}
				
				if(!$valores[5]){
					$array_errores_archivo[] = 'La información de la columna lugar consecución <em class = "text-danger"><u>'.$valores[5].'</u></em> en la hoja "Consecución Parte" no es válida.';
				}

				if(!$valores[6] || !is_numeric($valores[6])){
					$array_errores_archivo[] = 'La información de la columna tiempo respuesta(días) <em class = "text-danger"><u>'.$valores[6].'</u></em> en la hoja "Consecución Parte" no es válida.';
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}	
				
				$partemarcaubicacion = new ParteMarcaUbicacion();
				$partemarcaubicacion->parte_marca_id = $array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])];
				$partemarcaubicacion->localidad_id = $array_localidad[strtoupper($valores[3])];
				$partemarcaubicacion->id_proveedor = $array_proveedor[strtoupper($valores[4])];
				$partemarcaubicacion->lugar_consecucion = TRIM($valores[5]);
				$partemarcaubicacion->tiempo_respuesta = TRIM($valores[6]);
				$partemarcaubicacion->usuario_id = Yii::$app->user->id;
				$partemarcaubicacion->fecha_creacion = date('Y-m-d H:i:s');
				$partemarcaubicacion->activate = 1;
				if(!$partemarcaubicacion->save()){
					// echo "<pre>";print_r($partemarcaubicacion->getErrors());
					Yii::error("No se pudo guardar el partemarcaubicacion: " . print_r($partemarcaubicacion->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($partemarcaubicacion->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}
			}

			//-------------------------- SE CARGA HOJA PRESIONES RECOMENDADAS
			$tipoeje = TipoEje::find()
				->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->All();
			$array_tipo_eje = [];
			foreach($tipoeje AS $data){
				$array_tipo_eje[strtoupper($data->codigo)] = $data->id_tipo_eje;
			}
			
			// echo "<pre>";print_r($info[6]);
			// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
			$array_data = [];$cantidad_columnas_validas_hoja7 = 6;
			foreach($info[6] AS $key => $data){
				$i=0;
				foreach($data AS $valores){
					if($i < $cantidad_columnas_validas_hoja7){
						if(trim($valores) || $valores == 0){
							$array_data[$key][$i] = trim($valores);
						}
					}
					$i++;
				}
			}
			// echo "<pre>array_data = ";print_r($array_data); die;

			foreach($array_data AS $valores){
				if(!$valores[0] || !$valores[1] || !$valores[2] || !$array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])]){
					$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em>, marca <em class = "text-danger"><u>'.$valores[1].'</u></em> y extensión <em class = "text-danger"><u>'.$valores[2].'</u></em> en la hoja "presiones recomendadas" no es válida.';
				}

				if(!$valores[3] || !$array_tipo_eje[strtoupper($valores[3])]){
					$array_errores_archivo[] = 'El tipo eje de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> en la hoja "presiones recomendadas" no es válido.';
				}

				if(!$valores[4] || !$array_sistema_medida[strtoupper($valores[4])]){
					$array_errores_archivo[] = 'La unidad medida de Código <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "presiones recomendadas" no es válida.';
				}

				if(!$valores[5] || !is_numeric($valores[5])){
					$array_errores_archivo[] = 'La información de la columna valor <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "presiones recomendadas" no es válida.';
				}

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$partemarcatipoeje = new ParteMarcaTipoEje();
				$partemarcatipoeje->id_parte_marca = $array_partes_marcas_creadas[strtoupper($valores[0]).'-'.strtoupper($valores[1]).'-'.strtoupper($valores[2])];
				$partemarcatipoeje->id_tipo_eje = $array_tipo_eje[strtoupper($valores[3])];
				$partemarcatipoeje->id_sistema_medida = $array_sistema_medida[strtoupper($valores[4])];
				$partemarcatipoeje->valor = TRIM($valores[5]);
				$partemarcatipoeje->usuario_id = Yii::$app->user->id;
				$partemarcatipoeje->fecha_creacion = date('Y-m-d H:i:s');
				$partemarcatipoeje->activate = 1;
				if(!$partemarcatipoeje->save()){
					// echo "<pre>";print_r($partemarcatipoeje->getErrors());
					Yii::error("No se pudo guardar el partemarcatipoeje: " . print_r($partemarcatipoeje->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					$array_errores_archivo = [];
					foreach($partemarcatipoeje->getErrors() AS $data_errores){
						$array_errores_archivo[] = $data_errores[0];
					}
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo partes',
						'message' => json_encode($array_errores_archivo),
					]);
					exit;
				}
			}

			$transaction->commit();
			return $this->refresh();
		}

        $searchModel = new ParteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado partes',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
            'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
            'array_clasificacion_abc'=>$array_clasificacion_abc,
        ]);
    }

    /**
     * Displays a single Parte model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id, $errores_integracion_siesa = null)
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
                if($value['url'] == 'vehiculo')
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

            $Marcas = Marca::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte($id, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($id, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte($id, 3);

            $GrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_grupoinventario = [];
            foreach ($GrupoInventario as $key => $value) {
                $array_grupoinventario[$value['attributes']['id_grupo_inventario']] = $value['attributes']['nombre'];
            }

            $SubgrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NOT NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_subgrupoinventario = [];
            foreach ($SubgrupoInventario as $key => $value) {
                $array_subgrupoinventario[$value->grupo_inventario_padre_id][$value->id_grupo_inventario] = $value->nombre;
            }

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

			// Se ejecuta en este sitio porque se necesita al guardar la información
            $TipoEje = TipoEje::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy('nombre')
            ->All();
            $array_tipo_eje = [];
            foreach ($TipoEje as $key => $value) {
				$array_tipo_eje[$value->id_tipo_eje] = $value->nombre;
			}

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
             ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }

            $ClaseActivo = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $documento = Documento::find()
				// ->innerJoinWith('activo', 'activo.id_activo = documento.id_activo')
				->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50,51,52,53)", [":activate" => 1, ":id_parte" => $id])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_documento = [];
            foreach ($documento as $key => $value) {
                $array_documento[$value['attributes']['tipo']][] = [
                    "id_documento" => $value['attributes']['id_documento'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                ];
            }

            // Obtener nodo padre de la parte
            $EstructuraArbolPadre = EstructuraArbol::find()
				->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
			->One();

            $EstructuraArbol = EstructuraArbol::find()
                ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 3, 'id_estructura_arbol' => $model->id_estructura_arbol])
            ->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol[0] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento_externos = (new Consultas)->DocumentoExternoParte($id);
            $array_documento_externos = [];
            foreach ($documento_externos as $key => $value) {
                $array_documento_externos[$key] = $value['nombre'];
                if($value['asignado'])
                    $id_documento_asignado = $value['asignado'];
            }
 
            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
				$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
			}

			$clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
				$array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
			}

			// Consultar cantidad inventario.
			if(json_decode($this->actionInventario($model->id_parte))){
				foreach(json_decode($this->actionInventario($model->id_parte)) AS $id_datap => $datap){
					if(isset($datap->nombre)){
						$array_cantidad_inventario = '<em class = "text-danger">conexión a infomante no disponible</em>';
					}else{
						$array_cantidad_inventario[$id_datap]['cantidad'] = $datap->cantidad_inventario;
						$array_cantidad_inventario[$id_datap]['fuente_datos'] = $datap->fuente_datos?$datap->fuente_datos:'';
					}
				}
			}
			// echo "<pre>";print_r($array_cantidad_inventario);die('---');

            return $this->render('view', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle parte',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                'array_grupoinventario' => $array_grupoinventario,
                'array_subgrupoinventario' => $array_subgrupoinventario,
                // 'array_atributos_creacion' => (new Consultas)->AtributosPartes(1),
                // 'array_atributos_caracterizacion' => (new Consultas)->AtributosPartes(2),
                // 'array_atributos_clasificacion' => (new Consultas)->AtributosPartes(3),
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
				'array_politica_manto' => $array_politica,
                'array_marcas' => $array_marcas,
				'array_tipo_inventario_extension' => $array_tipo_inventario_extension,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'MarcaPartes' => (new Consultas)->MarcaPartes($id, 1),
				'array_tipo_eje' => $array_tipo_eje,
                'array_cantidad_inventario' => $array_cantidad_inventario,
                'array_documento' => $array_documento,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'id_nodo_padre' => isset($EstructuraArbolPadre['estructura_arbol_padre_id'])?$EstructuraArbolPadre['estructura_arbol_padre_id']:'',
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'array_documento_externos' => $array_documento_externos,
                'id_documento_asignado' => isset($id_documento_asignado)?$id_documento_asignado:null,
                'permisos' => $permisos,
				'array_clasificacion_abc'=>$array_clasificacion_abc,
				'errores_integracion_siesa' => $errores_integracion_siesa,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo Visualizar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Creates a new Parte model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        try{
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

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

			// Se ejecuta en este sitio porque se necesita al guardar la información
            $TipoEje = TipoEje::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy('nombre')
            ->All();
            $array_tipo_eje = [];
            foreach ($TipoEje as $key => $value) {
				$array_tipo_eje[$value->id_tipo_eje] = $value->nombre;
			}

            $model = new Parte();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                // echo "<pre>";print_r(Yii::$app->request->post());
                // echo "<pre>";print_r($_FILES);die;
                if($model->save()){
                    // Si se digita el nombre del padre
                    if(Yii::$app->request->post('nombre_nodo')){
                        // Validar que el nodo empresa no exista
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                            ->One();
                        $lista_estructura_arbol = [];
                        if(!$EstructuraArbol){
                            // Se crea nodo que representa la parte
                            $array_data = [
                                'nombre' =>Yii::$app->user->identity->empresa,
                                'orden' => 1,
                                'estructura_arbol_padre_id' => 0,
                                'clase_original_id' => 1,
                                'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                'id_arbol' => 3
                            ];

                            $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        }

                        // Se crea nodo digitado
                        $array_data = [
                            'nombre' => Yii::$app->request->post('nombre_nodo'),
                            'orden' => 1,
                            'estructura_arbol_padre_id' => isset($EstructuraArbol['id_estructura_arbol'])?$EstructuraArbol['id_estructura_arbol']:$id_arbol_creado,
                            'clase_original_id' => 0,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

						// Actualizar taxonomia
						EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($id_arbol_creado)))], 'id_estructura_arbol = '.$id_arbol_creado);


                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => 1,
                            'estructura_arbol_padre_id' => $id_arbol_creado,
                            'clase_original_id' => $model->id_parte,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => Yii::$app->request->post('parte_attr21')?Yii::$app->request->post('parte_attr21'):0,
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                        // exit("digitado");
                    }

                    // Se elije un padre de la lista de existentes
                    $id = Yii::$app->request->post('Parte')['id_estructura_arbol'];
                    if($id){
                        // Si el nodo origen que es la empresa
                        if($id == 1){
                            // Validar que el nodo empresa no exista
                            $EstructuraArbol = EstructuraArbol::find()
                                ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                                ->One();
                            $lista_estructura_arbol = [];
                            if(!$EstructuraArbol){
                                $array_data = [
                                    'nombre' =>Yii::$app->user->identity->empresa,
                                    'orden' => $id,
                                    'estructura_arbol_padre_id' => 0,
                                    'clase_original_id' => 0,
                                    'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                    'id_arbol' => 3
                                ];
                                $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                                EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                            }
                            $id_arbol_creado = isset($id_arbol_creado)?$id_arbol_creado:$EstructuraArbol['id_estructura_arbol'];
                        }

                        // Obtener el valor orden del ultimo nodo ordenado del padre elegido
                        $orden = EstructuraArbol::find()
                            ->where("id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", ["id_arbol" => 3, 'estructura_arbol_padre_id' => $model->id_estructura_arbol])
                            ->max('orden');

                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => $orden+1,
                            'estructura_arbol_padre_id' => isset($id_arbol_creado)?$id_arbol_creado:$id,
                            'clase_original_id' => $model->id_parte,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0,
                        ];
                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                    }

                    // Se envia padre en blanco
                    if(!Yii::$app->request->post('nombre_nodo') && !Yii::$app->request->post('Parte')['id_estructura_arbol']){
                        // Validar que el nodo empresa no exista
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                        ->One();
                        $lista_estructura_arbol = [];
                        if(!$EstructuraArbol){
                            // Se crea nodo origen que es la empresa
                            $array_data = [
                                'nombre' =>Yii::$app->user->identity->empresa,
                                'orden' => 1,
                                'estructura_arbol_padre_id' => 0,
                                'clase_original_id' => 0,
                                'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                'id_arbol' => 3
                            ];

                            $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        }

                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => 1,
                            'estructura_arbol_padre_id' =>  isset($EstructuraArbol['id_estructura_arbol'])?$EstructuraArbol['id_estructura_arbol']:$id_arbol_creado,
                            'clase_original_id' => 1,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0,
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                    }

                    DocumentoExternoParte::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);
                    if(Yii::$app->request->post('documentos_externos')){
                        $documento_externo = new DocumentoExternoParte();
                        $documento_externo->id_parte = $model->id_parte;
                        $documento_externo->id_documento_externo = Yii::$app->request->post('documentos_externos');
                        $documento_externo->usuario_id = Yii::$app->user->id;
                        $documento_externo->fecha_creacion = date('Y-m-d H:i:s');
                        $documento_externo->activate = 1;
                        if(!$documento_externo->save()){
                            Yii::error("No se pudo crear la documento_externo: " . print_r($documento_externo->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                        }
                    }

                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta icono de la parte
                    if ($model->icono && $archivo['icono']['tmp_name']) {
                        $nombre_archivo = 'icono_parte_'.$model->id_parte.'.'.pathinfo($archivo['icono']['name'], PATHINFO_EXTENSION);
                        $model->icono = UploadedFile::getInstanceByName('icono');
                        $model->icono->saveAs('img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
                        $model->icono = $nombre_archivo;
                        $model->save();
                    }

                    // Se inserta archivo explosion
                    if ($archivo['explosion']['tmp_name']) {
                        $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_explosion.'.pathinfo($archivo['explosion']['name'], PATHINFO_EXTENSION);
                        $explosion = new Documento();
                        $explosion->nombre = UploadedFile::getInstanceByName('explosion');
                        $explosion->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                        $explosion->nombre = $nombre_archivo;
                        $explosion->descripcion = trim(Yii::$app->request->post('text_explosion'));
                        $explosion->tipo = 50;
                        $explosion->usuario_id = Yii::$app->user->id;
                        $explosion->id_parte = $model->id_parte;
                        if(!$explosion->save()){
                            Yii::error("No se pudo guardar el archivo explosion: " . print_r($explosion->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo explosion'));
                            exit;
                        }
                    }

                    // Borrar todos los atributos guardados
                    ParteParteAtributo::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);

                    $lista_atributos_creacion = (new Consultas)->AtributosParte($model->id_parte, 1);
                    foreach ($lista_atributos_creacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        // if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        // }
                    }

                    $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($model->id_parte, 2);

                    $lista_atributos_clasificacion = (new Consultas)->AtributosParte($model->id_parte, 3);
                    foreach ($lista_atributos_clasificacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        // if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        // }
                    }

                    // Guardar marcas de la parte
                    $ind=1;
                    $marca = 'marca_'.$ind.'_marca';
					$codigo_barras = 'marca_'.$ind.'_codigo_barras';
                    $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
					$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
					$tipo_inventario_extension = 'marca_'.$ind.'_tipo_inventario_extension';
                    $tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
                    $dispo_final = 'marca_'.$ind.'_dispo_final';
                    $contaminante = 'marca_'.$ind.'_contaminante';
                    $unidad_medida = 'marca_'.$ind.'_unid_medi';
                    $valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
                    $valor_limite = 'marca_'.$ind.'_valor_limite';
                    $unidad_medida_garantia = 'marca_'.$ind.'_unidad_medi_gar';
                    $valor_garantia = 'marca_'.$ind.'_valor_garantia';

                    $lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
                    $tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
                    $localidad = 'marca_'.$ind.'_id_localidad';
                    $proveedor = 'marca_'.$ind.'_id_proveedor';
                    $requ_alma = 'marca_'.$ind.'_requ_alma';

                    $caducidad = 'marca_'.$ind.'_caducidad';
                    $calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
                    $intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
                    $intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
                    $clase_activo = 'marca_'.$ind.'_clase_activo';
                    $modelo = 'marca_'.$ind.'_modelo';

                    $tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

                    $mate_fabr = 'marca_'.$ind.'_mate_fabr';
                    $luga_fabr = 'marca_'.$ind.'_luga_fabr';

                    $file_apariencia = 'marca_'.$ind.'_file_apariencia';
                    $text_apariencia = 'marca_'.$ind.'_text_apariencia';
                    $file_plano = 'marca_'.$ind.'_file_plano';
                    $text_plano = 'marca_'.$ind.'_text_plano';
                    $file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
                    $text_especificaciones = 'marca_'.$ind.'_text_especificaciones';

					if(Yii::$app->request->post($marca)){
						while (Yii::$app->request->post($marca)) {
							// Guardar las marcas por parte
							$ParteMarca = new ParteMarca();
							$ParteMarca->parte_id = $model->id_parte;
							$ParteMarca->marca_id = Yii::$app->request->post($marca);
							$ParteMarca->referencia_alterna = TRIM(Yii::$app->request->post($referencia_alterna));
							$ParteMarca->descripcion_extension = TRIM(Yii::$app->request->post($descripcion_extension));
							$ParteMarca->id_tipo_embalaje = Yii::$app->request->post($tipo_embalaje);
							$ParteMarca->id_disposicion_final = Yii::$app->request->post($dispo_final);
							$ParteMarca->contaminante_id = Yii::$app->request->post($contaminante);
							$ParteMarca->unidad_medida_id = Yii::$app->request->post($unidad_medida);
							$ParteMarca->valor_nuevo = Yii::$app->request->post($valor_nuevo);
							$ParteMarca->valor_limite = Yii::$app->request->post($valor_limite);
							$ParteMarca->unidad_medida_garantia = Yii::$app->request->post($unidad_medida_garantia);
							$ParteMarca->valor_garantia = Yii::$app->request->post($valor_garantia);
							$ParteMarca->id_clase_activo = Yii::$app->request->post($clase_activo);
							$ParteMarca->id_modelo = Yii::$app->request->post($modelo);
							$ParteMarca->valor_impuesto = 0;
							$ParteMarca->usuario_id = Yii::$app->user->id;
							$ParteMarca->fecha_creacion = date('Y-m-d H:i:s');
							$ParteMarca->original = ($ind==1)?1:0;
							$ParteMarca->activate = 1;
							if(!$ParteMarca->save()){
								Yii::error("No se pudo crear la ParteMarca: " . print_r($ParteMarca->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}

							// Guardar los materiales de fabricación
							if(Yii::$app->request->post($mate_fabr)){
								foreach (Yii::$app->request->post($mate_fabr) as $key1 => $vaLMat_fabr) {
									$ParteMarcaMaterialFabricacion = new ParteMarcaMaterialFabricacion();
									$ParteMarcaMaterialFabricacion->id_parte_marca = $ParteMarca->id_parte_marca;
									$ParteMarcaMaterialFabricacion->id_material_fabricacion = $vaLMat_fabr;
									$ParteMarcaMaterialFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcaMaterialFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcaMaterialFabricacion->activate = 1;

									$valor_porcentaje = 0;
									if(Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr))
										$valor_porcentaje = Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr);

									$ParteMarcaMaterialFabricacion->valor_porcentaje = $valor_porcentaje;

									if(!$ParteMarcaMaterialFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcaMaterialFabricacion: " . print_r($ParteMarcaMaterialFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar los lugares de fabricación
							if(Yii::$app->request->post($luga_fabr)){
								foreach (Yii::$app->request->post($luga_fabr) as $key1 => $vaLug_fabr) {
									$ParteMarcLugarFabricacion = new LugarFabricacionParte();
									$ParteMarcLugarFabricacion->id_parte_marca = $ParteMarca->id_parte_marca;
									$ParteMarcLugarFabricacion->id_localidad = $vaLug_fabr;
									$ParteMarcLugarFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcLugarFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcLugarFabricacion->activate = 1;
									if(!$ParteMarcLugarFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcLugarFabricacion: " . print_r($ParteMarcLugarFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar ciudades de las marcas de la parte
							$count1 = count(Yii::$app->request->post($localidad) ?? []);
							$count2 = count(Yii::$app->request->post($proveedor) ?? []);
							if($count1 > $count2){
								if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
									foreach (Yii::$app->request->post($localidad) as $key1 => $vaLocalidad) {
										$id_localidad = $vaLocalidad;
										foreach (Yii::$app->request->post($proveedor) as $key2 => $vaLProveedor) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
											$ParteMarcaUbicacion->parte_marca_id = $ParteMarca->id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $id_localidad;  
											$ParteMarcaUbicacion->id_proveedor = $vaLProveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-1: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}else{
								if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
									foreach (Yii::$app->request->post($proveedor) as $key1 => $vaLProveedor) {
										$id_proveedor = $vaLProveedor;
										foreach (Yii::$app->request->post($localidad) as $key2 => $vaLocalidad) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
											$ParteMarcaUbicacion->parte_marca_id = $ParteMarca->id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $vaLocalidad;  
											$ParteMarcaUbicacion->id_proveedor = $id_proveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-2: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}

							// Guardar los requisitos de almacenamiento
							if(Yii::$app->request->post($requ_alma)){
								foreach (Yii::$app->request->post($requ_alma) as $key1 => $vaLRequ_alma) {
									$RequisitosAlm = new ParteMarcaRequisitoAlmacenamiento();
									$RequisitosAlm->id_requisito_almacenamiento = $vaLRequ_alma;
									$RequisitosAlm->id_parte_marca = $ParteMarca->id_parte_marca;
									$RequisitosAlm->usuario_id = Yii::$app->user->id;
									$RequisitosAlm->fecha_creacion = date('Y-m-d H:i:s');
									$RequisitosAlm->activate = 1;
									if(!$RequisitosAlm->save()){
										Yii::error("No se pudo crear la ParteMarcaRequisitoAlmacenamiento: " . print_r($RequisitosAlm->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar las tipos ejes por id_partes marca
							foreach ($TipoEje as $key => $value) {
								// echo "==>".Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje);
								// echo "==>".Yii::$app->request->post('marca_'.$ind.'_presion_uso_llanta'.$value->id_tipo_eje);
								// echo "\n\n";
								if(Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje)){
									$ParteMarcaTipoEje = new ParteMarcaTipoEje();
									$ParteMarcaTipoEje->id_tipo_eje = $value->id_tipo_eje;
									$ParteMarcaTipoEje->id_sistema_medida = Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje);
									$ParteMarcaTipoEje->id_parte_marca = $ParteMarca->id_parte_marca;
									$ParteMarcaTipoEje->valor = Yii::$app->request->post('marca_'.$ind.'_presion_uso_llanta'.$value->id_tipo_eje);
									$ParteMarcaTipoEje->usuario_id = Yii::$app->user->id;
									$ParteMarcaTipoEje->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcaTipoEje->activate = 1;							
									if(!$ParteMarcaTipoEje->save()){
										Yii::error("No se pudo crear la ParteMarcaTipoEje: " . print_r($ParteMarcaTipoEje->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							$ParteTmaestra = new ParteMarcaRelacionTmaestra();
							$ParteTmaestra->id_tipo_fabricacion = Yii::$app->request->post($tipo_fabricacion);
							$ParteTmaestra->id_parte_marca = $ParteMarca->id_parte_marca;
							$ParteTmaestra->id_calidad_repuesto = Yii::$app->request->post($calidad_repuesto);
							$ParteTmaestra->id_intervalo_peso = Yii::$app->request->post($intervalo_peso);
							$ParteTmaestra->id_intervalo_volumen = Yii::$app->request->post($intervalo_volumen);
							$ParteTmaestra->caducidad = Yii::$app->request->post($caducidad);
							$ParteTmaestra->usuario_id = Yii::$app->user->id;
							$ParteTmaestra->fecha_creacion = date('Y-m-d H:i:s');
							$ParteTmaestra->activate = 1;
							if(!$ParteTmaestra->save()){
								Yii::error("No se pudo crear la ParteTmaestra: " . print_r($ParteTmaestra->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}

							foreach ($lista_atributos_caracterizacion as $key0 => $data) {
								foreach ($data as $key => $value) {
									if($ind == 1){
										$atributo = 'parte_attr'.$key;
									}else{
										$atributo = 'marca_'.$ind.'_parte_attr'.$key;
									}

									// if(Yii::$app->request->post($atributo)){
										$ParteParteAtributo = new ParteParteAtributo();
										$ParteParteAtributo->id_parte_atributo = $key;
										$ParteParteAtributo->id_parte = $model->id_parte;
										$ParteParteAtributo->id_parte_marca = $ParteMarca->id_parte_marca;
										$ParteParteAtributo->valor = Yii::$app->request->post($atributo)?Yii::$app->request->post($atributo):null;
										$ParteParteAtributo->creador = 1;
										$ParteParteAtributo->usuario_id = Yii::$app->user->id;
										$ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
										$ParteParteAtributo->activate = 1;
										if(!$ParteParteAtributo->save()){
											Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
											$transaction->rollback();
										}
									// }
								}
							}

							// Se inserta archivo file_apariencia marca
							if ($archivo[$file_apariencia]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_apariencia_'.$ind.'.'.pathinfo($archivo[$file_apariencia]['name'], PATHINFO_EXTENSION);
								$model_file_apariencia = new Documento();
								$model_file_apariencia->nombre = UploadedFile::getInstanceByName($file_apariencia);
								$model_file_apariencia->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_apariencia->nombre = $nombre_archivo;
								$model_file_apariencia->descripcion = trim(Yii::$app->request->post($text_apariencia));
								$model_file_apariencia->tipo = 51;
								$model_file_apariencia->usuario_id = Yii::$app->user->id;
								$model_file_apariencia->id_parte = $model->id_parte;
								$model_file_apariencia->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_apariencia->save()){
									Yii::error("No se pudo guardar el archivo model_file_apariencia: " . print_r($model_file_apariencia->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_apariencia'));
									exit;
								}
							}

							// Se inserta archivo file_especificaciones marca
							if ($archivo[$file_especificaciones]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_especificaciones_'.$ind.'.'.pathinfo($archivo[$file_especificaciones]['name'], PATHINFO_EXTENSION);
								$model_file_especificaciones = new Documento();
								$model_file_especificaciones->nombre = UploadedFile::getInstanceByName($file_especificaciones);
								$model_file_especificaciones->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_especificaciones->nombre = $nombre_archivo;
								$model_file_especificaciones->descripcion = trim(Yii::$app->request->post($text_especificaciones));
								$model_file_especificaciones->tipo = 52;
								$model_file_especificaciones->usuario_id = Yii::$app->user->id;
								$model_file_especificaciones->id_parte = $model->id_parte;
								$model_file_especificaciones->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_especificaciones->save()){
									Yii::error("No se pudo guardar el archivo model_file_especificaciones: " . print_r($model_file_especificaciones->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_especificaciones'));
									exit;
								}
							}

							// Se inserta archivo file_plano marca
							if ($archivo[$file_plano]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_plano_'.$ind.'.'.pathinfo($archivo[$file_plano]['name'], PATHINFO_EXTENSION);
								$model_file_plano = new Documento();
								$model_file_plano->nombre = UploadedFile::getInstanceByName($file_plano);
								$model_file_plano->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_plano->nombre = $nombre_archivo;
								$model_file_plano->descripcion = trim(Yii::$app->request->post($text_plano));
								$model_file_plano->tipo = 53;
								$model_file_plano->usuario_id = Yii::$app->user->id;
								$model_file_plano->id_parte = $model->id_parte;
								$model_file_plano->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_plano->save()){
									Yii::error("No se pudo guardar el archivo model_file_plano: " . print_r($model_file_plano->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_plano'));
									exit;
								}
							}

							$ind++;
							$marca = 'marca_'.$ind.'_marca';
							$codigo_barras = 'marca_'.$ind.'_codigo_barras';
							$referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
							$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';

							$tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
							$dispo_final = 'marca_'.$ind.'_dispo_final';
							$contaminante = 'marca_'.$ind.'_contaminante';
							$unidad_medida = 'marca_'.$ind.'_unid_medi';
							$valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
							$valor_limite = 'marca_'.$ind.'_valor_limite';
							$unidad_medida_garantia = 'marca_'.$ind.'_unidad_medi_gar';
							$valor_garantia = 'marca_'.$ind.'_valor_garantia';

							$lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
							$tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
							$localidad = 'marca_'.$ind.'_id_localidad';
							$proveedor = 'marca_'.$ind.'_id_proveedor';
							$requ_alma = 'marca_'.$ind.'_requ_alma';

							$caducidad = 'marca_'.$ind.'_caducidad';
							$calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
							$intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
							$intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
							$clase_activo = 'marca_'.$ind.'_clase_activo';
							$modelo = 'marca_'.$ind.'_modelo';
							
							$tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

							$mate_fabr = 'marca_'.$ind.'_mate_fabr';
							$luga_fabr = 'marca_'.$ind.'_luga_fabr';

							$file_apariencia = 'marca_'.$ind.'_file_apariencia';
							$text_apariencia = 'marca_'.$ind.'_text_apariencia';
							$file_plano = 'marca_'.$ind.'_file_plano';
							$text_plano = 'marca_'.$ind.'_text_plano';
							$file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
							$text_especificaciones = 'marca_'.$ind.'_text_especificaciones';
						}
					}
                }else{
                    Yii::error("No se pudo crear la parte: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                    $transaction->rollback();
                }

				$array_errores_siesa = null;
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					$result = $this->guardadoExterno($model->id_parte, Yii::$app->request->post());
					// echo "<pre>accion en siesa = ";print_r($result);
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($result ?? []);
					if($count > 0){
						// echo "<pre>";print_r(json_encode($result));die;
						$array_errores_siesa = base64_encode(json_encode($result));
					}
				}

				$this->cachear();

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_parte, 'errores_integracion_siesa' => $array_errores_siesa]);
            }

            // $array_grupoinventario = (new Consultas)->GrupoInventario(1);

            $GrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_grupoinventario = [];
            foreach ($GrupoInventario as $key => $value) {
                $array_grupoinventario[$value['attributes']['id_grupo_inventario']] = $value['attributes']['nombre'];
            }

            $SubgrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NOT NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_subgrupoinventario = [];
            foreach ($SubgrupoInventario as $key => $value) {
                $array_subgrupoinventario[$value->grupo_inventario_padre_id][$value->id_grupo_inventario] = $value->nombre;
            }

            $CuentaContable = CuentaContable::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_cuenta_contable = [];
            foreach ($CuentaContable as $key => $value) {
                $array_cuenta_contable[$value['attributes']['id_cuenta_contable']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
            }

            $TipoInventario = TipoInventario::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_tipo_inventario = [];
            foreach ($TipoInventario as $key => $value) {
                $array_tipo_inventario[$value->id_tipo_inventario] = $value->codigo.' - '.$value->nombre;
            }

            $TipoRepuestoInventario = TipoRepuestoInventario::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_tipo_repuesto_inventario = [];
            foreach ($TipoRepuestoInventario as $key => $value) {
                $array_tipo_repuesto_inventario[$value->id_tipo_repuesto_inventario] = $value->codigo.' - '.$value->nombre;
            }

            $GrupoImpositivo = GrupoImpositivo::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_grupo_impositivo = [];
            foreach ($GrupoImpositivo as $key => $value) {
                $array_grupo_impositivo[$value->id_grupo_impositivo] = $value->codigo.' - '.$value->nombre;
            }

            $Marcas = Marca::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte(null, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte(null, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte(null, 3);

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

            // $calidad_repuesto = CalidadRepuesto::find()
                // ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            // ->all();
            // $lista_calidad_repuesto = [];
            // foreach ($calidad_repuesto as $key => $value) {
                // $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            // }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy('orden')
			->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }

            $ClaseActivo = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $EstructuraArbol = EstructuraArbol::find()
				->where("activate=:activate AND id_arbol=:id_arbol", [":activate" => 1, "id_arbol" => 3])
			->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol['1'] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento = DocumentoExterno::find()
                ->leftJoin('documento_externo_parte', 'documento_externo_parte.id_documento_externo = documento_externo.id_documento_externo')
                ->where("documento_externo.activate=:activate AND id_clasificacion = 1", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_documento_externos = [];
            foreach ($documento as $key => $value) {
                $array_documento_externos[$value['attributes']['id_documento_externo']] = $value['attributes']['nombre'];
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
				$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
			}

            $clasificacion_abc = ClasificacionAbc::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
				$array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
			}

            $seriales = Seriales::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_seriales = [];
			foreach ($seriales as $key => $value) {
				$array_seriales[$value->id_serial] = $value->nombre;
			}

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear parte',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                'array_grupoinventario' => $array_grupoinventario,
                'array_subgrupoinventario' => $array_subgrupoinventario,
				'array_cuenta_contable' => $array_cuenta_contable,
				'array_tipo_inventario' => $array_tipo_inventario,
				'array_tipo_repuesto_inventario' => $array_tipo_repuesto_inventario,
				'array_grupo_impositivo' => $array_grupo_impositivo,
				'array_politica_manto' => $array_politica,
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
                'array_marcas' => $array_marcas,
                'array_tipo_inventario_extension' => $array_tipo_inventario_extension,
				'array_tipo_eje' => $array_tipo_eje,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'usuario_creador' => null,
                'array_documento_externos' => $array_documento_externos,
				'array_seriales' => $array_seriales,
                'permisos' => $permisos,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'array_clasificacion_abc'=>$array_clasificacion_abc,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }   
    }

    /**
     * Updates an existing Parte model.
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
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

			// Se ejecuta en este sitio porque se necesita al guardar la información
            $TipoEje = TipoEje::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy('nombre')
            ->All();
            $array_tipo_eje = [];
            foreach ($TipoEje as $key => $value) {
				$array_tipo_eje[$value->id_tipo_eje] = $value->nombre;
			}

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

                // Se obtiene  id_estructura_arbol actual
                $parte = Parte::find()
					->where("id_parte=:id_parte", [":id_parte" => $model->id_parte])
                ->One();
                // echo "<pre>";print_r($parte);die;
                $id_estructura_arbol_parte = isset($parte['id_estructura_arbol'])?$parte['id_estructura_arbol']:null;

                if($model->save()){
                    // Se actualiza nombre en el arbol de taxonomía
                    EstructuraArbol::updateAll(['nombre' => $model->nombre], 'id_estructura_arbol = '.$id_estructura_arbol_parte);

					// // Actualizar taxonomia. NO se debe hacer aca porque la parte esta clonada y es diferente de acuerdo al arbol de la rama.
					// $datataxonomia = (new Consultas)->taxonomiaNodo($id_estructura_arbol_parte);
					// // echo "<pre>";print_r($datataxonomia);die;
					// if($datataxonomia){
						// EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse($datataxonomia))], 'id_estructura_arbol = '.$id_estructura_arbol_parte);
					// }

                    // Si se digita el nombre del padre
                    if(Yii::$app->request->post('nombre_nodo')){
                        // Se crea nodo digitado
                        $array_data = [
                            'nombre' => Yii::$app->request->post('nombre_nodo'),
                            'orden' => 1,
                            'estructura_arbol_padre_id' => 1,
                            'clase_original_id' => 0,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' =>  $id_arbol_creado], 'id_estructura_arbol = '.$id_estructura_arbol_parte);
                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
                    }

                    // Se elije un padre de la lista de existentes
                    $id = Yii::$app->request->post('Parte')['id_estructura_arbol'];
                    if($id){
						// die('--'.$id_estructura_arbol_parte);
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $model->id_estructura_arbol, 'activate' => 1, 'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0], 'id_estructura_arbol = '.$id_estructura_arbol_parte);

						// Actualizar nombre de la parte en el arbol taxonomico
						EstructuraArbol::updateAll(['nombre' => $model->nombre], 'id_estructura_arbol = '.$id_estructura_arbol_parte.' OR id_estructura_arbol_clon = '.$id_estructura_arbol_parte);

						// Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
					}

                    // Se envia padre en blanco
                    if(!Yii::$app->request->post('nombre_nodo') && !Yii::$app->request->post('Parte')['id_estructura_arbol']){
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                        ->One();
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $EstructuraArbol['id_estructura_arbol'], 'activate' => 1, 'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0], 'id_estructura_arbol = '.$id_estructura_arbol_parte);
                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
                    }

                    DocumentoExternoParte::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);
                    if(Yii::$app->request->post('documentos_externos')){
                        $documento_externo = new DocumentoExternoParte();
                        $documento_externo->id_parte = $model->id_parte;
                        $documento_externo->id_documento_externo = Yii::$app->request->post('documentos_externos');
                        $documento_externo->usuario_id = Yii::$app->user->id;
                        $documento_externo->fecha_creacion = date('Y-m-d H:i:s');
                        $documento_externo->activate = 1;
                            if(!$documento_externo->save()){
                            Yii::error("No se pudo crear la documento_externo: " . print_r($documento_externo->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                        }
                    }
	
                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta icono de la parte
                    if ($model->icono && !empty($archivo['icono']['tmp_name'])) {
                        $nombre_archivo = 'icono_parte_'.$model->id_parte.'.'.pathinfo($archivo['icono']['name'], PATHINFO_EXTENSION);
                        $model->icono = UploadedFile::getInstanceByName('icono');
                        // $model->icono->saveAs('img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
						$model->icono->saveAs('uploads/partes/iconos/'.$nombre_archivo);
                        $model->icono = $nombre_archivo;
                        $model->save();
					}
				
					if (!$model->icono) {
						$model->icono = null;
						$model->save();
					}

                    // Se usa este campo porque fileinput no funciona cuando se envia con archivo ya cargado
                    if(Yii::$app->request->post('archivo_explosion') == 1 && !empty($archivo['explosion']['tmp_name'])){
                        // Borrar documentos
                        $documento = Documento::find()
                            ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50)", [":activate" => 1, ":id_parte" => $model->id_parte])
                            ->orderBy(['nombre' => SORT_ASC])
                        ->All();
                        $array_documento = [];
                        foreach ($documento as $key => $value) {
                            $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                            if(file_exists ($nombre_fichero ))
                                unlink($nombre_fichero);
                        }
                        Documento::deleteAll('id_parte=:id_parte AND tipo=:tipo', [':id_parte' => $model->id_parte, ':tipo' => '50']);

                        // Se inserta archivo explosion
                        if ($archivo['explosion']['tmp_name']) {
                            $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_explosion.'.pathinfo($archivo['explosion']['name'], PATHINFO_EXTENSION);
                            $explosion = Documento::updateAll(['activate' => 0], 'tipo = 50 AND id_activo = '.$model->id_parte);
                            $explosion = new Documento();
                            $explosion->nombre = UploadedFile::getInstanceByName('explosion');
                            $explosion->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                            $explosion->nombre = $nombre_archivo;
                            $explosion->descripcion = trim(Yii::$app->request->post('text_explosion'));
                            $explosion->tipo = 50;
                            $explosion->usuario_id = Yii::$app->user->id;
                            $explosion->id_parte = $model->id_parte;
                            if(!$explosion->save()){
                                Yii::error("No se pudo guardar el archivo explosion: " . print_r($explosion->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo explosion'));
                                exit;
                            }
                        }
                    }

                    if(Yii::$app->request->post('archivo_explosion') == '0'){
                        $documento = Documento::find()
                            ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50)", [":activate" => 1, ":id_parte" => $model->id_parte])
                            ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                        $array_documento = [];
                        foreach ($documento as $key => $value) {
                            $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                            if(file_exists ($nombre_fichero ))
                                unlink($nombre_fichero);
                        }
                        Documento::deleteAll('id_parte=:id_parte AND tipo=:tipo', [':id_parte' => $model->id_parte, ':tipo' => '50']);
                    }

                    // Se actualiza nombre de descripcion del archivo explosion
                    Documento::updateAll(['descripcion' => Yii::$app->request->post('text_explosion')], 'id_parte='.$model->id_parte.' AND tipo = 50');

                    // Borrar todos los atributos guardados
                    ParteParteAtributo::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);

                    $lista_atributos_creacion = (new Consultas)->AtributosParte($model->id_parte, 1);
                    foreach ($lista_atributos_creacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        }
                    }

                    $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($model->id_parte, 2);

                    $lista_atributos_clasificacion = (new Consultas)->AtributosParte($model->id_parte, 3);
                    foreach ($lista_atributos_clasificacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        }
                    }

                    // Inactivar asociaciones actuales
                    $ActualParteMarca = ParteMarca::find()
                        ->where("parte_id=:parte_id", ["parte_id" => $model->id_parte])
					->all();
                    foreach ($ActualParteMarca as $key => $valueActualMarca) {
						// Se quita temporalmente porque se usa en inactivacion de marcas, y no se deben eliminar porque la informacion es necesaria para cuando se active la marca
                        // ParteMarcaMaterialFabricacion::updateAll(['activate' => 0], 'id_parte_marca = '.$valueActualMarca->id_parte_marca);
                        // LugarFabricacionParte::updateAll(['activate' => 0], 'id_parte_marca = '.$valueActualMarca->id_parte_marca);
                        // ParteMarcaUbicacion::updateAll(['activate' => 0],'parte_marca_id = '.$valueActualMarca->id_parte_marca);
                        // ParteMarcaRequisitoAlmacenamiento::updateAll(['activate' => 0], 'id_parte_marca = '.$valueActualMarca->id_parte_marca);
                        // ParteMarcaRelacionTmaestra::updateAll(['activate' => 0], 'id_parte_marca = '.$valueActualMarca->id_parte_marca);
                        // ParteMarcaTipoEje::updateAll(['activate' => 0], 'id_parte_marca = '.$valueActualMarca->id_parte_marca);
						
						
                        ParteMarcaMaterialFabricacion::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        LugarFabricacionParte::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaUbicacion::deleteAll('parte_marca_id=:parte_marca_id', [':parte_marca_id' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaRequisitoAlmacenamiento::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaRelacionTmaestra::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaTipoEje::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                    }

                    // Se inactiva todas las parte marca
                    ParteMarca::updateAll(['activate' => 0], 'parte_id = '.$model->id_parte);

					// Si tiene hijos en el arbol taxonomico no se puede inactivar la parte
					$tieneHijos = EstructuraArbol::findOne(['estructura_arbol_padre_id' => $id_estructura_arbol_parte, 'activate' => 1]);
					if($tieneHijos){
						Parte::updateAll(['activate' => 1], 'id_parte ='.$model->id_parte);
					}

					for($ind=1;$ind<200;$ind++){
						$var_id_parte_marca = null;
						if(Yii::$app->request->post("marca_".$ind."_id_parte_marca")){
							$var_id_parte_marca = Yii::$app->request->post("marca_".$ind."_id_parte_marca");							

							ParteMarca::updateAll([
								'marca_id' => Yii::$app->request->post('marca_'.$ind.'_marca'),
								'referencia_alterna' => TRIM(Yii::$app->request->post('marca_'.$ind.'_referencia_alterna')),
								'descripcion_extension' => TRIM(Yii::$app->request->post('marca_'.$ind.'_descripcion_extension')),
								'id_tipo_embalaje' => Yii::$app->request->post('marca_'.$ind.'_tipo_embalaje'),
								'id_disposicion_final' => Yii::$app->request->post('marca_'.$ind.'_dispo_final'),
								'contaminante_id' => Yii::$app->request->post('marca_'.$ind.'_contaminante'),
								'unidad_medida_id' => Yii::$app->request->post('marca_'.$ind.'_unid_medi'),
								'valor_nuevo' => Yii::$app->request->post('marca_'.$ind.'_valor_nuevo'),
								'valor_limite' => Yii::$app->request->post('marca_'.$ind.'_valor_limite'),
								'unidad_medida_garantia' => Yii::$app->request->post('marca_'.$ind.'_unid_medi_gar'),
								'valor_garantia' => Yii::$app->request->post('marca_'.$ind.'_valor_garantia'),
								'valor_impuesto' => 0,
								'id_clase_activo' => Yii::$app->request->post('marca_'.$ind.'_clase_activo'),
								'id_modelo' => Yii::$app->request->post('marca_'.$ind.'_modelo'),
								'codigo_barra_id' => Yii::$app->request->post('marca_'.$ind.'_codigo_barras'),
								'usuario_id' => Yii::$app->user->id,
								'fecha_creacion' => date('Y-m-d H:i:s'),
								'original' => ($ind==1)?1:0,
								'activate' => 1,
							], 'id_parte_marca='.$var_id_parte_marca);
						}else{
							if(Yii::$app->request->post("marca_".$ind."_marca")){
								// Guardar nueva id_parte_marca
								$ParteMarca = new ParteMarca();
								$ParteMarca->parte_id = $model->id_parte;
								$ParteMarca->marca_id = Yii::$app->request->post('marca_'.$ind.'_marca');
								$ParteMarca->referencia_alterna = TRIM(Yii::$app->request->post('marca_'.$ind.'_referencia_alterna'));
								$ParteMarca->descripcion_extension = TRIM(Yii::$app->request->post('marca_'.$ind.'_descripcion_extension'));
								$ParteMarca->id_tipo_embalaje = Yii::$app->request->post('marca_'.$ind.'_tipo_embalaje');
								$ParteMarca->id_disposicion_final = Yii::$app->request->post('marca_'.$ind.'_dispo_final');
								$ParteMarca->contaminante_id = Yii::$app->request->post('marca_'.$ind.'_contaminante');
								$ParteMarca->unidad_medida_id = Yii::$app->request->post('marca_'.$ind.'_unid_medi');
								$ParteMarca->valor_nuevo = Yii::$app->request->post('marca_'.$ind.'_valor_nuevo');
								$ParteMarca->valor_limite = Yii::$app->request->post('marca_'.$ind.'_valor_limite');
								$ParteMarca->unidad_medida_garantia = Yii::$app->request->post('marca_'.$ind.'_unid_medi_gar');
								$ParteMarca->valor_garantia = Yii::$app->request->post('marca_'.$ind.'_valor_garantia');
								$ParteMarca->valor_impuesto = 0;
								$ParteMarca->id_clase_activo = Yii::$app->request->post('marca_'.$ind.'_clase_activo');

								$ParteMarca->id_modelo = Yii::$app->request->post('marca_'.$ind.'_modelo');
								$ParteMarca->codigo_barra_id = Yii::$app->request->post('marca_'.$ind.'_codigo_barras');

								$ParteMarca->usuario_id = Yii::$app->user->id;
								$ParteMarca->fecha_creacion = date('Y-m-d H:i:s');
								$ParteMarca->original = ($ind==1)?1:0;
								$ParteMarca->activate = 1;
								if(!$ParteMarca->save()){
									Yii::error("No se pudo crear la ParteMarca: " . print_r($ParteMarca->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
								}

								$var_id_parte_marca = $ParteMarca->id_parte_marca;
							}
						}

						if($var_id_parte_marca){
							// Guardar los materiales de fabricación
							if(Yii::$app->request->post('marca_'.$ind.'_mate_fabr')){
								foreach(Yii::$app->request->post('marca_'.$ind.'_mate_fabr') as $key1 => $vaLMat_fabr) {
									$ParteMarcaMaterialFabricacion = new ParteMarcaMaterialFabricacion();
									$ParteMarcaMaterialFabricacion->id_parte_marca = $var_id_parte_marca;
									$ParteMarcaMaterialFabricacion->id_material_fabricacion = $vaLMat_fabr;
									$ParteMarcaMaterialFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcaMaterialFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcaMaterialFabricacion->activate = 1;

									$valor_porcentaje = 0;
									if(Yii::$app->request->post('marca_'.$ind.'_mate_fabr'.'_valor-'.$vaLMat_fabr))
										$valor_porcentaje = Yii::$app->request->post('marca_'.$ind.'_mate_fabr'.'_valor-'.$vaLMat_fabr);

									$ParteMarcaMaterialFabricacion->valor_porcentaje = $valor_porcentaje;

									if(!$ParteMarcaMaterialFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcaMaterialFabricacion: " . print_r($ParteMarcaMaterialFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar los lugares de fabricación
							if(Yii::$app->request->post('marca_'.$ind.'_luga_fabr')){
								foreach (Yii::$app->request->post('marca_'.$ind.'_luga_fabr') as $key1 => $vaLug_fabr) {
									$ParteMarcLugarFabricacion = new LugarFabricacionParte();
									$ParteMarcLugarFabricacion->id_parte_marca = $var_id_parte_marca;
									$ParteMarcLugarFabricacion->id_localidad = $vaLug_fabr;
									$ParteMarcLugarFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcLugarFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcLugarFabricacion->activate = 1;
									if(!$ParteMarcLugarFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcLugarFabricacion: " . print_r($ParteMarcLugarFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar ciudades de las marcas de la parte
							$count1 = count(Yii::$app->request->post('marca_'.$ind.'_id_localidad') ?? []);
							$count2 = count(Yii::$app->request->post('marca_'.$ind.'_id_proveedor') ?? []);
							if($count1 > $count2){
								if(Yii::$app->request->post('marca_'.$ind.'_id_proveedor') && Yii::$app->request->post('marca_'.$ind.'_id_localidad')){
									foreach (Yii::$app->request->post('marca_'.$ind.'_id_localidad') as $key1 => $vaLocalidad) {
										$id_localidad = $vaLocalidad;
										foreach (Yii::$app->request->post('marca_'.$ind.'_id_proveedor') as $key2 => $vaLProveedor) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post('marca_'.$ind.'_lugar_consecucion');
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post('marca_'.$ind.'_tiempo_respuesta');
											$ParteMarcaUbicacion->parte_marca_id = $var_id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $id_localidad;  
											$ParteMarcaUbicacion->id_proveedor = $vaLProveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-1: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}else{
								if(Yii::$app->request->post('marca_'.$ind.'_id_proveedor') && Yii::$app->request->post('marca_'.$ind.'_id_localidad')){
									foreach (Yii::$app->request->post('marca_'.$ind.'_id_proveedor') as $key1 => $vaLProveedor) {
										$id_proveedor = $vaLProveedor;
										foreach (Yii::$app->request->post('marca_'.$ind.'_id_localidad') as $key2 => $vaLocalidad) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post('marca_'.$ind.'_lugar_consecucion');
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post('marca_'.$ind.'_tiempo_respuesta');
											$ParteMarcaUbicacion->parte_marca_id = $var_id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $vaLocalidad;  
											$ParteMarcaUbicacion->id_proveedor = $id_proveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-2: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}

							// Guardar los requisitos de almacenamiento
							if(Yii::$app->request->post('marca_'.$ind.'_requ_alma')){
								foreach (Yii::$app->request->post('marca_'.$ind.'_requ_alma') as $key1 => $vaLRequ_alma) {
									$RequisitosAlm = new ParteMarcaRequisitoAlmacenamiento();
									$RequisitosAlm->id_requisito_almacenamiento = $vaLRequ_alma;
									$RequisitosAlm->id_parte_marca = $var_id_parte_marca;
									$RequisitosAlm->usuario_id = Yii::$app->user->id;
									$RequisitosAlm->fecha_creacion = date('Y-m-d H:i:s');
									$RequisitosAlm->activate = 1;
									if(!$RequisitosAlm->save()){
										Yii::error("No se pudo crear la ParteMarcaRequisitoAlmacenamiento: " . print_r($RequisitosAlm->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar las tipos ejes por id_partes marca
							foreach ($TipoEje as $key => $value) {
								// echo "==>".Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje);
								// echo "==>".Yii::$app->request->post('marca_'.$ind.'_presion_uso_llanta'.$value->id_tipo_eje);
								// echo "\n\n";
								// die;
								if(Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje)){
									$ParteMarcaTipoEje = new ParteMarcaTipoEje();
									$ParteMarcaTipoEje->id_tipo_eje = $value->id_tipo_eje;
									$ParteMarcaTipoEje->id_sistema_medida = Yii::$app->request->post('marca_'.$ind.'_cond_uso_llanta'.$value->id_tipo_eje);
									$ParteMarcaTipoEje->id_parte_marca = $var_id_parte_marca;
									$ParteMarcaTipoEje->valor = Yii::$app->request->post('marca_'.$ind.'_presion_uso_llanta'.$value->id_tipo_eje);
									$ParteMarcaTipoEje->usuario_id = Yii::$app->user->id;
									$ParteMarcaTipoEje->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcaTipoEje->activate = 1;
									if(!$ParteMarcaTipoEje->save()){
										Yii::error("No se pudo crear la ParteMarcaTipoEje: " . print_r($ParteMarcaTipoEje->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							$ParteTmaestra = new ParteMarcaRelacionTmaestra();
							$ParteTmaestra->id_tipo_fabricacion = Yii::$app->request->post('marca_'.$ind.'_tipo_fabricacion');
							$ParteTmaestra->id_parte_marca = $var_id_parte_marca;
							$ParteTmaestra->id_calidad_repuesto = Yii::$app->request->post('marca_'.$ind.'_calidad_repuesto');
							$ParteTmaestra->id_intervalo_peso = Yii::$app->request->post('marca_'.$ind.'_intervalo_peso');
							$ParteTmaestra->id_intervalo_volumen = Yii::$app->request->post('marca_'.$ind.'_intervalo_volumen');
							$ParteTmaestra->caducidad = Yii::$app->request->post('marca_'.$ind.'_caducidad');
							$ParteTmaestra->usuario_id = Yii::$app->user->id;
							$ParteTmaestra->fecha_creacion = date('Y-m-d H:i:s');
							$ParteTmaestra->activate = 1;
							if(!$ParteTmaestra->save()){
								Yii::error("No se pudo crear la ParteTmaestra: " . print_r($ParteTmaestra->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}

							foreach ($lista_atributos_caracterizacion as $key0 => $data) {
								foreach ($data as $key => $value) {
									if($ind == 1){
										$atributo = 'parte_attr'.$key;
									}else{
										$atributo = 'marca_'.$ind.'_parte_attr'.$key;
									}

									// if(Yii::$app->request->post($atributo)){
										$ParteParteAtributo = new ParteParteAtributo();
										$ParteParteAtributo->id_parte_atributo = $key;
										$ParteParteAtributo->id_parte = $model->id_parte;
										$ParteParteAtributo->id_parte_marca = $var_id_parte_marca;
										$ParteParteAtributo->valor = Yii::$app->request->post($atributo)?Yii::$app->request->post($atributo):null;
										$ParteParteAtributo->creador = 1;
										$ParteParteAtributo->usuario_id = Yii::$app->user->id;
										$ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
										$ParteParteAtributo->activate = 1;
										if(!$ParteParteAtributo->save()){
											Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
											$transaction->rollback();
										}
									// }
								}
							}

							// Se inserta archivo file_apariencia marca
							if(Yii::$app->request->post('archivo_apariencia_'.$ind) == 1 && !empty($archivo['marca_'.$ind.'_file_apariencia']['tmp_name'])){
								if ($archivo['marca_'.$ind.'_file_apariencia']['tmp_name']) {
									$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_apariencia_'.$ind.'.'.pathinfo($archivo['marca_'.$ind.'_file_apariencia']['name'], PATHINFO_EXTENSION);
									$model_file_apariencia = Documento::updateAll(['activate' => 0], 'tipo = 51 AND id_parte = '.$model->id_parte.' AND nombre like ("%_file_apariencia_'.$ind.'%")');
									$model_file_apariencia = new Documento();
									$model_file_apariencia->nombre = UploadedFile::getInstanceByName('marca_'.$ind.'_file_apariencia');
									$model_file_apariencia->nombre->saveAs('uploads/partes/'.$nombre_archivo);
									$model_file_apariencia->nombre = $nombre_archivo;
									$model_file_apariencia->descripcion = trim(Yii::$app->request->post('marca_'.$ind.'_text_apariencia'));
									$model_file_apariencia->tipo = 51;
									$model_file_apariencia->usuario_id = Yii::$app->user->id;
									$model_file_apariencia->id_parte = $model->id_parte;
									$model_file_apariencia->id_parte_marca = $var_id_parte_marca;
									if(!$model_file_apariencia->save()){
										Yii::error("No se pudo guardar el archivo model_file_apariencia: " . print_r($model_file_apariencia->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_apariencia'));
										exit;
									}
								}
							}
							if(Yii::$app->request->post('archivo_apariencia_'.$ind) == '0'){
								$documento = Documento::find()
									->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (51)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
									->orderBy(['nombre' => SORT_ASC])
								->All();
								$array_documento = [];
								foreach ($documento as $key => $value) {
									$nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
									if(file_exists ($nombre_fichero ))
										unlink($nombre_fichero);
								}
								Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '51']);
							}
							// Se actualiza nombre de descripcion del archivo file_apariencia marca
							Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post('marca_'.$ind.'_text_apariencia'))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 51');

							// Se inserta archivo file_especificaciones marca
							if(Yii::$app->request->post('archivo_especificaciones_'.$ind) == 1 && !empty($archivo['marca_'.$ind.'_file_especificaciones']['tmp_name'])){
								if ($archivo['marca_'.$ind.'_file_especificaciones']['tmp_name']) {
									$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_especificaciones_'.$ind.'.'.pathinfo($archivo['marca_'.$ind.'_file_especificaciones']['name'], PATHINFO_EXTENSION);
									$model_file_especificaciones = Documento::updateAll(['activate' => 0], 'tipo = 52 AND id_activo = '.$model->id_parte.' AND nombre like ("%_file_especificaciones_'.$ind.'%")');
									$model_file_especificaciones = new Documento();
									$model_file_especificaciones->nombre = UploadedFile::getInstanceByName('marca_'.$ind.'_file_especificaciones');
									$model_file_especificaciones->nombre->saveAs('uploads/partes/'.$nombre_archivo);
									$model_file_especificaciones->nombre = $nombre_archivo;
									$model_file_especificaciones->descripcion = trim(Yii::$app->request->post('marca_'.$ind.'_text_especificaciones'));
									$model_file_especificaciones->tipo = 52;
									$model_file_especificaciones->usuario_id = Yii::$app->user->id;
									$model_file_especificaciones->id_parte = $model->id_parte;
									$model_file_especificaciones->id_parte_marca = $var_id_parte_marca;
									if(!$model_file_especificaciones->save()){
										Yii::error("No se pudo guardar el archivo model_file_especificaciones: " . print_r($model_file_especificaciones->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_especificaciones'));
										exit;
									}
								}
							}
							if(Yii::$app->request->post('archivo_especificaciones_'.$ind) == '0'){
								$documento = Documento::find()
									->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (52)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
									->orderBy(['nombre' => SORT_ASC])
								->All();
								$array_documento = [];
								foreach ($documento as $key => $value) {
									$nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
									if(file_exists ($nombre_fichero ))
										unlink($nombre_fichero);
								}
								Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '52']);
							}
							// Se actualiza nombre de descripcion del archivo file_especificaciones marca
							Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post('marca_'.$ind.'_text_especificaciones'))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 52');

							// Se inserta archivo file_plano marca
							if(Yii::$app->request->post('archivo_plano_'.$ind) == 1 && !empty($archivo['marca_'.$ind.'_file_plano']['tmp_name'])){
								if ($archivo['marca_'.$ind.'_file_plano']['tmp_name']) {
									$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_plano_'.$ind.'.'.pathinfo($archivo['marca_'.$ind.'_file_plano']['name'], PATHINFO_EXTENSION);
									$model_file_plano = Documento::updateAll(['activate' => 0], 'tipo = 53 AND id_activo = '.$model->id_parte.' AND nombre like ("%_file_plano_'.$ind.'%")');
									$model_file_plano = new Documento();
									$model_file_plano->nombre = UploadedFile::getInstanceByName('marca_'.$ind.'_file_plano');
									$model_file_plano->nombre->saveAs('uploads/partes/'.$nombre_archivo);
									$model_file_plano->nombre = $nombre_archivo;
									$model_file_plano->descripcion = trim(Yii::$app->request->post('marca_'.$ind.'_text_plano'));
									$model_file_plano->tipo = 53;
									$model_file_plano->usuario_id = Yii::$app->user->id;
									$model_file_plano->id_parte = $model->id_parte;
									$model_file_plano->id_parte_marca = $var_id_parte_marca;
									if(!$model_file_plano->save()){
										Yii::error("No se pudo guardar el archivo model_file_plano: " . print_r($model_file_plano->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_plano'));
										exit;
									}
								}
							}
							if(Yii::$app->request->post('archivo_plano_'.$ind) == '0'){
								$documento = Documento::find()
									->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (53)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
									->orderBy(['nombre' => SORT_ASC])
								->All();
								$array_documento = [];
								foreach ($documento as $key => $value) {
									$nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
									if(file_exists ($nombre_fichero ))
										unlink($nombre_fichero);
								}
								Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '53']);
							}
							// Se actualiza nombre de descripcion del archivo file_plano marca
							Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post('marca_'.$ind.'_text_plano'))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 53');	
						}
					}

					// Actualizar taxonomia parte
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->actualizar_taxonomia_parte($id_estructura_arbol_parte));
				}else{
                    Yii::error("No se pudo editar la parte: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                    $transaction->rollback();
                }

				$array_errores_siesa = null;
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					$result = $this->guardadoExterno($model->id_parte, Yii::$app->request->post());
					// echo "<pre>accion en siesa = ";print_r($result);
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($result ?? []);
					if($count > 0){
						// echo "<pre>";print_r(json_encode($result));die;
						$array_errores_siesa = base64_encode(json_encode($result));
					}
				}

				$this->cachear();

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_parte, 'errores_integracion_siesa' => $array_errores_siesa]);
            }

            $GrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_grupoinventario = [];
            foreach ($GrupoInventario as $key => $value) {
                $array_grupoinventario[$value['attributes']['id_grupo_inventario']] = $value['attributes']['nombre'];
            }

            $SubgrupoInventario = GrupoInventario::find()
				->where("grupo_inventario_padre_id IS NOT NULL AND activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_subgrupoinventario = [];
            foreach ($SubgrupoInventario as $key => $value) {
                $array_subgrupoinventario[$value->grupo_inventario_padre_id][$value->id_grupo_inventario] = $value->nombre;
            }

            $CuentaContable = CuentaContable::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_cuenta_contable = [];
            foreach ($CuentaContable as $key => $value) {
                $array_cuenta_contable[$value['attributes']['id_cuenta_contable']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
            }

            $TipoInventario = TipoInventario::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_tipo_inventario = [];
            foreach ($TipoInventario as $key => $value) {
                $array_tipo_inventario[$value->id_tipo_inventario] = $value->codigo.' - '.$value->nombre;
            }

            $TipoRepuestoInventario = TipoRepuestoInventario::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_tipo_repuesto_inventario = [];
            foreach ($TipoRepuestoInventario as $key => $value) {
                $array_tipo_repuesto_inventario[$value->id_tipo_repuesto_inventario] = $value->codigo.' - '.$value->nombre;
            }

            $GrupoImpositivo = GrupoImpositivo::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_grupo_impositivo = [];
            foreach ($GrupoImpositivo as $key => $value) {
                $array_grupo_impositivo[$value->id_grupo_impositivo] = $value->codigo.' - '.$value->nombre;
            }

            $Marcas = Marca::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte($id, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($id, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte($id, 3);

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
				->orderBy('orden')
			->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }

            $ClaseActivo = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $documento = Documento::find()
				// ->innerJoinWith('activo', 'activo.id_activo = documento.id_activo')
				->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50,51,52,53)", [":activate" => 1, ":id_parte" => $id])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_documento = [];
            foreach ($documento as $key => $value) {
                $array_documento[$value['attributes']['tipo']][] = [
                    "id_documento" => $value['attributes']['id_documento'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                ];
            }

            // Obtener nodo padre de la parte
            $EstructuraArbolPadre = EstructuraArbol::find()
                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
            ->One();

            $EstructuraArbol = EstructuraArbol::find()
                ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 3, 'id_estructura_arbol' => $model->id_estructura_arbol])
            ->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol[0] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento_externos = (new Consultas)->DocumentoExternoParte($id);
            $array_documento_externos = [];
            foreach ($documento_externos as $key => $value) {
                $array_documento_externos[$key] = $value['nombre'];
                if($value['asignado'])
                    $id_documento_asignado = $value['asignado'];
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
			foreach ($lugar_almacenamiento as $key => $value) {
				$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
			}

            $clasificacion_abc = ClasificacionAbc::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
				$array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
			}

			// Hijos en el arbol taxonomico no se puede inactivar la parte
			$Hijos = EstructuraArbol::findOne(['estructura_arbol_padre_id' => $model->id_estructura_arbol, 'activate' => 1]);

            $seriales = Seriales::find()
				->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_seriales = [];
			foreach ($seriales as $key => $value) {
				$array_seriales[$value->id_serial] = $value->nombre;
			}

			// Consultar cantidad inventario.
			if(json_decode($this->actionInventario($model->id_parte))){
				foreach(json_decode($this->actionInventario($model->id_parte)) AS $id_datap => $datap){
					if(!isset($datap->nombre)){
						$array_cantidad_inventario = '<em class = "text-danger">conexión a infomante no disponible</em>';
					}else{
						$array_cantidad_inventario[$id_datap]['cantidad'] = $datap->cantidad_inventario;
						$array_cantidad_inventario[$id_datap]['fuente_datos'] = $datap->fuente_datos;
					}
				}
			}
			// echo "<pre>";print_r($array_cantidad_inventario);die('---');

            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar partes',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                'array_grupoinventario' => $array_grupoinventario,
                'array_subgrupoinventario' => $array_subgrupoinventario,
                // 'array_atributos_creacion' => (new Consultas)->AtributosPartes(1),
                // 'array_atributos_caracterizacion' => (new Consultas)->AtributosPartes(2),
                // 'array_atributos_clasificacion' => (new Consultas)->AtributosPartes(3),
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
                'array_marcas' => $array_marcas,
                'array_tipo_inventario_extension' => $array_tipo_inventario_extension,
                'array_cuenta_contable' => $array_cuenta_contable,
				'array_tipo_inventario' => $array_tipo_inventario,
				'array_tipo_repuesto_inventario' => $array_tipo_repuesto_inventario,
				'array_grupo_impositivo' => $array_grupo_impositivo,
				'array_politica_manto' => $array_politica,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'MarcaPartes' => (new Consultas)->MarcaPartes($id, 1),
                'array_tipo_eje' => $array_tipo_eje,
                'array_cantidad_inventario' => $array_cantidad_inventario,
                'array_documento' => $array_documento,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'id_nodo_padre' => isset($EstructuraArbolPadre['estructura_arbol_padre_id'])?$EstructuraArbolPadre['estructura_arbol_padre_id']:'',
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'array_documento_externos' => $array_documento_externos,
                'id_documento_asignado' => isset($id_documento_asignado)?$id_documento_asignado:null,
                'array_seriales' => $array_seriales,
                'permisos' => $permisos,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'array_clasificacion_abc'=>$array_clasificacion_abc,
				'Hijos' => $Hijos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo editar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        } 
    }

    /**
     * Deletes an existing Parte model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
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
            if($value['url'] == 'vehiculo')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        $model = Parte::findOne(['id_activo' => $id_activo]);
        $model->activate = ($model->activate == '0')?'1':'0';
        if(!$model->update()){
            echo "error al inactivar registro";
            Yii::error("No se pudo cambiar de estado del proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Parte model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Parte the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Parte::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Se busca el id de parte con base en la estructura del arbol taxonomico
     * @param integer $id_estructura_arbol
     * @return id_parte
     */
    public function actionBusqueda_parte(){
        if(Yii::$app->request->post('id_estructura_arbol')){           
            $id_parte = Parte::find()
				->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => Yii::$app->request->post('id_estructura_arbol')])
			->One();
            return $id_parte->id_parte;
        }
        return null;
    }

    public function actionBusqueda_extensiones_parte(){
        try{
			// echo Yii::$app->request->post('id_parte');
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			if(Yii::$app->request->post('id_parte')){ 
				$array_data = [];
				$ParteMarca = ParteMarca::find()
					->where("parte_id=:parte_id AND activate=:activate", [":parte_id" => Yii::$app->request->post('id_parte'), ":activate" => 1])
				->all();
				// echo "<pre>";print_r($ParteMarca);
				foreach($ParteMarca AS $data){
					$array_data[] = $data->attributes;
				}

				return ($array_data);
			}

			return null;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo Busqueda_extensiones_parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    public function actionBusqueda_marcas_inactivas(){
        try{
			// echo Yii::$app->request->post('id_parte');
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			if(Yii::$app->request->post('id_parte')){ 
				$array_data = [];
				$ParteMarca = ParteMarca::find()
					->where("parte_id=:parte_id AND activate=:activate", [":parte_id" => Yii::$app->request->post('id_parte'), ":activate" => 0])
				->all();
				// echo "<pre>";print_r($ParteMarca);
				foreach($ParteMarca AS $key => $data){
					$array_data[$key] = $data->attributes;
					$array_data[$key]['marca'] = $data->marca->codigo.' - '.$data->marca->nombre;
				}

				return ($array_data);
			}

			return null;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo Busqueda_marcas_inactivas: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        } 
    }

    public function actionActivacion_marcas(){
        try{
			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			if(Yii::$app->request->post('id_parte_marca')){
				$transaction = Yii::$app->db->beginTransaction();
				$ParteMarca = ParteMarca::findOne(['id_parte_marca' => Yii::$app->request->post('id_parte_marca'), 'parte_id' => Yii::$app->request->post('id_parte')]);
				$ParteMarca->activate = 1;
				if(!$ParteMarca->save()){
					Yii::error("No se pudo activar la parte con extension: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo activar la marca <u>'.$ParteMarca->marca->nombre.'</u> con extensión <u>'.$ParteMarca->referencia_alterna.'</u></label>'));exit;
				}

				ParteMarcaMaterialFabricacion::updateAll(['activate' => 1], 'id_parte_marca = '.Yii::$app->request->post('id_parte_marca'));
				LugarFabricacionParte::updateAll(['activate' => 1], 'id_parte_marca = '.Yii::$app->request->post('id_parte_marca'));
				ParteMarcaUbicacion::updateAll(['activate' => 1],'parte_marca_id = '.Yii::$app->request->post('id_parte_marca'));
				ParteMarcaRequisitoAlmacenamiento::updateAll(['activate' => 1], 'id_parte_marca = '.Yii::$app->request->post('id_parte_marca'));
				ParteMarcaRelacionTmaestra::updateAll(['activate' => 1], 'id_parte_marca = '.Yii::$app->request->post('id_parte_marca'));
				ParteMarcaTipoEje::updateAll(['activate' => 1], 'id_parte_marca = '.Yii::$app->request->post('id_parte_marca'));

				$transaction->commit();				
				echo json_encode(array('success' => 1, 'msg' => '<label>Se activo correctamente la marca <u>'.$ParteMarca->marca->nombre.'</u> con extensión <u>'.$ParteMarca->referencia_alterna.'</u></label>'));exit;
			}else{
				echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información de la marca y extensión</label>'));exit;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo Activacion_marcas: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        } 
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Parte::findOne(['referencia_inteligente' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
			if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Parte::findOne(['id_parte' => Yii::$app->request->post('edicion')]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['referencia_inteligente'] != trim(Yii::$app->request->post('identificacion'))){
				$model = Parte::findOne(['referencia_inteligente' => Yii::$app->request->post('identificacion')]);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
        }	
    }

    /**
     * Se consulta y las marcas estan asociadas a tareas u ordenes de trabajo
     * @param integer $id_parte_marca
     * @return array respuesta asociacion
     */
    public function actionConsultatareassolicitadas(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post('identificacion')){
				// Consultar asociaciones de la parte marca en una tarea caracterizada
				$asociaciones_tareateorica = ParteTareaTeorica::find()
					->where("id_parte_marca=:id_parte_marca AND activate=:activate", 
						[":id_parte_marca" =>  Yii::$app->request->post('identificacion'), ":activate" => 1]
					)
				->count();

				// Consultar asociaciones de la parte marca en una tarea solicitada
				$asociaciones_tareasol = TareaParteMarca::find()
					->where("id_parte_marca=:id_parte_marca AND activate=:activate", 
						[":id_parte_marca" =>  Yii::$app->request->post('identificacion'), ":activate" => 1]
					)
				->count();

				// Consultar asociaciones de la parte marca en una ot
				$asociaciones_ot = OrdenTrabajoParte::find()
					->where("id_parte_marca=:id_parte_marca AND activate=:activate", 
						[":id_parte_marca" =>  Yii::$app->request->post('identificacion'), ":activate" => 1]
					)
				->count();

				$msg = null;
				if($asociaciones_tareateorica > 0){
					$msg.= '<li><label>La marca esta asociada a caracterización de tareas</label></li>';
				}				
				if($asociaciones_tareasol > 0){
					$msg.= '<li><label>La marca esta asociada a tareas solicitadas</label></li>';
				}
				if($asociaciones_ot > 0){
					$msg.= '<li><label>La marca esta asociada a ordenes de trabajo</label></li>';
				}

				if($msg){
					$msg = '<label>No se puede eliminar la marca por la(s) siguientes razones:</label><ul><small>'.$msg.'</small></ul>';
					return json_encode(array('success' => 0, 'msg' => $msg));
				}else{
					return json_encode(array('success' => 1, 'msg' => '<label>Se puede realizar la eliminación</label>'));
				}

				// if($asociaciones_tareasol > 0 || $asociaciones_ot > 0 || $asociaciones_tareateorica > 0){
					// $msg = '<label>No se puede eliminar la marca porque esta asociada a tareas u ordenes de trabajo</label>';
					// return json_encode(array('success' => 0, 'msg' => $msg));
				// }
				// else{
					// return json_encode(array('success' => 1, 'msg' => '<label>Se puede realizar la eliminación</label>'));
				// }
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se puede realizar consulta. No se envió datos</label>'));
			}

			return $model->id_estructura_arbol;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}	

    private function crearNodo($data, &$transaction){
        try {
            date_default_timezone_set('America/Bogota');
            $model = new EstructuraArbol();
            $model->nombre = $data['nombre'];
            $model->orden = $data['orden']; 
            $model->estructura_arbol_padre_id = $data['estructura_arbol_padre_id'];
            $model->clase_original_id = $data['clase_original_id'];
            $model->icono = $data['icono'];
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            $model->id_arbol = $data['id_arbol'];
            $model->id_estructura_arbol_clon = isset($data['id_estructura_arbol_clon'])?$data['id_estructura_arbol_clon']:null;
            $model->cant_parte = $data['cant_parte'];
            if(!$model->save()){
                Yii::error("No se pudo crear nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear el nodo'));exit;
            }

			// Actualizar taxonomia parte
			$objetos = new FuncionesController();
			$resp = json_decode($objetos->actualizar_taxonomia_parte($model->id_estructura_arbol));

            return $model->id_estructura_arbol;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	private function cachear(){
		try{
			$cond_tipoinventario = '';
			if(Yii::$app->params['tipoinventario_partes_mostradas_formato_ot']){
				$cond_tipoinventario = "id_tipo_inventario IN (select id_tipo_inventario from tipo_inventario where codigo IN ('".implode("','",Yii::$app->params['tipoinventario_partes_mostradas_formato_ot'])."')) AND ";
			}

			// Se setea variable cache partes para el formulario de planeación
			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("$cond_tipoinventario id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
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
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
	}

	/*
	** Se guarda parte creada de administremos en el sistema integrado.
	*/
	private function guardadoExterno($id_parte, $data){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			$array_errores_archivo = [];
			if(Yii::$app->request->post()){
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.ParteController");
						// $array_error_partes['success'] = $resp->success;
						// $array_error_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
						$array_errores_archivo[] = '<li><label><b>'.$resp->msg.'</b></label></li>';
						return ($array_errores_archivo);
						exit();
					}
				}

				// CREAR ITEM
				$nro_registro = '0000000';
				$subtipo_registro = '00';
				$version_tipo_registro = '05';
				$cia = str_pad(Yii::$app->params['consumo_ws_siesa']['IdCia'], 3, "0", STR_PAD_LEFT);
				$accion = ['Creacion' => 0, 'Actualizacion' => 1];
				$consecutivo = str_pad('0000000', 7, " ", STR_PAD_RIGHT);
				$tipo_item = ['Inventario' => 1, 'Servicio' => 2, 'Kit' => 3, 'Fantasma' =>4];	// Longitud registro = 1
				$indicador_compra = ['No' => 0, 'Si' => 1];
				$indicador_venta = ['No' => 0, 'Si' => 1];
				$indicador_manofactura = ['No' => 0, 'Si' => 1];
				$indicador_lote = ['No' => 0, 'Si' => 1, 'Perecedero' => 2];
				$indicador_asignacion = ['No maneja lote' => 0, 'Manual' => 1, 'Automatico' => 2];
				$indicador_precios_extension = ['No' => 0, 'Si' => 1];
				$item_si_paquete = ['No' => 0, 'Si' => 1];
				$item_no_impuestos = ['No' => 0, 'Si' => 1];

				// Tipo letra configuracion sistema
				if(Yii::$app->params['tipo_letra'] == 'none'){
					$referencia_principal = substr(Yii::$app->request->post('Parte')['referencia_inteligente'],0,50);
					$descripcion_item = substr(Yii::$app->request->post('Parte')['nombre'],0,40);
					$descripcion_corta = substr(Yii::$app->request->post('Parte')['nombre'],0,20);
				}
				if(Yii::$app->params['tipo_letra'] == 'uppercase'){
					$referencia_principal = mb_strtoupper(substr(Yii::$app->request->post('Parte')['referencia_inteligente'],0,50));
					$descripcion_item = mb_strtoupper(substr(Yii::$app->request->post('Parte')['nombre'],0,40));
					$descripcion_corta = mb_strtoupper(substr(Yii::$app->request->post('Parte')['nombre'],0,20));
				}
				if(Yii::$app->params['tipo_letra'] == 'lowercase'){
					$referencia_principal = mb_strtolower(substr(Yii::$app->request->post('Parte')['referencia_inteligente'],0,50));
					$descripcion_item = mb_strtolower(substr(Yii::$app->request->post('Parte')['nombre'],0,40));
					$descripcion_corta = mb_strtolower(substr(Yii::$app->request->post('Parte')['nombre'],0,20));
				}
				if(Yii::$app->params['tipo_letra'] == 'capitalize'){
					$referencia_principal = ucwords(substr(Yii::$app->request->post('Parte')['referencia_inteligente'],0,50));
					$descripcion_item = ucwords(substr(Yii::$app->request->post('Parte')['nombre'],0,40));
					$descripcion_corta = ucwords(substr(Yii::$app->request->post('Parte')['nombre'],0,20));	
				}

				// Consultar si item ya existe
				$pvstrxmlParametros = "
					<Consulta>
						<NombreConexion>".Yii::$app->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
						<IdCia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</IdCia>
						<IdProveedor>".Yii::$app->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
						<IdConsulta>PRODUCTO</IdConsulta>
						<Usuario>".Yii::$app->params['consumo_ws_siesa']['Usuario']."</Usuario>
						<Clave>".Yii::$app->params['consumo_ws_siesa']['Clave']."</Clave>
						<Parametros>
							<p_id_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id_cia>
							<p_ref>".TRIM(Yii::$app->request->post('Parte')['referencia_inteligente'])."</p_ref>
							<p_ext>%</p_ext>
						</Parametros>
					</Consulta>
				";
				// echo "<pre>";echo $pvstrxmlParametros;//die;
				$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$result =$client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a);  die;
				if($a){
					if(isset($a[0])){
						$accion_realizada = $accion['Actualizacion'];
						$consecutivo = str_pad($a[0]['f120_id'], 7, "0", STR_PAD_LEFT);
					}else{
						$accion_realizada = $accion['Actualizacion'];
						$consecutivo = str_pad($a['f120_id'], 7, "0", STR_PAD_LEFT);
					}
				}else{
					$accion_realizada = $accion['Creacion'];
				}

				// El grupo impositivo debe ser obligatorio
				$GrupoImpositivo = GrupoImpositivo::findOne(['id_grupo_impositivo' => Yii::$app->request->post('Parte')['id_grupo_impositivo'], 'activate' => 1]);		
				$grupo_impositivo = substr($GrupoImpositivo->codigo,0,4);
				if(!$grupo_impositivo){
					$array_errores_archivo[] = '<li><label><b>Grupo Impositivo no válido.</b></label></li>';
					return ($array_errores_archivo);
					exit();
				}

				// El tipo inventario debe ser obligatorio
				$TipoInventario = TipoInventario::findOne(['id_tipo_inventario' => Yii::$app->request->post('Parte')['id_tipo_inventario'], 'activate' => 1]);
				$tipo_inventario = substr($TipoInventario->codigo,0,10);
				if(!$tipo_inventario){
					$array_errores_archivo[] = '<li><label><b>Tipo inventario no válido.</b></label></li>';
					return ($array_errores_archivo);
					exit();
				}

				// La Unidad de medida debe ser obligatoria
				$SistemaMedida = SistemaMedida::findOne(['id_sistema_medida' => Yii::$app->request->post('Parte')['unidad_medida_compra_id'], 'activate' => 1]);
				$unidad_medida = substr($SistemaMedida->codigo,0,10);
				if(!$unidad_medida){
					$array_errores_archivo[] = '<li><label><b>Unidad de medida para la compra no válida.</b></label></li>';
					return ($array_errores_archivo);
					exit();
				}

				// Consultar información tipo inventario servicio
				$pvstrxmlParametros = "
					<Consulta>
						<NombreConexion>".Yii::$app->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
						<IdCia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</IdCia>
						<IdProveedor>".Yii::$app->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
						<IdConsulta>TIPOINVENTARIOEXTENSION</IdConsulta>
						<Usuario>".Yii::$app->params['consumo_ws_siesa']['Usuario']."</Usuario>
						<Clave>".Yii::$app->params['consumo_ws_siesa']['Clave']."</Clave>
						<Parametros>
							<p_cia>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_cia>
						</Parametros>
					</Consulta>
				";
				// echo "<pre>";echo $pvstrxmlParametros; die;
				$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$result =$client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a); die;
				if($a){
					if(isset($a[0])){
						// echo "<pre>a = ";print_r($a); // die;
						foreach($a AS $datarespuesta){
							if(TRIM($datarespuesta['id_tipo_inventario_servicio']) == TRIM($TipoInventario->codigo)){
								$id_tipo_inventario_servicio = $datarespuesta['id_tipo_inventario_servicio'];

								// Tipo letra configuracion sistema
								if(Yii::$app->params['tipo_letra'] == 'none'){
									$codigo_extension = substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2);
									$descripcion_corta_extension = substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9);
									$descripcion_extension = substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40);
								}
								if(Yii::$app->params['tipo_letra'] == 'uppercase'){
									$codigo_extension = mb_strtoupper(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
									$descripcion_corta_extension = mb_strtoupper(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
									$descripcion_extension = mb_strtoupper(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
								}
								if(Yii::$app->params['tipo_letra'] == 'lowercase'){
									$codigo_extension = mb_strtolower(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
									$descripcion_corta_extension = mb_strtolower(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
									$descripcion_extension = mb_strtolower(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
								}
								if(Yii::$app->params['tipo_letra'] == 'capitalize'){
									$codigo_extension = ucwords(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
									$descripcion_corta_extension = ucwords(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
									$descripcion_extension = ucwords(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
								}

								$extension_obligatoria = $datarespuesta['extension_obligatoria'];
							}
						}
					}else{
						if(TRIM($a['id_tipo_inventario_servicio']) == TRIM($TipoInventario->codigo)){
							$id_tipo_inventario_servicio = $a['id_tipo_inventario_servicio'];

							// Tipo letra configuracion sistema
							if(Yii::$app->params['tipo_letra'] == 'none'){
								$codigo_extension = substr($a['id_extension1_id_tipo_inventario_servicio'],0,2);
								$descripcion_corta_extension = substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9);
								$descripcion_extension = substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40);
							}
							if(Yii::$app->params['tipo_letra'] == 'uppercase'){
								$codigo_extension = mb_strtoupper(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = mb_strtoupper(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = mb_strtoupper(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}
							if(Yii::$app->params['tipo_letra'] == 'lowercase'){
								$codigo_extension = mb_strtolower(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = mb_strtolower(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = mb_strtolower(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}
							if(Yii::$app->params['tipo_letra'] == 'capitalize'){
								$codigo_extension = ucwords(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = ucwords(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = ucwords(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}

							$extension_obligatoria = $a['extension_obligatoria'];
						}
					}
				}

				if(!$id_tipo_inventario_servicio){
					$array_errores_archivo[] = '<li><label><b>Tipo de inventario no válido.</b></label></li>';
					return ($array_errores_archivo);
					exit();
				}

				$fecha_creacion = date('Ymd');

				$fecha_inactivacion = '';
				if(Yii::$app->request->post('Parte')['activate'] == 0)
					$fecha_inactivacion = date('Ymd');

				$notas_item = substr('NOTAS DE ITEM',0,255);

				if(Yii::$app->request->post('Parte')['id_serial']){
					$seriales = Seriales::findOne(['id_serial' => Yii::$app->request->post('Parte')['id_serial'], 'activate' => 1]);
					$configuracion_serial = substr(TRIM($seriales->codigo),0,10);
					if(!$configuracion_serial){
						$array_errores_archivo[] = '<li><label><b>El serial no es válido.</b></label></li>';
						return ($array_errores_archivo);
						exit();
					}

					$indicador_serial = 1;
					
				}else{
					$configuracion_serial = substr('',0,10);
					$indicador_serial = 0;
				}

				$l=1;
				// Inicio transacción
				// $lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";
				$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";

				$descripcion_item = mb_convert_encoding($descripcion_item, "ISO-8859-1", mb_detect_encoding($descripcion_item,"auto",true));
				$descripcion_corta = mb_convert_encoding($descripcion_corta, "ISO-8859-1", mb_detect_encoding($descripcion_corta,"auto",true));

				// Información parte transacción
				$lineas.= "<Linea>".
					str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
					str_pad('120', 4, "0", STR_PAD_LEFT).	// Tipo de registro
					$subtipo_registro.
					$version_tipo_registro.
					$cia.
					$accion_realizada.
					$consecutivo.
					str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
					str_pad($descripcion_item, 40, " ", STR_PAD_RIGHT).	// Descripción del item
					str_pad($descripcion_corta, 20, " ", STR_PAD_RIGHT).	// Descripción corta
					str_pad($grupo_impositivo, 4, " ", STR_PAD_RIGHT).	// Grupo impositivo
					str_pad($tipo_inventario, 10, " ", STR_PAD_RIGHT).	// Tipo de inventario
					str_pad("", 4, " ", STR_PAD_RIGHT).	// Grupo descuento
					str_pad("001", 3, " ", STR_PAD_RIGHT).	// Segmento de costo
					$tipo_item['Inventario'].	// Tipo de item
					$indicador_compra['Si'].	// Indicador de compra
					$indicador_venta['No'].	// Indicador de venta
					$indicador_manofactura['No'].	// Indicador de manufactura
					$indicador_lote['No'].	// Indicador de lote
					$indicador_asignacion['No maneja lote'].	// Indicador de asignacion
					str_pad('0000', 4, "0", STR_PAD_RIGHT).	// Dias de vida util
					str_pad('', 15, " ", STR_PAD_RIGHT).	// Tercero proveedor
					str_pad('', 3, " ", STR_PAD_RIGHT).	// Sucursal proveedor
					str_pad('', 15, " ", STR_PAD_RIGHT).	// Tercero cliente
					str_pad('', 3, " ", STR_PAD_RIGHT).	// Sucursal cliente
					str_pad($unidad_medida, 4, " ", STR_PAD_RIGHT).	// Unidad de inventario
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de inventario
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de inventario
					str_pad('', 4, " ", STR_PAD_RIGHT).	// Unidad adicional
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad adicional
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad adicional
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad adicional
					str_pad($unidad_medida, 4, " ", STR_PAD_RIGHT).	// Unidad de orden
					str_pad(1, 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad de orden
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de orden
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de orden
					str_pad('', 4, " ", STR_PAD_RIGHT).	// Unidad de empaque
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad de empaque
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de empaque
					str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de empaque
					$indicador_precios_extension['No'].	// Indicador de precios por extension
					(Yii::$app->request->post('Parte')['activate']?Yii::$app->request->post('Parte')['activate']:Parte::findOne($id_parte)->activate).	// Estado del ítem
					str_pad($fecha_inactivacion, 8, " ", STR_PAD_RIGHT).	// Fecha de inactivación
					$fecha_creacion.	// Fecha de creación
					str_pad($notas_item, 255, " ", STR_PAD_RIGHT).	// Notas del ítem
					$indicador_serial.	// Indicador de serial
					str_pad($configuracion_serial, 10, " ", STR_PAD_RIGHT).	// Configuración de serial
					$item_si_paquete['No'].	// Determina si el ítem maneja paquete
					$item_no_impuestos['No'].	// Determina que el ítem no maneja impuestos por ser un producto exento
				"</Linea>\n\t\t";

				// Fin transacción
				// $lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";
				$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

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
				// Yii::error('CREAR PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");
				$printTipoError = 0;
				$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
				// echo "<pre>";print_r($result);die;
				if($result->printTipoError <> 0){
					$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
					// print_r($a);die();
					// Yii::error('RESULT CREAR PARTE EN SIESA = '.print_r($a['NewDataSet']['Table']['f_detalle'], true), "info", "application.controller.ParteController");
					// Si solo se devuelve un error. Estructura array es diferente en numero de registros errores
					if(isset($a['NewDataSet']['Table']['f_detalle'])){
						if(is_array($a['NewDataSet']['Table']['f_valor'])){
							$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
						}else{
							$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
						}
					}else{
						if(isset($a['NewDataSet']['Table']['f_detalle'])){
							foreach($a['NewDataSet']['Table'] AS $errores){
								if(is_array($errores['f_valor'])){
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
								}else{
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
								}
							}
						}else{
							if(isset($a['NewDataSet']['Table'][0])){
								foreach($a['NewDataSet']['Table'] AS $errores){
									if(is_array($errores['f_valor'])){
										$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
									}else{
										$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
									}
								}
							}
						}
					}
				}

				// COMPLETAR CRITERIOS
				$count = count($array_errores_archivo ?? []);
				if($count == 0){
					$version_tipo_registro = '02';

					foreach(Yii::$app->params['lista_criterios'] AS $criterios){
						// echo "<br/>criterio siesa = ".$criterios['SIESA'];
						// echo "<br/>criterio administremos = ".$criterios['ADMINISTREMOS'];
						$campo = explode('->', $criterios['ADMINISTREMOS']);
						if($campo[1]){
							$valor_campo_criterio = Yii::$app->request->post($campo[0])[$campo[1]];
						}else{
							$valor_campo_criterio = Yii::$app->request->post($campo[0]);
						}
						// echo "<br/>valor criterio = ".$valor_campo_criterio;

						// echo "<pre>LISTA_ADMINISTREMOS = ";print_r($criterios['LISTA_ADMINISTREMOS']);
						$lista_campos = explode(',',$criterios['LISTA_ADMINISTREMOS']['campos']);
						// print_r($lista_campos);
						$valor_criterio = null;
						foreach((new Consultas)->consultarTabla($criterios['LISTA_ADMINISTREMOS']['tabla'], $criterios['LISTA_ADMINISTREMOS']['campos'], $criterios['LISTA_ADMINISTREMOS']['condicion']) AS $data_lista){
							// echo  "<br/>".$data_lista[$lista_campos[0]] .'=='. $valor_campo_criterio.' = ';
							if($data_lista[$lista_campos[0]] == $valor_campo_criterio){
								$valor_criterio = $data_lista[$lista_campos[1]];
							}
						}

						if($valor_criterio){
							$l=1;

							// Inicio transacción
							$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";

							// Información parte transacción
							$lineas.= "<Linea>".
								str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
								str_pad('125', 4, "0", STR_PAD_LEFT).	// Tipo de registro
								$subtipo_registro.	// Subtipo de registro
								$version_tipo_registro.	// Versión del tipo de registro
								$cia.	// Compañía
								$accion['Actualizacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
								$consecutivo.	// Codigo item
								str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
								str_pad($criterios['SIESA'], 3, " ", STR_PAD_RIGHT).	// Plan
								str_pad($valor_criterio, 4, " ", STR_PAD_RIGHT).	//	Criterio mayor
							"</Linea>\n\t\t";

							// Fin transacción
							$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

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

							// echo "<pre>";echo $pvstrDatos; // die;
							// Yii::error('CRITERIOS PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");

							$printTipoError = 0;
							$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
							$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
							// echo "<pre>";print_r($result->printTipoError);die;
							if($result->printTipoError <> 0){
								$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
								// print_r($a);die();
								// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
								if(isset($a['NewDataSet']['Table']['f_detalle'])){
									if(is_array($a['NewDataSet']['Table']['f_valor'])){
										$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' '.implode(', ', $a['NewDataSet']['Table']['f_valor']).'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
									}else{
										$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' '.$a['NewDataSet']['Table']['f_valor'].'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
									}
								}else{
									if(isset($a['NewDataSet']['Table']['f_detalle'])){
										foreach($a['NewDataSet']['Table'] AS $errores){
											if(is_array($errores['f_valor'])){
												$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' '.implode(', ', $errores['f_valor']).'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
											}else{
												$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' '.$errores['f_valor'].'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
											}
										}
									}
								}
							}
						}
					}
				}

				// CREAR EXTENSION
				$count = count($array_errores_archivo ?? []);
				if($count == 0){
                    // Recorrer marcas de la parte
                    $ind=1;
                    $marca = 'marca_'.$ind.'_marca';
                    $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
					$descripcion_extension_alterna = 'marca_'.$ind.'_descripcion_extension';

					if(Yii::$app->request->post($marca)){
						try {
							$l=1;
							$version_tipo_registro = '01';

							// Inicio transacción
							$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";
							// $lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";

							$lineas_extensiones = '';$array_extensiones = [];$nro_marcas = 0;
							while (Yii::$app->request->post($marca)) {
								// echo "<br/>->".TRIM(Yii::$app->request->post($marca));							
								// echo "<br/>->".$referencia_alterna;
								// echo "<br/>->".TRIM(Yii::$app->request->post($referencia_alterna));
								// echo "<br/>->".TRIM(Yii::$app->request->post($descripcion_extension_alterna));

								// Tipo letra configuracion sistema
								if(Yii::$app->params['tipo_letra'] == 'none'){
									$referencia_alterna = TRIM(Yii::$app->request->post($referencia_alterna));
									$descripcion_extension_alterna = TRIM(Yii::$app->request->post($descripcion_extension_alterna));
								}
								if(Yii::$app->params['tipo_letra'] == 'uppercase'){
									$referencia_alterna = mb_strtoupper(TRIM(Yii::$app->request->post($referencia_alterna)));
									$descripcion_extension_alterna = mb_strtoupper(TRIM(Yii::$app->request->post($descripcion_extension_alterna)));
								}
								if(Yii::$app->params['tipo_letra'] == 'lowercase'){
									$referencia_alterna = mb_strtolower(TRIM(Yii::$app->request->post($referencia_alterna)));
									$descripcion_extension_alterna = mb_strtolower(TRIM(Yii::$app->request->post($descripcion_extension_alterna)));
								}
								if(Yii::$app->params['tipo_letra'] == 'capitalize'){
									$referencia_alterna = ucwords(TRIM(Yii::$app->request->post($referencia_alterna)));
									$descripcion_extension_alterna = ucwords(TRIM(Yii::$app->request->post($descripcion_extension_alterna)));
								}

								$codigo_extension_detalle = substr($referencia_alterna,0,20);
								$descripcion_extension_detalle = substr($descripcion_extension_alterna,0,40);
								$descripcion_corta_extension_detalle = mb_strtoupper(substr($descripcion_extension_alterna,0,10));

								$codigo_extension_detalle = mb_convert_encoding($codigo_extension_detalle, "ISO-8859-1", mb_detect_encoding($codigo_extension_detalle,"auto",true));
								$descripcion_extension_detalle = mb_convert_encoding($descripcion_extension_detalle, "ISO-8859-1", mb_detect_encoding($descripcion_extension_detalle,"auto",true));
								$descripcion_corta_extension_detalle = mb_convert_encoding($descripcion_corta_extension_detalle, "ISO-8859-1", mb_detect_encoding($descripcion_corta_extension_detalle,"auto",true));

								if($extension_obligatoria == 1 && !TRIM($codigo_extension_detalle)){
									$array_errores_archivo[] = '<li><label><b>La extensión en la <em><u>marca '.$ind.'</u></em> es obligatoria.</b></label></li>';
									return ($array_errores_archivo);
									exit();
								}

								if($extension_obligatoria == 1 && !TRIM($descripcion_extension_alterna)){
									$array_errores_archivo[] = '<li><label><b>La descripción de la extensión en la <em><u>marca '.$ind.'</u></em> es obligatoria.</b></label></li>';
									return ($array_errores_archivo);
									exit();
								}

								// Información parte transacción
								$lineas_extensiones.= "<Linea>".
									str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
									str_pad('116', 4, "0", STR_PAD_LEFT).	// Tipo de registro
									$subtipo_registro.	// Subtipo de registro
									$version_tipo_registro.	// Versión del tipo de registro
									$cia.	// Compañía
									$accion['Actualizacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
									'1'.	// Indica el tipo si es extensión1 o si es extensión2. el maestro que se desea crear.
									str_pad($codigo_extension, 2, " ", STR_PAD_RIGHT).	// Codigo extension
									str_pad($descripcion_extension, 40, " ", STR_PAD_RIGHT).	// Descripción de la extensión
									str_pad($descripcion_corta_extension, 9, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
									str_pad($codigo_extension_detalle, 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
									str_pad(($descripcion_extension_detalle), 40, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
									str_pad($descripcion_corta_extension_detalle, 10, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
								"</Linea>\n\t\t";

								$ind++;
								$marca = 'marca_'.$ind.'_marca';
								$referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
								$descripcion_extension_alterna = 'marca_'.$ind.'_descripcion_extension';
							}

							$lineas.= $lineas_extensiones;
						
							// Fin transacción
							$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";
							// $lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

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

							// echo "<pre>";echo $pvstrDatos;// die;
							// Yii::error('CREAR EXTENSION PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");
							$printTipoError = 0;
							$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
							$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
							// echo "<pre>";print_r($result);// die;
							if($result->printTipoError <> 0){
								$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
								// print_r($a);die();
								// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
								if(isset($a['NewDataSet']['Table']['f_detalle'])){
									if(is_array($a['NewDataSet']['Table']['f_valor'])){
										$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
									}else{
										$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
									}
								}else{
									if(isset($a['NewDataSet']['Table']['f_detalle'])){
										foreach($a['NewDataSet']['Table'] AS $errores){
											if(is_array($errores['f_valor'])){
												$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
											}else{
												$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
											}
										}
									}
								}
							}
						} catch (\Exception $sp) {
							// echo "<pre>";echo $pvstrDatos;// die;
							// echo "<pre>Error creación partes SIESA ";print_r($sp);
							Yii::error("Error creación partes SIESA ".  $sp, "error", "application.controller.ParteController");
						}
					}
				}

				// ASOCIAR ITEM-EXTENSION
				$count = count($array_errores_archivo ?? []);
				if($count == 0){
                    // Recorrer marcas de la parte
                    $ind=1;
                    $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';

					if(Yii::$app->request->post($referencia_alterna)){
						$l=1;
						$version_tipo_registro = '02';

						// Inicio transacción
						// $lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";
						$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";
						
						$lineas_asociacion = '';
						while (Yii::$app->request->post($referencia_alterna)) {
							// Tipo letra configuracion sistema
							if(Yii::$app->params['tipo_letra'] == 'none'){
								$referencia_alterna = TRIM(Yii::$app->request->post($referencia_alterna));
							}
							if(Yii::$app->params['tipo_letra'] == 'uppercase'){
								$referencia_alterna = mb_strtoupper(TRIM(Yii::$app->request->post($referencia_alterna)));
							}
							if(Yii::$app->params['tipo_letra'] == 'lowercase'){
								$referencia_alterna = mb_strtolower(TRIM(Yii::$app->request->post($referencia_alterna)));
							}
							if(Yii::$app->params['tipo_letra'] == 'capitalize'){
								$referencia_alterna = ucwords(TRIM(Yii::$app->request->post($referencia_alterna)));
							}

							$codigo_extension_detalle = substr($referencia_alterna,0,20);
							$codigo_extension_detalle = mb_convert_encoding($codigo_extension_detalle, "ISO-8859-1", mb_detect_encoding($codigo_extension_detalle,"auto",true));

							// Información parte transacción
							$lineas_asociacion.= "<Linea>".
								str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
								str_pad('121', 4, "0", STR_PAD_LEFT).	// Tipo de registro
								$subtipo_registro.	// Subtipo de registro
								$version_tipo_registro.	// Versión del tipo de registro
								$cia.	// Compañía
								$accion['Creacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
								$consecutivo.	// Codigo item
								str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
								str_pad($codigo_extension_detalle, 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
								str_pad('', 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
								(Yii::$app->request->post('Parte')['activate']?Yii::$app->request->post('Parte')['activate']:Parte::findOne($id_parte)->activate).	// Estado del ítem
								str_pad($fecha_inactivacion, 8, " ", STR_PAD_RIGHT).	// Fecha de inactivación
								$fecha_creacion.	// Fecha de creación
							"</Linea>\n\t\t";

							$ind++;
							$referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
							$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
						}
						$lineas.= $lineas_asociacion;

						// Fin transacción
						// $lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";
						$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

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
						// Yii::error('ASOCIACIÓN ITEM-EXTENSION PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");

						$printTipoError = 0;
						$client = new \SoapClient(Yii::$app->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
						$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
						// echo "<pre>";print_r($result->printTipoError);die;
						if($result->printTipoError <> 0){
							$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
							// print_r($a);die();
							// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
							if(isset($a['NewDataSet']['Table']['f_detalle'])){
								if(is_array($a['NewDataSet']['Table']['f_valor'])){
									$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
								}else{
									$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
								}
							}else{
								if(isset($a['NewDataSet']['Table']['f_detalle'])){
									foreach($a['NewDataSet']['Table'] AS $errores){
										if(is_array($errores['f_valor'])){
											$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
										}else{
											$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
										}
									}
								}
							}
						}
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);die;
				return $array_errores_archivo;
			}else{
				return $array_errores_archivo[] = '<li><label><b>No se envía información de la parte.</b></label></li>';
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
	}

	/**
	** Consulta inventario para una parte como sus respectivas extensiones
	**/
    public function actionInventario($id_parte = null){
		try{
			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			$array_partes = [];

			if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
				// Validar disponibilidad WS infomante
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWS());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.ParteController");
					$array_partes['success'] = $resp->success;
					$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
					return json_encode($array_partes);
					exit();
				}
			}

			if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
				// Validar disponibilidad WS SIESA
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWSSIESA());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.ParteController");
					$array_partes['success'] = $resp->success;
					$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
					// return json_encode($array_partes);
					// exit();
				}
			}

			if(!$id_parte)
				$id_parte = Yii::$app->request->post('id_parte');

			$array_partes = (new Consultas)->inventarioInfomante($id_parte);

			// echo "<pre>";print_r($array_partes);die;
			return json_encode($array_partes);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Se busca partes mediante metodo ajax
     * @param string nombre parte
     * @return $array
     */
    public function actionBusquedapartesajax(){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			$cond_nombre = '';
			if($_GET['q'])
				$cond_nombre = "AND TRIM(parte.nombre) like '%".$_GET['q']."%' OR TRIM(parte.referencia_inteligente) like '%".$_GET['q']."%'";

			$dataparte = Parte::find()
				->where("activate = 1 $cond_nombre")
				->limit(50)
			->All();
			$array = [];
			foreach($dataparte AS $parte){
				$array[$parte->id_parte] = [
					'id_parte' => $parte->id_parte,
					'nombre' => TRIM($parte->nombre).' - '.TRIM($parte->referencia_inteligente),
					'referencia_inteligente' => $parte->referencia_inteligente,
					'unidad_medida' => TRIM($parte->unidadMedidaCompra->nombre),
					'grupo_inventario' => TRIM($parte->grupoInventario->grupoInventarioPadre->nombre),
					'subgrupo_inventario' => TRIM($parte->grupoInventario->nombre),
					'tipo_inventario' => TRIM($parte->tipoInventario->nombre)?TRIM($parte->tipoInventario->nombre):'-',
				];
			}

			return $array;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo consultar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Se busca partes con sus extensiones mediante metodo ajax
     * @param string nombre parte
     * @return $array
     */
    public function actionBusquedapartesmarcasajax(){
		try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

			$cond_tipoinventario = '';
			if($_GET['llamado_desde'] == 'formato_ot' && Yii::$app->params['tipoinventario_partes_mostradas_formato_ot']){
				$cond_tipoinventario = "id_tipo_inventario IN (select id_tipo_inventario from tipo_inventario where codigo IN ('".implode("','",Yii::$app->params['tipoinventario_partes_mostradas_formato_ot'])."')) AND ";
			}

			$cond_nombre = '';
			if($_GET['q']){
				$datapartemarca = ParteMarca::find()
					->select('parte_id')
					->where("TRIM(parte_marca.codigo_barra_id)=:codigo_barra_id AND parte_marca.activate=:activate", [':codigo_barra_id' => $_GET['q'], ':activate' => 1])
				->all();
				 // echo "<pre>datapartemarca ";print_r($datapartemarca); 
				 $array_datapartemarca = [];
				 foreach($datapartemarca AS $partemarca){
					  // echo "<pre>partemarca ";print_r($partemarca);
					  $array_datapartemarca[] = $partemarca->parte_id;
				 }

				 if(count($array_datapartemarca ?? []) > 0){
					 $_GET['llamado_desde'] = 'codigo_barras';
					$cond_nombre = "
						AND (
							TRIM(parte.nombre) like '%".$_GET['q']."%' 
							OR TRIM(parte.referencia_inteligente) like '%".$_GET['q']."%'
							OR parte.id_parte IN (".implode(',',$array_datapartemarca).")
						)
					";
				 }else{
					$cond_nombre = "
						AND (
							TRIM(parte.nombre) like '%".$_GET['q']."%' 
							OR TRIM(parte.referencia_inteligente) like '%".$_GET['q']."%'
						)
					";
				 }
			}

			$dataparte = Parte::find()->where("$cond_tipoinventario parte.activate = 1 $cond_nombre");

			if ($_GET['q'] && isset($_GET['llamado_desde']) && $_GET['llamado_desde'] == 'codigo_barras') {
				$dataparte->innerJoin(
					'parte_marca',
					'parte_marca.parte_id = parte.id_parte AND parte_marca.activate = 1'
				)->andWhere([
					'and',
					['=', 'TRIM(parte_marca.codigo_barra_id)', trim($_GET['q'] ?? '')]
				]);
			}

			if(Yii::$app->params['cod_grupo_inventario']){
				$dataparte->innerJoin(
					"grupo_inventario AS sgi",
					"sgi.id_grupo_inventario = grupo_inventario_id"
				);

				$dataparte->innerJoin(
					"grupo_inventario as gi",
					"sgi.grupo_inventario_padre_id = gi.id_grupo_inventario AND gi.codigo IN ('".implode("','",Yii::$app->params['cod_grupo_inventario'])."')"
				);
			}

			// Ejecutar la consulta con límite
			$resultados = $dataparte->limit(50)->all();

			$array = [];
			$cant_marcas = 0;
			foreach($resultados AS $parte){
				foreach ($parte->parteMarcas AS $key1 => $parteMarcas) {
					if($parteMarcas){
						if($parteMarcas->activate == 1){
							$array_general_parte['PM-'.$parteMarcas->id_parte_marca] = trim($parte->referencia_inteligente).' - '.trim($parte->nombre).' ('.trim($parteMarcas->referencia_alterna).')';

							// echo "<pre>";print_r($value->parteMarca->parteMarcaUbicacions);
							$data_proveedor = '';
							if(Yii::$app->params['oc_in_ot'] == 1){
								if($parteMarcas->parteMarcaUbicacions){
									foreach($parteMarcas->parteMarcaUbicacions AS $valUbic){
										if($valUbic->activate == 1){
											$data_proveedor = '<u>Proveedor:</u> '.$valUbic->proveedor->descripcion.' <u>Precio:</u> $'.$valUbic->valor_segun_proveedor;
										}
									}
								}
							}else{
								$objetos = new SuministrosController(null,null);
								$objetos->actionCargarCodigos();
								$costosParte = (new Consultas)->consultaCostoParte($parteMarcas->parte_id, $parteMarcas->id_parte_marca, $objetos->cod_entradaalmacen);
								// echo '<pre>costosParte ';print_r($costosParte);
								$data_proveedor = '<u>Proveedor:</u> '.$costosParte[0]['proveedor'].' <u>Precio:</u> $'.round($costosParte[0]['costo_promedio'],1);
							}

							if (isset($_GET['llamado_desde']) && $_GET['llamado_desde'] == 'codigo_barras') {
								if($parteMarcas->codigo_barra_id == $_GET['q']){
									$array['PM-'.$parteMarcas->id_parte_marca] = [
										'id_parte' => $parte->id_parte,
										'id_parte_marca' => 'PM-'.$parteMarcas->id_parte_marca,
										'nombre' => TRIM($parte->nombre).' - '.TRIM($parte->referencia_inteligente),
										'referencia_inteligente' => $parte->referencia_inteligente,
										'unidad_medida' => TRIM($parte->unidadMedidaCompra->nombre),
										'grupo_inventario' => TRIM($parte->grupoInventario->grupoInventarioPadre->nombre),
										'subgrupo_inventario' => TRIM($parte->grupoInventario->nombre),
										'tipo_inventario' => TRIM($parte->tipoInventario->nombre)?TRIM($parte->tipoInventario->nombre):'-',
										'referencia_alterna' => TRIM($parteMarcas->referencia_alterna),
										'data_proveedor' => $data_proveedor,
										'codigo_barras' => $parteMarcas->codigo_barra_id?$parteMarcas->codigo_barra_id:'-',
									];
								}
							}else{
								$array['PM-'.$parteMarcas->id_parte_marca] = [
									'id_parte' => $parte->id_parte,
									'id_parte_marca' => 'PM-'.$parteMarcas->id_parte_marca,
									'nombre' => TRIM($parte->nombre).' - '.TRIM($parte->referencia_inteligente),
									'referencia_inteligente' => $parte->referencia_inteligente,
									'unidad_medida' => TRIM($parte->unidadMedidaCompra->nombre),
									'grupo_inventario' => TRIM($parte->grupoInventario->grupoInventarioPadre->nombre),
									'subgrupo_inventario' => TRIM($parte->grupoInventario->nombre),
									'tipo_inventario' => TRIM($parte->tipoInventario->nombre)?TRIM($parte->tipoInventario->nombre):'-',
									'referencia_alterna' => TRIM($parteMarcas->referencia_alterna),
									'data_proveedor' => $data_proveedor,
									'codigo_barras' => $parteMarcas->codigo_barra_id?$parteMarcas->codigo_barra_id:null,
								];
							}
						}
					}else{
						$array['P-'.$parte->id_parte] = trim($v->referencia_inteligente).' - '.trim($parte->nombre);
					}
				}
			}

			return $array;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo consultar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }
}
