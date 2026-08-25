<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Session;

use app\models\LoginForm;
use app\models\User;
use app\models\Users;

use app\models\Elemento_menu;



class InventarioController extends Controller
{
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
		// Se eliminar datos guardados en la opcion del menu reprogramacion del programa.
		Yii::$app->session->open();
		Yii::$app->session['id_activo'] = null;
		Yii::$app->session['fecha_inicio'] = null;
		Yii::$app->session['fecha_final'] = null;
		Yii::$app->session['variable_control'] = null;	

        if(!isset(Yii::$app->user->identity)){
            return 1;
        }

        $objeto = Yii::$app->user->identity->menu;//echo "<pre>";print_r($objeto);die;
        //Se quita posiciones que no son opciones. Ejemplo logo
        foreach($objeto as $key => $valor) {
            if(!is_array($valor))
                unset($objeto[$key]);
        }      

        Yii::$app->session->open(); 
        Yii::$app->session['acceso_activos'] = 'inventario';

        $respuesta = (new Users)->verificar_accesos_opciones_user($objeto, 'inventario');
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
    public function actionLogout()
    {
        @Yii::$app->user->logout();
        return $this->redirect(["site/login"]);
    }

    public function actionInventariosiesa(){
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

			$array_bodegas = [];
			$array_tipos_inventario = [];
			$array_unidades_medida = [];	

/*
			if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
				// Validar disponibilidad WS SIESA
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWSSIESA());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.inventarioController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$resp->msg.'</em></label>'));
					exit;
				}

				$parametros['id_empresa']= Yii::$app->params['id_empresa_siesa'];
				$soapURL = Yii::$app->params['consumo_ws_siesa'];
				$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
				$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$client->__setSoapHeaders($header);

				// BODEGAS
				$parametros['tabla'] = 'bodegas';
				$result = json_decode($client->getConsultabasicas($parametros));
				// echo "<pre>result";print_r($result);
				if ($result->code == '99') {
					$transaction->rollback();
					Yii::error("Error al consultar bodegas SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
					return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar bodegas SIESA.'));
				}else{
					$array_bodegas = [];
					foreach($result->response AS $value){
						$array_bodegas[$value->f150_id] = $value->f150_descripcion;
					}
				}
				
				// TIPOS INVENTARIO
				$parametros['tabla'] = 'tipos_inventario';
				$result = json_decode($client->getConsultabasicas($parametros));
				// echo "<pre>result";print_r($result);
				if ($result->code == '99') {
					$transaction->rollback();
					Yii::error("Error al consultar tipos_inventario SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
					return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar tipos_inventario SIESA.'));
				}else{
					$array_tipos_inventario = [];
					foreach($result->response AS $value){
						$array_tipos_inventario[$value->f149_id] = $value->f149_descripcion;
					}
				}
				
				// UNIDAD MEDIDA
				$parametros['tabla'] = 'unidades_medida';
				$result = json_decode($client->getConsultabasicas($parametros));
				// echo "<pre>result";print_r($result);die;
				if ($result->code == '99') {
					$transaction->rollback();
					Yii::error("Error al consultar unidades_medida SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
					return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar unidades_medida SIESA.'));
				}else{
					$array_unidades_medida = [];
					foreach($result->response AS $value){
						$array_unidades_medida[$value->f101_id] = $value->f101_descripcion;
					}
				}
			}
*/

            return $this->render('Busqueda_inventario', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'array_bodegas' => $array_bodegas,				
				'array_tipos_inventario' => $array_tipos_inventario,
				'array_unidades_medida' => $array_unidades_medida,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionListainventario(){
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

			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post()){
				$parametros['id_empresa']= Yii::$app->params['id_empresa_siesa'];
				$id_movimiento = Yii::$app->request->post('id_movimiento');

				$parametros['bodega'] = Yii::$app->request->post('bodega');
				$parametros['tipoinventario'] = Yii::$app->request->post('tipoinventario');
				$parametros['unidades_medida'] = Yii::$app->request->post('unidades_medida');
				// echo "<pre>";print_r($parametros);die;
				$soapURL = Yii::$app->params['consumo_ws_siesa'];
				$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
				$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$client->__setSoapHeaders($header);
				$result = json_decode($client->getExistencias($parametros));
				// echo "<pre>";print_r($result);
			}else{
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Section not allowed. Not content',
                ]);
			}

            return $this->render('lista_inventario', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'items' => $result->response,
                'permisos' => $permisos,
            ]);
        }catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }
	
    public function actionMovimientosiesa(){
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

			$parametros['id_empresa']= Yii::$app->params['id_empresa_siesa'];
			$soapURL = Yii::$app->params['consumo_ws_siesa'];
			$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
			$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
			$client->__setSoapHeaders($header);

			// MOTIVOS
			$parametros['tabla'] = 'motivos';
			$result = json_decode($client->getConsultabasicas($parametros));
			// echo "<pre>result";print_r($result);
			if ($result->code == '99') {
				$transaction->rollback();
				Yii::error("Error al consultar motivos SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
				return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar motivos SIESA.'));
			}else{
				$array_motivos = [];
				foreach($result->response AS $value){
					$array_motivos[$value->f146_id_concepto.'-'.$value->f146_id] = $value->f146_descripcion;
				}
			}

			// CONCEPTOS
			$parametros['tabla'] = 'conceptos';
			$result = json_decode($client->getConsultabasicas($parametros));
			// echo "<pre>result";print_r($result);
			if ($result->code == '99') {
				$transaction->rollback();
				Yii::error("Error al consultar conceptos SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
				return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar conceptos SIESA.'));
			}else{
				$array_conceptos = [];
				foreach($result->response AS $value){
					$array_conceptos[$value->f145_id] = $value->f145_descripcion;
				}
			}			
			
			// BODEGAS
			$parametros['tabla'] = 'bodegas';
			$result = json_decode($client->getConsultabasicas($parametros));
			// echo "<pre>result";print_r($result);
			if ($result->code == '99') {
				$transaction->rollback();
				Yii::error("Error al consultar bodegas SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
				return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar bodegas SIESA.'));
			}else{
				$array_bodegas = [];
				foreach($result->response AS $value){
					$array_bodegas[$value->f150_id] = $value->f150_descripcion;
				}
			}

			// TIPOS DOCUMENTO
			$parametros['tabla'] = 'tipos_documentos';
			$result = json_decode($client->getConsultabasicas($parametros));
			// echo "<pre>result";print_r($result);
			if ($result->code == '99') {
				$transaction->rollback();
				Yii::error("Error al consultar tipos_documentos SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
				return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar tipos_documentos SIESA.'));
			}else{
				$array_tipos_documentos = [];
				foreach($result->response AS $value){
					$array_tipos_documentos[$value->f021_id] = $value->f021_descripcion;
				}
			}

			// TIPOS INVENTARIO
			$parametros['tabla'] = 'tipos_inventario';
			$result = json_decode($client->getConsultabasicas($parametros));
			// echo "<pre>result";print_r($result);
			if ($result->code == '99') {
				$transaction->rollback();
				Yii::error("Error al consultar tipos_inventario SIESA: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.InventarioController");
				return json_encode(array('success' => 0, 'msg' => $result->response.'. No se pudo consultar tipos_inventario SIESA.'));
			}else{
				$array_tipos_inventario = [];
				foreach($result->response AS $value){
					$array_tipos_inventario[$value->f149_id] = $value->f149_descripcion;
				}
			}			

            return $this->render('Busqueda_movimiento', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'array_motivos' => $array_motivos,
				'array_conceptos' => $array_conceptos,	
				'array_bodegas' => $array_bodegas,
				'array_tipos_documentos' => $array_tipos_documentos,
				'array_tipos_inventario' => $array_tipos_inventario,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionListamovimientos(){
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

			// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post()){
				$parametros['id_empresa']= Yii::$app->params['id_empresa_siesa'];
				$id_movimiento = Yii::$app->request->post('id_movimiento');
				if(!Yii::$app->request->post('fecha_inicio') || !Yii::$app->request->post('fecha_final')){
					$error = '<label>debe elegir un rango de fecha a consultar</label>';
				}

				$date = explode('-',Yii::$app->request->post('fecha_inicio'));
				$f1 = $date[0].'-'.$date['2'].'-'.$date['1'];
				$date = explode('-',Yii::$app->request->post('fecha_final'));
				$f2 = $date[0].'-'.$date['2'].'-'.$date['1'];

				$parametros['lapso'] = array($f1, $f2);
				$parametros['concepto'] = Yii::$app->request->post('conceptos');
				$parametros['bodega'] = Yii::$app->request->post('bodega');
				$parametros['tipoinventario'] = Yii::$app->request->post('tipoinventario');
				$parametros['tipos_documentos'] = Yii::$app->request->post('tipos_documentos');
				// echo "<pre>";print_r($parametros);die;
				$soapURL = Yii::$app->params['consumo_ws_siesa'];
				$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
				$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$client->__setSoapHeaders($header);
				$result = json_decode($client->getMovimiento($parametros));
				// echo "<pre>";print_r($result);
			}else{
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Section not allowed. Not content',
                ]);
			}

            return $this->render('lista_movimientos', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
				'items' => $result->response,
                'permisos' => $permisos,
            ]);
        }catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }
}