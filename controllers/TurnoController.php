<?php

namespace app\controllers;

use Yii;
use app\models\Turno;
use app\models\TurnoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\DescansoTurno;

/**
 * TurnoController implements the CRUD actions for Turno model.
 */
class TurnoController extends Controller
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

    /**
     * Lists all Turno models.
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

        $searchModel = new TurnoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado de Turnos',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
        ]);
    }

    /**
     * Displays a single Turno model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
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

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Turno',
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Turno model.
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
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado']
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

			$model = new Turno();
			if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					//Insertar los tiempos descanso
					if(trim(Yii::$app->request->post('tiemposdescanso'), '<|>')){
						$tiemposdescanso = explode('<|>', trim(Yii::$app->request->post('tiemposdescanso'), '<|>'));
						foreach ($tiemposdescanso as $key => $value) {
							$datos = explode('||', $value);
							if(isset($datos[1])){
								$DescansoTurno = new DescansoTurno();
								$DescansoTurno->nombre = $datos[0];

								$fecha_inicio = explode(":", $datos[1]);
								$DescansoTurno->hora_inicio = $fecha_inicio[0]+($fecha_inicio[1]/60);

								$fecha_fin = explode(":", $datos[2]);
								$DescansoTurno->hora_fin = $fecha_fin[0]+($fecha_fin[1]/60);

								$DescansoTurno->usuario_id = Yii::$app->user->id;
								$DescansoTurno->fecha_creacion = date('Y-m-d H:i:s');
								$DescansoTurno->activate = 1;
								$DescansoTurno->id_turno = $model->id_turno;
								if(!$DescansoTurno->save()){
									Yii::error("No se pudo gurdar los DescansoTurno: " . print_r($DescansoTurno->getErrors(), true), "error", "application.controller.TurnoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_turno]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el Turno. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Turno',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

			return $this->render('_form', [
				'model' => $model,
				'id_modulo' => $id_modulo,
				'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Turno',
				'permisos' => $permisos,
				'array_asociacion_tiedesc' => [],
			]);
         } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Turno model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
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

			$model = $this->findModel($id);
			if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                if($model->save()){
					// Inactivar todas la asociaciones
					DescansoTurno::updateAll(['activate' => 0], 'id_turno = '.$model->id_turno);					

					//Insertar los tiempos descanso
					if(trim(Yii::$app->request->post('tiemposdescanso'), '<|>')){
						$tiemposdescanso = explode('<|>', trim(Yii::$app->request->post('tiemposdescanso'), '<|>'));
						foreach ($tiemposdescanso as $key => $value) {
							$datos = explode('||', $value);
							if(isset($datos[1])){
								$DescansoTurno = new DescansoTurno();
								$DescansoTurno->nombre = $datos[0];

								$fecha_inicio = explode(":", $datos[1]);
								$DescansoTurno->hora_inicio = $fecha_inicio[0]+($fecha_inicio[1]/60);

								$fecha_fin = explode(":", $datos[2]);
								$DescansoTurno->hora_fin = $fecha_fin[0]+($fecha_fin[1]/60);

								$DescansoTurno->usuario_id = Yii::$app->user->id;
								$DescansoTurno->fecha_creacion = date('Y-m-d H:i:s');
								$DescansoTurno->activate = 1;
								$DescansoTurno->id_turno = $model->id_turno;
								if(!$DescansoTurno->save()){
									Yii::error("No se pudo gurdar los DescansoTurno: " . print_r($DescansoTurno->getErrors(), true), "error", "application.controller.TurnoController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
								}
							}
						}
					}

					$transaction->commit();
					return $this->redirect(['view', 'id' => $model->id_turno]);
                }else{
                    $transaction->rollback();
                    $respuesta_error = 'No se pudo crear el Turno. Contacte con el administrador';
                    return $this->render('error-transaction', [
                        'id_modulo' => $id_modulo,
                        'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Turno',
                        'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                        'message' => $respuesta_error,
                    ]);
                }
			}

			$DescansoTurno = DescansoTurno::find()
				->where("id_turno=:id_turno AND activate=:activate", [":id_turno" => $id, ":activate" => 1])
				->orderBy('id_descanso_turno ASC')
			->all();
			$array_asociacion_tiedesc = [];
			foreach ($DescansoTurno as $key => $value) {
				$hora = ((int)$value->hora_inicio<10)?'0'.(int)$value->hora_inicio:(int)$value->hora_inicio;
				$minutos = (($value->hora_inicio - $hora)*60) < 10?'0'.round(($value->hora_inicio - $hora)*60):round(($value->hora_inicio - $hora)*60);
				$hora_inicio = $hora.':'.$minutos;

				$hora = ((int)$value->hora_fin<10)?'0'.(int)$value->hora_fin:(int)$value->hora_fin;
				$minutos = (($value->hora_fin - $hora)*60) < 10?'0'.round(($value->hora_fin - $hora)*60):round(($value->hora_fin - $hora)*60);
				$hora_fin = $hora.':'.$minutos;

				$array_asociacion_tiedesc[$value->id_descanso_turno] = [
					'nombre' => $value->nombre,
					'hora_inicio' => $hora_inicio,
					'hora_fin' => $hora_fin,
				];
			}

			return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Turno',
                'model' => $model,
                'permisos' => $permisos,
				'array_asociacion_tiedesc' => $array_asociacion_tiedesc,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Turno model.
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
     * Finds the Turno model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Turno the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Turno::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

	public function actionRevisarexistentes(){
        // Se valida si es creación
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Turno::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Turno::findOne(['id_turno' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Turno::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
	}
}