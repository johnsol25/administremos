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
use app\models\Consultas;
use app\models\IndicadorPesv;
use app\models\IndicadorPesvSearch;
use app\models\IndicadorPesvPerfil;

use app\models\Elemento_menu;
use app\models\SistemaMedida;
use app\models\Empleado;
use app\models\IndicadorDesempeno;
use app\models\ClasificacionConfiabilidadRrhh;


class IndicadoresgestionController extends Controller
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

	/**
    * Método para verificar los accesos
    *
    * @return string
    */
    public function verificarAcceso(){
        if(!isset(Yii::$app->user->identity)){
            return 1;
        }

        $objeto = Yii::$app->user->identity->menu;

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

    /**
    * Método para consultar permisos
    *
    */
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
    ** Método de vista de todos los indicadores
    **/
    public function actionIndicadoresgenerales($uso=null){
        try {
            $respuesta = $this->verificarAcceso(); 

			$codigo_indicador = Yii::$app->request->post('codigo_indicador')?Yii::$app->request->post('codigo_indicador'):Yii::$app->request->get('codigo_indicador');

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

            if($_GET['x']){
                $Indicadores = IndicadorPesvPerfil::find()
                    ->where("activate=:activate AND id_indicador_pesv=:id_indicador_pesv", [":activate" => 1,":id_indicador_pesv" => 51])
                    ->andWhere(["=", "id_perfil", Yii::$app->user->identity->id_perfil])
                ->All();
                $Indicador = IndicadorPesv::find()
                    ->where("activate=:activate AND id_indicador_pesv=:id_indicador_pesv", [":activate" => 1,":id_indicador_pesv" => 51])
                ->One();

                if($Indicadores){
                   return $this->renderPartial('indicadoruso', [
                        'indicador' => $Indicador,
                    ]);exit; 
                }else{
                    return $this->renderPartial('error', [
                    'name' => 'Indicador de uso general de Administremos',
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                    ]);exit;
                }   
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("id_version_pesv=:id_version_pesv AND id_elemento=:id_elemento", ["id_version_pesv" => Yii::$app->user->identity->id_version_pesv,":id_elemento" => (Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id')])
            ->One();

			// echo "<pre>respuesta : ";print_r($respuesta);
			// echo "<pre>id_modulo : ";print_r($id_modulo);

            $permisos = $this->consultaPermisos($id_modulo['elemento_padre_id'], $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $id_elemento = (Yii::$app->request->post('id_seleccionado') || Yii::$app->request->post('id_seleccionado')=='0')?Yii::$app->request->post('id_seleccionado'):Yii::$app->request->get('id_seleccionado');;

            $sql='CALL proc_contar_filas_tabla()';
            $result = Yii::$app->db->createCommand($sql)->execute();

            $unidad = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad = [];
            foreach ($unidad as $key => $value) {
                $array_unidad[$value->id_sistema_medida] = $value->nombre;
            }

			//Definir id empleado que se evaluará según el indicador indicador operador
            if($codigo_indicador=='INDDES'){
                $id_empleado_evaluar= Yii::$app->user->identity->empleado_id;

                //Definir si el operador tiene información para mostrar
                $registros_existentes=IndicadorDesempeno::find()
                    ->where("id_empleado=:id_empleado", [":id_empleado" => $id_empleado_evaluar])
                ->All();

                //Si el operador tiene registros en la tabla indicador desempeño, se consulta su información 
                if($registros_existentes){

                    $periodos_empleado=(new IndicadorDesempeno)->periodos_empleado($id_empleado_evaluar);
                    if($periodos_empleado){
                        foreach ($periodos_empleado as $periodo_anual => $meses) {
                            $ultimo_periodo_anual=$periodo_anual;
                            foreach ($meses as $key1 => $value1) {
                                $ultimo_mes=$key1;
                            }
                        }   
                    }


                    $periodo_anual = (Yii::$app->request->post('periodo_anual'))?Yii::$app->request->post('periodo_anual'):$ultimo_periodo_anual;
                    $mes = (Yii::$app->request->post('mes'))?Yii::$app->request->post('mes'):$ultimo_mes;

                    $resultado_operador=(new IndicadorDesempeno)->datos_empleado($id_empleado_evaluar,$periodo_anual,$mes);
                    $calificacion_total=(new IndicadorDesempeno)->calificacion_total($id_empleado_evaluar);
                    

                    //Como hay datos del operador, se realiza consulta sobe el detalle mensual de la persona (totales e información)
                        //Los valores de "ultimo_periodo_anual y ultimo_mes" se utilizan de entrada, cuando se utilizan los filtros se calculan de la siguiente forma

                    if(Yii::$app->request->post('dias')){
                        $dias = explode(',', Yii::$app->request->post('dias'));
                        $dia_inicio = $dias[0];
                        $dia_fin = $dias[1];
                    }else{
                        $dia_inicio = "01";
                        $dia_fin = date('t',strtotime($fecha_inicio));
                    }

                    $fecha_inicio = "'".$periodo_anual.'-'.$mes."-".$dia_inicio."'";
                    $fecha_fin = "'".$periodo_anual.'-'.$mes."-".$dia_fin."'";


                    //Traer el resultado mensual del operador
                    $detalle_mensual = (new IndicadorDesempeno)->detalle_mensual_desempeno($id_empleado_evaluar,$fecha_inicio,$fecha_fin); 


                //El operador no tiene registros en la tabla indicador de desempeño
                }
            }

			//Definir id empleado que se evaluará según el indicador indicador ahijados
            if($codigo_indicador=='IDAHI'){
                //Definir el año y mes a visualizar dependiendo si hay filtrada la información o no
                $periodo_anual = (Yii::$app->request->post('periodo_anual'))?Yii::$app->request->post('periodo_anual'):date("Y");
                $mes = (Yii::$app->request->post('mes'))?Yii::$app->request->post('mes'):date("n");

                //Consultar la información de los ahijados en el periodo definido, muestra información si fue padrino en ese mmento
                $resultado_padrino=(new IndicadorDesempeno)->datos_ahijados(Yii::$app->user->identity->empleado_id,$periodo_anual,$mes);

				$count = count($resultado_padrino ?? []);
				if($count > 0){
					$id_empleado_evaluar=Yii::$app->request->post('id_empleado_evaluar');
				}else{
					$id_empleado_evaluar=null;
				}

                if(!$id_empleado_evaluar && count($resultado_padrino) > 0)
                    $id_empleado_evaluar=array_shift(array_keys($resultado_padrino));                

                if($resultado_padrino){
                    //Arreglo para el listado de ahijados
                    $array_ahijados = [];

                    foreach ($resultado_padrino as $key => $value) {
						if($value){
							foreach ($value as $key1 => $value1) {
								if($key1=='empleado'){
									$array_ahijados[$key] = $value1['codigo'].' - '.$value1['nombre'];
								}
							}
						}
                    }

                    //Seleccionar la información del empleado según el uso o ausencia del filtro.
                    $resultado_ahijado=(new IndicadorDesempeno)->datos_empleado($id_empleado_evaluar,$periodo_anual,$mes);

                    $periodos=(new IndicadorDesempeno)->periodos(Yii::$app->user->identity->empleado_id);

                    // echo "<pre>";print_r($resultado_ahijado);die;
                    if($resultado_ahijado['resultado_mensual']){
                        foreach ($resultado_ahijado['resultado_mensual'] as $key => $value) {
                            $ultimo_periodo_anual=$key;
                            foreach ($value as $key1 => $value1) {
                                $ultimo_mes=$key1;
                            }
                        }
                    }

                    //Realizar consulta sobe el detalle mensual de la persona (totales e información)
                    //Novedades especificas de un dia de un mes
                    if(Yii::$app->request->post('novedad')){                    
                        $novedades_detalle=(new IndicadorDesempeno)->detalle_novedades($id_empleado_evaluar,$periodo_anual,$mes,Yii::$app->request->post('novedad'));
                    }else{
                        //Novedades iniciales completas 
                        $novedades_detalle=(new IndicadorDesempeno)->detalle_novedades($id_empleado_evaluar,$periodo_anual,$mes,null);
                    }
                    if(!$novedades_detalle){
                        $novedades_detalle[$id_novedad]=[
                            'id_novedad' => null,
                            'nombre_empleado' => null,
                            'novedad' => null,
                            'def_novedad' => null,
                            'explicacion_novedad_empleado' => null,
                            'fecha_inicio_novedad' => null,
                            'fecha_fin_novedad' => null,
                            'valor_desincentivo' => null,
                            'valor_descontado' => null
                        ];
                    }
                }else{
                    $resultado_padrino=0;
                }
            }

            $novedades = ClasificacionConfiabilidadRrhh::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_novedades = [];
            foreach ($novedades as $key => $value) {
                $array_novedades[$value->id_clas_conf_rrhh] = $value->area['nombre'].' - '.$value->descripcion;
            }

            $novedad=Yii::$app->request->post('novedad')?Yii::$app->request->post('novedad'):null;
// echo "<pre>";print_r($periodos);die;
            return $this->render('indicadoresgestion', [
                'id_modulo' => $id_modulo['elemento_padre_id'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($id_modulo['id_elemento']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'indicadores' => (new Consultas)->indicadores(null,(Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id')),
                'permisos' => $permisos,
                'id_elemento_seleccionado' => isset($id_elemento)?$id_elemento:-1,
                'id_elemento_padre' =>(Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id'),
                'array_unidad' => $array_unidad,

                'id_empleado_evaluar' => $id_empleado_evaluar,
                'registros_existentes' => $registros_existentes,

                'array_ahijados' => $array_ahijados,
                'resultado_ahijado' => $resultado_ahijado,
                'resultado_padrino' => $resultado_padrino,
                'resultado_operador' => $resultado_operador,

                'detalle_mensual' => $detalle_mensual,
                'array_novedades' => $array_novedades,
                'novedades_cont' => $novedades_cont,
                'novedades_detalle' => $novedades_detalle,

                'periodo_anual' => $periodo_anual,           
                'mes' =>  $mes,
                'dia_inicio' => $dias[0],
                'dia_fin' => $dias[1],
                'novedad' => $novedad,
                
                'periodos' => $periodos,
                'periodos_empleado' => $periodos_empleado,
                'calificacion_total' => $calificacion_total,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionIndicadores($uso=null){
        try {
            $respuesta = $this->verificarAcceso();
// echo "<pre>respuesta : ";print_r($respuesta);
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

			$id_elemento = 457;

            // Se obtiene el id del elemento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("id_version_pesv=:id_version_pesv AND id_elemento=:id_elemento", ["id_version_pesv" => Yii::$app->user->identity->id_version_pesv,":id_elemento" => $id_elemento])
            ->One();
			// echo "<pre>id_modulo : ";print_r($id_modulo);die;
            $permisos = $this->consultaPermisos($id_elemento, $id_modulo['elemento_padre_id']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

// echo Yii::$app->request->get('id');
// echo Yii::$app->request->post('idUbicacion');

			$indicador = IndicadorPesv::findOne(['id_elemento' => Yii::$app->request->post('idUbicacion'), 'activate' => 1]);
			// echo "<pre>";print_r($indicador->id_indicador_pesv);

			// Se consulta si usuario logeado puede visualizar el indicador.
			$visualizar = IndicadorPesvPerfil::findOne(['id_indicador_pesv' => $indicador->id_indicador_pesv, 'id_perfil' => Yii::$app->user->identity->id_perfil, 'activate' => 1]);
			$visualizacion = 0;
			if($visualizar){
				$visualizacion = 1;
			}

			$cantindicador = IndicadorPesv::find()
				->where('id_elemento=:id_elemento AND activate=:activate', ['id_elemento' => Yii::$app->request->post('idUbicacion'), ':activate' => 1])
			->count();

            return $this->render('indicadoresgestion', [
                'id_modulo' => $id_modulo['elemento_padre_id'],
                'modulo' => (new Users)->armarNombreModulo($id_modulo['id_elemento']),
                'id_formulario' => $respuesta['key'],
				'id_indicador_pesv' => $indicador->id_indicador_pesv,
				'cantidad_asociaciones' => $cantindicador,
				'visualizacion' => $visualizacion,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    public function actionIndicadoresgeneralesweb($uso=null){
        try {
            $respuesta = $this->verificarAcceso(); 

            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            // if($respuesta == 2){
                // return $this->render('error', [
                    // 'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    // 'message' => Yii::$app->params['errores_sistema']['error_seccion'],
                // ]);
            // }

            if($_GET['x']){
                $Indicadores = IndicadorPesvPerfil::find()
                    ->where("activate=:activate AND id_indicador_pesv=:id_indicador_pesv", [":activate" => 1,":id_indicador_pesv" => 51])
                    ->andWhere(["=", "id_perfil", Yii::$app->user->identity->id_perfil])
                ->All();
                $Indicador = IndicadorPesv::find()
                    ->where("activate=:activate AND id_indicador_pesv=:id_indicador_pesv", [":activate" => 1,":id_indicador_pesv" => 51])
                ->One();

                if($Indicadores){
                   return $this->renderPartial('indicadoruso', [
                        'indicador' => $Indicador,
                    ]);exit; 
                }else{
                    return $this->renderPartial('error', [
                    'name' => 'Indicador de uso general de Administremos',
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                    ]);exit;
                }   
            }

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
                ->where("id_version_pesv=:id_version_pesv AND id_elemento=:id_elemento", ["id_version_pesv" => Yii::$app->user->identity->id_version_pesv,":id_elemento" => (Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id')])
            ->One();

            // $permisos = $this->consultaPermisos($id_modulo['elemento_padre_id'], $respuesta['key']);
			$permisos[1] = 'Ver en pantalla';
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

            $unidad = SistemaMedida::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_unidad = [];
            foreach ($unidad as $key => $value) {
                $array_unidad[$value->id_sistema_medida] = $value->nombre;
            }

			$id_empleado_evaluar= Yii::$app->user->identity->empleado_id;

			//Definir si el operador tiene información para mostrar
			$registros_existentes=IndicadorDesempeno::find()
				->where("id_empleado=:id_empleado", [":id_empleado" => $id_empleado_evaluar])
			->All();

			//Si el operador tiene registros en la tabla indicador desempeño, se consulta su información 
			if($registros_existentes){

				$periodos_empleado=(new IndicadorDesempeno)->periodos_empleado($id_empleado_evaluar);
				if($periodos_empleado){
					foreach ($periodos_empleado as $periodo_anual => $meses) {
						$ultimo_periodo_anual=$periodo_anual;
						foreach ($meses as $key1 => $value1) {
							$ultimo_mes=$key1;
						}
					}   
				}

				$periodo_anual = (Yii::$app->request->post('periodo_anual'))?Yii::$app->request->post('periodo_anual'):$ultimo_periodo_anual;
				$mes = (Yii::$app->request->post('mes'))?Yii::$app->request->post('mes'):$ultimo_mes;
				if($periodo_anual){
					$resultado_operador=(new IndicadorDesempeno)->datos_empleado($id_empleado_evaluar,$periodo_anual,$mes);
					$calificacion_total=(new IndicadorDesempeno)->calificacion_total($id_empleado_evaluar,$periodo_anual);
				}
				//Como hay datos del operador, se realiza consulta sobe el detalle mensual de la persona (totales e información)
					//Los valores de "ultimo_periodo_anual y ultimo_mes" se utilizan de entrada, cuando se utilizan los filtros se calculan de la siguiente forma

				if(Yii::$app->request->post('dias')){
					$dias = explode(',', Yii::$app->request->post('dias'));
					$dia_inicio = $dias[0];
					$dia_fin = $dias[1];
				}else{
					$dia_inicio = "01";
					$dia_fin = date('t',strtotime($fecha_inicio));
				}

				$fecha_inicio = "'".$periodo_anual.'-'.$mes."-".$dia_inicio."'";
				$fecha_fin = "'".$periodo_anual.'-'.$mes."-".$dia_fin."'";


				//Traer el resultado mensual del operador
				$detalle_mensual = (new IndicadorDesempeno)->detalle_mensual_desempeno($id_empleado_evaluar,$fecha_inicio,$fecha_fin); 


			//El operador no tiene registros en la tabla indicador de desempeño
			}

            $novedades = ClasificacionConfiabilidadRrhh::find()
                ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_novedades = [];
            foreach ($novedades as $key => $value) {
                $array_novedades[$value->id_clas_conf_rrhh] = $value->area['nombre'].' - '.$value->descripcion;
            }

            $novedad=Yii::$app->request->post('novedad')?Yii::$app->request->post('novedad'):null;

			$indicador_desempenio = IndicadorPesv::findOne(['codigo' => 'INDDES'])->attributes['id_indicador_pesv'];
            return $this->render('indicadoresgestionweb', [
                'id_modulo' => $id_modulo['elemento_padre_id'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($id_modulo['id_elemento']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'indicadores' => (new Consultas)->indicadores($indicador_desempenio, (Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id')),
                'permisos' => $permisos,
                'id_elemento_seleccionado' => 0,
                'id_elemento_padre' =>(Yii::$app->request->get('id'))?Yii::$app->request->get('id'):Yii::$app->request->post('id'),
                'array_unidad' => $array_unidad,

                'id_empleado_evaluar' => $id_empleado_evaluar,
                'registros_existentes' => $registros_existentes,

                'array_ahijados' => $array_ahijados,
                'resultado_ahijado' => $resultado_ahijado,
                'resultado_padrino' => $resultado_padrino,
                'resultado_operador' => $resultado_operador,

                'detalle_mensual' => $detalle_mensual,
                'array_novedades' => $array_novedades,
                'novedades_cont' => $novedades_cont,
                'novedades_detalle' => $novedades_detalle,

                'periodo_anual' => $periodo_anual,           
                'mes' =>  $mes,
                'dia_inicio' => $dias[0],
                'dia_fin' => $dias[1],
                'novedad' => $novedad,
                
                'periodos' => $periodos,
                'periodos_empleado' => $periodos_empleado,
                'calificacion_total' => $calificacion_total,

            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

    public function actionGuardadoindicadores(){
        try {//echo "<pre>";print_r($_POST);die;
            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();

                $_POST['cad_plan'] = trim($_POST['cad_plan'], ',');
                $_POST['cad_eje'] = trim($_POST['cad_eje'], ',');

                $periodos = explode(",", $_POST['cad_eje']);
                $periodos1 = explode(",", $_POST['cad_plan']);
                foreach ($periodos as $key => $value) {
                    $lapso = explode("=>",$value);
                    if(isset($periodos1[$key])) $lapso1 = explode("=>",$periodos1[$key]);//Se pone esta condicion porque algunos indicadores no tiene planeacion

                    $model = ResultadoIndicadorPesv::find()
                        ->where("id_indicador_pesv=:id_indicador_pesv 
                                AND periodo=:periodo
                                AND activate=:activate", 
                                [
                                    ":id_indicador_pesv" => $_POST['id_indicador_pesv'], 
                                    ":periodo" => $lapso[0],
                                    ":activate" => 1
                                ])
                        ->One();

                    if($model){
                        $model->ejecutadas = $lapso[1];
                        $model->planeadas = (isset($lapso1[1]))?$lapso1[1]:0;//Se pone esta condicion porque algunos indicadores no tiene planeacion
                        if(!$model->save()){
                            Yii::error("No se pudo actualizar el indicador: " . print_r($model->getErrors(), true), "error", "application.controller.FortalecimientoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));exit;
                        }
                    }else{
                        $model_insert = new ResultadoIndicadorPesv;
                        $model_insert->periodo = $lapso[0];
                        $model_insert->ejecutadas = $lapso[1];
                        $model_insert->planeadas = (isset($lapso1[1]))?$lapso1[1]:0;//Se pone esta condicion porque algunos indicadores no tiene planeacion
                        $model_insert->usuario_id = Yii::$app->user->identity->id;
                        $model_insert->fecha_creacion = date('Y-m-d');
                        $model_insert->activate = 1;
                        $model_insert->id_indicador_pesv = $_POST['id_indicador_pesv'];
                        if(!$model_insert->save()){
                        Yii::error("No se pudo crear el indicador: " . print_r($model_insert->getErrors(), true), "error", "application.controller.FortalecimientoController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => '<label>No se pudo guardar la información</label>'));exit;
                        }
                    }
                }

                $transaction->commit();
                echo json_encode(array('success' => 1, 'msg' => '<label>Su información se guardó exitosamente</label>'));exit;
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }
}