<?php
/*
* @author jsolano
* @date 2022-07-25
* @descripcion: importar salidas de almacen siesa
*/
class importacion {
    protected $conexion;
    protected $db;
    protected $correo;

	protected $id_empresa;
	protected $no_empresa;
	protected $id_usuario;
	protected $cod_requisicion;
	protected $cod_cotizacion;
	protected $cod_ordencompra;
	protected $cod_solicitudcompra;
	protected $cod_remision;
	protected $cod_factura;
	protected $cod_entradaalmacen;
	protected $cod_listasuministro;

    function __construct() {
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
		
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

    public function cargarCodigos(){
		$this->cod_requisicion = null;
		$this->cod_cotizacion = null;
		$this->cod_solicitudcompra = null;
		$this->cod_ordencompra = null;
		$this->cod_remision = null;
		$this->cod_factura = null;
		$this->cod_salidaalmacen = null;
		$this->cod_entradaalmacen = null;
		$this->cod_listasuministro = null;

		$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
		$this->id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
		$this->no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
		$this->id_usuario = 1;

		$sql = "SELECT * FROM tipo_transaccion WHERE uso='PARTE' AND activate=1 AND id_empresa = $this->id_empresa";
		$consulta = $this->db->consulta($sql);
		while($resultados = $this->db->fetch_array($consulta)){ 
			// echo "<pre>";print_r($resultados);

			switch ($resultados['id_tipo_transaccion']) {
				case 1:
					$this->cod_requisicion = $resultados['codigo'];
					break;
				case 2:
					$this->cod_cotizacion = $resultados['codigo'];
					break;
				case 3:
					$this->cod_ordencompra = $resultados['codigo'];
					break;
				case 4:
					$this->cod_remision = $resultados['codigo'];
					break;
				case 7:
					$this->cod_factura = $resultados['codigo'];
					break;
				case 10:
					$this->cod_salidaalmacen = $resultados['codigo'];
					break;
				case 12:
					$this->cod_entradaalmacen = $resultados['codigo'];
					break;
				case 13:
					$this->cod_solicitudcompra = $resultados['codigo'];
					break;
				case 14:
					$this->cod_listasuministro = $resultados['codigo'];
					break;
			}
		}
	}

	/*
    Descripcion: metodo para consulta de las salidas de almacen siesa
    Editor: jsolano
    Fecha: 2022-07-25
	*/
    public function importar_documentos() {set_time_limit(0);
        try {
        	$transaction = mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio importar salidas almacen sistema siesa\n";

			if(isset($this->params['consumo_ws_siesa']) && !empty($this->params['consumo_ws_siesa'])){
				// Error en conexión
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL => $this->params['consumo_ws_siesa']['Ip'],
					CURLOPT_HEADER => true,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_TIMEOUT => 10,
					CURLOPT_CONNECTTIMEOUT => 10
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

				$this->cargarCodigos();

				$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));

				$id_estado = '3'; // estado cumplido

				$sql_cod_rq = "
					SELECT id_tipo_transaccion
					FROM `tipo_transaccion` 
					WHERE codigo = '$this->cod_requisicion' AND uso = 'PARTE' AND activate = 1 AND id_empresa = $this->id_empresa
				";
				$tipo_transaccion_rq = $this->db->fetch_array($this->db->consulta($sql_cod_rq))[0];

				$sql_cod_sa = "
					SELECT id_tipo_transaccion
					FROM `tipo_transaccion` 
					WHERE codigo = '$this->cod_salidaalmacen' AND uso = 'PARTE' AND activate = 1 AND id_empresa = $this->id_empresa
				";
				$tipo_transaccion_sa = $this->db->fetch_array($this->db->consulta($sql_cod_sa))[0];

				// Consultar salidas de almacen siesa de las requisiciones creadas desde administremos
				$sql = "
					SELECT 
						codigo_doc
					FROM detalle_transaccion_parte
					WHERE 
						id_tipo_transaccion = $tipo_transaccion_rq AND 
						id_detalle_transaccion_parte NOT IN (
							SELECT detalle_transaccion_parte_padre_id 
							FROM `detalle_transaccion_parte` 
							WHERE id_tipo_transaccion = $tipo_transaccion_sa AND id_estado_documento_transaccion = $id_estado
						)
						AND id_estado_documento_transaccion <> $id_estado
					ORDER BY id_detalle_transaccion_parte ASC
					LIMIT 1000 OFFSET 450
				";
				// echo "<pre>$sql";
				$consulta = $this->db->consulta($sql);
				while($resultados = $this->db->fetch_array($consulta)){
					// echo "<pre>resultados = ";print_r($resultados);
					try {
						$pvstrxmlParametros = "
							<Consulta>
								<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
								<IdConsulta>SALIDAS</IdConsulta>
								<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
								<Parametros>
									<p_id>".$this->params['consumo_ws_siesa']['IdCia']."</p_id>
									<p_bod>".implode(',', $this->params['bodegas_busqueda_repuestos'])."</p_bod>
									<p_cdoc>".$this->params['id_codigo_sa_siesa']."</p_cdoc>
									<p_dref>".$resultados[0]."</p_dref>
								</Parametros>
							</Consulta>
						";
						// echo "<pre><hr>";print_r($pvstrxmlParametros);
						$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
					} catch (\Exception $sp) {
						echo "<pre><hr>";print_r($pvstrxmlParametros);
						echo "<pre>\n Error Consulta informacion\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
					}

					// echo "<pre>result = ";print_r($result); // die;
					if(isset($result->success) && $result->success == 0){
						return json_encode(array('success' => $result->success, 'msg' => $result->msg));exit;
					}

					$data_result =  json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
					if(!empty($data_result['NewDataSet'])){
						$a = $data_result['NewDataSet']['Resultado'];
				// echo "<pre>a = ";print_r($a);  die;
						if($a){
// echo "<pre><hr>";print_r($pvstrxmlParametros);
							if(isset($a[0])){
								echo '<br>is_array';
								$array_detalle_transaccion = [];
								$array_contenido_transaccion = [];
								foreach($a AS $idregistro => $dataconsulta){
									// echo "<pre>";print_r($dataconsulta);die('<<<<');

									$array_detalle_transaccion[$dataconsulta['f350_consec_docto']] = [
										'f350_consec_docto' => $dataconsulta['f350_consec_docto'],
										'f350_referencia' => $dataconsulta['f350_referencia'],
										'f350_fecha' => $dataconsulta['f350_fecha'],
										'f350_id_tipo_docto' => $dataconsulta['f350_id_tipo_docto'],
										'f021_descripcion' => $dataconsulta['f021_descripcion'],
										'f350_notas' => $dataconsulta['f350_notas'],
										'f350_ind_estado' => $dataconsulta['f350_ind_estado'],
										'estado_documento' => $dataconsulta['estado_documento'],
										'usuario_aprobacion' => $dataconsulta['usuario_aprobacion'],
										'usuario_creacion' => $dataconsulta['usuario_creacion'],
										'fecha_creacion' =>  $dataconsulta['fecha_creacion'],
									];

									$extension = null;
									if(isset($dataconsulta['extension'])){
										$extension = $dataconsulta['extension'];
									}

									$ccosto = null;
									if(isset($dataconsulta['ccosto'])){
										$ccosto = $dataconsulta['ccosto'];
									}

									$array_contenido_transaccion[$dataconsulta['f350_consec_docto']][$dataconsulta['f_referencia'].$extension] = [
										'f350_consec_docto' => $dataconsulta['f350_consec_docto'],
										'f_referencia' => $dataconsulta['f_referencia'],
										'f_desc_item' => $dataconsulta['f_desc_item'],
										'extension' => $extension,
										'valor_unitario' => $dataconsulta['valor_unitario'],
										'ccosto' => $ccosto,
										'bodega' => $dataconsulta['bodega'],
										'f_cant_sal_1' => $dataconsulta['f_cant_sal_1'],
										'f_costo_prom_sal' => $dataconsulta['f_costo_prom_sal'],
									];
									
									$array_detalle_transaccion[$dataconsulta['f350_consec_docto']]['partes'] = $array_contenido_transaccion[$dataconsulta['f350_consec_docto']];
								}

// echo "<pre>array_detalle_transaccion = ";print_r($array_detalle_transaccion);
// echo "<pre>array_contenido_transaccion = ";print_r($array_contenido_transaccion);
// die;

								foreach($array_detalle_transaccion AS $key => $array_doc){
									// echo "<pre>";print_r($array_doc);
									$array = [];
									$array[$key] = $array_doc;
									// echo "<pre>";print_r($array);
									$respuesta = $this->insertarSalidasAlmacen($transaction, $resultados, $array_detalle_transaccion, $this->cod_salidaalmacen);
									// echo "<pre>";print_r($respuesta);
									if($respuesta['success'] == 0){
										return json_encode(array('success' => $respuesta['success'], 'msg' => '<label>No se importaron las salidas por error en el proceso.</label><small class="text-danger">'.$respuesta['msg'].'</small>'));exit;
									}

									// // Dar por cumplida la requisicion
									// foreach($array AS $dataSalida){
										// DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => 3], 
											// "codigo_doc = '".TRIM(str_replace('ADM. ', '', $dataSalida['f350_referencia'])).
											// "' AND orden_trabajo_id = ".TRIM(str_replace('OTADMIN = #', '', explode('||', $dataSalida['f350_notas'])[0]))
										// );
									// }
								}
							}else{
								echo '<br>not_array';
								$array_detalle_transaccion = [];
								$array_detalle_transaccion[$a['f350_consec_docto']] = [
									'f350_consec_docto' => $a['f350_consec_docto'],
									'f350_referencia' => $a['f350_referencia'],
									'f350_fecha' => $a['f350_fecha'],
									'f350_id_tipo_docto' => $a['f350_id_tipo_docto'],
									'f021_descripcion' => $a['f021_descripcion'],
									'f350_notas' => $a['f350_notas'],
									'f350_ind_estado' => $a['f350_ind_estado'],
									'estado_documento' => $a['estado_documento'],
									'usuario_aprobacion' => $a['usuario_aprobacion'],
									'usuario_creacion' => $a['usuario_creacion'],
									'fecha_creacion' =>  $a['fecha_creacion'],
								];

								$extension = null;
								if(isset($a['extension'])){
									$extension = $a['extension'];
								}

								$ccosto = null;
								if(isset($dataconsulta['ccosto'])){
									$ccosto = $a['ccosto'];
								}

								$array_contenido_transaccion = [];
								$array_contenido_transaccion[$a['f350_consec_docto']][$a['f_referencia'].$extension] = [
									'f350_consec_docto' => $a['f350_consec_docto'],
									'f_referencia' => $a['f_referencia'],
									'f_desc_item' => $a['f_desc_item'],
									'extension' => $extension,
									'valor_unitario' => $a['valor_unitario'],
									'ccosto' => $ccosto,
									'bodega' => $a['bodega'],
									'f_cant_sal_1' => $a['f_cant_sal_1'],
									'f_costo_prom_sal' => $a['f_costo_prom_sal'],
								];

								$array_detalle_transaccion[$a['f350_consec_docto']]['partes'] = $array_contenido_transaccion[$a['f350_consec_docto']];

// echo "<pre>array_detalle_transaccion = ";print_r($array_detalle_transaccion);
// echo "<pre>array_contenido_transaccion = ";print_r($array_contenido_transaccion);
// die;
								$respuesta = $this->insertarSalidasAlmacen($transaction, $resultados, $array_detalle_transaccion, $this->cod_salidaalmacen);
								// echo "<pre>";print_r($respuesta);die;
								if($respuesta['success'] == 0){
									$transaction->rollback();
									return json_encode(array('success' => $respuesta['success'], 'msg' => '<label>No se importaron las salidas por error en el proceso.</label><small class="text-danger">'.$respuesta['msg'].'</small>'));exit;
								}

								// // Dar por cumplida la requisicion	
								// DetalleTransaccionParte::updateAll(["id_estado_documento_transaccion" => 3 /*, 'consecutivo_alterno' => $a['f440_consec_docto']*/], 
									// "codigo_doc = '".TRIM(str_replace('ADM. ', '', $array_detalle_transaccion[$a['f350_consec_docto']]['f350_referencia'])).
									// "' AND orden_trabajo_id = ".TRIM(str_replace('OTADMIN = #', '', explode('||', $array_detalle_transaccion[$a['f350_consec_docto']]['f350_notas'])[0]))
								// );
							}
						}
					}else{
						// Si no fue encontrado documento en siesa
						echo "<hr/>DOCUMENTO CODIGO_DOC : $resultados[codigo_doc] NO ENCONTRADO.<hr/>";
					}
				}
			}

		  	echo "\Fin cron importar salidas almacen sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error importar salidas almacen sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	** Inserción salidas de almacen consultas del sistema comercial integrado 
	**/
	private function insertarSalidasAlmacen($transaction, $datadoc, $a, $cod_salidaalmacen=null){
		try{
			date_default_timezone_set('America/Bogota');
			// echo '<br><pre>a = ';print_r($a); // die;

			$sql_cod_sa = "
				SELECT id_tipo_transaccion
				FROM `tipo_transaccion` 
				WHERE codigo = '$this->cod_salidaalmacen' AND uso = 'PARTE' AND activate = 1 AND id_empresa = $this->id_empresa
			";
			$tipo_transaccion_sa = $this->db->fetch_array($this->db->consulta($sql_cod_sa))[0];
			foreach($a AS $dataSalida){
				$ot = TRIM(str_replace('OTADMIN = #', '', explode('||', $dataSalida['f350_notas'])[0]));

				$sql_motivo = "
					SELECT id_concepto_transaccion
					FROM concepto_transaccion
					WHERE codigo = TRIM('$dataSalida[f350_id_tipo_docto]') AND id_empresa = $this->id_empresa
				";
				$Motivo = $this->db->fetch_array($this->db->consulta($sql_motivo))[0];
				if(!$Motivo){
					return array('success' => 0, 'msg' => '<label>Concepto de transacción no existente en administremos</label>');exit;
				}

				$sql_detrans = "
					SELECT id_detalle_transaccion_parte
					FROM detalle_transaccion_parte
					WHERE codigo_doc = '". str_replace('ADM. ', '', $dataSalida['f350_referencia'])."'
				";
				$Transaccion = $this->db->fetch_array($this->db->consulta($sql_detrans))[0];

				$dataSalida['usuario_aprobacion'] = 'adminSao6';
				$sql_paprueba = "
					SELECT id_empleado
					FROM usuario
					INNER JOIN usuario_empleado ON usuario.id = usuario_empleado.id
					WHERE id_usuario = '".$dataSalida['usuario_aprobacion']."'
				";
				$PAprueba = $this->db->fetch_array($this->db->consulta($sql_paprueba))[0];

				$dataSalida['usuario_recibe'] = 'jjsolano1';
				$sql_precibe = "
					SELECT id_empleado
					FROM usuario
					INNER JOIN usuario_empleado ON usuario.id = usuario_empleado.id
					WHERE id_usuario = '".$dataSalida['usuario_recibe']."'
				";
				$PRecibe = $this->db->fetch_array($this->db->consulta($sql_precibe))[0];

				$dataSalida['usuario_creacion'] = 'adminSao6';
				$sql_pcreador = "
					SELECT id
					FROM usuario
					WHERE id_usuario = '".$dataSalida['usuario_recibe']."'
				";
				$PCreador = $this->db->fetch_array($this->db->consulta($sql_pcreador))[0];

				$array_data_documento = [
					'id_tipo_transaccion' => $tipo_transaccion_sa,
					'aprobacion' => '0',
					'fecha_transaccion' => date_format(date_create($dataSalida['f350_fecha']), "Y-m-d"),
					'consecutivo_alterno' => $dataSalida['f350_consec_docto'],
					'motivo_salida' => $Motivo,
					'nro_ot' => $ot,
					'id_estado_documento_transaccion' => $dataSalida['f350_ind_estado'],
					'detalle_transaccion_parte_padre_id' => $Transaccion,
					'observaciones' => $dataSalida['f350_notas'],
					'usuario_revisa_aprueba_id' => $PAprueba,
					'usuario_recibe_id' => $PRecibe,
					'usuario_creacion' => $PCreador,
					'fecha_creacion' => date_format(date_create($dataSalida['fecha_creacion']), "Y-m-d"),
				];
// echo "<pre>";print_r($dataSalida['partes']);
				foreach($dataSalida['partes'] AS $datapartes){
					if($datapartes['extension']){
						$cond_extension = "AND parte_marca.referencia_alterna = '".$datapartes['extension']."'";
					}else{
						$cond_extension = '';
					}

					$sql_partemarca = "
						SELECT id_parte_marca FROM parte_marca
						INNER JOIN parte ON parte_marca.parte_id = parte.id_parte AND parte_marca.activate = 1
						WHERE parte.referencia_inteligente = '".$datapartes['f_referencia']."' $cond_extension
					";
					$ParteMarca = $this->db->fetch_array($this->db->consulta($sql_partemarca));

					if($datapartes['ccosto']){
						$sql_activo = "
							SELECT id_activo
							FROM activo
							INNER JOIN ubicacion ON activo.id_ubicacion = ubicacion.id_ubicacion AND ubicacion.codigo = '".$datapartes['ccosto']."'
						";
						$Activo = $this->db->fetch_array($this->db->consulta($sql_activo))[0];

						$sql_bodega = "
							SELECT id_bodega
							FROM bodega
							WHERE codigo = '".$datapartes['bodega']."'
						";
						$Bodega = $this->db->fetch_array($this->db->consulta($sql_bodega))[0];

						$array_data_documento['identificador_'.$ParteMarca['id_parte_marca']] = $ParteMarca['id_parte_marca'];
						$array_data_documento['activo_id_'.$ParteMarca['id_parte_marca']] = $Activo;
						$array_data_documento['fecha_fin_garantia_'.$ParteMarca['id_parte_marca']] = '';
						$array_data_documento['bodega_'.$ParteMarca['id_parte_marca']] = $Bodega;
						$array_data_documento['cantidad_'.$ParteMarca['id_parte_marca']] = round($datapartes['f_cant_sal_1'], 0);
						$array_data_documento['valor_unitario_'.$ParteMarca['id_parte_marca']] = round($datapartes['f_costo_prom_sal'],0);
						$array_data_documento['descuento_'.$ParteMarca['id_parte_marca']] = '';
					}else{
						$array_data_documento = [];
						// echo "<pre>";print_r($datapartes); die;
					}
				}
			}

			// echo "<pre>";print_r($array_data_documento);

			if($array_data_documento){
				$id_parte = null;$array_data_parte = [];$array_data_transaccion = [];
				foreach($array_data_documento AS $key => $valor){
					if (strpos($key, 'identificador_') !== false) {
						$id_parte = str_replace(',', '', $valor);
						if($id_parte){ // Si la extension o referencia no coinciden entre admon y siesa
							$array_data_parte[$id_parte]['identificador'] = str_replace(',', '', $valor);
						}
					}else{
						// !empty($id_parte) = Si la extension o referencia no coinciden entre admon y siesa
						if (isset($id_parte) && !empty($id_parte) && strpos($key, (string)$id_parte) !== false) {
							$array_data_parte[$id_parte][str_replace('_'.$id_parte, '', $key)] = str_replace(',', '', $valor);
						}else{
							$array_data_transaccion[$key] = str_replace(',', '', $valor);
						}
					}
				}
			}

			echo "<pre>";
			echo 'array_data_transaccion ';print_r($array_data_transaccion);
			echo 'array_data_parte ';print_r($array_data_parte);
			// die;

			if($array_data_transaccion){
				// Consultar que documento no exista en db de administremos
				$sql = "
					SELECT 
						codigo_doc
					FROM detalle_transaccion_parte
					WHERE 
						detalle_transaccion_parte_padre_id = $array_data_transaccion[detalle_transaccion_parte_padre_id]
						AND id_tipo_transaccion = $array_data_transaccion[id_tipo_transaccion]
						AND consecutivo_alterno = $array_data_transaccion[consecutivo_alterno]
				";
				$CDetalleTransaccionParte = $this->db->fetch_array($this->db->consulta($sql));
				if(!$CDetalleTransaccionParte){
					$insert_detalle_transaccion_parte = "
						INSERT INTO detalle_transaccion_parte (
							consecutivo_alterno
							, activo_id
							, prioridad_id
							, id_tipo_transaccion
							, fecha_transaccion
							, motivo_id
							, fecha_requerido
							, orden_trabajo_id
							, responsable_id
							, proveedor_id
							, empresa_transportadora
							, placa_vehiculo_transporta
							, num_interno_vehiculo_transporta
							, conductor_transportador
							, id_estado_documento_transaccion 
							, usuario_recibe_id
							, usuario_revisa_aprueba_id
							, detalle_transaccion_parte_padre_id
							, observacion_transaccion
							, usuario_id
							, fecha_creacion
							, activate
						) VALUES (
							$array_data_transaccion[consecutivo_alterno]
							, ".($Activo?$Activo:$array_data_transaccion['activo'])."
							, ".(isset($array_data_transaccion['prioridad_id'])?$array_data_transaccion['prioridad_id']:'null')."
							, ".(isset($array_data_transaccion['id_tipo_transaccion'])?$array_data_transaccion['id_tipo_transaccion']:'null')."
							, $array_data_transaccion[fecha_transaccion]
							, $array_data_transaccion[motivo_salida]
							, ".(isset($array_data_transaccion['fecha_requerido'])?$array_data_transaccion['fecha_requerido']:'null')."
							, $array_data_transaccion[nro_ot]
							, ".(isset($array_data_transaccion['responsable_id'])?$array_data_transaccion['responsable_id']:'null')."
							, ".(isset($array_data_transaccion['proveedor_id'])?$array_data_transaccion['proveedor_id']:'null')."
							, ".(isset($array_data_transaccion['empresa_transportadora'])?$array_data_transaccion['empresa_transportadora']:'null')."
							, ".(isset($array_data_transaccion['placa_vehiculo_transporta'])?$array_data_transaccion['placa_vehiculo_transporta']:'null')."
							, ".(isset($array_data_transaccion['num_interno_vehiculo_transporta'])?$array_data_transaccion['num_interno_vehiculo_transporta']:'null')."
							, ".(isset($array_data_transaccion['conductor_transportador'])?$array_data_transaccion['conductor_transportador']:'null')."
							, 3	// id_estado_documento_transaccion
							, $array_data_transaccion[usuario_recibe_id]
							, $array_data_transaccion[usuario_revisa_aprueba_id]
							, $array_data_transaccion[detalle_transaccion_parte_padre_id]
							, $array_data_transaccion[observaciones]
							, $array_data_transaccion[usuario_creacion]
							, $array_data_transaccion[fecha_creacion]
							, 1	-- activate
						)
					";
					echo"<pre>";echo $insert_detalle_transaccion_parte."</pre><br>\n";
					// $insercion = $this->db->consulta($insert_detalle_transaccion_parte);

					$sql_cons = "
						SELECT codigo_doc
						FROM `detalle_transaccion_parte` 
						WHERE id_tipo_transaccion =  $array_data_transaccion[id_tipo_transaccion]
						ORDER BY id_detalle_transaccion_parte DESC
						LIMIT 1
					";
					$cons = $this->db->fetch_array($this->db->consulta($sql_cons));

					$sql_tip_trans = "
						SELECT id_tipo_transaccion, codigo
						FROM `tipo_transaccion` 
						WHERE id_tipo_transaccion = $array_data_transaccion[id_tipo_transaccion] AND id_empresa = $this->id_empresa
					";
					$TipoTransaccion = $this->db->fetch_array($this->db->consulta($sql_tip_trans));					

					$sql_conc_trans = "
						SELECT id_concepto_transaccion, codigo
						FROM `concepto_transaccion` 
						WHERE id_concepto_transaccion = $array_data_transaccion[motivo_salida] AND id_empresa = $this->id_empresa
					";
					$ConceptoTransaccion = $this->db->fetch_array($this->db->consulta($sql_conc_trans));	

					// Se hace este proceso si ya existen documento y se cambian codigo de los conceptos y transacciones
					$ultimo_codigo = $cons['codigo_doc'];
					$codigo_concepto = $TipoTransaccion['codigo'].'-'.$ConceptoTransaccion['codigo'].'-';
					$pos = strpos($ultimo_codigo, $codigo_concepto);
					if ($pos !== false) {
						$siguiente = str_replace($codigo_concepto, '', $ultimo_codigo) + 1;
					}else{
						$siguiente = 1;
					}

					$cod_transaccion = $TipoTransaccion['codigo'].'-'.$ConceptoTransaccion['codigo'].'-'.$siguiente;

					$update = "
						UPDATE detalle_transaccion_parte 
							SET codigo_doc = '$cod_transaccion'
						WHERE id_detalle_transaccion_parte = (SELECT MAX(id_detalle_transaccion_parte) FROM detalle_transaccion_parte WHERE consecutivo_alterno = '$array_data_transaccion[consecutivo_alterno]')
					";
					echo '<pre>update = ';print_r($update); // die;
					// $edicion = $this->db->consulta($update);

					// Guardar contenido transacción
					if($array_data_parte){
						foreach($array_data_parte AS $key => $valor){
							$sql_conttrans = "
								SELECT cantidad
								FROM contenido_transaccion_parte
								WHERE id_detalle_transaccion_parte = $array_data_transaccion[id_detalle_transaccion_parte] AND parte_marca_id = $valor[identificador]
							";
							$data = $this->db->fetch_array($this->db->consulta($sql_conttrans))[0];

							$sql_activo = "
								SELECT activo.id_ubicacion
								FROM activo
								WHERE ubicacion.id_activo = '".$array_data_transaccion['activo']."'
							";
							$Activo = $this->db->fetch_array($this->db->consulta($sql_activo))[0];

							// print_r($valor);
							// echo '\nid_tipo_transaccion -> '.$array_data_transaccion['id_tipo_transaccion'];
							// echo '\nid_detalle_transaccion_parte'.$DetalleTransaccionParte->id_detalle_transaccion_parte;
							// die;

							$insert_contenido_transaccion_parte = "
								INSERT INTO detalle_transaccion_parte (
									id_detalle_transaccion_parte
									, parte_marca_id
									, cantidad
									, id_tipo_transaccion
									, unidad_medida_garantia_id
									, valor_garantia
									, fecha_entrega
									, ubicacion_entrega_id
									, precio_unitario
									, descuento
									, cantidad_pendiente
									, fecha_entrega_pendiente
									, nro_orden_compra
									, id_calidad_parte
									, fecha_caducidad
									, ubicacion_procedencia_id
									, producto_conforme
									, lote
									, cantidad_solicitada
									, bodega_id
									, ubicacion_id =
									, id_centro_costo
									, cantidad_inventario_actual
									, valor_total_con_iva
									, fecha_fin_garantia
									, activo_id
									, fecha_creacion
									, usuario_id
								) VALUES (
									(SELECT MAX(id_detalle_transaccion_parte) FROM detalle_transaccion_parte WHERE consecutivo_alterno = '$array_data_transaccion[consecutivo_alterno]')
									, $valor[identificador]
									, $valor[cantidad]?$valor[cantidad]:$data[cantidad]
									, $array_data_transaccion[id_tipo_transaccion]
									, $valor[unidad_medida_garantia]
									, $valor[valor_garantia]
									, $valor[fecha_entrega]?$valor[fecha_entrega]:'null'
									, $valor[lugar_entrega]
									, $valor[valor_unitario]
									, $valor[descuento]
									, $valor[cantidad_pendiente]
									, $valor[fecha_entrega_pendiente]
									, $valor[nro_orden_compra]
									, $valor[id_calidad_parte]
									, $valor[fecha_caducidad]
									, $valor[lugar_procedencia]
									, $valor[producto_conforme]
									, $valor[lote]
									, $valor[cantidad_solicitada]
									, $valor[bodega]
									, $valor[ubicacion]
									, $Activo[id_ubicacion]
									, $valor[cantidad_inventario_actual] -- Consulta cantidad inventario de parte
									, $valor[valor_total_con_iva]
									, $valor[fecha_fin_garantia]
									, ".$valor['activo_id']?$valor['activo_id']:$array_data_transaccion['activo']."
									, '".date('Y-m-d H:i:s')."'
									, 1
								)
							";
							echo"<pre>";echo $insert_contenido_transaccion_parte."</pre><br>\n";
							// $insercion = $this->db->consulta($insert_contenido_transaccion_parte);
						}
					}
				}
				else{echo "<pre>$sql";echo 'CDetalleTransaccionParte ';print_r($CDetalleTransaccionParte);}
			}

			return array('success' => 1, 'msg' => '<label>Se guardo correctamente salida de almacen para el documento '.$datadoc['codigo_doc'].'</label>');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            echo '$datapartes: ',  $datapartes, "\n";
        }
	}

    public function sendMail($miMensaje = null, $array_configuracion){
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