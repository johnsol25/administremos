<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author ctorres
* @date 2021-09-18
* @descripcion: Consulta para llenar la tabla clasifiacion padrinos para indicador de desempeño
*/
class principal {
    protected $conexion;
    protected $db;
    protected $correo;
	protected $nombreBD;

    function __construct() {
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$conexion = include(realpath(dirname(__FILE__)).'/../config/db.php');
		$data = explode(";",$conexion['dsn']);
		$this->nombreBD = str_replace('dbname=', '', $data[1]);
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para crear y llenar la tabla de clasificación de padrinos
    Editor: ctorres
    Fecha: 2021-09-18
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			echo "\Inicio cron temp_indicador_desempeno.\n";
        	mysqli_query($this->conexion, "START TRANSACTION");

			$select_1 = "
				SELECT 
				    `resultado_padrino`.*,
				    row_number() over (partition by `resultado_padrino`.`grupo_padrino`,resultado_padrino.mes_programacion order by `resultado_padrino`.`calificacion` desc) AS `numero_consecutivo` 
				FROM (
				    SELECT 
				      if(`detalle_indicador_desempeno`.`grupo_padrino` is null,0,`detalle_indicador_desempeno`.`grupo_padrino`) AS `grupo_padrino`,
				      `detalle_indicador_desempeno`.`id_empleado_evaluar` AS `id_empleado_evaluar`,
				      CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 0 ELSE `resultado_mensual_indicador_desempeno`.`km_total` END AS km_total,
				      CASE WHEN (
				          SELECT `clasificacion_desempeno`.`nombre` 
				          FROM `clasificacion_desempeno` 
				          WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				          and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') IS NULL  
				        THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 'Revisar' ELSE 'Oro' END ) 
				        ELSE(
				          SELECT `clasificacion_desempeno`.`nombre` 
				          FROM `clasificacion_desempeno` 
				          WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				          and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') 
				      END
				       AS `clasificacion_km`,
				      CASE WHEN (
				          SELECT `clasificacion_desempeno`.`codigo_color` 
				          FROM `clasificacion_desempeno` 
				          WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				          and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') IS NULL 
				        THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN '#FF0000' ELSE '#FFFF00' END ) 
				        ELSE(
				          SELECT `clasificacion_desempeno`.`codigo_color` 
				          FROM `clasificacion_desempeno` 
				          WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				          and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') 
				      END
				        AS `color_clasificacion_km`,
				      `resultado_mensual_indicador_desempeno`.`porc_bono_nov` AS `porc_bono_nov`,
				      `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas` AS `porc_bono_nov_excluidas`,

				      (SELECT `clasificacion_desempeno`.`nombre` 
				        FROM `clasificacion_desempeno`
				        WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				        and `clasificacion_desempeno`.`clasificacion` = 'Bono') AS `clasificacion_bono`,
				      (SELECT `clasificacion_desempeno`.`codigo_color` 
				        FROM `clasificacion_desempeno` 
				        WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				        and `clasificacion_desempeno`.`clasificacion` = 'Bono') AS `color_clasificacion_bono`,
				      
				      CASE WHEN (truncate((`resultado_mensual_indicador_desempeno`.`km_total` + `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas`) / 2,2)) IS NULL
				        THEN 0 
				        ELSE truncate((`resultado_mensual_indicador_desempeno`.`km_total` + `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas`) / 2,2) 
				      END AS calificacion,
				      (SELECT `parametros_desempeno`.`clasificacion` 
				        FROM `parametros_desempeno` 
				        WHERE `parametros_desempeno`.`id_clasificacion_km` = 
				        (
				          CASE WHEN (
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') IS NULL  
				            THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 10 ELSE 6 END )
				            ELSE(
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') 
				          END
				        ) 
				        and `parametros_desempeno`.`id_clasificacion_bono` = 
				        (
				          CASE WHEN (
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Bono') IS NULL  
				            THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 5 ELSE 1 END )
				            ELSE(
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Bono') 
				          END
				        )
				      ) AS `clasificacion_calificacion`,
				      (SELECT `parametros_desempeno`.`codigo_color` 
				        FROM `parametros_desempeno` 
				        WHERE `parametros_desempeno`.`id_clasificacion_km` = 
				        (
				          CASE WHEN (
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') IS NULL  
				            THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 10 ELSE 6 END ) 
				            ELSE(
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`km_total` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Kilometros') 
				          END
				        ) 
				        and `parametros_desempeno`.`id_clasificacion_bono` = 
				        (
				          CASE WHEN (
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Bono') IS NULL  
				            THEN (CASE WHEN `resultado_mensual_indicador_desempeno`.`km_total` IS NULL THEN 5 ELSE 1 END )
				            ELSE(
				              SELECT `clasificacion_desempeno`.`id_clasificacion_desempeno` 
				              FROM `clasificacion_desempeno` 
				              WHERE `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas` between `clasificacion_desempeno`.`val_minimo` and `clasificacion_desempeno`.`val_maximo` 
				              and `clasificacion_desempeno`.`clasificacion` = 'Bono') 
				          END
				        )
				      ) AS `color_clasificacion_calificacion`,
				      `detalle_indicador_desempeno`.`mes_programacion` AS `mes_programacion`,
				      extract(year FROM `detalle_indicador_desempeno`.`fecha_programacion`) AS `ano_programacion` 
				    FROM `detalle_indicador_desempeno` 
				    INNER JOIN `resultado_mensual_indicador_desempeno` ON `detalle_indicador_desempeno`.`id_empleado_evaluar` = `resultado_mensual_indicador_desempeno`.`id_empleado_evaluar` 
				      AND detalle_indicador_desempeno.mes_programacion = resultado_mensual_indicador_desempeno.mes_programacion 
				      AND detalle_indicador_desempeno.ano_programacion = resultado_mensual_indicador_desempeno.ano_programacion
-- AND resultado_mensual_indicador_desempeno.id_empleado_evaluar = 556
-- WHERE detalle_indicador_desempeno.id_empleado_evaluar = 556
				    group by `detalle_indicador_desempeno`.`grupo_padrino`,`resultado_mensual_indicador_desempeno`.`id_empleado_evaluar`,`detalle_indicador_desempeno`.`mes_programacion`,`detalle_indicador_desempeno`.`ano_programacion` 
				    order by if(`detalle_indicador_desempeno`.`grupo_padrino` is null,
				      0,
				      `detalle_indicador_desempeno`.`grupo_padrino`),
				    truncate((`resultado_mensual_indicador_desempeno`.`km_total` + `resultado_mensual_indicador_desempeno`.`porc_bono_nov_excluidas`) / 2,2 ) desc
				  ) AS `resultado_padrino`
			"; 

			$resultados_1 = $this->db->consulta($select_1);

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'temp_clasificacion_padrinos';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			if(!$this->db->num_rows($data_tablas)){
				$create_tabla_db_1 = "CREATE TABLE `temp_clasificacion_padrinos` (
					grupo_padrino	int(11),
					id_empleado_evaluar	int(11),
					km_total	decimal(47,2),
					clasificacion_km	varchar(20),
					color_clasificacion_km	varchar(7),
					porc_bono_nov	decimal(39,2),
					porc_bono_nov_excluidas	decimal(39,2),
					clasificacion_bono	varchar(20),
					color_clasificacion_bono	varchar(7),
					calificacion	decimal(48,2),
					clasificacion_calificacion	varchar(20),
					color_clasificacion_calificacion	varchar(7),
					mes_programacion	int(2),
					ano_programacion	int(4),
					numero_consecutivo	bigint(21)
				)";
				$this->db->consulta($create_tabla_db_1);
			}else{
				$drop_tabla_db_1 = "
					DELETE FROM temp_clasificacion_padrinos;
				";
				$this->db->consulta($drop_tabla_db_1);
			}

			while($array_data = $this->db->fetch_array($resultados_1)){
				$insert_tabla_db = "INSERT INTO temp_clasificacion_padrinos (grupo_padrino, id_empleado_evaluar, km_total, clasificacion_km, color_clasificacion_km, porc_bono_nov, porc_bono_nov_excluidas, clasificacion_bono, color_clasificacion_bono, calificacion, clasificacion_calificacion, color_clasificacion_calificacion, mes_programacion, ano_programacion, numero_consecutivo) 
				 VALUES (".$array_data['grupo_padrino'].",".$array_data['id_empleado_evaluar'].",".$array_data['km_total'].",'".$array_data['clasificacion_km']."','".$array_data['color_clasificacion_km']."',".$array_data['porc_bono_nov'].",".$array_data['porc_bono_nov_excluidas'].",'".$array_data['clasificacion_bono']."','".$array_data['color_clasificacion_bono']."',".$array_data['calificacion'].",'".$array_data['clasificacion_calificacion']."','".$array_data['color_clasificacion_calificacion']."',".$array_data['mes_programacion'].",".$array_data['ano_programacion'].",".$array_data['numero_consecutivo'].");";

				$this->db->consulta($insert_tabla_db);
			}

			//CONSULTA PARA LLENAR TABLA TEMP_INDICADOR_DESEMPENO
			$select_2 = "
				SELECT
					resultados.id_empleado_evaluar AS id_empleado_evaluar,
					foto AS foto_empleado,
					nombre_empleado,
					codigo AS codigo_empleado,
					identificacion_empleado AS cedula_empleado,
					contratado AS contratado_empleado,
					fecha_ingreso AS fecha_ingreso_empleado,
					fecha_retiro AS fecha_retiro_empleado,
					antiguedad AS antiguedad_empleado,
					fecha_nacimiento AS fecha_nacimiento_empleado,
					CASE WHEN edad IS NULL THEN 0 ELSE edad END AS edad_empleado,
					cargo AS cargo_empleado,
					resultados.ano_programacion,
					resultados.mes_programacion,
					CASE WHEN bono 
					  THEN bono 
					  ELSE 0 
					END AS bono_activo_empleado,
					resultados.bono_inicial,
					resultados.bono_final,
					resultados.porc_bono_nov,
					resultados.porc_bono_nov_excluidas,
					resultados.clasificacion_bono,
					resultados.color_clasificacion_bono,
					valor_atributo AS valor_atributo_empleado,
					resultados.variable_control,
					resultados.valor_prog_final,
					resultados.valor_ejec_final,
					resultados.km_total AS porc_var_total,
					resultados.clasificacion_km AS clasificacion_var,
					resultados.color_clasificacion_km AS color_clasificacion_var,
					resultados.calificacion,
					resultados.clasificacion_calificacion,
					resultados.color_clasificacion_calificacion,
					resultados.posicion_global,
					resultados.numero_consecutivo AS posicion_grupal,
					CASE WHEN resultados.prom_grupo 
					  THEN resultados.prom_grupo 
					  ELSE 0 
					END AS prom_padrino,
					resultados.grupo_padrino,
					resultados.nombre_padrino
				FROM detalle_indicador_desempeno
				INNER JOIN (
					SELECT
						  padrino.prom_grupo as prom_grupo,
						  padrino.nombre_padrino as nombre_padrino,
						  resultados_ordenados.*,
						  resultado_mensual_indicador_desempeno.variable_control AS variable_control,
						  resultado_mensual_indicador_desempeno.valor_var_programacion_total AS valor_prog_final,
						  resultado_mensual_indicador_desempeno.valor_var_ejecucion_total AS valor_ejec_final,
						  resultado_mensual_indicador_desempeno.bono AS bono_inicial,
						  case WHEN resultado_mensual_indicador_desempeno.bono_final<0 
							THEN 0 ELSE resultado_mensual_indicador_desempeno.bono_final 
						  END AS bono_final,
						  row_number() over (partition by resultados_ordenados.mes_programacion,resultados_ordenados.ano_programacion order by `resultados_ordenados`.`calificacion` desc) AS `posicion_global`
					FROM (
						SELECT *
						FROM temp_clasificacion_padrinos
						GROUP BY id_empleado_evaluar,mes_programacion,ano_programacion
						ORDER BY calificacion DESC
					) as resultados_ordenados 
					INNER JOIN resultado_mensual_indicador_desempeno 
					ON resultados_ordenados.id_empleado_evaluar=resultado_mensual_indicador_desempeno.id_empleado_evaluar
					AND resultados_ordenados.mes_programacion = resultado_mensual_indicador_desempeno.mes_programacion 
					AND resultados_ordenados.ano_programacion = resultado_mensual_indicador_desempeno.ano_programacion
-- AND resultados_ordenados.id_empleado_evaluar = 556
					LEFT JOIN(
						SELECT 
							UPPER(CONCAT(TRIM(padrino.nombre),' ',TRIM(padrino.apellido))) as nombre_padrino,
							temp_clasificacion_padrinos.grupo_padrino,
							temp_clasificacion_padrinos.ano_programacion,
							temp_clasificacion_padrinos.mes_programacion,
							TRUNCATE(AVG(temp_clasificacion_padrinos.calificacion),2) AS prom_grupo
						FROM temp_clasificacion_padrinos
						INNER JOIN empleado AS padrino ON padrino.id_empleado = temp_clasificacion_padrinos.grupo_padrino
						group by grupo_padrino,ano_programacion,mes_programacion
					) as padrino ON resultados_ordenados.mes_programacion = padrino.mes_programacion
					AND resultados_ordenados.ano_programacion = padrino.ano_programacion
					AND resultados_ordenados.grupo_padrino = padrino.grupo_padrino
				) AS resultados ON 
				-- resultados.id_empleado_evaluar=detalle_indicador_desempeno.id_empleado -- cambio para que se vean todas las personas asi no tenga novedad
				resultados.id_empleado_evaluar=detalle_indicador_desempeno.id_empleado_evaluar
-- WHERE detalle_indicador_desempeno.id_empleado_evaluar = 556
				GROUP BY detalle_indicador_desempeno.id_empleado_evaluar, resultados.mes_programacion, resultados.ano_programacion;
			"; 

			$resultados_2 = $this->db->consulta($select_2);

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'temp_indicador_desempeno';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			// Insertar tareas solicitadas activos
			if(!$this->db->num_rows($data_tablas)){
				$create_tabla_db_2 = "CREATE TABLE `temp_indicador_desempeno` (
					-- Datos del empleado 
					id_empleado_evaluar int(15),
					foto_empleado	varchar(255),
					nombre_empleado	varchar(255),
					codigo_empleado	varchar(25),
					cedula_empleado	int(15),
					contratado_empleado	varchar(3),
					fecha_ingreso_empleado varchar(10),
					fecha_retiro_empleado varchar(10),
					antiguedad_empleado	decimal(10,2),
					fecha_nacimiento varchar(10),
					edad_empleado decimal(10,2),
					cargo_empleado varchar(255),
					ano_programacion int(4),
					mes_programacion int(2),

					-- Datos del bono 
					bono_activo_empleado decimal(20,2),
					bono_inicial decimal(20,2),
					bono_final decimal(20,2),
					porc_bono decimal(20,2),
					porc_bono_nov_excluidas decimal(20,2),
					clasificacion_bono varchar(10),
					color_clasificacion_bono  varchar(10),
					valor_atributo_empleado	varchar(100),

					-- -- Datos del kilometraje
					variable_control varchar(10),
					valor_prog_final decimal(20,2),
					valor_ejec_final decimal(20,2),
					porc_var_total decimal(20,2),
					clasificacion_var varchar(10),
					color_clasificacion_var varchar(10),

					-- --Datos generales
					calificacion decimal(20,2),
					clasificacion_calificacion varchar(10),
					color_clasificacion_calificacion varchar(10),
					posicion_global bigint(21),
					posicion_grupal bigint(21),
					prom_padrino decimal(20,2),
					grupo_padrino int(15),
					nombre_padrino varchar(255)
				)";

				$this->db->consulta($create_tabla_db_2);
			}else{
				$drop_tabla_db_2 = "
					DELETE FROM temp_indicador_desempeno;
				";
				$this->db->consulta($drop_tabla_db_2);
			}

			while($array_data = $this->db->fetch_array($resultados_2)){
				$insert_tabla_db_2 = "INSERT INTO temp_indicador_desempeno
					(id_empleado_evaluar,foto_empleado, nombre_empleado, codigo_empleado, cedula_empleado, contratado_empleado, fecha_ingreso_empleado, fecha_retiro_empleado, antiguedad_empleado, fecha_nacimiento, edad_empleado, cargo_empleado, ano_programacion, mes_programacion, bono_activo_empleado, bono_inicial, bono_final, porc_bono, porc_bono_nov_excluidas, clasificacion_bono, color_clasificacion_bono, valor_atributo_empleado, variable_control, valor_prog_final, valor_ejec_final, porc_var_total, clasificacion_var, color_clasificacion_var, calificacion, clasificacion_calificacion, color_clasificacion_calificacion, posicion_global, posicion_grupal, prom_padrino, grupo_padrino, nombre_padrino) 
					VALUES (".$array_data['id_empleado_evaluar'].",'".$array_data['foto_empleado']."','".$array_data['nombre_empleado']."','".$array_data['codigo_empleado']."',".$array_data['cedula_empleado'].",'".$array_data['contratado_empleado']."','".$array_data['fecha_ingreso_empleado']."','".$array_data['fecha_retiro_empleado']."',".$array_data['antiguedad_empleado'].", '".$array_data['fecha_nacimiento_empleado']."',".$array_data['edad_empleado'].",'".$array_data['cargo_empleado']."',".$array_data['ano_programacion'].",".$array_data['mes_programacion'].", ".$array_data['bono_activo_empleado'].",".$array_data['bono_inicial'].",".$array_data['bono_final'].",".$array_data['porc_bono_nov'].",".$array_data['porc_bono_nov_excluidas']." ,'".$array_data['clasificacion_bono']."','".$array_data['color_clasificacion_bono']."','".$array_data['valor_atributo_empleado']."' ,'".$array_data['variable_control']."',".$array_data['valor_prog_final'].", ".$array_data['valor_ejec_final'].",".$array_data['porc_var_total'].",'".$array_data['clasificacion_var']."','".$array_data['color_clasificacion_var']."',".$array_data['calificacion'].",'".$array_data['clasificacion_calificacion']."', '".$array_data['color_clasificacion_calificacion']."',".$array_data['posicion_global']." ,".$array_data['posicion_grupal'].",".$array_data['prom_padrino'].",".$array_data['grupo_padrino'].",'".$array_data['nombre_padrino']."');";

				// echo "<pre>";print_r($insert_tabla_db_2);

				$this->db->consulta($insert_tabla_db_2);

				// $VARIABLE=$insert_tabla_db_2;
			}

		  	mysqli_query($this->conexion, "COMMIT");
		  	echo "\Fin cron temp_indicador_desempeno.\n";

		}catch (Exception $e) {
			echo "\n Error Consulta informacion clasificacion padrinos no generado\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
	}

	function quitar_tildes($cadena) {
		$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú","ñ","À","Ã","Ì","Ò","Ù","Ã™","Ã ","Ã¨","Ã¬","Ã²","Ã¹","ç","Ç","Ã¢","ê","Ã®","Ã´","Ã»","Ã‚","ÃŠ","ÃŽ","Ã”","Ã›","ü","Ã¶","Ã–","Ã¯","Ã¤","«","Ò","Ã","Ã„","Ã‹");
		$permitidas= array ("a","e","i","o","u","A","E","I","O","U","n","N","A","E","I","O","U","a","e","i","o","u","c","C","a","e","i","o","u","A","E","I","O","U","u","o","O","i","a","e","U","I","A","E");
		$texto = str_replace($no_permitidas, $permitidas ,$cadena);
		return $texto;
	}
}
$salida = new principal();
$salida->fn_consulta_info();