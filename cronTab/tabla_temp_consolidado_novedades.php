<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2025-02-13
* @descripcion: consulta para guardar consolidacion de las novedades realizadas los activos de la empresa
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
		@include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$conexion = include(realpath(dirname(__FILE__)).'/../config/db.php');
		$data = explode(";",$conexion['dsn']);
		$this->nombreBD = str_replace('dbname=', '', $data[1]);
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consultar las novedades realizadas a los activos en el modulo control de activos 
    Editor: jjsolano
    Fecha: 2025-02-13
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d H:i:s')." Inicio cron tabla_temp_consolidado_novedades";

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'tabla_temp_consolidado_novedades';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			if(!$this->db->num_rows($data_tablas)){
				// // echo "<pre>data = ";print_r($data['num_rows']));

				$create_tabla_db = "
					CREATE TABLE tabla_temp_consolidado_novedades (
						id_tabla int(11) NOT NULL AUTO_INCREMENT,
						id_nro_revision varchar(50),
						nro_novedad varchar(50),
						fecha_reporte varchar(25) DEFAULT NULL,
						fecha_creacion varchar(25) DEFAULT NULL,
						codigo varchar(25) DEFAULT NULL,
						placa_activo varchar(25) DEFAULT NULL,
						variable_control varchar(100) DEFAULT NULL,
						valor_variable_control varchar(100),
						combustible varchar(100),
						modo_deteccion varchar(100),
						codigo_posible_responsable_dano varchar(50),
						identificacion_posible_responsable_dano varchar(50),
						posible_responsable_dano varchar(500),
						lugar_operacion varchar(255),
						subproceso varchar(255),
						solucion_novedad varchar(500),
						id_sistema_gestor varchar(500),
						novedad text,
						observaciones varchar(1000),
						estado_novedad varchar(255),
						id_usuario varchar(25),
						nombre_usuario_creador varchar(500),
						id_pregunta varchar(25),
						descartada varchar(11),
						id_usuario_descarta varchar(11),
						usuario_descarta varchar(500),
						motivo_descarte varchar(500),
						fecha_descarte varchar(25),
						id_empleado_responsable varchar(25),
						empleado_responsable varchar(500),
						id_tipo_alistamiento varchar(25),
						solucionada varchar(11),
						id_solucion_novedad varchar(25),
						fecha_solucion varchar(25),
						-- id_tarea_solicitada varchar(1000),
						-- CONCAT(parte.nombre, ' ', accion.nombre) AS nombre_tarea,
						-- nro_ot varchar(1000),
						fecha_creacion_registro VARCHAR(25),
						PRIMARY KEY (id_tabla)
					);
				";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);
			}else{
				$delete_rows_tabla = "DELETE FROM tabla_temp_consolidado_novedades";
				// echo "<pre>";print_r($delete_rows_tabla);
				$this->db->consulta($delete_rows_tabla);
			}

			$select_2 = "
				SELECT
				  ali.id_alistamiento
				  , ali.nro_revision
				  , ali.fecha_reporte
				  , ali.fecha_creacion
				  , ali.codigo
				  , ali.placa
				  , variable_control.nombre AS variable_control
				  , ali.valor_variable
				  , ali.combustible
				  , modo_deteccion.nombre AS modo_deteccion
				  , respdano.codigo AS codigo_posible_responsable_dano
				  , respdano.nro_identificacion identificacion_posible_responsable_dano
				  , CONCAT(TRIM(respdano.nombre),' ',TRIM(respdano.apellido)) AS posible_responsable_dano
				  , lugar_operacion.nombre AS lugar_operacion
				  , subproceso.nombre AS subproceso
				  , solucion_novedad.nombre AS solucion_novedad
				  , ali.id_sistema_operaciones AS id_sistema_gestor
				  , ali.novedad
				  , ali.instruccion_recibida AS observaciones
				  , (
						CASE
						  WHEN ali.solucionada IS NOT NULL THEN 'solucionada'
						  WHEN ali.descartada IS NOT NULL THEN 'descartada'
						  WHEN orden_trabajo.ids_ordenes_trabajo IS NOT NULL THEN 'gestionada'
						  ELSE 'sin gestionar'
						END
					) AS estado_novedad
				  , ali.usuario_id
				  , CONCAT(TRIM(crea.nombre),' ',TRIM(crea.apellido)) AS nombre_usuario_creador
				  , ali.id_pregunta
				  , ali.descartada
				  , ali.usuario_descarta AS id_usuario_descarta
				  , CONCAT(TRIM(empdesc.nombre),' ',TRIM(empdesc.apellido)) AS usuario_descarta
				  , ali.motivo_descarte
				  , ali.fecha_descarte
				  , ali.id_empleado_responsable
				  , CONCAT(TRIM(resp.nombre),' ',TRIM(resp.apellido)) AS empleado_responsable
				  , ali.id_tipo_alistamiento
				  , ali.solucionada
				  , ali.id_solucion_novedad
				  , ali.fecha_solucion
				FROM alistamiento AS ali
				LEFT JOIN variable_control ON variable_control.id_variable_control = ali.id_variable_control
				LEFT JOIN modo_deteccion ON modo_deteccion.id_modo_deteccion = ali.id_modo_deteccion
				LEFT JOIN lugar_operacion ON lugar_operacion.id_lugar_operacion = ali.id_lugar_operacion
				LEFT JOIN subproceso ON subproceso.id_subproceso = ali.id_subproceso
				LEFT JOIN solucion_novedad ON solucion_novedad.id_solucion_novedad = ali.id_solucion_novedad
				LEFT JOIN empleado AS respdano ON ali.id_empleado_responsable = respdano.id_empleado
				INNER JOIN usuario_empleado ON usuario_empleado.id = ali.usuario_id
				INNER JOIN empleado AS crea ON crea.id_empleado = usuario_empleado.id_empleado
				LEFT JOIN empleado AS resp ON ali.id_empleado_responsable = resp.id_empleado
				LEFT JOIN (
					SELECT tarea.id_alistamiento, GROUP_CONCAT(tarea.id_orden_trabajo) AS ids_ordenes_trabajo
					FROM tarea 
					WHERE tarea.activate = 1
					GROUP BY tarea.id_alistamiento
				) AS orden_trabajo ON orden_trabajo.id_alistamiento = ali.id_alistamiento
				LEFT JOIN usuario_empleado AS usuempdesc ON usuempdesc.id = ali.usuario_descarta
				LEFT JOIN empleado AS empdesc ON empdesc.id_empleado = usuempdesc.id_empleado
				WHERE ali.activate = 1
-- and ali.id_alistamiento = 14770
				-- LIMIT 1 OFFSET 33754
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$i = 1;

			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;

				// echo "<br/>=======================>".$array_data['id_alistamiento'];

				if($this->params['tipo_letra'] == 'none'){
					$array_data['codigo'] = $array_data['codigo'];
					$array_data['placa'] = $array_data['placa'];
					$array_data['variable_control'] = $array_data['variable_control'];
					$array_data['modo_deteccion'] = $array_data['modo_deteccion'];
					$array_data['codigo_posible_responsable_dano'] = $array_data['codigo_posible_responsable_dano'];
					$array_data['posible_responsable_dano'] = $array_data['posible_responsable_dano'];
					$array_data['lugar_operacion'] = $array_data['lugar_operacion'];
					$array_data['subproceso'] = $array_data['subproceso'];
					$array_data['solucion_novedad'] = $array_data['solucion_novedad'];
					$array_data['novedad'] = $array_data['novedad'];
					$array_data['observaciones'] = $array_data['observaciones'];
					$array_data['estado_novedad'] = $array_data['estado_novedad'];
					$array_data['nombre_usuario_creador'] = $array_data['nombre_usuario_creador'];
					$array_data['motivo_descarte'] = $array_data['motivo_descarte']?$array_data['motivo_descarte']:null;
					$array_data['empleado_responsable'] = $array_data['empleado_responsable'];
				}
				if($this->params['tipo_letra'] == 'uppercase'){
					$array_data['codigo'] = mb_strtoupper($array_data['codigo']);
					$array_data['placa'] = mb_strtoupper($array_data['placa']);
					$array_data['variable_control'] = mb_strtoupper($array_data['variable_control']);
					$array_data['modo_deteccion'] = $array_data['modo_deteccion']?mb_strtoupper($array_data['modo_deteccion']):null;
					$array_data['codigo_posible_responsable_dano'] = $array_data['codigo_posible_responsable_dano']?mb_strtoupper($array_data['codigo_posible_responsable_dano']):null;
					$array_data['posible_responsable_dano'] = $array_data['posible_responsable_dano']?mb_strtoupper($array_data['posible_responsable_dano']):null;
					$array_data['lugar_operacion'] = $array_data['lugar_operacion']?mb_strtoupper($array_data['lugar_operacion']):null;
					$array_data['subproceso'] = $array_data['subproceso']?mb_strtoupper($array_data['subproceso']):null;
					$array_data['solucion_novedad'] = $array_data['solucion_novedad']?mb_strtoupper($array_data['solucion_novedad']):null;
					$array_data['novedad'] = mb_strtoupper($array_data['novedad']);
					$array_data['observaciones'] = $array_data['observaciones']?mb_strtoupper($array_data['observaciones']):null;
					$array_data['estado_novedad'] = mb_strtoupper($array_data['estado_novedad']);
					$array_data['nombre_usuario_creador'] = mb_strtoupper($array_data['nombre_usuario_creador']);
					$array_data['motivo_descarte'] = $array_data['motivo_descarte']?mb_strtoupper($array_data['motivo_descarte']):null;
					$array_data['empleado_responsable'] = $array_data['empleado_responsable']?mb_strtoupper($array_data['empleado_responsable']):null;
				}
				if($this->params['tipo_letra'] == 'lowercase'){
					$array_data['codigo'] = mb_strtolower($array_data['codigo']);
					$array_data['placa'] = mb_strtolower($array_data['placa']);
					$array_data['variable_control'] = mb_strtolower($array_data['variable_control']);
					$array_data['modo_deteccion'] = $array_data['modo_deteccion']?mb_strtolower($array_data['modo_deteccion']):null;
					$array_data['codigo_posible_responsable_dano'] = mb_strtolower($array_data['codigo_posible_responsable_dano']);
					$array_data['posible_responsable_dano'] = mb_strtolower($array_data['posible_responsable_dano']);
					$array_data['lugar_operacion'] = mb_strtolower($array_data['lugar_operacion']);
					$array_data['subproceso'] = mb_strtolower($array_data['subproceso']);
					$array_data['solucion_novedad'] = mb_strtolower($array_data['solucion_novedad']);
					$array_data['novedad'] = mb_strtolower($array_data['novedad']);
					$array_data['observaciones'] = $array_data['observaciones']?mb_strtolower($array_data['observaciones']):null;
					$array_data['estado_novedad'] = mb_strtolower($array_data['estado_novedad']);
					$array_data['nombre_usuario_creador'] = mb_strtolower($array_data['nombre_usuario_creador']);
					$array_data['motivo_descarte'] = $array_data['motivo_descarte']?mb_strtolower($array_data['motivo_descarte']):null;
					$array_data['empleado_responsable'] = mb_strtolower($array_data['empleado_responsable']);
				}
				if($this->params['tipo_letra'] == 'capitalize'){
					$array_data['codigo'] = ucwords(mb_strtolower($array_data['codigo']));
					$array_data['placa'] = ucwords(mb_strtolower($array_data['placa']));
					$array_data['variable_control'] = ucwords(mb_strtolower($array_data['variable_control']));
					$array_data['modo_deteccion'] = $array_data['modo_deteccion']?ucwords(mb_strtolower($array_data['modo_deteccion'])):null;
					$array_data['codigo_posible_responsable_dano'] = ucwords(mb_strtolower($array_data['codigo_posible_responsable_dano']));
					$array_data['posible_responsable_dano'] = ucwords(mb_strtolower($array_data['posible_responsable_dano']));
					$array_data['lugar_operacion'] = ucwords(mb_strtolower($array_data['lugar_operacion']));
					$array_data['subproceso'] = ucwords(mb_strtolower($array_data['subproceso']));
					$array_data['solucion_novedad'] = ucwords(mb_strtolower($array_data['solucion_novedad']));
					$array_data['novedad'] = ucwords(mb_strtolower($array_data['novedad']));
					$array_data['observaciones'] = $array_data['observaciones']?ucwords(mb_strtolower($array_data['observaciones'])):null;
					$array_data['estado_novedad'] = ucwords(mb_strtolower($array_data['estado_novedad']));
					$array_data['nombre_usuario_creador'] = ucwords(mb_strtolower($array_data['nombre_usuario_creador']));
					$array_data['motivo_descarte'] = $array_data['motivo_descarte']?ucwords(mb_strtolower($array_data['motivo_descarte'])):null;
					$array_data['empleado_responsable'] = ucwords(mb_strtolower($array_data['empleado_responsable']));
				}

				$insert_tabla_db = "
					INSERT INTO tabla_temp_consolidado_novedades(
					   id_tabla
					  ,id_nro_revision
					  ,nro_novedad
					  ,fecha_reporte
					  ,fecha_creacion
					  ,codigo
					  ,placa_activo
					  ,variable_control
					  ,valor_variable_control
					  ,combustible
					  ,modo_deteccion
					  ,codigo_posible_responsable_dano
					  ,identificacion_posible_responsable_dano
					  ,posible_responsable_dano
					  ,lugar_operacion
					  ,subproceso
					  ,solucion_novedad
					  ,id_sistema_gestor
					  ,novedad
					  ,observaciones
					  ,estado_novedad
					  ,id_usuario
					  ,nombre_usuario_creador
					  ,id_pregunta
					  ,descartada
					  ,id_usuario_descarta
					  ,usuario_descarta
					  ,motivo_descarte
					  ,fecha_descarte
					  ,id_empleado_responsable
					  ,empleado_responsable
					  ,id_tipo_alistamiento
					  ,solucionada
					  ,id_solucion_novedad
					  ,fecha_solucion
					  ,fecha_creacion_registro
					) VALUES (
					   $i -- id_tabla - IN int(11)
					  ,'".$array_data['id_alistamiento']."'  -- id_nro_revision - IN varchar(50)
					  ,'".$array_data['nro_revision']."'  -- nro_novedad - IN varchar(50)
					  ,'".$array_data['fecha_reporte']."'  -- fecha_reporte - IN varchar(25)
					  ,'".$array_data['fecha_creacion']."'  -- fecha_creacion - IN varchar(25)
					  ,'".$array_data['codigo']."'  -- codigo - IN varchar(25)
					  ,'".$array_data['placa']."'  -- placa_activo - IN varchar(25)
					  ,'".$array_data['variable_control']."'  -- variable_control - IN varchar(100)
					  ,'".$array_data['valor_variable']."'  -- valor_variable_control - IN varchar(100)
					  ,'".$array_data['combustible']."'  -- combustible - IN varchar(100)
					  ,'".$array_data['modo_deteccion']."'  -- modo_deteccion - IN varchar(100)
					  ,'".$array_data['codigo_posible_responsable_dano']."'  -- codigo_posible_responsable_dano - IN varchar(50)
					  ,'".$array_data['identificacion_posible_responsable_dano']."'  -- identificacion_posible_responsable_dano - IN varchar(50)
					  ,'".$array_data['posible_responsable_dano']."'  -- posible_responsable_dano - IN varchar(500)
					  ,'".$array_data['lugar_operacion']."'  -- lugar_operacion - IN varchar(255)
					  ,'".$array_data['subproceso']."'  -- subproceso - IN varchar(255)
					  ,'".$array_data['solucion_novedad']."'  -- solucion_novedad - IN varchar(500)
					  ,'".$array_data['id_sistema_gestor']."'  -- id_sistema_gestor - IN varchar(25)
					  ,'".trim(str_replace("'", "", utf8_decode($array_data['novedad'])))."'  -- novedad - IN varchar(255)
					  ,'".($array_data['observaciones']?trim(str_replace("'", "", utf8_decode($array_data['observaciones']))):null)."'  -- observaciones - IN varchar(1000)
					  ,'".$array_data['estado_novedad']."'  -- estado_novedad - IN varchar(255)
					  ,'".$array_data['usuario_id']."'  -- id_usuario - IN varchar(25)
					  ,'".$array_data['nombre_usuario_creador']."'  -- nombre_usuario_creador - IN varchar(500)
					  ,'".$array_data['id_pregunta']."'  -- id_pregunta - IN varchar(25)
					  ,'".$array_data['descartada']."'  -- descartada - IN varchar(11)
					  ,'".$array_data['id_usuario_descarta']."'  -- id_usuario_descarta - IN varchar(11)
					  ,'".$array_data['usuario_descarta']."'  -- usuario_descarta - IN varchar(500)
					  ,'".$array_data['motivo_descarte']."'  -- motivo_descarte - IN varchar(500)
					  ,'".$array_data['fecha_descarte']."'  -- fecha_descarte - IN varchar(25)
					  ,'".$array_data['id_empleado_responsable']."'  -- id_empleado_responsable - IN varchar(25)
					  ,'".$array_data['empleado_responsable']."'  -- empleado_responsable - IN varchar(500)
					  ,'".$array_data['id_tipo_alistamiento']."'  -- id_tipo_alistamiento - IN varchar(25)
					  ,'".$array_data['solucionada']."'  -- solucionada - IN varchar(11)
					  ,'".$array_data['id_solucion_novedad']."'  -- id_solucion_novedad - IN varchar(25)
					  ,'".$array_data['fecha_solucion']."'  -- fecha_solucion - IN varchar(25)
					  , '".date('Y-m-d H:i:s')."'	-- fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
					);
				";
				// echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
				$i++;
			}

			echo "\n<br/>".date('Y-m-d H:i:s')." Fin cron tabla_temp_consolidado_novedades";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n<br/> Error tabla_temp_consolidado_novedades\n" . $e->getMessage();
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