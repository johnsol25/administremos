
<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar plan de mantenimiento para los activos de la empresa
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
    Descripcion: metodo para consulta de los vencimientos de equipos asignadps a los activos
    Editor: jsolano
    Fecha: 2019-02-02
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos vencimiento equipos.\n";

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
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 30)
			";// echo"<pre>".$sql;die;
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

				//obtener informacion equipos asigandos a los activos de la empresa
				$sql = "
					SELECT 
						padre.codigo AS codigo_activo,
						padre.placa AS placa_activo,
						act.codigo, 
						act.nombre,
						doc.fecha_vencimiento,
						CASE 
						WHEN date_add(doc.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL -15 DAY) <= CURRENT_DATE() THEN 'yellow'
						END AS alerta
					FROM activo AS act
					INNER JOIN activo AS padre ON padre.id_activo = act.activo_padre_id
					INNER JOIN version_pesv AS ver_pes ON `act`.id_version_pesv = ver_pes.id_version_pesv 
						AND ver_pes.id_empresa = $id_empresa
					INNER JOIN documento AS doc ON act.id_activo = doc.id_activo AND doc.activate = 1 
						AND tipo = 0
						AND date_add(doc.fecha_vencimiento, INTERVAL - ".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() 
					WHERE act.id_tipo_activo = 12 AND act.activate = 1
					ORDER BY `doc`.`fecha_vencimiento`
				";// echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay vencimientos en esta fecha';
				$data = 'N';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>EQUIPOS CON FECHA DE VENCIMIENTO ANTES DE '.$value['tiempo_referencia'].' DÍAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de equipos asignados a vehículos/activos que esta vencidos o próximos a vencer.</p>
						<li>Los de alerta roja son los que se vencen hoy o estan vencidos</li>
						<li>Los de alerta naranja son los que falta 8 días para vencer.</li>
						<li>Los de alerta amarilla son los que falta mas de 8 días para vencer.</li><br>
					';
					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>COD ACTIVO</th>
							<th>PLACA ACTIVO</th>
							<th>COD EQUIPO</th>
							<th>NOMBRE EQUIPO</th>
							<th>FECHA VENCIMIENTO EQUIPO</th>
							<th>ALERTA</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$data = 'S';
						$texto = $resultados['alerta'] == 'red'?'Critica':'Alta';
						$mensaje.= '<tr>
								<td align="center">'.$resultados['codigo_activo'].'</td>
								<td align="center">'.$resultados['placa_activo'].'</td>
								<td align="center">'.$resultados['codigo'].'</td>
								<td>'.utf8_encode($resultados['nombre']).'</td>
								<td align="center">'.$resultados['fecha_vencimiento'].'</td>
								<td><div style="background:'.$resultados['alerta'].';color:'.$resultados['alerta'].'">'.$texto.'</div></td>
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
				// exit($mensaje);

				if($data == 'S'){
					$this->sendMail($mensaje, $value);
				}else{
					echo "No se envia correo por no existir vencimientos";
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos vencimiento equipos.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento equipos\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();