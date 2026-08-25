
<?php
/*
* @author jsolano
* @date 2022-10-19
* @descripcion: consulta para generar alertas sobre seguimentos cronograma
*/
class vencimientos {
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
    Descripcion: metodo para consulta información que se envia en los correos.
    Editor: jsolano
    Fecha: 2022-10-19
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos seguimientos cronograma bitacora.\n";
			$horas = 1; // horas atras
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
				WHERE alerta.activate = 1 AND alerta.identificacion = 20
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

			//Recorrer empresas para enviar correos alerta
			foreach ($array_correos_empresa as $id_empresa => $value) {//echo "<pre>";echo$id_empresa;print_r($value);
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";
				//obtener informacion segumientos asignados a las actividades
				$sql = "
					SELECT 
						cro_bit.id_cronograma_bitacora
						, UPPER(cro_bit.actividad) AS actividad
						, cro_bit.estado
						, cro_bit.fecha_inicio
						, cro_bit.fecha_terminacion_inicial
						, cro_bit.fecha_terminacion
						, CONCAT(TRIM(emp.nombre), ' ', TRIM(emp.apellido)) AS responsable_principal
						, cro_bit.observacion
						, cro_bit_fec_seg.fecha_seguimiento
						, CASE 
						  WHEN cro_bit_seg.id_cronograma_bitacora_seguimiento IS NULL AND cro_bit_fec_seg.fecha_seguimiento < CURRENT_DATE() THEN 'S'
						  ELSE 'N' 
						END AS vencimiento	
					FROM cronograma_bitacora_fecha_seguimiento AS cro_bit_fec_seg
					INNER JOIN cronograma_bitacora AS cro_bit ON cro_bit_fec_seg.id_cronograma_bitacora = cro_bit.id_cronograma_bitacora
						AND cro_bit.activate = 1
					INNER JOIN empleado AS emp ON emp.id_empleado = cro_bit.responsable_principal
					LEFT JOIN cronograma_bitacora_seguimiento AS cro_bit_seg ON 
						cro_bit_fec_seg.id_cronograma_bitacora_fecha_seguimiento = cro_bit_seg.id_cronograma_bitacora_fecha_seguimiento
						AND cro_bit_seg.id_cronograma_bitacora = cro_bit.id_cronograma_bitacora
						AND cro_bit_seg.id_cronograma_bitacora_fecha_seguimiento IS NOT NULL
						AND cro_bit_seg.activate = 1
					WHERE 
						cro_bit_seg.id_cronograma_bitacora_fecha_seguimiento IS NULL
						AND cro_bit_fec_seg.activate = 1 
						AND date_add(cro_bit_fec_seg.fecha_seguimiento, INTERVAL - ".$value[tiempo_referencia]." DAY) <= CURRENT_DATE()
					ORDER BY cro_bit.id_cronograma_bitacora
				"; 
				 // echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay alertas de seguimientos cronograma bitacora';
				$data = 'N';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = "<h2>".date('Y-m-d')." LISTA SEGUIMIENTOS ACTIVIDADES CRONOGRAMA BITÁCORA</h2>";
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de los seguimientos programados vencidos o próximos a vencer dentro de los siguientes '.$value['tiempo_referencia'].' días</b></p>';
					$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th width="5%">ID ACTIVIDAD</th>
							<th width="25%">ACTIVIDAD</th>
							<th width="10%">ESTADO</th>
							<th width="10%">FECHA INICIO</th>
							<th width="10%">FECHA TERMINACIÓN INICIAL</th>
							<th width="10%">FECHA TERMINACIÓN</th>
							<th width="5%">RESPONSABLE PRINCIPAL</th>
							<th width="5%">OBSERVACIÓN</th>
							<th width="10%">FECHA SEGUIMIENTO PROGRAMADO</th>
							<th width="10%">VENCIMIENTO</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$data = 'S';
						$fondo = $resultados['vencimiento'] == 'S'?'red':'yellow';

						$mensaje.= '<tr>
								<td align="left">'.strtoupper($resultados['id_cronograma_bitacora']).'</td>
								<td align="left">'.strtoupper($resultados['actividad']).'</td>
								<td align="center">'.strtoupper($resultados['estado']).'</td>
								<td align="center">'.$resultados['fecha_inicio'].'</td>
								<td align="center">'.$resultados['fecha_terminacion_inicial'].'</td>
								<td align="center">'.$resultados['fecha_terminacion'].'</td>
								<td align="center">'.strtoupper($resultados['responsable_principal']).'</td>
								<td align="center">'.strtoupper($resultados['observacion']).'</td>
								<td align="center">'.$resultados['fecha_seguimiento'].'</td>
								<td align="center" style="background:'.$fondo.';color:'.$fondo.'">'.$resultados['vencimiento'].'</td>
							</tr>';
							
					}
					$mensaje.= "</table></center>";
				}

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
					$this->sendMail($mensaje, $value);
				}else{
					echo "No se envia correo por no existir información seguimientos cronograma bitacora";
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos seguimientos cronograma bitacora.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion alertas seguimientos cronograma bitacora\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    public function sendMail($miMensaje = null, $array_configuracion){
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
			->setSubject(date('Y-m-d')." ".utf8_encode($array_configuracion['nombre_alerta']))// Asunto del mensaje
			->setFrom(array($this->correo['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();