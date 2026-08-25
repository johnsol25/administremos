<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
<?php
/*
* @author jsolano, arodriguez
* @date 2020-09-24
* @descripcion: consulta para generar plan de mantenimiento para los activos de la empresa
*/
class principal {
    protected $conexion;
    protected $db;
    protected $correo;

    function __construct() {
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		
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
    public function fn_consulta_info() {
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
        	
			echo date('Y-m-d H:i:s')."\nInicio cron plan mantenimiento no generado.\n";
			$fecha_inicio = '2020-06-01';
			$fecha_final = '2029-06-30';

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
				WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = 369 AND activate = 1)
AND empleado.correo_electronico = 'jjsolano@sigmansas.co'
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

			$drop_tabla_db = "
				DROP TABLE IF EXISTS temp_prog_no_generado;
			";
			$this->db->consulta($drop_tabla_db);

			$create_tabla_db = "
				CREATE TABLE temp_prog_no_generado (
					id_solicitud_trabajo varchar(10),
					solicitud_infomante varchar(10),
					codigo_activo varchar(10),
					clase_activo varchar(100),
					referencia_inteligente varchar(50),
					parte varchar(255),
					cantidad_planeacion varchar(5),
					cantidad_caracterizada varchar(5),
					numero_salida_almacen varchar(50),
					cantidad_partes_programacion varchar(5),
					cantidad_partes_ejecucion varchar(5),
					repuestos_salida_almacen varchar(255),
					rot varchar(100),
					tarea varchar(255),
					cargo varchar(100),
					oficio varchar(100),
					fecha_generacion_programa_mtto varchar(15),
					ano_generacion_programa_mtto varchar(4),
					mes_generacion_programa_mtto varchar(4),
					semana_generacion_programa_mtto varchar(4),
					dia_generacion_programa_mtto varchar(4),
					nombre_dia_generacion_programa_mtto varchar(255),
					fecha_inicio varchar(15),
					ano_inicio varchar(4),
					mes_inicio varchar(4),
					semana_inicio varchar(4),
					dia_inicio varchar(4),
					nombre_dia_inicio varchar(255),
					fecha_requerida varchar(4),
					ano_requerida varchar(4),
					mes_requerida varchar(4),
					semana_requerida varchar(4),
					dia_requerida varchar(4),
					modo_deteccion varchar(255),
					ruta varchar(255),
					prioridad varchar(255),
					subproceso varchar(255),
					zona_maquina varchar(255),
					causa_inmediata varchar(255),
					causa_basica varchar(255),
					sintoma varchar(255),
					responsable varchar(255),
					empleado varchar(100),
					usuario_creador varchar(100),
					persona_reporta_novedad varchar(100),
					tiempo_caracterizacion_formato_hora varchar(15),
					tiempo_caracterizacion_horas varchar(15),
					tiempo_solicitud_en_horas varchar(15),
					tiempo_planeacion_en_horas varchar(15),
					tiempo_programacion_en_horas varchar(15),
					tiempo_ejecucion_en_horas varchar(15),
					tiempo_cierre_en_horas varchar(15),
					tiempo_desplazamiento_horas varchar(15),
					tiempo_total_tarea_horas varchar(15),
					observacion_tarea varchar(255),
					id_tarea_generada varchar(15),
					estado_tarea varchar(255),
					frecuencia_tarea varchar(255),
					frecuencia_caracterizada varchar(10),
					agrupacion_tarea varchar(100),
					tipo_politica varchar(255),
					politica varchar(255),
					variable_control_generacion_programa_mtto varchar(100),
					valor_variable_generacion_programa_mtto varchar(15),
					valor_variable_cierre_ot varchar(15),
					numero_novedad varchar(15),
					descripcion_novedad varchar(255),
					motivo_devolucion_a_nube varchar(255),
					duracion_segun_variable_de_tarea varchar(10),
					porcentaje_duracion varchar(10),
					taxonomia_encadenada text,
					id_tarea_solicitada varchar(1),
					id_parte_tarea_teorica varchar(255)
				);
			";
			// echo "<pre>";print_r($create_tabla_db);
			$this->db->consulta($create_tabla_db);

			// Si existe archivo se debe eliminar para que no acumule información dde otro proceso anterior
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/plan_mantenimiento_no_generado';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_PLAN_MANTO_NO_GENERADO.txt';
			if (file_exists($nombre_archivo)) {
				unlink($nombre_archivo);
			}

			//Recorrer empresas para enviar correos alerta
			foreach ($array_correos_empresa as $id_empresa => $value) {// echo "<pre>";echo$id_empresa;print_r($value);die;
				echo "<br>Consulta generada para el cliente $value[empresa]<br>";

				$fechas = explode('/',$value['tiempo_referencia']);
				$fecha_inicio = $fechas[0];
				$fecha_final = $fechas[1];
				
				

				$this->generarPrograma($fecha_inicio, $fecha_final);


				$mensaje = '<h2>PROGRAMA NO GENERADO PARA LOS ACTIVOS</h2>';
				$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. A continuación se relaciona un archivo con el programa no generado entre las fechas '.$fecha_inicio.' a '.$fecha_final.' para sus activos.</p>';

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
				if(!file_exists($nombre_archivo)) {
					echo "<b style='color:red'>No se envia correo porque no existe información del programa no generado</b>";
				}else{
					// $this->sendMail($mensaje, $value);
				}

				echo "<br>____________________________________________________________________________________________________________________</br>";
			}

		  	echo "\Fin cron plan mantenimiento no generado.\n";
		  	
		}catch (Exception $e) {
			echo "\n Error Consulta informacion programa no generado\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	/**
	* Consultar plan de manto no generado para los activo
	* Recibe las fechas en las cuales se realiza consulta
	**/
	private function generarPrograma($fecha_inicio, $fecha_final){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('max_execution_time', 0);
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			//Se consulta datos activos
			$sql = "
				SELECT id_activo, id_estructura_arbol FROM activo WHERE codigo like 'BUS%' ORDER BY codigo
			"; // echo"<pre>".$sql;die;
			$consulta = $this->db->consulta($sql);
			foreach ($consulta as $key => $act) {
				$datosplan = [];
				$i = 0;
				//Se consulta datos activos
				$sql = "
					SELECT `variable_control`.`id_variable_control`, `variable_control`.`nombre`, `variable_control`.`id_sistema_medida`, activo.id_activo 
					FROM `variable_control` 
					INNER JOIN `variable_control_activo` ON variable_control.id_variable_control = variable_control_activo.id_variable_control 
					INNER JOIN `activo` ON activo.id_activo = variable_control_activo.id_activo AND activo.id_activo IN (".$act['id_activo'].")
					WHERE variable_control.activate = 1
					GROUP BY `variable_control`.`id_variable_control`, `variable_control`.`nombre`, `variable_control`.`id_sistema_medida` 
					ORDER BY `variable_control`.`nombre`
				";
				
				
mysqli_query($this->conexion, "START TRANSACTION");
				// echo"<pre>".$sql;die;
				$consulta2 = $this->db->consulta($sql);
				//Recorrer empresas para enviar correos alerta
				foreach ($consulta2 as $key => $data) {//echo "<pre>";echo$id_empresa;print_r($value);
$fecha_fin = '2022-12-31';
// echo "<br>tarea = nogenerado -> ".$data['id_activo'].' ; '.$data['id_variable_control'].' ; '.$fecha_fin;		
					$data_tarea = $this->plan_mantenimiento('nogenerado', $data['id_activo'], $data['id_variable_control'], $fecha_fin);
// echo "<pre>";print_r($data_tarea);die;
					foreach((array)$data_tarea AS $id_key => $tarea){
// echo "\tarea = ".$tarea.' en varctrl -> '.$data['id_variable_control'].' entre '.$fecha_final.' y '.$fecha_inicio;
						$datosProyeccion = $this->CronogramaProyeccionPlan($tarea, $fecha_final, $fecha_inicio);
						foreach($datosProyeccion AS $key => $value){
							$datosplan[$i] = [
								'codigo_activo' => $tarea['codigo_activo'],
								'clase_activo' => $tarea['clase_activo'],
								'referencia_inteligente' => $tarea['referencia_inteligente'],
								'parte' => $tarea['parte'],
								'cantidad_caracterizada' => $tarea['cantidad_caracterizada'],
								'tarea' => $tarea['tarea'],
								'cargo' => $tarea['cargo'],
								'oficio' => $tarea['oficio'],
								'fecha_generacion_programa_mtto' => $value['fecha_ejecucion'],
								'ano_generacion_programa_mtto' => date("Y", strtotime($value['fecha_ejecucion'])),
								'mes_generacion_programa_mtto' => date("m", strtotime($value['fecha_ejecucion'])),
								'semana_generacion_programa_mtto' => date("W", strtotime($value['fecha_ejecucion'])),
								'dia_generacion_programa_mtto' => date("d", strtotime($value['fecha_ejecucion'])),
								'nombre_dia_generacion_programa_mtto' => $this->nombreDia(date('w', strtotime($value['fecha_ejecucion']))),
								'zona_maquina' => $tarea['zona_maquina'],
								'causa_inmediata' => $tarea['causa_inmediata'],
								'causa_basica' => $tarea['causa_basica'],
								'sintoma' => $tarea['sintoma'],
								'tiempo_caracterizacion_formato_hora' => $tarea['tiempo_caracterizacion_formato_hora'],
								'tiempo_caracterizacion_horas' => $tarea['tiempo_caracterizacion_horas'],
								'frecuencia_tarea' => $tarea['frecuencia_tarea'],
								'agrupacion_tarea' => $tarea['agrupacion_tarea'],
								'tipo_politica' => $tarea['tipo_politica'],
								'politica' => $tarea['politica'],
								'variable_control_generacion_programa_mtto' => $data['nombre'],
								'valor_variable_generacion_programa_mtto' => $tarea['valor_variable_generacion_programa_mtto'],
								'taxonomia_encadenada' => $tarea['taxonomia_encadenada'],
								'id_estructura_arbol' => $tarea['id_estructura_arbol'],
								'id_parte_tarea_teorica' => $tarea['id_parte_tarea_teorica'],
							];

							if(!empty($tarea['id_estructura_arbol'])){
								if(!isset($array_taxonomia[$tarea['id_estructura_arbol']])){
									$j=1;$array_taxo_temp = [];
									foreach($this->taxonomiaNodo($tarea['id_estructura_arbol']) AS $taxo){
										$datosplan[$i]['taxonomia '.$j] = $taxo;
										$array_taxo_temp[]['taxonomia '.$j] = $taxo;
										$j++;
									}

									$array_taxonomia[$tarea['id_estructura_arbol']] = $array_taxo_temp;
									$datosplan[$i]['niveles_taxonomia'] = $j;
								}else{
									$j=1;
									foreach($array_taxonomia[$tarea['id_estructura_arbol']] AS $taxo){
										$datosplan[$i]['taxonomia '.$j] = $taxo['taxonomia '.$j];
										$j++;
									}
									$datosplan[$i]['niveles_taxonomia'] = $j;
								}
							}else{
								$datosplan[$i]['taxonomia 1'] = null;
								$datosplan[$i]['niveles_taxonomia'] = 0;
							}

							$i++;
						}
					}
				}
mysqli_query($this->conexion, "COMMIT");
				
				
				
// echo "<pre>";print_r($datosplan);
				$this->archivoBackup($datosplan);
			}
        } catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
	}

	/**
	* Consultar informacion tareas plan de manto a ejecutar
	**/
    public function plan_mantenimiento($fuente = null, $act = null, $variable_control=null, $fecha_fin = null){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
    	try{
			if($act == '%'){
				$cond_act = "";
				$cond_pla_tra = "";
			}else{
				$cond_act = " AND act.id_activo = $act";
				$cond_pla_tra = "pla_tra.id_activo = $act AND ";
			}

			//obtener informacion ordenes en estado cerrado
			$sql = "
/*
				SELECT
					pla_tra.id_plan_trabajo,
					tar_pol.id_tarea_teorica,
					pla_tra.id_tarea_politica,
					act.id_activo,
					UPPER(TRIM(act.codigo)) AS codigo_activo,
					UPPER(cla_act.nombre) AS clase_activo,
					par.referencia_inteligente,
					UPPER(par.nombre) AS parte,
					`par_tar_teo`.`cantidad` AS `cantidad_caracterizada`,
					CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea,
					pla_tra.fecha_inicio AS fecha_generacion_programa_mtto,
					EXTRACT(YEAR from pla_tra.fecha_inicio) AS ano_generacion_programa_mtto,
					EXTRACT(MONTH from pla_tra.fecha_inicio) AS mes_generacion_programa_mtto,
					EXTRACT(WEEK from pla_tra.fecha_inicio) AS semana_generacion_programa_mtto,
					EXTRACT(DAY from pla_tra.fecha_inicio) AS dia_generacion_programa_mtto,
					tar_teo.tiempo_ejecucion AS tiempo_caracterizacion_formato_hora,
					CAST(time_to_sec(tar_teo.tiempo_ejecucion) / (60 * 60) as decimal(10, 2)) AS tiempo_caracterizacion_horas,
					UPPER(CONCAT(fre.nombre, '(',fre.valor,')')) AS frecuencia_tarea,
					fre.valor AS valor_frecuencia,
					UPPER(`tar_teo`.`agrupacion_tarea`) AS `agrupacion_tarea`,
					UPPER(`tip_pol`.`nombre`) AS `tipo_politica`,
					(select UPPER(nombre) from politica where id_politica = tar_pol.id_politica) AS `politica`,
					pla_tra.valor_variable AS valor_variable_generacion_programa_mtto,
					UPPER(est_arb.taxonomia) AS taxonomia_encadenada,
					tar_teo.id_estructura_arbol,
					tar_teo.id_parte AS id_parte_tarea_teorica,

					UPPER(zon_maq.nombre) AS zona_maquina,
					UPPER(cau_inm.nombre) AS causa_inmediata,
					UPPER(cau_bas.nombre) AS causa_basica,
					UPPER(sint.nombre) AS sintoma,
					car.nombre AS cargo,
					(CASE WHEN count(val_var_act.valor_variable) = 0 THEN var_con_act.valor_variable ELSE max(val_var_act.valor_variable) END) AS ultimo_valor_variable,
					(CASE WHEN count(val_var_act.valor_variable) = 0 THEN act.fecha_inicio_operacion ELSE max(val_var_act.fecha_lectura) END) AS ultima_fecha_variable,
					(CASE WHEN generado.max_valor_variable_generado > 0 THEN (generado.max_valor_variable_generado+fre.valor) ELSE pla_tra.valor_variable END) AS valor_variable_prox_ejecucion, -- Si ya gerenaciion del plan
					generado.max_valor_variable_generado -- El valor max de la variable generado
				FROM plan_trabajo AS pla_tra
				INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = pla_tra.id_tarea_politica
				INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica= tar_pol.id_tarea_teorica
				INNER JOIN accion AS acc ON tar_teo.id_accion = acc.id_accion
				LEFT JOIN parte AS par ON tar_teo.id_parte = par.id_parte
				LEFT JOIN complemento AS com ON tar_teo.id_complemento = com.id_complemento				
				LEFT JOIN tarea_teorica_cargo AS tar_teo_car ON tar_teo_car.id_tarea_teorica = tar_teo.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1
				LEFT JOIN cargo AS car ON car.id_cargo = tar_teo_car.id_cargo
				INNER JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol.id_tarea_politica = tar_pol_fre.id_tarea_politica AND tar_pol_fre.activate = 1
				INNER JOIN zona_maquina_tarea_politica AS zon_tar_pol ON zon_tar_pol.id_tarea_politica = tar_pol.id_tarea_politica AND zon_tar_pol.activate = 1
				INNER JOIN zona_maquina AS zon_maq ON zon_maq.id_zona_maquina = zon_tar_pol.id_zona_maquina
				INNER JOIN causa_inmediata_tarea_politica AS caim_tar_pol ON caim_tar_pol.id_tarea_politica = tar_pol.id_tarea_politica AND caim_tar_pol.activate = 1
				INNER JOIN causa_inmediata AS cau_inm ON caim_tar_pol.id_causa_inmediata = cau_inm.id_causa_inmediata
				INNER JOIN causa_basica_tarea_politica AS caba_tar_pol ON caba_tar_pol.id_tarea_politica = tar_pol.id_tarea_politica AND caba_tar_pol.activate = 1
				INNER JOIN causa_basica AS cau_bas ON caba_tar_pol.id_causa_basica = cau_bas.id_causa_basica
				INNER JOIN sintoma_tarea_politica AS sin_tar_pol ON sin_tar_pol.id_tarea_politica = tar_pol.id_tarea_politica AND sin_tar_pol.activate = 1
				INNER JOIN sintoma AS sint ON sin_tar_pol.id_sintoma = sint.id_sintoma
				INNER JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
				LEFT JOIN tipo_politica AS tip_pol ON tar_pol.id_tipo_politica = tip_pol.id_tipo_politica
				-- OBTENER ULTIMA DE FECHA DE PLAN TAREA GENERADA
				LEFT JOIN (
					SELECT plan_trabajo.id_tarea_politica, plan_trabajo.id_activo, max(valor_var_actual) AS max_valor_variable_generado 
					FROM tarea
					INNER JOIN plan_trabajo ON plan_trabajo.id_plan_trabajo = tarea.id_plan_trabajo
						-- AND plan_trabajo.activate = 1
						AND plan_trabajo.id_tarea_politica = tarea.id_tarea_politica
					GROUP BY 1, 2
				) AS generado ON generado.id_tarea_politica = pla_tra.id_tarea_politica AND generado.id_activo = pla_tra.id_activo
				INNER JOIN activo AS act ON act.id_activo = pla_tra.id_activo
				$cond_act
				LEFT JOIN  parte_marca AS par_mar ON act.id_parte = par_mar.parte_id AND act.id_parte_marca = par_mar.id_parte_marca AND par_mar.activate = 1
				LEFT JOIN clase_activo AS cla_act ON par_mar.id_clase_activo = cla_act.id_clase_activo
				INNER JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
				INNER JOIN variable_control AS var_con ON var_con.id_sistema_medida = fre.id_sistema_medida
				AND var_con.activate = 1 AND var_con.id_variable_control = $variable_control
				INNER JOIN variable_control_activo AS var_con_act ON var_con_act.id_variable_control = var_con.id_variable_control
				AND var_con_act.id_activo = act.id_activo AND var_con_act.activate = 1
				INNER JOIN valor_variable_activo AS val_var_act ON val_var_act.id_activo = act.id_activo
				AND val_var_act.id_variable_control = var_con.id_variable_control AND val_var_act.activate = 1 -- AND generado.fecha_generada IS NULL
				LEFT JOIN `parte_tarea_teorica` `par_tar_teo` ON par_tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND par_tar_teo.activate = 1 
					AND `par`.id_parte = par_tar_teo.id_parte AND `par`.id_parte = par_tar_teo.id_parte 
					AND par_tar_teo.id_parte_marca = par_mar.id_parte_marca AND par_mar.activate = 1
				LEFT JOIN estructura_arbol AS est_arb ON tar_teo.id_estructura_arbol = est_arb.id_estructura_arbol
				WHERE $cond_pla_tra pla_tra.valor_variable > 0 AND pla_tra.activate = 1
				GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,18,19,20,21,22,23,24
*/

				SELECT -- DISTINCT
					plan_manto.id_plan_trabajo
					, plan_manto.id_tarea_teorica
					, plan_manto.id_tarea_politica
					, plan_manto.id_activo
					, plan_manto.codigo_activo
					, plan_manto.clase_activo
					, plan_manto.referencia_inteligente
					, plan_manto.parte
					, plan_manto.cantidad_caracterizada
					, plan_manto.tarea
					, plan_manto.fecha_generacion_programa_mtto
					, plan_manto.ano_generacion_programa_mtto
					, plan_manto.mes_generacion_programa_mtto
					, plan_manto.semana_generacion_programa_mtto
					, plan_manto.dia_generacion_programa_mtto
					, plan_manto.tiempo_caracterizacion_formato_hora
					, plan_manto.tiempo_caracterizacion_horas
					, plan_manto.frecuencia_tarea
					, plan_manto.valor_frecuencia
					, plan_manto.agrupacion_tarea
					, plan_manto.tipo_politica
					, plan_manto.politica
					, plan_manto.valor_variable_generacion_programa_mtto
					, plan_manto.taxonomia_encadenada
					, plan_manto.id_estructura_arbol
					, plan_manto.id_parte_tarea_teorica
					, UPPER(zon_maq.nombre) AS zona_maquina
					, UPPER(cau_inm.nombre) AS causa_inmediata
					, UPPER(cau_bas.nombre) AS causa_basica
					, UPPER(sint.nombre) AS sintoma
					, plan_manto.cargo
					, plan_manto.ultimo_valor_variable
					, plan_manto.ultima_fecha_variable
					, (CASE WHEN generado.max_valor_variable_generado > 0 THEN (generado.max_valor_variable_generado+plan_manto.valor_frecuencia) ELSE plan_manto.valor_variable_generacion_programa_mtto END) AS valor_variable_prox_ejecucion -- Si ya gerenaciion del plan
					, generado.max_valor_variable_generado -- El valor max de la variable generado
				FROM (
					SELECT
						pla_tra.id_plan_trabajo,
						tar_pol.id_tarea_teorica,
						pla_tra.id_tarea_politica,
						act.id_activo,
						UPPER(TRIM(act.codigo)) AS codigo_activo,
						UPPER(cla_act.nombre) AS clase_activo,
						par.referencia_inteligente,
						UPPER(par.nombre) AS parte,
						`par_tar_teo`.`cantidad` AS `cantidad_caracterizada`,
						CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS tarea,
						pla_tra.fecha_inicio AS fecha_generacion_programa_mtto,
						EXTRACT(YEAR from pla_tra.fecha_inicio) AS ano_generacion_programa_mtto,
						EXTRACT(MONTH from pla_tra.fecha_inicio) AS mes_generacion_programa_mtto,
						EXTRACT(WEEK from pla_tra.fecha_inicio) AS semana_generacion_programa_mtto,
						EXTRACT(DAY from pla_tra.fecha_inicio) AS dia_generacion_programa_mtto,
						tar_teo.tiempo_ejecucion AS tiempo_caracterizacion_formato_hora,
						CAST(time_to_sec(tar_teo.tiempo_ejecucion) / (60 * 60) as decimal(10, 2)) AS tiempo_caracterizacion_horas,
						UPPER(CONCAT(fre.nombre, '(',fre.valor,')')) AS frecuencia_tarea,
						fre.valor AS valor_frecuencia,
						UPPER(`tar_teo`.`agrupacion_tarea`) AS `agrupacion_tarea`,
						UPPER(`tip_pol`.`nombre`) AS `tipo_politica`,
						(select UPPER(nombre) from politica where id_politica = tar_pol.id_politica) AS `politica`,
						pla_tra.valor_variable AS valor_variable_generacion_programa_mtto,
						UPPER(est_arb.taxonomia) AS taxonomia_encadenada,
						tar_teo.id_estructura_arbol,
						tar_teo.id_parte AS id_parte_tarea_teorica,
						car.nombre AS cargo,
						(CASE WHEN count(val_var_act.valor_variable) = 0 THEN var_con_act.valor_variable ELSE max(val_var_act.valor_variable) END) AS ultimo_valor_variable,
						(CASE WHEN count(val_var_act.valor_variable) = 0 THEN act.fecha_inicio_operacion ELSE max(val_var_act.fecha_lectura) END) AS ultima_fecha_variable
					FROM plan_trabajo AS pla_tra
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = pla_tra.id_tarea_politica
					INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica= tar_pol.id_tarea_teorica
					INNER JOIN accion AS acc ON tar_teo.id_accion = acc.id_accion
					LEFT JOIN parte AS par ON tar_teo.id_parte = par.id_parte
					LEFT JOIN complemento AS com ON tar_teo.id_complemento = com.id_complemento				
					LEFT JOIN tarea_teorica_cargo AS tar_teo_car ON tar_teo_car.id_tarea_teorica = tar_teo.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1
					LEFT JOIN cargo AS car ON car.id_cargo = tar_teo_car.id_cargo
					INNER JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol.id_tarea_politica = tar_pol_fre.id_tarea_politica AND tar_pol_fre.activate = 1
					INNER JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
					LEFT JOIN tipo_politica AS tip_pol ON tar_pol.id_tipo_politica = tip_pol.id_tipo_politica
					INNER JOIN activo AS act ON act.id_activo = pla_tra.id_activo
					 $cond_act
					LEFT JOIN  parte_marca AS par_mar ON act.id_parte = par_mar.parte_id AND act.id_parte_marca = par_mar.id_parte_marca AND par_mar.activate = 1
					LEFT JOIN clase_activo AS cla_act ON par_mar.id_clase_activo = cla_act.id_clase_activo
					INNER JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
					INNER JOIN variable_control AS var_con ON var_con.id_sistema_medida = fre.id_sistema_medida
					  AND var_con.activate = 1 AND var_con.id_variable_control = $variable_control
					INNER JOIN variable_control_activo AS var_con_act ON var_con_act.id_variable_control = var_con.id_variable_control
					  AND var_con_act.id_activo = act.id_activo AND var_con_act.activate = 1
					INNER JOIN valor_variable_activo AS val_var_act ON val_var_act.id_activo = act.id_activo
					  AND val_var_act.id_variable_control = var_con.id_variable_control AND val_var_act.activate = 1 -- AND generado.fecha_generada IS NULL
					LEFT JOIN `parte_tarea_teorica` `par_tar_teo` ON par_tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND par_tar_teo.activate = 1 
						AND `par`.id_parte = par_tar_teo.id_parte AND `par`.id_parte = par_tar_teo.id_parte 
						AND par_tar_teo.id_parte_marca = par_mar.id_parte_marca AND par_mar.activate = 1
					LEFT JOIN estructura_arbol AS est_arb ON tar_teo.id_estructura_arbol = est_arb.id_estructura_arbol
					WHERE $cond_pla_tra pla_tra.valor_variable > 0 AND pla_tra.activate = 1
					GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,18,19,20,21,22,23,24
				) AS plan_manto
				INNER JOIN (
				  SELECT zona_maquina.nombre, zona_maquina_tarea_politica.id_tarea_politica 
				  FROM zona_maquina_tarea_politica
				  INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = zona_maquina_tarea_politica.id_zona_maquina 
				  WHERE zona_maquina_tarea_politica.activate = 1
				  GROUP BY 2
				) AS zon_maq ON zon_maq.id_tarea_politica = plan_manto.id_tarea_politica
				INNER JOIN (
				  SELECT causa_inmediata.nombre, causa_inmediata_tarea_politica.id_tarea_politica 
				  FROM causa_inmediata_tarea_politica
				  INNER JOIN causa_inmediata ON causa_inmediata.id_causa_inmediata = causa_inmediata_tarea_politica.id_causa_inmediata 
				  WHERE causa_inmediata_tarea_politica.activate = 1
				  GROUP BY 2
				) AS cau_inm ON cau_inm.id_tarea_politica = plan_manto.id_tarea_politica
				INNER JOIN (
				  SELECT causa_basica.nombre, causa_basica_tarea_politica.id_tarea_politica 
				  FROM causa_basica_tarea_politica
				  INNER JOIN causa_basica ON causa_basica.id_causa_basica = causa_basica_tarea_politica.id_causa_basica 
				  WHERE causa_basica_tarea_politica.activate = 1
				  GROUP BY 2
				) AS cau_bas ON cau_bas.id_tarea_politica = plan_manto.id_tarea_politica
				INNER JOIN (
				  SELECT sintoma.nombre, sintoma_tarea_politica.id_tarea_politica 
				  FROM sintoma_tarea_politica
				  INNER JOIN sintoma ON sintoma.id_sintoma = sintoma_tarea_politica.id_sintoma 
				  WHERE sintoma_tarea_politica.activate = 1
				  GROUP BY 2
				) AS sint ON sint.id_tarea_politica = plan_manto.id_tarea_politica
				-- OBTENER ULTIMA DE FECHA DE PLAN TAREA GENERADA
				LEFT JOIN (
					SELECT plan_trabajo.id_tarea_politica, plan_trabajo.id_activo, max(valor_var_actual) AS max_valor_variable_generado 
					FROM tarea
					INNER JOIN plan_trabajo ON plan_trabajo.id_plan_trabajo = tarea.id_plan_trabajo
						-- AND plan_trabajo.activate = 1
						AND plan_trabajo.id_tarea_politica = tarea.id_tarea_politica
					GROUP BY 1, 2
				) AS generado ON generado.id_tarea_politica = plan_manto.id_tarea_politica AND generado.id_activo = plan_manto.id_activo
			"; // echo"<pre>".$sql;die;
			$consulta1 = $this->db->consulta($sql);
			$array_data = [];
			foreach ($consulta1 as $key => $value) {
				$array_data[$key]['id_plan_trabajo'] = $value['id_plan_trabajo'];
				$array_data[$key]['id_tarea_teorica'] = $value['id_tarea_teorica'];
				$array_data[$key]['id_tarea_politica'] = $value['id_tarea_politica'];
				$array_data[$key]['politica'] = $value['politica'];
				$array_data[$key]['id_activo'] = $value['id_activo'];
				$array_data[$key]['codigo_activo'] = $value['codigo_activo'];
				$array_data[$key]['tarea'] = $value['tarea'];
				$array_data[$key]['referencia_inteligente'] = $value['referencia_inteligente'];
				$array_data[$key]['parte'] = $value['parte'];
				$array_data[$key]['tipo_politica'] = $value['tipo_politica'];
				$array_data[$key]['frecuencia_tarea'] = $value['frecuencia_tarea'];
				$array_data[$key]['valor_frecuencia'] = $value['valor_frecuencia'];
				$array_data[$key]['agrupacion_tarea'] = $value['agrupacion_tarea'];
				$array_data[$key]['valor_variable_generacion_programa_mtto'] = $value['valor_variable_generacion_programa_mtto'];
				$array_data[$key]['ultimo_valor_variable'] = $value['ultimo_valor_variable'];

				$array_data[$key]['tiempo_caracterizacion_formato_hora'] = $value['tiempo_caracterizacion_formato_hora'];
				$array_data[$key]['tiempo_caracterizacion_horas'] = $value['tiempo_caracterizacion_horas'];
				$array_data[$key]['cargo'] = $value['cargo'];
				$array_data[$key]['oficio'] = '';
				$array_data[$key]['clase_activo'] = $value['clase_activo'];
				$array_data[$key]['causa_inmediata'] = $value['causa_inmediata'];
				$array_data[$key]['causa_basica'] = $value['causa_basica'];
				$array_data[$key]['sintoma'] = $value['sintoma'];
				$array_data[$key]['cantidad_caracterizada'] = $value['cantidad_caracterizada'];
				$array_data[$key]['zona_maquina'] = $value['zona_maquina'];

				$array_data[$key]['tiempo_caracterizacion_formato_hora'] = $value['tiempo_caracterizacion_formato_hora'];
				$array_data[$key]['tiempo_caracterizacion_horas'] = $value['tiempo_caracterizacion_horas'];
				$array_data[$key]['taxonomia_encadenada'] = $value['taxonomia_encadenada'];
				$array_data[$key]['id_estructura_arbol'] = $value['id_estructura_arbol'];
				$array_data[$key]['id_parte_tarea_teorica'] = $value['id_parte_tarea_teorica'];

				// Se calcula ied desde las con las actualizaciones de variable. Si no hay info se toma el valor dado en el activo.
				// echo "<pre>"; print_r($this->CalculoIncrementoEstimadoDiario($value['id_activo'], $variable_control));die;
				$ied = $this->CalculoIncrementoEstimadoDiario($value['id_activo'], $variable_control)[$value['id_activo']][$variable_control]['ied'];
				if($ied == 0){
					$ied = $value['ied_estimado_diario'];
				}

				$array_data[$key]['incr_est_diario'] = $ied;
				$array_data[$key]['vlr_var_ejecucion'] = $value['valor_variable_prox_ejecucion'];

				$dias = floor(($value['valor_variable_prox_ejecucion'] - $value['ultimo_valor_variable'])/$ied);
				if($dias<0)
					$fecha_ejecucion =  date("Y-m-d", strtotime($value['ultima_fecha_variable']." $dias days"));
				else
					$fecha_ejecucion =  date("Y-m-d", strtotime($value['ultima_fecha_variable']."+ $dias days"));
				
				$array_data[$key]['fecha_ejecucion'] = $fecha_ejecucion;

				// Descartar mayores a la fecha consultada por el usuario.
				$datetime1 = date_create($fecha_fin);
				$datetime2 = date_create($fecha_ejecucion);
				$interval = date_diff($datetime2, $datetime1);
				$dif_dias = $interval->format('%R%a');
				if($dif_dias < 0 && $fuente == 'generar'){
					unset($array_data[$key]);
				}
			}
			// echo "<pre>array_data ";print_r($array_data);die;
			$array_data = array_values($array_data);
			return $array_data;
		}catch (Exception $e) {
		    echo "\n Error crear programa no generado activos\n" . "<pre>".print_r($e) . "\n";
		}
    }

	/**
	* Calcular incremento estimado diario del activo con base en historico
	* Recibe id_activo
	* @return retorna array con valores ied de las variables de control del activo
	**/
    public function CalculoIncrementoEstimadoDiario($id_activo = null, $id_variable_control = null){
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		try{
			$query = "
				SELECT 
					activo.id_activo,
					variable_control_activo.id_variable_control,
					variable_control.codigo,
					variable_control.nombre,
					variable_control_activo.valor_max_diario AS ied_max,
					variable_control_activo.ied_estimado_diario AS ied,
					CASE WHEN id_valor_variable_activo IS NULL THEN 0 ELSE id_valor_variable_activo END AS id_valor_variable_activo,
					CASE WHEN valor_variable_activo.fecha_lectura IS NOT NULL THEN valor_variable_activo.fecha_lectura
					WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
					ELSE activo.fecha_creacion END 
					AS fecha_valor_variable,
					CASE WHEN valor_variable_activo.valor_variable IS NOT NULL THEN valor_variable_activo.valor_variable
					ELSE variable_control_activo.valor_variable END 
					AS valor_variable,
					variable_control_activo.num_variable
				FROM activo
				INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.id_variable_control IN ($id_variable_control)
				INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
				LEFT JOIN valor_variable_activo ON variable_control_activo.id_activo = valor_variable_activo.id_activo
				  AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control
				WHERE activo.id_version_pesv = 1 AND activo.id_activo IN ($id_activo) AND activo.activate = 1
				ORDER BY activo.id_activo, variable_control_activo.num_variable, id_valor_variable_activo DESC
				LIMIT 4"
			; // exit("<pre>".$query);
			$activos = $this->db->consulta($query);
			// echo "<pre>->";print_r($activos);
			$array_data = [];
			// Se agrupa registros por variable
			foreach($activos as $key => $value) {
				$array_data[$value['id_activo']][$value['id_variable_control']][] = $value;
			}
			// echo "<pre>->";print_r($array_data);
			
			foreach($array_data as $key_activo => $variable) {
				foreach($variable as $key_variable => $datos) {
					$array = [];$fecha_anterior = null;$valor_anterior = null;
					foreach($datos as $id => $registro) {
						if(!isset($fecha_anterior)){
							$fecha_anterior = $registro['fecha_valor_variable'];
							$valor_anterior = $registro['valor_variable'];
						}else{
							$datetime1 = date_create($fecha_anterior);
							$datetime2 = date_create($registro['fecha_valor_variable']);
							$interval = date_diff($datetime2, $datetime1);
							$dif_dias = $interval->format('%R%a');
							$dif_kms = $valor_anterior - $registro['valor_variable'];
							// echo $fecha_anterior. ' - '. $registro['fecha_valor_variable'].' = '.$dif_dias.'<br>';
							// echo $valor_anterior.' - '.$registro['valor_variable'].' = '.$dif_kms;echo "<br>";
							$array[] = $dif_kms / (($dif_dias > 0)?$dif_dias:1);
							$fecha_anterior = $registro['fecha_valor_variable'];
							// $valor_anterior = number_format($registro['valor_variable'],0);
							$valor_anterior = $registro['valor_variable'];
						}
					}

					$array_ied[$key_activo][$key_variable] = [
						'codigo_var' => $registro['codigo'],
						'nombre_var' => $registro['nombre'],
						'num_variable' => $registro['num_variable'],
						'ied' => (round(array_sum($array) / (count($array)>0?count($array):1),0)) > 0?round(array_sum($array) / (count($array)>0?count($array):1),0):$registro['ied'],
						'IedMax' => $registro['ied_max']
					];
				}
			}

			return $array_ied;
		}catch (Exception $e) {
		    echo "\n Error crear programa no generado activos\n" . "<pre>".print_r($e) . "\n";
		}
    }	

    /**
    * Crea cronograma proyectado de las tareas del programa de mantenimiento
    **/
	public function CronogramaProyeccionPlan($array, $fecha_final, $fecha_inicio=null){
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
		try {
			// echo "<pre>->";print_r($array);// die;
			$array_data = [];$i = 0;
			$fecha_ejecucion = $array['fecha_ejecucion'];
			$dias_incremento = ($array['valor_frecuencia']/$array['incr_est_diario'])>0?($array['valor_frecuencia']/$array['incr_est_diario']):1;
			$vlr_actual_var = $array['vlr_var_ejecucion'];			

			$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
			$dif_dias = $interval->format('%R%a');			
			// Si la diferencia entre las fecha es mayor o cero se proyecta ejecuciones
			while($dif_dias >= 0){
				// Se limita cronograma si se pasa una fecha de inicio. 
				// Sino se toma desde la fecha del parametro $array . Para esto se pone diferencia en 0 para evadir condicion if
				if($fecha_inicio){// die('-');
					$diferencia = date_diff(date_create($fecha_inicio), date_create($fecha_ejecucion));
				}else{
					$diferencia = date_diff(date_create($fecha_ejecucion), date_create($fecha_ejecucion));
				}
				
				if($diferencia->format('%R%a') >= 0){
					$array_data[$i] = [
						'id_plan_trabajo' => $array['id_plan_trabajo'],
						'id_tarea_politica' => $array['id_tarea_politica'],
						'id_tarea_teorica' => $array['id_tarea_teorica'],
						'fecha_ejecucion' => $fecha_ejecucion,
						'incr_est_diario' => $array['incr_est_diario'],
						'dias_incremento' => $dias_incremento,
						'vlr_actual_var' => $vlr_actual_var,
						'id_activo' => $array['id_activo'],
					];
				}

				$vlr_actual_var = $vlr_actual_var + ($dias_incremento*$array['incr_est_diario']);
				$fecha_ejecucion = date('Y-m-d', strtotime ( "+".floor($dias_incremento)." days" , strtotime ($fecha_ejecucion)));
				$interval = date_diff(date_create($fecha_ejecucion), date_create($fecha_final));
				$dif_dias = $interval->format('%R%a');
				$i++;
			}
			// echo "<pre>";print_r($array_data);die;
			return $array_data;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    /**
    * Se obtiene el nombre de un día de la semana dado
    **/
	public function nombreDia($dia){
		//lo devuelve en numero 0 domingo, 1 lunes,....
		switch ($dia){
			case 0: return "Domingo"; break;
			case 1: return "Lunes"; break;
			case 2: return "Martes"; break;
			case 3: return "Miercoles"; break;
			case 4: return "Jueves"; break;
			case 5: return "Viernes"; break;
			case 6: return "Sabado"; break;
		}
	}

	/**
	* Se consulta taxonomia del nodo encontrado en la consulta de transacciones.
	**/
	public function taxonomiaNodo($id_estructura_arbol = null){
		try {
			$select = "
				SELECT 
					est_arb.id_estructura_arbol,
					est_arb.nombre,
					est_arb.estructura_arbol_padre_id,
					est_arb.id_estructura_activo
				FROM estructura_arbol AS est_arb
				WHERE est_arb.activate = 1
				ORDER BY est_arb.estructura_arbol_padre_id, est_arb.id_estructura_arbol
			"; // exit("<pre>".$select);
			$consulta = $this->db->consulta($select);
			$result = [];
			foreach ($consulta as $key => $data) {
				$result[] = $data;
			}

			$this->id_padre_anterior = null;
			$this->no_padre_anterior = null;
			$this->cambio = 0;
			$this->lista_nodos_taxonomia = null;

			$this->buscarPadres($result, $id_estructura_arbol);

			// echo "<pre>";print_r(array_reverse($this->lista_nodos_taxonomia));die;
			return array_reverse($this->lista_nodos_taxonomia);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Buscar padre de un nodo dado (id_estructura_arbol)
	**/
	public $id_padre_anterior;
	public $no_padre_anterior;
	private $cambio = 0;
	private $lista_nodos_taxonomia;
	private function buscarPadres($array, $id_estructura_arbol){
		// echo "---------->".$id_estructura_arbol."<----------------------<br>\n";
		foreach($array AS $data){
			if($data['id_estructura_arbol'] == $id_estructura_arbol){				
				if($data['id_estructura_activo'] == 0 || $this->cambio == 1){
					$this->cambio = 1;
					if($this->id_padre_anterior){
						$id_nodo = $this->id_padre_anterior;
						$no_nodo = $this->no_padre_anterior;
						
						$this->id_padre_anterior = null;
						$this->no_padre_anterior = null;
					}else{
						$id_nodo = $data['estructura_arbol_padre_id'];
						$no_nodo = $data['nombre'];
						
						$this->lista_nodos_taxonomia[$data['id_estructura_arbol']] = $data['nombre'];
					}
				
					$this->buscarPadres($array, $id_nodo);
				}else{
					$this->id_padre_anterior = $data['estructura_arbol_padre_id'];
					$this->no_padre_anterior = $data['nombre'];
					$this->lista_nodos_taxonomia[$data['id_estructura_arbol']] = $data['nombre'];
					
					$this->buscarPadres($array, $data['id_estructura_activo']);
				}
			}
		}
	}

	/**
	* Crear archivo con informacion consultada
	**/
    private function archivoBackup($array_data){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
        try {
			// echo "<pre>datosplan";print_r($array_data);die;
            date_default_timezone_set('America/Bogota');
			$carpeta = realpath(dirname(__FILE__)).'/../web/descargas/plan_mantenimiento_no_generado';
			// $nombre_archivo = $carpeta.'/'.date('Y-m-d').'_PLAN_MANTO_PROYECTADO '.strtoupper($array_data[0]['activo']).'.txt';
			$nombre_archivo = $carpeta.'/'.date('Y-m-d').'_PLAN_MANTO_NO_GENERADO.txt';
			// Crear carpeta sino existe
			if (!file_exists($carpeta)) {
				mkdir($carpeta, 0777, true);
			}

			$titulos = (
				strtoupper(utf8_decode('id solicitud trabajo')).'|'.
				strtoupper(utf8_decode('solicitud infomante')).'|'.
				strtoupper(utf8_decode('código activo')).'|'.
				strtoupper(utf8_decode('clase activo')).'|'.
				strtoupper(utf8_decode('referencia inteligente')).'|'.
				strtoupper(utf8_decode('parte')).'|'.
				strtoupper(utf8_decode('cantidad planeación')).'|'.
				strtoupper(utf8_decode('cantidad caracterizada')).'|'.
				strtoupper(utf8_decode('tarea')).'|'.
				strtoupper(utf8_decode('cargo')).'|'.
				strtoupper(utf8_decode('oficio')).'|'.
				strtoupper(utf8_decode('fecha generación programa mantto')).'|'.
				strtoupper(utf8_decode('año generación programa mantto')).'|'.
				strtoupper(utf8_decode('mes generación programa mantto')).'|'.
				strtoupper(utf8_decode('semana generación programa mantto')).'|'.
				strtoupper(utf8_decode('día generación programa mantto')).'|'.
				strtoupper(utf8_decode('nombre día generación programa mantto')).'|'.
				strtoupper(utf8_decode('fecha inicio')).'|'.
				strtoupper(utf8_decode('año inicio')).'|'.
				strtoupper(utf8_decode('mes inicio')).'|'.
				strtoupper(utf8_decode('semana inicio')).'|'.
				strtoupper(utf8_decode('día inicio')).'|'.
				strtoupper(utf8_decode('nombre día inicio')).'|'.
				strtoupper(utf8_decode('fecha requerida')).'|'.
				strtoupper(utf8_decode('año requerida')).'|'.
				strtoupper(utf8_decode('mes requerida')).'|'.
				strtoupper(utf8_decode('semana requerida')).'|'.
				strtoupper(utf8_decode('dia requerida')).'|'.
				strtoupper(utf8_decode('modo detección')).'|'.
				strtoupper(utf8_decode('ruta')).'|'.
				strtoupper(utf8_decode('prioridad')).'|'.
				strtoupper(utf8_decode('subproceso')).'|'.
				strtoupper(utf8_decode('zona máquina')).'|'.
				strtoupper(utf8_decode('causa inmediata')).'|'.
				strtoupper(utf8_decode('causa básica')).'|'.
				strtoupper(utf8_decode('síntoma')).'|'.
				strtoupper(utf8_decode('responsable')).'|'.
				strtoupper(utf8_decode('empleado')).'|'.
				strtoupper(utf8_decode('usuario creador')).'|'.
				strtoupper(utf8_decode('persona reporta novedad')).'|'.
				strtoupper(utf8_decode('tiempo caracterización formato horas')).'|'.
				strtoupper(utf8_decode('tiempo caracterización horas')).'|'.
				strtoupper(utf8_decode('tiempo solicitud en horas')).'|'.
				strtoupper(utf8_decode('tiempo planeación en horas')).'|'.
				strtoupper(utf8_decode('tiempo cierre en horas')).'|'.
				strtoupper(utf8_decode('tiempo desplazamiento horas')).'|'.
				strtoupper(utf8_decode('tiempo total tarea horas')).'|'.
				strtoupper(utf8_decode('observación tarea')).'|'.
				strtoupper(utf8_decode('id tarea generada')).'|'.
				strtoupper(utf8_decode('estado tarea')).'|'.
				strtoupper(utf8_decode('frecuencia tarea')).'|'.
				strtoupper(utf8_decode('agrupación tarea')).'|'.
				strtoupper(utf8_decode('tipo política')).'|'.
				strtoupper(utf8_decode('política')).'|'.
				strtoupper(utf8_decode('variable generacion_programa_mtto')).'|'.
				strtoupper(utf8_decode('valor variable generación programa mantto')).'|'.
				strtoupper(utf8_decode('valor variable cierre ot')).'|'.
				strtoupper(utf8_decode('número novedad')).'|'.
				strtoupper(utf8_decode('descripción novedad')).'|'.
				strtoupper(utf8_decode('motivo devolución a nube')).'|'.
				strtoupper(utf8_decode('posible responsable daño')).'|'.
				strtoupper(utf8_decode('duración según variable de tarea'))
			);

			$nro_niveles_taxonomia = [];$datos = '';
			foreach($array_data AS $data){
				$taxonomias = [];
				for($n = 1; $n < $data['niveles_taxonomia']; $n++){
					$taxonomias[] = strtoupper(trim($data['taxonomia '.$n]));
				}
				$nro_niveles_taxonomia[] = $data['niveles_taxonomia'];

				$datos.="\n".(
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim(($data['codigo_activo']))).'|'.
					strtoupper(trim(($data['clase_activo']))).'|'.
					strtoupper(trim(($data['referencia_inteligente']))).'|'.
					strtoupper(trim(($data['parte']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim(($data['cantidad_caracterizada']))).'|'.
					strtoupper(trim(($data['tarea']))).'|'.
					strtoupper(trim(($data['cargo']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim(($data['fecha_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['ano_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['mes_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['semana_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['dia_generacion_programa_mtto']))).'|'.
					strtoupper(trim(($data['nombre_dia_generacion_programa_mtto']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.	
					strtoupper(trim(($data['zona_maquina']))).'|'.
					strtoupper(trim(($data['causa_inmediata']))).'|'.
					strtoupper(trim(($data['causa_basica']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.	
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim(($data['tiempo_caracterizacion_formato_hora']))).'|'.
					strtoupper(trim(($data['tiempo_caracterizacion_horas']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim(($data['frecuencia_tarea']))).'|'.
					strtoupper(trim(($data['agrupacion_tarea']))).'|'.
					strtoupper(trim(($data['tipo_politica']))).'|'.
					strtoupper(trim(($data['politica']))).'|'.
					strtoupper(trim(($data['variable_control_generacion_programa_mtto']))).'|'.					
					strtoupper(trim(($data['valor_variable_generacion_programa_mtto']))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					strtoupper(trim((''))).'|'.
					implode('|', $taxonomias)
				);

				$insert_tabla = "
					INSERT INTO temp_prog_no_generado(
						id_solicitud_trabajo,
						solicitud_infomante,
						codigo_activo,
						clase_activo,
						referencia_inteligente,
						parte,
						cantidad_planeacion,
						cantidad_caracterizada,
						numero_salida_almacen,
						cantidad_partes_programacion,
						cantidad_partes_ejecucion,
						repuestos_salida_almacen,
						rot,
						tarea,
						cargo,
						oficio,
						fecha_generacion_programa_mtto,
						ano_generacion_programa_mtto,
						mes_generacion_programa_mtto,
						semana_generacion_programa_mtto,
						dia_generacion_programa_mtto,
						nombre_dia_generacion_programa_mtto,
						fecha_inicio,
						ano_inicio,
						mes_inicio,
						semana_inicio,
						dia_inicio,
						nombre_dia_inicio,
						fecha_requerida,
						ano_requerida,
						mes_requerida,
						semana_requerida,
						dia_requerida,
						modo_deteccion,
						ruta,
						prioridad,
						subproceso,
						zona_maquina,
						causa_inmediata,
						causa_basica,
						sintoma,
						responsable,
						empleado,
						usuario_creador,
						persona_reporta_novedad,
						tiempo_caracterizacion_formato_hora,
						tiempo_caracterizacion_horas,
						tiempo_solicitud_en_horas,
						tiempo_planeacion_en_horas,
						tiempo_programacion_en_horas,
						tiempo_ejecucion_en_horas,
						tiempo_cierre_en_horas,
						tiempo_desplazamiento_horas,
						tiempo_total_tarea_horas,
						observacion_tarea,
						id_tarea_generada,
						estado_tarea,
						frecuencia_tarea,
						agrupacion_tarea,
						tipo_politica,
						politica,
						variable_control_generacion_programa_mtto,
						valor_variable_generacion_programa_mtto,
						valor_variable_cierre_ot,
						numero_novedad,
						descripcion_novedad,
						motivo_devolucion_a_nube,
						duracion_segun_variable_de_tarea,
						taxonomia_encadenada,
						id_tarea_solicitada,
						id_parte_tarea_teorica
					) VALUES (
						'".(isset($data['id_solicitud_trabajo'])?strtoupper(trim(($data['id_solicitud_trabajo']))):'')."',
						'".(isset($data['solicitud_infomante'])?strtoupper(trim(($data['solicitud_infomante']))):'')."',
						'".($data['codigo_activo']?strtoupper(trim(($data['codigo_activo']))):'')."',
						'".($data['clase_activo']?strtoupper(trim(($data['clase_activo']))):'')."',
						'".($data['referencia_inteligente']?strtoupper(trim(($data['referencia_inteligente']))):'')."',
						'".($data['parte']?strtoupper(trim(($data['parte']))):'')."',
						'".(isset($data['cantidad_planeacion'])?strtoupper(trim(($data['cantidad_planeacion']))):'')."',
						'".($data['cantidad_caracterizada']?strtoupper(trim(($data['cantidad_caracterizada']))):'')."',
						'".(isset($data['numero_salida_almacen'])?strtoupper(trim(($data['numero_salida_almacen']))):'')."',
						'".(isset($data['cantidad_partes_programacion'])?strtoupper(trim(($data['cantidad_partes_programacion']))):'')."',
						'".(isset($data['cantidad_partes_ejecucion'])?strtoupper(trim(($data['cantidad_partes_ejecucion']))):'')."',
						'".(isset($data['repuestos_salida_almacen'])?strtoupper(trim(($data['repuestos_salida_almacen']))):'')."',
						'".(isset($data['rot'])?strtoupper(trim(($data['rot']))):'')."',
						'".($data['tarea']?strtoupper(trim(($data['tarea']))):'')."',
						'".($data['cargo']?strtoupper(trim(($data['cargo']))):'')."',					
						'".($data['oficio']?strtoupper(trim(($data['oficio']))):'')."',		
						'".($data['fecha_generacion_programa_mtto']?strtoupper(trim(($data['fecha_generacion_programa_mtto']))):'')."',
						'".($data['ano_generacion_programa_mtto']?strtoupper(trim(($data['ano_generacion_programa_mtto']))):'')."',
						'".($data['mes_generacion_programa_mtto']?strtoupper(trim(($data['mes_generacion_programa_mtto']))):'')."',
						'".($data['semana_generacion_programa_mtto']?strtoupper(trim(($data['semana_generacion_programa_mtto']))):'')."',
						'".($data['dia_generacion_programa_mtto']?strtoupper(trim(($data['dia_generacion_programa_mtto']))):'')."',
						'".($data['nombre_dia_generacion_programa_mtto']?strtoupper(trim(($data['nombre_dia_generacion_programa_mtto']))):'')."',
						'".(isset($data['fecha_inicio'])?strtoupper(trim(($data['fecha_inicio']))):'')."',
						'".(isset($data['ano_inicio'])?strtoupper(trim(($data['ano_inicio']))):'')."',
						'".(isset($data['mes_inicio'])?strtoupper(trim(($data['mes_inicio']))):'')."',
						'".(isset($data['semana_inicio'])?strtoupper(trim(($data['semana_inicio']))):'')."',
						'".(isset($data['dia_inicio'])?strtoupper(trim(($data['dia_inicio']))):'')."',
						'".(isset($data['nombre_dia_inicio'])?strtoupper(trim(($data['nombre_dia_inicio']))):'')."',
						'".(isset($data['fecha_requerida'])?strtoupper(trim(($data['fecha_requerida']))):'')."',
						'".(isset($data['ano_requerida'])?strtoupper(trim(($data['ano_requerida']))):'')."',
						'".(isset($data['mes_requerida'])?strtoupper(trim(($data['mes_requerida']))):'')."',
						'".(isset($data['semana_requerida'])?strtoupper(trim(($data['semana_requerida']))):'')."',
						'".(isset($data['dia_requerida'])?strtoupper(trim(($data['dia_requerida']))):'')."',
						'".(isset($data['modo_deteccion'])?strtoupper(trim(($data['modo_deteccion']))):'')."',
						'".(isset($data['ruta'])?strtoupper(trim(($data['ruta']))):'')."',
						'".(isset($data['prioridad'])?strtoupper(trim(($data['prioridad']))):'')."',
						'".(isset($data['subproceso'])?strtoupper(trim(($data['subproceso']))):'')."',
						'".($data['zona_maquina']?strtoupper(trim(($data['zona_maquina']))):'')."',
						'".($data['causa_inmediata']?strtoupper(trim(($data['causa_inmediata']))):'')."',
						'".($data['causa_basica']?strtoupper(trim(($data['causa_basica']))):'')."',
						'".($data['sintoma']?strtoupper(trim(($data['sintoma']))):'')."',
						'".(isset($data['responsable'])?strtoupper(trim(($data['responsable']))):'')."',
						'".(isset($data['empleado'])?strtoupper(trim(($data['empleado']))):'')."',
						'".(isset($data['usuario_creador'])?strtoupper(trim(($data['usuario_creador']))):'')."',
						'".(isset($data['persona_reporta_novedad'])?strtoupper(trim(($data['persona_reporta_novedad']))):'')."',
						'".($data['tiempo_caracterizacion_formato_hora']?strtoupper(trim(($data['tiempo_caracterizacion_formato_hora']))):'')."',
						'".($data['tiempo_caracterizacion_horas']?strtoupper(trim(($data['tiempo_caracterizacion_horas']))):'')."',
						'".(isset($data['tiempo_solicitud_en_horas'])?strtoupper(trim(($data['tiempo_solicitud_en_horas']))):'')."',
						'".(isset($data['tiempo_planeacion_en_horas'])?strtoupper(trim(($data['tiempo_planeacion_en_horas']))):'')."',
						'".(isset($data['tiempo_programacion_en_horas'])?strtoupper(trim(($data['tiempo_programacion_en_horas']))):'')."',
						'".(isset($data['tiempo_ejecucion_en_horas'])?strtoupper(trim(($data['tiempo_ejecucion_en_horas']))):'')."',
						'".(isset($data['tiempo_cierre_en_horas'])?strtoupper(trim(($data['tiempo_cierre_en_horas']))):'')."',
						'".(isset($data['tiempo_desplazamiento_horas'])?strtoupper(trim(($data['tiempo_desplazamiento_horas']))):'')."',
						'".(isset($data['tiempo_total_tarea_horas'])?strtoupper(trim(($data['tiempo_total_tarea_horas']))):'')."',
						'".(isset($data['observacion_tarea'])?strtoupper(trim(($data['observacion_tarea']))):'')."',
						'".(isset($data['id_tarea_generada'])?strtoupper(trim(($data['id_tarea_generada']))):'')."',
						'".(isset($data['estado_tarea'])?strtoupper(trim(($data['estado_tarea']))):'')."',
						'".($data['frecuencia_tarea']?strtoupper(trim(($data['frecuencia_tarea']))):'')."',
						'".($data['agrupacion_tarea']?strtoupper(trim(($data['agrupacion_tarea']))):'')."',
						'".($data['tipo_politica']?strtoupper(trim(($data['tipo_politica']))):'')."',
						'".($data['politica']?strtoupper(trim(($data['politica']))):'')."',
						'".($data['variable_control_generacion_programa_mtto']?strtoupper(trim(($data['variable_control_generacion_programa_mtto']))):'')."',
						'".($data['valor_variable_generacion_programa_mtto']?strtoupper(trim(($data['valor_variable_generacion_programa_mtto']))):'')."',
						'".(isset($data['valor_variable_cierre_ot'])?strtoupper(trim(($data['valor_variable_cierre_ot']))):'')."',
						'".(isset($data['numero_novedad'])?strtoupper(trim(($data['numero_novedad']))):'')."',
						'".(isset($data['descripcion_novedad'])?strtoupper(trim(($data['descripcion_novedad']))):'')."',
						'".(isset($data['motivo_devolucion_a_nube'])?strtoupper(trim(($data['motivo_devolucion_a_nube']))):'')."',
						'".(isset($data['duracion_segun_variable_de_tarea'])?strtoupper(trim(($data['duracion_segun_variable_de_tarea']))):'')."',
						'".($data['taxonomia_encadenada']?strtoupper(trim(($data['taxonomia_encadenada']))):'')."',
						'".(isset($data['id_tarea_solicitada'])?strtoupper(trim(($data['id_tarea_solicitada']))):'')."',
						'".($data['id_parte_tarea_teorica']?strtoupper(trim(($data['id_parte_tarea_teorica']))):'')."'
					)
				";
				// echo "<pre>";print_r($insert_tabla);die;
				$this->db->consulta($insert_tabla);
			}

			// Agregar mayor cantidad de titulos niveles de taxonomia.
			for($n = 1; $n < max($nro_niveles_taxonomia); $n++){
				$titulos.= '|'.strtoupper(utf8_decode('taxonomía '.$n));
			}
			$titulos = trim($titulos, '|');

			$contenido = $titulos.$datos."\n";
			
			fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
                // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
                // El apuntador de archivo se encuentra al final del archivo, asi que 
                // alli es donde ira $contenido cuando llamemos fwrite(). 
                if (!$gestor = fopen($nombre_archivo, 'a+')) { 
                    echo "No se puede abrir el archivo ($nombre_archivo)";
                    return false;
                } 
			    
                // Escribir $contenido a nuestro archivo abierto. 
                if (fwrite($gestor, $contenido) === FALSE) { 
                    echo "No se puede escribir al archivo ($nombre_archivo)";
                    return false;
                } 
                
                // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
                fclose($gestor);
				
				// Comprimir archivo para adjuntar al correor
				$nombre_archivo_zip = $carpeta.'/'.date('Y-m-d').'_PLAN_MANTO_NO_GENERADO.zip';
				$zip = new ZipArchive();
				$zip->open($nombre_archivo_zip, ZipArchive::CREATE);
				$zip->addFile($nombre_archivo, date('Y-m-d').'_PLAN_MANTO_NO_GENERADO.txt');
				$zip->close();

                return true;
            } else {
                echo "No se puede escribir sobre el archivo $nombre_archivo";
            }
		} catch (Exception $e) {
           echo "Error al crear backup: " . print_r($e->getMessage(), true);
        }
    }

	/**
	* Enviar correo electronico a los destinatarios configurados.
	**/
    public function sendMail($miMensaje = null, $array_configuracion){
 		set_time_limit(0);
		ini_set('memory_limit','1024M');
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);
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

			// Adjuntar archivo con información
			$archivo = date('Y-m-d').'_PLAN_MANTO_NO_GENERADO.zip';
			$dir = realpath(dirname(__FILE__)).'/../web/descargas/plan_mantenimiento_no_generado';
			$directorio = opendir($dir);
			$target_path = $dir .'/'. $archivo;
			if(file_exists($target_path)){
				// Add an "Attachment" (Also, the dynamic data can be attached)
				$attachment = Swift_Attachment::fromPath($target_path);
				$attachment->setFilename($archivo);
				$message->attach($attachment);
			}
			closedir($directorio);

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo programa no generado activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }

}
$salida = new principal();
$salida->fn_consulta_info();