<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar plan de mantenimiento para los empleados de la empresa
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
    Descripcion: metodo para consulta de las novedades reportadas
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos novedades reportadas en las revisiones preoperacionales\n";

			$sql = "
				SELECT
				alerta.nombre_alerta, alerta.tiempo_referencia,
				CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
				alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 36)
			";//echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			$array_correos_empresa = [];
			while($resultados = $this->db->fetch_array($consulta)){ 
				$array_correos_empresa[$resultados['id_empresa']]['nombre_alerta'] = utf8_encode($resultados['nombre_alerta']);
				$array_correos_empresa[$resultados['id_empresa']]['tiempo_referencia'] = $resultados['tiempo_referencia'];
				$array_correos_empresa[$resultados['id_empresa']]['empresa'] = $resultados['empresa'];
				$array_correos_empresa[$resultados['id_empresa']]['destinatarios'][$resultados['correo_electronico']] = $resultados['nombre_destinatario'];
			}

			if(empty($array_correos_empresa)){
				exit('Cron no configurado');
			}

			foreach ($array_correos_empresa as $id_empresa => $value) {
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";
				//obtener informacion revisiones de la empresa
				$sql = "
					SELECT 
						ali.fecha_reporte,
						ali.nro_revision, UPPER(ali.novedad) AS novedad, 
						CASE WHEN UPPER(ali.instruccion_recibida) = 'NULL' THEN null ELSE UPPER(ali.instruccion_recibida) END 
							AS observacion, 
						ali.kilometraje, ali.combustible, UPPER(act.codigo) AS codigo, 
						UPPER(act. placa) AS placa, 
						ver_pes.id_empresa
					FROM alistamiento AS ali
					INNER JOIN activo AS act ON act.id_activo = ali.id_activo AND act.activate = 1
					INNER JOIN version_pesv AS ver_pes ON ver_pes.id_version_pesv = act.id_version_pesv AND ver_pes.activate=1 
						AND ver_pes.fecha_fin >= CAST(NOW() AS date)
					WHERE ali.activate = 1 AND ali.fecha_reporte >= date_add(CURRENT_DATE(), INTERVAL - $value[tiempo_referencia] DAY)
					AND ver_pes.id_empresa = $id_empresa 
					AND trim(ali.novedad) <> 'Revision Sin Novedad.'
					AND ali.id_alistamiento NOT IN (
						SELECT DISTINCT id_alistamiento FROM tarea 
						WHERE tarea.activate = 1 AND tarea.id_alistamiento IS NOT NULL
					)
					ORDER BY ali.nro_revision
				";//echo"<pre>".$sql;
				$consulta = $this->db->consulta($sql);
				$mensaje = 'No hay novedades registradas en esta fecha';
				if($this->db->num_rows($consulta)>0){
					$mensaje = '<h2>NOVEDADES REGISTRADAS EN LAS REVISIONES PRE-OPERACIONALES CON '.$value['tiempo_referencia'].' DÍAS DE ANTIGUEDAD</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de las novedades que se generaron en las revisiones realizadas a sus vehículos.</p>';
					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>NRO REVISIÓN</th>
							<th>FECHA REPORTE</th>
							<th>CÓDIGO ACTIVO</th>
							<th>PLACA</th>							
							<th>NOVEDAD</th>
							<th>OBSERVACIÓN</th>
							<th>KILOMETRAJE</th>
							<th>COMBUSTIBLE</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta)){
						$mensaje.= '<tr>
								<td>'.$resultados['nro_revision'].'</td>
								<td>'.$resultados['fecha_reporte'].'</td>
								<td>'.$resultados['codigo'].'</td>
								<td>'.$resultados['placa'].'</td>
								<td>'.utf8_encode($resultados['novedad']).'</td>
								<td>'.utf8_encode($resultados['observacion']).'</td>
								<td>'.$resultados['kilometraje'].'</td>
								<td>'.$resultados['combustible'].'</td>
							</tr>';
					}
					$mensaje.= "</table>";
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
// echo $mensaje;
				$this->sendMail($mensaje, $value);
				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos vencimiento documentos empleados.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento documentos empleados\n" . $e->errorMessage() . "\n";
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
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->correo['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo
			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ".print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error Consulta informacion vencimiento documentos empleados\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();