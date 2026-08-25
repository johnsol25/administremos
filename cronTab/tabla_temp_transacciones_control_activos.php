<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jjsolano, arodriguez
* @date 2021-09-06
* @descripcion: consulta para guardar transacciones realizadas los activos de la empresa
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
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$conexion = include(realpath(dirname(__FILE__)).'/../config/db.php');
		$data = explode(";",$conexion['dsn']);
		$this->nombreBD = str_replace('dbname=', '', $data[1]);
    }

	/*
    Descripcion: metodo para consultar las transacciones realizadas a los activos en el modulo control de activos 
    Editor: jjsolano
    Fecha: 2021-09-06
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			// echo date('Y-m-d H:i:s')."\nInicio cron plan mantenimiento no generado.\n";

			$sqlsel = "
				SELECT * FROM information_schema.tables WHERE TABLE_SCHEMA = '".$this->nombreBD."' AND TABLE_NAME = 'temp_transacciones_control_activos';
			";
			$data_tablas = $this->db->consulta($sqlsel);
			// echo "<pre>";print_r($data_tablas);			

			$campos_descartados = array('marca_remanofactura','calidad_repuesto_inicial','id_estructura_activo','id_detalle_transaccion');
			if(!$this->db->num_rows($data_tablas)){
				// echo "<pre>data = ";print_r($data['num_rows']));
				$drop_tabla_db = "
					DROP TABLE IF EXISTS temp_transacciones_control_activos;
				";
				$this->db->consulta($drop_tabla_db);

				$cadena_campos = '`id_tabla` int(11) NOT NULL AUTO_INCREMENT,';
				foreach(json_decode($_POST['array_data'])[0] AS $campo => $data){
					if(!in_array($campo, $campos_descartados)){
						$cadena_campos.= '`'.$this->quitar_tildes($campo).'` varchar(1000),';
					}
				}

				$cadena_campos.= '`id_criterio_calculo` varchar(1000),';

				$create_tabla_db = "CREATE TABLE temp_transacciones_control_activos (".$cadena_campos." PRIMARY KEY (`id_tabla`));";
				// echo "<pre>";print_r($create_tabla_db);
				$this->db->consulta($create_tabla_db);
			}else{
				// Se borrar información del activo seleccionado
				foreach(json_decode($_POST['array_data']) AS $campo => $data){
					$id_activo = $data->id_activo;
				}

				$delete_rows_tabla = "DELETE FROM temp_transacciones_control_activos WHERE id_activo = $id_activo AND id_criterio_calculo = ". $_POST['id_criterio_calculo'];
				$this->db->consulta($delete_rows_tabla);
			}

			foreach(json_decode($_POST['array_data']) AS $campo => $data){
				$cadena_campos = '';
				$cadena_datos = '';
				foreach($data AS $campo1 => $data1){
					if(!in_array($campo1, $campos_descartados)){
						$cadena_campos.= '`'.$this->quitar_tildes($campo1).'`,';
						$cadena_datos.= "'".utf8_decode($data1?$data1:'')."'".',';
					}
				}
				$cadena_campos.= '`id_criterio_calculo`';
				$cadena_datos.= "'".$_POST['id_criterio_calculo']."'";
			
				$insert_tabla_db = "INSERT INTO temp_transacciones_control_activos(".TRIM($cadena_campos,',').") VALUES (".TRIM($cadena_datos,',').");";
				// echo "\n<br/>".$insert_tabla_db;
				$this->db->consulta($insert_tabla_db);
			}

		  	// echo "\Fin cron plan mantenimiento no generado.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion programa no generado\n" . $e->errorMessage() . "\n";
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