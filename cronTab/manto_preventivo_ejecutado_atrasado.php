
<?php
/*
* @author jsolano
* @date 2018-05-26
* @descripcion: consulta para generar alertas manto_preventivo_ejecutado_atrasado con base en la duracion dada en las tareas ejecutadas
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
    Fecha: 2020-09-15
	*/
    public function fn_consulta_info() {set_time_limit(0);
        try {
        	mysqli_query($this->conexion, "START TRANSACTION");
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos alertas manto_preventivo_ejecutado_atrasado.\n";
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
				WHERE alerta.activate = 1 AND alerta.identificacion IN (21)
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

				//obtener informacion ordenes donde la confiabilidad es baja
				$sql = "
					SELECT 
						tareas.codigo,
						tareas.tarea,
						tareas.zona_maquina,
						tarea_politica.id_politica
						,sistema_medida.nombre AS variable_control
						,tarea.valor_var_actual
						,tarea.duracion_parte
						,frecuencia.valor AS frecuencia
						,tarea.id_orden_trabajo
						,tarea.fecha_fin
						,(tarea.duracion_parte/frecuencia.valor)*100 AS confiabilidad
						,(
							SELECT 
								 CONCAT(empleado.nombre,' ',empleado.apellido) AS nombre
							FROM tarea
             				INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1 AND orden_trabajo_estado.id_estado = 7
							INNER JOIN activo on activo.id_activo = tarea.id_activo 
  							INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1 
							INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = tarea.id_zona_maquina 
							LEFT JOIN tarea_empleado ON tarea_empleado.id_tarea = tarea.id_tarea AND tarea_empleado.activate = 1
							LEFT JOIN empleado ON empleado.id_empleado = tarea_empleado.id_empleado AND empleado.activate = 1
							WHERE tarea.id_tarea < tareas.ultima_tarea
			            	AND activo.id_activo = tareas.idactivo
			                AND zona_maquina.id_zona_maquina= tareas.idzonamaquina
			                AND tarea_politica.id_tarea_politica = tareas.idtareapolitica
							ORDER BY tarea.id_tarea desc
							LIMIT 1
						) AS nombre_empleado
					FROM (
						SELECT 
						    UPPER(activo.codigo) AS codigo,
             				activo.id_activo AS idactivo,
              				tarea_politica.id_tarea_politica AS idtareapolitica,
						    CONCAT(accion.nombre,' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END) AS tarea,
						    zona_maquina.nombre AS zona_maquina,  
						    zona_maquina.id_zona_maquina AS idzonamaquina,  
						    max(tarea.id_tarea) AS ultima_tarea
						FROM tarea
						INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1 AND orden_trabajo_estado.id_estado = ".$this->correo['estado_cierre']."
						INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1
						INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica  AND tarea_teorica.activate = 1
						INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion
						LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
						LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
						INNER JOIN activo on activo.id_activo = tarea.id_activo
						INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = tarea.id_zona_maquina
						WHERE
						 	CAST(orden_trabajo_estado.fecha_creacion AS date) BETWEEN CAST(DATE_ADD(now(), INTERVAL '-".$horas."' hour) AS date) AND current_date()
						 	AND CAST(orden_trabajo_estado.fecha_creacion AS time) BETWEEN CAST(DATE_ADD(now(), INTERVAL '-".$horas. "' hour) AS TIME) AND current_time()
						GROUP BY 1,2,3,4,5
					) AS tareas
					INNER JOIN tarea ON tarea.id_tarea = tareas.ultima_tarea
					INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1
					INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1 AND orden_trabajo_estado.id_estado = ".$this->correo['estado_cierre']."
					LEFT JOIN tarea_politica_frecuencia ON tarea_politica_frecuencia.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica_frecuencia.activate = 1
					LEFT JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
					LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = frecuencia.id_sistema_medida
					WHERE 
					 	tarea_politica.id_politica <> 3 AND ((tarea.duracion_parte/frecuencia.valor)*100) > ".$value['tiempo_referencia']."
						AND CAST(orden_trabajo_estado.fecha_creacion AS date) BETWEEN CAST(DATE_ADD(now(), INTERVAL '-".$horas."' hour) AS date) AND current_date()
						AND CAST(orden_trabajo_estado.fecha_creacion AS time) BETWEEN CAST(DATE_ADD(now(), INTERVAL '-".$horas."' hour) AS TIME) AND current_time()
					ORDER BY 1,2,3
				"; 
				// echo"<pre>".$sql;die;
				$consulta1 = $this->db->consulta($sql);
				$mensaje = 'No hay alertas de baja confiabilidad (mayor al '.$value['tiempo_referencia'].'%)';
				$data = 'N';
				if($this->db->num_rows($consulta1)>0){
					$mensaje = '<h2>'.date('Y-m-d').' LISTA MANTENIMIENTO PREVENTIVO EJECUTADO ATRASADO</h2>';
					$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona el listado de ordenes cerradas durante la última hora, donde la confiabilidad es mayor al <b>'.$value['tiempo_referencia'].'%</b></p>
					';
					$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th width="5%">COD ACTIVO</th>
							<th width="55%">TAREA</th>
							<th width="15%">ZONA MÁQUINA</th>
							<th width="15%">VARIABLE CONTROL</th>
							<th width="5%">VALOR VARIABLE CONTROL</th>
							<th width="5%">DURACIÓN</th>
							<th width="5%">FRECUENCIA</th>
							<th width="5%">CONFIABILIDAD</th>
							<th width="10%">EMPLEADO ULT. EJECUCIÓN</th>
						    <th width="10%">ORDEN TRABAJO</th>
							<!--th width="10%">FECHA CIERRE ORDEN</th-->
						  </tr>';
					while($resultados = $this->db->fetch_array($consulta1)){ 
						$data = 'S';
						$mensaje.= '<tr>
								<td align="center">'.$resultados['codigo'].'</td>
								<td align="left">'.strtoupper($resultados['tarea']).'</td>
								<td align="center">'.$resultados['zona_maquina'].'</td>
								<td align="center">'.$resultados['variable_control'].'</td>
								<td align="center">'.$resultados['valor_var_actual'].'</td>
								<td align="center">'.$resultados['duracion_parte'].'</td>
								<td align="center">'.$resultados['frecuencia'].'</td>
								<td align="center">'.ROUND($resultados['confiabilidad'], 1).'%</td>
								<td align="center">'.$resultados['nombre_empleado'].'</td>
								<td align="center">'.$resultados['id_orden_trabajo'].'</td>
								<!--td align="center">'.$resultados['fecha_fin'].'</td-->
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
					echo "No se envia correo por no existir ordenes con baja confiabilidad";
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron envio correos alertas confiabilidad.\n";
		  	mysqli_query($this->conexion, "COMMIT");
		}catch (Exception $e) {
			echo "\n Error Consulta informacion alertas confiabilidad\n" . $e->errorMessage() . "\n";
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
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'].' Cierre')// Asunto del mensaje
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