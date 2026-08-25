<?php
/*
* @author jsolano
* @date 2019-03-29
* @descripcion: consulta para consultar las revisiones preoperacionales a los activos de la empresa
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
    Descripcion: metodo para consulta de las revisiones preoperacionales hechas a los activos
    Editor: jsolano
    Fecha: 2019-03-29
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos revisiones realizadas diariamente.\n";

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
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 36)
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

				//obtener informacion activos de la empresa
				$sql = "
					SELECT
					  nro_revision, max(fecha_reporte) As fecha_reporte, alistamiento.codigo, placa, Kilometraje, combustible, 
					  CONCAT(nombre, ' ', apellido) AS creador_revision
					FROM alistamiento
					INNER JOIN usuario_empleado ON alistamiento.usuario_id = usuario_empleado.id
					INNER JOIN empleado ON empleado.id_empleado = usuario_empleado.id_empleado
					WHERE CAST(fecha_reporte AS DATE) = CURRENT_DATE()
					AND id_activo IN (
					  select id_activo from activo
					  inner join version_pesv ON version_pesv.id_version_pesv = activo.id_version_pesv AND id_empresa = $id_empresa
					)
					AND alistamiento.activate = 1
					group by nro_revision, alistamiento.codigo, placa, Kilometraje, combustible, CONCAT(nombre, ' ', apellido)
				"; // echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. No hay revisiones preoperacionales en esta fecha.</p><br>';			
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>REVISIONES REALIZADAS EN LA FECHA '.date('Y-m-d').'</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de las revisiones preoperacionales realizadas hasta el envío de este correo.</p><br>
					';

					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
						    <th>NRO REVISIÓN</th>
						  	<th>FECHA REPORTE</th>
							<th>COD ACTIVO</th>
							<th>PLACA</th>
							<th>KILOMETRAJE</th>
							<th>COMBUSTIBLE</th>
							<th>CREADOR REVISIÓN</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$texto = $resultados['alerta'] == 'red'?'Critica':'Alta';
						$mensaje.= '<tr>
								<td>'.$resultados['nro_revision'].'</td>
								<td>'.$resultados['fecha_reporte'].'</td>
								<td>'.$resultados['codigo'].'</td>
								<td>'.$resultados['placa'].'</td>
								<td>'.$resultados['Kilometraje'].'</td>
								<td>'.$resultados['combustible'].'</td>
								<td>'.utf8_encode($resultados['creador_revision']).'</td>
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

		  	echo "\Fin cron envio correos revisiones realizadas diariamente.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion revisiones realizadas diariamente\n" . $e->errorMessage() . "\n";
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
		    echo "\n Error envio correo informacion revisiones realizadas diariamente\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();