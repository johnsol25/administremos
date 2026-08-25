<?php
use PHPFireStore\FireStoreApiClient;
use PHPFireStore\FireStoreDocument;
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para importar revisiones preoperacionales creadas desde app
*/
class principal {
    protected $conexion;
    protected $db;
    protected $params;
    public    $repeticiones;
    public    $lista_vehiculos;
	public    $id_fuente;

    function __construct() {
		error_reporting(-1);
		error_reporting(E_ALL);
		ini_set('error_reporting', E_ALL);

    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		include('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		include('firestore.php');
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$this->params = include('../config/params.php');
		$this->repeticiones = 0;
		$this->lista_vehiculos = '';
		$this->id_fuente = 'SYSRP';
    }

	/*
    Descripcion: metodo para consultar revisiones preoperacionales creadas desde app
    Editor: jsolano
    Fecha: 2019-02-24
	*/
    public function fn_consulta_info() {set_time_limit(600);
        try {
			echo date('Y-m-d H:i:s')."\nInicio cron actualización revisiones en administremos\n";

        	mysqli_query($this->conexion, "START TRANSACTION");
			// https://engineering.flosports.tv/google-cloud-firestore-document-crud-with-php-1df1c084e45b
			$firestore = new FireStoreApiClient(
				'administremos2', 'AIzaSyCLcjOHlacHUB9Ny8748N9rcFx3xBGeNzA'
			);
			echo "<br>\n-----------------INICIO PROCESO CREAR REVISIONES";
			$this->obtenerevisiones($firestore);
			echo "<br><br>\n\n-----------------FIN PROCESO CREAR REVISIONES";
			mysqli_query($this->conexion, "COMMIT");
			
			echo "<br>\n-----------------INICIO PROCESO ACTUALIZAR KILOMETRAJES";
			$this->actualizar_kilometraje($firestore);
			echo "<br><br>\n\n-----------------FIN PROCESO ACTUALIZAR KILOMETRAJES";

		  	echo "<br>\Fin cron actualización revisiones en administremos.\n";
		}catch (Exception $e) {
			echo "\n Error en actualización de las revisiones preoperacionales desde firestore\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    private function obtenerevisiones($firestore){
		try {
			echo '<br>\nRepeticion #'.$this->repeticiones;
			$collectionName = 'messages';
			$documentos = $firestore->getCollection($collectionName);
			$array_campos = [
				'combustible',
				'fecha',					// Momento en que fue realizada la revisión
				'id', 						// id_empleado
				'vehi', 					// placa
				'kilometraje', 				// placa
				'novedadaRevision', 		// novedades de formulario de items
				'novedad', 					// Novedad reportada fuera de formulario
				'observacion',				// Observación generada en novedad reportada fuera de formulario
				'versionApp'				// Version App cuando se realizo la revision
			];

			// echo "<pre>";print_r($documentos);
			foreach ($documentos as $key => $documentId) {
				// $data = $firestore->getDocument($collectionName, $documentId); // No se use porque devuelve variable privada
				$campos = $firestore->queryfields($collectionName, $documentId);
				$array_exists = [];$id_revision = '';

				$id_empresa = '';
				foreach ($campos->fields as $id => $data) {						
					if(in_array($id, $array_campos)){
						if(isset($data->stringValue)){
							$valor = $data->stringValue;
						}else{
							$valor = $data->integerValue;
						}

						if($id == 'fecha'){
							$array_exists[$id] = str_replace('T', ' ', substr($data->stringValue, 0 , 19));
							$array_exists['key_firestore'] = $valor;
						}else{
							$array_exists[$id] = trim(str_replace('undefined', '',$valor));
						}
					}

					if($id == 'id_empresa'){
						$id_empresa = (string)$data->stringValue;
					}
				}

				$this->lista_vehiculos[] = "'".$array_exists['vehi']."'";

				$array_exists['key'] = $documentId;
				$id_revision = $array_exists['fecha'].'|'.$array_exists['vehi'].'|'.(int)$array_exists['combustible'].'|'.$array_exists['kilometraje'].'|'.$array_exists['id'];

				// Obtener en nombre de la empresa
				$select = "
					SELECT empresa.nombre FROM activo 
					INNER JOIN version_pesv ON version_pesv.id_version_pesv = activo.id_version_pesv
					INNER JOIN empresa ON empresa.id_empresa = version_pesv.id_empresa
					WHERE upper(placa) = upper('$array_exists[vehi]') OR upper(activo.codigo) = upper('$array_exists[vehi]')
					LIMIT 1
				";
				$empresa = $this->db->fetch_array($this->db->consulta($select));

				if($empresa['nombre']){
					// Si trae dato es porque ya existe en la base
					$sql = "
						SELECT * FROM (
							SELECT DISTINCT
								'$documentId' AS id_documento,
								'$id_revision' AS documento,
								CONCAT(fecha_reporte,'|',upper(placa),'|',TRUNCATE(combustible,0),'|',TRUNCATE(kilometraje,0),'|',id_empleado) AS cadena
							FROM alistamiento 
							INNER JOIN usuario_empleado ON alistamiento.usuario_id = usuario_empleado.id
							WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]'
						) AS A WHERE cadena = documento 
						LIMIT 1
					";
					// echo '<pre>'.$sql;die;
					$consulta = $this->db->consulta($sql);
					if($consulta->num_rows == 0){
						$resultados = $this->db->fetch_array($consulta);
						// echo "<pre>resultados = ";print_r($resultados);

						// Guardar novedades generadas desde la lista de items a revisar
						$novedades = explode("<|>", $array_exists['novedadaRevision']);// print_r($novedades);

						foreach($novedades as $nov){
							$foto = null;
							if(isset($campos->fields->fotos->arrayValue)){
								foreach($campos->fields->fotos->arrayValue->values AS $keyfoto => $datafoto){
									if($datafoto->mapValue->fields->item->stringValue == utf8_decode($nov)){
										$foto = $datafoto->mapValue->fields->foto->stringValue;
									}
								}
							}

							if($nov!=''){
								$array_data[$array_exists['fecha']][$array_exists['vehi']][] = [
									'key' => $documentId,
									'fecha_reporte' => $array_exists['fecha'],
									'novedad' => utf8_decode($nov),
									'kilometraje' => $array_exists['kilometraje'],
									'combustible' => $array_exists['combustible'],
									'usuario_id' => "(SELECT id FROM usuario_empleado WHERE id_empleado = $array_exists[id])",
									'id_empleado' => $array_exists['id'],
									'fecha_creacion' => date('Y-m-d H:i:s'),
									'activate' => 1,
									'id_activo' => "(SELECT id_activo FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
									'codigo' => "(SELECT codigo FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
									'placa' => "(SELECT placa FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
									'id_pregunta' => "(
										SELECT id_opcion from opcion 
										WHERE activate = 1 AND (trim(nombre) = trim('$nov') OR CAST(CONVERT(nombre USING utf8) AS binary) = '$nov')
										LIMIT 1
									)",
									'key_firebase' => $array_exists['key_firestore'],
									'empresa' => $empresa['nombre'],
									'versionApp' => isset($array_exists['versionApp'])?$array_exists['versionApp']:null,
									'fuente' => 'Novedad generada desde el formulario lista de items en bd administremos',
									'foto' => $foto,
									'vehi' => $array_exists['vehi'],
								];
							}
						}

						// Guardar novedades generadas de el formulario de agregar novedad
						if(isset($array_exists['novedad'])){
							// $array_data[$array_exists['fecha']][$array_exists['vehi'].'-novedad'][] = [
							$array_data[$array_exists['fecha']][$array_exists['vehi']][1] = [
								'key' => $documentId,
								'fecha_reporte' => $array_exists['fecha'],
								'novedad' => utf8_decode($array_exists['novedad']),
								'kilometraje' => $array_exists['kilometraje'],
								'combustible' => $array_exists['combustible'],
								'observacion' => utf8_decode("'$array_exists[observacion]'"),
								'usuario_id' => "(SELECT id FROM usuario_empleado WHERE id_empleado = $array_exists[id])",
								'id_empleado' => $array_exists['id'],
								'fecha_creacion' => date('Y-m-d H:i:s'),
								'activate' => 1,							
								'id_activo' => "(SELECT id_activo FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
								'codigo' => "(SELECT codigo FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
								'placa' => "(SELECT placa FROM activo WHERE placa = '$array_exists[vehi]' OR codigo = '$array_exists[vehi]' LIMIT 1)",
								'key_firebase' => $array_exists['key_firestore'],
								'empresa' => $empresa['nombre'],
								'versionApp' => $array_exists['versionApp'],
								'fuente' => 'Novedad generada desde el formulario agregar novedad en bd administremos',
								'vehi' => $array_exists['vehi'],
							];
						}

					}
				}
			}
			// echo "<pre>array_data = ";print_r($array_data);

			if(isset($array_data)){
				ksort($array_data);//Se ordena por fecha de creacion de la revisión.
				$this->guardarevisiones($array_data, $firestore);
			}

			// Se consulta si ya existe revisiones en firestore que ya insertadas en administremos para borrarlas
			$documentos = $firestore->getCollection($collectionName);
			foreach ($documentos as $key => $documentId) {
				$campos = $firestore->queryfields($collectionName, $documentId);
				$array_exists = [];
				foreach ($campos->fields as $id => $data) {
					if(in_array($id, $array_campos)){
						if(isset($data->stringValue)){
							$valor = $data->stringValue;
						}else{
							$valor = $data->integerValue;
						}
						if($id == 'fecha'){
							$array_exists[$id] = str_replace('T', ' ', substr($data->stringValue, 0 , 19));
							$array_exists['key_firestore'] = $valor;
						}else{
							$array_exists[$id] = trim(str_replace('undefined', '',$valor));
						}
					}
				}

				$array_exists['key'] = $documentId;
				$id_revision = $array_exists['fecha'].'|'.$array_exists['vehi'].'|'.(int)$array_exists['combustible'].'|'.$array_exists['kilometraje'].'|'.$array_exists['id'];

				// Obtener en nombre de la empresa
				$select = "
					SELECT empresa.nombre FROM activo 
					INNER JOIN version_pesv ON version_pesv.id_version_pesv = activo.id_version_pesv
					INNER JOIN empresa ON empresa.id_empresa = version_pesv.id_empresa
					WHERE upper(placa) = upper('$array_exists[vehi]') OR upper(activo.codigo) = upper('$array_exists[vehi]')
					LIMIT 1
				";
				$empresa = $this->db->fetch_array($this->db->consulta($select));

				if($empresa['nombre']){
					// Si trae dato es porque ya existe en la base
					$sql = "
						SELECT * FROM (
							SELECT DISTINCT
								'$documentId' AS id_documento,
								'$id_revision' AS documento,
								CONCAT(fecha_reporte,'|',upper(placa),'|',TRUNCATE(combustible,0),'|',TRUNCATE(kilometraje,0),'|',id_empleado) AS cadena
							FROM alistamiento 
							INNER JOIN usuario_empleado ON alistamiento.usuario_id = usuario_empleado.id
							WHERE placa = '$array_exists[vehi]'
						) AS A WHERE cadena = documento 
						LIMIT 1
					";
					// echo "<pre>";print_r($sql);
					$consulta = $this->db->consulta($sql);

					$descripcion = '';
					if($consulta->num_rows > 0){
						$descripcion = "\n<br>Se elimina porque ya existe: $descripcion ".$documentId;
						$array_exists['descripcion'] = $descripcion;
						$array_exists['empresa'] = $empresa['nombre'];
						$backup = $this->archivoBackup($array_exists, '_existentes');
						echo "\n<pre>";print_r($array_exists);
						if($backup) $firestore->deleteDocument('messages', $documentId);
					}
				}
			}

			$this->repeticiones = $this->repeticiones + 1;
			$count = count($documentos ?? []);
			if($count > 0 && $this->repeticiones <= 10)
				$this->obtenerevisiones($firestore);

        } catch (Exception $e) {
            echo "Error al obtener revisiones: " . print_r($e->getMessage(), true);
        }
    }

    private function guardarevisiones($array_data, $firestore){
		error_reporting(-1);
		error_reporting(E_ALL);
		ini_set('error_reporting', E_ALL);
        try {
			// echo "<pre>";print_r($array_data); // die;
			$array_eliminaciones = [];
			foreach ($array_data as $key1 => $values) {
				foreach ($values as $key2 => $data) {
					foreach ($data as $key => $value0) {$placa = $value0['placa'];}
					$nro_revision = "
						SELECT
							CASE WHEN max(nro_revision) IS NULL THEN 1 ELSE max(nro_revision) + 1 END AS nro_revision
						FROM alistamiento
						WHERE tipo = '".$this->id_fuente."' AND id_activo IN (
							SELECT id_activo FROM activo 
							WHERE id_version_pesv IN (
								SELECT id_version_pesv FROM activo WHERE upper(placa) = ($placa)
							)
						)
					";
					$max_rev = $this->db->fetch_array($this->db->consulta($nro_revision));

					$inserciones = 0;
					foreach ($data as $key => $value) {
						$name = strtoupper($value['vehi']).'-'.$value['id_empleado'];
						$dataVehi = $firestore->queryfields('Vehiculos', $name);
						$id_variable_control = isset($dataVehi->fields->id_variable_control->integerValue)?$dataVehi->fields->id_variable_control->integerValue:$dataVehi->fields->id_variable_control->stringValue;

						$insert = "
							INSERT INTO alistamiento(
								fecha_reporte
								,novedad
								,Kilometraje
								,combustible
								,instruccion_recibida
								,usuario_id
								,fecha_creacion
								,activate
								,id_activo
								,codigo
								,placa
								,id_pregunta
								,nro_revision
								,key_firebase
								,tipo
								,id_modo_deteccion
								,id_variable_control
								,valor_variable
							) VALUES (
								'$value[fecha_reporte]'
								, '$value[novedad]'
								, $value[kilometraje]
								, $value[combustible]
								, ".(isset($value['observacion'])?$value['observacion']:'NULL')."
								, $value[usuario_id]
								, '$value[fecha_creacion]'
								, $value[activate]
								, $value[id_activo]
								, $value[codigo]
								, $value[placa]
								, ".(isset($value['id_pregunta'])?$value['id_pregunta']:'NULL')."
								, $max_rev[nro_revision]
								, '$value[key_firebase]'
								, '".$this->id_fuente."'
								,(SELECT id_modo_deteccion FROM modo_deteccion WHERE cod_system = '".$this->id_fuente."')
								, $id_variable_control
								, $value[kilometraje]
							)
						";
						// echo"<pre>";echo $insert."</pre><br>\n";
						$insercion = $this->db->consulta($insert);
						if(!isset($insercion)){
							throw new Exception("Error al crear registro ".$insert. "key_firestore = $value[key]");
						}else{
							if(!empty($value['foto'])){
								$insert_soporte = "
									INSERT INTO soporte_alistamiento(
										id_alistamiento
										,nombre
										,usuario_id
										,fecha_creacion
										,activate
										,id_pregunta
									) VALUES (
										(SELECT MAX(id_alistamiento) FROM alistamiento WHERE key_firebase = '".$value['key_firebase']."')
										, '".$value['foto']."'
										, $value[usuario_id]
										, '$value[fecha_creacion]'
										, $value[activate]
										, ".(isset($value['id_pregunta'])?$value['id_pregunta']:'NULL')."
									)
								";
								// echo"<pre>";echo $insert_soporte."</pre><br>\n";
								$insercion = $this->db->consulta($insert_soporte);
								if(!isset($insercion)){
									throw new Exception("Error al crear registro soporte alistamiento ".$insert_soporte. "key_firestore = $value[key]");
								}
							}

							$value['nro_revision'] = $max_rev;
							$value['descripcion']  = isset($descripcion)?$descripcion:'';
							$value['novedad'] = utf8_decode($value['novedad']);

							// Consultar id_activo a partir de la placa o codigo
							$consulta = $this->db->consulta($value['id_activo']);
							$id_activo = $this->db->fetch_array($consulta)['id_activo'];

							if (in_array($this->id_fuente, $this->params['fuente_actualizacion_varcontrol_activa'])) {
								// Actualizar ultimo kilometraje del vehiculo
								$update = "UPDATE valor_variable_activo SET activate = 0 WHERE id_variable_control = ".$id_variable_control." AND id_activo = $id_activo";
								// echo"<pre>";echo $update."</pre><br>\n";
								$actualizar = $this->db->consulta($update);
								if(!isset($actualizar)){
									throw new Exception("Error al actualizar ultimo kilometraje ".$value['key']. " $value[id_activo]]");
								}

								$insert_variable = "
									INSERT INTO valor_variable_activo(
										valor_variable
										,usuario_id
										,fecha_creacion
										,activate
										,id_activo
										,id_variable_control
										,fecha_lectura
										,fuente_actualizacion
									) VALUES (
									  $value[kilometraje] -- valor_variable - IN decimal(20,2)
									  ,$value[usuario_id] -- usuario_id - IN int(11)
									  ,'".date('Y-m-d H:i:s')."' -- fecha_creacion - IN timestamp
									  ,$value[activate] -- activate - IN tinyint(1)
									  ,$id_activo -- id_activo - IN int(11)
									  ,'".$id_variable_control."' -- id_variable_control - IN int(11)
									  ,'$value[fecha_reporte]' -- fecha_lectura - IN timestamp
									  ,'".$this->id_fuente."'  -- fuente_actualizacion - IN varchar(6)
									)
								";
								echo"<pre>";echo $insert_variable."</pre><br>\n";
								$insercion = $this->db->consulta($insert_variable);
								if(!isset($insercion)){
									throw new Exception("Error al crear registro actualización variable control ".$insert_variable. "key_firestore = $value[key]");
								}
							}

							$backup = $this->archivoBackup($value);
							$inserciones++;
						}
					}

					if($inserciones == count($data)){
						$array_eliminaciones[] = $value['key'];
					}

					$this->crearCorreos($values, $max_rev['nro_revision'], $id_variable_control, (isset($value['observacion'])?$value['observacion']:'NULL'));
				}
			}

			foreach($array_eliminaciones AS $ids){
				echo "<br/>\nDespues de guardado se elimina: ".$ids." ";
				$firestore->deleteDocument('messages', $ids);
			}
        } catch (Exception $e) {
           echo "Error al guardar revisiones: " . print_r($e->getMessage(), true);
        }
    }

    private function archivoBackup($array_data, $condicion = ''){
        try {
            date_default_timezone_set('America/Bogota');
            $nombre_archivo = realpath(dirname(__FILE__)).'/../web/backups/'.date('Y-m-d H_i_s').'_Revisiones_cron_'.$array_data['empresa'].$condicion.'.txt';

            $contenido = date('Y-m-d H:i:s')."\r\n".json_encode($array_data)."\r\n\r\n"; 
            fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
               // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
               // El apuntador de archivo se encuentra al final del archivo, asi que 
               // alli es donde ira $contenido cuando llamemos fwrite(). 
               if (!$gestor = fopen($nombre_archivo, 'a+')) { 
                    echo "Eror. No se puede abrir el archivo ($nombre_archivo)";
                    return false;
               } 

               // Escribir $contenido a nuestro archivo abierto. 
               if (fwrite($gestor, $contenido) === FALSE) { 
                   echo "Error. No se puede escribir al archivo ($nombre_archivo)";
                   return false;
               } 
                
               // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
               fclose($gestor);
               return true;
            } else {
                echo "Error. No se puede escribir sobre el archivo $nombre_archivo";
            }
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
    }

	private function actualizar_kilometraje($firestore){
		try {
			$cond = 'AND 1=2';
			$this->lista_vehiculos = array_unique($this->lista_vehiculos);
			$lista_vehiculos = implode(',', $this->lista_vehiculos);
			if(isset($lista_vehiculos) && !empty($lista_vehiculos)){
				$cond = "AND alis.codigo IN ($lista_vehiculos)";
			}

			$vehiculos = "
				SELECT DISTINCT 
					UPPER(alis.codigo), 
					CONCAT(UPPER(alis.codigo),'-',emp_act.id_empleado) AS nombre, 
					km.kilometraje
				FROM alistamiento AS alis
				INNER JOIN empleado_activo AS emp_act ON alis.id_activo = emp_act.id_activo
				INNER JOIN (
					SELECT data.placa, valor_variable AS kilometraje FROM alistamiento
					INNER JOIN (
						SELECT placa, max(id_alistamiento) AS id FROM alistamiento GROUP BY 1
					) AS data ON alistamiento.placa = data.placa AND alistamiento.id_alistamiento = data.id
				) AS km ON km.placa = alis.placa
				WHERE alis.activate = 1 AND emp_act.activate = 1 $cond
				ORDER BY 1
			";
			echo"<pre>".$vehiculos;//die;
			$consulta = $this->db->consulta($vehiculos);
			$ind = 1;
			while($resultados = $this->db->fetch_array($consulta)){
				echo"<pre>$ind. ".$resultados['nombre'].' = '.number_format($resultados['kilometraje'])."<br>\n";
				// // Se obtiene datos de vehiculo
				$campos = $firestore->queryfields('Vehiculos', $resultados['nombre']);
				$array_data = [];
				
				// Si existe el vehiculo con la asignacion XXX000-id_empleado. porque inicialmente solo era XXX000
				if(isset($campos->fields) && count($campos->fields) > 0){
					foreach ($campos->fields as $id => $data) {
						if(isset($data->stringValue))
							$valor = $data->stringValue;
						else 
							$valor = $data->integerValue;

						$array_data[$id] = $valor;
					}

					// print_r($array_data);
					// Se campos edita vehiculos
					$document = new FireStoreDocument();
					foreach ($array_data as $key => $value) {
						if($key == 'kilometraje'){
							$document->setString($key, $resultados['kilometraje']);
						}else{
							if($key == 'id')
								$document->setInteger($key, $value);
							else
								$document->setString($key, $value);
						}
					}
					
					$firestore->updateDocument('Vehiculos', $resultados['nombre'], $document, true);
				}else{
					print_r($array_data);
				}
				$ind++;
			}
        } catch (Exception $e) {
            echo "Error al actualizar kilometrajes en los vehiculos: " . print_r($e->getMessage(), true);
        }
	}

	function crearCorreos($data_novedad, $numrev, $id_variable_control, $observacion){
        try {
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos.\n";
			$identificacion = 14;
			// echo 'numrev '.$numrev;
			// echo "<pre>data_novedad = ";print_r($data_novedad); // die;

			$array_data = [];
			foreach($data_novedad AS $data){
				$array_data['id_empleado'] = $data[0]['id_empleado'];
				$array_data['empresa'] = $data[0]['empresa'];
				$array_data['fecha_reporte'] = $data[0]['fecha_reporte'];
				$array_data['codigo_activo'] = $this->db->fetch_array($this->db->consulta($data[0]['codigo']))['codigo'];
				$array_data['placa'] = $this->db->fetch_array($this->db->consulta($data[0]['placa']))['placa'];	
			}

			$query = "
				SELECT
					alerta.nombre_alerta, alerta.tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.identificacion = ".$identificacion."

				UNION

				SELECT
					(
						select nombre_alerta FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS nombre_alerta,
					(
						select tiempo_referencia FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					(
						select id_empresa FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS id_empresa,
					(
						select emp.nombre FROM alerta 
						INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
						WHERE alerta.activate = 1 AND alerta.identificacion = $identificacion
					) AS empresa
				FROM empleado 
				WHERE empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> '' AND empleado.id_empleado=".$array_data['id_empleado']."
			"; 
			 // exit("<pre>".$query);

			$result = $this->db->consulta($query);
			$array_correos_empresa = [];
			foreach($result as $value) {
				$array_correos_empresa['nombre_alerta'] = $value['nombre_alerta'];
				$array_correos_empresa['tiempo_referencia'] = $value['tiempo_referencia'];
				$array_correos_empresa['empresa'] = $value['empresa'];
				$array_correos_empresa['destinatarios'][$value['correo_electronico']] = $value['nombre_destinatario'];
			}

			// echo "<pre>array_correos_empresa = ";print_r($array_correos_empresa);die;

			if(empty($array_correos_empresa)){
				exit('Cron no configurado');
			}

			$empleado = $this->db->fetch_array($this->db->consulta("SELECT CONCAT(TRIM(nombre),' ', TRIM(apellido)) AS empleado FROM empleado WHERE id_empleado = ".$array_data['id_empleado']));

			// echo "<pre>";print_r($array_data);die;

			$mensaje = '<h2>'.date('Y-m-d').' LISTA NOVEDADES REPORTADAS EN LA REVISIÓN PREOPERACIONAL #'.$numrev.'</h2>
						<p>Buenos días estimado usuario <b><em>'.strtoupper($empleado['empleado']).'</em></b> de la empresa <b><em>'.strtoupper($array_data['empresa']).'</em></b>. A continuación se relacionan las novedades registradas en su revisión preoperacional.</b></p>
						<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>NRO REVISIÓN</th>
							<th>FECHA REVISIÓN</th>
							<th>CÓDIGO ACTIVO</th>
							<th>PLACA</th>
							<th>NOVEDAD</th>
							<th>OBSERVACIÓN</th>
							<th>VARIABLE CONTROL</th>
							<th>VALOR VARIABLE CONTROL</th>
							<th>COMBUSTIBLE (GAL)</th>
						  </tr>';
			$data = 'N';
			foreach ($data_novedad as $key => $value) {
				$data = 'S';
				foreach($value AS $value1){
					$mensaje.= '<tr>
									<td align="center">'.$numrev.'</td>
									<td align="center">'.$array_data['fecha_reporte'].'</td>
									<td align="center">'.$array_data['codigo_activo'].'</td>
									<td align="center">'.$array_data['placa'].'</td>
									<td align="center">'.$value1['novedad'].'</td>
									<td align="center">'.$observacion.'</td>
									<td align="center">'.$this->db->fetch_array($this->db->consulta("SELECT nombre FROM variable_control WHERE id_variable_control = ".$id_variable_control))['nombre'].'</td>
									<td align="center">'.number_format($value1['kilometraje']).'</td>
									<td align="center">'.$value1['combustible'].'</td>
								</tr>';
				}
			}
			$mensaje.= "</table></center>";

			$mensaje.='<em><br/><hr/>';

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

			// exit($mensaje);
			if($data == 'S'){
				$this->sendMail($mensaje, $array_correos_empresa);
			}else{
				echo "No se envia correo por no existir revisiones preoperacionales";
			}

			echo "<br>____________________________________________________________________________________________________________________</br>";

		  	echo "\Fin cron envio correos.\n";
		}catch (Exception $e) {
			echo "\n Error Consulta informacion\n" . $e->errorMessage() . "\n";
		}
	}

    public function sendMail($miMensaje = null, $array_configuracion){		
    	try{
			echo "<pre>";print_r($array_configuracion);// die;
			// echo "<pre>";print_r($this->params);die;

			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->params['correo_envio_cron']['Servidor'], $this->params['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->params['correo_envio_cron']['Usuario'])
			->setPassword($this->params['correo_envio_cron']['Password']);

			// $array_configuracion['destinatarios']['jjsolano@sigmansas.co'] = 'John Jairo Solano';
			// echo "<pre>";print_r($array_configuracion['destinatarios']);die;

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".utf8_encode($array_configuracion['nombre_alerta']))// Asunto del mensaje
			->setFrom(array($this->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "<br/>correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new principal();
$salida->fn_consulta_info();