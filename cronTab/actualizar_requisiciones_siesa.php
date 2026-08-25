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

	protected $id_empresa;
	protected $no_empresa;
	protected $id_usuario;
	protected $cod_requisicion;
	protected $cod_cotizacion;
	protected $cod_ordencompra;
	protected $cod_solicitudcompra;
	protected $cod_remision;
	protected $cod_factura;
	protected $cod_entradaalmacen;
	protected $cod_listasuministro;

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

    public function cargarCodigos(){
		$this->cod_requisicion = null;
		$this->cod_cotizacion = null;
		$this->cod_solicitudcompra = null;
		$this->cod_ordencompra = null;
		$this->cod_remision = null;
		$this->cod_factura = null;
		$this->cod_salidaalmacen = null;
		$this->cod_entradaalmacen = null;
		$this->cod_listasuministro = null;		

		$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
		$this->id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
		$this->no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
		$this->id_usuario = 1;

		$sql = "SELECT * FROM tipo_transaccion WHERE uso='PARTE' AND activate=1 AND id_empresa = $this->id_empresa";
		$consulta = $this->db->consulta($sql);
		while($resultados = $this->db->fetch_array($consulta)){ 
			// echo "<pre>";print_r($resultados);

			switch ($resultados['id_tipo_transaccion']) {
				case 1:
					$this->cod_requisicion = $resultados['codigo'];
					break;
				case 2:
					$this->cod_cotizacion = $resultados['codigo'];
					break;
				case 3:
					$this->cod_ordencompra = $resultados['codigo'];
					break;
				case 4:
					$this->cod_remision = $resultados['codigo'];
					break;
				case 7:
					$this->cod_factura = $resultados['codigo'];
					break;
				case 10:
					$this->cod_salidaalmacen = $resultados['codigo'];
					break;
				case 12:
					$this->cod_entradaalmacen = $resultados['codigo'];
					break;
				case 13:
					$this->cod_solicitudcompra = $resultados['codigo'];
					break;
				case 14:
					$this->cod_listasuministro = $resultados['codigo'];
					break;
			}
		}
	}

	/*
    Descripcion: metodo para consulta de las requisiciones siesa
    Editor: jsolano
    Fecha: 2022-07-25
	*/
    public function importar_documentos() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio actualizar requisiciones sistema siesa\n";

			if(isset($this->params['consumo_ws_siesa']) && !empty($this->params['consumo_ws_siesa'])){
				// Error en conexión
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL => $this->params['consumo_ws_siesa']['Ip'],
					CURLOPT_HEADER => true,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_TIMEOUT => 10,
					CURLOPT_CONNECTTIMEOUT => 10
					)
				);

				$headers = explode("\n", curl_exec($curl));
				curl_close($curl);
				sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
				//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
				$accepted_response = array( 200, 301, 302 );
				// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
				if(!in_array($httpcode, $accepted_response)) {
					mysqli_query($this->conexion, "ROLLBACK");
					die('Error en conexión a siesa.');
				}

				$this->cargarCodigos();

				$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));

				$id_estado = '3'; // estado cumplido

				// Consultar las requisiciones creadas en administremos
				$sql = "
					SELECT id_tipo_transaccion
					FROM `tipo_transaccion` 
					WHERE codigo = '$this->cod_requisicion' AND uso = 'PARTE' AND activate = 1 AND id_empresa = $this->id_empresa
				";
				$resultados = $this->db->fetch_array($this->db->consulta($sql));

				$sql = "
					SELECT `id_detalle_transaccion_parte`, `codigo_doc`, `orden_trabajo_id`
					FROM `detalle_transaccion_parte` 
					WHERE (id_tipo_transaccion = $resultados[0] AND detalle_transaccion_parte_padre_id IS NULL)
					AND (id_estado_documento_transaccion <> $id_estado)
					ORDER BY id_detalle_transaccion_parte DESC
					LIMIT 300
				";
				$consulta = $this->db->consulta($sql);
				while($resultados = $this->db->fetch_array($consulta)){
					// echo "<pre>resultados = ";print_r($resultados);
					try {
						$pvstrxmlParametros = "
							<Consulta>
								<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
								<IdConsulta>ROT4</IdConsulta>
								<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
								<Parametros>
									<p_cons>".$resultados['codigo_doc']."</p_cons>
									<p_ot>OTADMIN = #".$resultados['orden_trabajo_id']."</p_ot>
									<p_cia>".$this->params['consumo_ws_siesa']['IdCia']."</p_cia>
									<p_est>".$id_estado."</p_est>
									<p_idco>".$this->params['id_concepto_siesa']."</p_idco>
								</Parametros>
							</Consulta>
						";
						echo "<pre><hr>";print_r($pvstrxmlParametros);
						$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
					} catch (\Exception $sp) {
						echo "<pre>\n Error Consulta informacion\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
					}

					// echo "<pre>result = ";print_r($result); // die;
					if(isset($result->success) && $result->success == 0){
						return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
					}

					$data_result =  json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
					if(!empty($data_result['NewDataSet'])){
						$a = $data_result['NewDataSet']['Resultado'];
						// echo "<pre>a = ";print_r($a); // die;
						if($a){
							if(isset($a[0])){
								// echo '<pre>a[0] = ';print_r($a); // die;
								foreach($a AS $datarespuesta){
									$update = "
										UPDATE detalle_transaccion_parte 
											SET id_estado_documento_transaccion = $datarespuesta[f440_ind_estado], consecutivo_alterno = $datarespuesta[f440_consec_docto]
										WHERE id_detalle_transaccion_parte = $resultados[id_detalle_transaccion_parte]
									";
									echo '<pre>update = ';print_r($update); // die;
									$edicion = $this->db->consulta($update);
								}
							}else{
								// echo '<pre>a = ';print_r($a); // die;
								$update = "
									UPDATE detalle_transaccion_parte 
										SET id_estado_documento_transaccion = $a[f440_ind_estado], consecutivo_alterno = $a[f440_consec_docto]
									WHERE id_detalle_transaccion_parte = $resultados[id_detalle_transaccion_parte]
								";
								echo '<pre>update = ';print_r($update); // die;
								$edicion = $this->db->consulta($update);
							}
						}
					}else{
						// Si no fue encontrado documento en siesa
						echo "DOCUMENTO ID_DETALLE_TRANSACCION_PARTE : $resultados[id_detalle_transaccion_parte] Y CODIGO_DOC : $resultados[codigo_doc] NO ENCONTRADO.<hr/>";
						$update = "
							UPDATE detalle_transaccion_parte 
								SET id_estado_documento_transaccion = $id_estado, consecutivo_alterno = null
							WHERE id_detalle_transaccion_parte = $resultados[id_detalle_transaccion_parte]
						";
						// echo '<pre>update = ';print_r($update); // die;
					}
				}
			}

		  	echo "\Fin cron actualizar requisiciones sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error actualizar requisiciones sistema siesa\n" . $e->errorMessage() . "\n";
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