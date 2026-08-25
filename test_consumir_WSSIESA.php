<?php
// http://localhost/consumir_WSSIESA.php
date_default_timezone_set('America/Bogota');
echo "<h1><b>MOMENTO INICIO EJECUCION ".date('Y-m-d H:i:s')."</b></h1>";
try {
	ini_set('soap.wsdl_cache_enabled',0);
	ini_set('soap.wsdl_cache_ttl',0);
	ini_set('default_socket_timeout', 10000);

	// Motrar todos los errores de PHP
	error_reporting(-1);
	 
	// No mostrar los errores de PHP
	error_reporting(0);
	 
	// Motrar todos los errores de PHP
	error_reporting(E_ALL);
	 
	// Motrar todos los errores de PHP
	ini_set('error_reporting', E_ALL);


	// // TEST
    // $soapURL = "http://192.168.90.76/WSUNOEE/WSUNOEE.asmx?wsdl";
	// $NombreConexion = 'TestUnoee';
	// $Usuario = 'admon';
	// $Clave = 'admon2020*';

	// PRODUCCION
    $soapURL = "http://192.168.90.70/WSUNOEE/WSUNOEE.asmx?wsdl";
	$NombreConexion = 'ADMON';
	$Usuario = 'administremos';
	$Clave = 'admon2020*';
    

	// Error en conexión
	$curl = curl_init();
	curl_setopt_array($curl, array(
			CURLOPT_URL => $soapURL,
			CURLOPT_HEADER => true,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 10,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_VERBOSE => true, // Habilita la salida detallada
			CURLOPT_STDERR => fopen('php://output', 'w') // Envía la salida directamente a la pantalla
		)
	);

	if(curl_exec($curl) === false)
	{
		echo '<br/> Curl error: ' . curl_error($curl);
	}
	else
	{
		echo '<li>Operación completada sin errores. </li>';
	}

	$headers = explode("\n", curl_exec($curl));	
	curl_close($curl);

	sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
	//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
	$accepted_response = array( 200, 301, 302 );
	// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
	if(in_array($httpcode, $accepted_response)) {
		echo "<li> Conexión a siesa disponible. ".$soapURL."</li>";// die;
	}else{
		echo "<li> Error en conexión a siesa ".$soapURL."</li>";
	}

    // $client = new SoapClient($soapURL, $params);
    $client = new SoapClient($soapURL);
    $result = $client->__getTypes();

/*
	$pvstrDatos = "
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>0000002011600010041106SISTEMA DE TRANSMISION                  REF ALT  EXTENSION #1        PRUEBA #2 CON 1 EXTENSIONES             PRUEBA #1 </Linea>
			<Linea>0000003011600010041106SISTEMA DE TRANSMISION                  REF ALT  EXTENSION #2        PRUEBA #2 CON 2 EXTENSIONES             PRUEBA #2 </Linea>
			<Linea>000000499990001004</Linea>
			</Datos>
		</Importar>
	";
	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>ITEM = ";print_r($result);
*/

/*
	// CREAR O EDITAR ITEM
	$pvstrDatos = "
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>00000020120000400400000000REFERENCIA INTELIGENTE                            NOMBRE SEGUN LA EMPRESA                 NOMBRE SEGUN FABRICA01  INP554501     0011100000000                                    UND 000000.0000000000.0000    000000.0000000000.0000000000.0000UND 000001.0000000000.0000000000.0000    000000.0000000000.0000000000.000001        20220407NOTAS DE ITEM                                                                                                                                                                                                                                                  0          00</Linea>
			<Linea>000000399990001004</Linea>
			</Datos>
		</Importar>
	";

	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>ITEM = ";print_r($result);

	// CREAR O EDITAR EXTENSIÓN
	$pvstrDatos = "
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>0000002011600010041121SISTEMA HIDRAULICO                      Ref Alt  COD EXTENSION DETALLDESCRIPCION DE LA EXTENSIÓN DETALLE     DES CO EX</Linea>
			<Linea>000000399990001004</Linea>
			</Datos>
		</Importar>
	";

	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>EXTENSIÓN = ";print_r($result);

	// ASOCIAR EXTENSIÓN-ITEMS
	$pvstrDatos = "	
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>00000020121000200400000000REFERENCIA INTELIGENTE                            COD EXTENSION DETALL                    12022040720220407</Linea>
			<Linea>000000399990001004</Linea>
			</Datos>
		</Importar>
	";

	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>ASOCIAR EXTENSIÓN-ITEMS => ";print_r($result);
*/

/*
	// CREAR O EDITAR CRITERIOS
	$pvstrDatos = "	
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>0000002010600010040001001 DESCRIPCION DEL CRITERIO MAYOR          notas                                                                                                                                                                                                                                                          </Linea>
			<Linea>000000399990001004</Linea>
			</Datos>
		</Importar>
	";

	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>CRITERIOS = ";print_r($result);die;
*/
	
/*
	// ASOCIAR CRITERIOS-ITEM
	$pvstrDatos = "	
		<Importar>
			<NombreConexion>administremos</NombreConexion> 
			<IdCia>4</IdCia>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Datos>
			<Linea>000000100000001004</Linea>
			<Linea>00000020125000200400000000REFERENCIA INTELIGENTE                            001001 </Linea>
			<Linea>000000399990001004</Linea>
			</Datos>
		</Importar>
	";

	$printTipoError = 0;
	$client = new SoapClient($soapURL);
	$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
	echo "<pre>ASOCIAR CRITERIOS-ITEM = ";print_r($result);
*/
	for($r=1;$r<=100;$r++){
		echo "<pre><b>=> CONSUMO NRO $r: </b>";

		try {
			// $client = new SoapClient($soapURL);
			$client = new SoapClient(
				$soapURL, 
				array(
					'wsdl_cache' => 0
					, 'trace' => true
					, "exceptions" => true
					, 'cache_wsdl' => WSDL_CACHE_NONE
					, 'connection_timeout' => 30
					, 'compression'   => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
				)
			);

			$pvstrxmlParametros = "
				<Consulta>
					<NombreConexion>$NombreConexion</NombreConexion> 
					<IdCia>4</IdCia>
					<IdProveedor>ADMINISTREMOS</IdProveedor>
					<IdConsulta>CENTROCOSTO</IdConsulta>
					<Usuario>$Usuario</Usuario>
					<Clave>$Clave</Clave>
					<Parametros>
						<p_id>4</p_id>
						<p_ccc>%</p_ccc>
					</Parametros>
				</Consulta>
			";
			$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
			// echo "<pre>";print_r($result->EjecutarConsultaXMLResult->any);
			echo "<em style='color:green;'>Ok</em>";
		} catch (SoapFault $e) {
			// Capturar error de SOAP
			echo "<em style='color:red;'>Error SOAP: " . $e->getMessage()."</em>";
		}
	}
} catch (Exception $e) {
	echo "<pre>Exception";
    echo($client->__getLastResponse());
    echo PHP_EOL;
    echo($client->__getLastRequest());
	// print_r($e);
	echo "<br>Caught exception: ",  $e->getMessage(), "\n";
}
echo "<h1><b>MOMENTO FIN EJECUCION ".date('Y-m-d H:i:s')."</b></h1>";