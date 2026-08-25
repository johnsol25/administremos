<?php
/*
* @author jsolano
* @date 2022-04-26
* @descripcion: importar empleados sistema siesa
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
    Descripcion: metodo para consulta de las novedades reportadas
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function importar_empleados() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio importar empleados sistema siesa\n";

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
				$identificacion = '%';
				// $identificacion = '1082686120'; //existe
				$parametros = "
					<p_id>".$this->params['consumo_ws_siesa']['IdCia']."</p_id>
					<p_doc>".TRIM($identificacion)."</p_doc>
				";
				// die("<pre>".$parametros);
				try {
					$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$pvstrxmlParametros = "
						<Consulta>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
							<IdConsulta>EMPLEADOS</IdConsulta>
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

				// echo "<pre>resp = ";print_r($resp);die('termina');
				$resp = json_decode(json_encode((array) simplexml_load_string($resp)),1)['NewDataSet']['Resultado'];
				// echo "<pre>resp = ";print_r($resp);die;
				if($resp[0]){
					// echo "<pre>varios = ";print_r($resp);die;
					foreach($resp AS $data){
						// echo "<pre>data = ";print_r($data);  die;
						if($data['genero'] == 0){
							$data['genero'] = 1;
						}else{
							if($data['genero'] == 1){
								$data['genero'] = 1;
							}else{
								$data['genero'] = 3;
							}
						}

						switch($data['f200_id_tipo_ident']){
							case 'C':
								$data['f200_id_tipo_ident'] = 0;
							// break;
							// case 'CE':
								// $data['f200_id_tipo_ident'] = 1;
							// break;
							// case 'NIT':
								// $data['f200_id_tipo_ident'] = 1;
							// break;
						}

						$data['id_empresa'] = $id_empresa;
						$data['id_usuario'] = $id_usuario;
						$data['id_categoria_licencia'] = 'NULL';
						$data['id_tipo_contrato'] = 'NULL';
						$data['nro_contrato_actual'] = 'NULL';
						$data['id_estado_civil'] = 'NULL';
						$data['id_grupo_sanguineo'] = 'NULL';
						$data['id_grupo_trabajo'] = 1;	// por defecto porque ese dato no existe en la integracion
						// // $data['codigo_nomina'] = 'D';
						// // $data['ccosto'] = '8260';
						// // $data['c0540_id_nivel_educativo'] = 'EDUMED';
						// $data['c0540_id_ciudad_exp_identif'] = 'sttu';
						// $data['c0540_id_ciudad_nacimiento'] = 'MIAM';
						// $data['cargo'] = 'LAVADO';

						$valido = 1;
						if($data['codigo_nomina']){
							$sql = "SELECT id_tipo_nomina FROM tipo_nomina WHERE codigo = '".TRIM($data['codigo_nomina'])."'";
							$data['id_tipo_nomina'] = $this->db->fetch_array($this->db->consulta($sql))['id_tipo_nomina'];
							if(!$data['id_tipo_nomina']){
								$valido = 0;
								$array_errores_archivo[] = 'El tipo de nómina <em class = "text-danger"><u>'.TRIM($data['codigo_nomina']).'</u></em> no existe en administremos.';
							}
						}

						if($data['ccosto']){
							$sql = "SELECT id_ubicacion FROM ubicacion WHERE codigo = '".TRIM($data['ccosto'])."'";
							$data['id_ubicacion'] = $this->db->fetch_array($this->db->consulta($sql))['id_ubicacion'];
							if(!$data['id_ubicacion']){
								$valido = 0;
								$array_errores_archivo[] = 'El centro costo <em class = "text-danger"><u>'.TRIM($data['ccosto']).'</u></em> no existe en administremos.';
							}
						}

						if($data['c0540_ind_estado_civil']){
							$sql = "SELECT id_estado_civil FROM estado_civil WHERE codigo = '".TRIM($data['c0540_ind_estado_civil'])."'";
							$data['id_estado_civil'] = $this->db->fetch_array($this->db->consulta($sql))['id_estado_civil'];
							if(!$data['id_estado_civil']){
								$valido = 0;
								$array_errores_archivo[] = 'El estado civil <em class = "text-danger"><u>'.TRIM($data['c0540_ind_estado_civil']).'</u></em> no existe en administremos.';
							}
						}

						if($data['c0540_id_nivel_educativo']){
							$sql = "SELECT id_nivel_educativo FROM nivel_educativo WHERE codigo = '".TRIM($data['c0540_id_nivel_educativo'])."'";
							$data['id_nivel_educativo'] = $this->db->fetch_array($this->db->consulta($sql))['id_nivel_educativo'];
							if(!$data['id_nivel_educativo']){
								$valido = 0;
								$array_errores_archivo[] = 'El nivel educativo <em class = "text-danger"><u>'.TRIM($data['c0540_id_nivel_educativo']).'</u></em> no existe en administremos.';
							}
						}

						if($data['c0540_id_ciudad_exp_identif']){
							$sql = "
								SELECT id_ciudad 
								FROM `ciudad` 
								INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
								INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
								WHERE pais.codigo='".TRIM($data['c0540_id_pais_exp_identif'])."' 
								AND departamento.codigo='".TRIM($data['c0540_id_depto_exp_identif'])."' 
								AND ciudad.codigo='".TRIM($data['c0540_id_depto_exp_identif']).TRIM($data['c0540_id_ciudad_exp_identif'])."'
							";
							$data['id_ciudad_expedicion'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
							if(!$data['id_ciudad_expedicion']){
								$valido = 0;
								$array_errores_archivo['Exp'.TRIM($data['c0540_id_ciudad_exp_identif'])] = 'La ciudad de expedicion <em class = "text-danger"><u>'.TRIM($data['c0540_id_ciudad_exp_identif']).'</u></em> del sistema SIESA. No existe en administremos.';
							}
						}
						// else{
							// $valido = 0;
							// $array_errores_archivo['Exp'.TRIM($data['f200_nit'])] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.TRIM($data['f200_nit']).'</u></em> no tiene ciudad de expedición.';
						// }

						if($data['c0540_id_ciudad_nacimiento']){
							$sql = "
								SELECT id_ciudad 
								FROM `ciudad` 
								INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
								INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
								WHERE pais.codigo='".TRIM($data['c0540_id_pais_nacimiento'])."' 
								AND departamento.codigo='".TRIM($data['c0540_id_depto_nacimiento'])."' 
								AND ciudad.codigo='".TRIM($data['c0540_id_depto_nacimiento']).TRIM($data['c0540_id_ciudad_nacimiento'])."'
							";
							$data['id_ciudad_nacimiento'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
							if(!$data['id_ciudad_nacimiento']){
								$valido = 0;
								$array_errores_archivo['Nac'.TRIM($data['c0540_id_ciudad_nacimiento'])] = 'La ciudad de nacimiento <em class = "text-danger"><u>'.TRIM($data['c0540_id_ciudad_nacimiento']).'</u></em> del sistema SIESA. No existe en administremos.';
							}
						}
						// else{
							// $valido = 0;
							// $array_errores_archivo['Nac'.TRIM($data['f200_nit'])] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.TRIM($data['f200_nit']).'</u></em> no tiene ciudad de nacimiento.';
						// }

						if(TRIM($data['cargo'])){
							$sql = "SELECT id_cargo FROM cargo WHERE codigo = '".TRIM($data['cargo'])."'";
							$id_cargo = $this->db->fetch_array($this->db->consulta($sql))['id_cargo'];
							if(!$id_cargo) {
								$valido = 0;
								$array_errores_archivo['Car'.TRIM($data['cargo'])] = 'El cargo de código <em class = "text-danger"><u>'.TRIM($data['cargo']).'</u></em> del empleado con número de identificación '.TRIM($data['f200_nit']).' no existe en administremos. Verifique la campañia a la cual que pertenece este cargo en SIESA';
							}else{
								$data['cargo'] = $id_cargo;
							}
						}else{
// echo "<pre>data = ";print_r($data);
							$ident = TRIM($data['f200_nit']);
							$valido = 0;
							$array_errores_archivo['Car'.$ident] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.$ident.'</u></em> no tiene cargo asociado.';
						}

						// validar que empleado no existe en administremos
						$sql = "SELECT max(id_empleado) AS id_empleado FROM empleado WHERE nro_identificacion = '".TRIM($data['f200_nit'])."'";
						$id_empleado = $this->db->fetch_array($this->db->consulta($sql))['id_empleado'];
						// echo '<br/>id_empleado = '.TRIM($data['f200_nit']);
						if(!$id_empleado){
							// echo "\n Empleado no existente";
							if($valido == 1){
								$this->insertarEmpleado($data);
							}
						} else{
							// echo "\n Empleado existente";
							if($valido == 1){
								$this->editarEmpleado($data);
							}
						}
					}
					$count = count($array_errores_archivo ?? []);
					if($count > 0){
						// echo "<pre>";print_r($array_errores_archivo);die;
						$mensaje = '<h2>ERRORES IMPORTACIÓN EMPLEADOS SISTEMA SIESA</h2>';
						$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los empleados consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

						$value['nombre_alerta'] = 'Importación empleados SIESA';
						$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
						// $value['destinatarios']['ricardo.montoya@sao6.com.co'] = 'Ricardo Montoya';
						$value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
						// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';
						// $value['destinatarios']['natalia.sanchez@sao6.com.co'] = 'Natalia Sanchez Franco';
						$this->sendMail($mensaje, $value);
						echo "<br>____________________________________________________________________________________________________________________</br>";
					}
				}else{
					// echo "<pre>uni = ";print_r($resp); die;
					if($resp){
						if($resp['genero'] == 0){
							$resp['genero'] = 1;
						}else{
							if($resp['genero'] == 1){
								$resp['genero'] = 1;
							}else{
								$resp['genero'] = 3;
							}
						}

						$resp['id_empresa'] = $id_empresa;
						$resp['id_usuario'] = $id_usuario;
						$resp['id_categoria_licencia'] = 'NULL';
						$resp['id_tipo_contrato'] = 'NULL';
						$resp['nro_contrato_actual'] = 'NULL';
						$resp['id_estado_civil'] = 'NULL';
						$resp['id_grupo_sanguineo'] = 'NULL';
						$resp['id_grupo_trabajo'] = 1;	// por defecto porque ese dato no existe en la integracion
						// // $resp['codigo_nomina'] = 'D';
						// // $resp['ccosto'] = '8260';
						// // $resp['c0540_id_nivel_educativo'] = 'EDUMED';
						// $resp['c0540_id_ciudad_exp_identif'] = 'sttu';
						// $resp['c0540_id_ciudad_nacimiento'] = 'MIAM';
						// $resp['cargo'] = 'LAVADO';

						switch($resp['f200_id_tipo_ident']){
							case 'C':
								$resp['f200_id_tipo_ident'] = 0;
							break;
							// case 'CE':
								// $resp['f200_id_tipo_ident'] = 1;
							// break;
							// case 'NIT':
								// $resp['f200_id_tipo_ident'] = 1;
							// break;
						}

						$valido = 1;
						if($resp['codigo_nomina']){
							$sql = "SELECT id_tipo_nomina FROM tipo_nomina WHERE codigo = '".TRIM($resp['codigo_nomina'])."'";
							$resp['id_tipo_nomina'] = $this->db->fetch_array($this->db->consulta($sql))['id_tipo_nomina'];
							if(!$resp['id_estado_civil']){
								$valido = 0;
								$array_errores_archivo[] = 'El tipo de nómina <em class = "text-danger"><u>'.TRIM($resp['codigo_nomina']).'</u></em> no existe en administremos.';
							}
						}

						if($resp['ccosto']){
							$sql = "SELECT id_ubicacion FROM ubicacion WHERE codigo = '".TRIM($resp['ccosto'])."'";
							$resp['id_ubicacion'] = $this->db->fetch_array($this->db->consulta($sql))['id_ubicacion'];
							if(!$resp['id_ubicacion']){
								$valido = 0;
								$array_errores_archivo[] = 'El centro costo <em class = "text-danger"><u>'.TRIM($resp['ccosto']).'</u></em> no existe en administremos.';
							}
						}

						if($resp['c0540_ind_estado_civil']){
							$sql = "SELECT id_estado_civil FROM estado_civil WHERE codigo = '".TRIM($resp['c0540_ind_estado_civil'])."'";
							$resp['id_estado_civil'] = $this->db->fetch_array($this->db->consulta($sql))['id_estado_civil'];
							if(!$resp['id_estado_civil']){
								$valido = 0;
								$array_errores_archivo[] = 'El estado civil <em class = "text-danger"><u>'.TRIM($resp['c0540_ind_estado_civil']).'</u></em> no existe en administremos.';
							}
						}

						if($resp['c0540_id_nivel_educativo']){
							$sql = "SELECT id_nivel_educativo FROM nivel_educativo WHERE codigo = '".TRIM($resp['c0540_id_nivel_educativo'])."'";
							$resp['id_nivel_educativo'] = $this->db->fetch_array($this->db->consulta($sql))['id_nivel_educativo'];
							if(!$resp['id_nivel_educativo']){
								$valido = 0;
								$array_errores_archivo[] = 'El nivel educativo <em class = "text-danger"><u>'.TRIM($resp['c0540_id_nivel_educativo']).'</u></em> del sistema SIESA. No existe en administremos.';
							}
						}

						if($resp['c0540_id_ciudad_exp_identif']){
							$sql = "
								SELECT id_ciudad 
								FROM `ciudad` 
								INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
								INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
								WHERE pais.codigo='".TRIM($resp['c0540_id_pais_exp_identif'])."' 
								AND departamento.codigo='".TRIM($resp['c0540_id_depto_exp_identif'])."' 
								AND ciudad.codigo='".TRIM($resp['c0540_id_depto_exp_identif']).TRIM($resp['c0540_id_ciudad_exp_identif'])."'
							";
							$resp['id_ciudad_expedicion'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
							if(!$resp['id_ciudad_expedicion']){
								$valido = 0;
								$array_errores_archivo[] = 'La ciudad de expedicion <em class = "text-danger"><u>'.TRIM($resp['c0540_id_ciudad_exp_identif']).'</u></em> no existe en administremos.';
							}
						}
						// else{
							// $valido = 0;
							// $array_errores_archivo[] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.TRIM($resp['f200_nit']).'</u></em> no tiene ciudad de expedición.';
						// }

						if($resp['c0540_id_ciudad_nacimiento']){
							$sql = "
								SELECT id_ciudad 
								FROM `ciudad` 
								INNER JOIN `departamento` ON departamento.id_departamento = ciudad.id_departamento 
								INNER JOIN `pais` ON pais.id_pais = departamento.id_pais 
								WHERE pais.codigo='".TRIM($resp['c0540_id_pais_nacimiento'])."' 
								AND departamento.codigo='".TRIM($resp['c0540_id_depto_nacimiento'])."' 
								AND ciudad.codigo='".TRIM($resp['c0540_id_depto_nacimiento']).TRIM($resp['c0540_id_ciudad_nacimiento'])."'
							";
							$resp['id_ciudad_nacimiento'] = $this->db->fetch_array($this->db->consulta($sql))['id_ciudad'];
							if(!$resp['id_ciudad_nacimiento']){
								$valido = 0;
								$array_errores_archivo[] = 'La ciudad de nacimiento <em class = "text-danger"><u>'.TRIM($resp['c0540_id_ciudad_nacimiento']).'</u></em> no existe en administremos.';
							}
						}
						// else{
							// $valido = 0;
							// $array_errores_archivo[] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.TRIM($resp['f200_nit']).'</u></em> no tiene ciudad de nacimiento.';
						// }

						if(TRIM($resp['cargo'])){
							$sql = "SELECT id_cargo FROM cargo WHERE codigo = '".TRIM($resp['cargo'])."'";
							$id_cargo = $this->db->fetch_array($this->db->consulta($sql))['id_cargo'];
							if(!$id_cargo){
								$valido = 0;
								$array_errores_archivo[] = 'El cargo de código <em class = "text-danger"><u>'.TRIM($resp['cargo']).'</u></em> no existe en administremos. Verifique la campañia a la cual que pertenece este cargo SIESA';
							}else{
								$resp['cargo'] = $id_cargo;
							}
						}else{
							$ident = TRIM($resp['f200_nit']);
							$valido = 0;
							$array_errores_archivo[] = 'En el sistema SIESA, el empleado con número de identificación <em class = "text-danger"><u>'.$ident.'</u></em> no tiene cargo asociado.';
						}

						// validar que empleado no existe en administremos
						$sql = "SELECT max(id_empleado) AS id_empleado FROM empleado WHERE nro_identificacion = '".TRIM($resp['f200_nit'])."'";
						$id_empleado = $this->db->fetch_array($this->db->consulta($sql))['id_empleado'];
						if(!$id_empleado){
							// echo "\n Empleado no existente";
							if($valido == 1){
								$this->insertarEmpleado($resp);
							}
						}else{
							// echo "\n Empleado existente";
							if($valido == 1){
								$this->editarEmpleado($resp);
							}
						}

						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							// echo "<pre>";print_r($array_errores_archivo);die;
							$mensaje = '<h2>ERRORES IMPORTACIÓN EMPLEADOS SISTEMA SIESA</h2>';
							$mensaje.= '<p>A continuación se relaciona los errores presentados en la importación de los empleados consultados del sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';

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

							$value['nombre_alerta'] = 'Importación empleados SIESA';
							$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
							$value['destinatarios']['ricardo.montoya@sao6.com.co'] = 'Ricardo Montoya';
							$value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
							$value['destinatarios']['maritza.cano@so6.com.co'] = 'Maritza Cano';
							$this->sendMail($mensaje, $value);
							echo "<br>____________________________________________________________________________________________________________________</br>";
						}
					}
				}
			}

		  	echo "\Fin cron importar empleados sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Importar empleados sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function insertarEmpleado($resp){
    	try{
			// echo "<pre>insertarEmpleado = ".TRIM($resp['f200_nit']);
			// echo "<pre>f200_apellido2 = ";print_r($resp['f200_apellido2']);
			// echo "<pre>resp = ";print_r($resp);
			// print_r($resp); 
			// die;

			if(is_array($resp['f200_apellido2'])){
				echo "is_array";
				if(count($resp['f200_apellido2'] ?? []) > 0){
					$f200_apellido2 = TRIM(utf8_decode($resp['f200_apellido2']));
				}else{
					$f200_apellido2 = null;
				}
			}else{
				$f200_apellido2 = TRIM(utf8_decode($resp['f200_apellido2']));
			}
			$f200_apellido = utf8_decode(TRIM($resp['f200_apellido1'])).' '.$f200_apellido2.'-UNOE';

			$f015_telefono = '000000000';
			if(is_array($resp['f015_telefono'])){
				if(count($resp['f015_telefono'] ?? []) > 0){
					if(strlen($resp['f015_telefono']) == 9){
						$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
					}else{
						if(strlen($resp['f015_telefono'])<9){
							$f015_telefono = $resp['f015_telefono'];
						}else{
							$f015_telefono = '0';
						}
					}
				}else{
					$f015_telefono = '000000000';
				}
			}else{
				if(strlen($resp['f015_telefono'])==9){
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				}else{
					if(strlen($resp['f015_telefono'])<9){
						$f015_telefono = $resp['f015_telefono'];
					}else{
						$f015_telefono = '000000000';
					}
				}
			}

			$f015_celular = '0000000000';
			if(isset($resp['f015_celular'])){
				if(!$resp['f015_celular'] || $resp['f015_celular'] == null){
					if(is_array($resp['f015_celular'])){
						if(count($resp['f015_celular'] ?? []) > 0){
							$f015_celular = TRIM(utf8_decode($resp['f015_celular']));
						}else{
							$f015_celular = '0000000000';
						}
					}else{
						if(strlen($resp['f015_celular'])==10){
							$f015_celular= TRIM(utf8_decode($resp['f015_celular']));
						}else{
							if(strlen($resp['f015_celular'])<10){
								$f015_celular = str_pad(utf8_decode($resp['f015_celular']), 10, "0", STR_PAD_RIGHT);
							}else{
								$f015_celular = substr(utf8_decode($resp['f015_celular']), "0", 10);
							}
						}
					}
				}
			}

			if(is_array($resp['direccion'])){
				if(count($resp['direccion'] ?? []) > 0){
					$direccion = TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion=null;
				}
			}else{
				if(strlen($resp['direccion'])==10){
					$direccion= TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion= substr(utf8_decode($resp['direccion']), 0, 100);
				}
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
				INSERT INTO empleado (
					codigo
					,nro_identificacion
					,tipo_identificacion
					,fecha_expedicion
					,id_ciudad_expedicion
					,foto
					,nombre
					,apellido
					,celular
					,telefono
					,direccion
					,fecha_nacimiento
					,id_ciudad_nacimiento
					,correo_electronico
					,acciones_seguridad_vial
					,fecha_ingreso
					,fecha_retiro
					,anios_experiencia_conduccion
					,capacitaciones
					,sanciones
					,usuario_id
					,fecha_creacion
					,activate
					,id_genero
					,id_categoria_licencia
					,id_grupo_trabajo
					,id_grupo_sanguineo
					,id_estado_civil
					,id_nivel_educativo
					,nro_contrato_actual
					,valor_sueldo_basico_actual
					,id_tipo_nomina
					,id_tipo_contrato
					,id_empresa
					,firma
					,id_ubicacion
					,id_padrino
					,is_funcionario
				) VALUES (
					'".TRIM($resp['f200_nit'])."'  -- codigo - IN varchar(50)
					,'".TRIM($resp['f200_nit'])."' -- nro_identificacion - IN bigint(20)
					,'".TRIM($resp['f200_id_tipo_ident'])."' -- tipo_identificacion - IN varchar(20)
					,'".(TRIM($resp['c0540_fecha_exp_identif'])?str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_exp_identif']), 0 , 19)):"0000-00-00")."'  -- fecha_expedicion - IN date
					,".$resp['id_ciudad_expedicion']."   -- id_ciudad_expedicion - IN int(11)
					,''  -- foto - IN varchar(255)
					,'".utf8_decode(TRIM($resp['f200_nombres']))."' -- nombre - IN varchar(255)
					,'".$f200_apellido."' -- apellido - IN varchar(255)
					,'".$f015_celular."' -- celular - IN bigint(10)
					,'".$f015_telefono."'   -- telefono - IN int(11)
					,'".$direccion."'  -- direccion - IN varchar(100)
					,'".str_replace('T', ' ', substr(TRIM($resp['f200_fecha_nacimiento']), 0 , 19))."' -- fecha_nacimiento - IN date
					,".$resp['id_ciudad_nacimiento']."   -- id_ciudad_nacimiento - IN int(11)
					,'".$f015_email."'  -- correo_electronico - IN varchar(255)
					,''  -- acciones_seguridad_vial - IN text
					,'".(TRIM($resp['c0540_fecha_ingreso'])?str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_ingreso']), 0 , 19)):"0000-00-00")."' -- fecha_ingreso - IN date
					,NULL  -- fecha_retiro - IN date
					,0   -- anios_experiencia_conduccion - IN int(11)
					,''  -- capacitaciones - IN text
					,''  -- sanciones - IN text
					,".$resp['id_usuario']." -- usuario_id - IN int(11)
					,'".str_replace('T', ' ', substr(TRIM($resp['fecha_creacion']), 0 , 19))."' -- fecha_creacion - IN timestamp
					,".TRIM($resp['estado'])." -- activate - IN tinyint(1)
					,".$resp['genero']." -- id_genero - IN int(11)
					,".($resp['id_categoria_licencia']?$resp['id_categoria_licencia']:"NULL")."   -- id_categoria_licencia - IN int(11)
					,".$resp['id_grupo_trabajo']."   -- id_grupo_trabajo - IN int(11)
					,".($resp['id_grupo_sanguineo']?$resp['id_grupo_sanguineo']:"NULL")."   -- id_grupo_sanguineo - IN int(11)
					,".($resp['id_estado_civil']?$resp['id_estado_civil']:"NULL")."   -- id_estado_civil - IN int(11)
					,".($resp['id_nivel_educativo']?$resp['id_nivel_educativo']:"NULL")."   -- id_nivel_educativo - IN int(11)
					,".($resp['nro_contrato_actual']?$resp['nro_contrato_actual']:"NULL")."   -- nro_contrato_actual - IN int(11)
					-- ,".(TRIM($resp['c0550_salario'])?TRIM($resp['c0550_salario']):0)."   -- valor_sueldo_basico_actual - IN decimal(11,2)
					,0   -- valor_sueldo_basico_actual - IN decimal(11,2)
					,".($resp['id_tipo_nomina']?$resp['id_tipo_nomina']:"NULL")."   -- id_tipo_nomina - IN int(11)
					,".($resp['id_tipo_contrato']?$resp['id_tipo_contrato']:"NULL")."   -- id_tipo_contrato - IN int(11)
					,".$resp['id_empresa']." -- id_empresa - IN int(11)
					,NULL   -- firma - IN mediumtext
					,".($resp['id_ubicacion']?$resp['id_ubicacion']:"NULL")."   -- id_ubicacion - IN int(11)
					,NULL   -- id_padrino - IN int(11)
					,0
				);
			";
			// echo"<pre>";echo $insert."</pre><br>\n";
			$insercion = $this->db->consulta($insert);

			if($resp['cargo']){
				$sql = "SELECT max(id_empleado) AS id_empleado FROM empleado WHERE nro_identificacion = '".TRIM($resp['f200_nit'])."'";
				$id_empleado = $this->db->fetch_array($this->db->consulta($sql))['id_empleado'];

				$insert_cargo = "
					INSERT INTO empleado_cargo(
					   id_empleado
					  ,id_cargo
					) VALUES (
					   ".$id_empleado." -- id_empleado - IN int(11)
					  ,".$resp['cargo']." -- id_cargo - IN int(11)
					)
				";
				// echo"<pre>";echo $insert_cargo."</pre><br>\n";
				$insercion = $this->db->consulta($insert_cargo);
			}
		}catch (Exception $e) {
			echo "\n Error proceso inserción empleados\n" . $e->errorMessage() . "\n";
		}
	}

	private function editarEmpleado($resp){
    	try{
			// echo "<pre>editarEmpleado = ".TRIM($resp['f200_id']);
			// print_r($resp);
			// die();
			if(is_array($resp['f200_apellido2'])){
				if(count($resp['f200_apellido2'] ?? []) > 0){
					$f200_apellido2 = TRIM(utf8_decode($resp['f200_apellido2']));
				}else{
					$f200_apellido2 = null;
				}
			}else{
				$f200_apellido2 = TRIM(utf8_decode($resp['f200_apellido2']));
			}
			$f200_apellido = utf8_decode(TRIM($resp['f200_apellido1'])).' '.$f200_apellido2.'-UNOE';

			$f015_telefono = '000000000';
			if(is_array($resp['f015_telefono'])){
				if(count($resp['f015_telefono'] ?? []) > 0){
					if(strlen($resp['f015_telefono']) == 9){
						$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
					}else{
						if(strlen($resp['f015_telefono'])<9){
							$f015_telefono = $resp['f015_telefono'];
						}else{
							$f015_telefono = '0';
						}
					}
				}else{
					$f015_telefono = '000000000';
				}
			}else{
				if(strlen($resp['f015_telefono'])==9){
					$f015_telefono = TRIM(utf8_decode($resp['f015_telefono']));
				}else{
					if(strlen($resp['f015_telefono'])<9){
						$f015_telefono = $resp['f015_telefono'];
					}else{
						$f015_telefono = '000000000';
					}
				}
			}

			$f015_celular = '0000000000';
			if(isset($resp['f015_celular'])){
				if(!$resp['f015_celular'] || $resp['f015_celular'] == null){
					if(is_array($resp['f015_celular'])){
						if(count($resp['f015_celular'] ?? []) > 0){
							$f015_celular = TRIM(utf8_decode($resp['f015_celular']));
						}else{
							$f015_celular = '0000000000';
						}
					}else{
						if(strlen($resp['f015_celular'])==10){
							$f015_celular= TRIM(utf8_decode($resp['f015_celular']));
						}else{
							if(strlen($resp['f015_celular'])<10){
								$f015_celular = str_pad(utf8_decode($resp['f015_celular']), 10, "0", STR_PAD_RIGHT);
							}else{
								$f015_celular = substr(utf8_decode($resp['f015_celular']), "0", 10);
							}
						}
					}
				}
			}

			if(is_array($resp['direccion'])){
				if(count($resp['direccion'] ?? []) > 0){
					$direccion = TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion=null;
				}
			}else{
				if(strlen($resp['direccion'])==10){
					$direccion= TRIM(utf8_decode($resp['direccion']));
				}else{
					$direccion= substr(utf8_decode($resp['direccion']), 0, 100);
				}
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
				UPDATE empleado 
				SET
					nro_identificacion = '".TRIM($resp['f200_id'])."',
					tipo_identificacion = '".TRIM($resp['f200_id_tipo_ident'])."',
					fecha_expedicion = '".(TRIM($resp['c0540_fecha_exp_identif'])?str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_exp_identif']), 0 , 19)):"0000-00-00")."',
					id_ciudad_expedicion = ".$resp['id_ciudad_expedicion']." ,
					nombre = '".utf8_decode(TRIM($resp['f200_nombres']))."',
					apellido = '".$f200_apellido."',
					celular = ".$f015_celular.",
					telefono = ".$f015_telefono." ,
					direccion = '".$direccion."',
					fecha_nacimiento = '".str_replace('T', ' ', substr(TRIM($resp['f200_fecha_nacimiento']), 0 , 19))."',
					id_ciudad_nacimiento = ".$resp['id_ciudad_nacimiento'].",
					correo_electronico = '".$f015_email."',
					fecha_ingreso = '".(TRIM($resp['c0540_fecha_ingreso'])?str_replace('T', ' ', substr(TRIM($resp['c0540_fecha_ingreso']), 0 , 19)):"0000-00-00")."',
					usuario_id = ".$resp['id_usuario'].",
					fecha_creacion = '".str_replace('T', ' ', substr(TRIM($resp['fecha_creacion']), 0 , 19))."',
					activate = ".TRIM($resp['estado']).",
					id_genero = ".$resp['genero'].",
					id_categoria_licencia = ".($resp['id_categoria_licencia']?$resp['id_categoria_licencia']:"NULL").",
					id_grupo_trabajo = ".$resp['id_grupo_trabajo'].",
					id_grupo_sanguineo = ".($resp['id_grupo_sanguineo']?$resp['id_grupo_sanguineo']:"NULL").",
					id_estado_civil = ".($resp['id_estado_civil']?$resp['id_estado_civil']:"NULL").",
					id_nivel_educativo = ".($resp['c0540_id_nivel_educativo']?$resp['c0540_id_nivel_educativo']:"NULL").",
					nro_contrato_actual = ".($resp['nro_contrato_actual']?$resp['nro_contrato_actual']:"NULL").",
					-- valor_sueldo_basico_actual = ".(TRIM($resp['c0550_salario'])?TRIM($resp['c0550_salario']):0).",
					id_tipo_nomina = ".($resp['id_tipo_nomina']?$resp['id_tipo_nomina']:"NULL").",
					id_tipo_contrato = ".($resp['id_tipo_contrato']?$resp['id_tipo_contrato']:"NULL").",
					id_empresa = ".$resp['id_empresa']."
				WHERE nro_identificacion = '".TRIM($resp['f200_id'])."'";	// TRIM($resp['f200_nit'])
			// echo"<pre>";echo $update."</pre><br>\n";
			$edicion = $this->db->consulta($update);

			if($resp['cargo']){
				$sql = "SELECT max(id_empleado) AS id_empleado FROM empleado WHERE nro_identificacion = '".TRIM($resp['f200_nit'])."'";
				$id_empleado = $this->db->fetch_array($this->db->consulta($sql))['id_empleado'];

				$sql = "SELECT 1 FROM empleado_cargo WHERE id_empleado = $id_empleado";
				if($this->db->fetch_array($this->db->consulta($sql))){
					$update_cargo = "
						UPDATE empleado_cargo
							SET
							  id_cargo = ".$resp['cargo']."
						WHERE
							id_empleado = ".$id_empleado."
					";
					$edicion = $this->db->consulta($update_cargo);
				}else{
					$insert_cargo = "
						INSERT INTO empleado_cargo (id_empleado, id_cargo)
						VALUES (".$id_empleado.", ".$resp['cargo'].")
					";
					$insert = $this->db->consulta($insert_cargo);
				}
			}
		}catch (Exception $e) {
			echo "\n Error proceso edición empleados sistema siesa\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error envio correo errores importación de empleados SIESA\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_empleados();