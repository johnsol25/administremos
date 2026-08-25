<?php
/*
* @author ctorres
* @date 2021-06-28
* @descripcion: consulta para reportar diariamente las tareas cuya fecha de inicio es en los siguientes 7 días.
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
    Descripcion: metodo para consulta de las tareas cuya fecha de inicio es el septimo día a partir del día actual
    Editor: ctorres
    Fecha: 2021-06-28
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envío correos de tareas.\n";

			//Se consulta los destinatarios por empresa
			$sql = "
				SELECT
					alerta.nombre_alerta, alerta.tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					alerta_empleado_calendarizacion.mes,
					alerta_empleado_calendarizacion.dia_mes,
					alerta_empleado_calendarizacion.dia,
					alerta_empleado_calendarizacion.hora,
					alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				LEFT JOIN alerta_empleado_calendarizacion ON alerta_empleado.id_alerta = alerta_empleado_calendarizacion.id_alerta AND 
					alerta_empleado.id_empleado = alerta_empleado_calendarizacion.id_empleado AND alerta_empleado_calendarizacion.activate = 1
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.id_alerta = 17
			";
			// echo"<pre>".$sql;die;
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

			// echo"<pre>";print_r($array_correos_empresa);die;

			//Recorrer empresas para enviar correos alerta
			foreach ($array_correos_empresa as $id_empresa => $value) {//echo "<pre>";echo$id_empresa;print_r($value);
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";

				//obtener informacion tareas del plan de trabajo
				$sql = "
					SELECT 
					  tarea.id_orden_trabajo AS id_orden_trabajo,
					  -- tarea.id_tarea AS id_tarea,
					  activo.codigo AS cod_activo,
					  activo.placa AS placa,
					  variable_control.nombre AS variable_control,
					  tarea.valor_var_actual AS valor_variable,
					  CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS tarea,
					  tarea.fecha_inicio,
					  tarea.fecha_fin
					FROM tarea 
					INNER JOIN activo ON tarea.id_activo = activo.id_activo AND activo.activate=1 
					LEFT JOIN variable_control ON tarea.id_variable_control = variable_control.id_variable_control AND variable_control.activate = 1
					INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica
					LEFT JOIN tarea_teorica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
					LEFT JOIN accion ON tarea_teorica.id_accion = accion.id_accion
					LEFT JOIN complemento ON tarea_teorica.id_complemento = complemento.id_complemento 
					LEFT JOIN parte ON tarea_teorica.id_parte = parte.id_parte
					WHERE tarea.fecha_inicio = (DATE_ADD(CURRENT_DATE(), interval ".$value['tiempo_referencia']." DAY))
				";

				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay tareas programadas que inicien dentro de $value[tiempo_referencia] días';
				$data = 'N';
				if($this->db->num_rows($consulta1)>0){
					$fecha_actual = date("d-m-Y"); 
					$mensaje = '<h2>TAREAS PLANEADAS CUYA FECHA DE INICIO ES EN '.$value[tiempo_referencia].' DÍAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de las tareas planeadas cuya fecha de inicio es: '.date("d-m-Y",strtotime($fecha_actual."+ 7 days")).'</p>
					';

					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>ID ORDEN TRABAJO</th>
							<th>COD ACTIVO</th>
							<th>PLACA</th>
							<th>VARIABLE DE CONTROL</th>
							<th>VALOR VARIABLE</th>
							<th>TAREA</th>
							<th>FECHA INICIO</th>
							<th>FECHA FINAL</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
										// echo "<pre>";print_r($resultados);
						$data = 'S';
						$mensaje.= '<tr>
								<td>'.$resultados['id_orden_trabajo'].'</td>
								<td>'.$resultados['cod_activo'].'</td>
								<td>'.$resultados['placa'].'</td>
								<td>'.$resultados['variable_control'].'</td>
								<td>'.$resultados['valor_variable'].'</td>
								<td>'.$resultados['tarea'].'</td>
								<td>'.$resultados['fecha_inicio'].'</td>
								<td>'.$resultados['fecha_fin'].'</td>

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

				// echo "<pre>";print_r($mensaje);die;

				if($data == 'S'){
					$this->sendMail($mensaje, $value);
				}else{
					echo "No se envia correo por no existir tareas con fecha de inicio en ".$value[tiempo_referencia]." días";
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos tareas.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion de tarea.\n" . $e->errorMessage() . "\n";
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

			// echo "<pre>";print_r($array_configuracion['destinatarios']);die;

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->correo['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			$result = $mailer->send($message);// Enviamos el mensaje

			// echo "<pre>";print_r($miMensaje);die;
			// echo "<pre>";print_r($array_configuracion);die;

			echo "correo enviado a los destinatarios---: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion informacion de tareas.\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();