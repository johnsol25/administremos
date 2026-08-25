<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano
* @date 2025-02-10
* @descripcion: consulta para guardar consolidacion de las transacciones realizadas los activos en el modulo control de activos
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
    Descripcion: metodo para consultar las novedades transacciones a los activos en el modulo control de activos 
    Editor: jjsolano
    Fecha: 2025-02-10
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d H:i:s')." Inicio cron tabla_temp_consolidado_transacciones_control_activos";

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'tabla_temp_consolidado_transacciones_control_activos';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);die;

			$campos_descartados = array('marca_remanofactura','calidad_repuesto_inicial','id_estructura_activo','id_detalle_transaccion');
			if(!$this->db->num_rows($data_tablas)){
				// // echo "<pre>data = ";print_r($data['num_rows']));
				// $drop_tabla_db = "
					// DROP TABLE IF EXISTS tabla_temp_consolidado_transacciones_control_activos;
				// ";
				// $this->db->consulta($drop_tabla_db);

				$create_tabla_db = "
					CREATE TABLE tabla_temp_consolidado_transacciones_control_activos (
						id_tabla int(11) NOT NULL AUTO_INCREMENT,
						id_activo_admon varchar(25) DEFAULT NULL,
						activo varchar(255) DEFAULT NULL,
						bodega_salida varchar(500) DEFAULT NULL,
						bodega_destino varchar(500) DEFAULT NULL,
						posicion_en_eje varchar(50) DEFAULT NULL,
						posicion_absoluta varchar(50) DEFAULT NULL,
						fecha_creacion varchar(25) DEFAULT NULL,
						fecha_inicio_tarea varchar(25) DEFAULT NULL,
						fecha_fin_tarea varchar(25) DEFAULT NULL,
						Valor_variable_de_control_nueva_del_activo varchar(100) DEFAULT NULL,
						variable_de_control_minima_del_activo varchar(100) DEFAULT NULL,
						valor_de_variable_de_control_nueva_en_el_montaje varchar(100) DEFAULT NULL,
						Valor_de_activo_nuevo varchar(100) DEFAULT NULL,
						Valor_de_activo_remanofacturado varchar(100) DEFAULT NULL,
						kilometraje varchar(255) DEFAULT NULL,
						calidad_repuesto varchar(500) DEFAULT NULL,
						Nombre_del_tecnico varchar(500) DEFAULT NULL,
						oficio varchar(500) DEFAULT NULL,
						id_tarea_teorica varchar(50) DEFAULT NULL,
						id_tarea_generada varchar(50) DEFAULT NULL,
						tarea_mantto varchar(1000) DEFAULT NULL,
						Pos_Vehiculo_montado_tarea varchar(500) DEFAULT NULL,
						id_orden_trabajo varchar(25) DEFAULT NULL,
						presion_actual varchar(500) DEFAULT NULL,
						observacion_tarea_mantto varchar(1000) DEFAULT NULL,
						transaccion varchar(1000) DEFAULT NULL,
						observacion_transaccion varchar(1000) DEFAULT NULL,
						estado_control_activo varchar(500) DEFAULT NULL,
						usuario_recibe_id varchar(1000) DEFAULT NULL,
						tipo_transaccion varchar(500) DEFAULT NULL,
						motivo_transaccion varchar(1000) DEFAULT NULL,
						marca_nueva varchar(1000) DEFAULT NULL,
						marca_temporal varchar(1000) DEFAULT NULL,
						parte varchar(1000) DEFAULT NULL,
						clase_parte varchar(1000) DEFAULT NULL,
						modelo varchar(1000) DEFAULT NULL,
						taxonomia1 varchar(1000) DEFAULT NULL,
						taxonomia2 varchar(1000) DEFAULT NULL,
						taxonomia3 varchar(1000) DEFAULT NULL,
						taxonomia4 varchar(1000) DEFAULT NULL,
						taxonomia5 varchar(1000) DEFAULT NULL,
						taxonomia6 varchar(1000) DEFAULT NULL,
						taxonomia7 varchar(1000) DEFAULT NULL,
						accion varchar(500) DEFAULT NULL,
						duracion_parcial_kms varchar(50) DEFAULT NULL,
						duracion_parcial_dia varchar(50) DEFAULT NULL,
						diferencia_mm varchar(50) DEFAULT NULL,
						desgaste_acumulado varchar(50) DEFAULT NULL,
						mm_restantes_de_llanta varchar(50) DEFAULT NULL,
						porcentaje_consumo_llanta varchar(50) DEFAULT NULL,
						`km/mm` varchar(50) DEFAULT NULL,
						costo_parcial varchar(50) DEFAULT NULL,
						costo_parcial_acumulado varchar(50) DEFAULT NULL,
						costo_por_km varchar(50) DEFAULT NULL,
						costo_por_dia varchar(50) DEFAULT NULL,
						costo_parcial_mm varchar(50) DEFAULT NULL,
						Duracion_total_por_cada_vida_en_km varchar(1000) DEFAULT NULL,
						Duracion_total_por_cada_vida_en_dias varchar(1000) DEFAULT NULL,
						mm_desecho varchar(100) DEFAULT NULL,
						costo_desecho varchar(100) DEFAULT NULL,
						indice_remanofactura varchar(100) DEFAULT NULL,
						precio_actual varchar(100) DEFAULT NULL,
						valor_restante varchar(100) DEFAULT NULL,
						porcentaje_consumo_desgaste varchar(100) DEFAULT NULL,
						id_criterio_calculo varchar(25) DEFAULT NULL,
						numero_ot_entre_bodegas varchar(50) DEFAULT NULL,	-- Numero OT entre bodegas
						numero_novedad_entre_bodegas varchar(50) DEFAULT NULL,	-- Numero novedad entre bodegas
						vin_activo varchar(255) DEFAULT NULL,
						codigo_alterno_activo varchar(50) DEFAULT NULL,
						motivo_desincorporacion varchar(1000) DEFAULT NULL,
						fecha_desincorporacion varchar(25) DEFAULT NULL,
						manera_desincorporacion varchar(1000) DEFAULT NULL,
						responsable_desincorporacion varchar(1000) DEFAULT NULL,
						fecha_creacion_registro VARCHAR(25),
						PRIMARY KEY (id_tabla)
					);
				";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);
			}else{
				// $delete_rows_tabla = "DELETE FROM tabla_temp_consolidado_transacciones_control_activos";
				// // echo '->'.$delete_rows_tabla;
				// $this->db->consulta($delete_rows_tabla);
			}





			$sql = "
				SELECT 
					id_tabla
					,CONCAT(id_activo_admon, fecha_creacion, id_tarea_teorica,  id_orden_trabajo, id_criterio_calculo) AS comparador
				FROM bdsao6comco_produccion.tabla_temp_consolidado_transacciones_control_activos
				-- WHERE 1=2
				ORDER BY id_tabla DESC 
				LIMIT 1
			";
			// die($sql);
			if($this->db->fetch_array($this->db->consulta($sql))){
				$max_id_tabla = $this->db->fetch_array($this->db->consulta($sql))['id_tabla'] + 1;
				$comparador_ultimo_registro = $this->db->fetch_array($this->db->consulta($sql))['comparador'];
			}else{
				$max_id_tabla = 1;
				$comparador_ultimo_registro = '';

			}
			// echo '<br/>  max_id_tabla '.$max_id_tabla;
			// echo '<br/>  comparador_ultimo_registro '.$comparador_ultimo_registro;
			// die('-');

			$select_2 = "
				SELECT 
				  temp_transacciones_control_activos.*
				  , tarea.id_tarea AS id_tarea_generada
				  , activo.Serie_VIN AS vin_activo
				  , activo.numero_serial_motor
				  , activo.codigo_alterno AS codigo_alterno_activo
				  , motivo_desincorporacion.nombre AS motivo_desincorporacion
				  , activo.fecha_desincorporacion
				  , activo.manera_desincorporacion
				  , activo.responsable_desincorporacion
				  , accion.nombre AS accion
				  , null AS bodega_salida
				  , null AS desgaste_acumulado
				  , null AS costo_parcial_acumulado
				  , null numero_novedad_entre_bodegas
				FROM temp_transacciones_control_activos
				INNER JOIN activo ON activo.id_activo = temp_transacciones_control_activos.id_activo
				LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = temp_transacciones_control_activos.id_tarea_teorica
				LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
				LEFT JOIN motivo_desincorporacion ON motivo_desincorporacion.id_motivo_desincorporacion = activo.id_motivo_desincorporacion
				LEFT JOIN tarea_politica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
				LEFT JOIN tarea ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica 
					AND tarea.id_orden_trabajo = temp_transacciones_control_activos.id_orden_trabajo
					AND tarea.id_activo = temp_transacciones_control_activos.id_activo
				WHERE 
				temp_transacciones_control_activos.id_tabla > COALESCE((
					-- Se obtiene el ultimo movimiento insertado en la tabla consolidado
					SELECT 
					  temp_transacciones_control_activos.id_tabla
					FROM temp_transacciones_control_activos
					WHERE 
					CONCAT(id_activo,fecha_creacion,id_tarea_teorica,id_orden_trabajo,id_criterio_calculo) = '$comparador_ultimo_registro'
				), 0)
			";
			// echo "<pre>";print_r($select_2);die('--');
			$resultados_2 = $this->db->consulta($select_2);
			$i = $max_id_tabla;
			$array_general_calidad_repuesto = [];$array_general_activo = [];$array_general_desgaste_consumo = [];$array_general_costo_parcial_acumulado = [];
			while($array_data = $this->db->fetch_array($resultados_2)){
				// echo "<pre>";print_r($array_data);

				$diferencia_mm = $array_data['diferencia_mm']?$array_data['diferencia_mm']:0;
				$costo_parcial = $array_data['costo_parcial']?$array_data['costo_parcial']:0;
// echo "<br/>=========================================>$i vez => id_activo = ".$array_data['id_activo']. ' :  diferencia_mm = '.$diferencia_mm;
				// Si hay cambio de activo o es el primer activo en la consulta
				if(!isset($array_general_activo[$i-1]) || $array_general_activo[$i-1] != $array_data['id_activo']){
					$desgaste_acumulado = 0;
					$costo_parcial_acumulado = 0;
				}else{
					if($array_general_activo[$i-1] == $array_data['id_activo'] && $array_general_calidad_repuesto[$i-1] == $array_data['calidad_repuesto']){
						$desgaste_acumulado = $array_general_desgaste_consumo[$i-1]+$diferencia_mm;
						// echo "<br/>desgaste_acumulado = ".$array_general_desgaste_consumo[$i-1] .'+ '.$diferencia_mm;
						$costo_parcial_acumulado = (float)$array_general_costo_parcial_acumulado[$i-1]+(float)$costo_parcial;
					}else{
						$desgaste_acumulado = 0;
						$costo_parcial_acumulado = 0;
						// echo "<br/>desgaste_acumulado = ".$desgaste_acumulado;
					}
				}

				$array_general_desgaste_consumo[$i] = $desgaste_acumulado;
// echo "<pre>array_general_desgaste_consumo = ";print_r($array_general_desgaste_consumo);
				$array_general_costo_parcial_acumulado[$i] = $costo_parcial_acumulado;

				$array_general_activo[$i] = $array_data['id_activo'];
				$array_general_calidad_repuesto[$i] = $array_data['calidad_repuesto'];

				$array_data['desgaste_acumulado'] = $desgaste_acumulado;
				$array_data['costo_parcial_acumulado'] = $costo_parcial_acumulado;

				// Se consulta la bodega destino de la transaccion anterior que es la de salida
				$bodega = "
					SELECT
						bodega_destino
					FROM temp_transacciones_control_activos 
					WHERE id_activo = $array_data[id_activo] AND fecha_creacion < '$array_data[fecha_creacion]'
					ORDER BY fecha_creacion DESC
					LIMIT 1
				";
				$consulta = $this->db->consulta($bodega);
				while($resultados = $this->db->fetch_array($consulta)){
					$array_data['bodega_salida'] = $resultados['bodega_destino'];
				}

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
					INSERT INTO tabla_temp_consolidado_transacciones_control_activos(
						id_tabla
						,id_activo_admon
						,activo
						,bodega_salida
						,bodega_destino
						,posicion_en_eje
						,posicion_absoluta
						,fecha_creacion
						,fecha_inicio_tarea
						,fecha_fin_tarea
						,Valor_variable_de_control_nueva_del_activo
						,variable_de_control_minima_del_activo
						,valor_de_variable_de_control_nueva_en_el_montaje
						,Valor_de_activo_nuevo
						,Valor_de_activo_remanofacturado
						,kilometraje
						,calidad_repuesto
						,Nombre_del_tecnico
						,oficio
						,id_tarea_teorica
						,id_tarea_generada
						,tarea_mantto
						,Pos_Vehiculo_montado_tarea
						,id_orden_trabajo
						,presion_actual
						,observacion_tarea_mantto
						,transaccion
						,observacion_transaccion
						,estado_control_activo
						,usuario_recibe_id
						,tipo_transaccion
						,motivo_transaccion
						,marca_nueva
						,marca_temporal
						,parte
						,clase_parte
						,modelo
						,taxonomia1
						,taxonomia2
						,taxonomia3
						,taxonomia4
						,taxonomia5
						,taxonomia6
						,taxonomia7
						,accion
						,duracion_parcial_kms
						,duracion_parcial_dia
						,diferencia_mm
						,desgaste_acumulado
						,mm_restantes_de_llanta
						,porcentaje_consumo_llanta
						,`km/mm`
						,costo_parcial
						,costo_parcial_acumulado
						,costo_por_km
						,costo_por_dia
						,costo_parcial_mm
						,Duracion_total_por_cada_vida_en_km
						,Duracion_total_por_cada_vida_en_dias
						,mm_desecho
						,costo_desecho
						,indice_remanofactura
						,precio_actual
						,valor_restante
						,porcentaje_consumo_desgaste
						,id_criterio_calculo
						,numero_ot_entre_bodegas
						,numero_novedad_entre_bodegas
						,vin_activo
						,codigo_alterno_activo
						,motivo_desincorporacion
						,fecha_desincorporacion
						,manera_desincorporacion
						,responsable_desincorporacion
						,fecha_creacion_registro
					) VALUES (
						$i -- id_tabla - IN int(11)
						,'".$array_data['id_activo']."'  -- id_activo_admon - IN varchar(1000)
						,'".$array_data['activo']."'  -- activo - IN varchar(1000)
						,'".$array_data['bodega_salida']."'  -- bodega_salida - IN varchar(1000)
						,'".$array_data['bodega_destino']."'  -- bodega_destino - IN varchar(1000)
						,'".$array_data['posicion_en_eje']."'  -- posicion_en_eje - IN varchar(1000)
						,'".$array_data['posicion_absoluta']."'  -- posicion_absoluta - IN varchar(1000)
						,'".$array_data['fecha_creacion']."'  -- fecha_creacion - IN varchar(1000)
						,'".$array_data['fecha_inicio_tarea']."'  -- fecha_inicio_tarea - IN varchar(1000)
						,'".$array_data['fecha_fin_tarea']."'  -- fecha_fin_tarea - IN varchar(1000)
						,'".$array_data['Valor_variable_de_control_nueva_del_activo']."'  -- Valor_variable_de_control_nueva_del_activo - IN varchar(1000)
						,'".$array_data['variable_de_control_minima_del_activo']."'  -- variable_de_control_minima_del_activo - IN varchar(1000)
						,'".$array_data['valor_de_variable_de_control_nueva_en_el_montaje']."'  -- valor_de_variable_de_control_nueva_en_el_montaje - IN varchar(1000)
						,'".$array_data['Valor_de_activo_nuevo']."'  -- Valor_de_activo_nuevo - IN varchar(1000)
						,'".$array_data['Valor_de_activo_remanofacturado']."'  -- Valor_de_activo_remanofacturado - IN varchar(1000)
						,'".$array_data['kilometraje']."'  -- kilometraje - IN varchar(1000)
						,'".$array_data['calidad_repuesto']."'  -- calidad_repuesto - IN varchar(1000)
						,'".$array_data['Nombre_del_tecnico']."'  -- Nombre_del_tecnico - IN varchar(1000)
						,'".$array_data['oficio']."'  -- oficio - IN varchar(1000)
						,'".$array_data['id_tarea_teorica']."'  -- id_tarea_teorica - IN varchar(1000)
						,'".$array_data['id_tarea_generada']."'  -- id_tarea_teorica - IN varchar(1000)
						,'".$array_data['tarea_mantto']."'  -- tarea_mantto - IN varchar(1000)
						,'".$array_data['Pos_Vehiculo_montado_tarea']."'  -- Pos_Vehiculo_montado_tarea - IN varchar(1000)
						,'".$array_data['id_orden_trabajo']."'  -- id_orden_trabajo - IN varchar(1000)
						,'".$array_data['presion_actual']."'  -- presion_actual - IN varchar(1000)
						,'".$array_data['observacion_tarea_mantto']."'  -- observacion_tarea_mantto - IN varchar(1000)
						,'".$array_data['transaccion']."'  -- transaccion - IN varchar(1000)
						,'".$array_data['observacion_transaccion']."'  -- observacion_transaccion - IN varchar(1000)
						,'".$array_data['estado_control_activo']."'  -- estado_control_activo - IN varchar(1000)
						,'".$array_data['usuario_recibe_id']."'  -- usuario_recibe_id - IN varchar(1000)
						,'".$array_data['tipo_transaccion']."'  -- tipo_transaccion - IN varchar(1000)
						,'".$array_data['motivo_transaccion']."'  -- motivo_transaccion - IN varchar(1000)
						,'".$array_data['marca_nueva']."'  -- marca_nueva - IN varchar(1000)
						,'".$array_data['marca_temporal']."'  -- marca_temporal - IN varchar(1000)
						,'".$array_data['parte']."'  -- parte - IN varchar(1000)
						,'".$array_data['clase_parte']."'  -- clase_parte - IN varchar(1000)
						,'".$array_data['modelo']."'  -- modelo - IN varchar(1000)
						,'".$array_data['taxonomia1']."'  -- taxonomia1 - IN varchar(1000)
						,'".$array_data['taxonomia2']."'  -- taxonomia2 - IN varchar(1000)
						,'".$array_data['taxonomia3']."'  -- taxonomia3 - IN varchar(1000)
						,'".$array_data['taxonomia4']."'  -- taxonomia4 - IN varchar(1000)
						,'".$array_data['taxonomia5']."'  -- taxonomia5 - IN varchar(1000)
						,'".$array_data['taxonomia6']."'  -- taxonomia6 - IN varchar(1000)
						,'".$array_data['taxonomia7']."'  -- taxonomia7 - IN varchar(1000)
						,'".$array_data['accion']."'  -- accion - IN varchar(1000)
						,'".$array_data['duracion_parcial_kms']."'  -- duracion_parcial_kms - IN varchar(1000)
						,'".$array_data['duracion_parcial_dia']."'  -- duracion_parcial_dia - IN varchar(1000)
						,'".$array_data['diferencia_mm']."'  -- diferencia_mm - IN varchar(1000)
						,'".$array_data['desgaste_acumulado']."'  -- desgaste_acumulado - IN varchar(1000)
						,'".$array_data['mm_restantes_de_llanta']."'  -- mm_restantes_de_llanta - IN varchar(1000)
						,'".$array_data['porcentaje_consumo']."'  -- porcentaje_consumo_llanta - IN varchar(1000)
						,'".$array_data['km/mm']."'  -- km/mm - IN varchar(1000)
						,'".$array_data['costo_parcial']."'  -- costo_parcial - IN varchar(1000)
						,'".$array_data['costo_parcial_acumulado']."'  -- costo_parcial_acumulado - IN varchar(1000)
						,'".$array_data['costo_por_km']."'  -- costo_por_km - IN varchar(1000)
						,'".$array_data['costo_por_dia']."'  -- costo_por_dia - IN varchar(1000)
						,'".$array_data['costo_parcial_mm']."'  -- costo_parcial_mm - IN varchar(1000)
						,'".$array_data['Duracion_total_por_cada_vida_en_km']."'		-- Duracion_total_por_cada_vida_en_km varchar(1000) DEFAULT NULL,
						,'".$array_data['Duracion_total_por_cada_vida_en_dias']."'		-- Duracion_total_por_cada_vida_en_dias varchar(1000) DEFAULT NULL,
						,'".$array_data['mm_desecho']."'		-- mm_desecho varchar(100) DEFAULT NULL,
						,'".$array_data['costo_desecho']."'		-- costo_desecho varchar(100) DEFAULT NULL,
						,'".$array_data['indice_remanofactura']."'		-- indice_remanofactura varchar(100) DEFAULT NULL,
						,'".$array_data['precio_actual']."'		-- precio_actual varchar(100) DEFAULT NULL,
						,'".$array_data['valor_restante']."'		-- valor_restante varchar(100) DEFAULT NULL,
						,'".$array_data['porcentaje_consumo_desgaste']."'		-- porcentaje_consumo_desgaste varchar(100) DEFAULT NULL,
						,'".$array_data['id_criterio_calculo']."'		-- id_criterio_calculo varchar(25) DEFAULT NULL,
						,'".$array_data['id_orden_trabajo']."'  -- numero_ot_entre_bodegas - IN varchar(1000)
						,'".$array_data['numero_novedad_entre_bodegas']."'  -- numero_novedad_entre_bodegas - IN varchar(1000)
						,'".$array_data['vin_activo']."'  -- vin_activo - IN varchar(1000)
						,'".$array_data['codigo_alterno_activo']."'  -- codigo_alterno_activo - IN varchar(1000)
						,'".$array_data['motivo_desincorporacion']."'  -- motivo_desincorporacion - IN varchar(1000)
						,'".$array_data['fecha_desincorporacion']."'  -- fecha_desincorporacion - IN varchar(1000)
						,'".$array_data['manera_desincorporacion']."'  -- manera_desincorporacion - IN varchar(1000)
						,'".$array_data['responsable_desincorporacion']."'  -- responsable_desincorporacion - IN varchar(1000)
						,'".date('Y-m-d H:i:s')."'	-- fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
					);
				";
				// echo "\n<br/><pre>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
				$i++;
			}

			echo " \n <br/>".date('Y-m-d H:i:s')." Fin cron tabla_temp_consolidado_transacciones_control_activos";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n<br/> Error tabla_temp_consolidado_transacciones_control_activos\n" . $e->getMessage();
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