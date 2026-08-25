<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar plan de mantenimiento para los proveedores de la empresa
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
    Descripcion: metodo para consulta de los vencimientos de documentos de loas proveedores
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos vencimiento documentos proveedores.\n";

			$sql = "
				SELECT
				alerta.nombre_alerta, alerta.tiempo_referencia,
				CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
				alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = '108')
			";//echo"<pre>".$sql;die;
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

			foreach ($array_correos_empresa as $id_empresa => $value) {
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";
				//obtener informacion proveedores de la empresa
				$sql = "
					SELECT
						prov.codigo AS codigo, prov.id_tributaria AS nro_identificacion, 
						prov.descripcion AS nombre,
						doc.descripcion AS documento,
						doc.fecha_vencimiento AS fecha_vencimiento,
						doc.fecha_seguimiento,
						CASE 
						WHEN date_add(doc.fecha_vencimiento, INTERVAL 30 - $value[tiempo_referencia] DAY) < CURRENT_DATE() THEN 'red'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL 15 - $value[tiempo_referencia] DAY) < CURRENT_DATE() THEN 'orange'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL  0 - $value[tiempo_referencia] DAY) <= CURRENT_DATE() THEN 'yellow'
						END AS alerta
					FROM proveedor AS prov  
					  INNER JOIN documento doc ON doc.id_proveedor = prov.id_proveedor AND doc.activate = 1
					  AND date_add(doc.fecha_vencimiento, INTERVAL - $value[tiempo_referencia] DAY) <= CURRENT_DATE() 
					WHERE (prov.activate = 1) AND (prov.id_empresa = $id_empresa) ORDER BY doc.fecha_vencimiento
				";// echo"<pre>".$sql;die;
				$consulta = $this->db->consulta($sql);
				$mensaje = 'No hay vencimientos en esta fecha';
				$data = 'N';
				if($this->db->num_rows($consulta)>0){
					$amarilla = "<b>".$value['tiempo_referencia'].' a '.($value['tiempo_referencia'] - 15)."</b>";
					$naranja = "<b>".($value['tiempo_referencia'] - 16).' a '.($value['tiempo_referencia']- 30)."</b>";;
					$roja = "<b>".($value['tiempo_referencia']- 30)."</b>";;
					$mensaje = '<h2>DOCUMENTOS CON FECHA DE VENCIMIENTO ANTES DE '.$value['tiempo_referencia'].' DÍAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de los documentos correspondientes a proveedores que esta vencidos o próximos a vencer.</p>
						<li>Los de alerta roja son los que vencen en menos de '.$roja.' días ó estan vencidos</li>
						<li>Los de alerta naranja son los que falta de '.$naranja.' días para vencer.</li>
						<li>Los de alerta amarilla son los falta de '.$amarilla.' días para vencer.</li><br>
					';
					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0" style=" font-size:0.9em">
						  <tr>
							<th width="8%">CODIGO</th>
							<th width="">NRO IDENTIFICACIÓN</th>
							<th width="">NOMBRE</th>
							<th width="">DOCUMENTO</th>
							<th width="">FECHA SEGUIMIENTO</th>
							<th width="">FECHA VENCIMIENTO</th>
							<th width="">ALERTA</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta)){
						$data = 'S';
						$texto = $resultados['alerta'] == 'red'?'Critica':'Alta';
						$mensaje.= '<tr>
								<td align="center">'.$resultados['codigo'].'</td>
								<td align="center">'.$resultados['nro_identificacion'].'</td>
								<td>'.utf8_encode($resultados['nombre']).'</td>
								<td>'.$resultados['documento'].'</td>
								<td align="center">'.$resultados['fecha_seguimiento'].'</td>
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

		  	echo "\Fin cron envio correos vencimiento documentos proveedores.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento documentos proveedores\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error Consulta informacion vencimiento documentos proveedores\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();