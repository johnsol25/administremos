<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2025-02-13
* @descripcion: consulta consolidado tareas solicitadas activos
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
		@include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$conexion = include(realpath(dirname(__FILE__)).'/../config/db.php');
		$data = explode(";",$conexion['dsn']);
		$this->nombreBD = str_replace('dbname=', '', $data[1]);
    }

	/*
    Descripcion: Metodo para consulta consolidado tareas solicitadas activos
    Editor: jjsolano
    Fecha: 2025-02-13
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','2048M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			echo "<pre>".date('Y-m-d h:i:s')." Inicio insercion data a tabla temp_consolidado_tareas_solicitadas_activos.\n";
        	$transaction = mysqli_query($this->conexion, "START TRANSACTION");

			$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
			$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
			$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
			$id_usuario = 1;

			try {
				// Insertar tareas caracterizadas
				$create_tabla_db = "
					CREATE TABLE IF NOT EXISTS temp_consolidado_tareas_caracterizadas (
						id_tarea_teorica int(11)
						, codigo	varchar(100)
						, complemento	varchar(1000)
						, ejecuciones int(11)
						, usuario_id int(11)
						, fecha_creacion	varchar(100)
						, activate varchar(10)
						, id_accion int(11)
						, id_ejecucion int(11)
						, id_tipo_tarea int(11)
						, actividad	varchar(100)
						, id_complemento int(11)
						, id_parte int(11)
						, id_clasificacion int(11)
						, tiempo_ejecucion	varchar(100)
						, tiempo_desplazamiento	varchar(100)
						, id_estructura_arbol int(11)
						, nodo_padre	varchar(1000)
						, agrupacion_tarea	varchar(100)
						, id_tipo_seguridad_componente int(11)
						, tipo_cumplimiento	varchar(100)
						, id_tarea_politica int(11)
						, nombre_tarea	varchar(1000)
						, accion	varchar(100)
						, referencia_inteligente	varchar(100)
						, nombre_parte	varchar(1000)
						, politica	varchar(100)
						, tipo_politica	varchar(100)
						, tipo_politica_ponderacion	varchar(100)
						, nombre_frecuencia	varchar(500)
						, valor_frecuencia	varchar(100)
						, frecuencia_ponderacion	varchar(100)
						, taxonomia_encadenada	varchar(1000)
						, cargo	varchar(100)
						, id_parte_asociada int(11)
						, id_parte_marca_asociada int(11)
						, cantidad_caracterizada_parte_asociada	  varchar(100)
						, nombre_parte_asociada		varchar(1000)
						, fecha_creacion_registro VARCHAR(25)
					);
				";
				// echo "\n <pre> $create_tabla_db";
				$this->db->consulta($create_tabla_db);

				$delete_rows_tabla = "DELETE FROM temp_consolidado_tareas_caracterizadas";
				$this->db->consulta($delete_rows_tabla);

				$insert_tabla_db = "
					INSERT INTO temp_consolidado_tareas_caracterizadas(
						id_tarea_teorica
						,codigo
						,complemento
						,ejecuciones
						,usuario_id
						,fecha_creacion
						,activate
						,id_accion
						,id_ejecucion
						,id_tipo_tarea
						,actividad
						,id_complemento
						,id_parte
						,id_clasificacion
						,tiempo_ejecucion
						,tiempo_desplazamiento
						,id_estructura_arbol
						,nodo_padre
						,agrupacion_tarea
						,id_tipo_seguridad_componente
						,tipo_cumplimiento
						,id_tarea_politica
						,nombre_tarea
						,accion
						,referencia_inteligente
						,nombre_parte
						,politica
						,tipo_politica
						,tipo_politica_ponderacion
						,nombre_frecuencia
						,valor_frecuencia
						,frecuencia_ponderacion
						,taxonomia_encadenada
						,cargo
						,id_parte_asociada
						,id_parte_marca_asociada
						,cantidad_caracterizada_parte_asociada
						,nombre_parte_asociada
						,fecha_creacion_registro
					) 
					SELECT
						tar_teo.id_tarea_teorica
						, tar_teo.codigo
						, tar_teo.complemento
						, tar_teo.ejecuciones
						, tar_teo.usuario_id
						, tar_teo.fecha_creacion
						, CASE WHEN tar_teo.activate = 0 THEN 'Inactiva' ELSE 'Activa' END AS activate
						, tar_teo.id_accion
						, tar_teo.id_ejecucion
						, tar_teo.id_tipo_tarea
						, tar_teo.actividad
						, tar_teo.id_complemento
						, tar_teo.id_parte
						, tar_teo.id_clasificacion
						, tar_teo.tiempo_ejecucion
						, tar_teo.tiempo_desplazamiento
						, tar_teo.id_estructura_arbol
						, tar_teo.nodo_padre
						, tar_teo.agrupacion_tarea
						, tar_teo.id_tipo_seguridad_componente
						, tar_teo.tipo_cumplimiento
						, tar_pol.id_tarea_politica
						, concat(ucase(acc.nombre),' ',ucase(case when par.nombre is not null then par.nombre else com.nombre end)) AS nombre_tarea
						, ucase(acc.nombre) AS accion
						, par.referencia_inteligente AS referencia_inteligente
						, ucase(par.nombre) AS nombre_parte
						, ucase(pol.nombre) AS politica
						, tip_pol.nombre AS tipo_politica
						, tip_pol.ponderacion AS tipo_politica_ponderacion
						, ucase(fre.nombre) AS nombre_frecuencia
						, fre.valor AS valor_frecuencia              
						, fre.ponderacion AS frecuencia_ponderacion
						, ucase(est_arb.taxonomia) AS taxonomia_encadenada
						, ucase(car.nombre) AS cargo
						, par_tar_teo.id_parte AS id_parte_asociada
						, par_tar_teo.id_parte_marca AS id_parte_marca_asociada
						, par_tar_teo.cantidad AS cantidad_caracterizada_parte_asociada
						, ucase(par_asociada.nombre) AS nombre_parte_asociada
						, now() AS fecha_creacion_registro
					FROM tarea_teorica AS tar_teo
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica
					LEFT JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion
					LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
					LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento
					INNER JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
					LEFT JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol_fre.id_tarea_politica = tar_pol.id_tarea_politica and tar_pol_fre.activate = 1
					LEFT JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
					LEFT JOIN tipo_politica AS tip_pol ON tip_pol.id_tipo_politica = tar_pol.id_tipo_politica					
					LEFT JOIN estructura_arbol AS est_arb ON tar_teo.id_estructura_arbol = est_arb.id_estructura_arbol
					LEFT JOIN tarea_teorica_cargo AS tar_teo_car ON tar_teo_car.id_tarea_teorica = tar_teo.id_tarea_teorica and tar_teo_car.orden = 1 and tar_teo_car.activate = 1
					LEFT JOIN cargo AS car ON car.id_cargo = tar_teo_car.id_cargo
					LEFT JOIN parte_tarea_teorica AS par_tar_teo ON par_tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica and par_tar_teo.activate = 1 and par.id_parte = par_tar_teo.id_parte
					LEFT JOIN parte AS par_asociada ON par_asociada.id_parte = par_tar_teo.id_parte
				";
				// echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);

				$temporary = "
					-- DROP TABLE IF EXISTS temp_consolidado_tareas_caracterizadas_aux;
					CREATE TEMPORARY TABLE temp_consolidado_tareas_caracterizadas_aux
						SELECT DISTINCT
							id_parte
							, referencia_inteligente
							, nombre_parte   
							, cantidad_caracterizada_parte_asociada
							, nombre_tarea
							, tiempo_ejecucion
							, agrupacion_tarea
							, tipo_politica
							, politica
							, taxonomia_encadenada
							, id_estructura_arbol
							, activate
							, tipo_politica_ponderacion
							, accion
							, id_tarea_teorica
							, id_tarea_politica
						FROM temp_consolidado_tareas_caracterizadas;
				";
				$this->db->consulta($temporary);
				// die;

				$sql = "
					SELECT
					  MAX((LENGTH(taxonomia) - LENGTH(REPLACE(taxonomia, '|', '')))) + 1 AS cant_max_niveles
					FROM estructura_arbol
					WHERE activate = 1 AND id_arbol = 3
				";
				$numero_niveles_taxomia = $this->db->fetch_array($this->db->consulta($sql))['cant_max_niveles'];

				// Insertar tareas solicitadas activos
				$campos_taxonomia = '';$campos_insert_taxonomia = '';
				for($t=0;$t<$numero_niveles_taxomia ;$t++){
					$campos_taxonomia.=', taxonomia_'.($t+1).'_admon varchar(1000)';
					$campos_insert_taxonomia.=', taxonomia_'.($t+1).'_admon';
				}

				$create_tabla_db = "
					CREATE TABLE IF NOT EXISTS temp_consolidado_tareas_solicitadas_activos (
						id_solicitud_trabajo_admon int(11)
						, Solicitud_infomante int(11)
						, codigo_activo_admon	varchar(50)
						, clase_activo_admon varchar(255)
						, referencia_inteligente_admon varchar(50)
						, nombre_parte_admon	varchar(255)
						, cantidad_parte_planeacion_admon int(11)
						, cantidad_parte_caracterizada_admon decimal(11,1)
						, numero_salida_almacen_siesa	varchar(100)
						, cantidad_partes_programacion_admon decimal(11,1)
						, cantidad_partes_ejecucion_admon	decimal(11,1)
						, cantidad_partes_salida_almacen_siesa	decimal(11,1)
						, rot_admon char(100)
						, rot_siesa char(100)
						, nombre_tarea_admon	varchar(511)
						, nivel_tecnico_admon	varchar(255)
						, cargo_admon	varchar(255)
						, oficio_admon varchar(255)
						, fecha_generacion_programa_mtto_admon date DEFAULT '0000-00-00'
						, ano_generacion_programa_mtto int(4)
						, mes_generacion_programa_mtto int(2)
						, semana_generacion_programa_mtto int(2)
						, dia_generacion_programa_mtto int(2)
						, nombre_dia_generacion_programa_mtto varchar(64)
						, fecha_inicio_admon	timestamp DEFAULT '0000-00-00 00:00:00'
						, ano_inicio int(4)
						, mes_inicio int(2)
						, semana_inicio	int(2)
						, dia_inicio int(2)
						, nombre_dia_inicio	varchar(64)
						, fecha_fin_admon timestamp DEFAULT '0000-00-00 00:00:00'
						, ano_fin int(4)
						, mes_fin int(2)
						, semana_fin int(2)
						, dia_fin int(2)
						, modo_deteccion_admon varchar(255)
						, ruta_admon varchar(255)
						, prioridad_admon	varchar(255)
						, subproceso_admon varchar(255)
						, zona_maquina_admon varchar(255)
						, causa_inmediata_admon varchar(255)
						, causa_basica_admon varchar(255)
						, sintoma_admon varchar(255)
						, responsable_admon varchar(511)
						, identificacion_empleado_admon bigint(20)
						, empleado_admon varchar(511)
						, usuario_creador_admon varchar(511)
						, persona_reporta_novedad_admon varchar(511)
						, tiempo_caracterizacion_formato_hora_admon time
						, tiempo_caracterizacion_horas_admon	decimal(10,2)
						, tiempo_solicitud_en_horas_admon decimal(10,2)
						, tiempo_planeacion_en_horas_admon decimal(10,2)
						, tiempo_programacion_en_horas_admon decimal(10,2)
						, tiempo_ejecucion_en_horas_admon	decimal(10,2)
						, tiempo_cierre_en_horas_admon decimal(10,2)
						, tiempo_desplazamiento_horas_admon decimal(10,2)
						, tiempo_total_tarea_horas_admon decimal(11,2)
						, observacion_tarea_admon	text
						, id_tarea_generada_admon	int(11)
						, estado_tarea_admon varchar(255)
						, variable_frecuencia varchar(269)
						, frecuencia_tarea_admon float
						, agrupacion_tarea_admon varchar(255)
						, tipo_politica_admon varchar(255)
						, politica_admon varchar(255)
						, variable_control_generacion_programa_mtto varchar(255)
						, valor_variable_generacion_programa_mtto_admon decimal(10,0)
						, valor_variable_cierre_ot_admon decimal(10,1)
						, numero_novedad_admon bigint(20)
						, descripcion_novedad_admon text
						, motivo_devolucion_a_nube_admon	varchar(255)
						, duracion_segun_variable_de_tarea_admon decimal(9,1)
						, porcentaje_duracion_admon double(18,1)
						, posible_responsable_dano_admon	varchar(511)
						$campos_taxonomia
						, id_tarea_solicitada_admon int(11)
						, id_tarea_arbol_admon int(11)	-- id_estructura_arbol
						, id_estado_tarea_admon int(11)
						, estado_tarea_teorica_admon varchar(10)
						, fecha_solicitud_novedad_admon timestamp DEFAULT '0000-00-00 00:00:00'
						, usuario_ultima_edicion_admon varchar(511)
						, fecha_ultima_edicion_admon timestamp DEFAULT '0000-00-00 00:00:00'
						, prioridad_ponderacion_admon	int(11)
						, estado_ponderacion_admon int(11)
						, variable_ctrl_ponderacion_admon int(11)
						, modo_deteccion_ponderacion_admon int(11)
						, subproceso_ponderacion_admon int(11)
						, frecuencia_ponderacion_admon int(11)
						, tipo_politica_ponderacion_admon	int(11)
						, clase_activo_ponderacion int(11)
						, accion_admon	varchar(255)
						, id_tarea_caracterizada_admon int(11)
						, costo_salida_partes_siesa_con_iva double(18,1)
						, variable_control_montaje_dias_operados_admon varchar(50) DEFAULT NULL
						, variable_control_desmontaje_dias_operados_admon varchar(50) DEFAULT NULL
						, duracion_dias_operados_admon varchar(50) DEFAULT NULL
						, variable_control_montaje_dias_transcurridos_admon varchar(50) DEFAULT NULL
						, variable_control_desmontaje_dias_transcurridos_admon varchar(50) DEFAULT NULL
						, duracion_dias_transcurridos_admon varchar(50) DEFAULT NULL
						, variable_control_montaje_kms_admon varchar(100) DEFAULT NULL
						, variable_control_desmontaje_kms_admon varchar(100) DEFAULT NULL
						, duracion_kms_admon varchar(100) DEFAULT NULL
						, variable_control_montaje_hrs_admon varchar(50) DEFAULT NULL
						, variable_control_desmontaje_hrs_admon varchar(50) DEFAULT NULL
						, duracion_hrs_admon varchar(50) DEFAULT NULL
						, extension_admon varchar(255)
						, descripcion_extension_admon varchar(255)
						, id_consecutivo_tarea_ejecucion_anterior_admon	int(11)
						, ot_tarea_ejecucion_anterior_admon	int(11)
						, empleado_tarea_ejecucion_anterior_admon varchar(255)
						, numero_pnc	int(11)
						, id_registro_accidente_incidente	int(11)
						, fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
					);
				";
				// echo "<pre> $create_tabla_db";
				$this->db->consulta($create_tabla_db);

				$delete_rows_tabla = "DELETE FROM temp_consolidado_tareas_solicitadas_activos";
				// $this->db->consulta($delete_rows_tabla);
				$registrosxpg = 5000;

				// $sql = "SELECT min(id_tarea) AS primera_tarea, max(id_tarea) AS total_tareas FROM tarea WHERE activate = 1";
				// $i = $this->db->fetch_array($this->db->consulta($sql))['primera_tarea'];				
				// $total_tareas = $this->db->fetch_array($this->db->consulta($sql))['total_tareas'];

				$sql = "
					SELECT 
						CASE WHEN MAX(id_tarea_solicitada_admon) THEN (MAX(id_tarea_solicitada_admon) + 1) ELSE 1 END AS max_id_tarea_solicitada_admon
					FROM temp_consolidado_tareas_solicitadas_activos
				";
				// die($sql);
				$i = $this->db->fetch_array($this->db->consulta($sql))['max_id_tarea_solicitada_admon'];
				$total_tareas = $registrosxpg + $i;

				$fecha_creacion_registro = date('Y-m-d H:i:s');
				// $continuar = 'S';
				// while($continuar == 'S'){
					$select_2 = "
						/*
						WITH temp_consolidado_tareas_caracterizadas_aux AS (
							SELECT DISTINCT
								id_parte
								, referencia_inteligente
								, nombre_parte
								, cantidad_caracterizada_parte_asociada
								, nombre_tarea
								, tiempo_ejecucion
								, agrupacion_tarea
								, tipo_politica
								, politica
								, taxonomia_encadenada
								, id_estructura_arbol
								, activate
								, tipo_politica_ponderacion
								, accion
								, id_tarea_teorica
								, id_tarea_politica
							FROM temp_consolidado_tareas_caracterizadas
						)
						*/
						SELECT
							ttarea.id_solicitud_trabajo
							, sol_tra.id_solicitud_infomante AS Solicitud_infomante
							, act.codigo AS codigo_activo
							, ucase(cla_act.nombre) AS clase_activo
							, temp_consolidado_tareas_caracterizadas_aux.referencia_inteligente AS referencia_inteligente_admon
							, temp_consolidado_tareas_caracterizadas_aux.nombre_parte AS nombre_parte_admon
							, tar_par_mar.cantidad_planeacion AS cantidad_planeacion
							, temp_consolidado_tareas_caracterizadas_aux.cantidad_caracterizada_parte_asociada AS cantidad_caracterizada
							, null AS numero_salida_almacen_siesa
							, null AS cantidad_partes_programacion
							, null AS cantidad_partes_ejecucion
							, null AS cantidad_partes_salida_almacen_siesa
							, null AS rot_admon
							, null AS rot_siesa
							, temp_consolidado_tareas_caracterizadas_aux.nombre_tarea AS nombre_tarea
							, tec.id_nivel_cargo AS nivel_tecnico
							, ucase(car_emp.nombre) AS cargo
							, ucase(oficio.nombre) AS oficio
							, ttarea.fecha_generacion_programa_mtto
							, ttarea.ano_generacion_programa_mtto
							, ttarea.mes_generacion_programa_mtto
							, ttarea.semana_generacion_programa_mtto
							, ttarea.dia_generacion_programa_mtto
							, ttarea.nombre_dia_generacion_programa_mtto
							, ttarea.fecha_inicio
							, ttarea.ano_inicio
							, ttarea.mes_inicio
							, ttarea.semana_inicio
							, ttarea.dia_inicio
							, ttarea.nombre_dia_inicio
							, ttarea.fecha_requerida AS fecha_fin
							, extract(year FROM ttarea.fecha_requerida) AS ano_fin
							, extract(month FROM ttarea.fecha_requerida) AS mes_fin
							, extract(week FROM ttarea.fecha_requerida) AS semana_fin
							, extract(day FROM ttarea.fecha_requerida) AS dia_fin
							, ucase(mod_det.nombre) AS modo_deteccion
							, ucase(lug_ope.nombre) AS ruta
							, ucase(pri.nombre) AS prioridad
							, ucase(sub.nombre) AS subproceso
							, ucase(zon.nombre) AS zona_maquina
							, ucase(cau_inm.nombre) AS causa_inmediata
							, ucase(cau.nombre) AS causa_basica
							, ucase(sin.nombre) AS sintoma
							, ucase(concat(resp_tar.nombre,' ',resp_tar.apellido)) AS responsable_admon
							, tec.nro_identificacion AS identificacion_empleado_admon
							, ucase(concat(tec.nombre,' ',tec.apellido)) AS empleado_admon
							, ucase(concat(trim(emp_cre.nombre),' ',trim(emp_cre.apellido))) AS usuario_creador_admon
							, ucase(concat(resp.nombre,' ',resp.apellido)) AS persona_reporta_novedad
							, temp_consolidado_tareas_caracterizadas_aux.tiempo_ejecucion AS tiempo_caracterizacion_formato_hora
							, cast(time_to_sec(temp_consolidado_tareas_caracterizadas_aux.tiempo_ejecucion) / (60 * 60) as decimal(10,2)) AS tiempo_caracterizacion_horas
							, cast(time_to_sec(concat(case when tie.dias * 24 + tie.horas < 9 then concat('0',tie.dias * 24 + tie.horas) else tie.dias * 24 + tie.horas end,':',case when tie.minutos < 9 then concat('0',tie.minutos) else tie.minutos end)) / (60 * 60) as decimal(10,2)) AS tiempo_solicitud_en_horas
							, cast((time_to_sec(tar_emp.tiempo_planeacion) / 60) * 60 as decimal(10,2)) AS tiempo_planeacion_en_horas
							, '' AS tiempo_programacion_en_horas
							, '' AS tiempo_ejecucion_en_horas
							, tar_emp.tiempo_cierre AS tiempo_cierre_en_horas
							, ttarea.tiempo_desplazamiento_horas
							, (case when cast(time_to_sec(ttarea.tiempo_desplazamiento) / (60 * 60) as decimal(10,2)) then cast(time_to_sec(ttarea.tiempo_desplazamiento) / (60 * 60) as decimal(10,2)) else 0 end) + tar_emp.tiempo_cierre AS tiempo_total_tarea_horas
							, ttarea.observacion_tarea
							, ttarea.id_tarea AS id_tarea_generada
							, ttarea.estado_tarea
							, ucase(concat(fre.nombre,'(',fre.valor,')')) AS variable_frecuencia
							, fre.valor AS frecuencia_tarea
							, temp_consolidado_tareas_caracterizadas_aux.agrupacion_tarea
							, temp_consolidado_tareas_caracterizadas_aux.tipo_politica
							, temp_consolidado_tareas_caracterizadas_aux.politica
							, ucase(var_ctrl.nombre) AS variable_control_generacion_programa_mtto
							, ttarea.valor_variable_generacion_programa_mtto
							, ttarea.valor_variable_cierre_ot
							, ttarea.id_alistamiento AS numero_novedad
							, ucase(alis.novedad) AS descripcion_novedad
							, ucase(cau_par_tar.nombre) AS motivo_devolucion_a_nube
							, ttarea.duracion_segun_variable_de_tarea
							, round(ttarea.duracion_segun_variable_de_tarea / fre.valor * 100,1) AS porcentaje_duracion
							, ucase(concat(emp.nombre,' ',emp.apellido)) AS posible_responsable_dano
							, temp_consolidado_tareas_caracterizadas_aux.taxonomia_encadenada
							, ttarea.id_tarea AS id_tarea_solicitada
							, temp_consolidado_tareas_caracterizadas_aux.id_estructura_arbol AS id_tarea_arbol
							, ttarea.id_estado_tarea
							, temp_consolidado_tareas_caracterizadas_aux.activate AS estado_tarea_teorica
							, alis.fecha_reporte AS fecha_solicitud_novedad
							, ttarea.usuario_ultima_edicion_admon
							, ttarea.fecha_ultima_edicion_admon
							, pri.ponderacion AS prioridad_ponderacion
							, ttarea.estado_ponderacion
							, var_ctrl.ponderacion AS variable_ctrl_ponderacion
							, mod_det.ponderacion AS modo_deteccion_ponderacion
							, sub.ponderacion AS subproceso_ponderacion
							, fre.ponderacion AS frecuencia_ponderacion
							, temp_consolidado_tareas_caracterizadas_aux.tipo_politica_ponderacion
							, cla_act.ponderacion AS clase_activo_ponderacion
							, temp_consolidado_tareas_caracterizadas_aux.accion
							, temp_consolidado_tareas_caracterizadas_aux.id_tarea_teorica AS id_tarea_caracterizada
							, null AS costo_salida_partes_siesa_con_iva
							, null AS extension_admon
							, null AS descripcion_extension_admon
							, null AS id_tarea_anterior
							, null AS ot_tarea_anterior
							, null AS empleado_tarea_anterior
							, null AS numero_pnc
							, null id_registro_acci_inc
						FROM (
							SELECT DISTINCT
								tarea.id_tarea AS id_tarea,
								tarea.id_solicitud_trabajo AS id_solicitud_trabajo,
								tarea.fecha_propuesta AS fecha_generacion_programa_mtto,
								extract(year FROM tarea.fecha_propuesta) AS ano_generacion_programa_mtto,
								extract(month FROM tarea.fecha_propuesta) AS mes_generacion_programa_mtto,
								extract(week FROM tarea.fecha_propuesta) AS semana_generacion_programa_mtto,
								extract(day FROM tarea.fecha_propuesta) AS dia_generacion_programa_mtto,
								ucase(date_format(tarea.fecha_propuesta,'%W','es_CO')) AS nombre_dia_generacion_programa_mtto,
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
								tarea.id_alistamiento,
								tarea.usuario_id,
								tarea.id_variable_control,
								tarea.id_prioridad,
								tarea.id_sintoma,
								tarea.id_subproceso,
								tarea.id_causa_basica,
								tarea.id_causa_inmediata,
								tarea.id_zona_maquina,
								tarea.modo_deteccion,
								tarea.id_activo,
								ucase(est.nombre) AS estado_tarea,
								est.id_estado AS id_estado_tarea,
								CONCAT(TRIM(emp.nombre),' ',TRIM(emp.apellido)) AS usuario_ultima_edicion_admon,
								tar_est.fecha_ultima_edicion_admon,
								est.ponderacion AS estado_ponderacion
							FROM tarea
							INNER JOIN (
								SELECT 
									tarea_estado.id_tarea
									, tarea_estado.id_estado
									, tarea_estado.activate
									, tarea_estado.usuario_id
									, tarea_estado.fecha_creacion AS fecha_ultima_edicion_admon 
								FROM tarea_estado
								INNER JOIN (
									SELECT id_tarea, max(fecha_creacion) AS fecha_creacion
									FROM tarea_estado 
									WHERE activate = 1
									GROUP BY 1
								)  AS tarest ON tarest.id_tarea = tarea_estado.id_tarea AND tarea_estado.fecha_creacion = tarest.fecha_creacion
								WHERE tarea_estado.activate = 1
							) AS tar_est ON tar_est.id_tarea = tarea.id_tarea and tar_est.activate = 1
							INNER JOIN estado AS est ON est.id_estado = tar_est.id_estado 
							INNER JOIN usuario_empleado AS usu_emp_est ON tar_est.usuario_id = usu_emp_est.id
							INNER JOIN empleado AS emp ON emp.id_empleado = usu_emp_est.id_empleado
							WHERE tarea.activate = 1 AND tarea.id_tarea BETWEEN $i AND ".($i+$registrosxpg)." 
-- AND tarea.id_tarea IN (8153,7704,10340,538306)
-- AND tarea.id_tarea IN (42859,233199,127052,127052) 
-- AND tarea.id_tarea BETWEEN '0' AND '1000'
						) AS ttarea
						INNER JOIN temp_consolidado_tareas_caracterizadas_aux ON temp_consolidado_tareas_caracterizadas_aux.id_tarea_politica = ttarea.id_tarea_politica  
						LEFT JOIN solicitud_trabajo AS sol_tra ON ttarea.id_solicitud_trabajo = sol_tra.id_solicitud_trabajo 
						INNER JOIN activo AS act ON act.id_activo = ttarea.id_activo and act.id_version_pesv = 1
						LEFT JOIN parte_marca AS par_mar ON act.id_parte = par_mar.parte_id and act.id_parte_marca = par_mar.id_parte_marca and par_mar.activate = 1
						LEFT JOIN clase_activo AS cla_act ON par_mar.id_clase_activo = cla_act.id_clase_activo 
						LEFT JOIN tarea_parte_marca AS tar_par_mar ON tar_par_mar.id_tarea = ttarea.id_tarea and temp_consolidado_tareas_caracterizadas_aux.id_parte = tar_par_mar.id_parte AND tar_par_mar.activate = 1 and tar_par_mar.aprobado = 1  
						LEFT JOIN tarea_empleado AS tar_emp ON tar_emp.id_tarea = ttarea.id_tarea and tar_emp.activate = 1
						LEFT JOIN empleado_cargo AS emp_car ON emp_car.id_empleado = tar_emp.id_empleado
						LEFT JOIN cargo AS car_emp ON car_emp.id_cargo = emp_car.id_cargo
						LEFT JOIN empleado_oficio ON empleado_oficio.id_empleado = tar_emp.id_empleado and empleado_oficio.activate = 1
						LEFT JOIN oficio ON oficio.id_oficio = empleado_oficio.id_oficio
						LEFT JOIN alistamiento AS alis ON alis.id_alistamiento = ttarea.id_alistamiento and alis.activate = 1
						LEFT JOIN lugar_operacion AS lug_ope ON lug_ope.id_lugar_operacion = alis.id_lugar_operacion and lug_ope.activate = 1
						LEFT JOIN modo_deteccion AS mod_det ON ttarea.modo_deteccion = mod_det.id_modo_deteccion
						INNER JOIN prioridad AS pri ON pri.id_prioridad = ttarea.id_prioridad
						LEFT JOIN subproceso AS sub on sub.id_subproceso = ttarea.id_subproceso
						INNER JOIN zona_maquina AS zon ON zon.id_zona_maquina = ttarea.id_zona_maquina
						LEFT JOIN causa_inmediata AS cau_inm ON cau_inm.id_causa_inmediata = ttarea.id_causa_inmediata
						INNER JOIN causa_basica AS cau ON cau.id_causa_basica = ttarea.id_causa_basica
						INNER JOIN sintoma AS sin ON sin.id_sintoma = ttarea.id_sintoma
						LEFT JOIN empleado AS resp_tar ON resp_tar.id_empleado = ttarea.id_responsable and resp_tar.id_empresa = 1
						LEFT JOIN empleado AS tec ON tec.id_empleado = tar_emp.id_empleado
						LEFT JOIN usuario_empleado AS usu_emp ON usu_emp.id = ttarea.usuario_id
						LEFT JOIN empleado AS emp_cre ON emp_cre.id_empleado = usu_emp.id_empleado 
						LEFT JOIN empleado AS resp ON resp.id_empleado = alis.id_empleado_responsable
						INNER JOIN tiempo AS tie ON tie.id_tarea = ttarea.id_tarea and tie.id_tarea_politica = ttarea.id_tarea_politica and tie.activate = 1
						LEFT JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol_fre.id_tarea_politica = temp_consolidado_tareas_caracterizadas_aux.id_tarea_politica and tar_pol_fre.activate = 1
						LEFT JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
						LEFT JOIN variable_control AS var_ctrl ON var_ctrl.id_variable_control = ttarea.id_variable_control
						LEFT JOIN historial_tarea_solicitud_trabajo AS his_tar_sol_tra ON his_tar_sol_tra.id_tarea = ttarea.id_tarea and his_tar_sol_tra.activate = 1
						LEFT JOIN causa_parada_tarea AS cau_par_tar ON cau_par_tar.id_causa_parada_tarea = his_tar_sol_tra.id_causa_parada_tarea
						LEFT JOIN empleado AS emp ON emp.id_empleado = ttarea.id_responsable -- and tar.id_version_pesv = 1 
						-- LIMIT $registrosxpg OFFSET $i
					";
					echo "<pre>";print_r($select_2); // die;
					$resultados_2 = $this->db->consulta($select_2);
					$values = '';
					while($array_data = $this->db->fetch_array($resultados_2)){
	// echo "<br/>id_solicitud_trabajo = ";print_r($array_data['id_solicitud_trabajo']);// die;
	// echo "<br/>id_nivel_cargo = ".$array_data['id_nivel_cargo'].' -> '.$array_data['id_nivel_cargo']; die;

						$array_data['cantidad_partes_salida_almacen_siesa'] = null;
						$array_data['rot_admon'] = null;
						$array_data['rot_siesa'] = null;
						$array_data['numero_salida_almacen_siesa'] = null;
						$costo_salida_partes_siesa_con_iva = null;
						if($array_data['id_solicitud_trabajo'] && $array_data['id_tarea_generada']){
							$mov = "
								SELECT
									codigo_extension_admon
									, descripcion_extension_admon
									, codigo_documento_transaccion_siesa
									, numero_documento_transaccion_siesa
									, cantidad_salida_siesa
									, costo_promedio_salida_siesa
								FROM temp_movimientos_siesa
								WHERE id_orden_trabajo_admon = $array_data[id_solicitud_trabajo] AND id_tarea_solicitada_admon = $array_data[id_tarea_generada]
							";
							$consulta = $this->db->consulta($mov);
							while($resultados = $this->db->fetch_array($consulta)){
								$array_data['cantidad_partes_salida_almacen_siesa'] = trim($resultados['cantidad_salida_siesa']);
								$array_data['rot_siesa'] = trim($resultados['codigo_documento_transaccion_siesa']);
								$array_data['numero_salida_almacen_siesa'] = trim($resultados['numero_documento_transaccion_siesa']);
								$array_data['extension_admon'] = trim($resultados['codigo_extension_admon']);
								$array_data['descripcion_extension_admon'] = trim($resultados['descripcion_extension_admon']);

								$costo_salida_partes_siesa_con_iva+=$resultados['costo_promedio_salida_siesa'];
							}
						}
						$array_data['costo_salida_partes_siesa_con_iva'] = $costo_salida_partes_siesa_con_iva?$costo_salida_partes_siesa_con_iva:0;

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

						// echo "<br/> ".$array_data['taxonomia_encadenada'];

						// Consultar data entre montaje y desmontaje
						$tarea = "
							SELECT
								t_ant.id_tarea
								, t_ant.fecha_fin
								, t_ant.id_orden_trabajo
								, t_ant.id_activo
								, t_ant.id_variable_control
								, t_ant.valor_var_actual
								, activo.fecha_inicio_operacion
								, t_ant.duracion_parte
								-- , t_ant.id_tarea_politica
								-- , zona_maquina.nombre AS id_zona_maquina
								-- , activo.codigo AS codigo_activo
								-- , variable_control.nombre AS nombre_variable_control
								, emp.empleado
							FROM tarea AS t_ant
							INNER JOIN tarea AS t_act ON t_act.id_tarea = ".$array_data['id_tarea_solicitada']."
								AND t_act.id_tarea_politica = t_ant.id_tarea_politica 
								AND t_act.id_activo = t_ant.id_activo 
								AND t_act.id_zona_maquina = t_ant.id_zona_maquina
							INNER JOIN activo ON activo.id_activo = t_ant.id_activo
							INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = t_ant.id_zona_maquina
							INNER JOIN variable_control ON variable_control.id_variable_control = t_ant.id_variable_control
							LEFT JOIN (
							  SELECT
								tarea_empleado.id_tarea, MIN(tarea_empleado.id_empleado), CONCAT(empleado.nombre,' ',empleado.apellido) as empleado
							  FROM tarea_empleado
							  INNER JOIN empleado ON tarea_empleado.id_empleado = empleado.id_empleado
							  WHERE tarea_empleado.activate = 1
								-- AND tarea_empleado.id_tarea IN (538306,491251)
							  GROUP BY 1
							) AS emp ON emp.id_tarea = t_ant.id_tarea
							WHERE t_ant.id_tarea_politica = t_act.id_tarea_politica
								AND t_ant.id_activo = t_act.id_activo 
								AND t_ant.id_zona_maquina = t_act.id_zona_maquina
								AND t_ant.id_tarea <= ".$array_data['id_tarea_solicitada']."
							ORDER BY t_ant.fecha_fin DESC
							LIMIT 2;
						";
						// echo "<pre> $tarea";
						$consulta_tarea = $this->db->consulta($tarea);
						// echo "\n ->num_rows = ".$consulta_tarea->num_rows;
						// Si solo tiene un solo cambio (No tiene montaje)
						if($consulta_tarea->num_rows == 1){
							// Iterar sobre los resultados
							while ($fila = $consulta_tarea->fetch_assoc()) {
								// echo "<pre>fila = ";print_r($fila);

								// Convertir las fechas a timestamps
								$timestamp1 = strtotime($fila['fecha_inicio_operacion']);
								$timestamp2 = strtotime($fila['fecha_fin']);

								// Calcular la diferencia en segundos
								$diferenciaSegundos = abs($timestamp2 - $timestamp1);

								// Calcular la diferencia en días
								$variable_control_parte_dias_montaje = 0;
								$variable_control_parte_dias_desmontaje = floor($diferenciaSegundos / (60 * 60 * 24));

								$valor_var_actual_desmontaje = $fila['valor_var_actual'];
								$valor_var_actual_montaje = 0;
								$duracion_parte = $fila['duracion_parte'];

								$fecha_fin = $fila['fecha_fin'];
								$id_variable_control = $fila['id_variable_control'];

								$array_data['id_tarea_anterior'] = null;
								$array_data['ot_tarea_anterior'] = null;
							}
						}else{
							// Iterar sobre los resultados
							$ind=0;
							while ($fila = $consulta_tarea->fetch_assoc()) {
								// echo "<pre>fila = ";print_r($fila);
								if($ind == 0){
									$fecha_fin1 = $fila['fecha_fin'];	// Fecha desmontaje
									// Convertir las fechas a timestamps
									$timestamp1 = strtotime($fila['fecha_inicio_operacion']);
									$timestamp2 = strtotime($fila['fecha_fin']);
									// Calcular la diferencia en segundos
									$diferenciaSegundos = abs($timestamp2 - $timestamp1);
									// Calcular la diferencia en días
									$variable_control_parte_dias_desmontaje = floor($diferenciaSegundos / (60 * 60 * 24));

									$valor_var_actual_desmontaje = $fila['valor_var_actual'];
									$duracion_parte = $fila['duracion_parte'];
									$id_variable_control = $fila['id_variable_control'];
									
								}else{
									$fecha_fin2 = $fila['fecha_fin'];	// Fecha montaje
									// Convertir las fechas a timestamps
									$timestamp1 = strtotime($fila['fecha_inicio_operacion']);
									$timestamp2 = strtotime($fila['fecha_fin']);
									// Calcular la diferencia en segundos
									$diferenciaSegundos = abs($timestamp2 - $timestamp1);
									// Calcular la diferencia en días
									$variable_control_parte_dias_montaje = floor($diferenciaSegundos / (60 * 60 * 24));
									$valor_var_actual_montaje = $fila['valor_var_actual'];

									$array_data['id_tarea_anterior'] = $fila['id_tarea'];
									$array_data['ot_tarea_anterior'] = $fila['id_orden_trabajo'];	

									$array_data['empleado_tarea_anterior'] = $fila['empleado'];
								}

								$ind++;
							}
						}

						// Se inicializan las variables 
						$variable_control_parte_diasOp_desmontaje = null;
						$variable_control_parte_diasOp_montaje = null;
						$duracion_parte_diasOp = null;
						$variable_acumulado_diasOp = null;

						$variable_control_parte_hrs_desmontaje = null;
						$variable_control_parte_hrs_montaje = null;
						$duracion_parte_hrs = null;
						$variable_acumulado_hrs = null;

						$variable_control_parte_kms_desmontaje = null;
						$variable_control_parte_kms_montaje = null;
						$duracion_parte_kms = null;
						$variable_acumulado_kms = null;

						$variable_control_parte_dias_desmontaje = null;
						$variable_control_parte_dias_montaje = null;
						$variable_acumulado_dias = null;

						// cargar data valores y duracion de la parte tomando encuenta la variable de control de la tarea 
						switch($id_variable_control){
							case 1:
								$variable_control_parte_diasOp_desmontaje = $valor_var_actual_desmontaje;
								$variable_control_parte_diasOp_montaje = $valor_var_actual_montaje;
								$duracion_parte_diasOp = $duracion_parte;
								$variable_acumulado_diasOp = $valor_var_actual_desmontaje;
								break;
							case 2:
								$variable_control_parte_hrs_desmontaje = $valor_var_actual_desmontaje;
								$variable_control_parte_hrs_montaje = $valor_var_actual_montaje;
								$duracion_parte_hrs = $duracion_parte;
								$variable_acumulado_hrs = $valor_var_actual_desmontaje;
								break;
							case 3:
								$variable_control_parte_kms_desmontaje = $valor_var_actual_desmontaje;
								$variable_control_parte_kms_montaje = $valor_var_actual_montaje;
								$duracion_parte_kms = $duracion_parte;
								$variable_acumulado_kms = $valor_var_actual_desmontaje;
								break;
							case 14:
								$variable_control_parte_dias_desmontaje = $valor_var_actual_desmontaje;
								$variable_control_parte_dias_montaje = $valor_var_actual_montaje;
								$variable_acumulado_dias = $valor_var_actual_desmontaje;
								break;
						}

						$array_data['variable_control_montaje_dias_operados'] = isset($variable_control_parte_diasOp_montaje)?$variable_control_parte_diasOp_montaje:0;
						$array_data['variable_control_desmontaje_dias_operados'] = isset($variable_control_parte_diasOp_desmontaje)?$variable_control_parte_diasOp_desmontaje:0;
						$array_data['duracion_dias_operados_admon'] = isset($duracion_parte_diasOp)?$duracion_parte_diasOp:0;
						$array_data['variable_control_montaje_dias_transcurridos'] = isset($variable_control_parte_dias_montaje)?$variable_control_parte_dias_montaje:0;
						$array_data['variable_control_desmontaje_dias_transcurridos'] = isset($variable_control_parte_dias_desmontaje)?$variable_control_parte_dias_desmontaje:0;
						$array_data['duracion_dias_transcurridos'] = $array_data['variable_control_desmontaje_dias_transcurridos'] - $array_data['variable_control_montaje_dias_transcurridos'];
						$array_data['variable_control_montaje_kms'] = isset($variable_control_parte_kms_montaje)?$variable_control_parte_kms_montaje:0;
						$array_data['variable_control_desmontaje_kms'] = isset($variable_control_parte_kms_desmontaje)?$variable_control_parte_kms_desmontaje:0;
						$array_data['duracion_kms_admon'] = isset($duracion_parte_kms)?$duracion_parte_kms:0;
						$array_data['variable_control_montaje_hrs'] = isset($variable_control_parte_hrs_montaje)?$variable_control_parte_hrs_montaje:0;
						$array_data['variable_control_desmontaje_hrs'] = isset($variable_control_parte_hrs_desmontaje)?$variable_control_parte_hrs_desmontaje:0;
						$array_data['duracion_hrs_admon'] = isset($duracion_parte_hrs)?$duracion_parte_hrs:0;

						$sql = "SELECT id_pnc_tarea FROM pnc_tarea WHERE id_tarea = ".$array_data['id_tarea_solicitada']." AND activate = 1";
						$pnc_tarea = $this->db->fetch_array($this->db->consulta($sql));
						if($pnc_tarea){
							$pnc_tarea = $pnc_tarea['id_pnc_tarea'];
						}
						// echo "pnc_tarea $sql = ".$pnc_tarea;die;

						$array_data['numero_pnc'] = $pnc_tarea;
						$array_data['id_registro_acci_inc'] = 0;

						$values.= "(
							".($array_data['id_solicitud_trabajo']?$array_data['id_solicitud_trabajo']:'null')."											  	-- id_solicitud_trabajo_admon
							, ".($array_data['Solicitud_infomante']?$array_data['Solicitud_infomante']:'null')."											  	-- Solicitud_infomante
							, '".$array_data['codigo_activo']."'											  												  	-- codigo_activo_admon
							, '".$array_data['clase_activo']."'																								  	-- clase_activo_admon
							, '".$array_data['referencia_inteligente_admon']."'																				  	-- referencia_inteligente_admon
							, '".($array_data['nombre_parte_admon']?str_replace("'", "", $array_data['nombre_parte_admon']):null)."'							-- nombre_parte_admon											-- nombre_parte_admon
							, ".($array_data['cantidad_planeacion']?$array_data['cantidad_planeacion']:'null')."											  	-- cantidad_parte_planeacion_admon
							, ".($array_data['cantidad_caracterizada']?$array_data['cantidad_caracterizada']:'null')."										  	-- cantidad_parte_caracterizada_admon
							, ".($array_data['numero_salida_almacen_siesa']?$array_data['numero_salida_almacen_siesa']:'null')."							  	-- numero_salida_almacen_siesa
							, ".($array_data['cantidad_partes_programacion']?$array_data['cantidad_partes_programacion']:'null')."								-- cantidad_partes_programacion_admon
							, ".($array_data['cantidad_partes_ejecucion']?$array_data['cantidad_partes_ejecucion']:'null')."									-- cantidad_partes_ejecucion_admon
							, ".($array_data['cantidad_partes_salida_almacen_siesa']?$array_data['cantidad_partes_salida_almacen_siesa']:'null')."				-- cantidad_partes_salida_almacen_siesa
							, '".$array_data['rot_admon']."'																									-- rot_admon
							, '".$array_data['rot_siesa']."'																									-- rot_siesa
							, '".str_replace("'", "", $array_data['nombre_tarea'])."'																			-- nombre_tarea_admon
							, '".$array_data['nivel_tecnico']."'																								-- nivel_tecnico_admon
							, '".($array_data['cargo']?str_replace("'", "", $array_data['cargo']):null)."'														-- cargo_admon
							, '".($array_data['oficio']?str_replace("'", "", $array_data['oficio']):null)."'													-- oficio_admon
							, ".($array_data['fecha_generacion_programa_mtto']?("'".$array_data['fecha_generacion_programa_mtto']."'"):'null')."				-- fecha_generacion_programa_mtto_admon
							, ".($array_data['ano_generacion_programa_mtto']?$array_data['ano_generacion_programa_mtto']:'null')."								-- ano_generacion_programa_mtto
							, ".($array_data['mes_generacion_programa_mtto']?$array_data['mes_generacion_programa_mtto']:'null')."								-- mes_generacion_programa_mtto
							, ".($array_data['semana_generacion_programa_mtto']?$array_data['semana_generacion_programa_mtto']:'null')."						-- semana_generacion_programa_mtto
							, ".($array_data['dia_generacion_programa_mtto']?$array_data['dia_generacion_programa_mtto']:'null')."								-- dia_generacion_programa_mtto
							, '".$array_data['nombre_dia_generacion_programa_mtto']."'																			-- nombre_dia_generacion_programa_mtto
							, '".$array_data['fecha_inicio']."'																									-- fecha_inicio_admon
							, '".$array_data['ano_inicio']."'																									-- ano_inicio
							, '".$array_data['mes_inicio']."'																									-- mes_inicio
							, '".$array_data['semana_inicio']."'																								-- semana_inicio
							, '".$array_data['dia_inicio']."'																									-- dia_inicio
							, '".$array_data['nombre_dia_inicio']."'																							-- nombre_dia_inicio
							, '".$array_data['fecha_fin']."'																									-- fecha_fin_admon
							, '".$array_data['ano_fin']."'																										-- ano_fin
							, '".$array_data['mes_fin']."'																										-- mes_fin
							, '".$array_data['semana_fin']."'																									-- semana_fin
							, '".$array_data['dia_fin']."'																										-- dia_fin
							, '".($array_data['modo_deteccion']?str_replace("'", "", $array_data['modo_deteccion']):null)."'									-- modo_deteccion_admon
							, '".($array_data['ruta']?str_replace("'", "", $array_data['ruta']):null)."'														-- ruta_admon
							, '".str_replace("'", "", $array_data['prioridad'])."'																				-- prioridad_admon
							, '".str_replace("'", "", $array_data['subproceso'])."'																				-- subproceso_admon
							, '".str_replace("'", "", $array_data['zona_maquina'])."'																			-- zona_maquina_admon
							, '".($array_data['causa_inmediata']?str_replace("'", "", $array_data['causa_inmediata']):null)."'									-- causa_inmediata_admon
							, '".str_replace("'", "", $array_data['causa_basica'])."'																			-- causa_basica_admon
							, '".str_replace("'", "", $array_data['sintoma'])."'																				-- sintoma_admon
							, '".($array_data['responsable_admon']?str_replace("'", "", $array_data['responsable_admon']):null)."'								-- responsable_admon
							, ".($array_data['identificacion_empleado_admon']?$array_data['identificacion_empleado_admon']:'null')."							-- identificacion_empleado_admon
							, '".($array_data['empleado_admon']?str_replace("'", "", $array_data['empleado_admon']):null)."'									-- empleado_admon
							, '".$array_data['usuario_creador_admon']."'																						-- usuario_creador_admon
							, '".$array_data['persona_reporta_novedad']."'																						-- persona_reporta_novedad_admon
							, '".$array_data['tiempo_caracterizacion_formato_hora']."'																			-- tiempo_caracterizacion_formato_hora_admon
							, '".$array_data['tiempo_caracterizacion_horas']."'																					-- tiempo_caracterizacion_horas_admon
							, ".($array_data['tiempo_solicitud_en_horas']?$array_data['tiempo_solicitud_en_horas']:'null')."									-- tiempo_solicitud_en_horas_admon
							, ".($array_data['tiempo_planeacion_en_horas']?$array_data['tiempo_planeacion_en_horas']:'null')."									-- tiempo_planeacion_en_horas_admon
							, ".($array_data['tiempo_programacion_en_horas']?$array_data['tiempo_programacion_en_horas']:'null')."								-- tiempo_programacion_en_horas_admon
							, ".($array_data['tiempo_ejecucion_en_horas']?$array_data['tiempo_ejecucion_en_horas']:'null')."									-- tiempo_ejecucion_en_horas_admon
							, ".($array_data['tiempo_cierre_en_horas']?$array_data['tiempo_cierre_en_horas']:'null')."											-- tiempo_cierre_en_horas_admon
							, ".($array_data['tiempo_desplazamiento_horas']?$array_data['tiempo_desplazamiento_horas']:'null')."								-- tiempo_desplazamiento_horas_admon
							, ".($array_data['tiempo_total_tarea_horas']?$array_data['tiempo_total_tarea_horas']:'null')."										-- tiempo_total_tarea_horas_admon
							, "."'".($array_data['observacion_tarea']?str_replace("'", "", $array_data['observacion_tarea']):null)."'"."						-- observacion_tarea_admon
							, '".$array_data['id_tarea_generada']."'																							-- id_tarea_generada_admon
							, '".str_replace("'", "", $array_data['estado_tarea'])."'																			-- estado_tarea_admon
							, '".$array_data['variable_frecuencia']."'																							-- variable_frecuencia
							, ".($array_data['frecuencia_tarea']?$array_data['frecuencia_tarea']:'null')."														-- frecuencia_tarea_admon
							, '".$array_data['agrupacion_tarea']."'																								-- agrupacion_tarea_admon
							, '".$array_data['tipo_politica']."'																								-- tipo_politica_admon
							, '".str_replace("'", "", $array_data['politica'])."'																				-- politica_admon
							, '".($array_data['variable_control_generacion_programa_mtto']?$array_data['variable_control_generacion_programa_mtto']:'null')."'	-- variable_control_generacion_programa_mtto_admon
							, ".($array_data['valor_variable_generacion_programa_mtto']?$array_data['valor_variable_generacion_programa_mtto']:'null')."		-- valor_variable_generacion_programa_mtto_admon
							, ".($array_data['valor_variable_cierre_ot']?$array_data['valor_variable_cierre_ot']:'null')."										-- valor_variable_cierre_ot_admon
							, ".($array_data['numero_novedad']?$array_data['numero_novedad']:'null')."															-- numero_novedad_admon
							, '".($array_data['descripcion_novedad']?str_replace("'", "", $array_data['descripcion_novedad']):null)."'							-- descripcion_novedad_admon
							, '".($array_data['motivo_devolucion_a_nube']?str_replace("'", "", $array_data['motivo_devolucion_a_nube']):null)."'				-- motivo_devolucion_a_nube_admon
							, ".($array_data['duracion_segun_variable_de_tarea']?$array_data['duracion_segun_variable_de_tarea']:'null')."						-- duracion_segun_variable_de_tarea_admon
							, ".($array_data['porcentaje_duracion']?$array_data['porcentaje_duracion']:'null')."												-- porcentaje_duracion_admon
							, '".($array_data['posible_responsable_dano']?str_replace("'", "", $array_data['posible_responsable_dano']):null)."'				-- posible_responsable_dano_admon
							".$cadena_niveles_taxonomia."                                                                                                       -- taxonomia
							, '".$array_data['id_tarea_solicitada']."'																							-- id_tarea_solicitada_admon
							, ".($array_data['id_tarea_arbol']?$array_data['id_tarea_arbol']:'null')."															-- id_tarea_arbol_admon
							, '".$array_data['id_estado_tarea']."'																								-- id_estado_tarea_admon
							, '".$array_data['estado_tarea_teorica']."'																							-- estado_tarea_teorica_admon
							, '".($array_data['fecha_solicitud_novedad']?$array_data['fecha_solicitud_novedad']:'0000-00-00 00:00:00')."'						-- fecha_solicitud_novedad_admon
							, '".str_replace("'", "", $array_data['usuario_ultima_edicion_admon'])."'															-- usuario_ultima_edicion_admon
							, '".$array_data['fecha_ultima_edicion_admon']."'																					-- fecha_ultima_edicion_admon
							, ".($array_data['prioridad_ponderacion']?$array_data['prioridad_ponderacion']:'null')."											-- prioridad_ponderacion_admon
							, ".($array_data['estado_ponderacion']?$array_data['estado_ponderacion']:'null')."													-- estado_ponderacion_admon
							, ".($array_data['variable_ctrl_ponderacion']?$array_data['variable_ctrl_ponderacion']:'null')."									-- variable_ctrl_ponderacion_admon
							, ".($array_data['modo_deteccion_ponderacion']?$array_data['modo_deteccion_ponderacion']:'null')."									-- modo_deteccion_ponderacion_admon
							, ".($array_data['subproceso_ponderacion']?$array_data['subproceso_ponderacion']:'null')."											-- subproceso_ponderacion_admon
							, ".($array_data['frecuencia_ponderacion']?$array_data['frecuencia_ponderacion']:'null')."											-- frecuencia_ponderacion_admon
							, ".($array_data['tipo_politica_ponderacion']?$array_data['tipo_politica_ponderacion']:'null')."									-- tipo_politica_ponderacion_admon
							, ".($array_data['clase_activo_ponderacion']?$array_data['clase_activo_ponderacion']:'null')."										-- clase_activo_ponderacion
							, '".str_replace("'", "", $array_data['accion'])."'																					-- accion_admon
							, '".$array_data['id_tarea_caracterizada']."'																						-- id_tarea_caracterizada_admon
							, '".$array_data['costo_salida_partes_siesa_con_iva']."'																			-- costo_salida_partes_siesa_con_iva
							, '".($array_data['variable_control_montaje_dias_operados'])."'																		-- variable_control_montaje_dias_operados_admon
							, '".($array_data['variable_control_desmontaje_dias_operados'])."'																	-- variable_control_desmontaje_dias_operados_admon
							, '".($array_data['duracion_dias_operados_admon'])."'																				-- duracion_dias_operados_admon
							, '".($array_data['variable_control_montaje_dias_transcurridos'])."'																-- variable_control_montaje_dias_transcurridos_admon
							, '".($array_data['variable_control_desmontaje_dias_transcurridos'])."'																-- variable_control_desmontaje_dias_transcurridos_admon
							, '".($array_data['duracion_dias_transcurridos'])."'																				-- duracion_dias_transcurridos_admon
							, '".($array_data['variable_control_montaje_kms'])."'																				-- variable_control_montaje_kms_admon
							, '".($array_data['variable_control_desmontaje_kms'])."'																			-- variable_control_desmontaje_kms_admon
							, '".($array_data['duracion_kms_admon'])."'																							-- duracion_kms_admon
							, '".($array_data['variable_control_montaje_hrs'])."'																				-- variable_control_montaje_hrs_admon
							, '".($array_data['variable_control_desmontaje_hrs'])."'																			-- variable_control_desmontaje_hrs_admon
							, '".($array_data['duracion_hrs_admon'])."'																							-- duracion_hrs_admon
							, '".$array_data['extension_admon']."'																								-- extension_admon
							, '".$array_data['descripcion_extension_admon']."'																					-- descripcion_extension_admon
							, ".($array_data['id_tarea_anterior']?$array_data['id_tarea_anterior']:'null')."													-- id_consecutivo_tarea_ejecucion_anterior_admon
							, ".($array_data['ot_tarea_anterior']?$array_data['ot_tarea_anterior']:'null')."													-- ot_tarea_ejecucion_anterior_admon
							, '".($array_data['empleado_tarea_anterior']?str_replace("'", "", $array_data['empleado_tarea_anterior']):null)."'					-- empleado_tarea_ejecucion_anterior_admon
							, ".($array_data['numero_pnc']?$array_data['numero_pnc']:'null')."																	-- numero_pnc
							, ".($array_data['id_registro_acci_inc']?$array_data['id_registro_acci_inc']:'null')."												-- id_registro_accidente_incidente
							, '".$fecha_creacion_registro."'																									-- fecha_creacion_registro
						),";
					}

					if($values){
						$values = trim($values, ',').';';

						$insert_tabla_db = "
							INSERT INTO temp_consolidado_tareas_solicitadas_activos(	
								id_solicitud_trabajo_admon
								, Solicitud_infomante
								, codigo_activo_admon
								, clase_activo_admon
								, referencia_inteligente_admon
								, nombre_parte_admon
								, cantidad_parte_planeacion_admon
								, cantidad_parte_caracterizada_admon
								, numero_salida_almacen_siesa
								, cantidad_partes_programacion_admon
								, cantidad_partes_ejecucion_admon
								, cantidad_partes_salida_almacen_siesa
								, rot_admon
								, rot_siesa
								, nombre_tarea_admon
								, nivel_tecnico_admon
								, cargo_admon
								, oficio_admon
								, fecha_generacion_programa_mtto_admon
								, ano_generacion_programa_mtto
								, mes_generacion_programa_mtto
								, semana_generacion_programa_mtto
								, dia_generacion_programa_mtto
								, nombre_dia_generacion_programa_mtto
								, fecha_inicio_admon
								, ano_inicio
								, mes_inicio
								, semana_inicio
								, dia_inicio
								, nombre_dia_inicio
								, fecha_fin_admon
								, ano_fin
								, mes_fin
								, semana_fin
								, dia_fin
								, modo_deteccion_admon
								, ruta_admon
								, prioridad_admon
								, subproceso_admon 
								, zona_maquina_admon
								, causa_inmediata_admon
								, causa_basica_admon
								, sintoma_admon
								, responsable_admon
								, identificacion_empleado_admon
								, empleado_admon
								, usuario_creador_admon
								, persona_reporta_novedad_admon
								, tiempo_caracterizacion_formato_hora_admon
								, tiempo_caracterizacion_horas_admon
								, tiempo_solicitud_en_horas_admon
								, tiempo_planeacion_en_horas_admon
								, tiempo_programacion_en_horas_admon
								, tiempo_ejecucion_en_horas_admon
								, tiempo_cierre_en_horas_admon
								, tiempo_desplazamiento_horas_admon
								, tiempo_total_tarea_horas_admon
								, observacion_tarea_admon
								, id_tarea_generada_admon
								, estado_tarea_admon
								, variable_frecuencia
								, frecuencia_tarea_admon
								, agrupacion_tarea_admon
								, tipo_politica_admon
								, politica_admon
								, variable_control_generacion_programa_mtto
								, valor_variable_generacion_programa_mtto_admon
								, valor_variable_cierre_ot_admon
								, numero_novedad_admon
								, descripcion_novedad_admon
								, motivo_devolucion_a_nube_admon
								, duracion_segun_variable_de_tarea_admon
								, porcentaje_duracion_admon
								, posible_responsable_dano_admon
								$campos_insert_taxonomia
								, id_tarea_solicitada_admon
								, id_tarea_arbol_admon
								, id_estado_tarea_admon
								, estado_tarea_teorica_admon
								, fecha_solicitud_novedad_admon
								, usuario_ultima_edicion_admon
								, fecha_ultima_edicion_admon
								, prioridad_ponderacion_admon
								, estado_ponderacion_admon
								, variable_ctrl_ponderacion_admon
								, modo_deteccion_ponderacion_admon
								, subproceso_ponderacion_admon
								, frecuencia_ponderacion_admon
								, tipo_politica_ponderacion_admon
								, clase_activo_ponderacion
								, accion_admon
								, id_tarea_caracterizada_admon
								, costo_salida_partes_siesa_con_iva
								, variable_control_montaje_dias_operados_admon
								, variable_control_desmontaje_dias_operados_admon
								, duracion_dias_operados_admon
								, variable_control_montaje_dias_transcurridos_admon
								, variable_control_desmontaje_dias_transcurridos_admon
								, duracion_dias_transcurridos_admon
								, variable_control_montaje_kms_admon
								, variable_control_desmontaje_kms_admon
								, duracion_kms_admon
								, variable_control_montaje_hrs_admon
								, variable_control_desmontaje_hrs_admon
								, duracion_hrs_admon
								, extension_admon
								, descripcion_extension_admon
								, id_consecutivo_tarea_ejecucion_anterior_admon
								, ot_tarea_ejecucion_anterior_admon
								, empleado_tarea_ejecucion_anterior_admon
								, numero_pnc
								, id_registro_accidente_incidente
								, fecha_creacion_registro	
							) VALUES $values
						";
						// // echo "\n<br/><pre>".$insert_tabla_db;die;
						$this->db->consulta($insert_tabla_db);
					}

					echo "<br/> \n=============> $i a ".($i+$registrosxpg)." > $total_tareas. Tiempo: ".date('Y-m-d h:i:s'); // die;
					// if($i > $total_tareas){
						// $continuar = 'N';
					// }
					// $i=$i+$registrosxpg;
				// }
			} catch (\Exception $sp) {
				echo "\n  <pre><hr>Error Consulta informacion tareas_solicitadas_activos.";
				echo "\n <br/><pre>".$insert_tabla_db;
				echo "\n";print_r($sp);die('Error presentado');
			}

			echo "\n".date('Y-m-d h:i:s')." Fin insercion data a tabla temp_consolidado_tareas_solicitadas_activos.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error insercion data a tabla temp_consolidado_tareas_solicitadas_activos\n" . $e->getMessage() . "\n";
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