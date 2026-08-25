<?php
/*
* @author jjsolano
* @date 2023-08-29
* @descripcion: importar unidades medida sistema siesa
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
    Descripcion: metodo para consulta unidades medida
    Editor: jjsolano
    Fecha: 2023-08-29
	*/
    public function importar_unidadmedida() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio importar unidades medida sistema siesa\n";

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

				$sql = "SELECT id_area FROM area WHERE id_area = 1";
				$id_area = $this->db->fetch_array($this->db->consulta($sql))['id_area'];

				$array_errores_archivo = [];
				$codigo_unidadmedida = '%'; //existe
				// $codigo_unidadmedida = 'trro';
					$parametros = "
						<p_id>".$this->params['consumo_ws_siesa']['IdCia']."</p_id>
						<p_cod>".TRIM($codigo_unidadmedida)."</p_cod>
					";
				// die("<pre>".$parametros);
				try {
					$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$pvstrxmlParametros = "
						<Consulta>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
							<IdConsulta>UNIDADESMEDIDA</IdConsulta>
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
						// validar que unidad medida no existe en administremos
						$sql = "SELECT max(id_sistema_medida) AS id_sistema_medida FROM sistema_medida WHERE codigo = '".TRIM($data['f101_id'])."'";
						$id_sistema_medida = $this->db->fetch_array($this->db->consulta($sql))['id_sistema_medida'];
						// echo '<br/>sistema_medida = '.TRIM($data['f200_nit']);
						if(!$id_sistema_medida){
							// echo "\n unidad medida no existente";
							$this->insertarUnidadmedida($data, $id_usuario, $id_area, $id_empresa);
						} else{
							// echo "\n unidad medida existente";
							$this->editarUnidadmedida($data, $id_usuario, $id_area, $id_empresa);
						}
					}

					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						// echo "<pre>";print_r($array_errores_archivo);die;
						$mensaje = '<h2>ERRORES IMPORTACIÓN UNIDADES MEDIDA SISTEMA SIESA</h2>';
						$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los unidades medida consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

						$value['nombre_alerta'] = 'Importación unidades medida SIESA';
						$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
						// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';
						$this->sendMail($mensaje, $value);
						echo "<br>____________________________________________________________________________________________________________________</br>";
					}
				}else{
					// echo "<pre>uni = ";print_r($resp);die;
					if($resp){
						// validar que unidad medida no existe en administremos
						$sql = "SELECT max(id_sistema_medida) AS id_sistema_medida FROM sistema_medida WHERE codigo = '".TRIM($resp['f101_id'])."'";
						$id_sistema_medida = $this->db->fetch_array($this->db->consulta($sql))['id_sistema_medida'];
						if(!$id_sistema_medida){
							// echo "\n unidad medida no existente";
							$this->insertarUnidadmedida($resp, $id_usuario, $id_area, $id_empresa);
						}else{
							// echo "\n unidad medida existente";
							$this->editarUnidadmedida($resp, $id_usuario, $id_area, $id_empresa);
						}

						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							// echo "<pre>";print_r($array_errores_archivo);die;
							$mensaje = '<h2>ERRORES IMPORTACIÓN UNIDADES MEDIDA SISTEMA SIESA</h2>';
							$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los unidades medida consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

							$value['nombre_alerta'] = 'Importación unidades medida SIESA';
							$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
							// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';
							$this->sendMail($mensaje, $value);
							echo "<br>____________________________________________________________________________________________________________________</br>";
						}
					}
				}
			}

		  	echo "\n Fin cron importar unidades medida sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Importar unidades medida sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function insertarUnidadmedida($resp, $id_usuario, $id_area, $id_empresa){
    	try{
			// echo "<pre>insert resp = ";print_r($resp);
			$insert = "
				INSERT INTO sistema_medida (
				  codigo
				  ,nombre
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				  ,id_empresa
				  ,sistema_medida_padre_id
				  ,tipo
				) VALUES (
					'".TRIM($resp['f101_id'])."' -- codigo - IN varchar(6)
					,'".TRIM(utf8_decode($resp['f101_descripcion']))."-UNOE' -- nombre - IN varchar(255)
					,'".$id_usuario."' -- usuario_id - IN int(11)
					,'".str_replace('T', ' ', substr(TRIM($resp['f101_ts']), 0 , 19))."' -- fecha_creacion - IN timestamp
					,'".TRIM($resp['f101_ind_estado'])."' -- activate - IN tinyint(1)
					,'".$id_empresa."' -- id_empresa - IN int(11)
					,NULL	-- sistema_medida_padre_id - IN int(11)
					,'U' -- tipo - IN varchar(50)
				)
			";
			// echo"<pre>";echo $insert."</pre><br>\n";// die;
			$insercion = $this->db->consulta($insert);
		}catch (Exception $e) {
			echo "<pre>";print_r($e->errorMessage());
			echo "\n Error proceso inserción unidades medida\n" . $e->errorMessage() . "\n";
		}
	}

	private function editarUnidadmedida($resp, $id_usuario, $id_area, $id_empresa){
    	try{
			// echo "<pre>update resp = ";print_r($resp);
			$update = "
				UPDATE sistema_medida 
				SET
				  codigo = '".TRIM($resp['f101_id'])."'
				  ,nombre = '".TRIM(utf8_decode($resp['f101_descripcion']))."-UNOE'
				  ,usuario_id = '".$id_usuario."'
				  ,fecha_creacion = '".str_replace('T', ' ', substr(TRIM($resp['f101_ts']), 0 , 19))."'
				  ,activate = '".TRIM($resp['f101_ind_estado'])."'
				  ,id_empresa = '".$id_empresa."'
				  ,tipo = 'U'
				WHERE codigo = '".TRIM($resp['f101_id'])."'";
			// echo"<pre>";echo $update."</pre><br>\n";die;
			$edicion = $this->db->consulta($update);
		}catch (Exception $e) {
			echo "\n Error proceso edición unidades medida sistema siesa\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error envio correo errores importación de unidades medida SIESA\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_unidadmedida();