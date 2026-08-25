<?php
try {
	error_reporting(-1);
	error_reporting(E_ALL);
	ini_set('error_reporting', E_ALL);	

	date_default_timezone_set('America/Bogota');
	include("conexionDB.php");
	$db2 = new MySQL;

	echo date('Y-m-d H:i:s')." Inicio cron actualización plan manto desde actualización valores variables de control.";
	// $argv[1] = 'W1siSFJTIiwiYnVzMDAxIiwiNTUyNDgiLCIyMDI0LTA0LTE5Il1d';
	// echo " \n<pre>linea 13 argv1 : ".base64_decode($argv[1])." \n";
// die('--');
	$argv1 = json_decode(base64_decode($argv[1]));
	echo " \n<pre>linea 16 argv1 : ";print_r($argv1)." \n";

	// $argv1[0] = [
		// '0' => 'HRS',
		// '1' => 'BUS077',
		// '2' => '55295',
		// '3' => '2025-03-10',
	// ];
	// echo " \n<pre>argv1 : ";print_r($argv1)." \n";

	$array_variable_control = [];
	$sql = "SELECT id_variable_control, codigo FROM variable_control";
	foreach($db2->consulta($sql) AS $data_var) {
		$array_variable_control[strtoupper($data_var['codigo'])] = $data_var['id_variable_control'];
	}

	foreach($argv1 AS $dataactualizar){
		// echo " \n<pre>dataactualizar : ";print_r($dataactualizar)." \n";
		$idvariablecontrol = $array_variable_control[strtoupper($dataactualizar[0])];

		$sql = "SELECT id_activo, codigo FROM activo WHERE codigo IN ('$dataactualizar[1]')";
		$idactivo = $db2->fetch_array($db2->consulta($sql))['id_activo'];

		if ($idactivo === null || $idvariablecontrol === null) {
			throw new Exception("ID de activo o variable de control no encontrado.");
		}

		echo " \n <br/><br/> \n ========================= ACTUALIZAR PLAN MANTO DE ACTIVO : $idactivo ($dataactualizar[1]) Y VARIABLECONTROL : $idvariablecontrol ($dataactualizar[0]) ============================= <br/> \n";
		$resultado = actionActualizacionPlanMantoActualizacionvarctrl($idactivo, $idvariablecontrol);
		// echo "<pre>resultado ";print_r($resultado);die;
	}

	echo "<br/> \n Fin cron actualización plan manto desde actualización valores variables de control.\n";
}catch (Exception $e) {
	echo "\n Error en actualización plan manto desde actualización valores variables de control\n" . $e->errorMessage() . "\n";
}

/**
	* Edición plan mantenimiento cuando se realiza una actualizacion de la variable de control
	* @throws NotFoundHttpException if the model cannot be found
*/
function actionActualizacionPlanMantoActualizacionvarctrl($id_activo, $id_variable_control){
	try {
		date_default_timezone_set('America/Bogota');
		global $db2;
		$params = require('../config/params.php');

		$ied = CalculoIncrementoEstimadoDiario($id_activo, $id_variable_control)[$id_activo][$id_variable_control]['ied'];
		echo " \n <pre> ied = ";print_r($ied); // die;
		/*
		Se consulta la informacion de las ultimas tareas en los estados planeado, cerrado, programado, 
		para luego hacer la proyeccion de cada una ellas
		*/
		$tarea_plan_manto = Ultimastareas(
			[$id_activo]
			, [$id_variable_control]
			, [$params['estado_planeacion'], $params['estado_cierre'], $params['estado_programacion']]
			, [$params['politicas_manto']['MPFV'], $params['politicas_manto']['MPFF']]
		);
		// echo " \n<pre> tarea_plan_manto = ";print_r($tarea_plan_manto); // die;
		foreach($tarea_plan_manto AS $key => $datatareas){
			// echo " \n <pre>datatareas $key: ";print_r($datatareas);// die;
			$ind = 0;
			$array = [];
			$array[$ind] = [
				'id_tarea' => $datatareas['id_tarea'],
				'fecha_ejecucion' => date('Y-m-d', strtotime ($datatareas['fecha_fin'])),
				'vlr_var_ejecucion' => str_replace(',','',$datatareas['valor_var_actual']),
			];
			// echo "<pre>array = ";print_r($array);// die;

			// Se obtiene la informacion de las siguientes tareas a partir de la ultima anteriormente consultada
			$tareas = "
				SELECT 
					tarea.id_tarea,
					tarea.id_plan_trabajo,
					tarea.fecha_creacion,
					prioridad.plazo
				FROM tarea
				INNER JOIN tarea_estado on tarea_estado.id_tarea = tarea.id_tarea 
					AND tarea_estado.activate = 1 
					AND tarea_estado.id_estado NOT IN (".$params['estado_anulada'].",".$params['estado_cierre'].")
				LEFT JOIN prioridad ON prioridad.id_prioridad = tarea.id_prioridad
				WHERE tarea.id_tarea_politica = ".$datatareas['id_tarea_politica']." 
					AND tarea.id_activo = ".$datatareas['id_activo']." 
					AND tarea.id_tarea > ".$datatareas['id_tarea']." 
					AND tarea.activate = 1
				ORDER BY tarea.id_tarea ASC
			";
			if($db2->consulta($tareas)->num_rows>0){
				// echo "<pre>tareas ";print_r($tareas);
				// die;
			}

			foreach($db2->consulta($tareas) AS $data_tarea) {
// echo "\n<pre>data_tarea: ";print_r($data_tarea);
// echo "\n<pre>array $ind: ";print_r($array[$ind]);

echo '\n <br/> ied '.$ied;
echo '\n <br/> valor_frecuencia: '.$datatareas['valor_frecuencia'];
echo '\n <br/> fecha_ejecucion: '.$array[$ind]['fecha_ejecucion'];
echo '\n <br/> Operacion: '.$array[$ind]['fecha_ejecucion'].' + '.$datatareas['valor_frecuencia'].' / '.$ied;
// echo '<br/>=> '.$array[$ind]['fecha_ejecucion'].' + '.$datatareas['valor_frecuencia'] / $ied;









				$nueva_fecha_inicio = date('Y-m-d', strtotime ( "+".floor($datatareas['valor_frecuencia'] / $ied)." days" , strtotime ($array[$ind]['fecha_ejecucion'])));				
				$nueva_fecha_fin = date('Y-m-d', strtotime ( "+".floor($data_tarea['plazo'])." days" , strtotime ($nueva_fecha_inicio)));
				$nueva_vlr_actual_var = $array[$ind]['vlr_var_ejecucion']+$datatareas['valor_frecuencia'];
				echo "\n<br>nueva progr tarea = ".$data_tarea['id_tarea'].' fecha inicio = '.$nueva_fecha_inicio.' fecha fin = '.$nueva_fecha_fin.' variable =  '.$nueva_vlr_actual_var;
echo '\n <br/>============================================================================<br/>';
				if($data_tarea['id_plan_trabajo']){
					$update_tarea = "
						UPDATE tarea SET 
							fecha_inicio='".$nueva_fecha_inicio."', 
							fecha_fin='".$nueva_fecha_fin."'
							-- , valor_var_actual='".$nueva_vlr_actual_var."' 
						WHERE id_tarea = $data_tarea[id_tarea]
					";
					// echo "<br/>$update_tarea";
					$db2->consulta($update_tarea);

					$update_planmanto = "
						UPDATE plan_trabajo SET 
							fecha_inicio='".$nueva_fecha_inicio."', 
							fecha_final='".$nueva_fecha_fin."'
							-- , valor_variable='".$nueva_vlr_actual_var."'
						WHERE id_plan_trabajo = $data_tarea[id_plan_trabajo]
					";
					// echo "<br/>$update_planmanto";
					$db2->consulta($update_planmanto);
				}

				$array[++$ind] = [
					'id_tarea' => $data_tarea['id_tarea'],
					'fecha_ejecucion' => $nueva_fecha_inicio,
					'vlr_var_ejecucion' => $nueva_vlr_actual_var,
				];
			}
		}
	} catch (Exception $e) {
		echo 'Excepción capturada: ',  $e->getMessage(), "\n";
	}
}

/**
	* Calcular incremento estimado diario del activo con base en historico
	* Recibe id_activo
	* @return retorna array con valores ied de las variables de control del activo
**/
function CalculoIncrementoEstimadoDiario($id_activo, $id_variable_control){
	try {
		global $db2;
		$params = require('../config/params.php');
		// echo "<pre>params = ";print_r($params);

		// $id_empresa = Yii::$app->user->identity->id_empresa;
		// $id_version_pesv = Yii::$app->user->identity->id_version_pesv;
		$id_empresa = 1;
		$id_version_pesv = 1;
		$query = "
			SELECT 
				activo.id_activo,
				variable_control_activo.id_variable_control,
				variable_control.codigo,
				variable_control.nombre,
				variable_control_activo.valor_max_diario AS ied_max,
				variable_control_activo.ied_estimado_diario AS ied,
				CASE WHEN id_valor_variable_activo IS NULL THEN 0 ELSE id_valor_variable_activo END AS id_valor_variable_activo,
				CASE WHEN valor_variable_activo.fecha_lectura IS NOT NULL THEN valor_variable_activo.fecha_lectura
				WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
				ELSE activo.fecha_creacion END 
				AS fecha_valor_variable,
				CASE WHEN valor_variable_activo.valor_variable IS NOT NULL THEN valor_variable_activo.valor_variable
				ELSE variable_control_activo.valor_variable END 
				AS valor_variable,
				variable_control_activo.num_variable
			FROM activo
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.id_variable_control IN ($id_variable_control)
			INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
			LEFT JOIN valor_variable_activo ON variable_control_activo.id_activo = valor_variable_activo.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control
			WHERE activo.id_version_pesv = ".$id_version_pesv." AND activo.id_activo IN ($id_activo) -- AND activo.activate = 1
			ORDER BY activo.id_activo, variable_control_activo.num_variable, id_valor_variable_activo DESC
			LIMIT ".(isset($params['datos_historicos_ied'][$id_empresa])?$params['datos_historicos_ied'][$id_empresa]:1000000)
		; // echo "<pre>".$query;// exit("<pre>".$query);
		$activos = $db2->consulta($query);
		// echo "<pre>->";print_r($activos);
		$array_data = [];
		// Se agrupa registros por variable
		foreach($activos as $key => $value) {
			$array_data[$value['id_activo']][$value['id_variable_control']][] = $value;
		}
		// echo "<pre>->";print_r($array_data);die;

		foreach($array_data as $key_activo => $variable) {
			foreach($variable as $key_variable => $datos) {
				$array = [];$fecha_anterior = null;$valor_anterior = null;
				foreach($datos as $id => $registro) {
					if(!isset($fecha_anterior)){
						$fecha_anterior = $registro['fecha_valor_variable'];
						$valor_anterior = $registro['valor_variable'];
					}else{
						$datetime1 = date_create($fecha_anterior);
						$datetime2 = date_create($registro['fecha_valor_variable']);
						$interval = date_diff($datetime2, $datetime1);
						$dif_dias = $interval->format('%R%a');
						$dif_kms = $valor_anterior - $registro['valor_variable'];
						// echo " \n<br/> dif_dias: ".$fecha_anterior. ' - '. $registro['fecha_valor_variable'].' = '.$dif_dias;
						// echo " \n<br/> dif_kms: ".$valor_anterior.' - '.$registro['valor_variable'].' = '.$dif_kms;
						// echo " \n<br/> delta: ".$dif_kms.' / '.$dif_dias.' = '.($dif_kms / (($dif_dias > 0)?$dif_dias:1));
						// echo " \n<br><hr/>";
						$array[] = $dif_kms / (($dif_dias > 0)?$dif_dias:1);
						$fecha_anterior = $registro['fecha_valor_variable'];
						// $valor_anterior = number_format($registro['valor_variable'],0);
						$valor_anterior = $registro['valor_variable'];
					}
				}
				
				if(count($array ?? [])>0){
					if((array_sum($array) / count($array))<1){
						$ied = 1;
					}else{
						$ied = array_sum($array) / count($array);
					}
				}else{
					$ied = $registro['ied'];
				}
				// echo "IED = suma(";print_r($array);echo") / contar(";print_r($array);echo ") = ".$ied;

				$array_ied[$key_activo][$key_variable] = [
					'codigo_var' => $registro['codigo'],
					'nombre_var' => $registro['nombre'],
					'num_variable' => $registro['num_variable'],
					// 'ied' => (round(array_sum($array) / (count($array)>0?count($array):1),0)) > 0?round(array_sum($array) / (count($array)>0?count($array):1),0):$registro['ied'],
					'ied' => $ied,
					'IedMax' => $registro['ied_max']
				];
			}
		}
		// echo "<pre>->array_ied ";print_r($array_ied);die;

		return $array_ied;
	} catch (Exception $e) {
		echo 'Excepción capturada: ',  $e->getMessage(), "\n";
	}
}

/*
** Este metodo es para consultar las ultimas preventivas
*/
function Ultimastareas($id_activo = null, $id_variable_control = null, $id_estados = null, $id_politicas = null){
	global $db2;

	// echo " \n id_activo ".$id_activo;
	// echo " \n id_variable_control ".$id_variable_control;
	// echo " \n id_estados ";print_r($id_estados);
	// echo " \n id_politicas ";print_r($id_politicas);
	if(!$id_activo || !$id_variable_control || !$id_estados || !$id_politicas){
		$result = [];
	}

	$select = "
		SELECT * FROM (
			SELECT
				tarea.id_tarea
				, tarea_politica.id_tarea_teorica
,(SELECT complemento FROM tarea_teorica WHERE id_tarea_teorica = tarea_politica.id_tarea_teorica) AS tarea
				, tarea.id_tarea_politica
				, tarea.id_politica
				, tarea.id_activo
				, tarea.fecha_fin
				, tarea.valor_var_actual
				, tarea.id_variable_control
				, tarea.id_plan_trabajo
				, frecuencia.valor AS valor_frecuencia
				, ROW_NUMBER() OVER (PARTITION BY tarea.id_tarea_politica, tarea.id_activo ORDER BY tarea.fecha_fin DESC, tarea.valor_var_actual DESC) AS rn
			FROM tarea
			INNER JOIN tarea_estado on tarea_estado.id_tarea = tarea.id_tarea 
				AND tarea_estado.activate = 1 
				AND tarea_estado.id_estado IN (".implode(',',$id_estados).")
			INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
				AND tarea_politica.activate = 1 
				AND tarea_politica.id_politica IN (".implode(',',$id_politicas).")
			LEFT JOIN tarea_politica_frecuencia ON tarea_politica_frecuencia.id_tarea_politica = tarea_politica.id_tarea_politica 
				AND tarea_politica_frecuencia.activate = 1
			LEFT JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
			WHERE tarea.id_plan_trabajo IS NOT NULL
				AND tarea.id_variable_control IN (".implode(',',$id_variable_control).")
				AND tarea.id_activo IN (".implode(',',$id_activo).")
				AND tarea.id_politica IN (".implode(',',$id_politicas).")
		) AS A
		WHERE rn = 1
-- AND id_tarea_teorica in (2602)
	";
	// exit("<pre>".$select);
	$array_data = [];
	foreach($db2->consulta($select) AS $key => $value) {
		$array_data[] = $value;
	}
	return $array_data;
}
/**
	* Crea cronograma proyectado de las tareas del programa de mantenimiento
**/
function CronogramaProyeccionPlan($array, $fecha_final, $fecha_inicio=null){
	// ini_set('memory_limit','-1');
	// ini_set('max_execution_time', 300);
	try {
		// echo "<pre>->";print_r($array);// echo 'fecha_final : '.$fecha_final; // die;
		$array_data = [];$i = 0;
		$fecha_ejecucion = $array['fecha_ejecucion'];
		$dias_incremento = ($array['valor_frecuencia']/$array['incr_est_diario'])>0?($array['valor_frecuencia']/$array['incr_est_diario']):1;
	
		$vlr_actual_var = $array['vlr_var_ejecucion'];			

		$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
		$dif_dias = $interval->format('%R%a');
		// Si la diferencia entre las fecha es mayor o cero se proyecta ejecuciones
		while($dif_dias >= 0){
			// Se limita cronograma si se pasa una fecha de inicio. 
			// Sino se toma desde la fecha del parametro $array . Para esto se pone diferencia en 0 para evadir condicion if
			if($fecha_inicio){// die('-');
				$diferencia = date_diff(date_create($fecha_inicio), date_create($fecha_ejecucion));
			}else{
				$diferencia = date_diff(date_create($fecha_ejecucion), date_create($fecha_ejecucion));
			}

			// Solo se toma en cuenta los registros de variable de control que sean mayores a la ultima generación
			if($diferencia->format('%R%a') >= 0 && $array['max_valor_variable_generado'] < $vlr_actual_var){
				$array_data[$i] = [
					'id_plan_trabajo' => $array['id_plan_trabajo'],
					'id_tarea_politica' => $array['id_tarea_politica'],
					'id_tarea_teorica' => $array['id_tarea_teorica'],
					'fecha_ejecucion' => $fecha_ejecucion,
					'incr_est_diario' => $array['incr_est_diario'],
					'id_variable_control' => $array['id_variable_control'],
					'dias_incremento' => $dias_incremento,
					'vlr_actual_var' => $vlr_actual_var,
					'id_activo' => $array['id_activo'],
				];
			}

			$vlr_actual_var = $vlr_actual_var + ($dias_incremento*$array['incr_est_diario']);
			$fecha_ejecucion = date('Y-m-d', strtotime ( "+".floor($dias_incremento)." days" , strtotime ($fecha_ejecucion)));
			$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
			$dif_dias = $interval->format('%R%a');
			$i++;
		}
		// echo "<pre>CronogramaProyeccionPlan : ";print_r($array_data);die;
		return $array_data;
	} catch (Exception $e) {
		echo 'Excepción capturada: ',  $e->getMessage(), "\n";
	}
}

