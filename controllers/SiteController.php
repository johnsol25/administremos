<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\db\Query;

use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Continente;
use app\models\Pais;
use app\models\Departamento;
use app\models\Ciudad;
use app\models\Modelo;
use app\models\TipoActivo;

use app\models\Elemento_menu;
use app\models\ElementoMenuCampo;
use app\models\Archivo;
use yii\web\UploadedFile;
use app\models\VariablesTemporales;

use app\models\ResultadoElemento;
use app\models\AlistamientoSearch;
use app\models\Empleado;
use app\models\EmpleadoSearch;
use app\models\Cargo;
use app\models\Consultas;
use app\models\AccidentesIncidentes;
// use app\models\ResultadoIndicadorPesv;
use app\models\Marca;
use app\models\Proveedor;
use app\models\AgrupacionKit;
use app\models\Accion;
use app\models\Parte;
use app\models\GrupoInventario;
use app\models\SistemaMedida;
use app\models\Bodega;
use app\models\EstructuraArbol; 
use app\models\TipoTransaccion;
use app\models\BodegaTipoTransaccion;
use app\models\TipoEmbalaje;
use app\models\DisposicionFinal;
use app\models\RequisitoAlmacenamiento;
use app\models\Seriales;
use app\models\MaterialFabricacion;
use app\models\CalidadRepuesto;
use app\models\TipoFabricacion;
use app\models\VariableControl;
use app\models\IntervaloVolumen;
use app\models\IntervaloPeso;
use app\models\ParteAtributo;
use app\models\DocumentoExterno;
use app\models\ActivoAtributo;
use app\models\Criticidad;
use app\models\TipoServicio;
use app\models\ClaseActivo;
use app\models\ActivoSearch;
use app\models\Prioridad;
use app\models\Sintoma;
use app\models\CausaBasica;
use app\models\ZonaMaquina;
use app\models\Frecuencia;
use app\models\Herramienta;
use app\models\PermisoTrabajo;
use app\models\TipoPolitica;
use app\models\NivelCargo;
use app\models\Oficio;
use app\models\Area;
use app\models\ModoDeteccion;
use app\models\CausaParadaTarea;
use app\models\TareaTeorica;
use app\models\ParteMarca;
use app\models\ParteTareaTeorica;
use app\models\EstadoControlActivos;
use app\models\Subproceso;
use app\models\LugarOperacion;
use app\models\IndicadorDesempeno;
use app\models\GrupoTrabajo;
use app\models\Restriccion;
use app\models\TematicaBitacora;
use app\models\EmpleadoAtributo;
use app\models\IndicadorDesempenoSearch;
use app\models\Contrato;
use app\models\Contratante;
use app\models\Convenio;
use app\models\Prueba;
use app\models\DefinicionPrueba;

use app\models\Sucursal;
use app\models\Localidad;
use app\models\Opcion;
use app\models\CategoriaLicencia;
use app\models\ClasificacionAbc;
use app\models\CausaInmediata;
use app\models\Complemento;
use app\models\CriterioCalculo;
use app\models\MonitoreoCondicion;
use app\models\PlanTrabajoTarea;
use app\models\NormaIso;
use app\models\TipoDocumentoSig;
use app\models\ConceptoTransaccion;
use app\models\Tematica;
use app\models\LugarAlmacenamiento;
use app\models\DocumentoDocumentoExterno;
use app\models\Campo;
use app\models\CampoSearch;
use app\models\Documento;
use app\models\RegistroConsulta;
use app\models\MantoExterno;
use app\models\Activo;
use app\models\PlanTrabajo;
use app\models\TareaPolitica;
use app\models\Tarea;
use app\models\ValorVariableActivoSearch;
use app\models\ValorVariableActivo;
use app\models\EmpleadoActivo;
use app\models\Politica;
use app\models\ValorVariableActivoIdf;
use app\models\DetalleTransaccionParte;
use app\models\OrdenTrabajo;
use app\models\IndicadorPesv;
use app\models\ElementoMenu;
use app\models\ClasificacionResultadoEsperado;
use app\models\ClasificacionEtapaCompetencia;
use app\models\ClasificacionConfiabilidadRrhh;
use app\models\Novedad;
use app\models\EmpleadoCargo;
use app\models\IndicadorPesvPerfil;
use app\models\MotivoTransaccion;
use app\models\CronogramaBitacora;
use app\models\CronogramaBitacoraNivel;
use app\models\CronogramaBitacoraFechaSeguimiento;
use app\models\MotivoDesincorporacion;
use app\models\ClaseDocumento;
use app\models\Empresa;
use app\models\Formulario;

use app\models\AccionCorrectiva;
use app\models\AccionMejora;
use app\models\ActorVial;
use app\models\AfectacionServicioOperacionAccidenteIncidente;
use app\models\CausaIncidenteAccidente;
use app\models\EfectoAccidenteIncidente;
use app\models\EspecificacionDisciplinaria;
use app\models\EstadoEvento;
use app\models\FalloDisciplinario;
use app\models\IntervencionAccidenteIncidente;
use app\models\LesionAccidenteIncidente;
use app\models\ProcedimientoAplicadoAccidentesIncidentes;
use app\models\ResultadoFalloJuridico;
use app\models\RolLesionado;
use app\models\TipoAcuerdo;
use app\models\TipoAfectacion;

use app\models\Turno;
use app\models\SolucionNovedad;
use app\models\PncTarea;

use app\models\DetalleTransaccion;
use app\models\Ubicacion;
use app\models\CuentaContable;
use app\models\GrupoImpositivo;
use app\models\TipoInventario;
use app\models\TipoInventarioExtension;
use app\models\TipoRepuestoInventario;
use app\models\OpcionRevision;
use app\models\RevisionActivo;
use app\models\Estado;
use app\models\AgrupadorTareas;
use app\models\TipoSeguridadComponente;
use app\models\Clasificacion;
use app\models\LogAcceso;
use app\models\PasswordResets;

class SiteController extends Controller
{
     /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionSesion(){
        if(!isset(Yii::$app->user->identity)){
			$this->registrarSesion(0);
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

    private function consultaPermisos($id_elemento, $id_modulo){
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
			$this->registrarSesion(1);
            return $this->redirect(["site/menu"]);
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
			$this->registrarSesion(1);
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
		$this->registrarSesion(0);
        @Yii::$app->user->logout();
        return $this->redirect(["site/login"]);
    }

	private function registrarSesion($estado){
		try {
			date_default_timezone_set('America/Bogota');
			// echo 'estado : ' .$estado.' idusuario : '.Yii::$app->user->identity->id;//die;

			static $ejecutado = false;
			if ($ejecutado) {
				return;
			}
			$ejecutado = true;

			if (!Yii::$app->user->identity || !Yii::$app->user->identity->id) {
				return;
			}

			$idUsuario = Yii::$app->user->identity->id;

			$ip = $_SERVER['REMOTE_ADDR'] ?? '';

			if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
				$ip = $_SERVER['HTTP_CLIENT_IP'];
			} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
				$ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
			}

			$navegador = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

			// ====================================================
			// 1) Cerrar solo la sesión activa de ESTE navegador
			// ====================================================
			for ($i = 0; $i < 3; $i++) {
				try {
					LogAcceso::updateAll(
						[
							'activate' => 0,
							'fecha_fin_sesion' => date('Y-m-d H:i:s')
						],
						[
							'id_usuario' => $idUsuario,
							'ip' => $ip,
							'navegador' => $navegador,
							'activate' => 1
						]
					);
				} catch (\yii\db\Exception $e) {
					if ((int)($e->errorInfo[1] ?? 0) !== 1213 || $i === 2) {
						throw $e;
					}
					usleep(150000); // 150 ms
				}
			}

			// ====================================================
			// 2) Crear nueva sesión solo si es login
			// ====================================================
			if ((int)$estado === 1) {
				$LogAcceso = new LogAcceso();
				$LogAcceso->id_usuario = $idUsuario;
				$LogAcceso->fecha_inicio_sesion = date('Y-m-d H:i:s');
				$LogAcceso->fecha_fin_sesion = null;
				$LogAcceso->id_perfil = Yii::$app->user->identity->id_perfil;
				$LogAcceso->ip = $ip;
				$LogAcceso->navegador = $navegador;
				$LogAcceso->fecha_creacion = date('Y-m-d H:i:s');
				$LogAcceso->activate = 1;
				$LogAcceso->id_empresa = Yii::$app->user->identity->id_empresa;

				$LogAcceso->save(false);
			}

			Yii::info(
				'Info en registrarSesion: ',
				'application.controller.SiteController'
			);
		} catch (Exception $e) {
			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			Yii::error("No se pudo crear el registro de la session: " . print_r($e->getMessage(), true), "error", "application.controller.SiteController");
		}
/*
        try {
			date_default_timezone_set('America/Bogota');
			// echo 'estado : ' .$estado.' idusuario : '.Yii::$app->user->identity->id;//die;

// echo "<pre>app = ";print_r(Yii::$app->user->identity);

			$ip = $_SERVER['REMOTE_ADDR'];
			if (!empty($_SERVER['HTTP_CLIENT_IP']))
				$ip = $_SERVER['HTTP_CLIENT_IP'];
			   
			if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
				$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];

			$localIP = getHostByName(getHostName());
			$navegador = $_SERVER['HTTP_USER_AGENT'];
	// die('datos cliente : '.$ip.' '.$navegador);
			$transaction = Yii::$app->db->beginTransaction();
			if($estado == 1){
				LogAcceso::updateAll(['activate' => 0, 'fecha_fin_sesion' => date('Y-m-d H:i:s')]
					, "id_usuario = ".Yii::$app->user->identity->id." AND ip = '".$ip.' / '.$localIP."' AND navegador = '".$navegador."' AND activate = 1"
				);

				$LogAcceso = new LogAcceso();
				$LogAcceso->id_usuario = Yii::$app->user->identity->id;
				$LogAcceso->fecha_inicio_sesion = date('Y-m-d H:i:s');
				$LogAcceso->fecha_fin_sesion = null;
				$LogAcceso->id_perfil = Yii::$app->user->identity->id_perfil;
				$LogAcceso->ip = $ip.' / '.$localIP;
				$LogAcceso->navegador = $navegador;
				$LogAcceso->fecha_creacion = date('Y-m-d H:i:s');
				$LogAcceso->activate = 1;
				$LogAcceso->id_empresa = Yii::$app->user->identity->id_empresa;
				if(!$LogAcceso->save()){
					Yii::error("No se pudo crear LogAcceso: " . print_r($LogAcceso->getErrors(), true), "error", "application.controller.SiteController");
					$transaction->rollback();
					return json_encode(array('success' => 0, 'msg' => 'No se pudo crear Log Acceso'));exit;
				}
			}else{
				if(Yii::$app->user->identity->id){
					LogAcceso::updateAll(['activate' => 0, 'fecha_fin_sesion' => date('Y-m-d H:i:s')]
						, "id_usuario = ".Yii::$app->user->identity->id." AND ip = '".$ip.' / '.$localIP."' AND navegador = '".$navegador."'"
					);
				}
			}

			$transaction->commit();
        } catch (Exception $e) {
			$transaction->rollback();
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
*/
	}

    /**
     * Login web page sao6 action.
     *
     * @return Response|string
     */
    public function actionLoginweb(){
        if (!\Yii::$app->user->isGuest) {
            return $this->redirect(["site/menuweb"]);
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(["site/menuweb"]);
        } else {
            return $this->render('loginweb', [
                'model' => $model,
            ]);
        }
    }

    public function actionMenuweb(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logoutweb"]);
            }

            return $this->render('menuweb');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Logout web page sao6 action.
     *
     * @return Response
     */
    public function actionLogoutweb()
    {
        @Yii::$app->user->logout();
        return $this->redirect(["site/loginweb"]);
    }

    public function actionRecuperarcontrasena(){
        try {
// echo "<pre>";print_r(Yii::$app->request->post());
			if(Yii::$app->request->post('email') && Yii::$app->request->post('identificacion')){
				$transaction = Yii::$app->db->beginTransaction();				
				$empleado = Empleado::findOne(['nro_identificacion'=> Yii::$app->request->post('identificacion'),'correo_electronico' => Yii::$app->request->post('email')]);
// echo "<pre>empleado ";print_r($empleado);die;
				if($empleado){
					PasswordResets::updateAll(['activate' => 0], 'email = "'.Yii::$app->request->post('email').'"');

					// Generar un token único
					$token = bin2hex(random_bytes(50));
					$expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // 1 hora de validez
					$password_resets = new PasswordResets();
					$password_resets->identificacion = Yii::$app->request->post('identificacion');
					$password_resets->email = Yii::$app->request->post('email');
					$password_resets->token = $token;
					$password_resets->expiry = $expiry;
                    $password_resets->activate = 1;
                    $password_resets->fecha_creacion = date('Y-m-d H:i:s');
					if(!$password_resets->save()){
						Yii::error("No se pudo crear una nueva recuperacion contraseña: " . print_r($password_resets->getErrors(), true), "error", "application.controller.ParametrosController");
						$transaction->rollback();
						return json_encode(array('success' => 0, 'msg' => 'No se pudo crear una nueva recuperacion contraseña. Contacte al administrador.'));exit;
					}

					$resetLink = ($_SERVER['HTTP_ORIGIN']?$_SERVER['HTTP_ORIGIN']:$_SERVER['HTTP_HOST']).Yii::$app->request->BaseUrl."/reset_password.php?token=".$token."&id=".base64_encode(Yii::$app->request->post('identificacion'));
					$cuerpo_correo='
							<p>Haz clic en el siguiente enlace para recuperar tu contraseña: '.$resetLink.'</p>
							</table>
							<em><br/><hr/>
							<table style="color:red">
								<tr>
									<td>
										<img src="../web/img/sigman.png" alt="">
									</td>
									<td>
										<em><b>
											ADMINISTREMOS - SIGMANSAS SAS<br/>
											Departamento de Sistemas
										</b></em>
									</td>
								</tr>
							</table>
					';

					$array_configuracion['nombre_alerta'] = 'Recuperación de contraseña';
					$array_configuracion['destinatarios'][Yii::$app->request->post('email')] = trim($empleado->nombre).' '.trim($empleado->apellido);

					$envio_correos = new FuncionesController();
					$envio_correos->SendMail($cuerpo_correo,$array_configuracion,$ruta=null);

					$transaction->commit();
					return json_encode(array('success' => 1, 'msg' => '<label>Se ha enviado un enlace de recuperación al correo <u>'.Yii::$app->request->post('email').'</u> Sólo dispone de máximo una hora para realizar el proceso.</label>'));
				}else{
					return json_encode(array('success' => 0, 'msg' => '<label>Datos no registrados en el sistema. Deebe tener en cuenta lo siguiente: <ul><li>El correo electrónico este registrado en el sistema</li><li>El número identificación este registrado en el sistema</li><li>Verifique que el correo electrónico corresponda al número de identificación dado</li></ul></label>'));
				}
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió correo electrónico o número identificación para la recuperación de la contraseña.</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			return json_encode(array('success' => 0, 'msg' => '<label>Error en el proceso de recuperación de contraseña.</label>'));
        }
	}

	/*
	** Se crea variable temporal de la aplicacion
	*/
	public function actionGuardarvariable(){
        try {
			
			// Borrar la variable guardada
            VariablesTemporales::deleteAll('nombre_variable=:nombre_variable', [':nombre_variable' => Yii::$app->request->post('nom_variable')]);
			
			// Insertar nueva la variable
			$transaction = Yii::$app->db->beginTransaction();
            $model = new VariablesTemporales();
            $model->nombre_variable = Yii::$app->request->post('nom_variable');
            $model->valor = Yii::$app->request->post('variable'); 
            if(!$model->save()){
                Yii::error("No se pudo crear la variable temporal: " . print_r($model->getErrors(), true), "error", "application.controller.ParametrosController");
                $transaction->rollback();
                return json_encode(array('success' => 0, 'msg' => 'No se pudo crear la variable. Contacte al administrador.'));exit;
            }

			$transaction->commit();
			return json_encode(array('success' => 1, 'msg' => 'Variable creada'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			Yii::error("No se pudo crear la variable temporal: " . print_r($e->getMessage(), true), "error", "application.controller.ParametrosController");
			return json_encode(array('success' => 0, 'msg' => 'No se pudo crear la variable. Contacte al administrador.'));exit;
        }		
	}

    public function actionGuardadogeneral(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            $transaction = Yii::$app->db->beginTransaction();

            $array_return = array();
            $infocampos = ElementoMenuCampo::find()
				->where('id_elemento=:id_elemento', [':id_elemento' => $_POST['id_elemento']])
			->All();

            //Obtener obligatoriedad de campos para realiza la validación
            $array_campos = [];
            foreach ($infocampos as $key => $value) {
                $array_campos[$value['attributes']['id_campo']] = [
					'nombre' => $value->campo->label,
					'obligatorio' => $value->obligatorio,
				];
            }

            //inactivar registros para crear una nuevo que sera el activo
            $models = ResultadoElemento::find()->where('id_elemento=:id_elemento AND activate=:activate', 
                [':id_elemento' => $_POST['id_elemento'], ':activate' => 1]
            )->all();
            foreach ($models as $model) {
                $model->activate = 0;
                $model->update(false);
            }

            $modeloResultado = new ResultadoElemento;
            foreach ($_POST['data'] as $key => $value) {
                //guardar solo campos que figuran en el formulario
                if(isset($value['id_campo']) && isset($array_campos[$value['id_campo']])){
                    if($array_campos[$value['id_campo']]['obligatorio'] == 1 && $value['value'] == ''){
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => '<label>campo <em>'.$array_campos[$value['id_campo']]['nombre'].'</em> obligatorio</label>'));exit;
                    }

                    $modeloResultado->id_version_pesv = Yii::$app->user->identity->id_version_pesv; 
                    $modeloResultado->id_elemento = $_POST['id_elemento']; 
                    $modeloResultado->id_campo = $value['id_campo'];
                    $modeloResultado->valor = $value['value'];
                    $modeloResultado->usuario_id = Yii::$app->user->id;
                    $modeloResultado->fecha_creacion = date('Y-m-d');
                    $modeloResultado->activate = '1';
                    if(!$modeloResultado->save()){
                        Yii::error("No se pudo crear informacion formulario dinamico: " . print_r($modeloResultado->getErrors(), true), "error", "application.controller.SiteController");
                        echo "error".print_r($modeloResultado->getErrors(),true);
                        echo json_encode(array('success' => 0, 'msg' => print_r($modeloResultado->getErrors(),true)));exit;
                    }
                }
            }
            $transaction->commit();
            echo json_encode(array('success' => 1, 'msg' => '<label>Su información se guardo exitosamente</label>'));exit;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionGuardadoarchivos(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            if(Yii::$app->request->post()){
				$objetos = new FuncionesController();
                date_default_timezone_set('America/Bogota');
                $archivo = (isset($_FILES['file'])) ? $_FILES['file'] : null;
                if ($archivo) {
                    $transaction = Yii::$app->db->beginTransaction();

					$nombre_archivo = $objetos->limpiarCaracteresEspeciales($_POST['nombre_modulo'].' - '.strtolower($archivo['name']));

                    $model = new Archivo();
                    $model->file = UploadedFile::getInstanceByName('file');
                    $model->file->saveAs('uploads/'.$nombre_archivo);

                    $model_archivo = Archivo::find()
						->where("nombre=:nombre", [":nombre" => $nombre_archivo])
					->One();
                    if(!$model_archivo){
                        $model_archivo = new Archivo();
					}

                    $model_archivo->id_version_pesv = Yii::$app->user->identity->id_version_pesv; 
                    $model_archivo->id_elemento = $_POST['id_elemento'];
                    $model_archivo->id_campo = Campo::findOne(['tipo_campo' => $_POST['id_campo']])->id_campo;
                    $model_archivo->id_actividad_cronograma = isset($_POST['id_actividad_cronograma'])?$_POST['id_actividad_cronograma']:null;

                    $model_archivo->nombre = $nombre_archivo;
                    $model_archivo->usuario_id = Yii::$app->user->id;
                    $model_archivo->fecha_creacion = date('Y-m-d H:i:s');

                    if(!$model_archivo->save()){
                        Yii::error("No se pudo guardar nombre de archivo subido: " . print_r($model_archivo->getErrors(), true), "error", "application.controller.SiteController");
                        $transaction->rollback();
                        echo json_encode(array('success' => 0, 'msg' => 'Error al insertar información del archivo'));
                        exit;
                    }

					Archivo::updateAll(['nombre' => $nombre_archivo], 'id_archivo = '.$model_archivo->id_archivo);

                    $transaction->commit();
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

    public function actionEliminacionarchivos(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            if(Yii::$app->request->post()){
                $transaction = Yii::$app->db->beginTransaction();

                $model_archivo = Archivo::find()
					->where("id_archivo=:id_archivo", [":id_archivo" => $_POST['key']])
				->One();

                if(!$model_archivo->delete()){
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo el registro del archivo'));
                    $transaction->rollback();
                }                            

                if (@!unlink("uploads/{$model_archivo['nombre']}")){
                    echo json_encode(array('success' => 0, 'msg' => 'No se pudo eliminar archivo'));
                    $transaction->rollback();
                }
                $transaction->commit();
                return json_encode(array('success' => 1, 'msg' => 'Archivo eliminado correctamento'));
            }
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    } 

    function limpiarCaracteresEspeciales($string){
		$string =	utf8_encode($string);
		$string = htmlentities($string);
		$string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
		$no_permitidas= array ("oÌ","á","é","í","ó","ú","Á","É","Í","Ó","Ú","ñ","À","Ã","Ì","Ò","Ù","Ã™","Ã&nbsp;","Ã¨","Ã¬","Ã²","Ã¹","ç","Ç","Ã¢","ê","Ã®","Ã´","Ã»","Ã‚","ÃŠ","ÃŽ","Ã”","Ã›","ü","Ã¶","Ã–","Ã¯","Ã¤","«","Ò","Ã","Ã„","Ã‹","'");
		$permitidas= array ("ó","a","e","i","o","u","A","E","I","O","U","n","N","A","E","I","O","U","a","e","i","o","u","c","C","a","e","i","o","u","A","E","I","O","U","u","o","O","i","a","e","U","I","A","E","\'");
		$string = str_replace($no_permitidas, $permitidas, $string);
        return $string;
    } 

    public function actionConsultasoportecronograma(){
        try {
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            if(Yii::$app->request->post()){
                $model_archivo = Archivo::find()
                    ->where("id_elemento=:id_elemento AND id_actividad_cronograma=:id_actividad_cronograma AND id_version_pesv=:id_version_pesv", [
                        ":id_elemento" => $_POST['id_elemento'],
                        ":id_actividad_cronograma" => $_POST['id_actividad_cronograma'],
                        ":id_version_pesv" => Yii::$app->user->identity->id_version_pesv,
                ])
                ->orderBy(['nombre'=>SORT_DESC])
                ->All();
                $array_archivos = [];
                foreach ($model_archivo as $key => $value) {
                    $array_archivos[]= $value['id_archivo'].'|-|'.$value['nombre']; 
                }
                return json_encode(array('success' => 1, 'msg' => $array_archivos));
            }
            return json_encode(array('success' => 0, 'msg' => 'No se enviaron datos'));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            $transaction->rollback();
        }
    }

    public function actionDescargaexcel(){
        try {
			// ini_set('memory_limit','1024M');
			ini_set('memory_limit','-1');
			ini_set('max_execution_time', 900);

            date_default_timezone_set('America/Bogota');
            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

            if (Yii::$app->user->identity && !Yii::$app->request->post()) {
                return $this->redirect(["site/menu"]);
            }

            $objetos = new FuncionesController();

            switch ($_POST['modulo']) {
                case 'empresa':
                    $empresa = Empresa::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','identificacion','nombre','activate'
                    ];
                    $array_empresa = [];    
                    foreach ($empresa as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                $array_empresa[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS EMPRESA';
                    $models = [
                        'DATOS EMPRESA' => $array_empresa,
                    ];

                    $columns = [
                        'DATOS EMPRESA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('IDENTIFICACION', 'NIT', $titulo);

                        $array_headers['DATOS EMPRESA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'formulario':
                    $formulario = Formulario::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','elemento_padre_id','columnas','activate'
                    ];
                    $array_data = [];    
                    foreach ($formulario as $key => $value) {
						$columnas = [];
						foreach($value->campoFormularios AS $datacolumnas){
							if($datacolumnas->activate == 1){
								$columnas[] = $datacolumnas->nombre;
							}
						}

                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'elemento_padre_id'){
                                    $value1 = $value->elementoPadre->nombre;
								}

                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
								
                                $array_data[$key][$key1] = strtoupper($value1);
                            }

							$array_data[$key]['columnas'] = implode(', ', $columnas);
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS FORMULARIO';
                    $models = [
                        'DATOS FORMULARIO' => $array_data,
                    ];

                    $columns = [
                        'DATOS FORMULARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ELEMENTO PADRE ID', 'MENU', $titulo);

                        $array_headers['DATOS FORMULARIO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'tablaspropiasempresa':
					$result = (new Consultas)->consultaTablasPropias($_POST['tabla'], $campos = null, $cond = null, $_POST['idelemento']);

					$array_campos_data_descartar = ['id_'.$_POST['tabla'],'id_empresa', 'activate'];
					$array_data = [];
					foreach ($result AS $key => $value) {
						foreach ($value AS $key1 => $value1) {						
							if(!in_array($key1, $array_campos_data_descartar)) {
								$array_campos_data[$key1] = $key1;
								$array_data[$key][$key1] = strtoupper(strip_tags($value1));
							}
						}
					}

					$titulo_sheet = substr($_POST['tabla'], 0, 29);  $_POST['tabla'];
                    $fileName = strtoupper(date('Y-m-d H:i:s').'- LISTADO '.$_POST['tabla']);
                    $models = [
                        $titulo_sheet => $array_data,
                    ];

                    $columns = [
                        $titulo_sheet => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID CAMPO FORMULARIO ', 'DESCRIPCIÓN ', $titulo);
                        $array_headers[$titulo_sheet][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'fuec':
                    $filtros=json_decode(base64_decode($_POST['datos']));
                    $cond = '';

                    if($filtros){
                        foreach ($filtros as $key => $value) {
                            if($key == 'id_contrato')
                                $key = 'contrato.'.$key;
                            if($key == 'id_activo')
                                $key = 'activo.'.$key;
                            if($key == 'id_contratante')
                                $key = 'contratante.'.$key;
                            if($key == 'id_responsable' ||$key == 'id_fuec' )
                                $key = 'fuec.'.$key;

                            if($value){
                                $cond.= $key ." = '".$value."' AND ";
                            }
                        }

                        $cond = TRIM($cond, ' AND ');
                    }

                    $query = (new Query())
                        ->SELECT([
                        'codigo' => 'fuec.codigo',
                        'nro_contrato' => 'contrato.nro_contrato',
                        'responsable_fuec' => "CONCAT(empleado.nro_identificacion,' - ',empleado.nombre,' ',empleado.apellido)",
                        'contratante' => 'contratante.descripcion',
                        'placa' => 'activo.placa',
                        'activate' => 'fuec.activate',
                        'fecha_inicio_fuec' => 'fuec.fecha_inicio_fuec',
                        'fecha_fin_fuec' => 'fuec.fecha_fin_fuec',
                        ])
                        ->FROM('fuec')
                        ->JOIN('INNER JOIN', 'contrato', 'fuec.id_contrato = contrato.id_contrato AND contrato.activate=1 ')
                        ->JOIN('INNER JOIN', 'contratante', 'contratante.id_contratante = contrato.id_contratante AND contratante.activate=1 ')
                        ->JOIN('INNER JOIN', 'activo', 'fuec.id_activo = activo.id_activo AND activo.activate=1 ')
                        ->JOIN('INNER JOIN', 'empleado', 'fuec.id_responsable = empleado.id_empleado AND empleado.activate=1 ')
                        ->Where($cond);

                    $array_campos_data = [
                        'codigo','nro_contrato','responsable_fuec','contratante','placa','fecha_inicio_fuec','fecha_fin_fuec','activate'
                    ];

                    $array_fuec = [];    
                    foreach ($query->all() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_fuec[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO FUEC';
                    $models = [
                        'LISTADO FUEC' => $array_fuec,
                    ];

                    $columns = [
                        'LISTADO FUEC' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $array_headers['LISTADO FUEC'][$value] = $titulo;

                    }

                    $headers = $array_headers;
                    break;
                case 'convenio':
                    $convenios = Convenio::find()
                        // ->andWhere(['' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_convenios = [];    
                    foreach ($convenios as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_convenios[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CONVENIO';
                    $models = [
                        'DATOS CONVENIO' => $array_convenios,
                    ];

                    $columns = [
                        'DATOS CONVENIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CONVENIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'contrato':
                    $contratos = Contrato::find()
                        // ->andWhere(['' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nro_contrato','id_contratante','fecha_inicio_vigencia','fecha_fin_vigencia','objeto','activate'
                    ];
                    $array_contratos = [];    
                    foreach ($contratos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_contratante'){
                                    $model = Contratante::findOne($value1);
                                    $value1 = $model['attributes']['codigo'].' - '.$model['attributes']['descripcion'];

                                }

                                $array_contratos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CONTRATO';
                    $models = [
                        'DATOS CONTRATO' => $array_contratos,
                    ];

                    $columns = [
                        'DATOS CONTRATO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID CONTRATANTE', 'CONTRATANTE', $titulo);

                        $array_headers['DATOS CONTRATO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'contratante':
                    $contratantes = Contratante::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','descripcion','id_tributaria','telefono','direccion','activate'
                    ];
                    $array_contratantes = [];    
                    foreach ($contratantes as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_contratantes[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CONTRATANTE';
                    $models = [
                        'DATOS CONTRATANTE' => $array_contratantes,
                    ];

                    $columns = [
                        'DATOS CONTRATANTE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID TRIBUTARIA', 'NIT', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'NOMBRE DEL CONTRATANTE', $titulo);
                        $titulo = str_replace('TELEFONO', 'TELÉFONO', $titulo);
                        $titulo = str_replace('DIRECCION', 'DIRECCIÓN', $titulo);

                        $array_headers['DATOS CONTRATANTE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'listasalidasactivo':
					$detalle_transaccion = DetalleTransaccion::find()
						->Where('id_tipo_transaccion=:id_tipo_transaccion',[':id_tipo_transaccion'=>6])
					->All();
					// echo "<pre>";print_r($detalle_transaccion);

					$array_data = [];
					foreach($detalle_transaccion AS $key => $data){
						foreach($data AS $key1 => $data1){
							$array_data[$key][$key1] = $data1;
						}

						foreach($data->contenidoTransaccions AS $key2 => $data2){
							foreach($data2 AS $key3 => $data3){
								$array_data[$key][$key3] = $data3;
							}
						}
					}

                    $array_campos_data = [
                        'codigo_doc',
						'fecha_transaccion',
						'activo_id',
						'orden_trabajo_id',
						'observacion_transaccion',
						'id_estado_control_activos',
						'motivo_id',
                    ];

					$array_activos = [];
					$data_activos = Activo::find()
						->select('id_activo, nombre')
						->where("id_version_pesv=:id_version_pesv", [":id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
					->All();
					foreach($data_activos AS $dataActivo){
						$array_activos[$dataActivo->id_activo] = $dataActivo->nombre;
					}

					$array_motivo = [];
					$data_motivo_transaccion = MotivoTransaccion::find()
						->where("uso=:uso AND activate=:activate AND id_empresa=:id_empresa", [ ":uso" => 1, ":activate" => 1, ":id_empresa" => Yii::$app->user->identity->id_empresa])
					->All();
					foreach($data_motivo_transaccion AS $dataMotivo){
						$array_motivo[$dataMotivo->id_motivo_transaccion] = $dataMotivo->nombre;
					}


					$estadocontrolactivos = EstadoControlActivos::find()
						->andWhere(['estado_control_activos.uso' => 2])	// Se toman solo los estados de uso(2) que es tarea
						->andWhere(['estado_control_activos.activate' => 1])
						->orderBy('estado_control_activos.nombre')
					->all();
					$array_estadocontrolactivos = [];
					foreach ($estadocontrolactivos as $key => $value) {
						$array_estadocontrolactivos[$value->id_estado_control_activos] = $value['nombre'];
					}


                    $array_pruebas = [];    
                    foreach($array_data as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

								if($key1 == 'activo_id')
									$value1 = $array_activos[$value1];

								if($key1 == 'motivo_id')
									$value1 = $array_motivo[$value1];

								if($key1 == 'id_estado_control_activos')
									$value1 = $array_estadocontrolactivos[$value1];

                                $array_pruebas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO SALIDA ACTIVOS';
                    $models = [
                        'LISTADO SALIDA ACTIVOS' => $array_pruebas,
                    ];

                    $columns = [
                        'LISTADO SALIDA ACTIVOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $array_headers['LISTADO SALIDA ACTIVOS'][$value] = $titulo;

                    }

                    $headers = $array_headers;
                    break;
                case 'prueba':
                    $filtros=json_decode(base64_decode($_POST['datos']));
                    $cond = '';
                    if(!empty($filtros)){
                        // echo "<pre>";print_r($filtros);die;
                        foreach ($filtros as $key => $value) {
                            if($key == 'id_evaluado')
                                $key = 'prueba.'.$key;
                            if($key == 'id_evaluador')
                                $key = 'prueba.'.$key;
                            if($key == 'grupo_trabajo')
                                $key = 'prueba.'.$key;
                            if($key == 'tipo_prueba')
                                $key = 'prueba.'.$key;
                            if($key == 'estado_prueba')
                                $key = 'prueba.'.$key;
                            if($key == 'fecha_inicio')
                                if($value)
                                $cond.= "prueba.fecha_realizacion > '".$value."' AND ";
                            if($key == 'fecha_final')
                                if($value)
                                $cond.= "prueba.fecha_realizacion < '".$value."' AND ";

                            if($value && $key!='fecha_inicio' && $key!='fecha_final' && $key!='id_form'){
                                $cond.= $key ." = '".$value."' AND ";
                            }
                        }
                    }

                    $cond = TRIM($cond, ' AND ');
                    $query = (new Query())
                        ->SELECT([
                        'id_prueba' => 'prueba.id_prueba',
                        'codigo' =>'prueba.codigo',
                        'evaluado' => "CONCAT(evaluado.nombre,' ',evaluado.apellido)",
                        'evaluador' => "CONCAT(evaluador.nombre,' ',evaluador.apellido)",
                        'grupo_trabajo' => 'prueba.grupo_trabajo',
                        'tipo_prueba' => 'prueba.tipo_prueba',
                        'fecha_realizacion' => 'prueba.fecha_realizacion',
                        'estado_prueba' => 'prueba.estado_prueba',
                        'calificacion' => 'prueba.calificacion',
                        'activate' => 'prueba.activate',
                        ])
                        ->FROM('prueba')
                        ->JOIN('INNER JOIN', 'empleado AS evaluado', 'prueba.id_evaluado=evaluado.id_empleado')
                        ->JOIN('INNER JOIN', 'empleado AS evaluador', 'prueba.id_evaluador=evaluador.id_empleado')
                        ->JOIN('INNER JOIN', 'clase_documento', 'prueba.id_tipo_prueba=clase_documento.id_clase_documento')
                        ->Where($cond) 
                        ->groupBy('prueba.id_prueba')
                        ;

                    $array_campos_data = [
                        'id_prueba','codigo','evaluado','evaluador','grupo_trabajo','tipo_prueba','fecha_realizacion','estado_prueba','calificacion','activate'
                    ];

                    $array_pruebas = [];    
                    foreach ($query->all() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_pruebas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTADO PRUEBAS';
                    $models = [
                        'LISTADO PRUEBAS' => $array_pruebas,
                    ];

                    $columns = [
                        'LISTADO PRUEBAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $array_headers['LISTADO PRUEBAS'][$value] = $titulo;
                    }
                    $headers = $array_headers;
                    break;
                case 'definicionpruebas':
                    $filtros=json_decode(base64_decode($_POST['datos']));
                    $cond = '';
                    if($filtros){
                        foreach ($filtros as $key => $value) {
                            if($value){
                                if($key=='codigo' || $key=='nombre'){
                                    $key='definicion_prueba.'.$key;
                                    $cond.=$key." = '".$value."' AND ";
                                }elseif($key=='id_elemento'){
                                    $cond.="";
                                }else{
                                    if($key=='id_clase_documento')
                                        $key='clase_documento.'.$key;
                                    if($key=='id_cargo')
                                        $key='definicion_prueba_cargo.'.$key;
                                    if($key=='id_tematica')
                                        $key='definicion_prueba_tematica.'.$key;
                                    $cond.=$key." = ".$value." AND ";
                                }
                            }
                        }
                        $cond = TRIM($cond, ' AND ');
                    }

                    $query = (new Query())
                        ->SELECT([
                        'codigo' => 'definicion_prueba.codigo',
                        'nombre' => 'definicion_prueba.nombre',
                        'tipo_prueba' => 'clase_documento.nombre',
                        'activate' => 'definicion_prueba.activate',
                        ])
                        ->FROM('definicion_prueba')
                        ->JOIN('INNER JOIN', 'clase_documento', 'clase_documento.id_clase_documento = definicion_prueba.id_tipo_prueba AND clase_documento.activate=1 ')
                        ->JOIN('INNER JOIN', 'definicion_prueba_cargo', 'definicion_prueba_cargo.id_definicion_prueba=definicion_prueba.id_definicion_prueba')
                        ->JOIN('INNER JOIN', 'definicion_prueba_tematica', 'definicion_prueba_tematica.id_definicion_prueba=definicion_prueba.id_definicion_prueba')
                        ->Where($cond)
                        ->groupBy('definicion_prueba.id_definicion_prueba');
                    
                    $array_campos_data = [
                        'codigo','nombre','tipo_prueba','activate'
                    ];

                    $array_pruebas = [];    
                    foreach ($query->all() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_pruebas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO DEFINICION DE PRUEBAS';
                    $models = [
                        'LISTADO DEFINICION DE PRUEBAS' => $array_pruebas,
                    ];

                    $columns = [
                        'LISTADO DEFINICION DE PRUEBAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $array_headers['LISTADO DEFINICION DE PRUEBAS'][$value] = $titulo;

                    }

                    $headers = $array_headers;
                    break;
                case 'empleadoatributo':
                    $Marcas = EmpleadoAtributo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'nombre','tipo','texto_ayuda','proceso', 'orden','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'tipo')
                                    $value1 = Yii::$app->params['tipo_campo_atributo'][$value1];

                                if($key1 == 'proceso')
                                    $value1 = Yii::$app->params['proceso_in_empleado'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ATRIBUTOS EMPLEADO';
                    $models = [
                        'DATOS ATRIBUTOS EMPLEADO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS ATRIBUTOS EMPLEADO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('PROCESO', 'ETAPA', $titulo);
                        $titulo = str_replace('TIPO', 'TIPO CAMPO', $titulo);

                        $array_headers['DATOS ATRIBUTOS EMPLEADO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'clasedocumento':
                    $documentos = ClaseDocumento::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','uso','activate'
                    ];
                    $array_documentos = [];    
                    foreach ($documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'uso'){
                                    $model = Empleado::findOne($value1);
                                    $value1 = Yii::$app->params['uso_clase_documento'][$value1];
                                }

                                $array_documentos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CLASE DOCUMENTO';
                    $models = [
                        'DATOS CLASE DOCUMENTO' => $array_documentos,
                    ];

                    $columns = [
                        'DATOS CLASE DOCUMENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CLASE DOCUMENTO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'tematicabitacora':
                    $tematicas = TematicaBitacora::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','nivel','activate'
                    ];
                    $array_tematicas = [];    
                    foreach ($tematicas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tematicas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TEMATICA BITACORA';
                    $models = [
                        'DATOS TEMATICA BITACORA' => $array_tematicas,
                    ];

                    $columns = [
                        'DATOS TEMATICA BITACORA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TEMATICA BITACORA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                                
                case 'turno':
					$array_campos_data = [
						"codigo_turno","nombre_turno","hora_inicio_turno","hora_fin_turno","nombre_descanso"
						,"hora_inicio_descanso","hora_fin_descanso",'estado_turno'
					];

					$cad_condicion = '1=1';

					$query = (new Query())
					->SELECT([
						'codigo_turno' => 'turno.codigo',
						'nombre_turno' => 'turno.nombre',
						'hora_inicio_turno' => 'turno.hora_inicio',
						'hora_fin_turno' => 'turno.hora_inicio',
						'nombre_descanso' => 'descanso_turno.nombre',
						'hora_inicio_descanso' => "CAST(SEC_TO_TIME(descanso_turno.hora_inicio*3600) AS TIME)",
						'hora_fin_descanso' => "CAST(SEC_TO_TIME(descanso_turno.hora_fin*3600) AS TIME)",
						'estado_turno' => "(CASE WHEN turno.activate = 0 THEN 'INACTIVO' ELSE 'ACTIVO' END)",
					])
					->FROM('turno')
					->JOIN('LEFT JOIN', 'descanso_turno', 'turno.id_turno = descanso_turno.id_turno AND descanso_turno.activate = 1')
					->WHERE($cad_condicion);

					$array_registro = $query->all();

                    $fileName = date('Y-m-d H:i:s').'- DATOS TURNO';
                    $models = [
                        'DATOS TURNO' => $array_registro,
                    ];

                    $columns = [
                        'DATOS TURNO' => $array_campos_data,
                    ];
					
                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TURNO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'horarioasignadosempleado':
					$array_campos_data = [
						"nro_identificacion","codigo_empleado","empleado","cargo","proceso_turno","subproceso_turno",
						"turno","fecha_inicio_turno","hora_inicio_turno","fecha_fin_turno","hora_fin_turno","nombre_dia_inicio_turno",
						"horas_turno","nombre_descanso","hora_inicio_descanso","hora_fin_descanso","horas_descanso",
						"tiempo_efectivo_trabajo","fecha_creacion"
					];

					$cad_condicion = '1=1';
					$query = (new Query())
					->SELECT([
						'nro_identificacion' => 'turno_empleado.nro_identificacion',
						'codigo_empleado' => 'codigo_empleado',
						'empleado' => 'empleado',
						'cargo' => 'cargo',
						'proceso_turno' => 'proceso_turno',
						'subproceso_turno' => "subproceso_turno",
						'turno' => "turno",
						'fecha_inicio_turno' => "fecha_inicio_turno",
						'hora_inicio_turno' => "hora_inicio_turno",
						'fecha_fin_turno' => "fecha_fin_turno",
						'hora_fin_turno' => "hora_fin_turno",
						'nombre_dia_inicio_turno' => "nombre_dia_inicio_turno",
						'horas_turno' => "horas_turno",
						'nombre_descanso' => "nombre_descanso",
						'hora_inicio_descanso' => "hora_inicio_descanso",
						'hora_fin_descanso' => "hora_fin_descanso",
						'horas_descanso' => "horas_descanso",
						'tiempo_efectivo_trabajo' => "CAST(tiempo_efectivo_trabajo AS time)",
						'fecha_creacion' => "turno_empleado.fecha_creacion",
					])
					->FROM('turno_empleado')
					->innerJoin('empleado','turno_empleado.nro_identificacion = empleado.nro_identificacion')
					->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
					->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND id_area = '.$_POST['id_area'])
					->WHERE($cad_condicion);

					$array_registro = $query->all();
					
// echo "<pre>";print_r($array_registro);die;
                    $fileName = date('Y-m-d H:i:s').'- DATOS TURNO EMPLEADO';
                    $models = [
                        'DATOS TURNO EMPLEADO' => $array_registro,
                    ];

                    $columns = [
                        'DATOS TURNO EMPLEADO' => $array_campos_data,
                    ];
					
                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        // $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        // $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TURNO EMPLEADO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'agrupadortareas':
                    $Grupos_trabajo = AgrupadorTareas::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_agrupador = [];    
                    foreach ($Grupos_trabajo as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_agrupador[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS AGRUPADORES DE TAREAS';
                    $models = [
                        'DATOS AGRUPADORES DE TAREAS' => $array_agrupador,
                    ];

                    $columns = [
                        'DATOS AGRUPADORES DE TAREAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS AGRUPADORES DE TAREAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                
                case 'restriccion':
                    $restricciones = Restriccion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','uso','observacion','activate'
                    ];
                    $array_registros_restricciones = [];    
                    foreach ($restricciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'uso'){
                                    $value1 = Yii::$app->params['uso_restriccion'][$value1];
                                }

                                $array_registros_restricciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS RESTRICCIONES';
                    $models = [
                        'DATOS RESTRICCIONES' => $array_registros_restricciones,
                    ];

                    $columns = [
                        'DATOS RESTRICCIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);
                        $array_headers['DATOS RESTRICCIONES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'grupotrabajo':
                    $Grupos_trabajo = GrupoTrabajo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_grupo_trabajo = [];    
                    foreach ($Grupos_trabajo as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_grupo_trabajo[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS GRUPOS DE TRABAJO';
                    $models = [
                        'DATOS GRUPOS DE TRABAJO' => $array_grupo_trabajo,
                    ];

                    $columns = [
                        'DATOS GRUPOS DE TRABAJO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS GRUPOS DE TRABAJO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'kmdesempeno':
                    $kmdesempeno = (new IndicadorDesempenoSearch)->detalle_registro(0);

                    // echo "<pre>";print_r($kmdesempeno);die;
                        
                    $array_campos_data = [
                        'id_empleado','id_variable_control','fecha_programacion','fecha_fin_programacion','valor_var_programacion','fecha_ejecucion','fecha_fin_ejecucion','valor_var_ejecucion','activate'
                    ];
                    $array_registros_desempeno = [];    
                    foreach ($kmdesempeno as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_empleado'){
                                    $model = Empleado::findOne($value1);
                                    $value1 = $model['attributes']['codigo'].' - '.$model['attributes']['nombre'].' '.$model['attributes']['apellido'];
                                }
                                if($key1 == 'id_variable_control'){
                                    $model = VariableControl::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'valor_var_programacion')
                                    $value1 =round($value1);
                                
                                if($key1 == 'valor_var_ejecucion')
                                    $value1 =round($value1);

                                $array_registros_desempeno[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS KILOMETRAJES DESEMPENO';
                    $models = [
                        'DATOS KILOMETRAJES DESEMPENO' => $array_registros_desempeno,
                    ];

                    $columns = [
                        'DATOS KILOMETRAJES DESEMPENO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID VARIABLE CONTROL', 'VARIABLE DE CONTROL', $titulo);
                        $titulo = str_replace('ID EMPLEADO', 'EMPLEADO', $titulo);
                        $titulo = str_replace('FECHA PROGRAMACION', 'FECHA INICIO PROGRAMACIÓN', $titulo);
                        $titulo = str_replace('FECHA EJECUCION', 'FECHA INICIO EJECUCIÓN', $titulo);
                        $array_headers['DATOS KILOMETRAJES DESEMPENO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'motivodesincorporacion':
                    $Marcas = MotivoDesincorporacion::find()
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MOTIVO DESINCORPORACION';
                    $models = [
                        'DATOS MOTIVO DESINCORPORACION' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS MOTIVO DESINCORPORACION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MOTIVO DESINCORPORACION'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
                case 'motivotransaccion':
                    $Marcas = MotivoTransaccion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','uso','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'uso')
                                    $value1 = Yii::$app->params['uso_motivotransaccion'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MOTIVO TRANSACCION';
                    $models = [
                        'DATOS MOTIVO TRANSACCION' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS MOTIVO TRANSACCION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MOTIVO TRANSACCION'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
                case 'bitacora':
				    $Resultados = CronogramaBitacora::find()
						->andWhere(['id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
					->all(); 

                    $array_campos_data = [
                        'id_cronograma_bitacora','id_modo_deteccion','id_area','id_subproceso', 'actividad', 'numero_criticidad',
						'porcentaje_avance','estado','fecha_inicio','fecha_terminacion_inicial','fecha_terminacion','id_causa_basica',
						'responsable_principal','cronograma_bitacora_padre_id','entregable','observacion'
                    ];

                    $array_resultados = [];
                    foreach ($Resultados as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'id_modo_deteccion'){
									$value1 = ModoDeteccion::findOne([$value1])->nombre;
									// $key1 = 'modo_deteccion';
								}								

                                if($key1 == 'id_subproceso'){
									$value1 = $value->subproceso->nombre;
								}

                                if($key1 == 'id_causa_basica'){
									$value1 = $value->causaBasica->nombre;
								}

                                if($key1 == 'responsable_principal'){
									$data = Empleado::findOne([$value1]);
									$value1 = TRIM($data->nombre).' '.TRIM($data->apellido);
								}

                                if($key1 == 'cronograma_bitacora_padre_id'){
									$data = CronogramaBitacora::findOne(['id_cronograma_bitacora' => $value1]);
									$value1 = TRIM($data->actividad);
								}

                                if($key1 == 'estado')
                                    $value1 = Yii::$app->params['estados_cronograma_implementacion'][$value1];
								
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_resultados[$key][$key1] = strtoupper($value1);
                            }
                        }

						foreach($value->subproceso->subprocesoAreas AS $areas){
							if($areas->activate == 1){
								// echo "<pre>areas : ";print_r($areas->area->nombre);die;
								$array_resultados[$key]['id_area'] = strtoupper(TRIM($areas->area->nombre));
							}
						}

						$CronogramaBitacoraNivel = CronogramaBitacoraNivel::find()
							->andWhere(['id_cronograma_bitacora' => $value->id_cronograma_bitacora])
							->andWhere(['activate' => 1])
						->all();
						foreach ($CronogramaBitacoraNivel as $keynivel => $datanivel) {
							if(!in_array('tematica_'.$datanivel->nivel, $array_campos_data)) {
								array_push($array_campos_data, 'tematica_'.$datanivel->nivel);
							}
							$array_resultados[$key]['tematica_'.$datanivel->nivel] = $datanivel->tematicaBitacora->nombre;
						}
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTA CRONOGRAMA BITÁCORA';
                    $models = [
                        'LISTA CRONOGRAMA BITÁCORA' => $array_resultados,
                    ];

                    $columns = [
                        'LISTA CRONOGRAMA BITÁCORA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);
                        $titulo = str_replace('ID AREA', 'PROCESO', $titulo);
                        $titulo = str_replace('ID SUBPROCESO', 'SUBPROCESO', $titulo);
                        $titulo = str_replace('ID CAUSA BASICA', 'CAUSA BÁSICA', $titulo);
                        $titulo = str_replace('ID MODO DETECCION', 'MODO DETECCIÓN', $titulo);
                        $titulo = str_replace('ID CRONOGRAMA BITACORA', 'ID CRONOGRAMA', $titulo);
                        $titulo = str_replace('CRONOGRAMA BITACORA PADRE ID', 'ACTIVIDAD PADRE', $titulo);

                        $array_headers['LISTA CRONOGRAMA BITÁCORA'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'seguimientoactividadbitacora':
                    $array_campos_data = [
                        'id_actividad','actividad', 'fecha_seguimiento', 'seguimiento'
						,'fecha_programacion_seguimiento','fecha_creacion_seguimiento'
                    ];				

					$CronogramaBitacoraFechaSeguimiento = CronogramaBitacoraFechaSeguimiento::find()
						->Where('activate=:activate', [':activate' => 1])
					->All();
                    $array_resultados = [];
                    foreach($CronogramaBitacoraFechaSeguimiento AS $key => $value) {
						$seguimiento = null;$fecha_creacion_seguimiento = null;
						if($value->cronogramaBitacoraSeguimientos){
							foreach($value->cronogramaBitacoraSeguimientos AS $key1 => $value1) {
								if($value1->activate == 1){
									$seguimiento = $value1->observacion;
									$fecha_creacion_seguimiento = $value1->fecha_creacion;
								}
							}
						}

						$array_resultados[] = [
							'id_actividad' => $value->cronogramaBitacora->id_cronograma_bitacora,
							'actividad' => $value->cronogramaBitacora->actividad,
							'fecha_seguimiento' => $value->fecha_seguimiento,							
							'seguimiento' => $seguimiento,
							'fecha_programacion_seguimiento' => $value->cronogramaBitacora->fecha_creacion,
							'fecha_creacion_seguimiento' => $fecha_creacion_seguimiento,
						];
					}

                    $fileName = date('Y-m-d H:i:s').'- LISTA SEGUIMIENTOS ACTIVIDADES CRONOGRAMA BITÁCORA';
                    $models = [
                        'LISTA SEGUIMIENTOS ACTIVIDADES' => $array_resultados,
                    ];

                    $columns = [
                        'LISTA SEGUIMIENTOS ACTIVIDADES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['LISTA SEGUIMIENTOS ACTIVIDADES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;

		            break;
                case 'clasificacionresultado':
                    $Resultados = ClasificacionResultadoEsperado::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','descripcion','activate'
                    ];
                    $array_resultados = [];    
                    foreach ($Resultados as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                $array_resultados[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTA RESULTADOS ESPERADOS';
                    $models = [
                        'LISTA RESULTADOS ESPERADOS' => $array_resultados,
                    ];

                    $columns = [
                        'LISTA RESULTADOS ESPERADOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['LISTA RESULTADOS ESPERADOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'clasificacioncompetencia':
                    $Resultados = ClasificacionEtapaCompetencia::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','descripcion','activate'
                    ];
                    $array_resultados = [];    
                    foreach ($Resultados as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                $array_resultados[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTA ETAPAS COMPETENCIA';
                    $models = [
                        'LISTA ETAPAS COMPETENCIA' => $array_resultados,
                    ];

                    $columns = [
                        'LISTA ETAPAS COMPETENCIA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['LISTA ETAPAS COMPETENCIA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'clasificacionconfiabilidad':
                    $Resultado = ClasificacionConfiabilidadRrhh::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','descripcion','clas_resu_espe_id','clas_etap_comp_id','sistema_medida_id','id_area','activate'
                    ];
                    $array_resultados = [];    
                    foreach ($Resultado as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'clas_resu_espe_id'){
                                    $model = ClasificacionResultadoEsperado::findOne($value1);
                                    $value1 = $model['attributes']['descripcion'];
                                }
                                if($key1 == 'clas_etap_comp_id'){
                                    $model = ClasificacionEtapaCompetencia::findOne($value1);
                                    $value1 = $model['attributes']['descripcion'];
                                }
                                if($key1 == 'sistema_medida_id'){
                                    $model = SistemaMedida::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'id_area'){
                                    $model = Area::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_resultados[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTADO CALIF CONFIABILIDAD';
                    $models = [
                        'LISTADO CALIF CONFIABILIDAD' => $array_resultados,
                    ];

                    $columns = [
                        'LISTADO CALIF CONFIABILIDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('AREA', 'ÁREA', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);
                        $titulo = str_replace('CLAS RESU ESPE ID', 'CLASIF. RESULTADO ESPERADO', $titulo);
                        $titulo = str_replace('CLAS ETAP COMP ID', 'CLASIF. ETAPA COMPETENCIA', $titulo);
                        $titulo = str_replace('SISTEMA MEDIDA ID', 'UNIDAD MEDIDA', $titulo);

                        $array_headers['LISTADO CALIF CONFIABILIDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'Novedad':
                    $Novedades=json_decode(base64_decode($_POST['datos']));
                    $cond = '';
                    if(!empty($Novedades)){
                        foreach ($Novedades as $key => $value) {

                            if($key == 'id_clas_conf_rrhh')
                                $key = 'clasificacion_confiabilidad_rrhh.'.$key;
                            if($key == 'empleado_id')
                                $key = 'novedad.'.$key;

							if($value && $key != 'fecha_inicio' && $key != 'fecha_fin'){
								$cond.= $key ." = '".$value."' AND ";
							}
                        }
                    }

					if(!empty($Novedades->fecha_inicio) && !empty($Novedades->fecha_fin) ){
						$cond.= "novedad.fecha_inicio BETWEEN '".$Novedades->fecha_inicio."' AND '".$Novedades->fecha_fin."'";
					}

                    $cond = TRIM($cond, ' AND ');

                    $Cargos = EmpleadoCargo::find()
                        ->where("id_empleado=:id_empleado", [":id_empleado" =>Yii::$app->user->identity->empleado_id])
                    ->One();

                    $Novedades = Novedad::find()
                        ->SELECT('fecha_inicio,fecha_fin,empleado_id,clas_conf_rrhh_id,observaciones,valor_desincentivo,valor_descontado')
                        ->JOIN('INNER JOIN', 'empleado', 'empleado.id_empleado=novedad.empleado_id AND empleado.activate = 1 ')
                        ->JOIN('INNER JOIN', 'clasificacion_confiabilidad_rrhh', 'clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh=novedad.clas_conf_rrhh_id AND clasificacion_confiabilidad_rrhh.activate = 1 ')
                        ->JOIN('INNER JOIN', 'clas_conf_rrhh_cargo', 'clas_conf_rrhh_cargo.id_clas_conf_rrhh=clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh AND clas_conf_rrhh_cargo.activate = 1 AND clas_conf_rrhh_cargo.lider_servicio = 1 AND clas_conf_rrhh_cargo.id_cargo='.$Cargos->id_cargo)
                        ->JOIN('INNER JOIN', 'empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
                        ->JOIN('INNER JOIN', 'cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate=1')
                        ->JOIN('LEFT JOIN', '(SELECT
                          a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, min(a.fecha_creacion) as f1, min(date_add(b.fecha_creacion, INTERVAL -1 DAY)) as f2
                        from historial_bono_cargo as a
                        inner join historial_bono_cargo AS b ON a.id_cargo = b.id_cargo and a.fecha_creacion < b.fecha_creacion
                        group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono
                        
                        UNION
                        
                        select
                          a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, max(a.fecha_creacion) as fi, current_date AS f2
                        from historial_bono_cargo as a
                        where a.activate = 1
                        group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono) AS bono', 'bono.id_cargo=cargo.id_cargo AND novedad.fecha_inicio BETWEEN cast(bono.f1 as date) and cast(bono.f2 as date)')
                        ->Where($cond) 
                        ->groupBy('novedad.id_novedad')
                    ->all(); 

                    $array_campos_data = [
                        'fecha_inicio','fecha_fin','codigo','empleado_id','cargo','cod_clas_conf_rrhh','clas_conf_rrhh_id','observaciones','valor_desincentivo','valor_descontado'
                    ];
                    $array_novedades = [];    
                    foreach ($Novedades as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {

                                if($key1 == 'empleado_id'){
                                    $EmpleadosCargos = EmpleadoCargo::find()
                                        ->JOIN('INNER JOIN', 'empleado', 'empleado.id_empleado=empleado_cargo.id_empleado AND empleado.activate = 1 AND empleado.id_empleado= '.$value1)
                                    ->all();

                                    foreach ($EmpleadosCargos as $key2 => $empleadocargo) {
                                        $array_novedades[$key]['cargo'] = $empleadocargo->cargo->nombre; 
                                        $value1 = $empleadocargo->empleado->nombre.' '.$empleadocargo->empleado->apellido;
                                        $array_novedades[$key]['codigo'] = $empleadocargo->empleado->codigo;
                                    }
                                }

                                if($key1 == 'clas_conf_rrhh_id'){
                                    $model = ClasificacionConfiabilidadRrhh::findOne($value1);
                                    $value1 = $model['attributes']['descripcion'];
									$array_novedades[$key]['cod_clas_conf_rrhh'] = strtoupper($model['attributes']['codigo']);
                                }

                                $array_novedades[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO NOVEDADES DATOS CONFIABILIDAD';
                    $models = [
                        'LISTADO NOVEDADES' => $array_novedades,
                    ];

                    $columns = [
                        'LISTADO NOVEDADES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('EMPLEADO ID', 'FUNCIONARIO', $titulo);
                        $titulo = str_replace('COD CLAS CONF RRHH', 'CÓDIGO FACTOR CALIFICACIÓN CONFIABILIDAD HUMANA', $titulo);
                        $titulo = str_replace('CLAS CONF RRHH ID', 'FACTOR CALIFICACIÓN CONFIABILIDAD HUMANA', $titulo);
                        $titulo = str_replace('FECHA INICIO', 'FECHA INICIO NOVEDAD', $titulo);
                        $titulo = str_replace('FECHA FIN', 'FECHA FIN NOVEDAD', $titulo);
                        $titulo = str_replace('VALOR DESINCENTIVO', 'VALOR DESINCENTIVO POR NOVEDAD (%)', $titulo);
                        $titulo = str_replace('VALOR DESCONTADO', 'VALOR DESCONTADO ($)', $titulo);
                        $array_headers['LISTADO NOVEDADES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'indicadoresgestion':
                    $Indicadores = IndicadorPesv::find()
                            ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','tipo','automatico','id_elemento','activate'
                    ];
                    $array_indicadores = [];    
                    foreach ($Indicadores as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_elemento'){
                                    $model = ElementoMenu::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'tipo'){
                                    $value1 = Yii::$app->params['tipo_indicador'][$value1];
                                }
                                if($key1 == 'automatico'){                               

                                    if($value1==0){
                                        $value1="Manual";                                        
                                    }elseif($value1==1){
                                        $value1="Automático";
                                    }
                                }

                                $array_indicadores[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTADO INDICADORES GESTIÓN';
                    $models = [
                        'LISTADO INDICADORES GESTIÓN' => $array_indicadores,
                    ];

                    $columns = [
                        'LISTADO INDICADORES GESTIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID ELEMENTO', 'MÓDULO', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('AUTOMATICO', 'CLASE INDICADOR', $titulo);

                        $array_headers['LISTADO INDICADORES GESTIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'listarequisiciones':

                    $datos=json_decode(base64_decode($_POST['datos']));
                    $tipo_transaccion=($_POST['tipo']);
                    $fecha_inicio=isset($datos->fecha_inicio)?$datos->fecha_inicio:null;
                    $fecha_final=isset($datos->fecha_final)?$datos->fecha_final:null;

                    if($datos->fecha_inicio)
                        $datos->fecha_inicio='';
                    if($datos->fecha_final)
                        $datos->fecha_final='';
                     $cond = '';
                    if(!empty($datos)){
                        foreach ($datos as $key => $value) {
                            if($key == 'codigo_documento')
                                $key = 'detalle_transaccion_parte.codigo_doc';
                            if($key == 'orden_trabajo')
                                $key = 'detalle_transaccion_parte.orden_trabajo_id';
                            if($key == 'id_activo')
                                $key = 'detalle_transaccion_parte.activo_id';
                            if($key == 'parte_id')
                                $key = 'activo.id_parte';
                            if($value){
                                $cond.= $key ." = '".$value."' AND ";
                            }
                        }

                    }
                    if($fecha_inicio!=null){
                        $cond= $cond." CAST(detalle_transaccion_parte.fecha_transaccion AS date) >= '".$fecha_inicio."' AND ";
                    }
                    if($fecha_final!=null){
                        $cond= $cond." CAST(detalle_transaccion_parte.fecha_transaccion AS date) <= '".$fecha_final."' AND ";
                    }

                    $cond= $cond." detalle_transaccion_parte.id_tipo_transaccion ='".$tipo_transaccion."' AND ";              
                    
                    $cond = TRIM($cond, ' AND ');
                    $Documentos = DetalleTransaccionParte::find()
                        ->JOIN('LEFT JOIN', 'activo', 'activo.id_activo = activo_id')
                        ->Where($cond)
                        ->groupBy('id_detalle_transaccion_parte')
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo_doc','fecha_transaccion','activo_id','orden_trabajo_id','observacion_transaccion','id_estado_documento_transaccion'
                    ];

                    $array_registros = [];

                    foreach ($Documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                                if($key1 == 'id_estado_documento_transaccion'){
                                    $array_registros[$key]['id_estado_documento_transaccion'] = Yii::$app->params['estado_documento_transaccion_parte'][$value1];
                                }                                
                                if($key1 == 'activo_id'){
                                    $model = Activo::findOne($value1);
                                    $array_registros[$key]['activo_id'] = $model['attributes']['nombre'];
                                }
                                if($key1 == 'orden_trabajo_id'){
                                    $model = OrdenTrabajo::findOne($value1);
                                    $value1 = $model['attributes']['codigo'];
                                }
                                
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO REQUISICIONES';
                    $models = [
                        'LISTADO REQUISICIONES' => $array_registros,
                    ];

                    $columns = [
                        'LISTADO REQUISICIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('CODIGO DOC', 'CÓDIGO DOCUMENTO', $titulo);
                        $titulo = str_replace('FECHA TRANSACCION', 'FECHA SOLICITUD', $titulo);
                        $titulo = str_replace('TRANSACCION', 'TRANSACCIÓN', $titulo);
                        $titulo = str_replace('ACTIVO ID', 'ACTIVO', $titulo);
                        $titulo = str_replace('ORDEN TRABAJO ID', 'NRO ORDEN TRABAJO', $titulo);
                        $titulo = str_replace('ID ESTADO DOCUMENTO TRANSACCIÓN', 'ESTADO DOCUMENTO TRANSACCIÓN', $titulo);


                        $array_headers['LISTADO REQUISICIONES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'ultimasactualizacionesvarctrl':
                    $data = ValorVariableActivo::find()
                        ->andWhere(['activate' => 1])
                    ->all(); 

                    $array_campos_data = [
                        'fecha_lectura','valor_variable','id_variable_control','id_activo','fuente_actualizacion'
                    ];
                    $array_datos = [];    
                    foreach ($data as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'id_variable_control')
                                    $value1 = $value->variableControl->nombre;
								
                                if($key1 == 'id_activo')
									$value1 = $value->activo->codigo;
								
                            }
							
							$array_datos[$key][$key1] = strtoupper($value1);
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ULTIMAS ACT. VAR CTRL';
                    $models = [
                        'DATOS ULTIMAS ACT. VAR CTRL' => $array_datos,
                    ];

                    $columns = [
                        'DATOS ULTIMAS ACT. VAR CTRL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID VARIABLE CONTROL', 'VARIABLE CONTROL', $titulo);
                        $titulo = str_replace('ID ACTIVO', 'CODIGO', $titulo);

                        $array_headers['DATOS ULTIMAS ACT. VAR CTRL'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'variablescontrolidf':

                     $Documentos = ValorVariableActivoIdf::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'fecha_lectura','id_variable_control','id_activo','valor_variable','activate','fuente_actualizacion'
                    ];
                    $array_documentos = [];    
                    foreach ($Documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate'){
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                }

                                if($key1 == 'fuente_actualizacion'){
                                    $value1 = Yii::$app->params['fuente_actualizacion_varcontrol'][$value1];
                                }

                                if($key1 == 'id_variable_control'){
                                    $model = VariableControl::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'id_activo'){
                                    $model = Activo::findOne($value1);
                                    $value1 = $model['attributes']['codigo'];
                                }

                                $array_documentos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTADO VARIABLES CONTROL IDF';
                    $models = [
                        'LISTADO VARIABLES CONTROL IDF' => $array_documentos,
                    ];

                    $columns = [
                        'LISTADO VARIABLES CONTROL IDF' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID ACTIVO', 'ACTIVO', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ACTUALIZACION', 'ACTUALIZACIÓN', $titulo);
                        $titulo = str_replace('ID VARIABLE CONTROL', 'VARIABLE CONTROL', $titulo);

                        $array_headers['LISTADO VARIABLES CONTROL IDF'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'variablescontrol':

                     $Documentos = ValorVariableActivo::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'fecha_lectura','id_variable_control','id_activo','valor_variable','activate','fuente_actualizacion'
                    ];
                    $array_documentos = [];    
                    foreach ($Documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_variable_control'){
                                    $model = VariableControl::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'id_activo'){
                                    $model = Activo::findOne($value1);
                                    $value1 = $model['attributes']['codigo'];
                                }

                                $array_documentos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }


                    $fileName = date('Y-m-d H:i:s').'- LISTADO VARIABLES CONTROL';
                    $models = [
                        'LISTADO VARIABLES CONTROL' => $array_documentos,
                    ];

                    $columns = [
                        'LISTADO VARIABLES CONTROL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID ACTIVO', 'ACTIVO', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ACTUALIZACION', 'ACTUALIZACIÓN', $titulo);
                        $titulo = str_replace('ID VARIABLE CONTROL', 'VARIABLE CONTROL', $titulo);

                        $array_headers['LISTADO VARIABLES CONTROL'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'reprogramar':
                    $cond = '';
                    if($_POST['activo']){
                        $cond.= 'activo.id_activo' ." = '".$_POST['activo']."' AND ";
                    }
                    if($_POST['variable_control']){
                        $cond.= 'variable_control.id_variable_control' ." = '".$_POST['variable_control']."' AND ";
                    }
                    if($_POST['fecha_final']&&$_POST['fecha_final']){
                        $cond.= 'tarea.fecha_propuesta' ." BETWEEN '".$_POST['fecha_inicial']."' AND '".$_POST['fecha_final']."'";
                    }

                    $cond = TRIM($cond, ' AND ');

                    // $Documentos = PlanTrabajo::find()
                    $query = (new Query())
                        ->SELECT([
                        'activo' => '(CASE WHEN activo.placa THEN activo.placa ELSE activo.codigo END)',
                        'politica' => 'politica.nombre',
                        'id_tarea' => 'tarea.id_tarea',
                        'tarea' => "CONCAT(trim(accion.nombre),' ',(CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN trim(parte.nombre) ELSE trim(complemento.nombre) END))",
                        'estado' => "(CASE 
                            WHEN tarea_estado.id_estado = ".Yii::$app->params['estado_cierre']." THEN 'EJECUTADA'
                            ELSE 'PENDIENTE'
                        END)",  
                        'variable_control' => "variable_control.nombre",
                        'fecha_fin' => "CAST(tarea_estado.fecha_fin AS date)",
                        'fecha_propuesta' => "tarea.fecha_propuesta",
                        'valor_variable' => "(CASE WHEN tarea.valor_var_actual THEN tarea.valor_var_actual ELSE tarea.valor_var_propuesto END)",
                        ])
                        ->FROM('plan_trabajo')
                        ->JOIN('INNER JOIN', 'activo', 'activo.id_activo = plan_trabajo.id_activo AND activo.activate = 1')
                        ->JOIN('INNER JOIN', 'tarea', 'tarea.id_plan_trabajo = plan_trabajo.id_plan_trabajo AND tarea.activate = 1')
                        ->JOIN('INNER JOIN', 'tarea_politica', 'plan_trabajo.id_tarea_politica = tarea_politica.id_tarea_politica')
                        ->JOIN('INNER JOIN', 'politica', 'politica.id_politica = tarea_politica.id_politica')
                        ->JOIN('INNER JOIN', 'tarea_teorica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
                        ->JOIN('INNER JOIN', 'accion', 'accion.id_accion = tarea_teorica.id_accion')
                        ->JOIN('LEFT JOIN', 'parte', 'parte.id_parte = tarea_teorica.id_parte')
                        ->JOIN('LEFT JOIN', 'complemento', 'complemento.id_complemento = tarea_teorica.id_complemento') 
                        ->JOIN('INNER JOIN', 'tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado NOT IN ('.Yii::$app->params['estado_anulada'].','.Yii::$app->params['estado_cierre'].')')
                        ->JOIN('INNER JOIN', 'variable_control_activo', 'variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.activate = 1')
                        ->JOIN('INNER JOIN', 'variable_control', 'variable_control.id_variable_control = variable_control_activo.id_variable_control')
                        ->orderBy('tarea')
                        ->Where($cond);
                   

                    //'id_activo','id_plan_trabajo','politica','nombre','id_estado','variable_control','valor_variable','fecha_propuesta','fecha_fin'

                    $array_campos_data = [
                        'activo','politica','tarea','estado','variable_control','valor_variable','fecha_propuesta','fecha_fin'
                    ];
                    $array_documentos = [];    
                    
                    foreach ($query->all() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {                                
                                $array_documentos[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- LISTADO REPROGRMAR PROGRAMA';
                    $models = [
                        'LISTADO REPROGRMAR PROGRAMA' => $array_documentos,
                    ];

                    $columns = [
                        'LISTADO REPROGRMAR PROGRAMA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('NOMBRE', 'TAREA', $titulo);
                        $titulo = str_replace('ID ACTIVO', 'ACTIVO', $titulo);
                        $titulo = str_replace('ID TAREA POLITICA', 'POLÍTICA', $titulo);

                        $array_headers['LISTADO REPROGRMAR PROGRAMA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'generacion':
                    $datos=json_decode(base64_decode($_POST['items']));

                    $array_campos_data = [
                        'política_mantenimiento','activo','parte','tarea','id_variable_control','tiempo_ejecucion','cargo','tipo_politica','frecuencia','valor_frecuencia','agrupacion_tarea','vlr_actual_var','ultimo_valor_variable','incr_est_diario','vlr_var_ejecucion','fecha_ejecucion'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- LISTADO TAREAS GENERAR';
                    $models = [
                        'LISTADO TAREAS GENERAR' => $array_registros,
                    ];

                    $columns = [
                        'LISTADO TAREAS GENERAR' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('EJECUCION', 'EJECUCIÓN', $titulo);
                        $titulo = str_replace('AGRUPACION', 'AGRUPACIÓN', $titulo);

                        $array_headers['LISTADO TAREAS GENERAR'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;   
                case 'mantoexterno':
                    $Documentos = MantoExterno::find()
                        ->andWhere(['id_area' => $_POST['id_area']])
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'id_manto_externo','id_solicitud_trabajo','fecha_creacion','id_activo','kilometraje','observaciones'
                    ];
                    $array_documentos = [];    
                    foreach ($Documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_activo'){
                                    $model = Activo::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                
                                $array_documentos[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO MANTENIMIENTO EXTERNO';
                    $models = [
                        'LISTADO MANTENIMIENTO EXTERNO' => $array_documentos,
                    ];

                    $columns = [
                        'LISTADO MANTENIMIENTO EXTERNO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID MANTO EXTERNO', 'ID MANTENIMIENTO', $titulo);
                        $titulo = str_replace('ID SOLICITUD TRABAJO', 'SOLICITUD TRABAJO', $titulo);
                        $titulo = str_replace('CREACION', 'CREACIÓN', $titulo);
                        $titulo = str_replace('ID ACTIVO', 'ACTIVO', $titulo);

                        $array_headers['LISTADO MANTENIMIENTO EXTERNO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'otcerradas':
                    $datos=json_decode(base64_decode($_POST['items']));

                    $array_campos_data = [
                        'id_orden_trabajo','politica_manto','activo','tarea','estado','observacion','variable_control','valor_variable','fecha_inicio','fecha_fin'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS OT CERRADAS';
                    $models = [
                        'DATOS OT CERRADAS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS OT CERRADAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);

                        $array_headers['DATOS OT CERRADAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;   
                case 'cerradasot':
                    $datos=json_decode(base64_decode($_POST['items']));

                    $array_campos_data = [
                        'id_orden_trabajo','politica_manto','nombre_activo','tarea','estado','observacion','variable_control','valor_variable','fecha_inicio','fecha_fin'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                            if($key1 == 'activo')
                                $value1 = 'nombre_activo';
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS CERRADAS OT';
                    $models = [
                        'DATOS CERRADAS OT' => $array_registros,
                    ];

                    $columns = [
                        'DATOS CERRADAS OT' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);

                        $array_headers['DATOS CERRADAS OT'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;   
                case 'cierreot':
                    $datos=json_decode(base64_decode($_POST['items']));

                    $array_campos_data = [
                        'id_orden_trabajo','politica_manto','nombre_activo','tarea','estado','observacion','variable_control','valor_variable','fecha_inicio','fecha_fin'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS CIERRE OT';
                    $models = [
                        'DATOS CIERRE OT' => $array_registros,
                    ];

                    $columns = [
                        'DATOS CIERRE OT' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);

                        $array_headers['DATOS CIERRE OT'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;   
                case 'ejecucionot':
                    $datos=json_decode(base64_decode($_POST['items']));

                    $array_campos_data = [
                        'id_orden_trabajo','politica_manto','nombre_activo','tarea','estado','observacion','variable_control','valor_variable','fecha_inicio','fecha_fin'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS EJECUCIÓN OT';
                    $models = [
                        'DATOS EJECUCIÓN OT' => $array_registros,
                    ];

                    $columns = [
                        'DATOS EJECUCIÓN OT' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);

                        $array_headers['DATOS EJECUCIÓN OT'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;  
                case 'planeacionot':
                    $datos=json_decode(base64_decode($_POST['items']));
                    // $datos->tipo_instrumento

                    $array_campos_data = [
                        'id_orden_trabajo','politica_manto','nombre_activo','tarea','estado','observacion','variable_control','valor_variable','fecha_inicio','fecha_fin'
                    ];

                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS PLANEACION OT';
                    $models = [
                        'DATOS PLANEACION OT' => $array_registros,
                    ];

                    $columns = [
                        'DATOS PLANEACION OT' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);

                        $array_headers['DATOS PLANEACION OT'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;  
                case 'solicitudtareas':
                    $datos=json_decode(base64_decode($_POST['tareas']));
                    // $datos->tipo_instrumento

                    $array_campos_data = [
                        'codigo','clase_activo','tarea','fecha_propuesta','fecha_inicio','mes','dia','nombre_dia','fecha_requerida','prioridad','subproceso','zona_maquina','responsable','observacion','tiempo_caracterizacion','estado','cargo','frecuencia','agrupacion_tarea','tipo_politica','parte','variable_control','valor_variable','nro_revision','motivo_causa_parada','id_tarea_solicitada'
                    ];
                    $array_registros = [];

                    foreach ($datos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS SOLICITUD TAREAS';
                    $models = [
                        'DATOS SOLICITUD TAREAS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS SOLICITUD TAREAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DIA', 'DÍA', $titulo);
                        $titulo = str_replace('MAQUINA', 'MÁQUINA', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);
                        $titulo = str_replace('CARACTERIZACION', 'CARACTERIZACIÓN', $titulo);
                        $titulo = str_replace('AGRUPACION', 'AGRUPACIÓN', $titulo);
                        $titulo = str_replace('REVISION', 'REVISIÓN', $titulo);

                        $array_headers['DATOS SOLICITUD TAREAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;  
                case 'planpreventivo':
                    $datos=json_decode(base64_decode($_POST['datos']));
                    // $datos->tipo_instrumento

                    $array_campos_data = [
                        'politica','tarea','frecuencia','activo','fecha_propuesta','fecha_inicio','fecha_fin','id_orden_trabajo','estado'
                    ];
                    $array_registros = [];

                    foreach ((new Consultas)->cronograma_preventivo($datos->lista_vehiculos,$datos->fecha_inicio,$datos->fecha_final) as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS PLAN PREVENTIVO';
                    $models = [
                        'DATOS PLAN PREVENTIVO' => $array_registros,
                    ];

                    $columns = [
                        'DATOS PLAN PREVENTIVO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);

                        $array_headers['DATOS PLAN PREVENTIVO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;  
                case 'registroconsultas':
                    $Registros = RegistroConsulta::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'nro_consulta','id_empleado','fecha_creacion'
                    ];
                    $array_registros = [];    
                    foreach ($Registros as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'id_empleado'){
                                    $model = Empleado::findOne($value1);
                                    $value1 = $model['attributes']['nro_identificacion'].'-'.$model['attributes']['nombre'].' '.$model['attributes']['apellido'];
                                }

                                $array_registros[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS REGISTROS CONSULTAS';
                    $models = [
                        'DATOS REGISTROS CONSULTAS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS REGISTROS CONSULTAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID EMPLEADO', 'EMPLEADO', $titulo);
                        $titulo = str_replace('CREACION', 'CREACIÓN', $titulo);

                        $array_headers['DATOS REGISTROS CONSULTAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;                
                case 'reportecomparendos':  
                    $array_campos_data = [
                        'nro_identificacion','nombre','descripcion','fecha_reporte_sistema'
                    ];
                    $array_registros = [];

                    foreach ((new Consultas)->ComparendosRealizados() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS COMPARENDOS';
                    $models = [
                        'DATOS COMPARENDOS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS COMPARENDOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('NRO IDENTIFICACION', 'IDENTIFICACIÓN', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['DATOS COMPARENDOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'vencimiento':
                    $array_campos_data = [
                        'codigo','nro_identificacion','nombre','documento','descripcion','fecha_vencimiento','alerta'
                    ];
                    $array_registros = [];

                    foreach ((new EmpleadoSearch)->vencimientos(15) as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS VENCIMIENTOS';
                    $models = [
                        'DATOS VENCIMIENTOS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS VENCIMIENTOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('NRO IDENTIFICACION', 'IDENTIFICACIÓN', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['DATOS VENCIMIENTOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'instrumentosteoria':
                    $datos=json_decode(base64_decode($_POST['datos']));

                    $cond = '';
                    if(!empty($datos)){
                        foreach ($datos as $key => $value) {
                            if($key == 'id_tarea_teorica')
                                $key = 'campo_tarea_teorica.'.$key;
                            if($key == 'id_cargo')
                                $key = 'campo_cargo.'.$key;
                            if($key == 'id_tematica')
                                $key = 'campo.'.$key;

                            if($value){
                                $cond.= $key ." = '".$value."' AND ";
                            }
                        }
                    }

                    $cond = TRIM($cond, ' AND ');

                    $Instrumentos = Campo::find()
						->FROM('campo')
						->JOIN('INNER JOIN', 'tematica', 'tematica.id_tematica=campo.id_tematica AND tematica.activate = 1 ')
						->JOIN('INNER JOIN', 'campo_tarea_teorica', 'campo_tarea_teorica.id_campo=campo.id_campo AND campo_tarea_teorica.activate = 1 ')
						->JOIN('INNER JOIN', 'tarea_teorica', 'tarea_teorica.id_tarea_teorica=campo_tarea_teorica.id_tarea_teorica AND tarea_teorica.activate = 1')
						->JOIN('INNER JOIN', 'campo_cargo', 'campo_cargo.id_campo=campo.id_campo AND campo_cargo.activate = 1')
						->JOIN('INNER JOIN', 'cargo', 'cargo.id_cargo=campo_cargo.id_cargo AND cargo.activate = 1')
						->JOIN('INNER JOIN', 'campo_opcion', 'campo_opcion.id_campo=campo.id_campo')
						->JOIN('INNER JOIN', 'opcion', 'opcion.id_opcion=campo_opcion.id_opcion AND opcion.activate = 1')
						->Where($cond) 
						->groupBy('campo.id_campo')
                    ->all(); 

                    $array_campos_data = [
                        'id_campo','id_tematica','label','tipo_instrumento','tipo_campo','activate'
                    ];
                    $array_instrumentos= [];    
                    foreach ($Instrumentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'tipo_instrumento')
                                    $value1 = Yii::$app->params['tipo_instrumento'][$value1];

                                if($key1 == 'tipo_campo')
                                    $value1 = Yii::$app->params['tipo_campo'][$value1];

                                if($key1 == 'id_tematica'){
                                    $model = Tematica::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_instrumentos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS INSTRUMENTO TEÓRICO';
                    $models = [
                        'DATOS INSTRUMENTO TEÓRICO' => $array_instrumentos,
                    ];

                    $columns = [
                        'DATOS INSTRUMENTO TEÓRICO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID TEMATICA', 'TEMÁTICA NOMBRE', $titulo);
                        $titulo = str_replace('LABEL', 'PREGUNTA', $titulo);


                        $array_headers['DATOS INSTRUMENTO TEÓRICO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'documentossig':
                    $cond = "";
                    if($_POST['documento'])
                        $cond = "tipo_documento_sig.id_tipo_documento_sig = ".$_POST['documento'];
                         
                    $Documentos = DocumentoDocumentoExterno::find()
                    ->JOIN('INNER JOIN', 'documento_externo', 'documento_externo.id_documento_externo = documento_documento_externo.id_documento_externo AND documento_externo.activate = 1 AND documento_externo.id_clasificacion='.$_POST['clasificacion'])
                    ->JOIN('INNER JOIN', 'tipo_documento_sig', 'tipo_documento_sig.id_tipo_documento_sig = documento_externo.id_tipo_documento_sig AND tipo_documento_sig.activate = 1 AND '. $cond)
                    ->JOIN('LEFT JOIN', 'norma_iso', 'documento_externo.id_norma_iso = norma_iso.id_norma_iso AND norma_iso.activate = 1')
                    ->JOIN('INNER JOIN', 
                        'documento_externo_area', 
                        'documento_externo_area.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_area.activate = 1 AND documento_externo_area.id_area = '.$_POST['area']
                    )
                    ->JOIN('INNER JOIN', 
                        'documento_externo_perfil', 
                        'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil = '.Yii::$app->user->identity->id_perfil
                    )
                    ->WHERE('documento_documento_externo.activate = 1')
                     ->All();

                    $array_campos_data = [
                        // 'usuario_id'
                       'id_documento_externo','id_norma_iso','descripcion','edicion','fecha_edicion','fecha_vencimiento'
                    ];
                    $array_documentos = [];    
                    foreach ($Documentos as $key => $value) {

                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_documento_externo'){
                                    $model = DocumentoExterno::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                    $array_documentos[$key]['edicion'] = $model['attributes']['edicion'];
                                    $array_documentos[$key]['fecha_edicion'] = $model['attributes']['fecha_edicion'];
                                    $array_documentos[$key]['id_norma_iso'] = $model->normaIso->nombre;

                                }

                                $array_documentos[$key][$key1] = strtoupper($value1);

                            }
                        }
                    }



                    $fileName = date('Y-m-d H:i:s').'- DATOS DOCUMENTOS SIG';
                    $models = [
                        'DATOS DOCUMENTOS SIG' => $array_documentos,
                    ];

                    $columns = [
                        'DATOS DOCUMENTOS SIG' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('EDICION', 'EDICIÓN', $titulo);
                        $titulo = str_replace('ID DOCUMENTO EXTERNO', 'DOCUMENTO', $titulo);
                        $titulo = str_replace('ID NORMA ISO', 'NORMA ISO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['DATOS DOCUMENTOS SIG'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'lugaralmacenamiento':
                    $Lugares = LugarAlmacenamiento::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_lugares = [];    
                    foreach ($Lugares as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_lugares[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS LUGAR ALMACENAMIENTO';
                    $models = [
                        'DATOS LUGAR ALMACENAMIENTO' => $array_lugares,
                    ];

                    $columns = [
                        'DATOS LUGAR ALMACENAMIENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS LUGAR ALMACENAMIENTO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'conceptotransaccion':
                    $transacciones = ConceptoTransaccion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_transacciones = [];    
                    foreach ($transacciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_transacciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CONCEPTO TRANSACCION';
                    $models = [
                        'DATOS CONCEPTO TRANSACCION' => $array_transacciones,
                    ];

                    $columns = [
                        'DATOS CONCEPTO TRANSACCION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CONCEPTO TRANSACCION'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipotransaccion':
                    $transacciones = TipoTransaccion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_transacciones = [];    
                    foreach ($transacciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_transacciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO TRANSACCION';
                    $models = [
                        'DATOS TIPO TRANSACCION' => $array_transacciones,
                    ];

                    $columns = [
                        'DATOS TIPO TRANSACCION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO TRANSACCION'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipodocumentosig':
                    $Documentos = TipoDocumentoSig::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_documentos = [];    
                    foreach ($Documentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_documentos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO DOCUMENTOS SIG';
                    $models = [
                        'LISTADO DOCUMENTOS SIG' => $array_documentos,
                    ];

                    $columns = [
                        'LISTADO DOCUMENTOS SIG' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                    
                        $array_headers['LISTADO DOCUMENTOS SIG'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'normaiso':
                    $Normas = NormaIso::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_normas = [];    
                    foreach ($Normas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_normas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS NORMAS ISO';
                    $models = [
                        'DATOS NORMAS ISO' => $array_normas,
                    ];

                    $columns = [
                        'DATOS NORMAS ISO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS NORMAS ISO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'plantrabajotarea':
                    $Planes = PlanTrabajoTarea::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_planes = [];    
                    foreach ($Planes as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_planes[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO PLAN TRABAJO';
                    $models = [
                        'LISTADO PLAN TRABAJO' => $array_planes,
                    ];

                    $columns = [
                        'LISTADO PLAN TRABAJO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['LISTADO PLAN TRABAJO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'monitoreocondicion':
                    $Condiciones = MonitoreoCondicion::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_condiciones = [];    
                    foreach ($Condiciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_condiciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MONITOREO CONDICIÓN';
                    $models = [
                        'DATOS MONITOREO CONDICIÓN' => $array_condiciones,
                    ];

                    $columns = [
                        'DATOS MONITOREO CONDICIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MONITOREO CONDICIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'criteriocalculo':
                    $Criterios = CriterioCalculo::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_criterios = [];    
                    foreach ($Criterios as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_criterios[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CRITERIO CÁLCULO';
                    $models = [
                        'DATOS CRITERIO CÁLCULO' => $array_criterios,
                    ];

                    $columns = [
                        'DATOS CRITERIO CÁLCULO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CRITERIO CÁLCULO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'complemento':
                    $Complementos = Complemento::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_complementos = [];    
                    foreach ($Complementos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_complementos[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS COMPLEMENTOS';
                    $models = [
                        'DATOS COMPLEMENTOS' => $array_complementos,
                    ];

                    $columns = [
                        'DATOS COMPLEMENTOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS COMPLEMENTOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'causainmediata':
                    $Causas = CausaInmediata::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_causas = [];    
                    foreach ($Causas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_causas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CAUSAS INMEDIATAS';
                    $models = [
                        'DATOS CAUSAS INMEDIATAS' => $array_causas,
                    ];

                    $columns = [
                        'DATOS CAUSAS INMEDIATAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CAUSAS INMEDIATAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'clasificacionabc':
                    $Clasificaciones = ClasificacionAbc::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_clasificaciones = [];    
                    foreach ($Clasificaciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_clasificaciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CLASIFICACIONES ABC';
                    $models = [
                        'DATOS CLASIFICACIONES ABC' => $array_clasificaciones,
                    ];

                    $columns = [
                        'DATOS CLASIFICACIONES ABC' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CLASIFICACIONES ABC'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tematica':
                    $Tematicas = Tematica::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_tematicas = [];    
                    foreach ($Tematicas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tematicas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TEMÁTICAS';
                    $models = [
                        'DATOS TEMÁTICAS' => $array_tematicas,
                    ];

                    $columns = [
                        'DATOS TEMÁTICAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TEMÁTICAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'categorialicencia':
                    $Categorias = CategoriaLicencia::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_categorias = [];    
                    foreach ($Categorias as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_categorias[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CATEGORÍA LICENCIA';
                    $models = [
                        'DATOS CATEGORÍA LICENCIA' => $array_categorias,
                    ];

                    $columns = [
                        'DATOS CATEGORÍA LICENCIA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['DATOS CATEGORÍA LICENCIA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'area':
                    $Areas = Area::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','id_sucursal','activate'
                    ];
                    $array_areas = [];    
                    foreach ($Areas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_sucursal'){
                                    $model = Sucursal::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_areas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PROCESO';
                    $models = [
                        'DATOS PROCESO' => $array_areas,
                    ];

                    $columns = [
                        'DATOS PROCESO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID SUCURSAL', 'SUCURSAL', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['DATOS PROCESO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'opcion':
                    $Opciones = Opcion::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','uso','activate'
                    ];
                    $array_opciones = [];    
                    foreach ($Opciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'uso'){
                                    $value1 = Yii::$app->params['uso_opcion'][$value1];
                                }

                                $array_opciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS OPCIÓN';
                    $models = [
                        'DATOS OPCIÓN' => $array_opciones,
                    ];

                    $columns = [
                        'DATOS OPCIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['DATOS OPCIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'localidad':
                    $Localidades = Localidad::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','id_ciudad','activate'
                    ];
                    $array_localidades = [];    
                    foreach ($Localidades as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_ciudad'){
                                    $model = Ciudad::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_localidades[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS LOCALIDAD';
                    $models = [
                        'DATOS LOCALIDAD' => $array_localidades,
                    ];

                    $columns = [
                        'DATOS LOCALIDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID CIUDAD', 'CIUDAD', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['DATOS LOCALIDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'sucursal':
                    $Sucursales = Sucursal::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 
                        
                    $array_campos_data = [
                        'codigo','nombre','id_localidad','activate'
                    ];
                    $array_sucursales = [];    
                    foreach ($Sucursales as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_localidad'){
                                    $model = Localidad::findOne($value1);
                                    $value1 = $model['attributes']['nombre']." - ".$model->ciudad["nombre"];
                                }

                                $array_sucursales[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SUCURSAL';
                    $models = [
                        'DATOS SUCURSAL' => $array_sucursales,
                    ];

                    $columns = [
                        'DATOS SUCURSAL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID LOCALIDAD', 'LOCALIDAD', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['DATOS SUCURSAL'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'continente':
                    $Continente = Continente::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_continentes = [];    
                    foreach ($Continente as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_continentes[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CONTINENTES';
                    $models = [
                        'DATOS CONTINENTES' => $array_continentes,
                    ];

                    $columns = [
                        'DATOS CONTINENTES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CONTINENTES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'pais':
                    $Paises = Pais::find()
                        // ->Where('')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre', 'id_continente', 'activate'
                    ];
                    $array_paises = [];    
                    foreach ($Paises as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate'){
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                }
                                if($key1 == 'id_continente'){
                                    $model = Continente::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_paises[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PAÍS';
                    $models = [
                        'DATOS PAIS' => $array_paises,
                    ];

                    $columns = [
                        'DATOS PAIS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID CONTINENTE', 'CONTINENTE', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS PAIS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'departamento':
                    $Departamentos = Departamento::find()
                        // ->Where('')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre', 'id_pais', 'activate'
                    ];
                    $array_departamentos = [];    
                    foreach ($Departamentos as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate'){
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                }
                                if($key1 == 'id_pais'){
                                    $model = Pais::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_departamentos[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS DEPARTAMENTO';
                    $models = [
                        'DATOS DEPARTAMENTO' => $array_departamentos,
                    ];

                    $columns = [
                        'DATOS DEPARTAMENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID PAIS', 'PAÍS', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS DEPARTAMENTO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'ciudad':
                    $Ciudades = Ciudad::find()
                        // ->Where('')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre', 'indicativo', 'capital', 'id_departamento', 'activate'
                    ];
                    $array_ciudades = [];    
                    foreach ($Ciudades as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate'){
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                }
                                if($key1 == 'id_departamento'){
                                    $model = Departamento::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }
                                if($key1 == 'capital'){
                                    $value1 = ($value1 == 1)?'SI':'NO';
                                }
                                $array_ciudades[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CIUDAD';
                    $models = [
                        'DATOS CIUDAD' => $array_ciudades,
                    ];

                    $columns = [
                        'DATOS CIUDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID DEPARTAMENTO', 'DEPARTAMENTO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CIUDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'indicadores':
                    $respuesta = (new Consultas)->indicadores($_POST['tipo'], $_POST['id'])[$_POST['id']];
                    // $respuesta = $respuesta[$_POST['id']];

                    $array_campos_data = [
                        'nombre', 'descripcion', 'objetivo','responsable','definicion',
                        'unidad_medida','fuente_informacion','nivel_optimo','nivel_aceptable',
                        'nivel_insuficiente','periodo_medicion'
                    ];

                    //Se obtiene informacion del indicador
                    $array_aux = $respuesta;$i=0;
                    unset($array_aux['periodo']);
                    $automatico = $array_aux['automatico'];
                    $campo_planeacion = $array_aux['campo_planeacion'];
                    $fileName = date('Y-m-d H:i:s').'- Indicador '.trim($array_aux['nombre'],'.');
                    foreach ($array_aux as $key => $value) {
                        if(in_array($key, $array_campos_data)) {
                            $array_data_indicador[$i]['nombre'] = $key;
                            $array_data_indicador[$i]['valor'] = $value;
                            $i++;
                        }   
                    }

                    foreach ($respuesta['periodo'] as $key => $value) {
                        $array_data_result[$key]['periodo'] = $key;
                        if($automatico == 0 || $campo_planeacion == 'S')
                            $array_data_result[$key]['planeadas'] = $value['planeadas'];

                        $array_data_result[$key]['ejecutadas'] = $value['ejecutadas']; 
                    }
                    $array_data_result = array_values($array_data_result);

                    $models = [
                        'INFORMACION INDICADOR' => $array_data_indicador,
                        'DATOS HISTORICOS' => $array_data_result
                    ];

                    $array_campos = ['periodo','ejecutadas'];
                    $array_headers = [
                            'periodo' => 'PERIODO',
                            'ejecutadas' => 'EJECUTADAS', 
                    ];
                    if($automatico == 0 || $campo_planeacion == 'S'){
                        $array_campos = ['periodo','planeadas','ejecutadas'];
                        $array_headers = [
                                'periodo' => 'PERIODO',
                                'planeadas' => 'PLANEADAS', 
                                'ejecutadas' => 'EJECUTADAS', 
                        ];
                    }

                    $columns = [
                        'INFORMACION INDICADOR' => ['nombre','valor'],
                        'DATOS HISTORICOS' => $array_campos,
                    ];

                    $headers = [
                        'INFORMACION INDICADOR' => [
                            'nombre' => 'ATRIBUTO',
                            'valor' => 'VALOR', 
                        ],
                        'DATOS HISTORICOS' => $array_headers,
                    ];
                    break;
                case 'empleados':
                    $Empleados = Empleado::find()
                        ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nro_identificacion','nombre','apellido','celular','telefono','direccion','fecha_nacimiento','correo_electronico'
						,'fecha_ingreso','fecha_retiro','anios_experiencia_conduccion','activate','cargo','grupo_trabajo'
                    ];
                    $array_empleados = [];    
                    foreach ($Empleados as $key => $value) {
                        $id_empleado = '';
                        foreach ($value as $key1 => $value1) {
                            if($key1 == 'id_empleado') $id_empleado = $value1;

                            if(in_array($key1, $array_campos_data)) {
                                $array_empleados[$key][$key1] = $value1;
                            }
                        }

                        $Cargos = Cargo::find()
                            ->select('cargo.nombre')
                            ->leftJoin('empleado_cargo', "cargo.id_cargo = empleado_cargo.id_cargo")
                            ->andWhere(['empleado_cargo.id_empleado' => $id_empleado])
                        ->One();

                        $array_empleados[$key]['cargo'] = $Cargos['nombre'];

                        $Grupotrabajo = GrupoTrabajo::find()
                            ->select('grupo_trabajo.nombre')
                            ->leftJoin('empleado', "empleado.id_grupo_trabajo = grupo_trabajo.id_grupo_trabajo")
                            ->andWhere(['empleado.id_empleado' => $id_empleado])
                        ->One();

                        $array_empleados[$key]['grupo_trabajo'] = $Grupotrabajo['nombre'];

						$array_empleados[$key]['activate'] = $value['activate']==1?'ACTIVO':'INACTIVO';
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PERSONALES EMPLEADOS';
                    $models = [
                        'DATOS PERSONALES' => $array_empleados,
                    ];

                    $columns = [
                        'DATOS PERSONALES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ANIOS', 'AÑOS', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('TELEFONO', 'TELÉFONO', $titulo);
                        $titulo = str_replace('DIRECCION', 'DIRECCIÓN', $titulo);
                        $titulo = str_replace('CONDUCCION', 'CONDUCCIÓN', $titulo);
                        $titulo = str_replace('CORREO ELECTRONICO', 'CORREO ELECTRÓNICO', $titulo);


                        $array_headers['DATOS PERSONALES'][$value] = $titulo;

                    }
 
                    $headers = $array_headers;
                    break;
                case 'revision':
                    $fuente = isset($_POST['fuente'])?$_POST['fuente']:null;
                    $cond = isset($_POST['cond'])?$_POST['cond']:null;
                    $tipo = isset($_POST['tipo'])?$_POST['tipo']:null;

                    $Revision = (new AlistamientoSearch)->QueryAlistamiento($cond, $fuente, null, $_POST['id_area'], json_decode(base64_decode($_POST['parametros_busqueda']), true), $tipo);

                    if ($tipo=='SYSRP'){
                        $array_campos_data = [
							'nro_revision','fecha_reporte','hora_reporte','codigo_activo','placa','variable_control','valor_variable','combustible','novedad','observaciones','empleado_reporta','empleado_operador','lugar_operacion','codigo_verificacion','ubicacionApp'
                        ];
                    }else{
                        $array_campos_data = [
							'nro_revision','nro_novedad','codigo_activo','placa','variable_control','valor_variable','novedad','observaciones','fecha_reporte','hora_reporte','empleado_reporta','modo_deteccion','estado_novedad','lugar_operacion','subproceso','empleado_atiende_novedad','solucion_novedad'
                        ];

						if(isset(json_decode(base64_decode($_POST['parametros_busqueda']))->id_estado)){
							if (in_array("Gestionadas", json_decode(base64_decode($_POST['parametros_busqueda']))->id_estado, true)) {
								$array_campos_data[] = 'ids_ordenes_trabajo';
							}
						}
                    }

                    $array_empleados = [];
                    foreach ($Revision as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_empleados[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO REVISIONES CREADAS';
                    $models = [
                        'LISTA REVISIONES' => $array_empleados,
                    ];

                    $columns = [
                        'LISTA REVISIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ANIOS', 'AÑOS', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('CODIGO ACTIVO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('REVISION', 'REVISIÓN', $titulo);
                        $titulo = str_replace('OPERACION', 'OPERACIÓN', $titulo);

                        $array_headers['LISTA REVISIONES'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'valvarctrlultimarevision':
					$cond = null;
					
					$array_campos_data = [
						'codigo_variable_control','codigo_activo','valor_variable','fecha_lectura'
					];
					
                    $Revision = (new AlistamientoSearch)->QueryUltimosValoresVariableControlActivo($cond, $_POST['tipo']);

                    $array_data = [];    
                    foreach ($Revision as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_data[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO ULTIMOS VALORES VARIABLE CONTROL ACTIVOS';
                    $models = [
                        'LISTA VALORES VARCTRL' => $array_data,
                    ];

                    $columns = [
                        'LISTA VALORES VARCTRL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $array_headers['LISTA VALORES VARCTRL'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'novedades':
                    $Revision = (new AlistamientoSearch)->QueryAlistamiento(null, 'manto');
                    $array_campos_data = [
                        'nro_revision','fecha_creacion','fecha_reporte','hora_reporte','codigo_activo','placa','variable_control','valor_variable','novedad','observaciones','empleado_reporta','modo_deteccion','lugar_operacion'
                    ];
                    $array_novedades = [];    
                    foreach ($Revision as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_novedades[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTA REPORTE NOVEDADES';
                    $models = [
                        'LISTA REPORTE NOVEDADES' => $array_novedades,
                    ];

                    $columns = [
                        'LISTA REPORTE NOVEDADES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ANIOS', 'AÑOS', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('REVISION', 'REVISIÓN', $titulo);
                        $titulo = str_replace('CREACION', 'CREACIÓN', $titulo);
                        $titulo = str_replace('DETECCION', 'DETECCIÓN', $titulo);
                        $titulo = str_replace('OPERACION', 'OPERACIÓN', $titulo);

                        $array_headers['LISTA REPORTE NOVEDADES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                // case 'novedadesdescartadas':
					// $params = [];
					// $params['fecha_inicio'] = json_decode(base64_decode($_POST['parametros_busqueda']), true)['fecha_inicio'];
					// $params['fecha_final'] = json_decode(base64_decode($_POST['parametros_busqueda']), true)['fecha_final'];

                    // $Revision = (new AlistamientoSearch)->QueryAlistamiento(null, 'descartadas', null, $_POST['id_area'], $params);
                    // $array_campos_data = [
                        // 'nro_revision','nro_novedad','fecha_reporte','codigo_activo','placa','variable_control','valor_variable','combustible','novedad','observaciones','motivo_descarte','notas_descarte','usuario_descarta','empleado_reporta','modo_deteccion','lugar_operacion'
                    // ];
                    // $array_novedades = [];    
                    // foreach ($Revision as $key => $value) {
                        // foreach ($value as $key1 => $value1) {
                            // if(in_array($key1, $array_campos_data)) {
                                // $array_novedades[$key][$key1] = $value1;
                            // }
                        // }
                    // }

                    // $fileName = date('Y-m-d H:i:s').'- LISTA REVISIONES DESCARTADAS';
                    // $models = [
                        // 'LISTA NOVEDADES DESCARTADAS' => $array_novedades,
                    // ];

                    // $columns = [
                        // 'LISTA NOVEDADES DESCARTADAS' => $array_campos_data,
                    // ];

                    // foreach ($array_campos_data as $key => $value) {
                        // $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        // $titulo = str_replace('ANIOS', 'AÑOS', $titulo);
                        // $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        // $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        // $array_headers['LISTA NOVEDADES DESCARTADAS'][$value] = $titulo;
                    // }

                    // $headers = $array_headers;
                    // break;
                // case 'todasnovedades':
                    // $Revision = (new AlistamientoSearch)->QueryAlistamientoAll($_POST['id_area']);
                    // $array_campos_data = [
                        // 'nro_revision','nro_novedad','fecha_reporte','codigo_activo','placa','variable_control','valor_variable','combustible','novedad','observaciones','motivo_descarte','notas_descarte','usuario_descarta','empleado_reporta','modo_deteccion','lugar_operacion','ids_ordenes_trabajo','estado_reporte'
                    // ];
                    // $array_novedades = [];    
                    // foreach ($Revision as $key => $value) {
                        // foreach ($value as $key1 => $value1) {
                            // if(in_array($key1, $array_campos_data)) {
                                // $array_novedades[$key][$key1] = $value1;
                            // }
                        // }
                    // }

                    // $fileName = date('Y-m-d H:i:s').'- LISTA REVISIONES';
                    // $models = [
                        // 'LISTA NOVEDADES' => $array_novedades,
                    // ];

                    // $columns = [
                        // 'LISTA NOVEDADES' => $array_campos_data,
                    // ];

                    // foreach ($array_campos_data as $key => $value) {
                        // $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        // $titulo = str_replace('ANIOS', 'AÑOS', $titulo);
                        // $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        // $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        // $array_headers['LISTA NOVEDADES'][$value] = $titulo;
                    // }
 
                    // $headers = $array_headers;
                    // break;
                case 'accidentes':
                    $respuesta = (new AccidentesIncidentes)->lista_InciAcci('registrosIA', '');

                    $array_campos_data = [
                        'nro_reporte','fecha_reporte','lugar','tipo_reporte','descripcion','identificacion_agente','nombre_agente',
                        'informe_agente','ambulancia','costo',
						'placa','codigo','nro_identificacion','empleado','causa',
                        'placa_tercero','marca_tercero','nombre_aseguradora','testigo','testigo_telefono','testigo_direccion'
                    ];

                    $array_registro = [];    
                    foreach ($respuesta as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registro[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- LISTADO INCIDENTES ACCIDENTES';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('NRO IDENTIFICACION', 'NRO IDENTIFICACIÓN EMPLEADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'caracterizacion_accidentes':
					$cond = '1=1';
					if($_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['AccidentesIncidentesSearch']){
						foreach($_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['AccidentesIncidentesSearch'] AS $key => $values){
							if($values){
								$cond.=" AND $key = '$values'";
							}
						}
					}

					if($_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['busqueda_avanzada']){
						$params = $_SESSION['param_busqueda_registroincacc_'.Yii::$app->user->identity->id_usuario]['busqueda_avanzada'];

						foreach($params AS $key => $value){
							if($key == 'id_estado_evento' && $value == 3){
								$cond.=" AND $key like '%'";
							}else{
								// digito fecha de inicio y fecha fin
								if($key == 'fecha_inicio' && $value && $params['fecha_inicio'] && $params['fecha_final']){
									$cond.=" AND CAST(fecha_reporte AS date) BETWEEN '$value' AND '".$params['fecha_final']."'";
								}else{
									// digito fecha de inicio y fecha fin no tomar en cuenta nuevamente por que ya se tomo en la fecha de inicio 
									if(!($params['fecha_inicio'] && $params['fecha_final'])){
										if($key == 'fecha_inicio' || $key == 'fecha_final'){
											$key = 'CAST(fecha_reporte AS date)';
										}

										$cond.=" AND $key = '$value'";
									}
								}
							}
						}
					}

					$data = (new \yii\db\Query())
						->select('*')
						->from('registros_accidentes_incidentes')
						->where($cond)
					->all();
                    $array_data = [];$array_campos_data = [];
                    foreach ($data AS $key => $values) {
						foreach ($values AS $key1 => $value) {
							if($key == 0){
								$array_campos_data[] = $key1;
							}
							$array_data[$key][$key1] = $value;
						}
					}

                    $fileName = date('Y-m-d H:i:s').'- REGISTROS ACCIDENTES-INCIDENTES';
                    $models = [
                        'REGISTROS ACCIDENTES-INCIDENTES' => $array_data,
                    ];

                    $columns = [
                        'REGISTROS ACCIDENTES-INCIDENTES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $array_headers['REGISTROS ACCIDENTES-INCIDENTES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'proveedores':
                    $Marcas = Proveedor::find()
                        ->andWhere(['proveedor.id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all();

					$array = ['0' => 'NO', '1' => 'Si'];
                    $array_campos_data = [
                        'id_tributaria','codigo','descripcion','observacion','celular',
                        'telefono','fax','apartado_postal','direccion','correo_electronico',
                        'id_contacto','productos_servicios', 'id_ciudad', 'is_cliente', 'activate'
                    ];
                    $array_ciudades = [];    
                    foreach ($Marcas as $key => $value) {
                        $id_ciudad = '';
                        foreach ($value as $key1 => $value1) {
                            if($key1 == 'id_ciudad') $id_ciudad = $value1;

                            if(in_array($key1, $array_campos_data)) {
								if($key1 == 'activate')
									$value1 = Yii::$app->params['estado_registro'][$value1];							

								if($key1 == 'is_cliente')
									$value1 = $array[$value1];	

                                $array_ciudades[$key][$key1] = $value1;
                            }
                        }
                        $Ciudad = Ciudad::find()
                            ->select('ciudad.nombre')
                            ->andWhere(['ciudad.id_ciudad' => $id_ciudad])
                            ->One();

                        $array_ciudades[$key]['id_ciudad'] = $Ciudad['nombre'];
                    }
                    $fileName = date('Y-m-d H:i:s').'- DATOS PROVEEDORES';
                    $models = [
                        'DATOS PROVEEDORES' => $array_ciudades,
                    ];

                    $columns = [
                        'DATOS PROVEEDORES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ID TRIBUTARIA', 'IDENTIFICACIÓN (NIT)', $titulo);
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('PRODUCTOS SERVICIOS', 'PRODUCTOS O SERVICIOS', $titulo);
                        $titulo = str_replace('ID CONTACTO', 'CONTACTO', $titulo);
                        $titulo = str_replace('ID CIUDAD', 'CIUDAD', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);
                        $titulo = str_replace('OBSERVACION', 'OBSERVACIÓN', $titulo);
                        $titulo = str_replace('TELEFONO', 'TELÉFONO', $titulo);
                        $titulo = str_replace('ELECTRONICO', 'ELECTRÓNICO', $titulo);
                        $titulo = str_replace('DIRECCION', 'DIRECCIÓN', $titulo);

                        $array_headers['DATOS PROVEEDORES'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'marca':
                    $Marcas = Marca::find()
                        ->andWhere(['marca.id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
								if($key1 == 'activate')
									$value1 = Yii::$app->params['estado_registro'][$value1];							

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MARCAS';
                    $models = [
                        'DATOS MARCAS' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS MARCAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MARCAS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'agrupacionkit':
                    $Marcas = AgrupacionKit::find()
                        ->andWhere(['agrupacion_kit.id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];                            

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS AGRUPACIÓN KIT';
                    $models = [
                        'DATOS AGRUPACIÓN KIT' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS AGRUPACIÓN KIT' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS AGRUPACIÓN KIT'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'partes':
                    $lista = explode('||', trim($_POST['campos'],'||'));
                    $array_campos = [];
                    foreach ($lista as $key => $value) {
                        $array_campos[$value] = Yii::$app->params['array_campos_parte'][$value];
                    }

                    $array_partes = (new Consultas)->ConsultaGeneralPartes($_POST['id_parte_busc'], $array_campos);

                    $array_campos_data = [];
                    foreach ($array_campos as $key => $value) {
                        if (strpos($value['campo'], ' AS ') !== false)
                            $value = explode(' AS ', $value['campo'])[1];
                        else
                            $value = $value['campo'];

                        $array_campos_data[] = $value;
                    }

                    $array_headers = [];
                    foreach ($array_campos as $key => $value) {

                        if (strpos($value['campo'], ' AS ') !== false)
                            $value = explode(' AS ', $value['campo'])[1];
                        else
                            $value = $value['campo'];

                       $array_headers['DATOS PARTES'][$value] = $key;
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PARTES';
                    $models = [
                        'DATOS PARTES' => $array_partes,
                    ];

                    $columns = [
                        'DATOS PARTES' => $array_campos_data,
                    ];

                    $headers = $array_headers;

                    // echo '<pre>models';print_r($models);
                    // echo '<pre>columns';print_r($columns);
                    // echo '<pre>headers';print_r($headers);die;

                    break;  
                case 'grupoinventario':
                    $Marcas = GrupoInventario::find()
                        ->Where('grupo_inventario_padre_id is null')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS GRUPO INVENTARIO';
                    $models = [
                        'DATOS GRUPO INVENTARIO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS GRUPO INVENTARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS GRUPO INVENTARIO'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
                case 'subgrupoinventario':
                    $Marcas = GrupoInventario::find()
                        ->Where('grupo_inventario_padre_id is not null')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre', 'grupo_inventario_padre_id', 'activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate'){
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                }
                                if($key1 == 'grupo_inventario_padre_id'){
                                    $model = GrupoInventario::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SUBGRUPO INVENTARIO';
                    $models = [
                        'DATOS SUBGRUPO INVENTARIO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS SUBGRUPO INVENTARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('GRUPO INVENTARIO PADRE ID', 'GRUPO INVENTARIO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS SUBGRUPO INVENTARIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipoembalaje':
                    $Marcas = TipoEmbalaje::find()
                        // ->Where('grupo_inventario_padre_id is not null')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO EMBALAJE';
                    $models = [
                        'DATOS TIPO EMBALAJE' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS TIPO EMBALAJE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO EMBALAJE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'disposicionfinal':
                    $Marcas = DisposicionFinal::find()
                        // ->Where('grupo_inventario_padre_id is not null')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS DISPOSICIÓN FINAl';
                    $models = [
                        'DATOS DISPOSICION FINAL' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS DISPOSICION FINAL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS DISPOSICION FINAL'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'requisitoalmacenamie':
                    $Marcas = RequisitoAlmacenamiento::find()
                        // ->Where('grupo_inventario_padre_id is not null')
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS REQUISITOS ALMACENAMIENTO';
                    $models = [
                        'DATOS REQUISITO ALMACENAMIENTO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS REQUISITO ALMACENAMIENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS REQUISITO ALMACENAMIENTO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'seriales':
                    $Seriales = Seriales::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_seriales = [];    
                    foreach ($Seriales as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_seriales[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SERIALES';
                    $models = [
                        'DATOS LUGAR SERIALES' => $array_seriales,
                    ];

                    $columns = [
                        'DATOS LUGAR SERIALES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS SERIALES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'materialfabricacion':
                    $Marcas = MaterialFabricacion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MATERIAL FABRICACIÓN';
                    $models = [
                        'DATOS MATERIAL FABRICACION' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS MATERIAL FABRICACION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MATERIAL FABRICACION'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'calidadrepuesto':
                    $Marcas = CalidadRepuesto::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CALIDAD REPUESTO';
                    $models = [
                        'DATOS CALIDAD REPUESTO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS CALIDAD REPUESTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CALIDAD REPUESTO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipofabricacion':
                    $Marcas = TipoFabricacion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = strtoupper(Yii::$app->params['estado_registro'][$value1]);

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO FABRICACIÓN';
                    $models = [
                        'DATOS TIPO FABRICACION' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS TIPO FABRICACION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO FABRICACION'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'variablecontrol':
                    $Marcas = VariableControl::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','id_sistema_medida','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'id_sistema_medida'){
                                    $model = SistemaMedida::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }


                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS VARIABLE CONTROL';
                    $models = [
                        'DATOS VARIABLE CONTROL' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS VARIABLE CONTROL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID SISTEMA MEDIDA', 'UNIDAD MEDIDA', $titulo);

                        $array_headers['DATOS VARIABLE CONTROL'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'intervalovolumen':
                    $Marcas = IntervaloVolumen::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS INTERVALO VOLUMEN';
                    $models = [
                        'DATOS INTERVALO VOLUMEN' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS INTERVALO VOLUMEN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS INTERVALO VOLUMEN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'intervalopeso':
                    $Marcas = IntervaloPeso::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS INTERVALO PESO';
                    $models = [
                        'DATOS INTERVALO PESO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS INTERVALO PESO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS INTERVALO PESO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'sistemamedida':
                    $Marcas = SistemaMedida::find()
                        ->andWhere(['tipo' => 'S'])
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'-DATOS SISTEMA MEDIDA';
                    $models = [
                        'DATOS SISTEMA MEDIDA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS SISTEMA MEDIDA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS SISTEMA MEDIDA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'grupomedida':
                    $Marcas = SistemaMedida::find()
                        ->andWhere(['tipo' => 'G'])
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','sistema_medida_padre_id','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'sistema_medida_padre_id'){
                                    $model = SistemaMedida::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS GRUPO MEDIDA';
                    $models = [
                        'DATOS GRUPO MEDIDA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS GRUPO MEDIDA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('SISTEMA MEDIDA PADRE ID', 'SISTEMA MEDIDA', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS GRUPO MEDIDA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'unidadmedida':
                    $Marcas = SistemaMedida::find()
                        ->andWhere(['tipo' => 'U'])
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','sistema_medida_padre_id','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'sistema_medida_padre_id'){
                                    $model = SistemaMedida::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS UNIDAD MEDIDA';
                    $models = [
                        'DATOS GRUPO UNIDAD' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS GRUPO UNIDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('SISTEMA MEDIDA PADRE ID', 'GRUPO MEDIDA', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS GRUPO UNIDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'parteatributo':
                    $Marcas = ParteAtributo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'nombre','tipo','texto_ayuda','proceso','activate', 'orden'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'tipo')
                                    $value1 = Yii::$app->params['tipo_campo_atributo'][$value1];

                                if($key1 == 'proceso')
                                    $value1 = Yii::$app->params['proceso_in_parte'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ATRIBUTOS PARTE';
                    $models = [
                        'DATOS ATRIBUTOS PARTE' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS ATRIBUTOS PARTE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('PROCESO', 'ETAPA', $titulo);

                        $array_headers['DATOS ATRIBUTOS PARTE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'documentoexterno':
                    $Marcas = DocumentoExterno::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','id_tipo_documento_sig','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'id_tipo_documento_sig'){
                                    $model = TipoDocumentoSig::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }


                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS DOCUMENTOS EXTERNOS';
                    $models = [
                        'DATOS DOCUMENTOS EXTERNOS' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS DOCUMENTOS EXTERNOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('ID TIPO DOCUMENTO SIG', 'TIPO DOCUMENTO SIG', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS DOCUMENTOS EXTERNOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'modelo':
                    $Marcas = Modelo::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MODELO';
                    $models = [
                        'DATOS MODELO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS MODELO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MODELO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipoactivo':
                    $Marcas = TipoActivo::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','clasificacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO ACTIVO';
                    $models = [
                        'DATOS TIPO DE USO ACTIVO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS TIPO DE USO ACTIVO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('CLASIFICACION', 'CLASIFICACIÓN', $titulo);

                        $array_headers['DATOS TIPO DE USO ACTIVO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'activoatributo':
                    $Marcas = ActivoAtributo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'nombre','tipo','texto_ayuda','proceso', 'orden','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'tipo')
                                    $value1 = Yii::$app->params['tipo_campo_atributo'][$value1];

                                if($key1 == 'proceso')
                                    $value1 = Yii::$app->params['proceso_in_parte'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ATRIBUTOS ACTIVO';
                    $models = [
                        'DATOS ATRIBUTOS ACTIVO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS ATRIBUTOS ACTIVO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('PROCESO', 'ETAPA', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ATRIBUTOS ACTIVO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'criticidad':
                    $Marcas = Criticidad::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CRITICIDAD';
                    $models = [
                        'DATOS CRITICIDAD' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS CRITICIDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CRITICIDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tiposervicio':
                    $Marcas = TipoServicio::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO SERVICIO';
                    $models = [
                        'DATOS TIPO SERVICIO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS TIPO SERVICIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO SERVICIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'claseactivo':
                    $Marcas = ClaseActivo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CLASE PARTE';
                    $models = [
                        'DATOS CLASE PARTE' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS CLASE PARTE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CLASE PARTE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'activos':
                    $lista = explode('||', trim($_POST['campos'],'||'));
                    $array_campos = [];
                    foreach ($lista as $key => $value) {
                        $array_campos[$value] = Yii::$app->params['array_campos_activo'][$value];
                    }

                    $array_activos = (new Consultas)->ConsultaGeneralActivos($_POST['id_activo_busc'], $array_campos);
                    $array_campos_data = [];
                    foreach ($array_campos as $key => $value) {
                        if (strpos($value['campo'], ' AS ') !== false)
                            $value = explode(' AS ', $value['campo'])[1];
                        else
                            $value = $value['campo'];

                        $array_campos_data[] = $value;
                    }

                    $array_headers = [];
                    foreach ($array_campos as $key => $value) {
                        if (strpos($value['campo'], ' AS ') !== false)
                            $value = explode(' AS ', $value['campo'])[1];
                        else
                            $value = $value['campo'];

                       $array_headers['DATOS ACTIVOS'][$value] = $key;
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ACTIVOS';
                    $models = [
                        'DATOS ACTIVOS' => $array_activos,
                    ];

                    $columns = [
                        'DATOS ACTIVOS' => $array_campos_data,
                    ];

                    $headers = $array_headers;


                    // echo '<pre>models';print_r($models);
                    // echo '<pre>columns';print_r($columns);
                    // echo '<pre>headers';print_r($headers);die;

                    break;
                case 'asociacionempleadosactivos':
                    $empleadoActivo = EmpleadoActivo::find()
                        ->andWhere(['activate' => 1, 'actividad' => 3])
                    ->all(); 

                    $array_campos_data = [
                        'id_empleado','nro_identificación','nombre_empleado','id_activo','código_activo','placa_activo','nombre_activo'
                    ];
                    $array_data = [];    
                    foreach ($empleadoActivo as $key => $value) {
						// echo "<pre>value : ";print_r($value);
                        foreach ($value as $key1 => $value1) {
							// echo "<pre>key1 : ";print_r($key1);
                            if(in_array($key1, $array_campos_data)) {
								$array_data[$key][$key1] = strtoupper($value1);

                                if($key1 == 'id_empleado'){
									$array_data[$key]['nro_identificación'] = TRIM($value->empleado->nro_identificacion);
									$array_data[$key]['nombre_empleado'] = strtoupper(TRIM($value->empleado->nombre).' '.TRIM($value->empleado->apellido));
								}

                                if($key1 == 'id_activo'){
									$activo = Activo::findOne([$value1]);
									$array_data[$key]['código_activo'] = TRIM($activo->codigo);
									$array_data[$key]['placa_activo'] = TRIM($activo->placa);
									$array_data[$key]['nombre_activo'] = strtoupper(TRIM($activo->nombre));
								}
								
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ASOC. EMPLEADOS ACTIVO';
                    $models = [
                        'DATOS ASOC. EMPLEADOS ACTIVO' => $array_data,
                    ];

                    $columns = [
                        'DATOS ASOC. EMPLEADOS ACTIVO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ASOC. EMPLEADOS ACTIVO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'Prioridad':
                    $Marcas = Prioridad::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PRIORIDAD';
                    $models = [
                        'DATOS PRIORIDAD' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS PRIORIDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS PRIORIDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'Sintoma':
                    $Marcas = Sintoma::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','proceso','uso','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'uso')
                                    $value1 = Yii::$app->params['uso_sintoma'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
						$string_areas = '';
						foreach($value->sintomaAreas AS $areas){
							if($areas->activate == 1){
								$string_areas.= $areas->area->nombre.', ';
							}
						}

						$array_marcas[$key]['proceso'] = TRIM($string_areas, ', ');
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SÍNTOMA';
                    $models = [
                        'DATOS SINTOMA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS SINTOMA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS SINTOMA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'causabasica':
                    $Marcas = CausaBasica::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CAUSA BÁSICA';
                    $models = [
                        'DATOS CAUSA BASICA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS CAUSA BASICA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CAUSA BASICA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'zonamaquina':
                    $Marcas = ZonaMaquina::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ZONA MÁQUINA';
                    $models = [
                        'DATOS ZONA MAQUINA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS ZONA MAQUINA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ZONA MAQUINA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'frecuencia':
                    $Marcas = Frecuencia::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','id_sistema_medida','valor','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'id_sistema_medida'){
                                    $model = SistemaMedida::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }					

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS FRECUENCIA';
                    $models = [
                        'DATOS FRECUENCIA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS FRECUENCIA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);                        
                        $titulo = str_replace('ID SISTEMA MEDIDA', 'UNIDAD MEDIDA', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS FRECUENCIA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'herramienta':
                    $Marcas = Herramienta::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'tipo'){
                                    if($value1 == 2)
										$value1 = 'METROLOGIA';
									else
										$value1 = 'TRABAJO';
                                }					

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS HERRAMIENTA';
                    $models = [
                        'DATOS HERRAMIENTA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS HERRAMIENTA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS HERRAMIENTA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'permisotrabajo':
                    $Marcas = PermisoTrabajo::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PERMISO TRABAJO';
                    $models = [
                        'DATOS PERMISOTRABAJO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS PERMISOTRABAJO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS PERMISOTRABAJO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;				
                case 'oficio':
                    $Marcas = Oficio::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS OFICIO';
                    $models = [
                        'DATOS OFICIO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS OFICIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS OFICIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'cargo':
                    $Marcas = Cargo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 
						
                    $array_campos_data = [
                        'codigo','nombre','id_area','responsable_ejecucion','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'responsable_ejecucion')
                                    $value1 = $value1 == 0?'NO':'SI';								

                                if($key1 == 'id_area'){
                                    $model = Area::findOne($value1);
                                    $value1 = $model['attributes']['nombre'];
                                }

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CARGO';
                    $models = [
                        'DATOS CARGO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS CARGO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID AREA','ÁREA', $titulo);
                        $titulo = str_replace('EJECUCION','EJECUCIÓN', $titulo);

                        $array_headers['DATOS CARGO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'nivelcargo':
                    $Marcas = NivelCargo::find()
                        ->andWhere(['activate' => 1])
                    ->all(); 
						
                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS NIVEL CARGO';
                    $models = [
                        'DATOS NIVEL CARGO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS NIVEL CARGO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS NIVEL CARGO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipopolitica':
                    $Marcas = TipoPolitica::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate','id_politica'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

								if($key1 == 'id_politica')
									$array_marcas[$key]['id_politica'] = strtoupper($value->politica->nombre);

								if($key1 !== 'id_politica')
									$array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO POLITICA';
                    $models = [
                        'DATOS TIPO POLITICA' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS TIPO POLITICA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('ID POLITICA', 'POLÍTICA', $titulo);

                        $array_headers['DATOS TIPO POLITICA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'accion':
                    $Accion = accion::find()
						->leftJoin('accion_area', 'accion_area.id_accion = accion.id_accion AND accion_area.activate = 1')
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
						->orderBy('accion.nombre')
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','proceso','activate'
                    ];
                    $array_accion = [];$indice = 0;
                    foreach ($Accion as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_accion[$indice][$key1] = $value1;
                            }
                        }

						$array_accion_aux = $array_accion[$indice];
						foreach ($value->accionAreas as $key2 => $value2) {
							if($value2->id_accion == $value->id_accion){
								if($value2->activate == 1){
									$array_accion[$indice] = $array_accion_aux;
									$array_accion[$indice]['proceso'] = $value2->area->nombre;
									$indice++;
								}
							}
						}

						$indice++;
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ACCIÓN';
                    $models = [
                        'DATOS ACCION' => $array_accion,
                    ];

                    $columns = [
                        'DATOS ACCION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ACCION'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'mododeteccion':
                    $array = [];
                    foreach(Yii::$app->params['uso_modo_deteccion'] AS $key => $value){
                        $array[$value] = $key;
                    }

                    $Accion = ModoDeteccion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','proceso','uso','ponderacion','activate'
                    ];
                    $array_accion = [];
                    foreach ($Accion as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'uso')
                                    $value1 = $array[$value1];

                                $array_accion[$key][$key1] = $value1;
                            }
                        }
						$string_areas = '';
						foreach($value->modoDeteccionAreas AS $areas){
							if($areas->activate == 1){
								$string_areas.= $areas->area->nombre.', ';
							}
						}

						$array_accion[$key]['proceso'] = TRIM($string_areas, ', ');
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS MODO DETECCIÓN';
                    $models = [
                        'DATOS MODO DETECCIÓN' => $array_accion,
                    ];

                    $columns = [
                        'DATOS MODO DETECCIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS MODO DETECCIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'causaparadatarea':
                    $Accion = CausaParadaTarea::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all();

                    $array_campos_data = [
                        'codigo','nombre','uso','activate'
                    ];
                    $array_accion = [];
                    foreach ($Accion as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'uso')
                                    $value1 = Yii::$app->params['uso_causaparadatarea'][$value1];

                                $array_accion[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CAUSA PARADA TAREA';
                    $models = [
                        'DATOS CAUSA PARADA TAREA' => $array_accion,
                    ];

                    $columns = [
                        'DATOS CAUSA PARADA TAREA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CAUSA PARADA TAREA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'tareas':
                    $Tareas = TareaTeorica::find()
                        // ->andWhere(['=', 'activate', 1])
                        // ->andWhere(['=', 'id_tarea_teorica', 2257])
						// ->limit(1000)
                    ->all();


                    $array_campos_data = [
                        'id_tarea','tarea','padre',/*'politica_manto',*/'tiempo_ejecucion','tiempo_desplazamiento','tipo_tarea','ejecucion',
						'nivel_administrativo','responsabilidad/autoridad','agrupacion_tarea','clasificacion','ejecuciones_tarea','politica_matenimiento','tipo_politica',
						'frecuencia','ejecuciones','sintomas','causainmediata','causabasica','zonamaquina','permisotrabajo','monitoreo condicion',
						'tarea_padre','cargos','herramientas','id_parte','nombre','referencia_inteligente','marca','extension','modelo','claseActivo','cantidad','estado','taxonomia'
					];
					
                    $array_data = [];
                    foreach ($Tareas as $key => $value) {
						if($value->tareaTeoricaNivelAdmins){
							foreach($value->tareaTeoricaNivelAdmins AS $na => $data){
								if($data->activate == 1){
									$nivel_administrativo = trim($data->nivelAdministrativo->nombre);
								}
							}
						}

						if($value->responsabilidadAutoridadTareaTeoricas){
							foreach($value->responsabilidadAutoridadTareaTeoricas AS $na => $data){
								if($data->activate == 1){
									$responsabilidad_autoridad = trim($data->responsabilidadAutoridad->nombre);
								}
							}
						}

						$array_agrupacion_tareas = [];
						if($value->agrupacion_tarea){
							$AgrupadorTareas = AgrupadorTareas::find()
								->select('nombre')
								->andwhere(['IN','id_agrupador_tareas',explode(',', $value->agrupacion_tarea)])
							->all();
							foreach ($AgrupadorTareas as $keyAgTar => $valueAgTar) {
								// echo "<pre>";print_r($value->nombre);
								$array_agrupacion_tareas[] = trim($valueAgTar->nombre);
							}
						}

						$array_cargos = [];
						if($value->tareaTeoricaCargos){
							foreach($value->tareaTeoricaCargos AS $na => $data){
								if($data->activate == 1){
									$array_cargos[] = trim($data->cargo->nombre);
								}
							}
						}

						$array_herramientas = [];
						if($value->herramientaTareaTeoricas){
							foreach($value->herramientaTareaTeoricas AS $na => $data){
								if($data->activate == 1){
									$array_herramientas[] = trim($data->herramienta->nombre);
								}
							}
						}

						if($value->tareaPoliticas[0]->tareaPoliticaFrecuencias){
							foreach($value->tareaPoliticas[0]->tareaPoliticaFrecuencias AS $na => $data){
								if($data->activate == 1){
									$frecuencia = trim($data->frecuencia->nombre.'('.$data->frecuencia->valor.')');
								}
							}
						}

						$array_sintomas = [];
						if($value->tareaPoliticas[0]->sintomaTareaPoliticas){
							foreach($value->tareaPoliticas[0]->sintomaTareaPoliticas AS $na => $data){
								if($data->activate == 1){
									$array_sintomas[] = trim($data->sintoma->nombre);
								}
							}
						}

						$array_causainmediata = [];
						if($value->tareaPoliticas[0]->causaInmediataTareaPoliticas){
							foreach($value->tareaPoliticas[0]->causaInmediataTareaPoliticas AS $na => $data){
								if($data->activate == 1){
									$array_causainmediata[] = trim($data->causaInmediata->nombre);
								}
							}
						}

						$array_causabasica = [];
						if($value->tareaPoliticas[0]->causaBasicaTareaPoliticas){
							foreach($value->tareaPoliticas[0]->causaBasicaTareaPoliticas AS $na => $data){
								if($data->activate == 1){
									$array_causabasica[] = trim($data->causaBasica->nombre);
								}
							}
						}

						$array_zonamaquina = [];
						if($value->tareaPoliticas[0]->zonaMaquinaTareaPoliticas){
							foreach($value->tareaPoliticas[0]->zonaMaquinaTareaPoliticas AS $na => $data){
								if($data->activate == 1){
									$array_zonamaquina[] = trim($data->zonaMaquina->nombre);
								}
							}
						}

						$array_permisotrabajo = [];
						if($value->tareaPoliticas[0]->permisoTrabajoTareaPoliticas){
							foreach($value->tareaPoliticas[0]->permisoTrabajoTareaPoliticas AS $na => $data){
								if($data->activate == 1){
									$array_permisotrabajo[] = trim($data->permisoTrabajo->nombre);
								}
							}
						}

						$array_monitoreo = [];
						if($value->tareaPoliticas[0]->tareaPoliticaMonitoreoCondicions){
							foreach($value->tareaPoliticas[0]->tareaPoliticaMonitoreoCondicions AS $na => $data){
								if($data->activate == 1){
									$array_monitoreo[] = trim($data->monitoreoCondicion->nombre);
								}
							}
						}

						$array_partes = [];
						$ParteTareaTeorica = ParteTareaTeorica::find()
							->where("id_tarea_teorica=:id_tarea_teorica AND activate=:activate", [':id_tarea_teorica' => $value->id_tarea_teorica, 'activate' => 1])
						->All();
						foreach($ParteTareaTeorica AS $key => $data){
							$ParteMarca = ParteMarca::findOne($data->id_parte_marca);
							$array_partes[$data->id_parte_marca] = [
								'id_parte' => $data->id_parte,
								'nombre' => $data->parte->nombre,
								'referencia_inteligente' => $data->parte->referencia_inteligente,
								'marca' => $ParteMarca->marca->nombre,
								'extension' => $ParteMarca->referencia_alterna,
								'modelo' => $ParteMarca->modelo->nombre,
								'claseActivo' => $ParteMarca->claseActivo->nombre,
								'cantidad' => $data->cantidad,
							];
						}

						$array_data[$value->id_tarea_teorica] = [
							'id_tarea' => $value->id_tarea_teorica,
							'tarea' => strtoupper(trim($value->accion->nombre).' '.trim($value->parte->nombre)),
							'padre' => trim($value->nodo_padre),
							// 'politica_manto' => $value->parte->id_politica_mantenimiento,
							'tiempo_ejecucion' => $value->tiempo_ejecucion,
							'tiempo_desplazamiento' => $value->tiempo_desplazamiento,
							'tipo_tarea' => trim($value->tipoTarea->nombre),
							'ejecucion' => trim($value->ejecucion->nombre),
							'nivel_administrativo' => trim($nivel_administrativo),
							'responsabilidad/autoridad' => trim($responsabilidad_autoridad),
							'clasificacion' => trim($value->clasificacion->nombre),
							'agrupacion_tarea' => implode(';', $array_agrupacion_tareas),
							'ejecuciones_tarea' => $value->ejecuciones,
							'politica_matenimiento' => trim($value->tareaPoliticas[0]->politica->nombre),
							'tipo_politica' => trim($value->tareaPoliticas[0]->tipoPolitica->nombre),
							'frecuencia' => $frecuencia,
							'ejecuciones' => $value->tareaPoliticas[0]->ejecuciones,
							'sintomas' => implode(';', $array_sintomas),
							'causainmediata' => implode(';', $array_causainmediata),
							'causabasica' => implode(';', $array_causabasica),
							'zonamaquina' => implode(';', $array_zonamaquina),
							'permisotrabajo' => implode(';', $array_permisotrabajo),
							'monitoreo condicion' => implode(';', $array_monitoreo),
							'tarea_padre' => $value->tareaPoliticas[0]->tarea_politica_padre_id,
							'cargos' => implode(';', $array_cargos),
							'herramientas' => implode(';', $array_herramientas),
							'estado' => Yii::$app->params['estado_registro'][$value->activate],
							'taxonomia' => EstructuraArbol::findOne(['id_estructura_arbol' => $value->id_estructura_arbol , 'id_arbol' => 3])->taxonomia,
							// 'partes' => $array_partes,
						];

						foreach($array_partes as $key => $data){
							$array_data[$value->id_tarea_teorica]['id_parte'] = $data['id_parte'];
							$array_data[$value->id_tarea_teorica]['nombre'] = $data['nombre'];
							$array_data[$value->id_tarea_teorica]['referencia_inteligente'] = $data['referencia_inteligente'];
							$array_data[$value->id_tarea_teorica]['marca'] = $data['marca'];
							$array_data[$value->id_tarea_teorica]['extension'] = $data['extension'];
							$array_data[$value->id_tarea_teorica]['modelo'] = $data['modelo'];
							$array_data[$value->id_tarea_teorica]['claseActivo'] = $data['claseActivo'];
							$array_data[$value->id_tarea_teorica]['cantidad'] = $data['cantidad'];
						}
                    }

                    $array_headers = [];
                    foreach ($array_campos_data as $key => $value) {
                       $array_headers['DATOS TAREAS'][$value] = $value;
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TAREAS';
                    $models = [
                        'DATOS TAREAS' => $array_data,
                    ];

                    $columns = [
                        'DATOS TAREAS' => $array_campos_data,
                    ];

                    $headers = $array_headers;
                    break;
                case 'estadocontrolactivos':
                    $Marcas = EstadoControlActivos::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                        ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','uso','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'uso')
                                    $value1 = Yii::$app->params['uso_sintoma'][$value1];


                                $array_marcas[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'-DATOS ESTADO CONTROL ACTIVOS ';
                    $models = [
                        'DATOS ESTADO CONTROL ACTIVOS' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS ESTADO CONTROL ACTIVOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ESTADO CONTROL ACTIVOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'tareaspendientes':
					$array_campos_data = [
						"act.codigo AS codigo",
						"cla_act.nombre AS clase_activo",
						"CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea",
						"tar.fecha_propuesta AS fecha_propuesta",
						"tar.fecha_inicio AS fecha_inicio",
						"MONTH(tar.fecha_inicio) AS mes",
						"DAY(tar.fecha_inicio) AS dia",
						"DATE_FORMAT(tar.fecha_inicio, '%W', 'es_CO') AS nombre_dia",
						"tar.fecha_fin AS fecha_requerida",
						"pri.nombre AS prioridad",
						"sub.id_subproceso AS subproceso",
						"CONCAT(emp.nombre,' ',emp.apellido) AS responsable",
						"tar.observacion AS observacion",
						"tar_teo.tiempo_ejecucion AS tiempo_caracterizacion",
						"CONCAT(
						  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
						  ,':',
						  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
						) AS tiempo_solicitud",
						"est.nombre AS estado",
						"car.nombre AS cargo",
						"CONCAT(fre.nombre, '(',fre.valor,')') AS frecuencia",
						"tar_teo.agrupacion_tarea AS agrupacion_tarea",
						"tip_pol.nombre AS tipo_politica",
						"(select nombre from politica where id_politica = tar.id_politica) AS politica",
						"par.nombre AS parte",
						'var_con.nombre AS variable_control',
						"pla_tra.valor_variable AS valor_variable",
						"tar.id_alistamiento AS nro_revision",
						"cau_par_tar.nombre AS motivo_causa_parada",
						"tar.id_tarea AS id_tarea_solicitada",
					];

					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						$cad_condicion = '';
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
								}
								// Porque genera error en la consulta
								if($parametro[1] == "'")
									$parametro[1] = $this->limpiarCaracteresEspeciales($parametro[1]);

								$cad_condicion.= " AND ".$parametro[0]." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
							}
						}
						$respuesta = (new Consultas)->tareas_pendientes(null, $cad_condicion);
					}else{
						$respuesta = (new Consultas)->tareas_pendientes();
					}

					// Cargar informacion consultada
					$array_registro = [];
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}
					}				

					// Quitar alias de campos para que coincida con campos consultados
					$array = [];
					foreach ($array_campos_data as $id => $data) {
						$titulo = explode(' AS ', $data);
						$array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					}

					$array_campos_data = $array;

                    $fileName = date('Y-m-d H:i:s').'- TAREAS MANTENIMIENTO PENDIENTES';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
				case 'tareasdescartadas':
					$array_campos_data = [
						"act.codigo AS codigo",
						"cla_act.nombre AS clase_activo",
						"CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea",
						"tar.fecha_propuesta AS fecha_propuesta",
						"tar.fecha_inicio AS fecha_inicio",
						"MONTH(tar.fecha_inicio) AS mes",
						"DAY(tar.fecha_inicio) AS dia",
						"DATE_FORMAT(tar.fecha_inicio, '%W', 'es_CO') AS nombre_dia",
						"tar.fecha_fin AS fecha_requerida",
						"pri.nombre AS prioridad",
						"sub.id_subproceso AS subproceso",
						"CONCAT(emp.nombre,' ',emp.apellido) AS responsable",
						"tar.observacion AS observacion",
						"tar_teo.tiempo_ejecucion AS tiempo_caracterizacion",
						"CONCAT(
						  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
						  ,':',
						  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
						) AS tiempo_solicitud",
						"est.nombre AS estado",
						"car.nombre AS cargo",
						"CONCAT(fre.nombre, '(',fre.valor,')') AS frecuencia",
						"tar_teo.agrupacion_tarea AS agrupacion_tarea",
						"tip_pol.nombre AS tipo_politica",
						"pol.nombre AS politica",
						"par.nombre AS parte",
						'var_con.nombre AS variable_control',
						"pla_tra.valor_variable AS valor_variable",
						"tar.id_alistamiento AS nro_revision",
						"cau_par_tar.nombre AS motivo_causa_parada",
						"tar_est.observacion AS motivo_descarte",
						"usuario_descarte AS usuario_descarte",
						"fecha_descarte AS fecha_descarte",
					];


					$respuesta = (new Consultas)->tareas_descartadas();

					// Cargar informacion consultada
					$array_registro = [];
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}
					}				

					// Quitar alias de campos para que coincida con campos consultados
					$array = [];
					foreach ($array_campos_data as $id => $data) {
						$titulo = explode(' AS ', $data);
						$array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					}

					$array_campos_data = $array;

                    $fileName = date('Y-m-d H:i:s').'- TAREAS MANTENIMIENTO DESCARTADAS';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
				case 'programanogenerado':
					$array_campos_data = [					
						"politica_mantenimiento",
						"tarea",
						"tipo_politica",
						"frecuencia",
						"tiempo_caracterizacion",
						"cargo",
						"agrupacion_tarea",
						"activo",
						"fecha_ejecución",
						"mes",
						"dia",
						"nombre_dia",
						"parte",
						"variable_control",
						"vlr_variable_ejecución",
					];

					$array_registro = [];
					$filtros = explode("&",Yii::$app->request->post('filtros'));
					$fecha_inicio = $filtros[1];
					$fecha_final = $filtros[2];
					$i = 0;

					$controller = Yii::$app->createController('planmanto');
					$controller=$controller[0];
					$lista_variable = $controller->actionVariableactivo($filtros[0]);
					
					foreach(json_decode($lista_variable) AS $id_variable => $variable){
						$data_tarea = (new consultas)->plan_mantenimiento('nogenerado', $filtros[0], $id_variable);
						foreach((array)$data_tarea AS $id_key => $tarea){
							$datosProyeccion = $controller->CronogramaProyeccionPlan($tarea, $fecha_final, $fecha_inicio);
							foreach($datosProyeccion AS $key => $value){
								$array_registro[$i] = [
									'politica_mantenimiento' => $tarea['política_mantenimiento'],
									'parte' => $tarea['parte'],
									'tarea' => $tarea['tarea'],
									'tipo_politica' => $tarea['tipo_politica'],
									'frecuencia' => $tarea['frecuencia'],
									'tiempo_caracterizacion' => $tarea['tiempo_ejecucion'],
									'cargo' => $tarea['cargo'],
									'agrupacion_tarea' => $tarea['agrupacion_tarea'],
									'activo' => $tarea['activo'],
									'fecha_ejecución' => $value['fecha_ejecucion'],
									'mes' => date('m', strtotime($value['fecha_ejecucion'])),
									'dia' => date('d', strtotime($value['fecha_ejecucion'])),
									'nombre_dia' => $objetos->nombreDia(date('w', strtotime($value['fecha_ejecucion']))),
									'variable_control' => $variable,
									'vlr_variable_ejecución' => number_format($value['vlr_actual_var']),
								];
								$i++;
							}
						}
					}
					
                    $fileName = date('Y-m-d H:i:s')."- PROGRAMA MANTENIMIENTO NO GENERADO ENTRE $fecha_inicio y $fecha_final";
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('CARACTERIZACION', 'CARACTERIZACIÓN', $titulo);
                        $titulo = str_replace('AGRUPACION', 'AGRUPACIÓN', $titulo);
                        $titulo = str_replace('DIA', 'DÍA', $titulo);
                        $titulo = str_replace('FECHA EJECUCIÓN', 'FECHA EJECUCIÓN', $titulo);
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
				case 'reportedocumentosempleados':
                    $array_campos_data = [
                        'codigo','nro_identificacion','nombre','clase_documento','descripcion','fecha_vencimiento'
                    ];
                    $array_registros = [];
                    foreach ((new EmpleadoSearch)->reportes() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- REPORTE DOCUMENTOS EMPLEADOS';
                    $models = [
                        'DATOS DOCUMENTOS EMPLEADOS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS DOCUMENTOS EMPLEADOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('NRO IDENTIFICACION', 'IDENTIFICACIÓN', $titulo);
                        $titulo = str_replace('DESCRIPCION', 'DESCRIPCIÓN', $titulo);

                        $array_headers['DATOS DOCUMENTOS EMPLEADOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'reportedocumentosactivos':
                    $array_campos_data = [
                        'codigo','placa','nombre','tipo_activo','clase_documento','fecha_vencimiento'
                    ];
                    $array_registros = [];
                    foreach ((new ActivoSearch)->reportes() as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registros[$key][$key1] = $value1;
                            }
                        }
                    }
                    $fileName = date('Y-m-d H:i:s').'- REPORTE DOCUMENTOS ACTIVOS';
                    $models = [
                        'DATOS DOCUMENTOS ACTIVOS' => $array_registros,
                    ];

                    $columns = [
                        'DATOS DOCUMENTOS ACTIVOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS DOCUMENTOS ACTIVOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'tareassolicitadasactivos':
					$array_campos_data = [
						"tar.id_solicitud_trabajo AS id_solicitud_trabajo",
						"act.codigo AS codigo",
						"par.nombre AS parte",
						"CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea",
						"partmarc.referencia_alterna AS codigo_extension",
						"tar.fecha_propuesta AS fecha_propuesta",
						"tar.fecha_inicio AS fecha_inicio",
						"(ELT(WEEKDAY(tar.fecha_inicio) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')) AS nombre_dia",
						"tar.fecha_fin AS fecha_requerida",
						"EXTRACT(month FROM tar.fecha_inicio) AS mes_fecha_inicio",
						"EXTRACT(day FROM tar.fecha_inicio) AS dia_fecha_inicio",
						"mod_det.nombre AS modo_deteccion",
						"pri.nombre AS prioridad",
						"sub.nombre AS subproceso",
						"zona.nombre AS zona_maquina",
						"cau.nombre AS causa_basica",
						"CONCAT(emp.nombre,' ',emp.apellido) AS responsable",
						"identificacion_empleado AS identificacion_empleado",
						"CONCAT(tec.nombre,' ',tec.apellido) AS empleado",
						// "car.nombre AS cargo",
						"CONCAT(
						  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
						  ,':',
						  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
						) AS tiempo_caracterizacion",
						"tiempo_desplazamiento AS tiempo_desplazamiento",
						"tiempo_planeacion AS tiempo_planeacion",
						"tiempo_cierre AS tiempo_cierre",
						"tar.observacion AS observacion",
						"est.nombre AS estado",
						"CONCAT(fre.nombre, '(',fre.valor,')') AS frecuencia",
						"fre.valor AS frecuencia_caracterizada",
						"tar_teo.agrupacion_tarea AS agrupacion_tarea",
						"tip_pol.nombre AS tipo_politica",
						"pol.nombre AS politica",
						"pla_tra.valor_variable AS valor_variable",
						"alis.nro_revision AS nro_revision",
						"tar.id_alistamiento AS nro_novedad",
						"novedad AS novedad",
						"empleado_reporta_novedad AS empleado_reporta_novedad",
						"observacion_novedad AS observacion_novedad",
						"cau_par_tar.nombre AS motivo_causa_parada",
						"duracion AS duracion",
						"ROUND((tar.duracion_parte/fre.valor) * 100, 1) AS porcentaje_duracion",
						"usuario_creador AS usuario_creador",
						"tar.id_tarea AS id_tarea_solicitada",
						"fecha_solicitud_novedad AS fecha_solicitud_novedad",
						"estado_operatividad",
					];

					if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						array_push($array_campos_data, "Solicitud_infomante AS Solicitud_infomante");
					}

					$params = json_decode(base64_decode($_POST['condicion_bavanzada']), true);
					$cad_condicion = '';
					if(isset($params) && $params){
						foreach($params AS $key => $valor){
							if($key == 'id_solicitud_trabajo')
								$key = 'tar.'.$key;

							if($key == 'fecha_inicio')
								$key = 'tar.'.$key;	

							if($key == 'fecha_final')
								$key = 'tar.'.$key;	

							if($key == 'id_tipo_activo')
								$key = 'act.'.$key;	

							if($key == 'id_activo')
								$key = 'act.'.$key;

							if($key == 'id_politica')
								$key = 'tar_pol.'.$key;

							if($key == 'id_tarea_politica')
								$key = 'tar.'.$key;

							if($key == 'id_estado')
								$key = 'tar_est.'.$key;

							if($key == 'id_empleado')
								$key = 'tar_emp.'.$key;

							if($valor){
								if($key == 'tar.fecha_inicio' || $key == 'tar.fecha_final'){
									if($key == 'tar.fecha_inicio' && $params['fecha_final']){
										$cad_condicion.= "(CAST(tar.fecha_inicio AS date) between '".$params['fecha_inicio']."' AND '".$params['fecha_final']."') AND ";
									}
									if($key == 'tar.fecha_inicio' && !$params['fecha_final']){
										$cad_condicion.= "CAST($key AS date) = '".$valor."' AND ";
									}

									if($key == 'tar.fecha_final' && !$params['fecha_inicio']){
										$cad_condicion.= "CAST($key AS date) = '".$valor."' AND ";
									}
								}else{
									if($key == 'id_estructura_arbol'){
										$ids = (new Consultas)->hijosNodo('TAXONOMIA', $valor);
										$cad_condicion.= "par.$key IN (".$ids['ids'].")";
									} else {
										$cad_condicion.= $key .' = '.$valor.' AND ';
									}
								}
							}
						}
						if($cad_condicion)
							$cad_condicion = ' AND '.TRIM(TRIM($cad_condicion, ''), ' AND');
					}
					// die($cad_condicion);

					if($_POST['activo']){
						$cad_condicion.= ' AND tar.id_activo = '.$_POST['activo'];
					}

					// if($_POST['modo'] == 1 && $_POST['estructura_arbol'] <> 'j1_1'){
					if($_POST['estructura_arbol'] && $_POST['estructura_arbol'] <> 'j1_1'){
						$Tareas = (new Consultas)->lista_tareas_taxonomia_activos($_POST['estructura_arbol']);
						if($Tareas){
							foreach($Tareas AS $data){
								$lista_tarea_teoricas[] = $data['id_tarea_teorica'];
							}
							$cad_condicion.= ' AND tar_teo.id_tarea_teorica IN ('.implode(',', $lista_tarea_teoricas).')';
							// $cad_condicion.= ' AND tar_est.id_estado <> '.Yii::$app->params['estado_cierre'];
						}
					}

					$cad_condicion_filtros = '';
					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
								}
								// Porque genera error en la consulta
								if($parametro[1] == "'")
									$parametro[1] = $this->limpiarCaracteresEspeciales($parametro[1]);

								if(trim($parametro[0]) == 'id_activo')
									$parametro[0] = 'tar.id_activo';

								if(trim($parametro[0]) == 'Solicitud_infomante')
									$parametro[0] = 'sol_tra.id_solicitud_infomante';

								$campo = str_replace(']','',str_replace('TareasSolicitadasActivosSearch[','',$parametro[0]));
								// die($campo);

								foreach($array_campos_data AS $data){
									if(TRIM($campo) == TRIM(explode(' AS ', $data)[1])){
										$campo = explode(' AS ', $data)[0];
									}
								}

								if(trim($campo) == 'fecha_solicitud_novedad')
									$campo = 'CAST(alis.fecha_reporte AS date)';

								if(trim($campo) == 'solicitud_infomante')
									$campo = 'id_solicitud_infomante';

								$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								$cad_condicion_filtros.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
							}
						}
					}


					if($_POST['fecha_inicial'] && $_POST['fecha_final']){
						$cad_condicion.= " AND CAST(tar.fecha_inicio AS date) BETWEEN '".$_POST['fecha_inicial']."' AND '".$_POST['fecha_final']."'";
					}else{
						if($fecha_inicio){
							$cad_condicion.= " AND CAST(tar.fecha_inicio AS date)  >= '".$_POST['fecha_inicial']."'";
						}
						if($fecha_fin){
							$cad_condicion.= " AND CAST(tar.fecha_inicio AS date)  <= '".$_POST['fecha_final']."'";
						}
					}

					// Descartar tareas preventivas sino se da dado el permiso definido
					if(!$_POST['ver_preventivas']){
						$cad_condicion.=' AND tar_pol.id_politica NOT IN (1,2)';
					}
					
					// Descartar cerradas sino se da dado el permiso definido
					if(!$_POST['ver_cerradas']){
						$cad_condicion.=' AND tar_est.id_estado <> '.Yii::$app->params['estado_cierre'];
					}

					$respuesta = (new Consultas)->tareas_pendientes_consulta_admon($cad_condicion, $descarga = 'S');
					
					// Cargar informacion consultada
					$array_registro = [];$max_taxonomia = 1;
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}

						// Agregar dato taxonomia
						for($t=1; $t<$value['nro_taxonomias']; $t++){
							$array_registro[$key]['taxonomia-'.$t] = $value['taxonomia-'.$t];
						}
						$max_taxonomia = $max_taxonomia <= $t ? $t : $max_taxonomia;
					}				

					// Quitar alias de campos para que coincida con campos consultados
					$array = [];
					foreach ($array_campos_data as $id => $data) {
						$titulo = explode(' AS ', $data);
						$array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					}

					$array_campos_data = $array;
					
					
					// Agregar titulos taxonomia
					for($t=1; $t<=$max_taxonomia; $t++){
						array_push($array_campos_data, "taxonomia-$t");
					}

                    $fileName = date('Y-m-d H:i:s').'- TAREAS SOLICITADAS A LOS ACTIVOS';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;

                    break;
				case 'tareasedicionmasiva':
					$descarga = 'S';

					$array_campos_data = [
						"tar.id_solicitud_trabajo AS id_solicitud_trabajo",
						"act.codigo AS codigo",
						"par.nombre AS parte",
						"CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea",
						"tar.fecha_propuesta AS fecha_propuesta",
						"tar.fecha_inicio AS fecha_inicio",
						"(ELT(WEEKDAY(tar.fecha_inicio) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')) AS nombre_dia",
						"tar.fecha_fin AS fecha_requerida",
						"EXTRACT(month FROM tar.fecha_inicio) AS mes_fecha_inicio",
						"EXTRACT(day FROM tar.fecha_inicio) AS dia_fecha_inicio",
						"mod_det.nombre AS modo_deteccion",
						'pri.codigo AS codigo_prioridad',
						// "pri.nombre AS prioridad",
						'sub.codigo AS codigo_subproceso',
						// "sub.nombre AS subproceso",
						// "zona.nombre AS zona_maquina",
						'codigo_zona_maquina AS codigo_zona_maquina',
						// "cau.nombre AS causa_basica",
						'codigo_causa_basica AS codigo_causa_basica',
						'codigo_responsable AS codigo_responsable',
						// "CONCAT(emp.nombre,' ',emp.apellido) AS responsable",
						"identificacion_empleado AS identificacion_empleado",
						'codigo_empleado AS codigo_empleado',
						// "CONCAT(tec.nombre,' ',tec.apellido) AS empleado",
						// "car.nombre AS cargo",
						"CONCAT(
						  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
						  ,':',
						  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
						) AS tiempo_caracterizacion",
						"tiempo_desplazamiento AS tiempo_desplazamiento",
						"tiempo_planeacion AS tiempo_planeacion",
						"tiempo_cierre AS tiempo_cierre",
						"tar.observacion AS observacion",
						'codigo_estado AS codigo_estado',
						// "est.nombre AS estado",
						"CONCAT(fre.nombre, '(',fre.valor,')') AS frecuencia",
						"fre.valor AS frecuencia_caracterizada",
						"tar_teo.agrupacion_tarea AS agrupacion_tarea",
						"tip_pol.nombre AS tipo_politica",
						"pol.nombre AS politica",
						"pla_tra.valor_variable AS valor_variable",
						"alis.nro_revision AS nro_revision",
						"tar.id_alistamiento AS nro_novedad",
						"novedad AS novedad",
						"empleado_reporta_novedad AS empleado_reporta_novedad",
						"observacion_novedad AS observacion_novedad",
						"cau_par_tar.nombre AS motivo_causa_parada",
						"duracion AS duracion",
						"ROUND((tar.duracion_parte/fre.valor) * 100, 1) AS porcentaje_duracion",
						"usuario_creador AS usuario_creador",
						"tar.id_tarea AS id_tarea_solicitada",
						"fecha_solicitud_novedad AS fecha_solicitud_novedad",
						"estado_operatividad",
					];

					if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						array_push($array_campos_data, "Solicitud_infomante AS Solicitud_infomante");
					}

					$params = json_decode(base64_decode($_POST['condicion_bavanzada']), true);
					$cad_condicion = '';
					if(isset($params) && $params){
						foreach($params AS $key => $valor){
							if($key == 'id_solicitud_trabajo')
								$key = 'tar.'.$key;

							if($key == 'fecha_inicio')
								$key = 'tar.'.$key;	

							if($key == 'fecha_final')
								$key = 'tar.'.$key;	

							if($key == 'id_tipo_activo')
								$key = 'act.'.$key;	

							if($key == 'id_activo')
								$key = 'act.'.$key;

							if($key == 'id_politica')
								$key = 'tar_pol.'.$key;

							if($key == 'id_tarea_politica')
								$key = 'tar.'.$key;

							if($key == 'id_estado')
								$key = 'tar_est.'.$key;

							if($key == 'id_empleado')
								$key = 'tar_emp.'.$key;

							if($valor){
								if($key == 'tar.fecha_inicio' || $key == 'tar.fecha_final'){
									if($key == 'tar.fecha_inicio' && $params['fecha_final']){
										$cad_condicion.= "(CAST(tar.fecha_inicio AS date) between '".$params['fecha_inicio']."' AND '".$params['fecha_final']."') AND ";
									}
									if($key == 'tar.fecha_inicio' && !$params['fecha_final']){
										$cad_condicion.= "CAST($key AS date) = '".$valor."' AND ";
									}

									if($key == 'tar.fecha_final' && !$params['fecha_inicio']){
										$cad_condicion.= "CAST($key AS date) = '".$valor."' AND ";
									}
								}else{
									if($key == 'id_estructura_arbol'){
										$ids = (new Consultas)->hijosNodo('TAXONOMIA', $valor);
										$cad_condicion.= "par.$key IN (".$ids['ids'].")";
									} else {
										$cad_condicion.= $key .' = '.$valor.' AND ';
									}
								}
							}
						}
						if($cad_condicion)
							$cad_condicion = ' AND '.TRIM(TRIM($cad_condicion, ''), ' AND');
					}
					// die($cad_condicion);

					if($_POST['activo']){
						$cad_condicion.= ' AND tar.id_activo = '.$_POST['activo'];
					}

					// if($_POST['modo'] == 1 && $_POST['estructura_arbol'] <> 'j1_1'){
					if($_POST['estructura_arbol'] && $_POST['estructura_arbol'] <> 'j1_1'){
						$Tareas = (new Consultas)->lista_tareas_taxonomia_activos($_POST['estructura_arbol']);
						if($Tareas){
							foreach($Tareas AS $data){
								$lista_tarea_teoricas[] = $data['id_tarea_teorica'];
							}
							$cad_condicion.= ' AND tar_teo.id_tarea_teorica IN ('.implode(',', $lista_tarea_teoricas).')';
							// $cad_condicion.= ' AND tar_est.id_estado <> '.Yii::$app->params['estado_cierre'];
						}
					}

					$cad_condicion_filtros = '';
					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
								}
								// Porque genera error en la consulta
								if($parametro[1] == "'")
									$parametro[1] = $this->limpiarCaracteresEspeciales($parametro[1]);

								if(trim($parametro[0]) == 'id_activo')
									$parametro[0] = 'tar.id_activo';

								if(trim($parametro[0]) == 'Solicitud_infomante')
									$parametro[0] = 'sol_tra.id_solicitud_infomante';

								$campo = str_replace(']','',str_replace('TareasSolicitadasActivosSearch[','',$parametro[0]));
								// die($campo);

								foreach($array_campos_data AS $data){
									if(TRIM($campo) == TRIM(explode(' AS ', $data)[1])){
										$campo = explode(' AS ', $data)[0];
									}
								}

								if(trim($campo) == 'fecha_solicitud_novedad')
									$campo = 'CAST(alis.fecha_reporte AS date)';

								if(trim($campo) == 'solicitud_infomante')
									$campo = 'id_solicitud_infomante';

								$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								$cad_condicion_filtros.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
							}
						}
					}

					if($_POST['fecha_inicial'] && $_POST['fecha_final']){
						$cad_condicion.= " AND CAST(tar.fecha_inicio AS date) BETWEEN '".$_POST['fecha_inicial']."' AND '".$_POST['fecha_final']."'";
					}else{
						if($fecha_inicio){
							$cad_condicion.= " AND CAST(tar.fecha_inicio AS date)  >= '".$_POST['fecha_inicial']."'";
						}
						if($fecha_fin){
							$cad_condicion.= " AND CAST(tar.fecha_inicio AS date)  <= '".$_POST['fecha_final']."'";
						}
					}

					// Descartar tareas preventivas sino se da dado el permiso definido
					if(!$_POST['ver_preventivas']){
						$cad_condicion.=' AND tar_pol.id_politica NOT IN (1,2)';
					}

					// Quitar cerradas y descartadas
					$cad_condicion.=' AND tar.id_solicitud_trabajo IS NULL AND tar_est.id_estado NOT IN ('.Yii::$app->params['estado_cierre'].','.Yii::$app->params['estado_anulada'].')';

					$respuesta = (new Consultas)->tareas_pendientes_consulta_admon($cad_condicion, $descarga = 'S');

					// Cargar informacion consultada
					$array_registro = [];$max_taxonomia = 1;
					foreach ($respuesta as $key => $value) {
						if($value['rn'] == 1){
							foreach ($value as $key1 => $value1) {
								// recorrer campos 
								foreach ($array_campos_data as $id => $data) {
									$titulo = explode(' AS ', $data);
									if(trim($titulo[1]) == trim($key1)){
										$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
									}
								}

								$array_registro[$key][$key1] = $value1;
							}

							// Agregar dato taxonomia
							for($t=1; $t<$value['nro_taxonomias']; $t++){
								$array_registro[$key]['taxonomia-'.$t] = $value['taxonomia-'.$t];
							}
							$max_taxonomia = $max_taxonomia <= $t ? $t : $max_taxonomia;
						}
					}

					// Quitar alias de campos para que coincida con campos consultados
					$array = [];
					foreach ($array_campos_data as $id => $data) {
						$titulo = explode(' AS ', $data);
						$array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					}

					$array_campos_data = $array;

					// Agregar titulos taxonomia
					for($t=1; $t<=$max_taxonomia; $t++){
						array_push($array_campos_data, "taxonomia-$t");
					}

					// Se agrega en este sitio para que quede al final del archivo
					if($descarga == 'S'){
						$array_campos_data[] = "referencia_inteligente_parte";
						$array_campos_data[] = "valor_min_variable";
					}

                    $fileName = date('Y-m-d H:i:s').' - LISTA TAREAS EDICION MASIVA';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

					$array_headers['LISTA REGISTROS']['fecha_inicio'] = $array_headers['LISTA REGISTROS']['fecha_inicio'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_prioridad'] = $array_headers['LISTA REGISTROS']['codigo_prioridad'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_subproceso'] = $array_headers['LISTA REGISTROS']['codigo_subproceso'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_zona_maquina'] = $array_headers['LISTA REGISTROS']['codigo_zona_maquina'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_causa_basica'] = $array_headers['LISTA REGISTROS']['codigo_causa_basica'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_empleado'] = $array_headers['LISTA REGISTROS']['codigo_empleado'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_estado'] = $array_headers['LISTA REGISTROS']['codigo_estado'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['valor_variable'] = $array_headers['LISTA REGISTROS']['valor_variable'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['observacion'] = $array_headers['LISTA REGISTROS']['observacion'].' (COLUMNA EDITABLE)';
					$array_headers['LISTA REGISTROS']['codigo_responsable'] = $array_headers['LISTA REGISTROS']['codigo_responsable'].' (COLUMNA EDITABLE)';

                    $headers = $array_headers;
                    break;
				case 'descartemasivatareas':
					$_POST['permisos'] = (base64_decode($_POST['permisos']));
					// echo "<pre>";print_r($_POST);

					$array_campos_data = [
						"null AS descartar (MARCAR CON X DESCARTAR)",
						"null AS causa_descarte (ES OBLIGATORIA)",
						"id_tarea",
						"id_tarea_caracterizada",
						"codigo",
						"activo",
						"fecha_creacion",
						"tarea",
						"fecha_propuesta",
						"fecha_inicio",
						"fecha_requerida",
						"prioridad",
						"sintoma",
						"subproceso",
						"causa_basica",
						"zona_maquina",
						"observacion",
						"estado",
						"cargo",
						"frecuencia",
						"tipo_politica",
						"politica",
						"variable_control",
						"valor_variable",
					];

					$params = json_decode(base64_decode($_POST['condicion_bavanzada']), true);

// echo "<pre>";print_r($_POST);
// echo "<pre>";print_r($params);

					$filtros = '';
					if($params)
						$filtros = ' AND '.TRIM(TRIM($params, ''), ' AND');

					/*
					Si se va habilitar se debe completar las equivalencias de $parametro[0]
					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
								}

								if(trim($parametro[0]) == 'id_tarea')
									$parametro[0] = 'tar.id_tarea';

								if(trim($parametro[0]) == 'id_tarea_caracterizada')
									$parametro[0] = 'tar_teo.id_tarea_teorica';

								if(trim($parametro[0]) == 'codigo')
									$parametro[0] = 'TRIM(act.codigo)';

								$filtros.= " AND ".$parametro[0]." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
							}
						}
					}
					*/
// echo "<pre>filtros= ";print_r($filtros);die;

					$respuesta = (new Consultas)->tareas_pendientes($id_tarea=null, $filtros);
					// echo "<pre>";print_r($respuesta);die;

					// Cargar informacion consultada
					$array_registro = [];
					foreach($respuesta AS $key => $value) {
                        foreach ($value AS $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registro[$key][$key1] = $value1;
                            }
                        }
                    }

					// echo "<pre>array_campos_data ";print_r($array_campos_data);
					// echo "<pre>array_registro ";print_r($array_registro);

                    $fileName = date('Y-m-d H:i:s').' - LISTA TAREAS DESCARTE MASIVO';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'inicializar':
					$array_campos_data = [
						"codigo AS codigo",
						"nombre AS nombre",
						"tipo_politica AS tipo_politica",
						"frecuencia AS frecuencia",
						"agrupacion_tarea AS agrupacion_tarea",
						"variable_activo AS variable_activo",
						"valor_variable AS valor_variable",
						'fecha_ejecución_inicial',
					];

					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						$cad_condicion = 'plan_trabajo.activate = 1';
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
								}
								// Porque genera error en la consulta
								if($parametro[1] == "'")
									$parametro[1] = $this->limpiarCaracteresEspeciales($parametro[1]);

								$campo = trim($parametro[0]);
								if($campo == 'lista_vehiculos'){
									$campo = 'plan_trabajo.id_activo';
									$cad_condicion.= " AND ".$campo." = '".str_replace('+',' ',trim($parametro[1]))."'";
								}
								if($campo == 'variable_control'){
									$campo = 'variable_control_activo.id_variable_control';
									$cad_condicion.= " AND ".$campo." = '".str_replace('+',' ',trim($parametro[1]))."'";
								}

								if($campo == 'PlanMantoSearch[codigo]'){
									$campo = 'activo.codigo';
									$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								}
								if($campo == 'PlanMantoSearch[nombre]'){
									$campo = "CONCAT(upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN upper(parte.nombre) ELSE upper(complemento.nombre) END))";
									$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								}
								if($campo == 'PlanMantoSearch[tipo_politica]'){
									$campo = 'tipo_politica.nombre';
									$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								}
								if($campo == 'PlanMantoSearch[frecuencia]'){
									$campo = "CONCAT(frecuencia.nombre,' (',frecuencia.valor,')')";
									$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								}
								if($campo == 'PlanMantoSearch[agrupacion_tarea]'){
									$campo = 'tarea_teorica.agrupacion_tarea';
									$cad_condicion.= " AND ".$campo." like '%".str_replace('+',' ',trim($parametro[1]))."%'";
								}
								if($campo == 'PlanMantoSearch[variable_activo]'){
									$campo = 'valor_variable_activo.valor_variable';
									$cad_condicion.= " AND ".$campo." = '".str_replace('+',' ',trim($parametro[1]))."'";
								}
								if($campo == 'PlanMantoSearch[valor_variable]'){
									$campo = 'plan_trabajo.valor_variable';
									$cad_condicion.= " AND ".$campo." = '".str_replace('+',' ',trim($parametro[1]))."'";
								}
							}
						}
					}else{
						$cad_condicion = 'plan_trabajo.activate = -1';
					}

					$query = (new Query())
					->SELECT([
						'id_plan_trabajo' => 'plan_trabajo.id_plan_trabajo',
						'id_activo' => 'plan_trabajo.id_activo',
						'codigo' => 'activo.codigo',
						'nombre' => "CONCAT(upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN upper(parte.nombre) ELSE upper(complemento.nombre) END))",
						'frecuencia' => "CONCAT(frecuencia.nombre,' (',frecuencia.valor,')')",
						// 'variable_activo' => 'variable_control_activo.valor_variable',
						'variable_activo' => 'valor_variable_activo.valor_variable',
						'valor_variable' => 'plan_trabajo.valor_variable',
						'id_variable_control' => 'variable_control.id_variable_control',
						'fecha_inicio_operacion' => 'activo.fecha_inicio_operacion',
						'agrupacion_tarea' => 'tarea_teorica.agrupacion_tarea',
						'tipo_politica' => 'tipo_politica.nombre',
						'ultimo_valor_variable' => "(CASE WHEN count(valor_variable_activo.valor_variable) = 0 THEN variable_control_activo.valor_variable ELSE max(valor_variable_activo.valor_variable) END)",
						'ultima_fecha_variable' => "(CASE WHEN count(valor_variable_activo.valor_variable) = 0 THEN activo.fecha_inicio_operacion ELSE max(valor_variable_activo.fecha_lectura) END)",
					])
					->FROM('plan_trabajo')
					->JOIN('INNER JOIN', 'activo', 'activo.id_activo = plan_trabajo.id_activo AND activo.activate = 1')
					->JOIN('INNER JOIN', 'tarea_politica_frecuencia', 'plan_trabajo.id_tarea_politica = tarea_politica_frecuencia.id_tarea_politica AND tarea_politica_frecuencia.activate = 1')		
					->JOIN('INNER JOIN', 'tarea_politica' ,'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica AND tarea_politica.activate = 1')
					->JOIN('LEFT JOIN', 'tipo_politica', 'tarea_politica.id_tipo_politica = tipo_politica.id_tipo_politica')
					->JOIN('INNER JOIN', 'tarea_teorica' ,'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica AND tarea_teorica.activate = 1')
					->JOIN('INNER JOIN', 'accion', 'tarea_teorica.id_accion = accion.id_accion')
					->JOIN('LEFT JOIN', 'parte', 'tarea_teorica.id_parte = parte.id_parte')
					->JOIN('LEFT JOIN', 'complemento', 'tarea_teorica.id_complemento = complemento.id_complemento')
					->JOIN('INNER JOIN', 'frecuencia', 'frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia')
					->JOIN('INNER JOIN', 'variable_control_activo', 'variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.activate = 1')
					->JOIN('INNER JOIN', 'variable_control', 'variable_control.id_variable_control = variable_control_activo.id_variable_control and variable_control.id_sistema_medida = frecuencia.id_sistema_medida')
					->JOIN('LEFT JOIN', 'valor_variable_activo','valor_variable_activo.id_activo = activo.id_activo AND valor_variable_activo.id_variable_control = variable_control.id_variable_control 
						AND valor_variable_activo.activate = 1'
					)
					->WHERE($cad_condicion)
					->groupBy('id_plan_trabajo,id_activo,codigo,nombre,frecuencia,variable_activo,valor_variable,id_variable_control,fecha_inicio_operacion,agrupacion_tarea,tipo_politica');

					// Cargar informacion consultada
					$array_registro = [];
					foreach ($query->all() as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
									$array_registro[$key][$key1] = $value1;
									
								}
							}
						}

						$ied_estimado_diario = (new Consultas)->CalculoIncrementoEstimadoDiario($value['id_activo'], $value['id_variable_control'])[$value['id_activo']][$value['id_variable_control']]['ied'];

						$dias = floor(($value['valor_variable'] - $value['ultimo_valor_variable'])/ $ied_estimado_diario);
						if($dias<0)
							$fecha = date("Y-m-d", strtotime($value['ultima_fecha_variable']." $dias days"));
						else
							$fecha = date("Y-m-d", strtotime($value['ultima_fecha_variable']."+ $dias days"));						

						$array_registro[$key]['fecha_ejecución_inicial'] = $fecha;
						
					}

					// Quitar alias de campos para que coincida con campos consultados
					$array = [];
					foreach ($array_campos_data as $id => $data) {
						$titulo = explode(' AS ', $data);
						$array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					}

					$array_campos_data = $array;

                    $fileName = date('Y-m-d H:i:s').'- TAREAS PLAN MANTENIMIENTO';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);	
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));

						if('valor_variable' == $value)
							$titulo =  strtoupper('valor variable inicial');

						if('variable_activo' == $value)
							$titulo =  strtoupper('valor variable activo');
                        $titulo = str_replace('AGRUPACION', 'AGRUPACIÓN', $titulo);
                        $titulo = str_replace('POLITICA', 'POLÍTICA', $titulo);
                        $titulo = str_replace('CODIGO', 'ACTIVO', $titulo);
                        $titulo = str_replace('EJECUCIóN', 'EJECUCIÓN', $titulo);
                        $titulo = str_replace('NOMBRE', 'TAREA', $titulo);

                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;			

                    break;
                case 'Subproceso':
                    $array = [];
                    foreach(Yii::$app->params['clasificacion_subproceso'] AS $key => $value){
                        $array[$value] = $key;
                    }

                    $Marcas = Subproceso::find()
						->innerJoin('subproceso_area','subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate=1')
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','proceso','clasificacion','ponderacion','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {//echo $key1;
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];
                                if($key1 == 'clasificacion')
                                    $value1 = $array[$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }

						$string_areas = '';
						foreach($value->subprocesoAreas AS $areas){
							// echo "<pre>Subprocesoarea : ";print_r($areas);
							if($areas->activate == 1){
								$string_areas.= $areas->area->nombre.', ';
							}
						}

						$array_marcas[$key]['proceso'] = TRIM($string_areas, ', ');
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SUBPROCESO';
                    $models = [
                        'DATOS SUBPROCESO' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS SUBPROCESO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('CLASIFICACION', 'CLASIFICACIÓN', $titulo);

                        $array_headers['DATOS SUBPROCESO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'Lugaroperacion':
                    $Marcas = lugarOperacion::find()
                        // ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_marcas = [];    
                    foreach ($Marcas as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_marcas[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS LUGAR OPERACIÓN';
                    $models = [
                        'DATOS LUGAR OPERACIÓN' => $array_marcas,
                    ];

                    $columns = [
                        'DATOS LUGAR OPERACIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS LUGAR OPERACIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'Historialmovimientosactivo':
					if(Yii::$app->request->post('info') == 'HM'){
						$parametros = [
							'aux_lista_activos' => Yii::$app->request->post('idactivo'),
							// 'aux_lista_bodegas' => null,
							'aux_fecha_inicio' => '2000-01-01',
							'aux_fecha_final' => '2050-12-31',
							'aux_criterio_calculo' => Yii::$app->request->post('criterio_calculo'),
							'modulo' => 'controlactivos',
						];

						$respuesta = array_reverse((new Consultas)->ConsultaTransaccionesBodegas($parametros));
						$fileName = date('Y-m-d H:i:s').'- HISTORIAL TRANSACCIONES ACTIVO';
					}

					if(Yii::$app->request->post('info') == 'NR'){
						$respuesta = (new AlistamientoSearch)->QueryAlistamiento($nro_revision=null, $fuente=null, $id_activo = Yii::$app->request->post('idactivo'), $id_area = Yii::$app->params['id_area_gestion_activos'], $filtros=null, $tipo=null);
						$fileName = date('Y-m-d H:i:s').'- NOVEDADES REGISTRADAS ACTIVO';
					}

					// echo "<pre>";print_r($respuesta[0]);
					foreach($respuesta[0] AS $key => $data){
						$array_campos_data[] = $key;
					}
					// echo "<pre>";print_r($array_campos_data);die;

					// Cargar informacion consultada
					$array_registro = [];
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}
					}

                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'centrocosto':
                    $Ubicacion = Ubicacion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all();

                    $array_campos_data = [
                        'codigo','nombre','descripcion','ubicacion_padre_id','activate'
                    ];
                    $array_ubicacion = [];
                    foreach ($Ubicacion as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'ubicacion_padre_id'){
									$padre = Ubicacion::findOne(['ubicacion_padre_id' => $value1,'id_empresa' => Yii::$app->user->identity->id_empresa]);
									if($value1 == 0)
										$value1 = 'taxono - taxonomia centro costos';
									else
										$value1 = $padre->codigo.' - '.TRIM($padre->nombre);
								}

                                $array_ubicacion[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CENTROS COSTOS';
                    $models = [
                        'DATOS CENTROS COSTOS' => $array_ubicacion,
                    ];

                    $columns = [
                        'DATOS CENTROS COSTOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
                        $titulo = str_replace('UBICACION PADRE ID', 'CENTRO COSTO PADRE', $titulo);

                        $array_headers['DATOS CENTROS COSTOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'cuentacontable':
                    $CuentaContable = CuentaContable::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','descripcion','cuenta_contable_padre_id','activate'
                    ];
                    $array_cuentacontable = [];    
                    foreach ($CuentaContable as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                if($key1 == 'cuenta_contable_padre_id'){
									$padre = CuentaContable::findOne(['cuenta_contable_padre_id' => $value1,'id_empresa' => Yii::$app->user->identity->id_empresa]);
									if($value1 == 0)
										$value1 = 'taxono - taxonomia cuentas contables';
									else
										$value1 = $padre->nombre;
								}

                                $array_cuentacontable[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CUENTAS CONTABLES';
                    $models = [
                        'DATOS CUENTAS CONTABLES' => $array_cuentacontable,
                    ];

                    $columns = [
                        'DATOS CUENTAS CONTABLES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);
						$titulo = str_replace('CUENTA CONTABLE ID', 'CENTRO COSTO PADRE', $titulo);

                        $array_headers['DATOS CUENTAS CONTABLES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'cronogramaplanmanto':
					$respuesta = (new consultas)->cronograma_preventivo(Yii::$app->request->post('activo'),Yii::$app->request->post('finicio'),Yii::$app->request->post('ffin'));

					// echo "<pre>";print_r($respuesta[0]);
					foreach($respuesta[0] AS $key => $data){
						$array_campos_data[] = $key;
					}
					// echo "<pre>";print_r($array_campos_data);die;

					// Cargar informacion consultada
					$array_registro = [];
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}
					}

                    $fileName = date('Y-m-d H:i:s').'- DATOS PROGRAMA MANTENIMIENTO';
                    $models = [
                        'DATOS PROGRAMA MANTENIMIENTO' => $array_registro,
                    ];

                    $columns = [
                        'DATOS PROGRAMA MANTENIMIENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['DATOS PROGRAMA MANTENIMIENTO'][$value] = $titulo;
					}

                    $headers = $array_headers;
                    break;
				case 'grupoimpositivo':
                    $GrupoImpositivo = GrupoImpositivo::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_grupoimpositivo = [];    
                    foreach ($GrupoImpositivo as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_grupoimpositivo[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS GRUPO IMPOSITIVO';
                    $models = [
                        'DATOS GRUPO IMPOSITIVO' => $array_grupoimpositivo,
                    ];

                    $columns = [
                        'DATOS GRUPO IMPOSITIVO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS GRUPO IMPOSITIVO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'planmantenimiento':
					$respuesta = (new consultas)->descarga_plan_mantenimiento_activos();

					$array_registro = [];$array_campos_data = [];
					if($respuesta['tareas_sin_hijas']){
						// echo "<pre>";print_r($respuesta['tareas_sin_hijas']);die;
						foreach($respuesta['tareas_sin_hijas'][0] AS $key => $data){
							$array_campos_data[] = $key;
						}
						// echo "<pre>";print_r($array_campos_data);die;

						// Cargar informacion consultada
						foreach ($respuesta['tareas_sin_hijas'] as $key => $value) {
							foreach ($value as $key1 => $value1) {
								// recorrer campos 
								foreach ($array_campos_data as $id => $data) {
									$titulo = explode(' AS ', $data);
									if(trim($titulo[1]) == trim($key1)){
										$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
									}
								}

								$array_registro[$key][$key1] = $value1;
							}
						}
					}

					$array_registro_hijas = [];$array_campos_data_hijas = [];
					if($respuesta['tareas_con_hijas']){
						// echo "<pre>";print_r($respuesta['tareas_sin_hijas']);die;
						foreach($respuesta['tareas_con_hijas'][0] AS $key => $data){
							$array_campos_data_hijas[] = $key;
						}
						// echo "<pre>";print_r($array_campos_data_hijas);die;

						// Cargar informacion consultada
						foreach ($respuesta['tareas_con_hijas'] as $key => $value) {
							foreach ($value as $key1 => $value1) {
								// recorrer campos 
								foreach ($array_campos_data_hijas as $id => $data) {
									$titulo = explode(' AS ', $data);
									if(trim($titulo[1]) == trim($key1)){
										$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
									}
								}

								$array_registro_hijas[$key][$key1] = $value1;
							}
						}
					}

                    $fileName = date('Y-m-d H:i:s').'- DATOS PLAN MANTENIMIENTO';
                    $models = [
                        'DATOS PLAN MANTENIMIENTO' => $array_registro,
                        'DATOS PLAN MANTENIMIENTO HIJAS' => $array_registro_hijas,
                    ];

                    $columns = [
                        'DATOS PLAN MANTENIMIENTO' => $array_campos_data,
                        'DATOS PLAN MANTENIMIENTO HIJAS' => $array_campos_data_hijas,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['DATOS PLAN MANTENIMIENTO'][$value] = $titulo;
                    }

                    foreach ($array_campos_data_hijas as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['DATOS PLAN MANTENIMIENTO HIJAS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'tipoinventario':
                    $TipoInventario = TipoInventario::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_tipoinventario = [];    
                    foreach ($TipoInventario as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tipoinventario[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO INVENTARIO';
                    $models = [
                        'DATOS TIPO INVENTARIO' => $array_tipoinventario,
                    ];

                    $columns = [
                        'DATOS TIPO INVENTARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO INVENTARIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tipoinventarioextension':
                    $TipoInventarioExtension = TipoInventarioExtension::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_tipoinventarioextension = [];    
                    foreach ($TipoInventarioExtension as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tipoinventarioextension[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO INVENTARIO EXTENSIÓN';
                    $models = [
                        'DATOS TIPO INVENTARIO EXTENSIÓN' => $array_tipoinventarioextension,
                    ];

                    $columns = [
                        'DATOS TIPO INVENTARIO EXTENSIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO INVENTARIO EXTENSIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tiporepuestoinventario':
                    $TipoRepuestoInventario = TipoRepuestoInventario::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_tiporepuestoinventario = [];    
                    foreach ($TipoRepuestoInventario as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tiporepuestoinventario[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO REPUESTO INVENTARIO';
                    $models = [
                        'DATOS TIPO REPUESTO INVENTARIO' => $array_tiporepuestoinventario,
                    ];

                    $columns = [
                        'DATOS TIPO REPUESTO INVENTARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO REPUESTO INVENTARIO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tareasactivoweibull':
                    $array_campos_data = [
						'codigo','clase_activo','referencia_inteligente','parte','tarea','fecha_inicio','año_inicio','mes_inicio','semana_inicio'
						,'dia_inicio','zona_maquina','variable_generacion_programa_mtto','duracion','taxonomia_parte'
                    ];

					$params = json_decode(base64_decode($_POST['condicion_bavanzada']), true);
					if($_POST['filtros']) {
						$data_filtros = explode('&',$_POST['filtros']); // echo "<pre>";print_r($data_filtros);die;
						foreach($data_filtros AS $key => $filtro){
							$parametro = explode('=', $filtro);
							if($parametro[1]){
								foreach ($array_campos_data as $key => $value) {
									$titulo = explode(' AS ', $value);
									if(trim($titulo[1]) == trim($parametro[0])){
										$parametro[0] = $titulo[0];
									}
									$params[TRIM($parametro[0])] = $this->limpiarCaracteresEspeciales(TRIM($parametro[1]));
								}
							}
						}
					}

// echo "<pre>";print_r($params);die;

					$respuesta = (new Consultas)->tareascerradasweibull($params);

// echo "<pre>";print_r($respuesta);die;

					// Cargar informacion consultada
					$array_registro = [];$max_taxonomia = 1;
					foreach ($respuesta as $key => $value) {
						foreach ($value as $key1 => $value1) {
							// recorrer campos 
							foreach ($array_campos_data as $id => $data) {
								$titulo = explode(' AS ', $data);
								if(trim($titulo[1]) == trim($key1)){
									$key1 = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
								}
							}

							$array_registro[$key][$key1] = $value1;
						}

						// // Agregar dato taxonomia
						// for($t=1; $t<$value['nro_taxonomias']; $t++){
							// $array_registro[$key]['taxonomia-'.$t] = $value['taxonomia-'.$t];
						// }
						// $max_taxonomia = $max_taxonomia <= $t ? $t : $max_taxonomia;
					}				

					// // Quitar alias de campos para que coincida con campos consultados
					// $array = [];
					// foreach ($array_campos_data as $id => $data) {
						// $titulo = explode(' AS ', $data);
						// $array[$id] = trim($titulo[1])?trim($titulo[1]):trim($titulo[0]);
					// }


					// // Agregar titulos taxonomia
					// for($t=1; $t<=$max_taxonomia; $t++){
						// array_push($array_campos_data, "taxonomia-$t");
					// }

                    $fileName = date('Y-m-d H:i:s').'- TAREAS CERRADAS PARA WEIBULL';
                    $models = [
                        'LISTA TAREAS CERRADAS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA TAREAS CERRADAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo = explode(' AS ', $value);
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $titulo[1]?$titulo[1]:$titulo[0])));
                        $array_headers['LISTA TAREAS CERRADAS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
                    break;
                case 'opcionrevision':
                    $causaincidenteaccidente = OpcionRevision::find()
						->andWhere(['uso' => 2])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_convenios = [];    
                    foreach ($causaincidenteaccidente as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_convenios[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS OPCIÓN REVISIÓN';
                    $models = [
                        'DATOS OPCIÓN REVISIÓN' => $array_convenios,
                    ];

                    $columns = [
                        'DATOS OPCIÓN REVISIÓN' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS OPCIÓN REVISIÓN'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'estado':
                    $Estado = Estado::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','clasificacion','ponderacion','activate'
                    ];
                    $array_estado = [];    
                    foreach ($Estado as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {//echo $key1;
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_estado[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ESTADO';
                    $models = [
                        'DATOS ESTADO' => $array_estado,
                    ];

                    $columns = [
                        'DATOS ESTADO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ESTADO'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'politica':
                    $Politica = Politica::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_politica = [];    
                    foreach ($Politica as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {//echo $key1;
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_politica[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS POLITICA';
                    $models = [
                        'DATOS POLITICA' => $array_politica,
                    ];

                    $columns = [
                        'DATOS POLITICA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS POLITICA'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'tiposeguridadcomponente':
                    $TipoSeguridadComponente = TipoSeguridadComponente::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','ponderacion','activate'
                    ];
                    $array_tiposeguridadcomponente = [];    
                    foreach ($TipoSeguridadComponente as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {//echo $key1;
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_tiposeguridadcomponente[$key][$key1] = $value1;
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO SEGURIDAD COMPONENTE';
                    $models = [
                        'DATOS TIPO SEGURIDAD COMPONENTE' => $array_tiposeguridadcomponente,
                    ];

                    $columns = [
                        'DATOS TIPO SEGURIDAD COMPONENTE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO SEGURIDAD COMPONENTE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'clasificacion':
                    $Clasificaciones = Clasificacion::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_clasificaciones = [];    
                    foreach ($Clasificaciones as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_clasificaciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CLASIFICACIONES';
                    $models = [
                        'DATOS CLASIFICACIONES' => $array_clasificaciones,
                    ];

                    $columns = [
                        'DATOS CLASIFICACIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CLASIFICACIONES'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
				case 'accioncorrectiva':
                    $query = AccionCorrectiva::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ACCIONES CORRECTIVAS';
                    $models = [
                        'DATOS ACCIONES CORRECTIVAS' => $array_data,
                    ];

                    $columns = [
                        'DATOS ACCIONES CORRECTIVAS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ACCIONES CORRECTIVAS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'accionmejora':
                    $query = AccionMejora::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ACCIONES MEJORA';
                    $models = [
                        'DATOS ACCIONES MEJORA' => $array_data,
                    ];

                    $columns = [
                        'DATOS ACCIONES MEJORA' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ACCIONES MEJORA'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'actorvial':
                    $query = ActorVial::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ACTOR VIAL';
                    $models = [
                        'DATOS ACTOR VIAL' => $array_data,
                    ];

                    $columns = [
                        'DATOS ACTOR VIAL' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ACTOR VIAL'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'afectacionserviciooperacionaccidenteincidente':
                    $query = AfectacionServicioOperacionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS AFECTACIONES SERVICIO OPERACIÓN';
                    $models = [
                        'DATOS AFECTACIONES' => $array_data,
                    ];

                    $columns = [
                        'DATOS AFECTACIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS AFECTACIONES'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'causaincidenteaccidente':
                    $causaincidenteaccidente = CausaIncidenteAccidente::find()
						->andWhere(['uso' => 1])
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_convenios = [];    
                    foreach ($causaincidenteaccidente as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_convenios[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS CAUSAS INCIDENTE ACCIDENTE';
                    $models = [
                        'DATOS CAUSAS INCIDENTE ACCIDENTE' => $array_convenios,
                    ];

                    $columns = [
                        'DATOS CAUSAS INCIDENTE ACCIDENTE' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS CAUSAS INCIDENTE ACCIDENTE'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'efectoaccidenteincidente':
                    $query = EfectoAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS EFECTO ACCIDENTE INCIDENTE';
                    $models = [
                        'DATOS EFECTOS' => $array_data,
                    ];

                    $columns = [
                        'DATOS EFECTOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS EFECTOS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;	
                case 'especificaciondisciplinaria':
                    $EspecificacionDisciplinaria = EspecificacionDisciplinaria::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($EspecificacionDisciplinaria as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {//echo $key1;
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = $value1;
                            }
                        }
                    }
				
                    $fileName = date('Y-m-d H:i:s').'- DATOS ESPECIFICACIÓN DISC.';
                    $models = [
                        'DATOS ESPECIFICACIÓN DISC.' => $array_data,
                    ];
                    $columns = [
                        'DATOS ESPECIFICACIÓN DISC.' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ESPECIFICACIÓN DISC.'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'estadoevento':
                    $query = EstadoEvento::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ESTADO EVENTO';
                    $models = [
                        'DATOS ESTADO EVENTO' => $array_data,
                    ];

                    $columns = [
                        'DATOS ESTADO EVENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ESTADO EVENTO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'fallodisciplinario':
                    $query = FalloDisciplinario::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS FALLO DISCIPLINARIO';
                    $models = [
                        'DATOS FALLO DISCIPLINARIO' => $array_data,
                    ];

                    $columns = [
                        'DATOS FALLO DISCIPLINARIO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS FALLO DISCIPLINARIO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'intervencionaccidenteincidente':
                    $query = IntervencionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS INTERVENCIONES';
                    $models = [
                        'DATOS INTERVENCIONES' => $array_data,
                    ];

                    $columns = [
                        'DATOS INTERVENCIONES' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS INTERVENCIONES'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'lesionaccidenteincidente':
                    $query = LesionAccidenteIncidente::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS LESIÓN ACCIDENTE INCIDENTE';
                    $models = [
                        'DATOS LESION' => $array_data,
                    ];

                    $columns = [
                        'DATOS LESION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS LESION'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'procedimiento_aplicado_accidentes_incidentes':
                    $query = ProcedimientoAplicadoAccidentesIncidentes::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS PROCEDIMIENTO APLICADO ACCIDENTES INCIDENTES';
                    $models = [
                        'DATOS PROCEDIMIENTO' => $array_data,
                    ];

                    $columns = [
                        'DATOS PROCEDIMIENTO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS PROCEDIMIENTO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'resultadofallojuridico':
                    $query = ResultadoFalloJuridico::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS RESULTADO FALLO JURIDICO';
                    $models = [
                        'DATOS RESULTADO FALLO' => $array_data,
                    ];

                    $columns = [
                        'DATOS RESULTADO FALLO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS RESULTADO FALLO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'rollesionado':
                    $query = RolLesionado::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS ROL LESIONADO';
                    $models = [
                        'DATOS ROL LESIONADO' => $array_data,
                    ];

                    $columns = [
                        'DATOS ROL LESIONADO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS ROL LESIONADO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'tipoacuerdo':
                    $query = TipoAcuerdo::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO ACUERDO';
                    $models = [
                        'DATOS TIPO ACUERDO' => $array_data,
                    ];

                    $columns = [
                        'DATOS TIPO ACUERDO' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO ACUERDO'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				case 'tipoafectacion':
                    $query = TipoAfectacion::find()
						->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
					->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_data = [];    
                    foreach ($query as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_data[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS TIPO AFECTACION';
                    $models = [
                        'DATOS TIPO AFECTACION' => $array_data,
                    ];

                    $columns = [
                        'DATOS TIPO AFECTACION' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS TIPO AFECTACION'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
                case 'consolidadosresultadospruebas':
					// echo "<pre>";print_r(Yii::$app->request->post());
					if(Yii::$app->request->post('modo') == 'C'){
						$id_persona_evaluada = null;
						if(Yii::$app->request->post('id_persona_evaluada')){
							$id_persona_evaluada = Yii::$app->request->post('id_persona_evaluada');
						}

						$array_campos_data = [
							'tipo_prueba','prueba','tematica','pregunta','respuesta','repeticiones'
						];

						$ResultadoPruebaCampo = (new Consultas)->RespuestasPrueba(Yii::$app->request->post('id_definicion_prueba'), $id_persona_evaluada);
// echo "<pre>";print_r($ResultadoPruebaCampo); die;
						$array_data = [];
						foreach ($ResultadoPruebaCampo AS $prueba => $dataprueba) {
							foreach ($dataprueba AS $tematica => $datatematica) {
								if(is_array($datatematica)){
									$index = 0;
									foreach ($datatematica AS $pregunta => $datapregunta) {
										$array_data[$index]['tipo_prueba'] = $tipo_prueba;
										$array_data[$index]['prueba'] = $prueba;
										$array_data[$index]['tematica'] = $tematica;
										$array_data[$index]['pregunta'] = $datapregunta['pregunta'];
										$array_data[$index]['respuesta'] = $datapregunta['respuesta'];
										$array_data[$index]['repeticiones'] = $datapregunta['repeticiones'];
										$index++;
									}
								}else{
									$tipo_prueba = $datatematica;
								}
							}
						}

						$fileName = date('Y-m-d H:i:s').'- DATOS CONSOLIDADO RESULTADOS';
					}else{
						$id_persona_evaluada = null;
						if(Yii::$app->request->post('id_persona_evaluada')){
							$id_persona_evaluada = " AND id_evaluado = '".Yii::$app->request->post('id_persona_evaluada')."'";
						}

						$array_campos_data = [
							'consecutivo','tipo_prueba','prueba','identificacion_evaluado','evaluado','lugar_expedicion','categoria_licencia',
							'fecha_validez_licencia','genero','fecha_nacimiento','correo_electronico','grupo_trabajo','fecha_realizacion',
							'evaluador','identificacion_evaluador','tematica','pregunta','respuesta','observacion','resultado_prueba'
						];

						$Prueba = Prueba::find()
							->Where("id_definicion_prueba=:id_definicion_prueba $id_persona_evaluada", [':id_definicion_prueba' => Yii::$app->request->post('id_definicion_prueba')])
						->All();
						$array_data = [];
						foreach ($Prueba AS $prueba => $dataprueba) {
							$definicionPrueba = DefinicionPrueba::findOne([$dataprueba['id_definicion_prueba']]);
							$index = 0;
							foreach($dataprueba->resultadoPruebaCampos AS $keycampo => $dataresultadopruebacampo){								
								$array_data[$index]['consecutivo'] = $dataprueba['id_prueba'];
								$array_data[$index]['tipo_prueba'] = $dataprueba['tipo_prueba'];								
								$array_data[$index]['prueba'] = $definicionPrueba->nombre;
								$array_data[$index]['identificacion_evaluado'] = $dataprueba['identificacion_evaluado'];
								$array_data[$index]['evaluado'] = $dataprueba['nombre_evaluado'].' '.$dataprueba['apellido_evaluado'];
								$array_data[$index]['lugar_expedicion'] = $dataprueba['lugar_expedicion'];
								$array_data[$index]['categoria_licencia'] = $dataprueba['id_categoria_licencia'];
								$array_data[$index]['fecha_validez_licencia'] = $dataprueba['fecha_validez_licencia'];
								$array_data[$index]['genero'] = $dataprueba['genero'];
								$array_data[$index]['fecha_nacimiento'] = $dataprueba['fecha_nacimiento'];
								$array_data[$index]['correo_electronico'] = $dataprueba['correo_electronico'];
								$array_data[$index]['grupo_trabajo'] = $dataprueba['grupo_trabajo'];
								$array_data[$index]['fecha_realizacion'] = $dataprueba['fecha_realizacion'];
								$array_data[$index]['evaluador'] = $dataprueba['nombre_evaluador'].' '.$dataprueba['apellido_evaluador'];
								$array_data[$index]['identificacion_evaluador'] = $dataprueba['identificacion_evaluador'];

								$array_data[$index]['tematica'] = $dataresultadopruebacampo['tematica'];
								$array_data[$index]['pregunta'] = $dataresultadopruebacampo['campo'];
								$array_data[$index]['respuesta'] = str_replace('||',', ', $dataresultadopruebacampo['valor']);
								$array_data[$index]['observacion'] = $dataresultadopruebacampo['observacion'];
								$array_data[$index]['resultado_prueba'] = $dataprueba['estado_prueba'];

								$index++;
							}
						}

						$fileName = date('Y-m-d H:i:s').'- DATOS LISTA RESPUESTAS PRUEBAS';
					}

// echo "<pre>array_data : ";print_r($array_data);die;
// echo "<pre>array_campos_data : ";print_r($array_campos_data);
                    $models = [
                        'DATOS CONSOLIDADO RESULTADOS' => $array_data,
                    ];

                    $columns = [
                        'DATOS CONSOLIDADO RESULTADOS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
						$titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $array_headers['DATOS CONSOLIDADO RESULTADOS'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'solucionnovedad':
                    $data = SolucionNovedad::find()
                        ->andWhere(['id_empresa' => Yii::$app->user->identity->id_empresa])
                    ->all(); 

                    $array_campos_data = [
                        'codigo','nombre','activate'
                    ];
                    $array_clasificaciones = [];    
                    foreach ($data as $key => $value) {
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                if($key1 == 'activate')
                                    $value1 = Yii::$app->params['estado_registro'][$value1];

                                $array_clasificaciones[$key][$key1] = strtoupper($value1);
                            }
                        }
                    }

                    $fileName = date('Y-m-d H:i:s').'- DATOS SOLUCION NOVEDAD';
                    $models = [
                        'DATOS SOLUCION NOVEDAD' => $array_clasificaciones,
                    ];

                    $columns = [
                        'DATOS SOLUCION NOVEDAD' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('ACTIVATE', 'ESTADO', $titulo);
                        $titulo = str_replace('CODIGO', 'CÓDIGO', $titulo);

                        $array_headers['DATOS SOLUCION NOVEDAD'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'listadocumentospnc':
					$data = (new \yii\db\Query())
						->select('*')
						->from('lista_pnc')
						// ->where(['last_name' => 'Smith'])
						// ->limit(10)
					->all();
                    $array_data = [];$array_campos_data = [];
                    foreach ($data AS $key => $values) {
						foreach ($values AS $key1 => $value) {
							if($key == 0){
								$array_campos_data[] = $key1;
							}
							$array_data[$key][$key1] = $value;
						}
					}

                    $fileName = date('Y-m-d H:i:s').'- DATOS DOCUMENTOS PNC';
                    $models = [
                        'DATOS DOCUMENTOS PNC' => $array_data,
                    ];

                    $columns = [
                        'DATOS DOCUMENTOS PNC' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $array_headers['DATOS DOCUMENTOS PNC'][$value] = $titulo;
                    }
 
                    $headers = $array_headers;
                    break;
                case 'exportar_lista_oc':
                    $respuesta = (new Consultas)->lista_orden_compra();
					// echo "<pre>";print_r($respuesta);die;

                    $array_campos_data = [
                        'nro_orden_servicio','nro_orden_trabajo','placa','fecha_fin','proveedor','"PARTE"','"SISTEMA_MEDIDA"','"CANTIDAD"','"VALOR"','valor_total','subtotal','iva','descuento','total','observacion'
                    ];

                    $array_registro = [];$array_subtotal = [];
                    foreach ($respuesta as $key => $value) {
						
// echo "<pre>";print_r($value);die;
						$valor_unit = str_replace('"','',$value['"VALOR"']);
						$cantidad = str_replace('"','',$value['"CANTIDAD"']);
						$id_oc = $value['nro_orden_servicio'];
						
                        foreach ($value as $key1 => $value1) {
                            if(in_array($key1, $array_campos_data)) {
                                $array_registro[$key][$key1] = str_replace('"','', $value1);
                            }
                        }
						$array_registro[$key]['valor_total'] = $valor_unit  * $cantidad;
						
						
						$array_subtotal[$id_oc][] = $array_registro[$key]['valor_total'];
						$array_registro[$key]['subtotal'] = array_sum($array_subtotal[$id_oc]);
						$array_registro[$key]['total'] = $array_registro[$key]['subtotal'] + $value['iva'] - $value['descuento'];
                    }
                    // echo "<pre>";print_r($array_registro);die;
                    $fileName = date('Y-m-d H:i:s').'- DATOS ORDENES DE SERVICIO';
                    $models = [
                        'LISTA REGISTROS' => $array_registro,
                    ];

                    $columns = [
                        'LISTA REGISTROS' => $array_campos_data,
                    ];

                    foreach ($array_campos_data as $key => $value) {
                        $titulo =  trim(strtoupper(str_replace('_', ' ', $value)));
                        $titulo = str_replace('"', '', $titulo);
                        $array_headers['LISTA REGISTROS'][$value] = $titulo;
                    }

                    $headers = $array_headers;
					$isMultipleSheet = 0;
                    break;
				default:
                    $fileName = date('Y-m-d H:i:s').'- SIN DATA';
                    $models = [
                        'SIN DATA' => [],
                    ];

                    $columns = [
                        'SIN DATA' => [],
                    ];
                    $headers = [];
                    break;
            }

            $data_result = [];
            foreach ($models as $key => $value) {
                foreach ($value as $key1 => $value1) {
                    foreach ($value1 as $key2 => $value2) {
                        if(Yii::$app->params['tipo_letra'] == 'none')
                            $data_result[$key][$key1][$key2] = $value2;
                        if(Yii::$app->params['tipo_letra'] == 'uppercase')
                            $data_result[$key][$key1][$key2] = mb_strtoupper($value2);
                        if(Yii::$app->params['tipo_letra'] == 'lowercase')
                            $data_result[$key][$key1][$key2] = mb_strtolower($value2);
                        if(Yii::$app->params['tipo_letra'] == 'capitalize')
                            $data_result[$key][$key1][$key2] = ucwords(mb_strtolower($value2));
                    }
                }
            }
            $models = $data_result;

			if($isMultipleSheet === 0){
				\moonland\phpexcel\Excel::export([
					'isMultipleSheet' => false,
					'models' => $models?$models[key($models)]:$models, // Usamos directamente la data
					'mode' => 'export', 
					'fileName' => $fileName,
					'columns' => $columns?$columns[key($columns)]:$columns, // Columnas de la primera hoja
					'headers' => $headers?$headers[key($headers)]:$headers, // Headers de la primera hoja
				]);
			}else{
				// https://github.com/moonlandsoft/yii2-phpexcel
				\moonland\phpexcel\Excel::export([
					'isMultipleSheet' => true,
					'models' => $models,
					'mode' => 'export', //default value as 'export' 
					'fileName' => $fileName, 
					'columns' => $columns,  
					'headers' => $headers,
				]);
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }
}