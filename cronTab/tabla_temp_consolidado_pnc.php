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
			echo date('Y-m-d H:i:s')." Inicio cron tabla_temp_consolidado_pnc";

			$select_2 = "
				SELECT DISTINCT
					pnc_tarea.id_pnc_tarea
					, estructura_arbol.taxonomia AS taxonomia_encadenada
				FROM pnc_tarea 
				LEFT JOIN parte ON parte.id_parte = pnc_tarea.id_parte
				LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol and estructura_arbol.activate=1
				WHERE pnc_tarea.activate = 1
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$numero_niveles_taxomia = 0;
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;
				// echo "<br/>=======================>".$array_data['id_pnc_tarea'];
				// echo "<br/>--> ".$array_data['taxonomia_encadenada'];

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

			$campos_taxonomia = '';$campos_insert_taxonomia = '';
			for($t=0;$t<$numero_niveles_taxomia ;$t++){
				$campos_taxonomia.=', taxonomia_'.($t+1).' varchar(1000)';
				$campos_insert_taxonomia.=', taxonomia_'.($t+1);
			}

			// echo "<br/>numero_niveles_taxomia : ".$numero_niveles_taxomia;
			// echo "<br/>campos_taxonomia : ".$campos_taxonomia;
			// echo "<br/>campos_insert_taxonomia : ".$campos_insert_taxonomia;
			// die;


			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'tabla_temp_consolidado_pnc';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			// Insertar tareas solicitadas activos
			if(!$this->db->num_rows($data_tablas)){
				// echo "<pre>data = ";print_r($data['num_rows']));

				$create_tabla_db = "
					CREATE TABLE tabla_temp_consolidado_pnc (
						id_tabla int(11) NOT NULL AUTO_INCREMENT,
						id_pnc_admon	int(11),
						fecha_pnc_admon	varchar(25),
						ano_pnc	varchar(25),
						mes_pnc	varchar(25),
						dia_pnc	varchar(25),
						referencia_inteligente_admon	varchar(50),
						nombre_parte_admon	varchar(255),
						grupo_inventario_admon	varchar(255),
						subgrupo_inventario_admon	varchar(255),
						tipo_inventario_admon	varchar(255),
						extension_admon	varchar(50),
						descripcion_extension_admon	text,
						activo_padre_admon	varchar(255),
						numero_motor_activo_padre	varchar(50),
						numero_vin_activo_padre_admon	varchar(50),
						marca_activo_padre_admon	varchar(50),
						modelo_activo_padre_admon	varchar(255),
						empleado_reporta_pnc_admon	varchar(511),
						cargo_empleado_reporta_pnc_admon	varchar(255),
						nombre_proveedor_siesa	varchar(255),
						nit_proveedor_siesa	varchar(20),
						nombre_contacto_proveedor_siesa	varchar(255),
						telefono_contacto_proveedor_siesa	varchar(255),
						tarea_mantenimiento_admon	varchar(25),
						momento_deteccion_admon	varchar(255),
						sintoma_admon	varchar(255),
						causa_inmediata_admon	varchar(255),
						causa_basica_admon	varchar(255),
						zona_maquina_admon	varchar(255),
						observacion_no_conformidad_admon	text,
						id_orden_trabajo_montaje_admon	varchar(25),
						id_tarea_montaje_admon	varchar(25),
						garantia_pactada_admon	varchar(70),
						nombre_variable_control_pnc_admon	varchar(50),
						valor_variable_control_activo_mayor_momento_pnc_admon	varchar(25),
						variable_montaje_admon	varchar(25),
						duracion_parte_segun_variable_control_admon	varchar(25),
						duracion_parte_segun_weibull_admon	varchar(25),
						duracion_esperada_admon	varchar(25),
						porcentaje_duracion_admon	double(19,2),
						dias_duracion_admon	varchar(25),
						usuario_creador_admon	varchar(511),
						fecha_creacion_admon	varchar(25),
						usuario_actualizacion_admon	varchar(511),
						fecha_actualizacion_admon	varchar(25),
						fecha_informe_garantia_proveedor_admon	varchar(25),
						fecha_orden_compra_siesa	varchar(25),
						numero_orden_compra_siesa	varchar(25),
						cantidad_enviada_garantia_admon	varchar(25),
						fecha_envio_pnc_proveedor_admon	varchar(25),
						id_empleado_envia_garantia_admon	varchar(25),
						nombre_empleado_envia_garantia_admon	varchar(511),
						usuario_creador_envio_garantia_admon	varchar(511),
						fecha_creacion_envio_garantia_admon	varchar(25),
						usuario_actualizacion_envio_garantia_admon	varchar(511),
						fecha_actualizacion_envio_garantia_admon	varchar(25),
						fecha_respuesta_garantia_proveedor_admon	varchar(25),
						respuesta_garantia_proveedor_admon	varchar(100),
						tipo_garantia_admon	varchar(255),
						motivo_aceptacion_rechazo_garantia_admon	text,
						id_empleado_tramita_pnc_proveedor_admon	varchar(25),
						nombre_empleado_tramita_pnc_admon	varchar(511),
						usuario_creador_tramita_pnc_proveedor_admon	varchar(511),
						fecha_creacion_envio_tramita_pnc_proveedor_admon	varchar(25),
						usuario_actualizacion_tramita_pnc_proveedor_admon	varchar(511),
						fecha_actualizacion_tramita_pnc_proveedor_admon	varchar(25),
						fecha_cierre_garantia_admon	varchar(25),
						id_disposicion_final_no_garantia_admon	varchar(25),
						nombre_disposicion_final_producto_sin_garantia_admon	varchar(23),
						estado_evento_admon	varchar(10),
						motivo_cierre_garantia_admon	text,
						nombre_empleado_cierre_pnc_admon	varchar(511),
						usuario_creador_cierre_pnc_admon	varchar(511),
						fecha_creacion_cierre_pnc_admon	varchar(25),
						usuario_actualizacion_cierre_admon	varchar(511),
						fecha_actualizacion_cierre_admon	varchar(25)
						$campos_taxonomia,
						fecha_creacion_registro VARCHAR(25),
						PRIMARY KEY (id_tabla)
					);
				";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);
			}else{
				$delete_rows_tabla = "DELETE FROM tabla_temp_consolidado_pnc";
				$this->db->consulta($delete_rows_tabla);
			}

			$select_2 = "
				SELECT DISTINCT
					-- PESTAÑA INFORMACION BASICA
					pnc_tarea.id_pnc_tarea
					, pnc_tarea.fecha_pnc
					, extract(year FROM pnc_tarea.fecha_pnc) AS ano_pnc
					, extract(month FROM pnc_tarea.fecha_pnc) AS mes_pnc
					, extract(day FROM pnc_tarea.fecha_pnc) AS dia_pnc
					, parte.referencia_inteligente
					, TRIM(parte.nombre) AS nombre_parte
					, TRIM(grupo.nombre) AS grupo_inventario
					, TRIM(subgrupo.nombre) AS subgrupo_inventario
					, TRIM(tipo_inventario.nombre) AS tipo_inventario
					, CASE 
						  WHEN pnc_tarea.id_tarea THEN partmarc.referencia_alterna
						  ELSE parte_marca.referencia_alterna
						END AS extension
					, CASE 
						  WHEN pnc_tarea.id_tarea THEN partmarc.descripcion_extension
						  ELSE parte_marca.descripcion_extension
						END AS descripcion_extension
					, TRIM(activo.nombre) AS activo_padre
					, activo.numero_serial_motor AS numero_motor_activo_padre
					, activo.numero_serial_motor AS numero_vin_activo_padre
					, marca.nombre AS marca_activo_padre
					, modelo.nombre AS modelo_activo_padre
					, CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido)) AS empleado_reporta_pnc
					, TRIM(cargo.nombre) AS cargo
					, TRIM(proveedor.descripcion) AS proveedor
					, TRIM(proveedor.id_tributaria) AS nit_proveedor
					, contacto_proveedor.nombre
					, contacto_proveedor.telefono
					, pnc_tarea.id_tarea AS tarea_mantenimiento
					, TRIM(momento_deteccion.nombre) AS momento_deteccion
					, TRIM(sintoma.nombre) AS sintoma
					, TRIM(causa_inmediata.nombre) AS causa_inmediata    
					, TRIM(causa_basica.nombre) AS causa_basica  
					, TRIM(zona_maquina.nombre) AS zona_maquina
					, pnc_tarea.observacion_no_conformidad
					, pnc_tarea.id_orden_trabajo_montaje
					, pnc_tarea.id_tarea_montaje
					, CASE 
						  WHEN pnc_tarea.id_tarea THEN CONCAT(partmarc.valor_garantia,' ',TRIM(idmedgar.nombre))
						  ELSE CONCAT(parte_marca.valor_garantia,' ',TRIM(sistema_medida.nombre))
						END AS garantia_pactada
					, TRIM(nomvarpartpnc.nombre) AS nombre_variable_control_parte_pnc
					, tarea.valor_var_actual AS variable_control_activo_mayor_momento_pnc
					, tareamontaje.valor_var_actual AS variable_control_montaje
					, tarea.duracion_parte AS duracion_parte_segun_variable_control
					, frecuencia.valor AS duracion_parte_segun_weibull
					, fretaresp.valor AS duracion_esperada
					, CASE 
						  WHEN fretaresp.valor >0 THEN round((tarea.duracion_parte/fretaresp.valor)*100,2)
						  ELSE 0
						END AS porcentaje_duracion
					, TIMESTAMPDIFF(DAY, CAST(tareamontaje.fecha_fin AS date), CAST(tarea.fecha_fin AS date)) AS dias_duracion
					, CONCAT(TRIM(empleadocreacionpnc.nombre),' ',TRIM(empleadocreacionpnc.apellido)) AS usuario_creador
					, pnc_tarea.fecha_creacion
					, CONCAT(TRIM(empleadoactpnc.nombre),' ',TRIM(empleadoactpnc.apellido)) AS usuario_actualizacion
					, pnc_tarea.fecha_actualizacion
					-- PESTAÑA ENVIO GARANTIA
					, envio_garantia_pnc.fecha_informe_garantia_proveedor
					, envio_garantia_pnc.fecha_orden_compra
					, envio_garantia_pnc.numero_orden_compra
					, envio_garantia_pnc.cantidad_enviada_garantia
					, envio_garantia_pnc.fecha_envio_pnc_proveedor
					, envio_garantia_pnc.id_empleado_envia_garantia
					, CONCAT(TRIM(empenvgar.nombre),' ',TRIM(empenvgar.apellido)) AS empleado_envia_garantia_pnc
					, CONCAT(TRIM(empleadocreacionenvia.nombre),' ',TRIM(empleadocreacionenvia.apellido)) AS usuario_creador_envio_garantia
					, envio_garantia_pnc.fecha_creacion AS fecha_creacion_envio_garantia
					, CONCAT(TRIM(empleadoactenvia.nombre),' ',TRIM(empleadoactenvia.apellido)) AS usuario_actualizacion_envio_garantia
					, envio_garantia_pnc.fecha_actualizacion AS fecha_actualizacion_envio_garantia
					-- PESTAÑA PROVEEDOR
					, proveedor_pnc.fecha_respuesta_proveedor
					, proveedor_pnc.respuesta_garantia_proveedor
					, TRIM(tipo_garantia.nombre) AS tipo_garantia
					, proveedor_pnc.motivo_aceptacion_rechazo_garantia
					, proveedor_pnc.id_empleado_tramita_pnc_proveedor
					, CONCAT(TRIM(emptrapnc.nombre),' ',TRIM(emptrapnc.apellido)) AS empleado_tramita_pnc  
					, CONCAT(TRIM(empleadotrapnc.nombre),' ',TRIM(empleadotrapnc.apellido)) AS usuario_creador_tramita_pnc_proveedor
					, proveedor_pnc.fecha_creacion AS fecha_creacion_envio_tramita_pnc_proveedor
					, CONCAT(TRIM(empleadoacttra.nombre),' ',TRIM(empleadoacttra.apellido)) AS usuario_actualizacion_tramita_pnc_proveedor  
					, proveedor_pnc.fecha_actualizacion AS fecha_actualizacion_tramita_pnc_proveedor 
					-- PESTAÑA CIERRE
					, cierre_pnc.fecha_cierre_garantia
					, cierre_pnc.id_disposicion_final_no_garantia
					, CASE 
						  WHEN cierre_pnc.id_disposicion_final_no_garantia = 1 THEN 'DESECHO'
						  WHEN cierre_pnc.id_disposicion_final_no_garantia = 2 THEN 'DEVOLUCIÓN AL PROVEEDOR'
						  WHEN cierre_pnc.id_disposicion_final_no_garantia = 3 THEN 'REUSO'
						END AS disposicion_final_producto_sin_garantia
					, CASE 
						  WHEN cierre_pnc.id_estado_evento = 1 THEN 'CERRADO'
						  WHEN cierre_pnc.id_estado_evento = 2 THEN 'EN TRÁMITE'
						END AS estado_evento
					, cierre_pnc.motivo_cierre_garantia
					, CONCAT(TRIM(empciegar.nombre),' ',TRIM(empciegar.apellido)) AS empleado_cierre
					, CONCAT(TRIM(empleadocreacioncie.nombre),' ',TRIM(empleadocreacioncie.apellido)) AS usuario_creador_cierre
					, cierre_pnc.fecha_creacion AS fecha_creacion_cierre_garantia
					, CONCAT(TRIM(empleadoactcie.nombre),' ',TRIM(empleadoactcie.apellido)) AS usuario_actualizacion_cierre   
					, cierre_pnc.fecha_actualizacion AS fecha_actualizacion_cierre
					, estructura_arbol.taxonomia AS taxonomia_encadenada
				FROM pnc_tarea 
				LEFT JOIN parte ON parte.id_parte = pnc_tarea.id_parte
				LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol and estructura_arbol.activate=1
				LEFT JOIN grupo_inventario AS subgrupo ON subgrupo.id_grupo_inventario = parte.grupo_inventario_id
				LEFT JOIN grupo_inventario AS grupo ON grupo.id_grupo_inventario = subgrupo.grupo_inventario_padre_id
				LEFT JOIN parte_marca ON parte_marca.id_parte_marca = pnc_tarea.id_parte_marca
				LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = parte_marca.unidad_medida_garantia
				LEFT JOIN tarea_parte_marca ON tarea_parte_marca.id_tarea = pnc_tarea.id_tarea AND tarea_parte_marca.activate = 1
				LEFT JOIN parte_marca AS partmarc ON partmarc.id_parte_marca = tarea_parte_marca.id_parte_marca
				LEFT JOIN sistema_medida AS idmedgar ON idmedgar.id_sistema_medida = partmarc.unidad_medida_garantia
				LEFT JOIN tipo_inventario ON tipo_inventario.id_tipo_inventario = parte.id_tipo_inventario
				LEFT JOIN tarea ON tarea.id_tarea = pnc_tarea.id_tarea
				LEFT JOIN activo ON activo.id_activo = tarea.id_activo
				LEFT JOIN marca ON marca.id_marca = activo.marca
				LEFT JOIN parte_marca AS partmarcactivo ON  partmarcactivo.id_parte_marca = activo.id_parte_marca
				LEFT JOIN modelo ON  modelo.id_modelo = partmarcactivo.id_modelo
				LEFT JOIN empleado ON empleado.id_empleado = pnc_tarea.id_empleado
				LEFT JOIN empleado_cargo ON empleado_cargo.id_empleado = pnc_tarea.id_empleado
				LEFT JOIN cargo ON cargo.id_cargo = empleado_cargo.id_cargo
				LEFT JOIN proveedor ON proveedor.id_proveedor = pnc_tarea.id_proveedor
				LEFT JOIN contacto_proveedor ON contacto_proveedor.id_proveedor = proveedor.id_proveedor AND contacto_proveedor.activate = 1
				LEFT JOIN momento_deteccion ON momento_deteccion.id_momento_deteccion = pnc_tarea.id_momento_deteccion
				LEFT JOIN sintoma ON sintoma.id_sintoma = pnc_tarea.id_sintoma
				LEFT JOIN causa_inmediata ON causa_inmediata.id_causa_inmediata = pnc_tarea.id_causa_inmediata
				LEFT JOIN causa_basica ON causa_basica.id_causa_basica = pnc_tarea.id_causa_basica
				LEFT JOIN zona_maquina ON zona_maquina.id_zona_maquina = pnc_tarea.id_zona_maquina
				LEFT JOIN tarea_politica_frecuencia ON tarea_politica_frecuencia.id_tarea_politica = tarea.id_tarea_politica AND tarea_politica_frecuencia.activate = 1
				LEFT JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
				LEFT JOIN sistema_medida AS nomvarpartpnc ON nomvarpartpnc.id_sistema_medida = frecuencia.id_sistema_medida
				LEFT JOIN tarea AS tareamontaje ON tareamontaje.id_tarea = pnc_tarea.id_tarea_montaje
				LEFT JOIN frecuencia AS fretar ON fretar.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
				LEFT JOIN frecuencia AS fretaresp ON fretaresp.id_frecuencia = tarea_politica_frecuencia.id_frecuencia_esp
				LEFT JOIN usuario_empleado AS usuario_empleado_pnc_creador ON pnc_tarea.usuario_id = usuario_empleado_pnc_creador.id
				LEFT JOIN empleado AS empleadocreacionpnc ON empleadocreacionpnc.id_empleado = usuario_empleado_pnc_creador.id_empleado
				LEFT JOIN usuario_empleado AS usuario_empleado_pnc_act ON pnc_tarea.usuario_id_actualizacion = usuario_empleado_pnc_act.id
				LEFT JOIN empleado AS empleadoactpnc ON empleadoactpnc.id_empleado = usuario_empleado_pnc_act.id_empleado
				LEFT JOIN envio_garantia_pnc ON pnc_tarea.id_pnc_tarea = envio_garantia_pnc.id_pnc_tarea AND envio_garantia_pnc.activate = 1
				LEFT JOIN empleado AS empenvgar ON empenvgar.id_empleado = envio_garantia_pnc.id_empleado_envia_garantia
				LEFT JOIN usuario_empleado AS usuario_empleado_envia_creador ON envio_garantia_pnc.usuario_id = usuario_empleado_envia_creador.id
				LEFT JOIN empleado AS empleadocreacionenvia ON empleadocreacionenvia.id_empleado = usuario_empleado_envia_creador.id_empleado
				LEFT JOIN usuario_empleado AS usuario_empleado_envia_act ON envio_garantia_pnc.usuario_id_actualizacion = usuario_empleado_envia_act.id
				LEFT JOIN empleado AS empleadoactenvia ON empleadoactenvia.id_empleado = usuario_empleado_envia_act.id_empleado
				LEFT JOIN proveedor_pnc ON proveedor_pnc.id_pnc_tarea = envio_garantia_pnc.id_pnc_tarea AND proveedor_pnc.activate = 1
				LEFT JOIN tipo_garantia ON tipo_garantia.id_tipo_garantia = proveedor_pnc.id_tipo_garantia
				LEFT JOIN empleado AS emptrapnc ON emptrapnc.id_empleado = proveedor_pnc.id_empleado_tramita_pnc_proveedor
				LEFT JOIN usuario_empleado AS usuario_empleado_envia_prov ON proveedor_pnc.usuario_id = usuario_empleado_envia_prov.id
				LEFT JOIN empleado AS empleadotrapnc ON empleadotrapnc.id_empleado = usuario_empleado_envia_prov.id_empleado
				LEFT JOIN usuario_empleado AS usuario_empleado_tra_act ON proveedor_pnc.usuario_id_actualizacion = usuario_empleado_tra_act.id
				LEFT JOIN empleado AS empleadoacttra ON empleadoacttra.id_empleado = usuario_empleado_tra_act.id_empleado
				LEFT JOIN cierre_pnc ON cierre_pnc.id_pnc_tarea = pnc_tarea.id_pnc_tarea AND cierre_pnc.activate = 1
				LEFT JOIN empleado AS empciegar ON empciegar.id_empleado = cierre_pnc.id_empleado_cierra_garantia
				LEFT JOIN usuario_empleado AS usuario_empleado_cie_creador ON cierre_pnc.usuario_id = usuario_empleado_cie_creador.id
				LEFT JOIN empleado AS empleadocreacioncie ON empleadocreacioncie.id_empleado = usuario_empleado_cie_creador.id_empleado
				LEFT JOIN usuario_empleado AS usuario_empleado_cie_act ON cierre_pnc.usuario_id_actualizacion = usuario_empleado_cie_act.id
				LEFT JOIN empleado AS empleadoactcie ON empleadoactcie.id_empleado = usuario_empleado_cie_act.id_empleado
				WHERE pnc_tarea.activate = 1
-- AND pnc_tarea.id_pnc_tarea = 8441
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$i = 1;
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;

				$array_data['grupo_inventario'] = $array_data['grupo_inventario']?$array_data['grupo_inventario']:'';
				$array_data['subgrupo_inventario'] = $array_data['subgrupo_inventario']?$array_data['subgrupo_inventario']:'';
				$array_data['tipo_inventario'] = $array_data['tipo_inventario']?$array_data['tipo_inventario']:'';
				$array_data['extension'] = $array_data['extension']?$array_data['extension']:'';
				$array_data['descripcion_extension'] = $array_data['descripcion_extension']?$array_data['descripcion_extension']:'';
				$array_data['activo_padre'] = $array_data['activo_padre']?$array_data['activo_padre']:'';
				$array_data['numero_motor_activo_padre'] = $array_data['numero_motor_activo_padre']?$array_data['numero_motor_activo_padre']:'';
				$array_data['marca_activo_padre'] = $array_data['marca_activo_padre']?$array_data['marca_activo_padre']:'';
				$array_data['modelo_activo_padre'] = $array_data['modelo_activo_padre']?$array_data['modelo_activo_padre']:'';
				$array_data['empleado_reporta_pnc'] = $array_data['empleado_reporta_pnc']?$array_data['empleado_reporta_pnc']:'';
				$array_data['cargo'] = $array_data['cargo']?$array_data['cargo']:'';
				$array_data['proveedor'] = $array_data['proveedor']?$array_data['proveedor']:'';
				$array_data['nombre'] = $array_data['nombre']?$array_data['nombre']:'';
				$array_data['tarea_mantenimiento'] = $array_data['tarea_mantenimiento']?$array_data['tarea_mantenimiento']:'';
				$array_data['momento_deteccion'] = $array_data['momento_deteccion']?$array_data['momento_deteccion']:'';
				$array_data['sintoma'] = $array_data['sintoma']?$array_data['sintoma']:'';
				$array_data['causa_inmediata'] = $array_data['causa_inmediata']?$array_data['causa_inmediata']:'';
				$array_data['causa_basica'] = $array_data['causa_basica']?$array_data['causa_basica']:'';
				$array_data['zona_maquina'] = $array_data['zona_maquina']?$array_data['zona_maquina']:'';
				$array_data['observacion_no_conformidad'] = $array_data['observacion_no_conformidad']?$array_data['observacion_no_conformidad']:'';
				$array_data['garantia_pactada'] = $array_data['garantia_pactada']?$array_data['garantia_pactada']:'';
				$array_data['nombre_variable_control_parte_pnc'] = $array_data['nombre_variable_control_parte_pnc']?$array_data['nombre_variable_control_parte_pnc']:'';
				$array_data['usuario_creador'] = $array_data['usuario_creador']?$array_data['usuario_creador']:'';
				$array_data['usuario_actualizacion'] = $array_data['usuario_actualizacion']?$array_data['usuario_actualizacion']:'';
				$array_data['empleado_envia_garantia_pnc'] = $array_data['empleado_envia_garantia_pnc']?$array_data['empleado_envia_garantia_pnc']:'';
				$array_data['usuario_creador_envio_garantia'] = $array_data['usuario_creador_envio_garantia']?$array_data['usuario_creador_envio_garantia']:'';
				$array_data['usuario_actualizacion_envio_garantia'] = $array_data['usuario_actualizacion_envio_garantia']?$array_data['usuario_actualizacion_envio_garantia']:'';
				$array_data['respuesta_garantia_proveedor'] = $array_data['respuesta_garantia_proveedor']?$array_data['respuesta_garantia_proveedor']:'';
				$array_data['tipo_garantia'] = $array_data['tipo_garantia']?$array_data['tipo_garantia']:'';
				$array_data['motivo_aceptacion_rechazo_garantia'] = $array_data['motivo_aceptacion_rechazo_garantia']?$array_data['motivo_aceptacion_rechazo_garantia']:'';
				$array_data['empleado_tramita_pnc'] = $array_data['empleado_tramita_pnc']?$array_data['empleado_tramita_pnc']:'';
				$array_data['usuario_creador_tramita_pnc_proveedor'] = $array_data['usuario_creador_tramita_pnc_proveedor']?$array_data['usuario_creador_tramita_pnc_proveedor']:'';
				$array_data['usuario_actualizacion_tramita_pnc_proveedor'] = $array_data['usuario_actualizacion_tramita_pnc_proveedor']?$array_data['usuario_actualizacion_tramita_pnc_proveedor']:'';
				$array_data['disposicion_final_producto_sin_garantia'] = $array_data['disposicion_final_producto_sin_garantia']?$array_data['disposicion_final_producto_sin_garantia']:'';
				$array_data['estado_evento'] = $array_data['estado_evento']?$array_data['estado_evento']:'';
				$array_data['motivo_cierre_garantia'] = $array_data['motivo_cierre_garantia']?$array_data['motivo_cierre_garantia']:'';
				$array_data['empleado_cierre'] = $array_data['empleado_cierre']?$array_data['empleado_cierre']:'';
				$array_data['usuario_creador_cierre'] = $array_data['usuario_creador_cierre']?$array_data['usuario_creador_cierre']:'';
				$array_data['usuario_actualizacion_cierre'] = $array_data['usuario_actualizacion_cierre']?$array_data['usuario_actualizacion_cierre']:'';
				$array_data['taxonomia_encadenada'] = $array_data['taxonomia_encadenada']?$array_data['taxonomia_encadenada']:'';

				if($this->params['tipo_letra'] == 'uppercase'){
					$array_data['referencia_inteligente']					   = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['referencia_inteligente']))));
					$array_data['nombre_parte']                                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['nombre_parte']))));
					$array_data['grupo_inventario']                            = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['grupo_inventario']))));
					$array_data['subgrupo_inventario']                         = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['subgrupo_inventario']))));
					$array_data['tipo_inventario']                             = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['tipo_inventario']))));
					$array_data['extension']                                   = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['extension']))));
					$array_data['descripcion_extension']                       = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['descripcion_extension']))));
					$array_data['activo_padre']                                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['activo_padre']))));
					$array_data['numero_motor_activo_padre']                   = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['numero_motor_activo_padre']))));
					$array_data['marca_activo_padre']                          = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['marca_activo_padre']))));
					$array_data['modelo_activo_padre']                         = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['modelo_activo_padre']))));
					$array_data['empleado_reporta_pnc']                        = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['empleado_reporta_pnc']))));
					$array_data['cargo']                                       = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['cargo']))));
					$array_data['proveedor']                                   = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['proveedor']))));
					$array_data['nombre']                                      = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['nombre']))));
					$array_data['tarea_mantenimiento']                         = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['tarea_mantenimiento']))));
					$array_data['momento_deteccion']                           = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['momento_deteccion']))));
					$array_data['sintoma']                                     = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['sintoma']))));
					$array_data['causa_inmediata']                             = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['causa_inmediata']))));
					$array_data['causa_basica']                                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['causa_basica']))));
					$array_data['zona_maquina']                                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['zona_maquina']))));
					$array_data['observacion_no_conformidad']                  = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['observacion_no_conformidad']))));
					$array_data['garantia_pactada']                            = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['garantia_pactada']))));
					$array_data['nombre_variable_control_parte_pnc']           = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['nombre_variable_control_parte_pnc']))));
					$array_data['usuario_creador']                             = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_creador']))));
					$array_data['usuario_actualizacion']                       = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_actualizacion']))));
					$array_data['empleado_envia_garantia_pnc']                 = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['empleado_envia_garantia_pnc']))));
					$array_data['usuario_creador_envio_garantia']              = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_creador_envio_garantia']))));
					$array_data['usuario_actualizacion_envio_garantia']        = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_actualizacion_envio_garantia']))));
					$array_data['respuesta_garantia_proveedor']                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['respuesta_garantia_proveedor']))));
					$array_data['tipo_garantia']                               = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['tipo_garantia']))));
					$array_data['motivo_aceptacion_rechazo_garantia']          = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['motivo_aceptacion_rechazo_garantia']))));
					$array_data['empleado_tramita_pnc']                        = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['empleado_tramita_pnc']))));
					$array_data['usuario_creador_tramita_pnc_proveedor']       = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_creador_tramita_pnc_proveedor']))));
					$array_data['usuario_actualizacion_tramita_pnc_proveedor'] = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_actualizacion_tramita_pnc_proveedor']))));
					$array_data['disposicion_final_producto_sin_garantia']     = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['disposicion_final_producto_sin_garantia']))));
					$array_data['estado_evento']                               = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['estado_evento']))));
					$array_data['motivo_cierre_garantia']                      = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['motivo_cierre_garantia']))));
					$array_data['empleado_cierre']                             = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['empleado_cierre']))));
					$array_data['usuario_creador_cierre']                      = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_creador_cierre']))));
					$array_data['usuario_actualizacion_cierre']                = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['usuario_actualizacion_cierre']))));
					$array_data['taxonomia_encadenada']                		   = trim(str_replace("'", "", utf8_decode(mb_strtoupper($array_data['taxonomia_encadenada']))));
				}
				if($this->params['tipo_letra'] == 'lowercase'){
					$array_data['referencia_inteligente']					   = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['referencia_inteligente']))));
					$array_data['nombre_parte']                                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['nombre_parte']))));
					$array_data['grupo_inventario']                            = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['grupo_inventario']))));
					$array_data['subgrupo_inventario']                         = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['subgrupo_inventario']))));
					$array_data['tipo_inventario']                             = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['tipo_inventario']))));
					$array_data['extension']                                   = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['extension']))));
					$array_data['descripcion_extension']                       = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['descripcion_extension']))));
					$array_data['activo_padre']                                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['activo_padre']))));
					$array_data['numero_motor_activo_padre']                   = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['numero_motor_activo_padre']))));
					$array_data['marca_activo_padre']                          = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['marca_activo_padre']))));
					$array_data['modelo_activo_padre']                         = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['modelo_activo_padre']))));
					$array_data['empleado_reporta_pnc']                        = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['empleado_reporta_pnc']))));
					$array_data['cargo']                                       = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['cargo']))));
					$array_data['proveedor']                                   = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['proveedor']))));
					$array_data['nombre']                                      = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['nombre']))));
					$array_data['tarea_mantenimiento']                         = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['tarea_mantenimiento']))));
					$array_data['momento_deteccion']                           = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['momento_deteccion']))));
					$array_data['sintoma']                                     = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['sintoma']))));
					$array_data['causa_inmediata']                             = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['causa_inmediata']))));
					$array_data['causa_basica']                                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['causa_basica']))));
					$array_data['zona_maquina']                                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['zona_maquina']))));
					$array_data['observacion_no_conformidad']                  = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['observacion_no_conformidad']))));
					$array_data['garantia_pactada']                            = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['garantia_pactada']))));
					$array_data['nombre_variable_control_parte_pnc']           = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['nombre_variable_control_parte_pnc']))));
					$array_data['usuario_creador']                             = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_creador']))));
					$array_data['usuario_actualizacion']                       = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_actualizacion']))));
					$array_data['empleado_envia_garantia_pnc']                 = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['empleado_envia_garantia_pnc']))));
					$array_data['usuario_creador_envio_garantia']              = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_creador_envio_garantia']))));
					$array_data['usuario_actualizacion_envio_garantia']        = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_actualizacion_envio_garantia']))));
					$array_data['respuesta_garantia_proveedor']                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['respuesta_garantia_proveedor']))));
					$array_data['tipo_garantia']                               = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['tipo_garantia']))));
					$array_data['motivo_aceptacion_rechazo_garantia']          = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['motivo_aceptacion_rechazo_garantia']))));
					$array_data['empleado_tramita_pnc']                        = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['empleado_tramita_pnc']))));
					$array_data['usuario_creador_tramita_pnc_proveedor']       = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_creador_tramita_pnc_proveedor']))));
					$array_data['usuario_actualizacion_tramita_pnc_proveedor'] = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_actualizacion_tramita_pnc_proveedor']))));
					$array_data['disposicion_final_producto_sin_garantia']     = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['disposicion_final_producto_sin_garantia']))));
					$array_data['estado_evento']                               = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['estado_evento']))));
					$array_data['motivo_cierre_garantia']                      = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['motivo_cierre_garantia']))));
					$array_data['empleado_cierre']                             = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['empleado_cierre']))));
					$array_data['usuario_creador_cierre']                      = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_creador_cierre']))));
					$array_data['usuario_actualizacion_cierre']                = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['usuario_actualizacion_cierre']))));
					$array_data['taxonomia_encadenada']                		   = trim(str_replace("'", "", utf8_decode(mb_strtolower($array_data['taxonomia_encadenada']))));	
				}
				if($this->params['tipo_letra'] == 'capitalize'){
					$array_data['referencia_inteligente']					   = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['referencia_inteligente']))));
					$array_data['nombre_parte']                                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['nombre_parte']))));
					$array_data['grupo_inventario']                            = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['grupo_inventario']))));
					$array_data['subgrupo_inventario']                         = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['subgrupo_inventario']))));
					$array_data['tipo_inventario']                             = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['tipo_inventario']))));
					$array_data['extension']                                   = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['extension']))));
					$array_data['descripcion_extension']                       = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['descripcion_extension']))));
					$array_data['activo_padre']                                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['activo_padre']))));
					$array_data['numero_motor_activo_padre']                   = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['numero_motor_activo_padre']))));
					$array_data['marca_activo_padre']                          = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['marca_activo_padre']))));
					$array_data['modelo_activo_padre']                         = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['modelo_activo_padre']))));
					$array_data['empleado_reporta_pnc']                        = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['empleado_reporta_pnc']))));
					$array_data['cargo']                                       = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['cargo']))));
					$array_data['proveedor']                                   = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['proveedor']))));
					$array_data['nombre']                                      = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['nombre']))));
					$array_data['tarea_mantenimiento']                         = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['tarea_mantenimiento']))));
					$array_data['momento_deteccion']                           = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['momento_deteccion']))));
					$array_data['sintoma']                                     = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['sintoma']))));
					$array_data['causa_inmediata']                             = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['causa_inmediata']))));
					$array_data['causa_basica']                                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['causa_basica']))));
					$array_data['zona_maquina']                                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['zona_maquina']))));
					$array_data['observacion_no_conformidad']                  = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['observacion_no_conformidad']))));
					$array_data['garantia_pactada']                            = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['garantia_pactada']))));
					$array_data['nombre_variable_control_parte_pnc']           = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['nombre_variable_control_parte_pnc']))));
					$array_data['usuario_creador']                             = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_creador']))));
					$array_data['usuario_actualizacion']                       = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_actualizacion']))));
					$array_data['empleado_envia_garantia_pnc']                 = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['empleado_envia_garantia_pnc']))));
					$array_data['usuario_creador_envio_garantia']              = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_creador_envio_garantia']))));
					$array_data['usuario_actualizacion_envio_garantia']        = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_actualizacion_envio_garantia']))));
					$array_data['respuesta_garantia_proveedor']                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['respuesta_garantia_proveedor']))));
					$array_data['tipo_garantia']                               = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['tipo_garantia']))));
					$array_data['motivo_aceptacion_rechazo_garantia']          = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['motivo_aceptacion_rechazo_garantia']))));
					$array_data['empleado_tramita_pnc']                        = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['empleado_tramita_pnc']))));
					$array_data['usuario_creador_tramita_pnc_proveedor']       = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_creador_tramita_pnc_proveedor']))));
					$array_data['usuario_actualizacion_tramita_pnc_proveedor'] = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_actualizacion_tramita_pnc_proveedor']))));
					$array_data['disposicion_final_producto_sin_garantia']     = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['disposicion_final_producto_sin_garantia']))));
					$array_data['estado_evento']                               = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['estado_evento']))));
					$array_data['motivo_cierre_garantia']                      = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['motivo_cierre_garantia']))));
					$array_data['empleado_cierre']                             = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['empleado_cierre']))));
					$array_data['usuario_creador_cierre']                      = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_creador_cierre']))));
					$array_data['usuario_actualizacion_cierre']                = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['usuario_actualizacion_cierre']))));
					$array_data['taxonomia_encadenada']                		   = trim(str_replace("'", "", ucwords(mb_strtolower($array_data['taxonomia_encadenada']))));
				}

				$cadena_niveles_taxonomia = '';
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
				// echo $cadena_niveles_taxonomia;die;

				$insert_tabla_db = "
					INSERT INTO tabla_temp_consolidado_pnc(
						id_tabla
						,id_pnc_admon
						,fecha_pnc_admon
						,ano_pnc
						,mes_pnc
						,dia_pnc
						,referencia_inteligente_admon
						,nombre_parte_admon
						,grupo_inventario_admon
						,subgrupo_inventario_admon
						,tipo_inventario_admon
						,extension_admon
						,descripcion_extension_admon
						,activo_padre_admon
						,numero_motor_activo_padre
						,numero_vin_activo_padre_admon
						,marca_activo_padre_admon
						,modelo_activo_padre_admon
						,empleado_reporta_pnc_admon
						,cargo_empleado_reporta_pnc_admon
						,nombre_proveedor_siesa
						,nit_proveedor_siesa
						,nombre_contacto_proveedor_siesa
						,telefono_contacto_proveedor_siesa
						,tarea_mantenimiento_admon
						,momento_deteccion_admon
						,sintoma_admon
						,causa_inmediata_admon
						,causa_basica_admon
						,zona_maquina_admon
						,observacion_no_conformidad_admon
						,id_orden_trabajo_montaje_admon
						,id_tarea_montaje_admon
						,garantia_pactada_admon
						,nombre_variable_control_pnc_admon
						,valor_variable_control_activo_mayor_momento_pnc_admon
						,variable_montaje_admon
						,duracion_parte_segun_variable_control_admon
						,duracion_parte_segun_weibull_admon
						,duracion_esperada_admon
						,porcentaje_duracion_admon
						,dias_duracion_admon
						,usuario_creador_admon
						,fecha_creacion_admon
						,usuario_actualizacion_admon
						,fecha_actualizacion_admon
						,fecha_informe_garantia_proveedor_admon
						,fecha_orden_compra_siesa
						,numero_orden_compra_siesa
						,cantidad_enviada_garantia_admon
						,fecha_envio_pnc_proveedor_admon
						,id_empleado_envia_garantia_admon
						,nombre_empleado_envia_garantia_admon
						,usuario_creador_envio_garantia_admon
						,fecha_creacion_envio_garantia_admon
						,usuario_actualizacion_envio_garantia_admon
						,fecha_actualizacion_envio_garantia_admon
						,fecha_respuesta_garantia_proveedor_admon
						,respuesta_garantia_proveedor_admon
						,tipo_garantia_admon
						,motivo_aceptacion_rechazo_garantia_admon
						,id_empleado_tramita_pnc_proveedor_admon
						,nombre_empleado_tramita_pnc_admon
						,usuario_creador_tramita_pnc_proveedor_admon
						,fecha_creacion_envio_tramita_pnc_proveedor_admon
						,usuario_actualizacion_tramita_pnc_proveedor_admon
						,fecha_actualizacion_tramita_pnc_proveedor_admon
						,fecha_cierre_garantia_admon
						,id_disposicion_final_no_garantia_admon
						,nombre_disposicion_final_producto_sin_garantia_admon
						,estado_evento_admon
						,motivo_cierre_garantia_admon
						,nombre_empleado_cierre_pnc_admon
						,usuario_creador_cierre_pnc_admon
						,fecha_creacion_cierre_pnc_admon
						,usuario_actualizacion_cierre_admon
						,fecha_actualizacion_cierre_admon
						$campos_insert_taxonomia
						,fecha_creacion_registro
					) VALUES (
						$i -- id_tabla - IN int(11)
						,'".$array_data['id_pnc_tarea']."'   -- id_pnc_admon - IN int(11)
						,'".$array_data['fecha_pnc']."'  -- fecha_pnc_admon - IN date
						,'".$array_data['ano_pnc']."'	--	ano_pnc	varchar(50)
						,'".$array_data['mes_pnc']."'	--	mes_pnc	varchar(50)
						,'".$array_data['dia_pnc']."'	--	dia_pnc	varchar(50)
						,'".$array_data['referencia_inteligente']."'  -- referencia_inteligente_admon - IN varchar(50)
						,'".$array_data['nombre_parte']."'  -- nombre_parte_admon - IN varchar(255)
						,'".$array_data['grupo_inventario']."'  -- grupo_inventario_admon - IN varchar(255)
						,'".$array_data['subgrupo_inventario']."'  -- subgrupo_inventario_admon - IN varchar(255)
						,'".$array_data['tipo_inventario']."'  -- tipo_inventario_admon - IN varchar(255)
						,'".$array_data['extension']."'  -- extension_admon - IN varchar(50)
						,'".$array_data['descripcion_extension']."'  -- descripcion_extension_admon - IN text
						,'".$array_data['activo_padre']."'  -- activo_padre_admon - IN varchar(255)
						,'".$array_data['numero_motor_activo_padre']."'  -- numero_motor_activo_padre - IN varchar(50)
						,'".$array_data['numero_vin_activo_padre']."'  -- numero_vin_activo_padre_admon - IN varchar(50)
						,'".$array_data['marca_activo_padre']."'  -- marca_activo_padre_admon - IN varchar(50)
						,'".$array_data['modelo_activo_padre']."'  -- modelo_activo_padre_admon - IN varchar(255)
						,'".$array_data['empleado_reporta_pnc']."'  -- empleado_reporta_pnc_admon - IN varchar(511)
						,'".$array_data['cargo']."'  -- cargo_empleado_reporta_pnc_admon - IN varchar(255)
						,'".$array_data['proveedor']."'  -- nombre_proveedor_siesa - IN varchar(255)
						,'".$array_data['nit_proveedor']."'  -- nit_proveedor_siesa - IN varchar(20)
						,'".$array_data['nombre']."'  -- nombre_contacto_proveedor_siesa - IN varchar(255)
						,'".$array_data['telefono']."'  -- telefono_contacto_proveedor_siesa - IN varchar(255)
						,'".$array_data['tarea_mantenimiento']."'  -- tarea_mantenimiento_admon - IN int(11)
						,'".$array_data['momento_deteccion']."'  -- momento_deteccion_admon - IN varchar(255)
						,'".$array_data['sintoma']."'  -- sintoma_admon - IN varchar(255)
						,'".$array_data['causa_inmediata']."'  -- causa_inmediata_admon - IN varchar(255)
						,'".$array_data['causa_basica']."'  -- causa_basica_admon - IN varchar(255)
						,'".$array_data['zona_maquina']."'  -- zona_maquina_admon - IN varchar(255)
						,'".$array_data['observacion_no_conformidad']."'  -- observacion_no_conformidad_admon - IN text
						,'".$array_data['id_orden_trabajo_montaje']."'  -- id_orden_trabajo_montaje_admon - IN int(11)
						,'".$array_data['id_tarea_montaje']."'  -- id_tarea_montaje_admon - IN int(11)
						,'".$array_data['garantia_pactada']."'  -- garantia_pactada_admon - IN varchar(70)
						,'".$array_data['nombre_variable_control_parte_pnc']."'  -- nombre_variable_control_pnc_admon - IN varchar(50)
						,'".$array_data['variable_control_activo_mayor_momento_pnc']."'  -- valor_variable_control_activo_mayor_momento_pnc_admon - IN decimal(10,1)
						,'".$array_data['variable_control_montaje']."'  -- variable_montaje_admon - IN decimal(10,1)
						,'".$array_data['duracion_parte_segun_variable_control']."'  -- duracion_parte_segun_variable_control_admon - IN decimal(9,1)
						,'".$array_data['duracion_parte_segun_weibull']."'  -- duracion_parte_segun_weibull_admon - IN float
						,'".$array_data['duracion_esperada']."'  -- duracion_esperada_admon - IN float
						,'".$array_data['porcentaje_duracion']."'  -- porcentaje_duracion_admon - IN double(19,2)
						,'".$array_data['dias_duracion']."'  -- dias_duracion_admon - IN bigint(21)
						,'".$array_data['usuario_creador']."'  -- usuario_creador_admon - IN varchar(511)
						,'".$array_data['fecha_creacion']."' -- fecha_creacion_admon - IN timestamp
						,'".$array_data['usuario_actualizacion']."'  -- usuario_actualizacion_admon - IN varchar(511)
						,'".$array_data['fecha_actualizacion']."'  -- fecha_actualizacion_admon - IN datetime
						,'".$array_data['fecha_informe_garantia_proveedor']."'  -- fecha_informe_garantia_proveedor_admon - IN date
						,'".$array_data['fecha_orden_compra']."'  -- fecha_orden_compra_siesa - IN date
						,'".$array_data['numero_orden_compra']."'  -- numero_orden_compra_siesa - IN int(11)
						,'".$array_data['cantidad_enviada_garantia']."'  -- cantidad_enviada_garantia_admon - IN int(11)
						,'".$array_data['fecha_envio_pnc_proveedor']."'  -- fecha_envio_pnc_proveedor_admon - IN date
						,'".$array_data['id_empleado_envia_garantia']."'  -- id_empleado_envia_garantia_admon - IN int(11)
						,'".$array_data['empleado_envia_garantia_pnc']."'  -- nombre_empleado_envia_garantia_admon - IN varchar(511)
						,'".$array_data['usuario_creador_envio_garantia']."'  -- usuario_creador_envio_garantia_admon - IN varchar(511)
						,'".$array_data['fecha_creacion_envio_garantia']."' -- fecha_creacion_envio_garantia_admon - IN timestamp
						,'".$array_data['usuario_actualizacion_envio_garantia']."'  -- usuario_actualizacion_envio_garantia_admon - IN varchar(511)
						,'".$array_data['fecha_actualizacion_envio_garantia']."'  -- fecha_actualizacion_envio_garantia_admon - IN datetime
						,'".$array_data['fecha_respuesta_proveedor']."'  -- fecha_respuesta_garantia_proveedor_admon - IN datetime
						,'".$array_data['respuesta_garantia_proveedor']."'  -- respuesta_garantia_proveedor_admon - IN varchar(100)
						,'".$array_data['tipo_garantia']."'  -- tipo_garantia_admon - IN varchar(255)
						,'".$array_data['motivo_aceptacion_rechazo_garantia']."'  -- motivo_aceptacion_rechazo_garantia_admon - IN text
						,'".$array_data['id_empleado_tramita_pnc_proveedor']."'  -- id_empleado_tramita_pnc_proveedor_admon - IN int(11)
						,'".$array_data['empleado_tramita_pnc']."'  -- nombre_empleado_tramita_pnc_admon - IN varchar(511)
						,'".$array_data['usuario_creador_tramita_pnc_proveedor']."'  -- usuario_creador_tramita_pnc_proveedor_admon - IN varchar(511)
						,'".$array_data['fecha_creacion_envio_tramita_pnc_proveedor']."' -- fecha_creacion_envio_tramita_pnc_proveedor_admon - IN timestamp
						,'".$array_data['usuario_actualizacion_tramita_pnc_proveedor']."'  -- usuario_actualizacion_tramita_pnc_proveedor_admon - IN varchar(511)
						,'".$array_data['fecha_actualizacion_tramita_pnc_proveedor']."'  -- fecha_actualizacion_tramita_pnc_proveedor_admon - IN datetime
						,'".$array_data['fecha_cierre_garantia']."'  -- fecha_cierre_garantia_admon - IN datetime
						,'".$array_data['id_disposicion_final_no_garantia']."'  -- id_disposicion_final_no_garantia_admon - IN int(11)
						,'".$array_data['disposicion_final_producto_sin_garantia']."'  -- nombre_disposicion_final_producto_sin_garantia_admon - IN varchar(23)
						,'".$array_data['estado_evento']."'  -- estado_evento_admon - IN varchar(10)
						,'".$array_data['motivo_cierre_garantia']."'  -- motivo_cierre_garantia_admon - IN text
						,'".$array_data['empleado_cierre']."'  -- nombre_empleado_cierre_pnc_admon - IN varchar(511)
						,'".$array_data['usuario_creador_cierre']."'  -- usuario_creador_cierre_pnc_admon - IN varchar(511)
						,'".$array_data['fecha_creacion_cierre_garantia']."' -- fecha_creacion_cierre_pnc_admon - IN timestamp
						,'".$array_data['usuario_actualizacion_cierre']."'  -- usuario_actualizacion_cierre_admon - IN varchar(511)
						,'".$array_data['fecha_actualizacion_cierre']."'  -- fecha_actualizacion_cierre_admon - IN datetime
						".$cadena_niveles_taxonomia."
						, '".date('Y-m-d H:i:s')."'	-- fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
					);
				";
				// echo "\n<br/><pre>".$insert_tabla_db; // die;
				$this->db->consulta($insert_tabla_db);
				$i++;
			}

			echo "\n<br/> ".date('Y-m-d H:i:s')." Fin cron tabla_temp_consolidado_pnc";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n<br/> Error tabla_temp_consolidado_pnc\n" . $e->getMessage();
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