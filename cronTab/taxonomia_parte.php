<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jsolano, arodriguez
* @date 2018-05-26
* @descripcion: consulta lista tareas abiertas
*/
class principal {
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
		$this->correo = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta lista tareas abiertas
    Editor: jsolano, arodriguez
    Fecha: 2019-20-23
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d H:i:s')."\nInicio cron taxonomía parte.\n";

			// Si existe archivo se debe eliminar para que no acumule información dde otro proceso anterior
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/taxonomiapartes';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_TAXONOMIA_PARTE.txt';
			if (file_exists($nombre_archivo)) {
				unlink($nombre_archivo);
			}

			$this->consultar();

		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion taxonomía parte\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	* Consultar plan de manto no generado para los activo
	* Recibe las fechas en las cuales se realiza consulta
	**/
	private function consultar(){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
        try {
			//Se consulta datos parte
			$sql = "
				SELECT parte.id_parte, parte.id_estructura_arbol FROM parte
inner join estructura_arbol ON estructura_arbol.id_estructura_arbol = parte.id_estructura_arbol and estructura_arbol.taxonomia is null
				WHERE parte.activate = 1
-- and parte.id_parte between 16789 and 16789
			"; // echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			$i=0;$datosTarea = [];
			foreach ($consulta as $key => $data) {
				// echo "<pre>$key";print_r($data);
				$datosTarea[$i] = [
					'id_parte' => $data['id_parte'],
					'id_estructura_arbol' => $data['id_estructura_arbol'],
				];

				if(!empty($data['id_estructura_arbol'])){
					if(!$array_taxonomia[$data['id_estructura_arbol']]){
						$j=1;$array_taxo_temp = [];
						foreach($this->taxonomiaNodo($data['id_estructura_arbol']) AS $taxo){
							$datosTarea[$i]['taxonomia '.$j] = $taxo;
							$array_taxo_temp[]['taxonomia '.$j] = $taxo;
							$j++;
						}

						$array_taxonomia[$data['id_estructura_arbol']] = $array_taxo_temp;
						$datosTarea[$i]['niveles_taxonomia'] = $j;
					}else{
						$j=1;
						foreach($array_taxonomia[$data['id_estructura_arbol']] AS $taxo){
							$datosTarea[$i]['taxonomia '.$j] = $taxo['taxonomia '.$j];
							$j++;
						}
						$datosTarea[$i]['niveles_taxonomia'] = $j;
					}
				}else{
					$datosTarea[$i]['taxonomia 1'] = null;
					$datosTarea[$i]['niveles_taxonomia'] = 0;
				}

				$i++;
			}
			// echo "<pre>";print_r($datosTarea);die;
			$this->archivoBackup($datosTarea);
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
	}

	/**
	* Se consulta taxonomia del nodo encontrado en la consulta de transacciones.
	**/
	public function taxonomiaNodo($id_estructura_arbol = null){
        $select = "
            SELECT 
				est_arb.id_estructura_arbol,
				est_arb.nombre,
				est_arb.estructura_arbol_padre_id,
				est_arb.id_estructura_activo
            FROM estructura_arbol AS est_arb
            WHERE est_arb.activate = 1
            ORDER BY est_arb.estructura_arbol_padre_id, est_arb.id_estructura_arbol
        "; // exit("<pre>".$select);
		$consulta = $this->db->consulta($select);
		$result = [];
		foreach ($consulta as $key => $data) {
			$result[] = $data;
		}

		$this->id_padre_anterior = null;
		$this->no_padre_anterior = null;
		$this->cambio = 0;
		$this->lista_nodos_taxonomia = [];

		$this->buscarPadres($result, $id_estructura_arbol);

		// echo "<pre>";print_r(array_reverse($this->lista_nodos_taxonomia));die;
		return array_reverse($this->lista_nodos_taxonomia);
    }

	/**
	* Buscar padre de un nodo dado (id_estructura_arbol)
	**/
	public $id_padre_anterior;
	public $no_padre_anterior;
	private $cambio = 0;
	private $lista_nodos_taxonomia;
	private function buscarPadres($array, $id_estructura_arbol){
		// echo "---------->".$id_estructura_arbol."<----------------------<br>\n";
		foreach($array AS $data){
			if($data['id_estructura_arbol'] == $id_estructura_arbol){				
				if($data['id_estructura_activo'] == 0 || $this->cambio == 1){
					$this->cambio = 1;
					if($this->id_padre_anterior){
						$id_nodo = $this->id_padre_anterior;
						$no_nodo = $this->no_padre_anterior;
						
						$this->id_padre_anterior = null;
						$this->no_padre_anterior = null;
					}else{
						$id_nodo = $data['estructura_arbol_padre_id'];
						$no_nodo = $data['nombre'];
						
						$this->lista_nodos_taxonomia[$data['id_estructura_arbol']] = $data['nombre'];
					}
				
					$this->buscarPadres($array, $id_nodo);
				}else{
					$this->id_padre_anterior = $data['estructura_arbol_padre_id'];
					$this->no_padre_anterior = $data['nombre'];
					$this->lista_nodos_taxonomia[$data['id_estructura_arbol']] = $data['nombre'];
					
					$this->buscarPadres($array, $data['id_estructura_activo']);
				}
			}
		}
	}

	/**
	* Crear archivo con informacion consultada
	**/
    private function archivoBackup($array_data){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
        try {
			// echo "<pre>datosTarea";print_r($array_data);die;
            date_default_timezone_set('America/Bogota');
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/taxonomiapartes';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_TAXONOMIA_PARTE.txt';
			// Crear carpeta sino existe
			if (!file_exists($carpeta)) {
				mkdir($carpeta, 0777, true);
			}

			$titulos = (
				strtoupper(utf8_decode('id parte'))
			);
			$nro_niveles_taxonomia = [];
			foreach($array_data AS $data){
				$taxonomias = [];
				for($n = 1; $n <= $data['niveles_taxonomia']; $n++){
					$taxonomias[] = strtoupper(trim($data['taxonomia '.$n]));
				}
				$nro_niveles_taxonomia[] = $data['niveles_taxonomia'];
				
				$datos.= "\n".(
					strtoupper(trim(($data['id_parte']))).'|'.
					implode('|', $taxonomias)
				);

				$update = "UPDATE estructura_arbol SET taxonomia = '".TRIM(implode('| ', $taxonomias), '| ')."' WHERE id_estructura_arbol = ".$data['id_estructura_arbol'];
				$this->db->consulta($update);
			}
			// Agregar mayor cantidad de titulos niveles de taxonomia.
			for($n = 1; $n < max($nro_niveles_taxonomia); $n++){
				$titulos.= '|'.strtoupper(utf8_decode('taxonomía '.$n));
			}
			$titulos = trim($titulos, '|');

			$contenido = $titulos.$datos;

			fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
                // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
                // El apuntador de archivo se encuentra al final del archivo, asi que 
                // alli es donde ira $contenido cuando llamemos fwrite(). 
                if (!$gestor = fopen($nombre_archivo, 'a')) { 
                    echo "No se puede abrir el archivo ($nombre_archivo)";
                    return false;
                } 
			    
                // Escribir $contenido a nuestro archivo abierto. 
                if (fwrite($gestor, $contenido) === FALSE) { 
                    echo "No se puede escribir al archivo ($nombre_archivo)";
                    return false;
                } 
                
                // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
                fclose($gestor);
				
				// Comprimir archivo para adjuntar al correor
				$nombre_archivo_zip = $carpeta.'/'.date('Y-m-d').'_TAXONOMIA_PARTE.zip';
				$zip = new ZipArchive();
				$zip->open($nombre_archivo_zip, ZipArchive::CREATE);
				$zip->addFile($nombre_archivo, date('Y-m-d').'_TAXONOMIA_PARTE.txt');
				$zip->close();
				
                return true;
            } else {
                echo "No se puede escribir sobre el archivo $nombre_archivo";
            }
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
    }
}
$salida = new principal();
$salida->fn_consulta_info();