<?php
// http://localhost/consumir_WSSIESA.php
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
    // $soapURL = "http://181.49.195.186/WSUNOEE/WSUNOEE.asmx?wsdl";
	
	// PRODUCCION
    $soapURL = "http://181.205.223.50/WSUNOEE/WSUNOEE.asmx?wsdl";

	// Error en conexión
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $soapURL,
		CURLOPT_HEADER => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 10,
		CURLOPT_CONNECTTIMEOUT => 10
		)
	);

	if(curl_exec($curl) === false)
	{
		echo '\n Curl error: ' . curl_error($curl);
	}
	else
	{
		echo '\n Operación completada sin errores. ';
	}

	$headers = explode("\n", curl_exec($curl));	
	curl_close($curl);

	sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
	//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
	$accepted_response = array( 200, 301, 302 );
	// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
	if(in_array($httpcode, $accepted_response)) {
		echo "Conexión a siesa disponible. ".$soapURL;// die;
	}else{
		echo "Error en conexión a siesa ".$soapURL;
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

    $client = new SoapClient($soapURL);
	$pvstrxmlParametros = "
		<Consulta>
			<NombreConexion>ADMON</NombreConexion> 
			<IdCia>4</IdCia>
			<IdProveedor>ADMINISTREMOS</IdProveedor>
			<IdConsulta>CENTROCOSTO</IdConsulta>
			<Usuario>administremos</Usuario>
			<Clave>admon2020*</Clave>
			<Parametros>
				<p_id>4</p_id>
				<p_ccc>%</p_ccc>
			</Parametros>
		</Consulta>
	";
	$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
	echo "<pre>";print_r($result->EjecutarConsultaXMLResult->any);

} catch (Exception $e) {
	echo "<pre>Exception";
    echo($client->__getLastResponse());
    echo PHP_EOL;
    echo($client->__getLastRequest());
	// print_r($e);
	echo "<br>Caught exception: ",  $e->getMessage(), "\n";
}