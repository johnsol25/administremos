<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\helpers\Url;
use yii\web\Controller;
use yii\widgets\ActiveForm;
use app\models\Users;
use app\models\EstructuraArbolActivo;
use app\models\Bodega;
use app\models\BodegaActivo;
use app\models\Activo;
use app\models\Elemento_menu;
use app\models\EstructuraArbol;
use app\models\Consultas;
use app\models\Perfil;
use app\models\PerfilUsuario;
use app\models\PerfilElementoMenu;
use app\models\PerfilElementoMenuPermiso;

use app\models\VariablesTemporales;
use app\models\Ubicacion;
use app\models\CuentaContable;
use app\models\Formulario;

class ParametrosController extends Controller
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

    public function actionEmpresa (){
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

            return $this->redirect(["empresa/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionFormularioatributo (){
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

            return $this->redirect(["formularioatributo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionConvenio (){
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

            return $this->redirect(["convenio/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionContratante (){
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

            return $this->redirect(["contratante/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionContrato (){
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

            return $this->redirect(["contrato/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEmpleadoatributo (){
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

            return $this->redirect(["empleadoatributo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionZona (){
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

            return $this->redirect(["zona/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionRestriccion (){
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

            return $this->redirect(["restriccion/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionGrupotrabajo (){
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

            return $this->redirect(["grupotrabajo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionClasificacionconfiabilidadrrhh (){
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

            return $this->redirect(["clasificacionconfiabilidadrrhh/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionClasificacionresultadoesperado (){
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

            return $this->redirect(["clasificacionresultadoesperado/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionClasificacionetapacompetencia(){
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

            return $this->redirect(["clasificacionetapacompetencia/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionIndicadorpesv(){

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

            return $this->redirect(["indicadorpesv/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTematica(){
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

            return $this->redirect(["tematica/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTematicabitacora(){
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

            return $this->redirect(["tematicabitacora/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionCampo(){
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

            return $this->redirect(["campo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionOpcion(){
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

            return $this->redirect(["opcion/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipoalistamiento(){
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

            return $this->redirect(["tipoalistamiento/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEmpleadoestado(){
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

            return $this->redirect(["empleadoestado/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionClasificacionabc(){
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

            return $this->redirect(["clasificacionabc/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionLugaralmacenamiento(){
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

            return $this->redirect(["lugaralmacenamiento/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionLocalidad(){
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

            return $this->redirect(["localidad/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionSucursal(){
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

            return $this->redirect(["sucursal/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionMarca(){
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

            return $this->redirect(["marca/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionGrupoinventario(){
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
  
            return $this->redirect(["grupoinventario/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionSubgrupoinventario(){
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
  
            return $this->redirect(["subgrupoinventario/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
	
    public function actionTipoembalaje(){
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
  
            return $this->redirect(["tipoembalaje/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionDisposicionfinal(){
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
  
            return $this->redirect(["disposicionfinal/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRequisitoalmacenamiento(){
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
  
            return $this->redirect(["requisitoalmacenamiento/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionMaterialfabricacion(){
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
  
            return $this->redirect(["materialfabricacion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCalidadrepuesto(){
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
  
            return $this->redirect(["calidadrepuesto/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionTipofabricacion(){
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
  
            return $this->redirect(["tipofabricacion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionVariablecontrol(){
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
  
            return $this->redirect(["variablecontrol/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionIntervalovolumen(){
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
  
            return $this->redirect(["intervalovolumen/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionIntervalopeso(){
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
  
            return $this->redirect(["intervalopeso/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionContinente(){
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
  
            return $this->redirect(["continente/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionPais(){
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
  
            return $this->redirect(["pais/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionDepartamento(){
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
  
            return $this->redirect(["departamento/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCiudad(){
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
  
            return $this->redirect(["ciudad/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionArea(){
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
  
            return $this->redirect(["area/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCargo(){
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
  
            return $this->redirect(["cargo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCausaincidenteaccidente(){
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

            return $this->redirect(["causaincidenteaccidente/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionProcedimientoaplicadoaccidentesincidentes(){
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

            return $this->redirect(["procedimientoaplicadoaccidentesincidentes/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionActorvial(){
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

            return $this->redirect(["actorvial/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionIntervencionaccidenteincidente(){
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

            return $this->redirect(["intervencionaccidenteincidente/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAfectacionserviciooperacionaccidenteincidente(){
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

            return $this->redirect(["afectacionserviciooperacionaccidenteincidente/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAccioncorrectiva(){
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

            return $this->redirect(["accioncorrectiva/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAccionmejora(){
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

            return $this->redirect(["accionmejora/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEspecificaciondisciplinaria(){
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

            return $this->redirect(["especificaciondisciplinaria/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionResultadofallojuridico(){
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

            return $this->redirect(["resultadofallojuridico/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipoacuerdo(){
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

            return $this->redirect(["tipoacuerdo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipoafectacion(){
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

            return $this->redirect(["tipoafectacion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionFallodisciplinario(){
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

            return $this->redirect(["fallodisciplinario/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEfectoaccidenteincidente(){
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

            return $this->redirect(["efectoaccidenteincidente/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionRollesionado(){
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

            return $this->redirect(["rollesionado/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionLesionaccidenteincidente(){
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

            return $this->redirect(["lesionaccidenteincidente/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEstadoevento(){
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

            return $this->redirect(["estadoevento/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionSistemamedida(){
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
  
            return $this->redirect(["sistemamedida/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionGrupomedida(){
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
  
            return $this->redirect(["grupomedida/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionUnidadmedida(){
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
  
            return $this->redirect(["unidadmedida/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }	

	public function actionParteatributo(){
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
  
            return $this->redirect(["parteatributo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }	

    public function actionDocumentoexterno(){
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
  
            return $this->redirect(["documentoexterno/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionClasedocumento(){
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
  
            return $this->redirect(["clasedocumento/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionProveedor(){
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

            return $this->redirect(["proveedor/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAgrupacionkit(){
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

            return $this->redirect(["agrupacionkit/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionParte(){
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

            return $this->redirect(["parte/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }
    
	public function actionTipoactivo(){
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
  
            return $this->redirect(["tipoactivo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }	

	public function actionModelo(){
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
  
            return $this->redirect(["modelo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }	
    
    public function actionActivoatributo(){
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
  
            return $this->redirect(["activoatributo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }   
    	
    public function actionCriticidad(){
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
  
            return $this->redirect(["criticidad/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }   	
	
    public function actionTiposervicio(){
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
  
            return $this->redirect(["tiposervicio/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }   

    public function actionClaseactivo(){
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
  
            return $this->redirect(["claseactivo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionPrioridad(){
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
 
            return $this->redirect(["prioridad/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionSintoma(){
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
 
            return $this->redirect(["sintoma/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionCausabasica(){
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
 
            return $this->redirect(["causabasica/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionZonamaquina(){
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
 
            return $this->redirect(["zonamaquina/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionCausainmediata(){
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
 
            return $this->redirect(["causainmediata/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

	public function actionTipopolitica(){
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
 
            return $this->redirect(["tipopolitica/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

	public function actionPolitica(){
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
 
            return $this->redirect(["politica/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionFrecuencia(){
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
 
            return $this->redirect(["frecuencia/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionHerramienta(){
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
 
            return $this->redirect(["herramienta/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionMonitoreocondicion(){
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
 
            return $this->redirect(["monitoreocondicion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionAccion(){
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
 
            return $this->redirect(["accion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionPermisotrabajo(){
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
 
            return $this->redirect(["permisotrabajo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionOficio(){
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
 
            return $this->redirect(["oficio/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionMododeteccion(){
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
 
            return $this->redirect(["mododeteccion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionCausaparadatarea(){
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
 
            return $this->redirect(["causaparadatarea/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionCategorialicencia(){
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
 
            return $this->redirect(["categorialicencia/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionCriteriocalculo(){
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
 
            return $this->redirect(["criteriocalculo/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionPlantrabajotarea(){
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
 
            return $this->redirect(["plantrabajotarea/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionComplemento(){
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
 
            return $this->redirect(["complemento/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionSubproceso(){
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
 
            return $this->redirect(["subproceso/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionEstadocontrolactivos(){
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
 
            return $this->redirect(["estadocontrolactivos/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionLugaroperacion(){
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
 
            return $this->redirect(["lugaroperacion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionNormaiso(){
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
 
            return $this->redirect(["normaiso/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionTipodocumentosig(){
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
 
            return $this->redirect(["tipodocumentosig/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionTipotransaccion(){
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
 
            return $this->redirect(["tipotransaccion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConceptotransaccion(){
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
 
            return $this->redirect(["conceptotransaccion/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionEstadodoctipodoc(){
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
 
            return $this->redirect(["suministros/estadodoctipodoc"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionMotivotransaccion(){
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

            return $this->redirect(["motivotransaccion/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionMotivodesincorporacion(){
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

            return $this->redirect(["motivodesincorporacion/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionGrupoimpositivo(){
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

            return $this->redirect(["grupoimpositivo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipoinventario(){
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

            return $this->redirect(["tipoinventario/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipoinventarioextension(){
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

            return $this->redirect(["tipoinventarioextension/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAgrupadortareas(){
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

            return $this->redirect(["agrupadortareas/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionEstado(){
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

            return $this->redirect(["estado/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTiposeguridadcomponente(){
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

            return $this->redirect(["tiposeguridadcomponente/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAnio(){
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

            return $this->redirect(["anio/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTipotiempo(){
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

            return $this->redirect(["tipotiempo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionClasificacion(){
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

            return $this->redirect(["clasificacion/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTurno(){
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

            return $this->redirect(["turno/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionFormulario(){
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

            return $this->redirect(["formulario/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionSolucionnovedad(){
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

            return $this->redirect(["solucionnovedad/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionSeriales(){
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

            return $this->redirect(["seriales/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionNivelcargo(){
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

            return $this->redirect(["nivelcargo/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionConceptopso(){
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

            return $this->redirect(["conceptopso/index"]);

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionTiporepuestoinventario(){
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

            return $this->redirect(["tiporepuestoinventario/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionPermiso(){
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
 
            return $this->redirect(["permiso/index"]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    } 

    public function actionPerfil(){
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

            $perfil = Perfil::find()
                ->orderBy('nombre')
            ->all();
            $lista_perfil = [];
            foreach ($perfil as $key => $value) {
				$lista_perfil[$value['attributes']['id_perfil']] = $value['attributes']['nombre'];
            }
			// Si no es super administrador. No se muestra este perfil.
			if(Yii::$app->user->identity->id_perfil <> 1){
				unset($lista_perfil[1]);
			}

            // echo "<pre>";print_r((new Users)->infoUsuario());die;
            $array_usuarios = [];
            foreach ((new Users)->infoUsuario() as $key => $value) {
                $array_usuarios[$value['id']] = $value['id_usuario'].' - '.$value['nombre'];
            }
			unset($array_usuarios[1]); // Quitar usuario superadministrador es inmodificable

            $model = new Perfil();
            $msg = null;
            if ($model->load(Yii::$app->request->post())) {
                // echo "<pre>";print_r(Yii::$app->request->post());  die;

                $transaction = Yii::$app->db->beginTransaction();
                $perfil = Perfil::find()
                    ->where("nombre=:nombre", [":nombre" => $model->nombre])
                ->One();

                // Si perfil existe se edita
                if($perfil){
                    $perfil->codigo = $model->codigo;
                    $perfil->nombre = $model->nombre;
                    $perfil->usuario_id = Yii::$app->user->id;
                    $perfil->fecha_creacion = date('Y-m-d H:i:s');
                    if($perfil->save()){
						// Se edita perfil solo si es diferente a super administrador
						if(Yii::$app->request->post('Perfil')['codigo'] != 'SADMIN'){
							PerfilElementoMenuPermiso::deleteAll('id_perfil=:id_perfil', [':id_perfil' =>  $perfil->id_perfil]);
							PerfilElementoMenu::deleteAll('id_perfil=:id_perfil', [':id_perfil' =>  $perfil->id_perfil]);

							// Obtener id_elementos para asignar a perfil
							$array_elementos_perfil = [];
							foreach (explode(',', Yii::$app->request->post('campo_lista_menu')) as $key => $value) {
								$data = explode('-', $value);

								$id_elemento = $data[2];// echo "<pre>";print_r($id_elemento);
								do{
									$array_elementos_perfil[$id_elemento] = $id_elemento;
									$padre_opcion = Elemento_menu::findOne($id_elemento);
									$id_elemento = $padre_opcion['attributes']['elemento_padre_id'];
									// echo "<pre>";print_r($id_elemento);
								} while ($id_elemento <> 1);
							}

							// Guardar en tabla PerfilElementoMenu
							foreach ($array_elementos_perfil as $key => $value) {
								$PerfilElementoMenu = new PerfilElementoMenu();
								$PerfilElementoMenu->id_elemento = $key;
								$PerfilElementoMenu->id_perfil = $perfil->id_perfil;
								if(!$PerfilElementoMenu->save()){
									Yii::error("No se pudo editar el PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.controller.ParametrosController");
									$transaction->rollback();
									$msg = -1;
								}
							}

							// Guardar en permisos de los id_elementos tabla PerfilElementoMenu
							foreach (explode(',', Yii::$app->request->post('campo_lista_menu')) as $key => $value) {
								$data = explode('-', $value);
								$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
								$PerfilElementoMenuPermiso->id_elemento = $data[2];
								$PerfilElementoMenuPermiso->id_permiso = $data[1];
								$PerfilElementoMenuPermiso->id_perfil = $perfil->id_perfil;
								if(!$PerfilElementoMenuPermiso->save()){
									Yii::error("No se pudo editar el PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.controller.ParametrosController");
									$transaction->rollback();
									$msg = -1;
								}
							}
						}

                        // asignar perfil a usuarios seleccionados
                        foreach (explode('||', Yii::$app->request->post('campo_lista_usuarios')) as $key => $value) {
                            if($value){
                                // Eliminar perfil existente al usuario elegido
                                PerfilUsuario::deleteAll('id=:id', [':id' => $value]);
                                // Crear nuevo perfil al usuario elegido
                                $PerfilUsuario = new PerfilUsuario();
                                $PerfilUsuario->id = $value;
                                $PerfilUsuario->id_perfil = $perfil->id_perfil;
                                if(!$PerfilUsuario->save()){
                                    Yii::error("No se pudo editar el PerfilUsuario: " . print_r($PerfilUsuario->getErrors(), true), "error", "application.controller.ParametrosController");
                                    $transaction->rollback();
                                    $msg = -1;
                                }
                            }
                        }
                    }else{
                        Yii::error("No se pudo editar el perfil: " . print_r($perfil->getErrors(), true), "error", "application.controller.ParametrosController");
                        $transaction->rollback();
                        $msg = -1;
                    }
                    $msg = 1;
                }else{
                    $model->usuario_id = Yii::$app->user->id;
                    $model->fecha_creacion = date('Y-m-d H:i:s');
                    if($model->save()){
                        // Obtener id_elementos para asignar a perfil
                        $array_elementos_perfil = [];
                        foreach (explode(',', Yii::$app->request->post('campo_lista_menu')) as $key => $value) {
                            $data = explode('-', $value);

                            $id_elemento = $data[2];// echo "<pre>";print_r($id_elemento);
                            do{
                                $array_elementos_perfil[$id_elemento] = $id_elemento;
                                $padre_opcion = Elemento_menu::findOne($id_elemento);
                                $id_elemento = $padre_opcion['attributes']['elemento_padre_id'];
                                // echo "<pre>";print_r($id_elemento);
                            } while ($id_elemento <> 1);
                        }

                        // Guardar en tabla PerfilElementoMenu
                        foreach ($array_elementos_perfil as $key => $value) {
                            $PerfilElementoMenu = new PerfilElementoMenu();
                            $PerfilElementoMenu->id_elemento = $key;
                            $PerfilElementoMenu->id_perfil = $model->id_perfil;
                            if(!$PerfilElementoMenu->save()){
                                Yii::error("No se pudo editar el PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.controller.ParametrosController");
                                $transaction->rollback();
                                $msg = -1;
                            }
                        }

                        // Guardar en permisos de los id_elementos tabla PerfilElementoMenu
                        foreach (explode(',', Yii::$app->request->post('campo_lista_menu')) as $key => $value) {
                            $data = explode('-', $value);
                            $PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
                            $PerfilElementoMenuPermiso->id_elemento = $data[2];
                            $PerfilElementoMenuPermiso->id_permiso = $data[1];
                            $PerfilElementoMenuPermiso->id_perfil = $model->id_perfil;
                            if(!$PerfilElementoMenuPermiso->save()){
                                Yii::error("No se pudo editar el PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.controller.ParametrosController");
                                $transaction->rollback();
                                $msg = -1;
                            }
                        }

                        // asignar perfil a usuarios seleccionados
                        foreach (explode('||', Yii::$app->request->post('campo_lista_usuarios')) as $key => $value) {
                            if($value){
                                // Eliminar perfil existente al usuario elegido
                                PerfilUsuario::deleteAll('id=:id', [':id' => $value]);
                                // Crear nuevo perfil al usuario elegido
                                $PerfilUsuario = new PerfilUsuario();
                                $PerfilUsuario->id = $value;
                                $PerfilUsuario->id_perfil = $model->id_perfil;
                                if(!$PerfilUsuario->save()){
                                    Yii::error("No se pudo crear el PerfilUsuario: " . print_r($PerfilUsuario->getErrors(), true), "error", "application.controller.ParametrosController");
                                    $transaction->rollback();
                                    $msg = -1;
                                }
                            }
                        }
                    }else{
                        Yii::error("No se pudo crear el perfil: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                        $transaction->rollback();
                        $msg = -1;
                    }
                    $msg = 2;
                }

                $transaction->commit();
                return $this->redirect(['perfil', 'msg'=> $msg]);
            }


            return $this->render('index', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'array_perfiles' => $lista_perfil,
                'array_usuarios' => $array_usuarios,
                //Se consulta campos con sus respectivas opciones que tiene el modulo
                'campos' => (new Users)->camposFormulario($respuesta['key']),
                'model' => $model,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionRevisarperfilesexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Perfil::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
            if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Perfil::findOne(['id_perfil' => Yii::$app->request->post('edicion')]);
            // si se cambio el codigo se debe validar su existencia
            if($model['attributes']['codigo'] != trim(Yii::$app->request->post('identificacion'))){
                $model = Perfil::findOne(['codigo' => Yii::$app->request->post('identificacion')]);
                if($model){
                    return 1;
                }
                return 0;
            }
            return 0;
        }
    }

    /*Consulta información de un perfil dado*/
    public function actionConsultarperfil(){
        try {
            if(Yii::$app->request->post('id')){
                $model = Perfil::findOne(['id_perfil' => Yii::$app->request->post('id')]);
                if($model){
                    $accesos = PerfilElementoMenuPermiso::find()
                        ->select('perfil_elemento_menu_permiso.id_permiso, perfil_elemento_menu_permiso.id_elemento')
                        ->innerJoin('elemento_menu', 'elemento_menu.id_elemento = perfil_elemento_menu_permiso.id_elemento AND elemento_menu.activate = 1 AND elemento_menu.menu = 1 and elemento_menu.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
                        ->where("perfil_elemento_menu_permiso.id_perfil=:id_perfil", [':id_perfil' => Yii::$app->request->post('id')])
                    ->All();
                    $array_accesos = [];
                    foreach ($accesos as $key => $value) {
                        $array_accesos[] = 'P-'.$value['id_permiso'].'-'.$value['id_elemento'];
                    }

                    echo json_encode(array('success' => 1, 'msg' => $model['attributes']['codigo'], 'activate' => $model['attributes']['activate'], 'array_accesos' => $array_accesos));
                    exit();
                }
                echo json_encode(array('success' => 0, 'msg' => 'No se puede consultar perfil'));exit();
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /*Consulta usuarios que tienen un perfil dado*/
    public function actionConsultarusuariosperfil(){
        try {
            $usuarios = Users::find()
				->select('usuario.id, usuario.id_usuario')
				->innerJoin('perfil_usuario', 'perfil_usuario.id = usuario.id')
				->innerJoin('usuario_empleado', 'usuario_empleado.id = usuario.id')
				->innerJoin('empleado', 'empleado.id_empleado = usuario_empleado.id_empleado AND empleado.activate = 1')
				->where("perfil_usuario.id_perfil=:id_perfil", [':id_perfil' => Yii::$app->request->post('id')])
				->andWhere(['NOT IN', 'usuario.id', 1])	// Quitar usuario superadministrador es inmodificable
				->andWhere(['=', 'usuario.activate', 1])
            ->All();

            $array_usuarios = [];
            foreach ($usuarios as $key => $value) {
                $array_usuarios[$value['id']] = $value['id_usuario'].' - '.(new Users)->infoUsuario($value['id_usuario'])[0]['nombre'];
            }

            echo json_encode(array('success' => 1, 'array_usuarios' => $array_usuarios));
            exit();
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionArbolmenu(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraMenu();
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

	public function actionEditarbol(){
        try {
            ini_set('memory_limit','256M');
			set_time_limit(0);
            date_default_timezone_set('America/Bogota');
			// echo "<pre>";print_r(Yii::$app->request->post()); die;

            if(Yii::$app->request->post('action')){
                $transaction = Yii::$app->db->beginTransaction();

				$data_node = json_decode(Yii::$app->request->post('data_node'));
                if($data_node->id == Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'] ||
					$data_node->id == Yii::$app->params['bodega_desecho']['id_estructura_arbol'] ||
					$data_node->parent == Yii::$app->params['bodega_transito_taller']['id_estructura_arbol'] ||
					$data_node->parent == Yii::$app->params['bodega_desecho']['id_estructura_arbol']
				){
                    echo json_encode(array('success' => 0, 'msg' => '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>'));exit;
                }

                switch (Yii::$app->request->post('action')) {
                    case 'create_node':
						// return json_encode(array('success' => 1, 'msg' => 'Opción no habilitada'));
						$data_parent = json_decode(Yii::$app->request->post('data_parent'));
						$data_position = json_decode(Yii::$app->request->post('data_position'));

                        $padre = EstructuraArbol::find()
                            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                        ->One();

                        $array_data = [
                            'nombre' => $data_node->text,
                            'orden' => $data_position + 1,
                            'estructura_arbol_padre_id' => $data_parent,
                            'clase_original_id' => $data_parent,
                            'icono' => $padre->icono,
                            'id_arbol' => $padre->id_arbol
                        ];
                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

						// Actualizar taxonomia
						EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($id_arbol_creado)))], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Crear los nodos clones. Si se elije el nodo original
                        $id_nodos = EstructuraArbol::find()
                            ->where("id_estructura_arbol_clon=:id_estructura_arbol_clon", [":id_estructura_arbol_clon" => $data_parent])
                            ->All();
                        foreach ($id_nodos as $key => $value) {
                            $array_data = [
                                'nombre' => $data_node->text,
                                'orden' => $data_position + 1,
                                'estructura_arbol_padre_id' => $value->id_estructura_arbol,
                                'clase_original_id' => $value->id_estructura_arbol,
                                'icono' => $padre->icono,
                                'id_arbol' => $padre->id_arbol,
                                'id_estructura_arbol_clon' => $id_arbol_creado,
                            ];
                            $id_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_creado], 'id_estructura_arbol = '.$id_creado);
                        }

                        // Crear los nodos clones. Si se elije un nodo clon
                        $id_nodos = EstructuraArbol::find()
                            ->where("id_estructura_arbol_clon=:id_estructura_arbol_clon AND id_estructura_arbol<>:id_seleccionado OR id_estructura_arbol=:id_estructura_arbol ", [":id_estructura_arbol_clon" => $padre->id_estructura_arbol_clon, 'id_estructura_arbol' => $padre->id_estructura_arbol_clon, 'id_seleccionado' => $data->parent])
                            ->All();
                        foreach ($id_nodos as $key => $value) {
                            $array_data = [
                                'nombre' => $data_node->text,
                                'orden' => $data_position + 1,
                                'estructura_arbol_padre_id' => $value->id_estructura_arbol,
                                'clase_original_id' => $value->id_estructura_arbol,
                                'icono' => $padre->icono,
                                'id_arbol' => $padre->id_arbol,
                                'id_estructura_arbol_clon' => $id_arbol_creado,
                            ];
                            $id_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_creado], 'id_estructura_arbol = '.$id_creado);
                        }

                        $transaction->commit();
                        break;
                    case 'delete_node':
                        $array_ids = $data_node->children_d;
                        array_push($array_ids, Yii::$app->request->post('id_select')[0]);
                        foreach ($array_ids as $key => $value) {
							// validar asignación de centro de costo para borrado
							if(Yii::$app->request->post('arbol') == 'ccosto'){
								$model_asignado = Activo::findOne(["id_estructura_arbol" => $value]);
								$transaction->rollback();
								if($model_asignado){
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar centro de costo Porque se encuentra asignado.'));
									exit;
								}
							}

							$this->borrar_cache_taxonomia_partes($value);

                            $model = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol AND estructura_arbol_padre_id>:estructura_arbol_padre_id", [":id_estructura_arbol" => $value, "estructura_arbol_padre_id" => 0])
                            ->One();
                            if($model){ 
                                $model->usuario_id = Yii::$app->user->id;
                                $model->fecha_creacion = date('Y-m-d H:i:s');
                                $model->activate = 0;
                                if(!$model->save()){
                                    Yii::error("No se pudo inactivar nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                                    $transaction->rollback();
                                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar el nodo'));exit;
                                }
                            }

                            // Inactivar todos los nodos clones. Si se elije el nodo original
                            EstructuraArbol::updateAll(['activate' => 0], 'id_estructura_arbol = '.$value.' OR id_estructura_arbol_clon = '.$value);

                            // Inactivar todos los nodos clones. Si se elije los nodos clonados
                            $id_nodo = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                            ->One();

                            if(isset($id_nodo->id_estructura_arbol_clon) && !empty($id_nodo->id_estructura_arbol_clon)){
                                EstructuraArbol::updateAll(['activate' => 0], 'id_estructura_arbol_clon = '.$id_nodo->id_estructura_arbol_clon);
                            }
                        }

                        $transaction->commit();
                        return json_encode(array('success' => 1, 'msg' => '<label>Se elimino nodo</label>'));
                        break;
                    case 'rename_node':
						$data_parent = json_decode(Yii::$app->request->post('data_parent'));
						$data_text = Yii::$app->request->post('data_text');

                        if(is_numeric($data_node->id)){
                            $id = $data_node->id;
                            $edicion = 1;

                            // Renombrar todos los nodos clones. Si se elije el nodo original
                            EstructuraArbol::updateAll(['nombre' => $data_text], 'id_estructura_arbol = '.$id.' OR id_estructura_arbol_clon = '.$id);

							// Actualizar taxonomia
							EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($id)))], 'id_estructura_arbol = '.$id.' OR id_estructura_arbol_clon = '.$id);

                            // Renombrar todos los nodos clones. Si se elije los nodos clonados
                            $id_nodo = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $id])
                            ->One();

                            if(isset($id_nodo->id_estructura_arbol_clon) && !empty($id_nodo->id_estructura_arbol_clon)){
                                EstructuraArbol::updateAll(['nombre' => $data_text], 'id_estructura_arbol = '.$id_nodo->id_estructura_arbol_clon.' OR  id_estructura_arbol_clon = '.$id_nodo->id_estructura_arbol_clon);
                            }
                        }else{
                            $padre = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->parent])
                            ->One();

                            $id = EstructuraArbol::find()
                                ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND usuario_id=:usuario_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => $data_node->parent, 'usuario_id' => Yii::$app->user->id, 'id_arbol' => $padre->id_arbol])
                            ->max('id_estructura_arbol');
                            $edicion = 0;

                            $model = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $id])
                            ->One();
                            $model->nombre = $data_text;
                            $model->usuario_id = Yii::$app->user->id;
                            $model->fecha_creacion = date('Y-m-d H:i:s');
                            if(!$model->save()){
                                Yii::error("No se pudo editar nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo editar el nodo<Label>'));exit;
                            }

                            // Renombrar todos los nodos clones. Si se elije el nodo original
                            EstructuraArbol::updateAll(['nombre' => $data_text, 'usuario_id' => Yii::$app->user->id, 'fecha_creacion' => date('Y-m-d H:i:s')], 'id_estructura_arbol_clon = '.$id);

                            // Renombrar todos los nodos clones. Si se elije los nodos clonados
                            $id_nodo = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $id])
                            ->One();

							// Actualizar taxonomia
							EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($id)))], 'id_estructura_arbol = '.$id);

                            if(isset($id_nodo->id_estructura_arbol_clon) && !empty($id_nodo->id_estructura_arbol_clon)){
                                EstructuraArbol::updateAll(['nombre' => $data_text], 'id_estructura_arbol = '.$id_nodo->id_estructura_arbol_clon.' OR  id_estructura_arbol_clon = '.$id_nodo->id_estructura_arbol_clon);
                            }
                        }

                        if(Yii::$app->request->post('arbol') == 'activos'){
                            // Se edita nombre del activo
                            Activo::updateAll(['nombre' => $data_text], 'id_estructura_arbol = '.$data_node->id);
                        }

						// Actualizar taxonomia parte
						$objetos = new FuncionesController();
						$resp = json_decode($objetos->actualizar_taxonomia_parte($id));

                        $transaction->commit();
                        if($edicion == 1)
                            return json_encode(array('success' => 1, 'msg' => '<label>Se edito el nodo</label>'));
                        else
                            return json_encode(array('success' => 1, 'msg' => '<label>Se crea nuevo nodo</label>'));
                        break;
                    case 'move_node':
                        $data_old_instance = VariablesTemporales::findOne(['nombre_variable' => Yii::$app->request->post('formulario').'_'.Yii::$app->request->post('action').'_old_instance']);
                        $data_old_instance = json_decode($data_old_instance->attributes['valor']);
                        $data_new_instance = VariablesTemporales::findOne(['nombre_variable' => Yii::$app->request->post('formulario').'_'.Yii::$app->request->post('action').'_new_instance']);
                        $data_new_instance = json_decode($data_new_instance->attributes['valor']);
                        $data_parent = json_decode(Yii::$app->request->post('data_parent'));
                        $data_old_parent = json_decode(Yii::$app->request->post('data_old_parent'));

                        // if(Yii::$app->request->post('formulario') == 'arbol_bodega'){}
                        // if(Yii::$app->request->post('formulario') == 'taxonomia'){}


                        // Si padre es activo y nodo movido es bodega
                        if(isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo']) &&
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo'] == 1 && 
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'] == 0 &&
                            $data_parent != $data_old_parent
                        ){
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => '<label>No se puede mover una bodega a un activo</label>'));
                        }

                        // -------------------REALIZAR ACTUALIZACIÓN BODEGA
                        // Si el nodo movido es un activo. Si el nodo cambia de padre.
                        if((isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo']) &&
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'] == 1 &&
                            $data_parent != $data_old_parent) || 
                            (Yii::$app->request->post('arbol') == 'activos' && $data_parent != $data_old_parent)
                        ){
                            if(Yii::$app->request->post('arbol') == 'activos'){
                                // Se obtiene id activo a partir de su id estructura arbol de bodega
                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->id])
                                ->One();

                                // Se obtiene bodega a partir de su id estructura arbol de bodega
                                if($data_old_parent <> '#'){
                                    $bodega = Bodega::find()
                                        ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_old_parent])
                                    ->One();
                                }else{
                                    $bodega = EstructuraArbol::find()
                                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => 0, 'id_arbol' => 1])
                                    ->One();
                                }

                                // Se obtiene id bodega del nuevo padre
                                $nueva_bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", [":id_estructura_arbol" => $data_parent, 'activate' => 1])
                                ->One();

                                // Datos de la asignacion actual de activo en la bodega
                                if(isset($bodega->id_bodega)){
                                    $BodegaActivoActual = BodegaActivo::find()
                                        ->where("id_activo=:id_activo AND id_bodega=:id_bodega AND activate=:activate", [":id_activo" => $activo->id_activo, 'id_bodega' => $bodega->id_bodega, 'activate' => 1])
                                    ->One();
                                }
                            }else{
                                // Se obtiene id activo a partir de su id estructura arbol de bodega
                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->id])
                                ->One();

                                // Se obtiene bodega a partir de su id estructura arbol de bodega
                                $bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_old_parent])
                                ->One();

                                // Se obtiene id bodega del nuevo padre
                                $nueva_bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", [":id_estructura_arbol" => $data_parent, 'activate' => 1])
                                ->One();

                                // Datos de la asignacion actual de activo en la bodega
                                $BodegaActivoActual = BodegaActivo::find()
                                    ->where("id_activo=:id_activo AND id_bodega=:id_bodega AND activate=:activate", [":id_activo" => $activo->id_activo, 'id_bodega' => $bodega['attributes']['id_bodega'], 'activate' => 1])
                                ->One();
                            }

                            // Si esta activa la última asignacion se crea la nueva
                            if(isset($nueva_bodega->id_bodega)){
                                // Se inactiva las asignaciones existentes a bodegas
                                BodegaActivo::updateAll(['activate' => 0], 'id_activo = '.$activo->id_activo);

								$id_estructura_arbol_activo = EstructuraArbol::find()
									->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $data_node->id])
								->One();
								$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];

                                // Se asigna el activo a la bodega seleccionada
                                $BodegaActivo = new BodegaActivo();
                                $BodegaActivo->id_activo = $activo->id_activo;
                                $BodegaActivo->codigo = $activo->codigo;
                                $BodegaActivo->placa = $activo->placa;
                                $BodegaActivo->id_bodega = $nueva_bodega->id_bodega;
                                $BodegaActivo->id_ubicacion = isset($BodegaActivoActual->id_ubicacion)?$BodegaActivoActual->id_ubicacion:null;
                                $BodegaActivo->usuario_id = Yii::$app->user->id;
                                $BodegaActivo->fecha_creacion =  date('Y-m-d H:i:s');
                                $BodegaActivo->taxonomia = implode(',',array_reverse((new Consultas)->taxonomiaNodo($data_node->id)));
                                $BodegaActivo->activate = isset($BodegaActivoActual->activate)?$BodegaActivoActual->activate:1;
                                if(!$BodegaActivo->save()){
                                    Yii::error("No se pudo guardar el activo en la bodega: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ParametrosController");
                                    $transaction->rollback();
                                    echo json_encode(array('success' => 0, 'msg' => '<label>Error al insertar el activo en la bodega. <Label>'));
                                    exit;
                                }
                            }
                        }

                        // -------------------REALIZAR ACTUALIZACIÓN PADRE
                        // Consulta si el nuevo nodo padre es bodega o activo
                        $tipo_nodo_padre = EstructuraArbol::find()
                            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                        ->One();

                        $data_new_instance = json_decode(json_encode($data_new_instance), true);

                        foreach ($data_new_instance['_model']['data'][$data_parent]['children'] as $key => $value) {
                            // Se busca datos del nodo movido.
                            $model = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                            ->One();

                            // Si el nodo movido es un activo. se debe actualizar sus hijos el padre arbol activos  
                            $model_update = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
                            ->One();

                            if($model->id_estructura_activo && $model->id_arbol == 1){
                                $padre = $data_parent;
                                // Consultar si padre al que fue movido es el nodo raiz de bodegas. Para que no se genere error en el movimiento en el modulo crear bodega.
                                $raiz = EstructuraArbol::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol AND id_arbol=:id_arbol", [":id_estructura_arbol" => $padre, "id_arbol" => 2])
                                ->One();
                                if(isset($raiz['attributes']['estructura_arbol_padre_id']) && $raiz['attributes']['estructura_arbol_padre_id'] == 0){
                                    // Si es nodo raiz bodega. se debe buscar el nodo raiz arbol activo
                                    $raiz_arbol_activo = EstructuraArbol::find()
                                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => 0, "id_arbol" => 1])
                                    ->One();
                                    $padre = $raiz_arbol_activo['attributes']['id_estructura_arbol'];
                                }

                                if($tipo_nodo_padre['attributes']['id_arbol'] == 1 || $model->attributes['id_arbol'] == 1){
                                    $model_update->id_estructura_activo = $padre;
                                    $model_update->orden_activo = $key + 1;
                                }
								
								// Si el nodo movido es un activo y es a una bodega, Para que no tome el padre bodega y no se dañe el arbol de activos
                                if($tipo_nodo_padre['attributes']['id_arbol'] == 2 && $model->attributes['id_arbol'] == 1){
                                    // se debe buscar el nodo raiz arbol activo
                                    $raiz_arbol_activo = EstructuraArbol::find()
                                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => 0, "id_arbol" => 1])
                                    ->One();
                                    $padre = $raiz_arbol_activo['attributes']['id_estructura_arbol'];					

                                    $model_update->id_estructura_activo = $padre;
                                    $model_update->orden_activo = $key + 1;
                                }

                                // Si el movimiento se hace desde modulo crear bodega
                                if(isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'])){
                                    $model_update->estructura_arbol_padre_id = $data_parent;
                                }

                                $model_update->orden = $key + 1;
                            }else{
                                $model_update->estructura_arbol_padre_id = $data_parent;
                                $model_update->orden = $key + 1;

                                // Si el movimiento se hace desde modulo crear bodega y nodo movido es un activo
                                if($model->id_estructura_activo)
                                    $model_update->orden_activo = $key + 1;
                            }

                            $model_update->usuario_id = Yii::$app->user->id;
                            $model_update->fecha_creacion = date('Y-m-d H:i:s');
                            if(!$model_update->save()){
                                Yii::error("No se pudo actualizar orden o posicion: " . print_r($model_update->getErrors(), true), "error", "application.controller.ParametrosController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo actualizar orden o posicion.</label>'));exit;
                            }

                            // Se obtiene id activo a partir de su id estructura arbol de bodega
                            $activo = Activo::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->id])
                            ->One();

                            // Obtener id_activo del activo que es nuevo padre. Si el padre es una bodega devuelve nulo
                            $activo_padre = Activo::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                            ->One();

                            // Actualizar padre de la activo editado
                            if($activo_padre->id_activo)
                                Activo::updateAll(['activo_padre_id' => $activo_padre->id_activo], 'id_activo = '.$activo->id_activo);

                            // Actualizar ubicacion en la bodega, si el movimiento se hace desde el modulo crear bodegas
                            if($model->id_estructura_activo && $model->id_arbol <> 1){
                                $bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                                ->One();

                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                                 ->One();

                                BodegaActivo::updateAll(['id_ubicacion' => $key + 1], 'id_activo = '.$activo['attributes']['id_activo'].' AND id_bodega = '.$bodega['attributes']['id_bodega'].' AND activate = 1 ');
                            }
                        }

						// Actualizar taxonomia
						EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($data_node->id)))], 'id_estructura_arbol = '.$data_node->id);

						// Actualizar taxonomia parte
						$objetos = new FuncionesController();
						$resp = json_decode($objetos->actualizar_taxonomia_parte($data_node->id));

/*
						// $data_instance = json_decode(Yii::$app->request->post('data_instance'));
						$data_old_instance = VariablesTemporales::findOne(['nombre_variable' => Yii::$app->request->post('formulario').'_'.Yii::$app->request->post('action').'_old_instance']);
						$data_old_instance = json_decode($data_old_instance->attributes['valor']);
						$data_new_instance = VariablesTemporales::findOne(['nombre_variable' => Yii::$app->request->post('formulario').'_'.Yii::$app->request->post('action').'_new_instance']);
						$data_new_instance = json_decode($data_new_instance->attributes['valor']);
						$data_parent = json_decode(Yii::$app->request->post('data_parent'));
						$data_old_parent = json_decode(Yii::$app->request->post('data_old_parent'));

                        // PARA TRANSACCIONES DESDE EL ARBOL DE BODEGAS
						// Si padre es activo y nodo movido es bodega
                        if(isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo']) &&
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo'] == 1 && 
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'] == 0 &&
                            $data_parent != $data_old_parent
                        ){
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => '<label>No se puede mover una bodega a un activo</label>'));
                        }

                        // Si el nodo movido es un activo. Si el nodo cambia de padre.
                        if((isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_parent]['original']['es_activo']) &&
                            json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'] == 1 &&
                            $data_parent != $data_old_parent) || 
                            (Yii::$app->request->post('arbol') == 'activos' && $data_parent != $data_old_parent)
                        ){
                            if(Yii::$app->request->post('arbol') == 'activos'){
                                // Se obtiene id activo a partir de su id estructura arbol de bodega
                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->id])
                                ->One();

                                // Se obtiene bodega a partir de su id estructura arbol de bodega
                                if($data_old_parent <> '#'){
                                    $bodega = Bodega::find()
                                        ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_old_parent])
                                    ->One();
                                }else{
                                    $bodega = EstructuraArbol::find()
                                        ->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => 0, 'id_arbol' => 1])
                                    ->One();
                                }

                                // Se obtiene id estructura bodega a partir de su id estructura arbol del activo
                                // $id_nueva_bodega = EstructuraArbol::find()
                                //     ->where("id_estructura_arbol1=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                                //     ->One();

                                // Se obtiene id bodega del nuevo padre
                                $nueva_bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", [":id_estructura_arbol" => $data_parent, 'activate' => 1])
                                ->One();

                                // Datos de la asignacion actual de activo en la bodega
                                if(isset($bodega->id_bodega)){
                                    $BodegaActivoActual = BodegaActivo::find()
                                        ->where("id_activo=:id_activo AND id_bodega=:id_bodega AND activate=:activate", [":id_activo" => $activo->id_activo, 'id_bodega' => $bodega->id_bodega, 'activate' => 1])
                                    ->One();
                                }
                            }else{
                                // Se obtiene id activo a partir de su id estructura arbol de bodega
                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node->id])
                                ->One();

                                // Se obtiene bodega a partir de su id estructura arbol de bodega
                                $bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_old_parent])
                                ->One();

                                // Se obtiene id bodega del nuevo padre
                                $nueva_bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", [":id_estructura_arbol" => $data_parent, 'activate' => 1])
                                ->One();

                                // Datos de la asignacion actual de activo en la bodega
                                $BodegaActivoActual = BodegaActivo::find()
                                    ->where("id_activo=:id_activo AND id_bodega=:id_bodega AND activate=:activate", [":id_activo" => $activo->id_activo, 'id_bodega' => $bodega['attributes']['id_bodega'], 'activate' => 1])
                                ->One();
                            }

                            // Obtener id_activo del activo que es nuevo padre. Si el padre es una bodega devuelve nulo
                            $activo_padre = Activo::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                            ->One();

                            if($activo_padre->id_activo)
                                Activo::updateAll(['activo_padre_id' => $activo_padre->id_activo], 'id_activo = '.$activo->id_activo);

                            // Si esta activa la última asignacion se crea la nueva
                            if(isset($nueva_bodega->id_bodega)){
                                // Se inactiva las asignaciones existentes a bodegas
                                BodegaActivo::updateAll(['activate' => 0], 'id_activo = '.$activo->id_activo);

                                // Se asigna el activo a la bodega seleccionada
                                $BodegaActivo = new BodegaActivo();
                                $BodegaActivo->id_activo = $activo->id_activo;
                                $BodegaActivo->codigo = $activo->codigo;
                                $BodegaActivo->placa = $activo->placa;
                                $BodegaActivo->id_bodega = $nueva_bodega->id_bodega;
                                $BodegaActivo->id_ubicacion = isset($BodegaActivoActual->id_ubicacion)?$BodegaActivoActual->id_ubicacion:null;
                                $BodegaActivo->usuario_id = Yii::$app->user->id;
                                $BodegaActivo->fecha_creacion =  date('Y-m-d H:i:s');
                                $BodegaActivo->activate = isset($BodegaActivoActual->activate)?$BodegaActivoActual->activate:1;
                                if(!$BodegaActivo->save()){
                                    Yii::error("No se pudo guardar el activo en la bodega: " . print_r($BodegaActivo->getErrors(), true), "error", "application.controller.ParametrosController");
                                    $transaction->rollback();
                                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el activo en la bodega '));
                                    exit;
                                }
                            }
                        }
						// FIN PARA TRANSACCIONES DESDE EL ARBOL DE BODEGAS

                        // Consulta si el nuevo nodo padre es bodega o activo
                        $tipo_nodo_padre = EstructuraArbol::find()
                            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                        ->One();

                        // SE REALIZA INSERCION CAMBIOS EN EL ARBOL
                        $data_new_instance = json_decode(json_encode($data_new_instance), true);
                        foreach ($data_new_instance['_model']['data'][$data_parent]['children'] as $key => $value) {
							// Se busca datos del nodo movido ya sea activo o bodega
                            $model = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                            ->One();

							// Si el nodo movido es un activo. se debe actualizar sus hijos el padre arbol activos	
							$model_update = EstructuraArbol::find()
								->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
							->One();

                            if($model->id_estructura_activo && $model->id_arbol == 1){
								$padre = $data_parent;
								// Consultar si padre al que fue movido es el nodo raiz de bodegas. Para que no se genere error en el movimiento en el modulo crear bodega.
								$raiz = EstructuraArbol::find()
									->where("id_estructura_arbol=:id_estructura_arbol AND id_arbol=:id_arbol", [":id_estructura_arbol" => $padre, "id_arbol" => 2])
									->One();
								if(isset($raiz['attributes']['estructura_arbol_padre_id']) && $raiz['attributes']['estructura_arbol_padre_id'] == 0){
									// Si es nodo raiz bodega. se debe buscar el nodo raiz arbol activo
									$raiz_arbol_activo = EstructuraArbol::find()
										->where("estructura_arbol_padre_id=:estructura_arbol_padre_id AND id_arbol=:id_arbol", [":estructura_arbol_padre_id" => 0, "id_arbol" => 1])
										->One();
									$padre = $raiz_arbol_activo['attributes']['id_estructura_arbol'];
								}

                                if($tipo_nodo_padre['attributes']['id_arbol'] == 1 || $model->attributes['id_arbol'] == 1){
                                	$model_update->id_estructura_activo = $padre;
                                	$model_update->orden_activo = $key + 1;
								}

								// SI el movimiento se hace desde modulo crear bodega
								if(isset(json_decode(json_encode($data_old_instance->_model->data), true)[$data_node->id]['original']['es_activo'])){
									$model_update->estructura_arbol_padre_id = $data_parent;
								}

                                $model_update->orden = $key + 1;
							}else{
								$model_update->estructura_arbol_padre_id = $data_parent;
								$model_update->orden = $key + 1;

                                // Si el movimiento se hace desde modulo crear bodega y nodo movido es un activo
                                if($model->id_estructura_activo)
                                    $model_update->orden_activo = $key + 1;
							}

 
							$model_update->usuario_id = Yii::$app->user->id;
							$model_update->fecha_creacion = date('Y-m-d H:i:s');
							if(!$model_update->save()){
								Yii::error("No se pudo actualizar orden o posicion: " . print_r($model_update->getErrors(), true), "error", "application.controller.ParametrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => 'No se pudo actualizar orden o posicion'));exit;
							}

                            // Actualizar ubicacion en la bodega, si el movimiento se hace desde el modulo crear bodegas
                            if($model->id_estructura_activo && $model->id_arbol <> 1){
                                $bodega = Bodega::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                                ->One();

                                $activo = Activo::find()
                                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                                 ->One();

                                BodegaActivo::updateAll(['id_ubicacion' => $key + 1], 'id_activo = '.$activo['attributes']['id_activo'].' AND id_bodega = '.$bodega['attributes']['id_bodega'].' AND activate = 1 ');
                            }
                        }

						if(Yii::$app->request->post('arbol') == 'activos'){
							$id_bodega_asociado_padre = EstructuraArbol::find()
								->where("id_estructura_activo=:id_estructura_activo", [":id_estructura_activo" => $data_parent])
							->One();

							$id_bodega_asociado_nodo = EstructuraArbol::find()
								->where("id_estructura_activo=:id_estructura_activo", [":id_estructura_activo" => $array['node']['id']])
							->One();


							// echo "<pre>nuevo activo padre= ";print_r($data_parent);echo "\n";
							// echo "<pre>bodega asociado a la activo padre= ";print_r($id_bodega_asociado_padre['attributes']['id_estructura_arbol']);echo "\n";
							// echo "<pre>activo movido= ";print_r($array['node']['id']);echo "\n";
							// echo "<pre>bodega asociado al activo movido= ";print_r($id_bodega_asociado_nodo['attributes']['id_estructura_arbol']);echo "\n\n\n\n";

							if($id_bodega_asociado_nodo['attributes']['id_estructura_arbol']){
								$model_update = EstructuraArbol::find()
									->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $id_bodega_asociado_nodo['attributes']['id_estructura_arbol']])
								->One();

								$model_update->id_estructura_activo = $id_bodega_asociado_padre['attributes']['id_estructura_arbol'];
								$model_update->orden = $key + 1;
								$model_update->usuario_id = Yii::$app->user->id;
								$model_update->fecha_creacion = date('Y-m-d H:i:s');
								if(!$model_update->save()){
									Yii::error("No se pudo inactivar nodo: " . print_r($model_update->getErrors(), true), "error", "application.controller.ParametrosController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'No se pudo mover el nodo activo'));exit;
								}
							}
						}
*/

						$this->borrar_cache_taxonomia_partes($data_node->id);
						$this->borrar_cache_taxonomia_partes($data_old_parent);

                        $transaction->commit();
                        return json_encode(array('success' => 1, 'msg' => '<label>Se movio del nodo correctamente</label>'));
                        break;
                    case 'paste':
						// $data_instance = json_decode(Yii::$app->request->post('data_instance'));
						$data_instance = VariablesTemporales::findOne(['nombre_variable' => Yii::$app->request->post('formulario').'_'.Yii::$app->request->post('action').'_instance']);
						$data_instance = json_decode($data_instance->attributes['valor']);

						$data_parent = json_decode(Yii::$app->request->post('data_parent'));
						$data_old_parent = json_decode(Yii::$app->request->post('data_old_parent'));

                        // $array = json_decode(json_encode($data), true);
                        $data_original_nodo = [];
                        // echo "<pre>";print_r(Yii::$app->request->post('cant_parte'));die;

                        $padre = EstructuraArbol::find()
                            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_parent])
                        ->One();

                        $consulta_clon = EstructuraArbol::find()
                            ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $data_node[0]->id])
                        ->One();

                        $id_clon = null;
                        if(Yii::$app->request->post('clonar') == 1){
                            $id_clon = (isset($consulta_clon->id_estructura_arbol_clon))?$consulta_clon->id_estructura_arbol_clon:$data_node[0]->id;
                        }

                        // Nodo padre de la seleccion a pegar
                        $data = [
                            'nombre' => Yii::$app->request->post('text_select'),
                            'orden' => count($data_instance->_model->data->$data_parent->children),
                            'estructura_arbol_padre_id' => $data_parent,
                            'clase_original_id' => $data_parent,
                            'icono' => $data_node[0]->icon,
                            'id_arbol' => $padre->id_arbol,
                            'id_estructura_arbol_clon' => $id_clon,
                            'cant_parte' => Yii::$app->request->post('cant_parte'),
                        ];
                        // print_r($data);die;
                        $data_original_nodo[$data_node[0]->id] = $this->crearNodo($data, $transaction);

                        // CREAR NODOS IGUALES A LOS ORIGINALES
                        foreach ($data_node[0]->children_d as $key => $value) {
                            $padre = EstructuraArbol::find()
                                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $value])
                            ->One();

                            $id_clon = null;
                            if(Yii::$app->request->post('clonar') == 1)
                                $id_clon = $value;

                            $data = [
                                'nombre' => $padre['nombre'],
                                'orden' => $padre['orden'],
                                'estructura_arbol_padre_id' => $padre['estructura_arbol_padre_id'],
                                'clase_original_id' => $padre['clase_original_id'],
                                'icono' => $padre['icono'],
                                'id_arbol' => $padre->id_arbol,
                                'id_estructura_arbol_clon' => $id_clon,
                                'cant_parte' => Yii::$app->request->post('cant_parte'),
                            ];
                            $data_original_nodo[$value] = $this->crearNodo($data, $transaction);
                        }

                        // ACTUALIZAR PADRE NODO COPIADO
                        foreach ($data_original_nodo as $key => $value) {
                            $tareas = EstructuraArbol::updateAll(
                                [
                                    'estructura_arbol_padre_id' => $value,
                                    'clase_original_id' => $value
                                ], 
                                'estructura_arbol_padre_id = '.$key.' AND id_estructura_arbol BETWEEN '.min($data_original_nodo).' AND '.max($data_original_nodo)
                            );
							$this->borrar_cache_taxonomia_partes($value);
							// Actualizar taxonomia
							EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse((new Consultas)->taxonomiaNodo($value)))], 'id_estructura_arbol = '.$value);

							// Actualizar taxonomia parte
							$objetos = new FuncionesController();
							$resp = json_decode($objetos->actualizar_taxonomia_parte($value));
						}

                        $transaction->commit();
                        return json_encode(array('success' => 1, 'msg' => '<label>Se copio nodo correctamente</label>'));
                        break;
                    default:
                        return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">No se realiza alguna acción</em></label>'));
                        break; 
                }
			}else{
                return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">No se realiza alguna acción</em></label>'));
            }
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
            $model->cant_parte = isset($data['cant_parte'])?$data['cant_parte']:null;
            if(!$model->save()){
                Yii::error("No se pudo crear nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear el nodo</label>'));exit;
            }

			$this->borrar_cache_taxonomia_partes($model->id_estructura_arbol);
            return $model->id_estructura_arbol;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionConsultapadres(){
        try {
            date_default_timezone_set('America/Bogota');
            // print_r(Yii::$app->request->post('data'));die;
            if(Yii::$app->request->post('data')){
                $data = json_decode(Yii::$app->request->post('data'));
                $padres = EstructuraArbol::find()
                    ->select('est_arbol.id_estructura_arbol, est_arbol.nombre, estructura_arbol.cant_parte, estructura_arbol.ponderacion')
                    ->innerJoin('estructura_arbol AS est_arbol', 'est_arbol.id_estructura_arbol = estructura_arbol.estructura_arbol_padre_id')
                    ->where("estructura_arbol.activate=:activate AND estructura_arbol.id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => Yii::$app->request->post('data'), ':activate' => 1])
                ->All();
                $array_data = [];
                foreach ($padres as $key => $value) {
                    $array_data[] = [
                        'id' => $value['id_estructura_arbol'] , 
                        'nombre' => $value['nombre'], 
                        'cant_parte' => isset($value['cant_parte'])?$value['cant_parte']:0,
                        'ponderacion' => isset($value['ponderacion'])?$value['ponderacion']:'',
                    ];
                }
                echo json_encode(array('success' => 1, 'msg' => $array_data));exit;
            }
            echo json_encode(array('success' => 0, 'msg' => 'SIN PADRE'));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }   

    public function actionGuardarcantidadparte(){
        try {
            date_default_timezone_set('America/Bogota');
            // print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('id')){
                EstructuraArbol::updateAll(['cant_parte' => Yii::$app->request->post('cantidad'), 'ponderacion' => Yii::$app->request->post('ponderacion')], 'id_estructura_arbol = '.Yii::$app->request->post('id'));
                echo json_encode(array('success' => 1, 'msg' => '<label>Se guardo correctamente</label>'));exit;
            }
            echo json_encode(array('success' => 0, 'msg' => '<label>No se guardo</label>'));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }  

	/**
	* Se carga borra cache si se modifica la taxonomia de las partes
	**/
	private function borrar_cache_taxonomia_partes($id_nodo){
        try {
			$nodos = (new Consultas)->taxonomiaNodo($id_nodo);
			if($nodos){
				foreach($nodos AS $key_nodo => $nombre_nodo){
					Yii::$app->cache->delete('Tareasxtaxonomia-'.Yii::$app->request->baseUrl.$key_nodo);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

    public function actionAsignacionactivo_taxonomia(){
        try {
            date_default_timezone_set('America/Bogota');
            $transaction = Yii::$app->db->beginTransaction();
            if(Yii::$app->request->post('activos') && count(json_decode(Yii::$app->request->post('activos'))) > 0){
                $arbol = EstructuraArbol::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", ["id_estructura_arbol" => Yii::$app->request->post('arbol')[0], "activate" => 1])
                    ->One();
                if(empty($arbol)){
                    Yii::error("No se pudo encontrar el arbol: " . print_r($arbol->getErrors(), true), "error", "application.controller.ParametrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear la asociación en el arbol '));exit;
                }

                EstructuraArbolActivo::updateAll(['activate' => 0], 'id_arbol = '.$arbol->id_arbol.' AND id_estructura_arbol = '.Yii::$app->request->post('arbol')[0]);

                foreach (json_decode(Yii::$app->request->post('activos')) as $key => $value) {
                    $activo = Activo::find()
                        ->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => $value, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                        ->One();
                    if(!empty($activo)){
                        $model = new EstructuraArbolActivo();
                        $model->id_arbol = $arbol->id_arbol;
                        $model->id_estructura_arbol = Yii::$app->request->post('arbol')[0];
                        $model->id_activo = $activo->id_activo;
                        $model->codigo = $activo->codigo;
                        $model->placa = $activo->placa;
                        $model->usuario_id = Yii::$app->user->id;
                        $model->fecha_creacion = date('Y-m-d H:i:s');
                        $model->activate = 1;
                        if(!$model->save()){
                            Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear la asociación del activo '.$value));exit;
                        }
                    }
                }
            }else{
                echo json_encode(array('success' => 0, 'msg' => 'No se puedo guardar asociaciones.<br>No se enviaron datos'));exit;
            }
            $transaction->commit();
            echo json_encode(array('success' => 1, 'msg' => 'Se guardan las asociaciones correctamente'));exit;
            
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionConsultasignacionesactivos_taxonomia(){
        try {
            $array = [];
            $arbol = EstructuraArbol::find()
                ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", ["id_estructura_arbol" => Yii::$app->request->post('arbol')[0], "activate" => 1])
                ->One();
            if(empty($arbol)){
                Yii::error("No se pudo consultar el arbol: " . print_r($arbol->getErrors(), true), "error", "application.controller.ParametrosController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo consultar la asociación en el arbol '));exit;
            }

            $asignaciones = EstructuraArbolActivo::find()
                ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate AND id_arbol=:id_arbol", ["id_estructura_arbol" => Yii::$app->request->post('arbol')[0], "activate" => 1, 'id_arbol' => $arbol->id_arbol])
                ->All();

            foreach ($asignaciones as $key => $value) {
                $activo = Activo::find()
                    ->where("id_activo=:id_activo", ["id_activo" => $value['id_activo']])
                ->One();

                $array[] = ['id_activo' => $value['id_activo'], 'codigo' => $value['codigo'], 'nombre' => $activo->nombre];
            }

			ob_start();
            echo json_encode($array);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionAsignacionactivo_bodega(){
        try {
            date_default_timezone_set('America/Bogota');
            $msg = '';
            $transaction = Yii::$app->db->beginTransaction();
            // echo "<pre>";print_r(Yii::$app->request->post());die;
            if(Yii::$app->request->post('arbol')){
                // Crear array con activos seleccionados por el usuario
                $listado_activos_asociar = json_decode(Yii::$app->request->post('activos'));

                // id_estructura raiz de nodo raiz (empresa)
                $id_arbol_raiz = Bodega::find()
                    ->innerJoin('estructura_arbol', 'bodega.id_estructura_arbol = estructura_arbol.id_estructura_arbol')
                    ->where("estructura_arbol.id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":estructura_arbol_padre_id" => 0, ":id_arbol" => 2])
                ->One();

                // validar que se haya parametrizado en nodo raiz.
                if(!isset($id_arbol_raiz['attributes']['id_bodega'])){
                    $transaction->rollback();
                    return json_encode(array('success' => 0, 'msg' => '<label>Debe parametrizar la bodega Principal (Empresa ó Raíz)</label>'));
                }

                // Buscar data_bodega teniendo en cuenta el id_estructura_arbol
                $bodega = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => Yii::$app->request->post('arbol')[0], ":id_empresa" => Yii::$app->user->identity->id_empresa])
                ->One();

                // Inactivar todas las asignaciones cuando el usuario las elimina
				$count = count(json_decode(Yii::$app->request->post('activos')) ?? []);
                if($count == 0){
                    if($id_arbol_raiz['attributes']['id_bodega'] == $bodega['attributes']['id_bodega']){
                        $transaction->rollback();
                        return json_encode(array('success' => 0, 'msg' => '<label>Los activos deben estar por lo menos en la bodega Principal (Empresa ó Raíz)</label>'));
                    }

                   // Bodegas en las cuales esta asociado los activos elegidos por el usuario
                    $asociaciones = BodegaActivo::find()
                        ->innerJoinWith('activo', 'activo.id_activo = bodega_activo.id_activo')
                        ->where("bodega_activo.id_bodega=:id_bodega AND bodega_activo.activate=:activate
                            ", ['id_bodega' => $bodega['attributes']['id_bodega'], 'activate' => 1])
                    ->all();

                    // Se inactiva las asignaciones existentes a bodegas
                    BodegaActivo::updateAll(['activate' => 0], 'id_bodega = '.$bodega['attributes']['id_bodega']);

                    // Agregar los activos a la bodega raiz
                    foreach ($asociaciones as $key => $value) {
						$id_estructura_arbol_activo = EstructuraArbol::find()
							->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $value['activo']['attributes']['id_estructura_arbol']])
						->One();
						$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];

						$model = new BodegaActivo();
						$model->id_activo = $value['activo']['attributes']['id_activo'];
						$model->codigo = $value['activo']['attributes']['codigo'];
						$model->placa = $value['activo']['attributes']['placa'];
						$model->id_bodega = $id_arbol_raiz['attributes']['id_bodega'];
						$model->usuario_id = Yii::$app->user->id;
						$model->fecha_creacion = date('Y-m-d H:i:s');
						$model->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));
						$model->activate = 1;
						$model->id_tarea = 0;
						if(!$model->save()){
							Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
							$transaction->rollback();
							echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la asociación del activo '.$value.'</label>'));exit;
						}
                    }

                    $transaction->commit();
                    echo json_encode(array('success' => 1, 'msg' => '<label>Los activos fueron asignados a la bodega principal (Empresa)</label>'));exit;
                }

                // Validar numero max de activos que se permita asociar a la bodega
				$count = count($listado_activos_asociar ?? []);
                if($count > $bodega['attributes']['cant_max_activos']){
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear la asociación. <b>Se puede asociar máximo '.$bodega['attributes']['cant_max_activos'].' activo(s)</b>'));
                    exit;
                }

                // Crear cadena con activos seleccionados por el usuario
                $d = str_replace(']', '', str_replace('[', '', str_replace('"', '', Yii::$app->request->post('activos'))));
                // Se inactivan las asignacion del activo existentes
                BodegaActivo::updateAll(['activate' => 0], 'id_activo  IN ('.$d.") AND activate = 1 AND id_bodega <> ".$bodega['attributes']['id_bodega']);

                foreach ($listado_activos_asociar as $key => $value) {
                    $activo = Activo::find()
                        ->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => $value, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                    ->One();

                    if(!empty($activo)){
						// Verificar si el activo a esta asociado en la bodega
						$Asociado = BodegaActivo::find()
							->where("id_activo=:id_activo AND id_bodega=:id_bodega AND activate=:activate", 
								[":id_activo" => $activo->id_activo, ":id_bodega" => $bodega['attributes']['id_bodega'], ":activate" => 1]
							)
						->One();

						if(!$Asociado){
							$id_estructura_arbol_activo = EstructuraArbol::find()
								->where("id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => $activo->id_estructura_arbol])
							->One();
							$id_estructura_arbol_activo = $id_estructura_arbol_activo->attributes['id_estructura_activo'];

							$model = new BodegaActivo();
							$model->id_activo = $activo->id_activo;
							$model->codigo = $activo->codigo;
							$model->placa = $activo->placa;
							$model->id_bodega = $bodega['attributes']['id_bodega'];
							$model->usuario_id = Yii::$app->user->id;
							$model->fecha_creacion = date('Y-m-d H:i:s');
							$model->taxonomia = implode(', ',array_reverse((new consultas)->taxonomiaNodo($id_estructura_arbol_activo)));
							$model->activate = 1;
							$model->id_tarea = 0;
							if(!$model->save()){
								Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
								$transaction->rollback();
								echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo crear la asociación del activo '.$value.'</label>'));exit;
							}

							EstructuraArbol::updateAll(['estructura_arbol_padre_id' => Yii::$app->request->post('arbol')[0]], 'id_estructura_arbol = '.$activo->id_estructura_arbol);

							// consultar que el destino del movimiento sea una bodega. Para asociar al activo raiz taxonomia activo.
							$destino = Bodega::find()
								->where("id_bodega=:id_bodega AND id_empresa=:id_empresa AND id_arbol=:id_arbol", ["id_bodega" => $bodega['attributes']['id_bodega'], "id_empresa" => Yii::$app->user->identity->id_empresa, "id_arbol" => 2])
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
									->where("activo.id_activo=:id_activo", ["id_activo" => $activo->id_activo])
								->One();
								if($EstructuraArbol){
									EstructuraArbol::updateAll(['id_estructura_activo' => $EstructuraArbolPadre->attributes['id_estructura_arbol']], 'id_estructura_arbol = '.$EstructuraArbol->attributes['id_estructura_arbol']);
								}
							}
						}
                    }
                }
                $msg = '<label>Se guardan las asociaciones correctamente</label>';

            }else{
                echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar asociaciones.<br>No se enviaron datos</label>'));exit;
            }

            $transaction->commit();
            return json_encode(array('success' => 1, 'msg' => $msg));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionConsultasignacionesactivos_bodega(){
        try {
            $array = [];
            $bodega = Bodega::find()
                ->where("id_estructura_arbol=:id_estructura_arbol AND activate=:activate", ["id_estructura_arbol" => Yii::$app->request->post('arbol')[0], "activate" => 1])
                ->One();

            // Consultar si se busca por ubicacion o bodega
            $seleccion = BodegaActivo::find()
                ->select('id_ubicacion')
                ->where("id_ubicacion=:id_ubicacion AND activate=:activate", ["id_ubicacion" => $bodega['id_bodega'], "activate" => 1])
                ->All();

            if($seleccion){
                $asignaciones = BodegaActivo::find()
                    ->where("id_bodega=:id_ubicacion AND activate=:activate", ["id_ubicacion" => $bodega['id_bodega'], "activate" => 1])
                    ->All();
            }else{
                $asignaciones = BodegaActivo::find()
                    ->where("id_bodega=:id_bodega AND activate=:activate AND id_ubicacion IS NULL", ["id_bodega" => $bodega['id_bodega'], "activate" => 1])
                    ->All();
            }

            foreach ($asignaciones as $key => $value) {
                $activo = Activo::find()
                    ->where("id_activo=:id_activo", ["id_activo" => $value['id_activo']])
                ->One();

                $array[] = ['id_activo' => $value['id_activo'], 'codigo' => $value['codigo'], 'nombre' => $activo->nombre];
            }            


            ob_start();
            echo json_encode($array);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	/**
	* Se carga formulario centro de costo y guarda parametrizacion del centro de costo
	**/
    public function actionCentrocosto(){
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

            // if(Yii::$app->request->post('Ubicacion')['id_cuenta_contable']){
                // $model = Ubicacion::findOne(['id_cuenta_contable' => Yii::$app->request->post('Ubicacion')['id_ubicacion']]);

				// $codigo = $model->codigo;
				// // Si no tiene permiso edición no se puede editar codigo
				// if(isset($permisos[11])){
					// $codigo = Yii::$app->request->post('Ubicacion')['codigo'];
				// }

				// $orden = 1;
			// }else{
                // $model = new Ubicacion();
				// $codigo = Yii::$app->request->post('Ubicacion')['codigo'];
				// $orden = 1;
            // }

            if(Yii::$app->request->post('Ubicacion')['id_ubicacion'] && isset($permisos[3])){
                $model = Ubicacion::findOne(['id_ubicacion' => Yii::$app->request->post('Ubicacion')['id_ubicacion']]);
				$ubicacion_padre_id = $model->ubicacion_padre_id;
				$codigo = $model->codigo;
				// Si no tiene permiso edición no se puede editar codigo
				if(isset($permisos[11])){
					$codigo = Yii::$app->request->post('Ubicacion')['codigo'];
				}

				$orden = 1;
			}else{
				if(isset($permisos[2]) || isset($permisos[1])){
					$model = new Ubicacion();
					$codigo = Yii::$app->request->post('Ubicacion')['codigo'];
					$orden = 1;	
				}
            }

            if ($model->load(Yii::$app->request->post())) {
				// Si no se elije padre se deja como padre la raiz
				if(!Yii::$app->request->post('Ubicacion')['ubicacion_padre_id']){
					$model->ubicacion_padre_id = 0;
				}
				
				// Si se elige como padre el mismo nodo. Se deja en padre actual.
				if($model->id_ubicacion == $model->ubicacion_padre_id){
					$model->ubicacion_padre_id = $ubicacion_padre_id;
				}

                $transaction = Yii::$app->db->beginTransaction();
                $model->codigo = $codigo;
                $model->orden = $orden;
                $model->usuario_id = Yii::$app->user->id;
                $model->id_empresa = Yii::$app->user->identity->id_empresa;
                if(!$model->save()){
                    Yii::error("No se pudo guardar la Ubicacion: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la Ubicacion '));
                    exit;
                }

                $transaction->commit();			
                Yii::$app->controller->refresh();
            }

			$Ubicacion = Ubicacion::find()
				->orderBy(['nombre' => SORT_ASC])
			->All();	
			$array_ubicacion = [];
			foreach ($Ubicacion as $key => $value) {
				$array_ubicacion[$value['id_ubicacion']] = $value['codigo'].' - '.$value['nombre'];
			}

            return $this->render('centro_costo', [
                'id_modulo' => $id_modulo['id_elemento'],
				'model_ubicacion' => new Ubicacion(),
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'array_ubicacion' => $array_ubicacion,
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }	
	
	/**
	* Se carga informacion del arbol centro de costo
	**/
    public function actionArbolcentrocosto(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbolCentroCosto();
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

	/**
	* Consultar descripción de centro de costo
	* variable de entrada id_estructura_arbol centro de costo
	**/
    public function actionBuscardesdearbolcentrocosto(){
        try {
			if(!Yii::$app->request->post('id_ubicacion')[0]){
				return json_encode(array('success' => 0, 'msg' => '<label>No se ha elegido un centro de costo.</label>'));
			}

			$Ubicacion = Ubicacion::findOne(['id_ubicacion' => Yii::$app->request->post('id_ubicacion')[0],]);
			$data = [];
			if($Ubicacion){
				// print_r($Activo['attributes']);die;
				$data['id_ubicacion'] = $Ubicacion['attributes']['id_ubicacion'];
				$data['codigo'] = $Ubicacion['attributes']['codigo'];
				$data['nombre'] = $Ubicacion['attributes']['nombre'];
				$data['descripcion'] = $Ubicacion['attributes']['descripcion'];
				$data['orden'] = $Ubicacion['attributes']['orden'];				
				$data['ubicacion_padre_id'] = $Ubicacion['attributes']['ubicacion_padre_id'];
				$data['activate'] = $Ubicacion['attributes']['activate'];
				return json_encode(array('success' => 1, 'msg' => $data));
			}
			return json_encode(array('success' => 0, 'msg' => '<label>No se ha encontrado información del centro costo.</label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

	/**
	* Importar información de centros de costo
	* variable de entrada codigo centro de costo
	**/
    public function actionImportarinfocentrocosto(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			date_default_timezone_set('America/Bogota');
			if(TRIM(Yii::$app->request->post('identificacion'))){
				$permisos = json_decode( Yii::$app->request->post('permisos'), true );
				if(!$permisos[2]){
					return json_encode(array('success' => 0, 'msg' => '<label>ERROR! No tiene permisos para crear centros de costo</label>'));exit;
				}

				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.VehiculoController");
						$array_partes['success'] = $resp->success;
						$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
						return json_encode($array_partes);
						exit();
					}
				}

				$transaction = Yii::$app->db->beginTransaction();

				$parametros = "
					<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
					<p_ccc>".TRIM(Yii::$app->request->post('identificacion'))."</p_ccc>
				";
				// die("<pre>".$parametros);

				$objetos = new SuministrosController(null, null);
				$result = $objetos->consultaSIESA($parametros, 'CENTROCOSTO');

				// echo "<pre>result = ";print_r($result); die;
				if(isset($result->success) && $result->success == 0){
					return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
				}
				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a); die;
				$data = [];
				if($a){
					if($a[0]){
						foreach($a AS $key => $data){
							$ubicacion_existente = Ubicacion::findOne(['id_ubicacion' => $data['rowid'], 'activate' => 1]);
							if(!$ubicacion_existente){
								$centrocosto = new Ubicacion();
								$centrocosto->id_ubicacion = $data['rowid'];
								$centrocosto->codigo = TRIM($data['f283_id']);
								$centrocosto->nombre = TRIM($data['centro_costo']);
								$centrocosto->descripcion = TRIM($data['']);
								$centrocosto->usuario_id = Yii::$app->user->id;
								$centrocosto->fecha_creacion = date('Y-m-d H:i:s');
								$centrocosto->activate = 1;
								$centrocosto->ubicacion_padre_id = ($data['f283_id_padre'])?$data['f283_id_padre']:0;
								$centrocosto->id_empresa = Yii::$app->user->identity->id_empresa;
								$centrocosto->orden = 1;
								if(!$centrocosto->save()){
									Yii::error("No se pudo guardar el CentroCosto: " . print_r($centrocosto->getErrors(), true), "error", "application.controllerParametrosController");
									$transaction->rollback();
									$lista_errores = '';
									foreach($centrocosto->getErrors() AS $errors){
										foreach($errors AS $errors1){
											$lista_errores.= '<li>'.$errors1.'</li>';
										}
									}
									return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar el Centro Costo.'.$lista_errores.'</label>'));
									exit;
								}
							}
						}
					}else{
						$ubicacion_padre_existente = Ubicacion::findOne(['id_ubicacion' => $a['f283_id_padre'], 'activate' => 1]);
						if(!$ubicacion_padre_existente && $a['f283_id_padre']){
							return json_encode(array('success' => 0, 'msg' => '<label>Error el centro costo padre <u>'.$a['f283_id_padre'].'</u> no existe</label>'));
							exit;
						}

						$ubicacion_existente = Ubicacion::findOne(['id_ubicacion' => $a['rowid'], 'activate' => 1]);
						if(!$ubicacion_existente){
							$centrocosto = new Ubicacion();
							$centrocosto->id_ubicacion = $a['rowid'];
							$centrocosto->codigo = TRIM($a['f283_id']);
							$centrocosto->nombre = TRIM($a['centro_costo']);
							$centrocosto->descripcion = TRIM($a['centro_costo']);
							$centrocosto->usuario_id = Yii::$app->user->id;
							$centrocosto->fecha_creacion = date('Y-m-d H:i:s');
							$centrocosto->activate = 1;
							$centrocosto->ubicacion_padre_id = ($a['f283_id_padre'])?$a['f283_id_padre']:0;
							$centrocosto->id_empresa = Yii::$app->user->identity->id_empresa;
							$centrocosto->orden = 1;
							if(!$centrocosto->save()){
								Yii::error("No se pudo guardar el CentroCosto: " . print_r($centrocosto->getErrors(), true), "error", "application.controllerParametrosController");
								$transaction->rollback();
								$lista_errores = '';
								foreach($centrocosto->getErrors() AS $errors){
									foreach($errors AS $errors1){
										$lista_errores.= '<li>'.$errors1.'</li>';
									}
								}
								return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar el Centro Costo.'.$lista_errores.'</label>'));
								exit;
							}else{
								// return json_encode(array('success' => 2, 'msg' => '<label>El centro de costo a importar ya existe</label>'));
								// exit;
							}
						}
					}
				}else{
					return json_encode(array('success' => 2, 'msg' => '<label>El centro de costo a importar no existe</label>'));
					exit;
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>La importación se realizó correctamente.<label>'));
			}else{
				return json_encode(array('success' => 2, 'msg' => '<label>No se ha digitado un código del centro costo.<label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Se carga formulario cuenta contable y guarda parametrizacion del centro de costo
	**/
    public function actionCuentacontable(){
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

            if(Yii::$app->request->post('CuentaContable')['id_cuenta_contable'] && isset($permisos[3])){
                $model = CuentaContable::findOne(['id_cuenta_contable' => Yii::$app->request->post('CuentaContable')['id_cuenta_contable']]);
				$cuenta_contable_padre_id = $model->cuenta_contable_padre_id;
				$codigo = $model->codigo;
				// Si no tiene permiso edición no se puede editar codigo
				if(isset($permisos[11])){
					$codigo = Yii::$app->request->post('CuentaContable')['codigo'];
				}

				$orden = 1;
			}else{
				if(isset($permisos[2]) || isset($permisos[1])){
					$model = new CuentaContable();
					$codigo = Yii::$app->request->post('CuentaContable')['codigo'];
					$orden = 1;
				}
            }
			
            if ($model->load(Yii::$app->request->post()) && $codigo) {
				// Si no se elije padre se deja como padre la raiz
				if(!Yii::$app->request->post('CuentaContable')['cuenta_contable_padre_id']){
					$model->cuenta_contable_padre_id = 0;
				}

				// Si se elige como padre el mismo nodo. Se deja en padre actual.
				if($model->id_cuenta_contable == $model->cuenta_contable_padre_id){
					$model->cuenta_contable_padre_id = $cuenta_contable_padre_id;
				}	

                $transaction = Yii::$app->db->beginTransaction();
                $model->codigo = $codigo;
                $model->orden = $orden;
                $model->usuario_id = Yii::$app->user->id;
                $model->id_empresa = Yii::$app->user->identity->id_empresa;
                if(!$model->save()){
                    Yii::error("No se pudo guardar la CuentaContable: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar la CuentaContable '));
                    exit;
                }

                $transaction->commit();
                Yii::$app->controller->refresh();
            }

			
			$CuentaContable = CuentaContable::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
			$array_cuentascontables = [];
			foreach ($CuentaContable as $key => $value) {
				$array_cuentascontables[$value['id_cuenta_contable']] = $value['codigo'].' - '.$value['nombre'];
			}

            return $this->render('cuenta_contable', [
                'id_modulo' => $id_modulo['id_elemento'],
				'model_cuentacontable' => new CuentaContable(),
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
				'array_cuentascontables' => $array_cuentascontables,				
                'permisos' => $permisos,
            ]
            );
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
	
	/**
	* Se carga informacion del arbol centro de costo
	**/
    public function actionArbolcuentacontable(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->estructuraArbolCuentaContable();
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

	/**
	* Consultar data cuenta contable
	* variable de entrada id_cuenta_contable
	**/
    public function actionBuscardesdearbolcuentacontable(){
        try {
			if(!Yii::$app->request->post('id_cuenta_contable')[0]){
				return json_encode(array('success' => 0, 'msg' => '<label>No se ha elegido cuenta contable.<label>'));
			}

			$CuentaContable = CuentaContable::findOne(['id_cuenta_contable' => Yii::$app->request->post('id_cuenta_contable')[0],]);
			$data = [];
			if($CuentaContable){
				// print_r($Activo['attributes']);die;
				$data['id_cuenta_contable'] = $CuentaContable['attributes']['id_cuenta_contable'];
				$data['codigo'] = $CuentaContable['attributes']['codigo'];
				$data['nombre'] = $CuentaContable['attributes']['nombre'];				
				$data['descripcion'] = $CuentaContable['attributes']['descripcion'];				
				$data['orden'] = $CuentaContable['attributes']['orden'];
				$data['cuenta_contable_padre_id'] = $CuentaContable['attributes']['cuenta_contable_padre_id'];
				$data['activate'] = $CuentaContable['attributes']['activate'];
				return json_encode(array('success' => 1, 'msg' => $data));
			}
			return json_encode(array('success' => 0, 'msg' => '<label>No se ha encontrado información de la cuenta_contable.<label>'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
	}

	/**
	* Importar información de cuentas contables
	* variable de entrada codigo cuentas contables
	**/
    public function actionImportarinfocuentacontable(){
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

			date_default_timezone_set('America/Bogota');
			if(TRIM(Yii::$app->request->post('identificacion'))){
				$permisos = json_decode( Yii::$app->request->post('permisos'), true );
				if(!$permisos[2]){
					return json_encode(array('success' => 0, 'msg' => '<label>ERROR! No tiene permisos para crear cuentas contables</label>'));exit;
				}

				if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
					// Validar disponibilidad WS SIESA
					$objetos = new FuncionesController();
					$resp = json_decode($objetos->disponibilidadWSSIESA());
					// echo "<pre>";print_r($resp);
					if($resp->success == 0){
						Yii::error($resp->msg, "error", "application.controller.VehiculoController");
						$array_partes['success'] = $resp->success;
						$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
						return json_encode($array_partes);
						exit();
					}
				}

				$transaction = Yii::$app->db->beginTransaction();

				$parametros = "
					<p_id>".Yii::$app->params['consumo_ws_siesa']['IdCia']."</p_id>
					<p_plan>".Yii::$app->params['plan_cuentas_contables']."</p_plan>
					<p_ccc>".TRIM(Yii::$app->request->post('identificacion'))."</p_ccc>
				";
				// die("<pre>".$parametros);

				$objetos = new SuministrosController(null, null);
				$result = $objetos->consultaSIESA($parametros, 'CUENTACONTABLE');

				// echo "<pre>result = ";print_r($result); die;
				if(isset($result->success) && $result->success == 0){
					return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
				}
				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a); die;
				$data = [];
				if($a){
					if($a[0]){
						foreach($a AS $key => $data){
							$cuenta_existente = CuentaContable::findOne(['id_cuenta_contable' => $data['rowid'], 'activate' => 1]);
							if(!$cuenta_existente){
								$cuentacontable = new CuentaContable();
								$cuentacontable->id_cuenta_contable = $data['rowid'];
								$cuentacontable->codigo = TRIM($data['f252_id']);
								$cuentacontable->nombre = TRIM($data['cuenta_contable']);
								$cuentacontable->descripcion = TRIM($data['cuenta_contable']);
								$cuentacontable->usuario_id = Yii::$app->user->id;
								$cuentacontable->fecha_creacion = date('Y-m-d H:i:s');
								$cuentacontable->activate = 1;
								$cuentacontable->cuenta_contable_padre_id = ($data['f252_id_padre'])?$data['f252_id_padre']:0;
								$cuentacontable->id_empresa = Yii::$app->user->identity->id_empresa;
								$cuentacontable->orden = TRIM($data['f252_nivel']);
								if(!$cuentacontable->save()){
									Yii::error("No se pudo guardar el CuentaContable: " . print_r($cuentacontable->getErrors(), true), "error", "application.controllerParametrosController");
									$transaction->rollback();
									$lista_errores = '';
									foreach($cuentacontable->getErrors() AS $errors){
										foreach($errors AS $errors1){
											$lista_errores.= '<li>'.$errors1.'</li>';
										}
									}
									return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar la cuenta contable.'.$lista_errores.'</label>'));
									exit;
								}
							}
						}
					}else{
						$cuenta_padre_existente = CuentaContable::findOne(['id_cuenta_contable' => $a['f252_id_padre'], 'activate' => 1]);
						if(!$cuenta_padre_existente && $a['f252_id_padre']){
							return json_encode(array('success' => 0, 'msg' => '<label>Error la cuenta contable padre <u>'.$a['f252_id_padre'].'</u> no existe</label>'));
							exit;
						}

						$cuenta_existente = CuentaContable::findOne(['id_cuenta_contable' => $a['rowid'], 'activate' => 1]);
						if(!$cuenta_existente){
							$cuentacontable = new CuentaContable();
							$cuentacontable->id_cuenta_contable = $a['rowid'];
							$cuentacontable->codigo = TRIM($a['f252_id']);
							$cuentacontable->nombre = TRIM($a['cuenta_contable']);
							$cuentacontable->descripcion = TRIM($a['cuenta_contable']);
							$cuentacontable->usuario_id = Yii::$app->user->id;
							$cuentacontable->fecha_creacion = date('Y-m-d H:i:s');
							$cuentacontable->activate = 1;
							$cuentacontable->cuenta_contable_padre_id = ($a['f252_id_padre'])?$a['f252_id_padre']:0;
							$cuentacontable->id_empresa = Yii::$app->user->identity->id_empresa;
							$cuentacontable->orden = TRIM($a['f252_nivel']);
							if(!$cuentacontable->save()){
								Yii::error("No se pudo guardar el CuentaContable: " . print_r($cuentacontable->getErrors(), true), "error", "application.controllerParametrosController");
								$transaction->rollback();
								$lista_errores = '';
								foreach($cuentacontable->getErrors() AS $errors){
									foreach($errors AS $errors1){
										$lista_errores.= '<li>'.$errors1.'</li>';
									}
								}
								return json_encode(array('success' => 0, 'msg' => '<label>Error al insertar la cuenta contable.'.$lista_errores.'</label>'));
								exit;
							}
						}else{
							return json_encode(array('success' => 2, 'msg' => '<label>La cuenta a importar ya existe</label>'));
							exit;
						}
					}
				}else{
					return json_encode(array('success' => 2, 'msg' => '<label>La cuenta a importar no existe</label>'));
					exit;
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => '<label>La importación se realizó correctamente.<label>'));
			}else{
				return json_encode(array('success' => 2, 'msg' => '<label>No se ha digitado un código de la cuenta contable.<label>'));
			}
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
