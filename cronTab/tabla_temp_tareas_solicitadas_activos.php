<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2024-01-23
* @descripcion: consulta para guardar transacciones realizadas los activos de la empresa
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
    }

	/*
    Descripcion: Metodo para consultar tareas solicitadas activos 
    Editor: jjsolano
    Fecha: 2024-01-23
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			echo "<pre>".date('Y-m-d h:i:s')." Inicio insercion data a tabla temp_tareas_solicitadas_activos.\n";
        	$transaction = mysqli_query($this->conexion, "START TRANSACTION");

			$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
			$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
			$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
			$id_usuario = 1;

			$tabla = "SHOW TABLES LIKE 'temp_tareas_solicitadas_activos';";
			$existe_tabla = $this->db->fetch_array($this->db->consulta($tabla));
			// echo "<pre>data = ";print_r($existe_tabla);
			if($existe_tabla){}

			try {
				$create_tabla_db = "
					CREATE TABLE IF NOT EXISTS temp_tareas_solicitadas_activos (
						id_solicitud_trabajo int(11)
						, Solicitud_infomante int(11)
						, codigo_activo	varchar(50)
						, clase_activo varchar(255)
						, referencia_inteligente varchar(50)
						, parte	varchar(255)
						, cantidad_planeacion int(11)
						, cantidad_caracterizada decimal(11,1)
						, numero_salida_almacen	varchar(100)
						, cantidad_partes_programacion decimal(11,1)
						, cantidad_partes_ejecucion	decimal(11,1)
						, repuestos_salida_almacen	varchar(255)
						, rot char(100)
						, tarea	varchar(511)
						, cargo	varchar(255)
						, oficio varchar(255)
						, fecha_generacion_programa_mtto date DEFAULT '0000-00-00'
						, ano_generacion_programa_mtto int(4)
						, mes_generacion_programa_mtto int(2)
						, semana_generacion_programa_mtto int(2)
						, dia_generacion_programa_mtto int(2)
						, nombre_dia_generacion_programa_mtto varchar(64)
						, fecha_inicio	timestamp DEFAULT '0000-00-00 00:00:00'
						, ano_inicio int(4)
						, mes_inicio int(2)
						, semana_inicio	int(2)
						, dia_inicio int(2)
						, nombre_dia_inicio	varchar(64)
						, fecha_fin timestamp DEFAULT '0000-00-00 00:00:00'
						, ano_fin int(4)
						, mes_fin int(2)
						, semana_fin int(2)
						, dia_fin int(2)
						, modo_deteccion varchar(255)
						, ruta varchar(255)
						, prioridad	varchar(255)
						, subproceso varchar(255)
						, zona_maquina varchar(255)
						, causa_inmediata varchar(255)
						, causa_basica varchar(255)
						, sintoma varchar(255)
						, responsable varchar(511)
						, identificacion_empleado bigint(20)
						, empleado varchar(511)
						, usuario_creador varchar(511)
						, persona_reporta_novedad varchar(511)
						, tiempo_caracterizacion_formato_hora time
						, tiempo_caracterizacion_horas	decimal(10,2)
						, tiempo_solicitud_en_horas decimal(10,2)
						, tiempo_planeacion_en_horas decimal(10,2)
						, tiempo_programacion_en_horas decimal(10,2)
						, tiempo_ejecucion_en_horas	decimal(10,2)
						, tiempo_cierre_en_horas decimal(10,2)
						, tiempo_desplazamiento_horas decimal(10,2)
						, tiempo_total_tarea_horas decimal(11,2)
						, observacion_tarea	text
						, id_tarea_generada	int(11)
						, estado_tarea varchar(255)
						, frecuencia_tarea varchar(269)
						, frecuencia_caracterizada float
						, agrupacion_tarea varchar(255)
						, tipo_politica varchar(255)
						, politica varchar(255)
						, variable_generacion_programa_mtto varchar(255)
						, valor_variable_generacion_programa_mtto decimal(10,0)
						, valor_variable_cierre_ot decimal(10,1)
						, numero_novedad bigint(20)
						, descripcion_novedad text
						, motivo_devolucion_a_nube	varchar(255)
						, duracion_segun_variable_de_tarea decimal(9,1)
						, porcentaje_duracion double(18,1)
						, posible_responsable_danio	varchar(511)
						, taxonomia_encadenada longtext
						, id_tarea_solicitada int(11)
						, id_estructura_arbol int(11)
						, id_estado_tarea int(11)
						, estado_tarea_teorica tinyint(1)
						, fecha_solicitud_novedad timestamp DEFAULT '0000-00-00 00:00:00'
						, usuario_ultima_edicion varchar(511)
						, fecha_ultima_edicion timestamp DEFAULT '0000-00-00 00:00:00'
						, prioridad_ponderacion	int(11)
						, estado_ponderacion int(11)
						, variable_ctrl_ponderacion int(11)
						, modo_deteccion_ponderacion int(11)
						, subproceso_ponderacion int(11)
						, frecuencia_ponderacion int(11)
						, tipo_politica_ponderacion	int(11)
						, clase_activo_ponderacion int(11)
			
			

						, montaje varchar(255)
						, desmontaje varchar(255)
						, duracion varchar(255)
					);
				";
				// echo "<pre> $create_tabla_db";
				$this->db->consulta($create_tabla_db);

				$delete_rows_tabla = "DELETE FROM temp_tareas_solicitadas_activos";
				$this->db->consulta($delete_rows_tabla);

				$select_2 = "
					SELECT
						tar.id_solicitud_trabajo
						, sol_tra.id_solicitud_infomante AS Solicitud_infomante
						, tar.codigo_activo
						, ucase(cla_act.nombre) AS clase_activo
						, par.referencia_inteligente AS referencia_inteligente
						, ucase(par.nombre) AS parte
						, tar_par_mar.cantidad_planeacion AS cantidad_planeacion
						, par_tar_teo.cantidad AS cantidad_caracterizada
						, '' AS numero_salida_almacen
						, '' AS cantidad_partes_programacion
						, '' AS cantidad_partes_ejecucion
						, '' AS repuestos_salida_almacen
						, '' AS rot
						, concat(ucase(acc.nombre),' ',ucase(case when par.nombre is not null then par.nombre else com.nombre end)) AS tarea
						, ucase(car.nombre) AS cargo
						, ucase(oficio.nombre) AS oficio
						, tar.fecha_generacion_programa_mtto AS fecha_generacion_programa_mtto
						, extract(year FROM tar.fecha_generacion_programa_mtto) AS ano_generacion_programa_mtto
						, extract(month FROM tar.fecha_generacion_programa_mtto) AS mes_generacion_programa_mtto
						, extract(week FROM tar.fecha_generacion_programa_mtto) AS semana_generacion_programa_mtto
						, extract(day FROM tar.fecha_generacion_programa_mtto) AS dia_generacion_programa_mtto
						, ucase(date_format(tar.fecha_generacion_programa_mtto,'%W','es_CO')) AS nombre_dia_generacion_programa_mtto
						, tar.fecha_inicio
						, tar. ano_inicio
						, tar.mes_inicio
						, tar.semana_inicio
						, tar.dia_inicio
						, tar.nombre_dia_inicio
						, tar.fecha_requerida AS fecha_fin
						, extract(year FROM tar.fecha_requerida) AS ano_fin
						, extract(month FROM tar.fecha_requerida) AS mes_fin
						, extract(week FROM tar.fecha_requerida) AS semana_fin
						, extract(day FROM tar.fecha_requerida) AS dia_fin
						, tar.modo_deteccion
						, ucase(lug_ope.nombre) AS ruta
						, tar.prioridad
						, tar.subproceso
						, tar.zona_maquina
						, tar.causa_inmediata
						, tar.causa_basica
						, tar.sintoma
						, ucase(concat(resp_tar.nombre,' ',resp_tar.apellido)) AS responsable
						, tec.nro_identificacion AS identificacion_empleado
						, ucase(concat(tec.nombre,' ',tec.apellido)) AS empleado
						, tar.usuario_creador
						, ucase(concat(resp.nombre,' ',resp.apellido)) AS persona_reporta_novedad
						, tar_teo.tiempo_ejecucion AS tiempo_caracterizacion_formato_hora
						, cast(time_to_sec(tar_teo.tiempo_ejecucion) / (60 * 60) as decimal(10,2)) AS tiempo_caracterizacion_horas
						, tar.tiempo_solicitud_en_horas
						, cast((time_to_sec(tar_emp.tiempo_planeacion) / 60) * 60 as decimal(10,2)) AS tiempo_planeacion_en_horas
						, '' AS tiempo_programacion_en_horas
						, '' AS tiempo_ejecucion_en_horas
						, tar_emp.tiempo_cierre AS tiempo_cierre_en_horas
						, tar.tiempo_desplazamiento_horas
						, (case when cast(time_to_sec(tar.tiempo_desplazamiento) / (60 * 60) as decimal(10,2)) then cast(time_to_sec(tar.tiempo_desplazamiento) / (60 * 60) as decimal(10,2)) else 0 end) + tar_emp.tiempo_cierre AS tiempo_total_tarea_horas
						, tar.observacion_tarea
						, tar.id_tarea AS id_tarea_generada
						, tar.estado_tarea
						, ucase(concat(fre.nombre,'(',fre.valor,')')) AS frecuencia_tarea
						, fre.valor AS frecuencia_caracterizada
						, ucase(tar_teo.agrupacion_tarea) AS agrupacion_tarea
						, tip_pol.nombre AS tipo_politica
						, (select ucase(politica.nombre) FROM politica where politica.id_politica = tar_pol.id_politica) AS politica
						--   , ucase(pol.nombre) AS politica
						, tar.valor_variable_generacion_programa_mtto
						, tar.valor_variable_cierre_ot
						, tar.id_alistamiento AS numero_novedad
						, ucase(alis.novedad) AS descripcion_novedad
						, ucase(cau_par_tar.nombre) AS motivo_devolucion_a_nube
						, tar.duracion_segun_variable_de_tarea
						, round(tar.duracion_segun_variable_de_tarea / fre.valor * 100,1) AS porcentaje_duracion
						, ucase(concat(emp.nombre,' ',emp.apellido)) AS posible_responsable_danio
						, ucase(est_arb.taxonomia) AS taxonomia_encadenada
						, tar.id_tarea AS id_tarea_solicitada
						, tar_teo.id_estructura_arbol AS id_estructura_arbol
						, tar.id_estado_tarea
						, tar_teo.activate AS estado_tarea_teorica
						, alis.fecha_reporte AS fecha_solicitud_novedad
						, tar.usuario_ultima_edicion
						, tar.fecha_ultima_edicion
						, tar.prioridad_ponderacion
						, tar.estado_ponderacion
						, tar.variable_ctrl_ponderacion
						, tar.modo_deteccion_ponderacion
						, tar.subproceso_ponderacion
						, fre.ponderacion AS frecuencia_ponderacion
						, tip_pol.ponderacion AS tipo_politica_ponderacion
						, cla_act.ponderacion AS clase_activo_ponderacion
						, tar.id_tarea_politica
					FROM (
						SELECT
							ttarea.id_tarea,
							ttarea.id_solicitud_trabajo,
							ttarea.fecha_generacion_programa_mtto,
							ttarea.fecha_inicio,
							ttarea.ano_inicio,
							ttarea. mes_inicio,
							ttarea.semana_inicio,
							ttarea.dia_inicio,
							ttarea.nombre_dia_inicio,
							ttarea.fecha_requerida,
							ttarea.ano_requerida,
							ttarea.mes_requerida,
							ttarea.semana_requerida,
							ttarea.dia_requerida,
							ttarea.observacion_tarea,
							ttarea.tiempo_desplazamiento,
							ttarea.tiempo_desplazamiento_horas,
							ttarea.valor_variable_generacion_programa_mtto,
							ttarea.valor_variable_cierre_ot,
							ttarea.duracion_segun_variable_de_tarea,
							ttarea.id_tarea_politica, 
							ucase(est.nombre) AS estado_tarea,
							est.id_estado AS id_estado_tarea,
							est.ponderacion AS estado_ponderacion,
							ucase(concat(trim(emp_cre.nombre),' ',trim(emp_cre.apellido))) AS usuario_creador,
							ucase(var_ctrl.nombre) AS variable_generacion_programa_mtto,
							var_ctrl.ponderacion AS variable_ctrl_ponderacion,
							ucase(pri.nombre) AS prioridad,
							pri.ponderacion AS prioridad_ponderacion,
							ucase(sin.nombre) AS sintoma,
							ucase(sub.nombre) AS subproceso,
							sub.ponderacion AS subproceso_ponderacion,
							ucase(cau.nombre) AS causa_basica,
							ucase(cau_inm.nombre) AS causa_inmediata,
							ucase(zon.nombre) AS zona_maquina,
							ucase(mod_det.nombre) AS modo_deteccion,
							mod_det.ponderacion AS modo_deteccion_ponderacion,
							cast(time_to_sec(concat(case when tie.dias * 24 + tie.horas < 9 then concat('0',tie.dias * 24 + tie.horas) else tie.dias * 24 + tie.horas end,':',case when tie.minutos < 9 then concat('0',tie.minutos) else tie.minutos end)) / (60 * 60) as decimal(10,2)) AS tiempo_solicitud_en_horas,
							ucase(trim(act.codigo)) AS codigo_activo,
							act.id_parte AS id_parte,
							act.id_parte_marca AS id_parte_marca,
							act.id_version_pesv AS id_version_pesv,
							ttarea.id_responsable,
							ttarea.id_alistamiento,
							tar_est.fecha_ultima_edicion,
							CONCAT(TRIM(emp.nombre),' ',TRIM(emp.apellido)) AS usuario_ultima_edicion
						FROM (
							SELECT DISTINCT
								tarea.id_tarea AS id_tarea,
								tarea.id_solicitud_trabajo AS id_solicitud_trabajo,
								tarea.fecha_propuesta AS fecha_generacion_programa_mtto,
								tarea.fecha_inicio AS fecha_inicio,
								extract(year FROM tarea.fecha_inicio) AS ano_inicio,
								extract(month FROM tarea.fecha_inicio) AS mes_inicio,
								extract(week FROM tarea.fecha_inicio) AS semana_inicio,
								extract(day FROM tarea.fecha_inicio) AS dia_inicio,
								ucase(date_format(tarea.fecha_inicio,'%W','es_CO')) AS nombre_dia_inicio,
								tarea.fecha_fin AS fecha_requerida,
								extract(year FROM tarea.fecha_fin) AS ano_requerida,
								extract(month FROM tarea.fecha_fin) AS mes_requerida,
								extract(week FROM tarea.fecha_fin) AS semana_requerida,
								extract(day FROM tarea.fecha_fin) AS dia_requerida,
								ucase(tarea.observacion) AS observacion_tarea,
								tarea.tiempo_desplazamiento AS tiempo_desplazamiento,
								cast(time_to_sec(tarea.tiempo_desplazamiento) / (60 * 60) as decimal(10,2)) AS tiempo_desplazamiento_horas,
								tarea.valor_var_propuesto AS valor_variable_generacion_programa_mtto,
								tarea.valor_var_actual AS valor_variable_cierre_ot,
								tarea.duracion_parte AS duracion_segun_variable_de_tarea,
								tarea.id_tarea_politica,
								tarea.id_responsable AS id_responsable,
								tarea.id_alistamiento AS id_alistamiento,
								tarea.usuario_id,
								tarea.id_variable_control,
								tarea.id_prioridad,
								tarea.id_sintoma,
								tarea.id_subproceso,
								tarea.id_causa_basica,
								tarea.id_causa_inmediata,
								tarea.id_zona_maquina,
								tarea.modo_deteccion,
								tarea.id_activo
							FROM tarea
							WHERE activate = 1

AND tarea.id_tarea_politica = 2672 AND tarea.id_activo IN (select id_activo FROM activo WHERE ucase(trim(codigo)) = 'BUS001')
ORDER BY tarea.valor_var_actual

						) AS ttarea
						INNER JOIN (
							SELECT 
								tarea_estado.id_tarea, tarea_estado.id_estado ,tarea_estado.activate, tarea_estado.usuario_id, tarea_estado.fecha_creacion AS fecha_ultima_edicion 
							FROM tarea_estado
							INNER JOIN (
								select id_tarea, max(fecha_creacion) AS fecha_creacion
								FROM tarea_estado 
								WHERE activate = 1
								GROUP BY 1
							)  AS tarest ON tarest.id_tarea = tarea_estado.id_tarea AND tarea_estado.fecha_creacion = tarest.fecha_creacion
							WHERE tarea_estado.activate = 1 -- AND tarea_estado.id_tarea IN (63097)
						) AS tar_est ON tar_est.id_tarea = ttarea.id_tarea and tar_est.activate = 1 
						INNER JOIN estado AS est ON est.id_estado = tar_est.id_estado
						LEFT JOIN usuario_empleado AS usu_emp ON usu_emp.id = ttarea.usuario_id
						LEFT JOIN empleado AS emp_cre ON emp_cre.id_empleado = usu_emp.id_empleado
						LEFT JOIN variable_control AS var_ctrl ON var_ctrl.id_variable_control = ttarea.id_variable_control
						INNER JOIN prioridad AS pri ON pri.id_prioridad = ttarea.id_prioridad
						INNER JOIN sintoma AS sin ON sin.id_sintoma = ttarea.id_sintoma
						LEFT JOIN subproceso AS sub on sub.id_subproceso = ttarea.id_subproceso
						INNER JOIN causa_basica AS cau ON cau.id_causa_basica = ttarea.id_causa_basica
						LEFT JOIN causa_inmediata AS cau_inm ON cau_inm.id_causa_inmediata = ttarea.id_causa_inmediata
						INNER JOIN zona_maquina AS zon ON zon.id_zona_maquina = ttarea.id_zona_maquina
						LEFT JOIN modo_deteccion AS mod_det ON ttarea.modo_deteccion = mod_det.id_modo_deteccion
						INNER JOIN tiempo AS tie ON tie.id_tarea = ttarea.id_tarea and tie.id_tarea_politica = ttarea.id_tarea_politica and tie.activate = 1
						INNER JOIN activo AS act ON act.id_activo = ttarea.id_activo and act.id_version_pesv = 1 
						INNER JOIN usuario_empleado AS usu_emp_est ON tar_est.usuario_id = usu_emp_est.id
						INNER JOIN empleado AS emp ON emp.id_empleado = usu_emp_est.id_empleado
					) AS tar
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
					-- INNER JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
					INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica
					LEFT JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol_fre.id_tarea_politica = tar_pol.id_tarea_politica and tar_pol_fre.activate = 1
					LEFT JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
					LEFT JOIN tipo_politica AS tip_pol ON tip_pol.id_tipo_politica = tar_pol.id_tipo_politica
					LEFT JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion
					LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
					LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento
					LEFT JOIN tarea_parte_marca AS tar_par_mar ON tar_par_mar.id_tarea = tar.id_tarea and tar_par_mar.id_parte = par.id_parte and tar_par_mar.activate = 1 and tar_par_mar.aprobado = 1
					LEFT JOIN parte_tarea_teorica AS par_tar_teo ON par_tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica and par_tar_teo.activate = 1 and par.id_parte = par_tar_teo.id_parte
					LEFT JOIN tarea_teorica_cargo AS tar_teo_car ON tar_teo_car.id_tarea_teorica = tar_teo.id_tarea_teorica and tar_teo_car.orden = 1 and tar_teo_car.activate = 1
					LEFT JOIN cargo AS car ON car.id_cargo = tar_teo_car.id_cargo
					LEFT JOIN parte_marca AS par_mar ON tar.id_parte = par_mar.parte_id and tar.id_parte_marca = par_mar.id_parte_marca and par_mar.activate = 1
					LEFT JOIN clase_activo AS cla_act ON par_mar.id_clase_activo = cla_act.id_clase_activo 
					LEFT JOIN empleado AS resp_tar ON resp_tar.id_empleado = tar.id_responsable and tar.id_version_pesv = 1
					LEFT JOIN tarea_empleado AS tar_emp ON tar_emp.id_tarea = tar.id_tarea and tar_emp.activate = 1
					LEFT JOIN empleado AS tec ON tec.id_empleado = tar_emp.id_empleado -- and tec.activate = 1
					LEFT JOIN solicitud_trabajo AS sol_tra ON tar.id_solicitud_trabajo = sol_tra.id_solicitud_trabajo
					LEFT JOIN alistamiento AS alis ON alis.id_alistamiento = tar.id_alistamiento and alis.activate = 1
					LEFT JOIN lugar_operacion AS lug_ope ON lug_ope.id_lugar_operacion = alis.id_lugar_operacion and lug_ope.activate = 1
					LEFT JOIN empleado AS resp ON resp.id_empleado = alis.id_empleado_responsable
					LEFT JOIN empleado AS emp ON emp.id_empleado = tar.id_responsable and tar.id_version_pesv = 1
					LEFT JOIN historial_tarea_solicitud_trabajo AS his_tar_sol_tra ON his_tar_sol_tra.id_tarea = tar.id_tarea and his_tar_sol_tra.activate = 1
					LEFT JOIN causa_parada_tarea AS cau_par_tar ON cau_par_tar.id_causa_parada_tarea = his_tar_sol_tra.id_causa_parada_tarea
					LEFT JOIN empleado_oficio ON empleado_oficio.id_empleado = tar_emp.id_empleado and empleado_oficio.activate = 1
					LEFT JOIN oficio ON oficio.id_oficio = empleado_oficio.id_oficio and oficio.activate = 1
					LEFT JOIN estructura_arbol AS est_arb ON tar_teo.id_estructura_arbol = est_arb.id_estructura_arbol
					LIMIT 500
				";
				// echo "<pre>";print_r($select_2);die;
				$resultados_2 = $this->db->consulta($select_2);
				$values = '';$array_mondes = [];
				while($array_data = $this->db->fetch_array($resultados_2)){
					// print_r($array_data);
					$array_data['rot'] = null;
					$array_data['numero_salida_almacen'] = null;
					if($array_data['id_solicitud_trabajo'] && $array_data['id_tarea_generada']){
						$mov = "
							SELECT 
								codigo_bodega, descripcion_extension, unidad_medida, id_parte_administremos
								, referencia_inteligente, extension, descripcion_parte, f350_id_clase_docto, codigo_documento_transaccion
								, descripcion_documento_transaccion, numero_documento_transaccion, codigo_documento
								, fecha_transaccion, cantidad_salida, tipo_inventario
								, codigo_motivo_transaccion
								, descripcion_motivo_transaccion, cantidad_neta, costo_promedio_entrada, costo_promedio_salida
								, costo_promedio_neto, notas_documento, id_tarea_solicitada, f350_ind_estado, estado_documento
								, fecha_creacion, id_orden_trabajo, f470_rowid_mov_inv_base_nota, f470_rowid
							FROM temp_movimientos_siesa
							WHERE id_orden_trabajo = $array_data[id_solicitud_trabajo] AND id_tarea_solicitada = $array_data[id_tarea_generada]
						";
						$consulta = $this->db->consulta($mov);
						$array_correos_empresa = [];
						
						while($resultados = $this->db->fetch_array($consulta)){
// echo '<br/> id_orden_trabajo = '.$array_data['id_solicitud_trabajo'].'  id_tarea = '.$array_data['id_tarea_generada'];
// echo "<pre>";print_r($resultados);
							$array_data['rot'] = trim($resultados['codigo_documento']);
							$array_data['numero_salida_almacen'] = trim($resultados['numero_documento_transaccion']);
						}
					}

					$array_mondes[$array_data['id_tarea_politica']][$array_data['codigo_activo']][$array_data['zona_maquina']][$array_data['valor_variable_cierre_ot']] = $array_data['valor_variable_cierre_ot'];
// echo "<pre>array_mondes = ";print_r($array_mondes);

					$desmontaje = 0;
					foreach($array_mondes[$array_data['id_tarea_politica']][$array_data['codigo_activo']][$array_data['zona_maquina']] AS $keyvarctrl => $datavarctrl){
						// echo "<br/><br/>".$keyvarctrl." , ".$array_data['fecha_inicio'].' = '.$datavarctrl;
						if($keyvarctrl < $array_data['valor_variable_cierre_ot']){
							$desmontaje = $datavarctrl;
						}
					}
// echo " => ".$desmontaje;
// echo "<br/>--------------------------------------------------------------<br/>";

					$values.= "(
						".($array_data['id_solicitud_trabajo']?$array_data['id_solicitud_trabajo']:'null')."
						, ".($array_data['Solicitud_infomante']?$array_data['Solicitud_infomante']:'null')."
						, '".$array_data['codigo_activo']."'
						, '".$array_data['clase_activo']."'
						, '".$array_data['referencia_inteligente']."'
						, '".$array_data['parte']."'
						, ".($array_data['cantidad_planeacion']?$array_data['cantidad_planeacion']:'null')."
						, ".($array_data['cantidad_caracterizada']?$array_data['cantidad_caracterizada']:'null')."
						, ".($array_data['numero_salida_almacen']?$array_data['numero_salida_almacen']:'null')."
						, ".($array_data['cantidad_partes_programacion']?$array_data['cantidad_partes_programacion']:'null')."
						, ".($array_data['cantidad_partes_ejecucion']?$array_data['cantidad_partes_ejecucion']:'null')."
						, '".$array_data['repuestos_salida_almacen']."'
						, '".$array_data['rot']."'
						, '".$array_data['tarea']."'
						, '".$array_data['cargo']."'
						, '".$array_data['oficio']."'
						, ".($array_data['fecha_generacion_programa_mtto']?("'".$array_data['fecha_generacion_programa_mtto']."'"):'null')."
						, ".($array_data['ano_generacion_programa_mtto']?$array_data['ano_generacion_programa_mtto']:'null')."
						, ".($array_data['mes_generacion_programa_mtto']?$array_data['mes_generacion_programa_mtto']:'null')."
						, ".($array_data['semana_generacion_programa_mtto']?$array_data['semana_generacion_programa_mtto']:'null')."
						, ".($array_data['dia_generacion_programa_mtto']?$array_data['dia_generacion_programa_mtto']:'null')."
						, '".$array_data['nombre_dia_generacion_programa_mtto']."'
						, '".$array_data['fecha_inicio']."'
						, '".$array_data['ano_inicio']."'
						, '".$array_data['mes_inicio']."'
						, '".$array_data['semana_inicio']."'
						, '".$array_data['dia_inicio']."'
						, '".$array_data['nombre_dia_inicio']."'
						, '".$array_data['fecha_fin']."'
						, '".$array_data['ano_fin']."'
						, '".$array_data['mes_fin']."'
						, '".$array_data['semana_fin']."'
						, '".$array_data['dia_fin']."'
						, '".$array_data['modo_deteccion']."'
						, '".$array_data['ruta']."'
						, '".$array_data['prioridad']."'
						, '".$array_data['subproceso']."'
						, '".$array_data['zona_maquina']."'
						, '".$array_data['causa_inmediata']."'
						, '".$array_data['causa_basica']."'
						, '".$array_data['sintoma']."'
						, '".$array_data['responsable']."'
						, ".($array_data['identificacion_empleado']?$array_data['identificacion_empleado']:'null')."
						, '".$array_data['empleado']."'
						, '".$array_data['usuario_creador']."'
						, '".$array_data['persona_reporta_novedad']."'
						, '".$array_data['tiempo_caracterizacion_formato_hora']."'
						, '".$array_data['tiempo_caracterizacion_horas']."'
						, '".$array_data['tiempo_solicitud_en_horas']."'
						, ".($array_data['tiempo_planeacion_en_horas']?$array_data['tiempo_planeacion_en_horas']:'null')."
						, ".($array_data['tiempo_programacion_en_horas']?$array_data['tiempo_programacion_en_horas']:'null')."
						, ".($array_data['tiempo_ejecucion_en_horas']?$array_data['tiempo_ejecucion_en_horas']:'null')."
						, ".($array_data['tiempo_cierre_en_horas']?$array_data['tiempo_cierre_en_horas']:'null')."
						, ".($array_data['tiempo_desplazamiento_horas']?$array_data['tiempo_desplazamiento_horas']:'null')."
						, ".($array_data['tiempo_total_tarea_horas']?$array_data['tiempo_total_tarea_horas']:'null')."
						, ".'"'.$array_data['observacion_tarea'].'"'."
						, '".$array_data['id_tarea_generada']."'
						, '".$array_data['estado_tarea']."'
						, '".$array_data['frecuencia_tarea']."'
						, ".($array_data['frecuencia_caracterizada']?$array_data['frecuencia_caracterizada']:'null')."
						, '".$array_data['agrupacion_tarea']."'
						, '".$array_data['tipo_politica']."'
						, '".$array_data['politica']."'
						, ".($array_data['valor_variable_generacion_programa_mtto']?$array_data['valor_variable_generacion_programa_mtto']:'null')."
						, '".$array_data['valor_variable_cierre_ot']."'
						, ".($array_data['numero_novedad']?$array_data['numero_novedad']:'null')."
						, '".$array_data['descripcion_novedad']."'
						, '".$array_data['motivo_devolucion_a_nube']."'
						, ".($array_data['duracion_segun_variable_de_tarea']?$array_data['duracion_segun_variable_de_tarea']:'null')."
						, ".($array_data['porcentaje_duracion']?$array_data['porcentaje_duracion']:'null')."
						, '".$array_data['posible_responsable_danio']."'
						, '".$array_data['taxonomia_encadenada']."'
						, '".$array_data['id_tarea_solicitada']."'
						, ".($array_data['id_estructura_arbol']?$array_data['id_estructura_arbol']:'null')."
						, '".$array_data['id_estado_tarea']."'
						, '".$array_data['estado_tarea_teorica']."'
						, ".($array_data['fecha_solicitud_novedad']?$array_data['fecha_solicitud_novedad']:'null')."
						, '".$array_data['usuario_ultima_edicion']."'
						, '".$array_data['fecha_ultima_edicion']."'
						, ".($array_data['prioridad_ponderacion']?$array_data['prioridad_ponderacion']:'null')."
						, ".($array_data['estado_ponderacion']?$array_data['estado_ponderacion']:'null')."
						, ".($array_data['variable_ctrl_ponderacion']?$array_data['variable_ctrl_ponderacion']:'null')."
						, ".($array_data['modo_deteccion_ponderacion']?$array_data['modo_deteccion_ponderacion']:'null')."
						, ".($array_data['subproceso_ponderacion']?$array_data['subproceso_ponderacion']:'null')."
						, ".($array_data['frecuencia_ponderacion']?$array_data['frecuencia_ponderacion']:'null')."
						, ".($array_data['tipo_politica_ponderacion']?$array_data['tipo_politica_ponderacion']:'null')."
						, ".($array_data['clase_activo_ponderacion']?$array_data['clase_activo_ponderacion']:'null')."

						, '".($desmontaje)."'
						, '".$array_data['valor_variable_cierre_ot']."'
						, '".($array_data['valor_variable_cierre_ot'] - $desmontaje)."'
					),";
				}
				$values = trim($values, ',').';';

				$insert_tabla_db = "
					INSERT INTO temp_tareas_solicitadas_activos(
						id_solicitud_trabajo
						, Solicitud_infomante
						, codigo_activo
						, clase_activo
						, referencia_inteligente
						, parte
						, cantidad_planeacion
						, cantidad_caracterizada
						, numero_salida_almacen
						, cantidad_partes_programacion
						, cantidad_partes_ejecucion
						, repuestos_salida_almacen
						, rot
						, tarea
						, cargo
						, oficio
						, fecha_generacion_programa_mtto
						, ano_generacion_programa_mtto
						, mes_generacion_programa_mtto
						, semana_generacion_programa_mtto
						, dia_generacion_programa_mtto
						, nombre_dia_generacion_programa_mtto
						, fecha_inicio
						, ano_inicio
						, mes_inicio
						, semana_inicio
						, dia_inicio
						, nombre_dia_inicio
						, fecha_fin
						, ano_fin
						, mes_fin
						, semana_fin
						, dia_fin
						, modo_deteccion
						, ruta
						, prioridad
						, subproceso
						, zona_maquina
						, causa_inmediata
						, causa_basica
						, sintoma
						, responsable
						, identificacion_empleado
						, empleado
						, usuario_creador
						, persona_reporta_novedad
						, tiempo_caracterizacion_formato_hora
						, tiempo_caracterizacion_horas
						, tiempo_solicitud_en_horas
						, tiempo_planeacion_en_horas
						, tiempo_programacion_en_horas
						, tiempo_ejecucion_en_horas
						, tiempo_cierre_en_horas
						, tiempo_desplazamiento_horas
						, tiempo_total_tarea_horas
						, observacion_tarea
						, id_tarea_generada
						, estado_tarea
						, frecuencia_tarea
						, frecuencia_caracterizada
						, agrupacion_tarea
						, tipo_politica
						, politica
						, valor_variable_generacion_programa_mtto
						, valor_variable_cierre_ot
						, numero_novedad
						, descripcion_novedad
						, motivo_devolucion_a_nube
						, duracion_segun_variable_de_tarea
						, porcentaje_duracion
						, posible_responsable_danio
						, taxonomia_encadenada
						, id_tarea_solicitada
						, id_estructura_arbol
						, id_estado_tarea
						, estado_tarea_teorica
						, fecha_solicitud_novedad
						, usuario_ultima_edicion
						, fecha_ultima_edicion
						, prioridad_ponderacion
						, estado_ponderacion
						, variable_ctrl_ponderacion
						, modo_deteccion_ponderacion
						, subproceso_ponderacion
						, frecuencia_ponderacion
						, tipo_politica_ponderacion
						, clase_activo_ponderacion
						
						
						
						, montaje
						, desmontaje
						, duracion
						
						
						
						
						
						
						
					) VALUES $values
				";
				// // echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
			} catch (\Exception $sp) {
				echo "<pre><hr>Error Consulta informacion tareas_solicitadas_activos.";
				echo "\n<br/><pre>".$insert_tabla_db;
				echo "\n";print_r($sp);die();
			}

		  	// echo "\Fin cron plan mantenimiento no generado.\n";
			echo "\n".date('Y-m-d h:i:s')." Fin insercion data a tabla temp_tareas_solicitadas_activos.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error insercion data a tabla temp_tareas_solicitadas_activos\n" . $e->errorMessage() . "\n";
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