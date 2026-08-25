<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar plan de mantenimiento para los activos de la empresa
*/
class plan_mantenimiento {
    protected $conexion;
    protected $db;

    function __construct() {
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
    }

	/*
    Descripcion: metodo para consulta de la proyeccion del plan de mantenimiento de la proxima semana para los activos
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo "\nInicio cron creacion plan de mantenimiento.\n";
			$fecha_limite = date('Y-m-d', strtotime('sunday')); //Obtener domingo de la semana actual
			// $fecha_limite = '2018-06-03'; //Obtener domingo de la semana actual
			$sql = "
				SELECT 
					pla_tra.nombre AS actividad,
					CASE WHEN kms.kilometraje_actual IS NULL THEN act.valor_variable_kms ELSE kms.kilometraje_actual END kilometraje_actual,
					act.id_variable_control,  
					var_con.nombre AS variable_control,
					act.valor_variable_horas,
					pla_tra.frecuencia,
					tar.id_tarea_politica,
					tar.incremento_diario,
					tar.observacion,
					tar.id_zona_maquina,
					tar.id_responsable,
					tar.id_oficio,
					tar.id_sintoma,
					tar.id_prioridad,
					tar.id_causa_basica,
					MAX(pla_tra.id_plan_trabajo) AS id_plan_trabajo,
					MAX(tar.fecha_ultimo_manto) AS fecha_ultimo_manto,
					MAX(tar.fecha_proximo_manto) AS fecha_proximo_manto,
					-- ADDDATE(MAX(tar.fecha_proximo_manto), INTERVAL round((tie.dias)+(tie.horas/24)+(tie.minutos/1440),1)DAY) AS fecha_fin,
					round((tie.dias)+(tie.horas/24)+(tie.minutos/1440),0) AS dias_ejecucion,
					tie.dias,
					tie.horas,
					tie.minutos,
					act.id_activo
				FROM activo AS act
				INNER JOIN variable_control AS var_con ON var_con.id_variable_control = act.id_variable_control
				LEFT JOIN (
				  SELECT ali.id_activo, ali.codigo, ali.placa, MAX(Kilometraje) AS kilometraje_actual 
				  FROM alistamiento AS ali WHERE ali.activate = 1 GROUP BY 1,2,3
				) AS kms ON kms.id_activo = act.id_activo AND kms.codigo = act.codigo AND kms.placa = act.placa
				INNER JOIN plan_trabajo AS pla_tra ON pla_tra.id_activo = act.id_activo AND pla_tra.codigo_activo = act.codigo 
				    AND pla_tra.placa = act.placa 
				    AND CAST(pla_tra.fecha_inicio AS date) <= CURRENT_DATE 
				    AND CAST(pla_tra.fecha_final AS date) >= CURRENT_DATE 
				    AND pla_tra.activate = 1
				INNER JOIN tarea AS tar ON tar.id_plan_trabajo = pla_tra.id_plan_trabajo AND tar.activate = 1
				INNER JOIN tiempo AS tie ON tie.id_tarea = tar.id_tarea AND tie.id_tarea_politica = tar.id_tarea_politica AND tie.activate = 1
				WHERE act.activate = 1
        		GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15
			";//echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			if($this->db->num_rows($consulta)>0){
				while($resultados = $this->db->fetch_array($consulta)){ 
					echo "<table border=1>";
					echo '<tr><th colspan=11>'.$resultados['actividad'].'</th></tr>';
					echo '<tr>
							<th>ACTIVO</th>
							<th>ACTIVIDAD</th>
							<th>KILOMETRAJE ACTUAL</th>
							<th>FRECUENCIA</th>
							<th>INCREMENTO DIARIO</th>
							<th>VARIABLE CONTROL</th>
							<th>FECHA ULTIMO MANTO</th>
							<th>FECHA PROXIMO MANTO</th>
							<th>FECHA INICIO MANTO</th>
							<th>DIAS EJECUCIÓN</th>
							<th>FECHA FIN MANTO</th>
						</tr>';

					$date2 = new DateTime($fecha_limite);
					$fecha_ultimo_manto = $resultados['fecha_proximo_manto'];
					$date1 = new DateTime($fecha_ultimo_manto);
					while ($date1 < $date2){
						$fecha_proximo_manto = $this->proyeccionManto($resultados['frecuencia'], $resultados['incremento_diario'], $fecha_ultimo_manto);
						$date1 = new DateTime($fecha_proximo_manto);
						$fecha_fin = date ( 'Y-m-j' ,strtotime ( '+'.$resultados['dias_ejecucion'].' day' , strtotime ( $fecha_proximo_manto ) ) );
						//Para que no se pase de la fecha limite
						if($date1 < $date2){
							echo '<tr>
									<td>'.$resultados['id_activo'].'</td>
									<td>'.$resultados['actividad'].'</td>
									<td>'.$resultados['kilometraje_actual'].'</td>
									<td>'.$resultados['frecuencia'].'</td>
									<td>'.$resultados['incremento_diario'].'</td>
									<td>'.$resultados['variable_control'].'</td>
									<td>'.$fecha_ultimo_manto.'</td>
									<td>'.$fecha_proximo_manto .'</td>
									<td>'.$fecha_proximo_manto .'</td>
									<td>'.$resultados['dias_ejecucion'].'</td>
									<td>'.$fecha_fin .'</td>
								</tr>';

							//Se inserta nueva tarea
							$insert = "
								INSERT INTO tarea(
								  observacion,
								  usuario_id,
								  incremento_diario,
								  fecha_ultimo_manto,
								  fecha_proximo_manto,
								  fecha_inicio,
								  fecha_fin,
								  urgente,
								  fecha_creacion,
								  activate,
								  id_zona_maquina,
								  id_responsable,
								  id_oficio,
								  id_sintoma,
								  id_prioridad,
								  id_causa_basica,
								  id_plan_trabajo,
								  id_tarea_politica,
								  id_activo
								) VALUES (
								  '$resultados[observacion]',
								  1,
								  $resultados[incremento_diario],
								  '$fecha_ultimo_manto',
								  '$fecha_proximo_manto',
								  '$fecha_proximo_manto',
								  '$fecha_fin',
								  0,
								  '".date('Y-m-d h:i:s')."',
								  1,
								  $resultados[id_zona_maquina],
								  $resultados[id_responsable],
								  $resultados[id_oficio],
								  $resultados[id_sintoma],
								  $resultados[id_prioridad],
								  $resultados[id_causa_basica],
								  $resultados[id_plan_trabajo],
								  $resultados[id_tarea_politica],
								  $resultados[id_activo]
								)
							";//echo"<pre>".$insert;
							$consulta1 = $this->db->consulta($insert);
							if(!isset($consulta1)){
								throw new Exception("Error al crear registro tarea de mantenimiento ".$resultados['actividad']);
							}

							//Se inserta estado abierto de la tarea
							$insert = "
							INSERT INTO tarea_estado(
							   id_estado
							  ,observacion
							  ,fecha_creacion
							  ,activate
							  ,id_tarea
							) VALUES (
							   1,
							  'estado generado por la creacion plan de mantenimiento',
							  '".date('Y-m-d h:i:s')."',
							  1,
							  (select max(id_tarea) FROM tarea WHERE id_tarea_politica = $resultados[id_tarea_politica] AND activate = 1)
							)
							";
							$consulta1 = $this->db->consulta($insert);
							if(!isset($consulta1)){
								throw new Exception("Error al crear estado de la tarea de mantenimiento ".$resultados['actividad']);
							}					

							//Se inserta tiempo de la nueva tarea
							$insert = "
								INSERT INTO tiempo(
								  dias
								  ,horas
								  ,minutos
								  ,usuario_id
								  ,fecha_creacion
								  ,activate
								  ,id_tarea_politica
								  ,id_tarea
								) VALUES (
								  $resultados[dias],
								  $resultados[horas],
								  $resultados[minutos],
								  1,
								  '".date('Y-m-d h:i:s')."',
								  1,
								  $resultados[id_tarea_politica],
								  (select max(id_tarea) FROM tarea WHERE id_tarea_politica = $resultados[id_tarea_politica] AND activate = 1)
								)
							";//echo"<pre>".$insert;//die;
							$consulta1 = $this->db->consulta($insert);
							if(!isset($consulta1)){
								throw new Exception("Error al crear registro tiempo tarea de mantenimiento ".$resultados['actividad']);
							}

						}			
						$fecha_ultimo_manto = $fecha_proximo_manto;
					}
					echo "</table>";
				}
			}
		  	echo "\Fin cron creacion plan de mantenimiento.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion plan mantenimiento\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    protected function proyeccionManto($frecuencia, $incremento_diario, $fecha_ultimo_manto){
		$nuevafecha = strtotime ( '+'.ceil($frecuencia/$incremento_diario).' day' , strtotime ( $fecha_ultimo_manto));
		$nuevafecha = date ( 'Y-m-d' , $nuevafecha );
		return $nuevafecha;
    }
}
$salida = new plan_mantenimiento();
$salida->fn_consulta_info();