<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jsolano, arodriguez
* @date 2020-10-05
* @descripcion: consulta presupuesto con base en plan no generado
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
    Descripcion: metodo para consulta presupuesto programa no generado
    Editor: jsolano, arodriguez
    Fecha: 2020-10-05
	*/
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d H:i:s')."\nInicio cron presupuesto programa no generado.\n";
			$fecha_inicio = '2020-06-01';
			$fecha_final = '2029-06-30';

			//Se consulta los destinatarios por empresa
			$sql = "
				SELECT
					alerta.nombre_alerta, alerta.tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.id_alerta = 10 -- AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 369 AND activate = 1)
-- AND empleado.correo_electronico = 'jjsolano@sigmansas.co'
			"; // echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			$array_correos_empresa = [];
			while($resultados = $this->db->fetch_array($consulta)){ 
				$array_correos_empresa[$resultados['id_empresa']]['nombre_alerta'] = $resultados['nombre_alerta'];
				$array_correos_empresa[$resultados['id_empresa']]['tiempo_referencia'] = $resultados['tiempo_referencia'];
				$array_correos_empresa[$resultados['id_empresa']]['empresa'] = $resultados['empresa'];
				$array_correos_empresa[$resultados['id_empresa']]['destinatarios'][$resultados['correo_electronico']] = $resultados['nombre_destinatario'];
			}
			if(empty($array_correos_empresa)){
				exit('Cron no configurado');
			}

			// Si existe archivo se debe eliminar para que no acumule información dde otro proceso anterior
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/presupuesto';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_PRESUPUESTO_PROGRAMA_NO_GENERADO.txt';
			if (file_exists($nombre_archivo)) {
				unlink($nombre_archivo);
			}

			//Recorrer empresas para enviar correos alerta
			foreach ($array_correos_empresa as $id_empresa => $value) {
				// echo "<pre>";echo$id_empresa;print_r($value);die;
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";

				$fechas = explode('/',$value['tiempo_referencia']);
				$fecha_inicio = $fechas[0];
				$fecha_final = $fechas[1];
				$this->consultarNube($fecha_inicio, $fecha_final);

				$mensaje = '<h2>PRESUPUESTO CON LA PROGRAMA NO GENERADO</h2>';
				$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona un archivo con el presupuesto con base en programa no generado entre las fechas '.$fecha_inicio.' a '.$fecha_final.' para sus activos.</p>';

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
				// echo $mensaje;die;
				if(!file_exists($nombre_archivo)) {
					echo "<b style='color:red'>No se envia correo porque no existe información en la lista de tareas nube</b>";
				}else{
					$this->sendMail($mensaje, $value);
				}
				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron presupuesto programa no generado.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion presupuesto programa no generado\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	* Consultar plan de manto no generado para los activo
	* Recibe las fechas en las cuales se realiza consulta
	**/
	private function consultarNube($fecha_inicio, $fecha_final){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
        try {
			//Se consulta datos activos
			$sql = "
				SELECT * FROM presupuesto_programa_no_generado -- WHERE fecha_inicio between '$fecha_inicio' AND '$fecha_final'
			"; // echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			$i=0;$datosTarea = [];
			foreach ($consulta as $key => $data) {
				// echo "<pre>$key";print_r($data);die;
				$datosTarea[$i] = [
					'codigo_activo' => $data['codigo_activo'],
					'clase_activo' => $data['clase_activo'],
					'referencia_inteligente' => $data['referencia_inteligente'],
					'extension' => $data['extension'],
					'nombre_extension' => $data['nombre_extension'],
					'unidad_medida_para_compra' => $data['unidad_medida_para_compra'],
					'cantidad_parte_trae_activo_mayor' => $data['cantidad_parte_trae_activo_mayor'],
					'cantidad_vehiculo_refill' => $data['cantidad_vehiculo_refill'],
					'cantidad_caracterizada' => $data['cantidad_caracterizada'],
					'cantidad_planeada' => $data['cantidad_planeada'],
					'grupo_inventario' => $data['grupo_inventario'],
					'subgrupo_inventario' => $data['subgrupo_inventario'],
					'tipo_mantenimiento' => $data['tipo_mantenimiento'],
					'agrupacion_para_kit' => $data['agrupacion_para_kit'],
					'variable_control_duracion_confiabilidad' => $data['variable_control_duracion_confiabilidad'],
					'duracion_esperada_parte(confiabilidad)' => $data['duracion_esperada_parte(confiabilidad)'],
					'fecha_ultimo_costo_unitario_con_iva' => $data['fecha_ultimo_costo_unitario_con_iva'],
					'ultimo_costo_unitario_con_iva' => $data['ultimo_costo_unitario_con_iva'],
					'ultima_fecha_ejecucion_tarea' => $data['ultima_fecha_ejecucion_tarea'],
					'valor_variable_control_ultimo_cambio' => $data['valor_variable_control_ultimo_cambio'],
					'id_tarea_generada' => $data['id_tarea_generada'],
					'estado_tarea' => $data['estado_tarea'],
					'frecuencia_tarea' => $data['frecuencia_tarea'],
					'agrupacion_tarea' => $data['agrupacion_tarea'],
					'tipo_politica' => $data['tipo_politica'],
					'politica' => $data['politica'],
					'valor_variable_generacion_programa_mtto' => $data['valor_variable_generacion_programa_mtto'],
					'prioridad_tarea' => $data['prioridad_tarea'],
					'subproceso' => $data['subproceso'],
					'zona_maquina' => $data['zona_maquina'],
					'fecha_generacion_programa_mtto' => $data['fecha_generacion_programa_mtto'],
					'ano_generacion_programa_mtto' => $data['ano_generacion_programa_mtto'],
					'mes_generacion_programa_mtto' => $data['mes_generacion_programa_mtto'],
					'semana_generacion_programa_mtto' => $data['semana_generacion_programa_mtto'],
					'dia_generacion_programa_mtto' => $data['dia_generacion_programa_mtto'],
					'fecha_inicio' => $data['fecha_inicio'],
					'ano_inicio' => $data['ano_inicio'],
					'mes_inicio' => $data['mes_inicio'],
					'semana_inicio' => $data['semana_inicio'],
					'dia_inicio' => $data['dia_inicio'],
					'nombre_dia_inicio' => $data['nombre_dia_inicio'],
					'fecha_requerida' => $data['fecha_requerida'],
					'ano_requerida' => $data['ano_requerida'],
					'mes_requerida' => $data['mes_requerida'],
					'semana_requerida' => $data['semana_requerida'],
					'dia_requerida' => $data['dia_requerida'],
					'equipo_padre' => $data['equipo_padre'],
					// 'taxonomia_encadenada' => $data['taxonomia_encadenada'],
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
// echo "<pre>datosTarea => ";print_r($datosTarea);die;
			$this->archivoBackup($datosTarea);
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
	}

    /**
    * Se obtiene el nombre de un día de la semana dado
    **/
	public function nombreDia($dia){
		//lo devuelve en numero 0 domingo, 1 lunes,....
		switch ($dia){
			case 0: return "Domingo"; break;
			case 1: return "Lunes"; break;
			case 2: return "Martes"; break;
			case 3: return "Miercoles"; break;
			case 4: return "Jueves"; break;
			case 5: return "Viernes"; break;
			case 6: return "Sabado"; break;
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
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/presupuesto';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_PRESUPUESTO_PROGRAMA_NO_GENERADO.txt';
			// Crear carpeta sino existe
			if (!file_exists($carpeta)) {
				mkdir($carpeta, 0777, true);
			}

			$titulos = (
				strtoupper(utf8_decode('código activo')).'|'.
				strtoupper(utf8_decode('clase activo')).'|'.
				strtoupper(utf8_decode('referencia inteligente')).'|'.
				strtoupper(utf8_decode('nombre parte según empresa')).'|'.
				strtoupper(utf8_decode('extensión')).'|'.
				strtoupper(utf8_decode('nombre extensión')).'|'.
				strtoupper(utf8_decode('unidad medida para compra')).'|'.
				strtoupper(utf8_decode('cantidad parte trae activo mayor')).'|'.
				strtoupper(utf8_decode('cantidad vehiculo refill')).'|'.
				strtoupper(utf8_decode('cantidad caracterizada')).'|'.
				strtoupper(utf8_decode('cantidad planeada')).'|'.
				strtoupper(utf8_decode('grupo inventario')).'|'.
				strtoupper(utf8_decode('subgrupo inventario')).'|'.
				strtoupper(utf8_decode('tipo mantenimiento')).'|'.
				strtoupper(utf8_decode('agrupación para kit')).'|'.
				strtoupper(utf8_decode('agrupación cálculo presupuesto')).'|'.
				strtoupper(utf8_decode('variable control duración confiabilidad')).'|'.
				strtoupper(utf8_decode('duración esperada parte(confiabilidad)')).'|'.
				strtoupper(utf8_decode('fecha último costo unitario con iva')).'|'.
				strtoupper(utf8_decode('último costo unitario con iva')).'|'.
				strtoupper(utf8_decode('última fecha ejecución tarea')).'|'.
				strtoupper(utf8_decode('valor variable control último cambio')).'|'.
				strtoupper(utf8_decode('id tarea generada')).'|'.
				strtoupper(utf8_decode('estado tarea')).'|'.
				strtoupper(utf8_decode('frecuencia tarea')).'|'.
				strtoupper(utf8_decode('agrupación tarea')).'|'.
				strtoupper(utf8_decode('tipo política')).'|'.
				strtoupper(utf8_decode('política')).'|'.
				strtoupper(utf8_decode('valor variable generación programa mtto')).'|'.
				strtoupper(utf8_decode('prioridad tarea')).'|'.
				strtoupper(utf8_decode('subproceso')).'|'.
				strtoupper(utf8_decode('zona máquina')).'|'.
				strtoupper(utf8_decode('fecha generación programa mtto')).'|'.
				strtoupper(utf8_decode('año generación programa_mtto')).'|'.
				strtoupper(utf8_decode('mes generación programa mtto')).'|'.
				strtoupper(utf8_decode('semana generación programa mtto')).'|'.
				strtoupper(utf8_decode('día generación programa mtto')).'|'.
				strtoupper(utf8_decode('fecha inicio')).'|'.
				strtoupper(utf8_decode('año inicio')).'|'.
				strtoupper(utf8_decode('mes inicio')).'|'.
				strtoupper(utf8_decode('semana inicio')).'|'.
				strtoupper(utf8_decode('día inicio')).'|'.
				strtoupper(utf8_decode('nombre día inicio')).'|'.
				strtoupper(utf8_decode('fecha requerida')).'|'.
				strtoupper(utf8_decode('año requerida')).'|'.
				strtoupper(utf8_decode('mes requerida')).'|'.
				strtoupper(utf8_decode('semana requerida')).'|'.
				strtoupper(utf8_decode('día requerida')).'|'.
				strtoupper(utf8_decode('equipo padre'))
				// strtoupper(utf8_decode('taxonomia_encadenada'))
			);
			$nro_niveles_taxonomia = [];
			foreach($array_data AS $data){
				$taxonomias = [];
				for($n = 1; $n <= $data['niveles_taxonomia']; $n++){
					$taxonomias[] = strtoupper(trim($data['taxonomia '.$n]));
				}
				$nro_niveles_taxonomia[] = $data['niveles_taxonomia'];
				
				$datos.= "\n".(
					strtoupper(trim(($data['codigo_activo']))).'|'.
					strtoupper(trim(($data['clase_activo']))).'|'.
					strtoupper(trim(($data['referencia_inteligente']))).'|'.
					strtoupper(trim(($data['nombre_parte_segun_empresa']))).'|'.
					strtoupper(trim(($data['extension']))).'|'.
					strtoupper(trim(($data['nombre_extension']))).'|'.
					strtoupper(trim(($data['unidad_medida_para_compra']))).'|'.
					strtoupper(trim(($data['cantidad_parte_trae_activo_mayor']))).'|'.
					strtoupper(trim(($data['cantidad_vehiculo_refill']))).'|'.
					strtoupper(trim(($data['cantidad_caracterizada']))).'|'.
					strtoupper(trim(($data['cantidad_planeada']))).'|'.
					strtoupper(trim(($data['grupo_inventario']))).'|'.
					strtoupper(trim(($data['subgrupo_inventario']))).'|'.
					strtoupper(trim(($data['tipo_mantenimiento']))).'|'.
					strtoupper(trim(($data['agrupacion_para_kit']))).'|'.
					strtoupper(trim(($data['agrupacion_calculo_presupuesto']))).'|'.
					strtoupper(trim(($data['variable_control_duracion_confiabilidad']))).'|'.
					strtoupper(trim(($data['duracion_esperada_parte(confiabilidad)']))).'|'.
					strtoupper(trim(($data['fecha_ultimo_costo_unitario_con_iva']))).'|'.
					strtoupper(trim(($data['ultimo_costo_unitario_con_iva']))).'|'.
					strtoupper(trim(($data['ultima_fecha_ejecucion_tarea']))).'|'.
					strtoupper(trim(($data['valor_variable_control_ultimo_cambio']))).'|'.
					strtoupper(trim(($data['id_tarea_generada']))).'|'.
					strtoupper(trim(($data['estado_tarea']))).'|'.
					strtoupper(trim(($data['frecuencia_tarea']))).'|'.
					strtoupper(trim(($data['agrupacion_tarea']))).'|'.
					strtoupper(trim(($data['tipo_politica']))).'|'.
					strtoupper(trim(($data['politica']))).'|'.
					strtoupper(trim(($data['valor_variable_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['prioridad_tarea']))).'|'.
					strtoupper(trim(($data['subproceso']))).'|'.
					strtoupper(trim(($data['zona_maquina']))).'|'.
					strtoupper(trim(($data['fecha_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['ano_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['mes_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['semana_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['dia_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['fecha_inicio']))).'|'.
					strtoupper(trim(($data['ano_inicio']))).'|'.
					strtoupper(trim(($data['mes_inicio']))).'|'.
					strtoupper(trim(($data['semana_inicio']))).'|'.
					strtoupper(trim(($data['dia_inicio']))).'|'.
					strtoupper(trim(($data['nombre_dia_inicio']))).'|'.
					strtoupper(trim(($data['fecha_requerida']))).'|'.
					strtoupper(trim(($data['ano_requerida']))).'|'.
					strtoupper(trim(($data['mes_requerida']))).'|'.
					strtoupper(trim(($data['semana_requerida']))).'|'.
					strtoupper(trim(($data['dia_requerida']))).'|'.
					strtoupper(trim(($data['equipo_padre']))).'|'.
					// strtoupper(trim(($data['taxonomia_encadenada']))).'|'.
					implode('|', $taxonomias)
				);
			}
			// Agregar mayor cantidad de titulos niveles de taxonomia.
			for($n = 1; $n < max($nro_niveles_taxonomia); $n++){
				$titulos.= '|'.strtoupper(utf8_decode('taxonomía '.$n));
			}
			$titulos = trim($titulos, '|');

			$contenido = $titulos.$datos."\n";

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
				$nombre_archivo_zip = $carpeta.'/'.date('Y-m-d').'_PRESUPUESTO_PROGRAMA_NO_GENERADO.zip';
				$zip = new ZipArchive();
				$zip->open($nombre_archivo_zip, ZipArchive::CREATE);
				$zip->addFile($nombre_archivo, date('Y-m-d').'_PRESUPUESTO_PROGRAMA_NO_GENERADO.txt');
				$zip->close();
				
                return true;
            } else {
                echo "No se puede escribir sobre el archivo $nombre_archivo";
            }
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
    }

	/**
	* Enviar correo electronico a los destinatarios configurados.
	**/
    public function sendMail($miMensaje = null, $array_configuracion){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
    	try{
			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->correo['correo_envio_cron']['Servidor'], $this->correo['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->correo['correo_envio_cron']['Usuario'])
			->setPassword($this->correo['correo_envio_cron']['Password']);

			// $array_configuracion['destinatarios']['lgonzalez@sigmansas.co'] = 'Luis heiner González';
			// echo "<pre>";print_r($array_configuracion['destinatarios']);die;

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->correo['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			// Adjuntar archivo con información
			$archivo = date('Y-m-d').'_PRESUPUESTO_PROGRAMA_NO_GENERADO.zip';
			$dir = realpath(dirname(__FILE__)).'/../web/descargas/presupuesto';
			$directorio = opendir($dir);
			$target_path = $dir .'/'. $archivo;
			if(file_exists($target_path)){
				// Add an "Attachment" (Also, the dynamic data can be attached)
				$attachment = Swift_Attachment::fromPath($target_path);
				$attachment->setFilename($archivo);
				$message->attach($attachment);
			}
			closedir($directorio);

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo programa no generado activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }

}
$salida = new principal();
$salida->fn_consulta_info();