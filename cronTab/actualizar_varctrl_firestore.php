<?php
use PHPFireStore\FireStoreApiClient;
use PHPFireStore\FireStoreDocument;
try {
	// $argv = ['1' => 1, '2' => '3'];	
	echo '<br/>\n<pre>argv : ';print_r($argv, true).'<br/>\n';	

	error_reporting(-1);
	error_reporting(E_ALL);
	ini_set('error_reporting', E_ALL);	
	chdir(__DIR__);
	include('firestore.php');
	include("conexionDB.php");
	$db = new MySQL;
	$conexion = $db->connexion();

	// https://engineering.flosports.tv/google-cloud-firestore-document-crud-with-php-1df1c084e45b
	$firestore = new FireStoreApiClient(
		'administremos2', 'AIzaSyCLcjOHlacHUB9Ny8748N9rcFx3xBGeNzA'
	);
	echo date('Y-m-d H:i:s')."\nInicio cron actualización valor variables de control\n";

	$vehiculos = "
		SELECT
			UPPER(act.placa) AS placa,
			val_var_act.fecha_creacion,
			CONCAT(UPPER(act.codigo),'-',emp_act.id_empleado) AS nombre,
			val_var_act.id_variable_control,
			val_var_act.valor_variable
		FROM valor_variable_activo AS val_var_act
		INNER JOIN empleado_activo AS emp_act ON val_var_act.id_activo = emp_act.id_activo AND emp_act.activate = 1
		INNER JOIN activo AS act ON val_var_act.id_activo = act.id_activo AND emp_act.id_activo = act.id_activo
		INNER JOIN version_pesv AS ver_pes ON act.id_version_pesv = ver_pes.id_version_pesv AND ver_pes.id_empresa = '".$argv[1]."'
		WHERE val_var_act.activate = 1 
			AND val_var_act.fuente_actualizacion = 'SYSFA'
			AND val_var_act.id_variable_control = '".$argv[2]."' 
			AND CAST(val_var_act.fecha_creacion AS date) = CAST(now() AS date)
			-- AND act.codigo = 'BUS001'
	";
	// echo"<pre>".$vehiculos;
	$consulta = $db->consulta($vehiculos);
	$ind = 1;
	while($resultados = $db->fetch_array($consulta)){
		echo"<pre>$ind. ";echo $resultados['nombre'].' = '.number_format($resultados['valor_variable'])."<br>\n";
		// // Se obtiene datos de vehiculo
		$campos = $firestore->queryfields('Vehiculos', $resultados['nombre']);
		$array_data = [];

		// Si existe el vehiculo con la asignacion XXX000-id_empleado. porque inicialmente solo era XXX000
		if(isset($campos->fields) && count($campos->fields) > 0){
			foreach ($campos->fields as $id => $data) {
				if(isset($data->stringValue))
					$valor = $data->stringValue;
				else 
					$valor = $data->integerValue;

				$array_data[$id] = $valor;
			}

			// print_r($array_data);
			// Se campos edita vehiculos
			$document = new FireStoreDocument();
			foreach ($array_data as $key => $value) {
				if($key == 'kilometraje'){
					// echo '<br/> value '.$value.' = '. $resultados['nombre']. ' => '.$resultados['valor_variable'];
					$document->setString($key, $resultados['valor_variable']);
				}else{
					if($key == 'id')
						$document->setInteger($key, $value);
					else
						$document->setString($key, $value);
				}
			}
// echo "<pre>";print_r($document);
			$firestore->updateDocument('Vehiculos', $resultados['nombre'], $document, true);
		}else{
			print_r($array_data);
		}
		$ind++;
	}

	echo "<br>\Fin cron actualización valor variables de control.\n";
}catch (Exception $e) {
	echo "\n Error en actualización valor variables de control\n" . $e->errorMessage() . "\n";
}