<?php
/*
* @author jsolano
* @date 2023-08-15
* @descripcion: importar movimientos de almacen siesa
*/
class importacion {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
		
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__); 
		@include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta de las salidas de almacen siesa
    Editor: jsolano
    Fecha: 2023-07-25
	*/
    public function importar_documentos() {
		set_time_limit(0);
		ini_set('memory_limit', '512M');
        try {
			$fecha_inicial = '2017-01-01';
			// $fecha_inicial = '2020-06-01';

			$dt = new DateTime($fecha_inicial);
			$dt->modify('last day of this month');
			$ultimodiames = $dt->format('Y-m-d');

			$fini = $fecha_inicial;
			$ffin = $ultimodiames;
			
			$tabla = "SHOW TABLES LIKE 'temp_movimientos_siesa';";
			$existe_tabla = $this->db->fetch_array($this->db->consulta($tabla));
			// echo "<pre>data = ";print_r($existe_tabla);
			if($existe_tabla){
				$fecha_consulta = "
					SELECT
						max(fecha_transaccion_siesa)
						, DATE_FORMAT(DATE_ADD(MAX(fecha_transaccion_siesa), INTERVAL 1 MONTH), '%Y-%m-01') AS fecha_ini
						, (SELECT LAST_DAY(DATE_ADD(max(fecha_transaccion_siesa), INTERVAL 1 MONTH))) AS fecha_fin
					FROM temp_movimientos_siesa
				";
				// echo "<pre>$fecha_consulta";
				$resultados = $this->db->fetch_array($this->db->consulta($fecha_consulta));
				if($resultados['fecha_ini']){
					$fini = $resultados['fecha_ini'];
					$ffin = $resultados['fecha_fin'];
				}

				// $delete_tabla_db = "
					// DELETE FROM temp_movimientos_siesa 
					// WHERE fecha_transaccion_siesa = (date_add(cast(max(fecha_transaccion_siesa) as date), interval -1 day))
				// ";
				// echo "<pre> $create_tabla_db"; // die;
			}

			if($ffin == '2025-06-30'){
				die('terminar');
			}

			// Si se cambia de mes. Se actualiza mes anterior
			if(date('d') == 10){
				$hoy = date('Y-m-d');
				$delete_tabla_db = "
					DELETE FROM temp_movimientos_siesa 
					WHERE fecha_transaccion_siesa BETWEEN 
						(DATE_FORMAT(DATE_SUB('$hoy', INTERVAL 1 MONTH), '%Y-%m-01'))
						AND
						(LAST_DAY(DATE_SUB('$hoy', INTERVAL 1 MONTH)))
				";
				// echo "<pre> $create_tabla_db"; // die;
				$this->db->consulta($delete_tabla_db);

				// Crear objeto DateTime
				$dt = new DateTime($hoy);

				// Ir al mes anterior
				$dt->modify('first day of last month');
				$primerDia = $dt->format('Y-m-d');

				// Clonar el objeto y obtener el último día del mes anterior
				$ultimoDia = (clone $dt)->modify('last day of this month')->format('Y-m-d');
				
				$fini = $primerDia;
				$ffin = $ultimoDia;
				die('pimer dia');
			}

// $fini = '2020-06-01';
// $ffin =	'2020-08-31';

        	$transaction = mysqli_query($this->conexion, "START TRANSACTION");
			echo " \n ".date('Y-m-d H:i:s')." Inicio importar movimientos almacen sistema siesa. Entre las fechas $fini y $ffin \n";

			if(isset($this->params['consumo_ws_siesa']) && !empty($this->params['consumo_ws_siesa'])){
				// Error en conexión
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL => $this->params['consumo_ws_siesa']['Ip'],
					CURLOPT_HEADER => true,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_TIMEOUT => 5,
					CURLOPT_CONNECTTIMEOUT => 5
					)
				);

				$headers = explode("\n", curl_exec($curl));
				curl_close($curl);
				sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
				//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
				$accepted_response = array( 200, 301, 302 );
				// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
				if(!in_array($httpcode, $accepted_response)) {
					mysqli_query($this->conexion, "ROLLBACK");
					die('Error en conexión a siesa.');
				}

				$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
				$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
				$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
				$id_usuario = 1;

				$varctrl = "
					SELECT
						id_variable_control, codigo, nombre
					FROM variable_control WHERE id_empresa = $id_empresa
				";
				$consulta_varctrl = $this->db->consulta($varctrl);
				$array_varctrl = [];
				while ($fila = $consulta_varctrl->fetch_assoc()) {
					$array_varctrl[$fila['id_variable_control']] = [
						'codigo' => strtoupper($fila['codigo']),
						'nombre' => strtoupper($fila['nombre']),
					];
				}

				$fecIniOpe = "
					SELECT 
						ubicacion.codigo AS centro_costo
						, ubicacion.nombre AS nombre_centro_costo
						, activo.codigo AS codigo_activo
						, activo.nombre
						, activo.fecha_inicio_operacion
					FROM activo
					INNER JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = activo.id_estructura_arbol AND id_arbol = 1 AND estructura_arbol.activate = 1
						AND estructura_arbol.id_estructura_activo IN (
							SELECT id_estructura_arbol 
							FROM estructura_arbol WHERE id_arbol = 1 AND estructura_arbol_padre_id = 0
						)
					LEFT JOIN ubicacion ON ubicacion.id_ubicacion = activo.id_ubicacion AND ubicacion.id_empresa = $id_empresa
					WHERE ubicacion.codigo IS NOT NULL AND ubicacion.codigo != ''
					-- AND ubicacion.codigo = '2199'
				";
				$consulta_feciniope = $this->db->consulta($fecIniOpe);
				$array_activo = [];
				while ($fila = $consulta_feciniope->fetch_assoc()) {
					$array_activo[$fila['centro_costo']][] = [
						'codigo' => strtoupper($fila['codigo_activo']),
						'nombre' => strtoupper($fila['nombre']),
						'centro_costo' => strtoupper($fila['centro_costo']),
						'nombre_centro_costo' => strtoupper($fila['nombre_centro_costo']),
						'fecha_inicio_operacion' => $fila['fecha_inicio_operacion'],
					];
				}

				// Validar que no haya un centro de costo asociado a mas de una activo padre. Es decir que el activo este asociado al nodo raiz de los activos (TAXONOMÍA ACTIVOS SAO6)
				$error_centro_costo = '';
				foreach($array_activo AS $array_activos_aux){
					// echo "<pre>array_activos_aux ";print_r($array_activos_aux);
					// echo count($array_activos_aux);

					if(count($array_activos_aux) > 1){
						// echo "<pre>array_activos_aux ";print_r($array_activos_aux);
						foreach($array_activos_aux AS $key2 => $array_activos_aux2){
							// echo "<pre>array_activos_aux2 ";print_r($array_activos_aux2);
							if($key2 == 0){
								$error_centro_costo.="<p>Por favor revise el centro de costo $array_activos_aux2[nombre_centro_costo] para los activos. No puede estar asociado mas de una vez</p>";
							}
							$error_centro_costo.="<li>$array_activos_aux2[codigo] - $array_activos_aux2[nombre]</li>";
						}
					}
				}

// die('error_centro_costo '.$error_centro_costo);

				if($error_centro_costo){
					// echo "<pre>";print_r($array_errores_archivo);die;
					$mensaje = '<h2>ERRORES IMPORTACIÓN MOVIMIENTOS SIESA</h2>';
					$mensaje.= '<p>A continuación se relaciona los errores presentados con los centros de costo para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';
					$mensaje.= $error_centro_costo;

					$mensaje.='
						<table style="color:red">
							<tr>
								<td>
									<img src="../web/img/sigman.png" alt="">
								</td>
								<td>
									<em><b>
										ADMINISTREMOS - SIGMANSAS SAS<br/>
										Departamento de Sistemas
									</b></em>
								</td>
							</tr>
						</table>
					';
					// echo $mensaje;die;

					$value['nombre_alerta'] = 'Importación Movimientos SIESA';
					$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
					$value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
					$value['destinatarios']['alexandra.otalora@sao6.com.co'] = 'Alexandra Otalora';
					$value['destinatarios']['maribel.salazar@sao6.com.co'] = 'Maribel Salazar';
					$this->sendMail($mensaje, $value);
					echo "<br>____________________________________________________________________________________________________________________</br>";
					die();
				}

				$partes = "
					SELECT 
						parte.id_parte
						, parte.referencia_inteligente
						, parte.nombre
						, parte_marca.id_parte_marca
						, parte_marca.referencia_alterna
						, parte_marca.descripcion_extension
						, modelo.nombre AS modelo_parte
						, calidad_repuesto.nombre AS calidad_repuesto
						, sistema_medida.codigo AS cod_unidad_medida
						, sistema_medida.nombre AS unidad_medida
						, estructura_arbol.taxonomia
					FROM parte
					INNER JOIN parte_marca ON parte_marca.parte_id = parte.id_parte AND parte_marca.activate = 1
					LEFT JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					LEFT JOIN parte_marca_relacion_tmaestra ON parte_marca_relacion_tmaestra.id_parte_marca = parte_marca.id_parte_marca AND parte_marca_relacion_tmaestra.activate = 1
					LEFT JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = parte_marca_relacion_tmaestra.id_calidad_repuesto AND parte.id_empresa = calidad_repuesto.id_empresa
					LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = parte.unidad_medida_compra_id
					LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol
					WHERE parte.id_empresa = $id_empresa
-- AND parte.referencia_inteligente = 'RMLU0007' 
-- AND parte_marca.referencia_alterna = '20109214A'
				";
				// echo "<pre>partes = $partes";die;
				$consulta = $this->db->consulta($partes);
				$array_partes = [];$array_data_partes = [];$array_data_partes_extensiones = [];
				while($resultados = $this->db->fetch_array($consulta)){
					$array_partes[trim(strtoupper($resultados['referencia_inteligente']))] = $resultados['id_parte'];

						$array_data_partes[$resultados['id_parte']] = [
							'referencia_inteligente' => $resultados['referencia_inteligente']
							, 'descripcion_parte' => $resultados['nombre']
							, 'id_parte_marca' => $resultados['id_parte_marca']
							, 'extension' => $resultados['referencia_alterna']
							, 'descripcion_extension' => $resultados['descripcion_extension']
							, 'modelo_parte' => $resultados['modelo_parte']
							, 'calidad_repuesto' => $resultados['calidad_repuesto']
							, 'cod_unidad_medida' => $resultados['cod_unidad_medida']
							, 'unidad_medida' => $resultados['unidad_medida']
							, 'taxonomia' => $resultados['taxonomia']
						];

						$array_data_partes_extensiones[$resultados['id_parte']][$resultados['referencia_alterna']] = [
							'referencia_inteligente' => $resultados['referencia_inteligente']
							, 'descripcion_parte' => $resultados['nombre']
							, 'id_parte_marca' => $resultados['id_parte_marca']
							, 'extension' => $resultados['referencia_alterna']
							, 'descripcion_extension' => $resultados['descripcion_extension']
							, 'modelo_parte' => $resultados['modelo_parte']
							, 'calidad_repuesto' => $resultados['calidad_repuesto']
							, 'cod_unidad_medida' => $resultados['cod_unidad_medida']
							, 'unidad_medida' => $resultados['unidad_medida']
							, 'taxonomia' => $resultados['taxonomia']
						];
				}
				// echo "<pre>array_partes = ";print_r($array_partes);die;
				// echo "<pre>array_data_partes = ";print_r($array_data_partes);  die;
				// echo "<pre>array_data_partes_extensiones = ";print_r($array_data_partes_extensiones);  die;

				$ultimas_actualizaciones_varctrl = "
					SELECT
						id_variable_control,
						activo.codigo,
						max(cast(fecha_lectura AS date)) AS fecha_lectura
					FROM valor_variable_activo
					INNER JOIN activo ON activo.id_activo = valor_variable_activo.id_activo
					WHERE fuente_actualizacion = 'SYSFA'
					GROUP BY 1,2
				";
				$consulta_varvalctrl = $this->db->consulta($ultimas_actualizaciones_varctrl);
				$array_varvalctrl = [];
				while ($fila_varvalctrl = $consulta_varvalctrl->fetch_assoc()) {
					$array_varvalctrl[strtoupper($fila_varvalctrl['codigo'])][$fila_varvalctrl['id_variable_control']] = $fila_varvalctrl['fecha_lectura'];
				}
				// echo "<pre>array_varvalctrl = ";print_r($array_varvalctrl);

				try {
					$sql = "
						SELECT 
						  MAX((LENGTH(taxonomia) - LENGTH(REPLACE(taxonomia, '|', '')))) + 1 AS cant_max_niveles
						FROM estructura_arbol
						WHERE activate = 1 AND id_arbol = 3
					";
					$numero_niveles_taxomia = $this->db->fetch_array($this->db->consulta($sql))['cant_max_niveles'];
					$campos_taxonomia = '';$campos_insert_taxonomia = '';
					for($t=0;$t<$numero_niveles_taxomia;$t++){
						$campos_taxonomia.=', taxonomia_'.($t+1).' varchar(1000)';
						$campos_insert_taxonomia.=', taxonomia_'.($t+1);
					}

					$create_tabla_db = "
						CREATE TABLE IF NOT EXISTS temp_movimientos_siesa (
							codigo_bodega_siesa varchar(100)		-- codigo_bodega
							, descripcion_bodega_siesa varchar(1000)		-- descripcion_bodega
							, descripcion_extension_admon varchar(1000)		-- descripcion_extension_admon
							, descripcion_extension_siesa varchar(1000)		-- descripcion_extension
							, unidad_medida_siesa varchar(100)		-- unidad_medida_siesa
							, codigo_unidad_medida_admon varchar(100)		-- codigo_unidad_medida_admon
							, unidad_medida_admon varchar(100)		-- unidad_medida_admon
							, id_parte_administremos int(11)		-- id_parte_administremos
							, descripcion_parte_admon varchar(1000)		-- descripcion_parte_admon

							, descripcion_parte_siesa	varchar(100)	-- descripcion_parte
							, referencia_inteligente_siesa varchar(100)		-- referencia_inteligente

							, referencia_inteligente_admon varchar(100)
							, codigo_extension_siesa varchar(100)
							, codigo_extension_admon varchar(100)		-- extension
							, codigo_documento_transaccion_siesa varchar(100)	-- codigo_documento_transaccion
							, descripcion_documento_transaccion_siesa varchar(1000)	-- descripcion_documento_transaccion
												  
							, numero_documento_transaccion_siesa varchar(100)	-- numero_documento_transaccion
												  
							, id_orden_trabajo_admon varchar(50)		-- id_orden_trabajo
							, consecutivo_item_siesa varchar(10)		-- consecutivo_item_siesa

							, fecha_transaccion_siesa varchar(30)		-- fecha_transaccion
							, lote_siesa varchar(100)	-- lote
							, cantidad_entrada_siesa varchar(100)	-- cantidad_entrada
							, cantidad_salida_siesa varchar(100)	-- cantidad_salida
							, codigo_tipo_inventario_siesa varchar(100)	-- tipo_inventario
							, subsistema_siesa_tipoinventario_admon varchar(100)	-- subsistema
							, documento_proveedor_siesa varchar(100)	-- tercero
							, nombre_proveedor_siesa varchar(100)	-- nombre_tercero
							, centro_costo_siesa varchar(100)	-- centro_costo
							, descripcion_centro_costo_siesa varchar(1000)	-- descripcion_centro_costo
							, codigo_motivo_transaccion_siesa varchar(100)	-- codigo_motivo_transaccion
							, descripcion_motivo_transaccion_siesa varchar(1000)	-- descripcion_motivo_transaccion
							, ubicacion_bodega_siesa varchar(100)	-- ubicacion_bodega
							, cantidad_neta_siesa varchar(25)		-- cantidad_neta_siesa
							, costo_promedio_entrada_siesa varchar(30)	-- costo_promedio_entrada
							, costo_promedio_salida_siesa varchar(30)	-- costo_promedio_salida
							, costo_promedio_neto_siesa varchar(30)	-- costo_promedio_neto
							, notas_documento_siesa varchar(1000)	-- notas_documento
							, id_tarea_solicitada_admon varchar(50)	  -- id_tarea_solicitada
							, estado_registro_siesa varchar(1)          -- f350_ind_estado
							, estado_documento_siesa varchar(100)       -- estado_documento
							, usuario_aprobacion_siesa varchar(100)     -- usuario_aprobacion 
							, usuario_creacion_siesa varchar(100)       -- usuario_creacion
							, fecha_creacion_siesa varchar(30)          -- fecha_creacion
							, f470_rowid_numero_transaccion varchar(100)		--  rowid de numero de transacción
							$campos_taxonomia

							-- CAMPO Clase vehículo calculado con los cetros de costo (calculado)
							, modelo_parte_admon varchar(100)	-- Modelo parte Admon
							, siesa_cantidad varchar(20)		-- siesa_cantidad
							, siesa_costo varchar(20)		-- siesa_costo

							, anio_transaccion varchar(10)		-- anio_transaccion
							, mes_transaccion varchar(10)		-- mes_transaccion
							, dia_transaccion varchar(10)		-- dia_transaccion
							, nombre_dia_transaccion varchar(25)		-- nombre_dia_transaccion
							-- CAMPO CONSECUTIVO TIPO INVENTARIO (SIESA)
							, costo_entrada_servicio_siesa  varchar(25)	-- costo_entrada_servicio
							, cantidad_entrada_servicio_siesa  varchar(25)	-- cantidad_entrada_servicio
							, costo_neto varchar(30)		-- costo_neto
							, cantidad_neta varchar(25)		-- cantidad_neta
							, calidad_repuesto varchar(100)		-- calidad_repuesto
							-- CAMPO MOTIVOS DE TRANSACCIÓN (Entrada, salida) (SIESA)
							, linea_siesa_clase_activo_admon varchar(100)		-- linea
							, sublinea_siesa_grupoinventario_admon varchar(100)     -- sublinea
							, grupo_siesa_subgrupoinventario_admon varchar(100)        -- grupo
							, origen_siesa_lugarprocedencia_admon varchar(100)       -- origen
							, marca_siesa_marca_admon varchar(100)		-- marca
							, politica_siesa_politica_admon varchar(100)		-- politica

							, fecha_montaje_parte varchar(50)
							, fecha_desmontaje_parte varchar(50)

							-- , fecha_ultima_variable_control_historica_dias_operados varchar(50)
							-- , variable_acumulado_dias_operados varchar(50)
							, variable_control_montaje_dias_operados varchar(50)		-- variable_control_montaje_dias
							, variable_control_desmontaje_dias_operados varchar(50)		-- variable_control_desmontaje_dias
							, duracion_dias_operados varchar(50)		-- duracion_dias

							-- , fecha_ultima_variable_control_historica_dias_transcurridos varchar(50)
							-- , variable_acumulado_dias_transcurridos varchar(50)
							, variable_control_montaje_dias_transcurridos varchar(50)		-- variable_control_montaje_dias_transcurridos
							, variable_control_desmontaje_dias_transcurridos varchar(50)	-- duracion_dias_transcurridos
							, duracion_dias_transcurridos varchar(100)	-- duracion_dias_transcurridos

							-- , fecha_ultima_variable_control_historica_kms varchar(50)
							-- , variable_acumulado_kms varchar(50)
							, variable_control_montaje_kms varchar(100)		-- variable_control_montaje_kms
							, variable_control_desmontaje_kms varchar(100)		-- variable_control_desmontaje_kms
							, duracion_kms varchar(100)		-- duracion_kms

							-- , fecha_ultima_variable_control_historica_hrs varchar(50)
							-- , variable_acumulado_hrs varchar(50)
							, variable_control_montaje_hrs varchar(50)		-- variable_control_montaje_hrs
							, variable_control_desmontaje_hrs varchar(50)		-- variable_control_desmontaje_hrs
							, duracion_hrs varchar(50)		-- duracion_hrs

							, nro_requisicion_admin varchar(50)		-- nro_requisicion_admin
							, cant_requisicion_admin varchar(50)	-- cant_requisicion_admin
							, nro_requisicion_siesa varchar(50)		-- nro_requisicion_siesa
							, cantidad_requisicion_siesa varchar(50)		-- cantidad_requisicion_siesa
							, zona_maquina varchar(100)		-- zona_maquina

							-- COLUMNAS ADICIONALES AL REQUERIMIENTO
							, f350_id_clase_docto_transaccion_siesa varchar(10)
							, ot_siesa varchar(100)
							-- , f_tercero_razon_soc varchar(100)
							, f470_rowid_mov_inv_base_nota varchar(100)
							, fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
						);
					";

					// echo "<pre> $create_tabla_db"; // die;
					$this->db->consulta($create_tabla_db);

					$client = new \SoapClient(
						$this->params['consumo_ws_siesa']['Ip'], 
						array(
							'wsdl_cache' => 0
							, 'trace' => true
							, "exceptions" => true
							, 'cache_wsdl' => WSDL_CACHE_NONE
							, 'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
						)
					);

					$pvstrxmlParametros = "
						<Consulta>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
							<IdConsulta>MOVIMIENTOS_INVENTARIO</IdConsulta>
							<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
							<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
							<Parametros>
								<p_fini>".$fini."</p_fini>
								<p_ffin>".$ffin."</p_ffin>
							</Parametros>
						</Consulta>
					";
					// echo "<pre><hr>";print_r($pvstrxmlParametros); // die;
					$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
					if(isset(json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet'])){
						$resp = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
						// echo "<pre>resp = ";print_r($resp);
						// echo "<pre>count resp = ";print_r(count($resp));
						// die;

						foreach($resp AS $data){
// echo "<pre>data = ";print_r($data); // die;
// if(isset($data['centro_costo']) && $data['referencia_inteligente'] == 'RMAD0010' AND /*$data['extension'] == '20109214A' AND*/ $data['centro_costo'] == '131-39' AND $data['codigo_documento_transaccion'] == 'SCI'){
							// echo "<pre>data = ";print_r($data); // die;
							$id_parte = isset($array_partes[trim($data['referencia_inteligente'])])?$array_partes[trim(strtoupper($data['referencia_inteligente']))]:null;
							// Se importa solo documentos aprobados
							if(isset($data['usuario_aprobacion'])){
								$id_tarea_solicitada = null;
								if(is_array($data['id_tarea_solicitada'])){
									$id_tarea_solicitada = isset($data['id_tarea_solicitada'][0])?trim($data['id_tarea_solicitada'][0]):null;
								}else{
									if($data['id_tarea_solicitada']){
										$id_tarea_solicitada = trim($data['id_tarea_solicitada']);
									}
								}

								if($id_tarea_solicitada){
									$posicion = strpos($id_tarea_solicitada, ' ');
									$id_tarea_solicitada = substr($id_tarea_solicitada, 0, $posicion);
								}
								$data['id_tarea_solicitada'] = $id_tarea_solicitada;

								// Si no hay extension, no se pude obtener la calidad_repuesto y modelo_parte
								$data['calidad_repuesto'] = null;
								$data['modelo_parte'] = null;
								if(isset($data['extension']) && isset($array_data_partes_extensiones[$id_parte][$data['extension']])){
									$data['calidad_repuesto'] = $array_data_partes_extensiones[$id_parte][$data['extension']]['calidad_repuesto'];
									$data['modelo_parte'] = $array_data_partes_extensiones[$id_parte][$data['extension']]['modelo_parte'];
								}

								// Calculo para salidas
								if($data['f350_id_clase_docto'] == $this->params['id_codigo_sa_siesa']){
									if($id_tarea_solicitada){
										$tarea = "
											SELECT
												t_ant.id_tarea, t_ant.fecha_fin, t_ant.id_tarea_politica, t_ant.id_activo
												, t_ant.id_variable_control, t_ant.valor_var_actual, t_ant.duracion_parte, activo.fecha_inicio_operacion
												, zona_maquina.nombre AS id_zona_maquina
												, activo.codigo AS codigo_activo, variable_control.nombre AS nombre_variable_control
											FROM tarea AS t_ant
											INNER JOIN tarea AS t_act ON t_act.id_tarea = $id_tarea_solicitada AND t_act.id_tarea_politica = t_ant.id_tarea_politica 
												AND t_act.id_activo = t_ant.id_activo AND t_act.id_zona_maquina = t_ant.id_zona_maquina
											INNER JOIN activo ON activo.id_activo = t_ant.id_activo
											INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = t_ant.id_zona_maquina
											INNER JOIN variable_control ON variable_control.id_variable_control = t_ant.id_variable_control
											WHERE t_ant.id_tarea_politica = t_act.id_tarea_politica
												AND t_ant.id_activo = t_act.id_activo AND t_ant.id_zona_maquina = t_act.id_zona_maquina
											ORDER BY t_ant.fecha_fin DESC
											LIMIT 2;
										";
										$consulta_tarea = $this->db->consulta($tarea);
										// echo "\n ->num_rows = ".$consulta_tarea->num_rows;
										if($consulta_tarea->num_rows == 1) {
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

												$id_variable_control = $fila['id_variable_control'];
												$valor_var_actual_desmontaje = $fila['valor_var_actual'];
												$valor_var_actual_montaje = 0;
												$duracion_parte = $fila['duracion_parte'];
												$id_zona_maquina = $fila['id_zona_maquina'];

												$fecha_fin = $fila['fecha_fin'];
												$nombre_variable_control = $fila['nombre_variable_control'];
												$codigo_activo = $fila['codigo_activo'];
											}
										}else{
											if($consulta_tarea->num_rows == 2) {
												// Iterar sobre los resultados
												$i=0;
												while ($fila = $consulta_tarea->fetch_assoc()) {
													// echo "<pre>fila = ";print_r($fila);
													if($i == 0){
														$fecha_fin1 = $fila['fecha_fin'];	// Fecha desmontaje
														// Convertir las fechas a timestamps
														$timestamp1 = strtotime($fila['fecha_inicio_operacion']);
														$timestamp2 = strtotime($fila['fecha_fin']);
														// Calcular la diferencia en segundos
														$diferenciaSegundos = abs($timestamp2 - $timestamp1);
														// Calcular la diferencia en días
														$variable_control_parte_dias_desmontaje = floor($diferenciaSegundos / (60 * 60 * 24));

														$id_variable_control = $fila['id_variable_control'];
														$valor_var_actual_desmontaje = $fila['valor_var_actual'];
														$duracion_parte = $fila['duracion_parte'];
														$id_zona_maquina = $fila['id_zona_maquina'];

														$nombre_variable_control = $fila['nombre_variable_control'];
														$codigo_activo = $fila['codigo_activo'];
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
													}

													$i++;
												}
											}
										}
										$duracion_parte_dias = $variable_control_parte_dias_desmontaje - $variable_control_parte_dias_montaje;

										// echo "\n Variable_control_parte_dias_desmontaje {".$variable_control_parte_dias_desmontaje."} días.";
										// echo "\n Variable_control_parte_dias_montaje {".$variable_control_parte_dias_montaje."} días.";
										// echo "\n duracion_parte_dias {".$duracion_parte_dias."}";
										// echo "\n fecha_fin1 {".$fecha_fin1."}";
										// echo "\n fecha_fin2 {".$fecha_fin2."}";
										// echo "\n id_variable_control {".$id_variable_control."}";
										// echo "\n codigo_activo {".$codigo_activo."}";
										// echo "\n nombre_variable_control {".$nombre_variable_control."}";
										// echo "\n valor_var_actual_desmontaje {".$valor_var_actual_desmontaje."}";
										// echo "\n valor_var_actual_montaje {".$valor_var_actual_montaje."}";
										// echo "\n Duracion_parte {".$duracion_parte."}";

										// cargar data valores y duracion de la parte tomando encuenta la variable de control de la tarea 
										switch($id_variable_control){
											case 1:
												$variable_control_parte_diasOp_desmontaje = $valor_var_actual_desmontaje;
												$variable_control_parte_diasOp_montaje = $valor_var_actual_montaje;
												$duracion_parte_diasOp = $duracion_parte;
												// $variable_acumulado_diasOp = $valor_var_actual_desmontaje;
												break;
											case 2:
												$variable_control_parte_hrs_desmontaje = $valor_var_actual_desmontaje;
												$variable_control_parte_hrs_montaje = $valor_var_actual_montaje;
												$duracion_parte_hrs = $duracion_parte;
												// $variable_acumulado_hrs = $valor_var_actual_desmontaje;
												break;
											case 3:
												$variable_control_parte_kms_desmontaje = $valor_var_actual_desmontaje;
												$variable_control_parte_kms_montaje = $valor_var_actual_montaje;
												$duracion_parte_kms = $duracion_parte;
												// $variable_acumulado_kms = $valor_var_actual_desmontaje;
												break;
											case 14:
												$variable_control_parte_dias_desmontaje = $valor_var_actual_desmontaje;
												$variable_control_parte_dias_montaje = $valor_var_actual_montaje;
												$duracion_parte_dias = $duracion_parte;
												// $variable_acumulado_dias = $valor_var_actual_desmontaje;
												break;
										}


										// $codigo_activo = 'BUS072';
										// echo "\n fecha_fin1 {".$fecha_fin1."}";
										// echo "\n fecha_fin2 {".$fecha_fin2."}";
										// echo "\n id_variable_control {".$id_variable_control."}";
										// echo "\n codigo_activo {".$codigo_activo."}";
										// echo "\n nombre_variable_control {".$nombre_variable_control."}";

										$varvalctrl = "
											WITH latest_variables AS (
												SELECT 
													variable_control, 
													codigo_activo, 
													fecha_variable_control, 
													valor_variable_control,
													ROW_NUMBER() OVER (PARTITION BY variable_control, codigo_activo ORDER BY fecha_variable_control DESC) AS rn
												FROM temp_variables_control_calculadas
												WHERE TRIM(codigo_activo) = '$codigo_activo'
													AND TRIM(variable_control) != '$nombre_variable_control' 
													AND fecha_variable_control <= CAST('$fecha_fin1' AS date)
											)
											SELECT
												variable_control, 
												fecha_variable_control, 
												valor_variable_control
											FROM latest_variables
											WHERE rn = 1;
										";
										// echo '<pre>desm '.$varvalctrl;
										$consulta_varvalctrl = $this->db->consulta($varvalctrl);
										$array_varvalctrl_desm = [];
										while ($fila_varvalctrl = $consulta_varvalctrl->fetch_assoc()) {
											$array_varvalctrl_desm[strtoupper($fila_varvalctrl['variable_control'])] = $fila_varvalctrl['valor_variable_control'];
										}
										// echo "<pre>array_varvalctrl_desm = ";print_r($array_varvalctrl_desm);

										// // Variables montaje. Se toma en cuenta la tabla de las variables calculadas
										// $varvalctrl = "
											// WITH latest_variables AS (
												// SELECT 
													// variable_control, 
													// codigo_activo, 
													// fecha_variable_control, 
													// valor_variable_control,
													// ROW_NUMBER() OVER (PARTITION BY variable_control, codigo_activo ORDER BY fecha_variable_control DESC) AS rn
												// FROM temp_variables_control_calculadas
												// WHERE TRIM(codigo_activo) = '$codigo_activo'
													// AND TRIM(variable_control) != '$nombre_variable_control' 
													// AND fecha_variable_control <= CAST('$fecha_fin2' AS date)
											// )
											// SELECT
												// variable_control, 
												// fecha_variable_control, 
												// valor_variable_control
											// FROM latest_variables
											// WHERE rn = 1;
										// ";

										// Variables montaje. Se toma encuenta la información del registro anterior
										$varvalctrl = "
											WITH latest_variables AS (
												SELECT
													'1' AS id_registro
													, 1 AS id_variable_control_dias_operados
													, variable_control_desmontaje_dias_operados
													, 3 AS id_variable_control_kms
													, variable_control_desmontaje_kms
													, 2 AS id_variable_control_hrs
													, variable_control_desmontaje_hrs
													, 14 AS id_variable_control_dias_transcurridos
													, variable_control_desmontaje_dias_transcurridos
													, fecha_transaccion_siesa
												FROM temp_movimientos_siesa
												WHERE 
												referencia_inteligente_siesa = '".$data['referencia_inteligente']."'
												AND centro_costo_siesa = '".$data['centro_costo']."'
												AND fecha_transaccion_siesa <= CAST('".$data['fecha_transaccion']."' AS date)
												ORDER BY fecha_transaccion_siesa DESC
												LIMIT 1
											)
											SELECT
												vc.id_variable_control
												, vc.nombre AS variable_control
												, fecha_transaccion_siesa AS fecha_variable_control
												, (
													CASE 
														WHEN id_variable_control = id_variable_control_dias_operados THEN variable_control_desmontaje_dias_operados
														WHEN id_variable_control = id_variable_control_kms THEN variable_control_desmontaje_kms
														WHEN id_variable_control = id_variable_control_hrs THEN variable_control_desmontaje_hrs
														WHEN id_variable_control = id_variable_control_dias_transcurridos THEN variable_control_desmontaje_dias_transcurridos
													END
												) AS valor_variable_control
												, varctrl.id_registro
											FROM variable_control AS vc 
											CROSS JOIN latest_variables varctrl
										";
										// echo '<pre>mont '.$varvalctrl;
										$consulta_varvalctrl = $this->db->consulta($varvalctrl);
										$array_varvalctrl_mont = [];
										while ($fila_varvalctrl = $consulta_varvalctrl->fetch_assoc()) {
											$array_varvalctrl_mont[strtoupper($fila_varvalctrl['variable_control'])] = $fila_varvalctrl['valor_variable_control'];

											$fecha_montaje_parte = $fila_varvalctrl['fecha_variable_control'];
										}
										// echo "<pre>array_varvalctrl_mont = ";print_r($array_varvalctrl_mont);

										if(!isset($variable_control_parte_diasOp_desmontaje)){
											// echo " \n <h3>VARIABLE_CONTROL_PARTE_DIASOP</h3>";
											// echo " \n ".$array_varctrl[1]['nombre'];
											// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[$array_varctrl[1]['nombre']];
											// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[$array_varctrl[1]['nombre']];

											$variable_control_parte_diasOp_desmontaje = isset($array_varvalctrl_desm[$array_varctrl[1]['nombre']])?$array_varvalctrl_desm[$array_varctrl[1]['nombre']]:0;
											$variable_control_parte_diasOp_montaje = isset($array_varvalctrl_mont[$array_varctrl[1]['nombre']])?$array_varvalctrl_mont[$array_varctrl[1]['nombre']]:0;
											$duracion_parte_diasOp = $variable_control_parte_diasOp_desmontaje - $variable_control_parte_diasOp_montaje;
										}

										if(!isset($variable_control_parte_hrs_desmontaje)){
											// echo " \n <h3>VARIABLE_CONTROL_PARTE_HRS</h4>";
											// echo $array_varctrl[2]['nombre'];
											// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[$array_varctrl[2]['nombre']];
											// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[$array_varctrl[2]['nombre']];

											$variable_control_parte_hrs_desmontaje = isset($array_varvalctrl_desm[$array_varctrl[2]['nombre']])?$array_varvalctrl_desm[$array_varctrl[2]['nombre']]:0;
											$variable_control_parte_hrs_montaje = isset($array_varvalctrl_mont[$array_varctrl[2]['nombre']])?$array_varvalctrl_mont[$array_varctrl[2]['nombre']]:0;
											$duracion_parte_hrs = $variable_control_parte_hrs_desmontaje - $variable_control_parte_hrs_montaje;
										}

										if(!isset($variable_control_parte_kms_desmontaje)){
											// echo " \n <h3>VARIABLE_CONTROL_PARTE_DIAS_TRANSCURRIDOS</h3>";
											// echo $array_varctrl[3]['nombre'];
											// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[$array_varctrl[3]['nombre']];
											// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[$array_varctrl[3]['nombre']];

											$variable_control_parte_kms_desmontaje = isset($array_varvalctrl_desm[$array_varctrl[3]['nombre']])?$array_varvalctrl_desm[$array_varctrl[3]['nombre']]:0;
											$variable_control_parte_kms_montaje = isset($array_varvalctrl_mont[$array_varctrl[3]['nombre']])?$array_varvalctrl_mont[$array_varctrl[3]['nombre']]:0;
											$duracion_parte_kms = $variable_control_parte_kms_desmontaje - $variable_control_parte_kms_montaje;
										}

										if(!isset($variable_control_parte_dias_desmontaje)){
											// echo " \n <h3>VARIABLE_CONTROL_PARTE_DIASTR</h3>";
											// echo " \n ".$array_varctrl[14]['nombre'];
											// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[$array_varctrl[14]['nombre']];
											// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[$array_varctrl[14]['nombre']];

											$variable_control_parte_dias_desmontaje = isset($array_varvalctrl_desm[$array_varctrl[14]['nombre']])?$array_varvalctrl_desm[$array_varctrl[14]['nombre']]:0;
											$variable_control_parte_dias_montaje = isset($array_varvalctrl_mont[$array_varctrl[14]['nombre']])?$array_varvalctrl_mont[$array_varctrl[14]['nombre']]:0;
											$duracion_parte_dias = $variable_control_parte_diasOp_desmontaje - $variable_control_parte_diasTr_montaje;
										}

										if(isset($array_varvalctrl[strtoupper($data['centro_costo'])])){
											// $fecha_ultima_variable_control_historica_dias_operados = $array_varvalctrl[strtoupper($codigo_activo)][1]?$array_varvalctrl[strtoupper($codigo_activo)][1]:null;
											// $fecha_ultima_variable_control_historica_dias_transcurridos = $array_varvalctrl[strtoupper($codigo_activo)][14]?$array_varvalctrl[strtoupper($codigo_activo)][14]:null;
											// $fecha_ultima_variable_control_historica_kms = $array_varvalctrl[strtoupper($codigo_activo)][3]?$array_varvalctrl[strtoupper($codigo_activo)][3]:null;
											// $fecha_ultima_variable_control_historica_hrs = $array_varvalctrl[strtoupper($codigo_activo)][2]?$array_varvalctrl[strtoupper($codigo_activo)][2]:null;
										}else{
											// $fecha_ultima_variable_control_historica_dias_operados = 'Variable sin actualizar';
											// $fecha_ultima_variable_control_historica_dias_transcurridos = 'Variable sin actualizar';
											// $fecha_ultima_variable_control_historica_kms = 'Variable sin actualizar';
											// $fecha_ultima_variable_control_historica_hrs = 'Variable sin actualizar';
										}
									}else{
										// echo "<pre>data = ";print_r($data);die;
										// echo "<pre>codigo_documento_transaccion = ";print_r($data['codigo_documento_transaccion']);
										// echo "<br/> centro_costo ".$data['centro_costo'];
										// echo "<br/> descripcion_centro_costo ".$data['descripcion_centro_costo'];
										// echo "<br/> fecha_transaccion ".$data['fecha_transaccion'];
										// echo "<br/> referencia_inteligente ".$data['referencia_inteligente'];
										// echo "<br/> extension ".$data['extension'];
										// echo "<br/> fecha_inicio_operacion ".$array_activo[$data['centro_costo']][0]['fecha_inicio_operacion'];
										// echo "<pre>array_activo ";print_r($array_activo);
										if(isset($data['centro_costo']) && isset($array_activo[$data['centro_costo']])){
											// Variables montaje
											isset($data['extension'])?($cond_extension = " AND codigo_extension_siesa = '".$data['extension']."'"):$cond_extension = '';
											$fecha_montaje = "
												SELECT 
													referencia_inteligente_siesa, codigo_extension_siesa, max(fecha_transaccion_siesa) AS fecha_transaccion
												FROM temp_movimientos_siesa 
												WHERE referencia_inteligente_siesa = '".$data['referencia_inteligente']."' $cond_extension
													AND centro_costo_siesa = '".$data['centro_costo']."'
												GROUP BY referencia_inteligente_siesa, codigo_extension_siesa
											";
											// echo "<pre>fecha_montaje = ";print_r($fecha_montaje);
											$consulta_fecha_montaje = $this->db->consulta($fecha_montaje);
											// echo "\n ->num_rows consulta_fecha_montaje = ".$consulta_fecha_montaje->num_rows;
											if($consulta_fecha_montaje->num_rows > 0){
												while ($fila_fecMontaje = $consulta_fecha_montaje->fetch_assoc()) {
													// echo "<pre>";print_r($fila_fecMontaje);
													$fecha_montaje = $fila_fecMontaje['fecha_transaccion'];
												}
											}else{
												$fecha_montaje = $array_activo[$data['centro_costo']][0]['fecha_inicio_operacion'];
											}

											// echo "<pre>fecha_montaje = ";print_r($fecha_montaje);

											// // Variables montaje. Se toma en cuenta la tabla de las variables calculadas
											// $varvalctrl_montaje = "
												// WITH latest_variables AS (
													// SELECT
														// variable_control.id_variable_control,
														// variable_control, 
														// codigo_activo, 
														// fecha_variable_control, 
														// valor_variable_control,
														// ROW_NUMBER() OVER (PARTITION BY variable_control, codigo_activo ORDER BY fecha_variable_control DESC) AS rn
													// FROM temp_variables_control_calculadas
													// INNER JOIN variable_control ON TRIM(variable_control.nombre) = TRIM(temp_variables_control_calculadas.variable_control)
													// WHERE TRIM(codigo_activo) = '".$array_activo[$data['centro_costo']][0]['codigo']."'
														// AND fecha_variable_control <= CAST('".$fecha_montaje."' AS date)
												// )
												// SELECT
													// id_variable_control,
													// variable_control, 
													// fecha_variable_control, 
													// valor_variable_control
												// FROM latest_variables
												// WHERE rn = 1
												// UNION
												// -- DIAS TRANSCURRIDOS
												// SELECT 
													// id_variable_control,
													// nombre,
													// CAST('".$data['fecha_transaccion']."' AS date) AS fecha_variable_control, 
													// DATEDIFF(CAST('".$fecha_montaje."' AS DATE), CAST('".$array_activo[$data['centro_costo']][0]['fecha_inicio_operacion']."' AS DATE)) AS valor_variable_control
												// FROM variable_control
												// WHERE id_variable_control = ".$this->params['id_variable_dias_transcurridos'].";
											// ";

											// Variables montaje. Se toma encuenta la información del registro anterior
											$varvalctrl_montaje = "
												WITH latest_variables AS (
													SELECT
														'1' AS id_registro
														, 1 AS id_variable_control_dias_operados
														, variable_control_desmontaje_dias_operados
														, 3 AS id_variable_control_kms
														, variable_control_desmontaje_kms
														, 2 AS id_variable_control_hrs
														, variable_control_desmontaje_hrs
														, 14 AS id_variable_control_dias_transcurridos
														, variable_control_desmontaje_dias_transcurridos
														, fecha_transaccion_siesa
													FROM temp_movimientos_siesa
													WHERE 
													referencia_inteligente_siesa = '".$data['referencia_inteligente']."'
													AND centro_costo_siesa = '".$data['centro_costo']."'
													AND fecha_transaccion_siesa <= CAST('".$data['fecha_transaccion']."' AS date)
													ORDER BY fecha_transaccion_siesa DESC
													LIMIT 1
												)
												SELECT
													vc.id_variable_control
													, vc.nombre AS variable_control
													, fecha_transaccion_siesa AS fecha_variable_control
													, (
														CASE 
															WHEN id_variable_control = id_variable_control_dias_operados THEN variable_control_desmontaje_dias_operados
															WHEN id_variable_control = id_variable_control_kms THEN variable_control_desmontaje_kms
															WHEN id_variable_control = id_variable_control_hrs THEN variable_control_desmontaje_hrs
															WHEN id_variable_control = id_variable_control_dias_transcurridos THEN variable_control_desmontaje_dias_transcurridos
														END
													) AS valor_variable_control
													, varctrl.id_registro
												FROM variable_control AS vc 
												CROSS JOIN latest_variables varctrl												
											";
											// echo '<pre>mont '.$varvalctrl_montaje;
											$consulta_varvalctrl = $this->db->consulta($varvalctrl_montaje);
											$array_varvalctrl_mont = [];
											while ($fila_varvalctrl = $consulta_varvalctrl->fetch_assoc()) {
												$array_varvalctrl_mont[strtoupper($fila_varvalctrl['id_variable_control'])] = [
													'nombre' => $fila_varvalctrl['variable_control'],
													'valor_variable_control' => $fila_varvalctrl['valor_variable_control']
												];

												// // Si ya existen movimientos
												// if($consulta_fecha_montaje->num_rows > 0){
													// $valor_variable_control = $fila_varvalctrl['valor_variable_control'];
												// }else{
													// $valor_variable_control = 0;
												// }

												// $array_varvalctrl_mont[strtoupper($fila_varvalctrl['id_variable_control'])] = [
													// 'nombre' => $fila_varvalctrl['variable_control'],
													// 'valor_variable_control' => $valor_variable_control
												// ];

												$fecha_montaje_parte = $fila_varvalctrl['fecha_variable_control'];
											}
											// echo "<pre>array_varvalctrl_mont = ";print_r($array_varvalctrl_mont);// die;

											// Variables desmontaje
											$varvalctrl_desmontaje = "
												WITH latest_variables AS (
													SELECT
														variable_control.id_variable_control,
														variable_control, 
														codigo_activo, 
														fecha_variable_control, 
														valor_variable_control,
														ROW_NUMBER() OVER (PARTITION BY variable_control, codigo_activo ORDER BY fecha_variable_control DESC) AS rn
													FROM temp_variables_control_calculadas
													INNER JOIN variable_control ON TRIM(variable_control.nombre) = TRIM(temp_variables_control_calculadas.variable_control)
													WHERE TRIM(codigo_activo) = '".$array_activo[$data['centro_costo']][0]['codigo']."'
														AND fecha_variable_control <= CAST('".explode('T',$data['fecha_transaccion'])[0]."' AS date)
												)
												-- OTRAS VARIABLES
												SELECT
													id_variable_control,
													variable_control, 
													fecha_variable_control, 
													valor_variable_control
												FROM latest_variables
												WHERE rn = 1
												UNION
												-- DIAS TRANSCURRIDOS
												SELECT 
													id_variable_control,
													nombre,
													CAST('".$data['fecha_transaccion']."' AS date) AS fecha_variable_control, 
													DATEDIFF(CAST('".$data['fecha_transaccion']."' AS DATE), CAST('".$array_activo[$data['centro_costo']][0]['fecha_inicio_operacion']."' AS DATE)) AS valor_variable_control
												FROM variable_control
												WHERE id_variable_control = ".$this->params['id_variable_dias_transcurridos'].";
											";
											// echo '<pre>desm '.$varvalctrl_desmontaje;
											// echo "<pre>varvalctrl_desmontaje ";print_r($varvalctrl_desmontaje);
											$consulta_varvalctrl = $this->db->consulta($varvalctrl_desmontaje);
											$array_varvalctrl_desm = [];
											while ($fila_varvalctrl = $consulta_varvalctrl->fetch_assoc()) {
												$array_varvalctrl_desm[strtoupper($fila_varvalctrl['id_variable_control'])] = [
													'nombre' => $fila_varvalctrl['variable_control'],
													'valor_variable_control' => $fila_varvalctrl['valor_variable_control']
												];
											}
											// echo "<pre>array_varvalctrl_desm = ";print_r($array_varvalctrl_desm);

											if(isset($array_varvalctrl_desm[1])){
												// echo " \n <h3>VARIABLE_CONTROL_ACTIVO_DIASOP</h3>";
												// echo " \n ".$array_varvalctrl_desm[1]['nombre'];
												// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[1]['valor_variable_control'];
												// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[1]['valor_variable_control'];

												$variable_control_parte_diasOp_desmontaje = isset($array_varvalctrl_desm[1]['valor_variable_control'])?$array_varvalctrl_desm[1]['valor_variable_control']:0;
												$variable_control_parte_diasOp_montaje = isset($array_varvalctrl_mont[1]['valor_variable_control'])?$array_varvalctrl_mont[1]['valor_variable_control']:0;
												$duracion_parte_diasOp = $variable_control_parte_diasOp_desmontaje - $variable_control_parte_diasOp_montaje;
											}

											if(isset($array_varvalctrl_desm[2])){
												// echo " \n <h3>VARIABLE_CONTROL_ACTIVO_HRS</h4>";
												// echo $array_varvalctrl_desm[2]['nombre'];
												// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[2]['valor_variable_control'];
												// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[2]['valor_variable_control'];

												$variable_control_parte_hrs_desmontaje = isset($array_varvalctrl_desm[2]['valor_variable_control'])?$array_varvalctrl_desm[2]['valor_variable_control']:0;
												$variable_control_parte_hrs_montaje = isset($array_varvalctrl_mont[2]['valor_variable_control'])?$array_varvalctrl_mont[2]['valor_variable_control']:0;
												$duracion_parte_hrs = $variable_control_parte_hrs_desmontaje - $variable_control_parte_hrs_montaje;
												// $variable_acumulado_hrs = $array_varvalctrl_desm[2]['valor_variable_control'];
											}

											if(isset($array_varvalctrl_desm[3])){
												// echo " \n <h3>VARIABLE_CONTROL_ACTIVO_KMS</h3>";
												// echo $array_varvalctrl_desm[3]['nombre'];
												// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[3]['valor_variable_control'];
												// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[3]['valor_variable_control'];

												$variable_control_parte_kms_desmontaje = isset($array_varvalctrl_desm[3]['valor_variable_control'])?$array_varvalctrl_desm[3]['valor_variable_control']:0;
												$variable_control_parte_kms_montaje = isset($array_varvalctrl_mont[3]['valor_variable_control'])?$array_varvalctrl_mont[3]['valor_variable_control']:0;
												$duracion_parte_kms = $variable_control_parte_kms_desmontaje - $variable_control_parte_kms_montaje;
												// $variable_acumulado_kms = $array_varvalctrl_desm[3]['valor_variable_control'];
											}

											if(isset($array_varvalctrl_desm[14])){
												// echo " \n <h3>VARIABLE_CONTROL ACTIVO_DIAS_TRANSCURRIDOS</h3>";
												// echo $array_varvalctrl_desm[14]['nombre'];
												// echo " \n array_varvalctrl_desm = ".$array_varvalctrl_desm[14]['valor_variable_control'];
												// echo " \n array_varvalctrl_mont = ".$array_varvalctrl_mont[14]['valor_variable_control'];

												$variable_control_parte_dias_desmontaje = isset($array_varvalctrl_desm[14]['valor_variable_control'])?$array_varvalctrl_desm[14]['valor_variable_control']:0;
												$variable_control_parte_dias_montaje = isset($array_varvalctrl_mont[14]['valor_variable_control'])?$array_varvalctrl_mont[14]['valor_variable_control']:0;
												$duracion_parte_dias = $variable_control_parte_dias_desmontaje - $variable_control_parte_dias_montaje;
												// $variable_acumulado_dias = $array_varvalctrl_desm[14]['valor_variable_control'];
											}

											if(isset($array_varvalctrl[strtoupper($data['centro_costo'])])){
												// $fecha_ultima_variable_control_historica_dias_operados = $array_varvalctrl[strtoupper($data['centro_costo'])][1]?$array_varvalctrl[strtoupper($data['centro_costo'])][1]:null;
												// $fecha_ultima_variable_control_historica_dias_transcurridos = $array_varvalctrl[strtoupper($data['centro_costo'])][14]?$array_varvalctrl[strtoupper($data['centro_costo'])][14]:null;
												// $fecha_ultima_variable_control_historica_kms = $array_varvalctrl[strtoupper($data['centro_costo'])][3]?$array_varvalctrl[strtoupper($data['centro_costo'])][3]:null;
												// $fecha_ultima_variable_control_historica_hrs = $array_varvalctrl[strtoupper($data['centro_costo'])][2]?$array_varvalctrl[strtoupper($data['centro_costo'])][2]:null;
											}

											// die(" \n oooooo");
										}
									}
								}

								$data['variable_control_desmontaje_dias_transcurridos'] = isset($variable_control_parte_dias_desmontaje)?$variable_control_parte_dias_desmontaje:0;
								$data['variable_control_montaje_dias_transcurridos'] = isset($variable_control_parte_dias_montaje)?$variable_control_parte_dias_montaje:0;
								$data['duracion_dias_transcurridos'] = isset($duracion_parte_dias)?$duracion_parte_dias:0;
								// $data['variable_acumulado_dias_transcurridos'] = isset($variable_acumulado_dias)?$variable_acumulado_dias:0;

								$data['variable_control_desmontaje_kms'] = isset($variable_control_parte_kms_desmontaje)?$variable_control_parte_kms_desmontaje:0;
								$data['variable_control_montaje_kms'] = isset($variable_control_parte_kms_montaje)?$variable_control_parte_kms_montaje:0;
								$data['duracion_kms'] = isset($duracion_parte_kms)?$duracion_parte_kms:0;
								// $data['variable_acumulado_kms'] = isset($variable_acumulado_kms)?$variable_acumulado_kms:0;

								$data['variable_control_desmontaje_hrs'] = isset($variable_control_parte_hrs_desmontaje)?$variable_control_parte_hrs_desmontaje:0;
								$data['variable_control_montaje_hrs'] = isset($variable_control_parte_hrs_montaje)?$variable_control_parte_hrs_montaje:0;
								$data['duracion_hrs'] = isset($duracion_parte_hrs)?$duracion_parte_hrs:0;
								// $data['variable_acumulado_hrs'] = isset($variable_acumulado_hrs)?$variable_acumulado_hrs:0;

								$data['variable_control_desmontaje_dias'] = isset($variable_control_parte_diasOp_desmontaje)?$variable_control_parte_diasOp_desmontaje:0;
								$data['variable_control_montaje_dias'] = isset($variable_control_parte_diasOp_montaje)?$variable_control_parte_diasOp_montaje:0;
								$data['duracion_dias'] = isset($duracion_parte_diasOp)?$duracion_parte_diasOp:0;
								// $data['variable_acumulado_dias'] = isset($variable_acumulado_diasOp)?$variable_acumulado_diasOp:0;

								$data['zona_maquina'] = isset($id_zona_maquina)?$id_zona_maquina:null;
								// $data['fecha_desmontaje_parte'] = isset($fecha_fin1)?$fecha_fin1:null;
								// $data['fecha_montaje_parte'] = isset($fecha_fin2)?$fecha_fin2:null;
								$data['fecha_desmontaje_parte'] = $data['fecha_transaccion'];
								$data['fecha_montaje_parte'] = isset($fecha_montaje_parte)?$fecha_montaje_parte:null;

								// $data['fecha_ultima_variable_control_historica_dias_operados'] = isset($fecha_ultima_variable_control_historica_dias_operados)?$fecha_ultima_variable_control_historica_dias_operados:null;
								// $data['fecha_ultima_variable_control_historica_dias_transcurridos'] = isset($fecha_ultima_variable_control_historica_dias_transcurridos)?$fecha_ultima_variable_control_historica_dias_transcurridos:null;
								// $data['fecha_ultima_variable_control_historica_kms'] = isset($fecha_ultima_variable_control_historica_kms)?$fecha_ultima_variable_control_historica_kms:null;
								// $data['fecha_ultima_variable_control_historica_hrs'] = isset($fecha_ultima_variable_control_historica_hrs)?$fecha_ultima_variable_control_historica_hrs:null;

								// echo " \n referencia_inteligente=> ".trim($data['referencia_inteligente']);
								if($data['codigo_documento'] && isset($data['extension']) && isset($array_data_partes_extensiones[$id_parte][$data['extension']])){
									$transaccion = "
										SELECT 
											detalle_transaccion_parte.codigo_doc
											, detalle_transaccion_parte.consecutivo_alterno
											, contenido_transaccion_parte.cantidad
										FROM detalle_transaccion_parte
										INNER JOIN contenido_transaccion_parte ON detalle_transaccion_parte.id_detalle_transaccion_parte = contenido_transaccion_parte.id_detalle_transaccion_parte
										AND contenido_transaccion_parte.parte_marca_id = '".$array_data_partes_extensiones[$id_parte][$data['extension']]['id_parte_marca']."'
										WHERE codigo_doc = '".$data['codigo_documento']."'
									";
									$consulta_transaccion = $this->db->consulta($transaccion);
									// echo "\n ->num_rows = ".$consulta_transaccion->num_rows;
									if($consulta_transaccion->num_rows == 1) {
										// Iterar sobre los resultados
										while ($fila = $consulta_transaccion->fetch_assoc()) {
											// echo "<pre>fila = ";print_r($fila);
											$nro_requisicion_admin = $fila['codigo_doc'];
											$cant_requisicion_admin = $fila['cantidad'];
										}
									}
								}

								$data['nro_requisicion_admin'] = isset($nro_requisicion_admin)?$nro_requisicion_admin:null;
								$data['cant_requisicion_admin'] = isset($cant_requisicion_admin)?$cant_requisicion_admin:null;

// echo " \n ===============================================================";
								$array_data = [];
								if($id_parte){
// echo " \n data siesa = ";print_r($data);
									if(isset($data['extension'])){
// echo " \n id_parte = $id_parte";
// echo " \n referencia_inteligente  siesa = $data[referencia_inteligente]";
// echo " \n extension siesa = ".trim($data['extension']);
										if(isset($array_data_partes_extensiones[$id_parte][trim($data['extension'])]) && $array_data_partes_extensiones[$id_parte][trim($data['extension'])]){
// // echo " \n extension admon = ";print_r($array_data_partes_extensiones[$id_parte][trim($data['extension'])]);
											$array_data[$id_parte] = $array_data_partes_extensiones[$id_parte][trim($data['extension'])];
										}else{
											$array_data[$id_parte] = $array_data_partes[$id_parte];
										}
									}else{
										$array_data[$id_parte] = [];
									}
								}
// echo "<pre>array_data = ";print_r($array_data);//die;
// echo "<pre>data = ";print_r($data);
// die;
								$this->insertarMovimientosAlmacen($transaction, $id_parte, $data, $array_data, $numero_niveles_taxomia);
							}
// }
						}
					}
				} catch (\Exception $sp) {
					echo "<pre><hr/>Error Consulta informacion ";
					// print_r($pvstrxmlParametros);
					print_r($sp);
					echo "\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
				}

				// echo "<pre>result = ";print_r($result); // die;
				if(isset($result->success) && $result->success == 0){
					return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
				}
			}

		  	echo " \n ".date('Y-m-d H:i:s')." Fin cron importar movimientos almacen sistema siesa. Entre las fechas $fini y $ffin \n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error importar movimientos almacen sistema siesa. Entre las fechas $fini y $ffin\n" . $e->getMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	** Inserción movimientos de almacen consultas del sistema comercial integrado 
	**/
	private function insertarMovimientosAlmacen($transaction, $id_parte, $data, $array_data_partes, $numero_niveles_taxomia){
		try{
			// echo "<br><pre>parte = $id_parte : ";print_r($data); // die;
			// echo "<br><pre>parte = $id_parte : ";print_r($array_data_partes); // die;
			date_default_timezone_set('America/Bogota');
			setlocale(LC_TIME, 'es_CO.UTF-8'); // Establece la configuración regional a español

			$codigo_documento = null;
			if(is_array($data['codigo_documento'])){
				$codigo_documento = isset($data['codigo_documento'][0])?trim(utf8_decode($data['codigo_documento'][0])):null;
			}else{
				if($data['codigo_documento']){
					$codigo_documento = $data['codigo_documento'];
				}
			}

			$f_tercero_razon_soc = null;
			if(is_array($data['f_tercero_razon_soc'])){
				$f_tercero_razon_soc = isset($data['f_tercero_razon_soc'][0])?trim(utf8_decode($data['f_tercero_razon_soc'][0])):null;
			}else{
				if($data['f_tercero_razon_soc']){
					$f_tercero_razon_soc = trim(utf8_decode($data['f_tercero_razon_soc']));
				}
			}

			$notas_documento = null;
			if(is_array($data['notas_documento'])){
				$notas_documento = isset($data['notas_documento'][0])?trim(utf8_decode($data['notas_documento'][0])):null;
			}else{
				if($data['notas_documento']){
					$notas_documento = trim(utf8_decode($data['notas_documento']));
				}
			}

			$id_orden_trabajo = null;
			if(is_array($data['id_orden_trabajo'])){
				$id_orden_trabajo = isset($data['id_orden_trabajo'][0])?$data['id_orden_trabajo'][0]:null;
			}else{
				if($data['id_orden_trabajo']){
					$id_orden_trabajo = $data['id_orden_trabajo'];
				}
			}

			$taxonomia = isset($array_data_partes[$id_parte]['taxonomia'])?$array_data_partes[$id_parte]['taxonomia']:'';
			$insert_taxonomia = '';$value_taxonomia = '';
			if($taxonomia){
				$taxonomia = str_replace('/ ','| ',$taxonomia);
				$array_taxonomia = explode('| ',$taxonomia);
				for($t=0;$t<$numero_niveles_taxomia;$t++){
					if(isset($array_taxonomia[$t])){
						$insert_taxonomia.=', taxonomia_'.($t+1);
						$value_taxonomia.= ", '".TRIM($array_taxonomia[$t])."'";
					}
				}
			}

			$siesa_cantidad = ((float)$data['cantidad_salida'] - (float)$data['cantidad_entrada']);
			$siesa_costo = ((float)$data['costo_promedio_salida'] - (float)$data['costo_promedio_entrada']);
			$costo_entrada_servicio = ($data['codigo_documento_transaccion']=="EAS")?$data['costo_promedio_entrada']:0;
			$cantidad_entrada_servicio = ($data['codigo_documento_transaccion']=="EAS")?$data['cantidad_entrada']:0;
			$cantidad_neta = ($cantidad_entrada_servicio==0)?$siesa_cantidad:($data['cantidad_entrada']-$data['cantidad_salida']);
			$costo_neto = ($costo_entrada_servicio==0)?$siesa_costo:($data['costo_promedio_entrada']-$data['costo_promedio_salida']);

// echo "<br><pre>array_data_partes => $id_parte : ";print_r($array_data_partes[$id_parte]);  die;
// echo "<br><pre>data : ";print_r($data);

			$linea = null;
			$sublinea = null;
			$grupo = null;
			$politica = null;
			$origen = null;
			$marca = null;
			if(isset($data['criterios'])){
				// echo $data['criterios'];
				$criterios = explode('CRITERIO:', $data['criterios']);
				unset($criterios[0]);
				// echo "<br><pre>criterios : ";print_r($criterios);
				foreach($criterios AS $datacrit){
					$dt= explode('||', $datacrit);
					// echo "<br><pre>dt : ";print_r($dt);
					switch ($dt[0]) {
						case 'LINEA':
							$linea = $dt[1];
							break;
						case 'SUBLINEA':
							$sublinea = $dt[1];
							break;
						case 'GRUPO':
							$grupo = $dt[1];
							break;
						case 'POLITICA DE MTTO':
							$politica = $dt[1];
							break;
						case 'ORIGEN':
							$origen = $dt[1];
							break;
						case 'MARCA':
							$marca = $dt[1];
							break;
					}
				}
			}

			if(isset($data['fecha_transaccion'])){
				$fecha = new DateTime($data['fecha_transaccion']);

				// Obtén año, mes y día
				$anio = $fecha->format('Y');
				$mes  = $fecha->format('m');
				$dia  = $fecha->format('d');

				// Configura IntlDateFormatter para obtener el nombre del día en español
				$formatter = new IntlDateFormatter(
					'es_ES',                      // Locale en español
					IntlDateFormatter::FULL,      // Estilo de fecha completo (no se usará)
					IntlDateFormatter::NONE,      // Estilo de hora (sin hora)
					$fecha->getTimezone(),        // Zona horaria
					IntlDateFormatter::GREGORIAN, // Calendario gregoriano
					'EEEE'                        // Patrón: nombre completo del día
				);

				// Formatea la fecha para obtener el nombre del día
				$nombreDia = utf8_decode($formatter->format($fecha));

				// echo "Año: $anio, Mes: $mes, Día: $dia, Nombre del día: $nombreDia";
			}

			$insert = "
				INSERT into temp_movimientos_siesa (
					codigo_bodega_siesa
					, descripcion_bodega_siesa
					, descripcion_extension_admon
					, descripcion_extension_siesa
					, unidad_medida_siesa
					, codigo_unidad_medida_admon
					, unidad_medida_admon
					, id_parte_administremos
					, descripcion_parte_admon
					, descripcion_parte_siesa
					, referencia_inteligente_siesa
					, referencia_inteligente_admon
					, codigo_extension_siesa
					, codigo_extension_admon
					, codigo_documento_transaccion_siesa
					, descripcion_documento_transaccion_siesa
					, numero_documento_transaccion_siesa
					, id_orden_trabajo_admon
					, consecutivo_item_siesa
					, fecha_transaccion_siesa
					, lote_siesa
					, cantidad_entrada_siesa
					, cantidad_salida_siesa
					, codigo_tipo_inventario_siesa
					, subsistema_siesa_tipoinventario_admon
					, documento_proveedor_siesa		-- NIT PROVEEDOR
					, nombre_proveedor_siesa	-- nombre proveedor siesa
					, centro_costo_siesa
					, descripcion_centro_costo_siesa
					, codigo_motivo_transaccion_siesa
					, descripcion_motivo_transaccion_siesa
					, ubicacion_bodega_siesa
					, cantidad_neta_siesa
					, costo_promedio_entrada_siesa
					, costo_promedio_salida_siesa
					, costo_promedio_neto_siesa
					, notas_documento_siesa	
					, id_tarea_solicitada_admon
					, estado_registro_siesa
					, estado_documento_siesa
					, usuario_aprobacion_siesa
					, usuario_creacion_siesa
					, fecha_creacion_siesa
					, f470_rowid_numero_transaccion	-- rowid de numero de transacción
					$insert_taxonomia	--	admon
					--	Clase vehículo calculado con los cetros de costo (calculado)
					, modelo_parte_admon
					, siesa_cantidad
					, siesa_costo
					, anio_transaccion
					, mes_transaccion
					, dia_transaccion
					, nombre_dia_transaccion
					--	CONSECUTIVO TIPO INVENTARIO (SIESA)
					, costo_entrada_servicio_siesa
					, cantidad_entrada_servicio_siesa
					, costo_neto
					, cantidad_neta
					, calidad_repuesto
					--	MOTIVOS DE TRANSACCIÓN (Enrada, salida) (SIESA)
					, linea_siesa_clase_activo_admon
					, sublinea_siesa_grupoinventario_admon
					, grupo_siesa_subgrupoinventario_admon
					, origen_siesa_lugarprocedencia_admon
					, marca_siesa_marca_admon
					, politica_siesa_politica_admon
					, fecha_montaje_parte
					, fecha_desmontaje_parte
					-- , fecha_ultima_variable_control_historica_dias_operados
					-- , variable_acumulado_dias_operados
					, variable_control_montaje_dias_operados
					, variable_control_desmontaje_dias_operados
					, duracion_dias_operados
					-- , fecha_ultima_variable_control_historica_dias_transcurridos
					-- , variable_acumulado_dias_transcurridos
					, variable_control_montaje_dias_transcurridos
					, variable_control_desmontaje_dias_transcurridos
					, duracion_dias_transcurridos
					-- , fecha_ultima_variable_control_historica_kms
					-- , variable_acumulado_kms
					, variable_control_montaje_kms
					, variable_control_desmontaje_kms
					, duracion_kms
					-- , fecha_ultima_variable_control_historica_hrs
					-- , variable_acumulado_hrs
					, variable_control_montaje_hrs
					, variable_control_desmontaje_hrs
					, duracion_hrs
					, nro_requisicion_admin
					, cant_requisicion_admin
					, nro_requisicion_siesa
					, cantidad_requisicion_siesa
					, zona_maquina

					-- COLUMNAS ADICIONALES AL REQUERIMIENTO
					, f350_id_clase_docto_transaccion_siesa
					, ot_siesa
					-- , f_tercero_razon_soc
					, f470_rowid_mov_inv_base_nota
					, fecha_creacion_registro
				) VALUES (
					'".trim($data['codigo_bodega'])."'		-- codigo_bodega_siesa
					, '".trim(utf8_decode($data['descripcion_bodega']))."'		-- descripcion_bodega_siesa
					, '".(isset($array_data_partes[$id_parte]['descripcion_extension'])?trim(utf8_decode($array_data_partes[$id_parte]['descripcion_extension'])):null)."'		-- descripcion_extension_admon
					, '".(isset($data['descripcion_extension'])?trim(utf8_decode($data['descripcion_extension'])):null)."'		-- descripcion_extension_siesa
					, '".(isset($data['unidad_medida'])?trim(utf8_decode($data['unidad_medida'])):null)."'		-- unidad_medida_siesa
					, '".(isset($array_data_partes[$id_parte]['cod_unidad_medida'])?trim(utf8_decode($array_data_partes[$id_parte]['cod_unidad_medida'])):null)."'		-- codigo_unidad_medida_admon
					, '".(isset($array_data_partes[$id_parte]['unidad_medida'])?trim(utf8_decode($array_data_partes[$id_parte]['unidad_medida'])):null)."'		-- unidad_medida_admon
					, '".($id_parte?$id_parte:0)."'		-- id_parte_administremos
					, '".(isset($array_data_partes[$id_parte]['descripcion_parte'])?trim(utf8_decode($array_data_partes[$id_parte]['descripcion_parte'])):null)."'		-- descripcion_parte_admon
					, '".trim(utf8_decode($data['descripcion_parte']))."'		-- descripcion_parte_siesa
					, '".trim($data['referencia_inteligente'])."'		-- referencia_inteligente_siesa
					, '".(isset($array_data_partes[$id_parte]['referencia_inteligente'])?trim(utf8_decode($array_data_partes[$id_parte]['referencia_inteligente'])):null)."'		-- referencia_inteligente_admon
					, '".(isset($data['extension'])?trim(utf8_decode($data['extension'])):null)."'		-- codigo_extension_siesa
					, '".(isset($array_data_partes[$id_parte]['extension'])?trim(utf8_decode($array_data_partes[$id_parte]['extension'])):null)."'		-- codigo_extension_admon
					, '".trim(utf8_decode($data['codigo_documento_transaccion']))."'	-- codigo_documento_transaccion_siesa
					, '".trim(utf8_decode($data['descripcion_documento_transaccion']))."'		-- descripcion_documento_transaccion_siesa
					, '".($data['numero_documento_transaccion']?trim(utf8_decode($data['numero_documento_transaccion'])):null)."'		-- numero_documento_transaccion_siesa
					, '".($id_orden_trabajo?trim($id_orden_trabajo):null)."'		-- id_orden_trabajo_admon
					, '".$data['consecutivo_item_siesa']."'	-- consecutivo_item_siesa
					, '".trim($data['fecha_transaccion'])."'		-- fecha_transaccion_siesa
					, '".(isset($data['lote'])?trim($data['lote']):null)."'		-- lote_siesa
					, '".round(trim($data['cantidad_entrada']),2)."'		-- cantidad_entrada_siesa
					, '".round(trim($data['cantidad_salida']),2)."'		-- cantidad_salida_siesa
					, '".trim(utf8_decode($data['tipo_inventario']))."'		-- codigo_tipo_inventario_siesa
					, '".trim(utf8_decode($data['subsistema']))."'		-- subsistema_siesa
					, '".(isset($data['tercero'])?trim(utf8_decode($data['tercero'])):null)."'		-- tercero_siesa
					, '".(isset($data['nombre_tercero'])?trim(utf8_decode($data['nombre_tercero'])):null)."'		-- nombre_tercero_siesa
					, '".(isset($data['centro_costo'])?trim(utf8_decode($data['centro_costo'])):null)."'		-- centro_costo_siesa
					, '".(isset($data['descripcion_centro_costo'])?trim(utf8_decode($data['descripcion_centro_costo'])):null)."'		-- descripcion_centro_costo_siesa					
					, '".trim(utf8_decode($data['codigo_motivo_transaccion']))."'		-- codigo_motivo_transaccion_siesa
					, '".trim(utf8_decode($data['descripcion_motivo_transaccion']))."'		-- descripcion_motivo_transaccion_siesa
					, '".(isset($data['ubicacion_bodega'])?trim(utf8_decode($data['ubicacion_bodega'])):null)."'		-- ubicacion_bodega_siesa
					, '".round(trim($data['cantidad_neta']),2)."'		-- cantidad_neta_siesa
					, '".round(trim($data['costo_promedio_entrada']),2)."'		-- costo_promedio_entrada_siesa
					, '".round(trim($data['costo_promedio_salida']),2)."'		-- costo_promedio_salida_siesa
					, '".round(trim($data['cantidad_promedio_neto']),2)."'	-- costo_promedio_neto_siesa
					, '".($notas_documento?trim(str_replace("'","",$notas_documento)):null)."'		-- notas_documento_siesa
					, '".($data['id_tarea_solicitada']?trim($data['id_tarea_solicitada']):null)."'		-- id_tarea_solicitada_admon
					, '".trim($data['f350_ind_estado'])."'		-- estado_registro_siesa
					, '".trim(utf8_decode($data['estado_documento']))."'		-- estado_documento_siesa
					, '".trim(utf8_decode($data['usuario_aprobacion']))."'		-- usuario_aprobacion_siesa
					, '".trim(utf8_decode($data['usuario_creacion']))."'		-- usuario_creacion_siesa
					, '".trim($data['fecha_creacion'])."'		-- fecha_creacion_siesa
					, '".(isset($data['f470_rowid'])?trim(utf8_decode($data['f470_rowid'])):null)."'		-- rowid de numero de transacción
					$value_taxonomia
					--	Clase vehículo calculado con los cetros de costo (calculado)
					, '".($data['modelo_parte']?trim($data['modelo_parte']):null)."'		-- modelo_parte_admon
					, '".round($siesa_cantidad,2)."'	-- siesa_cantidad
					, '".round($siesa_costo,2)."'	-- siesa_costo
					, '".$anio."'		-- anio_transaccion
					, '".$mes."'		-- mes_transaccion
					, '".$dia."'		-- dia_transaccion
					, '".$nombreDia."'		-- nombre_dia_transaccion
					--	CONSECUTIVO TIPO INVENTARIO (SIESA)
					, '".round($costo_entrada_servicio,2)."'	-- costo_entrada_servicio
					, '".round($cantidad_entrada_servicio,2)."'	-- cantidad_entrada_servicio
					, '".round($costo_neto,2)."'	-- costo_neto
					, '".round($cantidad_neta,2)."'	-- cantidad_neta
					, '".($data['calidad_repuesto']?trim(utf8_decode($data['calidad_repuesto'])):null)."'		-- calidad_repuesto
					--	MOTIVOS DE TRANSACCIÓN (Entrada, salida) (SIESA)
					, '".($linea?trim(utf8_decode($linea)):null)."'		-- linea_siesa_clase_activo_admon
					, '".($sublinea?trim(utf8_decode($sublinea)):null)."'		-- sublinea_siesa_grupoinventario_admon
					, '".($grupo?trim(utf8_decode($grupo)):null)."'		-- grupo_siesa_subgrupoinventario_admon
					, '".($origen?trim(utf8_decode($origen)):null)."'		-- origen_siesa_lugarprocedencia_admon
					, '".($marca?trim(utf8_decode($marca)):null)."'		-- marca_siesa_marca_admon
					, '".($politica?(trim(utf8_decode($politica))):null)."'		-- politica_siesa_politica_admon
					, '".($data['fecha_montaje_parte']?trim($data['fecha_montaje_parte']):null)."'		-- fecha_montaje_parte
					, '".($data['fecha_desmontaje_parte']?trim($data['fecha_desmontaje_parte']):null)."'		-- fecha_desmontaje_parte

					-- , '".(isset($data['fecha_ultima_variable_control_historica_dias_operados'])?$data['fecha_ultima_variable_control_historica_dias_operados']:null)."'		-- fecha_ultima_variable_control_historica_dias_operados
					-- , '".(isset($data['variable_acumulado_diasOp'])?$data['variable_acumulado_diasOp']:null)."'		-- variable_acumulado_dias_operados

					, '".$data['variable_control_montaje_dias']."'		-- variable_control_montaje_dias_operados
					, '".$data['variable_control_desmontaje_dias']."'		-- variable_control_desmontaje_dias_operados
					, '".$data['duracion_dias']."'		-- duracion_dias_operados

					-- , '".(isset($data['fecha_ultima_variable_control_historica_dias_transcurridos'])?$data['fecha_ultima_variable_control_historica_dias_transcurridos']:null)."'		-- fecha_ultima_variable_control_historica_dias_transcurridos
					-- , '".(isset($data['variable_acumulado_dias_transcurridos'])?$data['variable_acumulado_dias_transcurridos']:null)."'		-- variable_acumulado_dias_transcurridos

					, '".$data['variable_control_montaje_dias_transcurridos']."'		-- variable_control_montaje_dias_transcurridos
					, '".$data['variable_control_desmontaje_dias_transcurridos']."'		-- variable_control_desmontaje_dias_transcurridos
					, '".$data['duracion_dias_transcurridos']."'		-- duracion_dias_transcurridos

					-- , '".(isset($data['fecha_ultima_variable_control_historica_kms'])?$data['fecha_ultima_variable_control_historica_kms']:null)."'		-- fecha_ultima_variable_control_historica_kms
					-- , '".(isset($data['variable_acumulado_kms'])?$data['variable_acumulado_kms']:null)."'		-- variable_acumulado_kms

					, '".$data['variable_control_montaje_kms']."'		-- variable_control_montaje_kms
					, '".$data['variable_control_desmontaje_kms']."'		-- variable_control_desmontaje_kms
					, '".$data['duracion_kms']."'		-- duracion_kms

					-- , '".(isset($data['fecha_ultima_variable_control_historica_hrs'])?$data['fecha_ultima_variable_control_historica_hrs']:null)."'		-- fecha_ultima_variable_control_historica_hrs
					-- , '".(isset($data['variable_acumulado_hrs'])?$data['variable_acumulado_hrs']:null)."'			-- variable_acumulado_hrs

					, '".$data['variable_control_montaje_hrs']."'		-- variable_control_montaje_hrs
					, '".$data['variable_control_desmontaje_hrs']."'		-- variable_control_desmontaje_hrs
					, '".$data['duracion_hrs']."'		-- duracion_hrs
					, '".$data['nro_requisicion_admin']."'		-- nro_requisicion_admin
					, '".($data['cant_requisicion_admin']?round($data['cant_requisicion_admin'],2):null)."'		-- cant_requisicion_admin
					, '".(isset($data['nro_requisicion_siesa'])?$data['nro_requisicion_siesa']:null)."'		-- nro_requisicion_siesa
					, '".(isset($data['cantidad_requisicion_siesa'])?round($data['cantidad_requisicion_siesa'],2):0)."'		-- cantidad_requisicion_siesa
					, '".$data['zona_maquina']."'		-- zona_maquina
					-- COLUMNAS ADICIONALES AL REQUERIMIENTO
					, '".trim(utf8_decode($data['f350_id_clase_docto']))."'		-- f350_id_clase_docto_transaccion_siesa
					, '".($codigo_documento?trim($codigo_documento):null)."'		-- ot_siesa
					-- , '".($f_tercero_razon_soc?trim($f_tercero_razon_soc):null)."'		-- f_tercero_razon_soc
					, '".(isset($data['f470_rowid_mov_inv_base_nota'])?trim(utf8_decode($data['f470_rowid_mov_inv_base_nota'])):null)."'	-- f470_rowid_mov_inv_base_nota
					, '".date('Y-m-d H:i:s')."'		-- fecha_creacion_registro
				);
			";
			// echo "<pre>";print_r($insert);
			// die;
			$this->db->consulta($insert);
			// echo " \n ***************************************************************************************************************************************";
		} catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            echo '$insert: '.  $insert. "\n";
        }
	}

    public function sendMail($miMensaje = null, $array_configuracion=null){
    	try{
			// echo "<pre>array_configuracion = ";print_r($array_configuracion);die;
			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->params['correo_envio_cron']['Servidor'], $this->params['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->params['correo_envio_cron']['Usuario'])
			->setPassword($this->params['correo_envio_cron']['Password']);

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo
			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo errores importación salidas almacen SIESA\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new importacion();
$salida->importar_documentos();