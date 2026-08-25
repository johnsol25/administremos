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
use app\models\Elemento_menu;
use app\models\Empleado;

use app\models\AccidentesIncidentes;
use app\models\AccidentesIncidentesSearch;
use app\models\Activo;
use app\models\Prioridad;
use app\models\TipoActivo;
use app\models\TipoServicio;
use app\models\Criticidad;
use app\models\VariableControl;
use app\models\Documento;
use app\models\Opcion;

use app\models\IndicadorPesv;


use app\models\VehiculoTercero;
use app\models\Testigo;
use yii\web\UploadedFile;
use Mpdf\Mpdf; //https://mpdf.github.io/

class VictimasController extends Controller
{
    /**
     * {@inheritdoc}
     */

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

    public function actionProtocolo(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionDivulgacion(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEncargado(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionIncidentes(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionAccidentes(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionAnalisis(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionLecciones(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionIndicadores(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionValor(){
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

            // Se obtiene el id del elmento padre del modulo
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

            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRegistroincacc(){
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

            // Se obtiene el id del elmento padre del modulo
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

            // Se obtiene el id del elmento padre del modulo
            $conductores = Empleado::find()
                ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                ->all();
            $array_conductores = [];
            foreach ($conductores as $key => $value) {
                $array_conductores[$value['attributes']['id_empleado']] = [
                    'estado' => $value['attributes']['activate'],
                    'nombre' => $value['attributes']['nombre'].' '.$value['attributes']['apellido'],
                ];
            }

            $tipoActivo = TipoActivo::find()
                ->where("activate=:activate AND clasificacion=:clasificacion", [":activate" => 1, "clasificacion" => "EQUIPO"])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_tipo_activo = [];
            foreach ($tipoActivo as $key => $value) {
                $array_tipo_activo[$value['attributes']['id_tipo_activo']] = $value['attributes']['nombre'];
            }


            $model = new AccidentesIncidentes();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                $model->fecha_reporte = Yii::$app->request->post('AccidentesIncidentes')['fecha_reporte'];
                $model->lugar = Yii::$app->request->post('AccidentesIncidentes')['lugar'];
                $model->tipo_reporte = Yii::$app->request->post('AccidentesIncidentes')['tipo_reporte'];
                $model->id_empleado = Yii::$app->request->post('AccidentesIncidentes')['id_empleado'];
                $model->id_activo = Yii::$app->request->post('AccidentesIncidentes')['id_activo'];
                $model->id_causa = Yii::$app->request->post('AccidentesIncidentes')['id_causa'];
                $model->clase_accidente = Yii::$app->request->post('AccidentesIncidentes')['clase_accidente'];
                $model->gravedad_accidente = Yii::$app->request->post('AccidentesIncidentes')['gravedad_accidente'];
                $model->favorabilidad = Yii::$app->request->post('AccidentesIncidentes')['favorabilidad'];
                $model->descripcion = Yii::$app->request->post('AccidentesIncidentes')['descripcion'];
                $model->ident_agente = Yii::$app->request->post('AccidentesIncidentes')['ident_agente'];
                $model->nom_agente = Yii::$app->request->post('AccidentesIncidentes')['nom_agente'];
                $model->informe_agente = !empty(Yii::$app->request->post('informe'))?1:0;
                $model->ambulancia = !empty(Yii::$app->request->post('ambulancia'))?1:0;
				$model->valor_grua = str_replace(',', '', Yii::$app->request->post('AccidentesIncidentes')['valor_grua']);
                $model->valor_patios = str_replace(',', '', Yii::$app->request->post('AccidentesIncidentes')['valor_patios']);
                $model->valor_producido = str_replace(',', '', Yii::$app->request->post('AccidentesIncidentes')['valor_producido']);
                $model->valor_rodamiento = str_replace(',', '', Yii::$app->request->post('AccidentesIncidentes')['valor_rodamiento']);
                $model->costo = str_replace(',', '', Yii::$app->request->post('AccidentesIncidentes')['costo']);
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d h:i:s');
                $model->activate = 1;
                if(!$model->save()){
                    Yii::error("No se pudo guardar registroIncAcc: " . print_r($model->getErrors(), true), "error", "application.controller.VictimasController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                }

                $Usuario_registrado = Empleado::findOne(['id_empleado' => Yii::$app->user->identity->empleado_id]);                    
                $empleado = Empleado::findOne(['id_empleado' => Yii::$app->request->post('AccidentesIncidentes')['id_empleado']]);
                $activo=Activo::findOne(Yii::$app->request->post('AccidentesIncidentes')['id_activo']);
                $causa=Opcion::findOne(Yii::$app->request->post('AccidentesIncidentes')['id_causa']);

                $array_data = [];
                $array_data['empresa']= Yii::$app->user->identity->empresa;
                $array_data['usuario_registrado']= strtoupper($Usuario_registrado['nombre']).' '.strtoupper($Usuario_registrado['apellido']);
                $array_data['id_registro']= $model->id_accidentes_incidentes;
                $array_data['fecha_suceso']= $model->fecha_reporte;
                $array_data['tipo_reporte']= Yii::$app->params['tipo_reporte_acc_inc'][Yii::$app->request->post('AccidentesIncidentes')['tipo_reporte']];
                $array_data['lugar_suceso']= strtoupper(Yii::$app->request->post('AccidentesIncidentes')['lugar']);
                $array_data['activo']= strtoupper($activo['codigo']).' - '.strtoupper($activo['nombre']);
                $array_data['empleado']= strtoupper($empleado['nombre']).' '.strtoupper($empleado['apellido']);
                $array_data['causa']= $causa['nombre'];
                $array_data['descripcion']= $model->descripcion;

                //Insertar los vehiculos tercero
				if(trim(Yii::$app->request->post('terceros'), '<|>')){
					$terceros = explode('<|>', trim(Yii::$app->request->post('terceros'), '<|>'));
					foreach ($terceros as $key => $value) {
						$datos = explode('||', $value);
						if(isset($datos[0])){
							$vehiculoTercero = new VehiculoTercero();
							$vehiculoTercero->nombre = $datos[0];
							$vehiculoTercero->identificacion = $datos[1];
							$vehiculoTercero->telefono = $datos[2];
							$vehiculoTercero->marca = $datos[3];
							$vehiculoTercero->placa = $datos[4];
							$vehiculoTercero->id_tipo_activo = $datos[5];
							$vehiculoTercero->nombre_aseguradora = $datos[6];

							if($datos[7] != 'NULL')
								$vehiculoTercero->fecha_pago = $datos[7];

							if($datos[8] != 'NULL')
								$vehiculoTercero->costo = str_replace(',', '', $datos[8]);

							$vehiculoTercero->usuario_id = Yii::$app->user->id;
							$vehiculoTercero->fecha_creacion = date('Y-m-d h:i:s');
							$vehiculoTercero->activate = 1;
							$vehiculoTercero->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$vehiculoTercero->save()){
								Yii::error("No se pudo guardar el vehiculo tercero para registroIncAcc: " . print_r($vehiculoTercero->getErrors(), true), "error", "application.controller.VictimasController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}
				}

                //Insertar los testigos
				if(trim(Yii::$app->request->post('testigos'), '<|>')){
					$testigos = explode('<|>', trim(Yii::$app->request->post('testigos'), '<|>'));
					foreach ($testigos as $key => $value) {
						$datos = explode('||', $value);
						if(isset($datos[1])){
							$Testigo = new Testigo();
							$Testigo->nombre = $datos[0];
							$Testigo->telefono = $datos[1];
							$Testigo->direccion = $datos[2];
							$Testigo->usuario_id = Yii::$app->user->id;
							$Testigo->fecha_creacion = date('Y-m-d h:i:s');
							$Testigo->activate = 1;
							$Testigo->id_accidentes_incidentes = $model->id_accidentes_incidentes;
							if(!$Testigo->save()){
								Yii::error("No se pudo gurdar el testigo para registroIncAcc: " . print_r($Testigo->getErrors(), true), "error", "application.controller.VictimasController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
							}
						}
					}
				}

                //Insertar archivos en tabla documentos
                // echo Yii::$app->request->post('archivos');
                $array_documentos = explode(",",Yii::$app->request->post('archivos'));
                $array_documentos = array_unique($array_documentos);//print_r($array_documentos);
                $path = "./uploads/reportes/";
                $dir = opendir($path);
                foreach ($array_documentos as $key => $value) {
                    if($value){
                        $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-registro_inc_acc-'.$value);
                        $nuevo_nombre_archivo = $this->limpiarCaracteresEspeciales($model->id_accidentes_incidentes.'-registro_inc_acc-'.$value);
                        $model_documento = new Documento();
                        $model_documento->nombre = $nuevo_nombre_archivo;
                        $model_documento->id_accidentes_incidentes = $model->id_accidentes_incidentes;
                        $model_documento->usuario_id = Yii::$app->user->id;
                        if(!$model_documento->save()){
                            Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model_documento->getErrors(), true), "error", "application.controller.EmpleadoController");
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

                //Alimentar en indicador de incidentes y accidentes
                $periodo = substr(Yii::$app->request->post('AccidentesIncidentes')['fecha_reporte'] , 0, 7);
                if((new IndicadorPesv)->AlimentarIndicador(5, $periodo) === false){
                    Yii::error("No se pudo alimentar en indicador", "error", "application.controller.VictimasController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
                }
                if($array_data['causa']){
                    $mensaje=(new consultas)->correoAccidenteIncidente($array_data);
                    $array_correos_empresa=(new consultas)->consultarDestinatariosCorreos(null,15);
                    $controlador = new FuncionesController();
                    foreach ($array_correos_empresa as $id_empresa => $value) {
                        $controlador->sendMail($mensaje, $value);
                    }
                }
                
                $transaction->commit();
                $resp = json_encode(array('success' => 1, 'msg' => 'Dato guardado correctamente'));
                Yii::$app->controller->refresh();
            }            

			// Obtener registros app
            $objetos = new FuncionesController();
            $objetos->actualizar_regis_acci_desde_firestore();

            $searchModel = new AccidentesIncidentesSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            return $this->render('registroIncAcc', [
                'model' => $model,
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'conductores' => $array_conductores,
                'causas' => (new Consultas)->causasAccidentes(),
                'array_tipo_activo' => $array_tipo_activo,
                'permisos' => $permisos,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'permisos' => $permisos,
                'indicadores' => (new AccidentesIncidentesSearch)->indicador(),
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVervehiculovictimas(){
        if (Yii::$app->request->get('id_activo')){
            if (($model = Activo::findOne(['id_activo' => Yii::$app->request->get('id_activo')])) !== null) {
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

                $documento = Documento::find()
                            ->where("activate=:activate AND id_activo=:id_activo", [":activate" => 1, ":id_activo" => $model->id_activo])
                            ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                $array_documento = [];
                foreach ($documento as $key => $value) {
                    $array_documento[$value['attributes']['tipo']][] = [
                        "id_documento" => $value['attributes']['id_documento'],
                        "nombre" => $value['attributes']['nombre'],
                        "descripcion" => $value['attributes']['descripcion'],
                        "fecha_vencimiento" => $value['attributes']['fecha_vencimiento'],
                    ];
                }

                $conductor = Empleado::find()
                    ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
                    ->andWhere(['empleado_cargo.id_cargo' => 28])
                    ->andWhere(['Empleado.activate' => 1])
                    ->andWhere(['Empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all();
                $array_conductor = [];
                foreach ($conductor as $key => $value) {
                    $array_conductor[$value['attributes']['id_empleado']] = $value['attributes']['nombre'].' '.$value['attributes']['apellido'];
                }
          

                return $this->renderAjax('view', [
                    'id_modulo' => $id_modulo,
                    'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle vehículo',
                    'array_prioridad' => $array_prioridad,
                    'array_tipo_activo' => $array_tipo_activo,
                    'array_tipo_servicio' => $array_tipo_servicio,
                    'array_criticidad' => $array_criticidad,
                    'array_variable_control' => $array_variable_control,
                    'array_documento' => $array_documento,
                    'array_conductor' => $array_conductor,
                    'model' => $this->findModel($model->id_activo,$model->codigo,$model->placa),
                ]);
            }
        }
    }

    protected function findModel($id_activo, $codigo, $placa){
        if (($model = Activo::findOne(['id_activo' => $id_activo, 'codigo' => $codigo, 'placa' => $placa])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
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

            $datos_reporte = (new AccidentesIncidentesSearch)->datosReporte(Yii::$app->request->post('id_accidentes_incidentes'));
            $mpdf=new mPDF();
            $mpdf->Bookmark('Start of the document');
            $mpdf->WriteHTML($this->renderPartial('formato_reporte', ['id_accidentes_incidentes' => Yii::$app->request->post('id_accidentes_incidentes'),'datos_reporte' => $datos_reporte]));
            $mpdf->Output(date('Y-m-d').'-reporte_incidentes_accidentes #'.Yii::$app->request->post('id_accidentes_incidentes').'.pdf','D');
            exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.VehiculoController");
        }        
    }

    public function actionGuardadoarchivosreporte(){
        try {
            if(Yii::$app->request->post()){
                $archivo = (isset($_FILES['Evidencias'])) ? $_FILES['Evidencias'] : null;//echo "<pre>";print_r($archivo);die;
                if ($archivo) {
                    $transaction = Yii::$app->db->beginTransaction();
               
                    $nombre_archivo = $this->limpiarCaracteresEspeciales('temp_'.Yii::$app->user->id.'-'.$_POST['nombre_modulo'].'-'.$archivo['name']);

                    $model = new Documento();
                    $model->nombre = UploadedFile::getInstanceByName('Evidencias');
                    $model->nombre->saveAs('uploads/reportes/'.$nombre_archivo);
                    $model->nombre = $nombre_archivo;
                    $model->usuario_id = Yii::$app->user->id;
                    if(!$model->save()){
                        Yii::error("No se pudo guardar las evidencias del reporte inc-acc: " . print_r($model->getErrors(), true), "error", "application.controller.EmpleadoController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar las evidencias del reporte inc-acc'));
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
}
