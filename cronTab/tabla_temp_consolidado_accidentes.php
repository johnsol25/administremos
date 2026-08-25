<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2025-02-13
* @descripcion: consulta para guardar consolidacion de las accidentes registrados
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
			echo date('Y-m-d H:i:s')." Inicio cron tabla_temp_consolidado_accidentes";

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'tabla_temp_consolidado_accidentes';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			if(!$this->db->num_rows($data_tablas)){
				// echo "<pre>data = ";print_r($data['num_rows']));

				$create_tabla_db = "
					CREATE TABLE tabla_temp_consolidado_accidentes (
						id_tabla INT(11) NOT NULL AUTO_INCREMENT,
						nro_reporte_admon VARCHAR(6),
						fecha_reporte_admon VARCHAR(25),
						ano_reporte VARCHAR(4),
						mes_reporte VARCHAR(2),
						dia_reporte VARCHAR(2),
						hora_reporte_admon VARCHAR(8),
						tipo_reporte_admon VARCHAR(25),
						codigo_placa_activo_admon VARCHAR(255),
						danos_activo_admon VARCHAR(2),
						cotizacion_reparacion_admon VARCHAR(2),
						valor_cotizacion_admon VARCHAR(25),
						activo_reparado_admon VARCHAR(2),
						intervencion_accidente_admon TEXT,
						franja_horario_admon VARCHAR(255),
						ruta_evento_admon TEXT,
						tipo_incidente_admon TEXT,
						lugar_admon TEXT,
						coordenadas_admon VARCHAR(50),
						nro_informe_policial_admon VARCHAR(100),
						id_bitacora_operacional TEXT,
						proceso_responsable_admon TEXT,
						subproceso_responsable_admon TEXT,
						cargo_responsable_admon TEXT,
						procedimiento_aplicado_accidente_admon TEXT,
						actor_vial_admon TEXT,
						infraestructura_fisica_admon TEXT,
						numero_codigo_ente_gestor_admon TEXT,
						atencion_juridica_admon VARCHAR(2),
						area_trabajo_admon TEXT,
						afectacion_servicio_operacion_admon TEXT,
						maniobra_momento_suceso_admon TEXT,
						nro_identificacion_empleado_reporta_admon VARCHAR(25),
						codigo_empleado_reporta_admon VARCHAR(25),
						empleado_reporta_admon TEXT,
						nro_identificacion_empleado_promotor_vial_admon VARCHAR(25),
						codigo_empleado_promotor_vial_admon VARCHAR(25),
						empleado_promotor_vial_admon TEXT,
						nro_identificacion_empleado_auxiliar_integracion_admon VARCHAR(25),
						codigo_empleado_auxiliar_integracion_admon VARCHAR(25),
						empleado_auxiliar_integracion_admon TEXT,
						gravedad_accidente_admon TEXT,
						descripcion_evento_admon TEXT,
						nro_identificacion_operador_admon VARCHAR(25),
						codigo_operador_admon VARCHAR(25),
						operador_admon TEXT,
						operador_habitual_ruta_admon VARCHAR(25),
						gravedad_accidente_operador_admon TEXT,
						partes_afectadas_operador_admon TEXT,
						dias_incapacidad_operador_admon TEXT,
						version_libre_operador_momento_evento_admon TEXT,
						rol_lesionado_admon TEXT,
						nombre_lesionado_admon TEXT,
						cedula_lesionado_admon VARCHAR(25),
						telefono_lesionado_admon VARCHAR(25),
						parte_cuerpo_afectada_admon TEXT,
						dias_incapacidad_lesionado_admon VARCHAR(4),
						nombre_tercero_involucrado_admon TEXT,
						nro_identificacion_tercero_involucrado_admon VARCHAR(25),
						telefono_tercero_involucrado_admon VARCHAR(25),
						marca_tercero_involucrado_admon TEXT,
						tipo_activo_tercero_involucrado_admon TEXT,
						clase_activo_tercero_involucrado_admon TEXT,
						placa_tercero_involucrado_admon VARCHAR(10),
						aseguradora_tercero_involucrado_admon TEXT,
						inventario_danos_tercero_involucrado_admon TEXT,
						empresa_afiliadora_tercero_involucrado_admon TEXT,
						nombre_testigo_admon TEXT,
						telefono_testigo_admon VARCHAR(25),
						direccion_testigo_admon TEXT,
						causa_inmediata_analisis_evento_admon TEXT,
						causa_basica_analisis_evento_admon TEXT,
						efecto_accidente_analisis_evento_admon TEXT,
						-- INVESTIGACION
						version_operador_evento_investigacion_admon TEXT,
						causa_inmediata_analisis_evento_investigacion_admon TEXT,
						causa_basica_analisis_evento_investigacion_admon TEXT,
						responsabilidad_evento_investigacion_admon TEXT,
						accion_correctiva_investigacion_admon TEXT,
						accion_mejora_investigacion_admon TEXT,
						fecha_inicio_reparacion_activo_investigacion_admon VARCHAR(25),
						accion_disciplinaria_investigacion_admon TEXT,
						dano_presentados_activo_investigacion_admon TEXT,
						valor_reparacion_activo_empresa_investigacion_admon VARCHAR(25),
						fecha_fin_reparacion_activo_investigacion_admon VARCHAR(25),
						tiempo_activo_sin_operar_investigacion_admon VARCHAR(25),
						-- JURIDICA
						fecha_audiencia_juridica_admon VARCHAR(25),
						mesa_audiencia_juridica_admon TEXT,
						cede_poder_juridica_admon VARCHAR(25),
						proveedor_atencion_juridica_admon TEXT,
						valor_atencion_juridica_admon VARCHAR(25),
						valor_recuperado_aseguradora_juridica_admon VARCHAR(25),
						resultado_audiencia_transito_juridica_admon TEXT,
						valor_reserva_evento_juridica_admon VARCHAR(25),
						valor_pagado_operador_terceros_juridica_admon VARCHAR(25),
						tipo_acuerdo_juridica_admon TEXT,
						tipo_afectacion_juridica_admon TEXT,
						valor_pagado_empresa_terceros_juridica_admon VARCHAR(25),
						valor_recuperado_tercero_juridica_admon VARCHAR(25),
						valor_pagado_tercero_aseguradoraempresa_juridica_admon VARCHAR(25),
						valor_servicios_juridicos_juridica_admon VARCHAR(25),
						nro_dias_patios_juridica_admon VARCHAR(10),
						valor_patio_transito_juridica_admon VARCHAR(25),
						valor_rodamiento_juridica_admon VARCHAR(25),
						valor_grua_juridica_admon VARCHAR(25),
						valor_no_produccion_juridica_admon VARCHAR(25),
						observacion_costo_juridica_admon TEXT,
						-- ASEGURADORA
						fecha_reporte_aseguradora_admon VARCHAR(25),
						nombre_reporte_aseguradora_admon TEXT,
						valor_reclamacion_aseguradora_admon VARCHAR(25),
						valor_recobro_aseguradora_admon VARCHAR(25),
						valor_deducible_aseguradora_admon VARCHAR(25),
						-- CIERRE
						fallo_disciplinario_cierre_admon TEXT,
						estado_evento_cierre_admon TEXT,
						severidad_cierre_admon TEXT,
						fecha_creacion_registro VARCHAR(25),
						PRIMARY KEY (id_tabla)
					)  ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
				";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);
			}else{
				$delete_rows_tabla = "DELETE FROM tabla_temp_consolidado_accidentes";
				$this->db->consulta($delete_rows_tabla);
			}

			$select_2 = "
				WITH acacin AS (
				  SELECT DISTINCT
					acin.id_accidentes_incidentes
					, acin.id_accidentes_incidentes AS nro_reporte
					, CAST(acin.fecha_reporte AS date) AS fecha_reporte
					, EXTRACT(YEAR FROM acin.fecha_reporte) AS ano_reporte
					, EXTRACT(MONTH FROM acin.fecha_reporte) AS mes_reporte
					, EXTRACT(DAY FROM acin.fecha_reporte) AS dia_reporte
					, CAST(acin.fecha_reporte AS time) AS hora_reporte
					, CASE WHEN acin.tipo_reporte = 1 THEN 'ACCIDENTE' WHEN acin.tipo_reporte = 2 THEN 'INCIDENTE' END AS tipo_reporte  
					, (CONCAT(TRIM(ac.codigo),' - ',TRIM(ac.placa),' - ',TRIM(ac.nombre))) AS codigo_placa_activo 
					, CASE WHEN acin.danos_activo = 1 THEN 'SI' WHEN acin.danos_activo = 0 THEN 'NO' END danos_activo
					, CASE WHEN acin.cotizacion_reparacion = 1 THEN 'SI' WHEN acin.cotizacion_reparacion = 0 THEN 'NO' END cotizacion_reparacion
					, acin.valor_cotizacion
					, CASE WHEN acin.activo_reparado = 1 THEN 'SI' WHEN acin.activo_reparado = 0 THEN 'NO' END activo_reparado
					, (TRIM(inacin.nombre)) AS intervencion_accidente 
					, (turno.nombre) AS franja_horario
					, (TRIM(luop.nombre)) AS ruta_evento
					, (CONCAT(TRIM(si.codigo),' - ',TRIM(si.nombre))) AS tipo_incidente 
					, (acin.lugar) AS lugar
					, acin.coordenadas
					, acin.nro_informe_policial
					, acin.id_bitacora_operacional
					, (TRIM(ar.nombre)) AS proceso_responsable
					, (TRIM(su.nombre)) AS subproceso_responsable
					, (TRIM(ca.nombre)) AS cargo_responsable
					, (TRIM(prapacin.nombre)) AS procedimiento_aplicado_accidente
					, (TRIM(acvi.nombre)) AS actor_vial
					, (TRIM(clac.nombre)) AS infraestructura_fisica_involucrada
					, acin.nro_ipat AS numero_codigo_ente_gestor
					, CASE WHEN acin.atencion_juridica = 1 THEN 'SI' WHEN acin.atencion_juridica = 0 THEN 'NO' END atencion_juridica
					, (TRIM(esar.taxonomia)) AS area_trabajo
					, (TRIM(afseopacin.nombre)) AS afectacion_servicio_operacion
					, (TRIM(accion.nombre)) AS maniobra_momento_suceso
					, (TRIM(emre.nro_identificacion)) AS nro_identificacion_empleado_reporta
					, (TRIM(emre.codigo)) AS codigo_empleado_reporta
					, (CONCAT(TRIM(emre.nombre),' ',TRIM(emre.apellido))) AS empleado_reporta
					, (TRIM(emprvi.nro_identificacion)) AS nro_identificacion_empleado_promotor_vial
					, (TRIM(emprvi.codigo)) AS codigo_empleado_promotor_vial
					, (CONCAT(TRIM(emprvi.nombre),' ',TRIM(emprvi.apellido))) AS empleado_promotor_vial
					, (TRIM(emaxin.nro_identificacion)) AS nro_identificacion_empleado_auxiliar_integracion
					, (TRIM(emaxin.codigo)) AS codigo_empleado_auxiliar_integracion
					, (CONCAT(TRIM(emaxin.nombre),' ',TRIM(emaxin.apellido))) AS empleado_auxiliar_integracion
					, CASE WHEN acin.gravedad_accidente = 1 THEN 'GRAVE'
						WHEN acin.gravedad_accidente = 2 THEN 'LEVE'
						WHEN acin.gravedad_accidente = 3 THEN 'MUERTE'
					END gravedad_accidente
					, (acin.descripcion) AS descripcion_evento
					-- DATA OPERADOR
					, (TRIM(emop.nro_identificacion)) AS nro_identificacion_empleado_operador
					, (TRIM(emop.codigo)) AS codigo_empleado_operador
					, (CONCAT(TRIM(emop.nombre),' ',TRIM(emop.apellido))) AS empleado_operador
					, CASE WHEN acin.operador_habitual_ruta = 1 THEN 'SI' WHEN acin.operador_habitual_ruta = 0 THEN 'NO' END operador_habitual_ruta
					, CASE WHEN acin.gravedad_accidente_empleado = 1 THEN 'GRAVE'
					  WHEN acin.gravedad_accidente_empleado = 2 THEN 'LEVE'
					  WHEN acin.gravedad_accidente_empleado = 3 THEN 'MUERTE'
					END gravedad_lesiones_operador
					, (TRIM(leacin.nombre)) AS lesiones_presentadas_operador
					, acin.tiempo_incapacidad AS dias_incapacidad_operador
					, (acin.notas_empleado) AS version_libre_operador_momento_evento    
					-- DATA LESIONADOS
					, (TRIM(role.nombre)) AS tipo_lesionado  
					, (TRIM(lesionadoacin.nombre)) AS nombre_lesionado  
					, lesionadoacin.cedula AS cedula_lesionado
					, lesionadoacin.telefono AS telefono_lesionado
					, (TRIM(leacinles.nombre)) AS lesiones_presentadas_lesionado
					, lesionadoacin.dias_incapacidad AS dias_incapacidad_lesionado
					-- DATA TERCEROS
					, (TRIM(teacin.nombre)) AS nombre_tercero
					, teacin.identificacion AS identificacion_tercero
					, teacin.telefono AS telefono_tercero
					, (TRIM(mate.nombre)) AS marca_tercero
					, (TRIM(tiacte.nombre)) AS tipo_activo_tercero
					, (TRIM(clacte.nombre)) AS clase_activo_tercero
					, (TRIM(teacin.placa)) AS placa_tercero
					, (TRIM(provte.descripcion)) AS aseguradora_tercero
					, (TRIM(zomate.nombre)) AS inventario_danos_tercero
					, (TRIM(teacin.empresa_afiliadora)) AS empresa_afiliadora_tercero
					-- DATA TESTIGOS
					, (TRIM(testacin.nombre)) AS nombre_testigo
					, testacin.telefono AS telefono_testigo
					, (TRIM(testacin.direccion)) AS direccion_testigo
					-- DATA ANÁLISIS DEL EVENTO EN EL LUGAR DE LOS HECHOS
					, (TRIM(causainmediata_accinc.nombre)) AS causa_inmediata_analisis_evento
					, (TRIM(causabasica_accinc.nombre)) AS causa_basica_analisis_evento
					, (TRIM(efecto_accidente_incidente.nombre)) AS efecto_accidente_analisis_evento
				  FROM accidentes_incidentes AS acin
				  LEFT JOIN activo AS ac ON ac.id_activo = acin.id_activo
				  LEFT JOIN intervencion_accidente_incidente_accidente_incidente AS inacinacin ON inacinacin.id_accidentes_incidentes = acin.id_accidentes_incidentes
					AND inacinacin.activate = 1
				  LEFT JOIN intervencion_accidente_incidente AS inacin ON inacin.id_intervencion_accidente_incidente = inacinacin.id_intervencion_accidente_incidente
				  LEFT JOIN turno ON turno.id_turno = acin.franja_horario
				  LEFT JOIN lugar_operacion AS luop ON luop.id_lugar_operacion = acin.id_lugar_operacion
				  LEFT JOIN sintoma AS si ON si.id_sintoma = acin.id_sintoma
				  LEFT JOIN area AS ar ON ar.id_area = acin.id_area
				  LEFT JOIN subproceso AS su ON su.id_subproceso = acin.id_subproceso
				  LEFT JOIN cargo AS ca ON ca.id_cargo = acin.id_cargo
				  LEFT JOIN procedimiento_aplicado_accidentes_incidentes AS prapacin ON prapacin.id_procedimiento_aplicado_accidentes_incidentes = acin.id_procedimiento_aplicado_accidente
				  LEFT JOIN actor_vial_accidente_incidente AS acviacin ON acviacin.id_accidentes_incidentes = acin.id_accidentes_incidentes
					AND acviacin.activate = 1
				  LEFT JOIN actor_vial AS acvi ON acvi.id_actor_vial = acviacin.id_actor_vial
				  LEFT JOIN clase_activo_accidentes_incidentes AS clacacic ON clacacic.id_accidentes_incidentes = acin.id_accidentes_incidentes
					AND clacacic.activate = 1
				  LEFT JOIN clase_activo AS clac ON clac.id_clase_activo = clacacic.id_clase_activo
				  LEFT JOIN bodega AS bo ON bo.id_bodega = acin.area_trabajo
				  LEFT JOIN estructura_arbol AS esar ON esar.id_estructura_arbol = bo.id_estructura_arbol
				  LEFT JOIN afec_ser_ope_acc_inc_acc_inc ON afec_ser_ope_acc_inc_acc_inc.id_accidentes_incidentes = acin.id_accidentes_incidentes
					AND afec_ser_ope_acc_inc_acc_inc.activate = 1
				  LEFT JOIN afectacion_servicio_operacion_accidente_incidente AS afseopacin ON afseopacin.id_afectacion_servicio_operacion_accidente_incidente = afec_ser_ope_acc_inc_acc_inc.id_afectacion_servicio_operacion_accidente_incidente
				  LEFT JOIN accion_accidentes_incidentes AS acacin ON acacin.id_accidentes_incidentes = acin.id_accidentes_incidentes
					AND acacin.activate = 1
				  LEFT JOIN accion ON accion.id_accion = acacin.id_accion
				  LEFT JOIN empleado AS emre ON emre.id_empleado = acin.id_empleado_reporta
				  LEFT JOIN empleado AS emprvi ON emprvi.id_empleado = acin.id_empleado_promotor_vial
				  LEFT JOIN empleado AS emaxin ON emaxin.id_empleado = acin.id_empleado_auxiliar_integracion
				  LEFT JOIN empleado AS emop ON emop.id_empleado = acin.id_empleado
				  LEFT JOIN lesion_operador_accidente_incidente AS leopacin ON leopacin.id_accidentes_incidentes = acin.id_accidentes_incidentes
				  LEFT JOIN lesion_accidente_incidente AS leacin ON leacin.id_lesion_accidente_incidente = leopacin.id_lesion_accidente_incidente
				  LEFT JOIN lesionado_accidente_incidente AS lesionadoacin ON lesionadoacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND leacin.activate = 1
				  LEFT JOIN rol_lesionado AS role ON role.id_rol_lesionado = lesionadoacin.id_rol_lesionado
				  LEFT JOIN lesion_acc_inc_lesionado_ac_inc ON lesion_acc_inc_lesionado_ac_inc.id_lesionado_accidente_incidente = lesionadoacin.id_lesionado_accidente_incidente
					AND lesion_acc_inc_lesionado_ac_inc.activate = 1
				  LEFT JOIN lesion_accidente_incidente AS leacinles ON leacinles.id_lesion_accidente_incidente = lesion_acc_inc_lesionado_ac_inc.id_lesion_accidente_incidente
				  LEFT JOIN tercero_accidentes_incidentes AS teacin ON teacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND teacin.activate = 1
				  LEFT JOIN marca AS mate ON mate.id_marca = teacin.id_marca
				  LEFT JOIN tipo_activo AS tiacte ON tiacte.id_tipo_activo = teacin.id_tipo_activo
				  LEFT JOIN clase_activo AS clacte ON clacte.id_clase_activo = teacin.id_clase_activo
				  LEFT JOIN proveedor AS provte ON provte.id_proveedor = teacin.id_proveedor
				  LEFT JOIN danos_tercero_accidentes_incidentes AS dateacin ON dateacin.id_tercero_accidentes_incidentes = teacin.id_tercero_accidentes_incidentes
					AND dateacin.activate = 1
				  LEFT JOIN zona_maquina AS zomate ON zomate.id_zona_maquina = dateacin.id_zona_maquina
				  LEFT JOIN testigo_accidentes_incidentes AS testacin ON testacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND testacin.activate = 1
				  LEFT JOIN cau_inm_acc_inc ON cau_inm_acc_inc.id_accidentes_incidentes = acin.id_accidentes_incidentes 
					AND cau_inm_acc_inc.activate = 1
				  LEFT JOIN causa_inmediata AS causainmediata_accinc ON causainmediata_accinc.id_causa_inmediata = cau_inm_acc_inc.id_causa_inmediata
				  LEFT JOIN cau_bas_acc_inc ON cau_bas_acc_inc.id_accidentes_incidentes = acin.id_accidentes_incidentes 
					AND cau_bas_acc_inc.activate = 1
				  LEFT JOIN causa_basica AS causabasica_accinc ON causabasica_accinc.id_causa_basica = cau_bas_acc_inc.id_causa_basica
				  LEFT JOIN efe_acc_inc_acc_inc ON efe_acc_inc_acc_inc.id_accidentes_incidentes = acin.id_accidentes_incidentes 
					AND efe_acc_inc_acc_inc.activate = 1
				  LEFT JOIN efecto_accidente_incidente ON efecto_accidente_incidente.id_efecto_accidente_incidente = efe_acc_inc_acc_inc.id_efecto_accidente_incidente
				  WHERE acin.activate = 1
					-- AND acin.id_accidentes_incidentes IN (305)
					-- AND acin.id_accidentes_incidentes <= 100000
				  ORDER BY acin.id_accidentes_incidentes
				)
				SELECT 
				  acacin.*
				  -- DATA INVESTIGACIÓN
				  , (TRIM(investacin.observacion)) AS version_operador_evento_investigacion
				  , (TRIM(causainmediata_inv.nombre)) AS causa_inmediata_evento_investigacion
				  , (TRIM(causabasica_inv.nombre)) AS causa_basica_evento_investigacion
				  , (TRIM(responsevento.nombre)) AS responsabilidad_evento_investigacion
				  , (TRIM(accion_correctiva.nombre)) AS accion_correctiva_investigacion
				  , (TRIM(accion_mejora.nombre)) AS accion_mejora_investigacion
				  , investacin.fecha_inicio_reparacion_activo AS fecha_inicio_reparacion_activo_investigacion
				  , (TRIM(espediscip.nombre)) AS accion_disciplinaria_investigacion
				  , (TRIM(parte.nombre)) AS dano_presentados_activo_investigacion
				  , investacin.valor_reparacion_activo_empresa AS valor_reparacion_activo_empresa_investigacion
				  , investacin.fecha_fin_reparacion_activo AS fecha_fin_reparacion_activo_investigacion
				  , investacin.tiempo_activo_sin_operar AS tiempo_activo_sin_operar_investigacion
				  -- DATA JURÍDICA
				  , juracin.fecha_audiencia AS fecha_audiencia_juridica
				  , juracin.mesa_audiencia AS mesa_audiencia_juridica
				  , CASE WHEN juracin.cede_poder = 1 THEN 'SI' WHEN juracin.cede_poder = 0 THEN 'NO' END cede_poder_juridica
				  , (TRIM(provju.descripcion)) AS proveedor_atencion_juridica
				  , juracin.valor_atencion_juridica AS valor_atencion_juridica
				  , juracin.valor_recuperado_aseguradora AS valor_recuperado_aseguradora_juridica  
				  , (TRIM(resultado_fallo_juridico.nombre)) AS resultado_audiencia_transito_juridica
				  , juracin.valor_reserva_evento AS valor_reserva_evento_juridica
				  , juracin.valor_pagado_operador_terceros AS valor_pagado_operador_terceros_juridica  
				  , (TRIM(tipo_acuerdo.nombre)) AS tipo_acuerdo_juridica
				  , (TRIM(tipo_afectacion.nombre)) AS tipo_afectacion_juridica
				  , juracin.valor_pagado_empresa_terceros AS valor_pagado_empresa_terceros_juridica
				  , juracin.valor_pagado_recuperado_tercero AS valor_recuperado_tercero_juridica
				  , juracin.valor_pagado_tercero_aseguradoraempresa AS valor_pagado_tercero_aseguradoraempresa_juridica
				  , juracin.valor_servicios_juridicos AS valor_servicios_juridicos_juridica
				  , juracin.nro_dias_patios AS nro_dias_patios_juridica
				  , juracin.valor_patio_transito AS valor_patio_transito_juridica
				  , juracin.valor_rodamiento AS valor_rodamiento_juridica
				  , juracin.valor_grua AS valor_grua_juridica
				  , juracin.valor_no_produccion AS valor_no_produccion_juridica
				  , juracin.observacion_costo AS observacion_costo_juridica  
				  -- DATA ASEGURADORA
				  , asacin.fecha_reporte AS fecha_reporte_aseguradora
				  , (TRIM(aseg.descripcion)) AS nombre_reporte_aseguradora
				  , asacin.valor_reclamacion AS valor_reclamacion_aseguradora
				  , asacin.valor_recobro AS valor_recobro_aseguradora
				  , asacin.valor_deducible AS valor_deducible_aseguradora  
				  -- DATA CIERRE
				  , (TRIM(fallo_disciplinario.nombre)) AS fallo_disciplinario_cierre
				  , CASE WHEN ciacin.id_estado_evento = 1 THEN 'CERRADO'
					  WHEN ciacin.id_estado_evento = 2 THEN 'EN TRÁMITE'
					  WHEN ciacin.id_estado_evento = 3 THEN 'SIN INFORMACIÓN'
					  ELSE '-'
					END estado_evento_cierre
				  , ciacin.severidad AS severidad_cierre
				  , now() AS fecha_creacion_registro
				FROM acacin
				-- DATA INVESTIGACIÓN
				LEFT JOIN investigacion_accidente_incidente AS investacin ON investacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND investacin.activate = 1
				LEFT JOIN cau_inm_inv_acc_inc ON cau_inm_inv_acc_inc.id_investigacion_accidente_incidente = investacin.id_investigacion_accidente_incidente
					AND cau_inm_inv_acc_inc.activate = 1
				LEFT JOIN causa_inmediata AS causainmediata_inv ON causainmediata_inv.id_causa_inmediata = cau_inm_inv_acc_inc.id_causa_inmediata
				LEFT JOIN cau_bas_inv_acc_inc ON cau_bas_inv_acc_inc.id_investigacion_accidente_incidente = investacin.id_investigacion_accidente_incidente 
					AND cau_bas_inv_acc_inc.activate = 1
				LEFT JOIN causa_basica AS causabasica_inv ON causabasica_inv.id_causa_basica = cau_bas_inv_acc_inc.id_causa_basica
				LEFT JOIN rol_lesionado_investigacion_accidente_incidente AS rollesinvaccinc ON rollesinvaccinc.id_investigacion_accidente_incidente = investacin.id_investigacion_accidente_incidente 
					AND rollesinvaccinc.activate = 1
				LEFT JOIN rol_lesionado AS responsevento ON responsevento.id_rol_lesionado = rollesinvaccinc.id_rol_lesionado
				LEFT JOIN investigacion_accidente_incidente_acciones_correc_mejor ON investigacion_accidente_incidente_acciones_correc_mejor.id_investigacion_accidente_incidente = investacin.id_investigacion_accidente_incidente 
					AND investigacion_accidente_incidente_acciones_correc_mejor.activate = 1
				LEFT JOIN accion_correctiva ON accion_correctiva.id_accion_correctiva = investigacion_accidente_incidente_acciones_correc_mejor.id_accion_correctiva
				LEFT JOIN accion_mejora ON accion_mejora.id_accion_mejora = investigacion_accidente_incidente_acciones_correc_mejor.id_accion_mejora
				LEFT JOIN especificacion_disciplinaria AS espediscip ON espediscip.id_especificacion_disciplinaria = investacin.id_especificacion_disciplinaria
				LEFT JOIN parte_investigacion_accidente_incidente AS parinvaccinc ON parinvaccinc.id_investigacion_accidente_incidente = investacin.id_investigacion_accidente_incidente 
					AND parinvaccinc.activate = 1
				LEFT JOIN parte ON parte.id_parte = parinvaccinc.id_parte
				-- DATA JURÍDICA
				LEFT JOIN juridica_accidente_incidente AS juracin ON juracin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND juracin.activate = 1
				LEFT JOIN proveedor AS provju ON provju.id_proveedor = juracin.id_proveedor
				LEFT JOIN resultado_fallo_juridico ON resultado_fallo_juridico.id_resultado_fallo_juridico = juracin.id_resultado_fallo_juridico
				LEFT JOIN tipo_acuerdo ON tipo_acuerdo.id_tipo_acuerdo = juracin.id_tipo_acuerdo
				LEFT JOIN tipo_afectacion ON tipo_afectacion.id_tipo_afectacion = juracin.id_tipo_afectacion
				-- DATA ASEGURADORA
				LEFT JOIN aseguradora_accidente_incidente AS asacin ON asacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND asacin.activate = 1
				LEFT JOIN proveedor AS aseg ON aseg.id_proveedor = asacin.id_proveedor
				-- DATA CIERRE
				LEFT JOIN cierre_accidente_incidente AS ciacin ON ciacin.id_accidentes_incidentes = acacin.id_accidentes_incidentes
					AND ciacin.activate = 1
				LEFT JOIN fallo_disciplinario ON fallo_disciplinario.id_fallo_disciplinario = ciacin.id_fallo_disciplinario
-- WHERE acacin.id_accidentes_incidentes = 117573
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$i = 1;
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);die;
				// echo "<br/>=======================>".$array_data['nro_reporte'];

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


				$insert_tabla_db = "
					INSERT INTO tabla_temp_consolidado_accidentes(
					   id_tabla
					  ,nro_reporte_admon
					  ,fecha_reporte_admon
					  ,ano_reporte
					  ,mes_reporte
					  ,dia_reporte
					  ,hora_reporte_admon
					  ,tipo_reporte_admon
					  ,codigo_placa_activo_admon
					  ,danos_activo_admon
					  ,cotizacion_reparacion_admon
					  ,valor_cotizacion_admon
					  ,activo_reparado_admon
					  ,intervencion_accidente_admon
					  ,franja_horario_admon
					  ,ruta_evento_admon
					  ,tipo_incidente_admon
					  ,lugar_admon
					  ,coordenadas_admon
					  ,nro_informe_policial_admon
					  ,id_bitacora_operacional
					  ,proceso_responsable_admon
					  ,subproceso_responsable_admon
					  ,cargo_responsable_admon
					  ,procedimiento_aplicado_accidente_admon
					  ,actor_vial_admon
					  ,infraestructura_fisica_admon
					  ,numero_codigo_ente_gestor_admon
					  ,atencion_juridica_admon
					  ,area_trabajo_admon
					  ,afectacion_servicio_operacion_admon
					  ,maniobra_momento_suceso_admon
					  ,nro_identificacion_empleado_reporta_admon
					  ,codigo_empleado_reporta_admon
					  ,empleado_reporta_admon
					  ,nro_identificacion_empleado_promotor_vial_admon
					  ,codigo_empleado_promotor_vial_admon
					  ,empleado_promotor_vial_admon
					  ,nro_identificacion_empleado_auxiliar_integracion_admon
					  ,codigo_empleado_auxiliar_integracion_admon
					  ,empleado_auxiliar_integracion_admon
					  ,gravedad_accidente_admon
					  ,descripcion_evento_admon
					  ,nro_identificacion_operador_admon
					  ,codigo_operador_admon
					  ,operador_admon
					  ,operador_habitual_ruta_admon
					  ,gravedad_accidente_operador_admon
					  ,partes_afectadas_operador_admon
					  ,dias_incapacidad_operador_admon
					  ,version_libre_operador_momento_evento_admon
					  ,rol_lesionado_admon
					  ,nombre_lesionado_admon
					  ,cedula_lesionado_admon
					  ,telefono_lesionado_admon
					  ,parte_cuerpo_afectada_admon
					  ,dias_incapacidad_lesionado_admon
					  ,nombre_tercero_involucrado_admon
					  ,nro_identificacion_tercero_involucrado_admon
					  ,telefono_tercero_involucrado_admon
					  ,marca_tercero_involucrado_admon
					  ,tipo_activo_tercero_involucrado_admon
					  ,clase_activo_tercero_involucrado_admon
					  ,placa_tercero_involucrado_admon
					  ,aseguradora_tercero_involucrado_admon
					  ,inventario_danos_tercero_involucrado_admon
					  ,empresa_afiliadora_tercero_involucrado_admon
					  ,nombre_testigo_admon
					  ,telefono_testigo_admon
					  ,direccion_testigo_admon
					  ,causa_inmediata_analisis_evento_admon
					  ,causa_basica_analisis_evento_admon
					  ,efecto_accidente_analisis_evento_admon
					  ,version_operador_evento_investigacion_admon
					  ,causa_inmediata_analisis_evento_investigacion_admon
					  ,causa_basica_analisis_evento_investigacion_admon
					  ,responsabilidad_evento_investigacion_admon
					  ,accion_correctiva_investigacion_admon
					  ,accion_mejora_investigacion_admon
					  ,fecha_inicio_reparacion_activo_investigacion_admon
					  ,accion_disciplinaria_investigacion_admon
					  ,dano_presentados_activo_investigacion_admon
					  ,valor_reparacion_activo_empresa_investigacion_admon
					  ,fecha_fin_reparacion_activo_investigacion_admon
					  ,tiempo_activo_sin_operar_investigacion_admon
					  ,fecha_audiencia_juridica_admon
					  ,mesa_audiencia_juridica_admon
					  ,cede_poder_juridica_admon
					  ,proveedor_atencion_juridica_admon
					  ,valor_atencion_juridica_admon
					  ,valor_recuperado_aseguradora_juridica_admon
					  ,resultado_audiencia_transito_juridica_admon
					  ,valor_reserva_evento_juridica_admon
					  ,valor_pagado_operador_terceros_juridica_admon
					  ,tipo_acuerdo_juridica_admon
					  ,tipo_afectacion_juridica_admon
					  ,valor_pagado_empresa_terceros_juridica_admon
					  ,valor_recuperado_tercero_juridica_admon
					  ,valor_pagado_tercero_aseguradoraempresa_juridica_admon
					  ,valor_servicios_juridicos_juridica_admon
					  ,nro_dias_patios_juridica_admon
					  ,valor_patio_transito_juridica_admon
					  ,valor_rodamiento_juridica_admon
					  ,valor_grua_juridica_admon
					  ,valor_no_produccion_juridica_admon
					  ,observacion_costo_juridica_admon
					  ,fecha_reporte_aseguradora_admon
					  ,nombre_reporte_aseguradora_admon
					  ,valor_reclamacion_aseguradora_admon
					  ,valor_recobro_aseguradora_admon
					  ,valor_deducible_aseguradora_admon
					  ,fallo_disciplinario_cierre_admon
					  ,estado_evento_cierre_admon
					  ,severidad_cierre_admon
					  ,fecha_creacion_registro
					) VALUES (
					   $i -- id_tabla - IN int(11)
					  ,'".$array_data['nro_reporte']."'  -- nro_reporte - IN varchar(6)
					  ,'".$array_data['fecha_reporte']."'  -- fecha_reporte - IN varchar(25)
					  ,'".$array_data['ano_reporte']."'  -- ano_reporte - IN varchar(4)
					  ,'".$array_data['mes_reporte']."'  -- mes_reporte - IN varchar(2)
					  ,'".$array_data['dia_reporte']."'  -- dia_reporte - IN varchar(2)
					  ,'".$array_data['hora_reporte']."'  -- hora_reporte_admon - IN varchar(8)
					  ,'".$array_data['tipo_reporte']."'  -- tipo_reporte_admon - IN varchar(25)
					  ,'".$array_data['codigo_placa_activo']."'  -- codigo_placa_activo_admon - IN varchar(255)
					  ,'".$array_data['danos_activo']."'  -- danos_activo_admon - IN varchar(2)
					  ,'".$array_data['cotizacion_reparacion']."'  -- cotizacion_reparacion_admon - IN varchar(2)
					  ,'".$array_data['valor_cotizacion']."'  -- valor_cotizacion_admon - IN varchar(10)
					  ,'".$array_data['activo_reparado']."'  -- activo_reparado_admon - IN varchar(2)
					  ,'".$array_data['intervencion_accidente']."'  -- intervencion_accidente_admon - IN text
					  ,'".$array_data['franja_horario']."'  -- franja_horario_admon - IN varchar(255)
					  ,'".$array_data['ruta_evento']."'  -- ruta_evento_admon - IN text
					  ,'".$array_data['tipo_incidente']."'  -- tipo_incidente_admon - IN text
					  ,".'"'.str_replace('"','',$array_data['lugar']).'"'."  -- lugar_admon - IN text
					  ,'".$array_data['coordenadas']."'  -- coordenadas_admon - IN varchar(50)
					  ,'".$array_data['nro_informe_policial']."'  -- nro_informe_policial_admon - IN varchar(100)
					  ,'".$array_data['id_bitacora_operacional']."'  -- id_bitacora_operacional - IN text
					  ,'".$array_data['proceso_responsable']."'  -- proceso_responsable_admon - IN text
					  ,'".$array_data['subproceso_responsable']."'  -- subproceso_responsable_admon - IN text
					  ,'".$array_data['cargo_responsable']."'  -- cargo_responsable_admon - IN text
					  ,'".$array_data['procedimiento_aplicado_accidente']."'  -- procedimiento_aplicado_accidente_admon - IN text
					  ,'".$array_data['actor_vial']."'  -- actor_vial_admon - IN text
					  ,'".$array_data['infraestructura_fisica_involucrada']."'  -- infraestructura_fisica_admon - IN text
					  ,'".$array_data['numero_codigo_ente_gestor']."'  -- numero_codigo_ente_gestor_admon - IN text
					  ,'".$array_data['atencion_juridica']."'  -- atencion_juridica_admon - IN varchar(2)
					  ,'".$array_data['area_trabajo']."'  -- area_trabajo_admon - IN text
					  ,'".$array_data['afectacion_servicio_operacion']."'  -- afectacion_servicio_operacion_admon - IN text
					  ,'".$array_data['maniobra_momento_suceso']."'  -- maniobra_momento_suceso_admon - IN text
					  ,'".$array_data['nro_identificacion_empleado_reporta']."'  -- nro_identificacion_empleado_reporta_admon - IN varchar(25)
					  ,'".$array_data['codigo_empleado_reporta']."'  -- codigo_empleado_reporta_admon - IN text
					  ,'".$array_data['empleado_reporta']."'  -- empleado_reporta_admon - IN text
					  ,'".$array_data['nro_identificacion_empleado_promotor_vial']."'  -- nro_identificacion_empleado_promotor_vial_admon - IN varchar(25)
					  ,'".$array_data['codigo_empleado_promotor_vial']."'  -- codigo_empleado_promotor_vial_admon - IN varchar(25)
					  ,'".$array_data['empleado_promotor_vial']."'  -- empleado_promotor_vial_admon - IN text
					  ,'".$array_data['nro_identificacion_empleado_auxiliar_integracion']."'  -- nro_identificacion_empleado_auxiliar_integracion_admon - IN varchar(25)
					  ,'".$array_data['codigo_empleado_auxiliar_integracion']."'  -- codigo_empleado_auxiliar_integracion_admon - IN varchar(25)
					  ,'".$array_data['empleado_auxiliar_integracion']."'  -- empleado_auxiliar_integracion_admon - IN text
					  ,'".$array_data['gravedad_accidente']."'  -- gravedad_accidente_admon - IN text
					  ,'".trim(str_replace("'", "", $array_data['descripcion_evento']))."'  -- descripcion_evento_admon - IN text
					  ,'".$array_data['nro_identificacion_empleado_operador']."'  -- nro_identificacion_operador_admon - IN varchar(25)
					  ,'".$array_data['codigo_empleado_operador']."'  -- codigo_operador_admon - IN varchar(25)
					  ,'".$array_data['empleado_operador']."'  -- operador_admon - IN text
					  ,'".$array_data['operador_habitual_ruta']."'  -- operador_habitual_ruta_admon - IN varchar(25)
					  ,'".$array_data['gravedad_lesiones_operador']."'  -- gravedad_accidente_operador_admon - IN text
					  ,'".$array_data['lesiones_presentadas_operador']."'  -- partes_afectadas_operador_admon - IN text
					  ,'".$array_data['dias_incapacidad_operador']."'  -- dias_incapacidad_operador_admon - IN text
					  ,'".$array_data['version_libre_operador_momento_evento']."'  -- version_libre_operador_momento_evento_admon - IN text
					  ,'".$array_data['tipo_lesionado']."'  -- rol_lesionado_admon - IN text
					  ,'".$array_data['nombre_lesionado']."'  -- nombre_lesionado_admon - IN text
					  ,'".$array_data['cedula_lesionado']."'  -- cedula_lesionado_admon - IN varchar(25)
					  ,'".$array_data['telefono_lesionado']."'  -- telefono_lesionado_admon - IN varchar(25)
					  ,'".$array_data['lesiones_presentadas_lesionado']."'  -- parte_cuerpo_afectada_admon - IN text
					  ,'".$array_data['dias_incapacidad_lesionado']."'  -- dias_incapacidad_lesionado_admon - IN varchar(4)
					  ,'".$array_data['nombre_tercero']."'  -- nombre_tercero_involucrado_admon - IN text
					  ,'".$array_data['identificacion_tercero']."'  -- nro_identificacion_tercero_involucrado_admon - IN varchar(25)
					  ,'".$array_data['telefono_tercero']."'  -- telefono_tercero_involucrado_admon - IN varchar(25)
					  ,'".$array_data['marca_tercero']."'  -- marca_tercero_involucrado_admon - IN text
					  ,'".$array_data['tipo_activo_tercero']."'  -- tipo_activo_tercero_involucrado_admon - IN text
					  ,'".$array_data['clase_activo_tercero']."'  -- clase_activo_tercero_involucrado_admon - IN text
					  ,'".$array_data['placa_tercero']."'  -- placa_tercero_involucrado_admon - IN varchar(10)
					  ,'".$array_data['aseguradora_tercero']."'  -- aseguradora_tercero_involucrado_admon - IN text
					  ,'".$array_data['inventario_danos_tercero']."'  -- inventario_danos_tercero_involucrado_admon - IN text
					  ,'".$array_data['empresa_afiliadora_tercero']."'  -- empresa_afiliadora_tercero_involucrado_admon - IN text
					  ,'".$array_data['nombre_testigo']."'  -- nombre_testigo_admon - IN text
					  ,'".$array_data['telefono_testigo']."'  -- telefono_testigo_admon - IN varchar(25)
					  ,'".$array_data['direccion_testigo']."'  -- direccion_testigo_admon - IN text
					  ,'".$array_data['causa_inmediata_analisis_evento']."'  -- causa_inmediata_analisis_evento_admon - IN text
					  ,'".$array_data['causa_basica_analisis_evento']."'  -- causa_basica_analisis_evento_admon - IN text
					  ,'".$array_data['efecto_accidente_analisis_evento']."'  -- efecto_accidente_analisis_evento_admon - IN text
					  ,'".$array_data['version_operador_evento_investigacion']."'  -- version_operador_evento_investigacion_admon - IN text
					  ,'".$array_data['causa_inmediata_evento_investigacion']."'  -- causa_inmediata_analisis_evento_investigacion_admon - IN text
					  ,'".$array_data['causa_basica_evento_investigacion']."'  -- causa_basica_analisis_evento_investigacion_admon - IN text
					  ,'".$array_data['responsabilidad_evento_investigacion']."'  -- responsabilidad_evento_investigacion_admon - IN text
					  ,'".$array_data['accion_correctiva_investigacion']."'  -- accion_correctiva_investigacion_admon - IN text
					  ,'".$array_data['accion_mejora_investigacion']."'  -- accion_mejora_investigacion_admon - IN text
					  ,'".$array_data['fecha_inicio_reparacion_activo_investigacion']."'  -- fecha_inicio_reparacion_activo_investigacion_admon - IN varchar(25)
					  ,'".$array_data['accion_disciplinaria_investigacion']."'  -- accion_disciplinaria_investigacion_admon - IN text
					  ,'".$array_data['dano_presentados_activo_investigacion']."'  -- dano_presentados_activo_investigacion_admon - IN text
					  ,'".$array_data['valor_reparacion_activo_empresa_investigacion']."'  -- valor_reparacion_activo_empresa_investigacion_admon - IN varchar(10)
					  ,'".$array_data['fecha_fin_reparacion_activo_investigacion']."'  -- fecha_fin_reparacion_activo_investigacion_admon - IN varchar(25)
					  ,'".$array_data['tiempo_activo_sin_operar_investigacion']."'  -- tiempo_activo_sin_operar_investigacion_admon - IN varchar(25)
					  ,'".$array_data['fecha_audiencia_juridica']."'  -- fecha_audiencia_juridica_admon - IN varchar(25)
					  ,'".$array_data['mesa_audiencia_juridica']."'  -- mesa_audiencia_juridica_admon - IN text
					  ,'".$array_data['cede_poder_juridica']."'  -- cede_poder_juridica_admon - IN varchar(25)
					  ,'".$array_data['proveedor_atencion_juridica']."'  -- proveedor_atencion_juridica_admon - IN text
					  ,'".$array_data['valor_atencion_juridica']."'  -- valor_atencion_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_recuperado_aseguradora_juridica']."'  -- valor_recuperado_aseguradora_juridica_admon - IN varchar(10)
					  ,'".$array_data['resultado_audiencia_transito_juridica']."'  -- resultado_audiencia_transito_juridica_admon - IN text
					  ,'".$array_data['valor_reserva_evento_juridica']."'  -- valor_reserva_evento_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_pagado_operador_terceros_juridica']."'  -- valor_pagado_operador_terceros_juridica_admon - IN varchar(10)
					  ,'".$array_data['tipo_acuerdo_juridica']."'  -- tipo_acuerdo_juridica_admon - IN text
					  ,'".$array_data['tipo_afectacion_juridica']."'  -- tipo_afectacion_juridica_admon - IN text
					  ,'".$array_data['valor_pagado_empresa_terceros_juridica']."'  -- valor_pagado_empresa_terceros_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_recuperado_tercero_juridica']."'  -- valor_recuperado_tercero_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_pagado_tercero_aseguradoraempresa_juridica']."'  -- valor_pagado_tercero_aseguradoraempresa_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_servicios_juridicos_juridica']."'  -- valor_servicios_juridicos_juridica_admon - IN varchar(10)
					  ,'".$array_data['nro_dias_patios_juridica']."'  -- nro_dias_patios_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_patio_transito_juridica']."'  -- valor_patio_transito_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_rodamiento_juridica']."'  -- valor_rodamiento_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_grua_juridica']."'  -- valor_grua_juridica_admon - IN varchar(10)
					  ,'".$array_data['valor_no_produccion_juridica']."'  -- valor_no_produccion_juridica_admon - IN varchar(10)
					  ,'".$array_data['observacion_costo_juridica']."'  -- observacion_costo_juridica_admon - IN text
					  ,'".$array_data['fecha_reporte_aseguradora']."'  -- fecha_reporte_aseguradora_admon - IN varchar(25)
					  ,'".$array_data['nombre_reporte_aseguradora']."'  -- nombre_reporte_aseguradora_admon - IN text
					  ,'".$array_data['valor_reclamacion_aseguradora']."'  -- valor_reclamacion_aseguradora_admon - IN varchar(10)
					  ,'".$array_data['valor_recobro_aseguradora']."'  -- valor_recobro_aseguradora_admon - IN varchar(10)
					  ,'".$array_data['valor_deducible_aseguradora']."'  -- valor_deducible_aseguradora_admon - IN varchar(10)
					  ,'".$array_data['fallo_disciplinario_cierre']."'  -- fallo_disciplinario_cierre_admon - IN text
					  ,'".$array_data['estado_evento_cierre']."'  -- estado_evento_cierre_admon - IN text
					  ,'".$array_data['severidad_cierre']."'  -- severidad_cierre_admon - IN text
					  ,'".$array_data['fecha_creacion_registro']."'  -- fecha_creacion_registro - IN varchar(25)
					);
				";
				// echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
				$i++;
				// die;
			}

			echo "\n<br/>".date('Y-m-d H:i:s')." Fin cron tabla_temp_consolidado_accidentes";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			mysqli_query($this->conexion, "ROLLBACK");
			echo "<pre>";print_r($insert_tabla_db);
			echo "\n<br/> Error tabla_temp_consolidado_accidentes\n" . $e->getMessage();
			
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