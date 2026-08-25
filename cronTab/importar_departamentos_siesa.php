<?php
/*
* @author jjsolano
* @date 2023-08-30
* @descripcion: importar departamentos sistema siesa
*/
class importacion {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta departamentos
    Editor: jjsolano
    Fecha: 2023-08-31
	*/
    public function importar_departamentos() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio importar departamentos sistema siesa\n";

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
					die('Error en conexión a siesa.');
				}

				$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
				$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
				$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
				$id_usuario = 1;

				$array_errores_archivo = [];
				$codigo_departamento = '%';
				// $codigo_departamento = '484'; //existe
				$parametros = "
					<p_cod>".TRIM($codigo_departamento)."</p_cod>
				";
				// die("<pre>".$parametros);
				try {
					$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$pvstrxmlParametros = "
						<Consulta>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
							<IdConsulta>DEPARTAMENTOS</IdConsulta>
							<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
							<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
							<Parametros>
								".$parametros."
							</Parametros>
						</Consulta>
					";
					// echo "<pre>";print_r($pvstrxmlParametros);die('termina');
					$resp = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros))->EjecutarConsultaXMLResult->any;
				} catch (\Exception $sp) {
					echo "<pre>\n Error Consulta informacion\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
				}

				$resp = json_decode(json_encode((array) simplexml_load_string($resp)),1)['NewDataSet']['Resultado'];
				// echo "<pre>resp = ";print_r($resp);die('termina');
				if($resp[0]){
					// echo "<pre>varios = ";print_r($resp);die;
					foreach($resp AS $data){
						$valido = 1;
						$sql = "SELECT max(id_pais) AS id_pais FROM pais WHERE codigo = '".TRIM($data['f012_id_pais'])."'";
						$id_pais = $this->db->fetch_array($this->db->consulta($sql))['id_pais'];
						if(!$id_pais){
							$valido = 0;
							$array_errores_archivo[] = 'El pais con código <em class = "text-danger"><u>'.TRIM($data['f012_id_pais']).'</u></em> no existe en administremos.';
						}

						if($valido == 1){
							$data['f012_id_pais'] = $id_pais;

							// validar que departamento no existe en administremos
							$sql = "SELECT max(id_departamento) AS id_departamento FROM departamento WHERE codigo = '".TRIM($data['f012_id'])."' AND id_pais = '".TRIM($data['f012_id_pais'])."'";
							// echo "<pre>".$sql;
							$id_departamento = $this->db->fetch_array($this->db->consulta($sql))['id_departamento'];

							// echo '<br/>id_departamento = '.TRIM($data['f012_id']);
							if(!$id_departamento){
								// echo "\n Departamento no existente";
								$this->insertarDepartamento($data, $id_usuario, $id_empresa);
							} else{
								// echo "\n Departamento existente";
								$this->editarDepartamento($data, $id_usuario, $id_empresa);
							}
						}
					}

					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						// echo "<pre>";print_r($array_errores_archivo);die;
						$mensaje = '<h2>ERRORES IMPORTACIÓN DEPARTAMENTOS SISTEMA SIESA</h2>';
						$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los departamentos consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

						foreach($array_errores_archivo AS $data_error){
							$mensaje.= '<li><label>'.$data_error.'</label></li>';
						}

						$mensaje.='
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

						// echo $mensaje;die;

						$value['nombre_alerta'] = 'Importación departamentos SIESA';
						$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
						// $value['destinatarios']['ricardo.montoya@sao6.com.co'] = 'Ricardo Montoya';
						// $value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
						// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';
						$this->sendMail($mensaje, $value);
						echo "<br>____________________________________________________________________________________________________________________</br>";
					}
				}else{
					// echo "<pre>uni = ";print_r($resp); // die;
					if($resp){
						$valido = 1;
						$sql = "SELECT max(id_pais) AS id_pais FROM pais WHERE codigo = '".TRIM($resp['f012_id_pais'])."'";
						$id_pais = $this->db->fetch_array($this->db->consulta($sql))['id_pais'];
						if(!$id_pais){
							$valido = 0;
							$array_errores_archivo[] = 'El pais con código <em class = "text-danger"><u>'.TRIM($resp['f012_id_pais']).'</u></em> no existe en administremos.';
						}

						if($valido == 1){
							$resp['f012_id_pais'] = $id_pais;

							// validar que departamento no existe en administremos
							$sql = "SELECT max(id_departamento) AS id_departamento FROM departamento WHERE codigo = '".TRIM($resp['f012_id'])."' AND id_pais = '".TRIM($resp['f012_id_pais'])."'";
							// echo "<pre>".$sql;
							$id_departamento = $this->db->fetch_array($this->db->consulta($sql))['id_departamento'];
							if(!$id_departamento){
								// echo "\n Departamento no existente";
								$this->insertarDepartamento($resp, $id_usuario, $id_empresa);
							}else{
								// echo "\n departamento existente";
								$this->editarDepartamento($resp, $id_usuario, $id_empresa);
							}
						}

						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							// echo "<pre>";print_r($array_errores_archivo);die;
							$mensaje = '<h2>ERRORES IMPORTACIÓN DEPARTAMENTOS SISTEMA SIESA</h2>';
							$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los departamentos consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

							foreach($array_errores_archivo AS $data_error){
								$mensaje.= '<li><label>'.$data_error.'</label></li>';
							}

							$mensaje.='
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

							// echo $mensaje;die;

							$value['nombre_alerta'] = 'Importación departamentos SIESA';
							$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
							// $value['destinatarios']['ricardo.montoya@sao6.com.co'] = 'Ricardo Montoya';
							// $value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
							// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';
							$this->sendMail($mensaje, $value);
							echo "<br>____________________________________________________________________________________________________________________</br>";
						}
					}
				}
			}

		  	echo "\n Fin cron importar departamentos sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Importar departamentos sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function insertarDepartamento($resp, $id_usuario, $id_empresa){
    	try{
			// echo "<pre>insert resp = ";print_r($resp); // die;
			$insert = "
				INSERT INTO departamento (
					codigo
					,nombre
					,usuario_id
					,fecha_creacion
					,activate
					,id_pais
					,id_empresa
				) VALUES (
					'".TRIM($resp['f012_id'])."' -- codigo - IN varchar(6)
					,'".TRIM(utf8_decode($resp['f012_descripcion']))."-UNOE' -- nombre - IN varchar(255)
					,'".$id_usuario."' -- usuario_id - IN int(11)
					,'".date('Y-m-d H:i:s')."' -- fecha_creacion - IN timestamp
					,1  -- activate - IN tinyint(1)
					,'".TRIM($resp['f012_id_pais'])."'  -- id_pais - IN int(11)
					,'".$id_empresa."'  -- id_empresa - IN int(11)
				)
			";
			// echo"<pre>";echo $insert."</pre><br>\n";
			$insercion = $this->db->consulta($insert);
		}catch (Exception $e) {
			echo "<pre>";print_r($e->errorMessage());
			echo "\n Error proceso inserción departamentos\n" . $e->errorMessage() . "\n";
		}
	}

	private function editarDepartamento($resp, $id_usuario, $id_empresa){
    	try{
			// echo "<pre>update resp = ";print_r($resp); // die;
			$update = "
				UPDATE departamento 
				SET
					codigo = '".TRIM($resp['f012_id'])."'
					,nombre = '".TRIM(utf8_decode($resp['f012_descripcion']))."-UNOE'
					,usuario_id = '".$id_usuario."'
					,fecha_creacion = '".date('Y-m-d H:i:s')."'
					,activate = 1
					,id_empresa = '".$id_empresa."'
				WHERE codigo = '".TRIM($resp['f012_id'])."' AND id_pais = '".TRIM($resp['f012_id_pais'])."'";
			// echo"<pre>";echo $update."</pre><br>\n";
			$edicion = $this->db->consulta($update);
		}catch (Exception $e) {
			echo "\n Error proceso edición departamentos sistema siesa\n" . $e->errorMessage() . "\n";
		}
	}

    public function sendMail($miMensaje = null, $array_configuracion){
    	try{
			// echo "<pre>miMensaje = ";print_r($miMensaje);die;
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
		    echo "\n Error envio correo errores importación de departamentos SIESA\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_departamentos();