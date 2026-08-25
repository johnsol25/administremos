
<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar listado ordenes cerradas en la ultima hora que se genera este cron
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
    Fecha: 2019-02-02
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos ordenes cerradas.\n";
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
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 41)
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

				//obtener informacion ordenes en estado cerrado
				$sql = "
					SELECT distinct 
						tarea.id_orden_trabajo, 
						UPPER(activo.codigo) AS codigo, 
						UPPER(activo.placa) AS placa,
						CONCAT(accion.nombre,' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END) AS tarea,
						orden_trabajo_estado.fecha_creacion AS fecha_cierre
					FROM tarea 
					INNER JOIN activo on activo.id_activo = tarea.id_activo
					INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1 AND orden_trabajo_estado.id_estado = ".$this->correo['estado_cierre']."
					INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica  AND tarea_teorica.activate = 1
					INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion
					LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
					LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
					WHERE tarea.id_activo IN (
						SELECT id_activo
						FROM version_pesv 
						INNER JOIN activo on activo.id_version_pesv = version_pesv.id_version_pesv
						WHERE id_empresa = $id_empresa AND version_pesv.activate = 1
					)
					AND cast(orden_trabajo_estado.fecha_creacion AS date) BETWEEN cast(DATE_ADD(now(), INTERVAL '-".$horas."' hour) AS date) AND current_date()
					AND cast(orden_trabajo_estado.fecha_creacion AS time) BETWEEN cast(DATE_ADD(now(), INTERVAL '-".$horas."' hour) AS TIME) AND current_time()
					ORDER BY tarea.id_orden_trabajo, orden_trabajo_estado.fecha_creacion
				";  // echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'Durante la hora anterior no se cerraron ordenes de trabajo';
				$data = 'N';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>'.date('Y-m-d').' LISTA ORDENES CERRADAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de ordenes que fueron cerradas desde hace <b>'.$horas.'</b> hora(s).</p>
					';
					$mensaje.= '<center><table width= "80%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
						    <th width="10%">ORDEN TRABAJO</th>
							<th width="5%">COD ACTIVO</th>
							<th width="5%">PLACA ACTIVO</th>
							<th width="65%">TAREA</th>
							<th width="15%">FECHA CIERRE ORDEN</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$data = 'S';
						$mensaje.= '<tr>
								<td align="center">'.$resultados['id_orden_trabajo'].'</td>
								<td align="center">'.$resultados['codigo'].'</td>
								<td align="center">'.$resultados['placa'].'</td>
								<td align="left">'.strtoupper($resultados['tarea']).'</td>
								<td align="center">'.$resultados['fecha_cierre'].'</td>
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
					echo "No se envia correo por no existir ordenes cerradas";
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos ordenes cerradas.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion ordenes cerradas\n" . $e->errorMessage() . "\n";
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

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();