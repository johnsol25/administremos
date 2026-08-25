<?php
use PHPFireStore\FireStoreApiClient;
use PHPFireStore\FireStoreDocument;
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar plan de mantenimiento para los empleados de la empresa
*/
class principal {
    protected $conexion;
    protected $db;
    protected $correo;
    public    $repeticiones;

    function __construct() {
		

error_reporting(-1);
error_reporting(E_ALL);
ini_set('error_reporting', E_ALL);

    	date_default_timezone_set('America/Bogota');
		chdir(__DIR__);
		include("conexionDB.php");
		include ('firestore.php');
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$this->repeticiones = 0;
    }

	/*
    Descripcion: metodo para consulta actualización revisiones en administremos
    Editor: jsolano
    Fecha: 2019-01-24
	*/
    public function fn_consulta_info() {set_time_limit(600);
        try {
			echo date('Y-m-d H:i:s')."\nInicio cron actualización revisiones en administremos\n";
			
        	mysqli_query($this->conexion, "START TRANSACTION");
			// https://engineering.flosports.tv/google-cloud-firestore-document-crud-with-php-1df1c084e45b
			$firestore = new FireStoreApiClient(
			 'sigmansas-7109c', 'AIzaSyCLcjOHlacHUB9Ny8748N9rcFx3xBGeNzA'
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
				'observacion'				// Observación generada en novedad reportada fuera de formulario
			];

			foreach ($documentos as $key => $documentId) {
				// $data = $firestore->getDocument($collectionName, $documentId); // No se use porque devuelve variable privada
				$campos = $firestore->queryfields($collectionName, $documentId);
				$array_exists = [];$id_revision = '';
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
				$consulta = $this->db->consulta($sql);

				$select = "
					SELECT empresa.nombre FROM activo 
					INNER JOIN version_pesv ON version_pesv.id_version_pesv = activo.id_version_pesv
					INNER JOIN empresa ON empresa.id_empresa = version_pesv.id_empresa
					WHERE upper(placa) = upper('$array_exists[vehi]') LIMIT 1
				";
				$empresa = $this->db->fetch_array($this->db->consulta($select));

				if($consulta->num_rows == 0){
					$resultados = $this->db->fetch_array($consulta);

					// Guardar novedades generadas desde la lista de items a revisar
					$novedades = explode("<|>", $array_exists['novedadaRevision']);// print_r($novedades);	
					
					foreach($novedades as $nov){
						if($nov!=''){
							$array_data[$array_exists['fecha']][$array_exists['vehi']][] = [
								'key' => $documentId,
								'fecha_reporte' => $array_exists['fecha'],
								'novedad' => utf8_decode($nov),
								'kilometraje' => $array_exists['kilometraje'],
								'combustible' => $array_exists['combustible'],
								'usuario_id' => "(SELECT id FROM usuario_empleado WHERE id_empleado = $array_exists[id])",
								'fecha_creacion' => date('Y-m-d H:i:s'),
								'activate' => 1,
								'id_activo' => "(SELECT id_activo FROM activo WHERE placa = '$array_exists[vehi]' LIMIT 1)",
								'codigo' => "(SELECT codigo FROM activo WHERE placa = '$array_exists[vehi]' LIMIT 1)",
								'placa' => $array_exists['vehi'],
								'id_pregunta' => "(
									SELECT id_opcion from opcion 
									WHERE trim(nombre) = trim('$nov') OR CAST(CONVERT(nombre USING utf8) AS binary) = '$nov'
									LIMIT 1
								)",
								'key_firebase' => $array_exists['key_firestore'],
								'empresa' => $empresa['nombre'],
								'fuente' => 'Novedad generada desde el formulario lista de items en bd administremos',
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
							'fecha_creacion' => date('Y-m-d H:i:s'),
							'activate' => 1,
							'id_activo' => "(SELECT id_activo FROM activo WHERE placa = '$array_exists[vehi]' LIMIT 1)",
							'codigo' => "(SELECT codigo FROM activo WHERE placa = '$array_exists[vehi]' LIMIT 1)",
							'placa' => $array_exists['vehi'],
							'key_firebase' => $array_exists['key_firestore'],
							'empresa' => $empresa['nombre'],
							'fuente' => 'Novedad generada desde el formulario agregar novedad en bd administremos',
						];
					}
				}
			}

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
				$consulta = $this->db->consulta($sql);

				$select = "
					SELECT empresa.nombre FROM activo 
					INNER JOIN version_pesv ON version_pesv.id_version_pesv = activo.id_version_pesv
					INNER JOIN empresa ON empresa.id_empresa = version_pesv.id_empresa
					WHERE upper(placa) = upper('$array_exists[vehi]') LIMIT 1
				";
				$empresa = $this->db->fetch_array($this->db->consulta($select));

				if($consulta->num_rows > 0){
					$descripcion = 'Se elimina porque ya existe: ';
					echo "<br>$descripcion".$documentId;
					$array_exists['descripcion'] = $descripcion;
					$array_exists['empresa'] = $empresa['nombre'];
					$backup = $this->archivoBackup($array_exists, '_existentes');
					echo "<pre>";print_r($array_exists);
					if($backup) $firestore->deleteDocument('messages', $documentId);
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
        try {
			// echo "<pre>";print_r($array_data);die;
			$array_eliminaciones = [];
			foreach ($array_data as $key1 => $values) {
				foreach ($values as $key2 => $data) {
					foreach ($data as $key => $value0) {$placa = $value0['placa'];}
					$nro_revision = "
						SELECT
							CASE WHEN max(nro_revision) IS NULL THEN 1 ELSE max(nro_revision) + 1 END AS nro_revision
						FROM alistamiento
						WHERE id_activo IN (
						  SELECT id_activo FROM activo 
						  WHERE id_version_pesv IN (SELECT id_version_pesv FROM activo WHERE upper(placa) = upper('$placa'))
						)
					";
					$max_rev = $this->db->fetch_array($this->db->consulta($nro_revision));

					$inserciones = 0;
					foreach ($data as $key => $value) {
						$insert = "
							INSERT INTO adminsig_final.alistamiento(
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
								, '$value[placa]'
								, ".(isset($value['id_pregunta'])?$value['id_pregunta']:'NULL')."
								, $max_rev[nro_revision]
								, '$value[key_firebase]'
							)
						";
						echo"<pre>";echo $insert."</pre><br>\n";
						$insercion = $this->db->consulta($insert);
						if(!isset($insercion)){
							throw new Exception("Error al crear registro ".$documentId. " $array_data[fuente]");
							echo "Error al crear registro ".$documentId. " $value[$key]";
						}else{
							$value['nro_revision'] = $max_rev;
							$value['descripcion']  = $descripcion;
							$value['novedad'] = utf8_decode($value['novedad']);
							$backup = $this->archivoBackup($value);
							$inserciones++;
						}
					}

					if($inserciones == count($data)){
						$array_eliminaciones[] = $value['key'];
					}
				}
			}

			foreach($array_eliminaciones AS $ids){
				$descripcion = 'Despues de guardado se elimina: ';
				echo "<br>$descripcion".$ids;				
				$firestore->deleteDocument('messages', $value['key']);
			}

        } catch (Exception $e) {
           echo "Error al guardar revisiones: " . print_r($e->getMessage(), true);
        }
    }

    private function archivoBackup($array_data, $condicion = ''){
        try {
            date_default_timezone_set('America/Bogota');
            $nombre_archivo = realpath(dirname(__FILE__)).'/../web/backups/'.date('Y-m-d').'_Revisiones_cron_'.$array_data['empresa'].$condicion.'.txt';

            $contenido = date('Y-m-d H:i:s')."\r\n".json_encode($array_data)."\r\n\r\n"; 
            fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
               // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
               // El apuntador de archivo se encuentra al final del archivo, asi que 
               // alli es donde ira $contenido cuando llamemos fwrite(). 
               if (!$gestor = fopen($nombre_archivo, 'a')) { 
                    Yii::error("No se puede abrir el archivo ($nombre_archivo)");
                    return false;
               } 

               // Escribir $contenido a nuestro archivo abierto. 
               if (fwrite($gestor, $contenido) === FALSE) { 
                   Yii::error("No se puede escribir al archivo ($nombre_archivo)");
                   return false;
               } 
                
               // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
               fclose($gestor);
			   chown($nombre_archivo, 1007);
               return true;
            } else {
                Yii::error("No se puede escribir sobre el archivo $nombre_archivo");
            }
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
    }

	private function actualizar_kilometraje($firestore){
		try {
			$vehiculos = "
				SELECT DISTINCT 
					UPPER(alis.placa), 
					CONCAT(UPPER(alis.placa),'-',emp_act.id_empleado) AS nombre, 
					km.kilometraje
				FROM alistamiento AS alis
				INNER JOIN empleado_activo AS emp_act ON alis.id_activo = emp_act.id_activo
				INNER JOIN (
					SELECT data.placa, kilometraje FROM alistamiento
					INNER JOIN (
						SELECT placa, max(id_alistamiento) AS id FROM alistamiento GROUP BY 1
					) AS data ON alistamiento.placa = data.placa  AND alistamiento.id_alistamiento = data.id
				) AS km ON km.placa = alis.placa
				WHERE alis.activate = 1 AND emp_act.activate = 1  -- AND alis.placa <> 'RZL611'
				ORDER BY 1
			";//echo"<pre>";die($vehiculos);
			$consulta = $this->db->consulta($vehiculos);
			$ind = 1;
			while($resultados = $this->db->fetch_array($consulta)){
				echo"<pre>$ind. ";echo $resultados['nombre'].' = '.number_format($resultados['kilometraje'])."<br>\n";
				// Se obtiene datos de vehiculo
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

					print_r($array_data);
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
}
$salida = new principal();
$salida->fn_consulta_info();