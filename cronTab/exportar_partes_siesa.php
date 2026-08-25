<?php
/*
* @author jsolano
* @date 2023-04-26
* @descripcion: exportacion partes a sistema siesa
*/
class exportacion {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo exportacion partes a sistema siesa
    Editor: jsolano
    Fecha: 2023-04-26
	*/
    public function exportar_empleados() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron exportar partes a sistema siesa\n";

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
					die('Error en conexión a siesa.');
				}

				$sql = "SELECT max(id_empresa) AS id_empresa, nombre FROM empresa WHERE activate = 1 GROUP BY nombre";
				$id_empresa = $this->db->fetch_array($this->db->consulta($sql))['id_empresa'];
				$no_empresa = $this->db->fetch_array($this->db->consulta($sql))['nombre'];
				$id_usuario = 1;

				$sql = "
					SELECT 
						referencia_inteligente
						, parte.nombre
						, sistema_medida.codigo AS unidad_medida
						, grupo_impositivo.codigo AS cod_grupo_impositivo
						, tipo_inventario.codigo AS cod_tipo_inventario
						, parte.activate
						, parte_marca.id_clase_activo
						, gip.id_grupo_inventario AS grupo_inventario
						, parte.grupo_inventario_id
						, parte.id_politica_mantenimiento
						, parte_marca.marca_id
						, parte_marca_ubicacion.lugar_consecucion
						, parte_marca.referencia_alterna
						, parte_marca.descripcion_extension
					FROM parte
					INNER JOIN parte_marca ON parte.id_parte = parte_marca.parte_id AND parte_marca.activate = 1 
					LEFT JOIN grupo_impositivo ON grupo_impositivo.id_grupo_impositivo = parte.id_grupo_impositivo
					LEFT JOIN tipo_inventario ON tipo_inventario.id_tipo_inventario = parte.id_tipo_inventario
					LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = parte.unidad_medida_compra_id
					LEFT JOIN grupo_inventario ON grupo_inventario.id_grupo_inventario = parte.grupo_inventario_id
					LEFT JOIN grupo_inventario AS gip ON gip.id_grupo_inventario = grupo_inventario.grupo_inventario_padre_id
					LEFT JOIN parte_marca_ubicacion ON parte_marca_ubicacion.parte_marca_id = parte_marca.id_parte_marca
					WHERE parte.activate = 1
					and parte.id_parte BETWEEN 15700 AND 15750
					ORDER BY parte_marca.id_parte_marca
					-- LIMIT 800,801
				"; 
				// echo "<pre>";print_r($sql);die;
				$consulta = $this->db->consulta($sql);
				$array_data = [];$index = 0;
				while($resultados = $this->db->fetch_array($consulta)){
					// echo "<pre>";print_r($resultados);

					$array_data[$resultados['referencia_inteligente']]['parte'] = [
						'referencia_inteligente' => $resultados['referencia_inteligente'],
						'nombre' => $resultados['nombre'],
						'unidad_medida' => $resultados['unidad_medida'],
						'cod_grupo_impositivo' => $resultados['cod_grupo_impositivo'],
						'cod_tipo_inventario' => $resultados['cod_tipo_inventario'],
						'activate' => $resultados['activate'],

					];

					if($index == 0){
						$array_data[$resultados['referencia_inteligente']]['criterio'] = [
							'marca_1_clase_activo' => $resultados['id_clase_activo'],
							'grupo_inventario' => $resultados['grupo_inventario'],
							'grupo_inventario_id' => $resultados['grupo_inventario_id'],
							'id_politica_mantenimiento' => $resultados['id_politica_mantenimiento'],
							'marca_1_marca' => $resultados['marca_id'],
							'marca_1_lugar_consecucion' => $resultados['lugar_consecucion'],
						];
					}

					$array_data[$resultados['referencia_inteligente']]['extensiones'][] = [
						'referencia_alterna' => $resultados['referencia_alterna'],
						'descripcion_extension' => $resultados['descripcion_extension'],
						'marca_id' => $resultados['marca_id'],
					];

					$index++;
				}


				$array_errores_archivo = null;
				foreach($array_data AS $data){
					// echo "<pre>";print_r($data);
					if($this->consultarParte($data['parte']['referencia_inteligente'], '%')){
						echo "<br/>=================Se crea parte ".$data['parte']['referencia_inteligente']." ".$data['extensiones']['referencia_alterna'];
						$resp = $this->insertarParte($data);
						if($resp){
							// echo "<pre>";print_r($resp);
							$array_errores_archivo.= "Se presentaron los siguientes errores para la parte <em>".$data['parte']['referencia_inteligente']." - ".$data['parte']['nombre'].'</em>';
							$array_errores_archivo.=implode('',$resp);
							$array_errores_archivo.='<hr/><br/>';
						}
					}
				}

				// echo "<pre>array_errores_archivo : ".$array_errores_archivo;
				// die('termina');

				if($array_errores_archivo){
					$mensaje = '<h2>ERRORES IMPORTACIÓN EMPLEADOS SISTEMA</h2>';
					$mensaje.= '<p>A continuación se relaciona los errores presentados en la exportación de las partes consultadas al sistema SIESA, para la empresa <b><em>'.$no_empresa.'</em></b>.</p>';
					$mensaje.= $array_errores_archivo;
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

					$value['nombre_alerta'] = 'Exportación empleados SIESA';
					$value['destinatarios'][$this->params['adminEmail']] = 'Superadministrador';
					$value['destinatarios']['jjsolano@sigmansas.co'] = 'John Jairo Solano';
					$value['destinatarios']['arnaldo.rodriguez@sao6.com.co'] = 'Arnaldo Rodriguez';
					// $value['destinatarios']['johanna.ramirez@sao6.com.co'] = 'Johanna Ramirez Uribe';

					// echo $mensaje;  die;

					$this->sendMail($mensaje, $value);
					echo "<br>____________________________________________________________________________________________________________________</br>";
				}
			}

		  	echo "<br/>\nFin cron exportar partes a sistema siesa.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error exportar partes a sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function consultarParte($ref_inteligente, $extension){
        try {
			$parametros = "
				<p_id_cia>".$this->params['consumo_ws_siesa']['IdCia']."</p_id_cia>
				<p_ref>".TRIM($ref_inteligente)."</p_ref>
				<p_ext>".TRIM($extension)."</p_ext>
			";
			// die("<pre>".$parametros);
			try {
				$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$pvstrxmlParametros = "
					<Consulta>
						<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
						<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
						<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
						<IdConsulta>PRODUCTO</IdConsulta>
						<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
						<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
						<Parametros>
							".$parametros."
						</Parametros>
					</Consulta>
				";
				// echo "<pre>";print_r($pvstrxmlParametros);die('termina');
				$resp = $client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros))->EjecutarConsultaXMLResult->any;
			} catch (\Exception $sp) {
				echo "<pre>\n Error Consulta informacion\n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die();
			}

			// echo "<pre>resp = ";print_r($resp);die('termina');
			$resp = json_decode(json_encode((array) simplexml_load_string($resp)),1)['NewDataSet']['Resultado'];
			// echo "<pre>resp = ";print_r($resp);//die;
			if($resp){
				echo "<br>=> Parte ".TRIM($ref_inteligente)." existente";
				// echo "<pre>varios = ";print_r($resp);die;
				return false;
			}
			return true;
		}catch (Exception $e) {
			echo "\n Error Importar empleados sistema siesa\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
	}

	private function insertarParte($resp){
    	try{
			// echo "<pre>resp = ";print_r($resp);// die;

			$array_errores_archivo = [];
			// CREAR ITEM
			$nro_registro = '0000000';
			$subtipo_registro = '00';
			$version_tipo_registro = '05';
			$cia = str_pad($this->params['consumo_ws_siesa']['IdCia'], 3, "0", STR_PAD_LEFT);
			$accion = ['Creacion' => 0, 'Actualizacion' => 1];
			$consecutivo = str_pad('0000000', 7, " ", STR_PAD_RIGHT);
			$tipo_item = ['Inventario' => 1, 'Servicio' => 2, 'Kit' => 3, 'Fantasma' =>4];	// Longitud registro = 1
			$indicador_compra = ['No' => 0, 'Si' => 1];
			$indicador_venta = ['No' => 0, 'Si' => 1];
			$indicador_manofactura = ['No' => 0, 'Si' => 1];
			$indicador_lote = ['No' => 0, 'Si' => 1, 'Perecedero' => 2];
			$indicador_asignacion = ['No maneja lote' => 0, 'Manual' => 1, 'Automatico' => 2];
			$indicador_precios_extension = ['No' => 0, 'Si' => 1];
			$indicador_serial = ['No' => 0, 'Si' => 1];
			$item_si_paquete = ['No' => 0, 'Si' => 1];
			$item_no_impuestos = ['No' => 0, 'Si' => 1];
			$accion_realizada = $accion['Creacion'];
			$fecha_creacion = date('Ymd');
			$fecha_inactivacion = '';
			$notas_item = substr('NOTAS DE ITEM',0,255);
			$configuracion_serial = substr('',0,10);

			$grupo_impositivo = substr($resp['parte']['cod_grupo_impositivo'],0,4);
			$tipo_inventario = substr($resp['parte']['cod_tipo_inventario'],0,10);
			$unidad_medida = substr($resp['parte']['unidad_medida'],0,10);
			$estado = $resp['parte']['activate'];

			// El grupo impositivo debe ser obligatorio
			if(!$grupo_impositivo){
				$array_errores_archivo[] = '<li><label><b>Grupo Impositivo no válido.</b></label></li>';
			}

			// El tipo inventario debe ser obligatorio
			if(!$tipo_inventario){
				$array_errores_archivo[] = '<li><label><b>Tipo inventario no válido.</b></label></li>';
			}

			// La Unidad de medida debe ser obligatoria
			if(!$unidad_medida){
				$array_errores_archivo[] = '<li><label><b>Unidad de medida para la compra no válida.</b></label></li>';
			}

			// Consultar información tipo inventario servicio
			$pvstrxmlParametros = "
				<Consulta>
					<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
					<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
					<IdProveedor>".$this->params['consumo_ws_siesa']['IdProveedor']."</IdProveedor>
					<IdConsulta>TIPOINVENTARIOEXTENSION</IdConsulta>
					<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
					<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
					<Parametros>
						<p_cia>".$this->params['consumo_ws_siesa']['IdCia']."</p_cia>
					</Parametros>
				</Consulta>
			";
			// echo "<pre>";echo $pvstrxmlParametros; die;
			$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
			$result =$client->EjecutarConsultaXML(array('pvstrxmlParametros' => $pvstrxmlParametros));
			$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1)['NewDataSet']['Resultado'];
			// echo "<pre>a = ";print_r($a); die;
			if($a){
				if(isset($a[0])){
					// echo "<pre>a = ";print_r($a); // die;
					foreach($a AS $datarespuesta){
						if(TRIM($datarespuesta['id_tipo_inventario_servicio']) == TRIM($tipo_inventario)){
							$id_tipo_inventario_servicio = $datarespuesta['id_tipo_inventario_servicio'];

							// Tipo letra configuracion sistema
							if($this->params['tipo_letra'] == 'none'){
								$codigo_extension = substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2);
								$descripcion_corta_extension = substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9);
								$descripcion_extension = substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40);
							}
							if($this->params['tipo_letra'] == 'uppercase'){
								$codigo_extension = mb_strtoupper(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = mb_strtoupper(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = mb_strtoupper(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}
							if($this->params['tipo_letra'] == 'lowercase'){
								$codigo_extension = mb_strtolower(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = mb_strtolower(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = mb_strtolower(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}
							if($this->params['tipo_letra'] == 'capitalize'){
								$codigo_extension = ucwords(substr($datarespuesta['id_extension1_id_tipo_inventario_servicio'],0,2));
								$descripcion_corta_extension = ucwords(substr(TRIM($datarespuesta['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
								$descripcion_extension = ucwords(substr(TRIM($datarespuesta['descripcion_extension1_tipo_inventario_servicio']),0,40));
							}

							$extension_obligatoria = $datarespuesta['extension_obligatoria'];
						}
					}
				}else{
					if(TRIM($a['id_tipo_inventario_servicio']) == TRIM($tipo_inventario)){
						$id_tipo_inventario_servicio = $a['id_tipo_inventario_servicio'];

						// Tipo letra configuracion sistema
						if($this->params['tipo_letra'] == 'none'){
							$codigo_extension = substr($a['id_extension1_id_tipo_inventario_servicio'],0,2);
							$descripcion_corta_extension = substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9);
							$descripcion_extension = substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40);
						}
						if($this->params['tipo_letra'] == 'uppercase'){
							$codigo_extension = mb_strtoupper(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
							$descripcion_corta_extension = mb_strtoupper(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
							$descripcion_extension = mb_strtoupper(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
						}
						if($this->params['tipo_letra'] == 'lowercase'){
							$codigo_extension = mb_strtolower(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
							$descripcion_corta_extension = mb_strtolower(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
							$descripcion_extension = mb_strtolower(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
						}
						if($this->params['tipo_letra'] == 'capitalize'){
							$codigo_extension = ucwords(substr($a['id_extension1_id_tipo_inventario_servicio'],0,2));
							$descripcion_corta_extension = ucwords(substr(TRIM($a['descripcion_corta_extension1_tipo_inventario_servicio']),0,9));
							$descripcion_extension = ucwords(substr(TRIM($a['descripcion_extension1_tipo_inventario_servicio']),0,40));
						}

						$extension_obligatoria = $a['extension_obligatoria'];
					}
				}
			}

			if(!$id_tipo_inventario_servicio){
				$array_errores_archivo[] = '<li><label><b>Tipo de inventario no válido.</b></label></li>';
			}

			// $count = count($array_errores_archivo ?? []);
			// if($count > 0){
				// return $array_errores_archivo;
				// exit();
			// }

			// Tipo letra configuracion sistema
			if($this->params['tipo_letra'] == 'none'){
				$referencia_principal = substr($resp['parte']['referencia_inteligente'],0,50);
				$descripcion_item = substr($resp['parte']['nombre'],0,40);
				$descripcion_corta = substr($resp['parte']['nombre'],0,20);
			}
			if($this->params['tipo_letra'] == 'uppercase'){
				$referencia_principal = mb_strtoupper(substr($resp['parte']['referencia_inteligente'],0,50));
				$descripcion_item = mb_strtoupper(substr($resp['parte']['nombre'],0,40));
				$descripcion_corta = mb_strtoupper(substr($resp['parte']['nombre'],0,20));
			}
			if($this->params['tipo_letra'] == 'lowercase'){
				$referencia_principal = mb_strtolower(substr($resp['parte']['referencia_inteligente'],0,50));
				$descripcion_item = mb_strtolower(substr($resp['parte']['nombre'],0,40));
				$descripcion_corta = mb_strtolower(substr($resp['parte']['nombre'],0,20));
			}
			if($this->params['tipo_letra'] == 'capitalize'){
				$referencia_principal = ucwords(substr($resp['parte']['referencia_inteligente'],0,50));
				$descripcion_item = ucwords(substr($resp['parte']['nombre'],0,40));
				$descripcion_corta = ucwords(substr($resp['parte']['nombre'],0,20));	
			}

			$l=1;
			// Inicio transacción
			// $lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";
			$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";

			$descripcion_item = mb_convert_encoding($descripcion_item, "ISO-8859-1", mb_detect_encoding($descripcion_item,"auto",true));
			$descripcion_corta = mb_convert_encoding($descripcion_corta, "ISO-8859-1", mb_detect_encoding($descripcion_corta,"auto",true));

			// Información parte transacción
			$lineas.= "<Linea>".
				str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
				str_pad('120', 4, "0", STR_PAD_LEFT).	// Tipo de registro
				$subtipo_registro.
				$version_tipo_registro.
				$cia.
				$accion_realizada.
				$consecutivo.
				str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
				str_pad($descripcion_item, 40, " ", STR_PAD_RIGHT).	// Descripción del item
				str_pad($descripcion_corta, 20, " ", STR_PAD_RIGHT).	// Descripción corta
				str_pad($grupo_impositivo, 4, " ", STR_PAD_RIGHT).	// Grupo impositivo
				str_pad($tipo_inventario, 10, " ", STR_PAD_RIGHT).	// Tipo de inventario
				str_pad("", 4, " ", STR_PAD_RIGHT).	// Grupo descuento
				str_pad("001", 3, " ", STR_PAD_RIGHT).	// Segmento de costo
				$tipo_item['Inventario'].	// Tipo de item
				$indicador_compra['Si'].	// Indicador de compra
				$indicador_venta['No'].	// Indicador de venta
				$indicador_manofactura['No'].	// Indicador de manufactura
				$indicador_lote['No'].	// Indicador de lote
				$indicador_asignacion['No maneja lote'].	// Indicador de asignacion
				str_pad('0000', 4, "0", STR_PAD_RIGHT).	// Dias de vida util
				str_pad('', 15, " ", STR_PAD_RIGHT).	// Tercero proveedor
				str_pad('', 3, " ", STR_PAD_RIGHT).	// Sucursal proveedor
				str_pad('', 15, " ", STR_PAD_RIGHT).	// Tercero cliente
				str_pad('', 3, " ", STR_PAD_RIGHT).	// Sucursal cliente
				str_pad($unidad_medida, 4, " ", STR_PAD_RIGHT).	// Unidad de inventario
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de inventario
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de inventario
				str_pad('', 4, " ", STR_PAD_RIGHT).	// Unidad adicional
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad adicional
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad adicional
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad adicional
				str_pad($unidad_medida, 4, " ", STR_PAD_RIGHT).	// Unidad de orden
				str_pad(1, 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad de orden
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de orden
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de orden
				str_pad('', 4, " ", STR_PAD_RIGHT).	// Unidad de empaque
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Factor de la unidad de empaque
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Peso en unidad de empaque
				str_pad('', 6, "0", STR_PAD_LEFT).'.'.str_pad('', 4, "0", STR_PAD_RIGHT).	// Volumen en unidad de empaque
				$indicador_precios_extension['No'].	// Indicador de precios por extension
				$estado.	// Estado del ítem
				str_pad($fecha_inactivacion, 8, " ", STR_PAD_RIGHT).	// Fecha de inactivación
				$fecha_creacion.	// Fecha de creación
				str_pad($notas_item, 255, " ", STR_PAD_RIGHT).	// Notas del ítem
				$indicador_serial['No'].	// Indicador de serial
				str_pad($configuracion_serial, 10, " ", STR_PAD_RIGHT).	// Configuración de serial
				$item_si_paquete['No'].	// Determina si el ítem maneja paquete
				$item_no_impuestos['No'].	// Determina que el ítem no maneja impuestos por ser un producto exento
			"</Linea>\n\t\t";

			// Fin transacción
			// $lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";
			$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

			$pvstrDatos = "
				<Importar>
					<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
					<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
					<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
					<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
					<Datos>
					".$lineas."
					</Datos>
				</Importar>
			";
			// echo "<pre>";echo $pvstrDatos;die;

			$printTipoError = 0;
			$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
			$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
			// echo "<pre>";print_r($result);die;
			if($result->printTipoError <> 0){
				$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
				// print_r($a);die();
				// Yii::error('RESULT CREAR PARTE EN SIESA = '.print_r($a['NewDataSet']['Table']['f_detalle'], true), "info", "application.controller.ParteController");
				// Si solo se devuelve un error. Estructura array es diferente en numero de registros errores
				if(isset($a['NewDataSet']['Table']['f_detalle'])){
					if(is_array($a['NewDataSet']['Table']['f_valor'])){
						$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
					}else{
						$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
					}
				}else{
					if(isset($a['NewDataSet']['Table']['f_detalle'])){
						foreach($a['NewDataSet']['Table'] AS $errores){
							if(is_array($errores['f_valor'])){
								$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
							}else{
								$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
							}
						}
					}else{
						if(isset($a['NewDataSet']['Table'][0])){
							foreach($a['NewDataSet']['Table'] AS $errores){
								if(is_array($errores['f_valor'])){
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
								}else{
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
								}
							}
						}
					}
				}
			}

			// COMPLETAR CRITERIOS
			$count = count($array_errores_archivo ?? []);
			if($count == 0){
				$version_tipo_registro = '02';
// echo "<pre>";print_r($this->params['lista_criterios']);
// echo "<pre>";print_r($resp['criterios']);
// die;
				foreach($this->params['lista_criterios'] AS $criterios){
					// echo "<br/>criterio siesa = ".$criterios['SIESA'];
					// echo "<br/>criterio administremos = ".$criterios['ADMINISTREMOS'];
					$campo = explode('->', $criterios['ADMINISTREMOS']);
					if($campo[1]){
						$valor_campo_criterio = $resp['criterio'][$campo[1]];
					}else{
						$valor_campo_criterio = $resp['criterio'][$campo[0]];
					}
					// echo "<br/>valor_campo_criterio = ".$valor_campo_criterio;

					// echo "<pre>LISTA_ADMINISTREMOS = ";print_r($criterios['LISTA_ADMINISTREMOS']);
					$lista_campos = explode(',',$criterios['LISTA_ADMINISTREMOS']['campos']);
					// echo "lista_campos : ";print_r($lista_campos);
					$valor_criterio = null;
					
					foreach($this->consultarTabla($criterios['LISTA_ADMINISTREMOS']['tabla'], $criterios['LISTA_ADMINISTREMOS']['campos'], $criterios['LISTA_ADMINISTREMOS']['condicion']) AS $data_lista){
						// echo "<pre>data_lista : ";print_r($data_lista);
						// echo  "<br/>".$data_lista[$lista_campos[0]] .'=='. $valor_campo_criterio.' = ';
						if($data_lista[$lista_campos[0]] == $valor_campo_criterio){
							$valor_criterio = $data_lista[$lista_campos[1]];
						}
					}
					// echo "<br/>valor_criterio = ".$valor_criterio;

					if($valor_criterio){
						$l=1;

						// Inicio transacción
						$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";

						// Información parte transacción
						$lineas.= "<Linea>".
							str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
							str_pad('125', 4, "0", STR_PAD_LEFT).	// Tipo de registro
							$subtipo_registro.	// Subtipo de registro
							$version_tipo_registro.	// Versión del tipo de registro
							$cia.	// Compañía
							$accion['Actualizacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
							$consecutivo.	// Codigo item
							str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
							str_pad($criterios['SIESA'], 3, " ", STR_PAD_RIGHT).	// Plan
							str_pad($valor_criterio, 4, " ", STR_PAD_RIGHT).	//	Criterio mayor
						"</Linea>\n\t\t";

						// Fin transacción
						$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

						$pvstrDatos = "
							<Importar>
								<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
								<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
								<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
								<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
								<Datos>
								".$lineas."
								</Datos>
							</Importar>
						";

						// echo "<pre>";echo $pvstrDatos; // die;
						// Yii::error('CRITERIOS PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");

						$printTipoError = 0;
						$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
						$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
						// echo "<pre>";print_r($result->printTipoError);die;
						if($result->printTipoError <> 0){
							$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
							// print_r($a);die();
							// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
							if(isset($a['NewDataSet']['Table']['f_detalle'])){
								if(is_array($a['NewDataSet']['Table']['f_valor'])){
									$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' '.implode(', ', $a['NewDataSet']['Table']['f_valor']).'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
								}else{
									$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' '.$a['NewDataSet']['Table']['f_valor'].'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
								}
							}else{
								if(isset($a['NewDataSet']['Table'])){
									foreach($a['NewDataSet']['Table'] AS $errores){
										if(is_array($errores['f_valor'])){
											$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' '.implode(', ', $errores['f_valor']).'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
										}else{
											$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' '.$errores['f_valor'].'.</b> <em class = "text-danger"><u>'.$criterios['CRITERIO'].'</u></em></label></li>';
										}
									}
								}
							}
						}
					}
				}
			}

			// CREAR EXTENSION
			$count = count($array_errores_archivo ?? []);
			if($count == 0){
				try {
					$l=1;
					$version_tipo_registro = '01';

					// Inicio transacción
					$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";

					$lineas_extensiones = '';

					// Recorrer marcas de la parte
					foreach($resp['extensiones'] AS $datamarca){
						$referencia_alterna = TRIM($datamarca['referencia_alterna']);
						$descripcion_extension_alterna = TRIM($datamarca['descripcion_extension']);
						$marca = TRIM($datamarca['marca_id']);

						// echo "<br/>->".$marca;
						// echo "<br/>->".$referencia_alterna;
						// echo "<br/>->".$descripcion_extension_alterna;


						// Tipo letra configuracion sistema
						if($this->params['tipo_letra'] == 'none'){
							$referencia_alterna = $referencia_alterna;
							$descripcion_extension_alterna = $descripcion_extension_alterna;
						}
						if($this->params['tipo_letra'] == 'uppercase'){
							$referencia_alterna = mb_strtoupper($referencia_alterna);
							$descripcion_extension_alterna = mb_strtoupper($descripcion_extension_alterna);
						}
						if($this->params['tipo_letra'] == 'lowercase'){
							$referencia_alterna = mb_strtolower($referencia_alterna);
							$descripcion_extension_alterna = mb_strtolower($descripcion_extension_alterna);
						}
						if($this->params['tipo_letra'] == 'capitalize'){
							$referencia_alterna = ucwords($referencia_alterna);
							$descripcion_extension_alterna = ucwords($descripcion_extension_alterna);
						}

						$codigo_extension_detalle = substr($referencia_alterna,0,20);
						$descripcion_extension_detalle = substr($descripcion_extension_alterna,0,40);
						$descripcion_corta_extension_detalle = mb_strtoupper(substr($descripcion_extension_alterna,0,10));

						$codigo_extension_detalle = mb_convert_encoding($codigo_extension_detalle, "ISO-8859-1", mb_detect_encoding($codigo_extension_detalle,"auto",true));
						$descripcion_extension_detalle = mb_convert_encoding($descripcion_extension_detalle, "ISO-8859-1", mb_detect_encoding($descripcion_extension_detalle,"auto",true));
						$descripcion_corta_extension_detalle = mb_convert_encoding($descripcion_corta_extension_detalle, "ISO-8859-1", mb_detect_encoding($descripcion_corta_extension_detalle,"auto",true));

						if($extension_obligatoria == 1 && !TRIM($codigo_extension_detalle)){
							$array_errores_archivo[] = '<li><label><b>La extensión en la <em><u>'.$marca.'</u></em> es obligatoria.</b></label></li>';
						}

						if($extension_obligatoria == 1 && !TRIM($descripcion_extension_alterna)){
							$array_errores_archivo[] = '<li><label><b>La descripción de la extensión en la <em><u>'.$marca.'</u></em> es obligatoria.</b></label></li>';
						}

						$count = count($array_errores_archivo ?? []);
						if($count > 0){
							return $array_errores_archivo;
							exit();
						}

						// Información parte transacción
						$lineas_extensiones.= "<Linea>".
							str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
							str_pad('116', 4, "0", STR_PAD_LEFT).	// Tipo de registro
							$subtipo_registro.	// Subtipo de registro
							$version_tipo_registro.	// Versión del tipo de registro
							$cia.	// Compañía
							$accion['Actualizacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
							'1'.	// Indica el tipo si es extensión1 o si es extensión2. el maestro que se desea crear.
							str_pad($codigo_extension, 2, " ", STR_PAD_RIGHT).	// Codigo extension
							str_pad($descripcion_extension, 40, " ", STR_PAD_RIGHT).	// Descripción de la extensión
							str_pad($descripcion_corta_extension, 9, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
							str_pad($codigo_extension_detalle, 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
							str_pad(($descripcion_extension_detalle), 40, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
							str_pad($descripcion_corta_extension_detalle, 10, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
						"</Linea>\n\t\t";	
					}

					$lineas.= $lineas_extensiones;

					// Fin transacción
					$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";

					$pvstrDatos = "
						<Importar>
							<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
							<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
							<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
							<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
							<Datos>
							".$lineas."
							</Datos>
						</Importar>
					";
					// echo "<pre>";echo $pvstrDatos;// die;
					$printTipoError = 0;
					$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
					// echo "<pre>";print_r($result);// die;
					if($result->printTipoError <> 0){
						$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
						// print_r($a); // die();
						// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
						if(isset($a['NewDataSet']['Table']['f_detalle'])){
							if(is_array($a['NewDataSet']['Table']['f_valor'])){
								$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
							}else{
								$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
							}
						}else{
							if(isset($a['NewDataSet']['Table'])){
								foreach($a['NewDataSet']['Table'] AS $errores){
									if(is_array($errores['f_valor'])){
										$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
									}else{
										$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
									}
								}
							}
						}
					}
				} catch (\Exception $sp) {
					// echo "<pre>";echo $pvstrDatos;// die;
					echo "<pre>Error creación partes SIESA ";print_r($sp);
				}
			}

			// ASOCIAR ITEM-EXTENSION
			$count = count($array_errores_archivo ?? []);
			if($count == 0){
				// Recorrer marcas de la parte
				$l=1;
				$version_tipo_registro = '02';

				// Inicio transacción
				// $lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.$version_tipo_registro.$cia."</Linea>\n\t\t";
				$lineas = "<Linea>".str_pad(($nro_registro+$l), 7, "0", STR_PAD_LEFT).'000000'.'01'.$cia."</Linea>\n\t\t";
				
				$lineas_asociacion = '';					
				foreach($resp['extensiones'] AS $datamarca){
					$referencia_alterna = TRIM($datamarca['referencia_alterna']);

					// Tipo letra configuracion sistema
					if($this->params['tipo_letra'] == 'none'){
						$referencia_alterna = $referencia_alterna;
					}
					if($this->params['tipo_letra'] == 'uppercase'){
						$referencia_alterna = mb_strtoupper($referencia_alterna);
					}
					if($this->params['tipo_letra'] == 'lowercase'){
						$referencia_alterna = mb_strtolower($referencia_alterna);
					}
					if($this->params['tipo_letra'] == 'capitalize'){
						$referencia_alterna = ucwords($referencia_alterna);
					}

					$codigo_extension_detalle = substr($referencia_alterna,0,20);
					$codigo_extension_detalle = mb_convert_encoding($codigo_extension_detalle, "ISO-8859-1", mb_detect_encoding($codigo_extension_detalle,"auto",true));

					// Información parte transacción
					$lineas_asociacion.= "<Linea>".
						str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).	// Numero de registro
						str_pad('121', 4, "0", STR_PAD_LEFT).	// Tipo de registro
						$subtipo_registro.	// Subtipo de registro
						$version_tipo_registro.	// Versión del tipo de registro
						$cia.	// Compañía
						$accion['Creacion'].	// Indica si remplaza la información de la extensión cuando este ya existe.
						$consecutivo.	// Codigo item
						str_pad($referencia_principal, 50, " ", STR_PAD_RIGHT).	// Referencia principal
						str_pad($codigo_extension_detalle, 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
						str_pad('', 20, " ", STR_PAD_RIGHT).	// Descripción corta de extensión
						$estado.	// Estado del ítem
						str_pad($fecha_inactivacion, 8, " ", STR_PAD_RIGHT).	// Fecha de inactivación
						$fecha_creacion.	// Fecha de creación
					"</Linea>\n\t\t";
				}
				$lineas.= $lineas_asociacion;

				// Fin transacción
				// $lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.$version_tipo_registro.$cia."</Linea>";
				$lineas.= "<Linea>".str_pad(($nro_registro+(++$l)), 7, "0", STR_PAD_LEFT).'999900'.'01'.$cia."</Linea>";

				$pvstrDatos = "
					<Importar>
						<NombreConexion>".$this->params['consumo_ws_siesa']['NombreConexion']."</NombreConexion> 
						<IdCia>".$this->params['consumo_ws_siesa']['IdCia']."</IdCia>
						<Usuario>".$this->params['consumo_ws_siesa']['Usuario']."</Usuario>
						<Clave>".$this->params['consumo_ws_siesa']['Clave']."</Clave>
						<Datos>
						".$lineas."
						</Datos>
					</Importar>
				";

				// echo "<pre>";echo $pvstrDatos;die;
				// Yii::error('ASOCIACIÓN ITEM-EXTENSION PARTE EN SIESA = '.$pvstrDatos, "info", "application.controller.ParteController");

				$printTipoError = 0;
				$client = new \SoapClient($this->params['consumo_ws_siesa']['Ip'], array('encoding'=>'ISO-8859-1', 'wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
				$result = $client->ImportarXML(array('pvstrDatos' => $pvstrDatos, 'printTipoError' => $printTipoError));
				// echo "<pre>";print_r($result->printTipoError);die;
				if($result->printTipoError <> 0){
					$a = json_decode(json_encode((array) simplexml_load_string($result->ImportarXMLResult->any)),1);
					// print_r($a);die();
					// Si solo se devuelve un error. Estructura array es diferente en numero de registros erorres
					if(isset($a['NewDataSet']['Table']['f_detalle'])){
						if(is_array($a['NewDataSet']['Table']['f_valor'])){
							$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $a['NewDataSet']['Table']['f_valor']).'</u></em>.</b></label></li>';
						}else{
							$array_errores_archivo[] = '<li><label><b>'.$a['NewDataSet']['Table']['f_detalle'].' <em class = "text-danger"><u>'.$a['NewDataSet']['Table']['f_valor'].'</u></em>.</b></label></li>';
						}
					}else{
						if(isset($a['NewDataSet']['Table'])){
							foreach($a['NewDataSet']['Table'] AS $errores){
								if(is_array($errores['f_valor'])){
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.implode(', ', $errores['f_valor']).'</u></em>.</b></label></li>';
								}else{
									$array_errores_archivo[] = '<li><label><b>'.$errores['f_detalle'].' <em class = "text-danger"><u>'.$errores['f_valor'].'</u></em>.</b></label></li>';
								}
							}
						}
					}
				}
			}

			// echo "<pre>";print_r($array_errores_archivo);die;
			return $array_errores_archivo;
		}catch (Exception $e) {
			echo "\n Error proceso inserción partes\n" . $e->errorMessage() . "\n";
		}
	}

    /*
	** Este metodo es para consultar una tabla dada
    */
	public function consultarTabla($tabla=null, $campos=null, $condicion=null){
		if(!$tabla){
			return [];
		}

		$query="SELECT $campos FROM $tabla $condicion"; 
		$consulta = $this->db->consulta($query);
		$array = [];$i=0;
		while($resultados = $this->db->fetch_array($consulta)){ 
			foreach(explode(',',$campos) AS $vc){
				$array[$i][$vc] = $resultados[$vc];
			}
			$i++;
		}
// echo "<pre>result consultarTabla : ";print_r($array);// die;
		return ($array);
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
		    echo "\n Error envio correo errores Exportación de empleados a SIESA\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new exportacion();
$salida->exportar_empleados();