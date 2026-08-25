<?php
/*
	* @author jjsolano
	* @date 2022-06-09
	* @descripcion: Se envia mensajes a app movil telegram
*/
try {
	$params = require_once('../config/params.php');
	$ftp_server = $params['bot_envio_telegram']['Servidor'];
	$ftp_user_name = $params['bot_envio_telegram']['Usuario'];
	$ftp_user_pass = $params['bot_envio_telegram']['Password'];
	$archivo = "../../BotTelegram/params.php";
	if (!fopen($archivo, "r")) {
		$archivo = "ftp://$ftp_user_name:$ftp_user_pass@$ftp_server/params.php";
		if (!fopen($archivo, "r")) {
			echo "<p>Imposible abrir el archivo remoto.\n";
			exit;
		}
		echo '<br/>-------------------'.$archivo;
	}else{
		echo "<p>Exito al abrir el archivo remoto.\n";
	}

	$params = require_once($archivo);// echo "<pre>";print_r($params);
	$response = base64_decode($argv[1]);
	$array_configuracion = json_decode(base64_decode($argv[2]));

	foreach($array_configuracion AS $nombre => $charId){
		if(trim($charId)){
			$url = "https://api.telegram.org/bot".$params['token'].'/sendMessage?chat_id='.$charId.'&parse_mode=HTML&text='.urlencode($response);
			file_get_contents($url);
		}
	}
}catch (Exception $e) {
	echo "\n Error Consulta informacion vencimiento documentos empleados\n" . $e->errorMessage() . "\n";
}