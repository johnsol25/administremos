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
    Descripcion: metodo para consulta de los vencimientos de documentos de loas activos
    Editor: jsolano
    Fecha: 2018-06-22
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos vencimiento documentos activos.\n";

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
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 80)
			";
			// echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			$array_correos_empresa = [];
			while($resultados = $this->db->fetch_array($consulta)){ 
				$array_correos_empresa[$resultados['id_empresa']]['nombre_alerta'] = $resultados['nombre_alerta'];
				$array_correos_empresa[$resultados['id_empresa']]['tiempo_referencia'] = $resultados['tiempo_referencia'];
				$array_correos_empresa[$resultados['id_empresa']]['empresa'] = $resultados['empresa'];
				$array_correos_empresa[$resultados['id_empresa']]['destinatarios'][$resultados['correo_electronico']] = [
					'nombre' => $resultados['nombre_destinatario'],
					'mes' => $resultados['mes'],
					'dia_mes' => $resultados['dia_mes'],
					'dia' => $resultados['dia'],
					'hora' => $resultados['hora'],
				];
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
						`act`.`codigo` AS `codigo`, `act`.`placa` AS `placa`, `act`.`nombre` AS `nombre`, `tip_act`.`nombre` AS `tipo_activo`, 
						(CASE 
						WHEN tipo = 1 THEN 'Tarjeta propiedad' 
						WHEN tipo = 2 THEN 'Tarjeta operación' 
						WHEN tipo = 3 THEN 'Revisión tecnomécanica' 
						WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
						WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
						WHEN tipo = 6 THEN 'Seguro Contractual'
						WHEN tipo = 7 THEN 'Seguro Extracontractual'
						END) AS `documento`, 
						
						(CASE 
						WHEN tipo = 1 THEN 'Tarjeta propiedad' 
						WHEN tipo = 2 THEN 'Tarjeta operación' 
						WHEN tipo = 3 THEN 'Revisión tecnomécanica' 
						WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
						WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
						WHEN tipo = 6 THEN 'Seguro Contractual'
						WHEN tipo = 7 THEN 'Seguro Extracontractual'
						END) AS `descripcion`,					
						`doc`.`fecha_vencimiento` AS `fecha_vencimiento`,
						CASE 
						WHEN date_add(doc.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
						WHEN date_add(doc.fecha_vencimiento, INTERVAL -".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() THEN 'yellow'
						ELSE 'yellow'
						END AS alerta
					FROM `activo` `act` 
					INNER JOIN `tipo_activo` `tip_act` ON tip_act.id_tipo_activo = `act`.id_tipo_activo
					INNER JOIN version_pesv AS ver_pes ON `act`.id_version_pesv = ver_pes.id_version_pesv AND ver_pes.id_empresa = $id_empresa
					INNER JOIN `documento` `doc` ON doc.id_activo = act.id_activo AND doc.activate = 1 AND tipo IN (1,2,3,4,5,6,7,0) 
					AND date_add(doc.fecha_vencimiento, INTERVAL - ".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() 
					WHERE `act`.`activate` = 1
					
					UNION
					
					SELECT 
						ultimo.codigo,
						ultimo.placa,
						ultimo.nombre,
						ultimo.tipo_activo,
						ultimo.documento,
						documento.descripcion,
						ultimo.fecha_vencimiento,
						CASE WHEN date_add(ultimo.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
						WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
						WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -".$value['tiempo_referencia']." DAY) <= CURRENT_DATE() THEN 'yellow'
						END AS `alerta`
					FROM (
						SELECT 
						  `act`.`id_activo`,  
						  `act`.`codigo` ,
						  `act`.`placa`,
						  `act`.`nombre`,  
						  `tip_act`.`nombre` AS `tipo_activo`, 
						  clase_documento.id_clase_documento,
						  clase_documento.nombre AS documento,
						  MAX(`doc`.`fecha_vencimiento`) AS fecha_vencimiento
						FROM `activo` AS `act` 
						INNER JOIN `documento` `doc` ON doc.id_activo = act.id_activo AND doc.activate = 1 AND tipo IN (9) AND doc.fecha_vencimiento IS NOT NULL
						INNER JOIN version_pesv AS ver_pes ON `act`.id_version_pesv = ver_pes.id_version_pesv AND ver_pes.id_empresa = $id_empresa
						INNER JOIN `tipo_activo` `tip_act` ON tip_act.id_tipo_activo = `act`.id_tipo_activo 
						LEFT JOIN clase_documento ON clase_documento.id_clase_documento = doc.id_clase_documento
						WHERE `act`.`activate` = 1  -- AND (`act`.`id_version_pesv` = '1')
						GROUP BY 1,2,3,4,5,6,7
					) AS ultimo
					INNER JOIN documento ON documento.tipo = 9 AND ultimo.id_activo = documento.id_activo AND ultimo.id_clase_documento = documento.id_clase_documento 
						AND ultimo.fecha_vencimiento = documento.fecha_vencimiento
					WHERE date_add(ultimo.fecha_vencimiento, INTERVAL -".$value['tiempo_referencia']." DAY) <= CURRENT_DATE()
					ORDER BY `fecha_vencimiento`
				";
				// echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay vencimientos en esta fecha';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>DOCUMENTOS CON FECHA DE VENCIMIENTO ANTES DE '.$value['tiempo_referencia'].' DÍAS</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de los documentos correspondientes a vehículos/activos que esta vencidos o próximos a vencer.</p>
						<li>Los de alerta roja son los que se vencen hoy o estan vencidos</li>
						<li>Los de alerta naranja son los que falta 8 días para vencer.</li>
						<li>Los de alerta amarilla son los que falta mas de 8 días para vencer.</li><br>
					';

					$mensaje.= '<table width= "100%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>COD ACTIVO</th>
							<th>PLACA</th>
							<th>NOMBRE</th>
							<th>CLASE DOCUMENTO</th>
							<th>DESCRIPCIÓN</th>
							<th>FECHA VENCIMIENTO</th>
							<th>ALERTA</th>
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$texto = $resultados['alerta'] == 'red'?'Critica':'Alta';
						$mensaje.= '<tr>
								<td>'.$resultados['codigo'].'</td>
								<td>'.$resultados['placa'].'</td>
								<td>'.strtoupper(utf8_encode($resultados['nombre'])).'</td>
								<td>'.strtoupper($resultados['documento']).'</td>
								<td>'.strtoupper($resultados['descripcion']).'</td>
								<td>'.$resultados['fecha_vencimiento'].'</td>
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
// echo $mensaje;

				// Validar calendarizaciones dadas
				$array_destinatarios = $value['destinatarios'];
				foreach($value['destinatarios'] AS $correo => $data_dest){
					// Si tiene mes configurado
					if($data_dest['mes']){
						if((int)date('m') != (int)$data_dest['mes']){
							unset($array_destinatarios[$correo]);
						}
					}

					// Si tiene mes configurado
					if($data_dest['dia_mes']){
						if((int)date('d') != (int)$data_dest['dia_mes']){
							unset($array_destinatarios[$correo]);
						}
					}

					// Si tiene dia configurado
					if($data_dest['dia']){
						$dias = explode(',', $data_dest['dia']);
						if(!in_array(date('w'), explode(',', $data_dest['dia']))){
							unset($array_destinatarios[$correo]);
						}
					}
					
					// Si tiene hora configurada
					if($data_dest['hora']){
						if(date('H:i') != date("H:i", strtotime($data_dest['hora']))){
							unset($array_destinatarios[$correo]);
						}
					}
				}

				// Obtener estructura del array requerido
				$array = [];
				foreach($array_destinatarios AS $correo => $data){
					$array[$correo] = $data['nombre'];
				}
				
				$value['destinatarios'] = $array;

				$this->sendMail($mensaje, $value);
				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos vencimiento documentos activos.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento documentos activos\n" . $e->errorMessage() . "\n";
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

			echo "correo enviado a los destinatarios: ".print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
$salida = new vencimientos();
$salida->fn_consulta_info();