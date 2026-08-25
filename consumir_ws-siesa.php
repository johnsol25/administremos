<?php 
try {
	$auth = array(
		'UserName' => 'SYSADM',
		'Password' => 'SYSADM',
		'key' => '5406',
		'token' => '71a7577945bd596a77c3139f72599ac1'
	);
	
	$soapURL = "http://181.49.195.186:8089/WSSiesa/siesa/wsdl";
	$soapURL = "http://181.143.106.66/WSUNOEE/WSUNOEE.asmx?wsdl";
	$curl = curl_init();
	curl_setopt_array($curl, array(    
		CURLOPT_URL => $soapURL,
		CURLOPT_HEADER => true,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_NOBODY => true)
	);

	$headers = explode("\n", curl_exec($curl));
	curl_close($curl);
	sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
    //Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
    $accepted_response = array( 200, 301, 302 );
	// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);
	if(in_array($httpcode, $accepted_response)) {
		//SE REALIZA LOGEO EN INFOMANTE
		//La app debe enviar la informacion suministrada por el usuario para realizar el respectivo logeo

		$header = new SoapHeader('http://cmd-it.dk/','Auth', $auth, true);
		$client = new SoapClient($soapURL, array(
			'wsdl_cache' => 0, 
			"exceptions" => true,
			'trace' =>true,
			'connection_timeout' => 50000,
			'cache_wsdl' => WSDL_CACHE_NONE,
			'keep_alive' => false,
		));
		$client->__setSoapHeaders($header);	

		echo"<br>-------------------------------------------------------------------TABLAS BASICAS--------------------------------------------------<br>";
		// $parametros = array('id_empresa' => '04', 'tabla' => 'motivos');
		// $parametros = array('id_empresa' => '04', 'tabla' => 'conceptos');
		// $parametros = array('id_empresa' => '04', 'tabla' => 'tipos_documentos');
		// $parametros = array('id_empresa' => '04', 'tabla' => 'tipos_inventario');
		// $parametros = array('id_empresa' => '04', 'tabla' => 'bodegas');
		// $parametros = array('id_empresa' => '04', 'tabla' => 'unidades_medida');
		$parametros = array('id_empresa' => '04', 'tabla' => 'terceros', 'id' => '79858785');
		$result = json_decode($client->getConsultabasicas($parametros));
		echo "<pre>";print_r($result);

		// echo"<br>-------------------------------------------------------------------LISTA EXISTENCIAS--------------------------------------------------<br>";
		// $parametros = array('id_empresa' => '04');
		// $result = json_decode($client->getExistencias($parametros));
		// echo "<pre>";print_r($result);

		// echo"<br>-------------------------------------------------------------------LISTA MOVIMIENTOS--------------------------------------------------<br>";
		// $parametros = array('id_empresa' => '04', 'lapso' => array('2019-01-10' , '2019-31-10'));
		// $result = json_decode($client->getMovimiento($parametros));
		// echo "<pre>";print_r($result);
	}
} catch (Exception $e) {
	echo "<pre>Exception";
    echo($client->__getLastResponse());
    echo PHP_EOL;
    echo($client->__getLastRequest());
	// print_r($e);
	echo "<br>Caught exception: ",  $e->getMessage(), "\n";
}