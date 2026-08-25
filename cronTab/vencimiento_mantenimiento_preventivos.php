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
		include("conexionDB.php");
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();

		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		$this->correo = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para consulta de los vencimientos de documentos de loas activos
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos vencimiento mantenimientos activos.\n";

			//Se consulta los destinatarios por empresa
			$sql = "
				SELECT
					alerta.nombre_alerta, alerta.tiempo_referencia
					, CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario
					, empleado.correo_electronico
					, alerta.id_empresa
					, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.identificacion = 13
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

			//Recorrer empresas para enviar correos alerta
			foreach ($array_correos_empresa as $id_empresa => $value) {//echo "<pre>";echo$id_empresa;print_r($value);
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";
				//obtener informacion activos de la empresa
				$sql = "
					SELECT
						tarea.id_orden_trabajo
						, tarea.id_tarea
						, tarea.id_tarea_politica
						, CONCAT(TRIM(accion.nombre), ' ',TRIM(CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END)) AS actividad
						, upper(activo.codigo) as codigo
						, upper(activo.placa) as placa
						, tarea.fecha_inicio
						, CASE 
						WHEN date_add(tarea.fecha_inicio, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
						WHEN date_add(tarea.fecha_inicio, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
						END AS alerta
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado NOT IN (".$this->correo['estado_cierre'].",".$this->correo['estado_anulada'].")
						AND tarea_estado.activate = 1
					INNER JOIN activo ON tarea.id_activo = activo.id_activo AND activo.activate = 1
					  AND activo.id_version_pesv IN (SELECT id_version_pesv FROM version_pesv WHERE id_empresa = $id_empresa)
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					  AND tarea_politica.id_politica IN (".$this->correo['politicas_manto']['MPFV'].",".$this->correo['politicas_manto']['MPFF'].")
					INNER JOIN tarea_teorica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
					INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion
					LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
					LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
					WHERE date_add(tarea.fecha_inicio, INTERVAL - ".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() -- AND tarea.id_plan_trabajo IS NOT NULL
					ORDER BY tarea.fecha_inicio, activo.codigo, activo.placa
				/*
				-- TAREAS POLITICA PREVENTIVA, GENERADAS EN EL PLAN DE MANTO
				SELECT * FROM (
					SELECT A.* FROM (
						SELECT 
							tarea.id_orden_trabajo,
							tarea.id_tarea,
							plan_trabajo.nombre AS actividad, upper(activo.codigo) as codigo, upper(activo.placa) as placa, tarea.fecha_inicio,
							CASE 
							WHEN date_add(tarea.fecha_inicio, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
							WHEN date_add(tarea.fecha_inicio, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
							END AS alerta
						from tarea
						inner join plan_trabajo on tarea.id_tarea_politica = plan_trabajo.id_tarea_politica AND tarea.id_activo = plan_trabajo.id_activo
						inner join tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
						inner join tarea_teorica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
						inner join activo ON plan_trabajo.id_activo = activo.id_activo AND activo.activate = 1
						where tarea.id_activo in (
						  SELECT id_activo from activo where activo.id_version_pesv IN (SELECT id_version_pesv from version_pesv where id_empresa = $id_empresa)
						)
						and tarea.id_tarea_politica IS NOT NULL
						AND date_add(tarea.fecha_inicio, INTERVAL - ".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() 
						ORDER BY tarea.fecha_inicio, codigo, placa
					) AS A 
					INNER JOIN (
						select distinct id_tarea from tarea_estado where id_estado <> 7 and activate = 1
					) AS B
					ON A.id_tarea = B.id_tarea
					WHERE id_orden_trabajo NOT IN (
						SELECT distinct tarea.id_orden_trabajo from tarea
						iNNER JOIN orden_trabajo_estado on tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo
						WHERE id_estado = 7 and orden_trabajo_estado.activate = 1 and tarea.id_solicitud_trabajo is not null
					)
				) AS x
				UNION
				-- TAREAS POLITICA PREVENTIVA, GENERADAS COMO CORRECTIVAS
				SELECT * FROM (
					SELECT 
						tarea.id_orden_trabajo,
						tarea.id_tarea,
						plan_trabajo.nombre AS actividad, upper(activo.codigo) as codigo, upper(activo.placa) as placa, tarea.fecha_inicio,
						CASE 
						WHEN date_add(tarea.fecha_inicio, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
						WHEN date_add(tarea.fecha_inicio, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
						END AS alerta
					from tarea
					inner join plan_trabajo on tarea.id_tarea_politica = plan_trabajo.id_tarea_politica AND tarea.id_activo = plan_trabajo.id_activo
					inner join tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					inner join tarea_teorica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
					inner join activo ON plan_trabajo.id_activo = activo.id_activo
					where tarea.id_activo in (
						SELECT id_activo from activo where activo.id_version_pesv IN (SELECT id_version_pesv from version_pesv where id_empresa = $id_empresa)
					)
					and tarea.id_tarea_politica IS NOT NULL
					AND date_add(tarea.fecha_inicio, INTERVAL - ".$value['tiempo_referencia']." DAY) <= CURRENT_DATE()
					and tarea.id_solicitud_trabajo is null
					ORDER BY tarea.fecha_inicio, activo.codigo, activo.placa  
				) AS y
				*/
				";
				// echo"<pre>".$sql; die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay vencimientos en esta fecha';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>LISTA MANTENIMIENTOS PREVENTIVOS CON FECHA DE VENCIMIENTO ANTES DE '.$value['tiempo_referencia'].' DÍAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de los mantenimientos preventivos correspondientes a vehículos/activos.</p>
						<li>Los de alerta roja son los que se vencen hoy o estan se cumplió la fecha de inicio de ejecución</li>
						<li>Los de alerta naranja son los que falta 8 días para la fecha de inicio de ejecución.</li>
					';

					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>CÓDIGO ACTIVO</th>
							<th>PLACA</th>
							<th>ACTIVIDAD</th>
							<th>FECHA INICIO EJECUCIÓN</th>
							<th>ALERTA</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){

						// Tipo letra configuracion sistema
						if($this->correo['tipo_letra'] == 'none'){
							$codigo = $resultados['codigo'];
							$placa = $resultados['placa'];
							$actividad = $resultados['actividad'];
						}
						if($this->correo['tipo_letra'] == 'uppercase'){
							$codigo = mb_strtoupper($resultados['codigo']);
							$placa = mb_strtoupper($resultados['placa']);
							$actividad = mb_strtoupper($resultados['actividad']);
						}
						if($this->correo['tipo_letra'] == 'lowercase'){
							$codigo = mb_strtolower($resultados['codigo']);
							$placa = mb_strtolower($resultados['placa']);
							$actividad = mb_strtolower($resultados['actividad']);
						}
						if($this->correo['tipo_letra'] == 'capitalize'){							
							$codigo = ucwords($resultados['codigo']);
							$placa = ucwords($resultados['placa']);
							$actividad = ucwords($resultados['actividad']);
						}

						$texto = $resultados['alerta'] == 'red'?'Critica':'Alta';
						$mensaje.= '<tr>
								<td>'.$codigo.'</td>
								<td>'.$placa.'</td>
								<td>'.utf8_encode($actividad).'</td>
								<td>'.$resultados['fecha_inicio'].'</td>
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
// echo $mensaje;die;
				$this->sendMail($mensaje, $value);
				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos vencimiento mantenimientos activos.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento mantenimientos activos\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

    public function sendMail($miMensaje = null, $array_configuracion){
    	try{
// echo $mensaje;
// echo "<pre>";print_r($array_configuracion);
// die;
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