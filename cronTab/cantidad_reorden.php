
<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar alertas confiabilidad con base en la duracion dada en las tareas ejecutadas
*/
class vencimientos {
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
		$this->correo = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta información que se envia en los correos.
    Editor: jsolano
    Fecha: 2020-09-15
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','2048M');
		ini_set('max_input_time', 1000);
		ini_set('max_execution_time', 1000); //500 seconds
		
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos alertas cantidad re-orden.\n";

			//---------------------------------CONSULTA INFORMACIÓN CANTIDAD INVENTARIO PARTE EN SIESA
			$cantidad_inventario=0;$lista_partes_siesa = [];
			try {
				$client = new \SoapClient($this->correo['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));	
				$pvstrxmlParametros = '
					<Consulta>
						<NombreConexion>'.$this->correo['consumo_ws_siesa']['NombreConexion'].'</NombreConexion>
						<IdCia>'.$this->correo['consumo_ws_siesa']['IdCia'].'</IdCia>
						<IdProveedor>'.$this->correo['consumo_ws_siesa']['IdProveedor'].'</IdProveedor>
						<IdConsulta>INVENTARIOGENERAL</IdConsulta>
						<Usuario>'.$this->correo['consumo_ws_siesa']['Usuario'].'</Usuario>
						<Clave>'.$this->correo['consumo_ws_siesa']['Clave'].'</Clave> 
						<Parametros>
							<p_id>'.$this->correo['consumo_ws_siesa']['IdCia'].'</p_id>
							<p_bod>'.$this->correo['bodegas_busqueda_repuestos'][0].'</p_bod>
						</Parametros>
					</Consulta>
				';
				// echo "<pre>pvstrxmlParametros = ";print_r($pvstrxmlParametros);

				$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
				$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
				
				if($a['NewDataSet']['Resultado']){
					foreach($a['NewDataSet']['Resultado'] AS $data){
						if(isset($data['f121_id_ext1_detalle']))
							$lista_partes_siesa[strtoupper(TRIM($data['f_referencia']))][strtoupper(TRIM($data['f121_id_ext1_detalle']))] = $data['f_cant_existencia_1'];
						else
							$lista_partes_siesa[strtoupper(TRIM($data['f_referencia']))][] = $data['f_cant_existencia_1'];
					}
				}
			} catch (SoapFault $e){
				echo "<pre>e = ";print_r($e);
				exit;
			}

			$array_aux = $lista_partes_siesa;
			foreach($array_aux AS $key => $data){
				$lista_partes_siesa[$key] = array_sum($data); 
			}

			$lista_partes = [];
			//id de la parte que se desea comparar
        	$sql = "
				SELECT
					parte.nombre,
					parte_marca.referencia_alterna,
					parte_marca.id_parte_marca,
					parte.id_parte,
					parte.referencia_inteligente,
					parte.nombre as nombre_parte,
					sistema_medida.nombre as nombre_medida,
					parte.cantidad_reorden
				FROM parte
				INNER JOIN parte_marca ON parte.id_parte = parte_marca.parte_id AND parte_marca.activate = 1
				INNER JOIN sistema_medida ON parte.unidad_medida_compra_id = sistema_medida.id_sistema_medida AND sistema_medida.activate = 1
				WHERE parte.activate = 1 
					AND parte.referencia_inteligente is not null  
					AND parte_marca.referencia_alterna IS NOT NULL AND TRIM(parte_marca.referencia_alterna) <> ''
					AND parte.cantidad_reorden IS NOT NULL AND TRIM(parte.cantidad_reorden) <> ''
					AND parte.cantidad_reorden > 0
			";
			$consulta = $this->db->consulta($sql);
			while($resultados = $this->db->fetch_array($consulta)){
				// echo "<pre>resultados = ";print_r($resultados);

				$cantidad_inventario = 'ND';
				// if($resultados['referencia_alterna']){
					// if(isset($lista_partes_siesa[strtoupper(TRIM($resultados['referencia_inteligente']).TRIM($resultados['referencia_alterna']))]))
						// $cantidad_inventario = $lista_partes_siesa[strtoupper(TRIM($resultados['referencia_inteligente']).TRIM($resultados['referencia_alterna']))];
				// }else{
					if(isset($lista_partes_siesa[strtoupper(TRIM($resultados['referencia_inteligente']))]))
						$cantidad_inventario = $lista_partes_siesa[strtoupper(TRIM($resultados['referencia_inteligente']))];
					else
						echo " <br/> \n La parte de referencia_inteligente ".$resultados['referencia_inteligente']." no existe en siesa";
				// }

				$lista_partes[$resultados['id_parte']]['id_parte'] = $resultados['id_parte'];
				$lista_partes[$resultados['id_parte']]['cantidad_reorden'] = $resultados['cantidad_reorden'];
				$lista_partes[$resultados['id_parte']]['cantidad_inventario'] = $cantidad_inventario;
				$lista_partes[$resultados['id_parte']]['referencia_inteligente'] = $resultados['referencia_inteligente'];
				$lista_partes[$resultados['id_parte']]['referencia_alterna'] = $resultados['referencia_alterna'];
				$lista_partes[$resultados['id_parte']]['nombre_parte'] = $resultados['nombre_parte'];
				$lista_partes[$resultados['id_parte']]['nombre_medida'] = $resultados['nombre_medida'];
			}

			if($lista_partes){
				// echo "<pre>LISTA EXISTE " ;print_r($lista_partes);
				$sql = "
					SELECT
						alerta.nombre_alerta, alerta.tiempo_referencia,
						CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
						alerta.id_empresa, emp.nombre AS empresa
					FROM alerta
					INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
					INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
					INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
					WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 109)
-- AND empleado.correo_electronico = 'jjsolano@sigmansas.co'
				"; // echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$array_correos_empresa = [];
				while($resultados1 = $this->db->fetch_array($consulta1)){ 
					$array_correos_empresa[$resultados1['id_empresa']]['nombre_alerta'] = $resultados1['nombre_alerta'];
					$array_correos_empresa[$resultados1['id_empresa']]['tiempo_referencia'] = $resultados1['tiempo_referencia'];
					$array_correos_empresa[$resultados1['id_empresa']]['empresa'] = $resultados1['empresa'];
					$array_correos_empresa[$resultados1['id_empresa']]['destinatarios'][$resultados1['correo_electronico']] = $resultados1['nombre_destinatario'];
				}
				if(empty($array_correos_empresa)){exit('Cron no configurado');}

				$existe_informacion = 'N';
				foreach ($array_correos_empresa as $id_empresa => $valor) {//echo "<pre>";echo$id_empresa;print_r($value);
					// echo "<pre>";print_r($valor);die;
					echo "<br>Consulta generada para el cliente $valor[empresa]<br>";
					$mensaje = '<h2>'.date('Y-m-d').' LISTA PARTES CON MENOR INVENTARIO QUE CANTIDAD RE-ORDEN</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$valor['empresa'].'.</em></b><br/>A continuación se relaciona el listado de partes donde la cantidad de inventario es menor que la cantidad de re-orden. Éste contiene las partes con stock de reorden que se hallaron en la última hora de operación del sistema.</p>';
					$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th width="7%">ID PARTE ADMINISTREMOS</th>
							<th width="7%">REFERENCIA INTELIGENTE</th>
							<th width="30%">NOMBRE PARTE SEGÚN EMPRESA</th>
							<th width="15%">UNIDAD MEDIDA</th>
							<th width="15%">CANTIDAD RE-ORDEN</th>
							<th width="15%">CANTIDAD INVENTARIO</th>
						  </tr>';

					foreach ($lista_partes as $key => $parte) {
						if($lista_partes[$key]['cantidad_inventario'] <= $lista_partes[$key]['cantidad_reorden']){
							$existe_informacion = 'S';
							$mensaje.= '<tr>
											<td align="center">'.$lista_partes[$key]['id_parte'].'</td>
											<td align="center">'.strtoupper($lista_partes[$key]['referencia_inteligente']).'</td>
											<td align="center">'.strtoupper($lista_partes[$key]['nombre_parte']).'</td>
											<td align="center">'.strtoupper($lista_partes[$key]['nombre_medida']).'</td>
											<td align="center">'.$lista_partes[$key]['cantidad_reorden'].'</td>
											<td align="center">'.$lista_partes[$key]['cantidad_inventario'].'</td>
										</tr>';
						}
					}

					$mensaje.= "</table></center>";

					$mensaje.='
					<em><br/><hr/>
					<table style="color:red">
						<tr>
							<td>
								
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

					// exit($mensaje);
					if($existe_informacion == 'S'){
						$this->sendMail($mensaje, $valor);
					}
					echo "\Fin cron envio correos alertas.\n";
			  		mysqli_query($this->conexion, "COMMIT");
				}
			}else{
				echo "<pre>No hay valores en la lista " ;print_r($lista_partes);
			}
		}catch (Exception $e) {
			echo "\n Error Consulta informacion alertas \n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    public function sendMail($miMensaje = null, $array_configuracion){
    	try{
			// $array_configuracion['destinatarios'] = null;
			// $array_configuracion['destinatarios']['jjsolano.sigmansas@gmail.com'] = 'Super Administrador Sao6';

			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->correo['correo_envio_cron']['Servidor'], $this->correo['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->correo['correo_envio_cron']['Usuario'])
			->setPassword($this->correo['correo_envio_cron']['Password']);

			// $array_configuracion['destinatarios']['lgonzalez@sigmansas.co'] = 'Luis heiner González';
			// echo "<pre>";print_r($array_configuracion['destinatarios']);die;

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->correo['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();