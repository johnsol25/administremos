<?php

namespace app\controllers;

use Yii;
use yii\helpers\Url;
use app\models\Empleado;
use app\models\EmpleadoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\User;
use app\models\Consultas;
use app\models\Ciudad;
use app\models\Genero;
use app\models\EstadoCivil;
use app\models\NivelEducativo;
use app\models\CategoriaLicencia;
use app\models\GrupoTrabajo;
use app\models\TipoContrato;
use app\models\TipoNomina;
use app\models\Area;
use app\models\Cargo;
use app\models\NivelCargo;
use app\models\Oficio;
use app\models\Ubicacion;
use app\models\EmpleadoCargo;
use app\models\EmpleadoOficio;
use app\models\UsuarioEmpleado;
use app\models\PerfilUsuario;
use app\models\Documento;
use app\models\ClaseDocumento;
use app\models\AccidentesIncidentes;
use app\models\Restriccion;
use app\models\EmpleadoRestriccion;
use app\models\HistorialPadrinoEmpleado;
use app\models\EmpleadoEmpleadoAtributo;
use app\models\OpcionesEmpleadoAtributo;

use app\models\TareaTeoricaCargoEmpleado;
use app\models\MatrizPolivalenciaEmpleado;
use app\models\MatrizPolivalenciaEmpleadoDocumento;

use app\models\Alerta;
use app\models\AlertaEmpleado;
use app\models\AlertaEmpleadoCalendarizacion;
use app\models\AlertaEmpleadoLog;

use app\models\Activo;
use app\models\ActivoEmpleado;
use app\models\VariableControlActivo;
use app\models\ValorVariableActivo;

use app\models\ActorVial;
use yii\web\UploadedFile;
use Mpdf\Mpdf; //https://mpdf.github.io/

// https://github.com/morrislaptop/firestore-php
use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;
use ZipArchive;

/**
 * EmpleadoController implements the CRUD actions for Empleado model.
 */
class EmpleadoController extends Controller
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
        // echo "id_elemento ".$id_elemento.' '."id_modulo ".$id_modulo;die;
        // echo "<pre>";print_r(Yii::$app->user->identity->menu);
        // echo "<pre>";print_r(Yii::$app->user->identity->menu[$id_elemento]);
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

    /**
     * Lists all Empleado models.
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

        $searchModel = new EmpleadoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $genero = Genero::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_genero = [];
        foreach ($genero as $key => $value) {
            $array_genero[$value['attributes']['id_genero']] = $value['attributes']['nombre'];
        }

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado empleados',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Empleado model.
     * @param integer $id_empleado
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
	public function actionView($id, $passUser = null, $resp_importacion_api_firebase=null)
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
            if($value['url'] == 'humano')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[1]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        $model = $this->findModel($id);
        $Ciudad = Ciudad::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_ciudad = [];
        foreach ($Ciudad as $key => $value) {
			$array_ciudad[$value->id_ciudad] = ucfirst(TRIM($value->departamento->pais->nombre)).' - '.ucfirst(TRIM($value->departamento->nombre)).' - '.ucfirst(TRIM($value->nombre));
		}

        $genero = Genero::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_genero = [];
        foreach ($genero as $key => $value) {
            $array_genero[$value['attributes']['id_genero']] = $value['attributes']['nombre'];
        }

		$array_grupo_sanguineo = Yii::$app->params['grupo_sanguineo'];

        $estado_civil = EstadoCivil::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_estado_civil = [];
        foreach ($estado_civil as $key => $value) {
            $array_estado_civil[$value->id_estado_civil] = $value->nombre;
        }

        $nivel_educativo = NivelEducativo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_nivel_educativo = [];
        foreach ($nivel_educativo as $key => $value) {
            $array_nivel_educativo[$value->id_nivel_educativo] = $value->nombre;
        }

        $categoria_licencia = CategoriaLicencia::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_categoria_licencia = [];
        foreach ($categoria_licencia as $key => $value) {
            $array_categoria_licencia[$value['attributes']['id_categoria_licencia']] = $value['attributes']['nombre'];
        }

        $grupo_trabajo = GrupoTrabajo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_grupo_trabajo = [];
        foreach ($grupo_trabajo as $key => $value) {
            $array_grupo_trabajo[$value['attributes']['id_grupo_trabajo']] = $value['attributes']['nombre'];
        }     

        $tipo_contrato = TipoContrato::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_contrato = [];
        foreach ($tipo_contrato as $key => $value) {
            $array_tipo_contrato[$value['attributes']['id_tipo_contrato']] = $value['attributes']['nombre'];
        }

        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        //Se consultan cargos por empresa del usuario que el cual esta logeado
        $array_cargo_area = [];
        foreach ((new Consultas)->CargosEmpresa() as $key => $value) {
			$array_cargo_area[$value['id_area']][$value['id_cargo']] = $value['nombre'];
        }

        $oficio = Oficio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_oficio = [];
        foreach ($oficio as $key => $value) {
            $array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
        }

        $cargo = EmpleadoCargo::find()
			->where("id_empleado=:id_empleado", [":id_empleado" => $id])
		->One();

        $oficio = EmpleadoOficio::find()
			->where("id_empleado=:id_empleado", [":id_empleado" => $id])
		->One();

        $TipoNomina = TipoNomina::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_nomina = [];
        foreach ($TipoNomina as $key => $value) {
            $array_tipo_nomina[$value->id_tipo_nomina] = $value->nombre;
        }

        $documento = Documento::find()
			->leftJoin('clase_documento','clase_documento.id_clase_documento = documento.id_clase_documento')
			->where("documento.activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ":id_empleado" => $id])
			->orderBy(['documento.nombre' => SORT_ASC])
		->All();
        $array_documento = [];
        foreach ($documento as $key => $value) {
            $array_documento[$value['attributes']['tipo']][] = [
                "id_documento" => $value['attributes']['id_documento'],
                "nombre" => $value['attributes']['nombre'],
				"documento" => $value->claseDocumento->nombre?$value->claseDocumento->nombre:$value['attributes']['descripcion'],
                "descripcion" => $value['attributes']['descripcion'],
                "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                "id_clase_documento" => $value['attributes']['id_clase_documento'],
            ];
        }

        $ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 1, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
			$value->pestana_formulario = ($value->pestana_formulario)?$value->pestana_formulario:1; // si no se ha asignado. se pone por defecto documentación
            $array_clase_documento[$value->pestana_formulario][$value->id_clase_documento] = $value->nombre;
        }

        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        $lista_estructura_arbol_cc = [];
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }

        $alerta = Alerta::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['descripcion' => SORT_ASC])
        ->All();
        $array_alerta = [];
        foreach ($alerta as $key => $value) {
            $array_alerta[$value['attributes']['id_alerta']] = $value['attributes']['descripcion']/*.' - '.$value['attributes']['tiempo_referencia']*/;
        }

        $AlertaEmpleado = AlertaEmpleado::find()
            ->innerJoin('alerta','alerta.id_alerta = alerta_empleado.id_alerta')
            ->where("alerta_empleado.activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
        ->All();
        $array_alerta_empleado = [];
        foreach ($AlertaEmpleado as $key => $value) {
            $array_alerta_empleado[$value['attributes']['id_alerta']] = $value['attributes']['id_empleado'];
        }
        $restriccion = Restriccion::find()
            ->where("activate=:activate AND uso=:uso", [":activate" => 1, ':uso' => 0])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_restriccion = [];
        foreach ($restriccion as $key => $value) {
            $array_restriccion[$value['attributes']['id_restriccion']] = $value['attributes']['nombre'].' - '.$value['attributes']['observacion'];
        }

        $restriccionEmpleado = EmpleadoRestriccion::find()
            ->innerJoin('restriccion','restriccion.id_restriccion = empleado_restriccion.id_restriccion')
            ->where("empleado_restriccion.activate=:activate AND id_empleado=:id_empleado AND uso=:uso", [":activate" => 1, ':id_empleado' => $id, ':uso' => 0])
        ->All();
        $array_restriccion_empleado = [];
        foreach ($restriccionEmpleado as $key => $value) {
            $array_restriccion_empleado[$value['attributes']['id_restriccion']] = $value['attributes']['id_empleado'];
        }

        $padrinos = Empleado::find()
            ->where("activate=:activate AND id_empleado!=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_padrinos = [];
        foreach ($padrinos as $key => $value) {
            $array_padrinos[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'].' - '.$value['attributes']['nro_identificacion'];
        }

        $ahijados = Empleado::find()
            ->where("activate=:activate AND id_padrino=:id_padrino", [":activate" => 1, ':id_padrino' => $id])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_ahijados = [];
        foreach ($ahijados as $key => $value) {
            $array_ahijados[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'].' - '.$value['attributes']['nro_identificacion'];
        }

        $actor_vial = ActorVial::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_actor_vial = [];
        foreach ($actor_vial as $key => $value) {
            $array_actor_vial[$value->id_actor_vial] = $value->nombre;
        }

        $TareaTeoricaCargoEmpleado = TareaTeoricaCargoEmpleado::find()
            ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
            ->orderBy(['fecha_creacion' => SORT_ASC])
        ->All();
        $array_tareas_asociadas_evaluadas = [];
        foreach ($TareaTeoricaCargoEmpleado as $key => $data) {
			$polivalencia = MatrizPolivalenciaEmpleado::find()
				->where("activate=:activate AND id_empleado=:id_empleado AND id_tarea_teorica=:id_tarea_teorica", [":activate" => 1, ':id_empleado' => $data->id_empleado, ':id_tarea_teorica' => $data->id_tarea_teorica])
				->orderBy(['fecha_creacion' => SORT_ASC])
			->One();

			$archivos_soporte = [];
			if($polivalencia->matrizPolivalenciaEmpleadoDocumentos){
				foreach($polivalencia->matrizPolivalenciaEmpleadoDocumentos AS $datarchivo){
					$archivos_soporte[] = [
						'id_matriz_polivalencia_empleado_documento' => $datarchivo->id_matriz_polivalencia_empleado_documento,
						'nombre' => $datarchivo->nombre,
						'extension' => strtolower(pathinfo($datarchivo->nombre, PATHINFO_EXTENSION)),
						'archivo' => $datarchivo->archivo
					];
				}
			}

            $array_tareas_asociadas_evaluadas[$data->id_tarea_teorica] = [
				'tarea' => TRIM($data->tareaTeorica->tareaTeorica->accion->nombre).' '.($data->tareaTeorica->tareaTeorica->id_parte?TRIM($data->tareaTeorica->tareaTeorica->parte->nombre):TRIM($data->tareaTeorica->tareaTeorica->complemento0->nombre)),
				'vlr_competencia' => $polivalencia->valor_competencia,
				'archivo' => $archivos_soporte,
			]; 
        }
		asort($array_tareas_asociadas_evaluadas, SORT_STRING | SORT_FLAG_CASE);
// echo "<pre>";print_r($array_tareas_asociadas_evaluadas);die;
        
		$cerrar_sesion = '0';
		if($passUser && Yii::$app->user->identity->empleado_id == $id && $passUser !== Yii::$app->user->identity->password){
			$cerrar_sesion = '1';
		}
		
		
		return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Ver Detalle empleado',
            'array_tipo_documento' => Yii::$app->params['array_tipo_documento'],
            'array_genero' => $array_genero,
			'array_ciudad' => $array_ciudad,
			'array_grupo_sanguineo' => $array_grupo_sanguineo,
			'array_estado_civil' => $array_estado_civil,
			'array_nivel_educativo' => $array_nivel_educativo,
            'array_categoria_licencia' => $array_categoria_licencia,
            'array_grupo_trabajo' => $array_grupo_trabajo,
            'array_tipo_contrato' => $array_tipo_contrato,
            'array_area' => $array_area,
            'array_cargo_area' => $array_cargo_area,
            'array_oficio' => $array_oficio,
			'array_tipo_nomina' => $array_tipo_nomina,
            'array_documento' => $array_documento,
            'array_ahijados' => $array_ahijados,
			'array_clase_documento' => $array_clase_documento,
            'cargo' => $cargo['id_cargo'],
            'oficio' => $oficio['id_oficio'],
			'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
            'array_alerta' => $array_alerta,
            'array_alerta_empleado' => $array_alerta_empleado,
            'array_restriccion' => $array_restriccion,
            'array_restriccion_empleado' => $array_restriccion_empleado,
            'array_padrinos' => $array_padrinos,
            'array_actor_vial' => $array_actor_vial,
            'perfiles' => (new Users)->perfilesUsuariosEmpresa($id),
            'model' => $model,
            'permisos' => $permisos,
            'array_atributos_clasificacion' => (new Consultas)->AtributosEmpleado($id, 1),
			'array_tareas_asociadas_evaluadas' => $array_tareas_asociadas_evaluadas,
			'cerrar_sesion' => $cerrar_sesion,
			'resp_importacion_api_firebase' => $resp_importacion_api_firebase,
        ]);
    }

    /**
     * Creates a new Empleado model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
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
            if($value['url'] == 'humano')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        $model = new Empleado();
        if ($model->load(Yii::$app->request->post())) {
			$transaction = Yii::$app->db->beginTransaction();

			// Cargar firma para guardar
			$archivo = (isset($_FILES)) ? $_FILES : null;
			if ($archivo['file_firma']['tmp_name']) {
				$file_name=$archivo['file_firma']['name'];
				$add="uploads/empleados/$file_name";
				if(move_uploaded_file ($archivo['file_firma']['tmp_name'], $add)){
					$contenidoBinario = file_get_contents($add);
					$model->firma = base64_encode($contenidoBinario);
				}

				if (file_exists("uploads/empleados/{$file_name}")) {
					if (!unlink("uploads/empleados/{$file_name}")){
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo firma'));die;
					}
				}
			}

			if($model->save()) {
				$id = $model->id_empleado;

				// Borrar todos los atributos guardados y guardar nuevamente
				EmpleadoEmpleadoAtributo::deleteAll('id_empleado=:id_empleado', [':id_empleado' => $model->id_empleado]);
				$lista_atributos_creacion = (new Consultas)->AtributosEmpleado(null);
				
				foreach ($lista_atributos_creacion as $key => $value) {
					$atributo = 'empleado_attr'.$key;

					if(Yii::$app->request->post($atributo)){
						$EmpleadoEmpleadoAtributo = new EmpleadoEmpleadoAtributo();
						$EmpleadoEmpleadoAtributo->id_empleado_atributo = $key;
						$EmpleadoEmpleadoAtributo->id_empleado = $model->id_empleado;
						$EmpleadoEmpleadoAtributo->valor = Yii::$app->request->post($atributo);
						$EmpleadoEmpleadoAtributo->creador = 1;
						$EmpleadoEmpleadoAtributo->usuario_id = Yii::$app->user->id;
						$EmpleadoEmpleadoAtributo->fecha_creacion = date('Y-m-d H:i:s');
						$EmpleadoEmpleadoAtributo->activate = 1;
						if(!$EmpleadoEmpleadoAtributo->save()){
							Yii::error("No se pudo crear la EmpleadoEmpleadoAtributo: " . print_r($EmpleadoEmpleadoAtributo->getErrors(), true), "error", "application.controller.empleadoController");
							$transaction->rollback();
						}
					}
				}

				$model_cargo = new EmpleadoCargo();
				$model_cargo->id_cargo = $_POST['id_cargo'];
				$model_cargo->id_empleado = $id;
				if(!$model_cargo->save()){
					Yii::error("No se pudo guardar el cargo: " . print_r($model_cargo->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el cargo'));
					exit;
				}

				if($model->id_padrino){
					$model_padrino = new HistorialPadrinoEmpleado();
					$model_padrino->id_empleado = $id;
					$model_padrino->id_padrino = $model->id_padrino;
					$model_padrino->usuario_id = Yii::$app->user->id;
					$model_padrino->activate = 1;
					$model_padrino->fecha_creacion = Yii::$app->request->post('fecha_nueva_vigencia');

					if(!$model_padrino->save()){
						Yii::error("No se pudo guardar el cargo: " . print_r($model_padrino->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la relacion de padrino-empleado'));
						exit;
					}

					// $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
					// shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');
				}

				if(Yii::$app->request->post('restricciones')){
					foreach (Yii::$app->request->post('restricciones') as $key_restriccion => $value_restriccion) {
						$model_restriccion = new EmpleadoRestriccion();
						$model_restriccion->id_restriccion = $value_restriccion;
						$model_restriccion->id_empleado = $id;
						$model_restriccion->usuario_id = Yii::$app->user->id;
						$model_restriccion->fecha_creacion = date('Y-m-d H:i:s');
						$model_restriccion->activate = $model->activate;
						if(!$model_restriccion->save()){
							Yii::error("No se pudo asignar restricción al empleado: " . print_r($model_restriccion->getErrors(), true), "error", "application.controller.EmpleadoController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'Error al asignar restricción al empleado'));
							exit;
						}
					}
				}

				if(isset($_POST['id_oficio'])){
					$model_oficio = new EmpleadoOficio();
					$model_oficio->id_oficio = $_POST['id_oficio'];
					$model_oficio->id_empleado = $id;
					$model_oficio->activate = 1;
					if(!$model_oficio->save()){
						Yii::error("No se pudo guardar el oficio: " . print_r($model_oficio->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el oficio'));
						exit;
					}
				}

				// Se inserta foto del empleado
				if ($archivo['foto']['tmp_name']) {
					$nombre_archivo = $model->nro_identificacion.'.'.pathinfo($archivo['foto']['name'], PATHINFO_EXTENSION);
					$model->foto = UploadedFile::getInstanceByName('foto');
					$model->foto->saveAs('uploads/empleados/'.$nombre_archivo);
					$model->foto = $nombre_archivo;
					$model->save();
				}

				// Se inserta licencia conduccion
				if ($archivo['licencia_conduccion']['tmp_name']) {
					$nombre_archivo = date('Y-m-d').'_'.$_POST['Empleado']['nro_identificacion'].'_licencia_conduccion.'.pathinfo($archivo['licencia_conduccion']['name'], PATHINFO_EXTENSION);

					$model_licencia = new Documento();
					$model_licencia->fecha_vencimiento = $_POST['fecha_vencimiento_licencia'];
					$model_licencia->nombre = UploadedFile::getInstanceByName('licencia_conduccion');
					$model_licencia->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_licencia->nombre = $nombre_archivo;
					$model_licencia->tipo = 1;
					$model_licencia->usuario_id = Yii::$app->user->id;
					$model_licencia->id_empleado = $id;
					if(!$model_licencia->save()){
						Yii::error("No se pudo guardar la licencia de conduccion: " . print_r($model_licencia->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la licencia de conduccion'));
						exit;
					}
				}

				// Se inserta examen teorico
				if ($archivo['examen_teorico']['tmp_name']) {
					$nombre_archivo = date('Y-m-d').'_'.$_POST['Empleado']['nro_identificacion'].'_examen_teorico.'.pathinfo($archivo['examen_teorico']['name'], PATHINFO_EXTENSION);

					$model_teorico = new Documento();
					$model_teorico->fecha_vencimiento = $_POST['fecha_vencimiento_teorico'];
					$model_teorico->nombre = UploadedFile::getInstanceByName('examen_teorico');
					$model_teorico->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_teorico->nombre = $nombre_archivo;
					$model_teorico->tipo = 2;
					$model_teorico->usuario_id = Yii::$app->user->id;
					$model_teorico->id_empleado = $id;
					if(!$model_teorico->save()){
						Yii::error("No se pudo guardar el examen teorico: " . print_r($model_teorico->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen teorico'));
						exit;
					}
				}

				// Se inserta examen practico
				if ($archivo['examen_practico']['tmp_name']) {
					$nombre_archivo = date('Y-m-d').'_'.$_POST['Empleado']['nro_identificacion'].'_examen_practico.'.pathinfo($archivo['examen_practico']['name'], PATHINFO_EXTENSION);

					$model_practico = new Documento();
					$model_practico->fecha_vencimiento = $_POST['fecha_vencimiento_practico'];
					$model_practico->nombre = UploadedFile::getInstanceByName('examen_practico');
					$model_practico->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_practico->nombre = $nombre_archivo;
					$model_practico->tipo = 3;
					$model_practico->usuario_id = Yii::$app->user->id;
					$model_practico->id_empleado = $id;
					if(!$model_practico->save()){
						Yii::error("No se pudo guardar el examen practico: " . print_r($model_practico->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen practico'));
						exit;
					}
				}

				// Se inserta examen medicos
				if ($archivo['examen_medicos']['tmp_name']) {
					$nombre_archivo = date('Y-m-d').'_'.$_POST['Empleado']['nro_identificacion'].'_examen_medicos.'.pathinfo($archivo['examen_medicos']['name'], PATHINFO_EXTENSION);

					$model_medicos = new Documento();
					$model_medicos->fecha_vencimiento = $_POST['fecha_vencimiento_medicos'];
					$model_medicos->nombre = UploadedFile::getInstanceByName('examen_medicos');
					$model_medicos->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_medicos->nombre = $nombre_archivo;
					$model_medicos->tipo = 4;
					$model_medicos->usuario_id = Yii::$app->user->id;
					$model_medicos->id_empleado = $id;
					if(!$model_medicos->save()){
						Yii::error("No se pudo guardar el examen medicos: " . print_r($model_medicos->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen medicos'));
						exit;
					}
				}

				// Se inserta capacitaciones1
				if ($archivo['capacitaciones1']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['capacitaciones1']['name'], PATHINFO_EXTENSION),'', $archivo['capacitaciones1']['name']).pathinfo($archivo['capacitaciones1']['name'], PATHINFO_EXTENSION);
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_cap1_'.$nombre_archivo);

					$model_capacitaciones1 = new Documento();
					$model_capacitaciones1->descripcion = $_POST['capacitacion1'];
					$model_capacitaciones1->nombre = UploadedFile::getInstanceByName('capacitaciones1');
					$model_capacitaciones1->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_capacitaciones1->nombre = $nombre_archivo;
					$model_capacitaciones1->tipo = 5;
					$model_capacitaciones1->usuario_id = Yii::$app->user->id;
					$model_capacitaciones1->id_empleado = $id;
					if(!$model_capacitaciones1->save()){
						Yii::error("No se pudo guardar la capacitaciones1: " . print_r($model_capacitaciones1->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la capacitaciones1'));
						exit;
					}
				}

				// Se inserta capacitaciones2
				if ($archivo['capacitaciones2']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['capacitaciones2']['name'], PATHINFO_EXTENSION),'', $archivo['capacitaciones2']['name']).pathinfo($archivo['capacitaciones2']['name'], PATHINFO_EXTENSION);
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_cap2_'.$nombre_archivo);

					$model_capacitaciones2 = new Documento();
					$model_capacitaciones2->descripcion = $_POST['capacitacion2'];
					$model_capacitaciones2->nombre = UploadedFile::getInstanceByName('capacitaciones2');
					$model_capacitaciones2->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_capacitaciones2->nombre = $nombre_archivo;
					$model_capacitaciones2->tipo = 5;
					$model_capacitaciones2->usuario_id = Yii::$app->user->id;
					$model_capacitaciones2->id_empleado = $id;
					if(!$model_capacitaciones2->save()){
						Yii::error("No se pudo guardar la capacitaciones2: " . print_r($model_capacitaciones2->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la capacitaciones2'));
						exit;
					}
				}

				// Se inserta capacitaciones3
				if ($archivo['capacitaciones3']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['capacitaciones3']['name'], PATHINFO_EXTENSION),'', $archivo['capacitaciones3']['name']).pathinfo($archivo['capacitaciones3']['name'], PATHINFO_EXTENSION);
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_cap3_'.$nombre_archivo);

					$model_capacitaciones3 = new Documento();
					$model_capacitaciones3->descripcion = $_POST['capacitacion3'];
					$model_capacitaciones3->nombre = UploadedFile::getInstanceByName('capacitaciones3');
					$model_capacitaciones3->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_capacitaciones3->nombre = $nombre_archivo;
					$model_capacitaciones3->tipo = 5;
					$model_capacitaciones3->usuario_id = Yii::$app->user->id;
					$model_capacitaciones3->id_empleado = $id;
					if(!$model_capacitaciones3->save()){
						Yii::error("No se pudo guardar la capacitaciones3: " . print_r($model_capacitaciones3->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la capacitaciones3'));
						exit;
					}
				}

				// Se inserta sanciones1
				if ($archivo['sanciones1']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['sanciones1']['name'], PATHINFO_EXTENSION),'', $archivo['sanciones1']['name']).pathinfo($archivo['sanciones1']['name'], PATHINFO_EXTENSION);                
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_san1_'.$nombre_archivo);   

					$model_sanciones1 = new Documento();
					$model_sanciones1->descripcion = $_POST['sancion1'];
					$model_sanciones1->nombre = UploadedFile::getInstanceByName('sanciones1');
					$model_sanciones1->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_sanciones1->nombre = $nombre_archivo;
					$model_sanciones1->tipo = 6;
					$model_sanciones1->usuario_id = Yii::$app->user->id;
					$model_sanciones1->id_empleado = $id;
					if(!$model_sanciones1->save()){
						Yii::error("No se pudo guardar la sanciones1: " . print_r($model_sanciones1->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la sanciones1'));
						exit;
					}
				}

				// Se inserta sanciones2
				if ($archivo['sanciones2']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['sanciones2']['name'], PATHINFO_EXTENSION),'', $archivo['sanciones2']['name']).pathinfo($archivo['sanciones2']['name'], PATHINFO_EXTENSION);                
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_san2_'.$nombre_archivo); 

					$model_sanciones2 = new Documento();
					$model_sanciones2->descripcion = $_POST['sancion2'];
					$model_sanciones2->nombre = UploadedFile::getInstanceByName('sanciones2');
					$model_sanciones2->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_sanciones2->nombre = $nombre_archivo;
					$model_sanciones2->tipo = 6;
					$model_sanciones2->usuario_id = Yii::$app->user->id;
					$model_sanciones2->id_empleado = $id;
					if(!$model_sanciones2->save()){
						Yii::error("No se pudo guardar la sanciones2: " . print_r($model_sanciones2->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la sanciones2'));
						exit;
					}
				}

				// Se inserta sanciones3
				if ($archivo['sanciones3']['tmp_name']) {
					$nombre_archivo = str_replace(pathinfo($archivo['sanciones3']['name'], PATHINFO_EXTENSION),'', $archivo['sanciones3']['name']).pathinfo($archivo['sanciones3']['name'], PATHINFO_EXTENSION);                
					$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$_POST['Empleado']['nro_identificacion'].'_san3_'.$nombre_archivo);

					$model_sanciones3 = new Documento();
					$model_sanciones3->descripcion = $_POST['sancion3'];
					$model_sanciones3->nombre = UploadedFile::getInstanceByName('sanciones3');
					$model_sanciones3->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_sanciones3->nombre = $nombre_archivo;
					$model_sanciones3->tipo = 6;
					$model_sanciones3->usuario_id = Yii::$app->user->id;
					$model_sanciones3->id_empleado = $id;
					if(!$model_sanciones3->save()){
						Yii::error("No se pudo guardar la sanciones3: " . print_r($model_sanciones3->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la sanciones3'));
						exit;
					}
				}

				// Se inserta hojavida
				if ($archivo['hojavida']['tmp_name']) {
					$nombre_archivo = date('Y-m-i').'_'.$_POST['Empleado']['nro_identificacion'].'hoja_de_vida.'.pathinfo($archivo['hojavida']['name'], PATHINFO_EXTENSION);

					$model_hojavida = new Documento();
					$model_hojavida->descripcion = 'Hoja de vida';
					$model_hojavida->nombre = UploadedFile::getInstanceByName('hojavida');
					$model_hojavida->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_hojavida->nombre = $nombre_archivo;
					$model_hojavida->tipo = 7;
					$model_hojavida->usuario_id = Yii::$app->user->id;
					$model_hojavida->id_empleado = $id;
					if(!$model_hojavida->save()){
						Yii::error("No se pudo guardar la hojavida: " . print_r($model_hojavida->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la hojavida'));
						exit;
					}
				}

				if(Yii::$app->request->post('nameUser')){
					$nameUser =  strtoupper(((Yii::$app->params["PrefijoEmpresa"])?Yii::$app->params["PrefijoEmpresa"].'-':'').Yii::$app->request->post('nameUser'));
					
					$usuario = new Users();
					$usuario->id_usuario = $nameUser;
					$usuario->password = md5(Yii::$app->request->post('passUser'));
					$usuario->usuario_id = Yii::$app->user->id;
					$usuario->fecha_creacion = date('Y-m-d H:i:s');
					$usuario->activate = 1;

					if(Yii::$app->request->post('usuario_app') == 1){
						$usuario->app = 1;
					}

					if(!$usuario->save()){
						Yii::error("No se pudo crear usuario: " . print_r($usuario->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el usuario'));
						exit;
					}

					$usuarioEmpleado = new UsuarioEmpleado();
					$usuarioEmpleado->id_empleado = $id;
					$usuarioEmpleado->id = $usuario->id;
					if(!$usuarioEmpleado->save()){
						Yii::error("No se pudo crear usuarioEmpleado: " . print_r($usuarioEmpleado->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el usuarioEmpleado'));
						exit;
					}

					$PerfilUsuario = new PerfilUsuario();
					$PerfilUsuario->id_perfil = Yii::$app->request->post('perfil');
					$PerfilUsuario->id = $usuario->id;
					if(!$PerfilUsuario->save()){
						Yii::error("No se pudo crear PerfilUsuario: " . print_r($PerfilUsuario->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el PerfilUsuario'));
						exit;
					}

					if(Yii::$app->request->post('usuario_app') == 1){
						$resp_importacion_api_firebase = $this->actualizar_user_firestore($model, $nameUser, (Yii::$app->request->post('passUser')), Yii::$app->request->post('estado_usuario'), $transaction, 'C');
					}
				}

				// Se crea el empleado como activo
				if($model->is_funcionario){
					if(!$this->crearActivo($model, $transaction)){
						echo json_encode(array('success' => 0, 'msg' => 'Error al crear el empleado como activo'));
						$transaction->rollback();
						exit;
					}
				}

				$this->cachear();
			}

            $transaction->commit();
            return $this->redirect(['view', 'id' => $model->id_empleado, 'resp_importacion_api_firebase' => $resp_importacion_api_firebase]);	  
        }

        // $Ciudad = Ciudad::find()
            // ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            // ->orderBy(['nombre' => SORT_ASC])
        // ->All();
        // $array_ciudad = [];
        // foreach ($Ciudad as $key => $value) {
			// $array_ciudad[$value->id_ciudad] = ucfirst(TRIM($value->departamento->pais->nombre)).' - '.ucfirst(TRIM($value->departamento->nombre)).' - '.ucfirst(TRIM($value->nombre));
		// }

		$Ciudad = Ciudad::find()
			->select([
				'ciudad.id_ciudad',
				'ciudad.nombre AS ciudad_nombre',
				'departamento.nombre AS departamento_nombre',
				'pais.nombre AS pais_nombre',
			])
			->innerJoin('departamento','departamento.id_departamento = ciudad.id_departamento AND departamento.activate = 1')
			->innerJoin('pais','pais.id_pais = departamento.id_pais AND pais.activate = 1')
			->where([
				'ciudad.activate' => 1,
				'ciudad.id_empresa' => Yii::$app->user->identity->id_empresa
			])
			->orderBy(['ciudad.nombre' => SORT_ASC])
			->asArray()
		->all();
		$array_ciudad = [];
		foreach ($Ciudad as $value) {
			$array_ciudad[$value['id_ciudad']] = ucfirst(TRIM($value['pais_nombre'])).' - '.ucfirst(TRIM($value['departamento_nombre'])).' - '.ucfirst(TRIM($value['ciudad_nombre']));
		}

        $genero = Genero::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_genero = [];
        foreach ($genero as $key => $value) {
            $array_genero[$value['attributes']['id_genero']] = $value['attributes']['nombre'];
        }

		$array_grupo_sanguineo = Yii::$app->params['grupo_sanguineo'];

        $estado_civil = EstadoCivil::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_estado_civil = [];
        foreach ($estado_civil as $key => $value) {
            $array_estado_civil[$value->id_estado_civil] = $value->nombre;
        }

        $nivel_educativo = NivelEducativo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_nivel_educativo = [];
        foreach ($nivel_educativo as $key => $value) {
            $array_nivel_educativo[$value->id_nivel_educativo] = $value->nombre;
        }

        $categoria_licencia = CategoriaLicencia::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_categoria_licencia = [];
        foreach ($categoria_licencia as $key => $value) {
            $array_categoria_licencia[$value['attributes']['id_categoria_licencia']] = $value['attributes']['nombre'];
        }      

        $grupo_trabajo = GrupoTrabajo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_grupo_trabajo = [];
        foreach ($grupo_trabajo as $key => $value) {
            $array_grupo_trabajo[$value['attributes']['id_grupo_trabajo']] = $value['attributes']['nombre'];
        }     

        $tipo_contrato = TipoContrato::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_contrato = [];
        foreach ($tipo_contrato as $key => $value) {
            $array_tipo_contrato[$value['attributes']['id_tipo_contrato']] = $value['attributes']['nombre'];
        }

        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        //Se consultan cargos por empresa del usuario que el cual esta logeado
        $array_cargo_area = [];
        foreach ((new Consultas)->CargosEmpresa() as $key => $value) {
			$array_cargo_area[$value['id_area']][$value['id_cargo']] = $value['nombre'];
        }

        $NivelCargo = NivelCargo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_nivel_cargo = [];
        foreach ($NivelCargo as $key => $value) {
            $array_nivel_cargo[$value->id_nivel_cargo] = $value->nombre;
        }

        $oficio = Oficio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_oficio = [];
        foreach ($oficio as $key => $value) {
            $array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
        }

        $TipoNomina = TipoNomina::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_nomina = [];
        foreach ($TipoNomina as $key => $value) {
            $array_tipo_nomina[$value->id_tipo_nomina] = $value->nombre;
        }

        $ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 1, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
			$value->pestana_formulario = ($value->pestana_formulario)?$value->pestana_formulario:1; // si no se ha asignado. se pone por defecto documentación
            $array_clase_documento[$value->pestana_formulario][$value->id_clase_documento] = $value->nombre;
        }

        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        $lista_estructura_arbol_cc = [];
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }

        $alerta = Alerta::find()
			->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
			->orderBy(['descripcion' => SORT_ASC])
		->All();
        $array_alerta = [];
        foreach ($alerta as $key => $value) {
            $array_alerta[$value['attributes']['id_alerta']] = $value['attributes']['descripcion']/*.' - '.$value['attributes']['tiempo_referencia']*/;
        }

        $restriccion = Restriccion::find()
            ->where("activate=:activate AND uso=:uso", [":activate" => 1, ':uso' => 0])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_restriccion = [];
        foreach ($restriccion as $key => $value) {
            $array_restriccion[$value['attributes']['id_restriccion']] = $value['attributes']['nombre'].' - '.$value['attributes']['observacion'];
        }

        $padrino = Empleado::find()
            ->where("activate=:activate", [":activate" => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();

        $array_padrinos = [];
        foreach ($padrino as $key => $value) {
            $array_padrinos[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'].' - '.$value['attributes']['nro_identificacion'];
        }

        $actor_vial = ActorVial::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_actor_vial = [];
        foreach ($actor_vial as $key => $value) {
            $array_actor_vial[$value->id_actor_vial] = $value->nombre;
        }

        $opciones_empleado_atributo= OpcionesEmpleadoAtributo::find()
            ->where("activate=:activate", [":activate" => 1])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();

        $array_opciones_empleado_atributo = [];
        foreach ($opciones_empleado_atributo as $key => $value) {
            $array_opciones_empleado_atributo[$value['attributes']['id_opciones_atributo_empleado']] = $value['attributes']['nombre'];
        }

        return $this->render('create', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear empleado',
            'array_tipo_documento' => Yii::$app->params['array_tipo_documento'],
			'array_ciudad' => $array_ciudad,
            'array_genero' => $array_genero,
			'array_grupo_sanguineo' => $array_grupo_sanguineo,
			'array_estado_civil' => $array_estado_civil,
			'array_nivel_educativo' => $array_nivel_educativo,
            'array_categoria_licencia' => $array_categoria_licencia,
            'array_grupo_trabajo' => $array_grupo_trabajo,
            'array_tipo_contrato' => $array_tipo_contrato,
            'array_area' => $array_area,
            'array_cargo_area' => $array_cargo_area,
            'array_nivel_cargo' => $array_nivel_cargo,
            'array_oficio' => $array_oficio,
            'array_restriccion' => $array_restriccion,
			'array_tipo_nomina' => $array_tipo_nomina,				
			'array_clase_documento' => $array_clase_documento,
			'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
            'array_alerta' => $array_alerta,
            'array_padrinos' => $array_padrinos,
            'array_actor_vial' => $array_actor_vial,
            'perfiles' => (new Users)->perfilesUsuariosEmpresa(),
            'model' => $model,
            'permisos' => $permisos,
            'array_atributos_clasificacion' => (new Consultas)->AtributosEmpleado(null, 1),
			'array_tareas_asociadas_evaluadas' => [],
        ]);
    }

    /**
     * Updates an existing Empleado model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id_empleado
			
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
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
            if($value['url'] == 'humano')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        $model = $this->findModel($id);
		$passUserActual = $model->ids[0]->password;
        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();

			// Cargar firma para guardar
			$archivo = (isset($_FILES)) ? $_FILES : null;
			if ($archivo['file_firma']['tmp_name']) {
				$file_name=$archivo['file_firma']['name'];
				$add="uploads/empleados/$file_name";
				if(move_uploaded_file ($archivo['file_firma']['tmp_name'], $add)){
					$contenidoBinario = file_get_contents($add);
					$model->firma = base64_encode($contenidoBinario);
				}

				if (file_exists("uploads/empleados/{$file_name}")) {
					if (!unlink("uploads/empleados/{$file_name}")){
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo firma'));die;
					}
				}
			}

			if($model->save()) {
				// Borrar todos los atributos guardados y guardar nuevamente
				EmpleadoEmpleadoAtributo::deleteAll('id_empleado=:id_empleado', [':id_empleado' => $model->id_empleado]);
				$lista_atributos_creacion = (new Consultas)->AtributosEmpleado(null);

				foreach ($lista_atributos_creacion as $key => $value) {
					$atributo = 'empleado_attr'.$key;

					if(Yii::$app->request->post($atributo)){
						$EmpleadoEmpleadoAtributo = new EmpleadoEmpleadoAtributo();
						$EmpleadoEmpleadoAtributo->id_empleado_atributo = $key;
						$EmpleadoEmpleadoAtributo->id_empleado = $model->id_empleado;
						$EmpleadoEmpleadoAtributo->valor = Yii::$app->request->post($atributo);
						$EmpleadoEmpleadoAtributo->creador = 1;
						$EmpleadoEmpleadoAtributo->usuario_id = Yii::$app->user->id;
						$EmpleadoEmpleadoAtributo->fecha_creacion = date('Y-m-d H:i:s');
						$EmpleadoEmpleadoAtributo->activate = 1;
						if(!$EmpleadoEmpleadoAtributo->save()){
							Yii::error("No se pudo crear la EmpleadoEmpleadoAtributo: " . print_r($EmpleadoEmpleadoAtributo->getErrors(), true), "error", "application.controller.empleadoController");
							$transaction->rollback();
						}
					}
				}

				$padrino_actual = HistorialPadrinoEmpleado::findOne(['id_empleado' => $id ,'id_padrino' => $model->id_padrino, 'activate' => 1]);
				if(!$padrino_actual){
					HistorialPadrinoEmpleado::updateAll(['activate' => 0,'fecha_inactivacion'=> Yii::$app->request->post('fecha_nueva_vigencia')], 'id_empleado = '.$id.' AND activate = 1');
					if($model->id_padrino){
						$model_padrino = new HistorialPadrinoEmpleado();
						$model_padrino->id_empleado = $id;
						$model_padrino->id_padrino = $model->id_padrino;
						$model_padrino->usuario_id = Yii::$app->user->id;
						$model_padrino->activate = 1;
						$model_padrino->fecha_creacion = Yii::$app->request->post('fecha_nueva_vigencia');
						if(!$model_padrino->save()){
							Yii::error("No se pudo guardar el cargo: " . print_r($model_padrino->getErrors(), true), "error", "application.controller.EmpleadoController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la relacion de padrino-empleado'));
							exit;
						}
						// $url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_clasificacion_padrinos.php';
						// shell_exec('php "'.$url.'" > /dev/null 2>/dev/null &');
					}
				}else{
					HistorialPadrinoEmpleado::updateAll([
						'fecha_inactivacion'=> Yii::$app->request->post('fecha_nueva_vigencia')
					], "id_empleado = ".$id." AND fecha_inactivacion = '".$padrino_actual->fecha_creacion."' AND activate = 0");

					HistorialPadrinoEmpleado::updateAll(['fecha_creacion'=> Yii::$app->request->post('fecha_nueva_vigencia')], 'id_empleado = '.$id.' AND activate = 1');
				}

				EmpleadoRestriccion::updateAll(['activate' => 0], 'id_empleado = '.$id);
				if(Yii::$app->request->post('restricciones')){
					foreach (Yii::$app->request->post('restricciones') as $key_restriccion => $value_restriccion) {
						$model_restriccion = new EmpleadoRestriccion();
						$model_restriccion->id_restriccion = $value_restriccion;
						$model_restriccion->id_empleado = $id;
						$model_restriccion->usuario_id = Yii::$app->user->id;
						$model_restriccion->fecha_creacion = date('Y-m-d H:i:s');
						$model_restriccion->activate = $model->activate;
						if(!$model_restriccion->save()){
							Yii::error("No se pudo asignar restricción al empleado: " . print_r($model_restriccion->getErrors(), true), "error", "application.controller.EmpleadoController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => 'Error al asignar restricción al empleado'));
							exit;
						}
					}
				}

				//eliminar documentos descartados por el usuario
				$ids_documento = null;
				$objetos = new FuncionesController();
				foreach(Yii::$app->params['pestana_formulario_empleado'][1] AS $keypestana => $valuepestana){
					if(Yii::$app->request->post('envio_'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)))){
						$ids_documento.= trim(Yii::$app->request->post('envio_'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana))), ',').',';
					}
				}

				// Borrar los ids descartados tomando encuenta todas las pestaña
				if(trim($ids_documento)){
					$model_borrado = Documento::find()
						->where("id_empleado = $id AND id_documento NOT IN (".trim($ids_documento,',').") AND tipo = 9")
					->All();
				}else{
					// Si no se enviaron ids significa que se eliminó todos los archivos
					$model_borrado = Documento::find()
						->where("id_empleado = $id AND tipo = 9")
					->All();
				}

				foreach ($model_borrado as $key => $value) {
					$doc = Documento::findOne($value['id_documento']);
					if(!$doc->delete()){
						echo json_encode(array('success' => 0, 'msg' => 'No se pudo borrar el registro del documento'));
						$transaction->rollback();
					}else{
						if (file_exists("uploads/empleados/{$doc['nombre']}")) {
							if (!unlink("uploads/empleados/{$doc['nombre']}")){
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo'));
								$transaction->rollback();
							}
						}
					}
				}

				$EmpleadoCargo = EmpleadoCargo::find()
					->where("id_empleado=:id_empleado", [":id_empleado" => $id])
				->One();
				if($EmpleadoCargo){
					$EmpleadoCargo->id_cargo = $_POST['id_cargo'];
					$EmpleadoCargo->save();
				}else{
					$model_cargo = new EmpleadoCargo();
					$model_cargo->id_cargo = $_POST['id_cargo'];
					$model_cargo->id_empleado = $id;
					if(!$model_cargo->save()){
						Yii::error("No se pudo guardar el cargo: " . print_r($model_cargo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el cargo'));
						exit;
					}
				}

				$EmpleadoOficio = EmpleadoOficio::find()
					->where("id_empleado=:id_empleado", [":id_empleado" => $id])
				->One();
				if($EmpleadoOficio){
					$EmpleadoOficio->id_oficio = $_POST['id_oficio'];
					$EmpleadoOficio->save();
				}else{
					$model_oficio = new EmpleadoOficio();
					$model_oficio->id_oficio = $_POST['id_oficio'];
					$model_oficio->id_empleado = $id;
					$model_oficio->activate = 1;
					if(!$model_oficio->save()){
						Yii::error("No se pudo guardar el oficio: " . print_r($model_oficio->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el oficio'));
						exit;
					}
				}

				// Se inserta foto del empleado
				if ($archivo['foto']['tmp_name']) {
					$nombre_archivo = $model->nro_identificacion.'.'.pathinfo($archivo['foto']['name'], PATHINFO_EXTENSION);
					$model->foto = UploadedFile::getInstanceByName('foto');
					$model->foto->saveAs('uploads/empleados/'.$nombre_archivo);
					$model->foto = $nombre_archivo;
					$model->save();
				}

				// Se inserta licencia conduccion
				if ($archivo['licencia_conduccion']['tmp_name']) {
					$nombre_archivo = date('Y-m-d H:i:s').'_'.$model->nro_identificacion.'_licencia_conduccion.'.pathinfo($archivo['licencia_conduccion']['name'], PATHINFO_EXTENSION);
					$licencia = Documento::updateAll(['activate' => 0], 'tipo = 1 AND id_empleado = '.$id);
					$model_licencia = new Documento();
					$model_licencia->fecha_vencimiento = $_POST['fecha_vencimiento_licencia'];
					$model_licencia->nombre = UploadedFile::getInstanceByName('licencia_conduccion');
					$model_licencia->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_licencia->nombre = $nombre_archivo;
					$model_licencia->tipo = 1;
					$model_licencia->usuario_id = Yii::$app->user->id;
					$model_licencia->id_empleado = $id;
					if(!$model_licencia->save()){
						Yii::error("No se pudo guardar la licencia de conduccion: " . print_r($model_licencia->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la licencia de conduccion'));
						exit;
					}
				}else{
					$licencia = Documento::updateAll(['fecha_vencimiento' => $_POST['fecha_vencimiento_licencia']], 'tipo = 1 AND id_empleado = '.$id);
				}

				// Se inserta examen teorico
				if ($archivo['examen_teorico']['tmp_name']) {
					$nombre_archivo = date('Y-m-d H:i:s').'_'.$model->nro_identificacion.'_examen_teorico.'.pathinfo($archivo['examen_teorico']['name'], PATHINFO_EXTENSION);
					$examen_teorico = Documento::updateAll(['activate' => 0], 'tipo = 2 AND id_empleado = '.$id);
					$model_teorico = new Documento();
					$model_teorico->fecha_vencimiento = $_POST['fecha_vencimiento_teorico'];
					$model_teorico->nombre = UploadedFile::getInstanceByName('examen_teorico');
					$model_teorico->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_teorico->nombre = $nombre_archivo;
					$model_teorico->tipo = 2;
					$model_teorico->usuario_id = Yii::$app->user->id;
					$model_teorico->id_empleado = $id;
					if(!$model_teorico->save()){
						Yii::error("No se pudo guardar el examen teorico: " . print_r($model_teorico->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen teorico'));
						exit;
					}
				}else{
					$examen_teorico = Documento::updateAll(['fecha_vencimiento' => $_POST['fecha_vencimiento_teorico']], 'tipo = 2 AND id_empleado = '.$id);
				}

				// Se inserta examen practico
				if ($archivo['examen_practico']['tmp_name']) {
					$nombre_archivo = date('Y-m-d H:i:s').'_'.$model->nro_identificacion.'_examen_practico.'.pathinfo($archivo['examen_practico']['name'], PATHINFO_EXTENSION);
					$examen_practico = Documento::updateAll(['activate' => 0], 'tipo = 3 AND id_empleado = '.$id);
					$model_practico = new Documento();
					$model_practico->fecha_vencimiento = $_POST['fecha_vencimiento_practico'];
					$model_practico->nombre = UploadedFile::getInstanceByName('examen_practico');
					$model_practico->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_practico->nombre = $nombre_archivo;
					$model_practico->tipo = 3;
					$model_practico->usuario_id = Yii::$app->user->id;
					$model_practico->id_empleado = $id;
					if(!$model_practico->save()){
						Yii::error("No se pudo guardar el examen practico: " . print_r($model_practico->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen practico'));
						exit;
					}
				}else{
					$model_practico = Documento::updateAll(['fecha_vencimiento' => $_POST['fecha_vencimiento_practico']], 'tipo = 3 AND id_empleado = '.$id);
				}

				// Se inserta examen medicos
				if ($archivo['examen_medicos']['tmp_name']) {
					$nombre_archivo = date('Y-m-d H:i:s').'_'.$model->nro_identificacion.'_examen_medicos.'.pathinfo($archivo['examen_medicos']['name'], PATHINFO_EXTENSION);
					$examen_medicos = Documento::updateAll(['activate' => 0], 'tipo = 4 AND id_empleado = '.$id);
					$model_medicos = new Documento();
					$model_medicos->fecha_vencimiento = $_POST['fecha_vencimiento_medicos'];
					$model_medicos->nombre = UploadedFile::getInstanceByName('examen_medicos');
					$model_medicos->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_medicos->nombre = $nombre_archivo;
					$model_medicos->tipo = 4;
					$model_medicos->usuario_id = Yii::$app->user->id;
					$model_medicos->id_empleado = $id;
					if(!$model_medicos->save()){
						Yii::error("No se pudo guardar el examen medicos: " . print_r($model_medicos->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el examen medicos'));
						exit;
					}
				}else{
					$examen_medicos = Documento::updateAll(['fecha_vencimiento' => $_POST['fecha_vencimiento_medicos']], 'tipo = 4 AND id_empleado = '.$id);
				}

				// Se inserta documentos tomando encuenta todas las pestaña
				$objetos = new FuncionesController();
				foreach(Yii::$app->params['pestana_formulario_empleado'][1] AS $keypestana => $valuepestana){
					// echo Yii::$app->request->post('c'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)));
					for($cantcampos = 1;$cantcampos<=Yii::$app->request->post('cant_camposxdocumento');$cantcampos++){
						if ($archivo['d'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos]['tmp_name']) {
							$nombre_archivo = str_replace(pathinfo($archivo['d'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos]['name'], PATHINFO_EXTENSION),'', $archivo['d'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos]['name']).pathinfo($archivo['d'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos]['name'], PATHINFO_EXTENSION);
							$nombre_archivo = $this->limpiarCaracteresEspeciales(date('Ymd_his').'_'.$model->nro_identificacion.'_doc'.$cantcampos.'_'.$nombre_archivo);
							$model_documentos = new Documento();
							$model_documentos->descripcion = Yii::$app->request->post(strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->id_clase_documento = Yii::$app->request->post('c'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->nombre = UploadedFile::getInstanceByName('d'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
							$model_documentos->nombre = $nombre_archivo;
							$model_documentos->fecha_inicio = Yii::$app->request->post('fi'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->fecha_fin = Yii::$app->request->post('ff'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->fecha_vencimiento = Yii::$app->request->post('fv'.strtolower($objetos->limpiarCaracteresEspeciales($valuepestana)).$cantcampos);
							$model_documentos->tipo = 9;
							$model_documentos->usuario_id = Yii::$app->user->id;
							$model_documentos->id_empleado = $id;
							if(!$model_documentos->save()){
								Yii::error("No se pudo guardar el documentos: " . print_r($model_documentos->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el documentos1'));
								exit;
							}
						}
					}
				}

				$archivos_actuales = json_decode(base64_decode(Yii::$app->request->post('archivos_actuales')), true);
				$archivos_borrar = Yii::$app->request->post('archivos_borrar');

				// Guardar matriz de polivalencia
				if(Yii::$app->request->post('tareas')){
					MatrizPolivalenciaEmpleado::updateAll(['activate' => 0], 'id_empleado = '.$id.' AND activate = 1');

					$data_tareas = explode(';',TRIM(Yii::$app->request->post('tareas'),";"));
					$lista_archivos_borrados = explode(',',TRIM(Yii::$app->request->post('archivos_borrar'), ','));
					// echo "<pre>";print_r($data_tareas);print_r($lista_archivos_borrados); 
					$archivos_nuevos = [];
					foreach($data_tareas AS $dta){
						$dt = explode('=>',$dta);

						$MatrizPolivalenciaEmpleado = new MatrizPolivalenciaEmpleado();
						$MatrizPolivalenciaEmpleado->id_tarea_teorica = $dt[0];
						$MatrizPolivalenciaEmpleado->id_empleado = $model->id_empleado;
						$MatrizPolivalenciaEmpleado->valor_competencia = $dt[1];		
						$MatrizPolivalenciaEmpleado->usuario_id = Yii::$app->user->id;
						$MatrizPolivalenciaEmpleado->fecha_creacion = date('Y-m-d H:i:s');
						$MatrizPolivalenciaEmpleado->activate = 1;
						$MatrizPolivalenciaEmpleado->id_empresa = Yii::$app->user->identity->id_empresa;
						if(!$MatrizPolivalenciaEmpleado->save()){
							Yii::error("No se pudo crear la MatrizPolivalenciaEmpleado: " . print_r($MatrizPolivalenciaEmpleado->getErrors(), true), "error", "application.controller.empleadoController");
							$transaction->rollback();
						}

						// Inactivar los documentos anteriores
						$update = MatrizPolivalenciaEmpleadoDocumento::find()
							->innerJoin('matriz_polivalencia_empleado AS mpe', 'matriz_polivalencia_empleado_documento.id_matriz_polivalencia_empleado = mpe.id_matriz_polivalencia_empleado')
							->where('id_tarea_teorica=:id_tarea_teorica AND id_empleado=:id_empleado',[':id_tarea_teorica' => $dt[0],':id_empleado' => $model->id_empleado])
						->All();
						foreach($update AS $dataupdate){
							$dataupdate->activate = 0;
							if(!$dataupdate->save()){
								Yii::error("No se pudo crear la dataupdate: " . print_r($dataupdate->getErrors(), true), "error", "application.controller.empleadoController");
								$transaction->rollback();
							}
						}

						// Guardar nuevos soportes cargador por el usuario
						for($i=0;$i<Yii::$app->request->post('nro_soportes');$i++){
							if($archivo['file_'.$dt[0].'-'.$i]['tmp_name']){
								// echo "<pre>";print_r($archivo['file_'.$dt[0].'-'.$i]);
								$MatrizPolivalenciaEmpleadoDocumento = new MatrizPolivalenciaEmpleadoDocumento();
								$MatrizPolivalenciaEmpleadoDocumento->id_matriz_polivalencia_empleado =  $MatrizPolivalenciaEmpleado->id_matriz_polivalencia_empleado;
								$MatrizPolivalenciaEmpleadoDocumento->nombre = $archivo['file_'.$dt[0].'-'.$i]['name'];

								$file_name=$archivo['file_'.$dt[0].'-'.$i]['name'];
								$add="uploads/empleados/$file_name";
								if(move_uploaded_file ($archivo['file_'.$dt[0].'-'.$i]['tmp_name'], $add)){
									$contenidoBinario = file_get_contents($add);
									$MatrizPolivalenciaEmpleadoDocumento->archivo = base64_encode($contenidoBinario);
								}

								if (file_exists("uploads/empleados/{$file_name}")) {
									if (!unlink("uploads/empleados/{$file_name}")){
										echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo soporte polivalencia'));die;
									}
								}

								$MatrizPolivalenciaEmpleadoDocumento->usuario_id = Yii::$app->user->id;
								$MatrizPolivalenciaEmpleadoDocumento->fecha_creacion = date('Y-m-d H:i:s');
								$MatrizPolivalenciaEmpleadoDocumento->activate = 1;
								$MatrizPolivalenciaEmpleadoDocumento->id_empresa = Yii::$app->user->identity->id_empresa;
								if(!$MatrizPolivalenciaEmpleadoDocumento->save()){
									Yii::error("No se pudo crear la MatrizPolivalenciaEmpleadoDocumento: " . print_r($MatrizPolivalenciaEmpleadoDocumento->getErrors(), true), "error", "application.controller.empleadoController");
									$transaction->rollback();
								}

								$archivos_nuevos[$dt[0]][$i] = $MatrizPolivalenciaEmpleadoDocumento->id_matriz_polivalencia_empleado_documento;
							}
						}
					}
				}

// echo "<pre>";
// echo '<br/>tareas : ';print_r(Yii::$app->request->post('tareas'));
// echo '<br/>archivos_actuales : ';print_r($archivos_actuales);
// echo '<br/>archivos_borrar : ';print_r($archivos_borrar);
// echo "<pre>archivos_nuevos ";print_r($archivos_nuevos);
// echo "<pre>";print_r($archivo);
// die;

				// Quitar de los archivos actuales los eliminados por el usuario
				if($archivos_borrar){
					foreach(explode(';',TRIM($archivos_borrar,";")) AS $darc){
						$da = explode('=>',$darc);
						$d = explode(':',$da[1]);
						// echo "<pre>";print_r($darc);
						// echo "<pre>da : ";print_r($da);
						// echo "<pre>d : ";print_r($d);
						// echo "<pre>id_tarea_teorica : ".$da[0];
						// echo "<pre>index : ".$d[0];
						// echo "<pre>id : ".$d[1];

						if($archivos_actuales[$da[0]][$d[0]] == $d[1]){
							unset($archivos_actuales[$da[0]][$d[0]]);
						}

						//si posicion se queda sin hijos. se elimina la posicion
						$count = count($archivos_actuales[$da[0]] ?? []);
						if($count == 0){
							unset($archivos_actuales[$da[0]]);
						}
					}
				}

// echo '<br/><br/><br/>archivos_actuales final : ';print_r($archivos_actuales);

				// Insertar los archivos ya cargados anteriormente
				if($archivos_actuales){
					foreach($archivos_actuales AS $id_tarea_teorica => $data){
						foreach($data AS $id_archivo){
							// echo '<br/>=> id_tarea_teorica:'.$id_tarea_teorica.' id_archivo : '.$id_archivo;
							// Obtener información del documento ya cargado, para crear nuevo registro
							$MatrizPolivalenciaEmpleadoDocumento = MatrizPolivalenciaEmpleadoDocumento::find()
								->innerJoin('matriz_polivalencia_empleado AS mped','mped.id_matriz_polivalencia_empleado = matriz_polivalencia_empleado_documento.id_matriz_polivalencia_empleado and matriz_polivalencia_empleado_documento.id_matriz_polivalencia_empleado_documento = '.$id_archivo)
								->Where('id_tarea_teorica=:id_tarea_teorica AND id_empleado=:id_empleado ',
									[':id_tarea_teorica' => $id_tarea_teorica, ':id_empleado' => $model->id_empleado]
								)
							->all();
							// echo '<br/>MatrizPolivalenciaEmpleadoDocumento : ';print_r($MatrizPolivalenciaEmpleadoDocumento);
							foreach($MatrizPolivalenciaEmpleadoDocumento AS $data1){
								// echo '<br/>nombre : ';print_r($data1->nombre);
								// echo '<br/>archivo : ';print_r($data1->archivo);
								// echo '<br/>id_tarea_teorica : ';print_r($data1->matrizPolivalenciaEmpleado->id_tarea_teorica);
								// echo '<br/>id_empleado : ';print_r($data1->matrizPolivalenciaEmpleado->id_empleado);

								$nuevoRegistro = MatrizPolivalenciaEmpleado::findOne([
									'id_tarea_teorica' => $data1->matrizPolivalenciaEmpleado->id_tarea_teorica,
									'id_empleado' => $data1->matrizPolivalenciaEmpleado->id_empleado,
									'activate' =>1
								]);

								$NuevoDocumento = new MatrizPolivalenciaEmpleadoDocumento();
								$NuevoDocumento->id_matriz_polivalencia_empleado =  $nuevoRegistro->id_matriz_polivalencia_empleado;
								$NuevoDocumento->nombre = $data1->nombre;
								$NuevoDocumento->archivo = $data1->archivo;
								$NuevoDocumento->usuario_id = Yii::$app->user->id;
								$NuevoDocumento->fecha_creacion = date('Y-m-d H:i:s');
								$NuevoDocumento->activate = 1;
								$NuevoDocumento->id_empresa = Yii::$app->user->identity->id_empresa;
								if(!$NuevoDocumento->save()){
									Yii::error("No se pudo crear el NuevoDocumento: " . print_r($NuevoDocumento->getErrors(), true), "error", "application.controller.empleadoController");
									$transaction->rollback();
								}
							}
						}
					}
				}

				// Se inserta hojavida
				if ($archivo['hojavida']['tmp_name']) {
					$nombre_archivo = date('Y-m-i').'_'.$model->nro_identificacion.'hoja_de_vida.'.pathinfo($archivo['hojavida']['name'], PATHINFO_EXTENSION);
					$hojavida = Documento::updateAll(['activate' => 0], 'tipo = 7 AND id_empleado = '.$id);
					$model_hojavida = new Documento();
					$model_hojavida->descripcion = 'Hoja de vida';
					$model_hojavida->nombre = UploadedFile::getInstanceByName('hojavida');
					$model_hojavida->nombre->saveAs('uploads/empleados/'.$nombre_archivo);
					$model_hojavida->nombre = $nombre_archivo;
					$model_hojavida->tipo = 7;
					$model_hojavida->usuario_id = Yii::$app->user->id;
					$model_hojavida->id_empleado = $id;
					if(!$model_hojavida->save()){
						Yii::error("No se pudo guardar la hojavida: " . print_r($model_hojavida->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la hojavida'));
						exit;
					}
				}

				// Obtener alertas guardadas actualmente
				$existentes = AlertaEmpleado::find()
					->innerJoin('alerta', 'alerta.id_alerta = alerta_empleado.id_alerta')
					->where('id_empleado=:id_empleado AND id_empresa=:id_empresa',[':id_empleado' => $id, ':id_empresa' =>Yii::$app->user->identity->id_empresa])
				->all();
				// echo "<pre>existentes = ";print_r($existentes);
				$array_existentes = [];
				foreach($existentes AS $data_alertas){
					$array_existentes[] = $data_alertas->id_alerta;
				}

				$AlertaEmpleadoCalendarizacion = AlertaEmpleadoCalendarizacion::find()
					->Where('id_empleado=:id_empleado',[":id_empleado" => $id])
				->All();
				$array_data_calendarizacion = [];
				foreach($AlertaEmpleadoCalendarizacion AS $data){
					$array_data_calendarizacion[$data->id_alerta] = [
						'id_empleado' => $data->id_empleado,
						'mes' => $data->mes,
						'dia_mes' => $data->dia_mes,
						'dia' => $data->dia,
						'hora' => $data->hora,
					];
				}

				// echo "<pre>nuevos = ";print_r(Yii::$app->request->post('alertas'));
				// echo "<pre>array_existentes = ";print_r($array_existentes);
				// echo "<pre>nuevos = ";print_r(Yii::$app->request->post('alertas'));
				// echo "<pre>array_data_calendarizacion = ";print_r($array_data_calendarizacion);

				// Si se envio alertas en el formulario
				if(Yii::$app->request->post('alertas')){
					$array_borrar = array_diff($array_existentes, Yii::$app->request->post('alertas'));
					$array_crear = array_diff(Yii::$app->request->post('alertas'), $array_existentes);

				// echo "<pre>array_crear = ";print_r($array_crear);
				// echo "<pre>array_borrar = ";print_r($array_borrar);

					$count = count($array_crear ?? []);
					if($count>0){
						foreach ($array_crear AS $key_alerta => $value_alerta) {
							$model_alerta = new AlertaEmpleado();
							$model_alerta->id_alerta = $value_alerta;
							$model_alerta->id_empleado = $id;
							$model_alerta->usuario_id = Yii::$app->user->id;
							$model_alerta->fecha_creacion = date('Y-m-d H:i:s');
							$model_alerta->activate = $model->activate;
							if(!$model_alerta->save()){
								Yii::error("No se pudo asignar alerta al empleado: " . print_r($model_alerta->getErrors(), true), "error", "application.controller.EmpleadoController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'Error al asignar alerta al empleado'));
								exit;
							}

							if($array_data_calendarizacion[$value_alerta]){
								$model_alerta_calendarizacion = new AlertaEmpleadoCalendarizacion();
								$model_alerta_calendarizacion->id_alerta = $value_alerta;
								$model_alerta_calendarizacion->id_empleado = $array_data_calendarizacion[$value_alerta]["id_empleado"];
								$model_alerta_calendarizacion->mes = $array_data_calendarizacion[$value_alerta]["mes"]?$array_data_calendarizacion[$value_alerta]["mes"]:null;
								$model_alerta_calendarizacion->dia_mes = $array_data_calendarizacion[$value_alerta]["dia_mes"]?$array_data_calendarizacion[$value_alerta]["dia_mes"]:null;
								$model_alerta_calendarizacion->dia = $array_data_calendarizacion[$value_alerta]["dia"]?$array_data_calendarizacion[$value_alerta]["dia"]:null;
								$model_alerta_calendarizacion->hora = $array_data_calendarizacion[$value_alerta]["hora"]?$array_data_calendarizacion[$value_alerta]["hora"]:null;
								$model_alerta_calendarizacion->usuario_id = Yii::$app->user->id;
								$model_alerta_calendarizacion->fecha_creacion = date('Y-m-d H:i:s');
								$model_alerta_calendarizacion->activate = $model->activate;
								if(!$model_alerta_calendarizacion->save()){
									Yii::error("No se pudo asignar calendarizacion de la alerta al empleado: " . print_r($model_alerta_calendarizacion->getErrors(), true), "error", "application.controller.EmpleadoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al asignar calendarizacion de la alerta al empleado'));
									exit;
								}
							}
						}
					}

					$count = count($array_borrar ?? []);
					if($count>0){
						foreach ($array_borrar AS $key_alerta => $value_alerta) {
							AlertaEmpleadoCalendarizacion::deleteAll("id_empleado = $id AND id_alerta = $value_alerta");
							AlertaEmpleado::deleteAll("id_empleado = $id AND id_alerta = $value_alerta");
						}
					}

					// Crear log si no existe

					$count1 = count($array_crear ?? []);
					$count2 = count($array_borrar ?? []);
					if($count1 == 0 && $count2 == 0){
						if(Yii::$app->request->post('alertas')){
							foreach (Yii::$app->request->post('alertas') as $key_alerta => $value_alerta) {
								$AlertaEmpleadoLog = AlertaEmpleadoLog::find()
									->Where('id_alerta=:id_alerta AND id_empleado=:id_empleado',[":id_alerta" => $value_alerta, ":id_empleado" => $id])
								->All();
					// echo "<pre>AlertaEmpleadoLog = ";print_r($AlertaEmpleadoLog);
								if(!$AlertaEmpleadoLog){

									$AlertaEmpleado = AlertaEmpleado::find()
										->Where('id_alerta=:id_alerta AND id_empleado=:id_empleado AND activate=:activate',[":id_alerta" => $value_alerta, ":id_empleado" => $id, ":activate" => 1])
									->One();
					// echo "<pre>AlertaEmpleado = ";print_r($AlertaEmpleado);
									$model_alerta_log = new AlertaEmpleadoLog();
									$model_alerta_log->id_alerta = $value_alerta;
									$model_alerta_log->id_empleado = $id;
									$model_alerta_log->dml_type = 'INSERT';
									$model_alerta_log->dml_timestamp = $AlertaEmpleado->fecha_creacion;
									$model_alerta_log->dml_created_by = (string)$AlertaEmpleado->usuario_id;
									if(!$model_alerta_log->save()){
										Yii::error("No se pudo asignar crear log alerta al empleado: " . print_r($model_alerta_log->getErrors(), true), "error", "application.controller.EmpleadoController");
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => 'Error al crear el log alerta al empleado'));
										exit;
									}
								}
							}
						}
					}
				}else{
					// Se quito todas las alertas al empleado
					AlertaEmpleadoCalendarizacion::deleteAll("id_empleado = $id");
					AlertaEmpleado::deleteAll("id_empleado = $id");
				}

				if(Yii::$app->request->post('nameUser')){
					$usuario = Users::find()->where("id_usuario=:id_usuario", [":id_usuario" => Yii::$app->request->post('nameUser')])->One();
					if(!$usuario){
						$nameUser = strtoupper(((Yii::$app->params["PrefijoEmpresa"])?Yii::$app->params["PrefijoEmpresa"].'-':'').Yii::$app->request->post('nameUser'));
						$usuario = new Users();
						$usuarioEmpleado = new UsuarioEmpleado();
						$PerfilUsuario = new PerfilUsuario();
						$usuario->id_usuario = $nameUser;
						$password = md5(Yii::$app->request->post('passUser'));
					}else{
						$nameUser = strtoupper(Yii::$app->request->post('nameUser'));
						$usuarioEmpleado = UsuarioEmpleado::find()->where("id=:id", [":id" => $usuario->id])->One();
						$PerfilUsuario = PerfilUsuario::find()->where("id=:id", [":id" => $usuario->id])->One();

						if(Yii::$app->request->post('passUser') == $usuario->password)
							$password = Yii::$app->request->post('passUser');
						else
							$password = md5(Yii::$app->request->post('passUser'));
					}

					$usuario->password = $password;
					$usuario->usuario_id = Yii::$app->user->id;
					$usuario->fecha_creacion = date('Y-m-d H:i:s');
					$usuario->activate = Yii::$app->request->post('estado_usuario');
					$usuario->app = Yii::$app->request->post('usuario_app');

					if(!$usuario->save()){
						Yii::error("No se pudo crear usuario: " . print_r($usuario->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el usuario'));
						exit;
					}

					$usuarioEmpleado->id_empleado = $id;
					$usuarioEmpleado->id = $usuario->id;
					if(!$usuarioEmpleado->save()){
						Yii::error("No se pudo crear usuarioEmpleado: " . print_r($usuarioEmpleado->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el usuarioEmpleado'));
						exit;
					}

					$PerfilUsuario->id_perfil = Yii::$app->request->post('perfil');
					$PerfilUsuario->id = $usuario->id;
					if(!$PerfilUsuario->save()){
						Yii::error("No se pudo crear PerfilUsuario: " . print_r($PerfilUsuario->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el PerfilUsuario'));
						exit;
					}

					//Si se elije usuario solo para administremos se inactiva usuario App
					$estado =  Yii::$app->request->post('estado_usuario');
					if(Yii::$app->request->post('usuario_app') === 0 || Yii::$app->request->post('Empleado')['activate'] === 0)
						$estado = 0;

					$resp_importacion_api_firebase = $this->actualizar_user_firestore($model, $nameUser, Yii::$app->request->post('passUser'), $estado, $transaction, 'E');
				}

				// Se crea el empleado como activo
				if($model->is_funcionario){
					if(!$this->crearActivo($model, $transaction)){
						echo json_encode(array('success' => 0, 'msg' => 'Error al crear el empleado como activo'));
						$transaction->rollback();
						exit;
					}
				}else{
					ActivoEmpleado::updateAll(['activate' => 0], 'id_empleado = '.$model->id_empleado);
				}
			}

			$this->cachear();

            $transaction->commit();
            return $this->redirect(['view', 'id' => $model->id_empleado, 'passUser' => $passUserActual, 'resp_importacion_api_firebase' => $resp_importacion_api_firebase]);
        }

        // $Ciudad = Ciudad::find()
            // ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            // ->orderBy(['nombre' => SORT_ASC])
        // ->All();
        // $array_ciudad = [];
        // foreach ($Ciudad as $key => $value) {
			// $array_ciudad[$value->id_ciudad] = ucfirst(TRIM($value->departamento->pais->nombre)).' - '.ucfirst(TRIM($value->departamento->nombre)).' - '.ucfirst(TRIM($value->nombre));
		// }
		$Ciudad = Ciudad::find()
			->select([
				'ciudad.id_ciudad',
				'ciudad.nombre AS ciudad_nombre',
				'departamento.nombre AS departamento_nombre',
				'pais.nombre AS pais_nombre',
			])
			->innerJoin('departamento','departamento.id_departamento = ciudad.id_departamento AND departamento.activate = 1')
			->innerJoin('pais','pais.id_pais = departamento.id_pais AND pais.activate = 1')
			->where([
				'ciudad.activate' => 1,
				'ciudad.id_empresa' => Yii::$app->user->identity->id_empresa
			])
			->orderBy(['ciudad.nombre' => SORT_ASC])
			->asArray()
		->all();
		$array_ciudad = [];
		foreach ($Ciudad as $value) {
			$array_ciudad[$value['id_ciudad']] = ucfirst(TRIM($value['pais_nombre'])).' - '.ucfirst(TRIM($value['departamento_nombre'])).' - '.ucfirst(TRIM($value['ciudad_nombre']));
		}

        $genero = Genero::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_genero = [];
        foreach ($genero as $key => $value) {
            $array_genero[$value['attributes']['id_genero']] = $value['attributes']['nombre'];
        }

		$array_grupo_sanguineo = Yii::$app->params['grupo_sanguineo'];

        $estado_civil = EstadoCivil::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_estado_civil = [];
        foreach ($estado_civil as $key => $value) {
            $array_estado_civil[$value->id_estado_civil] = $value->nombre;
        }

        $nivel_educativo = NivelEducativo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_nivel_educativo = [];
        foreach ($nivel_educativo as $key => $value) {
            $array_nivel_educativo[$value->id_nivel_educativo] = $value->nombre;
        }

        $categoria_licencia = CategoriaLicencia::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_categoria_licencia = [];
        foreach ($categoria_licencia as $key => $value) {
            $array_categoria_licencia[$value['attributes']['id_categoria_licencia']] = $value['attributes']['nombre'];
        }      

        $grupo_trabajo = GrupoTrabajo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_grupo_trabajo = [];
        foreach ($grupo_trabajo as $key => $value) {
            $array_grupo_trabajo[$value['attributes']['id_grupo_trabajo']] = $value['attributes']['nombre'];
        }     

        $tipo_contrato = TipoContrato::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_contrato = [];
        foreach ($tipo_contrato as $key => $value) {
            $array_tipo_contrato[$value['attributes']['id_tipo_contrato']] = $value['attributes']['nombre'];
        }

        $Area = Area::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_area = [];
        foreach ($Area as $key => $value) {
			$array_area[$value['id_area']] = $value['nombre'];
		}

        //Se consultan cargos por empresa del usuario que el cual esta logeado
        $array_cargo_area = [];
        foreach ((new Consultas)->CargosEmpresa() as $key => $value) {
			$array_cargo_area[$value['id_area']][$value['id_cargo']] = $value['nombre'];
        }

        $NivelCargo = NivelCargo::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_nivel_cargo = [];
        foreach ($NivelCargo as $key => $value) {
            $array_nivel_cargo[$value->id_nivel_cargo] = $value->nombre;
        }

        $oficio = Oficio::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_oficio = [];
        foreach ($oficio as $key => $value) {
            $array_oficio[$value['attributes']['id_oficio']] = $value['attributes']['nombre'];
        }

        $cargo = EmpleadoCargo::find()
			->where("id_empleado=:id_empleado", [":id_empleado" => $id])
		->One();

        $oficio = EmpleadoOficio::find()
			->where("id_empleado=:id_empleado", [":id_empleado" => $id])
		->One();

        $TipoNomina = TipoNomina::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_tipo_nomina = [];
        foreach ($TipoNomina as $key => $value) {
            $array_tipo_nomina[$value->id_tipo_nomina] = $value->nombre;
        }

        $documento = Documento::find()
			->leftJoin('clase_documento','clase_documento.id_clase_documento = documento.id_clase_documento')
			->where("documento.activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ":id_empleado" => $id])
			->orderBy(['documento.nombre' => SORT_ASC])
		->All();
        $array_documento = [];
        foreach ($documento as $key => $value) {
            $array_documento[$value['attributes']['tipo']][] = [
                "id_documento" => $value['attributes']['id_documento'],
                "nombre" => $value['attributes']['nombre'],
				"documento" => $value->claseDocumento->nombre?$value->claseDocumento->nombre:$value['attributes']['descripcion'],
                "descripcion" => $value['attributes']['descripcion'],
                "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                "id_clase_documento" => $value['attributes']['id_clase_documento'],
            ];
        }

        $ClaseDocumento = ClaseDocumento::find()
			->where("activate=:activate AND uso=:uso", [':uso' => 1, ':activate' => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
        $array_clase_documento = [];
        foreach ($ClaseDocumento as $key => $value) {
			$value->pestana_formulario = ($value->pestana_formulario)?$value->pestana_formulario:1; // si no se ha asignado. se pone por defecto documentación
            $array_clase_documento[$value->pestana_formulario][$value->id_clase_documento] = $value->nombre;
        }

        $EstructuraArbolCC = Ubicacion::find()
            ->where("activate=:activate", [":activate" => 1])
        ->all();
        $lista_estructura_arbol_cc = [];
        foreach ($EstructuraArbolCC as $key => $value) {
            $lista_estructura_arbol_cc[$value['attributes']['id_ubicacion']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
        }

        $alerta = Alerta::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['descripcion' => SORT_ASC])
        ->All();
        $array_alerta = [];
        foreach ($alerta as $key => $value) {
            $array_alerta[$value['attributes']['id_alerta']] = $value['attributes']['descripcion']/*.' - '.$value['attributes']['tiempo_referencia']*/;
        }

        $AlertaEmpleado = AlertaEmpleado::find()
            ->innerJoin('alerta','alerta.id_alerta = alerta_empleado.id_alerta')
            ->where("alerta_empleado.activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
        ->All();
        $array_alerta_empleado = [];
        foreach ($AlertaEmpleado as $key => $value) {
            $array_alerta_empleado[$value['attributes']['id_alerta']] = $value['attributes']['id_empleado'];
        }
        $restriccion = Restriccion::find()
            ->where("activate=:activate AND uso=:uso", [":activate" => 1, ':uso' => 0])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_restriccion = [];
        foreach ($restriccion as $key => $value) {
            $array_restriccion[$value['attributes']['id_restriccion']] = $value['attributes']['nombre'].' - '.$value['attributes']['observacion'];
        }

        $restriccionEmpleado = EmpleadoRestriccion::find()
            ->innerJoin('restriccion','restriccion.id_restriccion = empleado_restriccion.id_restriccion')
            ->where("empleado_restriccion.activate=:activate AND id_empleado=:id_empleado AND uso=:uso", [":activate" => 1, ':id_empleado' => $id, ':uso' => 0])
        ->All();
        $array_restriccion_empleado = [];
        foreach ($restriccionEmpleado as $key => $value) {
            $array_restriccion_empleado[$value['attributes']['id_restriccion']] = $value['attributes']['id_empleado'];
        }

        $padrinos = Empleado::find()
            ->where("activate=:activate AND id_empleado!=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_padrinos = [];
        foreach ($padrinos as $key => $value) {
            $array_padrinos[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'].' - '.$value['attributes']['nro_identificacion'];
        }

        $ahijados = Empleado::find()
            ->where("activate=:activate AND id_padrino=:id_padrino", [":activate" => 1, ':id_padrino' => $id])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_ahijados = [];
        foreach ($ahijados as $key => $value) {
            $array_ahijados[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'].' - '.$value['attributes']['nro_identificacion'];
        }

        $actor_vial = ActorVial::find()
            ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
            ->orderBy(['nombre' => SORT_ASC])
        ->All();
        $array_actor_vial = [];
        foreach ($actor_vial as $key => $value) {
            $array_actor_vial[$value->id_actor_vial] = $value->nombre;
        }

        $TareaTeoricaCargoEmpleado = TareaTeoricaCargoEmpleado::find()
            ->where("activate=:activate AND id_empleado=:id_empleado", [":activate" => 1, ':id_empleado' => $id])
            ->orderBy(['fecha_creacion' => SORT_ASC])
        ->All();
        $array_tareas_asociadas_evaluadas = [];
        foreach ($TareaTeoricaCargoEmpleado as $key => $data) {
			$polivalencia = MatrizPolivalenciaEmpleado::find()
				->where("activate=:activate AND id_empleado=:id_empleado AND id_tarea_teorica=:id_tarea_teorica", [":activate" => 1, ':id_empleado' => $data->id_empleado, ':id_tarea_teorica' => $data->id_tarea_teorica])
				->orderBy(['fecha_creacion' => SORT_ASC])
			->One();

			$archivos_soporte = [];
			if($polivalencia->matrizPolivalenciaEmpleadoDocumentos){
				foreach($polivalencia->matrizPolivalenciaEmpleadoDocumentos AS $datarchivo){
					$archivos_soporte[] = [
						'id_matriz_polivalencia_empleado_documento' => $datarchivo->id_matriz_polivalencia_empleado_documento,
						'nombre' => $datarchivo->nombre,
						'extension' => strtolower(pathinfo($datarchivo->nombre, PATHINFO_EXTENSION)),
						'archivo' => $datarchivo->archivo
					];
				}
			}

            $array_tareas_asociadas_evaluadas[$data->id_tarea_teorica] = [
				'tarea' => TRIM($data->tareaTeorica->tareaTeorica->accion->nombre).' '.($data->tareaTeorica->tareaTeorica->id_parte?TRIM($data->tareaTeorica->tareaTeorica->parte->nombre):TRIM($data->tareaTeorica->tareaTeorica->complemento0->nombre)),
				'vlr_competencia' => $polivalencia->valor_competencia,
				'archivo' => $archivos_soporte,
			]; 
        }
		asort($array_tareas_asociadas_evaluadas, SORT_STRING | SORT_FLAG_CASE);
// echo "<pre>";print_r($array_tareas_asociadas_evaluadas);die;
        return $this->render('update', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar empleado',
            'array_tipo_documento' => Yii::$app->params['array_tipo_documento'],
            'array_genero' => $array_genero,
			'array_ciudad' => $array_ciudad,
			'array_grupo_sanguineo' => $array_grupo_sanguineo,
			'array_estado_civil' => $array_estado_civil,
			'array_nivel_educativo' => $array_nivel_educativo,
            'array_categoria_licencia' => $array_categoria_licencia,
            'array_grupo_trabajo' => $array_grupo_trabajo,
            'array_tipo_contrato' => $array_tipo_contrato,
            'array_area' => $array_area,
            'array_cargo_area' => $array_cargo_area,
            'array_nivel_cargo' => $array_nivel_cargo,
            'array_oficio' => $array_oficio,
			'array_tipo_nomina' => $array_tipo_nomina,			
            'array_documento' => $array_documento,
            'array_ahijados' => $array_ahijados,
			'array_clase_documento' => $array_clase_documento,
            'cargo' => $cargo['id_cargo'],
            'oficio' => $oficio['id_oficio'],
			'lista_estructura_arbol_cc' => $lista_estructura_arbol_cc,
            'array_alerta' => $array_alerta,
            'array_alerta_empleado' => $array_alerta_empleado,
            'array_restriccion' => $array_restriccion,
            'array_restriccion_empleado' => $array_restriccion_empleado,
            'array_padrinos' => $array_padrinos,
            'array_actor_vial' => $array_actor_vial,
            'perfiles' => (new Users)->perfilesUsuariosEmpresa($id),
            'model' => $model,
            'permisos' => $permisos,
            'array_atributos_clasificacion' => (new Consultas)->AtributosEmpleado($id, 1),
			'array_tareas_asociadas_evaluadas' => $array_tareas_asociadas_evaluadas,
        ]);
    }

    /**
     * Deletes an existing Empleado model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id_empleado
			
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
                'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
            ]);
        }

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'humano')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos || (!isset($permisos[4]))){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        //No se puede activar/inactivar el mismo usuario logeado
        if($id <> Yii::$app->user->id){
            $model = Empleado::findOne(['id_empleado' => $id, 'id_empresa' => Yii::$app->user->identity->id_empresa]);
            $model->activate = ($model->activate == '0')?'1':'0';
            if(!$model->update())
                echo "error al inactivar registro";
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Empleado model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id_empleado
     * @return Empleado the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Empleado::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionPdfhojavida(){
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

            $genero = Genero::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_genero = [];
            foreach ($genero as $key => $value) {
                $array_genero[$value['attributes']['id_genero']] = $value['attributes']['nombre'];
            }

            $categoria_licencia = CategoriaLicencia::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_categoria_licencia = [];
            foreach ($categoria_licencia as $key => $value) {
                $array_categoria_licencia[$value['attributes']['id_categoria_licencia']] = $value['attributes']['nombre'];
            }

            $grupo_trabajo = GrupoTrabajo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_grupo_trabajo = [];
            foreach ($grupo_trabajo as $key => $value) {
                $array_grupo_trabajo[$value['attributes']['id_grupo_trabajo']] = $value['attributes']['nombre'];
            }     

            $tipo_contrato = TipoContrato::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_tipo_contrato = [];
            foreach ($tipo_contrato as $key => $value) {
                $array_tipo_contrato[$value['attributes']['id_tipo_contrato']] = $value['attributes']['nombre'];
            } 

            $cargo = EmpleadoCargo::find()
				->innerJoinWith('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo')
				->where("id_empleado=:id_empleado", [":id_empleado" => Yii::$app->request->post('id_empleado')])
			->asArray()->all();


            $oficio = EmpleadoOficio::find()
				->innerJoinWith('oficio', 'oficio.id_oficio = empleado_oficio.id_oficio')
				->andWhere(['empleado_oficio.id_empleado' => Yii::$app->request->post('id_empleado')])
			->asArray()->all();
            // echo"<pre>-->";print_r(Yii::$app->request->post('id_empleado'));die;

			$array_tipo_nomina = Yii::$app->params['tipo_nomina'];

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
					->where("id_empleado=:id_empleado", [":id_empleado" => Yii::$app->request->post('id_empleado')])
					// ->andWhere(['NOT IN', 'tipo', 7])
					->andWhere(['=', 'activate', 1])
					->groupBy('nombre')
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
					
					// if(pathinfo($value['attributes']['nombre'], PATHINFO_EXTENSION) <> 'pdf'){
						// $array_documento[$value['attributes']['tipo']][] = [
							// "id_documento" => $value['attributes']['id_documento'],
							// "nombre" => $value['attributes']['nombre'],
							// "descripcion" => $value['attributes']['descripcion'],
							// "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
						// ];
					// }else{
						// $array_documento_pdf[$value['attributes']['tipo']][] = [
							// "id_documento" => $value['attributes']['id_documento'],
							// "nombre" => $value['attributes']['nombre'],
							// "descripcion" => $value['attributes']['descripcion'],
							// "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
						// ];			
					// }
				}
			}

			$activo = Activo::findOne(['id_empleado' => Yii::$app->request->post('id_empleado')]);
			if($activo){
				$manto_externo = Documento::find()
					->innerJoin('manto_externo', 'documento.id_manto_externo = manto_externo.id_manto_externo')
					->andWhere(['manto_externo.id_activo' => $activo->id_activo])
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
			}

            $data =  $this->findModel(Yii::$app->request->post('id_empleado'));
			$array_data = [];
			if(in_array(4, $modo_descarga)){
				if($activo){
					$documentos_soporte = Documento::find()
						->innerJoin('tarea', 'tarea.id_orden_trabajo = documento.id_orden AND tarea.id_activo = '.$activo->id_activo)
						->where("(tipo<>:tipo OR tipo IS NULL) AND documento.activate=:activate", [":activate" => 1, "tipo" => 20 ])
					->All();
					
					foreach ($documentos_soporte as $key => $value) {
						$array_data[$value['id_orden']][$value['id_documento']] = $value['nombre'];
					}

					$documentos_soporte = Documento::find()
						->innerJoin('tarea', 'tarea.id_tarea = documento.id_tarea AND tarea.id_activo = '.$activo->id_activo)
						->where("documento.activate=:activate", [":activate" => 1])
					->All();
					foreach ($documentos_soporte as $key => $value) {
						$array_data[$value->tarea->id_orden_trabajo][$value['id_documento']] = $value['nombre'];
					}
				}

				$tareas_realizadas_activo = (new Consultas)->tareas_realizadas_activo($activo?$activo->id_activo:-1);
			}

			if(in_array(5, $modo_descarga)){
				$array_incidente_accidente = [];
			}

            $mpdf=new mPDF();
            $mpdf->keep_table_proportions = false;
            $mpdf->SetDefaultFontSize(8);
            $mpdf->WriteHTML($this->renderPartial('formato_hojavida', [
                'array_genero' => $array_genero,
                'array_categoria_licencia' => $array_categoria_licencia,
                'array_grupo_trabajo' => $array_grupo_trabajo,
                'array_tipo_contrato' => $array_tipo_contrato,
                'cargo' => $cargo[0]['cargo']['nombre'],
                'oficio' => $oficio[0]['oficio']['nombre'],
                'array_documento' => $array_documento,
                'array_documento_soporte' => $array_data,
                'array_manto_externo' => $manto_externo,
                'array_incidente_accidente' => $array_incidente_accidente, // (new AccidentesIncidentes)->lista_InciAcci('empleado', Yii::$app->request->post('id_empleado')),
                'model' => $data,
				'tareas' => $tareas_realizadas_activo,
            ]));
 
			$name_file =  Yii::$app->user->identity->id_usuario.'_hoja_vida_empleado_temp.pdf';
			$mpdf->Output($name_file, 'F');

            // https://reviblog.net/2016/04/18/como-crear-un-archivo-zip-y-forzar-su-descarga-en-php/
            // Creamos un instancia de la clase ZipArchive
            $nombre_zip = date('Y-m-d').'-Hoja de vida '.strtoupper(trim($data['nombre']).' '.trim($data['apellido'])).".zip";
            $zip = new ZipArchive();
            // Creamos y abrimos un archivo zip temporal
            $zip->open($nombre_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            // // Añadimos un directorio
            // $dir = 'miDirectorio';
            // $zip->addEmptyDir($dir);
            // Añadimos un archivo en la raiz del zip.
            $zip->addFile(realpath(dirname(__FILE__) . '/../web/'.$name_file), date('Y-m-d').'-Hoja de vida '.trim($data['nombre']).' '.trim($data['apellido']).'.pdf');

			foreach($array_documento_pdf AS $tipo => $data_pdf){				
				foreach($data_pdf AS $tipo => $arch){
                    if(file_exists((dirname(__FILE__)).'/../web/uploads/empleados/'.$arch['nombre'])){
                        $file = realpath(dirname(__FILE__).'/../web/uploads/empleados/'.$arch['nombre']);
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
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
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

    public function actionRevisarexistentes(){
        try {
            if(Yii::$app->request->post('identificacion')){
                $model = Empleado::findOne(['nro_identificacion' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
                if($model){
                    return 1;
                }
                return 0;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }  
    }

    public function actionRevisarcodigoexistentes(){
        try {
            // Creación
            if(Yii::$app->request->post('codigo') && empty(Yii::$app->request->post('edicion'))){
                $model = Empleado::find()
                    ->where("codigo=:codigo AND id_empresa=:id_empresa", [":codigo" =>  Yii::$app->request->post('codigo'), 'id_empresa' => Yii::$app->user->identity->id_empresa])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }

            // Edicion
            if(Yii::$app->request->post('edicion')){
                $model = Empleado::find()
                    ->where("codigo=:codigo AND id_empresa=:id_empresa AND id_empleado<>:id_empleado", [":codigo" =>  Yii::$app->request->post('codigo'), ":id_empresa" => Yii::$app->user->identity->id_empresa, ':id_empleado' => Yii::$app->request->post('edicion')])
                ->One();
                if($model){
                    return 1;
                }
                return 0;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }  
    }

    public function actionRevisarusuariosexistentes(){
        if(Yii::$app->request->post('nameUser')){
            // $model = User::findByUsername(TRIM(Yii::$app->request->post('nameUser')));
            $model = Users::findOne(['id_usuario' => ((Yii::$app->params["PrefijoEmpresa"])?Yii::$app->params["PrefijoEmpresa"].'-':'').TRIM(Yii::$app->request->post('nameUser'))]);
            // echo "<pre>";print_r($model);exit();
            if($model){
                return 1;
            }
            return 0;
        }
    }

	private function cachear(){
        try {
			// Se setea variable cache empleados para el formulario de planeación
			$array_general_empleado = [];
			foreach ((new Consultas)->Empleadoscargo() as $key => $value) {
				$array_general_empleado[$value['cargo']][$value['id_empleado']] = $value['nombre_empleado'];
			}
			Yii::$app->cache->set('Informaciongeneralempleados'.Yii::$app->request->baseUrl, $array_general_empleado, 172800);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }  
	} 

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);

		// Eliminar los diacríticos (acentos)
		$string = preg_replace('/\pM/u', '', $string);

        return $string;
    }

    private function actualizar_user_firestore($model, $username, $password, $estado, &$transaction, $accion){
		try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);

			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
				->createFirestore();

			// Se obtiene el id de la empresa asignado en firestore
			$collectionReference = $firestore->collection('empresas');
			$snapshot = $collectionReference->documents();
			foreach ($snapshot as $value) {
				if($value->existencia('id_administremos') && $value->existencia('id_administremos') == Yii::$app->user->identity->id_empresa)
					$id_empresa = $value->get('id_empresa');
				if($value->existencia('id_administremos') == '0' && $value->existencia('id_administremos') === Yii::$app->user->identity->id_empresa)
					$id_empresa = '0';
			}

			$collection = $firestore->collection('users');
			if($estado == 1){
				// Se obtiene la contraseña actual del usuario en firestore si existe
				$usuario = $collection->document($model->nro_identificacion);
				$existe = $usuario->document_exists($model->nro_identificacion);// Verificar si documento existe
				// echo "=>".$existe;die;echo "<pre>=>aca";print_r($r);die;
				if($existe){
					$snapshot = $usuario->snapshot();//echo"<pre>";print_r($snapshot);exit("-->".$model->nro_identificacion);
					if(isset($snapshot['password']) && $snapshot['password']){
						$contrasena = $password;
						if(md5($snapshot['password']) == $password){
							$contrasena = $snapshot['password'];
						}
					}else{
						$contrasena = $password;
					}
					$usuario->set([
						'id' => (string)$model->id_empleado,
						'id_empresa' => $id_empresa,
						'name' => strtoupper(trim($model->nombre).' '.trim($model->apellido)),
						'password' => trim($contrasena),
						'username' => trim($username),
						// 'ref' => "projects/sigmansas-7109c/databases/(default)/documents/empresas/empresa1",
					], true);
				}else{
					$contrasena = $password;
					$usuario->set([
						'empresa' => 'empresas/empresa'.$id_empresa,
						'id' => (string)$model->id_empleado,
						'id_empresa' => $id_empresa,
						'name' => strtoupper(trim($model->nombre).' '.trim($model->apellido)),
						'password' => trim($contrasena),
						'username' => trim($username),
					], false);
				}
			}else{
				// Se obtiene la contraseña actual del usuario en firestore si existe
				$usuario = $collection->document($model->nro_identificacion);
				$existe = $usuario->document_exists($model->nro_identificacion);// Verificar si documento existe
				if($existe){
					$usuario = $collection->document($model->nro_identificacion);
					$usuario->set([
						'id' => null,
						'id_empresa' => null,
						'username' => null,
					], true);
				}
				// $usuario = $collection->document($model->nro_identificacion)->delete();
			}

			return json_encode(array('success' => 1, 'msg' => 'Se actualizó correctamente la información del empleado en la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo actualizar la información del empleado en la versión móvil'));exit;
		}
    }

    public function actionImportarinfo(){
        try {
            date_default_timezone_set('America/Bogota');
			$respuesta = $this->verificarAcceso();
			if($respuesta == 1){
				Yii::$app->user->logout();
				return $this->redirect(["site/login"]);
			}

			//Se consulta id_modulo porque esta en otro controlador
			foreach (Yii::$app->user->identity->menu as $key => $value) {
				if($value['url'] == 'humano')
					$id_modulo = $key;
			}

			$permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
			if(!$permisos || !isset($permisos[2])){
				return json_encode(array('success' => 0, 'msg' => '<label>No tiene permiso para crear empleados</label>'));
			}

			$array_errores_archivo = [];
			if(Yii::$app->request->post('identificacion')) {
				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.EmpleadoController");
						$array_error_empleados['success'] = $resp->success;
						$array_error_empleados['msg'] = '<label>'.$resp->msg.'</label>';
						return json_encode($array_error_empleados);
						exit();
					}

					$transaction = Yii::$app->db->beginTransaction();

					if(TRIM(Yii::$app->request->post('identificacion')) != '%' && Empleado::findOne(['nro_identificacion' => Yii::$app->request->post('identificacion')])){
						return json_encode(array('success' => 0, 'msg' => '<label>El empleado con número de identificación <em class = "text-danger"><u>'. Yii::$app->request->post('identificacion').'</u></em> ya existe.</label>'));
						exit;
					}

					$parametros = "
						<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
						<p_doc>".TRIM(Yii::$app->request->post('identificacion'))."</p_doc>
					";
					// die("<pre>".$parametros);

					$objetos = new SuministrosController(null, null);
					$f = $objetos->consultaSIESA($parametros, 'EMPLEADOS');

					// echo "<pre>result = ";print_r($f); die;

					$resp = json_decode(json_encode((array) simplexml_load_string($f->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
					// echo "<pre>resp = ";print_r($resp); // die;

					if($resp[0]){
						// echo "<pre>varios = ";print_r($resp); die;
						$id_genero = 3;
						if($resp['genero'] == 0)
							$id_genero = 1;
						if($resp['genero'] == 1)
							$id_genero = 1;

						foreach($resp AS $data){
							// echo "<pre>data = ";print_r($data); die;

							switch(TRIM($data['f200_id_tipo_ident'])){
								case 'C':
									$data['f200_id_tipo_ident'] = 0;
								// break;
								// case 'CE':
									// $data['f200_id_tipo_ident'] = 1;
								// break;
								// case 'NIT':
									// $data['f200_id_tipo_ident'] = 1;
								// break;
							}

							$id_tipo_nomina = TipoNomina::findOne(['codigo' => TRIM($data['codigo_nomina'])])->id_tipo_nomina;
							$id_ubicacion = Ubicacion::findOne(['codigo' => TRIM($data['ccosto'])])->id_ubicacion;
							$id_nivel_educativo = NivelEducativo::findOne(['codigo' => TRIM($data['c0540_id_nivel_educativo'])])->id_nivel_educativo;
							$id_ciudad_expedicion = Ciudad::find()
								->select('id_ciudad')
								->innerJoin('departamento', 'departamento.id_departamento = ciudad.id_departamento')
								->innerJoin('pais', 'pais.id_pais = departamento.id_pais')
								->Where(
									'pais.codigo=:pais_codigo AND
									departamento.codigo=:departamento_codigo AND 
									ciudad.codigo=:ciudad_codigo
									', 
									[
										':pais_codigo' => TRIM($data['c0540_id_pais_exp_identif']),
										':departamento_codigo' => TRIM($data['c0540_id_depto_exp_identif']),
										':ciudad_codigo' => TRIM($data['c0540_id_depto_exp_identif']).TRIM($data['c0540_id_ciudad_exp_identif'])
									]
								)
							->One();
							$id_ciudad_expedicion  = $id_ciudad_expedicion->id_ciudad;

							$id_ciudad_nacimiento = Ciudad::find()
								->select('id_ciudad')
								->innerJoin('departamento', 'departamento.id_departamento = ciudad.id_departamento')
								->innerJoin('pais', 'pais.id_pais = departamento.id_pais')
								->Where(
									'pais.codigo=:pais_codigo AND
									departamento.codigo=:departamento_codigo AND 
									ciudad.codigo=:ciudad_codigo
									', 
									[
										':pais_codigo' => TRIM($data['c0540_id_pais_nacimiento']),
										':departamento_codigo' => TRIM($data['c0540_id_depto_nacimiento']),
										':ciudad_codigo' => TRIM($data['c0540_id_depto_nacimiento']).TRIM($data['c0540_id_ciudad_nacimiento'])
									]
								)
							->One();
							$id_ciudad_nacimiento  = $id_ciudad_nacimiento->id_ciudad;

							$id_estado_civil = EstadoCivil::findOne(['codigo' => TRIM($data['c0540_ind_estado_civil'])])->id_estado_civil;

							$valido = 1;
							if(TRIM($data['codigo_nomina']) && !$id_tipo_nomina){
								$array_errores_archivo[] = 'El tipo de nómina de código <em class = "text-danger"><u>'.TRIM($data['codigo_nomina']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($data['ccosto']) && !$id_ubicacion){
								$array_errores_archivo[] = 'El centro costo de código <em class = "text-danger"><u>'.TRIM($data['ccosto']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($data['c0540_id_nivel_educativo']) && !$id_nivel_educativo){
								$array_errores_archivo[] = 'El nivel educativo de código <em class = "text-danger"><u>'.TRIM($data['c0540_id_nivel_educativo']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($data['c0540_id_ciudad_exp_identif']) && !$id_ciudad_expedicion){
								$array_errores_archivo[] = 'La ciudad de expedicion <em class = "text-danger"><u>'.TRIM($data['c0540_id_ciudad_exp_identif']).'</u></em> no existe en administremos.';
								$valido = 0;
							}
							
							if(TRIM($data['c0540_id_ciudad_nacimiento']) && !$id_ciudad_nacimiento){
								$array_errores_archivo[] = 'La ciudad de nacimiento <em class = "text-danger"><u>'.TRIM($data['c0540_id_ciudad_nacimiento']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($data['c0540_ind_estado_civil']) && !$id_estado_civil){
								$valido = 0;
								$array_errores_archivo[] = 'El estado civil <em class = "text-danger"><u>'.TRIM($data['c0540_ind_estado_civil']).'</u></em> no existe en administremos.';
							}

							if(TRIM($data['cargo'])){
								$id_cargo = Cargo::findOne(['codigo' => TRIM($data['cargo'])])->id_cargo;
								if(!$id_cargo){
									$array_errores_archivo[] = 'El cargo de código <em class = "text-danger"><u>'.TRIM($data['cargo']).'</u></em> no existe en administremos.';
									$valido = 0;
								}
							}else{
								$valido = 0;
								$array_errores_archivo[] = 'En el empleado <em class = "text-danger"><u>'.TRIM($data['f200_nit']).'</u></em> no existe cargo.';
							}

							if($valido == 1){
								if(is_array($data['f200_apellido2'])){
									echo "is_array";
									if(count($data['f200_apellido2'] ?? []) > 0){
										$f200_apellido2 = TRIM(utf8_decode($data['f200_apellido2']));
									}else{
										$f200_apellido2 = null;
									}
								}else{
									echo "not_array";
									$f200_apellido2 = TRIM(utf8_decode($data['f200_apellido2']));
								}
								$f200_apellido = utf8_decode(TRIM($data['f200_apellido1'])).' '.$f200_apellido2;

								$f015_telefono = '000000000';
								if(is_array($data['f015_telefono'])){
									if(count($data['f015_telefono'] ?? []) > 0){
										if(strlen($data['f015_telefono']) == 9){
											$f015_telefono = TRIM(utf8_decode($data['f015_telefono']));
										}else{
											if(strlen($data['f015_telefono'])<9){
												$f015_telefono = $data['f015_telefono'];
											}else{
												$f015_telefono = '0';
											}
										}
									}else{
										$f015_telefono = '000000000';
									}
								}else{
									if(strlen($data['f015_telefono'])==9){
										$f015_telefono = TRIM(utf8_decode($data['f015_telefono']));
									}else{
										if(strlen($data['f015_telefono'])<9){
											$f015_telefono = $data['f015_telefono'];
										}else{
											$f015_telefono = '000000000';
										}
									}
								}

								$f015_celular = '0000000000';
								if(isset($data['f015_celular'])){
									if(!$data['f015_celular'] || $data['f015_celular'] == null){
										if(is_array($data['f015_celular'])){
											if(count($data['f015_celular'] ?? []) > 0){
												$f015_celular = TRIM(utf8_decode($data['f015_celular']));
											}else{
												$f015_celular = '0000000000';
											}
										}else{
											if(strlen($data['f015_celular'])==10){
												$f015_celular= TRIM(utf8_decode($data['f015_celular']));
											}else{
												if(strlen($data['f015_celular'])<10){
													$f015_celular = str_pad(utf8_decode($data['f015_celular']), 10, "0", STR_PAD_RIGHT);
												}else{
													$f015_celular = substr(utf8_decode($data['f015_celular']), "0", 10);
												}
											}
										}
									}
								}

								if(is_array($data['direccion'])){
									if(count($data['direccion'] ?? []) > 0){
										$direccion = TRIM(utf8_decode($data['direccion']));
									}else{
										$direccion=null;
									}
								}else{
									if(strlen($data['direccion'])==10){
										$direccion= TRIM(utf8_decode($data['direccion']));
									}else{
										$direccion= substr(utf8_decode($data['direccion']), 0, 100);
									}
								}

								if(is_array($data['f015_email'])){
									if(count($data['f015_email'] ?? []) > 0){
										$f015_email = TRIM(utf8_decode($data['f015_email']));
									}else{
										$f015_email = null;
									}
								}else{
									$f015_email = TRIM(utf8_decode($data['f015_email']));
								}

								$empleado = new Empleado();
								$empleado->tipo_identificacion = TRIM($data['f200_id_tipo_ident']);	
								$empleado->nro_identificacion = TRIM($data['f200_nit']);
								$empleado->codigo = TRIM($data['f200_nit']);
								$empleado->nombre = TRIM($data['f200_nombres']);
								$empleado->apellido = $f200_apellido ;
								$empleado->fecha_nacimiento = str_replace('T', ' ', substr(TRIM($data['f200_fecha_nacimiento']), 0 , 19));
								$empleado->fecha_ingreso = str_replace('T', ' ', substr(TRIM($data['c0540_fecha_ingreso']), 0 , 19));
								$empleado->fecha_expedicion = str_replace('T', ' ', substr(TRIM($data['c0540_fecha_exp_identif']), 0 , 19));
								$empleado->id_ciudad_expedicion = $id_ciudad_expedicion;
								$empleado->id_ciudad_nacimiento = $id_ciudad_nacimiento;
								$empleado->id_nivel_educativo = $id_nivel_educativo;
								$empleado->valor_sueldo_basico_actual = TRIM($data['c0550_salario']);
								$empleado->celular = $f015_celular;
								$empleado->telefono = $f015_telefono;
								$empleado->direccion = $direccion;
								$empleado->correo_electronico = $f015_email;
								$empleado->id_ubicacion = $id_ubicacion;
								$empleado->id_tipo_nomina = $id_tipo_nomina;
								$empleado->fecha_creacion = str_replace('T', ' ', substr(TRIM($data['fecha_creacion']), 0 , 19));;
								$empleado->activate = TRIM($data['estado']);
								$empleado->id_genero = $id_genero;
								$empleado->id_grupo_trabajo = 1; // por defecto porque ese dato no existe en la integracion
								$empleado->is_funcionario = 0; // por defecto porque ese dato no existe en la integracion
								$empleado->id_grupo_sanguineo = null;
								$empleado->id_estado_civil = $id_estado_civil;
								$empleado->id_empresa = Yii::$app->user->identity->id_empresa;
								$empleado->usuario_id = Yii::$app->user->id;
								if(!$empleado->save()){
									Yii::error("No se pudo guardar el empleado: " . print_r($empleado->getErrors(), true), "error", "application.controller.EmpleadoController");
									$transaction->rollback();
									foreach($empleado->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0];
									}
								}

								$model_cargo = new EmpleadoCargo();
								$model_cargo->id_cargo = $id_cargo;
								$model_cargo->id_empleado = $empleado->id_empleado;
								if(!$model_cargo->save()){
									Yii::error("No se pudo guardar el cargo: " . print_r($model_cargo->getErrors(), true), "error", "application.controller.EmpleadoController");
									$transaction->rollback();
									foreach($model_cargo->getErrors() AS $data_errores){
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
										'msg' => '<label>El empleado con número de identificación <em><u>'.TRIM($data['f200_nit']).'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}
					}else{
						if($resp){
							$id_genero = 3;
							if($resp['genero'] == 0)
								$id_genero = 1;
							if($resp['genero'] == 1)
								$id_genero = 1;

							switch(TRIM($resp['f200_id_tipo_ident'])){
								case 'C':
									$resp['f200_id_tipo_ident'] = 0;
								// break;
								// case 'CE':
									// $data['f200_id_tipo_ident'] = 1;
								// break;
								// case 'NIT':
									// $data['f200_id_tipo_ident'] = 1;
								// break;
							}

							$id_tipo_nomina = TipoNomina::findOne(['codigo' => TRIM($resp['codigo_nomina'])])->id_tipo_nomina;
							$id_ubicacion = Ubicacion::findOne(['codigo' => TRIM($resp['ccosto'])])->id_ubicacion;
							$id_nivel_educativo = NivelEducativo::findOne(['codigo' => TRIM($resp['c0540_id_nivel_educativo'])])->id_nivel_educativo;
							$id_ciudad_expedicion = Ciudad::find()
								->select('id_ciudad')
								->innerJoin('departamento', 'departamento.id_departamento = ciudad.id_departamento')
								->innerJoin('pais', 'pais.id_pais = departamento.id_pais')
								->Where(
									'pais.codigo=:pais_codigo AND
									departamento.codigo=:departamento_codigo AND 
									ciudad.codigo=:ciudad_codigo
									',
									[
										':pais_codigo' => TRIM($resp['c0540_id_pais_exp_identif']),
										':departamento_codigo' => TRIM($resp['c0540_id_depto_exp_identif']),
										':ciudad_codigo' => TRIM($resp['c0540_id_depto_exp_identif']).TRIM($resp['c0540_id_ciudad_exp_identif'])
									]
								)
							->One();
							$id_ciudad_expedicion  = $id_ciudad_expedicion->id_ciudad;

							$id_ciudad_nacimiento = Ciudad::find()
								->select('id_ciudad')
								->innerJoin('departamento', 'departamento.id_departamento = ciudad.id_departamento')
								->innerJoin('pais', 'pais.id_pais = departamento.id_pais')
								->Where(
									'pais.codigo=:pais_codigo AND
									departamento.codigo=:departamento_codigo AND 
									ciudad.codigo=:ciudad_codigo
									', 
									[
										':pais_codigo' => TRIM($resp['c0540_id_pais_nacimiento']),
										':departamento_codigo' => TRIM($resp['c0540_id_depto_nacimiento']),
										':ciudad_codigo' => TRIM($resp['c0540_id_depto_nacimiento']).TRIM($resp['c0540_id_ciudad_nacimiento'])
									]
								)
							->One();
							$id_ciudad_nacimiento  = $id_ciudad_nacimiento->id_ciudad;

							$id_estado_civil = EstadoCivil::findOne(['codigo' => TRIM($resp['c0540_ind_estado_civil'])])->id_estado_civil;

							$valido = 1;
							if(TRIM($resp['codigo_nomina']) && !$id_tipo_nomina){
								$array_errores_archivo[] = 'El tipo de nómina de código <em class = "text-danger"><u>'.TRIM($resp['codigo_nomina']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($resp['ccosto']) && !$id_ubicacion){
								$array_errores_archivo[] = 'El centro costo de código <em class = "text-danger"><u>'.TRIM($resp['ccosto']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($resp['c0540_id_nivel_educativo']) && !$id_nivel_educativo){
								$array_errores_archivo[] = 'El nivel educativo de código <em class = "text-danger"><u>'.TRIM($resp['c0540_id_nivel_educativo']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($resp['c0540_id_ciudad_exp_identif']) && !$id_ciudad_expedicion){
								$array_errores_archivo[] = 'La ciudad de expedicion <em class = "text-danger"><u>'.TRIM($resp['c0540_id_ciudad_exp_identif']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($resp['c0540_id_ciudad_nacimiento']) && !$id_ciudad_nacimiento){
								$array_errores_archivo[] = 'La ciudad de nacimiento <em class = "text-danger"><u>'.TRIM($resp['c0540_id_ciudad_nacimiento']).'</u></em> no existe en administremos.';
								$valido = 0;
							}

							if(TRIM($resp['c0540_ind_estado_civil']) && !$id_estado_civil){
								$valido = 0;
								$array_errores_archivo[] = 'El estado civil <em class = "text-danger"><u>'.TRIM($data['c0540_ind_estado_civil']).'</u></em> no existe en administremos.';
							}

							if(TRIM($resp['cargo'])){
								$id_cargo = Cargo::findOne(['codigo' => TRIM($resp['cargo'])])->id_cargo;
								if(!$id_cargo){
									$array_errores_archivo[] = 'El cargo de código <em class = "text-danger"><u>'.TRIM($resp['cargo']).'</u></em> no existe en administremos.';
									$valido = 0;
								}
							}else{
								$valido = 0;
								$array_errores_archivo[] = 'En el empleado <em class = "text-danger"><u>'.TRIM($resp['f200_nit']).'</u></em> no existe cargo.';
							}

							if($valido == 1){
								$empleado = new Empleado();
								$empleado->tipo_identificacion = TRIM($resp['f200_id_tipo_ident']);	
								$empleado->nro_identificacion = TRIM($resp['f200_nit']);
								$empleado->codigo = TRIM($resp['f200_nit']);
								$empleado->nombre = TRIM($resp['f200_nombres']);
								$empleado->apellido = TRIM($resp['f200_apellido1']).' '.TRIM($resp['f200_apellido2']);
								$empleado->fecha_nacimiento = str_replace('T', ' ', substr(TRIM($resp['f200_fecha_nacimiento']), 0 , 19));
								$empleado->fecha_ingreso = str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_ingreso']), 0 , 19));
								$empleado->fecha_expedicion = str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_exp_identif']), 0 , 19));
								$empleado->id_ciudad_expedicion = $id_ciudad_expedicion;
								$empleado->id_ciudad_nacimiento = $id_ciudad_nacimiento;
								$empleado->id_nivel_educativo = $id_nivel_educativo;
								$empleado->valor_sueldo_basico_actual = TRIM($resp['c0550_salario']);
								$empleado->celular = TRIM($resp['f015_celular']);

								if($resp['f015_telefono'][0])
									$empleado->telefono = TRIM($resp['f015_telefono'][0]);

								$empleado->direccion = TRIM($resp['direccion']);
								$empleado->correo_electronico = TRIM($resp['f015_email']);
								$empleado->id_ubicacion = $id_ubicacion;
								$empleado->id_tipo_nomina = $id_tipo_nomina;
								$empleado->fecha_creacion = str_replace('T', ' ', substr(TRIM($resp['fecha_creacion']), 0 , 19));;
								$empleado->activate = 1;
								$empleado->id_genero = $id_genero;
								$empleado->id_grupo_trabajo = 1; // por defecto porque ese dato no existe en la integracion
								$empleado->is_funcionario = 0; // por defecto porque ese dato no existe en la integracion
								$empleado->id_grupo_sanguineo = null;
								$empleado->id_estado_civil = $id_estado_civil;
								$empleado->id_empresa = Yii::$app->user->identity->id_empresa;
								$empleado->usuario_id = Yii::$app->user->id;
								if(!$empleado->save()){
									Yii::error("No se pudo guardar el empleado: " . print_r($empleado->getErrors(), true), "error", "application.controller.EmpleadoController");
									$transaction->rollback();
									foreach($empleado->getErrors() AS $data_errores){
										$array_errores_archivo[] = $data_errores[0];
									}
								}

								$model_cargo = new EmpleadoCargo();
								$model_cargo->id_cargo = $id_cargo;
								$model_cargo->id_empleado = $empleado->id_empleado;
								if(!$model_cargo->save()){
									Yii::error("No se pudo guardar el cargo: " . print_r($model_cargo->getErrors(), true), "error", "application.controller.EmpleadoController");
									$transaction->rollback();
									foreach($model_cargo->getErrors() AS $data_errores){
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
										'msg' => '<label>El empleado con número de identificación <em><u>'. Yii::$app->request->post('identificacion').'</u></em> no se pudo importar.'.$errores .'</label>',
									)
								);
							}
						}else{
							return json_encode(array('success' => 0, 'msg' => '<label>El empleado con número de identificación <em class = "text-danger"><u>'. Yii::$app->request->post('identificacion').'</u></em> no fue encontrado.</label>'));
							exit;
						}
					}

					$transaction->commit();
					if(TRIM(Yii::$app->request->post('codigo_cargo')) == '%'){
						return json_encode(array('success' => 1, 'msg' => '<label>Los empleado fueron importados correctamente.</label>'));
					}else{
						return json_encode(array('success' => 1, 'msg' => '<label>El empleado con número de identificación <em><u>'. Yii::$app->request->post('identificacion').'</u></em> fue importado correctamente.</label>'));
					}
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Conexión no habilitada</label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió número identificación para importar empleado</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }
	}

	private function crearActivo($model, $transaction){
        try {
// echo "<pre>";echo '<br/>model : ';print_r($model);die;
// $existe_activo = ActivoEmpleado::findOne(['id_empleado' => $model->id_empleado]);
// echo "<pre>";echo '<br/>existe_activo : ';print_r($existe_activo);die;
			if(!ActivoEmpleado::findOne(['id_empleado' => $model->id_empleado])){
				$activo = new ActivoEmpleado();
				$activo->id_empleado = $model->id_empleado;
				$activo->codigo = (string)$model->nro_identificacion;
				$activo->codigo_alterno = $model->codigo;
				$activo->nombre = TRIM($model->nombre).' '.TRIM($model->apellido);
				$activo->Serie_VIN = 'NA';
				$activo->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
				$activo->usuario_id = Yii::$app->user->id;
				$activo->fecha_creacion = date('Y-m-d H:i:s');
				$activo->fecha_inicio_operacion = $model->fecha_ingreso;
				$activo->activate = 1;
				$activo->id_tipo_activo = 0;
				$activo->id_ubicacion = $model->id_ubicacion;
				$activo->rotacion = 0;
				if(!$activo->save()){
					Yii::error("No se pudo crear el empleado como activo: " . print_r($activo->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					return false;
				}

				$model_variablecontrol = new VariableControlActivo();
				$model_variablecontrol->id_variable_control = Yii::$app->params['id_variable_dias_transcurridos'];
				$model_variablecontrol->id_activo = $activo->id_activo;
				$model_variablecontrol->codigo = $activo->codigo;
				$model_variablecontrol->valor_variable = 1;
				$model_variablecontrol->num_variable = 1;
				$model_variablecontrol->valor_max_diario = 1;
				$model_variablecontrol->ied_estimado_diario = 1;
				$model_variablecontrol->usuario_id = Yii::$app->user->id;
				$model_variablecontrol->fecha_creacion = date('Y-m-d H:i:s');
				$model_variablecontrol->activate = 1;
				if(!$model_variablecontrol->save()){
					Yii::error("No se pudo guardar VariableControlActivo1: " . print_r($model_variablecontrol->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					return false;
				}

				$id_fuente = 'SYSCA';
				$ValorVariableActivo = new ValorVariableActivo();
				$ValorVariableActivo->id_variable_control = (string)Yii::$app->params['id_variable_dias_transcurridos'];
				$ValorVariableActivo->valor_variable = 1;
				$ValorVariableActivo->usuario_id = Yii::$app->user->id;
				$ValorVariableActivo->fecha_creacion = date('Y-m-d H:i:s');
				$ValorVariableActivo->activate = 1;
				$ValorVariableActivo->id_activo = (string)$activo->id_activo;
				$ValorVariableActivo->fecha_lectura = $model->fecha_ingreso;
				$ValorVariableActivo->fuente_actualizacion = $id_fuente;
				if(!$ValorVariableActivo->save()){
					Yii::error("No se pudo guardar valor variable en  ValorVariableActivo: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.EmpleadoController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
				}

				return true;
			}else{
				ActivoEmpleado::updateAll(
					[
						'codigo' => (string)$model->nro_identificacion,
						'codigo_alterno' => $model->codigo,
						'nombre' => TRIM($model->nombre).' '.TRIM($model->apellido),
						'usuario_id' => Yii::$app->user->id,
						'fecha_inicio_operacion' => $model->fecha_ingreso,
						'id_version_pesv' => Yii::$app->user->identity->id_version_pesv,
						'activate' => $model->activate,
						'id_ubicacion' => $model->id_ubicacion,
					], 
					'id_empleado = '.$model->id_empleado
				);

				if(!ValorVariableActivo::findOne(['id_activo' => $model->activos[0]->id_activo, 'id_variable_control' => Yii::$app->params['id_variable_dias_transcurridos']])){
					$ValorVariableActivo = new ValorVariableActivo();
					$ValorVariableActivo->id_variable_control = (string)Yii::$app->params['id_variable_dias_transcurridos'];
					$ValorVariableActivo->valor_variable = 1;
					$ValorVariableActivo->usuario_id = Yii::$app->user->id;
					$ValorVariableActivo->fecha_creacion = date('Y-m-d H:i:s');
					$ValorVariableActivo->activate = 1;
					$ValorVariableActivo->id_activo = (string)$model->activos[0]->id_activo;
					$ValorVariableActivo->fecha_lectura = $model->fecha_ingreso;
					$ValorVariableActivo->fuente_actualizacion = 'SYSFA';
					if(!$ValorVariableActivo->save()){
						Yii::error("No se pudo guardar valor variable en  ValorVariableActivo: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.EmpleadoController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
					}
				}

				return true;
			}
			return false;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.EmpleadoController");
            $transaction->rollback();
        }
	}

    /**
    * Metodo busqueda empleados
    * Se usa en tareas solicitadas activos
    **/
    public function actionBusquedaempleadosajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			// echo "<pre>";print_r($_GET);

			$cond_cargos = null;
			if($_GET['filtro_cargo']){
				$lista_cargos = TRIM(implode("','",json_decode($_GET['filtro_cargo'])));
				// echo 'lista_cargos '.$lista_cargos;die;
				if($lista_cargos){
					$empleadoCargos = EmpleadoCargo::find()
						->select('id_empleado')
						->innerJoin('cargo','cargo.id_cargo = empleado_cargo.id_cargo AND cargo.codigo IN ('."'".$lista_cargos."'".')')
						->asArray()
					->all();
					// echo "<pre>";print_r($empleadoCargos);
					$array = [];
					foreach($empleadoCargos AS $data){
						$array[] = $data['id_empleado'];
					}
					$cond_cargos = 'id_empleado IN ('.implode(",",$array).') AND ';
				}
			}

            // Se obtiene el id del elmento padre del modulo
            $result = Empleado::find()
				->select("id_empleado, trim(nombre) AS nombre, trim(apellido) AS apellido, nro_identificacion, codigo")
                ->where("$cond_cargos concat(trim(nombre),' ',trim(apellido)) like '%".$_GET['q']."%' or nro_identificacion like '%".$_GET['q']."%'")
            ->All();
			$array_data = [];
			foreach ($result as $key => $value) {
				$nomcargo = null;
				foreach($value->empleadoCargos AS $cargos){
					if($cargos->id_empleado == $value['id_empleado']){
						$nomcargo = TRIM($cargos->cargo->nombre);
					}
				}

				$array_data[$value['id_empleado']] = [
					'id_empleado' => $value['id_empleado'],
					'nro_identificacion' => $value['nro_identificacion'],
					'nombre' => $value['nombre'].' '.$value['apellido'],
					'cargo' => $nomcargo,
					'codigo' => $value['codigo'],
				];	
			}
			return $tareas['results'] = $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
}
