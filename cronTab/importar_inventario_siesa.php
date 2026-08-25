<?php
/*
* @author jsolano
* @date 2023-08-15
* @descripcion: importar inventario de almacen siesa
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
    Descripcion: metodo para consulta de las inventario de almacen siesa
    Editor: jsolano
    Fecha: 2023-08-15
	*/
    public function importar_data() {
		set_time_limit(0);
		ini_set('memory_limit', '-1');
        try {
        	$transaction = mysqli_query($this->conexion, "START TRANSACTION");
			echo "<pre> \n".date('Y-m-d H:i:s')." Inicio importar inventario almacen sistema siesa\n";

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

				$select_2 = "
					SELECT DISTINCT
						parte.id_parte
						, replace(estructura_arbol.taxonomia,\"'\",'\"') AS taxonomia_encadenada
					FROM parte 
					LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol and estructura_arbol.activate=1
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
					$campos_taxonomia.=', taxonomia_'.($t+1).' varchar(1000)';
					$campos_insert_taxonomia.=', taxonomia_'.($t+1);
				}

				// echo "<br/>numero_niveles_taxomia : ".$numero_niveles_taxomia;
				// echo "<br/>campos_taxonomia : ".$campos_taxonomia;
				// echo "<br/>campos_insert_taxonomia : ".$campos_insert_taxonomia;
				// die;

				try {
					$create_tabla_db = "
						CREATE TABLE IF NOT EXISTS temp_inventario_siesa (
							id_parte_administremos int(11)
							, referencia_inteligente_admon varchar(100)
							, descripcion_referencia_inteligente_admon varchar(1000)
							, codigo_extension_admon varchar(100)
							, descripcion_extension_admon varchar(255)
							, referencia_inteligente_siesa varchar(100)
							, descripcion_parte_siesa varchar(1000)
							, codigo_extension_siesa varchar(100)
							, descripcion_extension_siesa varchar(100)
							, unidad_medida_compra_admon varchar(100)
							, unidad_medida_siesa varchar(100)
							, cantidad_existencia_siesa varchar(100)
							, costo_prom_unitario_siesa varchar(100)
							, descripcion_tipo_inventario_siesa varchar(100)
							, ultimo_costo_unitario_extension_siesa varchar(100)
							, fecha_ultima_entrada_siesa varchar(100)
							, ano_ultima_entrada varchar(4) DEFAULT NULL
							, mes_ultima_entrada varchar(2) DEFAULT NULL
							, dia_ultima_entrada varchar(2) DEFAULT NULL
							, nombre_dia_ultima_entrada varchar(10) DEFAULT NULL
							, fecha_ultima_salida_siesa varchar(25) DEFAULT NULL
							, id_parte_siesa varchar(10)
							, origen varchar(100)
							, descripcion_bodega_siesa varchar(100)
							, cod_ubicacion_siesa varchar(100)
							, tipo_item_siesa varchar(100)
							, cant_disponible_siesa varchar(100)
							, calidad_repuesto varchar(100) DEFAULT NULL
							$campos_taxonomia
							, fecha_creacion_registro timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
						);
					";
					// echo "<pre> $create_tabla_db";
					$this->db->consulta($create_tabla_db);

					$vaciar_tabla_db = "
						-- TRUNCATE TABLE temp_inventario_siesa;
						DELETE FROM temp_inventario_siesa;
					";
					// echo "<pre> $vaciar_tabla_db";
					$this->db->consulta($vaciar_tabla_db);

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

					$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
					$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
					$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
					$id_usuario = 1;

					$partes = "
						SELECT
							id_parte
							, referencia_inteligente
							, parte.nombre
							, pm.id_parte_marca
							, pm.referencia_alterna
							, pm.descripcion_extension
							, cr.nombre AS calidad_repuesto
							, sistema_medida.codigo AS cod_unidad_medida
							, replace(estructura_arbol.taxonomia,\"'\",'\"') AS taxonomia_encadenada
						FROM parte
						LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = parte.unidad_medida_compra_id
						LEFT JOIN parte_marca pm ON pm.parte_id = parte.id_parte AND pm.activate = 1
						LEFT JOIN parte_marca_relacion_tmaestra pmrt ON pmrt.id_parte_marca =pm.id_parte_marca AND pmrt.activate = 1
						LEFT JOIN calidad_repuesto cr ON cr.id_calidad_repuesto = pmrt.id_calidad_repuesto			
						LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol and estructura_arbol.activate=1
						WHERE referencia_inteligente IS NOT NULL AND referencia_inteligente <> '' AND parte.activate = 1 AND parte.id_empresa = $id_empresa
						-- AND (`referencia_inteligente` IN ('RBTR0026','RMIN0002')) 
						-- AND TRIM(id_parte) IN (125,130,5232)
						-- LIMIT 50
					";
					// echo "<pre>partes = ".$partes;
					$consulta = $this->db->consulta($partes);
					$array_partes = [];$array_data_partes = [];$array_data_partes_extensiones = [];
					while($resultados = $this->db->fetch_array($consulta)){
						$array_partes[trim(strtoupper($resultados['referencia_inteligente']))] = $resultados['id_parte'];

						$array_data_partes[$resultados['id_parte']] = [
							'referencia_inteligente' => $resultados['referencia_inteligente']
							, 'descripcion_parte' => $resultados['nombre']
							, 'cod_unidad_medida' => $resultados['cod_unidad_medida']
							// , 'unidad_medida' => $resultados['unidad_medida']
							, 'taxonomia_encadenada' => $resultados['taxonomia_encadenada']
						];

						if($resultados['referencia_alterna']){
							$array_data_partes_extensiones[$resultados['id_parte']][trim(strtoupper($resultados['referencia_alterna']))] = [
								'referencia_inteligente' => $resultados['referencia_inteligente']
								, 'descripcion_parte' => $resultados['nombre']
								, 'id_parte_marca' => $resultados['id_parte_marca']
								, 'extension' => $resultados['referencia_alterna']
								, 'descripcion_extension' => $resultados['descripcion_extension']
								, 'calidad_repuesto' => $resultados['calidad_repuesto']
							];
						}
					}
					// echo "<pre>array_partes = ";print_r($array_partes);die;
					// echo "<pre>array_data_partes = ";print_r($array_data_partes);  die;
					// echo "<pre>array_data_partes_extensiones = ";print_r($array_data_partes_extensiones);  die;

					try {
						$pvstrxmlParametros = "
							<Consulta>
								<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
								<IdConsulta>INVENTARIOGENERAL</IdConsulta>
								<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
								<Parametros>
									<p_id>".$this->params['consumo_ws_siesa']['IdCia']."</p_id>
									<p_bod>".implode(',', $this->params['bodegas_busqueda_repuestos'])."</p_bod>
								</Parametros>
							</Consulta>
						";
						// echo "<pre><hr>";print_r($pvstrxmlParametros);
						$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
						if(isset(json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet'])){
							$resp = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
							// echo "<pre>resp = ";print_r($resp);die;
							if(isset($resp[0])){
								// echo "<pre>varios = ";print_r($resp);  die;
								foreach($resp AS $data){
// if(trim($data['f_referencia']) == 'RMLU0007'){
// echo "<pre>varios = ";print_r($data);  die;
									// // Validar que haya existencia
									// if(round(trim($data['f_cant_existencia_1']),2) > 0){
										// Validar que parte exista en administremos
										if(isset($array_partes[trim(strtoupper($data['f_referencia']))])){
// echo " \n <pre>array_data_partes = ";print_r($array_data_partes[$array_partes[trim(strtoupper($data['f_referencia']))]]);
// echo " \n <pre>array_data_partes_extensiones = ";print_r($array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]][trim(strtoupper($data['f121_id_ext1_detalle']))]);
 
											$data['referencia_inteligente'] = $array_data_partes[$array_partes[trim(strtoupper($data['f_referencia']))]]['referencia_inteligente'];
											$data['descripcion_parte'] = $array_data_partes[$array_partes[trim(strtoupper($data['f_referencia']))]]['descripcion_parte'];
											$data['cod_unidad_medida'] = $array_data_partes[$array_partes[trim(strtoupper($data['f_referencia']))]]['cod_unidad_medida'];
											$data['taxonomia_encadenada'] = $array_data_partes[$array_partes[trim(strtoupper($data['f_referencia']))]]['taxonomia_encadenada'];

											if(isset($data['f121_id_ext1_detalle'])){
												if(
													isset($array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]]) &&
													isset($array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]][trim(strtoupper($data['f121_id_ext1_detalle']))])
												){
													$data['extension'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]][trim(strtoupper($data['f121_id_ext1_detalle']))]['extension'];
													$data['descripcion_extension'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]][trim(strtoupper($data['f121_id_ext1_detalle']))]['descripcion_extension'];
													$data['calidad_repuesto'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($data['f_referencia']))]][trim(strtoupper($data['f121_id_ext1_detalle']))]['calidad_repuesto'];
												}
											}

											$this->insertarParteInventario($transaction, $array_partes[trim(strtoupper($data['f_referencia']))], $data, $campos_insert_taxonomia, $numero_niveles_taxomia);
										}
									// }
// }
								}
							}else{
								// echo "<pre>uni = ";print_r($resp); // die;
								if($resp){
// if(trim($resp['f_referencia']) == 'RMIN0002'){
									// // Validar que haya exsitencia
									// if(round(trim($resp['f_cant_existencia_1']),2) > 0){
										// Validar que parte exista en administremos
										if(isset($array_partes[trim(strtoupper($resp['f_referencia']))])){
											$resp['referencia_inteligente'] = $array_data_partes[$array_partes[trim(strtoupper($resp['f_referencia']))]]['referencia_inteligente'];
											$resp['descripcion_parte'] = $array_data_partes[$array_partes[trim(strtoupper($resp['f_referencia']))]]['descripcion_parte'];
											$resp['cod_unidad_medida'] = $array_data_partes[$array_partes[trim(strtoupper($resp['f_referencia']))]]['cod_unidad_medida'];
											$resp['taxonomia_encadenada'] = $array_data_partes[$array_partes[trim(strtoupper($resp['f_referencia']))]]['taxonomia_encadenada'];

											if(isset($resp['f121_id_ext1_detalle'])){
												if(
													isset($array_data_partes_extensiones[$array_partes[trim(strtoupper($resp['f_referencia']))]]) &&
													isset($array_data_partes_extensiones[$array_partes[trim(strtoupper($resp['f_referencia']))]][trim(strtoupper($resp['f121_id_ext1_detalle']))])
												){
													$resp['extension'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($resp['f_referencia']))]][trim(strtoupper($resp['f121_id_ext1_detalle']))]['extension'];
													$resp['descripcion_extension'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($resp['f_referencia']))]][trim(strtoupper($resp['f121_id_ext1_detalle']))]['descripcion_extension'];
													$resp['calidad_repuesto'] = $array_data_partes_extensiones[$array_partes[trim(strtoupper($resp['f_referencia']))]][trim(strtoupper($resp['f121_id_ext1_detalle']))]['calidad_repuesto'];
												}
											}

											$this->insertarParteInventario($transaction, $array_partes[trim(strtoupper($resp['f_referencia']))], $resp, $campos_insert_taxonomia, $numero_niveles_taxomia);
										}
									// }
// }
								}
							}
						}
					} catch (\Exception $sp0) {
						echo "<pre><hr/>***********************************Error Consulta informacion***********************************";
						print_r($pvstrxmlParametros);
						echo "\n"; print_r(json_decode( json_encode( $sp0 ), true )['faultstring']);
						// die();
					}
				} catch (\Exception $sp) {
					echo "<pre><hr>Error Consulta informacion ";
					// print_r($pvstrxmlParametros);
					echo "\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
				}

				// echo "<pre>result = ";print_r($result); // die;
				if(isset($result->success) && $result->success == 0){
					return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
				}
			}

		  	echo "\n".date('Y-m-d H:i:s')." Fin cron importar inventario almacen sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error importar inventario almacen sistema siesa\n" . $e->getMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	** Inserción inventario de almacen consultas del sistema comercial integrado 
	**/
	private function insertarParteInventario($transaction, $id_parte, $data, $campos_insert_taxonomia, $numero_niveles_taxomia){
		try{
			// echo "<br><pre>parte = $id_parte : ";print_r($data); // die;
			date_default_timezone_set('America/Bogota');

			$cadena_niveles_taxonomia = '';
			$buscar = "| ";
			if($data['taxonomia_encadenada']){
				if (strpos($data['taxonomia_encadenada'], $buscar) !== false) {
					foreach(explode($buscar, $data['taxonomia_encadenada']) AS $key => $data1){
						$cadena_niveles_taxonomia.=",'$data1'";
					}
					for($j=($key+1);$j<$numero_niveles_taxomia;$j++){
						$cadena_niveles_taxonomia.=",''";
					}
				}else{
					$buscar = " / ";
					if (strpos($data['taxonomia_encadenada'], $buscar) !== false) {
						foreach(explode($buscar, $data['taxonomia_encadenada']) AS $key => $data1){
							$cadena_niveles_taxonomia.=",'$data1'";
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
			}else{
				// Si no hay taxonomia. Se crean los campos en blanco
				for($j=0;$j<$numero_niveles_taxomia;$j++){
					$cadena_niveles_taxonomia.=",''";
				}
			}

			if(isset($data['f_fecha_ultima_entrada'])){
				$fecha = new DateTime($data['f_fecha_ultima_entrada']);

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

			$v400_id_ubicacion_aux = null;
			if(!is_array($data['v400_id_ubicacion_aux'])){
				$v400_id_ubicacion_aux = $data['v400_id_ubicacion_aux'];	
			}else{
				if(isset($data['v400_id_ubicacion_aux'][0])){
					$v400_id_ubicacion_aux = $data['v400_id_ubicacion_aux'][0];
				}
			}

			$insert = "
				INSERT into temp_inventario_siesa (
					id_parte_administremos
					, referencia_inteligente_admon
					, descripcion_referencia_inteligente_admon
					, codigo_extension_admon
					, descripcion_extension_admon
					, referencia_inteligente_siesa
					, descripcion_parte_siesa
					, codigo_extension_siesa
					, descripcion_extension_siesa
					, unidad_medida_compra_admon
					, unidad_medida_siesa
					, cantidad_existencia_siesa
					, costo_prom_unitario_siesa
					, descripcion_tipo_inventario_siesa
					, ultimo_costo_unitario_extension_siesa
					, fecha_ultima_entrada_siesa
					, ano_ultima_entrada
					, mes_ultima_entrada
					, dia_ultima_entrada
					, nombre_dia_ultima_entrada
					, fecha_ultima_salida_siesa
					, id_parte_siesa
					, origen
					, descripcion_bodega_siesa
					, cod_ubicacion_siesa
					, tipo_item_siesa
					, cant_disponible_siesa
					, calidad_repuesto
					$campos_insert_taxonomia
					, fecha_creacion_registro
				) VALUES (
					".($id_parte?$id_parte:0)."																			-- id_parte_administremos
					, '".trim($data['referencia_inteligente'])."'														-- referencia_inteligente_admon
					, '".trim($data['descripcion_parte'])."'															-- descripcion_referencia_inteligente_admon
					, '".(isset($data['extension'])?trim($data['extension']):null)."'									-- codigo_extension_admon
					, '".(isset($data['descripcion_extension'])?trim($data['descripcion_extension']):null)."'			-- descripcion_extension_admon
					, '".trim($data['f_referencia'])."'																	-- referencia_inteligente_siesa
					, '".utf8_decode(trim($data['f_desc_item']))."'														-- descripcion_parte_siesa
					, '".(isset($data['f121_id_ext1_detalle'])?utf8_decode(trim($data['f121_id_ext1_detalle'])):"")."'	-- codigo_extension_siesa
					, '".trim($data['f_desc_extension'])."'																-- descripcion_extension_siesa
					, '".(isset($data['cod_unidad_medida'])?trim($data['cod_unidad_medida']):null)."'					-- unidad_medida_compra_admon
					, '".trim($data['f_um'])."'																			-- unidad_medida_siesa
					, '".round(trim($data['f_cant_existencia_1']),2)."'													-- cantidad_existencia_siesa
					, '".round(trim($data['f_costo_prom_uni']),2)."'													-- costo_prom_unitario_siesa
					, '".trim($data['f_desc_tipo_inv'])."'																-- descripcion_tipo_inventario_siesa
					, '".round(trim($data['f_ultimo_costo_uni']),2)."'													-- ultimo_costo_unitario_extension_siesa
					, '".(isset($data['f_fecha_ultima_entrada'])?trim($data['f_fecha_ultima_entrada']):"0000:00:00")."'	-- fecha_ultima_entrada_siesa
					, '".(isset($anio)?$anio:null)."'																	-- ano_ultima_entrada
					, '".(isset($mes)?$mes:null)."'																		-- mes_ultima_entrada
					, '".(isset($dia)?$dia:null)."'																		-- dia_ultima_entrada
					, '".(isset($nombreDia)?$nombreDia:null)."'															-- nombre_dia_ultima_entrada
					, '".(isset($data['f_fecha_ultima_salida'])?trim($data['f_fecha_ultima_salida']):"0000:00:00")."'	-- fecha_ultima_salida_siesa
					, '".$data['f120_id']."'																			-- id_parte_siesa
					, '".trim($data['f_origen'])."'																		-- origen
					, '".trim($data['v400_bodega'])."'																	-- descripcion_bodega_siesa	
					, '".$v400_id_ubicacion_aux."'																		-- cod_ubicacion_siesa
					, '".trim($data['f_ind_tipo_item'])."'																-- tipo_item_siesa
					, '".round(trim($data['f_cant_disponible']),2)."'													-- cant_disponible_siesa
					, '".(isset($data['calidad_repuesto'])?trim($data['calidad_repuesto']):null)."'						-- calidad_repuesto
					$cadena_niveles_taxonomia																			-- taxonomia
					, '".date('Y-m-d H:i:s')."'																			-- fecha_creacion_registro
				)
			";
			// echo "<pre>";print_r($insert);
			$this->db->consulta($insert);
	

/*
	return array('success' => 1, 'msg' => '<label>Se guardo correctamente salida de almacen para el documento '.$datadoc['codigo_doc'].'</label>');
*/
		} catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            echo '$datapartes: ',  $insert, "\n";
        }
	}

    public function sendMail($miMensaje = null, $array_configuracion = null){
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
$salida->importar_data();