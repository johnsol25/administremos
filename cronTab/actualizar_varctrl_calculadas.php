<?php
try {
	error_reporting(-1);
	error_reporting(E_ALL);
	ini_set('display_errors', 1);
	ini_set('error_reporting', E_ALL);	
	chdir(__DIR__);
	include("conexionDB.php");
	$db = new MySQL;
	$conexion = @$db->connexion();
	echo date('Y-m-d H:i:s')."\nInicio cron actualización valor variables de control\n";

	$variables = "
		SELECT distinct variable_control.id_variable_control, variable_control.nombre
		FROM variable_control
		INNER JOIN variable_control_activo ON variable_control.id_variable_control = variable_control_activo.id_variable_control
		WHERE variable_control.activate = 1
		-- AND variable_control.id_variable_control = 3
	";
	// echo"<pre>".$variables;
	$consulta0= $db->consulta($variables);
	while($resultados0 = $db->fetch_array($consulta0)){
		echo "\n<br/>=====================================".$resultados0['nombre']."================================";
		
		$vehiculos = "
			SELECT
				UPPER(act.codigo) AS codigo,
				var_con_act.id_variable_control,
				var_con.nombre AS variable_control
			FROM activo AS act
			INNER JOIN variable_control_activo AS var_con_act ON var_con_act.id_activo = act.id_activo
				AND var_con_act.id_variable_control IN (".$resultados0['id_variable_control'].")
				AND var_con_act.activate = 1
			INNER JOIN variable_control AS var_con ON var_con.id_variable_control = var_con_act.id_variable_control
			WHERE act.id_tipo_activo > 0 AND act.activate = 1 
			-- AND act.codigo like 'BUS001%'
		";
		// echo"<pre>".$vehiculos;
		$consulta = $db->consulta($vehiculos);
		while($resultados = $db->fetch_array($consulta)){
			echo "\n <br/> -> ".$resultados['codigo'].' : '.$resultados0['id_variable_control'].') '.$resultados['variable_control'];
			$db->consulta("CALL proc_variables_control_calculadas('".$resultados['codigo']."','".$resultados['variable_control']."')");
		}

		// echo '<br/>Hi'.date('H:i:s');
		sleep(5);
		// echo '<br/>Finish'.date('H:i:s');
	}
	echo "<br>\Fin cron actualización valor variables de control.\n";
}catch (Exception $e) {
	echo "<pre>";print_r($e->errorMessage());
	echo "\n Error en actualización valor variables de control\n" . $e->errorMessage() . "\n";
}