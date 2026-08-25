<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use app\models\Users;
use app\models\Consultas;
use app\models\ParteSearch;
use app\models\Parte;
use app\models\Accion;
use app\models\AccionSearch;
use app\models\Ejecucion;
use app\models\TipoTarea;
use app\models\Clasificacion;
use app\models\NivelAdministrativo;
use app\models\TareaTeoricaNivelAdmin;
use app\models\Cargo;
use app\models\Frecuencia;
use app\models\Sintoma;
use app\models\CausaInmediata;
use app\models\CausaBasica;
use app\models\ZonaMaquina;
use app\models\PermisoTrabajo;
use app\models\Politica;
use app\models\TipoPolitica;
use app\models\Herramienta;
use app\models\MonitoreoCondicion;

use app\models\HerramientaTareaTeorica;
use app\models\ResponsabilidadAutoridad;
use app\models\ResponsabilidadAutoridadTareaTeorica;
use app\models\TareaTeorica;
use app\models\TareaTeoricaSearch;

use app\models\Area;
use app\models\TareaTeoricaPlanSearch;

use app\models\TareaPolitica;
use app\models\Tarea;
use app\models\TareaTeoricaCargo;
use app\models\TareaPoliticaFrecuencia;
use app\models\SintomaTareaPolitica;
use app\models\CausaBasicaTareaPolitica;
use app\models\CausaInmediataTareaPolitica;
use app\models\ZonaMaquinaTareaPolitica;
use app\models\PermisoTrabajoTareaPolitica;
use app\models\TareaPoliticaMonitoreoCondicion;
use app\models\Documento;
use yii\web\Session;
use app\models\EstructuraArbol;

use app\models\ParteMarca;
use app\models\ParteComplementoSearch;
use app\models\Complemento;
use app\models\PlanTrabajoTarea;
use app\models\PlanTrabajoTareaTareaTeorica;
use app\models\ParteTareaTeorica;
use app\models\VariableControl;
use app\models\PlanManto;
use app\models\Marca;
use app\models\AgrupadorTareas;
use app\models\AgrupadorTareasSearch;
use app\models\TipoSeguridadComponente;


/**
 * TareateoricaController implements the CRUD actions for TareaTeorica model.
 */
class TareateoricaController extends Controller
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

        $objeto = Yii::$app->user->identity->menu;// echo "<pre>";print_r($objeto);die;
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
     * Lists all TareaTeorica models.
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
// echo "<pre>";print_r(Yii::$app->user->identity->menu);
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
        
		$politica = Politica::find()
			->where("activate=:activate", [":activate" => 1])
			->orderBy(['nombre' => SORT_ASC])
		->All();
		$array_politica = [];
		foreach ($politica as $key => $value) {
			$array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
		}

        $searchModel = new TareaTeoricaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado tareas',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
			'array_politica_manto' => $array_politica,
        ]);
    }

    /**
     * Displays a single TareaTeorica model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView()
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

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            // echo "<pre>";print_r(Yii::$app->request->get());die;
            $datos = null;
            if(Yii::$app->request->get('id_accion')){
                $datos = $this->actionConsulta_partes_accion(Yii::$app->request->get('id_accion'));
                $titulo = 'tareas con acción '.Yii::$app->request->get('nombre');
            }else{
                $datos = $this->actionConsulta_acciones_parte(Yii::$app->request->get('id_parte'));
                $titulo = 'tareas con parte '.Yii::$app->request->get('nombre');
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

    /**
     * Creates a new TareaTeorica model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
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

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }


            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos || (!isset($permisos[2]) && !isset($permisos[3]))){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

			// -------------USOS ACCIONES
            // Obtener acciones ya usadas en tareas de mantenimiento
            $accion = accion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_accion = [];
            foreach ($accion as $key => $value) {
                $usos = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_politica.activate = 1')
                    ->innerJoin('tarea', 'tarea.id_tarea_politica = tarea_politica.id_tarea_politica')
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_accion' ,$value['id_accion']])
                ->count();
                $array_accion[$value['attributes']['id_accion']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }

            // Obtener numero de asignaciones de las acciones en tareas teoricas
            $asociaciones_accion = TareaTeorica::find()
                ->select(['id_accion'])
				->addselect(['usos' => new \yii\db\Expression(" CASE WHEN id_parte IS NOT NULL THEN COUNT(id_parte) else COUNT(id_complemento) END")])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_accion')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_accion = [];
            foreach ($asociaciones_accion as $key => $value) {
                $array_asociaciones_accion[$value['id_accion']] = ['usos' => $value['usos']];
            }

			// -------------USOS PARTES
            // Obtener partes ya usadas en tareas de mantenimiento
            $parte = Parte::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_parte = [];
            foreach ($parte as $key => $value) {
                $usos = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_politica.activate = 1')
                    ->innerJoin('tarea', 'tarea.id_tarea_politica = tarea_politica.id_tarea_politica')
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_parte' ,$value['id_parte']])
                ->count();
                $array_parte['P-'.$value['attributes']['id_parte']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }
			

            // Obtener numero de asignaciones de las partes en tareas teoricas
            $asociaciones_parte = TareaTeorica::find()
                ->select(['id_parte', 'COUNT(id_parte) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_parte')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_parte = [];
            foreach ($asociaciones_parte as $key => $value) {
                $array_asociaciones_parte['P-'.$value['id_parte']] = ['usos' => $value['usos']];
            }

			// -------------USOS COMPLEMENTOS
            // Obtener complementos ya usadas en tareas de mantenimiento
            $complemento = Complemento::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            foreach ($complemento as $key => $value) {
                $usos = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_politica.activate = 1')
                    ->innerJoin('tarea', 'tarea.id_tarea_politica = tarea_politica.id_tarea_politica')
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_complemento' ,$value['id_complemento']])
                ->count();
                $array_parte['C-'.$value['attributes']['id_complemento']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }


            // Obtener numero de asignaciones de los complementos en tareas teoricas
            $asociaciones_parte = TareaTeorica::find()
                ->select(['id_complemento', 'COUNT(id_complemento) AS usos'])
                ->where("activate = :activate", [":activate" => 1])
                ->groupBy('id_complemento')
            ->createCommand()
            ->queryAll();
            foreach ($asociaciones_parte as $key => $value) {
                $array_asociaciones_parte['C-'.$value['id_complemento']] = ['usos' => $value['usos']];
            }

			// Se obtiene areas
			$area = Area::find()
				->select('area.id_area, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areas = [];
			foreach ($area as $key => $value) {
				$array_areas[$value->id_area] = TRIM($value->nombre);
			}

            $searchModelParte = new ParteComplementoSearch();
            // $searchModelParte = new ParteSearch();
            $dataProviderParte = $searchModelParte->search(Yii::$app->request->queryParams);

            $model = new TareaTeorica();
            $searchModelAccion = new AccionSearch();
			$searchModelAccion->activate = 1;
            $dataProviderAccion = $searchModelAccion->search(Yii::$app->request->queryParams);
            return $this->render('create', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Tarea',
                'searchModelParte' => $searchModelParte,
                'dataProviderParte' => $dataProviderParte,
                'searchModelAccion' => $searchModelAccion,
                'dataProviderAccion' => $dataProviderAccion,
                'array_accion' => $array_accion,
                'array_asociaciones_accion' => $array_asociaciones_accion,
                'array_asociaciones_parte' => $array_asociaciones_parte,
                'array_parte' => $array_parte,
				'array_areas' => $array_areas,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing TareaTeorica model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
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
                if($value['url'] == 'vehiculo')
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
            if (Yii::$app->request->post('tarea_teorica')) {
				// echo "<pre>";print_r(Yii::$app->request->post());
				// echo "<pre>";print_r($_FILES);
				// die('--------');
				$transaction = Yii::$app->db->beginTransaction();
				if($model->load(Yii::$app->request->post())){
					if(Yii::$app->params['multiples_agrupadores_tarea'] == '0'){
						$model->agrupacion_tarea = Yii::$app->request->post('TareaTeorica')['agrupacion_tarea'];
					}else{
						$model->agrupacion_tarea = Yii::$app->request->post('TareaTeorica')['agrupacion_tarea']?implode(',', Yii::$app->request->post('TareaTeorica')['agrupacion_tarea']):null;
					}

					if($model->save()) {
						$archivo = (isset($_FILES)) ? $_FILES : null;
						$id_tareas = explode(',',Yii::$app->request->post('tarea_teorica'));
						foreach($id_tareas as $key => $id_tarea){
							// Actualizar tarea teorica
							TareaTeorica::updateAll([
								'tiempo_ejecucion' => Yii::$app->request->post('TareaTeorica')['tiempo_ejecucion'],
								'tiempo_desplazamiento' => Yii::$app->request->post('TareaTeorica')['tiempo_desplazamiento'],
								'id_tipo_tarea' => Yii::$app->request->post('TareaTeorica')['id_tipo_tarea'],
								'id_ejecucion' => Yii::$app->request->post('TareaTeorica')['id_ejecucion'],
								'id_clasificacion' => Yii::$app->request->post('TareaTeorica')['id_clasificacion'],
								'ejecuciones' => Yii::$app->request->post('TareaTeorica')['ejecuciones'],
							], 'id_tarea_teorica = '.$id_tarea);

							// Inactivar nivel administrativo existente
							// echo "<pre>";print_r(Yii::$app->user);die;
							TareaTeoricaNivelAdmin::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id_tarea);
							// Insertar nuevo nivel administrativo
							$NivelAdministrativo = new TareaTeoricaNivelAdmin();
							$NivelAdministrativo->id_tarea_teorica = $id_tarea;
							$NivelAdministrativo->id_nivel_administrativo = Yii::$app->request->post('nivel_administrativo');
							$NivelAdministrativo->usuario_id = Yii::$app->user->id;
							$NivelAdministrativo->fecha_creacion = date('Y-m-d H:i:s');
							$NivelAdministrativo->activate = 1;
							if(!$NivelAdministrativo->save()){
								Yii::error("No se pudo insertar NivelAdministrativo: " . print_r($NivelAdministrativo->getErrors(), true), "error", "application.controller.TareaTeoricaController");
								$transaction->rollback();
								exit;
							}

							// Inactivar Responsabilidad Autoridad tarea teorica
							ResponsabilidadAutoridadTareaTeorica::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id_tarea);
							// Insertar Responsabilidad Autoridad administrativo
							$ResponsabilidadAutoridadTareaTeorica = new ResponsabilidadAutoridadTareaTeorica();
							$ResponsabilidadAutoridadTareaTeorica->id_responsabilidad_autoridad = Yii::$app->request->post('resp_auto');
							$ResponsabilidadAutoridadTareaTeorica->id_tarea_teorica = $id_tarea;
							$ResponsabilidadAutoridadTareaTeorica->usuario_id = Yii::$app->user->id;
							$ResponsabilidadAutoridadTareaTeorica->fecha_creacion = date('Y-m-d H:i:s');
							$ResponsabilidadAutoridadTareaTeorica->activate = 1;
							if(!$ResponsabilidadAutoridadTareaTeorica->save()){
								Yii::error("No se pudo insertar ResponsabilidadAutoridadTareaTeorica: " . print_r($ResponsabilidadAutoridadTareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
								$transaction->rollback();
								exit;
							}
				
							// Inactivar cargo tarea teorica cargo
							TareaTeoricaCargo::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id_tarea);
							// Insertar cargo tarea teorica cargo
							$c=1;
							foreach (Yii::$app->request->post('cargo') as $key => $value) {
								$TareaTeoricaCargo = new TareaTeoricaCargo();
								$TareaTeoricaCargo->id_cargo = $value;
								$TareaTeoricaCargo->id_tarea_teorica = $id_tarea;
								$TareaTeoricaCargo->usuario_id = Yii::$app->user->id;
								$TareaTeoricaCargo->fecha_creacion = date('Y-m-d H:i:s');
								$TareaTeoricaCargo->activate = 1;
								$TareaTeoricaCargo->orden = $c++;
								if(!$TareaTeoricaCargo->save()){
									Yii::error("No se pudo insertar TareaTeoricaCargo: " . print_r($TareaTeoricaCargo->getErrors(), true), "error", "application.controller.TareaTeoricaController");
									$transaction->rollback();
									exit;
								}
							}
				
							// Inactivar herramientas tarea teorica
							HerramientaTareaTeorica::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id_tarea);
							if(Yii::$app->request->post('herramientas')){
								// Insertar herramientas tarea teorica
								foreach (Yii::$app->request->post('herramientas') as $key => $value) {
									$HerramientaTareaTeorica = new HerramientaTareaTeorica();
									$HerramientaTareaTeorica->id_herramienta = $value;
									$HerramientaTareaTeorica->id_tarea_teorica = $id_tarea;
									$HerramientaTareaTeorica->usuario_id = Yii::$app->user->id;
									$HerramientaTareaTeorica->fecha_creacion = date('Y-m-d H:i:s');
									$HerramientaTareaTeorica->activate = 1;
									if(!$HerramientaTareaTeorica->save()){
										Yii::error("No se pudo insertar HerramientaTareaTeorica: " . print_r($HerramientaTareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
							}
				
							// Consultar id_tarea_politica a partir de id_tarea_teorica
							$TareaPolitica = TareaPolitica::find()
								->where("id_tarea_teorica=:id_tarea_teorica ", [":id_tarea_teorica" => $id_tarea])
							->One();
				
							// Actualizar tarea padre politica
							TareaPolitica::updateAll(['tarea_politica_padre_id' => Yii::$app->request->post('tarea_politica_padre_id')], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar frecuencia tarea politica
							TareaPoliticaFrecuencia::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);
				
							// Inactivar sintoma tarea politica
							SintomaTareaPolitica::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar causa inmediata tarea politica
							CausaInmediataTareaPolitica::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar causa básica tarea politica
							CausaBasicaTareaPolitica::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar zona maquina tarea politica
							ZonaMaquinaTareaPolitica::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar permiso trabajo tarea politica
							PermisoTrabajoTareaPolitica::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);

							// Inactivar herramienta metrologica tarea politica
							TareaPoliticaMonitoreoCondicion::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);			

							// Si la tarea es técnica
							if(Yii::$app->request->post('politica_clasificacion') && $model->id_clasificacion){
								// Actualizar tarea politica creada cuando se creo la tarea teorica
								TareaPolitica::updateAll([
									'id_politica' =>  Yii::$app->request->post('politica_clasificacion'),
									'id_tipo_politica' =>  Yii::$app->request->post('tipo_politica'),
									'ejecuciones' => Yii::$app->request->post('nro_ejecuciones'),
									'fecha_creacion' => date('Y-m-d H:i:s'),
									'usuario_id' => Yii::$app->user->id,
									'activate' => 1,
									'id_variable_control' => Yii::$app->request->post('variable_ctrl')?Yii::$app->request->post('variable_ctrl'):null,
								], 'id_tarea_teorica = '.$id_tarea);

								// Insertar frecuencia tarea politica si politica es diferente de correctivo
								if(Yii::$app->request->post('frecuencia') && Yii::$app->request->post('politica_clasificacion') <> Yii::$app->params['politicas_manto']['MCO']){
									$TareaPoliticaFrecuencia = new TareaPoliticaFrecuencia();
									$TareaPoliticaFrecuencia->id_frecuencia = Yii::$app->request->post('frecuencia');
									$TareaPoliticaFrecuencia->id_frecuencia_min = Yii::$app->request->post('frecuencia_min');
									$TareaPoliticaFrecuencia->id_frecuencia_max = Yii::$app->request->post('frecuencia_max');
									$TareaPoliticaFrecuencia->id_frecuencia_esp = Yii::$app->request->post('frecuencia_esp');
									$TareaPoliticaFrecuencia->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$TareaPoliticaFrecuencia->usuario_id = Yii::$app->user->id;
									$TareaPoliticaFrecuencia->fecha_creacion = date('Y-m-d H:i:s');
									$TareaPoliticaFrecuencia->activate = 1;
									if(!$TareaPoliticaFrecuencia->save()){
										Yii::error("No se pudo insertar TareaPoliticaFrecuencia: " . print_r($TareaPoliticaFrecuencia->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
				
								//Si es correctivo se inactiva soporte frecuencia
								if(Yii::$app->request->post('politica_clasificacion') == Yii::$app->params['politicas_manto']['MCO']){
									Documento::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);
								}

								// Insertar sintoma tarea politica
								foreach (Yii::$app->request->post('sintoma') as $key => $value) {
									$SintomaTareaPolitica = new SintomaTareaPolitica();
									$SintomaTareaPolitica->id_sintoma = $value;
									$SintomaTareaPolitica->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$SintomaTareaPolitica->usuario_id = Yii::$app->user->id;
									$SintomaTareaPolitica->fecha_creacion = date('Y-m-d H:i:s');
									$SintomaTareaPolitica->activate = 1;
									if(!$SintomaTareaPolitica->save()){
										Yii::error("No se pudo insertar SintomaTareaPolitica: " . print_r($SintomaTareaPolitica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
				
								// Insertar causa inmediata tarea politica
								foreach (Yii::$app->request->post('causa_inmed') as $key => $value) {
									$CausaInmediataTareaPolitica = new CausaInmediataTareaPolitica();
									$CausaInmediataTareaPolitica->id_causa_inmediata = $value;
									$CausaInmediataTareaPolitica->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$CausaInmediataTareaPolitica->usuario_id = Yii::$app->user->id;
									$CausaInmediataTareaPolitica->fecha_creacion = date('Y-m-d H:i:s');
									$CausaInmediataTareaPolitica->activate = 1;
									if(!$CausaInmediataTareaPolitica->save()){
										Yii::error("No se pudo insertar CausaInmediataTareaPolitica: " . print_r($CausaInmediataTareaPolitica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
				
								// Insertar causa básica tarea politica
								foreach (Yii::$app->request->post('causa_basica') as $key => $value) {
									$CausaBasicaTareaPolitica = new CausaBasicaTareaPolitica();
									$CausaBasicaTareaPolitica->id_causa_basica = $value;
									$CausaBasicaTareaPolitica->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$CausaBasicaTareaPolitica->usuario_id = Yii::$app->user->id;
									$CausaBasicaTareaPolitica->fecha_creacion = date('Y-m-d H:i:s');
									$CausaBasicaTareaPolitica->activate = 1;
									if(!$CausaBasicaTareaPolitica->save()){
										Yii::error("No se pudo insertar CausaBasicaTareaPolitica: " . print_r($CausaBasicaTareaPolitica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
				
								// Insertar zona maquina tarea politica
								foreach (Yii::$app->request->post('zona_maq') as $key => $value) {
									$ZonaMaquinaTareaPolitica = new ZonaMaquinaTareaPolitica();
									$ZonaMaquinaTareaPolitica->id_zona_maquina = $value;
									$ZonaMaquinaTareaPolitica->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$ZonaMaquinaTareaPolitica->usuario_id = Yii::$app->user->id;
									$ZonaMaquinaTareaPolitica->fecha_creacion = date('Y-m-d H:i:s');
									$ZonaMaquinaTareaPolitica->activate = 1;
									if(!$ZonaMaquinaTareaPolitica->save()){
										Yii::error("No se pudo insertar ZonaMaquinaTareaPolitica: " . print_r($ZonaMaquinaTareaPolitica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
							
								// Insertar permiso trabajo tarea politica
								if(Yii::$app->request->post('permiso_trab')){
									// Insertar permiso trabajo tarea politica
									foreach (Yii::$app->request->post('permiso_trab') as $key => $value) {
										$PermisoTrabajoTareaPolitica = new PermisoTrabajoTareaPolitica();
										$PermisoTrabajoTareaPolitica->id_permiso_trabajo = $value;
										$PermisoTrabajoTareaPolitica->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
										$PermisoTrabajoTareaPolitica->usuario_id = Yii::$app->user->id;
										$PermisoTrabajoTareaPolitica->fecha_creacion = date('Y-m-d H:i:s');
										$PermisoTrabajoTareaPolitica->activate = 1;
										if(!$PermisoTrabajoTareaPolitica->save()){
											Yii::error("No se pudo insertar PermisoTrabajoTareaPolitica: " . print_r($PermisoTrabajoTareaPolitica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
											$transaction->rollback();
											exit;
										}
									}
								}			
							
								// Insertar permiso trabajo tarea politica
								if(Yii::$app->request->post('herra_metrolog')){
									// Insertar permiso trabajo tarea politica
									foreach (Yii::$app->request->post('herra_metrolog') as $key => $value) {
										$MonitoreoCondicion = new TareaPoliticaMonitoreoCondicion();
										$MonitoreoCondicion->id_monitoreo_condicion = $value;
										$MonitoreoCondicion->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
										$MonitoreoCondicion->usuario_id = Yii::$app->user->id;
										$MonitoreoCondicion->fecha_creacion = date('Y-m-d H:i:s');
										$MonitoreoCondicion->activate = 1;
										if(!$MonitoreoCondicion->save()){
											Yii::error("No se pudo insertar Monitoreo Condicion: " . print_r($MonitoreoCondicion->getErrors(), true), "error", "application.controller.TareaTeoricaController");
											$transaction->rollback();
											exit;
										}
									}
								}
							
								// Se inserta soportefrecuencia
								if(isset($archivo['soportefrecuencia']) && $archivo['soportefrecuencia']['tmp_name']) {
									Documento::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);
									$nombre_archivo = date('Y-m-d').'_'.$id.'_soportefrecuencia.'.pathinfo($archivo['soportefrecuencia']['name'], PATHINFO_EXTENSION);
									$soportefrecuencia = Documento::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id);
									$model_soportefrecuencia = new Documento();
									$model_soportefrecuencia->nombre = UploadedFile::getInstanceByName('soportefrecuencia');
									$model_soportefrecuencia->nombre->saveAs('uploads/tareas/'.$nombre_archivo);
									$model_soportefrecuencia->nombre = $nombre_archivo;
									$model_soportefrecuencia->id_tarea_politica = $TareaPolitica['attributes']['id_tarea_politica'];
									$model_soportefrecuencia->usuario_id = Yii::$app->user->id;
									$model_soportefrecuencia->fecha_creacion = date('Y-m-d H:i:s');
									$model_soportefrecuencia->activate = 1;
									if(!$model_soportefrecuencia->save()){
										Yii::error("No se pudo guardar la archivo soportefrecuencia: " . print_r($model_plantrabajo->getErrors(), true), "error", "application.controller.ActivoController");
										$transaction->rollback();
										exit;
									}
								}
								
							}else{
								// Si la tarea es administrativa
								TareaPolitica::updateAll([
									'id_politica' =>  3, // se define como correctiva
									'ejecuciones' => Yii::$app->request->post('TareaTeorica')['ejecuciones'],
									'fecha_creacion' => date('Y-m-d H:i:s'),
									'usuario_id' => Yii::$app->user->id,
									'activate' => 1,
									'id_variable_control' => null,
								], 'id_tarea_teorica = '.$id_tarea);

								Documento::updateAll(['activate' => 0], 'id_tarea_politica = '.$TareaPolitica['attributes']['id_tarea_politica']);
							}


							// Inactivar partes asignadas
							ParteTareaTeorica::updateAll(['activate' => 0], 'id_tarea_teorica = '.$id_tarea);
							// Insertar  partes asignadas
							if(trim(Yii::$app->request->post('parte'),';')){
								$array_partes = explode(';', trim(Yii::$app->request->post('parte'),';'));

								foreach ($array_partes as $key => $value) {
									$data_parte0 = explode('=>',$value);
									$data_parte = explode(',',$data_parte0[1]);

									// Si el dato esta compuesto de id_parte-id_parte_marca
									$count = count(explode('-',$data_parte0[0]) ?? []);
									if($count == 1){
										$data_parte0[0] = explode('-',$data_parte0[0])[0];
									}else{
										$data_parte0[0] = explode('-',$data_parte0[0])[1];
									}

									$ParteTareaTeorica = new ParteTareaTeorica();
									$ParteTareaTeorica->id_tarea_teorica = $id_tarea;

									if($data_parte[1] == 'partemarca'){
										$ParteMarca = ParteMarca::findOne(['id_parte_marca' => $data_parte0[0], 'activate' => 1]);
										$ParteTareaTeorica->id_parte = $ParteMarca->parte_id?$ParteMarca->parte_id:$data_parte[0];
										$ParteTareaTeorica->id_parte_marca = $data_parte0[0];
									}else{
										$ParteTareaTeorica->id_parte = $data_parte0[0];								
									}

									$ParteTareaTeorica->usuario_id = Yii::$app->user->id;
									$ParteTareaTeorica->fecha_creacion = date('Y-m-d H:i:s');
									$ParteTareaTeorica->activate = 1;
									$ParteTareaTeorica->cantidad = $data_parte[0];
									if(!$ParteTareaTeorica->save()){
										Yii::error("No se pudo insertar ParteTareaTeorica: id_parte_marca = " . $data_parte0[0] .print_r($ParteTareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
										$transaction->rollback();
										exit;
									}
								}
							}

							// Insertar plan de trabajo tarea
							PlanTrabajoTareaTareaTeorica::updateAll(['activate' => 0], 'id_tarea_teorica = '. $id_tarea);
							if( Yii::$app->request->post('lista_plan_trabajo')){
								$PlanTrabajoTareaTareaTeorica = new PlanTrabajoTareaTareaTeorica();
								$PlanTrabajoTareaTareaTeorica->id_tarea_teorica = $id_tarea;
								$PlanTrabajoTareaTareaTeorica->id_plan_trabajo_tarea = Yii::$app->request->post('lista_plan_trabajo');
								$PlanTrabajoTareaTareaTeorica->usuario_id = Yii::$app->user->id;
								$PlanTrabajoTareaTareaTeorica->fecha_creacion = date('Y-m-d H:i:s');
								$PlanTrabajoTareaTareaTeorica->activate = 1;
								if(!$PlanTrabajoTareaTareaTeorica->save()){
									Yii::error("No se pudo insertar PlanTrabajoTareaTareaTeorica: " . print_r($PlanTrabajoTareaTareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
									$transaction->rollback();
									exit;
								}
							}
					
							// Si la tarea no tiene hijos no se puede inactivar la tarea
							if(Yii::$app->request->post('TareaTeorica')['activate'] == 0){
								// echo "<pre>";print_r($this->actionVerificarhijos($id_tarea));
								if(json_decode($this->actionVerificarhijos($id_tarea))->success == 0){
									TareaTeorica::updateAll(['activate' => 1], 'id_tarea_teorica = '.$id_tarea);
								}
							}
						}
					}
				}

                $transaction->commit();
				return $this->refresh();
                // return $this->redirect(['index', 'id' => $model->id_tarea_teorica]);
            }

			// Consulta asignaciones parte en el arbol
			$arboles = TareaTeorica::find()
				->innerJoin('estructura_arbol', 'estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol')
				->where("id_arbol=:id_arbol", [':id_arbol' => 3])
				->andWhere("id_accion=:id_accion", [':id_accion' => $model->id_accion])
				->andWhere("tarea_teorica.id_estructura_arbol=:id_estructura_arbol OR id_estructura_arbol_clon=:id_estructura_arbol_clon", [':id_estructura_arbol' => $model->parte->id_estructura_arbol, ':id_estructura_arbol_clon' => $model->parte->id_estructura_arbol])
				->andWhere("estructura_arbol.activate=:ea_activate", [':ea_activate' => 1])
				// ->andWhere("tarea_teorica.activate=:tt_activate", [':tt_activate' => 1])
			->All();
			foreach ($arboles as $key => $value){
				$array_asignaciones[$value->id_tarea_teorica] = array_reverse((new Consultas)->taxonomiaNodo($value->id_estructura_arbol));
			}

			// Para tareas que antiguas que no estan amarradas al arból
			if(!$array_asignaciones){
				$array_asignaciones[$id] = ['0' => '<b>sin taxonomía</b>', '1' => $model->complemento];
			}

            $accion = accion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_accion = [];
            foreach ($accion as $key => $value) {
                $usos = TareaTeorica::find()
                    ->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_politica.activate = 1')
                    ->innerJoin('tarea', 'tarea.id_tarea_politica = tarea_politica.id_tarea_politica')
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'id_accion' ,$value['id_accion']])
                ->count();
                $array_accion[$value['attributes']['id_accion']] = ['nombre' => strtoupper($value['attributes']['nombre']), 'usos' => $usos];
            }

            $tipo_politica = TipoPolitica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_politica = [];
            foreach ($tipo_politica as $key => $value) {
                $array_tipo_politica[$value->id_politica][$value->id_tipo_politica] = strtoupper($value->nombre);
            }

            $ejecucion = Ejecucion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_ejecucion = [];
            foreach ($ejecucion as $key => $value) {
                $array_ejecucion[$value['attributes']['id_ejecucion']] = strtoupper($value['attributes']['nombre']);
            }

            $tipo_tarea = TipoTarea::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_tarea = [];
            foreach ($tipo_tarea as $key => $value) {
                $array_tipo_tarea[$value['attributes']['id_tipo_tarea']] = strtoupper($value['attributes']['nombre']);
            }

			$array_agrupacion_tarea = [];
            $AgrupadorTareas = AgrupadorTareas::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
			foreach ($AgrupadorTareas as $key => $value) {
				$id_tipo_agrupador_tareas = 'NO DEFINIDO';
				if($value->tipo_agrupador_tareas)
					$id_tipo_agrupador_tareas = Yii::$app->params['tipo_agrupador_tareas'][$value->tipo_agrupador_tareas];

				$array_agrupacion_tarea[$value->id_agrupador_tareas] =  $id_tipo_agrupador_tareas.' - '.$value->nombre;
			}

			// Consultar que la tarea no haya sido incluida en una Solicitud de trabajo
			$usos_tarea = TareaTeorica::find()
				->innerJoin("tarea_politica", "tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica")
				->innerJoin("tarea", "tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea.id_solicitud_trabajo IS NOT NULL AND tarea.id_solicitud_trabajo <> ''")
				->where("tarea_teorica.id_tarea_teorica=:id_tarea_teorica", [':id_tarea_teorica' => $id])
			->count();
			// echo 'usos_tarea '.$usos_tarea;
			if($usos_tarea > 0){
				$clasificacion = Area::find()
					->where("id_area=:id_area", [":id_area" => $model->id_clasificacion])
				->All();
			}else{
				$clasificacion = Area::find()
					->where("activate=:activate", [":activate" => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
			}
			$array_clasificacion = [];
			foreach ($clasificacion as $key => $value) {
				$array_clasificacion[$value->id_area] = strtoupper($value->nombre);
			}

            $nivel_administrativo = NivelAdministrativo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_nivel_administrativo = [];
            foreach ($nivel_administrativo as $key => $value) {
                $array_nivel_administrativo[$value['attributes']['id_nivel_administrativo']] = strtoupper($value['attributes']['nombre']);
            }

            $ResponsabilidadAutoridad = ResponsabilidadAutoridad::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_responsabilidad_autoridad = [];
            foreach ($ResponsabilidadAutoridad as $key => $value) {
                $array_responsabilidad_autoridad[$value['attributes']['id_responsabilidad_autoridad']] = strtoupper($value['attributes']['nombre']);
            }

            $TipoSeguridadComponente = TipoSeguridadComponente::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_seguridad_componente = [];
            foreach ($TipoSeguridadComponente as $key => $value) {
                $array_tipo_seguridad_componente[$value->id_tipo_seguridad_componente] = strtoupper($value->nombre);
            }

            $cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_cargo = [];
            foreach ($cargo as $key => $value) {
                $array_cargo[$value['attributes']['id_cargo']] = strtoupper($value['attributes']['nombre']);
            }

            $sintoma = Sintoma::find()
                ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 2])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_sintoma = [];
            foreach ($sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = strtoupper($value['attributes']['nombre']);
            }

            $causa_inmediata = CausaInmediata::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_causa_inmediata = [];
            foreach ($causa_inmediata as $key => $value) {
                $array_causa_inmediata[$value['attributes']['id_causa_inmediata']] = strtoupper($value['attributes']['nombre']);
            }

            $causa_basica = CausaBasica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_causa_basica = [];
            foreach ($causa_basica as $key => $value) {
                $array_causa_basica[$value['attributes']['id_causa_basica']] = strtoupper($value['attributes']['nombre']);
            }

            $zona_maquina = ZonaMaquina::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_zona_maquina = [];
            foreach ($zona_maquina as $key => $value) {
                $array_zona_maquina[$value['attributes']['id_zona_maquina']] = strtoupper($value['attributes']['nombre']);
            }

            $permiso_trabajo = PermisoTrabajo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_permiso_trabajo = [];
            foreach ($permiso_trabajo as $key => $value) {
                $array_permiso_trabajo[$value['attributes']['id_permiso_trabajo']] = strtoupper($value['attributes']['nombre']);
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $herramienta = Herramienta::find()
				->innerJoin('parte', 'parte.id_parte = herramienta.id_parte AND parte.activate = 1')
                ->where("herramienta.activate=:activate", [":activate" => 1])
                ->orderBy(['herramienta.nombre' => SORT_ASC])
            ->All();
            $array_herramienta = [];
            foreach ($herramienta as $key => $value) {
                $array_herramienta[$value['attributes']['id_herramienta']] = [
                    'nombre' => strtoupper($value['attributes']['nombre']),
                ];
            }

            $MonitoreoCondicion = MonitoreoCondicion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_monitoreocondicion = [];
            foreach ($MonitoreoCondicion as $key => $value) {
                $array_monitoreocondicion[$value['attributes']['id_monitoreo_condicion']] = strtoupper($value['attributes']['nombre']);
            }

            $array_data_teorica = [];
            foreach ($model->tareaTeoricaCargos as $key => $value) {
                if($value->activate == 1)
                    $array_data_teorica['cargo'][$value->orden] = $value->id_cargo;
            }
			if(isset($array_data_teorica['cargo']))
				ksort($array_data_teorica['cargo']);


            foreach ($model->herramientaTareaTeoricas as $key => $value) {
                if($value->activate == 1)
                    $array_data_teorica['herramienta'][] = $value->id_herramienta;
            }

            $array_data_politica = [];
            foreach ($model->tareaPoliticas as $key => $value) {
                if($value->activate == 1){
                    $array_data_politica['id_politica'] = $value->id_politica;
                    $array_data_politica['id_tipo_politica'] = $value->id_tipo_politica;
                    $array_data_politica['ejecuciones'] = $value->ejecuciones; 
                    $array_data_politica['id_variable_control'] = $value->id_variable_control; 
                }
            }
            
            $model_politica = TareaPolitica::findOne(['id_tarea_teorica' => $model->id_tarea_teorica]);
            $array_data_politica['id_tarea_politica'] = $model_politica['attributes']['id_tarea_politica'];
            $array_data_politica['tarea_politica_padre_id'] = $model_politica['attributes']['tarea_politica_padre_id'];
            if($model_politica){
                foreach ($model_politica->tareaPoliticaFrecuencias as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['frecuencia'] = $value->id_frecuencia;
                        $array_data_politica['frecuencia_min'] = $value->id_frecuencia_min;
                        $array_data_politica['frecuencia_max'] = $value->id_frecuencia_max;
                        $array_data_politica['frecuencia_esp'] = $value->id_frecuencia_esp;
                    }
                }

                foreach ($model_politica->sintomaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['sintoma'][] = $value->id_sintoma;
                    }
                }

                foreach ($model_politica->causaInmediataTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['caus_inme'][] = $value->id_causa_inmediata;
                    }
                }

                foreach ($model_politica->causaBasicaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['caus_basi'][] = $value->id_causa_basica;
                    }
                }

                foreach ($model_politica->zonaMaquinaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['zona_maqu'][] = $value->id_zona_maquina;
                    }
                }

                foreach ($model_politica->permisoTrabajoTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['perm_trab'][] = $value->id_permiso_trabajo;
                    }
                }

                foreach ($model_politica->tareaPoliticaMonitoreoCondicions as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['herr_metr'][] = $value->id_monitoreo_condicion;
                    }
                }
            }

            $PlanTrabajoTarea = PlanTrabajoTarea::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_plan_trabajo_tarea = [];
            foreach ($PlanTrabajoTarea as $key => $value) {
                $array_plan_trabajo_tarea[$value['attributes']['id_plan_trabajo_tarea']] = $value['attributes']['nombre'];
            }

			foreach ($model->planTrabajoTareaTareaTeoricas as $key => $value) {
				if($value->activate == 1)
					$array_data_teorica['plan_trabajo'] = $value->id_plan_trabajo_tarea;
			}

            // Documentos cargados
            $model_documento = Documento::find()
                ->where("id_plan_trabajo_tarea=:id_plan_trabajo_tarea OR id_tarea_politica=:id_tarea_politica", [":id_plan_trabajo_tarea" => $array_data_teorica['plan_trabajo'], ':id_tarea_politica' => $model_politica['attributes']['id_tarea_politica']])
                ->andWhere(['=', 'activate', 1])
            ->All();
            foreach ($model_documento as $key => $value) {
                if($value->id_plan_trabajo_tarea)
                    $array_data_teorica['archivo'] = $value->nombre;
                if($value->id_tarea_politica)
                    $array_data_politica['archivo'] = $value->nombre;
            }

			// echo "<pre>";print_r($model);
			// echo "<pre>";print_r($array_data_teorica);
			// echo "<pre>";print_r($array_data_politica);
			// die;

			$VariableControl = VariableControl::find()
				// ->where("activate=:activate AND uso=:uso", [":activate" => 1, ":uso" => 'T'])
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_variable_control= [];
			foreach ($VariableControl as $key => $value) {
				$array_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
			}

			// Consultar partes hijas de la asociada a la tarea seleccionada
			$Partes = Parte::findOne($model->id_parte);
			if(isset($Partes)){
				$Partes = Parte::find()
					->where("activate=:activate AND id_estructura_arbol IN (".(new Consultas)->hijosNodo('TAXONOMIA', $Partes->id_estructura_arbol)['ids'].")", [":activate" => 1])
					->orderBy(['nombre' => SORT_ASC])
				->All();
				$array_partes_hijas_defecto = [];
				foreach ($Partes as $key => $value) {
					if($value->parteMarcas){
						foreach ($value->parteMarcas as $key1 => $value1) {
							if($value1->activate == 1){
								$array_partes_hijas_defecto[$value1->id_parte_marca] = [
									'id_parte' => $value->id_parte,
									'nombre' => $value->nombre,
									'referencia_inteligente' => $value->referencia_inteligente,
									'marca' => $value1->marca->nombre,
									'extension' => $value1->referencia_alterna,
									'descripcion_extension' => $value1->descripcion_extension,
									'modelo' => $value1->modelo->nombre?$value1->modelo->nombre:'',
									'claseActivo' => $value1->claseActivo->nombre?$value1->claseActivo->nombre:'',
									'cantidad' => $value->estructuraArbol->cant_parte?$value->estructuraArbol->cant_parte:0,
									'indice' => 'partemarca',
								];
							}
						}
					}else{
						$array_partes_hijas_defecto[$value['id_parte']] = [
							'id_parte' => $value->id_parte,
							'nombre' => $value->nombre,
							'referencia_inteligente' => $value->referencia_inteligente,
							'marca' => $value1->marca->nombre?$value1->marca->nombre:'',
							'extension' => $value1->referencia_alterna?$value1->referencia_alterna:'',
							'descripcion_extension' => $value1->descripcion_extension?$value1->descripcion_extension:'',
							'modelo' => $value1->modelo->nombre?$value1->modelo->nombre:'',
							'claseActivo' => $value1->claseActivo->nombre?$value1->claseActivo->nombre:'',
							'cantidad' => $value->estructuraArbol->cant_parte?$value->estructuraArbol->cant_parte:0,
							'indice' => 'parte',
						];
					}
				}
			}

			// Si la tarea esta caracterizada se cargan la asignaciones realizadas. Sino se cargan las partes asociadas a las tareas hijas
			// // Consulta de partes asociadas a la tarea seleccionada
			$ParteTareaTeorica = ParteTareaTeorica::find()
                ->where("id_tarea_teorica=:id_tarea_teorica AND activate=:activate", [':id_tarea_teorica' => $model->id_tarea_teorica, 'activate' => 1])
            ->All();
			$array_partes_hijas = [];
			if($ParteTareaTeorica || (isset($array_data_teorica['cargo']) && $model->id_clasificacion > 0)){ // die('---------');
				foreach($ParteTareaTeorica AS $key => $value){
					if($value->id_parte_marca <> 0){
						$ParteMarca = ParteMarca::findOne($value->id_parte_marca);

						$array_partes_hijas[$value->id_parte_marca] = [
							'id_parte' => $value->id_parte,
							'nombre' => $value->parte->nombre,
							'referencia_inteligente' => $value->parte->referencia_inteligente,
							'marca' => $ParteMarca->marca->nombre,
							'extension' => $ParteMarca->referencia_alterna,
							'descripcion_extension' => $ParteMarca->descripcion_extension,
							'modelo' => $ParteMarca->modelo->nombre,
							'claseActivo' => $ParteMarca->claseActivo->nombre,
							'cantidad' => $value->cantidad,
							'indice' => 'partemarca',
						];
					}else{
						$array_partes_hijas[$value->id_parte] = [
							'id_parte' => $value->id_parte,
							'nombre' => $value->parte->nombre,
							'referencia_inteligente' => $value->parte->referencia_inteligente,
							'marca' => null,
							'extension' => null,
							'descripcion_extension' => null,
							'modelo' => null,
							'claseActivo' => null,
							'cantidad' => $value->cantidad,
							'indice' => 'parte',
						];
					}
				}
			}else{
				$array_partes_hijas = $array_partes_hijas_defecto;
			}
			// echo "<pre>";print_r($array_partes_hijas);die;



			// // Consultar todas las partes creadas
            // $Partes = Parte::find()
                // ->where("parte.activate=:activate", [":activate" => 1])
                // ->orderBy(['nombre' => SORT_ASC])
            // ->All();
			// $array_parte = [];
            // foreach ($Partes as $key => $value) {
				// if($value->parteMarcas){
					// foreach ($value->parteMarcas as $key1 => $value1) {
						// $array_parte[$value1->id_parte_marca] = [
							// 'id_parte' => $value->id_parte,
							// 'nombre' => $value->nombre,
							// 'referencia_inteligente' => $value->referencia_inteligente,
							// 'marca' => ($value1->activate == 1)?$value1->marca->nombre:'',
							// 'extension' => ($value1->activate == 1)?$value1->referencia_alterna:'',
							// 'descripcion_extension' => ($value1->activate == 1)?$value1->descripcion_extension:'',
							// 'modelo' => ($value1->activate == 1)?$value1->modelo->nombre:'',
							// 'claseActivo' => ($value1->activate == 1)?$value1->claseActivo->nombre:'',
							// 'indice' => 'partemarca',
						// ];
					// }
				// }else{
					// $array_parte[$value->id_parte] = [
						// 'id_parte' => $value->id_parte,
						// 'nombre' => $value->nombre,
						// 'referencia_inteligente' => $value->referencia_inteligente,
						// 'marca' => '',
						// 'extension' => '',
						// 'descripcion_extension' => '',
						// 'modelo' => '',
						// 'claseActivo' => '',
						// 'indice' => 'parte',
					// ];
				// }
            // }

            return $this->render('update', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Caracterizar Tarea',
                'lista_tareas' => (new Consultas)->lista_tareas(),
                'array_asignaciones' => $array_asignaciones,
                'array_ejecucion' => $array_ejecucion,
                'array_tipo_politica' => $array_tipo_politica,
                'array_frecuencia' => $array_frecuencia,
                'array_tipo_tarea' => $array_tipo_tarea,
				'array_agrupacion_tarea' => $array_agrupacion_tarea,
				'array_tipo_seguridad_componente' => $array_tipo_seguridad_componente,
                'array_clasificacion' => $array_clasificacion,
                'array_nivel_administrativo' => $array_nivel_administrativo,
                'array_responsabilidad_autoridad' => $array_responsabilidad_autoridad,
                'array_cargo' => $array_cargo,
                'array_sintoma' => $array_sintoma,
                'array_causa_inmediata' => $array_causa_inmediata,
                'array_causa_basica' => $array_causa_basica,
                'array_zona_maquina' => $array_zona_maquina,
                'array_permiso_trabajo' => $array_permiso_trabajo,
                'array_politica' => $array_politica,
                'array_herramienta' => $array_herramienta,
                'array_parte' => [],
                'array_partes_hijas_defecto' => $array_partes_hijas_defecto,
                'array_partes_hijas' => $array_partes_hijas,
                'array_monitoreocondicion' => $array_monitoreocondicion,
                'array_data_teorica' => $array_data_teorica,
                'array_plan_trabajo_tarea' => $array_plan_trabajo_tarea,
                'array_data_politica' => $array_data_politica,
				'array_variable_control' => $array_variable_control,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing TareaTeorica model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    // public function actionDelete($id)
    // {
    //     $this->findModel($id)->delete();

    //     return $this->redirect(['index']);
    // }

    /**
     * Finds the TareaTeorica model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TareaTeorica the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TareaTeorica::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionConsulta_partes_accion($id_accion = null){
        try {
            if(Yii::$app->request->post() || $id_accion){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_accion = Yii::$app->request->post('id');

                $partes = TareaTeorica::find()
                    ->where("id_accion=:id_accion", [':id_accion' => $id_accion])
                ->All();

                $array = [];$array_nombre = [];
                foreach ($partes as $key => $value){
					if($value->id_parte){
						$array[$value['id_parte']] = ['id_parte' => 'P-'.$value['id_parte'], 'parte' => $value->parte->nombre];

						$parte = Parte::findOne($id_parte);
						$array_asignaciones = (new Consultas)->taxonomiaNodo($parte->attributes['id_estructura_arbol']);
						if($array_asignaciones){
							$array_asignaciones = array_reverse($array_asignaciones);
						}

						$array_nombre[$value['id_tarea_teorica']]['taxonomia'] = $array_asignaciones;
						$array_nombre[$value['id_tarea_teorica']]['parte'] = trim($value->accion->nombre).' '.trim($value->parte->nombre);
					}else{
						$array[$value['id_complemento']] = ['id_parte' => 'C-'.$value['id_complemento'], 'parte' => $value->complemento0->nombre];

						$array_nombre[$value['id_tarea_teorica']]['taxonomia'] = [];
						$array_nombre[$value['id_tarea_teorica']]['parte'] = trim($value->accion->nombre).' '.trim($value->complemento0->nombre);					
					}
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

    public function actionConsulta_acciones_parte($id_parte = null){
        try {
            if(Yii::$app->request->post() || $id_parte){
                // echo "<pre>";print_r(Yii::$app->request->post());die;

                if(Yii::$app->request->post('id'))
                    $id_parte = Yii::$app->request->post('id');


				// Cuando la tarea se creo por complemento
				if(strpos($id_parte, "C-") !== false){
					$id_parte = str_replace("C-","",$id_parte);
					$partes = TareaTeorica::find()
						->where("id_complemento=:id_complemento", [':id_complemento' => $id_parte])
					->All();
					$array = [];$array_nombre = [];
					foreach ($partes as $key => $value){
						$array[$value['id_accion']] = ['id_accion' => $value['id_accion'], 'accion' => $value->accion->nombre];

						$array_nombre[$value['id_tarea_teorica']]['taxonomia'] = [];
						$array_nombre[$value['id_tarea_teorica']]['parte'] = trim($value->accion->nombre).' '.trim($value->complemento0->nombre);
					}
				}else{
					// Cuando la tarea se creo por parte
					$id_parte = str_replace("P-","",$id_parte);
					$partes = TareaTeorica::find()
						->where("id_parte=:id_parte", [':id_parte' => $id_parte])
					->All();
					$array = [];$array_nombre = [];
					foreach ($partes as $key => $value){
						$array[$value['id_accion']] = ['id_accion' => $value['id_accion'], 'accion' => $value->accion->nombre];

						$parte = Parte::findOne($id_parte);	
						$array_asignaciones = (new Consultas)->taxonomiaNodo($parte->attributes['id_estructura_arbol']);
						if($array_asignaciones){
							$array_asignaciones = array_reverse($array_asignaciones);
						}

						$array_nombre[$value['id_tarea_teorica']]['taxonomia'] = $array_asignaciones;
						$array_nombre[$value['id_tarea_teorica']]['parte'] = trim($value->accion->nombre).' '.trim($value->parte->nombre);
					}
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

	/*
	* Consulta informacion de todas las partes 
	**/
    public function actionInformaciongeneralpartes(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			return json_encode((new Consultas)->listadoPartes($_GET['q']));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/*
	* Consulta informacion de todas las frecuencias 
	**/
    public function actionConsultafrecuencias(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $frecuencia = Frecuencia::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_frecuencia = [];
            foreach ($frecuencia as $key => $value) {
                $array_frecuencia[$value['attributes']['id_frecuencia']] = strtoupper($value['attributes']['nombre']);
            }

			return json_encode($array_frecuencia);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionCreacion_tareas(){
        try {
			// echo "<pre>";print_r(Yii::$app->request->post()); // die;
            date_default_timezone_set('America/Bogota');
            if(Yii::$app->request->post()){
				$transaction = Yii::$app->db->beginTransaction();
				$msg = '';
				switch (Yii::$app->request->post('fuente')) {
					case 'creacion':
						// Se recorre acciones elegidas por el usuario.
						foreach (json_decode(Yii::$app->request->post('acciones')) as $key_accion => $id_accion) {
							// Se recorre partes elegidas por el usuario.
							foreach (json_decode(Yii::$app->request->post('partes')) as $key_parte => $id_parte) {
								if(strpos($id_parte, "C-") !== false){
									$id_complemento = str_replace("C-", "", $id_parte);
									$id_tarea_teorica = $this->insertarTarea($id_accion, null, $id_complemento, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
									if(!$id_tarea_teorica){
										echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con el complemento'.trim($parte->attributes['nombre']).'</label>'));exit;
									}
									
									// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
									$creacion_tarea = $this->insertarTareaInfomante($id_accion, null, $id_complemento, $id_tarea_teorica);
								}else{
									$id_parte = str_replace("P-", "", $id_parte);
									// Crear cantidad tareas cuantas veces este asignada en el arbol taxonomico
									$parte = Parte::findOne($id_parte);// echo "<pre>";print_r($parte);
									$arboles = EstructuraArbol::find()
										->select('id_estructura_arbol, estructura_arbol_padre_id')
										->where("id_arbol=:id_arbol", [':id_arbol' => 3])
										->andWhere("activate=:activate", [':activate' => 1])
										->andWhere("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $parte->attributes['id_estructura_arbol']])
										->orWhere("id_estructura_arbol_clon=:id_estructura_arbol_clon AND activate=:activate", [':id_estructura_arbol_clon' => $parte->attributes['id_estructura_arbol'], ':activate' => 1])
									->All();
									foreach ($arboles as $key => $value){
										$padre = EstructuraArbol::findOne($value->estructura_arbol_padre_id);
										$id_tarea_teorica = $this->insertarTarea($id_accion, $id_parte, null, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
										if(!$id_tarea_teorica){
											echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con la parte '.trim($parte->attributes['nombre']).'</label>'));exit;
										}
									}

									// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
									$creacion_tarea = $this->insertarTareaInfomante($id_accion, $id_parte, null, $id_tarea_teorica);
								}

								// if($creacion_tarea['code'] == '-1'){
									// $transaction->rollback();
									// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
								// }
								if($creacion_tarea->code == '99'){
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
								}
							}
						}
						$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
						break;
					case 'edicion':
						$array_elegidas = [];$array_usadas = [];$array_existentes = [];

						// Si se edita una acción
						if(Yii::$app->request->post('editar') == 'accion'){
							$id_accion = json_decode(Yii::$app->request->post('acciones'))[0];

							// tareas teoricas existentes en bd
							$tarea_existente = TareaTeorica::find()
								->where("id_accion=:id_accion", [':id_accion' => $id_accion])
							->All();
							foreach ($tarea_existente as $key => $value){
								if($value['id_parte'])
									$idcomplemento = $value['id_parte'].'-P';
								if($value['id_complemento'])
									$idcomplemento = $value['id_complemento'].'-C';

								$array_existentes[$value['id_accion'].'-'.$idcomplemento] = $value['id_accion'].'-'.$idcomplemento;
							}

							// partes o complementos elegidas por el usuario
							$idcomplemento = null;
							$accion = Accion::findOne($id_accion);
							$tipo = null;
							foreach (json_decode(Yii::$app->request->post('partes')) as $key_parte => $id_parte) {							
								if(strpos($id_parte, "C-") !== false){
									$tipo = "-C";
									$idcomplemento = str_replace("C-","", $id_parte);
									$datacomplemento = Complemento::findOne($id_parte);

									// Actualizar camplemento. Por si ha cambiado nombre de parte o acción
									TareaTeorica::updateAll(['complemento' => trim($accion->attributes['nombre']).' '.trim($datacomplemento->attributes['nombre'])], 'id_accion = '.$id_accion.' AND id_complemento= '.$idcomplemento);

									// tareas teoricas incluidas en planes de mantenimiento
									$tarea_usada1 = TareaTeorica::find()
										->select('id_accion, id_complemento')
										->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
										->innerJoin('plan_trabajo', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
										->where("id_complemento=:id_complemento", [':id_complemento' => $idcomplemento])
										->groupBy('id_accion, id_complemento')
									->All();

									// tareas teoricas incluidas en tareas de mantenimiento
									$tarea_usada2 = TareaTeorica::find()
										->select('id_accion, id_complemento')
										->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
										->innerJoin('tarea', 'tarea_politica.id_tarea_politica = tarea.id_tarea_politica')
										->where("id_accion=:id_accion", [':id_accion' => $id_accion])
										->groupBy('id_accion, id_complemento')
									->All();

									foreach ($tarea_usada1 as $key => $value){
										$array_usadas[$value['id_accion'].'-'.$value['id_complemento'].$tipo] = $value['id_accion'].'-'.$value['id_complemento'].$tipo;
									}

									foreach ($tarea_usada2 as $key => $value){
										$array_usadas[$value['id_accion'].'-'.$value['id_complemento'].$tipo] = $value['id_accion'].'-'.$value['id_complemento'].$tipo;
									}
								}

								if(strpos($id_parte, "P-") !== false){
									$tipo = "-P";
									$idcomplemento = str_replace("P-","", $id_parte);
									$datacomplemento = Parte::findOne($id_parte);

									// Actualizar camplemento. Por si ha cambiado nombre de parte o acción
									TareaTeorica::updateAll(['complemento' => trim($accion->attributes['nombre']).' '.trim($datacomplemento->attributes['nombre'])], 'id_accion = '.$id_accion.' AND id_parte = '.$idcomplemento);

									// tareas teoricas incluidas en planes de mantenimiento
									$tarea_usada1 = TareaTeorica::find()
										->select('id_accion, id_parte')
										->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
										->innerJoin('plan_trabajo', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
										->where("id_parte=:id_parte", [':id_parte' => $idcomplemento])
										->groupBy('id_accion, id_parte')
									->All();

									// tareas teoricas incluidas en tareas de mantenimiento
									$tarea_usada2 = TareaTeorica::find()
										->select('id_accion, id_parte')
										->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
										->innerJoin('tarea', 'tarea_politica.id_tarea_politica = tarea.id_tarea_politica')
										->where("id_accion=:id_accion", [':id_accion' => $id_accion])
										->groupBy('id_accion, id_parte')
									->All();

									foreach ($tarea_usada1 as $key => $value){
										$array_usadas[$value['id_accion'].'-'.$value['id_parte'].$tipo] = $value['id_accion'].'-'.$value['id_parte'].$tipo;
									}

									foreach ($tarea_usada2 as $key => $value){
										$array_usadas[$value['id_accion'].'-'.$value['id_parte'].$tipo] = $value['id_accion'].'-'.$value['id_parte'].$tipo;
									}
								}

								$array_elegidas[$id_accion.'-'.$idcomplemento.$tipo] = $id_accion.'-'.$idcomplemento.$tipo;
							}

							$array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
							$array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);

							// echo "<pre>array_existentes: ";print_r($array_existentes);
							// echo "<pre>array_elegidas: ";print_r($array_elegidas);
							// echo "<pre>array_usadas: ";print_r($array_usadas);
							// echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
							// echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
							// die;

							// Crear tareas en infomante en caso que no existan. Se hace esto por si se crearon tareas antes de la integración.
							$count = count($array_existentes ?? []);
							if($count > 0){
								foreach ($array_existentes as $key => $value) {
									$datos = explode('-', $value);

									if($datos[2] == 'C')
										$id_tarea_teorica = TareaTeorica::findOne(['id_accion' => $datos[0],'id_complemento' => $datos[1]]);
									if($datos[2] == 'P')
										$id_tarea_teorica = TareaTeorica::findOne(['id_accion' => $datos[0],'id_parte' => $datos[1]]);

									// Se crea tarea si no existe en infomante. En el metodo se valida si esta disponible el WS
									$creacion_tarea = $this->insertarTareaInfomante($datos[0], null, $datos[1], $id_tarea_teorica->attributes['id_tarea_teorica']);
									// if($creacion_tarea['code'] == '-1'){
										// $transaction->rollback();
										// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
									// }
									if($creacion_tarea->code == '99'){
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
									}
								}
							}

							// Recorrer asignaciones de la parte en el arbol taxonomico. Por si hay clonaciones
							$count1 = count($array_crear ?? []);
							$count2 = count($array_borrar ?? []);
							if($count1 == 0 && $count2 == 0){
								foreach ($array_elegidas as $tar => $tareas) {
									$datos = explode('-', $tareas);
									if($datos[2] == 'P'){
										$parte = Parte::findOne($datos[1]);
										$arboles = EstructuraArbol::find()
											->select('id_estructura_arbol, estructura_arbol_padre_id')
											->where("id_arbol=:id_arbol", [':id_arbol' => 3])
											->andWhere("activate=:activate", [':activate' => 1])
											->andWhere("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $parte->attributes['id_estructura_arbol']])
											->orWhere("id_estructura_arbol_clon=:id_estructura_arbol_clon AND activate=:activate", [':id_estructura_arbol_clon' => $parte->attributes['id_estructura_arbol'], ':activate' => 1])
										->All();
										foreach ($arboles as $key => $value){
											// echo "\n==========>$value->id_estructura_arbol";
											// Verificar que la tarea no exista para su respectiva creacion
											$existencia_tarea = TareaTeorica::findOne(['id_estructura_arbol' => $value->id_estructura_arbol]);
											// print_r($existencia_tarea);
											if(!$existencia_tarea){
												$padre = EstructuraArbol::findOne($value->estructura_arbol_padre_id);
												$id_tarea_teorica = $this->insertarTarea($datos[0], $datos[1], null, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
												if(!$id_tarea_teorica){
													echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con la parte '.trim($nombre_parte).'</label>'));exit;
												}

												// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
												$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica);
												// if($creacion_tarea['code'] == '-1'){
													// $transaction->rollback();
													// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
												// }
												if($creacion_tarea->code == '99'){
													$transaction->rollback();
													echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
												}
											}
										}
									}
								}
							}

							$count = count($array_crear ?? []);
							if($count > 0){
								foreach ($array_crear as $key => $value) {
								   $datos = explode('-', $value);
								   
									if($datos[2] == 'P'){
										// Crear cantidad tareas cuantas veces este asignada en el arbol taxonomico
										$parte = Parte::findOne($datos[1]);
										$arboles = EstructuraArbol::find()
											->select('id_estructura_arbol, estructura_arbol_padre_id')
											->where("id_arbol=:id_arbol", [':id_arbol' => 3])
											->andWhere("activate=:activate", [':activate' => 1])
											->andWhere("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $parte->attributes['id_estructura_arbol']])
											->orWhere("id_estructura_arbol_clon=:id_estructura_arbol_clon", [':id_estructura_arbol_clon' => $parte->attributes['id_estructura_arbol']])
										->All();
										foreach ($arboles as $key => $value){
											$padre = EstructuraArbol::findOne($value->estructura_arbol_padre_id);
											$id_tarea_teorica = $this->insertarTarea($datos[0], $datos[1], null, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
											if(!$id_tarea_teorica){
												echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con la parte '.trim($parte->attributes['nombre']).'</label>'));exit;
											}
										}
									}else{
										$complemento = Complemento::findOne($datos[1]);
										$id_tarea_teorica = $this->insertarTarea($datos[0], null, $datos[1], null, null, $transaction);
										if(!$id_tarea_teorica){
											echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con el complemento '.trim($complemento->attributes['nombre']).'</label>'));exit;
										}
									}

									// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
									$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica);
									// if($creacion_tarea['code'] == '-1'){
										// $transaction->rollback();
										// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
									// }
									if($creacion_tarea->code == '99'){
										$transaction->rollback();
										echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
									}
								}

								$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
							}

							$count = count($array_borrar ?? []);
							if($count > 0){
								foreach ($array_borrar as $key => $value) {
									$datos = explode('-', $value);

									if($datos[2] == 'P'){
										$tareas = TareaPolitica::find()
											->innerJoin('tarea_teorica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_teorica.activate = 1')
											->andWhere(['=', 'id_accion', $datos[0]])
											->andWhere(['=', 'id_parte',  $datos[1]])
										->All();
									}else{
										$tareas = TareaPolitica::find()
											->innerJoin('tarea_teorica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_teorica.activate = 1')
											->andWhere(['=', 'id_accion', $datos[0]])
											->andWhere(['=', 'id_complemento',  $datos[1]])
										->All();
									}

									foreach ($tareas as $key => $value){
										TareaPoliticaFrecuencia::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										SintomaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										CausaBasicaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										CausaInmediataTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										ZonaMaquinaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										PermisoTrabajoTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										TareaPoliticaMonitoreoCondicion::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										$documentos = Documento::find()
											->Where(['=', 'id_tarea_politica', $value['id_tarea_politica']])
										->All();
										foreach ($documentos as $id_doc => $doc){
											if(file_exists("uploads/tareas/{$doc['nombre']}")) {
												if (!unlink("uploads/tareas/{$doc['nombre']}")){
													echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo soporte frecuencia'));
													$transaction->rollback();
												}
											}
										}
										Documento::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
										TareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);

										TareaTeoricaNivelAdmin::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
										HerramientaTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
										ResponsabilidadAutoridadTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
										TareaTeoricaCargo::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
										$documentos = Documento::find()
											->Where(['=', 'id_tarea_teorica', $value['id_tarea_teorica']])
										->All();
										foreach ($documentos as $id_doc => $doc){
											if(file_exists("uploads/tareas/{$doc['nombre']}")) {
												if (!unlink("uploads/tareas/{$doc['nombre']}")){
													echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo plan trabajo'));
													$transaction->rollback();
												}
											}
										}
										Documento::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
										TareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);

										$msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
									}
								}
							}
						}
						
						// Si se edita una parte o complemento
						if(Yii::$app->request->post('editar') == 'parte'){							
							$id_parte = json_decode(Yii::$app->request->post('partes'))[0];

							if(strpos($id_parte, "C-") !== false){
								$id_parte = str_replace("C-","", $id_parte);
								// tareas teoricas existentes en bd
								$tarea_existente = TareaTeorica::find()
									->where("id_complemento=:id_complemento", [':id_complemento' => $id_parte])
								->All();
								foreach ($tarea_existente as $key => $value){
									$array_existentes[$value['id_accion'].'-'.$value['id_complemento']] = $value['id_accion'].'-'.$value['id_complemento'];
								}

								// acciones elegidas por el usuario
								foreach (json_decode(Yii::$app->request->post('acciones')) as $key_accion => $id_accion) {
									$array_elegidas[$id_accion.'-'.$id_parte] = $id_accion.'-'.$id_parte;

									// Actualizar camplemento. Por si ha cambiado nombre de parte o acción
									$accion = Accion::findOne($id_accion);
									$complemento = Complemento::findOne($id_parte);
									TareaTeorica::updateAll(['complemento' => trim($accion->attributes['nombre']).' '.trim($complemento->attributes['nombre'])], 'id_accion = '.$id_accion.' AND id_complemento = '.$id_parte);
								}
								
								// tareas teoricas incluidas en planes de mantenimiento
								$tarea_usada = TareaTeorica::find()
									->select('id_accion, id_complemento')
									->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
									->innerJoin('plan_trabajo', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
									->where("id_complemento=:id_complemento", [':id_complemento' => $id_parte])
									->groupBy('id_accion, id_complemento')
								->All();
								foreach ($tarea_usada as $key => $value){
									$array_usadas[$value['id_accion'].'-'.$value['id_complemento']] = $value['id_accion'].'-'.$value['id_complemento'];
								}						

								// tareas teoricas incluidas en tareas de mantenimiento
								$tarea_usada = TareaTeorica::find()
									->select('id_accion, id_complemento')
									->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
									->innerJoin('tarea', 'tarea_politica.id_tarea_politica = tarea.id_tarea_politica')
									->where("id_complemento=:id_complemento", [':id_complemento' => $id_parte])
									->groupBy('id_accion, id_complemento')
								->All();
								foreach ($tarea_usada as $key => $value){
									$array_usadas[$value['id_accion'].'-'.$value['id_complemento']] = $value['id_accion'].'-'.$value['id_complemento'];
								}

								$array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
								$array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);


								// echo "<pre>array_existentes: ";print_r($array_existentes);
								// echo "<pre>array_elegidas: ";print_r($array_elegidas);
								// echo "<pre>array_usadas: ";print_r($array_usadas);
								// echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
								// echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
								// die;

								// Crear tareas en infomante en caso que no existan. Se hace esto por si se crearon tareas antes de la integración.
								$count = count($array_existentes ?? []);
								if($count > 0){
									foreach ($array_existentes as $key => $value) {
									   $datos = explode('-', $value);
										$id_tarea_teorica = TareaTeorica::findOne(['id_accion' => $datos[0],'id_complemento' => $datos[1]]);
										// Se crea tarea si no existe en infomante. En el metodo se valida si esta disponible el WS
										$creacion_tarea = $this->insertarTareaInfomante($datos[0], null, $datos[1], $id_tarea_teorica->attributes['id_tarea_teorica']);
										// if($creacion_tarea['code'] == '-1'){
											// $transaction->rollback();
											// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
										// }
										if($creacion_tarea->code == '99'){
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
										}
									}
								}

								$count = count($array_crear ?? []);
								if($count > 0){
									foreach ($array_crear as $key => $value) {
									   $datos = explode('-', $value);

										$complemento = Complemento::findOne($datos[1]);
										$id_tarea_teorica = $this->insertarTarea($datos[0], null, $datos[1], null, null, $transaction);
										if(!$id_tarea_teorica){
											echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con el complemento '.trim($complemento->attributes['nombre']).'</label>'));exit;
										}

										// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
										$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica);
										// if($creacion_tarea['code'] == '-1'){
											// $transaction->rollback();
											// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
										// }
										if($creacion_tarea->code == '99'){
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
										}
									}

									$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
								}

								$count = count($array_borrar ?? []);
								if($count > 0){
									foreach ($array_borrar as $key => $value) {
										$datos = explode('-', $value);

										$tareas = TareaPolitica::find()
											->innerJoin('tarea_teorica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_teorica.activate = 1')
											->andWhere(['=', 'id_accion', $datos[0]])
											->andWhere(['=', 'id_complemento',  $datos[1]])
										->All();
										foreach ($tareas as $key => $value){
											TareaPoliticaFrecuencia::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											SintomaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											CausaBasicaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											CausaInmediataTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											ZonaMaquinaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											PermisoTrabajoTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											TareaPoliticaMonitoreoCondicion::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											$documentos = Documento::find()
												->Where(['=', 'id_tarea_politica', $value['id_tarea_politica']])
											->All();
											foreach ($documentos as $id_doc => $doc){
												if(file_exists("uploads/tareas/{$doc['nombre']}")) {
													if (!unlink("uploads/tareas/{$doc['nombre']}")){
														echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo soporte frecuencia'));
														$transaction->rollback();
													}
												}
											}
											Documento::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											TareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);

											TareaTeoricaNivelAdmin::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											HerramientaTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											ResponsabilidadAutoridadTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											TareaTeoricaCargo::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											$documentos = Documento::find()
												->Where(['=', 'id_tarea_teorica', $value['id_tarea_teorica']])
											->All();
											foreach ($documentos as $id_doc => $doc){
												if(file_exists("uploads/tareas/{$doc['nombre']}")) {
													if (!unlink("uploads/tareas/{$doc['nombre']}")){
														echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo plan trabajo'));
														$transaction->rollback();
													}
												}
											}
											Documento::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											TareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);

											$msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
										}
									}
								}
							}else{
								$id_parte = str_replace("P-","", $id_parte);
								// tareas teoricas existentes en bd
								$tarea_existente = TareaTeorica::find()
									->where("id_parte=:id_parte", [':id_parte' => $id_parte])
								->All();
								foreach ($tarea_existente as $key => $value){
									$array_existentes[$value['id_accion'].'-'.$value['id_parte']] = $value['id_accion'].'-'.$value['id_parte'];
								}

								// acciones elegidas por el usuario
								foreach (json_decode(Yii::$app->request->post('acciones')) as $key_accion => $id_accion) {
									$array_elegidas[$id_accion.'-'.$id_parte] = $id_accion.'-'.$id_parte;

									// Actualizar camplemento. Por si ha cambiado nombre de parte o acción
									$accion = Accion::findOne($id_accion);
									$parte = Parte::findOne($id_parte);
									TareaTeorica::updateAll(['complemento' => trim($accion->attributes['nombre']).' '.trim($parte->attributes['nombre'])], 'id_accion = '.$id_accion.' AND id_parte = '.$id_parte);
								}

								// tareas teoricas incluidas en planes de mantenimiento
								$tarea_usada = TareaTeorica::find()
									->select('id_accion, id_parte')
									->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
									->innerJoin('plan_trabajo', 'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica')
									->where("id_parte=:id_parte", [':id_parte' => $id_parte])
									->groupBy('id_accion, id_parte')
								->All();
								foreach ($tarea_usada as $key => $value){
									$array_usadas[$value['id_accion'].'-'.$value['id_parte']] = $value['id_accion'].'-'.$value['id_parte'];
								}

								// tareas teoricas incluidas en tareas de mantenimiento
								$tarea_usada = TareaTeorica::find()
									->select('id_accion, id_parte')
									->innerJoin('tarea_politica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica')
									->innerJoin('tarea', 'tarea_politica.id_tarea_politica = tarea.id_tarea_politica')
									->where("id_parte=:id_parte", [':id_parte' => $id_parte])
									->groupBy('id_accion, id_parte')
								->All();
								foreach ($tarea_usada as $key => $value){
									$array_usadas[$value['id_accion'].'-'.$value['id_parte']] = $value['id_accion'].'-'.$value['id_parte'];
								}

								$array_crear = array_diff($array_elegidas, $array_existentes, $array_usadas);
								$array_borrar = array_diff($array_existentes, $array_elegidas, $array_usadas);

								// echo "<pre>array_existentes: ";print_r($array_existentes);
								// echo "<pre>array_elegidas: ";print_r($array_elegidas);
								// echo "<pre>array_usadas: ";print_r($array_usadas);
								// echo "<pre>array_crear: ".count($array_crear);print_r($array_crear);
								// echo "<pre>array_borrar: ".count($array_borrar);print_r($array_borrar);
								// die;

								// Crear tareas en infomante en caso que no existan. Se hace esto por si se crearon tareas antes de la integración.
								$count = count($array_existentes ?? []);
								if($count > 0){
									foreach ($array_existentes as $key => $value) {
									    $datos = explode('-', $value);
										$id_tarea_teorica = TareaTeorica::findOne(['id_accion' => $datos[0],'id_parte' => $datos[1]]);
										// Se crea tarea si no existe en infomante. En el metodo se valida si esta disponible el WS
										$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica->attributes['id_tarea_teorica']);
										// if($creacion_tarea['code'] == '-1'){
											// $transaction->rollback();
											// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
										// }
										if($creacion_tarea->code == '99'){
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
										}
									}
								}


								// Recorrer asignaciones de la parte en el arbol taxonomico. Por si hay clonaciones
								$count1 = count($array_crear ?? []);
								$count2 = count($array_borrar ?? []);
								if($count1 == 0 && $count2 == 0){
									$parte = Parte::findOne($id_parte);// echo "<pre>";print_r($parte->nombre);
									$arboles = EstructuraArbol::find()
										->select('id_estructura_arbol, estructura_arbol_padre_id')
										->where("id_arbol=:id_arbol", [':id_arbol' => 3])
										->andWhere("activate=:activate", [':activate' => 1])
										->andWhere("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $parte->attributes['id_estructura_arbol']])
										->orWhere("id_estructura_arbol_clon=:id_estructura_arbol_clon AND activate=:activate", [':id_estructura_arbol_clon' => $parte->attributes['id_estructura_arbol'], ':activate' => 1])
									->All();
									foreach ($arboles as $key => $value){
										// echo "\n==========>$value->id_estructura_arbol";
										// Verificar que la tarea no exista para su respectiva creacion
										$existencia_tarea = TareaTeorica::findOne(['id_estructura_arbol' => $value->id_estructura_arbol]);
										// print_r($existencia_tarea);
										if(!$existencia_tarea){
											foreach ($array_elegidas as $tar => $tareas) {
												$datos = explode('-', $tareas);
												$padre = EstructuraArbol::findOne($value->estructura_arbol_padre_id);
												$id_tarea_teorica = $this->insertarTarea($datos[0], $datos[1], null, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
												if(!$id_tarea_teorica){
													echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con la parte '.trim($nombre_parte).'</label>'));exit;
												}

												// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
												$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica);
												// if($creacion_tarea['code'] == '-1'){
													// $transaction->rollback();
													// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
												// }
												if($creacion_tarea->code == '99'){
													$transaction->rollback();
													echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
												}
											}
										}
									}
								}

								$count = count($array_crear ?? []);
								if($count > 0){
									foreach ($array_crear as $key => $value) {
									   $datos = explode('-', $value);

										// Crear cantidad tareas cuantas veces este asignada en el arbol taxonomico
										$parte = Parte::findOne($datos[1]);
										$arboles = EstructuraArbol::find()
											->select('id_estructura_arbol, estructura_arbol_padre_id')
											->where("id_arbol=:id_arbol", [':id_arbol' => 3])
											->andWhere("activate=:activate", [':activate' => 1])
											->andWhere("id_estructura_arbol=:id_estructura_arbol", [':id_estructura_arbol' => $parte->attributes['id_estructura_arbol']])
											->orWhere("id_estructura_arbol_clon=:id_estructura_arbol_clon", [':id_estructura_arbol_clon' => $parte->attributes['id_estructura_arbol']])
										->All();
										foreach ($arboles as $key => $value){
											$padre = EstructuraArbol::findOne($value->estructura_arbol_padre_id);
											$id_tarea_teorica = $this->insertarTarea($datos[0], $datos[1], null, $value['id_estructura_arbol'], $padre->attributes['nombre'], $transaction);
											if(!$id_tarea_teorica){
												echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la tarea con la parte '.trim($parte->attributes['nombre']).'</label>'));exit;
											}
										}

										// Se crea tarea en infomante. En el metodo se valida si esta disponible el WS
										$creacion_tarea = $this->insertarTareaInfomante($datos[0], $datos[1], null, $id_tarea_teorica);
										// if($creacion_tarea['code'] == '-1'){
											// $transaction->rollback();
											// echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea['msg'].'</label>'));exit;
										// }
										if($creacion_tarea->code == '99'){
											$transaction->rollback();
											echo json_encode(array('success' => 0, 'msg' => '<label>'.$creacion_tarea->response.'</label>'));exit;
										}
									}

									$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
								}		

								$count = count($array_borrar ?? []);
								if($count > 0){
									foreach ($array_borrar as $key => $value) {
										$datos = explode('-', $value);

										$tareas = TareaPolitica::find()
											->innerJoin('tarea_teorica', 'tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica and tarea_teorica.activate = 1')
											->andWhere(['=', 'id_accion', $datos[0]])
											->andWhere(['=', 'id_parte',  $datos[1]])
										->All();
										foreach ($tareas as $key => $value){
											TareaPoliticaFrecuencia::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											SintomaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											CausaBasicaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											CausaInmediataTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											ZonaMaquinaTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											PermisoTrabajoTareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											TareaPoliticaMonitoreoCondicion::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											$documentos = Documento::find()
												->Where(['=', 'id_tarea_politica', $value['id_tarea_politica']])
											->All();
											foreach ($documentos as $id_doc => $doc){
												if(file_exists("uploads/tareas/{$doc['nombre']}")) {
													if (!unlink("uploads/tareas/{$doc['nombre']}")){
														echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo soporte frecuencia'));
														$transaction->rollback();
													}
												}
											}
											Documento::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);
											TareaPolitica::deleteAll('id_tarea_politica=:id_tarea_politica', [':id_tarea_politica' =>  $value['id_tarea_politica']]);

											TareaTeoricaNivelAdmin::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											HerramientaTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											ResponsabilidadAutoridadTareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											TareaTeoricaCargo::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											$documentos = Documento::find()
												->Where(['=', 'id_tarea_teorica', $value['id_tarea_teorica']])
											->All();
											foreach ($documentos as $id_doc => $doc){
												if(file_exists("uploads/tareas/{$doc['nombre']}")) {
													if (!unlink("uploads/tareas/{$doc['nombre']}")){
														echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo plan trabajo'));
														$transaction->rollback();
													}
												}
											}
											Documento::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);
											TareaTeorica::deleteAll('id_tarea_teorica=:id_tarea_teorica', [':id_tarea_teorica' =>  $value['id_tarea_teorica']]);

											$msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
										}
									}
								}
							}
						}

						$count1 = count($array_crear ?? []);
						$count2 = count($array_borrar ?? []);
						if($count1 == 0 && $count2 == 0){
							$msg = '<label>Se guardó correctamente sin cambios<br><span class="text-danger" style="font-size:0.7em"><em>las tarea usadas no se pueden borrar (tareas ordenes de trabajo o planes de mantenimiento)</em></span></label>';
						}

						if($count1 > 0 && $count2 == 0){
							$msg = '<label>Se creo la(s) tarea(s) correctamente</label>';
						}

						if($count1 == 0 && $count2 > 0){
							$msg = '<label>Se eliminó la(s) tarea(s) correctamente</label>';
						}

						if($count1 > 0 && $count2 > 0){
							$msg = '<label>Se crea y elimina tarea(s) correctamente</label>';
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
                echo json_encode(array('success' => 0, 'msg' => '<label>No se envió información para crear tareas</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			$transaction->rollback();
        }
    }

	/**
     * Inserta tarea teorica.
     * @return id tarea teorica creada
	**/
    public function insertarTarea($id_accion, $id_parte = null, $id_complemento = null, $id_estructura_arbol=null, $padre, $transaction){
        try {
			date_default_timezone_set('America/Bogota');
			$accion = Accion::findOne($id_accion);

			if($id_parte){
				$parte = Parte::findOne($id_parte);
			}else{
				$parte = Complemento::findOne($id_complemento);
			}

			$model = new TareaTeorica();
			$model->ejecuciones = 1;
			$model->usuario_id = Yii::$app->user->id;
			$model->fecha_creacion = date('Y-m-d H:i:s');
			$model->activate = 1;
			$model->id_accion = $id_accion;
			$model->id_ejecucion = 1;
			$model->id_tipo_tarea = 1;
			$model->actividad = 0;

			if($id_parte)
				$model->id_parte = $id_parte;

			if($id_complemento)
				$model->id_complemento = $id_complemento;
			
			$model->complemento = trim($accion->attributes['nombre']).' '.trim($parte->attributes['nombre']);
			$model->id_clasificacion = 1;
			$model->tiempo_ejecucion = '00:00:00';
			$model->tiempo_desplazamiento = '00:00:00';
			$model->id_estructura_arbol = $id_estructura_arbol;
			$model->nodo_padre = $padre;
			if(!$model->save()){
				Yii::error('No se pudo crear la tarea teorica con parte '. $parte->nombre . print_r($model->getErrors(), true), "error", "application.controller.TareaTeoricaController");
				$transaction->rollback();
			}else{
				$model_tarea_politica = new TareaPolitica();
				$model_tarea_politica->ejecuciones = 1;
				$model_tarea_politica->usuario_id = Yii::$app->user->id;
				$model_tarea_politica->fecha_creacion = date('Y-m-d H:i:s');
				$model_tarea_politica->activate = 1;
				$model_tarea_politica->id_tarea_teorica = $model->id_tarea_teorica;
				$model_tarea_politica->id_politica = 1;
				if(!$model_tarea_politica->save()){
					Yii::error('No se pudo crear la tarea con parte '. $parte->nombre . print_r($model_tarea_politica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
					$transaction->rollback();
				}
				// Asignar id_tarea_teorica en campo código.
				TareaTeorica::updateAll(['codigo' => $model->id_tarea_teorica], 'id_tarea_teorica = '.$model->id_tarea_teorica);
			}
			
			return $model->id_tarea_teorica;
	    } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
     * Inserta tarea teorica en infomante solo si la variable del WS existe.
     * @return id tarea teorica creada
	**/
    public function insertarTareaInfomante($id_accion, $id_parte = null, $id_complemento = null, $id_tarea_teorica){
		try {
			if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
				
				
				
				// // Validar disponibilidad WS infomante
				// $objetos = new FuncionesController();
				// $resp = json_decode($objetos->disponibilidadWS());
				// // echo "<pre>";print_r($resp);
				// if($resp->success == 0){
					// Yii::error($resp->msg, "error", "application.controller.VehiculoController");
					// return (array('code' => '-1', 'msg' => $resp->msg));
				// }
				
				
				
				
				
				
				$accion = Accion::findOne($id_accion);
				if($id_parte){
					$parte = Parte::findOne($id_parte);
				}else{
					$parte = Complemento::findOne($id_complemento);
				}

				$parametros = [
					'id_empresa' => Yii::$app->params['id_empresa_infomante'],
					'tabla' => 'tarea',
					'data' => [
						'accion' => $accion->attributes['codigo'],
						'codigo' => $id_tarea_teorica,
						'nombre' => TRIM($accion->attributes['nombre']).' '.TRIM($parte->attributes['nombre']),
					],
				];

				$soapURL = Yii::$app->params['consumo_ws_infomante'];
				$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
				$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$client->__setSoapHeaders($header);
				$result = json_decode($client->getCrearbasicas($parametros));
				// echo "<pre>result";print_r($result);die;
				return $result;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }		
	}

    public function actionEdicionasignacion(){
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
                if($value['url'] == 'vehiculo')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error unauthorized user access',
                ]);
            }

			if(Yii::$app->request->post('id_parte')){
				Yii::$app->session->open();
				Yii::$app->session['id_accion'] = null;
				$id_accion = Yii::$app->session['id_accion'];

				Yii::$app->session['id_parte'] = Yii::$app->request->post('id_parte');
				$id_parte = Yii::$app->request->post('id_parte');

				Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
				$nombre = Yii::$app->request->post('nombre');
			}
			
			if(Yii::$app->session['id_parte']){
				$id_parte = Yii::$app->session['id_parte'];
				Yii::$app->session['id_accion'] = null;
				$nombre = Yii::$app->session['nombre'];
			}			

			if(Yii::$app->request->post('id_accion')){
				Yii::$app->session->open(); 
				Yii::$app->session['id_accion'] = Yii::$app->request->post('id_accion');
				$id_accion = Yii::$app->request->post('id_accion');

				Yii::$app->session['id_parte'] = null;
				$id_parte = Yii::$app->session['id_parte'];

				Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
				$nombre = Yii::$app->request->post('nombre');
			}

			if(Yii::$app->session['id_accion']){
				Yii::$app->session['id_parte'] = null;
				$id_accion = Yii::$app->session['id_accion'];
				$nombre = Yii::$app->session['nombre'];
			}
			
            if($id_parte){
				$searchModelAccion = new AccionSearch();
				$searchModelAccion->activate = 1;
				$dataProviderAccion = $searchModelAccion->search(Yii::$app->request->queryParams);
				// $dataProviderAccion->pagination->pageSize = 3;
				$titulo = 'Edición Asociación Acciones';
            }
			
			if($id_accion){
				$searchModelParte = new ParteComplementoSearch();
				// $searchModelParte = new ParteSearch();
				// $searchModelParte->activate = 1;
				$dataProviderParte = $searchModelParte->search(Yii::$app->request->queryParams);
				$titulo = 'Edición Asociación Partes';
			}

			// Se obtiene areas
			$area = Area::find()
				->select('area.id_area, codigo, UPPER(nombre) AS nombre')
				->where("activate=:activate", [':activate' => 1])
				->orderBy('nombre')
			->All();
			$array_areas = [];
			foreach ($area as $key => $value) {
				$array_areas[$value->id_area] = TRIM($value->nombre);
			}

            $model = new TareaTeorica();
            return $this->render('edicionAsignaciones', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelAccion' => isset($searchModelAccion)?$searchModelAccion:null,
                'dataProviderAccion' => isset($dataProviderAccion)?$dataProviderAccion:null,			
				'id_parte' => isset($id_parte)?$id_parte:null,
                'searchModelParte' => isset($searchModelParte)?$searchModelParte:'',
                'dataProviderParte' => isset($dataProviderParte)?$dataProviderParte:'',
				'id_accion' => isset($id_accion)?$id_accion:null,
				'nombre' => $nombre,
				'array_areas' => $array_areas,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVercaracterizacion(){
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

            // echo "<pre>";print_r(Yii::$app->request->get());die('------------');

            $model = TareaTeorica::findOne(['id_tarea_teorica' => Yii::$app->request->get('id_tarea')]);

			$array_data_teorica = [];
            if(isset($model->tareaTeoricaNivelAdmins[0])){
                $array_data_teorica['id_nivel_administrativo'] = $model->tareaTeoricaNivelAdmins[0]['attributes']['id_nivel_administrativo'];
            }

            if(isset($model->responsabilidadAutoridadTareaTeoricas[0])){
                $array_data_teorica['resp_auto'] = $model->responsabilidadAutoridadTareaTeoricas[0]['attributes']['id_responsabilidad_autoridad'];
            }

			$array_data_teorica['id_tipo_seguridad_componente'] = $model->tipoSeguridadComponente->nombre;
			$array_data_teorica['tipo_cumplimiento'] = Yii::$app->params['tipo_cumplimiento'][$model->tipo_cumplimiento];

			$AgrupadorTareas = AgrupadorTareas::find()
				->select('nombre')
				->andwhere(['IN','id_agrupador_tareas',explode(',', $model->agrupacion_tarea)])
			->all();
            foreach ($AgrupadorTareas as $key => $value) {
				// echo "<pre>";print_r($value->nombre);
                $array_data_teorica['agrupacion_tarea'][] = $value->nombre;
            }

            $array_data_teorica['clasificacion'] = $model->id_clasificacion;

            foreach ($model->tareaTeoricaCargos as $key => $value) {
                if($value->activate == 1)
                    $array_data_teorica['cargo'][] = $value->id_cargo;
            }

            foreach ($model->herramientaTareaTeoricas as $key => $value) {
                if($value->activate == 1)
                    $array_data_teorica['herramienta'][] = $value->id_herramienta;
            }

            $array_data_politica = [];
            foreach ($model->tareaPoliticas as $key => $value) {
                if($value->activate == 1){
                    $array_data_politica['id_politica'] = $value->id_politica;
                    $array_data_politica['tipo_politica'] = $value->tipoPolitica->id_tipo_politica;
                    $array_data_politica['ejecuciones'] = $value->ejecuciones; 
                }
            }
            
            $model_politica = TareaPolitica::findOne(['id_tarea_teorica' => $model->id_tarea_teorica]);
            if($model_politica){
                foreach ($model_politica->tareaPoliticaFrecuencias as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['frecuencia'] = $value->id_frecuencia;
                        $array_data_politica['frecuencia_min'] = $value->id_frecuencia_min;
                        $array_data_politica['frecuencia_max'] = $value->id_frecuencia_max;
                        $array_data_politica['frecuencia_esp'] = $value->id_frecuencia_esp;
                    }
                }

                foreach ($model_politica->sintomaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['sintoma'][] = $value->id_sintoma;
                    }
                }

                foreach ($model_politica->causaInmediataTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['caus_inme'][] = $value->id_causa_inmediata;
                    }
                }

                foreach ($model_politica->causaBasicaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['caus_basi'][] = $value->id_causa_basica;
                    }
                }

                foreach ($model_politica->zonaMaquinaTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['zona_maqu'][] = $value->id_zona_maquina;
                    }
                }

                foreach ($model_politica->permisoTrabajoTareaPoliticas as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['perm_trab'][] = $value->id_permiso_trabajo;
                    }
                }

				foreach ($model_politica->tareaPoliticaMonitoreoCondicions as $key => $value) {
                    if($value->activate == 1){
                        $array_data_politica['herr_metr'][] = $value->monitoreoCondicion->nombre;
                    }
                }
            }

            $PlanTrabajoTarea = PlanTrabajoTarea::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_plan_trabajo_tarea = [];
            foreach ($PlanTrabajoTarea as $key => $value) {
                $array_plan_trabajo_tarea[$value['attributes']['id_plan_trabajo_tarea']] = $value['attributes']['nombre'];
            }


			foreach ($model->planTrabajoTareaTareaTeoricas as $key => $value) {
				if($value->activate == 1)
					$array_data_teorica['plan_trabajo'] = $value->id_plan_trabajo_tarea_tarea_teorica;
			}

            // Documentos cargados
            $model_documento = Documento::find()
                ->where("id_plan_trabajo_tarea=:id_plan_trabajo_tarea OR id_tarea_politica=:id_tarea_politica", [":id_plan_trabajo_tarea" => $array_data_teorica['plan_trabajo'], ':id_tarea_politica' => $model_politica['attributes']['id_tarea_politica']])
                ->andWhere(['=', 'activate', 1])
            ->All();
            foreach ($model_documento as $key => $value) {
                if($value->id_plan_trabajo_tarea)
                    $array_data_teorica['archivo'] = $value->nombre;
                if($value->id_tarea_politica)
                    $array_data_politica['archivo'] = $value->nombre;
            }

            $frecuencia = Frecuencia::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_frecuencia = [];
            foreach ($frecuencia as $key => $value) {
                $array_frecuencia[$value['attributes']['id_frecuencia']] = strtoupper($value['attributes']['nombre']);
            }

            $ejecucion = Ejecucion::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_ejecucion = [];
            foreach ($ejecucion as $key => $value) {
                $array_ejecucion[$value['attributes']['id_ejecucion']] = strtoupper($value['attributes']['nombre']);
            }

            $tipo_tarea = TipoTarea::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_tipo_tarea = [];
            foreach ($tipo_tarea as $key => $value) {
                $array_tipo_tarea[$value['attributes']['id_tipo_tarea']] = strtoupper($value['attributes']['nombre']);
            }

            $clasificacion = Area::find()
                ->where("activate=:activate AND default_system = 1", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_clasificacion = [];
            foreach ($clasificacion as $key => $value) {
                $array_clasificacion[$value->id_area] = strtoupper($value->nombre);
            }

            $nivel_administrativo = NivelAdministrativo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_nivel_administrativo = [];
            foreach ($nivel_administrativo as $key => $value) {
                $array_nivel_administrativo[$value['attributes']['id_nivel_administrativo']] = strtoupper($value['attributes']['nombre']);
            }

            $ResponsabilidadAutoridad = ResponsabilidadAutoridad::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_responsabilidad_autoridad = [];
            foreach ($ResponsabilidadAutoridad as $key => $value) {
                $array_responsabilidad_autoridad[$value['attributes']['id_responsabilidad_autoridad']] = strtoupper($value['attributes']['nombre']);
            }

            $cargo = Cargo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_cargo = [];
            foreach ($cargo as $key => $value) {
                $array_cargo[$value['attributes']['id_cargo']] = strtoupper($value['attributes']['nombre']);
            }

            $sintoma = Sintoma::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_sintoma = [];
            foreach ($sintoma as $key => $value) {
                $array_sintoma[$value['attributes']['id_sintoma']] = strtoupper($value['attributes']['nombre']);
            }

            $causa_inmediata = CausaInmediata::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_causa_inmediata = [];
            foreach ($causa_inmediata as $key => $value) {
                $array_causa_inmediata[$value['attributes']['id_causa_inmediata']] = strtoupper($value['attributes']['nombre']);
            }

            $causa_basica = CausaBasica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_causa_basica = [];
            foreach ($causa_basica as $key => $value) {
                $array_causa_basica[$value['attributes']['id_causa_basica']] = strtoupper($value['attributes']['nombre']);
            }

            $zona_maquina = ZonaMaquina::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_zona_maquina = [];
            foreach ($zona_maquina as $key => $value) {
                $array_zona_maquina[$value['attributes']['id_zona_maquina']] = strtoupper($value['attributes']['nombre']);
            }

            $permiso_trabajo = PermisoTrabajo::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_permiso_trabajo = [];
            foreach ($permiso_trabajo as $key => $value) {
                $array_permiso_trabajo[$value['attributes']['id_permiso_trabajo']] = strtoupper($value['attributes']['nombre']);
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $tipo_politica = TipoPolitica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_politica = [];
            foreach ($tipo_politica as $key => $value) {
                $array_tipo_politica[$value->id_tipo_politica] = strtoupper($value->nombre);
            }

            $herramienta = Herramienta::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_herramienta = [];
            foreach ($herramienta as $key => $value) {
                $array_herramienta[$value['attributes']['id_herramienta']] = [
                    'nombre' => strtoupper($value['attributes']['nombre']),
                    'tipo' => $value['attributes']['tipo'],
                ];
            }

            // echo "<pre>";print_r($array_data_teorica);
            // echo "<pre>";print_r($array_data_politica);
            // echo "<pre>";print_r($array_herramienta);die;

			$array_partes = [];
			foreach ($model->parteTareaTeoricas AS $partes_caracterizacion){
				if($partes_caracterizacion->activate == 1){
					if($partes_caracterizacion->id_parte_marca && $partes_caracterizacion->id_parte_marca<>0){
						$array_extension = ParteMarca::findOne([$partes_caracterizacion->id_parte_marca]);
						foreach ($partes_caracterizacion->parte->parteMarcas as $key => $parteMarcas) {
							if($parteMarcas->activate == 1 && $partes_caracterizacion->id_parte_marca == $parteMarcas->id_parte_marca){
								// $array_parte[trim($partes_caracterizacion->parte->referencia_inteligente).trim($array_extension->referencia_alterna)] = trim($partes_caracterizacion->parte->referencia_inteligente).' - '.trim($partes_caracterizacion->parte->nombre.' ('.trim($array_extension->referencia_alterna).')').' '.$partes_caracterizacion->cantidad;
								$array_partes[] = [
									'nombre' => trim($partes_caracterizacion->parte->referencia_inteligente).' - '.trim($partes_caracterizacion->parte->nombre.' ('.trim($array_extension->referencia_alterna).')'),
									'cantidad' => $partes_caracterizacion->cantidad,
								];
							}
						}
					}else{
						// $array_parte[trim($partes_caracterizacion->parte->referencia_inteligente)] = trim($partes_caracterizacion->parte->referencia_inteligente).' - '.trim($partes_caracterizacion->parte->nombre.' ()').' '.$partes_caracterizacion->cantidad;
						$array_partes[] = [
							'nombre' => trim($partes_caracterizacion->parte->referencia_inteligente).' - '.trim($partes_caracterizacion->parte->nombre.' ()'),
							'cantidad' => $partes_caracterizacion->cantidad,
						];
					}
				}
			}
			// echo "<pre>";print_r($array_partes);die;

			$taxonomia = (new Consultas)->taxonomiaNodo($model->id_estructura_arbol);
			if($taxonomia)
				$taxonomia = array_reverse($taxonomia);
			else
				$taxonomia = ['0' => '<b>sin taxonomía</b>', '1' => $model->complemento];

            return $this->renderAjax('VistaCaracterizacion', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'array_frecuencia' => $array_frecuencia,
                'array_ejecucion' => $array_ejecucion,
                'array_tipo_tarea' => $array_tipo_tarea,
                'array_clasificacion' => $array_clasificacion,
                'array_nivel_administrativo' => $array_nivel_administrativo,
                'array_responsabilidad_autoridad' => $array_responsabilidad_autoridad,
                'array_cargo' => $array_cargo,
                'array_sintoma' => $array_sintoma,
                'array_causa_inmediata' => $array_causa_inmediata,
                'array_causa_basica' => $array_causa_basica,
                'array_zona_maquina' => $array_zona_maquina,
                'array_permiso_trabajo' => $array_permiso_trabajo,
                'array_politica' => $array_politica,
                'array_tipo_politica' => $array_tipo_politica,
                'array_herramienta' => $array_herramienta,
                'array_asignaciones' => $taxonomia,                
                'tarea' => $model->id_tarea_teorica.' - '.strtoupper(trim($model->accion->nombre).' '.trim($model->parte->nombre)),
                'array_data_teorica' => $array_data_teorica,
                'array_data_politica' => $array_data_politica,
				'array_plan_trabajo_tarea' => $array_plan_trabajo_tarea,
				'array_partes' => $array_partes,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionBuscardesdearbol(){
        try {
			if(!Yii::$app->request->post('id_padre')){
				return json_encode(array('success' => 0, 'msg' => 'No se ha elegido una tarea'));
			}

			$Tarea = TareaPolitica::findOne(['id_tarea_politica' => Yii::$app->request->post('id_padre'),]);
			$data = [];
			if($Tarea){
				$data['tarea'] = $Tarea->tareaTeorica->attributes['complemento'];
				
				$data['tiempo ejecución'] = $Tarea->tareaTeorica->tiempo_ejecucion;				
				$data['tiempo desplazamiento'] = $Tarea->tareaTeorica->tiempo_desplazamiento;				

				$model = TipoTarea::findOne(['id_tipo_tarea' => $Tarea->tareaTeorica->attributes['id_tipo_tarea']]);
				$data['tipo tarea'] = $model->attributes['nombre'];

				$lista_valores = '';
				foreach($Tarea->tareaTeorica->tareaTeoricaNivelAdmins AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = NivelAdministrativo::findOne(['id_nivel_administrativo' => $valores->attributes['id_nivel_administrativo']]);
						$lista_valores.= $model->attributes['nombre'];
					}
				}
				$data['nivel administrativo'] = $lista_valores;				
		
				$lista_valores = '';
				foreach($Tarea->tareaTeorica->responsabilidadAutoridadTareaTeoricas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = ResponsabilidadAutoridad::findOne(['id_responsabilidad_autoridad' => $valores->attributes['id_responsabilidad_autoridad']]);
						$lista_valores.= $model->attributes['nombre'];
					}
				}
				$data['responsabilidad/autoridad'] = $lista_valores;

				$model = Area::findOne(['id_area' => $Tarea->tareaTeorica->attributes['id_clasificacion']]);
				$data['clasificación'] = $model->attributes['nombre'];

				$data['política'] = $Tarea->politica->attributes['nombre'];

				$lista_valores = '';
				foreach($Tarea->tareaPoliticaFrecuencias AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = Frecuencia::findOne(['id_frecuencia' => $valores->attributes['id_frecuencia']]);		
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['frecuencia'] = $lista_valores;			

				$data['ejecuciones'] = $Tarea->tareaTeorica->attributes['ejecuciones'];

				$lista_valores = '';
				foreach($Tarea->sintomaTareaPoliticas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = Sintoma::findOne(['id_sintoma' => $valores->attributes['id_sintoma']]);
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['síntoma Trabajo'] = $lista_valores;	

				$lista_valores = '';
				foreach($Tarea->causaBasicaTareaPoliticas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = CausaBasica::findOne(['id_causa_basica' => $valores->attributes['id_causa_basica']]);		
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['causa básica'] = $lista_valores;		

				$lista_valores = '';
				foreach($Tarea->causaInmediataTareaPoliticas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = CausaInmediata::findOne(['id_causa_inmediata' => $valores->attributes['id_causa_inmediata']]);	
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['causa Inmediata'] = $lista_valores;

				$lista_valores = '';
				foreach($Tarea->zonaMaquinaTareaPoliticas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = ZonaMaquina::findOne(['id_zona_maquina' => $valores->attributes['id_zona_maquina']]);
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['zona máquina'] = $lista_valores;				

				$lista_valores = '';
				foreach ($Tarea->tareaPoliticaMonitoreoCondicions as $key => $valores) {
                    if($valores->activate == 1){
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$valores->monitoreoCondicion->nombre."<br>";
                    }
				}
				$data['herramientas metrólogicas'] = $lista_valores;

				$lista_valores = '';
				foreach($Tarea->permisoTrabajoTareaPoliticas AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = PermisoTrabajo::findOne(['id_permiso_trabajo' => $valores->attributes['id_permiso_trabajo']]);
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['permiso Trabajo'] = $lista_valores;				

				$lista_valores = '';
				foreach($Tarea->tareaTeorica->tareaTeoricaCargos AS $valores){
					if($valores->attributes['activate'] == 1){
						$model = Cargo::findOne(['id_cargo' => $valores->attributes['id_cargo']]);
						$lista_valores.= '<span class="glyphicon glyphicon-arrow-right"></span> '.$model->attributes['nombre']."<br>";
					}
				}
				$data['cargo'] = $lista_valores;
			
				return json_encode(array('success' => 1, 'msg' => $data));
			}
			return json_encode(array('success' => 0, 'msg' => 'No se ha encontrado información de la tarea'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
    }

	public function actionVerificarhijos($id_tarea = null){
        try {
			if(Yii::$app->request->post('id_tarea') || $id_tarea){
				$id_tarea = Yii::$app->request->post('id_tarea')?Yii::$app->request->post('id_tarea'):$id_tarea;
				$id_tarea_politica = TareaPolitica::findOne(['id_tarea_teorica' => $id_tarea]);
				$hijos = TareaPolitica::find()
					->where("tarea_politica_padre_id=:tarea_politica_padre_id", [":tarea_politica_padre_id" => $id_tarea_politica->attributes['id_tarea_politica']])
				->All();
				// echo "<pre>hijos = ";print_r($hijos);
				if($hijos){
					return json_encode(array('success' => 0, 'msg' => '<label>No se puede inactivar la tarea por tener hijas</label>'));exit();
				}
				return json_encode(array('success' => 1, 'msg' => '<label>Se puede inactivar la tarea</label>'));exit();
			}
		
			return json_encode(array('success' => 0, 'msg' => '<label>No se ha encontrado información de la tarea</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }	
	}

	public function actionVerificarplanmanto(){
        try {
			if(Yii::$app->request->post('id_tarea_politica')){
				if(Yii::$app->request->post('id_politica') == 3){
					$plan_manto = PlanManto::findOne(['id_tarea_politica' => Yii::$app->request->post('id_tarea_politica'), 'activate' => 1]);
					if($plan_manto){
						return json_encode(array('success' => 0, 'msg' => '<label>No se puede cambiar de politica la tarea porque esta incluida en los planes de mantenimiento. Debe retirarla primero para poder cambiar la politica</label>'));exit();
					}
					return json_encode(array('success' => 1, 'msg' => '<label>Se puede cambiar la politica de la tarea</label>'));exit();
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionAsociaciontareagrupacion(){
        try {
			ini_set('memory_limit', '128M');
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
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			// echo "<pre>";print_r($_FILES);
			// Se realiza actualización masiva mediante plantilla excel cargada por el usuario
			if($_FILES){
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r($_FILES['file']);
				$extensiones = ['xls','xlsx'];
				$cantidad_columnas_validas = 2;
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
				
			 

				// Obtener cod variables y cod activos incluidas en el archivo
				$array_tarea = [];$array_activo = [];$array_variable_activo = [];// $array_info_activo = [];
				$lista_var_activo = [];
				foreach($array_data as $key => $data){
					$array_activo[$data[0]] = $data[0];
					$array_tarea[$data[1]] = $data[1];
					$array_variable_activo[] = [
						'CODIGO_ACTIVO' => $data[0],
						'ID_TAREA' => $data[1],
					];
				}	

				// Validar codigo de activos incluidos en el archivo
				$ActivosExistentes = Activo::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'codigo', $array_activo])
				->count();
				// echo "<pre>ActivosExistentes : ";echo $ActivosExistentes.' = '.count($array_activo);
				if($ActivosExistentes <> count($array_activo)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY ACTIVOS QUE NO EXISTEN";
				}

				// Validar id tarea incluidos en el archivo
				$TareasExistentes = TareaTeorica::find()
					->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->count();
				// echo "<pre>TareasExistentes : ";echo $TareasExistentes.' = '.count($array_tarea);
				if($TareasExistentes <> count($array_tarea)){
					$array_errores_archivo[] = "EN EL ARCHIVO HAY TAREAS QUE NO EXISTEN";
				}

				// Validar qur las acciones de las tareas esten inactivas.
				$TareasExistentes = TareaTeorica::find()
					// ->select('codigo')
					->andWhere(['=', 'activate', 1])
					->andWhere(['IN', 'id_tarea_teorica', $array_tarea])
				->All();
				foreach($TareasExistentes AS $data){
					if($data->accion->activate == 0){
						$array_errores_archivo[] = "LA ACCIÓN INCLUIDA EN LA TAREA <em class = 'text-danger'><u>".$data->id_tarea_teorica."</u></em> ESTA INACTIVA.";
					}
				}


				// echo "<pre>";print_r($array_activo);
				// echo "<pre>";print_r($array_tarea);die;

				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// Validar asignacion de tareas - activos
				foreach($array_variable_activo as $key => $data){
					$Activo = Activo::findOne(['codigo' => $data['CODIGO_ACTIVO']]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data['ID_TAREA']]);

					// Consultar si tarea ya esta asignada al activo
					$Asignaciones = PlanManto::find()
						->select('id_plan_trabajo')
						->andWhere(['=', 'activate', 1])
						->andWhere(['IN', 'id_activo', $Activo->attributes['id_activo']])
						->andWhere(['IN', 'id_tarea_politica', $Tarea->attributes['id_tarea_politica']])
					->count();
					if($Asignaciones > 0){
						$array_errores_archivo[] = "LA TAREA <em class = 'text-danger'><u>".$data['ID_TAREA']."</u></em> YA ESTA ASOCIADA AL ACTIVO <em class = 'text-danger'><u>".$data['CODIGO_ACTIVO']."</u></em>";
					}
				}

				// echo "<pre>";print_r($array_errores_archivo);
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo,
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Actualización masiva',
						'message' => json_encode($array_errores_archivo),
					]);
				}

				// echo "<pre>";print_r($array_data);die;

				// Insertar datos en bd
				foreach($array_data as $key => $data){
					$model = new PlanManto();
					$Activo = Activo::findOne(['codigo' => $data[0]]);
					$Tarea = TareaPolitica::findOne(['id_tarea_teorica' => $data[1]]);

					$model->valor_variable = 0;
					$model->fecha_inicio = date('Y-m-d H:i:s');
					$model->fecha_final = null;
					$model->usuario_id = Yii::$app->user->id;
					$model->fecha_creacion = date('Y-m-d H:i:s');
					$model->activate = 1;
					$model->id_activo = $Activo->attributes['id_activo'];
					$model->id_tarea_politica = $Tarea->attributes['id_tarea_politica'];
					$model->f_ultima_ejecucion = null;
					$model->nombre = trim($Tarea->tareaTeorica->accion->nombre).' '.(($Tarea->tareaTeorica->id_parte)?$Tarea->tareaTeorica->parte->nombre:$Tarea->tareaTeorica->complemento0->nombre);
					if(!$model->save()){
						Yii::error("No se pudo guardar la asociacion de tareas - activos: " . print_r($model->getErrors(), true), "error", "application.controller.TareaTeoricaController");
						$transaction->rollback();
						echo json_encode(array('success' => 0, 'msg' => 'Error al insertar asociación de tareas - activos'));
						exit;
					}
				}

				$transaction->commit();
			}

            $model = new TareaTeorica();
 
            // Obtener agrupadores ya usadas en tareas teoricas
            $activo = AgrupadorTareas::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_activo = [];
            foreach ($activo as $key => $value) {
                $usos = TareaTeorica::find()
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'tarea_teorica.agrupacion_tarea' ,$value->id_agrupador_tareas])
                ->count();
                $array_activo[$value->id_agrupador_tareas] = ['nombre' => strtoupper($value->nombre), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de los agrupadores en tareas
            $asociaciones_activo = TareaTeorica::find()
                ->select(['agrupacion_tarea', 'COUNT(id_tarea_teorica) AS usos'])
                ->where("agrupacion_tarea IS NOT NULL AND agrupacion_tarea <> '' AND activate = :activate",  [":activate" => 1])
                ->groupBy('agrupacion_tarea')
            ->createCommand()
            ->queryAll();
            $array_asociaciones_activo = [];
            foreach ($asociaciones_activo as $key => $value) {
                $array_asociaciones_activo[$value['agrupacion_tarea']] = ['usos' => $value['usos']];
            }

            // Obtener agrupadores ya usados en tareas
            $array_tarea = [];
            foreach ((new Consultas)->lista_tareas() as $key => $value) {
                $usos = TareaTeorica::find()
                    ->where("tarea_teorica.activate = :activate", [":activate" => 1])
                    ->andWhere(['=', 'tarea_teorica.agrupacion_tarea' ,$value->id_agrupador_tareas])
                ->count();

                $array_tarea[$value['agrupacion_tarea']] = ['padre' => strtoupper(trim($value['padre'])),'nombre' => strtoupper($value['accion'].' '.$value['parte']), 'usos' => $usos];
            }

            // Obtener numero de asociaciones de las tareas en agrupaciones tarea
            $asociaciones_tarea = TareaTeorica::find()
                ->select(['id_tarea_teorica', 'COUNT(agrupacion_tarea) AS usos'])
                ->where("activate = :activate AND agrupacion_tarea IS NOT NULL AND agrupacion_tarea <> ''", [":activate" => 1])
                ->groupBy('id_tarea_teorica')
				->createCommand()
            ->queryAll();
            $array_asociaciones_tarea = [];
            foreach ($asociaciones_tarea as $key => $value) {
                $array_asociaciones_tarea[$value['id_tarea_teorica']] = ['usos' => $value['usos']];
            }

            $searchModelActivo = new AgrupadorTareasSearch();
            $searchModelActivo->activate = 1; // Se filtra solo los que esta activos
            $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);			
			
            $searchModelTarea = new TareaTeoricaSearch();
            $searchModelTarea->activate = 1; // Se filtra solo las que esta activos
            $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);	
            // $dataProviderTarea->query->andWhere('id_clasificacion <> 1');
            // $dataProviderTarea->pagination->pageSize = 3; 
            return $this->render('asignacion', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Asociación Agrupador - Tareas',
                'searchModelActivo' => $searchModelActivo,
                'dataProviderActivo' => $dataProviderActivo,
                'searchModelTarea' => $searchModelTarea,
                'dataProviderTarea' => $dataProviderTarea,
                'array_activo' => $array_activo,
                'array_asociaciones_activo' => $array_asociaciones_activo,
                'array_tarea' => $array_tarea,
                'array_asociaciones_tarea' => $array_asociaciones_tarea,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    /**
     * Displays a single TareaTeorica model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionViewasocagrtar(){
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

            // echo "<pre>";print_r(Yii::$app->request->get());die;
            $datos = null;
            if(Yii::$app->request->get('id_agrupador_tareas')){
                $datos = $this->actionConsulta_tareas_agrupador(Yii::$app->request->get('id_agrupador_tareas'));
                $titulo = 'tareas con agrupador '.Yii::$app->request->get('nombre');
            }else{
                $datos = $this->actionConsulta_agrupadores_tarea(Yii::$app->request->get('id_tarea'));
                $titulo = 'agrupadores con tarea '.Yii::$app->request->get('nombre');
            }

            return $this->renderAjax('viewasocagrtar', [
                'id_modulo' => $id_modulo,
                'modulo' => $titulo,
                'datos' => $datos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConsulta_tareas_agrupador($id_agrupador_tareas = null){
        try {
            if(Yii::$app->request->post() || $id_agrupador_tareas){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_agrupador_tareas = Yii::$app->request->post('id');

                $AgrupadorTareas = AgrupadorTareas::findOne($id_agrupador_tareas);

                $tareas = TareaTeorica::find()
                    ->where("tarea_teorica.agrupacion_tarea=:agrupacion_tarea", [':agrupacion_tarea' => $id_agrupador_tareas])
                    ->andWhere("tarea_teorica.activate=:activate", [':activate' => 1])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($tareas as $key => $value){
                    $array[$value->id_tarea_teorica] = ['id_tarea' => $value->id_tarea_teorica, 'tarea' =>  TRIM($value->accion->nombre).' '.($value->parte->nombre?TRIM($value->parte->nombre):TRIM($value->complemento0->nombre))];

                    $array_nombre[$value->id_tarea_teorica] = (TRIM($value->accion->nombre).' '.($value->parte->nombre?TRIM($value->parte->nombre):TRIM($value->complemento0->nombre))).' <em><b>-> '.$AgrupadorTareas['attributes']['nombre'].'('.$AgrupadorTareas['attributes']['codigo'].')</b></em>';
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

    public function actionConsulta_agrupadores_tarea($id_tarea = null){
        try {
            if(Yii::$app->request->post() || $id_tarea){
                // echo "<pre>";print_r(Yii::$app->request->post());die;
                if(Yii::$app->request->post('id'))
                    $id_tarea = Yii::$app->request->post('id');

                $tarea_teorica = TareaTeorica::find()
                    ->where("tarea_teorica.id_tarea_teorica=:id_tarea_teorica", [':id_tarea_teorica' => $id_tarea])
                ->One();

                $activos = AgrupadorTareas::find()
                    ->innerJoin('tarea_teorica', 'tarea_teorica.agrupacion_tarea = agrupador_tareas.id_agrupador_tareas AND tarea_teorica.activate = 1')
                    ->where("id_tarea_teorica=:id_tarea_teorica", [':id_tarea_teorica' => $id_tarea])
                ->All();
                $array = [];$array_nombre = [];
                foreach ($activos as $key => $value){
                    $array[$value['id_agrupador_tareas']] = ['id_agrupador_tareas' => $value['id_agrupador_tareas'], 'agrupador_tareas' => $value['nombre'].'('.$value['codigo'].')'];

                    $array_nombre[$value['id_agrupador_tareas']] = $tarea_teorica['attributes']['complemento'].' <em><b>-> '.$value['nombre'].'('.$value['codigo'].')</b></em>';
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

    public function actionEdicionasociacionagrutar(){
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
            if(!isset($permisos[3])){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            if(Yii::$app->request->post('id_agrupador_tareas')){
                Yii::$app->session->open(); 
                Yii::$app->session['id_agrupador_tareas'] = Yii::$app->request->post('id_agrupador_tareas');
                $id_agrupador_tareas = Yii::$app->request->post('id_agrupador_tareas');

                Yii::$app->session['id_tarea_teorica'] = null;
                $id_tarea_teorica = Yii::$app->session['id_tarea_teorica'];

                Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }

            if(Yii::$app->session['id_agrupador_tareas']){
                Yii::$app->session['id_tarea_teorica'] = null;
                $id_agrupador_tareas = Yii::$app->session['id_agrupador_tareas'];
                $nombre = Yii::$app->session['nombre'];
            }

            if(Yii::$app->request->post('id_tarea_teorica')){
                Yii::$app->session->open();
                Yii::$app->session['id_agrupador_tareas'] = null;
                $id_agrupador_tareas = Yii::$app->session['id_agrupador_tareas'];

                Yii::$app->session['id_tarea_teorica'] = Yii::$app->request->post('id_tarea_teorica');
                $id_tarea_teorica = Yii::$app->request->post('id_tarea_teorica');

                Yii::$app->session['nombre'] = Yii::$app->request->post('nombre');
                $nombre = Yii::$app->request->post('nombre');
            }
            
            if(Yii::$app->session['id_tarea_teorica']){
                $id_tarea_teorica = Yii::$app->session['id_tarea_teorica'];
                Yii::$app->session['id_agrupador_tareas'] = null;
                $nombre = Yii::$app->session['nombre'];
            }           

            if(isset($id_tarea_teorica)){
                $searchModelActivo = new AgrupadorTareasSearch();
                $dataProviderActivo = $searchModelActivo->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Agrupador Tareas';
            }

            if(isset($id_agrupador_tareas)){
				$searchModelTarea = new TareaTeoricaSearch();
                $searchModelTarea->activate = 1; // Se filtra solo los que esta activos
                $dataProviderTarea = $searchModelTarea->search(Yii::$app->request->queryParams);
                $titulo = 'Edición Asociación Tareas';
            }

            $model = new TareaTeorica();
            return $this->render('edicionAsignacionesAgrTar', [
                'model' => $model,
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - '.$titulo,
                'searchModelActivo' => isset($searchModelActivo)?$searchModelActivo:null,
                'dataProviderActivo' => isset($dataProviderActivo)?$dataProviderActivo:null,           
                'id_tarea' => isset($id_tarea_teorica)?$id_tarea_teorica:null,
                'searchModelTarea' => isset($searchModelTarea)?$searchModelTarea:'',
                'dataProviderTarea' => isset($dataProviderTarea)?$dataProviderTarea:'',
                'id_activo' => isset($id_agrupador_tareas)?$id_agrupador_tareas:null,
                'nombre' => $nombre,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCreacionasociacionagrutar(){
        try {
            date_default_timezone_set('America/Bogota');
            // echo "<pre>";print_r(Yii::$app->request->post());//die;
            if(Yii::$app->request->post('fuente')){
                $transaction = Yii::$app->db->beginTransaction();
                $msg = '';
                switch (Yii::$app->request->post('fuente')) {
                    case 'creacion':
                        // Se recorre activos elegidas por el usuario.
                        foreach (json_decode(Yii::$app->request->post('activos')) as $key_activo => $id_activo) {
                            // Se recorre tareas elegidas por el usuario.
                            foreach (json_decode(Yii::$app->request->post('tareas')) as $key_tarea => $id_tarea) {
                                if(!$this->insertarAsociacionAgrTar($id_activo, $id_tarea, $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear asociaciones con tarea_teorica: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                        }

                        $msg = '<label>Se creo la(s) asociaciones correctamente</label>';
                        break;
                    case 'edicion':
                        $array_elegidas = [];$array_usadas = [];$array_existentes = [];

                        // Si se edita un agrupador
						$count = count(json_decode(Yii::$app->request->post('activos')) ?? []);
						if($count == 1){
                            $id_activo = json_decode(Yii::$app->request->post('activos'))[0];
                            // tareas existentes en bd
                            $tarea_existente = TareaTeorica::find()
                                ->where("agrupacion_tarea=:agrupacion_tarea AND activate=:activate", [':agrupacion_tarea' => $id_activo, ':activate' => 1])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['agrupacion_tarea'].'-'.$value['id_tarea_teorica']] = $value['agrupacion_tarea'].'-'.$value['id_tarea_teorica'];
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
                            $tarea_existente = TareaTeorica::find()
                                ->where("id_tarea_teorica=:id_tarea_teorica AND agrupacion_tarea IS NOT NULL", [':id_tarea_teorica' => $id_tarea_teorica])
                            ->All();
                            foreach ($tarea_existente as $key => $value){
                                $array_existentes[$value['agrupacion_tarea'].'-'.$value['id_tarea_teorica']] = $value['agrupacion_tarea'].'-'.$value['id_tarea_teorica'];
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
                                if(!$this->insertarAsociacionAgrTar($datos[0], $datos[1], $transaction)){
                                    echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear asociaciones con tarea_teorica: '.trim($id_tarea).'</label>'));exit;
                                }
                            }
                            $msg = '<label>Se creo la(s) asociaciones(s) correctamente</label>';
                        }

						$count = count($array_borrar ?? []);
						if($count > 0){
                            foreach ($array_borrar as $key => $value) {
                                $datos = explode('-', $value);
								TareaTeorica::updateAll(['agrupacion_tarea' => null], "agrupacion_tarea = ".$datos[0]." AND id_tarea_teorica = ".$datos[1]);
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

    public function insertarAsociacionAgrTar($id_agrupador_tareas, $id_tarea, $transaction){
        try {
            // echo "\nid_agrupador_tareas => ".$id_agrupador_tareas; echo "\nid_tarea => ".$id_tarea;
            date_default_timezone_set('America/Bogota');

			// Actualizar tarea teorica
			$TareaTeorica = TareaTeorica::findOne([$id_tarea]);
			if($TareaTeorica){
				// echo "<pre>";print_r($TareaTeorica);
				$TareaTeorica->agrupacion_tarea = $id_agrupador_tareas;
				if(!$TareaTeorica->save()){
					// print_r($TareaTeorica->getErrors());
					Yii::error('No se pudo crear asociacion con tarea '. $id_tarea . print_r($TareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
					$transaction->rollback();
				}
			}else{
				Yii::error('No se pudo crear asociacion con tarea '. $id_tarea . print_r($TareaTeorica->getErrors(), true), "error", "application.controller.TareaTeoricaController");
				$transaction->rollback();
			}

            return true;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }       
    }

    /**
    * Metodo busqueda cargos
    * Se usa en caracterizacion tareas
    **/
    public function actionBusquedacargosajax(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json
			// echo "<pre>";print_r($_GET['q']);

            $cargo = Cargo::find()
                ->where("nombre like '%".$_GET['q']."%' AND activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();

			$array_data = [];
			foreach ($cargo as $key => $value) {
				$array_data[$value->id_cargo] = [
					'id_cargo' => $value->id_cargo,
					'nombre' => $value->nombre,
				];	
			}

			return $tareas['results'] = $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
}
