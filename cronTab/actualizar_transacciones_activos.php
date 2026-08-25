<?php
/*
* @author jsolano
* @date 2022-04-26
* @descripcion: actualizar requisiciones sistema siesa
*/
class importacion {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
		
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta de las requisiciones siesa
    Editor: jsolano
    Fecha: 2022-07-25
	*/
    public function importar_documentos() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio actualizar transacciones activos\n";

			$sql = "
				SELECT 
					max(id_empresa) AS id_empresa
					, nombre
					, cast(fecha_creacion as date) AS fecha_creacion 
				FROM empresa 
				WHERE activate = 1 
				GROUP BY nombre
			";
			$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
			$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
			$fecha_inicio = $this->db->fetch_array($this->db->consulta($sql))['fecha_creacion'];

			// Incluye el archivo de autoload de Composer de tu aplicación Yii2
			$load = require_once '../vendor/autoload.php';
			$load = require_once '../vendor/yiisoft/yii2/Yii.php';

			// Ruta al archivo de configuración de Yii2
			// defined('YII_DEBUG') or define('YII_DEBUG', true);
			// defined('YII_ENV_DEV') or define('YII_ENV_DEV', true);
			$config = require '../config/web.php'; // Ruta al archivo de configuración de Yii2

			$application = new yii\web\Application($config); // Asegúrate de que $config esté definido correctamente

			// // Ejemplo de llamada a un método en un controlador Yii2
			// $controller = Yii::$app->createController('controlactivos')[0]; // Reemplaza 'controlador-id' con el ID de tu controlador
			// $metodo = $controller->limpiarCaracteresEspeciales('ñoño'); // Reemplaza 'nombreDelMetodo' con el nombre de tu método
			// echo "<pre>metodo ";print_r($metodo);

			// Ejemplo de llamada a un método en un metodo Yii2
			require_once '../models/Consultas.php';
			$miModelo = new \app\models\Consultas();

			$fecha_fin = date('Y-m-d');

			$mensaje_error = '<h2>ERRORES ACTUALIZACIÓN TRANSACCIONES ACTIVOS</h2>';
			$mensaje_error.= '<p>A continuación se relaciona los errores presentados en la actualización de las transacciones activos entre las fechas <b title="Fecha creación empresa"><em>'.$fecha_inicio.'</em></b> y <b><em>'.$fecha_fin.'</em></b> para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

			$sql = "
				SELECT 
					id_activo, codigo, nombre 
				FROM activo 
				-- WHERE id_activo IN (7996)
				GROUP BY nombre
			";
			$consulta = $this->db->consulta($sql);
			while($resultados = $this->db->fetch_array($consulta)){
				try {
					$parametros = [
						'aux_lista_activos' => $resultados['id_activo'],
						'aux_lista_activos_hijos' => null,
						'aux_lista_bodegas' => null,
						'aux_fecha_inicio' => $fecha_inicio,
						'aux_fecha_final' => $fecha_fin,
						'aux_criterio_calculo' => $this->params['criterio_calculo_defecto'],
					];

					$resultado = $miModelo->consultaTransaccionesBodegas($parametros);
					// echo "<pre>resultado ";print_r($resultado);
				}catch (Exception $e2) {
					// echo "<pre>";print_r( $e2 );
					$mensaje_error.='<li>No se pudo actualizar los movimientos del activo '.TRIM(strtoupper($resultados['codigo'])).' '.TRIM(strtoupper($resultados['nombre'])).'</li>';
				}
			}

			if($mensaje_error){
				$mensaje_error.='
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

				// echo $mensaje_error;die;

				$value['nombre_alerta'] = 'Actualización transacciones control activos';
				$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
				// $value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
				$this->sendMail($mensaje_error, $value);
			}

		  	echo "\n <br/> ".date('Y-m-d h:i:s')." Fin cron actualizar transacciones activosa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error actualizar transacciones activos\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    public function sendMail($miMensaje = null, $array_configuracion){
    	try{
			// echo "<pre>array_configuracion = ";print_r($array_configuracion);die;
			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->params['correo_envio_cron']['Servidor'], $this->params['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->params['correo_envio_cron']['Usuario'])
			->setPassword($this->params['correo_envio_cron']['Password']);

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo
			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo errores actualizar requisiciones SIESA\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_documentos();