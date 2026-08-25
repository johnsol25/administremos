<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2025-02-13
* @descripcion: consulta para guardar consolidacion de las transacciones registrados. Se debe ejecutar varias veces hasta completar el cargue total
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
			echo date('Y-m-d H:i:s')." Inicio cron tabla_temp_consolidado_transacciones_partes";

			$select_2 = "
				SELECT DISTINCT
				  detrpa.id_detalle_transaccion_parte
				  , estarb.taxonomia AS taxonomia_encadenada
				FROM detalle_transaccion_parte AS detrpa
				INNER JOIN contenido_transaccion_parte AS cotrpa ON detrpa.id_detalle_transaccion_parte = cotrpa.id_detalle_transaccion_parte 
				  AND detrpa.id_tipo_transaccion = cotrpa.id_tipo_transaccion 
				  AND cotrpa.activate = 1
				LEFT JOIN parte_marca AS pama ON pama.id_parte_marca = cotrpa.parte_marca_id
				LEFT JOIN parte AS par ON par.id_parte = pama.parte_id
				LEFT JOIN estructura_arbol AS estarb ON estarb.id_estructura_arbol = par.id_estructura_arbol
				WHERE detrpa.activate = 1
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$numero_niveles_taxomia = 0;
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;
				// echo "<br/>=======================>".$array_data['id_pnc_tarea'];
				// echo "<br/>--> ".$array_data['taxonomia_encadenada'];

				if($array_data['taxonomia_encadenada']){
					$buscar = "| ";
					if (strpos($array_data['taxonomia_encadenada'], $buscar) !== false) {
						// echo "<br/>----->Niveles ".count(explode($buscar, $array_data['taxonomia_encadenada']));
						$numero_niveles_taxomia = count(explode($buscar, $array_data['taxonomia_encadenada']))>$numero_niveles_taxomia?count(explode($buscar, $array_data['taxonomia_encadenada'])):$numero_niveles_taxomia;
					}else{
						$buscar = " / ";
						if (strpos($array_data['taxonomia_encadenada'], $buscar) !== false) {
							// echo "<br/>----->Niveles ".count(explode($buscar, $array_data['taxonomia_encadenada']));
							$numero_niveles_taxomia = count(explode($buscar, $array_data['taxonomia_encadenada']))>$numero_niveles_taxomia?count(explode($buscar, $array_data['taxonomia_encadenada'])):$numero_niveles_taxomia;
						}
					}
				}
			}

			$campos_taxonomia = '';$campos_insert_taxonomia = '';
			for($t=0;$t<$numero_niveles_taxomia ;$t++){
				$campos_taxonomia.=', taxonomia_nivel_'.($t+1).'_admon text';
				$campos_insert_taxonomia.=', taxonomia_nivel_'.($t+1).'_admon';
			}

			// echo "<br/>numero_niveles_taxomia : ".$numero_niveles_taxomia;
			// echo "<br/>campos_taxonomia : ".$campos_taxonomia;
			// echo "<br/>campos_insert_taxonomia : ".$campos_insert_taxonomia;
			// die;

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'tabla_temp_consolidado_transacciones_partes';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			if(!$this->db->num_rows($data_tablas)){
				// echo "<pre>data = ";print_r($data['num_rows']));
				$create_tabla_db = "
					CREATE TABLE tabla_temp_consolidado_transacciones_partes (
						id_tabla INT(11) NOT NULL AUTO_INCREMENT,
						id_detalle_transaccion_parte_admon INT(11),
						codigo_documento_admon VARCHAR(25),
						documento_alterno_siesa VARCHAR(25),
						id_tipo_transaccion  VARCHAR(25),
						nombre_transaccion_admon VARCHAR(255),
						id_motivo_transaccion_admon VARCHAR(25),
						motivo_transaccion_admon VARCHAR(255),
						fecha_transaccion_admon VARCHAR(25),
						ano_transaccion VARCHAR(10),
						mes_transaccion VARCHAR(10),
						dia_transaccion VARCHAR(10),
						orden_trabajo_admon VARCHAR(10),
						id_consecutivo_tarea_admon VARCHAR(10),
						id_prioridad_admon VARCHAR(25),
						nombre_prioridad_admon VARCHAR(255),
						fecha_requerido_admon VARCHAR(25),
						codigo_activo_admon VARCHAR(25),
						id_responsable_admon VARCHAR(10),
						nombre_responsable_admon VARCHAR(25),
						detalle_transaccion_parte_padre_admon VARCHAR(25),
						observacion_transaccion_admon text,
						empresa_transportadora_admon text,
						placa_vehiculo_transporta_admon VARCHAR(10),
						num_interno_vehiculo_transporta_admon VARCHAR(25),
						conductor_transportador_admon text,
						usuario_recibe_admon VARCHAR(255),
						usuario_revisa_aprueba_admon VARCHAR(255),
						usuario_creador_transaccion_admon VARCHAR(255),
						fecha_creacion_transaccion_admon VARCHAR(25),
						usuario_aprobador_admon VARCHAR(255),
						estado_documento_transaccion_admon VARCHAR(255),
						aprobacion_documento_admon VARCHAR(25),
						usuario_aprobador_documento_admon VARCHAR(255),
						fecha_aprobacion_documento_admon VARCHAR(25),
						referencia_inteligente_admon VARCHAR(25),
						descripcion_parte_admon text,
						extension_admon text,
						cantidad_solicitada_admon VARCHAR(10),
						fecha_entrega VARCHAR(25),
						calidad_parte_admon VARCHAR(255),
						descripcion_extension_admon text
						$campos_taxonomia,
						fecha_creacion_registro VARCHAR(25),
						PRIMARY KEY (id_tabla)
					) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;
				";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);	
			}else{
				$delete_rows_tabla = "DELETE FROM tabla_temp_consolidado_transacciones_partes";
				// $this->db->consulta($delete_rows_tabla);
			}

			$sql = "
				SELECT 
					CASE WHEN MAX(id_detalle_transaccion_parte_admon) THEN (MAX(id_detalle_transaccion_parte_admon) + 1) ELSE 1 END AS max_id_detalle_transaccion_parte_admon
					, CASE WHEN count(id_tabla) THEN (count(id_tabla) + 1) ELSE 1 END AS cantidad_registros
				FROM tabla_temp_consolidado_transacciones_partes
			";
			// die($sql);
			$max_id_detalle_transaccion_parte_admon = $this->db->fetch_array($this->db->consulta($sql))['max_id_detalle_transaccion_parte_admon'];
			$cantidad_registros = $this->db->fetch_array($this->db->consulta($sql))['cantidad_registros'];

			$select_2 = "
				SELECT DISTINCT
					detrpa.id_detalle_transaccion_parte
					, detrpa.codigo_doc AS codigo_documento
					, detrpa.consecutivo_alterno AS documento_alterno_siesa
					, detrpa.id_tipo_transaccion
					, TRIM(titr.nombre) AS nombre_transaccion
					, detrpa.motivo_id
					, TRIM(motr.nombre) AS motivo_transaccion
					, detrpa.fecha_transaccion
					, EXTRACT(YEAR FROM detrpa.fecha_transaccion) AS ano_transaccion
					, EXTRACT(MONTH FROM detrpa.fecha_transaccion) AS mes_transaccion
					, EXTRACT(DAY FROM detrpa.fecha_transaccion) AS dia_transaccion
					, detrpa.orden_trabajo_id
					, tarea.id_tarea
					, detrpa.prioridad_id
					, prio.nombre AS prioridad
					, detrpa.fecha_requerido
					, TRIM(act.codigo) AS codigo_activo
					, detrpa.responsable_id
					, CONCAT(TRIM(resp.nombre),' ',TRIM(resp.apellido)) AS responsable
					, detrpa.detalle_transaccion_parte_padre_id AS documento_padre
					, TRIM(detrpa.observacion_transaccion) AS observacion_transaccion
					, detrpa.empresa_transportadora
					, detrpa.placa_vehiculo_transporta
					, detrpa.num_interno_vehiculo_transporta
					, detrpa.conductor_transportador
					, detrpa.usuario_recibe_id AS usuario_recibe
					, detrpa.usuario_revisa_aprueba_id AS usuario_revisa_aprueba
					, detrpa.usuario_id AS usuario_creador_transaccion
					, detrpa.fecha_creacion AS fecha_creacion_transaccion
					, detrpa.usuario_aprobador_id AS usuario_aprobador
					, detrpa.id_estado_documento_transaccion AS estado_documento_transaccion
					, detrpa.aprobacion_documento
					, detrpa.usuario_aprobador_documento_id AS usuario_aprobador_documento
					, detrpa.fecha_aprobacion_documento
					, par.referencia_inteligente
					, TRIM(par.nombre) AS parte
					, TRIM(pama.referencia_alterna) AS extension
					, cotrpa.cantidad_solicitada
					, null AS fecha_entrega
					, TRIM(calrep.nombre) AS calidad_parte
					, TRIM(pama.descripcion_extension) AS descripcion_extension
					, estarb.taxonomia AS taxonomia_encadenada
					, now() AS fecha_creacion_registro
				FROM detalle_transaccion_parte AS detrpa
				INNER JOIN contenido_transaccion_parte AS cotrpa ON detrpa.id_detalle_transaccion_parte = cotrpa.id_detalle_transaccion_parte 
				  AND detrpa.id_tipo_transaccion = cotrpa.id_tipo_transaccion 
				  AND cotrpa.activate = 1
				INNER JOIN tipo_transaccion AS titr ON titr.id_tipo_transaccion = detrpa.id_tipo_transaccion
				INNER JOIN motivo_transaccion AS motr ON motr.id_motivo_transaccion = detrpa.motivo_id
				LEFT JOIN tarea ON tarea.id_orden_trabajo = detrpa.orden_trabajo_id AND tarea.activate=1
				LEFT JOIN tarea_parte_marca AS tapama ON tapama.id_tarea = tarea.id_tarea 
				  AND tapama.id_parte_marca = cotrpa.parte_marca_id 
				  AND tapama.cantidad_planeacion = cotrpa.cantidad_solicitada 
				  AND tapama.aprobado = 1
				  AND tapama.activate = 1
				-- LEFT JOIN orden_trabajo_parte AS ortrpa ON ortrpa.id_orden_trabajo = detrpa.orden_trabajo_id 
				--   AND ortrpa.id_parte_marca = cotrpa.parte_marca_id 
				--   AND ortrpa.cantidad_planeacion = cotrpa.cantidad_solicitada 
				--   AND ortrpa.activate = 1
				INNER JOIN prioridad AS prio ON prio.id_prioridad = detrpa.prioridad_id
				INNER JOIN activo AS act ON act.id_activo = cotrpa.activo_id
				LEFT JOIN empleado AS resp ON resp.id_empleado = detrpa.responsable_id
				LEFT JOIN parte_marca AS pama ON pama.id_parte_marca = cotrpa.parte_marca_id
				LEFT JOIN parte AS par ON par.id_parte = pama.parte_id
				LEFT JOIN parte_marca_relacion_tmaestra AS parmarreltma ON parmarreltma.id_parte_marca = pama.id_parte_marca
				LEFT JOIN calidad_repuesto AS calrep ON calrep.id_calidad_repuesto = parmarreltma.id_calidad_repuesto
				LEFT JOIN estructura_arbol AS estarb ON estarb.id_estructura_arbol = par.id_estructura_arbol
				WHERE detrpa.activate = 1
				AND detrpa.id_detalle_transaccion_parte BETWEEN ".$max_id_detalle_transaccion_parte_admon." AND ".($max_id_detalle_transaccion_parte_admon + 50000)."
			";
			// echo "<pre>";print_r($select_2); // die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$i = $cantidad_registros;
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;
				// echo "<br/> \n =======================>".$array_data['id_detalle_transaccion_parte'];

				if($this->params['tipo_letra'] == 'uppercase'){
					$array_data = array_map(function ($value) {
						if (is_string($value)) {
							return mb_strtoupper($value, 'ISO-8859-1');
						}
						return $value;
					}, $array_data);
				}
				if($this->params['tipo_letra'] == 'lowercase'){
					$array_data = array_map(function ($value) {
						if (is_string($value)) {
							return mb_strtolower($value, 'ISO-8859-1');
						}
						return $value;
					}, $array_data);
				}
				if($this->params['tipo_letra'] == 'capitalize'){
					$array_data = array_map(function ($value) {
						if (is_string($value)) {
							return ucwords(mb_strtolower($value, 'ISO-8859-1'));
						}
						return $value;
					}, $array_data);
				}

				$cadena_niveles_taxonomia = '';
				if($array_data['taxonomia_encadenada']){
					$buscar = "| ";
					if (strpos($array_data['taxonomia_encadenada'], $buscar) !== false) {
						foreach(explode($buscar, $array_data['taxonomia_encadenada']) AS $key => $data){
							$cadena_niveles_taxonomia.=",'$data'";
						}
						for($j=($key+1);$j<$numero_niveles_taxomia;$j++){
							$cadena_niveles_taxonomia.=",''";
						}
					}else{
						$buscar = " / ";
						if (strpos($array_data['taxonomia_encadenada'], $buscar) !== false) {
							foreach(explode($buscar, $array_data['taxonomia_encadenada']) AS $key => $data){
								$cadena_niveles_taxonomia.=",'$data'";
							}
							for($j=($key+1);$j<$numero_niveles_taxomia;$j++){
								$cadena_niveles_taxonomia.=",''";
							}
						}else{
							for($j=0;$j<$numero_niveles_taxomia;$j++){
								$cadena_niveles_taxonomia.=",''";
							}
						}
					}
				}else{
					for($j=0;$j<$numero_niveles_taxomia;$j++){
						$cadena_niveles_taxonomia.=",''";
					}
				}

				// echo $cadena_niveles_taxonomia;die;

				$insert_tabla_db = "
					INSERT INTO tabla_temp_consolidado_transacciones_partes(
						id_tabla
						,id_detalle_transaccion_parte_admon
						,codigo_documento_admon
						,documento_alterno_siesa
						,id_tipo_transaccion
						,nombre_transaccion_admon
						,id_motivo_transaccion_admon
						,motivo_transaccion_admon
						,fecha_transaccion_admon
						,ano_transaccion
						,mes_transaccion
						,dia_transaccion
						,orden_trabajo_admon
						,id_consecutivo_tarea_admon
						,id_prioridad_admon
						,nombre_prioridad_admon
						,fecha_requerido_admon
						,codigo_activo_admon
						,id_responsable_admon
						,nombre_responsable_admon
						,detalle_transaccion_parte_padre_admon
						,observacion_transaccion_admon
						,empresa_transportadora_admon
						,placa_vehiculo_transporta_admon
						,num_interno_vehiculo_transporta_admon
						,conductor_transportador_admon
						,usuario_recibe_admon
						,usuario_revisa_aprueba_admon
						,usuario_creador_transaccion_admon
						,fecha_creacion_transaccion_admon
						,usuario_aprobador_admon
						,estado_documento_transaccion_admon
						,aprobacion_documento_admon
						,usuario_aprobador_documento_admon
						,fecha_aprobacion_documento_admon
						,referencia_inteligente_admon
						,descripcion_parte_admon
						,extension_admon
						,cantidad_solicitada_admon
						,fecha_entrega
						,calidad_parte_admon
						,descripcion_extension_admon
						$campos_insert_taxonomia
						,fecha_creacion_registro
					) VALUES (
						$i -- id_tabla - IN int(11)
						,'".$array_data['id_detalle_transaccion_parte']."'   -- id_detalle_transaccion_parte_admon - IN int(11)
						,'".$array_data['codigo_documento']."'  -- codigo_documento_admon - IN varchar(25)
						,'".$array_data['documento_alterno_siesa']."'  -- documento_alterno_siesa - IN varchar(25)
						,'".$array_data['id_tipo_transaccion']."'  -- id_tipo_transaccion - IN varchar(25)
						,'".$array_data['nombre_transaccion']."'  -- nombre_transaccion_admon - IN varchar(255)
						,'".$array_data['motivo_id']."'  -- id_motivo_transaccion_admon - IN varchar(25)
						,'".$array_data['motivo_transaccion']."'  -- motivo_transaccion_admon - IN varchar(255)
						,'".$array_data['fecha_transaccion']."'  -- fecha_transaccion_admon - IN varchar(10)
						,'".$array_data['ano_transaccion']."'  -- ano_transaccion - IN varchar(10)
						,'".$array_data['mes_transaccion']."'  -- mes_transaccion - IN varchar(10)
						,'".$array_data['dia_transaccion']."'  -- dia_transaccion - IN varchar(10)
						,'".$array_data['orden_trabajo_id']."'  -- orden_trabajo_admon - IN varchar(10)
						,'".$array_data['id_tarea']."'  -- id_consecutivo_tarea_admon - IN varchar(10)
						,'".$array_data['prioridad_id']."'  -- id_prioridad_admon - IN varchar(25)
						,'".$array_data['prioridad']."'  -- nombre_prioridad_admon - IN varchar(255)
						,'".$array_data['fecha_requerido']."'  -- fecha_requerido_admon - IN varchar(10)
						,'".$array_data['codigo_activo']."'  -- codigo_activo_admon - IN varchar(25)
						,'".$array_data['responsable_id']."'  -- id_responsable_admon - IN varchar(10)
						,'".$array_data['responsable']."'  -- nombre_responsable_admon - IN varchar(25)
						,'".$array_data['documento_padre']."'  -- detalle_transaccion_parte_padre_admon - IN varchar(25)
						,'".$array_data['observacion_transaccion']."'  -- observacion_transaccion_admon - IN text
						,'".$array_data['empresa_transportadora']."'  -- empresa_transportadora_admon - IN text
						,'".$array_data['placa_vehiculo_transporta']."'  -- placa_vehiculo_transporta_admon - IN varchar(10)
						,'".$array_data['num_interno_vehiculo_transporta']."'  -- num_interno_vehiculo_transporta_admon - IN varchar(25)
						,'".$array_data['conductor_transportador']."'  -- conductor_transportador_admon - IN text
						,'".$array_data['usuario_recibe']."'  -- usuario_recibe_admon - IN varchar(255)
						,'".$array_data['usuario_revisa_aprueba']."'  -- usuario_revisa_aprueba_admon - IN varchar(255)
						,'".$array_data['usuario_creador_transaccion']."'  -- usuario_creador_transaccion_admon - IN varchar(255)
						,'".$array_data['fecha_creacion_transaccion']."'  -- fecha_creacion_transaccion_admon - IN varchar(10)
						,'".$array_data['usuario_aprobador']."'  -- usuario_aprobador_admon - IN varchar(255)
						,'".$array_data['estado_documento_transaccion']."'  -- estado_documento_transaccion_admon - IN varchar(255)
						,'".$array_data['aprobacion_documento']."'  -- aprobacion_documento_admon - IN varchar(25)
						,'".$array_data['usuario_aprobador_documento']."'  -- usuario_aprobador_documento_admon - IN varchar(255)
						,'".$array_data['fecha_aprobacion_documento']."'  -- fecha_aprobacion_documento_admon - IN varchar(10)
						,'".$array_data['referencia_inteligente']."'  -- referencia_inteligente_admon - IN varchar(25)
						,'".$array_data['parte']."'  -- descripcion_parte_admon - IN text
						,'".$array_data['extension']."'  -- extension_admon - IN text
						,'".$array_data['cantidad_solicitada']."'  -- cantidad_solicitada_admon - IN varchar(10)
						,'".$array_data['fecha_entrega']."'  -- fecha_entrega - IN varchar(10)
						,'".$array_data['calidad_parte']."'  -- calidad_parte_admon - IN varchar(255)
						,'".$array_data['descripcion_extension']."'  -- descripcion_extension_admon - IN text
						".$cadena_niveles_taxonomia."
						,'".$array_data['fecha_creacion_registro']."'  -- fecha_creacion_registro - IN varchar(25)
					);
				";
				// echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
				$i++;
			}
		  	echo "\n<br/> ".date('Y-m-d H:i:s')." Fin cron tabla_temp_consolidado_transacciones_partes";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n<br/> Error tabla_temp_consolidado_transacciones_partes\n" . $e->getMessage();
			echo "\n<br/><pre>".$insert_tabla_db;
			echo "\n<br/> numero_niveles_taxomia: ".$numero_niveles_taxomia;
			echo "\n<br/> cadena_niveles_taxonomia: ".$cadena_niveles_taxonomia;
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