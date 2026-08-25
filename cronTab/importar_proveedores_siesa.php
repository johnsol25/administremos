<?php
/*
* @author jjsolano
* @date 2023-11-17
* @descripcion: importar proveedores sistema siesa
*/
class importacion {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
		// ini_set('display_errors', 1);
		// ini_set('display_startup_errors', 1);
		// error_reporting(E_ALL);		




    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta proveedores
    Editor: jjsolano
    Fecha: 2023-08-31
	*/
    public function importar_proveedores() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio importar proveedores sistema siesa\n";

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
				$nit = '%';
				try {
					$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'],
						array(
							'wsdl_cache' => 0
							, 'trace' => true
							, "exceptions" => true
							, 'cache_wsdl' => WSDL_CACHE_NONE
							, 'connection_timeout' => 5000
							, 'compression'   => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
						)
					);
					$pvstrxmlParametros = "
						<Consulta>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
							<IdConsulta>PROVEEDORES</IdConsulta>
							<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
							<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
							<Parametros>
								<p_cia>".$this->params['consumo_ws_siesa']['IdCia']."</p_cia>
								<p_est>%</p_est>
								<p_doc>".TRIM($nit)."</p_doc>
							</Parametros>
						</Consulta>
					";
					// echo "<pre>";print_r($pvstrxmlParametros);// die('termina');
					$resp = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros))->EjecutarConsultaXMLResult->any;
				} catch (\Exception $sp) {
					echo "<pre>\n Error Consulta informacion\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
				}

				$resp = json_decode(json_encode((array) simplexml_load_string($resp)),1)['NewDataSet']['Resultado'];
				// echo "<pre>resp = ";print_r($resp);//die('termina');
				if($resp[0]){
					// echo "<pre>varios = ";print_r($resp); die;
					foreach($resp AS $data){
						$valido = 1;
						$sql = "
							SELECT max(id_departamento) AS id_departamento 
							FROM departamento 
							WHERE codigo = '".TRIM($data['f015_id_depto'])."'
							AND id_pais = (SELECT id_pais FROM pais WHERE TRIM(codigo) = '".TRIM($data['f015_id_pais'])."')
						";
						$id_departamento = $this->db->fetch_array($this->db->consulta($sql))['id_departamento'];
						if(!$id_departamento){
							$valido = 0;
							$array_errores_archivo[] = 'El departamento con código <em class = "text-danger"><u>"'.TRIM($data['f015_id_depto']).'"</u></em> dado en el proveedor <em>'.TRIM($data['f200_nit']).'</em> no existe en administremos.';					
						}

						$sql = "
							SELECT id_ciudad 
							FROM `ciudad` 
							INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
							INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
							WHERE pais.codigo='".TRIM($data['f015_id_pais'])."' 
							AND departamento.codigo='".TRIM($data['f015_id_depto'])."' 
							AND ciudad.codigo='".TRIM($data['f015_id_depto']).TRIM($data['f015_id_ciudad'])."'
						";
						$data['f015_id_ciudad'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
						if(!$data['f015_id_ciudad']){
							$valido = 0;
							$array_errores_archivo[] = 'La ciudad con código <em class = "text-danger"><u>"'.TRIM($data['f015_id_ciudad']).'"</u></em> dado en el proveedor <em>'.TRIM($data['f200_nit']).'</em> no existe en administremos.';
						}

						if($valido == 1){
							// validar que proveedor no existe en administremos
							$sql = "
								SELECT id_proveedor 
								FROM proveedor 
								WHERE id_tributaria = '".TRIM($data['f200_nit'])."'
							";
							$id_proveedor = $this->db->fetch_array($this->db->consulta($sql))['id_proveedor'];
							// echo '<br/>id_proveedor = '.TRIM($data['codigo']);die;
							if(!$id_proveedor){
								// echo "\n Proveedor no existente";
								$this->insertarProveedor($data, $id_usuario, $id_empresa);
							} else{
								// echo "\n Proveedor existente";
								$this->editarProveedor($data, $id_usuario,  $id_empresa);
							}
						}
					}

					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						// echo "<pre>";print_r($array_errores_archivo);die;
						$mensaje = '<h2>ERRORES IMPORTACIÓN PROVEEEDORES SISTEMA SIESA</h2>';
						$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de las proveedores consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

						$value['nombre_alerta'] = 'Importación proveedores SIESA';
						$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
						// $value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
						$this->sendMail($mensaje, $value);
						echo "<br>____________________________________________________________________________________________________________________</br>";
					}
				}else{
					// echo "<pre>uni = ";print_r($resp);  die;
					if($resp){
						$valido = 1;
						$sql = "
							SELECT max(id_departamento) AS id_departamento 
							FROM departamento 
							WHERE codigo = '".TRIM($resp['f015_id_depto'])."'
							AND id_pais = (SELECT id_pais FROM pais WHERE TRIM(codigo) = '".TRIM($resp['f015_id_pais'])."')
						";
						$id_departamento = $this->db->fetch_array($this->db->consulta($sql))['id_departamento'];
						if(!$id_departamento){
							$valido = 0;
							$array_errores_archivo[] = 'El departamento con código <em class = "text-danger"><u>'.TRIM($resp['f013_id_depto']).'</u></em> dado en el proveedor <em>'.TRIM($nit).'</em> no existe en administremos.';
						}

						$sql = "
							SELECT id_ciudad 
							FROM `ciudad` 
							INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
							INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
							WHERE pais.codigo='".TRIM($resp['f015_id_pais'])."' 
							AND departamento.codigo='".TRIM($resp['f015_id_depto'])."' 
							AND ciudad.codigo='".TRIM($resp['f015_id_depto']).TRIM($resp['f015_id_ciudad'])."'
						";
						$resp['f015_id_ciudad'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
						if(!$resp['f015_id_ciudad']){
							$valido = 0;
							$array_errores_archivo[] = 'La ciudad con código <em class = "text-danger"><u>'.TRIM($resp['f015_id_ciudad']).'</u></em> dado en el proveedor <em>'.TRIM($nit).'</em> no existe en administremos.';
						}

						if($valido == 1){
							// validar que proveedor no existe en administremos
							$sql = "
								SELECT id_proveedor 
								FROM proveedor 
								WHERE id_tributaria = '".TRIM($resp['f200_nit'])."'	
							";
							$id_proveedor = $this->db->fetch_array($this->db->consulta($sql))['id_proveedor'];
							if(!$id_proveedor){
								// echo "\n Proveedor no existente";
								$this->insertarProveedor($resp, $id_usuario, $id_empresa);
							}else{
								echo "\n Proveedor existente";
								$this->editarProveedor($resp, $id_usuario, $id_empresa);
							}
						}

						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							// echo "<pre>";print_r($array_errores_archivo);die;
							$mensaje = '<h2>ERRORES IMPORTACIÓN PROVEEDORES SISTEMA SIESA</h2>';
							$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los proveedores consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

							$value['nombre_alerta'] = 'Importación proveedores SIESA';
							$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
							// $value['destinatarios']['ricardo.montoya@sao6.com.co'] = 'Ricardo Montoya';
							// $value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
							$this->sendMail($mensaje, $value);
							echo "<br>____________________________________________________________________________________________________________________</br>";
						}
					}
				}
			}

		  	echo "\n Fin cron importar proveedores sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Importar proveedores sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function insertarProveedor($resp, $id_usuario, $id_empresa){
    	try{
			// echo "<pre>insert resp = ";print_r($resp); // die;
			// echo "<pre>";
			// print_r($resp);
			// print_r($resp['f015_fax']); // die;
			// echo "<br/>insert resp = ".count($resp['f015_fax']);

			if(is_array($resp['f015_telefono'])){
				if(count($resp['f015_telefono'] ?? []) > 0){
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				}else{
					$f015_telefono = null;
				}
			}else{
				if(is_numeric($resp['f015_telefono']))
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				else
					$f015_telefono = null;
			}

			if(is_array($resp['f015_fax'])){
				if(count($resp['f015_fax'] ?? []) > 0){
					$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
				}else{
					$f015_fax = null;
				}
			}else{
				$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
			}

			if(is_array($resp['f015_cod_postal'])){
				if(count($resp['f015_cod_postal'] ?? []) > 0){
					$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
				}else{
					$f015_cod_postal = '';
				}
			}else{
				$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
			}

			if(is_array($resp['direccion'])){
				if(count($resp['direccion'] ?? []) > 0){
					$direccion = TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion = '-';
				}
			}else{
				$direccion = TRIM(utf8_decode($resp['direccion']));
			}

			if(is_array($resp['f015_email'])){
				if(count($resp['f015_email'] ?? []) > 0){
					$f015_email = TRIM(utf8_decode($resp['f015_email']));
				}else{
					$f015_email = null;
				}
			}else{
				$f015_email = TRIM(utf8_decode($resp['f015_email']));
			}

			$insert = "
				INSERT INTO proveedor(
				  codigo
				  ,descripcion
				  ,observaciones
				  ,tipo
				  ,id_tributaria
				  ,calificacion
				  ,celular
				  ,telefono
				  ,fax
				  ,apartado_postal
				  ,direccion
				  ,correo_electronico
				  ,productos_servicios
				  ,fecha_creacion
				  ,usuario_id
				  ,activate
				  ,id_ciudad
				  ,id_empresa
				) VALUES (
				  '".TRIM(utf8_decode($resp['codigo']))."'  -- codigo - IN varchar(50)
				  ,'".mb_convert_encoding(($resp['descripcion']), 'UTF-8', 'auto')."-UNOE' -- descripcion - IN varchar(255)
				  ,''  -- observaciones - IN text
				  ,'".mb_convert_encoding(($resp['nombre_comercial']), 'UTF-8', 'auto')."'  -- tipo - IN varchar(50)
				  ,'".TRIM(utf8_decode($resp['f200_nit']))."'  -- id_tributaria - IN varchar(20)
				  ,0   -- calificacion - IN int(11)
				  ,'".str_replace(' ','',$resp['f015_celular'])."' -- celular - IN bigint(10)
				  ,'".$f015_telefono."'   -- telefono - IN int(11)
				  ,'".$f015_fax."'  -- fax - IN varchar(50)
				  ,'".$f015_cod_postal."'  -- apartado_postal - IN varchar(50)
				  ,'".$direccion."' -- direccion - IN varchar(50)
				  ,'".$f015_email."'  -- correo_electronico - IN varchar(255)
				  ,'Productos y Servicios' -- productos_servicios - IN varchar(50)
				  ,'".date('Y-m-d H:i:s')."' -- fecha_creacion - IN timestamp
				  ,'".$id_usuario."' -- usuario_id - IN int(11)
				  ,'".TRIM(utf8_decode($resp['estado']))."' -- activate - IN tinyint(1)
				  ,'".TRIM(utf8_decode($resp['f015_id_ciudad']))."' -- id_ciudad - IN int(11)
				  ,'".$id_empresa."' -- id_empresa - IN int(11)
				)
			";
			// echo"<pre>";echo $insert."</pre><br>\n"; // die;
			// $insercion = $this->db->consulta($insert);

			if(is_array($resp['nombre_contacto'])){
				$count = count($resp['nombre_contacto'] ?? []);
			}else{
				if($resp['nombre_contacto']){
					$count = 1;
				}
			}

			if($count>0){
				if(is_array($resp['correo_contacto'])){
					if(count($resp['correo_contacto'] ?? []) > 0){
						$correo_contacto = TRIM(utf8_decode($resp['correo_contacto']));
					}else{
						$correo_contacto = null;
					}
				}else{
					$correo_contacto = TRIM(utf8_decode($resp['correo_contacto']));
				}

				if(is_array($resp['telefono_contacto'])){
					if(count($resp['telefono_contacto'] ?? []) > 0){
						$telefono_contacto = TRIM(utf8_decode($resp['telefono_contacto']));
					}else{
						$telefono_contacto = null;
					}
				}else{
					$telefono_contacto = TRIM(utf8_decode($resp['telefono_contacto']));
				}

				$sql = "SELECT max(id_proveedor) AS id_proveedor FROM proveedor WHERE codigo = '".TRIM($resp['codigo'])."'";
				$id_proveedor = $this->db->fetch_array($this->db->consulta($sql))['id_proveedor'];

				$insertContacto = "
					INSERT INTO contacto_proveedor(
					  area
					  ,nombre
					  ,cargo
					  ,telefono
					  ,correo_electronico
					  ,usuario_id
					  ,fecha_creacion
					  ,activate
					  ,id_proveedor
					) VALUES (
					  '".TRIM(utf8_decode($resp['area_contacto']))."' -- area - IN varchar(50)
					  ,'".mb_convert_encoding(($resp['nombre_contacto']), 'UTF-8', 'auto')."' -- nombre - IN varchar(255)
					  ,'".TRIM(utf8_decode($resp['cargo_contacto']))."' -- cargo - IN varchar(50)
					  ,'".$telefono_contacto."' -- telefono - IN varchar(255)
					  ,'".$correo_contacto ."'  -- correo_electronico - IN varchar(255)
					  ,'".$id_usuario."' -- usuario_id - IN int(11)
					  ,'".date('Y-m-d H:i:s')."' -- fecha_creacion - IN timestamp
					  ,'".TRIM(utf8_decode($resp['estado']))."' -- activate - IN tinyint(1)
					  ,".$id_proveedor." -- id_proveedor - IN int(11)
					)
				";
				// echo"<pre>";echo $insertContacto."</pre><br>\n"; // die;
				// $insercion = $this->db->consulta($insertContacto);
			}
		}catch (Exception $e) {
			echo "<pre>";print_r($e->errorMessage());
			echo "\n Error proceso inserción proveedores\n" . $e->errorMessage() . "\n";
		}
	}

	private function editarProveedor($resp, $id_usuario, $id_empresa){
    	try{
			// echo "<pre>update resp = ";print_r($resp); // die;
			
			if(is_array($resp['f015_telefono'])){
				if(count($resp['f015_telefono'] ?? []) > 0 && is_numeric($resp['f015_telefono'])){
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				}else{
					$f015_telefono = null;
				}
			}else{
				if(is_numeric($resp['f015_telefono']))
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				else
					$f015_telefono = null;
			}

			if(is_array($resp['f015_fax'])){
				if(count($resp['f015_fax'] ?? []) > 0){
					$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
				}else{
					$f015_fax = null;
				}
			}else{
				$f015_fax = TRIM(utf8_decode($resp['f015_fax']));
			}

			if(is_array($resp['f015_cod_postal'])){
				if(count($resp['f015_cod_postal'] ?? []) > 0){
					$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
				}else{
					$f015_cod_postal = '';
				}
			}else{
				$f015_cod_postal = TRIM(utf8_decode($resp['f015_cod_postal']));
			}

			if(is_array($resp['direccion'])){
				if(count($resp['direccion'] ?? []) > 0){
					$direccion = TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion = '-';
				}
			}else{
				$direccion = TRIM(utf8_decode($resp['direccion']));
			}

			if(is_array($resp['f015_email'])){
				if(count($resp['f015_email'] ?? []) > 0){
					$f015_email = TRIM(utf8_decode($resp['f015_email']));
				}else{
					$f015_email = null;
				}
			}else{
				$f015_email = TRIM(utf8_decode($resp['f015_email']));
			}

			$update = "
				UPDATE proveedor 
				SET
					codigo = '".TRIM(utf8_decode($resp['codigo']))."'
					,descripcion = '".mb_convert_encoding(($resp['descripcion']), 'UTF-8', 'auto')."-UNOE'
					,tipo = '".mb_convert_encoding(($resp['nombre_comercial']), 'UTF-8', 'auto')."'
					,celular = '".str_replace(' ','',$resp['f015_celular'])."'
					,telefono = '".$f015_telefono."'
					,fax = '".$f015_fax."'
					,apartado_postal = '".$f015_cod_postal."'
					,direccion = '".$direccion."'
					,correo_electronico = '".$f015_email."'
					,activate = '".TRIM(utf8_decode($resp['estado']))."'
					,id_ciudad = '".TRIM(utf8_decode($resp['f015_id_ciudad']))."'
				WHERE id_tributaria = '".TRIM(utf8_decode($resp['codigo']))."' AND id_empresa = '".$id_empresa."'
			";
			// echo"<pre>";echo $update."</pre><br>\n"; // die;
			$edicion = $this->db->consulta($update);
		}catch (Exception $e) {
			echo "\n Error proceso edición proveedores sistema siesa\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error envio correo errores importación de proveedores SIESA\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_proveedores();