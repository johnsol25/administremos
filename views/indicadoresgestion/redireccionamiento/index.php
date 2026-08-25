<?php
	$URL=str_replace('/index.php','',$_SERVER['SCRIPT_FILENAME']);
	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);
	ob_start();
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
	header("Content-Type: application/xml; charset=utf-8");
	require_once ($URL.'../../../../cronTab/conexionDB.php');
	$params = require_once($URL.'../../../../config/params.php');

	$db = new MySQL;
	$conexion = $db->connexion();
	$sql = "
	  SELECT
		link,
		codigo
	  FROM indicador_pesv
	  WHERE id_indicador_pesv = ".$_GET['i'];

	$consulta = $db->consulta($sql);
	$resultado=$db->fetch_array($consulta);

	$token=$params['token_power_bi'];
	$n2 = md5($token.$_GET['i']);
	
	if($_GET['n']==$n2){
		if($resultado['codigo']=='REPPRO'){
			$link = $resultado['link'].'&$filter=tareas_solicitadas_activos/identificacion_empleado eq '."'".$_GET['e']."'";
		}else{
			if($resultado['codigo']=='tiepro'){
				// Esta inactivo
				$link = $resultado['link'].'&$filter=Empleado/id_empleado eq '."'".$_GET['e']."'";
			}else{
				$link = "https://app.powerbi.com/view?r=".$resultado['link'];
			}
		}
	}else{
		$link='';
	}

	header("HTTP/1.1 301 Moved Permanently");
	header("Location: $link");
	header("Connection: close");
	ob_end_flush();
?>


