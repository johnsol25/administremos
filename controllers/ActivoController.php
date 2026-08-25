<?php

namespace app\controllers;

use Yii;
use app\models\Activo;
use app\models\ActivoSearch;
use yii\web\Controller;
use yii\web\Session;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use app\models\VersionPesv;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Consultas;
use app\models\NotaAyuda;
use app\models\Elemento_menu;
use app\models\Parte;
use app\models\ParteMarca;
use app\models\CalidadRepuesto;
use app\models\Marca;
use app\models\Area;
use app\models\ActivoActivoAtributo;
use app\models\TipoActivo;
use app\models\TipoServicio;
use app\models\ModoOperacional;
use app\models\EstructuraArbol;
use app\models\FuncionActivo;
use app\models\Bodega;
use app\models\BodegaActivo;
use app\models\MarcaActivo;
use app\models\ActivoArea;
use app\models\Tarea;

use app\models\Ubicacion;
use app\models\Prioridad;
use app\models\Criticidad;
use app\models\SistemaMedida;
use app\models\VariableControl;
use app\models\VariableControlActivo;
use app\models\Documento;
use app\models\ClaseDocumento;
use app\models\MantoExterno;
use app\models\Empleado;
use app\models\EmpleadoCargo;
use app\models\EmpleadoActivo;
use app\models\UsuarioEmpleado;
use app\models\AccidentesIncidentes;
use app\models\ContenidoTransaccion;
use app\models\MotivoDesincorporacion;

use app\models\Revision;
use app\models\RevisionActivo;
use app\models\TipoAlistamiento;
use app\models\TipoAlistamientoActivo;
use ZipArchive;

use Mpdf\Mpdf; //https://mpdf.github.io/

/**
 * ActivoController implements the CRUD actions for Activo model.
 */
class ActivoController extends Controller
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

        $respuesta = (new Users)->verificar_accesos_opciones_user($objeto, 'vehiculo');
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
     * Lists all Activo models.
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

        // Se consulta id_modulo porque esta en otro controlador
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
				if($count < 2) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS DOS HOJAS CON INFORMACIÓN (INFORMACION BASICA Y VARIABLES CONTROL)";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				//-------------------------- SE CARGA HOJA ACTIVOS
				// echo "<pre>";print_r($info[0][0]);die;
				if(!isset($info[0][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA ACTIVOS DEBE TENER INFORMACIÓN";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$CalidadRepuesto = CalidadRepuesto::find()
					->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
				->All();
				$array_calidad_repuesto = [];
				foreach($CalidadRepuesto AS $data){
					$array_calidad_repuesto[strtoupper($data->codigo)] = $data->id_calidad_repuesto;
				}

				$centrocosto = Ubicacion::find()
					->where("activate=:activate", [":activate" => 1])
				->all();
				$array_centro_costo = [];
				foreach ($centrocosto as $key => $data) {
					$array_centro_costo[strtoupper($data->codigo)] = $data->id_ubicacion;
				}		

				$Area = Area::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_area = [];
				foreach ($Area as $key => $data) {
					$array_area[strtoupper($data->codigo)] = $data->id_area;
				}

				$Criticidad = Criticidad::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_criticidad = [];
				foreach ($Criticidad as $key => $data) {
					$array_criticidad[strtoupper($data->codigo)] = $data->id_criticidad;
				}

				$tipoActivo = TipoActivo::find()
					// ->where("activate=:activate", [":activate" => 1])
					->where("activate=:activate AND id_tipo_activo<>:id_tipo_activo AND clasificacion<>:clasificacion", [":clasificacion" => "EMPLEADO", ":activate" => 1, ':id_tipo_activo' => Yii::$app->params['id_tipo_equipamento']])
				->All();
				$array_tipo_uso_activo = [];
				foreach ($tipoActivo as $key => $data) {
					$array_tipo_uso_activo[strtoupper($data->codigo)] = $data->id_tipo_activo;
				}

				$TipoServicio = TipoServicio::find()
					->where("activate=:activate", [":activate" => 1])
				->All();
				$array_tipo_servicio = [];
				foreach ($TipoServicio as $key => $data) {
					$array_tipo_servicio[strtoupper($data->codigo)] = $data->id_tipo_servicio;
				}

				$SistemaMedida = SistemaMedida::find()
					->where('activate=:activate AND tipo=:tipo AND id_empresa=:id_empresa', [':activate' => 1, ':tipo' => 'U', ':id_empresa' => Yii::$app->user->identity->id_empresa])
				->All();
				$array_sistema_medida = [];
				foreach($SistemaMedida AS $data){
					$array_sistema_medida[strtoupper($data->codigo)] = $data->id_sistema_medida;
				}

				$motivodesincorporacion = MotivoDesincorporacion::find()
					->where('activate=:activate AND id_empresa=:id_empresa', [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
				->All();
				$array_motivo_desincorporacion = [];
				foreach($motivodesincorporacion AS $data){
					$array_motivo_desincorporacion[strtoupper($data->codigo)] = $data->id_motivo_desincorporacion;
				}

				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja1 = 58;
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

				$array_activos_creados = [];
				$i=0;
				foreach($array_data AS $valores){
					// Validar que la parte, tenga la marca y la extensión
					$parte_marca = ParteMarca::findOne([
						'parte_id' => Parte::findOne(['referencia_inteligente' => TRIM(strtoupper($valores[0])), 'activate' => 1])->id_parte,
						'marca_id' => Marca::findOne(['codigo' => TRIM(strtoupper($valores[1])), 'activate' => 1])->id_marca,
						'referencia_alterna' => TRIM(strtoupper($valores[2])),
						'activate' => 1
					]);

					if(!$parte_marca){
						$array_errores_archivo[] = 'La parte con referencia inteligente <em class = "text-danger"><u>'.$valores[0].'</u></em> y marca <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if(!$valores[3] || !$array_calidad_repuesto[strtoupper($valores[3])]){
						$array_errores_archivo[] = 'La calidad repuesto de Código <em class = "text-danger"><u>'.$valores[3].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if(!$valores[4]){
						$array_errores_archivo[] = 'El código activo es obligatorio del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos".';
					}

					if(!$valores[6]){
						$array_errores_archivo[] = 'El nombre es obligatorio del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos".';
					}

					if($valores[7] && !$array_centro_costo[strtoupper($valores[7])]){
						$array_errores_archivo[] = 'El centro de costo de Código <em class = "text-danger"><u>'.$valores[7].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if(!$valores[8] || !$array_area[strtoupper($valores[8])]){
						$array_errores_archivo[] = 'El código área de Código <em class = "text-danger"><u>'.$valores[8].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if(!$valores[9]){
						$array_errores_archivo[] = 'La serie(VIN) es obligatoria del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos".';
					}

					if($valores[10] && !$array_criticidad[strtoupper($valores[10])]){
						$array_errores_archivo[] = 'La criticidad de Código <em class = "text-danger"><u>'.$valores[10].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if(!$valores[11] || !$array_tipo_uso_activo[strtoupper($valores[11])]){
						$array_errores_archivo[] = 'El tipo uso activo de Código <em class = "text-danger"><u>'.$valores[11].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if(!$valores[12] || !$array_tipo_servicio[strtoupper($valores[12])]){
						$array_errores_archivo[] = 'El tipo servicio de Código <em class = "text-danger"><u>'.$valores[12].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if((!$valores[13] && $valores[13] != 0) || !is_numeric($valores[13]) || !in_array(TRIM($valores[13]), [0,1])){
						$array_errores_archivo[] = 'La información de la columna rotación <em class = "text-danger"><u>'.$valores[13].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					// $activo_padre = Activo::findOne(['codigo' => $valores[15]]);
					// if(!$activo_padre){
						// $array_errores_archivo[] = 'El código del activo padre <em class = "text-danger"><u>'.$valores[15].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					// }

					if($valores[14] && (!is_numeric($valores[14]) || !in_array(TRIM($valores[14]), [1,2]))){
						$array_errores_archivo[] = 'La información de la columna modo operacional <em class = "text-danger"><u>'.$valores[14].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[16] && !$array_sistema_medida[strtoupper($valores[16])]){
						$array_errores_archivo[] = 'La unidad medida del activo de Código <em class = "text-danger"><u>'.$valores[16].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[17] && ($valores[17] < 0 || !is_numeric($valores[17]))){
						$array_errores_archivo[] = 'El ancho del activo <em class = "text-danger"><u>'.$valores[17].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if($valores[18] && ($valores[18] < 0 || !is_numeric($valores[18]))){
						$array_errores_archivo[] = 'EL largo del activo <em class = "text-danger"><u>'.$valores[18].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if($valores[19] && ($valores[19] < 0 || !is_numeric($valores[19]))){
						$array_errores_archivo[] = 'La información de la columna alto del activo <em class = "text-danger"><u>'.$valores[19].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "marcas" no es válida.';
					}

					if($valores[20] && !$array_sistema_medida[strtoupper($valores[20])]){
						$array_errores_archivo[] = 'La unidad medida peso de Código <em class = "text-danger"><u>'.$valores[20].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[21] && ($valores[21] < 0 || !is_numeric($valores[21]))){
						$array_errores_archivo[] = 'EL valor peso <em class = "text-danger"><u>'.$valores[21].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					// if($valores[24] && ($valores[24] < 0 || !is_numeric($valores[24]))){
						// $array_errores_archivo[] = 'El número orden compra <em class = "text-danger"><u>'.$valores[24].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					// }

					$partes_fecha = explode('-', $valores[25]);
					if($valores[25] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha pedido <em class = "text-danger"><u>'.$valores[25].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" debe tener el formato (YYYY-MM-DD).';
					}

					$partes_fecha = explode('-', $valores[26]);
					if($valores[26] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha llegada <em class = "text-danger"><u>'.$valores[26].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" debe tener el formato (YYYY-MM-DD).';
					}

					if($valores[27] && ($valores[27] < 0 || !is_numeric($valores[27]))){
						$array_errores_archivo[] = 'El valor compra <em class = "text-danger"><u>'.$valores[27].'</u></em> del activo código <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if((!$valores[28] && !$valores[28] === 0)|| (!is_numeric($valores[28]) || !in_array(TRIM($valores[28]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna estado <em class = "text-danger"><u>'.$valores[28].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					$partes_fecha = explode('-', $valores[29]);
					if($valores[29] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha desincorporación <em class = "text-danger"><u>'.$valores[29].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" debe tener el formato (YYYY-MM-DD).';
					}

					if($valores[31] && !$array_motivo_desincorporacion[strtoupper($valores[31])]){
						$array_errores_archivo[] = 'El motivo desincorporación de Código <em class = "text-danger"><u>'.$valores[31].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					$partes_fecha = explode('-', $valores[33]);
					if($valores[33] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha inicio operación <em class = "text-danger"><u>'.$valores[33].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" debe tener el formato (YYYY-MM-DD).';
					}

					$partes_fecha = explode('-', $valores[34]);
					if($valores[34] && (count($partes_fecha) <> 3 || !@checkdate($partes_fecha[1], $partes_fecha[2], $partes_fecha[0]))){
						$array_errores_archivo[] = 'La fecha valor actual por avalúo <em class = "text-danger"><u>'.$valores[34].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" debe tener el formato (YYYY-MM-DD).';
					}

					if($valores[35] && !is_numeric($valores[35])){
						$array_errores_archivo[] = 'El valor actual por avalúo <em class = "text-danger"><u>'.$valores[35].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if($valores[36] && !$array_sistema_medida[strtoupper($valores[36])]){
						$array_errores_archivo[] = 'La unidad medida capacidad productiva de Código <em class = "text-danger"><u>'.$valores[36].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[37] && !is_numeric($valores[37])){
						$array_errores_archivo[] = 'La cantidad capacidad productiva <em class = "text-danger"><u>'.$valores[37].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[38] && !$array_sistema_medida[strtoupper($valores[38])]){
						$array_errores_archivo[] = 'La unidad medida vida útil activo de Código <em class = "text-danger"><u>'.$valores[38].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[39] && !is_numeric($valores[39])){
						$array_errores_archivo[] = 'El valor vida útil activo <em class = "text-danger"><u>'.$valores[39].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if($valores[41] && strlen($valores[41]) <> 6){
						$array_errores_archivo[] = 'La placa <em class = "text-danger"><u>'.$valores[41].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[42] && !is_numeric($valores[42])){
						$array_errores_archivo[] = 'La potencia (hp) <em class = "text-danger"><u>'.$valores[42].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[43] && !is_numeric($valores[43])){
						$array_errores_archivo[] = 'La cilindrada (cc) <em class = "text-danger"><u>'.$valores[43].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[47] && (!is_numeric($valores[47]) || strlen($valores[47]) <> 4)){
						$array_errores_archivo[] = 'El año modelo <em class = "text-danger"><u>'.$valores[47].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					if($valores[48] && (!is_numeric($valores[48]) || !in_array(TRIM($valores[48]), [0,1]))){
						$array_errores_archivo[] = 'La información de la columna tiene valor financiero <em class = "text-danger"><u>'.$valores[48].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
					}

					if($valores[49] && !is_numeric($valores[49])){
						$array_errores_archivo[] = 'El valor vida útil <em class = "text-danger"><u>'.$valores[49].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válido.';
					}

					$cad = '';
					if($valores[55]){
						$cad.= $valores[55];
					}

					if($valores[55] && $valores[56]){
						$cad.= ',';
					}

					if($valores[56]){
						$cad.= $valores[56];
					}

					if($cad && $cad != ''){
						$responsables = Empleado::find()
							->select('id_empleado, nro_identificacion')
							->where("activate=:activate AND id_empresa=:id_empresa AND nro_identificacion IN (".$cad.")", [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
							->asArray()
						->All();
						$array1 = explode(',', $cad);
						$array_aux = [];
						foreach($responsables AS $data){
							$array2[] = $data['nro_identificacion'];
							$array_aux[$data['nro_identificacion']] = $data['id_empleado'];
						}

						$array_diferencia = array_diff($array1, $array2);
						// echo "<pre>array1 = ";print_r($array1);
						// echo "<pre>array2 = ";print_r($array2);
						// echo "<pre>array_diferencia = ";print_r($array_diferencia);

						$count = count($array_diferencia ?? []);
						if($count > 0){
							if(in_array(TRIM($valores[55]), $array_diferencia)){
								$array_errores_archivo[] = 'La identificación persona responsable <em class = "text-danger"><u>'.$valores[55].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
								// $id_responsable = 
							}

							if(in_array(TRIM($valores[56]), $array_diferencia)){
								$array_errores_archivo[] = 'La identificación persona responsable del cuidado directo <em class = "text-danger"><u>'.$valores[56].'</u></em> del activo <em class = "text-danger"><u>'.$valores[4].'</u></em> en la hoja "activos" no es válida.';
								// $id_responsable_cuidado = 
							}
						}
					}

					if(strtoupper(Yii::$app->user->identity->codigo_empresa) != strtoupper($valores[57])){
						$array_errores_archivo[] = 'El Código de la empresa <em class = "text-danger"><u>'.$valores[57].'</u></em> en la hoja "activos" no es válido.';
					}

					if($i==0){
						$data_version_pesv = VersionPesv::find()
							->select('id_version_pesv')
							->innerJoin('empresa', 'version_pesv.id_empresa = empresa.id_empresa AND version_pesv.activate = 1')
							->Where('empresa.codigo=:codigo',[':codigo' => $valores[57]])
						->One();
					}
					$i++;

					// echo "<pre>";print_r($array_errores_archivo);die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$estructuraarbol = new EstructuraArbol();
					$estructuraarbol->codigo = null;
					$estructuraarbol->nombre = TRIM($valores[6]);
					$estructuraarbol->orden = 1;				
					$estructuraarbol->icono = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];
					$estructuraarbol->estructura_arbol_padre_id = 0;
					$estructuraarbol->clase_original_id = 0;
					$estructuraarbol->usuario_id = Yii::$app->user->id;
					$estructuraarbol->fecha_creacion = date('Y-m-d H:i:s');
					$estructuraarbol->activate = 1;
					$estructuraarbol->id_arbol = 1;
					$estructuraarbol->temporal = 0;
					$estructuraarbol->id_estructura_activo = 0;
					$estructuraarbol->orden_activo = 1;
					$estructuraarbol->default_system = 0;
					if(!$estructuraarbol->save()){
						Yii::error("No se pudo guardar la estructura arbol: " . print_r($estructuraarbol->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($estructuraarbol->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}				

					$activo = new activo();
					$activo->id_estructura_arbol = $estructuraarbol->id_estructura_arbol;
					$activo->id_calidad_repuesto = $array_calidad_repuesto[TRIM(strtoupper($valores[3]))];
					$activo->codigo = TRIM($valores[4]);
					$activo->codigo_alterno = TRIM($valores[5]);
					$activo->nombre = TRIM($valores[6]);
					$activo->id_ubicacion = $valores[7];

					$activo->Serie_VIN = $valores[9];
					$activo->id_criticidad = $array_cuenta_contable[strtoupper($valores[10])];
					$activo->id_tipo_activo = $array_tipo_uso_activo[strtoupper($valores[11])];
					$activo->id_tipo_servicio = $array_tipo_servicio[strtoupper($valores[12])];
					$activo->rotacion = TRIM($valores[13]);
					$activo->id_modo_operacional = TRIM($valores[14]);

					$activo->unidad_medida_medida_id = $array_sistema_medida[strtoupper($valores[16])];
					$activo->ancho = TRIM($valores[17]);
					$activo->largo = TRIM($valores[18]);
					$activo->alto = TRIM($valores[19]);
					$activo->unidad_medida_peso_id = $array_sistema_medida[strtoupper($valores[20])];
					$activo->valor_peso = TRIM($valores[21]);
					$activo->fronteras = TRIM($valores[22]);
					$activo->interfaces = TRIM($valores[23]);
					$activo->numero_orden_compra = TRIM($valores[24]);				
					$activo->fecha_solicitud = TRIM($valores[25]);
					$activo->fecha_llegada = TRIM($valores[26]);
					$activo->valor_compra = TRIM($valores[27]);
					$activo->activate = TRIM($valores[28]);
					$activo->fecha_desincorporacion = TRIM($valores[29]);
					$activo->responsable_desincorporacion = TRIM($valores[30]);
					$activo->id_motivo_desincorporacion = (string)$array_motivo_desincorporacion[strtoupper($valores[31])];
					$activo->manera_desincorporacion = TRIM($valores[32]);
					$activo->fecha_inicio_operacion = TRIM($valores[33]);
					$activo->fecha_valor_actual = TRIM($valores[34]);
					$activo->valor_actual = TRIM($valores[35]);
					$activo->unidad_medida_capacidad_id = $array_sistema_medida[strtoupper($valores[36])];				
					$activo->valor_capacidad = TRIM($valores[37]);
					$activo->unidad_medida_vida_util_activo = (string)$array_sistema_medida[strtoupper($valores[38])];
					$activo->valor_vida_util_activo = TRIM($valores[39]);
					$activo->color = TRIM($valores[40]);
					$activo->placa = TRIM($valores[41]);
					$activo->potencia = TRIM($valores[42]);
					$activo->cilindrada = TRIM($valores[43]);
					$activo->linea1 = TRIM($valores[44]);
					$activo->linea2 = TRIM($valores[45]);
					$activo->linea3 = TRIM($valores[46]);
					$activo->id_modelo = TRIM($valores[47]);
					$activo->tiene_valor_financiero = TRIM($valores[48]);
					$activo->valor_vida_util = TRIM($valores[49]);
					$activo->plaqueta_identificacion = TRIM($valores[50]);
					$activo->identificacion_propietario = TRIM($valores[51]);
					$activo->nombre_propietario = TRIM($valores[52]);
					$activo->identificacion_empresa_afilliacion = TRIM($valores[53]);
					$activo->nombre_empresa_afilliacion = TRIM($valores[54]);
					$activo->id_parte = $parte_marca->attributes['parte_id'];
					$activo->id_parte_marca = $parte_marca->attributes['id_parte_marca'];
					$activo->id_version_pesv = $data_version_pesv->id_version_pesv;
					$activo->marca = (string)Marca::findOne(['codigo' => TRIM(strtoupper($valores[1])), 'activate' => 1])->id_marca;
					$activo->usuario_id = Yii::$app->user->id;
					$activo->fecha_creacion = date('Y-m-d H:i:s');
					if(!$activo->save()){
						Yii::error("No se pudo guardar la activo: " . print_r($activo->getErrors(), true), "error", "application.controller.ActivoController");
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

					$activoarea = new ActivoArea();
					$activoarea->id_activo = $activo->id_activo;
					$activoarea->codigo = $activo->codigo;
					$activoarea->id_area = $array_area[strtoupper($valores[8])];
					$activoarea->activate = 1;
					$activoarea->usuario_id = Yii::$app->user->id;
					$activoarea->fecha_creacion = date('Y-m-d H:i:s');
					if(!$activoarea->save()){
						Yii::error("No se pudo guardar la activoarea: " . print_r($activoarea->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();

						$array_errores_archivo = [];
						foreach($activoarea->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}

					$modelmarca = new MarcaActivo();
					$modelmarca->id_activo = $activo->id_activo;
					$modelmarca->id_marca = $activo->marca;
					$modelmarca->id_parte_marca = $activo->id_parte_marca;
					$modelmarca->id_calidad_repuesto = $activo->id_calidad_repuesto;
					$modelmarca->valor_activo = $activo->valor_actual?$activo->valor_actual:0;
					$modelmarca->usuario_id = Yii::$app->user->id;
					$modelmarca->fecha_creacion = date('Y-m-d H:i:s');
					$modelmarca->activate = 1;
					if(!$modelmarca->save()){
						Yii::error("No se pudo guardar historial marca: " . print_r($modelmarca->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();

						$array_errores_archivo = [];
						foreach($modelmarca->getErrors() AS $data_errores){
							$array_errores_archivo[] = $data_errores[0];
						}
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						exit;
					}

					if($valores[55]){
						$empleadoactivo = new EmpleadoActivo();
						$empleadoactivo->id_empleado = (string)$array_aux[$valores[55]];
						$empleadoactivo->id_activo = $activo->id_activo;
						$empleadoactivo->codigo = $activo->codigo;
						$empleadoactivo->actividad = '1';
						$empleadoactivo->activate = 1;
						$empleadoactivo->usuario_id = Yii::$app->user->id;
						$empleadoactivo->fecha_creacion = date('Y-m-d H:i:s');
						if(!$empleadoactivo->save()){
							Yii::error("No se pudo guardar la empleadoactivo: " . print_r($empleadoactivo->getErrors(), true), "error", "application.controller.ActivoController");
							$transaction->rollback();
							
							$array_errores_archivo = [];
							foreach($empleadoactivo->getErrors() AS $data_errores){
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

					if($valores[56]){
						$empleadoactivo = new EmpleadoActivo();
						$empleadoactivo->id_empleado = (string)$array_aux[$valores[56]];
						$empleadoactivo->id_activo = $activo->id_activo;
						$empleadoactivo->codigo = $activo->codigo;
						$empleadoactivo->actividad = '2';
						$empleadoactivo->activate = 1;
						$empleadoactivo->usuario_id = Yii::$app->user->id;
						$empleadoactivo->fecha_creacion = date('Y-m-d H:i:s');
						if(!$empleadoactivo->save()){
							Yii::error("No se pudo guardar la empleadoactivo: " . print_r($empleadoactivo->getErrors(), true), "error", "application.controller.ActivoController");
							$transaction->rollback();
							
							$array_errores_archivo = [];
							foreach($empleadoactivo->getErrors() AS $data_errores){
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

					$array_activos_creados[TRIM(strtoupper($activo->codigo))] = $activo->id_activo;

					$array_taxonomia_activos[$activo->id_estructura_arbol] = [
						'cod_activo' => $valores[4],
						'cod_activo_padre' => $valores[15],
						'id_activo' => $activo->id_activo,
						'placa' => TRIM($valores[41]),
					];
				}

				// Validar que los activos padres existen. Si se asigna un padre
				foreach($array_taxonomia_activos AS $id_estructura_arbol => $valores){
					$parte_padre =  Activo::findOne(['codigo' => $valores['cod_activo']]);
					if(!$parte_padre && $valores['cod_activo']){
						$array_errores_archivo[] = 'El código del activo padre <em class = "text-danger"><u>'.$valores['cod_activo_padre'].'</u></em> del activo <em class = "text-danger"><u>'.$valores['cod_activo'].'</u></em> en la hoja "activo" no es válido.';
					}

					$parte_padre =  Activo::findOne(['codigo' => $valores['cod_activo_padre']]);
					if(!$parte_padre && $valores['cod_activo_padre']){
						$array_errores_archivo[] = 'El código del activo <em class = "text-danger"><u>'.$valores['cod_activo'].'</u></em> del activo padre <em class = "text-danger"><u>'.$valores['cod_activo_padre'].'</u></em> en la hoja "activo" no es válido.';
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// Se busca el id_estructura_arbol bodega del nodo origen(empresa)
				$EstructuraArbol = Bodega::find()
					->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = bodega.id_estructura_arbol')
					->where("bodega.activate=:activate AND estructura_arbol.id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 2, 'estructura_arbol_padre_id' => 0])
				->One();

				foreach($array_taxonomia_activos AS $id_estructura_arbol => $valores){
					// Si se agrega nodo padre a la parte en el archivo excel
					if($valores['cod_activo_padre']){
						// Consultar si el activo se comporta como bodega
						$activo_padre = Activo::findOne(['codigo' => $valores['cod_activo_padre']]);
						$id_estructura_activo = $activo_padre->id_estructura_arbol;
						$bodega = Bodega::findOne(['id_estructura_arbol' => $activo_padre->id_estructura_arbol]);
						if($bodega->attributes){
							$id_estructura_arbol_padre = $activo_padre->id_estructura_arbol;
							$id_bodega_destino = $bodega->attributes['id_bodega'];
						}else{
							$estructuraarbol = EstructuraArbol::findOne(['id_arbol' => 1, 'estructura_arbol_padre_id' => 0]);
							$id_estructura_arbol_padre = $estructuraarbol->attributes['id_estructura_arbol'];
							$id_bodega_destino = $EstructuraArbol['attributes']['id_bodega'];
						}
					}else{
						$id_estructura_arbol_padre = EstructuraArbol::findOne(['activate' => 1, "id_arbol" => 2, 'estructura_arbol_padre_id' => 0])->attributes['id_estructura_arbol'];
						$id_estructura_activo = EstructuraArbol::findOne(['activate' => 1, "id_arbol" => 1, 'estructura_arbol_padre_id' => 0])->attributes['id_estructura_arbol'];
						$id_bodega_destino = $EstructuraArbol['attributes']['id_bodega'];
					}

					// Actualizar taxonomia activos
					EstructuraArbol::updateAll(
						[
							'clase_original_id' => $id_estructura_arbol,
							'codigo' => $id_estructura_arbol,
							'estructura_arbol_padre_id' => $id_estructura_arbol_padre,
							'id_estructura_activo' => $id_estructura_activo,
						], 'id_estructura_arbol = '.$id_estructura_arbol
					);

					// Insertar activo en la Bodega Empresa
					$BodegaActivo = new BodegaActivo();
					$BodegaActivo->id_activo = $valores['id_activo'];
					$BodegaActivo->codigo = $valores['cod_activo'];
					$BodegaActivo->placa = isset($valores['placa'])?$valores['placa']:'';
					$BodegaActivo->id_bodega = $id_bodega_destino;
					$BodegaActivo->usuario_id = Yii::$app->user->id;
					$BodegaActivo->fecha_creacion = date('Y-m-d H:i:s');
					$BodegaActivo->observacion = 'Se agrega cuando se crea el activo desde cargue masivo';
					$BodegaActivo->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol)));
					$BodegaActivo->activate = 1;
					if(!$BodegaActivo->save()){
						Yii::error("No se pudo insertar activo en la bodega: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar insertar activo en la bodega.'));
						exit;
					}
				}

				// -------------------------- SE CARGA HOJA VARIABLES CONTROL
				// echo "<pre>";print_r($info[1]);die;
				if(!isset($info[1][0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA VARIABLES CONTROL DEBE TENER INFORMACIÓN";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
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
				$array_data = [];$cantidad_columnas_validas_hoja2 = 6;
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

				$array_variables_actualizadas = [];
				foreach($array_data AS $valores){
					if(!$valores[0] || !$array_activos_creados[strtoupper($valores[0])]){
						$array_errores_archivo[] = 'El activo con codigo <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "variables control" no es válido.';
					}

					if(!$valores[1] || !$array_variable_control[strtoupper($valores[1])]){
						$array_errores_archivo[] = 'La variable control de Código <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "variables control" no es válida.';
					}

					if(!is_numeric($valores[2]) || !in_array(TRIM($valores[2]), [1,2,3])){
						$array_errores_archivo[] = 'La información de la columna número variable <em class = "text-danger"><u>'.$valores[2].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "variables control" no es válida.';
					}

					if(!$valores[3] || ($valores[3] < 0 || !is_numeric($valores[3]))){
						$array_errores_archivo[] = 'El valor acum inicial <em class = "text-danger"><u>'.$valores[3].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "activos" no es válido.';
					}

					if(!$valores[4] || ($valores[4] < 0 || !is_numeric($valores[4]))){
						$array_errores_archivo[] = 'El máx. valor por día <em class = "text-danger"><u>'.$valores[4].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "activos" no es válido.';
					}

					if(!$valores[5] || ($valores[5] < 0 || !is_numeric($valores[5]))){
						$array_errores_archivo[] = 'el incr. est. diario <em class = "text-danger"><u>'.$valores[5].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "activos" no es válido.';
					}

					$array_variables_actualizadas[$valores[1]][] = $valores[0];
					
					$count1 = count($array_variables_actualizadas[$valores[1]] ?? []);
					$count2 = count(array_unique($array_variables_actualizadas[$valores[1]]) ?? []);
					if($count1 != $count2){
						$array_errores_archivo[] = 'La código variable de control <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "activos" se encuentra repetido.';
					}

					// echo "<pre>";print_r($array_errores_archivo); // die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0) {
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$variablecontrolactivo = new VariableControlActivo();
					$variablecontrolactivo->id_activo = $array_activos_creados[strtoupper($valores[0])];
					$variablecontrolactivo->codigo = $valores[0];
					$variablecontrolactivo->id_variable_control = $array_variable_control[strtoupper($valores[1])];
					$variablecontrolactivo->num_variable = $valores[2];
					$variablecontrolactivo->valor_variable = TRIM($valores[3]);
					$variablecontrolactivo->valor_max_diario = $valores[4];
					$variablecontrolactivo->ied_estimado_diario = $valores[5];
					$variablecontrolactivo->usuario_id = Yii::$app->user->id;
					$variablecontrolactivo->fecha_creacion = date('Y-m-d H:i:s');
					$variablecontrolactivo->activate = 1;
					if(!$variablecontrolactivo->save()){
						Yii::error("No se pudo guardar los valores variables control: " . print_r($variablecontrolactivo->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($variablecontrolactivo->getErrors() AS $data_errores){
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

				// -------------------------- SE CARGA HOJA VARIABLES CONTROL
				// echo "<pre>";print_r($info[2]);die;
				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja3 = 6;
				foreach($info[2] AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas_hoja3){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				// echo "<pre>array_data = ";print_r($array_data);
				// echo "<pre>array_activos_creados = ";print_r($array_activos_creados);

				foreach($array_data AS $valores){
					if(!$valores[0] || !$array_activos_creados[strtoupper($valores[0])]){
						$array_errores_archivo[] = 'El activo con codigo <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "variables control" no es válido.';
					}

					if(!is_numeric($valores[1]) || !in_array(TRIM($valores[1]), [1,2])){
						$array_errores_archivo[] = 'La información de la columna id función <em class = "text-danger"><u>'.$valores[2].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "variables control" no es válida.';
					}

					// echo "<pre>";print_r($array_errores_archivo);  die;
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

					$funcionactivo = new FuncionActivo();
					$funcionactivo->id_activo = $array_activos_creados[strtoupper($valores[0])];
					$funcionactivo->codigo = $valores[0];
					$funcionactivo->id_funcion = $valores[1];
					$funcionactivo->descripcion = $valores[2];
					// $funcionactivo->usuario_id = Yii::$app->user->id;
					$funcionactivo->fecha_creacion = date('Y-m-d H:i:s');
					// $funcionactivo->activate = 1;
					if(!$funcionactivo->save()){
						Yii::error("No se pudo guardar la funcion activo: " . print_r($funcionactivo->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($funcionactivo->getErrors() AS $data_errores){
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

				// -------------------------- SE CARGA HOJA PERSONAS AUTORIZADAS USO TEMP.
				// echo "<pre>";print_r($info[3]);die;
				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja3 = 6;
				foreach($info[3] AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas_hoja3){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
						}
						$i++;
					}
				}
				// echo "<pre>array_data = ";print_r($array_data);

				foreach($array_data AS $valores){
					if(!$valores[0] || !$array_activos_creados[strtoupper($valores[0])]){
						$array_errores_archivo[] = 'El activo con codigo <em class = "text-danger"><u>'.$valores[0].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "Personas autorizadas uso temp." no es válido.';
					}

					$id_empleado = Empleado::findOne(['nro_identificacion' => TRIM(strtoupper($valores[1])), 'activate' => 1])->id_empleado;
					if(!$id_empleado){
						$array_errores_archivo[] = 'La identificación persona <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "Personas autorizadas uso temp." no es válida.';
					}

					// echo "<pre>";print_r($array_errores_archivo); // die;
					// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo activos',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					$empleadoactivo = new EmpleadoActivo();
					$empleadoactivo->id_empleado = (string)$id_empleado;
					$empleadoactivo->id_activo = $array_activos_creados[strtoupper($valores[0])];
					$empleadoactivo->codigo = $valores[0];
					$empleadoactivo->actividad = '3';
					$empleadoactivo->usuario_id = Yii::$app->user->id;
					$empleadoactivo->fecha_creacion = date('Y-m-d H:i:s');
					$empleadoactivo->activate = 1;
					if(!$empleadoactivo->save()){
						Yii::error("No se pudo guardar los empleadoactivo: " . print_r($empleadoactivo->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						$array_errores_archivo = [];
						foreach($empleadoactivo->getErrors() AS $data_errores){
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
			}else{
				if($_FILES['file_empleado']){
					// echo "<pre>";print_r($_FILES['file_empleado']);
					if(!in_array(pathinfo($_FILES['file_empleado']['name'], PATHINFO_EXTENSION),$extensiones)){
						return $this->render('error-cargue_archivo', [
							'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
							'message' => "TIPO DE ARCHIVO NO PERMITIDO",
						]);
					}

					// https://github.com/moonlandsoft/yii2-phpexcel
					$config = [];
					$info = \moonland\phpexcel\Excel::import($_FILES['file_empleado']['tmp_name'], $config); // $config is an optional
					// echo "<pre>";print_r($info);echo count($info);die;
					$count = count($info ?? []);
					if($count < 1){
						$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER POR LO MENOS UNA HOJA CON INFORMACIÓN (PERSONAS)";
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo personas autorizadas uso temporal',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					//-------------------------- SE CARGA HOJA PERSONAS
					// echo "<pre>";print_r($info[0][0]);die;
					if(!isset($info[0])) {
						$array_errores_archivo[] = "EN EL ARCHIVO LA HOJA PERSONAS DEBE TENER INFORMACIÓN....";
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo,
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo personas autorizadas uso temporal',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}

					// -------------------------- SE CARGA HOJA PERSONAS AUTORIZADAS USO TEMP.
					// echo "<pre>";print_r($info[3]);die;
					// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
					$array_data = [];$cantidad_columnas_validas_hoja3 = 2;
					foreach($info AS $key => $data){
						$i=0;
						foreach($data AS $valores){
							if($i < $cantidad_columnas_validas_hoja3){
								if(trim($valores) || $valores == 0)
									$array_data[$key][$i] = trim($valores);
							}
							$i++;
						}
					}
					// echo "<pre>array_data = ";print_r($array_data);

					foreach($array_data AS $valores){
						$activo = Activo::findOne(['codigo' => TRIM(strtoupper($valores[0])), 'activate' => 1]);
						if(!$valores[0] || !$activo){
							$array_errores_archivo[] = 'El activo con codigo <em class = "text-danger"><u>'.$valores[0].'</u></em> de la identificación persona <em class = "text-danger"><u>'.$valores[1].'</u></em> en la hoja "Personas" no es válido.';
						}

						$id_empleado = Empleado::findOne(['nro_identificacion' => TRIM(strtoupper($valores[1])), 'activate' => 1])->id_empleado;
						if(!$valores[1] || !$id_empleado){
							$array_errores_archivo[] = 'La identificación persona <em class = "text-danger"><u>'.$valores[1].'</u></em> del activo <em class = "text-danger"><u>'.$valores[0].'</u></em> en la hoja "Personas" no es válida.';
						}

						// echo "<pre>";print_r($array_errores_archivo); // die;
						// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo personas autorizadas uso temporal',
								'message' => json_encode($array_errores_archivo),
							]);
							die;
						}

						$empleadoactivo = new EmpleadoActivo();
						$empleadoactivo->id_empleado = (string)$id_empleado;
						$empleadoactivo->id_activo = $activo->id_activo;
						$empleadoactivo->codigo = $valores[0];
						$empleadoactivo->actividad = '3';
						$empleadoactivo->usuario_id = Yii::$app->user->id;
						$empleadoactivo->fecha_creacion = date('Y-m-d H:i:s');
						$empleadoactivo->activate = 1;
						if(!$empleadoactivo->save()){
							Yii::error("No se pudo guardar los empleadoactivo: " . print_r($empleadoactivo->getErrors(), true), "error", "application.controller.ActivoController");
							$transaction->rollback();
							$array_errores_archivo = [];
							foreach($empleadoactivo->getErrors() AS $data_errores){
								$array_errores_archivo[] = $data_errores[0];
							}
							return $this->render('error-cargue_archivo', [
								'id_modulo' => $id_modulo,
								'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo personas autorizadas uso temporal',
								'message' => json_encode($array_errores_archivo),
							]);
							exit;
						}

						$RevisionActivo = RevisionActivo::findOne(['id_activo' => $activo->id_activo, 'activate' => 1]);
						if($RevisionActivo){
							//Se actualiza empleado responsable u operador del activo
							$array_asignaciones_existentes = [];
							$objetos = new FuncionesController();
							$objetos->actualizar_conductor_firestore($id_empleado, $array_asignaciones_existentes, $RevisionActivo->id_revision, $activo, $transaction);
						}
					}
				}
			}

			$transaction->commit();
			return $this->refresh();
		}

        $searchModel = new ActivoSearch();
        $searchModel->activate = 1;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado vehículos',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Activo model.
     * @param integer $id_activo
     * @param string $codigo
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_activo, $codigo)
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

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'vehiculo')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        // if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $model = $this->findModel($id_activo, $codigo);

        $parte = Parte::find()
			->where("activate=:activate AND is_activo=:is_activo AND id_parte=:id_parte", [":activate" => 1, "is_activo" => 1, 'id_parte' => $model->id_parte])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_parte = []; $array_marcas_parte = [];
        foreach ($parte as $key => $value) {
            $array_parte[$value['attributes']['id_parte']] = strtoupper($value['attributes']['nombre']);
            foreach ((new Consultas)->MarcaPartes($value['attributes']['id_parte'], 1) as $key1 => $value1) {
                foreach ($value1 as $key2 => $value2) {
                    $array_marcas_parte[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']] = $value2['parte_marca']['marca'];
                    $array_refalt_marcas[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']][$key2] = [
                        'referencia_alterna' => $value2['parte_marca']['referencia_alterna'],
                        'modelo' => $value2['parte_marca']['modelo'],
                        'clase_parte' => $value2['parte_marca']['clase_activo'],
						'valor_nuevo' => $value2['parte_marca']['valor_nuevo'],
						'valor_limite' => $value2['parte_marca']['valor_limite'],
                    ];
                }
            }
        }

        $calidad_repuesto = CalidadRepuesto::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->orderBy('orden')
        ->all();
        $lista_calidad_repuesto = [];
        foreach ($calidad_repuesto as $key => $value) {
            $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
        }

		
        // Obtener nodo padre del activo
        $EstructuraArbolPadre = EstructuraArbol::find()
            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
        ->One();

        $EstructuraArbol = EstructuraArbol::find()
            ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 1, 'id_estructura_arbol' => $model->id_estructura_arbol])
        ->all();
        $lista_estructura_arbol = [];
        if(!$EstructuraArbol){
            $lista_estructura_arbol[1] = Yii::$app->user->identity->empresa;
        }
        foreach ($EstructuraArbol as $key => $value) {
            $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
        }

        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
            ->all();
        $lista_estructura_arbol_cc = [];
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }


        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        $Prioridad = Prioridad::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_prioridad = [];
        foreach ($Prioridad as $key => $value) {
            $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
        }

        $tipoActivo = TipoActivo::find()
			->where("activate=:activate AND id_tipo_activo<>:id_tipo_activo", [":activate" => 1, ':id_tipo_activo' => Yii::$app->params['id_tipo_equipamento']])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_activo = [];$array_clasif_tipo_activo = [];
        foreach ($tipoActivo as $key => $value) {
            // $array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
            $array_tipo_activo[$value['attributes']['clasificacion']][$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
        }

        $TipoServicio = TipoServicio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_servicio = [];
        foreach ($TipoServicio as $key => $value) {
            $array_tipo_servicio[$value['attributes']['id_tipo_servicio']] = $value['attributes']['nombre'];
        }

        $Criticidad = Criticidad::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_criticidad = [];
        foreach ($Criticidad as $key => $value) {
            $array_criticidad[$value['attributes']['id_criticidad']] = $value['attributes']['nombre'];
        }


        $VariableControl = VariableControl::find()
			// ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'A'])
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_variable_control= [];
        foreach ($VariableControl as $key => $value) {
            $array_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
        }      

        $ModoOperacional = ModoOperacional::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_modo_operacional = [];
        foreach ($ModoOperacional as $key => $value) {
            $array_modo_operacional[$value['attributes']['id_modo_operacional']] = $value['attributes']['nombre'];
        }

        $motivodesincorporacion = MotivoDesincorporacion::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_motivodesincorporacion = [];
        foreach ($motivodesincorporacion as $key => $value) {
            $array_motivodesincorporacion[$value->id_motivo_desincorporacion] =  $value->nombre;
        }
        $documento = Documento::find()
			->leftJoin('clase_documento','clase_documento.id_clase_documento = documento.id_clase_documento')
			->where("documento.activate=:activate AND id_activo=:id_activo", [":activate" => 1, ":id_activo" => $id_activo])
			->orderBy(['documento.fecha_creacion' => SORT_ASC])
		->All();
        $array_documento = [];
        foreach ($documento as $key => $value) {
            $array_documento[$value['attributes']['tipo']][] = [
                "id_documento" => $value['attributes']['id_documento'],
                "nombre" => $value['attributes']['nombre'],
                "documento" => $value->claseDocumento->nombre?$value->claseDocumento->nombre:$value['attributes']['descripcion'],
                "descripcion" => $value['attributes']['descripcion'],
                "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
            ];
        }

        $funcionactivo = FuncionActivo::find()
			->where("id_activo=:id_activo", [":id_activo" => $id_activo])
			->orderBy(['id_funcion' => SORT_ASC])
		->All();
        $array_funcionactivo = [];
        foreach ($funcionactivo as $key => $value) {
            $array_funcionactivo[$value['attributes']['id_funcion']][$value['attributes']['id_funcion_activo']] =  $value['attributes']['descripcion'];
        }

        $variablecontrol = VariableControlActivo::find()
			->where("activate=:activate AND id_activo=:id_activo", [":id_activo" => $id_activo, ':activate' => 1])
			->orderBy(['num_variable' => SORT_ASC])
		->All();
        $array_valor_variable = [];
        foreach ($variablecontrol as $key => $value) {
            $array_valor_variable[$value['attributes']['num_variable']][$value['attributes']['id_variable_control']] =[
                'valor_variable' => $value['attributes']['valor_variable'],
                'valor_max_diario' => $value['attributes']['valor_max_diario'],
                'valor_ied_variable' => $value['attributes']['ied_estimado_diario'],
				'delta_valor_variable_control' => $value['attributes']['delta_valor_variable_control'],
            ];
        }

        // Obtener ultimacalidad de repuesto si ya cambio en un transaccion entre bodegas(Por ejemplo reencauche de una llanta)
        $ultimacalidad = ContenidoTransaccion::find()
            ->where("activo_id=:activo_id and id_calidad_repuesto IS NOT NULL", [":activo_id" => $id_activo])
            ->orderBy('id_contenido_transaccion desc')
            ->limit(1)
        ->One();

		// Se obtiene primera marca
		$MarcaActivo = MarcaActivo::find()
			->where('id_activo=:id_activo', ['id_activo' => $model->id_activo])
			->orderBy('fecha_creacion ASC')
			->limit(1)
		->one();
		$array_primera_marca = [
			'marca' => $MarcaActivo->marca->nombre,
			'referencia_alterna' => $MarcaActivo->parteMarca->referencia_alterna,
			'clase_parte' => $MarcaActivo->parteMarca->claseActivo->nombre,
			'modelo' => $MarcaActivo->parteMarca->modelo->nombre,
		];

        $Revision = Revision::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_revision = [];
        foreach ($Revision as $key => $value) {
            $array_revision[$value['attributes']['id_revision']] = $value['attributes']['nombre'];
        }

		foreach($model->revisionActivos AS $revision){
			if($revision->activate == 1){
				$id_revision = $revision->id_revision;
			}
		}

		$clase_tipo_alistamiento_descartados = ["REVISION PREOPERACIONAL","INSPECCIÓN SUPERFICIAL","INSPECCIÓN BIMENSUAL","REVISION RUTAS"];
		$TipoAlistamiento = TipoAlistamiento::find()
			->where("clase NOT IN('".implode("','",$clase_tipo_alistamiento_descartados)."') AND activate=:activate", [":activate" => 1])
		->All();
		$array_clase_alistamiento = [];
		foreach($TipoAlistamiento AS $data_def){
			$array_clase_alistamiento[$data_def->id_tipo_alistamiento] = $data_def->nombre;
		}

        $array_hijos = [];
        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Activo',
            'array_parte' => $array_parte,
            'array_marcas_parte' => $array_marcas_parte,
            'array_primera_marca' => $array_primera_marca,
            'array_refalt_marcas' => $array_refalt_marcas,
            'array_calidad_repuesto' => $lista_calidad_repuesto,
            'ultimacalidad' => $ultimacalidad['attributes']['id_calidad_repuesto'],
            'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
			'array_area' => $array_area,
            'array_criticidad' => $array_criticidad,
            'array_tipo_activo' => $array_tipo_activo,
            'array_tipo_servicio' => $array_tipo_servicio,
            'array_modo_operacional' => $array_modo_operacional,
            'lista_estructura_arbol' => $lista_estructura_arbol,
            'id_nodo_padre' => isset($EstructuraArbolPadre['id_estructura_activo'])?$EstructuraArbolPadre['id_estructura_activo']:'',
            'SistemasMedida' => (new Consultas)->SistemasMedida(1),
            'array_motivodesincorporacion' => $array_motivodesincorporacion,
            'array_variable_control' => $array_variable_control,
            'array_atributos_creacion' => (new Consultas)->AtributosActivo($id_activo, 1),
            'array_atributos_caracterizacion' => (new Consultas)->AtributosActivo($id_activo, 2),
            'array_atributos_clasificacion' => (new Consultas)->AtributosActivo($id_activo, 3),
            'array_empleados' => (new ActivoSearch)->conductores($id_activo),
            'array_funcionactivo' => $array_funcionactivo,
            'array_valor_variable' => $array_valor_variable,
            'array_documento' => $array_documento,
            'array_revision' => $array_revision,
			'id_revision_asociada' => $id_revision,
			'array_clase_alistamiento' => $array_clase_alistamiento,
            'array_hijos' => $array_hijos,
            'model' => $model,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Activo model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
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
            if($value['url'] == 'vehiculo')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $model = new Activo();
        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if($model->save()){
                // ARBOL ACTIVOS
                // Se elije el padre de la lista de existentes
                $id = Yii::$app->request->post('Activo')['id_estructura_arbol'];
                if($id){
                    // Si el nodo origen que es la empresa
                    if($id == 1){
                        // Validar que el nodo empresa no exista en el arbol activos
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 1, 'estructura_arbol_padre_id' => 0])
                            ->One();
                        $lista_estructura_arbol = [];
                        if(!$EstructuraArbol){
                            $array_data = [
                                'nombre' =>Yii::$app->user->identity->empresa,
                                'orden' => $id,
                                'orden_activo' => $id,
                                'estructura_arbol_padre_id' => 0,
                                'clase_original_id' => 0,
                                'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'],
                                'id_arbol' => 1
                            ];
                            $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        }
                        $id_arbol_creado = isset($id_arbol_creado)?$id_arbol_creado:$EstructuraArbol['id_estructura_arbol'];
                    }

                    // Obtener el valor orden del ultimo nodo ordenado del padre elegido
                    $orden = EstructuraArbol::find()
                        ->where("id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", ["id_arbol" => 1, 'estructura_arbol_padre_id' => $model->id_estructura_arbol])
                        ->max('orden');

                    // Se crea nodo que representa la activo
                    $array_data = [
                        'nombre' =>$model->nombre,
                        'orden' => $orden+1,
                        'orden_activo' => $orden+1,
                        'estructura_arbol_padre_id' => isset($id_arbol_creado)?$id_arbol_creado:$id,
                        'id_estructura_activo' => isset($id_arbol_creado)?$id_arbol_creado:$id,
                        'clase_original_id' => $model->id_activo,
                        'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'],
                        'id_arbol' => 1,
                        'activate' => $model->activate,
                    ];
                    $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                    EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                    
					// Se actualiza en la tabla activo
                    Activo::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_activo = '.$model->id_activo);


                    // Se busca el id_estructura_arbol bodega del nodo origen(empresa)
                    $EstructuraArbol = Bodega::find()
                        ->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = bodega.id_estructura_arbol')
                        ->where("bodega.activate=:activate AND estructura_arbol.id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 2, 'estructura_arbol_padre_id' => 0])
                    ->One();

                    $id_bodega_destino = $EstructuraArbol['attributes']['id_bodega'];

                    // Consultar si padre es una bodega
                    $BodegaPadre = Bodega::find()
                        ->where("id_estructura_arbol=:id_estructura_arbol", ['id_estructura_arbol' => $model->id_estructura_arbol])
                    ->One();

                    if($BodegaPadre){
                        $id_bodega_destino = $BodegaPadre['attributes']['id_bodega'];
                    }

                    // Insertar activo en la Bodega Empresa
                    $BodegaActivo = new BodegaActivo();
                    $BodegaActivo->id_activo = $model->id_activo;
                    $BodegaActivo->codigo = $model->codigo;
                    $BodegaActivo->placa = isset($model->placa)?$model->placa:'';
                    $BodegaActivo->id_bodega = $id_bodega_destino;
                    $BodegaActivo->usuario_id = Yii::$app->user->id;
                    $BodegaActivo->fecha_creacion = date('Y-m-d H:i:s');
                    $BodegaActivo->observacion = 'Se agrega cuando se crea el activo';
					$BodegaActivo->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($model->id_estructura_arbol)));
                    $BodegaActivo->activate = 1;
                    if(!$BodegaActivo->save()){
                        Yii::error("No se pudo insertar activo en la bodega: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar insertar activo en la bodega.'));
                        exit;
                    }
                }

                // Se inserta asignacion del activo a la nueva area
                if(Yii::$app->request->post('id_area')) {
                    $ActivoArea = new ActivoArea();
					$ActivoArea->id_activo = $model->id_activo;
                    $ActivoArea->codigo = $model->codigo;
                    $ActivoArea->id_area = Yii::$app->request->post('id_area');
                    $ActivoArea->activate = 1;
					$ActivoArea->usuario_id = Yii::$app->user->id;
                    $ActivoArea->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$ActivoArea->save()){
                        Yii::error("No se pudo crear la ActivoArea: " . print_r($ActivoArea->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar activo en el area seleccionada.'));
						exit;
                    }
                }

                $archivo = (isset($_FILES)) ? $_FILES : null;
                // Se inserta foto del activo
                if ($archivo['foto']['tmp_name']) {
                    $nombre_archivo = $model->id_activo.'.'.pathinfo($archivo['foto']['name'], PATHINFO_EXTENSION);
                    $model->foto = UploadedFile::getInstanceByName('foto');
                    $model->foto->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model->foto = $nombre_archivo;
                    $model->save();
                }

                // Se inserta tarjetapropiedad
                if ($archivo['tarjetapropiedad']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_tarjetapropiedad.'.pathinfo($archivo['tarjetapropiedad']['name'], PATHINFO_EXTENSION);
                    $tarjetapropiedad = Documento::updateAll(['activate' => 0], 'tipo = 1 AND id_activo = '.$model->id_activo);
                    $model_tarjetapropiedad = new Documento();
                    $model_tarjetapropiedad->nombre = UploadedFile::getInstanceByName('tarjetapropiedad');
                    $model_tarjetapropiedad->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_tarjetapropiedad->nombre = $nombre_archivo;
                    $model_tarjetapropiedad->tipo = 1;
                    $model_tarjetapropiedad->usuario_id = Yii::$app->user->id;
                    $model_tarjetapropiedad->id_activo = $model->id_activo;
                    $model_tarjetapropiedad->placa = $model->placa;
                    $model_tarjetapropiedad->codigo = $model->codigo;
                    if(!$model_tarjetapropiedad->save()){
                        Yii::error("No se pudo guardar la tarjetapropiedad: " . print_r($model_tarjetapropiedad->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la tarjetapropiedad'));
                        exit;
                    }
                }

                // Se inserta tarjetaoperacion
                if ($archivo['tarjetaoperacion']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_tarjetaoperacion.'.pathinfo($archivo['tarjetaoperacion']['name'], PATHINFO_EXTENSION);
                    $tarjetaoperacion = Documento::updateAll(['activate' => 0], 'tipo = 2 AND id_activo = '.$model->id_activo);
                    $model_tarjetaoperacion = new Documento();
                    $model_tarjetaoperacion->fecha_vencimiento = $_POST['fecha_vencimiento_tarjetaoperacion'];
                    $model_tarjetaoperacion->nombre = UploadedFile::getInstanceByName('tarjetaoperacion');
                    $model_tarjetaoperacion->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_tarjetaoperacion->nombre = $nombre_archivo;
                    $model_tarjetaoperacion->tipo = 2;
                    $model_tarjetaoperacion->usuario_id = Yii::$app->user->id;
                    $model_tarjetaoperacion->id_activo = $model->id_activo;
                    $model_tarjetaoperacion->placa = $model->placa;
                    $model_tarjetaoperacion->codigo = $model->codigo;
                    if(!$model_tarjetaoperacion->save()){
                        Yii::error("No se pudo guardar la tarjetaoperacion: " . print_r($model_tarjetaoperacion->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la tarjetaoperacion'));
                        exit;
                    }
                }

                // Se inserta revisiontecnomecanica
                if ($archivo['revisiontecnomecanica']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_revisiontecnomecanica.'.pathinfo($archivo['revisiontecnomecanica']['name'], PATHINFO_EXTENSION);
                    $revisiontecnomecanica = Documento::updateAll(['activate' => 0], 'tipo = 3 AND id_activo = '.$model->id_activo);
                    $model_revisiontecnomecanica = new Documento();
                    $model_revisiontecnomecanica->fecha_vencimiento = $_POST['fecha_vencimiento_revisiontecnomecanica'];
                    $model_revisiontecnomecanica->nombre = UploadedFile::getInstanceByName('revisiontecnomecanica');
                    $model_revisiontecnomecanica->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_revisiontecnomecanica->nombre = $nombre_archivo;
                    $model_revisiontecnomecanica->tipo = 3;
                    $model_revisiontecnomecanica->usuario_id = Yii::$app->user->id;
                    $model_revisiontecnomecanica->id_activo = $model->id_activo;
                    $model_revisiontecnomecanica->placa = $model->placa;
                    $model_revisiontecnomecanica->codigo = $model->codigo;
                    if(!$model_revisiontecnomecanica->save()){
                        Yii::error("No se pudo guardar la revisiontecnomecanica: " . print_r($model_revisiontecnomecanica->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }

                // Se inserta soat
                if ($archivo['soat']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_soat.'.pathinfo($archivo['soat']['name'], PATHINFO_EXTENSION);
                    $soat = Documento::updateAll(['activate' => 0], 'tipo = 4 AND id_activo = '.$model->id_activo);
                    $model_soat = new Documento();
                    $model_soat->fecha_vencimiento = $_POST['fecha_vencimiento_soat'];
                    $model_soat->nombre = UploadedFile::getInstanceByName('soat');
                    $model_soat->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_soat->nombre = $nombre_archivo;
                    $model_soat->tipo = 4;
                    $model_soat->usuario_id = Yii::$app->user->id;
                    $model_soat->id_activo = $model->id_activo;
                    $model_soat->placa = $model->placa;
                    $model_soat->codigo = $model->codigo;
                    if(!$model_soat->save()){
                        Yii::error("No se pudo guardar la soat: " . print_r($model_soat->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }

                // Se inserta todoriesgo
                if ($archivo['todoriesgo']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_todoriesgo.'.pathinfo($archivo['todoriesgo']['name'], PATHINFO_EXTENSION);
                    $todoriesgo = Documento::updateAll(['activate' => 0], 'tipo = 5 AND id_activo = '.$model->id_activo);
                    $model_todoriesgo = new Documento();
                    $model_todoriesgo->fecha_vencimiento = $_POST['fecha_vencimiento_todoriesgo'];
                    $model_todoriesgo->nombre = UploadedFile::getInstanceByName('todoriesgo');
                    $model_todoriesgo->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_todoriesgo->nombre = $nombre_archivo;
                    $model_todoriesgo->tipo = 5;
                    $model_todoriesgo->usuario_id = Yii::$app->user->id;
                    $model_todoriesgo->id_activo = $model->id_activo;
                    $model_todoriesgo->placa = $model->placa;
                    $model_todoriesgo->codigo = $model->codigo;
                    if(!$model_todoriesgo->save()){
                        Yii::error("No se pudo guardar la todoriesgo: " . print_r($model_todoriesgo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }

                // Se inserta contractual
                if ($archivo['contractual']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_contractual.'.pathinfo($archivo['contractual']['name'], PATHINFO_EXTENSION);
                    $contractual = Documento::updateAll(['activate' => 0], 'tipo = 6 AND id_activo = '.$model->id_activo);
                    $model_contractual = new Documento();
                    $model_contractual->fecha_vencimiento = $_POST['fecha_vencimiento_contractual'];
                    $model_contractual->nombre = UploadedFile::getInstanceByName('contractual');
                    $model_contractual->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_contractual->nombre = $nombre_archivo;
                    $model_contractual->tipo = 6;
                    $model_contractual->usuario_id = Yii::$app->user->id;
                    $model_contractual->id_activo = $model->id_activo;
                    $model_contractual->placa = $model->placa;
                    $model_contractual->codigo = $model->codigo;
                    if(!$model_contractual->save()){
                        Yii::error("No se pudo guardar la contractual: " . print_r($model_contractual->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }

                // Se inserta extracontractual
                if ($archivo['extracontractual']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_extracontractual.'.pathinfo($archivo['extracontractual']['name'], PATHINFO_EXTENSION);
                    $extracontractual = Documento::updateAll(['activate' => 0], 'tipo = 7 AND id_activo = '.$model->id_activo);
                    $model_extracontractual = new Documento();
                    $model_extracontractual->fecha_vencimiento = $_POST['fecha_vencimiento_extracontractual'];
                    $model_extracontractual->nombre = UploadedFile::getInstanceByName('extracontractual');
                    $model_extracontractual->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_extracontractual->nombre = $nombre_archivo;
                    $model_extracontractual->tipo = 7;
                    $model_extracontractual->usuario_id = Yii::$app->user->id;
                    $model_extracontractual->id_activo = $model->id_activo;
                    $model_extracontractual->placa = $model->placa;
                    $model_extracontractual->codigo = $model->codigo;
                    if(!$model_extracontractual->save()){
                        Yii::error("No se pudo guardar la extracontractual: " . print_r($model_extracontractual->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }

                // Se inserta documentos1
                if ($archivo['documentos1']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION),'', $archivo['documentos1']['name']).pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc1_'.$nombre_archivo);
                    $model_documentos1 = new Documento();
                    $model_documentos1->descripcion = $_POST['descripcion1'];
					$model_documentos1->id_clase_documento = ClaseDocumento::findOne($_POST['documento1'])->attributes['id_clase_documento'];
                    $model_documentos1->nombre = UploadedFile::getInstanceByName('documentos1');
                    $model_documentos1->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos1->nombre = $nombre_archivo;
					$model_documentos1->fecha_vencimiento = Yii::$app->request->post('fdocumento1');
                    $model_documentos1->tipo = 9;
                    $model_documentos1->usuario_id = Yii::$app->user->id;
                    $model_documentos1->id_activo = $model->id_activo;
                    $model_documentos1->placa = $model->placa;
                    $model_documentos1->codigo = $model->codigo;
                    if(!$model_documentos1->save()){
                        Yii::error("No se pudo guardar el documentos1: " . print_r($model_documentos1->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos1'));
                        exit;
                    }
                }

                // Se inserta documentos2
                if ($archivo['documentos2']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION),'', $archivo['documentos2']['name']).pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc2_'.$nombre_archivo);                 
                    $model_documentos2 = new Documento();
                    $model_documentos2->descripcion = $_POST['descripcion2'];
					$model_documentos2->id_clase_documento = ClaseDocumento::findOne($_POST['documento2'])->attributes['id_clase_documento'];
                    $model_documentos2->nombre = UploadedFile::getInstanceByName('documentos2');
                    $model_documentos2->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos2->nombre = $nombre_archivo;
					$model_documentos2->fecha_vencimiento = Yii::$app->request->post('fdocumento2');
                    $model_documentos2->tipo = 9;
                    $model_documentos2->usuario_id = Yii::$app->user->id;
                    $model_documentos2->id_activo = $model->id_activo;
                    $model_documentos2->placa = $model->placa;
                    $model_documentos2->codigo = $model->codigo;
                    if(!$model_documentos2->save()){
                        Yii::error("No se pudo guardar el documentos2: " . print_r($model_documentos2->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos2'));
                        exit;
                    }
                }

                // Se inserta documentos3
                if ($archivo['documentos3']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION),'', $archivo['documentos3']['name']).pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc3_'.$nombre_archivo);
                    $model_documentos3 = new Documento();
                    $model_documentos3->descripcion = $_POST['descripcion3'];
					$model_documentos3->id_clase_documento = ClaseDocumento::findOne($_POST['documento3'])->attributes['id_clase_documento'];
                    $model_documentos3->nombre = UploadedFile::getInstanceByName('documentos3');
                    $model_documentos3->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos3->nombre = $nombre_archivo;
					$model_documentos3->fecha_vencimiento = Yii::$app->request->post('fdocumento3');
                    $model_documentos3->tipo = 9;
                    $model_documentos3->usuario_id = Yii::$app->user->id;
                    $model_documentos3->id_activo = $model->id_activo;
                    $model_documentos3->placa = $model->placa;
                    $model_documentos3->codigo = $model->codigo;
                    if(!$model_documentos3->save()){
                        Yii::error("No se pudo guardar el documentos3: " . print_r($model_documentos3->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos3'));
                        exit;
                    }
                }

				// Guardar Historial Marca
				MarcaActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo);
				if($model->id_parte_marca){
					$model_marca = new MarcaActivo();
					$model_marca->id_activo = $model->id_activo;
					$model_marca->id_marca = $model->marca;
					$model_marca->id_parte_marca = $model->id_parte_marca;
                    $model_marca->id_calidad_repuesto = $model->id_calidad_repuesto;
                    $model_marca->valor_activo = $model->valor_actual?$model->valor_actual:0;
					$model_marca->usuario_id = Yii::$app->user->id;
					$model_marca->fecha_creacion = date('Y-m-d H:i:s');
					$model_marca->activate = 1;
					if(!$model_marca->save()){
						Yii::error("No se pudo guardar historial marca: " . print_r($model_marca->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar historial marca'));
						exit;
					}
				}

                // Se inserta funciones primarias del activo
                $ind=1;
                $funcion_primaria = 'funcion_primaria'.$ind;            
                while (Yii::$app->request->post($funcion_primaria)) {
                    $FuncionActivo = new FuncionActivo();
                    $FuncionActivo->id_funcion = 1;
                    $FuncionActivo->id_activo = $model->id_activo;
                    $FuncionActivo->descripcion = Yii::$app->request->post($funcion_primaria);
                    $FuncionActivo->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$FuncionActivo->save()){
                        Yii::error("No se pudo crear la FuncionActivo primaria: " . print_r($FuncionActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                    }
                    $ind++;
                    $funcion_primaria = 'funcion_primaria'.$ind;
                }

                // Se inserta funciones secundarias del activo
                $ind=1;
                $funcion_secundaria = 'funcion_secundaria'.$ind;
                while (Yii::$app->request->post($funcion_secundaria)) {
                    $FuncionActivo = new FuncionActivo();
                    $FuncionActivo->id_funcion = 2;
                    $FuncionActivo->id_activo = $model->id_activo;
                    $FuncionActivo->descripcion = Yii::$app->request->post($funcion_secundaria);
                    $FuncionActivo->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$FuncionActivo->save()){
                        Yii::error("No se pudo crear la FuncionActivo secundaria: " . print_r($FuncionActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                    }
                    $ind++;
                    $funcion_secundaria = 'funcion_secundaria'.$ind;
                }

                // Se inserta variable_control1
                if(Yii::$app->request->post('variable_control1')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control1');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control1');
                    $model_variablecontrol->num_variable = 1;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control1');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control1');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control1');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo1: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo1 activo'));
                        exit;
                    }
                }

                // Se inserta variable_control2
                if(Yii::$app->request->post('variable_control2')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control2');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control2');
                    $model_variablecontrol->num_variable = 2;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control2');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control2');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control2');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo2: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo2 activo'));
                        exit;
                    }
                }

                // Se inserta variable_control3
                if(Yii::$app->request->post('variable_control3')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control3');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control3');
                    $model_variablecontrol->num_variable = 3;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control3');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control3');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control3');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo3: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo3'));
                        exit;
                    }
                }

                // Se inserta variable_control4
                if(Yii::$app->request->post('variable_control4')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control4');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control4');
                    $model_variablecontrol->num_variable = 3;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control4');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control4');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control4');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo4: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo4'));
                        exit;
                    }
                }

                // Borrar todos los atributos guardados
                ActivoActivoAtributo::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);
                $lista_atributos_creacion = (new Consultas)->AtributosActivo(null);
                // echo "<prE>";print_r($lista_atributos_creacion);die;
                foreach ($lista_atributos_creacion as $key => $value) {
                    $atributo = 'activo_attr'.$key;
                    if(Yii::$app->request->post($atributo)){
                        $ActivoActivoAtributo = new ActivoActivoAtributo();
                        $ActivoActivoAtributo->id_activo_atributo = $key;
                        $ActivoActivoAtributo->id_activo = $model->id_activo;
                        $ActivoActivoAtributo->valor = Yii::$app->request->post($atributo);
                        $ActivoActivoAtributo->creador = 1;
                        $ActivoActivoAtributo->usuario_id = Yii::$app->user->id;
                        $ActivoActivoAtributo->fecha_creacion = date('Y-m-d H:i:s');
                        $ActivoActivoAtributo->activate = 1;
                        if(!$ActivoActivoAtributo->save()){
                            Yii::error("No se pudo crear la ActivoActivoAtributo: " . print_r($ActivoActivoAtributo->getErrors(), true), "error", "application.controller.ActivoController");
                            $transaction->rollback();
                        }
                    }
                }

                // Se inserta empleados para el uso temporal del activo activo
                if(Yii::$app->request->post('id_empleado_responsable')){
                    $responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 1');
                    $model_responsables = new EmpleadoActivo();
                    $model_responsables->id_empleado = Yii::$app->request->post('id_empleado_responsable');
                    $model_responsables->id_activo = $model->id_activo;
                    $model_responsables->codigo = $model->codigo;
                    // $model_responsables->placa = $model->placa;
                    $model_responsables->actividad = '1';
                    $model_responsables->usuario_id = Yii::$app->user->id;
                    $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                    $model_responsables->activate = 1;
                    if(!$model_responsables->save()){
                        Yii::error("No se pudo guardar responsables activo: " . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsable activo'));
                        exit;
                    }
                }

                // Se inserta empleados para el cuidado del activo activo
                if(Yii::$app->request->post('id_empleado_cuidado')){
                    $responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 2');
                    $model_responsables = new EmpleadoActivo();
                    $model_responsables->id_empleado = Yii::$app->request->post('id_empleado_cuidado');
                    $model_responsables->id_activo = $model->id_activo;
                    $model_responsables->codigo = $model->codigo;
                    // $model_responsables->placa = $model->placa;
                    $model_responsables->actividad = '2';
                    $model_responsables->usuario_id = Yii::$app->user->id;
                    $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                    $model_responsables->activate = 1;
                    if(!$model_responsables->save()){
                        Yii::error("No se pudo guardar responsables activo: " . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsable cuidado activo'));
                        exit;
                    }
                }

                // Se inserta empleados para el uso temporal del activo activo
                if(Yii::$app->request->post('id_empleado_temporal')){
                    $responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 3');
                    $lis_resp = '';
                    foreach (Yii::$app->request->post('id_empleado_temporal') as $key => $value) {
                        $model_responsables = new EmpleadoActivo();
                        $model_responsables->id_empleado = $value;
                        $model_responsables->id_activo = $model->id_activo;
                        $model_responsables->codigo = $model->codigo;
                        // $model_responsables->placa = $model->placa;
                        $model_responsables->actividad = '3';
                        $model_responsables->usuario_id = Yii::$app->user->id;
                        $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                        $model_responsables->activate = 1;
                        if(!$model_responsables->save()){
                            Yii::error("No se pudo guardar responsables activo: " . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsables uso temporal activo'));
                            exit;
                        }else{
                            //Se actualiza empleado responsable u operador del activo
                            $lis_resp.=$value.',';
                        }
                    }
                    //Se actualiza empleado responsable u operador del activo
                    $array_asignaciones_existentes = [];
					$objetos = new FuncionesController();
                    $objetos->actualizar_conductor_firestore($lis_resp, $array_asignaciones_existentes, Yii::$app->request->post('id_revision'), $model, $transaction); 
                }

				// Se inserta inspecciones para el activo
				$TipoAlistamientoActivo = TipoAlistamientoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo);
				if(Yii::$app->request->post('id_tipo_alistamiento')){
					foreach (Yii::$app->request->post('id_tipo_alistamiento') AS $key => $value) {
						$model_tipo_alistamiento = new TipoAlistamientoActivo();
						$model_tipo_alistamiento->id_tipo_alistamiento = $value;
						$model_tipo_alistamiento->id_activo = $model->id_activo;
						$model_tipo_alistamiento->usuario_id = Yii::$app->user->id;
						$model_tipo_alistamiento->fecha_creacion = date('Y-m-d H:i:s');
						$model_tipo_alistamiento->activate = 1;
						if(!$model_tipo_alistamiento->save()){
							Yii::error("No se pudo guardar revision preoperacional activo: " . print_r($model_tipo_alistamiento->getErrors(), true), "error", "application.controller.ActivoController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'Error al insertar tipo alistamiento activo'));
							exit;
						}
					}
				}
			}else{
                Yii::error("No se pudo crear el activo: " . print_r($model->getErrors(), true), "error", "application.controller.ActivoController");
                $transaction->rollback();
            }

            $this->cachear();

            $transaction->commit();
            return $this->redirect(['view', 'id_activo' => $model->id_activo, 'codigo' => $model->codigo/*, 'placa' => $model->placa*/]);
        }

        $parte = Parte::find()
            ->where("activate=:activate AND is_activo=:is_activo", [":activate" => 1, "is_activo" => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_parte = []; $array_marcas_parte = []; $array_refalt_marcas = [];
        foreach ($parte as $key => $value) {
            $array_parte[$value['attributes']['id_parte']] = strtoupper($value['attributes']['referencia_inteligente']).' - '.strtoupper($value['attributes']['nombre']);
            foreach ((new Consultas)->MarcaPartes($value['attributes']['id_parte'], 1) as $key1 => $value1) {
                foreach ($value1 as $key2 => $value2) {
                    $array_marcas_parte[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']] = $value2['parte_marca']['marca'];
                    $array_refalt_marcas[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']][$key2] = [
                        'referencia_alterna' => $value2['parte_marca']['referencia_alterna'],
                        'modelo' => $value2['parte_marca']['modelo'],
                        'clase_parte' => $value2['parte_marca']['clase_activo'],
						'valor_nuevo' => $value2['parte_marca']['valor_nuevo'],
						'valor_limite' => $value2['parte_marca']['valor_limite'],
                    ];
                }
            }
        }

        $calidad_repuesto = CalidadRepuesto::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->orderBy('orden')
        ->all();
        $lista_calidad_repuesto = [];
        foreach ($calidad_repuesto as $key => $value) {
            $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
        }

        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }

        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        $Criticidad = Criticidad::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_criticidad = [];
        foreach ($Criticidad as $key => $value) {
            $array_criticidad[$value['attributes']['id_criticidad']] = $value['attributes']['nombre'];
        }

        $tipoActivo = TipoActivo::find()
			->where("activate=:activate AND id_tipo_activo<>:id_tipo_activo AND clasificacion<>:clasificacion", [":clasificacion" => "EMPLEADO", ":activate" => 1, ':id_tipo_activo' => Yii::$app->params['id_tipo_equipamento']])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_activo = [];$array_clasif_tipo_activo = [];
        foreach ($tipoActivo as $key => $value) {
            // $array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
            $array_tipo_activo[$value['attributes']['clasificacion']][$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
        }

        $TipoServicio = TipoServicio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_servicio = [];
        foreach ($TipoServicio as $key => $value) {
            $array_tipo_servicio[$value['attributes']['id_tipo_servicio']] = $value['attributes']['nombre'];
        }

		$ModoOperacional = ModoOperacional::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_modo_operacional = [];
        foreach ($ModoOperacional as $key => $value) {
            $array_modo_operacional[$value['attributes']['id_modo_operacional']] = $value['attributes']['nombre'];
        }

        $EstructuraArbol = EstructuraArbol::find()
            ->where("activate=:activate AND id_arbol=:id_arbol", [":activate" => 1, "id_arbol" => 1])
        ->all();
        $lista_estructura_arbol = [];
        if(!$EstructuraArbol){
            $lista_estructura_arbol['1'] = Yii::$app->user->identity->empresa;
        }
        foreach ($EstructuraArbol as $key => $value) {
            $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = strtoupper($value['attributes']['nombre']);
        }

        $motivodesincorporacion = MotivoDesincorporacion::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_motivodesincorporacion = [];
        foreach ($motivodesincorporacion as $key => $value) {
            $array_motivodesincorporacion[$value->id_motivo_desincorporacion] =  $value->nombre;
        }

        $VariableControl = VariableControl::find()
			// ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'A'])
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_variable_control= [];
        foreach ($VariableControl as $key => $value) {
            $array_variable_control[$value['attributes']['id_variable_control']] =  $value['attributes']['nombre'];
        }

        // $conductor = Empleado::find()
            // ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
            // // ->andWhere(['empleado_cargo.id_cargo' => 28])
            // ->andWhere(['empleado.activate' => 1])
            // ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
            // ->all();
        // $array_conductor = [];
        // foreach ($conductor as $key => $value) {
            // $array_conductor[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'];
        // }

        $ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 2, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
            $array_clase_documento[$value->id_clase_documento] = $value->nombre;
        }

		// Lista revisiones preoperaciones
        $Revision = Revision::find()
			->innerJoin('tipo_alistamiento','tipo_alistamiento.id_tipo_alistamiento = revision.id_tipo_alistamiento AND tipo_alistamiento.activate = 1')
			->where("revision.activate=:activate", [":activate" => 1])
			->andWhere(['=','tipo_alistamiento.clase','REVISION PREOPERACIONAL'])
			// ->andWhere(['=','tipo_alistamiento.id_marca',$model->marca])
			->orderBy(['revision.nombre' => SORT_ASC])
		->All();
        $array_revision = [];
        foreach ($Revision as $key => $value) {
            $array_revision[$value['attributes']['id_revision']] = $value['attributes']['nombre'];
        } 

		$TipoAlistamiento = TipoAlistamiento::find()
			->where("clase IN('INSPECCIÓN PERIODICA') AND activate=:activate", [":activate" => 1])
		->All();
		$array_clase_alistamiento = [];
		foreach($TipoAlistamiento AS $data_def){
			$array_clase_alistamiento[$data_def->id_tipo_alistamiento] = $data_def->nombre;
		}

        return $this->render('create', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Activos',
            'array_parte' => $array_parte,
            'array_marcas_parte' => $array_marcas_parte,
            'array_refalt_marcas' => $array_refalt_marcas,
            'array_calidad_repuesto' => $lista_calidad_repuesto,
            'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
			'array_area' => $array_area,
            'array_criticidad' => $array_criticidad,
            'array_tipo_activo' => $array_tipo_activo,
            'array_tipo_servicio' => $array_tipo_servicio,
            'array_modo_operacional' => $array_modo_operacional,
            'lista_estructura_arbol' => $lista_estructura_arbol,
            'SistemasMedida' => (new Consultas)->SistemasMedida(1),
            'array_atributos_creacion' => (new Consultas)->AtributosActivo(null, 1),
			'array_motivodesincorporacion' => $array_motivodesincorporacion,
            'array_variable_control' => $array_variable_control,
            'array_atributos_caracterizacion' => (new Consultas)->AtributosActivo(null, 2),
            'array_atributos_clasificacion' => (new Consultas)->AtributosActivo(null, 3),
            'array_empleados' => (new ActivoSearch)->conductores(),
			'array_clase_documento' => $array_clase_documento,
			'array_revision' => $array_revision,
			'array_clase_alistamiento' => $array_clase_alistamiento,
            'model' => $model,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Updates an existing Activo model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id_activo
     * @param string $codigo
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_activo, $codigo)
    {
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
            if($value['url'] == 'vehiculo')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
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

        $model = $this->findModel($id_activo, $codigo);

		// Consultar cantidad hijos del activo editado
		$CantHijos = EstructuraArbol::find()
			->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", 
				[":activate" => 1, "id_arbol" => 1, 'estructura_arbol_padre_id' => $model->id_estructura_arbol])
		->count();

        // Consultar si el activo ya ha tenido movimientos o transacciones.
        $Movimientos = BodegaActivo::find()
            ->where("id_activo=:id_activo", ['id_activo' => $model->id_activo])
        ->count();

        // id_estructura_arbol_activo y id_estructura_bodega de activo editado
		$id_estructura_arbol_activo = isset($model->id_estructura_arbol)?$model->id_estructura_arbol:null;
		$id_estructura_bodega = isset($model->id_bodega)?$model->id_bodega:null;

        // id_estructura_arbol_activo de activo padre elegido
        $id = Yii::$app->request->post('Activo')['id_estructura_arbol'];

		$model_orig = $model->oldAttributes;
        if ($model->load(Yii::$app->request->post())) {
            // echo "<pre>";print_r(Yii::$app->request->post()); die;
            $transaction = Yii::$app->db->beginTransaction();

            $id_activo_padre = Activo::find()
                ->where("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $id])
            ->One();

			// Eliminar asignaciones area guardadas.
			// No se guarda historial por la relacion con la tabla activo en el campo codigo
			ActivoArea::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);

            if($model->save()){
                // Se actualiza en la tabla activo
                Activo::updateAll(['id_estructura_arbol' => $id_estructura_arbol_activo], 'id_activo = '.$model->id_activo);
                EstructuraArbol::updateAll(['activate' => $model->activate, 'nombre' => $model->nombre], 'id_estructura_arbol = '.$id_estructura_arbol_activo);

                // Se elije un padre de la lista de existentes
                if($id){
                    if($Movimientos <= 1){
                        // Actualizar nodo arbol
                        if($id_estructura_arbol_activo){
                            // Se actualiza en la tabla activo
                            Activo::updateAll(['id_estructura_arbol' => $id_estructura_arbol_activo, 'activo_padre_id' => ($id_activo_padre->attributes['id_activo']?$id_activo_padre->attributes['id_activo']:null)], 'id_activo = '.$model->id_activo);

                            // Se actualiza estructura_arbol
                            EstructuraArbol::updateAll(['nombre' => $model->nombre, 'estructura_arbol_padre_id' => $id, 'id_estructura_activo' => $id], 'id_estructura_arbol = '.$id_estructura_arbol_activo);

                            // METER EL ACTIVO A LA BODEGA INICIAL
                            // Se busca el id_estructura_arbol bodega del nodo origen(empresa)
                            $EstructuraArbol = Bodega::find()
                                ->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = bodega.id_estructura_arbol')
                                ->where("bodega.activate=:activate AND estructura_arbol.id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 2, 'estructura_arbol_padre_id' => 0])
                            ->One();

                            $id_bodega_destino = $EstructuraArbol->attributes['id_bodega'];
                            $id_ubicacion = null;

                            // Consultar si padre es una bodega
                            $BodegaPadre = Bodega::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", ['id_estructura_arbol' => $model->id_estructura_arbol])
                            ->One();
                            if($BodegaPadre){
                                $id_bodega_destino = $BodegaPadre->attributes['id_bodega'];
         
                                $id_ubicacion = EstructuraArbol::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $id_estructura_arbol_activo])
                                ->One();

                                $id_ubicacion = $id_ubicacion->attributes['orden_activo'];
                            }

                            // Asignar nuevo padre al activo editado
                            BodegaActivo::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);
                            // Insertar activo en la Bodega Empresa
                            $BodegaActivo = new BodegaActivo();
                            $BodegaActivo->id_activo = $model->id_activo;
                            $BodegaActivo->codigo = $model->codigo;
                            $BodegaActivo->placa = isset($model->placa)?$model->placa:'';
                            $BodegaActivo->id_bodega = $id_bodega_destino;
                            $BodegaActivo->id_ubicacion = $id_ubicacion;
                            $BodegaActivo->usuario_id = Yii::$app->user->id;
                            $BodegaActivo->fecha_creacion = date('Y-m-d H:i:s');
                            $BodegaActivo->observacion = 'Se agrega cuando se edita el activo';
                            $BodegaActivo->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($model->id_estructura_arbol)));
                            // $BodegaActivo->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));
                            $BodegaActivo->activate = 1;
                            if(!$BodegaActivo->save()){
                                Yii::error("No se pudo insertar activo en la bodega: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ActivoController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar activo en la bodega.'));
                                exit;
                            }
                        }
                    }
                }

                // Se inserta asignacion del activo a la nueva area
                if(Yii::$app->request->post('id_area')) {
                    $ActivoArea = new ActivoArea();
					$ActivoArea->id_activo = $model->id_activo;
                    $ActivoArea->codigo = $model->codigo;
                    $ActivoArea->id_area = Yii::$app->request->post('id_area');
                    $ActivoArea->activate = 1;
					$ActivoArea->usuario_id = Yii::$app->user->id;
                    $ActivoArea->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$ActivoArea->save()){
                        Yii::error("No se pudo crear la ActivoArea: " . print_r($ActivoArea->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar activo en el area seleccionada.'));
						exit;
                    }
                }

                //eliminar documentos descartados por el usuario
                if(Yii::$app->request->post('envio_documentos')){
                    $model_borrado = Documento::find()
                        ->where("id_activo = $model->id_activo AND id_documento NOT IN (".trim(Yii::$app->request->post('envio_documentos'), ',').") AND tipo = 9")
                        ->All();
                }else{
                    $model_borrado = Documento::find()
                        ->where("id_activo=:id_activo AND tipo=:tipo", [":id_activo" => $model->id_activo, ":tipo" => 9])
                        ->All();
                }

                foreach ($model_borrado as $key => $value) {
                    $doc = Documento::findOne($value['id_documento']);
                    if(!$doc->delete()){
                        echo json_encode(array('success' => 0, 'msg' => 'No se pudo borrar el registro del documento'));
                        $transaction->rollback();
                    }else{
                        if (file_exists("uploads/vehiculos/{$doc['nombre']}")) {
                            if (!unlink("uploads/vehiculos/{$doc['nombre']}")){
                                echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo'));
                                $transaction->rollback();
                            }
                        }
                    }
                }

                $archivo = (isset($_FILES)) ? $_FILES : null;
                // Se inserta foto del activo
                if ($archivo['foto']['tmp_name']) {
                    $nombre_archivo = $model->id_activo.'.'.pathinfo($archivo['foto']['name'], PATHINFO_EXTENSION);
                    $model->foto = UploadedFile::getInstanceByName('foto');
                    $model->foto->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model->foto = $nombre_archivo;
                    $model->save();
                }

                // Se inserta tarjetapropiedad
                if ($archivo['tarjetapropiedad']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_tarjetapropiedad.'.pathinfo($archivo['tarjetapropiedad']['name'], PATHINFO_EXTENSION);
                    $tarjetapropiedad = Documento::updateAll(['activate' => 0], 'tipo = 1 AND id_activo = '.$model->id_activo);
                    $model_tarjetapropiedad = new Documento();
                    $model_tarjetapropiedad->nombre = UploadedFile::getInstanceByName('tarjetapropiedad');
                    $model_tarjetapropiedad->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_tarjetapropiedad->nombre = $nombre_archivo;
                    $model_tarjetapropiedad->tipo = 1;
                    $model_tarjetapropiedad->usuario_id = Yii::$app->user->id;
                    $model_tarjetapropiedad->id_activo = $model->id_activo;
                    $model_tarjetapropiedad->placa = $model->placa;
                    $model_tarjetapropiedad->codigo = $codigo;
                    if(!$model_tarjetapropiedad->save()){
                        Yii::error("No se pudo guardar la tarjetapropiedad: " . print_r($model_tarjetapropiedad->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la tarjetapropiedad'));
                        exit;
                    }
                }

                // Se inserta tarjetaoperacion
                if ($archivo['tarjetaoperacion']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_tarjetaoperacion.'.pathinfo($archivo['tarjetaoperacion']['name'], PATHINFO_EXTENSION);
                    $tarjetaoperacion = Documento::updateAll(['activate' => 0], 'tipo = 2 AND id_activo = '.$model->id_activo);
                    $model_tarjetaoperacion = new Documento();
                    $model_tarjetaoperacion->fecha_vencimiento = $_POST['fecha_vencimiento_tarjetaoperacion'];
                    $model_tarjetaoperacion->nombre = UploadedFile::getInstanceByName('tarjetaoperacion');
                    $model_tarjetaoperacion->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_tarjetaoperacion->nombre = $nombre_archivo;
                    $model_tarjetaoperacion->tipo = 2;
                    $model_tarjetaoperacion->usuario_id = Yii::$app->user->id;
                    $model_tarjetaoperacion->id_activo = $model->id_activo;
                    $model_tarjetaoperacion->placa = $model->placa;
                    $model_tarjetaoperacion->codigo = $model->codigo;
                    if(!$model_tarjetaoperacion->save()){
                        Yii::error("No se pudo guardar la tarjetaoperacion: " . print_r($model_tarjetaoperacion->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la tarjetaoperacion'));
                        exit;
                    }
                }else{
                    $tarjetaoperacion = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_tarjetaoperacion')], 
                        'activate = 1 AND tipo = 2 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta revisiontecnomecanica
                if ($archivo['revisiontecnomecanica']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_revisiontecnomecanica.'.pathinfo($archivo['revisiontecnomecanica']['name'], PATHINFO_EXTENSION);

                    $revisiontecnomecanica = Documento::updateAll(['activate' => 0], 'tipo = 3 AND id_activo = '.$model->id_activo);
                    $model_revisiontecnomecanica = new Documento();
                    $model_revisiontecnomecanica->fecha_vencimiento = $_POST['fecha_vencimiento_revisiontecnomecanica'];
                    $model_revisiontecnomecanica->nombre = UploadedFile::getInstanceByName('revisiontecnomecanica');
                    $model_revisiontecnomecanica->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_revisiontecnomecanica->nombre = $nombre_archivo;
                    $model_revisiontecnomecanica->tipo = 3;
                    $model_revisiontecnomecanica->usuario_id = Yii::$app->user->id;
                    $model_revisiontecnomecanica->id_activo = $model->id_activo;
                    $model_revisiontecnomecanica->placa = $model->placa;
                    $model_revisiontecnomecanica->codigo = $model->codigo;
                    if(!$model_revisiontecnomecanica->save()){
                        Yii::error("No se pudo guardar la revisiontecnomecanica: " . print_r($model_revisiontecnomecanica->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }else{
                    $revisiontecnomecanica = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_revisiontecnomecanica')], 
                        'activate = 1 AND tipo = 3 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta soat
                if ($archivo['soat']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_soat.'.pathinfo($archivo['soat']['name'], PATHINFO_EXTENSION);

                    $soat = Documento::updateAll(['activate' => 0], 'tipo = 4 AND id_activo = '.$model->id_activo);
                    $model_soat = new Documento();
                    $model_soat->fecha_vencimiento = $_POST['fecha_vencimiento_soat'];
                    $model_soat->nombre = UploadedFile::getInstanceByName('soat');
                    $model_soat->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_soat->nombre = $nombre_archivo;
                    $model_soat->tipo = 4;
                    $model_soat->usuario_id = Yii::$app->user->id;
                    $model_soat->id_activo = $model->id_activo;
                    $model_soat->placa = $model->placa;
                    $model_soat->codigo = $model->codigo;
                    if(!$model_soat->save()){
                        Yii::error("No se pudo guardar la soat: " . print_r($model_soat->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }else{
                    $soat = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_soat')], 
                        'activate = 1 AND tipo = 4 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta todoriesgo
                if ($archivo['todoriesgo']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_todoriesgo.'.pathinfo($archivo['todoriesgo']['name'], PATHINFO_EXTENSION);

                    $todoriesgo = Documento::updateAll(['activate' => 0], 'tipo = 5 AND id_activo = '.$model->id_activo);
                    $model_todoriesgo = new Documento();
                    $model_todoriesgo->fecha_vencimiento = $_POST['fecha_vencimiento_todoriesgo'];
                    $model_todoriesgo->nombre = UploadedFile::getInstanceByName('todoriesgo');
                    $model_todoriesgo->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_todoriesgo->nombre = $nombre_archivo;
                    $model_todoriesgo->tipo = 5;
                    $model_todoriesgo->usuario_id = Yii::$app->user->id;
                    $model_todoriesgo->id_activo = $model->id_activo;
                    $model_todoriesgo->placa = $model->placa;
                    $model_todoriesgo->codigo = $model->codigo;
                    if(!$model_todoriesgo->save()){
                        Yii::error("No se pudo guardar la todoriesgo: " . print_r($model_todoriesgo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }else{
                    $todoriesgo = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_todoriesgo')], 
                        'activate = 1 AND tipo = 5 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta contractual
                if ($archivo['contractual']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_contractual.'.pathinfo($archivo['contractual']['name'], PATHINFO_EXTENSION);

                    $contractual = Documento::updateAll(['activate' => 0], 'tipo = 6 AND id_activo = '.$model->id_activo);
                    $model_contractual = new Documento();
                    $model_contractual->fecha_vencimiento = $_POST['fecha_vencimiento_contractual'];
                    $model_contractual->nombre = UploadedFile::getInstanceByName('contractual');
                    $model_contractual->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_contractual->nombre = $nombre_archivo;
                    $model_contractual->tipo = 6;
                    $model_contractual->usuario_id = Yii::$app->user->id;
                    $model_contractual->id_activo = $model->id_activo;
                    $model_contractual->placa = $model->placa;
                    $model_contractual->codigo = $model->codigo;
                    if(!$model_contractual->save()){
                        Yii::error("No se pudo guardar la contractual: " . print_r($model_contractual->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }else{
                    $contractual = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_contractual')], 
                        'activate = 1 AND tipo = 6 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta extracontractual
                if ($archivo['extracontractual']['tmp_name']) {
                    $nombre_archivo = date('Y-m-d').'_'.$model->id_activo.'_extracontractual.'.pathinfo($archivo['extracontractual']['name'], PATHINFO_EXTENSION);

                    $extracontractual = Documento::updateAll(['activate' => 0], 'tipo = 7 AND id_activo = '.$model->id_activo);
                    $model_extracontractual = new Documento();
                    $model_extracontractual->fecha_vencimiento = $_POST['fecha_vencimiento_extracontractual'];
                    $model_extracontractual->nombre = UploadedFile::getInstanceByName('extracontractual');
                    $model_extracontractual->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_extracontractual->nombre = $nombre_archivo;
                    $model_extracontractual->tipo = 7;
                    $model_extracontractual->usuario_id = Yii::$app->user->id;
                    $model_extracontractual->id_activo = $model->id_activo;
                    $model_extracontractual->placa = $model->placa;
                    $model_extracontractual->codigo = $model->codigo;
                    if(!$model_extracontractual->save()){
                        Yii::error("No se pudo guardar la extracontractual: " . print_r($model_extracontractual->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la '));
                        exit;
                    }
                }else{
                    $extracontractual = Documento::updateAll(
                        ['fecha_vencimiento' => Yii::$app->request->post('fecha_vencimiento_extracontractual')], 
                        'activate = 1 AND tipo = 7 AND id_activo = '.$model->id_activo
                    );
                }

                // Se inserta documentos1
                if ($archivo['documentos1']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION),'', $archivo['documentos1']['name']).pathinfo($archivo['documentos1']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc1_'.$nombre_archivo);

                    $model_documentos1 = new Documento();
                    $model_documentos1->descripcion = $_POST['descripcion1'];
                    $model_documentos1->id_clase_documento = ClaseDocumento::findOne($_POST['documento1'])->attributes['id_clase_documento'];
	                $model_documentos1->nombre = UploadedFile::getInstanceByName('documentos1');
                    $model_documentos1->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos1->nombre = $nombre_archivo;
					$model_documentos1->fecha_vencimiento = Yii::$app->request->post('fdocumento1');
                    $model_documentos1->tipo = 9;
                    $model_documentos1->usuario_id = Yii::$app->user->id;
                    $model_documentos1->id_activo = $model->id_activo;
                    $model_documentos1->placa = $model->placa;
                    $model_documentos1->codigo = $model->codigo;
                    if(!$model_documentos1->save()){
                        Yii::error("No se pudo guardar el documentos1: " . print_r($model_documentos1->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos1'));
                        exit;
                    }
                }

                // Se inserta documentos2
                if ($archivo['documentos2']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION),'', $archivo['documentos2']['name']).pathinfo($archivo['documentos2']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc2_'.$nombre_archivo);                 

                    $model_documentos2 = new Documento();
                    $model_documentos2->descripcion = $_POST['descripcion2'];
					$model_documentos2->id_clase_documento = ClaseDocumento::findOne($_POST['documento2'])->attributes['id_clase_documento'];
                    $model_documentos2->nombre = UploadedFile::getInstanceByName('documentos2');
                    $model_documentos2->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos2->nombre = $nombre_archivo;
					$model_documentos2->fecha_vencimiento = Yii::$app->request->post('fdocumento2');
                    $model_documentos2->tipo = 9;
                    $model_documentos2->usuario_id = Yii::$app->user->id;
                    $model_documentos2->id_activo = $model->id_activo;
                    $model_documentos2->placa = $model->placa;
                    $model_documentos2->codigo = $model->codigo;
                    if(!$model_documentos2->save()){
                        Yii::error("No se pudo guardar el documentos2: " . print_r($model_documentos2->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos2'));
                        exit;
                    }
                }

                // Se inserta documentos3
                if ($archivo['documentos3']['tmp_name']) {
                    $nombre_archivo = str_replace(pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION),'', $archivo['documentos3']['name']).pathinfo($archivo['documentos3']['name'], PATHINFO_EXTENSION);
                    $nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->id_activo.'_doc3_'.$nombre_archivo);

                    $model_documentos3 = new Documento();
                    $model_documentos3->descripcion = $_POST['descripcion3'];
					$model_documentos3->id_clase_documento = ClaseDocumento::findOne($_POST['documento3'])->attributes['id_clase_documento'];
                    $model_documentos3->nombre = UploadedFile::getInstanceByName('documentos3');
                    $model_documentos3->nombre->saveAs('uploads/vehiculos/'.$nombre_archivo);
                    $model_documentos3->nombre = $nombre_archivo;
					$model_documentos3->fecha_vencimiento = Yii::$app->request->post('fdocumento3');
                    $model_documentos3->tipo = 9;
                    $model_documentos3->usuario_id = Yii::$app->user->id;
                    $model_documentos3->id_activo = $model->id_activo;
                    $model_documentos3->placa = $model->placa;
                    $model_documentos3->codigo = $model->codigo;
                    if(!$model_documentos3->save()){
                        Yii::error("No se pudo guardar el documentos3: " . print_r($model_documentos3->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos3'));
                        exit;
                    }
                }

				// Guardar Historial Marca
				MarcaActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo);
				if($model->id_parte_marca){
					$model_marca = new MarcaActivo();
					$model_marca->id_activo = $model->id_activo;
					$model_marca->id_marca = $model->marca;
					$model_marca->id_parte_marca = $model->id_parte_marca;
                    $model_marca->id_calidad_repuesto = $model->id_calidad_repuesto;
                    $model_marca->valor_activo = $model->valor_actual?$model->valor_actual:0;
					$model_marca->usuario_id = Yii::$app->user->id;
					$model_marca->fecha_creacion = date('Y-m-d H:i:s');
					$model_marca->activate = 1;
					if(!$model_marca->save()){
						Yii::error("No se pudo guardar historial marca: " . print_r($model_marca->getErrors(), true), "error", "application.controller.ActivoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar historial marca'));
						exit;
					}
				}

				if(Yii::$app->request->post('fecha_creacion_primera_marca')){
					MarcaActivo::updateAll([
						'id_marca' => Yii::$app->request->post('id_primera_marca'), 
						'id_parte_marca' => Yii::$app->request->post('id_primera_extension')
						], 
						"id_activo = ".$model->id_activo." AND fecha_creacion = '".Yii::$app->request->post('fecha_creacion_primera_marca')."'"
					);
				}

                // Eliminar funciones guardadas
                FuncionActivo::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);

                // Se inserta funciones primarias del activo
                $ind=1;
                $funcion_primaria = 'funcion_primaria'.$ind;
                while (Yii::$app->request->post($funcion_primaria)) {
                    $FuncionActivo = new FuncionActivo();
                    $FuncionActivo->id_funcion = 1;
                    $FuncionActivo->id_activo = $model->id_activo;
                    $FuncionActivo->descripcion = Yii::$app->request->post($funcion_primaria);
                    $FuncionActivo->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$FuncionActivo->save()){
                        Yii::error("No se pudo crear la FuncionActivo primaria: " . print_r($FuncionActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la funcion primaria al activo.'));
						exit;
                    }
                    $ind++;
                    $funcion_primaria = 'funcion_primaria'.$ind;
                }

                // Se inserta funciones secundarias del activo
                $ind=1;
                $funcion_secundaria = 'funcion_secundaria'.$ind;
                while (Yii::$app->request->post($funcion_secundaria)) {
                    $FuncionActivo = new FuncionActivo();
                    $FuncionActivo->id_funcion = 2;
                    $FuncionActivo->id_activo = $model->id_activo;
                    $FuncionActivo->descripcion = Yii::$app->request->post($funcion_secundaria);
                    $FuncionActivo->fecha_creacion = date('Y-m-d H:i:s');
                    if(!$FuncionActivo->save()){
                        Yii::error("No se pudo crear la FuncionActivo secundaria: " . print_r($FuncionActivo->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la funcion secundaria al activo.'));
						exit;
                    }
                    $ind++;
                    $funcion_secundaria = 'funcion_secundaria'.$ind;
                }

                // Eliminar variables de control guardadas
                VariableControlActivo::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);

                // Se inserta variable_control1
                if(Yii::$app->request->post('variable_control1')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control1');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control1');
                    $model_variablecontrol->num_variable = 1;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control1');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control1');
                    $model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control1');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo1: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo1'));
                        exit;
                    }
                }

                // Se inserta variable_control2
                if(Yii::$app->request->post('variable_control2')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control2');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control2');
                    $model_variablecontrol->num_variable = 2;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control2');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control2');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control2');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo2: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo2'));
                        exit;
                    }
                }

                // Se inserta variable_control3
                if(Yii::$app->request->post('variable_control3')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control3');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control3');
                    $model_variablecontrol->num_variable = 3;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control3');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control3');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control3');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo3: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo3'));
                        exit;
                    }
                }

                // Se inserta variable_control4
                if(Yii::$app->request->post('variable_control4')){
                    $model_variablecontrol = new VariableControlActivo();
                    $model_variablecontrol->id_variable_control = Yii::$app->request->post('variable_control4');
                    $model_variablecontrol->id_activo = $model->id_activo;
                    $model_variablecontrol->codigo = $model->codigo;
                    // $model_variablecontrol->placa = $model->placa;
                    $model_variablecontrol->valor_variable = Yii::$app->request->post('valor_variable_control4');
                    $model_variablecontrol->num_variable = 4;
                    $model_variablecontrol->valor_max_diario = Yii::$app->request->post('valor_max_variable_control4');
                    $model_variablecontrol->ied_estimado_diario = Yii::$app->request->post('ied_variable_control4');
					$model_variablecontrol->delta_valor_variable_control = Yii::$app->request->post('delta_valor_variable_control4');
                    $model_variablecontrol->usuario_id = Yii::$app->user->id;
                    $model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
                    $model_variablecontrol->activate = 1;
                    if(!$model_variablecontrol->save()){
                        Yii::error("No se pudo guardar VariableControlActivo4: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar VariableControlActivo4'));
                        exit;
                    }
                }

                // Borrar todos los atributos guardados
                ActivoActivoAtributo::deleteAll('id_activo=:id_activo', [':id_activo' => $model->id_activo]);
                $lista_atributos_creacion = (new Consultas)->AtributosActivo(null);
                // echo "<prE>";print_r($lista_atributos_creacion);
                foreach ($lista_atributos_creacion as $key => $value) {
                    $atributo = 'activo_attr'.$key;
                    if(Yii::$app->request->post($atributo)){   
                        $ActivoActivoAtributo = new ActivoActivoAtributo();
                        $ActivoActivoAtributo->id_activo_atributo = $key;
                        $ActivoActivoAtributo->id_activo = $model->id_activo;
                        $ActivoActivoAtributo->valor = Yii::$app->request->post($atributo);
                        $ActivoActivoAtributo->creador = 1;
                        $ActivoActivoAtributo->usuario_id = Yii::$app->user->id;
                        $ActivoActivoAtributo->fecha_creacion = date('Y-m-d H:i:s');
                        $ActivoActivoAtributo->activate = 1;
                        if(!$ActivoActivoAtributo->save()){
                            Yii::error("No se pudo crear la ActivoActivoAtributo: " . print_r($ActivoActivoAtributo->getErrors(), true), "error", "application.controller.ActivoController");
                            $transaction->rollback();
                        }
                    }
                }

                // Se inserta empleado responsable
				$responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 1');
                if(Yii::$app->request->post('id_empleado_responsable')){
                    $model_responsables = new EmpleadoActivo();
                    $model_responsables->id_empleado = Yii::$app->request->post('id_empleado_responsable');
                    $model_responsables->id_activo = $model->id_activo;
                    $model_responsables->codigo = $model->codigo;
                    // $model_responsables->placa = $model->placa;
                    $model_responsables->actividad = '1';
                    $model_responsables->usuario_id = Yii::$app->user->id;
                    $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                    $model_responsables->activate = 1;
                    if(!$model_responsables->save()){
                        Yii::error("No se pudo guardar responsables activo: " . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsable activo'));
                        exit;
                    }
                }

                // Se inserta empleado para el cuidado del activo activo
				$responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 2');
                if(Yii::$app->request->post('id_empleado_cuidado')){
                    $model_responsables = new EmpleadoActivo();
                    $model_responsables->id_empleado = Yii::$app->request->post('id_empleado_cuidado');
                    $model_responsables->id_activo = $model->id_activo;
                    $model_responsables->codigo = $model->codigo;
                    // $model_responsables->placa = $model->placa;
                    $model_responsables->actividad = '2';
                    $model_responsables->usuario_id = Yii::$app->user->id;
                    $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                    $model_responsables->activate = 1;
                    if(!$model_responsables->save()){
                        Yii::error("No se pudo guardar responsables activo: " . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsable cuidado activo'));
                        exit;
                    }
                }

                // Se inserta revision preoperacional para el activo
				$RevisionActivo = RevisionActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo);
                if(Yii::$app->request->post('id_revision') <> ''){
                    $model_revision = new RevisionActivo();
                    $model_revision->id_revision = Yii::$app->request->post('id_revision');
                    $model_revision->id_activo = $model->id_activo;
                    $model_revision->usuario_id = Yii::$app->user->id;
                    $model_revision->fecha_creacion = date('Y-m-d H:i:s');
                    $model_revision->activate = 1;
                    if(!$model_revision->save()){
                        Yii::error("No se pudo guardar revision preoperacional activo: " . print_r($model_revision->getErrors(), true), "error", "application.controller.ActivoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar revision preoperacional activo'));
                        exit;
                    }
                }

				// echo "<pre>ActivoController => ";print_r(Yii::$app->request->post('id_empleado_temporal'));die;

				// Se inserta inspecciones para el activo
				$TipoAlistamientoActivo = TipoAlistamientoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo);
				if(Yii::$app->request->post('id_tipo_alistamiento')){
					foreach (Yii::$app->request->post('id_tipo_alistamiento') AS $key => $value) {
						$model_tipo_alistamiento = new TipoAlistamientoActivo();
						$model_tipo_alistamiento->id_tipo_alistamiento = $value;
						$model_tipo_alistamiento->id_activo = $model->id_activo;
						$model_tipo_alistamiento->usuario_id = Yii::$app->user->id;
						$model_tipo_alistamiento->fecha_creacion = date('Y-m-d H:i:s');
						$model_tipo_alistamiento->activate = 1;
						if(!$model_tipo_alistamiento->save()){
							Yii::error("No se pudo guardar revision preoperacional activo: " . print_r($model_tipo_alistamiento->getErrors(), true), "error", "application.controller.ActivoController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'Error al insertar tipo alistamiento activo'));
							exit;
						}
					}
				}

                // Se inserta empleados para el uso temporal del activo activo
				$id_empleado = EmpleadoActivo::find()
					->distinct()
					->select('id_empleado')
					->Where('id_activo=:id_activo AND actividad=:actividad AND activate=:activate',[':id_activo' => $model->id_activo, ':actividad' => 3, ':activate' => 1])
				->All();
				$array_asignaciones_existentes = [];
				foreach ($id_empleado as $key => $value) {
					$array_asignaciones_existentes[] = $value->id_empleado;
				}

				$responsables = EmpleadoActivo::updateAll(['activate' => 0], 'id_activo = '.$model->id_activo.' AND actividad = 3');
                if(Yii::$app->request->post('id_empleado_temporal')){
                    $lis_resp = '';
                    foreach (Yii::$app->request->post('id_empleado_temporal') as $key => $value) {
                        $model_responsables = new EmpleadoActivo();
                        $model_responsables->id_empleado = $value;
                        $model_responsables->id_activo = $model->id_activo;
                        $model_responsables->codigo = $model->codigo;
                        // $model_responsables->placa = $model->placa;
                        $model_responsables->actividad = '3';
                        $model_responsables->usuario_id = Yii::$app->user->id;
                        $model_responsables->fecha_creacion = date('Y-m-d H:i:s');
                        $model_responsables->activate = 1;
                        if(!$model_responsables->save()){
                            Yii::error("No se pudo guardar responsables activo: " . $value . print_r($model_responsables->getErrors(), true), "error", "application.controller.ActivoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar responsables uso temporal activo'));
                            exit;
                        }else{
                            //Se actualiza empleado responsable u operador del activo
                            $lis_resp.=$value.',';
                        }
                    }

                    //Se actualiza empleado responsable u operador del activo
                    $objetos = new FuncionesController();
                    $objetos->actualizar_conductor_firestore($lis_resp, $array_asignaciones_existentes, Yii::$app->request->post('id_revision'), $model, $transaction, $model_orig); 
                }else{
                    //Se actualiza empleado responsable u operador del activo
                    $objetos = new FuncionesController();
					$objetos->actualizar_conductor_firestore(null, $array_asignaciones_existentes, Yii::$app->request->post('id_revision'), $model, $transaction, $model_orig);
				}
			}else{
                Yii::error("No se pudo editar el activo: " . print_r($model->getErrors(), true), "error", "application.controller.ActivoController");
                $transaction->rollback();
            }

            $this->cachear();

            $transaction->commit();
            return $this->redirect(['view', 'id_activo' => $model->id_activo, 'codigo' => $model->codigo/*, 'placa' => $model->placa*/]);
        }

        $parte = Parte::find()
            ->where("activate=:activate AND is_activo=:is_activo AND id_parte=:id_parte", [":activate" => 1, "is_activo" => 1, 'id_parte' => $model->id_parte])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_parte = []; $array_marcas_parte = []; $array_refalt_marcas = [];
        foreach ($parte as $key => $value) {
            $array_parte[$value['attributes']['id_parte']] = strtoupper($value['attributes']['nombre']);
            foreach ((new Consultas)->MarcaPartes($value['attributes']['id_parte'], 1) as $key1 => $value1) {
                foreach ($value1 as $key2 => $value2) {
                    $array_marcas_parte[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']] = $value2['parte_marca']['marca'];
                    $array_refalt_marcas[$value['attributes']['id_parte']][$value2['parte_marca']['id_marca']][$key2] = [
                        'referencia_alterna' => $value2['parte_marca']['referencia_alterna'],
                        'modelo' => $value2['parte_marca']['modelo'],
                        'clase_parte' => $value2['parte_marca']['clase_activo'],
						'valor_nuevo' => $value2['parte_marca']['valor_nuevo'],
						'valor_limite' => $value2['parte_marca']['valor_limite'],
                    ];
                }
            }
        }

        $calidad_repuesto = CalidadRepuesto::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->orderBy('orden')
        ->all();
        $lista_calidad_repuesto = [];
        foreach ($calidad_repuesto as $key => $value) {
            $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
        }

        // Obtener nodo padre del activo
        $EstructuraArbolPadre = EstructuraArbol::find()
            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
        ->One();

        $EstructuraArbol = EstructuraArbol::find()
            ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 1, 'id_estructura_arbol' => $model->id_estructura_arbol])
        ->all();
        $lista_estructura_arbol = [];
        if(!$EstructuraArbol){
            $lista_estructura_arbol[1] = Yii::$app->user->identity->empresa;
        }
        foreach ($EstructuraArbol as $key => $value) {
            $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
        }

		// Centro de costo
        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        $lista_estructura_arbol_cc = [];
        if(!$EstructuraArbolCC){
            $lista_estructura_arbol_cc['1'] = Yii::$app->user->identity->empresa;
        }
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }

        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        $Prioridad = Prioridad::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_prioridad = [];
        foreach ($Prioridad as $key => $value) {
            $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
        }

        $tipoActivo = TipoActivo::find()
			->where("activate=:activate AND id_tipo_activo<>:id_tipo_activo AND clasificacion<>:clasificacion", [":clasificacion" => "EMPLEADO", ":activate" => 1, ':id_tipo_activo' => Yii::$app->params['id_tipo_equipamento']])
			->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_tipo_activo = [];$array_clasif_tipo_activo = [];
        foreach ($tipoActivo as $key => $value) {
            // $array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
            $array_tipo_activo[$value['attributes']['clasificacion']][$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
        }

        $TipoServicio = TipoServicio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_servicio = [];
        foreach ($TipoServicio as $key => $value) {
            $array_tipo_servicio[$value['attributes']['id_tipo_servicio']] = $value['attributes']['nombre'];
        }

        $Criticidad = Criticidad::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_criticidad = [];
        foreach ($Criticidad as $key => $value) {
            $array_criticidad[$value['attributes']['id_criticidad']] = $value['attributes']['nombre'];
        }

        $VariableControl = VariableControl::find()
			// ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'A'])
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_variable_control= [];
        foreach ($VariableControl as $key => $value) {
            $array_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
        }      

        $ModoOperacional = ModoOperacional::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_modo_operacional = [];
        foreach ($ModoOperacional as $key => $value) {
            $array_modo_operacional[$value['attributes']['id_modo_operacional']] = $value['attributes']['nombre'];
        }

        $documento = Documento::find()
			->leftJoin('clase_documento','clase_documento.id_clase_documento = documento.id_clase_documento')
			->where("documento.activate=:activate AND id_activo=:id_activo", [":activate" => 1, ":id_activo" => $id_activo])
			->orderBy(['documento.fecha_creacion' => SORT_ASC])
		->All();
        $array_documento = [];
        foreach ($documento as $key => $value) {
            $array_documento[$value['attributes']['tipo']][] = [
                "id_documento" => $value['attributes']['id_documento'],
                "nombre" => $value['attributes']['nombre'],
                "documento" => $value->claseDocumento->nombre?$value->claseDocumento->nombre:$value['attributes']['descripcion'],
                "descripcion" => $value['attributes']['descripcion'],
                "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
            ];
        }

        $funcionactivo = FuncionActivo::find()
			->where("id_activo=:id_activo", [":id_activo" => $id_activo])
			->orderBy(['id_funcion' => SORT_ASC])
		->All();
        $array_funcionactivo = [];
        foreach ($funcionactivo as $key => $value) {
            $array_funcionactivo[$value['attributes']['id_funcion']][$value['attributes']['id_funcion_activo']] =  $value['attributes']['descripcion'];
        }

        $motivodesincorporacion = MotivoDesincorporacion::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_motivodesincorporacion = [];
        foreach ($motivodesincorporacion as $key => $value) {
            $array_motivodesincorporacion[$value->id_motivo_desincorporacion] =  $value->nombre;
        }

        $variablecontrol = VariableControlActivo::find()
			->where("activate=:activate AND id_activo=:id_activo", [":id_activo" => $id_activo, ':activate' => 1])
			->orderBy(['num_variable' => SORT_ASC])
		->All();
        $array_valor_variable = [];
        foreach ($variablecontrol as $key => $value) {
            $array_valor_variable[$value['attributes']['num_variable']][$value['attributes']['id_variable_control']] =[
                'valor_variable' => $value['attributes']['valor_variable'],
                'valor_max_diario' => $value['attributes']['valor_max_diario'],
                'valor_ied_variable' => $value['attributes']['ied_estimado_diario'],
                'delta_valor_variable_control' => $value['attributes']['delta_valor_variable_control'],
            ];
        }

        // Obtener ultimacalidad de repuesto si ya cambio en un transaccion entre bodegas(Por ejemplo reencauche de una llanta)
        $ultimacalidad = ContenidoTransaccion::find()
            ->where("activo_id=:activo_id and id_calidad_repuesto IS NOT NULL", [":activo_id" => $id_activo])
            ->orderBy('id_contenido_transaccion desc')
            ->limit(1)
        ->One();

        $ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 2, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
            $array_clase_documento[$value->id_clase_documento] = $value->nombre;
        }

		// Lista revisiones preoperaciones
        $Revision = Revision::find()
			->innerJoin('tipo_alistamiento','tipo_alistamiento.id_tipo_alistamiento = revision.id_tipo_alistamiento AND tipo_alistamiento.activate = 1')
			->where("revision.activate=:activate", [":activate" => 1])
			->andWhere(['=','tipo_alistamiento.clase','REVISION PREOPERACIONAL'])
			// ->andWhere(['=','tipo_alistamiento.id_marca',$model->marca])
			->orderBy(['revision.nombre' => SORT_ASC])
		->All();
        $array_revision = [];
        foreach ($Revision as $key => $value) {
            $array_revision[$value['attributes']['id_revision']] = $value['attributes']['nombre'];
        }

		foreach($model->revisionActivos AS $revision){
			if($revision->activate == 1){
				$id_revision = $revision->id_revision;
			}
		}

		$TipoAlistamiento = TipoAlistamiento::find()
			->where("clase IN('INSPECCIÓN PERIODICA') AND activate=:activate", [":activate" => 1])
		->All();
		$array_clase_alistamiento = [];
		foreach($TipoAlistamiento AS $data_def){
			$array_clase_alistamiento[$data_def->id_tipo_alistamiento] = $data_def->nombre;
		}

		// Se obtiene primera marca
		$MarcaActivo = MarcaActivo::find()
			->where('id_activo=:id_activo', ['id_activo' => $model->id_activo])
			->orderBy('fecha_creacion ASC')
			->limit(1)
		->one();
		$array_primera_marca = [
			'id_marca' => $MarcaActivo->id_marca,
			'marca' => $MarcaActivo->marca->nombre,
			'id_parte_marca' => $MarcaActivo->id_parte_marca,
			'referencia_alterna' => $MarcaActivo->parteMarca->referencia_alterna,
			'clase_parte' => $MarcaActivo->parteMarca->claseActivo->nombre,
			'modelo' => $MarcaActivo->parteMarca->modelo->nombre,
			'fecha_creacion' => $MarcaActivo->fecha_creacion,
		];

        $array_hijos = [];
        return $this->render('update', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Activos',
			'array_nota_ayuda' => $array_nota_ayuda,
            'array_parte' => $array_parte,
            'array_marcas_parte' => $array_marcas_parte,
            'array_primera_marca' => $array_primera_marca,
            'array_refalt_marcas' => $array_refalt_marcas,
            'array_calidad_repuesto' => $lista_calidad_repuesto,
            'ultimacalidad' => $ultimacalidad['attributes']['id_calidad_repuesto'],
            'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
			'array_area' => $array_area,
            'array_criticidad' => $array_criticidad,
            'array_tipo_activo' => $array_tipo_activo,
            'array_tipo_servicio' => $array_tipo_servicio,
            'array_modo_operacional' => $array_modo_operacional,
            'lista_estructura_arbol' => $lista_estructura_arbol,
			'id_nodo_padre' => isset($EstructuraArbolPadre['id_estructura_activo'])?$EstructuraArbolPadre['id_estructura_activo']:'',
            'SistemasMedida' => (new Consultas)->SistemasMedida(1),
            'array_variable_control' => $array_variable_control,
            'array_atributos_creacion' => (new Consultas)->AtributosActivo($id_activo, 1),
            'array_atributos_caracterizacion' => (new Consultas)->AtributosActivo($id_activo, 2),
            'array_atributos_clasificacion' => (new Consultas)->AtributosActivo($id_activo, 3),
            // 'array_data_atributos_creacion' => (new Consultas)->AtributosActivo($id_activo, 1),
            // 'array_data_atributos_caracterizacion' => (new Consultas)->AtributosActivo($id_activo, 2),
            // 'array_data_atributos_clasificacion' => (new Consultas)->AtributosActivo($id_activo, 3),
            'array_empleados' => (new ActivoSearch)->conductores($id_activo),
            'array_funcionactivo' => $array_funcionactivo,
			'array_motivodesincorporacion' => $array_motivodesincorporacion,
            'array_valor_variable' => $array_valor_variable,
            'array_documento' => $array_documento,
			'array_clase_documento' => $array_clase_documento,
            'array_revision' => $array_revision,
			'id_revision_asociada' => $id_revision,
            'array_hijos' => $array_hijos,
            'Movimientos' => $Movimientos,
            'CantHijos' => $CantHijos,
			'array_clase_alistamiento' => $array_clase_alistamiento,
            'model' => $model,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Deletes an existing Activo model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id_activo
     * @param string $codigo
     * @param string $placa
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_activo, $codigo, $placa)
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

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'gestiontareas')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[4]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $model = Activo::findOne(['id_activo' => $id_activo]);
        $model->activate = ($model->activate == '0')?'1':'0';
        if(!$model->update()){
            echo "error al inactivar registro";
            Yii::error("No se pudo cambiar de estado el activo: " . print_r($model->getErrors(), true), "error", "application.controller.ActivoController");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Activo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id_activo
     * @param string $codigo
     * @return Activo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_activo, $codigo)
    {
        if (($model = Activo::findOne(['id_activo' => $id_activo, 'codigo' => $codigo])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarcodigosexistentes(){
        if(Yii::$app->request->post('codigo')){
            $model = Activo::find()
                ->where("upper(codigo)=:codigo AND id_version_pesv=:id_version_pesv", ["codigo" => strtoupper(Yii::$app->request->post('codigo')), "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                ->One();//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }else{
            return -1;
        }
    }

    public function actionRevisarplacasexistentes(){
        if(Yii::$app->request->post('placa')){
            $model = Activo::findOne(['placa' => Yii::$app->request->post('placa')]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
            return 0;
        }else{
            return -1;
        }
    }

    /*Duplicar activo partiendo de uno existente*/
    public function actionClonacionactivo(){
        if(Yii::$app->request->post('codigo')){
            $model = Activo::findOne(['codigo' => Yii::$app->request->post('codigo')]);//echo "<pre>";print_r($model);
            if($model){
                return 1;
            }
			$resp = (new Consultas)->clonacionActivo(Yii::$app->request->post('id'), Yii::$app->request->post('codigo'), Yii::$app->request->post('nombre'), Yii::$app->request->post('id_calidad_repuesto'));

            return $resp;
        }else{
            return -1;
        }
    }

    public function actionPdfhojavida(){
		ini_set('memory_limit', '900000M');
		ini_set("pcre.backtrack_limit", "2000000");
        try {
			// ini_set('memory_limit','512M');
			set_time_limit(0);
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

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }


            // echo"<pre>-->";print_r(Yii::$app->request->post('id_activo'));die;
			$Activo = Activo::find()
				->where("id_activo=:id_activo", [':id_activo' => Yii::$app->request->post('id_activo')])
				->orderBy(['nombre' => SORT_ASC])
			->One();
            foreach ((new Consultas)->MarcaPartes($Activo->attributes['id_parte'], 1) as $key1 => $value1) {
                foreach ($value1 as $key2 => $value2) {
                    $array_marcas_parte[$Activo->attributes['id_parte']][$value2['parte_marca']['id_marca']] = $value2['parte_marca']['marca'];
                    $array_refalt_marcas[$Activo->attributes['id_parte']][$value2['parte_marca']['id_marca']][$key2] = [
                        'referencia_alterna' => $value2['parte_marca']['referencia_alterna'],
                        'modelo' => $value2['parte_marca']['modelo'],
                        'clase_parte' => $value2['parte_marca']['clase_activo'],
						'valor_nuevo' => $value2['parte_marca']['valor_nuevo'],
						'valor_limite' => $value2['parte_marca']['valor_limite'],
                    ];
                }
            }

            $Prioridad = Prioridad::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_prioridad = [];
            foreach ($Prioridad as $key => $value) {
                $array_prioridad[$value['attributes']['id_prioridad']] = $value['attributes']['nombre'];
            }

            $tipoActivo = TipoActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_tipo_activo = [];
            foreach ($tipoActivo as $key => $value) {
                $array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
            }

            $TipoServicio = TipoServicio::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_tipo_servicio = [];
            foreach ($TipoServicio as $key => $value) {
                $array_tipo_servicio[$value['attributes']['id_tipo_servicio']] = $value['attributes']['nombre'];
            }

            $Criticidad = Criticidad::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_criticidad = [];
            foreach ($Criticidad as $key => $value) {
                $array_criticidad[$value['attributes']['id_criticidad']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_variable_control= [];
            foreach ($VariableControl as $key => $value) {
                $array_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }
			
			// Centro de costo
			$EstructuraArbolCC = Ubicacion::find()
				->where("activate=:activate", [":activate" => 1])
				->all();
			$lista_cc = [];
			if(!$EstructuraArbolCC){
				$lista_cc['1'] = Yii::$app->user->identity->empresa;
			}
			foreach ($EstructuraArbolCC as $key => $value) {
				$lista_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
			}

			// echo "<pre>";print_r(Yii::$app->request->post());die;
			// 1= Datos
			// 2= Documentación vigente
			// 3= Documentación histórica
			// 4= Tareas Ejecutadas
			// 5= Reportes Incidentes/Accidentes
			$modo_descarga = Yii::$app->request->post('modo_descarga');

			$array_documento = [];$array_documento_pdf = [];
			if(in_array(2, $modo_descarga) || in_array(3, $modo_descarga)){
				$query = Documento::find()
					->where("id_activo=:id_activo", [":id_activo" => Yii::$app->request->post('id_activo')])
					->orderBy(['nombre' => SORT_ASC])
					->orderBy(['tipo' => SORT_ASC])
				->orderBy(['fecha_creacion' => SORT_ASC]);

				$estados = [];
				if(in_array(2, $modo_descarga)){
					 $estados[] = 1;
				}

				if(in_array(3, $modo_descarga)){
					 $estados[] = 0;
				}

				$query->andWhere(['IN', 'activate', $estados]);
				$documento = $query->all();
				foreach ($documento as $key => $value) {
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
			}

            $manto_externo = Documento::find()
                ->innerJoin('manto_externo', 'documento.id_manto_externo = manto_externo.id_manto_externo')
                ->andWhere(['manto_externo.id_activo' => Yii::$app->request->post('id_activo')])
                ->andWhere(['documento.tipo' => 8])
                ->andWhere(['documento.activate' => 1])
                ->andWhere(['manto_externo.activate' => 1])
            ->all();
            foreach ($manto_externo as $key => $value) {
                if(pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION) == 'pdf'){
                    $array_documento_pdf[$value['attributes']['tipo']][] = [
                        "id_documento" => $value['attributes']['id_documento'],
                        "nombre" => $value['attributes']['nombre'],
                        "descripcion" => $value['attributes']['descripcion'],
                        "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                    ];
                }
            }
            // echo "<pre>",print_r($manto_externo);

			$array_data = [];$array_data_tareas = [];$i=0;$firmas_responsable = [];
			if(in_array(4, $modo_descarga)){
				$documentos_soporte = Documento::find()
					->innerJoin('tarea', 'tarea.id_orden_trabajo = documento.id_orden AND tarea.id_activo = '.Yii::$app->request->post('id_activo'))
					->where("(tipo<>:tipo OR tipo IS NULL) AND documento.activate=:activate", [":activate" => 1, "tipo" => 20 ])
				->All();
				foreach ($documentos_soporte as $key => $value) {
					$array_data[$value['id_orden']][$value['id_documento']] = $value['nombre'];

					if(pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION) == 'pdf'){
						$array_documento_pdf[$value['attributes']['tipo']][] = [
							"id_documento" => $value['attributes']['id_documento'],
							"nombre" => $value['attributes']['nombre'],
							"descripcion" => $value['attributes']['descripcion'],
							"fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
						];
					}
				}

				$documentos_soporte = Documento::find()
					->innerJoin('tarea', 'tarea.id_tarea = documento.id_tarea AND tarea.id_activo = '.Yii::$app->request->post('id_activo'))
					->where("documento.activate=:activate", [":activate" => 1])
				->All();
				foreach ($documentos_soporte as $key => $value) {
					$array_data[$value->tarea->id_orden_trabajo][$value['id_documento']] = $value['nombre'];
				}

				foreach((new Consultas)->tareas_realizadas_activo(Yii::$app->request->post('id_activo')) AS $idtarea => $dataTareas){
					$array_data_tareas[$i] = $dataTareas;

					$datatarea = Tarea::findOne(['id_tarea' => $dataTareas['id_tarea']]);
					$responsable = TRIM($datatarea->responsable->nombre).' '.$datatarea->responsable->apellido;
					if($datatarea->responsable->nombre){
						$firmas_responsable[$responsable.'<br>Nro id. '.$datatarea->responsable->nro_identificacion] = TRIM($datatarea->responsable->firma);
					}

					$lista_empleados = '';
					foreach($datatarea->tareaEmpleados AS $dataEmpleados){
						if($dataEmpleados->activate == 1){
							if(!TRIM($responsable)){
								$responsable = TRIM($dataEmpleados->empleado->nombre).' '.TRIM($dataEmpleados->empleado->apellido);
								$firmas_responsable[$responsable.'<br>Nro id. '.$dataEmpleados->empleado->nro_identificacion] = TRIM($dataEmpleados->empleado->firma);
							}

							$lista_empleados.= '<li>'.TRIM($dataEmpleados->empleado->nombre).' '.TRIM($dataEmpleados->empleado->apellido).'</li><br/>';
						}
					}

					$array_data_tareas[$i]['responsable'] = $responsable;
					$array_data_tareas[$i]['ejecutor'] = $lista_empleados;
					$i++;
				}
				ksort($firmas_responsable);
			}

			if(in_array(5, $modo_descarga)){
				$array_incidente_accidente = (new AccidentesIncidentes)->lista_InciAcci('activo', Yii::$app->request->post('id_activo'));
			}

            // $mpdf=new mPDF();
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
			// Nro pagina.
			$mpdf->setFooter('<div style="text-align: right;">Página Nro. {PAGENO}</div>', '0', true);
            $mpdf->keep_table_proportions = false;
            $mpdf->SetDefaultFontSize(8);
            $mpdf->WriteHTML($this->renderPartial('formato_hojavida', [
                'array_prioridad' => $array_prioridad,
                'array_tipo_activo' => $array_tipo_activo,
                'array_tipo_servicio' => $array_tipo_servicio,
                'array_criticidad' => $array_criticidad,
                'array_variable_control' => $array_variable_control,
                'array_ccosto' => $lista_cc,
				'array_marcas_parte' => $array_marcas_parte,
				'array_refalt_marcas' => $array_refalt_marcas,
                'array_documento' => $array_documento,
                'array_documento_soporte' => $array_data,
                'array_manto_externo' => $manto_externo,
				'SistemasMedida' => (new Consultas)->SistemasMedida(1),
                'array_incidente_accidente' => $array_incidente_accidente,
                'model' => $this->findModel(Yii::$app->request->post('id_activo'), Yii::$app->request->post('codigo'), Yii::$app->request->post('placa')),
                'tareas' => $array_data_tareas,
                'firmas_responsable' => $firmas_responsable,
            ]));

            $name_file =  Yii::$app->user->identity->id_usuario.'_hoja_vida_activo_temp.pdf';
            $mpdf->Output($name_file, 'F');
            // $mpdf->Output($name_file, 'I');

            // https://reviblog.net/2016/04/18/como-crear-un-archivo-zip-y-forzar-su-descarga-en-php/
            // Creamos un instancia de la clase ZipArchive
            $nombre_zip = date('Y-m-d').'-Hoja de vida activo codigo '.Yii::$app->request->post('codigo').".zip";
            $zip = new ZipArchive();
            // Creamos y abrimos un archivo zip temporal
            $zip->open($nombre_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            // // Añadimos un directorio
            // $dir = 'miDirectorio';
            // $zip->addEmptyDir($dir);
            // Añadimos un archivo en la raiz del zip.
            $zip->addFile(realpath(dirname(__FILE__) . '/../web/'.$name_file), date('Y-m-d').'-Hoja de vida activo codigo '.Yii::$app->request->post('codigo').'.pdf');

            // echo "<pre>";print_r($array_documento_pdf);die;
            foreach($array_documento_pdf AS $tipo => $data_pdf){
                foreach($data_pdf AS $tipo => $arch){

                    if(file_exists((dirname(__FILE__)).'/../web/uploads/vehiculos/'.$arch['nombre'])){
                        $file = realpath(dirname(__FILE__).'/../web/uploads/vehiculos/'.$arch['nombre']);
                    }

                    if(file_exists(realpath(dirname(__FILE__)).'/../web/uploads/mantosexternos/'.$arch['nombre'])){
                        $file = realpath(dirname(__FILE__).'/../web/uploads/mantosexternos/'.$arch['nombre']);
                    }

                    if(file_exists(realpath(dirname(__FILE__)).'/../web/uploads/soportesot/'.$arch['nombre'])){
                        $file = realpath(dirname(__FILE__).'/../web/uploads/soportesot/'.$arch['nombre']);
                    }

                    $zip->addFile($file, $arch['nombre']);
                }
            }

            //Añadimos un archivo dentro del directorio que hemos creado
            // $zip->addFile("imagen2.jpg",$dir."/mi_imagen2.jpg");
            // Una vez añadido los archivos deseados cerramos el zip.
            $zip->close();

			// Devolver JSON con la URL del archivo ZIP
			$url_descarga = Yii::$app->request->baseUrl . '/' . basename($nombre_zip);
			return json_encode(['status' => 'ready', 'url' => $url_descarga, 'archivo_temporal' => $name_file, 'archivo_descargable' => $nombre_zip]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.ActivoController");
        }        
    }

	function actionEliminarchivotemporaldescarga(){
		try {
			$archivos_eliminados = null;
			if (file_exists(Yii::$app->request->post('archivo_temporal'))) {
				unlink(Yii::$app->request->post('archivo_temporal'));
				// return json_encode(['status' => 'deleted']);
				$archivos_eliminados.="Eiminado: ".Yii::$app->request->post('archivo_temporal');
			}

			if (file_exists(Yii::$app->request->post('archivo_descargable'))) {
				unlink(Yii::$app->request->post('archivo_descargable'));
				$archivos_eliminados.=", Eiminado: ".Yii::$app->request->post('archivo_descargable');
			}

			return json_encode(['resp' => $archivos_eliminados]);
	   } catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.ActivoController");
	   }
	}

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }

    private function crearNodo($data, &$transaction){
        try {
            date_default_timezone_set('America/Bogota');
            $model = new EstructuraArbol();
            $model->nombre = $data['nombre'];
            $model->orden = $data['orden']; 
            $model->orden_activo = $data['orden_activo'];
            $model->estructura_arbol_padre_id = $data['estructura_arbol_padre_id'];
            $model->clase_original_id = $data['clase_original_id'];
            $model->icono = $data['icono'];
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = isset($data['activate'])?$data['activate']:1;
            $model->id_arbol = $data['id_arbol'];
            $model->id_estructura_arbol_clon = isset($data['id_estructura_arbol_clon'])?$data['id_estructura_arbol_clon']:null;
			$model->temporal = isset($data['temporal'])?$data['temporal']:0;
			$model->id_estructura_activo = isset($data['id_estructura_activo'])?$data['id_estructura_activo']:null;
            if(!$model->save()){
                Yii::error("No se pudo crear nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear el nodo'));exit;
            }

            return $model->id_estructura_arbol;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionBuscardesdearbol(){

        if(!Yii::$app->request->post('id_estructura_arbol')){
            return json_encode(array('success' => 0, 'msg' => 'No se ha elegido un activo'));
        }

        $Activo = Activo::findOne(['id_estructura_arbol' => Yii::$app->request->post('id_estructura_arbol'),]);

        $data = [];
        if($Activo){
            // print_r($Activo['attributes']);die;
            $data['id_activo'] = $Activo['attributes']['id_activo'];
            $data['código'] = $Activo['attributes']['codigo'];
            $data['nombre'] = $Activo['attributes']['nombre'];
            return json_encode(array('success' => 1, 'msg' => $data));
        }
        return json_encode(array('success' => 0, 'msg' => 'No se ha encontrado información del activo'));
    }

    private function cachear(){
        // Se setea variable cache activos para el formulario de planeación
        $Activos = Activo::find()
            ->select('id_activo, id_parte, id_parte_marca, id_estructura_arbol, nombre')
            ->where("id_version_pesv=:id_version_pesv AND activate=:activate", ["id_version_pesv" => Yii::$app->user->identity->id_version_pesv, ":activate" => 1])
        ->All();
        $array_general_activo = [];
        if($Activos){
            foreach ($Activos as $key => $value) {
                $array_general_activo[$value['id_activo']] = $value;
            }
        }
        Yii::$app->cache->set('Informaciongeneralactivos', $array_general_activo, 172800);        
    }

    /**
    * Metodo busqueda activos 
	* Se usa en suministros
    **/
    public function actionBusquedaactivosajax(){
        try {
			$cond_bajax = '';
			if($_GET['q']){
				$cond_bajax = "AND CONCAT(activo.codigo,' - ',activo.nombre) like ('%".$_GET['q']."%')";
			}

			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			$activo = Activo::find()
				->select('activo.id_activo, activo.codigo, activo.nombre')
				->Where("1=1 $cond_bajax")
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
			return $tareas['results'] = $array_activos;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Metodo consulta centro costo de una lista de activos dados
	* Se usa en suministros
    **/
    public function actionCentrocostoactivo(){
        try {
			// echo Yii::$app->request->post('id_activo');

			$centrocosto = Ubicacion::find()
				->select('ubicacion.id_ubicacion, ubicacion.nombre')
				->innerJoin('activo', 'activo.id_ubicacion = ubicacion.id_ubicacion')
				->Where('activo.id_activo IN (:id_activo)',[':id_activo' => Yii::$app->request->post('id_activo')])
				->andWhere(['activo.activate' => 1])
				->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
			->All();
			$array_data_centrocosto = [];
			foreach ($centrocosto as $key => $value) {
				$array_data_centrocosto[] = [
					'id_activo' => Activo::findOne(['id_ubicacion' => $value->id_ubicacion])->attributes['id_activo'],
					'id_ubicacion' => $value->attributes['id_ubicacion'],
					'nombre' => $value->attributes['nombre'],
				];
			}

			return json_encode($array_data_centrocosto);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

}