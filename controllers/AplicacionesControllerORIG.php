<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\filters\VerbFilter;
use app\models\User;
use app\models\Users;
use app\models\Consultas;
use app\models\Elemento_menu;
use app\models\Bodega;
use app\models\BodegaTipoTransaccion;
use app\models\Empleado;
use app\models\Tarea;
use app\models\TareaEmpleado;
use app\models\TareaEstado;
use app\models\SolicitudTrabajoEstado;
use app\models\OrdenTrabajoEstado;
use app\models\BodegaActivo;
use app\models\Activo;

class AplicacionesController extends Controller
{
    /**
     * {@inheritdoc}
     */

    public function verificarAcceso(){
        date_default_timezone_set('America/Bogota');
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

    public function actionFormulariollantas(){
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

            // Se obtiene el id del elemento padre del modulo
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

            $id_nodo_conf_llantas = null;
            $lista_activos_bodegas = [];
            $transaccionesbodegas = [];
            $configuracion = null;
            $param_busqueda = [];
            if(Yii::$app->request->post('lista_vehiculos')){
                // print_r(Yii::$app->request->post());die;
                $vehiculo_consultado = Yii::$app->request->post('lista_vehiculos');
                $id_bodega_vehiculo = (new Consultas)->nodoEstructuraLlantas($vehiculo_consultado);

                $id_nodo_conf_llantas = $id_bodega_vehiculo['id_estructura_arbol'];
                $lista_bodegas = Yii::$app->request->post('lista_bodegas');
                // Se descarta bodega marcada como configuración llantas. 
                // Esto en caso qye haya sido elegida por el usuario
                $lista_bodegas = str_replace($id_bodega_vehiculo['id_estructura_arbol'], '', $lista_bodegas);

                // Se carga inventario bodegas elegidas por el usuario
                $lista_activos_bodegas = (new Consultas)->activosBodega($lista_bodegas);

                // Se carga inventario del vehiculo seleccionado
                $lista_activos_bodegas[count($lista_activos_bodegas)+1] = [
                    'id' => $id_bodega_vehiculo['id_bodega'],
                    'vehiculo' => true,
                    'text' => '',
                    'llantas' => [],
                ];


                $configuracion = (new Consultas)->configuracionLlantas($id_nodo_conf_llantas);
                if(!$configuracion)$configuracion=null;
                else{
                    $array_llantas = [];
                    foreach ($configuracion as $key => $value) {
                        foreach ($value['children'] as $key1 => $value1) {
                            if(!empty($value1['id_activo']))
                                $array_llantas[$value1['id']] = [$value1['id_activo'] => $value1['codigo']];
                        }
                    }
                    $lista_activos_bodegas[count($lista_activos_bodegas)]['llantas'] = $array_llantas;
                }

                // Consultar parametrización bodegas
                $transacciones = (new Consultas)->TransaccionesBodegas();
                //Se agrega la configuracion para la bodega PISO del activo
                foreach($transacciones as $key => $value) {
                    $transaccionesbodegas[] = $value;
                    if($value['id_bodega1'] == $id_bodega_vehiculo['id_bodega']){
                        $value['id_bodega1'] = $value['id_bodega1'].'P';
                        $transaccionesbodegas[] = $value;
                    }
                    if($value['id_bodega2'] == $id_bodega_vehiculo['id_bodega']){
                        $value['id_bodega2'] = $value['id_bodega2'].'P';
                        $transaccionesbodegas[] = $value;
                    }
                }

                $param_busqueda = ['id_activo' => $vehiculo_consultado, 'id_estado' => 
                    // Yii::$app->params['estado_abierto'].','.
                    Yii::$app->params['estado_ejecucion'].','.
                    Yii::$app->params['estado_planeacion'].','.
                    Yii::$app->params['estado_programacion']
                ];
            }

            // verificar si la empresa tiene el modulo de mantenimiento solicitudes
            $modulo_manto = elemento_menu::find()
                        ->where("activate=:activate AND codigo=:codigo AND id_version_pesv=:id_version_pesv", [":codigo" => '39', "id_version_pesv" => Yii::$app->user->identity->id_version_pesv, 'activate' => 1])
                        ->count();

            $array_empleados = [];
            $empleados = (new Consultas)->Empleadosoficio();
            foreach ($empleados as $key => $value) {
                $array_empleados[$value['oficio']][$value['id_empleado']] = $value['nombre_empleado'];
            }

            return $this->render('form', [
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id,
                'vehiculos_empresa' => (new consultas)->vehiculosEmpresa('EQUIPO'),
                'configuracion' => (isset($configuracion)?$configuracion:null),
                'lista_bodegas' => (isset($lista_bodegas)?$lista_bodegas:null),
                'lista_activos_bodegas' => $lista_activos_bodegas,
                'transaccionesbodegas' => $transaccionesbodegas,
                'vehiculo_consultado' => (isset($vehiculo_consultado)?$vehiculo_consultado:null),
                'ordenes_vehiculo_consultado' => (new Consultas)->ordenes_trabajo($param_busqueda, 'planeacion'),
                'array_empleados' => $array_empleados,
                'modulo_manto' => $modulo_manto,
                'permisos' => $permisos,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCierretarea(){
        try {
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if(Yii::$app->request->post('movimiento')){
                // echo "<pre>";print_r(Yii::$app->request->post());die;          
                $transaction = Yii::$app->db->beginTransaction();

                // ----------------------MOVIMIENTO DEL ACTIVO----------------------------------
                if(!is_numeric(Yii::$app->request->post('presion')) || Yii::$app->request->post('presion') < 0){
                    return json_encode(array('success' => 0, 'msg' => 'Valor de presión no valido'));exit;
                }

                if(!is_numeric(Yii::$app->request->post('profundidadInt')) || Yii::$app->request->post('profundidadInt') <= 0 || Yii::$app->request->post('profundidadInt') > Yii::$app->params["profundidadMax_llanta_cliente"][Yii::$app->user->identity->id_empresa]){
                    return json_encode(array('success' => 0, 'msg' => 'Valor de profundidad interior no valido'));exit;
                }

                if(!is_numeric(Yii::$app->request->post('profundidadCen')) || Yii::$app->request->post('profundidadCen') <= 0 || Yii::$app->request->post('profundidadCen') > Yii::$app->params["profundidadMax_llanta_cliente"][Yii::$app->user->identity->id_empresa]){
                    return json_encode(array('success' => 0, 'msg' => 'Valor de profundidad central no valido'));exit;
                }

                if(!is_numeric(Yii::$app->request->post('profundidadExt')) || Yii::$app->request->post('profundidadExt') <= 0 || Yii::$app->request->post('profundidadExt') > Yii::$app->params["profundidadMax_llanta_cliente"][Yii::$app->user->identity->id_empresa]){
                    return json_encode(array('success' => 0, 'msg' => 'Valor de profundidad exterior no valido'));exit;
                }

                if(!is_numeric(Yii::$app->request->post('id_orden')) || Yii::$app->request->post('id_orden') < 0){
                    return json_encode(array('success' => 0, 'msg' => 'Número orden de trabajo no valido'));exit;
                }

                // Consulta bodega origen
                $bodega_origen = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('movimiento')['id_origen'], "id_empresa" => Yii::$app->user->identity->id_empresa])
                    ->One();

                // Consulta bodega destino
                $bodega_destino = Bodega::find()
                    ->where("id_empresa=:id_empresa AND id_estructura_arbol=:id_estructura_arbol", ["id_estructura_arbol" => Yii::$app->request->post('movimiento')['id_nodo_destino'], "id_empresa" => Yii::$app->user->identity->id_empresa])
                    ->One();

                // Se inactiva ubicacion actual
                BodegaActivo::updateAll(['activate' => 0], 'id_bodega='.Yii::$app->request->post('movimiento')['id_destino'].' AND id_ubicacion='.$bodega_origen['id_bodega'].' AND id_activo='.Yii::$app->request->post('movimiento')['id_activo']);

                $activo = Activo::find()
                    ->where("id_activo=:id_activo AND id_version_pesv=:id_version_pesv", ["id_activo" => Yii::$app->request->post('movimiento')['id_activo'], "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
                    ->One();

                // Se crea nueva ubicacion
                $model = new BodegaActivo();
                $model->id_activo = $activo->id_activo;
                $model->codigo = $activo->codigo;
                $model->placa = $activo->placa;
                $model->id_bodega = Yii::$app->request->post('movimiento')['id_destino'];
                $model->id_ubicacion = $bodega_destino['id_bodega'];
                $model->usuario_id = Yii::$app->user->id;
                $model->fecha_creacion = date('Y-m-d H:i:s');
                $model->activate = 1;
                $model->nro_orden_trabajo = Yii::$app->request->post('id_orden');
                $model->presion_actual = Yii::$app->request->post('presion');
                $model->profundidad_interna = Yii::$app->request->post('profundidadInt');
                $model->profundidad_central = Yii::$app->request->post('profundidadCen');
                $model->profundidad_externa = Yii::$app->request->post('profundidadExt');
                $model->observacion = Yii::$app->request->post('motivo');
                if(!$model->save()){
                    Yii::error("No se pudo crear la asociación del activo: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                    $transaction->rollback();
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo realizar el movimiento del activo '.$activo->codigo));exit;
                }
                $msg ='Se realizó movimiento correctamente';

                // ----------------------CIERRE TAREA----------------------------------
                if(Yii::$app->request->post('datos_envio')){
                    $cant_tareas = 0;
                    $id_tarea = 0;
                    $lista_tareas = '';

                    foreach (Yii::$app->request->post('datos_envio') AS $value) {
                        $id_tarea = $value[2];

                        //Inactivar empleados existentes en la tarea
                        foreach (Yii::$app->request->post('datos_envio') AS $value) {
                            $TareaEmpleado = TareaEmpleado::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);
                        }

                        //Asignacion de nuevos empleados
                        $asignacion = new TareaEmpleado;
                        $asignacion->id_tarea =  $id_tarea;
                        $asignacion->id_empleado = $value[0];
                        $array = explode(":", $value[1]);
                        $asignacion->tiempo_ejecucion = $array[0]+($array[1]/60);
                        $asignacion->tiempo_desplazamiento = '0';
                        $asignacion->activate = '1';
                        $asignacion->fecha_creacion = date('Y-m-d H:i:s');
                        $asignacion->usuario_id = Yii::$app->user->id;
                        if(!$asignacion->save()){
                            Yii::error("No se pudo crear el empleado en OrdenTrabajo: " . print_r($asignacion->getErrors(), true), "error", "application.controller.AplicacionesController");
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => 'No se pudo crear el empleado en Orden de Trabajo'));exit;
                        }

                        //Se actualiza tiempos ejecucion a la tarea 
                        $tarea = Tarea::findOne($id_tarea);
                        $tarea->fecha_inicio = Yii::$app->request->post('fecha_inicio');
                        $tarea->fecha_fin = Yii::$app->request->post('fecha_final');
                        $tarea->activate = '1';
                        if(!$tarea->save()){
                            Yii::error("No se pudo actualizar los tiempo al cerrar la tarea: " . print_r($tarea->getErrors(), true), "error", "application.controller.AplicacionesController");
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => 'No se pudo actualizar los tiempo al cerrar la tarea'));exit;
                        }
                        
                        //Se inactiva estados anteriores
                        TareaEstado::updateAll(['activate' => 0], 'id_tarea = '.$id_tarea);

                        //Se crea nuevo estado planeado a la tarea 
                        $observacion = 'Se genera por cierre de orden de trabajo desde modulo llantas';
                        $TareaEstado = new TareaEstado();
                        $TareaEstado->id_estado = Yii::$app->params['estado_cierre'];
                        $TareaEstado->observacion = $observacion;
                        $TareaEstado->fecha_creacion = date('Y-m-d H:i:s');
                        $TareaEstado->activate = 1;
                        $TareaEstado->usuario_id = Yii::$app->user->id;
                        $TareaEstado->id_tarea = $id_tarea;
                        if(!$TareaEstado->save()){
                            Yii::error("No se pudo crear estado cerrado para TareaEstado: " . print_r($TareaEstado->getErrors(), true), "error", "application.controller.VehiculoController");
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => 'No se pudo crear estado cerrado para tarea'));exit;
                        }

                        // Se agrega kms de cierre en la tabla tarea
                        $Tarea = Tarea::updateAll(['valor_var_cierre' => Yii::$app->request->post('kms_activo')], 'id_tarea = '.$id_tarea);

                        $lista_tareas.= $id_tarea.',';
                        $cant_tareas++;
                    }

                    $cant_tareas_abiertas = TareaEstado::find()
                        ->select('tarea_estado.id_tarea')
                        ->innerJoin('tarea', 'tarea_estado.id_tarea = Tarea.id_tarea')
                        ->where('tarea_estado.id_estado <> '.Yii::$app->params['estado_cierre'])
                        ->andWhere(['tarea_estado.activate' => 1])
                        ->andWhere(['tarea.id_orden_trabajo' => Yii::$app->request->post('id_orden')])
                        ->groupBy('tarea_estado.id_tarea')
                        ->count();

                    // Si todas las tareas estan cerradas la orden se cierra
                    if($cant_tareas_abiertas == 0){
                        //Se inactiva estados anteriores
                        SolicitudTrabajoEstado::updateAll(['activate' => 0], 'id_solicitud_trabajo = '.Yii::$app->request->post('id_orden'));
                        // Se crea nuevo estado
                        $SolicitudTrabajoEstado = new SolicitudTrabajoEstado();
                        $SolicitudTrabajoEstado->id_solicitud_trabajo = Yii::$app->request->post('id_orden');
                        $SolicitudTrabajoEstado->id_estado = Yii::$app->params['estado_cierre'];
                        $SolicitudTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
                        $SolicitudTrabajoEstado->activate = '1';
                        $SolicitudTrabajoEstado->usuario_id = Yii::$app->user->id;
                        if(!$SolicitudTrabajoEstado->save()){
                            Yii::error("No se pudo cerrar SolicitudTrabajo: " . print_r($SolicitudTrabajoEstado->getErrors(), true), "error", "application.controller.VehiculoController");
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => 'No se pudo cerrar Solicitud de Trabajo'));exit;
                        }

                        //Se inactiva estados anteriores
                        OrdenTrabajoEstado::updateAll(['activate' => 0], 'id_orden_trabajo = '.Yii::$app->request->post('id_orden'));
                        // Se crea nuevo estado
                        $OrdenTrabajoEstado = new OrdenTrabajoEstado();
                        $OrdenTrabajoEstado->id_orden_trabajo = Yii::$app->request->post('id_orden');
                        $OrdenTrabajoEstado->id_estado = Yii::$app->params['estado_cierre'];
                        $OrdenTrabajoEstado->fecha_creacion = date('Y-m-d H:i:s');
                        $OrdenTrabajoEstado->activate = 1;
                        $OrdenTrabajoEstado->usuario_id = Yii::$app->user->id;
                        if(!$OrdenTrabajoEstado->save()){
                            Yii::error("No se pudo crear estado para OrdenTrabajo: " . print_r($OrdenTrabajoEstado->getErrors(), true), "error", "application.controller.VehiculoController");
                            $transaction->rollback();
                            return json_encode(array('success' => 0, 'msg' => 'No se pudo crear estado para la Orden de Trabajo'));exit;
                        }
                    }
                }

                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => $msg));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }        
    }

    public function actionFormatos(){
        try {
            date_default_timezone_set('America/Bogota');
            Yii::$app->response->format = Response::FORMAT_JSON;

            //Consulta activos llantas
            $array_llantas = [];
            foreach ((new consultas)->vehiculosEmpresa('LLANTAS') as $value) {
                foreach ($value['Llantas'] as $id_llanta => $nom_llanta) {
                    $array_llantas[] = ['value_opcion' => $id_llanta, 'texto_opcion' => $nom_llanta];
                }
            }


            $empleado = Empleado::find()
                ->innerJoinWith('empleadoCargos', 'empleadoCargos.id_empleado = Empleado.id_empleado')
                // ->andWhere(['empleado_cargo.id_cargo' => 28])
                ->andWhere(['empleado.activate' => 1])
                ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                ->orderBy('empleado.nombre, empleado.apellido')
                ->all();
            $array_empleados = [];
            foreach ($empleado as $key => $value) {
                $array_empleados[] = [
                    'value_opcion' => $value['attributes']['id_empleado'], 
                    'texto_opcion' => $value['attributes']['nombre'].' '.$value['attributes']['apellido']
                ];
            }






            // Documento REQUISICIÓN
            $array_campos[1] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha solicitud', 
                    'nombre_campo' => 'fecha_solicitud', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Solicitante', 
                    'nombre_campo' => 'solicitante', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección o jefatura', 
                    'nombre_campo' => 'direccion_jefatura',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'S',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Nro orden trabajo', 
                    'nombre_campo' => 'nro_ot',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Activo', 
                    'nombre_campo' => 'activo',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 9,
                    'salto_campo' => 'N',
                    'opciones' =>  $array_llantas,
                ],
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 7,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad medida ', 
                    'nombre_campo' => 'unidad_medida',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Cantidad solicitada', 
                    'nombre_campo' => 'cantidad_solicitada',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' =>3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Prioridad del pedido', 
                    'nombre_campo' => 'priodad_pedido',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'S',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                // Campos pie de pagina
                [
                    'texto_campo' => 'Fecha requerido', 
                    'nombre_campo' => 'fecha_requerido', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
            ];

            // Documento SALIDA DE ALMACEN
            $array_campos[6] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Salida', 
                    'nombre_campo' => 'fecha_salida', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Crea Salida', 
                    'nombre_campo' => 'creador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección o jefatura', 
                    'nombre_campo' => 'direccion_jefatura',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'Ubicación o bodega seleccionada',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Ubicación Origen', 
                    'nombre_campo' => 'ubicacion_origen', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('bo'),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Destino', 
                    'nombre_campo' => 'ubicacion_destino', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('bd'),
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Fecha Inicio Garantia', 
                    'nombre_campo' => 'fecha_inicio_garantia', 
                    // 'tipo_campo_campo' => 'date',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    // 'valor_campo' => date('Y-m-d'), 
                    'valor_campo' => 'XXXX-XX-XX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Fin Garantia', 
                    'nombre_campo' => 'fecha_fin_garantia', 
                    // 'tipo_campo_campo' => 'date',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    // 'valor_campo' => date('Y-m-d'), 
                    'valor_campo' => 'XXXX-XX-XX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Zona Máquina', 
                    'nombre_campo' => 'zona_maquina',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Motivo', 
                    'nombre_campo' => 'motivo_salida',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'DESECHO'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'REENCAUCHE']
                    ],
                ],
                [
                    'texto_campo' => 'Marcado Físico', 
                    'nombre_campo' => 'marcado_fisico',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Activo', 
                    'nombre_campo' => 'activo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('a'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Caducidad Parte', 
                    'nombre_campo' => 'fecha_caducidad_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX-XX-XX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],                
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'nombre_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('bd'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro orden trabajo', 
                    'nombre_campo' => 'nro_ot',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Consecutivo Almacen', 
                    'nombre_campo' => 'consecutivo_almacen',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    // 'opciones' => [
                    //     ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                    //     ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    // ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Parte', 
                    'nombre_campo' => 'nombre_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 7,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad medida', 
                    'nombre_campo' => 'unidad_medida',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    // 'opciones' => [
                    //     ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                    //     ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    // ],
                ],
                [
                    'texto_campo' => 'Cantidad Parte', 
                    'nombre_campo' => 'cantidad_parte',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => '0bservaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Persona Recibe', 
                    'nombre_campo' => 'persona_recibe',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => $array_empleados
                ],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'firma persona', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Persona Recibe', 
                    'nombre_campo' => 'firma_recibe',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'firma persona', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
            ];

            // Documento REMISIÓN DE MATERIALES
            $array_campos[4] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Salida', 
                    'nombre_campo' => 'fecha_salida', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Elabora', 
                    'nombre_campo' => 'elaborador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección o jefatura', 
                    'nombre_campo' => 'direccion_jefatura',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'Ubicación o bodega seleccionada',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Ubicación Origen', 
                    'nombre_campo' => 'ubicacion_origen', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Destino', 
                    'nombre_campo' => 'ubicacion_destino', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Fecha Inicio Garantia', 
                    'nombre_campo' => 'fecha_inicio_garantia', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Fin Garantia', 
                    'nombre_campo' => 'fecha_fin_garantia', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Zona Máquina', 
                    'nombre_campo' => 'zona_maquina',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Motivo', 
                    'nombre_campo' => 'motivo_remision',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Marcado Físico', 
                    'nombre_campo' => 'marcado_fisico',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Activo', 
                    'nombre_campo' => 'activo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'LL0001', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Caducidad Parte', 
                    'nombre_campo' => 'fecha_caducidad_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],                
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'nombre_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro orden trabajo', 
                    'nombre_campo' => 'nro_ot',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Consecutivo Almacen', 
                    'nombre_campo' => 'consecutivo_almacen',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Parte', 
                    'nombre_campo' => 'nombre_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 7,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad medida', 
                    'nombre_campo' => 'unidad_medida',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Cantidad Parte', 
                    'nombre_campo' => 'cantidad_parte',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => '0bservaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Nombre Conductor Transportador', 
                    'nombre_campo' => 'transportador',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'firma persona', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Conductor Transportador', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'firma persona', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Empresa Transportadora', 
                    'nombre_campo' => 'empresa_transportadora',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 8,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Placa vehículo Transportador', 
                    'nombre_campo' => 'vehiculo_transportador',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Interno vehículo Transportador', 
                    'nombre_campo' => 'vehiculo_interno',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
            ];

            // Documento COTIZACION
            $array_campos[2] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Salida', 
                    'nombre_campo' => 'fecha_salida', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Elabora', 
                    'nombre_campo' => 'elaborador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección o jefatura', 
                    'nombre_campo' => 'direccion_jefatura',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'Ubicación o bodega seleccionada',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Ubicación Origen', 
                    'nombre_campo' => 'ubicacion_origen', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Destino', 
                    'nombre_campo' => 'ubicacion_destino', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 7,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Parte', 
                    'nombre_campo' => 'nombre_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad Medida', 
                    'nombre_campo' => 'unidad_medida', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Cantidad', 
                    'nombre_campo' => 'cantidad', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Valor Unitario', 
                    'nombre_campo' => 'valor_unitario', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto IVA', 
                    'nombre_campo' => 'impuesto_iva', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEFUENTE', 
                    'nombre_campo' => 'impuesto_retefuente', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEICA', 
                    'nombre_campo' => 'impuesto_reteica', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Descuento', 
                    'nombre_campo' => 'descuento', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Garantia', 
                    'nombre_campo' => 'garantia',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Nro Requisición', 
                    'nombre_campo' => 'nro_requisicion', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
            ];

            // Documento ORDEN COMPRA
            $array_campos[3] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Orden Compra', 
                    'nombre_campo' => 'fecha_orden_compra', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Compra', 
                    'nombre_campo' => 'comprador', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección o jefatura', 
                    'nombre_campo' => 'direccion_jefatura',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'Ubicación o bodega seleccionada',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Ubicación Origen', 
                    'nombre_campo' => 'ubicacion_origen', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Ubicación Destino', 
                    'nombre_campo' => 'ubicacion_destino', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'nombre_proveedor',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'a',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Ciudad Proveedor', 
                    'nombre_campo' => 'ciudad_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir el proveedor',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Telefono Proveedor', 
                    'nombre_campo' => 'telefono_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir el proveedor',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Dirección Proveedor', 
                    'nombre_campo' => 'direccion_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir el proveedor',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nit Proveedor', 
                    'nombre_campo' => 'nit_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir el proveedor',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Pago', 
                    'nombre_campo' => 'fecha_pago', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Entrega', 
                    'nombre_campo' => 'fecha_entrega', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Caducidad', 
                    'nombre_campo' => 'fecha_caducidad', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d H:i:s'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Activo', 
                    'nombre_campo' => 'activo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'LL0001', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'nombre_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro orden trabajo', 
                    'nombre_campo' => 'nro_ot',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Consecutivo Almacen', 
                    'nombre_campo' => 'consecutivo_almacen',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Parte', 
                    'nombre_campo' => 'nombre_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad medida', 
                    'nombre_campo' => 'unidad_medida', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Precio Unitario', 
                    'nombre_campo' => 'precio_unitario',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                [
                    'texto_campo' => 'Impuesto IVA', 
                    'nombre_campo' => 'impuesto_iva', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEFUENTE', 
                    'nombre_campo' => 'impuesto_retefuente', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEICA', 
                    'nombre_campo' => 'impuesto_reteica', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Valor Total', 
                    'nombre_campo' => 'valor_total', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Descuento', 
                    'nombre_campo' => 'descuento', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Cantidad', 
                    'nombre_campo' => 'cantidad', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'S',
                ],
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => '0bservaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Cotización Asociada', 
                    'nombre_campo' => 'cotizacion_asociada', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Requisición Asociada', 
                    'nombre_campo' => 'requisicion_asociada', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
            ];

            // Documento ENTRADA DE ALMACEN
            $array_campos[5] = [
                // Campos encabezado
                [
                    'texto_campo' => 'Consecutivo', 
                    'nombre_campo' => 'consecutivo', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Fecha Entrada Almacen', 
                    'nombre_campo' => 'fecha_entrada_almacen', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Entrada Almacen', 
                    'nombre_campo' => 'p_entrada', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->user->identity->nombre, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 5,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Factura', 
                    'nombre_campo' => 'nro_factura', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => '0', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Orden Compra', 
                    'nombre_campo' => 'nro_orden_compra',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Bodega o Ubicación', 
                    'nombre_campo' => 'bodega_ubicacion',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('bd'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    // 'opciones' => [
                    //     ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                    //     ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    // ],
                ],
                [
                    'texto_campo' => 'Nombre Proveedor', 
                    'nombre_campo' => 'nombre_proveedor',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => Yii::$app->request->post('bo'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    // 'opciones' => [
                    //     ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                    //     ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    // ],
                ],
                [
                    'texto_campo' => 'Nit Proveedor', 
                    'nombre_campo' => 'nit_proveedor', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir el proveedor',
                    'cell_bootstrap_campo' => 4,
                    'salto_campo' => 'S',
                ],
                // Campos cuerpo
                [
                    'texto_campo' => 'Referencia Principal Parte', 
                    'nombre_campo' => 'referencia_principal_parte',
                    // 'tipo_campo_campo' => 'select',
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'XXXX', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                    // 'opciones' => [
                    //     ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                    //     ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    // ],
                ],
                [
                    'texto_campo' => 'Referencia Alterna', 
                    'nombre_campo' => 'referencia_alterna', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => 'Se actualiza al elegir la referencia principal',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nombre Parte', 
                    'nombre_campo' => 'nombre_parte', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Unidad medida', 
                    'nombre_campo' => 'unidad_medida', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Precio Unitario', 
                    'nombre_campo' => 'precio_unitario',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto IVA', 
                    'nombre_campo' => 'impuesto_iva', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEFUENTE', 
                    'nombre_campo' => 'impuesto_retefuente', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Impuesto RETEICA', 
                    'nombre_campo' => 'impuesto_reteica', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Valor Total', 
                    'nombre_campo' => 'valor_total', 
                    'tipo_campo_campo' => 'label',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 'xxxx', 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Descuento', 
                    'nombre_campo' => 'descuento', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Cantidad', 
                    'nombre_campo' => 'cantidad', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Garantia', 
                    'nombre_campo' => 'garantia',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Fecha Caducidad', 
                    'nombre_campo' => 'fecha_caducidad', 
                    'tipo_campo_campo' => 'date',
                    'obligatorio_campo' => 1,
                    'valor_campo' => date('Y-m-d'), 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Lugar Procedencia', 
                    'nombre_campo' => 'lugar_procedencia',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Producto confiable', 
                    'nombre_campo' => 'producto_confiable',
                    'tipo_campo_campo' => 'radio',
                    'tipo_campo' => 'radio',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => 'Seleccione una opción',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'items' => ['1' => 'Si', '0' => 'No'],
                ],
                [
                    'texto_campo' => 'Motivo', 
                    'nombre_campo' => 'motivo_entrada',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'tipo_campo_campo' => 'vacio',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'S',
                ],
                // Campos pie de pagina
                [
                    'texto_campo' => 'Observaciones', 
                    'nombre_campo' => '0bservaciones',
                    'tipo_campo_campo' => 'textarea',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 12,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Revisa y Aprueba', 
                    'nombre_campo' => 'revisa_aprueba',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Nombre Conductor Transportador', 
                    'nombre_campo' => 'transportador',
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Persona Revisa y Aprueba', 
                    'nombre_campo' => 'firma_revisa_aprueba',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => 'firma persona', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Firma Conductor Transportador', 
                    'nombre_campo' => 'firma_conductor',
                    'tipo_campo_campo' => 'firma',
                    'valor_campo' => 'firma persona', 
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Persona Ingresa Producto', 
                    'nombre_campo' => 'persona_ingresa_producto',
                    'tipo_campo_campo' => 'select',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 0, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 6,
                    'salto_campo' => 'N',
                    'opciones' => [
                        ['value_opcion'=>'0', 'texto_opcion'=>'Opcion 0'],
                        ['value_opcion'=>'1', 'texto_opcion'=>'Opcion 1']
                    ],
                ],
                [
                    'texto_campo' => 'Nro Cotización Asociada', 
                    'nombre_campo' => 'cotizacion_asociada', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
                [
                    'texto_campo' => 'Nro Requisición Asociada', 
                    'nombre_campo' => 'requisicion_asociada', 
                    'tipo_campo_campo' => 'field',
                    'obligatorio_campo' => 1,
                    'valor_campo' => 1, 
                    'texto_ayuda_campo' => '',
                    'cell_bootstrap_campo' => 3,
                    'salto_campo' => 'N',
                ],
            ];

            // Documento FACTURA DE VENTA
            $array_campos[7] = [];

            // print_r(Yii::$app->request->post('d'));die;
            if(Yii::$app->request->post('d')){
                $array_data = [];$i=0;
                foreach (Yii::$app->request->post('d') as $key => $value) {
                    if(is_array($value)){ // Validar si el orden del flujo se salta
                        foreach ($value as $id => $valores) {
                            $array_data[$i][$id] = $valores;
                            if($id == 'id_tipo_transaccion' && isset($array_campos[$valores])){
                                $array_data[$i]['campos'] = $array_campos[$valores];
                            }
                        }
                        $i++;
                    }                    
                }

                return $this->renderAjax('formato_movimientos', [
                    'array_documentos' => $array_data,
                ]);
            }
        } catch (Exception $e) {
            echo 'Excepción capturada : ',  $e->getMessage(), "\n";
        }
    }

    public function actionEstructuravehiculo(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            $data = (new Consultas)->configuracionLlantas(110);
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

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }
}
